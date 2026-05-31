// ============================================================
// BudgetWise — Main Application JavaScript
// ============================================================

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

document.addEventListener('click', (e) => {
  if (notifOpen && !e.target.closest('#notifBtn') && !e.target.closest('#notifDropdown')) {
    notifOpen = false;
    document.getElementById('notifDropdown')?.classList.remove('open');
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
  .then(() => {
    document.querySelector('.notif-dot')?.remove();
    showToast('Toutes les notifications marquées comme lues', 'success');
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

// ── Auto-dismiss flash alerts ─────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
  const alerts = document.querySelectorAll('.alert');
  alerts.forEach(alert => {
    setTimeout(() => {
      alert.style.transition = 'opacity .5s ease';
      alert.style.opacity = '0';
      setTimeout(() => alert.remove(), 500);
    }, 5000);
  });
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
