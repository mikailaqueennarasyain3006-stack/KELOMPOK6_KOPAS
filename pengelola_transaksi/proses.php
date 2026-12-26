
<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: ../login/login.php");
    exit;
}

require_once "../koneksi.php";

// PROSES TAMBAH DAN EDIT
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan'])) {

    $id = (int) ($_POST['id'] ?? 0);
    $pemesanan_id = (int) ($_POST['pemesanan_id'] ?? 0);
    $penyewa_id = (int) ($_POST['penyewa_id'] ?? 0);
    $jumlah = (float) ($_POST['jumlah'] ?? 0);
    $tanggal_bayar = $_POST['tanggal_bayar'] ?? '';
    $metode = $_POST['metode_pembayaran'] ?? '';
    $status = $_POST['status'] ?? '';
    $keterangan = trim($_POST['keterangan'] ?? '');

    $metode_valid = ['Tunai', 'Transfer Bank', 'E-Wallet'];
    $status_valid = ['Belum Bayar', 'Lunas'];

    // Validasi data
    if (
        $pemesanan_id <= 0 ||
        $penyewa_id <= 0 ||
        $jumlah <= 0 ||
        $tanggal_bayar === '' ||
        !in_array($metode, $metode_valid, true) ||
        !in_array($status, $status_valid, true)
    ) {
        header("Location: index.php?pesan=gagal");
        exit;
    }

    // Pastikan pemesanan dan penyewa sesuai
    $cek = mysqli_prepare(
        $conn,
        "SELECT id FROM pemesanan
         WHERE id = ? AND penyewa_id = ? AND status = 'Diterima'"
    );

    mysqli_stmt_bind_param($cek, "ii", $pemesanan_id, $penyewa_id);
    mysqli_stmt_execute($cek);

    if (mysqli_num_rows(mysqli_stmt_get_result($cek)) === 0) {
        header("Location: index.php?pesan=gagal");
        exit;
    }

    if ($id > 0) {

        // UPDATE TRANSAKSI
        $stmt = mysqli_prepare(
            $conn,
            "UPDATE transaksi
             SET pemesanan_id = ?,
                 penyewa_id = ?,
                 jumlah = ?,
                 tanggal_bayar = ?,
                 metode_pembayaran = ?,
                 status = ?,
                 keterangan = ?
             WHERE id = ?"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "iidssssi",
            $pemesanan_id,
            $penyewa_id,
            $jumlah,
            $tanggal_bayar,
            $metode,
            $status,
            $keterangan,
            $id
        );

    } else {

        // INSERT TRANSAKSI
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO transaksi
             (pemesanan_id, penyewa_id, jumlah, tanggal_bayar,
              metode_pembayaran, status, keterangan)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "iidssss",
            $pemesanan_id,
            $penyewa_id,
            $jumlah,
            $tanggal_bayar,
            $metode,
            $status,
            $keterangan
        );
    }

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php?pesan=berhasil");
    } else {
        header("Location: index.php?pesan=gagal");
    }

    exit;
}

// PROSES HAPUS TRANSAKSI
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus'])) {

    $id = (int) $_POST['hapus'];

    $stmt = mysqli_prepare(
        $conn,
        "DELETE FROM transaksi WHERE id = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php?pesan=hapus");
    } else {
        header("Location: index.php?pesan=gagal");
    }

    exit;
}

header("Location: index.php");
exit;
