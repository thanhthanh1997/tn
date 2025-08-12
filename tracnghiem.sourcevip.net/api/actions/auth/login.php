<?php
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$stmt = $conn->prepare("SELECT ID, user_pass, role, display_name, streak_count FROM users WHERE user_email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
if ($user = $result->fetch_assoc()) {
    if (password_verify($password, $user['user_pass'])) {
        $_SESSION['userId'] = $user['ID'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['displayName'] = $user['display_name'];
        $_SESSION['streak_count'] = $user['streak_count'];
        echo json_encode(['success' => true, 'message' => 'Đăng nhập thành công!', 'userId' => $user['ID'], 'role' => $user['role'], 'displayName' => $user['display_name'], 'streak_count' => (int)$user['streak_count']]);
    } else {
        throw new Exception('Email hoặc mật khẩu không đúng.');
    }
} else {
    throw new Exception('Email hoặc mật khẩu không đúng.');
}
$stmt->close();