<?php
session_start();
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    if (loginUser($conn, $email, $password)) {
        header('Location: index.php');
        exit;
    }
    $message = 'Invalid credentials. Please check your email and password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | NES</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include 'includes/header.php'; ?>
<main class="form-page">
    <section class="form-card">
        <h1>Login</h1>
        <p>Access your account and continue shopping.</p>
        <?php if ($message): ?><div class="alert"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>
        <form method="POST" action="login.php">
            <label>Email</label>
            <input type="email" name="email" required>
            <label>Password</label>
            <input type="password" name="password" required>
            <button type="submit" class="btn-primary">Login</button>
        </form>
        <p>New here? <a href="signup.php">Create account</a></p>
    </section>
</main>
<?php include 'includes/footer.php'; ?>
</body>
</html>
