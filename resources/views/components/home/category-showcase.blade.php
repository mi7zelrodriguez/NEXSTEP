<section class="category-showcase" id="categories">
    <div class="container">
        @include('components.ui.section-header', [
            'label' => 'EXPLORA POR ESTILO',
            'title' => 'Encuentra tu match perfecto',
            'description' => 'Cada categoría está diseñada para un propósito específico. Elige el que mejor se adapte a tu estilo de vida'
        ])

        <div class="categories-grid">
            {{-- Running --}}
            <article class="category-card category-large" data-reveal="fade-up" data-reveal-delay="0">
                <a href="{{ route('catalogo', ['cat' => 'running']) }}" class="category-link">
                    <div class="category-media">
                        <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=1200&q=90" 
                             alt="Running Collection" 
                             class="category-image"
                             loading="lazy">
                        <div class="category-overlay"></div>
                    </div>
                    <div class="category-content">
                        <span class="category-label">PERFORMANCE</span>
                        <h3 class="category-title">Running Elite</h3>
                        <p class="category-description">
                            Tecnología de absorción de impacto y máxima tracción para carreras de alto rendimiento
                        </p>
                        <div class="category-features">
                            <span class="feature-tag">Amortiguación avanzada</span>
                            <span class="feature-tag">Peso ultraligero</span>
                            <span class="feature-tag">Transpirable</span>
                        </div>
                        <div class="category-cta">
                            <span class="cta-text">EXPLORAR</span>
                            <svg class="cta-icon" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M5 12h14m0 0l-6-6m6 6l-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                    </div>
                </a>
            </article>

            {{-- Urban --}}
            <article class="category-card category-large" data-reveal="fade-up" data-reveal-delay="100">
                <a href="{{ route('catalogo', ['cat' => 'urbana']) }}" class="category-link">
                    <div class="category-media">
                        <img src="https://images.unsplash.com/photo-1556906781-9a412961c28c?w=1200&q=90" 
                             alt="Urban Collection" 
                             class="category-image"
                             loading="lazy">
                        <div class="category-overlay"></div>
                    </div>
                    <div class="category-content">
                        <span class="category-label">LIFESTYLE</span>
                        <h3 class="category-title">Street Urban</h3>
                        <p class="category-description">
                            Estilo contemporáneo que define tendencias. Diseño audaz para la ciudad moderna
                        </p>
                        <div class="category-features">
                            <span class="feature-tag">Diseño exclusivo</span>
                            <span class="feature-tag">Comodidad total</span>
                            <span class="feature-tag">Versatilidad</span>
                        </div>
                        <div class="category-cta">
                            <span class="cta-text">EXPLORAR</span>
                            <svg class="cta-icon" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M5 12h14m0 0l-6-6m6 6l-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                    </div>
                </a>
            </article>

            {{-- Training --}}
            <article class="category-card category-medium" data-reveal="fade-up" data-reveal-delay="200">
                <a href="{{ route('catalogo', ['cat' => 'training']) }}" class="category-link">
                    <div class="category-media">
                        <img src="https://images.unsplash.com/photo-1608231387042-66d1773070a5?w=800&q=90" 
                             alt="Training Collection" 
                             class="category-image"
                             loading="lazy">
                        <div class="category-overlay"></div>
                    </div>
                    <div class="category-content">
                        <span class="category-label">FITNESS</span>
                        <h3 class="category-title">Training Pro</h3>
                        <p class="category-description">Estabilidad y soporte para entrenamientos intensos</p>
                        <div class="category-cta">
                            <span class="cta-text">VER MÁS</span>
                            <svg class="cta-icon" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M4 10h12m0 0l-4-4m4 4l-4 4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                    </div>
                </a>
            </article>

            {{-- Basketball --}}
            <article class="category-card category-medium" data-reveal="fade-up" data-reveal-delay="250">
                <a href="{{ route('catalogo', ['cat' => 'basketball']) }}" class="category-link">
                    <div class="category-media">
                        <img src="https://images.unsplash.com/photo-1515396800500-a00145f9d0bf?w=800&q=90" 
                             alt="Basketball Collection" 
                             class="category-image"
                             loading="lazy">
                        <div class="category-overlay"></div>
                    </div>
                    <div class="category-content">
                        <span class="category-label">SPORT</span>
                        <h3 class="category-title">Basketball</h3>
                        <p class="category-description">Máximo soporte de tobillo y tracción explosiva</p>
                        <div class="category-cta">
                            <span class="cta-text">VER MÁS</span>
                            <svg class="cta-icon" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M4 10h12m0 0l-4-4m4 4l-4 4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                    </div>
                </a>
            </article>

            {{-- Limited Edition --}}
            <article class="category-card category-medium" data-reveal="fade-up" data-reveal-delay="300">
                <a href="{{ route('catalogo', ['cat' => 'limited']) }}" class="category-link">
                    <div class="category-media">
                        <img src="https://images.unsplash.com/photo-1460353581641-37baddab0fa2?w=800&q=90" 
                             alt="Limited Edition" 
                             class="category-image"
                             loading="lazy">
                        <div class="category-overlay"></div>
                    </div>
                    <div class="category-content">
                        <span class="category-label category-label-special">EXCLUSIVO</span>
                        <h3 class="category-title">Limited Edition</h3>
                        <p class="category-description">Colecciones únicas y ediciones limitadas</p>
                        <div class="category-badge">NUEVO</div>
                        <div class="category-cta">
                            <span class="cta-text">DESCUBRIR</span>
                            <svg class="cta-icon" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M4 10h12m0 0l-4-4m4 4l-4 4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                    </div>
                </a>
            </article>
        </div>
    </div>
</section>