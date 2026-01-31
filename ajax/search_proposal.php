<?php
require_once '../config/config.php';
require_once '../models/ProposalModel.php';

header('Content-Type: application/json');

try {
    $proposalModel = new ProposalModel();
    
    // Get parameters
    $keyword = $_GET['keyword'] ?? '';
    $type = $_GET['type'] ?? '';
    $prodi = $_GET['prodi'] ?? '';
    $year = $_GET['year'] ?? '';
    $page = $_GET['page'] ?? 1;
    $perPage = 10;
    
    // Build query
    $query = "SELECT SQL_CALC_FOUND_ROWS ps.*, m.nim, m.nama as nama_mahasiswa, m.program_studi, 
                     d.nama as nama_dosen, d.nidn
              FROM proposal_skripsi ps
              JOIN mahasiswa m ON ps.mahasiswa_id = m.id
              LEFT JOIN dosen d ON ps.dosen_pembimbing_id = d.id
              WHERE ps.status = 'acc'";
    
    $params = [];
    
    if (!empty($keyword)) {
        $query .= " AND (ps.judul LIKE :keyword OR m.nama LIKE :keyword OR m.nim LIKE :keyword)";
        $params[':keyword'] = "%$keyword%";
    }
    
    if (!empty($type)) {
        $query .= " AND ps.jenis = :type";
        $params[':type'] = $type;
    }
    
    if (!empty($prodi)) {
        $query .= " AND m.program_studi = :prodi";
        $params[':prodi'] = $prodi;
    }
    
    if (!empty($year)) {
        $query .= " AND YEAR(ps.tanggal_acc) = :year";
        $params[':year'] = $year;
    }
    
    // Add ordering
    $query .= " ORDER BY ps.tanggal_acc DESC";
    
    // Add pagination
    $offset = ($page - 1) * $perPage;
    $query .= " LIMIT $perPage OFFSET $offset";
    
    // Execute query
    $database = new Database();
    $conn = $database->getConnection();
    $stmt = $conn->prepare($query);
    
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    
    $stmt->execute();
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get total count
    $totalStmt = $conn->query("SELECT FOUND_ROWS() as total");
    $total = $totalStmt->fetch(PDO::FETCH_ASSOC)['total'];
    $pages = ceil($total / $perPage);
    
    // Format results
    $formattedResults = [];
    foreach ($results as $result) {
        $formattedResults[] = [
            'id' => $result['id'],
            'judul' => $result['judul'],
            'abstrak' => $result['abstrak'],
            'jenis' => $result['jenis'],
            'status' => $result['status'],
            'file_path' => $result['file_path'],
            'tanggal_upload' => $result['tanggal_upload'],
            'tanggal_acc' => $result['tanggal_acc'],
            'nim' => $result['nim'],
            'nama_mahasiswa' => $result['nama_mahasiswa'],
            'program_studi' => $result['program_studi'],
            'nama_dosen' => $result['nama_dosen'],
            'nidn' => $result['nidn']
        ];
    }
    
    echo json_encode([
        'success' => true,
        'data' => $formattedResults,
        'total' => $total,
        'page' => $page,
        'pages' => $pages,
        'per_page' => $perPage
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}
?>