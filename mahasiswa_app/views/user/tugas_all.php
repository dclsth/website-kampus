<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user_role'] !== 'mahasiswa') { header("Location: ../auth/login.php"); exit(); }
require_once '../../library/opendb.php';
include '../../includes/header.php';

$mhs_id = $_SESSION['user']['id'];

// Query yang sudah benar menggunakan p.waktu_submit sesuai database kamu
$query = "SELECT t.id, t.judul_tugas, t.deadline, k.mata_kuliah, p.waktu_submit AS tanggal_submit
          FROM tugas_kuliah t
          JOIN kelas k ON t.kelas_id = k.id
          JOIN kelas_mahasiswa km ON k.id = km.kelas_id
          LEFT JOIN pengumpulan_tugas p ON t.id = p.tugas_id AND p.mahasiswa_id = ?
          WHERE km.mahasiswa_id = ? 
          ORDER BY t.deadline ASC";

$stmt = $pdo->prepare($query);
$stmt->execute([$mhs_id, $mhs_id]);
$tugas = $stmt->fetchAll();
?>

<!-- Perbaikan typo pada pemanggilan link tag CSS dan penambahan auto-refresh cache (?v=time) -->
<link rel="stylesheet" href="../../assets/css/base.css?v=<?= time(); ?>">
<link rel="stylesheet" href="../../assets/css/tugas.css?v=<?= time(); ?>">

<div class="dashboard-container">
    <?php include '../../includes/sidebar_user.php'; ?>
    
    <main class="main-content">
        <h2>Semua Tugas Aktif</h2>
        
        <div class="tugas-grid">
            <?php foreach ($tugas as $t): ?>
                <?php 
                    // Cek status pengumpulan tugas
                    $sudah_submit = !empty($t['tanggal_submit']); 
                    
                    // Format waktu deadline & submit
                    $deadline_formatted = date('d M, H:i', strtotime($t['deadline']));
                    $submit_formatted = $sudah_submit ? date('d M Y, H:i', strtotime($t['tanggal_submit'])) : '';
                ?>
                
                <!-- Jika sudah dikumpulkan, border kiri otomatis berubah jadi hijau emerald PENS -->
                <div class="content-card" <?= $sudah_submit ? 'style="border-left-color: #00a36c !important;"' : '' ?>>
                    <div>
                        <!-- Menggunakan class typography baru agar warna font menyatu indah -->
                        <div class="tugas-matkul"><?= htmlspecialchars($t['mata_kuliah']) ?></div>
                        <div class="tugas-judul"><?= htmlspecialchars($t['judul_tugas']) ?></div>
                        <div class="tugas-deadline">⏳ Batas: <?= $deadline_formatted ?></div>
                    </div>
                    
                    <!-- Menampilkan Info Waktu & Jam Submit Tepat di Atas Tombol Detail -->
                    <?php if ($sudah_submit): ?>
                        <div class="status-submit-badge sudah-kumpul">
                            ✓ Sudah Dikumpulkan
                            <span>Pada: <?= $submit_formatted ?> WIB</span>
                        </div>
                    <?php else: ?>
                        <div class="status-submit-badge belum-kumpul">
                            ⚠️ Belum Mengumpulkan
                        </div>
                    <?php endif; ?>
                    
                    <div>
                        <!-- ID Tugas dialihkan menjadi dinamis sesuai data aslinya di database -->
                        <a href="tugas_detail.php?id=<?= $t['id'] ?>" class="btn-detail-tugas">Detail Tugas</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </main>
</div>

<?php include '../../includes/footer.php'; ?>