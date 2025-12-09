export default class Product {
    constructor() {
        this.mainImage = document.getElementById('mainImage');
        this.zoomContainer = document.querySelector('.main-image-wrapper');
        this.qtyInput = document.getElementById('cantidadInput');
        
        this.initGallery();
        this.initQuantity();
        this.initVariantSelection();
    }

    initGallery() {
        if (!this.mainImage || !this.zoomContainer) return;

        // Zoom Effect
        this.zoomContainer.addEventListener('mousemove', (e) => {
            const rect = this.zoomContainer.getBoundingClientRect();
            const x = (e.clientX - rect.left) / rect.width * 100;
            const y = (e.clientY - rect.top) / rect.height * 100;
            
            this.mainImage.style.transformOrigin = `${x}% ${y}%`;
            this.mainImage.style.transform = 'scale(1.5)';
        });

        this.zoomContainer.addEventListener('mouseleave', () => {
            this.mainImage.style.transform = 'scale(1)';
        });

        // Thumbnails
        document.querySelectorAll('.thumbnail').forEach(thumb => {
            thumb.addEventListener('click', () => {
                const newSrc = thumb.dataset.src;
                if (this.mainImage && newSrc) {
                    this.mainImage.src = newSrc;
                    // Actualizar clase active
                    document.querySelectorAll('.thumbnail').forEach(t => t.classList.remove('active'));
                    thumb.classList.add('active');
                }
            });
        });
    }

    initQuantity() {
        if (!this.qtyInput) return;

        window.updateQty = (change) => {
            const max = parseInt(this.qtyInput.getAttribute('max')) || 100;
            let val = parseInt(this.qtyInput.value) + change;
            if (val < 1) val = 1;
            if (val > max) val = max;
            this.qtyInput.value = val;
        };
    }

    initVariantSelection() {
        // Listener para actualizar el ID de la variante en el input hidden
        // Asume que los radio buttons tienen value="{variante_id}"
        const radios = document.querySelectorAll('input[name="variante_id"]');
        const stockDisplay = document.getElementById('stockDisplay');

        radios.forEach(radio => {
            radio.addEventListener('change', (e) => {
                const stock = e.target.dataset.stock;
                if(stockDisplay) {
                    stockDisplay.innerText = `En stock: ${stock}`;
                }
                if(this.qtyInput) {
                    this.qtyInput.setAttribute('max', stock);
                    if(parseInt(this.qtyInput.value) > stock) this.qtyInput.value = stock;
                }
            });
        });
    }
}