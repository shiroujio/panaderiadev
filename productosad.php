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
<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Administración de Productos - Panadería</title>

    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"
    />

    <link rel="stylesheet" href="assets/css/admiproductos.css" />
    <link rel="stylesheet" href="assets/css/navbar.css" />
  </head>

  <body>
    <div class="container">
      <div id="navbar"></div>

      <div class="content">
        <section
          class="admiproductcontainer"
          aria-label="Formulario de administración de productos"
        >
          <h1>Agregar Producto</h1>

          <form id="formProducto" novalidate>
            <!-- Nombre -->
            <div class="form-group">
              <label for="nombreProducto">Nombre del producto:</label>
              <input
                type="text"
                id="nombreProducto"
                name="nombreProducto"
                maxlength="100"
                required
                placeholder="Ingrese nombre del producto"
              />
            </div>

            <!-- Descripción -->
            <div class="form-group">
              <label for="descripcionProducto">Descripción:</label>
              <textarea
                id="descripcionProducto"
                name="descripcionProducto"
                maxlength="500"
                placeholder="Descripción breve"
                required
                rows="3"
              ></textarea>
            </div>

            <!-- Precio -->
            <div class="form-group">
              <label for="precioProducto">Precio (C$):</label>
              <input
                type="number"
                id="precioProducto"
                name="precioProducto"
                min="0"
                max="1000000"
                step="0.01"
                required
                placeholder="Ejemplo: 55.00"
              />
            </div>

            <!-- Stock -->
            <div class="form-group">
              <label for="stockProducto">Stock inicial:</label>
              <input
                type="number"
                id="stockProducto"
                name="stockProducto"
                min="0"
                required
                placeholder="Cantidad inicial en inventario"
              />
            </div>

            <!-- Categoría -->
            <div class="form-group">
              <label for="categoriaProducto">Categoría:</label>
              <select id="categoriaProducto" name="categoriaProducto" required>
                <option value="">-- Seleccione categoría --</option>
                <!-- Opciones cargadas dinámicamente -->
              </select>
            </div>

            <!-- Imagen -->
            <div class="form-group">
              <label for="imagenProducto">Imagen del producto:</label>
              <input
                type="file"
                id="imagenProducto"
                name="imagenProducto"
                accept="image/*"
                aria-describedby="imagenHelp"
              />
              <small id="imagenHelp" class="form-text">
                Formatos aceptados: JPG, PNG. Tamaño máximo 2MB.
              </small>
            </div>

            <!-- Receta del producto -->
            <fieldset class="form-group">
              <legend>Receta del Producto</legend>

              <div class="form-inline">
                <label for="materiaPrimaSelect">Materia Prima:</label>
                <select
                  id="materiaPrimaSelect"
                  name="materiaPrimaSelect"
                  required
                >
                  <option value="">-- Seleccione materia prima --</option>
                  <!-- Opciones cargadas dinámicamente -->
                </select>

                <label for="cantidadMateria">Cantidad:</label>
                <input
                  type="number"
                  id="cantidadMateria"
                  name="cantidadMateria"
                  min="1"
                  required
                  placeholder="Cantidad"
                />

                <button
                  type="button"
                  id="btnAgregarDetalle"
                  class="btn-verde"
                  aria-label="Agregar materia prima a la receta"
                >
                  Agregar
                </button>
              </div>

              <table
                id="tablaDetalles"
                class="tabla-detalles"
                aria-live="polite"
                aria-relevant="all"
              >
                <thead>
                  <tr>
                    <th>Materia Prima</th>
                    <th>Cantidad</th>
                    <th>Acción</th>
                  </tr>
                </thead>
                <tbody>
                  <!-- Detalles agregados dinámicamente -->
                </tbody>
              </table>
            </fieldset>

            <div class="form-actions">
              <button type="submit" class="btn-verde">Guardar Producto</button>
            </div>

            <div
              id="mensaje"
              role="alert"
              aria-live="assertive"
              class="mensaje"
            ></div>
          </form>
        </section>
      </div> <!-- fin content -->

      <div id="footer"></div>
    </div> <!-- fin container -->

    <script type="module" src="./assets/js/main.js"></script>
    <script src="./assets/js/productoad.js"></script>
  </body>
</html>
