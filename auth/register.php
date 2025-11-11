<?php
session_start();
$page_title = 'Pendaftaran Member Baru';
require_once '../includes/header.php'; 

$error_message = $_SESSION['error'] ?? null;
$success_message = $_SESSION['success'] ?? null;

unset($_SESSION['error']);
unset($_SESSION['success']);
?>

<div class="auth-container">
    <div class="auth-card">
        <h2>Daftar Akun Baru</h2>
        <p>Isi formulir di bawah ini untuk menjadi member Hardcore Fitness.</p>
        
        <?php if ($error_message): ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($success_message): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($success_message); ?>
            </div>
        <?php endif; ?>

        <form action="proses_register.php" method="POST">
            <div class="form-group">
                <label for="nama_lengkap">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" id="nama_lengkap" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="email">Alamat Email</label>
                <input type="email" name="email" id="email" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="tanggal_lahir">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Daftar Sekarang</button>
        </form>
        <div class="auth-footer">
            <p>Sudah punya akun? <a href="login.php">Login di sini</a>.</p>
        </div>
    </div>
</div>

<?php 
require_once '../includes/footer.php'; 
?>