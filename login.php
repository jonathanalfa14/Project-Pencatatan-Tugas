<?php
session_start();
// Jika sudah login, redirect ke index.php
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Login Pengguna</title>
    <link rel="stylesheet" href="css/logreg.css" />
</head>
<body>

<div class="auth-container">
    <h2>Login</h2>

    <?php
    if (isset($_GET['pesan'])):
        $msg = '';
        $class = '';
        switch ($_GET['pesan']) {
            case 'gagal':
                $msg = '❌ Login gagal! Username atau password salah.';
                $class = 'error';
                break;
            case 'belum-login':
                $msg = '🔒 Anda harus login untuk mengakses halaman ini.';
                $class = 'error';
                break;
            case 'logout':
                $msg = '👋 Anda telah berhasil logout.';
                $class = 'success';
                break;
            case 'sukses-daftar':
                $msg = '🎉 Registrasi berhasil! Silakan login.';
                $class = 'success';
                break;
        }
    ?>
    <div class="message <?= $class ?>">
        <?= $msg ?>
    </div>
    <?php endif; ?>

    <form method="POST" action="auth.php">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" name="username" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" name="login">Login</button>
    </form>
    <a href="register.php" class="register-link">Belum punya akun? Daftar di sini</a>
</div>

</body>
</html>