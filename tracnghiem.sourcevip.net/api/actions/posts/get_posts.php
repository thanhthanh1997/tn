<?php
$posts_per_page = 9;
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($current_page - 1) * $posts_per_page;
$base_sql_from = "FROM post p LEFT JOIN users u ON p.post_author = u.ID WHERE p.post_status = 'published'";
$postSlug = $_GET['slug'] ?? null;

if ($postSlug) { // Logic khi xem MỘT bài viết chi tiết
    $stmt = $conn->prepare("SELECT p.*, u.display_name as author_name " . $base_sql_from . " AND p.post_name = ?");
    $stmt->bind_param("s", $postSlug);
    $stmt->execute();
    $post_data = $stmt->get_result()->fetch_assoc();

    // Giả sử bạn có cột `view_count` trong bảng `post`
    if ($post_data && isset($post_data['ID'])) {
        $update_view_stmt = $conn->prepare("UPDATE post SET view_count = view_count + 1 WHERE ID = ?");
        $update_view_stmt->bind_param('i', $post_data['ID']);
        $update_view_stmt->execute();
    }
    
    echo json_encode($post_data ? ['success' => true, 'post' => $post_data] : ['success' => false, 'message' => 'Bài viết không tồn tại.']);

} else { // Logic khi xem DANH SÁCH nhiều bài viết
    $total_posts_result = $conn->query("SELECT COUNT(*) as total " . $base_sql_from);
    $total_posts = $total_posts_result->fetch_assoc()['total'];
    $total_pages = ceil($total_posts / $posts_per_page);

    $stmt = $conn->prepare("SELECT p.ID, p.post_title, p.post_excerpt, p.post_name, p.post_image_url, p.post_date, u.display_name as author_name " . $base_sql_from . " ORDER BY p.post_date DESC LIMIT ? OFFSET ?");
    $stmt->bind_param("ii", $posts_per_page, $offset);
    $stmt->execute();
    $posts_data = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    
    echo json_encode(['success' => true, 'posts' => $posts_data, 'total_pages' => $total_pages, 'current_page' => $current_page]);
}