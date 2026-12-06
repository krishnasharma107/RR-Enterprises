<?php require_once __DIR__ . '/../includes/device.php'; ?>
<?php if (rr_is_mobile()) { ?>
<?php $pageTitle = 'Email Management — RR Enterprises Admin'; ?>
<?php include __DIR__ . '/../includes/admin/head-mobile-1.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-20 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">
    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm px-3 py-2 flex items-center justify-between gap-2">
      <div class="flex items-center gap-2 min-w-0">
        <button type="button" id="mem-drawer-open" aria-label="Open menu" class="w-11 h-11 rounded-lg text-navy inline-flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">menu</span></button>
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrDdLPcag8QuyqWnftJVtWoBiVEMlV93khwNyHzAu1CFpErEAO_pYpbxfqgFLotY7dxqEl291l_dvOW-AuXIOEoUllTKuW0nNGjmCe3YlWyg94NzinbF14afJIEraE1BTex-aA1m8NZFtUYcxFRsOHnroeprXesL2PG6P3ylpT1laXzhbHj1T6KXeN5N6SdXaVhmPQTpDeOruls32JXz_qfp53-7uktAYkeu0vuFaBTwf6o9j1h-LijFIVSHBw" alt="RR Enterprises" class="h-8 w-8 rounded object-contain shrink-0">
        <span class="font-headline text-xs font-bold text-navy uppercase truncate">Emails</span>
      </div>
      <div class="flex items-center gap-1.5 shrink-0">
        <span class="px-2 py-0.5 rounded-full bg-gold-soft text-gold-dark text-[10px] font-bold">Demo data</span>
        <button type="button" data-memview="create" class="memv-btn min-h-[44px] px-3 rounded-lg bg-gold text-on-gold text-xs font-bold">+ New</button>
      </div>
    </header>

    <div id="mem-drawer" class="hidden fixed inset-0 z-50" role="dialog" aria-modal="true" aria-label="Admin Navigation Drawer">
      <div id="mem-drawer-backdrop" class="fixed inset-0 bg-navy/60"></div>
      <nav class="relative w-72 max-w-[85vw] h-full bg-navy text-on-navy p-4 flex flex-col gap-2 overflow-y-auto">
        <div class="flex items-center justify-between border-b border-on-navy/15 pb-3"><span class="font-headline text-xs font-bold text-gold uppercase">Admin Panel</span><button type="button" id="mem-drawer-close" aria-label="Close menu" class="w-11 h-11 rounded-lg text-on-navy inline-flex items-center justify-center"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">close</span></button></div>
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Dashboard</a>
        <a href="emails.php" class="min-h-[44px] px-3 rounded-lg bg-gold text-on-gold font-bold flex items-center text-xs">Email Management</a>
        <a href="../admin-notify-me-mobile/AdminNotifyMeMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Notify Me Requests</a>
        <a href="../admin-users-mobile/AdminUsersMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Users &amp; Security</a>
        <a href="../admin-audit-logs-mobile/AdminAuditLogsMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Audit Logs</a>
        <a href="../admin-backup-mobile/AdminBackupMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Backup &amp; Restore</a>
        <a href="../admin-system-health-mobile/AdminSystemHealthMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">System Health</a>
        <a href="../admin-error-logs-mobile/AdminErrorLogsMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Error Logs</a>
        <a href="../admin-settings-mobile/AdminSettingsMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Business Settings</a>
        <a href="../admin-login-mobile/AdminLoginMobile.html" class="mt-auto min-h-[44px] px-3 rounded-lg bg-error text-on-error font-bold flex items-center text-xs">Logout</a>
      </nav>
    </div>

    <div class="px-3 pt-2 flex items-center justify-between gap-2 text-[11px]">
      <span class="px-2 py-0.5 rounded bg-info-soft text-info-dark font-semibold">RBAC: Comms</span>
      <span class="text-on-surface-variant">SMTP TLS Verified</span>
    </div>

    <section class="px-3 pt-2 flex items-center gap-1.5 overflow-x-auto text-[11px]">
      <button type="button" data-memview="list" class="memv-btn min-h-[44px] px-3 rounded-full bg-navy text-on-navy font-semibold whitespace-nowrap">Templates (14)</button>
      <button type="button" data-memview="detail" class="memv-btn min-h-[44px] px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Log Detail</button>
      <button type="button" data-memview="create" class="memv-btn min-h-[44px] px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Edit / Test</button>
    </section>

    <section class="px-3 pt-2 flex items-center gap-1.5 overflow-x-auto text-[11px]">
      <button type="button" data-memstate="normal" class="mems-btn min-h-9 px-2.5 rounded-lg bg-gold text-on-gold font-bold whitespace-nowrap">Active</button>
      <button type="button" data-memstate="loading" class="mems-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Loading</button>
      <button type="button" data-memstate="empty" class="mems-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Empty</button>
      <button type="button" data-memstate="success" class="mems-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Success</button>
      <button type="button" data-memstate="error" class="mems-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Error</button>
      <button type="button" data-memstate="denied" class="mems-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Denied</button>
      <button type="button" data-memstate="expired" class="mems-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Expired</button>
    </section>

    <section id="mem-state-box" class="hidden px-3 pt-3 text-xs">
      <div id="mems-loading" class="hidden h-40 bg-surface-card border border-outline-variant rounded-xl animate-pulse"></div>
      <div id="mems-empty" class="hidden bg-surface-card border border-outline-variant rounded-xl p-6 text-center"><strong class="text-navy block mb-1">No Templates Found</strong><button type="button" class="mem-reset mt-2 min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Reset</button></div>
      <div id="mems-success" class="hidden bg-success-soft border border-success/30 rounded-xl p-3 flex items-center justify-between text-success font-semibold"><span>Template saved &amp; test sent.</span><button type="button" class="mem-reset underline">Dismiss</button></div>
      <div id="mems-error" class="hidden bg-error-soft border border-error/30 rounded-xl p-3 flex items-center justify-between text-error-dark font-semibold"><span>SMTP relay error.</span><button type="button" class="mem-reset underline">Dismiss</button></div>
      <div id="mems-denied" class="hidden bg-surface-card border border-error/40 rounded-xl p-6 text-center"><strong class="text-navy block mb-1">Access Denied</strong>SMTP permission required.</div>
      <div id="mems-expired" class="hidden bg-surface-card border border-warning/40 rounded-xl p-6 text-center"><strong class="text-navy block mb-2">Session Expired</strong><a href="../admin-login-mobile/AdminLoginMobile.html" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold inline-flex items-center">Sign In Again</a></div>
    </section>

    <main id="mem-main" class="p-3 flex flex-col gap-3 text-xs">
      <section id="memview-list" class="memv-panel flex flex-col gap-3">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-2">
          <input type="search" placeholder="Search template or recipient..." aria-label="Search emails" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3 text-xs">
          <select aria-label="Status" class="min-h-[44px] rounded-lg border border-outline-variant px-2 text-xs"><option>All Status</option><option>Delivered</option><option>Bounced</option></select>
        </div>

        <article class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex flex-col gap-2">
          <div class="flex justify-between items-start gap-2">
            <div><strong class="text-navy block">Order Confirmation + GST</strong><span class="text-on-surface-variant">v***@navy.mil.in • 10 mins ago</span></div>
            <span class="inline-flex items-center whitespace-nowrap px-2 py-0.5 rounded bg-success-soft text-success font-semibold">Delivered</span>
          </div>
          <div class="flex justify-between pt-2 border-t border-outline-variant font-semibold">
            <button type="button" class="mem-go-detail text-navy underline">Log</button>
            <button type="button" class="mem-go-edit text-info-dark underline">Edit</button>
            <button type="button" data-memconfirm="Send test email?" class="mem-confirm-trigger text-gold-dark underline">Test Send</button>
          </div>
        </article>

        <article class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex flex-col gap-2">
          <div class="flex justify-between items-start gap-2">
            <div><strong class="text-navy block">Back-in-Stock Alert</strong><span class="text-on-surface-variant">b***@invalid.dom • 1 hr ago</span></div>
            <span class="inline-flex items-center whitespace-nowrap px-2 py-0.5 rounded bg-error-soft text-error-dark font-semibold">Bounced</span>
          </div>
          <div class="flex justify-between pt-2 border-t border-outline-variant font-semibold">
            <button type="button" class="mem-go-detail text-navy underline">Log</button>
            <button type="button" class="mem-go-edit text-info-dark underline">Edit</button>
          </div>
        </article>

        <div class="flex items-center justify-between bg-surface-card border border-outline-variant rounded-xl px-3 py-2">
          <span class="text-on-surface-variant">Page 1 of 5</span>
          <div class="flex gap-1.5">
            <button type="button" class="min-h-[44px] px-3 rounded-lg border border-outline-variant text-on-surface-variant" disabled>Prev</button>
            <button type="button" class="min-h-[44px] px-3 rounded-lg bg-navy text-on-navy font-bold">Next</button>
          </div>
        </div>
      </section>

      <section id="memview-detail" class="memv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3">
        <strong class="text-navy text-sm">SMTP Log #EML-7721</strong>
        <p class="text-on-surface">250 OK • DKIM/SPF Passed • GST_Invoice_RRE-49108.pdf attached.</p>
        <button type="button" class="mem-go-edit min-h-[44px] rounded-lg bg-gold text-on-gold font-bold">Edit Template</button>
      </section>

      <section id="memview-create" class="memv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3">
        <h2 class="font-headline text-base font-bold text-navy">Edit Email Template</h2>
        <input type="text" value="Your RR Enterprises Order #{{order_id}} is Confirmed" aria-label="Subject" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm">
        <textarea rows="4" aria-label="Body" class="rounded-lg border border-outline-variant p-3 text-sm">Dear {{customer_name}}, thank you for your order.</textarea>
        <button type="button" class="mem-save-btn min-h-[44px] rounded-lg bg-gold text-on-gold font-bold">Save &amp; Send Test</button>
      </section>
    </main>

    <nav aria-label="Admin Mobile Navigation" style="padding-bottom: env(safe-area-inset-bottom, 0px);" class="fixed bottom-0 inset-x-0 z-40 bg-navy text-on-navy border-t border-gold/40 shadow-lg">
      <div class="grid grid-cols-5">
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">dashboard</span><span class="text-[11px]">Dashboard</span></a>
        <a href="../admin-orders-mobile/AdminOrdersMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">shopping_bag</span><span class="text-[11px]">Orders</span></a>
        <a href="../admin-products-mobile/AdminProductsMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">inventory_2</span><span class="text-[11px]">Products</span></a>
        <a href="../admin-notifications-mobile/AdminNotificationsMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">notifications</span><span class="text-[11px]">Alerts</span></a>
        <button type="button" id="mem-bottom-more" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-gold font-bold"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">menu</span><span class="text-[11px]">More</span></button>
      </div>
    </nav>
  </div>

  <div id="mem-confirm-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="Confirm Action">
    <div class="fixed inset-0 bg-navy/60" id="mem-confirm-backdrop"></div>
    <div class="relative bg-surface-card border border-outline-variant rounded-xl w-full max-w-sm p-4 flex flex-col gap-3 text-xs">
      <strong class="text-navy text-sm">Confirm Test Email</strong>
      <p id="mem-confirm-msg" class="text-on-surface-variant"></p>
      <div class="flex justify-end gap-2">
        <button type="button" id="mem-confirm-cancel" class="min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy font-semibold">Cancel</button>
        <button type="button" id="mem-confirm-ok" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Send Test</button>
      </div>
    </div>
  </div>

  <script>
    (function () {
      const dr = document.getElementById('mem-drawer');
      document.getElementById('mem-drawer-open').addEventListener('click', () => dr.classList.remove('hidden'));
      document.getElementById('mem-bottom-more').addEventListener('click', () => dr.classList.remove('hidden'));
      document.getElementById('mem-drawer-close').addEventListener('click', () => dr.classList.add('hidden'));
      document.getElementById('mem-drawer-backdrop').addEventListener('click', () => dr.classList.add('hidden'));
      const views = document.querySelectorAll('.memv-panel'), btns = document.querySelectorAll('.memv-btn');
      function showView(v) {
        views.forEach(p => p.classList.toggle('hidden', p.id !== 'memview-' + v));
        btns.forEach(x => { const on = x.dataset.memview === v; x.classList.toggle('bg-navy', on); x.classList.toggle('text-on-navy', on); x.classList.toggle('bg-surface-card', !on); x.classList.toggle('text-navy', !on); });
      }
      btns.forEach(b => b.addEventListener('click', () => showView(b.dataset.memview)));
      document.querySelectorAll('.mem-go-detail').forEach(b => b.addEventListener('click', () => showView('detail')));
      document.querySelectorAll('.mem-go-edit').forEach(b => b.addEventListener('click', () => showView('create')));
      const main = document.getElementById('mem-main'), box = document.getElementById('mem-state-box'), sBtns = document.querySelectorAll('.mems-btn');
      function setState(st) {
        sBtns.forEach(b => { const on = b.dataset.memstate === st; b.classList.toggle('bg-gold', on); b.classList.toggle('text-on-gold', on); b.classList.toggle('bg-surface-card', !on); b.classList.toggle('text-navy', !on); });
        ['loading','empty','success','error','denied','expired'].forEach(k => document.getElementById('mems-' + k).classList.add('hidden'));
        if (st === 'normal') { box.classList.add('hidden'); main.classList.remove('hidden'); }
        else { box.classList.remove('hidden'); document.getElementById('mems-' + st).classList.remove('hidden'); main.classList.toggle('hidden', st !== 'success' && st !== 'error'); }
      }
      sBtns.forEach(b => b.addEventListener('click', () => setState(b.dataset.memstate)));
      document.querySelectorAll('.mem-reset').forEach(b => b.addEventListener('click', () => { setState('normal'); showView('list'); }));
      document.querySelector('.mem-save-btn').addEventListener('click', () => { setState('success'); showView('list'); });
      const modal = document.getElementById('mem-confirm-modal'), msg = document.getElementById('mem-confirm-msg');
      document.querySelectorAll('.mem-confirm-trigger').forEach(b => b.addEventListener('click', () => { msg.textContent = b.dataset.memconfirm; modal.classList.remove('hidden'); }));
      document.getElementById('mem-confirm-cancel').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('mem-confirm-backdrop').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('mem-confirm-ok').addEventListener('click', () => { modal.classList.add('hidden'); setState('success'); });
    })();
  </script>


</body></html><?php } else { ?>
<?php $pageTitle = 'Email Management — RR Enterprises Admin'; ?>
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
          <a href="emails.php" class="sb-item flex items-center gap-3 px-3 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold font-title font-bold"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">mail</span><span class="sb-text">Email Management</span></a>
          <a href="../admin-notify-me-desktop/AdminNotifyMeDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">notifications_active</span><span class="sb-text">Notify Me Requests</span></a>
        </div>
        <div>
          <p class="sb-group-hdr px-2.5 mb-1 text-[10px] font-bold tracking-wider uppercase text-on-navy/50">Security &amp; System</p>
          <a href="../admin-users-desktop/AdminUsersDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">admin_panel_settings</span><span class="sb-text">Users &amp; Security</span></a>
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
            <span class="font-semibold text-navy" aria-current="page">Email Management</span>
          </nav>
          <span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark text-[11px] font-bold">Demo data</span>
          <span class="px-2.5 py-1 rounded-full bg-info-soft text-info-dark text-[11px] font-semibold">RBAC: Super Admin / Comms</span>
        </div>
        <button type="button" data-emview="create" class="emv-btn min-h-[44px] px-4 rounded-lg bg-gold text-on-gold text-xs font-bold">+ New Template</button>
      </header>

      <div class="bg-surface-card border-b border-outline-variant px-6 py-2.5 flex flex-wrap items-center justify-between gap-3 text-xs">
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">View:</span>
          <button type="button" data-emview="list" class="emv-btn min-h-8 px-3 rounded-lg bg-navy text-on-navy font-semibold">Templates &amp; Queue (14)</button>
          <button type="button" data-emview="detail" class="emv-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Delivery Detail</button>
          <button type="button" data-emview="create" class="emv-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Edit Template / Test</button>
        </div>
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">State:</span>
          <button type="button" data-emstate="normal" class="ems-btn min-h-8 px-2.5 rounded-lg bg-gold text-on-gold font-bold">Active</button>
          <button type="button" data-emstate="loading" class="ems-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Loading</button>
          <button type="button" data-emstate="empty" class="ems-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Empty</button>
          <button type="button" data-emstate="success" class="ems-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Success</button>
          <button type="button" data-emstate="error" class="ems-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Error</button>
          <button type="button" data-emstate="denied" class="ems-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Access Denied</button>
          <button type="button" data-emstate="expired" class="ems-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Session Expired</button>
        </div>
      </div>

      <section id="em-state-box" class="hidden p-6">
        <div id="ems-loading" class="hidden h-56 bg-surface-card border border-outline-variant rounded-xl animate-pulse"></div>
        <div id="ems-empty" class="hidden bg-surface-card border border-outline-variant rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-1">No Email Templates or Logs Found</strong><button type="button" class="em-reset mt-2 min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Reset Filters</button></div>
        <div id="ems-success" class="hidden bg-success-soft border border-success/30 rounded-xl p-4 flex items-center justify-between text-xs text-success"><span class="font-semibold">Email template saved and test email dispatched via SMTP.</span><button type="button" class="em-reset underline font-bold">Dismiss</button></div>
        <div id="ems-error" class="hidden bg-error-soft border border-error/30 rounded-xl p-4 flex items-center justify-between text-xs text-error-dark"><span class="font-semibold">SMTP relay rejected recipient or invalid template variable {{order_id}}.</span><button type="button" class="em-reset underline font-bold">Dismiss</button></div>
        <div id="ems-denied" class="hidden bg-surface-card border border-error/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-1">Access Denied</strong>Email &amp; SMTP management permission required.</div>
        <div id="ems-expired" class="hidden bg-surface-card border border-warning/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-2">Session Expired</strong><a href="../admin-login-desktop/AdminLoginDesktop.html" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold inline-flex items-center">Sign In Again</a></div>
      </section>

      <main id="em-main" class="p-6 flex flex-col gap-5 text-xs">
        <section id="emview-list" class="emv-panel flex flex-col gap-4">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-3 flex-1">
              <div class="relative min-w-[260px] flex-1 max-w-sm">
                <span class="material-symbols-outlined text-[18px] text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2" aria-hidden="true">search</span>
                <input type="search" placeholder="Search template name or masked recipient..." aria-label="Search emails" class="w-full min-h-[44px] pl-9 pr-3 rounded-lg border border-outline-variant text-xs">
              </div>
              <select aria-label="Filter by category" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-xs"><option>All Templates</option><option>Transactional Orders</option><option>OTP &amp; Auth</option><option>B2B Quotes</option></select>
              <select aria-label="Filter by delivery status" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-xs"><option>All Statuses</option><option>Active / Sent</option><option>Bounced</option></select>
            </div>
            <span class="text-on-surface-variant">SMTP: TLS 1.3 Verified • Recipients masked</span>
          </div>

          <div class="bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-navy text-on-navy">
                  <th class="bg-navy px-4 py-3 font-semibold">Template / Event</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Subject Line</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Last Recipient (Masked)</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Status</th>
                  <th class="bg-navy px-4 py-3 font-semibold text-right">Actions</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline-variant">
                <tr class="hover:bg-surface">
                  <td class="px-4 py-3"><strong class="text-navy block">Order Confirmation + GST Invoice</strong><span class="text-on-surface-variant">order_confirmed.html</span></td>
                  <td class="px-4 py-3">Your RR Enterprises Order #{{order_id}} is Confirmed</td>
                  <td class="px-4 py-3">v***@navy.mil.in • 10 mins ago</td>
                  <td class="px-4 py-3"><span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full bg-success-soft text-success font-semibold">Delivered</span></td>
                  <td class="px-4 py-3 text-right space-x-2 font-semibold whitespace-nowrap">
                    <button type="button" class="em-go-detail text-navy underline">Log</button>
                    <button type="button" class="em-go-edit text-info-dark underline">Edit</button>
                    <button type="button" data-emconfirm="Send test email for Order Confirmation to admin?" class="em-confirm-trigger text-gold-dark underline">Test Send</button>
                  </td>
                </tr>
                <tr class="hover:bg-surface">
                  <td class="px-4 py-3"><strong class="text-navy block">6-Digit Admin/Customer OTP</strong><span class="text-on-surface-variant">otp_verify.html</span></td>
                  <td class="px-4 py-3">Your 6-Digit Verification Code (Valid 10 mins)</td>
                  <td class="px-4 py-3">k***@gmail.com • 2 mins ago</td>
                  <td class="px-4 py-3"><span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full bg-success-soft text-success font-semibold">Delivered</span></td>
                  <td class="px-4 py-3 text-right space-x-2 font-semibold whitespace-nowrap">
                    <button type="button" class="em-go-detail text-navy underline">Log</button>
                    <button type="button" class="em-go-edit text-info-dark underline">Edit</button>
                  </td>
                </tr>
                <tr class="hover:bg-surface">
                  <td class="px-4 py-3"><strong class="text-navy block">Back-in-Stock Alert</strong><span class="text-on-surface-variant">notify_restock.html</span></td>
                  <td class="px-4 py-3">Back in Stock: {{product_name}}</td>
                  <td class="px-4 py-3">b***@invalid.dom • 1 hr ago</td>
                  <td class="px-4 py-3"><span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full bg-error-soft text-error-dark font-semibold">Bounced</span></td>
                  <td class="px-4 py-3 text-right space-x-2 font-semibold whitespace-nowrap">
                    <button type="button" class="em-go-detail text-navy underline">Log</button>
                    <button type="button" class="em-go-edit text-info-dark underline">Edit</button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <div class="flex items-center justify-between bg-surface-card border border-outline-variant rounded-xl px-4 py-3">
            <span class="text-on-surface-variant">Showing 1–3 of 14 templates</span>
            <div class="flex items-center gap-1.5">
              <button type="button" class="min-h-9 px-3 rounded-lg border border-outline-variant text-on-surface-variant" disabled>Prev</button>
              <button type="button" class="min-h-9 px-3 rounded-lg bg-navy text-on-navy font-bold">1</button>
              <button type="button" class="min-h-9 px-3 rounded-lg border border-outline-variant text-navy font-semibold">2</button>
              <button type="button" class="min-h-9 px-3 rounded-lg border border-outline-variant text-navy font-semibold">Next</button>
            </div>
          </div>
        </section>

        <section id="emview-detail" class="emv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-6 max-w-2xl flex flex-col gap-4">
          <div class="flex items-center justify-between border-b border-outline-variant pb-3">
            <div><h2 class="font-headline text-base font-bold text-navy">SMTP Delivery Log • #EML-7721</h2><p class="text-on-surface-variant">Template: order_confirmed.html • To: v***@navy.mil.in</p></div>
            <span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full bg-success-soft text-success font-semibold">250 OK</span>
          </div>
          <div class="p-4 rounded-xl bg-surface border border-outline-variant flex flex-col gap-1.5">
            <strong class="text-navy">Subject: Your RR Enterprises Order #RRE-49108 is Confirmed</strong>
            <p class="text-on-surface">Attachments: GST_Invoice_RRE-49108.pdf (118 KB) • DKIM/SPF: Passed</p>
          </div>
          <div class="flex justify-end gap-2"><button type="button" class="em-go-edit min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Edit Template</button></div>
        </section>

        <section id="emview-create" class="emv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-6 max-w-3xl flex flex-col gap-4">
          <h2 class="font-headline text-base font-bold text-navy">Add / Edit Email Template &amp; Test Send</h2>
          <div class="grid grid-cols-2 gap-4">
            <div><label class="block font-semibold text-navy mb-1">Template Key</label><input type="text" value="order_confirmed.html" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
            <div><label class="block font-semibold text-navy mb-1">Subject Line</label><input type="text" value="Your RR Enterprises Order #{{order_id}} is Confirmed" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
          </div>
          <div><label class="block font-semibold text-navy mb-1">Body HTML</label><textarea rows="5" class="w-full rounded-lg border border-outline-variant p-3">Dear {{customer_name}}, thank you for your order with RR Enterprises. Your GST invoice is attached.</textarea></div>
          <div class="flex justify-end gap-2">
            <button type="button" class="em-reset min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy font-semibold">Cancel</button>
            <button type="button" class="em-save-btn min-h-[44px] px-5 rounded-lg bg-gold text-on-gold font-bold">Save &amp; Send Test</button>
          </div>
        </section>
      </main>
    </div>
  </div>

  <div id="em-confirm-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="Confirm Email Action">
    <div class="fixed inset-0 bg-navy/60" id="em-confirm-backdrop"></div>
    <div class="relative bg-surface-card border border-outline-variant rounded-xl max-w-md w-full p-5 shadow-xl flex flex-col gap-3 text-xs">
      <strong class="text-navy text-base">Confirm Email Action</strong>
      <p id="em-confirm-msg" class="text-on-surface-variant"></p>
      <div class="flex justify-end gap-2 pt-2">
        <button type="button" id="em-confirm-cancel" class="min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy font-semibold">Cancel</button>
        <button type="button" id="em-confirm-ok" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Send Test</button>
      </div>
    </div>
  </div>

  <script>
    (function () {
      const sb = document.getElementById('admin-sidebar');
      document.getElementById('sidebar-toggle').addEventListener('click', () => sb.classList.toggle('is-collapsed'));
      const views = document.querySelectorAll('.emv-panel'), btns = document.querySelectorAll('.emv-btn');
      function showView(v) {
        views.forEach(p => p.classList.toggle('hidden', p.id !== 'emview-' + v));
        btns.forEach(b => { const on = b.dataset.emview === v; b.classList.toggle('bg-navy', on); b.classList.toggle('text-on-navy', on); b.classList.toggle('bg-surface', !on); b.classList.toggle('text-navy', !on); });
      }
      btns.forEach(b => b.addEventListener('click', () => showView(b.dataset.emview)));
      document.querySelectorAll('.em-go-detail').forEach(b => b.addEventListener('click', () => showView('detail')));
      document.querySelectorAll('.em-go-edit').forEach(b => b.addEventListener('click', () => showView('create')));
      const main = document.getElementById('em-main'), box = document.getElementById('em-state-box'), sBtns = document.querySelectorAll('.ems-btn');
      function setState(st) {
        sBtns.forEach(b => { const on = b.dataset.emstate === st; b.classList.toggle('bg-gold', on); b.classList.toggle('text-on-gold', on); b.classList.toggle('bg-surface', !on); b.classList.toggle('text-navy', !on); });
        ['loading','empty','success','error','denied','expired'].forEach(k => document.getElementById('ems-' + k).classList.add('hidden'));
        if (st === 'normal') { box.classList.add('hidden'); main.classList.remove('hidden'); }
        else { box.classList.remove('hidden'); document.getElementById('ems-' + st).classList.remove('hidden'); main.classList.toggle('hidden', st !== 'success' && st !== 'error'); }
      }
      sBtns.forEach(b => b.addEventListener('click', () => setState(b.dataset.emstate)));
      document.querySelectorAll('.em-reset').forEach(b => b.addEventListener('click', () => { setState('normal'); showView('list'); }));
      document.querySelector('.em-save-btn').addEventListener('click', () => { setState('success'); showView('list'); });
      const modal = document.getElementById('em-confirm-modal'), msg = document.getElementById('em-confirm-msg');
      document.querySelectorAll('.em-confirm-trigger').forEach(b => b.addEventListener('click', () => { msg.textContent = b.dataset.emconfirm; modal.classList.remove('hidden'); }));
      document.getElementById('em-confirm-cancel').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('em-confirm-backdrop').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('em-confirm-ok').addEventListener('click', () => { modal.classList.add('hidden'); setState('success'); });
    })();
  </script>


</body></html><?php } ?>