<?php require_once __DIR__ . '/../includes/device.php'; ?>
<?php if (rr_is_mobile()) { ?>
<?php $pageTitle = 'Backup &amp; Restore — RR Enterprises Admin'; ?>
<?php include __DIR__ . '/../includes/admin/head-mobile-1.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-20 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">
    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm px-3 py-2 flex items-center justify-between gap-2">
      <div class="flex items-center gap-2 min-w-0">
        <button type="button" id="mbk-drawer-open" aria-label="Open menu" class="w-11 h-11 rounded-lg text-navy inline-flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">menu</span></button>
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrDdLPcag8QuyqWnftJVtWoBiVEMlV93khwNyHzAu1CFpErEAO_pYpbxfqgFLotY7dxqEl291l_dvOW-AuXIOEoUllTKuW0nNGjmCe3YlWyg94NzinbF14afJIEraE1BTex-aA1m8NZFtUYcxFRsOHnroeprXesL2PG6P3ylpT1laXzhbHj1T6KXeN5N6SdXaVhmPQTpDeOruls32JXz_qfp53-7uktAYkeu0vuFaBTwf6o9j1h-LijFIVSHBw" alt="RR Enterprises" class="h-8 w-8 rounded object-contain shrink-0">
        <span class="font-headline text-xs font-bold text-navy uppercase truncate">Backups</span>
      </div>
      <div class="flex items-center gap-1.5 shrink-0">
        <span class="px-2 py-0.5 rounded-full bg-gold-soft text-gold-dark text-[10px] font-bold">Demo data</span>
        <button type="button" data-mbkrestore="NEW" class="mbk-restore-trigger min-h-[44px] px-3 rounded-lg bg-gold text-on-gold text-xs font-bold">+ Snapshot</button>
      </div>
    </header>

    <div id="mbk-drawer" class="hidden fixed inset-0 z-50" role="dialog" aria-modal="true" aria-label="Admin Navigation Drawer">
      <div id="mbk-drawer-backdrop" class="fixed inset-0 bg-navy/60"></div>
      <nav class="relative w-72 max-w-[85vw] h-full bg-navy text-on-navy p-4 flex flex-col gap-2 overflow-y-auto">
        <div class="flex items-center justify-between border-b border-on-navy/15 pb-3"><span class="font-headline text-xs font-bold text-gold uppercase">Admin Panel</span><button type="button" id="mbk-drawer-close" aria-label="Close menu" class="w-11 h-11 rounded-lg text-on-navy inline-flex items-center justify-center"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">close</span></button></div>
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Dashboard</a>
        <a href="../admin-email-mobile/AdminEmailMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Email Management</a>
        <a href="../admin-notify-me-mobile/AdminNotifyMeMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Notify Me Requests</a>
        <a href="../admin-users-mobile/AdminUsersMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Users &amp; Security</a>
        <a href="../admin-audit-logs-mobile/AdminAuditLogsMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Audit Logs</a>
        <a href="backups.php" class="min-h-[44px] px-3 rounded-lg bg-gold text-on-gold font-bold flex items-center text-xs">Backup &amp; Restore</a>
        <a href="../admin-system-health-mobile/AdminSystemHealthMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">System Health</a>
        <a href="../admin-error-logs-mobile/AdminErrorLogsMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Error Logs</a>
        <a href="../admin-settings-mobile/AdminSettingsMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Business Settings</a>
        <a href="../admin-login-mobile/AdminLoginMobile.html" class="mt-auto min-h-[44px] px-3 rounded-lg bg-error text-on-error font-bold flex items-center text-xs">Logout</a>
      </nav>
    </div>

    <div class="px-3 pt-2 flex items-center justify-between gap-2 text-[11px]">
      <span class="px-2 py-0.5 rounded bg-error-soft text-error-dark font-bold">Owner Only</span>
      <span class="text-on-surface-variant">Re-auth + Recovery Backup</span>
    </div>

    <section class="px-3 pt-2 flex items-center gap-1.5 overflow-x-auto text-[11px]">
      <button type="button" data-mbkstate="normal" class="mbks-btn min-h-9 px-2.5 rounded-lg bg-gold text-on-gold font-bold whitespace-nowrap">Active</button>
      <button type="button" data-mbkstate="loading" class="mbks-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Loading</button>
      <button type="button" data-mbkstate="empty" class="mbks-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Empty</button>
      <button type="button" data-mbkstate="success" class="mbks-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Success</button>
      <button type="button" data-mbkstate="error" class="mbks-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Error</button>
      <button type="button" data-mbkstate="denied" class="mbks-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Denied</button>
      <button type="button" data-mbkstate="expired" class="mbks-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Expired</button>
    </section>

    <section id="mbk-state-box" class="hidden px-3 pt-3 text-xs">
      <div id="mbks-loading" class="hidden h-40 bg-surface-card border border-outline-variant rounded-xl animate-pulse"></div>
      <div id="mbks-empty" class="hidden bg-surface-card border border-outline-variant rounded-xl p-6 text-center"><strong class="text-navy block mb-1">No Snapshots</strong><button type="button" class="mbk-reset mt-2 min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Reset</button></div>
      <div id="mbks-success" class="hidden bg-success-soft border border-success/30 rounded-xl p-3 flex items-center justify-between text-success font-semibold"><span>Pre-restore backup created &amp; operation complete.</span><button type="button" class="mbk-reset underline">Dismiss</button></div>
      <div id="mbks-error" class="hidden bg-error-soft border border-error/30 rounded-xl p-3 flex items-center justify-between text-error-dark font-semibold"><span>Invalid Owner OTP.</span><button type="button" class="mbk-reset underline">Dismiss</button></div>
      <div id="mbks-denied" class="hidden bg-surface-card border border-error/40 rounded-xl p-6 text-center"><strong class="text-navy block mb-1">Owner Only</strong>Only Store Owner can manage backups.</div>
      <div id="mbks-expired" class="hidden bg-surface-card border border-warning/40 rounded-xl p-6 text-center"><strong class="text-navy block mb-2">Session Expired</strong><a href="../admin-login-mobile/AdminLoginMobile.html" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold inline-flex items-center">Sign In Again</a></div>
    </section>

    <main id="mbk-main" class="p-3 flex flex-col gap-3 text-xs">
      <div class="p-3 rounded-xl bg-warning-soft border border-warning/30 text-on-surface">Restoring creates an automatic recovery backup first and requires Owner OTP reauthentication.</div>

      <article class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex flex-col gap-2">
        <div class="flex justify-between items-start gap-2">
          <div><strong class="text-navy block">#BKP-20261206-001</strong><span class="text-on-surface-variant">1.68 GB • AES-256 • 00:00 IST</span></div>
          <span class="inline-flex items-center whitespace-nowrap px-2 py-0.5 rounded bg-success-soft text-success font-semibold">Verified</span>
        </div>
        <button type="button" data-mbkrestore="#BKP-20261206-001" class="mbk-restore-trigger min-h-[44px] rounded-lg border border-error text-error-dark font-bold">Restore (Re-Auth)</button>
      </article>
    </main>

    <nav aria-label="Admin Mobile Navigation" style="padding-bottom: env(safe-area-inset-bottom, 0px);" class="fixed bottom-0 inset-x-0 z-40 bg-navy text-on-navy border-t border-gold/40 shadow-lg">
      <div class="grid grid-cols-5">
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">dashboard</span><span class="text-[11px]">Dashboard</span></a>
        <a href="../admin-orders-mobile/AdminOrdersMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">shopping_bag</span><span class="text-[11px]">Orders</span></a>
        <a href="../admin-products-mobile/AdminProductsMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">inventory_2</span><span class="text-[11px]">Products</span></a>
        <a href="../admin-notifications-mobile/AdminNotificationsMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">notifications</span><span class="text-[11px]">Alerts</span></a>
        <button type="button" id="mbk-bottom-more" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-gold font-bold"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">menu</span><span class="text-[11px]">More</span></button>
      </div>
    </nav>
  </div>

  <div id="mbk-confirm-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="Owner Reauthentication">
    <div class="fixed inset-0 bg-navy/60" id="mbk-confirm-backdrop"></div>
    <div class="relative bg-surface-card border border-outline-variant rounded-xl w-full max-w-sm p-4 flex flex-col gap-3 text-xs">
      <strong class="text-navy text-sm">Owner Reauthentication</strong>
      <p id="mbk-confirm-msg" class="text-on-surface-variant"></p>
      <input type="password" value="••••••••" aria-label="Owner password" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm">
      <input type="text" placeholder="6-digit OTP" maxlength="6" aria-label="6-digit OTP" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm">
      <label class="flex items-center gap-2 text-navy font-semibold"><input type="checkbox" checked disabled> Auto pre-restore recovery backup</label>
      <div class="flex justify-end gap-2">
        <button type="button" id="mbk-confirm-cancel" class="min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy font-semibold">Cancel</button>
        <button type="button" id="mbk-confirm-ok" class="min-h-[44px] px-4 rounded-lg bg-error text-on-error font-bold">Verify</button>
      </div>
    </div>
  </div>

  <script>
    (function () {
      const dr = document.getElementById('mbk-drawer');
      document.getElementById('mbk-drawer-open').addEventListener('click', () => dr.classList.remove('hidden'));
      document.getElementById('mbk-bottom-more').addEventListener('click', () => dr.classList.remove('hidden'));
      document.getElementById('mbk-drawer-close').addEventListener('click', () => dr.classList.add('hidden'));
      document.getElementById('mbk-drawer-backdrop').addEventListener('click', () => dr.classList.add('hidden'));
      const main = document.getElementById('mbk-main'), box = document.getElementById('mbk-state-box'), sBtns = document.querySelectorAll('.mbks-btn');
      function setState(st) {
        sBtns.forEach(b => { const on = b.dataset.mbkstate === st; b.classList.toggle('bg-gold', on); b.classList.toggle('text-on-gold', on); b.classList.toggle('bg-surface-card', !on); b.classList.toggle('text-navy', !on); });
        ['loading','empty','success','error','denied','expired'].forEach(k => document.getElementById('mbks-' + k).classList.add('hidden'));
        if (st === 'normal') { box.classList.add('hidden'); main.classList.remove('hidden'); }
        else { box.classList.remove('hidden'); document.getElementById('mbks-' + st).classList.remove('hidden'); main.classList.toggle('hidden', st !== 'success' && st !== 'error'); }
      }
      sBtns.forEach(b => b.addEventListener('click', () => setState(b.dataset.mbkstate)));
      document.querySelectorAll('.mbk-reset').forEach(b => b.addEventListener('click', () => setState('normal')));
      const modal = document.getElementById('mbk-confirm-modal'), msg = document.getElementById('mbk-confirm-msg');
      document.querySelectorAll('.mbk-restore-trigger').forEach(b => b.addEventListener('click', () => { msg.textContent = b.dataset.mbkrestore === 'NEW' ? 'Create new encrypted snapshot?' : 'Restore ' + b.dataset.mbkrestore + ' with recovery backup?'; modal.classList.remove('hidden'); }));
      document.getElementById('mbk-confirm-cancel').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('mbk-confirm-backdrop').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('mbk-confirm-ok').addEventListener('click', () => { modal.classList.add('hidden'); setState('success'); });
    })();
  </script>


</body></html><?php } else { ?>
<?php $pageTitle = 'Backup &amp; Restore — RR Enterprises Admin'; ?>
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
          <a href="backups.php" class="sb-item flex items-center gap-3 px-3 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold font-title font-bold"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">backup</span><span class="sb-text">Backup &amp; Restore</span></a>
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
            <span class="font-semibold text-navy" aria-current="page">Backup &amp; Restore</span>
          </nav>
          <span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark text-[11px] font-bold">Demo data</span>
          <span class="px-2.5 py-1 rounded-full bg-error-soft text-error-dark text-[11px] font-bold">Owner Only • Re-Auth Required</span>
        </div>
        <button type="button" data-bkconfirm="Create full encrypted database + media snapshot now?" class="bk-confirm-trigger min-h-[44px] px-4 rounded-lg bg-gold text-on-gold text-xs font-bold">+ Create Snapshot Now</button>
      </header>

      <div class="bg-surface-card border-b border-outline-variant px-6 py-2.5 flex flex-wrap items-center justify-between gap-3 text-xs">
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">View:</span>
          <button type="button" data-bkview="list" class="bkv-btn min-h-8 px-3 rounded-lg bg-navy text-on-navy font-semibold">Snapshots (12)</button>
          <button type="button" data-bkview="detail" class="bkv-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Snapshot Manifest</button>
          <button type="button" data-bkview="schedule" class="bkv-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Schedule Settings</button>
        </div>
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">State:</span>
          <button type="button" data-bkstate="normal" class="bks-btn min-h-8 px-2.5 rounded-lg bg-gold text-on-gold font-bold">Active</button>
          <button type="button" data-bkstate="loading" class="bks-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Loading</button>
          <button type="button" data-bkstate="empty" class="bks-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Empty</button>
          <button type="button" data-bkstate="success" class="bks-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Success</button>
          <button type="button" data-bkstate="error" class="bks-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Error</button>
          <button type="button" data-bkstate="denied" class="bks-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Access Denied</button>
          <button type="button" data-bkstate="expired" class="bks-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Session Expired</button>
        </div>
      </div>

      <section id="bk-state-box" class="hidden p-6">
        <div id="bks-loading" class="hidden h-56 bg-surface-card border border-outline-variant rounded-xl animate-pulse"></div>
        <div id="bks-empty" class="hidden bg-surface-card border border-outline-variant rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-1">No Backups Available</strong><button type="button" class="bk-reset mt-2 min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Create First Backup</button></div>
        <div id="bks-success" class="hidden bg-success-soft border border-success/30 rounded-xl p-4 flex items-center justify-between text-xs text-success"><span class="font-semibold">Pre-restore recovery backup created and snapshot operation completed.</span><button type="button" class="bk-reset underline font-bold">Dismiss</button></div>
        <div id="bks-error" class="hidden bg-error-soft border border-error/30 rounded-xl p-4 flex items-center justify-between text-xs text-error-dark"><span class="font-semibold">Reauthentication failed: invalid password or expired 6-digit OTP.</span><button type="button" class="bk-reset underline font-bold">Dismiss</button></div>
        <div id="bks-denied" class="hidden bg-surface-card border border-error/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-1">Access Denied (Owner Only)</strong>Only the Store Owner account can create, download, or restore system backups.</div>
        <div id="bks-expired" class="hidden bg-surface-card border border-warning/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-2">Session Expired</strong><a href="../admin-login-desktop/AdminLoginDesktop.html" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold inline-flex items-center">Sign In Again</a></div>
      </section>

      <main id="bk-main" class="p-6 flex flex-col gap-5 text-xs">
        <section id="bkview-list" class="bkv-panel flex flex-col gap-4">
          <div class="bg-warning-soft border border-warning/30 rounded-xl p-4 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
              <span class="material-symbols-outlined text-[22px] text-warning" aria-hidden="true">shield_lock</span>
              <div><strong class="text-navy block">Owner-Only Recovery Protection Active</strong><span class="text-on-surface">Restoring any snapshot requires password + 6-digit OTP reauthentication and automatically creates a pre-restore recovery backup.</span></div>
            </div>
          </div>

          <div class="bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-navy text-on-navy">
                  <th class="bg-navy px-4 py-3 font-semibold">Snapshot ID &amp; Created</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Scope</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Size &amp; Encryption</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Status</th>
                  <th class="bg-navy px-4 py-3 font-semibold text-right">Actions</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline-variant">
                <tr class="hover:bg-surface">
                  <td class="px-4 py-3"><strong class="text-navy block">#BKP-20261206-001</strong><span class="text-on-surface-variant">06 Dec 2026, 00:00 IST (Auto)</span></td>
                  <td class="px-4 py-3">Full DB + Invoices + Product Media</td>
                  <td class="px-4 py-3">1.68 GB • AES-256</td>
                  <td class="px-4 py-3"><span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full bg-success-soft text-success font-semibold">Verified</span></td>
                  <td class="px-4 py-3 text-right space-x-2 font-semibold whitespace-nowrap">
                    <button type="button" class="bk-go-detail text-navy underline">Manifest</button>
                    <button type="button" class="bk-restore-trigger text-error-dark underline" data-bksnap="#BKP-20261206-001">Restore</button>
                  </td>
                </tr>
                <tr class="hover:bg-surface">
                  <td class="px-4 py-3"><strong class="text-navy block">#BKP-20261205-PRE</strong><span class="text-on-surface-variant">05 Dec 2026, 18:10 IST (Pre-Restore)</span></td>
                  <td class="px-4 py-3">Database Only</td>
                  <td class="px-4 py-3">312 MB • AES-256</td>
                  <td class="px-4 py-3"><span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full bg-info-soft text-info-dark font-semibold">Recovery Point</span></td>
                  <td class="px-4 py-3 text-right space-x-2 font-semibold whitespace-nowrap">
                    <button type="button" class="bk-go-detail text-navy underline">Manifest</button>
                    <button type="button" class="bk-restore-trigger text-error-dark underline" data-bksnap="#BKP-20261205-PRE">Restore</button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>

        <section id="bkview-detail" class="bkv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-6 max-w-2xl flex flex-col gap-3">
          <strong class="text-navy text-base">Snapshot Manifest • #BKP-20261206-001</strong>
          <p class="text-on-surface-variant">SHA-256: 4a91...e802 • Tables: 42 • Media Files: 142 • GST Invoices: 1,104</p>
          <button type="button" class="bk-restore-trigger self-start min-h-[44px] px-4 rounded-lg bg-error text-on-error font-bold" data-bksnap="#BKP-20261206-001">Restore This Snapshot</button>
        </section>

        <section id="bkview-schedule" class="bkv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-6 max-w-2xl flex flex-col gap-4">
          <h2 class="font-headline text-base font-bold text-navy">Automated Backup Schedule</h2>
          <div class="grid grid-cols-2 gap-4">
            <div><label class="block font-semibold text-navy mb-1">Frequency</label><select class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"><option>Daily at 00:00 IST</option><option>Every 12 Hours</option></select></div>
            <div><label class="block font-semibold text-navy mb-1">Retention (Snapshots)</label><input type="number" value="14" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
          </div>
          <button type="button" class="bk-save-btn self-end min-h-[44px] px-5 rounded-lg bg-gold text-on-gold font-bold">Save Schedule</button>
        </section>
      </main>
    </div>
  </div>

  <!-- Owner Reauthentication & Pre-Restore Modal -->
  <div id="bk-confirm-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="Owner Reauthentication">
    <div class="fixed inset-0 bg-navy/60" id="bk-confirm-backdrop"></div>
    <div class="relative bg-surface-card border border-outline-variant rounded-xl max-w-md w-full p-5 shadow-xl flex flex-col gap-3 text-xs">
      <strong class="text-navy text-base">Owner Reauthentication Required</strong>
      <p id="bk-confirm-msg" class="text-on-surface-variant">Confirm your Owner password and 6-digit OTP to proceed.</p>
      <div><label class="block font-semibold text-navy mb-1">Owner Password</label><input type="password" value="••••••••••••" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
      <div><label class="block font-semibold text-navy mb-1">6-Digit Email OTP</label><input type="text" placeholder="Enter 6-digit OTP" maxlength="6" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
      <label class="flex items-center gap-2 text-navy font-semibold"><input type="checkbox" checked disabled> Create pre-restore recovery backup automatically</label>
      <div class="flex justify-end gap-2 pt-2">
        <button type="button" id="bk-confirm-cancel" class="min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy font-semibold">Cancel</button>
        <button type="button" id="bk-confirm-ok" class="min-h-[44px] px-4 rounded-lg bg-error text-on-error font-bold">Verify &amp; Execute</button>
      </div>
    </div>
  </div>

  <script>
    (function () {
      const sb = document.getElementById('admin-sidebar');
      document.getElementById('sidebar-toggle').addEventListener('click', () => sb.classList.toggle('is-collapsed'));
      const views = document.querySelectorAll('.bkv-panel'), btns = document.querySelectorAll('.bkv-btn');
      function showView(v) {
        views.forEach(p => p.classList.toggle('hidden', p.id !== 'bkview-' + v));
        btns.forEach(b => { const on = b.dataset.bkview === v; b.classList.toggle('bg-navy', on); b.classList.toggle('text-on-navy', on); b.classList.toggle('bg-surface', !on); b.classList.toggle('text-navy', !on); });
      }
      btns.forEach(b => b.addEventListener('click', () => showView(b.dataset.bkview)));
      document.querySelectorAll('.bk-go-detail').forEach(b => b.addEventListener('click', () => showView('detail')));
      const main = document.getElementById('bk-main'), box = document.getElementById('bk-state-box'), sBtns = document.querySelectorAll('.bks-btn');
      function setState(st) {
        sBtns.forEach(b => { const on = b.dataset.bkstate === st; b.classList.toggle('bg-gold', on); b.classList.toggle('text-on-gold', on); b.classList.toggle('bg-surface', !on); b.classList.toggle('text-navy', !on); });
        ['loading','empty','success','error','denied','expired'].forEach(k => document.getElementById('bks-' + k).classList.add('hidden'));
        if (st === 'normal') { box.classList.add('hidden'); main.classList.remove('hidden'); }
        else { box.classList.remove('hidden'); document.getElementById('bks-' + st).classList.remove('hidden'); main.classList.toggle('hidden', st !== 'success' && st !== 'error'); }
      }
      sBtns.forEach(b => b.addEventListener('click', () => setState(b.dataset.bkstate)));
      document.querySelectorAll('.bk-reset').forEach(b => b.addEventListener('click', () => { setState('normal'); showView('list'); }));
      document.querySelector('.bk-save-btn').addEventListener('click', () => { setState('success'); showView('list'); });
      const modal = document.getElementById('bk-confirm-modal'), msg = document.getElementById('bk-confirm-msg');
      document.querySelectorAll('.bk-confirm-trigger').forEach(b => b.addEventListener('click', () => { msg.textContent = b.dataset.bkconfirm; modal.classList.remove('hidden'); }));
      document.querySelectorAll('.bk-restore-trigger').forEach(b => b.addEventListener('click', () => { msg.textContent = 'Restore snapshot ' + b.dataset.bksnap + '? A pre-restore recovery backup will be created first.'; modal.classList.remove('hidden'); }));
      document.getElementById('bk-confirm-cancel').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('bk-confirm-backdrop').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('bk-confirm-ok').addEventListener('click', () => { modal.classList.add('hidden'); setState('success'); });
    })();
  </script>


</body></html><?php } ?>