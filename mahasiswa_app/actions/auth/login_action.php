<?php
session_start();
require_once '../../library/opendb.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = [
                'id'       => $user['id'],
                'username' => $user['username'],
                'nama'     => $user['nama']
            ];
            $_SESSION['user_role'] = $user['role'];

            if ($user['role'] === 'admin') {
                header("Location: ../../views/admin/dashboard.php");
            } elseif ($user['role'] === 'dosen') {
                header("Location: ../../views/dosen/dashboard.php");
            } else {
                header("Location: ../../views/user/dashboard.php");
            }
            exit();
        } else {
            header("Location: ../../views/auth/login.php?error=gagal");
            exit();
        }
    } catch (PDOException $e) {
        die("Login Error: " . $e->getMessage());
    }
}