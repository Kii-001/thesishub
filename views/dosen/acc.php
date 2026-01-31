<?php
require_once '../../config/config.php';
requireLogin();

if ($_SESSION['role'] != 'dosen') {
    header("Location: " . BASE_URL);
    exit();
}

require_once '../../controllers/DosenController.php';
$dosenController = new DosenController();

// Get proposal ID from URL
$proposalId = $_GET['id'] ?? 0;

// Get proposal details
require_once '../../models/ProposalModel.php';
$proposalModel = new ProposalModel();
$proposal = $proposalModel->getProposalById($proposalId);

// Check if dosen is the pembimbing
if (!$proposal || $proposal['nidn'] != $_SESSION['nidn']) {
    header("Location: bimbingan.php");
    exit();
}

// Get dosen ID
require_once '../../models/DosenModel.php';
$dosenModel = new DosenModel();
$dosen = $dosenModel->getDosenByNIDN($_SESSION['nidn']);

// Handle ACC/Revisi action
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    if (in_array($action, ['acc', 'revisi'])) {
        $status = $action;
        $komentar = $_POST['komentar'] ?? '';
        
        if ($dosenController->updateStatusProposal($proposalId, $status, $komentar, $dosen['id'])) {
            $success = "Status berhasil diperbarui menjadi " . strtoupper($status);
            // Refresh proposal data
            $proposal = $proposalModel->getProposalById($proposalId);
        } else {
            $error = "Gagal memperbarui status";
        }
    }
}

// Get status history
$query = "SELECT sa.*, d.nama as nama_dosen,
                 DATE_FORMAT(sa.tanggal, '%d/%m/%Y %H:%i') as tanggal_format
          FROM status_acc sa
          JOIN dosen d ON sa.dosen_id = d.id
          WHERE sa.proposal_skripsi_id = :proposal_id
          ORDER BY sa.tanggal DESC";

