// search.js
class ClientSearch {
    constructor() {
        this.searchInput = document.getElementById('searchInput');
        this.filterButtons = document.querySelectorAll('.filter-btn');
        this.clientsGrid = document.getElementById('clientsGrid');
        this.noResults = document.getElementById('noResults');
        this.clientsCount = document.getElementById('clientsCount');
        
        this.currentSearch = '';
        this.currentFilter = 'all';
        
        this.init();
    }
    
    init() {
        // Событие поиска
        if (this.searchInput) {
            this.searchInput.addEventListener('input', (e) => {
                this.currentSearch = e.target.value.toLowerCase();
                this.filterClients();
            });
        }
        
        // События фильтрации
        this.filterButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                this.setActiveFilter(btn);
                this.currentFilter = btn.dataset.status;
                this.filterClients();
            });
        });
    }
    
    filterClients() {
        const clientCards = document.querySelectorAll('.client-card');
        let visibleCount = 0;
        
        clientCards.forEach(card => {
            const name = card.dataset.name || '';
            const email = card.dataset.email || '';
            const phone = card.dataset.phone || '';
            const status = card.dataset.status || '';
            
            // ПРОСТОЙ поиск как в тестовом файле
            const matchesSearch = !this.currentSearch || 
                                name.toLowerCase().includes(this.currentSearch) ||
                                email.toLowerCase().includes(this.currentSearch) ||
                                phone.includes(this.currentSearch);
            
            const matchesFilter = this.currentFilter === 'all' || status === this.currentFilter;
            
            if (matchesSearch && matchesFilter) {
                card.style.display = 'block';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });
        
        this.updateResultsVisibility(visibleCount);
        this.updateClientsCount(visibleCount);
    }
    
    setActiveFilter(activeBtn) {
        this.filterButtons.forEach(btn => {
            btn.classList.remove('active');
        });
        activeBtn.classList.add('active');
    }
    
    updateResultsVisibility(visibleCount) {
        if (visibleCount === 0) {
            this.clientsGrid.style.display = 'none';
            this.noResults.style.display = 'block';
        } else {
            this.clientsGrid.style.display = 'grid';
            this.noResults.style.display = 'none';
        }
    }
    
    updateClientsCount(count) {
        if (this.clientsCount) {
            this.clientsCount.textContent = count;
        }
    }
    
    clearSearch() {
        if (this.searchInput) {
            this.searchInput.value = '';
            this.currentSearch = '';
            this.filterClients();
        }
    }
    
    clearSearchAndFilters() {
        this.clearSearch();
        const allFilter = document.querySelector('[data-status="all"]');
        if (allFilter) {
            this.setActiveFilter(allFilter);
            this.currentFilter = 'all';
            this.filterClients();
        }
    }
}

// Глобальные функции
function clearSearch() {
    if (window.clientSearch) {
        window.clientSearch.clearSearch();
    }
}

function clearSearchAndFilters() {
    if (window.clientSearch) {
        window.clientSearch.clearSearchAndFilters();
    }
}

// Инициализация
document.addEventListener('DOMContentLoaded', () => {
    window.clientSearch = new ClientSearch();
});