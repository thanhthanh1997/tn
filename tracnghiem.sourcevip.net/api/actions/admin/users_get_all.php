<?php
$searchTerm = $_GET['search'] ?? '';
$sql = "SELECT ID, user_email, display_name, role, user_registered FROM users";
$params = [];
$types = '';

if (!empty($searchTerm)) {
    $sql .= " WHERE user_email LIKE ? OR display_name LIKE ?";
    $likeTerm = "%" . $searchTerm . "%";
    $params = [$likeTerm, $likeTerm];
    $types = "ss";

    if (is_numeric($searchTerm)) {
        $sql .= " OR ID = ?";
        $params[] = (int)$searchTerm;
        $types .= "i";
    }
}
$sql .= " ORDER BY ID DESC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
$users = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

echo json_encode(['success' => true, 'users' => $users]);