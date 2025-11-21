<?php
require_once '../config/conexion.php'; // Debe definir $conn mysqli

class RecuperacionModel {
    private $conn;

    public function __construct() {
        global $conn;
        $this->conn = $conn;
    }

    // Ejecuta el procedimiento almacenado para generar token
    public function generarToken(string $correo) {
        $stmt = $this->conn->prepare("CALL GenerarTokenRecuperacion(?, @token)");
        if (!$stmt) {
            throw new Exception("Error preparando consulta: " . $this->conn->error);
        }
        $stmt->bind_param("s", $correo);
        if (!$stmt->execute()) {
            throw new Exception("Error ejecutando procedimiento: " . $stmt->error);
        }
        $stmt->close();

        // Obtener el token generado
        $result = $this->conn->query("SELECT @token AS token");
        if ($result) {
            $row = $result->fetch_assoc();
            return $row['token'] ?? null;
        }
        return null;
    }

    // Ejecuta el procedimiento almacenado para cambiar contraseña
    public function cambiarContrasena(string $correo, string $token, string $nuevaContrasena) {
        $stmt = $this->conn->prepare("CALL CambiarContrasenaConToken(?, ?, ?)");
        if (!$stmt) {
            throw new Exception("Error preparando consulta: " . $this->conn->error);
        }
        $stmt->bind_param("sss", $correo, $token, $nuevaContrasena);
        if (!$stmt->execute()) {
            throw new Exception("Error ejecutando procedimiento: " . $stmt->error);
        }
        $stmt->close();
        return true;
    }
}
