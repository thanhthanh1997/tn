<?php
$id = $_GET['id'] ?? 0;
if ($id <= 0) {
    throw new Exception("ID câu hỏi không hợp lệ.");
}
$stmt = $conn->prepare("SELECT * FROM questions WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$question = $stmt->get_result()->fetch_assoc();
if (!$question) {
    throw new Exception("Không tìm thấy câu hỏi.");
}
$stmt->close();
echo json_encode(['success' => true, 'question' => $question]);