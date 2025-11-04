document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("formNuevoUsuario");
  const alertContainer = document.getElementById("alertContainer");

  form.addEventListener("submit", async (e) => {
    e.preventDefault();

    const btn = form.querySelector("button[type='submit']");
    btn.disabled = true;
    btn.textContent = "Guardando...";

    const data = new FormData(form);

    try {
      const res = await fetch("crear_usuario.php", {
        method: "POST",
        body: data,
      });
      const json = await res.json();

      // Mostrar alerta Bootstrap
      alertContainer.innerHTML = `
        <div class="alert alert-${json.success ? "success" : "danger"} alert-dismissible fade show" role="alert">
          ${json.message}
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>`;

      if (json.success) {
        // Cerrar modal y limpiar formulario
        const modal = bootstrap.Modal.getInstance(document.getElementById("modalNuevoUsuario"));
        modal.hide();
        form.reset();
        setTimeout(() => location.reload(), 1200); // recarga para actualizar la tabla
      }
    } catch (err) {
      alertContainer.innerHTML = `
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          Error de conexión. Intenta más tarde.
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>`;
    } finally {
      btn.disabled = false;
      btn.textContent = "Guardar";
    }
  });
});
