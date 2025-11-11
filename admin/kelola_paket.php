<?php
$page_title = 'Kelola Paket';
require_once '../includes/session_check.php';
require_once '../config/database.php';
require_once '../includes/header.php';
require_once '../includes/functions.php';

check_role(['admin']);
$pesan = '';

$edit_mode = false;
$edit_data = ['package_id' => '', 'nama_paket' => '', 'kategori_member' => '', 'durasi_bulan' => '', 'harga' => ''];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tambah_paket'])) {
    $nama = $_POST['nama_paket'];
    $kategori = $_POST['kategori_member'];
    $durasi = $_POST['durasi_bulan'];
    $harga = $_POST['harga'];

    $stmt = $koneksi->prepare("INSERT INTO packages (nama_paket, kategori_member, durasi_bulan, harga) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssii", $nama, $kategori, $durasi, $harga);
    if ($stmt->execute()) {
        $pesan = '<div class="alert alert-success">Paket baru berhasil ditambahkan.</div>';
    } else {
        $pesan = '<div class="alert alert-danger">Gagal menambahkan paket.</div>';
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_paket'])) {
    $package_id = $_POST['package_id'];
    $nama = $_POST['nama_paket'];
    $kategori = $_POST['kategori_member'];
    $durasi = $_POST['durasi_bulan'];
    $harga = $_POST['harga'];

    $stmt = $koneksi->prepare("UPDATE packages SET nama_paket = ?, kategori_member = ?, durasi_bulan = ?, harga = ? WHERE package_id = ?");
    $stmt->bind_param("ssiii", $nama, $kategori, $durasi, $harga, $package_id);
    if ($stmt->execute()) {
        $pesan = '<div class="alert alert-success">Paket berhasil diperbarui.</div>';
    } else {
        $pesan = '<div class="alert alert-danger">Gagal memperbarui paket.</div>';
    }
}


if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['hapus_paket'])) {
    $package_id = $_POST['package_id'];
    $stmt = $koneksi->prepare("DELETE FROM packages WHERE package_id = ?");
    $stmt->bind_param("i", $package_id);
    if ($stmt->execute()) {
        $pesan = '<div class="alert alert-warning">Paket berhasil dihapus.</div>';
    } else {
        $pesan = '<div class="alert alert-danger">Gagal menghapus paket.</div>';
    }
}


if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['edit'])) {
    $edit_mode = true;
    $package_id = $_GET['edit'];
    $stmt = $koneksi->prepare("SELECT * FROM packages WHERE package_id = ?");
    $stmt->bind_param("i", $package_id);
    $stmt->execute();
    $edit_data = $stmt->get_result()->fetch_assoc();
}

$packages = $koneksi->query("SELECT * FROM packages ORDER BY kategori_member, durasi_bulan");
?>

<div class="card">
    <h2><?php echo $edit_mode ? 'Edit Paket Membership' : 'Tambah Paket Baru'; ?></h2>
    <?php echo $pesan; ?>
    <form action="kelola_paket.php" method="POST">
        <input type="hidden" name="package_id" value="<?php echo $edit_data['package_id']; ?>">
        <div class="form-group">
            <label>Nama Paket</label>
            <input type="text" name="nama_paket" class="form-control" value="<?php echo htmlspecialchars($edit_data['nama_paket']); ?>" required>
        </div>
        <div class="form-group">
            <label>Kategori Member</label>
            <select name="kategori_member" class="form-control" required>
                <option value="Umum" <?php echo ($edit_data['kategori_member'] == 'Umum') ? 'selected' : ''; ?>>Umum</option>
                <option value="Mahasiswa <= 22" <?php echo ($edit_data['kategori_member'] == 'Mahasiswa <= 22') ? 'selected' : ''; ?>>Mahasiswa ≤ 22</option>
                <option value="Mahasiswa > 22" <?php echo ($edit_data['kategori_member'] == 'Mahasiswa > 22') ? 'selected' : ''; ?>>Mahasiswa > 22</option>
            </select>
        </div>
        <div class="form-group">
            <label>Durasi (Bulan)</label>
            <input type="number" name="durasi_bulan" class="form-control" value="<?php echo htmlspecialchars($edit_data['durasi_bulan']); ?>" required>
        </div>
        <div class="form-group">
            <label>Harga (Rp)</label>
            <input type="number" name="harga" class="form-control" step="1000" value="<?php echo htmlspecialchars($edit_data['harga']); ?>" required>
        </div>
        
        <?php if ($edit_mode): ?>
            <button type="submit" name="update_paket" class="btn btn-primary">Update Paket</button>
            <a href="kelola_paket.php" class="btn" style="background-color: #6c757d; color: white;">Batal Edit</a>
        <?php else: ?>
            <button type="submit" name="tambah_paket" class="btn btn-primary">Tambah Paket</button>
        <?php endif; ?>
    </form>
</div>

<div class="card">
    <h3>Daftar Paket Membership</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Nama Paket</th>
                <th>Kategori</th>
                <th>Durasi</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = $packages->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['nama_paket']); ?></td>
                <td><?php echo htmlspecialchars($row['kategori_member']); ?></td>
                <td><?php echo htmlspecialchars($row['durasi_bulan']); ?> Bulan</td>
                <td><?php echo formatRupiah($row['harga']); ?></td>
                <td>
                    <a href="kelola_paket.php?edit=<?php echo $row['package_id']; ?>" class="btn btn-primary" style="padding: 5px 10px;">Edit</a>
                    <form action="kelola_paket.php" method="POST" style="display:inline;" onsubmit="return confirm('Anda yakin ingin menghapus paket ini?');">
                        <input type="hidden" name="package_id" value="<?php echo $row['package_id']; ?>">
                        <button type="submit" name="hapus_paket" class="btn btn-danger" style="padding: 5px 10px;">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>