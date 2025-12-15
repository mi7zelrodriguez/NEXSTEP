// ===============================================
// NewsletterForm.js
// ===============================================

export default class NewsletterForm {
    constructor(form) {
        this.form = form;
        this.submitBtn = form.querySelector('.newsletter-submit');
        this.successMessage = form.querySelector('[data-success-message]');
        this.errorMessage = form.querySelector('[data-error-message]');
        
        this.init();
    }

    init() {
        this.form.addEventListener('submit', (e) => this.handleSubmit(e));
    }

    async handleSubmit(e) {
        e.preventDefault();
        
        const formData = new FormData(this.form);
        const email = formData.get('email');
        
        // Validación básica
        if (!this.validateEmail(email)) {
            this.showError('Por favor ingresa un email válido');
            return;
        }

        // Deshabilita el botón durante el envío
        this.submitBtn.disabled = true;
        this.submitBtn.textContent = 'ENVIANDO...';

        try {
            // Simula una llamada API (reemplazar con tu endpoint real)
            await this.submitToAPI(formData);
            
            this.showSuccess();
            this.form.reset();
        } catch (error) {
            this.showError('Hubo un error. Por favor intenta nuevamente.');
            console.error('Newsletter error:', error);
        } finally {
            this.submitBtn.disabled = false;
            this.submitBtn.innerHTML = `
                <span class="btn-text">Suscribirse</span>
                <svg class="btn-icon" width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <path d="M4 10h12m0 0l-4-4m4 4l-4 4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            `;
        }
    }

    async submitToAPI(formData) {
        // Implementa tu lógica de API aquí
        return new Promise((resolve) => {
            setTimeout(resolve, 1500);
        });
    }

    validateEmail(email) {
        const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return regex.test(email);
    }

    showSuccess() {
        this.hideMessages();
        this.successMessage.style.display = 'flex';
        
        setTimeout(() => {
            this.hideMessages();
        }, 5000);
    }

    showError(message) {
        this.hideMessages();
        this.errorMessage.textContent = message;
        this.errorMessage.style.display = 'flex';
        
        setTimeout(() => {
            this.hideMessages();
        }, 5000);
    }

    hideMessages() {
        this.successMessage.style.display = 'none';
        this.errorMessage.style.display = 'none';
    }

    destroy() {
        this.hideMessages();
    }
}