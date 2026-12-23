<?php
$daftar_kos = [
    [
        "id" => 1,
        "nama" => "Kamar 1",
        "harga" => "750.000",
        "harga_asli" => "937.500",
        "diskon" => "20%",
        "gambar" => "images/kamar1.jpeg",
        "fasilitas" => ["Kamar Mandi Dalam", "AC"]
    ],
    [
        "id" => 2,
        "nama" => "Kamar 2",
        "harga" => "750.000",
        "harga_asli" => "882.000",
        "diskon" => "15%",
        "gambar" => "images/kamar2.jpeg?v=2",
        "fasilitas" => ["Kamar Mandi Dalam", "WiFi"]
    ],
    [
        "id" => 3,
        "nama" => "Kamar 3",
        "harga" => "750.000",
        "harga_asli" => "833.000",
        "diskon" => "10%",
        "gambar" => "images/kamar3.jpeg",
        "fasilitas" => ["Kamar Mandi Dalam", "AC"]
    ],
    [
        "id" => 4,
        "nama" => "Kamar 4",
        "harga" => "750.000",
        "harga_asli" => "",
        "diskon" => "",
        "gambar" => "images/kamar4.jpeg",
        "fasilitas" => ["Kamar Mandi Dalam", "WiFi"]
    ],
    [
        "id" => 5,
        "nama" => "Kamar 5",
        "harga" => "800.000",
        "harga_asli" => "1.000.000",
        "diskon" => "20%",
        "gambar" => "images/kamar1.jpeg",
        "fasilitas" => ["Kamar Mandi Dalam", "AC", "WiFi"]
    ],
    [
        "id" => 6,
        "nama" => "Kamar 6",
        "harga" => "850.000",
        "harga_asli" => "",
        "diskon" => "",
        "gambar" => "images/kamar2.jpeg?v=2",
        "fasilitas" => ["Kamar Mandi Dalam", "WiFi"]
    ],
    [
        "id" => 7,
        "nama" => "Kamar 7",
        "harga" => "700.000",
        "harga_asli" => "777.778",
        "diskon" => "10%",
        "gambar" => "images/kamar3.jpeg",
        "fasilitas" => ["Kamar Mandi Dalam", "AC"]
    ],
    [
        "id" => 8,
        "nama" => "Kamar 8",
        "harga" => "900.000",
        "harga_asli" => "",
        "diskon" => "",
        "gambar" => "images/kamar4.jpeg",
        "fasilitas" => ["Kamar Mandi Dalam", "AC", "WiFi"]
    ]
];

$promo_kos = array_filter($daftar_kos, function ($kos) {
    return ($kos['diskon'] ?? '') !== '';
});
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Promo Spesial - Kos Buk Yen</title>
    <link rel="stylesheet" href="style-promo.css?v=6">
    <link rel="stylesheet" href="../navbar.css?v=1">

</head>
<body>

<?php include __DIR__ . '/../navbar.php'; ?>

<main class="container">
    <section class="promo-banner">
        <div class="promo-badge">% PROMO SPESIAL</div>
        <h1>Diskon Spesial Kos Buk Yen!</h1>
        <p>Sewa lebih lama, lebih hemat. Dapatkan potongan harga hingga <strong>20%</strong> untuk kamar pilihan berikut.</p>
    </section>

    <section class="promo-grid">
        <?php if (!empty($promo_kos)): ?>
            <?php foreach ($promo_kos as $row): ?>
                <?php
                    $gambar = $row['gambar'] ?? 'images/kamar1.jpeg';
                    if (!preg_match('#^(https?://|\.\./)#', $gambar)) {
                        $gambar = '../' . ltrim($gambar, '/');
                    }
                ?>
                <div class="promo-card">
                    <div class="promo-img-wrap">
                        <span class="badge-diskon">Diskon <?= htmlspecialchars($row['diskon']) ?></span>
                        <img src="<?= htmlspecialchars($gambar) ?>"
                             alt="<?= htmlspecialchars($row['nama']) ?>">
                    </div>
                    <div class="promo-body">
                        <h3><?= htmlspecialchars($row['nama']) ?></h3>
                        <?php if (!empty($row['harga_asli'])): ?>
                            <div class="old-price">Rp<?= htmlspecialchars($row['harga_asli']) ?>/bulan</div>
                        <?php endif; ?>
                        <div class="new-price">Rp<?= htmlspecialchars($row['harga']) ?> <small>/bulan</small></div>
                        <a href="../detail_kos/detail_kos.php?id=<?= urlencode((string)($row['id'] ?? '')) ?>" class="btn-detail">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="empty-msg">Belum ada kamar promo yang tersedia saat ini.</p>
        <?php endif; ?>
    </section>

    <section class="terms-box">
        <h2>Syarat &amp; Ketentuan Promo</h2>
        <ul>
            <li>Diskon <strong>15%</strong> berlaku untuk pembayaran sewa minimal <strong>3 bulan</strong>.</li>
            <li>Diskon <strong>20%</strong> berlaku untuk pembayaran sewa minimal <strong>6 bulan</strong>.</li>
            <li>Promo hanya berlaku untuk kamar yang bertanda diskon selama kuota masih tersedia.</li>
            <li>Pembayaran uang muka (DP) wajib dilakukan untuk mengunci harga promo.</li>
        </ul>
    </section>
</main>

</body>
</html>
