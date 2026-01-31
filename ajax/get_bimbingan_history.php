<?php
require_once '../config/config.php';
requireLogin();

if ($_SESSION['role'] != 'dosen') {
    die('Akses ditolak');
}

$proposalId = $_GET['proposal_id'] ?? 0;

$query = "SELECT b.*, 
                 DATE_FORMAT(b.tanggal_bimbingan, '%d %M %Y') as tanggal_bimbingan
          FROM bimbingan b
          WHERE b.proposal_skripsi_id = :proposal_id
          ORDER BY b.tanggal_bimbingan DESC";

try {
    $database = new Database();
    $conn = $database->getConnection();
    
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':proposal_id', $proposalId, PDO::PARAM_INT);
    $stmt->execute();
    
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Format dates to Indonesian
    $monthNames = [
        'January' => 'Januari', 'February' => 'Februari', 'March' => 'Maret',
        'April' => 'April', 'May' => 'Mei', 'June' => 'Juni',
        'July' => 'Juli', 'August' => 'Agustus', 'September' => 'September',
        'October' => 'Oktober', 'November' => 'November', 'December' => 'Desember'
    ];
    
    foreach ($results as &$result) {
        foreach ($monthNames as $en => $id) {
            $result['tanggal_bimbingan'] = str_replace($en, $id, $result['tanggal_bimbingan']);
        }
    }
    
    header('Content-Type: application/json');
    echo json_encode($results);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>