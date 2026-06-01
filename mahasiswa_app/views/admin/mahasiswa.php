<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user_role'] !== 'admin') { header("Location: ../auth/login.php"); exit(); }
require_once '../../library/opendb.php';
include '../../includes/header.php';

$mahasiswa = $pdo->query("SELECT id, username, nama FROM users WHERE role = 'mahasiswa' ORDER BY username ASC")->fetchAll();
?>
<link rel="stylesheet" href="../../assets/css/base.css ?>">
<link rel="stylesheet" href="../../assets/css/matkul-materi.css ?>" >
<div class="dashboard-container">
    <?php include '../../includes/sidebar_admin.php'; ?>
    <main class="main-content">
        <h2>Kelola Data Mahasiswa</h2>
        <table class="table-box">
            <thead>
                <tr>
                    <th>NRP</th>
                    <th>Nama</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($mahasiswa as $mhs): ?>
                <tr>
                    <td><?= htmlspecialchars($mhs['username']) ?></td>
                    <td><?= htmlspecialchars($mhs['nama']) ?></td>
                    <td>
                        <form action="mahasiswa_edit_form.php" method="GET" style="display:inline;">
                            <input type="hidden" name="id" value="<?= $mhs['id'] ?>">
                            <button type="submit" class="btn-action btn-edit">Edit</button>
                        </form>
                        <a href="../../actions/admin/mahasiswa_delete.php?id=<?= $mhs['id'] ?>" class="btn-action btn-del" onclick="return confirm('Hapus mahasiswa ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>
</div>