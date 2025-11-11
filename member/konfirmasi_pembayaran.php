<?php
$page_title = 'Konfirmasi Pembayaran';
require_once '../includes/session_check.php';
require_once '../config/database.php';
require_once '../includes/header.php';
require_once '../includes/functions.php';

check_role(['member']);
$member_id = $_SESSION['user_id'];
$pesan = '';

if (!isset($_GET['package_id'])) {
    header("Location: perpanjang_membership.php");
    exit();
}

$package_id = $_GET['package_id'];
$stmt_pkg = $koneksi->prepare("SELECT * FROM packages WHERE package_id = ?");
$stmt_pkg->bind_param("i", $package_id);
$stmt_pkg->execute();
$package = $stmt_pkg->get_result()->fetch_assoc();

if (!$package) {
    echo "Paket tidak ditemukan.";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['konfirmasi'])) {
    $jumlah_bayar = $_POST['jumlah_bayar'];
    $tanggal_bayar = $_POST['tanggal_bayar'];
    $bukti_pembayaran = $_FILES['bukti_pembayaran'];

    $target_dir = "../uploads/payment_proofs/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0755, true);
    }
    $file_extension = pathinfo($bukti_pembayaran["name"], PATHINFO_EXTENSION);
    $target_file = $target_dir . "proof_" . $member_id . "_" . time() . "." . $file_extension;
    $db_path = "uploads/payment_proofs/proof_" . $member_id . "_" . time() . "." . $file_extension;

    $allowed_types = ['jpg', 'jpeg', 'png', 'pdf'];
    if (!in_array(strtolower($file_extension), $allowed_types)) {
        $pesan = '<div class="alert alert-danger">Format file tidak didukung. Harap unggah JPG, PNG, atau PDF.</div>';
    } elseif ($bukti_pembayaran["size"] > 2000000) { // 2MB limit
        $pesan = '<div class="alert alert-danger">Ukuran file terlalu besar. Maksimal 2MB.</div>';
    } else {
        if (move_uploaded_file($bukti_pembayaran["tmp_name"], $target_file)) {
            $stmt = $koneksi->prepare("INSERT INTO payment_confirmations (member_id, package_id, jumlah_bayar, tanggal_bayar, bukti_pembayaran_path) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("iidss", $member_id, $package_id, $jumlah_bayar, $tanggal_bayar, $db_path);
            
            if ($stmt->execute()) {
                $pesan = '<div class="alert alert-success">Konfirmasi pembayaran berhasil dikirim. Admin akan segera memverifikasinya. <a href="riwayat_pembayaran.php">Lihat Riwayat</a>.</div>';
            } else {
                $pesan = '<div class="alert alert-danger">Gagal mengirim konfirmasi. Silakan coba lagi.</div>';
            }
        } else {
            $pesan = '<div class="alert alert-danger">Gagal mengunggah file.</div>';
        }
    }
}
?>

<div class="card">
    <h2>Konfirmasi Pembayaran Paket</h2>
    <p>Anda akan melakukan konfirmasi untuk paket: <strong><?php echo htmlspecialchars($package['nama_paket']); ?></strong></p>
    <p>Total yang harus dibayar: <strong style="color:var(--primary-color);"><?php echo formatRupiah($package['harga']); ?></strong></p>
    <hr>
    <h4>Informasi Transfer</h4>
    <p>Silakan lakukan transfer ke rekening berikut:</p>
    <ul>
        <li><strong>Bank:</strong> BCA</li>
        <li><strong>No. Rekening:</strong> 1234567890</li>
        <li><strong>Atas Nama:</strong> Hardcore Fitness Center</li>
    </ul>
    <p>Setelah melakukan transfer, harap isi formulir di bawah ini.</p>
</div>

<div class="card">
    <h3>Formulir Konfirmasi</h3>
    <?php echo $pesan; ?>
    <?php if (strpos($pesan, 'berhasil') === false): ?>
    <form action="konfirmasi_pembayaran.php?package_id=<?php echo $package_id; ?>" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="jumlah_bayar">Jumlah yang Ditransfer (Rp)</label>
            <input type="number" name="jumlah_bayar" class="form-control" value="<?php echo $package['harga']; ?>" required>
        </div>
        <div class="form-group">
            <label for="tanggal_bayar">Tanggal Transfer</label>
            <input type="date" name="tanggal_bayar" class="form-control" required max="<?php echo date('Y-m-d'); ?>">
        </div>
        <div class="form-group">
            <label for="bukti_pembayaran">Unggah Bukti Pembayaran</label>
            <input type="file" name="bukti_pembayaran" class="form-control" required>
            <small>Format: JPG, PNG, PDF. Ukuran Maks: 2MB.</small>
        </div>
        <button type="submit" name="konfirmasi" class="btn btn-primary">Kirim Konfirmasi</button>
    </form>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>