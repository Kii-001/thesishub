<?php
require_once '../../config/config.php';
requireLogin();

if ($_SESSION['role'] != 'dosen') {
    header("Location: " . BASE_URL);
    exit();
}

require_once '../../controllers/DosenController.php';
require_once '../../controllers/ProfileController.php';
$dosenController = new DosenController();
$profileController = new ProfileController();

// Get dashboard stats
$stats = $dosenController->getDashboardStats($_SESSION['nidn']);

// Get profile for foto
$profile = $profileController->getDosenProfile($_SESSION['nidn']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Dosen - ITBI Monitoring</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/dashboard.css">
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
                <!-- Welcome Card -->
                <div class="card mb-4 border-0 shadow-lg" style="background: linear-gradient(135deg, var(--maroon) 0%, var(--firebrick) 100%); border-radius: 12px; overflow: hidden;">
                    <div class="card-body p-0">
                        <div class="row align-items-center g-0">
                            <div class="col-md-8 p-4">
                                <h2 class="mb-3 fw-bold text-white" style="font-size: 1.75rem; letter-spacing: 0.5px;">
                                    👋 Selamat datang, <br><span style="font-weight: 800;"><?php echo $_SESSION['nama']; ?></span>
                                </h2>
                                <p class="mb-2 text-white" style="font-size: 0.95rem; opacity: 0.95;">
                                    <i class="bi bi-person-badge" style="width: 20px; text-align: center;"></i> 
                                    <strong>NIDN:</strong> <?php echo $_SESSION['nidn']; ?>
                                </p>
                                <p class="mb-3 text-white" style="font-size: 0.95rem; opacity: 0.95;">
                                    <i class="bi bi-briefcase" style="width: 20px; text-align: center;"></i> 
                                    <strong>Status:</strong> Dosen Pembimbing
                                </p>
                                <p class="mb-0 text-white" style="font-size: 0.9rem; opacity: 0.85;">
                                    <i class="bi bi-graph-up"></i> 
                                    Pantau aktivitas bimbingan dan progress mahasiswa Anda secara real-time
                                </p>
                            </div>
                            <div class="col-md-4 d-flex align-items-center justify-content-center p-4" style="background: rgba(255, 255, 255, 0.08); border-left: 1px solid rgba(255, 255, 255, 0.2);">
                                <div class="text-center">
                                    <?php if ($profile && $profile['foto_profil']): ?>
                                        <img src="<?php echo BASE_URL . $profile['foto_profil']; ?>" 
                                             alt="Foto Profil" 
                                             class="rounded-circle mb-2"
                                             width="100" height="100"
                                             style="object-fit: cover; border: 3px solid rgba(255, 255, 255, 0.3);">
                                    <?php else: ?>
                                        <i class="bi bi-person-badge" style="font-size: 5rem; opacity: 0.3; color: white; display: block; margin-bottom: 10px;"></i>
                                    <?php endif; ?>
                                    <div class="text-white fw-bold" style="font-size: 0.85rem; opacity: 0.7;">
                                        <a href="profil.php" style="color: rgba(255, 255, 255, 0.9); text-decoration: none;">
                                            Profil Dosen
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Stats Cards -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="stats-card">
                            <div class="d-flex align-items-center">
                                <div class="stats-icon">
                                    <i class="bi bi-file-text"></i>
                                </div>
                                <div>
                                    <div class="stats-number" id="proposalDibimbing">0</div>
                                    <div class="stats-label">Proposal Dibimbing</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card">
                            <div class="d-flex align-items-center">
                                <div class="stats-icon">
                                    <i class="bi bi-journal-bookmark"></i>
                                </div>
                                <div>
                                    <div class="stats-number" id="skripsiDibimbing">0</div>
                                    <div class="stats-label">Skripsi Dibimbing</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card">
                            <div class="d-flex align-items-center">
                                <div class="stats-icon">
                                    <i class="bi bi-check-circle"></i>
                                </div>
                                <div>
                                    <div class="stats-number" id="totalAcc">0</div>
                                    <div class="stats-label">Sudah ACC</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card">
                            <div class="d-flex align-items-center">
                                <div class="stats-icon">
                                    <i class="bi bi-arrow-clockwise"></i>
                                </div>
                                <div>
                                    <div class="stats-number" id="totalRevisi">0</div>
                                    <div class="stats-label">Perlu Revisi</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Charts -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="chart-container">
                            <h5>Status Bimbingan</h5>
                            <div style="position: relative; height: 250px;">
                                <canvas id="statusChart"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="chart-container">
                            <h5>Progress Bimbingan (6 Bulan Terakhir)</h5>
                            <div style="position: relative; height: 250px;">
                                <canvas id="progressChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Bimbingan -->
                <div class="data-table">
                    <div class="table-header">
                        <h5 class="mb-0">Bimbingan Terbaru</h5>
                        <a href="bimbingan.php" class="btn btn-light btn-sm">Lihat Semua</a>
                    </div>
                    <div class="table-body p-3">
                        <div id="recentBimbingan">
                            <div class="text-center py-4">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                                <p class="mt-2">Memuat data...</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="<?php echo BASE_URL; ?>assets/js/charts.js"></script>
    <script>
        // Load dashboard data
        $(document).ready(function() {
            loadDosenDashboard('<?php echo $_SESSION['nidn']; ?>', '<?php echo BASE_URL; ?>');
            loadRecentBimbingan();
            setInterval(loadRecentBimbingan, 30000); // Refresh every 30 seconds
        });
        
        function loadRecentBimbingan() {
            $.ajax({
                url: '<?php echo BASE_URL; ?>ajax/get_recent_bimbingan.php',
                type: 'GET',
                data: { limit: 5 },
                success: function(response) {
                    $('#recentBimbingan').html(response);
                },
                error: function() {
                    $('#recentBimbingan').html(`
                        <div class="alert alert-danger text-center">
                            Gagal memuat data bimbingan
                        </div>
                    `);
                }
            });
        }
        
        // Update stats from PHP data
        document.getElementById('proposalDibimbing').textContent = <?php echo $stats['proposal_dibimbing'] ?? 0; ?>;
        document.getElementById('skripsiDibimbing').textContent = <?php echo $stats['skripsi_dibimbing'] ?? 0; ?>;
        document.getElementById('totalAcc').textContent = <?php echo $stats['status_acc']['acc'] ?? 0; ?>;
        document.getElementById('totalRevisi').textContent = <?php echo $stats['status_acc']['revisi'] ?? 0; ?>;
    </script>
    <!-- Responsive Sidebar Script -->
    <script src="<?php echo BASE_URL; ?>assets/js/responsive.js"></script>
</body>
</html>