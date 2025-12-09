@extends('layouts.app')

@section('content')
<div class="soporte-container">
    <section class="soporte-hero">
        <div class="container">
            <h1 class="hero-title">Centro de Ayuda</h1>
            <p class="hero-subtitle">¿Cómo podemos ayudarte hoy?</p>
            <div class="search-box">
                <input type="text" id="searchFAQ" placeholder="Buscar preguntas..." class="search-input-large">
                <button class="search-btn-large">🔍</button>
            </div>
        </div>
    </section>

    <section class="faq-section">
        <div class="container">
            <div class="faq-filters">
                <button class="filter-btn active" data-category="all">Todas</button>
                <button class="filter-btn" data-category="envios">Envíos</button>
                <button class="filter-btn" data-category="pagos">Pagos</button>
            </div>

            <div class="faq-list" id="faqList">
                <div class="faq-item" data-category="envios">
                    <div class="faq-question">
                        <span>¿Cuánto tarda mi pedido?</span><span class="faq-icon">+</span>
                    </div>
                    <div class="faq-answer"><p>Generalmente de 2 a 5 días hábiles.</p></div>
                </div>
                <div class="faq-item" data-category="pagos">
                    <div class="faq-question">
                        <span>¿Aceptan PayPal?</span><span class="faq-icon">+</span>
                    </div>
                    <div class="faq-answer"><p>Sí, aceptamos PayPal y tarjetas de crédito.</p></div>
                </div>
                </div>
        </div>
    </section>
</div>
@endsection