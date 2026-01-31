<?php
if (!isset($_SESSION['role'])) {
    return;
}
?>
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
    <div class="container-fluid">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <span class="nav-link">
                        <i class="bi bi-calendar-check me-1"></i>
                        <?php echo date('d F Y'); ?>
                    </span>
                </li>
                <li class="nav-item">
                    <span class="nav-link">
                        <i class="bi bi-clock me-1"></i>
                        <span id="currentTime"><?php echo date('H:i:s'); ?></span>
                    </span>
                </li>
            </ul>
            
            <div class="d-flex align-items-center gap-2">
                <?php if ($_SESSION['role'] == 'dosen'): ?>
                <!-- Dosen Notifications -->
                <div class="dropdown">
                    <button class="btn btn-outline-secondary position-relative" type="button" id="dosenNotifBell"
                            data-bs-toggle="dropdown" aria-expanded="false" title="Notifikasi">
                        <i class="bi bi-bell"></i>
                        <span class="badge bg-danger position-absolute top-0 start-100 translate-middle" id="dosenNotifBadge" style="display: none;">0</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" style="min-width: 350px; max-height: 400px; overflow-y: auto;" id="dosenNotifMenu">
                        <li><h6 class="dropdown-header"><i class="bi bi-bell-fill me-2"></i>Notifikasi</h6></li>
                        <li>
                            <div class="dropdown-item text-center text-muted py-3">
                                <small>Memuat notifikasi...</small>
                            </div>
                        </li>
                    </ul>
                </div>
                <?php elseif ($_SESSION['role'] == 'mahasiswa'): ?>
                <!-- Mahasiswa Notifications -->
                <div class="dropdown">
                    <button class="btn btn-outline-secondary position-relative" type="button" id="mahasiswaNotifBell"
                            data-bs-toggle="dropdown" aria-expanded="false" title="Notifikasi">
                        <i class="bi bi-bell"></i>
                        <span class="badge bg-danger position-absolute top-0 start-100 translate-middle" id="mahasiswaNotifBadge" style="display: none;">0</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" style="min-width: 350px; max-height: 400px; overflow-y: auto;" id="mahasiswaNotifMenu">
                        <li><h6 class="dropdown-header"><i class="bi bi-bell-fill me-2"></i>Notifikasi</h6></li>
                        <li>
                            <div class="dropdown-item text-center text-muted py-3">
                                <small>Memuat notifikasi...</small>
                            </div>
                        </li>
                    </ul>
                </div>
                <?php endif; ?>
                
                <div class="dropdown">
                    <button class="btn btn-outline-secondary dropdown-toggle" type="button" 
                            data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle me-2"></i>
                        <?php echo htmlspecialchars($_SESSION['nama']); ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <span class="dropdown-item-text">
                                <small class="text-muted">Role: <?php echo $_SESSION['role']; ?></small>
                            </span>
                        </li>
                        <?php if ($_SESSION['role'] == 'mahasiswa'): ?>
                        <li>
                            <span class="dropdown-item-text">
                                <small class="text-muted">NIM: <?php echo $_SESSION['nim']; ?></small>
                            </span>
                        </li>
                        <li>
                            <span class="dropdown-item-text">
                                <small class="text-muted">Prodi: <?php echo $_SESSION['prodi']; ?></small>
                            </span>
                        </li>
                        <?php elseif ($_SESSION['role'] == 'dosen'): ?>
                        <li>
                            <span class="dropdown-item-text">
                                <small class="text-muted">NIDN: <?php echo $_SESSION['nidn']; ?></small>
                            </span>
                        </li>
                        <?php endif; ?>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item" href="<?php echo BASE_URL; ?>logout.php">
                                <i class="bi bi-box-arrow-right me-2"></i> Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</nav>

