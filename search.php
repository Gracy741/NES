<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$query = trim($_GET['q'] ?? '');
if ($query === '') {
    echo json_encode(['items' => []]);
    exit;
}

$items = [];
$searchTerm = '%' . strtolower($query) . '%';

if ($conn) {
    try {
        $stmt = $conn->prepare("SELECT id, name, short_desc, price, image_url FROM products WHERE LOWER(name) LIKE ? OR LOWER(short_desc) LIKE ? OR LOWER(long_desc) LIKE ? LIMIT 10");
        if ($stmt) {
            $stmt->bind_param('sss', $searchTerm, $searchTerm, $searchTerm);
            $stmt->execute();
            $result = $stmt->get_result();
            while ($row = $result->fetch_assoc()) {
                $items[] = [
                    'id' => (int)$row['id'],
                    'name' => $row['name'],
                    'short_desc' => $row['short_desc'],
                    'price' => (float)$row['price'],
                    'image_url' => $row['image_url'] ?: 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=150&q=80',
                ];
            }
        }
    } catch (Throwable $e) {
        $items = [];
    }
}

if (empty($items)) {
    global $mock_products;
    foreach ($mock_products as $product) {
        $haystack = strtolower($product['name'] . ' ' . $product['short_desc'] . ' ' . $product['long_desc']);
        if (strpos($haystack, strtolower($query)) !== false) {
            $items[] = [
                'id' => $product['id'],
                'name' => $product['name'],
                'short_desc' => $product['short_desc'],
                'price' => $product['price'],
                'image_url' => $product['image_url'],
            ];
            if (count($items) >= 10) {
                break;
            }
        }
    }
}

echo json_encode(['items' => $items]);
