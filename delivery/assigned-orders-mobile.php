<?php $pageTitle = 'Delivery Home — RR Delivery Partner'; ?>
<?php include __DIR__ . '/../includes/delivery/head-shared-1.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased pb-24 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">
  <header class="sticky top-0 z-30 bg-navy text-on-navy px-4 py-3 flex items-center justify-between gap-2 shadow-md">
    <div class="flex items-center gap-2.5 min-w-0">
      <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-9 w-9 rounded-lg object-contain bg-surface-card p-0.5 shrink-0">
      <div class="min-w-0">
        <p class="font-headline text-sm font-bold text-gold truncate">Hi, Rajesh Kumar</p>
        <p class="text-[11px] text-on-navy/80 truncate">Zone: Colaba &amp; Navy Nagar</p>
      </div>
    </div>
    <span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark text-[10px] font-bold shrink-0">Demo data</span>
  </header>

  <div class="px-3 pt-2.5 flex items-center gap-1.5 overflow-x-auto text-[11px]">
    <button type="button" data-st="active" class="st-btn min-h-10 px-3 rounded-lg bg-navy text-on-navy font-bold whitespace-nowrap">Active</button>
    <button type="button" data-st="loading" class="st-btn min-h-10 px-3 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Loading</button>
    <button type="button" data-st="empty" class="st-btn min-h-10 px-3 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">No Orders</button>
    <button type="button" data-st="offline" class="st-btn min-h-10 px-3 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Offline Queue</button>
    <button type="button" data-st="expired" class="st-btn min-h-10 px-3 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Session Expired</button>
  </div>

  <div id="banner-offline" class="hidden mx-3 mt-2.5 bg-warning-soft border-2 border-warning rounded-xl p-3 flex items-center justify-between gap-2 text-xs text-warning font-bold">
    <div class="flex items-center gap-2"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">cloud_off</span><span>Offline Mode • 2 updates queued</span></div>
    <button type="button" class="min-h-[36px] px-3 rounded-lg bg-navy text-on-navy text-xs font-bold">Retry</button>
  </div>

  <section id="box-loading" class="hidden p-3 flex flex-col gap-3">
    <div class="h-24 bg-surface-card rounded-xl border border-outline-variant animate-pulse"></div>
    <div class="h-36 bg-surface-card rounded-xl border border-outline-variant animate-pulse"></div>
  </section>

  <section id="box-empty" class="hidden m-3 bg-surface-card border-2 border-outline-variant rounded-xl p-8 text-center flex flex-col items-center gap-3">
    <span class="material-symbols-outlined text-[40px] text-on-surface-variant" aria-hidden="true">inventory_2</span>
    <strong class="font-headline text-base text-navy">No Assigned Orders</strong>
    <p class="text-xs text-on-surface-variant">You have no pending deliveries or pickups assigned right now.</p>
  </section>

  <section id="box-expired" class="hidden m-3 bg-surface-card border-2 border-error rounded-xl p-6 text-center flex flex-col items-center gap-3">
    <span class="material-symbols-outlined text-[36px] text-error" aria-hidden="true">lock_person</span>
    <strong class="font-headline text-base text-navy">Session Expired</strong>
    <p class="text-xs text-on-surface-variant">Please sign in again to continue deliveries.</p>
    <a href="../delivery-login-mobile/DeliveryLoginMobile.html" class="w-full min-h-[56px] rounded-xl bg-gold text-on-gold font-bold flex items-center justify-center">Sign In Again</a>
  </section>

  <main id="main-active" class="p-3 flex flex-col gap-3">
    <section class="bg-navy text-on-navy rounded-xl p-4 flex items-center justify-between gap-3 shadow-sm">
      <div>
        <span class="text-xs text-on-navy/80 block">COD Cash to Deposit</span>
        <strong class="font-headline text-2xl font-bold text-gold tabular-nums">₹4,250</strong>
      </div>
      <a href="../delivery-history-mobile/DeliveryHistoryMobile.html" class="min-h-[44px] px-3.5 rounded-lg bg-gold text-on-gold text-xs font-bold inline-flex items-center">COD Summary</a>
    </section>

    <section class="grid grid-cols-5 gap-1.5 text-center">
      <div class="bg-surface-card border border-outline-variant rounded-xl py-2.5 px-1"><strong class="block text-base font-bold text-navy tabular-nums">12</strong><span class="text-[10px] font-semibold text-on-surface-variant">Assigned</span></div>
      <div class="bg-success-soft border border-success/30 rounded-xl py-2.5 px-1"><strong class="block text-base font-bold text-success-dark tabular-nums">6</strong><span class="text-[10px] font-semibold text-success-dark">Delivered</span></div>
      <div class="bg-gold-soft border border-gold/40 rounded-xl py-2.5 px-1"><strong class="block text-base font-bold text-gold-dark tabular-nums">4</strong><span class="text-[10px] font-semibold text-gold-dark">Pending</span></div>
      <div class="bg-error-soft border border-error/30 rounded-xl py-2.5 px-1"><strong class="block text-base font-bold text-error-dark tabular-nums">1</strong><span class="text-[10px] font-semibold text-error-dark">Failed</span></div>
      <div class="bg-info-soft border border-info/30 rounded-xl py-2.5 px-1"><strong class="block text-base font-bold text-info-dark tabular-nums">1</strong><span class="text-[10px] font-semibold text-info-dark">Returns</span></div>
    </section>

    <div class="flex items-center justify-between bg-surface-card border border-outline-variant rounded-xl px-3.5 py-2.5">
      <div class="flex items-center gap-2">
        <span class="material-symbols-outlined text-[20px] text-success-dark" aria-hidden="true">my_location</span>
        <div><strong class="text-xs text-navy block">Live Location Sharing</strong><span class="text-[10px] text-on-surface-variant">Shared only during active shift</span></div>
      </div>
      <label class="inline-flex items-center cursor-pointer"><input type="checkbox" checked aria-label="Toggle live location sharing" class="w-5 h-5 rounded text-navy focus:ring-gold"></label>
    </div>

    <h2 class="font-headline text-sm font-bold text-navy pt-1">Assigned Orders (4 Pending)</h2>

    <article class="bg-surface-card border-2 border-navy/15 rounded-xl p-4 flex flex-col gap-3 shadow-sm">
      <div class="flex items-center justify-between gap-2">
        <strong class="font-headline text-base text-navy">#RRE-49108</strong>
        <span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark text-xs font-bold">Out for Delivery</span>
      </div>
      <div>
        <p class="text-sm font-bold text-navy">Colaba • Navy Nagar Gate 2</p>
        <p class="text-xs text-on-surface-variant mt-0.5">Qtrs 14B, Officers Enclave, Colaba, Mumbai 400005</p>
      </div>
      <div class="flex items-center justify-between bg-surface rounded-lg px-3 py-2 border border-outline-variant">
        <span class="text-xs font-bold text-navy">Payment: COD</span>
        <strong class="text-base font-bold text-error-dark tabular-nums">Collect ₹2,450</strong>
      </div>
      <div class="grid grid-cols-2 gap-2">
        <a href="../delivery-order-detail-mobile/DeliveryOrderDetailMobile.html" class="min-h-[56px] rounded-xl bg-navy text-on-navy text-sm font-bold flex items-center justify-center gap-1.5">View Order</a>
        <a href="../delivery-otp-confirm-mobile/DeliveryOtpConfirmMobile.html" class="min-h-[56px] rounded-xl bg-gold text-on-gold text-sm font-bold flex items-center justify-center gap-1.5">Deliver OTP</a>
      </div>
    </article>

    <article class="bg-surface-card border-2 border-navy/15 rounded-xl p-4 flex flex-col gap-3 shadow-sm">
      <div class="flex items-center justify-between gap-2">
        <strong class="font-headline text-base text-navy">#RRE-49114</strong>
        <span class="px-2.5 py-1 rounded-full bg-info-soft text-info-dark text-xs font-bold">Return Pickup</span>
      </div>
      <div>
        <p class="text-sm font-bold text-navy">Ballard Estate • Dockyard Rd</p>
        <p class="text-xs text-on-surface-variant mt-0.5">Maritime House, 3rd Floor, Fort, Mumbai 400001</p>
      </div>
      <div class="flex items-center justify-between bg-surface rounded-lg px-3 py-2 border border-outline-variant">
        <span class="text-xs font-bold text-navy">Payment: Prepaid Exchange</span>
        <strong class="text-sm font-bold text-success-dark">₹0 to Collect</strong>
      </div>
      <div class="grid grid-cols-2 gap-2">
        <a href="../delivery-order-detail-mobile/DeliveryOrderDetailMobile.html" class="min-h-[56px] rounded-xl border-2 border-navy text-navy text-sm font-bold flex items-center justify-center">View Order</a>
        <a href="../delivery-return-pickup-mobile/DeliveryReturnPickupMobile.html" class="min-h-[56px] rounded-xl bg-gold text-on-gold text-sm font-bold flex items-center justify-center">Return Pickup</a>
      </div>
    </article>
  </main>

  <nav aria-label="Delivery Bottom Navigation" style="padding-bottom: env(safe-area-inset-bottom, 0px);" class="fixed bottom-0 inset-x-0 z-40 bg-navy text-on-navy border-t-2 border-gold shadow-lg">
    <div class="grid grid-cols-4">
      <a href="../delivery-home-mobile/DeliveryHomeMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[60px] text-gold font-bold"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">home</span><span class="text-xs">Home</span></a>
      <a href="../delivery-scan-mobile/DeliveryScanMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[60px] text-on-navy"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">qr_code_scanner</span><span class="text-xs">Scan</span></a>
      <a href="../delivery-history-mobile/DeliveryHistoryMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[60px] text-on-navy"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">local_shipping</span><span class="text-xs">Orders</span></a>
      <a href="../delivery-profile-mobile/DeliveryProfileMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[60px] text-on-navy"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">person</span><span class="text-xs">Profile</span></a>
    </div>
  </nav>

  <script>
    const btns = document.querySelectorAll('.st-btn');
    const main = document.getElementById('main-active');
    const off = document.getElementById('banner-offline');
    const load = document.getElementById('box-loading');
    const emp = document.getElementById('box-empty');
    const exp = document.getElementById('box-expired');
    btns.forEach(b => b.addEventListener('click', () => {
      const s = b.dataset.st;
      btns.forEach(x => {
        const on = x === b;
        x.classList.toggle('bg-navy', on); x.classList.toggle('text-on-navy', on);
        x.classList.toggle('bg-surface-card', !on); x.classList.toggle('text-navy', !on);
      });
      main.classList.toggle('hidden', s === 'loading' || s === 'empty' || s === 'expired');
      off.classList.toggle('hidden', s !== 'offline');
      load.classList.toggle('hidden', s !== 'loading');
      emp.classList.toggle('hidden', s !== 'empty');
      exp.classList.toggle('hidden', s !== 'expired');
    }));
  </script>


</body></html>