<?php
$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) throw new Exception('ID không hợp lệ.');

$check_stmt = $conn->prepare("SELECT COUNT(*) as count FROM questions WHERE subject_id = ?");
$check_stmt->bind_param("i", $id);
$check_stmt->execute();
$count = $check_stmt->get_result()->fetch_assoc()['count'];
if ($count > 0) {
    throw new Exception("Không thể xóa môn học này vì có {$count} câu hỏi đang liên kết.");
}
$check_stmt->close();

$stmt = $conn->prepare("DELETE FROM subjects WHERE id = ?");
$stmt->bind_param("i", $id);
if (!$stmt->execute()) throw new Exception('Xóa thất bại.');
echo json_encode(['success' => true]);