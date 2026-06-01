<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user_role'] !== 'mahasiswa') { header("Location: ../auth/login.php"); exit(); }
require_once '../../library/opendb.php';
include '../../includes/header.php';

$kelas_id = $_GET['kelas_id'] ?? 0;
$stmt_k = $pdo->prepare("SELECT * FROM kelas WHERE id = ?");
$stmt_k->execute([$kelas_id]);
$info_kelas = $stmt_k->fetch();

$stmt_m = $pdo->prepare("SELECT * FROM materi_kuliah WHERE kelas_id = ? ORDER BY waktu_upload DESC");
$stmt_m->execute([$kelas_id]);
$materi = $stmt_m->fetchAll();
?>
<link rel="stylesheet" href="../../assets/css/base.css ?>">
<link rel="stylesheet" href="../../assets/css/matkul-materi.css ?>" >
<div class="dashboard-container">
    <?php include '../../includes/sidebar_user.php'; ?>
    <main class="main-content">
        <a href="matakuliah.php" class="back-link">← Kembali</a>
        <h2>Materi: <?= htmlspecialchars($info_kelas['mata_kuliah'] ?? '') ?></h2>
        <div class="materi-box">
            <?php if(empty($materi)): ?><p style="color:gray; margin:0;">Belum ada materi perkuliahan.</p><?php endif; ?>
            <?php foreach ($materi as $m): ?>
                <div class="item">
                    <div>
                        <b style="color: #1f2937;"><?= htmlspecialchars($m['judul_materi']) ?></b>
                        <small style="display:block; color:gray; margin-top:2px;"><?= htmlspecialchars($m['deskripsi']) ?></small>
                    </div>
                    <a href="../../services/download_service.php?type=materi&id=<?= $m['id'] ?>" class="btn-action" style="color:#4f46e5; background:transparent; font-weight:700;">Unduh</a>
                </div>
            <?php endforeach; ?>
        </div>
    </main>
</div>