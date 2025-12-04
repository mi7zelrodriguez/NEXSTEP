/* ============================================================
   SNEAKERS PRO - LARAVEL ENGINE (ADAPTADO)
   ============================================================ */

const App = {
    state: {
        isCartOpen: false,
        isAnimating: false,
        currency: '$'
    },

    init() {
        console.log('🚀 NEXSTEP Laravel Engine Started');
        this.bindGlobalEvents();
        this.initPlugins();
        this.setupCSRF(); // Nuevo para Laravel
    },

    // Configurar Token de seguridad para Ajax
    setupCSRF() {
        const token = document.querySelector('meta[name="csrf-token"]');
        if (token) {
            window.csrfToken = token.content;
        }
    },

    initPlugins() {
        this.UI.initScrollReveal();
        this.UI.initHeaderScroll();
        this.UI.initCartButton();
        this.Cart.init();
        this.Shop.initHeroSlider();
        this.Shop.initMarquee();
        this.Product.initGalleryZoom();
        this.Product.initSizeSelector(); // Asegurar que cargue
        this.Product.initAccordion();
        this.Checkout.initValidators();
        this.UI.initNotifications();
    },

    /* ---------------------------------------------
       SISTEMA UI
    --------------------------------------------- */
    UI: {
        initScrollReveal() {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('active');
                    }
                });
            }, { threshold: 0.1 });
            
            document.querySelectorAll('.reveal, .reveal-up, .product-card').forEach((el, index) => {
                el.style.transitionDelay = `${index * 0.05}s`;
                observer.observe(el);
            });
        },

        initHeaderScroll() {
            const header = document.querySelector('.site-header');
            if (!header) return;
            window.addEventListener("scroll", () => {
                window.pageYOffset > 50 ? header.classList.add('scrolled') : header.classList.remove('scrolled');
            });
        },

        initCartButton() {
            const trigger = document.getElementById("cartTrigger");
            const closeBtn = document.getElementById("closeCartBtn");
            const backdrop = document.getElementById("cartBackdrop");

            if (trigger) trigger.addEventListener("click", (e) => { e.preventDefault(); this.toggleCart(true); });
            if (closeBtn) closeBtn.addEventListener("click", () => this.toggleCart(false));
            if (backdrop) backdrop.addEventListener("click", (e) => { if(e.target === backdrop) this.toggleCart(false); });
            
            // Auto-abrir si viene redirigido con éxito
            if(window.location.search.includes('cart=open')) {
                this.toggleCart(true);
            }
        },

        toggleCart(show) {
            const backdrop = document.getElementById("cartBackdrop");
            if (!backdrop) return;
            
            if (show) {
                backdrop.classList.add("active");
                document.body.style.overflow = "hidden";
            } else {
                backdrop.classList.remove("active");
                document.body.style.overflow = "";
            }
        },

        // Sistema de notificaciones mejorado
        showToast(msg, type = 'success') {
            let container = document.querySelector('.toast-container');
            if (!container) {
                container = document.createElement('div');
                container.className = 'toast-container';
                container.style.cssText = `position: fixed; bottom: 30px; right: 30px; z-index: 10000; display: flex; flexDirection: column; gap: 10px;`;
                document.body.appendChild(container);
            }

            const toast = document.createElement('div');
            toast.style.cssText = `
                background: ${type === 'success' ? '#00c851' : '#ff3547'};
                color: white; padding: 16px 24px; border-radius: 8px; font-weight: 600;
                box-shadow: 0 10px 40px rgba(0,0,0,0.3); opacity: 0; transform: translateY(20px);
                transition: all 0.4s ease; display: flex; align-items: center; gap: 12px;
            `;
            toast.innerHTML = `<span style="font-size: 20px;">${type === 'success' ? '✓' : '⚠'}</span><span>${msg}</span>`;

            container.appendChild(toast);
            requestAnimationFrame(() => { toast.style.opacity = '1'; toast.style.transform = 'translateY(0)'; });
            setTimeout(() => {
                toast.style.opacity = '0'; toast.style.transform = 'translateY(20px)';
                setTimeout(() => toast.remove(), 400);
            }, 3000);
        },
        
        initNotifications() {
            // Mostrar notificaciones de sesión de Laravel si existen
            // Estas se inyectan en el HTML desde Blade
            const flashSuccess = document.getElementById('flash-success');
            const flashError = document.getElementById('flash-error');
            
            if(flashSuccess) this.showToast(flashSuccess.value, 'success');
            if(flashError) this.showToast(flashError.value, 'error');
        }
    },

    /* ---------------------------------------------
       CARRITO (AJAX SIN RECARGAS)
    --------------------------------------------- */
    Cart: {
        init() {
            // Evento para AÑADIR (Formularios)
            document.body.addEventListener("submit", e => {
                if (e.target.matches(".form-add-cart") || e.target.matches(".form-agregar-carrito")) {
                    e.preventDefault();
                    this.addItem(e.target);
                }
            });

            // Evento para ELIMINAR (Delegación de eventos para elementos dinámicos)
            document.body.addEventListener("click", e => {
                if (e.target.classList.contains("cart-remove-btn")) {
                    e.preventDefault();
                    const id = e.target.dataset.id;
                    this.removeItem(id, e.target); // Pasamos el botón para efecto visual
                }
            });
        },

        async addItem(form) {
            const btn = form.querySelector("button[type='submit']");
            const originalContent = btn.innerHTML;
            
            // Feedback visual de carga
            btn.innerHTML = `<span class="spinner"></span>`;
            btn.style.pointerEvents = "none";
            btn.style.opacity = "0.7";

            try {
                const formData = new FormData(form);
                
                const res = await fetch("/cart/add", {
                    method: "POST",
                    headers: {
                        'X-CSRF-TOKEN': window.csrfToken,
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const data = await res.json();

                if (data.success) {
                    this.updateUI(data); // Actualizar todo el HTML
                    App.UI.showToast("Producto añadido al carrito", "success");
                    App.UI.toggleCart(true); // Abrir el carrito automáticamente
                }

            } catch (error) {
                console.error(error);
                App.UI.showToast("Error al conectar con el servidor", "error");
            } finally {
                // Restaurar botón
                btn.innerHTML = originalContent;
                btn.style.pointerEvents = "initial";
                btn.style.opacity = "1";
            }
        },

        async removeItem(id, btnElement) {
            // Efecto visual inmediato (opcional)
            const itemRow = btnElement.closest('.cart-item');
            if(itemRow) itemRow.style.opacity = '0.5';

            try {
                const formData = new FormData();
                formData.append('id', id);

                const res = await fetch("/cart/remove", {
                    method: "POST",
                    headers: {
                        'X-CSRF-TOKEN': window.csrfToken,
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const data = await res.json();

                if (data.success) {
                    this.updateUI(data);
                    App.UI.showToast("Producto eliminado", "success");
                }

            } catch (error) {
                console.error(error);
                if(itemRow) itemRow.style.opacity = '1'; // Revertir si falla
                App.UI.showToast("No se pudo eliminar el item", "error");
            }
        },

        // Función centralizada para actualizar el DOM
        updateUI(data) {
            // 1. Actualizar contador en el header
            const counts = document.querySelectorAll('.cart-count-number');
            counts.forEach(el => {
                el.innerText = data.totalItems;
                el.classList.add('bump'); // Animación CSS pequeña
                setTimeout(() => el.classList.remove('bump'), 300);
            });

            // 2. Actualizar lista de items (Inyectar HTML del servidor)
            const container = document.getElementById('cartItemsContainer');
            if(container) container.innerHTML = data.html;

            // 3. Actualizar Totales y Footer
            const footer = document.getElementById('cartFooter');
            const totalText = document.getElementById('cartTotalText');
            
            if (footer && totalText) {
                totalText.innerText = data.totalPrice;
                // Mostrar/Ocultar footer según si hay items
                footer.style.display = data.hasItems ? 'block' : 'none';
            }
        }
    },

    /* ---------------------------------------------
       SHOP MODULES
    --------------------------------------------- */
    Shop: {
        initHeroSlider() {
            const slides = document.querySelectorAll(".hero-slider .slide");
            if (!slides.length) return;
            let current = 0;
            slides[0].classList.add('active');
            setInterval(() => {
                slides[current].classList.remove("active");
                current = (current + 1) % slides.length;
                slides[current].classList.add("active");
            }, 5000);
        },

        initMarquee() {
            const track = document.querySelector('.marquee-track');
            if (!track) return;
            if (!track.dataset.duplicated) {
                track.innerHTML += track.innerHTML;
                track.dataset.duplicated = 'true';
            }
        }
    },

    /* ---------------------------------------------
       PRODUCTO
    --------------------------------------------- */
    Product: {
        initGalleryZoom() {
            const container = document.querySelector('.main-image-wrapper');
            const img = document.querySelector('.detail-main-img');
            if (!container || !img) return;

            container.addEventListener('mousemove', e => {
                const rect = container.getBoundingClientRect();
                const x = (e.clientX - rect.left) / rect.width * 100;
                const y = (e.clientY - rect.top) / rect.height * 100;
                img.style.transformOrigin = `${x}% ${y}%`;
                img.style.transform = 'scale(1.5)';
            });
            container.addEventListener('mouseleave', () => {
                img.style.transform = 'scale(1)';
            });
        },

        initSizeSelector() {
            // Manejo visual de selección de talla
            const options = document.querySelectorAll('.size-option input');
            options.forEach(opt => {
                opt.addEventListener('change', () => {
                   // Visual logic handled by CSS :checked
                });
            });
        },

        initAccordion() {
            const headers = document.querySelectorAll('.accordion-header');
            headers.forEach(header => {
                header.addEventListener('click', () => {
                    const item = header.parentElement;
                    const isActive = item.classList.contains('active');
                    document.querySelectorAll('.accordion-item').forEach(i => {
                        i.classList.remove('active');
                        const icon = i.querySelector('.accordion-icon');
                        if(icon) icon.textContent = '+';
                    });
                    if (!isActive) {
                        item.classList.add('active');
                        const icon = header.querySelector('.accordion-icon');
                        if(icon) icon.textContent = '−';
                    }
                });
            });
        }
    },

    /* ---------------------------------------------
       CHECKOUT
    --------------------------------------------- */
    Checkout: {
        initValidators() {
            const inputs = document.querySelectorAll('.form-input');
            inputs.forEach(input => {
                input.addEventListener('blur', () => {
                    if(input.value.trim() !== '') input.style.borderColor = '#007d48';
                });
            });
        }
    },
    
    bindGlobalEvents() {
        // Exponer globalmente para onclicks inline
        window.changeMainImage = (url, thumb) => {
             document.getElementById('mainImage').src = url;
             document.querySelectorAll('.thumbnail').forEach(t => t.classList.remove('active'));
             thumb.classList.add('active');
        };
        
        window.toggleFAQ = (el) => {
            const item = el.closest('.faq-item');
            item.classList.toggle('active');
        };
    }
};

/* ============================================
   LÓGICA WISHLIST (Global)
   ============================================ */
window.toggleWishlist = async function(id, btn) {
    // 1. Verificar si está logueado (Laravel inyecta una variable global o meta tag, 
    // pero aquí usaremos una comprobación simple o dejamos que el servidor rebote).
    
    // Efecto visual optimista (cambia antes de que el servidor responda)
    const isActive = btn.classList.contains('active');
    btn.classList.toggle('active');

    try {
        const response = await fetch("/mi-cuenta/wishlist/toggle", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ id: id })
        });

        if (response.status === 401) {
            // Si no está logueado, redirigir a login
            window.location.href = "/login";
            return;
        }

        const data = await response.json();
        
        // Notificación opcional
        if(window.App && window.App.UI) {
            window.App.UI.showToast(data.message, "success");
        }

    } catch (error) {
        console.error("Error wishlist:", error);
        // Revertir cambio si falló
        btn.classList.toggle('active');
        alert("Ocurrió un error. Intenta nuevamente.");
    }
};

document.addEventListener("DOMContentLoaded", () => App.init());

// Estilo para spinner de carga
const style = document.createElement('style');
style.textContent = `.spinner { display:inline-block;width:16px;height:16px;border:2px solid currentColor;border-top-color:transparent;border-radius:50%;animation:spin 0.6s linear infinite } @keyframes spin { to { transform: rotate(360deg); } }`;
document.head.appendChild(style);