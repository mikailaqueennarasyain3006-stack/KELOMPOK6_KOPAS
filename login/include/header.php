
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/../../koneksi.php';

$halaman = $halaman ?? '';
$judul = $judul ?? 'Admin KosBukYen';
$nama_admin = htmlspecialchars($_SESSION['admin']['nama'] ?? 'Admin');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= htmlspecialchars($judul) ?> | KosBukYen</title>

    <!-- FONT AWESOME -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- CSS LAMA DASHBOARD DAN HALAMAN ADMIN -->
    <link rel="stylesheet"
    href="/KELOMPOK6_KOPAS/login/css/style-login.css?v=2">

    <!-- CSS BERSAMA SIDEBAR DAN LAYOUT ADMIN -->
    <link rel="stylesheet"
    href="/KELOMPOK6_KOPAS/admin.css?v=2">

</head>

<body>

    <!-- SIDEBAR ADMIN -->
    <?php include __DIR__ . '/sidebar.php'; ?>

    <!-- KONTEN UTAMA -->
    <div class="konten">

        <!-- BAGIAN SELAMAT DATANG -->
        <div class="topbar">
            <span>Selamat datang, <?= $nama_admin ?>!</span>
        </div>

        <!-- ISI HALAMAN -->
        <main class="isi-halaman">
