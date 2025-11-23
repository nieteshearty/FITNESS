<?php
session_start();

require __DIR__ . '/includes/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Email and password are required.';
    } else {
        try {
            $stmt = $pdo->prepare('SELECT id, username, password_hash, is_admin FROM users WHERE email = :email LIMIT 1');
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password_hash'])) {
                // Login success
                $_SESSION['user_id']   = $user['id'];
                $_SESSION['username']  = $user['username'];
                $_SESSION['is_admin']  = !empty($user['is_admin']) ? (int)$user['is_admin'] : 0;

                // Redirect based on role
                if (!empty($user['is_admin'])) {
                    header('Location: admin/admin_dashboard.php');
                } else {
                    header('Location: education.php');
                }
                exit;
            } else {
                $error = 'Invalid email or password.';
            }
        } catch (PDOException $e) {
            $error = 'Login failed. Please try again later.';
        }
    }
}

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>

<main class="page">
    <div class="container">
        <h1>Log In</h1>
        <p>Log in to your account.</p>
        <p><a href="index.php" class="btn btn-primary" style="margin-bottom:1rem;">Back to Home</a></p>

        <?php if ($error): ?>
            <p style="color: red; margin-bottom: 1rem;">
                <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
            </p>
        <?php endif; ?>

        <form class="contact-form" action="" method="post">
            <div class="form-row">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-row">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>

            <button type="submit" class="btn btn-primary">Log In</button>
        </form>

        <p style="margin-top: 1rem;">
            <a href="forgot_password.php">Forgot your password?</a>
        </p>
    </div>
</main>

<?php
require __DIR__ . '/includes/footer.php';
