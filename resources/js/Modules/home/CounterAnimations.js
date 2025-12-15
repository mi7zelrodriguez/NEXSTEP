// ===============================================
// CounterAnimations.js
// ===============================================

export default class CounterAnimations {
    constructor(elements) {
        this.counters = Array.from(elements);
        this.observer = null;
        this.init();
    }

    init() {
        this.createObserver();
    }

    createObserver() {
        const options = {
            root: null,
            rootMargin: '0px',
            threshold: 0.5
        };

        this.observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    this.animateCounter(entry.target);
                    this.observer.unobserve(entry.target);
                }
            });
        }, options);

        this.counters.forEach(counter => {
            this.observer.observe(counter);
        });
    }

    animateCounter(element) {
        // CORRECCIÓN AQUÍ:
        // Verificamos si el elemento principal tiene el target, si no, buscamos adentro.
        const numberElement = element.hasAttribute('data-target') 
            ? element 
            : element.querySelector('[data-target]');

        // Seguridad por si no encuentra nada
        if (!numberElement) return;

        const target = parseFloat(numberElement.dataset.target);
        const duration = 2000;
        const increment = target / (duration / 16);
        let current = 0;

        const isDecimal = target % 1 !== 0;

        const updateCounter = () => {
            current += increment;
            
            if (current < target) {
                numberElement.textContent = isDecimal 
                    ? current.toFixed(1)
                    : Math.floor(current).toLocaleString('en-US');
                requestAnimationFrame(updateCounter);
            } else {
                numberElement.textContent = isDecimal
                    ? target.toFixed(1)
                    : target.toLocaleString('en-US');
            }
        };

        updateCounter();
    }

    destroy() {
        if (this.observer) {
            this.observer.disconnect();
        }
    }
}