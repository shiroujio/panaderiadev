<?php
require_once '../config/conexion.php';

class ProveedorModel {
    public static function agregarProveedor($nombre, $telefono, $correo) {
        global $conn;
        try {
            $stmt = $conn->prepare("CALL RegistrarProveedor(?, ?, ?)");
            $stmt->bind_param("sss", $nombre, $telefono, $correo);
            $stmt->execute();
            return true;
        } catch (mysqli_sql_exception $e) {
            return $e->getMessage();
        }
    }

    public static function editarProveedor($id, $nombre, $telefono, $correo) {
        global $conn;
        try {
            $stmt = $conn->prepare("CALL EditarProveedor(?, ?, ?, ?)");
            $stmt->bind_param("isss", $id, $nombre, $telefono, $correo);
            $stmt->execute();
            return true;
        } catch (mysqli_sql_exception $e) {
            return $e->getMessage();
        }
    }

    public static function cambiarEstadoProveedor($id, $estado) {
        global $conn;
        try {
            $stmt = $conn->prepare("UPDATE proveedores SET estado = ? WHERE Id_Proveedor = ?");
            $stmt->bind_param("si", $estado, $id);
            $stmt->execute();
            return true;
        } catch (mysqli_sql_exception $e) {
            return $e->getMessage();
        }
    }

    public static function obtenerProveedores() {
        global $conn;
        $result = $conn->query("SELECT Id_Proveedor, Nombre FROM proveedores WHERE estado = 'activo'");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public static function obtenerTodosProveedores() {
        global $conn;
        $result = $conn->query("SELECT Id_Proveedor, Nombre, Telefono, Correo, estado FROM proveedores");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
