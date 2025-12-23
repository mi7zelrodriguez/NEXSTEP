/**
 * Catalogo Module - Sistema de Filtros y Grid
 * Maneja filtros, ordenamiento y carga de productos
 */

export default class Catalogo {
    constructor() {
        console.log('🛍️ Catálogo: Inicializando...');
        
        // Elementos del DOM
        this.filters = document.querySelector('[data-catalog-filters]');
        this.grid = document.querySelector('[data-catalog-grid]');
        this.mobileFilterBtn = document.querySelector('[data-mobile-filter-trigger]');
        this.filtersBackdrop = document.querySelector('[data-filters-backdrop]');
        this.filtersDrawer = document.querySelector('[data-filters-drawer]');
        this.drawerClose = document.querySelector('[data-drawer-close]');
        this.sortSelect = document.querySelector('[data-sort-select]');
        this.priceInputs = document.querySelectorAll('[data-price-input]');
        this.sizeCheckboxes = document.querySelectorAll('[data-size-checkbox]');
        this.clearFiltersBtn = document.querySelector('[data-clear-filters]');
        
        // Estado
        this.activeFilters = this.getActiveFiltersFromURL();
        this.isLoading = false;
        
        this.init();
    }

    init() {
        this.attachEventListeners();
        this.updateActiveFiltersDisplay();
        console.log('✅ Catálogo: Inicializado correctamente');
    }

