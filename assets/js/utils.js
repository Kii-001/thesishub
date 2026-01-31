// Utility functions for ITBI Monitoring System

class ITBIUtils {
    // Format date to Indonesian format
    static formatDate(dateString, includeTime = false) {
        if (!dateString) return '-';
        
        const date = new Date(dateString);
        const options = { 
            day: '2-digit', 
            month: '2-digit', 
            year: 'numeric'
        };
        
        if (includeTime) {
            options.hour = '2-digit';
            options.minute = '2-digit';
        }
        
        return date.toLocaleDateString('id-ID', options);
    }
    
    // Format file size
    static formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }
    
    // Get status badge HTML
    static getStatusBadge(status) {
        const badges = {
            'acc': '<span class="badge bg-success">ACC</span>',
            'pending': '<span class="badge bg-warning text-dark">PENDING</span>',
            'revisi': '<span class="badge bg-danger">REVISI</span>'
        };
        return badges[status] || '<span class="badge bg-secondary">UNKNOWN</span>';
    }
    
    // Get jenis badge HTML
    static getJenisBadge(jenis) {
        const badges = {
            'proposal': '<span class="badge bg-primary">PROPOSAL</span>',
            'skripsi': '<span class="badge bg-success">SKRIPSI</span>'
        };
        return badges[jenis] || '<span class="badge bg-secondary">UNKNOWN</span>';
    }
    
    // Debounce function for search
    static debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }
    
    // Validate NIM (8 digits)
    static isValidNIM(nim) {
        return /^\d{8}$/.test(nim);
    }
    
    // Validate NIDN (min 10 digits)
    static isValidNIDN(nidn) {
        return /^\d{10,}$/.test(nidn);
    }
    
    // Show notification
    static showNotification(message, type = 'info', duration = 3000) {
        // Create notification element
        const notification = document.createElement('div');
        notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        `;
        
        notification.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        // Add to document
        document.body.appendChild(notification);
        
        // Auto remove after duration
        if (duration > 0) {
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.remove();
                }
            }, duration);
        }
        
        return notification;
    }
    
    // Load data with AJAX
    static async loadData(url, options = {}) {
        try {
            const response = await fetch(url, {
                method: options.method || 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    ...options.headers
                },
                body: options.body ? JSON.stringify(options.body) : null
            });
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            return await response.json();
        } catch (error) {
            console.error('Error loading data:', error);
            throw error;
        }
    }
    
    // Create pagination
    static createPagination(currentPage, totalPages, containerId) {
        const container = document.getElementById(containerId);
        if (!container || totalPages <= 1) return;
        
        let html = '<nav><ul class="pagination justify-content-center">';
        
        // Previous button
        html += `<li class="page-item ${currentPage === 1 ? 'disabled' : ''}">`;
        html += `<a class="page-link" href="#" data-page="${currentPage - 1}">&laquo;</a>`;
        html += '</li>';
        
        // Page numbers
        const maxVisible = 5;
        let startPage = Math.max(1, currentPage - Math.floor(maxVisible / 2));
        let endPage = Math.min(totalPages, startPage + maxVisible - 1);
        
        if (endPage - startPage + 1 < maxVisible) {
            startPage = Math.max(1, endPage - maxVisible + 1);
        }
        
        for (let i = startPage; i <= endPage; i++) {
            html += `<li class="page-item ${i === currentPage ? 'active' : ''}">`;
            html += `<a class="page-link" href="#" data-page="${i}">${i}</a>`;
            html += '</li>';
        }
        
        // Next button
        html += `<li class="page-item ${currentPage === totalPages ? 'disabled' : ''}">`;
        html += `<a class="page-link" href="#" data-page="${currentPage + 1}">&raquo;</a>`;
        html += '</li>';
        
        html += '</ul></nav>';
        
        container.innerHTML = html;
        
        // Add click handlers
        container.querySelectorAll('.page-link').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const page = parseInt(this.getAttribute('data-page'));
                if (page >= 1 && page <= totalPages && page !== currentPage) {
                    // Trigger custom event
                    const event = new CustomEvent('pageChange', { detail: { page } });
                    container.dispatchEvent(event);
                }
            });
        });
    }
    
    // Export table to CSV
    static exportTableToCSV(tableId, filename = 'export.csv') {
        const table = document.getElementById(tableId);
        if (!table) return;
        
        let csv = [];
        const rows = table.querySelectorAll('tr');
        
        for (let row of rows) {
            const cols = row.querySelectorAll('td, th');
            const rowData = [];
            
            for (let col of cols) {
                // Clean up data
                let data = col.textContent.trim();
                data = data.replace(/(\r\n|\n|\r)/gm, '');
                data = data.replace(/(\s\s+)/gm, ' ');
                data = data.replace(/"/g, '""');
                rowData.push(`"${data}"`);
            }
            
            csv.push(rowData.join(','));
        }
        
        // Download CSV file
        const csvString = csv.join('\n');
        const blob = new Blob([csvString], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        
        if (navigator.msSaveBlob) { // IE 10+
            navigator.msSaveBlob(blob, filename);
        } else {
            link.href = URL.createObjectURL(blob);
            link.setAttribute('download', filename);
            link.style.visibility = 'hidden';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }
    }
    
    // Generate random password
    static generatePassword(length = 8) {
        const chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*';
        let password = '';
        
        for (let i = 0; i < length; i++) {
            password += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        
        return password;
    }
    
    // Copy to clipboard
    static copyToClipboard(text) {
        return new Promise((resolve, reject) => {
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(text)
                    .then(resolve)
                    .catch(reject);
            } else {
                // Fallback for older browsers
                const textArea = document.createElement('textarea');
                textArea.value = text;
                textArea.style.position = 'fixed';
                textArea.style.left = '-999999px';
                textArea.style.top = '-999999px';
                document.body.appendChild(textArea);
                textArea.focus();
                textArea.select();
                
                try {
                    document.execCommand('copy');
                    resolve();
                } catch (err) {
                    reject(err);
                }
                
                textArea.remove();
            }
        });
    }
    
    // Validate email
    static isValidEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }
    
    // Parse query parameters
    static getQueryParams() {
        const params = {};
        window.location.search.substring(1).split('&').forEach(param => {
            const [key, value] = param.split('=');
            if (key) {
                params[decodeURIComponent(key)] = decodeURIComponent(value || '');
            }
        });
        return params;
    }
    
    // Update query parameters without reload
    static updateQueryParams(params) {
        const currentParams = this.getQueryParams();
        const newParams = { ...currentParams, ...params };
        
        // Remove null/undefined params
        Object.keys(newParams).forEach(key => {
            if (newParams[key] === null || newParams[key] === undefined) {
                delete newParams[key];
            }
        });
        
        const queryString = Object.keys(newParams)
            .map(key => `${encodeURIComponent(key)}=${encodeURIComponent(newParams[key])}`)
            .join('&');
        
        const newUrl = window.location.pathname + (queryString ? '?' + queryString : '');
        window.history.pushState({}, '', newUrl);
    }
}

// Make available globally
window.ITBIUtils = ITBIUtils;

// Auto-initialize components
document.addEventListener('DOMContentLoaded', function() {
    // Auto-format dates
    document.querySelectorAll('[data-date]').forEach(element => {
        const dateString = element.getAttribute('data-date');
        const includeTime = element.getAttribute('data-time') === 'true';
        element.textContent = ITBIUtils.formatDate(dateString, includeTime);
    });
    
    // Auto-format file sizes
    document.querySelectorAll('[data-filesize]').forEach(element => {
        const bytes = parseInt(element.getAttribute('data-filesize'));
        element.textContent = ITBIUtils.formatFileSize(bytes);
    });
    
    // Auto-show tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});