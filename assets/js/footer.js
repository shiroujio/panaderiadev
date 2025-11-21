// js/footer.js

export function renderFooter() {
  const footerContainer = document.getElementById('footer');

 

  const footerHTML = `
    <footer class="footer">
      <a href="index.html" class="logo">
        <img src="./assets/imagenes/imglogo.png" alt="">
        <span class="logo-text">Panadería Trigo Dorado</span>
      </a>
     
      <p class="footer-copy">&copy; 2025 Panadería Trigo Dorado. Todos los derechos reservados.</p>
    </footer>
  `;

  footerContainer.innerHTML = footerHTML;
}
