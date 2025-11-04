document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('formRegistro');
  const password = document.getElementById('password');
  const togglePass = document.getElementById('togglePass');
  const btn = document.getElementById('btnRegistro');
  const alertContainer = document.getElementById('alertContainer');
  const pwChecklist = document.getElementById('pwChecklist');

  const checks = {
    len: document.getElementById('c_len'),
    upper: document.getElementById('c_upper'),
    lower: document.getElementById('c_lower'),
    num: document.getElementById('c_num'),
    sym: document.getElementById('c_sym'),
  };

  // Ocultar checklist al inicio
  pwChecklist.classList.add('d-none');

  // Mostrar los requisitos solo al enfocar el campo
  password.addEventListener("focus", () => {
    pwChecklist.classList.remove("d-none");
  });

  // Ocultar si se borra todo o se sale del campo
  password.addEventListener("blur", () => {
    if (password.value === "") {
      pwChecklist.classList.add("d-none");
    }
  });

  // Mostrar / ocultar contraseña
  togglePass.addEventListener('click', () => {
    password.type = password.type === 'password' ? 'text' : 'password';
  });

  // ✅ Validar contraseña visualmente (con emojis dinámicos)
  password.addEventListener('input', () => {
    const v = password.value;

    const updateRule = (el, condition) => {
      if (condition) {
        el.className = 'text-success';
        el.innerHTML = '✅ ' + el.innerHTML.replace(/^✅|❌ /, '');
      } else {
        el.className = 'text-danger';
        el.innerHTML = '❌ ' + el.innerHTML.replace(/^✅|❌ /, '');
      }
    };

    updateRule(checks.len, v.length >= 8);
    updateRule(checks.upper, /[A-Z]/.test(v));
    updateRule(checks.lower, /[a-z]/.test(v));
    updateRule(checks.num, /[0-9]/.test(v));
    updateRule(checks.sym, /[!@#$%^&*(),.?":{}|<>]/.test(v));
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
    btn.textContent = "Registrando...";

    const data = new FormData();
    data.append('nombre', document.getElementById('nombre').value.trim());
    data.append('email', document.getElementById('email').value.trim());
    data.append('telefono', document.getElementById('telefono').value.trim());
    data.append('password', password.value);

    try {
      const res = await fetch('register.php', { method: 'POST', body: data });
      const json = await res.json();

      showAlert(json.success ? 'success' : 'danger', json.message);

      if (json.success) {
       setTimeout(() => window.location.href = 'login.html', 2000);
         }

    } catch (err) {
      showAlert('danger', 'Error de conexión. Intente más tarde.');
    } finally {
      btn.disabled = false;
      btn.textContent = "Registrarse";
    }
  });
});
