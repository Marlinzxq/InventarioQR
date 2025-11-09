document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("formNuevaCompra");
  const cantidadInput = form?.querySelector('input[name="cantidad"]');
  const precioInput = form?.querySelector('input[name="precio_unitario"]');
  const totalInput = form?.querySelector('input[name="total"]');
  const alertContainer = document.getElementById("alertContainer");

  if (!form) return;

  // 🧮 Calcular total automáticamente
  function actualizarTotal() {
    const cantidad = parseFloat(cantidadInput.value) || 0;
    const precio = parseFloat(precioInput.value) || 0;
    totalInput.value = (cantidad * precio).toFixed(2);
  }

  cantidadInput.addEventListener("input", actualizarTotal);
  precioInput.addEventListener("input", actualizarTotal);

  // 🚀 Enviar formulario por AJAX
  form.addEventListener("submit", async (e) => {
    e.preventDefault();

    const btn = form.querySelector("button[type='submit']");
    btn.disabled = true;
    btn.textContent = "Guardando...";

    const datos = new FormData(form);

    try {
      const response = await fetch("compra_crear.php", {
        method: "POST",
        body: datos,
      });
      const result = await response.json();

      // Crear alerta bootstrap
      const alert = document.createElement("div");
      alert.className = `alert alert-${result.success ? "success" : "danger"} alert-dismissible fade show mt-3`;
      alert.role = "alert";
      alert.innerHTML = `
        ${result.success ? "✅" : "❌"} ${result.message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      `;
      alertContainer.appendChild(alert);

      // Cerrar automaticamente
      setTimeout(() => {
        const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
        bsAlert.close();
      }, 5000);

      if (result.success) {
        // cerrar modal y recargar tabla
        const modal = bootstrap.Modal.getInstance(document.getElementById("modalNuevaCompra"));
        modal.hide();
        form.reset();
        setTimeout(() => window.location.href = "compras.php?accion=registrado", 800);
      }
    } catch (err) {
      console.error(err);
      const alert = document.createElement("div");
      alert.className = "alert alert-danger alert-dismissible fade show mt-3";
      alert.role = "alert";
      alert.innerHTML = `Error al conectar con el servidor. <button type="button" class="btn-close" data-bs-dismiss="alert"></button>`;
      alertContainer.appendChild(alert);
      setTimeout(() => {
        const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
        bsAlert.close();
      }, 5000);
    } finally {
      btn.disabled = false;
      btn.textContent = "Guardar";
    }
  });
});
