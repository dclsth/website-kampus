<?php
require_once '../../library/opendb.php';

if (isset($_POST['register'])) {
    $username          = trim($_POST['username']);
    $nama              = trim($_POST['nama']);
    $alamat            = trim($_POST['alamat']);
    $tempat_lahir      = trim($_POST['tempat_lahir']);
    $tanggal_lahir     = $_POST['tanggal_lahir'];
    $password_raw      = $_POST['password'];
    $confirm_password  = $_POST['confirm_password'];
    $role              = $_POST['role']; 
    $no_telepon        = trim($_POST['no_telepon']);

    if ($password_raw !== $confirm_password) {
        header("Location: ../../views/auth/register.php?error=password_mismatch");
        exit();
    }

    $uppercase = preg_match('@[A-Z]@', $password_raw);
    $lowercase = preg_match('@[a-z]@', $password_raw);
    $number    = preg_match('@[0-9]@', $password_raw);
    $special   = preg_match('@[\W_]@', $password_raw);

    if (!$uppercase || !$lowercase || !$number || !$special || strlen($password_raw) < 8) {
        header("Location: ../../views/auth/register.php?error=password_lemah");
        exit();
    }

    $password = password_hash($password_raw, PASSWORD_BCRYPT);

    try {
        $stmt_cek = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt_cek->execute([$username]);
        if ($stmt_cek->fetch()) {
            header("Location: ../../views/auth/register.php?error=username_kembar");
            exit();
        }

        $sql = "INSERT INTO users (username, nama, password, role, alamat, tempat_lahir, tanggal_lahir, no_telepon) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$username, $nama, $password, $role, $alamat, $tempat_lahir, $tanggal_lahir, $no_telepon]);

        header("Location: ../../views/auth/login.php?status=register_sukses");
        exit();

    } catch (PDOException $e) {
        die("Gagal Registrasi: " . " Error DB: " . $e->getMessage());
    }
}