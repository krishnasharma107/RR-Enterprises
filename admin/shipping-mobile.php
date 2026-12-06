<?php $pageTitle = 'Shipping — RR Enterprises Admin'; ?>
<?php include __DIR__ . '/../includes/admin/head-shared-1.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-20 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">

    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm px-3 py-2 flex items-center justify-between gap-2">
      <div class="flex items-center gap-2">
        <button type="button" id="msh-drawer-open" aria-label="Open admin menu" class="w-11 h-11 rounded-lg text-navy inline-flex items-center justify-center"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">menu</span></button>
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-8 w-8 rounded object-contain">
        <span class="font-headline text-xs font-bold text-navy uppercase">Shipping</span>
      </div>
      <span class="px-2 py-0.5 rounded-full bg-gold-soft text-gold-dark text-[10px] font-bold">Demo data</span>
    </header>

    <div id="msh-drawer" class="hidden fixed inset-0 z-50" role="dialog" aria-modal="true" aria-label="Admin Navigation Drawer">
      <div id="msh-drawer-backdrop" class="fixed inset-0 bg-navy/60"></div>
      <nav class="relative w-72 max-w-[85vw] h-full bg-navy text-on-navy p-4 flex flex-col gap-2 overflow-y-auto">
        <div class="flex items-center justify-between border-b border-on-navy/15 pb-3">
          <span class="font-headline text-xs font-bold text-gold uppercase">Admin Panel</span>
          <button type="button" id="msh-drawer-close" aria-label="Close menu" class="w-11 h-11 rounded-lg text-on-navy inline-flex items-center justify-center"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">close</span></button>
        </div>
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Dashboard</a>
        <a href="shipping.php" class="min-h-[44px] px-3 rounded-lg bg-gold text-on-gold font-bold flex items-center text-xs">Shipping</a>
        <a href="../admin-delivery-staff-mobile/AdminDeliveryStaffMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Delivery Staff</a>
        <a href="../admin-login-mobile/AdminLoginMobile.html" class="mt-auto min-h-[44px] px-3 rounded-lg bg-error text-on-error font-bold flex items-center text-xs">Logout</a>
      </nav>
    </div>

    <section class="px-3 pt-3 flex items-center gap-1.5 overflow-x-auto pb-1 text-[11px]">
      <button type="button" data-mshview="shipments" class="mshv-btn shrink-0 min-h-8 px-3 rounded-full bg-navy text-on-navy font-semibold">Shipments</button>
      <button type="button" data-mshview="zones" class="mshv-btn shrink-0 min-h-8 px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold">Zones &amp; PIN</button>
      <button type="button" data-mshview="rto" class="mshv-btn shrink-0 min-h-8 px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold">RTO (3)</button>
    </section>

    <main class="p-3 flex flex-col gap-3">
      <section id="mshview-shipments" class="mshv-panel flex flex-col gap-2.5 text-xs">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-1.5">
          <div class="flex justify-between"><strong class="text-navy">#RR-8492 • RR Fleet</strong><span class="px-2 py-0.5 rounded bg-info-soft text-info-dark font-semibold">Out for Delivery</span></div>
          <p class="text-on-surface-variant font-mono">AWB: RRE-MUM-8492 • PIN 400005</p>
        </div>
        <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-1.5">
          <div class="flex justify-between"><strong class="text-navy">#RR-8490 • BlueDart Air</strong><span class="px-2 py-0.5 rounded bg-gold-soft text-gold-dark font-semibold">In Transit</span></div>
          <p class="text-on-surface-variant font-mono">AWB: BD784512093IN • ETA 08 Dec</p>
        </div>
      </section>

      <section id="mshview-zones" class="mshv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3 text-xs">
        <h2 class="font-headline text-base font-bold text-navy">PIN Serviceability &amp; Free Threshold</h2>
        <input type="text" value="400005" aria-label="Check PIN" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm">
        <div class="p-2.5 rounded-lg bg-success-soft text-success font-semibold">400005: Serviceable • COD OK • 1-2 Days</div>
        <input type="number" value="1999" aria-label="Free shipping threshold" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm">
        <button type="button" class="min-h-[44px] rounded-lg bg-gold text-on-gold font-bold">Save Rules</button>
      </section>

      <section id="mshview-rto" class="mshv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2 text-xs">
        <strong class="text-navy">#RR-8475 • Kochi 682004 (RTO)</strong>
        <p class="text-on-surface-variant">3 attempts failed • Delhivery Surface</p>
        <button type="button" class="min-h-[44px] rounded-lg bg-navy text-on-navy font-semibold">Confirm RTO &amp; Restock</button>
      </section>
    </main>

    <nav aria-label="Admin Mobile Navigation" style="padding-bottom: env(safe-area-inset-bottom, 0px);" class="fixed bottom-0 inset-x-0 z-40 bg-navy text-on-navy border-t border-gold/40 shadow-lg">
      <div class="grid grid-cols-5">
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">dashboard</span><span class="text-[11px]">Dashboard</span></a>
        <a href="../admin-orders-mobile/AdminOrdersMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">shopping_bag</span><span class="text-[11px]">Orders</span></a>
        <a href="../admin-products-mobile/AdminProductsMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">inventory_2</span><span class="text-[11px]">Products</span></a>
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html#m-inventory" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">notifications</span><span class="text-[11px]">Alerts</span></a>
        <button type="button" id="msh-bottom-more" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-gold font-bold"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">menu</span><span class="text-[11px]">More</span></button>
      </div>
    </nav>
  </div>

  <script>
    (function () {
      const dr = document.getElementById('msh-drawer');
      document.getElementById('msh-drawer-open').addEventListener('click', () => dr.classList.remove('hidden'));
      document.getElementById('msh-bottom-more').addEventListener('click', () => dr.classList.remove('hidden'));
      document.getElementById('msh-drawer-close').addEventListener('click', () => dr.classList.add('hidden'));
      document.getElementById('msh-drawer-backdrop').addEventListener('click', () => dr.classList.add('hidden'));
      const views = document.querySelectorAll('.mshv-panel');
      const btns = document.querySelectorAll('.mshv-btn');
      btns.forEach(b => b.addEventListener('click', () => {
        const v = b.dataset.mshview;
        views.forEach(p => p.classList.toggle('hidden', p.id !== 'mshview-' + v));
        btns.forEach(x => {
          const on = x.dataset.mshview === v;
          x.classList.toggle('bg-navy', on); x.classList.toggle('text-on-navy', on);
          x.classList.toggle('bg-surface-card', !on); x.classList.toggle('text-navy', !on);
        });
      }));
    })();
  </script>


</body></html>