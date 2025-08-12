<?php
$name = $_POST['name'] ?? '';
$slug = $_POST['slug'] ?? '';
$description = $_POST['description'] ?? '';
$color = $_POST['color'] ?? 'gray';

if (empty($name) || empty($slug)) throw new Exception('Tên và Slug không được để trống.');

$stmt = $conn->prepare("INSERT INTO subjects (name, slug, description, color) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $slug, $description, $color);
if (!$stmt->execute()) throw new Exception('Tạo môn học thất bại: ' . $stmt->error);
echo json_encode(['success' => true, 'message' => 'Tạo môn học thành công.']);