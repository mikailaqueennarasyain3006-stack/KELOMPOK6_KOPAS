
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Testimoni Penyewa - Kos Buk Yen</title>
    <link rel="stylesheet" href="style-testimoni.css?v=3">
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar">

        <a href="index.php" class="logo">
            <span class="logo-icon">⌂</span>
            Kos Buk Yen
        </a>

        <ul class="menu">
            <li><a href="index.php">Beranda</a></li>
            <li><a href="detail_kos.php">Informasi Kos</a></li>
            <li><a href="testimoni.php" class="active">Testimoni</a></li>
            <li><a href="login.php">Login</a></li>
        </ul>

        <div class="search-top">
            <span>⌕</span>
            <input type="text" placeholder="Cari kos...">
        </div>

        <a href="login.php" class="profile-icon">●</a>

    </nav>

    <div class="container">

        <!-- BANNER -->
        <div class="banner">
            <div class="banner-content">
                <h1>Testimoni Penyewa</h1>
                <p>
                    Pengalaman dan kepuasan penghuni
                    Kos Buk Yen
                </p>
                <p class="banner-sub">
                    Berikan ulasan mengenai pengalaman
                    tinggal di kos kami.
                </p>
            </div>

            <div class="banner-icon">★</div>
        </div>

        <!-- ISI TESTIMONI -->
        <div class="isi">

            <!-- FORM TESTIMONI -->
            <div class="form-box">

                <h2>Tulis Testimoni</h2>
                <p class="form-desc">
                    Bagikan pengalaman kamu selama tinggal di sini.
                </p>

                <label for="nama">Nama</label>
                <input
                    type="text"
                    id="nama"
                    placeholder="Masukkan nama kamu"
                >

                <label>Rating</label>

                <div class="rating" id="rating">
                    <span data-nilai="1">★</span>
                    <span data-nilai="2">★</span>
                    <span data-nilai="3">★</span>
                    <span data-nilai="4">★</span>
                    <span data-nilai="5">★</span>
                </div>

                <label for="pesan">Pesan</label>

                <textarea
                    id="pesan"
                    placeholder="Ceritakan pengalaman kamu..."
                ></textarea>

                <p id="error"></p>

                <button id="kirim">Kirim Testimoni</button>

            </div>

            <!-- DAFTAR TESTIMONI -->
            <div class="daftar-box">

                <div class="daftar-heading">
                    <h2>Ulasan Penyewa</h2>
                    <span>Pengalaman penghuni</span>
                </div>

                <div id="daftar">

                    <div class="item">
                        <div class="foto">S</div>

                        <div class="konten">
                            <div class="baris-atas">
                                <span class="nama">Sari Andini</span>
                                <span class="tanggal">12 Oktober 2025</span>
                            </div>

                            <div class="bintang">★★★★★</div>

                            <p class="teks">
                                Kamarnya bersih, fasilitas lengkap,
                                dan pengelolanya ramah.
                                Sangat nyaman tinggal di sini!
                            </p>
                        </div>
                    </div>

                    <div class="item">
                        <div class="foto">R</div>

                        <div class="konten">
                            <div class="baris-atas">
                                <span class="nama">Rizky Pratama</span>
                                <span class="tanggal">8 Oktober 2025</span>
                            </div>

                            <div class="bintang">★★★★★</div>

                            <p class="teks">
                                Lokasinya strategis, harga juga
                                terjangkau. Sangat direkomendasikan!
                            </p>
                        </div>
                    </div>

                    <div class="item">
                        <div class="foto">D</div>

                        <div class="konten">
                            <div class="baris-atas">
                                <span class="nama">Dewi Lestari</span>
                                <span class="tanggal">5 Oktober 2025</span>
                            </div>

                            <div class="bintang">
                                ★★★★<span class="kosong">★</span>
                            </div>

                            <p class="teks">
                                Suasananya tenang, cocok untuk
                                belajar dan istirahat.
                            </p>
                        </div>
                    </div>

                </div>
            </div>

        </div>

    </div>

    <script src="script-testimoni.js"></script>

</body>
</html>
