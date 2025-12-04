@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/styles-soporte.css') }}">
@endpush

@section('content')
<div class="soporte-container">

    <section class="soporte-hero">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">¿Cómo podemos ayudarte?</h1>
                <p class="hero-subtitle">Encuentra respuestas rápidas o contáctanos directamente</p>
                <div class="search-box">
                    <input type="text" id="searchFAQ" placeholder="Busca tu pregunta..." class="search-input-large">
                    <button class="search-btn-large">🔍</button>
                </div>
            </div>
        </div>
    </section>

    <section class="quick-actions">
        <div class="container">
            <div class="actions-grid">
                <div class="action-card">
                    <div class="action-icon">📧</div>
                    <h3 class="action-title">Email</h3>
                    <p class="action-desc">Respuesta en 24h</p>
                    <a href="mailto:soporte@sneakerspro.com" class="action-link">Enviar Email</a>
                </div>
                <div class="action-card">
                    <div class="action-icon">💬</div>
                    <h3 class="action-title">Chat en Vivo</h3>
                    <p class="action-desc">Respuesta inmediata</p>
                    <button onclick="alert('Chat próximamente')" class="action-link">Iniciar Chat</button>
                </div>
                <div class="action-card">
                    <div class="action-icon">📞</div>
                    <h3 class="action-title">Teléfono</h3>
                    <p class="action-desc">Lun-Vie 9AM-6PM</p>
                    <a href="tel:+51999999999" class="action-link">+51 999 999 999</a>
                </div>
            </div>
        </div>
    </section>

    <section class="faq-section">
        <div class="container">
            <h2 class="section-title">Preguntas Frecuentes</h2>
            
            <div class="faq-filters">
                <button class="filter-btn active" data-category="all">Todas</button>
                <button class="filter-btn" data-category="envios">Envíos</button>
                <button class="filter-btn" data-category="devoluciones">Devoluciones</button>
                <button class="filter-btn" data-category="pagos">Pagos</button>
            </div>

            <div class="faq-list" id="faqList">
                <div class="faq-item" data-category="envios">
                    <div class="faq-question" onclick="toggleFAQ(this)">
                        <span>¿Cuánto tarda el envío?</span><span class="faq-icon">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>Los tiempos varían: Lima (24-48h), Provincia (3-5 días hábiles).</p>
                    </div>
                </div>
                <div class="faq-item" data-category="envios">
                    <div class="faq-question" onclick="toggleFAQ(this)">
                        <span>¿El envío es gratis?</span><span class="faq-icon">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>Sí, en compras superiores a $100.</p>
                    </div>
                </div>

                <div class="faq-item" data-category="devoluciones">
                    <div class="faq-question" onclick="toggleFAQ(this)">
                        <span>¿Política de devoluciones?</span><span class="faq-icon">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>Aceptamos devoluciones dentro de los 30 días posteriores a la compra.</p>
                    </div>
                </div>

                <div class="faq-item" data-category="pagos">
                    <div class="faq-question" onclick="toggleFAQ(this)">
                        <span>¿Qué métodos aceptan?</span><span class="faq-icon">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>Visa, Mastercard, AMEX, PayPal y Transferencia Bancaria.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="contact-section">
        <div class="container">
            <div class="contact-wrapper">
                <div class="contact-info">
                    <h2>¿Aún tienes dudas?</h2>
                    <p>Escríbenos y te responderemos en menos de 24 horas.</p>
                    <div class="contact-details">
                        <div class="detail-item"><strong>Email:</strong> soporte@sneakerspro.com</div>
                        <div class="detail-item"><strong>Teléfono:</strong> +51 999 999 999</div>
                    </div>
                </div>

                <form class="contact-form" onsubmit="event.preventDefault(); alert('Mensaje enviado (Simulación)');">
                    <div class="form-group">
                        <label>Nombre</label>
                        <input type="text" required placeholder="Tu nombre completo">
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" required placeholder="tu@email.com">
                    </div>
                    <div class="form-group">
                        <label>Asunto</label>
                        <select required>
                            <option value="">Selecciona una opción</option>
                            <option value="envio">Consulta sobre envío</option>
                            <option value="producto">Producto</option>
                            <option value="otro">Otro</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Mensaje</label>
                        <textarea required rows="5" placeholder="Describe tu consulta..."></textarea>
                    </div>
                    <button type="submit" class="btn-submit">Enviar Mensaje</button>
                </form>
            </div>
        </div>
    </section>

</div>
@endsection