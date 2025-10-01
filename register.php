<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Registrasi Pengguna</title>
    <link rel="stylesheet" href="css/logreg.css" />
</head>
<body>

<div class="auth-container">
    <h2>Daftar Akun Baru</h2>

    <?php
    if (isset($_GET['pesan'])):
        $msg = '';
        $class = '';
        switch ($_GET['pesan']) {
            case 'kosong':
                $msg = '⚠️ Semua kolom wajib diisi!';
                $class = 'error';
                break;
            case 'user-ada':
                $msg = '❌ Username sudah digunakan. Coba yang lain.';
                $class = 'error';
                break;
            case 'gagal-daftar':
                $msg = '❌ Gagal mendaftar. Silakan coba lagi.';
                $class = 'error';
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
        <button type="submit" name="register">Daftar</button>
    </form>
    <a href="login.php" class="back-link">Sudah punya akun? Login di sini</a>
</div>

</body>
</html>