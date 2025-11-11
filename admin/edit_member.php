<?php
$page_title = 'Edit Data Member';
require_once '../includes/session_check.php';
require_once '../config/database.php';
require_once '../includes/header.php';

check_role(['admin']);
$pesan = '';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: kelola_member.php");
    exit();
}
$member_id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_member'])) {
    $nama_lengkap = $_POST['nama_lengkap'];
    $email = $_POST['email'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $password = $_POST['password']; 
    $kategori = $_POST['kategori'];
    $masa_aktif_hingga = !empty($_POST['masa_aktif_hingga']) ? $_POST['masa_aktif_hingga'] : null;

    $koneksi->begin_transaction();
    try {
        $sql_user = "UPDATE users SET nama_lengkap = ?, email = ?, tanggal_lahir = ?" . (!empty($password) ? ", password = ?" : "") . " WHERE user_id = ?";
        $stmt_user = $koneksi->prepare($sql_user);
        if (!empty($password)) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt_user->bind_param("ssssi", $nama_lengkap, $email, $tanggal_lahir, $hashed_password, $member_id);
        } else {
            $stmt_user->bind_param("sssi", $nama_lengkap, $email, $tanggal_lahir, $member_id);
        }
        $stmt_user->execute();

        $stmt_member = $koneksi->prepare("UPDATE members SET kategori = ?, masa_aktif_hingga = ? WHERE user_id = ?");
        $stmt_member->bind_param("ssi", $kategori, $masa_aktif_hingga, $member_id);
        $stmt_member->execute();

        $koneksi->commit();
        $pesan = '<div class="alert alert-success">Data member berhasil diperbarui. <a href="kelola_member.php">Kembali ke daftar member</a>.</div>';
    } catch (Exception $e) {
        $koneksi->rollback();
        $pesan = '<div class="alert alert-danger">Gagal memperbarui data: ' . $e->getMessage() . '</div>';
    }
}


$stmt = $koneksi->prepare("SELECT u.*, m.kategori, m.masa_aktif_hingga 
                           FROM users u 
                           JOIN members m ON u.user_id = m.user_id 
                           WHERE u.user_id = ?");
$stmt->bind_param("i", $member_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    echo "Member tidak ditemukan.";
    exit();
}
$member_data = $result->fetch_assoc();
?>

<div class="card">
    <h2>Edit Data Member: <?php echo htmlspecialchars($member_data['nama_lengkap']); ?></h2>
    <p>Gunakan form di bawah ini untuk mengubah detail member.</p>
    
    <?php echo $pesan; ?>

    <form action="edit_member.php?id=<?php echo $member_id; ?>" method="POST">
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama_lengkap" class="form-control" value="<?php echo htmlspecialchars($member_data['nama_lengkap']); ?>" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($member_data['email']); ?>" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control">
            <small>Kosongkan jika tidak ingin mengubah password.</small>
        </div>
        <div class="form-group">
            <label>Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" class="form-control" value="<?php echo htmlspecialchars($member_data['tanggal_lahir']); ?>" required>
        </div>
        <hr style="margin: 2rem 0;">
        <h4>Data Keanggotaan</h4>
        <div class="form-group">
            <label>Kategori</label>
            <select name="kategori" class="form-control" required>
                <option value="Umum" <?php echo ($member_data['kategori'] == 'Umum') ? 'selected' : ''; ?>>Umum</option>
                <option value="Mahasiswa <= 22" <?php echo ($member_data['kategori'] == 'Mahasiswa <= 22') ? 'selected' : ''; ?>>Mahasiswa ≤ 22</option>
                <option value="Mahasiswa > 22" <?php echo ($member_data['kategori'] == 'Mahasiswa > 22') ? 'selected' : ''; ?>>Mahasiswa > 22</option>
            </select>
        </div>
        <div class="form-group">
            <label>Masa Aktif Hingga</label>
            <input type="date" name="masa_aktif_hingga" class="form-control" value="<?php echo htmlspecialchars($member_data['masa_aktif_hingga']); ?>">
            <small>Kosongkan jika ingin mengatur sebagai tidak aktif.</small>
        </div>

        <button type="submit" name="update_member" class="btn btn-primary">Simpan Perubahan</button>
        <a href="kelola_member.php" class="btn" style="background-color: #6c757d; color: white;">Batal</a>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>