<?php
require_once '/loto/vendor/PHPMailer/src/PHPMailer.php';
require_once '/loto/vendor/PHPMailer/src/SMTP.php';
require_once '/loto/vendor/PHPMailer/src/Exception.php';

function enviarCorreo($destinatario, $asunto, $mensaje)
{
    // Crear una nueva instancia de PHPMailer
    $mail = new PHPMailer(true);

    try {
        // Configurar el servidor SMTP
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'lotosystem.soporte@gmail.com'; // Tu dirección de correo electrónico de Gmail
        $mail->Password = 'cpxb hfes orgw iuct'; // Tu contraseña de Gmail
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        // Configurar el correo electrónico
        $mail->setFrom('lotosystem.soporte@gmail.com', 'Loto Sytem');
        $mail->addAddress($destinatario);
        $mail->Subject = $asunto;
        $mail->Body = $mensaje;

        // Enviar el correo electrónico
        $mail->send();
        return true; // El correo electrónico se envió correctamente
    } catch (Exception $e) {
        return false; // Hubo un error al enviar el correo electrónico
    }
}
