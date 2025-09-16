<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard - Ticket Surat</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
      body {
          font-family: 'Segoe UI', sans-serif;
          background-color: #f8f9fc;
      }
      .sidebar {
          position: fixed;
          top: 0;
          left: 0;
          height: 100vh;
          width: 240px;
          background: #1e293b; /* dark navy */
          color: white;
          display: flex;
          flex-direction: column;
      }
      .sidebar .nav-link {
          color: #cbd5e1;
          font-size: 15px;
          padding: 12px 20px;
      }
      .sidebar .nav-link:hover, .sidebar .nav-link.active {
          background: #334155;
          color: #fff;
          border-radius: 8px;
      }
      .sidebar .logo {
          font-size: 20px;
          font-weight: bold;
          padding: 20px;
          text-align: center;
          border-bottom: 1px solid rgba(255,255,255,0.1);
      }
      .content {
          margin-left: 240px;
          padding: 20px;
      }
      .card {
          border-radius: 15px;
          border: none;
          box-shadow: 0 3px 6px rgba(0,0,0,0.1);
      }
  </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
  <div class="logo">📑 E-Surat</div>
  <nav class="nav flex-column p-2">
    <a class="nav-link active" href="#"><i class="bi bi-house-door me-2"></i>Dashboard</a>
    <a class="nav-link" href="surat_masuk.php"><i class="bi bi-inbox-arrow-down me-2"></i>Surat Masuk</a>
    <a class="nav-link" href="surat_keluar.php"><i class="bi bi-inbox-arrow-up me-2"></i>Surat Keluar</a>
    <a class="nav-link" href="buat_surat.php"><i class="bi bi-pencil-square me-2"></i>Buat Surat</a>
    <a class="nav-link" href="monitoring.php"><i class="bi bi-bar-chart-line me-2"></i>Monitoring</a>
    <a class="nav-link text-danger mt-auto" href="auth/logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a>
  </nav>
</div>

<!-- Content -->
<div class="content">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Ahlan, <?= $_SESSION['full_name'] ?? $_SESSION['username'] ?> 👋</h3>
    <span class="text-muted"><?= date('l, d F Y') ?></span>
  </div>

  <!-- Row cards -->
  <div class="row g-4">
    <div class="col-md-4">
      <div class="card text-bg-primary">
        <div class="card-body">
          <h5 class="card-title">📥 Surat Masuk</h5>
          <h2>12</h2>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card text-bg-success">
        <div class="card-body">
          <h5 class="card-title">📤 Surat Keluar</h5>
          <h2>8</h2>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card text-bg-warning">
        <div class="card-body">
          <h5 class="card-title">🔄 Dalam Proses</h5>
          <h2>5</h2>
        </div>
      </div>
    </div>
  </div>

  <!-- Grafik -->
  <div class="card mt-4">
    <div class="card-body">
      <h5 class="card-title">📊 Grafik Aktivitas Surat</h5>
      <canvas id="chartSurat" height="120"></canvas>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('chartSurat');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
        datasets: [{
            label: 'Surat Masuk',
            data: [5, 7, 3, 6, 4, 9],
            borderColor: 'rgba(54,162,235,1)',
            backgroundColor: 'rgba(54,162,235,0.2)',
            tension: 0.4
        },
        {
            label: 'Surat Keluar',
            data: [4, 2, 6, 3, 5, 7],
            borderColor: 'rgba(75,192,192,1)',
            backgroundColor: 'rgba(75,192,192,0.2)',
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } }
    }
});
</script>

</body>
</html>
