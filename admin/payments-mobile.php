<?php $pageTitle = 'Payments — RR Enterprises Admin'; ?>
<?php include __DIR__ . '/../includes/admin/head-shared-1.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-20 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">

    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm px-3 py-2 flex items-center justify-between gap-2">
      <div class="flex items-center gap-2">
        <button type="button" id="mp-drawer-open" aria-label="Open admin menu" class="w-11 h-11 rounded-lg text-navy inline-flex items-center justify-center"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">menu</span></button>
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-8 w-8 rounded object-contain">
        <span class="font-headline text-xs font-bold text-navy uppercase">Payments</span>
      </div>
      <div class="flex items-center gap-1.5">
        <span class="px-2 py-0.5 rounded-full bg-gold-soft text-gold-dark text-[10px] font-bold">Demo data</span>
        <button type="button" id="mp-filter-btn" class="min-h-[40px] px-3 rounded-lg bg-navy text-on-navy text-xs font-semibold">Filters</button>
      </div>
    </header>

    <!-- OFF-CANVAS NAVY DRAWER -->
    <div id="mp-drawer" class="hidden fixed inset-0 z-50" role="dialog" aria-modal="true" aria-label="Admin Navigation Drawer">
      <div id="mp-drawer-backdrop" class="fixed inset-0 bg-navy/60"></div>
      <nav class="relative w-72 max-w-[85vw] h-full bg-navy text-on-navy p-4 flex flex-col gap-2 overflow-y-auto">
        <div class="flex items-center justify-between border-b border-on-navy/15 pb-3">
          <span class="font-headline text-xs font-bold text-gold uppercase">Admin Panel</span>
          <button type="button" id="mp-drawer-close" aria-label="Close menu" class="w-11 h-11 rounded-lg text-on-navy inline-flex items-center justify-center"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">close</span></button>
        </div>
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Dashboard</a>
        <a href="payments.php" class="min-h-[44px] px-3 rounded-lg bg-gold text-on-gold font-bold flex items-center text-xs">Payments</a>
        <a href="../admin-reconciliation-mobile/AdminReconciliationMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Reconciliation</a>
        <a href="../admin-returns-mobile/AdminReturnsMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Returns &amp; Exchanges</a>
        <a href="../admin-invoices-mobile/AdminInvoicesMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Invoices (GST)</a>
        <a href="../admin-login-mobile/AdminLoginMobile.html" class="mt-auto min-h-[44px] px-3 rounded-lg bg-error text-on-error font-bold flex items-center text-xs">Logout</a>
      </nav>
    </div>

    <!-- VIEW TABS -->
    <section class="px-3 pt-3 flex items-center gap-1.5 overflow-x-auto pb-1 text-[11px]">
      <button type="button" data-mpview="list" class="mpv-btn shrink-0 min-h-8 px-3 rounded-full bg-navy text-on-navy font-semibold">Transactions</button>
      <button type="button" data-mpview="detail" class="mpv-btn shrink-0 min-h-8 px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold">Detail</button>
      <button type="button" data-mpview="refund" class="mpv-btn shrink-0 min-h-8 px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold">Refund</button>
    </section>

    <main class="p-3 flex flex-col gap-3">
      <!-- KPI STRIP -->
      <div class="grid grid-cols-2 gap-2.5 text-xs">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-3">
          <span class="text-on-surface-variant text-[11px]">Captured Today</span>
          <strong class="block font-headline text-lg font-bold text-navy">₹1,48,920</strong>
        </div>
        <div class="bg-surface-card border border-outline-variant rounded-xl p-3">
          <span class="text-on-surface-variant text-[11px]">COD Pending</span>
          <strong class="block font-headline text-lg font-bold text-warning">₹34,650</strong>
        </div>
      </div>

      <!-- LIST -->
      <section id="mpview-list" class="mpv-panel flex flex-col gap-2.5 text-xs">
        <div class="bg-info-soft border border-info/30 rounded-lg px-3 py-2 text-[11px] text-info-dark font-medium">Card numbers &amp; secret keys are never stored or shown.</div>

        <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-2">
          <div class="flex items-center justify-between gap-2">
            <strong class="text-navy text-sm">#RR-8492 • UPI (GPay)</strong>
            <span class="px-2 py-0.5 rounded bg-success-soft text-success font-semibold">Captured</span>
          </div>
          <div class="flex justify-between text-on-surface-variant">
            <span class="font-mono text-[11px]">pay_Q8x9L2m</span>
            <strong class="text-navy">₹2,450</strong>
          </div>
          <div class="flex justify-end gap-4 pt-2 border-t border-outline-variant font-semibold">
            <button type="button" class="mp-go-detail text-info-dark underline">Inspect</button>
            <button type="button" class="mp-go-refund text-navy underline">Refund</button>
          </div>
        </div>

        <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-2">
          <div class="flex items-center justify-between gap-2">
            <strong class="text-navy text-sm">#RR-8491 • COD</strong>
            <span class="px-2 py-0.5 rounded bg-warning-soft text-warning font-semibold">Pending COD</span>
          </div>
          <div class="flex justify-between text-on-surface-variant">
            <span>Capt. R. Nair</span>
            <strong class="text-navy">₹1,890</strong>
          </div>
          <div class="flex justify-end gap-4 pt-2 border-t border-outline-variant font-semibold">
            <button type="button" class="mp-go-detail text-info-dark underline">Inspect</button>
          </div>
        </div>

        <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-2">
          <div class="flex items-center justify-between gap-2">
            <strong class="text-navy text-sm">#RR-8488 • NetBanking</strong>
            <span class="px-2 py-0.5 rounded bg-error-soft text-error-dark font-semibold">Failed</span>
          </div>
          <div class="flex justify-between text-on-surface-variant">
            <span class="font-mono text-[11px]">pay_Q8w1K4p</span>
            <strong class="text-navy">₹3,120</strong>
          </div>
          <div class="flex justify-end gap-4 pt-2 border-t border-outline-variant font-semibold">
            <button type="button" class="mp-go-detail text-info-dark underline">Verify</button>
          </div>
        </div>
      </section>

      <!-- DETAIL -->
      <section id="mpview-detail" class="mpv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3 text-xs">
        <div class="flex items-center justify-between">
          <h2 class="font-headline text-base font-bold text-navy">pay_Q8x9L2m</h2>
          <span class="px-2.5 py-0.5 rounded-full bg-success-soft text-success font-bold">Captured</span>
        </div>
        <p class="text-on-surface-variant">Order #RR-8492 • Cdr. Vikram Singh • ₹2,450</p>
        <div class="p-3 rounded-lg bg-surface border border-outline-variant space-y-1">
          <div>Razorpay Order: <strong class="font-mono text-navy">order_P7a2K9z4W</strong></div>
          <div>Gateway Fee + GST: <strong class="text-navy">₹57.82</strong></div>
        </div>
        <button type="button" class="min-h-[44px] rounded-lg bg-navy text-on-navy font-semibold">Verify Signature</button>
        <button type="button" class="mp-go-refund min-h-[44px] rounded-lg bg-gold text-on-gold font-bold">Issue Refund</button>
      </section>

      <!-- REFUND -->
      <section id="mpview-refund" class="mpv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3 text-xs">
        <h2 class="font-headline text-base font-bold text-navy">Refund #RR-8492</h2>
        <input type="number" value="2450" aria-label="Refund Amount" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm">
        <textarea rows="3" placeholder="Reason for refund..." class="rounded-lg border border-outline-variant p-3 text-sm"></textarea>
        <button type="button" class="min-h-[44px] rounded-lg bg-gold text-on-gold font-bold">Confirm Refund</button>
      </section>
    </main>

    <!-- BOTTOM NAV -->
    <nav aria-label="Admin Mobile Navigation" style="padding-bottom: env(safe-area-inset-bottom, 0px);" class="fixed bottom-0 inset-x-0 z-40 bg-navy text-on-navy border-t border-gold/40 shadow-lg">
      <div class="grid grid-cols-5">
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">dashboard</span><span class="text-[11px]">Dashboard</span></a>
        <a href="../admin-orders-mobile/AdminOrdersMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">shopping_bag</span><span class="text-[11px]">Orders</span></a>
        <a href="../admin-products-mobile/AdminProductsMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">inventory_2</span><span class="text-[11px]">Products</span></a>
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html#m-inventory" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">notifications</span><span class="text-[11px]">Alerts</span></a>
        <button type="button" id="mp-bottom-more" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-gold font-bold"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">menu</span><span class="text-[11px]">More</span></button>
      </div>
    </nav>
  </div>

  <script>
    (function () {
      const dr = document.getElementById('mp-drawer');
      document.getElementById('mp-drawer-open').addEventListener('click', () => dr.classList.remove('hidden'));
      document.getElementById('mp-bottom-more').addEventListener('click', () => dr.classList.remove('hidden'));
      document.getElementById('mp-drawer-close').addEventListener('click', () => dr.classList.add('hidden'));
      document.getElementById('mp-drawer-backdrop').addEventListener('click', () => dr.classList.add('hidden'));
      const views = document.querySelectorAll('.mpv-panel');
      const btns = document.querySelectorAll('.mpv-btn');
      function go(v) {
        views.forEach(p => p.classList.toggle('hidden', p.id !== 'mpview-' + v));
        btns.forEach(b => {
          const on = b.dataset.mpview === v;
          b.classList.toggle('bg-navy', on); b.classList.toggle('text-on-navy', on);
          b.classList.toggle('bg-surface-card', !on); b.classList.toggle('text-navy', !on);
        });
      }
      btns.forEach(b => b.addEventListener('click', () => go(b.dataset.mpview)));
      document.querySelectorAll('.mp-go-detail').forEach(b => b.addEventListener('click', () => go('detail')));
      document.querySelectorAll('.mp-go-refund').forEach(b => b.addEventListener('click', () => go('refund')));
    })();
  </script>


</body></html>