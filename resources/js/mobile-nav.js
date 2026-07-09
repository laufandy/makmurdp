/**
 * Mobile navigation utilities: drawer toggle, body scroll lock, click dropdown.
 */
export function initMobileNav() {
    initDrawers();
    initCustomerDropdown();
}

function initDrawers() {
    document.querySelectorAll('[data-drawer-toggle]').forEach((trigger) => {
        const drawerId = trigger.dataset.drawerToggle;
        const drawer = document.getElementById(drawerId);
        if (!drawer) return;

        const overlay = drawer.querySelector('[data-drawer-overlay]');
        const closeBtn = drawer.querySelector('[data-drawer-close]');

        const open = () => {
            drawer.dataset.open = 'true';
            document.body.classList.add('drawer-open');
        };

        const close = () => {
            drawer.dataset.open = 'false';
            document.body.classList.remove('drawer-open');
        };

        trigger.addEventListener('click', (e) => {
            e.preventDefault();
            drawer.dataset.open === 'true' ? close() : open();
        });

        overlay?.addEventListener('click', close);
        closeBtn?.addEventListener('click', close);

        drawer.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', close);
        });
    });

    document.addEventListener('keydown', (e) => {
        if (e.key !== 'Escape') return;
        document.querySelectorAll('[data-drawer][data-open="true"]').forEach((drawer) => {
            drawer.dataset.open = 'false';
        });
        document.body.classList.remove('drawer-open');
    });
}

function initCustomerDropdown() {
    document.querySelectorAll('.customer-menu').forEach((menu) => {
        const trigger = menu.querySelector('.customer-trigger');
        const dropdown = menu.querySelector('.customer-dropdown');
        if (!trigger || !dropdown) return;

        const toggle = (e) => {
            e.stopPropagation();
            dropdown.classList.toggle('hidden');
        };

        trigger.addEventListener('click', toggle);

        document.addEventListener('click', (e) => {
            if (!menu.contains(e.target)) {
                dropdown.classList.add('hidden');
            }
        });
    });
}

document.addEventListener('DOMContentLoaded', initMobileNav);
