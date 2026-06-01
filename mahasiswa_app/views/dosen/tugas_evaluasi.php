<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user_role'] !== 'admin' && $_SESSION['user_role'] !== 'dosen') { 
    header("Location: ../auth/login.php"); 
    exit(); 
}
require_once '../../library/opendb.php';
include '../../includes/header.php';

$tugas_id = $_GET['id'] ?? 0;
$dosen_id = $_SESSION['user']['id'];

$stmt_tugas = $pdo->prepare("
    SELECT t.id, t.judul_tugas, t.deadline, k.id as kelas_id, k.mata_kuliah 
    FROM tugas_kuliah t
    JOIN kelas k ON t.kelas_id = k.id
    WHERE t.id = ? AND k.dosen_id = ?
");
$stmt_tugas->execute([$tugas_id, $dosen_id]);
$tugas = $stmt_tugas->fetch();

if (!$tugas) {
    header("Location: dashboard.php");
    exit();
}

$stmt_evaluasi = $pdo->prepare("
    SELECT u.username as nrp, u.nama, 
           p.id as pengumpulan_id, p.nama_file
    FROM kelas_mahasiswa km
    JOIN users u ON km.mahasiswa_id = u.id
    LEFT JOIN pengumpulan_tugas p ON km.mahasiswa_id = p.mahasiswa_id AND p.tugas_id = ?
    WHERE km.kelas_id = ?
    ORDER BY u.username ASC
");
$stmt_evaluasi->execute([$tugas_id, $tugas['kelas_id']]);
$daftar_pengumpulan = $stmt_evaluasi->fetchAll(PDO::FETCH_ASSOC);
?>

<link rel="stylesheet" href="/pemrogramanweb/mahasiswa_app/assets/css/base.css?v=<?= time(); ?>">
<link rel="stylesheet" href="/pemrogramanweb/mahasiswa_app/assets/css/matkul-materi.css?v=<?= time(); ?>">
<link rel="stylesheet" href="/pemrogramanweb/mahasiswa_app/assets/css/detail-matkul.css?v=<?= time(); ?>">

<div class="dashboard-container">
    <?php include '../../includes/sidebar_dosen.php'; ?>

    <main class="main-content">
        <div style="margin-bottom: 2rem;">
            <a href="matkul_detail.php?id=<?= $tugas['kelas_id'] ?>&tab=tugas" style="text-decoration: none; color: var(--primary); font-weight: 600; font-size: 0.9rem;">← Kembali ke Daftar Tugas</a>
            <h2 style="margin-top: 0.5rem; color: #1e293b;">Evaluasi: <?= htmlspecialchars($tugas['judul_tugas']) ?></h2>
            <p class="matkul-header-info">
                📚 Mata Kuliah: <strong><?= htmlspecialchars($tugas['mata_kuliah']) ?></strong> | ⏰ Batas: <span style="color: #ef4444; font-weight: 600;"><?= date('d M Y, H:i', strtotime($tugas['deadline'])) ?> WIB</span>
            </p>
        </div>

        <div class="content-card" style="padding: 2rem;">
            <h3 style="margin-top: 0; margin-bottom: 1.5rem; color: #1e293b;">Status Pengumpulan Mahasiswa</h3>

            <?php if (!empty($daftar_pengumpulan)): ?>
                <table class="mhs-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NRP</th>
                            <th>Nama Lengkap</th>
                            <th>Status / File Tugas</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($daftar_pengumpulan as $row): ?>
                            <tr>
                                <td style="color: #64748b;"><?= $no++ ?></td>
                                <td style="font-weight: 600; color: var(--primary);"><?= htmlspecialchars($row['nrp']) ?></td>
                                <td style="color: #1e293b;"><?= htmlspecialchars($row['nama']) ?></td>
                                
                                <td>
                                    <?php if (!empty($row['nama_file'])): ?>
                                        <a href="../../assets/file_tugas/<?= htmlspecialchars($tugas['nama_file']) ?>" download>📥 Download Jawaban</a>
                                        <span class="evaluasi-badge-belum">Belum mengumpulkan</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div style="text-align: center; color: #94a3b8; padding: 2rem;">Belum ada mahasiswa yang terdaftar di kelas ini.</div>
            <?php endif; ?>
        </div>
    </main>
</div>

<?php include '../../includes/footer.php'; ?>