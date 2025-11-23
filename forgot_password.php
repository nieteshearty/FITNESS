<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email           = trim($_POST['email'] ?? '');
    $password        = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($email === '' || $password === '' || $confirmPassword === '') {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Passwords do not match.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } else {
        try {
            $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch();

            if (!$user) {
                $error = 'No account found with that email address.';
            } else {
                $hash   = password_hash($password, PASSWORD_DEFAULT);
                $update = $pdo->prepare('UPDATE users SET password_hash = :hash WHERE id = :id');
                $update->execute([
                    ':hash' => $hash,
                    ':id'   => $user['id'],
                ]);

                $success = 'Password reset successfully. You can now log in with your new password.';
            }
        } catch (PDOException $e) {
            $error = 'Password reset failed. Please try again later.';
        }
    }
}
?>

<main class="page">
    <div class="container">
        <h1>Forgot Password</h1>
        <p>Enter your email and a new password.</p>
        <p style="margin-bottom: 1rem;"><a href="index.php" class="btn btn-primary">Back to Home</a></p>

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
                <label for="fp_email">Email Address</label>
                <input type="email" id="fp_email" name="email" required>
            </div>

            <div class="form-row">
                <label for="fp_password">New Password</label>
                <input type="password" id="fp_password" name="password" required minlength="6">
            </div>

            <div class="form-row">
                <label for="fp_confirm_password">Confirm New Password</label>
                <input type="password" id="fp_confirm_password" name="confirm_password" required minlength="6">
            </div>

            <button type="submit" class="btn btn-primary">Reset Password</button>
        </form>
    </div>
</main>

<?php
require __DIR__ . '/includes/footer.php';
