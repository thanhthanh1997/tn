<?php
if (!isset($_SESSION['userId'])) {
    throw new Exception('Bạn cần đăng nhập để bình luận.');
}
$userId = $_SESSION['userId'];
$questionId = (int)($_POST['question_id'] ?? 0);
$content = trim($_POST['content'] ?? '');

if ($questionId <= 0 || empty($content)) {
    throw new Exception('Nội dung không hợp lệ.');
}

// Lấy thông tin người dùng từ bảng users để điền vào các cột bắt buộc
$user_stmt = $conn->prepare("SELECT display_name, user_email FROM users WHERE ID = ?");
$user_stmt->bind_param("i", $userId);
$user_stmt->execute();
$user_result = $user_stmt->get_result();
$user = $user_result->fetch_assoc();
$user_stmt->close();

if (!$user) {
    throw new Exception('Không tìm thấy người dùng hợp lệ.');
}

$stmt = $conn->prepare("INSERT INTO comment (user_id_comment, comment_post_ID, comment_author, comment_author_email, comment_date, comment_content) VALUES (?, ?, ?, ?, NOW(), ?)");
$stmt->bind_param("iisss", $userId, $questionId, $user['display_name'], $user['user_email'], $content);

if (!$stmt->execute()) {
    throw new Exception('Lỗi khi lưu bình luận.');
}
echo json_encode(['success' => true, 'message' => 'Gửi bình luận thành công.']);