<script>
    // Update current time
    function updateTime() {
        const now = new Date();
        const timeString = now.toLocaleTimeString('id-ID');
        const timeElement = document.getElementById('currentTime');
        if (timeElement) {
            timeElement.textContent = timeString;
        }
    }
    
    setInterval(updateTime, 1000);
    
    // Load notifications for dosen
    function loadDosenNotifications() {
        const role = '<?php echo $_SESSION['role']; ?>';
        if (role !== 'dosen') return;
        
        fetch('<?php echo BASE_URL; ?>ajax/get_dosen_notifications.php')
            .then(response => response.json())
            .then(data => {
                console.log('Dosen notifications:', data);
                const badge = document.getElementById('dosenNotifBadge');
                const menu = document.getElementById('dosenNotifMenu');
                
                if (badge && menu) {
                    const totalNotif = (data.pending_bimbingan || 0) + (data.pending_acc || 0);
                    
                    if (totalNotif > 0) {
                        badge.textContent = totalNotif;
                        badge.style.display = 'inline-block';
                    } else {
                        badge.style.display = 'none';
                    }
                    
                    let html = '<li><h6 class="dropdown-header"><i class="bi bi-bell-fill me-2"></i>Notifikasi</h6></li>';
                    
                    if (data.pending_bimbingan > 0) {
                        html += `<li><a class="dropdown-item d-flex align-items-center" href="<?php echo BASE_URL; ?>views/dosen/bimbingan.php" style="cursor: pointer;">
                            <div class="me-3"><i class="bi bi-journal-text text-warning" style="font-size: 1.5rem;"></i></div>
                            <div class="flex-grow-1">
                                <div class="fw-bold">${data.pending_bimbingan} Permintaan Bimbingan</div>
                                <small class="text-muted">Menunggu konfirmasi</small>
                            </div>
                        </a></li>`;
                    }
                    
                    if (data.pending_acc > 0) {
                        html += `<li><a class="dropdown-item d-flex align-items-center" href="<?php echo BASE_URL; ?>views/dosen/acc.php" style="cursor: pointer;">
                            <div class="me-3"><i class="bi bi-check-circle text-success" style="font-size: 1.5rem;"></i></div>
                            <div class="flex-grow-1">
                                <div class="fw-bold">${data.pending_acc} Proposal/Skripsi ACC</div>
                                <small class="text-muted">Menunggu review</small>
                            </div>
                        </a></li>`;
                    }
                    
                    if (totalNotif === 0) {
                        html += '<li><div class="dropdown-item text-center text-muted py-3"><i class="bi bi-check-circle mb-2" style="font-size: 2rem; display: block;"></i>Tidak ada notifikasi</div></li>';
                    }
                    
                    menu.innerHTML = html;
                }
            })
            .catch(error => console.error('Error loading dosen notifications:', error));
    }
    
    // Load notifications for mahasiswa
    function loadMahasiswaNotifications() {
        const role = '<?php echo $_SESSION['role']; ?>';
        if (role !== 'mahasiswa') return;
        
        fetch('<?php echo BASE_URL; ?>ajax/get_mahasiswa_notifications.php')
            .then(response => response.json())
            .then(data => {
                console.log('Mahasiswa notifications:', data);
                const badge = document.getElementById('mahasiswaNotifBadge');
                const menu = document.getElementById('mahasiswaNotifMenu');
                
                if (badge && menu) {
                    const totalNotif = (data.acc_status || 0) + (data.bimbingan_feedback || 0) + (data.pending_revisi || 0);
                    
                    if (totalNotif > 0) {
                        badge.textContent = totalNotif;
                        badge.style.display = 'inline-block';
                    } else {
                        badge.style.display = 'none';
                    }
                    
                    let html = '<li><h6 class="dropdown-header"><i class="bi bi-bell-fill me-2"></i>Notifikasi</h6></li>';
                    
                    if (data.acc_status > 0) {
                        html += `<li><a class="dropdown-item d-flex align-items-center" href="<?php echo BASE_URL; ?>views/mahasiswa/status.php" style="cursor: pointer;">
                            <div class="me-3"><i class="bi bi-check-circle text-success" style="font-size: 1.5rem;"></i></div>
                            <div class="flex-grow-1">
                                <div class="fw-bold">${data.acc_status} Status ACC Terbaru</div>
                                <small class="text-muted">Proposal/Skripsi Anda sudah di-ACC</small>
                            </div>
                        </a></li>`;
                    }
                    
                    if (data.bimbingan_feedback > 0) {
                        html += `<li><a class="dropdown-item d-flex align-items-center" href="<?php echo BASE_URL; ?>views/mahasiswa/bimbingan.php" style="cursor: pointer;">
                            <div class="me-3"><i class="bi bi-chat-left-text text-info" style="font-size: 1.5rem;"></i></div>
                            <div class="flex-grow-1">
                                <div class="fw-bold">${data.bimbingan_feedback} Feedback Bimbingan</div>
                                <small class="text-muted">Dosen Anda memberikan feedback</small>
                            </div>
                        </a></li>`;
                    }
                    
                    if (data.pending_revisi > 0) {
                        html += `<li><a class="dropdown-item d-flex align-items-center" href="<?php echo BASE_URL; ?>views/mahasiswa/upload.php" style="cursor: pointer;">
                            <div class="me-3"><i class="bi bi-exclamation-triangle text-warning" style="font-size: 1.5rem;"></i></div>
                            <div class="flex-grow-1">
                                <div class="fw-bold">${data.pending_revisi} Perlu Revisi</div>
                                <small class="text-muted">Proposal/Skripsi Anda perlu revisi</small>
                            </div>
                        </a></li>`;
                    }
                    
                    if (totalNotif === 0) {
                        html += '<li><div class="dropdown-item text-center text-muted py-3"><i class="bi bi-check-circle mb-2" style="font-size: 2rem; display: block;"></i>Tidak ada notifikasi</div></li>';
                    }
                    
                    menu.innerHTML = html;
                }
            })
            .catch(error => console.error('Error loading mahasiswa notifications:', error));
    }
    
    // Load notifications on page load and refresh every 30 seconds
    document.addEventListener('DOMContentLoaded', function() {
        loadDosenNotifications();
        loadMahasiswaNotifications();
        
        setInterval(loadDosenNotifications, 30000);
        setInterval(loadMahasiswaNotifications, 30000);
    });
</script>