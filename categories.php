<?php
session_start();
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
$categories = getCategories($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Categories | NES</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include 'includes/header.php'; ?>
<main class="page-section">
    <div class="section-head">
        <h1>Shopping Categories</h1>
        <p>Pick a category and explore products built for modern and classic shoppers.</p>
    </div>
    <div class="grid-cards">
        <?php foreach ($categories as $category): ?>
            <article class="category-card">
                <div class="category-image">
                    <img src="assets/images/category-card.svg" alt="<?php echo htmlspecialchars($category['name']); ?>">
                </div>
                <h3><?php echo htmlspecialchars($category['name']); ?></h3>
                <p><?php echo htmlspecialchars($category['description']); ?></p>
                <a href="products.php?cat=<?php echo urlencode($category['slug']); ?>">Shop <?php echo htmlspecialchars($category['name']); ?></a>
            </article>
        <?php endforeach; ?>
    </div>
</main>
<?php include 'includes/footer.php'; ?>
</body>
</html>
