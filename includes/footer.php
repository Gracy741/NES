<!-- Floating Radial Arc Menu (Categories Fan) -->
<div class="radial-arc-wrapper" id="radialArcWrapper">
    <ul class="radial-occasion-list">
        <li class="radial-item pos-1"><a href="products.php?cat=women"><span>👗</span>Women</a></li>
        <li class="radial-item pos-2"><a href="products.php?cat=men"><span>👔</span>Men</a></li>
        <li class="radial-item pos-3"><a href="products.php?cat=electronics"><span>🎧</span>Electronics</a></li>
        <li class="radial-item pos-4"><a href="products.php?cat=home"><span>🏠</span>Home</a></li>
        <li class="radial-item pos-5"><a href="products.php"><span>✨</span>All Items</a></li>
    </ul>
</div>

<div class="radial-menu-trigger-container">
    <button type="button" class="radial-main-btn" id="radialMainBtn" title="Explore Categories">
        🛍️
    </button>
</div>

<!-- Cart Drawer Slideout -->
<div class="cart-drawer-overlay" id="cartOverlay"></div>
<div class="cart-drawer" id="cartDrawer">
    <div class="cart-drawer-header">
        <h3>Your Cart 🛍️</h3>
        <button type="button" class="close-drawer-btn" id="closeCartBtn">&times;</button>
    </div>
    <div class="cart-drawer-body" id="cartItemsList">
        <?php
        $cartItems = getCartItems();
        if (empty($cartItems)):
        ?>
            <p style="text-align:center; color:#7E6E78; padding:30px;">Your shopping cart is empty 🛍️</p>
        <?php else: ?>
            <?php foreach ($cartItems as $item): ?>
                <div class="cart-item-row">
                    <img src="<?php echo htmlspecialchars($item['image_url'] ?? 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=300&q=80'); ?>" class="cart-item-img" alt="<?php echo htmlspecialchars($item['name']); ?>">
                    <div class="cart-item-details">
                        <h4><?php echo htmlspecialchars($item['name']); ?></h4>
                        <div class="cart-item-price">₹<?php echo number_format($item['price'], 2); ?> x <?php echo $item['quantity']; ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    <div class="cart-drawer-footer">
        <div class="cart-total-row">
            <span>Subtotal</span>
            <span id="cartDrawerTotal">₹<?php echo number_format(calculateCartTotal($cartItems), 2); ?></span>
        </div>
        <a href="checkout.php" class="btn-magenta" style="display:block; text-align:center;">Proceed to Checkout ✨</a>
        <a href="cart.php" style="display:block; text-align:center; margin-top:10px; color:var(--text-muted); font-size:0.85rem;">View Full Cart</a>
    </div>
</div>

<footer class="site-footer">
    <div class="footer-container">
        <div class="footer-brand">
            <h2>Nitika Store</h2>
            <p>Nitika Store — Classic + modern shopping experience with easy login, secure checkout, smart product recommendations, and live delivery tracking.</p>
        </div>
        <div class="footer-links">
            <h4>Quick Links</h4>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="products.php">Shop Products</a></li>
                <li><a href="categories.php">Categories</a></li>
                <li><a href="track.php">Delivery Tracker</a></li>
            </ul>
        </div>
        <div class="footer-links">
            <h4>Customer Service</h4>
            <ul>
                <li><a href="contact.php">Contact Us</a></li>
                <li><a href="policy.php">Return Policy</a></li>
                <li><a href="policy.php#shipping">Shipping Info</a></li>
                <li><a href="login.php">Store Login</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        &copy; <?php echo date('Y'); ?> Nitika Store — Smart Shopping Experience. All rights reserved.
    </div>
</footer>
