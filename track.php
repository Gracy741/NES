<?php
session_start();
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$inputOrderId = trim($_GET['order_id'] ?? '');
$orderNum = htmlspecialchars($inputOrderId);
$orderFound = false;
$order = null;
$orderStage = 1;
$estimatedDelivery = 'Within 2 business days';

if ($inputOrderId !== '' && $conn) {
    $cleanOrderId = 0;
    if (preg_match('/(\d+)$/', $inputOrderId, $matches)) {
        $cleanOrderId = intval($matches[1]);
    }
    if ($cleanOrderId > 0) {
        $orderStmt = $conn->prepare('SELECT id, customer_name, address, phone, parcel_route, total_amount, order_status, created_at FROM orders WHERE id = ? LIMIT 1');
        $orderStmt->bind_param('i', $cleanOrderId);
        $orderStmt->execute();
        $orderResult = $orderStmt->get_result();
        $order = $orderResult ? $orderResult->fetch_assoc() : null;
        $orderStmt->close();
        if ($order) {
            $orderFound = true;
            $status = strtolower($order['order_status']);
            if (str_contains($status, 'delivered')) {
                $orderStage = 3;
                $estimatedDelivery = 'Delivered - Thank you!';
            } elseif (str_contains($status, 'shipped') || str_contains($status, 'transit') || str_contains($status, 'out for delivery')) {
                $orderStage = 2;
                $estimatedDelivery = 'Arriving later today';
            } else {
                $orderStage = 1;
                $estimatedDelivery = 'Preparing your order for shipment';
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
    <title>Track Delivery — The Floral</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/timeline.css">
</head>
<body>

<?php include 'includes/header.php'; ?>

<main style="max-width:800px; margin:40px auto; padding:0 20px;">
    <div style="text-align:center; margin-bottom:32px;">
        <h1 style="font-family:var(--font-script); font-size:3.5rem; color:var(--accent-magenta);">Live Delivery Tracker</h1>
        <p style="color:var(--text-muted); font-size:1.05rem;">Track Nitika Store fresh hand-delivery from studio to doorstep.</p>
    </div>

    <div style="background:#fff; border-radius:28px; padding:32px; box-shadow:var(--shadow-soft); border:1px solid var(--border-color); margin-bottom:32px;">
        <form method="GET" action="track.php" style="display:flex; gap:12px; margin-bottom:24px;">
            <input type="text" name="order_id" value="<?php echo htmlspecialchars($orderNum); ?>" placeholder="Enter Order ID (e.g. FLO-9821)" style="flex-grow:1; padding:14px 18px; border-radius:99px; border:1px solid var(--border-color); font-family:var(--font-body); outline:none;">
            <button type="submit" class="btn-magenta">Track Status</button>
        </form>

        <div class="track-container">
            <?php if ($orderFound): ?>
                <div class="track-title">Order #<?php echo htmlspecialchars($order['id']); ?> Status</div>
                <div class="track-subtitle">Current status: <?php echo htmlspecialchars($order['order_status']); ?></div>

                <div class="timeline" data-stage="<?php echo $orderStage; ?>">
                    <?php
                        $steps = [
                            ['label' => 'Placed', 'text' => 'Order confirmed and handpicked by our team.'],
                            ['label' => 'Shipped', 'text' => 'Package has left the Nitika Store studio.'],
                            ['label' => 'Delivered', 'text' => 'Your order is on the final delivery route.'],
                        ];
                        foreach ($steps as $index => $step):
                            $stepNumber = $index + 1;
                            $stateClass = $stepNumber < $orderStage ? 'is-complete' : ($stepNumber === $orderStage ? 'is-active' : '');
                    ?>
                        <article class="timeline-step <?php echo $stateClass; ?>">
                            <span class="step-icon"><?php echo $stepNumber; ?></span>
                            <strong class="step-label"><?php echo htmlspecialchars($step['label']); ?></strong>
                            <span class="step-text"><?php echo htmlspecialchars($step['text']); ?></span>
                        </article>
                    <?php endforeach; ?>
                </div>

                <div class="timeline-meta">
                    <span><strong>Estimated delivery:</strong> <?php echo htmlspecialchars($estimatedDelivery); ?></span>
                    <span><strong>Order total:</strong> ₹<?php echo number_format($order['total_amount'], 2); ?></span>
                </div>
            <?php elseif ($orderNum !== ''): ?>
                <div class="track-message">No order was found for <strong><?php echo $orderNum; ?></strong>. Please verify your order number and try again.</div>
            <?php else: ?>
                <div class="track-message">Type your order ID above to get a visual delivery update.</div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
<script src="assets/js/main.js"></script>
</body>
</html>
