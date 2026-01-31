<?php
require_once '../../config/config.php';
requireLogin();

if ($_SESSION['role'] != 'dosen') {
    header("Location: " . BASE_URL);
    exit();
}

require_once '../../controllers/ProfileController.php';
$profileController = new ProfileController();

$profile = $profileController->getDosenProfile($_SESSION['nidn']);
$editMode = isset($_GET['edit']) ? true : false;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - ITBI Monitoring</title>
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
                        <h2 class="mb-1"><i class="bi bi-person-circle"></i> Profil Saya</h2>
                        <p class="text-muted">Kelola informasi pribadi dan foto profil Anda</p>
                    </div>
                    <?php if (!$editMode): ?>
                    <a href="?edit=1" class="btn btn-primary">
                        <i class="bi bi-pencil"></i> Edit Profil
                    </a>
                    <?php endif; ?>
                </div>
                
                <div class="row">
                    <!-- Profile Card -->
                    <div class="col-md-4 mb-4">
                        <div class="card shadow-sm border-0">
                            <div class="card-body text-center">
                                <!-- Profile Picture -->
                                <div class="position-relative d-inline-block mb-3">
                                    <?php if ($profile['foto_profil']): ?>
                                        <img src="<?php echo BASE_URL . $profile['foto_profil']; ?>" 
                                             alt="Foto Profil" 
                                             class="rounded-circle" 
                                             width="150" height="150" 
                                             style="object-fit: cover; border: 4px solid var(--maroon);">
                                    <?php else: ?>
                                        <div class="rounded-circle d-flex align-items-center justify-content-center" 
                                             style="width: 150px; height: 150px; background: var(--light-gray); border: 4px solid var(--maroon); margin: 0 auto;">
                                            <i class="bi bi-person" style="font-size: 4rem; color: var(--maroon); opacity: 0.5;"></i>
                                        </div>
                                    <?php endif; ?>
                                    <?php if ($editMode): ?>
                                    <button class="btn btn-sm btn-maroon position-absolute bottom-0 right-0" 
                                            style="right: -10px; bottom: -10px; border-radius: 50%; width: 40px; height: 40px; background: var(--maroon); border: none; color: white; cursor: pointer;"
                                            id="changePhotoBtn" title="Ubah Foto">
                                        <i class="bi bi-camera-fill"></i>
                                    </button>
                                    <input type="file" id="fotoInput" style="display: none;" accept="image/*">
                                    <?php endif; ?>
                                </div>
                                
                                <h4 class="card-title"><?php echo htmlspecialchars($profile['nama']); ?></h4>
                                <p class="text-muted mb-3">
                                    <?php echo htmlspecialchars($profile['gelar'] ?? ''); ?>
                                </p>
                                
                                <div class="text-start">
                                    <p class="mb-2"><strong>NIDN:</strong> <?php echo htmlspecialchars($profile['nidn']); ?></p>
                                    <p class="mb-2"><strong>NIP:</strong> <?php echo htmlspecialchars($profile['no_induk_pegawai'] ?? '-'); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Profile Details -->
                    <div class="col-md-8 mb-4">
                        <div class="card shadow-sm border-0">
                            <div class="card-header" style="background: linear-gradient(135deg, var(--maroon) 0%, var(--firebrick) 100%); color: white; border: none;">
                                <h5 class="mb-0"><i class="bi bi-info-circle"></i> Informasi Pribadi</h5>
                            </div>
                            <div class="card-body">
                                <?php if ($editMode): ?>
                                <form id="editProfileForm">
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="nama" class="form-label">Nama Lengkap</label>
                                            <input type="text" class="form-control" id="nama" name="nama" 
                                                   value="<?php echo htmlspecialchars($profile['nama']); ?>" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="gelar" class="form-label">Gelar</label>
                                            <input type="text" class="form-control" id="gelar" name="gelar" 
                                                   value="<?php echo htmlspecialchars($profile['gelar'] ?? ''); ?>" 
                                                   placeholder="contoh: S.Kom., M.Sc.">
                                        </div>
                                    </div>
                                    
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="no_induk_pegawai" class="form-label">NIP</label>
                                            <input type="text" class="form-control" id="no_induk_pegawai" name="no_induk_pegawai" 
                                                   value="<?php echo htmlspecialchars($profile['no_induk_pegawai'] ?? ''); ?>">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="tgl_lahir" class="form-label">Tanggal Lahir</label>
                                            <input type="date" class="form-control" id="tgl_lahir" name="tgl_lahir" 
                                                   value="<?php echo $profile['tgl_lahir'] ?? ''; ?>">
                                        </div>
                                    </div>
                                    
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="email" class="form-label">Email</label>
                                            <input type="email" class="form-control" id="email" name="email" 
                                                   value="<?php echo htmlspecialchars($profile['email'] ?? ''); ?>">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="no_telepon" class="form-label">Nomor Telepon</label>
                                            <input type="tel" class="form-control" id="no_telepon" name="no_telepon" 
                                                   value="<?php echo htmlspecialchars($profile['no_telepon'] ?? ''); ?>">
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="bidang_keahlian" class="form-label">Bidang Keahlian</label>
                                        <input type="text" class="form-control" id="bidang_keahlian" name="bidang_keahlian" 
                                               value="<?php echo htmlspecialchars($profile['bidang_keahlian'] ?? ''); ?>" 
                                               placeholder="contoh: Database, Web Development">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="alamat" class="form-label">Alamat</label>
                                        <textarea class="form-control" id="alamat" name="alamat" rows="3"><?php echo htmlspecialchars($profile['alamat'] ?? ''); ?></textarea>
                                    </div>
                                    
                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-check-circle"></i> Simpan Perubahan
                                        </button>
                                        <a href="profil.php" class="btn btn-secondary">
                                            <i class="bi bi-x-circle"></i> Batal
                                        </a>
                                    </div>
                                </form>
                                <?php else: ?>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="text-muted d-block mb-1">Gelar</label>
                                        <p class="mb-0"><?php echo htmlspecialchars($profile['gelar'] ?? '-'); ?></p>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="text-muted d-block mb-1">Email</label>
                                        <p class="mb-0"><?php echo htmlspecialchars($profile['email'] ?? '-'); ?></p>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="text-muted d-block mb-1">Nomor Telepon</label>
                                        <p class="mb-0"><?php echo htmlspecialchars($profile['no_telepon'] ?? '-'); ?></p>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="text-muted d-block mb-1">Tanggal Lahir</label>
                                        <p class="mb-0"><?php echo $profile['tgl_lahir'] ? date('d/m/Y', strtotime($profile['tgl_lahir'])) : '-'; ?></p>
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label class="text-muted d-block mb-1">Bidang Keahlian</label>
                                        <p class="mb-0"><?php echo htmlspecialchars($profile['bidang_keahlian'] ?? '-'); ?></p>
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label class="text-muted d-block mb-1">Alamat</label>
                                        <p class="mb-0"><?php echo htmlspecialchars($profile['alamat'] ?? '-'); ?></p>
                                    </div>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            // Photo upload
            $('#changePhotoBtn').click(function() {
                $('#fotoInput').click();
            });
            
            $('#fotoInput').change(function() {
                let file = this.files[0];
                if (file) {
                    let formData = new FormData();
                    formData.append('foto', file);
                    
                    $.ajax({
                        url: '../../ajax/upload_profile_photo.php',
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            let data = JSON.parse(response);
                            if (data.success) {
                                alert('Foto profil berhasil diperbarui!');
                                location.reload();
                            } else {
                                alert('Error: ' + data.message);
                            }
                        },
                        error: function() {
                            alert('Gagal mengunggah foto');
                        }
                    });
                }
            });
            
            // Edit form
            $('#editProfileForm').submit(function(e) {
                e.preventDefault();
                
                $.ajax({
                    url: '../../ajax/update_profile.php',
                    type: 'POST',
                    data: $(this).serialize() + '&type=dosen',
                    success: function(response) {
                        let data = JSON.parse(response);
                        if (data.success) {
                            alert('Profil berhasil diperbarui!');
                            window.location.href = 'profil.php';
                        } else {
                            alert('Error: ' + data.message);
                        }
                    },
                    error: function() {
                        alert('Gagal memperbarui profil');
                    }
                });
            });
        });
    </script>
</body>
</html>
