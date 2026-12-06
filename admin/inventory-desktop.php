<?php $pageTitle = 'Inventory Management — RR Enterprises Admin'; ?>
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
        <a href="../admin-categories-desktop/AdminCategoriesDesktop.html" class="flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">category</span><span>Categories</span></a>
        <a href="../admin-variants-desktop/AdminVariantsDesktop.html" class="flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">straighten</span><span>Variants &amp; Size Charts</span></a>
        <a href="inventory.php" class="flex items-center gap-3 px-3 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold font-title font-bold"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">warehouse</span><span>Inventory</span></a>
        <a href="../admin-suggestions-desktop/AdminSuggestionsDesktop.html" class="flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">auto_awesome</span><span>Smart Suggestions</span></a>
      </nav>
      <div class="p-3 border-t border-on-navy/10"><a href="../admin-login-desktop/AdminLoginDesktop.html" class="flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg bg-error text-on-error font-semibold text-xs"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">logout</span><span>Logout</span></a></div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0">
      <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant px-6 py-3 flex items-center justify-between gap-4 shadow-sm">
        <div class="flex items-center gap-3">
          <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs text-on-surface-variant"><a href="../admin-dashboard-desktop/AdminDashboardDesktop.html">Admin</a><span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span><span class="font-semibold text-navy" aria-current="page">Inventory</span></nav>
          <span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark text-[11px] font-bold">Demo data</span>
        </div>
        <span class="w-9 h-9 rounded-full bg-navy text-gold font-title text-xs font-bold flex items-center justify-center">RS</span>
      </header>

      <main class="p-6 flex flex-col gap-5">
        <div class="flex items-center justify-between">
          <div><h1 class="font-headline text-2xl font-bold text-navy">Inventory &amp; Stock Control</h1><p class="text-xs text-on-surface-variant">Track total, available, reserved stock, reorder thresholds, and audit-logged movements.</p></div>
          <div class="flex gap-2 text-xs">
            <button type="button" class="min-h-[44px] px-4 rounded-lg border border-navy text-navy font-semibold">Bulk Stock Update</button>
            <button type="button" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">+ Receive Stock</button>
          </div>
        </div>

        <section class="grid grid-cols-4 gap-4 text-xs">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4"><span class="text-on-surface-variant block">Total Stock Units</span><strong class="font-headline text-2xl text-navy">2,840</strong></div>
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4"><span class="text-on-surface-variant block">Available</span><strong class="font-headline text-2xl text-success">2,718</strong></div>
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4"><span class="text-on-surface-variant block">Reserved (Pending Orders)</span><strong class="font-headline text-2xl text-info-dark">122</strong></div>
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4"><span class="text-on-surface-variant block">Low / Out of Stock</span><strong class="font-headline text-2xl text-error-dark">11 / 3</strong></div>
        </section>

        <!-- Inventory Table -->
        <section class="bg-surface-card border border-outline-variant rounded-xl overflow-x-auto shadow-sm">
          <table class="w-full text-left text-xs">
            <thead class="bg-navy text-on-navy">
              <tr class="bg-navy text-on-navy">
                <th class="px-3 py-3 bg-navy">SKU &amp; Product</th>
                <th class="px-3 py-3 bg-navy">Total</th>
                <th class="px-3 py-3 bg-navy">Reserved</th>
                <th class="px-3 py-3 bg-navy">Available</th>
                <th class="px-3 py-3 bg-navy">Reorder Threshold</th>
                <th class="px-3 py-3 bg-navy">Status</th>
                <th class="px-3 py-3 bg-navy">Adjustment (Reason Required)</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
              <tr>
                <td class="px-3 py-3"><strong class="text-navy block">RR-EP-CDR</strong><span class="text-on-surface-variant">Commander Epaulettes (Standard)</span></td>
                <td class="px-3 py-3 font-bold">4</td><td class="px-3 py-3">4</td><td class="px-3 py-3 text-error-dark font-bold">0</td><td class="px-3 py-3">10</td>
                <td class="px-3 py-3"><span class="px-2 py-0.5 rounded bg-error-soft text-error-dark font-semibold">Out of Stock</span></td>
                <td class="px-3 py-3 text-info-dark font-semibold">Adjust • Receive • Damaged</td>
              </tr>
              <tr class="bg-surface/50">
                <td class="px-3 py-3"><strong class="text-navy block">RR-CAP-57</strong><span class="text-on-surface-variant">Indian Navy Peak Cap (Size 57)</span></td>
                <td class="px-3 py-3 font-bold">5</td><td class="px-3 py-3">2</td><td class="px-3 py-3 text-warning font-bold">3</td><td class="px-3 py-3">10</td>
                <td class="px-3 py-3"><span class="px-2 py-0.5 rounded bg-warning-soft text-warning font-semibold">Low Stock</span></td>
                <td class="px-3 py-3 text-info-dark font-semibold">Adjust • Receive • Returned</td>
              </tr>
            </tbody>
          </table>
        </section>

        <!-- Movement History & Discrepancy Audit -->
        <section class="bg-surface-card border border-outline-variant rounded-xl p-5 shadow-sm flex flex-col gap-2 text-xs">
          <h2 class="font-headline text-sm font-bold text-navy">Stock Movement History (Audit Trail)</h2>
          <div class="py-1.5 border-b border-outline-variant flex justify-between"><span><strong>+25</strong> Received: RR-SH-BLK (Size 8) • Reason: Supplier Batch #402</span><span class="text-on-surface-variant">R. Sharma • 1h ago</span></div>
          <div class="py-1.5 flex justify-between"><span><strong>-2</strong> Damaged: RR-CAP-57 • Reason: Brim crease during transit</span><span class="text-on-surface-variant">A. Mehta • 3h ago</span></div>
        </section>
      </main>
    </div>
  </div>


</body></html>