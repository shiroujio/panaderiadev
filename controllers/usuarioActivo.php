<?php
session_start();
header('Content-Type: application/json');

if (isset($_SESSION['Id_Usuario'])) {
    echo json_encode([
        'activo' => true,
        'id' => $_SESSION['Id_Usuario'],
        'nombre' => $_SESSION['Nombre_Usuario'],
        'rol' => $_SESSION['Id_Rol']
    ]);
} else {
    echo json_encode(['activo' => false]);
}
exit;
