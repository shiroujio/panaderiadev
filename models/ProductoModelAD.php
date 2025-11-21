<?php
require_once '../config/conexion.php';

class ProductoModel {
    private $conn;

    public function __construct() {
        global $conn;
        $this->conn = $conn;
    }

    // Obtener categorías
    public function obtenerCategorias() {
        $sql = "SELECT * FROM categorias WHERE Estado = 'activo'";
        $res = $this->conn->query($sql);
        $categorias = [];

        while ($row = $res->fetch_assoc()) {
            $categorias[] = $row;
        }

        return $categorias;
    }

    // Agregar producto con receta (receta es JSON codificado desde JS)
    public function agregarProducto($nombre, $descripcion, $precio, $categoria, $imagen, $recetaJSON, $cantidad) {
        // Validar cantidad múltiplo de 24 o 0
        $cantidadInt = intval($cantidad);
        if (!($cantidadInt === 0 || $cantidadInt % 24 === 0)) {
            return ['success' => false, 'error' => 'La cantidad debe ser 0 o múltiplo de 24'];
        }

        // Validar receta
        $receta = json_decode($recetaJSON, true);
        if (!is_array($receta) || empty($receta)) {
            return ['success' => false, 'error' => 'Receta vacía o inválida'];
        }
        foreach ($receta as $item) {
            if (!isset($item['Id_MateriaPrima'], $item['Cantidad'])) {
                return ['success' => false, 'error' => 'Datos de receta incompletos'];
            }
            if (!is_numeric($item['Cantidad']) || $item['Cantidad'] <= 0) {
                return ['success' => false, 'error' => 'Cantidad inválida en receta'];
            }
        }

        $this->conn->begin_transaction();

        try {
            $stmt = $this->conn->prepare("INSERT INTO productos (Nombre_Producto, Descripcion, Precio, Stock, Id_Categoria, Imagen)
                                          VALUES (?, ?, ?, ?, ?, ?)");
            if (!$stmt) {
                throw new Exception('Error al preparar producto: ' . $this->conn->error);
            }
            $categoriaInt = intval($categoria);
            $stmt->bind_param("ssdiss", $nombre, $descripcion, $precio, $cantidadInt, $categoriaInt, $imagen); // Stock = cantidad
            if (!$stmt->execute()) {
                throw new Exception('Error al insertar producto: ' . $stmt->error);
            }

            $idProducto = $this->conn->insert_id;
            $stmt->close();

            // Insertar receta
            foreach ($receta as $item) {
                $stmtReceta = $this->conn->prepare("INSERT INTO receta (Id_Producto, Id_MateriaPrima, CantidadNecesaria) 
                                                    VALUES (?, ?, ?)");
                if (!$stmtReceta) {
                    throw new Exception('Error al preparar receta: ' . $this->conn->error);
                }
                $stmtReceta->bind_param("iid", $idProducto, $item['Id_MateriaPrima'], $item['Cantidad']);
                if (!$stmtReceta->execute()) {
                    $stmtReceta->close();
                    throw new Exception('Error al insertar receta: ' . $stmtReceta->error);
                }
                $stmtReceta->close();
            }

            $this->conn->commit();
            return ['success' => true, 'mensaje' => 'Producto registrado con receta'];
        } catch (Exception $e) {
            $this->conn->rollback();
            return ['success' => false, 'error' => 'Error al guardar: ' . $e->getMessage()];
        }
    }
}
