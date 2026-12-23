
<?php
$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);

$halaman = $id > 0 ? 'kelola' : 'tambah';
$judul = $id > 0 ? 'Edit Kos' : 'Tambah Kamar';

include 'include/header.php';
include 'include/upload.php';

$error = '';
$kos = [
    'nama_kos' => '',
    'harga' => '',
    'status' => 'Tersedia',
    'deskripsi' => '',
    'fasilitas' => '',
    'gambar' => ''
];

// Jika edit, ambil data kamar berdasarkan ID
if ($id > 0) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM kos WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $kos = mysqli_fetch_assoc($hasil);

    if (!$kos) {
        header("Location: kelola_kos.php");
        exit;
    }
}

// Proses simpan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_kos'] ?? '');
    $harga = (int) ($_POST['harga'] ?? 0);
    $status = $_POST['status'] ?? 'Tersedia';
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $fasilitas = trim($_POST['fasilitas'] ?? '');

    if ($nama === '' || $harga <= 0) {
        $error = "Nama kos dan harga wajib diisi dengan benar.";
    } elseif (!in_array($status, ['Tersedia', 'Terisi'])) {
        $error = "Status tidak valid.";
    } else {
        $gambarBaru = uploadGambar($_FILES['gambar'] ?? null);

        if ($gambarBaru === false) {
            $error = "Gambar harus JPG, PNG, atau WEBP dengan ukuran maksimal 2 MB.";
        } else {
            if ($id > 0) {
                // Proses edit kamar
                $gambar = $kos['gambar'];

                if ($gambarBaru) {
                    if ($gambar && file_exists("uploads/$gambar")) {
                        unlink("uploads/$gambar");
                    }
                    $gambar = $gambarBaru;
                }

                $stmt = mysqli_prepare($conn, "UPDATE kos SET nama_kos=?, harga=?, status=?, deskripsi=?, fasilitas=?, gambar=? WHERE id=?");
                mysqli_stmt_bind_param($stmt, "sissssi", $nama, $harga, $status, $deskripsi, $fasilitas, $gambar, $id);
                mysqli_stmt_execute($stmt);

                header("Location: kelola_kos.php?pesan=edit");
                exit;

            } else {
                // Proses tambah kamar
                $gambar = $gambarBaru;

                $stmt = mysqli_prepare($conn, "INSERT INTO kos (nama_kos, harga, status, deskripsi, fasilitas, gambar) VALUES (?, ?, ?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt, "sissss", $nama, $harga, $status, $deskripsi, $fasilitas, $gambar);
                mysqli_stmt_execute($stmt);

                header("Location: kelola_kos.php?pesan=tambah");
                exit;
            }
        }
    }

    // Menampilkan kembali data jika validasi gagal
    $kos = array_merge($kos, [
        'nama_kos' => $nama,
        'harga' => $harga,
        'status' => $status,
        'deskripsi' => $deskripsi,
        'fasilitas' => $fasilitas
    ]);
}
?>

<div class="judul-bar">
    <h2><?= $id > 0 ? 'Edit Kos' : 'Tambah Kamar' ?></h2>
</div>

<?php if ($error): ?>
    <div class="alert alert-error">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="form-kartu">

    <?php if ($id > 0): ?>
        <input type="hidden" name="id" value="<?= $id ?>">
    <?php endif; ?>

    <label>Nama Kos
        <input type="text" name="nama_kos"
            value="<?= htmlspecialchars($kos['nama_kos']) ?>"
            placeholder="Contoh: Kamar 5" required>
    </label>

    <label>Harga per bulan (Rp)
        <input type="number" name="harga"
            value="<?= htmlspecialchars((string)$kos['harga']) ?>"
            placeholder="750000" min="1" required>
    </label>

    <label>Status
        <select name="status">
            <option value="Tersedia" <?= $kos['status'] == 'Tersedia' ? 'selected' : '' ?>>Tersedia</option>
            <option value="Terisi" <?= $kos['status'] == 'Terisi' ? 'selected' : '' ?>>Terisi</option>
        </select>
    </label>

    <label>Deskripsi
        <textarea name="deskripsi" rows="3"><?= htmlspecialchars($kos['deskripsi'] ?? '') ?></textarea>
    </label>

    <label>Fasilitas
        <textarea name="fasilitas" rows="3"
            placeholder="Contoh: Kasur, lemari, kamar mandi dalam, WiFi"><?= htmlspecialchars($kos['fasilitas'] ?? '') ?></textarea>
    </label>

    <label>Gambar
        <?php if (!empty($kos['gambar'])): ?>
            <img class="thumb besar"
                src="uploads/<?= htmlspecialchars($kos['gambar']) ?>"
                alt="Gambar kamar">
        <?php endif; ?>

        <input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp">

        <?php if ($id > 0): ?>
            <small>Kosongkan jika tidak ingin mengganti gambar.</small>
        <?php else: ?>
            <small>Gambar bersifat opsional.</small>
        <?php endif; ?>
    </label>

    <div class="tombol-form">
        <a href="kelola_kos.php" class="btn btn-abu">Batal</a>
        <button type="submit" class="btn btn-utama">
            <?= $id > 0 ? 'Simpan Perubahan' : 'Simpan Kos' ?>
        </button>
    </div>

</form>

<?php include 'include/footer.php'; ?>
