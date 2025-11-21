<?php
require_once '../models/ProductoModel.php';

$modelo = new ProductoModel();



if (isset($_GET['categorias']) && $_GET['categorias'] === 'true') {
    // Devuelve solo categorías únicas desde la vista
    $categorias = $modelo->obtenerCategoriasUnicas();
    echo json_encode($categorias);
    exit;
}

$categoria = isset($_GET['categoria']) ? $_GET['categoria'] : null;
$productos = $modelo->obtenerProductos($categoria);
echo json_encode($productos);
