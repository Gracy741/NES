<?php
session_start();
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
$categorySlug = $_GET['cat'] ?? '';
$category = getCategoryBySlug($conn, $categorySlug);
$products = $category ? getProductsByCategory($conn, $category['id']) : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Products | NES</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include 'includes/header.php'; ?>
<main class="page-section">
    <div class="section-head">
        <h1><?php echo $category ? htmlspecialchars($category['name']) : 'Category Not Found'; ?></h1>
        <p><?php echo $category ? htmlspecialchars($category['description']) : 'Please go back and choose a valid category.'; ?></p>
    </div>
    <?php if (!$category): ?>
        <div class="alert">Category not found.</div>
    <?php else: ?>
        <div class="grid-cards">
            <?php foreach ($products as $product): ?>
                <article class="product-card">
                    <div class="product-image"></div>
                    <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                    <p><?php echo htmlspecialchars($product['short_desc']); ?></p>
                    <p class="price">₹<?php echo number_format($product['price'], 2); ?></p>
                    <div class="product-actions">
                        <a class="btn-link" href="product.php?id=<?php echo $product['id']; ?>">Details</a>
                        <a class="btn-secondary" href="cart.php?action=add&id=<?php echo $product['id']; ?>">Add to Cart</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>
<?php include 'includes/footer.php'; ?>
</body>
</html>
