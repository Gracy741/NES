<?php
session_start();
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    if (registerUser($conn, $name, $email, $password)) {
        header('Location: index.php');
        exit;
    } else {
        $error = 'Email is already registered or invalid.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account — The Floral</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'includes/header.php'; ?>

<main style="max-width:440px; margin:60px auto; padding:0 20px;">
    <div style="background:#fff; border-radius:32px; padding:36px; box-shadow:var(--shadow-soft); border:1px solid var(--border-color); text-align:center;">
        <h1 style="font-family:var(--font-script); font-size:3rem; color:var(--accent-magenta); margin-bottom:4px;">Join The Floral</h1>
        <p style="color:var(--text-muted); font-size:0.95rem; margin-bottom:24px;">Create your account to save favorite products</p>

        <?php if ($error): ?>
            <div style="background:#FFEBEE; color:#C62828; padding:10px; border-radius:12px; margin-bottom:16px; font-size:0.9rem;">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="signup.php" style="text-align:left;">
            <div style="margin-bottom:14px;">
                <label style="display:block; font-weight:600; margin-bottom:6px; font-size:0.9rem;">Full Name</label>
                <input type="text" name="name" required placeholder="Linda Rose" style="width:100%; padding:12px 16px; border-radius:14px; border:1px solid var(--border-color); font-family:var(--font-body);">
            </div>

            <div style="margin-bottom:14px;">
                <label style="display:block; font-weight:600; margin-bottom:6px; font-size:0.9rem;">Email Address</label>
                <input type="email" name="email" required placeholder="you@example.com" style="width:100%; padding:12px 16px; border-radius:14px; border:1px solid var(--border-color); font-family:var(--font-body);">
            </div>

            <div style="margin-bottom:20px;">
                <label style="display:block; font-weight:600; margin-bottom:6px; font-size:0.9rem;">Password</label>
                <input type="password" name="password" required placeholder="••••••••" style="width:100%; padding:12px 16px; border-radius:14px; border:1px solid var(--border-color); font-family:var(--font-body);">
            </div>

            <button type="submit" class="btn-magenta" style="width:100%; padding:14px; text-align:center; margin-bottom:16px;">Create Account 🌸</button>
            
            <p style="text-align:center; font-size:0.85rem; color:var(--text-muted);">
                Already have an account? <a href="login.php" style="color:var(--accent-magenta); font-weight:700;">Sign In</a>
            </p>
        </form>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
<script src="assets/js/main.js"></script>
</body>
</html>
