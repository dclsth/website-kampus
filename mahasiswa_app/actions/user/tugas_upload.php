<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user_role'] !== 'mahasiswa') {
    header("Location: ../../views/auth/login.php");
    exit();
}
require_once '../../library/opendb.php';

if (isset($_POST['submit_tugas'])) {
    $tugas_id = $_POST['tugas_id'];
    $mahasiswa_id = $_SESSION['user']['id'];

    $folder = '../../assets/file_tugas/';
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $originalName = $_FILES['file_praktikum']['name'];
    $tmpName = $_FILES['file_praktikum']['tmp_name'];

    $namaAcak = "tugas_" . $tugas_id . "_" . time() . "_" . preg_replace("/[^a-zA-Z0-9.]/", "_", $originalName);
    $fullPath = $folder . $namaAcak;

    if (move_uploaded_file($tmpName, $fullPath)) {
        try {
            $sql = "INSERT INTO pengumpulan_tugas (tugas_id, mahasiswa_id, nama_file, nama_acak, path_file) VALUES (?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$tugas_id, $mahasiswa_id, $originalName, $namaAcak, $fullPath]);

            header("Location: ../../views/user/tugas_detail.php?id=" . $tugas_id . "&status=upload_sukses");
            exit();
        } catch (PDOException $e) {
            die("Database Error: " . $e->getMessage());
        }
    } else {
        die("Gagal mengunggah file pengumpulan ke server.");
    }
}