<?php $pageTitle = 'Order #RRE-49108 — RR Delivery Partner'; ?>
<?php include __DIR__ . '/../includes/delivery/head-shared-2.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased pb-24 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">
  <header class="sticky top-0 z-30 bg-navy text-on-navy px-3 py-3 flex items-center justify-between gap-2 shadow-md">
    <div class="flex items-center gap-2">
      <a href="../delivery-home-mobile/DeliveryHomeMobile.html" aria-label="Back to home" class="w-11 h-11 rounded-lg bg-navy-light inline-flex items-center justify-center"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">arrow_back</span></a>
      <div>
        <h1 class="font-headline text-base font-bold text-gold">#RRE-49108</h1>
        <span class="text-[11px] text-on-navy/80">Out for Delivery</span>
      </div>
    </div>
    <span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark text-[10px] font-bold">Demo data</span>
  </header>

  <main class="p-3 flex flex-col gap-3">
    <section class="bg-error-soft border-2 border-error rounded-xl p-4 flex items-center justify-between">
      <div><span class="text-xs font-bold text-error-dark block">CASH ON DELIVERY</span><strong class="font-headline text-2xl font-bold text-error-dark tabular-nums">₹2,450</strong></div>
      <span class="px-3 py-1 rounded-lg bg-surface-card text-navy text-xs font-bold border border-outline-variant">Collect Before OTP</span>
    </section>

    <section class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3">
      <div class="flex items-center justify-between gap-2">
        <div><span class="text-[11px] text-on-surface-variant block">Customer</span><strong class="text-base text-navy">Cdr. Vikramaditya Nair</strong></div>
        <a href="tel:+919820012345" class="min-h-[56px] px-4 rounded-xl bg-success-dark text-on-success text-sm font-bold inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">call</span>Call</a>
      </div>
      <div class="border-t border-outline-variant pt-3 flex flex-col gap-2">
        <span class="text-[11px] font-bold text-navy uppercase">Delivery Address</span>
        <p class="text-sm text-on-surface font-medium">Qtrs 14B, Officers Enclave, Navy Nagar Gate 2, Colaba, Mumbai 400005</p>
        <button type="button" class="w-full min-h-[56px] rounded-xl border-2 border-navy text-navy text-sm font-bold inline-flex items-center justify-center gap-2"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">map</span>Open in Maps</button>
      </div>
    </section>

    <section class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2.5">
      <h2 class="font-headline text-sm font-bold text-navy">Items (2)</h2>
      <div class="flex justify-between items-center py-2 border-b border-outline-variant text-xs">
        <div><strong class="text-navy block text-sm">Indian Navy Peak Cap</strong><span class="text-on-surface-variant">Size: 58cm • SKU: RRE-CAP-58</span></div>
        <strong class="text-navy text-sm">x1</strong>
      </div>
      <div class="flex justify-between items-center py-1 text-xs">
        <div><strong class="text-navy block text-sm">Commander Gold Epaulettes</strong><span class="text-on-surface-variant">Pair • SKU: RRE-EPA-CDR</span></div>
        <strong class="text-navy text-sm">x1</strong>
      </div>
    </section>

    <section class="bg-gold-soft border border-gold rounded-xl p-3.5 text-xs text-navy">
      <strong class="block mb-0.5">Delivery Note:</strong>
      Call at Navy Nagar Gate 2 for visitor pass clearance.
    </section>

    <section class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2 text-xs">
      <h2 class="font-headline text-sm font-bold text-navy">Status Timeline</h2>
      <div class="flex items-center gap-2 text-success-dark font-semibold"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">check_circle</span><span>Picked Up from Hub • 09:15 AM</span></div>
      <div class="flex items-center gap-2 text-navy font-bold"><span class="material-symbols-outlined text-[18px] text-gold-dark" aria-hidden="true">local_shipping</span><span>Out for Delivery • 10:05 AM</span></div>
    </section>

    <div class="grid grid-cols-2 gap-2.5 pt-1">
      <a href="../delivery-status-update-mobile/DeliveryStatusUpdateMobile.html" class="min-h-[56px] rounded-xl border-2 border-navy text-navy text-sm font-bold flex items-center justify-center">Update Status</a>
      <a href="../delivery-otp-confirm-mobile/DeliveryOtpConfirmMobile.html" class="min-h-[56px] rounded-xl bg-gold text-on-gold text-sm font-bold flex items-center justify-center">Confirm OTP</a>
    </div>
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