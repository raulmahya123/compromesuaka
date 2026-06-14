import './bootstrap';

const dashboardShell = document.querySelector('[data-dashboard-shell]');

if (dashboardShell) {
    const sidebar = dashboardShell.querySelector('[data-dashboard-sidebar]');
    const content = dashboardShell.querySelector('[data-dashboard-content]');
    const overlay = dashboardShell.querySelector('[data-dashboard-overlay]');
    const openButtons = dashboardShell.querySelectorAll('[data-sidebar-open]');
    const closeButtons = dashboardShell.querySelectorAll('[data-sidebar-close]');
    const collapseButtons = dashboardShell.querySelectorAll('[data-sidebar-collapse]');
    const navButtons = dashboardShell.querySelectorAll('[data-dashboard-tab]');
    const panels = dashboardShell.querySelectorAll('[data-dashboard-panel]');
    const title = dashboardShell.querySelector('[data-dashboard-title]');
    const labels = dashboardShell.querySelectorAll('[data-sidebar-label]');
    const tabNames = {
        overview: 'Overview',
        content: 'Brand Content',
        packages: 'Packages',
        events: 'Events',
        gallery: 'Gallery',
        testimonials: 'Testimonials',
        newsletter: 'Newsletter',
        leads: 'Contact Leads',
    };

    const setMobileOpen = (open) => {
        sidebar.classList.toggle('-translate-x-full', !open);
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

    const setPanel = (panelName) => {
        panels.forEach((panel) => panel.classList.toggle('hidden', panel.dataset.dashboardPanel !== panelName));
        navButtons.forEach((button) => {
            const active = button.dataset.dashboardTab === panelName;
            button.classList.toggle('bg-mesuaka-cream', active);
            button.classList.toggle('text-mesuaka-green', active);
            button.classList.toggle('text-mesuaka-cream/75', !active);
        });

        if (title) {
            title.textContent = tabNames[panelName] || 'Dashboard';
        }

        window.location.hash = panelName;
        setMobileOpen(false);
    };

    openButtons.forEach((button) => button.addEventListener('click', () => setMobileOpen(true)));
    closeButtons.forEach((button) => button.addEventListener('click', () => setMobileOpen(false)));
    overlay.addEventListener('click', () => setMobileOpen(false));
    collapseButtons.forEach((button) => {
        button.addEventListener('click', () => setCollapsed(!sidebar.classList.contains('lg:w-20')));
    });
    navButtons.forEach((button) => {
        button.addEventListener('click', () => setPanel(button.dataset.dashboardTab));
    });

    setCollapsed(localStorage.getItem('mesuaka-sidebar-collapsed') === '1');
    const initialPanel = (window.location.hash || '#overview').replace('#', '');
    setPanel(tabNames[initialPanel] ? initialPanel : 'overview');
}
