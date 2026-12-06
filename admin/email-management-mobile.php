<?php $pageTitle = 'Email Management — RR Enterprises Admin'; ?>
<?php include __DIR__ . '/../includes/admin/head-mobile-2.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-20 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">
    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm px-3 py-2 flex items-center justify-between gap-2">
      <div class="flex items-center gap-2 min-w-0">
        <button type="button" id="mem-drawer-open" aria-label="Open menu" class="w-11 h-11 rounded-lg text-navy inline-flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">menu</span></button>
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-8 w-8 rounded object-contain shrink-0">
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


</body></html>