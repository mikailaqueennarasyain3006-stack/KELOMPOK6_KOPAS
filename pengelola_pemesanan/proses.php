<?php
include "../koneksi.php";

if (!isset($conn) && isset($koneksi)) {
    $conn = $koneksi;
}

if (!isset($conn)) {
    die("Koneksi database tidak ditemukan.");
}

// PROSES HAPUS
if (isset($_GET['hapus'])) {

    $id = (int) $_GET['hapus'];

    $stmt = mysqli_prepare($conn, "DELETE FROM pemesanan WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php?pesan=hapus");
    } else {
        header("Location: index.php?pesan=gagal");
    }

    exit;
}

// PROSES TAMBAH DAN EDIT
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $aksi = $_POST['aksi'] ?? '';

    $penyewa_id = (int) ($_POST['penyewa_id'] ?? 0);
    $kos_id = (int) ($_POST['kos_id'] ?? 0);

    $tanggal_pesan = $_POST['tanggal_pesan'] ?? '';
    $tanggal_masuk = $_POST['tanggal_masuk'] ?? '';

    $durasi = $_POST['durasi'] ?? '';
    $status = $_POST['status'] ?? 'Menunggu';
    $catatan = trim($_POST['catatan'] ?? '');

    $daftar_status = ['Menunggu', 'Diterima', 'Ditolak'];
    $daftar_durasi = ['Per Bulan', 'Per Tahun'];

    if (
        $penyewa_id <= 0 ||
        $kos_id <= 0 ||
        !$tanggal_pesan ||
        !$tanggal_masuk ||
        !in_array($durasi, $daftar_durasi, true) ||
        !in_array($status, $daftar_status, true)
    ) {
        header("Location: index.php?pesan=gagal");
        exit;
    }

    // Pastikan penyewa dan kamar tersedia di database
    $cek = mysqli_prepare($conn, "
        SELECT
            (SELECT COUNT(*) FROM penyewa WHERE id = ?) AS penyewa_ada,
            (SELECT COUNT(*) FROM kos WHERE id = ?) AS kos_ada
    ");

    mysqli_stmt_bind_param($cek, "ii", $penyewa_id, $kos_id);
    mysqli_stmt_execute($cek);

    $hasil = mysqli_stmt_get_result($cek);
    $validasi = mysqli_fetch_assoc($hasil);

    if (!$validasi || !$validasi['penyewa_ada'] || !$validasi['kos_ada']) {
        header("Location: index.php?pesan=gagal");
        exit;
    }

    if ($aksi == 'tambah') {

        $stmt = mysqli_prepare($conn, "
            INSERT INTO pemesanan
            (penyewa_id, kos_id, tanggal_pesan, tanggal_masuk,
             durasi, catatan, status)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        mysqli_stmt_bind_param(
            $stmt,
            "iisssss",
            $penyewa_id,
            $kos_id,
            $tanggal_pesan,
            $tanggal_masuk,
            $durasi,
            $catatan,
            $status
        );

    } elseif ($aksi == 'edit') {

        $id = (int) ($_POST['id'] ?? 0);

        $stmt = mysqli_prepare($conn, "
            UPDATE pemesanan SET
                penyewa_id = ?,
                kos_id = ?,
                tanggal_pesan = ?,
                tanggal_masuk = ?,
                durasi = ?,
                catatan = ?,
                status = ?
            WHERE id = ?
        ");

        mysqli_stmt_bind_param(
            $stmt,
            "iisssssi",
            $penyewa_id,
            $kos_id,
            $tanggal_pesan,
            $tanggal_masuk,
            $durasi,
            $catatan,
            $status,
            $id
        );

    } else {
        header("Location: index.php?pesan=gagal");
        exit;
    }

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php?pesan=berhasil");
    } else {
        header("Location: index.php?pesan=gagal");
    }

    exit;
}

header("Location: index.php");
exit;
?>