<?php
$questionId = (int)($_GET['question_id'] ?? 0);
if ($questionId <= 0) throw new Exception('ID câu hỏi không hợp lệ.');

$stmt = $conn->prepare("
    SELECT c.comment_author, c.comment_date, c.comment_content
    FROM comment c 
    WHERE c.comment_post_ID = ?
    ORDER BY c.comment_date DESC
");
$stmt->bind_param("i", $questionId);
$stmt->execute();
$comments = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
echo json_encode(['success' => true, 'comments' => $comments]);