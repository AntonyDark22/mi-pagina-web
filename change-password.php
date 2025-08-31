<?php
session_start();
require 'config.php';
if (!isset($_SESSION['user'])) {
    header("Location: /Prueba1/Proyecto/index.html");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8"/>
  <title>Cambiar contraseña</title>
  <link rel="stylesheet" href="style.css"/>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet"/>
  <style>
    *{margin:0;padding:0;box-sizing:border-box;}
    body{
      font-family:'Segoe UI',sans-serif;
      background:linear-gradient(-45deg,#667eea,#764ba2,#f093fb,#f5576c);
      background-size:400% 400%;
      animation:gradientBG 15s ease infinite;
      color:#fff;
      min-height:100vh;
    }
    @keyframes gradientBG{0%{background-position:0% 50%}50%{background-position:100% 50%}100%{background-position:0% 50%}}
    .sidebar{
      position:fixed;top:0;left:0;width:220px;height:100vh;
      background:rgba(255 255 255 / 0.08);backdrop-filter:blur(10px);
      padding:30px 20px;display:flex;flex-direction:column;gap:25px;
    }
    .sidebar-header{text-align:center;font-weight:600;font-size:1.2rem;}
    .sidebar-menu{list-style:none;}
    .sidebar-menu li{margin-bottom:15px;}
    .sidebar-menu a{color:#fff;text-decoration:none;font-weight:500;display:flex;align-items:center;gap:8px;transition:.2s}
    .sidebar-menu a:hover{color:#f093fb;}
    .content{margin-left:240px;padding:40px 20px;display:flex;align-items:center;justify-content:center;}
    .form-box{max-width:420px;width:100%;background:rgba(255 255 255 / 0.08);border:1px solid rgba(255 255 255 / 0.3);border-radius:20px;backdrop-filter:blur(10px);padding:30px 40px;}
    .form-box h2{margin-bottom:25px;text-align:center;}
    .input-group{position:relative;margin-bottom:15px;}
    .input-group .icon{position:absolute;left:15px;top:50%;transform:translateY(-50%);font-size:18px;}
    .input-group input{width:100%;padding:14px 15px 14px 45px;border:none;border-radius:12px;background:rgba(255 255 255 / 0.15);color:#fff;font-weight:600;}
    .input-group input::placeholder{color:#ddd;}
    .password-help{list-style:none;padding-left:18px;font-size:.85rem;margin-top:4px;}
    .password-help li{position:relative;margin-bottom:2px;color:#ffffff;}
    .password-help li.valid{color:#4caf50!important;font-weight:bold!important;}
    .password-help li::before{content:"✖";position:absolute;left:-15px;}
    .password-help li.valid::before{content:"✔";}
    .btn-primary{width:100%;padding:12px;border:none;border-radius:12px;background:linear-gradient(135deg,#667eea,#764ba2,#f093fb);color:#fff;font-size:16px;cursor:pointer;transition:all .3s}
    .btn-primary:hover{transform:translateY(-3px);box-shadow:0 12px 25px rgba(0,0,0,0.4);}
    .error{color:#ff4d4d;font-size:.9rem;margin-top:5px;text-align:center;}
    @media(max-width:600px){
      .sidebar{position:relative;width:100%;height:auto;}
      .content{margin-left:0;padding:20px;}
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <nav class="sidebar">
    <div class="sidebar-header">
      Cambiar contraseña
    </div>
    <ul class="sidebar-menu">
      <li><a href="dashboard.php"><i class="fas fa-arrow-left"></i> Volver Dashboard</a></li>
      <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Cerrar sesión</a></li>
    </ul>
  </nav>

  <!-- Contenido -->
  <main class="content">
    <div class="form-box">
      <h2>Cambiar contraseña</h2>
      <form id="changeForm">
        <div class="input-group">
          <i class="icon fas fa-lock"></i>
          <input type="password" id="currentPassword" placeholder="Contraseña actual" required>
        </div>

        <div class="input-group">
          <i class="icon fas fa-key"></i>
          <input type="password" id="newPassword" placeholder="Nueva contraseña" required>
        </div>

        <ul id="passwordHelp" class="password-help">
          <li id="length">8+ caracteres</li>
          <li id="lower">minúscula</li>
          <li id="upper">mayúscula</li>
          <li id="number">número</li>
          <li id="special">carácter especial</li>
        </ul>

        <div class="input-group">
          <i class="icon fas fa-key"></i>
          <input type="password" id="confirmNew" placeholder="Confirmar nueva contraseña" required>
        </div>
        <p id="matchMsg" class="error"></p>

        <button type="submit" class="btn-primary">Actualizar contraseña</button>
        <p id="error" class="error"></p>
      </form>
    </div>
  </main>

  <!-- Script de validación y envío -->
  <script>
    const password = document.getElementById('newPassword');
    const confirmPassword = document.getElementById('confirmNew');
    const error = document.getElementById('error');
    const matchMsg = document.getElementById('matchMsg');

    const length  = document.getElementById('length');
    const lower   = document.getElementById('lower');
    const upper   = document.getElementById('upper');
    const number  = document.getElementById('number');
    const special = document.getElementById('special');

    function validatePassword() {
      const val = password.value;
      length.classList.toggle('valid', val.length >= 8);
      lower.classList.toggle('valid', /[a-z]/.test(val));
      upper.classList.toggle('valid', /[A-Z]/.test(val));
      number.classList.toggle('valid', /\d/.test(val));
      special.classList.toggle('valid', /[!@#$%^&*(),.?":{}|<>]/.test(val));
      return [length, lower, upper, number, special].every(li => li.classList.contains('valid'));
    }

    function checkMatch() {
      const match = confirmPassword.value === password.value;
      matchMsg.textContent = match ? '' : 'Las contraseñas no coinciden';
    }

    password.addEventListener('input', () => { validatePassword(); checkMatch(); });
    confirmPassword.addEventListener('input', checkMatch);

    document.getElementById('changeForm').addEventListener('submit', async e => {
      e.preventDefault();
      const current = document.getElementById('currentPassword').value;
      const newPass = password.value;

      if (!validatePassword()) {
        error.textContent = 'La contraseña no cumple los requisitos.';
        return;
      }
      if (newPass !== confirmPassword.value) {
        error.textContent = 'Las contraseñas no coinciden.';
        return;
      }

      const res = await fetch('/Prueba1/Proyecto/update-password.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ current, newPass })
      });
      const data = await res.json();
      error.textContent = data.message;
      if (res.ok) {
        alert('Contraseña actualizada.');
        location.href = '/Prueba1/Proyecto/dashboard.php';
      }
    });
  </script>

</body>
</html>