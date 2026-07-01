document.addEventListener('DOMContentLoaded', function() {
    var navLinks = document.querySelectorAll('.main-nav a');
    navLinks.forEach(function(link) {
        var href = link.getAttribute('href');
        if (href && (window.location.pathname.endsWith(href) || (window.location.pathname === '/' && href === 'index.php'))) {
            link.classList.add('active');
        }
        link.addEventListener('click', function() {
            navLinks.forEach(function(item) { item.classList.remove('active'); });
            this.classList.add('active');
        });
    });

    createBackgroundCanvas();
});

function createBackgroundCanvas() {
    if (document.getElementById('bg-canvas')) {
        return;
    }

    var canvas = document.createElement('canvas');
    canvas.id = 'bg-canvas';
    canvas.className = 'background-canvas';
    document.body.prepend(canvas);

    var ctx = canvas.getContext('2d');
    var particles = [];
    var width = 0;
    var height = 0;

    function resize() {
        var dpr = window.devicePixelRatio || 1;
        width = window.innerWidth;
        height = window.innerHeight;
        canvas.width = width * dpr;
        canvas.height = height * dpr;
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        particles = [];
        var count = Math.min(90, Math.max(45, Math.floor(width / 18)));
        for (var i = 0; i < count; i++) {
            particles.push({
                x: Math.random() * width,
                y: Math.random() * height,
                vx: (Math.random() - 0.5) * 0.25,
                vy: (Math.random() - 0.5) * 0.25,
                radius: Math.random() * 1.5 + 0.6
            });
        }
    }

    function draw() {
        ctx.clearRect(0, 0, width, height);
        for (var i = 0; i < particles.length; i++) {
            var p = particles[i];
            p.x += p.vx;
            p.y += p.vy;
            if (p.x < -20 || p.x > width + 20) p.vx *= -1;
            if (p.y < -20 || p.y > height + 20) p.vy *= -1;

            ctx.beginPath();
            ctx.arc(p.x, p.y, p.radius, 0, Math.PI * 2);
            ctx.fillStyle = 'rgba(0, 242, 254, 0.85)';
            ctx.fill();
        }

        for (var a = 0; a < particles.length; a++) {
            for (var b = a + 1; b < particles.length; b++) {
                var p1 = particles[a];
                var p2 = particles[b];
                var dx = p2.x - p1.x;
                var dy = p2.y - p1.y;
                var distance = Math.sqrt(dx * dx + dy * dy);
                if (distance < 120) {
                    ctx.beginPath();
                    ctx.moveTo(p1.x, p1.y);
                    ctx.lineTo(p2.x, p2.y);
                    ctx.strokeStyle = 'rgba(13, 109, 253, ' + (0.18 - distance / 900) + ')';
                    ctx.stroke();
                }
            }
        }

        requestAnimationFrame(draw);
    }

    window.addEventListener('resize', resize);
    resize();
    draw();
}
