<?php require_once __DIR__ . '/../includes/device.php'; ?>
<?php if (rr_is_mobile()) { ?>
<?php $pageTitle = 'Project Management — RR Enterprises Admin'; ?>
<?php include __DIR__ . '/../includes/admin/head-mobile-1.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-20 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">
    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm px-3 py-2 flex items-center justify-between gap-2">
      <div class="flex items-center gap-2 min-w-0">
        <button type="button" id="m-drawer-open" aria-label="Open menu" class="w-11 h-11 rounded-lg text-navy inline-flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">menu</span></button>
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrDdLPcag8QuyqWnftJVtWoBiVEMlV93khwNyHzAu1CFpErEAO_pYpbxfqgFLotY7dxqEl291l_dvOW-AuXIOEoUllTKuW0nNGjmCe3YlWyg94NzinbF14afJIEraE1BTex-aA1m8NZFtUYcxFRsOHnroeprXesL2PG6P3ylpT1laXzhbHj1T6KXeN5N6SdXaVhmPQTpDeOruls32JXz_qfp53-7uktAYkeu0vuFaBTwf6o9j1h-LijFIVSHBw" alt="RR Enterprises" class="h-8 w-8 rounded object-contain shrink-0">
        <span class="font-headline text-xs font-bold text-navy uppercase truncate">Projects</span>
      </div>
      <div class="flex items-center gap-1.5 shrink-0">
        <span class="px-2 py-0.5 rounded-full bg-gold-soft text-gold-dark text-[10px] font-bold">Demo data</span>
        <button type="button" data-view="create" class="mv-btn min-h-[44px] px-3 rounded-lg bg-gold text-on-gold text-xs font-bold">+ Task</button>
      </div>
    </header>

    <div id="m-drawer" class="hidden fixed inset-0 z-50" role="dialog" aria-modal="true" aria-label="Admin Navigation Drawer">
      <div id="m-drawer-backdrop" class="fixed inset-0 bg-navy/60"></div>
      <nav class="relative w-72 max-w-[85vw] min-h-[884px] bg-navy text-on-navy p-4 flex flex-col gap-2 overflow-y-auto" data-stitch-vh="min-h-[884px]===min-h-screen">
        <div class="flex items-center justify-between border-b border-on-navy/15 pb-3"><span class="font-headline text-xs font-bold text-gold uppercase">Admin Panel</span><button type="button" id="m-drawer-close" aria-label="Close menu" class="w-11 h-11 rounded-lg text-on-navy inline-flex items-center justify-center"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">close</span></button></div>
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Dashboard</a>
        <a href="projects.php" class="min-h-[44px] px-3 rounded-lg bg-gold text-on-gold font-bold flex items-center text-xs">Projects</a>
        <a href="../admin-employees-mobile/AdminEmployeesMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Employees</a>
        <a href="../admin-login-mobile/AdminLoginMobile.html" class="mt-auto min-h-[44px] px-3 rounded-lg bg-error text-on-error font-bold flex items-center text-xs">Logout</a>
      </nav>
    </div>

    <div class="bg-warning-soft border-b border-warning/30 px-3 py-2 flex items-start gap-2 text-[11px] text-warning font-semibold">
      <span class="material-symbols-outlined text-[16px] shrink-0 mt-0.5" aria-hidden="true">science</span>
      <span>Phase 2 module: disabled in production until backend and security testing is complete.</span>
    </div>

    <section class="px-3 pt-2 flex items-center gap-1.5 overflow-x-auto text-[11px]">
      <button type="button" data-view="list" class="mv-btn min-h-[44px] px-3 rounded-full bg-navy text-on-navy font-semibold whitespace-nowrap">Tasks &amp; Board</button>
      <button type="button" data-view="detail" class="mv-btn min-h-[44px] px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Task Detail</button>
      <button type="button" data-view="create" class="mv-btn min-h-[44px] px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">New Task</button>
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
      <div id="mst-empty" class="hidden bg-surface-card border border-outline-variant rounded-xl p-6 text-center"><strong class="text-navy block mb-1">No Tasks Found</strong><button type="button" class="mst-reset mt-2 min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Reset</button></div>
      <div id="mst-success" class="hidden bg-success-soft border border-success/30 rounded-xl p-3 flex items-center justify-between text-success font-semibold"><span>Task saved.</span><button type="button" class="mst-reset underline">Dismiss</button></div>
      <div id="mst-error" class="hidden bg-error-soft border border-error/30 rounded-xl p-3 flex items-center justify-between text-error-dark font-semibold"><span>Permission check failed.</span><button type="button" class="mst-reset underline">Dismiss</button></div>
      <div id="mst-denied" class="hidden bg-surface-card border border-error/40 rounded-xl p-6 text-center"><strong class="text-navy block mb-1">Access Denied</strong>Project membership required.</div>
    </section>

    <main id="m-main" class="p-3 flex flex-col gap-3 text-xs">
      <section id="mview-list" class="mv-panel flex flex-col gap-3">
        <article class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex flex-col gap-2">
          <div class="flex justify-between items-start gap-2">
            <div><strong class="text-navy block">Approve Gold Bullion Crest Sample</strong><span class="text-on-surface-variant">Due Dec 10 • Rajesh K.</span></div>
            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-error-soft text-error-dark font-semibold whitespace-nowrap"><span class="material-symbols-outlined text-[13px]" aria-hidden="true">priority_high</span>To Do</span>
          </div>
          <div class="flex justify-between pt-2 border-t border-outline-variant font-semibold">
            <span class="text-on-surface-variant">High Priority</span>
            <button type="button" class="m-go-detail text-navy underline">Open Task</button>
          </div>
        </article>
        <article class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex flex-col gap-2">
          <div class="flex justify-between items-start gap-2">
            <div><strong class="text-navy block">Print QR Labels for 500 Berets</strong><span class="text-on-surface-variant">65% • Priya M.</span></div>
            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-info-soft text-info-dark font-semibold whitespace-nowrap"><span class="material-symbols-outlined text-[13px]" aria-hidden="true">sync</span>In Progress</span>
          </div>
          <div class="flex justify-between pt-2 border-t border-outline-variant font-semibold">
            <span class="text-on-surface-variant">Medium Priority</span>
            <button type="button" class="m-go-detail text-navy underline">Open Task</button>
          </div>
        </article>
      </section>

      <section id="mview-detail" class="mv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3">
        <strong class="text-navy text-sm">Task #PRJ-204</strong>
        <p class="text-on-surface-variant">Approve Gold Bullion Crest Sample • Attachment: crest_sample_v2.pdf</p>
        <button type="button" class="m-go-list min-h-[44px] rounded-lg border border-outline-variant text-navy font-semibold">Back to Tasks</button>
      </section>

      <section id="mview-create" class="mv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3">
        <h2 class="font-headline text-base font-bold text-navy">New Task</h2>
        <input type="text" value="Inspect 200 White Parade Gloves" aria-label="Task title" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm">
        <button type="button" class="m-save-btn min-h-[44px] rounded-lg bg-gold text-on-gold font-bold">Save Task</button>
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
<?php $pageTitle = 'Project Management — RR Enterprises Admin'; ?>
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
          <a href="projects.php" class="sb-item flex items-center gap-3 px-3 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold font-title font-bold"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">view_kanban</span><span class="sb-text">Projects</span></a>
          <a href="../admin-employees-desktop/AdminEmployeesDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">badge</span><span class="sb-text">Employees</span></a>
          <a href="../admin-suppliers-desktop/AdminSuppliersDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">local_shipping</span><span class="sb-text">Suppliers</span></a>
          <a href="../admin-expenses-desktop/AdminExpensesDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">receipt_long</span><span class="sb-text">Expenses</span></a>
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
            <span class="font-semibold text-navy" aria-current="page">Project Management</span>
          </nav>
          <span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark text-[11px] font-bold">Demo data</span>
          <span class="px-2.5 py-1 rounded-full bg-info-soft text-info-dark text-[11px] font-semibold">RBAC: Project Members</span>
        </div>
        <button type="button" data-view="create" class="v-btn min-h-[44px] px-4 rounded-lg bg-gold text-on-gold text-xs font-bold">+ New Task / Project</button>
      </header>

      <div class="bg-warning-soft border-b border-warning/30 px-6 py-2 flex items-center gap-2 text-xs text-warning font-semibold">
        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">science</span>
        <span>Phase 2 module: disabled in production until backend and security testing is complete.</span>
      </div>

      <div class="bg-surface-card border-b border-outline-variant px-6 py-2.5 flex flex-wrap items-center justify-between gap-3 text-xs">
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">View:</span>
          <button type="button" data-view="list" class="v-btn min-h-9 px-3 rounded-lg bg-navy text-on-navy font-semibold">Kanban &amp; Projects</button>
          <button type="button" data-view="detail" class="v-btn min-h-9 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Task Detail &amp; Timeline</button>
          <button type="button" data-view="create" class="v-btn min-h-9 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Create Task</button>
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
        <div id="st-empty" class="hidden bg-surface-card border border-outline-variant rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-1">No Projects or Tasks Found</strong><button type="button" class="st-reset mt-2 min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Reset Filters</button></div>
        <div id="st-success" class="hidden bg-success-soft border border-success/30 rounded-xl p-4 flex items-center justify-between text-xs text-success"><span class="font-semibold">Task created and assigned to Naval Cap Production milestone.</span><button type="button" class="st-reset underline font-bold">Dismiss</button></div>
        <div id="st-error" class="hidden bg-error-soft border border-error/30 rounded-xl p-4 flex items-center justify-between text-xs text-error-dark"><span class="font-semibold">Unable to update task status. Check project member permissions.</span><button type="button" class="st-reset underline font-bold">Dismiss</button></div>
        <div id="st-denied" class="hidden bg-surface-card border border-error/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-1">Access Denied</strong>Project-level membership required to view or edit tasks.</div>
      </section>

      <main id="main-area" class="p-6 flex flex-col gap-5 text-xs">
        <section id="view-list" class="v-panel flex flex-col gap-5">
          <div class="grid grid-cols-4 gap-4">
            <article class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-1"><span class="text-on-surface-variant">Active Projects</span><strong class="font-headline text-xl font-bold text-navy tabular-nums">6</strong><span class="text-on-surface-variant">14 team members assigned</span></article>
            <article class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-1"><span class="text-on-surface-variant">Open Tasks</span><strong class="font-headline text-xl font-bold text-navy tabular-nums">28</strong><span class="text-info-dark font-semibold">9 in progress</span></article>
            <article class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-1"><span class="text-on-surface-variant">Under Review</span><strong class="font-headline text-xl font-bold text-warning tabular-nums">5</strong><span class="text-on-surface-variant">Awaiting QA sign-off</span></article>
            <article class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-1"><span class="text-on-surface-variant">On-Time Milestones</span><strong class="font-headline text-xl font-bold text-success tabular-nums">92%</strong><span class="text-success font-semibold">Next: Dec 15</span></article>
          </div>

          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-3 flex-1">
              <div class="relative min-w-[240px] flex-1 max-w-xs">
                <span class="material-symbols-outlined text-[18px] text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2" aria-hidden="true">search</span>
                <input type="search" placeholder="Search task, milestone or assignee..." aria-label="Search tasks" class="w-full min-h-[44px] pl-9 pr-3 rounded-lg border border-outline-variant text-xs">
              </div>
              <select aria-label="Project" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-xs"><option>All Projects</option><option>Republic Day Uniform Batch</option><option>Warehouse Barcode Rollout</option></select>
              <select aria-label="Priority" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-xs"><option>All Priorities</option><option>High</option><option>Medium</option></select>
            </div>
            <span class="text-on-surface-variant">Kanban Columns: To Do • In Progress • Review • Done • On Hold</span>
          </div>

          <div class="grid grid-cols-5 gap-3 items-start">
            <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-2.5">
              <div class="flex items-center justify-between"><strong class="text-navy">To Do</strong><span class="px-2 py-0.5 rounded-full bg-surface text-navy font-bold tabular-nums">2</span></div>
              <article class="p-3 rounded-lg bg-surface border border-outline-variant flex flex-col gap-2">
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-error-soft text-error-dark font-semibold w-fit"><span class="material-symbols-outlined text-[13px]" aria-hidden="true">priority_high</span>High</span>
                <strong class="text-navy">Approve Gold Bullion Crest Sample</strong>
                <span class="text-on-surface-variant">Due Dec 10 • Rajesh K.</span>
                <button type="button" class="go-detail text-navy underline font-semibold text-left">Open Task</button>
              </article>
            </div>

            <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-2.5">
              <div class="flex items-center justify-between"><strong class="text-info-dark">In Progress</strong><span class="px-2 py-0.5 rounded-full bg-info-soft text-info-dark font-bold tabular-nums">2</span></div>
              <article class="p-3 rounded-lg bg-surface border border-outline-variant flex flex-col gap-2">
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-warning-soft text-warning font-semibold w-fit"><span class="material-symbols-outlined text-[13px]" aria-hidden="true">schedule</span>Medium</span>
                <strong class="text-navy">Print QR Labels for 500 Berets</strong>
                <span class="text-on-surface-variant">65% • Priya M.</span>
                <button type="button" class="go-detail text-navy underline font-semibold text-left">Open Task</button>
              </article>
            </div>

            <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-2.5">
              <div class="flex items-center justify-between"><strong class="text-warning">Under Review</strong><span class="px-2 py-0.5 rounded-full bg-warning-soft text-warning font-bold tabular-nums">1</span></div>
              <article class="p-3 rounded-lg bg-surface border border-outline-variant flex flex-col gap-2">
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-info-soft text-info-dark font-semibold w-fit"><span class="material-symbols-outlined text-[13px]" aria-hidden="true">rate_review</span>Review</span>
                <strong class="text-navy">GST Rate Audit for Leather Belts</strong>
                <span class="text-on-surface-variant">Due Dec 8 • Anita S.</span>
                <button type="button" class="go-detail text-navy underline font-semibold text-left">Open Task</button>
              </article>
            </div>

            <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-2.5">
              <div class="flex items-center justify-between"><strong class="text-success">Completed</strong><span class="px-2 py-0.5 rounded-full bg-success-soft text-success font-bold tabular-nums">4</span></div>
              <article class="p-3 rounded-lg bg-surface border border-outline-variant flex flex-col gap-2">
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-success-soft text-success font-semibold w-fit"><span class="material-symbols-outlined text-[13px]" aria-hidden="true">check_circle</span>Done</span>
                <strong class="text-navy">Naval Academy Size Chart Update</strong>
                <span class="text-on-surface-variant">100% • Vikram N.</span>
                <button type="button" class="go-detail text-navy underline font-semibold text-left">Open Task</button>
              </article>
            </div>

            <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-2.5">
              <div class="flex items-center justify-between"><strong class="text-on-surface-variant">On Hold</strong><span class="px-2 py-0.5 rounded-full bg-surface text-on-surface-variant font-bold tabular-nums">1</span></div>
              <article class="p-3 rounded-lg bg-surface border border-outline-variant flex flex-col gap-2">
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-surface-card border border-outline-variant text-on-surface-variant font-semibold w-fit"><span class="material-symbols-outlined text-[13px]" aria-hidden="true">pause_circle</span>Blocked</span>
                <strong class="text-navy">Kochi Navy Yard Bulk Dispatch</strong>
                <span class="text-on-surface-variant">Awaiting PO sign-off</span>
                <button type="button" class="go-detail text-navy underline font-semibold text-left">Open Task</button>
              </article>
            </div>
          </div>
        </section>

        <section id="view-detail" class="v-panel hidden bg-surface-card border border-outline-variant rounded-xl p-6 flex flex-col gap-4">
          <div class="flex items-center justify-between border-b border-outline-variant pb-3">
            <div><h2 class="font-headline text-base font-bold text-navy">Task #PRJ-204: Approve Gold Bullion Crest Sample</h2><p class="text-on-surface-variant">Milestone: Republic Day Uniform Batch • Assigned: Rajesh K. • Deadline: 10 Dec 2026</p></div>
            <button type="button" class="go-list min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy font-semibold">Back to Board</button>
          </div>
          <div class="grid grid-cols-3 gap-4">
            <div class="col-span-2 flex flex-col gap-3">
              <div class="p-4 rounded-xl bg-surface border border-outline-variant"><strong class="text-navy block mb-1">Comments &amp; Activity Timeline</strong><p class="text-on-surface-variant">06 Dec 10:15 — Rajesh K. uploaded crest_sample_v2.pdf (1.4 MB) for Manager review.</p></div>
            </div>
            <div class="p-4 rounded-xl bg-surface border border-outline-variant flex flex-col gap-2">
              <strong class="text-navy">Project Permissions</strong>
              <span class="text-on-surface-variant">Owner: Full • Manager: Edit • Assigned Staff: Comment &amp; Status</span>
              <button type="button" data-confirm="Mark task #PRJ-204 as Completed?" class="confirm-trigger min-h-[44px] rounded-lg bg-gold text-on-gold font-bold">Mark Completed</button>
            </div>
          </div>
        </section>

        <section id="view-create" class="v-panel hidden bg-surface-card border border-outline-variant rounded-xl p-6 max-w-2xl flex flex-col gap-4">
          <h2 class="font-headline text-base font-bold text-navy">Create Project Task</h2>
          <div class="grid grid-cols-2 gap-4">
            <label class="flex flex-col gap-1 col-span-2"><span class="font-semibold text-navy">Task Title</span><input type="text" value="Inspect 200 White Parade Gloves" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm"></label>
            <label class="flex flex-col gap-1"><span class="font-semibold text-navy">Milestone</span><select class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm"><option>Republic Day Uniform Batch</option><option>Warehouse Barcode Rollout</option></select></label>
            <label class="flex flex-col gap-1"><span class="font-semibold text-navy">Priority</span><select class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm"><option>High</option><option>Medium</option><option>Low</option></select></label>
          </div>
          <div class="flex gap-2">
            <button type="button" class="save-btn min-h-[44px] px-5 rounded-lg bg-gold text-on-gold font-bold">Save Task</button>
            <button type="button" class="go-list min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy font-semibold">Cancel</button>
          </div>
        </section>
      </main>
    </div>
  </div>

  <div id="confirm-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="Confirm Action">
    <div class="fixed inset-0 bg-navy/60" id="confirm-backdrop"></div>
    <div class="relative bg-surface-card border border-outline-variant rounded-xl w-full max-w-sm p-5 flex flex-col gap-4 text-xs">
      <strong class="text-navy text-base">Confirm Task Update</strong>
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