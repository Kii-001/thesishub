<?php
require_once '../../config/config.php';
requireLogin();

if ($_SESSION['role'] != 'dosen') {
    header("Location: " . BASE_URL);
    exit();
}

require_once '../../controllers/DosenController.php';
$dosenController = new DosenController();

// Get dosen ID
require_once '../../models/DosenModel.php';
$dosenModel = new DosenModel();
$dosen = $dosenModel->getDosenByNIDN($_SESSION['nidn']);

// Get filters
$startDate = $_GET['start_date'] ?? date('Y-m-01');
$endDate = $_GET['end_date'] ?? date('Y-m-t');
$proposalId = $_GET['proposal_id'] ?? 0;
$mahasiswaId = $_GET['mahasiswa_id'] ?? 0;

// Get data
$mahasiswaList = $dosenController->getMahasiswaBimbingan($_SESSION['nidn']);
$bimbinganHistory = $dosenController->getBimbinganHistory($_SESSION['nidn'], 100);

// Filter data
if ($startDate || $endDate || $proposalId || $mahasiswaId) {
    $filteredHistory = [];
    foreach ($bimbinganHistory as $item) {
        $itemDate = strtotime($item['tanggal_bimbingan']);
        $start = strtotime($startDate);
        $end = strtotime($endDate . ' 23:59:59');
        
        $dateMatch = (!$startDate || $itemDate >= $start) && (!$endDate || $itemDate <= $end);
        
        if ($dateMatch) {
            $filteredHistory[] = $item;
        }
    }
    $bimbinganHistory = $filteredHistory;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Bimbingan - Dosen Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/dashboard.css">
    <style>
        .timeline-container {
            position: relative;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .timeline-item {
            position: relative;
            padding-left: 50px;
            margin-bottom: 30px;
        }
        
        .timeline-marker {
            position: absolute;
            left: 0;
            top: 0;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: white;
            border: 3px solid var(--firebrick);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--firebrick);
            font-size: 18px;
        }
        
        .timeline-content {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border-left: 4px solid var(--firebrick);
        }
        
        .timeline-date {
            font-size: 0.9rem;
            color: var(--dark-red);
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .progress-indicator {
            display: inline-block;
            width: 100px;
            height: 20px;
            background: #e9ecef;
            border-radius: 10px;
            overflow: hidden;
            position: relative;
        }
        
        .progress-fill {
            height: 100%;
            background: var(--firebrick);
            transition: width 0.3s ease;
        }
        
        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            border-top: 4px solid var(--firebrick);
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--dark-red);
            margin-bottom: 10px;
        }
        
        .stat-label {
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        .filter-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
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
                    <div>
                        <h4 class="mb-0">Riwayat Bimbingan</h4>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                                <li class="breadcrumb-item active">Riwayat Bimbingan</li>
                            </ol>
                        </nav>
                    </div>
                    <div class="btn-group">
                        <button class="btn btn-primary" onclick="printRiwayat()">
                            <i class="bi bi-printer me-1"></i>Cetak
                        </button>
                        <button class="btn btn-success" onclick="exportRiwayat()">
                            <i class="bi bi-download me-1"></i>Export
                        </button>
                    </div>
                </div>
                
                <!-- Statistics -->
                <div class="row mb-4">
                    <?php
                    // Calculate statistics
                    $totalBimbingan = count($bimbinganHistory);
                    $avgProgress = 0;
                    $mahasiswaCount = count($mahasiswaList);
                    
                    if ($totalBimbingan > 0) {
                        $sumProgress = 0;
                        foreach ($bimbinganHistory as $item) {
                            $sumProgress += $item['progress'];
                        }
                        $avgProgress = round($sumProgress / $totalBimbingan, 1);
                    }
                    
                    // Get this month's count
                    $thisMonth = date('Y-m');
                    $thisMonthCount = 0;
                    foreach ($bimbinganHistory as $item) {
                        if (date('Y-m', strtotime($item['tanggal_bimbingan'])) == $thisMonth) {
                            $thisMonthCount++;
                        }
                    }
                    ?>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-number"><?php echo $totalBimbingan; ?></div>
                            <div class="stat-label">Total Bimbingan</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-number"><?php echo $avgProgress; ?>%</div>
                            <div class="stat-label">Rata-rata Progress</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-number"><?php echo $mahasiswaCount; ?></div>
                            <div class="stat-label">Mahasiswa Bimbingan</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-number"><?php echo $thisMonthCount; ?></div>
                            <div class="stat-label">Bimbingan Bulan Ini</div>
                        </div>
                    </div>
                </div>
                
                <!-- Filter Card -->
                <div class="filter-card">
                    <h5 class="mb-3">Filter Riwayat</h5>
                    <form method="GET" class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Tanggal Mulai</label>
                            <input type="text" class="form-control datepicker" name="start_date" 
                                   value="<?php echo $startDate; ?>" placeholder="Pilih tanggal">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Tanggal Akhir</label>
                            <input type="text" class="form-control datepicker" name="end_date" 
                                   value="<?php echo $endDate; ?>" placeholder="Pilih tanggal">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Mahasiswa</label>
                            <select class="form-select" name="mahasiswa_id">
                                <option value="">Semua Mahasiswa</option>
                                <?php foreach ($mahasiswaList as $m): ?>
                                <option value="<?php echo $m['id']; ?>" <?php echo $mahasiswaId == $m['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($m['nama']); ?> (<?php echo $m['nim']; ?>)
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary me-2 w-100">
                                <i class="bi bi-filter me-1"></i>Filter
                            </button>
                            <a href="riwayat.php" class="btn btn-secondary">Reset</a>
                        </div>
                    </form>
                </div>
                
                <!-- Timeline -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Riwayat Bimbingan</h5>
                    </div>
                    <div class="card-body">
                        <?php if (count($bimbinganHistory) > 0): ?>
                        <div class="timeline-container">
                            <?php foreach ($bimbinganHistory as $item): 
                                $progressClass = $item['progress'] >= 80 ? 'success' : 
                                               ($item['progress'] >= 50 ? 'warning' : 'danger');
                                $date = date('d F Y', strtotime($item['tanggal_bimbingan']));
                                $monthNames = [
                                    'January' => 'Januari', 'February' => 'Februari', 'March' => 'Maret',
                                    'April' => 'April', 'May' => 'Mei', 'June' => 'Juni',
                                    'July' => 'Juli', 'August' => 'Agustus', 'September' => 'September',
                                    'October' => 'Oktober', 'November' => 'November', 'December' => 'Desember'
                                ];
                                $date = str_replace(array_keys($monthNames), array_values($monthNames), $date);
                            ?>
                            <div class="timeline-item">
                                <div class="timeline-marker">
                                    <i class="bi bi-chat-left-text"></i>
                                </div>
                                <div class="timeline-content">
                                    <div class="timeline-date">
                                        <?php echo $date; ?>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div>
                                            <h6 class="mb-1"><?php echo htmlspecialchars($item['judul']); ?></h6>
                                            <p class="text-muted small mb-0">
                                                Mahasiswa: <?php echo htmlspecialchars($item['nama_mahasiswa']); ?>
                                                (<?php echo $item['nim']; ?>)
                                            </p>
                                        </div>
                                        <div class="text-end">
                                            <div class="progress-indicator">
                                                <div class="progress-fill" style="width: <?php echo $item['progress']; ?>%"></div>
                                            </div>
                                            <div class="small mt-1"><?php echo $item['progress']; ?>%</div>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <strong>Materi:</strong>
                                        <p class="mb-2"><?php echo htmlspecialchars($item['materi']); ?></p>
                                        
                                        <?php if ($item['catatan']): ?>
                                        <div class="alert alert-light border">
                                            <strong>Catatan:</strong>
                                            <p class="mb-0"><?php echo nl2br(htmlspecialchars($item['catatan'])); ?></p>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="small text-muted">
                                        <i class="bi bi-clock me-1"></i>
                                        <?php echo date('H:i', strtotime($item['tanggal_bimbingan'])); ?>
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
                                        <h6>Statistik Detail</h6>
                                        <table class="table table-sm">
                                            <tr>
                                                <td>Periode:</td>
                                                <td>
                                                    <?php 
                                                    echo date('d/m/Y', strtotime($startDate)) . ' - ' . 
                                                         date('d/m/Y', strtotime($endDate));
                                                    ?>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Total Sesi:</td>
                                                <td><?php echo $totalBimbingan; ?> sesi</td>
                                            </tr>
                                            <tr>
                                                <td>Rata-rata Progress:</td>
                                                <td><?php echo $avgProgress; ?>%</td>
                                            </tr>
                                            <tr>
                                                <td>Mahasiswa:</td>
                                                <td><?php echo $mahasiswaCount; ?> orang</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <h6>Distribusi Progress</h6>
                                        <div id="progressChart"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <?php else: ?>
                        <div class="text-center py-5">
                            <i class="bi bi-calendar-x display-1 text-muted mb-3"></i>
                            <h5>Tidak Ada Data Bimbingan</h5>
                            <p class="text-muted mb-0">
                                Tidak ada riwayat bimbingan pada periode yang dipilih.
                            </p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        // Initialize datepicker
        flatpickr('.datepicker', {
            dateFormat: 'Y-m-d',
            locale: 'id'
        });
        
        // Initialize progress chart
        function initProgressChart() {
            const progressData = {
                low: 0,    // 0-30%
                medium: 0, // 31-70%
                high: 0    // 71-100%
            };
            
            // Calculate distribution
            document.querySelectorAll('.progress-fill').forEach(fill => {
                const progress = parseInt(fill.style.width);
                if (progress <= 30) {
                    progressData.low++;
                } else if (progress <= 70) {
                    progressData.medium++;
                } else {
                    progressData.high++;
                }
            });
            
            const options = {
                series: [progressData.low, progressData.medium, progressData.high],
                chart: {
                    type: 'donut',
                    height: 250
                },
                labels: ['Low (0-30%)', 'Medium (31-70%)', 'High (71-100%)'],
                colors: ['#dc3545', '#ffc107', '#28a745'],
                legend: {
                    position: 'bottom'
                },
                plotOptions: {
                    pie: {
                        donut: {
                            labels: {
                                show: true,
                                total: {
                                    show: true,
                                    label: 'Total Sesi',
                                    fontSize: '14px'
                                }
                            }
                        }
                    }
                },
                dataLabels: {
                    enabled: false
                }
            };
            
            const chart = new ApexCharts(document.querySelector("#progressChart"), options);
            chart.render();
        }
        
        // Print functionality
        function printRiwayat() {
            const printContent = `
                <html>
                <head>
                    <title>Riwayat Bimbingan - <?php echo $_SESSION['nama']; ?></title>
                    <style>
                        body { font-family: Arial, sans-serif; margin: 20px; }
                        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #000; padding-bottom: 20px; }
                        .timeline-item { margin-bottom: 20px; padding-bottom: 20px; border-bottom: 1px solid #ddd; }
                        .timeline-date { font-weight: bold; color: #B22222; }
                        .info-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
                        .info-table th, .info-table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                        .info-table th { background-color: #f2f2f2; }
                        .progress-bar { display: inline-block; width: 100px; height: 10px; background: #e9ecef; border-radius: 5px; overflow: hidden; }
                        .progress-fill { height: 100%; background: #B22222; }
                    </style>
                </head>
                <body>
                    <div class="header">
                        <h2>ITBI Monitoring System</h2>
                        <h3>Riwayat Bimbingan Dosen</h3>
                        <p>
                            <strong>Dosen:</strong> <?php echo $_SESSION['nama']; ?><br>
                            <strong>Periode:</strong> <?php echo date('d/m/Y', strtotime($startDate)); ?> - <?php echo date('d/m/Y', strtotime($endDate)); ?><br>
                            <strong>Dicetak pada:</strong> <?php echo date('d/m/Y H:i'); ?>
                        </p>
                    </div>
                    
                    <h4>Statistik</h4>
                    <table class="info-table">
                        <tr>
                            <th>Total Bimbingan</th>
                            <td><?php echo $totalBimbingan; ?> sesi</td>
                        </tr>
                        <tr>
                            <th>Rata-rata Progress</th>
                            <td><?php echo $avgProgress; ?>%</td>
                        </tr>
                        <tr>
                            <th>Jumlah Mahasiswa</th>
                            <td><?php echo $mahasiswaCount; ?> orang</td>
                        </tr>
                        <tr>
                            <th>Bimbingan Bulan Ini</th>
                            <td><?php echo $thisMonthCount; ?> sesi</td>
                        </tr>
                    </table>
                    
                    <h4>Detail Bimbingan</h4>
                    <?php if (count($bimbinganHistory) > 0): ?>
                    <?php foreach ($bimbinganHistory as $item): 
                        $date = date('d F Y', strtotime($item['tanggal_bimbingan']));
                        $monthNames = [
                            'January' => 'Januari', 'February' => 'Februari', 'March' => 'Maret',
                            'April' => 'April', 'May' => 'Mei', 'June' => 'Juni',
                            'July' => 'Juli', 'August' => 'Agustus', 'September' => 'September',
                            'October' => 'Oktober', 'November' => 'November', 'December' => 'Desember'
                        ];
                        $date = str_replace(array_keys($monthNames), array_values($monthNames), $date);
                    ?>
                    <div class="timeline-item">
                        <div class="timeline-date"><?php echo $date; ?></div>
                        <div>
                            <strong>Mahasiswa:</strong> <?php echo htmlspecialchars($item['nama_mahasiswa']); ?> (<?php echo $item['nim']; ?>)<br>
                            <strong>Judul:</strong> <?php echo htmlspecialchars($item['judul']); ?><br>
                            <strong>Materi:</strong> <?php echo htmlspecialchars($item['materi']); ?><br>
                            <strong>Progress:</strong> 
                            <span class="progress-bar">
                                <span class="progress-fill" style="width: <?php echo $item['progress']; ?>%"></span>
                            </span>
                            <?php echo $item['progress']; ?>%
                        </div>
                        <?php if ($item['catatan']): ?>
                        <div style="margin-top: 10px; padding: 10px; background: #f9f9f9; border-left: 3px solid #ccc;">
                            <strong>Catatan:</strong><br>
                            <?php echo nl2br(htmlspecialchars($item['catatan'])); ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                    <?php else: ?>
                    <p>Tidak ada data bimbingan pada periode ini.</p>
                    <?php endif; ?>
                    
                    <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #ddd; text-align: center; font-size: 0.9em; color: #666;">
                        ITBI Monitoring System - <?php echo date('Y'); ?><br>
                        Sistem Monitoring Proposal & Skripsi Mahasiswa ITBI Medan
                    </div>
                </body>
                </html>
            `;
            
            const printWindow = window.open('', '_blank');
            printWindow.document.write(printContent);
            printWindow.document.close();
            printWindow.print();
        }
        
        // Export functionality
        function exportRiwayat() {
            let csvContent = "data:text/csv;charset=utf-8,";
            
            // Add headers
            csvContent += "Tanggal,Waktu,Mahasiswa,NIM,Judul,Materi,Catatan,Progress\n";
            
            // Add data
            <?php foreach ($bimbinganHistory as $item): ?>
            csvContent += `"<?php echo date('d/m/Y', strtotime($item['tanggal_bimbingan'])); ?>",`;
            csvContent += `"<?php echo date('H:i', strtotime($item['tanggal_bimbingan'])); ?>",`;
            csvContent += `"<?php echo addslashes($item['nama_mahasiswa']); ?>",`;
            csvContent += `"<?php echo $item['nim']; ?>",`;
            csvContent += `"<?php echo addslashes($item['judul']); ?>",`;
            csvContent += `"<?php echo addslashes($item['materi']); ?>",`;
            csvContent += `"<?php echo addslashes($item['catatan']); ?>",`;
            csvContent += `"<?php echo $item['progress']; ?>"\n`;
            <?php endforeach; ?>
            
            // Create download link
            const encodedUri = encodeURI(csvContent);
            const link = document.createElement("a");
            link.setAttribute("href", encodedUri);
            link.setAttribute("download", "riwayat_bimbingan_<?php echo date('Y-m-d'); ?>.csv");
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }
        
        // Initialize chart when page loads
        document.addEventListener('DOMContentLoaded', function() {
            if (document.querySelectorAll('.progress-fill').length > 0) {
                initProgressChart();
            }
        });
    </script>
</body>
</html>