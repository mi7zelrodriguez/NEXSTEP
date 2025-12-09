export default class Home {
    constructor() {
        this.initHeroSlider();
        this.initScrollReveal();
    }

    initHeroSlider() {
        const slides = document.querySelectorAll(".hero-slider .slide");
        if (slides.length === 0) return;

        let current = 0;
        // Asegurar que el primero sea visible
        slides[0].classList.add('active');

        setInterval(() => {
            slides[current].classList.remove("active");
            current = (current + 1) % slides.length;
            slides[current].classList.add("active");
        }, 5000);
    }

    initScrollReveal() {
        // Esta lógica hace aparecer las estadísticas y tarjetas suavemente
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.reveal, .reveal-up, .product-card, .featured-card').forEach((el) => {
            observer.observe(el);
        });
    }
}