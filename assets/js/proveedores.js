document.addEventListener("DOMContentLoaded", () => { 
  const form = document.getElementById("formNuevoProveedor");
  const alertContainer = document.getElementById("alertContainer");

  if (!form) return; // por seguridad

  form.addEventListener("submit", async (e) => {
    e.preventDefault();

    const btn = form.querySelector("button[type='submit']");
    btn.disabled = true;
    btn.textContent = "Guardando...";

    const data = new FormData(form);

    try {
     const res = await fetch("proveedores_crear.php", {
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
        const modal = bootstrap.Modal.getInstance(document.getElementById("modalNuevoProveedor"));
        modal.hide();
        form.reset();

        // Espera un momento para mostrar la alerta y recargar
        setTimeout(() => location.reload(), 1500);
      }
    } catch (error) {
      alertContainer.innerHTML = `
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          Error al conectar con el servidor.
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>`;
    } finally {
      btn.disabled = false;
      btn.textContent = "Guardar";
    }
  });
});
