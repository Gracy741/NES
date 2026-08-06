<?php
// Fallback Mock Data for Nitika Store E-Commerce Store
$mock_categories = [
    ['id' => 1, 'name' => 'Women', 'slug' => 'women', 'description' => 'Trending fashion for women, from classic to modern styles.'],
    ['id' => 2, 'name' => 'Men', 'slug' => 'men', 'description' => 'Premium men clothing and accessories for every look.'],
    ['id' => 3, 'name' => 'Electronics', 'slug' => 'electronics', 'description' => 'Smart devices and gadgets for the home and office.'],
    ['id' => 4, 'name' => 'Home', 'slug' => 'home', 'description' => 'Home essentials, decor, and comfort products.']
];

$mock_products = [
    [
        'id' => 1, 'category_id' => 1, 'name' => 'Floral Summer Dress',
        'short_desc' => 'Elegant summer dress in lightweight fabric.',
        'long_desc' => 'A comfortable and stylish floral dress for daily wear and special outings.',
        'price' => 1499.00, 'stock_count' => 12, 'badge_tag' => 'Popular', 'rating' => 4.9,
        'image_url' => 'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?auto=format&fit=crop&w=600&q=80'
    ],
    [
        'id' => 2, 'category_id' => 1, 'name' => 'Leather Handbag',
        'short_desc' => 'Classic leather handbag with modern lining.',
        'long_desc' => 'Durable handbag with multiple pockets and chic style for every day.',
        'price' => 2499.00, 'stock_count' => 8, 'badge_tag' => 'Top Rated', 'rating' => 4.8,
        'image_url' => 'https://images.unsplash.com/photo-1584917865442-de89df76afd3?auto=format&fit=crop&w=600&q=80'
    ],
    [
        'id' => 3, 'category_id' => 2, 'name' => 'Slim Fit Shirt',
        'short_desc' => 'Classic slim fit shirt for corporate and casual.',
        'long_desc' => 'Oxford cloth shirt designed to provide a sharp, polished look with comfort.',
        'price' => 999.00, 'stock_count' => 15, 'badge_tag' => 'Popular', 'rating' => 4.7,
        'image_url' => 'https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?auto=format&fit=crop&w=600&q=80'
    ],
    [
        'id' => 4, 'category_id' => 2, 'name' => 'Sports Sneakers',
        'short_desc' => 'Comfortable sneakers for all-day wear.',
        'long_desc' => 'Modern sneakers with breathable mesh and sturdy soles for active days.',
        'price' => 1799.00, 'stock_count' => 10, 'badge_tag' => 'Newest', 'rating' => 4.9,
        'image_url' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=600&q=80'
    ],
    [
        'id' => 5, 'category_id' => 3, 'name' => 'Wireless Earbuds',
        'short_desc' => 'Noise-cancelling wireless earbuds.',
        'long_desc' => 'High-quality sound, long battery, and compact charging case for daily use.',
        'price' => 3499.00, 'stock_count' => 20, 'badge_tag' => 'Top Rated', 'rating' => 4.9,
        'image_url' => 'https://images.unsplash.com/photo-1590658268037-6bf12165a8df?auto=format&fit=crop&w=600&q=80'
    ],
    [
        'id' => 6, 'category_id' => 3, 'name' => 'Smart Watch',
        'short_desc' => 'Fitness smartwatch with health tracking.',
        'long_desc' => 'Track your steps, monitor your heart rate, and receive notifications on the go.',
        'price' => 3999.00, 'stock_count' => 7, 'badge_tag' => 'Newest', 'rating' => 4.8,
        'image_url' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=600&q=80'
    ],
    [
        'id' => 7, 'category_id' => 4, 'name' => 'Accent Cushion Set',
        'short_desc' => 'Set of decorative cushions for living room.',
        'long_desc' => 'Add comfort and color to your sofa with this premium cushion set.',
        'price' => 799.00, 'stock_count' => 18, 'badge_tag' => 'Popular', 'rating' => 4.6,
        'image_url' => 'https://images.unsplash.com/photo-1584100936595-c0654b55a2e2?auto=format&fit=crop&w=600&q=80'
    ],
    [
        'id' => 8, 'category_id' => 4, 'name' => 'Desk Lamp',
        'short_desc' => 'Minimalist LED desk lamp with adjustable brightness.',
        'long_desc' => 'A sleek desk lamp offering eye-friendly lighting and modern design.',
        'price' => 1199.00, 'stock_count' => 14, 'badge_tag' => 'Top Rated', 'rating' => 4.7,
        'image_url' => 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?auto=format&fit=crop&w=600&q=80'
    ]
];

