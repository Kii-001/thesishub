<?php
require_once '../../config/config.php';
requireLogin();

if ($_SESSION['role'] != 'admin') {
    header("Location: " . BASE_URL);
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: " . BASE_URL . "views/admin/dosen.php");
    exit();
}

require_once '../../controllers/ProfileController.php';
$profileController = new ProfileController();

$dosen = $profileController->getDosenProfileById($_GET['id']);

if (!$dosen) {
    header("Location: " . BASE_URL . "views/admin/dosen.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Dosen - Admin Panel</title>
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
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="mb-1"><i class="bi bi-person-badge"></i> Detail Profil Dosen</h2>
                        <p class="text-muted">Informasi lengkap data dosen</p>
                    </div>
                    <a href="dosen.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
                
                <div class="row">
                    <!-- Profile Card -->
                    <div class="col-md-4 mb-4">
                        <div class="card shadow-sm border-0">
                            <div class="card-body text-center">
                                <!-- Profile Picture -->
                                <div class="mb-3">
                                    <?php if ($dosen['foto_profil']): ?>
                                        <img src="<?php echo BASE_URL . $dosen['foto_profil']; ?>" 
                                             alt="Foto Profil" 
                                             class="rounded-circle" 
                                             width="150" height="150" 
                                             style="object-fit: cover; border: 4px solid var(--maroon);">
                                    <?php else: ?>
                                        <div class="rounded-circle d-flex align-items-center justify-content-center" 
                                             style="width: 150px; height: 150px; background: var(--light-gray); border: 4px solid var(--maroon); margin: 0 auto;">
                                            <i class="bi bi-person-badge" style="font-size: 4rem; color: var(--maroon); opacity: 0.5;"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <h4 class="card-title"><?php echo htmlspecialchars($dosen['nama']); ?></h4>
                                <p class="text-muted mb-3">
                                    <?php echo htmlspecialchars($dosen['gelar'] ?? 'Dosen'); ?>
                                </p>
                                
                                <div class="text-start bg-light p-3 rounded">
                                    <p class="mb-2"><strong><i class="bi bi-hash"></i> NIDN:</strong><br> <?php echo htmlspecialchars($dosen['nidn']); ?></p>
                                    <p class="mb-2"><strong><i class="bi bi-card-list"></i> NIP:</strong><br> <?php echo htmlspecialchars($dosen['no_induk_pegawai'] ?? '-'); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Profile Details -->
                    <div class="col-md-8 mb-4">
                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-header" style="background: linear-gradient(135deg, var(--maroon) 0%, var(--firebrick) 100%); color: white; border: none;">
                                <h5 class="mb-0"><i class="bi bi-info-circle"></i> Informasi Pribadi</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="text-muted d-block mb-1"><i class="bi bi-person-fill"></i> Nama Lengkap</label>
                                        <p class="mb-0 fw-bold"><?php echo htmlspecialchars($dosen['nama']); ?></p>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="text-muted d-block mb-1"><i class="bi bi-mortarboard"></i> Gelar Akademik</label>
                                        <p class="mb-0 fw-bold"><?php echo htmlspecialchars($dosen['gelar'] ?? '-'); ?></p>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="text-muted d-block mb-1"><i class="bi bi-hash"></i> NIDN</label>
                                        <p class="mb-0 fw-bold"><?php echo htmlspecialchars($dosen['nidn']); ?></p>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="text-muted d-block mb-1"><i class="bi bi-card-list"></i> NIP</label>
                                        <p class="mb-0 fw-bold"><?php echo htmlspecialchars($dosen['no_induk_pegawai'] ?? '-'); ?></p>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="text-muted d-block mb-1"><i class="bi bi-calendar-event"></i> Tanggal Lahir</label>
                                        <p class="mb-0"><?php echo $dosen['tgl_lahir'] ? date('d/m/Y', strtotime($dosen['tgl_lahir'])) : '-'; ?></p>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="text-muted d-block mb-1"><i class="bi bi-check-circle"></i> Status</label>
                                        <p class="mb-0">
                                            <span class="badge bg-success">Dosen Aktif</span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card shadow-sm border-0">
                            <div class="card-header" style="background: linear-gradient(135deg, var(--maroon) 0%, var(--firebrick) 100%); color: white; border: none;">
                                <h5 class="mb-0"><i class="bi bi-telephone"></i> Kontak & Keahlian</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="text-muted d-block mb-1"><i class="bi bi-envelope"></i> Email</label>
                                        <p class="mb-0">
                                            <?php if ($dosen['email']): ?>
                                                <a href="mailto:<?php echo htmlspecialchars($dosen['email']); ?>">
                                                    <?php echo htmlspecialchars($dosen['email']); ?>
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </p>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="text-muted d-block mb-1"><i class="bi bi-telephone"></i> Nomor Telepon</label>
                                        <p class="mb-0">
                                            <?php if ($dosen['no_telepon']): ?>
                                                <a href="tel:<?php echo htmlspecialchars($dosen['no_telepon']); ?>">
                                                    <?php echo htmlspecialchars($dosen['no_telepon']); ?>
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </p>
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label class="text-muted d-block mb-1"><i class="bi bi-lightbulb"></i> Bidang Keahlian</label>
                                        <p class="mb-0">
                                            <?php if ($dosen['bidang_keahlian']): ?>
                                                <span class="badge bg-primary"><?php echo htmlspecialchars($dosen['bidang_keahlian']); ?></span>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </p>
                                    </div>
                                    <div class="col-12 mb-0">
                                        <label class="text-muted d-block mb-1"><i class="bi bi-geo-alt"></i> Alamat</label>
                                        <p class="mb-0"><?php echo htmlspecialchars($dosen['alamat'] ?? '-'); ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
