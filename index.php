<?php
session_start();
include "config/koneksi.php";

$err = ""; // pastikan variabel error selalu ada

if (isset($_POST['login'])) {
    $user = mysqli_real_escape_string($koneksi, $_POST['username']);
    $pass = md5($_POST['password']); // gunakan md5 sesuai database

    $q = mysqli_query($koneksi, "SELECT * FROM pengguna WHERE username='$user' AND password='$pass'");
    if (mysqli_num_rows($q) > 0) {
        $d = mysqli_fetch_array($q);
        $_SESSION['id'] = $d['id'];
        $_SESSION['username'] = $d['username'];
        $_SESSION['level'] = $d['level'];

        // arahkan sesuai level pengguna
        if ($d['level'] == 'admin') {
            header('Location: admin/index.php');
        } else {
            header('Location: pekerja/upload.php');
        }
        exit;
    } else {
        $err = "Login gagal: username atau password salah.";
    }
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>PT Foto - Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="min-height:100vh;">
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <h4 class="card-title mb-3 text-center">Login </h4>
          <?php if (!empty($err)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($err) ?></div>
          <?php endif; ?>
          <form method="post">
            <div class="mb-3">
              <input type="text" name="username" class="form-control" placeholder="Username" required>
            </div>
            <div class="mb-3">
              <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>
            <button class="btn btn-primary w-100" name="login">Masuk</button>
          </form>
          <hr>
          <p class="small text-muted mb-0 text-center">
            Admin: <b>admin / admin123</b><br>
            Pekerja contoh: <b>budi / budi123</b>
          </p>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
