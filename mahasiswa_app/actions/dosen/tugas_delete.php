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
        $stmt_files = $pdo->prepare("SELECT path_file FROM pengumpulan_tugas WHERE tugas_id = ?");
        $stmt_files->execute([$id]);
        $files = $stmt_files->fetchAll();

        foreach ($files as $f) {
            if (file_exists($f['path_file'])) {
                unlink($f['path_file']);
            }
        }

        $sql = "DELETE FROM tugas_kuliah WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);

        header("Location: ../../views/dosen/kelola_tugas.php?status=hapus_tugas_sukses");
        exit();
    } catch (PDOException $e) {
        die("Gagal menghapus tugas: " . $e->getMessage());
    }
}