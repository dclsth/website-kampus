<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user_role'] !== 'mahasiswa') { header("Location: ../auth/login.php"); exit(); }
require_once '../../library/opendb.php';
include '../../includes/header.php';

$mhs_id = $_SESSION['user']['id'];
$stmt = $pdo->prepare("SELECT k.*, u.nama as nama_dosen FROM kelas_mahasiswa km JOIN kelas k ON km.kelas_id = k.id JOIN users u ON k.dosen_id = u.id WHERE km.mahasiswa_id = ?");
$stmt->execute([$mhs_id]);
$matkul = $stmt->fetchAll();
?>
<link rel="stylesheet" href="../../assets/css/base.css ?>">
<link rel="stylesheet" href="../../assets/css/matkul-materi.css ?>" >
<div class="dashboard-container">
    <?php include '../../includes/sidebar_user.php'; ?>
    <main class="main-content">
        <h2>Mata Kuliah Diikuti</h2>
        <div class="matkul-grid">
            <?php foreach ($matkul as $mk): ?>
                <div class="content-card" style="border-left: 5px solid #4f46e5; display:flex; flex-direction:column; justify-content:space-between;">
                    <div>
                        <span style="font-size: 0.8rem; color: #6b7280; font-weight:700; text-transform:uppercase;"><?= htmlspecialchars($mk['nama_kelas']) ?></span>
                        <h3 style="margin: 5px 0; color: #1f2937; font-size: 1.15rem;"><?= htmlspecialchars($mk['mata_kuliah']) ?></h3>
                        <p style="font-size: 0.85rem; color: #4b5563; margin: 0;">Dosen: <?= htmlspecialchars($mk['nama_dosen']) ?></p>
                    </div>
                    <div>
                        <a href="materi.php?kelas_id=<?= $mk['id'] ?>" class="btn-action" style="color: #4f46e5; border: 1px solid #4f46e5; background: transparent; margin-top:10px;">Lihat Materi</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </main>
</div>