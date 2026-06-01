<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user_role'] !== 'dosen') { header("Location: ../auth/login.php"); exit(); }
require_once '../../library/opendb.php';
include '../../includes/header.php';

$dosen_id = $_SESSION['user']['id'];
$stmt = $pdo->prepare("SELECT * FROM kelas WHERE dosen_id = ?");
$stmt->execute([$dosen_id]);
$kelas = $stmt->fetchAll();

$stmt_jadwal = $pdo->prepare("SELECT j.*, k.nama_kelas, k.mata_kuliah FROM jadwal_kuliah j JOIN kelas k ON j.kelas_id = k.id WHERE k.dosen_id = ? ORDER BY j.id DESC");
$stmt_jadwal->execute([$dosen_id]);
$jadwal = $stmt_jadwal->fetchAll();
?>
<link rel="stylesheet" href="../../assets/css/base.css ?>">
<link rel="stylesheet" href="../../assets/css/matkul-materi.css ?>" >
<div class="dashboard-container">
    <?php include '../../includes/sidebar_dosen.php'; ?>
    <main class="main-content">
        <h2>Kelola Jadwal Perkuliahan</h2>
        <div class="layout-box">
            <div class="box">
                <h3>Tentukan Jadwal</h3>
                <form action="../../actions/dosen/jadwal_create.php" method="POST">
                    <label>Pilih Kelas</label>
                    <select name="kelas_id" class="input-item" required>
                        <?php foreach($kelas as $k): ?>
                            <option value="<?= $k['id'] ?>"><?= htmlspecialchars($k['nama_kelas']) ?> - <?= htmlspecialchars($k['mata_kuliah']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <label>Hari</label>
                    <select name="hari" class="input-item" required>
                        <option value="Senin">Senin</option>
                        <option value="Selasa">Selasa</option>
                        <option value="Rabu">Rabu</option>
                        <option value="Kamis">Kamis</option>
                        <option value="Jumat">Jumat</option>
                    </select>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                        <div>
                            <label>Jam Mulai</label>
                            <input type="time" name="jam_mulai" class="input-item" required>
                        </div>
                        <div>
                            <label>Jam Selesai</label>
                            <input type="time" name="jam_selesai" class="input-item" required>
                        </div>
                    </div>
                    <label>Ruangan</label>
                    <input type="text" name="ruangan" class="input-item" placeholder="Contoh: Lab Jaringan" required>
                    <button type="submit" class="btn-go">Simpan Jadwal</button>
                </form>
            </div>
            <div class="box">
                <h3>Agenda Jadwal Aktif</h3>
                <div style="margin-top: 1rem;">
                    <?php foreach ($jadwal as $j): ?>
                        <div class="item-list">
                            <div>
                                <small style="color: #6b7280; font-weight: 700;"><?= htmlspecialchars($j['nama_kelas']) ?> | <?= htmlspecialchars($j['hari']) ?></small>
                                <b style="display: block; font-size: 1rem; margin-top: 2px;"><?= htmlspecialchars($j['mata_kuliah']) ?> (<?= substr($j['jam_mulai'], 0, 5) ?> - <?= substr($j['jam_selesai'], 0, 5) ?>)</b>
                                <small style="color: #4f46e5; display:block; font-weight:600; margin-top:2px;">Ruang: <?= htmlspecialchars($j['ruangan']) ?></small>
                            </div>
                            <a href="../../actions/dosen/jadwal_delete.php?id=<?= $j['id'] ?>" class="btn-action btn-del" onclick="return confirm('Hapus jadwal ini?')">Hapus</a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </main>
</div>