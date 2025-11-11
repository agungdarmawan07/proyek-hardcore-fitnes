<?php
$page_title = 'Dashboard Admin';
require_once '../includes/session_check.php';
require_once '../config/database.php';
require_once '../includes/header.php';
require_once '../includes/functions.php';

check_role(['admin']);

$total_members = $koneksi->query("SELECT COUNT(*) as total FROM users WHERE user_type = 'member'")->fetch_assoc()['total'];
$total_instructors = $koneksi->query("SELECT COUNT(*) as total FROM users WHERE user_type = 'instructor'")->fetch_assoc()['total'];
$pending_verifications = $koneksi->query("SELECT COUNT(*) as total FROM members WHERE status_verifikasi = 'pending'")->fetch_assoc()['total'];
$pending_payments = $koneksi->query("SELECT COUNT(*) as total FROM payment_confirmations WHERE status = 'pending'")->fetch_assoc()['total'];

$current_month = date('Y-m');
$stmt_monthly = $koneksi->prepare("SELECT SUM(jumlah_bayar) as total FROM payments WHERE DATE_FORMAT(tanggal_bayar, '%Y-%m') = ?");
$stmt_monthly->bind_param("s", $current_month);
$stmt_monthly->execute();
$monthly_revenue_q = $stmt_monthly->get_result();
$monthly_revenue = $monthly_revenue_q->fetch_assoc()['total'] ?? 0;

$cat_data_q = $koneksi->query("SELECT kategori, COUNT(*) as jumlah FROM members GROUP BY kategori");
$cat_labels = []; $cat_values = [];
while($row = $cat_data_q->fetch_assoc()){ $cat_labels[] = $row['kategori']; $cat_values[] = $row['jumlah']; }
$rev_data_q = $koneksi->query("SELECT DATE_FORMAT(tanggal_bayar, '%b %Y') as bulan, SUM(jumlah_bayar) as total FROM payments WHERE tanggal_bayar >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH) GROUP BY DATE_FORMAT(tanggal_bayar, '%Y-%m') ORDER BY DATE_FORMAT(tanggal_bayar, '%Y-%m') ASC");
$rev_labels = []; $rev_values = [];
while($row = $rev_data_q->fetch_assoc()){ $rev_labels[] = $row['bulan']; $rev_values[] = $row['total']; }
?>

<h1>Dashboard Administrator</h1>
<p class="subtitle" style="text-align:left; margin: -0.5rem 0 1.5rem 0;">Selamat datang, <?php echo htmlspecialchars($_SESSION['nama']); ?>. Pantau dan kelola seluruh aktivitas gym dari sini.</p>

<div class="dashboard-grid">
    <div class="stat-card">
        <h3>Total Member</h3>
        <p><?php echo $total_members; ?></p>
    </div>
    <div class="stat-card">
        <h3>Total Instruktur</h3>
        <p><?php echo $total_instructors; ?></p>
    </div>
    <div class="stat-card">
        <h3>Pendapatan (<?php echo date('F Y'); ?>)</h3>
        <p style="color: var(--success-color);"><?php echo formatRupiah($monthly_revenue); ?></p>
    </div>
    <div class="stat-card">
        <h3>Verifikasi Mahasiswa</h3>
        <p style="color: var(--warning-color);"><?php echo $pending_verifications; ?></p>
    </div>
    <div class="stat-card">
        <h3>Verifikasi Pembayaran</h3>
        <p style="color: var(--info-color);"><?php echo $pending_payments; ?></p>
    </div>
</div>

<div class="dashboard-grid" style="grid-template-columns: 1fr 1fr; margin-top: 2rem;">
    <div class="card">
        <h3>Jumlah Member per Kategori</h3>
        <div class="chart-container"><canvas id="memberCategoryChart"></canvas></div>
    </div>
    <div class="card">
        <h3>Grafik Pendapatan (6 Bulan Terakhir)</h3>
        <div class="chart-container"><canvas id="revenueChart"></canvas></div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctxCategory = document.getElementById('memberCategoryChart').getContext('2d');
    new Chart(ctxCategory, { type: 'doughnut', data: { labels: <?php echo json_encode($cat_labels); ?>, datasets: [{ data: <?php echo json_encode($cat_values); ?>, backgroundColor: ['#007BFF', '#28a745', '#ffc107', '#dc3545'] }] } });
    const ctxRevenue = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctxRevenue, { type: 'line', data: { labels: <?php echo json_encode($rev_labels); ?>, datasets: [{ label: 'Pendapatan (Rp)', data: <?php echo json_encode($rev_values); ?>, borderColor: '#007BFF', backgroundColor: 'rgba(0, 123, 255, 0.1)', fill: true, tension: 0.1 }] } });
});
</script>
<div class="card" style="margin-top: 2rem;">
    <h2>Menu Navigasi</h2>
    <div class="action-grid">
        <a href="verifikasi_pembayaran.php" class="action-card"><div class="action-icon">💳</div><h3>Verifikasi Pembayaran</h3><p>Setujui atau tolak konfirmasi pembayaran dari member.</p></a>
        <a href="verifikasi_mahasiswa.php" class="action-card"><div class="action-icon">🎓</div><h3>Verifikasi Mahasiswa</h3><p>Setujui atau tolak pengajuan status mahasiswa.</p></a>
        <a href="laporan_keuangan.php" class="action-card"><div class="action-icon">📈</div><h3>Laporan Keuangan</h3><p>Lihat ringkasan & buat laporan PDF pendapatan.</p></a>
        <a href="laporan_member.php" class="action-card"><div class="action-icon">📊</div><h3>Laporan Member</h3><p>Generate laporan status keanggotaan member.</p></a>
        <a href="kelola_member.php" class="action-card"><div class="action-icon">👥</div><h3>Kelola Member</h3><p>Lihat, edit, atau hapus data member terdaftar.</p></a>
        <a href="kelola_instruktur.php" class="action-card"><div class="action-icon">👨‍🏫</div><h3>Kelola Instruktur</h3><p>Tambah, edit, atau hapus data instruktur.</p></a>
        <a href="kelola_paket.php" class="action-card"><div class="action-icon">📦</div><h3>Kelola Paket</h3><p>Atur semua paket membership yang tersedia.</p></a>
        <a href="input_pembayaran.php" class="action-card"><div class="action-icon">💰</div><h3>Input Pembayaran Manual</h3><p>Catat pembayaran offline untuk member (jika diperlukan).</p></a>
    </div>
</div>


<?php require_once '../includes/footer.php'; ?>