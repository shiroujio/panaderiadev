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

            <div id="carritoContainer">
                <h1>Tu Carrito</h1>

                <div id="carritoItems"></div>

                <div id="totalContainer">
                    <strong>Total: </strong><span id="totalCarrito">$0.00</span>
                </div>


                <select id="metodoPagoSelect" name="metodoPago">
                    <option value="">Cargando métodos de pago...</option>
                </select>

                <button id="finalizarCompraBtn" type="button">Finalizar compra</button>
                <div id="facturaSection" style="display:none"></div>
               









            </div>
        </main>

        <div id="footer"></div>
    </div>

    <script type="module" src="./assets/js/main.js"></script>
    <script src="./assets/js/carrito.js"></script>
</body>

</html>
