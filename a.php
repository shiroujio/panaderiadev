
<?php
$clave = 'Software#1'; // Tu contraseña original
$claveCifrada = password_hash($clave, PASSWORD_DEFAULT);

echo "Contraseña cifrada: " . $claveCifrada;
?>
