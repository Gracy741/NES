<?php
function getCategories($conn) {
    $result = $conn->query("SELECT id, name, slug, description FROM categories ORDER BY name");
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}
function getCategoryBySlug($conn, $slug) {
    $stmt = $conn->prepare("SELECT id, name, slug, description FROM categories WHERE slug = ?");
    $stmt->bind_param('s', $slug);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}
function getProductsByCategory($conn, $categoryId) {
    $stmt = $conn->prepare("SELECT p.id, p.name, p.short_desc, p.price FROM products p WHERE p.category_id = ?");
    $stmt->bind_param('i', $categoryId);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
function getFeaturedProducts($conn) {
    $result = $conn->query("SELECT id, name, short_desc, price FROM products ORDER BY id DESC LIMIT 6");
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}
function getProductById($conn, $id) {
    $stmt = $conn->prepare("SELECT p.id, p.name, p.short_desc, p.long_desc, p.price, c.name AS category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}
function ensureReviewVideoColumn($conn) {
    $result = $conn->query("SHOW COLUMNS FROM reviews LIKE 'video_url'");
    if ($result && $result->num_rows === 0) {
        $conn->query("ALTER TABLE reviews ADD COLUMN video_url VARCHAR(255) NULL");
    }
}
function getProductReviews($conn, $productId) {
    ensureReviewVideoColumn($conn);
    $stmt = $conn->prepare("SELECT reviewer, rating, comment, video_url FROM reviews WHERE product_id = ? ORDER BY id DESC");
    $stmt->bind_param('i', $productId);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
function addProductReview($conn, $productId, $reviewer, $rating, $comment, $videoUrl = '') {
    ensureReviewVideoColumn($conn);
    $stmt = $conn->prepare("INSERT INTO reviews (product_id, reviewer, rating, comment, video_url) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param('isiss', $productId, $reviewer, $rating, $comment, $videoUrl);
    return $stmt->execute();
}
function getVideoEmbedUrl($url) {
    $url = trim($url);
    if (!$url) {
        return '';
    }
    if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|v\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/', $url, $matches)) {
        return 'https://www.youtube.com/embed/' . $matches[1];
    }
    return filter_var($url, FILTER_VALIDATE_URL) ? $url : '';
}
function loginUser($conn, $email, $password) {
    $stmt = $conn->prepare("SELECT id, password FROM users WHERE email = ? LIMIT 1");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        return true;
    }
    return false;
}
function registerUser($conn, $name, $email, $password) {
    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        return false;
    }
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        return false;
    }
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param('sss', $name, $email, $hash);
    return $stmt->execute();
}
function addCartItem($conn, $productId = null, $quantity = 1) {
    if ($productId === null) {
        $productId = intval($conn);
        $conn = $GLOBALS['conn'] ?? null;
    }
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    if ($conn) {
        $stmt = $conn->prepare("SELECT stock_count FROM products WHERE id = ?");
        $stmt->bind_param('i', $productId);
        $stmt->execute();
        $product = $stmt->get_result()->fetch_assoc();
        if (!$product || (int)$product['stock_count'] <= 0) {
            return false;
        }
    }
    $quantity = max(1, intval($quantity));
    if (!empty($_SESSION['cart'][$productId])) {
        $_SESSION['cart'][$productId] += $quantity;
    } else {
        $_SESSION['cart'][$productId] = $quantity;
    }
    return true;
}
function removeCartItem($productId) {
    if (!empty($_SESSION['cart'][$productId])) {
        unset($_SESSION['cart'][$productId]);
    }
}
function updateCartItem($conn, $productId = null, $quantity = 0) {
    if ($productId === null) {
        $productId = intval($conn);
        $conn = $GLOBALS['conn'] ?? null;
        $quantity = 0;
    } else {
        $quantity = max(0, intval($productId));
        $productId = intval($conn);
        $conn = $GLOBALS['conn'] ?? null;
    }
    if ($quantity <= 0) {
        removeCartItem($productId);
        return true;
    }
    if ($conn) {
        $stmt = $conn->prepare("SELECT stock_count FROM products WHERE id = ?");
        $stmt->bind_param('i', $productId);
        $stmt->execute();
        $product = $stmt->get_result()->fetch_assoc();
        if (!$product || (int)$product['stock_count'] <= 0) {
            removeCartItem($productId);
            return false;
        }
    }
    $_SESSION['cart'][$productId] = $quantity;
    return true;
}
function getCartItems() {
    global $conn;
    $items = [];
    if (!empty($_SESSION['cart'])) {
        $ids = array_keys($_SESSION['cart']);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $conn->prepare("SELECT id, name, short_desc, price, stock_count FROM products WHERE id IN ($placeholders)");
        $types = str_repeat('i', count($ids));
        $stmt->bind_param($types, ...$ids);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        foreach ($rows as $row) {
            $row['quantity'] = $_SESSION['cart'][$row['id']] ?? 1;
            $row['total_price'] = $row['price'] * $row['quantity'];
            $items[] = $row;
        }
    }
    return $items;
}
function calculateCartTotal($items) {
    $total = 0;
    foreach ($items as $item) {
        $total += ($item['price'] * ($item['quantity'] ?? 1));
    }
    return $total;
}
function getCouponByCode($conn, $code) {
    $stmt = $conn->prepare("SELECT code, discount_percent, expiry_date FROM coupons WHERE code = ? AND expiry_date >= CURDATE() LIMIT 1");
    $stmt->bind_param('s', $code);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}
function calculateDiscountedTotal($subtotal, $discountPercent) {
    $percent = max(0, min(100, intval($discountPercent)));
    $discountAmount = round(($subtotal * $percent) / 100, 2);
    return round($subtotal - $discountAmount, 2);
}
function placeOrder($conn, $items, $name, $address, $phone, $parcelRoute, $discountedTotal = null) {
    $total = $discountedTotal !== null ? $discountedTotal : calculateCartTotal($items);
    foreach ($items as $item) {
        $quantity = max(1, intval($item['quantity'] ?? 1));
        $stockStmt = $conn->prepare("SELECT stock_count FROM products WHERE id = ?");
        $stockStmt->bind_param('i', $item['id']);
        $stockStmt->execute();
        $stockRow = $stockStmt->get_result()->fetch_assoc();
        if (!$stockRow || (int)$stockRow['stock_count'] < $quantity) {
            return false;
        }
    }
    $stmt = $conn->prepare("INSERT INTO orders (customer_name, address, phone, parcel_route, total_amount, order_status, created_at) VALUES (?, ?, ?, ?, ?, 'Processing', NOW())");
    $stmt->bind_param('ssssd', $name, $address, $phone, $parcelRoute, $total);
    if (!$stmt->execute()) {
        return false;
    }
    $orderId = $stmt->insert_id;
    foreach ($items as $item) {
        $quantity = max(1, intval($item['quantity'] ?? 1));
        $stmtItem = $conn->prepare("INSERT INTO order_items (order_id, product_id, product_name, price) VALUES (?, ?, ?, ?)");
        $stmtItem->bind_param('iisd', $orderId, $item['id'], $item['name'], $item['price']);
        $stmtItem->execute();
        $stockUpdate = $conn->prepare("UPDATE products SET stock_count = GREATEST(stock_count - ?, 0) WHERE id = ?");
        $stockUpdate->bind_param('ii', $quantity, $item['id']);
        $stockUpdate->execute();
    }
    return true;
}
function clearCart() {
    unset($_SESSION['cart']);
}
function clearCouponSession() {
    unset($_SESSION['coupon_code'], $_SESSION['coupon_discount_percent']);
}
