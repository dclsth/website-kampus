<?php
function restrictAccess($allowed_role) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION['user']) || $_SESSION['user_role'] !== $allowed_role) {
        header("Location: ../auth/login.php");
        exit();
    }
}