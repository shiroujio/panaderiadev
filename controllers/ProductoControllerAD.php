<?php
header('Content-Type: application/json');
require_once '../models/ProductoModelAD.php';

$model = new ProductoModel();

// Obtener categorías
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['accion']) && $_GET['accion'] === 'obtenerCategorias') {
    try {
        $categorias = $model->obtenerCategorias();
        echo json_encode($categorias);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => 'Error al obtener categorías']);
    }
    exit;
}

// Agregar producto con receta
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $nombre = $_POST['nombreProducto'] ?? '';
        $descripcion = $_POST['descripcionProducto'] ?? '';
        $precio = $_POST['precioProducto'] ?? '';
        $categoria = $_POST['categoriaProducto'] ?? '';
        $cantidad = $_POST['cantidadProducto'] ?? '0';  // stock o cantidad, agregar en form si no está
        $receta = $_POST['receta'] ?? '[]';

        // Validar datos básicos
        if (!$nombre || !$descripcion || !$precio || !$categoria) {
            throw new Exception('Faltan datos obligatorios');
        }

        // Manejo de imagen
        $imagenPath = ''; // ruta relativa para guardar en BD
        if (isset($_FILES['imagenProducto']) && $_FILES['imagenProducto']['error'] !== UPLOAD_ERR_NO_FILE) {
            $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
            $maxSize = 2 * 1024 * 1024; // 2MB

            $file = $_FILES['imagenProducto'];
            if (!in_array($file['type'], $allowedTypes)) {
                throw new Exception('Formato de imagen no permitido. Solo JPG y PNG.');
            }
            if ($file['size'] > $maxSize) {
                throw new Exception('La imagen excede el tamaño máximo de 2MB.');
            }

            // Crear carpeta uploads si no existe
            $uploadDir = __DIR__ . '/../uploads/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            // Generar nombre único para evitar sobreescritura
            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $fileName = uniqid('prod_', true) . '.' . $ext;
            $destino = $uploadDir . $fileName;

            if (!move_uploaded_file($file['tmp_name'], $destino)) {
                throw new Exception('Error al subir la imagen.');
            }

            // Ruta relativa para guardar en BD (ajustar según tu estructura)
            $imagenPath = 'uploads/' . $fileName;
        }

        $resultado = $model->agregarProducto($nombre, $descripcion, $precio, $categoria, $imagenPath, $receta, $cantidad);

        echo json_encode($resultado);
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
}
