<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user_role'] !== 'dosen') { header("Location: ../auth/login.php"); exit(); }
require_once '../../library/opendb.php';
include '../../includes/header.php';

$dosen_id = $_SESSION['user']['id'];
$stmt = $pdo->prepare("SELECT * FROM kelas WHERE dosen_id = ?");
$stmt->execute([$dosen_id]);
$kelas = $stmt->fetchAll();

$stmt_materi = $pdo->prepare("SELECT m.*, k.nama_kelas, k.mata_kuliah FROM materi_kuliah m JOIN kelas k ON m.kelas_id = k.id WHERE k.dosen_id = ? ORDER BY m.waktu_upload DESC");
$stmt_materi->execute([$dosen_id]);
$materi = $stmt_materi->fetchAll();
?>
<link rel="stylesheet" href="../../assets/css/base.css ?>">
<link rel="stylesheet" href="../../assets/css/matkul-materi.css ?>" >
<div class="dashboard-container">
    <?php include '../../includes/sidebar_dosen.php'; ?>
    <main class="main-content">
        <h2>Kelola Materi Perkuliahan</h2>
        <div class="layout-box">
            <div class="box">
                <h3>Upload Materi</h3>
                <form action="../../actions/dosen/materi_upload.php" method="POST" enctype="multipart/form-data">
                    <label>Pilih Kelas</label>
                    <select name="kelas_id" class="input-item" required>
                        <?php foreach($kelas as $k): ?>
                            <option value="<?= $k['id'] ?>"><?= htmlspecialchars($k['nama_kelas']) ?> - <?= htmlspecialchars($k['mata_kuliah']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <label>Judul Materi</label>
                    <input type="text" name="judul_materi" class="input-item" required>
                    <label>Deskripsi Tambahan</label>
                    <textarea name="deskripsi" class="input-item" style="height: 80px;"></textarea>
                    <label>File Materi</label>
                    <input type="file" name="file_materi" class="input-item" required>
                    <button type="submit" class="btn-go">Upload Materi</button>
                </form>
            </div>
            <div class="box">
                <h3>Daftar Materi Anda</h3>
                <div style="margin-top: 1rem;">
                    <?php foreach ($materi as $m): ?>
                        <div class="item-list">
                            <div>
                                <small style="color: #6b7280; font-weight: 600;"><?= htmlspecialchars($m['nama_kelas']) ?> | <?= htmlspecialchars($m['mata_kuliah']) ?></small>
                                <b style="display: block; font-size: 1.05rem; margin-top: 2px;"><?= htmlspecialchars($m['judul_materi']) ?></b>
                            </div>
                            <a href="../../actions/dosen/materi_delete.php?id=<?= $m['id'] ?>" class="btn-action btn-del" onclick="return confirm('Hapus materi ini?')">Hapus</a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </main>
</div>