<?php
require_once 'config.php';
require_login();

$search = $_GET['q'] ?? '';
$params = [];
$sql = 'SELECT * FROM items WHERE 1';

if ($search !== '') {
    $sql .= ' AND (name LIKE ? OR category LIKE ? OR status LIKE ?)';
    $like = '%' . $search . '%';
    $params = [$like, $like, $like];
}

$sql .= ' ORDER BY id ASC';
$stmt = $mysqli->prepare($sql);
if ($search !== '') {
    $stmt->bind_param('sss', $params[0], $params[1], $params[2]);
}
$stmt->execute();
$result = $stmt->get_result();

$bulanID = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
$hari = date('d');
$bulan = $bulanID[intval(date('m')) - 1];
$tahun = date('Y');
$tanggal_print = $hari . ' ' . $bulan . ' ' . $tahun;
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>.</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<!-- ✅ Tambahkan font Poppins -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
  :root{ --primary:#1e3c72; --success:#198754; }
  body{ font-family:'Poppins',sans-serif; background:linear-gradient(135deg,#e0f2ff,#f9f9ff); min-height:100vh; padding:20px; color:#222; position:relative; overflow-x:hidden; }

  @keyframes fadeInUp { from {opacity:0; transform:translateY(20px);} to {opacity:1; transform:translateY(0);} }
  @keyframes fadeInScale { from {opacity:0; transform:scale(0.9);} to {opacity:1; transform:scale(1);} }

  h2{ font-weight:700;color:var(--primary);text-align:center;margin:10px 0 18px;animation:fadeInUp 0.7s ease both;}
  .logo-container{text-align:center;margin-bottom:8px;animation:fadeInUp 0.7s ease both;}
  .logo-container img{max-width:330px;height:auto;margin-bottom:8px;}

  .loading-overlay{position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(255,255,255,0.9);display:flex;align-items:center;justify-content:center;opacity:0;visibility:hidden;transition:opacity 0.4s,transform 0.4s;z-index:2000;}
  .loading-overlay.show{opacity:1;visibility:visible;animation:fadeInScale 0.4s ease both;}
  .spinner-border{width:3rem;height:3rem;color:var(--primary);}

  .header{margin:18px 0;display:flex;gap:12px;align-items:center;justify-content:space-between;flex-wrap:wrap;animation:fadeInUp 0.8s ease both;}
  .search-container{position:relative;width:100%;max-width:420px;}
  .search-container input{width:100%;padding:12px 50px 12px 18px;border-radius:30px;border:1px solid #ddd;font-size:15px;background:#fff;box-shadow:0 3px 8px rgba(0,0,0,0.08);font-family:'Poppins',sans-serif;}
  .search-container button{position:absolute;right:6px;top:50%;transform:translateY(-50%);border:none;background:transparent;color:var(--primary);width:38px;height:38px;border-radius:50%;transition:0.3s;}
  .search-container button:hover{background:#eaf2ff;}
  .btn{padding:10px 16px;border-radius:8px;font-weight:600;transition:0.3s;font-family:'Poppins',sans-serif;}
  .btn:hover{opacity:0.9;}
  .btn-primary{background:var(--primary);color:#fff;border:none;}
  .btn-success{background:var(--success);color:#fff;border:none;}
  .form-nama{display:flex;flex-wrap:wrap;gap:10px;align-items:center;justify-content:flex-end;}
  .form-nama input{width:200px;padding:8px 10px;border-radius:6px;border:1px solid #ccc;font-size:13px;font-family:'Poppins',sans-serif;}

  .print-table{
    width:100%;
    border-collapse:collapse;
    margin-top:18px;
    font-size:14px;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 4px 15px rgba(0,0,0,0.1);
    page-break-inside:auto;
    animation:fadeInUp 0.9s ease both;
    font-family:'Poppins',sans-serif;
  }
  .print-table thead th{
    background:linear-gradient(135deg,var(--primary),#2a5298);
    color:#fff;
    padding:12px;
    text-transform:uppercase;
    letter-spacing:0.5px;
    font-size:13px;
  }
  .print-table th,.print-table td{
    padding:10px 12px;
    border:1px solid #e9eef8;
    text-align:center;
    vertical-align:middle;
  }
  .print-table tbody tr:nth-child(even){background:#f8fbff;}
  .print-table tbody tr:hover{background:#eef5ff;}
  .badge{padding:6px 10px;border-radius:8px;font-weight:600;font-size:0.85rem;font-family:'Poppins',sans-serif;}

  .signature-section {
    display: flex;
    justify-content: flex-end;
    width: 100%;
    margin-top: 60px;
    text-align: center;
    page-break-inside: avoid;
    animation: fadeInUp 1s ease both;
  }

  .signature-block {
    width: 280px;
    font-size: 14px;
    color: #000;
    text-align: center;
    margin-left: 400px;
    font-family:'Poppins',sans-serif;
  }

  .signature-block .tanggal {
    display: block;
    text-align: center;
    font-size: 13px;
    color: #555;
    margin-bottom: 5px;
  }

  .signature-block strong {
    display: block;
    margin-bottom: 60px;
  }

  .signature-line {
    display: inline-block;
    width: 220px;
    border-bottom: 1px solid #000;
    margin-bottom: 5px;
  }

  .jabatan {display: block;margin-top: 4px;font-size: 13px;color: #444;}

  .print-only{display:none;}

  @media print {
    @page {
      size: A4 portrait;
      margin: 15mm;
    }
    .no-print{display:none!important;}
    body{
      background:#fff;
      padding:0;
      color:#000;
      animation:none;
      transform: scale(1.05);
      transform-origin: top center;
      font-family:'Poppins',sans-serif;
    }
    .print-only{display:block!important;}
    .print-table{
      border:1px solid #000;
      box-shadow:none;
      animation:none;
      font-size:15px;
    }
    .print-table th{
      background:#1e3c72!important;
      -webkit-print-color-adjust:exact;
      color:#fff!important;
      font-size:14px;
      padding:14px;
    }
    .print-table td{
      padding:12px;
    }
    .print-table tbody tr:nth-child(even){background:#f3f6ff!important;}

    .signature-section {
      display: flex;
      justify-content: flex-end;
      width: 100%;
      margin-top: 50px;
      text-align: center;
      page-break-before: auto;
      animation: none;
    }
    .signature-block {
      margin-right: 40px;
    }
  }
</style>
</head>
<body>

<div id="loadingOverlay" class="loading-overlay no-print">
  <div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div>
</div>

<div class="logo-container">
  <img src="assets/logoftpare.png" alt="Logo Pertamina">
  <h2>Daftar Kondisi Barang - Fuel Terminal Parepare</h2>
</div>

<div class="header no-print">
  <form method="get" class="search-container" onsubmit="showLoading()">
    <input type="text" name="q" placeholder="Cari nama, kategori, atau status..." value="<?php echo htmlentities($search); ?>">
    <button type="submit"><i class="bi bi-search"></i></button>
  </form>

  <div class="form-nama">
    <input type="text" id="jenisPersetujuan" placeholder="Contoh: Disetujui oleh">
    <input type="text" id="namaPenyetuju" placeholder="Nama penyetuju">
    <input type="text" id="jabatanPenyetuju" placeholder="Jabatan penyetuju">
    <button type="button" onclick="beforePrintAnimation()" class="btn btn-success"><i class="bi bi-printer"></i> Cetak</button>
    <a href="dashboard.php" class="btn btn-primary"><i class="bi bi-arrow-left"></i> Dashboard</a>
  </div>
</div>

<table class="print-table">
  <thead>
    <tr>
      <th>#</th>
      <th>Nama Barang</th>
      <th>Kategori</th>
      <th>Jumlah</th>
      <th>Satuan</th>
      <th>Tanggal Masuk</th>
      <th>Status</th>
    </tr>
  </thead>
  <tbody>
    <?php $no=1; while($r=$result->fetch_assoc()): ?>
    <tr>
      <td><?= $no++; ?></td>
      <td><?= htmlentities($r['name']); ?></td>
      <td><?= htmlentities($r['category']); ?></td>
      <td><?= (int)$r['quantity']; ?></td>
      <td><?= htmlentities($r['unit']); ?></td>
      <td><?= htmlentities($r['date_in']); ?></td>
      <td>
        <?php if($r['status']==='bagus'): ?>
          <span class="badge bg-success">Bagus</span>
        <?php elseif($r['status']==='rusak'): ?>
          <span class="badge bg-danger">Rusak</span>
        <?php else: ?>
          <span class="badge bg-secondary">Belum Ditentukan</span>
        <?php endif; ?>
      </td>
    </tr>
    <?php endwhile; ?>
  </tbody>
</table>

<div class="signature-section print-only">
  <div class="signature-block">
    <span class="tanggal">Parepare, <?= $tanggal_print; ?></span>
    <strong id="jenisPersetujuanText">Disetujui oleh,</strong>
    <div class="signature-line"></div><br>
    <span id="ttdPenyetuju">...................................</span>
    <span class="jabatan" id="jabatanTextPenyetuju"></span>
  </div>
</div>

<script>
function showLoading(){
  const overlay = document.getElementById("loadingOverlay");
  overlay.classList.add("show");
  setTimeout(()=>overlay.classList.remove("show"), 1000);
}

function beforePrintAnimation(){
  document.body.style.animation = "fadeInScale 0.6s ease both";
  setTimeout(()=>{ window.print(); }, 400);
}

window.onload = function(){
  const jenisPersetujuan = document.getElementById("jenisPersetujuan");
  const namaPenyetuju = document.getElementById("namaPenyetuju");
  const jabatanPenyetuju = document.getElementById("jabatanPenyetuju");
  const jenisPersetujuanText = document.getElementById("jenisPersetujuanText");
  const ttdPenyetuju = document.getElementById("ttdPenyetuju");
  const jabatanTextPenyetuju = document.getElementById("jabatanTextPenyetuju");

  function updateSign(){
    jenisPersetujuanText.textContent = (jenisPersetujuan.value || "Disetujui oleh") + ",";
    ttdPenyetuju.textContent = namaPenyetuju.value || "...................................";
    jabatanTextPenyetuju.textContent = jabatanPenyetuju.value ? `(${jabatanPenyetuju.value})` : "";
  }

  jenisPersetujuan.addEventListener("input", updateSign);
  namaPenyetuju.addEventListener("input", updateSign);
  jabatanPenyetuju.addEventListener("input", updateSign);

  if (window.matchMedia) {
    window.matchMedia('print').addListener(function(m) {
      if (m.matches) updateSign();
    });
  }
  window.onbeforeprint = updateSign;
};
</script>

</body>
</html>
