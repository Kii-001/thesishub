<?php
require_once __DIR__ . '/../config/database.php';

class ProfileController {
    private $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    // Mahasiswa Profile
    public function getMahasiswaProfile($nim) {
        $query = "SELECT * FROM mahasiswa WHERE nim = :nim";
        try {
            $conn = $this->db->getConnection();
            $stmt = $conn->prepare($query);
            $stmt->execute(['nim' => $nim]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return null;
        }
    }
    
    public function updateMahasiswaProfile($nim, $data) {
        $query = "UPDATE mahasiswa SET 
                  nama = :nama,
                  no_telepon = :no_telepon,
                  email = :email,
                  alamat = :alamat,
                  tgl_lahir = :tgl_lahir
                  WHERE nim = :nim";
        
        try {
            $conn = $this->db->getConnection();
            $stmt = $conn->prepare($query);
            
            return $stmt->execute([
                'nim' => $nim,
                'nama' => $data['nama'],
                'no_telepon' => $data['no_telepon'],
                'email' => $data['email'],
                'alamat' => $data['alamat'],
                'tgl_lahir' => $data['tgl_lahir']
            ]);
        } catch (Exception $e) {
            return false;
        }
    }
    
    public function updateMahasiswaFoto($nim, $fotoPath) {
        $query = "UPDATE mahasiswa SET foto_profil = :foto WHERE nim = :nim";
        
        try {
            $conn = $this->db->getConnection();
            $stmt = $conn->prepare($query);
            
            return $stmt->execute([
                'nim' => $nim,
                'foto' => $fotoPath
            ]);
        } catch (Exception $e) {
            return false;
        }
    }
    
    // Dosen Profile
    public function getDosenProfile($nidn) {
        $query = "SELECT * FROM dosen WHERE nidn = :nidn";
        try {
            $conn = $this->db->getConnection();
            $stmt = $conn->prepare($query);
            $stmt->execute(['nidn' => $nidn]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return null;
        }
    }
    
    public function updateDosenProfile($nidn, $data) {
        $query = "UPDATE dosen SET 
                  nama = :nama,
                  gelar = :gelar,
                  bidang_keahlian = :bidang_keahlian,
                  no_telepon = :no_telepon,
                  email = :email,
                  alamat = :alamat,
                  tgl_lahir = :tgl_lahir,
                  no_induk_pegawai = :no_induk_pegawai
                  WHERE nidn = :nidn";
        
        try {
            $conn = $this->db->getConnection();
            $stmt = $conn->prepare($query);
            
            return $stmt->execute([
                'nidn' => $nidn,
                'nama' => $data['nama'],
                'gelar' => $data['gelar'],
                'bidang_keahlian' => $data['bidang_keahlian'],
                'no_telepon' => $data['no_telepon'],
                'email' => $data['email'],
                'alamat' => $data['alamat'],
                'tgl_lahir' => $data['tgl_lahir'],
                'no_induk_pegawai' => $data['no_induk_pegawai']
            ]);
        } catch (Exception $e) {
            return false;
        }
    }
    
    public function updateDosenFoto($nidn, $fotoPath) {
        $query = "UPDATE dosen SET foto_profil = :foto WHERE nidn = :nidn";
        
        try {
            $conn = $this->db->getConnection();
            $stmt = $conn->prepare($query);
            
            return $stmt->execute([
                'nidn' => $nidn,
                'foto' => $fotoPath
            ]);
        } catch (Exception $e) {
            return false;
        }
    }
    
    // Upload profile picture
    public function uploadProfilePicture($file, $userId, $type = 'mahasiswa') {
        // Validate file
        $allowedMimes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
        $maxSize = 5 * 1024 * 1024; // 5MB
        
        if (!in_array($file['type'], $allowedMimes)) {
            return ['success' => false, 'message' => 'Hanya file gambar (JPG, PNG, GIF) yang diperbolehkan'];
        }
        
        if ($file['size'] > $maxSize) {
            return ['success' => false, 'message' => 'Ukuran file maksimal 5MB'];
        }
        
        // Create upload directory if not exists
        $uploadDir = dirname(__DIR__) . '/uploads/profil/' . $type . '/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        // Generate unique filename
        $fileExt = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = $userId . '_' . time() . '.' . $fileExt;
        $filePath = $uploadDir . $filename;
        
        // Move file
        if (move_uploaded_file($file['tmp_name'], $filePath)) {
            $relativePath = 'uploads/profil/' . $type . '/' . $filename;
            return ['success' => true, 'path' => $relativePath];
        } else {
            return ['success' => false, 'message' => 'Gagal mengunggah file'];
        }
    }
    
    // Get profile data by ID (for viewing other profiles)
    public function getDosenProfileById($dosenId) {
        $query = "SELECT * FROM dosen WHERE id = :id";
        try {
            $conn = $this->db->getConnection();
            $stmt = $conn->prepare($query);
            $stmt->execute(['id' => $dosenId]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return null;
        }
    }
    
    public function getMahasiswaProfileById($mahasiswaId) {
        $query = "SELECT * FROM mahasiswa WHERE id = :id";
        try {
            $conn = $this->db->getConnection();
            $stmt = $conn->prepare($query);
            $stmt->execute(['id' => $mahasiswaId]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return null;
        }
    }
}
?>
