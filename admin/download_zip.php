<?php
session_start();
include "../config/koneksi.php";

// Pastikan hanya admin yang bisa mengakses
if (!isset($_SESSION['level']) || $_SESSION['level'] != 'admin') {
    header('Location: ../index.php');
    exit;
}

// Nama file zip
$zipFileName = 'pt_foto_all_' . date('Ymd_His') . '.zip';
$tempFile = tempnam(sys_get_temp_dir(), 'ptf');

// Cek apakah ZipArchive tersedia
if (!class_exists('ZipArchive')) {
    die("Error: ZipArchive tidak tersedia di server PHP kamu.");
}

$zip = new ZipArchive();
if ($zip->open($tempFile, ZipArchive::OVERWRITE) !== TRUE) {
    die("Error: Gagal membuat file ZIP.");
}

// Ambil semua file foto dari database
$q = mysqli_query($koneksi, "SELECT nama_file FROM foto_pekerjaan");
while ($r = mysqli_fetch_assoc($q)) {
    $filePath = realpath(__DIR__ . '/../uploads/' . $r['nama_file']);
    if ($filePath && file_exists($filePath)) {
        $zip->addFile($filePath, basename($filePath));
    }
}

$zip->close();

// Set header untuk download
header('Content-Type: application/zip');
header('Content-Disposition: attachment; filename="' . $zipFileName . '"');
header('Content-Length: ' . filesize($tempFile));

// Baca dan kirim file ke browser
readfile($tempFile);

// Hapus file sementara
unlink($tempFile);
exit;
?>
