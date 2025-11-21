<?php 
header('Content-Type: application/json');
date_default_timezone_set('America/Managua');

require_once '../models/RecuperacionModel.php';
require '../config/correo.php'; // PHPMailer y función enviarCorreoToken()

$input = json_decode(file_get_contents("php://input"), true);
$model = new RecuperacionModel();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $correo = trim($input['correo'] ?? '');
        $token = trim($input['token'] ?? '');
        $nueva = trim($input['nuevaContrasena'] ?? '');

        if (!empty($correo) && empty($token) && empty($nueva)) {
            // Paso 1: Enviar token
            $tokenGenerado = $model->generarToken($correo);
            if (!$tokenGenerado) {
                throw new Exception("No se pudo generar el token.");
            }

            if (!enviarCorreoToken($correo, $tokenGenerado)) {
                throw new Exception("No se pudo enviar el correo.");
            }

            echo json_encode(['success' => true]);
        } elseif (!empty($correo) && !empty($token) && !empty($nueva)) {
            // Paso 2: Cambiar contraseña
            $claveCifrada = password_hash($nueva, PASSWORD_DEFAULT); // <--- CIFRADO AQUÍ
            $model->cambiarContrasena($correo, $token, $claveCifrada); // <--- ENVÍA CIFRADA
            echo json_encode(['success' => true]);
        } else {
            throw new Exception("Parámetros incompletos.");
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
}
