<?php
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$displayName = $_POST['display_name'] ?? '';
if (empty($email) || empty($password) || empty($displayName)) {
     throw new Exception("Vui lòng điền đủ thông tin.");
}
$user_login = explode('@', $email)[0];
$passwordHash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO users (user_login, user_pass, user_nicename, user_email, user_registered, display_name) VALUES (?, ?, ?, ?, NOW(), ?)");
$stmt->bind_param("sssss", $user_login, $passwordHash, $displayName, $email, $displayName);
if (!$stmt->execute()) {
    if ($conn->errno == 1062) {
        throw new Exception('Email đã tồn tại.');
    } else {
        throw new Exception('Đã xảy ra lỗi khi đăng ký: ' . $stmt->error);
    }
}
$stmt->close();
echo json_encode(['success' => true, 'message' => 'Đăng ký thành công.']);