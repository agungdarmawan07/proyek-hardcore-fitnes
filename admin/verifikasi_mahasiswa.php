<?php
$page_title = 'Verifikasi Mahasiswa';
require_once '../includes/session_check.php';
require_once '../config/database.php';
require_once '../includes/header.php';
require_once '../includes/functions.php';

check_role(['admin']);
$admin_id = $_SESSION['user_id'];
$pesan = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $user_id_to_verify = $_POST['user_id'];
    $action = $_POST['action']; 

    if ($action == 'approve') {
        $stmt = $koneksi->prepare("UPDATE members SET status_verifikasi = 'approved' WHERE user_id = ?");
        $stmt->bind_param("i", $user_id_to_verify);
        $stmt->execute();

        // Panggil fungsi dan simpan kategori baru yang dihasilkan
        $kategori_baru = checkAndAutoUpdateCategory($user_id_to_verify, $koneksi);

        // Tampilkan pesan yang lebih informatif
        $pesan = '<div class="alert alert-success">Member berhasil diverifikasi. Kategori member telah diatur ke: <strong>' . htmlspecialchars($kategori_baru) . '</strong>.</div>';

    } elseif ($action == 'reject') {
        $stmt = $koneksi->prepare("UPDATE members SET status_verifikasi = 'rejected', kategori = 'Umum' WHERE user_id = ?");
        $stmt->bind_param("i", $user_id_to_verify);
        $stmt->execute();
        
        $pesan = '<div class="alert alert-warning">Verifikasi member ditolak.</div>';
    }
}

// PERBAIKAN: Mengganti 'u.id' menjadi 'u.user_id'
$query = "SELECT u.user_id, u.nama_lengkap, u.email, m.kartu_mahasiswa_path 
          FROM users u 
          JOIN members m ON u.user_id = m.user_id 
          WHERE m.status_verifikasi = 'pending'";
$verifications = $koneksi->query($query);
?>

<div class="card">
    <h2>Daftar Permintaan Verifikasi Mahasiswa</h2>
    <p>Setujui atau tolak pengajuan kategori mahasiswa dari member.</p>
    <?php echo $pesan; ?>
    <table class="table">
        <thead>
            <tr>
                <th>Nama Member</th>
                <th>Email</th>
                <th>Lihat Kartu</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($verifications && $verifications->num_rows > 0): ?>
                <?php while($v = $verifications->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($v['nama_lengkap']); ?></td>
                    <td><?php echo htmlspecialchars($v['email']); ?></td>
                    <td><a href="<?php echo '../' . htmlspecialchars($v['kartu_mahasiswa_path']); ?>" target="_blank" class="btn btn-primary" style="padding: 5px 10px;">Lihat</a></td>
                    <td>
                        <form action="verifikasi_mahasiswa.php" method="POST" style="display:inline;">
                            <input type="hidden" name="user_id" value="<?php echo $v['user_id']; ?>">
                            <button type="submit" name="action" value="approve" class="btn btn-success" style="padding: 5px 10px;">Setujui</button>
                        </form>
                        <form action="verifikasi_mahasiswa.php" method="POST" style="display:inline;">
                            <input type="hidden" name="user_id" value="<?php echo $v['user_id']; ?>">
                            <button type="submit" name="action" value="reject" class="btn btn-danger" style="padding: 5px 10px;">Tolak</button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align: center;">Tidak ada permintaan verifikasi baru.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>