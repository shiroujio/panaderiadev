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
  <title>Gestión de Proveedores</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
  <link rel="stylesheet" href="./assets/css/styles.css" />
</head>

<body>
  <div class="container">
    <div id="navbar"></div>

    <main>
      <div class="containermateriaprima">
        <h2>Proveedores</h2>

        <table id="tablaProveedores" class="tabla">
          <thead>
            <tr>
              <th>ID</th>
              <th>Nombre</th>
              <th>Teléfono</th>
              <th>Correo</th>
              <th>Estado</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            <!-- Aquí se cargan dinámicamente los proveedores -->
          </tbody>
        </table>

        <!-- Modal -->
        <div id="modalEditarProveedor" class="modal">
          <div class="modal-content">
            <h3>Editar Proveedor</h3>
            <input type="hidden" id="editIdProveedor" />
            <label for="editNombreProveedor">Nombre:</label>
            <input type="text" id="editNombreProveedor" />
            <label for="editTelefonoProveedor">Teléfono:</label>
            <input type="text" id="editTelefonoProveedor" />
            <label for="editCorreoProveedor">Correo:</label>
            <input type="email" id="editCorreoProveedor" />
            <div class="modal-actions">
              <button id="btnCancelarProveedor">Cancelar</button>
              <button id="btnGuardarProveedor">Guardar</button>
            </div>
          </div>
        </div>
      </div>
    </main>

    <div id="footer"></div>
  </div>

  <script type="module" src="./assets/js/main.js"></script>
  <script type="module" src="./assets/js/proveedores.js"></script>
</body>

</html>
