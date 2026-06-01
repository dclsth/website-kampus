<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user_role'] !== 'admin') { 
    header("Location: ../auth/login.php"); 
    exit(); 
}
require_once '../../library/opendb.php';
include '../../includes/header.php';

$kelas_id = $_GET['id'] ?? 0;

$stmt_kelas = $pdo->prepare("SELECT k.id, k.mata_kuliah, u.nama as nama_dosen FROM kelas k LEFT JOIN users u ON k.dosen_id = u.id WHERE k.id = ?");
$stmt_kelas->execute([$kelas_id]);
$kelas = $stmt_kelas->fetch();

if (!$kelas) { header("Location: dashboard.php"); exit(); }

if (isset($_POST['hapus_mhs'])) {
    $mhs_id = $_POST['mahasiswa_id'];
    $stmt_del = $pdo->prepare("DELETE FROM kelas_mahasiswa WHERE kelas_id = ? AND mahasiswa_id = ?");
    $stmt_del->execute([$kelas_id, $mhs_id]);
    header("Location: kelas_edit.php?id=" . $kelas_id . "&status=mhs_terhapus");
    exit();
}

$stmt_materi = $pdo->prepare("SELECT id, judul_materi, nama_file FROM materi_kuliah WHERE kelas_id = ? ORDER BY id DESC");
$stmt_materi->execute([$kelas_id]);
$daftar_materi = $stmt_materi->fetchAll(PDO::FETCH_ASSOC);

$stmt_tugas = $pdo->prepare("SELECT id, judul_tugas, deadline FROM tugas_kuliah WHERE kelas_id = ? ORDER BY id DESC");
$stmt_tugas->execute([$kelas_id]);
$daftar_tugas = $stmt_tugas->fetchAll(PDO::FETCH_ASSOC);

