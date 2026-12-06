<?php $pageTitle = 'Orders Management — RR Enterprises Admin'; ?>
<?php include __DIR__ . '/../includes/admin/head-shared-1.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-20 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">

    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm px-3 py-2 flex items-center justify-between gap-2">
      <div class="flex items-center gap-2">
        <button type="button" id="mo-drawer-open" aria-label="Open admin menu" class="w-11 h-11 rounded-lg text-navy inline-flex items-center justify-center"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">menu</span></button>
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-8 w-8 rounded object-contain">
        <span class="font-headline text-xs font-bold text-navy uppercase">Orders</span>
      </div>
      <div class="flex items-center gap-1.5">
        <span class="px-2 py-0.5 rounded-full bg-gold-soft text-gold-dark text-[10px] font-bold">Demo data</span>
        <button type="button" id="mo-manual-btn" class="min-h-[40px] px-3 rounded-lg bg-gold text-on-gold text-xs font-bold">+ Order</button>
      </div>
    </header>

    <!-- OFF-CANVAS NAVY DRAWER -->
    <div id="mo-drawer" class="hidden fixed inset-0 z-50" role="dialog" aria-modal="true" aria-label="Admin Navigation Drawer">
      <div id="mo-drawer-backdrop" class="fixed inset-0 bg-navy/60"></div>
      <nav class="relative w-72 max-w-[85vw] h-full bg-navy text-on-navy p-4 flex flex-col gap-3 overflow-y-auto">
        <div class="flex items-center justify-between border-b border-on-navy/15 pb-3">
          <span class="font-headline text-xs font-bold text-gold uppercase">Admin Panel</span>
          <button type="button" id="mo-drawer-close" aria-label="Close menu" class="w-11 h-11 rounded-lg text-on-navy inline-flex items-center justify-center"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">close</span></button>
        </div>
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Dashboard</a>
        <a href="orders.php" class="min-h-[44px] px-3 rounded-lg bg-gold text-on-gold font-bold flex items-center text-xs">Orders</a>
        <a href="../admin-products-mobile/AdminProductsMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Products</a>
        <a href="../admin-login-mobile/AdminLoginMobile.html" class="mt-auto min-h-[44px] px-3 rounded-lg bg-error text-on-error font-bold flex items-center text-xs">Logout</a>
      </nav>
    </div>

    <!-- STATUS & VIEW TABS -->
    <section class="px-3 pt-3 flex items-center gap-1.5 overflow-x-auto pb-1 text-[11px]">
      <button type="button" data-moview="list" class="mov-btn shrink-0 min-h-8 px-3 rounded-full bg-navy text-on-navy font-semibold">All (342)</button>
      <button type="button" data-moview="detail" class="mov-btn shrink-0 min-h-8 px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold">Detail (#RR-8492)</button>
      <button type="button" data-moview="manual" class="mov-btn shrink-0 min-h-8 px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold">Manual Order</button>
    </section>

    <main class="p-3 flex flex-col gap-3">
      <!-- MOBILE ORDER DATA CARDS -->
      <section id="moview-list" class="mov-panel flex flex-col gap-2.5 text-xs">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-2">
          <div class="flex items-center justify-between">
            <strong class="text-navy text-sm">#RR-8492 • Cdr. V. Singh</strong>
            <span class="px-2 py-0.5 rounded bg-info-soft text-info-dark font-semibold">Out for Delivery</span>
          </div>
          <div class="flex justify-between text-on-surface-variant">
            <span>3 items • UPI Paid • Amit Kumar</span>
            <strong class="text-navy">₹2,450</strong>
          </div>
          <div class="flex justify-end gap-3 pt-2 border-t border-outline-variant font-semibold">
            <button type="button" class="mo-go-detail text-info-dark underline">View Detail</button>
            <button type="button" class="text-navy underline">QR Label</button>
          </div>
        </div>

        <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-2">
          <div class="flex items-center justify-between">
            <strong class="text-navy text-sm">#RR-8491 • Capt. R. Nair</strong>
            <span class="px-2 py-0.5 rounded bg-gold-soft text-gold-dark font-semibold">Packed</span>
          </div>
          <div class="flex justify-between text-on-surface-variant">
            <span>2 items • COD Pending • Suresh Yadav</span>
            <strong class="text-navy">₹1,890</strong>
          </div>
          <div class="flex justify-end gap-3 pt-2 border-t border-outline-variant font-semibold">
            <button type="button" class="mo-go-detail text-info-dark underline">View Detail</button>
            <button type="button" class="text-navy underline">Invoice</button>
          </div>
        </div>
      </section>

      <!-- MOBILE ORDER DETAIL -->
      <section id="moview-detail" class="mov-panel hidden bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3 text-xs">
        <h2 class="font-headline text-base font-bold text-navy">Order #RR-8492</h2>
        <p class="text-on-surface-variant">Cdr. Vikram Singh • UPI Paid ₹2,450</p>
        <div class="p-3 rounded-lg bg-surface border border-outline-variant">
          <strong class="text-navy block">Commander Gold Lace Epaulettes (Standard)</strong>
          <span>SKU: RR-EP-CDR • Qty: 1 • ₹1,240</span>
        </div>
        <button type="button" class="min-h-[44px] rounded-lg bg-gold text-on-gold font-bold">Download GST Tax Invoice</button>
        <button type="button" class="min-h-[44px] rounded-lg border border-navy text-navy font-semibold">Print QR Shipping Label</button>
      </section>

      <!-- MOBILE MANUAL ORDER -->
      <section id="moview-manual" class="mov-panel hidden bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3 text-xs">
        <h2 class="font-headline text-base font-bold text-navy">Create Manual Order</h2>
        <input type="text" placeholder="Customer Name or Phone" aria-label="Customer" class="m-kb-input min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm">
        <input type="text" placeholder="Add Product / SKU" aria-label="Product SKU" class="m-kb-input min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm">
        <button type="button" class="min-h-[44px] rounded-lg bg-gold text-on-gold font-bold">Create Order</button>
      </section>
    </main>

    <!-- DEDICATED ADMIN BOTTOM NAV -->
    <nav id="mo-bottom-nav" aria-label="Admin Mobile Navigation" style="padding-bottom: env(safe-area-inset-bottom, 0px);" class="fixed bottom-0 inset-x-0 z-40 bg-navy text-on-navy border-t border-gold/40 shadow-lg">
      <div class="grid grid-cols-5">
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">dashboard</span><span class="text-[11px]">Dashboard</span></a>
        <a href="orders.php" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-gold font-bold"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">shopping_bag</span><span class="text-[11px]">Orders</span></a>
        <a href="../admin-products-mobile/AdminProductsMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">inventory_2</span><span class="text-[11px]">Products</span></a>
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html#m-inventory" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">notifications</span><span class="text-[11px]">Alerts</span></a>
        <button type="button" id="mo-bottom-more" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">menu</span><span class="text-[11px]">More</span></button>
      </div>
    </nav>
  </div>

  <script>
    (function () {
      const drawer = document.getElementById('mo-drawer');
      const bnav = document.getElementById('mo-bottom-nav');
      function syncNav() {
        const kb = document.activeElement && document.activeElement.classList.contains('m-kb-input');
        bnav.classList.toggle('hidden', kb || !drawer.classList.contains('hidden'));
      }
      document.getElementById('mo-drawer-open').addEventListener('click', () => { drawer.classList.remove('hidden'); syncNav(); });
      document.getElementById('mo-bottom-more').addEventListener('click', () => { drawer.classList.remove('hidden'); syncNav(); });
      document.getElementById('mo-drawer-close').addEventListener('click', () => { drawer.classList.add('hidden'); syncNav(); });
      document.getElementById('mo-drawer-backdrop').addEventListener('click', () => { drawer.classList.add('hidden'); syncNav(); });
      document.querySelectorAll('.m-kb-input').forEach((el) => { el.addEventListener('focus', syncNav); el.addEventListener('blur', syncNav); });

      function showView(v) {
        document.querySelectorAll('.mov-btn').forEach((b) => {
          const act = b.dataset.moview === v;
          b.classList.toggle('bg-navy', act);
          b.classList.toggle('text-on-navy', act);
          b.classList.toggle('bg-surface-card', !act);
          b.classList.toggle('text-navy', !act);
        });
        document.querySelectorAll('.mov-panel').forEach((p) => p.classList.toggle('hidden', p.id !== 'moview-' + v));
      }
      document.querySelectorAll('.mov-btn').forEach((b) => b.addEventListener('click', () => showView(b.dataset.moview)));
      document.getElementById('mo-manual-btn').addEventListener('click', () => showView('manual'));
      document.querySelectorAll('.mo-go-detail').forEach((b) => b.addEventListener('click', () => showView('detail')));
    })();
  </script>


</body></html>