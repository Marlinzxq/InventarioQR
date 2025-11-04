document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('formLogin');
  const password = document.getElementById('password');
  const togglePass = document.getElementById('togglePass');
  const btn = document.getElementById('btnLogin');
  const alertContainer = document.getElementById('alertContainer');

  // Mostrar / ocultar contraseña
  togglePass.addEventListener('click', () => {
    password.type = password.type === 'password' ? 'text' : 'password';
  });

  // Mostrar alerta Bootstrap
  function showAlert(type, message) {
    alertContainer.innerHTML = `
      <div class="alert alert-${type} alert-dismissible fade show" role="alert">
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>`;
  }

  // Enviar datos
  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    btn.disabled = true;
    btn.textContent = "Verificando...";

    const data = new FormData();
    data.append('email', document.getElementById('email').value.trim());
    data.append('password', password.value);

    try {
      const res = await fetch('login.php', { method: 'POST', body: data });
      const json = await res.json();

      showAlert(json.success ? 'success' : 'danger', json.message);

    if (json.success) {
  setTimeout(() => window.location.href = json.redirect, 1200);
}

    } catch (err) {
      showAlert('danger', 'Error de conexión. Intente más tarde.');
    } finally {
      btn.disabled = false;
      btn.textContent = "Iniciar sesión";
    }
  });
});
