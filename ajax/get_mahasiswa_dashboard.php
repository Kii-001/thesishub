<?php
require_once '../config/config.php';
requireLogin();

if ($_SESSION['role'] != 'mahasiswa') {
    die(json_encode(['error' => 'Unauthorized']));
}

require_once '../controllers/MahasiswaController.php';
$mahasiswaController = new MahasiswaController();

$data = [
    'proposals' => $mahasiswaController->getProposalsByMahasiswa($_SESSION['nim']),
    'stats' => $mahasiswaController->getDashboardStats($_SESSION['nim'])
];

// Add additional info
require_once '../models/MahasiswaModel.php';
$mahasiswaModel = new MahasiswaModel();
$mahasiswa = $mahasiswaModel->getMahasiswaByNIM($_SESSION['nim']);

if ($mahasiswa) {
    $data['mahasiswa_info'] = [
        'nama' => $mahasiswa['nama'],
        'nim' => $mahasiswa['nim'],
        'program_studi' => $mahasiswa['program_studi'],
        'semester' => $mahasiswa['semester'],
        'tahun_masuk' => $mahasiswa['tahun_masuk']
    ];
}

header('Content-Type: application/json');
echo json_encode($data);
?>