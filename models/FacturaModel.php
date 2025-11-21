<?php
require_once '../config/conexion.php'; // Conexión $conn mysqli

class FacturaModel {
    private $conn;

    public function __construct() {
        global $conn;
        $this->conn = $conn;
    }

    // Obtener factura completa por Id_Venta desde la vista vista_factura
    public function obtenerFacturaPorId($id_venta) {
    $sql = "SELECT v.Id_Venta, v.Fecha_Venta, m.nombre AS Metodo,
            dv.Id_Producto, p.Nombre_Producto, dv.Cantidad, dv.Precio_Unitario
            FROM vista_factura v
            
            WHERE v.Id_Venta = ?";

    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param('i', $id_venta);
    $stmt->execute();
    $result = $stmt->get_result();

    $factura = $result->fetch_all(MYSQLI_ASSOC);

    if (!$factura) {
        return ['success' => false, 'message' => 'Factura no encontrada'];
    }

    return ['success' => true, 'factura' => $factura];
}

}
?>
