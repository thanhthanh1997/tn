<?php
// File: /api/actions/user/get_user_data.php

if (!isset($_SESSION['userId'])) {
    throw new Exception('Phiên làm việc không hợp lệ. Vui lòng đăng nhập lại.');
}
$userId = $_SESSION['userId'];

// --- PHẦN LẤY THÔNG TIN USER (GIỮ NGUYÊN) ---
$stmt_user = $conn->prepare("SELECT ID, user_email AS email, display_name, level, xp FROM users WHERE ID = ?");
$stmt_user->bind_param("i", $userId);
$stmt_user->execute();
$user_result = $stmt_user->get_result()->fetch_assoc();
$stmt_user->close();

if (!$user_result) {
    throw new Exception('Không tìm thấy thông tin người dùng. Vui lòng đăng nhập lại.');
}

// === BẮT ĐẦU SỬA ĐỔI TẠI ĐÂY ===
// Thêm "LIMIT 5" vào cuối câu lệnh SQL để chỉ lấy 5 bản ghi gần nhất
$stmt_history = $conn->prepare("
    SELECT qh.subject, s.name as subjectName, qh.score, qh.totalQuestions, qh.completionDate as date 
    FROM quiz_history qh 
    JOIN subjects s ON qh.subject = s.slug 
    WHERE qh.userId = ? 
    ORDER BY qh.completionDate DESC 
    LIMIT 5 
");
// === KẾT THÚC SỬA ĐỔI ===

$stmt_history->bind_param("i", $userId);
$stmt_history->execute();
$history_result = $stmt_history->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt_history->close();

// --- PHẦN LẤY HUY HIỆU (GIỮ NGUYÊN) ---
$stmt_badges = $conn->prepare("SELECT b.*, CASE WHEN ub.id IS NOT NULL THEN 1 ELSE 0 END as achieved FROM badges b LEFT JOIN user_badges ub ON b.id = ub.badge_id AND ub.user_id = ? ORDER BY b.id");
$stmt_badges->bind_param("i", $userId);
$stmt_badges->execute();
$all_badges_result = $stmt_badges->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt_badges->close();

echo json_encode(['success' => true, 'user' => $user_result, 'quizHistory' => $history_result, 'badges' => $all_badges_result]);