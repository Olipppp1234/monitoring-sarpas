<?php
require_once 'header.php';

// === FILTER DATA ===
$status = $_GET['status'] ?? '';

$sql = "SELECT * FROM items";
if ($status === 'bagus') {
  $sql .= " WHERE status='bagus'";
} elseif ($status === 'rusak') {
  $sql .= " WHERE status='rusak'";
}
$sql .= " ORDER BY id DESC";
$result = $mysqli->query($sql);
?>

<!-- Import font Poppins -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
body {
  font-family: 'Poppins', sans-serif !important;
  background-color: #f4f6fb;
  margin: 0;
  padding: 0;
}

/* === Animasi konten === */
#pageContent {
  opacity: 0;
  transform: translateY(20px);
  transition: all 0.6s ease;
}
#pageContent.show {
  opacity: 1;
  transform: translateY(0);
}

/* === Header & Filter === */
.top-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  margin-bottom: 20px;
}
.top-header h2 {
  font-weight: 700;
  color: #1e3c72;
}
.filter-btns .btn {
  border-radius: 8px;
  font-weight: 600;
  margin-left: 4px;
  padding: 8px 18px;
  transition: all 0.3s ease;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}
.filter-btns .btn:hover {
  transform: translateY(-2px);
}
.filter-btns .btn.active {
  background-color: #1e3c72;
  color: white !important;
}

/* === Logo Pertamina === */
.logo-kanan img {
  width: 300px;
  height: auto;
  border-radius: 12px;
  padding: 6px;
  transition: all 0.3s ease;
  background-color: transparent;
}
.logo-kanan img:hover {
  background-color: rgba(255,255,255,0.9);
  transform: scale(1.05);
  box-shadow: 0 4px 10px rgba(0,0,0,0.15);
}

/* === Table Section === */
.table-container {
  background: #fff;
  border-radius: 14px;
  box-shadow: 0 6px 20px rgba(0,0,0,0.08);
  padding: 25px;
}
.table {
  border-collapse: separate;
  border-spacing: 0;
  width: 100%;
  border-radius: 10px;
  overflow: hidden;
}

/* === Zebra effect === */
.table tbody tr:nth-child(odd) td {
  background-color: #f8faff;
}
.table tbody tr:nth-child(even) td {
  background-color: #ffffff;
}
.table tbody tr:hover td {
  background-color: #eaf0ff;
  transition: background-color 0.3s ease;
}

/* === Header style === */
.table thead th {
  background-color: #1e3c72;
  color: white;
  text-align: center;
  padding: 12px;
}
.table tbody td {
  text-align: center;
  padding: 10px 12px;
  border-right: 1px solid #e0e6ef;
  border-bottom: 1px solid #e0e6ef;
  vertical-align: middle;
}
.table img {
  border-radius: 8px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
  transition: transform 0.3s ease;
}
.table img:hover {
  transform: scale(1.08);
}

/* === Badges & Buttons === */
.badge {
  font-size: 0.85rem;
  padding: 8px 12px;
  border-radius: 8px;
  font-weight: 600;
  color: #fff;
}
.bg-success { background-color: #008000 !important; }
.bg-danger { background-color: #ff0019ff !important; }

.action-btn {
  display: inline-block;
  border: none;
  border-radius: 6px;
  padding: 6px 14px;
  font-size: 0.85rem;
  font-weight: 600;
  margin: 2px;
  text-decoration: none;
  transition: all 0.3s ease;
  color: #fff;
}
.action-btn:hover {
  transform: translateY(-2px);
  opacity: 0.9;
}
.btn-edit { background-color: #000000ff; }
.btn-delete { background-color: #000000ff; }
.btn-view { background-color: #000000ff; }
.btn-download { background-color: #000000ff; }

/* simple spinner for download */
.download-spinner {
  display: inline-block;
  width: 16px;
  height: 16px;
  border: 2px solid rgba(255,255,255,0.3);
  border-top-color: #fff;
  border-radius: 50%;
  animation: spin 0.8s linear infinite;
  vertical-align: middle;
  margin-left: 6px;
}
@keyframes spin { to { transform: rotate(360deg); } }

/* === Sidebar Toggle Animation === */
#page-content-wrapper {
  transition: margin-left 0.3s ease;
}
.sidebar-collapsed #page-content-wrapper {
  margin-left: 0 !important;
}
.sidebar-collapsed #sidebar-wrapper {
  margin-left: -250px;
}

@media (max-width: 768px) {
  .table-container { padding: 15px; }
  .filter-btns { flex-wrap: wrap; gap: 6px; }
  #page-content-wrapper {
    margin-left: 0 !important;
  }
  #sidebar-wrapper {
    margin-left: -250px;
  }
  .sidebar-expanded #sidebar-wrapper {
    margin-left: 0;
  }
}
</style>

