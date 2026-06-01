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
        $sql = "DELETE FROM kelas_mahasiswa WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        header("Location: ../../views/admin/kelas.php?status=hapus_plotting_sukses");
        exit();
    } catch (PDOException $e) {
        die("Gagal menghapus plotting: " . $e->getMessage());
    }
}