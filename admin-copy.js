(function () {
  'use strict';
  const table = document.getElementById('pok-shortcode-list');
  if (!table) return;
  function fallback(text) {
    const field = document.createElement('textarea');
    field.value = text;
    field.setAttribute('readonly', '');
    field.style.position = 'fixed';
    field.style.opacity = '0';
    document.body.appendChild(field);
    field.select();
    try { return document.execCommand('copy'); }
    finally { field.remove(); }
  }
  table.querySelectorAll('.pok-copy').forEach(function (button) {
    let timer;
    button.addEventListener('click', async function () {
      const cell = button.closest('td');
      const text = cell.querySelector('code').textContent.trim();
      const status = cell.querySelector('.pok-copy-status');
      let ok = false;
      try {
        if (navigator.clipboard && window.isSecureContext) {
          try { await navigator.clipboard.writeText(text); ok = true; }
          catch (error) { ok = fallback(text); }
        } else { ok = fallback(text); }
      } catch (error) { ok = false; }
      button.focus();
      status.textContent = ok ? pokAdminCopy.ok : pokAdminCopy.fail;
      clearTimeout(timer);
      timer = setTimeout(function () { status.textContent = ''; }, 4000);
    });
  });
})();
