<?php $pageTitle = 'Delivery History &amp; COD — RR Delivery Partner'; ?>
<?php include __DIR__ . '/../includes/delivery/head-shared-2.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased pb-24 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">
  <header class="sticky top-0 z-30 bg-navy text-on-navy px-4 py-3 flex items-center justify-between gap-2 shadow-md">
    <h1 class="font-headline text-base font-bold text-gold">Delivery History &amp; COD</h1>
    <span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark text-[10px] font-bold">Demo data</span>
  </header>

  <main class="p-3 flex flex-col gap-3">
    <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex items-center gap-2">
      <select aria-label="Date filter" class="flex-1 min-h-[48px] rounded-lg border-2 border-outline-variant px-3 text-xs font-bold text-navy">
        <option>Today (06 Dec 2026)</option>
        <option>Yesterday</option>
        <option>Last 7 Days</option>
      </select>
      <span class="px-3 py-2 rounded-lg bg-navy text-on-navy text-xs font-bold">6 Done</span>
    </div>

    <section class="bg-navy text-on-navy rounded-xl p-4 grid grid-cols-3 gap-2 text-center">
      <div><span class="text-[10px] text-on-navy/75 block">COD Collected</span><strong class="text-base font-bold text-gold tabular-nums">₹6,750</strong></div>
      <div><span class="text-[10px] text-on-navy/75 block">Deposited</span><strong class="text-base font-bold text-success-soft tabular-nums">₹2,500</strong></div>
      <div><span class="text-[10px] text-on-navy/75 block">Pending Deposit</span><strong class="text-base font-bold text-error-soft tabular-nums">₹4,250</strong></div>
    </section>

    <article class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex items-center justify-between gap-2">
      <div>
        <strong class="text-sm text-navy block">#RRE-49099 • Colaba</strong>
        <span class="text-xs text-on-surface-variant">Delivered 09:42 AM • COD ₹1,800</span>
      </div>
      <span class="px-2.5 py-1 rounded-full bg-success-soft text-success-dark text-xs font-bold">Delivered</span>
    </article>

    <article class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex items-center justify-between gap-2">
      <div>
        <strong class="text-sm text-navy block">#RRE-49094 • Cuffe Parade</strong>
        <span class="text-xs text-on-surface-variant">Delivered 08:55 AM • Prepaid</span>
      </div>
      <span class="px-2.5 py-1 rounded-full bg-success-soft text-success-dark text-xs font-bold">Delivered</span>
    </article>

    <article class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex items-center justify-between gap-2">
      <div>
        <strong class="text-sm text-navy block">#RRE-49088 • Fort</strong>
        <span class="text-xs text-on-surface-variant">Attempted 08:20 AM • Customer unavailable</span>
      </div>
      <span class="px-2.5 py-1 rounded-full bg-error-soft text-error-dark text-xs font-bold">Failed</span>
    </article>
  </main>

  <nav aria-label="Delivery Bottom Navigation" style="padding-bottom: env(safe-area-inset-bottom, 0px);" class="fixed bottom-0 inset-x-0 z-40 bg-navy text-on-navy border-t-2 border-gold shadow-lg">
    <div class="grid grid-cols-4">
      <a href="../delivery-home-mobile/DeliveryHomeMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[60px] text-on-navy"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">home</span><span class="text-xs">Home</span></a>
      <a href="../delivery-scan-mobile/DeliveryScanMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[60px] text-on-navy"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">qr_code_scanner</span><span class="text-xs">Scan</span></a>
      <a href="../delivery-history-mobile/DeliveryHistoryMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[60px] text-gold font-bold"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">local_shipping</span><span class="text-xs">Orders</span></a>
      <a href="../delivery-profile-mobile/DeliveryProfileMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[60px] text-on-navy"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">person</span><span class="text-xs">Profile</span></a>
    </div>
  </nav>


</body></html>