// ============================================================
// Stouchi — Main Application JavaScript
// ============================================================

// ── Theme (Dark / Light) — applied ASAP to avoid flash ────
// NOTE: For auth pages (login/register), theme is applied via an inline script
// in the <head> before this file loads. This IIFE handles the post-login layout.
(function () {
  if (localStorage.getItem('bw-theme') === 'light') {
    document.body.classList.add('light-mode');
  }
})();

/**
 * Toggle between dark and light mode.
 * Persists preference in localStorage.
 * Works on both auth pages and authenticated pages.
 */
function toggleTheme() {
  document.documentElement.classList.remove('lm-pre');
  const body    = document.body;
  const isLight = body.classList.toggle('light-mode');
  localStorage.setItem('bw-theme', isLight ? 'light' : 'dark');

  // ── Sync the topbar theme button icons (authenticated layout) ──
  const iconMoon = document.querySelector('.theme-toggle .icon-moon');
  const iconSun  = document.querySelector('.theme-toggle .icon-sun');
  if (iconMoon && iconSun) {
    iconMoon.style.display = isLight ? 'none'  : 'block';
    iconSun.style.display  = isLight ? 'block' : 'none';
  }

  // ── Sync the auth page single-icon button ──
  const authIcon = document.getElementById('auth-theme-icon');
  if (authIcon) {
    authIcon.innerHTML = isLight
      ? '<path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>'
      : '<path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>';
  }

  // ── Update Chart.js colors (only if Chart.js is loaded) ──
  if (typeof Chart !== 'undefined') {
    const textColor = isLight ? '#3D4065' : '#7B7F96';
    const gridColor = isLight ? 'rgba(0,0,0,0.06)' : 'rgba(255,255,255,0.05)';
    Chart.defaults.color = textColor;
    Object.values(Chart.instances).forEach(chart => {
      // Gauge chart handles its datasets backgrounds in updates too
      if (chart.config.type === 'doughnut' && chart.canvas.id === 'gaugeChart') {
        const pct = chart.data.datasets[0].data[0];
        const status = pct >= 100 ? 'danger' : (pct >= 80 ? 'warning' : 'success');
        const colors = { success:'#00D4AA', warning:'#FFB347', danger:'#FF6B6B' };
        chart.data.datasets[0].backgroundColor = [colors[status], isLight ? 'rgba(0,0,0,0.05)' : 'rgba(255,255,255,0.05)'];
      }
      if (chart.options.scales) {
        Object.values(chart.options.scales).forEach(scale => {
          if (scale.grid)  scale.grid.color  = gridColor;
          if (scale.ticks) scale.ticks.color = textColor;
        });
      }
      chart.update();
    });
  }
}

// ── Sidebar (mobile) ──────────────────────────────────────
function toggleSidebar() {
  const sidebar = document.getElementById('sidebar');
  const overlay = document.getElementById('overlay');
  sidebar.classList.toggle('open');
  overlay.classList.toggle('show');
}

function closeSidebar() {
  document.getElementById('sidebar')?.classList.remove('open');
  document.getElementById('overlay')?.classList.remove('show');
}

// Close sidebar on resize to desktop
window.addEventListener('resize', () => {
  if (window.innerWidth > 768) closeSidebar();
});

// ── Notification dropdown ─────────────────────────────────
let notifOpen = false;

function toggleNotif() {
  const dropdown = document.getElementById('notifDropdown');
  if (!dropdown) return;
  notifOpen = !notifOpen;
  dropdown.classList.toggle('open', notifOpen);
}

// ── Profile Actions Dropdown ──────────────────────────────
let profileActionsOpen = false;

function toggleProfileActionsDropdown() {
  const dropdown = document.getElementById('profileActionsDropdown');
  if (!dropdown) return;
  profileActionsOpen = !profileActionsOpen;
  dropdown.classList.toggle('open', profileActionsOpen);
}

document.addEventListener('click', (e) => {
  if (notifOpen && !e.target.closest('#notifBtn') && !e.target.closest('#notifDropdown')) {
    notifOpen = false;
    document.getElementById('notifDropdown')?.classList.remove('open');
  }
  if (profileActionsOpen && !e.target.closest('#btnProfileActions') && !e.target.closest('#profileActionsDropdown')) {
    profileActionsOpen = false;
    document.getElementById('profileActionsDropdown')?.classList.remove('open');
  }
});

// ── Mark all alerts as read ───────────────────────────────
function markAllRead() {
  fetch(BASE_URL + '/alerts/read-all', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
    body: JSON.stringify({ _csrf: CSRF_TOKEN })
  })
  .then(r => r.json())
  .then(data => {
    if (data.success) {
      // Remove count badge on bell
      document.querySelector('.notif-count')?.remove();
      // Mark all items visually as read
      document.querySelectorAll('.notif-item.unread').forEach(item => {
        item.classList.remove('unread');
        item.querySelector('.notif-unread-dot')?.remove();
      });
      // Hide "Tout marquer lu" button
      document.querySelector('.notif-read-all')?.remove();
      showToast('Toutes les notifications marquées comme lues', 'success');
    }
  })
  .catch(() => {});
}

