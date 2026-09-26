/* ============================================================
   header-index.js
   NextStep AI — Premium Animated Header (Blade version)
   الهيدر نفسه جاي من partials/header.blade.php
   هاد الملف بس للتأثيرات الحركية + منطق الحساب
   ============================================================ */

(function () {

<<<<<<< HEAD
    var homeUrl = '/';
    var logoUrl = '/assets/logo.png';
    var aboutUrl = '/about';
    var universitiesUrl = '/universities';
    var quizUrl = '/quiz';
    var loginUrl = '/login';


    /* ========================================================
       HEADER HTML
       ======================================================== */

    document.write(

        '<header class="site-header">' +

            /* عناصر الحركة الخلفية */
            '<span class="header-orb orb-one"></span>' +
            '<span class="header-orb orb-two"></span>' +
            '<span class="header-orb orb-three"></span>' +

            '<div class="nav-inner">' +

                /* =================================================
                   BRAND
                   ================================================= */

                '<a href="' + homeUrl + '" class="brand-mark">' +

                    '<span class="brand-logo-box">' +

                        '<img src="' + logoUrl + '" ' +
                             'alt="NextStep AI" ' +
                             'class="brand-logo">' +

                    '</span>' +

                    '<div class="brand-text">' +
                        'NextStep<span>AI</span>' +
                    '</div>' +

                '</a>' +


                /* =================================================
                   NAVIGATION
                   ================================================= */

                '<nav class="main-nav">' +

                    '<ul>' +

                        '<li>' +
                            '<a href="' + aboutUrl + '">' +
                                '<span>عن المنصة</span>' +
                                '<span class="nav-icon">' +
                                    '<svg viewBox="0 0 24 24" aria-hidden="true">' +
                                        '<circle cx="12" cy="8" r="4" />' +
                                        '<path d="M4 21c0-4.4 3.6-8 8-8s8 3.6 8 8" />' +
                                    '</svg>' +
                                '</span>' +
                            '</a>' +
                        '</li>' +

                        '<li>' +
                            '<a href="' + universitiesUrl + '">' +
                                '<span>الجامعات</span>' +
                                '<span class="nav-icon">' +
                                    '<svg viewBox="0 0 24 24" aria-hidden="true">' +
                                        '<path d="M12 3 2 8l10 5 10-5-10-5Z" />' +
                                        '<path d="M6 10.5V16c0 1.7 2.7 3 6 3s6-1.3 6-3v-5.5" />' +
                                    '</svg>' +
                                '</span>' +
                            '</a>' +
                        '</li>' +

                        '<li>' +
                            '<a href="' + quizUrl + '">' +
                                '<span>الاختبار الذكي</span>' +
                                '<span class="nav-icon">' +
                                    '<svg viewBox="0 0 24 24" aria-hidden="true">' +
                                        '<path d="M4 20V10" />' +
                                        '<path d="M10 20V4" />' +
                                        '<path d="M16 20v-7" />' +
                                        '<path d="M20 20v-3" />' +
                                    '</svg>' +
                                '</span>' +
                            '</a>' +
                        '</li>' +

                        '<li>' +
                            '<a href="' + homeUrl + '">' +
                                '<span>الرئيسية</span>' +
                                '<span class="nav-icon">' +
                                    '<svg viewBox="0 0 24 24" aria-hidden="true">' +
                                        '<path d="M4 11.5 12 4l8 7.5" />' +
                                        '<path d="M6 10v9a1 1 0 0 0 1 1h4v-5h2v5h4a1 1 0 0 0 1-1v-9" />' +
                                    '</svg>' +
                                '</span>' +
                            '</a>' +
                        '</li>' +

                    '</ul>' +

                '</nav>' +


                /* =================================================
                   ACTIONS
                   ================================================= */

                '<div class="nav-actions">' +

                    '<a href="' + loginUrl + '" class="btn-signin">' +
                        '<span>تسجيل دخول</span>' +
                    '</a>' +

                '</div>' +

            '</div>' +

        '</header>'
    );


    /* ============================================================
       INIT
       ============================================================ */

=======
>>>>>>> 2ccdeef9d99d1901ee3aa9785faac96b323cb3d0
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
