<?php
require_once '../config/config.php';
requireLogin();

if ($_SESSION['role'] != 'dosen') {
    die(json_encode(['error' => 'Unauthorized']));
}

header('Content-Type: application/json');

try {
    $nidn = $_SESSION['nidn'];
    require_once '../models/ProposalModel.php';
    $proposalModel = new ProposalModel();
    
    // Get pending bimbingan requests
    $query = "SELECT COUNT(*) as count FROM bimbingan 
              WHERE dosen_id IN (SELECT id FROM dosen WHERE nidn = :nidn)
              AND status = 'pending'";
    
    $database = new Database();
    $conn = $database->getConnection();
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':nidn', $nidn);
    $stmt->execute();
    $pendingBimbingan = $stmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;
    
    // Get pending ACC proposals
    $query = "SELECT COUNT(*) as count FROM proposal_skripsi 
              WHERE dosen_pembimbing_id IN (SELECT id FROM dosen WHERE nidn = :nidn)
              AND status = 'pending'";
    
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':nidn', $nidn);
    $stmt->execute();
    $pendingAcc = $stmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;
    
    echo json_encode([
        'pending_bimbingan' => intval($pendingBimbingan),
        'pending_acc' => intval($pendingAcc)
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>
