<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user_role'] !== 'admin') { 
    header("Location: ../auth/login.php"); 
    exit(); 
}
require_once '../../library/opendb.php';
include '../../includes/header.php';

$tahun_aktif = isset($_GET['year']) ? (int)$_GET['year'] : (int)date('Y');
$bulan_aktif = isset($_GET['month']) ? (int)$_GET['month'] : (int)date('n');

$waktu_pertama = mktime(0, 0, 0, $bulan_aktif, 1, $tahun_aktif);
$nama_bulan    = date('F', $waktu_pertama);
$jumlah_hari   = date('t', $waktu_pertama);
$hari_kosong   = date('N', $waktu_pertama) - 1; 

$tanggal_mulai = "$tahun_aktif-" . str_pad($bulan_aktif, 2, '0', STR_PAD_LEFT) . "-01";
$tanggal_selesai = "$tahun_aktif-" . str_pad($bulan_aktif, 2, '0', STR_PAD_LEFT) . "-$jumlah_hari";

$stmt_l = $pdo->prepare("SELECT tanggal, keterangan FROM kalender_nasional WHERE tanggal BETWEEN ? AND ?");
$stmt_l->execute([$tanggal_mulai, $tanggal_selesai]);
$daftar_libur = $stmt_l->fetchAll(PDO::FETCH_GROUP|PDO::FETCH_ASSOC);

$libur_semua = $pdo->query("SELECT * FROM kalender_nasional ORDER BY tanggal ASC")->fetchAll(PDO::FETCH_ASSOC);

$prev_month = $bulan_aktif - 1; $prev_year = $tahun_aktif;
if ($prev_month == 0) { $prev_month = 12; $prev_year--; }

$next_month = $bulan_aktif + 1; $next_year = $tahun_aktif;
if ($next_month == 13) { $next_month = 1; $next_year++; }
?>

<link rel="stylesheet" href="/pemrogramanweb/mahasiswa_app/assets/css/base.css?v=<?= time(); ?>">
<link rel="stylesheet" href="/pemrogramanweb/mahasiswa_app/assets/css/matkul-materi.css?v=<?= time(); ?>">
<link rel="stylesheet" href="/pemrogramanweb/mahasiswa_app/assets/css/kalender.css?v=<?= time(); ?>">
<link rel="stylesheet" href="/pemrogramanweb/mahasiswa_app/assets/css/detail-matkul.css?v=<?= time(); ?>">

<div class="dashboard-container">
    <?php include '../../includes/sidebar_admin.php'; ?>

    <main class="main-content">
        <div class="dashboard-header-block">
            <h2>📅 Kalender Akademik & Hari Besar</h2>
            <p class="matkul-header-info">Kelola agenda libur nasional dan pantau penanggalan akademik di sini.</p>
        </div>

        <div class="calendar-master-card" style="margin-bottom: 2.5rem;">
            <div class="calendar-nav-bar">
                <a href="?month=<?= $prev_month ?>&year=<?= $prev_year ?>" class="btn-nav">◀</a>
                <span class="calendar-title-text"><?= $nama_bulan . " " . $tahun_aktif ?></span>
                <a href="?month=<?= $next_month ?>&year=<?= $next_year ?>" class="btn-nav">▶</a>
            </div>

            <div class="calendar-grid-wrapper">
                <div class="day-name-header">Mon</div>
                <div class="day-name-header">Tue</div>
                <div class="day-name-header">Wed</div>
                <div class="day-name-header">Thu</div>
                <div class="day-name-header">Fri</div>
                <div class="day-name-header">Sat</div>
                <div class="day-name-header">Sun</div>

                <?php for ($i = 0; $i < $hari_kosong; $i++): ?>
                    <div class="date-cell date-empty"></div> <!--hari sebelum tgl 1-->
                <?php endfor; ?>

                <?php for ($hari = 1; $hari <= $jumlah_hari; $hari++): ?> <!--print 1 bulan angka-->
                    <?php 
                    $timestamp_hari = mktime(0, 0, 0, $bulan_aktif, $hari, $tahun_aktif);
                    $date_string = date('Y-m-d', $timestamp_hari);
                    $is_today = ($date_string === date('Y-m-d')) ? 'is-today' : '';
                    ?>
                    
                    <div class="date-cell <?= $is_today ?>">
                        <span class="date-number-label"><?= $hari ?></span>
                        <div class="events-inside-container">
                            <?php if (isset($daftar_libur[$date_string])): ?>
                                <?php foreach ($daftar_libur[$date_string] as $l): ?>
                                    <div class="event-pill event-holiday" title="<?= htmlspecialchars($l['keterangan']) ?>">
                                        🛑 <?= htmlspecialchars($l['keterangan']) ?>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-top: 2rem;">
            
            <div class="content-card" style="padding: 2rem;">
                <h3 style="margin-top: 0; margin-bottom: 1.25rem; color: #1e293b;">🛠️ Tambah Hari Libur</h3>
                <form action="../../actions/admin/kalender_create.php" method="POST">
                    <div class="input-group">
                        <label style="font-weight: 600; color: #475569;">Tanggal Libur</label>
                        <input type="date" name="tanggal" class="input-item" style="width: 100%;" required> <!--input tanggal-->
                    </div>
                    
                    <div class="input-group" style="margin-top: 1rem;">
                        <label style="font-weight: 600; color: #475569;">Keterangan / Nama Libur</label>
                        <input type="text" name="keterangan" class="input-item" style="width: 100%;" placeholder="Contoh: Idul Fitri, Tahun Baru" required>
                    </div>

                    <button type="submit" class="btn-submit" style="margin: 1.5rem 0 0 0; width: 100%; background: #185410;">💾 Simpan Tanggal Merah</button>
                </form>
            </div>

            <div class="content-card" style="padding: 2rem;">
                <h3 style="margin-top: 0; margin-bottom: 1.25rem; color: #1e293b;">📋 Daftar Tanggal Merah Terdata</h3>
                <div class="materi-list-container" style="max-height: 290px; overflow-y: auto; padding-right: 0.25rem;">
                    <?php if (!empty($libur_semua)): ?>
                        <?php foreach ($libur_semua as $l): ?>
                            <div class="materi-item" style="padding: 0.75rem 1rem;">
                                <div>
                                    <strong style="color: #dc2626;"><?= date('d M Y', strtotime($l['tanggal'])) ?></strong>
                                    <span style="color: #334155; margin-left: 0.5rem;">- <?= htmlspecialchars($l['keterangan']) ?></span>
                                </div>
                                <a href="../../actions/admin/kalender_delete.php?id=<?= $l['id'] ?>" 
                                   onclick="return confirm('Hapus tanggal merah ini?');" 
                                   style="color: #ef4444; font-weight: 600; text-decoration: none; font-size: 0.85rem;">
                                   Hapus
                                </a>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="grid-empty-notice">Belum ada data tanggal merah nasional.</div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </main>
</div>

<?php include '../../includes/footer.php'; ?>