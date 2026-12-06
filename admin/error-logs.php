<?php require_once __DIR__ . '/../includes/device.php'; ?>
<?php if (rr_is_mobile()) { ?>
<?php $pageTitle = 'Error Logs — RR Enterprises Admin'; ?>
<?php include __DIR__ . '/../includes/admin/head-mobile-1.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-20 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">
    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm px-3 py-2 flex items-center justify-between gap-2">
      <div class="flex items-center gap-2 min-w-0">
        <button type="button" id="mel-drawer-open" aria-label="Open menu" class="w-11 h-11 rounded-lg text-navy inline-flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">menu</span></button>
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrDdLPcag8QuyqWnftJVtWoBiVEMlV93khwNyHzAu1CFpErEAO_pYpbxfqgFLotY7dxqEl291l_dvOW-AuXIOEoUllTKuW0nNGjmCe3YlWyg94NzinbF14afJIEraE1BTex-aA1m8NZFtUYcxFRsOHnroeprXesL2PG6P3ylpT1laXzhbHj1T6KXeN5N6SdXaVhmPQTpDeOruls32JXz_qfp53-7uktAYkeu0vuFaBTwf6o9j1h-LijFIVSHBw" alt="RR Enterprises" class="h-8 w-8 rounded object-contain shrink-0">
        <span class="font-headline text-xs font-bold text-navy uppercase truncate">Error Logs</span>
      </div>
      <div class="flex items-center gap-1.5 shrink-0">
        <span class="px-2 py-0.5 rounded-full bg-gold-soft text-gold-dark text-[10px] font-bold">Demo data</span>
        <button type="button" id="mel-clear-btn" class="min-h-[44px] px-3 rounded-lg bg-gold text-on-gold text-xs font-bold">Clear</button>
      </div>
    </header>

    <div id="mel-drawer" class="hidden fixed inset-0 z-50" role="dialog" aria-modal="true" aria-label="Admin Navigation Drawer">
      <div id="mel-drawer-backdrop" class="fixed inset-0 bg-navy/60"></div>
      <nav class="relative w-72 max-w-[85vw] h-full bg-navy text-on-navy p-4 flex flex-col gap-2 overflow-y-auto">
        <div class="flex items-center justify-between border-b border-on-navy/15 pb-3"><span class="font-headline text-xs font-bold text-gold uppercase">Admin Panel</span><button type="button" id="mel-drawer-close" aria-label="Close menu" class="w-11 h-11 rounded-lg text-on-navy inline-flex items-center justify-center"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">close</span></button></div>
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Dashboard</a>
        <a href="../admin-email-mobile/AdminEmailMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Email Management</a>
        <a href="../admin-notify-me-mobile/AdminNotifyMeMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Notify Me Requests</a>
        <a href="../admin-users-mobile/AdminUsersMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Users &amp; Security</a>
        <a href="../admin-audit-logs-mobile/AdminAuditLogsMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Audit Logs</a>
        <a href="../admin-backup-mobile/AdminBackupMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Backup &amp; Restore</a>
        <a href="../admin-system-health-mobile/AdminSystemHealthMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">System Health</a>
        <a href="error_logs.php" class="min-h-[44px] px-3 rounded-lg bg-gold text-on-gold font-bold flex items-center text-xs">Error Logs</a>
        <a href="../admin-settings-mobile/AdminSettingsMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Business Settings</a>
        <a href="../admin-login-mobile/AdminLoginMobile.html" class="mt-auto min-h-[44px] px-3 rounded-lg bg-error text-on-error font-bold flex items-center text-xs">Logout</a>
      </nav>
    </div>

    <section class="px-3 pt-2 flex items-center gap-1.5 overflow-x-auto text-[11px]">
      <button type="button" data-melstate="normal" class="mels-btn min-h-9 px-2.5 rounded-lg bg-gold text-on-gold font-bold whitespace-nowrap">Active</button>
      <button type="button" data-melstate="loading" class="mels-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Loading</button>
      <button type="button" data-melstate="empty" class="mels-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Empty</button>
      <button type="button" data-melstate="success" class="mels-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Success</button>
      <button type="button" data-melstate="error" class="mels-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Error</button>
      <button type="button" data-melstate="denied" class="mels-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Denied</button>
      <button type="button" data-melstate="expired" class="mels-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Expired</button>
    </section>

    <section id="mel-state-box" class="hidden px-3 pt-3 text-xs">
      <div id="mels-loading" class="hidden h-40 bg-surface-card border border-outline-variant rounded-xl animate-pulse"></div>
      <div id="mels-empty" class="hidden bg-surface-card border border-outline-variant rounded-xl p-6 text-center"><strong class="text-navy block mb-1">Zero Errors</strong><button type="button" class="mel-reset mt-2 min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Reset</button></div>
      <div id="mels-success" class="hidden bg-success-soft border border-success/30 rounded-xl p-3 flex items-center justify-between text-success font-semibold"><span>Resolved logs cleared.</span><button type="button" class="mel-reset underline">Dismiss</button></div>
      <div id="mels-error" class="hidden bg-error-soft border border-error/30 rounded-xl p-3 flex items-center justify-between text-error-dark font-semibold"><span>Log rotation lock active.</span><button type="button" class="mel-reset underline">Dismiss</button></div>
      <div id="mels-denied" class="hidden bg-surface-card border border-error/40 rounded-xl p-6 text-center"><strong class="text-navy block mb-1">Access Denied</strong>DevOps permission required.</div>
      <div id="mels-expired" class="hidden bg-surface-card border border-warning/40 rounded-xl p-6 text-center"><strong class="text-navy block mb-2">Session Expired</strong><a href="../admin-login-mobile/AdminLoginMobile.html" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold inline-flex items-center">Sign In Again</a></div>
    </section>

    <main id="mel-main" class="p-3 flex flex-col gap-3 text-xs">
      <article class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex flex-col gap-2">
        <div class="flex justify-between items-start gap-2">
          <div><strong class="text-navy block">#ERR-5512 • /api/smtp/dispatch.php</strong><span class="text-on-surface-variant">06 Dec, 00:32 IST</span></div>
          <span class="inline-flex items-center whitespace-nowrap px-2 py-0.5 rounded bg-error-soft text-error-dark font-semibold">Critical</span>
        </div>
        <p class="text-on-surface">SMTP timeout (pass=[REDACTED], to=[REDACTED])</p>
      </article>
      <article class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex flex-col gap-2">
        <div class="flex justify-between items-start gap-2">
          <div><strong class="text-navy block">#ERR-5511 • /webhooks/razorpay.php</strong><span class="text-on-surface-variant">05 Dec, 20:14 IST</span></div>
          <span class="inline-flex items-center whitespace-nowrap px-2 py-0.5 rounded bg-warning-soft text-warning font-semibold">Warning</span>
        </div>
        <p class="text-on-surface">Duplicate signature retry (secret=[REDACTED])</p>
      </article>
    </main>

    <nav aria-label="Admin Mobile Navigation" style="padding-bottom: env(safe-area-inset-bottom, 0px);" class="fixed bottom-0 inset-x-0 z-40 bg-navy text-on-navy border-t border-gold/40 shadow-lg">
      <div class="grid grid-cols-5">
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">dashboard</span><span class="text-[11px]">Dashboard</span></a>
        <a href="../admin-orders-mobile/AdminOrdersMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">shopping_bag</span><span class="text-[11px]">Orders</span></a>
        <a href="../admin-products-mobile/AdminProductsMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">inventory_2</span><span class="text-[11px]">Products</span></a>
        <a href="../admin-notifications-mobile/AdminNotificationsMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">notifications</span><span class="text-[11px]">Alerts</span></a>
        <button type="button" id="mel-bottom-more" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-gold font-bold"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">menu</span><span class="text-[11px]">More</span></button>
      </div>
    </nav>
  </div>

  <script>
    (function () {
      const dr = document.getElementById('mel-drawer');
      document.getElementById('mel-drawer-open').addEventListener('click', () => dr.classList.remove('hidden'));
      document.getElementById('mel-bottom-more').addEventListener('click', () => dr.classList.remove('hidden'));
      document.getElementById('mel-drawer-close').addEventListener('click', () => dr.classList.add('hidden'));
      document.getElementById('mel-drawer-backdrop').addEventListener('click', () => dr.classList.add('hidden'));
      const main = document.getElementById('mel-main'), box = document.getElementById('mel-state-box'), sBtns = document.querySelectorAll('.mels-btn');
      function setState(st) {
        sBtns.forEach(b => { const on = b.dataset.melstate === st; b.classList.toggle('bg-gold', on); b.classList.toggle('text-on-gold', on); b.classList.toggle('bg-surface-card', !on); b.classList.toggle('text-navy', !on); });
        ['loading','empty','success','error','denied','expired'].forEach(k => document.getElementById('mels-' + k).classList.add('hidden'));
        if (st === 'normal') { box.classList.add('hidden'); main.classList.remove('hidden'); }
        else { box.classList.remove('hidden'); document.getElementById('mels-' + st).classList.remove('hidden'); main.classList.toggle('hidden', st !== 'success' && st !== 'error'); }
      }
      sBtns.forEach(b => b.addEventListener('click', () => setState(b.dataset.melstate)));
      document.querySelectorAll('.mel-reset').forEach(b => b.addEventListener('click', () => setState('normal')));
      document.getElementById('mel-clear-btn').addEventListener('click', () => setState('success'));
    })();
  </script>


</body></html><?php } else { ?>
<?php $pageTitle = 'Error Logs (Redacted) — RR Enterprises Admin'; ?>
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
          <a href="../admin-audit-logs-desktop/AdminAuditLogsDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">policy</span><span class="sb-text">Audit Logs</span></a>
          <a href="../admin-backup-desktop/AdminBackupDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">backup</span><span class="sb-text">Backup &amp; Restore</span></a>
          <a href="../admin-system-health-desktop/AdminSystemHealthDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">monitor_heart</span><span class="sb-text">System Health</span></a>
          <a href="error_logs.php" class="sb-item flex items-center gap-3 px-3 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold font-title font-bold"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">bug_report</span><span class="sb-text">Error Logs</span></a>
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
            <span class="font-semibold text-navy" aria-current="page">Error Logs (Redacted)</span>
          </nav>
          <span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark text-[11px] font-bold">Demo data</span>
          <span class="px-2.5 py-1 rounded-full bg-info-soft text-info-dark text-[11px] font-semibold">Secrets &amp; PII Redacted</span>
        </div>
        <button type="button" data-elconfirm="Clear all resolved error log entries older than 14 days?" class="el-confirm-trigger min-h-[44px] px-4 rounded-lg bg-gold text-on-gold text-xs font-bold">Clear Resolved</button>
      </header>

      <div class="bg-surface-card border-b border-outline-variant px-6 py-2.5 flex flex-wrap items-center justify-between gap-3 text-xs">
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">View:</span>
          <button type="button" data-elview="list" class="elv-btn min-h-8 px-3 rounded-lg bg-navy text-on-navy font-semibold">Error Logs (9)</button>
          <button type="button" data-elview="detail" class="elv-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Redacted Stack Trace</button>
        </div>
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">State:</span>
          <button type="button" data-elstate="normal" class="els-btn min-h-8 px-2.5 rounded-lg bg-gold text-on-gold font-bold">Active</button>
          <button type="button" data-elstate="loading" class="els-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Loading</button>
          <button type="button" data-elstate="empty" class="els-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Empty</button>
          <button type="button" data-elstate="success" class="els-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Success</button>
          <button type="button" data-elstate="error" class="els-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Error</button>
          <button type="button" data-elstate="denied" class="els-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Access Denied</button>
          <button type="button" data-elstate="expired" class="els-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Session Expired</button>
        </div>
      </div>

      <section id="el-state-box" class="hidden p-6">
        <div id="els-loading" class="hidden h-56 bg-surface-card border border-outline-variant rounded-xl animate-pulse"></div>
        <div id="els-empty" class="hidden bg-surface-card border border-outline-variant rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-1">Zero Unresolved Errors</strong><button type="button" class="el-reset mt-2 min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Show All</button></div>
        <div id="els-success" class="hidden bg-success-soft border border-success/30 rounded-xl p-4 flex items-center justify-between text-xs text-success"><span class="font-semibold">Resolved error logs archived.</span><button type="button" class="el-reset underline font-bold">Dismiss</button></div>
        <div id="els-error" class="hidden bg-error-soft border border-error/30 rounded-xl p-4 flex items-center justify-between text-xs text-error-dark"><span class="font-semibold">Log file rotation lock active; retry in 5 seconds.</span><button type="button" class="el-reset underline font-bold">Dismiss</button></div>
        <div id="els-denied" class="hidden bg-surface-card border border-error/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-1">Access Denied</strong>Owner / DevOps permission required.</div>
        <div id="els-expired" class="hidden bg-surface-card border border-warning/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-2">Session Expired</strong><a href="../admin-login-desktop/AdminLoginDesktop.html" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold inline-flex items-center">Sign In Again</a></div>
      </section>

      <main id="el-main" class="p-6 flex flex-col gap-5 text-xs">
        <section id="elview-list" class="elv-panel flex flex-col gap-4">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-3 flex-1">
              <div class="relative min-w-[260px] flex-1 max-w-sm">
                <span class="material-symbols-outlined text-[18px] text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2" aria-hidden="true">search</span>
                <input type="search" placeholder="Search error code, endpoint, or message..." aria-label="Search error logs" class="w-full min-h-[44px] pl-9 pr-3 rounded-lg border border-outline-variant text-xs">
              </div>
              <select aria-label="Filter by level" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-xs"><option>All Levels</option><option>500 Critical</option><option>422 Warning</option></select>
            </div>
            <span class="text-on-surface-variant">API keys, tokens &amp; emails stripped as [REDACTED]</span>
          </div>

          <div class="bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-navy text-on-navy">
                  <th class="bg-navy px-4 py-3 font-semibold">Error ID &amp; Timestamp</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Endpoint / Job</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Redacted Message</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Level</th>
                  <th class="bg-navy px-4 py-3 font-semibold text-right">Actions</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline-variant">
                <tr class="hover:bg-surface">
                  <td class="px-4 py-3"><strong class="text-navy block">#ERR-5512</strong><span class="text-on-surface-variant">06 Dec 2026, 00:32 IST</span></td>
                  <td class="px-4 py-3">/api/smtp/dispatch.php</td>
                  <td class="px-4 py-3">SMTP auth timeout (pass=[REDACTED], to=[REDACTED])</td>
                  <td class="px-4 py-3"><span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full bg-error-soft text-error-dark font-semibold">Critical</span></td>
                  <td class="px-4 py-3 text-right"><button type="button" class="el-go-detail text-navy font-semibold underline">Trace</button></td>
                </tr>
                <tr class="hover:bg-surface">
                  <td class="px-4 py-3"><strong class="text-navy block">#ERR-5511</strong><span class="text-on-surface-variant">05 Dec 2026, 20:14 IST</span></td>
                  <td class="px-4 py-3">/webhooks/razorpay.php</td>
                  <td class="px-4 py-3">Duplicate signature retry handled (secret=[REDACTED])</td>
                  <td class="px-4 py-3"><span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full bg-warning-soft text-warning font-semibold">Warning</span></td>
                  <td class="px-4 py-3 text-right"><button type="button" class="el-go-detail text-navy font-semibold underline">Trace</button></td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>

        <section id="elview-detail" class="elv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-6 max-w-3xl flex flex-col gap-3">
          <strong class="text-navy text-base">#ERR-5512 • Redacted Stack Trace</strong>
          <pre class="p-4 rounded-xl bg-navy text-on-navy text-xs overflow-x-auto leading-relaxed">RuntimeException: SMTP connection timed out after 5000ms
at /app/services/Mailer.php:84 (host=smtp.rrenterprises.in, key=[REDACTED])
at /app/api/smtp/dispatch.php:41 (recipient=[REDACTED])</pre>
        </section>
      </main>
    </div>
  </div>

  <div id="el-confirm-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="Confirm Clear">
    <div class="fixed inset-0 bg-navy/60" id="el-confirm-backdrop"></div>
    <div class="relative bg-surface-card border border-outline-variant rounded-xl max-w-md w-full p-5 shadow-xl flex flex-col gap-3 text-xs">
      <strong class="text-navy text-base">Confirm Log Cleanup</strong>
      <p id="el-confirm-msg" class="text-on-surface-variant"></p>
      <div class="flex justify-end gap-2 pt-2">
        <button type="button" id="el-confirm-cancel" class="min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy font-semibold">Cancel</button>
        <button type="button" id="el-confirm-ok" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Clear Resolved</button>
      </div>
    </div>
  </div>

  <script>
    (function () {
      const sb = document.getElementById('admin-sidebar');
      document.getElementById('sidebar-toggle').addEventListener('click', () => sb.classList.toggle('is-collapsed'));
      const views = document.querySelectorAll('.elv-panel'), btns = document.querySelectorAll('.elv-btn');
      function showView(v) {
        views.forEach(p => p.classList.toggle('hidden', p.id !== 'elview-' + v));
        btns.forEach(b => { const on = b.dataset.elview === v; b.classList.toggle('bg-navy', on); b.classList.toggle('text-on-navy', on); b.classList.toggle('bg-surface', !on); b.classList.toggle('text-navy', !on); });
      }
      btns.forEach(b => b.addEventListener('click', () => showView(b.dataset.elview)));
      document.querySelectorAll('.el-go-detail').forEach(b => b.addEventListener('click', () => showView('detail')));
      const main = document.getElementById('el-main'), box = document.getElementById('el-state-box'), sBtns = document.querySelectorAll('.els-btn');
      function setState(st) {
        sBtns.forEach(b => { const on = b.dataset.elstate === st; b.classList.toggle('bg-gold', on); b.classList.toggle('text-on-gold', on); b.classList.toggle('bg-surface', !on); b.classList.toggle('text-navy', !on); });
        ['loading','empty','success','error','denied','expired'].forEach(k => document.getElementById('els-' + k).classList.add('hidden'));
        if (st === 'normal') { box.classList.add('hidden'); main.classList.remove('hidden'); }
        else { box.classList.remove('hidden'); document.getElementById('els-' + st).classList.remove('hidden'); main.classList.toggle('hidden', st !== 'success' && st !== 'error'); }
      }
      sBtns.forEach(b => b.addEventListener('click', () => setState(b.dataset.elstate)));
      document.querySelectorAll('.el-reset').forEach(b => b.addEventListener('click', () => { setState('normal'); showView('list'); }));
      const modal = document.getElementById('el-confirm-modal'), msg = document.getElementById('el-confirm-msg');
      document.querySelectorAll('.el-confirm-trigger').forEach(b => b.addEventListener('click', () => { msg.textContent = b.dataset.elconfirm; modal.classList.remove('hidden'); }));
      document.getElementById('el-confirm-cancel').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('el-confirm-backdrop').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('el-confirm-ok').addEventListener('click', () => { modal.classList.add('hidden'); setState('success'); });
    })();
  </script>


</body></html><?php } ?>