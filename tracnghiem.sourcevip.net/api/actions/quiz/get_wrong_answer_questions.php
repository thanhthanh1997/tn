<?php
$userId = $_SESSION['userId'];
$stmt = $conn->prepare("
    SELECT 
        q.id, q.Question, q.OptionA, q.OptionB, q.OptionC, q.OptionD, q.CorrectAnswer, q.Note, s.name as subjectName
    FROM user_answers ua
    JOIN questions q ON ua.question_id = q.id
    JOIN subjects s ON q.subject_id = s.id
    WHERE ua.user_id = ? AND ua.is_correct = 0
    ORDER BY ua.answered_at DESC
    LIMIT 20
");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$questions = $result->fetch_all(MYSQLI_ASSOC);

if (empty($questions)) {
    echo json_encode(['success' => false, 'message' => 'Chúc mừng! Bạn không có câu trả lời nào sai để luyện tập.']);
} else {
    $response_data = [
        'subjectName' => 'Ôn tập các câu sai',
        'questions' => $questions
    ];
    echo json_encode(['success' => true, 'data' => $response_data]);
}