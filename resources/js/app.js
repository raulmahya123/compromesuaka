import './bootstrap';

const dashboardShell = document.querySelector('[data-dashboard-shell]');

if (dashboardShell) {
    const sidebar = dashboardShell.querySelector('[data-dashboard-sidebar]');
    const content = dashboardShell.querySelector('[data-dashboard-content]');
    const overlay = dashboardShell.querySelector('[data-dashboard-overlay]');
    const openButtons = dashboardShell.querySelectorAll('[data-sidebar-open]');
    const closeButtons = dashboardShell.querySelectorAll('[data-sidebar-close]');
    const collapseButtons = dashboardShell.querySelectorAll('[data-sidebar-collapse]');
    const labels = dashboardShell.querySelectorAll('[data-sidebar-label]');

    const setMobileOpen = (open) => {
        sidebar.classList.toggle('-translate-x-full', !open);
        sidebar.classList.toggle('translate-x-0', open);
        overlay.classList.toggle('hidden', !open);
    };

    const setCollapsed = (collapsed) => {
        sidebar.classList.toggle('lg:w-20', collapsed);
        sidebar.classList.toggle('lg:w-72', !collapsed);
        content.classList.toggle('lg:pl-20', collapsed);
        content.classList.toggle('lg:pl-72', !collapsed);
        labels.forEach((label) => label.classList.toggle('lg:hidden', collapsed));
        localStorage.setItem('mesuaka-sidebar-collapsed', collapsed ? '1' : '0');
    };

    openButtons.forEach((button) => button.addEventListener('click', () => setMobileOpen(true)));
    closeButtons.forEach((button) => button.addEventListener('click', () => setMobileOpen(false)));
    overlay.addEventListener('click', () => setMobileOpen(false));
    collapseButtons.forEach((button) => {
        button.addEventListener('click', () => setCollapsed(!sidebar.classList.contains('lg:w-20')));
    });
    setCollapsed(localStorage.getItem('mesuaka-sidebar-collapsed') === '1');
}
