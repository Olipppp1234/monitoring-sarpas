<?php
require_once 'header.php';
require_login();

// handle search
$search = $_GET['q'] ?? '';
$show_all = isset($_GET['all']); 
$params = [];
$sql = 'SELECT * FROM items';
if ($search !== '') {
    $sql .= ' WHERE name LIKE ? OR category LIKE ?';
    $like = '%' . $search . '%';
    $params = [$like, $like];
}
$sql .= ' ORDER BY created_at DESC';
if (!$show_all) {
    $sql .= ' LIMIT 10'; // default tampil 10 baris
}

$stmt = $mysqli->prepare($sql);
if ($search !== '') {
    $stmt->bind_param('ss', ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<!-- Sidebar -->
<div id="sidebar" class="sidebar">
  <div class="sidebar-header text-center">
    <img src="assets/logopertamina.png" alt="Logo" class="sidebar-logo mb-2" onerror="this.style.display='none';">
    <h2 class="text-white">⚡ Terminal</h2>
  </div>
  <a href="user_dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
  <a href="#" onclick="window.print()"><i class="bi bi-printer"></i> Cetak Data</a>
  <a href="logout.php" class="text-danger"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<!-- Main Content -->
<div id="main">
  <header class="topbar bg-white p-3 d-flex justify-content-between align-items-center shadow-sm mb-3">
    <div class="d-flex align-items-center gap-2">
      <button class="btn btn-outline-primary" onclick="toggleSidebar()">
        <i class="bi bi-list"></i>
      </button>
      <span class="fs-5 fw-bold">📊 Data Barang - Fuel Terminal Parepare</span>
    </div>
    <div class="user">
      <?php if(is_logged_in()): ?>
        <i class="bi bi-person-circle"></i> <?php echo htmlentities($_SESSION['fullname']); ?>
      <?php endif; ?>
    </div>
  </header>

  <div class="page card p-3 shadow-sm">
    
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div class="d-flex align-items-center gap-2">
        <img src="assets/logopertamina.png" alt="Logo Pertamina"
          style="height:70px; width:auto;"
          onerror="this.style.display='none';">
        <h1 class="fw-bold text-primary m-0"></h1>
      </div>
    </div>

    <!-- Form Pencarian + Tombol Lihat Semua -->
    <div class="d-flex justify-content-between align-items-center mb-3">
      <form method="get" class="d-flex gap-2">
        <input name="q" class="form-control shadow-sm" placeholder="Cari nama atau kategori"
          value="<?php echo htmlentities($search); ?>">
        <button class="btn btn-secondary shadow-sm">Search</button>
      </form>
      <div>
        <?php if (!$show_all): ?>
          <a href="?<?php echo http_build_query(array_merge($_GET, ['all' => 1])); ?>" class="btn btn-primary">
            <i class="bi bi-list-ul"></i> Lihat Semua
          </a>
        <?php else: ?>
          <a href="user_dashboard.php" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali (10 Teratas)
          </a>
        <?php endif; ?>
      </div>
    </div>

    <div id="printArea">
      <table class="print-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Jumlah</th>
            <th>Satuan</th>
            <th>Tanggal Masuk</th>
          </tr>
        </thead>
        <tbody>
        <?php
        $no = 1;
        while($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlentities($row['name']); ?></td>
            <td><?php echo htmlentities($row['category']); ?></td>
            <td><?php echo (int)$row['quantity']; ?></td>
            <td><?php echo htmlentities($row['unit']); ?></td>
            <td><?php echo htmlentities($row['date_in']); ?></td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Script Sidebar -->
<script>
function toggleSidebar() {
  document.getElementById("sidebar").classList.toggle("active");
  document.getElementById("main").classList.toggle("shift");
}
</script>

<!-- Custom CSS -->
<style>
/* Sidebar */
.sidebar {
  height: 100%;
  width: 240px;
  position: fixed;
  top: 0; left: -240px;
  background: linear-gradient(180deg, #1e3c72, #2a5298);
  overflow-x: hidden;
  transition: all 0.4s ease;
  z-index: 1000;
  padding-top: 20px;
  box-shadow: 4px 0 10px rgba(0,0,0,0.2);
}
.sidebar.active { left: 0; }
.sidebar-header { text-align: center; color: #fff; margin-bottom: 20px; font-weight: bold; }
.sidebar a {
  padding: 14px 20px;
  text-decoration: none;
  font-size: 16px;
  display: block;
  color: #f1f1f1;
  transition: all 0.3s ease;
}
.sidebar a i { margin-right: 8px; }
.sidebar a:hover {
  background: rgba(255,255,255,0.15);
  border-left: 4px solid #ffc107;
  padding-left: 16px;
}

/* Main Content shift */
#main { transition: margin-left 0.4s ease; padding: 10px; }
#main.shift { margin-left: 240px; }

/* Tabel */
.print-table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 20px;
  box-shadow: 0 6px 20px rgba(0,0,0,0.12);
  border-radius: 12px;
  overflow: hidden;
}
.print-table th, .print-table td {
  border: 1px solid #ccc;
  padding: 12px;
  text-align: center;
  vertical-align: middle;
}
.print-table thead {
  background: #1e3c72;
  color: white;
}
.print-table tbody tr:nth-child(even) { background-color: #f1f3f8; }
.print-table tbody tr:hover { background-color: #dfe6f9; transition: 0.2s; }

/* Tombol */
.btn { transition: all 0.2s ease-in-out; }
.btn:hover { transform: translateY(-2px); box-shadow: 0px 4px 8px rgba(0,0,0,0.15) !important; }

/* Mode Cetak */
@media print {
  .no-print, .btn, form, h1, #sidebar, .topbar { display: none !important; }
  body { background: #fff; }
}
</style>

<?php require 'footer.php'; ?>
