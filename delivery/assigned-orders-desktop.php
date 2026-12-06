<?php $pageTitle = 'Delivery Home — RR Delivery Partner'; ?>
<?php include __DIR__ . '/../includes/delivery/head-shared-1.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[1024px] antialiased overflow-x-hidden" data-stitch-vh="min-h-[1024px]===min-h-screen">
  <header class="sticky top-0 z-30 bg-navy text-on-navy px-8 py-3 flex items-center justify-between gap-4 shadow-md">
    <div class="flex items-center gap-3">
      <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-10 w-10 rounded-lg object-contain bg-surface-card p-0.5">
      <div>
        <span class="font-headline text-sm font-bold text-gold block">RR DELIVERY PARTNER</span>
        <span class="text-xs text-on-navy/80">Rajesh Kumar • Zone: Colaba &amp; Navy Nagar</span>
      </div>
    </div>
    <nav aria-label="Delivery Navigation" class="flex items-center gap-2">
      <a href="../delivery-home-desktop/DeliveryHomeDesktop.html" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold text-xs inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">home</span>Home</a>
      <a href="../delivery-scan-desktop/DeliveryScanDesktop.html" class="min-h-[44px] px-4 rounded-lg text-on-navy hover:bg-navy-light font-semibold text-xs inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">qr_code_scanner</span>Scan</a>
      <a href="../delivery-history-desktop/DeliveryHistoryDesktop.html" class="min-h-[44px] px-4 rounded-lg text-on-navy hover:bg-navy-light font-semibold text-xs inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">local_shipping</span>Orders</a>
      <a href="../delivery-profile-desktop/DeliveryProfileDesktop.html" class="min-h-[44px] px-4 rounded-lg text-on-navy hover:bg-navy-light font-semibold text-xs inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">person</span>Profile</a>
    </nav>
    <span class="px-3 py-1 rounded-full bg-gold-soft text-gold-dark text-xs font-bold">Demo data</span>
  </header>

  <main class="max-w-6xl mx-auto p-6 flex flex-col gap-5">
    <div class="bg-warning-soft border border-warning/40 rounded-xl px-4 py-3 flex items-center justify-between text-xs text-warning font-bold">
      <div class="flex items-center gap-2"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">my_location</span><span>Live Location Sharing Active • Visible to dispatch only during your shift</span></div>
      <a href="../delivery-profile-desktop/DeliveryProfileDesktop.html" class="underline text-navy">Manage Privacy</a>
    </div>

    <section class="grid grid-cols-6 gap-3">
      <div class="col-span-2 bg-navy text-on-navy rounded-xl p-5 flex items-center justify-between">
        <div><span class="text-xs text-on-navy/80 block">COD Cash to Deposit</span><strong class="font-headline text-2xl font-bold text-gold tabular-nums">₹4,250</strong></div>
        <a href="../delivery-history-desktop/DeliveryHistoryDesktop.html" class="min-h-[44px] px-3.5 rounded-lg bg-gold text-on-gold text-xs font-bold inline-flex items-center">COD Summary</a>
      </div>
      <div class="bg-surface-card border border-outline-variant rounded-xl p-4 text-center"><strong class="block text-2xl font-bold text-navy tabular-nums">12</strong><span class="text-xs font-semibold text-on-surface-variant">Assigned</span></div>
      <div class="bg-success-soft border border-success/30 rounded-xl p-4 text-center"><strong class="block text-2xl font-bold text-success-dark tabular-nums">6</strong><span class="text-xs font-semibold text-success-dark">Delivered</span></div>
      <div class="bg-gold-soft border border-gold/40 rounded-xl p-4 text-center"><strong class="block text-2xl font-bold text-gold-dark tabular-nums">4</strong><span class="text-xs font-semibold text-gold-dark">Pending</span></div>
      <div class="bg-error-soft border border-error/30 rounded-xl p-4 text-center"><strong class="block text-2xl font-bold text-error-dark tabular-nums">1 / 1</strong><span class="text-xs font-semibold text-error-dark">Failed / Ret</span></div>
    </section>

    <h1 class="font-headline text-lg font-bold text-navy">Assigned Orders (Rajesh Kumar)</h1>

    <section class="grid grid-cols-2 gap-4">
      <article class="bg-surface-card border-2 border-navy/15 rounded-xl p-5 flex flex-col gap-3 shadow-sm">
        <div class="flex items-center justify-between">
          <strong class="font-headline text-lg text-navy">#RRE-49108</strong>
          <span class="px-3 py-1 rounded-full bg-gold-soft text-gold-dark text-xs font-bold">Out for Delivery</span>
        </div>
        <p class="text-sm font-bold text-navy">Colaba • Navy Nagar Gate 2</p>
        <p class="text-xs text-on-surface-variant">Qtrs 14B, Officers Enclave, Colaba, Mumbai 400005</p>
        <div class="flex items-center justify-between bg-surface rounded-lg px-3.5 py-2.5 border border-outline-variant">
          <span class="text-xs font-bold text-navy">Payment: COD</span>
          <strong class="text-base font-bold text-error-dark tabular-nums">Collect ₹2,450</strong>
        </div>
        <div class="grid grid-cols-2 gap-3 pt-1">
          <a href="../delivery-order-detail-desktop/DeliveryOrderDetailDesktop.html" class="min-h-[56px] rounded-xl bg-navy text-on-navy text-sm font-bold flex items-center justify-center">Order Detail</a>
          <a href="../delivery-otp-confirm-desktop/DeliveryOtpConfirmDesktop.html" class="min-h-[56px] rounded-xl bg-gold text-on-gold text-sm font-bold flex items-center justify-center">Deliver with OTP</a>
        </div>
      </article>

      <article class="bg-surface-card border-2 border-navy/15 rounded-xl p-5 flex flex-col gap-3 shadow-sm">
        <div class="flex items-center justify-between">
          <strong class="font-headline text-lg text-navy">#RRE-49114</strong>
          <span class="px-3 py-1 rounded-full bg-info-soft text-info-dark text-xs font-bold">Return Pickup</span>
        </div>
        <p class="text-sm font-bold text-navy">Ballard Estate • Dockyard Rd</p>
        <p class="text-xs text-on-surface-variant">Maritime House, 3rd Floor, Fort, Mumbai 400001</p>
        <div class="flex items-center justify-between bg-surface rounded-lg px-3.5 py-2.5 border border-outline-variant">
          <span class="text-xs font-bold text-navy">Payment: Prepaid Exchange</span>
          <strong class="text-sm font-bold text-success-dark">₹0 to Collect</strong>
        </div>
        <div class="grid grid-cols-2 gap-3 pt-1">
          <a href="../delivery-order-detail-desktop/DeliveryOrderDetailDesktop.html" class="min-h-[56px] rounded-xl border-2 border-navy text-navy text-sm font-bold flex items-center justify-center">Order Detail</a>
          <a href="../delivery-return-pickup-desktop/DeliveryReturnPickupDesktop.html" class="min-h-[56px] rounded-xl bg-gold text-on-gold text-sm font-bold flex items-center justify-center">Return Pickup</a>
        </div>
      </article>
    </section>
  </main>


</body></html>