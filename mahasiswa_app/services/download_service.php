<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../views/auth/login.php");
    exit();
}
require_once '../library/opendb.php';

$type = $_GET['type'] ?? '';
$id = $_GET['id'] ?? 0;

if ($type === 'materi') {
    $stmt = $pdo->prepare("SELECT nama_file, path_file FROM materi_kuliah WHERE id = ?");
    $stmt->execute([$id]);
    $fileData = $stmt->fetch();
} elseif ($type === 'tugas') {
    $stmt = $pdo->prepare("SELECT nama_file, path_file FROM pengumpulan_tugas WHERE id = ?");
    $stmt->execute([$id]);
    $fileData = $stmt->fetch();
} else {
    die("Tipe unduhan tidak valid.");
}

if ($fileData && file_exists($fileData['path_file'])) {
    header('Content-Description: File Transfer');
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . basename($fileData['nama_file']) . '"');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($fileData['path_file']));
    readfile($fileData['path_file']);
    exit();
} else {
    die("Berkas tidak ditemukan di server.");
}