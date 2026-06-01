<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user_role'] !== 'dosen') { header("Location: ../auth/login.php"); exit(); }
require_once '../../library/opendb.php';
include '../../includes/header.php';

$dosen_id = $_SESSION['user']['id'];
$stmt = $pdo->prepare("SELECT * FROM kelas WHERE dosen_id = ?");
$stmt->execute([$dosen_id]);
$kelas = $stmt->fetchAll();

$stmt_tugas = $pdo->prepare("SELECT t.*, k.nama_kelas, k.mata_kuliah FROM tugas_kuliah t JOIN kelas k ON t.kelas_id = k.id WHERE k.dosen_id = ? ORDER BY t.deadline ASC");
$stmt_tugas->execute([$dosen_id]);
$tugas = $stmt_tugas->fetchAll();
?>
<link rel="stylesheet" href="../../assets/css/base.css ?>">
<link rel="stylesheet" href="../../assets/css/matkul-materi.css ?>" >
<link rel="stylesheet" href="../../assets/css/tugas.css ?>">

<div class="dashboard-container">
    <?php include '../../includes/sidebar_dosen.php'; ?>
    <main class="main-content">
        <h2>Kelola Komponen Tugas</h2>
        <div class="layout-box">
            <div class="box">
                <h3>Buat Tugas Baru</h3>
                <form action="../../actions/dosen/tugas_create.php" method="POST">
                    <label>Pilih Kelas</label>
                    <select name="kelas_id" class="input-item" required>
                        <?php foreach($kelas as $k): ?>
                            <option value="<?= $k['id'] ?>"><?= htmlspecialchars($k['nama_kelas']) ?> - <?= htmlspecialchars($k['mata_kuliah']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <label>Judul Tugas</label>
                    <input type="text" name="judul_tugas" class="input-item" required>
                    <label>Deskripsi Tugas</label>
                    <textarea name="deskripsi" class="input-item" style="height: 80px;"></textarea>
                    <label>Batas Waktu</label>
                    <input type="datetime-local" name="deadline" class="input-item" required>
                    <button type="submit" class="btn-go">Buat Tugas</button>
                </form>
            </div>
            <div class="box">
                <h3>Daftar Tugas Aktif</h3>
                <div style="margin-top: 1rem;">
                    <?php foreach ($tugas as $t): ?>
                        <div class="item-list">
                            <div>
                                <small style="color: #6b7280; font-weight: 600;"><?= htmlspecialchars($t['nama_kelas']) ?> | Deadline: <?= date('d M Y, H:i', strtotime($t['deadline'])) ?></small>
                                <b style="display: block; font-size: 1.05rem; margin-top: 2px;"><?= htmlspecialchars($t['judul_tugas']) ?></b>
                            </div>
                            <a href="../../actions/dosen/tugas_delete.php?id=<?= $t['id'] ?>" class="btn-action btn-del" onclick="return confirm('Hapus slot tugas ini?')">Hapus</a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </main>
</div>