<div id="pageContent">
  <div class="top-header">
    <div>
      <div class="filter-btns mt-2">
        <a href="dashboard.php" class="btn btn-outline-primary <?= $status==''?'active':'' ?>">Semua</a>
        <a href="dashboard.php?status=bagus" class="btn btn-outline-success <?= $status=='bagus'?'active':'' ?>">Bagus</a>
        <a href="dashboard.php?status=rusak" class="btn btn-outline-danger <?= $status=='rusak'?'active':'' ?>">Rusak</a>
      </div>
    </div>
    <div class="logo-kanan">
      <img src="assets/ftparepanjang.png" alt="Logo Pertamina">
    </div>
  </div>

  <div class="table-container">
    <table class="table table-hover align-middle text-center">
      <thead>
        <tr>
          <th>#</th>
          <th>Foto</th>
          <th>Nama Barang</th>
          <th>Kategori</th>
          <th>Jumlah</th>
          <th>Satuan</th>
          <th>Tanggal Masuk</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
          <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= $no++ ?></td>
              <td>
                <?php if (!empty($row['photo']) && file_exists("uploads/" . $row['photo'])): ?>
                  <img src="uploads/<?= htmlspecialchars($row['photo']) ?>" width="70" alt="">
                <?php else: ?>
                  <span class="text-muted">-</span>
                <?php endif; ?>
              </td>
              <td><?= htmlspecialchars($row['name']) ?></td>
              <td><?= htmlspecialchars($row['category']) ?></td>
              <td><?= htmlspecialchars($row['quantity']) ?></td>
              <td><?= htmlspecialchars($row['unit']) ?></td>
              <td><?= htmlspecialchars($row['date_in']) ?></td>
              <td>
                <?php if ($row['status'] === 'bagus'): ?>
                  <span class="badge bg-success">Bagus</span>
                <?php else: ?>
                  <span class="badge bg-danger">Rusak</span>
                <?php endif; ?>
              </td>
              <td>
                <a href="edit.php?id=<?= $row['id'] ?>" class="action-btn btn-edit">Edit</a>
                <a href="delete.php?id=<?= $row['id'] ?>" class="action-btn btn-delete" onclick="return confirm('Yakin ingin menghapus barang ini?')">Hapus</a>
                <?php if (!empty($row['photo']) && file_exists("uploads/" . $row['photo'])): ?>
                  <a href="uploads/<?= htmlspecialchars($row['photo']) ?>" target="_blank" class="action-btn btn-view">Lihat</a>
                  <button type="button" class="action-btn btn-download download-btn" data-file="<?= htmlspecialchars($row['photo']) ?>">Download</button>
                <?php endif; ?>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="9" class="text-center text-muted py-4">Tidak ada data ditemukan</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
  const content = document.getElementById("pageContent");
  const sidebarToggle = document.getElementById('sidebarToggle');
  const wrapper = document.getElementById('wrapper');

  setTimeout(() => content.classList.add("show"), 100);

  if (sidebarToggle && typeof sidebarToggle.addEventListener === 'function') {
    sidebarToggle.addEventListener('click', function() {
      if (wrapper) wrapper.classList.toggle('sidebar-collapsed');
    });
  }

  // Animasi keluar
  document.querySelectorAll("a[href]").forEach(link => {
    link.addEventListener("click", function(e) {
      const href = this.getAttribute("href") || '';
      if (href.includes('?status=') || href.startsWith('#') || href.startsWith('javascript:') || this.target === '_blank') return;
      e.preventDefault();
      content.classList.remove("show");
      setTimeout(() => window.location.href = href, 300);
    });
  });

  // Download tanpa reload
  document.querySelectorAll('.download-btn').forEach(btn => {
    btn.addEventListener('click', async function () {
      const fileName = this.dataset.file;
      if (!fileName) {
        alert('Nama file tidak ditemukan.');
        return;
      }

      const spinner = document.createElement('span');
      spinner.className = 'download-spinner';
      this.appendChild(spinner);
      this.disabled = true;

      try {
        const url = 'download.php?file=' + encodeURIComponent(fileName);
        const response = await fetch(url, { credentials: 'same-origin' });
        if (!response.ok) throw new Error('Gagal mengunduh file.');

        const blob = await response.blob();
        const objectUrl = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = objectUrl;
        a.download = fileName;
        document.body.appendChild(a);
        a.click();
        a.remove();
        window.URL.revokeObjectURL(objectUrl);
      } catch (err) {
        console.error(err);
        alert('Terjadi kesalahan saat mengunduh file.');
      } finally {
        const sp = this.querySelector('.download-spinner');
        if (sp) sp.remove();
        this.disabled = false;
      }
    });
  });
});
</script>

<?php require_once 'footer.php'; ?>
