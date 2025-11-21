<?php
header('Content-Type: application/json');
require_once '../models/CategoriaModel.php';

$model = new CategoriaModel();

// Obtener todas las categorías
if ($_SERVER['REQUEST_METHOD'] === 'GET' && $_GET['accion'] === 'obtener') {
    try {
        echo json_encode($model->obtenerCategorias());
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => 'Error al cargar categorías']);
    }
    exit;
}

// Cambiar estado (activo/inactivo)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['accion']) && $_GET['accion'] === 'cambiarEstado') {
    try {
        $id = intval($_POST['id']);
        $resultado = $model->cambiarEstado($id);
        echo json_encode($resultado);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
}

// Agregar o editar categoría
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        $nombre = trim($_POST['nombre']);

        if ($id > 0) {
            // Editar
            $resultado = $model->editarCategoria($id, $nombre);
        } else {
            // Agregar
            $resultado = $model->agregarCategoria($nombre);
        }

        echo json_encode($resultado);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
}
