import './bootstrap';
import Cart from './Modules/Cart';
import Product from './Modules/Product';
import Checkout from './Modules/Checkout';
import Home from './Modules/Home'; // <--- Importamos el nuevo módulo
import Support from './Modules/Support';
import Toast from './Core/Toast';

document.addEventListener('DOMContentLoaded', () => {
    
    // 1. Inicializar Módulos Globales
    new Cart();

    // 2. Inicializar Módulos por Página
    if (document.querySelector('.hero-slider')) {
        new Home(); // <--- Activa el slider y animaciones
    }

    if (document.querySelector('.product-detail-container')) {
        new Product();
    }

    if (document.querySelector('.checkout-container')) {
        new Checkout();
    }
    
    if (document.querySelector('.soporte-container')) {
        new Support();
    }

    // 3. Header Scroll Effect (Para que cambie al bajar)
    const header = document.querySelector('.site-header');
    if (header) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });
    }

    // 4. Notificaciones Flash (Sesión PHP)
    const flashSuccess = document.getElementById('flash-success');
    const flashError = document.getElementById('flash-error');
    if (flashSuccess && flashSuccess.value) Toast.show(flashSuccess.value, 'success');
    if (flashError && flashError.value) Toast.show(flashError.value, 'error');
});

/**
 * ============================================================
 * EXPOSICIÓN GLOBAL DE FUNCIONES (Bridge para onclick="")
 * ============================================================
 */

// Lógica de Wishlist (Ajax Global)
window.toggleWishlist = async function(id, btn) {
    // Animación optimista inmediata
    btn.classList.toggle('active');
    
    try {
        const response = await axios.post('/mi-cuenta/wishlist/toggle', { id: id });
        
        if (response.data.status === 'added') {
            Toast.show('Añadido a favoritos', 'success');
            btn.classList.add('active');
        } else {
            Toast.show('Eliminado de favoritos', 'success');
            btn.classList.remove('active');
        }
    } catch (error) {
        // Si falla (ej: no logueado), revertimos y avisamos
        btn.classList.toggle('active');
        
        if (error.response && error.response.status === 401) {
            window.location.href = '/login'; // Redirigir a login
        } else {
            Toast.show('Error al procesar solicitud', 'error');
        }
    }
};

// Lógica de Cantidad (Producto)
window.updateQty = function(change) {
    const input = document.getElementById('cantidadInput');
    if(!input) return;
    
    const max = parseInt(input.getAttribute('max')) || 100;
    let val = parseInt(input.value) + change;
    
    if (val < 1) val = 1;
    if (val > max) {
        val = max;
        Toast.show(`Stock máximo alcanzado (${max})`, 'error');
    }
    
    input.value = val;
};