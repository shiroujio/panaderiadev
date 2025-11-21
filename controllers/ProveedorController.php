<?php
require_once '../models/ProveedorModel.php';
header('Content-Type: application/json');

// AGREGAR PROVEEDOR (mantenido como estaba)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);

    if (isset($data['action']) && $data['action'] === 'agregar_proveedor') {
        $nombre = trim($data['nombre'] ?? '');
        $telefono = trim($data['telefono'] ?? '');
        $correo = trim($data['correo'] ?? '');

        if (empty($nombre) || empty($telefono) || empty($correo)) {
            echo json_encode([
                'success' => false,
                'mensaje' => 'Todos los campos son requeridos.'
            ]);
            exit;
        }

        $resultado = ProveedorModel::agregarProveedor($nombre, $telefono, $correo);

        echo json_encode([
            'success' => $resultado === true,
            'mensaje' => $resultado === true
                ? 'Proveedor registrado con éxito.'
                : "Error: $resultado"
        ]);
        exit;
    }

    // EDITAR PROVEEDOR
    if (isset($data['action']) && $data['action'] === 'editar_proveedor') {
        $id = intval($data['id'] ?? 0);
        $nombre = trim($data['nombre'] ?? '');
        $telefono = trim($data['telefono'] ?? '');
        $correo = trim($data['correo'] ?? '');

        if ($id <= 0 || empty($nombre) || empty($telefono) || empty($correo)) {
            echo json_encode(['success' => false, 'mensaje' => 'Datos inválidos para editar.']);
            exit;
        }

        $ok = ProveedorModel::editarProveedor($id, $nombre, $telefono, $correo);

        echo json_encode([
            'success' => $ok === true,
            'mensaje' => $ok === true ? 'Proveedor editado con éxito.' : $ok
        ]);
        exit;
    }

    // CAMBIAR ESTADO (dar de baja o alta)
    if (isset($data['action']) && $data['action'] === 'cambiar_estado') {
        $id = intval($data['id'] ?? 0);
        $estado = $data['estado'] ?? '';

        if ($id <= 0 || !in_array($estado, ['activo', 'inactivo'])) {
            echo json_encode(['success' => false, 'mensaje' => 'Datos inválidos para cambiar estado.']);
            exit;
        }

        $ok = ProveedorModel::cambiarEstadoProveedor($id, $estado);

        echo json_encode([
            'success' => $ok === true,
            'mensaje' => $ok === true ? 'Estado actualizado correctamente.' : $ok
        ]);
        exit;
    }

    // Si no reconoce la acción:
    echo json_encode([
        'success' => false,
        'mensaje' => 'Acción no válida.'
    ]);
    exit;
}

// OBTENER PROVEEDORES
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $accion = $_GET['accion'] ?? '';

    if ($accion === 'todos') {
        $proveedores = ProveedorModel::obtenerTodosProveedores();
    } else {
        $proveedores = ProveedorModel::obtenerProveedores(); // solo activos
    }

    echo json_encode($proveedores);
    exit;
}
