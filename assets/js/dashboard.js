/**
 * Dashboard Real-Time Updates
 * Handles automatic data fetching and UI updates
 */

// Configuration
const DASHBOARD_CONFIG = {
    statsEndpoint: '/ajax/get_dashboard_stats.php',
    chartsEndpoint: '/ajax/get_dashboard_charts.php',
    pollInterval: 10000, // 10 seconds
    timeout: 5000 // 5 seconds
};

// Global chart instances
let proposalChart = null;
let statusChart = null;

// Initialize dashboard on page load
document.addEventListener('DOMContentLoaded', function() {
    console.log('Dashboard initializing...');
    
    // Update datetime
    updateDateTime();
    setInterval(updateDateTime, 1000);
    
    // Initialize charts with default data
    initializeCharts();
    
    // Load initial data
    loadDashboardStats();
    loadChartData();
    
    // Setup polling for real-time updates
    setupPolling();
    
    // Listen for storage changes (from other tabs/windows)
    window.addEventListener('storage', function(e) {
        if (e.key === 'dashboardRefresh') {
            console.log('Dashboard refresh triggered from another window');
            loadDashboardStats();
            loadChartData();
        }
    });
});

/**
 * Update current date and time display
 */
function updateDateTime() {
    const now = new Date();
    const options = {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    };
    
    const dateStr = now.toLocaleDateString('id-ID', options);
    const timeStr = now.toLocaleTimeString('id-ID');
    
    const dateElement = document.getElementById('currentDate');
    const timeElement = document.getElementById('currentTime');
    
    if (dateElement) dateElement.textContent = dateStr;
    if (timeElement) timeElement.textContent = timeStr;
}

/**
 * Initialize Chart.js instances
 */
function initializeCharts() {
    const proposalCtx = document.getElementById('proposalChart');
    const statusCtx = document.getElementById('statusChart');
    
    if (proposalCtx) {
        proposalChart = new Chart(proposalCtx, {
            type: 'line',
            data: {
                labels: [],
                datasets: [
                    {
                        label: 'Proposal',
                        data: [],
                        borderColor: '#3498db',
                        backgroundColor: 'rgba(52, 152, 219, 0.1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4
                    },
                    {
                        label: 'Skripsi',
                        data: [],
                        borderColor: '#e74c3c',
                        backgroundColor: 'rgba(231, 76, 60, 0.1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            font: { size: 12 },
                            padding: 15
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 }
                    }
                }
            }
        });
    }
    
    if (statusCtx) {
        statusChart = new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Pending', 'Revisi', 'Accepted'],
                datasets: [{
                    data: [],
                    backgroundColor: [
                        '#f39c12',  // Pending - Yellow
                        '#e74c3c',  // Revisi - Red
                        '#27ae60'   // Accepted - Green
                    ],
                    borderColor: '#fff',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            font: { size: 12 },
                            padding: 15
                        }
                    }
                }
            }
        });
    }
}

/**
 * Load dashboard statistics via AJAX
 */
function loadDashboardStats() {
    const controller = new AbortController();
    const timeoutId = setTimeout(() => controller.abort(), DASHBOARD_CONFIG.timeout);
    
    fetch(DASHBOARD_CONFIG.statsEndpoint, {
        method: 'GET',
        headers: {
            'Accept': 'application/json'
        },
        signal: controller.signal
    })
    .then(response => {
        clearTimeout(timeoutId);
        if (!response.ok) throw new Error(`HTTP ${response.status}`);
        return response.json();
    })
    .then(data => {
        if (data.success && data.data) {
            updateStatCards(data.data);
            console.log('Dashboard stats updated:', data.timestamp);
        } else {
            console.warn('Invalid stats response:', data.message);
        }
    })
    .catch(error => {
        console.error('Error loading dashboard stats:', error);
        // Don't show error to user, just log it
    });
}

/**
 * Load chart data via AJAX
 */
