/**
 * app.js — Lógica JavaScript del lado cliente
 */

/* ---- Confirmación de eliminación ---------------------------------------- */
document.addEventListener('DOMContentLoaded', () => {

  // Delegación de eventos para botones de eliminar
  document.body.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-confirm]');
    if (!btn) return;

    e.preventDefault();
    const msg  = btn.dataset.confirm || '¿Estás seguro de que deseas eliminar este registro?';
    const href = btn.href || btn.dataset.href;
    const form = btn.closest('form');

    if (confirm(msg)) {
      if (form) {
        form.submit();
      } else if (href) {
        window.location.href = href;
      }
    }
  });

  /* ---- Auto-cierre de alertas flash ----------------------------------- */
  document.querySelectorAll('.alert[role="alert"]').forEach((alert) => {
    setTimeout(() => {
      const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
      bsAlert.close();
    }, 5000);
  });

  /* ---- Tooltips -------------------------------------------------------- */
  document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((el) => {
    new bootstrap.Tooltip(el);
  });

  /* ---- Spinner en submit de formularios -------------------------------- */
  document.querySelectorAll('form.needs-loading').forEach((form) => {
    form.addEventListener('submit', () => {
      const overlay = document.getElementById('loading-overlay');
      if (overlay) overlay.classList.add('active');
    });
  });

  /* ---- Validación de contraseñas coincidentes -------------------------- */
  const passConfirm = document.getElementById('password_confirm');
  const passInput   = document.getElementById('password');
  if (passConfirm && passInput) {
    passConfirm.addEventListener('input', () => {
      if (passConfirm.value && passConfirm.value !== passInput.value) {
        passConfirm.setCustomValidity('Las contraseñas no coinciden.');
      } else {
        passConfirm.setCustomValidity('');
      }
    });
  }

  /* ---- Búsqueda en tiempo real (debounce) ------------------------------ */
  const searchInput = document.getElementById('search-input');
  if (searchInput) {
    let timer;
    searchInput.addEventListener('input', () => {
      clearTimeout(timer);
      timer = setTimeout(() => {
        const form = searchInput.closest('form');
        if (form) form.submit();
      }, 500);
    });
  }

  /* ---- Preview de foto (si se agrega en el futuro) -------------------- */
  const fileInput = document.getElementById('foto_input');
  if (fileInput) {
    fileInput.addEventListener('change', (e) => {
      const file = e.target.files[0];
      if (!file) return;
      const reader = new FileReader();
      reader.onload = (ev) => {
        const preview = document.getElementById('foto_preview');
        if (preview) preview.src = ev.target.result;
      };
      reader.readAsDataURL(file);
    });
  }
});
