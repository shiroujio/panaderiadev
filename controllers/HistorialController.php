<?php
require_once '../models/HistorialModel.php';

session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['Id_Usuario'])) {
    echo json_encode(['success' => false, 'message' => 'No hay sesión activa']);
    exit;
}

$model = new HistorialModel();
$modell = new VentaModel();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Si hay parámetros de fecha, devolver reporte
    if (isset($_GET['fechaInicio'], $_GET['fechaFin'])) {
        $inicio = $_GET['fechaInicio'];
        $fin = $_GET['fechaFin'];

        $resultados = $modell->obtenerReporteVentas($inicio, $fin);
        echo json_encode(['success' => true, 'data' => $resultados]);
        exit;
    }

    // Verifica sesión antes de retornar historial del usuario
    if (!isset($_SESSION['Id_Usuario'])) {
        echo json_encode(['success' => false, 'message' => 'No hay sesión activa']);
        exit;
    }

    $idUsuario = $_SESSION['Id_Usuario'];
    $historial = $model->obtenerHistorialPorUsuario($idUsuario);
    echo json_encode(['success' => true, 'historial' => $historial]);
    exit;
}
$idUsuario = $_SESSION['Id_Usuario'];

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // CORREGIDO: usa el nombre real del método
    $historial = $model->obtenerHistorialPorUsuario($idUsuario);
    echo json_encode(['success' => true, 'historial' => $historial]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    if (!isset($data['id_venta'])) {
        echo json_encode(['success' => false, 'message' => 'Falta ID de venta']);
        exit;
    }

    $factura = $model->obtenerFacturaPorVenta($data['id_venta']);
    echo json_encode(['success' => true, 'factura' => $factura]);
    exit;
}

