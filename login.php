<?php
require_once 'config/config.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    redirectBasedOnRole($_SESSION['role']);
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    require_once 'controllers/AuthController.php';
    
    $authController = new AuthController();
    
    if ($authController->login($_POST)) {
        redirectBasedOnRole($_SESSION['role']);
    } else {
        $error = 'Username/NIM/NIDN atau password salah';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ITBI Monitoring</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
    <style>
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        }
        
        .login-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(178, 34, 34, 0.15);
            padding: 40px;
            width: 100%;
            max-width: 450px;
            animation: fadeIn 0.5s ease;
        }
        
        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .login-header h3 {
            color: var(--firebrick);
            margin-bottom: 10px;
        }
        
        .login-header p {
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        .role-info {
            background: var(--light-gray);
            border-radius: 8px;
            padding: 15px;
            margin-top: 20px;
            border-left: 4px solid var(--firebrick);
        }
        
        .role-info h6 {
            color: var(--dark-red);
            margin-bottom: 10px;
        }
        
        .role-info ul {
            margin: 0;
            padding-left: 20px;
        }
        
        .role-info li {
            font-size: 0.85rem;
            margin-bottom: 5px;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h3>ITBI Monitoring System</h3>
                <p>Login ke sistem monitoring proposal & skripsi</p>
            </div>
            
            <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="mb-3">
                    <label for="username" class="form-label">Username / NIM / NIDN</label>
                    <input type="text" 
                           class="form-control" 
                           id="username" 
                           name="username" 
                           placeholder="Masukkan username, NIM (8 digit), atau NIDN"
                           required
                           autofocus>
                </div>
                
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" 
                           class="form-control" 
                           id="password" 
                           name="password" 
                           placeholder="Masukkan password"
                           required>
                </div>
                
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-lg">Login</button>
                </div>
            </form>
            
            <div class="role-info">
                <h6>Info Login:</h6>
                <ul>
                    <li><strong>Admin:</strong> Masukkan username</li>
                    <li><strong>Mahasiswa:</strong> Masukkan NIM (8 digit)</li>
                    <li><strong>Dosen:</strong> Masukkan NIDN</li>
                </ul>
                <p class="mb-0 text-muted">Sistem akan otomatis mendeteksi role Anda</p>
            </div>
            
            <div class="text-center mt-4">
                <a href="<?php echo BASE_URL; ?>" class="text-decoration-none">
                    <i class="bi bi-arrow-left"></i> Kembali ke halaman utama
                </a>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>