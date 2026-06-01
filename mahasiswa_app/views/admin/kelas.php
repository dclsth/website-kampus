<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user_role'] !== 'admin') { header("Location: ../auth/login.php"); exit(); }
require_once '../../library/opendb.php';
include '../../includes/header.php';

$kelas = $pdo->query("SELECT k.*, u.nama as nama_dosen FROM kelas k JOIN users u ON k.dosen_id = u.id")->fetchAll();
$dosen = $pdo->query("SELECT id, nama FROM users WHERE role = 'dosen'")->fetchAll();
$mahasiswa = $pdo->query("SELECT id, username, nama FROM users WHERE role = 'mahasiswa'")->fetchAll();
?>
<link rel="stylesheet" href="../../assets/css/base.css ?>">
<link rel="stylesheet" href="../../assets/css/matkul-materi.css ?>" >
<div class="dashboard-container">
    <?php include '../../includes/sidebar_admin.php'; ?>
    <main class="main-content">
        <h2>Kelola Kelas & Plotting</h2>
        <div class="form-grid">
            <div class="box">
                <h3>Buat Kelas Baru</h3>
                <form action="../../actions/admin/kelas_create.php" method="POST">
                    <label>Nama Kelas</label>
                    <input type="text" name="nama_kelas" class="input-item" placeholder="Contoh: 2 D4 IT A" required>
                    <label>Mata Kuliah</label>
                    <input type="text" name="mata_kuliah" class="input-item" placeholder="Nama Mata Kuliah" required>
                    <label>Pilih Dosen</label>
                    <select name="dosen_id" class="input-item" required>
                        <?php foreach($dosen as $d): ?>
                            <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['nama']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn-go">Buat Kelas</button>
                </form>
            </div>
            <div class="box">
                <h3>Plotting Mahasiswa</h3>
                <form action="../../actions/admin/plotting_create.php" method="POST">
                    <label>Pilih Kelas</label>
                    <select name="kelas_id" class="input-item" required>
                        <?php foreach($kelas as $k): ?>
                            <option value="<?= $k['id'] ?>"><?= htmlspecialchars($k['nama_kelas']) ?> - <?= htmlspecialchars($k['mata_kuliah']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <label>Pilih Mahasiswa</label>
                    <select name="mahasiswa_id" class="input-item" required>
                        <?php foreach($mahasiswa as $m): ?>
                            <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['username']) ?> - <?= htmlspecialchars($m['nama']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn-go">Daftarkan Mahasiswa</button>
                </form>
            </div>
        </div>
    </main>
</div>