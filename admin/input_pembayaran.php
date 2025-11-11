<?php
$page_title = 'Input Pembayaran';
require_once '../includes/session_check.php';
require_once '../config/database.php';
require_once '../includes/header.php';
require_once '../includes/functions.php';

check_role(['admin']);
$admin_id = $_SESSION['user_id'];
$pesan = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['simpan_pembayaran'])) {
    $member_id = $_POST['member_id'];
    $jenis_pembayaran = $_POST['jenis_pembayaran'];
    $tanggal_bayar = $_POST['tanggal_bayar'];

    $koneksi->begin_transaction();
    try {
        if ($jenis_pembayaran == 'membership' && !empty($_POST['package_id'])) {
            $package_id = $_POST['package_id'];
            $pkg_stmt = $koneksi->prepare("SELECT * FROM packages WHERE package_id = ?");
            $pkg_stmt->bind_param("i", $package_id);
            $pkg_stmt->execute();
            $package = $pkg_stmt->get_result()->fetch_assoc();
            
            $deskripsi = "Pembayaran " . $package['nama_paket'];
            $jumlah_bayar = $package['harga'];
            $durasi = $package['durasi_bulan'];

            $member_stmt = $koneksi->prepare("SELECT masa_aktif_hingga FROM members WHERE user_id = ?");
            $member_stmt->bind_param("i", $member_id);
            $member_stmt->execute();
            $member = $member_stmt->get_result()->fetch_assoc();

            $current_expiry = $member['masa_aktif_hingga'];
            $start_date = new DateTime( (strtotime($current_expiry) > time()) ? $current_expiry : 'now' );
            $start_date->modify("+$durasi months");
            $new_expiry_date = $start_date->format('Y-m-d');

            $update_stmt = $koneksi->prepare("UPDATE members SET masa_aktif_hingga = ? WHERE user_id = ?");
            $update_stmt->bind_param("si", $new_expiry_date, $member_id);
            $update_stmt->execute();
            
            $item_id = $package_id;

        } elseif ($jenis_pembayaran == 'instructor' && !empty($_POST['booking_id'])) {
            $booking_id = $_POST['booking_id'];
            $b_stmt = $koneksi->prepare("SELECT b.*, u.nama_lengkap as nama_instruktur, i.harga_per_sesi 
                                        FROM bookings b
                                        JOIN users u ON b.instructor_id = u.user_id
                                        JOIN instructors i ON b.instructor_id = i.user_id
                                        WHERE b.booking_id = ?");
            $b_stmt->bind_param("i", $booking_id);
            $b_stmt->execute();
            $booking = $b_stmt->get_result()->fetch_assoc();

            $deskripsi = "Pembayaran sesi dengan Instruktur " . $booking['nama_instruktur'] . " pada " . date('d M Y', strtotime($booking['tanggal_booking']));
            $jumlah_bayar = $booking['harga_per_sesi'];
            
            $update_stmt = $koneksi->prepare("UPDATE bookings SET status = 'completed' WHERE booking_id = ?");
            $update_stmt->bind_param("i", $booking_id);
            $update_stmt->execute();

            $item_id = $booking_id;
        }

        if (isset($item_id)) {
            $pay_stmt = $koneksi->prepare("INSERT INTO payments (member_id, jenis_pembayaran, item_id, deskripsi, jumlah_bayar, tanggal_bayar, dicatat_oleh_admin_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $pay_stmt->bind_param("isissdi", $member_id, $jenis_pembayaran, $item_id, $deskripsi, $jumlah_bayar, $tanggal_bayar, $admin_id);
            $pay_stmt->execute();
            $koneksi->commit();
            $pesan = '<div class="alert alert-success">Pembayaran berhasil dicatat.</div>';
        } else {
             throw new Exception("Pilihan paket atau booking tidak valid.");
        }
    } catch (Exception $e) {
        $koneksi->rollback();
        $pesan = '<div class="alert alert-danger">Terjadi kesalahan: ' . $e->getMessage() . '</div>';
    }
}

$members_query = $koneksi->query("SELECT u.user_id, u.nama_lengkap, m.kategori FROM users u JOIN members m ON u.user_id = m.user_id WHERE u.user_type = 'member' ORDER BY u.nama_lengkap");
$members_data = [];
while($row = $members_query->fetch_assoc()) {
    $members_data[] = $row;
}

$packages_query = $koneksi->query("SELECT * FROM packages");
$packages_data = [];
while($row = $packages_query->fetch_assoc()) {
    $packages_data[] = $row;
}

$bookings = $koneksi->query("SELECT b.booking_id, u_member.nama_lengkap as nama_member, u_inst.nama_lengkap as nama_instruktur, b.tanggal_booking FROM bookings b JOIN users u_member ON b.member_id = u_member.user_id JOIN users u_inst ON b.instructor_id = u_inst.user_id WHERE b.status = 'confirmed' ORDER BY b.tanggal_booking DESC");
?>

<div class="card">
    <h2>Input Pembayaran Manual</h2>
    <p>Pilih member, dan paket akan otomatis tersaring sesuai kategori member tersebut.</p>
    <?php echo $pesan; ?>
    <form action="input_pembayaran.php" method="POST">
        <div class="form-group">
            <label for="member_id">Pilih Member</label>
            <select name="member_id" id="member_id" class="form-control" required>
                <option value="">-- Pilih Member --</option>
                <?php foreach ($members_data as $member): ?>
                <option value="<?php echo $member['user_id']; ?>" data-kategori="<?php echo $member['kategori']; ?>">
                    <?php echo htmlspecialchars($member['nama_lengkap']); ?> (Kategori: <?php echo $member['kategori']; ?>)
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="tanggal_bayar">Tanggal Pembayaran</label>
            <input type="date" name="tanggal_bayar" id="tanggal_bayar" value="<?php echo date('Y-m-d'); ?>" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Jenis Pembayaran</label>
            <div>
                <label><input type="radio" name="jenis_pembayaran" value="membership" onclick="togglePaymentDetails(this.value)" checked> Membership</label>
                <label><input type="radio" name="jenis_pembayaran" value="instructor" onclick="togglePaymentDetails(this.value)"> Sesi Instruktur</label>
            </div>
        </div>

        <div id="membership_details">
            <div class="form-group">
                <label for="package_id">Pilih Paket Membership</label>
                <select name="package_id" id="package_id" class="form-control">
                    <option value="">-- Pilih Member Terlebih Dahulu --</option>
                </select>
            </div>
        </div>
        <div id="instructor_details" style="display: none;">
             <div class="form-group">
                <label for="booking_id">Pilih Booking Terkonfirmasi</label>
                <select name="booking_id" id="booking_id" class="form-control">
                    <option value="">-- Pilih Booking --</option>
                    <?php while ($row = $bookings->fetch_assoc()): ?>
                    <option value="<?php echo $row['booking_id']; ?>"><?php echo 'Booking ' . htmlspecialchars($row['nama_member']) . ' dgn ' . htmlspecialchars($row['nama_instruktur']) . ' tgl ' . date('d M Y', strtotime($row['tanggal_booking'])); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
        </div>

        <button type="submit" name="simpan_pembayaran" class="btn btn-primary">Simpan Pembayaran</button>
    </form>
</div>

<script>
const packages = <?php echo json_encode($packages_data); ?>;

document.getElementById('member_id').addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    const memberKategori = selectedOption.getAttribute('data-kategori');
    
    const packageSelect = document.getElementById('package_id');
    packageSelect.innerHTML = '<option value="">-- Pilih Paket --</option>';

    if (!memberKategori) {
        packageSelect.innerHTML = '<option value="">-- Pilih Member Terlebih Dahulu --</option>';
        return;
    }

    packages.forEach(pkg => {
        if (pkg.kategori_member === memberKategori) {
            const option = document.createElement('option');
            option.value = pkg.package_id;
            option.textContent = `${pkg.nama_paket} (Rp ${parseInt(pkg.harga).toLocaleString('id-ID')})`;
            packageSelect.appendChild(option);
        }
    });
});

function togglePaymentDetails(type) {
    if (type === 'membership') {
        document.getElementById('membership_details').style.display = 'block';
        document.getElementById('instructor_details').style.display = 'none';
        document.getElementById('package_id').required = true;
        document.getElementById('booking_id').required = false;
    } else {
        document.getElementById('membership_details').style.display = 'none';
        document.getElementById('instructor_details').style.display = 'block';
        document.getElementById('package_id').required = false;
        document.getElementById('booking_id').required = true;
    }
}
togglePaymentDetails('membership');
</script>

<?php require_once '../includes/footer.php'; ?>