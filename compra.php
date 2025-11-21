<?php
session_start();

// Validar que el usuario tenga id = 4

if (!isset($_SESSION['Id_Rol']) || $_SESSION['Id_Rol'] != 2) {
    echo '<script>
        alert("Acceso no autorizado");
        window.location.href = "index.html";
    </script>';
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Compra de Materia Prima</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
    <link rel="stylesheet" href="./assets/css/styles.css" />
</head>

<body>
    <div class="container">
        <div id="navbar"></div>

        <main>
            <compracontainer>
                <!-- INTERFAZ DE COMPRA -->
                <div id="interfaz_compra" class="tarjeta compra-formulario">
                    <h2>Registrar Compra</h2>

                    <label for="id_compra">ID Compra (Factura):</label>
                    <input type="text" id="id_compra" class="input-control" placeholder="Ingrese ID compra">

                    <label for="id_proveedor">Proveedor:</label>
                    <select id="id_proveedor" class="select-control"></select>
                    <button id="btnProveedorNoExiste" class="btn-secundario">Proveedor NO existe</button>

                    <label for="id_materia">Materia Prima:</label>
                    <select id="id_materia" class="select-control"></select>
                    <button id="btnMateriaNoExiste" class="btn-secundario">Materia Prima NO existe</button>

                    <label for="cantidad">Cantidad:</label>
                    <input type="number" id="cantidad" class="input-control" placeholder="Cantidad">
                    <label for="total_compra">Total:</label>
                    <input type="number" step="0.01" min="0" id="total_compra" class="input-control"
                        placeholder="Ingrese total de la compra">

                    <button id="btnAgregarDetalle" class="btn-primario">Agregar Detalle</button>

                    <h3>Detalle de Compra</h3>
                    <table class="tabla-detalle">
                        <thead>
                            <tr>
                                <th>Materia Prima</th>
                                <th>Cantidad</th>
                                <th>Accion</th>
                            </tr>
                        </thead>
                        <tbody id="detalleTabla"></tbody>
                    </table>

                    <button id="btnGuardarCompra" type="button" class="btn-primario">Guardar Compra</button>
                </div>

                <!-- MODAL PROVEEDOR -->
                <div id="modalProveedor" class="tarjeta modal" style="display: none;">
                    <h3>Registrar Nuevo Proveedor</h3>
                    <input type="text" id="nuevo_nombre_prov" class="input-control" placeholder="Nombre">
                    <input type="text" id="nuevo_tel_prov" class="input-control" placeholder="Teléfono">
                    <input type="email" id="nuevo_correo_prov" class="input-control" placeholder="Correo">
                    <div class="acciones">
                        <button id="btnGuardarProveedor" class="btn-primario">Guardar</button>
                        <button id="btnCancelarProveedor" class="btn-secundario">Cancelar</button>
                    </div>
                </div>

                <!-- MODAL MATERIA PRIMA -->
                <div id="modalMateria" class="tarjeta modal" style="display: none;">
                    <h3>Registrar Nueva Materia Prima</h3>
                    <input type="text" id="nuevo_nombre_mat" class="input-control" placeholder="Nombre">
                    <input type="text" id="nuevo_desc_mat" class="input-control" placeholder="Descripción">
                    <div class="acciones">
                        <button id="btnGuardarMateria" class="btn-primario">Guardar</button>
                        <button id="btnCancelarMateria" class="btn-secundario">Cancelar</button>
                    </div>
                </div>
            </compracontainer>
        </main>

        <div id="footer"></div>
    </div>

    <script type="module" src="./assets/js/main.js"></script>
    <script  type="module" src="./assets/js/compra.js"></script>
</body>

</html>