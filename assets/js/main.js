// /srv/www/wordpress/wp-content/themes/wangcoffee/assets/js/home.js
(function () {
    // Helper
    const $ = (sel, ctx = document) => ctx.querySelector(sel);
    const $$ = (sel, ctx = document) => Array.from(ctx.querySelectorAll(sel));

    // DOM ready
    document.addEventListener('DOMContentLoaded', () => {
        // 1) Footer year
        const yearEl = document.getElementById('year');
        if (yearEl) yearEl.textContent = new Date().getFullYear();

        // 2) Menu toggle (mobile)
        const menuToggle = $('.menu-toggle');
        const menuRoot = $('.menu');
        if (menuToggle && menuRoot) {
            const updateAria = (open) => {
                menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                menuRoot.classList.toggle('open', open);
            };

            updateAria(false);

            menuToggle.addEventListener('click', (e) => {
                e.stopPropagation();
                const isOpen = menuRoot.classList.contains('open');
                updateAria(!isOpen);
            });

            // Close when clicking a link inside menu
            menuRoot.addEventListener('click', (e) => {
                const a = e.target.closest('a');
                if (a) updateAria(false);
            });

            // Close when clicking outside
            document.addEventListener('click', (e) => {
                if (!menuRoot.contains(e.target) && e.target !== menuToggle) {
                    updateAria(false);
                }
            });

            // Close on ESC
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') updateAria(false);
            });
        }


    });
})();