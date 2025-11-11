<?php
$page_title = 'Kelola Instruktur';
require_once '../includes/session_check.php';
require_once '../config/database.php';
require_once '../includes/header.php';
require_once '../includes/functions.php';

check_role(['admin']);
$pesan = '';

$edit_mode = false;
$edit_data = ['user_id' => '', 'nama_lengkap' => '', 'email' => '', 'tanggal_lahir' => '', 'spesialisasi' => '', 'harga_per_sesi' => ''];


if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tambah_instruktur'])) {
    $nama = $_POST['nama_lengkap'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $dob = $_POST['tanggal_lahir'];
    $spesialisasi = $_POST['spesialisasi'];
    $harga = $_POST['harga_per_sesi'];

    $koneksi->begin_transaction();
    try {
        $stmt_user = $koneksi->prepare("INSERT INTO users (nama_lengkap, email, password, tanggal_lahir, user_type) VALUES (?, ?, ?, ?, 'instructor')");
        $stmt_user->bind_param("ssss", $nama, $email, $password, $dob);
        $stmt_user->execute();
        $user_id = $koneksi->insert_id;

        $stmt_inst = $koneksi->prepare("INSERT INTO instructors (user_id, spesialisasi, harga_per_sesi) VALUES (?, ?, ?)");
        $stmt_inst->bind_param("isd", $user_id, $spesialisasi, $harga);
        $stmt_inst->execute();

        $koneksi->commit();
        $pesan = '<div class="alert alert-success">Instruktur baru berhasil ditambahkan.</div>';
    } catch (mysqli_sql_exception $exception) {
        $koneksi->rollback();
        $pesan = '<div class="alert alert-danger">Gagal menambahkan instruktur: ' . $exception->getMessage() . '</div>';
    }
}


if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_instruktur'])) {
    $user_id = $_POST['user_id'];
    $nama = $_POST['nama_lengkap'];
    $email = $_POST['email'];
    $dob = $_POST['tanggal_lahir'];
    $spesialisasi = $_POST['spesialisasi'];
    $harga = $_POST['harga_per_sesi'];
    $password = $_POST['password'];

    $koneksi->begin_transaction();
    try {
        $sql_user = "UPDATE users SET nama_lengkap = ?, email = ?, tanggal_lahir = ?" . (!empty($password) ? ", password = ?" : "") . " WHERE user_id = ?";
        $stmt_user = $koneksi->prepare($sql_user);
        if(!empty($password)) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt_user->bind_param("ssssi", $nama, $email, $dob, $hashed_password, $user_id);
        } else {
            $stmt_user->bind_param("sssi", $nama, $email, $dob, $user_id);
        }
        $stmt_user->execute();

        $stmt_inst = $koneksi->prepare("UPDATE instructors SET spesialisasi = ?, harga_per_sesi = ? WHERE user_id = ?");
        $stmt_inst->bind_param("sdi", $spesialisasi, $harga, $user_id);
        $stmt_inst->execute();

        $koneksi->commit();
        $pesan = '<div class="alert alert-success">Data instruktur berhasil diperbarui.</div>';
    } catch (mysqli_sql_exception $exception) {
        $koneksi->rollback();
        $pesan = '<div class="alert alert-danger">Gagal memperbarui data: ' . $exception->getMessage() . '</div>';
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['hapus_instruktur'])) {
    $user_id = $_POST['user_id'];
    $stmt = $koneksi->prepare("DELETE FROM users WHERE user_id = ? AND user_type = 'instructor'");
    $stmt->bind_param("i", $user_id);
    if ($stmt->execute()) {
        $pesan = '<div class="alert alert-warning">Instruktur berhasil dihapus.</div>';
    } else {
        $pesan = '<div class="alert alert-danger">Gagal menghapus instruktur.</div>';
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['edit'])) {
    $edit_mode = true;
    $user_id = $_GET['edit'];
    $stmt = $koneksi->prepare("SELECT u.*, i.spesialisasi, i.harga_per_sesi FROM users u JOIN instructors i ON u.user_id = i.user_id WHERE u.user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $edit_data = $stmt->get_result()->fetch_assoc();
}

$instructors = $koneksi->query("SELECT u.user_id, u.nama_lengkap, u.email, i.spesialisasi, i.harga_per_sesi FROM users u JOIN instructors i ON u.user_id = i.user_id WHERE u.user_type = 'instructor'");
?>

<div class="card">
    <h2><?php echo $edit_mode ? 'Edit Data Instruktur' : 'Tambah Instruktur Baru'; ?></h2>
    <?php echo $pesan; ?>
    <form action="kelola_instruktur.php" method="POST">
        <input type="hidden" name="user_id" value="<?php echo $edit_data['user_id']; ?>">
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama_lengkap" class="form-control" value="<?php echo htmlspecialchars($edit_data['nama_lengkap']); ?>" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($edit_data['email']); ?>" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control" <?php echo !$edit_mode ? 'required' : ''; ?>>
            <?php if ($edit_mode): ?><small>Kosongkan jika tidak ingin mengubah password.</small><?php endif; ?>
        </div>
        <div class="form-group">
            <label>Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" class="form-control" value="<?php echo htmlspecialchars($edit_data['tanggal_lahir']); ?>" required>
        </div>
        <div class="form-group">
            <label>Spesialisasi</label>
            <input type="text" name="spesialisasi" class="form-control" value="<?php echo htmlspecialchars($edit_data['spesialisasi']); ?>" required>
        </div>
        <div class="form-group">
            <label>Harga per Sesi (Rp)</label>
            <input type="number" name="harga_per_sesi" class="form-control" step="1000" value="<?php echo htmlspecialchars($edit_data['harga_per_sesi']); ?>" required>
        </div>
        
        <?php if ($edit_mode): ?>
            <button type="submit" name="update_instruktur" class="btn btn-primary">Update Data</button>
            <a href="kelola_instruktur.php" class="btn" style="background-color: #6c757d; color: white;">Batal Edit</a>
        <?php else: ?>
            <button type="submit" name="tambah_instruktur" class="btn btn-primary">Tambah Instruktur</button>
        <?php endif; ?>
    </form>
</div>

<div class="card">
    <h3>Daftar Instruktur</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>Spesialisasi</th>
                <th>Harga/Sesi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = $instructors->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['spesialisasi']); ?></td>
                <td><?php echo formatRupiah($row['harga_per_sesi']); ?></td>
                <td>
                    <a href="kelola_instruktur.php?edit=<?php echo $row['user_id']; ?>" class="btn btn-primary" style="padding: 5px 10px;">Edit</a>
                    <form action="kelola_instruktur.php" method="POST" style="display:inline;" onsubmit="return confirm('Anda yakin ingin menghapus instruktur ini?');">
                        <input type="hidden" name="user_id" value="<?php echo $row['user_id']; ?>">
                        <button type="submit" name="hapus_instruktur" class="btn btn-danger" style="padding: 5px 10px;">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>