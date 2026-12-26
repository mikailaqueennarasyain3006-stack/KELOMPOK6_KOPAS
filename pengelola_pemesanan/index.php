<?php
$halaman = 'pemesanan';
$judul = 'Kelola Data Pemesanan';
include "../login/include/header.php";

if (!isset($conn) && isset($koneksi)) {
    $conn = $koneksi;
}

if (!isset($conn)) {
    die("Koneksi database tidak ditemukan. Periksa file koneksi.php");
}

// Ambil data penyewa
$data_penyewa = mysqli_query($conn, "SELECT * FROM penyewa ORDER BY nama_penyewa ASC");

// Ambil data kamar
$data_kos = mysqli_query($conn, "SELECT * FROM kos ORDER BY nama_kos ASC");

// Ambil data pemesanan
$data_pemesanan = mysqli_query($conn, "
    SELECT 
        p.*,
        py.nama_penyewa,
        py.no_hp,
        k.nama_kos,
        k.harga
    FROM pemesanan p
    LEFT JOIN penyewa py ON p.penyewa_id = py.id
    LEFT JOIN kos k ON p.kos_id = k.id
    ORDER BY p.id DESC
");

// Mode edit
$edit = false;
$data_edit = null;

if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];

    $query_edit = mysqli_query($conn, "
        SELECT * FROM pemesanan WHERE id = $id
    ");

    if ($query_edit && mysqli_num_rows($query_edit) > 0) {
        $edit = true;
        $data_edit = mysqli_fetch_assoc($query_edit);
    }
}

