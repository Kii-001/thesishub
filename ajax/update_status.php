<?php
require_once '../config/config.php';
requireLogin();

header('Content-Type: application/json');

if ($_SESSION['role'] != 'dosen') {
    echo json_encode(['success' => false, 'message' => 'Akses ditolak']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $proposalId = $_POST['proposal_id'];
    $status = $_POST['status'];
    $komentar = $_POST['komentar'] ?? '';
    
    require_once '../controllers/DosenController.php';
    $dosenController = new DosenController();
    
    // Get dosen ID from session or database
    require_once '../models/DosenModel.php';
    $dosenModel = new DosenModel();
    $dosen = $dosenModel->getDosenByNIDN($_SESSION['nidn']);
    
    if ($dosen && $dosenController->updateStatusProposal($proposalId, $status, $komentar, $dosen['id'])) {
        echo json_encode(['success' => true, 'message' => 'Status berhasil diperbarui']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal memperbarui status']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Metode request tidak valid']);
}
?>