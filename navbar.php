<?php
session_start();

$logged = isset($_SESSION['Id_Usuario']);
$nombre = $_SESSION['Nombre_Usuario'] ?? '';
$rol    = $_SESSION['Id_Rol'] ?? '';

function generarEnlaces($rol)
{
    switch ($rol) {
        case '1': // ADMIN
            return '
            <li><a href="index.html">Inicio</a></li>
            <li><a href="categorias.html">Categoria</a></li>
            <li><a href="reportead.html">Reporte</a></li>';
        case '2':
            return '
            <li><a href="index.html">Inicio</a></li>
            <li><a href="compra.php">Ordenes</a></li>
            <li><a href="proveedores.php">Proveedores</a></li>
            <li><a href="materiaprima.php">Materia Prima</a></li>';
        case '3':
            return '
            <li><a href="index.html">Inicio</a></li>
            <li><a href="pedido.html">Pedidos</a></li>';
        case '4':
            return '
            <li><a href="index.html">Inicio</a></li>
            <li><a href="nosotros.html">Nosotros</a></li>
            <li><a href="contacto.html">Contacto</a></li>
            <li><a href="productos.html">Productos</a></li>
            <li><a href="carrito.php">Carrito</a></li>';
        default:
            return '
            <li><a href="index.html">Inicio</a></li>';
    }
}
?>

<nav class="navbar">
  <a href="index.php" class="logo">
    <img src="./assets/imagenes/imglogo.png" alt="Logo" />
    <span class="logo-text">Panadería Trigo Dorado</span>
  </a>

  <!-- Botón hamburguesa -->
  <button class="menu-toggle" id="menuToggle" aria-label="Abrir menú">
    <i class="fas fa-bars"></i>
  </button>

  <!-- Lista de navegación -->
  <ul class="nav-list" id="navList">
    <?php if ($logged): ?>
      <?= generarEnlaces($rol) ?>
      <li class="profile-dropdown" id="profileDropdown">
        <button id="profileBtn" class="profile-button" aria-haspopup="true" aria-expanded="false">
          <i class="fas fa-user avatar-icon"></i>
          <span class="username"><?= htmlspecialchars($nombre) ?></span>
          <svg width="12" height="8" viewBox="0 0 12 8" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
            <path d="M1 1L6 6L11 1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </button>
        <ul class="dropdown-menu" id="dropdownMenu">
          <?php if ($rol == '4'): ?>
            <li><a href="historial.php">Historial</a></li>
          <?php endif; ?>
          <li><button id="logoutLink">Cerrar sesión</button></li>
        </ul>
      </li>
    <?php else: ?>
      <li><a href="index.html">Inicio</a></li>
      <li><a href="nosotros.html">Nosotros</a></li>
      <li><a href="contacto.html">Contacto</a></li>
      <li><a href="productos.html">Productos</a></li>
      <li><a href="inicio_sesion.html">Iniciar sesión</a></li>
      <li><a href="registro.html">Registro</a></li>
      <li><a href="recuperacion.html">Recuperar Contraseña</a></li>
    <?php endif; ?>
  </ul>
</nav>

