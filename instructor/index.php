<?php
$page_title = 'Dashboard Instruktur';
require_once '../includes/session_check.php';
require_once '../config/database.php';
require_once '../includes/header.php';
require_once '../includes/functions.php';

check_role(['instructor']);
$user_id = $_SESSION['user_id'];

// PERBAIKAN: Mengganti semua 'u.id' menjadi 'u.user_id'
$stmt = $koneksi->prepare("SELECT u.nama_lengkap, u.email, i.spesialisasi, i.harga_per_sesi 
                           FROM users u 
                           JOIN instructors i ON u.user_id = i.user_id 
                           WHERE u.user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$instructor = $stmt->get_result()->fetch_assoc();

$new_bookings_result = $koneksi->query("SELECT COUNT(*) as total FROM bookings WHERE instructor_id = $user_id AND status = 'pending'");
$new_bookings = $new_bookings_result ? $new_bookings_result->fetch_assoc()['total'] : 0;
?>

<div class="card">
    <h1>Selamat Datang, Instruktur <?php echo htmlspecialchars($instructor['nama_lengkap']); ?>!</h1>
<p class="subtitle" style="text-align:left; margin: -0.5rem 0 1.5rem 0;">Kelola jadwal dan ketersediaan Anda di sini.</p>

<?php if ($new_bookings > 0): ?>
<div class="alert alert-info">
    Anda memiliki <strong><?php echo $new_bookings; ?></strong> permintaan booking baru yang menunggu konfirmasi. Silakan cek di halaman <a href="jadwal_saya.php">Jadwal Saya</a>.
</div>
<?php endif; ?>

<div class="dashboard-grid" style="grid-template-columns: 2fr 1fr;">
    <div class="card">
        <h3>Profil Anda</h3>
        <table class="table">
            <tr><th style="width: 150px;">Nama</th><td><?php echo htmlspecialchars($instructor['nama_lengkap']); ?></td></tr>
            <tr><th>Email</th><td><?php echo htmlspecialchars($instructor['email']); ?></td></tr>
            <tr><th>Spesialisasi</th><td><?php echo htmlspecialchars($instructor['spesialisasi']); ?></td></tr>
            <tr><th>Tarif per Sesi</th><td><?php echo formatRupiah($instructor['harga_per_sesi']); ?></td></tr>
        </table>
    </div>
    
    <div class="card">
        <h3>Aksi Cepat</h3>
        <div class="action-grid-vertical">
            <a href="jadwal_saya.php" class="action-card">
                <div class="action-icon">📅</div>
                <h3>Lihat Jadwal Booking</h3>
                <p>Konfirmasi atau batalkan permintaan sesi dari member.</p>
            </a>
            <a href="kelola_ketersediaan.php" class="action-card">
                <div class="action-icon">✍️</div>
                <h3>Kelola Ketersediaan</h3>
                <p>Perbarui informasi jadwal kapan Anda tersedia untuk sesi.</p>
            </a>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>