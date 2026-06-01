<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user_role'] !== 'mahasiswa') { header("Location: ../auth/login.php"); exit(); }
require_once '../../library/opendb.php';
include '../../includes/header.php';

$tugas_id = $_GET['id'] ?? 0;
$mhs_id = $_SESSION['user']['id'];

// Mengambil data detail tugas
$stmt_t = $pdo->prepare("SELECT t.*, k.mata_kuliah FROM tugas_kuliah t JOIN kelas k ON t.kelas_id = k.id WHERE t.id = ?");
$stmt_t->execute([$tugas_id]);
$tugas = $stmt_t->fetch();

// Mengambil data status pengumpulan berkas mahasiswa (termasuk kolom waktu_submit)
$stmt_s = $pdo->prepare("SELECT id, nama_file, waktu_submit FROM pengumpulan_tugas WHERE tugas_id = ? AND mahasiswa_id = ? LIMIT 1");
$stmt_s->execute([$tugas_id, $mhs_id]);
$submission = $stmt_s->fetch();

$sudah_submit = !empty($submission);
?>
<link rel="stylesheet" href="../../assets/css/base.css?v=<?= time(); ?>">
<link rel="stylesheet" href="../../assets/css/tugas.css?v=<?= time(); ?>">

<div class="dashboard-container">
    <?php include '../../includes/sidebar_user.php'; ?>
    
    <main class="main-content">
        <a href="tugas_all.php" class="back-link">📋 Kembali ke Daftar</a>
        
        <div class="detail-box">
            <h2><?= htmlspecialchars($tugas['judul_tugas'] ?? '') ?></h2>
            <div class="tugas-matkul" style="margin-top: 5px; margin-bottom: 1.5rem;">
                <?= htmlspecialchars($tugas['mata_kuliah'] ?? '') ?>
            </div>
            
            <p style="color: #475569; font-size: 0.95rem; line-height: 1.6; margin-bottom: 2rem;">
                <?= nl2br(htmlspecialchars($tugas['deskripsi'] ?? '')) ?>
            </p>

            <?php if ($sudah_submit): ?>
                <div class="status-alert done">
                    <span>✅</span>
                    <div>
                        <strong>Tugas Sudah Dikumpulkan</strong>
                        <span style="font-size: 0.8rem; display: block; font-weight: 500; color: #047857; margin-top: 2px;">
                            Pada: <?= date('d M Y, H:i', strtotime($submission['waktu_submit'])) ?> WIB
                        </span>
                    </div>
                </div>

                <div style="background: #ffffff; border: 1px solid var(--border); padding: 1.25rem; border-radius: 14px; margin-bottom: 1.5rem; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.01);">
                    <span style="color: #1e293b; font-weight: 600; font-size: 0.9rem; word-break: break-all; padding-right: 15px;">
                        📄 <?= htmlspecialchars($submission['nama_file']) ?>
                    </span>
                    
                    <div style="display: flex; align-items: center; gap: 12px; flex-shrink: 0;">
                        <a href="../../file_tugas/<?= htmlspecialchars($submission['nama_file']) ?>" download class="btn-download-file">
                            📥 Unduh
                        </a>
                        
                        <a href="../../actions/user/tugas_delete.php?id=<?= $submission['id'] ?>&tugas_id=<?= $tugas_id ?>" 
                           style="color: #ef4444; font-weight: 700; text-decoration: none; font-size: 0.85rem; padding: 0.5rem 0.75rem; border-radius: 8px; transition: background 0.2s;"
                           onclick="return confirm('Apakah Anda yakin ingin membatalkan pengumpulan tugas ini?')">
                           Batal
                        </a>
                    </div>
                </div>

            <?php else: ?>
                <div class="status-alert empty">
                    <span>⏳</span>
                    <div><strong>Belum Ada Kiriman File</strong></div>
                </div>
                
                <form action="../../actions/user/tugas_upload.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="tugas_id" value="<?= $tugas_id ?>">
                    
                    <div class="upload-box" onclick="document.getElementById('file_praktikum').click();">
                        <input type="file" name="file_praktikum" id="file_praktikum" hidden required onchange="document.getElementById('lbl').textContent = '📄 ' + this.files[0].name;">
                        <span id="lbl" style="font-weight: 600; color: #475569;">Klik untuk memilih file pengumpulan</span>
                        <p style="margin: 8px 0 0 0; color: #94a3b8; font-size: 0.75rem;">Format Bebas (Max 2MB)</p>
                    </div>
                    
                    <button type="submit" name="submit_tugas" class="btn-submit">Kirim Sekarang</button>
                </form>
            <?php endif; ?>
        </div>
    </main>
</div>

<?php include '../../includes/footer.php'; ?>