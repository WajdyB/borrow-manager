// Digital Borrowing Manager - JavaScript functionality

document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Initialize date picker with minimum date as today
    const dateInputs = document.querySelectorAll('input[type="date"]');
    dateInputs.forEach(input => {
        const today = new Date().toISOString().split('T')[0];
        input.setAttribute('min', today);
    });

    // Form validation
    const forms = document.querySelectorAll('.needs-validation');
    forms.forEach(form => {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });

    // Filter functionality
    const filterButtons = document.querySelectorAll('.filter-btn');
    const itemCards = document.querySelectorAll('.item-card');

    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Remove active class from all buttons
            filterButtons.forEach(btn => btn.classList.remove('active'));
            // Add active class to clicked button
            this.classList.add('active');

            const filter = this.getAttribute('data-filter');
            
            itemCards.forEach(card => {
                if (filter === 'all' || card.getAttribute('data-status') === filter) {
                    card.style.display = 'block';
                    card.classList.add('fade-in');
                } else {
                    card.style.display = 'none';
                }
            });

            updateItemCount();
        });
    });

    // Search functionality
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            
            itemCards.forEach(card => {
                const itemName = card.querySelector('.item-name').textContent.toLowerCase();
                const borrowerName = card.querySelector('.borrower-name').textContent.toLowerCase();
                
                if (itemName.includes(searchTerm) || borrowerName.includes(searchTerm)) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });

            updateItemCount();
        });
    }

    // Sort functionality
    const sortSelect = document.getElementById('sortSelect');
    if (sortSelect) {
        sortSelect.addEventListener('change', function() {
            const sortBy = this.value;
            const container = document.getElementById('itemsContainer');
            const cards = Array.from(container.children);

            cards.sort((a, b) => {
                switch(sortBy) {
                    case 'newest':
                        return new Date(b.getAttribute('data-created')) - new Date(a.getAttribute('data-created'));
                    case 'oldest':
                        return new Date(a.getAttribute('data-created')) - new Date(b.getAttribute('data-created'));
                    case 'due-soon':
                        return new Date(a.getAttribute('data-due')) - new Date(b.getAttribute('data-due'));
                    case 'alphabetical':
                        return a.querySelector('.item-name').textContent.localeCompare(b.querySelector('.item-name').textContent);
                    default:
                        return 0;
                }
            });

            // Re-append sorted cards
            cards.forEach(card => container.appendChild(card));
        });
    }

    // Confirm delete functionality
    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const itemName = this.getAttribute('data-item-name');
            const itemId = this.getAttribute('data-item-id');
            
            if (confirm(`Are you sure you want to delete "${itemName}"? This action cannot be undone.`)) {
                // Show loading spinner
                showLoadingSpinner();
                
                // Redirect to delete script
                window.location.href = `delete_item.php?id=${itemId}`;
            }
        });
    });

    // Return item functionality
    const returnButtons = document.querySelectorAll('.btn-return');
    returnButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const itemName = this.getAttribute('data-item-name');
            const itemId = this.getAttribute('data-item-id');
            
            if (confirm(`Mark "${itemName}" as returned?`)) {
                showLoadingSpinner();
                window.location.href = `return_item.php?id=${itemId}`;
            }
        });
    });

    // Update overdue status
    updateOverdueStatus();
    
    // Update item count
    updateItemCount();

    // Auto-hide alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.classList.add('fade');
            setTimeout(() => alert.remove(), 150);
        }, 5000);
    });
});

// Function to update overdue status
function updateOverdueStatus() {
    const today = new Date();
    today.setHours(0, 0, 0, 0);

    document.querySelectorAll('.item-card[data-status="borrowed"]').forEach(card => {
        const dueDate = new Date(card.getAttribute('data-due'));
        dueDate.setHours(0, 0, 0, 0);
        
        const daysDiff = Math.ceil((dueDate - today) / (1000 * 60 * 60 * 24));
        const statusBadge = card.querySelector('.status-badge');
        const dueDateElement = card.querySelector('.due-date');
        
        if (daysDiff < 0) {
            // Overdue
            statusBadge.className = 'badge status-overdue';
            statusBadge.textContent = `Overdue (${Math.abs(daysDiff)} days)`;
            card.setAttribute('data-status', 'overdue');
            dueDateElement.classList.add('due-today');
        } else if (daysDiff === 0) {
            // Due today
            dueDateElement.classList.add('due-today');
            dueDateElement.innerHTML = '<i class="bi bi-exclamation-triangle"></i> Due Today';
        } else if (daysDiff <= 3) {
            // Due soon
            dueDateElement.classList.add('due-soon');
            dueDateElement.innerHTML = `<i class="bi bi-clock"></i> Due in ${daysDiff} day${daysDiff > 1 ? 's' : ''}`;
        }
    });
}

// Function to update item count
function updateItemCount() {
    const visibleCards = document.querySelectorAll('.item-card[style*="block"], .item-card:not([style*="none"])').length;
    const totalCards = document.querySelectorAll('.item-card').length;
    
    const countElement = document.getElementById('itemCount');
    if (countElement) {
        countElement.textContent = `Showing ${visibleCards} of ${totalCards} items`;
    }
}

// Function to show loading spinner
function showLoadingSpinner() {
    const spinner = document.createElement('div');
    spinner.className = 'spinner-overlay';
    spinner.innerHTML = `
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    `;
    document.body.appendChild(spinner);
}

// Function to show toast notification
function showToast(message, type = 'success') {
    const toastContainer = document.querySelector('.toast-container') || createToastContainer();
    
    const toast = document.createElement('div');
    toast.className = `toast align-items-center text-white bg-${type} border-0`;
    toast.setAttribute('role', 'alert');
    toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">${message}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    `;
    
    toastContainer.appendChild(toast);
    
    const bsToast = new bootstrap.Toast(toast);
    bsToast.show();
    
    // Remove toast element after it's hidden
    toast.addEventListener('hidden.bs.toast', () => {
        toast.remove();
    });
}

// Function to create toast container if it doesn't exist
function createToastContainer() {
    const container = document.createElement('div');
    container.className = 'toast-container';
    document.body.appendChild(container);
    return container;
}

// Export functions for use in other scripts
window.BorrowManager = {
    showToast,
    showLoadingSpinner,
    updateOverdueStatus,
    updateItemCount
};
