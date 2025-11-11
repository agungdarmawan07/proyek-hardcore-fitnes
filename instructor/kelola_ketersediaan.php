<?php
$page_title = 'Kelola Ketersediaan';
require_once '../includes/session_check.php';
require_once '../config/database.php';
require_once '../includes/header.php';

check_role(['instructor']);
$user_id = $_SESSION['user_id'];
$pesan = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_ketersediaan'])) {
    $info = $_POST['ketersediaan_info'];
    $stmt = $koneksi->prepare("UPDATE instructors SET ketersediaan_info = ? WHERE user_id = ?");
    $stmt->bind_param("si", $info, $user_id);
    if ($stmt->execute()) {
        $pesan = '<div class="alert alert-success">Informasi ketersediaan berhasil diperbarui.</div>';
    } else {
        $pesan = '<div class="alert alert-danger">Gagal memperbarui informasi.</div>';
    }
}

$stmt_get = $koneksi->prepare("SELECT ketersediaan_info FROM instructors WHERE user_id = ?");
$stmt_get->bind_param("i", $user_id);
$stmt_get->execute();
$current_info = $stmt_get->get_result()->fetch_assoc()['ketersediaan_info'];
?>

<div class="card">
    <h2>Kelola Informasi Ketersediaan</h2>
    <p>Tuliskan informasi ketersediaan Anda di sini. Informasi ini akan ditampilkan kepada member saat mereka akan melakukan booking. Contoh: "Tersedia Senin-Jumat jam 08:00 - 17:00. Weekend libur."</p>
    <?php echo $pesan; ?>
    <form action="kelola_ketersediaan.php" method="POST">
        <div class="form-group">
            <label for="ketersediaan_info">Informasi Ketersediaan Anda</label>
            <textarea name="ketersediaan_info" id="ketersediaan_info" rows="5" class="form-control"><?php echo htmlspecialchars($current_info); ?></textarea>
        </div>
        <button type="submit" name="update_ketersediaan" class="btn btn-primary">Simpan Perubahan</button>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>