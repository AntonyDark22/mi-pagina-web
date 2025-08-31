<?php
session_start();
require 'config.php';

// --- RATE-LIMIT ---
$ip   = $_SERVER['REMOTE_ADDR'];
$max  = 5;
$win  = 300; // 5 min

$stmt = $pdo->prepare("SELECT COUNT(*) FROM login_attempts WHERE ip = ? AND time > (UNIX_TIMESTAMP() - ?)");
$stmt->execute([$ip, $win]);
if ($stmt->fetchColumn() >= $max) {
    http_response_code(429);
    echo json_encode(['message' => 'Demasiados intentos. Prueba en 5 min.']);
    exit;
}

// --- LOGIN NORMAL ---
header('Content-Type: application/json');
$input = json_decode(file_get_contents('php://input'), true);

$username = $input['username'] ?? '';
$password = $input['password'] ?? '';

if (!$username || !$password) {
    http_response_code(400);
    echo json_encode(['message' => 'Datos incompletos']);
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
$stmt->execute([$username]);
$user = $stmt->fetch();

if ($user && password_verify($password, $user['password'])) {
    // Limpiar intentos previos
    $pdo->prepare("DELETE FROM login_attempts WHERE ip = ?")->execute([$ip]);
    $_SESSION['user'] = $user['username'];
    session_regenerate_id(true);   // ← ID nuevo + destruye el anterior
    echo json_encode(['message' => 'Login exitoso']);
} else {
    // Registrar intento fallido
    $pdo->prepare("INSERT INTO login_attempts (ip, time) VALUES (?, UNIX_TIMESTAMP())")
        ->execute([$ip]);
    http_response_code(401);
    echo json_encode(['message' => 'Usuario o contraseña incorrectos']);
}
?>