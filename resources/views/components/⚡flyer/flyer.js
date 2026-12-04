Alpine.data('flyerModal', (flyers, slideCount) => ({
    flyers,
    slideCount,
    slideIndex: 0,
    currentIndex: 0,
    currentFlyer: null,
    timer: null,

    init() {
        this.startAutoplay();
    },

    destroy() {
        this.stopAutoplay();
    },

    startAutoplay() {
        this.stopAutoplay();

        if (this.slideCount > 1 && !this.$refs.modal.open) {
            this.timer = setInterval(() => this.nextSlide(), 4000);
        }
    },

    stopAutoplay() {
        clearInterval(this.timer);
        this.timer = null;
    },

    nextSlide() {
        this.slideIndex = (this.slideIndex + 1) % this.slideCount;
    },

    previousSlide() {
        this.slideIndex = (this.slideIndex - 1 + this.slideCount) % this.slideCount;
    },

    openModal(flyerId) {
        const index = this.flyers.findIndex((flyer) => flyer.id === flyerId);

        if (index === -1) {
            return;
        }

        this.currentIndex = index;
        this.currentFlyer = this.flyers[index];
        this.stopAutoplay();
        this.$refs.modal.showModal();
    },

    nextModal() {
        this.currentIndex = (this.currentIndex + 1) % this.flyers.length;
        this.currentFlyer = this.flyers[this.currentIndex];
    },

    previousModal() {
        this.currentIndex = (this.currentIndex - 1 + this.flyers.length) % this.flyers.length;
        this.currentFlyer = this.flyers[this.currentIndex];
    },
}));
