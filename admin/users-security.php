<?php require_once __DIR__ . '/../includes/device.php'; ?>
<?php if (rr_is_mobile()) { ?>
<?php $pageTitle = 'Users &amp; Security — RR Enterprises Admin'; ?>
<?php include __DIR__ . '/../includes/admin/head-mobile-1.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-20 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">
    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm px-3 py-2 flex items-center justify-between gap-2">
      <div class="flex items-center gap-2 min-w-0">
        <button type="button" id="msc-drawer-open" aria-label="Open menu" class="w-11 h-11 rounded-lg text-navy inline-flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">menu</span></button>
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrDdLPcag8QuyqWnftJVtWoBiVEMlV93khwNyHzAu1CFpErEAO_pYpbxfqgFLotY7dxqEl291l_dvOW-AuXIOEoUllTKuW0nNGjmCe3YlWyg94NzinbF14afJIEraE1BTex-aA1m8NZFtUYcxFRsOHnroeprXesL2PG6P3ylpT1laXzhbHj1T6KXeN5N6SdXaVhmPQTpDeOruls32JXz_qfp53-7uktAYkeu0vuFaBTwf6o9j1h-LijFIVSHBw" alt="RR Enterprises" class="h-8 w-8 rounded object-contain shrink-0">
        <span class="font-headline text-xs font-bold text-navy uppercase truncate">Security</span>
      </div>
      <div class="flex items-center gap-1.5 shrink-0">
        <span class="px-2 py-0.5 rounded-full bg-gold-soft text-gold-dark text-[10px] font-bold">Demo data</span>
        <button type="button" data-mscview="create" class="mscv-btn min-h-[44px] px-3 rounded-lg bg-gold text-on-gold text-xs font-bold">+ User</button>
      </div>
    </header>

    <div id="msc-drawer" class="hidden fixed inset-0 z-50" role="dialog" aria-modal="true" aria-label="Admin Navigation Drawer">
      <div id="msc-drawer-backdrop" class="fixed inset-0 bg-navy/60"></div>
      <nav class="relative w-72 max-w-[85vw] h-full bg-navy text-on-navy p-4 flex flex-col gap-2 overflow-y-auto">
        <div class="flex items-center justify-between border-b border-on-navy/15 pb-3"><span class="font-headline text-xs font-bold text-gold uppercase">Admin Panel</span><button type="button" id="msc-drawer-close" aria-label="Close menu" class="w-11 h-11 rounded-lg text-on-navy inline-flex items-center justify-center"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">close</span></button></div>
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Dashboard</a>
        <a href="../admin-email-mobile/AdminEmailMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Email Management</a>
        <a href="../admin-notify-me-mobile/AdminNotifyMeMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Notify Me Requests</a>
        <a href="security.php" class="min-h-[44px] px-3 rounded-lg bg-gold text-on-gold font-bold flex items-center text-xs">Users &amp; Security</a>
        <a href="../admin-audit-logs-mobile/AdminAuditLogsMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Audit Logs</a>
        <a href="../admin-backup-mobile/AdminBackupMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Backup &amp; Restore</a>
        <a href="../admin-system-health-mobile/AdminSystemHealthMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">System Health</a>
        <a href="../admin-error-logs-mobile/AdminErrorLogsMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Error Logs</a>
        <a href="../admin-settings-mobile/AdminSettingsMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Business Settings</a>
        <a href="../admin-login-mobile/AdminLoginMobile.html" class="mt-auto min-h-[44px] px-3 rounded-lg bg-error text-on-error font-bold flex items-center text-xs">Logout</a>
      </nav>
    </div>

    <div class="px-3 pt-2 flex items-center justify-between gap-2 text-[11px]">
      <span class="px-2 py-0.5 rounded bg-error-soft text-error-dark font-semibold">RBAC: Owner</span>
      <span class="text-on-surface-variant">6-digit OTP enforced</span>
    </div>

    <section class="px-3 pt-2 flex items-center gap-1.5 overflow-x-auto text-[11px]">
      <button type="button" data-mscview="users" class="mscv-btn min-h-[44px] px-3 rounded-full bg-navy text-on-navy font-semibold whitespace-nowrap">Users</button>
      <button type="button" data-mscview="roles" class="mscv-btn min-h-[44px] px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Roles</button>
      <button type="button" data-mscview="sessions" class="mscv-btn min-h-[44px] px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Sessions</button>
      <button type="button" data-mscview="history" class="mscv-btn min-h-[44px] px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">History</button>
      <button type="button" data-mscview="failed" class="mscv-btn min-h-[44px] px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Failed (3)</button>
      <button type="button" data-mscview="create" class="mscv-btn min-h-[44px] px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Add User</button>
    </section>

    <section class="px-3 pt-2 flex items-center gap-1.5 overflow-x-auto text-[11px]">
      <button type="button" data-mscstate="normal" class="mscs-btn min-h-9 px-2.5 rounded-lg bg-gold text-on-gold font-bold whitespace-nowrap">Active</button>
      <button type="button" data-mscstate="loading" class="mscs-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Loading</button>
      <button type="button" data-mscstate="empty" class="mscs-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Empty</button>
      <button type="button" data-mscstate="success" class="mscs-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Success</button>
      <button type="button" data-mscstate="error" class="mscs-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Error</button>
      <button type="button" data-mscstate="denied" class="mscs-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Denied</button>
      <button type="button" data-mscstate="expired" class="mscs-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Expired</button>
    </section>

    <section id="msc-state-box" class="hidden px-3 pt-3 text-xs">
      <div id="mscs-loading" class="hidden h-40 bg-surface-card border border-outline-variant rounded-xl animate-pulse"></div>
      <div id="mscs-empty" class="hidden bg-surface-card border border-outline-variant rounded-xl p-6 text-center"><strong class="text-navy block mb-1">No Records</strong><button type="button" class="msc-reset mt-2 min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Reset</button></div>
      <div id="mscs-success" class="hidden bg-success-soft border border-success/30 rounded-xl p-3 flex items-center justify-between text-success font-semibold"><span>Security policy updated.</span><button type="button" class="msc-reset underline">Dismiss</button></div>
      <div id="mscs-error" class="hidden bg-error-soft border border-error/30 rounded-xl p-3 flex items-center justify-between text-error-dark font-semibold"><span>Cannot revoke Owner role.</span><button type="button" class="msc-reset underline">Dismiss</button></div>
      <div id="mscs-denied" class="hidden bg-surface-card border border-error/40 rounded-xl p-6 text-center"><strong class="text-navy block mb-1">Access Denied</strong>Owner clearance required.</div>
      <div id="mscs-expired" class="hidden bg-surface-card border border-warning/40 rounded-xl p-6 text-center"><strong class="text-navy block mb-2">Session Expired</strong><a href="../admin-login-mobile/AdminLoginMobile.html" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold inline-flex items-center">Sign In Again</a></div>
    </section>

    <main id="msc-main" class="p-3 flex flex-col gap-3 text-xs">
      <section id="mscview-users" class="mscv-panel flex flex-col gap-3">
        <article class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex flex-col gap-2">
          <div class="flex justify-between items-start gap-2">
            <div><strong class="text-navy block">R*** Verma</strong><span class="text-on-surface-variant">Owner • r***@rrenterprises.in</span></div>
            <span class="inline-flex items-center whitespace-nowrap px-2 py-0.5 rounded bg-success-soft text-success font-semibold">Active</span>
          </div>
          <div class="flex justify-end pt-2 border-t border-outline-variant"><button type="button" class="msc-go-edit text-info-dark font-semibold underline">Edit</button></div>
        </article>
        <article class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex flex-col gap-2">
          <div class="flex justify-between items-start gap-2">
            <div><strong class="text-navy block">M*** Nair</strong><span class="text-on-surface-variant">Catalog • m***@rrenterprises.in</span></div>
            <span class="inline-flex items-center whitespace-nowrap px-2 py-0.5 rounded bg-success-soft text-success font-semibold">Active</span>
          </div>
          <div class="flex justify-between pt-2 border-t border-outline-variant font-semibold">
            <button type="button" class="msc-go-edit text-info-dark underline">Edit</button>
            <button type="button" data-mscconfirm="Suspend M*** Nair?" class="msc-confirm-trigger text-error-dark underline">Suspend</button>
          </div>
        </article>
      </section>

      <section id="mscview-roles" class="mscv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3">
        <strong class="text-navy text-sm">Permission Matrix</strong>
        <label class="flex items-center justify-between py-2 border-b border-outline-variant"><span>Orders (Support Lead)</span><input type="checkbox" checked></label>
        <label class="flex items-center justify-between py-2 border-b border-outline-variant"><span>Backup &amp; Restore (Owner Only)</span><input type="checkbox" checked disabled></label>
        <button type="button" class="msc-save-btn min-h-[44px] rounded-lg bg-gold text-on-gold font-bold">Save Permissions</button>
      </section>

      <section id="mscview-sessions" class="mscv-panel hidden flex flex-col gap-3">
        <article class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex justify-between items-center">
          <div><strong class="text-navy block">M*** Nair • iPhone Safari</strong><span class="text-on-surface-variant">122.172.***.88 • 14m ago</span></div>
          <button type="button" data-mscconfirm="Revoke M*** Nair&#39;s session?" class="msc-confirm-trigger text-error-dark font-semibold underline">Revoke</button>
        </article>
      </section>

      <section id="mscview-history" class="mscv-panel hidden flex flex-col gap-3">
        <article class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex justify-between items-center">
          <div><strong class="text-navy block">R*** Verma • Password + OTP</strong><span class="text-on-surface-variant">103.42.***.19 • 00:40 IST</span></div>
          <span class="inline-flex items-center whitespace-nowrap px-2 py-0.5 rounded bg-success-soft text-success font-semibold">Success</span>
        </article>
      </section>

      <section id="mscview-failed" class="mscv-panel hidden flex flex-col gap-3">
        <article class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex flex-col gap-2">
          <div class="flex justify-between items-center"><strong class="text-navy">a***@rrenterprises.in</strong><span class="inline-flex items-center whitespace-nowrap px-2 py-0.5 rounded bg-error-soft text-error-dark font-semibold">Locked 15m</span></div>
          <span class="text-on-surface-variant">IP: 185.220.***.41 • 3/3 Wrong OTP</span>
          <button type="button" data-mscconfirm="Block IP 185.220.***.41?" class="msc-confirm-trigger self-end text-error-dark font-semibold underline">Block IP</button>
        </article>
      </section>

      <section id="mscview-create" class="mscv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3">
        <h2 class="font-headline text-base font-bold text-navy">Invite / Edit User</h2>
        <input type="text" value="M*** Nair" aria-label="Name" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm">
        <select aria-label="Role" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm"><option>Catalog &amp; Inventory</option><option>Support Lead</option></select>
        <button type="button" class="msc-save-btn min-h-[44px] rounded-lg bg-gold text-on-gold font-bold">Save User</button>
      </section>
    </main>

    <nav aria-label="Admin Mobile Navigation" style="padding-bottom: env(safe-area-inset-bottom, 0px);" class="fixed bottom-0 inset-x-0 z-40 bg-navy text-on-navy border-t border-gold/40 shadow-lg">
      <div class="grid grid-cols-5">
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">dashboard</span><span class="text-[11px]">Dashboard</span></a>
        <a href="../admin-orders-mobile/AdminOrdersMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">shopping_bag</span><span class="text-[11px]">Orders</span></a>
        <a href="../admin-products-mobile/AdminProductsMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">inventory_2</span><span class="text-[11px]">Products</span></a>
        <a href="../admin-notifications-mobile/AdminNotificationsMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">notifications</span><span class="text-[11px]">Alerts</span></a>
        <button type="button" id="msc-bottom-more" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-gold font-bold"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">menu</span><span class="text-[11px]">More</span></button>
      </div>
    </nav>
  </div>

  <div id="msc-confirm-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="Confirm Action">
    <div class="fixed inset-0 bg-navy/60" id="msc-confirm-backdrop"></div>
    <div class="relative bg-surface-card border border-outline-variant rounded-xl w-full max-w-sm p-4 flex flex-col gap-3 text-xs">
      <strong class="text-navy text-sm">Confirm Security Action</strong>
      <p id="msc-confirm-msg" class="text-on-surface-variant"></p>
      <div class="flex justify-end gap-2">
        <button type="button" id="msc-confirm-cancel" class="min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy font-semibold">Cancel</button>
        <button type="button" id="msc-confirm-ok" class="min-h-[44px] px-4 rounded-lg bg-error text-on-error font-bold">Confirm</button>
      </div>
    </div>
  </div>

  <script>
    (function () {
      const dr = document.getElementById('msc-drawer');
      document.getElementById('msc-drawer-open').addEventListener('click', () => dr.classList.remove('hidden'));
      document.getElementById('msc-bottom-more').addEventListener('click', () => dr.classList.remove('hidden'));
      document.getElementById('msc-drawer-close').addEventListener('click', () => dr.classList.add('hidden'));
      document.getElementById('msc-drawer-backdrop').addEventListener('click', () => dr.classList.add('hidden'));
      const views = document.querySelectorAll('.mscv-panel'), btns = document.querySelectorAll('.mscv-btn');
      function showView(v) {
        views.forEach(p => p.classList.toggle('hidden', p.id !== 'mscview-' + v));
        btns.forEach(x => { const on = x.dataset.mscview === v; x.classList.toggle('bg-navy', on); x.classList.toggle('text-on-navy', on); x.classList.toggle('bg-surface-card', !on); x.classList.toggle('text-navy', !on); });
      }
      btns.forEach(b => b.addEventListener('click', () => showView(b.dataset.mscview)));
      document.querySelectorAll('.msc-go-edit').forEach(b => b.addEventListener('click', () => showView('create')));
      const main = document.getElementById('msc-main'), box = document.getElementById('msc-state-box'), sBtns = document.querySelectorAll('.mscs-btn');
      function setState(st) {
        sBtns.forEach(b => { const on = b.dataset.mscstate === st; b.classList.toggle('bg-gold', on); b.classList.toggle('text-on-gold', on); b.classList.toggle('bg-surface-card', !on); b.classList.toggle('text-navy', !on); });
        ['loading','empty','success','error','denied','expired'].forEach(k => document.getElementById('mscs-' + k).classList.add('hidden'));
        if (st === 'normal') { box.classList.add('hidden'); main.classList.remove('hidden'); }
        else { box.classList.remove('hidden'); document.getElementById('mscs-' + st).classList.remove('hidden'); main.classList.toggle('hidden', st !== 'success' && st !== 'error'); }
      }
      sBtns.forEach(b => b.addEventListener('click', () => setState(b.dataset.mscstate)));
      document.querySelectorAll('.msc-reset').forEach(b => b.addEventListener('click', () => { setState('normal'); showView('users'); }));
      document.querySelectorAll('.msc-save-btn').forEach(b => b.addEventListener('click', () => { setState('success'); showView('users'); }));
      const modal = document.getElementById('msc-confirm-modal'), msg = document.getElementById('msc-confirm-msg');
      document.querySelectorAll('.msc-confirm-trigger').forEach(b => b.addEventListener('click', () => { msg.textContent = b.dataset.mscconfirm; modal.classList.remove('hidden'); }));
      document.getElementById('msc-confirm-cancel').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('msc-confirm-backdrop').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('msc-confirm-ok').addEventListener('click', () => { modal.classList.add('hidden'); setState('success'); });
    })();
  </script>


</body></html><?php } else { ?>
<?php $pageTitle = 'Admin Users &amp; Security — RR Enterprises Admin'; ?>
<?php include __DIR__ . '/../includes/admin/head-desktop-1.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[1024px] antialiased" data-stitch-vh="min-h-[1024px]===min-h-screen">
  <div class="min-h-[1024px] flex overflow-x-hidden" data-stitch-vh="min-h-[1024px]===min-h-screen">
    <aside id="admin-sidebar" class="w-[260px] shrink-0 bg-navy text-on-navy flex flex-col border-r border-gold/20 transition-all duration-200 sticky top-0 h-[1024px]" data-stitch-vh="h-[1024px]===h-screen">
      <div class="px-4 py-4 border-b border-on-navy/10 flex items-center gap-3">
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrDdLPcag8QuyqWnftJVtWoBiVEMlV93khwNyHzAu1CFpErEAO_pYpbxfqgFLotY7dxqEl291l_dvOW-AuXIOEoUllTKuW0nNGjmCe3YlWyg94NzinbF14afJIEraE1BTex-aA1m8NZFtUYcxFRsOHnroeprXesL2PG6P3ylpT1laXzhbHj1T6KXeN5N6SdXaVhmPQTpDeOruls32JXz_qfp53-7uktAYkeu0vuFaBTwf6o9j1h-LijFIVSHBw" alt="RR Enterprises" class="h-10 w-10 object-contain rounded bg-surface-card p-0.5 shrink-0">
        <div class="sb-text flex flex-col"><span class="font-headline text-xs font-bold tracking-wider text-gold uppercase">ADMIN PANEL</span><span class="text-[11px] text-on-navy/70">RR Enterprises</span></div>
      </div>
      <nav aria-label="Admin Navigation" class="flex-1 overflow-y-auto px-3 py-4 flex flex-col gap-3 text-xs">
        <div>
          <p class="sb-group-hdr px-2.5 mb-1 text-[10px] font-bold tracking-wider uppercase text-on-navy/50">Communications</p>
          <a href="../admin-dashboard-desktop/AdminDashboardDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">dashboard</span><span class="sb-text">Dashboard</span></a>
          <a href="../admin-email-desktop/AdminEmailDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">mail</span><span class="sb-text">Email Management</span></a>
          <a href="../admin-notify-me-desktop/AdminNotifyMeDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">notifications_active</span><span class="sb-text">Notify Me Requests</span></a>
        </div>
        <div>
          <p class="sb-group-hdr px-2.5 mb-1 text-[10px] font-bold tracking-wider uppercase text-on-navy/50">Security &amp; System</p>
          <a href="security.php" class="sb-item flex items-center gap-3 px-3 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold font-title font-bold"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">admin_panel_settings</span><span class="sb-text">Users &amp; Security</span></a>
          <a href="../admin-audit-logs-desktop/AdminAuditLogsDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">policy</span><span class="sb-text">Audit Logs</span></a>
          <a href="../admin-backup-desktop/AdminBackupDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">backup</span><span class="sb-text">Backup &amp; Restore</span></a>
          <a href="../admin-system-health-desktop/AdminSystemHealthDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">monitor_heart</span><span class="sb-text">System Health</span></a>
          <a href="../admin-error-logs-desktop/AdminErrorLogsDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">bug_report</span><span class="sb-text">Error Logs</span></a>
          <a href="../admin-settings-desktop/AdminSettingsDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">settings</span><span class="sb-text">Business Settings</span></a>
        </div>
      </nav>
      <div class="p-3 border-t border-on-navy/10 flex flex-col gap-1 text-xs">
        <a href="../homepage-desktop/HomepageDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px] text-gold" aria-hidden="true">storefront</span><span class="sb-text">View Store</span></a>
        <a href="../admin-login-desktop/AdminLoginDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg bg-error text-on-error font-semibold"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">logout</span><span class="sb-text">Logout</span></a>
      </div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0">
      <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant px-6 py-3 flex items-center justify-between gap-4 shadow-sm">
        <div class="flex items-center gap-3">
          <button type="button" id="sidebar-toggle" aria-label="Toggle sidebar" class="w-11 h-11 rounded-lg border border-outline-variant hover:bg-surface inline-flex items-center justify-center text-navy"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">menu_open</span></button>
          <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs text-on-surface-variant">
            <a href="../admin-dashboard-desktop/AdminDashboardDesktop.html" class="hover:text-navy">Admin</a>
            <span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span>
            <span class="font-semibold text-navy" aria-current="page">Admin Users &amp; Security</span>
          </nav>
          <span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark text-[11px] font-bold">Demo data</span>
          <span class="px-2.5 py-1 rounded-full bg-error-soft text-error-dark text-[11px] font-semibold">RBAC: Owner / Super Admin</span>
        </div>
        <button type="button" data-scview="create" class="scv-btn min-h-[44px] px-4 rounded-lg bg-gold text-on-gold text-xs font-bold">+ Invite Admin User</button>
      </header>

      <div class="bg-surface-card border-b border-outline-variant px-6 py-2.5 flex flex-wrap items-center justify-between gap-3 text-xs">
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">Section:</span>
          <button type="button" data-scview="users" class="scv-btn min-h-8 px-3 rounded-lg bg-navy text-on-navy font-semibold">Users (6)</button>
          <button type="button" data-scview="roles" class="scv-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Roles &amp; Permissions</button>
          <button type="button" data-scview="sessions" class="scv-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Sessions (4)</button>
          <button type="button" data-scview="history" class="scv-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Login History</button>
          <button type="button" data-scview="failed" class="scv-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Failed Attempts (3)</button>
          <button type="button" data-scview="create" class="scv-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Add / Edit User</button>
        </div>
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">State:</span>
          <button type="button" data-scstate="normal" class="scs-btn min-h-8 px-2.5 rounded-lg bg-gold text-on-gold font-bold">Active</button>
          <button type="button" data-scstate="loading" class="scs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Loading</button>
          <button type="button" data-scstate="empty" class="scs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Empty</button>
          <button type="button" data-scstate="success" class="scs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Success</button>
          <button type="button" data-scstate="error" class="scs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Error</button>
          <button type="button" data-scstate="denied" class="scs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Access Denied</button>
          <button type="button" data-scstate="expired" class="scs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Session Expired</button>
        </div>
      </div>

      <section id="sc-state-box" class="hidden p-6">
        <div id="scs-loading" class="hidden h-56 bg-surface-card border border-outline-variant rounded-xl animate-pulse"></div>
        <div id="scs-empty" class="hidden bg-surface-card border border-outline-variant rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-1">No Security Records Match</strong><button type="button" class="sc-reset mt-2 min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Reset Filters</button></div>
        <div id="scs-success" class="hidden bg-success-soft border border-success/30 rounded-xl p-4 flex items-center justify-between text-xs text-success"><span class="font-semibold">Security policy / user permissions updated and logged.</span><button type="button" class="sc-reset underline font-bold">Dismiss</button></div>
        <div id="scs-error" class="hidden bg-error-soft border border-error/30 rounded-xl p-4 flex items-center justify-between text-xs text-error-dark"><span class="font-semibold">Cannot revoke Owner role from primary account.</span><button type="button" class="sc-reset underline font-bold">Dismiss</button></div>
        <div id="scs-denied" class="hidden bg-surface-card border border-error/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-1">Access Denied</strong>Owner / Security Admin clearance required.</div>
        <div id="scs-expired" class="hidden bg-surface-card border border-warning/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-2">Session Expired</strong><a href="../admin-login-desktop/AdminLoginDesktop.html" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold inline-flex items-center">Sign In Again</a></div>
      </section>

      <main id="sc-main" class="p-6 flex flex-col gap-5 text-xs">
        <!-- Users -->
        <section id="scview-users" class="scv-panel flex flex-col gap-4">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-3 flex-1">
              <div class="relative min-w-[260px] flex-1 max-w-sm">
                <span class="material-symbols-outlined text-[18px] text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2" aria-hidden="true">search</span>
                <input type="search" placeholder="Search admin name or masked email..." aria-label="Search users" class="w-full min-h-[44px] pl-9 pr-3 rounded-lg border border-outline-variant text-xs">
              </div>
              <select aria-label="Filter by role" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-xs"><option>All Roles</option><option>Owner</option><option>Catalog Manager</option><option>Support Lead</option></select>
            </div>
            <span class="text-on-surface-variant">6-digit OTP + 15m lockout enforced</span>
          </div>

          <div class="bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-navy text-on-navy">
                  <th class="bg-navy px-4 py-3 font-semibold">Admin User</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Role</th>
                  <th class="bg-navy px-4 py-3 font-semibold">2FA / OTP</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Status</th>
                  <th class="bg-navy px-4 py-3 font-semibold text-right">Actions</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline-variant">
                <tr class="hover:bg-surface">
                  <td class="px-4 py-3"><strong class="text-navy block">R*** Verma</strong><span class="text-on-surface-variant">r***@rrenterprises.in</span></td>
                  <td class="px-4 py-3 font-semibold text-navy">Owner (Full Access)</td>
                  <td class="px-4 py-3">Email 6-Digit OTP</td>
                  <td class="px-4 py-3"><span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full bg-success-soft text-success font-semibold">Active</span></td>
                  <td class="px-4 py-3 text-right space-x-2 font-semibold"><button type="button" class="sc-go-edit text-info-dark underline">Edit</button></td>
                </tr>
                <tr class="hover:bg-surface">
                  <td class="px-4 py-3"><strong class="text-navy block">M*** Nair</strong><span class="text-on-surface-variant">m***@rrenterprises.in</span></td>
                  <td class="px-4 py-3 font-semibold text-navy">Catalog &amp; Inventory</td>
                  <td class="px-4 py-3">Email 6-Digit OTP</td>
                  <td class="px-4 py-3"><span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full bg-success-soft text-success font-semibold">Active</span></td>
                  <td class="px-4 py-3 text-right space-x-2 font-semibold">
                    <button type="button" class="sc-go-edit text-info-dark underline">Edit</button>
                    <button type="button" data-scconfirm="Suspend admin user M*** Nair?" class="sc-confirm-trigger text-error-dark underline">Suspend</button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>

        <!-- Roles & Permission Editor -->
        <section id="scview-roles" class="scv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-6 flex flex-col gap-4">
          <div class="flex items-center justify-between border-b border-outline-variant pb-3">
            <div><h2 class="font-headline text-base font-bold text-navy">Role &amp; Permission Matrix</h2><p class="text-on-surface-variant">Configure module-level read/write/export access</p></div>
            <button type="button" class="sc-save-btn min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Save Permissions</button>
          </div>
          <table class="w-full text-left border-collapse">
            <thead><tr class="bg-navy text-on-navy"><th class="bg-navy px-4 py-2.5">Module</th><th class="bg-navy px-4 py-2.5">Owner</th><th class="bg-navy px-4 py-2.5">Catalog Manager</th><th class="bg-navy px-4 py-2.5">Support Lead</th></tr></thead>
            <tbody class="divide-y divide-outline-variant">
              <tr><td class="px-4 py-3 font-semibold text-navy">Orders &amp; Refunds</td><td class="px-4 py-3"><input type="checkbox" checked disabled> Full</td><td class="px-4 py-3"><input type="checkbox" checked> View Only</td><td class="px-4 py-3"><input type="checkbox" checked> Edit</td></tr>
              <tr><td class="px-4 py-3 font-semibold text-navy">Backup &amp; Restore</td><td class="px-4 py-3"><input type="checkbox" checked disabled> Owner Only</td><td class="px-4 py-3"><input type="checkbox"> Denied</td><td class="px-4 py-3"><input type="checkbox"> Denied</td></tr>
              <tr><td class="px-4 py-3 font-semibold text-navy">Support &amp; Enquiries</td><td class="px-4 py-3"><input type="checkbox" checked disabled> Full</td><td class="px-4 py-3"><input type="checkbox"> Denied</td><td class="px-4 py-3"><input type="checkbox" checked> Full</td></tr>
            </tbody>
          </table>
        </section>

        <!-- Active Sessions -->
        <section id="scview-sessions" class="scv-panel hidden bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm">
          <table class="w-full text-left border-collapse">
            <thead><tr class="bg-navy text-on-navy"><th class="bg-navy px-4 py-3">Admin</th><th class="bg-navy px-4 py-3">Device &amp; Browser</th><th class="bg-navy px-4 py-3">Masked IP</th><th class="bg-navy px-4 py-3">Last Active</th><th class="bg-navy px-4 py-3 text-right">Action</th></tr></thead>
            <tbody class="divide-y divide-outline-variant">
              <tr><td class="px-4 py-3 font-semibold text-navy">R*** Verma</td><td class="px-4 py-3">Chrome 131 • Windows 11</td><td class="px-4 py-3">103.42.***.19</td><td class="px-4 py-3">Current Session</td><td class="px-4 py-3 text-right text-success font-semibold">Active</td></tr>
              <tr><td class="px-4 py-3 font-semibold text-navy">M*** Nair</td><td class="px-4 py-3">Safari • iPhone</td><td class="px-4 py-3">122.172.***.88</td><td class="px-4 py-3">14 mins ago</td><td class="px-4 py-3 text-right"><button type="button" data-scconfirm="Force sign out M*** Nair&#39;s mobile session?" class="sc-confirm-trigger text-error-dark font-semibold underline">Revoke</button></td></tr>
            </tbody>
          </table>
        </section>

        <!-- Login History -->
        <section id="scview-history" class="scv-panel hidden bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm">
          <table class="w-full text-left border-collapse">
            <thead><tr class="bg-navy text-on-navy"><th class="bg-navy px-4 py-3">Timestamp</th><th class="bg-navy px-4 py-3">User</th><th class="bg-navy px-4 py-3">Method</th><th class="bg-navy px-4 py-3">Masked IP</th><th class="bg-navy px-4 py-3">Result</th></tr></thead>
            <tbody class="divide-y divide-outline-variant">
              <tr><td class="px-4 py-3">06 Dec 2026, 00:40 IST</td><td class="px-4 py-3 font-semibold text-navy">R*** Verma</td><td class="px-4 py-3">Password + 6-Digit OTP</td><td class="px-4 py-3">103.42.***.19</td><td class="px-4 py-3"><span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full bg-success-soft text-success font-semibold">Success</span></td></tr>
            </tbody>
          </table>
        </section>

        <!-- Failed Attempts -->
        <section id="scview-failed" class="scv-panel hidden bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm">
          <table class="w-full text-left border-collapse">
            <thead><tr class="bg-navy text-on-navy"><th class="bg-navy px-4 py-3">Timestamp</th><th class="bg-navy px-4 py-3">Target Email</th><th class="bg-navy px-4 py-3">Masked IP</th><th class="bg-navy px-4 py-3">Reason</th><th class="bg-navy px-4 py-3 text-right">Action</th></tr></thead>
            <tbody class="divide-y divide-outline-variant">
              <tr><td class="px-4 py-3">05 Dec 2026, 23:12 IST</td><td class="px-4 py-3">a***@rrenterprises.in</td><td class="px-4 py-3">185.220.***.41</td><td class="px-4 py-3"><span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full bg-error-soft text-error-dark font-semibold">3/3 Wrong OTP (Locked 15m)</span></td><td class="px-4 py-3 text-right"><button type="button" data-scconfirm="Block IP 185.220.***.41?" class="sc-confirm-trigger text-error-dark font-semibold underline">Block IP</button></td></tr>
            </tbody>
          </table>
        </section>

        <!-- Add / Edit User -->
        <section id="scview-create" class="scv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-6 max-w-2xl flex flex-col gap-4">
          <h2 class="font-headline text-base font-bold text-navy">Invite / Edit Admin User</h2>
          <div class="grid grid-cols-2 gap-4">
            <div><label class="block font-semibold text-navy mb-1">Full Name</label><input type="text" value="M*** Nair" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
            <div><label class="block font-semibold text-navy mb-1">Work Email</label><input type="email" value="m***@rrenterprises.in" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
            <div><label class="block font-semibold text-navy mb-1">Assigned Role</label><select class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"><option>Catalog &amp; Inventory</option><option>Support Lead</option><option>Super Admin</option></select></div>
            <div><label class="block font-semibold text-navy mb-1">OTP Policy</label><input type="text" value="Mandatory 6-Digit Email OTP" disabled class="w-full min-h-[44px] rounded-lg border border-outline-variant bg-surface px-3"></div>
          </div>
          <div class="flex justify-end gap-2">
            <button type="button" class="sc-reset min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy font-semibold">Cancel</button>
            <button type="button" class="sc-save-btn min-h-[44px] px-5 rounded-lg bg-gold text-on-gold font-bold">Save User</button>
          </div>
        </section>
      </main>
    </div>
  </div>

  <div id="sc-confirm-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="Confirm Security Action">
    <div class="fixed inset-0 bg-navy/60" id="sc-confirm-backdrop"></div>
    <div class="relative bg-surface-card border border-outline-variant rounded-xl max-w-md w-full p-5 shadow-xl flex flex-col gap-3 text-xs">
      <strong class="text-navy text-base">Confirm Security Action</strong>
      <p id="sc-confirm-msg" class="text-on-surface-variant"></p>
      <div class="flex justify-end gap-2 pt-2">
        <button type="button" id="sc-confirm-cancel" class="min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy font-semibold">Cancel</button>
        <button type="button" id="sc-confirm-ok" class="min-h-[44px] px-4 rounded-lg bg-error text-on-error font-bold">Confirm</button>
      </div>
    </div>
  </div>

  <script>
    (function () {
      const sb = document.getElementById('admin-sidebar');
      document.getElementById('sidebar-toggle').addEventListener('click', () => sb.classList.toggle('is-collapsed'));
      const views = document.querySelectorAll('.scv-panel'), btns = document.querySelectorAll('.scv-btn');
      function showView(v) {
        views.forEach(p => p.classList.toggle('hidden', p.id !== 'scview-' + v));
        btns.forEach(b => { const on = b.dataset.scview === v; b.classList.toggle('bg-navy', on); b.classList.toggle('text-on-navy', on); b.classList.toggle('bg-surface', !on); b.classList.toggle('text-navy', !on); });
      }
      btns.forEach(b => b.addEventListener('click', () => showView(b.dataset.scview)));
      document.querySelectorAll('.sc-go-edit').forEach(b => b.addEventListener('click', () => showView('create')));
      const main = document.getElementById('sc-main'), box = document.getElementById('sc-state-box'), sBtns = document.querySelectorAll('.scs-btn');
      function setState(st) {
        sBtns.forEach(b => { const on = b.dataset.scstate === st; b.classList.toggle('bg-gold', on); b.classList.toggle('text-on-gold', on); b.classList.toggle('bg-surface', !on); b.classList.toggle('text-navy', !on); });
        ['loading','empty','success','error','denied','expired'].forEach(k => document.getElementById('scs-' + k).classList.add('hidden'));
        if (st === 'normal') { box.classList.add('hidden'); main.classList.remove('hidden'); }
        else { box.classList.remove('hidden'); document.getElementById('scs-' + st).classList.remove('hidden'); main.classList.toggle('hidden', st !== 'success' && st !== 'error'); }
      }
      sBtns.forEach(b => b.addEventListener('click', () => setState(b.dataset.scstate)));
      document.querySelectorAll('.sc-reset').forEach(b => b.addEventListener('click', () => { setState('normal'); showView('users'); }));
      document.querySelectorAll('.sc-save-btn').forEach(b => b.addEventListener('click', () => { setState('success'); showView('users'); }));
      const modal = document.getElementById('sc-confirm-modal'), msg = document.getElementById('sc-confirm-msg');
      document.querySelectorAll('.sc-confirm-trigger').forEach(b => b.addEventListener('click', () => { msg.textContent = b.dataset.scconfirm; modal.classList.remove('hidden'); }));
      document.getElementById('sc-confirm-cancel').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('sc-confirm-backdrop').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('sc-confirm-ok').addEventListener('click', () => { modal.classList.add('hidden'); setState('success'); });
    })();
  </script>


</body></html><?php } ?>