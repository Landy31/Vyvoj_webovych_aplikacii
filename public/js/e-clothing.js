class ProductCatalogManager {
    constructor(root) {
        this.root = root;
        this.rowsContainer = root.querySelector('[data-product-rows]');
        this.rows = Array.from(root.querySelectorAll('[data-product-row]'));
        this.emptyMessage = root.querySelector('[data-filter-empty]');
        this.searchInput = root.querySelector('[data-filter-search]');
        this.categoryInput = root.querySelector('[data-filter-category]');
        this.minPriceInput = root.querySelector('[data-filter-min-price]');
        this.maxPriceInput = root.querySelector('[data-filter-max-price]');
        this.stockInput = root.querySelector('[data-filter-stock]');
        this.sortInput = root.querySelector('[data-filter-sort]');
        this.counter = root.querySelector('[data-filter-count]');
        this.resetButton = root.querySelector('[data-filter-reset]');
        this.filterForm = root.querySelector('[data-product-filters]');
        this.collator = new Intl.Collator('sk', { sensitivity: 'base', numeric: true });
        this.bindEvents();
        this.update();
    }

    normalize(value) {
        return String(value ?? '')
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .toLocaleLowerCase('sk')
            .trim();
    }

    readFilters() {
        return {
            phrase: this.normalize(this.searchInput.value),
            category: this.categoryInput.value,
            minPrice: this.minPriceInput.value === '' ? null : Number(this.minPriceInput.value),
            maxPrice: this.maxPriceInput.value === '' ? null : Number(this.maxPriceInput.value),
            stock: this.stockInput.value
        };
    }

    matches(row, filters) {
        const searchableText = this.normalize([
            row.dataset.name,
            row.dataset.description,
            row.dataset.categoryName,
            row.dataset.size,
            row.dataset.color
        ].join(' '));
        const price = Number(row.dataset.price);
        const stock = Number(row.dataset.stock);

        if (filters.phrase && !searchableText.includes(filters.phrase)) return false;
        if (filters.category === 'none' && row.dataset.categoryId !== '') return false;
        if (filters.category && filters.category !== 'none' && row.dataset.categoryId !== filters.category) return false;
        if (filters.minPrice !== null && price < filters.minPrice) return false;
        if (filters.maxPrice !== null && price > filters.maxPrice) return false;
        if (filters.stock === 'available' && stock <= 0) return false;
        if (filters.stock === 'low' && (stock <= 0 || stock > 5)) return false;
        if (filters.stock === 'empty' && stock > 0) return false;
        return true;
    }

    compareRows(sortMode) {
        const byName = (a, b) => this.collator.compare(a.dataset.name, b.dataset.name);
        const byPrice = (a, b) => Number(a.dataset.price) - Number(b.dataset.price);
        const byStock = (a, b) => Number(a.dataset.stock) - Number(b.dataset.stock);

        switch (sortMode) {
            case 'name-asc': return byName;
            case 'name-desc': return (a, b) => byName(b, a);
            case 'price-asc': return byPrice;
            case 'price-desc': return (a, b) => byPrice(b, a);
            case 'stock-asc': return byStock;
            case 'stock-desc': return (a, b) => byStock(b, a);
            default: return (a, b) => Number(b.dataset.originalOrder) - Number(a.dataset.originalOrder);
        }
    }

    bindEvents() {
        this.filterForm.addEventListener('submit', (event) => event.preventDefault());
        [this.searchInput, this.minPriceInput, this.maxPriceInput].forEach((input) => {
            input.addEventListener('input', () => this.update());
        });
        [this.categoryInput, this.stockInput, this.sortInput].forEach((input) => {
            input.addEventListener('change', () => this.update());
        });
        this.resetButton.addEventListener('click', () => {
            window.requestAnimationFrame(() => this.update());
        });
    }

    update() {
        const filters = this.readFilters();
        const comparator = this.compareRows(this.sortInput.value);
        this.rows.sort(comparator);
        let visibleCount = 0;

        this.rows.forEach((row) => {
            const isVisible = this.matches(row, filters);
            row.hidden = !isVisible;
            this.rowsContainer.insertBefore(row, this.emptyMessage);
            if (isVisible) visibleCount += 1;
        });

        this.emptyMessage.hidden = visibleCount !== 0;
        this.counter.textContent = `Zobrazených ${visibleCount} z ${this.rows.length} produktov`;
    }
}

class CategoryProductAssignmentManager {
    constructor(root) {
        this.root = root;
        this.searchInput = root.querySelector('[data-assignment-search]');
        this.items = Array.from(root.querySelectorAll('[data-assignment-item]'));
        this.counter = root.querySelector('[data-assignment-count]');
        this.selectVisibleButton = root.querySelector('[data-assignment-select-visible]');
        this.clearVisibleButton = root.querySelector('[data-assignment-clear-visible]');
        this.bindEvents();
        this.update();
    }

    normalize(value) {
        return String(value ?? '')
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .toLocaleLowerCase('sk')
            .trim();
    }

    visibleItems() {
        return this.items.filter((item) => !item.hidden);
    }

    update() {
        const phrase = this.normalize(this.searchInput.value);
        let selectedCount = 0;
        let visibleCount = 0;

        this.items.forEach((item) => {
            const isVisible = this.normalize(item.textContent).includes(phrase);
            const checkbox = item.querySelector('input[type="checkbox"]');
            item.hidden = !isVisible;
            if (checkbox.checked) selectedCount += 1;
            if (isVisible) visibleCount += 1;
        });

        this.counter.textContent = `Vybrané produkty: ${selectedCount} z ${this.items.length} · zobrazené: ${visibleCount}`;
        this.selectVisibleButton.disabled = visibleCount === 0;
        this.clearVisibleButton.disabled = visibleCount === 0;
    }

    setVisibleSelection(checked) {
        this.visibleItems().forEach((item) => {
            item.querySelector('input[type="checkbox"]').checked = checked;
        });
        this.update();
    }

    bindEvents() {
        this.searchInput.addEventListener('input', () => this.update());
        this.root.addEventListener('change', (event) => {
            if (event.target.matches('input[type="checkbox"]')) this.update();
        });
        this.selectVisibleButton.addEventListener('click', () => this.setVisibleSelection(true));
        this.clearVisibleButton.addEventListener('click', () => this.setVisibleSelection(false));
    }
}

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-product-catalog]').forEach((root) => {
        new ProductCatalogManager(root);
    });
    document.querySelectorAll('[data-assignment-manager]').forEach((root) => {
        new CategoryProductAssignmentManager(root);
    });
});
