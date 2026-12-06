<?php $pageTitle = 'QR Scan — RR Delivery Partner'; ?>
<?php include __DIR__ . '/../includes/delivery/head-shared-2.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[1024px] antialiased overflow-x-hidden" data-stitch-vh="min-h-[1024px]===min-h-screen">
  <header class="sticky top-0 z-30 bg-navy text-on-navy px-8 py-3 flex items-center justify-between gap-4 shadow-md">
    <span class="font-headline text-base font-bold text-gold">RR DELIVERY • QR SCAN</span>
    <nav aria-label="Delivery Navigation" class="flex items-center gap-2">
      <a href="../delivery-home-desktop/DeliveryHomeDesktop.html" class="min-h-[44px] px-4 rounded-lg text-on-navy hover:bg-navy-light font-semibold text-xs inline-flex items-center">Home</a>
      <a href="../delivery-scan-desktop/DeliveryScanDesktop.html" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold text-xs inline-flex items-center">Scan</a>
      <a href="../delivery-history-desktop/DeliveryHistoryDesktop.html" class="min-h-[44px] px-4 rounded-lg text-on-navy hover:bg-navy-light font-semibold text-xs inline-flex items-center">Orders</a>
      <a href="../delivery-profile-desktop/DeliveryProfileDesktop.html" class="min-h-[44px] px-4 rounded-lg text-on-navy hover:bg-navy-light font-semibold text-xs inline-flex items-center">Profile</a>
    </nav>
    <span class="px-3 py-1 rounded-full bg-gold-soft text-gold-dark text-xs font-bold">Demo data</span>
  </header>

  <main class="max-w-5xl mx-auto p-6 grid grid-cols-12 gap-6">
    <section class="col-span-6 bg-navy text-on-navy rounded-2xl p-8 flex flex-col items-center justify-center gap-4 min-h-[360px]">
      <div class="w-56 h-56 border-4 border-gold rounded-2xl flex flex-col items-center justify-center gap-2 bg-navy-light">
        <span class="material-symbols-outlined text-[56px] text-gold" aria-hidden="true">qr_code_scanner</span>
        <span class="text-xs font-semibold">Camera Frame Overlay</span>
      </div>
      <div class="w-full flex gap-2 pt-2">
        <input type="text" value="RRE-49108" aria-label="Manual code" class="flex-1 min-h-[48px] rounded-lg px-3 text-navy font-bold">
        <button type="button" class="min-h-[48px] px-5 rounded-lg bg-gold text-on-gold font-bold text-xs">Verify Code</button>
      </div>
    </section>

    <section class="col-span-6 flex flex-col gap-4">
      <div class="bg-surface-card border-2 border-success rounded-xl p-5 flex flex-col gap-3">
        <div class="flex items-center justify-between">
          <span class="px-3 py-1 rounded-full bg-success-soft text-success-dark text-xs font-bold">Assigned to Rajesh Kumar</span>
          <strong class="font-headline text-lg text-navy">#RRE-49108</strong>
        </div>
        <p class="text-xs text-on-surface-variant">2 Items: Indian Navy Peak Cap (58cm), Commander Gold Epaulettes • COD ₹2,450</p>
        <a href="../delivery-order-detail-desktop/DeliveryOrderDetailDesktop.html" class="w-full min-h-[56px] rounded-xl bg-gold text-on-gold text-sm font-bold flex items-center justify-center">Confirm &amp; Open Order</a>
      </div>
      <div class="bg-error-soft border border-error rounded-xl p-4 text-xs text-error-dark">
        <strong class="block mb-0.5">Error Preview (Wrong / Unassigned / Invalid QR):</strong>
        Wrong or unassigned parcels display an immediate red alert and block handover.
      </div>
    </section>
  </main>


</body></html>