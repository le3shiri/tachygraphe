// ── Sidebar toggle ────────────────────────────────
const sidebar        = document.getElementById('sidebar');
const adminMain      = document.getElementById('admin-main');
const sidebarToggle  = document.getElementById('sidebar-toggle');
const sidebarClose   = document.getElementById('sidebar-close');
const sidebarOverlay = document.getElementById('sidebar-overlay');

function openSidebar() {
  sidebar?.classList.add('open');
  sidebarOverlay?.classList.add('open');
}
function closeSidebar() {
  sidebar?.classList.remove('open');
  sidebarOverlay?.classList.remove('open');
}

sidebarToggle?.addEventListener('click', () => {
  if (window.innerWidth <= 900) { openSidebar(); }
  else {
    const collapsed = sidebar.style.transform === 'translateX(-260px)';
    sidebar.style.transform = collapsed ? '' : 'translateX(-260px)';
    adminMain.style.marginLeft = collapsed ? '' : '0';
  }
});
sidebarClose?.addEventListener('click', closeSidebar);
sidebarOverlay?.addEventListener('click', closeSidebar);

// ── Auto-dismiss flash ────────────────────────────
const adminAlert = document.getElementById('admin-alert');
if (adminAlert) {
  setTimeout(() => {
    adminAlert.style.opacity = '0';
    adminAlert.style.transition = 'opacity 0.4s ease';
    setTimeout(() => adminAlert.remove(), 400);
  }, 4000);
}

// ── Global search (AJAX client lookup) ───────────
const globalSearch = document.getElementById('global-search');
if (globalSearch) {
  globalSearch.addEventListener('keydown', e => {
    if (e.key === 'Enter' && globalSearch.value.trim()) {
      window.location.href = `/admin/clients?search=${encodeURIComponent(globalSearch.value)}`;
    }
  });
}

// ── Confirm delete ────────────────────────────────
document.querySelectorAll('[data-confirm]').forEach(btn => {
  btn.addEventListener('click', e => {
    if (!confirm(btn.dataset.confirm || 'Confirmer la suppression ?')) e.preventDefault();
  });
});

// ── Dynamic vehicle select (appointment form) ─────
const clientSelect  = document.getElementById('client_id');
const vehicleSelect = document.getElementById('vehicle_id');
if (clientSelect && vehicleSelect) {
  clientSelect.addEventListener('change', async () => {
    const clientId = clientSelect.value;
    vehicleSelect.innerHTML = '<option value="">Chargement...</option>';
    if (!clientId) { vehicleSelect.innerHTML = '<option value="">Sélectionner d\'abord un client</option>'; return; }
    try {
      const res  = await fetch(`/admin/clients/${clientId}/vehicles`);
      const data = await res.json();
      vehicleSelect.innerHTML = '<option value="">-- Aucun véhicule --</option>';
      data.forEach(v => {
        vehicleSelect.innerHTML += `<option value="${v.id}">${v.plate} – ${v.brand ?? ''} ${v.model ?? ''}</option>`;
      });
    } catch {
      vehicleSelect.innerHTML = '<option value="">Erreur de chargement</option>';
    }
  });
}
