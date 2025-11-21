<?php
// MateriaPrimaModel.php
require_once '../config/conexion.php';

class MateriaPrimaModel {
    public static function agregarMateria($nombre, $descripcion) {
        global $conn;
        try {
            $stmt = $conn->prepare("CALL RegistrarMateriaPrima(?, ?)");
            $stmt->bind_param("ss", $nombre, $descripcion);
            $stmt->execute();
            $stmt->close();
            return true;
        } catch (mysqli_sql_exception $e) {
            return $e->getMessage();
        }
    }

    public static function editarMateria($id, $nombre, $descripcion) {
        global $conn;
        try {
            $stmt = $conn->prepare("CALL EditarMateriaPrima(?, ?, ?)");
            $stmt->bind_param("iss", $id, $nombre, $descripcion);
            $stmt->execute();
            $stmt->close();
            return true;
        } catch (mysqli_sql_exception $e) {
            return $e->getMessage();
        }
    }

    public static function cambiarEstadoMateria($id, $estado) {
        global $conn;
        try {
            $stmt = $conn->prepare("UPDATE materia_prima SET estado = ? WHERE Id_MateriaPrima = ?");
            $stmt->bind_param("si", $estado, $id);
            $stmt->execute();
            $stmt->close();
            return true;
        } catch (mysqli_sql_exception $e) {
            return $e->getMessage();
        }
    }

    // Método que trae todas las materias para gestión (activo e inactivo)
  public static function obtenerTodasMateriasPrimas() {
    global $conn;
    $sql = "SELECT Id_MateriaPrima, Nombre_MateriaPrima, Descripcion, estado, Stock FROM materia_prima";
    $result = $conn->query($sql);
    return $result->fetch_all(MYSQLI_ASSOC);
}

    public static function obtenerMateriasPrimas() {
        global $conn;
        $result = $conn->query("SELECT Id_MateriaPrima, Nombre_MateriaPrima FROM materia_prima WHERE estado = 'activo'");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
