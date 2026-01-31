<?php
require_once '../config/config.php';
require_once '../controllers/ProfileController.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_FILES['foto'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit();
}

$profileController = new ProfileController();

// Determine user type and get identifier
if ($_SESSION['role'] === 'mahasiswa') {
    $result = $profileController->uploadProfilePicture($_FILES['foto'], $_SESSION['nim'], 'mahasiswa');
    if ($result['success']) {
        $success = $profileController->updateMahasiswaFoto($_SESSION['nim'], $result['path']);
    }
} elseif ($_SESSION['role'] === 'dosen') {
    $result = $profileController->uploadProfilePicture($_FILES['foto'], $_SESSION['nidn'], 'dosen');
    if ($result['success']) {
        $success = $profileController->updateDosenFoto($_SESSION['nidn'], $result['path']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

if ($result['success'] && $success) {
    echo json_encode(['success' => true, 'path' => $result['path']]);
} else {
    echo json_encode(['success' => false, 'message' => $result['message'] ?? 'Gagal mengupdate foto']);
}
?>
