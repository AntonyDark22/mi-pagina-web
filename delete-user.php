<?php
session_start();
require 'config.php';

// Verificar que sea admin
if (!isset($_SESSION['user']) || $_SESSION['user'] !== 'admin') {
    http_response_code(403);
    exit('Acceso denegado');
}

// Verificar token CSRF
if (!isset($_POST['csrf']) || $_POST['csrf'] !== $_SESSION['csrf']) {
    http_response_code(403);
    exit('Token inválido');
}

// Verificar método y ID
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = (int) $_POST['id'];
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$id]);
}

// Regenerar token (opcional pero recomendado)
$_SESSION['csrf'] = bin2hex(random_bytes(32));

header("Location: admin.php?deleted=1");
exit;
?>