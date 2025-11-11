<?php
$page_title = 'Dashboard Member';
require_once '../includes/session_check.php';
require_once '../config/database.php';
require_once '../includes/header.php';
require_once '../includes/functions.php';

check_role(['member']);
$user_id = $_SESSION['user_id'];

// Panggil fungsi untuk auto-update kategori jika diperlukan
checkAndAutoUpdateCategory($user_id, $koneksi);

// PERBAIKAN: Menggunakan 'user_id' pada query data member
$query_member_data = "SELECT u.nama_lengkap, m.* FROM users u JOIN members m ON u.user_id = m.user_id WHERE u.user_id = ?";
$stmt_member_data = $koneksi->prepare($query_member_data);
$stmt_member_data->bind_param("i", $user_id);
$stmt_member_data->execute();
$result = $stmt_member_data->get_result()->fetch_assoc();

$nama_member = htmlspecialchars($result['nama_lengkap']);
$kategori = htmlspecialchars($result['kategori']);
$status_verifikasi = $result['status_verifikasi'];
$masa_aktif_hingga = $result['masa_aktif_hingga'];

// PERBAIKAN: Menggunakan 'package_id' pada query konfirmasi
$stmt_konfirmasi = $koneksi->prepare("SELECT pc.*, pkg.nama_paket 
                                      FROM payment_confirmations pc
                                      JOIN packages pkg ON pc.package_id = pkg.package_id
                                      WHERE pc.member_id = ? AND pc.status IN ('pending', 'rejected') 
                                      ORDER BY pc.created_at DESC");
$stmt_konfirmasi->bind_param("i", $user_id);
$stmt_konfirmasi->execute();
$konfirmasi_list = $stmt_konfirmasi->get_result();


$notif_masa_aktif = '';
if ($masa_aktif_hingga && (new DateTime() < new DateTime($masa_aktif_hingga))) {
    $today = new DateTime();
    $expiry_date = new DateTime($masa_aktif_hingga);
    $interval = $today->diff($expiry_date);
    $days_left = (int)$interval->format('%r%a');
    if ($days_left <= 7) {
        $notif_masa_aktif = '<div class="alert alert-warning">Perhatian! Masa aktif keanggotaan Anda akan berakhir dalam ' . ($days_left + 1) . ' hari. Segera lakukan <a href="perpanjang_membership.php">perpanjangan</a>.</div>';
    }
} else {
    $notif_masa_aktif = '<div class="alert alert-danger">Anda belum memiliki keanggotaan aktif atau masa aktif telah berakhir. Silakan lakukan perpanjangan di menu <a href="perpanjang_membership.php">Perpanjang Membership</a>.</div>';
}
?>

<h1>Selamat Datang, <?php echo $nama_member; ?>!</h1>
<p class="subtitle" style="text-align:left; margin: -0.5rem 0 1.5rem 0;">Ini adalah pusat kendali untuk semua aktivitas Anda di Hardcore Fitness.</p>

<?php 
while ($konfirmasi = $konfirmasi_list->fetch_assoc()) {
    if ($konfirmasi['status'] == 'pending') {
        echo '<div class="alert alert-info">Konfirmasi pembayaran Anda untuk paket <strong>' . htmlspecialchars($konfirmasi['nama_paket']) . '</strong> sedang menunggu persetujuan admin.</div>';
    } elseif ($konfirmasi['status'] == 'rejected') {
        echo '<div class="alert alert-danger">Konfirmasi pembayaran Anda untuk paket <strong>' . htmlspecialchars($konfirmasi['nama_paket']) . '</strong> ditolak oleh admin. Alasan: ' . htmlspecialchars($konfirmasi['catatan_admin']) . '. Silakan hubungi admin atau lakukan konfirmasi ulang.</div>';
    }
}

if ($status_verifikasi == 'pending') { echo '<div class="alert alert-info">Verifikasi kartu mahasiswa Anda sedang dalam proses peninjauan oleh admin.</div>'; } 
elseif ($status_verifikasi == 'rejected') { echo '<div class="alert alert-danger">Verifikasi kartu mahasiswa Anda ditolak. Anda tetap berada pada kategori Umum. Silakan unggah kartu yang valid di halaman <a href="profil.php">Profil</a>.</div>'; }

echo $notif_masa_aktif; 
?>

<div class="dashboard-grid">
    <div class="stat-card">
        <h3>Status Membership</h3>
        <p style="font-size: 1.8rem; color: var(--text-color);"><?php echo $masa_aktif_hingga && (new DateTime() < new DateTime($masa_aktif_hingga)) ? 'Aktif' : 'Tidak Aktif'; ?></p>
    </div>
    <div class="stat-card">
        <h3>Kategori Anda</h3>
        <p style="font-size: 1.8rem; color: var(--text-color);"><?php echo $kategori; ?></p>
    </div>
    <div class="stat-card">
        <h3>Sisa Masa Aktif</h3>
        <div id="countdown">Memuat...</div>
    </div>
</div>

<div class="card" style="margin-top: 2rem;">
    <h2>Menu Navigasi</h2>
    <div class="action-grid">
        <a href="perpanjang_membership.php" class="action-card">
            <div class="action-icon">🔄</div>
            <h3>Perpanjang Membership</h3>
            <p>Lihat paket, lakukan pembayaran, dan konfirmasi di sini.</p>
        </a>
        <a href="booking_instruktur.php" class="action-card">
            <div class="action-icon">📅</div>
            <h3>Booking Instruktur</h3>
            <p>Jadwalkan sesi latihan personal dengan instruktur kami.</p>
        </a>
        <a href="riwayat_pembayaran.php" class="action-card">
            <div class="action-icon">📜</div>
            <h3>Riwayat Pembayaran</h3>
            <p>Lihat semua catatan transaksi dan unduh laporan Anda.</p>
        </a>
        <a href="profil.php" class="action-card">
            <div class="action-icon">👤</div>
            <h3>Profil & Verifikasi</h3>
            <p>Kelola data diri dan ajukan verifikasi status mahasiswa.</p>
        </a>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const targetDateStr = "<?php echo $masa_aktif_hingga; ?>";
    const countdownElement = document.getElementById('countdown');

    if (!targetDateStr || new Date() > new Date(targetDateStr + "T23:59:59")) {
        countdownElement.innerHTML = "Tidak Aktif";
        countdownElement.classList.add('expired');
        return;
    }

    const targetDate = new Date(targetDateStr + "T23:59:59").getTime();

    const countdownInterval = setInterval(function() {
        const now = new Date().getTime();
        const distance = targetDate - now;

        if (distance < 0) {
            clearInterval(countdownInterval);
            countdownElement.innerHTML = "Telah Berakhir";
            countdownElement.classList.add('expired');
            return;
        }

        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        countdownElement.innerHTML = `${days}d ${hours}h ${minutes}m ${seconds}s`;
        countdownElement.classList.remove('expired');

    }, 1000);
});
</script>

<?php require_once '../includes/footer.php'; ?>