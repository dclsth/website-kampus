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
        $stmt_file = $pdo->prepare("SELECT path_file FROM materi_kuliah WHERE id = ?");
        $stmt_file->execute([$id]);
        $materi = $stmt_file->fetch();

        if ($materi && file_exists($materi['path_file'])) {
            unlink($materi['path_file']);
        }

        $sql = "DELETE FROM materi_kuliah WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);

        header("Location: ../../views/dosen/kelola_materi.php?status=hapus_sukses");
        exit();
    } catch (PDOException $e) {
        die("Gagal menghapus materi: " . $e->getMessage());
    }
}