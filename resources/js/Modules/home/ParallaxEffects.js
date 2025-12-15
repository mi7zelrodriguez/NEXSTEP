// ===============================================
// ParallaxEffects.js
// ===============================================

export default class ParallaxEffects {
    constructor(elements) {
        this.elements = Array.from(elements);
        this.ticking = false;
        this.init();
    }

    init() {
        this.attachScrollListener();
        this.update(); // Initial update
    }

    attachScrollListener() {
        window.addEventListener('scroll', () => {
            this.requestTick();
        });
    }

    requestTick() {
        if (!this.ticking) {
            requestAnimationFrame(() => {
                this.update();
                this.ticking = false;
            });
            this.ticking = true;
        }
    }

    update() {
        const scrolled = window.pageYOffset;

        this.elements.forEach(element => {
            const speed = parseFloat(element.dataset.speed) || 0.5;
            const rect = element.getBoundingClientRect();
            const elementTop = rect.top + scrolled;
            const elementVisible = scrolled + window.innerHeight > elementTop && scrolled < elementTop + rect.height;

            if (elementVisible) {
                const yPos = (scrolled - elementTop) * speed;
                element.style.transform = `translateY(${yPos}px)`;
            }
        });
    }

    destroy() {
        this.elements.forEach(element => {
            element.style.transform = '';
        });
    }
}