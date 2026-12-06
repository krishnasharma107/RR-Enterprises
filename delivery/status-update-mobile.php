<?php $pageTitle = 'Update Status — RR Delivery Partner'; ?>
<?php include __DIR__ . '/../includes/delivery/head-shared-5.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased pb-24 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">
  <header class="sticky top-0 z-30 bg-navy text-on-navy px-3 py-3 flex items-center justify-between gap-2 shadow-md">
    <div class="flex items-center gap-2">
      <a href="../delivery-order-detail-mobile/DeliveryOrderDetailMobile.html" aria-label="Back to order" class="w-11 h-11 rounded-lg bg-navy-light inline-flex items-center justify-center"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">arrow_back</span></a>
      <h1 class="font-headline text-base font-bold text-gold">Update #RRE-49108</h1>
    </div>
    <span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark text-[10px] font-bold">Demo data</span>
  </header>

  <main class="p-3 flex flex-col gap-3">
    <div id="su-toast" class="hidden bg-success-soft border-2 border-success rounded-xl p-3.5 text-xs text-success-dark font-bold">Status updated and synced.</div>

    <button type="button" class="su-btn w-full min-h-[56px] rounded-xl bg-navy text-on-navy text-base font-bold flex items-center justify-between px-4"><span>Picked Up</span><span class="material-symbols-outlined" aria-hidden="true">inventory_2</span></button>
    <button type="button" class="su-btn w-full min-h-[56px] rounded-xl bg-gold text-on-gold text-base font-bold flex items-center justify-between px-4"><span>Out for Delivery</span><span class="material-symbols-outlined" aria-hidden="true">local_shipping</span></button>
    <a href="../delivery-otp-confirm-mobile/DeliveryOtpConfirmMobile.html" class="w-full min-h-[56px] rounded-xl bg-success-dark text-on-success text-base font-bold flex items-center justify-between px-4"><span>Delivered (Verify OTP)</span><span class="material-symbols-outlined" aria-hidden="true">check_circle</span></a>
    <a href="../delivery-return-pickup-mobile/DeliveryReturnPickupMobile.html" class="w-full min-h-[56px] rounded-xl bg-info-soft text-info-dark border-2 border-info text-base font-bold flex items-center justify-between px-4"><span>Return Pickup</span><span class="material-symbols-outlined" aria-hidden="true">assignment_return</span></a>

    <section class="bg-surface-card border-2 border-error rounded-xl p-4 flex flex-col gap-3">
      <strong class="font-headline text-sm text-error-dark flex items-center gap-1.5"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">report</span>Delivery Failed</strong>
      <div>
        <label for="fail-reason" class="block text-xs font-bold text-navy mb-1">Failure Reason</label>
        <select id="fail-reason" class="w-full min-h-[48px] rounded-lg border-2 border-outline-variant px-3 text-sm font-semibold">
          <option>Customer unavailable</option>
          <option>Wrong address</option>
          <option>Refused</option>
          <option>Other</option>
        </select>
      </div>
      <div>
        <label for="fail-note" class="block text-xs font-bold text-navy mb-1">Note</label>
        <textarea id="fail-note" rows="2" placeholder="Add gate/call details..." class="w-full rounded-lg border-2 border-outline-variant p-3 text-sm"></textarea>
      </div>
      <button type="button" class="su-btn w-full min-h-[56px] rounded-xl bg-error text-on-error text-base font-bold">Mark Delivery Failed</button>
    </section>
  </main>

  <nav aria-label="Delivery Bottom Navigation" style="padding-bottom: env(safe-area-inset-bottom, 0px);" class="fixed bottom-0 inset-x-0 z-40 bg-navy text-on-navy border-t-2 border-gold shadow-lg">
    <div class="grid grid-cols-4">
      <a href="../delivery-home-mobile/DeliveryHomeMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[60px] text-on-navy"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">home</span><span class="text-xs">Home</span></a>
      <a href="../delivery-scan-mobile/DeliveryScanMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[60px] text-on-navy"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">qr_code_scanner</span><span class="text-xs">Scan</span></a>
      <a href="../delivery-history-mobile/DeliveryHistoryMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[60px] text-gold font-bold"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">local_shipping</span><span class="text-xs">Orders</span></a>
      <a href="../delivery-profile-mobile/DeliveryProfileMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[60px] text-on-navy"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">person</span><span class="text-xs">Profile</span></a>
    </div>
  </nav>
  <script>
    document.querySelectorAll('.su-btn').forEach(b => b.addEventListener('click', () => document.getElementById('su-toast').classList.remove('hidden')));
  </script>


</body></html>