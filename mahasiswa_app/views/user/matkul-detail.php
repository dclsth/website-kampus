<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user_role'] !== 'mahasiswa') { 
    header("Location: ../auth/login.php"); 
    exit(); 
}
require_once '../../library/opendb.php';
include '../../includes/header.php';

$kelas_id = $_GET['id'] ?? 0;
$mhs_id = $_SESSION['user']['id'];

$stmt_cek = $pdo->prepare("SELECT id FROM kelas_mahasiswa WHERE kelas_id = ? AND mahasiswa_id = ?");
$stmt_cek->execute([$kelas_id, $mhs_id]);
if (!$stmt_cek->fetch()) {
    header("Location: dashboard.php");
    exit();
}

$stmt_kelas = $pdo->prepare("
    SELECT k.mata_kuliah, jk.hari, jk.jam_mulai, jk.jam_selesai, jk.ruangan, u.nama as nama_dosen
    FROM kelas k
    LEFT JOIN jadwal_kuliah jk ON k.id = jk.kelas_id
    LEFT JOIN users u ON k.dosen_id = u.id
    WHERE k.id = ?
");
$stmt_kelas->execute([$kelas_id]);
$kelas = $stmt_kelas->fetch();

$stmt_materi = $pdo->prepare("SELECT id, judul_materi, nama_file FROM materi_kuliah WHERE kelas_id = ? ORDER BY id DESC");
$stmt_materi->execute([$kelas_id]);
$daftar_materi = $stmt_materi->fetchAll(PDO::FETCH_ASSOC);

$stmt_tugas = $pdo->prepare("SELECT id, judul_tugas, deadline FROM tugas_kuliah WHERE kelas_id = ? ORDER BY id DESC");
$stmt_tugas->execute([$kelas_id]);
$daftar_tugas = $stmt_tugas->fetchAll(PDO::FETCH_ASSOC);

$tab_aktif = $_GET['tab'] ?? 'jadwal';
?>

<link rel="stylesheet" href="/pemrogramanweb/mahasiswa_app/assets/css/base.css?v=<?= time(); ?>">
<link rel="stylesheet" href="/pemrogramanweb/mahasiswa_app/assets/css/matkul-materi.css?v=<?= time(); ?>">
<link rel="stylesheet" href="/pemrogramanweb/mahasiswa_app/assets/css/detail-matkul.css?v=<?= time(); ?>">

<div class="dashboard-container">
    <?php include '../../includes/sidebar_user.php'; ?>

    <main class="main-content">
        <div class="dashboard-header-block">
            <a href="dashboard.php" style="text-decoration: none; color: var(--primary); font-weight: 600; font-size: 0.9rem;">← Kembali ke Dashboard</a>
            <h2 style="margin-top: 0.5rem; color: #1e293b;"><?= htmlspecialchars($kelas['mata_kuliah']) ?></h2>
            <p class="matkul-header-info">Dosen Pengajar: <strong>Pak <?= htmlspecialchars($kelas['nama_dosen'] ?? 'Dosen') ?></strong></p>
        </div>

        <div class="tab-menu-container">
            <a href="?id=<?= $kelas_id ?>&tab=jadwal" class="tab-menu-link <?= $tab_aktif === 'jadwal' ? 'active' : 'inactive' ?>">📅 Jadwal & Ruangan</a>
            <a href="?id=<?= $kelas_id ?>&tab=materi" class="tab-menu-link <?= $tab_aktif === 'materi' ? 'active' : 'inactive' ?>">📁 Materi Kuliah</a>
            <a href="?id=<?= $kelas_id ?>&tab=tugas" class="tab-menu-link <?= $tab_aktif === 'tugas' ? 'active' : 'inactive' ?>">📝 Tugas Kuliah</a>
        </div>

        <div class="content-card" style="padding: 2rem; background: #ffffff; border-radius: 12px;">
            
            <?php if ($tab_aktif === 'jadwal'): ?>
                <h3 style="margin-top: 0; margin-bottom: 1.5rem; color: #1e293b;">Informasi Jadwal Perkuliahan</h3>
                <div class="materi-list-container">
                    <div class="materi-item">
                        <div>
                            <h4 style="margin: 0 0 0.25rem 0; color: #1e293b;">Hari & Waktu Kelas</h4>
                            <span class="evaluasi-tanggal-kumpul"><?= htmlspecialchars($kelas['hari'] ?? 'Belum ditentukan') ?>, <?= $kelas['jam_mulai'] ? date('H:i', strtotime($kelas['jam_mulai'])) : '--:--' ?> - <?= $kelas['jam_selesai'] ? date('H:i', strtotime($kelas['jam_selesai'])) : '--:--' ?> WIB</span>
                        </div>
                    </div>
                    <div class="materi-item">
                        <div>
                            <h4 style="margin: 0 0 0.25rem 0; color: #1e293b;">Lokasi Ruangan</h4>
                            <span class="evaluasi-tanggal-kumpul">📍 <?= htmlspecialchars($kelas['ruangan'] ?? 'Belum ditentukan') ?></span>
                        </div>
                    </div>
                </div>

            <?php elseif ($tab_aktif === 'materi'): ?>
                <h3 style="margin-top: 0; margin-bottom: 1.5rem; color: #1e293b;">Daftar Materi Kuliah</h3>
                <div class="materi-list-container">
                    <?php if (!empty($daftar_materi)): ?>
                        <?php foreach ($daftar_materi as $materi): ?>
                            <div class="materi-item">
                                <div>
                                    <h4 style="margin: 0; color: #1e293b;"><?= htmlspecialchars($materi['judul_materi']) ?></h4>
                                </div>
                                <a href="../../assets/file_materi/<?= htmlspecialchars($materi['nama_file']) ?>" download class="btn-detail-tugas">📥 Download</a>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="grid-empty-notice">Belum ada materi kuliah yang dibagikan oleh dosen.</div>
                    <?php endif; ?>
                </div>

            <?php elseif ($tab_aktif === 'tugas'): ?>
                <h3 style="margin-top: 0; margin-bottom: 1.5rem; color: #1e293b;">Daftar Tugas Aktif</h3>
                <div class="tugas-list-container">
                    <?php if (!empty($daftar_tugas)): ?>
                        <?php foreach ($daftar_tugas as $tugas): ?>
                            <div class="tugas-item">
                                <div>
                                    <h4 style="margin: 0 0 0.25rem 0; color: #1e293b;"><?= htmlspecialchars($tugas['judul_tugas']) ?></h4>
                                    <span style="font-size: 0.8rem; color: #ef4444; font-weight: 600;">⏰ Batas Pengumpulan: <?= date('d M Y, H:i', strtotime($tugas['deadline'])) ?> WIB</span>
                                </div>
                                <a href="tugas_detail.php?id=<?= $tugas['id'] ?>" class="btn-submit" style="margin: 0; padding: 0.5rem 1rem; font-size: 0.85rem; text-decoration: none; text-align: center;">Kumpulkan Tugas</a>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="grid-empty-notice">Hore! Belum ada tugas kuliah di kelas ini.</div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

        </div>
    </main>
</div>

<?php include '../../includes/footer.php'; ?>