<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user_role'] !== 'mahasiswa') { header("Location: ../auth/login.php"); exit(); }
require_once '../../library/opendb.php';
include '../../includes/header.php';

$mhs_id = $_SESSION['user']['id'];

$tahun_aktif = isset($_GET['year']) ? (int)$_GET['year'] : (int)date('Y');
$bulan_aktif = isset($_GET['month']) ? (int)$_GET['month'] : (int)date('n');

$waktu_pertama = mktime(0, 0, 0, $bulan_aktif, 1, $tahun_aktif);
$nama_bulan    = date('F', $waktu_pertama);
$jumlah_hari   = date('t', $waktu_pertama);
$hari_kosong   = date('N', $waktu_pertama) - 1; 

$tanggal_mulai = "$tahun_aktif-" . str_pad($bulan_aktif, 2, '0', STR_PAD_LEFT) . "-01";
$tanggal_selesai = "$tahun_aktif-" . str_pad($bulan_aktif, 2, '0', STR_PAD_LEFT) . "-$jumlah_hari";

$stmt_t = $pdo->prepare("SELECT CAST(t.deadline AS DATE) as tanggal_deadline, t.id, t.judul_tugas, k.mata_kuliah 
                         FROM tugas_kuliah t 
                         JOIN kelas k ON t.kelas_id = k.id 
                         JOIN kelas_mahasiswa km ON k.id = km.kelas_id 
                         WHERE km.mahasiswa_id = ? AND CAST(t.deadline AS DATE) BETWEEN ? AND ?");
$stmt_t->execute([$mhs_id, $tanggal_mulai, $tanggal_selesai]);

$daftar_tugas = [];
while ($row = $stmt_t->fetch(PDO::FETCH_ASSOC)) {
    $daftar_tugas[$row['tanggal_deadline']][] = $row;
}

$stmt_k = $pdo->prepare("SELECT TRIM(jk.hari) as hari, jk.jam_mulai, jk.jam_selesai, jk.ruangan, k.mata_kuliah, k.id as kelas_id
                         FROM jadwal_kuliah jk
                         JOIN kelas k ON jk.kelas_id = k.id
                         JOIN kelas_mahasiswa km ON k.id = km.kelas_id
                         WHERE km.mahasiswa_id = ?");
$stmt_k->execute([$mhs_id]);
$jadwal_rutin = $stmt_k->fetchAll(PDO::FETCH_ASSOC);

$stmt_l = $pdo->prepare("SELECT tanggal, keterangan FROM kalender_nasional WHERE tanggal BETWEEN ? AND ?");
$stmt_l->execute([$tanggal_mulai, $tanggal_selesai]);
$daftar_libur = $stmt_l->fetchAll(PDO::FETCH_GROUP|PDO::FETCH_ASSOC);

$prev_month = $bulan_aktif - 1; $prev_year = $tahun_aktif;
if ($prev_month == 0) { $prev_month = 12; $prev_year--; }

$next_month = $bulan_aktif + 1; $next_year = $tahun_aktif;
if ($next_month == 13) { $next_month = 1; $next_year++; }
?>

<link rel="stylesheet" href="/pemrogramanweb/mahasiswa_app/assets/css/base.css?v=<?= time(); ?>">
<link rel="stylesheet" href="/pemrogramanweb/mahasiswa_app/assets/css/kalender.css?v=<?= time(); ?>">

<div class="dashboard-container">
    <?php include '../../includes/sidebar_user.php'; ?>

    <main class="main-content">
        <h2>📅 Kalender Akademik</h2>

        <div class="calendar-master-card">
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
                    <div class="date-cell date-empty"></div>
                <?php endfor; ?>

                <?php for ($hari = 1; $hari <= $jumlah_hari; $hari++): ?>
                    <?php 
                    $timestamp_hari = mktime(0, 0, 0, $bulan_aktif, $hari, $tahun_aktif);
                    $date_string = date('Y-m-d', $timestamp_hari);
                    
                    $nama_hari_inggris = date('l', $timestamp_hari);
                    $kamus_hari = [
                        'Monday'    => 'Senin',
                        'Tuesday'   => 'Selasa',
                        'Wednesday' => 'Rabu',
                        'Thursday'  => 'Kamis',
                        'Friday'    => 'Jumat',
                        'Saturday'  => 'Sabtu',
                        'Sunday'    => 'Minggu'
                    ];
                    $nama_hari_indonesia = $kamus_hari[$nama_hari_inggris];
                    
                    $is_today = ($date_string === date('Y-m-d')) ? 'is-today' : '';
                    ?>
                    
                    <div class="date-cell <?= $is_today ?>">
                        <span class="date-number-label"><?= $hari ?></span>
                        
                        <div class="events-inside-container">
                            <?php if (isset($daftar_libur[$date_string])): ?>
                                <?php foreach ($daftar_libur[$date_string] as $l): ?>
                                    <div class="event-pill event-holiday" title="<?= htmlspecialchars($l['keterangan']) ?>">🛑 <?= htmlspecialchars($l['keterangan']) ?></div>
                                <?php endforeach; ?>
                            <?php endif; ?>

                            <?php foreach ($jadwal_rutin as $jr): ?>
                                <?php 
                                $hari_db = strtolower(trim($jr['hari']));
                                if ($hari_db === strtolower($nama_hari_inggris) || $hari_db === strtolower($nama_hari_indonesia)): 
                                ?>
                                    <div class="event-pill event-class" title="Jam: <?= date('H:i', strtotime($jr['jam_mulai'])) ?> | Ruang: <?= htmlspecialchars($jr['ruangan']) ?>">
                                        💻 Kelas <?= htmlspecialchars($jr['mata_kuliah']) ?>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>

                            <?php if (isset($daftar_tugas[$date_string])): ?>
                                <?php foreach ($daftar_tugas[$date_string] as $t): ?>
                                    <a href="tugas_detail.php?id=<?= $t['id'] ?>" class="event-pill event-assignment" title="Detail Tugas: <?= htmlspecialchars($t['judul_tugas']) ?>">
                                        📝 Tugas <?= htmlspecialchars($t['mata_kuliah']) ?>
                                    </a>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>
        </div>
    </main>
</div>

<?php include '../../includes/footer.php'; ?>