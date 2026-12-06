<?php $pageTitle = 'Order #RRE-49108 — RR Delivery Partner'; ?>
<?php include __DIR__ . '/../includes/delivery/head-shared-2.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[1024px] antialiased overflow-x-hidden" data-stitch-vh="min-h-[1024px]===min-h-screen">
  <header class="sticky top-0 z-30 bg-navy text-on-navy px-8 py-3 flex items-center justify-between gap-4 shadow-md">
    <div class="flex items-center gap-3">
      <a href="../delivery-home-desktop/DeliveryHomeDesktop.html" class="min-h-[44px] px-3 rounded-lg bg-navy-light text-on-navy text-xs font-bold inline-flex items-center gap-1"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>Back</a>
      <span class="font-headline text-base font-bold text-gold">Order #RRE-49108</span>
    </div>
    <nav aria-label="Delivery Navigation" class="flex items-center gap-2">
      <a href="../delivery-home-desktop/DeliveryHomeDesktop.html" class="min-h-[44px] px-4 rounded-lg text-on-navy hover:bg-navy-light font-semibold text-xs inline-flex items-center">Home</a>
      <a href="../delivery-scan-desktop/DeliveryScanDesktop.html" class="min-h-[44px] px-4 rounded-lg text-on-navy hover:bg-navy-light font-semibold text-xs inline-flex items-center">Scan</a>
      <a href="../delivery-history-desktop/DeliveryHistoryDesktop.html" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold text-xs inline-flex items-center">Orders</a>
      <a href="../delivery-profile-desktop/DeliveryProfileDesktop.html" class="min-h-[44px] px-4 rounded-lg text-on-navy hover:bg-navy-light font-semibold text-xs inline-flex items-center">Profile</a>
    </nav>
    <span class="px-3 py-1 rounded-full bg-gold-soft text-gold-dark text-xs font-bold">Demo data</span>
  </header>

  <main class="max-w-5xl mx-auto p-6 grid grid-cols-12 gap-5">
    <div class="col-span-7 flex flex-col gap-4">
      <section class="bg-surface-card border border-outline-variant rounded-xl p-5 flex flex-col gap-3">
        <div class="flex items-center justify-between">
          <div><span class="text-xs text-on-surface-variant block">Customer</span><strong class="text-lg text-navy">Cdr. Vikramaditya Nair</strong></div>
          <a href="tel:+919820012345" class="min-h-[56px] px-5 rounded-xl bg-success-dark text-on-success text-sm font-bold inline-flex items-center gap-2"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">call</span>Call Customer</a>
        </div>
        <div class="border-t border-outline-variant pt-3 flex items-center justify-between gap-4">
          <p class="text-sm text-on-surface font-medium">Qtrs 14B, Officers Enclave, Navy Nagar Gate 2, Colaba, Mumbai 400005</p>
          <button type="button" class="min-h-[56px] px-4 rounded-xl border-2 border-navy text-navy text-xs font-bold shrink-0 inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">map</span>Open in Maps</button>
        </div>
      </section>

      <section class="bg-surface-card border border-outline-variant rounded-xl p-5 flex flex-col gap-3">
        <h2 class="font-headline text-base font-bold text-navy">Assigned Items (2)</h2>
        <div class="flex justify-between items-center py-2 border-b border-outline-variant">
          <div><strong class="text-navy block">Indian Navy Peak Cap</strong><span class="text-xs text-on-surface-variant">Size: 58cm • SKU: RRE-CAP-58</span></div>
          <strong class="text-navy">Qty: 1</strong>
        </div>
        <div class="flex justify-between items-center py-2">
          <div><strong class="text-navy block">Commander Gold Epaulettes</strong><span class="text-xs text-on-surface-variant">Pair • SKU: RRE-EPA-CDR</span></div>
          <strong class="text-navy">Qty: 1</strong>
        </div>
      </section>
    </div>

    <div class="col-span-5 flex flex-col gap-4">
      <section class="bg-error-soft border-2 border-error rounded-xl p-5 flex items-center justify-between">
        <div><span class="text-xs font-bold text-error-dark block">CASH ON DELIVERY</span><strong class="font-headline text-2xl font-bold text-error-dark tabular-nums">₹2,450</strong></div>
        <span class="px-3 py-1 rounded-lg bg-surface-card text-navy text-xs font-bold">Collect Cash</span>
      </section>
      <section class="bg-gold-soft border border-gold rounded-xl p-4 text-xs text-navy">
        <strong class="block mb-1">Delivery Note:</strong>Call at Navy Nagar Gate 2 for visitor pass clearance.
      </section>
      <section class="bg-surface-card border border-outline-variant rounded-xl p-5 flex flex-col gap-2 text-xs">
        <h2 class="font-headline text-sm font-bold text-navy">Status Timeline</h2>
        <div class="flex items-center gap-2 text-success-dark font-semibold"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">check_circle</span><span>Picked Up from Hub • 09:15 AM</span></div>
        <div class="flex items-center gap-2 text-navy font-bold"><span class="material-symbols-outlined text-[18px] text-gold-dark" aria-hidden="true">local_shipping</span><span>Out for Delivery • 10:05 AM</span></div>
      </section>
      <div class="grid grid-cols-2 gap-3">
        <a href="../delivery-status-update-desktop/DeliveryStatusUpdateDesktop.html" class="min-h-[56px] rounded-xl border-2 border-navy text-navy text-sm font-bold flex items-center justify-center">Update Status</a>
        <a href="../delivery-otp-confirm-desktop/DeliveryOtpConfirmDesktop.html" class="min-h-[56px] rounded-xl bg-gold text-on-gold text-sm font-bold flex items-center justify-center">Deliver OTP</a>
      </div>
    </div>
  </main>


</body></html>