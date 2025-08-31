<?php
session_start();
// ========== EXPIRACIÓN DE SESIÓN ==========
if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > 900)) {
    session_unset();
    session_destroy();
    header("Location: /Prueba1/Proyecto/index.html");
    exit;
}
$_SESSION['LAST_ACTIVITY'] = time();
// ========== FIN EXPIRACIÓN ==========


if (!isset($_SESSION['user'])) {
    header("Location: /Prueba1/Proyecto/index.html");
    exit;
}
?>



<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8"/>
  <title>Dashboard</title>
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
    .content{margin-left:240px;padding:40px 20px;}
    .wrapper{max-width:800px;background:rgba(255 255 255 / 0.08);border:1px solid rgba(255 255 255 / 0.3);border-radius:20px;backdrop-filter:blur(10px);padding:40px;}
    h1{margin-bottom:20px;text-align:center;font-size:2rem;}
    p{line-height:1.6;font-size:1.1rem;text-align:center;}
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
      Hola, <?= htmlspecialchars($_SESSION['user']) ?>
    </div>
    <ul class="sidebar-menu">
      <li><a href="dashboard.php"><i class="fas fa-home"></i> Inicio</a></li>
      <li><a href="change-password.php"><i class="fas fa-key"></i> Cambiar contraseña</a></li>
      <?php if ($_SESSION['user'] === 'admin'): ?>
        <li><a href="admin.php"><i class="fas fa-users-cog"></i> Administrar usuarios</a></li>
      <?php endif; ?>
      <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Cerrar sesión</a></li>
    </ul>
  </nav>

  <!-- Contenido -->
  <main class="content">
    <div class="wrapper">
      <h1>Bienvenido al Dashboard</h1>
      <p>Contenido protegido aquí. <br>¡Explora las opciones del menú lateral!</p>
    </div>
  </main>

</body>
</html>