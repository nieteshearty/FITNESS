<?php
include 'includes/header.php';
include 'includes/navbar.php';
include 'includes/db.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || $email === '' || $message === '') {
        $error = 'All fields are required.';
    } else {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO contact_messages (name, email, message) VALUES (:name, :email, :message)'
            );
            $stmt->execute([
                ':name'    => $name,
                ':email'   => $email,
                ':message' => $message,
            ]);
            $success = 'Your message has been sent. Thank you!';
        } catch (PDOException $e) {
            $error = 'Failed to send message. Please try again later.';
        }
    }
}
?>

<main class="page">
    <div class="container">
        <h1>Contact Us</h1>
        <p>Have questions about our classes or memberships? Send us a message.</p>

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
                <label for="name">Name</label>
                <input type="text" id="name" name="name" required>
            </div>

            <div class="form-row">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-row">
                <label for="message">Message</label>
                <textarea id="message" name="message" rows="5" required></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Send Message</button>
        </form>
    </div>
</main>

<?php
include 'includes/footer.php';
