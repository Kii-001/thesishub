<?php
require_once '../config/config.php';
requireLogin();

if ($_SESSION['role'] != 'mahasiswa') {
    die(json_encode(['error' => 'Unauthorized']));
}

$proposalId = $_GET['id'] ?? 0;

require_once '../controllers/MahasiswaController.php';
$mahasiswaController = new MahasiswaController();

$detail = $mahasiswaController->getProposalDetail($proposalId, $_SESSION['nim']);

if ($detail) {
    header('Content-Type: application/json');
    echo json_encode($detail);
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Proposal tidak ditemukan']);
}
?>