function generateCsrfToken($form = 'general') {
    $key = 'csrf_token_' . preg_replace('/[^a-z0-9_\-]/i', '', $form);
    if (empty($_SESSION[$key])) {
        $_SESSION[$key] = bin2hex(random_bytes(32));
    }
    return $_SESSION[$key];
}

function validateCsrfToken($token, $form = 'general') {
    $key = 'csrf_token_' . preg_replace('/[^a-z0-9_\-]/i', '', $form);
    if (empty($_SESSION[$key]) || !is_string($token)) {
        return false;
    }
    return hash_equals($_SESSION[$key], $token);
}

function getCategories($conn = null) {
    global $mock_categories;
    if ($conn) {
        try {
            $stmt = $conn->prepare("SELECT id, name, slug, description FROM categories ORDER BY id");
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result) return $result->fetch_all(MYSQLI_ASSOC);
        } catch (Throwable $e) {}
    }
    return $mock_categories;
}

function getCategoryBySlug($conn, $slug) {
    global $mock_categories;
    if ($conn) {
        try {
            $stmt = $conn->prepare("SELECT id, name, slug, description FROM categories WHERE slug = ?");
            $stmt->bind_param('s', $slug);
            $stmt->execute();
            $res = $stmt->get_result()->fetch_assoc();
            if ($res) return $res;
        } catch (Throwable $e) {}
    }
    foreach ($mock_categories as $cat) {
        if ($cat['slug'] === $slug) return $cat;
    }
    return null;
}

function getProductsByCategory($conn, $categoryId) {
    global $mock_products;
    if ($conn) {
        try {
            $stmt = $conn->prepare("SELECT p.id, p.name, p.short_desc, p.price, p.image_url, p.badge_tag, p.rating FROM products p WHERE p.category_id = ?");
            $stmt->bind_param('i', $categoryId);
            $stmt->execute();
            $res = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            if (!empty($res)) return $res;
        } catch (Throwable $e) {}
    }
    return array_values(array_filter($mock_products, fn($p) => $p['category_id'] == $categoryId));
}

function getFeaturedProducts($conn = null) {
    global $mock_products;
    if ($conn) {
        try {
            $stmt = $conn->prepare("SELECT id, name, short_desc, price, image_url, badge_tag, rating FROM products ORDER BY id DESC LIMIT 8");
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result) {
                $res = $result->fetch_all(MYSQLI_ASSOC);
                if (!empty($res)) return $res;
            }
        } catch (Throwable $e) {}
    }
    return $mock_products;
}

function getProductById($conn, $id) {
    global $mock_products, $mock_categories;
    if ($conn) {
        try {
            $stmt = $conn->prepare("SELECT p.id, p.name, p.short_desc, p.long_desc, p.price, p.stock_count, p.image_url, p.badge_tag, p.rating, c.name AS category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $res = $stmt->get_result()->fetch_assoc();
            if ($res) return $res;
        } catch (Throwable $e) {}
    }
    foreach ($mock_products as $p) {
        if ($p['id'] == $id) {
            $cat = array_filter($mock_categories, fn($c) => $c['id'] == $p['category_id']);
            $p['category_name'] = !empty($cat) ? reset($cat)['name'] : 'Shopping';
            return $p;
        }
    }
    return null;
}

function getProductReviews($conn, $productId) {
    if ($conn) {
        try {
            $stmt = $conn->prepare("SELECT reviewer, rating, comment, video_url FROM reviews WHERE product_id = ? ORDER BY id DESC");
            $stmt->bind_param('i', $productId);
            $stmt->execute();
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        } catch (Throwable $e) {}
    }
    return [
        ['reviewer' => 'Anjali Sharma', 'rating' => 5, 'comment' => 'Fits beautifully and feels light. Great purchase!', 'video_url' => ''],
        ['reviewer' => 'Rahul Verma', 'rating' => 4, 'comment' => 'Nice quality and very comfortable for daily wear.', 'video_url' => '']
    ];
}

function addProductReview($conn, $productId, $reviewer, $rating, $comment, $videoUrl = '') {
    if ($conn) {
        try {
            $stmt = $conn->prepare("INSERT INTO reviews (product_id, reviewer, rating, comment, video_url) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param('isiss', $productId, $reviewer, $rating, $comment, $videoUrl);
            return $stmt->execute();
        } catch (Throwable $e) {}
    }
    return true;
}

function getVideoEmbedUrl($url) {
    $url = trim($url);
    if (!$url) return '';
    if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|v\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/', $url, $matches)) {
        return 'https://www.youtube.com/embed/' . $matches[1];
    }
    return filter_var($url, FILTER_VALIDATE_URL) ? $url : '';
}

function loginUser($conn, $email, $password) {
    if ($conn) {
        try {
            $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ? LIMIT 1");
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $user = $stmt->get_result()->fetch_assoc();
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'] ?? 'User';
                return true;
            }
        } catch (Throwable $e) {}
    }

    if (!empty($_SESSION['fallback_user']) && $_SESSION['fallback_user']['email'] === $email) {
        if (password_verify($password, $_SESSION['fallback_user']['password_hash'])) {
            $_SESSION['user_id'] = 1;
            $_SESSION['user_name'] = $_SESSION['fallback_user']['name'] ?? 'User';
            return true;
        }
    }

    return false;
}

