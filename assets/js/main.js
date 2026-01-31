// Public Search Functionality
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const searchButton = document.getElementById('searchButton');
    const searchResults = document.getElementById('searchResults');
    
    function performSearch() {
        const keyword = searchInput.value.trim();
        
        if (keyword.length < 2) {
            searchResults.innerHTML = `
                <div class="alert alert-warning text-center">
                    Masukkan minimal 2 karakter untuk pencarian
                </div>
            `;
            return;
        }
        
        // Show loading
        searchResults.innerHTML = `
            <div class="text-center">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2">Mencari data...</p>
            </div>
        `;
        
        // AJAX request
        fetch(`ajax/search_proposal.php?keyword=${encodeURIComponent(keyword)}`)
            .then(response => response.text())
            .then(data => {
                searchResults.innerHTML = data;
            })
            .catch(error => {
                searchResults.innerHTML = `
                    <div class="alert alert-danger text-center">
                        Terjadi kesalahan saat mencari: ${error}
                    </div>
                `;
            });
    }
    
    // Search button click
    if (searchButton) {
        searchButton.addEventListener('click', performSearch);
    }
    
    // Search on Enter key
    if (searchInput) {
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                performSearch();
            }
        });
    }
    
    // Auto-search with debounce
    let searchTimeout;
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(performSearch, 500);
        });
    }
    
    // Login form validation
    const loginForm = document.querySelector('form[method="POST"]');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            const username = document.getElementById('username');
            const password = document.getElementById('password');
            
            if (!username.value.trim() || !password.value.trim()) {
                e.preventDefault();
                alert('Username dan password harus diisi');
                return false;
            }
            
            // Validate NIM format if 8 digits
            if (/^\d{8}$/.test(username.value)) {
                // Valid NIM format
                return true;
            }
            
            return true;
        });
    }
});

// Format date function
function formatDate(dateString) {
    if (!dateString) return '-';
    const date = new Date(dateString);
    return date.toLocaleDateString('id-ID', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric'
    });
}

// Status badge generator
function getStatusBadge(status) {
    const badges = {
        'acc': '<span class="badge bg-success">ACC</span>',
        'pending': '<span class="badge bg-warning text-dark">PENDING</span>',
        'revisi': '<span class="badge bg-danger">REVISI</span>'
    };
    return badges[status] || '<span class="badge bg-secondary">UNKNOWN</span>';
}

// File upload preview
function previewFile(input) {
    if (input.files && input.files[0]) {
        const file = input.files[0];
        const fileSize = (file.size / 1024 / 1024).toFixed(2); // MB
        const fileName = file.name;
        
        // Update file info
        document.getElementById('fileName').textContent = fileName;
        document.getElementById('fileSize').textContent = `${fileSize} MB`;
        
        // Validate file type
        const allowedTypes = ['application/pdf', 'application/msword', 
                             'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
        if (!allowedTypes.includes(file.type)) {
            alert('Hanya file PDF dan DOC/DOCX yang diperbolehkan');
            input.value = '';
            return;
        }
        
        // Validate file size (max 10MB)
        if (file.size > 10 * 1024 * 1024) {
            alert('Ukuran file maksimal 10MB');
            input.value = '';
            return;
        }
    }
}