<?php
require_once '../../config/config.php';
requireLogin();

if ($_SESSION['role'] != 'mahasiswa') {
    header("Location: " . BASE_URL);
    exit();
}

require_once '../../controllers/MahasiswaController.php';
require_once '../../controllers/ProfileController.php';
$mahasiswaController = new MahasiswaController();
$profileController = new ProfileController();

// Get dashboard stats
$stats = $mahasiswaController->getDashboardStats($_SESSION['nim']);
$proposals = $mahasiswaController->getProposalsByMahasiswa($_SESSION['nim']);

// Get profile for foto
$profile = $profileController->getMahasiswaProfile($_SESSION['nim']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mahasiswa - ITBI Monitoring</title>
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
                                    <strong>NIM:</strong> <?php echo $_SESSION['nim']; ?>
                                </p>
                                <p class="mb-3 text-white" style="font-size: 0.95rem; opacity: 0.95;">
                                    <i class="bi bi-book" style="width: 20px; text-align: center;"></i> 
                                    <strong>Program Studi:</strong> <?php echo $_SESSION['prodi']; ?>
                                </p>
                                <p class="mb-0 text-white" style="font-size: 0.9rem; opacity: 0.85;">
                                    <i class="bi bi-graph-up"></i> 
                                    Pantau progress proposal dan skripsi Anda secara real-time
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
                                        <i class="bi bi-person-circle" style="font-size: 5rem; opacity: 0.3; color: white; display: block; margin-bottom: 10px;"></i>
                                    <?php endif; ?>
                                    <div class="text-white fw-bold" style="font-size: 0.85rem; opacity: 0.7;">
                                        <a href="profil.php" style="color: rgba(255, 255, 255, 0.9); text-decoration: none;">
                                            Profil Anda
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Quick Stats -->
                <div class="row mb-4">
                    <div class="col-12 mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">📊 Dashboard Ringkas</h5>
                            <span class="badge bg-success"><i class="bi bi-arrow-repeat"></i> Sinkron dengan Admin</span>
                        </div>
                    </div>
                    <?php
                    $totalProposal = 0;
                    $totalSkripsi = 0;
                    $totalACC = 0;
                    
                    foreach ($stats['status_proposal'] as $status) {
                        if ($status['jenis'] == 'proposal') {
                            $totalProposal += $status['jumlah'];
                        } else {
                            $totalSkripsi += $status['jumlah'];
                        }
                        if ($status['status'] == 'acc') {
                            $totalACC += $status['jumlah'];
                        }
                    }
                    ?>
                    <div class="col-md-3">
                        <div class="stats-card" style="border-left: 4px solid #3498db;">
                            <div class="d-flex align-items-center">
                                <div class="stats-icon" style="background: rgba(52, 152, 219, 0.15); color: #3498db;">
                                    <i class="bi bi-file-text"></i>
                                </div>
                                <div>
                                    <div class="stats-number"><?php echo $totalProposal; ?></div>
                                    <div class="stats-label">Total Proposal</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card" style="border-left: 4px solid #27ae60;">
                            <div class="d-flex align-items-center">
                                <div class="stats-icon" style="background: rgba(39, 174, 96, 0.15); color: #27ae60;">
                                    <i class="bi bi-journal-bookmark"></i>
                                </div>
                                <div>
                                    <div class="stats-number"><?php echo $totalSkripsi; ?></div>
                                    <div class="stats-label">Total Skripsi</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card" style="border-left: 4px solid #2ecc71;">
                            <div class="d-flex align-items-center">
                                <div class="stats-icon" style="background: rgba(46, 204, 113, 0.15); color: #2ecc71;">
                                    <i class="bi bi-check-circle"></i>
                                </div>
                                <div>
                                    <div class="stats-number"><?php echo $totalACC; ?></div>
                                    <div class="stats-label">Sudah ACC</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card" style="border-left: 4px solid #e74c3c;">
                            <div class="d-flex align-items-center">
                                <div class="stats-icon" style="background: rgba(231, 76, 60, 0.15); color: #e74c3c;">
                                    <i class="bi bi-clock-history"></i>
                                </div>
                                <div>
                                    <div class="stats-number"><?php echo count($stats['riwayat_bimbingan']); ?></div>
                                    <div class="stats-label">Sesi Bimbingan</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- My Documents -->
                <div class="data-table mb-4">
                    <div class="table-header" style="display: flex; justify-content: space-between; align-items: center; background: linear-gradient(135deg, var(--maroon) 0%, var(--firebrick) 100%); color: white; padding: 1.5rem; border-radius: 10px 10px 0 0;">
                        <h5 class="mb-0" style="color: white;">📄 Dokumen Saya</h5>
                        <a href="upload.php" class="btn btn-light btn-sm">
                            <i class="bi bi-plus-circle me-1"></i>Upload Baru
                        </a>
                    </div>
                    <div class="table-body">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Judul</th>
                                    <th>Jenis</th>
                                    <th>Dosen Pembimbing</th>
                                    <th>Status</th>
                                    <th>Progress</th>
                                    <th>Terakhir Update</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($proposals as $proposal): 
                                    $jenisClass = $proposal['jenis'] == 'proposal' ? 'bg-primary' : 'bg-success';
                                    $statusClass = '';
                                    $status = $proposal['status_terakhir'] ?? $proposal['status'];
                                    
                                    if ($status == 'acc') {
                                        $statusClass = 'bg-success';
                                    } elseif ($status == 'revisi') {
                                        $statusClass = 'bg-danger';
                                    } elseif ($status == 'pending') {
                                        $statusClass = 'bg-warning text-dark';
                                    }
                                ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($proposal['judul']); ?></strong>
                                    </td>
                                    <td>
                                        <span class="badge <?php echo $jenisClass; ?>">
                                            <?php echo ucfirst($proposal['jenis']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($proposal['nama_dosen']): ?>
                                        <div><?php echo htmlspecialchars($proposal['nama_dosen']); ?></div>
                                        <?php else: ?>
                                        <span class="text-muted">Belum ditetapkan</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge <?php echo $statusClass; ?>">
                                            <?php echo strtoupper($status); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php 
                                        $progress = 0;
                                        foreach ($stats['progress_bimbingan'] as $prog) {
                                            if ($prog['judul'] == $proposal['judul']) {
                                                $progress = $prog['progress'];
                                                break;
                                            }
                                        }
                                        ?>
                                        <div class="progress" style="height: 8px;">
                                            <div class="progress-bar <?php echo $progress >= 80 ? 'bg-success' : ($progress >= 50 ? 'bg-warning' : 'bg-danger'); ?>" 
                                                 role="progressbar" 
                                                 style="width: <?php echo $progress; ?>%">
                                            </div>
                                        </div>
                                        <small><?php echo $progress; ?>%</small>
                                    </td>
                                    <td>
                                        <?php 
                                        if ($proposal['tanggal_acc']) {
                                            echo date('d/m/Y', strtotime($proposal['tanggal_acc']));
                                        } else {
                                            echo date('d/m/Y', strtotime($proposal['tanggal_upload']));
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-info"
                                                onclick="window.location.href='status.php?id=<?php echo $proposal['id']; ?>'">
                                            <i class="bi bi-eye"></i> Detail
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                
                                <?php if (count($proposals) == 0): ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted">
                                        <i class="bi bi-folder-x display-5 mb-3"></i>
                                        <p>Belum ada dokumen proposal atau skripsi</p>
                                        <a href="upload.php" class="btn btn-primary">Upload Dokumen Pertama</a>
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- Recent Bimbingan -->
                <div class="data-table">
                    <div class="table-header" style="display: flex; justify-content: space-between; align-items: center; background: linear-gradient(135deg, var(--maroon) 0%, var(--firebrick) 100%); color: white; padding: 1.5rem; border-radius: 10px 10px 0 0;">
                        <h5 class="mb-0" style="color: white;">📚 Riwayat Bimbingan Terbaru</h5>
                        <a href="bimbingan.php" class="btn btn-light btn-sm">Lihat Semua</a>
                    </div>
                    <div class="table-body p-3">
                        <?php if (count($stats['riwayat_bimbingan']) > 0): ?>
                        <div class="list-group">
                            <?php foreach ($stats['riwayat_bimbingan'] as $bimbingan): ?>
                            <div class="list-group-item">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1"><?php echo htmlspecialchars($bimbingan['materi']); ?></h6>
                                    <small><?php echo date('d/m/Y', strtotime($bimbingan['tanggal_bimbingan'])); ?></small>
                                </div>
                                <p class="mb-1"><?php echo htmlspecialchars($bimbingan['catatan']); ?></p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">Dosen: <?php echo htmlspecialchars($bimbingan['nama_dosen']); ?></small>
                                    <div class="progress" style="width: 100px; height: 8px;">
                                        <div class="progress-bar <?php echo $bimbingan['progress'] >= 80 ? 'bg-success' : ($bimbingan['progress'] >= 50 ? 'bg-warning' : 'bg-danger'); ?>" 
                                             role="progressbar" 
                                             style="width: <?php echo $bimbingan['progress']; ?>%">
                                        </div>
                                    </div>
                                    <small><?php echo $bimbingan['progress']; ?>%</small>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php else: ?>
                        <div class="alert alert-info text-center mb-0">
                            <i class="bi bi-info-circle"></i> Belum ada riwayat bimbingan
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Responsive Sidebar Script -->
    <script src="<?php echo BASE_URL; ?>assets/js/responsive.js"></script>
</body>
</html>