<?php
require_once __DIR__ . '/../models/MahasiswaModel.php';
require_once __DIR__ . '/../models/DosenModel.php';
require_once __DIR__ . '/../models/ProposalModel.php';
require_once __DIR__ . '/../models/StatistikModel.php';

class AdminController {
    private $mahasiswaModel;
    private $dosenModel;
    private $proposalModel;
    private $statistikModel;
    
    public function __construct() {
        $this->mahasiswaModel = new MahasiswaModel();
        $this->dosenModel = new DosenModel();
        $this->proposalModel = new ProposalModel();
        $this->statistikModel = new StatistikModel();
    }
    
    // Mahasiswa Management
    public function getMahasiswa() {
        return $this->mahasiswaModel->getAllMahasiswa();
    }
    
    public function addMahasiswa($data) {
        // Validate NIM (8 digits)
        if (!preg_match('/^\d{8}$/', $data['nim'])) {
            return ['success' => false, 'message' => 'NIM harus 8 digit angka'];
        }
        
        // Check if NIM already exists
        $existing = $this->mahasiswaModel->getMahasiswaByNIM($data['nim']);
        if ($existing) {
            return ['success' => false, 'message' => 'NIM sudah terdaftar'];
        }
        
        // Validate password
        if (strlen($data['password']) < 6) {
            return ['success' => false, 'message' => 'Password minimal 6 karakter'];
        }
        
        try {
            if ($this->mahasiswaModel->addMahasiswa($data)) {
                return ['success' => true, 'message' => 'Mahasiswa berhasil ditambahkan'];
            }
            return ['success' => false, 'message' => 'Gagal menambahkan mahasiswa'];
        } catch (Exception $e) {
            error_log('Error addMahasiswa: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()];
        }
    }
    
    public function updateMahasiswa($nim, $data) {
        try {
            if ($this->mahasiswaModel->updateMahasiswa($nim, $data)) {
                return ['success' => true, 'message' => 'Data mahasiswa berhasil diperbarui'];
            }
            return ['success' => false, 'message' => 'Gagal memperbarui data mahasiswa'];
        } catch (Exception $e) {
            error_log('Error updateMahasiswa: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()];
        }
    }
    
    public function deleteMahasiswa($nim) {
        if ($this->mahasiswaModel->deleteMahasiswa($nim)) {
            return ['success' => true, 'message' => 'Mahasiswa berhasil dihapus'];
        }
        
        return ['success' => false, 'message' => 'Gagal menghapus mahasiswa'];
    }
    
    // Dosen Management
    public function getDosen() {
        return $this->dosenModel->getAllDosen();
    }
    
    public function addDosen($data) {
        // Validate NIDN (min 10 digits)
        if (!preg_match('/^\d{10,}$/', $data['nidn'])) {
            return ['success' => false, 'message' => 'NIDN minimal 10 digit angka'];
        }
        
        // Check if NIDN already exists
        $existing = $this->dosenModel->getDosenByNIDN($data['nidn']);
        if ($existing) {
            return ['success' => false, 'message' => 'NIDN sudah terdaftar'];
        }
        
        // Validate password
        if (strlen($data['password']) < 6) {
            return ['success' => false, 'message' => 'Password minimal 6 karakter'];
        }
        
        try {
            if ($this->dosenModel->addDosen($data)) {
                return ['success' => true, 'message' => 'Dosen berhasil ditambahkan'];
            }
            return ['success' => false, 'message' => 'Gagal menambahkan dosen'];
        } catch (Exception $e) {
            error_log('Error addDosen: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()];
        }
    }
    
    public function updateDosen($nidn, $data) {
        try {
            if ($this->dosenModel->updateDosen($nidn, $data)) {
                return ['success' => true, 'message' => 'Data dosen berhasil diperbarui'];
            }
            return ['success' => false, 'message' => 'Gagal memperbarui data dosen'];
        } catch (Exception $e) {
            error_log('Error updateDosen: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()];
        }
    }
    
    public function deleteDosen($nidn) {
        if ($this->dosenModel->deleteDosen($nidn)) {
            return ['success' => true, 'message' => 'Dosen berhasil dihapus'];
        }
        
        return ['success' => false, 'message' => 'Gagal menghapus dosen'];
    }
    
    // Proposal Management
    public function getProposals($jenis = null) {
        return $this->proposalModel->getAllProposals($jenis);
    }
    
    public function deleteProposal($id) {
        if ($this->proposalModel->deleteProposal($id)) {
            return ['success' => true, 'message' => 'Proposal/skripsi berhasil dihapus'];
        }
        
        return ['success' => false, 'message' => 'Gagal menghapus proposal/skripsi'];
    }
    
    // Statistics
    public function getDashboardStats() {
        return [
            'total_proposal' => $this->statistikModel->getTotalProposal(),
            'total_skripsi' => $this->statistikModel->getTotalSkripsi(),
            'total_acc' => $this->statistikModel->getTotalACC(),
            'total_pending' => $this->statistikModel->getTotalPending(),
            'recent_activity' => $this->statistikModel->getRecentActivity()
        ];
    }
    
    public function assignDosenPembimbing($proposalId, $dosenId) {
        $query = "UPDATE proposal_skripsi 
                  SET dosen_pembimbing_id = :dosen_id 
                  WHERE id = :proposal_id";
        
        try {
            $database = new Database();
            $conn = $database->getConnection();
            
            $stmt = $conn->prepare($query);
            $stmt->bindParam(':dosen_id', $dosenId);
            $stmt->bindParam(':proposal_id', $proposalId);
            
            if ($stmt->execute()) {
                return ['success' => true, 'message' => 'Dosen pembimbing berhasil ditetapkan'];
            }
            
            return ['success' => false, 'message' => 'Gagal menetapkan dosen pembimbing'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }
}
?>