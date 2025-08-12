<?php
$postId = (int)($_POST['post_id'] ?? 0);
$title = $_POST['post_title'] ?? '';
$content = $_POST['post_content'] ?? '';
$slug = $_POST['post_name'] ?? '';
$excerpt = $_POST['post_excerpt'] ?? '';
$imageUrl = $_POST['post_image_url'] ?? '';
$authorId = $_SESSION['userId'];

if (empty($title) || empty($content) || empty($slug)) {
    throw new Exception('Tiêu đề, Nội dung và Slug không được để trống.');
}

if ($postId > 0) {
    $stmt = $conn->prepare("UPDATE post SET post_title=?, post_content=?, post_name=?, post_excerpt=?, post_image_url=? WHERE ID=?");
    $stmt->bind_param("sssssi", $title, $content, $slug, $excerpt, $imageUrl, $postId);
} else {
    $stmt = $conn->prepare("INSERT INTO post (post_author, post_date, post_content, post_title, post_excerpt, post_status, post_name, post_image_url) VALUES (?, NOW(), ?, ?, ?, 'published', ?, ?)");
    $stmt->bind_param("isssss", $authorId, $content, $title, $excerpt, $slug, $imageUrl);
}

if (!$stmt->execute()) {
    throw new Exception('Lưu bài viết thất bại: ' . $stmt->error);
}
$stmt->close();
echo json_encode(['success' => true, 'message' => 'Lưu bài viết thành công.']);