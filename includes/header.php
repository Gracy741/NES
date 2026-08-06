<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$loggedIn = isset($_SESSION['user_id']);
$cartCount = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $q) {
        $cartCount += $q;
    }
}
?>
<header class="site-header">
    <div class="brand-wrapper">
        <a href="index.php" class="brand-logo-text">Nitika Store</a>
        <span class="brand-tagline">Smart shopping experience</span>
    </div>

    <nav class="main-nav">
        <a href="index.php">Home</a>
        <a href="products.php">Shop Products</a>
        <a href="categories.php">Categories</a>
        <a href="track.php">Track Order</a>
        <a href="policy.php">Policies</a>
        <?php if ($loggedIn): ?>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
        <?php endif; ?>
    </nav>

    <div class="header-actions">
        <div class="search-container">
            <input id="searchInput" class="search-input" type="search" placeholder="Search products..." autocomplete="off">
            <div id="searchResultsDropdown" class="search-dropdown" aria-live="polite"></div>
        </div>

        <button type="button" class="view-mode-toggle" id="viewModeSwitcherBtn">
            📱 Mobile App View
        </button>

        <button type="button" class="icon-btn" id="cartDrawerBtn" title="Shopping Cart">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4H6z"></path>
                <line x1="3" y1="6" x2="21" y2="6"></line>
                <path d="M16 10a4 4 0 01-8 0"></path>
            </svg>
            <span class="cart-count-badge"><?php echo $cartCount; ?></span>
        </button>
    </div>
</header>
