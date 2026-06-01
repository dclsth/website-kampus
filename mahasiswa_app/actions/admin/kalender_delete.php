<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../../views/auth/login.php");
    exit();
}
require_once '../../library/opendb.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    try {
        $sql = "DELETE FROM kalender_nasional WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        header("Location: ../../views/admin/kalender.php?status=hapus_libur_sukses");
        exit();
    } catch (PDOException $e) {
        die("Gagal menghapus tanggal libur: " . $e->getMessage());
    }
}