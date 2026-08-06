document.addEventListener('DOMContentLoaded', function () {
    initPetalCanvas();
    initRadialMenu();
    initCategoryFilters();
    initLiveSearch();
    initAjaxSearch();
    initWishlist();
    initCartDrawer();
    initViewModeSwitcher();
    initGalleryTabs();
});

// Floating Rose Petal Canvas Particle Engine
function initPetalCanvas() {
    var canvas = document.getElementById('bg-canvas');
    if (!canvas) {
        canvas = document.createElement('canvas');
        canvas.id = 'bg-canvas';
        canvas.className = 'background-canvas';
        document.body.prepend(canvas);
    }

    var ctx = canvas.getContext('2d');
    var petals = [];
    var width = 0;
    var height = 0;

    function resize() {
        var dpr = window.devicePixelRatio || 1;
        width = window.innerWidth;
        height = window.innerHeight;
        canvas.width = width * dpr;
        canvas.height = height * dpr;
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

        petals = [];
        var count = Math.min(45, Math.floor(width / 30));
        for (var i = 0; i < count; i++) {
            petals.push({
                x: Math.random() * width,
                y: Math.random() * height,
                size: Math.random() * 8 + 6,
                speedY: Math.random() * 0.8 + 0.3,
                speedX: (Math.random() - 0.5) * 0.4,
                rotation: Math.random() * 360,
                rotSpeed: (Math.random() - 0.5) * 1.5,
                opacity: Math.random() * 0.4 + 0.3,
                color: Math.random() > 0.4 ? 'rgba(232, 180, 184, ' : 'rgba(225, 190, 231, '
            });
        }
    }

    function drawPetal(ctx, x, y, size, rotation, opacity, colorPrefix) {
        ctx.save();
        ctx.translate(x, y);
        ctx.rotate((rotation * Math.PI) / 180);
        ctx.beginPath();
        ctx.moveTo(0, 0);
        ctx.bezierCurveTo(-size, -size * 1.5, -size * 1.5, size * 0.5, 0, size * 1.8);
        ctx.bezierCurveTo(size * 1.5, size * 0.5, size, -size * 1.5, 0, 0);
        ctx.fillStyle = colorPrefix + opacity + ')';
        ctx.fill();
        ctx.restore();
    }

    function animate() {
        ctx.clearRect(0, 0, width, height);
        for (var i = 0; i < petals.length; i++) {
            var p = petals[i];
            p.y += p.speedY;
            p.x += Math.sin(p.y * 0.01) * 0.5 + p.speedX;
            p.rotation += p.rotSpeed;

            if (p.y > height + 20) {
                p.y = -20;
                p.x = Math.random() * width;
            }
            if (p.x < -20) p.x = width + 20;
            if (p.x > width + 20) p.x = -20;

            drawPetal(ctx, p.x, p.y, p.size, p.rotation, p.opacity, p.color);
        }
        requestAnimationFrame(animate);
    }

    window.addEventListener('resize', resize);
    resize();
    animate();
}

// Floating Radial Arc Occasion Menu
function initRadialMenu() {
    var mainBtn = document.getElementById('radialMainBtn');
    var arcWrapper = document.getElementById('radialArcWrapper');

    if (mainBtn && arcWrapper) {
        mainBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            mainBtn.classList.toggle('active');
            arcWrapper.classList.toggle('open');
        });

        document.addEventListener('click', function (e) {
            if (!arcWrapper.contains(e.target) && e.target !== mainBtn) {
                mainBtn.classList.remove('active');
                arcWrapper.classList.remove('open');
            }
        });
    }
}

