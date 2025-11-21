const formCorreoDiv = document.getElementById("formCorreoDiv");
const formTokenDiv = document.getElementById("formTokenDiv");

const formRecuperarCorreo = document.getElementById("formRecuperarCorreo");
const formCambiarContrasena = document.getElementById("formCambiarContrasena");

const mensajeCorreo = document.getElementById("mensajeCorreo");
const mensajeToken = document.getElementById("mensajeToken");

let correoGlobal = ""; // guardamos para enviar al cambiar contraseña

formRecuperarCorreo.addEventListener("submit", async (e) => {
  e.preventDefault();
  mensajeCorreo.textContent = "";
  const correo = document.getElementById("correo").value.trim();

  if (!correo) {
    mensajeCorreo.textContent = "Por favor ingresa un correo válido.";
    return;
  }

  try {
    const res = await fetch("./controllers/RecuperacionController.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ correo }),
    });

    const data = await res.json();

    if (data.success) {
      mensajeCorreo.style.color = "green";
      mensajeCorreo.textContent = "Código enviado a tu correo. Revisa tu bandeja.";
      correoGlobal = correo;

      // Mostrar formulario para token y nueva contraseña
      formCorreoDiv.style.display = "none";
      formTokenDiv.style.display = "block";
    } else {
      mensajeCorreo.style.color = "red";
      mensajeCorreo.textContent = data.error || "Error enviando código.";
    }
  } catch (err) {
    mensajeCorreo.style.color = "red";
    mensajeCorreo.textContent = "Error de comunicación con el servidor.";
  }
});

formCambiarContrasena.addEventListener("submit", async (e) => {
  e.preventDefault();
  mensajeToken.textContent = "";

  const token = document.getElementById("token").value.trim();
  const nuevaContrasena = document.getElementById("nuevaContrasena").value;
  const confirmarContrasena = document.getElementById("confirmarContrasena").value;

  if (!token || !nuevaContrasena || !confirmarContrasena) {
    mensajeToken.textContent = "Todos los campos son obligatorios.";
    return;
  }

  if (nuevaContrasena !== confirmarContrasena) {
    mensajeToken.textContent = "Las contraseñas no coinciden.";
    return;
  }

  try {
    const res = await fetch("./controllers/RecuperacionController.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ correo: correoGlobal, token, nuevaContrasena }),
    });

    const data = await res.json();

    if (data.success) {
      mensajeToken.style.color = "green";
      mensajeToken.textContent = "Contraseña cambiada correctamente. Ya puedes iniciar sesión.";
      formCambiarContrasena.reset();
      // Opcional: redirigir a login
      setTimeout(() => {
        window.location.href = "inicio_sesion.html";
      }, 3000);
    } else {
      mensajeToken.style.color = "red";
      mensajeToken.textContent = data.error || "Error cambiando contraseña.";
    }
  } catch (err) {
    mensajeToken.style.color = "red";
    mensajeToken.textContent = "Error de comunicación con el servidor.";
  }
});
