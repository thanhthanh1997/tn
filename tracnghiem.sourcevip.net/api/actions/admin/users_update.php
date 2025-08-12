<?php
$userId = (int)($_POST['userId'] ?? 0);
$displayName = $_POST['display_name'] ?? '';
$email = $_POST['email'] ?? '';
$role = $_POST['role'] ?? 'user';
$newPassword = $_POST['password'] ?? '';

if ($userId <= 0) {
    throw new Exception('ID người dùng không hợp lệ.');
}

if (!empty($newPassword)) {
    $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE users SET display_name=?, user_email=?, role=?, user_pass=? WHERE ID=?");
    $stmt->bind_param("ssssi", $displayName, $email, $role, $passwordHash, $userId);
} else {
    $stmt = $conn->prepare("UPDATE users SET display_name=?, user_email=?, role=? WHERE ID=?");
    $stmt->bind_param("sssi", $displayName, $email, $role, $userId);
}

if (!$stmt->execute()) {
    throw new Exception('Lỗi khi cập nhật: ' . $stmt->error);
}
$stmt->close();
echo json_encode(['success' => true, 'message' => 'Cập nhật thành công.']);