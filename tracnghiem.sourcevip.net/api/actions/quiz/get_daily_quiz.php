<?php
$userId = $_SESSION['userId'];
$stmt = $conn->prepare("
    SELECT 
        q.id, q.Question, q.OptionA, q.OptionB, q.OptionC, q.OptionD, q.CorrectAnswer, q.Note, s.name as subjectName
    FROM questions q
    JOIN subjects s ON q.subject_id = s.id
    ORDER BY RAND()
    LIMIT 15
");
$stmt->execute();
$result = $stmt->get_result();
$questions = $result->fetch_all(MYSQLI_ASSOC);

if (empty($questions)) {
    echo json_encode(['success' => false, 'message' => 'Không có câu hỏi nào trong ngân hàng đề.']);
} else {
    $response_data = [
        'subjectName' => 'Bài tập ngẫu nhiên hôm nay',
        'questions' => $questions
    ];
    echo json_encode(['success' => true, 'data' => $response_data]);
}