<?php
$page_title = 'Laporan Keuangan';
require_once '../includes/session_check.php';
require_once '../config/database.php';
require_once '../includes/header.php';

check_role(['admin']);

// Ambil tahun-tahun unik dari data pembayaran untuk filter
$years_query = $koneksi->query("SELECT DISTINCT YEAR(tanggal_bayar) as tahun FROM payments ORDER BY tahun DESC");
?>

<div class="card">
    <h2>Laporan Keuangan</h2>
    <p>Pilih tipe laporan keuangan yang ingin Anda buat dalam format PDF.</p>
</div>

<div class="card">
    <h3>Generate Laporan</h3>
    <form action="generate_laporan_keuangan_pdf.php" method="POST" target="_blank">
        <div class="form-group">
            <label for="tipe_laporan">Pilih Tipe Laporan</label>
            <select name="tipe_laporan" id="tipe_laporan" class="form-control">
                <option value="harian">Laporan Harian </option>
                <option value="bulanan">Laporan Bulanan </option>
                <option value="tahunan">Laporan Tahunan </option>
            </select>
        </div>

        <div id="filter_harian" class="form-group">
            <label for="filter_hari">Pilih Tanggal</label>
            <input type="date" name="filter_hari" id="filter_hari" class="form-control" value="<?php echo date('Y-m-d'); ?>">
        </div>

        <div id="filter_bulanan" class="form-group" style="display:none;">
            <label for="filter_bulan">Pilih Bulan dan Tahun</label>
            <input type="month" name="filter_bulan" id="filter_bulan" class="form-control" value="<?php echo date('Y-m'); ?>">
        </div>

        <div id="filter_tahunan" class="form-group" style="display:none;">
            <label for="filter_tahun">Pilih Tahun</label>
            <select name="filter_tahun" id="filter_tahun" class="form-control">
                <?php if($years_query->num_rows > 0): ?>
                    <?php while($year = $years_query->fetch_assoc()): ?>
                    <option value="<?php echo $year['tahun']; ?>"><?php echo $year['tahun']; ?></option>
                    <?php endwhile; ?>
                <?php else: ?>
                    <option value="<?php echo date('Y'); ?>"><?php echo date('Y'); ?></option>
                <?php endif; ?>
            </select>
        </div>
        
        <div class="form-group">
            <button type="submit" class="btn btn-primary" style="width: auto;">
                Buat Laporan
            </button>
        </div>
    </form>
</div>

<script>
document.getElementById('tipe_laporan').addEventListener('change', function() {
    const tipe = this.value;
    const filterHarian = document.getElementById('filter_harian');
    const filterBulanan = document.getElementById('filter_bulanan');
    const filterTahunan = document.getElementById('filter_tahunan');

    filterHarian.style.display = 'none';
    filterBulanan.style.display = 'none';
    filterTahunan.style.display = 'none';

    if (tipe === 'harian') {
        filterHarian.style.display = 'block';
    } else if (tipe === 'bulanan') {
        filterBulanan.style.display = 'block';
    } else if (tipe === 'tahunan') {
        filterTahunan.style.display = 'block';
    }
});
// Panggil sekali saat halaman dimuat
document.getElementById('tipe_laporan').dispatchEvent(new Event('change'));
</script>

<?php require_once '../includes/footer.php'; ?>