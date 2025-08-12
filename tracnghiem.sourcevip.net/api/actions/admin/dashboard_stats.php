<?php
$stats = [];
$result_users = $conn->query("SELECT COUNT(ID) as total FROM users");
$stats['total_users'] = $result_users->fetch_assoc()['total'];
$result_questions = $conn->query("SELECT COUNT(id) as total FROM questions");
$stats['total_questions'] = $result_questions->fetch_assoc()['total'];
$result_history = $conn->query("SELECT COUNT(*) as total FROM quiz_history");
$stats['total_quizzes'] = $result_history->fetch_assoc()['total'];
$result_new_users = $conn->query("SELECT COUNT(ID) as total FROM users WHERE user_registered >= DATE_SUB(NOW(), INTERVAL 7 DAY)");
$stats['new_users_last_7_days'] = $result_new_users->fetch_assoc()['total'];
$chart_data_query = "
    SELECT DATE(user_registered) as registration_date, COUNT(ID) as new_users
    FROM users
    WHERE user_registered >= DATE_SUB(NOW(), INTERVAL 30 DAY)
    GROUP BY DATE(user_registered)
    ORDER BY registration_date ASC
";
$result_chart = $conn->query($chart_data_query);
$stats['chart_data'] = $result_chart->fetch_all(MYSQLI_ASSOC);

echo json_encode(['success' => true, 'data' => $stats]);