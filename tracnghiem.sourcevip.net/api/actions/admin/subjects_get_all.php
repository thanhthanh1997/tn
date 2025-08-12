<?php
$result = $conn->query("SELECT id, name, slug, description, color FROM subjects ORDER BY id ASC");
$subjects = $result->fetch_all(MYSQLI_ASSOC);
echo json_encode(['success' => true, 'subjects' => $subjects]);