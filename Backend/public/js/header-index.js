
(function () {
    function init() {
        const header = document.querySelector('.site-header');
        if (!header) return;

        // Header scroll state
        function onScroll() {
            header.classList.toggle('scrolled', window.scrollY > 20);
        }

        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });

        // Active navigation link
        const currentPath = window.location.pathname;

        header.querySelectorAll('.main-nav a').forEach(function (link) {
            try {
                const linkPath = new URL(link.href, window.location.origin).pathname;

                if (linkPath === currentPath) {
                    link.classList.add('active');
                }
            } catch (error) {
                // Ignore invalid links
            }
        });

        // Mobile navigation
        const nav = header.querySelector('#mainNav');
        const toggle = header.querySelector('#navToggle');

        function closeMobileNav() {
            if (!nav || !toggle) return;

            nav.classList.remove('is-open');
            toggle.classList.remove('is-active');
            toggle.setAttribute('aria-expanded', 'false');
        }

        if (nav && toggle) {
            toggle.addEventListener('click', function (event) {
                event.stopPropagation();

                const isOpen = nav.classList.toggle('is-open');

                toggle.classList.toggle('is-active', isOpen);
                toggle.setAttribute('aria-expanded', String(isOpen));
            });

            nav.querySelectorAll('a').forEach(function (link) {
                link.addEventListener('click', closeMobileNav);
            });

            document.addEventListener('click', function (event) {
                if (!nav.contains(event.target) && !toggle.contains(event.target)) {
                    closeMobileNav();
                }
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    closeMobileNav();
                }
            });

            window.addEventListener('resize', function () {
                if (window.innerWidth > 960) {
                    closeMobileNav();
                }
            });
        }

        // Account dropdown
        const accountTrigger = header.querySelector('#accountTrigger');
        const accountDropdown = header.querySelector('#accountDropdown');

        if (accountTrigger && accountDropdown) {
            accountTrigger.addEventListener('click', function (event) {
                event.stopPropagation();

                const isOpen = accountDropdown.classList.toggle('open');
                accountTrigger.setAttribute('aria-expanded', String(isOpen));
            });

            document.addEventListener('click', function (event) {
                if (
                    !accountDropdown.contains(event.target) &&
                    !accountTrigger.contains(event.target)
                ) {
                    accountDropdown.classList.remove('open');
                    accountTrigger.setAttribute('aria-expanded', 'false');
                }
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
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
