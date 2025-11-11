<?php
$page_title = 'Booking Instruktur';
require_once '../includes/session_check.php';
require_once '../config/database.php';
require_once '../includes/header.php';
require_once '../includes/functions.php';

check_role(['member']);
$member_id = $_SESSION['user_id'];
$pesan = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_booking'])) {
    $instructor_id = $_POST['instructor_id'];
    $tanggal_booking = $_POST['tanggal_booking'];
    $jam_booking = $_POST['jam_booking'];

    // Cek apakah slot sudah ada yang booking
    $stmt_check = $koneksi->prepare("SELECT booking_id FROM bookings WHERE instructor_id = ? AND tanggal_booking = ? AND jam_booking = ? AND status != 'canceled'");
    $stmt_check->bind_param("iss", $instructor_id, $tanggal_booking, $jam_booking);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();

    if ($result_check->num_rows > 0) {
        $pesan = '<div class="alert alert-danger">Maaf, jadwal ini sudah tidak tersedia. Silakan pilih jadwal lain.</div>';
    } else {
        $stmt = $koneksi->prepare("INSERT INTO bookings (member_id, instructor_id, tanggal_booking, jam_booking, status) VALUES (?, ?, ?, ?, 'pending')");
        $stmt->bind_param("iiss", $member_id, $instructor_id, $tanggal_booking, $jam_booking);
        if ($stmt->execute()) {
            $pesan = '<div class="alert alert-success">Booking Anda berhasil diajukan dan menunggu konfirmasi dari instruktur.</div>';
        } else {
            $pesan = '<div class="alert alert-danger">Terjadi kesalahan saat menyimpan booking Anda.</div>';
        }
    }
}

$instructors_query = $koneksi->query("SELECT u.user_id, u.nama_lengkap, i.spesialisasi, i.harga_per_sesi FROM users u JOIN instructors i ON u.user_id = i.user_id WHERE u.user_type = 'instructor'");
?>

<div class="card">
    <h2>Booking Sesi dengan Instruktur</h2>
    <p>Pilih instruktur dan jadwal yang Anda inginkan. Biaya sesi akan ditagihkan secara manual oleh admin.</p>
    <?php echo $pesan; ?>

    <form action="booking_instruktur.php" method="POST">
        <div class="form-group">
            <label for="instructor_id">Pilih Instruktur</label>
            <select name="instructor_id" id="instructor_id" class="form-control" required>
                <option value="">-- Pilih Instruktur --</option>
                <?php while($inst = $instructors_query->fetch_assoc()): ?>
                    <option value="<?php echo $inst['user_id']; ?>">
                        <?php echo htmlspecialchars($inst['nama_lengkap']); ?> 
                        (<?php echo htmlspecialchars($inst['spesialisasi']); ?>) - 
                        <?php echo formatRupiah($inst['harga_per_sesi']); ?>/sesi
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="tanggal_booking">Pilih Tanggal</label>
            <input type="date" name="tanggal_booking" id="tanggal_booking" class="form-control" required min="<?php echo date('Y-m-d'); ?>">
        </div>
        <div class="form-group">
            <label for="jam_booking">Pilih Sesi Waktu</label>
            <select name="jam_booking" id="jam_booking" class="form-control" required>
                <option value="">-- Pilih Sesi --</option>
                <option value="08:00:00">Pagi (08:00 - 11:00)</option>
                <option value="13:00:00">Siang (13:00 - 16:00)</option>
                <option value="18:00:00">Malam (18:00 - 21:00)</option>
            </select>
        </div>
        <button type="submit" name="submit_booking" class="btn btn-primary">Ajukan Booking</button>
    </form>
</div>

<div class="card">
    <h3>Riwayat Booking Anda</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Instruktur</th>
                <th>Tanggal</th>
                <th>Sesi</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $history_query = $koneksi->prepare("SELECT b.*, u.nama_lengkap as nama_instruktur FROM bookings b JOIN users u ON b.instructor_id = u.user_id WHERE b.member_id = ? ORDER BY b.tanggal_booking DESC");
            $history_query->bind_param("i", $member_id);
            $history_query->execute();
            $history_result = $history_query->get_result();
            if ($history_result->num_rows > 0):
                while($row = $history_result->fetch_assoc()):
            ?>
            <tr>
                <td><?php echo htmlspecialchars($row['nama_instruktur']); ?></td>
                <td><?php echo date('d F Y', strtotime($row['tanggal_booking'])); ?></td>
                <td><?php echo date('H:i', strtotime($row['jam_booking'])); ?></td>
                <td>
                    <span class="status-<?php echo $row['status']; ?>"><?php echo ucfirst($row['status']); ?></span>
                </td>
            </tr>
            <?php
                endwhile;
            else:
            ?>
            <tr><td colspan="4" style="text-align:center;">Anda belum memiliki riwayat booking.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>