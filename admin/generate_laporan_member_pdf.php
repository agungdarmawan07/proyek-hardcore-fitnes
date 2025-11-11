<?php
require_once '../includes/session_check.php';
require_once '../config/database.php';
require_once '../lib/fpdf186/fpdf.php';
require_once '../includes/functions.php';

check_role(['admin']);

// Ambil filter dari form POST
$tipe_laporan = $_POST['tipe_laporan'] ?? 'tahunan';
$filter_tahun = $_POST['filter_tahun'] ?? date('Y');

class PDF extends FPDF
{
    public $report_year;
    function setReportYear($year) { $this->report_year = $year; }

    function Header() {
        if ($this->PageNo() == 1) {
            $this->SetFont('Arial','B',16);
            $this->Cell(0,7,'HARDCORE FITNESS',0,1,'C');
            $this->SetFont('Arial','',12);
            $this->Cell(0,7,'Rekapitulasi Laporan Member Aktif',0,1,'C');
            $this->SetFont('Arial','',11);
            $this->Cell(0,7,$this->report_year,0,1,'C');
            $this->Ln(8);
        }
    }
    
    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
        $this->Cell(0,10,'Halaman '.$this->PageNo().'/{nb}',0,0,'C');
    }

    function DrawComplexHeader() {
        $this->SetFont('Arial','B',9);
        $this->SetFillColor(230,230,230);
        $y1 = $this->GetY();
        $x_start = $this->GetX();
        $this->MultiCell(15, 18, 'No', 1, 'C', true);
        $this->SetXY($x_start + 15, $y1);
        $this->MultiCell(25, 18, 'Bulan', 1, 'C', true);
        $this->SetXY($x_start + 40, $y1);
        $this->Cell(150, 6, 'Kategori', 1, 0, 'C', true);
        $this->Cell(85, 6, 'Jumlah', 1, 1, 'C', true);
        $this->SetY($y1 + 6);
        $this->SetX($x_start + 40);
        $this->Cell(50, 6, 'Mahasiswa <= 22', 1, 0, 'C', true);
        $this->Cell(50, 6, 'Mahasiswa > 22', 1, 0, 'C', true);
        $this->Cell(50, 6, 'Umum', 1, 0, 'C', true);
        $this->Cell(42.5, 12, 'Aktif', 1, 0, 'C', true);
        $this->Cell(42.5, 12, 'Tidak Aktif', 1, 1, 'C', true);
        $this->SetY($y1 + 12);
        $this->SetX($x_start + 40);
        $this->Cell(25, 6, 'Aktif', 1, 0, 'C', true);
        $this->Cell(25, 6, 'Tidak Aktif', 1, 0, 'C', true);
        $this->Cell(25, 6, 'Aktif', 1, 0, 'C', true);
        $this->Cell(25, 6, 'Tidak Aktif', 1, 0, 'C', true);
        $this->Cell(25, 6, 'Aktif', 1, 0, 'C', true);
        $this->Cell(25, 6, 'Tidak Aktif', 1, 1, 'C', true);
    }
}

// Inisiasi PDF
$pdf = new PDF('L', 'mm', 'A4');
$pdf->AliasNbPages();
$pdf->setReportYear($filter_tahun);

// PERBAIKAN: Mengganti 'u.id' menjadi 'u.user_id' pada klausa JOIN
$sql = "SELECT YEAR(u.created_at) as tahun, MONTH(u.created_at) as grup_angka, DATE_FORMAT(u.created_at, '%M') as grup,
            SUM(CASE WHEN m.kategori = 'Mahasiswa <= 22' AND (m.masa_aktif_hingga IS NOT NULL AND m.masa_aktif_hingga >= CURDATE()) THEN 1 ELSE 0 END) AS mhs22_aktif,
            SUM(CASE WHEN m.kategori = 'Mahasiswa <= 22' AND (m.masa_aktif_hingga IS NULL OR m.masa_aktif_hingga < CURDATE()) THEN 1 ELSE 0 END) AS mhs22_tidak_aktif,
            SUM(CASE WHEN m.kategori = 'Mahasiswa > 22' AND (m.masa_aktif_hingga IS NOT NULL AND m.masa_aktif_hingga >= CURDATE()) THEN 1 ELSE 0 END) AS mhs23_aktif,
            SUM(CASE WHEN m.kategori = 'Mahasiswa > 22' AND (m.masa_aktif_hingga IS NULL OR m.masa_aktif_hingga < CURDATE()) THEN 1 ELSE 0 END) AS mhs23_tidak_aktif,
            SUM(CASE WHEN m.kategori = 'Umum' AND (m.masa_aktif_hingga IS NOT NULL AND m.masa_aktif_hingga >= CURDATE()) THEN 1 ELSE 0 END) AS umum_aktif,
            SUM(CASE WHEN m.kategori = 'Umum' AND (m.masa_aktif_hingga IS NULL OR m.masa_aktif_hingga < CURDATE()) THEN 1 ELSE 0 END) AS umum_tidak_aktif
        FROM users u JOIN members m ON u.user_id = m.user_id
        WHERE u.user_type = 'member' AND YEAR(u.created_at) = ?
        GROUP BY grup, grup_angka, tahun ORDER BY grup_angka ASC";
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("i", $filter_tahun);
$stmt->execute();
$result = $stmt->get_result();

