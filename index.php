<?php
// Data kamar sementara. Nantinya dapat diganti dengan data dari database MySQL.
$daftar_kos = [
    [
        "nama" => "Kamar 1",
        "harga" => "5.000.000   ",
        "foto" => "images/kamar1.jpeg",
        "status" => "Tersedia"
    ],
    [
        "nama" => "Kamar 2",
        "harga" => "5.000.000",
        "foto" => "images/kamar2.jpeg",
        "status" => "Tersedia"
    ],
    [
        "nama" => "Kamar 3",
        "harga" => "5.000.000",
        "foto" => "images/kamar3.jpeg",
        "status" => "Tersedia"
    ],
    [
        "nama" => "Kamar 4",
        "harga" => "5.000.000",
        "foto" => "images/kamar4.jpeg",
        "status" => "Tersedia"
    ]
];

$cari = isset($_GET['cari']) ? trim($_GET['cari']) : '';
$hasil_kos = $daftar_kos;

if ($cari !== '') {
    $hasil_kos = array_filter($daftar_kos, function ($item) use ($cari) {
        return stripos($item['nama'], $cari) !== false
            || stripos($item['status'], $cari) !== false
            || stripos($item['harga'], $cari) !== false;
    });
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda | Kos Buk Yen</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <!-- NAVBAR -->
        <header class="navbar">
            <a href="index.php" class="logo">
                <span class="logo-icon">⌂</span>
                <span>Kos Buk Yen</span>
            </a>

            <nav class="menu">
                <a href="index.php" class="active">Beranda</a>
                <a href="informasi_kos.php">Informasi Kos</a>
                <a href="testimoni.php">Testimoni</a>
                <a href="login.php">Login</a>
            </nav>

            <form class="search-top" action="index.php#kos-tersedia" method="GET">
                <span>⌕</span>
                <input type="text" name="cari" value="<?= htmlspecialchars($cari); ?>" placeholder="Cari kos...">
            </form>

            <a href="login.php" class="profile-icon" aria-label="Login">●</a>
        </header>

        <!-- BANNER BERANDA -->
        
<!-- BANNER BERANDA -->
<section class="hero">

    <div class="hero-content">
        <h1>Temukan Kos Impianmu<br>di Kos Buk Yen</h1>

        <p>
            Kos nyaman, aman, dan strategis dengan fasilitas lengkap untuk kebutuhanmu.
        </p>

        <form class="search-main" action="index.php#kos-tersedia" method="GET">
            <span>⌕</span>
            <input type="text" name="cari" value="<?= htmlspecialchars($cari); ?>"
                placeholder="Cari lokasi atau nama kos...">
            <button type="submit">Cari</button>
        </form>
        <p id="pesan-cari"></p>
    </div>



<div class="hero-image">
    <svg viewBox="0 0 550 350" width="100%">
        <!-- Atap -->
        <path d="M100 150 L275 35 L450 150"
              fill="none" stroke="#5545A5"
              stroke-width="12" stroke-linecap="round"/>

        <!-- Dinding rumah -->
        <path d="M125 140 L275 55 L425 140
                 V285 H125 Z"
              fill="white" stroke="#5545A5"
              stroke-width="8"/>

        <!-- Jendela kiri -->
        <rect x="165" y="165" width="60" height="65"
              fill="#B8D9F5" stroke="#5545A5"
              stroke-width="6" rx="4"/>
        <path d="M195 165 V230 M165 198 H225"
              stroke="#5545A5" stroke-width="5"/>

        <!-- Jendela kanan -->
        <rect x="325" y="165" width="60" height="65"
              fill="#B8D9F5" stroke="#5545A5"
              stroke-width="6" rx="4"/>
        <path d="M355 165 V230 M325 198 H385"
              stroke="#5545A5" stroke-width="5"/>

        <!-- Pintu -->
        <rect x="245" y="185" width="60" height="100"
              fill="#EABD7C" stroke="#5545A5"
              stroke-width="5" rx="4"/>
        <circle cx="290" cy="240" r="5"
                fill="#5545A5"/>

        <!-- Cerobong -->
        <rect x="355" y="55" width="30" height="65"
              fill="#B6A7ED" stroke="#5545A5"
              stroke-width="5"/>

        <!-- Dasar rumah -->
        <path d="M70 295 H480"
              stroke="#5545A5" stroke-width="6"
              stroke-linecap="round"/>

        <!-- Hiasan hati -->
        <path d="M450 65 C425 35 390 65 450 110
                 C510 65 475 35 450 65"
              fill="none" stroke="#8A79D9"
              stroke-width="5"/>
    </svg>
</div>


</section>


        <!-- DAFTAR KOS -->
        <section class="kos-section" id="kos-tersedia">
            <div class="section-heading">
                <h2>Kos Tersedia</h2>
                <a href="informasi_kos.php" class="lihat-semua">Lihat Semua &rarr;</a>
            </div>

            <div class="kos-grid">
                <?php if (!empty($hasil_kos)) : ?>
                    <?php foreach ($hasil_kos as $kos) : ?>
                        <article class="kos-card">
                            <div class="kos-photo">
                                <img src="<?= htmlspecialchars($kos['foto']); ?>" alt="<?= htmlspecialchars($kos['nama']); ?>">
                                <span class="status"><?= htmlspecialchars($kos['status']); ?></span>
                            </div>

                            <div class="kos-info">
                                <h3><?= htmlspecialchars($kos['nama']); ?></h3>
                                <p class="harga">Rp <?= htmlspecialchars($kos['harga']); ?> <span>/bulan</span></p>

                                <p class="fasilitas"><span>▣</span> 1 Ranjang</p>
                                <p class="fasilitas"><span>♨</span> Kamar Mandi Dalam</p>

                                <a href="detail_kos.php" class="btn-detail">Lihat Detail</a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php else : ?>
                    <p>Kos dengan kata kunci "<?= htmlspecialchars($cari); ?>" tidak ditemukan.</p>
                <?php endif; ?>
            </div>
        </section>

        <footer>
            <p>© <?= date("Y"); ?> Kos Buk Yen. Temukan tempat tinggal nyamanmu.</p>
        </footer>
    </div>
    <script src="js/beranda.js"></script>
</body>
</html>