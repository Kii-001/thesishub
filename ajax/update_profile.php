<?php
require_once '../config/config.php';
require_once '../controllers/ProfileController.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit();
}

$profileController = new ProfileController();
$type = isset($_POST['type']) ? $_POST['type'] : $_SESSION['role'];

try {
    if ($type === 'mahasiswa' || $_SESSION['role'] === 'mahasiswa') {
        $success = $profileController->updateMahasiswaProfile($_SESSION['nim'], [
            'nama' => $_POST['nama'] ?? '',
            'no_telepon' => $_POST['no_telepon'] ?? '',
            'email' => $_POST['email'] ?? '',
            'alamat' => $_POST['alamat'] ?? '',
            'tgl_lahir' => $_POST['tgl_lahir'] ?? null
        ]);
    } elseif ($type === 'dosen' || $_SESSION['role'] === 'dosen') {
        $success = $profileController->updateDosenProfile($_SESSION['nidn'], [
            'nama' => $_POST['nama'] ?? '',
            'gelar' => $_POST['gelar'] ?? '',
            'bidang_keahlian' => $_POST['bidang_keahlian'] ?? '',
            'no_telepon' => $_POST['no_telepon'] ?? '',
            'email' => $_POST['email'] ?? '',
            'alamat' => $_POST['alamat'] ?? '',
            'tgl_lahir' => $_POST['tgl_lahir'] ?? null,
            'no_induk_pegawai' => $_POST['no_induk_pegawai'] ?? ''
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit();
    }
    
    if ($success) {
        echo json_encode(['success' => true, 'message' => 'Profil berhasil diperbarui']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal memperbarui profil']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
