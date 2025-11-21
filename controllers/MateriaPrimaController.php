<?php
require_once '../models/MateriaPrimaModel.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    $action = $data['action'] ?? '';

    switch ($action) {
        case 'agregar_materia':
            $nombre = trim($data['nombre'] ?? '');
            $descripcion = trim($data['descripcion'] ?? '');
            $stock = intval($data['stock'] ?? 0);

            if (empty($nombre) || empty($descripcion) || $stock < 0) {
                echo json_encode([
                    'success' => false,
                    'mensaje' => 'Todos los campos son requeridos.'
                ]);
                exit;
            }

            $ok = MateriaPrimaModel::agregarMateria($nombre, $descripcion, $stock);

            echo json_encode([
                'success' => $ok === true,
                'mensaje' => $ok === true ? 'Materia prima registrada con éxito.' : $ok
            ]);
            exit;

        case 'editar_materia':
            $id = intval($data['id'] ?? 0);
            $nombre = trim($data['nombre'] ?? '');
            $descripcion = trim($data['descripcion'] ?? '');

            if ($id <= 0 || empty($nombre) || empty($descripcion)) {
                echo json_encode(['success' => false, 'mensaje' => 'Datos inválidos para editar.']);
                exit;
            }

            $ok = MateriaPrimaModel::editarMateria($id, $nombre, $descripcion);

            echo json_encode([
                'success' => $ok === true,
                'mensaje' => $ok === true ? 'Materia prima editada con éxito.' : $ok
            ]);
            exit;

        case 'cambiar_estado':
            $id = intval($data['id'] ?? 0);
            $estado = $data['estado'] ?? '';

            if ($id <= 0 || !in_array($estado, ['activo', 'inactivo'])) {
                echo json_encode(['success' => false, 'mensaje' => 'Datos inválidos para cambiar estado.']);
                exit;
            }

            $ok = MateriaPrimaModel::cambiarEstadoMateria($id, $estado);

            echo json_encode([
                'success' => $ok === true,
                'mensaje' => $ok === true ? 'Estado actualizado correctamente.' : $ok
            ]);
            exit;

        default:
            echo json_encode(['success' => false, 'mensaje' => 'Acción no válida.']);
            exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $accion = $_GET['accion'] ?? '';
    if ($accion === 'todas') {
        $materias = MateriaPrimaModel::obtenerTodasMateriasPrimas();
    } else {
        $materias = MateriaPrimaModel::obtenerMateriasPrimas(); // solo activas
    }
    echo json_encode($materias);
    exit;
}
