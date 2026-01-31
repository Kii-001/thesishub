<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../controllers/AdminController.php';

// Check if user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$adminController = new AdminController();

try {
    // Get all proposals (both proposal and skripsi)
    $allProposals = $adminController->getProposals();
    $proposalOnly = $adminController->getProposals('proposal');
    $skripsiOnly = $adminController->getProposals('skripsi');
    
    // Get stats
    $stats = [
        'total_mahasiswa' => count($adminController->getMahasiswa()),
        'total_dosen' => count($adminController->getDosen()),
        'total_proposal' => count($proposalOnly),
        'total_skripsi' => count($skripsiOnly),
        'pending_count' => 0,
        'unassigned_count' => 0,
        'revision_count' => 0
    ];
    
    // Count pending, unassigned, revision
    foreach ($allProposals as $proposal) {
        if ($proposal['status'] == 'pending') {
            $stats['pending_count']++;
        }
        if ($proposal['status'] == 'revisi') {
            $stats['revision_count']++;
        }
        if (empty($proposal['dosen_pembimbing_id'])) {
            $stats['unassigned_count']++;
        }
    }
    
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'data' => $stats,
        'timestamp' => date('Y-m-d H:i:s')
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}
?>
