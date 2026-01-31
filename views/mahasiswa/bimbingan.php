<?php
require_once '../../config/config.php';
requireLogin();

if ($_SESSION['role'] != 'mahasiswa') {
    header("Location: " . BASE_URL);
    exit();
}

require_once '../../controllers/MahasiswaController.php';
$mahasiswaController = new MahasiswaController();

// Get proposal ID from URL or from first proposal
$proposalId = $_GET['id'] ?? 0;

if ($proposalId == 0) {
    // Get first proposal of this student
    $proposals = $mahasiswaController->getProposalsByMahasiswa($_SESSION['nim']);
    if (count($proposals) > 0) {
        $proposalId = $proposals[0]['id'];
    }
}

// Get bimbingan data
$bimbinganData = [];
if ($proposalId > 0) {
    $stats = $mahasiswaController->getDashboardStats($_SESSION['nim']);
    $bimbinganData = $stats['riwayat_bimbingan'];
    
    // Filter by proposal if needed
    if ($proposalId) {
        $filteredBimbingan = [];
        foreach ($bimbinganData as $item) {
            // We need to get proposal info for each bimbingan
            // This would require additional database query
            // For now, show all bimbingan
            $filteredBimbingan[] = $item;
        }
        $bimbinganData = $filteredBimbingan;
    }
}

