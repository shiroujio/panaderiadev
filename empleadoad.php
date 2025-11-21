<?php
session_start();



if (!isset($_SESSION['Id_Rol']) || $_SESSION['Id_Rol'] != 1) {
    echo '<script>
        alert("Acceso no autorizado");
        window.location.href = "index.html";
    </script>';
    exit();
}
?>