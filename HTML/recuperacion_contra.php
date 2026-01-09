<?php
session_start(); 

// --- CAMBIO AQUÍ: Quitamos 'src/' porque los tienes en la misma carpeta ---
require 'PHPMailer.php';
require 'SMTP.php';
require 'Exception.php';
require_once 'conexion.php'; 

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email_usuario = $_POST['correo'];
    $elToken = bin2hex(random_bytes(16));
    // Token válido por 3 horas (aprox)
    $tiempo = date('Y-m-d H:i:s', time() + 11000); 

    // 1. Guardar token en BBDD
    // IMPORTANTE: Recuerda que debes haber ejecutado el SQL para crear estas columnas
    $consulta = $conexion->prepare("UPDATE usuarios SET token=?, token_temporal=? WHERE email=?");
    
    if (!$consulta) {
        die("Error SQL: " . $conexion->error . "<br>Asegúrate de haber añadido las columnas 'token' y 'token_temporal' a tu base de datos.");
    }

    $consulta->bind_param("sss", $elToken, $tiempo, $email_usuario);
    $consulta->execute();
    
    // Si el correo no existe, redirigimos al login por seguridad
    if ($consulta->affected_rows === 0) {
        $_SESSION['error_recuperacion'] = "El correo no está registrado o hubo un error.";
        header("Location: login.php");
        exit;
    }

    // 2. Configuración del envío de correo
    $mail = new PHPMailer(true);
    try {
        // Configuración del servidor SMTP (Gmail)
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'rpm.rius@gmail.com';
        $mail->Password = 'xlfryywkwrhrzuuo'; // Tu contraseña de aplicación
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; 
        $mail->Port = 465;

        // Configuración del remitente y destinatario
        $mail->setFrom('rpm.rius@gmail.com', 'AnimeReviews');
        $mail->addAddress($email_usuario);

        // Enlace para recuperar (Ajusta la ruta si es necesario)
        $enlace_token = 'http://localhost/One-Piece/ProjecteSEGON/HTML/contrasenanueva.php?token=' . $elToken;

        $mail->isHTML(true);
        $mail->Subject = 'Recupera tu contrasena - AnimeReviews';
        $mail->Body = "
            <h1>Recuperación de cuenta</h1>
            <p>Hemos recibido una solicitud para restablecer tu contraseña.</p>
            <p>Haz clic en el siguiente enlace para cambiarla:</p>
            <p><a href='$enlace_token' style='background-color: #ffca28; color: black; padding: 10px; text-decoration: none; border-radius: 5px;'>Cambiar contraseña</a></p>
            <p><small>Si no has sido tú, ignora este mensaje.</small></p>
        ";
        $mail->AltBody = "Copia y pega este enlace para recuperar tu contraseña: $enlace_token";
        
        $mail->send();
        
        // Éxito: Redirigimos al login con mensaje
        $_SESSION['mensaje'] = "Se ha enviado un correo de recuperación. Revisa tu bandeja de entrada.";
        header("Location: login.php");
        exit();

    } catch (Exception $e) {
        echo "No se pudo enviar el mensaje. Error de Mailer: {$mail->ErrorInfo}";
    }
} else {
    // Si intentan entrar sin enviar el formulario, volver al login
    header("Location: login.php");
    exit();
}
?>