// ── Mark a single alert as read ───────────────────────────
function markOneRead(id) {
  const item = document.getElementById('notif-' + id);
  if (!item || !item.classList.contains('unread')) return;

  fetch(BASE_URL + '/alerts/read/' + id, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
    body: JSON.stringify({ _csrf: CSRF_TOKEN })
  })
  .then(r => r.json())
  .then(data => {
    if (data.success) {
      item.classList.remove('unread');
      item.querySelector('.notif-unread-dot')?.remove();
      
      const badge = document.querySelector('.notif-count');
      const readAllBtn = document.querySelector('.notif-read-all');

      if (data.count !== undefined) {
        if (data.count <= 0) {
          badge?.remove();
          readAllBtn?.remove();
        } else {
          if (badge) {
            badge.textContent = data.count > 9 ? '9+' : data.count;
          }
        }
      } else {
        if (badge) {
          const remaining = parseInt(badge.textContent, 10);
          if (remaining <= 1 || isNaN(remaining)) {
            badge.remove();
            readAllBtn?.remove();
          } else {
            const next = remaining - 1;
            badge.textContent = next > 9 ? '9+' : next;
          }
        }
      }
    }
  })
  .catch(() => {});
}

// ── Toast notifications ───────────────────────────────────
function showToast(message, type = 'info', duration = 4000) {
  const container = document.getElementById('toastContainer');
  if (!container) return;

  const colors = {
    success: 'var(--success)',
    error:   'var(--danger)',
    warning: 'var(--warning)',
    info:    'var(--info)'
  };

  const icons = {
    success: '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>',
    error:   '<path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
    warning: '<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>',
    info:    '<path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>'
  };

  const toast = document.createElement('div');
  toast.className = 'toast';
  toast.innerHTML = `
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="${colors[type] || colors.info}"
         stroke-width="2" style="width:18px;height:18px;flex-shrink:0">
      ${icons[type] || icons.info}
    </svg>
    <span style="flex:1;font-size:.875rem">${escapeHtml(message)}</span>
    <button onclick="removeToast(this.parentElement)"
            style="background:none;border:none;color:var(--text-s);cursor:pointer;padding:0;margin-left:.5rem">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:14px"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
    </button>
  `;
  container.appendChild(toast);

  setTimeout(() => removeToast(toast), duration);
}

function removeToast(toast) {
  if (!toast || !toast.parentElement) return;
  toast.classList.add('removing');
  setTimeout(() => toast.remove(), 300);
}

function escapeHtml(str) {
  const d = document.createElement('div');
  d.textContent = str;
  return d.innerHTML;
}

// ── Confirm delete helper ─────────────────────────────────
document.addEventListener('click', (e) => {
  const btn = e.target.closest('[data-confirm]');
  if (btn) {
    const msg = btn.dataset.confirm || 'Confirmer cette action ?';
    if (!confirm(msg)) e.preventDefault();
  }
});

// ── Auto-dismiss flash alerts + sync theme icons on load ──────────
document.addEventListener('DOMContentLoaded', () => {
  // Auto-dismiss flash alerts
  document.querySelectorAll('.alert').forEach(alert => {
    setTimeout(() => {
      alert.style.transition = 'opacity .5s ease';
      alert.style.opacity = '0';
      setTimeout(() => alert.remove(), 500);
    }, 5000);
  });

  // Sync sun/moon icons to current theme on first render
  const isLight = document.body.classList.contains('light-mode');

  // Authenticated layout: two separate SVG icons
  const iconMoon = document.querySelector('.theme-toggle .icon-moon');
  const iconSun  = document.querySelector('.theme-toggle .icon-sun');
  if (iconMoon && iconSun) {
    iconMoon.style.display = isLight ? 'none'  : 'block';
    iconSun.style.display  = isLight ? 'block' : 'none';
  }

  // Auth pages: single icon toggled via innerHTML
  const authIcon = document.getElementById('auth-theme-icon');
  if (authIcon && isLight) {
    authIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>';
  }
});

// ── Number formatting ─────────────────────────────────────
function formatNumber(n) {
  return new Intl.NumberFormat('fr-MA', { minimumFractionDigits: 2 }).format(n);
}

// ── Password toggle ───────────────────────────────────────
function togglePwd(inputId) {
  const el = document.getElementById(inputId);
  if (!el) return;
  el.type = el.type === 'password' ? 'text' : 'password';
}

// ── Global constants injected from PHP via meta tags ──────
const BASE_URL   = document.querySelector('meta[name="base-url"]')?.content   || '';
const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.content || '';
