<?php
session_start();
include "../config/koneksi.php";
if (!isset($_SESSION['level']) || $_SESSION['level'] != 'admin') header('Location: ../index.php');

require_once __DIR__ . '/fpdf.php';

$filter = "WHERE 1";
if (!empty($_GET['tanggal'])) {
    $tgl = $_GET['tanggal'];
    $filter .= " AND DATE(f.tanggal_upload)='$tgl'";
}
if (!empty($_GET['pekerja'])) {
    $idp = intval($_GET['pekerja']);
    $filter .= " AND f.id_pengguna=$idp";
}

$q = mysqli_query($koneksi, "SELECT f.*, p.username FROM foto_pekerjaan f JOIN pengguna p ON f.id_pengguna=p.id $filter ORDER BY f.tanggal_upload DESC");

$pdf = new FPDF('L', 'mm', 'A4');
$pdf->AddPage();

$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, 'LAPORAN PEKERJAAN', 0, 1, 'C');
$pdf->Ln(5);

// Informasi filter
$pdf->SetFont('Arial', '', 11);
if (!empty($_GET['tanggal'])) $pdf->Cell(0, 8, 'Tanggal: ' . $_GET['tanggal'], 0, 1);
if (!empty($_GET['pekerja'])) {
    $nama = mysqli_fetch_array(mysqli_query($koneksi, "SELECT username FROM pengguna WHERE id=" . intval($_GET['pekerja'])));
    $pdf->Cell(0, 8, 'Pekerja: ' . $nama['username'], 0, 1);
}
$pdf->Ln(5);

$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFillColor(220, 220, 220);
$pdf->Cell(10, 8, 'No', 1, 0, 'C', true);
$pdf->Cell(45, 8, 'Nama Pekerja', 1, 0, 'C', true);
$pdf->Cell(100, 8, 'Keterangan', 1, 0, 'C', true);
$pdf->Cell(50, 8, 'Tanggal Upload', 1, 0, 'C', true);
$pdf->Cell(70, 8, 'Nama File', 1, 1, 'C', true);

$pdf->SetFont('Arial', '', 10);
$no = 1;
while ($r = mysqli_fetch_array($q)) {
    $pdf->Cell(10, 8, $no++, 1, 0, 'C');
    $pdf->Cell(45, 8, $r['username'], 1, 0);
    $pdf->Cell(100, 8, mb_substr($r['keterangan'], 0, 50), 1, 0);
    $pdf->Cell(50, 8, $r['tanggal_upload'], 1, 0, 'C');
    $pdf->Cell(70, 8, $r['nama_file'], 1, 1);
}

if ($no == 1) {
    $pdf->Cell(275, 8, 'Tidak ada data ditemukan.', 1, 1, 'C');
}

$pdf->Output('I', 'Laporan_Pekerjaan.pdf'); // tampil di browser dulu
exit;
?>
