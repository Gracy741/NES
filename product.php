<?php
session_start();
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
$productId = intval($_GET['id'] ?? 0);
$message = '';
$product = getProductById($conn, $productId);
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $product) {
    $reviewer = trim($_POST['reviewer'] ?? '');
    $rating = intval($_POST['rating'] ?? 0);
    $comment = trim($_POST['comment'] ?? '');
    if ($reviewer && $rating > 0 && $rating <= 5 && $comment) {
        if (addProductReview($conn, $productId, $reviewer, $rating, $comment)) {
            $message = 'Thanks! Your review was submitted successfully.';
        } else {
            $message = 'Unable to submit review right now. Please try again.';
        }
    } else {
        $message = 'Please fill in all review fields and use a rating from 1 to 5.';
    }
}
$reviews = $product ? getProductReviews($conn, $productId) : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $product ? htmlspecialchars($product['name']) : 'Product Not Found'; ?> | NES</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include 'includes/header.php'; ?>
<main class="page-section product-detail">
    <?php if (!$product): ?>
        <div class="alert">Product not found.</div>
    <?php else: ?>
        <div class="product-grid product-grid-enhanced">
            <div class="product-detail-image">
                <div class="image-badge">New</div>
                <div class="product-image-shape"></div>
            </div>
            <div class="product-detail-info">
                <div class="product-meta">
                    <span class="meta-pill"><?php echo htmlspecialchars($product['category_name']); ?></span>
                    <span class="meta-pill">Fast Shipping</span>
                </div>
                <h1><?php echo htmlspecialchars($product['name']); ?></h1>
                <p class="product-description"><?php echo htmlspecialchars($product['long_desc']); ?></p>
                <div class="price-block">
                    <p class="price">₹<?php echo number_format($product['price'], 2); ?></p>
                    <span class="savings">Save up to 18% today</span>
                </div>
                <div class="product-cta">
                    <a class="btn-primary" href="cart.php?action=add&id=<?php echo $product['id']; ?>">Add to Cart</a>
                    <a class="btn-secondary" href="products.php?cat=<?php echo urlencode($product['category_name']); ?>">More Products</a>
                </div>
            </div>
        </div>
        <section class="reviews-section">
            <h2>Customer Reviews</h2>
            <?php if ($message): ?><div class="alert"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>
            <?php if (empty($reviews)): ?>
                <p>No reviews yet. Be the first to review this product.</p>
            <?php else: ?>
                <?php foreach ($reviews as $review): ?>
                    <article class="review-card">
                        <h3><?php echo htmlspecialchars($review['reviewer']); ?></h3>
                        <p class="rating">Rating: <?php echo intval($review['rating']); ?>/5</p>
                        <p><?php echo htmlspecialchars($review['comment']); ?></p>
                        <?php if (!empty($review['video_url'])): ?>
                            <div class="review-video">
                                <?php $embedUrl = getVideoEmbedUrl($review['video_url']); ?>
                                <?php if ($embedUrl && strpos($embedUrl, 'youtube.com/embed/') !== false): ?>
                                    <iframe src="<?php echo htmlspecialchars($embedUrl); ?>" title="Review video" allowfullscreen></iframe>
                                <?php else: ?>
                                    <a class="review-link" href="<?php echo htmlspecialchars($review['video_url']); ?>" target="_blank" rel="noopener">Watch review video</a>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
            <form method="POST" action="product.php?id=<?php echo $productId; ?>" class="review-form">
                <h3>Write a Review</h3>
                <label>Your Name</label>
                <input type="text" name="reviewer" required>
                <label>Rating</label>
                <select name="rating" required>
                    <option value="">Select rating</option>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                    <option value="5">5</option>
                </select>
                <label>Comment</label>
                <textarea name="comment" rows="4" required></textarea>
                <label>Video URL (optional)</label>
                <input type="url" name="video_url" placeholder="YouTube link or video URL">
                <button class="btn-primary" type="submit">Submit Review</button>
            </form>
        </section>
    <?php endif; ?>
</main>
<?php include 'includes/footer.php'; ?>
</body>
</html>
