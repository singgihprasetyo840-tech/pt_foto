<?php
session_start();
include "../config/koneksi.php";

// pastikan hanya admin yang bisa mengakses
if (!isset($_SESSION['level']) || $_SESSION['level'] != 'admin') {
    header('Location: ../index.php');
    exit;
}

if (!empty($_GET['id'])) {
    $id = intval($_GET['id']);

    // ambil nama file dari database
    $q = mysqli_query($koneksi, "SELECT nama_file FROM foto_pekerjaan WHERE id=$id");
    if ($d = mysqli_fetch_assoc($q)) {
        $filePath = "../uploads/" . $d['nama_file'];

        // hapus file jika ada
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }

    // hapus data dari database
    mysqli_query($koneksi, "DELETE FROM foto_pekerjaan WHERE id=$id");
}

// kembali ke halaman admin
header('Location: index.php');
exit;
?>