$stmt_mhs = $pdo->prepare("
    SELECT u.id, u.username as nrp, u.nama 
    FROM kelas_mahasiswa km
    JOIN users u ON km.mahasiswa_id = u.id
    WHERE km.kelas_id = ? ORDER BY u.username ASC
");
$stmt_mhs->execute([$kelas_id]);
$daftar_mahasiswa = $stmt_mhs->fetchAll(PDO::FETCH_ASSOC);
?>

<link rel="stylesheet" href="/pemrogramanweb/mahasiswa_app/assets/css/base.css?v=<?= time(); ?>">
<link rel="stylesheet" href="/pemrogramanweb/mahasiswa_app/assets/css/matkul-materi.css?v=<?= time(); ?>">
<link rel="stylesheet" href="/pemrogramanweb/mahasiswa_app/assets/css/detail-matkul.css?v=<?= time(); ?>">

<div class="dashboard-container">
    <?php include '../../includes/sidebar_admin.php'; ?>

    <main class="main-content">
        <div class="dashboard-header-block">
            <a href="dashboard.php" style="text-decoration: none; color: var(--primary); font-weight: 600; font-size: 0.9rem;">← Kembali ke Dashboard</a>
            <h2 style="margin-top: 0.5rem; color: #1e293b;">Pengaturan Kelas: <?= htmlspecialchars($kelas['mata_kuliah']) ?></h2>
            <p class="matkul-header-info">Dosen Utama: <strong>👨‍🏫 <?= htmlspecialchars($kelas['nama_dosen'] ?? 'Belum ditentukan') ?></strong></p>
        </div>

        <div class="content-card" style="padding: 2rem; margin-bottom: 2rem;">
            <h3 style="margin-top: 0; color: #1e293b;">👥 Daftar Mahasiswa Terdaftar (<?= count($daftar_mahasiswa) ?>)</h3>
            <?php if (!empty($daftar_mahasiswa)): ?>
                <table class="mhs-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NRP</th>
                            <th>Nama Lengkap</th>
                            <th style="width: 120px; text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($daftar_mahasiswa as $mhs): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td style="font-weight: 600; color: var(--primary);"><?= htmlspecialchars($mhs['nrp']) ?></td>
                                <td><?= htmlspecialchars($mhs['nama']) ?></td>
                                <td style="text-align: center;">
                                    <form method="POST" onsubmit="return confirm('Keluarkan mahasiswa ini dari kelas?');" style="margin:0;">
                                        <input type="hidden" name="mahasiswa_id" value="<?= $mhs['id'] ?>">
                                        <button type="submit" name="hapus_mhs" class="evaluasi-badge-belum" style="background:none; border:none; cursor:pointer; font-size:0.85rem;">🚫 Depak</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="grid-empty-notice">Belum ada mahasiswa yang mengambil kelas ini.</div>
            <?php endif; ?>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 2.5rem;">
            <div class="content-card" style="padding: 2rem;">
                <h3 style="margin-top:0; color: #1e293b;">📁 File Materi Kuliah</h3>
                <div class="materi-list-container">
                    <?php if (!empty($daftar_materi)): ?>
                        <?php foreach ($daftar_materi as $mat): ?>
                            <div class="materi-item" style="padding: 0.75rem 1rem;">
                                <span style="font-size:0.9rem; color:#1e293b;"><?= htmlspecialchars($mat['judul_materi']) ?></span>
                                <a href="../../assets/file_materi/<?= htmlspecialchars($mat['nama_file']) ?>" download class="btn-detail-tugas">📥 Lihat</a>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="grid-empty-notice">Belum ada materi.</div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="content-card" style="padding: 2rem;">
                <h3 style="margin-top:0; color: #1e293b;">📝 List Tugas Kuliah</h3>
                <div class="tugas-list-container">
                    <?php if (!empty($daftar_tugas)): ?>
                        <?php foreach ($daftar_tugas as $tug): ?>
                            <div class="tugas-item" style="padding: 0.75rem 1rem;">
                                <div>
                                    <div style="font-size:0.9rem; font-weight:600; color:#1e293b;"><?= htmlspecialchars($tug['judul_tugas']) ?></div>
                                    <small style="color: #ef4444;">Batas: <?= date('d M Y', strtotime($tug['deadline'])) ?></small>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="grid-empty-notice">Belum ada tugas.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div style="text-align: right; margin-top: 2rem;">
            <button type="button" class="btn-danger-soft" onclick="bukaModal()">🗑️ Hapus Kelas</button>
        </div>
    </main>
</div>

<div class="modal-overlay" id="modalHapus">
    <div class="modal-box">
        <h3 style="margin-top: 0; color: #1e293b;">Konfirmasi Hapus</h3>
        <p style="color: #64748b; font-size: 0.95rem; line-height: 1.5; margin-top: 0.5rem;">Apakah Anda yakin ingin menghapus kelas <strong><?= htmlspecialchars($kelas['mata_kuliah']) ?></strong>? Semua data di dalamnya akan hilang permanen.</p>
        <div class="modal-buttons">
            <button type="button" class="btn-submit" style="background: #f1f5f9; color: #475569; margin: 0; padding: 0.6rem 1.2rem;" onclick="tutupModal()">Batal</button>
            <form action="kelas_hapus_action.php" method="POST" style="margin: 0;">
                <input type="hidden" name="kelas_id" value="<?= $kelas['id'] ?>">
                <button type="submit" name="hapus_kelas" class="btn-submit" style="background: #ef4444; color: #ffffff; margin: 0; padding: 0.6rem 1.2rem;">Ya, Hapus</button>
            </form>
        </div>
    </div>
</div>

<script>
function bukaModal() {
    document.getElementById("modalHapus").classList.add("show");
}
function tutupModal() {
    document.getElementById("modalHapus").classList.remove("show");
}
window.onclick = function(event) {
    const modal = document.getElementById("modalHapus");
    if (event.target === modal) {
        tutupModal();
    }
}
</script>

<?php include '../../includes/footer.php'; ?>