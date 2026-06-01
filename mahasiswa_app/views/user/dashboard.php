<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user_role'] !== 'mahasiswa') { 
    header("Location: ../auth/login.php"); 
    exit(); 
}
require_once '../../library/opendb.php';
include '../../includes/header.php';

$mhs_id = $_SESSION['user']['id'];
$nama_mhs = $_SESSION['user']['nama'] ?? 'Mahasiswa';

$stmt_count = $pdo->prepare("SELECT COUNT(id) FROM kelas_mahasiswa WHERE mahasiswa_id = ?");
$stmt_count->execute([$mhs_id]);
$total_matkul = $stmt_count->fetchColumn();

$stmt_kelas = $pdo->prepare("
    SELECT k.id as kelas_id, k.mata_kuliah,
           jk.hari, jk.jam_mulai, jk.jam_selesai, jk.ruangan
    FROM kelas_mahasiswa km
    JOIN kelas k ON km.kelas_id = k.id
    LEFT JOIN jadwal_kuliah jk ON k.id = jk.kelas_id
    WHERE km.mahasiswa_id = ?
    ORDER BY jk.id ASC
");
$stmt_kelas->execute([$mhs_id]);
$daftar_kelas = $stmt_kelas->fetchAll(PDO::FETCH_ASSOC);
?>

<link rel="stylesheet" href="/pemrogramanweb/mahasiswa_app/assets/css/base.css?v=<?= time(); ?>">
<link rel="stylesheet" href="/pemrogramanweb/mahasiswa_app/assets/css/matkul-materi.css?v=<?= time(); ?>">
<link rel="stylesheet" href="/pemrogramanweb/mahasiswa_app/assets/css/detail-matkul.css?v=<?= time(); ?>">

<div class="dashboard-container">
    <?php include '../../includes/sidebar_user.php'; ?>

    <main class="main-content">
        <div class="dashboard-header-block">
            <h2>Dashboard Mahasiswa</h2>
            <p class="matkul-header-info">Selamat Datang kembali, <strong><?= htmlspecialchars($nama_mhs) ?></strong>.</p>
        </div>

        <div class="content-card stat-card-total">
            <div class="stat-card-icon">📚</div>
            <div>
                <div class="stat-card-title">Kelas Diikuti</div>
                <div class="stat-card-number"><?= $total_matkul ?> Mata Kuliah</div>
            </div>
        </div>

        <div class="content-card" style="padding: 2rem; margin-top: 2rem;">
            <h3 class="section-title-grid" style="margin-top: 0;">📋 Jadwal & Kelas Aktif</h3>

            <div class="matkul-grid-container">
                <?php if (!empty($daftar_kelas)): ?>
                    <?php foreach ($daftar_kelas as $row): ?>
                        <div class="materi-item" style="flex-direction: column; align-items: flex-start; gap: 1rem; padding: 1.5rem;">
                            <div style="width: 100%;">
                                <h4 class="matkul-card-title">
                                    <?= htmlspecialchars($row['mata_kuliah']) ?>
                                </h4>
                                
                                <div class="matkul-card-schedule">
                                    <?php if (!empty($row['hari'])): ?>
                                        <div class="schedule-row">
                                            <span>📅</span> <span><?= htmlspecialchars($row['hari']) ?>, <?= date('H:i', strtotime($row['jam_mulai'])) ?> - <?= date('H:i', strtotime($row['jam_selesai'])) ?></span>
                                        </div>
                                        <div class="schedule-row">
                                            <span>📍</span> <span>Ruang: <?= htmlspecialchars($row['ruangan']) ?></span>
                                        </div>
                                    <?php else: ?>
                                        <div class="schedule-empty">⚠️ Jadwal belum diatur</div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <a href="matkul-detail.php?id=<?= $row['kelas_id'] ?>" class="btn-submit btn-card-action" style="width: 100%;">
                                Lihat Detail Kelas
                            </a>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="grid-empty-notice">
                        📭 Kamu belum terdaftar di kelas mana pun. Silakan hubungi admin.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</div>

<?php include '../../includes/footer.php'; ?>