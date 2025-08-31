<?php
require 'config.php';

$token = $_GET['token'] ?? '';
$stmt = $pdo->prepare("SELECT username FROM users WHERE reset_token = ? AND reset_expires > ?");
$stmt->execute([$token, time()]);
$user = $stmt->fetch();
if (!$user) {
    exit('Token inválido o expirado');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8"/>
  <title>Nueva contraseña</title>
  <link rel="stylesheet" href="style.css"/>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet"/>
  <style>
    body.login-page{display:flex;align-items:center;justify-content:center;height:100vh;background:linear-gradient(-45deg,#667eea,#764ba2,#f093fb,#f5576c);background-size:400% 400%;animation:gradientBG 15s ease infinite;color:#fff}
    .login-container{width:360px;padding:35px 30px;border-radius:20px;background:rgba(255 255 255 / 0.08);border:1px solid rgba(255 255 255 / 0.3);box-shadow:0 25px 50px rgba(0,0,0,0.45)}
    .input-group{position:relative;margin-bottom:14px}
    .input-group .icon{position:absolute;left:15px;top:50%;transform:translateY(-50%);font-size:18px;color:#fff}
    .input-group input{width:100%;padding:14px 15px 14px 45px;border:none;border-radius:12px;background:rgba(255 255 255 / 0.2);color:#fff;font-weight:600}
    .btn-primary{width:100%;padding:12px;border:none;border-radius:12px;background:linear-gradient(135deg,#667eea,#764ba2,#f093fb);color:#fff;font-size:16px;cursor:pointer}
    .btn-primary:hover{transform:translateY(-3px);box-shadow:0 12px 25px rgba(0,0,0,0.4)}
    .error{color:#ff4d4d;margin-top:5px}
  </style>
</head>
<body class="login-page">
  <div class="login-container">
    <h2>Nueva contraseña</h2>
    <form id="resetForm">
      <input type="hidden" id="token" value="<?= htmlspecialchars($token) ?>">
      <div class="input-group">
        <i class="icon fas fa-key"></i>
        <input type="password" id="newPassword" placeholder="Nueva contraseña" required>
      </div>
      <div class="input-group">
        <i class="icon fas fa-key"></i>
        <input type="password" id="confirmNew" placeholder="Confirmar contraseña" required>
      </div>
      <button class="btn-primary">Restablecer</button>
      <p id="error" class="error"></p>
    </form>
  </div>

  <script>
    document.getElementById('resetForm').addEventListener('submit', async e => {
      e.preventDefault();
      const token = document.getElementById('token').value;
      const newPass = document.getElementById('newPassword').value;
      const confirm = document.getElementById('confirmNew').value;
      const error = document.getElementById('error');

      if (newPass !== confirm) {
        error.textContent = 'Las contraseñas no coinciden';
        return;
      }
      const res = await fetch('reset-password-action.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({token, newPass})
      });
      const data = await res.json();
      error.textContent = data.message;
      if (res.ok) {
        alert('Contraseña restablecida');
        location.href = 'index.html';
      }
    });
  </script>
</body>
</html>