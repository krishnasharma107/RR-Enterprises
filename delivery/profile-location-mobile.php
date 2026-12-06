<?php $pageTitle = 'Partner Profile — RR Delivery Partner'; ?>
<?php include __DIR__ . '/../includes/delivery/head-shared-2.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased pb-24 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">
  <header class="sticky top-0 z-30 bg-navy text-on-navy px-4 py-3 flex items-center justify-between gap-2 shadow-md">
    <h1 class="font-headline text-base font-bold text-gold">Partner Profile</h1>
    <span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark text-[10px] font-bold">Demo data</span>
  </header>

  <main class="p-3 flex flex-col gap-3">
    <section class="bg-surface-card border border-outline-variant rounded-xl p-4 flex items-center gap-3.5">
      <div class="w-14 h-14 rounded-full bg-navy text-gold font-headline text-lg font-bold flex items-center justify-center shrink-0">RK</div>
      <div>
        <strong class="font-headline text-base text-navy block">Rajesh Kumar</strong>
        <span class="text-xs text-on-surface-variant block">+91 98201 44510</span>
        <span class="text-xs font-bold text-navy block mt-0.5">Area: Colaba, Navy Nagar &amp; Fort</span>
      </div>
    </section>

    <section class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2.5">
      <div class="flex items-center justify-between">
        <div class="flex items-center gap-2"><span class="material-symbols-outlined text-success-dark" aria-hidden="true">my_location</span><strong class="text-sm text-navy">Live Location Sharing</strong></div>
        <input type="checkbox" checked aria-label="Live location toggle" class="w-6 h-6 rounded text-navy">
      </div>
      <p class="text-xs text-on-surface-variant">Privacy Note: Location is shared with RR Enterprises dispatch only while you are clocked in on an active delivery shift.</p>
    </section>

    <a href="../delivery-login-mobile/DeliveryLoginMobile.html" class="w-full min-h-[56px] rounded-xl bg-error text-on-error text-base font-bold flex items-center justify-center gap-2 mt-2">
      <span class="material-symbols-outlined" aria-hidden="true">logout</span>Logout
    </a>
  </main>

  <nav aria-label="Delivery Bottom Navigation" style="padding-bottom: env(safe-area-inset-bottom, 0px);" class="fixed bottom-0 inset-x-0 z-40 bg-navy text-on-navy border-t-2 border-gold shadow-lg">
    <div class="grid grid-cols-4">
      <a href="../delivery-home-mobile/DeliveryHomeMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[60px] text-on-navy"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">home</span><span class="text-xs">Home</span></a>
      <a href="../delivery-scan-mobile/DeliveryScanMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[60px] text-on-navy"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">qr_code_scanner</span><span class="text-xs">Scan</span></a>
      <a href="../delivery-history-mobile/DeliveryHistoryMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[60px] text-on-navy"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">local_shipping</span><span class="text-xs">Orders</span></a>
      <a href="../delivery-profile-mobile/DeliveryProfileMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[60px] text-gold font-bold"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">person</span><span class="text-xs">Profile</span></a>
    </div>
  </nav>


</body></html>