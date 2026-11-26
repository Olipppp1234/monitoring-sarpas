<?php
require_once 'config.php';
require_login();

// Ambil data jumlah barang dari database
$total_barang = $mysqli->query("SELECT COUNT(*) AS total FROM items")->fetch_assoc()['total'];
$barang_bagus = $mysqli->query("SELECT COUNT(*) AS total FROM items WHERE status='bagus'")->fetch_assoc()['total'];
$barang_rusak = $mysqli->query("SELECT COUNT(*) AS total FROM items WHERE status='rusak'")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dasbor - Fuel Terminal Parepare</title>

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
    body { background: #f5f7fa; overflow-x: hidden; }

    /* === SIDEBAR === */
    .sidebar {
      position: fixed;
      top: 0;
      left: 0;
      width: 250px;
      height: 100%;
      background: linear-gradient(180deg, #1e3c72, #2a5298);
      color: #fff;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      padding: 20px 0;
      box-shadow: 6px 0 20px rgba(0,0,0,0.15);
      transform: translateX(-260px);
      animation: slideIn 0.8s ease forwards;
      z-index: 100;
    }

    @keyframes slideIn {
      from { transform: translateX(-260px); opacity: 0; }
      to { transform: translateX(0); opacity: 1; }
    }

    .sidebar-header {
      text-align: center;
      padding: 15px 0;
      border-bottom: 1px solid rgba(255,255,255,0.1);
    }

    .sidebar-header h2 {
      font-size: 1.2rem;
      font-weight: 700;
      letter-spacing: 0.5px;
    }

    .menu {
      margin-top: 30px;
      list-style: none;
      padding: 0 15px;
    }

    .menu a {
      text-decoration: none;
      color: #fff;
      display: flex;
      align-items: center;
      padding: 12px 15px;
      border-radius: 10px;
      background: rgba(255,255,255,0.05);
      transition: all 0.3s ease;
    }

    .menu a i {
      margin-right: 10px;
      font-size: 1.2rem;
      transition: transform 0.3s ease;
    }

    .menu a:hover {
      background: rgba(255, 255, 255, 0.15);
      transform: translateX(4px);
    }

    .menu a:hover i {
      transform: rotate(10deg);
      color: #ffc107;
    }

    .menu a.active {
      background: rgba(255, 255, 255, 0.25);
    }

    /* Tambahan teks bawah menu */
    .sidebar-text {
      padding: 15px 20px;
      font-size: 0.85rem;
      color: #eee;
      text-align: justify;
      line-height: 1.5;
    }

    .sidebar-footer {
      text-align: center;
      font-size: 0.8rem;
      color: #ccc;
      padding: 12px;
      border-top: 1px solid rgba(255,255,255,0.1);
      background: rgba(0,0,0,0.2);
    }

    /* === MAIN CONTENT === */
    .main-content {
      margin-left: 250px;
      padding: 40px;
      transition: margin-left 0.4s ease;
    }

    .dashboard-header {
      text-align: center;
      margin-bottom: 30px;
      animation: fadeInDown 0.8s ease;
    }

    @keyframes fadeInDown {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .card-stat {
      background: #fff;
      border: none;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card-stat:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 15px rgba(0,0,0,0.15);
    }

    .card-stat h3 {
      font-weight: 700;
      color: #1e3c72;
    }

    .card-stat p {
      font-weight: 500;
      color: #2a5298;
    }

    .chart-card {
      background: #fff;
      border-radius: 15px;
      padding: 35px;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
      margin-top: 45px;
      transition: all 0.3s ease;
    }

    .chart-card:hover {
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
    }

    .chart-card h5 {
      text-align: center;
      color: #1e3c72;
      font-weight: 700;
      margin-bottom: 25px;
    }

    footer {
      text-align: center;
      margin-top: 60px;
      color: #999;
      font-size: 0.9rem;
    }

    @media (max-width: 768px) {
      .sidebar { width: 220px; }
      .main-content { margin-left: 220px; padding: 20px; }
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <div>
      <div class="sidebar-header">
        <h2>Menu Utama Sarpas</h2>
      </div>
      <ul class="menu">
        <li><a href="dashboard.php" class="active"><i class="bi bi-bar-chart-line"></i>Monitoring Sarpras</a></li>
      </ul>

      <!-- Tambahan teks di bawah menu -->
      <div class="sidebar-text">
        Sistem ini digunakan untuk memantau kondisi sarana dan prasarana di Fuel Terminal Parepare.
        Diharapkan seluruh peralatan dan fasilitas selalu dalam kondisi baik agar mendukung operasional yang aman serta efisien.
      </div>
    </div>

    <div class="sidebar-footer">
      © 2025 Fuel Terminal Parepare<br>
      <small>All rights reserved</small>
    </div>
  </div>

  <!-- Main Content -->
  <div class="main-content">
    <div class="dashboard-header">
      <h3>📊 Statistik Sarana dan Prasarana</h3>
      <p>Data kondisi Sarana dan Prasarana Fuel Terminal Parepare</p>
    </div>

    <div class="row text-center g-4">
      <div class="col-md-4">
        <div class="card card-stat py-4">
          <h3><?= $total_barang ?></h3>
          <p>Total Barang</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card card-stat py-4">
          <h3><?= $barang_bagus ?></h3>
          <p>Barang Bagus</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card card-stat py-4">
          <h3><?= $barang_rusak ?></h3>
          <p>Barang Rusak</p>
        </div>
      </div>
    </div>

    <!-- Chart Section -->
    <div class="chart-card mt-5">
      <h5>Perbandingan Kondisi Barang</h5>
      <canvas id="statusChart" height="100"></canvas>
    </div>

    <footer>
      Fuel Terminal Parepare © 2025 – Sistem Monitoring Barang
    </footer>
  </div>

  <script>
    const ctx = document.getElementById('statusChart').getContext('2d');
    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: ['Bagus', 'Rusak'],
        datasets: [{
          label: 'Jumlah Barang',
          data: [<?= $barang_bagus ?>, <?= $barang_rusak ?>],
          backgroundColor: ['#2ecc71', '#e74c3c'],
          borderColor: ['#27ae60', '#c0392b'],
          borderWidth: 2,
          borderRadius: 10
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: { display: false },
          tooltip: { backgroundColor: 'rgba(30, 60, 114, 0.9)' }
        },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } },
        animation: { duration: 1200, easing: 'easeOutQuart' }
      }
    });
  </script>
</body>
</html>
