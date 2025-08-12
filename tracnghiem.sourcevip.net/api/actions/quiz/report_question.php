<?php
if (!isset($_SESSION['userId'])) {
    throw new Exception('Bạn cần đăng nhập để báo lỗi.');
}
$userId = $_SESSION['userId'];
$questionId = (int)($_POST['question_id'] ?? 0);
$reason = trim($_POST['reason'] ?? '');

if ($questionId <= 0 || empty($reason)) {
    throw new Exception('Nội dung báo lỗi không hợp lệ.');
}

// Giả sử bạn có bảng `question_reports`
$stmt = $conn->prepare("INSERT INTO question_reports (question_id, user_id, report_reason) VALUES (?, ?, ?)");
$stmt->bind_param("iis", $questionId, $userId, $reason);

if (!$stmt->execute()) {
    throw new Exception('Gửi báo lỗi thất bại.');
}
echo json_encode(['success' => true, 'message' => 'Cảm ơn bạn đã đóng góp! Chúng tôi đã nhận được báo cáo của bạn.']);