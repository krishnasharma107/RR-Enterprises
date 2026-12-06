<?php $pageTitle = 'Categories — RR Enterprises Admin'; ?>
<?php include __DIR__ . '/../includes/admin/head-shared-2.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-20 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">
    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm px-3 py-2 flex items-center justify-between gap-2">
      <div class="flex items-center gap-2">
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" aria-label="Back to dashboard" class="w-11 h-11 rounded-lg text-navy inline-flex items-center justify-center"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">arrow_back</span></a>
        <span class="font-headline text-xs font-bold text-navy uppercase">Categories</span>
      </div>
      <div class="flex items-center gap-1.5">
        <span class="px-2 py-0.5 rounded-full bg-gold-soft text-gold-dark text-[10px] font-bold">Demo data</span>
        <button type="button" class="min-h-[40px] px-3 rounded-lg bg-gold text-on-gold text-xs font-bold">+ Add</button>
      </div>
    </header>

    <main class="p-3 flex flex-col gap-3 text-xs">
      <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-2">
        <div class="flex items-center gap-3">
          <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Epaulettes" class="w-12 h-12 rounded-lg object-cover border border-outline-variant">
          <div class="flex-1"><strong class="text-navy block">Epaulettes &amp; Badges</strong><span class="text-on-surface-variant">24 products • Rank options</span></div>
          <span class="px-2 py-0.5 rounded bg-success-soft text-success font-semibold">Visible</span>
        </div>
        <div class="flex justify-between pt-2 border-t border-outline-variant font-semibold">
          <a href="../admin-products-mobile/AdminProductsMobile.html" class="text-info-dark underline">+ Add Product</a>
          <span class="text-error-dark underline">Delete</span>
        </div>
      </div>

      <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-2">
        <div class="flex items-center gap-3">
          <img src="https://lh3.googleusercontent.com/aida/ALJJyrBaVurEUrccfKO2FGyyzG-kOqotxvs9SooCngNMa2cSHZ3jy6CS-DGPl4ABarDktY1fgQ35ObDcsdJNiCWIG_JHuEOR-UytrhO5xcmcIyhaYnlIcvjfqQEO-LvbAKrpNpGEzWeuJZiZsA7XbDfSsKlgDcRnj_VCyqs68fgQ1H3C493wv7_V1RnNu6Xn8NBY_hQ8KKSRFKji7MVmQMWPpV48NhJk7U7kDW6lUAsBbjB4-e-cW-tA0qMPkBN4GZI" alt="Caps" class="w-12 h-12 rounded-lg object-cover border border-outline-variant">
          <div class="flex-1"><strong class="text-navy block">Caps &amp; Berets</strong><span class="text-on-surface-variant">18 products • Uniform sizes S-XXL</span></div>
          <span class="px-2 py-0.5 rounded bg-success-soft text-success font-semibold">Visible</span>
        </div>
        <div class="flex justify-between pt-2 border-t border-outline-variant font-semibold">
          <a href="../admin-products-mobile/AdminProductsMobile.html" class="text-info-dark underline">+ Add Product</a>
          <span class="text-error-dark underline">Delete</span>
        </div>
      </div>
    </main>

    <nav aria-label="Admin Mobile Navigation" style="padding-bottom: env(safe-area-inset-bottom, 0px);" class="fixed bottom-0 inset-x-0 z-40 bg-navy text-on-navy border-t border-gold/40 shadow-lg">
      <div class="grid grid-cols-5">
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">dashboard</span><span class="text-[11px]">Dashboard</span></a>
        <a href="../admin-orders-mobile/AdminOrdersMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">shopping_bag</span><span class="text-[11px]">Orders</span></a>
        <a href="../admin-products-mobile/AdminProductsMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-gold font-bold"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">inventory_2</span><span class="text-[11px]">Products</span></a>
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html#m-inventory" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">notifications</span><span class="text-[11px]">Alerts</span></a>
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">menu</span><span class="text-[11px]">More</span></a>
      </div>
    </nav>
  </div>


</body></html>