<?php $pageTitle = 'Products Management — RR Enterprises Admin'; ?>
<?php include __DIR__ . '/../includes/admin/head-shared-1.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-20 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">

    <!-- COMPACT MOBILE HEADER -->
    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm px-3 py-2 flex items-center justify-between gap-2">
      <div class="flex items-center gap-2">
        <button type="button" id="mp-drawer-open" aria-label="Open admin menu" class="w-11 h-11 rounded-lg text-navy inline-flex items-center justify-center"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">menu</span></button>
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-8 w-8 rounded object-contain">
        <span class="font-headline text-xs font-bold text-navy uppercase">Products</span>
      </div>
      <div class="flex items-center gap-1.5">
        <span class="px-2 py-0.5 rounded-full bg-gold-soft text-gold-dark text-[10px] font-bold">Demo data</span>
        <button type="button" id="mp-add-btn" class="min-h-[40px] px-3 rounded-lg bg-gold text-on-gold text-xs font-bold">+ Add</button>
      </div>
    </header>

    <!-- OFF-CANVAS NAVY DRAWER -->
    <div id="mp-drawer" class="hidden fixed inset-0 z-50" role="dialog" aria-modal="true" aria-label="Admin Navigation Drawer">
      <div id="mp-drawer-backdrop" class="fixed inset-0 bg-navy/60"></div>
      <nav class="relative w-72 max-w-[85vw] h-full bg-navy text-on-navy p-4 flex flex-col gap-3 overflow-y-auto">
        <div class="flex items-center justify-between border-b border-on-navy/15 pb-3">
          <span class="font-headline text-xs font-bold text-gold uppercase">Admin Panel</span>
          <button type="button" id="mp-drawer-close" aria-label="Close menu" class="w-11 h-11 rounded-lg text-on-navy inline-flex items-center justify-center"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">close</span></button>
        </div>
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Dashboard</a>
        <a href="products.php" class="min-h-[44px] px-3 rounded-lg bg-gold text-on-gold font-bold flex items-center text-xs">Products</a>
        <a href="../admin-orders-mobile/AdminOrdersMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Orders</a>
        <a href="../admin-login-mobile/AdminLoginMobile.html" class="mt-auto min-h-[44px] px-3 rounded-lg bg-error text-on-error font-bold flex items-center text-xs">Logout</a>
      </nav>
    </div>

    <!-- VIEW & STATE SWITCHER -->
    <section class="px-3 pt-3 flex items-center gap-1.5 overflow-x-auto pb-1 text-[11px]">
      <button type="button" data-mpview="list" class="mpv-btn shrink-0 min-h-8 px-3 rounded-full bg-navy text-on-navy font-semibold">List</button>
      <button type="button" data-mpview="form" class="mpv-btn shrink-0 min-h-8 px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold">Add/Edit</button>
      <button type="button" id="mp-filter-open" class="shrink-0 min-h-8 px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold">Filters</button>
    </section>

    <main class="p-3 flex flex-col gap-3">

      <!-- MOBILE PRODUCT DATA CARDS -->
      <section id="mpview-list" class="mpv-panel flex flex-col gap-2.5 text-xs">
        <input type="search" aria-label="Search products" placeholder="Search SKU, name, HSN..." class="m-kb-input w-full min-h-[44px] rounded-lg border border-outline-variant bg-surface-card px-3 text-sm text-navy">

        <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-2">
          <div class="flex items-center gap-3">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Epaulettes" class="w-12 h-12 rounded-lg object-cover border border-outline-variant">
            <div class="flex-1 min-w-0">
              <strong class="text-navy block truncate">Commander Gold Lace Epaulettes</strong>
              <span class="text-on-surface-variant">SKU: RR-EP-CDR • Indian Navy</span>
            </div>
            <span class="px-2 py-0.5 rounded bg-success-soft text-success font-semibold">Active</span>
          </div>
          <div class="flex items-center justify-between pt-2 border-t border-outline-variant">
            <span><strong>₹1,240</strong> • <span class="text-error-dark font-bold">0 in stock</span></span>
            <div class="flex gap-2 font-semibold">
              <button type="button" class="mp-go-edit text-info-dark underline">Edit</button>
              <button type="button" class="text-error-dark underline">Archive</button>
            </div>
          </div>
        </div>

        <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-2">
          <div class="flex items-center gap-3">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrBaVurEUrccfKO2FGyyzG-kOqotxvs9SooCngNMa2cSHZ3jy6CS-DGPl4ABarDktY1fgQ35ObDcsdJNiCWIG_JHuEOR-UytrhO5xcmcIyhaYnlIcvjfqQEO-LvbAKrpNpGEzWeuJZiZsA7XbDfSsKlgDcRnj_VCyqs68fgQ1H3C493wv7_V1RnNu6Xn8NBY_hQ8KKSRFKji7MVmQMWPpV48NhJk7U7kDW6lUAsBbjB4-e-cW-tA0qMPkBN4GZI" alt="Peak Cap" class="w-12 h-12 rounded-lg object-cover border border-outline-variant">
            <div class="flex-1 min-w-0">
              <strong class="text-navy block truncate">Indian Navy Officer Peak Cap</strong>
              <span class="text-on-surface-variant">SKU: RR-CAP-57 • Size 57</span>
            </div>
            <span class="px-2 py-0.5 rounded bg-success-soft text-success font-semibold">Active</span>
          </div>
          <div class="flex items-center justify-between pt-2 border-t border-outline-variant">
            <span><strong>₹1,850</strong> • <span class="text-warning font-bold">3 left</span></span>
            <div class="flex gap-2 font-semibold">
              <button type="button" class="mp-go-edit text-info-dark underline">Edit</button>
              <button type="button" class="text-error-dark underline">Archive</button>
            </div>
          </div>
        </div>
      </section>

      <!-- MOBILE FULL-WIDTH ADD/EDIT FORM -->
      <section id="mpview-form" class="mpv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3 text-xs">
        <h2 class="font-headline text-base font-bold text-navy">Add / Edit Product</h2>
        <input type="text" value="Commander Gold Lace Epaulettes" aria-label="Product Name" class="m-kb-input min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm">
        <div class="grid grid-cols-2 gap-2">
          <input type="text" value="RR-EP-CDR" aria-label="SKU" class="m-kb-input min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm">
          <input type="number" value="1240" aria-label="Selling Price" class="m-kb-input min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm">
        </div>
        <select aria-label="Service" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm"><option>Indian Navy</option><option>Indian Army</option><option>Merchant Navy</option></select>
        <button type="button" class="min-h-[44px] rounded-lg bg-gold text-on-gold font-bold text-sm">Save Product</button>
      </section>

    </main>

    <!-- FILTER BOTTOM SHEET -->
    <div id="mp-filter-sheet" class="hidden fixed inset-0 z-50 flex items-end" role="dialog" aria-modal="true" aria-label="Product Filters">
      <div id="mp-filter-backdrop" class="fixed inset-0 bg-navy/60"></div>
      <div class="relative z-10 w-full bg-surface-card rounded-t-2xl p-4 flex flex-col gap-3 text-xs">
        <strong class="font-headline text-sm text-navy">Filter Products</strong>
        <select aria-label="Category" class="min-h-[44px] rounded-lg border border-outline-variant px-3"><option>All Categories</option><option>Epaulettes</option><option>Caps</option></select>
        <select aria-label="Status" class="min-h-[44px] rounded-lg border border-outline-variant px-3"><option>All Status</option><option>Active</option><option>Draft</option></select>
        <button type="button" id="mp-filter-apply" class="min-h-[44px] rounded-lg bg-gold text-on-gold font-bold">Apply Filters</button>
      </div>
    </div>

    <!-- DEDICATED ADMIN BOTTOM NAV -->
    <nav id="mp-bottom-nav" aria-label="Admin Mobile Navigation" style="padding-bottom: env(safe-area-inset-bottom, 0px);" class="fixed bottom-0 inset-x-0 z-40 bg-navy text-on-navy border-t border-gold/40 shadow-lg">
      <div class="grid grid-cols-5">
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">dashboard</span><span class="text-[11px]">Dashboard</span></a>
        <a href="../admin-orders-mobile/AdminOrdersMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">shopping_bag</span><span class="text-[11px]">Orders</span></a>
        <a href="products.php" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-gold font-bold"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">inventory_2</span><span class="text-[11px]">Products</span></a>
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html#m-inventory" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">notifications</span><span class="text-[11px]">Alerts</span></a>
        <button type="button" id="mp-bottom-more" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">menu</span><span class="text-[11px]">More</span></button>
      </div>
    </nav>
  </div>

  <script>
    (function () {
      const drawer = document.getElementById('mp-drawer');
      const fsheet = document.getElementById('mp-filter-sheet');
      const bnav = document.getElementById('mp-bottom-nav');
      function syncNav() {
        const kb = document.activeElement && document.activeElement.classList.contains('m-kb-input');
        bnav.classList.toggle('hidden', kb || !drawer.classList.contains('hidden') || !fsheet.classList.contains('hidden'));
      }
      document.getElementById('mp-drawer-open').addEventListener('click', () => { drawer.classList.remove('hidden'); syncNav(); });
      document.getElementById('mp-bottom-more').addEventListener('click', () => { drawer.classList.remove('hidden'); syncNav(); });
      document.getElementById('mp-drawer-close').addEventListener('click', () => { drawer.classList.add('hidden'); syncNav(); });
      document.getElementById('mp-drawer-backdrop').addEventListener('click', () => { drawer.classList.add('hidden'); syncNav(); });
      document.getElementById('mp-filter-open').addEventListener('click', () => { fsheet.classList.remove('hidden'); syncNav(); });
      document.getElementById('mp-filter-apply').addEventListener('click', () => { fsheet.classList.add('hidden'); syncNav(); });
      document.getElementById('mp-filter-backdrop').addEventListener('click', () => { fsheet.classList.add('hidden'); syncNav(); });
      document.querySelectorAll('.m-kb-input').forEach((el) => { el.addEventListener('focus', syncNav); el.addEventListener('blur', syncNav); });

      function showView(v) {
        document.querySelectorAll('.mpv-btn').forEach((b) => {
          const act = b.dataset.mpview === v;
          b.classList.toggle('bg-navy', act);
          b.classList.toggle('text-on-navy', act);
          b.classList.toggle('bg-surface-card', !act);
          b.classList.toggle('text-navy', !act);
        });
        document.querySelectorAll('.mpv-panel').forEach((p) => p.classList.toggle('hidden', p.id !== 'mpview-' + v));
      }
      document.querySelectorAll('.mpv-btn').forEach((b) => b.addEventListener('click', () => showView(b.dataset.mpview)));
      document.getElementById('mp-add-btn').addEventListener('click', () => showView('form'));
      document.querySelectorAll('.mp-go-edit').forEach((b) => b.addEventListener('click', () => showView('form')));
    })();
  </script>


</body></html>