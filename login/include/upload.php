<?php
// Mengembalikan nama file jika berhasil, null jika tidak ada file, atau false jika tidak valid
function uploadGambar($file) {
    if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) return null;
    if ($file['error'] !== UPLOAD_ERR_OK) return false;

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) return false;
    if ($file['size'] > 2 * 1024 * 1024) return false;

    $nama = uniqid('kos_') . '.' . $ext;
    if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/../uploads/' . $nama)) return false;
    return $nama;
}
