<?php
$page_title = 'Riwayat Pembayaran';
require_once '../includes/session_check.php';
require_once '../config/database.php';
require_once '../includes/header.php';
require_once '../includes/functions.php';

check_role(['member']);
$member_id = $_SESSION['user_id'];

// Mengambil riwayat dari tabel payments (pembayaran yang sudah dikonfirmasi admin)
$payments_query = $koneksi->prepare(
    "SELECT payment_id, tanggal_bayar, deskripsi, jumlah_bayar FROM payments WHERE member_id = ? ORDER BY tanggal_bayar DESC"
);
$payments_query->bind_param("i", $member_id);
$payments_query->execute();
$payments = $payments_query->get_result();

// Mengambil riwayat dari tabel payment_confirmations (pengajuan yang masih pending atau ditolak)
$confirmations_query = $koneksi->prepare(
    "SELECT pc.status, pc.catatan_admin, pc.created_at, pkg.nama_paket 
     FROM payment_confirmations pc
     JOIN packages pkg ON pc.package_id = pkg.package_id
     WHERE pc.member_id = ? 
     ORDER BY pc.created_at DESC"
);
$confirmations_query->bind_param("i", $member_id);
$confirmations_query->execute();
$confirmations = $confirmations_query->get_result();
?>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h2>Riwayat Transaksi Saya</h2>
        <a href="generate_laporan.php" class="btn btn-primary" target="_blank">Cetak Riwayat PDF</a>
    </div>
    <p>Daftar semua pembayaran yang telah lunas dan tercatat dalam sistem.</p>
    
    <table class="table">
        <thead>
            <tr>
                <th>No. Faktur</th>
                <th>Tanggal Bayar</th>
                <th>Deskripsi</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($payments && $payments->num_rows > 0): ?>
                <?php while($p = $payments->fetch_assoc()): ?>
                <tr>
                    <td><?php echo 'INV-' . str_pad($p['payment_id'], 6, '0', STR_PAD_LEFT); ?></td>
                    <td><?php echo date('d F Y', strtotime($p['tanggal_bayar'])); ?></td>
                    <td><?php echo htmlspecialchars($p['deskripsi']); ?></td>
                    <td><?php echo formatRupiah($p['jumlah_bayar']); ?></td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align: center;">Belum ada transaksi yang lunas.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<div class="card">
    <h2>Riwayat Pengajuan Konfirmasi</h2>
    <p>Daftar pengajuan konfirmasi pembayaran Anda yang sedang diproses atau ditolak.</p>
    
    <table class="table">
        <thead>
            <tr>
                <th>Tanggal Pengajuan</th>
                <th>Paket</th>
                <th>Status</th>
                <th>Catatan Admin</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($confirmations && $confirmations->num_rows > 0): ?>
                <?php while($c = $confirmations->fetch_assoc()): ?>
                <tr>
                    <td><?php echo date('d F Y H:i', strtotime($c['created_at'])); ?></td>
                    <td><?php echo htmlspecialchars($c['nama_paket']); ?></td>
                    <td><span class="status-<?php echo $c['status']; ?>"><?php echo ucfirst($c['status']); ?></span></td>
                    <td><?php echo htmlspecialchars($c['catatan_admin'] ?? '-'); ?></td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align: center;">Tidak ada riwayat pengajuan.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>