<?php
session_start();
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
$categories = getCategories($conn);
$featured = getFeaturedProducts($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome | NES</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include 'includes/header.php'; ?>
<main class="hero-section">
    <div class="hero-text">
        <span class="hero-badge">Smart shopping experience</span>
        <h1>Welcome to NES</h1>
        <p>Classic + modern shopping experience with easy login, secure checkout, smart product recommendations, delivery tracking, and premium product previews.</p>
        <div class="hero-actions">
            <a class="btn-primary" href="login.php">Login</a>
            <a class="btn-secondary" href="signup.php">Sign Up</a>
        </div>
        <div class="hero-badges">
            <span>Fast Delivery</span>
            <span>Secure Payments</span>
            <span>Smart Search</span>
        </div>
    </div>
    <div class="hero-image">
        <img src="assets/images/hero-graphic.svg" alt="NES dashboard illustration">
    </div>
</main>
<section class="intro-cards">
    <div class="card"><h2>Shop by Category</h2><p>Women, Men, Electronics, Home, and more.</p><a href="categories.php" class="link-button">Browse Categories</a></div>
    <div class="card"><h2>Safe Billing</h2><p>Secure checkout with invoice and delivery route updates.</p></div>
    <div class="card"><h2>Delivery & Return</h2><p>Parcel tracking, cancel policy, and return policy included.</p></div>
</section>
<section class="feature-grid">
    <article class="feature-card">
        <h3>Smart product discovery</h3>
        <p>Find trending products faster with intelligent category previews and curated recommendations.</p>
    </article>
    <article class="feature-card">
        <h3>Fast checkout</h3>
        <p>Secure purchase flow with parcel route options and instant invoice details for every order.</p>
    </article>
    <article class="feature-card">
        <h3>Live delivery tracking</h3>
        <p>Track your order from dispatch to doorstep with route status updates and estimated arrival time.</p>
    </article>
</section>
<section class="category-preview">
    <h2>Popular Categories</h2>
    <div class="grid-cards">
        <?php foreach ($categories as $category): ?>
            <article class="small-card">
                <h3><?php echo htmlspecialchars($category['name']); ?></h3>
                <p><?php echo htmlspecialchars($category['description']); ?></p>
                <a href="products.php?cat=<?php echo urlencode($category['slug']); ?>">Explore</a>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<section class="featured-products">
    <h2>Featured Products</h2>
    <div class="grid-cards">
        <?php foreach ($featured as $product): ?>
            <article class="product-card">
                <div class="product-image"></div>
                <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                <p><?php echo htmlspecialchars($product['short_desc']); ?></p>
                <p class="price">₹<?php echo number_format($product['price'], 2); ?></p>
                <div class="product-actions">
                    <a class="btn-link" href="product.php?id=<?php echo $product['id']; ?>">View</a>
                    <a class="btn-secondary" href="cart.php?action=add&id=<?php echo $product['id']; ?>">Add to Cart</a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<?php include 'includes/footer.php'; ?>
<script src="assets/js/main.js"></script>
</body>
</html>
