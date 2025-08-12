<?php
if (!isset($_SESSION['userId'])) {
    throw new Exception('Người dùng chưa đăng nhập.');
}
$userId = $_SESSION['userId'];
$query = "
    SELECT DISTINCT s.slug, s.name, s.description, s.color
    FROM quiz_history qh
    JOIN subjects s ON qh.subject = s.slug
    WHERE qh.userId = ?
    ORDER BY qh.completionDate DESC
    LIMIT 3
";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $userId);
$stmt->execute();
$result = $stmt->get_result();
$subjects = [];
while ($row = $result->fetch_assoc()) {
    $subjects[] = $row;
}
echo json_encode(['success' => true, 'subjects' => $subjects]);