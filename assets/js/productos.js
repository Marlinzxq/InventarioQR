document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("formNuevoProducto");

  if (!form) return;

  const modal = document.getElementById("modalNuevoProducto");
  const btnGuardar = form.querySelector("button[type='submit']");

  // 🔹 Crear contenedor para alertas si no existe
  let alertContainer = document.getElementById("alertContainer");
  if (!alertContainer) {
    alertContainer = document.createElement("div");
    alertContainer.id = "alertContainer";
    alertContainer.classList.add("position-fixed", "top-0", "start-50", "translate-middle-x", "p-3");
    document.body.appendChild(alertContainer);
  }

  // 🟢 Manejar envío del formulario
  form.addEventListener("submit", async (e) => {
    e.preventDefault();

    btnGuardar.disabled = true;
    btnGuardar.textContent = "Guardando...";

    const data = new FormData(form);

    try {
      const res = await fetch("producto_crear.php", {
        method: "POST",
        body: data
      });
      const json = await res.json();

      // Mostrar alerta dinámica
      alertContainer.innerHTML = `
        <div class="alert alert-${json.success ? "success" : "danger"} alert-dismissible fade show shadow" role="alert">
          ${json.message}
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>`;

      // ⏱️ Cerrar alerta automáticamente después de 6 segundos
      setTimeout(() => {
        const alert = bootstrap.Alert.getOrCreateInstance(alertContainer.querySelector(".alert"));
        if (alert) alert.close();
      }, 6000);

      if (json.success) {
        const modalInstance = bootstrap.Modal.getInstance(modal);
        modalInstance.hide();
        form.reset();
        setTimeout(() => location.reload(), 1000);
      }

    } catch (error) {
      alertContainer.innerHTML = `
        <div class="alert alert-danger alert-dismissible fade show shadow" role="alert">
          Error de conexión. Inténtalo más tarde.
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>`;
    } finally {
      btnGuardar.disabled = false;
      btnGuardar.textContent = "Guardar";
    }
  });
});
