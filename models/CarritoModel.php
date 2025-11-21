<?php
require_once '../config/conexion.php';

class CarritoModel
{
    private $conn;

    public function __construct()
    {
        global $conn;
        $this->conn = $conn;
    }

    public function registrarCabecera($id_usuario, $id_trabajador, $id_pago)
    {
        $sql = "CALL RegistrarVenta(?, ?, ?, @v_id, @v_msg)";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) throw new Exception("Error al preparar RegistrarVenta: " . $this->conn->error);

        $trabajador = is_null($id_trabajador) ? 0 : $id_trabajador;
        $stmt->bind_param('iii', $id_usuario, $trabajador, $id_pago);

        if (!$stmt->execute()) {
            $stmt->close();
            throw new Exception("Error al ejecutar RegistrarVenta: " . $stmt->error);
        }

        $stmt->close();
        $res = $this->conn->query("SELECT @v_id AS id, @v_msg AS msg");
        if (!$res) throw new Exception("Error al recuperar resultado de RegistrarVenta");

        $row = $res->fetch_assoc();
        if (!$row) throw new Exception("No se obtuvo resultado de RegistrarVenta");

        return ['id' => (int) $row['id'], 'msg' => $row['msg']];
    }

    public function insertarDetalle($id_venta, $producto)
    {
        $stmt = $this->conn->prepare("CALL InsertarDetalleVenta(?, ?, ?, ?)");
        if (!$stmt) throw new Exception("Error al preparar InsertarDetalleVenta: " . $this->conn->error);

        $stmt->bind_param(
            'iiid',
            $id_venta,
            $producto['id_producto'],
            $producto['precio_unitario'],
            $producto['cantidad']
        );

        if (!$stmt->execute()) {
            $stmt->close();
            throw new Exception("Error al ejecutar InsertarDetalleVenta: " . $stmt->error);
        }

        $stmt->close();
    }

    public function finalizarCompra($id_usuario, $id_pago, array $detalles, $id_trabajador = null)
    {
        try {
            $this->conn->begin_transaction();

            $cabecera = $this->registrarCabecera($id_usuario, $id_trabajador, $id_pago);
            if ($cabecera['id'] <= 0) {
                $this->conn->rollback();
                return ['success' => false, 'message' => $cabecera['msg']];
            }

            foreach ($detalles as $item) {
                $this->insertarDetalle($cabecera['id'], $item);
            }

            $this->conn->commit();
            return ['success' => true, 'id_venta' => $cabecera['id']];
        } catch (Exception $e) {
            $this->conn->rollback();
            return ['success' => false, 'message' => 'Error en finalizarCompra: ' . $e->getMessage()];
        }
    }

    public function obtenerFacturaPorId($id_venta)
    {
        $sql = "SELECT * FROM vista_factura WHERE Id_Venta = ?";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) return ['success' => false, 'message' => 'Error en la preparación de la consulta: ' . $this->conn->error];

        $stmt->bind_param('i', $id_venta);
        $stmt->execute();
        $result = $stmt->get_result();

        $factura = $result->fetch_all(MYSQLI_ASSOC);
        if (empty($factura)) {
            return ['success' => false, 'message' => 'Factura no encontrada'];
        }

        return ['success' => true, 'factura' => $factura];
    }

    public function asignarRepartidor()
    {
        $sql = "
            SELECT t.Id_Trabajador, COUNT(v.Id_Venta) AS entregas
            FROM trabajador t
            JOIN usuarios u ON u.Id_Usuario = t.Id_Usuario
            LEFT JOIN ventas v ON v.Id_Trabajador = t.Id_Trabajador
            WHERE u.Id_Rol = 3 AND t.Estado = 'libre'
            GROUP BY t.Id_Trabajador
            ORDER BY entregas ASC
            LIMIT 1
        ";

        $res = $this->conn->query($sql);
        if (!$res) throw new Exception("Error al obtener repartidor: " . $this->conn->error);

        $row = $res->fetch_assoc();
        if (!$row) throw new Exception("No hay repartidores disponibles actualmente.");

        $id_trabajador = (int) $row['Id_Trabajador'];

        $stmt = $this->conn->prepare("UPDATE trabajador SET Estado = 'asignado' WHERE Id_Trabajador = ?");
        if (!$stmt) throw new Exception("Error al preparar actualización del repartidor: " . $this->conn->error);

        $stmt->bind_param('i', $id_trabajador);
        if (!$stmt->execute()) {
            $stmt->close();
            throw new Exception("Error al actualizar estado del repartidor: " . $stmt->error);
        }

        $stmt->close();
        return $id_trabajador;
    }

    public function validarProductos($detalles)
    {
        $productosValidados = [];

        foreach ($detalles as $item) {
            $sql = "SELECT Id_Producto, Nombre_Producto, Precio, Stock
                    FROM productos
                    WHERE Id_Producto = ? AND Estado = 'activo' AND Stock > 0";
            $stmt = $this->conn->prepare($sql);
            if (!$stmt) continue;

            $stmt->bind_param('i', $item['id_producto']);
            $stmt->execute();
            $result = $stmt->get_result();
            $producto = $result->fetch_assoc();
            $stmt->close();

            if ($producto) {
                $cantidad = min($item['cantidad'], $producto['Stock']);
                $productosValidados[] = [
                    'id_producto' => $producto['Id_Producto'],
                    'nombre' => $producto['Nombre_Producto'],
                    'precio_unitario' => (float)$producto['Precio'],
                    'cantidad' => (int)$cantidad,
                ];
            }
        }

        return $productosValidados;
    }
}
