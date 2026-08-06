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

// Daily sales for the last 7 days
$dailyLabels = [];
$dailyTotals = [];
$dailyMap = [];
$dailyStmt = $conn->prepare(
    "SELECT DATE(created_at) AS day, SUM(total_amount) AS total FROM orders WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) GROUP BY DATE(created_at) ORDER BY DATE(created_at)"
);
$dailyStmt->execute();
$dailyResult = $dailyStmt->get_result();
while ($row = $dailyResult->fetch_assoc()) {
    $dailyMap[$row['day']] = floatval($row['total']);
}
$dailyStmt->close();

$startDay = new DateTime('today -6 days');
$endDay = new DateTime('today');
$interval = new DateInterval('P1D');
$period = new DatePeriod($startDay, $interval, $endDay->modify('+1 day'));
foreach ($period as $day) {
    $label = $day->format('M j');
    $dailyLabels[] = $label;
    $dailyTotals[] = $dailyMap[$day->format('Y-m-d')] ?? 0;
}

// Monthly sales for the last 6 months
$monthlyLabels = [];
$monthlyTotals = [];
$monthlyMap = [];
$monthlyStmt = $conn->prepare(
    "SELECT DATE_FORMAT(created_at, '%Y-%m') AS month, SUM(total_amount) AS total FROM orders WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 5 MONTH) GROUP BY DATE_FORMAT(created_at, '%Y-%m') ORDER BY month"
);
$monthlyStmt->execute();
$monthlyResult = $monthlyStmt->get_result();
while ($row = $monthlyResult->fetch_assoc()) {
    $monthlyMap[$row['month']] = floatval($row['total']);
}
$monthlyStmt->close();

$startMonth = new DateTime('first day of this month');
$startMonth->modify('-5 months');
$endMonth = (clone $startMonth)->modify('+6 months');
$intervalMonth = new DateInterval('P1M');
$periodMonth = new DatePeriod($startMonth, $intervalMonth, $endMonth);
foreach ($periodMonth as $month) {
    $label = $month->format('M Y');
    $monthlyLabels[] = $label;
    $monthKey = $month->format('Y-m');
    $monthlyTotals[] = $monthlyMap[$monthKey] ?? 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | Nitika Store</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<?php include __DIR__ . '/../includes/header.php'; ?>
<main class="page-section">
    <div class="section-head">
        <h1>Admin Dashboard</h1>
        <p>Manage stock availability and advance order progress.</p>
    </div>
    <?php if ($message): ?><div class="alert success"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>

    <div class="checkout-grid" style="grid-template-columns:1fr 1fr; gap:24px; margin-bottom:32px; align-items:start;">
        <div class="checkout-summary">
            <h2>Daily Sales</h2>
            <canvas id="dailySalesChart" height="260"></canvas>
        </div>
        <div class="checkout-summary">
            <h2>Monthly Sales</h2>
            <canvas id="monthlySalesChart" height="260"></canvas>
        </div>
    </div>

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
<script>
    const dailySalesData = <?php echo json_encode($dailyTotals, JSON_NUMERIC_CHECK); ?>;
    const dailySalesLabels = <?php echo json_encode($dailyLabels); ?>;
    const monthlySalesData = <?php echo json_encode($monthlyTotals, JSON_NUMERIC_CHECK); ?>;
    const monthlySalesLabels = <?php echo json_encode($monthlyLabels); ?>;

    function createBarChart(ctx, labels, data, label) {
        return new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: label,
                    data: data,
                    backgroundColor: 'rgba(156, 39, 176, 0.6)',
                    borderColor: 'rgba(124, 77, 255, 0.9)',
                    borderWidth: 1,
                    hoverBackgroundColor: 'rgba(156, 39, 176, 0.8)',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: '#42284e' }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: '#42284e',
                            callback: value => '₹' + value
                        },
                        grid: { color: 'rgba(156, 39, 176, 0.12)' }
                    }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Sales: ₹' + context.parsed.y.toFixed(2);
                            }
                        }
                    }
                }
            }
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        const dailyCtx = document.getElementById('dailySalesChart').getContext('2d');
        const monthlyCtx = document.getElementById('monthlySalesChart').getContext('2d');
        createBarChart(dailyCtx, dailySalesLabels, dailySalesData, 'Daily Sales');
        createBarChart(monthlyCtx, monthlySalesLabels, monthlySalesData, 'Monthly Sales');
    });
</script>
</body>
</html>
