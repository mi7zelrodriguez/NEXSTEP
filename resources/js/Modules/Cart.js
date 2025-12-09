import Toast from '../Core/Toast';

export default class Cart {
    constructor() {
        this.selectors = {
            trigger: document.getElementById('cartTrigger'),
            backdrop: document.getElementById('cartBackdrop'),
            closeBtn: document.getElementById('closeCartBtn'),
            drawer: document.getElementById('cartDrawer'),
            container: document.getElementById('cartItemsContainer'),
            totalPrice: document.getElementById('cartTotalText'),
            countBadges: document.querySelectorAll('.cart-count-number'),
            footer: document.getElementById('cartFooter')
        };

        this.initEvents();
    }

    initEvents() {
        // Abrir/Cerrar
        if (this.selectors.trigger) {
            this.selectors.trigger.addEventListener('click', (e) => {
                e.preventDefault();
                this.toggle(true);
            });
        }

        if (this.selectors.closeBtn) {
            this.selectors.closeBtn.addEventListener('click', () => this.toggle(false));
        }

        if (this.selectors.backdrop) {
            this.selectors.backdrop.addEventListener('click', (e) => {
                if (e.target === this.selectors.backdrop) this.toggle(false);
            });
        }

        // Delegación de eventos para eliminar items (porque son dinámicos)
        if (this.selectors.container) {
            this.selectors.container.addEventListener('click', (e) => {
                if (e.target.classList.contains('cart-remove-btn')) {
                    const id = e.target.dataset.id; // ID de la variante
                    this.removeItem(id, e.target);
                }
            });
        }

        // Interceptar formularios de agregar
        document.querySelectorAll('.form-agregar-carrito').forEach(form => {
            form.addEventListener('submit', (e) => {
                e.preventDefault();
                this.addItem(form);
            });
        });
    }

    toggle(show) {
        if (!this.selectors.backdrop) return;
        
        if (show) {
            this.selectors.backdrop.classList.add('active');
            document.body.style.overflow = 'hidden';
        } else {
            this.selectors.backdrop.classList.remove('active');
            document.body.style.overflow = '';
        }
    }

    async addItem(form) {
        const btn = form.querySelector("button[type='submit']");
        const originalText = btn.innerHTML;
        
        // Estado de carga
        btn.innerHTML = '<span class="spinner">⏳</span>';
        btn.disabled = true;

        try {
            const formData = new FormData(form);
            // Laravel espera 'variante_id', asegúrate que el input tenga ese name o mapealo aquí
            
            const response = await axios.post('/cart/add', formData);
            const data = response.data;

            if (data.success) {
                this.updateUI(data);
                Toast.show('Producto añadido al carrito', 'success');
                this.toggle(true);
            }
        } catch (error) {
            console.error(error);
            const msg = error.response?.data?.message || 'Error al añadir';
            Toast.show(msg, 'error');
        } finally {
            btn.innerHTML = originalText;
            btn.disabled = false;
        }
    }

    async removeItem(id, btnElement) {
        // Feedback visual inmediato
        const row = btnElement.closest('.cart-item');
        row.style.opacity = '0.5';

        try {
            const response = await axios.post('/cart/remove', { id: id });
            const data = response.data;

            if (data.success) {
                this.updateUI(data);
                Toast.show('Producto eliminado', 'success');
            }
        } catch (error) {
            row.style.opacity = '1';
            Toast.show('No se pudo eliminar', 'error');
        }
    }

    updateUI(data) {
        // 1. Contadores
        this.selectors.countBadges.forEach(el => el.innerText = data.totalItems);
        
        // 2. HTML del Drawer
        if (this.selectors.container) {
            this.selectors.container.innerHTML = data.html;
        }

        // 3. Totales
        if (this.selectors.totalPrice) {
            this.selectors.totalPrice.innerText = `$ ${data.totalPrice}`; // Asumiendo que el back manda formateado o float
        }

        // 4. Mostrar/Ocultar Footer
        if (this.selectors.footer) {
            this.selectors.footer.style.display = data.totalItems > 0 ? 'block' : 'none';
        }
    }
}