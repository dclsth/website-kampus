<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user_role'] !== 'dosen') {
    header("Location: ../../views/auth/login.php");
    exit();
}
require_once '../../library/opendb.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    try {
        $sql = "DELETE FROM jadwal_kuliah WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);

        header("Location: ../../views/dosen/kelola_jadwal.php?status=hapus_jadwal_sukses");
        exit();
    } catch (PDOException $e) {
        die("Gagal menghapus jadwal: " . $e->getMessage());
    }
}