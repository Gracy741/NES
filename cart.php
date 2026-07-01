<?php
session_start();
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
$action = $_GET['action'] ?? '';
$id = intval($_GET['id'] ?? 0);
$cartMessage = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['coupon_code'])) {
    $couponCode = trim($_POST['coupon_code']);
    if ($couponCode === '') {
        $cartMessage = 'Enter a coupon code to apply it.';
    } else {
        $coupon = getCouponByCode($conn, $couponCode);
        if ($coupon) {
            $_SESSION['coupon_code'] = $coupon['code'];
            $_SESSION['coupon_discount_percent'] = $coupon['discount_percent'];
            $cartMessage = 'Coupon applied successfully.';
        } else {
            unset($_SESSION['coupon_code'], $_SESSION['coupon_discount_percent']);
            $cartMessage = 'Coupon is invalid or expired.';
        }
    }
}
if ($action === 'add' && $id) {
    $added = addCartItem($conn, $id);
    if (!$added) {
        $cartMessage = 'This product is currently out of stock.';
    }
    header('Location: cart.php');
    exit;
}
if ($action === 'remove' && $id) {
    removeCartItem($id);
    header('Location: cart.php');
    exit;
}
if ($action === 'update' && $id && isset($_POST['quantity'])) {
    updateCartItem($conn, $id, intval($_POST['quantity']));
    header('Location: cart.php');
    exit;
}
$cartItems = getCartItems();
$subtotal = calculateCartTotal($cartItems);
$discountPercent = (int)($_SESSION['coupon_discount_percent'] ?? 0);
$discountAmount = round(($subtotal * $discountPercent) / 100, 2);
$discountedSubtotal = round($subtotal - $discountAmount, 2);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cart | NES</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include 'includes/header.php'; ?>
<main class="page-section">
    <div class="section-head">
        <h1>Your Shopping Cart</h1>
        <p>Review items, update your selection, and proceed to checkout.</p>
    </div>
    <?php if ($cartMessage): ?><div class="alert"><?php echo htmlspecialchars($cartMessage); ?></div><?php endif; ?>
    <?php if (empty($cartItems)): ?>
        <div class="alert">Your cart is empty. Add products to continue.</div>
    <?php else: ?>
        <div class="cart-table">
            <?php foreach ($cartItems as $item): ?>
                <div class="cart-row">
                    <div>
                        <strong><?php echo htmlspecialchars($item['name']); ?></strong>
                        <p><?php echo htmlspecialchars($item['short_desc']); ?></p>
                        <?php if (!empty($item['stock_count']) && (int)$item['stock_count'] <= 0): ?><p class="meta-pill">Out of stock</p><?php endif; ?>
                    </div>
                    <div class="cart-action-group">
                        <form method="POST" action="cart.php?action=update&id=<?php echo $item['id']; ?>">
                            <label>Qty</label>
                            <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" class="qty-input">
                            <button type="submit" class="btn-secondary">Update</button>
                        </form>
                        <span class="cart-total">₹<?php echo number_format($item['total_price'], 2); ?></span>
                        <a class="btn-link" href="cart.php?action=remove&id=<?php echo $item['id']; ?>">Remove</a>
                    </div>
                </div>
            <?php endforeach; ?>
            <div class="cart-summary">
                <div>
                    <form method="POST" action="cart.php" class="coupon-form">
                        <label for="coupon_code">Promo Code</label>
                        <div class="coupon-row">
                            <input type="text" id="coupon_code" name="coupon_code" placeholder="Enter code" value="<?php echo htmlspecialchars($_SESSION['coupon_code'] ?? ''); ?>">
                            <button type="submit" class="btn-secondary">Apply</button>
                        </div>
                    </form>
                </div>
                <div class="summary-stack">
                    <p><strong>Subtotal:</strong> ₹<?php echo number_format($subtotal, 2); ?></p>
                    <?php if ($discountPercent > 0): ?><p><strong>Discount:</strong> <?php echo $discountPercent; ?>%</p><?php endif; ?>
                    <?php if ($discountPercent > 0): ?><p><strong>Payable:</strong> ₹<?php echo number_format($discountedSubtotal, 2); ?></p><?php endif; ?>
                    <a class="btn-primary" href="checkout.php">Proceed to Checkout</a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</main>
<?php include 'includes/footer.php'; ?>
</body>
</html>
