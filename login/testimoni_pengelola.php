<?php
$halaman = 'testimoni';
$judul   = 'Testimoni';
include 'include/header.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['hapus'])) {
        $id = (int) $_POST['hapus'];
        $stmt = mysqli_prepare($conn, "DELETE FROM testimoni WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        header("Location: testimoni.php");
        exit;
    }

    $nama   = trim($_POST['nama'] ?? '');
    $isi    = trim($_POST['isi'] ?? '');
    $rating = max(1, min(5, (int) ($_POST['rating'] ?? 5)));

    if ($nama === '' || $isi === '') {
        $error = "Nama dan isi testimoni wajib diisi.";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO testimoni (nama, isi, rating) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssi", $nama, $isi, $rating);
        mysqli_stmt_execute($stmt);
        header("Location: testimoni.php");
        exit;
    }
}

$data = mysqli_query($conn, "SELECT * FROM testimoni ORDER BY created_at DESC");
?>

<div class="judul-bar"><h2>Testimoni</h2></div>

<?php if ($error): ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>

<form method="post" class="form-kartu">
    <label>Nama
        <input type="text" name="nama" placeholder="Nama penghuni" required>
    </label>
    <label>Isi testimoni
        <textarea name="isi" rows="3" required></textarea>
    </label>
    <label>Rating
        <select name="rating">
            <?php for ($i = 5; $i >= 1; $i--): ?>
                <option value="<?= $i ?>"><?= $i ?> bintang</option>
            <?php endfor; ?>
        </select>
    </label>
    <div class="tombol-form"><button class="btn btn-utama">Simpan testimoni</button></div>
</form>

<div class="daftar-testimoni">
<?php while ($t = mysqli_fetch_assoc($data)): ?>
    <div class="kartu testimoni">
        <div>
            <strong><?= htmlspecialchars($t['nama']) ?></strong>
            <span class="bintang"><?= str_repeat('★', (int) $t['rating']) . str_repeat('☆', 5 - (int) $t['rating']) ?></span>
            <p><?= nl2br(htmlspecialchars($t['isi'])) ?></p>
            <small><?= date('d M Y', strtotime($t['created_at'])) ?></small>
        </div>
        <form method="post" onsubmit="return confirm('Hapus testimoni ini?')">
            <input type="hidden" name="hapus" value="<?= $t['id'] ?>">
            <button class="ikon-aksi hapus" title="Hapus"><i class="fa-regular fa-trash-can"></i></button>
        </form>
    </div>
<?php endwhile; ?>
</div>

<?php include 'includes/footer.php'; ?>
