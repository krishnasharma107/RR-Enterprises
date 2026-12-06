<?php $pageTitle = 'Return &amp; Exchange Pickup — RR Delivery Partner'; ?>
<?php include __DIR__ . '/../includes/delivery/head-shared-4.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[1024px] antialiased overflow-x-hidden" data-stitch-vh="min-h-[1024px]===min-h-screen">
  <header class="sticky top-0 z-30 bg-navy text-on-navy px-8 py-3 flex items-center justify-between gap-4 shadow-md">
    <div class="flex items-center gap-3">
      <a href="../delivery-home-desktop/DeliveryHomeDesktop.html" class="min-h-[44px] px-3 rounded-lg bg-navy-light text-xs font-bold inline-flex items-center gap-1"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>Back</a>
      <span class="font-headline text-base font-bold text-gold">Return &amp; Exchange Pickup • #RRE-49114</span>
    </div>
    <span class="px-3 py-1 rounded-full bg-gold-soft text-gold-dark text-xs font-bold">Demo data</span>
  </header>

  <main class="max-w-4xl mx-auto p-6 grid grid-cols-12 gap-5">
    <section class="col-span-6 bg-surface-card border border-outline-variant rounded-xl p-5 flex flex-col gap-3">
      <span class="px-2.5 py-1 rounded-full bg-info-soft text-info-dark text-xs font-bold w-fit">1. Scan Return Item</span>
      <strong class="text-base text-navy">White Ceremonial Oxford Shoes (UK 9)</strong>
      <p class="text-xs text-on-surface-variant">SKU: RRE-SHOE-W9 • Size Exchange (UK 9 → UK 10)</p>
      <a href="../delivery-scan-desktop/DeliveryScanDesktop.html" class="min-h-[56px] rounded-xl bg-navy text-on-navy text-sm font-bold flex items-center justify-center gap-2"><span class="material-symbols-outlined" aria-hidden="true">qr_code_scanner</span>Scan Item Barcode</a>
    </section>

    <section class="col-span-6 bg-surface-card border border-outline-variant rounded-xl p-5 flex flex-col gap-3">
      <span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark text-xs font-bold w-fit">2. Condition &amp; Photo</span>
      <label class="flex items-center gap-3 p-3 rounded-lg bg-surface border border-outline-variant cursor-pointer"><input type="checkbox" checked class="w-5 h-5 rounded text-navy"><span class="text-xs font-bold text-navy">Original box &amp; tags intact</span></label>
      <label class="flex items-center gap-3 p-3 rounded-lg bg-surface border border-outline-variant cursor-pointer"><input type="checkbox" checked class="w-5 h-5 rounded text-navy"><span class="text-xs font-bold text-navy">Unused / no sole wear</span></label>
      <button type="button" class="min-h-[56px] rounded-xl border-2 border-dashed border-navy text-navy text-sm font-bold flex items-center justify-center gap-2"><span class="material-symbols-outlined" aria-hidden="true">photo_camera</span>Capture Photo</button>
      <a href="../delivery-home-desktop/DeliveryHomeDesktop.html" class="min-h-[56px] rounded-xl bg-gold text-on-gold text-base font-bold flex items-center justify-center">Mark Picked Up</a>
    </section>
  </main>


</body></html>