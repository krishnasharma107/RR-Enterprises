<?php $pageTitle = 'QR Scanner — RR Enterprises Admin'; ?>
<?php include __DIR__ . '/../includes/admin/head-shared-2.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-20 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">
    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm px-3 py-2 flex items-center justify-between gap-2">
      <div class="flex items-center gap-2"><a href="../admin-dashboard-mobile/AdminDashboardMobile.html" aria-label="Back" class="w-11 h-11 rounded-lg text-navy inline-flex items-center justify-center"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">arrow_back</span></a><span class="font-headline text-xs font-bold text-navy uppercase">QR Scanner</span></div>
      <span class="px-2 py-0.5 rounded-full bg-gold-soft text-gold-dark text-[10px] font-bold">Demo data</span>
    </header>

    <main class="p-3 flex flex-col gap-3 text-xs">
      <!-- Full-width Camera Scan Area -->
      <div class="h-64 rounded-2xl bg-navy text-on-navy flex flex-col items-center justify-center gap-2 border-2 border-gold/60">
        <span class="material-symbols-outlined text-gold text-[52px]" aria-hidden="true">qr_code_scanner</span>
        <span class="font-bold">Full-Screen Camera Scan</span>
        <span class="text-[11px] text-on-navy/75">Align QR or Barcode inside frame</span>
      </div>

      <div class="flex gap-2">
        <input type="text" value="#RR-8492" aria-label="Manual code" class="flex-1 min-h-[44px] rounded-lg border border-outline-variant bg-surface-card px-3 text-sm text-navy">
        <button type="button" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Lookup</button>
      </div>

      <div class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex flex-col gap-2">
        <div class="flex justify-between"><strong class="text-navy">#RR-8492 • Cdr. V. Singh</strong><span class="px-2 py-0.5 rounded bg-info-soft text-info-dark font-semibold">Out for Delivery</span></div>
        <span class="text-on-surface-variant">3 items • Amit Kumar</span>
        <button type="button" class="min-h-[44px] rounded-lg bg-navy text-on-navy font-bold">Update Order Status</button>
      </div>
    </main>

    <nav aria-label="Admin Mobile Navigation" style="padding-bottom: env(safe-area-inset-bottom, 0px);" class="fixed bottom-0 inset-x-0 z-40 bg-navy text-on-navy border-t border-gold/40 shadow-lg">
      <div class="grid grid-cols-5">
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">dashboard</span><span class="text-[11px]">Dashboard</span></a>
        <a href="../admin-orders-mobile/AdminOrdersMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-gold font-bold"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">shopping_bag</span><span class="text-[11px]">Orders</span></a>
        <a href="../admin-products-mobile/AdminProductsMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">inventory_2</span><span class="text-[11px]">Products</span></a>
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html#m-inventory" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">notifications</span><span class="text-[11px]">Alerts</span></a>
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">menu</span><span class="text-[11px]">More</span></a>
      </div>
    </nav>
  </div>


</body></html>