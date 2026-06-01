<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user_role'] !== 'admin' && $_SESSION['user_role'] !== 'dosen') { 
    header("Location: ../auth/login.php"); 
    exit(); 
}
require_once '../../library/opendb.php';
include '../../includes/header.php';

$kelas_id = $_GET['id'] ?? 0;
$dosen_id = $_SESSION['user']['id'];

$stmt_kelas = $pdo->prepare("
    SELECT k.id, k.mata_kuliah, jk.hari, jk.jam_mulai, jk.jam_selesai, jk.ruangan 
    FROM kelas k
    LEFT JOIN jadwal_kuliah jk ON k.id = jk.kelas_id
    WHERE k.id = ? AND k.dosen_id = ?
");
$stmt_kelas->execute([$kelas_id, $dosen_id]);
$kelas = $stmt_kelas->fetch();

if (!$kelas) {
    header("Location: dashboard.php");
    exit();
}

$stmt_materi = $pdo->prepare("SELECT id, judul_materi, nama_file FROM materi_kuliah WHERE kelas_id = ? ORDER BY id DESC");
$stmt_materi->execute([$kelas_id]);
$daftar_materi = $stmt_materi->fetchAll(PDO::FETCH_ASSOC);

$stmt_tugas = $pdo->prepare("SELECT id, judul_tugas, deadline FROM tugas_kuliah WHERE kelas_id = ? ORDER BY id DESC");
$stmt_tugas->execute([$kelas_id]);
$daftar_tugas = $stmt_tugas->fetchAll(PDO::FETCH_ASSOC);

$stmt_mhs = $pdo->prepare("
    SELECT u.username as nrp, u.nama 
    FROM kelas_mahasiswa km
    JOIN users u ON km.mahasiswa_id = u.id
    WHERE km.kelas_id = ?
    ORDER BY u.username ASC
");
$stmt_mhs->execute([$kelas_id]);
$daftar_mahasiswa = $stmt_mhs->fetchAll(PDO::FETCH_ASSOC);

$tab_aktif = $_GET['tab'] ?? 'materi';
?>

<link rel="stylesheet" href="/pemrogramanweb/mahasiswa_app/assets/css/base.css?v=<?= time(); ?>">
<link rel="stylesheet" href="/pemrogramanweb/mahasiswa_app/assets/css/matkul-materi.css?v=<?= time(); ?>">
<link rel="stylesheet" href="/pemrogramanweb/mahasiswa_app/assets/css/detail-matkul.css?v=<?= time(); ?>">

<div class="dashboard-container">
    <?php include '../../includes/sidebar_dosen.php'; ?>

    <main class="main-content">
        <div style="margin-bottom: 2rem;">
            <a href="dashboard.php" style="text-decoration: none; color: var(--primary); font-weight: 600; font-size: 0.9rem;">← Kembali ke Dashboard</a>
            <h2 style="margin-top: 0.5rem; color: #1e293b;"><?= htmlspecialchars($kelas['mata_kuliah']) ?></h2>
            <p class="matkul-header-info">
                📅 <?= htmlspecialchars($kelas['hari'] ?? 'Belum diatur') ?> | 🕒 <?= $kelas['jam_mulai'] ? date('H:i', strtotime($kelas['jam_mulai'])) : '--:--' ?> - <?= $kelas['jam_selesai'] ? date('H:i', strtotime($kelas['jam_selesai'])) : '--:--' ?> | 📍 Ruang: <?= htmlspecialchars($kelas['ruangan'] ?? '-') ?>
            </p>
        </div>

        <div class="tab-menu-container">
            <a href="?id=<?= $kelas_id ?>&tab=materi" class="tab-menu-link <?= $tab_aktif === 'materi' ? 'active' : 'inactive' ?>">📁 Materi Kuliah</a>
            <a href="?id=<?= $kelas_id ?>&tab=tugas" class="tab-menu-link <?= $tab_aktif === 'tugas' ? 'active' : 'inactive' ?>">📝 Tugas Kelas</a>
            <a href="?id=<?= $kelas_id ?>&tab=mahasiswa" class="tab-menu-link <?= $tab_aktif === 'mahasiswa' ? 'active' : 'inactive' ?>">👥 Mahasiswa (<?= count($daftar_mahasiswa) ?>)</a>
        </div>

        <div class="content-card" style="padding: 2rem;">
            
            <?php if ($tab_aktif === 'materi'): ?>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                    <h3 style="margin: 0; color: #1e293b;">Daftar Materi</h3>
                    <a href="materi_tambah.php?kelas_id=<?= $kelas_id ?>" class="btn-submit" style="margin: 0; padding: 0.6rem 1.2rem; font-size: 0.9rem;">+ Unggah Materi Baru</a>
                </div>

                <div class="materi-list-container">
                    <?php if (!empty($daftar_materi)): ?>
                        <?php foreach ($daftar_materi as $materi): ?>
                            <div class="materi-item">
                                <div>
                                    <h4 style="margin: 0; color: #1e293b;"><?= htmlspecialchars($materi['judul_materi']) ?></h4>
                                </div>
                                <a href="../../file_materi/<?= htmlspecialchars($materi['nama_file']) ?>" download class="btn-detail-tugas" style="margin: 0; padding: 0.5rem 1rem; font-size: 0.85rem; text-align: center; text-decoration: none;">📥 Download</a>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div style="text-align: center; color: #94a3b8; padding: 2rem;">Belum ada materi kuliah yang diunggah.</div>
                    <?php endif; ?>
                </div>

            <?php elseif ($tab_aktif === 'tugas'): ?>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                    <h3 style="margin: 0; color: #1e293b;">Daftar Tugas Kuliah</h3>
                    <a href="tugas_tambah.php?kelas_id=<?= $kelas_id ?>" class="btn-submit" style="margin: 0; padding: 0.6rem 1.2rem; font-size: 0.9rem;">+ Buat Tugas Baru</a>
                </div>

                <div class="tugas-list-container">
                    <?php if (!empty($daftar_tugas)): ?>
                        <?php foreach ($daftar_tugas AS $tugas): ?>
                            <div class="tugas-item">
                                <div>
                                    <h4 style="margin: 0 0 0.25rem 0; color: #1e293b;"><?= htmlspecialchars($tugas['judul_tugas']) ?></h4>
                                    <span style="font-size: 0.8rem; color: #ef4444; font-weight: 600;">⏰ Batas Pengumpulan: <?= date('d M Y, H:i', strtotime($tugas['deadline'])) ?> WIB</span>
                                </div>
                                <a href="tugas_evaluasi.php?id=<?= $tugas['id'] ?>" class="btn-lihat-materi" style="margin: 0; padding: 0.5rem 1rem; font-size: 0.85rem; text-decoration: none; background: var(--primary); color:#fff; border-radius:6px;">🔍 Cek Pengumpulan</a>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div style="text-align: center; color: #94a3b8; padding: 2rem;">Belum ada tugas kuliah di kelas ini.</div>
                    <?php endif; ?>
                </div>

            <?php elseif ($tab_aktif === 'mahasiswa'): ?>
                <h3 style="margin-top: 0; margin-bottom: 1.5rem; color: #1e293b;">Mahasiswa Terdaftar</h3>
                
                <?php if (!empty($daftar_mahasiswa)): ?>
                    <table class="mhs-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NRP</th>
                                <th>Nama Lengkap</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($daftar_mahasiswa as $mhs): ?>
                                <tr>
                                    <td style="color: #64748b;"><?= $no++ ?></td>
                                    <td style="font-weight: 600; color: var(--primary);"><?= htmlspecialchars($mhs['nrp']) ?></td>
                                    <td style="color: #1e293b;"><?= htmlspecialchars($mhs['nama']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div style="text-align: center; color: #94a3b8; padding: 2rem;">Belum ada mahasiswa yang masuk ke kelas ini.</div>
                <?php endif; ?>

            <?php endif; ?>

        </div>
    </main>
</div>

<?php include '../../includes/footer.php'; ?>