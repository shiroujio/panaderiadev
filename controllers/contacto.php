
<?php
// Solo permitir POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Método no permitido.';
    exit;
}

// Datos del formulario
$nombre = trim($_POST['nombre'] ?? '');
$email = trim($_POST['email'] ?? '');
$mensaje = trim($_POST['mensaje'] ?? '');
$gotcha = trim($_POST['_gotcha'] ?? '');

// Validar honeypot
if (!empty($gotcha)) {
    echo 'Parece un bot.';
    exit;
}

// Validaciones simples
if (empty($nombre) || empty($email) || empty($mensaje) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo 'Datos inválidos. Por favor revisa los campos.';
    exit;
}

// Enviar a Formspree
$formspree_url = 'https://formspree.io/f/xanjvrne'; // ⚠️ Reemplaza con tu Form ID real

$data = [
    'nombre' => $nombre,
    'email' => $email,
    'mensaje' => $mensaje
];

$ch = curl_init($formspree_url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Accept: application/json']);

$response = curl_exec($ch);
curl_close($ch);

// Verificar respuesta (opcional)
header('Content-Type: application/json');

$responseDecoded = json_decode($response, true);

if (isset($responseDecoded['ok']) && $responseDecoded['ok'] === true) {
    echo json_encode(['success' => true, 'message' => 'Mensaje enviado con éxito. ¡Gracias por contactarnos!']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error al enviar el mensaje. Intenta más tarde.']);
}
