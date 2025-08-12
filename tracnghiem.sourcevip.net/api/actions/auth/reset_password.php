<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$email = $_POST['email'] ?? '';
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    throw new Exception("Địa chỉ email không hợp lệ.");
}

$stmt = $conn->prepare("SELECT ID, display_name FROM users WHERE user_email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($user = $result->fetch_assoc()) {
    $token = bin2hex(random_bytes(32));
    $expires = date("Y-m-d H:i:s", time() + 3600); 

    $update_stmt = $conn->prepare("UPDATE users SET reset_token = ?, reset_token_expires = ? WHERE ID = ?");
    $update_stmt->bind_param("ssi", $token, $expires, $user['ID']);
    
    if ($update_stmt->execute()) {
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->CharSet    = 'UTF-8';
            $mail->Host       = $_ENV['MAIL_HOST'];
            $mail->SMTPAuth   = true;
            $mail->Username   = $_ENV['MAIL_USERNAME'];
            $mail->Password   = $_ENV['MAIL_PASSWORD'];
            $mail->SMTPSecure = $_ENV['MAIL_SMTP_SECURE'] ?? PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port       = $_ENV['MAIL_PORT'] ?? 465;

            $mail->setFrom($_ENV['MAIL_FROM_ADDRESS'], $_ENV['MAIL_FROM_NAME']);
            $mail->addAddress($email, $user['display_name']);

            $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
            $host = $_SERVER['HTTP_HOST'];
            $base_path = dirname($_SERVER['PHP_SELF'], 2); 
            $reset_link = "{$protocol}://{$host}{$base_path}/reset-password.html?token=" . $token;

            $mail->isHTML(true);
            $mail->Subject = 'Yêu cầu đặt lại mật khẩu cho ' . ($_ENV['MAIL_FROM_NAME'] ?? 'Kho Trắc Nghiệm');
            $mail->Body    = "Xin chào <b>{$user['display_name']}</b>,<br><br>Bạn đã yêu cầu đặt lại mật khẩu. Vui lòng nhấn vào liên kết dưới đây để tiếp tục:<br><a href='{$reset_link}' style='color: #007bff; text-decoration: none;'>Đặt lại mật khẩu của bạn</a><br><br>Liên kết sẽ hết hạn sau 1 giờ.<br><br>Nếu bạn không yêu cầu điều này, vui lòng bỏ qua email này.";
            $mail->AltBody = "Xin chào {$user['display_name']},\n\nBạn đã yêu cầu đặt lại mật khẩu. Vui lòng truy cập liên kết sau:\n{$reset_link}\n\nLiên kết sẽ hết hạn sau 1 giờ.";
            $mail->send();
        } catch (Exception $e) {
            error_log("PHPMailer Error: " . $mail->ErrorInfo);
        }
    }
}
echo json_encode(['success' => true, 'message' => 'Nếu email của bạn tồn tại trong hệ thống, bạn sẽ sớm nhận được một liên kết để đặt lại mật khẩu.']);