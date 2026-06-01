<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user_role'] !== 'admin') { 
    exit("Akses ditolak"); 
}
require_once '../../library/opendb.php';

if (isset($_POST['hapus_kelas'])) {
    $kelas_id = (int)$_POST['kelas_id'];

    try {
        $stmt = $pdo->prepare("DELETE FROM kelas WHERE id = ?");
        $stmt->execute([$kelas_id]);

        header("Location: dashboard.php?status=kelas_terhapus_sukses");
        exit();
    } catch (PDOException $e) {
        die("Gagal menghapus kelas dari sistem: " . $e->getMessage());
    }
} else {
    header("Location: dashboard.php");
    exit();
}