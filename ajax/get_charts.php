<?php
// Set header FIRST before anything else
header('Content-Type: application/json');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

// Suppress all output buffering and errors from appearing as HTML
ob_start();

try {
    require_once '../config/config.php';
    
    // Check if user is logged in
    if (!isset($_SESSION['user_id'])) {
        throw new Exception('Not authenticated');
    }
    
    require_once '../models/StatistikModel.php';
    
    $statModel = new StatistikModel();
    $role = $_SESSION['role'] ?? null;
    $data = [];
    
    if (!$role) {
        throw new Exception('Role not found in session');
    }
    
    switch ($role) {
        case 'admin':
            $data = [
                'total_proposal' => $statModel->getTotalProposal() ?? 0,
                'total_skripsi' => $statModel->getTotalSkripsi() ?? 0,
                'total_acc' => $statModel->getTotalACC() ?? 0,
                'total_pending' => $statModel->getTotalPending() ?? 0,
                'proposal_by_prodi' => $statModel->getProposalByProdi() ?? [],
                'skripsi_by_year' => $statModel->getSkripsiByYear() ?? []
            ];
            break;
            
        case 'dosen':
            $nidn = $_SESSION['nidn'] ?? null;
            if (!$nidn) {
                throw new Exception('NIDN not found in session');
            }
            $data = [
                'proposal_dibimbing' => $statModel->getProposalDibimbing($nidn) ?? 0,
                'skripsi_dibimbing' => $statModel->getSkripsiDibimbing($nidn) ?? 0,
                'status_acc' => $statModel->getStatusACC($nidn) ?? ['acc' => 0, 'revisi' => 0, 'pending' => 0],
                'progress_bimbingan' => $statModel->getProgressBimbingan($nidn) ?? []
            ];
            break;
            
        case 'mahasiswa':
            $nim = $_SESSION['nim'] ?? null;
            if (!$nim) {
                throw new Exception('NIM not found in session');
            }
            $data = [
                'status_proposal' => $statModel->getStatusProposal($nim) ?? [],
                'progress_bimbingan' => $statModel->getProgressBimbinganMhs($nim) ?? [],
                'riwayat_bimbingan' => $statModel->getRiwayatBimbingan($nim) ?? []
            ];
            break;
            
        default:
            throw new Exception('Invalid role: ' . $role);
    }
    
    ob_end_clean();
    echo json_encode($data);
    
} catch (Exception $e) {
    ob_end_clean();
    http_response_code(500);
    echo json_encode([
        'error' => $e->getMessage(),
        'debug' => [
            'file' => $e->getFile(),
            'line' => $e->getLine()
        ]
    ]);
}
?>
