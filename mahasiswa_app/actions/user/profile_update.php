<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user_role'] !== 'mahasiswa') {
    header("Location: ../../views/auth/login.php");
    exit();
}
require_once '../../library/opendb.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_SESSION['user']['id'];
    $nama = trim($_POST['nama']);
    $foto_lama = $_SESSION['user']['foto_profile'] ?? null;
    $nama_file_baru = $foto_lama;

    if (isset($_FILES['foto_profile']) && $_FILES['foto_profile']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['foto_profile']['tmp_name'];
        $file_name = $_FILES['foto_profile']['name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
        $ekstensi_diperbolehkan = ['jpg', 'jpeg', 'png'];

        if (in_array($file_ext, $ekstensi_diperbolehkan)) {
            $nama_file_baru = "avatar_" . $id . "_" . time() . "." . $file_ext;
            $target_dir = "../../assets/images/";

            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0755, true);
            }

            if (move_uploaded_file($file_tmp, $target_dir . $nama_file_baru)) {
                if ($foto_lama && $foto_lama !== 'default-avatar.png' && file_exists($target_dir . $foto_lama)) {
                    unlink($target_dir . $foto_lama);
                }
            } else {
                header("Location: ../../views/user/profile.php?status=gagal_upload");
                exit();
            }
        } else {
            header("Location: ../../views/user/profile.php?status=ekstensi_salah");
            exit();
        }
    }

    try {
        $sql = "UPDATE users SET nama = ?, foto_profile = ? WHERE id = ? AND role = 'mahasiswa'";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nama, $nama_file_baru, $id]);

        $_SESSION['user']['nama'] = $nama;
        $_SESSION['user']['foto_profile'] = $nama_file_baru;

        header("Location: ../../views/user/profile.php?status=update_sukses");
        exit();
    } catch (PDOException $e) {
        die("Gagal memperbarui profil: " . $e->getMessage());
    }
}