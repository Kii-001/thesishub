<?php
session_start();

// Konfigurasi dasar
define('BASE_URL', 'http://localhost/itbi-monitoring/');
define('SITE_NAME', 'ITBI Monitoring System');
define('UPLOAD_PATH', dirname(__DIR__) . '/uploads/');

// Auto-load classes
spl_autoload_register(function ($class_name) {
    $directories = [
        'models/',
        'controllers/',
        'config/'
    ];
    
    foreach ($directories as $directory) {
        $file = __DIR__ . '/../' . $directory . $class_name . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Redirect jika tidak login
function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: " . BASE_URL . "index.php");
        exit();
    }
}

// Redirect berdasarkan role
function redirectBasedOnRole($role) {
    switch ($role) {
        case 'admin':
            header("Location: " . BASE_URL . "views/admin/dashboard.php");
            break;
        case 'dosen':
            header("Location: " . BASE_URL . "views/dosen/dashboard.php");
            break;
        case 'mahasiswa':
            header("Location: " . BASE_URL . "views/mahasiswa/dashboard.php");
            break;
        default:
            header("Location: " . BASE_URL . "index.php");
    }
    exit();
}
?>