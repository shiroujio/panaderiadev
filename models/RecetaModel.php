<?php
require_once "../config/conexion.php"; // Conexión $conn

class Receta {
  private $conn;

  public function __construct() {
    global $conn; // Usar la conexión global
    $this->conn = $conn;
  }

public function guardar($id_producto, $id_materia, $cantidad) {
    if ($cantidad === null || $cantidad === '' || $cantidad <= 0) {
        return false;
    }

    $stmt = $this->conn->prepare("CALL AgregarDetalleReceta(?, ?, ?, @mensaje)");
    if (!$stmt) {
        return false;
    }

    $stmt->bind_param("iii", $id_producto, $id_materia, $cantidad);
    $stmt->execute();
    $stmt->close();

    // Leer mensaje OUT
    $result = $this->conn->query("SELECT @mensaje AS mensaje");
    if ($result && $row = $result->fetch_assoc()) {
        return $row['mensaje'];  // <-- Este es el mensaje que el procedimiento asignó
    }

    return false;
}

  public function obtenerProductos() {
    $result = $this->conn->query("SELECT Id_Producto, Nombre_Producto FROM productos");
    return $result->fetch_all(MYSQLI_ASSOC);
  }

  public function obtenerMateriasPrimas() {
    $result = $this->conn->query("SELECT Id_MateriaPrima, Nombre_MateriaPrima FROM materia_prima");
    return $result->fetch_all(MYSQLI_ASSOC);
  }
}
