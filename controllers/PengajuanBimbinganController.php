<?php

class PengajuanBimbinganController {
    private $db;
    
    public function __construct() {
        require_once __DIR__ . '/../config/database.php';
        $this->db = new Database();
    }
    
    // Mahasiswa - Get list dosen
    public function getDosenList() {
        $query = "SELECT id, nidn, nama, gelar, bidang_keahlian FROM dosen ORDER BY nama ASC";
        try {
            $conn = $this->db->getConnection();
            $stmt = $conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return [];
        }
    }
    
    // Mahasiswa - Ajukan bimbingan
    public function ajukanBimbingan($mahasiswa_id, $dosen_id, $judul_proposal, $alasan) {
        // Check if already exists
        $queryCheck = "SELECT id FROM pengajuan_bimbingan 
                      WHERE mahasiswa_id = :mhs_id AND dosen_id = :dosen_id 
                      AND status IN ('pending', 'diterima')";
        
        try {
            $conn = $this->db->getConnection();
            $stmtCheck = $conn->prepare($queryCheck);
            $stmtCheck->execute(['mhs_id' => $mahasiswa_id, 'dosen_id' => $dosen_id]);
            
            if ($stmtCheck->rowCount() > 0) {
                return ['success' => false, 'message' => 'Anda sudah memiliki pengajuan atau sudah diterima oleh dosen ini'];
            }
            
            // Insert new pengajuan
            $query = "INSERT INTO pengajuan_bimbingan 
                      (mahasiswa_id, dosen_id, judul_proposal, alasan)
                      VALUES (:mhs_id, :dosen_id, :judul, :alasan)";
            
            $stmt = $conn->prepare($query);
            $result = $stmt->execute([
                'mhs_id' => $mahasiswa_id,
                'dosen_id' => $dosen_id,
                'judul' => $judul_proposal,
                'alasan' => $alasan
            ]);
            
            if ($result) {
                return ['success' => true, 'message' => 'Pengajuan bimbingan berhasil dikirim'];
            } else {
                return ['success' => false, 'message' => 'Gagal mengirim pengajuan'];
            }
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }
    
    // Mahasiswa - Get status pengajuan
    public function getPengajuanByMahasiswa($mahasiswa_id) {
        $query = "SELECT pb.*, d.nama as nama_dosen, d.gelar, d.bidang_keahlian,
                         m.nama as nama_mahasiswa, m.nim
                  FROM pengajuan_bimbingan pb
                  JOIN dosen d ON pb.dosen_id = d.id
                  JOIN mahasiswa m ON pb.mahasiswa_id = m.id
                  WHERE pb.mahasiswa_id = :mhs_id
                  ORDER BY pb.tanggal_ajukan DESC";
        
        try {
            $conn = $this->db->getConnection();
            $stmt = $conn->prepare($query);
            $stmt->execute(['mhs_id' => $mahasiswa_id]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return [];
        }
    }
    
    // Dosen - Get pengajuan bimbingan
    public function getPengajuanByDosen($dosen_id) {
        $query = "SELECT pb.*, m.nama as nama_mahasiswa, m.nim, m.prodi,
                         d.nama as nama_dosen
                  FROM pengajuan_bimbingan pb
                  JOIN mahasiswa m ON pb.mahasiswa_id = m.id
                  JOIN dosen d ON pb.dosen_id = d.id
                  WHERE pb.dosen_id = :dosen_id
                  ORDER BY CASE 
                           WHEN pb.status = 'pending' THEN 1
                           WHEN pb.status = 'diterima' THEN 2
                           ELSE 3
                           END,
                           pb.tanggal_ajukan DESC";
        
        try {
            $conn = $this->db->getConnection();
            $stmt = $conn->prepare($query);
            $stmt->execute(['dosen_id' => $dosen_id]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return [];
        }
    }
    
    // Dosen - Terima pengajuan
    public function terimaPengajuan($pengajuan_id, $dosen_id) {
        $query = "UPDATE pengajuan_bimbingan 
                  SET status = 'diterima', 
                      tanggal_respon = CURRENT_TIMESTAMP
                  WHERE id = :id AND dosen_id = :dosen_id";
        
        try {
            $conn = $this->db->getConnection();
            $stmt = $conn->prepare($query);
            $result = $stmt->execute(['id' => $pengajuan_id, 'dosen_id' => $dosen_id]);
            
            return $result ? 
                ['success' => true, 'message' => 'Pengajuan diterima'] : 
                ['success' => false, 'message' => 'Gagal menerima pengajuan'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
    
    // Dosen - Tolak pengajuan
    public function tolakPengajuan($pengajuan_id, $dosen_id, $catatan) {
        $query = "UPDATE pengajuan_bimbingan 
                  SET status = 'ditolak', 
                      catatan_dosen = :catatan,
                      tanggal_respon = CURRENT_TIMESTAMP
                  WHERE id = :id AND dosen_id = :dosen_id";
        
        try {
            $conn = $this->db->getConnection();
            $stmt = $conn->prepare($query);
            $result = $stmt->execute([
                'id' => $pengajuan_id, 
                'dosen_id' => $dosen_id,
                'catatan' => $catatan
            ]);
            
            return $result ? 
                ['success' => true, 'message' => 'Pengajuan ditolak'] : 
                ['success' => false, 'message' => 'Gagal menolak pengajuan'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
    
    // Get detail pengajuan
    public function getDetailPengajuan($pengajuan_id) {
        $query = "SELECT pb.*, d.nama as nama_dosen, d.gelar, d.bidang_keahlian,
                         m.nama as nama_mahasiswa, m.nim, m.program_studi
                  FROM pengajuan_bimbingan pb
                  JOIN dosen d ON pb.dosen_id = d.id
                  JOIN mahasiswa m ON pb.mahasiswa_id = m.id
                  WHERE pb.id = :id";
        
        try {
            $conn = $this->db->getConnection();
            $stmt = $conn->prepare($query);
            $stmt->execute(['id' => $pengajuan_id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return null;
        }
    }
    
    // Get count pending
    public function getCountPending($dosen_id) {
        $query = "SELECT COUNT(*) as count FROM pengajuan_bimbingan 
                  WHERE dosen_id = :dosen_id AND status = 'pending'";
        
        try {
            $conn = $this->db->getConnection();
            $stmt = $conn->prepare($query);
            $stmt->execute(['dosen_id' => $dosen_id]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['count'] ?? 0;
        } catch (Exception $e) {
            return 0;
        }
    }
}
?>
