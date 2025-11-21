<?php
require_once '../config/conexion.php';

class MetodoPagoModel {
    private $conn;

    public function __construct() {
        global $conn;
        $this->conn = $conn;
    }

    public function obtenerMetodosPago() {
        $sql = "SELECT DISTINCT Id_Pago, Forma_Pago FROM pagos ORDER BY Forma_Pago";
        $res = $this->conn->query($sql);
        if (!$res) {
            throw new Exception("Error al obtener métodos de pago: " . $this->conn->error);
        }
        return $res->fetch_all(MYSQLI_ASSOC);
    }
}
?>
