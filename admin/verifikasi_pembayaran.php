<?php
$page_title = 'Verifikasi Pembayaran';
require_once '../includes/session_check.php';
require_once '../config/database.php';
require_once '../includes/header.php';
require_once '../includes/functions.php';

check_role(['admin']);
$admin_id = $_SESSION['user_id'];
$pesan = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['konfirmasi_id'])) {
    $konfirmasi_id = $_POST['konfirmasi_id'];
    $action = $_POST['action']; 
    $catatan_admin = $_POST['catatan_admin'] ?? '';

    $stmt_get = $koneksi->prepare("SELECT * FROM payment_confirmations WHERE payment_confirmation_id = ? AND status = 'pending'");
    $stmt_get->bind_param("i", $konfirmasi_id);
    $stmt_get->execute();
    $konfirmasi = $stmt_get->get_result()->fetch_assoc();
    
    if ($konfirmasi) {
        if ($action == 'approve') {
            $koneksi->begin_transaction();
            try {
                $pkg_stmt = $koneksi->prepare("SELECT * FROM packages WHERE package_id = ?");
                $pkg_stmt->bind_param("i", $konfirmasi['package_id']);
                $pkg_stmt->execute();
                $package = $pkg_stmt->get_result()->fetch_assoc();
                
                $member_stmt = $koneksi->prepare("SELECT masa_aktif_hingga FROM members WHERE user_id = ?");
                $member_stmt->bind_param("i", $konfirmasi['member_id']);
                $member_stmt->execute();
                $member = $member_stmt->get_result()->fetch_assoc();
                $current_expiry = $member['masa_aktif_hingga'];
                $start_date = new DateTime((strtotime($current_expiry) > time()) ? $current_expiry : 'now');
                $start_date->modify("+" . $package['durasi_bulan'] . " months");
                $new_expiry_date = $start_date->format('Y-m-d');
                $update_stmt = $koneksi->prepare("UPDATE members SET masa_aktif_hingga = ? WHERE user_id = ?");
                $update_stmt->bind_param("si", $new_expiry_date, $konfirmasi['member_id']);
                $update_stmt->execute();
                
                $deskripsi = "Pembayaran " . $package['nama_paket'];
                $pay_stmt = $koneksi->prepare("INSERT INTO payments (member_id, jenis_pembayaran, item_id, deskripsi, jumlah_bayar, tanggal_bayar, dicatat_oleh_admin_id) VALUES (?, 'membership', ?, ?, ?, ?, ?)");
                $pay_stmt->bind_param("iisdsi", $konfirmasi['member_id'], $konfirmasi['package_id'], $deskripsi, $konfirmasi['jumlah_bayar'], $konfirmasi['tanggal_bayar'], $admin_id);
                $pay_stmt->execute();
                
                $stmt_update = $koneksi->prepare("UPDATE payment_confirmations SET status = 'approved', processed_at = NOW() WHERE payment_confirmation_id = ?");
                $stmt_update->bind_param("i", $konfirmasi_id);
                $stmt_update->execute();
                
                $koneksi->commit();
                $pesan = '<div class="alert alert-success">Pembayaran berhasil disetujui dan masa aktif member telah diperpanjang.</div>';
            } catch (Exception $e) {
                $koneksi->rollback();
                $pesan = '<div class="alert alert-danger">Terjadi kesalahan: ' . $e->getMessage() . '</div>';
            }
        } elseif ($action == 'reject') {
            $stmt_update = $koneksi->prepare("UPDATE payment_confirmations SET status = 'rejected', catatan_admin = ?, processed_at = NOW() WHERE payment_confirmation_id = ?");
            $stmt_update->bind_param("si", $catatan_admin, $konfirmasi_id);
            $stmt_update->execute();
            $pesan = '<div class="alert alert-warning">Pembayaran telah ditolak.</div>';
        }
    }
}

$query = "SELECT pc.*, u.nama_lengkap, pkg.nama_paket 
          FROM payment_confirmations pc
          JOIN users u ON pc.member_id = u.user_id
          JOIN packages pkg ON pc.package_id = pkg.package_id
          WHERE pc.status = 'pending'
          ORDER BY pc.created_at ASC";
$confirmations = $koneksi->query($query);
?>

<div class="card">
    <h2>Verifikasi Konfirmasi Pembayaran</h2>
    <p>Setujui atau tolak konfirmasi pembayaran yang diajukan oleh member.</p>
    <?php echo $pesan; ?>
    <div class="table-responsive-wrapper">
        <table class="table">
            <thead>
                <tr>
                    <th>Tanggal Pengajuan</th>
                    <th>Nama Member</th>
                    <th>Paket yang Dibeli</th>
                    <th>Jumlah Transfer</th>
                    <th>Tgl. Transfer</th>
                    <th>Bukti</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($confirmations->num_rows > 0): ?>
                    <?php while($c = $confirmations->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo date('d M Y H:i', strtotime($c['created_at'])); ?></td>
                        <td><?php echo htmlspecialchars($c['nama_lengkap']); ?></td>
                        <td><?php echo htmlspecialchars($c['nama_paket']); ?></td>
                        <td><?php echo formatRupiah($c['jumlah_bayar']); ?></td>
                        <td><?php echo date('d M Y', strtotime($c['tanggal_bayar'])); ?></td>
                        <td><a href="<?php echo '../' . htmlspecialchars($c['bukti_pembayaran_path']); ?>" target="_blank" class="btn btn-primary btn-small">Lihat Bukti</a></td>
                        <td>
                            <form action="verifikasi_pembayaran.php" method="POST" style="margin-bottom: 10px;">
                                <input type="hidden" name="konfirmasi_id" value="<?php echo $c['payment_confirmation_id']; ?>">
                                <button type="submit" name="action" value="approve" class="btn btn-success" style="width: 100%;">Setujui</button>
                            </form>
                            <form action="verifikasi_pembayaran.php" method="POST" onsubmit="return confirm('Anda yakin ingin menolak pembayaran ini?');">
                                <input type="hidden" name="konfirmasi_id" value="<?php echo $c['payment_confirmation_id']; ?>">
                                <input type="text" name="catatan_admin" placeholder="Alasan penolakan (opsional)" style="width:100%; margin-bottom: 5px; padding: 5px;">
                                <button type="submit" name="action" value="reject" class="btn btn-danger" style="width: 100%;">Tolak</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align: center;">Tidak ada konfirmasi pembayaran baru.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>