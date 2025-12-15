// ===============================================
// HeroSlider.js
// ===============================================

export default class HeroSlider {
    constructor(element) {
        console.log('🎬 HeroSlider: Constructor iniciado');
        
        this.slider = element;
        this.slides = element.querySelectorAll('.hero-slide');
        this.indicators = element.parentElement.querySelectorAll('[data-indicators] .indicator');
        this.prevBtn = element.parentElement.querySelector('[data-slide-prev]');
        this.nextBtn = element.parentElement.querySelector('[data-slide-next]');
        
        this.currentSlide = 0;
        this.autoplayInterval = null;
        this.autoplayDelay = 6000;
        this.isTransitioning = false;

        console.log(`📊 Encontrados ${this.slides.length} slides`);
        console.log(`📊 Encontrados ${this.indicators.length} indicadores`);

        this.init();
    }

    init() {
        console.log('🚀 HeroSlider: Inicializando...');
        
        // CRÍTICO: Asegurar que el primer slide esté activo
        this.ensureFirstSlideActive();
        
        this.attachEventListeners();
        this.startAutoplay();
        
        console.log('✅ HeroSlider: Completamente inicializado');
    }

    /**
     * Asegura que el primer slide esté activo
     * Esto es crítico porque a veces el HTML pierde la clase "active"
     */
    ensureFirstSlideActive() {
        // Buscar si ya hay un slide activo
        const activeSlide = Array.from(this.slides).findIndex(slide => 
            slide.classList.contains('active')
        );

        if (activeSlide !== -1) {
            // Ya hay un slide activo, usar ese índice
            this.currentSlide = activeSlide;
            console.log(`✅ Slide activo encontrado en índice ${activeSlide}`);
        } else {
            // No hay slide activo, activar el primero
            console.log('⚠️ No se encontró slide activo, activando el primero...');
            this.slides[0].classList.add('active');
            if (this.indicators[0]) {
                this.indicators[0].classList.add('active');
            }
            this.currentSlide = 0;
            console.log('✅ Primer slide activado manualmente');
        }
    }

    attachEventListeners() {
        // Navegación con botones
        if (this.prevBtn) {
            this.prevBtn.addEventListener('click', () => {
                console.log('⬅️ Botón anterior clickeado');
                this.previousSlide();
            });
        }

        if (this.nextBtn) {
            this.nextBtn.addEventListener('click', () => {
                console.log('➡️ Botón siguiente clickeado');
                this.nextSlide();
            });
        }

        // Navegación con indicadores
        this.indicators.forEach((indicator, index) => {
            indicator.addEventListener('click', () => {
                console.log(`🎯 Indicador ${index} clickeado`);
                this.goToSlide(index);
            });
        });

        // Navegación con teclado
        document.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowLeft') {
                console.log('⌨️ Flecha izquierda presionada');
                this.previousSlide();
            }
            if (e.key === 'ArrowRight') {
                console.log('⌨️ Flecha derecha presionada');
                this.nextSlide();
            }
        });

        // Touch/swipe support
        let touchStartX = 0;
        let touchEndX = 0;

        this.slider.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0].screenX;
        });

        this.slider.addEventListener('touchend', (e) => {
            touchEndX = e.changedTouches[0].screenX;
            this.handleSwipe(touchStartX, touchEndX);
        });
    }

    handleSwipe(startX, endX) {
        const diff = startX - endX;
        if (Math.abs(diff) > 50) {
            if (diff > 0) {
                console.log('👆 Swipe izquierda detectado');
                this.nextSlide();
            } else {
                console.log('👆 Swipe derecha detectado');
                this.previousSlide();
            }
        }
    }

    goToSlide(index) {
        if (this.isTransitioning || index === this.currentSlide) {
            console.log('⏸️ Transición en progreso o mismo slide, ignorando...');
            return;
        }
        
        console.log(`🎬 Cambiando de slide ${this.currentSlide} a ${index}`);
        this.isTransitioning = true;
        
        // Remueve clase active del slide actual
        this.slides[this.currentSlide].classList.remove('active');
        if (this.indicators[this.currentSlide]) {
            this.indicators[this.currentSlide].classList.remove('active');
        }
        
        // Actualiza el índice
        this.currentSlide = index;
        
        // Añade clase active al nuevo slide
        this.slides[this.currentSlide].classList.add('active');
        if (this.indicators[this.currentSlide]) {
            this.indicators[this.currentSlide].classList.add('active');
        }
        
        console.log(`✅ Slide ${index} ahora está activo`);
        
        // Reset transition flag
        setTimeout(() => {
            this.isTransitioning = false;
        }, 1200);
        
        // Reinicia autoplay
        this.resetAutoplay();
    }

    nextSlide() {
        const nextIndex = (this.currentSlide + 1) % this.slides.length;
        this.goToSlide(nextIndex);
    }

    previousSlide() {
        const prevIndex = (this.currentSlide - 1 + this.slides.length) % this.slides.length;
        this.goToSlide(prevIndex);
    }

    startAutoplay() {
        console.log('▶️ Autoplay iniciado');
        this.autoplayInterval = setInterval(() => {
            this.nextSlide();
        }, this.autoplayDelay);
    }

    stopAutoplay() {
        if (this.autoplayInterval) {
            console.log('⏸️ Autoplay detenido');
            clearInterval(this.autoplayInterval);
            this.autoplayInterval = null;
        }
    }

    resetAutoplay() {
        this.stopAutoplay();
        this.startAutoplay();
    }

    pause() {
        console.log('⏸️ HeroSlider pausado');
        this.stopAutoplay();
    }

    resume() {
        console.log('▶️ HeroSlider reanudado');
        this.startAutoplay();
    }

    destroy() {
        console.log('🗑️ HeroSlider destruido');
        this.stopAutoplay();
    }
}