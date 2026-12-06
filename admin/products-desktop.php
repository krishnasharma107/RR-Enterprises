<?php $pageTitle = 'Products Management — RR Enterprises Admin'; ?>
<?php include __DIR__ . '/../includes/admin/head-desktop-2.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[1024px] antialiased" data-stitch-vh="min-h-[1024px]===min-h-screen">
  <div class="min-h-[1024px] flex overflow-x-hidden" data-stitch-vh="min-h-[1024px]===min-h-screen">

    <!-- FIXED COLLAPSIBLE NAVY SIDEBAR -->
    <aside id="admin-sidebar" class="w-[260px] shrink-0 bg-navy text-on-navy flex flex-col border-r border-gold/20 transition-all duration-200 sticky top-0 h-[1024px]" data-stitch-vh="h-[1024px]===h-screen">
      <div class="px-4 py-4 border-b border-on-navy/10 flex items-center gap-3">
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-10 w-10 object-contain rounded bg-surface-card p-0.5 shrink-0">
        <div class="sb-text flex flex-col">
          <span class="font-headline text-xs font-bold tracking-wider text-gold uppercase">ADMIN PANEL</span>
          <span class="text-[11px] text-on-navy/70">RR Enterprises</span>
        </div>
      </div>

      <nav aria-label="Admin Navigation" class="flex-1 overflow-y-auto px-3 py-4 flex flex-col gap-3 text-xs">
        <div>
          <p class="sb-group-hdr px-2.5 mb-1 text-[10px] font-bold tracking-wider uppercase text-on-navy/50">Overview</p>
          <a href="../admin-dashboard-desktop/AdminDashboardDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">dashboard</span><span class="sb-text">Dashboard</span></a>
          <a href="../admin-dashboard-desktop/AdminDashboardDesktop.html#audit-timeline" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">timeline</span><span class="sb-text">Activity Center</span></a>
          <a href="../admin-dashboard-desktop/AdminDashboardDesktop.html#notifications-panel" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">notifications</span><span class="sb-text">Notification Center</span></a>
        </div>

        <div>
          <p class="sb-group-hdr px-2.5 mb-1 text-[10px] font-bold tracking-wider uppercase text-on-navy/50">Catalogue</p>
          <a href="products.php" class="sb-item flex items-center gap-3 px-3 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold font-title font-bold"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">inventory_2</span><span class="sb-text">Products</span></a>
          <a href="categories.php" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">category</span><span class="sb-text">Categories</span></a>
          <a href="variants.php" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">straighten</span><span class="sb-text">Variants &amp; Size Charts</span></a>
          <a href="inventory.php" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">warehouse</span><span class="sb-text">Inventory</span></a>
          <a href="suggestions.php" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">auto_awesome</span><span class="sb-text">Smart Suggestions</span></a>
          <a href="media.php" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">perm_media</span><span class="sb-text">Media Library</span></a>
        </div>

        <div>
          <p class="sb-group-hdr px-2.5 mb-1 text-[10px] font-bold tracking-wider uppercase text-on-navy/50">Sales</p>
          <a href="../admin-orders-desktop/AdminOrdersDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">shopping_bag</span><span class="sb-text">Orders</span></a>
          <a href="scanner.php" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">qr_code_scanner</span><span class="sb-text">QR &amp; Barcode Scanner</span></a>
          <a href="payments.php" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">payments</span><span class="sb-text">Payments</span></a>
          <a href="reconciliation.php" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">balance</span><span class="sb-text">Payment Reconciliation</span></a>
          <a href="returns.php" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">assignment_return</span><span class="sb-text">Returns &amp; Exchanges</span></a>
          <a href="invoices.php" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">receipt_long</span><span class="sb-text">Invoices (GST)</span></a>
          <a href="shipping.php" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">local_shipping</span><span class="sb-text">Shipping</span></a>
        </div>
      </nav>

      <div class="p-3 border-t border-on-navy/10 flex flex-col gap-1 text-xs">
        <a href="../homepage-desktop/HomepageDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px] text-gold" aria-hidden="true">storefront</span><span class="sb-text">View Store</span></a>
        <a href="../admin-login-desktop/AdminLoginDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg bg-error text-on-error font-semibold"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">logout</span><span class="sb-text">Logout</span></a>
      </div>
    </aside>

    <!-- WORKSPACE -->
    <div class="flex-1 flex flex-col min-w-0">

      <!-- WHITE TOP HEADER -->
      <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant px-6 py-3 flex items-center justify-between gap-4 shadow-sm">
        <div class="flex items-center gap-3">
          <button type="button" id="sidebar-toggle" aria-label="Toggle sidebar" class="w-11 h-11 rounded-lg border border-outline-variant hover:bg-surface inline-flex items-center justify-center text-navy">
            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">menu_open</span>
          </button>
          <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs text-on-surface-variant">
            <a href="../admin-dashboard-desktop/AdminDashboardDesktop.html" class="hover:text-navy">Admin</a>
            <span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span>
            <span class="font-semibold text-navy" aria-current="page">Products</span>
          </nav>
          <span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark text-[11px] font-bold">Demo data</span>
        </div>

        <div class="flex-1 max-w-md">
          <div class="flex items-center bg-surface border border-outline-variant rounded-lg px-3 min-h-[44px]">
            <span class="material-symbols-outlined text-on-surface-variant text-[19px] mr-2" aria-hidden="true">search</span>
            <input type="search" aria-label="Search products by name, SKU, HSN" placeholder="Search products, SKU, HSN..." class="w-full border-0 bg-transparent text-xs text-on-surface placeholder:text-on-surface-variant focus:ring-0 p-1">
          </div>
        </div>

        <div class="flex items-center gap-2 shrink-0">
          <a href="../admin-dashboard-desktop/AdminDashboardDesktop.html" class="min-h-[44px] px-3 rounded-lg border border-outline-variant text-navy text-xs font-semibold inline-flex items-center gap-1.5 hover:bg-surface">Dashboard</a>
          <span class="w-9 h-9 rounded-full bg-navy text-gold font-title text-xs font-bold flex items-center justify-center">RS</span>
        </div>
      </header>

      <!-- VIEW & STATE SWITCHER BAR -->
      <div class="bg-surface-card border-b border-outline-variant px-6 py-2.5 flex flex-wrap items-center justify-between gap-3 text-xs">
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">View:</span>
          <button type="button" data-pview="list" class="pv-btn min-h-8 px-3 rounded-lg bg-navy text-on-navy font-semibold">Product List</button>
          <button type="button" data-pview="form" class="pv-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Add / Edit Product</button>
          <button type="button" data-pview="detail" class="pv-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Detail &amp; QR Label</button>
        </div>
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">State:</span>
          <button type="button" data-pstate="normal" class="ps-btn min-h-8 px-2.5 rounded-lg bg-gold text-on-gold font-bold">Active</button>
          <button type="button" data-pstate="loading" class="ps-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Loading</button>
          <button type="button" data-pstate="empty" class="ps-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Empty</button>
          <button type="button" data-pstate="success" class="ps-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Success</button>
          <button type="button" data-pstate="error" class="ps-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Error</button>
          <button type="button" data-pstate="denied" class="ps-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Access Denied</button>
          <button type="button" data-pstate="expired" class="ps-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Session Expired</button>
        </div>
      </div>

      <!-- STATE BANNERS / OVERLAYS -->
      <section id="p-state-box" class="hidden p-6">
        <div id="ps-loading" class="hidden h-64 bg-surface-card border border-outline-variant rounded-xl animate-pulse"></div>
        <div id="ps-empty" class="hidden bg-surface-card border border-outline-variant rounded-xl p-10 text-center flex flex-col items-center gap-2">
          <span class="material-symbols-outlined text-on-surface-variant text-[36px]" aria-hidden="true">inventory_2</span>
          <h2 class="font-headline text-base font-bold text-navy">No Products Found</h2>
          <p class="text-xs text-on-surface-variant">Try clearing your filters or add a new uniform accessory.</p>
          <button type="button" class="p-reset-state min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold text-xs">Show Products</button>
        </div>
        <div id="ps-denied" class="hidden bg-surface-card border border-error/40 rounded-xl p-10 text-center flex flex-col items-center gap-2">
          <span class="material-symbols-outlined text-error text-[36px]" aria-hidden="true">gpp_bad</span>
          <h2 class="font-headline text-base font-bold text-navy">Access Denied</h2>
          <p class="text-xs text-on-surface-variant">Your role cannot edit or delete products.</p>
        </div>
        <div id="ps-expired" class="hidden bg-surface-card border border-warning/40 rounded-xl p-10 text-center flex flex-col items-center gap-2">
          <span class="material-symbols-outlined text-warning text-[36px]" aria-hidden="true">lock_clock</span>
          <h2 class="font-headline text-base font-bold text-navy">Session Expired</h2>
          <a href="../admin-login-desktop/AdminLoginDesktop.html" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold text-xs inline-flex items-center">Sign In Again</a>
        </div>
      </section>

      <main id="p-main" class="p-6 flex flex-col gap-5">

        <div id="ps-success" class="hidden p-3 rounded-xl bg-success-soft text-success text-xs font-semibold flex items-center justify-between">
          <span>Product saved and QR label generated successfully.</span>
          <button type="button" class="p-reset-state underline font-bold">Dismiss</button>
        </div>
        <div id="ps-error" class="hidden p-3 rounded-xl bg-error-soft text-error-dark text-xs font-semibold flex items-center justify-between">
          <span>Unable to save product: SKU must be unique and HSN code is required.</span>
          <button type="button" class="p-reset-state underline font-bold">Dismiss</button>
        </div>

        <!-- VIEW 1: PRODUCT LIST -->
        <section id="pview-list" class="pv-panel flex flex-col gap-4">
          <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
              <h1 class="font-headline text-2xl font-bold text-navy">Products Catalogue</h1>
              <p class="text-xs text-on-surface-variant">Showing 1–10 of 148 products • 3 selected</p>
            </div>
            <div class="flex flex-wrap items-center gap-2 text-xs">
              <button type="button" class="min-h-[44px] px-3.5 rounded-lg border border-outline-variant bg-surface-card text-navy font-semibold inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-[17px]" aria-hidden="true">upload_file</span>CSV Import</button>
              <button type="button" class="min-h-[44px] px-3.5 rounded-lg border border-outline-variant bg-surface-card text-navy font-semibold inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-[17px]" aria-hidden="true">download</span>Export CSV</button>
              <button type="button" id="open-add-prod" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-title font-bold inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>Add Product</button>
            </div>
          </div>

          <!-- Filter & Bulk Action Bar -->
          <div class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex flex-wrap items-center justify-between gap-3 text-xs">
            <div class="flex flex-wrap items-center gap-2">
              <select aria-label="Filter Category" class="min-h-[40px] rounded-lg border border-outline-variant px-3 text-navy"><option>All Categories</option><option>Epaulettes</option><option>Officer Caps</option><option>Footwear</option></select>
              <select aria-label="Filter Service" class="min-h-[40px] rounded-lg border border-outline-variant px-3 text-navy"><option>All Services</option><option>Indian Navy</option><option>Indian Army</option><option>Merchant Navy</option></select>
              <select aria-label="Filter Status" class="min-h-[40px] rounded-lg border border-outline-variant px-3 text-navy"><option>All Status</option><option>Active</option><option>Draft</option><option>Archived</option></select>
              <button type="button" class="min-h-[40px] px-3 rounded-lg border border-outline-variant text-navy font-semibold">Columns</button>
            </div>
            <div class="flex items-center gap-2">
              <span class="text-on-surface-variant font-semibold">Bulk Actions:</span>
              <button type="button" class="min-h-[40px] px-3 rounded-lg border border-navy text-navy font-semibold">Publish</button>
              <button type="button" id="open-archive-dlg" class="min-h-[40px] px-3 rounded-lg border border-error text-error-dark font-semibold">Archive Selected</button>
            </div>
          </div>

          <!-- Sticky Header Table -->
          <div class="bg-surface-card border border-outline-variant rounded-xl overflow-x-auto shadow-sm">
            <table class="w-full text-left text-xs">
              <thead class="bg-navy text-on-navy sticky top-0">
                <tr class="bg-navy text-on-navy">
                  <th class="px-3 py-3 w-8 bg-navy"><input type="checkbox" checked aria-label="Select all" class="rounded border-outline-variant"></th>
                  <th class="px-3 py-3 bg-navy">Product &amp; ID</th>
                  <th class="px-3 py-3 bg-navy">SKU / HSN</th>
                  <th class="px-3 py-3 bg-navy">Category &amp; Service</th>
                  <th class="px-3 py-3 bg-navy">Selling / MRP</th>
                  <th class="px-3 py-3 bg-navy">GST</th>
                  <th class="px-3 py-3 bg-navy">Stock</th>
                  <th class="px-3 py-3 bg-navy">Status</th>
                  <th class="px-3 py-3 bg-navy">Actions</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline-variant">
                <tr>
                  <td class="px-3 py-3"><input type="checkbox" checked aria-label="Select row" class="rounded border-outline-variant"></td>
                  <td class="px-3 py-3 flex items-center gap-2.5"><img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Epaulettes" class="w-10 h-10 rounded object-cover border border-outline-variant"><div><strong class="text-navy block">Commander Gold Lace Epaulettes</strong><span class="text-on-surface-variant">ID: PRD-1042 • Pair</span></div></td>
                  <td class="px-3 py-3"><strong>RR-EP-CDR</strong><span class="block text-on-surface-variant">HSN: 5810</span></td>
                  <td class="px-3 py-3">Epaulettes<span class="block text-on-surface-variant">Indian Navy</span></td>
                  <td class="px-3 py-3"><strong class="text-navy">₹1,240</strong> <span class="line-through text-on-surface-variant">₹1,450</span></td>
                  <td class="px-3 py-3">12%</td>
                  <td class="px-3 py-3 text-error-dark font-bold">0 (Out)</td>
                  <td class="px-3 py-3"><span class="px-2 py-0.5 rounded bg-success-soft text-success font-semibold">Active</span></td>
                  <td class="px-3 py-3 text-info-dark font-semibold space-x-2"><button type="button" class="go-edit-prod underline">Edit</button><button type="button" class="go-detail-prod underline">QR</button><button type="button" class="text-error-dark underline open-arch">Archive</button></td>
                </tr>
                <tr class="bg-surface/50">
                  <td class="px-3 py-3"><input type="checkbox" aria-label="Select row" class="rounded border-outline-variant"></td>
                  <td class="px-3 py-3 flex items-center gap-2.5"><img src="https://lh3.googleusercontent.com/aida/ALJJyrBaVurEUrccfKO2FGyyzG-kOqotxvs9SooCngNMa2cSHZ3jy6CS-DGPl4ABarDktY1fgQ35ObDcsdJNiCWIG_JHuEOR-UytrhO5xcmcIyhaYnlIcvjfqQEO-LvbAKrpNpGEzWeuJZiZsA7XbDfSsKlgDcRnj_VCyqs68fgQ1H3C493wv7_V1RnNu6Xn8NBY_hQ8KKSRFKji7MVmQMWPpV48NhJk7U7kDW6lUAsBbjB4-e-cW-tA0qMPkBN4GZI" alt="Peak Cap" class="w-10 h-10 rounded object-cover border border-outline-variant"><div><strong class="text-navy block">Indian Navy Officer Peak Cap</strong><span class="text-on-surface-variant">ID: PRD-1038 • Piece</span></div></td>
                  <td class="px-3 py-3"><strong>RR-CAP-57</strong><span class="block text-on-surface-variant">HSN: 6505</span></td>
                  <td class="px-3 py-3">Officer Caps<span class="block text-on-surface-variant">Indian Navy</span></td>
                  <td class="px-3 py-3"><strong class="text-navy">₹1,850</strong> <span class="line-through text-on-surface-variant">₹2,100</span></td>
                  <td class="px-3 py-3">12%</td>
                  <td class="px-3 py-3 text-warning font-bold">3 (Low)</td>
                  <td class="px-3 py-3"><span class="px-2 py-0.5 rounded bg-success-soft text-success font-semibold">Active</span></td>
                  <td class="px-3 py-3 text-info-dark font-semibold space-x-2"><button type="button" class="go-edit-prod underline">Edit</button><button type="button" class="go-detail-prod underline">QR</button><button type="button" class="text-error-dark underline open-arch">Archive</button></td>
                </tr>
                <tr>
                  <td class="px-3 py-3"><input type="checkbox" aria-label="Select row" class="rounded border-outline-variant"></td>
                  <td class="px-3 py-3 flex items-center gap-2.5"><img src="https://lh3.googleusercontent.com/aida/ALJJyrAz-O-UCmhiihkUrRzmLYB7gtYFpVb_SN2DUnE-tr6-rlJMoDtvKBdpfxNwL-DJ2cAWfumPRJ7UCrAR8kOVMvf8WXltORUclKWALeyElRoosQpE8Ocs1JR5uj0cRyNjat_z22FAzDU0C7Iiz2tudueXs-xdDvCZJFhcqsjWnSRvUPLMb43Bglt48jNTsj28F_-LcukkBZVLRs1G80_Svn6VGVu92Fyv-5lODpWu0l3-0JhBsdrSUHG4nHk" alt="Oxford Shoes" class="w-10 h-10 rounded object-cover border border-outline-variant"><div><strong class="text-navy block">Uniform Black Oxford Shoes</strong><span class="text-on-surface-variant">ID: PRD-1019 • Pair</span></div></td>
                  <td class="px-3 py-3"><strong>RR-SH-BLK</strong><span class="block text-on-surface-variant">HSN: 6403</span></td>
                  <td class="px-3 py-3">Footwear<span class="block text-on-surface-variant">All Services</span></td>
                  <td class="px-3 py-3"><strong class="text-navy">₹2,400</strong> <span class="line-through text-on-surface-variant">₹2,800</span></td>
                  <td class="px-3 py-3">18%</td>
                  <td class="px-3 py-3 text-success font-bold">28 in stock</td>
                  <td class="px-3 py-3"><span class="px-2 py-0.5 rounded bg-warning-soft text-warning font-semibold">Draft</span></td>
                  <td class="px-3 py-3 text-info-dark font-semibold space-x-2"><button type="button" class="go-edit-prod underline">Edit</button><button type="button" class="go-detail-prod underline">QR</button><button type="button" class="text-error-dark underline open-arch">Archive</button></td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>

        <!-- VIEW 2: ADD / EDIT PRODUCT (7 TABS) -->
        <section id="pview-form" class="pv-panel hidden bg-surface-card border border-outline-variant rounded-2xl p-6 shadow-sm flex flex-col gap-5">
          <div class="flex items-center justify-between border-b border-outline-variant pb-4">
            <div>
              <span class="text-[11px] font-bold uppercase tracking-wider text-gold-dark">Auto ID: PRD-1043</span>
              <h2 class="font-headline text-xl font-bold text-navy">Add / Edit Product</h2>
            </div>
            <div class="flex gap-2">
              <button type="button" class="min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy text-xs font-semibold">Duplicate</button>
              <button type="button" id="save-prod-btn" class="min-h-[44px] px-5 rounded-lg bg-gold text-on-gold font-title text-xs font-bold">Save Product</button>
            </div>
          </div>

          <!-- 7 Tabs -->
          <div class="flex flex-wrap gap-1.5 border-b border-outline-variant pb-3 text-xs">
            <button type="button" data-ptab="basic" class="ptab-btn min-h-9 px-3 rounded-lg bg-navy text-on-navy font-semibold">1. Basic</button>
            <button type="button" data-ptab="pricing" class="ptab-btn min-h-9 px-3 rounded-lg bg-surface text-navy font-semibold">2. Pricing &amp; Wholesale</button>
            <button type="button" data-ptab="variants" class="ptab-btn min-h-9 px-3 rounded-lg bg-surface text-navy font-semibold">3. Variants &amp; Sizes</button>
            <button type="button" data-ptab="images" class="ptab-btn min-h-9 px-3 rounded-lg bg-surface text-navy font-semibold">4. Images &amp; Video</button>
            <button type="button" data-ptab="related" class="ptab-btn min-h-9 px-3 rounded-lg bg-surface text-navy font-semibold">5. Related Products</button>
            <button type="button" data-ptab="seo" class="ptab-btn min-h-9 px-3 rounded-lg bg-surface text-navy font-semibold">6. SEO</button>
            <button type="button" data-ptab="status" class="ptab-btn min-h-9 px-3 rounded-lg bg-surface text-navy font-semibold">7. Status &amp; Shipping</button>
          </div>

          <!-- Tab Content: Basic + Pricing + Images Preview -->
          <div class="grid grid-cols-12 gap-5 text-xs">
            <div class="col-span-8 grid grid-cols-2 gap-4">
              <div class="col-span-2 flex flex-col gap-1"><label class="font-semibold text-navy">Product Name *</label><input type="text" value="Commander Gold Lace Epaulettes" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm text-navy"></div>
              <div class="flex flex-col gap-1"><label class="font-semibold text-navy">SKU *</label><input type="text" value="RR-EP-CDR" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm text-navy"></div>
              <div class="flex flex-col gap-1"><label class="font-semibold text-navy">Category &amp; Service</label><select class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm text-navy"><option>Epaulettes — Indian Navy</option><option>Officer Caps — Indian Navy</option></select></div>
              <div class="flex flex-col gap-1"><label class="font-semibold text-navy">Selling Price (₹)</label><input type="number" value="1240" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm text-navy"></div>
              <div class="flex flex-col gap-1"><label class="font-semibold text-navy">MRP (₹) &amp; Cost Price (Restricted)</label><input type="text" value="MRP ₹1,450 • Cost ₹780" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm text-navy"></div>
              <div class="flex flex-col gap-1"><label class="font-semibold text-navy">GST Rate &amp; HSN Code</label><input type="text" value="12% • HSN 5810" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm text-navy"></div>
              <div class="flex flex-col gap-1"><label class="font-semibold text-navy">Unit &amp; Rank</label><input type="text" value="Pair • Commander (3 Stripes)" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm text-navy"></div>
              <div class="col-span-2 p-3 rounded-xl bg-surface border border-outline-variant">
                <strong class="text-navy block mb-2">Wholesale Slabs (₹ per unit)</strong>
                <div class="grid grid-cols-3 gap-2">
                  <input type="text" value="10–49: ₹1,120" aria-label="Slab 10-49" class="min-h-[40px] rounded-lg border border-outline-variant px-2.5 text-xs">
                  <input type="text" value="50–99: ₹1,040" aria-label="Slab 50-99" class="min-h-[40px] rounded-lg border border-outline-variant px-2.5 text-xs">
                  <input type="text" value="100+: ₹960" aria-label="Slab 100+" class="min-h-[40px] rounded-lg border border-outline-variant px-2.5 text-xs">
                </div>
              </div>
            </div>

            <!-- Multi-Image Uploader & QR Preview -->
            <div class="col-span-4 flex flex-col gap-4">
              <div class="p-4 rounded-xl border-2 border-dashed border-outline-variant bg-surface text-center flex flex-col items-center gap-2">
                <span class="material-symbols-outlined text-navy text-[28px]" aria-hidden="true">cloud_upload</span>
                <strong class="text-navy">Drag &amp; Drop Images</strong>
                <span class="text-[11px] text-on-surface-variant">JPG, PNG, WebP only • Auto WebP resize</span>
                <div class="flex gap-2 mt-2">
                  <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Primary" class="w-14 h-14 rounded-lg object-cover border-2 border-gold">
                  <img src="https://lh3.googleusercontent.com/aida/ALJJyrDFfyyPPSQpuzouwLg23ZdTO37Hyz4VPYu9ei0CbBtHtB09LAw_JxIQD0bnHZcmLPCFoTesU-N-Bf_yKaYvF6uWM39A7MFfzH2h-nsUCB0QQl9WxwdFxEMlolXaWV8UxGJVQK3jAZtezpCvCXPZqvqegNbuRQ71PZPgZRvPuBzQHX2wW1jnajSZShsXlNvcu3MGMexQ6y2GVatmhZPNQJsw-xAl1db15MF-lXhEKICUKl9XgHs" alt="Secondary" class="w-14 h-14 rounded-lg object-cover border border-outline-variant">
                </div>
              </div>
              <div class="p-4 rounded-xl bg-surface border border-outline-variant flex items-center justify-between">
                <div>
                  <strong class="text-navy block">QR Label: PRD-1042</strong>
                  <span class="text-on-surface-variant">SKU: RR-EP-CDR</span>
                </div>
                <button type="button" class="min-h-[40px] px-3 rounded-lg bg-navy text-on-navy font-bold">Print Label</button>
              </div>
            </div>
          </div>
        </section>

        <!-- VIEW 3: DETAIL & QR LABEL -->
        <section id="pview-detail" class="pv-panel hidden bg-surface-card border border-outline-variant rounded-2xl p-6 shadow-sm flex flex-col gap-4 text-xs">
          <div class="flex items-center justify-between border-b border-outline-variant pb-3">
            <h2 class="font-headline text-lg font-bold text-navy">Product Detail: Commander Gold Lace Epaulettes</h2>
            <button type="button" class="min-h-[40px] px-4 rounded-lg bg-gold text-on-gold font-bold">Print QR Label</button>
          </div>
          <div class="grid grid-cols-3 gap-4">
            <div class="p-3 rounded-xl bg-surface border border-outline-variant"><strong class="text-navy block">SKU &amp; HSN</strong>RR-EP-CDR • HSN 5810 (12% GST)</div>
            <div class="p-3 rounded-xl bg-surface border border-outline-variant"><strong class="text-navy block">Pricing</strong>Selling: ₹1,240 • MRP: ₹1,450</div>
            <div class="p-3 rounded-xl bg-surface border border-outline-variant"><strong class="text-navy block">QR Code</strong>Unique ID: PRD-1042 • Ready to print</div>
          </div>
        </section>

      </main>
    </div>
  </div>

  <!-- ARCHIVE CONFIRMATION DIALOG -->
  <div id="archive-dialog" class="hidden fixed inset-0 z-50 flex items-center justify-center p-6" role="dialog" aria-modal="true" aria-label="Archive Product Confirmation">
    <div id="arch-backdrop" class="fixed inset-0 bg-navy/60"></div>
    <div class="relative z-10 bg-surface-card border border-outline-variant rounded-2xl p-6 max-w-sm w-full shadow-2xl flex flex-col gap-3 text-xs">
      <h3 class="font-headline text-base font-bold text-navy">Archive Selected Product(s)?</h3>
      <p class="text-on-surface-variant">Archived products are hidden from the storefront while preserving historical order and GST invoice records.</p>
      <div class="flex justify-end gap-2 pt-2">
        <button type="button" id="close-arch" class="min-h-[40px] px-4 rounded-lg border border-outline-variant text-navy font-semibold">Cancel</button>
        <button type="button" id="confirm-arch" class="min-h-[40px] px-4 rounded-lg bg-error text-on-error font-bold">Archive</button>
      </div>
    </div>
  </div>

  <script>
    (function () {
      const sb = document.getElementById('admin-sidebar');
      document.getElementById('sidebar-toggle').addEventListener('click', () => sb.classList.toggle('is-collapsed'));

      function showView(v) {
        document.querySelectorAll('.pv-btn').forEach((b) => {
          const act = b.dataset.pview === v;
          b.classList.toggle('bg-navy', act);
          b.classList.toggle('text-on-navy', act);
          b.classList.toggle('bg-surface', !act);
          b.classList.toggle('text-navy', !act);
        });
        document.querySelectorAll('.pv-panel').forEach((p) => p.classList.toggle('hidden', p.id !== 'pview-' + v));
      }
      document.querySelectorAll('.pv-btn').forEach((b) => b.addEventListener('click', () => showView(b.dataset.pview)));
      document.getElementById('open-add-prod').addEventListener('click', () => showView('form'));
      document.querySelectorAll('.go-edit-prod').forEach((b) => b.addEventListener('click', () => showView('form')));
      document.querySelectorAll('.go-detail-prod').forEach((b) => b.addEventListener('click', () => showView('detail')));

      function setState(s) {
        document.querySelectorAll('.ps-btn').forEach((b) => {
          const act = b.dataset.pstate === s;
          b.classList.toggle('bg-gold', act);
          b.classList.toggle('text-on-gold', act);
        });
        const isFullBox = ['loading', 'empty', 'denied', 'expired'].includes(s);
        document.getElementById('p-main').classList.toggle('hidden', isFullBox);
        document.getElementById('p-state-box').classList.toggle('hidden', !isFullBox);
        ['loading', 'empty', 'denied', 'expired'].forEach((id) => document.getElementById('ps-' + id).classList.toggle('hidden', s !== id));
        document.getElementById('ps-success').classList.toggle('hidden', s !== 'success');
        document.getElementById('ps-error').classList.toggle('hidden', s !== 'error');
      }
      document.querySelectorAll('.ps-btn').forEach((b) => b.addEventListener('click', () => setState(b.dataset.pstate)));
      document.querySelectorAll('.p-reset-state').forEach((b) => b.addEventListener('click', () => setState('normal')));
      document.getElementById('save-prod-btn').addEventListener('click', () => setState('success'));

      const archDlg = document.getElementById('archive-dialog');
      document.getElementById('open-archive-dlg').addEventListener('click', () => archDlg.classList.remove('hidden'));
      document.querySelectorAll('.open-arch').forEach((b) => b.addEventListener('click', () => archDlg.classList.remove('hidden')));
      document.getElementById('close-arch').addEventListener('click', () => archDlg.classList.add('hidden'));
      document.getElementById('confirm-arch').addEventListener('click', () => archDlg.classList.add('hidden'));
      document.getElementById('arch-backdrop').addEventListener('click', () => archDlg.classList.add('hidden'));
    })();
  </script>


</body></html>