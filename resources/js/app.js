import Alpine from '@alpinejs/csp';

window.Alpine = Alpine;

Alpine.data('navbar', () => ({
    mobileMenuOpen: false,

    get mobileMenuClosed() {
        return !this.mobileMenuOpen;
    },

    get ariaExpanded() {
        return this.mobileMenuOpen ? 'true' : 'false';
    },

    toggle() {
        this.mobileMenuOpen = !this.mobileMenuOpen;
    },

    close() {
        this.mobileMenuOpen = false;
    },
}));

Alpine.start();
