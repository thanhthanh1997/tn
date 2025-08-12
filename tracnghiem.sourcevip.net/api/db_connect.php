<?php
// /api/db_connect.php

$servername = $_ENV['DB_HOST'];
$username = $_ENV['DB_USER'];
$password = $_ENV['DB_PASS'];
$dbname = $_ENV['DB_NAME'];



// Tạo kết nối
$conn = new mysqli($servername, $username, $password, $dbname);

// Đặt charset thành utf8mb4 để hỗ trợ tiếng Việt
$conn->set_charset("utf8mb4");

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>