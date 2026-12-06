<?php $pageTitle = 'QR Scan — RR Delivery Partner'; ?>
<?php include __DIR__ . '/../includes/delivery/head-shared-3.php'; ?>

<body class="bg-navy text-on-navy font-body min-h-[884px] antialiased pb-24 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">
  <header class="sticky top-0 z-30 bg-navy text-on-navy px-4 py-3 flex items-center justify-between gap-2 border-b border-on-navy/15">
    <h1 class="font-headline text-base font-bold text-gold">Scan Order QR</h1>
    <span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark text-[10px] font-bold">Demo data</span>
  </header>

  <div class="px-3 pt-2.5 flex items-center gap-1.5 overflow-x-auto text-[11px]">
    <button type="button" data-sc="matched" class="sc-btn min-h-10 px-3 rounded-lg bg-gold text-on-gold font-bold whitespace-nowrap">Matched QR</button>
    <button type="button" data-sc="unassigned" class="sc-btn min-h-10 px-3 rounded-lg bg-navy-light text-on-navy border border-on-navy/20 font-semibold whitespace-nowrap">Wrong/Unassigned</button>
    <button type="button" data-sc="invalid" class="sc-btn min-h-10 px-3 rounded-lg bg-navy-light text-on-navy border border-on-navy/20 font-semibold whitespace-nowrap">Invalid QR</button>
    <button type="button" data-sc="denied" class="sc-btn min-h-10 px-3 rounded-lg bg-navy-light text-on-navy border border-on-navy/20 font-semibold whitespace-nowrap">No Camera</button>
  </div>

  <main class="p-3 flex flex-col gap-3">
    <section id="cam-view" class="relative bg-navy-light border-2 border-gold rounded-2xl p-6 flex flex-col items-center justify-center min-h-[220px]">
      <div class="w-44 h-44 border-4 border-gold rounded-2xl flex flex-col items-center justify-center gap-2 bg-navy/60">
        <span class="material-symbols-outlined text-[48px] text-gold" aria-hidden="true">qr_code_scanner</span>
        <span class="text-xs font-semibold text-on-navy">Align QR inside frame</span>
      </div>
    </section>

    <section id="cam-denied" class="hidden bg-surface-card text-on-surface border-2 border-error rounded-2xl p-5 text-center flex flex-col items-center gap-2.5">
      <span class="material-symbols-outlined text-[36px] text-error" aria-hidden="true">no_photography</span>
      <strong class="font-headline text-base text-navy">Camera Permission Denied</strong>
      <p class="text-xs text-on-surface-variant">Allow camera access in phone settings or enter the order code manually below.</p>
      <button type="button" class="min-h-[48px] px-5 rounded-xl bg-navy text-on-navy text-xs font-bold">Open Settings</button>
    </section>

    <div class="bg-surface-card text-on-surface rounded-xl p-3.5 flex gap-2">
      <input type="text" value="RRE-49108" aria-label="Manual order code" placeholder="Enter Order / QR Code" class="flex-1 min-h-[48px] rounded-lg border-2 border-outline-variant px-3 text-sm font-bold text-navy">
      <button type="button" class="min-h-[48px] px-4 rounded-lg bg-navy text-on-navy text-xs font-bold">Check</button>
    </div>

    <section id="res-matched" class="bg-surface-card text-on-surface rounded-xl p-4 border-2 border-success flex flex-col gap-3">
      <div class="flex items-center justify-between">
        <span class="px-2.5 py-1 rounded-full bg-success-soft text-success-dark text-xs font-bold">Assigned to You</span>
        <strong class="font-headline text-base text-navy">#RRE-49108</strong>
      </div>
      <p class="text-xs text-on-surface-variant">2 Items: Indian Navy Peak Cap (58cm), Commander Gold Epaulettes • COD ₹2,450</p>
      <a href="../delivery-order-detail-mobile/DeliveryOrderDetailMobile.html" class="w-full min-h-[56px] rounded-xl bg-gold text-on-gold text-sm font-bold flex items-center justify-center">Confirm &amp; Open Order</a>
    </section>

    <section id="res-unassigned" class="hidden bg-error-soft text-error-dark rounded-xl p-4 border-2 border-error flex flex-col gap-2">
      <div class="flex items-center gap-2 font-bold text-sm"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">error</span><span>Order Not Assigned to You</span></div>
      <p class="text-xs">Order #RRE-49201 is assigned to another delivery zone. Hand over to Hub Supervisor.</p>
    </section>

    <section id="res-invalid" class="hidden bg-error-soft text-error-dark rounded-xl p-4 border-2 border-error flex flex-col gap-2">
      <div class="flex items-center gap-2 font-bold text-sm"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">qr_code_2</span><span>Invalid QR Code</span></div>
      <p class="text-xs">This barcode does not match any active RR Enterprises shipment.</p>
    </section>
  </main>

  <nav aria-label="Delivery Bottom Navigation" style="padding-bottom: env(safe-area-inset-bottom, 0px);" class="fixed bottom-0 inset-x-0 z-40 bg-navy text-on-navy border-t-2 border-gold shadow-lg">
    <div class="grid grid-cols-4">
      <a href="../delivery-home-mobile/DeliveryHomeMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[60px] text-on-navy"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">home</span><span class="text-xs">Home</span></a>
      <a href="../delivery-scan-mobile/DeliveryScanMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[60px] text-gold font-bold"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">qr_code_scanner</span><span class="text-xs">Scan</span></a>
      <a href="../delivery-history-mobile/DeliveryHistoryMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[60px] text-on-navy"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">local_shipping</span><span class="text-xs">Orders</span></a>
      <a href="../delivery-profile-mobile/DeliveryProfileMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[60px] text-on-navy"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">person</span><span class="text-xs">Profile</span></a>
    </div>
  </nav>

  <script>
    const btns = document.querySelectorAll('.sc-btn');
    btns.forEach(b => b.addEventListener('click', () => {
      const s = b.dataset.sc;
      btns.forEach(x => {
        const on = x === b;
        x.classList.toggle('bg-gold', on); x.classList.toggle('text-on-gold', on); x.classList.toggle('font-bold', on);
        x.classList.toggle('bg-navy-light', !on); x.classList.toggle('text-on-navy', !on);
      });
      document.getElementById('cam-view').classList.toggle('hidden', s === 'denied');
      document.getElementById('cam-denied').classList.toggle('hidden', s !== 'denied');
      document.getElementById('res-matched').classList.toggle('hidden', s !== 'matched');
      document.getElementById('res-unassigned').classList.toggle('hidden', s !== 'unassigned');
      document.getElementById('res-invalid').classList.toggle('hidden', s !== 'invalid');
    }));
  </script>


</body></html>