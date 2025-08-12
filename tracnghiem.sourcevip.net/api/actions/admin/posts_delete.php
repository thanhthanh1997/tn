<?php
$postId = (int)($_POST['id'] ?? 0);
if ($postId <= 0) throw new Exception('ID bài viết không hợp lệ.');

$stmt = $conn->prepare("DELETE FROM post WHERE ID = ?");
$stmt->bind_param("i", $postId);
if (!$stmt->execute()) {
    throw new Exception('Xóa bài viết thất bại.');
}
$stmt->close();
echo json_encode(['success' => true, 'message' => 'Xóa bài viết thành công.']);