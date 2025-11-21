<?php
require_once '../config/conexion.php';
class HistorialModel {
     private $conn;

    public function __construct() {
        global $conn;
        $this->conn = $conn;
    }

    // Obtener historial: solo Id_Venta y Fecha (usando la vista)
    public function obtenerHistorialPorUsuario($idUsuario) {
        $stmt = $this->conn->prepare("
            SELECT DISTINCT Id_Venta, Fecha 
            FROM vista_factura
           
             WHERE Id_Usuario = ?
            
        ");
        $stmt->bind_param("i", $idUsuario);
        $stmt->execute();
        $result = $stmt->get_result();

        $ventas = [];
        while ($row = $result->fetch_assoc()) {
            $ventas[] = $row;
        }

        $stmt->close();
        return $ventas;
    }

    // Obtener factura completa para una venta (detalle)
    public function obtenerFacturaPorVenta($idVenta) {
        $stmt = $this->conn->prepare("
            SELECT * FROM vista_factura WHERE Id_Venta = ?
        ");
        $stmt->bind_param("i", $idVenta);
        $stmt->execute();
        $result = $stmt->get_result();

        $factura = [];
        while ($row = $result->fetch_assoc()) {
            $factura[] = $row;
        }

        $stmt->close();
        return $factura;
    }
}

class VentaModel {
    private $conn;

    public function __construct() {
        global $conn;
        $this->conn = $conn;
    }

    public function obtenerReporteVentas($inicio, $fin) {
    $sql = "SELECT 
                v.Id_Venta, v.Fecha, v.Id_Usuario, p.Id_Producto, 
                p.Nombre_Producto, SUM(dv.Cantidad) AS Cantidad_Total,
                dv.Precio_Unitario,
                SUM(dv.Cantidad * dv.Precio_Unitario) AS Total_Producto,
                m.Forma_Pago AS Metodo_Pago
            FROM ventas v
            JOIN detalle_ventas dv ON v.Id_Venta = dv.Id_Venta
            JOIN productos p ON dv.Id_Producto = p.Id_Producto
            JOIN pagos m ON v.Id_Pago = m.Id_Pago
            WHERE DATE(v.Fecha) BETWEEN ? AND ?
            GROUP BY v.Id_Venta, v.Fecha, v.Id_Usuario, p.Id_Producto, p.Nombre_Producto, dv.Precio_Unitario, m.Forma_Pago
            ORDER BY v.Fecha DESC";

    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("ss", $inicio, $fin);
    $stmt->execute();
    $res = $stmt->get_result();

    $datos = [];
    while ($row = $res->fetch_assoc()) {
        $datos[] = $row;
    }

    return $datos;
}
}
?>