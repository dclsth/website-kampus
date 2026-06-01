<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user_role'] !== 'admin') { header("Location: ../auth/login.php"); exit(); }
require_once '../../library/opendb.php';
include '../../includes/header.php';

$id = $_GET['id'] ?? 0;

// Ambil semua data lengkap mahasiswa
$stmt = $pdo->prepare("SELECT id, username, nama, alamat, tempat_lahir, tanggal_lahir, no_telepon FROM users WHERE id = ? AND role = 'mahasiswa'");
$stmt->execute([$id]);
$mhs = $stmt->fetch();

if(!$mhs) { header("Location: mahasiswa.php"); exit(); }
?>
<link rel="stylesheet" href="../../assets/css/base.css?v=<?= time(); ?>">
<link rel="stylesheet" href="../../assets/css/matkul-materi.css?v=<?= time(); ?>">

<div class="dashboard-container">
    <?php include '../../includes/sidebar_admin.php'; ?>
    
    <main class="main-content">
        <h2>Edit Data Mahasiswa</h2>
        
        <div class="content-card" style="margin-top: 1.5rem; max-width: 700px; padding: 2rem;">
            <form action="../../actions/admin/mahasiswa_update.php" method="POST" style="display: flex; flex-direction: column; gap: 1.25rem;">
                <input type="hidden" name="id" value="<?= $mhs['id'] ?>">
                
                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                    <label style="font-weight: 600; color: #475569; font-size: 0.9rem;">NRP Mahasiswa</label>
                    <input type="text" class="input-item" value="<?= htmlspecialchars($mhs['username']) ?>" disabled style="background-color: #f1f5f9; color: #94a3b8; cursor: not-allowed;">
                </div>

                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                    <label style="font-weight: 600; color: #475569; font-size: 0.9rem;">Nama Lengkap</label>
                    <input type="text" name="nama" class="input-item" value="<?= htmlspecialchars($mhs['nama']) ?>" required>
                </div>

                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                    <label style="font-weight: 600; color: #475569; font-size: 0.9rem;">Alamat</label>
                    <input type="text" name="alamat" class="input-item" value="<?= htmlspecialchars($mhs['alamat'] ?? '') ?>" placeholder="Contoh: Wijaya Kusuma" required>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                        <label style="font-weight: 600; color: #475569; font-size: 0.9rem;">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" class="input-item" value="<?= htmlspecialchars($mhs['tempat_lahir'] ?? '') ?>" placeholder="Surabaya" required>
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                        <label style="font-weight: 600; color: #475569; font-size: 0.9rem;">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" class="input-item" value="<?= htmlspecialchars($mhs['tanggal_lahir'] ?? '') ?>" required>
                    </div>
                </div>

                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                    <label style="font-weight: 600; color: #475569; font-size: 0.9rem;">Nomor Telepon</label>
                    <input type="text" name="no_telepon" class="input-item" value="<?= htmlspecialchars($mhs['no_telepon'] ?? '') ?>" placeholder="Contoh: 082228996192" required>
                </div>

                <div style="display: flex; gap: 12px; margin-top: 1rem;">
                    <button type="submit" name="update_mahasiswa" class="btn-submit" style="margin: 0; flex: 1; padding: 0.85rem;">Simpan Perubahan</button>
                    <a href="mahasiswa.php" class="btn-detail-tugas" style="margin: 0; width: auto; padding: 0.85rem 1.5rem; text-align: center; line-height: 1.2;">Batal</a>
                </div>
            </form>
        </div>
    </main>
</div>

<?php include '../../includes/footer.php'; ?>