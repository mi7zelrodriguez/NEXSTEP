export default class Checkout {
    constructor() {
        this.form = document.getElementById('checkout-form');
        this.inputs = document.querySelectorAll('.form-input');
        
        if (this.form) {
            this.initValidation();
        }
    }

    initValidation() {
        // Validación visual on-blur
        this.inputs.forEach(input => {
            input.addEventListener('blur', () => {
                if (input.hasAttribute('required') && !input.value.trim()) {
                    input.style.borderColor = '#ef4444';
                } else {
                    input.style.borderColor = '#007d48'; // Verde éxito
                }
            });
        });

        // Loader al enviar
        this.form.addEventListener('submit', () => {
            const btn = this.form.querySelector('button[type="submit"]');
            if(btn) {
                btn.innerHTML = 'Procesando...';
                btn.style.opacity = '0.7';
                btn.disabled = true;
            }
        });
    }
}