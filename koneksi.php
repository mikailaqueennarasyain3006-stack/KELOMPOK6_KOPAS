<?php
$conn = mysqli_connect("localhost", "root", "", "kos_buk_yen");
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8mb4");

function rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}