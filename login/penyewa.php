
<?php
$halaman = 'penyewa';
$judul = 'Kelola Data Penyewa';

include 'include/header.php';

// Proses hapus data penyewa
if (isset($_POST['hapus'])) {
    $id = (int) $_POST['id'];

    $stmt = mysqli_prepare($conn, "DELETE FROM penyewa WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    header("Location: penyewa.php?pesan=hapus");
    exit;
}

// Mengambil seluruh data penyewa
$query = mysqli_query($conn, "SELECT * FROM penyewa ORDER BY id DESC");

$pesan = $_GET['pesan'] ?? '';
?>

<div class="judul-bar">
    <h2>Kelola Data Penyewa</h2>
    <a href="form_penyewa.php" class="btn btn-utama">
        <i class="fa-solid fa-plus"></i> Tambah Penyewa
    </a>
</div>

<?php if ($pesan === 'hapus'): ?>
    <div class="alert alert-success">
        Data penyewa berhasil dihapus.
    </div>
<?php endif; ?>

<div class="form-kartu">
    <h3>Daftar Data Penyewa</h3>

    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Penyewa</th>
                    <th>No. HP</th>
                    <th>Alamat</th>
                    <th>Nama Kamar</th>
                    <th>Tanggal Masuk</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if (mysqli_num_rows($query) > 0): ?>
                    <?php $no = 1; ?>
                    <?php while ($p = mysqli_fetch_assoc($query)): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($p['nama_penyewa']) ?></td>
                            <td><?= htmlspecialchars($p['no_hp']) ?></td>
                            <td><?= htmlspecialchars($p['alamat'] ?? '') ?></td>
                            <td><?= htmlspecialchars($p['nama_kos']) ?></td>
                            <td><?= htmlspecialchars($p['tanggal_masuk']) ?></td>
                            <td>
                                <a href="form_penyewa.php?id=<?= $p['id'] ?>"
                                   class="ikon-aksi edit" title="Edit">
                                    <i class="fa-solid fa-pen"></i>
                                </a>

                                <form method="post"
                                      action="penyewa.php"
                                      style="display:inline;"
                                      onsubmit="return confirm('Yakin ingin menghapus data penyewa ini?')">
                                    <input type="hidden" name="id"
                                           value="<?= $p['id'] ?>">
                                    <button type="submit" name="hapus"
                                            class="ikon-aksi hapus"
                                            title="Hapus">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align:center;">
                            Belum ada data penyewa.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'include/footer.php'; ?>