function loadChartData() {
    const controller = new AbortController();
    const timeoutId = setTimeout(() => controller.abort(), DASHBOARD_CONFIG.timeout);
    
    fetch(DASHBOARD_CONFIG.chartsEndpoint, {
        method: 'GET',
        headers: {
            'Accept': 'application/json'
        },
        signal: controller.signal
    })
    .then(response => {
        clearTimeout(timeoutId);
        if (!response.ok) throw new Error(`HTTP ${response.status}`);
        return response.json();
    })
    .then(data => {
        if (data.success && data.data) {
            updateCharts(data.data);
            console.log('Dashboard charts updated');
        } else {
            console.warn('Invalid charts response:', data.message);
        }
    })
    .catch(error => {
        console.error('Error loading chart data:', error);
        // Don't show error to user, just log it
    });
}

/**
 * Update stat card values in the DOM
 */
function updateStatCards(stats) {
    const cards = {
        'mahasiswa': stats.total_mahasiswa || 0,
        'dosen': stats.total_dosen || 0,
        'proposal': stats.total_proposal || 0,
        'pending': stats.pending_count || 0,
        'unassigned': stats.unassigned_count || 0,
        'revisi': stats.revision_count || 0
    };
    
    // Select all stat-value elements and update them
    const statValues = document.querySelectorAll('.stat-value');
    let index = 0;
    
    for (let card in cards) {
        if (index < statValues.length) {
            const newValue = cards[card];
            const element = statValues[index];
            const oldValue = parseInt(element.textContent) || 0;
            
            // Animate if value changed
            if (newValue !== oldValue) {
                animateValue(element, oldValue, newValue, 300);
            }
            index++;
        }
    }
}

/**
 * Animate number change in stat cards
 */
function animateValue(element, start, end, duration) {
    const range = end - start;
    const increment = end > start ? 1 : -1;
    const stepTime = Math.abs(Math.floor(duration / range));
    let current = start;
    
    const timer = setInterval(() => {
        current += increment;
        element.textContent = current;
        
        if (current === end) {
            clearInterval(timer);
        }
    }, stepTime);
}

/**
 * Update Chart.js instances with new data
 */
function updateCharts(data) {
    if (data.lineChart && proposalChart) {
        proposalChart.data.labels = data.lineChart.labels || [];
        proposalChart.data.datasets[0].data = data.lineChart.proposal || [];
        proposalChart.data.datasets[1].data = data.lineChart.skripsi || [];
        proposalChart.update();
    }
    
    if (data.doughnutChart && statusChart) {
        statusChart.data.datasets[0].data = data.doughnutChart.data || [];
        statusChart.update();
    }
}

/**
 * Setup polling for real-time updates
 */
function setupPolling() {
    setInterval(() => {
        console.log('Polling dashboard data...');
        loadDashboardStats();
        loadChartData();
    }, DASHBOARD_CONFIG.pollInterval);
}

/**
 * Trigger dashboard refresh from add/update/delete operations
 * Call this function after successful CRUD operations
 */
function triggerDashboardRefresh() {
    console.log('Triggering dashboard refresh...');
    localStorage.setItem('dashboardRefresh', Date.now());
    
    // Also immediately load new data
    loadDashboardStats();
    loadChartData();
}

/**
 * Show success notification
 */
function showNotification(message, type = 'success') {
    const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
    const alertHTML = `
        <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i> ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    
    // Insert at top of main-content-inner
    const mainContent = document.querySelector('.main-content-inner');
    if (mainContent) {
        mainContent.insertAdjacentHTML('afterbegin', alertHTML);
        
        // Auto-dismiss after 5 seconds
        setTimeout(() => {
            const alert = mainContent.querySelector('.alert');
            if (alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }
        }, 5000);
    }
}

// Export functions for use in other scripts
window.dashboardUtils = {
    triggerDashboardRefresh,
    showNotification,
    loadDashboardStats,
    loadChartData
};
