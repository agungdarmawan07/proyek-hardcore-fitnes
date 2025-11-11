<?php
$page_title = 'Riwayat Transaksi';
require_once '../includes/session_check.php';
require_once '../config/database.php';
require_once '../includes/header.php';
require_once '../includes/functions.php';

check_role(['admin']);

$query = "SELECT p.*, u_member.nama_lengkap as nama_member, u_admin.nama_lengkap as nama_admin 
          FROM payments p
          JOIN users u_member ON p.member_id = u_member.id
          JOIN users u_admin ON p.dicatat_oleh_admin_id = u_admin.id
          ORDER BY p.tanggal_bayar DESC, p.id DESC";
$transactions = $koneksi->query($query);
?>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h2>Seluruh Riwayat Transaksi</h2>
        <a href="generate_laporan.php" class="btn btn-primary" target="_blank">Buat Laporan Keuangan</a>
    </div>
    <p>Daftar semua pembayaran yang telah dicatat dalam sistem.</p>
    
    <table class="table">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Nama Member</th>
                <th>Deskripsi Pembayaran</th>
                <th>Jumlah</th>
                <th>Dicatat Oleh</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($transactions && $transactions->num_rows > 0): ?>
                <?php while($t = $transactions->fetch_assoc()): ?>
                <tr>
                    <td><?php echo date('d M Y', strtotime($t['tanggal_bayar'])); ?></td>
                    <td><?php echo htmlspecialchars($t['nama_member']); ?></td>
                    <td><?php echo htmlspecialchars($t['deskripsi']); ?></td>
                    <td><?php echo formatRupiah($t['jumlah_bayar']); ?></td>
                    <td><?php echo htmlspecialchars($t['nama_admin']); ?></td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align: center;">Belum ada transaksi yang tercatat.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>