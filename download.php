<?php
// download.php
require_once 'config.php';

if (isset($_GET['file'])) {
    $file = basename($_GET['file']);
    $path = __DIR__ . "/uploads/" . $file;

    if (file_exists($path)) {
        if (ob_get_level()) ob_end_clean();

        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($path) . '"');
        header('Content-Transfer-Encoding: binary');
        header('Content-Length: ' . filesize($path));

        flush();
        readfile($path);
        exit;
    } else {
        http_response_code(404);
        echo "File tidak ditemukan";
    }
} else {
    http_response_code(400);
    echo "Parameter file tidak ditemukan";
}
?>
