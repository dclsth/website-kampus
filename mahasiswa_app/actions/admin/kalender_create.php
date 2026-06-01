<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../../views/auth/login.php");
    exit();
}
require_once '../../library/opendb.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tanggal = $_POST['tanggal'];
    $keterangan = trim($_POST['keterangan']);

    try {
        $sql = "INSERT INTO kalender_nasional (tanggal, keterangan) VALUES (?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$tanggal, $keterangan]);
        header("Location: ../../views/admin/kalender.php?status=libur_sukses");
        exit();
    } catch (PDOException $e) {
        if ($e->getCode() == 23505) {
            header("Location: ../../views/admin/kalender.php?status=tanggal_duplikat");
        } else {
            die("Gagal menambah tanggal libur: " . $e->getMessage());
        }
        exit();
    }
}