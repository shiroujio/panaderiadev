<?php
session_start();



if (!isset($_SESSION['Id_Rol']) || $_SESSION['Id_Rol'] != 1) {
    echo '<script>
        alert("Acceso no autorizado");
        window.location.href = "index.html";
    </script>';
    exit();
}
?><!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"
    />

    <link rel="stylesheet" href="assets/css/styles.css" />
  </head>

  <body>
    <div class="container">
      <div id="navbar"></div>

      <main>
        <div class="container">
  <h2>Reporte de Ventas</h2>

  <div class="filtros">
    <label for="fechaInicio">Desde:</label>
    <input type="date" id="fechaInicio">
    
    <label for="fechaFin">Hasta:</label>
    <input type="date" id="fechaFin">
    
    <button id="btnFiltrar">Filtrar</button>
  </div>

  <div id="reporteVentas"></div>
</div>
      </main>

      <div id="footer"></div>
    </div>

    <script type="module" src="./assets/js/main.js"></script>
    <script src="./assets/js/ReporteVentas.js"></script>
  </body>
</html>
