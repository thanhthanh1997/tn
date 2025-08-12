<?php
// Giả sử bạn có cột `view_count` trong bảng `post`
$query = "SELECT ID, post_title, post_name FROM post WHERE post_status = 'published' ORDER BY view_count DESC LIMIT 5";
$result = $conn->query($query);
$posts = $result->fetch_all(MYSQLI_ASSOC);
echo json_encode(['success' => true, 'posts' => $posts]);