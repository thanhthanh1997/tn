<?php
$query = "
    SELECT 
        u.display_name, 
        SUM(qh.score) as totalScore
    FROM quiz_history qh
    JOIN users u ON qh.userId = u.ID
    GROUP BY qh.userId
    ORDER BY totalScore DESC
    LIMIT 10
";
$result = $conn->query($query);
$leaderboard = $result->fetch_all(MYSQLI_ASSOC);
echo json_encode(['success' => true, 'leaderboard' => $leaderboard]);