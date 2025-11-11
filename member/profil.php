<?php
$page_title = 'Profil Saya';
require_once '../includes/session_check.php';
require_once '../config/database.php';
require_once '../includes/header.php';
require_once '../includes/functions.php';

check_role(['member']);
$member_id = $_SESSION['user_id'];
$pesan = '';
$pesan_pass = '';
$pesan_ktm = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_profile'])) {
        $nama_lengkap = $_POST['nama_lengkap'];
        $email = $_POST['email'];
        $tanggal_lahir = $_POST['tanggal_lahir'];

        $stmt = $koneksi->prepare("UPDATE users SET nama_lengkap = ?, email = ?, tanggal_lahir = ? WHERE user_id = ?");
        $stmt->bind_param("sssi", $nama_lengkap, $email, $tanggal_lahir, $member_id);
        if ($stmt->execute()) {
            $_SESSION['nama'] = $nama_lengkap;
            $pesan = '<div class="alert alert-success">Profil berhasil diperbarui.</div>';
        } else {
            $pesan = '<div class="alert alert-danger">Gagal memperbarui profil.</div>';
        }
    }

    if (isset($_POST['change_password'])) {
        $password_lama = $_POST['password_lama'];
        $password_baru = $_POST['password_baru'];
        
        $stmt_pass = $koneksi->prepare("SELECT password FROM users WHERE user_id = ?");
        $stmt_pass->bind_param("i", $member_id);
        $stmt_pass->execute();
        $user = $stmt_pass->get_result()->fetch_assoc();

        if ($user && password_verify($password_lama, $user['password'])) {
            $hashed_password = password_hash($password_baru, PASSWORD_DEFAULT);
            $stmt_update = $koneksi->prepare("UPDATE users SET password = ? WHERE user_id = ?");
            $stmt_update->bind_param("si", $hashed_password, $member_id);
            if ($stmt_update->execute()) {
                $pesan_pass = '<div class="alert alert-success">Password berhasil diubah.</div>';
            } else {
                $pesan_pass = '<div class="alert alert-danger">Gagal mengubah password.</div>';
            }
        } else {
            $pesan_pass = '<div class="alert alert-danger">Password lama salah.</div>';
        }
    }
    
    if (isset($_POST['upload_ktm'])) {
        if (isset($_FILES['kartu_mahasiswa']) && $_FILES['kartu_mahasiswa']['error'] == 0) {
            $target_dir = "../uploads/student_cards/";
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0755, true);
            }
            $file_extension = pathinfo($_FILES["kartu_mahasiswa"]["name"], PATHINFO_EXTENSION);
            $target_file = $target_dir . "card_" . $member_id . "_" . time() . "." . $file_extension;
            $db_path = "uploads/student_cards/card_" . $member_id . "_" . time() . "." . $file_extension;
            
            $allowed_types = ['jpg', 'jpeg', 'png'];
            if (in_array(strtolower($file_extension), $allowed_types) && $_FILES["kartu_mahasiswa"]["size"] < 2000000) {
                if (move_uploaded_file($_FILES["kartu_mahasiswa"]["tmp_name"], $target_file)) {
                    $stmt_ktm = $koneksi->prepare("UPDATE members SET kartu_mahasiswa_path = ?, status_verifikasi = 'pending' WHERE user_id = ?");
                    $stmt_ktm->bind_param("si", $db_path, $member_id);
                    if ($stmt_ktm->execute()) {
                        $pesan_ktm = '<div class="alert alert-success">Kartu mahasiswa berhasil diunggah dan sedang menunggu verifikasi admin.</div>';
                    } else {
                        $pesan_ktm = '<div class="alert alert-danger">Gagal menyimpan path file ke database.</div>';
                    }
                } else {
                    $pesan_ktm = '<div class="alert alert-danger">Gagal mengunggah file.</div>';
                }
            } else {
                $pesan_ktm = '<div class="alert alert-danger">File tidak valid. Pastikan format JPG/PNG dan ukuran kurang dari 2MB.</div>';
            }
        } else {
            $pesan_ktm = '<div class="alert alert-danger">Tidak ada file yang diunggah atau terjadi error.</div>';
        }
    }
}

$stmt_user = $koneksi->prepare("SELECT u.nama_lengkap, u.email, u.tanggal_lahir, m.status_verifikasi FROM users u JOIN members m ON u.user_id = m.user_id WHERE u.user_id = ?");
$stmt_user->bind_param("i", $member_id);
$stmt_user->execute();
$user_data = $stmt_user->get_result()->fetch_assoc();
?>

<div class="card">
    <h2>Edit Profil</h2>
    <?php echo $pesan; ?>
    <form action="profil.php" method="POST">
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama_lengkap" class="form-control" value="<?php echo htmlspecialchars($user_data['nama_lengkap']); ?>" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user_data['email']); ?>" required>
        </div>
        <div class="form-group">
            <label>Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" class="form-control" value="<?php echo htmlspecialchars($user_data['tanggal_lahir']); ?>" required>
        </div>
        <button type="submit" name="update_profile" class="btn btn-primary">Simpan Perubahan Profil</button>
    </form>
</div>

<div class="card">
    <h2>Ubah Password</h2>
    <?php echo $pesan_pass; ?>
    <form action="profil.php" method="POST">
        <div class="form-group">
            <label>Password Lama</label>
            <input type="password" name="password_lama" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Password Baru</label>
            <input type="password" name="password_baru" class="form-control" required>
        </div>
        <button type="submit" name="change_password" class="btn btn-primary">Ubah Password</button>
    </form>
</div>

<div class="card">
    <h2>Verifikasi Status Mahasiswa</h2>
    <?php echo $pesan_ktm; ?>
    <p>Status verifikasi Anda saat ini: <strong class="status-<?php echo $user_data['status_verifikasi']; ?>"><?php echo ucfirst(str_replace('_', ' ', $user_data['status_verifikasi'])); ?></strong></p>
    <?php if ($user_data['status_verifikasi'] == 'belum_upload' || $user_data['status_verifikasi'] == 'rejected'): ?>
        <p>Unggah kartu mahasiswa Anda untuk mendapatkan harga khusus. Kategori Anda akan disesuaikan secara otomatis setelah disetujui admin.</p>
        <form action="profil.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="kartu_mahasiswa">Unggah Kartu Mahasiswa (KTM)</label>
                <input type="file" name="kartu_mahasiswa" class="form-control" required>
                <small>Format: JPG, PNG. Ukuran Maks: 2MB.</small>
            </div>
            <button type="submit" name="upload_ktm" class="btn btn-primary">Ajukan Verifikasi</button>
        </form>
    <?php elseif ($user_data['status_verifikasi'] == 'pending'): ?>
        <p>Pengajuan Anda sedang ditinjau oleh admin. Harap tunggu.</p>
    <?php else: ?>
        <p>Status Anda telah diverifikasi sebagai mahasiswa. Anda berhak mendapatkan harga khusus.</p>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>