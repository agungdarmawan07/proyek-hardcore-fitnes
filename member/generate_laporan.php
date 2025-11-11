<?php
require_once '../includes/session_check.php';
require_once '../config/database.php';
require_once '../lib/fpdf186/fpdf.php';
require_once '../includes/functions.php';

// --- LOGIKA UNTUK AKSES ADMIN DAN MEMBER ---
$user_id_to_generate = 0;

// Cek jika yang mengakses adalah Admin dan ada parameter member_id di URL
if ($_SESSION['user_type'] == 'admin' && isset($_GET['member_id'])) {
    check_role(['admin']); // Pastikan hanya admin
    $user_id_to_generate = (int)$_GET['member_id'];
} else {
    // Jika tidak, asumsikan yang mengakses adalah member untuk dirinya sendiri
    check_role(['member']);
    $user_id_to_generate = $_SESSION['user_id'];
}

if ($user_id_to_generate == 0) {
    die("Akses tidak valid atau ID member tidak ditemukan.");
}

// Mengambil semua data yang diperlukan menggunakan ID yang sudah ditentukan
// PERBAIKAN: Menggunakan 'user_id' sebagai pengganti 'id'
$stmt_user = $koneksi->prepare("SELECT u.user_id, u.nama_lengkap, u.email, u.created_at, m.kategori FROM users u JOIN members m ON u.user_id = m.user_id WHERE u.user_id = ?");
$stmt_user->bind_param("i", $user_id_to_generate);
$stmt_user->execute();
$user = $stmt_user->get_result()->fetch_assoc();

if(!$user) {
    die("Data member tidak ditemukan.");
}

// Mengambil riwayat pembayaran user
// PERBAIKAN: Memilih kolom secara spesifik, termasuk 'payment_id'
$stmt_payments = $koneksi->prepare("SELECT payment_id, tanggal_bayar, deskripsi, jumlah_bayar FROM payments WHERE member_id = ? ORDER BY tanggal_bayar ASC");
$stmt_payments->bind_param("i", $user_id_to_generate);
$stmt_payments->execute();
$payments = $stmt_payments->get_result();

class PDF extends FPDF
{
    function Header() {
        $this->SetFont('Arial','B',16);
        $this->Cell(0,7,'HARDCORE FITNESS',0,1,'C');
        $this->SetFont('Arial','',12);
        $this->Cell(0,7,'Laporan Riwayat Pembayaran ',0,1,'C');
        $this->SetFont('Arial','',11);
        $this->Cell(0,7,' ' . date('d F Y'),0,1,'C');
        $this->Ln(8);
    }
    function Footer() {
        $this->SetY(-15); 
        $this->SetFont('Arial','I',8);
        $this->Cell(0,10,'Halaman '.$this->PageNo().'/{nb}',0,0,'C');
    }
}

$pdf = new PDF('P', 'mm', 'A4');
$pdf->AliasNbPages();
$pdf->AddPage();

// Informasi Member
$pdf->SetFont('Arial','',11);
$pdf->Cell(45, 7, 'Kode member');
$pdf->Cell(5, 7, ':', 0, 0, 'C');
// PERBAIKAN: Menggunakan 'user_id' dari hasil query
$pdf->Cell(80, 7, $user['user_id'], 0, 0, 'L');
$pdf->Cell(30, 7, 'Kategori');
$pdf->Cell(5, 7, ':', 0, 0, 'C');
$pdf->Cell(0, 7, str_replace('≤', '<=', $user['kategori']), 0, 1, 'L');
$pdf->Cell(45, 7, 'Nama');
$pdf->Cell(5, 7, ':', 0, 0, 'C');
$pdf->Cell(80, 7, $user['nama_lengkap'], 0, 0, 'L');
$pdf->Cell(30, 7, 'Tgl. Pendaftaran');
$pdf->Cell(5, 7, ':', 0, 0, 'C');
$pdf->Cell(0, 7, date('d-m-Y', strtotime($user['created_at'])), 0, 1, 'L');
$pdf->Ln(10);

// Header Tabel
$pdf->SetFont('Arial','B',10);
$pdf->SetFillColor(230,230,230);
$pdf->Cell(15, 8, 'No', 1, 0, 'C', true);
$pdf->Cell(40, 8, 'Tanggal Bayar', 1, 0, 'C', true);
$pdf->Cell(30, 8, 'No Faktur', 1, 0, 'C', true);
$pdf->Cell(65, 8, 'Deskripsi', 1, 0, 'C', true);
$pdf->Cell(40, 8, 'Jumlah', 1, 1, 'C', true);

// Isi Tabel
$pdf->SetFont('Arial','',10);
$total_pembayaran = 0;
if ($payments->num_rows > 0) {
    $nomor = 1;
    while($row = $payments->fetch_assoc()) {
        $pdf->Cell(15, 8, $nomor++, 1, 0, 'C');
        $pdf->Cell(40, 8, date('d-m-Y', strtotime($row['tanggal_bayar'])), 1, 0, 'L');
        // PERBAIKAN: Menggunakan 'payment_id' dari hasil query
        $pdf->Cell(30, 8, $row['payment_id'], 1, 0, 'C');
        $pdf->Cell(65, 8, str_replace('≤', '<=', $row['deskripsi']), 1, 0, 'L');
        $pdf->Cell(40, 8, formatRupiah($row['jumlah_bayar']), 1, 1, 'R');
        $total_pembayaran += $row['jumlah_bayar'];
    }
} else {
    $pdf->Cell(190, 10, 'Member ini belum memiliki riwayat pembayaran.', 1, 1, 'C');
}
$pdf->SetFont('Arial','B',10);
$pdf->Cell(150, 8, 'Total pembayaran', 1, 0, 'C');
$pdf->Cell(40, 8, formatRupiah($total_pembayaran), 1, 1, 'R');

// Blok Tanda Tangan
$pdf->Ln(20);
$pdf->SetFont('Arial','',11);
$pdf->Cell(120); 
$pdf->Cell(0,7,'Padang,       ' . date('F Y'),0,1,'C');
$pdf->Ln(20);
$pdf->Cell(120);
$pdf->SetFont('Arial','B',11);
$pdf->Cell(0,7,'( Riski Fernandes )',0,1,'C');
$pdf->SetFont('Arial','',11);
$pdf->Cell(120);
$pdf->Cell(0,7,'Administrator',0,1,'C');

$nama_file = 'Laporan_Pembayaran_'.str_replace(' ', '_', $user['nama_lengkap']).'.pdf';
$pdf->Close();
$pdf->Output('I', $nama_file);
?>