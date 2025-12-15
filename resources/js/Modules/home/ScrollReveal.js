// ===============================================
// ScrollReveal.js
// ===============================================

export default class ScrollReveal {
    constructor(elements) {
        this.elements = Array.from(elements);
        this.observer = null;
        this.init();
    }

    init() {
        this.createObserver();
        this.observeElements();
    }

    createObserver() {
        const options = {
            root: null,
            rootMargin: '0px 0px -100px 0px',
            threshold: 0.15
        };

        this.observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    this.revealElement(entry.target);
                }
            });
        }, options);
    }

    observeElements() {
        this.elements.forEach(element => {
            this.observer.observe(element);
        });
    }

    revealElement(element) {
        const delay = element.dataset.revealDelay || 0;
        
        setTimeout(() => {
            element.classList.add('active');
            // Desconectar después de revelar (one-time animation)
            this.observer.unobserve(element);
        }, delay);
    }

    destroy() {
        if (this.observer) {
            this.observer.disconnect();
        }
    }
}