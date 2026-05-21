document.addEventListener('DOMContentLoaded', function () {
    const body = document.body;
    const sidebarOverlay = document.querySelector('[data-shell-overlay]');
    const sidebarToggles = document.querySelectorAll('[data-sidebar-toggle]');
    const mobileTopbar = document.querySelector('.mobile-topbar');
    const mobileNav = document.querySelector('[data-mobile-nav]');

    const closeSidebar = function () {
        body.classList.remove('sidebar-open');

        sidebarToggles.forEach(function (toggle) {
            toggle.setAttribute('aria-expanded', 'false');
        });
    };

    sidebarToggles.forEach(function (toggle) {
        toggle.addEventListener('click', function () {
            const isOpen = body.classList.toggle('sidebar-open');
            toggle.setAttribute('aria-expanded', String(isOpen));
        });
    });

    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', closeSidebar);
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeSidebar();
        }
    });

    if (mobileTopbar || mobileNav) {
        let lastScroll = 0;
        const threshold = 72;

        window.addEventListener('scroll', function () {
            const currentScroll = window.pageYOffset || document.documentElement.scrollTop;
            const shouldHide = currentScroll > lastScroll && currentScroll > threshold && !body.classList.contains('sidebar-open');

            if (mobileTopbar) {
                mobileTopbar.classList.toggle('is-hidden', shouldHide);
            }

            if (mobileNav) {
                mobileNav.classList.toggle('is-hidden', shouldHide);
            }

            lastScroll = Math.max(currentScroll, 0);
        }, { passive: true });
    }
});
