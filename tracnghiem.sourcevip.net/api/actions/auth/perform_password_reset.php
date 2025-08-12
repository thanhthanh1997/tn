<?php
$token = $_POST['token'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($token) || empty($password)) {
    throw new Exception("Thiếu thông tin. Vui lòng thử lại.");
}

$current_time = date("Y-m-d H:i:s");
$stmt = $conn->prepare("SELECT ID FROM users WHERE reset_token = ? AND reset_token_expires > ?");
$stmt->bind_param("ss", $token, $current_time);
$stmt->execute();
$result = $stmt->get_result();

if ($user = $result->fetch_assoc()) {
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $update_stmt = $conn->prepare("UPDATE users SET user_pass = ?, reset_token = NULL, reset_token_expires = NULL WHERE ID = ?");
    $update_stmt->bind_param("si", $passwordHash, $user['ID']);
    $update_stmt->execute();
    
    echo json_encode(['success' => true, 'message' => 'Đặt lại mật khẩu thành công.']);
} else {
    throw new Exception("Mã token không hợp lệ hoặc đã hết hạn.");
}