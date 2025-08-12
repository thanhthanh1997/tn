<?php
$userId = (int)($_POST['userId'] ?? 0);
if ($userId === (int)($_SESSION['userId'])) {
    throw new Exception('Bạn không thể tự xóa chính mình.');
}
if ($userId <= 0) {
    throw new Exception('ID người dùng không hợp lệ.');
}

$stmt = $conn->prepare("DELETE FROM users WHERE ID = ?");
$stmt->bind_param("i", $userId);
if (!$stmt->execute()) {
    throw new Exception('Lỗi khi xóa người dùng.');
}
$stmt->close();
echo json_encode(['success' => true, 'message' => 'Xóa người dùng thành công.']);