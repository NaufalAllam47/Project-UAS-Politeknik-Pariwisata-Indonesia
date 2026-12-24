import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.data('galleryLightbox', (items = []) => ({
    items: Array.isArray(items) ? items : [],
    open: false,
    index: 0,

    get current() {
        return this.items[this.index] ?? null;
    },

    get count() {
        return this.items.length;
    },

    show(i) {
        if (i < 0 || i >= this.items.length) {
            return;
        }

        this.index = i;
        this.open = true;
    },

    close() {
        this.open = false;
    },

    next() {
        if (!this.open || this.items.length === 0) {
            return;
        }

        this.index = (this.index + 1) % this.items.length;
    },

    prev() {
        if (!this.open || this.items.length === 0) {
            return;
        }

        this.index = (this.index - 1 + this.items.length) % this.items.length;
    },
}));

Alpine.start();
