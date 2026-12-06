<?php $pageTitle = 'Inventory — RR Enterprises Admin'; ?>
<?php include __DIR__ . '/../includes/admin/head-shared-2.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-20 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">
    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm px-3 py-2 flex items-center justify-between gap-2">
      <div class="flex items-center gap-2"><a href="../admin-dashboard-mobile/AdminDashboardMobile.html" aria-label="Back" class="w-11 h-11 rounded-lg text-navy inline-flex items-center justify-center"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">arrow_back</span></a><span class="font-headline text-xs font-bold text-navy uppercase">Inventory</span></div>
      <span class="px-2 py-0.5 rounded-full bg-gold-soft text-gold-dark text-[10px] font-bold">Demo data</span>
    </header>

    <main class="p-3 flex flex-col gap-3 text-xs">
      <div class="grid grid-cols-2 gap-2">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-3"><span class="text-on-surface-variant block">Available</span><strong class="text-lg text-success">2,718</strong></div>
        <div class="bg-surface-card border border-outline-variant rounded-xl p-3"><span class="text-on-surface-variant block">Low / Out</span><strong class="text-lg text-error-dark">11 / 3</strong></div>
      </div>

      <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-2">
        <div class="flex justify-between"><strong class="text-navy">RR-EP-CDR</strong><span class="px-2 py-0.5 rounded bg-error-soft text-error-dark font-semibold">Out (0 avail)</span></div>
        <span class="text-on-surface-variant">Reserved: 4 • Min Threshold: 10</span>
        <button type="button" class="min-h-[44px] rounded-lg bg-gold text-on-gold font-bold">Receive / Adjust Stock</button>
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