<?php
require_once '../config/conexion.php';

class CompraModel {
    public static function registrarCompra($id_compra, $id_proveedor, $id_trabajador, $total) {
        global $conn;
        try {
            // Validar que no exista el Id_Compra previamente
            $check = $conn->prepare("SELECT COUNT(*) FROM compras WHERE Id_Compra = ?");
            $check->bind_param("s", $id_compra);
            $check->execute();
            $check->bind_result($count);
            $check->fetch();
            $check->close();
            if ($count > 0) {
                return "El ID de compra ya existe.";
            }

            $stmt = $conn->prepare("INSERT INTO compras (Id_Compra, Id_Proveedor, Id_Trabajador, Fecha, Total) VALUES (?, ?, ?, NOW(), ?)");
            $stmt->bind_param("siid", $id_compra, $id_proveedor, $id_trabajador, $total);
            $stmt->execute();
            $stmt->close();
            return true;
        } catch (mysqli_sql_exception $e) {
            return $e->getMessage();
        }
    }

    public static function agregarDetalle($id_compra, $id_materia, $cantidad) {
        global $conn;
        try {
            $stmt = $conn->prepare("INSERT INTO detalle_compra (Id_Compra, Id_MateriaPrima, Cantidad) VALUES (?, ?, ?)");
            $stmt->bind_param("sii", $id_compra, $id_materia, $cantidad);
            $stmt->execute();
            $stmt->close();
            return true;
        } catch (mysqli_sql_exception $e) {
            return false;
        }
    }
}
