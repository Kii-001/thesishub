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
        case 'add':
            $result = $adminController->addMahasiswa($_POST);
            if ($result['success']) {
                $success = $result['message'];
            } else {
                $error = $result['message'];
            }
            break;
            
        case 'update':
            $result = $adminController->updateMahasiswa($_POST['nim'], $_POST);
            if ($result['success']) {
                $success = $result['message'];
            } else {
                $error = $result['message'];
            }
            break;
            
        case 'delete':
            $result = $adminController->deleteMahasiswa($_POST['nim']);
            if ($result['success']) {
                $success = $result['message'];
            } else {
                $error = $result['message'];
            }
            break;
    }
}

// Get all mahasiswa
$mahasiswaList = $adminController->getMahasiswa();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa - Admin Panel</title>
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

        /* Buttons */
        .btn-sm {
            padding: 0.5rem 0.75rem;
            font-size: 0.85rem;
            border-radius: 6px;
            transition: var(--transition);
        }

        .btn-warning {
            background: #ffc107;
            border: none;
            color: white;
            font-weight: 600;
        }

        .btn-warning:hover {
            background: #e0a800;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 193, 7, 0.3);
            color: white;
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

        .btn-info {
            background: #17a2b8;
            border: none;
            font-weight: 600;
            color: white;
        }

        .btn-info:hover {
            background: #138496;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(23, 162, 184, 0.3);
            color: white;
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

        .form-text {
            font-size: 0.85rem;
            color: #666;
            margin-top: 0.5rem;
        }

        .text-danger {
            color: var(--firebrick) !important;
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

            .btn-primary {
                width: 100%;
                text-align: center;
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
        }

        @media (max-width: 576px) {
            .page-header {
                flex-direction: column;
            }

            .page-header h4 {
                font-size: 1.25rem;
            }

            .btn-primary {
                width: 100%;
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
                    <h4><i class="bi bi-people me-2"></i>Data Mahasiswa</h4>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                        <i class="bi bi-plus-circle me-2"></i>Tambah Mahasiswa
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
                
                <!-- Data Table -->
                <div class="data-table">
                    <div class="table-header">
                        <h5 class="mb-0">Daftar Mahasiswa</h5>
                        <div class="input-group" style="max-width: 300px;">
                            <input type="text" class="form-control" id="searchInput" placeholder="Cari mahasiswa...">
                            <button class="btn btn-outline-light" type="button" id="searchButton">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="table-body">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>NIM</th>
                                    <th>Nama</th>
                                    <th>Program Studi</th>
                                    <th>Semester</th>
                                    <th>Tahun Masuk</th>
                                    <th>Total Proposal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="mahasiswaTable">
                                <?php foreach ($mahasiswaList as $mahasiswa): ?>
                                <tr>
                                    <td><?php echo $mahasiswa['nim']; ?></td>
                                    <td><?php echo htmlspecialchars($mahasiswa['nama']); ?></td>
                                    <td><?php echo htmlspecialchars($mahasiswa['program_studi']); ?></td>
                                    <td><?php echo $mahasiswa['semester']; ?></td>
                                    <td><?php echo $mahasiswa['tahun_masuk']; ?></td>
                                    <td>
                                        <span class="badge bg-primary">
                                            <?php echo $mahasiswa['total_proposal']; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="detail_mahasiswa.php?id=<?php echo $mahasiswa['id']; ?>" 
                                           class="btn btn-sm btn-info" 
                                           title="Lihat Profil Lengkap">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <button class="btn btn-sm btn-warning" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#editModal"
                                                data-nim="<?php echo $mahasiswa['nim']; ?>"
                                                data-nama="<?php echo htmlspecialchars($mahasiswa['nama']); ?>"
                                                data-prodi="<?php echo htmlspecialchars($mahasiswa['program_studi']); ?>"
                                                data-semester="<?php echo $mahasiswa['semester']; ?>"
                                                data-tahun="<?php echo $mahasiswa['tahun_masuk']; ?>">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#deleteModal"
                                                data-nim="<?php echo $mahasiswa['nim']; ?>"
                                                data-nama="<?php echo htmlspecialchars($mahasiswa['nama']); ?>">
                                            <i class="bi bi-trash"></i>
                                        </button>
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
    
    <!-- Add Modal -->
    <div class="modal fade" id="addModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Mahasiswa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="add">
                        
                        <div class="mb-3">
                            <label class="form-label">NIM <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="nim" required
                                   pattern="\d{8}" title="NIM harus 8 digit angka">
                            <div class="form-text">8 digit angka</div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="nama" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Program Studi <span class="text-danger">*</span></label>
                            <select class="form-select" name="program_studi" required>
                                <option value="">Pilih Program Studi</option>
                                <option value="Teknik Informatika">Teknik Informatika</option>
                                <option value="Sistem Informasi">Sistem Informasi</option>
                                <option value="Manajemen Informatika">Manajemen Informatika</option>
                                <option value="Teknik Komputer">Teknik Komputer</option>
                                <option value="Bisnis Digital">Bisnis Digital</option>
                            </select>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Semester</label>
                                <input type="number" class="form-control" name="semester" min="1" max="14">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tahun Masuk</label>
                                <input type="number" class="form-control" name="tahun_masuk" 
                                       min="2000" max="<?php echo date('Y'); ?>">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Password <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" name="password" required
                                   minlength="6">
                            <div class="form-text">Minimal 6 karakter</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Mahasiswa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="update">
                        <input type="hidden" name="nim" id="editNim">
                        
                        <div class="mb-3">
                            <label class="form-label">NIM</label>
                            <input type="text" class="form-control" id="displayNim" disabled>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="nama" id="editNama" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Program Studi <span class="text-danger">*</span></label>
                            <select class="form-select" name="program_studi" id="editProdi" required>
                                <option value="">Pilih Program Studi</option>
                                <option value="Teknik Informatika">Teknik Informatika</option>
                                <option value="Sistem Informasi">Sistem Informasi</option>
                                <option value="Manajemen Informatika">Manajemen Informatika</option>
                                <option value="Teknik Komputer">Teknik Komputer</option>
                                <option value="Bisnis Digital">Bisnis Digital</option>
                            </select>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Semester</label>
                                <input type="number" class="form-control" name="semester" id="editSemester" min="1" max="14">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tahun Masuk</label>
                                <input type="number" class="form-control" name="tahun_masuk" id="editTahun"
                                       min="2000" max="<?php echo date('Y'); ?>">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Update</button>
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
                    <h5 class="modal-title">Hapus Mahasiswa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="nim" id="deleteNim">
                        
                        <p>Apakah Anda yakin ingin menghapus mahasiswa berikut?</p>
                        <div class="alert alert-warning">
                            <strong>NIM:</strong> <span id="deleteNimDisplay"></span><br>
                            <strong>Nama:</strong> <span id="deleteNamaDisplay"></span>
                        </div>
                        <p class="text-danger">
                            <i class="bi bi-exclamation-triangle"></i>
                            Data yang dihapus tidak dapat dikembalikan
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
        // Edit Modal Handler
        const editModal = document.getElementById('editModal');
        if (editModal) {
            editModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const nim = button.getAttribute('data-nim');
                const nama = button.getAttribute('data-nama');
                const prodi = button.getAttribute('data-prodi');
                const semester = button.getAttribute('data-semester');
                const tahun = button.getAttribute('data-tahun');
                
                document.getElementById('editNim').value = nim;
                document.getElementById('displayNim').value = nim;
                document.getElementById('editNama').value = nama;
                document.getElementById('editProdi').value = prodi;
                document.getElementById('editSemester').value = semester;
                document.getElementById('editTahun').value = tahun;
            });
        }
        
        // Delete Modal Handler
        const deleteModal = document.getElementById('deleteModal');
        if (deleteModal) {
            deleteModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const nim = button.getAttribute('data-nim');
                const nama = button.getAttribute('data-nama');
                
                document.getElementById('deleteNim').value = nim;
                document.getElementById('deleteNimDisplay').textContent = nim;
                document.getElementById('deleteNamaDisplay').textContent = nama;
            });
        }
        
        // Search Functionality
        $(document).ready(function() {
            $('#searchInput').on('keyup', function() {
                const value = $(this).val().toLowerCase();
                $('#mahasiswaTable tr').filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
                });
            });
        });
    </script>
</body>
</html>