<?php
session_start();
require_once __DIR__ . '/includes/db.php';

$fpdfPath = __DIR__ . '/includes/fpdf.php';
if (!file_exists($fpdfPath)) {
    header('Content-Type: text/plain; charset=utf-8');
    echo 'FPDF library is missing. Download it from http://www.fpdf.org and place fpdf.php in the includes folder.';
    exit;
}
require_once $fpdfPath;

$orderId = intval($_GET['order_id'] ?? 0);
if ($orderId <= 0) {
    http_response_code(400);
    echo 'Invalid order_id provided.';
    exit;
}

if (!$conn) {
    http_response_code(500);
    echo 'Database connection failed.';
    exit;
}

$orderStmt = $conn->prepare(
    'SELECT id, customer_name, address, phone, parcel_route, total_amount, order_status, created_at FROM orders WHERE id = ? LIMIT 1'
);
$orderStmt->bind_param('i', $orderId);
$orderStmt->execute();
$orderResult = $orderStmt->get_result();
$order = $orderResult ? $orderResult->fetch_assoc() : null;
$orderStmt->close();

if (!$order) {
    http_response_code(404);
    echo 'Order not found.';
    exit;
}

$itemStmt = $conn->prepare(
    'SELECT product_id, product_name, price FROM order_items WHERE order_id = ?'
);
$itemStmt->bind_param('i', $orderId);
$itemStmt->execute();
$itemResult = $itemStmt->get_result();
$items = $itemResult ? $itemResult->fetch_all(MYSQLI_ASSOC) : [];
$itemStmt->close();

$groupedItems = [];
foreach ($items as $item) {
    $key = $item['product_name'];
    if (!isset($groupedItems[$key])) {
        $groupedItems[$key] = [
            'name' => $item['product_name'],
            'quantity' => 0,
            'price' => floatval($item['price']),
            'total' => 0.0,
        ];
    }
    $groupedItems[$key]['quantity'] += 1;
    $groupedItems[$key]['total'] += floatval($item['price']);
}

$invoiceNumber = 'NITIKA-' . str_pad($order['id'], 5, '0', STR_PAD_LEFT);
$issueDate = date('d M Y', strtotime($order['created_at'] ?? 'now'));

$pdf = new FPDF('P', 'mm', 'A4');
$pdf->AddPage();
$pdf->SetAutoPageBreak(true, 20);

$pdf->SetFont('Arial', 'B', 20);
$pdf->Cell(0, 12, 'Invoice', 0, 1, 'R');

$pdf->SetFont('Arial', '', 11);
$pdf->Cell(0, 6, 'Nitika Store', 0, 1, 'R');
$pdf->Cell(0, 6, 'Elegant shopping for home, fashion, and tech', 0, 1, 'R');
$pdf->Cell(0, 6, 'support@nitikastore.example', 0, 1, 'R');
$pdf->Ln(8);

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(40, 7, 'Invoice No:', 0, 0);
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 7, $invoiceNumber, 0, 1);
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(40, 7, 'Invoice Date:', 0, 0);
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 7, $issueDate, 0, 1);
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(40, 7, 'Order Status:', 0, 0);
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 7, $order['order_status'], 0, 1);
$pdf->Ln(10);

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 7, 'Bill To', 0, 1);
$pdf->SetFont('Arial', '', 11);
$pdf->MultiCell(0, 6, trim($order['customer_name'] . "\n" . $order['address'] . "\nPhone: " . $order['phone'] . "\nDelivery: " . $order['parcel_route']));
$pdf->Ln(8);

$pdf->SetFont('Arial', 'B', 11);
$pdf->SetFillColor(235, 235, 235);
$pdf->Cell(90, 8, 'Item', 1, 0, 'L', true);
$pdf->Cell(25, 8, 'Qty', 1, 0, 'C', true);
$pdf->Cell(35, 8, 'Unit Price', 1, 0, 'R', true);
$pdf->Cell(40, 8, 'Total', 1, 1, 'R', true);

$pdf->SetFont('Arial', '', 11);
if (empty($groupedItems)) {
    $pdf->Cell(190, 7, 'No items found for this order.', 1, 1, 'C');
} else {
    foreach ($groupedItems as $item) {
        $pdf->Cell(90, 7, $item['name'], 1, 0);
        $pdf->Cell(25, 7, $item['quantity'], 1, 0, 'C');
        $pdf->Cell(35, 7, '₹' . number_format($item['price'], 2), 1, 0, 'R');
        $pdf->Cell(40, 7, '₹' . number_format($item['total'], 2), 1, 1, 'R');
    }
}

$pdf->SetFont('Arial', 'B', 11);
$pdf->SetFillColor(245, 245, 245);
$pdf->Cell(90, 7, '', 0, 0);
$pdf->Cell(25, 7, '', 0, 0);
$pdf->Cell(35, 7, 'Subtotal', 1, 0, 'R', true);
$pdf->Cell(40, 7, '₹' . number_format($order['total_amount'], 2), 1, 1, 'R', true);

$pdf->Ln(10);
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 7, 'Thank you for shopping with Nitika Store!', 0, 1);
$pdf->SetFont('Arial', '', 10);
$pdf->MultiCell(0, 5, 'This invoice has been generated for your confirmed order. If you have any questions, please reach out to support@nitikastore.example.');

$fileName = 'invoice_' . $invoiceNumber . '.pdf';
$pdf->Output('D', $fileName);
exit;
