<?php $pageTitle = 'OTP Delivery Confirmation — RR Delivery Partner'; ?>
<?php include __DIR__ . '/../includes/delivery/head-shared-2.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased pb-24 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">
  <header class="sticky top-0 z-30 bg-navy text-on-navy px-3 py-3 flex items-center justify-between gap-2 shadow-md">
    <div class="flex items-center gap-2">
      <a href="../delivery-order-detail-mobile/DeliveryOrderDetailMobile.html" aria-label="Back" class="w-11 h-11 rounded-lg bg-navy-light inline-flex items-center justify-center"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">arrow_back</span></a>
      <h1 class="font-headline text-base font-bold text-gold">Confirm Delivery</h1>
    </div>
    <span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark text-[10px] font-bold">Demo data</span>
  </header>

  <div class="px-3 pt-2.5 flex items-center gap-1.5 overflow-x-auto text-[11px]">
    <button type="button" data-ot="form" class="ot-btn min-h-10 px-3 rounded-lg bg-navy text-on-navy font-bold whitespace-nowrap">OTP + COD</button>
    <button type="button" data-ot="wrong" class="ot-btn min-h-10 px-3 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Wrong OTP</button>
    <button type="button" data-ot="locked" class="ot-btn min-h-10 px-3 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">OTP Locked</button>
    <button type="button" data-ot="done" class="ot-btn min-h-10 px-3 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Success</button>
  </div>

  <main class="p-3 flex flex-col gap-3">
    <section id="ot-form" class="ot-panel flex flex-col gap-3">
      <div class="bg-error-soft border-2 border-error rounded-xl p-4 flex flex-col gap-3">
        <div class="flex items-center justify-between">
          <span class="text-xs font-bold text-error-dark">COD AMOUNT TO COLLECT</span>
          <strong class="font-headline text-2xl font-bold text-error-dark tabular-nums">₹2,450</strong>
        </div>
        <label class="flex items-center gap-3 bg-surface-card rounded-lg p-3 border border-outline-variant cursor-pointer min-h-[52px]">
          <input type="checkbox" checked class="w-6 h-6 rounded text-navy focus:ring-gold">
          <span class="text-sm font-bold text-navy">Cash collected (₹2,450)</span>
        </label>
      </div>

      <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3">
        <strong class="font-headline text-sm text-navy">Customer 6-Digit Delivery OTP</strong>
        <div class="grid grid-cols-6 gap-2">
          <input type="text" maxlength="1" value="7" aria-label="Digit 1" class="min-h-[56px] w-full text-center text-xl font-bold text-navy rounded-lg border-2 border-navy bg-surface">
          <input type="text" maxlength="1" value="3" aria-label="Digit 2" class="min-h-[56px] w-full text-center text-xl font-bold text-navy rounded-lg border-2 border-navy bg-surface">
          <input type="text" maxlength="1" value="9" aria-label="Digit 3" class="min-h-[56px] w-full text-center text-xl font-bold text-navy rounded-lg border-2 border-navy bg-surface">
          <input type="text" maxlength="1" value="1" aria-label="Digit 4" class="min-h-[56px] w-full text-center text-xl font-bold text-navy rounded-lg border-2 border-navy bg-surface">
          <input type="text" maxlength="1" value="5" aria-label="Digit 5" class="min-h-[56px] w-full text-center text-xl font-bold text-navy rounded-lg border-2 border-navy bg-surface">
          <input type="text" maxlength="1" value="2" aria-label="Digit 6" class="min-h-[56px] w-full text-center text-xl font-bold text-navy rounded-lg border-2 border-navy bg-surface">
        </div>
        <button type="button" class="w-full min-h-[48px] rounded-xl border-2 border-dashed border-navy text-navy text-xs font-bold flex items-center justify-center gap-2">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">photo_camera</span>Optional Photo Proof
        </button>
        <button type="button" id="m-verify-go" class="w-full min-h-[56px] rounded-xl bg-success-dark text-on-success text-base font-bold">Verify &amp; Mark Delivered</button>
      </div>
    </section>

    <section id="ot-wrong" class="ot-panel hidden bg-error-soft border-2 border-error rounded-xl p-5 text-center flex flex-col items-center gap-2">
      <span class="material-symbols-outlined text-[36px] text-error" aria-hidden="true">error</span>
      <strong class="font-headline text-base text-error-dark">Wrong OTP Entered</strong>
      <p class="text-xs text-error-dark">Ask customer for the 6-digit code from their order SMS. Attempts remaining: 1 of 3.</p>
    </section>

    <section id="ot-locked" class="ot-panel hidden bg-surface-card border-2 border-error rounded-xl p-5 text-center flex flex-col items-center gap-2">
      <span class="material-symbols-outlined text-[36px] text-error" aria-hidden="true">lock_clock</span>
      <strong class="font-headline text-base text-error-dark">OTP Locked</strong>
      <p class="text-xs text-navy font-semibold">Too many wrong OTP attempts. Try again in 15 minutes or contact Hub.</p>
    </section>

    <section id="ot-done" class="ot-panel hidden bg-surface-card border-2 border-success rounded-xl p-6 text-center flex flex-col items-center gap-3">
      <div class="w-16 h-16 rounded-full bg-success-soft text-success-dark flex items-center justify-center"><span class="material-symbols-outlined text-[40px]" aria-hidden="true">check_circle</span></div>
      <strong class="font-headline text-lg text-navy">Order #RRE-49108 Delivered!</strong>
      <p class="text-xs text-on-surface-variant">COD ₹2,450 recorded in your cash-to-deposit balance.</p>
      <a href="../delivery-home-mobile/DeliveryHomeMobile.html" class="w-full min-h-[56px] rounded-xl bg-gold text-on-gold text-sm font-bold flex items-center justify-center">Back to Assigned Orders</a>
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
    const btns = document.querySelectorAll('.ot-btn');
    const panels = document.querySelectorAll('.ot-panel');
    function show(id) {
      panels.forEach(p => p.classList.toggle('hidden', p.id !== 'ot-' + id));
      btns.forEach(b => {
        const on = b.dataset.ot === id;
        b.classList.toggle('bg-navy', on); b.classList.toggle('text-on-navy', on);
        b.classList.toggle('bg-surface-card', !on); b.classList.toggle('text-navy', !on);
      });
    }
    btns.forEach(b => b.addEventListener('click', () => show(b.dataset.ot)));
    document.getElementById('m-verify-go').addEventListener('click', () => show('done'));
  </script>


</body></html>