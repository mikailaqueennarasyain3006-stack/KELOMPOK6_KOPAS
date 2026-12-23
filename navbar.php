<?php
$base = '/KELOMPOK6_KOPAS';
$current_path = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?? '';

$is_beranda    = preg_match('#/(index\.php)?$#', $current_path);
$is_info       = strpos($current_path, '/informasi_kos.php') !== false;
$is_testimoni  = strpos($current_path, '/testimoni/') !== false;
$is_promo      = strpos($current_path, '/promo/') !== false;
$is_login      = strpos($current_path, '/login/') !== false;
$cari_val      = htmlspecialchars($_GET['cari'] ?? '', ENT_QUOTES, 'UTF-8');
?>

<header class="navbar">
    <a href="<?= $base ?>/index.php" class="brand">
        <span class="brand-icon">⌂</span>
        Kos Buk Yen
    </a>

    <nav class="menu">
        <a href="<?= $base ?>/index.php" class="<?= $is_beranda ? 'active' : '' ?>">Beranda</a>
        <a href="<?= $base ?>/informasi_kos.php" class="<?= $is_info ? 'active' : '' ?>">Informasi Kos</a>
        <a href="<?= $base ?>/testimoni/testimoni.php" class="<?= $is_testimoni ? 'active' : '' ?>">Testimoni</a>
        <a href="<?= $base ?>/login/login.php" class="<?= $is_login ? 'active' : '' ?>">Login</a>
    </nav>

    <div class="nav-right">
        <form action="<?= $base ?>/index.php#kos-tersedia" method="get" class="nav-search">
            <span>⌕</span>
            <input type="text" name="cari" placeholder="Cari kos..." value="<?= $cari_val ?>">
        </form>
        <a href="<?= $base ?>/login/login.php" class="profile-icon" title="Login">●</a>
    </div>
</header>
