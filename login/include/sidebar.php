
<aside class="sidebar" style="background-color: #329BD0 !important;">
    <div class="brand">
        <i class="fa-solid fa-house-chimney"></i>
        <div>
            <strong>KosBukYen</strong>
            <small>Admin</small>
        </div>
    </div>

    <nav>
        <a href="dashboard.php" style="color: white;" class="<?= $halaman == 'dashboard' ? 'aktif' : '' ?>">
            <i class="fa-solid fa-house"></i> Dashboard
        </a>

        <a href="kelola_kos.php" style="color: white;" class="<?= $halaman == 'kelola' ? 'aktif' : '' ?>">
            <i class="fa-solid fa-building"></i> Kelola Data Kamar
        </a>
        <a href="penyewa.php" class="<?= $halaman == 'penyewa' ? 'aktif' : '' ?>">
            <i class="fa-solid fa-users"></i>Kelola Data Penyewa
        </a>
        <a href="pengumuman.php">
            <i class="fas fa-bullhorn"></i><span>Kelola Pengumuman</span>
        </a>
        <a href="testimoni.php" style="color: white;" class="<?= $halaman == 'testimoni' ? 'aktif' : '' ?>">
            <i class="fa-solid fa-comment-dots"></i> Testimoni
        </a>

        <a href="logout.php" style="color: white;">
            <i class="fa-solid fa-right-from-bracket"></i> Logout
        </a>
    </nav>
</aside>
