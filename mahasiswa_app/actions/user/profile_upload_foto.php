<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user_role'] !== 'mahasiswa') {
    header("Location: ../../views/auth/login.php");
    exit();
}
require_once '../../library/opendb.php';

if (isset($_POST['upload_foto'])) {
    $id = $_SESSION['user']['id'];
    
    $folder = '../../assets/images';
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $originalName = $_FILES['foto']['name'];
    $tmpName = $_FILES['foto']['tmp_name'];
    $fileSize = $_FILES['foto']['size'];
    
    $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    $allowed_ext = ['jpg', 'jpeg', 'png'];

    if (!in_array($ext, $allowed_ext)) {
        header("Location: ../../views/user/profile.php?status=format_salah");
        exit();
    }

    if ($fileSize > 2 * 1024 * 1024) {
        header("Location: ../../views/user/profile.php?status=ukuran_kebesaran");
        exit();
    }

    $namaBaru = "avatar_" . $id . "_" . time() . "." . $ext;
    $fullPath = $folder . $namaBaru;

    if (move_uploaded_file($tmpName, $fullPath)) {
        try {
            $stmt_old = $pdo->prepare("SELECT foto_profile FROM users WHERE id = ?");
            $stmt_old->execute([$id]);
            $old_photo = $stmt_old->fetchColumn();

            if ($old_photo && file_exists('../../file_foto/' . $old_photo)) {
                unlink('../../file_foto/' . $old_photo);
            }

            $sql = "UPDATE users SET foto_profile = ? WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$namaBaru, $id]);

            header("Location: ../../views/user/profile.php?status=foto_sukses");
            exit();
        } catch (PDOException $e) {
            die("Database Error: " . $e->getMessage());
        }
    } else {
        die("Gagal memindahkan file ke server.");
    }
}