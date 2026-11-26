<?php
$active_page = 'add';
require_once 'header.php';
require_login();

$message = '';
$name = $category = $unit = $date_in = $status = '';
$quantity = 0;
$photo = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $quantity = intval($_POST['quantity'] ?? 0);
    $unit = trim($_POST['unit'] ?? '');
    $date_in = $_POST['date_in'] ?? date('Y-m-d');
    $status = $_POST['status'] ?? '';

    // ✅ Proses upload foto
    if (!empty($_FILES['photo']['name'])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

        $photo = time() . "_" . basename($_FILES['photo']['name']);
        $targetFile = $targetDir . $photo;

        $allowed = ['jpg','jpeg','png','gif'];
        $ext = strtolower(pathinfo($photo, PATHINFO_EXTENSION));

        if (in_array($ext, $allowed)) {
            if (!move_uploaded_file($_FILES['photo']['tmp_name'], $targetFile)) {
                $message = '<div class="alert alert-danger animate__animated animate__shakeX">❌ Gagal mengupload foto.</div>';
                $photo = null;
            }
        } else {
            $message = '<div class="alert alert-warning animate__animated animate__pulse">⚠️ Format foto harus JPG, JPEG, PNG, atau GIF.</div>';
            $photo = null;
        }
    }

    if ($name && $category && $unit && $quantity >= 0 && $date_in && $status) {
        $stmt = $mysqli->prepare('INSERT INTO items (name, category, quantity, unit, date_in, photo, status) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->bind_param('ssissss', $name, $category, $quantity, $unit, $date_in, $photo, $status);

        if ($stmt->execute()) {
            $message = '<div class="alert alert-success animate__animated animate__fadeInDown">✅ Barang berhasil ditambahkan!</div>';
            $name = $category = $unit = $date_in = $status = '';
            $quantity = 0;
            $photo = null;
        } else {
            $message = '<div class="alert alert-danger animate__animated animate__shakeX">❌ Gagal menyimpan: ' . $mysqli->error . '</div>';
        }
    } else {
        $message = '<div class="alert alert-warning animate__animated animate__pulse">⚠️ Lengkapi semua data dengan benar.</div>';
    }
}
?>

<!-- ✅ Import Google Font Poppins -->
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

/* === Card dan form === */
.card {
  border: none;
  border-radius: 14px;
  box-shadow: 0 6px 20px rgba(0,0,0,0.08);
  background: #fff;
}
label {
  font-weight: 600;
}
.input-group-text {
  background-color: #f3f4f6;
  font-weight: 600;
}
h1 {
  font-weight: 700;
  color: #1e3c72;
}

/* === Tombol === */
.btn-primary {
  background-color: #1e3c72;
  border-color: #1e3c72;
  transition: all 0.3s ease;
}
.btn-primary:hover {
  background-color: #274b9f;
  transform: translateY(-2px);
}
.btn-outline-secondary:hover {
  background-color: #f8f9fa;
  transform: translateY(-2px);
}
</style>

<!-- Main Content -->
<div id="main" class="p-4">
  <div id="pageContent">
    <div class="page card p-4 shadow-lg animate__animated animate__fadeInUp">
      <h1 class="mb-4 fw-bold text-primary"><i class="bi bi-plus-circle"></i> Tambah Barang</h1>

      <?php if($message): ?>
        <?php echo $message; ?>
      <?php endif; ?>

      <form method="post" enctype="multipart/form-data" class="row g-3">

        <div class="col-12">
          <label class="form-label">Nama Barang</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-box-seam"></i></span>
            <input class="form-control" name="name" value="<?php echo htmlentities($name); ?>" required>
          </div>
        </div>

        <div class="col-md-6">
          <label class="form-label">Kategori</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-tags"></i></span>
            <input class="form-control" name="category" value="<?php echo htmlentities($category); ?>" required>
          </div>
        </div>

        <div class="col-md-3">
          <label class="form-label">Jumlah</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-calculator"></i></span>
            <input class="form-control" name="quantity" type="number" min="0" value="<?php echo htmlentities($quantity); ?>" required>
          </div>
        </div>

        <div class="col-md-3">
          <label class="form-label">Satuan</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-rulers"></i></span>
            <input class="form-control" name="unit" value="<?php echo htmlentities($unit); ?>" required>
          </div>
        </div>

        <div class="col-md-4">
          <label class="form-label">Tanggal Masuk</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-calendar-event"></i></span>
            <input class="form-control" name="date_in" type="date" value="<?php echo htmlentities($date_in ?: date('Y-m-d')); ?>" required>
          </div>
        </div>

        <div class="col-md-4">
          <label class="form-label">Status Barang</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-check-circle"></i></span>
            <select name="status" class="form-select" required>
              <option value="">-- Pilih Status --</option>
              <option value="bagus" <?php if($status === 'bagus') echo 'selected'; ?>>Bagus</option>
              <option value="rusak" <?php if($status === 'rusak') echo 'selected'; ?>>Rusak</option>
            </select>
          </div>
        </div>

        <div class="col-md-4">
          <label class="form-label">Foto Barang</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-image"></i></span>
            <input class="form-control" type="file" name="photo" accept="image/*">
          </div>
        </div>

        <div class="col-12 mt-3 text-end">
          <button type="submit" class="btn btn-primary shadow-sm px-4">
            <i class="bi bi-save"></i> Simpan
          </button>
          <a href="dashboard.php" class="btn btn-outline-secondary ms-2 shadow-sm px-4">
            <i class="bi bi-arrow-left"></i> Kembali
          </a>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
  const content = document.getElementById("pageContent");

  // ✅ Animasi masuk halaman
  setTimeout(() => content.classList.add("show"), 100);

  // ✅ Animasi keluar halaman saat klik link
  document.querySelectorAll("a[href]").forEach(link => {
    link.addEventListener("click", function(e) {
      const href = this.getAttribute("href");
      if (!href || href.startsWith('#') || href.startsWith('javascript:') || this.target === '_blank') return;
      e.preventDefault();
      content.classList.remove("show");
      setTimeout(() => window.location.href = href, 300);
    });
  });
});
</script>

<?php require 'footer.php'; ?>
