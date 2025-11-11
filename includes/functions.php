<?php
// Setel zona waktu default
date_default_timezone_set('Asia/Jakarta');

// Fungsi untuk memformat angka menjadi format Rupiah
function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// Fungsi untuk memeriksa dan memperbarui kategori member mahasiswa secara otomatis
function checkAndAutoUpdateCategory($member_id, $koneksi) {
    // 1. Ambil tanggal lahir dari tabel 'users'
    // PERBAIKAN: Menggunakan 'user_id' sebagai pengganti 'id'
    $stmt_user = $koneksi->prepare("SELECT tanggal_lahir FROM users WHERE user_id = ?");
    $stmt_user->bind_param("i", $member_id);
    $stmt_user->execute();
    $user_data = $stmt_user->get_result()->fetch_assoc();

    if ($user_data) {
        $stmt_member = $koneksi->prepare("SELECT status_verifikasi FROM members WHERE user_id = ?");
        $stmt_member->bind_param("i", $member_id);
        $stmt_member->execute();
        $member_status = $stmt_member->get_result()->fetch_assoc();
        
        // Hanya update kategori jika statusnya sudah 'approved'
        if ($member_status && $member_status['status_verifikasi'] == 'approved') {
            $tanggal_lahir = new DateTime($user_data['tanggal_lahir']);

            // 2. Hitung umur
            $today = new DateTime();
            $umur = $today->diff($tanggal_lahir)->y;

            // 3. Tentukan kategori baru berdasarkan umur
            $kategori_baru = ($umur <= 22) ? 'Mahasiswa <= 22' : 'Mahasiswa > 22';

            // 4. Update kategori di tabel 'members'
            $stmt_update = $koneksi->prepare("UPDATE members SET kategori = ? WHERE user_id = ?");
            $stmt_update->bind_param("si", $kategori_baru, $member_id);
            $stmt_update->execute();

            return $kategori_baru;
        }
    }
    // Kembalikan null jika tidak ada aksi
    return null;
}
?>