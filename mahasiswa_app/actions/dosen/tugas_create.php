<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user_role'] !== 'dosen') {
    header("Location: ../../views/auth/login.php");
    exit();
}
require_once '../../library/opendb.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kelas_id = $_POST['kelas_id'];
    $judul_tugas = trim($_POST['judul_tugas']);
    $deskripsi = trim($_POST['deskripsi']);
    $deadline = $_POST['deadline'];

    try {
        $sql = "INSERT INTO tugas_kuliah (kelas_id, judul_tugas, deskripsi, deadline) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$kelas_id, $judul_tugas, $deskripsi, $deadline]);

        header("Location: ../../views/dosen/kelola_tugas.php?status=tugas_sukses");
        exit();
    } catch (PDOException $e) {
        die("Gagal menerbitkan tugas: " . $e->getMessage());
    }
}