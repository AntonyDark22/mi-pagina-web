<?php
require 'config.php';

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$token = $input['token'] ?? '';
$pass  = $input['newPass'] ?? '';

if (!$token || !$pass) {
    http_response_code(400);
    echo json_encode(['message' => 'Datos incompletos']);
    exit;
}

$stmt = $pdo->prepare("SELECT username FROM users WHERE reset_token = ? AND reset_expires > ?");
$stmt->execute([$token, time()]);
$user = $stmt->fetch();
if (!$user) {
    http_response_code(400);
    echo json_encode(['message' => 'Token inválido o expirado']);
    exit;
}

$hash = password_hash($pass, PASSWORD_DEFAULT);
$pdo->prepare("UPDATE users SET password = ?, reset_token = NULL, reset_expires = NULL WHERE reset_token = ?")
    ->execute([$hash, $token]);

echo json_encode(['message' => 'Contraseña actualizada']);
?>