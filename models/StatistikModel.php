<?php
class StatistikModel {
    private $conn;
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    public function getTotalProposal() {
        $query = "SELECT COUNT(*) FROM proposal_skripsi WHERE jenis = 'proposal'";
        $stmt = $this->conn->query($query);
        return $stmt->fetchColumn();
    }
    
    public function getTotalSkripsi() {
        $query = "SELECT COUNT(*) FROM proposal_skripsi WHERE jenis = 'skripsi'";
        $stmt = $this->conn->query($query);
        return $stmt->fetchColumn();
    }
    
    public function getTotalACC() {
        $query = "SELECT COUNT(*) FROM proposal_skripsi WHERE status = 'acc'";
        $stmt = $this->conn->query($query);
        return $stmt->fetchColumn();
    }
    
    public function getTotalPending() {
        $query = "SELECT COUNT(*) FROM proposal_skripsi WHERE status IN ('pending', 'revisi')";
        $stmt = $this->conn->query($query);
        return $stmt->fetchColumn();
    }
    
    public function getProposalByProdi() {
        $query = "SELECT m.program_studi, 
                         COUNT(CASE WHEN ps.jenis = 'proposal' THEN 1 END) as proposal,
                         COUNT(CASE WHEN ps.jenis = 'skripsi' THEN 1 END) as skripsi
                  FROM proposal_skripsi ps
                  JOIN mahasiswa m ON ps.mahasiswa_id = m.id
                  GROUP BY m.program_studi
                  ORDER BY proposal DESC";
        
        $stmt = $this->conn->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getSkripsiByYear() {
        $query = "SELECT YEAR(tanggal_acc) as tahun, 
                         COUNT(*) as jumlah
                  FROM proposal_skripsi 
                  WHERE jenis = 'skripsi' AND status = 'acc'
                  GROUP BY YEAR(tanggal_acc)
                  ORDER BY tahun DESC
                  LIMIT 5";
        
        $stmt = $this->conn->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getProposalDibimbing($nidn) {
        $query = "SELECT COUNT(*) as total
                  FROM proposal_skripsi ps
                  JOIN dosen d ON ps.dosen_pembimbing_id = d.id
                  WHERE d.nidn = :nidn AND ps.jenis = 'proposal'";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nidn', $nidn);
        $stmt->execute();
        
        return $stmt->fetchColumn();
    }
    
    public function getSkripsiDibimbing($nidn) {
        $query = "SELECT COUNT(*) as total
                  FROM proposal_skripsi ps
                  JOIN dosen d ON ps.dosen_pembimbing_id = d.id
                  WHERE d.nidn = :nidn AND ps.jenis = 'skripsi'";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nidn', $nidn);
        $stmt->execute();
        
        return $stmt->fetchColumn();
    }
    
    public function getStatusACC($nidn) {
        $query = "SELECT 
                    COUNT(CASE WHEN ps.status = 'acc' THEN 1 END) as acc,
                    COUNT(CASE WHEN ps.status = 'revisi' THEN 1 END) as revisi,
                    COUNT(CASE WHEN ps.status = 'pending' THEN 1 END) as pending
                  FROM proposal_skripsi ps
                  JOIN dosen d ON ps.dosen_pembimbing_id = d.id
                  WHERE d.nidn = :nidn";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nidn', $nidn);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function getProgressBimbingan($nidn) {
        $query = "SELECT 
                    DATE_FORMAT(b.tanggal_bimbingan, '%Y-%m') as bulan,
                    COUNT(*) as jumlah_bimbingan,
                    AVG(b.progress) as rata_progress
                  FROM bimbingan b
                  JOIN dosen d ON b.dosen_id = d.id
                  WHERE d.nidn = :nidn
                    AND b.tanggal_bimbingan >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
                  GROUP BY DATE_FORMAT(b.tanggal_bimbingan, '%Y-%m')
                  ORDER BY bulan";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nidn', $nidn);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getStatusProposal($nim) {
        $query = "SELECT 
                    jenis,
                    status,
                    COUNT(*) as jumlah
                  FROM proposal_skripsi ps
                  JOIN mahasiswa m ON ps.mahasiswa_id = m.id
                  WHERE m.nim = :nim
                  GROUP BY jenis, status";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nim', $nim);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getProgressBimbinganMhs($nim) {
        $query = "SELECT 
                    ps.judul,
                    MAX(b.progress) as progress,
                    ps.status
                  FROM proposal_skripsi ps
                  JOIN mahasiswa m ON ps.mahasiswa_id = m.id
                  LEFT JOIN bimbingan b ON ps.id = b.proposal_skripsi_id
                  WHERE m.nim = :nim
                  GROUP BY ps.id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nim', $nim);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getRiwayatBimbingan($nim) {
        $query = "SELECT 
                    b.tanggal_bimbingan,
                    b.materi,
                    b.catatan,
                    b.progress,
                    d.nama as nama_dosen
                  FROM bimbingan b
                  JOIN proposal_skripsi ps ON b.proposal_skripsi_id = ps.id
                  JOIN mahasiswa m ON ps.mahasiswa_id = m.id
                  JOIN dosen d ON b.dosen_id = d.id
                  WHERE m.nim = :nim
                  ORDER BY b.tanggal_bimbingan DESC
                  LIMIT 10";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nim', $nim);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getRecentActivity($limit = 10) {
        $query = "SELECT 
                    ps.judul,
                    m.nama as nama_mahasiswa,
                    m.nim,
                    ps.jenis,
                    ps.status,
                    ps.tanggal_acc,
                    DATEDIFF(NOW(), ps.tanggal_acc) as hari_lalu
                  FROM proposal_skripsi ps
                  JOIN mahasiswa m ON ps.mahasiswa_id = m.id
                  WHERE ps.status = 'acc'
                  ORDER BY ps.tanggal_acc DESC
                  LIMIT :limit";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>