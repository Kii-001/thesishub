<?php
require_once '../../config/config.php';
requireLogin();

if ($_SESSION['role'] != 'admin') {
    header("Location: " . BASE_URL);
    exit();
}

require_once '../../controllers/AdminController.php';
$adminController = new AdminController();

// Get dashboard stats
$stats = $adminController->getDashboardStats();

// Get recent activities
$recentActivities = $adminController->getProposals();
$recentActivities = array_slice($recentActivities, 0, 5);

// Get pending actions
require_once '../../models/ProposalModel.php';
$proposalModel = new ProposalModel();
$pendingProposals = $proposalModel->getAllProposals();
$pendingCount = 0;
$revisionCount = 0;

foreach ($pendingProposals as $proposal) {
    if ($proposal['status'] == 'pending') $pendingCount++;
    if ($proposal['status'] == 'revisi') $revisionCount++;
}

// Get unassigned proposals
$unassignedCount = 0;
foreach ($pendingProposals as $proposal) {
    if (!$proposal['dosen_pembimbing_id']) $unassignedCount++;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - ITBI Monitoring</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/dashboard.css">
    <style>
        :root {
            --firebrick: #B22222;
            --dark-red: #8B0000;
            --maroon: #800000;
            --light-gray: #f8f9fa;
            --medium-gray: #e9ecef;
            --dark-gray: #343a40;
            --shadow: 0 10px 30px rgba(178, 34, 34, 0.1);
            --transition: all 0.3s ease;
            --primary-gradient: linear-gradient(135deg, var(--maroon) 0%, var(--firebrick) 100%);
            --accent-light: rgba(178, 34, 34, 0.08);
        }
        
        body {
            background-color: var(--light-gray);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 0.95rem;
            color: var(--dark-gray);
        }
        
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #dc3545;
            color: white;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            font-size: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }
        
        /* Quick Actions */
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .quick-action-card {
            background: white;
            border-radius: 12px;
            padding: 1.75rem;
            text-align: center;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            transition: var(--transition);
            border-top: 5px solid transparent;
            text-decoration: none;
            color: inherit;
            display: block;
            position: relative;
            overflow: hidden;
        }
        
        .quick-action-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, var(--accent-light) 0%, transparent 100%);
            opacity: 0;
            transition: opacity var(--transition);
        }
        
        .quick-action-card > * {
            position: relative;
            z-index: 1;
        }
        
        .quick-action-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 24px rgba(178, 34, 34, 0.15);
            text-decoration: none;
            color: inherit;
        }
        
        .quick-action-card:hover::before {
            opacity: 1;
        }
        
        .quick-action-card.mahasiswa { border-top-color: #007bff; }
        .quick-action-card.dosen { border-top-color: #28a745; }
        .quick-action-card.proposal { border-top-color: #17a2b8; }
        .quick-action-card.pending { border-top-color: #ffc107; }
        .quick-action-card.unassigned { border-top-color: #6c757d; }
        .quick-action-card.revision { border-top-color: var(--firebrick); }
        
        .quick-action-icon {
            font-size: 2.8rem;
            margin-bottom: 1rem;
            line-height: 1;
        }
        
        .quick-action-card h5 {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--dark-gray);
            margin-bottom: 0.5rem;
        }
        
        .quick-action-card p {
            font-size: 0.85rem;
            color: #666;
            margin: 0;
        }
        
        /* Stats Cards */
        .stats-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            transition: var(--transition);
            height: 100%;
            border-left: 5px solid var(--firebrick);
        }
        
        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 24px rgba(178, 34, 34, 0.15);
        }
        
        .stats-icon {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--accent-light) 0%, rgba(178, 34, 34, 0.05) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            color: var(--firebrick);
            margin-right: 1.5rem;
            flex-shrink: 0;
        }
        
        .stats-number {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--dark-red);
            line-height: 1.2;
        }
        
        .stats-label {
            font-size: 0.9rem;
            color: #666;
            font-weight: 500;
        }
        
        /* Activity Timeline */
        .activity-timeline {
            position: relative;
            padding-left: 2rem;
        }
        
        .activity-item {
            position: relative;
            padding: 1.25rem 0;
            border-left: 2px solid var(--medium-gray);
            padding-left: 1.75rem;
        }
        
        .activity-item:last-child {
            border-left: 2px solid transparent;
        }
        
        .activity-marker {
            position: absolute;
            left: -0.9rem;
            top: 1.5rem;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: var(--firebrick);
            border: 3px solid white;
            box-shadow: 0 0 0 2px var(--firebrick);
        }
        
        .activity-item h6 {
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--dark-gray);
            margin-bottom: 0.25rem;
        }
        
        .activity-item p {
            font-size: 0.85rem;
            color: #666;
            margin: 0.25rem 0 0 0;
        }
        
        .activity-time {
            font-size: 0.8rem;
            color: #999;
            margin-top: 0.5rem;
        }
        
        /* System Health */
        .system-health {
            background: var(--primary-gradient);
            color: white;
            border-radius: 12px;
            padding: 1.75rem;
            margin-bottom: 1.5rem;
            box-shadow: var(--shadow);
        }
        
        .system-health h5 {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            color: white;
        }
        
        .health-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.15);
            font-size: 0.9rem;
        }
        
        .health-item:last-child {
            border-bottom: none;
        }
        
        .health-item i {
            margin-right: 0.75rem;
            opacity: 0.9;
        }
        
        .health-status {
            padding: 0.35rem 0.85rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .status-ok { 
            background: rgba(40, 167, 69, 0.25); 
            color: #fff; 
        }
        .status-warning { 
            background: rgba(255, 193, 7, 0.25); 
            color: #fff; 
        }
        .status-error { 
            background: rgba(220, 53, 69, 0.25); 
            color: #fff; 
        }
        
        /* Cards */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            transition: var(--transition);
            margin-bottom: 1.5rem;
        }
        
        .card:hover {
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        }
        
        .card-header {
            background: white;
            border-bottom: 2px solid var(--medium-gray);
            border-radius: 12px 12px 0 0 !important;
            padding: 1.5rem;
        }
        
        .card-header h5 {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--dark-gray);
            margin: 0;
        }
        
        .card-body {
            padding: 1.5rem;
        }
        
        /* Welcome Card */
        .card.bg-gradient {
            border: none;
            box-shadow: var(--shadow);
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #800000 0%, #B22222 50%, #8B0000 100%) !important;
        }
        
        .card.bg-gradient::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }
        
        .card.bg-gradient::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -10%;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.08) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }
        
        .card.bg-gradient .card-body {
            padding: 2.5rem;
            position: relative;
            z-index: 2;
        }
        
        .card.bg-gradient h4 {
            font-size: 1.8rem;
            font-weight: 700;
            color: #fff;
            margin-bottom: 0.75rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            letter-spacing: 0.5px;
        }
        
        .card.bg-gradient p {
            font-size: 0.98rem;
            color: rgba(255, 255, 255, 0.95);
            line-height: 1.6;
            margin-bottom: 1.5rem;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.15);
        }
        
        .card.bg-gradient .badge {
            font-size: 0.85rem;
            padding: 0.55rem 1rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            background: rgba(255, 255, 255, 0.95) !important;
            color: #8B0000 !important;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            transition: var(--transition);
        }
        
        .card.bg-gradient .badge:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
        }
        
        .card.bg-gradient .display-4 {
            opacity: 0.6;
            text-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            animation: float 3s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        /* Charts */
        .chart-container {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            margin-bottom: 1.5rem;
        }
        
        .chart-container h5 {
            font-size: 1rem;
            font-weight: 600;
            color: var(--dark-gray);
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--medium-gray);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .quick-actions {
                grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
                gap: 1rem;
                margin-bottom: 1.5rem;
            }
            
            .quick-action-card {
                padding: 1.25rem;
            }
            
            .quick-action-icon {
                font-size: 2.2rem;
                margin-bottom: 0.75rem;
            }
            
            .quick-action-card h5 {
                font-size: 0.95rem;
            }
            
            .quick-action-card p {
                font-size: 0.8rem;
            }
            
            .card.bg-gradient .card-body {
                padding: 1.5rem;
            }
            
            .card.bg-gradient h4 {
                font-size: 1.25rem;
            }
            
            .stats-icon {
                width: 50px;
                height: 50px;
                font-size: 1.5rem;
            }
            
            .stats-number {
                font-size: 1.5rem;
            }
        }
        
        @media (max-width: 576px) {
            .quick-actions {
                grid-template-columns: repeat(2, 1fr);
                gap: 0.75rem;
            }
            
            .quick-action-card {
                padding: 1rem;
            }
            
            .quick-action-icon {
                font-size: 1.8rem;
                margin-bottom: 0.5rem;
            }
            
            .quick-action-card h5 {
                font-size: 0.85rem;
            }
            
            .quick-action-card p {
                font-size: 0.75rem;
            }
            
            body {
                font-size: 0.9rem;
            }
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
            
            <!-- Notifications Bell -->
            <div class="position-fixed top-0 end-0 p-3" style="z-index: 1050; margin-top: 70px;">
                <div class="btn-group dropend" role="group">
                    <button class="btn btn-primary position-relative" type="button" id="notificationsDropdown" 
                            data-bs-toggle="dropdown" aria-expanded="false" title="Notifikasi">
                        <i class="bi bi-bell"></i>
                        <?php if ($pendingCount > 0 || $revisionCount > 0 || $unassignedCount > 0): ?>
                        <span class="notification-badge">
                            <?php echo $pendingCount + $revisionCount + $unassignedCount; ?>
                        </span>
                        <?php endif; ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" style="min-width: 350px; max-height: 500px; overflow-y: auto;">
                        <li><h6 class="dropdown-header"><i class="bi bi-bell-fill me-2"></i>Notifikasi Sistem</h6></li>
                        
                        <?php if ($pendingCount > 0): ?>
                        <li>
                            <a class="dropdown-item d-flex align-items-center" href="proposal.php?status=pending" style="cursor: pointer;">
                                <div class="me-3">
                                    <i class="bi bi-clock text-warning" style="font-size: 1.5rem;"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="fw-bold"><?php echo $pendingCount; ?> Proposal Pending</div>
                                    <small class="text-muted">Menunggu review dosen</small>
                                </div>
                            </a>
                        </li>
                        <?php endif; ?>
                        
                        <?php if ($revisionCount > 0): ?>
                        <li>
                            <a class="dropdown-item d-flex align-items-center" href="proposal.php?status=revisi" style="cursor: pointer;">
                                <div class="me-3">
                                    <i class="bi bi-exclamation-triangle text-danger" style="font-size: 1.5rem;"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="fw-bold"><?php echo $revisionCount; ?> Perlu Revisi</div>
                                    <small class="text-muted">Menunggu revisi mahasiswa</small>
                                </div>
                            </a>
                        </li>
                        <?php endif; ?>
                        
                        <?php if ($unassignedCount > 0): ?>
                        <li>
                            <a class="dropdown-item d-flex align-items-center" href="proposal.php" style="cursor: pointer;">
                                <div class="me-3">
                                    <i class="bi bi-person-plus text-info" style="font-size: 1.5rem;"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="fw-bold"><?php echo $unassignedCount; ?> Belum Ada Dosen</div>
                                    <small class="text-muted">Perlu assign dosen pembimbing</small>
                                </div>
                            </a>
                        </li>
                        <?php endif; ?>
                        
                        <?php if ($pendingCount == 0 && $revisionCount == 0 && $unassignedCount == 0): ?>
                        <li>
                            <div class="dropdown-item text-center text-muted py-3">
                                <i class="bi bi-check-circle mb-2" style="font-size: 2rem; display: block;"></i>
                                <div>Tidak ada notifikasi</div>
                            </div>
                        </li>
                        <?php endif; ?>
                        
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-center text-primary fw-bold" href="proposal.php">Lihat Semua</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="container-fluid">
                <!-- Welcome Card -->
                <div class="card bg-gradient">
                    <div class="card-body text-white">
                        <div class="row align-items-center">
                            <div class="col-lg-8 col-md-7">
                                <h4 class="mb-2">
                                    <i class="bi bi-hand-thumbs-up me-2"></i>
                                    Selamat datang, <?php echo htmlspecialchars($_SESSION['nama']); ?>!
                                </h4>
                                <p class="mb-2">
                                    Anda login sebagai <strong>Administrator</strong>. Kelola sistem monitoring proposal dan skripsi ITBI Medan dengan mudah dan efisien.
                                </p>
                                <div class="mt-3 d-flex flex-wrap gap-2">
                                    <span class="badge">
                                        <i class="bi bi-calendar3"></i>
                                        <?php echo date('d F Y'); ?>
                                    </span>
                                    <span class="badge">
                                        <i class="bi bi-clock"></i>
                                        <span id="currentTime"><?php echo date('H:i:s'); ?></span>
                                    </span>
                                    <span class="badge">
                                        <i class="bi bi-shield-check"></i>
                                        System Online
                                    </span>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-5 text-end d-none d-md-block">
                                <i class="bi bi-shield-lock display-4"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Quick Actions -->
                <div class="quick-actions">
                    <a href="mahasiswa.php" class="quick-action-card mahasiswa">
                        <div class="quick-action-icon text-primary">
                            <i class="bi bi-people"></i>
                        </div>
                        <h5>Data Mahasiswa</h5>
                        <p class="small text-muted">Kelola data mahasiswa</p>
                    </a>
                    
                    <a href="dosen.php" class="quick-action-card dosen">
                        <div class="quick-action-icon text-success">
                            <i class="bi bi-person-badge"></i>
                        </div>
                        <h5>Data Dosen</h5>
                        <p class="small text-muted">Kelola data dosen</p>
                    </a>
                    
                    <a href="proposal.php" class="quick-action-card proposal">
                        <div class="quick-action-icon text-info">
                            <i class="bi bi-files"></i>
                        </div>
                        <h5>Proposal & Skripsi</h5>
                        <p class="small text-muted">Monitor semua dokumen</p>
                    </a>
                    
                    <a href="proposal.php?status=pending" class="quick-action-card pending">
                        <div class="quick-action-icon text-warning">
                            <i class="bi bi-clock"></i>
                        </div>
                        <h5><?php echo $pendingCount; ?> Pending</h5>
                        <p class="small text-muted">Menunggu review</p>
                    </a>
                    
                    <a href="proposal.php" class="quick-action-card unassigned">
                        <div class="quick-action-icon text-secondary">
                            <i class="bi bi-person-plus"></i>
                        </div>
                        <h5><?php echo $unassignedCount; ?> Unassigned</h5>
                        <p class="small text-muted">Perlu dosen pembimbing</p>
                    </a>
                    
                    <a href="proposal.php?status=revisi" class="quick-action-card revision">
                        <div class="quick-action-icon text-danger">
                            <i class="bi bi-exclamation-triangle"></i>
                        </div>
                        <h5><?php echo $revisionCount; ?> Revisi</h5>
                        <p class="small text-muted">Perlu revisi</p>
                    </a>
                </div>
                
                <!-- Stats Cards -->
                <div class="row mb-4">
                    <div class="col-md-3 mb-3">
                        <div class="stats-card">
                            <div class="d-flex align-items-center">
                                <div class="stats-icon">
                                    <i class="bi bi-file-text"></i>
                                </div>
                                <div>
                                    <div class="stats-number" id="totalProposal"><?php echo $stats['total_proposal']; ?></div>
                                    <div class="stats-label">Total Proposal</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stats-card">
                            <div class="d-flex align-items-center">
                                <div class="stats-icon">
                                    <i class="bi bi-journal-bookmark"></i>
                                </div>
                                <div>
                                    <div class="stats-number" id="totalSkripsi"><?php echo $stats['total_skripsi']; ?></div>
                                    <div class="stats-label">Total Skripsi</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stats-card">
                            <div class="d-flex align-items-center">
                                <div class="stats-icon">
                                    <i class="bi bi-check-circle"></i>
                                </div>
                                <div>
                                    <div class="stats-number" id="totalAcc"><?php echo $stats['total_acc']; ?></div>
                                    <div class="stats-label">Sudah ACC</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stats-card">
                            <div class="d-flex align-items-center">
                                <div class="stats-icon">
                                    <i class="bi bi-clock"></i>
                                </div>
                                <div>
                                    <div class="stats-number" id="totalPending"><?php echo $stats['total_pending']; ?></div>
                                    <div class="stats-label">Belum ACC</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- System Health & Recent Activity -->
                <div class="row">
                    <div class="col-lg-4">
                        <!-- System Health -->
                        <div class="system-health">
                            <h5 class="mb-3"><i class="bi bi-heart-pulse me-2"></i>System Health</h5>
                            
                            <?php
                            // Check database connection
                            try {
                                $database = new Database();
                                $conn = $database->getConnection();
                                $dbStatus = 'OK';
                                $dbClass = 'status-ok';
                            } catch (Exception $e) {
                                $dbStatus = 'ERROR';
                                $dbClass = 'status-error';
                            }
                            
                            // Check upload directory
                            $uploadDirs = ['uploads/proposal', 'uploads/skripsi'];
                            $uploadStatus = 'OK';
                            $uploadClass = 'status-ok';
                            
                            foreach ($uploadDirs as $dir) {
                                if (!is_writable($dir)) {
                                    $uploadStatus = 'WARNING';
                                    $uploadClass = 'status-warning';
                                    break;
                                }
                            }
                            
                            // Check PHP version
                            $phpVersion = phpversion();
                            $phpStatus = version_compare($phpVersion, '7.4.0', '>=') ? 'OK' : 'WARNING';
                            $phpClass = $phpStatus == 'OK' ? 'status-ok' : 'status-warning';
                            
                            // Check session
                            $sessionStatus = session_status() === PHP_SESSION_ACTIVE ? 'OK' : 'WARNING';
                            $sessionClass = $sessionStatus == 'OK' ? 'status-ok' : 'status-warning';
                            ?>
                            
                            <div class="health-item">
                                <div>
                                    <i class="bi bi-database me-2"></i>
                                    Database Connection
                                </div>
                                <span class="health-status <?php echo $dbClass; ?>"><?php echo $dbStatus; ?></span>
                            </div>
                            
                            <div class="health-item">
                                <div>
                                    <i class="bi bi-folder me-2"></i>
                                    Upload Directory
                                </div>
                                <span class="health-status <?php echo $uploadClass; ?>"><?php echo $uploadStatus; ?></span>
                            </div>
                            
                            <div class="health-item">
                                <div>
                                    <i class="bi bi-code-slash me-2"></i>
                                    PHP Version
                                </div>
                                <span class="health-status <?php echo $phpClass; ?>"><?php echo $phpVersion; ?></span>
                            </div>
                            
                            <div class="health-item">
                                <div>
                                    <i class="bi bi-shield-check me-2"></i>
                                    Session
                                </div>
                                <span class="health-status <?php echo $sessionClass; ?>"><?php echo $sessionStatus; ?></span>
                            </div>
                            
                            <div class="mt-3">
                                <small class="opacity-75">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Last checked: <?php echo date('H:i:s'); ?>
                                </small>
                            </div>
                        </div>
                        
                        <!-- System Info -->
                        <div class="card">
                            <div class="card-body">
                                <h6 class="mb-3">System Information</h6>
                                <table class="table table-sm">
                                    <tr>
                                        <td>Server Time</td>
                                        <td><?php echo date('Y-m-d H:i:s'); ?></td>
                                    </tr>
                                    <tr>
                                        <td>PHP Memory</td>
                                        <td><?php echo round(memory_get_usage() / 1024 / 1024, 2); ?> MB</td>
                                    </tr>
                                    <tr>
                                        <td>Database Size</td>
                                        <td>
                                            <?php
                                            try {
                                                $query = "SELECT 
                                                    ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) as size_mb
                                                    FROM information_schema.TABLES 
                                                    WHERE table_schema = DATABASE()";
                                                $stmt = $conn->query($query);
                                                $size = $stmt->fetch(PDO::FETCH_ASSOC)['size_mb'] ?? 'N/A';
                                                echo $size . ' MB';
                                            } catch (Exception $e) {
                                                echo 'N/A';
                                            }
                                            ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Total Users</td>
                                        <td>
                                            <?php
                                            try {
                                                $query = "SELECT COUNT(*) as count FROM users";
                                                $stmt = $conn->query($query);
                                                echo $stmt->fetch(PDO::FETCH_ASSOC)['count'];
                                            } catch (Exception $e) {
                                                echo 'N/A';
                                            }
                                            ?>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-8">
                        <!-- Recent Activity -->
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">Aktivitas Terbaru</h5>
                            </div>
                            <div class="card-body">
                                <div class="activity-timeline">
                                    <?php if (count($recentActivities) > 0): ?>
                                    <?php foreach ($recentActivities as $activity): 
                                        $timeAgo = '';
                                        $activityTime = strtotime($activity['tanggal_upload']);
                                        $currentTime = time();
                                        $diff = $currentTime - $activityTime;
                                        
                                        if ($diff < 60) {
                                            $timeAgo = 'Baru saja';
                                        } elseif ($diff < 3600) {
                                            $timeAgo = floor($diff / 60) . ' menit lalu';
                                        } elseif ($diff < 86400) {
                                            $timeAgo = floor($diff / 3600) . ' jam lalu';
                                        } else {
                                            $timeAgo = floor($diff / 86400) . ' hari lalu';
                                        }
                                        
                                        $statusClass = '';
                                        if ($activity['status'] == 'acc') {
                                            $statusClass = 'success';
                                        } elseif ($activity['status'] == 'revisi') {
                                            $statusClass = 'danger';
                                        } else {
                                            $statusClass = 'warning';
                                        }
                                    ?>
                                    <div class="activity-item">
                                        <div class="activity-marker"></div>
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h6 class="mb-1"><?php echo htmlspecialchars($activity['judul']); ?></h6>
                                                <p class="mb-1">
                                                    <?php echo htmlspecialchars($activity['nama_mahasiswa']); ?> 
                                                    (<?php echo $activity['nim']; ?>)
                                                </p>
                                                <span class="badge bg-<?php echo $statusClass; ?>">
                                                    <?php echo strtoupper($activity['status']); ?>
                                                </span>
                                            </div>
                                            <div class="activity-time">
                                                <?php echo $timeAgo; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                    <?php else: ?>
                                    <div class="text-center py-4">
                                        <i class="bi bi-activity display-5 text-muted mb-3"></i>
                                        <p class="text-muted mb-0">Tidak ada aktivitas terbaru</p>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Charts -->
                        <div class="row mt-4">
                            <div class="col-md-6">
                                <div class="chart-container">
                                    <h5>Proposal per Program Studi</h5>
                                    <div style="position: relative; height: 300px;">
                                        <canvas id="proposalChart"></canvas>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="chart-container">
                                    <h5>Skripsi per Tahun</h5>
                                    <div style="position: relative; height: 300px;">
                                        <canvas id="skripsiChart"></canvas>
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
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="<?php echo BASE_URL; ?>assets/js/charts.js"></script>
    <script>
        // Update time every second
        function updateTime() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('id-ID');
            const timeElement = document.getElementById('currentTime');
            if (timeElement) {
                timeElement.textContent = timeString;
            }
        }
        
        setInterval(updateTime, 1000);
        
        // Load charts data
        $(document).ready(function() {
            loadAdminDashboard('<?php echo BASE_URL; ?>');
            setInterval(function() {
                loadAdminDashboard('<?php echo BASE_URL; ?>');
            }, 60000); // Refresh every minute
        });
        
        // Auto-refresh notifications
        setInterval(() => {
            // Check for new notifications
            $.ajax({
                url: 'ajax/check_notifications.php',
                type: 'GET',
                success: function(data) {
                    if (data.new_notifications > 0) {
                        // Update badge
                        const badge = document.querySelector('.notification-badge');
                        if (badge) {
                            badge.textContent = data.new_notifications;
                        } else {
                            // Create new badge
                            const bell = document.querySelector('.btn-primary .bi-bell');
                            if (bell) {
                                const newBadge = document.createElement('span');
                                newBadge.className = 'notification-badge';
                                newBadge.textContent = data.new_notifications;
                                bell.parentNode.appendChild(newBadge);
                            }
                        }
                        
                        // Show notification
                        if ('Notification' in window && Notification.permission === 'granted') {
                            new Notification('ITBI Monitoring', {
                                body: 'Ada ' + data.new_notifications + ' notifikasi baru',
                                icon: '<?php echo BASE_URL; ?>assets/images/logo.png'
                            });
                        }
                    }
                }
            });
        }, 30000); // Check every 30 seconds
        
        // Request notification permission
        if ('Notification' in window) {
            if (Notification.permission === 'default') {
                Notification.requestPermission();
            }
        }
        
        // Print dashboard
        function printDashboard() {
            window.print();
        }
        
        // Export dashboard data
        function exportDashboardData() {
            const data = {
                total_proposal: <?php echo $stats['total_proposal']; ?>,
                total_skripsi: <?php echo $stats['total_skripsi']; ?>,
                total_acc: <?php echo $stats['total_acc']; ?>,
                total_pending: <?php echo $stats['total_pending']; ?>,
                pending_count: <?php echo $pendingCount; ?>,
                revision_count: <?php echo $revisionCount; ?>,
                unassigned_count: <?php echo $unassignedCount; ?>,
                export_time: new Date().toISOString()
            };
            
            const dataStr = JSON.stringify(data, null, 2);
            const dataUri = 'data:application/json;charset=utf-8,'+ encodeURIComponent(dataStr);
            
            const exportFileDefaultName = 'dashboard_data_<?php echo date('Y-m-d'); ?>.json';
            
            const linkElement = document.createElement('a');
            linkElement.setAttribute('href', dataUri);
            linkElement.setAttribute('download', exportFileDefaultName);
            linkElement.click();
        }
    </script>
    <!-- Responsive Sidebar Script -->
    <script src="<?php echo BASE_URL; ?>assets/js/responsive.js"></script>
</body>
</html>