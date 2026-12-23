        <?php
        session_start();
        if (!isset($_SESSION['admin'])) {
            header("Location: login.php");
            exit;
        }
        require_once __DIR__ . '/../../koneksi.php';
        $halaman    = $halaman ?? '';
        $judul      = $judul ?? 'ShopMikaila';
        $nama_admin = htmlspecialchars($_SESSION['admin']['nama']);
        $foto_admin = $_SESSION['admin']['foto'] ?? null;
        ?>
        <!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <title><?= htmlspecialchars($judul) ?> | ShopMikaila</title>
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
            <link rel="stylesheet" href="css/style-login.css">
        </head>
        <body class="app">
        <?php include __DIR__ . '/sidebar.php'; ?>
        <div class="konten">
            <div class="topbar">
                <span>Selamat datang, <?= $nama_admin ?>!</span>
                <?php if ($foto_admin && file_exists(__DIR__ . '/../uploads/' . $foto_admin)): ?>
                    <img class="avatar" src="uploads/<?= htmlspecialchars($foto_admin) ?>" alt="Foto admin">
                <?php else: ?>
                    <span class="avatar"><?= strtoupper(substr($nama_admin, 0, 1)) ?></span>
                <?php endif; ?>
            </div>
            <main>
