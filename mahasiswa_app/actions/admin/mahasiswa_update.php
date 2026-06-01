<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../../views/auth/login.php");
    exit();
}
require_once '../../library/opendb.php';

if (isset($_POST['update_mahasiswa'])) {
    $id            = $_POST['id'];
    $nama          = trim($_POST['nama']);
    
    // TANGKAPAN DATA BARU: Mengambil inputan lengkap dari form admin tadi
    $alamat        = trim($_POST['alamat']);
    $tempat_lahir  = trim($_POST['tempat_lahir']);
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $no_telepon    = trim($_POST['no_telepon']);

    try {
        // PERBAIKAN QUERY: Menyimpan semua perubahan kolom baru ke PostgreSQL
        $sql = "UPDATE users 
                SET nama = ?, 
                    alamat = ?, 
                    tempat_lahir = ?, 
                    tanggal_lahir = ?, 
                    no_telepon = ? 
                WHERE id = ? AND role = 'mahasiswa'";
                
        $stmt = $pdo->prepare($sql);
        
        // Pastikan urutan di dalam array execute[] SAMA PERSIS dengan urutan tanda tanya (?) di atas!
        $stmt->execute([
            $nama, 
            $alamat, 
            $tempat_lahir, 
            $tanggal_lahir, 
            $no_telepon, 
            $id
        ]);
        
        // Jika sukses, lempar admin kembali ke daftar mahasiswa dengan alert sukses
        header("Location: ../../views/admin/mahasiswa.php?status=update_sukses");
        exit();
    } catch (PDOException $e) {
        die("Gagal memperbarui data mahasiswa: " . $e->getMessage());
    }
}