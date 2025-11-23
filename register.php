<?php
session_start();

require __DIR__ . '/includes/db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username        = trim($_POST['username'] ?? '');
    $email           = trim($_POST['email'] ?? '');
    $password        = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($username === '' || $email === '' || $password === '' || $confirmPassword === '') {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Passwords do not match.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } else {
        try {
            // Check for existing user
            $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email OR username = :username LIMIT 1');
            $stmt->execute([
                ':email'    => $email,
                ':username' => $username,
            ]);

            if ($stmt->fetch()) {
                $error = 'A user with that email or username already exists.';
            } else {
                // Insert new user
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $insert = $pdo->prepare('INSERT INTO users (username, email, password_hash) VALUES (:username, :email, :hash)');
                $insert->execute([
                    ':username' => $username,
                    ':email'    => $email,
                    ':hash'     => $hash,
                ]);

                // Auto-login newly registered user
                $newUserId = $pdo->lastInsertId();
                $_SESSION['user_id']  = $newUserId;
                $_SESSION['username'] = $username;
                $_SESSION['is_admin'] = 0;

                header('Location: education.php');
                exit;
            }
        } catch (PDOException $e) {
            $error = 'Registration failed. Please try again later.';
        }
    }
}

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>

<main class="page">
    <div class="container">
        <h1>Register</h1>
        <p>Create your account.</p>
        <p><a href="index.php" class="btn btn-primary" style="margin-bottom:1rem;">Back to Home</a></p>

        <?php if ($error): ?>
            <p style="color: red; margin-bottom: 1rem;">
                <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
            </p>
        <?php endif; ?>

        <?php if ($success): ?>
            <p style="color: green; margin-bottom: 1rem;">
                <?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?>
            </p>
        <?php endif; ?>

        <form class="contact-form" action="" method="post">
            <div class="form-row">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>
            </div>

            <div class="form-row">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-row">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required minlength="6">
            </div>

            <div class="form-row">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" required minlength="6">
            </div>

            <button type="submit" class="btn btn-primary">Create Account</button>
        </form>
    </div>
</main>

<?php
require __DIR__ . '/includes/footer.php';
