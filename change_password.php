<?php
// change_password.php
require_once 'config.php';
require_login();

$message = '';
$alertClass = 'danger';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current = $_POST['current'] ?? '';
    $new     = $_POST['new'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    $current = trim($current);
    $new = trim($new);
    $confirm = trim($confirm);

    if ($current === '' || $new === '' || $confirm === '') {
        $message = '❌ Semua field harus diisi.';
    } elseif ($new !== $confirm) {
        $message = '❌ Konfirmasi password tidak cocok.';
    } elseif (strlen($new) < 6) {
        $message = '❌ Password baru minimal 6 karakter.';
    } else {
        $stmt = $mysqli->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->bind_param("i", $_SESSION['user_id']);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res->fetch_assoc();
        $stmt->close();

        if (!$row) {
            $message = '❌ Pengguna tidak ditemukan.';
        } else {
            $stored = $row['password'];
            $validCurrent = false;

            if (password_verify($current, $stored)) {
                $validCurrent = true;
            } elseif ($current === $stored) {
                $validCurrent = true;
            }

            if (!$validCurrent) {
                $message = '❌ Password lama salah.';
            } else {
                $sameAsOld = false;
                if (password_verify($new, $stored) || $new === $stored) {
                    $sameAsOld = true;
                }

                if ($sameAsOld) {
                    $message = '❌ Password baru tidak boleh sama dengan password lama.';
                } else {
                    $newHash = password_hash($new, PASSWORD_DEFAULT);
                    $update = $mysqli->prepare("UPDATE users SET password = ? WHERE id = ?");
                    $update->bind_param("si", $newHash, $_SESSION['user_id']);
                    if ($update->execute()) {
                        $message = '✅ Password berhasil diperbarui.';
                        $alertClass = 'success';
                    } else {
                        $message = '❌ Gagal memperbarui password: ' . htmlspecialchars($mysqli->error);
                    }
                    $update->close();
                }
            }
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Ganti Password - Fuel Terminal Parepare</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body.login-page {
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
      font-family: Arial, sans-serif;
      position: relative;
      overflow: hidden;

      /* animasi background gradien */
      background: linear-gradient(-45deg, #1e3c72, #2a5298, #000000, #434343);
      background-size: 400% 400%;
      animation: gradientBG 12s ease infinite;
    }
    @keyframes gradientBG {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    /* Logo Pertamina statis di tengah */
    body.login-page::before {
      content: "";
      position: fixed;
      top: 50%;
      left: 50%;
      width: 1100px;
      height: 1100px;
      background: url("assets/logopertamina.png") no-repeat center center;
      background-size: contain;
      opacity: 0.25;
      transform: translate(-50%, -50%);
      z-index: 0;
      pointer-events: none;
    }

    .card-change {
      width: 100%;
      max-width: 520px;
      border-radius: 16px;
      background: #ffffff;
      position: relative;
      z-index: 1;
      box-shadow: 0 12px 35px rgba(0,0,0,0.25);
      border: none;
      overflow: hidden;
    }
    .card-header-custom {
      padding: 20px;
      background: linear-gradient(135deg, #1e3c72, #2a5298);
      color: #fff;
      text-align: center;
      font-weight: 700;
      font-size: 1.2rem;
    }
    .card-body-custom { padding: 25px; }
    .form-label { font-weight: 600; color: #1e3c72; }
    .login-logos {
      display:flex;
      justify-content:center;
      gap:18px;
      align-items:center;
      margin-bottom: 12px;
    }
    .login-logos img { max-width: 120px; height: auto; display:block; }
    @media (max-width: 576px) {
      .card-change { max-width: 92%; }
      .login-logos img { max-width: 80px; }
    }

    .password-wrapper { position: relative; }
    .password-wrapper input { padding-right: 2.5rem; }
    .toggle-eye {
      position: absolute;
      right: .75rem;
      top: 50%;
      transform: translateY(-50%);
      border: none;
      background: transparent;
      cursor: pointer;
      color: #1e3c72;
      font-size: 1.2rem;
      transition: transform 0.2s ease, color 0.2s ease;
    }
    .toggle-eye:hover { color:#2a5298; transform: translateY(-50%) scale(1.1); }
  </style>
</head>
<body class="login-page">

<div class="card-change">
  <div class="card-header-custom">🔑 Ganti Password</div>

  <div class="card-body-custom">
    <div class="login-logos">
      <img src="assets/logopertamina.png" alt="Logo Pertamina" onerror="this.style.display='none'">
      <img src="assets/danantara.png" alt="Logo Danantara" onerror="this.style.display='none'">
    </div>

    <?php if ($message): ?>
      <div class="alert alert-<?php echo $alertClass; ?> text-center">
        <?php echo $message; ?>
      </div>
    <?php endif; ?>

    <div class="mb-3">
      <button type="button" class="btn btn-outline-secondary w-100" onclick="location.href='index.php'">
        <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
      </button>
    </div>

    <form method="post" class="row g-3" autocomplete="off">
      <div class="col-12">
        <label class="form-label">Password Lama</label>
        <div class="password-wrapper">
          <input id="currentPwd" class="form-control" name="current" type="password" required>
          <button type="button" class="toggle-eye" id="toggleAllBtn" aria-label="Tampilkan password">
            <i class="bi bi-eye"></i>
          </button>
        </div>
      </div>

      <div class="col-12">
        <label class="form-label">Password Baru</label>
        <div class="password-wrapper">
          <input id="newPwd" class="form-control" name="new" type="password" required>
        </div>
      </div>

      <div class="col-12">
        <label class="form-label">Konfirmasi Password Baru</label>
        <div class="password-wrapper">
          <input id="confirmPwd" class="form-control" name="confirm" type="password" required>
        </div>
      </div>

      <div class="col-12 d-flex justify-content-end">
        <button type="submit" class="btn btn-primary">
          <i class="bi bi-save"></i> Update Password
        </button>
      </div>
    </form>
  </div>
</div>

<script>
  const toggleBtn = document.getElementById('toggleAllBtn');
  let visible = false;

  toggleBtn.addEventListener('click', () => {
    const inputs = document.querySelectorAll('#currentPwd, #newPwd, #confirmPwd');
    visible = !visible;

    inputs.forEach(inp => inp.type = visible ? 'text' : 'password');

    toggleBtn.innerHTML = visible
      ? '<i class="bi bi-eye-slash"></i>'
      : '<i class="bi bi-eye"></i>';
  });
</script>
</body>
</html>
