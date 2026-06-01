<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../../views/auth/login.php");
    exit();
}
require_once '../../library/opendb.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kelas_id = $_POST['kelas_id'];
    $mahasiswa_id = $_POST['mahasiswa_id'];

    try {
        $sql = "INSERT INTO kelas_mahasiswa (kelas_id, mahasiswa_id) VALUES (?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$kelas_id, $mahasiswa_id]);
        header("Location: ../../views/admin/kelas.php?status=plotting_sukses");
        exit();
    } catch (PDOException $e) {
        if ($e->getCode() == 23505) {
            header("Location: ../../views/admin/kelas.php?status=plotting_duplikat");
        } else {
            die("Gagal melakukan plotting: " . $e->getMessage());
        }
        exit();
    }
}