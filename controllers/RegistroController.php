<?php
session_start();



include '../models/RegistroModel.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre    = $_POST['nombre'];
    $apellido  = $_POST['apellido'];
    $telefono  = $_POST['telefono'];
    $direccion = $_POST['direccion'];
    $usuario   = $_POST['nombre_usuario'];
    $pass_hash = password_hash($_POST['contrasena'], PASSWORD_DEFAULT);

    try {
        $modelo = new RegistroModel($conn);
        $modelo->registrarCliente($nombre, $apellido, $telefono, $direccion, $usuario, $pass_hash);

        $_SESSION['Nombre_Usuario'] = $usuario;
        echo 'Registrado correctamente. Redirigiendo al inicio de sesión...';

        $conn->close();
    } catch (mysqli_sql_exception $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>
