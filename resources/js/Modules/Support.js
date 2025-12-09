export default class Support {
    constructor() {
        this.filterBtns = document.querySelectorAll('.filter-btn');
        this.faqItems = document.querySelectorAll('.faq-item');
        this.searchInput = document.getElementById('searchFAQ');

        this.init();
    }

    init() {
        if (this.filterBtns.length > 0) this.initFilters();
        if (this.searchInput) this.initSearch();
        this.initAccordion();
    }

    initFilters() {
        this.filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                // UI Activa
                this.filterBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                // Lógica de filtro
                const cat = btn.dataset.category;
                this.faqItems.forEach(item => {
                    if (cat === 'all' || item.dataset.category === cat) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });
    }

    initSearch() {
        this.searchInput.addEventListener('input', (e) => {
            const term = e.target.value.toLowerCase();
            this.faqItems.forEach(item => {
                const text = item.innerText.toLowerCase();
                item.style.display = text.includes(term) ? 'block' : 'none';
            });
        });
    }

    initAccordion() {
        // Delegación de eventos para clicks en preguntas
        const list = document.getElementById('faqList');
        if(!list) return;

        list.addEventListener('click', (e) => {
            const header = e.target.closest('.faq-question');
            if (!header) return;

            const item = header.closest('.faq-item');
            const wasActive = item.classList.contains('active');

            // Cerrar todos
            this.faqItems.forEach(i => i.classList.remove('active'));

            // Abrir el actual si no estaba abierto
            if (!wasActive) item.classList.add('active');
        });
    }
}