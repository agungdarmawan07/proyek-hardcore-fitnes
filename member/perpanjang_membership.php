<?php
$page_title = 'Perpanjang Membership';
require_once '../includes/session_check.php';
require_once '../config/database.php';
require_once '../includes/header.php';
require_once '../includes/functions.php';

check_role(['member']);
$user_id = $_SESSION['user_id'];

$stmt_cat = $koneksi->prepare("SELECT kategori FROM members WHERE user_id = ?");
$stmt_cat->bind_param("i", $user_id);
$stmt_cat->execute();
$member = $stmt_cat->get_result()->fetch_assoc();
$kategori_member = $member['kategori'];

$stmt_pkg = $koneksi->prepare("SELECT * FROM packages WHERE kategori_member = ? ORDER BY durasi_bulan");
$stmt_pkg->bind_param("s", $kategori_member);
$stmt_pkg->execute();
$packages = $stmt_pkg->get_result();
?>

<div class="card">
    <h1>Pilih Paket Membership Anda</h1>
    <p>Paket yang tersedia disesuaikan dengan kategori Anda saat ini: <strong><?php echo htmlspecialchars($kategori_member); ?></strong>.</p>
    <div class="alert alert-info">
        <strong>Proses Perpanjangan:</strong>
        <ol style="margin-left: 20px; margin-top: 10px;">
            <li>Lakukan pembayaran sejumlah harga paket ke rekening gym.</li>
            <li>Pilih paket yang Anda inginkan di bawah ini, lalu klik "Konfirmasi Pembayaran".</li>
            <li>Unggah bukti transfer Anda. Admin akan memverifikasi dan mengaktifkan paket Anda.</li>
        </ol>
    </div>
</div>

<div class="pricing-grid">
    <?php if ($packages->num_rows > 0): ?>
        <?php while($pkg = $packages->fetch_assoc()): ?>
        <div class="pricing-card">
            <div class="pricing-header">
                <h4><?php echo htmlspecialchars($pkg['nama_paket']); ?></h4>
            </div>
            <div class="pricing-body">
                <div class="price"><?php echo formatRupiah($pkg['harga']); ?></div>
                <p>Durasi: <?php echo $pkg['durasi_bulan']; ?> Bulan</p>
                
                <a href="konfirmasi_pembayaran.php?package_id=<?php echo $pkg['package_id']; ?>" class="btn btn-success" style="margin-top: 1rem;">
                    Konfirmasi Pembayaran
                </a>
            </div>
        </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>Tidak ada paket yang tersedia untuk kategori Anda saat ini.</p>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>