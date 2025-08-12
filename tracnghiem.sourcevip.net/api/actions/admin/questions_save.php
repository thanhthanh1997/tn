<?php
$id = $_POST['id'] ?? null;
$questionText = $_POST['Question'] ?? '';
$optionA = $_POST['OptionA'] ?? '';
$optionB = $_POST['OptionB'] ?? '';
$optionC = $_POST['OptionC'] ?? '';
$optionD = $_POST['OptionD'] ?? '';
$correctAnswer = $_POST['CorrectAnswer'] ?? '';
$note = $_POST['Note'] ?? '';
$class = $_POST['class'] ?? '';
$subject_id = (int)($_POST['subject_id'] ?? 0);

if (empty($id)) {
    $sql = "INSERT INTO questions (Question, OptionA, OptionB, OptionC, OptionD, CorrectAnswer, Note, class, subject_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssssi", $questionText, $optionA, $optionB, $optionC, $optionD, $correctAnswer, $note, $class, $subject_id);
} else {
    $sql = "UPDATE questions SET Question = ?, OptionA = ?, OptionB = ?, OptionC = ?, OptionD = ?, CorrectAnswer = ?, Note = ?, class = ?, subject_id = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssssii", $questionText, $optionA, $optionB, $optionC, $optionD, $correctAnswer, $note, $class, $subject_id, $id);
}

if (!$stmt->execute()) {
    throw new Exception('Lưu thất bại: ' . $stmt->error);
}
$stmt->close();
echo json_encode(['success' => true, 'message' => 'Lưu câu hỏi thành công.']);