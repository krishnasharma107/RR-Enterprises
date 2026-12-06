<?php $pageTitle = 'Customers — RR Enterprises Admin'; ?>
<?php include __DIR__ . '/../includes/admin/head-shared-1.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-20 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">

    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm px-3 py-2 flex items-center justify-between gap-2">
      <div class="flex items-center gap-2">
        <button type="button" id="mc-drawer-open" aria-label="Open admin menu" class="w-11 h-11 rounded-lg text-navy inline-flex items-center justify-center"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">menu</span></button>
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-8 w-8 rounded object-contain">
        <span class="font-headline text-xs font-bold text-navy uppercase">Customers</span>
      </div>
      <span class="px-2 py-0.5 rounded-full bg-gold-soft text-gold-dark text-[10px] font-bold">Demo data</span>
    </header>

    <div id="mc-drawer" class="hidden fixed inset-0 z-50" role="dialog" aria-modal="true" aria-label="Admin Navigation Drawer">
      <div id="mc-drawer-backdrop" class="fixed inset-0 bg-navy/60"></div>
      <nav class="relative w-72 max-w-[85vw] h-full bg-navy text-on-navy p-4 flex flex-col gap-2 overflow-y-auto">
        <div class="flex items-center justify-between border-b border-on-navy/15 pb-3">
          <span class="font-headline text-xs font-bold text-gold uppercase">Admin Panel</span>
          <button type="button" id="mc-drawer-close" aria-label="Close menu" class="w-11 h-11 rounded-lg text-on-navy inline-flex items-center justify-center"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">close</span></button>
        </div>
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Dashboard</a>
        <a href="customers.php" class="min-h-[44px] px-3 rounded-lg bg-gold text-on-gold font-bold flex items-center text-xs">Customers</a>
        <a href="../admin-bulk-enquiries-mobile/AdminBulkEnquiriesMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Bulk Enquiries</a>
        <a href="../admin-login-mobile/AdminLoginMobile.html" class="mt-auto min-h-[44px] px-3 rounded-lg bg-error text-on-error font-bold flex items-center text-xs">Logout</a>
      </nav>
    </div>

    <section class="px-3 pt-3 flex items-center gap-1.5 overflow-x-auto pb-1 text-[11px]">
      <button type="button" data-mcview="list" class="mcv-btn shrink-0 min-h-8 px-3 rounded-full bg-navy text-on-navy font-semibold">Directory</button>
      <button type="button" data-mcview="profile" class="mcv-btn shrink-0 min-h-8 px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold">Profile</button>
      <button type="button" data-mcview="deletion" class="mcv-btn shrink-0 min-h-8 px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold">Deletion (2)</button>
    </section>

    <main class="p-3 flex flex-col gap-3">
      <div class="bg-info-soft border border-info/30 rounded-lg px-3 py-2 text-[11px] text-info-dark font-medium">PII masked per DPDP Act.</div>
      <section id="mcview-list" class="mcv-panel flex flex-col gap-2.5 text-xs">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-1.5">
          <div class="flex justify-between"><strong class="text-navy text-sm">Cdr. Vikram Singh</strong><span class="px-2 py-0.5 rounded bg-success-soft text-success font-semibold">Verified</span></div>
          <p class="text-on-surface-variant font-mono">vik***@navy.in • 12 Orders (₹28,400)</p>
          <div class="flex justify-end pt-2 border-t border-outline-variant"><button type="button" class="mc-go-profile text-info-dark font-semibold underline">View Profile</button></div>
        </div>
      </section>

      <section id="mcview-profile" class="mcv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3 text-xs">
        <h2 class="font-headline text-base font-bold text-navy">Cdr. Vikram Singh</h2>
        <p class="text-on-surface-variant">Colaba Officers Mess, PIN 400005 (Masked)</p>
        <textarea rows="2" class="rounded-lg border border-outline-variant p-3 text-sm">Preferred size UK 9.</textarea>
        <button type="button" class="min-h-[44px] rounded-lg bg-gold text-on-gold font-bold">Save Notes</button>
      </section>

      <section id="mcview-deletion" class="mcv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2 text-xs">
        <strong class="text-navy">user_8921 (an***@yahoo.in)</strong>
        <button type="button" class="min-h-[44px] rounded-lg bg-error text-on-error font-bold">Anonymize PII</button>
      </section>
    </main>

    <nav aria-label="Admin Mobile Navigation" style="padding-bottom: env(safe-area-inset-bottom, 0px);" class="fixed bottom-0 inset-x-0 z-40 bg-navy text-on-navy border-t border-gold/40 shadow-lg">
      <div class="grid grid-cols-5">
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">dashboard</span><span class="text-[11px]">Dashboard</span></a>
        <a href="../admin-orders-mobile/AdminOrdersMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">shopping_bag</span><span class="text-[11px]">Orders</span></a>
        <a href="../admin-products-mobile/AdminProductsMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">inventory_2</span><span class="text-[11px]">Products</span></a>
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html#m-inventory" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">notifications</span><span class="text-[11px]">Alerts</span></a>
        <button type="button" id="mc-bottom-more" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-gold font-bold"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">menu</span><span class="text-[11px]">More</span></button>
      </div>
    </nav>
  </div>

  <script>
    (function () {
      const dr = document.getElementById('mc-drawer');
      document.getElementById('mc-drawer-open').addEventListener('click', () => dr.classList.remove('hidden'));
      document.getElementById('mc-bottom-more').addEventListener('click', () => dr.classList.remove('hidden'));
      document.getElementById('mc-drawer-close').addEventListener('click', () => dr.classList.add('hidden'));
      document.getElementById('mc-drawer-backdrop').addEventListener('click', () => dr.classList.add('hidden'));
      const views = document.querySelectorAll('.mcv-panel');
      const btns = document.querySelectorAll('.mcv-btn');
      function go(v) {
        views.forEach(p => p.classList.toggle('hidden', p.id !== 'mcview-' + v));
        btns.forEach(x => {
          const on = x.dataset.mcview === v;
          x.classList.toggle('bg-navy', on); x.classList.toggle('text-on-navy', on);
          x.classList.toggle('bg-surface-card', !on); x.classList.toggle('text-navy', !on);
        });
      }
      btns.forEach(b => b.addEventListener('click', () => go(b.dataset.mcview)));
      document.querySelectorAll('.mc-go-profile').forEach(b => b.addEventListener('click', () => go('profile')));
    })();
  </script>


</body></html>