<?php
$page_title = 'Laporan Rekapitulasi Member';
require_once '../includes/session_check.php';
require_once '../config/database.php';
require_once '../includes/header.php';

check_role(['admin']);

// Ambil tahun-tahun unik dari data member untuk filter
$years_query = $koneksi->query("SELECT DISTINCT YEAR(created_at) as tahun FROM users WHERE user_type = 'member' ORDER BY tahun DESC");
?>

<div class="card">
    <h2>Laporan Rekapitulasi Member Aktif</h2>
    <p>Pilih tahun untuk membuat laporan ringkasan keaktifan member dalam format PDF.</p>
</div>

<div class="card">
    <h3>Generate Laporan Tahunan</h3>
    <form action="generate_laporan_member_pdf.php" method="POST" target="_blank">
        <div class="form-group">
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

<?php require_once '../includes/footer.php'; ?>