<?php
session_start();
header('Content-Type: application/json');

require_once '../models/FacturaModel.php';

$model = new FacturaModel();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Esperamos JSON con { id_venta: int }
    $input = json_decode(file_get_contents('php://input'), true);

    if (!isset($input['id_venta']) || !is_numeric($input['id_venta'])) {
        echo json_encode(['success' => false, 'message' => 'ID de venta inválido']);
        exit;
    }

    $idVenta = (int)$input['id_venta'];

    // Opcional: verificar que usuario está autorizado a ver esta factura
    // Por simplicidad aquí no se verifica, pero lo puedes agregar con $_SESSION['id_usuario']

    $resultado = $model->obtenerFacturaPorId($idVenta);

    echo json_encode($resultado);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Método no soportado']);
exit;
?>
