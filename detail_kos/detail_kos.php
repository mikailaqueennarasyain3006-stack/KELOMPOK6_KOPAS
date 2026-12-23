
<?php
include "../koneksi.php";

$v = time();

// DATA 8 KAMAR
$rooms = [
    1 => [
        'nama' => 'Kamar 1',
        'lantai' => 'lantai 1',
        'harga' => 750000,
        'tahunan' => 9000000
    ],
    2 => [
        'nama' => 'Kamar 2',
        'lantai' => 'lantai 1',
        'harga' => 750000,
        'tahunan' => 9000000
    ],
    3 => [
        'nama' => 'Kamar 3',
        'lantai' => 'lantai 1',
        'harga' => 750000,
        'tahunan' => 9000000
    ],
    4 => [
        'nama' => 'Kamar 4',
        'lantai' => 'lantai 1',
        'harga' => 750000,
        'tahunan' => 9000000
    ],
    5 => [
        'nama' => 'Kamar 5',
        'lantai' => 'lantai 2',
        'harga' => 750000,
        'tahunan' => 9000000
    ],
    6 => [
        'nama' => 'Kamar 6',
        'lantai' => 'lantai 2',
        'harga' => 750000,
        'tahunan' => 9000000
    ],
    7 => [
        'nama' => 'Kamar 7',
        'lantai' => 'lantai 2',
        'harga' => 750000,
        'tahunan' => 9000000
    ],
    8 => [
        'nama' => 'Kamar 8',
        'lantai' => 'lantai 2',
        'harga' => 750000,
        'tahunan' => 9000000
    ]
];

// MENGAMBIL NOMOR KAMAR DARI URL
$id = isset($_GET['kamar']) ? (int) $_GET['kamar'] : 1;

// MEMASTIKAN NOMOR KAMAR VALID
if (!isset($rooms[$id])) {
    $id = 1;
}

// DATA KAMAR YANG DIPILIH
$room = $rooms[$id];

// FOTO OTOMATIS BERDASARKAN NOMOR GANJIL / GENAP
if ($id % 2 == 0) {
    $fotoUtama = "../image_detail/kamar_genap.jpg";
} else {
    $fotoUtama = "../image_detail/kamar_ganjil.jpg";
}

// FOTO THUMBNAIL LAINNYA
$fotoMandi = "../image_detail/kamar_mandi.jpg";
$fotoTamu = "../image_detail/ruang_tamu.jpg";
$fotoDapur = "../image_detail/dapur.jpg";

// FORMAT HARGA
$hargaAwal = number_format($room['harga'], 0, ',', '.');

$hargaCoret = number_format(
    (int) round($room['harga'] / 0.8),
    0,
    ',',
    '.'
);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        Informasi <?= htmlspecialchars($room['nama']) ?> - Kos Buk Yen
    </title>

    <link rel="stylesheet"
          href="style-detail.css?v=<?= $v ?>">
</head>

<body>

<header class="navbar">

    <a href="../index.php" class="brand">
        <span class="brand-icon">⌂</span>
        Kos Buk Yen
    </a>

    <nav class="menu">
        <a href="../index.php">Beranda</a>
        <a href="../informasi_kos.php">Informasi Kos</a>
        <a href="../testimoni/testimoni.php">Testimoni</a>
        <a href="../login/login.php">Login</a>
    </nav>

    <div class="nav-right">

        <div class="search-box">
            <span>⌕</span>
            <input type="text"
                   id="searchRoom"
                   placeholder="Cari kos...">
        </div>

        <a href="../login/login.php" class="profile-icon">●</a>

    </div>

</header>


