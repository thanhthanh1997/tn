<?php
$id = (int)($_POST['id'] ?? 0);
$name = $_POST['name'] ?? '';
$slug = $_POST['slug'] ?? '';
$description = $_POST['description'] ?? '';
$color = $_POST['color'] ?? 'gray';

if ($id <= 0 || empty($name) || empty($slug)) throw new Exception('Thông tin không hợp lệ.');

$stmt = $conn->prepare("UPDATE subjects SET name=?, slug=?, description=?, color=? WHERE id=?");
$stmt->bind_param("ssssi", $name, $slug, $description, $color, $id);
if (!$stmt->execute()) throw new Exception('Cập nhật thất bại: ' . $stmt->error);
echo json_encode(['success' => true, 'message' => 'Cập nhật thành công.']);