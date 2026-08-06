<?php
session_start();
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$razorpayKey = 'rzp_test_YOUR_KEY';
$razorpaySecret = 'YOUR_SECRET';
$razorpayOrderId = '';
$showRazorpayButton = false;
$cartItems = getCartItems();
$subtotal = calculateCartTotal($cartItems);
$discountPercent = (int)($_SESSION['coupon_discount_percent'] ?? 0);
$discountedSubtotal = calculateDiscountedTotal($subtotal, $discountPercent);
$orderComplete = false;
$checkoutMessage = '';

function createRazorpayOrder($key, $secret, $amount, $receipt) {
    if (!function_exists('curl_init')) {
        return ['error' => 'cURL extension is not enabled on this server.'];
    }

    $payload = json_encode([
        'amount' => $amount,
        'currency' => 'INR',
        'receipt' => $receipt,
        'payment_capture' => 1
    ]);

    $ch = curl_init('https://api.razorpay.com/v1/orders');
    if ($ch === false) {
        return ['error' => 'Unable to initialize cURL.'];
    }

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_USERPWD, $key . ':' . $secret);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json'
    ]);
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);

    $response = curl_exec($ch);
    $error = curl_error($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($response === false || $error) {
        return ['error' => $error ?: 'Unable to connect to Razorpay.'];
    }

    $data = json_decode($response, true);
    if (!is_array($data)) {
        return ['error' => 'Invalid JSON response from Razorpay.'];
    }

    if (isset($data['id'])) {
        return ['order_id' => $data['id'], 'data' => $data];
    }

    if (!empty($data['error']['description'])) {
        return ['error' => $data['error']['description']];
    }

    return ['error' => 'Razorpay returned HTTP ' . $httpCode];
}

if (isset($_GET['payment_status'], $_GET['payment_id'], $_GET['order_id'], $_GET['signature']) && $_GET['payment_status'] === 'success' && !empty($_SESSION['checkout_data'])) {
    $razorpayPaymentId = $_GET['payment_id'];
    $razorpayOrderId = $_GET['order_id'];
    $razorpaySignature = $_GET['signature'];

    $expectedSignature = hash_hmac('sha256', $razorpayOrderId . '|' . $razorpayPaymentId, $razorpaySecret);
    if (hash_equals($expectedSignature, $razorpaySignature)) {
        $checkoutData = $_SESSION['checkout_data'];
        $orderComplete = placeOrder(
            $conn,
            $cartItems,
            $checkoutData['name'],
            $checkoutData['address'],
            $checkoutData['phone'],
            $checkoutData['parcel_route'],
            $discountedSubtotal
        );
        if ($orderComplete) {
            $checkoutMessage = 'Payment confirmed with Razorpay. Your order is placed successfully! Payment ID: ' . htmlspecialchars($razorpayPaymentId);
            clearCart();
            clearCouponSession();
            unset($_SESSION['checkout_data']);
        } else {
            $checkoutMessage = 'Payment succeeded but order could not be completed. Please contact support.';
        }
    } else {
        $checkoutMessage = 'Payment verification failed. Please try again.';
    }
}

