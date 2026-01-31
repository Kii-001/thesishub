<?php
require_once '../config/config.php';
requireLogin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$mahasiswa_id = $_POST['mahasiswa_id'] ?? 0;
$dosen_id = $_POST['dosen_id'] ?? 0;
$judul_proposal = $_POST['judul_proposal'] ?? '';
$alasan = $_POST['alasan'] ?? '';

// Validation
if (!$mahasiswa_id || !$dosen_id || !$judul_proposal || !$alasan) {
    echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
    exit;
}

// Check if already exists
require_once '../config/database.php';
$db = new Database();
$conn = $db->getConnection();

$checkQuery = "SELECT id FROM pengajuan_bimbingan 
              WHERE mahasiswa_id = :mhs_id AND dosen_id = :dosen_id 
              AND status IN ('pending', 'diterima')";
$checkStmt = $conn->prepare($checkQuery);
$checkStmt->execute([
    'mhs_id' => $mahasiswa_id,
    'dosen_id' => $dosen_id
]);

if ($checkStmt->rowCount() > 0) {
    echo json_encode(['success' => false, 'message' => 'Anda sudah mengajukan bimbingan ke dosen ini']);
    exit;
}

// Insert pengajuan
$query = "INSERT INTO pengajuan_bimbingan (mahasiswa_id, dosen_id, judul_proposal, alasan, status, tanggal_ajukan)
         VALUES (:mhs_id, :dosen_id, :judul, :alasan, 'pending', NOW())";
$stmt = $conn->prepare($query);

try {
    $stmt->execute([
        'mhs_id' => $mahasiswa_id,
        'dosen_id' => $dosen_id,
        'judul' => $judul_proposal,
        'alasan' => $alasan
    ]);
    
    echo json_encode(['success' => true, 'message' => 'Pengajuan berhasil dikirim']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>
