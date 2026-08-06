<?php
session_start();
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$productId = intval($_GET['id'] ?? 1);
$message = '';
$product = getProductById($conn, $productId);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $product) {
    $reviewer = trim($_POST['reviewer'] ?? '');
    $rating = intval($_POST['rating'] ?? 0);
    $comment = trim($_POST['comment'] ?? '');
    if ($reviewer && $rating > 0 && $rating <= 5 && $comment) {
        if (addProductReview($conn, $productId, $reviewer, $rating, $comment)) {
            $message = 'Thank you! Your review has been published ✨';
        } else {
            $message = 'Unable to submit review right now. Please try again.';
        }
    } else {
        $message = 'Please fill out all fields and provide a rating between 1 and 5.';
    }
}

$reviews = $product ? getProductReviews($conn, $productId) : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $product ? htmlspecialchars($product['name']) : 'Product Details'; ?> — The Floral</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'includes/header.php'; ?>

<main style="max-width:1240px; margin:40px auto; padding:0 20px;">
    <?php if (!$product): ?>
        <div style="background:#fff; padding:40px; border-radius:24px; text-align:center;">
            <h2>Product not found.</h2>
            <a href="products.php" class="btn-magenta" style="display:inline-block; margin-top:16px;">Browse All Products</a>
        </div>
    <?php else: ?>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:48px; background:#fff; border-radius:32px; padding:36px; box-shadow:var(--shadow-soft); border:1px solid var(--border-color);" class="product-detail-grid">
            <!-- Large Image Showcase -->
            <div style="position:relative; border-radius:24px; overflow:hidden; min-height:440px; background:var(--bg-secondary);">
                <img src="<?php echo htmlspecialchars($product['image_url'] ?? 'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?auto=format&fit=crop&w=800&q=80'); ?>" style="width:100%; height:100%; object-fit:cover;" alt="<?php echo htmlspecialchars($product['name']); ?>">
                <span class="card-badge" style="font-size:0.85rem; padding:6px 16px; top:18px; left:18px;">
                    <?php echo htmlspecialchars($product['badge_tag'] ?? 'Popular'); ?>
                </span>
            </div>

            <!-- Product Info & Actions -->
            <div style="display:flex; flex-direction:column; justify-content:center;">
                <div style="font-size:0.85rem; text-transform:uppercase; letter-spacing:1px; color:var(--accent-magenta); font-weight:700; margin-bottom:8px;">
                    <?php echo htmlspecialchars($product['category_name'] ?? 'Product'); ?> • ★ <?php echo $product['rating'] ?? '4.9'; ?>
                </div>

                <h1 style="font-family:var(--font-heading); font-size:2.6rem; color:var(--text-main); line-height:1.1; margin-bottom:14px;">
                    <?php echo htmlspecialchars($product['name']); ?>
                </h1>

                <p style="color:var(--text-muted); font-size:1.05rem; line-height:1.7; margin-bottom:24px;">
                    <?php echo htmlspecialchars($product['long_desc']); ?>
                </p>

                <div style="display:flex; align-items:baseline; gap:16px; margin-bottom:24px;">
                    <span style="font-size:2.2rem; font-weight:800; color:var(--text-main);">₹<?php echo number_format($product['price'], 2); ?></span>
                    <span style="color:#2e7d32; font-size:0.9rem; font-weight:700;">In Stock (<?php echo $product['stock_count'] ?? 20; ?> available)</span>
                </div>

                <!-- Custom Ribbon & Gift Card Text Option -->
                <div style="background:var(--bg-primary); border-radius:18px; padding:18px; margin-bottom:24px; border:1px solid var(--border-color);">
                    <label style="font-size:0.85rem; font-weight:700; color:var(--text-main); display:block; margin-bottom:6px;">Select Satin Ribbon Color</label>
                    <select style="width:100%; padding:10px 14px; border-radius:12px; border:1px solid var(--border-color); background:#fff; font-family:var(--font-body); margin-bottom:12px;">
                        <option>Blush Pink Satin (Signature)</option>
                        <option>Deep Burgundy Velvet</option>
                        <option>Gold Silk Ribbon</option>
                        <option>Classic Ivory Satin</option>
                    </select>

                    <label style="font-size:0.85rem; font-weight:700; color:var(--text-main); display:block; margin-bottom:6px;">Personalized Message Card (Optional)</label>
                    <input type="text" placeholder="Write message to recipient..." style="width:100%; padding:10px 14px; border-radius:12px; border:1px solid var(--border-color); background:#fff; font-family:var(--font-body);">
                </div>

                <div style="display:flex; gap:16px; flex-wrap:wrap;">
                    <button type="button" class="btn-magenta btn-add-cart" data-id="<?php echo $product['id']; ?>" data-title="<?php echo htmlspecialchars($product['name']); ?>" data-price="<?php echo $product['price']; ?>" data-img="<?php echo htmlspecialchars($product['image_url']); ?>" style="flex-grow:1; text-align:center; padding:16px;">
                        Add to Cart
                    </button>
                    <a href="products.php" class="btn-outline-rose">Browse More</a>
                </div>
            </div>
        </div>

        <!-- Customer Reviews -->
        <section style="margin-top:60px; background:#fff; border-radius:32px; padding:36px; box-shadow:var(--shadow-soft); border:1px solid var(--border-color);">
            <h2 style="font-family:var(--font-heading); font-size:2rem; color:var(--text-main); margin-bottom:24px;">
                Customer Reviews & Unboxing
            </h2>

            <?php if ($message): ?>
                <div style="background:#E1BEE7; color:#4A148C; padding:14px 20px; border-radius:14px; margin-bottom:24px; font-weight:600;">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(280px, 1fr)); gap:20px; margin-bottom:40px;">
                <?php foreach ($reviews as $rev): ?>
                    <div style="background:var(--bg-primary); border-radius:20px; padding:20px; border:1px solid var(--border-color);">
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                            <strong style="font-size:1rem; color:var(--text-main);"><?php echo htmlspecialchars($rev['reviewer']); ?></strong>
                            <span style="color:#FFB300;">★ <?php echo intval($rev['rating']); ?>.0</span>
                        </div>
                        <p style="color:var(--text-muted); font-size:0.95rem; font-style:italic;">"<?php echo htmlspecialchars($rev['comment']); ?>"</p>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Submit Review Form -->
            <form method="POST" action="product.php?id=<?php echo $productId; ?>" style="max-width:600px; background:var(--bg-secondary); padding:24px; border-radius:20px; border:1px solid var(--border-color);">
                <h3 style="font-family:var(--font-heading); font-size:1.4rem; margin-bottom:16px;">Write a Product Review</h3>
                
                <div style="margin-bottom:12px;">
                    <label style="display:block; font-weight:600; margin-bottom:4px;">Your Name</label>
                    <input type="text" name="reviewer" required style="width:100%; padding:10px 14px; border-radius:12px; border:1px solid var(--border-color);">
                </div>

                <div style="margin-bottom:12px;">
                    <label style="display:block; font-weight:600; margin-bottom:4px;">Rating (1 to 5 Stars)</label>
                    <select name="rating" required style="width:100%; padding:10px 14px; border-radius:12px; border:1px solid var(--border-color);">
                        <option value="5">★★★★★ (5 Stars - Amazing)</option>
                        <option value="4">★★★★☆ (4 Stars - Very Good)</option>
                        <option value="3">★★★☆☆ (3 Stars - Average)</option>
                    </select>
                </div>

                <div style="margin-bottom:16px;">
                    <label style="display:block; font-weight:600; margin-bottom:4px;">Review Comment</label>
                    <textarea name="comment" rows="3" required style="width:100%; padding:10px 14px; border-radius:12px; border:1px solid var(--border-color);"></textarea>
                </div>

                <button type="submit" class="btn-magenta">Submit Review ✨</button>
            </form>
        </section>
    <?php endif; ?>
</main>

<?php include 'includes/footer.php'; ?>
<script src="assets/js/main.js"></script>
</body>
</html>
