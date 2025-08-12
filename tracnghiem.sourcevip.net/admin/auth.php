<?php
// File: /admin/auth.php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: /login.html'); // Chuyển hướng nếu không phải admin
    exit();
}
// File này không cần in ra gì cả, chỉ cần kiểm tra.