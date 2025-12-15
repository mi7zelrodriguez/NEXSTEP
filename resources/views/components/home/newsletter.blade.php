<section class="newsletter-section">
    <div class="newsletter-container">
        <div class="newsletter-decoration">
            <div class="decoration-blob decoration-blob-1"></div>
            <div class="decoration-blob decoration-blob-2"></div>
            <div class="decoration-grid"></div>
        </div>

        <div class="newsletter-content" data-reveal="zoom-in">
            <div class="newsletter-icon">
                <svg width="64" height="64" viewBox="0 0 64 64" fill="none">
                    <path d="M8 16h48v32H8V16z" stroke="currentColor" stroke-width="2"/>
                    <path d="M8 16l24 16 24-16" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>

            <h2 class="newsletter-title">
                Únete a la comunidad <span class="title-highlight">NEXSTEP</span>
            </h2>
            
            <p class="newsletter-description">
                Sé el primero en conocer nuestros lanzamientos exclusivos, ofertas especiales y 
                recibe <strong>15% de descuento</strong> en tu primera compra.
            </p>

            <form class="newsletter-form" data-newsletter-form action="#" method="POST">
                @csrf
                <div class="form-wrapper">
                    <div class="input-group">
                        <svg class="input-icon" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M2.5 5h15v10h-15V5z" stroke="currentColor" stroke-width="1.5"/>
                            <path d="M2.5 5l7.5 5 7.5-5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <input 
                            type="email" 
                            name="email" 
                            placeholder="tu@email.com" 
                            class="newsletter-input"
                            required
                            aria-label="Email">
                    </div>
                    <button type="submit" class="newsletter-submit">
                        <span class="btn-text">Suscribirse</span>
                        <svg class="btn-icon" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M4 10h12m0 0l-4-4m4 4l-4 4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </div>

                <div class="form-footer">
                    <label class="checkbox-label">
                        <input type="checkbox" name="acepta_terminos" required>
                        <span class="checkbox-text">
                            Acepto recibir comunicaciones comerciales y la 
                            <a href="{{ route('soporte') }}#privacidad">política de privacidad</a>
                        </span>
                    </label>
                </div>

                {{-- Mensaje de Éxito --}}
                <div class="form-message form-success" data-success-message style="display: none;">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M10 18a8 8 0 100-16 8 8 0 000 16zm-1-11l4 4-4 4-1.5-1.5L9 12l-1.5-1.5L9 9z"/>
                    </svg>
                    ¡Gracias por suscribirte! Revisa tu email para confirmar.
                </div>

                {{-- Mensaje de Error --}}
                <div class="form-message form-error" data-error-message style="display: none;">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M10 18a8 8 0 100-16 8 8 0 000 16zM9 9h2v4H9V9zm0-4h2v2H9V5z"/>
                    </svg>
                    Hubo un error. Por favor intenta nuevamente.
                </div>
            </form>

            <div class="newsletter-benefits">
                <div class="benefit-item" data-reveal="fade-up" data-reveal-delay="100">
                    <svg class="benefit-icon" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                    </svg>
                    <span>Lanzamientos exclusivos</span>
                </div>
                <div class="benefit-item" data-reveal="fade-up" data-reveal-delay="200">
                    <svg class="benefit-icon" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span>Acceso anticipado</span>
                </div>
                <div class="benefit-item" data-reveal="fade-up" data-reveal-delay="300">
                    <svg class="benefit-icon" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span>Ofertas especiales</span>
                </div>
            </div>

            <div class="newsletter-social" data-reveal="fade-up" data-reveal-delay="400">
                <p class="social-title">Síguenos en redes sociales</p>
                <div class="social-links">
                    <a href="#" class="social-link" aria-label="Instagram">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                        </svg>
                    </a>
                    <a href="#" class="social-link" aria-label="Facebook">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                    </a>
                    <a href="#" class="social-link" aria-label="Twitter">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                        </svg>
                    </a>
                    <a href="#" class="social-link" aria-label="YouTube">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>