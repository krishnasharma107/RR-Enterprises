<?php require_once __DIR__ . '/../includes/device.php'; ?>
<?php if (rr_is_mobile()) { ?>
<?php $pageTitle = 'Audit Logs — RR Enterprises Admin'; ?>
<?php include __DIR__ . '/../includes/admin/head-mobile-1.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-20 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">
    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm px-3 py-2 flex items-center justify-between gap-2">
      <div class="flex items-center gap-2 min-w-0">
        <button type="button" id="mal-drawer-open" aria-label="Open menu" class="w-11 h-11 rounded-lg text-navy inline-flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">menu</span></button>
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrDdLPcag8QuyqWnftJVtWoBiVEMlV93khwNyHzAu1CFpErEAO_pYpbxfqgFLotY7dxqEl291l_dvOW-AuXIOEoUllTKuW0nNGjmCe3YlWyg94NzinbF14afJIEraE1BTex-aA1m8NZFtUYcxFRsOHnroeprXesL2PG6P3ylpT1laXzhbHj1T6KXeN5N6SdXaVhmPQTpDeOruls32JXz_qfp53-7uktAYkeu0vuFaBTwf6o9j1h-LijFIVSHBw" alt="RR Enterprises" class="h-8 w-8 rounded object-contain shrink-0">
        <span class="font-headline text-xs font-bold text-navy uppercase truncate">Audit Logs</span>
      </div>
      <div class="flex items-center gap-1.5 shrink-0">
        <span class="px-2 py-0.5 rounded-full bg-gold-soft text-gold-dark text-[10px] font-bold">Demo data</span>
        <button type="button" data-malconfirm="Verify SHA-256 chain integrity?" class="mal-confirm-trigger min-h-[44px] px-3 rounded-lg bg-gold text-on-gold text-xs font-bold">Verify</button>
      </div>
    </header>

    <div id="mal-drawer" class="hidden fixed inset-0 z-50" role="dialog" aria-modal="true" aria-label="Admin Navigation Drawer">
      <div id="mal-drawer-backdrop" class="fixed inset-0 bg-navy/60"></div>
      <nav class="relative w-72 max-w-[85vw] h-full bg-navy text-on-navy p-4 flex flex-col gap-2 overflow-y-auto">
        <div class="flex items-center justify-between border-b border-on-navy/15 pb-3"><span class="font-headline text-xs font-bold text-gold uppercase">Admin Panel</span><button type="button" id="mal-drawer-close" aria-label="Close menu" class="w-11 h-11 rounded-lg text-on-navy inline-flex items-center justify-center"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">close</span></button></div>
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Dashboard</a>
        <a href="../admin-email-mobile/AdminEmailMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Email Management</a>
        <a href="../admin-notify-me-mobile/AdminNotifyMeMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Notify Me Requests</a>
        <a href="../admin-users-mobile/AdminUsersMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Users &amp; Security</a>
        <a href="audit_logs.php" class="min-h-[44px] px-3 rounded-lg bg-gold text-on-gold font-bold flex items-center text-xs">Audit Logs</a>
        <a href="../admin-backup-mobile/AdminBackupMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Backup &amp; Restore</a>
        <a href="../admin-system-health-mobile/AdminSystemHealthMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">System Health</a>
        <a href="../admin-error-logs-mobile/AdminErrorLogsMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Error Logs</a>
        <a href="../admin-settings-mobile/AdminSettingsMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Business Settings</a>
        <a href="../admin-login-mobile/AdminLoginMobile.html" class="mt-auto min-h-[44px] px-3 rounded-lg bg-error text-on-error font-bold flex items-center text-xs">Logout</a>
      </nav>
    </div>

    <div class="px-3 pt-2 flex items-center justify-between gap-2 text-[11px]">
      <span class="px-2 py-0.5 rounded bg-error-soft text-error-dark font-semibold">RBAC: Owner / Auditor</span>
      <span class="text-on-surface-variant">Append-only</span>
    </div>

    <section class="px-3 pt-2 flex items-center gap-1.5 overflow-x-auto text-[11px]">
      <button type="button" data-malview="list" class="malv-btn min-h-[44px] px-3 rounded-full bg-navy text-on-navy font-semibold whitespace-nowrap">Audit Trail (1,420)</button>
      <button type="button" data-malview="detail" class="malv-btn min-h-[44px] px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Payload Diff</button>
    </section>

    <section class="px-3 pt-2 flex items-center gap-1.5 overflow-x-auto text-[11px]">
      <button type="button" data-malstate="normal" class="mals-btn min-h-9 px-2.5 rounded-lg bg-gold text-on-gold font-bold whitespace-nowrap">Active</button>
      <button type="button" data-malstate="loading" class="mals-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Loading</button>
      <button type="button" data-malstate="empty" class="mals-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Empty</button>
      <button type="button" data-malstate="success" class="mals-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Success</button>
      <button type="button" data-malstate="error" class="mals-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Error</button>
      <button type="button" data-malstate="denied" class="mals-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Denied</button>
      <button type="button" data-malstate="expired" class="mals-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Expired</button>
    </section>

    <section id="mal-state-box" class="hidden px-3 pt-3 text-xs">
      <div id="mals-loading" class="hidden h-40 bg-surface-card border border-outline-variant rounded-xl animate-pulse"></div>
      <div id="mals-empty" class="hidden bg-surface-card border border-outline-variant rounded-xl p-6 text-center"><strong class="text-navy block mb-1">No Audit Entries</strong><button type="button" class="mal-reset mt-2 min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Reset</button></div>
      <div id="mals-success" class="hidden bg-success-soft border border-success/30 rounded-xl p-3 flex items-center justify-between text-success font-semibold"><span>SHA-256 verification passed.</span><button type="button" class="mal-reset underline">Dismiss</button></div>
      <div id="mals-error" class="hidden bg-error-soft border border-error/30 rounded-xl p-3 flex items-center justify-between text-error-dark font-semibold"><span>Export exceeds 90-day window.</span><button type="button" class="mal-reset underline">Dismiss</button></div>
      <div id="mals-denied" class="hidden bg-surface-card border border-error/40 rounded-xl p-6 text-center"><strong class="text-navy block mb-1">Access Denied</strong>Owner/Auditor clearance required.</div>
      <div id="mals-expired" class="hidden bg-surface-card border border-warning/40 rounded-xl p-6 text-center"><strong class="text-navy block mb-2">Session Expired</strong><a href="../admin-login-mobile/AdminLoginMobile.html" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold inline-flex items-center">Sign In Again</a></div>
    </section>

    <main id="mal-main" class="p-3 flex flex-col gap-3 text-xs">
      <section id="malview-list" class="malv-panel flex flex-col gap-3">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-2">
          <input type="search" placeholder="Search actor or event..." aria-label="Search audit logs" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3 text-xs">
        </div>

        <article class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex flex-col gap-2">
          <div class="flex justify-between items-start gap-2">
            <div><strong class="text-navy block">#AUD-9904 • Payment Config</strong><span class="text-on-surface-variant">R*** Verma • 103.42.***.19</span></div>
            <span class="inline-flex items-center whitespace-nowrap px-2 py-0.5 rounded bg-error-soft text-error-dark font-semibold">Critical</span>
          </div>
          <p class="text-on-surface">Updated Razorpay Webhook Secret &amp; COD Fee (₹49).</p>
          <div class="flex justify-between items-center pt-2 border-t border-outline-variant">
            <span class="text-on-surface-variant">06 Dec, 00:51 IST</span>
            <button type="button" class="mal-go-detail text-navy font-semibold underline">View Diff</button>
          </div>
        </article>

        <div class="flex items-center justify-between bg-surface-card border border-outline-variant rounded-xl px-3 py-2">
          <span class="text-on-surface-variant">Page 1 of 473</span>
          <div class="flex gap-1.5">
            <button type="button" class="min-h-[44px] px-3 rounded-lg border border-outline-variant text-on-surface-variant" disabled>Prev</button>
            <button type="button" class="min-h-[44px] px-3 rounded-lg bg-navy text-on-navy font-bold">Next</button>
          </div>
        </div>
      </section>

      <section id="malview-detail" class="malv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3">
        <strong class="text-navy text-sm">#AUD-9904 • SHA-256: 8f4c...b91a</strong>
        <div class="p-3 rounded-lg bg-error-soft/50 border border-error/20"><strong class="text-error-dark block">Before:</strong>cod_fee_inr: 39</div>
        <div class="p-3 rounded-lg bg-success-soft border border-success/20"><strong class="text-success block">After:</strong>cod_fee_inr: 49</div>
      </section>
    </main>

    <nav aria-label="Admin Mobile Navigation" style="padding-bottom: env(safe-area-inset-bottom, 0px);" class="fixed bottom-0 inset-x-0 z-40 bg-navy text-on-navy border-t border-gold/40 shadow-lg">
      <div class="grid grid-cols-5">
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">dashboard</span><span class="text-[11px]">Dashboard</span></a>
        <a href="../admin-orders-mobile/AdminOrdersMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">shopping_bag</span><span class="text-[11px]">Orders</span></a>
        <a href="../admin-products-mobile/AdminProductsMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">inventory_2</span><span class="text-[11px]">Products</span></a>
        <a href="../admin-notifications-mobile/AdminNotificationsMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">notifications</span><span class="text-[11px]">Alerts</span></a>
        <button type="button" id="mal-bottom-more" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-gold font-bold"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">menu</span><span class="text-[11px]">More</span></button>
      </div>
    </nav>
  </div>

  <div id="mal-confirm-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="Confirm Action">
    <div class="fixed inset-0 bg-navy/60" id="mal-confirm-backdrop"></div>
    <div class="relative bg-surface-card border border-outline-variant rounded-xl w-full max-w-sm p-4 flex flex-col gap-3 text-xs">
      <strong class="text-navy text-sm">Confirm Integrity Check</strong>
      <p id="mal-confirm-msg" class="text-on-surface-variant"></p>
      <div class="flex justify-end gap-2">
        <button type="button" id="mal-confirm-cancel" class="min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy font-semibold">Cancel</button>
        <button type="button" id="mal-confirm-ok" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Verify</button>
      </div>
    </div>
  </div>

  <script>
    (function () {
      const dr = document.getElementById('mal-drawer');
      document.getElementById('mal-drawer-open').addEventListener('click', () => dr.classList.remove('hidden'));
      document.getElementById('mal-bottom-more').addEventListener('click', () => dr.classList.remove('hidden'));
      document.getElementById('mal-drawer-close').addEventListener('click', () => dr.classList.add('hidden'));
      document.getElementById('mal-drawer-backdrop').addEventListener('click', () => dr.classList.add('hidden'));
      const views = document.querySelectorAll('.malv-panel'), btns = document.querySelectorAll('.malv-btn');
      function showView(v) {
        views.forEach(p => p.classList.toggle('hidden', p.id !== 'malview-' + v));
        btns.forEach(x => { const on = x.dataset.malview === v; x.classList.toggle('bg-navy', on); x.classList.toggle('text-on-navy', on); x.classList.toggle('bg-surface-card', !on); x.classList.toggle('text-navy', !on); });
      }
      btns.forEach(b => b.addEventListener('click', () => showView(b.dataset.malview)));
      document.querySelectorAll('.mal-go-detail').forEach(b => b.addEventListener('click', () => showView('detail')));
      const main = document.getElementById('mal-main'), box = document.getElementById('mal-state-box'), sBtns = document.querySelectorAll('.mals-btn');
      function setState(st) {
        sBtns.forEach(b => { const on = b.dataset.malstate === st; b.classList.toggle('bg-gold', on); b.classList.toggle('text-on-gold', on); b.classList.toggle('bg-surface-card', !on); b.classList.toggle('text-navy', !on); });
        ['loading','empty','success','error','denied','expired'].forEach(k => document.getElementById('mals-' + k).classList.add('hidden'));
        if (st === 'normal') { box.classList.add('hidden'); main.classList.remove('hidden'); }
        else { box.classList.remove('hidden'); document.getElementById('mals-' + st).classList.remove('hidden'); main.classList.toggle('hidden', st !== 'success' && st !== 'error'); }
      }
      sBtns.forEach(b => b.addEventListener('click', () => setState(b.dataset.malstate)));
      document.querySelectorAll('.mal-reset').forEach(b => b.addEventListener('click', () => { setState('normal'); showView('list'); }));
      const modal = document.getElementById('mal-confirm-modal'), msg = document.getElementById('mal-confirm-msg');
      document.querySelectorAll('.mal-confirm-trigger').forEach(b => b.addEventListener('click', () => { msg.textContent = b.dataset.malconfirm; modal.classList.remove('hidden'); }));
      document.getElementById('mal-confirm-cancel').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('mal-confirm-backdrop').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('mal-confirm-ok').addEventListener('click', () => { modal.classList.add('hidden'); setState('success'); });
    })();
  </script>


</body></html><?php } else { ?>
<?php $pageTitle = 'Audit Logs — RR Enterprises Admin'; ?>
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
          <a href="../admin-users-desktop/AdminUsersDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">admin_panel_settings</span><span class="sb-text">Users &amp; Security</span></a>
          <a href="audit_logs.php" class="sb-item flex items-center gap-3 px-3 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold font-title font-bold"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">policy</span><span class="sb-text">Audit Logs</span></a>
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
            <span class="font-semibold text-navy" aria-current="page">Immutable Audit Logs</span>
          </nav>
          <span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark text-[11px] font-bold">Demo data</span>
          <span class="px-2.5 py-1 rounded-full bg-error-soft text-error-dark text-[11px] font-semibold">RBAC: Owner / Auditor (Read-Only)</span>
        </div>
        <button type="button" data-alconfirm="Verify SHA-256 chain integrity across 1,420 audit entries?" class="al-confirm-trigger min-h-[44px] px-4 rounded-lg bg-gold text-on-gold text-xs font-bold">Verify Chain Integrity</button>
      </header>

      <div class="bg-surface-card border-b border-outline-variant px-6 py-2.5 flex flex-wrap items-center justify-between gap-3 text-xs">
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">View:</span>
          <button type="button" data-alview="list" class="alv-btn min-h-8 px-3 rounded-lg bg-navy text-on-navy font-semibold">Audit Trail (1,420)</button>
          <button type="button" data-alview="detail" class="alv-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Payload Diff</button>
        </div>
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">State:</span>
          <button type="button" data-alstate="normal" class="als-btn min-h-8 px-2.5 rounded-lg bg-gold text-on-gold font-bold">Active</button>
          <button type="button" data-alstate="loading" class="als-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Loading</button>
          <button type="button" data-alstate="empty" class="als-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Empty</button>
          <button type="button" data-alstate="success" class="als-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Success</button>
          <button type="button" data-alstate="error" class="als-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Error</button>
          <button type="button" data-alstate="denied" class="als-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Access Denied</button>
          <button type="button" data-alstate="expired" class="als-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Session Expired</button>
        </div>
      </div>

      <section id="al-state-box" class="hidden p-6">
        <div id="als-loading" class="hidden h-56 bg-surface-card border border-outline-variant rounded-xl animate-pulse"></div>
        <div id="als-empty" class="hidden bg-surface-card border border-outline-variant rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-1">No Audit Entries Match</strong><button type="button" class="al-reset mt-2 min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Reset Filters</button></div>
        <div id="als-success" class="hidden bg-success-soft border border-success/30 rounded-xl p-4 flex items-center justify-between text-xs text-success"><span class="font-semibold">Audit chain SHA-256 verification passed (0 tampered records).</span><button type="button" class="al-reset underline font-bold">Dismiss</button></div>
        <div id="als-error" class="hidden bg-error-soft border border-error/30 rounded-xl p-4 flex items-center justify-between text-xs text-error-dark"><span class="font-semibold">Export range exceeds 90-day query window.</span><button type="button" class="al-reset underline font-bold">Dismiss</button></div>
        <div id="als-denied" class="hidden bg-surface-card border border-error/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-1">Access Denied</strong>Owner or Auditor clearance required.</div>
        <div id="als-expired" class="hidden bg-surface-card border border-warning/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-2">Session Expired</strong><a href="../admin-login-desktop/AdminLoginDesktop.html" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold inline-flex items-center">Sign In Again</a></div>
      </section>

      <main id="al-main" class="p-6 flex flex-col gap-5 text-xs">
        <section id="alview-list" class="alv-panel flex flex-col gap-4">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-3 flex-1">
              <div class="relative min-w-[260px] flex-1 max-w-sm">
                <span class="material-symbols-outlined text-[18px] text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2" aria-hidden="true">search</span>
                <input type="search" placeholder="Search actor, event, or masked IP..." aria-label="Search audit logs" class="w-full min-h-[44px] pl-9 pr-3 rounded-lg border border-outline-variant text-xs">
              </div>
              <select aria-label="Filter by severity" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-xs"><option>All Events</option><option>Role / Auth Changes</option><option>Payment / Refund</option><option>Backup / Restore</option></select>
            </div>
            <span class="text-on-surface-variant">Append-only • Deletion disabled</span>
          </div>

          <div class="bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-navy text-on-navy">
                  <th class="bg-navy px-4 py-3 font-semibold">Audit ID &amp; Timestamp</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Actor (Masked IP)</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Event</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Severity</th>
                  <th class="bg-navy px-4 py-3 font-semibold text-right">Details</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline-variant">
                <tr class="hover:bg-surface">
                  <td class="px-4 py-3"><strong class="text-navy block">#AUD-9904</strong><span class="text-on-surface-variant">06 Dec 2026, 00:51 IST</span></td>
                  <td class="px-4 py-3">R*** Verma (Owner) • 103.42.***.19</td>
                  <td class="px-4 py-3">Updated Razorpay Webhook Secret &amp; COD Fee (₹49)</td>
                  <td class="px-4 py-3"><span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full bg-error-soft text-error-dark font-semibold">Critical</span></td>
                  <td class="px-4 py-3 text-right"><button type="button" class="al-go-detail text-navy font-semibold underline">View Diff</button></td>
                </tr>
                <tr class="hover:bg-surface">
                  <td class="px-4 py-3"><strong class="text-navy block">#AUD-9903</strong><span class="text-on-surface-variant">05 Dec 2026, 21:18 IST</span></td>
                  <td class="px-4 py-3">R*** Verma (Owner) • 103.42.***.19</td>
                  <td class="px-4 py-3">Issued GST Credit Note #CN-108 for Order #RRE-48990</td>
                  <td class="px-4 py-3"><span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full bg-gold-soft text-gold-dark font-semibold">Financial</span></td>
                  <td class="px-4 py-3 text-right"><button type="button" class="al-go-detail text-navy font-semibold underline">View Diff</button></td>
                </tr>
              </tbody>
            </table>
          </div>

          <div class="flex items-center justify-between bg-surface-card border border-outline-variant rounded-xl px-4 py-3">
            <span class="text-on-surface-variant">Showing 1–2 of 1,420 audit entries</span>
            <div class="flex items-center gap-1.5">
              <button type="button" class="min-h-9 px-3 rounded-lg border border-outline-variant text-on-surface-variant" disabled>Prev</button>
              <button type="button" class="min-h-9 px-3 rounded-lg bg-navy text-on-navy font-bold">1</button>
              <button type="button" class="min-h-9 px-3 rounded-lg border border-outline-variant text-navy font-semibold">2</button>
              <button type="button" class="min-h-9 px-3 rounded-lg border border-outline-variant text-navy font-semibold">Next</button>
            </div>
          </div>
        </section>

        <section id="alview-detail" class="alv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-6 max-w-3xl flex flex-col gap-4">
          <strong class="text-navy text-base">Audit #AUD-9904 • SHA-256: 8f4c...b91a</strong>
          <div class="grid grid-cols-2 gap-4">
            <div class="p-4 rounded-xl bg-error-soft/50 border border-error/20"><strong class="text-error-dark block mb-1">Before</strong>cod_fee_inr: 39<br>webhook_secret: [REDACTED]</div>
            <div class="p-4 rounded-xl bg-success-soft border border-success/20"><strong class="text-success block mb-1">After</strong>cod_fee_inr: 49<br>webhook_secret: [REDACTED]</div>
          </div>
        </section>
      </main>
    </div>
  </div>

  <div id="al-confirm-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="Confirm Integrity Check">
    <div class="fixed inset-0 bg-navy/60" id="al-confirm-backdrop"></div>
    <div class="relative bg-surface-card border border-outline-variant rounded-xl max-w-md w-full p-5 shadow-xl flex flex-col gap-3 text-xs">
      <strong class="text-navy text-base">Confirm Integrity Check</strong>
      <p id="al-confirm-msg" class="text-on-surface-variant"></p>
      <div class="flex justify-end gap-2 pt-2">
        <button type="button" id="al-confirm-cancel" class="min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy font-semibold">Cancel</button>
        <button type="button" id="al-confirm-ok" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Verify</button>
      </div>
    </div>
  </div>

  <script>
    (function () {
      const sb = document.getElementById('admin-sidebar');
      document.getElementById('sidebar-toggle').addEventListener('click', () => sb.classList.toggle('is-collapsed'));
      const views = document.querySelectorAll('.alv-panel'), btns = document.querySelectorAll('.alv-btn');
      function showView(v) {
        views.forEach(p => p.classList.toggle('hidden', p.id !== 'alview-' + v));
        btns.forEach(b => { const on = b.dataset.alview === v; b.classList.toggle('bg-navy', on); b.classList.toggle('text-on-navy', on); b.classList.toggle('bg-surface', !on); b.classList.toggle('text-navy', !on); });
      }
      btns.forEach(b => b.addEventListener('click', () => showView(b.dataset.alview)));
      document.querySelectorAll('.al-go-detail').forEach(b => b.addEventListener('click', () => showView('detail')));
      const main = document.getElementById('al-main'), box = document.getElementById('al-state-box'), sBtns = document.querySelectorAll('.als-btn');
      function setState(st) {
        sBtns.forEach(b => { const on = b.dataset.alstate === st; b.classList.toggle('bg-gold', on); b.classList.toggle('text-on-gold', on); b.classList.toggle('bg-surface', !on); b.classList.toggle('text-navy', !on); });
        ['loading','empty','success','error','denied','expired'].forEach(k => document.getElementById('als-' + k).classList.add('hidden'));
        if (st === 'normal') { box.classList.add('hidden'); main.classList.remove('hidden'); }
        else { box.classList.remove('hidden'); document.getElementById('als-' + st).classList.remove('hidden'); main.classList.toggle('hidden', st !== 'success' && st !== 'error'); }
      }
      sBtns.forEach(b => b.addEventListener('click', () => setState(b.dataset.alstate)));
      document.querySelectorAll('.al-reset').forEach(b => b.addEventListener('click', () => { setState('normal'); showView('list'); }));
      const modal = document.getElementById('al-confirm-modal'), msg = document.getElementById('al-confirm-msg');
      document.querySelectorAll('.al-confirm-trigger').forEach(b => b.addEventListener('click', () => { msg.textContent = b.dataset.alconfirm; modal.classList.remove('hidden'); }));
      document.getElementById('al-confirm-cancel').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('al-confirm-backdrop').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('al-confirm-ok').addEventListener('click', () => { modal.classList.add('hidden'); setState('success'); });
    })();
  </script>


</body></html><?php } ?>