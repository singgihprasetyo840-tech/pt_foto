<?php
session_start();
include "../config/koneksi.php";
if (!isset($_SESSION['level']) || $_SESSION['level'] != 'admin') {
    header('Location: ../index.php');
    exit;
}

$msg = "";
if (isset($_POST['simpan'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = md5($_POST['password']); // pakai md5 biar cocok dengan login.php
    $level = 'pekerja';

    // cek apakah username sudah ada
    $cek = mysqli_query($koneksi, "SELECT * FROM pengguna WHERE username='$username'");
    if (mysqli_num_rows($cek) > 0) {
        $msg = "<div class='alert alert-warning'>Username sudah terdaftar!</div>";
    } else {
        mysqli_query($koneksi, "INSERT INTO pengguna (username, password, level) VALUES ('$username', '$password', '$level')");
        $msg = "<div class='alert alert-success'>Pekerja baru berhasil ditambahkan!</div>";
    }
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Tambah Pekerja - PT Foto</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4 bg-light">
<div class="container">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Tambah Pekerja</h3>
    <div>
      <a href="index.php" class="btn btn-secondary btn-sm">Kembali</a>
      <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>

  <?= $msg ?>

  <form method="post" class="card p-4 shadow-sm">
    <div class="mb-3">
      <label class="form-label">Username</label>
      <input type="text" name="username" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Password</label>
      <input type="password" name="password" class="form-control" required>
    </div>

    <button class="btn btn-success" name="simpan">Simpan</button>
  </form>
</div>
</body>
</html>
