<?php
session_start();
require_once '../models/CompraModel.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    $action = $data['action'] ?? '';

    if ($action === 'registrar_compra') {
        // Validar sesión y rol
        if (!isset($_SESSION['Id_Usuario'], $_SESSION['Id_Rol']) || intval($_SESSION['Id_Rol']) !== 2) {
            echo json_encode([
                'success' => false,
                'mensaje' => 'No tienes permisos para registrar compras.'
            ]);
            exit;
        }

        $id_compra = trim($data['id_compra'] ?? '');
        $id_proveedor = $data['id_proveedor'] ?? null;
        $id_trabajador = $_SESSION['Id_Usuario'];  // ojo, usas Id_Usuario (mayúsculas)
        $total = $data['total'] ?? 0;
        $detalle = $data['detalle'] ?? [];

        // Validar datos obligatorios
        if (!$id_compra || !$id_proveedor || empty($detalle)) {
            echo json_encode([
                'success' => false,
                'mensaje' => 'Datos incompletos para registrar compra.'
            ]);
            exit;
        }

        // Validar que no haya materias repetidas en detalle
        $ids = array_column($detalle, 'id_materia');
        if (count($ids) !== count(array_unique($ids))) {
            echo json_encode([
                'success' => false,
                'mensaje' => 'No puedes agregar la misma materia más de una vez en el detalle.'
            ]);
            exit;
        }

        global $conn; // Asegúrate de que tienes acceso a la conexión

        try {
            $conn->begin_transaction();

            // Insertar compra
            $resultadoCompra = CompraModel::registrarCompra($id_compra, $id_proveedor, $id_trabajador, $total);
            if ($resultadoCompra !== true) {
                $conn->rollback();
                echo json_encode([
                    'success' => false,
                    'mensaje' => "Error al registrar compra: $resultadoCompra"
                ]);
                exit;
            }

            // Insertar detalles
            foreach ($detalle as $item) {
                if ($item['cantidad'] <= 0) {
                    $conn->rollback();
                    echo json_encode([
                        'success' => false,
                        'mensaje' => "Cantidad inválida para materia prima ID {$item['id_materia']}."
                    ]);
                    exit;
                }
                if (!isset($data['total']) || $data['total'] <= 0) {
    echo json_encode(['success' => false, 'mensaje' => 'El total debe ser mayor a cero']);
    exit;
}
$total = $data['total'];

                $resultadoDetalle = CompraModel::agregarDetalle($id_compra, $item['id_materia'], $item['cantidad']);
                if ($resultadoDetalle !== true) {
                    $conn->rollback();
                    echo json_encode([
                        'success' => false,
                        'mensaje' => "Error al registrar detalle para materia prima ID {$item['id_materia']}."
                    ]);
                    exit;
                }
            }

            $conn->commit();

            echo json_encode([
                'success' => true,
                'mensaje' => 'Compra registrada con éxito.'
            ]);
            exit;
        } catch (mysqli_sql_exception $e) {
            $conn->rollback();
            echo json_encode([
                'success' => false,
                'mensaje' => "Error de base de datos: " . $e->getMessage()
            ]);
            exit;
        }
    }

    echo json_encode([
        'success' => false,
        'mensaje' => 'Acción no válida.'
    ]);
    exit;
}