<main class="container">

    <!-- BREADCRUMB -->

    <div class="breadcrumb">

        <a href="../index.php">Beranda</a>

        <span>›</span>

        <a href="../informasi_kos.php">Informasi Kos</a>

        <span>›</span>

        <strong>
            <?= htmlspecialchars($room['nama']) ?>
        </strong>

    </div>


    <section class="detail-card">


        <!-- BAGIAN KIRI -->

        <div class="left-content">

            <div class="gallery">

                <!-- FOTO UTAMA -->

                <div class="main-image-box">

                    <img
                        src="<?= htmlspecialchars($fotoUtama) ?>?v=<?= $v ?>"
                        id="mainPhoto"
                        alt="<?= htmlspecialchars($room['nama']) ?>"
                        class="main-photo"
                    >

                </div>


                <!-- THUMBNAIL -->

                <div class="thumbnail-list">

                    <button
                        type="button"
                        class="thumbnail active"
                        data-image="<?= htmlspecialchars($fotoUtama) ?>?v=<?= $v ?>"
                    >
                        <img
                            src="<?= htmlspecialchars($fotoUtama) ?>?v=<?= $v ?>"
                            alt="Foto <?= htmlspecialchars($room['nama']) ?>"
                        >
                    </button>


                    <button
                        type="button"
                        class="thumbnail"
                        data-image="<?= htmlspecialchars($fotoMandi) ?>?v=<?= $v ?>"
                    >
                        <img
                            src="<?= htmlspecialchars($fotoMandi) ?>?v=<?= $v ?>"
                            alt="Kamar mandi"
                        >
                    </button>


                    <button
                        type="button"
                        class="thumbnail"
                        data-image="<?= htmlspecialchars($fotoTamu) ?>?v=<?= $v ?>"
                    >
                        <img
                            src="<?= htmlspecialchars($fotoTamu) ?>?v=<?= $v ?>"
                            alt="Ruang tamu"
                        >
                    </button>


                    <button
                        type="button"
                        class="thumbnail"
                        data-image="<?= htmlspecialchars($fotoDapur) ?>?v=<?= $v ?>"
                    >
                        <img
                            src="<?= htmlspecialchars($fotoDapur) ?>?v=<?= $v ?>"
                            alt="Dapur"
                        >
                    </button>

                </div>

            </div>


            <!-- FASILITAS -->

            <section class="facilities-section">

                <h2>Fasilitas</h2>

                <div class="facility-list">

                    <div class="facility-item">
                        <span>⌁</span>
                        <p>WiFi</p>
                    </div>

                    <div class="facility-item">
                        <span>❄</span>
                        <p>AC</p>
                    </div>

                    <div class="facility-item">
                        <span>♧</span>
                        <p>Kamar Mandi Dalam</p>
                    </div>

                    <div class="facility-item">
                        <span>▤</span>
                        <p>Meja Belajar</p>
                    </div>

                </div>

            </section>


            <!-- DESKRIPSI -->

            <section class="description">

                <h2>Deskripsi</h2>

                <p>
                    <?= htmlspecialchars($room['nama']) ?>
                    berada di
                    <?= htmlspecialchars($room['lantai']) ?>
                    dengan ukuran yang nyaman dan bersih.
                </p>

                <p>
                    Dilengkapi dengan kamar mandi dalam, AC, WiFi,
                    dan fasilitas lengkap lainnya.
                </p>

            </section>

        </div>


        <!-- BAGIAN KANAN -->

        <div class="right-content">

            <div class="room-heading">

                <h1>
                    <?= htmlspecialchars($room['nama']) ?>
                </h1>

                <span class="discount-badge">
                    Diskon 20%
                </span>

            </div>


            <!-- HARGA -->

            <div class="price-area">

                <div class="current-price" id="currentPrice">

                    Rp<?= $hargaAwal ?>

                    <small>/bulan</small>

                </div>

                <div class="old-price" id="oldPrice">
                    Rp<?= $hargaCoret ?>
                </div>

            </div>


            <!-- SPESIFIKASI KAMAR -->

            <ul class="room-specs">

                <li>
                    <span>▤</span>
                    1 Ranjang
                </li>

                <li>
                    <span>♧</span>
                    Kamar Mandi Dalam
                </li>

                <li>
                    <span>□</span>
                    AC, WiFi, dan Fasilitas Lengkap
                </li>

            </ul>


            <!-- PILIH DURASI SEWA -->

            <section class="booking-section">

                <h2>Pilih Jangka Waktu Sewa:</h2>

                <div class="duration-list">

                    <button
                        type="button"
                        class="duration-btn"
                        data-months="1"
                        data-discount="0"
                    >
                        1 Bulan
                    </button>


                    <button
                        type="button"
                        class="duration-btn active"
                        data-months="3"
                        data-discount="15"
                    >
                        3 Bulan
                        <small>(15% OFF)</small>
                    </button>


                    <button
                        type="button"
                        class="duration-btn"
                        data-months="6"
                        data-discount="20"
                    >
                        6 Bulan
                        <small>(20% OFF)</small>
                    </button>


                    <button
                        type="button"
                        class="duration-btn"
                        data-months="12"
                        data-discount="0"
                    >
                        1 Tahun
                        <small>(Harga tahunan)</small>
                    </button>

                </div>


                <!-- HARGA SETELAH DISKON -->

                <div class="discount-box">

                    <div class="discount-icon">
                        %
                    </div>

                    <div>

                        <p>Harga Setelah Diskon</p>

                        <h3 id="finalPrice">
                            Rp637.500 <small>/bulan</small>
                        </h3>

                        <span id="totalPrice">
                            Total Rp1.912.500 / 3 Bulan
                        </span>

                    </div>

                </div>


                <!-- BOOKING -->

                <button
                    type="button"
                    class="booking-button"
                    id="bookingButton"
                >
                    ▣ &nbsp; Booking Sekarang →
                </button>

            </section>

        </div>

    </section>

</main>


<!-- KONFIGURASI JAVASCRIPT -->

<script>

    window.ROOM_CONFIG = {

        id: <?= (int) $id ?>,

        name: <?= json_encode($room['nama']) ?>,

        monthlyPrice: <?= (int) $room['harga'] ?>,

        yearlyPrice: <?= (int) $room['tahunan'] ?>

    };

</script>


<script src="script-detail.js?v=<?= $v ?>"></script>


</body>
</html>
