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

// Get proposal details
$proposal = null;
if ($proposalId > 0) {
    $proposal = $mahasiswaController->getProposalDetail($proposalId, $_SESSION['nim']);
}

if (!$proposal) {
    // No proposal found
    header("Location: upload.php");
    exit();
}

// Handle update if form submitted
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'update') {
        $result = $mahasiswaController->updateProposal(
            $proposalId,
            $_POST,
            $_FILES['file'] ?? null,
            $_SESSION['nim']
        );
        
        if ($result['success']) {
            $success = $result['message'];
            // Refresh proposal data
            $proposal = $mahasiswaController->getProposalDetail($proposalId, $_SESSION['nim']);
        } else {
            $error = $result['message'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status & Progress - ITBI Monitoring</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/dashboard.css">
    <style>
        .status-header {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
            border-left: 5px solid var(--firebrick);
        }
        
        .progress-tracker {
            position: relative;
            margin: 40px 0;
        }
        
        .tracker-line {
            position: absolute;
            top: 20px;
            left: 20px;
            right: 20px;
            height: 4px;
            background: #dee2e6;
            z-index: 1;
        }
        
        .tracker-steps {
            display: flex;
            justify-content: space-between;
            position: relative;
            z-index: 2;
        }
        
        .tracker-step {
            text-align: center;
            width: 100px;
        }
        
        .step-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: white;
            border: 4px solid #dee2e6;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            transition: all 0.3s ease;
        }
        
        .tracker-step.active .step-icon {
            border-color: var(--firebrick);
            background: var(--firebrick);
            color: white;
        }
        
        .tracker-step.completed .step-icon {
            border-color: #28a745;
            background: #28a745;
            color: white;
        }
        
        .step-label {
            font-size: 0.85rem;
            color: #6c757d;
        }
        
        .tracker-step.active .step-label {
            color: var(--dark-red);
            font-weight: bold;
        }
        
        .comment-bubble {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 15px;
            margin: 10px 0;
            border: 1px solid #e9ecef;
            position: relative;
        }
        
        .comment-bubble:before {
            content: '';
            position: absolute;
            top: -10px;
            left: 20px;
            border-left: 10px solid transparent;
            border-right: 10px solid transparent;
            border-bottom: 10px solid #f8f9fa;
        }
        
        .comment-bubble:after {
            content: '';
            position: absolute;
            top: -11px;
            left: 20px;
            border-left: 10px solid transparent;
            border-right: 10px solid transparent;
            border-bottom: 10px solid #e9ecef;
        }
        
        .file-preview {
            border: 2px dashed #dee2e6;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            margin: 20px 0;
            transition: all 0.3s ease;
        }
        
        .file-preview:hover {
            border-color: var(--firebrick);
            background: rgba(178, 34, 34, 0.05);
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
                    <h4 class="mb-0">Status & Progress</h4>
                    <div>
                        <a href="dashboard.php" class="btn btn-secondary me-2">
                            <i class="bi bi-arrow-left me-1"></i>Kembali
                        </a>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#updateModal">
                            <i class="bi bi-arrow-clockwise me-1"></i>Update Dokumen
                        </button>
                    </div>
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
                
                <!-- Document Selector -->
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h5 class="mb-2"><?php echo htmlspecialchars($proposal['judul']); ?></h5>
                                <div class="d-flex align-items-center">
                                    <span class="badge <?php echo $proposal['jenis'] == 'proposal' ? 'bg-primary' : 'bg-success'; ?> me-2">
                                        <?php echo ucfirst($proposal['jenis']); ?>
                                    </span>
                                    <?php
                                    $statusClass = '';
                                    if ($proposal['status'] == 'acc') {
                                        $statusClass = 'bg-success';
                                    } elseif ($proposal['status'] == 'revisi') {
                                        $statusClass = 'bg-danger';
                                    } else {
                                        $statusClass = 'bg-warning text-dark';
                                    }
                                    ?>
                                    <span class="badge <?php echo $statusClass; ?>">
                                        <?php echo strtoupper($proposal['status']); ?>
                                    </span>
                                    <?php if ($proposal['tanggal_acc']): ?>
                                    <span class="ms-2 small text-muted">
                                        <i class="bi bi-calendar-check me-1"></i>
                                        ACC: <?php echo date('d/m/Y', strtotime($proposal['tanggal_acc'])); ?>
                                    </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Pilih Dokumen Lain</label>
                                <?php
                                $otherProposals = $mahasiswaController->getProposalsByMahasiswa($_SESSION['nim']);
                                if (count($otherProposals) > 1):
                                ?>
                                <select class="form-select" onchange="if(this.value) window.location.href='?id=' + this.value">
                                    <?php foreach ($otherProposals as $p): ?>
                                    <option value="<?php echo $p['id']; ?>" <?php echo $p['id'] == $proposalId ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($p['judul']); ?> (<?php echo ucfirst($p['jenis']); ?>)
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Progress Tracker -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Progress Bimbingan</h5>
                    </div>
                    <div class="card-body">
                        <div class="progress-tracker">
                            <div class="tracker-line"></div>
                            <div class="tracker-steps">
                                <?php
                                $steps = [
                                    ['icon' => 'bi-file-text', 'label' => 'Upload', 'status' => 'completed'],
                                    ['icon' => 'bi-chat-left-text', 'label' => 'Review', 'status' => $proposal['status'] != 'pending' ? 'completed' : 'active'],
                                    ['icon' => 'bi-check-circle', 'label' => 'ACC', 'status' => $proposal['status'] == 'acc' ? 'completed' : ($proposal['status'] == 'revisi' ? 'active' : '')],
                                    ['icon' => 'bi-award', 'label' => 'Selesai', 'status' => '']
                                ];
                                
                                foreach ($steps as $step):
                                    $stepClass = '';
                                    if ($step['status'] == 'completed') {
                                        $stepClass = 'completed';
                                    } elseif ($step['status'] == 'active') {
                                        $stepClass = 'active';
                                    }
                                ?>
                                <div class="tracker-step <?php echo $stepClass; ?>">
                                    <div class="step-icon">
                                        <i class="bi <?php echo $step['icon']; ?>"></i>
                                    </div>
                                    <div class="step-label"><?php echo $step['label']; ?></div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        
                        <!-- Progress Details -->
                        <div class="row mt-4">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <h6>Informasi Dosen Pembimbing</h6>
                                        <?php if ($proposal['nama_dosen']): ?>
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <strong><?php echo htmlspecialchars($proposal['nama_dosen']); ?></strong>
                                                <div class="small text-muted">NIDN: <?php echo $proposal['nidn']; ?></div>
                                            </div>
                                            <i class="bi bi-person-badge display-5 text-primary"></i>
                                        </div>
                                        <?php else: ?>
                                        <div class="alert alert-warning mb-0">
                                            <i class="bi bi-info-circle"></i> Belum ada dosen pembimbing yang ditetapkan
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <h6>Detail Dokumen</h6>
                                        <table class="table table-sm">
                                            <tr>
                                                <td>Tanggal Upload:</td>
                                                <td><?php echo date('d/m/Y', strtotime($proposal['tanggal_upload'])); ?></td>
                                            </tr>
                                            <tr>
                                                <td>Terakhir Diupdate:</td>
                                                <td>
                                                    <?php 
                                                    if ($proposal['tanggal_acc']) {
                                                        echo date('d/m/Y', strtotime($proposal['tanggal_acc']));
                                                    } else {
                                                        echo date('d/m/Y', strtotime($proposal['tanggal_upload']));
                                                    }
                                                    ?>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>File:</td>
                                                <td>
                                                    <?php if ($proposal['file_path']): ?>
                                                    <a href="<?php echo BASE_URL; ?>download.php?file=<?php echo urlencode($proposal['file_path']); ?>&type=<?php echo $proposal['jenis']; ?>" 
                                                       class="btn btn-sm btn-outline-primary">
                                                        <i class="bi bi-download me-1"></i>Download
                                                    </a>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Status History -->
                <div class="row">
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">Riwayat Status & Komentar</h5>
                            </div>
                            <div class="card-body">
                                <?php if (isset($proposal['status_history']) && count($proposal['status_history']) > 0): ?>
                                <div class="timeline">
                                    <?php foreach ($proposal['status_history'] as $history): 
                                        $statusClass = $history['status'] == 'acc' ? 'text-success' : 
                                                     ($history['status'] == 'revisi' ? 'text-danger' : 'text-warning');
                                    ?>
                                    <div class="timeline-item">
                                        <div class="timeline-marker"></div>
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h6 class="mb-1 <?php echo $statusClass; ?>">
                                                    <i class="bi <?php echo $history['status'] == 'acc' ? 'bi-check-circle' : 'bi-exclamation-circle'; ?> me-1"></i>
                                                    Status: <?php echo strtoupper($history['status']); ?>
                                                </h6>
                                                <div class="small text-muted">
                                                    Oleh: <?php echo htmlspecialchars($history['nama_dosen']); ?>
                                                </div>
                                            </div>
                                            <div class="text-muted small">
                                                <?php echo date('d/m/Y H:i', strtotime($history['tanggal'])); ?>
                                            </div>
                                        </div>
                                        
                                        <?php if ($history['komentar']): ?>
                                        <div class="comment-bubble mt-2">
                                            <div class="small text-muted mb-1">Komentar Dosen:</div>
                                            <?php echo nl2br(htmlspecialchars($history['komentar'])); ?>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                                <?php else: ?>
                                <div class="alert alert-info text-center">
                                    <i class="bi bi-info-circle"></i>
                                    Belum ada riwayat status
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Quick Actions -->
                    <div class="col-lg-4">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">Aksi Cepat</h5>
                            </div>
                            <div class="card-body">
                                <div class="list-group">
                                    <button class="list-group-item list-group-item-action" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#updateModal">
                                        <i class="bi bi-arrow-clockwise me-2"></i>Update Dokumen
                                    </button>
                                    <a href="<?php echo BASE_URL; ?>download.php?file=<?php echo urlencode($proposal['file_path']); ?>&type=<?php echo $proposal['jenis']; ?>" 
                                       class="list-group-item list-group-item-action">
                                        <i class="bi bi-download me-2"></i>Download Dokumen
                                    </a>
                                    <a href="bimbingan.php?id=<?php echo $proposalId; ?>" 
                                       class="list-group-item list-group-item-action">
                                        <i class="bi bi-chat-left-text me-2"></i>Lihat Bimbingan
                                    </a>
                                    <?php if ($proposal['status'] == 'revisi'): ?>
                                    <button class="list-group-item list-group-item-action text-danger"
                                            data-bs-toggle="modal" 
                                            data-bs-target="#updateModal">
                                        <i class="bi bi-exclamation-triangle me-2"></i>Butuh Revisi!
                                    </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Document Preview -->
                        <?php if ($proposal['file_path']): ?>
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">Preview Dokumen</h5>
                            </div>
                            <div class="card-body">
                                <div class="file-preview">
                                    <?php
                                    $fileExtension = strtolower(pathinfo($proposal['file_path'], PATHINFO_EXTENSION));
                                    $iconClass = '';
                                    $iconColor = '';
                                    
                                    if ($fileExtension == 'pdf') {
                                        $iconClass = 'bi-file-earmark-pdf';
                                        $iconColor = 'text-danger';
                                    } elseif ($fileExtension == 'doc' || $fileExtension == 'docx') {
                                        $iconClass = 'bi-file-earmark-word';
                                        $iconColor = 'text-primary';
                                    } else {
                                        $iconClass = 'bi-file-earmark-text';
                                        $iconColor = 'text-secondary';
                                    }
                                    ?>
                                    <i class="bi <?php echo $iconClass; ?> display-3 <?php echo $iconColor; ?> mb-3"></i>
                                    <h6><?php echo $proposal['file_path']; ?></h6>
                                    <p class="small text-muted mb-0">
                                        <?php
                                        $filePath = dirname(__DIR__) . '/../uploads/' . $proposal['jenis'] . '/' . $proposal['file_path'];
                                        if (file_exists($filePath)) {
                                            $fileSize = filesize($filePath) / 1024;
                                            echo number_format($fileSize, 2) . ' KB';
                                        }
                                        ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Update Modal -->
    <div class="modal fade" id="updateModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Update Dokumen</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="update">
                        
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            Update dokumen akan mengubah status menjadi "pending" dan memerlukan review ulang dari dosen pembimbing.
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Judul <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="judul" required
                                   value="<?php echo htmlspecialchars($proposal['judul']); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Abstrak <span class="text-danger">*</span></label>
                            <textarea class="form-control" name="abstrak" rows="5" required><?php echo htmlspecialchars($proposal['abstrak']); ?></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">File Dokumen</label>
                            <div class="input-group">
                                <input type="file" class="form-control" name="file" 
                                       accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                                       id="updateFileInput">
                                <button type="button" class="btn btn-outline-secondary" onclick="document.getElementById('updateFileInput').value=''">
                                    Clear
                                </button>
                            </div>
                            <div class="form-text">
                                Kosongkan jika tidak ingin mengubah file. Format: PDF atau DOC/DOCX (maks. 10MB)
                            </div>
                            <div class="mt-2" id="updateFileInfo">
                                <div class="alert alert-light">
                                    <i class="bi bi-info-circle me-2"></i>
                                    File saat ini: <strong><?php echo $proposal['file_path']; ?></strong>
                                </div>
                            </div>
                        </div>
                        
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <strong>Catatan:</strong> Pastikan perubahan sudah sesuai dengan saran dosen sebelum mengupdate.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Update Dokumen</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // File input preview for update
        document.getElementById('updateFileInput').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const fileInfo = document.getElementById('updateFileInfo');
            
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
                    fileInfo.innerHTML = '<div class="alert alert-danger">Format file tidak valid</div>';
                    return;
                }
                
                // Validate file size
                if (file.size > 10 * 1024 * 1024) {
                    alert('Ukuran file maksimal 10MB!');
                    this.value = '';
                    fileInfo.innerHTML = '<div class="alert alert-danger">File terlalu besar (maks. 10MB)</div>';
                    return;
                }
                
                fileInfo.innerHTML = `
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle me-2"></i>
                        File baru: <strong>${fileName}</strong> (${fileSize} MB)
                    </div>
                `;
            } else {
                fileInfo.innerHTML = `
                    <div class="alert alert-light">
                        <i class="bi bi-info-circle me-2"></i>
                        File saat ini: <strong><?php echo $proposal['file_path']; ?></strong>
                    </div>
                `;
            }
        });
        
        // Auto-refresh status every 30 seconds
        setInterval(() => {
            // Check if modal is not open
            if (!document.querySelector('.modal.show')) {
                window.location.reload();
            }
        }, 30000);
        
        // Print functionality
        function printStatus() {
            const printContent = `
                <html>
                <head>
                    <title>Status Dokumen - <?php echo htmlspecialchars($proposal['judul']); ?></title>
                    <style>
                        body { font-family: Arial, sans-serif; margin: 20px; }
                        .header { text-align: center; margin-bottom: 30px; }
                        .info-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
                        .info-table th, .info-table td { border: 1px solid #ddd; padding: 8px; }
                        .info-table th { background-color: #f2f2f2; text-align: left; }
                        .status-badge { padding: 5px 10px; border-radius: 3px; font-weight: bold; }
                        .comment-box { background: #f9f9f9; padding: 10px; margin: 10px 0; border-left: 3px solid #ccc; }
                    </style>
                </head>
                <body>
                    <div class="header">
                        <h2>ITBI Monitoring System</h2>
                        <h3>Status Dokumen Mahasiswa</h3>
                        <hr>
                    </div>
                    
                    <h4>Informasi Dokumen</h4>
                    <table class="info-table">
                        <tr>
                            <th width="30%">Judul</th>
                            <td><?php echo htmlspecialchars($proposal['judul']); ?></td>
                        </tr>
                        <tr>
                            <th>Jenis</th>
                            <td><?php echo ucfirst($proposal['jenis']); ?></td>
                        </tr>
                        <tr>
                            <th>Mahasiswa</th>
                            <td><?php echo htmlspecialchars($proposal['nama_mahasiswa']); ?> (NIM: <?php echo $proposal['nim']; ?>)</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                <?php
                                $statusClass = $proposal['status'] == 'acc' ? 'background-color: #d4edda; color: #155724;' : 
                                             ($proposal['status'] == 'revisi' ? 'background-color: #f8d7da; color: #721c24;' : 
                                             'background-color: #fff3cd; color: #856404;');
                                ?>
                                <span class="status-badge" style="${statusClass}">
                                    <?php echo strtoupper($proposal['status']); ?>
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Dosen Pembimbing</th>
                            <td><?php echo $proposal['nama_dosen'] ? htmlspecialchars($proposal['nama_dosen']) : 'Belum ditetapkan'; ?></td>
                        </tr>
                        <tr>
                            <th>Tanggal Upload</th>
                            <td><?php echo date('d/m/Y', strtotime($proposal['tanggal_upload'])); ?></td>
                        </tr>
                    </table>
                    
                    <?php if (isset($proposal['status_history']) && count($proposal['status_history']) > 0): ?>
                    <h4>Riwayat Status</h4>
                    <?php foreach ($proposal['status_history'] as $history): ?>
                    <div style="margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 10px;">
                        <strong>Status: <?php echo strtoupper($history['status']); ?></strong>
                        <div style="font-size: 0.9em; color: #666;">
                            Oleh: <?php echo htmlspecialchars($history['nama_dosen']); ?> | 
                            Tanggal: <?php echo date('d/m/Y H:i', strtotime($history['tanggal'])); ?>
                        </div>
                        <?php if ($history['komentar']): ?>
                        <div class="comment-box">
                            <strong>Komentar:</strong><br>
                            <?php echo nl2br(htmlspecialchars($history['komentar'])); ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
                    
                    <div style="margin-top: 30px; font-size: 0.9em; color: #666; text-align: center;">
                        Dicetak pada: <?php echo date('d/m/Y H:i'); ?><br>
                        ITBI Monitoring System - <?php echo date('Y'); ?>
                    </div>
                </body>
                </html>
            `;
            
            const printWindow = window.open('', '_blank');
            printWindow.document.write(printContent);
            printWindow.document.close();
            printWindow.print();
        }
    </script>
</body>
</html>