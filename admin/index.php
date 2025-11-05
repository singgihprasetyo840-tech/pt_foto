<?php
session_start();
include "../config/koneksi.php";
if (!isset($_SESSION['level']) || $_SESSION['level'] != 'admin') {
    header('Location: ../index.php');
    exit;
}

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
<title>Admin - Data Foto</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
/* ====== GLOBAL ====== */
body {
  background-color: #f0f0f0;
  font-family: "Segoe UI", Roboto, Arial, sans-serif;
  color: #333;
  margin: 0;
  padding: 0;
}

.container {
  background-color: #fafafa;
  border-radius: 14px;
  padding: 30px;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
  transition: background 0.3s ease;
}

/* ====== HEADER ====== */
h3 {
  font-weight: 600;
  color: #444;
}

/* ====== CARD FOTO ====== */
.card {
  background-color: #e9e9e9;
  border: 1px solid #d0d0d0;
  border-radius: 12px;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
  transition: transform 0.2s ease, box-shadow 0.3s ease;
}

.card:hover {
  transform: translateY(-4px);
  box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
}

.card img {
  border-top-left-radius: 12px;
  border-top-right-radius: 12px;
  background-color: #dcdcdc;
  cursor: pointer;
}

.card-body {
  padding: 14px;
}

.card-body b {
  font-size: 16px;
  color: #2d2d2d;
}

.card-body p {
  margin: 6px 0;
}

/* ====== FORM FILTER ====== */
form {
  background: #ebebeb;
  border-radius: 10px;
  padding: 15px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
  transition: box-shadow 0.2s ease;
}

form:hover {
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
}

form input[type="date"],
form select {
  border: 1px solid #bfbfbf;
  border-radius: 8px;
  padding: 6px 10px;
  transition: all 0.2s ease;
  background-color: #f8f8f8;
}

form input[type="date"]:hover,
form select:hover {
  background-color: #f2f2f2;
  border-color: #999;
}

/* ====== BUTTONS ====== */
.btn {
  border-radius: 8px;
  font-weight: 500;
  padding: 7px 14px;
  transition: all 0.25s ease;
}

.btn:hover {
  transform: translateY(-1px);
}

.btn-primary {
  background-color: #6c757d;
  border-color: #6c757d;
  color: #fff;
}
.btn-primary:hover {
  background-color: #5a6268;
}

.btn-secondary {
  background-color: #a0a0a0;
  border-color: #a0a0a0;
  color: #fff;
}
.btn-secondary:hover {
  background-color: #8c8c8c;
}

.btn-outline-danger {
  border-color: #b53d3d;
  color: #b53d3d;
}
.btn-outline-danger:hover {
  background-color: #b53d3d;
  color: #fff;
}

.btn-danger {
  background-color: #c0392b;
  border-color: #c0392b;
}
.btn-danger:hover {
  background-color: #e74c3c;
}

/* ====== FOOTER & LAYOUT ====== */
.text-muted {
  color: #777 !important;
}

@media (max-width: 768px) {
  .card {
    margin-bottom: 15px;
  }
  .container {
    padding: 15px;
  }
  form {
    padding: 10px;
  }
}
</style>
</head>

<body class="p-4 bg-light">
<div class="container">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Admin - Data Foto</h3>
    <div>
      <a href="dashboard.php" class="btn btn-info btn-sm">Dashboard</a>
      <a href="tambah_pekerja.php" class="btn btn-success btn-sm">+ Tambah Pekerja</a>
      <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>

  <form method="get" class="row g-2 mb-3">
    <div class="col-md-3">
      <input type="date" name="tanggal" class="form-control" value="<?= $_GET['tanggal'] ?? '' ?>">
    </div>
    <div class="col-md-3">
      <select name="pekerja" class="form-select">
        <option value="">Semua Pekerja</option>
        <?php
        $p = mysqli_query($koneksi, "SELECT * FROM pengguna WHERE level='pekerja'");
        while ($pp = mysqli_fetch_array($p)) {
            $sel = (!empty($_GET['pekerja']) && $_GET['pekerja'] == $pp['id']) ? 'selected' : '';
            echo "<option value='{$pp['id']}' $sel>{$pp['username']}</option>";
        }
        ?>
      </select>
    </div>
    <div class="col-md-6">
      <button class="btn btn-primary">Filter</button>
      <a href="index.php" class="btn btn-secondary">Reset</a>
      <a href="laporan_pdf.php?<?= htmlspecialchars(http_build_query($_GET)) ?>" class="btn btn-outline-danger">Cetak PDF</a>
    </div>
  </form>

  <div class="row">
  <?php
  $q = mysqli_query($koneksi, "SELECT f.*, p.username FROM foto_pekerjaan f JOIN pengguna p ON f.id_pengguna=p.id $filter ORDER BY f.tanggal_upload DESC");
  while ($d = mysqli_fetch_array($q)) {
      $id = $d['id'];
      $img = htmlspecialchars($d['nama_file']);
      $user = htmlspecialchars($d['username']);
      $ket = htmlspecialchars($d['keterangan']);
      $tgl = $d['tanggal_upload'];

      echo "
      <div class='col-md-3 mb-3'>
        <div class='card'>
          <img src='../uploads/$img' class='card-img-top' style='height:180px;object-fit:cover' data-bs-toggle='modal' data-bs-target='#fotoModal' data-img='../uploads/$img'>
          <div class='card-body'>
            <b>$user</b>
            <p class='small text-muted'>$tgl</p>
            <p>$ket</p>
            <a href='hapus.php?id=$id' class='btn btn-danger btn-sm' onclick=\"return confirm('Hapus foto?')\">Hapus</a>
          </div>
        </div>
      </div>";
  }
  ?>
  </div>
</div>

<!-- Modal untuk melihat foto -->
<div class="modal fade" id="fotoModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content bg-dark">
      <div class="modal-body text-center p-0">
        <img id="modalImage" src="" class="img-fluid rounded" alt="Foto">
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const fotoModal = document.getElementById('fotoModal');
fotoModal.addEventListener('show.bs.modal', event => {
  const imgTag = event.relatedTarget;
  const src = imgTag.getAttribute('data-img');
  fotoModal.querySelector('#modalImage').src = src;
});
</script>
</body>
</html>
