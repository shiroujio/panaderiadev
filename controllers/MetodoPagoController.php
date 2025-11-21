<?php
session_start();
header('Content-Type: application/json');

require_once '../models/MetodoPagoModel.php';

if (!isset($_SESSION['Id_Usuario'])) {
    echo json_encode(['success' => false, 'message' => 'Sesión no activa']);
    exit;
}

try {
    $model = new MetodoPagoModel();
    $metodos = $model->obtenerMetodosPago();

    if ($metodos && count($metodos) > 0) {
        echo json_encode([
            'success' => true,
            'metodos' => $metodos
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'No hay métodos de pago disponibles'
        ]);
    }
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error al obtener métodos de pago: ' . $e->getMessage()
    ]);
}
?>
