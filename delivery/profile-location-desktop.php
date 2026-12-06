<?php $pageTitle = 'Partner Profile — RR Delivery Partner'; ?>
<?php include __DIR__ . '/../includes/delivery/head-shared-2.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[1024px] antialiased overflow-x-hidden" data-stitch-vh="min-h-[1024px]===min-h-screen">
  <header class="sticky top-0 z-30 bg-navy text-on-navy px-8 py-3 flex items-center justify-between gap-4 shadow-md">
    <span class="font-headline text-base font-bold text-gold">RR DELIVERY • PROFILE</span>
    <nav aria-label="Delivery Navigation" class="flex items-center gap-2">
      <a href="../delivery-home-desktop/DeliveryHomeDesktop.html" class="min-h-[44px] px-4 rounded-lg text-on-navy hover:bg-navy-light font-semibold text-xs inline-flex items-center">Home</a>
      <a href="../delivery-scan-desktop/DeliveryScanDesktop.html" class="min-h-[44px] px-4 rounded-lg text-on-navy hover:bg-navy-light font-semibold text-xs inline-flex items-center">Scan</a>
      <a href="../delivery-history-desktop/DeliveryHistoryDesktop.html" class="min-h-[44px] px-4 rounded-lg text-on-navy hover:bg-navy-light font-semibold text-xs inline-flex items-center">Orders</a>
      <a href="../delivery-profile-desktop/DeliveryProfileDesktop.html" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold text-xs inline-flex items-center">Profile</a>
    </nav>
    <span class="px-3 py-1 rounded-full bg-gold-soft text-gold-dark text-xs font-bold">Demo data</span>
  </header>

  <main class="max-w-2xl mx-auto p-6 flex flex-col gap-4">
    <section class="bg-surface-card border border-outline-variant rounded-xl p-6 flex items-center gap-4">
      <div class="w-16 h-16 rounded-full bg-navy text-gold font-headline text-xl font-bold flex items-center justify-center shrink-0">RK</div>
      <div>
        <h1 class="font-headline text-lg font-bold text-navy">Rajesh Kumar</h1>
        <p class="text-xs text-on-surface-variant">+91 98201 44510 • Area: Colaba, Navy Nagar &amp; Fort</p>
      </div>
    </section>

    <section class="bg-surface-card border border-outline-variant rounded-xl p-6 flex flex-col gap-2">
      <div class="flex items-center justify-between">
        <div class="flex items-center gap-2"><span class="material-symbols-outlined text-success-dark" aria-hidden="true">my_location</span><strong class="text-sm text-navy">Live Location Sharing (Optional)</strong></div>
        <input type="checkbox" checked aria-label="Live location toggle" class="w-6 h-6 rounded text-navy">
      </div>
      <p class="text-xs text-on-surface-variant">Privacy Note: Location is shared with RR Enterprises dispatch only while you are clocked in on an active delivery shift.</p>
    </section>

    <a href="../delivery-login-desktop/DeliveryLoginDesktop.html" class="min-h-[56px] rounded-xl bg-error text-on-error text-base font-bold flex items-center justify-center gap-2"><span class="material-symbols-outlined" aria-hidden="true">logout</span>Logout</a>
  </main>


</body></html>