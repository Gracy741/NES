<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact | Nitika Store</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .map-container { margin-top: 32px; border-radius: 24px; overflow: hidden; height: 420px; box-shadow: 0 20px 50px rgba(15,23,42,.08); }
        .contact-panel { max-width: 1200px; margin: 0 auto; padding: 48px 24px; }
        .contact-content { display: grid; grid-template-columns: 1.05fr .95fr; gap: 32px; }
    </style>
</head>
<body>
<?php include 'includes/header.php'; ?>
<main class="contact-panel">
    <div class="section-head"><h1>Contact & Location</h1><p>Find our store and reach out for assistance with orders, returns, or cancellations.</p></div>
    <div class="contact-content">
        <div>
            <h2>Our Office</h2>
            <p>Nitika HQ<br>123 Main Street<br>City Center, Your State</p>
            <p>Email: support@nitika.local</p>
            <p>Phone: +91 98765 43210</p>
        </div>
        <div class="map-container">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14064.741750820583!2d77.18056684717977!3d28.613895124887148!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390ce354d7cd7d47%3A0xca0d6b9656587784!2sConnaught%20Place%2C%20New%20Delhi%2C%20Delhi%2C%20India!5e0!3m2!1sen!2sin!4v1700!5m2!1sen!2sin" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>
    </div>
</main>
<?php include 'includes/footer.php'; ?>
</body>
</html>
