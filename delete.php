<?php
require_once 'config.php';
require_login();

$id = intval($_GET['id'] ?? 0);

if ($id) {
    $stmt = $mysqli->prepare('DELETE FROM items WHERE id = ?');
    $stmt->bind_param('i', $id);
    if ($stmt->execute()) {
        $_SESSION['success'] = "Barang berhasil dihapus!";
    } else {
        $_SESSION['error'] = "Gagal menghapus barang!";
    }
}

header('Location: dashboard.php');
exit;
