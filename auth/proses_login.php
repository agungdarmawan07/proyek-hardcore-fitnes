<?php
session_start();
require_once '../config/database.php';

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $pesan = "Email dan password tidak boleh kosong.";
    } else {
        $stmt = $koneksi->prepare("SELECT user_id, nama_lengkap, password, user_type FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        // PERUBAHAN: Membandingkan password sebagai teks biasa
        if ($user && $password == $user['password']) {
            // Regenerate session ID untuk keamanan
            session_regenerate_id(true);

            // Simpan data user ke session
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['nama'] = $user['nama_lengkap'];
            $_SESSION['user_type'] = $user['user_type'];

            // Redirect berdasarkan user_type
            if ($user['user_type'] == 'admin') {
                header("Location: ../admin/index.php");
            } elseif ($user['user_type'] == 'member') {
                header("Location: ../member/index.php");
            } elseif ($user['user_type'] == 'instructor') {
                header("Location: ../instructor/index.php");
            }
            exit();
        } else {
            $pesan = "Email atau password salah.";
        }
    }
}

if (!empty($pesan)) {
    header("Location: login.php?error=" . urlencode($pesan));
    exit();
}