<?php require_once __DIR__ . '/../includes/device.php'; ?>
<?php if (rr_is_mobile()) { ?>
<?php $pageTitle = 'Business Settings — RR Enterprises Admin'; ?>
<?php include __DIR__ . '/../includes/admin/head-mobile-1.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-20 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">
    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm px-3 py-2 flex items-center justify-between gap-2">
      <div class="flex items-center gap-2 min-w-0">
        <button type="button" id="mst-drawer-open" aria-label="Open menu" class="w-11 h-11 rounded-lg text-navy inline-flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">menu</span></button>
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrDdLPcag8QuyqWnftJVtWoBiVEMlV93khwNyHzAu1CFpErEAO_pYpbxfqgFLotY7dxqEl291l_dvOW-AuXIOEoUllTKuW0nNGjmCe3YlWyg94NzinbF14afJIEraE1BTex-aA1m8NZFtUYcxFRsOHnroeprXesL2PG6P3ylpT1laXzhbHj1T6KXeN5N6SdXaVhmPQTpDeOruls32JXz_qfp53-7uktAYkeu0vuFaBTwf6o9j1h-LijFIVSHBw" alt="RR Enterprises" class="h-8 w-8 rounded object-contain shrink-0">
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


</body></html><?php } else { ?>
<?php $pageTitle = 'Business Settings — RR Enterprises Admin'; ?>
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
          <a href="../admin-error-logs-desktop/AdminErrorLogsDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">bug_report</span><span class="sb-text">Error Logs</span></a>
          <a href="settings.php" class="sb-item flex items-center gap-3 px-3 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold font-title font-bold"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">settings</span><span class="sb-text">Business Settings</span></a>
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
            <span class="font-semibold text-navy" aria-current="page">Business Settings</span>
          </nav>
          <span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark text-[11px] font-bold">Demo data</span>
          <span class="px-2.5 py-1 rounded-full bg-info-soft text-info-dark text-[11px] font-semibold">RBAC: Owner / Super Admin</span>
        </div>
        <button type="button" id="st-save-top" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold text-xs font-bold">Save All Settings</button>
      </header>

      <!-- 12 Settings Tabs -->
      <div class="bg-surface-card border-b border-outline-variant px-6 py-2.5 flex flex-wrap items-center gap-1.5 text-xs">
        <button type="button" data-sttab="general" class="st-tab min-h-8 px-3 rounded-lg bg-navy text-on-navy font-semibold">General</button>
        <button type="button" data-sttab="store" class="st-tab min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Store</button>
        <button type="button" data-sttab="shipping" class="st-tab min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Shipping</button>
        <button type="button" data-sttab="payments" class="st-tab min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Payments</button>
        <button type="button" data-sttab="tax" class="st-tab min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Tax</button>
        <button type="button" data-sttab="auth" class="st-tab min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Authentication</button>
        <button type="button" data-sttab="returns" class="st-tab min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Returns</button>
        <button type="button" data-sttab="invoice" class="st-tab min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Invoice</button>
        <button type="button" data-sttab="notifications" class="st-tab min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Notifications</button>
        <button type="button" data-sttab="marketing" class="st-tab min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Marketing</button>
        <button type="button" data-sttab="seo" class="st-tab min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">SEO</button>
        <button type="button" data-sttab="privacy" class="st-tab min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Privacy</button>
      </div>

      <!-- 7 States -->
      <div class="bg-surface-card border-b border-outline-variant px-6 py-2 flex flex-wrap items-center gap-1.5 text-xs">
        <span class="font-bold text-navy mr-1">State:</span>
        <button type="button" data-ststate="normal" class="sts-btn min-h-8 px-2.5 rounded-lg bg-gold text-on-gold font-bold">Active</button>
        <button type="button" data-ststate="loading" class="sts-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Loading</button>
        <button type="button" data-ststate="empty" class="sts-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Empty</button>
        <button type="button" data-ststate="success" class="sts-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Success</button>
        <button type="button" data-ststate="error" class="sts-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Error</button>
        <button type="button" data-ststate="denied" class="sts-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Access Denied</button>
        <button type="button" data-ststate="expired" class="sts-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Session Expired</button>
      </div>

      <section id="st-state-box" class="hidden p-6">
        <div id="sts-loading" class="hidden h-56 bg-surface-card border border-outline-variant rounded-xl animate-pulse"></div>
        <div id="sts-empty" class="hidden bg-surface-card border border-outline-variant rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-1">No Custom Overrides</strong><button type="button" class="st-reset mt-2 min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Load Defaults</button></div>
        <div id="sts-success" class="hidden bg-success-soft border border-success/30 rounded-xl p-4 flex items-center justify-between text-xs text-success"><span class="font-semibold">Business settings saved and audit-logged.</span><button type="button" class="st-reset underline font-bold">Dismiss</button></div>
        <div id="sts-error" class="hidden bg-error-soft border border-error/30 rounded-xl p-4 flex items-center justify-between text-xs text-error-dark"><span class="font-semibold">Invalid GSTIN checksum or WhatsApp number format.</span><button type="button" class="st-reset underline font-bold">Dismiss</button></div>
        <div id="sts-denied" class="hidden bg-surface-card border border-error/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-1">Access Denied</strong>Owner / Super Admin permission required.</div>
        <div id="sts-expired" class="hidden bg-surface-card border border-warning/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-2">Session Expired</strong><a href="../admin-login-desktop/AdminLoginDesktop.html" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold inline-flex items-center">Sign In Again</a></div>
      </section>

      <main id="st-main" class="p-6 max-w-4xl text-xs">
        <section id="stpanel-general" class="st-panel bg-surface-card border border-outline-variant rounded-xl p-6 flex flex-col gap-4">
          <h2 class="font-headline text-base font-bold text-navy">General &amp; Brand Identity</h2>
          <div class="grid grid-cols-2 gap-4">
            <div><label class="block font-semibold text-navy mb-1">Business Name</label><input type="text" value="RR Enterprises" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
            <div><label class="block font-semibold text-navy mb-1">GSTIN</label><input type="text" value="27AABCR1234F1Z5" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
            <div><label class="block font-semibold text-navy mb-1">Support Phone</label><input type="text" value="+91 98200 11223" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
            <div><label class="block font-semibold text-navy mb-1">Support Email</label><input type="email" value="support@rrenterprises.in" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
            <div><label class="block font-semibold text-navy mb-1">WhatsApp Number</label><input type="text" value="+91 98200 11223" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
            <div><label class="block font-semibold text-navy mb-1">Default WhatsApp Message</label><input type="text" value="Hello RR Enterprises, I need help with my uniform order." class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
            <div><label class="block font-semibold text-navy mb-1">Logo Asset</label><input type="text" value="/images/brand_anchor_logo.jpg" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
            <div><label class="block font-semibold text-navy mb-1">Favicon Asset</label><input type="text" value="/images/favicon.ico" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
            <div class="col-span-2"><label class="block font-semibold text-navy mb-1">Registered Address</label><input type="text" value="42 Naval Dockyard Road, Fort, Mumbai 400001, Maharashtra" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
          </div>
        </section>

        <section id="stpanel-store" class="st-panel hidden bg-surface-card border border-outline-variant rounded-xl p-6 flex flex-col gap-4">
          <h2 class="font-headline text-base font-bold text-navy">Storefront Preferences</h2>
          <div class="grid grid-cols-2 gap-4">
            <div><label class="block font-semibold text-navy mb-1">Currency</label><input type="text" value="INR (₹)" disabled class="w-full min-h-[44px] rounded-lg border border-outline-variant bg-surface px-3"></div>
            <div><label class="block font-semibold text-navy mb-1">Maintenance Mode</label><select class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"><option>Live (Public)</option><option>Maintenance Banner</option></select></div>
          </div>
        </section>

        <section id="stpanel-shipping" class="st-panel hidden bg-surface-card border border-outline-variant rounded-xl p-6 flex flex-col gap-4">
          <h2 class="font-headline text-base font-bold text-navy">Shipping &amp; Pincode Rules</h2>
          <div class="grid grid-cols-3 gap-4">
            <div><label class="block font-semibold text-navy mb-1">Standard Charge (₹)</label><input type="number" value="79" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
            <div><label class="block font-semibold text-navy mb-1">Free Shipping Above (₹)</label><input type="number" value="1999" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
            <div><label class="block font-semibold text-navy mb-1">Serviceable Pincodes</label><input type="text" value="19,240+ Pan-India" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
          </div>
        </section>

        <section id="stpanel-payments" class="st-panel hidden bg-surface-card border border-outline-variant rounded-xl p-6 flex flex-col gap-4">
          <h2 class="font-headline text-base font-bold text-navy">Payments &amp; COD Fee</h2>
          <div class="grid grid-cols-2 gap-4">
            <div><label class="block font-semibold text-navy mb-1">Razorpay Key ID (Masked)</label><input type="text" value="rzp_live_••••••••••••91A2" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
            <div><label class="block font-semibold text-navy mb-1">Razorpay Key Secret (Masked)</label><input type="password" value="••••••••••••••••••••" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
            <div><label class="block font-semibold text-navy mb-1">COD Handling Fee (₹)</label><input type="number" value="49" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
          </div>
        </section>

        <section id="stpanel-tax" class="st-panel hidden bg-surface-card border border-outline-variant rounded-xl p-6 flex flex-col gap-4">
          <h2 class="font-headline text-base font-bold text-navy">GST &amp; Tax Slabs</h2>
          <div class="grid grid-cols-2 gap-4">
            <div><label class="block font-semibold text-navy mb-1">Default GST Rate (%)</label><input type="number" value="12" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
            <div><label class="block font-semibold text-navy mb-1">Prices Inclusive of GST</label><select class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"><option>Yes (GST Inclusive)</option><option>Exclusive</option></select></div>
          </div>
        </section>

        <section id="stpanel-auth" class="st-panel hidden bg-surface-card border border-outline-variant rounded-xl p-6 flex flex-col gap-4">
          <h2 class="font-headline text-base font-bold text-navy">Authentication &amp; OTP Policy</h2>
          <div class="grid grid-cols-2 gap-4">
            <div><label class="block font-semibold text-navy mb-1">OTP Length</label><input type="text" value="6-Digit Numeric OTP" disabled class="w-full min-h-[44px] rounded-lg border border-outline-variant bg-surface px-3"></div>
            <div><label class="block font-semibold text-navy mb-1">OTP Expiry (Minutes)</label><input type="number" value="10" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
            <div><label class="block font-semibold text-navy mb-1">Max Failed Attempts</label><input type="number" value="3" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
            <div><label class="block font-semibold text-navy mb-1">Lockout Duration (Minutes)</label><input type="number" value="15" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
          </div>
        </section>

        <section id="stpanel-returns" class="st-panel hidden bg-surface-card border border-outline-variant rounded-xl p-6 flex flex-col gap-4">
          <h2 class="font-headline text-base font-bold text-navy">Returns &amp; Exchanges</h2>
          <div><label class="block font-semibold text-navy mb-1">Return / Size Exchange Window (Days)</label><input type="number" value="7" class="w-full max-w-xs min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
        </section>

        <section id="stpanel-invoice" class="st-panel hidden bg-surface-card border border-outline-variant rounded-xl p-6 flex flex-col gap-4">
          <h2 class="font-headline text-base font-bold text-navy">GST Invoice Numbering</h2>
          <div class="grid grid-cols-2 gap-4">
            <div><label class="block font-semibold text-navy mb-1">Invoice Prefix</label><input type="text" value="RRE/26-27/" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
            <div><label class="block font-semibold text-navy mb-1">Authorized Signatory</label><input type="text" value="RR Enterprises Accounts" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
          </div>
        </section>

        <section id="stpanel-notifications" class="st-panel hidden bg-surface-card border border-outline-variant rounded-xl p-6 flex flex-col gap-4">
          <h2 class="font-headline text-base font-bold text-navy">Admin Notifications &amp; Stock Alerts</h2>
          <div class="grid grid-cols-2 gap-4">
            <div><label class="block font-semibold text-navy mb-1">Admin Alert Emails (Comma Separated)</label><input type="text" value="owner@rrenterprises.in, ops@rrenterprises.in" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
            <div><label class="block font-semibold text-navy mb-1">Low Stock Threshold (Units)</label><input type="number" value="10" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
          </div>
        </section>

        <section id="stpanel-marketing" class="st-panel hidden bg-surface-card border border-outline-variant rounded-xl p-6 flex flex-col gap-4">
          <h2 class="font-headline text-base font-bold text-navy">Marketing &amp; Social Links</h2>
          <div class="grid grid-cols-2 gap-4">
            <div><label class="block font-semibold text-navy mb-1">Meta Pixel ID</label><input type="text" value="104829104829104" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
            <div><label class="block font-semibold text-navy mb-1">Instagram URL</label><input type="text" value="https://instagram.com/rrenterprises" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
          </div>
        </section>

        <section id="stpanel-seo" class="st-panel hidden bg-surface-card border border-outline-variant rounded-xl p-6 flex flex-col gap-4">
          <h2 class="font-headline text-base font-bold text-navy">Global SEO Defaults</h2>
          <div><label class="block font-semibold text-navy mb-1">Default Title Suffix</label><input type="text" value=" | RR Enterprises" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
        </section>

        <section id="stpanel-privacy" class="st-panel hidden bg-surface-card border border-outline-variant rounded-xl p-6 flex flex-col gap-4">
          <h2 class="font-headline text-base font-bold text-navy">Privacy &amp; Data Masking</h2>
          <label class="flex items-center gap-2 font-semibold text-navy"><input type="checkbox" checked> Mask customer PII (email, phone, IP) in non-Owner admin views</label>
        </section>
      </main>
    </div>
  </div>

  <script>
    (function () {
      const sb = document.getElementById('admin-sidebar');
      document.getElementById('sidebar-toggle').addEventListener('click', () => sb.classList.toggle('is-collapsed'));
      const tabs = document.querySelectorAll('.st-tab'), panels = document.querySelectorAll('.st-panel');
      tabs.forEach(t => t.addEventListener('click', () => {
        const k = t.dataset.sttab;
        panels.forEach(p => p.classList.toggle('hidden', p.id !== 'stpanel-' + k));
        tabs.forEach(x => { const on = x.dataset.sttab === k; x.classList.toggle('bg-navy', on); x.classList.toggle('text-on-navy', on); x.classList.toggle('bg-surface', !on); x.classList.toggle('text-navy', !on); });
      }));
      const main = document.getElementById('st-main'), box = document.getElementById('st-state-box'), sBtns = document.querySelectorAll('.sts-btn');
      function setState(st) {
        sBtns.forEach(b => { const on = b.dataset.ststate === st; b.classList.toggle('bg-gold', on); b.classList.toggle('text-on-gold', on); b.classList.toggle('bg-surface', !on); b.classList.toggle('text-navy', !on); });
        ['loading','empty','success','error','denied','expired'].forEach(k => document.getElementById('sts-' + k).classList.add('hidden'));
        if (st === 'normal') { box.classList.add('hidden'); main.classList.remove('hidden'); }
        else { box.classList.remove('hidden'); document.getElementById('sts-' + st).classList.remove('hidden'); main.classList.toggle('hidden', st !== 'success' && st !== 'error'); }
      }
      sBtns.forEach(b => b.addEventListener('click', () => setState(b.dataset.ststate)));
      document.querySelectorAll('.st-reset').forEach(b => b.addEventListener('click', () => setState('normal')));
      document.getElementById('st-save-top').addEventListener('click', () => setState('success'));
    })();
  </script>


</body></html><?php } ?>