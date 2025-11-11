<?php 
$page_title = 'Selamat Datang di Hardcore Fitness';
require_once 'includes/header.php'; 
require_once 'config/database.php';
require_once 'includes/functions.php';

$packages_result = mysqli_query($koneksi, "SELECT * FROM packages ORDER BY FIELD(kategori_member, 'Umum', 'Mahasiswa > 22', 'Mahasiswa Maks 22 Tahun'), durasi_bulan");
$grouped_packages = [];
while($pkg = mysqli_fetch_assoc($packages_result)) {
    $grouped_packages[$pkg['kategori_member']][] = $pkg;
}
?>

<div class="hero-section">
    <img src="<?php echo $base_path; ?>/assets/images/hfff.jpg" alt="Latar Belakang Gym" class="hero-background-img">
    
    <div class="hero-content">
        <h1>Bentuk Tubuh Impian Anda di Sini</h1>
        <p>Dengan fasilitas modern dan instruktur profesional, Hardcore Fitness adalah tempat terbaik untuk memulai perjalanan kebugaran Anda.</p>
        <a href="#harga" class="btn btn-primary btn-large">Lihat Paket Harga</a>
    </div>
</div>


<div class="container" id="fitur">
    <div class="text-center" style="margin-bottom: 3rem;">
        <h2>Kenapa Memilih Hardcore Fitness?</h2>
        <p class="subtitle">Kami menyediakan lebih dari sekadar alat-alat gym.</p>
    </div>
    <div class="feature-grid">
        <div class="feature-item">
            <div class="feature-icon">🏋️</div>
            <h3>Fasilitas Modern</h3>
            <p>Peralatan kami lengkap, modern, dan terawat untuk memastikan keamanan dan kenyamanan Anda saat berlatih.</p>
        </div>
        <div class="feature-item">
            <div class="feature-icon">👨‍🏫</div>
            <h3>Instruktur Profesional</h3>
            <p>Tim instruktur kami bersertifikat dan siap membantu Anda mencapai target kebugaran dengan program yang tepat.</p>
        </div>
        <div class="feature-item">
            <div class="feature-icon">💖</div>
            <h3>Komunitas Positif</h3>
            <p>Bergabunglah dengan komunitas yang suportif dan saling memotivasi untuk gaya hidup yang lebih sehat.</p>
        </div>
    </div>
</div>


<div class="gallery-section" id="galeri">
    <div class="container">
        <div class="text-center" style="margin-bottom: 3rem;">
            <h2>Galeri Kami</h2>
            <p class="subtitle">Lihat lebih dekat suasana dan fasilitas yang kami tawarkan.</p>
        </div>
        <div class="gallery-grid">
            <div class="gallery-item">
                <img src="assets/images/area gym.jpg" alt="Suasana Gym Hardcore Fitness">
            </div>
            <div class="gallery-item">
                <img src="assets/images/akat beban.jpg" alt="Area Angkat Beban">
            </div>
            <div class="gallery-item">
                <img src="assets/images/cardio.jpg" alt="Peralatan Kardio">
            </div>
        </div>
    </div>
</div>


<div class="container" id="harga">
    <div class="text-center" style="margin-bottom: 3rem;">
        <h2>Paket Membership Fleksibel</h2>
        <p class="subtitle">Pilih paket yang paling sesuai dengan kebutuhan dan budget Anda.</p>
    </div>
    <?php foreach ($grouped_packages as $kategori => $packages): ?>
        <div class="category-section">
            <h3 class="category-title"><?php echo htmlspecialchars($kategori); ?></h3>
            <div class="pricing-grid">
                <?php foreach ($packages as $pkg): ?>
                <div class="pricing-card">
                    <div class="pricing-header">
                        <h4><?php echo htmlspecialchars($pkg['nama_paket']); ?></h4>
                    </div>
                    <div class="pricing-body">
                        <div class="price"><?php echo formatRupiah($pkg['harga']); ?></div>
                        <p>Akses penuh ke semua fasilitas gym selama periode aktif.</p>
                        <a href="<?php echo $base_path; ?>/auth/register.php" class="btn btn-primary">Daftar Sekarang</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>


<div class="container" id="gabung">
    <div class="text-center" style="margin-bottom: 3rem;">
        <h2>Bergabunglah Bersama Kami</h2>
        <p class="subtitle">Akses dashboard Anda atau daftar menjadi member baru hari ini.</p>
    </div>
    <div class="cta-grid">
        <div class="cta-card">
            <h3>Sudah Menjadi Member?</h3>
            <p>Login untuk melihat status membership, riwayat pembayaran, dan melakukan booking instruktur.</p>
            <a href="<?php echo $base_path; ?>/auth/login.php" class="btn btn-primary">Login ke Akun Anda</a>
        </div>
        <div class="cta-card cta-card-alt">
            <h3>Member Baru?</h3>
            <p>Daftarkan diri Anda sekarang untuk memulai perjalanan kebugaran Anda bersama kami dan nikmati semua fasilitasnya.</p>
            <a href="<?php echo $base_path; ?>/auth/register.php" class="btn btn-light">Daftar Sekarang</a>
        </div>
    </div>
</div>


<div class="container" id="lokasi">
    <div class="text-center" style="margin-bottom: 3rem;">
        <h2>Temukan Kami</h2>
        <p class="subtitle">Kunjungi kami di lokasi yang strategis dan mudah dijangkau.</p>
    </div>
    <div class="card">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.2604941052014!2d100.39741867472398!3d-0.9581104990326287!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2fd4b9532be163b3%3A0x75524a9d158b5ac0!2sHARDCORE%20FITNESS!5e0!3m2!1sid!2sid!4v1750378471742!5m2!1sid!2sid" width="100%" height="450" style="border:0; border-radius: 8px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
</div>


<?php require_once 'includes/footer.php'; ?>