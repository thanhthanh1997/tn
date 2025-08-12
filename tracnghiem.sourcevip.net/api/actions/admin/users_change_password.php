<?php
$userId = (int)($_POST['userId'] ?? 0);
$newPassword = $_POST['newPassword'] ?? '';

if ($userId <= 0 || empty($newPassword)) {
    throw new Exception('Vui lòng cung cấp đủ ID người dùng và mật khẩu mới.');
}

$passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);

$stmt = $conn->prepare("UPDATE users SET user_pass = ? WHERE ID = ?");
$stmt->bind_param("si", $passwordHash, $userId);

if (!$stmt->execute()) {
    throw new Exception('Lỗi khi cập nhật mật khẩu: ' . $stmt->error);
}

$stmt->close();
echo json_encode(['success' => true, 'message' => 'Cập nhật mật khẩu thành công.']);