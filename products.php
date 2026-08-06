<?php
session_start();
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$categorySlug = $_GET['cat'] ?? '';
$category = $categorySlug ? getCategoryBySlug($conn, $categorySlug) : null;
$products = $category ? getProductsByCategory($conn, $category['id']) : getFeaturedProducts($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $category ? htmlspecialchars($category['name']) . ' Products' : 'Shop All Products'; ?> — The Floral</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'includes/header.php'; ?>

<main style="max-width:1240px; margin:40px auto; padding:0 20px;">
    <div style="margin-bottom:32px; text-align:center;">
        <h1 style="font-family:var(--font-script); font-size:3.5rem; color:var(--accent-magenta);">
            <?php echo $category ? htmlspecialchars($category['name']) . ' Products' : 'All Product Collections'; ?>
        </h1>
        <p style="color:var(--text-muted); font-size:1.1rem; max-width:600px; margin:8px auto;">
            <?php echo $category ? htmlspecialchars($category['description']) : 'Browse our curated product collections for weddings, birthdays, and daily style.'; ?>
        </p>
    </div>

    <!-- Category Filter Bar -->
    <div style="display:flex; justify-content:center; gap:12px; margin-bottom:36px; flex-wrap:wrap;">
        <a href="products.php" class="filter-pill <?php echo empty($categorySlug) ? 'active' : ''; ?>">All Products</a>
        <a href="products.php?cat=romantic" class="filter-pill <?php echo $categorySlug === 'romantic' ? 'active' : ''; ?>">Romantic</a>
        <a href="products.php?cat=wedding" class="filter-pill <?php echo $categorySlug === 'wedding' ? 'active' : ''; ?>">Wedding</a>
        <a href="products.php?cat=birthday" class="filter-pill <?php echo $categorySlug === 'birthday' ? 'active' : ''; ?>">Birthday</a>
        <a href="products.php?cat=sympathy" class="filter-pill <?php echo $categorySlug === 'sympathy' ? 'active' : ''; ?>">Sympathy</a>
        <a href="products.php?cat=congratulations" class="filter-pill <?php echo $categorySlug === 'congratulations' ? 'active' : ''; ?>">Congratulations</a>
    </div>

    <?php if (empty($products)): ?>
        <div style="background:#fff; border-radius:24px; padding:40px; text-align:center; color:var(--text-muted);">
            No products found in this category. <a href="products.php" style="color:var(--accent-magenta);">Browse all products</a>.
        </div>
    <?php else: ?>
        <div class="products-floral-grid">
            <?php foreach ($products as $p): ?>
                <article class="floral-card">
                    <div class="card-thumb-wrapper">
                        <img src="<?php echo htmlspecialchars($p['image_url'] ?? 'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?auto=format&fit=crop&w=600&q=80'); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>">
                        <span class="card-badge"><?php echo htmlspecialchars($p['badge_tag'] ?? 'Popular'); ?></span>
                        <button type="button" class="btn-wishlist" title="Add to Wishlist">
                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"></path>
                            </svg>
                        </button>
                    </div>
                    <div class="card-body">
                        <a href="product.php?id=<?php echo $p['id']; ?>" class="card-title"><?php echo htmlspecialchars($p['name']); ?></a>
                        <p class="card-desc"><?php echo htmlspecialchars($p['short_desc']); ?></p>
                        <div class="card-footer-row">
                            <div class="price-tag">₹<?php echo number_format($p['price'], 2); ?></div>
                            <button type="button" class="btn-add-cart" data-id="<?php echo $p['id']; ?>" data-title="<?php echo htmlspecialchars($p['name']); ?>" data-price="<?php echo $p['price']; ?>" data-img="<?php echo htmlspecialchars($p['image_url']); ?>">
                                <span>+ Add</span>
                            </button>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<?php include 'includes/footer.php'; ?>
<script src="assets/js/main.js"></script>
</body>
</html>
