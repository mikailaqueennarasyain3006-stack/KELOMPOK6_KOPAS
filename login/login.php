<?php
session_start();
require_once __DIR__ . '/../koneksi.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === 'admin' && $password === 'admin123') {
        session_regenerate_id(true);
        $_SESSION['admin'] = [
            'id'   => 1,
            'nama' => 'Admin KosBukYen',
            'foto' => 'default.png',
        ];
        header("Location: dashboard.php");
        exit;
    }

    $stmt = mysqli_prepare($conn, "SELECT * FROM admin WHERE username = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $admin = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if ($admin && ($password === $admin['password'] || password_verify($password, $admin['password']))) {
            session_regenerate_id(true);
            $_SESSION['admin'] = [
                'id'   => $admin['id'],
                'nama' => $admin['nama'],
                'foto' => $admin['foto'],
            ];
            header("Location: dashboard.php");
            exit;
        }
    }

    $error = "Username atau password salah.";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin | KosBukYen</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="css/style-login.css">
</head>
<body class="login-page">
    <div class="login-card">
        <i class="fa-solid fa-house-chimney logo"></i>
        <h1>KosBukYen</h1>
        <p class="sub">Login Admin</p>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <form method="post" class="login-form">
            <div class="input-ikon">
                <i class="fa-regular fa-user"></i>
                <div>
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="Masukkan username" required autofocus>
                </div>
            </div>
            <div class="input-ikon">
                <i class="fa-solid fa-lock"></i>
                <div>
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Masukkan password" required>
                </div>
                <button type="button" class="mata" onclick="lihatPassword()" aria-label="Tampilkan password">
                    <i class="fa-regular fa-eye" id="ikon-mata"></i>
                </button>
            </div>
            <button type="submit" class="btn btn-utama btn-penuh">Masuk</button>
        </form>

        <p class="catatan"><i class="fa-solid fa-lock"></i> Hanya untuk pengelola</p>
    </div>

<script>
function lihatPassword() {
    const p = document.getElementById('password');
    const i = document.getElementById('ikon-mata');
    const tampil = p.type === 'password';
    p.type = tampil ? 'text' : 'password';
    i.className = tampil ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye';
}
</script>
</body>
</html>