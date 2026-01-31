<?php
require_once '../../config/config.php';
requireLogin();

if ($_SESSION['role'] != 'dosen') {
    header("Location: " . BASE_URL);
    exit();
}

require_once '../../controllers/DosenController.php';
$dosenController = new DosenController();

// Get data
$proposals = $dosenController->getProposalsByDosen($_SESSION['nidn']);

// Handle bimbingan action
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action == 'add_bimbingan') {
        $data = [
            'proposal_id' => $_POST['proposal_id'],
            'dosen_id' => $_POST['dosen_id'],
            'tanggal' => $_POST['tanggal'],
            'materi' => $_POST['materi'],
            'catatan' => $_POST['catatan'],
            'progress' => $_POST['progress']
        ];
        
        if ($dosenController->addBimbingan($data)) {
            $success = 'Catatan bimbingan berhasil disimpan';
        } else {
            $error = 'Gagal menyimpan catatan bimbingan';
        }
    }
}

// Get dosen ID
require_once '../../models/DosenModel.php';
$dosenModel = new DosenModel();
$dosen = $dosenModel->getDosenByNIDN($_SESSION['nidn']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bimbingan Mahasiswa - Dosen Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/dashboard.css">
    <style>
        .progress-container {
            position: relative;
            margin: 20px 0;
        }
        
        .progress-labels {
            display: flex;
            justify-content: space-between;
            margin-top: 5px;
            font-size: 0.8rem;
            color: #6c757d;
        }
        
        .timeline {
            position: relative;
            padding-left: 30px;
            margin: 20px 0;
        }
        
        .timeline-item {
            position: relative;
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid #e9ecef;
        }
        
        .timeline-item:last-child {
            border-bottom: none;
        }
        
        .timeline-marker {
            position: absolute;
            left: -30px;
            top: 0;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: var(--firebrick);
            border: 3px solid white;
            box-shadow: 0 0 0 3px var(--firebrick);
        }
        
        .timeline-date {
            font-size: 0.85rem;
            color: var(--dark-red);
            font-weight: bold;
        }
        
        .materi-card {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-top: 10px;
            border-left: 4px solid var(--firebrick);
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
                    <h4 class="mb-0">Bimbingan Mahasiswa</h4>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addBimbinganModal">
                        <i class="bi bi-plus-circle me-2"></i>Tambah Bimbingan
                    </button>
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
                
                <!-- Mahasiswa List -->
                <div class="row">
                    <?php foreach ($proposals as $proposal): 
                        // Calculate progress
                        $progress = 0;
                        $lastBimbingan = '';
                        
                        // Get bimbingan history
                        $query = "SELECT * FROM bimbingan 
                                 WHERE proposal_skripsi_id = :proposal_id 
                                 ORDER BY tanggal_bimbingan DESC LIMIT 1";
                        try {
                            $database = new Database();
                            $conn = $database->getConnection();
                            $stmt = $conn->prepare($query);
                            $stmt->bindParam(':proposal_id', $proposal['id']);
                            $stmt->execute();
                            $lastBimbinganData = $stmt->fetch(PDO::FETCH_ASSOC);
                            
                            if ($lastBimbinganData) {
                                $progress = $lastBimbinganData['progress'];
                                $lastBimbingan = date('d/m/Y', strtotime($lastBimbinganData['tanggal_bimbingan']));
                            }
                        } catch (Exception $e) {
                            // Do nothing
                        }
                        
                        $statusClass = '';
                        $status = $proposal['status_terakhir'] ?? $proposal['status'];
                        if ($status == 'acc') {
                            $statusClass = 'success';
                        } elseif ($status == 'revisi') {
                            $statusClass = 'danger';
                        } else {
                            $statusClass = 'warning';
                        }
                    ?>
                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <h5 class="card-title mb-1"><?php echo htmlspecialchars($proposal['nama_mahasiswa']); ?></h5>
                                        <p class="text-muted small mb-2">NIM: <?php echo $proposal['nim']; ?></p>
                                    </div>
                                    <div>
                                        <span class="badge bg-<?php echo $statusClass; ?>">
                                            <?php echo strtoupper($status); ?>
                                        </span>
                                    </div>
                                </div>
                                
                                <h6 class="mb-2"><?php echo htmlspecialchars($proposal['judul']); ?></h6>
                                <p class="small text-muted">
                                    <?php echo htmlspecialchars(substr($proposal['abstrak'], 0, 100)); ?>...
                                </p>
                                
                                <div class="progress-container">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="small">Progress</span>
                                        <span class="small"><?php echo $progress; ?>%</span>
                                    </div>
                                    <div class="progress" style="height: 10px;">
                                        <div class="progress-bar bg-<?php echo $progress >= 80 ? 'success' : ($progress >= 50 ? 'warning' : 'danger'); ?>" 
                                             role="progressbar" 
                                             style="width: <?php echo $progress; ?>%">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mt-3">
                                    <?php if ($lastBimbingan): ?>
                                    <p class="small text-muted mb-2">
                                        <i class="bi bi-calendar me-1"></i>
                                        Bimbingan terakhir: <?php echo $lastBimbingan; ?>
                                    </p>
                                    <?php endif; ?>
                                    
                                    <div class="btn-group w-100">
                                        <button class="btn btn-sm btn-outline-primary" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#viewBimbinganModal"
                                                data-proposal-id="<?php echo $proposal['id']; ?>"
                                                data-mahasiswa="<?php echo htmlspecialchars($proposal['nama_mahasiswa']); ?>"
                                                data-judul="<?php echo htmlspecialchars($proposal['judul']); ?>">
                                            <i class="bi bi-eye"></i> Riwayat
                                        </button>
                                        <button class="btn btn-sm btn-outline-success"
                                                data-bs-toggle="modal" 
                                                data-bs-target="#addBimbinganModal"
                                                data-proposal-id="<?php echo $proposal['id']; ?>"
                                                data-dosen-id="<?php echo $dosen['id']; ?>"
                                                data-mahasiswa="<?php echo htmlspecialchars($proposal['nama_mahasiswa']); ?>"
                                                data-judul="<?php echo htmlspecialchars($proposal['judul']); ?>">
                                            <i class="bi bi-plus"></i> Bimbingan
                                        </button>
                                        <button class="btn btn-sm btn-outline-info"
                                                onclick="window.location.href='acc.php?id=<?php echo $proposal['id']; ?>'">
                                            <i class="bi bi-check-circle"></i> Status
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    
                    <?php if (count($proposals) == 0): ?>
                    <div class="col-12">
                        <div class="alert alert-info text-center">
                            <i class="bi bi-info-circle display-4 mb-3"></i>
                            <h5>Belum ada mahasiswa bimbingan</h5>
                            <p class="mb-0">Mahasiswa akan muncul setelah Anda ditetapkan sebagai dosen pembimbing</p>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Add Bimbingan Modal -->
    <div class="modal fade" id="addBimbinganModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Bimbingan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="add_bimbingan">
                        <input type="hidden" name="proposal_id" id="bimbinganProposalId">
                        <input type="hidden" name="dosen_id" id="bimbinganDosenId">
                        
                        <div class="alert alert-info" id="bimbinganInfo">
                            <!-- Info akan diisi via JavaScript -->
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Tanggal Bimbingan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control datepicker" name="tanggal" required
                                   placeholder="Pilih tanggal">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Materi Pembahasan <span class="text-danger">*</span></label>
                            <textarea class="form-control" name="materi" rows="3" required
                                      placeholder="Deskripsikan materi yang dibahas"></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Catatan & Saran</label>
                            <textarea class="form-control" name="catatan" rows="3"
                                      placeholder="Berikan catatan atau saran untuk mahasiswa"></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Progress <span class="text-danger">*</span></label>
                            <input type="range" class="form-range" name="progress" min="0" max="100" step="5"
                                   value="0" oninput="document.getElementById('progressValue').innerText = this.value + '%'">
                            <div class="d-flex justify-content-between">
                                <small>0%</small>
                                <strong id="progressValue">0%</strong>
                                <small>100%</small>
                            </div>
                            <div class="progress-labels mt-1">
                                <span>Mulai</span>
                                <span>50%</span>
                                <span>Selesai</span>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Bimbingan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- View Bimbingan History Modal -->
    <div class="modal fade" id="viewBimbinganModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Riwayat Bimbingan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="bimbinganHistoryContent">
                        <!-- Content will be loaded via AJAX -->
                        <div class="text-center py-4">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-2">Memuat data...</p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
    <script>
        // Initialize datepicker
        flatpickr('.datepicker', {
            dateFormat: 'Y-m-d',
            locale: 'id',
            maxDate: 'today'
        });
        
        // Add Bimbingan Modal Handler
        const addBimbinganModal = document.getElementById('addBimbinganModal');
        if (addBimbinganModal) {
            addBimbinganModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const proposalId = button.getAttribute('data-proposal-id');
                const dosenId = button.getAttribute('data-dosen-id');
                const mahasiswa = button.getAttribute('data-mahasiswa');
                const judul = button.getAttribute('data-judul');
                
                document.getElementById('bimbinganProposalId').value = proposalId;
                document.getElementById('bimbinganDosenId').value = dosenId;
                
                const infoDiv = document.getElementById('bimbinganInfo');
                infoDiv.innerHTML = `
                    <strong>Mahasiswa:</strong> ${mahasiswa}<br>
                    <strong>Judul:</strong> ${judul}
                `;
                
                // Reset form
                const form = addBimbinganModal.querySelector('form');
                form.reset();
                document.getElementById('progressValue').innerText = '0%';
            });
        }
        
        // View Bimbingan Modal Handler
        const viewBimbinganModal = document.getElementById('viewBimbinganModal');
        if (viewBimbinganModal) {
            viewBimbinganModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const proposalId = button.getAttribute('data-proposal-id');
                const mahasiswa = button.getAttribute('data-mahasiswa');
                const judul = button.getAttribute('data-judul');
                
                // Update modal title
                const modalTitle = viewBimbinganModal.querySelector('.modal-title');
                modalTitle.textContent = `Riwayat Bimbingan - ${mahasiswa}`;
                
                // Load bimbingan history via AJAX
                loadBimbinganHistory(proposalId, mahasiswa, judul);
            });
        }
        
        function loadBimbinganHistory(proposalId, mahasiswa, judul) {
            $.ajax({
                url: '<?php echo BASE_URL; ?>ajax/get_bimbingan_history.php',
                type: 'GET',
                dataType: 'json',
                data: { proposal_id: proposalId },
                success: function(response) {
                    let html = `
                        <div class="mb-4">
                            <h6>${judul}</h6>
                            <p class="text-muted small">Mahasiswa: ${mahasiswa}</p>
                        </div>
                    `;
                    
                    if (response && response.length > 0) {
                        html += '<div class="timeline">';
                        
                        response.forEach(function(item, index) {
                            const progressClass = item.progress >= 80 ? 'success' : 
                                                 (item.progress >= 50 ? 'warning' : 'danger');
                            
                            html += `
                                <div class="timeline-item">
                                    <div class="timeline-marker"></div>
                                    <div class="timeline-date">
                                        ${item.tanggal_bimbingan}
                                    </div>
                                    <h6>${item.materi}</h6>
                                    ${item.catatan ? `<div class="materi-card">${item.catatan}</div>` : ''}
                                    <div class="mt-2 d-flex justify-content-between align-items-center">
                                        <div class="progress" style="width: 200px; height: 8px;">
                                            <div class="progress-bar bg-${progressClass}" 
                                                 style="width: ${item.progress}%">
                                            </div>
                                        </div>
                                        <span class="badge bg-${progressClass}">${item.progress}%</span>
                                    </div>
                                </div>
                            `;
                        });
                        
                        html += '</div>';
                    } else {
                        html += `
                            <div class="alert alert-info text-center">
                                <i class="bi bi-info-circle"></i>
                                Belum ada riwayat bimbingan
                            </div>
                        `;
                    }
                    
                    $('#bimbinganHistoryContent').html(html);
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', status, error, xhr);
                    $('#bimbinganHistoryContent').html(`
                        <div class="alert alert-danger text-center">
                            <i class="bi bi-exclamation-triangle"></i>
                            Gagal memuat data bimbingan: ${error}
                        </div>
                    `);
                }
            });
        }
    </script>
</body>
</html>s