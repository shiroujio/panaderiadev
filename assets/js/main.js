import { logoutUser } from './auth.js';
import { renderFooter } from './footer.js';

document.addEventListener('DOMContentLoaded', async () => {
  const navbarContainer = document.getElementById('navbar');

  try {
    const resp = await fetch('./navbar.php');
    const html = await resp.text();
    navbarContainer.innerHTML = html;

    configurarEventosNavbar();
  } catch (err) {
    console.error('Error cargando navbar:', err);
  }

  renderFooter();
});

function configurarEventosNavbar() {
  const dropdown = document.getElementById('profileDropdown');
  const btn = document.getElementById('profileBtn');
  const logoutBtn = document.getElementById('logoutLink');
  const toggleBtn = document.getElementById('menuToggle');
  const navList = document.getElementById('navList');

  // ✅ Soporte para menú hamburguesa responsive
  if (toggleBtn && navList) {
  toggleBtn.addEventListener('click', () => {
    navList.classList.toggle('show');
    const isShown = navList.classList.contains('show');
    toggleBtn.setAttribute('aria-expanded', isShown);
  });
}


  // ✅ Dropdown usuario
if (btn && dropdown) {
  btn.addEventListener('click', (e) => {
    e.stopPropagation();
    dropdown.classList.toggle('open');
    const isOpen = dropdown.classList.contains('open');
    btn.setAttribute('aria-expanded', isOpen);
  });

  document.addEventListener('click', () => {
    dropdown.classList.remove('open');
    btn.setAttribute('aria-expanded', 'false');
  });
}

  

  // ✅ Cerrar sesión
  if (logoutBtn) {
    logoutBtn.addEventListener('click', async (e) => {
      e.preventDefault();
      await logoutUser();
      dropdown?.classList.remove('open');
    });
  }
}
