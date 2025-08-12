<?php
$subjectSlug = $_GET['subject'] ?? '';
$className = $_GET['class'] ?? '';
if (empty($subjectSlug)) {
    throw new Exception('Tên môn học không được để trống.');
}
$sql_questions = "SELECT q.* FROM questions q JOIN subjects s ON q.subject_id = s.id WHERE s.slug = ?";
$params_questions = ['s', $subjectSlug];
if (!empty($className) && $className !== 'all') {
    $sql_questions .= " AND q.class = ?";
    $params_questions[0] .= 's';
    $params_questions[] = $className;
}
$stmt_questions = $conn->prepare($sql_questions);
$stmt_questions->bind_param(...$params_questions);
$stmt_questions->execute();
$questions_data = $stmt_questions->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt_questions->close();
$stmt_name = $conn->prepare("SELECT name FROM subjects WHERE slug = ?");
$stmt_name->bind_param("s", $subjectSlug);
$stmt_name->execute();
$subject_name_result = $stmt_name->get_result()->fetch_assoc();
$stmt_name->close();
$response_data = [
    'subjectName' => $subject_name_result ? $subject_name_result['name'] : $subjectSlug,
    'questions' => $questions_data
];
echo json_encode(['success' => true, 'data' => $response_data]);