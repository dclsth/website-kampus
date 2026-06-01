<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user_role'] !== 'mahasiswa') {
    header("Location: ../../views/auth/login.php");
    exit();
}
require_once '../../library/opendb.php';

if (isset($_GET['id']) && isset($_GET['tugas_id'])) {
    $id = $_GET['id'];
    $tugas_id = $_GET['tugas_id'];
    $mahasiswa_id = $_SESSION['user']['id'];

    try {
        $stmt_file = $pdo->prepare("SELECT path_file FROM pengumpulan_tugas WHERE id = ? AND mahasiswa_id = ?");
        $stmt_file->execute([$id, $mahasiswa_id]);
        $submission = $stmt_file->fetch();

        if ($submission && file_exists($submission['path_file'])) {
            unlink($submission['path_file']);
        }

        $sql = "DELETE FROM pengumpulan_tugas WHERE id = ? AND mahasiswa_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id, $mahasiswa_id]);

        header("Location: ../../views/user/tugas_detail.php?id=" . $tugas_id . "&status=batal_sukses");
        exit();
    } catch (PDOException $e) {
        die("Gagal membatalkan pengumpulan tugas: " . $e->getMessage());
    }
}