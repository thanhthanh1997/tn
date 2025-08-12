<?php
$id = $_POST['id'] ?? 0;
if ($id <= 0) {
     throw new Exception("ID câu hỏi không hợp lệ.");
}
$stmt = $conn->prepare("DELETE FROM questions WHERE id = ?");
$stmt->bind_param("i", $id);
if (!$stmt->execute()) {
    throw new Exception("Xóa thất bại.");
}
$stmt->close();
echo json_encode(['success' => true]);