$pdf->AddPage();
$pdf->DrawComplexHeader(false); // false untuk header bulanan

// Isi Tabel
$pdf->SetFont('Arial','',10);
// --- Inisialisasi variabel untuk grand total ---
$grand_total_mhs22_aktif = 0; $grand_total_mhs22_tidak_aktif = 0;
$grand_total_mhs23_aktif = 0; $grand_total_mhs23_tidak_aktif = 0;
$grand_total_umum_aktif = 0; $grand_total_umum_tidak_aktif = 0;
$grand_total_aktif = 0; $grand_total_tidak_aktif = 0;

if ($result->num_rows > 0) {
    $nomor = 1;
    while($row = $result->fetch_assoc()) {
        $total_aktif = $row['mhs22_aktif'] + $row['mhs23_aktif'] + $row['umum_aktif'];
        $total_tidak_aktif = $row['mhs22_tidak_aktif'] + $row['mhs23_tidak_aktif'] + $row['umum_tidak_aktif'];
        
        $grup_label = $row['grup'] . ' ' . $row['tahun'];

        $pdf->Cell(15, 8, $nomor++, 1, 0, 'C');
        $pdf->Cell(25, 8, $grup_label, 1, 0, 'L');
        $pdf->Cell(25, 8, $row['mhs22_aktif'], 1, 0, 'C');
        $pdf->Cell(25, 8, $row['mhs22_tidak_aktif'], 1, 0, 'C');
        $pdf->Cell(25, 8, $row['mhs23_aktif'], 1, 0, 'C');
        $pdf->Cell(25, 8, $row['mhs23_tidak_aktif'], 1, 0, 'C');
        $pdf->Cell(25, 8, $row['umum_aktif'], 1, 0, 'C');
        $pdf->Cell(25, 8, $row['umum_tidak_aktif'], 1, 0, 'C');
        $pdf->Cell(42.5, 8, $total_aktif, 1, 0, 'C');
        $pdf->Cell(42.5, 8, $total_tidak_aktif, 1, 1, 'C');
        
        // Akumulasi grand total
        $grand_total_mhs22_aktif += $row['mhs22_aktif']; $grand_total_mhs22_tidak_aktif += $row['mhs22_tidak_aktif'];
        $grand_total_mhs23_aktif += $row['mhs23_aktif']; $grand_total_mhs23_tidak_aktif += $row['mhs23_tidak_aktif'];
        $grand_total_umum_aktif += $row['umum_aktif']; $grand_total_umum_tidak_aktif += $row['umum_tidak_aktif'];
        $grand_total_aktif += $total_aktif; $grand_total_tidak_aktif += $total_tidak_aktif;
    }
    
    // --- Mencetak baris Total Member ---
    $pdf->SetFont('Arial','B',10);
    $pdf->Cell(40, 8, 'Total Member', 1, 0, 'C');
    $pdf->Cell(25, 8, $grand_total_mhs22_aktif, 1, 0, 'C');
    $pdf->Cell(25, 8, $grand_total_mhs22_tidak_aktif, 1, 0, 'C');
    $pdf->Cell(25, 8, $grand_total_mhs23_aktif, 1, 0, 'C');
    $pdf->Cell(25, 8, $grand_total_mhs23_tidak_aktif, 1, 0, 'C');
    $pdf->Cell(25, 8, $grand_total_umum_aktif, 1, 0, 'C');
    $pdf->Cell(25, 8, $grand_total_umum_tidak_aktif, 1, 0, 'C');
    $pdf->Cell(42.5, 8, $grand_total_aktif, 1, 0, 'C');
    $pdf->Cell(42.5, 8, $grand_total_tidak_aktif, 1, 1, 'C');

} else {
    $pdf->Cell(275, 10, 'Tidak ada data member untuk tahun yang dipilih.', 1, 1, 'C');
}

// Blok Tanda Tangan
$pdf->Ln(20);
$pdf->SetFont('Arial','',11);
$pdf->Cell(190);
$pdf->Cell(0,7,'Padang,      ' . date('F Y'),0,1,'C');
$pdf->Ln(20);
$pdf->Cell(190);
$pdf->SetFont('Arial','B',11);
$pdf->Cell(0,7,'( Riski Fernandes )',0,1,'C');
$pdf->SetFont('Arial','',11);
$pdf->Cell(190);
$pdf->Cell(0,7,'Administrator',0,1,'C');

$nama_file = 'Laporan_Rekapitulasi_Bulanan.pdf';
$pdf->Close();
$pdf->Output('I', $nama_file);
?>