<?php
require_once '../../config/config.php';
requireLogin();

if ($_SESSION['role'] != 'mahasiswa') {
    header("Location: " . BASE_URL);
    exit();
}

require_once '../../controllers/MahasiswaController.php';
$mahasiswaController = new MahasiswaController();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $result = $mahasiswaController->uploadProposal($_POST, $_FILES['file']);
    
    if ($result['success']) {
        $success = $result['message'];
        // Clear form
        $_POST = [];
    } else {
        $error = $result['message'];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Proposal/Skripsi - ITBI Monitoring</title>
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
                <!-- Page Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="mb-2">📤 Upload Proposal/Skripsi Baru</h4>
                        <small class="text-muted">Dokumen akan otomatis tersinkronisasi ke admin panel</small>
                    </div>
                    <a href="dashboard.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Kembali
                    </a>
                </div>
                
                <!-- Alerts -->
                <?php if ($success): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php echo $success; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo $error; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>
                
                <!-- Upload Form -->
                <div class="form-container">
                    <form method="POST" action="" enctype="multipart/form-data">
                        <input type="hidden" name="nim" value="<?php echo $_SESSION['nim']; ?>">
                        
                        <div class="mb-4">
                            <h5 class="border-bottom pb-2">✏️ Informasi Dokumen</h5>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Jenis Dokumen <span class="text-danger">*</span></label>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="jenis" id="proposal" value="proposal" required checked>
                                        <label class="form-check-label" for="proposal">
                                            <i class="bi bi-file-text me-1"></i> Proposal
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="jenis" id="skripsi" value="skripsi" required>
                                        <label class="form-check-label" for="skripsi">
                                            <i class="bi bi-journal-bookmark me-1"></i> Skripsi
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Judul <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="judul" required
                                   value="<?php echo $_POST['judul'] ?? ''; ?>"
                                   placeholder="Masukkan judul lengkap proposal/skripsi">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Abstrak <span class="text-danger">*</span></label>
                            <textarea class="form-control" name="abstrak" rows="5" required
                                      placeholder="Tulis abstrak singkat tentang proposal/skripsi Anda"><?php echo $_POST['abstrak'] ?? ''; ?></textarea>
                        </div>
                        
                        <div class="mb-4">
                            <h5 class="border-bottom pb-2 mt-4">📁 Upload File Dokumen</h5>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">File Dokumen <span class="text-danger">*</span></label>
                            <div class="file-upload-area border-2 border-dashed rounded p-4 text-center" style="border-color: var(--firebrick); background: rgba(178, 34, 34, 0.02);">
                                <i class="bi bi-cloud-upload" style="font-size: 3rem; color: var(--firebrick); opacity: 0.7;"></i>
                                <p class="mb-2 mt-3 fw-bold">Drag & drop file atau klik untuk memilih</p>
                                <p class="text-muted small mb-3">Format: PDF atau DOC/DOCX (maks. 10MB)</p>
                                <input type="file" class="form-control d-none" name="file" id="fileInput" required
                                       accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document">
                                <button type="button" class="btn btn-outline-primary" onclick="document.getElementById('fileInput').click()">
                                    <i class="bi bi-folder2-open me-2"></i>Pilih File
                                </button>
                                <div class="mt-3" id="fileInfo">
                                    <small class="text-muted">Belum ada file dipilih</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="alert alert-info border-start border-4" style="border-start-color: var(--firebrick) !important;">
                            <i class="bi bi-info-circle me-2"></i>
                            <strong>💡 Informasi Penting:</strong> 
                            <ul class="mb-0 mt-2">
                                <li>✅ Pastikan file sudah lengkap dan sesuai format</li>
                                <li>✅ Dokumen akan direview oleh dosen pembimbing secara real-time</li>
                                <li>✅ Status akan otomatis terupdate di admin panel</li>
                                <li>✅ Anda dapat mengupdate dokumen jika diperlukan revisi</li>
                                <li>✅ Notifikasi akan dikirim saat ada feedback dari dosen</li>
                            </ul>
                        </div>
                        
                        <div class="mt-4">
                            <button type="submit" class="btn btn-lg w-100" style="background: linear-gradient(135deg, var(--maroon) 0%, var(--firebrick) 100%); border: none; color: white;">
                                <i class="bi bi-upload me-2"></i>Upload & Sinkronisasi ke Admin
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // File upload preview
        document.getElementById('fileInput').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const fileInfo = document.getElementById('fileInfo');
            
            if (file) {
                const fileSize = (file.size / 1024 / 1024).toFixed(2);
                const fileName = file.name;
                const fileType = file.type;
                
                // Validate file type
                const allowedTypes = ['application/pdf', 'application/msword', 
                                     'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
                
                if (!allowedTypes.includes(fileType)) {
                    alert('Hanya file PDF dan DOC/DOCX yang diperbolehkan!');
                    this.value = '';
                    fileInfo.innerHTML = '<small class="text-danger">Format file tidak valid</small>';
                    return;
                }
                
                // Validate file size
                if (file.size > 10 * 1024 * 1024) {
                    alert('Ukuran file maksimal 10MB!');
                    this.value = '';
                    fileInfo.innerHTML = '<small class="text-danger">File terlalu besar (maks. 10MB)</small>';
                    return;
                }
                
                fileInfo.innerHTML = `
                    <div class="alert alert-success p-2">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-file-earmark-text me-2"></i>
                            <div>
                                <strong>${fileName}</strong>
                                <div class="small">${fileSize} MB</div>
                            </div>
                        </div>
                    </div>
                `;
            } else {
                fileInfo.innerHTML = '<small class="text-muted">Belum ada file dipilih</small>';
            }
        });
        
        // Drag and drop functionality
        const uploadArea = document.querySelector('.file-upload-area');
        
        uploadArea.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.classList.add('border-primary', 'bg-light');
        });
        
        uploadArea.addEventListener('dragleave', function(e) {
            e.preventDefault();
            this.classList.remove('border-primary', 'bg-light');
        });
        
        uploadArea.addEventListener('drop', function(e) {
            e.preventDefault();
            this.classList.remove('border-primary', 'bg-light');
            
            const fileInput = document.getElementById('fileInput');
            const files = e.dataTransfer.files;
            
            if (files.length > 0) {
                fileInput.files = files;
                fileInput.dispatchEvent(new Event('change'));
            }
        });
    </script>
</body>
</html>