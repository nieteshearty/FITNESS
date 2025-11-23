<?php
session_start();

require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if ($username === '' || $email === '' || $password === '' || $confirm === '') {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        try {
            // Check if email or username already exists
            $check = $pdo->prepare('SELECT id FROM users WHERE email = :email OR username = :username LIMIT 1');
            $check->execute([
                ':email'    => $email,
                ':username' => $username,
            ]);

            if ($check->fetch()) {
                $error = 'Email or username is already registered.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);

                $stmt = $pdo->prepare('INSERT INTO users (username, email, password_hash) VALUES (:username, :email, :password_hash)');
                $stmt->execute([
                    ':username'      => $username,
                    ':email'         => $email,
                    ':password_hash' => $hash,
                ]);

                $success = 'Account created successfully. You can now log in.';
            }
        } catch (PDOException $e) {
            $error = 'Registration failed. Please try again later.';
        }
    }
}
?>

<main class="page">
    <div class="container">
        <h1>Sign Up</h1>
        <p>Create an account to access member features.</p>

        <?php if ($success): ?>
            <p style="color: green; margin-bottom: 1rem;">
                <?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?>
            </p>
        <?php endif; ?>

        <?php if ($error): ?>
            <p style="color: red; margin-bottom: 1rem;">
                <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
            </p>
        <?php endif; ?>

        <form class="contact-form" action="" method="post">
            <div class="form-row">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>
            </div>

            <div class="form-row">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-row">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="form-row">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
            </div>

            <button type="submit" class="btn btn-primary">Sign Up</button>
        </form>
    </div>
</main>

<?php
require __DIR__ . '/includes/footer.php';
