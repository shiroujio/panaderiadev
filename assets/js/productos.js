document.addEventListener('DOMContentLoaded', () => {
  cargarCategorias();
  cargarProductos();
  

  document.getElementById('categoriaFiltro').addEventListener('change', cargarProductos);
});

// Cargar las categorías desde el servidor y llenar el select
function cargarCategorias() {
  fetch('./controllers/ProductoController.php?categorias=true')
    .then(res => res.json())
    .then(data => {
      const select = document.getElementById('categoriaFiltro');
      select.innerHTML = '<option value="">Todas las categorías</option>';
      data.forEach(cat => {
        const option = document.createElement('option');
        option.value = cat.Id_Categoria;
        option.textContent = cat.Nombre_Categoria;
        select.appendChild(option);
      });
    })
    .catch(err => console.error('Error al cargar categorías:', err));
}


async function cargarProductos() {
  const cat = document.getElementById('categoriaFiltro').value;
  let url = './controllers/ProductoController.php';
  if (cat) url += `?categoria=${cat}`;

  try {
    const res = await fetch(url);
    const data = await res.json();
    const activo = await verificarSesion();

    const contenedor = document.getElementById('productosContainer');
    contenedor.innerHTML = '';

    const fragment = document.createDocumentFragment();

    for (const p of data) {
      const card = document.createElement('div');
      card.className = 'card';

      card.innerHTML = `
        <img src="assets/imagenes/${p.Imagen}" alt="${p.Nombre_Producto}" />
        <h3>${p.Nombre_Producto}</h3>
        <p>${p.Descripcion}</p>
        <p>Precio: $${p.Precio}</p>
        <p>Stock: ${p.Stock}</p>
      `;

      const btn = document.createElement('button');

      if (p.estado === 'descontinuado') {
        btn.textContent = 'Descontinuado';
        btn.disabled = true;
        btn.classList.add('btn-disabled'); // Opcional para estilizar botón deshabilitado
      } else {
        btn.textContent = 'Agregar al carrito';
        btn.addEventListener('click', () => {
          setTimeout(() => {
            if (!activo) {
              alert('Debes iniciar sesión para agregar al carrito.');
              return;
            }
            agregarAlCarrito(p);
          }, 0);
        });
      }

      card.appendChild(btn);
      fragment.appendChild(card);
    }

    contenedor.appendChild(fragment);
  } catch (error) {
    console.error('Error al cargar productos:', error);
  }
}


// Verifica si hay sesión activa
async function verificarSesion() {
  try {
    const res = await fetch('./controllers/usuarioActivo.php');
    const data = await res.json();
    return data.activo === true;
  } catch (error) {
    console.error('Error verificando sesión:', error);
    return false;
  }
}

// Agrega producto al carrito respetando stock
function agregarAlCarrito(producto) {
  // Convertir stock a número para evitar errores con strings
  const stock = Number(producto.Stock);

  // Validar si stock es 0 o menos o no es un número válido
 

  let carrito = [];
  try {
    carrito = JSON.parse(localStorage.getItem('carrito')) || [];
    if (!Array.isArray(carrito)) carrito = [];
  } catch (error) {
    carrito = [];
  }

  const index = carrito.findIndex(p => p.id === producto.Id_Producto);

  if (index !== -1) {
    // Ya está en el carrito, verificar si puede aumentar cantidad
    if (carrito[index].cantidad < stock) {
      carrito[index].cantidad++;
    } else {
      alert('No hay más stock disponible.');
      return;
    }
  } else {
    // No está en el carrito, solo agregar si stock > 0
     if (isNaN(stock) || stock <= 0) {
    alert('Este producto no tiene stock disponible.');
    return; // Sale sin agregar nada
  }else {
    carrito.push({
      id: producto.Id_Producto,
      nombre: producto.Nombre_Producto,
      precio: producto.Precio,
      cantidad: 1,
      stock: stock,
      Imagen: producto.Imagen
    });
  }
  }

  localStorage.setItem('carrito', JSON.stringify(carrito));
  alert('Producto añadido al carrito');
}

