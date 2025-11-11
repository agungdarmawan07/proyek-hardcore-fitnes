<?php
require_once '../includes/session_check.php';
require_once '../config/database.php';
require_once '../lib/fpdf186/fpdf.php';
require_once '../includes/functions.php';

check_role(['admin']);

$tipe_laporan = $_POST['tipe_laporan'] ?? 'harian';
$filter_hari = $_POST['filter_hari'] ?? date('Y-m-d');
$filter_bulan = $_POST['filter_bulan'] ?? date('Y-m');
$filter_tahun = $_POST['filter_tahun'] ?? date('Y');

class PDF extends FPDF {
    public $title_name;
    public $date_string;

    function setReportDetails($title, $date) {
        $this->title_name = $title;
        $this->date_string = $date;
    }

    function Header() {
        $this->SetFont('Arial','B',14);
        $this->Cell(0,7,'HARDCORE FITNESS',0,1,'C');
        $this->SetFont('Arial','',12);
        $this->Cell(0,7,$this->title_name,0,1,'C');
        $this->SetFont('Arial','',11);
        $this->Cell(0,7,$this->date_string,0,1,'C');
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

if ($tipe_laporan == 'harian') {
    $pdf->setReportDetails('Laporan Pembayaran Member', date('d F Y', strtotime($filter_hari)));
    $pdf->AddPage('L');

    $sql = "SELECT p.payment_id AS no_faktur, u.user_id AS kode_member, u.nama_lengkap, m.kategori, p.deskripsi, p.jumlah_bayar 
            FROM payments p 
            JOIN users u ON p.member_id = u.user_id 
            JOIN members m ON u.user_id = m.user_id
            WHERE p.tanggal_bayar = ? 
            ORDER BY p.payment_id ASC";
    $stmt = $koneksi->prepare($sql);
    $stmt->bind_param("s", $filter_hari);
    $stmt->execute();
    $result = $stmt->get_result();

    $pdf->SetFont('Arial','B',9);
    $pdf->Cell(10, 8, 'No', 1, 0, 'C');
    $pdf->Cell(25, 8, 'No Faktur', 1, 0, 'C');
    $pdf->Cell(30, 8, 'Kode Member', 1, 0, 'C');
    $pdf->Cell(60, 8, 'Nama Member', 1, 0, 'C');
    $pdf->Cell(40, 8, 'Kategori', 1, 0, 'C');
    $pdf->Cell(60, 8, 'Deskripsi', 1, 0, 'C');
    $pdf->Cell(35, 8, 'Jumlah', 1, 1, 'C');

    $pdf->SetFont('Arial','',9);
    $no = 1; $total = 0;
    while($row = $result->fetch_assoc()) {
        $pdf->Cell(10, 8, $no++, 1, 0, 'C');
        $pdf->Cell(25, 8, $row['no_faktur'], 1, 0, 'C');
        $pdf->Cell(30, 8, $row['kode_member'], 1, 0, 'C');
        $pdf->Cell(60, 8, $row['nama_lengkap'], 1, 0, 'L');
        $pdf->Cell(40, 8, $row['kategori'], 1, 0, 'L');
        $pdf->Cell(60, 8, $row['deskripsi'], 1, 0, 'L');
        $pdf->Cell(35, 8, formatRupiah($row['jumlah_bayar']), 1, 1, 'R');
        $total += $row['jumlah_bayar'];
    }
    $pdf->SetFont('Arial','B',9);
    $pdf->Cell(225, 8, 'Total Pendapatan', 1, 0, 'C');
    $pdf->Cell(35, 8, formatRupiah($total), 1, 1, 'R');
}

elseif ($tipe_laporan == 'bulanan') {
    $pdf->setReportDetails('Rekapitulasi Pembayaran Member', date('F Y', strtotime($filter_bulan)));
    $pdf->AddPage('L'); 

    // PERBAIKAN QUERY BULANAN
    $sql = "SELECT p.payment_id AS no_faktur, p.tanggal_bayar, u.user_id AS kode_member, u.nama_lengkap, p.deskripsi, p.jumlah_bayar
            FROM payments p 
            JOIN users u ON p.member_id = u.user_id
            WHERE DATE_FORMAT(p.tanggal_bayar, '%Y-%m') = ? 
            ORDER BY p.tanggal_bayar ASC";
    $stmt = $koneksi->prepare($sql);
    $stmt->bind_param("s", $filter_bulan);
    $stmt->execute();
    $result = $stmt->get_result();

    $pdf->SetFont('Arial','B',9);
    $pdf->Cell(10, 8, 'No', 1, 0, 'C');
    $pdf->Cell(25, 8, 'No Faktur', 1, 0, 'C');
    $pdf->Cell(30, 8, 'Tgl. Bayar', 1, 0, 'C');
    $pdf->Cell(30, 8, 'Kode Member', 1, 0, 'C');
    $pdf->Cell(60, 8, 'Nama Member', 1, 0, 'C');
    $pdf->Cell(60, 8, 'Deskripsi', 1, 0, 'C');
    $pdf->Cell(35, 8, 'Jumlah', 1, 1, 'C');

    $pdf->SetFont('Arial','',9);
    $no = 1; $total = 0;
    while($row = $result->fetch_assoc()) {
        $pdf->Cell(10, 8, $no++, 1, 0, 'C');
        $pdf->Cell(25, 8, $row['no_faktur'], 1, 0, 'C');
        $pdf->Cell(30, 8, date('d-m-Y', strtotime($row['tanggal_bayar'])), 1, 0, 'L');
        $pdf->Cell(30, 8, $row['kode_member'], 1, 0, 'C');
        $pdf->Cell(60, 8, $row['nama_lengkap'], 1, 0, 'L');
        $pdf->Cell(60, 8, $row['deskripsi'], 1, 0, 'L');
        $pdf->Cell(35, 8, formatRupiah($row['jumlah_bayar']), 1, 1, 'R');
        $total += $row['jumlah_bayar'];
    }
    $pdf->SetFont('Arial','B',9);
    $pdf->Cell(215, 8, 'Total Pendapatan', 1, 0, 'C');
    $pdf->Cell(35, 8, formatRupiah($total), 1, 1, 'R');

    // Catatan
    $pdf->Ln(10);
    $pdf->SetFont('Arial','B',9);
    $pdf->Cell(0, 6, 'Catatan', 0, 1);
    $pdf->Cell(60, 8, 'Kategori', 1, 0, 'C');
    $pdf->Cell(40, 8, 'Jumlah Orang', 1, 0, 'C');
    $pdf->Cell(60, 8, 'Jumlah Pembayaran', 1, 1, 'C');

    // PERBAIKAN QUERY CATATAN BULANAN
    $sql2 = "SELECT m.kategori, COUNT(DISTINCT p.member_id) AS jumlah_orang, SUM(p.jumlah_bayar) AS jumlah_pembayaran 
             FROM payments p 
             JOIN users u ON p.member_id = u.user_id 
             JOIN members m ON u.user_id = m.user_id
             WHERE DATE_FORMAT(p.tanggal_bayar, '%Y-%m') = ? 
             GROUP BY m.kategori";
    $stmt2 = $koneksi->prepare($sql2);
    $stmt2->bind_param("s", $filter_bulan);
    $stmt2->execute();
    $res = $stmt2->get_result();

    $total_orang = 0; $total_bayar = 0;
    $pdf->SetFont('Arial','',9);
    while($r = $res->fetch_assoc()) {
        $pdf->Cell(60, 8, $r['kategori'], 1, 0, 'L');
        $pdf->Cell(40, 8, $r['jumlah_orang'], 1, 0, 'C');
        $pdf->Cell(60, 8, formatRupiah($r['jumlah_pembayaran']), 1, 1, 'R');
        $total_orang += $r['jumlah_orang'];
        $total_bayar += $r['jumlah_pembayaran'];
    }
    $pdf->SetFont('Arial','B',9);
    $pdf->Cell(60, 8, 'Total', 1, 0, 'C');
    $pdf->Cell(40, 8, $total_orang, 1, 0, 'C');
    $pdf->Cell(60, 8, formatRupiah($total_bayar), 1, 1, 'R');
}

elseif ($tipe_laporan == 'tahunan') {

    $pdf->setReportDetails('Rekapitulasi Pembayaran Member', 'Tahun ' . $filter_tahun);
    $pdf->AddPage();
    
    $w_no = 10;
    $w_bulan = 30;
    $w_kategori = 35;
    $w_total = 40;
    $lebar_tabel = $w_no + $w_bulan + ($w_kategori * 3) + $w_total;
    $posX = ($pdf->GetPageWidth() - $lebar_tabel) / 2;

    $pdf->SetFont('Arial', 'B', 9);
    $pdf->SetX($posX);
    $y1 = $pdf->GetY();
    $pdf->Cell($w_no, 16, 'No', 1, 0, 'C');
    $pdf->Cell($w_bulan, 16, 'Bulan', 1, 0, 'C');
    $x_kategori = $pdf->GetX();
    $pdf->Cell($w_kategori * 3, 8, 'Kategori', 'LTR', 0, 'C');
    $pdf->SetXY($x_kategori, $y1 + 8);
    $pdf->Cell($w_kategori, 8, 'Mahasiswa <=22', 1, 0, 'C');
    $pdf->Cell($w_kategori, 8, 'Mahasiswa >22', 1, 0, 'C');
    $pdf->Cell($w_kategori, 8, 'Umum', 1, 0, 'C');
    $pdf->SetXY($x_kategori + ($w_kategori * 3), $y1);
    $pdf->Cell($w_total, 16, 'Total', 1, 1, 'C');

    // PERBAIKAN QUERY TAHUNAN DAN LOGIKA KATEGORI
    $sql = "
        SELECT 
            DATE_FORMAT(p.tanggal_bayar, '%m') AS bulan,
            m.kategori,
            SUM(p.jumlah_bayar) AS total
        FROM payments p
        JOIN users u ON p.member_id = u.user_id
        JOIN members m ON u.user_id = m.user_id
        WHERE DATE_FORMAT(p.tanggal_bayar, '%Y') = ?
        GROUP BY bulan, m.kategori
        ORDER BY bulan ASC
    ";
    $stmt = $koneksi->prepare($sql);
    $stmt->bind_param("s", $filter_tahun);
    $stmt->execute();
    $result = $stmt->get_result();

    $data_per_bulan = [];
    while($row = $result->fetch_assoc()) {
        $bulan = $row['bulan'];
        $kategori = $row['kategori'];
        if (!isset($data_per_bulan[$bulan])) {
            $data_per_bulan[$bulan] = ['Mahasiswa <= 22' => 0, 'Mahasiswa > 22' => 0, 'Umum' => 0];
        }
        // Pastikan hanya kategori yang valid yang diisi
        if (array_key_exists($kategori, $data_per_bulan[$bulan])) {
            $data_per_bulan[$bulan][$kategori] = $row['total'];
        }
    }

    $pdf->SetFont('Arial', '', 9);
    $bulanList = [
        '01'=>'Januari', '02'=>'Februari', '03'=>'Maret', '04'=>'April', 
        '05'=>'Mei', '06'=>'Juni', '07'=>'Juli', '08'=>'Agustus', 
        '09'=>'September', '10'=>'Oktober', '11'=>'November', '12'=>'Desember'
    ];

    $no = 1;
    $grand_total = 0;
    $total_kategori = ['Mahasiswa <= 22' => 0, 'Mahasiswa > 22' => 0, 'Umum' => 0];

    // Loop berdasarkan semua bulan untuk memastikan semua baris muncul
    foreach ($bulanList as $bln_kode => $bln_nama) {
        $kategori_data = $data_per_bulan[$bln_kode] ?? ['Mahasiswa <= 22' => 0, 'Mahasiswa > 22' => 0, 'Umum' => 0];
        $total_bulanan = array_sum($kategori_data);

        $pdf->SetX($posX);
        $pdf->Cell($w_no, 8, $no++, 1, 0, 'C');
        $pdf->Cell($w_bulan, 8, $bln_nama, 1, 0, 'L');
        $pdf->Cell($w_kategori, 8, formatRupiah($kategori_data['Mahasiswa <= 22']), 1, 0, 'R');
        $pdf->Cell($w_kategori, 8, formatRupiah($kategori_data['Mahasiswa > 22']), 1, 0, 'R');
        $pdf->Cell($w_kategori, 8, formatRupiah($kategori_data['Umum']), 1, 0, 'R');
        $pdf->Cell($w_total, 8, formatRupiah($total_bulanan), 1, 1, 'R');

        $total_kategori['Mahasiswa <= 22'] += $kategori_data['Mahasiswa <= 22'];
        $total_kategori['Mahasiswa > 22'] += $kategori_data['Mahasiswa > 22'];
        $total_kategori['Umum'] += $kategori_data['Umum'];
        $grand_total += $total_bulanan;
    }

    $pdf->SetFont('Arial', 'B', 9);
    $pdf->SetX($posX);
    $pdf->Cell($w_no + $w_bulan, 8, 'Jumlah Pendapatan', 1, 0, 'C');
    $pdf->Cell($w_kategori, 8, formatRupiah($total_kategori['Mahasiswa <= 22']), 1, 0, 'R');
    $pdf->Cell($w_kategori, 8, formatRupiah($total_kategori['Mahasiswa > 22']), 1, 0, 'R');
    $pdf->Cell($w_kategori, 8, formatRupiah($total_kategori['Umum']), 1, 0, 'R');
    $pdf->Cell($w_total, 8, formatRupiah($grand_total), 1, 1, 'R');
}

// Tanda Tangan
$pdf->Ln(20);
$pdf->SetFont('Arial','',11);

$page_width = $pdf->GetPageWidth();
$pdf->SetX($page_width - 100);
$pdf->MultiCell(90, 5, 'Padang, ' . date('d F Y'), 0, 'C');
$pdf->Ln(15);
$pdf->SetX($page_width - 100);
$pdf->SetFont('Arial','B',11);
$pdf->MultiCell(90, 5, '( Riski Fernandes )', 0, 'C');
$pdf->SetFont('Arial','',11);
$pdf->SetX($page_width - 100);
$pdf->MultiCell(90, 5, 'Administrator', 0, 'C');

$pdf->Output('I', 'Laporan_Pembayaran_Member.pdf');
?>