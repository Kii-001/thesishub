<?php
require_once __DIR__ . '/../config/database.php';

class DosenModel {
    private $conn;
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    public function getAllDosen() {
        $query = "SELECT d.*, 
                         COUNT(DISTINCT ps.id) as total_bimbingan,
                         COUNT(DISTINCT CASE WHEN ps.status = 'acc' THEN ps.id END) as total_acc
                  FROM dosen d
                  LEFT JOIN proposal_skripsi ps ON d.id = ps.dosen_pembimbing_id
                  GROUP BY d.id
                  ORDER BY d.nama";
        
        $stmt = $this->conn->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getDosenByNIDN($nidn) {
        $query = "SELECT d.*, u.username 
                  FROM dosen d
                  LEFT JOIN users u ON d.user_id = u.id
                  WHERE d.nidn = :nidn";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nidn', $nidn);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function addDosen($data) {
        $this->conn->beginTransaction();
        
        try {
            // Validate required fields
            if (empty($data['nidn']) || empty($data['nama']) || empty($data['password'])) {
                throw new Exception('Data yang diperlukan tidak lengkap');
            }
            
            // First, create user account
            $query1 = "INSERT INTO users (username, password, role) 
                      VALUES (:username, :password, 'dosen')";
            
            $stmt1 = $this->conn->prepare($query1);
            $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
            
            $stmt1->execute([
                ':username' => $data['nidn'],
                ':password' => $hashedPassword
            ]);
            
            $userId = $this->conn->lastInsertId();
            
            if (!$userId) {
                throw new Exception('Gagal membuat akun user');
            }
            
            // Then, insert dosen data with proper parameter binding
            $query2 = "INSERT INTO dosen (nidn, nama, gelar, bidang_keahlian, user_id)
                      VALUES (:nidn, :nama, :gelar, :bidang_keahlian, :user_id)";
            
            $stmt2 = $this->conn->prepare($query2);
            
            $params = [
                ':nidn' => $data['nidn'],
                ':nama' => $data['nama'],
                ':gelar' => $data['gelar'] ?? null,
                ':bidang_keahlian' => $data['bidang_keahlian'] ?? null,
                ':user_id' => $userId
            ];
            
            $stmt2->execute($params);
            
            $this->conn->commit();
            return true;
        } catch (PDOException $e) {
            $this->conn->rollBack();
            error_log('Database Error addDosen: ' . $e->getMessage());
            throw new Exception('Error database: ' . $e->getMessage());
        } catch (Exception $e) {
            $this->conn->rollBack();
            error_log('Error addDosen: ' . $e->getMessage());
            throw $e;
        }
    }
    
    public function updateDosen($nidn, $data) {
        try {
            $query = "UPDATE dosen 
                      SET nama = :nama, 
                          gelar = :gelar,
                          bidang_keahlian = :bidang_keahlian
                      WHERE nidn = :nidn";
            
            $stmt = $this->conn->prepare($query);
            
            $params = [
                ':nidn' => $nidn,
                ':nama' => $data['nama'] ?? null,
                ':gelar' => $data['gelar'] ?? null,
                ':bidang_keahlian' => $data['bidang_keahlian'] ?? null
            ];
            
            return $stmt->execute($params);
        } catch (PDOException $e) {
            error_log('Database Error updateDosen: ' . $e->getMessage());
            return false;
        }
    }
    
    public function deleteDosen($nidn) {
        $this->conn->beginTransaction();
        
        try {
            // Get user_id first
            $query1 = "SELECT user_id FROM dosen WHERE nidn = :nidn";
            $stmt1 = $this->conn->prepare($query1);
            $stmt1->bindParam(':nidn', $nidn);
            $stmt1->execute();
            
            $userId = $stmt1->fetchColumn();
            
            // Update proposals to remove pembimbing reference
            $query2 = "UPDATE proposal_skripsi 
                      SET dosen_pembimbing_id = NULL 
                      WHERE dosen_pembimbing_id IN (SELECT id FROM dosen WHERE nidn = :nidn)";
            
            $stmt2 = $this->conn->prepare($query2);
            $stmt2->bindParam(':nidn', $nidn);
            $stmt2->execute();
            
            // Delete dosen
            $query3 = "DELETE FROM dosen WHERE nidn = :nidn";
            $stmt3 = $this->conn->prepare($query3);
            $stmt3->bindParam(':nidn', $nidn);
            $stmt3->execute();
            
            // Delete user account
            $query4 = "DELETE FROM users WHERE id = :user_id";
            $stmt4 = $this->conn->prepare($query4);
            $stmt4->bindParam(':user_id', $userId);
            $stmt4->execute();
            
            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }
}
?>