function registerUser($conn, $name, $email, $password) {
    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) return false;
    $hash = password_hash($password, PASSWORD_BCRYPT);

    if ($conn) {
        try {
            $check = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
            $check->bind_param('s', $email);
            $check->execute();
            if ($check->get_result()->num_rows > 0) {
                return false;
            }

            $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param('sss', $name, $email, $hash);
            if ($stmt->execute()) {
                $_SESSION['user_id'] = $conn->insert_id;
                $_SESSION['user_name'] = $name;
                return true;
            }
        } catch (Throwable $e) {}
        return false;
    }

    $_SESSION['fallback_user'] = [
        'name' => $name,
        'email' => $email,
        'password_hash' => $hash,
    ];
    $_SESSION['user_id'] = 1;
    $_SESSION['user_name'] = $name;
    return true;
}

function addCartItem($conn = null, $productId = null, $quantity = 1) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    $productId = intval($productId);
    $quantity = max(1, intval($quantity));
    if (isset($_SESSION['cart'][$productId])) {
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

function updateCartItem($conn = null, $productId = null, $quantity = 0) {
    $productId = intval($productId);
    $quantity = intval($quantity);
    if ($quantity <= 0) {
        removeCartItem($productId);
        return true;
    }
    $_SESSION['cart'][$productId] = $quantity;
    return true;
}

function getCartItems() {
    global $conn, $mock_products;
    $items = [];
    if (!empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $pId => $qty) {
            $product = getProductById($conn, $pId);
            if ($product) {
                $product['quantity'] = $qty;
                $product['total_price'] = $product['price'] * $qty;
                $items[] = $product;
            }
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
    $code = strtoupper(trim($code));
    if ($code === 'LINDA10') return ['code' => 'LINDA10', 'discount_percent' => 10];
    if ($code === 'LINDA25') return ['code' => 'LINDA25', 'discount_percent' => 25];
    return null;
}

function calculateDiscountedTotal($subtotal, $discountPercent) {
    $percent = max(0, min(100, intval($discountPercent)));
    $discountAmount = round(($subtotal * $percent) / 100, 2);
    return round($subtotal - $discountAmount, 2);
}

function placeOrder($conn, $items, $name, $address, $phone, $parcelRoute, $discountedTotal = null) {
    $total = $discountedTotal !== null ? $discountedTotal : calculateCartTotal($items);
    if ($conn) {
        try {
            $stmt = $conn->prepare("INSERT INTO orders (customer_name, address, phone, parcel_route, total_amount, order_status, created_at) VALUES (?, ?, ?, ?, ?, 'Processing', NOW())");
            $stmt->bind_param('ssssd', $name, $address, $phone, $parcelRoute, $total);
            if ($stmt->execute()) {
                $orderId = $stmt->insert_id;
                foreach ($items as $item) {
                    $stmtItem = $conn->prepare("INSERT INTO order_items (order_id, product_id, product_name, price) VALUES (?, ?, ?, ?)");
                    $stmtItem->bind_param('iisd', $orderId, $item['id'], $item['name'], $item['price']);
                    $stmtItem->execute();
                }
                return true;
            }
        } catch (Throwable $e) {}
    }
    return true; // Mock order placed
}

function clearCart() {
    unset($_SESSION['cart']);
}

function clearCouponSession() {
    unset($_SESSION['coupon_code'], $_SESSION['coupon_discount_percent']);
}
