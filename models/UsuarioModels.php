<?php
require_once '../config/conexion.php';

class UsuarioModel {
    private $conn;

    public function __construct() {
        global $conn;
        $this->conn = $conn;
    }

    // Obtener usuario por nombre
    public function obtenerUsuarioPorNombre($nombreUsuario) {
        $stmt = $this->conn->prepare("SELECT * FROM usuarios WHERE Nombre_Usuario = ?");
        $stmt->bind_param('s', $nombreUsuario);
        $stmt->execute();
        $resultado = $stmt->get_result();
        return $resultado->fetch_assoc();
    }

    // Incrementar intentos fallidos
    public function incrementarIntentos($id_usuario) {
        $stmt = $this->conn->prepare("UPDATE usuarios SET IntentosFallidos = IntentosFallidos + 1 WHERE Id_Usuario = ?");
        $stmt->bind_param("i", $id_usuario);
        $stmt->execute();
        $stmt->close();
    }

    // Bloquear usuario: Estado = bloqueado y HoraConexion = NOW()
    public function bloquearUsuario($id_usuario) {
        $stmt = $this->conn->prepare("UPDATE usuarios SET Estado = 'bloqueado', HoraConexion = NOW() WHERE Id_Usuario = ?");
        $stmt->bind_param("i", $id_usuario);
        $stmt->execute();
        $stmt->close();
    }

    // Resetear intentos fallidos y estado
    public function resetearIntentosYEstado($id_usuario) {
        $stmt = $this->conn->prepare("UPDATE usuarios SET IntentosFallidos = 0, Estado = 'activo', HoraConexion = NULL WHERE Id_Usuario = ?");
        $stmt->bind_param("i", $id_usuario);
        $stmt->execute();
        $stmt->close();
    }
}
?>
