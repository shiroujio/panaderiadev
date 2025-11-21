<?php 
session_start();
header('Content-Type: application/json; charset=utf-8');

require_once '../models/CarritoModel.php';

if (!isset($_SESSION['Id_Usuario'])) {
    echo json_encode(['success' => false, 'message' => 'Sesión no activa']);
    exit;
}

try {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data) throw new Exception('No se recibió JSON');
    if (!isset($data['id_pago'])) throw new Exception('Falta id_pago');
    if (!isset($data['detalles'])) throw new Exception('Falta detalles');

    $id_cliente = $_SESSION['Id_Usuario'];
    $id_pago = filter_var($data['id_pago'], FILTER_VALIDATE_INT);
    $detalles = $data['detalles'];

    if ($id_pago === false || !is_array($detalles) || count($detalles) === 0) {
        throw new Exception('Datos inválidos');
    }

    $model = new CarritoModel();

    // Validar productos antes de registrar venta
    $productosValidados = $model->validarProductos($detalles);

    if (count($productosValidados) === 0) {
        echo json_encode([
            'success' => false,
            'message' => 'Todos los productos están agotados o descontinuados.',
            'carrito_actualizado' => []
        ]);
        exit;
    }

    $ajustes = false;
    foreach ($productosValidados as $i => $p) {
        if (!isset($detalles[$i])) {
            $ajustes = true;
            break;
        }
        if (
            $p['cantidad'] != $detalles[$i]['cantidad'] ||
            $p['id_producto'] != $detalles[$i]['id_producto']
        ) {
            $ajustes = true;
            break;
        }
    }

    if ($ajustes) {
        echo json_encode([
            'success' => false,
            'message' => 'Algunos productos fueron ajustados por cambios de stock o eliminación.',
            'carrito_actualizado' => $productosValidados
        ]);
        exit;
    }

    // Asignar repartidor libre
    $id_repartidor = $model->asignarRepartidor();

    // Finalizar la compra
    $resultado = $model->finalizarCompra($id_cliente, $id_pago, $productosValidados, $id_repartidor);

    if (!$resultado['success']) {
        echo json_encode($resultado);
        exit;
    }

    $id_venta = $resultado['id_venta'];
    $facturaResult = $model->obtenerFacturaPorId($id_venta);

    echo json_encode([
        'success' => true,
        'message' => 'Compra finalizada con éxito.',
        'id_venta' => $id_venta,
        'factura' => $facturaResult['factura'] ?? []
    ]);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
