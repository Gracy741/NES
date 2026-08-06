<?php
session_start();
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$action = $_GET['action'] ?? '';
$id = intval($_GET['id'] ?? 0);
$cartMessage = '';

// AJAX Add to cart handler
if ($action === 'add_ajax' && $id) {
    header('Content-Type: application/json');
    addCartItem($conn, $id, 1);
    $items = getCartItems();
    $total = calculateCartTotal($items);
    $count = 0;
    foreach ($_SESSION['cart'] as $q) {
        $count += $q;
    }
    echo json_encode([
        'success' => true,
        'cart_count' => $count,
        'items' => $items,
        'total' => $total
    ]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['coupon_code'])) {
    $couponCode = trim($_POST['coupon_code']);
    if ($couponCode === '') {
        $cartMessage = 'Please enter a promo code.';
    } else {
        $coupon = getCouponByCode($conn, $couponCode);
        if ($coupon) {
            $_SESSION['coupon_code'] = $coupon['code'];
            $_SESSION['coupon_discount_percent'] = $coupon['discount_percent'];
            $cartMessage = 'Promo code ' . $coupon['code'] . ' applied (' . $coupon['discount_percent'] . '% OFF)! ✨';
        } else {
            unset($_SESSION['coupon_code'], $_SESSION['coupon_discount_percent']);
            $cartMessage = 'Invalid promo code. Try FLORAL10 or LINDA20.';
        }
    }
}

if ($action === 'add' && $id) {
    addCartItem($conn, $id);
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
$finalTotal = round($subtotal - $discountAmount, 2);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart — The Floral</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'includes/header.php'; ?>

<main style="max-width:1000px; margin:40px auto; padding:0 20px;">
    <div style="text-align:center; margin-bottom:32px;">
        <h1 style="font-family:var(--font-script); font-size:3.5rem; color:var(--accent-magenta);">Your Cart</h1>
        <p style="color:var(--text-muted); font-size:1.05rem;">Review your selected products before placing your order.</p>
    </div>

    <?php if ($cartMessage): ?>
        <div style="background:#E1BEE7; color:#4A148C; padding:14px 20px; border-radius:14px; margin-bottom:24px; font-weight:600; text-align:center;">
            <?php echo htmlspecialchars($cartMessage); ?>
        </div>
    <?php endif; ?>

    <?php if (empty($cartItems)): ?>
        <div style="background:#fff; border-radius:28px; padding:48px; text-align:center; box-shadow:var(--shadow-soft); border:1px solid var(--border-color);">
            <div style="font-size:3rem; margin-bottom:12px;">🌸</div>
            <h3 style="font-family:var(--font-heading); font-size:1.8rem; margin-bottom:8px;">Your basket is empty</h3>
            <p style="color:var(--text-muted); margin-bottom:20px;">Explore Nitika Store collection to find your favorite products.</p>
            <a href="products.php" class="btn-magenta">Shop Products Now</a>
        </div>
    <?php else: ?>
        <div style="background:#fff; border-radius:28px; padding:32px; box-shadow:var(--shadow-soft); border:1px solid var(--border-color);">
            <?php foreach ($cartItems as $item): ?>
                <div style="display:flex; align-items:center; justify-content:space-between; gap:20px; border-bottom:1px solid var(--border-color); padding-bottom:20px; margin-bottom:20px; flex-wrap:wrap;">
                    <div style="display:flex; align-items:center; gap:16px;">
                        <img src="<?php echo htmlspecialchars($item['image_url'] ?? 'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?auto=format&fit=crop&w=300&q=80'); ?>" style="width:80px; height:80px; border-radius:16px; object-fit:cover;" alt="<?php echo htmlspecialchars($item['name']); ?>">
                        <div>
                            <h3 style="font-family:var(--font-heading); font-size:1.4rem; font-weight:700; color:var(--text-main); margin-bottom:2px;"><?php echo htmlspecialchars($item['name']); ?></h3>
                            <p style="color:var(--text-muted); font-size:0.85rem; max-width:320px;"><?php echo htmlspecialchars($item['short_desc']); ?></p>
                            <span style="color:var(--accent-magenta); font-weight:700; font-size:1.1rem; display:inline-block; margin-top:4px;">₹<?php echo number_format($item['price'], 2); ?></span>
                        </div>
                    </div>

                    <div style="display:flex; align-items:center; gap:16px;">
                        <form method="POST" action="cart.php?action=update&id=<?php echo $item['id']; ?>" style="display:flex; align-items:center; gap:8px;">
                            <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" style="width:60px; padding:8px; border-radius:12px; border:1px solid var(--border-color); text-align:center; font-family:var(--font-body);">
                            <button type="submit" class="btn-outline-rose" style="padding:6px 14px; font-size:0.8rem;">Update</button>
                        </form>
                        <a href="cart.php?action=remove&id=<?php echo $item['id']; ?>" style="color:#d32f2f; text-decoration:none; font-weight:600; font-size:0.9rem;">✕ Remove</a>
                    </div>
                </div>
            <?php endforeach; ?>

            <!-- Coupon & Order Total Stack -->
            <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-top:24px; flex-wrap:wrap; gap:24px;">
                <form method="POST" action="cart.php" style="display:flex; gap:8px; align-items:center;">
                    <input type="text" name="coupon_code" placeholder="Try code: FLORAL10" value="<?php echo htmlspecialchars($_SESSION['coupon_code'] ?? ''); ?>" style="padding:12px 16px; border-radius:99px; border:1px solid var(--border-color); font-family:var(--font-body); outline:none;">
                    <button type="submit" class="btn-outline-rose">Apply Code</button>
                </form>

                <div style="text-align:right; min-width:240px;">
                    <div style="font-size:1rem; color:var(--text-muted); margin-bottom:4px;">Subtotal: <strong>₹<?php echo number_format($subtotal, 2); ?></strong></div>
                    <?php if ($discountPercent > 0): ?>
                        <div style="font-size:0.95rem; color:var(--accent-magenta); margin-bottom:4px;">Discount (<?php echo $discountPercent; ?>% OFF): -₹<?php echo number_format($discountAmount, 2); ?></div>
                    <?php endif; ?>
                    <div style="font-size:1.8rem; font-weight:800; color:var(--text-main); margin-bottom:16px;">
                        Total: ₹<?php echo number_format($finalTotal, 2); ?>
                    </div>
                    <a href="checkout.php" class="btn-magenta" style="display:inline-block; padding:14px 36px; text-decoration:none;">Proceed to Checkout ✨</a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</main>

<?php include 'includes/footer.php'; ?>
<script src="assets/js/main.js"></script>
</body>
</html>
