<?php
// Cargar PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$mail = new PHPMailer(true);

try {
    // === CONFIGURACIÓN SMTP ===
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'antonybasanta18@gmail.com';   // <-- cambia
    $mail->Password   = 'rsxi jfmb jrgn okxj';     // <-- cambia
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    // === CORREO DE PRUEBA ===
    $mail->setFrom('TU_CORREO@gmail.com', 'Tu App');
    $mail->addAddress('DESTINO@gmail.com');      // <-- cambia
    $mail->Subject = 'Prueba PHPMailer';
    $mail->Body    = '¡Conexión SMTP exitosa!';

    $mail->send();
    echo '<h2 style="color:green">✅ Correo enviado correctamente</h2>';
} catch (Exception $e) {
    echo '<h2 style="color:red">❌ Error al enviar</h2>';
    echo '<pre>' . $mail->ErrorInfo . '</pre>';
}
?>