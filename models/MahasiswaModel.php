<?php
require_once __DIR__ . '/../config/database.php';

class MahasiswaModel {
    private $conn;
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    public function getAllMahasiswa() {
        $query = "SELECT m.*, COUNT(ps.id) as total_proposal
                  FROM mahasiswa m
                  LEFT JOIN proposal_skripsi ps ON m.id = ps.mahasiswa_id
                  GROUP BY m.id
                  ORDER BY m.nama";
        
        $stmt = $this->conn->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getMahasiswaByNIM($nim) {
        $query = "SELECT m.*, u.username 
                  FROM mahasiswa m
                  LEFT JOIN users u ON m.user_id = u.id
                  WHERE m.nim = :nim";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nim', $nim);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function addMahasiswa($data) {
        $this->conn->beginTransaction();
        
        try {
            // Validate required fields
            if (empty($data['nim']) || empty($data['nama']) || empty($data['password'])) {
                throw new Exception('Data yang diperlukan tidak lengkap');
            }
            
            // First, create user account
            $query1 = "INSERT INTO users (username, password, role) 
                      VALUES (:username, :password, 'mahasiswa')";
            
            $stmt1 = $this->conn->prepare($query1);
            $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
            
            $stmt1->execute([
                ':username' => $data['nim'],
                ':password' => $hashedPassword
            ]);
            
            $userId = $this->conn->lastInsertId();
            
            if (!$userId) {
                throw new Exception('Gagal membuat akun user');
            }
            
            // Then, insert mahasiswa data
            $query2 = "INSERT INTO mahasiswa (nim, nama, program_studi, semester, tahun_masuk, user_id)
                      VALUES (:nim, :nama, :program_studi, :semester, :tahun_masuk, :user_id)";
            
            $stmt2 = $this->conn->prepare($query2);
            
            $stmt2->execute([
                ':nim' => $data['nim'],
                ':nama' => $data['nama'],
                ':program_studi' => $data['program_studi'] ?? null,
                ':semester' => $data['semester'] ?? null,
                ':tahun_masuk' => $data['tahun_masuk'] ?? null,
                ':user_id' => $userId
            ]);
            
            $this->conn->commit();
            return true;
        } catch (PDOException $e) {
            $this->conn->rollBack();
            error_log('Database Error addMahasiswa: ' . $e->getMessage());
            return false;
        } catch (Exception $e) {
            $this->conn->rollBack();
            error_log('Error addMahasiswa: ' . $e->getMessage());
            return false;
        }
    }
    
    public function updateMahasiswa($nim, $data) {
        try {
            $query = "UPDATE mahasiswa 
                      SET nama = :nama, 
                          program_studi = :program_studi,
                          semester = :semester,
                          tahun_masuk = :tahun_masuk
                      WHERE nim = :nim";
            
            $stmt = $this->conn->prepare($query);
            
            $params = [
                ':nim' => $nim,
                ':nama' => $data['nama'] ?? null,
                ':program_studi' => $data['program_studi'] ?? null,
                ':semester' => $data['semester'] ?? null,
                ':tahun_masuk' => $data['tahun_masuk'] ?? null
            ];
            
            return $stmt->execute($params);
        } catch (PDOException $e) {
            error_log('Database Error updateMahasiswa: ' . $e->getMessage());
            return false;
        }
    }
    
    public function deleteMahasiswa($nim) {
        $this->conn->beginTransaction();
        
        try {
            // Get user_id first
            $query1 = "SELECT user_id FROM mahasiswa WHERE nim = :nim";
            $stmt1 = $this->conn->prepare($query1);
            $stmt1->bindParam(':nim', $nim);
            $stmt1->execute();
            
            $userId = $stmt1->fetchColumn();
            
            // Delete mahasiswa (cascade will handle proposals)
            $query2 = "DELETE FROM mahasiswa WHERE nim = :nim";
            $stmt2 = $this->conn->prepare($query2);
            $stmt2->bindParam(':nim', $nim);
            $stmt2->execute();
            
            // Delete user account
            $query3 = "DELETE FROM users WHERE id = :user_id";
            $stmt3 = $this->conn->prepare($query3);
            $stmt3->bindParam(':user_id', $userId);
            $stmt3->execute();
            
            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }
}
?>