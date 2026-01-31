<?php
if (!isset($_SESSION['role'])) {
    return;
}

$role = $_SESSION['role'];
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!-- Hamburger Menu Button for Mobile -->
<button class="btn btn-light sidebar-toggle d-lg-none position-fixed" id="sidebarToggle" style="top: 0.75rem; left: 0.75rem; z-index: 1051;">
    <i class="bi bi-list"></i>
</button>

<!-- Sidebar Overlay for Mobile -->
<div class="sidebar-overlay d-lg-none" id="sidebarOverlay"></div>

<div class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <h5 class="mb-0">ITBI Monitoring</h5>
        <small class="text-muted"><?php echo ucfirst($role); ?> Panel</small>
    </div>
    
    <div class="sidebar-menu">
        <?php if ($role == 'admin'): ?>
        <a href="dashboard.php" class="sidebar-item <?php echo $currentPage == 'dashboard.php' ? 'active' : ''; ?>">
            <i class="bi bi-speedometer2 me-2"></i> Dashboard
        </a>
        <a href="mahasiswa.php" class="sidebar-item <?php echo $currentPage == 'mahasiswa.php' ? 'active' : ''; ?>">
            <i class="bi bi-people me-2"></i> Data Mahasiswa
        </a>
        <a href="dosen.php" class="sidebar-item <?php echo $currentPage == 'dosen.php' ? 'active' : ''; ?>">
            <i class="bi bi-person-badge me-2"></i> Data Dosen
        </a>
        <a href="proposal.php" class="sidebar-item <?php echo $currentPage == 'proposal.php' ? 'active' : ''; ?>">
            <i class="bi bi-files me-2"></i> Proposal & Skripsi
        </a>
        
        <?php elseif ($role == 'dosen'): ?>
        <a href="dashboard.php" class="sidebar-item <?php echo $currentPage == 'dashboard.php' ? 'active' : ''; ?>">
            <i class="bi bi-speedometer2 me-2"></i> Dashboard
        </a>
        <a href="bimbingan.php" class="sidebar-item <?php echo $currentPage == 'bimbingan.php' ? 'active' : ''; ?>">
            <i class="bi bi-journal-text me-2"></i> Bimbingan
        </a>
        <a href="acc.php" class="sidebar-item <?php echo $currentPage == 'acc.php' ? 'active' : ''; ?>">
            <i class="bi bi-check-circle me-2"></i> ACC Proposal/Skripsi
        </a>
        <a href="riwayat.php" class="sidebar-item <?php echo $currentPage == 'riwayat.php' ? 'active' : ''; ?>">
            <i class="bi bi-clock-history me-2"></i> Riwayat Bimbingan
        </a>
        <a href="profil.php" class="sidebar-item <?php echo $currentPage == 'profil.php' ? 'active' : ''; ?>">
            <i class="bi bi-person-circle me-2"></i> Profil Saya
        </a>
        
        <?php elseif ($role == 'mahasiswa'): ?>
        <a href="dashboard.php" class="sidebar-item <?php echo $currentPage == 'dashboard.php' ? 'active' : ''; ?>">
            <i class="bi bi-speedometer2 me-2"></i> Dashboard
        </a>
        <a href="upload.php" class="sidebar-item <?php echo $currentPage == 'upload.php' ? 'active' : ''; ?>">
            <i class="bi bi-upload me-2"></i> Upload Proposal/Skripsi
        </a>
        <a href="status.php" class="sidebar-item <?php echo $currentPage == 'status.php' ? 'active' : ''; ?>">
            <i class="bi bi-info-circle me-2"></i> Status & Progress
        </a>
        <a href="bimbingan.php" class="sidebar-item <?php echo $currentPage == 'bimbingan.php' ? 'active' : ''; ?>">
            <i class="bi bi-chat-left-text me-2"></i> Catatan Bimbingan
        </a>
        <a href="profil.php" class="sidebar-item <?php echo $currentPage == 'profil.php' ? 'active' : ''; ?>">
            <i class="bi bi-person-circle me-2"></i> Profil Saya
        </a>
        <?php endif; ?>
        
        <div class="mt-4">
            <a href="<?php echo BASE_URL; ?>logout.php" class="sidebar-item text-danger">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
            </a>
        </div>
    </div>
</div>