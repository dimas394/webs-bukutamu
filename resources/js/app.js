const sidebar = document.getElementById('sidebar');
const sidebarBackdrop = document.getElementById('sidebar-backdrop');

const openSidebar = () => {
    if (!sidebar || !sidebarBackdrop) {
        return;
    }

    sidebar.classList.remove('-translate-x-full');
    sidebar.classList.add('translate-x-0');
    sidebarBackdrop.classList.remove('hidden');
    document.body.classList.add('overflow-hidden', 'lg:overflow-auto');
};

const closeSidebar = () => {
    if (!sidebar || !sidebarBackdrop) {
        return;
    }

    sidebar.classList.add('-translate-x-full');
    sidebar.classList.remove('translate-x-0');
    sidebarBackdrop.classList.add('hidden');
    document.body.classList.remove('overflow-hidden', 'lg:overflow-auto');
};

document.querySelectorAll('[data-open-sidebar]').forEach((button) => {
    button.addEventListener('click', openSidebar);
});

document.querySelectorAll('[data-close-sidebar]').forEach((button) => {
    button.addEventListener('click', closeSidebar);
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        closeSidebar();
    }
});

document.querySelectorAll('[data-toggle-password]').forEach((button) => {
    const input = document.getElementById(button.dataset.togglePassword);
    const iconShow = button.querySelector('[data-password-show]');
    const iconHide = button.querySelector('[data-password-hide]');

    if (!input) {
        return;
    }

    button.addEventListener('click', () => {
        const isHidden = input.type === 'password';

        input.type = isHidden ? 'text' : 'password';
        iconShow?.classList.toggle('hidden', isHidden);
        iconHide?.classList.toggle('hidden', !isHidden);
        button.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
    });
});
