<?php
// config.php
$servername = 'localhost';       
$dbname     = 'dbpanaderia';       
$username   = 'root';              
$password   = ''; 
$port = '3310';

// Crear conexión ODDCDPVDSU-y@aGb
$conn = new mysqli($servername, $username, $password, $dbname, $port);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>
