document.addEventListener('DOMContentLoaded', function() {
    var navLinks = document.querySelectorAll('.main-nav a');
    navLinks.forEach(function(link) {
        if (link.href === window.location.href || link.href === window.location.pathname) {
            link.classList.add('active');
        }
        link.addEventListener('click', function() {
            navLinks.forEach(function(item) { item.classList.remove('active'); });
            this.classList.add('active');
        });
    });
});
