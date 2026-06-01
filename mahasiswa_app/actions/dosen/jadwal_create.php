<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user_role'] !== 'dosen') {
    header("Location: ../../views/auth/login.php");
    exit();
}
require_once '../../library/opendb.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kelas_id = $_POST['kelas_id'];
    $hari = $_POST['hari'];
    $jam_mulai = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];
    $ruangan = trim($_POST['ruangan']);

    try {
        $sql = "INSERT INTO jadwal_kuliah (kelas_id, hari, jam_mulai, jam_selesai, ruangan) VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$kelas_id, $hari, $jam_mulai, $jam_selesai, $ruangan]);

        header("Location: ../../views/dosen/kelola_jadwal.php?status=jadwal_sukses");
        exit();
    } catch (PDOException $e) {
        die("Gagal menyimpan jadwal: " . $e->getMessage());
    }
}