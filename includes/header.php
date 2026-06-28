<?php
$loggedIn = isset($_SESSION['user_id']);
?>
<header class="site-header">
    <div class="logo"><a href="index.php">NES</a></div>
    <nav class="main-nav">
        <a href="index.php">Home</a>
        <a href="categories.php">Categories</a>
        <a href="cart.php">Cart</a>
        <a href="track.php">Track Order</a>
        <a href="policy.php">Policies</a>
        <?php if ($loggedIn): ?>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
        <?php endif; ?>
    </nav>
</header>
