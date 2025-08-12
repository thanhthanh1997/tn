<?php
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$displayName = $_POST['display_name'] ?? '';
$role = $_POST['role'] ?? 'user';

if (empty($email) || empty($password) || empty($displayName)) {
    throw new Exception('Vui lòng điền đầy đủ thông tin.');
}
if ($role !== 'user' && $role !== 'admin') { $role = 'user'; }

$passwordHash = password_hash($password, PASSWORD_DEFAULT);
$user_login = explode('@', $email)[0];

$stmt = $conn->prepare("INSERT INTO users (user_login, user_pass, user_nicename, user_email, user_registered, display_name, role) VALUES (?, ?, ?, ?, NOW(), ?, ?)");
$stmt->bind_param("ssssss", $user_login, $passwordHash, $displayName, $email, $displayName, $role);

if (!$stmt->execute()) {
    throw new Exception('Email đã tồn tại hoặc có lỗi xảy ra.');
}
$stmt->close();
echo json_encode(['success' => true, 'message' => 'Tạo người dùng thành công.']);