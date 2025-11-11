<?php
$page_title = 'Jadwal Saya';
require_once '../includes/session_check.php';
require_once '../config/database.php';
require_once '../includes/header.php';

check_role(['instructor']);
$user_id = $_SESSION['user_id'];
$pesan = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $booking_id = $_POST['booking_id'];
    // PERBAIKAN: Mengambil nilai dari 'update_status', bukan 'status'
    $status = $_POST['update_status'];

    $stmt = $koneksi->prepare("UPDATE bookings SET status = ? WHERE booking_id = ? AND instructor_id = ?");
    $stmt->bind_param("sii", $status, $booking_id, $user_id);
    if ($stmt->execute()) {
        $pesan = '<div class="alert alert-success">Status booking berhasil diperbarui.</div>';
    } else {
        $pesan = '<div class="alert alert-danger">Gagal memperbarui status.</div>';
    }
}

$query = "SELECT b.*, u.nama_lengkap as nama_member 
          FROM bookings b 
          JOIN users u ON b.member_id = u.user_id 
          WHERE b.instructor_id = ? 
          ORDER BY b.tanggal_booking, b.jam_booking";
$stmt = $koneksi->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$bookings = $stmt->get_result();
?>

<div class="card">
    <h2>Jadwal Booking Saya</h2>
    <p>Berikut adalah daftar permintaan booking yang masuk untuk Anda.</p>
    <?php echo $pesan; ?>
    <table class="table">
        <thead>
            <tr>
                <th>Nama Member</th>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($bookings->num_rows > 0): ?>
                <?php while($b = $bookings->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($b['nama_member']); ?></td>
                    <td><?php echo date('d M Y', strtotime($b['tanggal_booking'])); ?></td>
                    <td><?php echo date('H:i', strtotime($b['jam_booking'])); ?></td>
                    <td>
                        <span style="text-transform: capitalize; font-weight: bold; color: <?php 
                            echo $b['status'] == 'confirmed' ? 'green' : ($b['status'] == 'canceled' ? 'red' : 'orange'); 
                        ?>;">
                            <?php echo htmlspecialchars($b['status']); ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($b['status'] == 'pending'): ?>
                        <form action="jadwal_saya.php" method="POST" style="display:inline;">
                            <input type="hidden" name="booking_id" value="<?php echo $b['booking_id']; ?>">
                            <button type="submit" name="update_status" value="confirmed" class="btn btn-success" style="padding: 5px 10px; font-size: 0.8rem;">Konfirmasi</button>
                        </form>
                        <form action="jadwal_saya.php" method="POST" style="display:inline;">
                            <input type="hidden" name="booking_id" value="<?php echo $b['booking_id']; ?>">
                            <button type="submit" name="update_status" value="canceled" class="btn btn-danger" style="padding: 5px 10px; font-size: 0.8rem;">Batalkan</button>
                        </form>
                        <?php else: echo 'N/A'; endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align: center;">Belum ada jadwal booking.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>