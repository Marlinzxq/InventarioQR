document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('formCrearUsuario');
  const alerta = document.getElementById('alertaUsuario');

  form.addEventListener('submit', async (e) => {
    e.preventDefault();

    const data = new FormData(form);
    alerta.innerHTML = '';

    try {
      const res = await fetch('crear_usuario.php', { method: 'POST', body: data });
      const json = await res.json();

      alerta.innerHTML = `
        <div class="alert alert-${json.success ? 'success' : 'danger'} alert-dismissible fade show" role="alert">
          ${json.message}
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>`;

      if (json.success) {
        form.reset();
        setTimeout(() => location.reload(), 1200);
      }
    } catch (err) {
      alerta.innerHTML = `
        <div class="alert alert-danger">Error de conexión. Intente más tarde.</div>`;
    }
  });
});
