
<?php
session_start();
include "../koneksi.php";

// Ambil data pengumuman
$query = mysqli_query($conn, "SELECT * FROM pengumuman LIMIT 1");
$data = mysqli_fetch_assoc($query);

// Simpan perubahan
if (isset($_POST['simpan'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $isi = mysqli_real_escape_string($conn, $_POST['isi']);

    $id = $data['id'];

    $update = mysqli_query($conn, "
        UPDATE pengumuman
        SET judul = '$judul', isi = '$isi'
        WHERE id = '$id'
    ");

    if ($update) {
        echo "<script>
            alert('Pengumuman berhasil diperbarui!');
            window.location='pengumuman.php';
        </script>";
        exit;
    } else {
        echo "Gagal menyimpan pengumuman: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pengumuman - Kos Buk Yen</title>
    <link rel="stylesheet" href="css/style-login.css">
    <link rel="stylesheet"href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        .form-pengumuman {
            background: white;
            padding: 25px;
            border-radius: 12px;
            max-width: 850px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            display: grid;
            gap: 15px;
        }

        .form-pengumuman label {
            font-weight: 600;
        }

        .form-pengumuman input,
        .form-pengumuman textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 7px;
            font-family: inherit;
        }

        .form-pengumuman textarea {
            min-height: 180px;
            resize: vertical;
        }

        .btn-simpan {
            background: #329BD0;
            color: white;
            border: none;
            padding: 12px 22px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: 600;
            width: fit-content;
        }

        .btn-simpan:hover {
            background: #176B8F;
        }
    </style>
</head>

<body>

<div class="app">

    <?php
    $halaman = 'pengumuman';
    include "include/sidebar.php";
    ?>

    <div class="konten">

        <main>
            <div class="judul-bar">
                <h2>Kelola Pengumuman Kos</h2>
            </div>

            <p style="margin-bottom: 20px;">
                Ubah informasi dan ketentuan Kos Buk Yen di sini.
            </p>

            <div class="form-pengumuman">

                <form method="POST">

                    <label>Judul Pengumuman</label>

                    <input
                        type="text"
                        name="judul"
                        value="<?= htmlspecialchars($data['judul'] ?? '') ?>"
                        required
                    >

                    <label>Isi Pengumuman</label>

                    <textarea name="isi" required><?= htmlspecialchars($data['isi'] ?? '') ?></textarea>

                    <button type="submit" name="simpan" class="btn-simpan">
                        Simpan Perubahan
                    </button>

                </form>

            </div>
        </main>

    </div>

</div>

</body>
</html>

