<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user_role'] !== 'dosen') {
    header("Location: ../../views/auth/login.php");
    exit();
}
require_once '../../library/opendb.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kelas_id = $_POST['kelas_id'];
    $judul_materi = trim($_POST['judul_materi']);
    $deskripsi = trim($_POST['deskripsi']);

    $folder = '../../assets/file_materi/';
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $originalName = $_FILES['file_materi']['name'];
    $tmpName = $_FILES['file_materi']['tmp_name'];
    
    $uniqueName = "materi_" . time() . "_" . preg_replace("/[^a-zA-Z0-9.]/", "_", $originalName);
    $fullPath = $folder . $uniqueName;

    if (move_uploaded_file($tmpName, $fullPath)) {
        try {
            $sql = "INSERT INTO materi_kuliah (kelas_id, judul_materi, deskripsi, nama_file, path_file) VALUES (?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$kelas_id, $judul_materi, $deskripsi, $originalName, $fullPath]);
            
            header("Location: ../../views/dosen/kelola_materi.php?status=upload_sukses");
            exit();
        } catch (PDOException $e) {
            die("Database Error: " . $e->getMessage());
        }
    } else {
        die("Gagal mengunggah file ke server.");
    }
}