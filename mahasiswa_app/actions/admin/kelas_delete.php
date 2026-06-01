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
        $sql = "DELETE FROM kelas WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        header("Location: ../../views/admin/kelas.php?status=hapus_kelas_sukses");
        exit();
    } catch (PDOException $e) {
        die("Gagal menghapus kelas: " . $e->getMessage());
    }
}