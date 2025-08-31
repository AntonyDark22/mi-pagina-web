<?php
require 'config.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$email = $input['email'] ?? '';

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['message' => 'Correo inválido']);
    exit;
}

$stmt = $pdo->prepare("SELECT username FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();
if (!$user) {
    echo json_encode(['message' => 'Correo no registrado']);
    exit;
}

$token = bin2hex(random_bytes(32));
$expires = time() + 60 * 30; // 30 min

$pdo->prepare("UPDATE users SET reset_token = ?, reset_expires = ? WHERE email = ?")
    ->execute([$token, $expires, $email]);

$link = "https://tudominio.com/reset-password.php?token=$token";

$mail = new PHPMailer(true);
try {
    // === CONFIGURACIÓN SMTP ===
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'antonybasanta18@gmail.com';
    $mail->Password   = 'rsxi jfmb jrgn okxj';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    $mail->setFrom('antonybasanta18@gmail.com', 'Tu App');
    $mail->addAddress($email);
    $mail->isHTML(true);
    $mail->Subject = 'Restablece tu contraseña';
    $mail->Body    = "Haz clic en el siguiente enlace para restablecer tu contraseña:<br><a href=\"$link\">$link</a>";

    $mail->send();
    echo json_encode(['message' => 'Correo enviado']);
} catch (Exception $e) {
    echo json_encode(['message' => 'Error al enviar correo']);
}
?>