<?php
ob_start();

$halaman = 'kelola';
$judul   = 'Kelola Data Kamar';

include 'include/header.php';
include 'include/upload.php';

// PROSES HAPUS KAMAR
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus'])) {

    $id = (int) $_POST['hapus'];

    // Ambil nama gambar kamar
    $stmt = mysqli_prepare($conn, "SELECT gambar FROM kos WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $kos = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($kos) {

        // Hapus gambar dari folder uploads
        if (!empty($kos['gambar']) && file_exists("uploads/" . $kos['gambar'])) {
            unlink("uploads/" . $kos['gambar']);
        }

        // Hapus data kamar dari database
        $stmt = mysqli_prepare($conn, "DELETE FROM kos WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
    }

    header("Location: kelola_kos.php?pesan=hapus");
    exit;
}

// PROSES PENCARIAN
$cari = trim($_GET['cari'] ?? '');
$like = "%$cari%";

$stmt = mysqli_prepare($conn, "SELECT * FROM kos WHERE nama_kos LIKE ? OR fasilitas LIKE ? ORDER BY id ASC");
mysqli_stmt_bind_param($stmt, "ss", $like, $like);
mysqli_stmt_execute($stmt);
$data = mysqli_stmt_get_result($stmt);

$pesan = $_GET['pesan'] ?? '';
?>

<div class="judul-bar">
    <h2>Kelola Data Kamar</h2>

    <a href="form_kos.php" class="btn btn-utama">
        <i class="fa-solid fa-plus"></i> Tambah Kos
    </a>
</div>

<?php if ($pesan == 'tambah'): ?>
    <div class="alert alert-ok">Data kos berhasil ditambahkan.</div>
<?php endif; ?>

<?php if ($pesan == 'edit'): ?>
    <div class="alert alert-ok">Data kos berhasil diperbarui.</div>
<?php endif; ?>

<?php if ($pesan == 'hapus'): ?>
    <div class="alert alert-ok">Data kos berhasil dihapus.</div>
<?php endif; ?>

<form method="get" class="cari">
    <input type="text" name="cari"
        value="<?= htmlspecialchars($cari) ?>"
        placeholder="Cari nama kamar atau fasilitas">

    <button class="btn btn-utama">Cari</button>
</form>

<div class="tabel-bungkus">
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Gambar</th>
            <th>Nama Kos</th>
            <th>Harga</th>
            <th>Fasilitas</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
    <?php $no = 1; while ($k = mysqli_fetch_assoc($data)): ?>
        <tr>
            <td><?= $no++ ?></td>

            <td>
                <?php if ($k['gambar']): ?>
                    <img class="thumb"
                        src="uploads/<?= htmlspecialchars($k['gambar']) ?>"
                        alt="">
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>

            <td><?= htmlspecialchars($k['nama_kos']) ?></td>

            <td><?= rupiah($k['harga']) ?></td>

            <td class="teks-kiri">
                <?= nl2br(htmlspecialchars($k['fasilitas'] ?? '-')) ?>
            </td>

            <td>
                <span class="badge <?= strtolower($k['status']) ?>">
                    <?= htmlspecialchars($k['status']) ?>
                </span>
            </td>

            <td class="aksi">

                <!-- TOMBOL EDIT -->
                <a href="form_kos.php?id=<?= $k['id'] ?>"
                    class="ikon-aksi edit" title="Edit">
                    <i class="fa-solid fa-pen"></i>
                </a>

                <!-- TOMBOL HAPUS -->
                <form method="post"
                    action="kelola_kos.php"
                    onsubmit="return confirm('Hapus data kos ini?')">

                    <input type="hidden" name="hapus"
                        value="<?= $k['id'] ?>">

                    <button type="submit"
                        class="ikon-aksi hapus" title="Hapus">
                        <i class="fa-regular fa-trash-can"></i>
                    </button>

                </form>

            </td>
        </tr>
    <?php endwhile; ?>

    <?php if (mysqli_num_rows($data) == 0): ?>
        <tr>
            <td colspan="7" class="kosong">
                Data tidak ditemukan.
            </td>
        </tr>
    <?php endif; ?>

    </tbody>
</table>
</div>

<?php include 'include/footer.php'; ?>
