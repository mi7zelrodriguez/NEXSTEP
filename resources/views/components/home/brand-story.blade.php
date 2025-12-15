<section class="brand-story-section" id="story">
    <div class="brand-story-container">
        <div class="story-content" data-reveal="fade-right">
            <span class="story-label">NUESTRA FILOSOFÍA</span>
            <h2 class="story-title">Diseñado para <br>los que nunca <br>se detienen</h2>
            
            <div class="story-text">
                <p>
                    En <strong>NEXSTEP</strong>, creemos que cada paso cuenta. Desde 2020, hemos redefinido 
                    el concepto de calzado premium combinando tecnología de vanguardia con diseño urbano 
                    contemporáneo.
                </p>
                <p>
                    Nuestra misión es simple: crear productos que no solo se vean increíbles, sino que 
                    impulsen tu rendimiento al máximo. Cada par está diseñado con materiales sostenibles 
                    y probado por atletas profesionales.
                </p>
            </div>

            <div class="story-features">
                <div class="feature-item">
                    <div class="feature-icon">
                        <svg width="32" height="32" viewBox="0 0 32 32" fill="none">
                            <path d="M16 4v24M8 12l8-8 8 8M8 20l8 8 8-8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div class="feature-content">
                        <h4>Innovación Constante</h4>
                        <p>Tecnología que evoluciona contigo</p>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="feature-icon">
                        <svg width="32" height="32" viewBox="0 0 32 32" fill="none">
                            <path d="M16 28c6.627 0 12-5.373 12-12S22.627 4 16 4 4 9.373 4 16s5.373 12 12 12z" stroke="currentColor" stroke-width="2"/>
                            <path d="M12 16l3 3 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div class="feature-content">
                        <h4>Calidad Garantizada</h4>
                        <p>2 años de garantía en todos los productos</p>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="feature-icon">
                        <svg width="32" height="32" viewBox="0 0 32 32" fill="none">
                            <path d="M16 4l4 8 8 4-8 4-4 8-4-8-8-4 8-4 4-8z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div class="feature-content">
                        <h4>Sostenibilidad</h4>
                        <p>100% materiales reciclables y renovables</p>
                    </div>
                </div>
            </div>

            <a href="{{ route('soporte') }}" class="btn-story">
                CONOCE MÁS SOBRE NOSOTROS
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <path d="M4 10h12m0 0l-4-4m4 4l-4 4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
        </div>

        <div class="story-media" data-reveal="fade-left">
            <div class="media-grid">
                <div class="media-item media-large" data-parallax data-speed="0.3">
                    <img src="https://images.unsplash.com/photo-1606107557195-0e29a4b5b4aa?w=800&q=90" 
                         alt="NEXSTEP Craftsmanship" 
                         loading="lazy">
                </div>
                <div class="media-item media-small" data-parallax data-speed="0.5">
                    <img src="https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?w=600&q=90" 
                         alt="NEXSTEP Design" 
                         loading="lazy">
                </div>
                <div class="media-item media-small" data-parallax data-speed="0.4">
                    <img src="https://images.unsplash.com/photo-1549298916-b41d501d3772?w=600&q=90" 
                         alt="NEXSTEP Innovation" 
                         loading="lazy">
                </div>
            </div>

            {{-- Decorative Elements --}}
            <div class="story-decoration">
                <div class="decoration-circle" data-parallax data-speed="0.2"></div>
                <div class="decoration-line" data-parallax data-speed="0.6"></div>
            </div>
        </div>
    </div>

    {{-- Floating Stats --}}
    <div class="floating-stats">
        <div class="floating-stat" data-reveal="zoom-in" data-reveal-delay="0">
            <div class="stat-value" data-counter data-target="50000">0</div>
            <div class="stat-text">Pares vendidos</div>
        </div>
        <div class="floating-stat" data-reveal="zoom-in" data-reveal-delay="100">
            <div class="stat-value" data-counter data-target="120">0</div>
            <div class="stat-text">Países alcanzados</div>
        </div>
        <div class="floating-stat" data-reveal="zoom-in" data-reveal-delay="200">
            <div class="stat-value" data-counter data-target="4.9">0</div>
            <div class="stat-text">Rating promedio</div>
        </div>
    </div>
</section>