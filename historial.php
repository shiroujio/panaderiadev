<?php
session_start();

// Validar que el usuario tenga id = 4

if (!isset($_SESSION['Id_Rol']) || $_SESSION['Id_Rol'] != 4) {
    echo '<script>
        alert("Acceso no autorizado");
        window.location.href = "index.html";
    </script>';
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />

    <link rel="stylesheet" href="assets/css/styles.css" />
</head>

<body>
    <div class="container">
        <div id="navbar"></div>

        <main>
            <h2>Historial de Compras</h2>
            <div id="historialContainer"></div>
            <div id="facturaSection" style="display:none">
    </div>

    </main>

    <div id="footer"></div>
    </div>

    <script type="module" src="./assets/js/main.js"></script>
    <script src="./assets/js/historial.js"></script>
</body>

</html>