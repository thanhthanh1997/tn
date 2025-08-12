<?php
// File: /api/actions/quiz/save_quiz_result.php

/**
 * [HELPER FUNCTION]
 * Kiểm tra và trao huy hiệu cho người dùng, đồng thời trả về các huy hiệu vừa đạt được.
 * @param mysqli $conn Đối tượng kết nối CSDL
 * @param int $userId ID của người dùng
 * @return array Mảng chứa thông tin các huy hiệu mới đã được trao.
 */
if (!function_exists('checkAndAwardBadges')) {
    function checkAndAwardBadges(mysqli $conn, int $userId): array {
        // Lấy danh sách tất cả huy hiệu và các huy hiệu người dùng đã có
        $allBadges = $conn->query("SELECT * FROM badges")->fetch_all(MYSQLI_ASSOC);
        $userBadgesResult = $conn->query("SELECT badge_id FROM user_badges WHERE user_id = " . $userId);
        $userBadgesIds = array_column($userBadgesResult->fetch_all(MYSQLI_ASSOC), 'badge_id');

        // Lọc ra những huy hiệu người dùng chưa có để kiểm tra
        $badgesToCheck = array_filter($allBadges, function($badge) use ($userBadgesIds) {
            return !in_array($badge['id'], $userBadgesIds);
        });
        
        $newlyAwardedBadges = []; // Mảng để lưu các huy hiệu mới

        if (empty($badgesToCheck)) {
            return $newlyAwardedBadges; // Người dùng đã có tất cả huy hiệu
        }
        
        $awardStmt = $conn->prepare("INSERT INTO user_badges (user_id, badge_id, achieved_at) VALUES (?, ?, NOW())");

        foreach ($badgesToCheck as $badge) {
            $shouldAward = false; // Cờ để quyết định có trao huy hiệu không

            // Kiểm tra điều kiện dựa trên trigger_action
            switch ($badge['trigger_action']) {
                case 'complete_quiz_total':
                    $requiredCount = (int)$badge['trigger_value'];
                    $res = $conn->query("SELECT COUNT(*) as count FROM quiz_history WHERE userId = " . $userId);
                    $totalQuizzes = (int)$res->fetch_assoc()['count'];
                    if ($totalQuizzes >= $requiredCount) $shouldAward = true;
                    break;

                case 'complete_all_subjects':
                    $totalSubjectsRes = $conn->query("SELECT COUNT(*) as count FROM subjects");
                    $totalSubjects = (int)$totalSubjectsRes->fetch_assoc()['count'];
                    $distinctSubjectsRes = $conn->query("SELECT COUNT(DISTINCT subject) as count FROM quiz_history WHERE userId = " . $userId);
                    $userDistinctSubjects = (int)$distinctSubjectsRes->fetch_assoc()['count'];
                    if ($userDistinctSubjects >= $totalSubjects) $shouldAward = true;
                    break;

                case 'perfect_score_subject_count':
                    list($subjectSlug, $requiredCount) = explode(':', $badge['trigger_value']);
                    $requiredCount = (int)$requiredCount;
                    $perfectStmt = $conn->prepare("SELECT COUNT(*) as count FROM quiz_history WHERE userId = ? AND subject = ? AND score = totalQuestions");
                    $perfectStmt->bind_param("is", $userId, $subjectSlug);
                    $perfectStmt->execute();
                    $perfectScoreCount = (int)$perfectStmt->get_result()->fetch_assoc()['count'];
                    $perfectStmt->close();
                    if ($perfectScoreCount >= $requiredCount) $shouldAward = true;
                    break;
                
                case 'complete_after_hour':
                    $requiredHour = (int)$badge['trigger_value'];
                    $currentHour = (int)date('H'); // Lấy giờ hiện tại của server
                    if ($currentHour >= $requiredHour) $shouldAward = true;
                    break;
            }

            // Nếu đủ điều kiện, trao huy hiệu
            if ($shouldAward) {
                $badgeId = (int)$badge['id'];
                $awardStmt->bind_param("ii", $userId, $badgeId);
                if ($awardStmt->execute()) {
                    $newlyAwardedBadges[] = $badge; // Thêm huy hiệu vào danh sách trả về
                }
            }
        }
        $awardStmt->close();
        return $newlyAwardedBadges;
    }
}

/**
 * [HELPER FUNCTION]
 * Cập nhật chuỗi ngày học cho người dùng.
 * @param mysqli $conn
 * @param int $userId
 */
if (!function_exists('updateUserStreak')) {
    function updateUserStreak(mysqli $conn, int $userId) {
        $stmt = $conn->prepare("SELECT last_activity_date, streak_count FROM users WHERE ID = ?");
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$result) return;

        $lastActivityDate = $result['last_activity_date'];
        $currentStreak = (int)$result['streak_count'];
        $today = new DateTime('now', new DateTimeZone('Asia/Ho_Chi_Minh'));
        $todayStr = $today->format('Y-m-d');

        if ($lastActivityDate === $todayStr) return;

        $yesterday = $today->modify('-1 day')->format('Y-m-d');
        $newStreak = ($lastActivityDate === $yesterday) ? $currentStreak + 1 : 1;

        $updateStmt = $conn->prepare("UPDATE users SET streak_count = ?, last_activity_date = ? WHERE ID = ?");
        $updateStmt->bind_param('isi', $newStreak, $todayStr, $userId);
        if (!$updateStmt->execute()) {
            throw new Exception("Lỗi khi cập nhật chuỗi ngày học: " . $updateStmt->error);
        }
        $updateStmt->close();
    }
}