$checkoutCsrfToken = generateCsrfToken('checkout_form');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($cartItems)) {
    $csrfToken = $_POST['csrf_token'] ?? '';
    if (!validateCsrfToken($csrfToken, 'checkout_form')) {
        $checkoutMessage = 'Invalid form submission. Please refresh the page and try again.';
    } elseif (isset($_POST['coupon_code'])) {
        $couponCode = trim($_POST['coupon_code']);
        if ($couponCode === '') {
            $checkoutMessage = 'Enter a coupon code to apply it.';
        } else {
            $coupon = getCouponByCode($conn, $couponCode);
            if ($coupon) {
                $_SESSION['coupon_code'] = $coupon['code'];
                $_SESSION['coupon_discount_percent'] = $coupon['discount_percent'];
                $checkoutMessage = 'Promo code ' . $coupon['code'] . ' applied!';
            } else {
                unset($_SESSION['coupon_code'], $_SESSION['coupon_discount_percent']);
                $checkoutMessage = 'Invalid promo code.';
            }
        }
        $discountPercent = (int)($_SESSION['coupon_discount_percent'] ?? 0);
        $discountedSubtotal = calculateDiscountedTotal($subtotal, $discountPercent);
    } elseif (isset($_POST['payment_method']) && $_POST['payment_method'] === 'razorpay') {
        $name = trim($_POST['name']);
        $address = trim($_POST['address']);
        $phone = trim($_POST['phone']);
        $parcel = trim($_POST['parcel_route']);

        if ($name && $address && $phone) {
            $_SESSION['checkout_data'] = [
                'name' => $name,
                'address' => $address,
                'phone' => $phone,
                'parcel_route' => $parcel
            ];

            $amount = intval(round($discountedSubtotal * 100));
            if ($amount <= 0) {
                $checkoutMessage = 'Invalid payment amount. Please adjust your cart.';
            } else {
                $receipt = 'nitika_order_' . time();
                $razorpayResult = createRazorpayOrder($razorpayKey, $razorpaySecret, $amount, $receipt);
                if (!empty($razorpayResult['order_id'])) {
                    $razorpayOrderId = $razorpayResult['order_id'];
                    $showRazorpayButton = true;
                    $checkoutMessage = 'Click the Razorpay button below to complete payment.';
                } else {
                    $checkoutMessage = 'Could not initialize Razorpay payment: ' . htmlspecialchars($razorpayResult['error']);
                }
            }
        } else {
            $checkoutMessage = 'Please complete all shipping details before paying.';
        }
    } else {
        $name = trim($_POST['name']);
        $address = trim($_POST['address']);
        $phone = trim($_POST['phone']);
        $parcel = trim($_POST['parcel_route']);
        if ($name && $address && $phone) {
            $orderComplete = placeOrder($conn, $cartItems, $name, $address, $phone, $parcel, $discountedSubtotal);
            if ($orderComplete) {
                clearCart();
                clearCouponSession();
            } else {
                $checkoutMessage = 'One or more products do not have enough stock to fulfill this order.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout — The Floral</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'includes/header.php'; ?>

<main style="max-width:1080px; margin:40px auto; padding:0 20px;">
    <div style="text-align:center; margin-bottom:32px;">
        <h1 style="font-family:var(--font-script); font-size:3.5rem; color:var(--accent-magenta);">Checkout</h1>
        <p style="color:var(--text-muted); font-size:1.05rem;">Provide delivery details for Nitika Store product delivery.</p>
    </div>

    <?php if ($checkoutMessage): ?>
        <div style="background:#E1BEE7; color:#4A148C; padding:14px 20px; border-radius:14px; margin-bottom:24px; font-weight:600; text-align:center;">
            <?php echo htmlspecialchars($checkoutMessage); ?>
        </div>
    <?php endif; ?>

    <?php if ($orderComplete): ?>
        <div style="background:#fff; border-radius:32px; padding:48px; text-align:center; box-shadow:var(--shadow-soft); border:1px solid var(--border-color); max-width:640px; margin:0 auto;">
            <div style="font-size:3.5rem; margin-bottom:16px;">🌸✨</div>
            <h2 style="font-family:var(--font-heading); font-size:2.2rem; color:var(--accent-magenta); margin-bottom:12px;">Order Placed Successfully!</h2>
            <p style="color:var(--text-muted); font-size:1.05rem; line-height:1.7; margin-bottom:24px;">
                Thank you for ordering with Nitika Store! Your selected products are being hand-picked and prepared for delivery.
            </p>
            <div style="display:flex; justify-content:center; gap:16px;">
                <a href="track.php" class="btn-magenta">Track Your Delivery 🚚</a>
                <a href="index.php" class="btn-outline-rose">Return Home</a>
            </div>
        </div>
    <?php elseif (empty($cartItems)): ?>
        <div style="background:#fff; border-radius:28px; padding:48px; text-align:center;">
            <h3>Your basket is empty.</h3>
            <a href="products.php" class="btn-magenta" style="display:inline-block; margin-top:16px;">Browse Products</a>
        </div>
    <?php else: ?>
        <div style="display:grid; grid-template-columns:1.1fr 0.9fr; gap:36px;" class="checkout-grid">
            <!-- Delivery Form -->
            <form method="POST" action="checkout.php" style="background:#fff; border-radius:28px; padding:32px; box-shadow:var(--shadow-soft); border:1px solid var(--border-color);">
                <h3 style="font-family:var(--font-heading); font-size:1.8rem; margin-bottom:20px; color:var(--text-main);">Recipient & Delivery Details</h3>

<input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($checkoutCsrfToken); ?>">

            <div style="margin-bottom:14px;">
                    <label style="display:block; font-weight:600; margin-bottom:6px;">Full Name / Recipient</label>
                    <input type="text" name="name" required placeholder="e.g. Sophia Rose" style="width:100%; padding:12px 16px; border-radius:14px; border:1px solid var(--border-color); font-family:var(--font-body);">
                </div>

                <div style="margin-bottom:14px;">
                    <label style="display:block; font-weight:600; margin-bottom:6px;">Delivery Address</label>
                    <textarea name="address" required placeholder="Full street, apartment, city & zip code" rows="3" style="width:100%; padding:12px 16px; border-radius:14px; border:1px solid var(--border-color); font-family:var(--font-body);"></textarea>
                </div>

                <div style="margin-bottom:14px;">
                    <label style="display:block; font-weight:600; margin-bottom:6px;">Contact Phone Number</label>
                    <input type="tel" name="phone" required placeholder="+91 98765 43210" style="width:100%; padding:12px 16px; border-radius:14px; border:1px solid var(--border-color); font-family:var(--font-body);">
                </div>

                <div style="margin-bottom:20px;">
                    <label style="display:block; font-weight:600; margin-bottom:6px;">Delivery Preference</label>
                    <select name="parcel_route" required style="width:100%; padding:12px 16px; border-radius:14px; border:1px solid var(--border-color); font-family:var(--font-body); background:#fff;">
                        <option value="Same-Day Express">Same-Day Express Hand Delivery (2-4 hours)</option>
                        <option value="Standard Scheduled">Standard Scheduled Morning Delivery</option>
                        <option value="Store Pickup">Pickup at Nitika Store Boutique</option>
                    </select>
                </div>

                <button type="submit" class="btn-magenta" style="width:100%; padding:16px; font-size:1.1rem; text-align:center;">Place Order</button>
                <button type="submit" name="payment_method" value="razorpay" class="btn-magenta" style="width:100%; padding:16px; font-size:1.1rem; text-align:center; margin-top:14px;">Pay ₹<?php echo number_format($discountedSubtotal, 2); ?> with Razorpay</button>
            </form>

            <?php if ($showRazorpayButton && $razorpayOrderId): ?>
                <div style="margin-top:20px; text-align:center;">
                    <button id="razorpayCheckoutBtn" type="button" class="btn-magenta" style="width:100%; padding:16px; font-size:1.1rem; text-align:center;">Open Razorpay Checkout</button>
                </div>
            <?php endif; ?>

            <!-- Order Summary -->
            <div style="background:#fff; border-radius:28px; padding:32px; box-shadow:var(--shadow-soft); border:1px solid var(--border-color); height:fit-content;">
                <h3 style="font-family:var(--font-heading); font-size:1.8rem; margin-bottom:20px; color:var(--text-main);">Summary</h3>

                <div style="margin-bottom:20px;">
                    <?php foreach ($cartItems as $item): ?>
                        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:12px;">
                            <div style="display:flex; align-items:center; gap:10px;">
                                <img src="<?php echo htmlspecialchars($item['image_url'] ?? 'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?auto=format&fit=crop&w=150&q=80'); ?>" style="width:40px; height:40px; border-radius:10px; object-fit:cover;" alt="<?php echo htmlspecialchars($item['name']); ?>">
                                <div>
                                    <div style="font-size:0.9rem; font-weight:600;"><?php echo htmlspecialchars($item['name']); ?></div>
                                    <div style="font-size:0.75rem; color:var(--text-muted);">Qty: <?php echo $item['quantity']; ?></div>
                                </div>
                            </div>
                            <span style="font-weight:700;">₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div style="border-top:1px solid var(--border-color); padding-top:16px;">
                    <div style="display:flex; justify-content:space-between; margin-bottom:6px; color:var(--text-muted);">
                        <span>Subtotal</span>
                        <span>₹<?php echo number_format($subtotal, 2); ?></span>
                    </div>
                    <?php if ($discountPercent > 0): ?>
                        <div style="display:flex; justify-content:space-between; margin-bottom:6px; color:var(--accent-magenta);">
                            <span>Discount (<?php echo $discountPercent; ?>% OFF)</span>
                            <span>-₹<?php echo number_format(round(($subtotal * $discountPercent) / 100, 2), 2); ?></span>
                        </div>
                    <?php endif; ?>
                    <div style="display:flex; justify-content:space-between; font-size:1.4rem; font-weight:800; color:var(--text-main); margin-top:12px;">
                        <span>Total Payable</span>
                        <span>₹<?php echo number_format($discountedSubtotal, 2); ?></span>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</main>

<?php include 'includes/footer.php'; ?>
<?php if ($showRazorpayButton && $razorpayOrderId): ?>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    document.getElementById('razorpayCheckoutBtn').addEventListener('click', function (e) {
        e.preventDefault();
        var options = {
            key: '<?php echo htmlspecialchars($razorpayKey); ?>',
            amount: <?php echo intval(round($discountedSubtotal * 100)); ?>,
            currency: 'INR',
            name: 'Nitika Store',
            description: 'Order payment',
            order_id: '<?php echo htmlspecialchars($razorpayOrderId); ?>',
            handler: function (response) {
                window.location = 'checkout.php?payment_status=success&payment_id=' + encodeURIComponent(response.razorpay_payment_id) + '&order_id=' + encodeURIComponent(response.razorpay_order_id) + '&signature=' + encodeURIComponent(response.razorpay_signature);
            },
            prefill: {
                name: '<?php echo htmlspecialchars($_SESSION['checkout_data']['name'] ?? ''); ?>',
                contact: '<?php echo htmlspecialchars($_SESSION['checkout_data']['phone'] ?? ''); ?>'
            },
            theme: {
                color: '#8E24AA'
            }
        };
        var rzp = new Razorpay(options);
        rzp.open();
    });
</script>
<?php endif; ?>
<script src="assets/js/main.js"></script>
</body>
</html>
