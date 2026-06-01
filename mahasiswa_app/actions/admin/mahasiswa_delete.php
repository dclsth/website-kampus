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
        $sql = "DELETE FROM users WHERE id = ? AND role = 'mahasiswa'";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        header("Location: ../../views/admin/mahasiswa.php?status=hapus_sukses");
        exit();
    } catch (PDOException $e) {
        die("Gagal menghapus mahasiswa: " . $e->getMessage());
    }
}