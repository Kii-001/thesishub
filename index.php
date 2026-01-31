<?php
require_once 'config/config.php';
if (isset($_SESSION['user_id'])) {
    redirectBasedOnRole($_SESSION['role']);
}

include 'views/public/landing.php';
?>