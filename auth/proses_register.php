<?php
session_start();
require_once '../config/database.php';

// Pastikan koneksi database berhasil
if ($koneksi->connect_error) {
    // Kirim error koneksi ke halaman register
    $_SESSION['error'] = "Koneksi ke database gagal: " . $koneksi->connect_error;
    header("Location: register.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_lengkap = $_POST['nama_lengkap'];
    $email = $_POST['email'];
    $password = $_POST['password']; // Menggunakan password plaintext sesuai permintaan
    $tanggal_lahir = $_POST['tanggal_lahir'];

    // Validasi dasar
    if (empty($nama_lengkap) || empty($email) || empty($password) || empty($tanggal_lahir)) {
        $_SESSION['error'] = "Semua field wajib diisi.";
        header("Location: register.php");
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = "Format email tidak valid.";
        header("Location: register.php");
        exit();
    }

    $koneksi->begin_transaction();

    try {
        // 1. Masukkan data ke tabel 'users'
        $stmt_user = $koneksi->prepare("INSERT INTO users (nama_lengkap, email, password, tanggal_lahir, user_type) VALUES (?, ?, ?, ?, 'member')");
        // Jika prepare gagal, artinya ada error di query (misal: nama tabel/kolom salah)
        if ($stmt_user === false) {
            throw new Exception("SQL Error (users): " . $koneksi->error);
        }
        $stmt_user->bind_param("ssss", $nama_lengkap, $email, $password, $tanggal_lahir);
        $stmt_user->execute();
        
        $user_id = $koneksi->insert_id;

        // Cek apakah user ID berhasil dibuat
        if ($user_id == 0) {
            throw new Exception("Gagal membuat user baru. Pastikan kolom 'user_id' di tabel 'users' adalah Primary Key dan AUTO_INCREMENT.");
        }

        // 2. Masukkan data ke tabel 'members'
        $stmt_member = $koneksi->prepare("INSERT INTO members (user_id, kategori) VALUES (?, 'Umum')");
        if ($stmt_member === false) {
            throw new Exception("SQL Error (members): " . $koneksi->error);
        }
        $stmt_member->bind_param("i", $user_id);
        $stmt_member->execute();

        // Jika semua berhasil, commit transaksi
        $koneksi->commit();
        
        $_SESSION['success'] = "Pendaftaran berhasil! Silakan login.";
        header("Location: login.php");
        exit();

    } catch (Exception $e) {
        // Jika ada error, batalkan semua perubahan
        $koneksi->rollback();
        
        if ($koneksi->errno == 1062) { // Kode error untuk duplikat email
            $_SESSION['error'] = "Email sudah terdaftar. Silakan gunakan email lain.";
        } else {
            // Tampilkan pesan error yang lebih detail untuk debugging
            $_SESSION['error'] = "Registrasi Gagal. " . $e->getMessage();
        }
        header("Location: register.php");
        exit();
    }
} else {
    // Jika halaman diakses langsung, redirect
    header("Location: register.php");
    exit();
}
?>