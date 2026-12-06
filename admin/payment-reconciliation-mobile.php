<?php $pageTitle = 'Payment Reconciliation — RR Enterprises Admin'; ?>
<?php include __DIR__ . '/../includes/admin/head-shared-1.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-20 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">

    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm px-3 py-2 flex items-center justify-between gap-2">
      <div class="flex items-center gap-2">
        <button type="button" id="mr-drawer-open" aria-label="Open admin menu" class="w-11 h-11 rounded-lg text-navy inline-flex items-center justify-center"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">menu</span></button>
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-8 w-8 rounded object-contain">
        <span class="font-headline text-xs font-bold text-navy uppercase">Reconcile</span>
      </div>
      <div class="flex items-center gap-1.5">
        <span class="px-2 py-0.5 rounded-full bg-gold-soft text-gold-dark text-[10px] font-bold">Demo data</span>
        <button type="button" class="min-h-[40px] px-3 rounded-lg bg-gold text-on-gold text-xs font-bold">Sync</button>
      </div>
    </header>

    <div id="mr-drawer" class="hidden fixed inset-0 z-50" role="dialog" aria-modal="true" aria-label="Admin Navigation Drawer">
      <div id="mr-drawer-backdrop" class="fixed inset-0 bg-navy/60"></div>
      <nav class="relative w-72 max-w-[85vw] h-full bg-navy text-on-navy p-4 flex flex-col gap-2 overflow-y-auto">
        <div class="flex items-center justify-between border-b border-on-navy/15 pb-3">
          <span class="font-headline text-xs font-bold text-gold uppercase">Admin Panel</span>
          <button type="button" id="mr-drawer-close" aria-label="Close menu" class="w-11 h-11 rounded-lg text-on-navy inline-flex items-center justify-center"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">close</span></button>
        </div>
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Dashboard</a>
        <a href="../admin-payments-mobile/AdminPaymentsMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Payments</a>
        <a href="reconciliation.php" class="min-h-[44px] px-3 rounded-lg bg-gold text-on-gold font-bold flex items-center text-xs">Reconciliation</a>
        <a href="../admin-login-mobile/AdminLoginMobile.html" class="mt-auto min-h-[44px] px-3 rounded-lg bg-error text-on-error font-bold flex items-center text-xs">Logout</a>
      </nav>
    </div>

    <section class="px-3 pt-3 flex items-center gap-1.5 overflow-x-auto pb-1 text-[11px]">
      <button type="button" data-mrview="settlements" class="mrv-btn shrink-0 min-h-8 px-3 rounded-full bg-navy text-on-navy font-semibold">Settlements</button>
      <button type="button" data-mrview="cod" class="mrv-btn shrink-0 min-h-8 px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold">COD Cash</button>
      <button type="button" data-mrview="discrepancy" class="mrv-btn shrink-0 min-h-8 px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold">Discrepancies (2)</button>
    </section>

    <main class="p-3 flex flex-col gap-3">
      <div class="grid grid-cols-2 gap-2.5 text-xs">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-3">
          <span class="text-on-surface-variant text-[11px]">Settled (Dec)</span>
          <strong class="block font-headline text-lg font-bold text-success">₹8,04,120</strong>
        </div>
        <div class="bg-surface-card border border-outline-variant rounded-xl p-3">
          <span class="text-on-surface-variant text-[11px]">Variance / COD</span>
          <strong class="block font-headline text-lg font-bold text-error-dark">₹21,640</strong>
        </div>
      </div>

      <section id="mrview-settlements" class="mrv-panel flex flex-col gap-2.5 text-xs">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-2">
          <div class="flex items-center justify-between">
            <strong class="font-mono text-navy">setl_Q9m2P1x</strong>
            <span class="px-2 py-0.5 rounded bg-success-soft text-success font-semibold">Matched</span>
          </div>
          <div class="flex justify-between text-on-surface-variant">
            <span>UTR: HDFCR5202512060012</span>
            <strong class="text-navy">₹1,87,860</strong>
          </div>
        </div>
        <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-2">
          <div class="flex items-center justify-between">
            <strong class="font-mono text-navy">setl_Q9k8L4z</strong>
            <span class="px-2 py-0.5 rounded bg-error-soft text-error-dark font-semibold">Mismatch -₹1,450</span>
          </div>
          <div class="flex justify-between text-on-surface-variant">
            <span>Expected ₹1,45,000</span>
            <strong class="text-error-dark">₹1,40,128</strong>
          </div>
          <div class="flex justify-end pt-2 border-t border-outline-variant">
            <button type="button" class="mr-go-disc text-error-dark font-semibold underline">Resolve Discrepancy</button>
          </div>
        </div>
      </section>

      <section id="mrview-cod" class="mrv-panel hidden flex flex-col gap-2.5 text-xs">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-1.5">
          <div class="flex justify-between"><strong class="text-navy">Suresh Yadav</strong><span class="text-warning font-bold">₹4,800 Due</span></div>
          <p class="text-on-surface-variant">Collected ₹12,800 • Deposited ₹8,000</p>
          <button type="button" class="mt-1 min-h-[40px] rounded-lg bg-gold text-on-gold font-bold">Record Bank Deposit</button>
        </div>
      </section>

      <section id="mrview-discrepancy" class="mrv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3 text-xs">
        <h2 class="font-headline text-base font-bold text-navy">Discrepancy #DISC-104</h2>
        <p class="text-on-surface-variant">Variance: <strong class="text-error-dark">-₹1,450</strong> (Auto-deducted refund rfnd_Q8r5N8v)</p>
        <textarea rows="2" placeholder="Reconciliation note..." class="rounded-lg border border-outline-variant p-3 text-sm"></textarea>
        <button type="button" class="min-h-[44px] rounded-lg bg-gold text-on-gold font-bold">Mark Matched</button>
      </section>
    </main>

    <nav aria-label="Admin Mobile Navigation" style="padding-bottom: env(safe-area-inset-bottom, 0px);" class="fixed bottom-0 inset-x-0 z-40 bg-navy text-on-navy border-t border-gold/40 shadow-lg">
      <div class="grid grid-cols-5">
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">dashboard</span><span class="text-[11px]">Dashboard</span></a>
        <a href="../admin-orders-mobile/AdminOrdersMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">shopping_bag</span><span class="text-[11px]">Orders</span></a>
        <a href="../admin-products-mobile/AdminProductsMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">inventory_2</span><span class="text-[11px]">Products</span></a>
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html#m-inventory" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">notifications</span><span class="text-[11px]">Alerts</span></a>
        <button type="button" id="mr-bottom-more" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-gold font-bold"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">menu</span><span class="text-[11px]">More</span></button>
      </div>
    </nav>
  </div>

  <script>
    (function () {
      const dr = document.getElementById('mr-drawer');
      document.getElementById('mr-drawer-open').addEventListener('click', () => dr.classList.remove('hidden'));
      document.getElementById('mr-bottom-more').addEventListener('click', () => dr.classList.remove('hidden'));
      document.getElementById('mr-drawer-close').addEventListener('click', () => dr.classList.add('hidden'));
      document.getElementById('mr-drawer-backdrop').addEventListener('click', () => dr.classList.add('hidden'));
      const views = document.querySelectorAll('.mrv-panel');
      const btns = document.querySelectorAll('.mrv-btn');
      function go(v) {
        views.forEach(p => p.classList.toggle('hidden', p.id !== 'mrview-' + v));
        btns.forEach(b => {
          const on = b.dataset.mrview === v;
          b.classList.toggle('bg-navy', on); b.classList.toggle('text-on-navy', on);
          b.classList.toggle('bg-surface-card', !on); b.classList.toggle('text-navy', !on);
        });
      }
      btns.forEach(b => b.addEventListener('click', () => go(b.dataset.mrview)));
      document.querySelectorAll('.mr-go-disc').forEach(b => b.addEventListener('click', () => go('discrepancy')));
    })();
  </script>


</body></html>