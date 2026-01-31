<?php
require_once '../../config/config.php';
requireLogin();

if ($_SESSION['role'] != 'admin') {
    header("Location: " . BASE_URL);
    exit();
}

require_once '../../controllers/AdminController.php';
$adminController = new AdminController();

// Handle actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'delete':
            $result = $adminController->deleteProposal($_POST['id']);
            if ($result['success']) {
                $success = $result['message'];
            } else {
                $error = $result['message'];
            }
            break;
            
        case 'assign_dosen':
            $result = $adminController->assignDosenPembimbing($_POST['proposal_id'], $_POST['dosen_id']);
            if ($result['success']) {
                $success = $result['message'];
            } else {
                $error = $result['message'];
            }
            break;
    }
}

// Get filters
$jenis = $_GET['jenis'] ?? '';
$status = $_GET['status'] ?? '';

// Get data
$proposals = $adminController->getProposals($jenis);
$dosenList = $adminController->getDosen();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proposal & Skripsi - Admin Panel</title>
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

        /* Page Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .page-header h4 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--dark-gray);
            margin: 0;
        }

        .btn-group {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .btn-outline-primary,
        .btn-outline-success,
        .btn-outline-secondary {
            font-weight: 600;
            transition: var(--transition);
            border-radius: 8px;
        }

        .btn-outline-primary {
            color: var(--firebrick);
            border-color: var(--firebrick);
        }

        .btn-outline-primary:hover,
        .btn-outline-primary.active {
            background: var(--firebrick);
            border-color: var(--firebrick);
            color: white;
        }

        .btn-outline-success {
            color: #28a745;
            border-color: #28a745;
        }

        .btn-outline-success:hover,
        .btn-outline-success.active {
            background: #28a745;
            border-color: #28a745;
            color: white;
        }

        .btn-outline-secondary {
            color: #6c757d;
            border-color: #6c757d;
        }

        .btn-outline-secondary:hover {
            background: #6c757d;
            border-color: #6c757d;
            color: white;
        }

        /* Filter Card */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            transition: var(--transition);
            margin-bottom: 1.5rem;
        }

        .card-body {
            padding: 1.5rem;
        }

        .form-label {
            font-weight: 600;
            color: var(--dark-gray);
            margin-bottom: 0.75rem;
            font-size: 0.95rem;
        }

        .form-control,
        .form-select {
            border: 1px solid var(--medium-gray);
            border-radius: 8px;
            padding: 0.75rem 1rem;
            font-size: 0.95rem;
            transition: var(--transition);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--firebrick);
            box-shadow: 0 0 0 3px var(--accent-light);
            outline: none;
        }

        .btn-primary {
            background: var(--primary-gradient);
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            transition: var(--transition);
            font-size: 0.95rem;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--dark-red) 0%, var(--maroon) 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(178, 34, 34, 0.25);
            color: white;
        }

        /* Data Table */
        .data-table {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            margin-bottom: 2rem;
        }

        .table-header {
            background: var(--primary-gradient);
            color: white;
            padding: 1.25rem 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .table-header h5 {
            margin: 0;
            font-size: 1.1rem;
            font-weight: 600;
        }

        .table-header .input-group {
            max-width: 300px;
        }

        .table-body {
            overflow-x: auto;
        }

        .table {
            margin-bottom: 0;
            font-size: 0.95rem;
        }

        .table thead th {
            background: var(--medium-gray);
            color: var(--dark-gray);
            border: none;
            font-weight: 600;
            padding: 1rem;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .table tbody td {
            padding: 1rem;
            border-color: var(--medium-gray);
            vertical-align: middle;
        }

        .table tbody tr {
            transition: var(--transition);
        }

        .table tbody tr:hover {
            background: var(--light-gray);
        }

        /* Badges */
        .badge {
            padding: 0.5rem 0.85rem;
            font-weight: 600;
            border-radius: 6px;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }

        .badge.bg-primary {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%) !important;
        }

        .badge.bg-success {
            background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%) !important;
        }

        .badge.bg-warning {
            background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%) !important;
            color: white;
        }

        .badge.bg-danger {
            background: linear-gradient(135deg, var(--firebrick) 0%, var(--dark-red) 100%) !important;
        }

        /* Buttons */
        .btn-sm {
            padding: 0.5rem 0.75rem;
            font-size: 0.85rem;
            border-radius: 6px;
            transition: var(--transition);
        }

        .btn-info {
            background: #17a2b8;
            border: none;
            font-weight: 600;
        }

        .btn-info:hover {
            background: #138496;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(23, 162, 184, 0.3);
        }

        .btn-danger {
            background: var(--firebrick);
            border: none;
            font-weight: 600;
        }

        .btn-danger:hover {
            background: var(--dark-red);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(178, 34, 34, 0.3);
        }

        /* Alerts */
        .alert {
            border-radius: 8px;
            border: none;
            font-size: 0.95rem;
            margin-bottom: 1.5rem;
        }

        .alert-success {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            color: #155724;
        }

        .alert-danger {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            color: #721c24;
        }

        .alert-info {
            background: linear-gradient(135deg, #d1ecf1 0%, #bee5eb 100%);
            color: #0c5460;
        }

        /* Modals */
        .modal-content {
            border: none;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
        }

        .modal-header {
            background: var(--primary-gradient);
            color: white;
            border: none;
            border-radius: 12px 12px 0 0;
            padding: 1.5rem;
        }

        .modal-header h5 {
            font-size: 1.2rem;
            font-weight: 700;
            margin: 0;
        }

        .modal-header .btn-close {
            filter: brightness(0) invert(1);
        }

        .modal-body {
            padding: 1.5rem;
            font-size: 0.95rem;
        }

        .modal-footer {
            padding: 1.5rem;
            border-top: 1px solid var(--medium-gray);
        }

        /* Search Input */
        .input-group {
            display: flex;
            gap: 0.5rem;
        }

        .input-group .form-control {
            border: 1px solid white;
            background: rgba(255, 255, 255, 0.95);
            color: var(--dark-gray);
        }

        .input-group .form-control::placeholder {
            color: rgba(0, 0, 0, 0.5);
        }

        .input-group .btn-outline-light {
            border: 1px solid white;
            color: white;
            transition: var(--transition);
        }

        .input-group .btn-outline-light:hover {
            background: rgba(255, 255, 255, 0.2);
            color: white;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .page-header h4 {
                width: 100%;
                margin-bottom: 0.5rem;
            }

            .btn-group {
                width: 100%;
            }

            .btn-outline-primary,
            .btn-outline-success,
            .btn-outline-secondary {
                flex: 1;
                min-width: 100px;
            }

            .table-header {
                flex-direction: column;
                align-items: stretch;
            }

            .table-header h5 {
                margin-bottom: 1rem;
            }

            .table-header .input-group {
                max-width: 100%;
            }

            .table {
                font-size: 0.85rem;
            }

            .table thead th {
                padding: 0.75rem 0.5rem;
                font-size: 0.8rem;
            }

            .table tbody td {
                padding: 0.75rem 0.5rem;
            }

            .btn-sm {
                padding: 0.4rem 0.6rem;
                font-size: 0.75rem;
            }

            body {
                font-size: 0.9rem;
            }

            .row.g-3 {
                gap: 1rem !important;
            }
        }

        @media (max-width: 576px) {
            .page-header {
                flex-direction: column;
            }

            .page-header h4 {
                font-size: 1.25rem;
                width: 100%;
            }

            .btn-group {
                width: 100%;
                gap: 0.25rem;
            }

            .btn-outline-primary,
            .btn-outline-success,
            .btn-outline-secondary {
                flex: 1;
                font-size: 0.8rem;
                padding: 0.5rem;
            }

            .data-table {
                border-radius: 8px;
            }

            .table {
                font-size: 0.8rem;
            }

            .table thead th {
                padding: 0.5rem 0.25rem;
                font-size: 0.75rem;
            }

            .table tbody td {
                padding: 0.5rem 0.25rem;
            }

            .btn-sm {
                padding: 0.3rem 0.5rem;
                font-size: 0.7rem;
            }

            .card-body {
                padding: 1rem;
            }

            .modal-body {
                padding: 1rem;
            }

            .form-label {
                font-size: 0.9rem;
            }

            .form-control,
            .form-select {
                padding: 0.6rem 0.8rem;
                font-size: 0.9rem;
            }

            .col-md-4 {
                flex: 0 0 100%;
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
            
            <div class="container-fluid">
                <!-- Page Header -->
                <div class="page-header">
                    <h4><i class="bi bi-file-earmark-pdf me-2"></i>Proposal & Skripsi</h4>
                    <div class="btn-group">
                        <a href="?jenis=proposal" class="btn btn-outline-primary <?php echo $jenis == 'proposal' ? 'active' : ''; ?>">
                            <i class="bi bi-file-text me-1"></i>Proposal
                        </a>
                        <a href="?jenis=skripsi" class="btn btn-outline-success <?php echo $jenis == 'skripsi' ? 'active' : ''; ?>">
                            <i class="bi bi-journal-bookmark me-1"></i>Skripsi
                        </a>
                        <a href="?" class="btn btn-outline-secondary">
                            <i class="bi bi-list me-1"></i>Semua
                        </a>
                    </div>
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
                
                <!-- Filters -->
                <div class="card mb-4">
                    <div class="card-body">
                        <form method="GET" class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Jenis</label>
                                <select class="form-select" name="jenis">
                                    <option value="">Semua Jenis</option>
                                    <option value="proposal" <?php echo $jenis == 'proposal' ? 'selected' : ''; ?>>Proposal</option>
                                    <option value="skripsi" <?php echo $jenis == 'skripsi' ? 'selected' : ''; ?>>Skripsi</option>
                                </select>
                            </div>
                            
                            <div class="col-md-4">
                                <label class="form-label">Status</label>
                                <select class="form-select" name="status">
                                    <option value="">Semua Status</option>
                                    <option value="pending" <?php echo $status == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="revisi" <?php echo $status == 'revisi' ? 'selected' : ''; ?>>Revisi</option>
                                    <option value="acc" <?php echo $status == 'acc' ? 'selected' : ''; ?>>ACC</option>
                                </select>
                            </div>
                            
                            <div class="col-md-4 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary me-2">
                                    <i class="bi bi-filter"></i> Filter
                                </button>
                                <a href="?" class="btn btn-secondary">Reset</a>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Data Table -->
                <div class="data-table">
                    <div class="table-header">
                        <h5 class="mb-0">Daftar Proposal & Skripsi</h5>
                        <div class="input-group" style="max-width: 300px;">
                            <input type="text" class="form-control" id="searchInput" placeholder="Cari judul...">
                            <button class="btn btn-outline-light" type="button" id="searchButton">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="table-body">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Judul</th>
                                    <th>Mahasiswa</th>
                                    <th>Jenis</th>
                                    <th>Dosen Pembimbing</th>
                                    <th>Status</th>
                                    <th>Tanggal Upload</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="proposalTable">
                                <?php foreach ($proposals as $proposal): 
                                    $jenisClass = $proposal['jenis'] == 'proposal' ? 'bg-primary' : 'bg-success';
                                    $statusClass = '';
                                    if ($proposal['status'] == 'acc') {
                                        $statusClass = 'bg-success';
                                    } elseif ($proposal['status'] == 'revisi') {
                                        $statusClass = 'bg-danger';
                                    } elseif ($proposal['status'] == 'pending') {
                                        $statusClass = 'bg-warning text-dark';
                                    }
                                ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($proposal['judul']); ?></strong>
                                        <div class="text-muted small">
                                            <?php echo strlen($proposal['abstrak']) > 100 ? 
                                                  substr($proposal['abstrak'], 0, 100) . '...' : 
                                                  $proposal['abstrak']; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div><?php echo htmlspecialchars($proposal['nama_mahasiswa']); ?></div>
                                        <small class="text-muted"><?php echo $proposal['nim']; ?></small>
                                    </td>
                                    <td>
                                        <span class="badge <?php echo $jenisClass; ?>">
                                            <?php echo ucfirst($proposal['jenis']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($proposal['nama_dosen']): ?>
                                        <div><?php echo htmlspecialchars($proposal['nama_dosen']); ?></div>
                                        <small class="text-muted"><?php echo $proposal['nidn']; ?></small>
                                        <?php else: ?>
                                        <span class="badge bg-secondary">Belum ditetapkan</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge <?php echo $statusClass; ?>">
                                            <?php echo strtoupper($proposal['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php echo date('d/m/Y', strtotime($proposal['tanggal_upload'])); ?>
                                        <?php if ($proposal['tanggal_acc']): ?>
                                        <div class="small text-success">
                                            ACC: <?php echo date('d/m/Y', strtotime($proposal['tanggal_acc'])); ?>
                                        </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <button class="btn btn-info" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#detailModal"
                                                    data-id="<?php echo $proposal['id']; ?>"
                                                    data-judul="<?php echo htmlspecialchars($proposal['judul']); ?>"
                                                    data-nim="<?php echo $proposal['nim']; ?>"
                                                    data-mahasiswa="<?php echo htmlspecialchars($proposal['nama_mahasiswa']); ?>"
                                                    data-abstrak="<?php echo htmlspecialchars($proposal['abstrak']); ?>"
                                                    data-jenis="<?php echo $proposal['jenis']; ?>"
                                                    data-status="<?php echo $proposal['status']; ?>"
                                                    data-dosen="<?php echo htmlspecialchars($proposal['nama_dosen'] ?? ''); ?>"
                                                    data-nidn="<?php echo $proposal['nidn'] ?? ''; ?>"
                                                    data-tanggal="<?php echo $proposal['tanggal_upload']; ?>">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            
                                            <?php if (!$proposal['nama_dosen']): ?>
                                            <button class="btn btn-warning" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#assignModal"
                                                    data-id="<?php echo $proposal['id']; ?>"
                                                    data-judul="<?php echo htmlspecialchars($proposal['judul']); ?>"
                                                    data-mahasiswa="<?php echo htmlspecialchars($proposal['nama_mahasiswa']); ?>">
                                                <i class="bi bi-person-plus"></i>
                                            </button>
                                            <?php endif; ?>
                                            
                                            <button class="btn btn-danger" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#deleteModal"
                                                    data-id="<?php echo $proposal['id']; ?>"
                                                    data-judul="<?php echo htmlspecialchars($proposal['judul']); ?>"
                                                    data-mahasiswa="<?php echo htmlspecialchars($proposal['nama_mahasiswa']); ?>">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Detail Modal -->
    <div class="modal fade" id="detailModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Proposal/Skripsi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Informasi Dokumen</h6>
                            <table class="table table-sm">
                                <tr>
                                    <th width="40%">Judul:</th>
                                    <td id="detailJudul"></td>
                                </tr>
                                <tr>
                                    <th>Jenis:</th>
                                    <td>
                                        <span class="badge" id="detailJenisBadge"></span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Status:</th>
                                    <td>
                                        <span class="badge" id="detailStatusBadge"></span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Tanggal Upload:</th>
                                    <td id="detailTanggal"></td>
                                </tr>
                            </table>
                        </div>
                        
                        <div class="col-md-6">
                            <h6>Informasi Mahasiswa</h6>
                            <table class="table table-sm">
                                <tr>
                                    <th width="40%">Nama:</th>
                                    <td id="detailMahasiswa"></td>
                                </tr>
                                <tr>
                                    <th>NIM:</th>
                                    <td id="detailNim"></td>
                                </tr>
                            </table>
                            
                            <h6>Informasi Dosen</h6>
                            <table class="table table-sm">
                                <tr>
                                    <th width="40%">Dosen Pembimbing:</th>
                                    <td id="detailDosen"></td>
                                </tr>
                                <tr>
                                    <th>NIDN:</th>
                                    <td id="detailNidn"></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <h6>Abstrak</h6>
                        <div class="border p-3 rounded bg-light" id="detailAbstrak"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Assign Dosen Modal -->
    <div class="modal fade" id="assignModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tetapkan Dosen Pembimbing</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="assign_dosen">
                        <input type="hidden" name="proposal_id" id="assignProposalId">
                        
                        <div class="alert alert-info">
                            <strong>Judul:</strong> <span id="assignJudul"></span><br>
                            <strong>Mahasiswa:</strong> <span id="assignMahasiswa"></span>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Pilih Dosen Pembimbing <span class="text-danger">*</span></label>
                            <select class="form-select" name="dosen_id" required>
                                <option value="">-- Pilih Dosen --</option>
                                <?php foreach ($dosenList as $dosen): ?>
                                <option value="<?php echo $dosen['id']; ?>">
                                    <?php echo htmlspecialchars($dosen['nama']); ?> (<?php echo $dosen['nidn']; ?>)
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Tetapkan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Delete Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Hapus Proposal/Skripsi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" id="deleteId">
                        
                        <p>Apakah Anda yakin ingin menghapus dokumen berikut?</p>
                        <div class="alert alert-danger">
                            <strong>Judul:</strong> <span id="deleteJudul"></span><br>
                            <strong>Mahasiswa:</strong> <span id="deleteMahasiswa"></span>
                        </div>
                        <p class="text-danger">
                            <i class="bi bi-exclamation-triangle"></i>
                            Data yang dihapus tidak dapat dikembalikan. Semua data bimbingan terkait juga akan dihapus.
                        </p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Detail Modal Handler
        const detailModal = document.getElementById('detailModal');
        if (detailModal) {
            detailModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const id = button.getAttribute('data-id');
                const judul = button.getAttribute('data-judul');
                const nim = button.getAttribute('data-nim');
                const mahasiswa = button.getAttribute('data-mahasiswa');
                const abstrak = button.getAttribute('data-abstrak');
                const jenis = button.getAttribute('data-jenis');
                const status = button.getAttribute('data-status');
                const dosen = button.getAttribute('data-dosen') || 'Belum ditetapkan';
                const nidn = button.getAttribute('data-nidn') || '-';
                const tanggal = new Date(button.getAttribute('data-tanggal')).toLocaleDateString('id-ID');
                
                document.getElementById('detailJudul').textContent = judul;
                document.getElementById('detailNim').textContent = nim;
                document.getElementById('detailMahasiswa').textContent = mahasiswa;
                document.getElementById('detailAbstrak').textContent = abstrak;
                document.getElementById('detailTanggal').textContent = tanggal;
                document.getElementById('detailDosen').textContent = dosen;
                document.getElementById('detailNidn').textContent = nidn;
                
                // Set badge colors
                const jenisBadge = document.getElementById('detailJenisBadge');
                const statusBadge = document.getElementById('detailStatusBadge');
                
                jenisBadge.textContent = jenis.toUpperCase();
                jenisBadge.className = jenis === 'proposal' ? 'badge bg-primary' : 'badge bg-success';
                
                statusBadge.textContent = status.toUpperCase();
                if (status === 'acc') {
                    statusBadge.className = 'badge bg-success';
                } else if (status === 'revisi') {
                    statusBadge.className = 'badge bg-danger';
                } else {
                    statusBadge.className = 'badge bg-warning text-dark';
                }
            });
        }
        
        // Assign Modal Handler
        const assignModal = document.getElementById('assignModal');
        if (assignModal) {
            assignModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const id = button.getAttribute('data-id');
                const judul = button.getAttribute('data-judul');
                const mahasiswa = button.getAttribute('data-mahasiswa');
                
                document.getElementById('assignProposalId').value = id;
                document.getElementById('assignJudul').textContent = judul;
                document.getElementById('assignMahasiswa').textContent = mahasiswa;
            });
        }
        
        // Delete Modal Handler
        const deleteModal = document.getElementById('deleteModal');
        if (deleteModal) {
            deleteModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const id = button.getAttribute('data-id');
                const judul = button.getAttribute('data-judul');
                const mahasiswa = button.getAttribute('data-mahasiswa');
                
                document.getElementById('deleteId').value = id;
                document.getElementById('deleteJudul').textContent = judul;
                document.getElementById('deleteMahasiswa').textContent = mahasiswa;
            });
        }
        
        // Search Functionality
        $(document).ready(function() {
            $('#searchInput').on('keyup', function() {
                const value = $(this).val().toLowerCase();
                $('#proposalTable tr').filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
                });
            });
        });
    </script>
</body>
</html>