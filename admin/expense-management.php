<?php require_once __DIR__ . '/../includes/device.php'; ?>
<?php if (rr_is_mobile()) { ?>
<?php $pageTitle = 'Expense Management — RR Enterprises Admin'; ?>
<?php include __DIR__ . '/../includes/admin/head-mobile-1.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-20 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">
    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm px-3 py-2 flex items-center justify-between gap-2">
      <div class="flex items-center gap-2 min-w-0">
        <button type="button" id="m-drawer-open" aria-label="Open menu" class="w-11 h-11 rounded-lg text-navy inline-flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">menu</span></button>
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrDdLPcag8QuyqWnftJVtWoBiVEMlV93khwNyHzAu1CFpErEAO_pYpbxfqgFLotY7dxqEl291l_dvOW-AuXIOEoUllTKuW0nNGjmCe3YlWyg94NzinbF14afJIEraE1BTex-aA1m8NZFtUYcxFRsOHnroeprXesL2PG6P3ylpT1laXzhbHj1T6KXeN5N6SdXaVhmPQTpDeOruls32JXz_qfp53-7uktAYkeu0vuFaBTwf6o9j1h-LijFIVSHBw" alt="RR Enterprises" class="h-8 w-8 rounded object-contain shrink-0">
        <span class="font-headline text-xs font-bold text-navy uppercase truncate">Expenses</span>
      </div>
      <div class="flex items-center gap-1.5 shrink-0">
        <span class="px-2 py-0.5 rounded-full bg-gold-soft text-gold-dark text-[10px] font-bold">Demo data</span>
        <button type="button" data-view="create" class="mv-btn min-h-[44px] px-3 rounded-lg bg-gold text-on-gold text-xs font-bold">+ Add</button>
      </div>
    </header>

    <div id="m-drawer" class="hidden fixed inset-0 z-50" role="dialog" aria-modal="true" aria-label="Admin Navigation Drawer">
      <div id="m-drawer-backdrop" class="fixed inset-0 bg-navy/60"></div>
      <nav class="relative w-72 max-w-[85vw] min-h-[884px] bg-navy text-on-navy p-4 flex flex-col gap-2 overflow-y-auto" data-stitch-vh="min-h-[884px]===min-h-screen">
        <div class="flex items-center justify-between border-b border-on-navy/15 pb-3"><span class="font-headline text-xs font-bold text-gold uppercase">Admin Panel</span><button type="button" id="m-drawer-close" aria-label="Close menu" class="w-11 h-11 rounded-lg text-on-navy inline-flex items-center justify-center"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">close</span></button></div>
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Dashboard</a>
        <a href="expenses.php" class="min-h-[44px] px-3 rounded-lg bg-gold text-on-gold font-bold flex items-center text-xs">Expenses</a>
        <a href="../admin-referrals-mobile/AdminReferralsMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Referrals</a>
        <a href="../admin-login-mobile/AdminLoginMobile.html" class="mt-auto min-h-[44px] px-3 rounded-lg bg-error text-on-error font-bold flex items-center text-xs">Logout</a>
      </nav>
    </div>

    <div class="bg-warning-soft border-b border-warning/30 px-3 py-2 flex items-start gap-2 text-[11px] text-warning font-semibold">
      <span class="material-symbols-outlined text-[16px] shrink-0 mt-0.5" aria-hidden="true">science</span>
      <span>Phase 2 module: disabled in production until backend and security testing is complete.</span>
    </div>

    <section class="px-3 pt-2 flex items-center gap-1.5 overflow-x-auto text-[11px]">
      <button type="button" data-view="list" class="mv-btn min-h-[44px] px-3 rounded-full bg-navy text-on-navy font-semibold whitespace-nowrap">Expenses</button>
      <button type="button" data-view="detail" class="mv-btn min-h-[44px] px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Receipt</button>
      <button type="button" data-view="create" class="mv-btn min-h-[44px] px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Add</button>
    </section>

    <section class="px-3 pt-2 flex items-center gap-1.5 overflow-x-auto text-[11px]">
      <button type="button" data-state="normal" class="ms-btn min-h-9 px-2.5 rounded-lg bg-gold text-on-gold font-bold whitespace-nowrap">Active</button>
      <button type="button" data-state="loading" class="ms-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Loading</button>
      <button type="button" data-state="empty" class="ms-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Empty</button>
      <button type="button" data-state="success" class="ms-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Success</button>
      <button type="button" data-state="error" class="ms-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Error</button>
      <button type="button" data-state="denied" class="ms-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Denied</button>
    </section>

    <section id="m-state-box" class="hidden px-3 pt-3 text-xs">
      <div id="mst-loading" class="hidden h-40 bg-surface-card border border-outline-variant rounded-xl animate-pulse"></div>
      <div id="mst-empty" class="hidden bg-surface-card border border-outline-variant rounded-xl p-6 text-center"><strong class="text-navy block mb-1">No Expenses Found</strong><button type="button" class="mst-reset mt-2 min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Reset</button></div>
      <div id="mst-success" class="hidden bg-success-soft border border-success/30 rounded-xl p-3 flex items-center justify-between text-success font-semibold"><span>Expense saved &amp; synced to P&amp;L.</span><button type="button" class="mst-reset underline">Dismiss</button></div>
      <div id="mst-error" class="hidden bg-error-soft border border-error/30 rounded-xl p-3 flex items-center justify-between text-error-dark font-semibold"><span>Receipt upload failed.</span><button type="button" class="mst-reset underline">Dismiss</button></div>
      <div id="mst-denied" class="hidden bg-surface-card border border-error/40 rounded-xl p-6 text-center"><strong class="text-navy block mb-1">Access Denied</strong>Accounts permission required.</div>
    </section>

    <main id="m-main" class="p-3 flex flex-col gap-3 text-xs">
      <section id="mview-list" class="mv-panel flex flex-col gap-3">
        <div class="grid grid-cols-2 gap-2.5">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-3"><span class="text-on-surface-variant text-[11px] block">Total (Nov)</span><strong class="text-base text-navy tabular-nums">₹2,35,640</strong></div>
          <div class="bg-surface-card border border-outline-variant rounded-xl p-3"><span class="text-on-surface-variant text-[11px] block">Pending</span><strong class="text-base text-warning tabular-nums">₹18,400</strong></div>
        </div>
        <article class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex flex-col gap-2">
          <div class="flex justify-between items-start gap-2">
            <div><strong class="text-navy block">Corrugated Uniform Boxes</strong><span class="text-on-surface-variant">Operational • ₹18,400</span></div>
            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-warning-soft text-warning font-semibold whitespace-nowrap"><span class="material-symbols-outlined text-[13px]" aria-hidden="true">hourglass_top</span>Pending</span>
          </div>
          <div class="flex justify-between pt-2 border-t border-outline-variant font-semibold">
            <span class="text-on-surface-variant">inv_box_nov26.pdf</span>
            <button type="button" class="m-go-detail text-navy underline">Receipt</button>
          </div>
        </article>
      </section>

      <section id="mview-detail" class="mv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3">
        <strong class="text-navy text-sm">Expense #EXP-3091</strong>
        <p class="text-on-surface-variant">Synced to P&amp;L Operating Expenses without double counting.</p>
        <button type="button" class="m-go-list min-h-[44px] rounded-lg border border-outline-variant text-navy font-semibold">Back to Expenses</button>
      </section>

      <section id="mview-create" class="mv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3">
        <h2 class="font-headline text-base font-bold text-navy">Record Expense</h2>
        <input type="text" value="Warehouse Tape &amp; Polybags" aria-label="Expense title" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm">
        <input type="number" value="4200" aria-label="Amount" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm">
        <button type="button" class="m-save-btn min-h-[44px] rounded-lg bg-gold text-on-gold font-bold">Save Expense</button>
      </section>
    </main>

    <nav aria-label="Admin Mobile Navigation" style="padding-bottom: env(safe-area-inset-bottom, 0px);" class="fixed bottom-0 inset-x-0 z-40 bg-navy text-on-navy border-t border-gold/40 shadow-lg">
      <div class="grid grid-cols-5">
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">dashboard</span><span class="text-[11px]">Dashboard</span></a>
        <a href="../admin-orders-mobile/AdminOrdersMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">shopping_bag</span><span class="text-[11px]">Orders</span></a>
        <a href="../admin-products-mobile/AdminProductsMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">inventory_2</span><span class="text-[11px]">Products</span></a>
        <a href="../admin-notifications-mobile/AdminNotificationsMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">notifications</span><span class="text-[11px]">Alerts</span></a>
        <button type="button" id="m-bottom-more" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-gold font-bold"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">menu</span><span class="text-[11px]">More</span></button>
      </div>
    </nav>
  </div>

  <script>
    (function () {
      var drw = document.getElementById('m-drawer');
      function openD() { drw.classList.remove('hidden'); }
      function closeD() { drw.classList.add('hidden'); }
      document.getElementById('m-drawer-open').addEventListener('click', openD);
      document.getElementById('m-bottom-more').addEventListener('click', openD);
      document.getElementById('m-drawer-close').addEventListener('click', closeD);
      document.getElementById('m-drawer-backdrop').addEventListener('click', closeD);

      var vBtns = document.querySelectorAll('.mv-btn'), vPanels = document.querySelectorAll('.mv-panel');
      function showView(v) {
        vPanels.forEach(function (p) { p.classList.toggle('hidden', p.id !== 'mview-' + v); });
        vBtns.forEach(function (b) {
          var on = b.getAttribute('data-view') === v;
          b.classList.toggle('bg-navy', on); b.classList.toggle('text-on-navy', on);
          b.classList.toggle('bg-surface-card', !on); b.classList.toggle('border', !on);
        });
      }
      vBtns.forEach(function (b) { b.addEventListener('click', function () { showState('normal'); showView(b.getAttribute('data-view')); }); });
      document.querySelectorAll('.m-go-detail').forEach(function (b) { b.addEventListener('click', function () { showView('detail'); }); });
      document.querySelectorAll('.m-go-list').forEach(function (b) { b.addEventListener('click', function () { showView('list'); }); });

      var sBtns = document.querySelectorAll('.ms-btn'), sBox = document.getElementById('m-state-box'), mainEl = document.getElementById('m-main');
      function showState(st) {
        sBtns.forEach(function (b) {
          var on = b.getAttribute('data-state') === st;
          b.classList.toggle('bg-gold', on); b.classList.toggle('text-on-gold', on);
          b.classList.toggle('bg-surface-card', !on); b.classList.toggle('border', !on);
        });
        ['loading', 'empty', 'success', 'error', 'denied'].forEach(function (k) { document.getElementById('mst-' + k).classList.add('hidden'); });
        if (st === 'normal') { sBox.classList.add('hidden'); mainEl.classList.remove('hidden'); return; }
        sBox.classList.remove('hidden');
        document.getElementById('mst-' + st).classList.remove('hidden');
        mainEl.classList.toggle('hidden', st !== 'success' && st !== 'error');
      }
      sBtns.forEach(function (b) { b.addEventListener('click', function () { showState(b.getAttribute('data-state')); }); });
      document.querySelectorAll('.mst-reset').forEach(function (b) { b.addEventListener('click', function () { showState('normal'); }); });
      document.querySelectorAll('.m-save-btn').forEach(function (b) { b.addEventListener('click', function () { showView('list'); showState('success'); }); });
    })();
  </script>


</body></html><?php } else { ?>
<?php $pageTitle = 'Expense Management — RR Enterprises Admin'; ?>
<?php include __DIR__ . '/../includes/admin/head-desktop-1.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[1024px] antialiased" data-stitch-vh="min-h-[1024px]===min-h-screen">
  <div class="min-h-[1024px] flex overflow-x-hidden" data-stitch-vh="min-h-[1024px]===min-h-screen">
    <aside id="admin-sidebar" class="w-[260px] shrink-0 bg-navy text-on-navy flex flex-col border-r border-gold/20 transition-all duration-200 sticky top-0 min-h-[1024px]" data-stitch-vh="min-h-[1024px]===min-h-screen">
      <div class="px-4 py-4 border-b border-on-navy/10 flex items-center gap-3">
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrDdLPcag8QuyqWnftJVtWoBiVEMlV93khwNyHzAu1CFpErEAO_pYpbxfqgFLotY7dxqEl291l_dvOW-AuXIOEoUllTKuW0nNGjmCe3YlWyg94NzinbF14afJIEraE1BTex-aA1m8NZFtUYcxFRsOHnroeprXesL2PG6P3ylpT1laXzhbHj1T6KXeN5N6SdXaVhmPQTpDeOruls32JXz_qfp53-7uktAYkeu0vuFaBTwf6o9j1h-LijFIVSHBw" alt="RR Enterprises" class="h-10 w-10 object-contain rounded bg-surface-card p-0.5 shrink-0">
        <div class="sb-text flex flex-col"><span class="font-headline text-xs font-bold tracking-wider text-gold uppercase">ADMIN PANEL</span><span class="text-[11px] text-on-navy/70">RR Enterprises</span></div>
      </div>
      <nav aria-label="Admin Navigation" class="flex-1 overflow-y-auto px-3 py-4 flex flex-col gap-3 text-xs">
        <div>
          <p class="sb-group-hdr px-2.5 mb-1 text-[10px] font-bold tracking-wider uppercase text-on-navy/50">Core</p>
          <a href="../admin-dashboard-desktop/AdminDashboardDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">dashboard</span><span class="sb-text">Dashboard</span></a>
        </div>
        <div>
          <p class="sb-group-hdr px-2.5 mb-1 text-[10px] font-bold tracking-wider uppercase text-on-navy/50">COMING SOON (PHASE 2)</p>
          <a href="../admin-advanced-analytics-desktop/AdminAdvancedAnalyticsDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">monitoring</span><span class="sb-text">Advanced Analytics</span></a>
          <a href="../admin-profit-loss-desktop/AdminProfitLossDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">account_balance</span><span class="sb-text">Profit &amp; Loss</span></a>
          <a href="../admin-marketing-desktop/AdminMarketingDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">campaign</span><span class="sb-text">Marketing</span></a>
          <a href="../admin-projects-desktop/AdminProjectsDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">view_kanban</span><span class="sb-text">Projects</span></a>
          <a href="../admin-employees-desktop/AdminEmployeesDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">badge</span><span class="sb-text">Employees</span></a>
          <a href="../admin-suppliers-desktop/AdminSuppliersDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">local_shipping</span><span class="sb-text">Suppliers</span></a>
          <a href="expenses.php" class="sb-item flex items-center gap-3 px-3 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold font-title font-bold"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">receipt_long</span><span class="sb-text">Expenses</span></a>
          <a href="../admin-referrals-desktop/AdminReferralsDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">group_add</span><span class="sb-text">Referrals</span></a>
          <a href="../admin-abandoned-carts-desktop/AdminAbandonedCartsDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">remove_shopping_cart</span><span class="sb-text">Abandoned Carts</span></a>
          <a href="../admin-whatsapp-automation-desktop/AdminWhatsappAutomationDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">chat</span><span class="sb-text">WhatsApp API</span></a>
          <a href="../admin-courier-api-desktop/AdminCourierApiDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">package_2</span><span class="sb-text">Courier API</span></a>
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
            <span class="font-semibold text-navy" aria-current="page">Expense Management</span>
          </nav>
          <span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark text-[11px] font-bold">Demo data</span>
          <span class="px-2.5 py-1 rounded-full bg-info-soft text-info-dark text-[11px] font-semibold">RBAC: Owner / Accounts</span>
        </div>
        <div class="flex items-center gap-2">
          <button type="button" data-confirm="Export Monthly Expense Ledger CSV?" class="confirm-trigger min-h-[44px] px-3.5 rounded-lg border border-outline-variant text-navy text-xs font-semibold inline-flex items-center gap-1.5 hover:bg-surface"><span class="material-symbols-outlined text-[17px]" aria-hidden="true">download</span>Export CSV</button>
          <button type="button" data-confirm="Generate Expense PDF report?" class="confirm-trigger min-h-[44px] px-3.5 rounded-lg border border-outline-variant text-navy text-xs font-semibold inline-flex items-center gap-1.5 hover:bg-surface"><span class="material-symbols-outlined text-[17px]" aria-hidden="true">picture_as_pdf</span>Export PDF</button>
          <button type="button" data-view="create" class="v-btn min-h-[44px] px-4 rounded-lg bg-gold text-on-gold text-xs font-bold">+ Add Expense</button>
        </div>
      </header>

      <div class="bg-warning-soft border-b border-warning/30 px-6 py-2 flex items-center gap-2 text-xs text-warning font-semibold">
        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">science</span>
        <span>Phase 2 module: disabled in production until backend and security testing is complete.</span>
      </div>

      <div class="bg-surface-card border-b border-outline-variant px-6 py-2.5 flex flex-wrap items-center justify-between gap-3 text-xs">
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">View:</span>
          <button type="button" data-view="list" class="v-btn min-h-9 px-3 rounded-lg bg-navy text-on-navy font-semibold">Expenses &amp; Charts</button>
          <button type="button" data-view="detail" class="v-btn min-h-9 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Receipt &amp; P&amp;L Link</button>
          <button type="button" data-view="create" class="v-btn min-h-9 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Record Expense</button>
        </div>
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">State:</span>
          <button type="button" data-state="normal" class="s-btn min-h-9 px-2.5 rounded-lg bg-gold text-on-gold font-bold">Active</button>
          <button type="button" data-state="loading" class="s-btn min-h-9 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Loading</button>
          <button type="button" data-state="empty" class="s-btn min-h-9 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Empty</button>
          <button type="button" data-state="success" class="s-btn min-h-9 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Success</button>
          <button type="button" data-state="error" class="s-btn min-h-9 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Error</button>
          <button type="button" data-state="denied" class="s-btn min-h-9 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Access Denied</button>
        </div>
      </div>

      <section id="state-box" class="hidden p-6">
        <div id="st-loading" class="hidden h-56 bg-surface-card border border-outline-variant rounded-xl animate-pulse"></div>
        <div id="st-empty" class="hidden bg-surface-card border border-outline-variant rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-1">No Expenses Found</strong><button type="button" class="st-reset mt-2 min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Reset Filters</button></div>
        <div id="st-success" class="hidden bg-success-soft border border-success/30 rounded-xl p-4 flex items-center justify-between text-xs text-success"><span class="font-semibold">Expense approved &amp; synced to Profit &amp; Loss without double counting.</span><button type="button" class="st-reset underline font-bold">Dismiss</button></div>
        <div id="st-error" class="hidden bg-error-soft border border-error/30 rounded-xl p-4 flex items-center justify-between text-xs text-error-dark"><span class="font-semibold">Receipt upload failed or exceeds 5 MB limit.</span><button type="button" class="st-reset underline font-bold">Dismiss</button></div>
        <div id="st-denied" class="hidden bg-surface-card border border-error/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-1">Access Denied</strong>Owner or Accounts permission required for Expense approvals.</div>
      </section>

      <main id="main-area" class="p-6 flex flex-col gap-5 text-xs">
        <section id="view-list" class="v-panel flex flex-col gap-5">
          <div class="grid grid-cols-4 gap-4">
            <article class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-1"><span class="text-on-surface-variant">Total Expenses (Nov)</span><strong class="font-headline text-xl font-bold text-navy tabular-nums">₹2,35,640</strong><span class="text-info-dark font-semibold">Synced to P&amp;L (No double count)</span></article>
            <article class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-1"><span class="text-on-surface-variant">Shipping &amp; Packaging</span><strong class="font-headline text-xl font-bold text-navy tabular-nums">₹78,200</strong><span class="text-on-surface-variant">33.2% of total</span></article>
            <article class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-1"><span class="text-on-surface-variant">Marketing &amp; Ads</span><strong class="font-headline text-xl font-bold text-navy tabular-nums">₹48,500</strong><span class="text-on-surface-variant">20.6% of total</span></article>
            <article class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-1"><span class="text-on-surface-variant">Pending Approval</span><strong class="font-headline text-xl font-bold text-warning tabular-nums">₹18,400</strong><span class="text-warning font-semibold">2 receipts awaiting review</span></article>
          </div>

          <div class="bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-navy text-on-navy">
                  <th class="px-4 py-3 font-semibold">Expense &amp; Receipt</th>
                  <th class="px-4 py-3 font-semibold">Category</th>
                  <th class="px-4 py-3 font-semibold">Amount</th>
                  <th class="px-4 py-3 font-semibold">Approval</th>
                  <th class="px-4 py-3 font-semibold text-right">Actions</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline-variant">
                <tr class="hover:bg-surface">
                  <td class="px-4 py-3"><strong class="text-navy block">Corrugated Uniform Boxes (500 pcs)</strong><span class="text-on-surface-variant">inv_box_nov26.pdf</span></td>
                  <td class="px-4 py-3">Operational</td>
                  <td class="px-4 py-3 tabular-nums font-semibold">₹18,400</td>
                  <td class="px-4 py-3"><span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-warning-soft text-warning font-semibold"><span class="material-symbols-outlined text-[14px]" aria-hidden="true">hourglass_top</span>Pending</span></td>
                  <td class="px-4 py-3 text-right space-x-2 font-semibold whitespace-nowrap">
                    <button type="button" class="go-detail text-navy underline">Receipt</button>
                    <button type="button" data-confirm="Approve ₹18,400 Operational expense and post to P&amp;L?" class="confirm-trigger text-success underline">Approve</button>
                  </td>
                </tr>
                <tr class="hover:bg-surface">
                  <td class="px-4 py-3"><strong class="text-navy block">Meta Ads November Invoice</strong><span class="text-on-surface-variant">meta_gst_nov26.pdf</span></td>
                  <td class="px-4 py-3">Marketing</td>
                  <td class="px-4 py-3 tabular-nums font-semibold">₹28,500</td>
                  <td class="px-4 py-3"><span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-success-soft text-success font-semibold"><span class="material-symbols-outlined text-[14px]" aria-hidden="true">check_circle</span>Approved</span></td>
                  <td class="px-4 py-3 text-right space-x-2 font-semibold whitespace-nowrap">
                    <button type="button" class="go-detail text-navy underline">Receipt</button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>

        <section id="view-detail" class="v-panel hidden bg-surface-card border border-outline-variant rounded-xl p-6 flex flex-col gap-4">
          <div class="flex items-center justify-between border-b border-outline-variant pb-3">
            <div><h2 class="font-headline text-base font-bold text-navy">Expense #EXP-3091 — Receipt &amp; P&amp;L Sync</h2><p class="text-on-surface-variant">Linked to P&amp;L Operating Expenses • Deduplicated against Supplier COGS</p></div>
            <button type="button" class="go-list min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy font-semibold">Back to Expenses</button>
          </div>
          <p class="text-on-surface-variant">Attachment: inv_box_nov26.pdf (420 KB) • Paid via HDFC Current A/C.</p>
        </section>

        <section id="view-create" class="v-panel hidden bg-surface-card border border-outline-variant rounded-xl p-6 max-w-2xl flex flex-col gap-4">
          <h2 class="font-headline text-base font-bold text-navy">Record New Expense</h2>
          <div class="grid grid-cols-2 gap-4">
            <label class="flex flex-col gap-1"><span class="font-semibold text-navy">Title</span><input type="text" value="Warehouse Tape &amp; Polybags" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm"></label>
            <label class="flex flex-col gap-1"><span class="font-semibold text-navy">Category</span><select class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm"><option>Operational</option><option>Shipping</option><option>Marketing</option><option>Supplier</option></select></label>
            <label class="flex flex-col gap-1"><span class="font-semibold text-navy">Amount (₹)</span><input type="number" value="4200" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm"></label>
            <label class="flex flex-col gap-1"><span class="font-semibold text-navy">Payment Status</span><select class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm"><option>Paid</option><option>Pending</option></select></label>
          </div>
          <div class="flex gap-2">
            <button type="button" class="save-btn min-h-[44px] px-5 rounded-lg bg-gold text-on-gold font-bold">Save Expense</button>
            <button type="button" class="go-list min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy font-semibold">Cancel</button>
          </div>
        </section>
      </main>
    </div>
  </div>

  <div id="confirm-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="Confirm Action">
    <div class="fixed inset-0 bg-navy/60" id="confirm-backdrop"></div>
    <div class="relative bg-surface-card border border-outline-variant rounded-xl w-full max-w-sm p-5 flex flex-col gap-4 text-xs">
      <strong class="text-navy text-base">Confirm Expense Action</strong>
      <p id="confirm-msg" class="text-on-surface-variant"></p>
      <div class="flex justify-end gap-2">
        <button type="button" id="confirm-cancel" class="min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy font-semibold">Cancel</button>
        <button type="button" id="confirm-ok" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Proceed</button>
      </div>
    </div>
  </div>

  <script>
    (function () {
      var sb = document.getElementById('admin-sidebar');
      document.getElementById('sidebar-toggle').addEventListener('click', function () { sb.classList.toggle('is-collapsed'); });
      var vBtns = document.querySelectorAll('.v-btn'), vPanels = document.querySelectorAll('.v-panel');
      function showView(v) {
        vPanels.forEach(function (p) { p.classList.toggle('hidden', p.id !== 'view-' + v); });
        vBtns.forEach(function (b) {
          var on = b.getAttribute('data-view') === v;
          b.classList.toggle('bg-navy', on); b.classList.toggle('text-on-navy', on);
          b.classList.toggle('bg-surface', !on); b.classList.toggle('border', !on);
        });
      }
      vBtns.forEach(function (b) { b.addEventListener('click', function () { showState('normal'); showView(b.getAttribute('data-view')); }); });
      document.querySelectorAll('.go-detail').forEach(function (b) { b.addEventListener('click', function () { showView('detail'); }); });
      document.querySelectorAll('.go-list').forEach(function (b) { b.addEventListener('click', function () { showView('list'); }); });

      var sBtns = document.querySelectorAll('.s-btn'), sBox = document.getElementById('state-box'), mainEl = document.getElementById('main-area');
      function showState(st) {
        sBtns.forEach(function (b) {
          var on = b.getAttribute('data-state') === st;
          b.classList.toggle('bg-gold', on); b.classList.toggle('text-on-gold', on);
          b.classList.toggle('bg-surface', !on); b.classList.toggle('border', !on);
        });
        ['loading', 'empty', 'success', 'error', 'denied'].forEach(function (k) { document.getElementById('st-' + k).classList.add('hidden'); });
        if (st === 'normal') { sBox.classList.add('hidden'); mainEl.classList.remove('hidden'); return; }
        sBox.classList.remove('hidden');
        document.getElementById('st-' + st).classList.remove('hidden');
        mainEl.classList.toggle('hidden', st !== 'success' && st !== 'error');
      }
      sBtns.forEach(function (b) { b.addEventListener('click', function () { showState(b.getAttribute('data-state')); }); });
      document.querySelectorAll('.st-reset').forEach(function (b) { b.addEventListener('click', function () { showState('normal'); }); });
      document.querySelectorAll('.save-btn').forEach(function (b) { b.addEventListener('click', function () { showView('list'); showState('success'); }); });

      var cModal = document.getElementById('confirm-modal'), cMsg = document.getElementById('confirm-msg');
      document.querySelectorAll('.confirm-trigger').forEach(function (b) { b.addEventListener('click', function () { cMsg.textContent = b.getAttribute('data-confirm'); cModal.classList.remove('hidden'); }); });
      function closeModal() { cModal.classList.add('hidden'); }
      document.getElementById('confirm-cancel').addEventListener('click', closeModal);
      document.getElementById('confirm-backdrop').addEventListener('click', closeModal);
      document.getElementById('confirm-ok').addEventListener('click', function () { closeModal(); showState('success'); });
    })();
  </script>


</body></html><?php } ?>