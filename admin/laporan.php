<?php
session_start();
include "../config/koneksi.php";
if (!isset($_SESSION['level']) || $_SESSION['level'] != 'admin') header('Location: ../index.php');

$filter = "WHERE 1";
if (!empty($_GET['tanggal'])) {
    $tgl = $_GET['tanggal'];
    $filter .= " AND DATE(f.tanggal_upload)='$tgl'";
}
if (!empty($_GET['pekerja'])) {
    $idp = intval($_GET['pekerja']);
    $filter .= " AND f.id_pengguna=$idp";
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Laporan Foto Pekerjaan - PT Foto</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">📸 Laporan Foto Pekerjaan</h3>
    <div>
      <a href="index.php" class="btn btn-secondary btn-sm">Kembali</a>
      <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>

  <form method="get" class="row g-2 mb-3">
    <div class="col-md-3">
      <input type="date" name="tanggal" value="<?= htmlspecialchars($_GET['tanggal'] ?? '') ?>" class="form-control">
    </div>
    <div class="col-md-3">
      <select name="pekerja" class="form-select">
        <option value="">Semua Pekerja</option>
        <?php
        $p = mysqli_query($koneksi, "SELECT * FROM pengguna WHERE level='pekerja'");
        while ($pp = mysqli_fetch_array($p)) {
          $sel = (!empty($_GET['pekerja']) && $_GET['pekerja'] == $pp['id']) ? 'selected' : '';
          echo "<option value='$pp[id]' $sel>$pp[username]</option>";
        }
        ?>
      </select>
    </div>
    <div class="col-md-6 d-flex gap-2">
      <button class="btn btn-primary">Filter</button>
      <a href="laporan.php" class="btn btn-secondary">Reset</a>
      <a href="laporan_pdf.php?<?= htmlspecialchars(http_build_query($_GET)) ?>" class="btn btn-success" target="_blank">Cetak / Download PDF</a>
    </div>
  </form>

  <div class="table-responsive">
    <table class="table table-bordered table-striped align-middle">
      <thead class="table-dark text-center">
        <tr>
          <th width="5%">No</th>
          <th width="20%">Nama Pekerja</th>
          <th width="45%">Keterangan</th>
          <th width="20%">Tanggal Upload</th>
          <th width="10%">Foto</th>
        </tr>
      </thead>
      <tbody>
      <?php
      $q = mysqli_query($koneksi, "SELECT f.*, p.username FROM foto_pekerjaan f JOIN pengguna p ON f.id_pengguna=p.id $filter ORDER BY f.tanggal_upload DESC");
      $no = 1;
      if (mysqli_num_rows($q) == 0) {
          echo "<tr><td colspan='5' class='text-center text-muted'>Tidak ada data ditemukan</td></tr>";
      } else {
        while ($r = mysqli_fetch_array($q)) {
          $img = '../uploads/' . htmlspecialchars($r['nama_file']);
          $user = htmlspecialchars($r['username']);
          $ket = htmlspecialchars($r['keterangan']);
          $tgl = $r['tanggal_upload'];
          echo "
          <tr>
            <td class='text-center'>$no</td>
            <td>$user</td>
            <td>$ket</td>
            <td class='text-center'>$tgl</td>
            <td class='text-center'>
              <img src='$img' alt='' style='width:70px;height:70px;object-fit:cover;border-radius:6px;'>
            </td>
          </tr>";
          $no++;
        }
      }
      ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
