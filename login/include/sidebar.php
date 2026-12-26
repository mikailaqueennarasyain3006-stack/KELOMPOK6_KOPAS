
<aside class="sidebar">

    <div class="brand">
        <i class="fa-solid fa-house-chimney"></i>
        <div>
            <strong>KosBukYen</strong>
            <small>Admin</small>
        </div>
    </div>

    <nav>
        <a href="/KELOMPOK6_KOPAS/login/dashboard.php"
           class="<?= $halaman == 'dashboard' ? 'aktif' : '' ?>">
            <i class="fa-solid fa-house"></i>
            <span>Dashboard</span>
        </a>

        <a href="/KELOMPOK6_KOPAS/login/kelola_kos.php"
           class="<?= $halaman == 'kelola' ? 'aktif' : '' ?>">
            <i class="fa-solid fa-building"></i>
            <span>Kelola Data Kamar</span>
        </a>

        <a href="/KELOMPOK6_KOPAS/login/penyewa.php"
           class="<?= $halaman == 'penyewa' ? 'aktif' : '' ?>">
            <i class="fa-solid fa-users"></i>
            <span>Kelola Data Penyewa</span>
        </a>

        <a href="/KELOMPOK6_KOPAS/login/pengumuman.php"
           class="<?= $halaman == 'pengumuman' ? 'aktif' : '' ?>">
            <i class="fas fa-bullhorn"></i>
            <span>Kelola Pengumuman</span>
        </a>

        <a href="/KELOMPOK6_KOPAS/pengelola_pemesanan/index.php"
           class="<?= $halaman == 'pemesanan' ? 'aktif' : '' ?>">
            <i class="fas fa-calendar-check"></i>
            <span>Kelola Data Pemesanan</span>
        </a>

        <a href="/KELOMPOK6_KOPAS/pengelola_transaksi/index.php"
           class="<?= $halaman == 'transaksi' ? 'aktif' : '' ?>">
            <i class="fas fa-wallet"></i>
            <span>Kelola Data Transaksi</span>
        </a>

        <a href="/KELOMPOK6_KOPAS/login/testimoni.php"
           class="<?= $halaman == 'testimoni' ? 'aktif' : '' ?>">
            <i class="fa-solid fa-comment-dots"></i>
            <span>Testimoni</span>
        </a>

        <a href="/KELOMPOK6_KOPAS/login/logout.php">
            <i class="fa-solid fa-right-from-bracket"></i>
            <span>Logout</span>
        </a>
    </nav>

</aside>
