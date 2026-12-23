<?php
$halaman = 'dashboard';
$judul   = 'Dashboard';
include __DIR__ . '/include/header.php';
require_once __DIR__ . '/../koneksi.php';

$total    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM kos"))[0];
$tersedia = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM kos WHERE status='Tersedia'"))[0];
$terisi   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM kos WHERE status='Terisi'"))[0];

$data = mysqli_query($conn, "SELECT * FROM kos ORDER BY id ASC");
?>

<div class="kartu-statistik">
    <div class="kartu">
        <span class="ikon-bulat biru"><i class="fa-solid fa-house-chimney"></i></span>
        <div><small>Total Kos</small><strong><?= $total ?></strong></div>
    </div>
    <div class="kartu">
        <span class="ikon-bulat hijau"><i class="fa-solid fa-check"></i></span>
        <div><small>Kos Tersedia</small><strong><?= $tersedia ?></strong></div>
    </div>
    <div class="kartu">
        <span class="ikon-bulat pink"><i class="fa-solid fa-user"></i></span>
        <div><small>Kos Terisi</small><strong><?= $terisi ?></strong></div>
    </div>
</div>

<div class="tabel-bungkus">
<table>
    <thead>
        <tr><th>No</th><th>Nama Kos</th><th>Harga</th><th>Status</th><th>Aksi</th></tr>
    </thead>
    <tbody>
    <?php $no = 1; while ($k = mysqli_fetch_assoc($data)): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($k['nama_kos']) ?></td>
            <td><?= rupiah($k['harga']) ?></td>
            <td><span class="badge <?= strtolower($k['status']) ?>"><?= $k['status'] ?></span></td>
            <td class="aksi">
                <a href="edit_kos.php?id=<?= $k['id'] ?>" class="ikon-aksi edit" title="Edit"><i class="fa-solid fa-pen"></i></a>
                <form method="post" action="hapus_kos.php" onsubmit="return confirm('Hapus data kos ini?')">
                    <input type="hidden" name="id" value="<?= $k['id'] ?>">
                    <button class="ikon-aksi hapus" title="Hapus"><i class="fa-regular fa-trash-can"></i></button>
                </form>
            </td>
        </tr>
    <?php endwhile; ?>
    <?php if ($total == 0): ?>
        <tr><td colspan="5" class="kosong">Belum ada data kos. Klik "Tambah Kos" untuk memulai.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
</div>

<?php include 'include/footer.php'; ?>