/**
 * [HELPER FUNCTION]
 * Cộng điểm kinh nghiệm và xử lý lên cấp cho người dùng.
 * @param mysqli $conn
 * @param int $userId
 * @param int $score Số điểm đạt được
 */
if (!function_exists('addXpAndLevelUp')) {
    function addXpAndLevelUp(mysqli $conn, int $userId, int $score) {
        if ($score <= 0) return;

        $stmt = $conn->prepare("SELECT level, xp FROM users WHERE ID = ?");
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$user) return;

        $currentLevel = (int)$user['level'];
        $currentXp = (int)$user['xp'];
        $xpGained = $score * 10;
        $newXp = $currentXp + $xpGained;
        $xpNeededForNextLevel = $currentLevel * 100;
        $newLevel = $currentLevel;

        while ($newXp >= $xpNeededForNextLevel) {
            $newLevel++;
            $newXp -= $xpNeededForNextLevel;
            $xpNeededForNextLevel = $newLevel * 100;
        }

        $updateStmt = $conn->prepare("UPDATE users SET level = ?, xp = ? WHERE ID = ?");
        $updateStmt->bind_param('iii', $newLevel, $newXp, $userId);
        if (!$updateStmt->execute()) {
            throw new Exception("Lỗi khi cập nhật level và xp: " . $updateStmt->error);
        }
        $updateStmt->close();
    }
}


// ===================================
// == BẮT ĐẦU LOGIC XỬ LÝ CHÍNH     ==
// ===================================

// Lấy dữ liệu an toàn từ session và POST
$userId = $_SESSION['userId'];
$recordId = uniqid('rec_');
$subject = $_POST['subject'];
$score = (int)$_POST['score'];
$totalQuestions = (int)$_POST['totalQuestions'];
$answers = json_decode($_POST['answers'] ?? '[]', true);

// Bắt đầu một transaction để đảm bảo tất cả các lệnh đều thành công hoặc thất bại cùng nhau
$conn->begin_transaction();

try {
    // 1. Lưu vào bảng lịch sử chung
    $stmt_history = $conn->prepare("INSERT INTO quiz_history (recordId, userId, subject, score, totalQuestions, completionDate) VALUES (?, ?, ?, ?, ?, NOW())");
    $stmt_history->bind_param("sisis", $recordId, $userId, $subject, $score, $totalQuestions);
    $stmt_history->execute();
    $stmt_history->close();

    // 2. Lưu chi tiết từng câu trả lời (nếu có)
    if (!empty($answers)) {
        $questionIds = array_map(function($a) { return $a['questionId']; }, $answers);
        if(!empty($questionIds)) {
            $placeholders = implode(',', array_fill(0, count($questionIds), '?'));
            $types = str_repeat('i', count($questionIds));
            $correctAnswersMap = [];
            $q_stmt = $conn->prepare("SELECT id, CorrectAnswer FROM questions WHERE id IN ($placeholders)");
            $q_stmt->bind_param($types, ...$questionIds);
            $q_stmt->execute();
            $result = $q_stmt->get_result();
            while ($row = $result->fetch_assoc()) {
                $correctAnswersMap[$row['id']] = $row['CorrectAnswer'];
            }
            $q_stmt->close();
            
            $stmt_answer = $conn->prepare("INSERT INTO user_answers (user_id, question_id, quiz_history_id, selected_option, is_correct) VALUES (?, ?, ?, ?, ?)");
            foreach ($answers as $answer) {
                $questionId = $answer['questionId'];
                $selectedOption = $answer['selectedOption'];
                $correctAnswer = $correctAnswersMap[$questionId] ?? null;
                $is_correct = ($selectedOption === $correctAnswer) ? 1 : 0;
                $stmt_answer->bind_param("iissi", $userId, $questionId, $recordId, $selectedOption, $is_correct);
                $stmt_answer->execute();
            }
            $stmt_answer->close();
        }
    }
    
    // 3. Cập nhật chuỗi ngày học, XP và KIỂM TRA HUY HIỆU
    updateUserStreak($conn, $userId);
    addXpAndLevelUp($conn, $userId, $score);
    $newBadges = checkAndAwardBadges($conn, $userId);
    
    // 4. Nếu mọi thứ thành công, xác nhận tất cả thay đổi trong CSDL
    $conn->commit();
    
    // 5. Gửi phản hồi thành công về cho frontend, kèm theo danh sách huy hiệu mới (nếu có)
    echo json_encode([
        'success' => true, 
        'message' => 'Kết quả đã được lưu thành công.',
        'newBadges' => $newBadges
    ]);

} catch (Exception $e) {
    // Nếu có bất kỳ lỗi nào xảy ra ở trên, hoàn tác tất cả thay đổi
    $conn->rollback();

    // Ghi lỗi ra file log của server để debug và trả về thông báo lỗi chung
    http_response_code(500);
    error_log('Quiz Save Error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Lỗi hệ thống khi lưu kết quả.']);
}