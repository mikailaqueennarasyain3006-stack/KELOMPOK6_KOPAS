
<?php
include "koneksi.php";

$query = mysqli_query($conn, "SELECT * FROM pengumuman LIMIT 1");
$pengumuman = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Kos - Kos Buk Yen</title>
    <link rel="stylesheet" href="navbar.css?v=1">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: "Segoe UI", sans-serif;
            background: #F5FBFA;
            color: #2C3E50;
        }

        .navbar {
           width: 100%;
            height: 66px;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 3%;
            box-shadow: 0 2px 10px rgba(50, 40, 100, .05);
        }

        .brand {
            color: #21618C;
            font-size: 22px;
            font-weight: bold;
            text-decoration: none;
        }

        .menu {
            display: flex;
            gap: 25px;
        }

        .menu a {
            text-decoration: none;
            color: #34495E;
            font-weight: 500;
        }

        .menu a:hover,
        .menu a.active {
            color: #287FA9;
        }

        .container {
            max-width: 1100px;
            margin: 45px auto;
            padding: 0 25px;
        }

        .heading {
            text-align: center;
            margin-bottom: 30px;
        }

        .heading h1 {
            color: #21618C;
            margin-bottom: 10px;
        }

        .heading p {
            color: #718096;
        }

        .pengumuman {
            background: white;
            border-radius: 15px;
            padding: 30px;
            border-left: 6px solid #329BD0;
            box-shadow: 0 5px 20px rgba(0,0,0,0.06);
        }

        .label {
            display: inline-block;
            background: #E0F3FA;
            color: #176B8F;
            padding: 7px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 18px;
        }

        .pengumuman h2 {
            color: #21618C;
            margin-bottom: 18px;
        }

        .isi {
            line-height: 2;
            font-size: 15px;
            white-space: normal;
        }

        .kosong {
            color: #718096;
            text-align: center;
            padding: 25px;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #718096;
            margin-top: 50px;
        }

        @media (max-width: 650px) {
            .navbar {
                flex-direction: column;
                gap: 15px;
            }

            .menu {
                flex-wrap: wrap;
                justify-content: center;
                gap: 15px;
            }
        }
    </style>
</head>

<body>

<header class="navbar">

    <a href="index.php" class="brand">
        <span class="brand-icon">⌂</span>
        Kos Buk Yen
    </a>

    <nav class="menu">
        <a href="index.php">Beranda</a>
        <a href="informasi_kos.php" class="active">Informasi Kos</a>
        <a href="testimoni/testimoni.php">Testimoni</a>
        <a href="login/login.php">Login</a>
    </nav>

    <div class="nav-right">

        <form action="index.php#kos-tersedia" method="get" class="nav-search">
            <span>⌕</span>
            <input type="text" name="cari" placeholder="Cari kos..."
                   value="<?= htmlspecialchars($_GET['cari'] ?? '') ?>">
        </form>

        <div class="profile-icon">●</div>

    </div>

</header>

<div class="container">

    <div class="heading">
        <h1>Informasi Kos Buk Yen</h1>
        <p>Informasi dan ketentuan bagi calon penyewa Kos Buk Yen.</p>
    </div>

    <?php if ($pengumuman): ?>

        <div class="pengumuman">

            <div class="label">📢 PENGUMUMAN PENTING</div>

            <h2>
                <?= htmlspecialchars($pengumuman['judul']) ?>
            </h2>

            <div class="isi">
                <?= nl2br(htmlspecialchars($pengumuman['isi'])) ?>
            </div>

        </div>

    <?php else: ?>

        <div class="pengumuman kosong">
            Belum ada pengumuman dari pengelola Kos Buk Yen.
        </div>

    <?php endif; ?>

</div>

<footer>
    &copy; <?= date('Y') ?> Kos Buk Yen. All Rights Reserved.
</footer>

</body>
</html>