    attachEventListeners() {
        // Mobile filter toggle
        if (this.mobileFilterBtn) {
            this.mobileFilterBtn.addEventListener('click', () => this.toggleMobileFilters(true));
        }

        if (this.filtersBackdrop) {
            this.filtersBackdrop.addEventListener('click', (e) => {
                if (e.target === this.filtersBackdrop) {
                    this.toggleMobileFilters(false);
                }
            });
        }

        if (this.drawerClose) {
            this.drawerClose.addEventListener('click', () => this.toggleMobileFilters(false));
        }

        // Sort select
        if (this.sortSelect) {
            this.sortSelect.addEventListener('change', (e) => {
                this.applySort(e.target.value);
            });
        }

        // Price inputs con debounce
        if (this.priceInputs.length > 0) {
            let priceTimeout;
            this.priceInputs.forEach(input => {
                input.addEventListener('input', () => {
                    clearTimeout(priceTimeout);
                    priceTimeout = setTimeout(() => {
                        this.applyPriceFilter();
                    }, 800);
                });
            });
        }

        // Size checkboxes
        if (this.sizeCheckboxes.length > 0) {
            this.sizeCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', () => {
                    this.applySizeFilter();
                });
            });
        }

        // Clear filters
        if (this.clearFiltersBtn) {
            this.clearFiltersBtn.addEventListener('click', () => {
                this.clearAllFilters();
            });
        }

        // Category links (delegación de eventos)
        if (this.filters) {
            this.filters.addEventListener('click', (e) => {
                const categoryLink = e.target.closest('[data-category-filter]');
                if (categoryLink) {
                    e.preventDefault();
                    this.applyCategoryFilter(categoryLink.dataset.categoryFilter);
                }
            });
        }
    }

    toggleMobileFilters(show) {
        if (this.filtersBackdrop) {
            if (show) {
                this.filtersBackdrop.classList.add('active');
                document.body.style.overflow = 'hidden';
            } else {
                this.filtersBackdrop.classList.remove('active');
                document.body.style.overflow = '';
            }
        }
    }

    applySort(sortValue) {
        const url = new URL(window.location.href);
        url.searchParams.set('orden', sortValue);
        this.navigateToURL(url);
    }

    applyCategoryFilter(category) {
        const url = new URL(window.location.href);
        if (category && category !== 'all') {
            url.searchParams.set('categoria', category);
        } else {
            url.searchParams.delete('categoria');
        }
        this.navigateToURL(url);
    }

    applyPriceFilter() {
        const minInput = document.querySelector('[data-price-input="min"]');
        const maxInput = document.querySelector('[data-price-input="max"]');
        
        if (!minInput || !maxInput) return;

        const url = new URL(window.location.href);
        
        const minValue = minInput.value;
        const maxValue = maxInput.value;

        if (minValue) {
            url.searchParams.set('precio_min', minValue);
        } else {
            url.searchParams.delete('precio_min');
        }

        if (maxValue) {
            url.searchParams.set('precio_max', maxValue);
        } else {
            url.searchParams.delete('precio_max');
        }

        this.navigateToURL(url);
    }

    applySizeFilter() {
        const selectedSizes = Array.from(this.sizeCheckboxes)
            .filter(checkbox => checkbox.checked)
            .map(checkbox => checkbox.value);

        const url = new URL(window.location.href);
        
        if (selectedSizes.length > 0) {
            url.searchParams.set('tallas', selectedSizes.join(','));
        } else {
            url.searchParams.delete('tallas');
        }

        this.navigateToURL(url);
    }

    clearAllFilters() {
        const url = new URL(window.location.href);
        const keysToKeep = ['q']; // Mantener búsqueda si existe
        
        // Eliminar todos los parámetros excepto los que queremos mantener
        const params = new URLSearchParams(url.search);
        const paramsToDelete = [];
        
        params.forEach((value, key) => {
            if (!keysToKeep.includes(key)) {
                paramsToDelete.push(key);
            }
        });

        paramsToDelete.forEach(key => url.searchParams.delete(key));
        
        this.navigateToURL(url);
    }

    navigateToURL(url) {
        if (this.isLoading) return;
        
        this.isLoading = true;
        if (this.grid) {
            this.grid.classList.add('loading');
        }

        window.location.href = url.toString();
    }

    getActiveFiltersFromURL() {
        const url = new URL(window.location.href);
        return {
            categoria: url.searchParams.get('categoria'),
            precio_min: url.searchParams.get('precio_min'),
            precio_max: url.searchParams.get('precio_max'),
            tallas: url.searchParams.get('tallas')?.split(',') || [],
            orden: url.searchParams.get('orden') || 'reciente'
        };
    }

    updateActiveFiltersDisplay() {
        const activeFiltersContainer = document.querySelector('[data-active-filters]');
        if (!activeFiltersContainer) return;

        const filters = this.activeFilters;
        let hasFilters = false;

        // Limpiar contenedor
        activeFiltersContainer.innerHTML = '';

        // Mostrar filtros activos
        if (filters.categoria) {
            hasFilters = true;
            this.addFilterTag(activeFiltersContainer, 'Categoría', filters.categoria, 'categoria');
        }

        if (filters.precio_min || filters.precio_max) {
            hasFilters = true;
            const label = filters.precio_min && filters.precio_max 
                ? `$${filters.precio_min} - $${filters.precio_max}`
                : filters.precio_min 
                    ? `Desde $${filters.precio_min}`
                    : `Hasta $${filters.precio_max}`;
            this.addFilterTag(activeFiltersContainer, 'Precio', label, 'precio');
        }

        if (filters.tallas.length > 0) {
            hasFilters = true;
            filters.tallas.forEach(talla => {
                this.addFilterTag(activeFiltersContainer, 'Talla', talla, 'talla', talla);
            });
        }

        // Mostrar/ocultar botón de limpiar filtros
        if (this.clearFiltersBtn) {
            this.clearFiltersBtn.style.display = hasFilters ? 'block' : 'none';
        }
    }

    addFilterTag(container, type, value, filterKey, filterValue = null) {
        const tag = document.createElement('div');
        tag.className = 'filter-tag';
        tag.innerHTML = `
            <span>${type}: ${value}</span>
            <button class="filter-tag-remove" data-remove-filter="${filterKey}" data-filter-value="${filterValue || ''}">×</button>
        `;

        tag.querySelector('.filter-tag-remove').addEventListener('click', (e) => {
            this.removeFilter(e.target.dataset.removeFilter, e.target.dataset.filterValue);
        });

        container.appendChild(tag);
    }

    removeFilter(filterKey, filterValue) {
        const url = new URL(window.location.href);

        switch(filterKey) {
            case 'categoria':
                url.searchParams.delete('categoria');
                break;
            case 'precio':
                url.searchParams.delete('precio_min');
                url.searchParams.delete('precio_max');
                break;
            case 'talla':
                const currentTallas = url.searchParams.get('tallas')?.split(',') || [];
                const newTallas = currentTallas.filter(t => t !== filterValue);
                if (newTallas.length > 0) {
                    url.searchParams.set('tallas', newTallas.join(','));
                } else {
                    url.searchParams.delete('tallas');
                }
                break;
        }

        this.navigateToURL(url);
    }

    destroy() {
        console.log('🗑️ Catálogo: Destruyendo instancia');
        // Cleanup si es necesario
    }
}