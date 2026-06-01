<?php
session_start();

if (!isset($_SESSION['user']) || !isset($_SESSION['user_role'])) {
    header("Location: views/auth/login.php");
    exit();
}

$role = $_SESSION['user_role'];

if ($role === 'admin') {
    header("Location: views/admin/dashboard.php");
} elseif ($role === 'dosen') {
    header("Location: views/dosen/dashboard.php");
} elseif ($role === 'mahasiswa') {
    header("Location: views/user/dashboard.php");
} else {
    header("Location: views/auth/login.php");
}
exit();