<?php
require_once __DIR__ . '/../models/ProposalModel.php';
require_once __DIR__ . '/../models/DosenModel.php';
require_once __DIR__ . '/../models/StatistikModel.php';

class DosenController {
    private $proposalModel;
    private $dosenModel;
    private $statistikModel;
    
    public function __construct() {
        $this->proposalModel = new ProposalModel();
        $this->dosenModel = new DosenModel();
        $this->statistikModel = new StatistikModel();
    }
    
    public function getProposalsByDosen($nidn) {
        return $this->proposalModel->getProposalByDosen($nidn);
    }
    
    public function getDashboardStats($nidn) {
        return [
            'proposal_dibimbing' => $this->statistikModel->getProposalDibimbing($nidn),
            'skripsi_dibimbing' => $this->statistikModel->getSkripsiDibimbing($nidn),
            'status_acc' => $this->statistikModel->getStatusACC($nidn),
            'progress_bimbingan' => $this->statistikModel->getProgressBimbingan($nidn)
        ];
    }
    
    public function updateStatusProposal($proposalId, $status, $komentar, $dosenId) {
        return $this->proposalModel->updateStatus($proposalId, $status, $komentar, $dosenId);
    }
    
    public function addBimbingan($data) {
        $query = "INSERT INTO bimbingan 
                  (proposal_skripsi_id, dosen_id, tanggal_bimbingan, materi, catatan, progress)
                  VALUES (:proposal_id, :dosen_id, :tanggal, :materi, :catatan, :progress)";
        
        try {
            $database = new Database();
            $conn = $database->getConnection();
            
            $stmt = $conn->prepare($query);
            
            return $stmt->execute($data);
        } catch (Exception $e) {
            return false;
        }
    }
    
    public function getBimbinganHistory($nidn, $limit = 10) {
        $query = "SELECT b.*, ps.judul, m.nama as nama_mahasiswa, m.nim
                  FROM bimbingan b
                  JOIN proposal_skripsi ps ON b.proposal_skripsi_id = ps.id
                  JOIN mahasiswa m ON ps.mahasiswa_id = m.id
                  JOIN dosen d ON b.dosen_id = d.id
                  WHERE d.nidn = :nidn
                  ORDER BY b.tanggal_bimbingan DESC
                  LIMIT :limit";
        
        try {
            $database = new Database();
            $conn = $database->getConnection();
            
            $stmt = $conn->prepare($query);
            $stmt->bindParam(':nidn', $nidn);
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return [];
        }
    }
    
    public function getMahasiswaBimbingan($nidn) {
        $query = "SELECT DISTINCT m.*
                  FROM mahasiswa m
                  JOIN proposal_skripsi ps ON m.id = ps.mahasiswa_id
                  JOIN dosen d ON ps.dosen_pembimbing_id = d.id
                  WHERE d.nidn = :nidn
                  ORDER BY m.nama";
        
        try {
            $database = new Database();
            $conn = $database->getConnection();
            
            $stmt = $conn->prepare($query);
            $stmt->bindParam(':nidn', $nidn);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return [];
        }
    }
}
?>