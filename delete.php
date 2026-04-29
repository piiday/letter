<?php
require_once 'config.php';

$id = (int)($_GET['id'] ?? 0);
$type = $_GET['type'] ?? '';

if ($id > 0 && in_array($type, ['masuk', 'keluar'])) {
    $table = $type === 'masuk' ? 'surat_masuk' : 'surat_keluar';

    // Get filename to delete
    $result = $conn->query("SELECT foto_surat FROM $table WHERE id=$id");
    if ($result && $row = $result->fetch_assoc()) {
        if ($row['foto_surat'] && file_exists(UPLOAD_DIR . $row['foto_surat'])) {
            unlink(UPLOAD_DIR . $row['foto_surat']);
        }
    }

    $conn->query("DELETE FROM $table WHERE id=$id");
}

header("Location: surat_" . ($type === 'masuk' ? 'masuk' : 'keluar') . ".php?msg=deleted");
exit;
?>