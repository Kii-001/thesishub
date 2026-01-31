<?php
require_once '../config/config.php';
requireLogin();

if ($_SESSION['role'] != 'dosen') {
    die(json_encode(['error' => 'Unauthorized']));
}

require_once '../controllers/DosenController.php';
$dosenController = new DosenController();

$data = [
    'proposals' => $dosenController->getProposalsByDosen($_SESSION['nidn']),
    'mahasiswa' => $dosenController->getMahasiswaBimbingan($_SESSION['nidn']),
    'stats' => $dosenController->getDashboardStats($_SESSION['nidn'])
];

header('Content-Type: application/json');
echo json_encode($data);
?>