$database = new Database();
$conn = $database->getConnection();
$stmt = $conn->prepare($query);
$stmt->bindParam(':proposal_id', $proposalId);
$stmt->execute();
$statusHistory = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ACC Proposal/Skripsi - Dosen Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/dashboard.css">
    <style>
        .status-timeline {
            position: relative;
            padding-left: 40px;
            margin: 30px 0;
        }
        
        .status-item {
            position: relative;
            margin-bottom: 25px;
            padding-bottom: 25px;
            border-left: 2px solid #e9ecef;
            padding-left: 20px;
        }
        
        .status-item:last-child {
            border-left: 2px solid transparent;
        }
        
        .status-icon {
            position: absolute;
            left: -40px;
            top: 0;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 14px;
        }
        
        .status-acc .status-icon {
            background: #28a745;
        }
        
        .status-revisi .status-icon {
            background: #dc3545;
        }
        
        .status-pending .status-icon {
            background: #ffc107;
        }
        
        .document-preview {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
            border: 1px solid #dee2e6;
        }
        
        .action-buttons .btn {
            min-width: 150px;
            padding: 12px 20px;
            font-weight: bold;
        }
        
        .comment-box {
            border-radius: 8px;
            border: 1px solid #dee2e6;
            padding: 15px;
            margin-top: 10px;
        }
        
        .comment-header {
            font-size: 0.85rem;
            color: #6c757d;
            margin-bottom: 5px;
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
                        <h4 class="mb-0">Review & ACC Dokumen</h4>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item"><a href="bimbingan.php">Bimbingan</a></li>
                                <li class="breadcrumb-item active">ACC Dokumen</li>
                            </ol>
                        </nav>
                    </div>
                    <a href="bimbingan.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Kembali
                    </a>
                </div>
                
                <!-- Alerts -->
                <?php if (isset($success)): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php echo $success; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>
                
                <?php if (isset($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo $error; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>
                
                <!-- Document Information -->
                <div class="row">
                    <div class="col-lg-8">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">Informasi Dokumen</h5>
                            </div>
                            <div class="card-body">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="30%">Judul</th>
                                        <td><?php echo htmlspecialchars($proposal['judul']); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Jenis</th>
                                        <td>
                                            <span class="badge <?php echo $proposal['jenis'] == 'proposal' ? 'bg-primary' : 'bg-success'; ?>">
                                                <?php echo ucfirst($proposal['jenis']); ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Mahasiswa</th>
                                        <td>
                                            <?php echo htmlspecialchars($proposal['nama_mahasiswa']); ?>
                                            <div class="small text-muted">NIM: <?php echo $proposal['nim']; ?></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Program Studi</th>
                                        <td><?php echo htmlspecialchars($proposal['program_studi']); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Status Saat Ini</th>
                                        <td>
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
                                            <div class="small text-muted mt-1">
                                                Tanggal ACC: <?php echo date('d/m/Y', strtotime($proposal['tanggal_acc'])); ?>
                                            </div>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                </table>
                                
                                <div class="mt-4">
                                    <h6>Abstrak</h6>
                                    <div class="border p-3 rounded bg-light">
                                        <?php echo nl2br(htmlspecialchars($proposal['abstrak'])); ?>
                                    </div>
                                </div>
                                
                                <?php if ($proposal['file_path']): ?>
                                <div class="mt-4">
                                    <h6>File Dokumen</h6>
                                    <div class="d-flex align-items-center p-3 border rounded">
                                        <i class="bi bi-file-earmark-text display-5 text-primary me-3"></i>
                                        <div>
                                            <strong><?php echo $proposal['file_path']; ?></strong>
                                            <div class="small text-muted">
                                                <?php
                                                $filePath = dirname(__DIR__) . '/../uploads/' . $proposal['jenis'] . '/' . $proposal['file_path'];
                                                if (file_exists($filePath)) {
                                                    $fileSize = filesize($filePath) / 1024;
                                                    echo number_format($fileSize, 2) . ' KB';
                                                }
                                                ?>
                                            </div>
                                        </div>
                                        <a href="<?php echo BASE_URL; ?>download.php?file=<?php echo urlencode($proposal['file_path']); ?>&type=<?php echo $proposal['jenis']; ?>" 
                                           class="btn btn-sm btn-outline-primary ms-auto">
                                            <i class="bi bi-download me-1"></i>Download
                                        </a>
                                    </div>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <!-- Status History -->
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">Riwayat Status</h5>
                            </div>
                            <div class="card-body">
                                <?php if (count($statusHistory) > 0): ?>
                                <div class="status-timeline">
                                    <?php foreach ($statusHistory as $history): 
                                        $statusClass = 'status-' . $history['status'];
                                        $iconClass = $history['status'] == 'acc' ? 'bi-check-circle' : 
                                                    ($history['status'] == 'revisi' ? 'bi-exclamation-circle' : 'bi-clock');
                                    ?>
                                    <div class="status-item <?php echo $statusClass; ?>">
                                        <div class="status-icon">
                                            <i class="bi <?php echo $iconClass; ?>"></i>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <h6 class="mb-1">Status: <?php echo strtoupper($history['status']); ?></h6>
                                                <div class="small text-muted">
                                                    Oleh: <?php echo htmlspecialchars($history['nama_dosen']); ?>
                                                </div>
                                            </div>
                                            <div class="text-muted small">
                                                <?php echo $history['tanggal_format']; ?>
                                            </div>
                                        </div>
                                        <?php if ($history['komentar']): ?>
                                        <div class="comment-box mt-2">
                                            <div class="comment-header">
                                                <i class="bi bi-chat-left-text me-1"></i>Komentar:
                                            </div>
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
                    
                    <!-- Action Panel -->
                    <div class="col-lg-4">
                        <div class="card mb-4">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">Tindakan</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST" action="">
                                    <div class="mb-3">
                                        <label class="form-label">Status <span class="text-danger">*</span></label>
                                        <div class="d-grid gap-2 action-buttons">
                                            <button type="submit" name="action" value="acc" 
                                                    class="btn btn-success btn-lg">
                                                <i class="bi bi-check-circle me-2"></i>ACC
                                            </button>
                                            <button type="submit" name="action" value="revisi"
                                                    class="btn btn-danger btn-lg">
                                                <i class="bi bi-exclamation-circle me-2"></i>REVISI
                                            </button>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Komentar / Catatan</label>
                                        <textarea class="form-control" name="komentar" rows="6"
                                                  placeholder="Berikan komentar, saran, atau alasan ACC/Revisi..."></textarea>
                                        <div class="form-text">
                                            Komentar akan dikirim ke mahasiswa dan tercatat dalam riwayat
                                        </div>
                                    </div>
                                    
                                    <div class="alert alert-warning">
                                        <i class="bi bi-exclamation-triangle me-2"></i>
                                        <strong>Perhatian:</strong> Pastikan dokumen sudah sesuai sebelum memberikan ACC.
                                    </div>
                                </form>
                            </div>
                        </div>
                        
                        <!-- Quick Actions -->
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">Aksi Cepat</h5>
                            </div>
                            <div class="card-body">
                                <div class="list-group">
                                    <a href="bimbingan.php" class="list-group-item list-group-item-action">
                                        <i class="bi bi-journal-text me-2"></i>Tambah Catatan Bimbingan
                                    </a>
                                    <button class="list-group-item list-group-item-action"
                                            onclick="printDocument()">
                                        <i class="bi bi-printer me-2"></i>Cetak Halaman
                                    </button>
                                    <a href="mailto:<?php echo $proposal['nim']; ?>@student.itbi.ac.id" 
                                       class="list-group-item list-group-item-action">
                                        <i class="bi bi-envelope me-2"></i>Kirim Email ke Mahasiswa
                                    </a>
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
    <script>
        function printDocument() {
            window.print();
        }
        
        // Auto-save comment draft
        const commentTextarea = document.querySelector('textarea[name="komentar"]');
        if (commentTextarea) {
            const storageKey = 'draft_comment_<?php echo $proposalId; ?>';
            
            // Load draft from localStorage
            const savedDraft = localStorage.getItem(storageKey);
            if (savedDraft) {
                commentTextarea.value = savedDraft;
            }
            
            // Save draft on input
            commentTextarea.addEventListener('input', function() {
                localStorage.setItem(storageKey, this.value);
            });
            
            // Clear draft on form submit
            const form = commentTextarea.closest('form');
            form.addEventListener('submit', function() {
                localStorage.removeItem(storageKey);
            });
        }
        
        // Confirm before ACC/Revisi
        const actionButtons = document.querySelectorAll('button[name="action"]');
        actionButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                const action = this.value;
                const actionText = action === 'acc' ? 'ACC' : 'Revisi';
                
                if (!confirm(`Apakah Anda yakin ingin memberikan ${actionText} untuk dokumen ini?`)) {
                    e.preventDefault();
                }
            });
        });
    </script>
</body>
</html>