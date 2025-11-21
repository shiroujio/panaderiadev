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
            <div class="containermateriaprima">
                <h2>Materias Primas</h2>

                <table id="tablaMaterias" class="tabla">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Aquí se cargan dinámicamente las materias -->
                    </tbody>
                </table>

                <!-- Modal -->
                <div id="modalEditar" class="modal">
                    <div class="modal-content">
                        <h3>Editar Materia Prima</h3>
                        <input type="hidden" id="editId" />
                        <label for="editNombre">Nombre:</label>
                        <input type="text" id="editNombre" />
                        <label for="editDescripcion">Descripción:</label>
                        <textarea id="editDescripcion"></textarea>
                        <div class="modal-actions">
                            <button id="btnCancelarEdicion">Cancelar</button>
                            <button id="btnGuardarEdicion">Guardar</button>
                        </div>
                    </div>
                </div>
            </div>
    </div>
    </main>


    <div id="footer"></div>
    </div>

    <script type="module" src="./assets/js/main.js"></script>
    <script type="module" src="./assets/js/materiaprima.js"></script>
</body>

</html>