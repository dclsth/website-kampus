<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | LMS App</title>
    <link rel="stylesheet" href="../../assets/css/auth.css?v=<?= time(); ?>">
</head>
<body>

<div class="auth-card">
    <h2>Daftar Akun Baru</h2>
    <p>Silakan isi data diri Anda dengan lengkap</p>
    
    <?php if (isset($_GET['error'])): ?>
        <div style="background: #fef2f2; color: #991b1b; padding: 0.75rem; border-radius: 8px; border: 1px solid #fca5a5; margin-bottom: 1rem; font-size: 0.9rem; font-weight: 600;">
            <?php 
                if ($_GET['error'] === 'password_lemah') {
                    echo "❌ Password harus minimal 8 karakter dan mengandung huruf kapital, huruf kecil, angka, serta simbol!";
                } elseif ($_GET['error'] === 'password_mismatch') {
                    echo "❌ Konfirmasi password tidak cocok! Silakan periksa kembali.";
                } elseif ($_GET['error'] === 'username_kembar') {
                    echo "❌ NRP / NIP sudah terdaftar di sistem.";
                }
            ?>
        </div>
    <?php endif; ?>
    
    <form action="../../actions/auth/register_action.php" method="POST" onsubmit="return validasiForm()">
        
        <div class="input-group">
            <label>Daftar Sebagai</label>
            <select name="role" class="input-item" required style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; background: #fff;">
                <option value="mahasiswa">Mahasiswa</option>
                <option value="dosen">Dosen</option>
            </select>
        </div>

        <div class="input-group">
            <label>NRP / NIP (Username)</label>
            <input type="text" name="username" class="input-item" placeholder="Masukkan NRP atau NIP Anda" required>
        </div>

        <div class="input-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" class="input-item" placeholder="Nama Lengkap beserta Gelar" required>
        </div>

        <div class="input-group">
            <label>Alamat</label>
            <input type="text" name="alamat" class="input-item" placeholder="Contoh: Wijaya Kusuma" required>
        </div>

        <div class="form-row-grid">
            <div class="input-group">
                <label>Tempat Lahir</label>
                <input type="text" name="tempat_lahir" class="input-item" placeholder="Surabaya" required>
            </div>
            <div class="input-group">
                <label>Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" class="input-item" required>
            </div>
        </div>

        <div class="input-group">
            <label>Nomor Telepon</label>
            <input type="text" name="no_telepon" class="input-item" placeholder="Contoh: 082228996192" required>
        </div>

        <div class="input-group">
            <label>Password</label>
            <input type="password" name="password" id="password" class="input-item" placeholder="Min. 8 karakter (A, a, 1, #)" 
                   pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[\W_]).{8,}" 
                   title="Password harus minimal 8 karakter, mengandung huruf besar, huruf kecil, angka, dan simbol" required>
            <small style="color: #64748b; font-size: 0.75rem; display: block; margin-top: 0.25rem;">Kombinasi huruf BESAR, kecil, angka, dan simbol.</small>
        </div>

        <div class="input-group">
            <label>Konfirmasi Password</label>
            <input type="password" name="confirm_password" id="confirm_password" class="input-item" placeholder="Ulangi Password Anda" required>
            <span id="pesan_error" style="color: #dc2626; font-size: 0.8rem; font-weight: 600; display: none; margin-top: 0.25rem;">⚠️ Password tidak cocok!</span>
        </div>

        <button type="submit" name="register" class="btn-submit">Daftar Sekarang</button>
        
        <div class="footer-text">
            Sudah punya akun? <a href="login.php">Login disini</a>
        </div>
    </form>
</div>

<script>
function validasiForm() {
    const password = document.getElementById("password").value;
    const confirmPassword = document.getElementById("confirm_password").value;
    const pesanError = document.getElementById("pesan_error");

    if (password !== confirmPassword) {
        pesanError.style.display = "block";
        return false;
    }
    pesanError.style.display = "none";
    return true;
}
</script>

</body>
</html>