// Get all proposals for dropdown
$proposals = $mahasiswaController->getProposalsByMahasiswa($_SESSION['nim']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catatan Bimbingan - ITBI Monitoring</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/dashboard.css">
    <style>
        .bimbingan-timeline {
            position: relative;
            padding-left: 40px;
            margin: 30px 0;
        }
        
        .bimbingan-item {
            position: relative;
            margin-bottom: 30px;
            padding-bottom: 30px;
            border-left: 2px solid #e9ecef;
            padding-left: 20px;
        }
        
        .bimbingan-item:last-child {
            border-left: 2px solid transparent;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        
        .bimbingan-marker {
            position: absolute;
            left: -40px;
            top: 0;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: var(--firebrick);
            border: 3px solid white;
            box-shadow: 0 0 0 3px var(--firebrick);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 14px;
        }
        
        .bimbingan-date {
            font-size: 0.9rem;
            color: var(--dark-red);
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .bimbingan-content {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-top: 10px;
        }
        
        .progress-indicator {
            width: 100px;
            height: 100px;
            position: relative;
        }
        
        .progress-circle {
            transform: rotate(-90deg);
        }
        
        .progress-bg {
            fill: none;
            stroke: #e9ecef;
            stroke-width: 10;
        }
        
        .progress-bar {
            fill: none;
            stroke: var(--firebrick);
            stroke-width: 10;
            stroke-linecap: round;
            stroke-dasharray: 283;
            stroke-dashoffset: calc(283 - (283 * var(--progress)) / 100);
            transition: stroke-dashoffset 0.5s ease;
        }
        
        .progress-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--dark-red);
        }
        
        .filter-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: var(--shadow);
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <?php include '../../includes/sidebar.php'; ?>
        
        <!-- Main Content -->
        <div class="main-content">
            <!-- Navbar -->
            <?php include '../../includes/navbar.php'; ?>
            
            <div class="container-fluid">
                <!-- Page Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="mb-0">Catatan Bimbingan</h4>
                    <a href="dashboard.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Kembali
                    </a>
                </div>
                
                <!-- Filter Card -->
                <div class="filter-card">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h6 class="mb-2">Filter Bimbingan</h6>
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <label class="form-label">Pilih Dokumen</label>
                                    <?php if (count($proposals) > 0): ?>
                                    <select class="form-select" onchange="if(this.value) window.location.href='?id=' + this.value">
                                        <option value="">Semua Dokumen</option>
                                        <?php foreach ($proposals as $p): ?>
                                        <option value="<?php echo $p['id']; ?>" <?php echo $p['id'] == $proposalId ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($p['judul']); ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Bulan</label>
                                    <select class="form-select" id="monthFilter">
                                        <option value="">Semua Bulan</option>
                                        <?php
                                        $months = [
                                            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
                                            '04' => 'April', '05' => 'Mei', '06' => 'Juni',
                                            '07' => 'Juli', '08' => 'Agustus', '09' => 'September',
                                            '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
                                        ];
                                        foreach ($months as $num => $name):
                                        ?>
                                        <option value="<?php echo $num; ?>"><?php echo $name; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="progress-indicator mx-auto">
                                <svg class="progress-circle" width="100" height="100" viewBox="0 0 100 100">
                                    <circle class="progress-bg" cx="50" cy="50" r="45"></circle>
                                    <circle class="progress-bar" cx="50" cy="50" r="45"></circle>
                                </svg>
                                <div class="progress-text" id="averageProgress">0%</div>
                            </div>
                            <div class="small text-muted mt-2">Rata-rata Progress</div>
                        </div>
                    </div>
                </div>
                
                <!-- Bimbingan Timeline -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Riwayat Bimbingan</h5>
                    </div>
                    <div class="card-body">
                        <?php if (count($bimbinganData) > 0): ?>
                        <div class="bimbingan-timeline" id="bimbinganList">
                            <?php 
                            $totalProgress = 0;
                            $count = 0;
                            
                            foreach ($bimbinganData as $item): 
                                $totalProgress += $item['progress'];
                                $count++;
                                
                                $progressClass = '';
                                if ($item['progress'] >= 80) {
                                    $progressClass = 'success';
                                } elseif ($item['progress'] >= 50) {
                                    $progressClass = 'warning';
                                } else {
                                    $progressClass = 'danger';
                                }
                                
                                $date = date('d F Y', strtotime($item['tanggal_bimbingan']));
                                $month = date('m', strtotime($item['tanggal_bimbingan']));
                            ?>
                            <div class="bimbingan-item" data-month="<?php echo $month; ?>">
                                <div class="bimbingan-marker">
                                    <i class="bi bi-chat-left-text"></i>
                                </div>
                                <div class="bimbingan-date">
                                    <?php 
                                    $monthNames = [
                                        'January' => 'Januari', 'February' => 'Februari', 'March' => 'Maret',
                                        'April' => 'April', 'May' => 'Mei', 'June' => 'Juni',
                                        'July' => 'Juli', 'August' => 'Agustus', 'September' => 'September',
                                        'October' => 'Oktober', 'November' => 'November', 'December' => 'Desember'
                                    ];
                                    echo str_replace(array_keys($monthNames), array_values($monthNames), $date);
                                    ?>
                                </div>
                                <h6><?php echo htmlspecialchars($item['materi']); ?></h6>
                                <div class="bimbingan-content">
                                    <?php if ($item['catatan']): ?>
                                    <div class="mb-3">
                                        <strong>Catatan Dosen:</strong>
                                        <p class="mb-0"><?php echo nl2br(htmlspecialchars($item['catatan'])); ?></p>
                                    </div>
                                    <?php endif; ?>
                                    
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <small class="text-muted">
                                                <i class="bi bi-person me-1"></i>
                                                <?php echo htmlspecialchars($item['nama_dosen']); ?>
                                            </small>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <div class="progress me-2" style="width: 100px; height: 8px;">
                                                <div class="progress-bar bg-<?php echo $progressClass; ?>" 
                                                     role="progressbar" 
                                                     style="width: <?php echo $item['progress']; ?>%">
                                                </div>
                                            </div>
                                            <span class="badge bg-<?php echo $progressClass; ?>">
                                                <?php echo $item['progress']; ?>%
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <!-- Summary -->
                        <div class="row mt-4">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <h6>Statistik Bimbingan</h6>
                                        <table class="table table-sm">
                                            <tr>
                                                <td>Total Sesi Bimbingan:</td>
                                                <td><strong><?php echo count($bimbinganData); ?></strong></td>
                                            </tr>
                                            <tr>
                                                <td>Rata-rata Progress:</td>
                                                <td>
                                                    <strong>
                                                        <?php echo $count > 0 ? round($totalProgress / $count, 1) : 0; ?>%
                                                    </strong>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Bimbingan Terakhir:</td>
                                                <td>
                                                    <?php if (count($bimbinganData) > 0): 
                                                        $last = $bimbinganData[0];
                                                        echo date('d/m/Y', strtotime($last['tanggal_bimbingan']));
                                                    else:
                                                        echo '-';
                                                    endif; ?>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <h6>Tips Bimbingan Efektif</h6>
                                        <ul class="mb-0">
                                            <li>Siapkan materi sebelum bimbingan</li>
                                            <li>Catat semua saran dosen</li>
                                            <li>Follow up revisi segera</li>
                                            <li>Komunikasi yang jelas dan terbuka</li>
                                            <li>Jadwalkan bimbingan rutin</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <?php else: ?>
                        <div class="text-center py-5">
                            <i class="bi bi-chat-left-text display-1 text-muted mb-3"></i>
                            <h5>Belum Ada Catatan Bimbingan</h5>
                            <p class="text-muted">
                                Catatan bimbingan akan muncul setelah Anda melakukan bimbingan dengan dosen.
                            </p>
                            <?php if (count($proposals) == 0): ?>
                            <a href="upload.php" class="btn btn-primary">
                                <i class="bi bi-upload me-1"></i>Upload Dokumen Pertama
                            </a>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Calculate and display average progress
        function updateAverageProgress() {
            const progressBars = document.querySelectorAll('.progress-bar');
            let totalProgress = 0;
            let count = 0;
            
            progressBars.forEach(bar => {
                const progress = parseInt(bar.style.width);
                if (!isNaN(progress)) {
                    totalProgress += progress;
                    count++;
                }
            });
            
            const average = count > 0 ? Math.round(totalProgress / count) : 0;
            
            // Update progress circle
            const progressBar = document.querySelector('.progress-bar');
            if (progressBar) {
                progressBar.style.setProperty('--progress', average);
            }
            
            // Update text
            const progressText = document.getElementById('averageProgress');
            if (progressText) {
                progressText.textContent = average + '%';
            }
        }
        
        // Filter by month
        document.getElementById('monthFilter').addEventListener('change', function() {
            const selectedMonth = this.value;
            const bimbinganItems = document.querySelectorAll('.bimbingan-item');
            
            bimbinganItems.forEach(item => {
                const itemMonth = item.getAttribute('data-month');
                
                if (!selectedMonth || itemMonth === selectedMonth) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
            
            updateAverageProgress();
        });
        
        // Export functionality
        function exportBimbingan() {
            const bimbinganItems = document.querySelectorAll('.bimbingan-item');
            let exportText = 'RIWAYAT BIMBINGAN - ITBI Monitoring System\n';
            exportText += 'Tanggal Export: ' + new Date().toLocaleDateString('id-ID') + '\n\n';
            
            bimbinganItems.forEach((item, index) => {
                if (item.style.display !== 'none') {
                    const date = item.querySelector('.bimbingan-date').textContent;
                    const title = item.querySelector('h6').textContent;
                    const content = item.querySelector('.bimbingan-content').textContent.trim();
                    const progress = item.querySelector('.badge').textContent;
                    
                    exportText += `Sesi ${index + 1}:\n`;
                    exportText += `Tanggal: ${date}\n`;
                    exportText += `Materi: ${title}\n`;
                    exportText += `Progress: ${progress}\n`;
                    exportText += `Detail:\n${content}\n\n`;
                }
            });
            
            // Create download link
            const blob = new Blob([exportText], { type: 'text/plain' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'riwayat-bimbingan-' + new Date().toISOString().split('T')[0] + '.txt';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(url);
        }
        
        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            updateAverageProgress();
            
            // Add export button
            const cardHeader = document.querySelector('.card-header');
            if (cardHeader && document.querySelectorAll('.bimbingan-item').length > 0) {
                const exportBtn = document.createElement('button');
                exportBtn.className = 'btn btn-sm btn-outline-primary';
                exportBtn.innerHTML = '<i class="bi bi-download me-1"></i>Export';
                exportBtn.onclick = exportBimbingan;
                cardHeader.appendChild(exportBtn);
            }
        });
    </script>
</body>
</html>