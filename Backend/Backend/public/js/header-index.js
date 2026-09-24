/* ============================================================
   header-index.js
   NextStep AI — Premium Animated Header (Blade version)
   الهيدر نفسه جاي من partials/header.blade.php
   هاد الملف بس للتأثيرات الحركية + منطق الحساب
   ============================================================ */

(function () {

    function init() {

        var header = document.querySelector('.site-header');
        if (!header) return;

        /* SCROLL */
        function onScroll() {
            if (window.scrollY > 20) header.classList.add('scrolled');
            else header.classList.remove('scrolled');
        }

        /* MOUSE PARALLAX */
        var orbs = header.querySelectorAll('.header-orb');
        var mouseX = 0, mouseY = 0, currentX = 0, currentY = 0;

        function mouseMove(e) {
            mouseX = (e.clientX / window.innerWidth) - 0.5;
            mouseY = (e.clientY / window.innerHeight) - 0.5;
        }

        function animateParallax() {
            currentX += (mouseX - currentX) * 0.035;
            currentY += (mouseY - currentY) * 0.035;

            if (orbs.length) {
                orbs[0].style.transform = 'translate(' + (currentX * 18) + 'px,' + (currentY * 10) + 'px)';
                if (orbs[1]) orbs[1].style.transform = 'translate(' + (currentX * -12) + 'px,' + (currentY * -8) + 'px)';
                if (orbs[2]) orbs[2].style.transform = 'translate(' + (currentX * 8) + 'px,' + (currentY * -5) + 'px)';
            }

            requestAnimationFrame(animateParallax);
        }

        /* ACTIVE LINK */
        var links = header.querySelectorAll('.main-nav a');
        var currentPath = window.location.pathname;

        links.forEach(function (link) {
            var linkPath = new URL(link.href, window.location.origin).pathname;
            if (linkPath === currentPath) link.classList.add('active');
        });

        requestAnimationFrame(function () {
            header.classList.add('ready');
            onScroll();
            animateParallax();
        });

        window.addEventListener('scroll', onScroll, { passive: true });
        window.addEventListener('mousemove', mouseMove, { passive: true });

        /* BUTTON MICRO INTERACTION */
        header.querySelectorAll('.btn-signin').forEach(function (button) {
            button.addEventListener('mouseenter', function () { button.classList.add('is-hovered'); });
            button.addEventListener('mouseleave', function () { button.classList.remove('is-hovered'); });
        });

        /* ACCOUNT DROPDOWN */
        var accountTrigger = header.querySelector('#accountTrigger');
        var accountDropdown = header.querySelector('#accountDropdown');

        if (accountTrigger && accountDropdown) {
            accountTrigger.addEventListener('click', function (e) {
                e.stopPropagation();
                var isOpen = accountDropdown.classList.toggle('open');
                accountTrigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });

            document.addEventListener('click', function (e) {
                if (!accountDropdown.contains(e.target) && !accountTrigger.contains(e.target)) {
                    accountDropdown.classList.remove('open');
                    accountTrigger.setAttribute('aria-expanded', 'false');
                }
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    accountDropdown.classList.remove('open');
                    accountTrigger.setAttribute('aria-expanded', 'false');
                }
            });
        }

    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

})();
