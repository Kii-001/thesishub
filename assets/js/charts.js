// Chart configurations and functions
let proposalChart, skripsiChart, statusChart, progressChart;

// Load admin dashboard charts
function loadAdminDashboard(baseUrl = '') {
    const url = baseUrl ? `${baseUrl}ajax/get_charts.php` : `ajax/get_charts.php`;
    console.log('Loading Admin Dashboard from:', url);
    fetch(url)
        .then(response => {
            console.log('Response status:', response.status, 'Content-Type:', response.headers.get('content-type'));
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('Admin chart data received:', data);
            
            if (data.error) {
                console.error('API Error:', data.error);
                if (data.debug) console.error('Debug info:', data.debug);
                return;
            }
            
            // Update stats cards
            if (document.getElementById('totalProposal')) {
                document.getElementById('totalProposal').textContent = data.total_proposal || 0;
                document.getElementById('totalSkripsi').textContent = data.total_skripsi || 0;
                document.getElementById('totalAcc').textContent = data.total_acc || 0;
                document.getElementById('totalPending').textContent = data.total_pending || 0;
            }
            
            // Update proposal chart
            if (data.proposal_by_prodi && Array.isArray(data.proposal_by_prodi) && data.proposal_by_prodi.length > 0) {
                console.log('Rendering proposal chart');
                updateProposalChart(data.proposal_by_prodi);
            } else {
                console.warn('No data for proposal chart');
            }
            
            // Update skripsi chart
            if (data.skripsi_by_year && Array.isArray(data.skripsi_by_year) && data.skripsi_by_year.length > 0) {
                console.log('Rendering skripsi chart');
                updateSkripsiChart(data.skripsi_by_year);
            } else {
                console.warn('No data for skripsi chart');
            }
            
            // Update recent activity
            if (data.recent_activity) {
                updateRecentActivity(data.recent_activity);
            }
        })
        .catch(error => {
            console.error('Error loading dashboard:', error);
        });
}

