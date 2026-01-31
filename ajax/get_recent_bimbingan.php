<?php
require_once '../config/config.php';
requireLogin();

if ($_SESSION['role'] != 'dosen') {
    die('Akses ditolak');
}

require_once '../controllers/DosenController.php';
$dosenController = new DosenController();

$limit = $_GET['limit'] ?? 5;
$bimbingan = $dosenController->getBimbinganHistory($_SESSION['nidn'], $limit);

if (count($bimbingan) > 0) {
    echo '<div class="list-group">';
    foreach ($bimbingan as $item) {
        $progressClass = '';
        if ($item['progress'] >= 80) {
            $progressClass = 'success';
        } elseif ($item['progress'] >= 50) {
            $progressClass = 'warning';
        } else {
            $progressClass = 'danger';
        }
        
        echo '<div class="list-group-item list-group-item-action">';
        echo '<div class="d-flex w-100 justify-content-between">';
        echo '<h6 class="mb-1">' . htmlspecialchars($item['judul']) . '</h6>';
        echo '<small>' . date('d/m/Y', strtotime($item['tanggal_bimbingan'])) . '</small>';
        echo '</div>';
        echo '<p class="mb-1">' . htmlspecialchars($item['materi']) . '</p>';
        echo '<small class="text-muted">Mahasiswa: ' . htmlspecialchars($item['nama_mahasiswa']) . ' (' . $item['nim'] . ')</small>';
        echo '<div class="mt-2 d-flex justify-content-between align-items-center">';
        echo '<div class="progress" style="width: 60%; height: 10px;">';
        echo '<div class="progress-bar bg-' . $progressClass . '" role="progressbar" style="width: ' . $item['progress'] . '%"></div>';
        echo '</div>';
        echo '<span class="badge bg-' . $progressClass . '">' . $item['progress'] . '%</span>';
        echo '</div>';
        echo '</div>';
    }
    echo '</div>';
} else {
    echo '<div class="alert alert-info text-center mb-0">';
    echo 'Belum ada data bimbingan';
    echo '</div>';
}
?>