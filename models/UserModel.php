<?php
require_once __DIR__ . '/../config/database.php';

class UserModel {
    private $conn;
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    public function authenticateUser($username, $password) {
        // Cek apakah input adalah NIM (8 digit)
        if (preg_match('/^\d{8}$/', $username)) {
            $query = "SELECT u.*, m.nim, m.nama, m.program_studi 
                     FROM users u 
                     JOIN mahasiswa m ON u.id = m.user_id 
                     WHERE m.nim = :username";
        } 
        // Cek apakah input adalah NIDN
        elseif (preg_match('/^\d{10,}$/', $username)) {
            $query = "SELECT u.*, d.nidn, d.nama 
                     FROM users u 
                     JOIN dosen d ON u.id = d.user_id 
                     WHERE d.nidn = :username";
        }
        // Default: cek username admin
        else {
            $query = "SELECT u.*, 'Admin' as nama FROM users u WHERE u.username = :username";
        }
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Verify password
            if (password_verify($password, $user['password'])) {
                return $user;
            }
        }
        
        return false;
    }
    
    public function getUserRole($userId) {
        $query = "SELECT role FROM users WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $userId);
        $stmt->execute();
        
        return $stmt->fetchColumn();
    }
}
?>