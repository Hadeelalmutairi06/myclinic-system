/**
 * main.js — global UI behaviour: sidebar toggle, dark mode, toasts,
 * confirmation modals, and a loading spinner for form submissions.
 */
(function () {
  'use strict';

  /* ---------------- Sidebar (mobile) ---------------- */
  const sidebar = document.querySelector('.sidebar');
  const backdrop = document.querySelector('.sidebar-backdrop');
  document.querySelectorAll('.sidebar-toggle-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      sidebar.classList.toggle('show');
      backdrop.classList.toggle('show');
    });
  });
  if (backdrop) {
    backdrop.addEventListener('click', () => {
      sidebar.classList.remove('show');
      backdrop.classList.remove('show');
    });
  }

  /* ---------------- Dark mode ---------------- */
  const THEME_KEY = 'appt_theme';
  function applyTheme(theme) {
    document.documentElement.setAttribute('data-theme', theme);
    document.querySelectorAll('.theme-toggle-icon').forEach(i => {
      i.className = 'theme-toggle-icon fa-solid ' + (theme === 'dark' ? 'fa-sun' : 'fa-moon');
    });
  }
  // In-memory fallback if storage is unavailable; otherwise persist choice.
  let currentTheme = 'light';
  try { currentTheme = localStorage.getItem(THEME_KEY) || 'light'; } catch (e) {}
  applyTheme(currentTheme);

  document.querySelectorAll('.theme-toggle-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      currentTheme = currentTheme === 'dark' ? 'light' : 'dark';
      applyTheme(currentTheme);
      try { localStorage.setItem(THEME_KEY, currentTheme); } catch (e) {}
    });
  });

  /* ---------------- Toasts ---------------- */
  window.showToast = function (message, type = 'success') {
    const wrap = document.getElementById('toastContainer');
    if (!wrap) return;
    const icons = { success: 'fa-circle-check', danger: 'fa-circle-exclamation', warning: 'fa-triangle-exclamation', info: 'fa-circle-info' };
    const id = 't' + Date.now();
    const el = document.createElement('div');
    el.className = `toast align-items-center text-bg-${type === 'danger' ? 'danger' : type === 'warning' ? 'warning' : type === 'info' ? 'primary' : 'success'} border-0`;
    el.id = id;
    el.setAttribute('role', 'alert');
    el.innerHTML = `<div class="d-flex">
        <div class="toast-body"><i class="fa-solid ${icons[type] || icons.success} me-2"></i>${message}</div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
      </div>`;
    wrap.appendChild(el);
    const toast = new bootstrap.Toast(el, { delay: 4000 });
    toast.show();
    el.addEventListener('hidden.bs.toast', () => el.remove());
  };

  // Auto-show flashed toasts rendered server-side in data attributes.
  document.querySelectorAll('.flash-item').forEach(item => {
    window.showToast(item.dataset.message, item.dataset.type);
  });

  /* ---------------- Confirmation modal (delete etc.) ---------------- */
  // Any element with data-confirm="Message" triggers a Bootstrap modal
  // before submitting its closest form / following its href.
  const confirmModalEl = document.getElementById('confirmModal');
  let pendingAction = null;
  if (confirmModalEl) {
    const confirmModal = new bootstrap.Modal(confirmModalEl);
    document.body.addEventListener('click', function (e) {
      const trigger = e.target.closest('[data-confirm]');
      if (!trigger) return;
      e.preventDefault();
      document.getElementById('confirmModalBody').textContent = trigger.dataset.confirm;
      pendingAction = trigger;
      confirmModal.show();
    });
    document.getElementById('confirmModalAccept').addEventListener('click', function () {
      confirmModal.hide();
      if (!pendingAction) return;
      const form = pendingAction.closest('form');
      if (form) {
        form.submit();
      } else if (pendingAction.href) {
        window.location.href = pendingAction.href;
      }
      pendingAction = null;
    });
  }

  /* ---------------- Loading spinner on form submit ---------------- */
  document.querySelectorAll('form.js-loading').forEach(form => {
    form.addEventListener('submit', function () {
      if (form.checkValidity && !form.checkValidity()) return; // let native/validation.js handle it
      const overlay = document.createElement('div');
      overlay.className = 'loading-overlay';
      overlay.innerHTML = '<div class="spinner-ring"></div>';
      document.body.appendChild(overlay);
    });
  });

  /* ---------------- Auto-dismiss server flash alerts ---------------- */
  document.querySelectorAll('.alert-auto-dismiss').forEach(alertEl => {
    setTimeout(() => {
      bootstrap.Alert.getOrCreateInstance(alertEl).close();
    }, 5000);
  });

  /* ---------------- Sortable table headers (client-side link builder) ---------------- */
  document.querySelectorAll('[data-sort-link]').forEach(th => {
    th.style.cursor = 'pointer';
    th.addEventListener('click', () => {
      const url = new URL(window.location.href);
      const field = th.dataset.sortLink;
      const curSort = url.searchParams.get('sort');
      const curDir = url.searchParams.get('dir') || 'desc';
      url.searchParams.set('sort', field);
      url.searchParams.set('dir', curSort === field && curDir === 'desc' ? 'asc' : 'desc');
      window.location.href = url.toString();
    });
  });
})();
