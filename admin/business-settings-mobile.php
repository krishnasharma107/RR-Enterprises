<?php $pageTitle = 'Business Settings — RR Enterprises Admin'; ?>
<?php include __DIR__ . '/../includes/admin/head-mobile-2.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-20 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">
    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm px-3 py-2 flex items-center justify-between gap-2">
      <div class="flex items-center gap-2 min-w-0">
        <button type="button" id="mst-drawer-open" aria-label="Open menu" class="w-11 h-11 rounded-lg text-navy inline-flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">menu</span></button>
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-8 w-8 rounded object-contain shrink-0">
        <span class="font-headline text-xs font-bold text-navy uppercase truncate">Settings</span>
      </div>
      <div class="flex items-center gap-1.5 shrink-0">
        <span class="px-2 py-0.5 rounded-full bg-gold-soft text-gold-dark text-[10px] font-bold">Demo data</span>
        <button type="button" id="mst-save-btn" class="min-h-[44px] px-3 rounded-lg bg-gold text-on-gold text-xs font-bold">Save</button>
      </div>
    </header>

    <div id="mst-drawer" class="hidden fixed inset-0 z-50" role="dialog" aria-modal="true" aria-label="Admin Navigation Drawer">
      <div id="mst-drawer-backdrop" class="fixed inset-0 bg-navy/60"></div>
      <nav class="relative w-72 max-w-[85vw] h-full bg-navy text-on-navy p-4 flex flex-col gap-2 overflow-y-auto">
        <div class="flex items-center justify-between border-b border-on-navy/15 pb-3"><span class="font-headline text-xs font-bold text-gold uppercase">Admin Panel</span><button type="button" id="mst-drawer-close" aria-label="Close menu" class="w-11 h-11 rounded-lg text-on-navy inline-flex items-center justify-center"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">close</span></button></div>
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Dashboard</a>
        <a href="../admin-email-mobile/AdminEmailMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Email Management</a>
        <a href="../admin-notify-me-mobile/AdminNotifyMeMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Notify Me Requests</a>
        <a href="../admin-users-mobile/AdminUsersMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Users &amp; Security</a>
        <a href="../admin-audit-logs-mobile/AdminAuditLogsMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Audit Logs</a>
        <a href="../admin-backup-mobile/AdminBackupMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Backup &amp; Restore</a>
        <a href="../admin-system-health-mobile/AdminSystemHealthMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">System Health</a>
        <a href="../admin-error-logs-mobile/AdminErrorLogsMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Error Logs</a>
        <a href="settings.php" class="min-h-[44px] px-3 rounded-lg bg-gold text-on-gold font-bold flex items-center text-xs">Business Settings</a>
        <a href="../admin-login-mobile/AdminLoginMobile.html" class="mt-auto min-h-[44px] px-3 rounded-lg bg-error text-on-error font-bold flex items-center text-xs">Logout</a>
      </nav>
    </div>

    <section class="px-3 pt-2 flex items-center gap-1.5 overflow-x-auto text-[11px]">
      <button type="button" data-msttab="general" class="mst-tab min-h-[44px] px-3 rounded-full bg-navy text-on-navy font-semibold whitespace-nowrap">General</button>
      <button type="button" data-msttab="store" class="mst-tab min-h-[44px] px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Store</button>
      <button type="button" data-msttab="shipping" class="mst-tab min-h-[44px] px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Shipping</button>
      <button type="button" data-msttab="payments" class="mst-tab min-h-[44px] px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Payments</button>
      <button type="button" data-msttab="tax" class="mst-tab min-h-[44px] px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Tax</button>
      <button type="button" data-msttab="auth" class="mst-tab min-h-[44px] px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Auth</button>
      <button type="button" data-msttab="returns" class="mst-tab min-h-[44px] px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Returns</button>
      <button type="button" data-msttab="invoice" class="mst-tab min-h-[44px] px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Invoice</button>
      <button type="button" data-msttab="notifications" class="mst-tab min-h-[44px] px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Notifications</button>
      <button type="button" data-msttab="marketing" class="mst-tab min-h-[44px] px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Marketing</button>
      <button type="button" data-msttab="seo" class="mst-tab min-h-[44px] px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">SEO</button>
      <button type="button" data-msttab="privacy" class="mst-tab min-h-[44px] px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Privacy</button>
    </section>

    <section class="px-3 pt-2 flex items-center gap-1.5 overflow-x-auto text-[11px]">
      <button type="button" data-mststate="normal" class="msts-btn min-h-9 px-2.5 rounded-lg bg-gold text-on-gold font-bold whitespace-nowrap">Active</button>
      <button type="button" data-mststate="loading" class="msts-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Loading</button>
      <button type="button" data-mststate="empty" class="msts-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Empty</button>
      <button type="button" data-mststate="success" class="msts-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Success</button>
      <button type="button" data-mststate="error" class="msts-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Error</button>
      <button type="button" data-mststate="denied" class="msts-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Denied</button>
      <button type="button" data-mststate="expired" class="msts-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Expired</button>
    </section>

    <section id="mst-state-box" class="hidden px-3 pt-3 text-xs">
      <div id="msts-loading" class="hidden h-40 bg-surface-card border border-outline-variant rounded-xl animate-pulse"></div>
      <div id="msts-empty" class="hidden bg-surface-card border border-outline-variant rounded-xl p-6 text-center"><strong class="text-navy block mb-1">No Overrides</strong><button type="button" class="mst-reset mt-2 min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Load Defaults</button></div>
      <div id="msts-success" class="hidden bg-success-soft border border-success/30 rounded-xl p-3 flex items-center justify-between text-success font-semibold"><span>Settings saved.</span><button type="button" class="mst-reset underline">Dismiss</button></div>
      <div id="msts-error" class="hidden bg-error-soft border border-error/30 rounded-xl p-3 flex items-center justify-between text-error-dark font-semibold"><span>Invalid GSTIN format.</span><button type="button" class="mst-reset underline">Dismiss</button></div>
      <div id="msts-denied" class="hidden bg-surface-card border border-error/40 rounded-xl p-6 text-center"><strong class="text-navy block mb-1">Access Denied</strong>Owner permission required.</div>
      <div id="msts-expired" class="hidden bg-surface-card border border-warning/40 rounded-xl p-6 text-center"><strong class="text-navy block mb-2">Session Expired</strong><a href="../admin-login-mobile/AdminLoginMobile.html" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold inline-flex items-center">Sign In Again</a></div>
    </section>

    <main id="mst-main" class="p-3 flex flex-col gap-3 text-xs">
      <section id="mstpanel-general" class="mst-panel bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3">
        <strong class="text-navy text-sm">General &amp; Contact</strong>
        <input type="text" value="RR Enterprises" aria-label="Business Name" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm">
        <input type="text" value="27AABCR1234F1Z5" aria-label="GSTIN" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm">
        <input type="text" value="+91 98200 11223" aria-label="WhatsApp" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm">
        <input type="text" value="Hello RR Enterprises, I need help with my order." aria-label="Default WhatsApp Message" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm">
      </section>
      <section id="mstpanel-store" class="mst-panel hidden bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3"><strong class="text-navy text-sm">Store</strong><input type="text" value="INR (₹)" disabled aria-label="Currency" class="min-h-[44px] rounded-lg border border-outline-variant bg-surface px-3 text-sm"></section>
      <section id="mstpanel-shipping" class="mst-panel hidden bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3"><strong class="text-navy text-sm">Shipping</strong><input type="number" value="79" aria-label="Standard charge" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm"><input type="number" value="1999" aria-label="Free shipping threshold" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm"></section>
      <section id="mstpanel-payments" class="mst-panel hidden bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3"><strong class="text-navy text-sm">Payments</strong><input type="text" value="rzp_live_••••••••••••91A2" aria-label="Razorpay Key" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm"><input type="number" value="49" aria-label="COD Fee" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm"></section>
      <section id="mstpanel-tax" class="mst-panel hidden bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3"><strong class="text-navy text-sm">Tax (GST 12%)</strong><input type="number" value="12" aria-label="GST %" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm"></section>
      <section id="mstpanel-auth" class="mst-panel hidden bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3"><strong class="text-navy text-sm">Authentication</strong><p class="text-on-surface-variant">6-digit OTP • 10 min expiry • 3 attempts • 15 min lock</p></section>
      <section id="mstpanel-returns" class="mst-panel hidden bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3"><strong class="text-navy text-sm">Returns</strong><input type="number" value="7" aria-label="Return window days" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm"></section>
      <section id="mstpanel-invoice" class="mst-panel hidden bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3"><strong class="text-navy text-sm">Invoice Prefix</strong><input type="text" value="RRE/26-27/" aria-label="Invoice Prefix" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm"></section>
      <section id="mstpanel-notifications" class="mst-panel hidden bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3"><strong class="text-navy text-sm">Notifications</strong><input type="text" value="owner@rrenterprises.in, ops@rrenterprises.in" aria-label="Admin Emails" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm"><input type="number" value="10" aria-label="Low stock threshold" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm"></section>
      <section id="mstpanel-marketing" class="mst-panel hidden bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3"><strong class="text-navy text-sm">Marketing</strong><input type="text" value="104829104829104" aria-label="Meta Pixel" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm"></section>
      <section id="mstpanel-seo" class="mst-panel hidden bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3"><strong class="text-navy text-sm">SEO Suffix</strong><input type="text" value=" | RR Enterprises" aria-label="Title Suffix" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm"></section>
      <section id="mstpanel-privacy" class="mst-panel hidden bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3"><strong class="text-navy text-sm">Privacy</strong><label class="flex items-center gap-2"><input type="checkbox" checked> Mask customer PII in admin views</label></section>
    </main>

    <nav aria-label="Admin Mobile Navigation" style="padding-bottom: env(safe-area-inset-bottom, 0px);" class="fixed bottom-0 inset-x-0 z-40 bg-navy text-on-navy border-t border-gold/40 shadow-lg">
      <div class="grid grid-cols-5">
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">dashboard</span><span class="text-[11px]">Dashboard</span></a>
        <a href="../admin-orders-mobile/AdminOrdersMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">shopping_bag</span><span class="text-[11px]">Orders</span></a>
        <a href="../admin-products-mobile/AdminProductsMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">inventory_2</span><span class="text-[11px]">Products</span></a>
        <a href="../admin-notifications-mobile/AdminNotificationsMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">notifications</span><span class="text-[11px]">Alerts</span></a>
        <button type="button" id="mst-bottom-more" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-gold font-bold"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">menu</span><span class="text-[11px]">More</span></button>
      </div>
    </nav>
  </div>

  <script>
    (function () {
      const dr = document.getElementById('mst-drawer');
      document.getElementById('mst-drawer-open').addEventListener('click', () => dr.classList.remove('hidden'));
      document.getElementById('mst-bottom-more').addEventListener('click', () => dr.classList.remove('hidden'));
      document.getElementById('mst-drawer-close').addEventListener('click', () => dr.classList.add('hidden'));
      document.getElementById('mst-drawer-backdrop').addEventListener('click', () => dr.classList.add('hidden'));
      const tabs = document.querySelectorAll('.mst-tab'), panels = document.querySelectorAll('.mst-panel');
      tabs.forEach(t => t.addEventListener('click', () => {
        const k = t.dataset.msttab;
        panels.forEach(p => p.classList.toggle('hidden', p.id !== 'mstpanel-' + k));
        tabs.forEach(x => { const on = x.dataset.msttab === k; x.classList.toggle('bg-navy', on); x.classList.toggle('text-on-navy', on); x.classList.toggle('bg-surface-card', !on); x.classList.toggle('text-navy', !on); });
      }));
      const main = document.getElementById('mst-main'), box = document.getElementById('mst-state-box'), sBtns = document.querySelectorAll('.msts-btn');
      function setState(st) {
        sBtns.forEach(b => { const on = b.dataset.mststate === st; b.classList.toggle('bg-gold', on); b.classList.toggle('text-on-gold', on); b.classList.toggle('bg-surface-card', !on); b.classList.toggle('text-navy', !on); });
        ['loading','empty','success','error','denied','expired'].forEach(k => document.getElementById('msts-' + k).classList.add('hidden'));
        if (st === 'normal') { box.classList.add('hidden'); main.classList.remove('hidden'); }
        else { box.classList.remove('hidden'); document.getElementById('msts-' + st).classList.remove('hidden'); main.classList.toggle('hidden', st !== 'success' && st !== 'error'); }
      }
      sBtns.forEach(b => b.addEventListener('click', () => setState(b.dataset.mststate)));
      document.querySelectorAll('.mst-reset').forEach(b => b.addEventListener('click', () => setState('normal')));
      document.getElementById('mst-save-btn').addEventListener('click', () => setState('success'));
    })();
  </script>


</body></html>