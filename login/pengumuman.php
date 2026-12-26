
<?php
ob_start();

session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

require_once "../koneksi.php";

// PROSES SIMPAN PENGUMUMAN
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan'])) {

    $judul = trim($_POST['judul'] ?? '');
    $isi = trim($_POST['isi'] ?? '');

    if ($judul === '' || $isi === '') {
        header("Location: pengumuman.php?pesan=kosong");
        exit;
    }

    // Periksa apakah pengumuman sudah tersedia
    $cek = mysqli_query($conn, "SELECT * FROM pengumuman LIMIT 1");

    if (mysqli_num_rows($cek) > 0) {

        // Perbarui pengumuman
        $stmt = mysqli_prepare(
            $conn,
            "UPDATE pengumuman SET judul = ?, isi = ? LIMIT 1"
        );

        mysqli_stmt_bind_param($stmt, "ss", $judul, $isi);

    } else {

        // Tambahkan pengumuman baru
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO pengumuman (judul, isi) VALUES (?, ?)"
        );

        mysqli_stmt_bind_param($stmt, "ss", $judul, $isi);
    }

    mysqli_stmt_execute($stmt);

    header("Location: pengumuman.php?pesan=berhasil");
    exit;
}

// AMBIL DATA PENGUMUMAN
$query = mysqli_query($conn, "SELECT * FROM pengumuman LIMIT 1");
$pengumuman = mysqli_fetch_assoc($query);

$halaman = 'pengumuman';
$judul = 'Kelola Pengumuman';

include 'include/header.php';
?>

<style>
    .judul-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .judul-bar h2 {
        color: #21618C;
    }

    .form-pengumuman {
        background: white;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        max-width: 900px;
    }

    .form-group {
        margin-bottom: 22px;
    }

    .form-group label {
        display: block;
        margin-bottom: 9px;
        font-weight: bold;
        color: #34495E;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 13px;
        border: 1px solid #d5e1e8;
        border-radius: 8px;
        font-family: Arial, sans-serif;
        font-size: 14px;
    }

    .form-group textarea {
        min-height: 250px;
        resize: vertical;
        line-height: 1.7;
    }

    .btn-simpan {
        background: #329BD0;
        color: white;
        border: none;
        padding: 13px 25px;
        border-radius: 8px;
        font-weight: bold;
        cursor: pointer;
    }

    .btn-simpan:hover {
        background: #21618C;
    }

    .alert-pesan {
        padding: 14px;
        border-radius: 8px;
        margin-bottom: 20px;
        background: #E0F3FA;
        color: #176B8F;
    }

    .petunjuk {
        color: #718096;
        font-size: 13px;
        margin-bottom: 20px;
        line-height: 1.6;
    }
</style>

<div class="judul-bar">
    <h2>Kelola Pengumuman</h2>
</div>

<?php if (($_GET['pesan'] ?? '') == 'berhasil'): ?>
    <div class="alert-pesan">
        Pengumuman berhasil disimpan!
    </div>
<?php endif; ?>

<?php if (($_GET['pesan'] ?? '') == 'kosong'): ?>
    <div class="alert-pesan">
        Judul dan isi pengumuman tidak boleh kosong.
    </div>
<?php endif; ?>

<div class="form-pengumuman">

    <h3 style="color:#21618C; margin-bottom:10px;">
        Edit Informasi Pengumuman
    </h3>

    <p class="petunjuk">
        Silakan ubah judul dan isi pengumuman.
        Pengumuman yang disimpan akan ditampilkan pada halaman
        Informasi Kos untuk calon penyewa.
    </p>

    <form method="POST">

        <div class="form-group">
            <label>Judul Pengumuman</label>

            <input
                type="text"
                name="judul"
                value="<?= htmlspecialchars($pengumuman['judul'] ?? '') ?>"
                placeholder="Masukkan judul pengumuman"
                required
            >
        </div>

        <div class="form-group">
            <label>Isi Pengumuman</label>

            <textarea
                name="isi"
                placeholder="Masukkan isi pengumuman"
                required
            ><?= htmlspecialchars($pengumuman['isi'] ?? '') ?></textarea>
        </div>

        <button type="submit" name="simpan" class="btn-simpan">
            <i class="fa-solid fa-floppy-disk"></i>
            Simpan Pengumuman
        </button>

    </form>

</div>

<?php include 'include/footer.php'; ?>
