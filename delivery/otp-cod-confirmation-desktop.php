<?php $pageTitle = 'OTP Delivery Confirmation — RR Delivery Partner'; ?>
<?php include __DIR__ . '/../includes/delivery/head-shared-2.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[1024px] antialiased overflow-x-hidden" data-stitch-vh="min-h-[1024px]===min-h-screen">
  <header class="sticky top-0 z-30 bg-navy text-on-navy px-8 py-3 flex items-center justify-between gap-4 shadow-md">
    <div class="flex items-center gap-3">
      <a href="../delivery-order-detail-desktop/DeliveryOrderDetailDesktop.html" class="min-h-[44px] px-3 rounded-lg bg-navy-light text-xs font-bold inline-flex items-center gap-1"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>Back</a>
      <span class="font-headline text-base font-bold text-gold">OTP Delivery Confirmation • #RRE-49108</span>
    </div>
    <span class="px-3 py-1 rounded-full bg-gold-soft text-gold-dark text-xs font-bold">Demo data</span>
  </header>

  <main class="max-w-3xl mx-auto p-6 flex flex-col gap-4">
    <section class="bg-error-soft border-2 border-error rounded-xl p-5 flex items-center justify-between gap-4">
      <div><span class="text-xs font-bold text-error-dark block">COD AMOUNT TO COLLECT</span><strong class="font-headline text-2xl font-bold text-error-dark tabular-nums">₹2,450</strong></div>
      <label class="flex items-center gap-3 bg-surface-card rounded-xl px-4 py-3 border border-outline-variant cursor-pointer">
        <input type="checkbox" checked class="w-6 h-6 rounded text-navy">
        <span class="text-sm font-bold text-navy">Cash collected (₹2,450)</span>
      </label>
    </section>

    <section class="bg-surface-card border border-outline-variant rounded-xl p-6 flex flex-col gap-4">
      <h1 class="font-headline text-lg font-bold text-navy">Customer 6-Digit Delivery OTP</h1>
      <div class="grid grid-cols-6 gap-3">
        <input type="text" maxlength="1" value="7" aria-label="Digit 1" class="min-h-[56px] w-full text-center text-xl font-bold text-navy rounded-lg border-2 border-navy bg-surface">
        <input type="text" maxlength="1" value="3" aria-label="Digit 2" class="min-h-[56px] w-full text-center text-xl font-bold text-navy rounded-lg border-2 border-navy bg-surface">
        <input type="text" maxlength="1" value="9" aria-label="Digit 3" class="min-h-[56px] w-full text-center text-xl font-bold text-navy rounded-lg border-2 border-navy bg-surface">
        <input type="text" maxlength="1" value="1" aria-label="Digit 4" class="min-h-[56px] w-full text-center text-xl font-bold text-navy rounded-lg border-2 border-navy bg-surface">
        <input type="text" maxlength="1" value="5" aria-label="Digit 5" class="min-h-[56px] w-full text-center text-xl font-bold text-navy rounded-lg border-2 border-navy bg-surface">
        <input type="text" maxlength="1" value="2" aria-label="Digit 6" class="min-h-[56px] w-full text-center text-xl font-bold text-navy rounded-lg border-2 border-navy bg-surface">
      </div>
      <div class="grid grid-cols-2 gap-3 pt-2">
        <button type="button" class="min-h-[56px] rounded-xl border-2 border-dashed border-navy text-navy text-sm font-bold inline-flex items-center justify-center gap-2"><span class="material-symbols-outlined" aria-hidden="true">photo_camera</span>Optional Photo Proof</button>
        <a href="../delivery-home-desktop/DeliveryHomeDesktop.html" class="min-h-[56px] rounded-xl bg-success-dark text-on-success text-sm font-bold flex items-center justify-center">Verify &amp; Mark Delivered</a>
      </div>
    </section>
  </main>


</body></html>