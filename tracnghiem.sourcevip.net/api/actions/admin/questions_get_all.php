<?php
$limit = 10; 
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;
$searchTerm = $_GET['search'] ?? '';
$subjectId = isset($_GET['subject_id']) ? (int)$_GET['subject_id'] : 0;

$whereClauses = [];
$params = [];
$types = '';

if (!empty($searchTerm)) {
    $whereClauses[] = "q.Question LIKE ?";
    $params[] = "%" . $searchTerm . "%";
    $types .= 's';
}

if ($subjectId > 0) {
    $whereClauses[] = "q.subject_id = ?";
    $params[] = $subjectId;
    $types .= 'i';
}

$whereSql = "";
if (count($whereClauses) > 0) {
    $whereSql = "WHERE " . implode(" AND ", $whereClauses);
}

$countSql = "SELECT COUNT(q.id) as total FROM questions q " . $whereSql;
$stmt_count = $conn->prepare($countSql);
if (!empty($types)) {
    $stmt_count->bind_param($types, ...$params);
}
$stmt_count->execute();
$total_results = $stmt_count->get_result()->fetch_assoc()['total'];
$total_pages = ceil($total_results / $limit);
$stmt_count->close();

$dataSql = "SELECT q.id, q.Question, q.class, s.name as subjectName 
            FROM questions q 
            JOIN subjects s ON q.subject_id = s.id " . $whereSql . " 
            ORDER BY q.id DESC 
            LIMIT ? OFFSET ?";
$data_types = $types . 'ii';
$data_params = $params;
$data_params[] = $limit;
$data_params[] = $offset;

$stmt_data = $conn->prepare($dataSql);
if (!empty($data_types)) {
    $stmt_data->bind_param($data_types, ...$data_params);
}
$stmt_data->execute();
$questions = $stmt_data->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt_data->close();

echo json_encode([
    'success' => true, 
    'questions' => $questions,
    'totalPages' => $total_pages,
    'currentPage' => $page
]);