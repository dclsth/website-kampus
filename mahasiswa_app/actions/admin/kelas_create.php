<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../../views/auth/login.php");
    exit();
}
require_once '../../library/opendb.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_kelas = trim($_POST['nama_kelas']);
    $mata_kuliah = trim($_POST['mata_kuliah']);
    $dosen_id = $_POST['dosen_id'];

    try {
        $sql = "INSERT INTO kelas (nama_kelas, mata_kuliah, dosen_id) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nama_kelas, $mata_kuliah, $dosen_id]);
        header("Location: ../../views/admin/kelas.php?status=kelas_sukses");
        exit();
    } catch (PDOException $e) {
        die("Gagal membuat kelas: " . $e->getMessage());
    }
}