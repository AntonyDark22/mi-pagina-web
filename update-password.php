<?php
session_start();
require 'config.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user'])) {
    http_response_code(401);
    echo json_encode(['message' => 'No autenticado']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$current = $input['current'] ?? '';
$newPass = $input['newPass'] ?? '';

if (!$current || !$newPass) {
    http_response_code(400);
    echo json_encode(['message' => 'Faltan datos']);
    exit;
}

$stmt = $pdo->prepare("SELECT password FROM users WHERE username = ?");
$stmt->execute([$_SESSION['user']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user || !password_verify($current, $user['password'])) {
    http_response_code(400);
    echo json_encode(['message' => 'Contraseña actual incorrecta']);
    exit;
}

$hash = password_hash($newPass, PASSWORD_DEFAULT);
$pdo->prepare("UPDATE users SET password = ? WHERE username = ?")
    ->execute([$hash, $_SESSION['user']]);

echo json_encode(['message' => 'Contraseña actualizada']);
?>