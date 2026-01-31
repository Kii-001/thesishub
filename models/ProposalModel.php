<?php
require_once __DIR__ . '/../config/database.php';

class ProposalModel {
    private $conn;
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    public function getAllProposals($jenis = null) {
        $query = "SELECT ps.*, m.nim, m.nama as nama_mahasiswa, m.program_studi, 
                         d.nama as nama_dosen, d.nidn
                  FROM proposal_skripsi ps
                  JOIN mahasiswa m ON ps.mahasiswa_id = m.id
                  LEFT JOIN dosen d ON ps.dosen_pembimbing_id = d.id";
        
        if ($jenis) {
            $query .= " WHERE ps.jenis = :jenis";
        }
        
        $query .= " ORDER BY ps.tanggal_upload DESC";
        
        $stmt = $this->conn->prepare($query);
        
        if ($jenis) {
            $stmt->bindParam(':jenis', $jenis);
        }
        
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getProposalByMahasiswa($nim) {
        $query = "SELECT ps.*, m.nim, m.nama as nama_mahasiswa, m.program_studi,
                         d.nama as nama_dosen, d.nidn,
                         (SELECT status FROM status_acc 
                          WHERE proposal_skripsi_id = ps.id 
                          ORDER BY tanggal DESC LIMIT 1) as status_terakhir
                  FROM proposal_skripsi ps
                  JOIN mahasiswa m ON ps.mahasiswa_id = m.id
                  LEFT JOIN dosen d ON ps.dosen_pembimbing_id = d.id
                  WHERE m.nim = :nim
                  ORDER BY ps.tanggal_upload DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nim', $nim);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getProposalByDosen($nidn) {
        $query = "SELECT ps.*, m.nim, m.nama as nama_mahasiswa, m.program_studi,
                         d.nama as nama_dosen, d.nidn,
                         (SELECT status FROM status_acc 
                          WHERE proposal_skripsi_id = ps.id 
                          ORDER BY tanggal DESC LIMIT 1) as status_terakhir
                  FROM proposal_skripsi ps
                  JOIN mahasiswa m ON ps.mahasiswa_id = m.id
                  JOIN dosen d ON ps.dosen_pembimbing_id = d.id
                  WHERE d.nidn = :nidn
                  ORDER BY ps.status ASC, ps.tanggal_upload DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nidn', $nidn);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function searchProposals($keyword) {
        $query = "SELECT ps.*, m.nim, m.nama as nama_mahasiswa, m.program_studi,
                         d.nama as nama_dosen
                  FROM proposal_skripsi ps
                  JOIN mahasiswa m ON ps.mahasiswa_id = m.id
                  LEFT JOIN dosen d ON ps.dosen_pembimbing_id = d.id
                  WHERE (ps.judul LIKE :keyword 
                         OR m.nama LIKE :keyword 
                         OR m.nim LIKE :keyword)
                        AND ps.status = 'acc'
                  ORDER BY ps.tanggal_acc DESC
                  LIMIT 50";
        
        $stmt = $this->conn->prepare($query);
        $keyword = "%$keyword%";
        $stmt->bindParam(':keyword', $keyword);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function updateStatus($proposalId, $status, $komentar = null, $dosenId = null) {
        $this->conn->beginTransaction();
        
        try {
            // Update proposal status
            $query1 = "UPDATE proposal_skripsi 
                      SET status = :status,
                          tanggal_acc = CASE WHEN :status = 'acc' THEN CURDATE() ELSE tanggal_acc END
                      WHERE id = :id";
            
            $stmt1 = $this->conn->prepare($query1);
            $stmt1->bindParam(':status', $status);
            $stmt1->bindParam(':id', $proposalId);
            $stmt1->execute();
            
            // Insert status history
            $query2 = "INSERT INTO status_acc (proposal_skripsi_id, dosen_id, status, komentar)
                      VALUES (:proposal_id, :dosen_id, :status, :komentar)";
            
            $stmt2 = $this->conn->prepare($query2);
            $stmt2->bindParam(':proposal_id', $proposalId);
            $stmt2->bindParam(':dosen_id', $dosenId);
            $stmt2->bindParam(':status', $status);
            $stmt2->bindParam(':komentar', $komentar);
            $stmt2->execute();
            
            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }
    
    public function uploadProposal($data) {
        $query = "INSERT INTO proposal_skripsi 
                  (mahasiswa_id, judul, abstrak, jenis, file_path, tanggal_upload, status)
                  VALUES (:mahasiswa_id, :judul, :abstrak, :jenis, :file_path, CURDATE(), 'pending')";
        
        $stmt = $this->conn->prepare($query);
        
        return $stmt->execute($data);
    }
    
    public function deleteProposal($id) {
        $query = "DELETE FROM proposal_skripsi WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }
    
    public function getProposalById($id) {
        $query = "SELECT ps.*, m.nim, m.nama as nama_mahasiswa, m.program_studi,
                         d.nama as nama_dosen, d.nidn, d.id as dosen_id
                  FROM proposal_skripsi ps
                  JOIN mahasiswa m ON ps.mahasiswa_id = m.id
                  LEFT JOIN dosen d ON ps.dosen_pembimbing_id = d.id
                  WHERE ps.id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>