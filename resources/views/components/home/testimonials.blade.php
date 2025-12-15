<section class="testimonials-section">
    <div class="testimonials-background"></div>
    
    <div class="container">
        @include('components.ui.section-header', [
            'label' => 'TESTIMONIOS',
            'title' => 'Lo que dicen nuestros clientes',
            'description' => 'Miles de atletas y entusiastas del streetwear confían en NEXSTEP'
        ])

        <div class="testimonials-slider" data-testimonials-slider>
            <div class="testimonials-track" data-slider-track>
                {{-- Testimonio 1 --}}
                <article class="testimonial-card">
                    <div class="testimonial-rating">
                        @for($i = 0; $i < 5; $i++)
                            <svg class="star-icon" width="20" height="20" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M10 0l2.39 7.35h7.73l-6.26 4.55 2.39 7.35L10 14.7l-6.25 4.55 2.39-7.35L0 7.35h7.73L10 0z"/>
                            </svg>
                        @endfor
                    </div>
                    
                    <blockquote class="testimonial-quote">
                        "Las mejores zapatillas que he usado. La comodidad es increíble y el diseño es simplemente espectacular. 
                        Después de 6 meses de uso intensivo siguen como nuevas."
                    </blockquote>

                    <div class="testimonial-author">
                        <div class="author-avatar">
                            <img src="https://i.pravatar.cc/150?img=12" alt="Carlos Mendoza" loading="lazy">
                        </div>
                        <div class="author-info">
                            <div class="author-name">Carlos Mendoza</div>
                            <div class="author-role">Maratonista Profesional</div>
                        </div>
                    </div>

                    <div class="testimonial-product">
                        <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=80&q=80" alt="Producto">
                        <span>NEXSTEP Runner Pro</span>
                    </div>
                </article>

                {{-- Testimonio 2 --}}
                <article class="testimonial-card">
                    <div class="testimonial-rating">
                        @for($i = 0; $i < 5; $i++)
                            <svg class="star-icon" width="20" height="20" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M10 0l2.39 7.35h7.73l-6.26 4.55 2.39 7.35L10 14.7l-6.25 4.55 2.39-7.35L0 7.35h7.73L10 0z"/>
                            </svg>
                        @endfor
                    </div>
                    
                    <blockquote class="testimonial-quote">
                        "El estilo urbano que buscaba. Perfectas para el día a día y súper cómodas. 
                        He recibido muchos cumplidos por ellas. 100% recomendadas."
                    </blockquote>

                    <div class="testimonial-author">
                        <div class="author-avatar">
                            <img src="https://i.pravatar.cc/150?img=45" alt="María García" loading="lazy">
                        </div>
                        <div class="author-info">
                            <div class="author-name">María García</div>
                            <div class="author-role">Diseñadora Gráfica</div>
                        </div>
                    </div>

                    <div class="testimonial-product">
                        <img src="https://images.unsplash.com/photo-1556906781-9a412961c28c?w=80&q=80" alt="Producto">
                        <span>NEXSTEP Urban Classic</span>
                    </div>
                </article>

                {{-- Testimonio 3 --}}
                <article class="testimonial-card">
                    <div class="testimonial-rating">
                        @for($i = 0; $i < 5; $i++)
                            <svg class="star-icon" width="20" height="20" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M10 0l2.39 7.35h7.73l-6.26 4.55 2.39 7.35L10 14.7l-6.25 4.55 2.39-7.35L0 7.35h7.73L10 0z"/>
                            </svg>
                        @endfor
                    </div>
                    
                    <blockquote class="testimonial-quote">
                        "Calidad premium a un precio justo. El soporte de tobillo es excelente para mis entrenamientos de crossfit. 
                        La inversión valió totalmente la pena."
                    </blockquote>

                    <div class="testimonial-author">
                        <div class="author-avatar">
                            <img src="https://i.pravatar.cc/150?img=33" alt="Roberto Sánchez" loading="lazy">
                        </div>
                        <div class="author-info">
                            <div class="author-name">Roberto Sánchez</div>
                            <div class="author-role">Entrenador Personal</div>
                        </div>
                    </div>

                    <div class="testimonial-product">
                        <img src="https://images.unsplash.com/photo-1608231387042-66d1773070a5?w=80&q=80" alt="Producto">
                        <span>NEXSTEP Training Elite</span>
                    </div>
                </article>

                {{-- Testimonio 4 --}}
                <article class="testimonial-card">
                    <div class="testimonial-rating">
                        @for($i = 0; $i < 5; $i++)
                            <svg class="star-icon" width="20" height="20" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M10 0l2.39 7.35h7.73l-6.26 4.55 2.39 7.35L10 14.7l-6.25 4.55 2.39-7.35L0 7.35h7.73L10 0z"/>
                            </svg>
                        @endfor
                    </div>
                    
                    <blockquote class="testimonial-quote">
                        "Llevo años comprando calzado deportivo y estos son los mejores. 
                        La atención al detalle es impresionante y la comodidad no tiene comparación."
                    </blockquote>

                    <div class="testimonial-author">
                        <div class="author-avatar">
                            <img src="https://i.pravatar.cc/150?img=27" alt="Ana Rodríguez" loading="lazy">
                        </div>
                        <div class="author-info">
                            <div class="author-name">Ana Rodríguez</div>
                            <div class="author-role">Influencer Fitness</div>
                        </div>
                    </div>

                    <div class="testimonial-product">
                        <img src="https://images.unsplash.com/photo-1460353581641-37baddab0fa2?w=80&q=80" alt="Producto">
                        <span>NEXSTEP Limited Gold</span>
                    </div>
                </article>
            </div>

            {{-- Controles --}}
            <div class="testimonials-controls">
                <button class="slider-btn slider-prev" data-testimonial-prev aria-label="Anterior">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="M15 18l-6-6 6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                <div class="slider-dots" data-testimonial-dots></div>
                <button class="slider-btn slider-next" data-testimonial-next aria-label="Siguiente">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="M9 18l6-6-6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Trust Badges --}}
        <div class="trust-badges" data-reveal="fade-up">
            <div class="trust-badge">
                <svg class="trust-icon" width="32" height="32" viewBox="0 0 32 32" fill="none">
                    <path d="M16 4l-8 4v6c0 8 8 14 8 14s8-6 8-14V8l-8-4z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                    <path d="M12 16l3 3 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <div class="trust-text">
                    <strong>Compra Segura</strong>
                    <span>Protección al comprador</span>
                </div>
            </div>
            <div class="trust-badge">
                <svg class="trust-icon" width="32" height="32" viewBox="0 0 32 32" fill="none">
                    <path d="M4 16h24M4 8h24M4 24h24" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
                <div class="trust-text">
                    <strong>Envío Express</strong>
                    <span>24-48 horas</span>
                </div>
            </div>
            <div class="trust-badge">
                <svg class="trust-icon" width="32" height="32" viewBox="0 0 32 32" fill="none">
                    <path d="M16 28c6.627 0 12-5.373 12-12S22.627 4 16 4 4 9.373 4 16s5.373 12 12 12z" stroke="currentColor" stroke-width="2"/>
                    <path d="M16 12v4l3 3" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
                <div class="trust-text">
                    <strong>Devoluciones</strong>
                    <span>30 días sin preguntas</span>
                </div>
            </div>
        </div>
    </div>
</section>