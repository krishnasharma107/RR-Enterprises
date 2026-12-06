<?php $pageTitle = 'Return &amp; Exchange Pickup — RR Delivery Partner'; ?>
<?php include __DIR__ . '/../includes/delivery/head-shared-4.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased pb-24 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">
  <header class="sticky top-0 z-30 bg-navy text-on-navy px-3 py-3 flex items-center justify-between gap-2 shadow-md">
    <div class="flex items-center gap-2">
      <a href="../delivery-home-mobile/DeliveryHomeMobile.html" aria-label="Back" class="w-11 h-11 rounded-lg bg-navy-light inline-flex items-center justify-center"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">arrow_back</span></a>
      <div>
        <h1 class="font-headline text-base font-bold text-gold">Return Pickup</h1>
        <span class="text-[11px] text-on-navy/80">#RRE-49114 • Exchange</span>
      </div>
    </div>
    <span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark text-[10px] font-bold">Demo data</span>
  </header>

  <main class="p-3 flex flex-col gap-3">
    <div id="rp-toast" class="hidden bg-success-soft border-2 border-success rounded-xl p-3.5 text-xs text-success-dark font-bold">Return item #RRE-49114 marked Picked Up.</div>

    <section class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2">
      <span class="px-2.5 py-1 rounded-full bg-info-soft text-info-dark text-[11px] font-bold w-fit">1. Scan Return Item</span>
      <strong class="text-sm text-navy">White Ceremonial Oxford Shoes (UK 9)</strong>
      <p class="text-xs text-on-surface-variant">SKU: RRE-SHOE-W9 • Reason: Size Exchange (UK 9 → UK 10)</p>
      <a href="../delivery-scan-mobile/DeliveryScanMobile.html" class="w-full min-h-[56px] rounded-xl bg-navy text-on-navy text-sm font-bold flex items-center justify-center gap-2 mt-1">
        <span class="material-symbols-outlined" aria-hidden="true">qr_code_scanner</span>Scan Item Barcode
      </a>
    </section>

    <section class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2.5">
      <span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark text-[11px] font-bold w-fit">2. Confirm Item Condition</span>
      <label class="flex items-center gap-3 p-3 rounded-lg bg-surface border border-outline-variant min-h-[48px] cursor-pointer"><input type="checkbox" checked class="w-5 h-5 rounded text-navy"><span class="text-xs font-bold text-navy">Original box &amp; tags intact</span></label>
      <label class="flex items-center gap-3 p-3 rounded-lg bg-surface border border-outline-variant min-h-[48px] cursor-pointer"><input type="checkbox" checked class="w-5 h-5 rounded text-navy"><span class="text-xs font-bold text-navy">Unused / no sole wear or damage</span></label>
    </section>

    <section class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3">
      <span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark text-[11px] font-bold w-fit">3. Photo Proof &amp; Complete</span>
      <button type="button" class="w-full min-h-[56px] rounded-xl border-2 border-dashed border-navy text-navy text-sm font-bold flex items-center justify-center gap-2">
        <span class="material-symbols-outlined" aria-hidden="true">photo_camera</span>Capture Item Photo
      </button>
      <button type="button" id="m-rp-submit" class="w-full min-h-[56px] rounded-xl bg-gold text-on-gold text-base font-bold">Mark Picked Up</button>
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
    document.getElementById('m-rp-submit').addEventListener('click', () => document.getElementById('rp-toast').classList.remove('hidden'));
  </script>


</body></html>