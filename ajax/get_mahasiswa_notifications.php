<?php
require_once '../config/config.php';
requireLogin();

if ($_SESSION['role'] != 'mahasiswa') {
    die(json_encode(['error' => 'Unauthorized']));
}

header('Content-Type: application/json');

try {
    $nim = $_SESSION['nim'];
    
    $database = new Database();
    $conn = $database->getConnection();
    
    // Get ACC status updates (new ACC in last 7 days)
    $query = "SELECT COUNT(*) as count FROM proposal_skripsi 
              WHERE mahasiswa_id IN (SELECT id FROM mahasiswa WHERE nim = :nim)
              AND status = 'acc'
              AND tanggal_acc >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
    
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':nim', $nim);
    $stmt->execute();
    $accStatus = $stmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;
    
    // Get pending revisi
    $query = "SELECT COUNT(*) as count FROM proposal_skripsi 
              WHERE mahasiswa_id IN (SELECT id FROM mahasiswa WHERE nim = :nim)
              AND status = 'revisi'";
    
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':nim', $nim);
    $stmt->execute();
    $pendingRevisi = $stmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;
    
    // Get bimbingan feedback (catatan baru dalam 7 hari terakhir)
    $query = "SELECT COUNT(*) as count FROM bimbingan b
              JOIN proposal_skripsi ps ON b.proposal_skripsi_id = ps.id
              WHERE ps.mahasiswa_id IN (SELECT id FROM mahasiswa WHERE nim = :nim)
              AND b.catatan IS NOT NULL
              AND b.tanggal_bimbingan >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
    
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':nim', $nim);
    $stmt->execute();
    $bimbinganFeedback = $stmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;
    
    echo json_encode([
        'acc_status' => intval($accStatus),
        'pending_revisi' => intval($pendingRevisi),
        'bimbingan_feedback' => intval($bimbinganFeedback)
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>
