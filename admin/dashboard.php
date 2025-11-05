<?php session_start(); include "../config/koneksi.php"; if (!isset($_SESSION['level']) || $_SESSION['level']!='admin') header('Location: ../index.php'); ?>
<!doctype html>
<html>
<head>
<meta charset='utf-8'>
<meta name='viewport' content='width=device-width,initial-scale=1'>
<title>Dashboard - PT Foto</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
</head>
<body class="p-4 bg-light">
<div class="container">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Dashboard</h3>
    <div>
      <a href="index.php" class="btn btn-secondary btn-sm">Kelola Foto</a>
      <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>
  <div class="row">
    <div class="col-md-6 mb-3"><div class="card p-3"><h5>Foto 7 Hari Terakhir</h5><canvas id="chartHari"></canvas></div></div>
    <div class="col-md-6 mb-3"><div class="card p-3"><h5>Foto per Pekerja</h5><canvas id="chartPekerja"></canvas></div></div>
  </div>
</div>
<script>
async function fetchStats(){ const res = await fetch('../api/stats.php'); return await res.json(); }
fetchStats().then(j=>{ if (j.error) return; const ctx1 = document.getElementById('chartHari'); new Chart(ctx1, { type:'bar', data:{ labels:j.per_hari.labels, datasets:[{ label:'Jumlah', data:j.per_hari.data }] }, options:{ responsive:true } }); const ctx2 = document.getElementById('chartPekerja'); new Chart(ctx2, { type:'bar', data:{ labels:j.per_pekerja.labels, datasets:[{ label:'Total', data:j.per_pekerja.data }] }, options:{ responsive:true, indexAxis:'y' } }); });
</script>
</body>
</html>
