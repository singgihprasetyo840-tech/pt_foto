<?php
// koneksi database
$koneksi = mysqli_connect("localhost","root","","pt_foto");
if (!$koneksi) { die("Koneksi gagal: " . mysqli_connect_error()); }
?>