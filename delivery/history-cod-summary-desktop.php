<?php $pageTitle = 'Delivery History &amp; COD — RR Delivery Partner'; ?>
<?php include __DIR__ . '/../includes/delivery/head-shared-2.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[1024px] antialiased overflow-x-hidden" data-stitch-vh="min-h-[1024px]===min-h-screen">
  <header class="sticky top-0 z-30 bg-navy text-on-navy px-8 py-3 flex items-center justify-between gap-4 shadow-md">
    <span class="font-headline text-base font-bold text-gold">RR DELIVERY • HISTORY &amp; COD</span>
    <nav aria-label="Delivery Navigation" class="flex items-center gap-2">
      <a href="../delivery-home-desktop/DeliveryHomeDesktop.html" class="min-h-[44px] px-4 rounded-lg text-on-navy hover:bg-navy-light font-semibold text-xs inline-flex items-center">Home</a>
      <a href="../delivery-scan-desktop/DeliveryScanDesktop.html" class="min-h-[44px] px-4 rounded-lg text-on-navy hover:bg-navy-light font-semibold text-xs inline-flex items-center">Scan</a>
      <a href="../delivery-history-desktop/DeliveryHistoryDesktop.html" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold text-xs inline-flex items-center">Orders</a>
      <a href="../delivery-profile-desktop/DeliveryProfileDesktop.html" class="min-h-[44px] px-4 rounded-lg text-on-navy hover:bg-navy-light font-semibold text-xs inline-flex items-center">Profile</a>
    </nav>
    <span class="px-3 py-1 rounded-full bg-gold-soft text-gold-dark text-xs font-bold">Demo data</span>
  </header>

  <main class="max-w-5xl mx-auto p-6 flex flex-col gap-5">
    <section class="bg-navy text-on-navy rounded-xl p-5 grid grid-cols-4 gap-4 items-center">
      <div><span class="text-xs text-on-navy/75 block">COD Collected</span><strong class="text-2xl font-bold text-gold tabular-nums">₹6,750</strong></div>
      <div><span class="text-xs text-on-navy/75 block">Deposited at Hub</span><strong class="text-2xl font-bold text-success-soft tabular-nums">₹2,500</strong></div>
      <div><span class="text-xs text-on-navy/75 block">Cash to Deposit</span><strong class="text-2xl font-bold text-error-soft tabular-nums">₹4,250</strong></div>
      <select aria-label="Date range" class="min-h-[48px] rounded-lg text-navy font-bold text-xs px-3"><option>Today (06 Dec 2026)</option><option>Yesterday</option><option>Last 7 Days</option></select>
    </section>

    <div class="bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm">
      <table class="w-full text-left border-collapse">
        <thead><tr class="bg-navy text-on-navy"><th class="bg-navy px-4 py-3 font-semibold">Order ID</th><th class="bg-navy px-4 py-3 font-semibold">Area</th><th class="bg-navy px-4 py-3 font-semibold">Payment / COD</th><th class="bg-navy px-4 py-3 font-semibold">Status</th></tr></thead>
        <tbody class="divide-y divide-outline-variant text-xs">
          <tr><td class="px-4 py-3 font-bold text-navy">#RRE-49099</td><td class="px-4 py-3">Colaba</td><td class="px-4 py-3 font-semibold">COD ₹1,800</td><td class="px-4 py-3"><span class="inline-flex px-2.5 py-1 rounded-full bg-success-soft text-success-dark font-bold">Delivered</span></td></tr>
          <tr><td class="px-4 py-3 font-bold text-navy">#RRE-49094</td><td class="px-4 py-3">Cuffe Parade</td><td class="px-4 py-3">Prepaid</td><td class="px-4 py-3"><span class="inline-flex px-2.5 py-1 rounded-full bg-success-soft text-success-dark font-bold">Delivered</span></td></tr>
          <tr><td class="px-4 py-3 font-bold text-navy">#RRE-49088</td><td class="px-4 py-3">Fort</td><td class="px-4 py-3">COD ₹950</td><td class="px-4 py-3"><span class="inline-flex px-2.5 py-1 rounded-full bg-error-soft text-error-dark font-bold">Failed (Unavailable)</span></td></tr>
        </tbody>
      </table>
    </div>
  </main>


</body></html>