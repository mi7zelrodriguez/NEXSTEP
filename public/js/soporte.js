/* ============================================
   SOPORTE.JS - FAQ Interactivo
============================================ */

document.addEventListener('DOMContentLoaded', () => {
    initSoporte();
});

function initSoporte() {
    initFAQFilters();
    initFAQSearch();
}

/**
 * FAQ: Sistema de filtros por categoría
 */
function initFAQFilters() {
    const filterButtons = document.querySelectorAll('.filter-btn');
    const faqItems = document.querySelectorAll('.faq-item');

    filterButtons.forEach(button => {
        button.addEventListener('click', () => {
            const category = button.dataset.category;
            filterButtons.forEach(btn => btn.classList.remove('active'));
            button.classList.add('active');

            faqItems.forEach(item => {
                if (category === 'all' || item.dataset.category === category) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
}

/**
 * FAQ: Búsqueda en tiempo real
 */
function initFAQSearch() {
    const searchInput = document.getElementById('searchFAQ');
    const faqItems = document.querySelectorAll('.faq-item');

    if (!searchInput) return;

    searchInput.addEventListener('input', (e) => {
        const query = e.target.value.toLowerCase().trim();

        faqItems.forEach(item => {
            const text = item.innerText.toLowerCase();
            if (text.includes(query)) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    });
}

// Función global para el onclick del HTML
window.toggleFAQ = function(element) {
    const faqItem = element.closest('.faq-item');
    const wasActive = faqItem.classList.contains('active');
    
    // Cerrar otros
    document.querySelectorAll('.faq-item').forEach(item => item.classList.remove('active'));
    
    if (!wasActive) {
        faqItem.classList.add('active');
    }
};