let deleteTargetId = null;

document.addEventListener('DOMContentLoaded', function() {
    // ========== RENDER ADMIN NAVBAR ==========
    if (typeof renderAdminNavbar === 'function') {
        renderAdminNavbar();
    }
    
    // ========== Search Filter ==========
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            filterTable();
        });
    }
    
    // ========== Subject Filter ==========
    const subjectFilter = document.getElementById('subjectFilter');
    if (subjectFilter) {
        subjectFilter.addEventListener('change', function() {
            filterTable();
        });
    }
    
    // ========== Reset Filters ==========
    const resetBtn = document.getElementById('resetFilters');
    if (resetBtn) {
        resetBtn.addEventListener('click', function() {
            if (searchInput) searchInput.value = '';
            if (subjectFilter) subjectFilter.value = 'all';
            filterTable();
        });
    }
    
    // ========== Filter Function ==========
    function filterTable() {
        const searchTerm = searchInput ? searchInput.value.toLowerCase() : '';
        const subjectValue = subjectFilter ? subjectFilter.value : 'all';
        const rows = document.querySelectorAll('.contact-row');
        let visibleCount = 0;
        
        rows.forEach(row => {
            const name = row.querySelector('.fw-semibold').textContent.toLowerCase();
            const email = row.querySelector('.text-secondary').textContent.toLowerCase();
            const subject = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
            
            const matchesSearch = name.includes(searchTerm) || email.includes(searchTerm) || subject.includes(searchTerm);
            const matchesSubject = subjectValue === 'all' || subject.includes(subjectValue.replace('-', ' '));
            
            if (matchesSearch && matchesSubject) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });
        
        // Update showing count
        const countBadge = document.getElementById('showingCount');
        if (countBadge) {
            countBadge.textContent = visibleCount + ' entries';
        }
    }
    
    // ========== Export Button ==========
    const exportBtn = document.getElementById('exportBtn');
    if (exportBtn) {
        exportBtn.addEventListener('click', function() {
            alert('Exporting contacts to CSV...');
        });
    }
    
    // ========== Confirm Delete Button ==========
    const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
    if (confirmDeleteBtn) {
        confirmDeleteBtn.addEventListener('click', function() {
            if (deleteTargetId) {
                performDelete(deleteTargetId);
            }
            closeDeleteModal();
        });
    }
    
    // Close delete modal on overlay click
    const deleteOverlay = document.getElementById('deleteOverlay');
    if (deleteOverlay) {
        deleteOverlay.addEventListener('click', function(e) {
            if (e.target === this) {
                closeDeleteModal();
            }
        });
    }
    
    // Close delete modal on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeDeleteModal();
        }
    });
});

// ========== View Message Modal - Opens dynamic modal for each row ==========
function viewMessage(id) {
    const modal = new bootstrap.Modal(document.getElementById('viewModal' + id));
    modal.show();
}

// ========== Delete Confirmation ==========
function confirmDelete(id) {
    deleteTargetId = id;
    const overlay = document.getElementById('deleteOverlay');
    if (overlay) {
        overlay.classList.add('active');
    }
}

function closeDeleteModal() {
    const overlay = document.getElementById('deleteOverlay');
    if (overlay) {
        overlay.classList.remove('active');
    }
    deleteTargetId = null;
}

// ========== Perform Delete ==========
function performDelete(id) {
    const row = document.querySelector(`tr[data-id="${id}"]`);
    if (!row) return;
    
    // Animate row removal
    row.style.transition = 'all 0.4s ease';
    row.style.opacity = '0';
    row.style.transform = 'translateX(-30px)';
    
    setTimeout(() => {
        row.remove();
        // Add AJAX call here to delete from database
    }, 400);
}