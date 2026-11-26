<?php
require_once 'config.php';

// === CEK SUDAH LOGIN ===
if (is_logged_in()) {
    header('Location: index.php');
    exit;
}

$message = '';

// === PROSES LOGIN ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Ambil data user tanpa kolom role
    $stmt = $mysqli->prepare('SELECT id, password, fullname FROM users WHERE username = ? LIMIT 1');
    if (!$stmt) {
        die('Query error: ' . $mysqli->error);
    }

    $stmt->bind_param('s', $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    // Jika user ditemukan
    if ($user) {
        $id = $user['id'];
        $hash = $user['password'];
        $fullname = $user['fullname'];

        // Verifikasi password
        if (password_verify($password, $hash)) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $id;
            $_SESSION['username'] = $username;
            $_SESSION['fullname'] = $fullname;

            // Langsung ke dashboard utama
            header('Location: index.php');
            exit;
        }
    }

    $message = '❌ Username atau password salah';
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Login - Fuel Terminal Parepare</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: linear-gradient(-45deg, #1e3c72, #2a5298, #000000, #434343);
      background-size: 400% 400%;
      animation: gradientBG 12s ease infinite;
      margin: 0;
      overflow: hidden;
    }

    @keyframes gradientBG {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    body::before {
      content: "";
      position: fixed;
      top: 50%;
      left: 50%;
      width: 1100px;
      height: 1100px;
      background: url("assets/logopertamina.png") no-repeat center center;
      background-size: contain;
      opacity: 0.15;
      transform: translate(-50%, -50%);
      z-index: 0;
      pointer-events: none;
    }

    .card-box {
      width: 100%;
      max-width: 420px;
      padding: 35px;
      border-radius: 16px;
      background: rgba(255, 255, 255, 0.12);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      position: relative;
      z-index: 1;
      overflow: hidden;
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.45);
      transition: transform 0.35s ease, box-shadow 0.35s ease;
    }

    .card-box::before {
      content: "";
      position: absolute;
      inset: 0;
      padding: 2px;
      border-radius: 16px;
      background: linear-gradient(135deg, #1e3c72, #2a5298, #00c6ff, #0072ff);
      background-size: 300% 300%;
      animation: gradientBorder 8s ease infinite;
      -webkit-mask: 
        linear-gradient(#fff 0 0) content-box, 
        linear-gradient(#fff 0 0);
      -webkit-mask-composite: xor;
      mask-composite: exclude; 
      pointer-events: none;
    }

    @keyframes gradientBorder {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    .card-box:hover {
      transform: translateY(-6px);
      box-shadow: 0 12px 38px rgba(0, 0, 0, 0.6);
    }

    .login-logo {
      max-width: 200px;
      margin: 0 auto 20px auto;
      display: block;
      position: relative;
      z-index: 1;
      transition: transform 0.3s ease;
    }

    .login-logo:hover {
      transform: scale(1.05);
    }

    h2 {
      font-weight: 700;
      color: #fff;
      margin-bottom: 20px;
      text-align: center;
    }

    .form-label {
      font-weight: 600;
      color: #fff;
    }

    .form-control {
      border-radius: 8px;
      border: 1px solid rgba(255,255,255,0.3);
      padding: 10px;
      font-size: 14px;
      background: rgba(255,255,255,0.15);
      color: #fff;
    }

    .form-control:focus {
      border-color: #00c6ff;
      box-shadow: 0 0 8px rgba(0,198,255,0.5);
      background: rgba(255,255,255,0.2);
      color: #fff;
    }

    .btn-primary {
      background: linear-gradient(90deg, #1e3c72, #2a5298);
      border: none;
      border-radius: 8px;
      padding: 12px;
      font-weight: 600;
      transition: all 0.3s ease;
    }

    .btn-primary:hover {
      background: linear-gradient(90deg, #2a5298, #1e3c72);
      transform: scale(1.05);
    }

    .msg {
      margin-bottom: 15px;
      padding: 10px;
      background: rgba(255, 224, 224, 0.85);
      color: #b30000;
      border-left: 4px solid #ff4d4d;
      border-radius: 6px;
      font-size: 14px;
    }

    .password-wrapper {
      position: relative;
    }

    .password-wrapper .form-control {
      padding-right: 45px;
    }

    .toggle-password {
      position: absolute;
      top: 73%;
      right: 14px;
      transform: translateY(-50%);
      border: none;
      background: transparent;
      color: #ddd;
      font-size: 1.2rem;
      cursor: pointer;
      padding: 0;
      margin: 0;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .toggle-password:hover {
      color: #00c6ff;
      transition: color 0.3s ease;
    }
  </style>
</head>
<body>
  <form class="card-box" method="post">
    <div class="text-center">
      <img src="assets/logopertamina.png" alt="Logo" class="login-logo" onerror="this.style.display='none';">
      <h2>Fuel Terminal Parepare</h2>
    </div>

    <?php if($message): ?>
      <div class="msg"><?php echo $message; ?></div>
    <?php endif; ?>

    <div class="mb-3">
      <label class="form-label">Username</label>
      <input class="form-control" type="text" name="username" required>
    </div>

    <div class="mb-3 password-wrapper">
      <label class="form-label">Password</label>
      <input id="password" class="form-control" type="password" name="password" required>
      <button type="button" class="toggle-password" onclick="togglePassword()">
        <i id="eyeIcon" class="bi bi-eye"></i>
      </button>
    </div>

    <button type="submit" class="btn btn-primary w-100">
      <i class="bi bi-box-arrow-in-right"></i> Masuk
    </button>
  </form>

  <script>
    function togglePassword() {
      const password = document.getElementById('password');
      const eyeIcon = document.getElementById('eyeIcon');
      if (password.type === "password") {
        password.type = "text";
        eyeIcon.classList.remove("bi-eye");
        eyeIcon.classList.add("bi-eye-slash");
      } else {
        password.type = "password";
        eyeIcon.classList.remove("bi-eye-slash");
        eyeIcon.classList.add("bi-eye");
      }
    }
  </script>
</body>
</html>
