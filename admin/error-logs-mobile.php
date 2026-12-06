<?php $pageTitle = 'Error Logs — RR Enterprises Admin'; ?>
<?php include __DIR__ . '/../includes/admin/head-mobile-2.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-20 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">
    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm px-3 py-2 flex items-center justify-between gap-2">
      <div class="flex items-center gap-2 min-w-0">
        <button type="button" id="mel-drawer-open" aria-label="Open menu" class="w-11 h-11 rounded-lg text-navy inline-flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">menu</span></button>
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-8 w-8 rounded object-contain shrink-0">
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


</body></html>