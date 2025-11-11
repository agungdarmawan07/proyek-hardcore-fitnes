<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: /hardcore-fitness/auth/login.php?pesan=belum_login");
    exit();
}

function check_role($allowed_roles) {
    if (!in_array($_SESSION['user_type'], $allowed_roles)) {
        header("Location: /hardcore-fitness/auth/login.php?pesan=akses_ditolak");
        exit();
    }
}
?>