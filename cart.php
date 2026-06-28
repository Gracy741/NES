<?php
session_start();
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
$action = $_GET['action'] ?? '';
$id = intval($_GET['id'] ?? 0);
if ($action === 'add' && $id) {
    addCartItem($id);
    header('Location: cart.php');
    exit;
}
if ($action === 'remove' && $id) {
    removeCartItem($id);
    header('Location: cart.php');
    exit;
}
if ($action === 'update' && $id && isset($_POST['quantity'])) {
    updateCartItem($id, intval($_POST['quantity']));
    header('Location: cart.php');
    exit;
}
$cartItems = getCartItems();
$subtotal = calculateCartTotal($cartItems);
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
    <?php if (empty($cartItems)): ?>
        <div class="alert">Your cart is empty. Add products to continue.</div>
    <?php else: ?>
        <div class="cart-table">
            <?php foreach ($cartItems as $item): ?>
                <div class="cart-row">
                    <div>
                        <strong><?php echo htmlspecialchars($item['name']); ?></strong>
                        <p><?php echo htmlspecialchars($item['short_desc']); ?></p>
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
                <p><strong>Subtotal:</strong> ₹<?php echo number_format($subtotal, 2); ?></p>
                <a class="btn-primary" href="checkout.php">Proceed to Checkout</a>
            </div>
        </div>
    <?php endif; ?>
</main>
<?php include 'includes/footer.php'; ?>
</body>
</html>
