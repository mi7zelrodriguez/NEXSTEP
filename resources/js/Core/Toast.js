export default class Toast {
    static show(message, type = 'success') {
        let container = document.querySelector('.toast-container');
        
        if (!container) {
            container = document.createElement('div');
            container.className = 'toast-container';
            // Estilos críticos por si el CSS falla, pero idealmente esto está en estilos.css
            container.style.cssText = `position: fixed; bottom: 30px; right: 30px; z-index: 10000; display: flex; flex-direction: column; gap: 10px;`;
            document.body.appendChild(container);
        }

        const toast = document.createElement('div');
        const bgColor = type === 'success' ? '#00c851' : '#ff3547';
        const icon = type === 'success' ? '✓' : '⚠';

        toast.className = 'toast'; // Clase definida en tu CSS
        toast.style.backgroundColor = bgColor;
        toast.style.color = 'white';
        toast.innerHTML = `<span style="font-size: 1.2em; margin-right: 10px;">${icon}</span><span>${message}</span>`;

        container.appendChild(toast);

        // Animación de entrada
        requestAnimationFrame(() => {
            toast.style.opacity = '1';
            toast.style.transform = 'translateY(0)';
        });

        // Auto-eliminar
        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateY(20px)';
            setTimeout(() => toast.remove(), 400);
        }, 3000);
    }
}