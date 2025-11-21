<?php
require_once '../config/conexion.php';

class CategoriaModel {
    private $conn;

    public function __construct() {
        global $conn;
        $this->conn = $conn;
    }

    public function obtenerCategorias() {
        $sql = "SELECT Id_Categoria, Nombre_Categoria, estado FROM categorias";
        $result = $this->conn->query($sql);
        $datos = [];

        while ($row = $result->fetch_assoc()) {
            $datos[] = $row;
        }

        return $datos;
    }

    public function editarCategoria($id, $nombre) {
        $stmt = $this->conn->prepare("CALL EditarCategoria(?, ?)");
        $stmt->bind_param("is", $id, $nombre);

        if ($stmt->execute()) {
            return ['success' => true];
        } else {
            return ['success' => false, 'error' => $stmt->error];
        }
    }
public function cambiarEstado($id) {
        $sql = "UPDATE categorias 
                SET estado = IF(estado = 'activo', 'inactivo', 'activo') 
                WHERE Id_Categoria = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            return ['success' => true];
        } else {
            return ['success' => false, 'error' => $stmt->error];
        }
    }

    public function agregarCategoria($nombre) {
    $query = "CALL AgregarCategoria(?)";
    $stmt = $this->conn->prepare($query);
    $stmt->bind_param("s", $nombre);

    if ($stmt->execute()) {
        return ['success' => true];
    } else {
        return ['success' => false, 'error' => $stmt->error];
    }
}
}