function tanggalIndo($tanggal) {
    if (!$tanggal) return "-";
    return date("d-m-Y", strtotime($tanggal));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Data Pemesanan - KosBukYen</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<!-- KONTEN -->
<div class="isi-pemesanan">
    <div class="header">
        <h2>Kelola Data Pemesanan</h2>
        <p>Kelola dan periksa permintaan pemesanan kamar kos.</p>
    </div>

    <?php if (isset($_GET['pesan'])): ?>
        <div class="alert">
            <?php
            if ($_GET['pesan'] == 'berhasil') echo "Data berhasil diproses!";
            elseif ($_GET['pesan'] == 'hapus') echo "Data pemesanan berhasil dihapus!";
            elseif ($_GET['pesan'] == 'gagal') echo "Terjadi kesalahan saat memproses data!";
            ?>
        </div>
    <?php endif; ?>

    <!-- FORM TAMBAH / EDIT -->
    <section class="form-card">

        <h3>
            <?= $edit ? 'Edit Data Pemesanan' : 'Tambah Data Pemesanan'; ?>
        </h3>

        <form action="proses.php" method="POST">

            <?php if ($edit): ?>
                <input type="hidden" name="id"
                       value="<?= $data_edit['id']; ?>">
                <input type="hidden" name="aksi" value="edit">
            <?php else: ?>
                <input type="hidden" name="aksi" value="tambah">
            <?php endif; ?>

            <div class="form-grid">

                <div class="form-group">
                    <label>Nama Penyewa</label>

                    <select name="penyewa_id" required>
                        <option value="">Pilih Penyewa</option>

                        <?php while ($py = mysqli_fetch_assoc($data_penyewa)): ?>
                            <option value="<?= $py['id']; ?>"
                                <?= ($edit && $data_edit['penyewa_id'] == $py['id']) ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($py['nama_penyewa']); ?>
                            </option>
                        <?php endwhile; ?>

                    </select>
                </div>

                <div class="form-group">
                    <label>Nama Kamar</label>

                    <select name="kos_id" required>
                        <option value="">Pilih Kamar</option>

                        <?php while ($k = mysqli_fetch_assoc($data_kos)): ?>
                            <option value="<?= $k['id']; ?>"
                                <?= ($edit && $data_edit['kos_id'] == $k['id']) ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($k['nama_kos']); ?>
                            </option>
                        <?php endwhile; ?>

                    </select>
                </div>

                <div class="form-group">
                    <label>Tanggal Pemesanan</label>
                    <input type="date" name="tanggal_pesan"
                        value="<?= $edit ? $data_edit['tanggal_pesan'] : date('Y-m-d'); ?>"
                        required>
                </div>

                <div class="form-group">
                    <label>Tanggal Masuk</label>
                    <input type="date" name="tanggal_masuk"
                        value="<?= $edit ? $data_edit['tanggal_masuk'] : ''; ?>"
                        required>
                </div>

                <div class="form-group">
                    <label>Durasi Sewa</label>
                    <select name="durasi" required>
                        <option value="">Pilih Durasi</option>
                        <option value="Per Bulan"
                            <?= ($edit && $data_edit['durasi'] == 'Per Bulan') ? 'selected' : ''; ?>>
                            Per Bulan
                        </option>
                        <option value="Per Tahun"
                            <?= ($edit && $data_edit['durasi'] == 'Per Tahun') ? 'selected' : ''; ?>>
                            Per Tahun
                        </option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Status Pemesanan</label>
                    <select name="status" required>
                        <?php
                        $status = $edit ? $data_edit['status'] : 'Menunggu';
                        ?>

                        <option value="Menunggu" <?= $status == 'Menunggu' ? 'selected' : ''; ?>>
                            Menunggu
                        </option>

                        <option value="Diterima" <?= $status == 'Diterima' ? 'selected' : ''; ?>>
                            Diterima
                        </option>

                        <option value="Ditolak" <?= $status == 'Ditolak' ? 'selected' : ''; ?>>
                            Ditolak
                        </option>
                    </select>
                </div>

                <div class="form-group full">
                    <label>Catatan</label>
                    <textarea name="catatan" rows="3"
                        placeholder="Masukkan catatan pemesanan"><?= $edit ? htmlspecialchars($data_edit['catatan'] ?? '') : ''; ?></textarea>
                </div>

            </div>

            <div class="form-button">
                <button type="submit" class="btn-primary">
                    <i class="fas fa-save"></i>
                    <?= $edit ? 'Simpan Perubahan' : 'Tambah Pemesanan'; ?>
                </button>

                <?php if ($edit): ?>
                    <a href="index.php" class="btn-cancel">Batal</a>
                <?php endif; ?>
            </div>

        </form>

    </section>

    <!-- TABEL PEMESANAN -->
    <section class="table-card">

        <h3>Daftar Data Pemesanan</h3>

        <div class="table-responsive">

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Penyewa</th>
                        <th>No. HP</th>
                        <th>Nama Kamar</th>
                        <th>Tanggal Pesan</th>
                        <th>Tanggal Masuk</th>
                        <th>Durasi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                <?php if ($data_pemesanan && mysqli_num_rows($data_pemesanan) > 0): ?>

                    <?php $no = 1; ?>

                    <?php while ($row = mysqli_fetch_assoc($data_pemesanan)): ?>

                        <tr>
                            <td><?= $no++; ?></td>

                            <td><?= htmlspecialchars($row['nama_penyewa'] ?? '-'); ?></td>

                            <td><?= htmlspecialchars($row['no_hp'] ?? '-'); ?></td>

                            <td><?= htmlspecialchars($row['nama_kos'] ?? '-'); ?></td>

                            <td><?= tanggalIndo($row['tanggal_pesan']); ?></td>

                            <td><?= tanggalIndo($row['tanggal_masuk']); ?></td>

                            <td><?= htmlspecialchars($row['durasi']); ?></td>

                            <td>
                                <span class="status <?= strtolower($row['status']); ?>">
                                    <?= htmlspecialchars($row['status']); ?>
                                </span>
                            </td>

                            <td class="aksi">

                                <a href="index.php?edit=<?= $row['id']; ?>"
                                   class="btn-edit" title="Edit">
                                    <i class="fas fa-pen"></i>
                                </a>

                                <a href="proses.php?hapus=<?= $row['id']; ?>"
                                   class="btn-delete"
                                   onclick="return confirm('Yakin ingin menghapus pemesanan ini?')"
                                   title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </a>

                            </td>
                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="9" class="empty">
                            Belum ada data pemesanan.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>
            </table>

        </div>
    </section>

</div>

</body>
</html>
<?php include "../login/include/footer.php"; ?>