function updateProposalChart(data) {
    const ctx = document.getElementById('proposalChart');
    console.log('Proposal chart canvas found:', !!ctx);
    console.log('Proposal chart data:', data);
    
    if (!ctx) {
        console.error('Canvas #proposalChart not found!');
        return;
    }
    
    if (!data || data.length === 0) {
        console.warn('No data for proposal chart');
        return;
    }
    
    try {
        const prodi = data.map(item => item.program_studi);
        const proposalCounts = data.map(item => parseInt(item.proposal) || 0);
        const skripsiCounts = data.map(item => parseInt(item.skripsi) || 0);
        
        console.log('Parsed data - prodi:', prodi, 'proposal:', proposalCounts, 'skripsi:', skripsiCounts);
        
        if (proposalChart) {
            proposalChart.destroy();
        }
        
        proposalChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: prodi,
                datasets: [
                    {
                        label: 'Proposal',
                        data: proposalCounts,
                        backgroundColor: 'rgba(178, 34, 34, 0.7)',
                        borderColor: 'rgba(178, 34, 34, 1)',
                        borderWidth: 1
                    },
                    {
                        label: 'Skripsi',
                        data: skripsiCounts,
                        backgroundColor: 'rgba(139, 0, 0, 0.7)',
                        borderColor: 'rgba(139, 0, 0, 1)',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
        console.log('Proposal chart rendered successfully');
    } catch (error) {
        console.error('Error rendering proposal chart:', error);
    }
}

function updateSkripsiChart(data) {
    const ctx = document.getElementById('skripsiChart');
    console.log('Skripsi chart canvas found:', !!ctx);
    console.log('Skripsi chart data:', data);
    
    if (!ctx) {
        console.error('Canvas #skripsiChart not found!');
        return;
    }
    
    if (!data || data.length === 0) {
        console.warn('No data for skripsi chart');
        return;
    }
    
    try {
        const years = data.map(item => item.tahun);
        const counts = data.map(item => parseInt(item.jumlah) || 0);
        
        console.log('Parsed data - years:', years, 'counts:', counts);
        
        if (skripsiChart) {
            skripsiChart.destroy();
        }
        
        skripsiChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: years,
                datasets: [{
                    label: 'Skripsi ACC',
                    data: counts,
                    backgroundColor: 'rgba(178, 34, 34, 0.1)',
                    borderColor: 'rgba(178, 34, 34, 1)',
                    borderWidth: 2,
                    tension: 0.3,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
        console.log('Skripsi chart rendered successfully');
    } catch (error) {
        console.error('Error rendering skripsi chart:', error);
    }
}

function updateRecentActivity(activities) {
    const tbody = document.getElementById('recentActivity');
    if (!tbody) return;
    
    let html = '';
    
    if (activities && activities.length > 0) {
        activities.forEach(activity => {
            html += `
                <tr>
                    <td>${activity.nama_mahasiswa}<br><small class="text-muted">${activity.nim}</small></td>
                    <td>${activity.judul.substring(0, 50)}${activity.judul.length > 50 ? '...' : ''}</td>
                    <td><span class="badge ${activity.jenis === 'proposal' ? 'bg-primary' : 'bg-success'}">${activity.jenis.toUpperCase()}</span></td>
                    <td>${getStatusBadge(activity.status)}</td>
                    <td>${formatDate(activity.tanggal_acc)}</td>
                </tr>
            `;
        });
    } else {
        html = `
            <tr>
                <td colspan="5" class="text-center text-muted">
                    Tidak ada aktivitas terbaru
                </td>
            </tr>
        `;
    }
    
    tbody.innerHTML = html;
}

// Dosen dashboard charts
function loadDosenDashboard(nidn, baseUrl = '') {
    const url = baseUrl ? `${baseUrl}ajax/get_charts.php?nidn=${nidn}` : `ajax/get_charts.php?nidn=${nidn}`;
    console.log('Loading Dosen Dashboard from:', url);
    fetch(url)
        .then(response => {
            console.log('Response status:', response.status, 'Content-Type:', response.headers.get('content-type'));
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('Chart data received:', data);
            
            if (data.error) {
                console.error('API Error:', data.error);
                if (data.debug) console.error('Debug info:', data.debug);
                return;
            }
            
            updateDosenCharts(data);
        })
        .catch(error => {
            console.error('Error loading dosen dashboard:', error);
        });
}

function updateDosenCharts(data) {
    console.log('Updating Dosen Charts with data:', data);
    
    // Status chart (doughnut)
    if (data.status_acc) {
        console.log('Rendering status chart with data:', data.status_acc);
        updateStatusChart(data.status_acc);
    } else {
        console.warn('No status_acc data found');
    }
    
    // Progress chart (line)
    if (data.progress_bimbingan && data.progress_bimbingan.length > 0) {
        console.log('Rendering progress chart with data:', data.progress_bimbingan);
        updateProgressChart(data.progress_bimbingan);
    } else {
        console.warn('No progress_bimbingan data found or empty array');
    }
}

function updateStatusChart(data) {
    const ctx = document.getElementById('statusChart');
    console.log('Status chart canvas found:', !!ctx);
    if (!ctx) {
        console.error('Canvas #statusChart not found!');
        return;
    }
    
    try {
        const chartData = {
            labels: ['ACC', 'Revisi', 'Pending'],
            datasets: [{
                data: [
                    parseInt(data.acc) || 0,
                    parseInt(data.revisi) || 0,
                    parseInt(data.pending) || 0
                ],
                backgroundColor: [
                    'rgba(40, 167, 69, 0.8)',
                    'rgba(220, 53, 69, 0.8)',
                    'rgba(255, 193, 7, 0.8)'
                ],
                borderColor: [
                    'rgb(40, 167, 69)',
                    'rgb(220, 53, 69)',
                    'rgb(255, 193, 7)'
                ],
                borderWidth: 1
            }]
        };
        
        if (statusChart) {
            statusChart.destroy();
        }
        
        statusChart = new Chart(ctx, {
            type: 'doughnut',
            data: chartData,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                    }
                }
            }
        });
        console.log('Status chart rendered successfully');
    } catch (error) {
        console.error('Error rendering status chart:', error);
    }
}

function updateProgressChart(data) {
    const ctx = document.getElementById('progressChart');
    console.log('Progress chart canvas found:', !!ctx);
    if (!ctx) {
        console.error('Canvas #progressChart not found!');
        return;
    }
    
    try {
        console.log('Progress data:', data);
        const labels = data && Array.isArray(data) && data.length > 0 ? data.map(item => item.bulan || '') : [];
        const progress = data && Array.isArray(data) && data.length > 0 ? data.map(item => parseFloat(item.rata_progress) || 0) : [];
        
        console.log('Chart labels:', labels);
        console.log('Chart progress:', progress);
        
        if (progressChart) {
            progressChart.destroy();
        }
        
        progressChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Rata-rata Progress',
                    data: progress,
                    borderColor: 'rgba(178, 34, 34, 1)',
                    backgroundColor: 'rgba(178, 34, 34, 0.1)',
                    tension: 0.3,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        min: 0,
                        max: 100,
                        ticks: {
                            callback: function(value) {
                                return value + '%';
                            }
                        }
                    }
                },
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return `Progress: ${context.parsed.y}%`;
                            }
                        }
                    }
                }
            }
        });
        console.log('Progress chart rendered successfully');
    } catch (error) {
        console.error('Error rendering progress chart:', error);
    }
}