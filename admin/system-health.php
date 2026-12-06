<?php require_once __DIR__ . '/../includes/device.php'; ?>
<?php if (rr_is_mobile()) { ?>
<?php $pageTitle = 'System Health — RR Enterprises Admin'; ?>
<?php include __DIR__ . '/../includes/admin/head-mobile-1.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-20 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">
    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm px-3 py-2 flex items-center justify-between gap-2">
      <div class="flex items-center gap-2 min-w-0">
        <button type="button" id="msh-drawer-open" aria-label="Open menu" class="w-11 h-11 rounded-lg text-navy inline-flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">menu</span></button>
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrDdLPcag8QuyqWnftJVtWoBiVEMlV93khwNyHzAu1CFpErEAO_pYpbxfqgFLotY7dxqEl291l_dvOW-AuXIOEoUllTKuW0nNGjmCe3YlWyg94NzinbF14afJIEraE1BTex-aA1m8NZFtUYcxFRsOHnroeprXesL2PG6P3ylpT1laXzhbHj1T6KXeN5N6SdXaVhmPQTpDeOruls32JXz_qfp53-7uktAYkeu0vuFaBTwf6o9j1h-LijFIVSHBw" alt="RR Enterprises" class="h-8 w-8 rounded object-contain shrink-0">
        <span class="font-headline text-xs font-bold text-navy uppercase truncate">Health</span>
      </div>
      <div class="flex items-center gap-1.5 shrink-0">
        <span class="px-2 py-0.5 rounded-full bg-gold-soft text-gold-dark text-[10px] font-bold">Demo data</span>
        <button type="button" id="msh-probe-btn" class="min-h-[44px] px-3 rounded-lg bg-gold text-on-gold text-xs font-bold">Probe</button>
      </div>
    </header>

    <div id="msh-drawer" class="hidden fixed inset-0 z-50" role="dialog" aria-modal="true" aria-label="Admin Navigation Drawer">
      <div id="msh-drawer-backdrop" class="fixed inset-0 bg-navy/60"></div>
      <nav class="relative w-72 max-w-[85vw] h-full bg-navy text-on-navy p-4 flex flex-col gap-2 overflow-y-auto">
        <div class="flex items-center justify-between border-b border-on-navy/15 pb-3"><span class="font-headline text-xs font-bold text-gold uppercase">Admin Panel</span><button type="button" id="msh-drawer-close" aria-label="Close menu" class="w-11 h-11 rounded-lg text-on-navy inline-flex items-center justify-center"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">close</span></button></div>
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Dashboard</a>
        <a href="../admin-email-mobile/AdminEmailMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Email Management</a>
        <a href="../admin-notify-me-mobile/AdminNotifyMeMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Notify Me Requests</a>
        <a href="../admin-users-mobile/AdminUsersMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Users &amp; Security</a>
        <a href="../admin-audit-logs-mobile/AdminAuditLogsMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Audit Logs</a>
        <a href="../admin-backup-mobile/AdminBackupMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Backup &amp; Restore</a>
        <a href="system_health.php" class="min-h-[44px] px-3 rounded-lg bg-gold text-on-gold font-bold flex items-center text-xs">System Health</a>
        <a href="../admin-error-logs-mobile/AdminErrorLogsMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Error Logs</a>
        <a href="../admin-settings-mobile/AdminSettingsMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Business Settings</a>
        <a href="../admin-login-mobile/AdminLoginMobile.html" class="mt-auto min-h-[44px] px-3 rounded-lg bg-error text-on-error font-bold flex items-center text-xs">Logout</a>
      </nav>
    </div>

    <section class="px-3 pt-2 flex items-center gap-1.5 overflow-x-auto text-[11px]">
      <button type="button" data-mshstate="normal" class="mshs-btn min-h-9 px-2.5 rounded-lg bg-gold text-on-gold font-bold whitespace-nowrap">Active</button>
      <button type="button" data-mshstate="loading" class="mshs-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Loading</button>
      <button type="button" data-mshstate="empty" class="mshs-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Empty</button>
      <button type="button" data-mshstate="success" class="mshs-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Success</button>
      <button type="button" data-mshstate="error" class="mshs-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Error</button>
      <button type="button" data-mshstate="denied" class="mshs-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Denied</button>
      <button type="button" data-mshstate="expired" class="mshs-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Expired</button>
    </section>

    <section id="msh-state-box" class="hidden px-3 pt-3 text-xs">
      <div id="mshs-loading" class="hidden h-40 bg-surface-card border border-outline-variant rounded-xl animate-pulse"></div>
      <div id="mshs-empty" class="hidden bg-surface-card border border-outline-variant rounded-xl p-6 text-center"><strong class="text-navy block mb-1">No Probes</strong><button type="button" class="msh-reset mt-2 min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Reset</button></div>
      <div id="mshs-success" class="hidden bg-success-soft border border-success/30 rounded-xl p-3 flex items-center justify-between text-success font-semibold"><span>Live probe completed.</span><button type="button" class="msh-reset underline">Dismiss</button></div>
      <div id="mshs-error" class="hidden bg-error-soft border border-error/30 rounded-xl p-3 flex items-center justify-between text-error-dark font-semibold"><span>SMTP Relay timeout.</span><button type="button" class="msh-reset underline">Dismiss</button></div>
      <div id="mshs-denied" class="hidden bg-surface-card border border-error/40 rounded-xl p-6 text-center"><strong class="text-navy block mb-1">Access Denied</strong>DevOps permission required.</div>
      <div id="mshs-expired" class="hidden bg-surface-card border border-warning/40 rounded-xl p-6 text-center"><strong class="text-navy block mb-2">Session Expired</strong><a href="../admin-login-mobile/AdminLoginMobile.html" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold inline-flex items-center">Sign In Again</a></div>
    </section>

    <main id="msh-main" class="p-3 flex flex-col gap-3 text-xs">
      <article class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex justify-between items-center"><div><strong class="text-navy block">MySQL 8.0 Database</strong><span class="text-on-surface-variant">4ms • 99.98% uptime</span></div><span class="inline-flex items-center whitespace-nowrap px-2 py-0.5 rounded bg-success-soft text-success font-bold">Operational</span></article>
      <article class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex justify-between items-center"><div><strong class="text-navy block">Disk Storage</strong><span class="text-on-surface-variant">82% used (8.2 / 10 GB)</span></div><span class="inline-flex items-center whitespace-nowrap px-2 py-0.5 rounded bg-warning-soft text-warning font-bold">Warning</span></article>
      <article class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex justify-between items-center"><div><strong class="text-navy block">SMTP Email Relay</strong><span class="text-on-surface-variant">12 bounces in 1h</span></div><span class="inline-flex items-center whitespace-nowrap px-2 py-0.5 rounded bg-error-soft text-error-dark font-bold">Error</span></article>
      <article class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex justify-between items-center"><div><strong class="text-navy block">Delhivery Webhook</strong><span class="text-on-surface-variant">No heartbeat 30m</span></div><span class="inline-flex items-center whitespace-nowrap px-2 py-0.5 rounded bg-surface text-on-surface font-bold border border-outline-variant">Unknown</span></article>
      <article class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex justify-between items-center"><div><strong class="text-navy block">Meta Conversions API</strong><span class="text-on-surface-variant">Add Pixel in Settings</span></div><span class="inline-flex items-center whitespace-nowrap px-2 py-0.5 rounded bg-info-soft text-info-dark font-bold">Not Configured</span></article>
    </main>

    <nav aria-label="Admin Mobile Navigation" style="padding-bottom: env(safe-area-inset-bottom, 0px);" class="fixed bottom-0 inset-x-0 z-40 bg-navy text-on-navy border-t border-gold/40 shadow-lg">
      <div class="grid grid-cols-5">
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">dashboard</span><span class="text-[11px]">Dashboard</span></a>
        <a href="../admin-orders-mobile/AdminOrdersMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">shopping_bag</span><span class="text-[11px]">Orders</span></a>
        <a href="../admin-products-mobile/AdminProductsMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">inventory_2</span><span class="text-[11px]">Products</span></a>
        <a href="../admin-notifications-mobile/AdminNotificationsMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">notifications</span><span class="text-[11px]">Alerts</span></a>
        <button type="button" id="msh-bottom-more" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-gold font-bold"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">menu</span><span class="text-[11px]">More</span></button>
      </div>
    </nav>
  </div>

  <script>
    (function () {
      const dr = document.getElementById('msh-drawer');
      document.getElementById('msh-drawer-open').addEventListener('click', () => dr.classList.remove('hidden'));
      document.getElementById('msh-bottom-more').addEventListener('click', () => dr.classList.remove('hidden'));
      document.getElementById('msh-drawer-close').addEventListener('click', () => dr.classList.add('hidden'));
      document.getElementById('msh-drawer-backdrop').addEventListener('click', () => dr.classList.add('hidden'));
      const main = document.getElementById('msh-main'), box = document.getElementById('msh-state-box'), sBtns = document.querySelectorAll('.mshs-btn');
      function setState(st) {
        sBtns.forEach(b => { const on = b.dataset.mshstate === st; b.classList.toggle('bg-gold', on); b.classList.toggle('text-on-gold', on); b.classList.toggle('bg-surface-card', !on); b.classList.toggle('text-navy', !on); });
        ['loading','empty','success','error','denied','expired'].forEach(k => document.getElementById('mshs-' + k).classList.add('hidden'));
        if (st === 'normal') { box.classList.add('hidden'); main.classList.remove('hidden'); }
        else { box.classList.remove('hidden'); document.getElementById('mshs-' + st).classList.remove('hidden'); main.classList.toggle('hidden', st !== 'success' && st !== 'error'); }
      }
      sBtns.forEach(b => b.addEventListener('click', () => setState(b.dataset.mshstate)));
      document.querySelectorAll('.msh-reset').forEach(b => b.addEventListener('click', () => setState('normal')));
      document.getElementById('msh-probe-btn').addEventListener('click', () => setState('success'));
    })();
  </script>


</body></html><?php } else { ?>
<?php $pageTitle = 'System Health — RR Enterprises Admin'; ?>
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
          <a href="system_health.php" class="sb-item flex items-center gap-3 px-3 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold font-title font-bold"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">monitor_heart</span><span class="sb-text">System Health</span></a>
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
            <span class="font-semibold text-navy" aria-current="page">System Health</span>
          </nav>
          <span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark text-[11px] font-bold">Demo data</span>
          <span class="px-2.5 py-1 rounded-full bg-info-soft text-info-dark text-[11px] font-semibold">RBAC: Owner / DevOps</span>
        </div>
        <button type="button" data-shconfirm="Run live health probe across all 6 services?" class="sh-confirm-trigger min-h-[44px] px-4 rounded-lg bg-gold text-on-gold text-xs font-bold">Run Diagnostics</button>
      </header>

      <div class="bg-surface-card border-b border-outline-variant px-6 py-2.5 flex flex-wrap items-center justify-between gap-3 text-xs">
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">State:</span>
          <button type="button" data-shstate="normal" class="shs-btn min-h-8 px-2.5 rounded-lg bg-gold text-on-gold font-bold">Active</button>
          <button type="button" data-shstate="loading" class="shs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Loading</button>
          <button type="button" data-shstate="empty" class="shs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Empty</button>
          <button type="button" data-shstate="success" class="shs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Success</button>
          <button type="button" data-shstate="error" class="shs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Error</button>
          <button type="button" data-shstate="denied" class="shs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Access Denied</button>
          <button type="button" data-shstate="expired" class="shs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Session Expired</button>
        </div>
      </div>

      <section id="sh-state-box" class="hidden p-6">
        <div id="shs-loading" class="hidden h-56 bg-surface-card border border-outline-variant rounded-xl animate-pulse"></div>
        <div id="shs-empty" class="hidden bg-surface-card border border-outline-variant rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-1">No Health Probes Configured</strong><button type="button" class="sh-reset mt-2 min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Reset</button></div>
        <div id="shs-success" class="hidden bg-success-soft border border-success/30 rounded-xl p-4 flex items-center justify-between text-xs text-success"><span class="font-semibold">Live diagnostics completed across 6 services.</span><button type="button" class="sh-reset underline font-bold">Dismiss</button></div>
        <div id="shs-error" class="hidden bg-error-soft border border-error/30 rounded-xl p-4 flex items-center justify-between text-xs text-error-dark"><span class="font-semibold">SMTP Relay probe timed out after 5,000ms.</span><button type="button" class="sh-reset underline font-bold">Dismiss</button></div>
        <div id="shs-denied" class="hidden bg-surface-card border border-error/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-1">Access Denied</strong>DevOps / Owner permission required.</div>
        <div id="shs-expired" class="hidden bg-surface-card border border-warning/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-2">Session Expired</strong><a href="../admin-login-desktop/AdminLoginDesktop.html" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold inline-flex items-center">Sign In Again</a></div>
      </section>

      <main id="sh-main" class="p-6 grid grid-cols-3 gap-4 text-xs">
        <article class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2">
          <div class="flex items-center justify-between"><strong class="text-navy text-sm">MySQL 8.0 Database</strong><span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full bg-success-soft text-success font-bold">Operational</span></div>
          <p class="text-on-surface-variant">Latency: 4ms • Connections: 18 / 150 • Uptime: 99.98%</p>
        </article>
        <article class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2">
          <div class="flex items-center justify-between"><strong class="text-navy text-sm">Razorpay Payment Gateway</strong><span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full bg-success-soft text-success font-bold">Operational</span></div>
          <p class="text-on-surface-variant">Webhook Verified • Avg API: 142ms</p>
        </article>
        <article class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2">
          <div class="flex items-center justify-between"><strong class="text-navy text-sm">Disk Storage (/uploads)</strong><span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full bg-warning-soft text-warning font-bold">Warning</span></div>
          <p class="text-on-surface-variant">82% used (8.2 GB / 10 GB) • Cleanup recommended</p>
        </article>
        <article class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2">
          <div class="flex items-center justify-between"><strong class="text-navy text-sm">SMTP Email Relay</strong><span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full bg-error-soft text-error-dark font-bold">Error</span></div>
          <p class="text-on-surface-variant">12 bounced emails in last 1h • Check SPF record</p>
        </article>
        <article class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2">
          <div class="flex items-center justify-between"><strong class="text-navy text-sm">Delhivery Webhook</strong><span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full bg-surface text-on-surface font-bold border border-outline-variant">Unknown</span></div>
          <p class="text-on-surface-variant">No heartbeat received in last 30 mins</p>
        </article>
        <article class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2">
          <div class="flex items-center justify-between"><strong class="text-navy text-sm">Meta Conversions API</strong><span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full bg-info-soft text-info-dark font-bold">Not Configured</span></div>
          <p class="text-on-surface-variant">Add Pixel ID &amp; Access Token in Settings → Marketing</p>
        </article>
      </main>
    </div>
  </div>

  <div id="sh-confirm-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="Confirm Diagnostics">
    <div class="fixed inset-0 bg-navy/60" id="sh-confirm-backdrop"></div>
    <div class="relative bg-surface-card border border-outline-variant rounded-xl max-w-md w-full p-5 shadow-xl flex flex-col gap-3 text-xs">
      <strong class="text-navy text-base">Run Live Diagnostics</strong>
      <p id="sh-confirm-msg" class="text-on-surface-variant"></p>
      <div class="flex justify-end gap-2 pt-2">
        <button type="button" id="sh-confirm-cancel" class="min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy font-semibold">Cancel</button>
        <button type="button" id="sh-confirm-ok" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Run Probe</button>
      </div>
    </div>
  </div>

  <script>
    (function () {
      const sb = document.getElementById('admin-sidebar');
      document.getElementById('sidebar-toggle').addEventListener('click', () => sb.classList.toggle('is-collapsed'));
      const main = document.getElementById('sh-main'), box = document.getElementById('sh-state-box'), sBtns = document.querySelectorAll('.shs-btn');
      function setState(st) {
        sBtns.forEach(b => { const on = b.dataset.shstate === st; b.classList.toggle('bg-gold', on); b.classList.toggle('text-on-gold', on); b.classList.toggle('bg-surface', !on); b.classList.toggle('text-navy', !on); });
        ['loading','empty','success','error','denied','expired'].forEach(k => document.getElementById('shs-' + k).classList.add('hidden'));
        if (st === 'normal') { box.classList.add('hidden'); main.classList.remove('hidden'); }
        else { box.classList.remove('hidden'); document.getElementById('shs-' + st).classList.remove('hidden'); main.classList.toggle('hidden', st !== 'success' && st !== 'error'); }
      }
      sBtns.forEach(b => b.addEventListener('click', () => setState(b.dataset.shstate)));
      document.querySelectorAll('.sh-reset').forEach(b => b.addEventListener('click', () => setState('normal')));
      const modal = document.getElementById('sh-confirm-modal'), msg = document.getElementById('sh-confirm-msg');
      document.querySelectorAll('.sh-confirm-trigger').forEach(b => b.addEventListener('click', () => { msg.textContent = b.dataset.shconfirm; modal.classList.remove('hidden'); }));
      document.getElementById('sh-confirm-cancel').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('sh-confirm-backdrop').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('sh-confirm-ok').addEventListener('click', () => { modal.classList.add('hidden'); setState('success'); });
    })();
  </script>


</body></html><?php } ?>