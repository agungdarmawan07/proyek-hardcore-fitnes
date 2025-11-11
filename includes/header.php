<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$base_path = '/hardcore-fitness';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - Hardcore Fitness' : 'Hardcore Fitness'; ?></title>
    <link rel="stylesheet" href="<?php echo $base_path; ?>/assets/css/style.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    </head>
<body>
    <nav class="navbar">
        <a href="<?php echo $base_path; ?>/index.php" class="logo">HardcoreFitness</a>
        <ul>
            <?php if (isset($_SESSION['user_id'])): ?>
                <?php if ($_SESSION['user_type'] == 'admin'): ?>
                    <li><a href="<?php echo $base_path; ?>/admin/index.php">Dashboard</a></li>
                    <li><a href="<?php echo $base_path; ?>/admin/kelola_member.php">Member</a></li>
                    <li><a href="<?php echo $base_path; ?>/admin/kelola_instruktur.php">Instruktur</a></li>
                    <li><a href="<?php echo $base_path; ?>/admin/verifikasi_mahasiswa.php">Verifikasi</a></li>
                <?php elseif ($_SESSION['user_type'] == 'member'): ?>
                    <li><a href="<?php echo $base_path; ?>/member/index.php">Dashboard</a></li>
                    <li><a href="<?php echo $base_path; ?>/member/perpanjang_membership.php">Perpanjang</a></li>
                    <li><a href="<?php echo $base_path; ?>/member/booking_instruktur.php">Booking</a></li>
                    <li><a href="<?php echo $base_path; ?>/member/profil.php">Profil</a></li>
                <?php elseif ($_SESSION['user_type'] == 'instructor'): ?>
                    <li><a href="<?php echo $base_path; ?>/instructor/index.php">Dashboard</a></li>
                    <li><a href="<?php echo $base_path; ?>/instructor/jadwal_saya.php">Jadwal</a></li>
                <?php endif; ?>
                <li><a href="<?php echo $base_path; ?>/auth/logout.php" class="btn-logout">Logout</a></li>
            <?php else: ?>
                <li><a href="<?php echo $base_path; ?>/index.php">Home</a></li>
                <li><a href="<?php echo $base_path; ?>/auth/login.php">Login</a></li>
                <li><a href="<?php echo $base_path; ?>/auth/register.php">Register</a></li>
            <?php endif; ?>
        </ul>
    </nav>
    <main class="container"></main>