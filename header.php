<?php
require_once 'config.php';
require_login();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Fuel Terminal Parepare - Sistem Monitoring Barang</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    /* === Sidebar === */
   /* === Sidebar === */
.sidebar {
  height: 100%;
  width: 250px;
  position: fixed;
  top: 0;
  left: -250px;
  background-color: #1e3c72;
  color: #fff;
  transition: all 0.4s ease;
  z-index: 1050;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  box-shadow: 4px 0 15px rgba(0,0,0,0.25);
}
.sidebar.active { left: 0; }

.sidebar-header {
  text-align: center;
  padding: 20px 15px;
  border-bottom: 1px solid rgba(255,255,255,0.1);
}

/* Ubah dari bulat → kotak */
.sidebar-header img {
  width: 190px;
  margin-bottom: 10px;
  background-color: white;
  border-radius: 8px; /* sebelumnya 50%, sekarang sedikit kotak */
  padding: 8px;
  box-shadow: 0 3px 10px rgba(255,255,255,0.2);
  transition: all 0.3s ease;
}
.sidebar-header img:hover {
  transform: scale(1.05);
  box-shadow: 0 4px 14px rgba(255,255,255,0.4);
}

.sidebar-header h5 {
  font-size: 16px;
  color: #f1f1f1;
  margin: 0;
}

.sidebar a {
  display: flex;
  align-items: center;
  padding: 14px 20px;
  font-size: 15px;
  text-decoration: none;
  color: #dcdcdc;
  transition: all 0.3s ease;
  border-left: 4px solid transparent;
}
.sidebar a i {
  margin-right: 12px;
  font-size: 18px;
  transition: transform 0.3s ease;
}
.sidebar a:hover {
  background-color: rgba(255,255,255,0.1);
  color: #fff;
  border-left: 4px solid #ffc107;
}
.sidebar a:hover i { transform: scale(1.2); }

.sidebar a.text-danger {
  color: #ff6b6b;
}
.sidebar a.text-danger:hover {
  background-color: rgba(255,0,0,0.15);
  border-left: 4px solid #ff6b6b;
}

.sidebar-footer {
  font-size: 12px;
  text-align: center;
  color: #ccc;
  padding: 12px;
  background-color: rgba(0,0,0,0.2);
  border-top: 1px solid rgba(255,255,255,0.1);
}

/* === Main === */
#main {
  margin-left: 0;
  transition: margin-left 0.4s ease;
  padding: 10px;
  min-height: 100vh;
  background-color: #f5f7fa;
  position: relative;
  overflow-x: hidden;
}
#main.shift { margin-left: 250px; }

/* === Topbar === */
.topbar {
  background-color: #1e3c72;
  color: white;
  border-radius: 0 0 12px 12px;
  padding: 10px 20px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  box-shadow: 0 3px 8px rgba(0,0,0,0.2);
}
.btn-menu {
  background: white;
  color: #1e3c72;
  border: none;
  border-radius: 8px;
  transition: all 0.3s ease;
  padding: 6px 12px;
}
.btn-menu:hover {
  background-color: #f1f1f1;
  transform: scale(1.05);
}

body {
  background-color: #f5f7fa;
  font-family: 'Poppins', sans-serif;
  overflow-x: hidden;
}
body::before {
  content: "";
  position: fixed;
  top: 50%;
  left: 50%;
  width: 600px;
  height: 600px;
  background: url("assets/logopertamina.png") no-repeat center center;
  background-size: contain;
  opacity: 0.04;
  transform: translate(-50%, -50%);
  z-index: -1;
}

@media (max-width: 768px) {
  #main.shift { margin-left: 0; }
  .sidebar { width: 220px; }
}

/* === Page Transitions === */
.page-transition {
  opacity: 0;
  transform: translateX(30px);
  transition: opacity 0.4s ease, transform 0.4s ease;
}
.page-transition.show {
  opacity: 1;
  transform: translateX(0);
}
  </style>
</head>

<body>
  <!-- Sidebar -->
  <div class="sidebar" id="sidebar">
    <div>
      <div class="sidebar-header">
        <img src="assets/logoftpare.png" alt="Logo" onerror="this.style.display='none';">
        <h5>Fuel Terminal Parepare</h5>
      </div>

      <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
      <a href="add.php"><i class="bi bi-plus-circle"></i> Tambah Barang</a>
      <a href="print.php"><i class="bi bi-printer"></i> Cetak Daftar</a>
      <a href="change_password.php"><i class="bi bi-key"></i> Ganti Password</a>
      <a href="dasbor.php"><i class="bi bi-arrow-left-circle"></i> Kembali</a>
      <a href="logout.php" class="text-danger"><i   class="bi bi-box-arrow-right"></i> Logout</a>
    </div>
    <div class="sidebar-footer">
      <small>© 2025 Fuel Terminal Parepare<br>All rights reserved</small>
    </div>
  </div>

  <!-- Main Wrapper -->
  <div id="main" class="page-transition">
    <header class="topbar shadow-sm mb-3">
      <div class="d-flex align-items-center gap-2">
        <button class="btn btn-menu" id="toggleSidebarBtn"><i class="bi bi-list"></i></button>
        <span class="fs-5 fw-bold">Monitoring Material </span>
      </div>
      <div class="user">
        <?php if (is_logged_in()): ?>
          <i class="bi bi-person-circle"></i> <?= htmlentities($_SESSION['fullname']); ?>
        <?php endif; ?>
      </div>
    </header>
