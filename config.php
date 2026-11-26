<?php
// config.php — koneksi database & session

// --- Mulai session ---
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// --- Konfigurasi database ---
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = ''; // sesuaikan jika MySQL kamu pakai password
$DB_NAME = 'fuel_terminal';

// --- Buat koneksi ---
$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

// --- Cek koneksi ---
if ($mysqli->connect_errno) {
    die('Failed to connect to MySQL: (' . $mysqli->connect_errno . ') ' . $mysqli->connect_error);
}

// --- Aktifkan error reporting agar prepare() / bind_param() terlihat jika error ---
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$mysqli->set_charset('utf8mb4');

// --- Fungsi login ---
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function require_login() {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}
