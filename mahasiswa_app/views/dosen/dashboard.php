<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user_role'] !== 'admin' && $_SESSION['user_role'] !== 'dosen') { 
    header("Location: ../auth/login.php"); 
    exit(); 
}
require_once '../../library/opendb.php';
include '../../includes/header.php';

$dosen_id = $_SESSION['user']['id'];
$nama_dosen = $_SESSION['user']['nama'] ?? 'Dosen';

$stmt_count = $pdo->prepare("SELECT COUNT(id) FROM kelas WHERE dosen_id = ?");
$stmt_count->execute([$dosen_id]);
$total_matkul = $stmt_count->fetchColumn();

$stmt_kelas = $pdo->prepare("
    SELECT k.id as kelas_id, k.mata_kuliah,
           jk.hari, jk.jam_mulai, jk.jam_selesai, jk.ruangan
    FROM kelas k
    LEFT JOIN jadwal_kuliah jk ON k.id = jk.kelas_id
    WHERE k.dosen_id = ?
    ORDER BY jk.id ASC
");
$stmt_kelas->execute([$dosen_id]);
$daftar_mengajar = $stmt_kelas->fetchAll(PDO::FETCH_ASSOC);
?>

<link rel="stylesheet" href="/pemrogramanweb/mahasiswa_app/assets/css/base.css?v=<?= time(); ?>">
<link rel="stylesheet" href="/pemrogramanweb/mahasiswa_app/assets/css/matkul-materi.css?v=<?= time(); ?>">

<div class="dashboard-container">
    <?php include '../../includes/sidebar_dosen.php'; ?>

    <main class="main-content">
        <div style="margin-bottom: 2rem;">
            <h2>Dashboard Dosen</h2>
            <p style="color: #64748b; margin-top: 0.25rem;">Selamat Datang kembali, <strong><?= htmlspecialchars($nama_dosen) ?></strong>.</p>
        </div>

        <div class="content-card" style="max-width: 320px; padding: 1.5rem; display: flex; align-items: center; gap: 1rem; border-left: 5px solid #00a36c;">
            <div style="font-size: 2rem;">📚</div>
            <div>
                <div style="font-size: 0.85rem; color: #64748b; font-weight: 600; text-transform: uppercase;">Kelas Mengajar</div>
                <div style="font-size: 1.5rem; font-weight: 700; color: #1e293b;"><?= $total_matkul ?> Mata Kuliah</div>
            </div>
        </div>

        <h3 style="margin-top: 2.5rem; margin-bottom: 1rem; color: #1e293b;">📋 Jadwal & Mata Kuliah Aktif</h3>

        <div class="matkul-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem;">
            <?php if (!empty($daftar_mengajar)): ?>
                <?php foreach ($daftar_mengajar as $row): ?>
                    <div class="content-card" style="padding: 1.5rem; display: flex; flex-direction: column; justify-content: space-between; min-height: 180px;">
                        <div>
                            <h4 style="font-size: 1.2rem; color: #1e293b; margin-bottom: 1rem; font-weight: 700; margin-top: 0;">
                                <?= htmlspecialchars($row['mata_kuliah']) ?>
                            </h4>
                            
                            <div style="display: flex; flex-direction: column; gap: 0.5rem; font-size: 0.9rem; color: #475569; margin-bottom: 1.5rem;">
                                <?php if (!empty($row['hari'])): ?>
                                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                                        <span>📅</span> <span><?= htmlspecialchars($row['hari']) ?>, <?= date('H:i', strtotime($row['jam_mulai'])) ?> - <?= date('H:i', strtotime($row['jam_selesai'])) ?></span>
                                    </div>
                                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                                        <span>📍</span> <span>Ruang: <?= htmlspecialchars($row['ruangan']) ?></span>
                                    </div>
                                <?php else: ?>
                                    <div style="color: #94a3b8; font-style: italic;">⚠️ Jadwal belum diatur admin</div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <a href="matkul_detail.php?id=<?= $row['kelas_id'] ?>" class="btn-submit" style="text-align: center; text-decoration: none; display: block; margin: 0; padding: 0.75rem;">
                            Lihat Detail Kelas
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="content-card" style="grid-column: 1/-1; padding: 2rem; text-align: center; color: #94a3b8;">
                    📭 Pak <?= htmlspecialchars($nama_dosen) ?> belum dikaitkan ke kelas mana pun.
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>

<?php include '../../includes/footer.php'; ?>