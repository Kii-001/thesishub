<?php
require_once __DIR__ . '/../models/UserModel.php';

class AuthController {
    private $userModel;
    
    public function __construct() {
        $this->userModel = new UserModel();
    }
    
    public function login($credentials) {
        $username = trim($credentials['username']);
        
        // Auto-detect role
        $user = $this->userModel->authenticateUser($username, $credentials['password']);
        
        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['nama'] = $user['nama'];
            
            // Set additional session based on role
            if ($user['role'] == 'mahasiswa') {
                $_SESSION['nim'] = $user['nim'];
                $_SESSION['prodi'] = $user['program_studi'];
            } elseif ($user['role'] == 'dosen') {
                $_SESSION['nidn'] = $user['nidn'];
            }
            
            return true;
        }
        
        return false;
    }
    
    public function logout() {
        session_destroy();
        header("Location: " . BASE_URL);
        exit();
    }
}
?>