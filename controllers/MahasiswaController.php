<?php
require_once __DIR__ . '/../models/ProposalModel.php';
require_once __DIR__ . '/../models/MahasiswaModel.php';
require_once __DIR__ . '/../models/StatistikModel.php';

class MahasiswaController {
    private $proposalModel;
    private $mahasiswaModel;
    private $statistikModel;
    
    public function __construct() {
        $this->proposalModel = new ProposalModel();
        $this->mahasiswaModel = new MahasiswaModel();
        $this->statistikModel = new StatistikModel();
    }
    
    public function getProposalsByMahasiswa($nim) {
        return $this->proposalModel->getProposalByMahasiswa($nim);
    }
    
    public function getDashboardStats($nim) {
        return [
            'status_proposal' => $this->statistikModel->getStatusProposal($nim),
            'progress_bimbingan' => $this->statistikModel->getProgressBimbinganMhs($nim),
            'riwayat_bimbingan' => $this->statistikModel->getRiwayatBimbingan($nim)
        ];
    }
    
    public function uploadProposal($data, $file) {
        // Validate file
        $allowedTypes = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
        $maxSize = 10 * 1024 * 1024; // 10MB
        
        if (!in_array($file['type'], $allowedTypes)) {
            return ['success' => false, 'message' => 'Hanya file PDF dan DOC/DOCX yang diperbolehkan'];
        }
        
        if ($file['size'] > $maxSize) {
            return ['success' => false, 'message' => 'Ukuran file maksimal 10MB'];
        }
        
        // Get mahasiswa ID
        $mahasiswa = $this->mahasiswaModel->getMahasiswaByNIM($data['nim']);
        if (!$mahasiswa) {
            return ['success' => false, 'message' => 'Mahasiswa tidak ditemukan'];
        }
        
        // Upload file
        $uploadDir = dirname(__DIR__) . '/uploads/' . $data['jenis'] . '/';
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9\.]/', '_', $file['name']);
        $filePath = $uploadDir . $fileName;
        
        if (move_uploaded_file($file['tmp_name'], $filePath)) {
            // Save to database
            $proposalData = [
                'mahasiswa_id' => $mahasiswa['id'],
                'judul' => $data['judul'],
                'abstrak' => $data['abstrak'],
                'jenis' => $data['jenis'],
                'file_path' => $fileName
            ];
            
            if ($this->proposalModel->uploadProposal($proposalData)) {
                return ['success' => true, 'message' => 'Dokumen berhasil diupload'];
            } else {
                // Delete uploaded file if database insert fails
                unlink($filePath);
                return ['success' => false, 'message' => 'Gagal menyimpan data ke database'];
            }
        }
        
        return ['success' => false, 'message' => 'Gagal mengupload file'];
    }
    
    public function getProposalDetail($proposalId, $nim) {
        $proposal = $this->proposalModel->getProposalById($proposalId);
        
        if (!$proposal || $proposal['nim'] != $nim) {
            return null;
        }
        
        // Get status history
        $query = "SELECT sa.*, d.nama as nama_dosen
                  FROM status_acc sa
                  JOIN dosen d ON sa.dosen_id = d.id
                  WHERE sa.proposal_skripsi_id = :proposal_id
                  ORDER BY sa.tanggal DESC";
        
        try {
            $database = new Database();
            $conn = $database->getConnection();
            
            $stmt = $conn->prepare($query);
            $stmt->bindParam(':proposal_id', $proposalId);
            $stmt->execute();
            
            $proposal['status_history'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            return $proposal;
        } catch (Exception $e) {
            return $proposal;
        }
    }
    
    public function updateProposal($proposalId, $data, $file = null, $nim) {
        // Verify ownership
        $proposal = $this->proposalModel->getProposalById($proposalId);
        if (!$proposal || $proposal['nim'] != $nim) {
            return ['success' => false, 'message' => 'Akses ditolak'];
        }
        
        // Handle file upload if provided
        $filePath = $proposal['file_path'];
        
        if ($file && $file['error'] == UPLOAD_ERR_OK) {
            $allowedTypes = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
            $maxSize = 10 * 1024 * 1024;
            
            if (!in_array($file['type'], $allowedTypes)) {
                return ['success' => false, 'message' => 'Hanya file PDF dan DOC/DOCX yang diperbolehkan'];
            }
            
            if ($file['size'] > $maxSize) {
                return ['success' => false, 'message' => 'Ukuran file maksimal 10MB'];
            }
            
            // Upload new file
            $uploadDir = dirname(__DIR__) . '/uploads/' . $proposal['jenis'] . '/';
            $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9\.]/', '_', $file['name']);
            $newFilePath = $uploadDir . $fileName;
            
            if (move_uploaded_file($file['tmp_name'], $newFilePath)) {
                // Delete old file
                $oldFilePath = $uploadDir . $filePath;
                if (file_exists($oldFilePath)) {
                    unlink($oldFilePath);
                }
                $filePath = $fileName;
            }
        }
        
        // Update database
        $query = "UPDATE proposal_skripsi 
                  SET judul = :judul,
                      abstrak = :abstrak,
                      file_path = :file_path,
                      status = 'pending'
                  WHERE id = :id";
        
        try {
            $database = new Database();
            $conn = $database->getConnection();
            
            $stmt = $conn->prepare($query);
            $stmt->execute([
                ':judul' => $data['judul'],
                ':abstrak' => $data['abstrak'],
                ':file_path' => $filePath,
                ':id' => $proposalId
            ]);
            
            return ['success' => true, 'message' => 'Proposal berhasil diperbarui'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Gagal memperbarui proposal: ' . $e->getMessage()];
        }
    }
}
?>