<?php
require_once '../config/config.php';
requireLogin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $_SESSION['role'] !== 'dosen') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$id = $_POST['id'] ?? 0;
$catatan = $_POST['catatan'] ?? '';

if (!$id) {
    echo json_encode(['success' => false, 'message' => 'ID tidak valid']);
    exit;
}

require_once '../config/database.php';
$db = new Database();
$conn = $db->getConnection();

// Get dosen ID
$queryDosen = "SELECT id FROM dosen WHERE email = :email OR nama = :nama";
$stmtDosen = $conn->prepare($queryDosen);
$stmtDosen->execute([
    'email' => $_SESSION['email'] ?? $_SESSION['username'] ?? '',
    'nama' => $_SESSION['nama'] ?? ''
]);
$dosen = $stmtDosen->fetch(PDO::FETCH_ASSOC);
$dosen_id = $dosen['id'] ?? 0;

if (!$dosen_id) {
    echo json_encode(['success' => false, 'message' => 'Dosen tidak ditemukan']);
    exit;
}

// Verify pengajuan belongs to this dosen
$verifyQuery = "SELECT id FROM pengajuan_bimbingan WHERE id = :id AND dosen_id = :dosen_id";
$verifyStmt = $conn->prepare($verifyQuery);
$verifyStmt->execute(['id' => $id, 'dosen_id' => $dosen_id]);

if ($verifyStmt->rowCount() == 0) {
    echo json_encode(['success' => false, 'message' => 'Pengajuan tidak ditemukan']);
    exit;
}

// Update status to rejected
$query = "UPDATE pengajuan_bimbingan 
         SET status = 'ditolak', catatan_dosen = :catatan, tanggal_respon = NOW()
         WHERE id = :id";
$stmt = $conn->prepare($query);

try {
    $stmt->execute([
        'id' => $id,
        'catatan' => $catatan
    ]);
    echo json_encode(['success' => true, 'message' => 'Pengajuan ditolak']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>
