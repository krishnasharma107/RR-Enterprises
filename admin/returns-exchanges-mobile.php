<?php $pageTitle = 'Returns &amp; Exchanges — RR Enterprises Admin'; ?>
<?php include __DIR__ . '/../includes/admin/head-shared-1.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-20 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">

    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm px-3 py-2 flex items-center justify-between gap-2">
      <div class="flex items-center gap-2">
        <button type="button" id="mrt-drawer-open" aria-label="Open admin menu" class="w-11 h-11 rounded-lg text-navy inline-flex items-center justify-center"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">menu</span></button>
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-8 w-8 rounded object-contain">
        <span class="font-headline text-xs font-bold text-navy uppercase">Returns</span>
      </div>
      <div class="flex items-center gap-1.5">
        <span class="px-2 py-0.5 rounded-full bg-gold-soft text-gold-dark text-[10px] font-bold">Demo data</span>
      </div>
    </header>

    <div id="mrt-drawer" class="hidden fixed inset-0 z-50" role="dialog" aria-modal="true" aria-label="Admin Navigation Drawer">
      <div id="mrt-drawer-backdrop" class="fixed inset-0 bg-navy/60"></div>
      <nav class="relative w-72 max-w-[85vw] h-full bg-navy text-on-navy p-4 flex flex-col gap-2 overflow-y-auto">
        <div class="flex items-center justify-between border-b border-on-navy/15 pb-3">
          <span class="font-headline text-xs font-bold text-gold uppercase">Admin Panel</span>
          <button type="button" id="mrt-drawer-close" aria-label="Close menu" class="w-11 h-11 rounded-lg text-on-navy inline-flex items-center justify-center"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">close</span></button>
        </div>
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Dashboard</a>
        <a href="returns.php" class="min-h-[44px] px-3 rounded-lg bg-gold text-on-gold font-bold flex items-center text-xs">Returns &amp; Exchanges</a>
        <a href="../admin-invoices-mobile/AdminInvoicesMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Invoices (GST)</a>
        <a href="../admin-login-mobile/AdminLoginMobile.html" class="mt-auto min-h-[44px] px-3 rounded-lg bg-error text-on-error font-bold flex items-center text-xs">Logout</a>
      </nav>
    </div>

    <section class="px-3 pt-3 flex items-center gap-1.5 overflow-x-auto pb-1 text-[11px]">
      <button type="button" data-mrtview="list" class="mrtv-btn shrink-0 min-h-8 px-3 rounded-full bg-navy text-on-navy font-semibold">Queue (14)</button>
      <button type="button" data-mrtview="detail" class="mrtv-btn shrink-0 min-h-8 px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold">Inspect #RET-408</button>
      <button type="button" data-mrtview="settings" class="mrtv-btn shrink-0 min-h-8 px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold">Window (7d)</button>
    </section>

    <main class="p-3 flex flex-col gap-3">
      <section id="mrtview-list" class="mrtv-panel flex flex-col gap-2.5 text-xs">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-2">
          <div class="flex items-center justify-between">
            <strong class="text-navy text-sm">#RET-408 • Lt. A. Verma</strong>
            <span class="px-2 py-0.5 rounded bg-warning-soft text-warning font-semibold">Pending</span>
          </div>
          <p class="text-on-surface-variant">White Naval Deck Shoes (UK 8 → UK 9 Exchange)</p>
          <div class="flex justify-end pt-2 border-t border-outline-variant">
            <button type="button" class="mrt-go-detail text-info-dark font-semibold underline">Review &amp; Approve</button>
          </div>
        </div>
        <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-2">
          <div class="flex items-center justify-between">
            <strong class="text-navy text-sm">#RET-405 • Capt. R. Menon</strong>
            <span class="px-2 py-0.5 rounded bg-success-soft text-success font-semibold">Restocked</span>
          </div>
          <p class="text-on-surface-variant">Gold Lace Epaulettes • Refund ₹1,450</p>
        </div>
      </section>

      <section id="mrtview-detail" class="mrtv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3 text-xs">
        <h2 class="font-headline text-base font-bold text-navy">#RET-408 • Size Exchange</h2>
        <div class="flex gap-3 p-2.5 rounded-lg bg-surface border border-outline-variant">
          <img src="https://lh3.googleusercontent.com/aida/ALJJyrATUDeqvMI0ouHUiMUFLKGYDEmFmtSuNL1BObWz-2hL96llo4suHr_-i1weR7BezXu73nqilU6gfFmmxpIHNH8OWpliCjwsofcs2snAtp-TiVRnqUjMlEs_VBRS_Weu99Iq2uQsJvzhXVawAantwBSRRCN6AqSX_aaFRuFexV3IpOCpYYGIbE-DLYH2MagWapmnJwg9noA-OyiP4IQfkhBihxSLdNzxHpW6qxkZdq7HJVgp9Czzj2xQkKRO" alt="White Naval Deck Shoes" class="w-16 h-16 rounded object-cover shrink-0">
          <div><strong class="text-navy block">White Naval Deck Shoes</strong><span class="text-on-surface-variant">UK 8 → UK 9 (14 in stock)</span></div>
        </div>
        <select aria-label="Pickup Staff" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm">
          <option>Assign Pickup: Amit Kumar</option>
          <option>Assign Pickup: Suresh Yadav</option>
        </select>
        <button type="button" class="min-h-[44px] rounded-lg bg-gold text-on-gold font-bold">Approve &amp; Schedule Pickup</button>
        <button type="button" class="min-h-[44px] rounded-lg border border-error text-error-dark font-semibold">Reject Request</button>
      </section>

      <section id="mrtview-settings" class="mrtv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3 text-xs">
        <h2 class="font-headline text-base font-bold text-navy">Return Window Setting</h2>
        <input type="number" value="7" aria-label="Return window days" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm">
        <button type="button" class="min-h-[44px] rounded-lg bg-gold text-on-gold font-bold">Save Policy</button>
      </section>
    </main>

    <nav aria-label="Admin Mobile Navigation" style="padding-bottom: env(safe-area-inset-bottom, 0px);" class="fixed bottom-0 inset-x-0 z-40 bg-navy text-on-navy border-t border-gold/40 shadow-lg">
      <div class="grid grid-cols-5">
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">dashboard</span><span class="text-[11px]">Dashboard</span></a>
        <a href="../admin-orders-mobile/AdminOrdersMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">shopping_bag</span><span class="text-[11px]">Orders</span></a>
        <a href="../admin-products-mobile/AdminProductsMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">inventory_2</span><span class="text-[11px]">Products</span></a>
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html#m-inventory" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">notifications</span><span class="text-[11px]">Alerts</span></a>
        <button type="button" id="mrt-bottom-more" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-gold font-bold"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">menu</span><span class="text-[11px]">More</span></button>
      </div>
    </nav>
  </div>

  <script>
    (function () {
      const dr = document.getElementById('mrt-drawer');
      document.getElementById('mrt-drawer-open').addEventListener('click', () => dr.classList.remove('hidden'));
      document.getElementById('mrt-bottom-more').addEventListener('click', () => dr.classList.remove('hidden'));
      document.getElementById('mrt-drawer-close').addEventListener('click', () => dr.classList.add('hidden'));
      document.getElementById('mrt-drawer-backdrop').addEventListener('click', () => dr.classList.add('hidden'));
      const views = document.querySelectorAll('.mrtv-panel');
      const btns = document.querySelectorAll('.mrtv-btn');
      function go(v) {
        views.forEach(p => p.classList.toggle('hidden', p.id !== 'mrtview-' + v));
        btns.forEach(b => {
          const on = b.dataset.mrtview === v;
          b.classList.toggle('bg-navy', on); b.classList.toggle('text-on-navy', on);
          b.classList.toggle('bg-surface-card', !on); b.classList.toggle('text-navy', !on);
        });
      }
      btns.forEach(b => b.addEventListener('click', () => go(b.dataset.mrtview)));
      document.querySelectorAll('.mrt-go-detail').forEach(b => b.addEventListener('click', () => go('detail')));
    })();
  </script>


</body></html>