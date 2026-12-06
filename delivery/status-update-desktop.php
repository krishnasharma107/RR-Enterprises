<?php $pageTitle = 'Update Status — RR Delivery Partner'; ?>
<?php include __DIR__ . '/../includes/delivery/head-shared-5.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[1024px] antialiased overflow-x-hidden" data-stitch-vh="min-h-[1024px]===min-h-screen">
  <header class="sticky top-0 z-30 bg-navy text-on-navy px-8 py-3 flex items-center justify-between gap-4 shadow-md">
    <div class="flex items-center gap-3">
      <a href="../delivery-order-detail-desktop/DeliveryOrderDetailDesktop.html" class="min-h-[44px] px-3 rounded-lg bg-navy-light text-xs font-bold inline-flex items-center gap-1"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>Back</a>
      <span class="font-headline text-base font-bold text-gold">Status Update • #RRE-49108</span>
    </div>
    <span class="px-3 py-1 rounded-full bg-gold-soft text-gold-dark text-xs font-bold">Demo data</span>
  </header>

  <main class="max-w-4xl mx-auto p-6 grid grid-cols-12 gap-6">
    <section class="col-span-6 flex flex-col gap-3">
      <button type="button" class="w-full min-h-[56px] rounded-xl bg-navy text-on-navy text-base font-bold flex items-center justify-between px-5"><span>Picked Up</span><span class="material-symbols-outlined" aria-hidden="true">inventory_2</span></button>
      <button type="button" class="w-full min-h-[56px] rounded-xl bg-gold text-on-gold text-base font-bold flex items-center justify-between px-5"><span>Out for Delivery</span><span class="material-symbols-outlined" aria-hidden="true">local_shipping</span></button>
      <a href="../delivery-otp-confirm-desktop/DeliveryOtpConfirmDesktop.html" class="w-full min-h-[56px] rounded-xl bg-success-dark text-on-success text-base font-bold flex items-center justify-between px-5"><span>Delivered (Verify OTP)</span><span class="material-symbols-outlined" aria-hidden="true">check_circle</span></a>
      <a href="../delivery-return-pickup-desktop/DeliveryReturnPickupDesktop.html" class="w-full min-h-[56px] rounded-xl bg-info-soft text-info-dark border-2 border-info text-base font-bold flex items-center justify-between px-5"><span>Return Pickup</span><span class="material-symbols-outlined" aria-hidden="true">assignment_return</span></a>
    </section>

    <section class="col-span-6 bg-surface-card border-2 border-error rounded-xl p-5 flex flex-col gap-3">
      <h2 class="font-headline text-base font-bold text-error-dark">Delivery Failed</h2>
      <select aria-label="Failure reason" class="w-full min-h-[48px] rounded-lg border-2 border-outline-variant px-3 text-sm font-semibold">
        <option>Customer unavailable</option>
        <option>Wrong address</option>
        <option>Refused</option>
        <option>Other</option>
      </select>
      <textarea rows="3" aria-label="Failure note" placeholder="Add gate or call notes..." class="w-full rounded-lg border-2 border-outline-variant p-3 text-sm"></textarea>
      <button type="button" class="w-full min-h-[56px] rounded-xl bg-error text-on-error text-base font-bold">Mark Delivery Failed</button>
    </section>
  </main>


</body></html>