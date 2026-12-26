
<?php
$halaman = 'transaksi';
$judul = 'Kelola Data Transaksi';

include "../login/include/header.php";

// Ambil data pemesanan untuk pilihan transaksi
$query_pemesanan = mysqli_query($conn, "
    SELECT
        p.id,
        py.id AS penyewa_id,
        py.nama_penyewa,
        k.nama_kos
    FROM pemesanan p
    JOIN penyewa py ON p.penyewa_id = py.id
    JOIN kos k ON p.kos_id = k.id
    WHERE p.status = 'Diterima'
    ORDER BY p.id DESC
");

// Ambil semua transaksi
$query = mysqli_query($conn, "
    SELECT
        t.*,
        py.nama_penyewa,
        k.nama_kos
    FROM transaksi t
    LEFT JOIN penyewa py ON t.penyewa_id = py.id
    LEFT JOIN pemesanan p ON t.pemesanan_id = p.id
    LEFT JOIN kos k ON p.kos_id = k.id
    ORDER BY t.id DESC
");

$edit = null;

// Ambil data jika tombol edit diklik
if (isset($_GET['edit'])) {
    $id_edit = (int) $_GET['edit'];

    $stmt = mysqli_prepare($conn, "
        SELECT * FROM transaksi WHERE id = ?
    ");
    mysqli_stmt_bind_param($stmt, "i", $id_edit);
    mysqli_stmt_execute($stmt);

    $edit = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}
?>

<link rel="stylesheet" href="style-transaksi.css?v=1">

<div class="judul-halaman">
    <h2>Kelola Data Transaksi</h2>
    <p>Kelola dan periksa pembayaran penyewa Kos Buk Yen.</p>
</div>

<?php if (($_GET['pesan'] ?? '') == 'berhasil'): ?>
    <div class="alert-transaksi">
        Data transaksi berhasil disimpan.
    </div>
<?php endif; ?>

<?php if (($_GET['pesan'] ?? '') == 'hapus'): ?>
    <div class="alert-transaksi">
        Data transaksi berhasil dihapus.
    </div>
<?php endif; ?>

<?php if (($_GET['pesan'] ?? '') == 'gagal'): ?>
    <div class="alert-transaksi alert-error">
        Data transaksi gagal diproses. Periksa kembali datanya.
    </div>
<?php endif; ?>

<!-- FORM TAMBAH / EDIT -->
<div class="kartu-transaksi">

    <h3>
        <?= $edit ? 'Edit Data Transaksi' : 'Tambah Data Transaksi' ?>
    </h3>

    <form action="proses.php" method="POST">

        <?php if ($edit): ?>
            <input type="hidden" name="id" value="<?= $edit['id'] ?>">
        <?php endif; ?>

        <div class="form-grid">

            <div class="form-group">
                <label>Data Pemesanan</label>

                <select name="pemesanan_id" id="pemesanan_id"
                    required onchange="pilihPenyewa()">

                    <option value="">Pilih Pemesanan</option>

                    <?php
                    mysqli_data_seek($query_pemesanan, 0);
                    while ($p = mysqli_fetch_assoc($query_pemesanan)):
                    ?>

                        <option
                            value="<?= $p['id'] ?>"
                            data-penyewa="<?= $p['penyewa_id'] ?>"
                            <?= ($edit && $edit['pemesanan_id'] == $p['id']) ? 'selected' : '' ?>
                        >
                            <?= htmlspecialchars($p['nama_penyewa']) ?>
                            - <?= htmlspecialchars($p['nama_kos']) ?>
                        </option>

                    <?php endwhile; ?>

                </select>

                <input type="hidden" name="penyewa_id"
                    id="penyewa_id"
                    value="<?= htmlspecialchars($edit['penyewa_id'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label>Jumlah Pembayaran (Rp)</label>

                <input type="number"
                    name="jumlah"
                    min="1"
                    step="1"
                    placeholder="Masukkan jumlah pembayaran"
                    value="<?= htmlspecialchars($edit['jumlah'] ?? '') ?>"
                    required>
            </div>

            <div class="form-group">
                <label>Tanggal Pembayaran</label>

                <input type="date"
                    name="tanggal_bayar"
                    value="<?= htmlspecialchars($edit['tanggal_bayar'] ?? date('Y-m-d')) ?>"
                    required>
            </div>

            <div class="form-group">
                <label>Metode Pembayaran</label>

                <select name="metode_pembayaran" required>
                    <option value="">Pilih Metode</option>

                    <option value="Tunai"
                        <?= ($edit['metode_pembayaran'] ?? '') == 'Tunai' ? 'selected' : '' ?>>
                        Tunai
                    </option>

                    <option value="Transfer Bank"
                        <?= ($edit['metode_pembayaran'] ?? '') == 'Transfer Bank' ? 'selected' : '' ?>>
                        Transfer Bank
                    </option>

                    <option value="E-Wallet"
                        <?= ($edit['metode_pembayaran'] ?? '') == 'E-Wallet' ? 'selected' : '' ?>>
                        E-Wallet
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label>Status Pembayaran</label>

                <select name="status" required>
                    <option value="Belum Bayar"
                        <?= ($edit['status'] ?? 'Belum Bayar') == 'Belum Bayar' ? 'selected' : '' ?>>
                        Belum Bayar
                    </option>

                    <option value="Lunas"
                        <?= ($edit['status'] ?? '') == 'Lunas' ? 'selected' : '' ?>>
                        Lunas
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label>Keterangan</label>

                <input type="text"
                    name="keterangan"
                    placeholder="Masukkan keterangan pembayaran"
                    value="<?= htmlspecialchars($edit['keterangan'] ?? '') ?>">
            </div>

        </div>

        <div class="tombol-form">

            <button type="submit" name="simpan" class="btn-simpan">
                <i class="fa-solid fa-floppy-disk"></i>
                <?= $edit ? 'Simpan Perubahan' : 'Tambah Transaksi' ?>
            </button>

            <?php if ($edit): ?>
                <a href="index.php" class="btn-batal">Batal</a>
            <?php endif; ?>

        </div>

    </form>
</div>

<!-- TABEL TRANSAKSI -->
<div class="tabel-transaksi">

    <h3>Daftar Data Transaksi</h3>

    <div class="table-responsive">

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Penyewa</th>
                    <th>Nama Kamar</th>
                    <th>Jumlah Bayar</th>
                    <th>Tanggal Bayar</th>
                    <th>Metode</th>
                    <th>Status</th>
                    <th>Keterangan</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php $no = 1; ?>

                <?php while ($t = mysqli_fetch_assoc($query)): ?>

                    <tr>
                        <td><?= $no++ ?></td>

                        <td>
                            <?= htmlspecialchars($t['nama_penyewa'] ?? '-') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($t['nama_kos'] ?? '-') ?>
                        </td>

                        <td>
                            <?= rupiah($t['jumlah']) ?>
                        </td>

                        <td>
                            <?= date('d-m-Y', strtotime($t['tanggal_bayar'])) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($t['metode_pembayaran']) ?>
                        </td>

                        <td>
                            <span class="status-transaksi <?= $t['status'] == 'Lunas' ? 'lunas' : 'belum' ?>">
                                <?= htmlspecialchars($t['status']) ?>
                            </span>
                        </td>

                        <td>
                            <?= htmlspecialchars($t['keterangan'] ?? '-') ?>
                        </td>

                        <td class="aksi-transaksi">

                            <a href="index.php?edit=<?= $t['id'] ?>"
                               class="btn-edit" title="Edit">
                                <i class="fa-solid fa-pen"></i>
                            </a>

                            <form action="proses.php" method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">

                                <input type="hidden" name="hapus"
                                    value="<?= $t['id'] ?>">

                                <button type="submit" class="btn-hapus"
                                    title="Hapus">
                                    <i class="fa-solid fa-trash"></i>
                                </button>

                            </form>

                        </td>
                    </tr>

                <?php endwhile; ?>

                <?php if (mysqli_num_rows($query) == 0): ?>
                    <tr>
                        <td colspan="9" class="data-kosong">
                            Belum ada data transaksi.
                        </td>
                    </tr>
                <?php endif; ?>

            </tbody>
        </table>

    </div>
</div>

<script>
function pilihPenyewa() {
    const pilihan = document.getElementById('pemesanan_id');
    const selected = pilihan.options[pilihan.selectedIndex];

    document.getElementById('penyewa_id').value =
        selected.dataset.penyewa || '';
}

// Mengisi penyewa otomatis ketika halaman edit dibuka
pilihPenyewa();
</script>

<?php include "../login/include/footer.php"; ?>
