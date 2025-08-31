<?php
session_start();
require 'config.php';

// Solo admin
if (!isset($_SESSION['user']) || $_SESSION['user'] !== 'admin') {
    http_response_code(403);
    exit('Acceso denegado');
}

// CSRF
if (!isset($_POST['csrf']) || $_POST['csrf'] !== $_SESSION['csrf']) {
    http_response_code(403);
    exit('Token inválido');
}

// IDs a borrar
$ids = $_POST['ids'] ?? [];
if (!is_array($ids)) {
    $ids = [(int)$ids];
}

$ids = array_map('intval', $ids);
if (!$ids) {
    header("Location: admin.php");
    exit;
}

$placeholders = implode(',', array_fill(0, count($ids), '?'));
$stmt = $pdo->prepare("DELETE FROM users WHERE id IN ($placeholders)");
$stmt->execute($ids);

// Regenerar token opcional
$_SESSION['csrf'] = bin2hex(random_bytes(32));

header("Location: admin.php?deleted=1");
exit;
?>