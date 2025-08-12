<?php
if (!isset($_SESSION['userId'])) {
    throw new Exception('Cần đăng nhập để xem thống kê.');
}
$userId = $_SESSION['userId'];
$query = "
    SELECT 
        s.name AS subjectName,
        COUNT(ua.id) AS totalAttempted,
        SUM(ua.is_correct) AS totalCorrect,
        ROUND((SUM(ua.is_correct) / COUNT(ua.id)) * 100) AS accuracy
    FROM user_answers ua
    JOIN questions q ON ua.question_id = q.id
    JOIN subjects s ON q.subject_id = s.id
    WHERE ua.user_id = ?
    GROUP BY s.id, s.name
    ORDER BY accuracy DESC
";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $userId);
$stmt->execute();
$stats = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
echo json_encode(['success' => true, 'stats' => $stats]);