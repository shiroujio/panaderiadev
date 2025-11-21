<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../vendor/autoload.php'; // Asegúrate que este path esté correcto

function enviarCorreoToken($correoDestino, $token) {
    $mail = new PHPMailer(true);
    try {
        // Configuración SMTP
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';       // O tu servidor SMTP
        $mail->SMTPAuth = true;
        $mail->Username = 'kcanales3003@gmail.com';
        $mail->Password = 'rcde nnpa sdmk fhtr';
        $mail->SMTPSecure = 'tls';            // o 'ssl'
        $mail->Port = 587;                    // 465 para SSL

        // Datos del remitente y destinatario
        $mail->setFrom('kcanales3003@gmail.com', 'Panadería Trigo Dorado');
        $mail->addAddress($correoDestino);

        // Contenido
        $mail->isHTML(true);
        $mail->Subject = 'Recuperación de contraseña';
        $mail->Body = "
            <h3>Recuperación de contraseña</h3>
            <p>Este es tu token de recuperación:</p>
            <h2>$token</h2>
            <p>El token es válido por 1 hora.</p>
        ";

        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}
