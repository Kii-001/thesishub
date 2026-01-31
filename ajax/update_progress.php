<?php
require_once '../config/config.php';
requireLogin();

if ($_SESSION['role'] != 'dosen') {
    die(json_encode(['success' => false, 'message' => 'Unauthorized']));
}

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    die(json_encode(['success' => false, 'message' => 'Invalid request method']));
}

$proposalId = $_POST['proposal_id'] ?? 0;
$progress = $_POST['progress'] ?? 0;

// Validate progress
$progress = min(max(intval($progress), 0), 100);

// Update the latest bimbingan progress
$query = "UPDATE bimbingan 
          SET progress = :progress 
          WHERE id = (
              SELECT id FROM (
                  SELECT id FROM bimbingan 
                  WHERE proposal_skripsi_id = :proposal_id 
                  ORDER BY tanggal_bimbingan DESC 
                  LIMIT 1
              ) as latest
          )";

try {
    $database = new Database();
    $conn = $database->getConnection();
    
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':progress', $progress);
    $stmt->bindParam(':proposal_id', $proposalId);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Progress updated']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Update failed']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>