// Category Pill Filtering
function initCategoryFilters() {
    var pills = document.querySelectorAll('.filter-pill');
    var productCards = document.querySelectorAll('.floral-card');

    pills.forEach(function (pill) {
        pill.addEventListener('click', function () {
            pills.forEach(function (p) { p.classList.remove('active'); });
            this.classList.add('active');

            var filter = this.getAttribute('data-filter') || 'all';

            productCards.forEach(function (card) {
                var category = card.getAttribute('data-category') || '';
                var badge = card.getAttribute('data-badge') || '';

                if (filter === 'all' || category === filter || badge.toLowerCase() === filter.toLowerCase()) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
}

// Live Search Input Filter
function initLiveSearch() {
    var searchInputs = document.querySelectorAll('.live-search-input');
    var productCards = document.querySelectorAll('.floral-card');

    searchInputs.forEach(function (input) {
        input.addEventListener('input', function () {
            var query = this.value.toLowerCase().trim();

            productCards.forEach(function (card) {
                var title = (card.querySelector('.card-title')?.textContent || '').toLowerCase();
                var desc = (card.querySelector('.card-desc')?.textContent || '').toLowerCase();

                if (!query || title.includes(query) || desc.includes(query)) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
}

// AJAX Live Search
function initAjaxSearch() {
    var searchInput = document.getElementById('searchInput');
    var resultsDropdown = document.getElementById('searchResultsDropdown');
    if (!searchInput || !resultsDropdown) return;

    var timeoutId;

    function closeDropdown() {
        resultsDropdown.classList.remove('active');
        resultsDropdown.innerHTML = '';
    }

    function renderResults(items) {
        if (!items || items.length === 0) {
            resultsDropdown.innerHTML = '<div class="search-no-results">No products found.</div>';
            resultsDropdown.classList.add('active');
            return;
        }

        resultsDropdown.innerHTML = items.map(function (item) {
            return '<a href="product.php?id=' + encodeURIComponent(item.id) + '" class="search-result-item">' +
                '<img src="' + encodeURIComponent(item.image_url || 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=150&q=80') + '" alt="' + encodeURIComponent(item.name) + '">' +
                '<div class="search-result-info">' +
                    '<span class="search-result-title">' + item.name + '</span>' +
                    '<span class="search-result-subtitle">₹' + parseFloat(item.price).toFixed(2) + ' • ' + (item.short_desc || '') + '</span>' +
                '</div>' +
            '</a>';
        }).join('');

        resultsDropdown.classList.add('active');
    }

    function fetchSearch(query) {
        if (!query) {
            closeDropdown();
            return;
        }

        resultsDropdown.innerHTML = '<div class="search-loading">Searching products...</div>';
        resultsDropdown.classList.add('active');

        fetch('search.php?q=' + encodeURIComponent(query))
            .then(function (response) {
                return response.json();
            })
            .then(function (data) {
                renderResults(data.items || []);
            })
            .catch(function () {
                resultsDropdown.innerHTML = '<div class="search-no-results">Unable to search right now.</div>';
                resultsDropdown.classList.add('active');
            });
    }

    searchInput.addEventListener('input', function () {
        clearTimeout(timeoutId);
        timeoutId = setTimeout(function () {
            fetchSearch(searchInput.value.trim());
        }, 250);
    });

    document.addEventListener('click', function (event) {
        if (!searchInput.contains(event.target) && !resultsDropdown.contains(event.target)) {
            closeDropdown();
        }
    });
}

// Wishlist Heart Toggle
function initWishlist() {
    var wishlistBtns = document.querySelectorAll('.btn-wishlist');
    wishlistBtns.forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            this.classList.toggle('active');
            var svg = this.querySelector('svg');
            if (this.classList.contains('active')) {
                svg.setAttribute('fill', 'currentColor');
                showNotification('Added to Wishlist ❤️');
            } else {
                svg.setAttribute('fill', 'none');
                showNotification('Removed from Wishlist');
            }
        });
    });
}

// Cart Drawer
function initCartDrawer() {
    var cartTrigger = document.getElementById('cartDrawerBtn');
    var drawer = document.getElementById('cartDrawer');
    var overlay = document.getElementById('cartOverlay');
    var closeBtn = document.getElementById('closeCartBtn');

    function openCart() {
        if (drawer && overlay) {
            drawer.classList.add('active');
            overlay.classList.add('active');
        }
    }

    function closeCart() {
        if (drawer && overlay) {
            drawer.classList.remove('active');
            overlay.classList.remove('active');
        }
    }

    if (cartTrigger) cartTrigger.addEventListener('click', openCart);
    if (closeBtn) closeBtn.addEventListener('click', closeCart);
    if (overlay) overlay.addEventListener('click', closeCart);

    // Quick add to cart buttons
    var addBtns = document.querySelectorAll('.btn-add-cart');
    addBtns.forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            var pId = this.getAttribute('data-id');
            var title = this.getAttribute('data-title') || 'Product';
            var price = this.getAttribute('data-price') || '30.00';
            var img = this.getAttribute('data-img') || '';

            // Send AJAX to update cart in session
            fetch('cart.php?action=add_ajax&id=' + pId)
                .then(res => res.json())
                .then(data => {
                    updateCartBadge(data.cart_count);
                    showNotification('Added ' + title + ' to Cart');
                    openCart();
                    reloadCartDrawerContent(data.items, data.total);
                })
                .catch(() => {
                    showNotification('Added ' + title + ' to Cart');
                    openCart();
                });
        });
    });
}

function updateCartBadge(count) {
    var badges = document.querySelectorAll('.cart-count-badge');
    badges.forEach(b => b.textContent = count);
}

function reloadCartDrawerContent(items, total) {
    var container = document.getElementById('cartItemsList');
    var totalElem = document.getElementById('cartDrawerTotal');
    if (!container) return;

    if (!items || items.length === 0) {
        container.innerHTML = '<p style="text-align:center; color:#7E6E78; padding:20px;">Your cart is empty</p>';
        if (totalElem) totalElem.textContent = '₹0.00';
        return;
    }

    var html = '';
    items.forEach(function (item) {
        html += `
            <div class="cart-item-row">
                <img src="${item.image_url}" class="cart-item-img" alt="${item.name}">
                <div class="cart-item-details">
                    <h4>${item.name}</h4>
                    <div class="cart-item-price">₹${parseFloat(item.price).toFixed(2)} x ${item.quantity}</div>
                </div>
            </div>
        `;
    });
    container.innerHTML = html;
    if (totalElem) totalElem.textContent = '₹' + parseFloat(total).toFixed(2);
}

// Switcher between Full Web View & 3D Mobile Mockups Frame Mode
function initViewModeSwitcher() {
    var switcherBtn = document.getElementById('viewModeSwitcherBtn');
    var webLayout = document.getElementById('mainWebLayout');
    var mockupLayout = document.getElementById('mobileMockupWrapper');

    if (switcherBtn && webLayout && mockupLayout) {
        switcherBtn.addEventListener('click', function () {
            if (mockupLayout.classList.contains('active-mode')) {
                mockupLayout.classList.remove('active-mode');
                webLayout.style.display = 'block';
                switcherBtn.innerHTML = '📱 Mobile App View';
            } else {
                mockupLayout.classList.add('active-mode');
                webLayout.style.display = 'none';
                switcherBtn.innerHTML = '💻 Web Desktop View';
            }
        });
    }
}

// Gallery Tabs
function initGalleryTabs() {
    var tabBtns = document.querySelectorAll('.tab-btn');
    var contents = document.querySelectorAll('.tab-content');

    tabBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            tabBtns.forEach(b => b.classList.remove('active'));
            contents.forEach(c => c.style.display = 'none');

            this.classList.add('active');
            var target = this.getAttribute('data-tab');
            var targetContent = document.getElementById(target);
            if (targetContent) targetContent.style.display = 'grid';
        });
    });
}

// Toast notification popup
function showNotification(msg) {
    var toast = document.createElement('div');
    toast.style.cssText = 'position:fixed; bottom:24px; right:24px; background:#2C2229; color:#fff; padding:12px 24px; border-radius:99px; font-weight:600; font-size:0.9rem; z-index:9999; box-shadow:0 10px 30px rgba(0,0,0,0.2); transform:translateY(20px); opacity:0; transition:all 0.3s ease;';
    toast.textContent = msg;
    document.body.appendChild(toast);

    setTimeout(() => {
        toast.style.transform = 'translateY(0)';
        toast.style.opacity = '1';
    }, 10);

    setTimeout(() => {
        toast.style.transform = 'translateY(20px)';
        toast.style.opacity = '0';
        setTimeout(() => toast.remove(), 300);
    }, 2600);
}
