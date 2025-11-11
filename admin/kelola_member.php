<?php
$page_title = 'Kelola Member';
require_once '../includes/session_check.php';
require_once '../config/database.php';
require_once '../includes/header.php';

check_role(['admin']);
$pesan = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['hapus_member'])) {
    $id_to_delete = $_POST['user_id'];
    $stmt = $koneksi->prepare("DELETE FROM users WHERE user_id = ? AND user_type = 'member'");
    $stmt->bind_param("i", $id_to_delete);
    if ($stmt->execute()) {
        $pesan = '<div class="alert alert-warning">Data member berhasil dihapus.</div>';
    } else {
        $pesan = '<div class="alert alert-danger">Gagal menghapus data member.</div>';
    }
}

$search = $_GET['search'] ?? '';
$where_clause = '';
if (!empty($search)) {
    $search_safe = $koneksi->real_escape_string($search);
    $where_clause = "WHERE u.nama_lengkap LIKE '%$search_safe%' OR u.email LIKE '%$search_safe%'";
}

$query = "SELECT u.user_id, u.nama_lengkap, u.email, m.kategori, m.masa_aktif_hingga 
          FROM users u 
          JOIN members m ON u.user_id = m.user_id 
          $where_clause
          ORDER BY u.nama_lengkap ASC";
$members = $koneksi->query($query);
?>

<div class="card">
    <h2>Manajemen Data Member</h2>
    <p>Lihat, edit, hapus, atau cek riwayat pembayaran member.</p>
    
    <?php echo $pesan; ?>

    <form action="kelola_member.php" method="GET" style="margin-top: 1rem; max-width: 400px;">
        <div class="form-group" style="display:flex; gap: 10px;">
            <input type="text" name="search" class="form-control" placeholder="Cari nama atau email..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit" class="btn btn-primary">Cari</button>
        </div>
    </form>

    <div class="table-responsive-wrapper">
        <table class="table">
            <thead>
                <tr>
                    <th>Nama Lengkap</th>
                    <th>Email</th>
                    <th>Kategori</th>
                    <th>Masa Aktif Hingga</th>
                    <th style="width: 220px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($members && $members->num_rows > 0): ?>
                    <?php while($m = $members->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($m['nama_lengkap']); ?></td>
                        <td><?php echo htmlspecialchars($m['email']); ?></td>
                        <td><?php echo htmlspecialchars($m['kategori']); ?></td>
                        <td><?php echo $m['masa_aktif_hingga'] ? date('d M Y', strtotime($m['masa_aktif_hingga'])) : 'N/A'; ?></td>
                        <td class="action-buttons">
                            <a href="../member/generate_laporan.php?member_id=<?php echo $m['user_id']; ?>" target="_blank" class="btn btn-success btn-small">Riwayat</a>
                            
                            <a href="edit_member.php?id=<?php echo $m['user_id']; ?>" class="btn btn-primary btn-small">Edit</a>
                            
                            <form action="kelola_member.php" method="POST" onsubmit="return confirm('PERINGATAN: Menghapus member akan menghapus semua riwayatnya. Anda yakin?');">
                                <input type="hidden" name="user_id" value="<?php echo $m['user_id']; ?>">
                                <button type="submit" name="hapus_member" class="btn btn-danger btn-small">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align: center;">Tidak ada data member yang ditemukan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>