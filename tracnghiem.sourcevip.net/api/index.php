<?php
// File: /api/index.php (Phiên bản đã tái cấu trúc)

// Khởi động session cho tất cả các yêu cầu
session_start();

// Cấu hình cơ bản và nạp thư viện
ini_set('display_errors', 1);
error_reporting(E_ALL);
require __DIR__ . '/../vendor/autoload.php';
use Dotenv\Dotenv;
$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

// Thiết lập Headers
$allowed_origin = "https://tracnghiem.sourcevip.net";
if (isset($_SERVER['HTTP_ORIGIN']) && strpos($_SERVER['HTTP_ORIGIN'], 'localhost') !== false) {
    $allowed_origin = $_SERVER['HTTP_ORIGIN'];
}
header("Access-Control-Allow-Origin: " . $allowed_origin);
header("Access-Control-Allow-Credentials: true");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') { exit; }

// Kết nối CSDL
require 'db_connect.php';

// --- BỘ ĐỊNH TUYẾN (ROUTER) ---
$action = $_REQUEST['action'] ?? '';

// Ánh xạ `action` tới file xử lý tương ứng
$actionMap = [
    // Auth & User
    'login'                   => 'auth/login.php',
    'register'                => 'auth/register.php',
    'requestPasswordReset'    => 'auth/request_password_reset.php',
    'resetPassword'           => 'auth/perform_password_reset.php',
    'getUserData'             => 'user/get_user_data.php',
    'getUserStats'            => 'user/get_user_stats.php',
    'getUserRecentSubjects'   => 'user/get_user_recent_subjects.php',
    
    // Quiz & Learning
    'getSheetData'            => 'quiz/get_sheet_data.php',
    'saveQuizResult'          => 'quiz/save_quiz_result.php',
    'getWrongAnswerQuestions' => 'quiz/get_wrong_answer_questions.php',
    'getDailyQuiz'            => 'quiz/get_daily_quiz.php',
    'getLeaderboard'          => 'quiz/get_leaderboard.php',
    'reportQuestion'          => 'quiz/report_question.php',

    // Posts & Comments
    'getPosts'                => 'posts/get_posts.php',
    'getPopularPosts'         => 'posts/get_popular_posts.php',
    'getComments'             => 'posts/get_comments.php',
    'postComment'             => 'posts/post_comment.php',

    // Admin Actions
    'getDashboardStats'       => 'admin/dashboard_stats.php',
    'getAdminQuestions'       => 'admin/questions_get_all.php',
    'saveQuestion'            => 'admin/questions_save.php',
    'deleteQuestion'          => 'admin/questions_delete.php',
    'getQuestionDetails'      => 'admin/questions_get_details.php',
    'getSubjectsList'         => 'admin/subjects_get_all.php',
    'createSubject'           => 'admin/subjects_create.php',
    'updateSubject'           => 'admin/subjects_update.php',
    'deleteSubject'           => 'admin/subjects_delete.php',
    'adminGetAllUsers'        => 'admin/users_get_all.php',
    'adminCreateUser'         => 'admin/users_create.php',
    'adminUpdateUser'         => 'admin/users_update.php',
    'adminDeleteUser'         => 'admin/users_delete.php',
    'adminChangePassword'     => 'admin/users_change_password.php',
    'getPostDetails'          => 'admin/posts_get_details.php',
    'savePost'                => 'admin/posts_save.php',
    'deletePost'              => 'admin/posts_delete.php',
];

// Danh sách các action yêu cầu quyền admin
$admin_actions = [
    'getDashboardStats', 'getAdminQuestions', 'saveQuestion', 'deleteQuestion', 'getQuestionDetails',
    'getSubjectsList', 'createSubject', 'updateSubject', 'deleteSubject', 'adminGetAllUsers',
    'adminCreateUser', 'adminUpdateUser', 'adminDeleteUser', 'adminChangePassword', 'getPostDetails',
    'savePost', 'deletePost'
];

try {
    if (!array_key_exists($action, $actionMap)) {
        throw new Exception('Hành động không hợp lệ.');
    }

    // Kiểm tra quyền admin nếu action yêu cầu
    if (in_array($action, $admin_actions) && (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin')) {
        http_response_code(403); // Forbidden
        throw new Exception('Không có quyền truy cập.');
    }

    $filePath = __DIR__ . '/actions/' . $actionMap[$action];

    if (file_exists($filePath)) {
        require $filePath;
    } else {
        http_response_code(500); // Internal Server Error
        throw new Exception("Lỗi hệ thống: File xử lý cho action '{$action}' không tồn tại.");
    }

} catch (Exception $e) {
    // Xử lý lỗi tập trung
    if (http_response_code() < 400) { // Nếu chưa có mã lỗi nào được set
        http_response_code(400); // Mặc định là Bad Request
    }
    echo json_encode(['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()]);
}

$conn->close();