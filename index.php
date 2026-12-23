<?php
$daftar_kos = [
    [
        "nama" => "Kamar 1",
        "harga" => "750.000",
        "harga_asli" => "937.500",
        "diskon" => "20%",
        "gambar" => "images/kamar1.jpeg",
        "fasilitas" => ["Kamar Mandi Dalam", "AC"]
    ],
    [
        "nama" => "Kamar 2",
        "harga" => "750.000",
        "harga_asli" => "882.000",
        "diskon" => "15%",
        "gambar" => "images/kamar2.jpeg?v=2",
        "fasilitas" => ["Kamar Mandi Dalam", "WiFi"]
    ],
    [
        "nama" => "Kamar 3",
        "harga" => "750.000",
        "harga_asli" => "833.000",
        "diskon" => "10%",
        "gambar" => "images/kamar3.jpeg",
        "fasilitas" => ["Kamar Mandi Dalam", "AC"]
    ],
    [
        "nama" => "Kamar 4",
        "harga" => "750.000",
        "harga_asli" => "",
        "diskon" => "",
        "gambar" => "images/kamar4.jpg",
        "fasilitas" => ["Kamar Mandi Dalam", "WiFi"]
    ],
    [
        "nama" => "Kamar 5",
        "harga" => "800.000",
        "harga_asli" => "1.000.000",
        "diskon" => "20%",
        "gambar" => "images/kamar1.jpeg",
        "fasilitas" => ["Kamar Mandi Dalam", "AC", "WiFi"]
    ],
    [
        "nama" => "Kamar 6",
        "harga" => "850.000",
        "harga_asli" => "",
        "diskon" => "",
        "gambar" => "images/kamar2.jpeg?v=2",
        "fasilitas" => ["Kamar Mandi Dalam", "WiFi"]
    ],
    [
        "nama" => "Kamar 7",
        "harga" => "700.000",
        "harga_asli" => "777.778",
        "diskon" => "10%",
        "gambar" => "images/kamar3.jpeg",
        "fasilitas" => ["Kamar Mandi Dalam", "AC"]
    ],
    [
        "nama" => "Kamar 8",
        "harga" => "900.000",
        "harga_asli" => "",
        "diskon" => "",
        "gambar" => "images/kamar4.jpg",
        "fasilitas" => ["Kamar Mandi Dalam", "AC", "WiFi"]
    ]
];

$cari = strtolower(trim($_GET['cari'] ?? ''));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - Kos Buk Yen</title>
    <link rel="stylesheet" href="style.css?v=23">
    <link rel="stylesheet" href="navbar.css?v=1">

</head>

<body>

<?php include __DIR__ . '/navbar.php'; ?>

<main class="container">

    <!-- BANNER DAN PROMO -->
    <div class="top-highlight">

        <!-- BANNER UTAMA -->
        <section class="hero">

            <div class="hero-content">

                <h1>
                    Temukan Kos Impianmu<br>
                    di Kos Buk Yen
                </h1>

                <p>
                    Kos nyaman, aman, dan strategis dengan fasilitas lengkap
                    untuk kebutuhanmu.
                </p>

                <form action="index.php#kos-tersedia" method="get"
                      class="hero-search">

                    <span>⌕</span>

                    <input type="text" name="cari"
                           placeholder="Cari kamar, lokasi, atau harga..."
                           value="<?= htmlspecialchars($_GET['cari'] ?? '') ?>">

                    <button type="submit">Cari</button>

                </form>

            </div>


            <!-- ILUSTRASI RUMAH -->
            <div class="hero-decoration">

                <div class="hero-caption">
                    Rumah kedua<br>
                    untuk cerita baru
                </div>

                <div class="sparkle sparkle-one">✧</div>
                <div class="sparkle sparkle-two">♡</div>

                <div class="house">

                    <div class="roof"></div>

                    <div class="house-body">

                        <div class="window window-left"></div>
                        <div class="window window-right"></div>
                        <div class="door"></div>

                    </div>

                    <div class="tree tree-left"><i></i></div>
                    <div class="tree tree-right"><i></i></div>

                    <div class="ground"></div>

                </div>

            </div>

        </section>


        <!-- PROMO DAN KEUNGGULAN -->
        <section class="benefit-row">

            <div class="promo-banner">

                <div class="promo-icon">%</div>

                <div class="promo-text">
                    <strong>Diskon Spesial!</strong>
                    <span>Sewa 3 bulan dapat potongan hingga 20%</span>
                </div>
                
                <a href="promo/promo.php" class="promo-button">
                    Lihat Promo →
                </a>

            </div>


            <div class="benefit">

                <div class="benefit-icon">✦</div>
                <span>Aman & Nyaman</span>

            </div>


            <div class="benefit">

                <div class="benefit-icon">⌁</div>
                <span>WiFi Gratis</span>

            </div>


            <div class="benefit">

                <div class="benefit-icon">◷</div>
                <span>Pelayanan 24 Jam</span>

            </div>

        </section>

    </div>


    <!-- DAFTAR KAMAR -->
    <section class="room-section" id="kos-tersedia">

        <div class="section-heading">

            <h2>Kos Tersedia</h2>

            <a href="informasi_kos.php">
                Lihat Semua →
            </a>

        </div>


        <!-- KAMAR SCROLL KE SAMPING -->
        <div class="room-grid">

            <?php
            $jumlah_ditemukan = 0;

            foreach ($daftar_kos as $nomor => $kos):

                $teks_kos = strtolower(
                    $kos['nama'] . ' ' . implode(' ', $kos['fasilitas'])
                );

                if ($cari !== '' && strpos($teks_kos, $cari) === false) {
                    continue;
                }

                $jumlah_ditemukan++;
            ?>

            <article class="room-card">

                <div class="room-image">

                    <img src="<?= htmlspecialchars($kos['gambar']) ?>"
                         alt="<?= htmlspecialchars($kos['nama']) ?>">

                    <?php if ($kos['diskon'] !== ''): ?>

                        <span class="discount">
                            Diskon <?= htmlspecialchars($kos['diskon']) ?>
                        </span>

                    <?php endif; ?>

                </div>


                <div class="room-content">

                    <h3><?= htmlspecialchars($kos['nama']) ?></h3>


                    <?php if ($kos['harga_asli'] !== ''): ?>

                        <p class="old-price">
                            Rp<?= htmlspecialchars($kos['harga_asli']) ?>/bulan
                        </p>

                    <?php else: ?>

                        <p class="old-price empty-price">
                            &nbsp;
                        </p>

                    <?php endif; ?>


                    <p class="room-price">

                        Rp<?= htmlspecialchars($kos['harga']) ?>

                        <small>/bulan</small>

                    </p>


                    <div class="room-facilities">

                        <?php foreach ($kos['fasilitas'] as $fasilitas): ?>

                            <span>

                                <?php
                                if ($fasilitas === "AC") {
                                    echo "❄";
                                } elseif ($fasilitas === "WiFi") {
                                    echo "⌁";
                                } else {
                                    echo "♧";
                                }
                                ?>

                                <?= htmlspecialchars($fasilitas) ?>

                            </span>

                        <?php endforeach; ?>

                    </div>


                    <a href="detail_kos/detail_kos.php?kamar=<?= $nomor ?>"
                       class="detail-button">
                        Lihat Detail
                    </a>

                </div>

            </article>

            <?php endforeach; ?>


            <?php if ($jumlah_ditemukan === 0): ?>

                <p class="no-result">
                    Kamar yang kamu cari tidak ditemukan.
                </p>

            <?php endif; ?>

        </div>

    </section>

</main>

</body>
</html>
