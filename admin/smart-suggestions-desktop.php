<?php $pageTitle = 'Smart Suggestions — RR Enterprises Admin'; ?>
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
        <a href="../admin-inventory-desktop/AdminInventoryDesktop.html" class="flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">warehouse</span><span>Inventory</span></a>
        <a href="suggestions.php" class="flex items-center gap-3 px-3 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold font-title font-bold"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">auto_awesome</span><span>Smart Suggestions</span></a>
        <a href="../admin-orders-desktop/AdminOrdersDesktop.html" class="flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">shopping_bag</span><span>Orders</span></a>
      </nav>
      <div class="p-3 border-t border-on-navy/10"><a href="../admin-login-desktop/AdminLoginDesktop.html" class="flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg bg-error text-on-error font-semibold text-xs"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">logout</span><span>Logout</span></a></div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0">
      <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant px-6 py-3 flex items-center justify-between gap-4 shadow-sm">
        <div class="flex items-center gap-3">
          <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs text-on-surface-variant"><a href="../admin-dashboard-desktop/AdminDashboardDesktop.html">Admin</a><span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span><span class="font-semibold text-navy" aria-current="page">Smart Suggestions</span></nav>
          <span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark text-[11px] font-bold">Demo data</span>
        </div>
        <span class="w-9 h-9 rounded-full bg-navy text-gold font-title text-xs font-bold flex items-center justify-center">RS</span>
      </header>

      <main class="p-6 flex flex-col gap-5">
        <div class="flex items-center justify-between">
          <div><h1 class="font-headline text-2xl font-bold text-navy">Smart Suggestions &amp; Merchandising</h1><p class="text-xs text-on-surface-variant">Configure Complete Your Uniform, Frequently Bought Together, Cross-sell, Upsell &amp; Exclusion rules.</p></div>
          <button type="button" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-title text-xs font-bold">+ Add Suggestion Rule</button>
        </div>

        <section class="bg-surface-card border border-outline-variant rounded-xl overflow-x-auto shadow-sm">
          <table class="w-full text-left text-xs">
            <thead class="bg-navy text-on-navy">
              <tr class="bg-navy text-on-navy">
                <th class="px-3 py-3 bg-navy">Rule Name</th>
                <th class="px-3 py-3 bg-navy">Placement</th>
                <th class="px-3 py-3 bg-navy">Source Type</th>
                <th class="px-3 py-3 bg-navy">Priority</th>
                <th class="px-3 py-3 bg-navy">Exclusions</th>
                <th class="px-3 py-3 bg-navy">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
              <tr>
                <td class="px-3 py-3"><strong class="text-navy block">Complete Your Indian Navy Uniform</strong><span class="text-on-surface-variant">Peak Cap → Epaulettes + Black Oxford Shoes</span></td>
                <td class="px-3 py-3">Complete Your Uniform</td>
                <td class="px-3 py-3"><span class="px-2 py-0.5 rounded bg-gold-soft text-gold-dark font-semibold">Manual Curated</span></td>
                <td class="px-3 py-3 font-bold">1 (High)</td>
                <td class="px-3 py-3">Out-of-stock SKUs excluded</td>
                <td class="px-3 py-3 text-info-dark font-semibold">Edit • Preview</td>
              </tr>
              <tr class="bg-surface/50">
                <td class="px-3 py-3"><strong class="text-navy block">Epaulettes + Collar Badges Pair</strong><span class="text-on-surface-variant">Bought together in past orders</span></td>
                <td class="px-3 py-3">Frequently Bought Together</td>
                <td class="px-3 py-3"><span class="px-2 py-0.5 rounded bg-info-soft text-info-dark font-semibold">Purchase-Based</span></td>
                <td class="px-3 py-3 font-bold">2</td>
                <td class="px-3 py-3">Exclude Army items on Navy PDPs</td>
                <td class="px-3 py-3 text-info-dark font-semibold">Edit • Preview</td>
              </tr>
            </tbody>
          </table>
        </section>
      </main>
    </div>
  </div>


</body></html>