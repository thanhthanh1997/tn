<?php
$postId = (int)($_GET['id'] ?? 0);
if ($postId <= 0) throw new Exception('ID bài viết không hợp lệ.');

$stmt = $conn->prepare("SELECT * FROM post WHERE ID = ?");
$stmt->bind_param("i", $postId);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();

if (!$post) throw new Exception('Không tìm thấy bài viết.');

echo json_encode(['success' => true, 'post' => $post]);