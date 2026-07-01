<?php
session_start();
require_once __DIR__ . '/includes/db.php';
$order = null;
$message = '';
$statuses = ['Processing', 'Dispatched', 'In-Transit', 'Delivered'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $orderId = intval($_POST['order_id'] ?? 0);
    if ($orderId > 0) {
        $stmt = $conn->prepare("SELECT id, customer_name, address, phone, parcel_route, total_amount, order_status, created_at FROM orders WHERE id = ?");
        $stmt->bind_param('i', $orderId);
        $stmt->execute();
        $order = $stmt->get_result()->fetch_assoc();
        if (!$order) {
            $message = 'Order not found. Please try a valid order number.';
        }
    } else {
        $message = 'Enter a valid order number.';
    }
}
$currentStatusIndex = 0;
if ($order && !empty($order['order_status'])) {
    $currentStatusIndex = array_search($order['order_status'], $statuses, true);
    if ($currentStatusIndex === false) {
        $currentStatusIndex = 0;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Track Order | NES</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include 'includes/header.php'; ?>
<main class="page-section">
    <div class="section-head"><h1>Track Your Order</h1><p>Enter your order number to view status and parcel route details.</p></div>
    <?php if ($message): ?><div class="alert"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>
    <form method="POST" action="track.php" class="form-card" style="max-width:500px; margin:auto;">
        <label>Order Number</label>
        <input type="number" name="order_id" required>
        <button class="btn-primary" type="submit">Lookup Order</button>
    </form>
    <?php if ($order): ?>
        <div class="policy-block" style="margin-top:24px;">
            <h2>Order #<?php echo $order['id']; ?></h2>
            <p><strong>Name:</strong> <?php echo htmlspecialchars($order['customer_name']); ?></p>
            <p><strong>Phone:</strong> <?php echo htmlspecialchars($order['phone']); ?></p>
            <p><strong>Route:</strong> <?php echo htmlspecialchars($order['parcel_route']); ?></p>
            <p><strong>Total:</strong> ₹<?php echo number_format($order['total_amount'], 2); ?></p>
            <p><strong>Placed:</strong> <?php echo htmlspecialchars($order['created_at']); ?></p>
            <div class="status-steps" style="margin-top:24px;">
                <?php foreach ($statuses as $index => $status): ?>
                    <?php $active = $index <= $currentStatusIndex; ?>
                    <div class="status-step <?php echo $active ? 'active' : ''; ?>">
                        <div class="status-dot"></div>
                        <span><?php echo htmlspecialchars($status); ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
            <p class="status-current"><strong>Current Status:</strong> <?php echo htmlspecialchars($order['order_status'] ?? 'Processing'); ?></p>
        </div>
    <?php endif; ?>
</main>
<?php include 'includes/footer.php'; ?>
</body>
</html>
