<?php
session_start();
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$categories = getCategories($conn);
$products = getFeaturedProducts($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nitika Store — Smart Shopping Experience</title>
    <meta name="description" content="Classic + modern shopping experience with easy login, secure checkout, smart product recommendations, and delivery tracking.">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'includes/header.php'; ?>

<!-- Floating Organic Blobs -->
<div class="bg-organic-blob blob-1"></div>
<div class="bg-organic-blob blob-2"></div>
<div class="bg-organic-blob blob-3"></div>

<!-- 3D Mobile App Frame Showcase View (Toggled via Header Button) -->
<div class="mobile-mockup-wrapper" id="mobileMockupWrapper">
    <!-- Phone 1: Splash / Brand Screen -->
    <div class="phone-frame-card">
        <div class="phone-notch"></div>
        <div class="phone-inner-content" style="background: linear-gradient(180deg, #FBEAEB 0%, #F5D6D0 100%); display:flex; flex-direction:column; justify-content:center; align-items:center; text-align:center; padding: 40px 20px;">
            <div style="margin-bottom: auto; margin-top: 40px;">
                <h1 style="font-family: 'Dancing Script', cursive; font-size: 3.2rem; color: #9C27B0; margin-bottom: 0;">Nitika Store</h1>
                <p style="font-family: 'Cormorant Garamond', serif; font-size: 1.2rem; color: #2C2229; font-style: italic; border-top: 1px solid #9C27B0; padding-top: 4px; display:inline-block;">Smart shopping experience</p>
            </div>

            <div style="margin-bottom: 40px;">
                <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=400&q=80" style="width: 220px; height: 260px; object-fit: cover; border-radius: 30px; box-shadow: 0 15px 35px rgba(156, 39, 176, 0.2);" alt="Nitika Store Splash">
            </div>
            <p style="font-size: 0.8rem; color: #7E6E78; margin-top: auto;">Swipe to explore Nitika Store 🛍️</p>
        </div>
    </div>

    <!-- Phone 2: Main Store Screen with Radial Menu -->
    <div class="phone-frame-card">
        <div class="phone-notch"></div>
        <div class="phone-inner-content">
            <!-- Vendor Info Header -->
            <div style="display:flex; align-items:center; gap:10px; margin-top:10px; margin-bottom:14px;">
                <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=150&q=80" style="width:44px; height:44px; border-radius:50%; object-fit:cover;" alt="Linda">
                <div>
                    <h4 style="font-size:0.95rem; font-weight:700; margin:0;">Nitika Store</h4>
                    <p style="font-size:0.7rem; color:#7E6E78; margin:0; line-height:1.2;">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
                </div>
            </div>
            <div style="display:flex; gap:6px; margin-bottom:14px;">
                <span style="background:#8E24AA; color:#fff; font-size:0.65rem; padding:3px 10px; border-radius:99px;">XXXX XXXX</span>
                <span style="border:1px solid #8E24AA; color:#8E24AA; font-size:0.65rem; padding:3px 10px; border-radius:99px;">Message</span>
            </div>

            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                <h5 style="font-size:0.9rem; font-weight:700; margin:0;">Arrivals at store</h5>
                <span style="font-size:0.8rem;">🔍</span>
            </div>

            <!-- Filter Pills -->
            <div style="display:flex; gap:6px; overflow-x:auto; margin-bottom:14px; padding-bottom:4px;">
                <span style="background:#8E24AA; color:#fff; font-size:0.7rem; padding:4px 12px; border-radius:99px; white-space:nowrap;">Popular</span>
                <span style="background:#F5EBEB; color:#7E6E78; font-size:0.7rem; padding:4px 12px; border-radius:99px; white-space:nowrap;">Newest</span>
                <span style="background:#F5EBEB; color:#7E6E78; font-size:0.7rem; padding:4px 12px; border-radius:99px; white-space:nowrap;">Top</span>
            </div>

            <!-- 2x2 Mini Product Grid -->
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-bottom:40px;">
                <div style="background:#fff; border-radius:14px; padding:8px; box-shadow:0 4px 12px rgba(0,0,0,0.04);">
                    <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=300&q=80" style="width:100%; height:85px; object-fit:cover; border-radius:10px;" alt="Sneakers">
                    <div style="font-size:0.75rem; font-weight:700; margin-top:4px;">Sports Sneakers</div>
                    <div style="font-size:0.75rem; color:#8E24AA; font-weight:800;">₹1,799</div>
                </div>
                <div style="background:#fff; border-radius:14px; padding:8px; box-shadow:0 4px 12px rgba(0,0,0,0.04);">
                    <img src="https://images.unsplash.com/photo-1590658268037-6bf12165a8df?auto=format&fit=crop&w=300&q=80" style="width:100%; height:85px; object-fit:cover; border-radius:10px;" alt="Earbuds">
                    <div style="font-size:0.75rem; font-weight:700; margin-top:4px;">Wireless Earbuds</div>
                    <div style="font-size:0.75rem; color:#8E24AA; font-weight:800;">₹3,499</div>
                </div>
            </div>

            <!-- Floating Fan Arc Simulation Overlay -->
            <div style="position:absolute; bottom:20px; left:50%; transform:translateX(-50%); width:220px; height:120px; background:linear-gradient(180deg, #8E24AA, #6A1B9A); border-top-left-radius:120px; border-top-right-radius:120px; display:flex; align-items:center; justify-content:center; color:#fff; text-align:center; box-shadow:0 -6px 20px rgba(0,0,0,0.2);">
                <div style="position:relative; width:100%; height:100%;">
                    <span style="position:absolute; top:45%; left:12%; font-size:0.6rem;">Women</span>
                    <span style="position:absolute; top:20%; left:30%; font-size:0.6rem;">Men</span>
                    <span style="position:absolute; top:10%; left:50%; transform:translateX(-50%); font-size:0.6rem;">Electronics</span>
                    <span style="position:absolute; top:20%; right:30%; font-size:0.6rem;">Home</span>
                    <span style="position:absolute; top:45%; right:12%; font-size:0.6rem;">All Items</span>
                    <div style="position:absolute; bottom:5px; left:50%; transform:translateX(-50%); width:32px; height:32px; background:#fff; color:#8E24AA; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:0.8rem; font-weight:bold;">🛍️</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Phone 3: Gallery & Product Detail Screen -->
    <div class="phone-frame-card">
        <div class="phone-notch"></div>
        <div class="phone-inner-content">
            <div style="display:flex; align-items:center; gap:10px; margin-top:10px; margin-bottom:12px;">
                <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=150&q=80" style="width:44px; height:44px; border-radius:50%; object-fit:cover;" alt="Linda">
                <div>
                    <h4 style="font-size:0.95rem; font-weight:700; margin:0;">Nitika Store</h4>
                    <p style="font-size:0.7rem; color:#7E6E78; margin:0;">Lorem ipsum dolor sit amet, consectetur.</p>
                </div>
            </div>

            <!-- Tabs Gallery / About -->
            <div style="display:flex; gap:16px; border-bottom:1px solid #E1BEE7; padding-bottom:6px; margin-bottom:12px;">
                <span style="font-size:0.8rem; font-weight:700; color:#8E24AA; border-bottom:2px solid #8E24AA;">Gallery</span>
                <span style="font-size:0.8rem; color:#7E6E78;">About Nitika</span>
            </div>

            <!-- Featured Large Product Image -->
            <div style="border-radius:18px; overflow:hidden; position:relative; margin-bottom:14px; box-shadow:0 8px 20px rgba(0,0,0,0.08);">
                <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=400&q=80" style="width:100%; height:210px; object-fit:cover;" alt="Smart Watch">
                <div style="position:absolute; right:12px; bottom:12px; display:flex; gap:8px;">
                    <span style="background:rgba(255,255,255,0.9); padding:6px; border-radius:50%; font-size:0.8rem;">👍</span>
                    <span style="background:rgba(255,255,255,0.9); padding:6px; border-radius:50%; font-size:0.8rem;">✈️</span>
                </div>
            </div>

            <!-- Arrivals section below -->
            <h5 style="font-size:0.85rem; font-weight:700; margin-bottom:8px;">Arrivals at store</h5>
            <div style="display:flex; gap:6px; overflow-x:auto;">
                <span style="background:#8E24AA; color:#fff; font-size:0.65rem; padding:4px 10px; border-radius:99px;">Popular</span>
                <span style="background:#F5EBEB; color:#7E6E78; font-size:0.65rem; padding:4px 10px; border-radius:99px;">Newest</span>
            </div>
        </div>
    </div>
</div>

<!-- Full Desktop / Web Store Layout -->
<main id="mainWebLayout">
    <!-- Hero Splash Banner -->
    <section class="hero-floral-banner">
        <div class="hero-content">
            <h1>Nitika Store</h1>
            <div class="hero-subtitle">Smart shopping experience</div>
            <p>Explore high quality apparel, premium sneakers, smart gadgets, and home decor items curated with style at Nitika Store.</p>
            <div class="hero-btn-group">
                <a href="#storeSection" class="btn-magenta">Explore Products 🛍️</a>
                <a href="categories.php" class="btn-outline-rose">Browse Categories</a>
            </div>
        </div>
        <div class="hero-illustration">
            <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=600&q=80" alt="Sports Sneakers">
        </div>
    </section>

    <!-- Vendor Header Card ("Nitika Store") -->
    <section class="store-vendor-card">
        <div class="vendor-profile-info">
            <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=200&q=80" class="vendor-avatar" alt="Nitika Store Profile">
            <div class="vendor-details">
                <h2>Nitika Store</h2>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Smart recommendations, fast shipping & safe billing.</p>
                <div class="vendor-badges">
                    <span class="badge-purple">XXXX XXXX</span>
                    <button type="button" class="badge-outline" onclick="showNotification('Message sent to Nitika Store 💌')">Message</button>
                </div>
            </div>
        </div>

        <div class="vendor-search-bar">
            <span>🔍</span>
            <input type="text" class="live-search-input" placeholder="Search arrivals at store...">
        </div>
    </section>

    <!-- Arrivals Header & Filter Tabs -->
    <section class="store-arrivals-header" id="storeSection">
        <h3>Arrivals at store</h3>
        <div class="filter-pills-row">
            <button type="button" class="filter-pill active" data-filter="all">Popular</button>
            <button type="button" class="filter-pill" data-filter="newest">Newest</button>
            <button type="button" class="filter-pill" data-filter="top rated">Top Rated</button>
            <button type="button" class="filter-pill" data-filter="1">Women</button>
            <button type="button" class="filter-pill" data-filter="2">Men</button>
            <button type="button" class="filter-pill" data-filter="3">Electronics</button>
            <button type="button" class="filter-pill" data-filter="4">Home</button>
        </div>
    </section>

    <!-- Products Grid -->
    <section class="products-floral-grid">
        <?php foreach ($products as $p): ?>
            <article class="floral-card" data-category="<?php echo $p['category_id'] ?? 1; ?>" data-badge="<?php echo htmlspecialchars($p['badge_tag'] ?? 'Popular'); ?>">
                <div class="card-thumb-wrapper">
                    <img src="<?php echo htmlspecialchars($p['image_url'] ?? 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=600&q=80'); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>">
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
    </section>

    <!-- Nitika Store Profile Showcase & Gallery Section -->
    <section class="gallery-section-card">
        <div class="gallery-tabs">
            <button type="button" class="tab-btn active" data-tab="tabGallery">Gallery</button>
            <button type="button" class="tab-btn" data-tab="tabAbout">About Nitika</button>
        </div>

        <div class="tab-content gallery-grid" id="tabGallery">
            <div class="gallery-item">
                <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=600&q=80" alt="Smart Watch">
                <div class="gallery-item-overlay">
                    <div>
                        <strong>Fitness Smartwatch</strong>
                        <p style="font-size:0.8rem;">Featured in Electronics</p>
                    </div>
                    <div>👍 154</div>
                </div>
            </div>
            <div class="gallery-item">
                <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=600&q=80" alt="Sports Sneakers">
                <div class="gallery-item-overlay">
                    <div>
                        <strong>Sports Sneakers</strong>
                        <p style="font-size:0.8rem;">Top Seller</p>
                    </div>
                    <div>👍 210</div>
                </div>
            </div>
            <div class="gallery-item">
                <img src="https://images.unsplash.com/photo-1584917865442-de89df76afd3?auto=format&fit=crop&w=600&q=80" alt="Leather Handbag">
                <div class="gallery-item-overlay">
                    <div>
                        <strong>Leather Handbag</strong>
                        <p style="font-size:0.8rem;">Women Fashion</p>
                    </div>
                    <div>👍 188</div>
                </div>
            </div>
        </div>

        <div class="tab-content" id="tabAbout" style="display:none; padding:10px;">
            <h3 style="font-family:var(--font-heading); font-size:1.6rem; color:var(--accent-magenta); margin-bottom:10px;">Welcome to Nitika Store 🛍️</h3>
            <p style="color:var(--text-muted); max-width:720px; line-height:1.8;">
                At Nitika Store, we bring you curated collections spanning Women's and Men's fashion, high-tech electronics, and cozy home decor. Enjoy fast shipping, safe billing, and a seamless shopping experience.
            </p>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>

<script src="assets/js/main.js"></script>
</body>
</html>
