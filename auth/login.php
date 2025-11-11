<?php 
$page_title = 'Login';
require_once '../includes/header.php'; 
?>

<div class="card" style="max-width: 500px; margin: 2rem auto;">
    <h2>Login Akun</h2> 

    <?php 
    if(isset($_GET['pesan'])){
        if($_GET['pesan'] == 'gagal'){
            echo '<div class="alert alert-danger">Login gagal! Email, password, atau peran salah.</div>';
        } else if($_GET['pesan'] == 'logout'){
            echo '<div class="alert alert-success">Anda telah berhasil logout.</div>';
        } else if($_GET['pesan'] == 'belum_login'){
            echo '<div class="alert alert-info">Anda harus login untuk mengakses halaman tersebut.</div>';
        } else if($_GET['pesan'] == 'akses_ditolak'){
             echo '<div class="alert alert-danger">Anda tidak memiliki hak akses ke halaman tersebut.</div>';
        }
    }
    ?>

    <form action="proses_login.php" method="POST">
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <div class="password-wrapper">
                <input type="password" id="password" name="password" required>
                <span class="toggle-password" id="togglePassword">
                    </span>
            </div>
        </div>
        <div class="form-group">
            <label>Login sebagai:</label>
            <div style="display: flex; gap: 1rem;">
                <label><input type="radio" name="role" value="member" checked> Member</label>
                <label><input type="radio" name="role" value="instructor"> Instruktur</label>
            </div>
        </div>
        <button type="submit" class="btn btn-primary" style="width: 100%;">Login</button>
        <p>Belum punya akun? <a href="register.php">Daftar di sini</a>.</p>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');

    togglePassword.addEventListener('click', function() {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        this.classList.toggle('is-toggled');
    });
});
</script>

<?php require_once '../includes/footer.php'; ?>