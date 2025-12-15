/**
 * Home Module - Orquestador Principal
 * 
 * Implementa el patrón Facade para coordinar todos los módulos
 * de la página de inicio siguiendo principios SOLID y GRASP
 */

import HeroSlider from './home/HeroSlider.js';
import ScrollReveal from './home/ScrollReveal.js';
import ParallaxEffects from './home/ParallaxEffects.js';
import CounterAnimations from './home/CounterAnimations.js';
import TestimonialsSlider from './home/TestimonialsSlider.js';
import NewsletterForm from './home/NewsletterForm.js';

class Home {
    constructor() {
        console.log('🏠 Home: Constructor iniciado');
        this.modules = new Map();
        this.init();
    }

    /**
     * Inicializa todos los módulos de la página
     * Principio: Single Responsibility - cada método tiene una única responsabilidad
     */
    init() {
        console.log('🚀 Home: Inicializando módulos...');
        this.initializeModules();
        this.attachEventListeners();
        this.handlePageVisibility();
        console.log('✅ Home: Todos los módulos inicializados');
    }

    /**
     * Inicializa los módulos individuales
     * Principio: Dependency Injection - los módulos se inyectan como dependencias
     */
    initializeModules() {
        // Hero Slider (PRIORIDAD MÁXIMA)
        const heroSliderElement = document.querySelector('[data-hero-slider]');
        if (heroSliderElement) {
            console.log('✅ Inicializando Hero Slider...');
            this.modules.set('heroSlider', new HeroSlider(heroSliderElement));
        } else {
            console.warn('⚠️ No se encontró elemento [data-hero-slider]');
        }

        // Scroll Reveal Animations
        const revealElements = document.querySelectorAll('[data-reveal]');
        if (revealElements.length > 0) {
            console.log(`✅ Inicializando Scroll Reveal (${revealElements.length} elementos)...`);
            this.modules.set('scrollReveal', new ScrollReveal(revealElements));
        }

        // Parallax Effects
        const parallaxElements = document.querySelectorAll('[data-parallax]');
        if (parallaxElements.length > 0) {
            console.log(`✅ Inicializando Parallax (${parallaxElements.length} elementos)...`);
            this.modules.set('parallax', new ParallaxEffects(parallaxElements));
        }

        // Counter Animations
        const counterElements = document.querySelectorAll('[data-counter]');
        if (counterElements.length > 0) {
            console.log(`✅ Inicializando Counters (${counterElements.length} elementos)...`);
            this.modules.set('counters', new CounterAnimations(counterElements));
        }

        // Testimonials Slider
        const testimonialsSlider = document.querySelector('[data-testimonials-slider]');
        if (testimonialsSlider) {
            console.log('✅ Inicializando Testimonials Slider...');
            this.modules.set('testimonials', new TestimonialsSlider(testimonialsSlider));
        }

        // Newsletter Form
        const newsletterForm = document.querySelector('[data-newsletter-form]');
        if (newsletterForm) {
            console.log('✅ Inicializando Newsletter Form...');
            this.modules.set('newsletter', new NewsletterForm(newsletterForm));
        }
    }

    /**
     * Adjunta event listeners globales
     * Principio: Low Coupling - eventos manejados centralmente
     */
    attachEventListeners() {
        // Smooth scroll para anclas
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', this.handleSmoothScroll.bind(this));
        });

        // Optimización de performance en resize
        let resizeTimeout;
        window.addEventListener('resize', () => {
            clearTimeout(resizeTimeout);
            resizeTimeout = setTimeout(() => {
                this.handleResize();
            }, 250);
        });
    }

    /**
     * Maneja el smooth scroll
     * @param {Event} e - Evento de click
     */
    handleSmoothScroll(e) {
        const href = e.currentTarget.getAttribute('href');
        
        if (href.startsWith('#') && href.length > 1) {
            const target = document.querySelector(href);
            
            if (target) {
                e.preventDefault();
                const headerOffset = 80;
                const elementPosition = target.getBoundingClientRect().top;
                const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

                window.scrollTo({
                    top: offsetPosition,
                    behavior: 'smooth'
                });
            }
        }
    }

    /**
     * Maneja el resize de la ventana
     * Principio: Open/Closed - cada módulo maneja su propio resize
     */
    handleResize() {
        this.modules.forEach(module => {
            if (typeof module.handleResize === 'function') {
                module.handleResize();
            }
        });
    }

    /**
     * Maneja la visibilidad de la página para optimizar performance
     * Principio: Single Responsibility - gestión centralizada de visibilidad
     */
    handlePageVisibility() {
        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                console.log('👁️ Página oculta - pausando animaciones');
                this.pauseAnimations();
            } else {
                console.log('👁️ Página visible - reanudando animaciones');
                this.resumeAnimations();
            }
        });
    }

    /**
     * Pausa animaciones cuando la página no es visible
     */
    pauseAnimations() {
        this.modules.forEach(module => {
            if (typeof module.pause === 'function') {
                module.pause();
            }
        });
    }

    /**
     * Resume animaciones cuando la página es visible
     */
    resumeAnimations() {
        this.modules.forEach(module => {
            if (typeof module.resume === 'function') {
                module.resume();
            }
        });
    }

    /**
     * Destruye todos los módulos y limpia event listeners
     * Principio: Proper Resource Management
     */
    destroy() {
        console.log('🗑️ Destruyendo módulos de Home');
        this.modules.forEach(module => {
            if (typeof module.destroy === 'function') {
                module.destroy();
            }
        });
        this.modules.clear();
    }
}

// Inicializa la clase cuando el DOM está listo
if (document.readyState === 'loading') {
    console.log('⏳ Esperando DOMContentLoaded...');
    document.addEventListener('DOMContentLoaded', () => {
        console.log('✅ DOM cargado, inicializando Home');
        window.homeInstance = new Home();
    });
} else {
    console.log('✅ DOM ya cargado, inicializando Home inmediatamente');
    window.homeInstance = new Home();
}

export default Home;