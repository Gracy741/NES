<?php
session_start();
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
$cartItems = getCartItems();
$subtotal = calculateCartTotal($cartItems);
$orderComplete = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($cartItems)) {
    $name = trim($_POST['name']);
    $address = trim($_POST['address']);
    $phone = trim($_POST['phone']);
    $parcel = trim($_POST['parcel_route']);
    if ($name && $address && $phone) {
        $orderComplete = placeOrder($conn, $cartItems, $name, $address, $phone, $parcel);
        clearCart();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout | NES</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include 'includes/header.php'; ?>
<main class="page-section">
    <div class="section-head">
        <h1>Checkout</h1>
        <p>Complete billing details and choose your parcel route before placing the order.</p>
    </div>
    <?php if ($orderComplete): ?>
        <div class="alert success">Your order is placed successfully! Track your delivery with the order number in your email.</div>
    <?php elseif (empty($cartItems)): ?>
        <div class="alert">Your cart is empty. Add items before checking out.</div>
    <?php else: ?>
        <div class="checkout-grid">
            <div class="checkout-summary">
                <h2>Order Summary</h2>
                <?php foreach ($cartItems as $item): ?>
                    <div class="checkout-item">
                        <span><?php echo htmlspecialchars($item['name']); ?></span>
                        <span>₹<?php echo number_format($item['price'], 2); ?></span>
                    </div>
                <?php endforeach; ?>
                <div class="checkout-total">
                    <strong>Total:</strong> ₹<?php echo number_format($subtotal, 2); ?>
                </div>
            </div>
            <form method="POST" action="checkout.php" class="checkout-form">
                <h2>Billing & Delivery</h2>
                <label>Full Name</label>
                <input type="text" name="name" required>
                <label>Address</label>
                <textarea name="address" required></textarea>
                <label>Phone</label>
                <input type="tel" name="phone" required>
                <label>Parcel Route</label>
                <select name="parcel_route" required>
                    <option value="Standard">Standard Delivery</option>
                    <option value="Express">Express Delivery</option>
                    <option value="Pickup">Pickup from Store</option>
                </select>
                <button class="btn-primary" type="submit">Place Order</button>
            </form>
        </div>
    <?php endif; ?>
</main>
<?php include 'includes/footer.php'; ?>
</body>
</html>
