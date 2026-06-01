<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user_role'] !== 'admin') { 
    header("Location: ../auth/login.php"); 
    exit(); 
}
require_once '../../library/opendb.php';
include '../../includes/header.php';

$stmt_count = $pdo->query("SELECT COUNT(id) FROM kelas");
$total_kelas = $stmt_count->fetchColumn();

$stmt_daftar = $pdo->query("
    SELECT k.id as kelas_id, k.mata_kuliah, u.nama as nama_dosen,
           jk.hari, jk.jam_mulai, jk.jam_selesai, jk.ruangan
    FROM kelas k
    LEFT JOIN users u ON k.dosen_id = u.id
    LEFT JOIN jadwal_kuliah jk ON k.id = jk.kelas_id
    ORDER BY k.id DESC
");
$daftar_kelas = $stmt_daftar->fetchAll(PDO::FETCH_ASSOC);
?>

<link rel="stylesheet" href="/pemrogramanweb/mahasiswa_app/assets/css/base.css?v=<?= time(); ?>">
<link rel="stylesheet" href="/pemrogramanweb/mahasiswa_app/assets/css/matkul-materi.css?v=<?= time(); ?>">
<link rel="stylesheet" href="/pemrogramanweb/mahasiswa_app/assets/css/detail-matkul.css?v=<?= time(); ?>">

<div class="dashboard-container">
    <?php include '../../includes/sidebar_admin.php'; ?>

    <main class="main-content">
        <div class="dashboard-header-block">
            <h2>Dashboard Master Admin</h2>
            <p class="matkul-header-info">Selamat Datang, <strong><?= htmlspecialchars($_SESSION['user']['nama']) ?></strong>. Anda memiliki akses penuh sistem.</p>
        </div>

        <div class="content-card stat-card-total">
            <div class="stat-card-icon">🏢</div>
            <div>
                <div class="stat-card-title">Total Seluruh Kelas</div>
                <div class="stat-card-number"><?= $total_kelas ?> Kelas Aktif</div>
            </div>
        </div>

        <div class="content-card" style="padding: 2rem; margin-top: 2rem;">
            <h3 class="section-title-grid" style="margin-top: 0;">📋 Semua Kelas Perkuliahan PENS</h3>

            <div class="matkul-grid-container">
                <?php if (!empty($daftar_kelas)): ?>
                    <?php foreach ($daftar_kelas as $row): ?>
                        <div class="materi-item" style="flex-direction: column; align-items: flex-start; gap: 1rem; padding: 1.5rem;">
                            <div style="width: 100%;">
                                <h4 class="matkul-card-title" style="margin-bottom: 0.25rem;"><?= htmlspecialchars($row['mata_kuliah']) ?></h4>
                                <p style="font-size: 0.85rem; color: #64748b; margin: 0 0 1rem 0;">👨‍🏫 Dosen: <strong><?= htmlspecialchars($row['nama_dosen'] ?? 'Belum Diplot') ?></strong></p>
                                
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
                            <a href="kelas_edit.php?id=<?= $row['kelas_id'] ?>" class="btn-submit btn-card-action" style="width: 100%; background: #176f2d;">⚙️ Edit & Kelola Kelas</a>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="grid-empty-notice">📭 Belum ada kelas yang dibuat di dalam database.</div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</div>

<?php include '../../includes/footer.php'; ?>