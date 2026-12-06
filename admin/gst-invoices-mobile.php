<?php $pageTitle = 'GST Invoices — RR Enterprises Admin'; ?>
<?php include __DIR__ . '/../includes/admin/head-shared-1.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-20 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">

    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm px-3 py-2 flex items-center justify-between gap-2">
      <div class="flex items-center gap-2">
        <button type="button" id="mi-drawer-open" aria-label="Open admin menu" class="w-11 h-11 rounded-lg text-navy inline-flex items-center justify-center"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">menu</span></button>
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-8 w-8 rounded object-contain">
        <span class="font-headline text-xs font-bold text-navy uppercase">GST Invoices</span>
      </div>
      <div class="flex items-center gap-1.5">
        <span class="px-2 py-0.5 rounded-full bg-gold-soft text-gold-dark text-[10px] font-bold">Demo data</span>
        <button type="button" class="min-h-[40px] px-3 rounded-lg bg-gold text-on-gold text-xs font-bold">+ New</button>
      </div>
    </header>

    <div id="mi-drawer" class="hidden fixed inset-0 z-50" role="dialog" aria-modal="true" aria-label="Admin Navigation Drawer">
      <div id="mi-drawer-backdrop" class="fixed inset-0 bg-navy/60"></div>
      <nav class="relative w-72 max-w-[85vw] h-full bg-navy text-on-navy p-4 flex flex-col gap-2 overflow-y-auto">
        <div class="flex items-center justify-between border-b border-on-navy/15 pb-3">
          <span class="font-headline text-xs font-bold text-gold uppercase">Admin Panel</span>
          <button type="button" id="mi-drawer-close" aria-label="Close menu" class="w-11 h-11 rounded-lg text-on-navy inline-flex items-center justify-center"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">close</span></button>
        </div>
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Dashboard</a>
        <a href="invoices.php" class="min-h-[44px] px-3 rounded-lg bg-gold text-on-gold font-bold flex items-center text-xs">GST Invoices</a>
        <a href="../admin-shipping-mobile/AdminShippingMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Shipping</a>
        <a href="../admin-login-mobile/AdminLoginMobile.html" class="mt-auto min-h-[44px] px-3 rounded-lg bg-error text-on-error font-bold flex items-center text-xs">Logout</a>
      </nav>
    </div>

    <section class="px-3 pt-3 flex items-center gap-1.5 overflow-x-auto pb-1 text-[11px]">
      <button type="button" data-miview="list" class="miv-btn shrink-0 min-h-8 px-3 rounded-full bg-navy text-on-navy font-semibold">All Invoices</button>
      <button type="button" data-miview="preview" class="miv-btn shrink-0 min-h-8 px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold">Tax Invoice PDF</button>
    </section>

    <main class="p-3 flex flex-col gap-3">
      <section id="miview-list" class="miv-panel flex flex-col gap-2.5 text-xs">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-2">
          <div class="flex items-center justify-between">
            <strong class="font-mono text-navy">RRE/26-27/1042</strong>
            <span class="px-2 py-0.5 rounded bg-success-soft text-success font-semibold">Tax Invoice</span>
          </div>
          <div class="flex justify-between text-on-surface-variant">
            <span>Cdr. V. Singh • CGST+SGST</span>
            <strong class="text-navy">₹2,450</strong>
          </div>
          <div class="flex justify-end gap-4 pt-2 border-t border-outline-variant font-semibold">
            <button type="button" class="mi-go-preview text-info-dark underline">View PDF</button>
            <button type="button" class="text-navy underline">Email</button>
          </div>
        </div>
        <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-2">
          <div class="flex items-center justify-between">
            <strong class="font-mono text-error-dark">CN/26-27/0089</strong>
            <span class="px-2 py-0.5 rounded bg-info-soft text-info-dark font-semibold">Credit Note</span>
          </div>
          <div class="flex justify-between text-on-surface-variant">
            <span>Capt. M. Deshmukh • #RR-8483</span>
            <strong class="text-error-dark">-₹1,450</strong>
          </div>
        </div>
      </section>

      <section id="miview-preview" class="miv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3 text-xs">
        <h2 class="font-headline text-base font-bold text-navy">RRE/26-27/1042</h2>
        <p class="text-on-surface-variant">GSTIN: 27AABCR1234F1Z5 • HSN 6217 / 6505</p>
        <div class="p-3 rounded-lg bg-surface border border-outline-variant space-y-1">
          <div class="flex justify-between"><span>Taxable Value</span><strong>₹2,076.27</strong></div>
          <div class="flex justify-between"><span>CGST 9% + SGST 9%</span><strong>₹373.73</strong></div>
          <div class="flex justify-between text-navy font-bold pt-1 border-t border-outline-variant"><span>Total</span><span>₹2,450.00</span></div>
        </div>
        <button type="button" class="min-h-[44px] rounded-lg bg-gold text-on-gold font-bold">Download PDF</button>
      </section>
    </main>

    <nav aria-label="Admin Mobile Navigation" style="padding-bottom: env(safe-area-inset-bottom, 0px);" class="fixed bottom-0 inset-x-0 z-40 bg-navy text-on-navy border-t border-gold/40 shadow-lg">
      <div class="grid grid-cols-5">
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">dashboard</span><span class="text-[11px]">Dashboard</span></a>
        <a href="../admin-orders-mobile/AdminOrdersMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">shopping_bag</span><span class="text-[11px]">Orders</span></a>
        <a href="../admin-products-mobile/AdminProductsMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">inventory_2</span><span class="text-[11px]">Products</span></a>
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html#m-inventory" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">notifications</span><span class="text-[11px]">Alerts</span></a>
        <button type="button" id="mi-bottom-more" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-gold font-bold"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">menu</span><span class="text-[11px]">More</span></button>
      </div>
    </nav>
  </div>

  <script>
    (function () {
      const dr = document.getElementById('mi-drawer');
      document.getElementById('mi-drawer-open').addEventListener('click', () => dr.classList.remove('hidden'));
      document.getElementById('mi-bottom-more').addEventListener('click', () => dr.classList.remove('hidden'));
      document.getElementById('mi-drawer-close').addEventListener('click', () => dr.classList.add('hidden'));
      document.getElementById('mi-drawer-backdrop').addEventListener('click', () => dr.classList.add('hidden'));
      const views = document.querySelectorAll('.miv-panel');
      const btns = document.querySelectorAll('.miv-btn');
      function go(v) {
        views.forEach(p => p.classList.toggle('hidden', p.id !== 'miview-' + v));
        btns.forEach(b => {
          const on = b.dataset.miview === v;
          b.classList.toggle('bg-navy', on); b.classList.toggle('text-on-navy', on);
          b.classList.toggle('bg-surface-card', !on); b.classList.toggle('text-navy', !on);
        });
      }
      btns.forEach(b => b.addEventListener('click', () => go(b.dataset.miview)));
      document.querySelectorAll('.mi-go-preview').forEach(b => b.addEventListener('click', () => go('preview')));
    })();
  </script>


</body></html>