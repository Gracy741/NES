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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Occasions & Categories — The Floral</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'includes/header.php'; ?>

<main style="max-width:1240px; margin:40px auto; padding:0 20px;">
    <div style="text-align:center; margin-bottom:40px;">
        <h1 style="font-family:var(--font-script); font-size:3.5rem; color:var(--accent-magenta);">Shopping Occasions</h1>
        <p style="color:var(--text-muted); font-size:1.1rem; max-width:600px; margin:8px auto;">
            Whether celebrating love, weddings, birthdays, or offering heartfelt sympathy, find the perfect product for every occasion.
        </p>
    </div>

    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(280px, 1fr)); gap:28px;">
        <?php foreach ($categories as $cat): ?>
            <div style="background:#fff; border-radius:28px; padding:28px; box-shadow:var(--shadow-soft); border:1px solid var(--border-color); display:flex; flex-direction:column; justify-content:space-between; transition:transform 0.3s ease;" class="floral-card">
                <div>
                    <span style="font-size:2.5rem; display:block; margin-bottom:12px;">
                        <?php
                        switch(strtolower($cat['slug'])) {
                            case 'romantic': echo '🌹'; break;
                            case 'wedding': echo '💍'; break;
                            case 'birthday': echo '🎂'; break;
                            case 'sympathy': echo '🕊️'; break;
                            case 'congratulations': echo '🎉'; break;
                            default: echo '🌸';
                        }
                        ?>
                    </span>
                    <h3 style="font-family:var(--font-heading); font-size:1.8rem; font-weight:700; color:var(--text-main); margin-bottom:8px;"><?php echo htmlspecialchars($cat['name']); ?></h3>
                    <p style="color:var(--text-muted); font-size:0.95rem; line-height:1.6; margin-bottom:20px;"><?php echo htmlspecialchars($cat['description']); ?></p>
                </div>
                <a href="products.php?cat=<?php echo urlencode($cat['slug']); ?>" class="btn-magenta" style="text-align:center; text-decoration:none;">
                    Explore <?php echo htmlspecialchars($cat['name']); ?> Products →
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
<script src="assets/js/main.js"></script>
</body>
</html>
