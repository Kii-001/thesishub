<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../controllers/AdminController.php';

// Check if user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

try {
    $adminController = new AdminController();
    $proposals = $adminController->getProposals();
    
    // Count by status for doughnut chart
    $statusCount = [
        'pending' => 0,
        'revisi' => 0,
        'acc' => 0
    ];
    
    // Count by type for line chart (monthly data)
    $monthlyData = [];
    $months = [];
    
    // Initialize 12 months
    for ($i = 11; $i >= 0; $i--) {
        $timestamp = strtotime("-$i months");
        $month = date('Y-m', $timestamp);
        $monthlyData[$month] = [
            'proposal' => 0,
            'skripsi' => 0
        ];
        $months[] = date('M Y', $timestamp);
    }
    
    // Process proposals
    foreach ($proposals as $proposal) {
        // Count by status
        if (isset($statusCount[$proposal['status']])) {
            $statusCount[$proposal['status']]++;
        }
        
        // Count by month and type
        if ($proposal['tanggal_upload']) {
            $month = date('Y-m', strtotime($proposal['tanggal_upload']));
            if (isset($monthlyData[$month])) {
                $key = $proposal['jenis'] ?? 'proposal';
                if (isset($monthlyData[$month][$key])) {
                    $monthlyData[$month][$key]++;
                }
            }
        }
    }
    
    // Prepare line chart data
    $proposalCounts = [];
    $skripsiCounts = [];
    foreach ($monthlyData as $data) {
        $proposalCounts[] = $data['proposal'];
        $skripsiCounts[] = $data['skripsi'];
    }
    
    // Prepare doughnut chart data
    $statusLabels = ['Pending', 'Revisi', 'ACC'];
    $statusValues = [$statusCount['pending'], $statusCount['revisi'], $statusCount['acc']];
    
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'data' => [
            'lineChart' => [
                'labels' => $months,
                'proposal' => $proposalCounts,
                'skripsi' => $skripsiCounts
            ],
            'doughnutChart' => [
                'labels' => $statusLabels,
                'data' => $statusValues
            ]
        ],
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
