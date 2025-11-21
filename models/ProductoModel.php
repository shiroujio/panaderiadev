<?php
require_once '../config/conexion.php';

class ProductoModel {
     public function obtenerProductos($categoria = null) {
    global $conn;
    $sql = "SELECT p.*, c.Nombre_Categoria 
            FROM productos p
            LEFT JOIN categorias c ON p.Id_Categoria = c.Id_Categoria
            WHERE p.estado = 'activo'";

    if (!empty($categoria)) {
        $sql .= " AND p.Id_Categoria = " . intval($categoria);
    }

    $res = $conn->query($sql);
    $productos = [];

    while ($row = $res->fetch_assoc()) {
        $productos[] = $row;
    }

    return $productos;
}

    public function obtenerCategoriasUnicas() {
        global $conn;
        $sql = "SELECT DISTINCT Id_Categoria, Nombre_Categoria FROM categorias  ORDER BY Nombre_Categoria";
        $res = $conn->query($sql);
        $categorias = [];
        while ($row = $res->fetch_assoc()) {
            $categorias[] = $row;
        }
        return $categorias;
    }

     // Verifica estado y stock de productos del carrito
    public function obtenerEstadoCarrito($carrito) {
        global $conn;

        if (empty($carrito)) return [];

        $ids = array_map('intval', array_column($carrito, 'id'));
        $idsList = implode(',', $ids);

        $sql = "SELECT Id_Producto, Nombre_Producto, Estado, Stock 
                FROM productos 
                WHERE Id_Producto IN ($idsList)";
        $res = $conn->query($sql);

        $productosValidos = [];
        while ($row = $res->fetch_assoc()) {
            $productosValidos[] = $row;
        }

        return $productosValidos;
    }

    public function verificarCarrito($carrito) {
    global $conn;
    $ids = array_column($carrito, 'id_producto');
    if (empty($ids)) return ['valido' => false, 'carritoActualizado' => []];

    $idList = implode(',', array_map('intval', $ids));
    $sql = "SELECT Id_Producto, Precio, Stock, Estado FROM productos WHERE Id_Producto IN ($idList)";
    $res = $conn->query($sql);

    $productos = [];
    while ($row = $res->fetch_assoc()) {
        $productos[$row['Id_Producto']] = $row;
    }

    $carritoActualizado = [];
    $valido = true;

    foreach ($carrito as $item) {
        $id = $item['id_producto'];
        if (!isset($productos[$id]) || $productos[$id]['Estado'] !== 'activo' || $productos[$id]['Stock'] < $item['cantidad']) {
            $valido = false;
            if (isset($productos[$id])) {
                // Ajustar la cantidad al stock disponible si hay algo
                if ($productos[$id]['Stock'] > 0) {
                    $item['cantidad'] = (int) $productos[$id]['Stock'];
                    $item['precio_unitario'] = (float) $productos[$id]['Precio'];
                    $carritoActualizado[] = $item;
                }
            }
            continue;
        }
        $item['precio_unitario'] = (float) $productos[$id]['Precio'];
        $carritoActualizado[] = $item;
    }

    return ['valido' => $valido, 'carritoActualizado' => $carritoActualizado];
}

}
