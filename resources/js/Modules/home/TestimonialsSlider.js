// ===============================================
// TestimonialsSlider.js
// ===============================================

export default class TestimonialsSlider {
    constructor(element) {
        this.slider = element;
        this.track = element.querySelector('[data-slider-track]');
        this.cards = element.querySelectorAll('.testimonial-card');
        this.prevBtn = element.querySelector('[data-testimonial-prev]');
        this.nextBtn = element.querySelector('[data-testimonial-next]');
        this.dotsContainer = element.querySelector('[data-testimonial-dots]');
        
        this.currentIndex = 0;
        this.cardWidth = 0;
        this.visibleCards = this.getVisibleCards();

        this.init();
    }

    init() {
        this.createDots();
        this.calculateDimensions();
        this.attachEventListeners();
        this.updateSlider();
    }

    getVisibleCards() {
        const width = window.innerWidth;
        if (width >= 1024) return 3;
        if (width >= 768) return 2;
        return 1;
    }

    calculateDimensions() {
        if (this.cards.length > 0) {
            const card = this.cards[0];
            const style = window.getComputedStyle(card);
            const gap = parseInt(window.getComputedStyle(this.track).gap);
            this.cardWidth = card.offsetWidth + gap;
        }
    }

    createDots() {
        const totalDots = Math.ceil(this.cards.length / this.visibleCards);
        
        for (let i = 0; i < totalDots; i++) {
            const dot = document.createElement('button');
            dot.classList.add('slider-dot');
            if (i === 0) dot.classList.add('active');
            dot.addEventListener('click', () => this.goToSlide(i * this.visibleCards));
            this.dotsContainer.appendChild(dot);
        }
    }

    attachEventListeners() {
        this.prevBtn?.addEventListener('click', () => this.previous());
        this.nextBtn?.addEventListener('click', () => this.next());

        window.addEventListener('resize', () => {
            this.visibleCards = this.getVisibleCards();
            this.calculateDimensions();
            this.updateSlider();
        });
    }

    goToSlide(index) {
        this.currentIndex = Math.max(0, Math.min(index, this.cards.length - this.visibleCards));
        this.updateSlider();
    }

    next() {
        if (this.currentIndex < this.cards.length - this.visibleCards) {
            this.currentIndex++;
            this.updateSlider();
        }
    }

    previous() {
        if (this.currentIndex > 0) {
            this.currentIndex--;
            this.updateSlider();
        }
    }

    updateSlider() {
        const offset = -this.currentIndex * this.cardWidth;
        this.track.style.transform = `translateX(${offset}px)`;
        
        // Update dots
        const dots = this.dotsContainer.querySelectorAll('.slider-dot');
        const activeDot = Math.floor(this.currentIndex / this.visibleCards);
        
        dots.forEach((dot, index) => {
            dot.classList.toggle('active', index === activeDot);
        });
    }

    destroy() {
        this.track.style.transform = '';
    }
}