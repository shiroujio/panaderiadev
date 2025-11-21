export async function logoutUser() { 
  try {
    const resp = await fetch('./controllers/logout.php', { method: 'POST' });
    if (resp.ok) {
      localStorage.removeItem('isLoggedIn');
      localStorage.removeItem('nombreUsuario');
      localStorage.removeItem('rolUsuario');
      window.location.href = 'index.html';
    } else {
      console.error('Error cerrando sesión:', await resp.text());
    }
  } catch (err) {
    console.error('Error de red al cerrar sesión:', err);
  }
}
