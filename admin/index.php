<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

if (!($_SESSION['is_admin'] ?? false)) {
    header('Location: login.php');
    exit;
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['stock_update'])) {
        $productId = intval($_POST['product_id'] ?? 0);
        $stock = intval($_POST['stock_count'] ?? 0);
        $stmt = $conn->prepare('UPDATE products SET stock_count = ? WHERE id = ?');
        $stmt->bind_param('ii', $stock, $productId);
        $stmt->execute();
        $message = 'Stock updated successfully.';
    }

    if (isset($_POST['status_update'])) {
        $orderId = intval($_POST['order_id'] ?? 0);
        $status = trim($_POST['order_status'] ?? 'Processing');
        $stmt = $conn->prepare('UPDATE orders SET order_status = ? WHERE id = ?');
        $stmt->bind_param('si', $status, $orderId);
        $stmt->execute();
        $message = 'Order status updated successfully.';
    }
}

$products = $conn->query('SELECT id, name, stock_count FROM products ORDER BY id ASC');
$orders = $conn->query('SELECT id, customer_name, order_status FROM orders ORDER BY id DESC');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | NES</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include __DIR__ . '/../includes/header.php'; ?>
<main class="page-section">
    <div class="section-head">
        <h1>Admin Dashboard</h1>
        <p>Manage stock availability and advance order progress.</p>
    </div>
    <?php if ($message): ?><div class="alert success"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>

    <div class="checkout-grid">
        <div class="checkout-summary">
            <h2>Update Stock</h2>
            <form method="POST" action="index.php">
                <label>Product</label>
                <select name="product_id" required>
                    <?php while ($product = $products->fetch_assoc()): ?>
                        <option value="<?php echo (int)$product['id']; ?>"><?php echo htmlspecialchars($product['name']); ?> (Stock: <?php echo (int)$product['stock_count']; ?>)</option>
                    <?php endwhile; ?>
                </select>
                <label>Stock Count</label>
                <input type="number" name="stock_count" min="0" required>
                <button type="submit" name="stock_update" class="btn-primary" style="margin-top:16px;">Save Stock</button>
            </form>
        </div>

        <div class="checkout-summary">
            <h2>Update Order Status</h2>
            <form method="POST" action="index.php">
                <label>Order</label>
                <select name="order_id" required>
                    <?php while ($order = $orders->fetch_assoc()): ?>
                        <option value="<?php echo (int)$order['id']; ?>">#<?php echo (int)$order['id']; ?> - <?php echo htmlspecialchars($order['customer_name']); ?> (<?php echo htmlspecialchars($order['order_status']); ?>)</option>
                    <?php endwhile; ?>
                </select>
                <label>Status</label>
                <select name="order_status" required>
                    <option value="Processing">Processing</option>
                    <option value="Dispatched">Dispatched</option>
                    <option value="In-Transit">In-Transit</option>
                    <option value="Delivered">Delivered</option>
                </select>
                <button type="submit" name="status_update" class="btn-primary" style="margin-top:16px;">Save Status</button>
            </form>
        </div>
    </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
