<?php
require_once 'config.php';
require_login();

$id = intval($_GET['id'] ?? 0);
if (!$id) {
    header('Location: index.php');
    exit;
}

// Ambil data item
$stmt = $mysqli->prepare('SELECT * FROM items WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$item = $res->fetch_assoc();
$stmt->close();

if (!$item) {
    header('Location: index.php');
    exit;
}

$name = $item['name'];
$category = $item['category'];
$quantity = $item['quantity'];
$unit = $item['unit'];
$date_in = $item['date_in'];
$status = $item['status'] ?? 'bagus';
$photo = $item['photo'] ?? null;

$allowed_status = ['bagus', 'rusak'];
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $quantity = intval($_POST['quantity'] ?? 0);
    $unit = trim($_POST['unit'] ?? '');
    $date_in = $_POST['date_in'] ?? date('Y-m-d');
    $status = $_POST['status'] ?? '';

    if (!in_array($status, $allowed_status, true)) {
        $message = 'Status tidak valid.';
    }

    $photoName = $photo;

    // ✅ Upload foto baru
    if (empty($message) && !empty($_FILES['photo']['name'])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

        $photoName = time() . "_" . basename($_FILES['photo']['name']);
        $targetFile = $targetDir . $photoName;
        $allowedExt = ['jpg','jpeg','png','gif'];
        $ext = strtolower(pathinfo($photoName, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowedExt, true)) {
            $message = 'Format foto tidak didukung (jpg, jpeg, png, gif).';
            $photoName = $photo;
        } else {
            if (!move_uploaded_file($_FILES['photo']['tmp_name'], $targetFile)) {
                $message = 'Gagal mengupload foto.';
                $photoName = $photo;
            } else {
                if ($photo && file_exists("uploads/" . $photo)) {
                    @unlink("uploads/" . $photo);
                }
            }
        }
    }

    if (empty($message)) {
        $sql = 'UPDATE items SET name=?, category=?, quantity=?, unit=?, date_in=?, photo=?, status=? WHERE id=?';
        $stmt = $mysqli->prepare($sql);
        if (!$stmt) {
            $message = 'Prepare failed: ' . htmlspecialchars($mysqli->error);
        } else {
            $stmt->bind_param('ssissssi', $name, $category, $quantity, $unit, $date_in, $photoName, $status, $id);
            if ($stmt->execute()) {
                $_SESSION['success'] = "Barang berhasil diperbarui!";
                $stmt->close();
                header("Location: dashboard.php");
                exit;
            } else {
                $message = 'Gagal update: ' . htmlspecialchars($stmt->error ?: $mysqli->error);
                $stmt->close();
            }
        }
    }
}

require_once 'header.php';
?>

<style>
/* ✅ Transisi dan gaya seperti add.php */
#pageContent {
  opacity: 0;
  transform: translateY(20px);
  transition: all 0.6s ease;
}
#pageContent.show {
  opacity: 1;
  transform: translateY(0);
}
.card {
  border: none;
  border-radius: 14px;
  box-shadow: 0 6px 20px rgba(0,0,0,0.08);
  background: #fff;
}
label {
  font-weight: 600;
}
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
      <h1 class="mb-4 fw-bold text-primary"><i class="bi bi-pencil-square"></i> Edit Barang</h1>

      <?php if (!empty($message)): ?>
        <div class="alert alert-danger animate__animated animate__shakeX"><?= htmlspecialchars($message) ?></div>
      <?php endif; ?>

      <?php if (!empty($_SESSION['success'])): ?>
        <div class="alert alert-success animate__animated animate__fadeInDown"><?= htmlspecialchars($_SESSION['success']) ?></div>
        <?php unset($_SESSION['success']); ?>
      <?php endif; ?>

      <form method="post" enctype="multipart/form-data" class="row g-3">
        <div class="col-12">
          <label class="form-label">Nama Barang</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-box-seam"></i></span>
            <input class="form-control" name="name" value="<?= htmlspecialchars($name) ?>" required>
          </div>
        </div>

        <div class="col-md-6">
          <label class="form-label">Kategori</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-tags"></i></span>
            <input class="form-control" name="category" value="<?= htmlspecialchars($category) ?>" required>
          </div>
        </div>

        <div class="col-md-3">
          <label class="form-label">Jumlah</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-calculator"></i></span>
            <input class="form-control" type="number" name="quantity" min="0" value="<?= htmlspecialchars($quantity) ?>" required>
          </div>
        </div>

        <div class="col-md-3">
          <label class="form-label">Satuan</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-rulers"></i></span>
            <input class="form-control" name="unit" value="<?= htmlspecialchars($unit) ?>" required>
          </div>
        </div>

        <div class="col-md-4">
          <label class="form-label">Tanggal Masuk</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-calendar-event"></i></span>
            <input class="form-control" type="date" name="date_in" value="<?= htmlspecialchars($date_in) ?>" required>
          </div>
        </div>

        <div class="col-md-4">
          <label class="form-label">Status Barang</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-check-circle"></i></span>
            <select class="form-select" name="status" required>
              <option value="bagus" <?= $status === 'bagus' ? 'selected' : '' ?>>Bagus</option>
              <option value="rusak" <?= $status === 'rusak' ? 'selected' : '' ?>>Rusak</option>
            </select>
          </div>
        </div>

        <div class="col-md-4">
          <label class="form-label">Foto Barang</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-image"></i></span>
            <input class="form-control" type="file" name="photo" accept="image/*">
          </div>

          <?php if ($photo): ?>
            <div class="mt-2">
              <p class="small text-muted mb-1">Foto saat ini:</p>
              <img src="uploads/<?= htmlspecialchars($photo) ?>" alt="Foto Barang" style="max-height:120px; border:1px solid #ddd; border-radius:8px;">
            </div>
          <?php endif; ?>
        </div>

        <div class="col-12 mt-3 text-end">
          <button type="submit" class="btn btn-primary shadow-sm px-4">
            <i class="bi bi-save"></i> Update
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

<?php require_once 'footer.php'; ?>
