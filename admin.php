<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user'] !== 'admin') {
    header("Location: /Prueba1/Proyecto/dashboard.php");
    exit;
}
if (!isset($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}
require 'config.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8"/>
  <title>Panel de Administrador</title>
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
    .wrapper{max-width:1000px;background:rgba(255 255 255 / 0.08);border:1px solid rgba(255 255 255 / 0.3);border-radius:20px;backdrop-filter:blur(10px);padding:30px;}
    h1{text-align:center;margin-bottom:30px;font-size:2rem;}
    .flash-message{background:rgba(76,175,80,0.25);border-left:4px solid #4caf50;padding:12px;border-radius:8px;margin-bottom:20px;text-align:center;}
    .fade-out{opacity:0;transition:opacity .4s;}
    .toolbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:15px;flex-wrap:wrap;gap:10px;}
    .btn-danger{background:#ff4d4d;border:none;border-radius:12px;padding:8px 14px;color:#fff;cursor:pointer;font-size:.9rem;transition:.3s}
    .btn-danger:disabled{opacity:.5;cursor:not-allowed;}
    .btn-danger:hover:not(:disabled){background:#e60000;}
    .search-box input{width:300px;max-width:100%;padding:10px 15px;border:none;border-radius:12px;background:rgba(255 255 255 / 0.15);color:#fff;}
    .search-box input::placeholder{color:#ddd;}
    .table-wrapper{overflow-x:auto;}
    table{width:100%;border-collapse:collapse;min-width:600px;}
    th,td{padding:14px 12px;text-align:left;}
    th{background:rgba(255 255 255 / 0.1);}
    tbody tr{border-bottom:1px solid rgba(255 255 255 / 0.1);transition:background .3s;}
    tbody tr:hover{background:rgba(255 255 255 / 0.05);}
    .checkbox-row{cursor:pointer;}
    @media(max-width:600px){
      .sidebar{position:relative;width:100%;height:auto;}
      .content{margin-left:0;padding:20px;}
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <nav class="sidebar">
    <div class="sidebar-header">Admin Panel</div>
    <ul class="sidebar-menu">
      <li><a href="dashboard.php"><i class="fas fa-arrow-left"></i> Volver Dashboard</a></li>
      <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Cerrar sesión</a></li>
    </ul>
  </nav>

  <!-- Contenido -->
  <main class="content">
    <div class="wrapper">
      <h1>Lista de usuarios</h1>

      <?php if (isset($_GET['deleted'])): ?>
        <div class="flash-message" id="flash">✅ Usuarios eliminados con éxito.</div>
      <?php endif; ?>

      <form action="delete-users.php" method="post" id="bulkForm">
        <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
        <div class="toolbar">
          <div class="search-box">
            <input type="text" id="searchInput" placeholder="Buscar usuario...">
          </div>
          <button type="submit" class="btn-danger" id="deleteBtn" disabled>
            <i class="fas fa-trash-alt"></i> Eliminar seleccionados
          </button>
        </div>

        <div class="table-wrapper">
          <table id="userTable">
            <thead>
              <tr>
                <th style="width: 40px;"><input type="checkbox" id="selectAll"></th>
                <th>ID</th>
                <th>Usuario</th>
                <th>Email</th>
              </tr>
            </thead>
            <tbody>
            <?php
              $stmt = $pdo->query("SELECT id, username, email FROM users ORDER BY id ASC");
              while ($user = $stmt->fetch()):
            ?>
              <tr class="checkbox-row">
                <td><input type="checkbox" name="ids[]" value="<?= $user['id'] ?>"></td>
                <td><?= $user['id'] ?></td>
                <td><?= htmlspecialchars($user['username']) ?></td>
                <td><?= htmlspecialchars($user['email']) ?></td>
              </tr>
            <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </form>
    </div>
  </main>

  <script>
    // Auto-hide flash
    const flash = document.getElementById('flash');
    if (flash) {
      setTimeout(() => { flash.classList.add('fade-out'); setTimeout(() => flash.remove(), 400); }, 2500);
    }

    // Select / deselect all
    const selectAll  = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('input[name="ids[]"]');
    const deleteBtn  = document.getElementById('deleteBtn');

    selectAll.addEventListener('change', () => {
      checkboxes.forEach(cb => cb.checked = selectAll.checked);
      toggleDeleteBtn();
    });

    checkboxes.forEach(cb => cb.addEventListener('change', toggleDeleteBtn));

    function toggleDeleteBtn() {
      const anyChecked = [...checkboxes].some(cb => cb.checked);
      deleteBtn.disabled = !anyChecked;
    }

    // Búsqueda en tiempo real
    document.getElementById('searchInput').addEventListener('keyup', function () {
      const filter = this.value.toLowerCase();
      document.querySelectorAll('#userTable tbody tr').forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
      });
    });

    // Confirmación antes de eliminar
    document.getElementById('bulkForm').addEventListener('submit', e => {
      const selected = [...checkboxes].filter(cb => cb.checked);
      if (!selected.length || !confirm('¿Eliminar los usuarios seleccionados?')) {
        e.preventDefault();
      }
    });
  </script>

</body>
</html>