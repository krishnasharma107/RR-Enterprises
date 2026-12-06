<?php $pageTitle = 'QR &amp; Barcode Scanner — RR Enterprises Admin'; ?>
<?php include __DIR__ . '/../includes/admin/head-shared-2.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[1024px] antialiased" data-stitch-vh="min-h-[1024px]===min-h-screen">
  <div class="min-h-[1024px] flex overflow-x-hidden" data-stitch-vh="min-h-[1024px]===min-h-screen">
    <aside class="w-[260px] shrink-0 bg-navy text-on-navy flex flex-col border-r border-gold/20 sticky top-0 h-[1024px]" data-stitch-vh="h-[1024px]===h-screen">
      <div class="px-4 py-4 border-b border-on-navy/10 flex items-center gap-3">
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-10 w-10 object-contain rounded bg-surface-card p-0.5 shrink-0">
        <div><span class="font-headline text-xs font-bold tracking-wider text-gold uppercase block">ADMIN PANEL</span><span class="text-[11px] text-on-navy/70">RR Enterprises</span></div>
      </div>
      <nav aria-label="Admin Navigation" class="flex-1 overflow-y-auto px-3 py-4 flex flex-col gap-2 text-xs">
        <a href="../admin-dashboard-desktop/AdminDashboardDesktop.html" class="flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">dashboard</span><span>Dashboard</span></a>
        <a href="../admin-products-desktop/AdminProductsDesktop.html" class="flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">inventory_2</span><span>Products</span></a>
        <a href="../admin-orders-desktop/AdminOrdersDesktop.html" class="flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">shopping_bag</span><span>Orders</span></a>
        <a href="scanner.php" class="flex items-center gap-3 px-3 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold font-title font-bold"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">qr_code_scanner</span><span>QR &amp; Barcode Scanner</span></a>
      </nav>
      <div class="p-3 border-t border-on-navy/10"><a href="../admin-login-desktop/AdminLoginDesktop.html" class="flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg bg-error text-on-error font-semibold text-xs"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">logout</span><span>Logout</span></a></div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0">
      <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant px-6 py-3 flex items-center justify-between gap-4 shadow-sm">
        <div class="flex items-center gap-3">
          <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs text-on-surface-variant"><a href="../admin-dashboard-desktop/AdminDashboardDesktop.html">Admin</a><span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span><span class="font-semibold text-navy" aria-current="page">QR &amp; Barcode Scanner</span></nav>
          <span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark text-[11px] font-bold">Demo data</span>
        </div>
        <span class="w-9 h-9 rounded-full bg-navy text-gold font-title text-xs font-bold flex items-center justify-center">RS</span>
      </header>

      <main class="p-6 grid grid-cols-12 gap-5 text-xs">
        <!-- Camera Scan + Manual Code Entry -->
        <section class="col-span-6 bg-surface-card border border-outline-variant rounded-2xl p-5 shadow-sm flex flex-col gap-4">
          <h1 class="font-headline text-lg font-bold text-navy">Camera &amp; Manual Scanner</h1>
          <div class="h-56 rounded-xl bg-navy text-on-navy flex flex-col items-center justify-center gap-2 border-2 border-gold/50">
            <span class="material-symbols-outlined text-gold text-[48px]" aria-hidden="true">qr_code_scanner</span>
            <span class="font-semibold">Camera Scan Area Ready</span>
            <span class="text-[11px] text-on-navy/70">Point at Product Label (PRD-...) or Order Shipping Label (#RR-...)</span>
          </div>
          <div class="flex gap-2">
            <input type="text" value="#RR-8492" aria-label="Manual code entry" placeholder="Enter SKU, Product ID, or Order ID..." class="flex-1 min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
            <button type="button" class="min-h-[44px] px-5 rounded-lg bg-gold text-on-gold font-bold">Lookup</button>
          </div>
        </section>

        <!-- Result Card + Scan History -->
        <section class="col-span-6 flex flex-col gap-4">
          <div class="bg-surface-card border border-outline-variant rounded-2xl p-5 shadow-sm flex flex-col gap-3">
            <div class="flex items-center justify-between border-b border-outline-variant pb-2">
              <span class="px-2 py-0.5 rounded bg-info-soft text-info-dark font-bold">Order Match</span>
              <strong class="text-navy text-sm">#RR-8492</strong>
            </div>
            <p><strong class="text-navy">Customer:</strong> Cdr. Vikram Singh • 3 items (₹2,450)</p>
            <p><strong class="text-navy">Current Status:</strong> Out for Delivery • Staff: Amit Kumar</p>
            <div class="flex gap-2 pt-1">
              <button type="button" class="min-h-[40px] px-4 rounded-lg bg-navy text-on-navy font-bold">Mark Delivered (OTP)</button>
              <a href="../admin-orders-desktop/AdminOrdersDesktop.html" class="min-h-[40px] px-4 rounded-lg border border-navy text-navy font-semibold inline-flex items-center">Open Order</a>
            </div>
          </div>

          <div class="bg-surface-card border border-outline-variant rounded-2xl p-5 shadow-sm flex flex-col gap-2">
            <h2 class="font-headline text-sm font-bold text-navy">Recent Scan History</h2>
            <div class="py-1.5 border-b border-outline-variant flex justify-between"><span><strong>#RR-8492</strong> (Order → Out for Delivery)</span><span class="text-on-surface-variant">Just now</span></div>
            <div class="py-1.5 flex justify-between"><span><strong>RR-EP-CDR</strong> (Product • Stock: 0)</span><span class="text-on-surface-variant">12m ago</span></div>
          </div>
        </section>
      </main>
    </div>
  </div>


</body></html>