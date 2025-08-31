<?php
session_start();
session_destroy();
header('Location: /Prueba1/Proyecto/index.html');
exit;
?>