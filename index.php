<?php
require_once 'config.php';
require_login();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dasbor - Fuel Terminal Parepare</title>

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      display: flex;
      height: 100vh;
      overflow: hidden;
      background-color: #f5f7fa;
    }

    /* === Sidebar === */
    .sidebar {
      position: fixed;
      left: 0;
      top: 0;
      height: 100%;
      width: 250px;
      background: linear-gradient(180deg, #1e3c72 0%, #2a5298 100%);
      color: white;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      overflow-y: auto;
      padding-bottom: 20px;
      box-shadow: 4px 0 15px rgba(0,0,0,0.25);
      transition: all 0.4s ease;
    }

    .sidebar h2 {
      text-align: center;
      padding: 20px 0;
      font-size: 1.1rem;
      letter-spacing: 0.5px;
      border-bottom: 1px solid rgba(255,255,255,0.1);
      background-color: rgba(0,0,0,0.2);
      margin-bottom: 8px;
    }

    .toggle-section {
      padding: 10px 15px;
    }

    .toggle-btn {
      background: none;
      border: none;
      color: #f8f9fa;
      cursor: pointer;
      font-size: 1rem;
      padding: 12px 16px;
      width: 100%;
      text-align: left;
      border-radius: 10px;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .toggle-btn:hover {
      background-color: rgba(255, 255, 255, 0.1);
      transform: translateX(2px);
    }

    /* Submenu dropdown animasi */
    .submenu {
      list-style: none;
      margin-top: 8px;
      padding-left: 15px;
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.4s ease, opacity 0.4s ease;
      opacity: 0;
    }

    .submenu.show {
      max-height: 500px;
      opacity: 1;
    }

    .submenu li {
      padding: 10px 15px;
      margin: 5px 0;
      border-left: 4px solid transparent;
      border-radius: 6px;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .submenu li:hover {
      background: rgba(255, 255, 255, 0.1);
      border-left: 4px solid #ffc107;
    }

    .submenu a {
      text-decoration: none;
      color: white;
      display: block;
      width: 100%;
    }

    /* Menu Utama (kalau ingin ditambah lagi nanti) */
    .menu {
      list-style: none;
      margin-top: 10px;
      padding: 0 15px;
    }

    .menu li {
      padding: 12px 15px;
      margin-bottom: 5px;
      border-radius: 8px;
      cursor: pointer;
      transition: background 0.3s;
    }

    .menu li:hover {
      background: rgba(255, 255, 255, 0.1);
      border-left: 4px solid #ffc107;
    }

    .sidebar-footer {
      font-size: 12px;
      text-align: center;
      color: #ccc;
      padding: 12px;
      background-color: rgba(0,0,0,0.2);
      border-top: 1px solid rgba(255,255,255,0.1);
    }

    /* === MAIN CONTENT === */
    .main-content {
      margin-left: 250px;
      flex-grow: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      background: #f5f7fa;
      position: relative;
      overflow: hidden;
      transition: margin-left 0.4s ease;
    }

    .logo-container {
      text-align: center;
      animation: fadeIn 1s ease forwards;
    }

    .logo-container img {
      width: 840px;
      height: auto;
      opacity: 0.95;
      filter: drop-shadow(0 4px 10px rgba(0,0,0,0.1));
    }

    .logo-container h1 {
      margin-top: 20px;
      font-size: 2rem;
      color: #1e3c72;
      font-weight: 600;
      letter-spacing: 0.5px;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* Scrollbar style */
    ::-webkit-scrollbar {
      width: 6px;
    }

    ::-webkit-scrollbar-thumb {
      background-color: rgba(255,255,255,0.4);
      border-radius: 4px;
    }

    /* Page Fade-in Transition */
    .page-transition {
      opacity: 0;
      transform: translateX(25px);
      transition: opacity 0.5s ease, transform 0.5s ease;
    }

    .page-transition.show {
      opacity: 1;
      transform: translateX(0);
    }

    @media (max-width: 768px) {
      .sidebar {
        width: 220px;
      }
      .main-content {
        margin-left: 0;
      }
    }
  </style>
</head>
<body>
  <!-- Sidebar -->
  <div class="sidebar">
    <div>
      <h2>Menu Utama</h2>

      <div class="toggle-section">
        <button class="toggle-btn" id="toggleBtn">
          ☰ Monitoring
        </button>
        <ul class="submenu" id="submenu">
          <li><a href="dasbor.php">📊 Monitoring Sarpras</a></li>
          <li>📦 Coming Soon</li>
          <li>🧰 Coming Soon</li>
          <li>🏗️ Coming Soon</li>
        </ul>
      </div>
    </div>

    <div class="sidebar-footer">
      <small>© 2025 Fuel Terminal Parepare<br>All rights reserved</small>
    </div>
  </div>

  <!-- Main Content -->
  <div class="main-content page-transition">
    <div class="logo-container">
      <img src="assets/logoftpare.png" alt="Logo">
      <h1></h1>
    </div>
  </div>

  <!-- JavaScript -->
  <script>
    const toggleBtn = document.getElementById('toggleBtn');
    const submenu = document.getElementById('submenu');

    toggleBtn.addEventListener('click', () => {
      submenu.classList.toggle('show');
    });

    // Animasi transisi masuk halaman
    window.addEventListener('load', () => {
      document.querySelector('.page-transition').classList.add('show');
    });
  </script>
</body>
</html>
