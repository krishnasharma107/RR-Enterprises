<?php $pageTitle = 'Variants &amp; Size Charts — RR Enterprises Admin'; ?>
<?php include __DIR__ . '/../includes/admin/head-shared-2.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[1024px] antialiased" data-stitch-vh="min-h-[1024px]===min-h-screen">
  <div class="min-h-[1024px] flex overflow-x-hidden" data-stitch-vh="min-h-[1024px]===min-h-screen">
    <aside class="w-[260px] shrink-0 bg-navy text-on-navy flex flex-col border-r border-gold/20 sticky top-0 h-[1024px]" data-stitch-vh="h-[1024px]===h-screen">
      <div class="px-4 py-4 border-b border-on-navy/10 flex items-center gap-3">
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-10 w-10 object-contain rounded bg-surface-card p-0.5 shrink-0">
        <div><span class="font-headline text-xs font-bold tracking-wider text-gold uppercase block">ADMIN PANEL</span><span class="text-[11px] text-on-navy/70">RR Enterprises</span></div>
      </div>
      <nav aria-label="Admin Navigation" class="flex-1 overflow-y-auto px-3 py-4 flex flex-col gap-3 text-xs">
        <a href="../admin-dashboard-desktop/AdminDashboardDesktop.html" class="flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">dashboard</span><span>Dashboard</span></a>
        <a href="../admin-products-desktop/AdminProductsDesktop.html" class="flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">inventory_2</span><span>Products</span></a>
        <a href="../admin-categories-desktop/AdminCategoriesDesktop.html" class="flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">category</span><span>Categories</span></a>
        <a href="variants.php" class="flex items-center gap-3 px-3 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold font-title font-bold"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">straighten</span><span>Variants &amp; Size Charts</span></a>
        <a href="../admin-inventory-desktop/AdminInventoryDesktop.html" class="flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">warehouse</span><span>Inventory</span></a>
        <a href="../admin-orders-desktop/AdminOrdersDesktop.html" class="flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">shopping_bag</span><span>Orders</span></a>
      </nav>
      <div class="p-3 border-t border-on-navy/10"><a href="../admin-login-desktop/AdminLoginDesktop.html" class="flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg bg-error text-on-error font-semibold text-xs"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">logout</span><span>Logout</span></a></div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0">
      <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant px-6 py-3 flex items-center justify-between gap-4 shadow-sm">
        <div class="flex items-center gap-3">
          <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs text-on-surface-variant"><a href="../admin-dashboard-desktop/AdminDashboardDesktop.html">Admin</a><span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span><span class="font-semibold text-navy" aria-current="page">Variants &amp; Size Charts</span></nav>
          <span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark text-[11px] font-bold">Demo data</span>
        </div>
        <span class="w-9 h-9 rounded-full bg-navy text-gold font-title text-xs font-bold flex items-center justify-center">RS</span>
      </header>

      <main class="p-6 flex flex-col gap-5">
        <div class="flex items-center justify-between">
          <div><h1 class="font-headline text-2xl font-bold text-navy">Variants &amp; Size Charts</h1><p class="text-xs text-on-surface-variant">Manage sizes, colours, ranks, backing types, variant SKUs, and measurement charts (cm / in / mm).</p></div>
          <div class="flex gap-2 text-xs">
            <button type="button" class="min-h-[44px] px-4 rounded-lg border border-navy text-navy font-semibold">+ Add Variant</button>
            <button type="button" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">+ Add Size Chart</button>
          </div>
        </div>

        <!-- Variants Table -->
        <section class="bg-surface-card border border-outline-variant rounded-xl overflow-x-auto shadow-sm">
          <table class="w-full text-left text-xs">
            <thead class="bg-navy text-on-navy">
              <tr class="bg-navy text-on-navy">
                <th class="px-3 py-3 bg-navy">Variant SKU</th>
                <th class="px-3 py-3 bg-navy">Product</th>
                <th class="px-3 py-3 bg-navy">Size / Rank / Colour</th>
                <th class="px-3 py-3 bg-navy">Backing Type</th>
                <th class="px-3 py-3 bg-navy">Price (₹)</th>
                <th class="px-3 py-3 bg-navy">Stock</th>
                <th class="px-3 py-3 bg-navy">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
              <tr><td class="px-3 py-3 font-bold text-navy">RR-EP-CDR-STD</td><td class="px-3 py-3">Commander Gold Lace Epaulettes</td><td class="px-3 py-3">Standard (12.5 cm) • Navy/Gold</td><td class="px-3 py-3">Rigid Felt (Slip-on)</td><td class="px-3 py-3 font-bold">₹1,240</td><td class="px-3 py-3 text-error-dark font-bold">0</td><td class="px-3 py-3 text-info-dark font-semibold">Edit • Preview</td></tr>
              <tr class="bg-surface/50"><td class="px-3 py-3 font-bold text-navy">RR-CAP-57-WHT</td><td class="px-3 py-3">Indian Navy Officer Peak Cap</td><td class="px-3 py-3">Size 57 (S/M) • White</td><td class="px-3 py-3">Ventilated Crown</td><td class="px-3 py-3 font-bold">₹1,850</td><td class="px-3 py-3 text-warning font-bold">3</td><td class="px-3 py-3 text-info-dark font-semibold">Edit • Preview</td></tr>
            </tbody>
          </table>
        </section>

        <!-- Size Chart Editor & Unit Switcher -->
        <section class="bg-surface-card border border-outline-variant rounded-2xl p-5 shadow-sm flex flex-col gap-4 text-xs">
          <div class="flex items-center justify-between border-b border-outline-variant pb-3">
            <div><h2 class="font-headline text-base font-bold text-navy">Size Chart Editor: Epaulettes (Product / Category)</h2><p class="text-on-surface-variant">Tolerance: ±0.2 cm • Fitting instructions &amp; diagram preview linked to Size Guide</p></div>
            <div class="inline-flex rounded-lg bg-surface p-1 border border-outline-variant">
              <button type="button" class="px-3 py-1 rounded bg-gold text-on-gold font-bold">cm</button>
              <button type="button" class="px-3 py-1 rounded text-navy font-semibold">in</button>
              <button type="button" class="px-3 py-1 rounded text-navy font-semibold">mm</button>
            </div>
          </div>
          <div class="grid grid-cols-3 gap-4">
            <div class="p-3 rounded-xl bg-surface border border-outline-variant"><strong class="text-navy block mb-1">Standard Size</strong>Overall Length: 12.5 cm • Width: 5.5 cm</div>
            <div class="p-3 rounded-xl bg-surface border border-outline-variant"><strong class="text-navy block mb-1">Fitting Instructions</strong>Measure shoulder strap from seam to collar edge before ordering.</div>
            <div class="p-3 rounded-xl bg-surface border border-outline-variant flex items-center justify-between"><span class="text-navy font-semibold">Storefront Preview</span><a href="../size-guide-desktop/SizeGuideDesktop.html" class="text-info-dark font-bold underline">Open Size Guide</a></div>
          </div>
        </section>
      </main>
    </div>
  </div>


</body></html>