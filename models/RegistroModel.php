<?php
include '../config/conexion.php';  

class RegistroModel {
    private $conn;

    public function __construct($conexion) {
        $this->conn = $conexion;
    }

    public function registrarCliente($nombre, $apellido, $telefono, $direccion, $usuario, $contrasenaHash) {
        $stmt = $this->conn->prepare("CALL RegistrarCliente(?,?,?,?,?,?)");
        $stmt->bind_param("ssssss", $nombre, $apellido, $telefono, $direccion, $usuario, $contrasenaHash);
        $stmt->execute();
        $stmt->close();
    }
}
?>
