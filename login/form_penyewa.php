
<?php
$halaman = 'penyewa';
$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);

$judul = $id > 0 ? 'Edit Data Penyewa' : 'Tambah Data Penyewa';

include 'include/header.php';

$error = '';
$nama_penyewa = '';
$no_hp = '';
$alamat = '';
$nama_kos = '';
$tanggal_masuk = '';

if ($id > 0 && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    $stmt = mysqli_prepare($conn, "SELECT * FROM penyewa WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_assoc($hasil);

    if (!$data) {
        header("Location: penyewa.php");
        exit;
    }

    $nama_penyewa = $data['nama_penyewa'];
    $no_hp = $data['no_hp'];
    $alamat = $data['alamat'];
    $nama_kos = $data['nama_kos'];
    $tanggal_masuk = $data['tanggal_masuk'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_penyewa = trim($_POST['nama_penyewa'] ?? '');
    $no_hp = trim($_POST['no_hp'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $nama_kos = trim($_POST['nama_kos'] ?? '');
    $tanggal_masuk = $_POST['tanggal_masuk'] ?? '';

    if (
        $nama_penyewa === '' ||
        $no_hp === '' ||
        $nama_kos === '' ||
        $tanggal_masuk === ''
    ) {
        $error = 'Nama, nomor HP, nama kamar, dan tanggal masuk wajib diisi.';
    } else {
        if ($id > 0) {
            $stmt = mysqli_prepare(
                $conn,
                "UPDATE penyewa SET nama_penyewa=?, no_hp=?, alamat=?, nama_kos=?, tanggal_masuk=? WHERE id=?"
            );
            mysqli_stmt_bind_param(
                $stmt,
                "sssssi",
                $nama_penyewa,
                $no_hp,
                $alamat,
                $nama_kos,
                $tanggal_masuk,
                $id
            );
        } else {
            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO penyewa (nama_penyewa, no_hp, alamat, nama_kos, tanggal_masuk) VALUES (?, ?, ?, ?, ?)"
            );
            mysqli_stmt_bind_param(
                $stmt,
                "sssss",
                $nama_penyewa,
                $no_hp,
                $alamat,
                $nama_kos,
                $tanggal_masuk
            );
        }

        if (mysqli_stmt_execute($stmt)) {
            header("Location: penyewa.php?pesan=simpan");
            exit;
        } else {
            $error = 'Data penyewa gagal disimpan.';
        }
    }
}
?>

<div class="judul-bar">
    <h2><?= $id > 0 ? 'Edit Data Penyewa' : 'Tambah Data Penyewa' ?></h2>
</div>

<?php if ($error !== ''): ?>
    <div class="alert alert-error">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<div class="form-kartu">
    <form method="post">
        <input type="hidden" name="id" value="<?= $id ?>">

        <label>Nama Penyewa</label>
        <input type="text" name="nama_penyewa"
               value="<?= htmlspecialchars($nama_penyewa) ?>"
               placeholder="Masukkan nama penyewa" required>

        <label>Nomor HP</label>
        <input type="text" name="no_hp"
               value="<?= htmlspecialchars($no_hp) ?>"
               placeholder="Masukkan nomor HP" required>

        <label>Alamat</label>
        <textarea name="alamat" rows="3"
                  placeholder="Masukkan alamat penyewa"><?= htmlspecialchars($alamat) ?></textarea>

        <label>Nama Kamar</label>
        <input type="text" name="nama_kos"
               value="<?= htmlspecialchars($nama_kos) ?>"
               placeholder="Contoh: Kamar 1" required>

        <label>Tanggal Masuk</label>
        <input type="date" name="tanggal_masuk"
               value="<?= htmlspecialchars($tanggal_masuk) ?>" required>

        <div class="tombol-form">
            <a href="penyewa.php" class="btn btn-abu">Batal</a>
            <button type="submit" class="btn btn-utama">
                Simpan Data
            </button>
        </div>
    </form>
</div>

<?php include 'include/footer.php'; ?>
