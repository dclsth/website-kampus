<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="../../assets/css/auth.css ?>">
</head>
<body>
<div class="auth-card">


    <?php if(isset($_GET['register']) && $_GET['register'] == 'sukses'): ?>
        <div class="status success">Registrasi Berhasil! Silahkan login.</div>
    <?php endif; ?>
    <?php if(isset($_GET['error']) && $_GET['error'] == 'gagal'): ?>
        <div class="status error">Username atau Password salah!</div>
    <?php endif; ?>

    <form action="../../actions/auth/login_action.php" method="POST">
        <div class="input-group">
            <label>NRP / NIP </label>
            <input type="text" name="username" class="form-control" placeholder="Masukkan nomor induk atau username" required>
        </div>
        <div class="input-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control" placeholder="Masukkan password Anda" required>
        </div>
        <button type="submit" name="login" class="btn-auth">Masuk</button>
    </form>
    
    <p class="footer-text">
        Belum punya akun? <a href="register.php">Daftar disini</a>
    </p>
</div>
</body>
</html>