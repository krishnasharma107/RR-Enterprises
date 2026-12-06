<?php $pageTitle = 'Payments — RR Enterprises Admin'; ?>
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
        </div>
        <div>
          <p class="sb-group-hdr px-2.5 mb-1 text-[10px] font-bold tracking-wider uppercase text-on-navy/50">Catalogue</p>
          <a href="../admin-products-desktop/AdminProductsDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">inventory_2</span><span class="sb-text">Products</span></a>
          <a href="../admin-categories-desktop/AdminCategoriesDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">category</span><span class="sb-text">Categories</span></a>
          <a href="../admin-inventory-desktop/AdminInventoryDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">warehouse</span><span class="sb-text">Inventory</span></a>
        </div>
        <div>
          <p class="sb-group-hdr px-2.5 mb-1 text-[10px] font-bold tracking-wider uppercase text-on-navy/50">Sales &amp; Finance</p>
          <a href="../admin-orders-desktop/AdminOrdersDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">shopping_bag</span><span class="sb-text">Orders</span></a>
          <a href="payments.php" class="sb-item flex items-center gap-3 px-3 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold font-title font-bold"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">payments</span><span class="sb-text">Payments</span></a>
          <a href="../admin-reconciliation-desktop/AdminReconciliationDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">account_balance</span><span class="sb-text">Reconciliation</span></a>
          <a href="../admin-returns-desktop/AdminReturnsDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">assignment_return</span><span class="sb-text">Returns &amp; Exchanges</span></a>
          <a href="../admin-invoices-desktop/AdminInvoicesDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">receipt_long</span><span class="sb-text">Invoices (GST)</span></a>
        </div>
        <div>
          <p class="sb-group-hdr px-2.5 mb-1 text-[10px] font-bold tracking-wider uppercase text-on-navy/50">Operations &amp; CRM</p>
          <a href="../admin-shipping-desktop/AdminShippingDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">local_shipping</span><span class="sb-text">Shipping</span></a>
          <a href="../admin-delivery-staff-desktop/AdminDeliveryStaffDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">badge</span><span class="sb-text">Delivery Staff</span></a>
          <a href="../admin-customers-desktop/AdminCustomersDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">group</span><span class="sb-text">Customers</span></a>
          <a href="../admin-bulk-enquiries-desktop/AdminBulkEnquiriesDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">business_center</span><span class="sb-text">Bulk Enquiries</span></a>
          <a href="../admin-coupons-offers-desktop/AdminCouponsOffersDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">sell</span><span class="sb-text">Coupons &amp; Offers</span></a>
        </div>
      </nav>

      <div class="p-3 border-t border-on-navy/10 flex flex-col gap-1 text-xs">
        <a href="../homepage-desktop/HomepageDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px] text-gold" aria-hidden="true">storefront</span><span class="sb-text">View Store</span></a>
        <a href="../admin-login-desktop/AdminLoginDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg bg-error text-on-error font-semibold"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">logout</span><span class="sb-text">Logout</span></a>
      </div>
    </aside>

    <!-- WORKSPACE -->
    <div class="flex-1 flex flex-col min-w-0">

      <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant px-6 py-3 flex items-center justify-between gap-4 shadow-sm">
        <div class="flex items-center gap-3">
          <button type="button" id="sidebar-toggle" aria-label="Toggle sidebar" class="w-11 h-11 rounded-lg border border-outline-variant hover:bg-surface inline-flex items-center justify-center text-navy"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">menu_open</span></button>
          <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs text-on-surface-variant">
            <a href="../admin-dashboard-desktop/AdminDashboardDesktop.html" class="hover:text-navy">Admin</a>
            <span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span>
            <span class="font-semibold text-navy" aria-current="page">Payments</span>
          </nav>
          <span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark text-[11px] font-bold">Demo data</span>
        </div>

        <div class="flex-1 max-w-md">
          <div class="flex items-center bg-surface border border-outline-variant rounded-lg px-3 min-h-[44px]">
            <span class="material-symbols-outlined text-on-surface-variant text-[19px] mr-2" aria-hidden="true">search</span>
            <input type="search" aria-label="Search payments" placeholder="Search Order ID, Razorpay ID (pay_...), UTR..." class="w-full border-0 bg-transparent text-xs text-on-surface placeholder:text-on-surface-variant focus:ring-0 p-1">
          </div>
        </div>

        <div class="flex items-center gap-2 shrink-0">
          <a href="../admin-reconciliation-desktop/AdminReconciliationDesktop.html" class="min-h-[44px] px-3 rounded-lg border border-outline-variant text-navy text-xs font-semibold inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-[17px]" aria-hidden="true">account_balance</span>Reconciliation</a>
          <span class="w-9 h-9 rounded-full bg-navy text-gold font-title text-xs font-bold flex items-center justify-center">RS</span>
        </div>
      </header>

      <!-- VIEW & STATE SWITCHER -->
      <div class="bg-surface-card border-b border-outline-variant px-6 py-2.5 flex flex-wrap items-center justify-between gap-3 text-xs">
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">View:</span>
          <button type="button" data-pview="list" class="pv-btn min-h-8 px-3 rounded-lg bg-navy text-on-navy font-semibold">Transactions List</button>
          <button type="button" data-pview="detail" class="pv-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Payment Detail (pay_Q8x9L2m)</button>
          <button type="button" data-pview="refund" class="pv-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Initiate Refund</button>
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

      <!-- FEEDBACK / STATE BOX -->
      <section id="p-state-box" class="hidden p-6">
        <div id="ps-loading" class="hidden h-64 bg-surface-card border border-outline-variant rounded-xl animate-pulse"></div>
        <div id="ps-empty" class="hidden bg-surface-card border border-outline-variant rounded-xl p-10 text-center flex flex-col items-center gap-2">
          <span class="material-symbols-outlined text-on-surface-variant text-[36px]" aria-hidden="true">payments</span>
          <h2 class="font-headline text-base font-bold text-navy">No Payment Transactions Found</h2>
          <p class="text-xs text-on-surface-variant">Adjust your date range or gateway filter to view transactions.</p>
          <button type="button" class="p-reset min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold text-xs">Reset Filters</button>
        </div>
        <div id="ps-success" class="hidden bg-success-soft border border-success/30 rounded-xl p-4 flex items-center justify-between text-xs text-success">
          <span class="font-semibold flex items-center gap-2"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">check_circle</span>Razorpay signature verified &amp; payment ledger updated.</span>
          <button type="button" class="p-reset underline font-bold">Dismiss</button>
        </div>
        <div id="ps-error" class="hidden bg-error-soft border border-error/30 rounded-xl p-4 flex items-center justify-between text-xs text-error-dark">
          <span class="font-semibold flex items-center gap-2"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">error</span>Razorpay webhook verification timed out. Retry signature check.</span>
          <button type="button" class="p-reset underline font-bold">Retry</button>
        </div>
        <div id="ps-denied" class="hidden bg-surface-card border border-error/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-1">Access Denied</strong>Your role does not permit viewing payment gateway records or issuing refunds.</div>
        <div id="ps-expired" class="hidden bg-surface-card border border-warning/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-2">Session Expired</strong><a href="../admin-login-desktop/AdminLoginDesktop.html" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold inline-flex items-center">Sign In Again</a></div>
      </section>

      <main id="p-main" class="p-6 flex flex-col gap-5">

        <!-- SECURITY BANNER & KPI SUMMARY -->
        <div class="bg-info-soft border border-info/30 rounded-xl px-4 py-2.5 flex items-center justify-between gap-4 text-xs text-info-dark">
          <span class="flex items-center gap-2 font-medium"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">verified_user</span>PCI-DSS Guard: Card numbers, CVV, and Razorpay API secret keys are never stored or displayed in this panel.</span>
          <span class="font-bold shrink-0">Gateway: Razorpay Live (Masked)</span>
        </div>

        <section class="grid grid-cols-4 gap-4">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm">
            <span class="text-xs text-on-surface-variant font-medium">Successful (Today)</span>
            <strong class="block font-headline text-2xl font-bold text-navy mt-1">₹1,48,920</strong>
            <span class="inline-flex items-center gap-1 mt-1 text-[11px] font-semibold text-success"><span class="material-symbols-outlined text-[14px]" aria-hidden="true">check_circle</span>112 transactions</span>
          </div>
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm">
            <span class="text-xs text-on-surface-variant font-medium">COD Pending Collection</span>
            <strong class="block font-headline text-2xl font-bold text-navy mt-1">₹34,650</strong>
            <span class="inline-flex items-center gap-1 mt-1 text-[11px] font-semibold text-warning"><span class="material-symbols-outlined text-[14px]" aria-hidden="true">schedule</span>18 active deliveries</span>
          </div>
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm">
            <span class="text-xs text-on-surface-variant font-medium">Failed / Dropped</span>
            <strong class="block font-headline text-2xl font-bold text-error-dark mt-1">₹8,420</strong>
            <span class="inline-flex items-center gap-1 mt-1 text-[11px] font-semibold text-error-dark"><span class="material-symbols-outlined text-[14px]" aria-hidden="true">cancel</span>6 attempts</span>
          </div>
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm">
            <span class="text-xs text-on-surface-variant font-medium">Refunds Processed</span>
            <strong class="block font-headline text-2xl font-bold text-navy mt-1">₹6,180</strong>
            <span class="inline-flex items-center gap-1 mt-1 text-[11px] font-semibold text-info-dark"><span class="material-symbols-outlined text-[14px]" aria-hidden="true">currency_rupee</span>4 refunds (7d)</span>
          </div>
        </section>

        <!-- LIST VIEW -->
        <section id="pview-list" class="pv-panel flex flex-col gap-4">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2 text-xs">
              <button type="button" class="min-h-9 px-3 rounded-lg bg-navy text-on-navy font-semibold">All (284)</button>
              <button type="button" class="min-h-9 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Online (Razorpay)</button>
              <button type="button" class="min-h-9 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">COD</button>
              <button type="button" class="min-h-9 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Pending</button>
              <button type="button" class="min-h-9 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Failed</button>
              <button type="button" class="min-h-9 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Refunded</button>
            </div>
            <div class="flex items-center gap-2 text-xs">
              <select aria-label="Date range" class="min-h-[44px] rounded-lg border border-outline-variant bg-surface text-xs px-3 text-navy font-medium">
                <option>Last 7 Days</option>
                <option>Today</option>
                <option>This Month</option>
              </select>
              <button type="button" class="min-h-[44px] px-4 rounded-lg border border-navy text-navy font-semibold inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-[17px]" aria-hidden="true">download</span>Export CSV</button>
            </div>
          </div>

          <div class="bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
              <table class="w-full text-left border-collapse text-xs">
                <thead>
                  <tr class="bg-navy text-on-navy">
                    <th class="bg-navy px-4 py-3 font-semibold">Order ID</th>
                    <th class="bg-navy px-4 py-3 font-semibold">Razorpay Order / Payment ID</th>
                    <th class="bg-navy px-4 py-3 font-semibold">Customer</th>
                    <th class="bg-navy px-4 py-3 font-semibold">Method</th>
                    <th class="bg-navy px-4 py-3 font-semibold">Amount</th>
                    <th class="bg-navy px-4 py-3 font-semibold">Status</th>
                    <th class="bg-navy px-4 py-3 font-semibold">Timestamp</th>
                    <th class="bg-navy px-4 py-3 font-semibold text-right">Actions</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                  <tr class="hover:bg-surface/70">
                    <td class="px-4 py-3 font-bold text-navy">#RR-8492</td>
                    <td class="px-4 py-3 font-mono text-[11px] text-on-surface-variant">order_P7a2K9 • pay_Q8x9L2m</td>
                    <td class="px-4 py-3">Cdr. Vikram Singh</td>
                    <td class="px-4 py-3">UPI (GPay)</td>
                    <td class="px-4 py-3 font-bold text-navy">₹2,450</td>
                    <td class="px-4 py-3"><span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-success-soft text-success font-semibold"><span class="material-symbols-outlined text-[13px]" aria-hidden="true">check_circle</span>Captured</span></td>
                    <td class="px-4 py-3 text-on-surface-variant">06 Dec, 11:42 AM</td>
                    <td class="px-4 py-3 text-right space-x-2">
                      <button type="button" class="p-go-detail text-info-dark font-semibold underline">Inspect</button>
                      <button type="button" class="p-go-refund text-navy font-semibold underline">Refund</button>
                    </td>
                  </tr>
                  <tr class="hover:bg-surface/70">
                    <td class="px-4 py-3 font-bold text-navy">#RR-8491</td>
                    <td class="px-4 py-3 font-mono text-[11px] text-on-surface-variant">COD-REF-8491</td>
                    <td class="px-4 py-3">Capt. R. Nair</td>
                    <td class="px-4 py-3">Cash on Delivery</td>
                    <td class="px-4 py-3 font-bold text-navy">₹1,890</td>
                    <td class="px-4 py-3"><span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-warning-soft text-warning font-semibold"><span class="material-symbols-outlined text-[13px]" aria-hidden="true">schedule</span>Pending COD</span></td>
                    <td class="px-4 py-3 text-on-surface-variant">06 Dec, 10:15 AM</td>
                    <td class="px-4 py-3 text-right space-x-2">
                      <button type="button" class="p-go-detail text-info-dark font-semibold underline">Inspect</button>
                      <button type="button" class="p-verify-btn text-success font-semibold underline">Mark Collected</button>
                    </td>
                  </tr>
                  <tr class="hover:bg-surface/70">
                    <td class="px-4 py-3 font-bold text-navy">#RR-8488</td>
                    <td class="px-4 py-3 font-mono text-[11px] text-on-surface-variant">order_P79xM1 • pay_Q8w1K4p</td>
                    <td class="px-4 py-3">Sub. Lt. A. Kulkarni</td>
                    <td class="px-4 py-3">NetBanking (SBI)</td>
                    <td class="px-4 py-3 font-bold text-navy">₹3,120</td>
                    <td class="px-4 py-3"><span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-error-soft text-error-dark font-semibold"><span class="material-symbols-outlined text-[13px]" aria-hidden="true">error</span>Failed</span></td>
                    <td class="px-4 py-3 text-on-surface-variant">05 Dec, 06:50 PM</td>
                    <td class="px-4 py-3 text-right space-x-2">
                      <button type="button" class="p-go-detail text-info-dark font-semibold underline">Inspect</button>
                      <button type="button" class="p-verify-btn text-navy font-semibold underline">Verify</button>
                    </td>
                  </tr>
                  <tr class="hover:bg-surface/70">
                    <td class="px-4 py-3 font-bold text-navy">#RR-8483</td>
                    <td class="px-4 py-3 font-mono text-[11px] text-on-surface-variant">order_P74tR0 • rfnd_Q8r5N8v</td>
                    <td class="px-4 py-3">Capt. M. Deshmukh</td>
                    <td class="px-4 py-3">UPI (PhonePe)</td>
                    <td class="px-4 py-3 font-bold text-navy">₹1,450</td>
                    <td class="px-4 py-3"><span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-info-soft text-info-dark font-semibold"><span class="material-symbols-outlined text-[13px]" aria-hidden="true">undo</span>Refunded</span></td>
                    <td class="px-4 py-3 text-on-surface-variant">05 Dec, 02:18 PM</td>
                    <td class="px-4 py-3 text-right space-x-2">
                      <button type="button" class="p-go-detail text-info-dark font-semibold underline">Inspect</button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </section>

        <!-- DETAIL VIEW -->
        <section id="pview-detail" class="pv-panel hidden grid grid-cols-12 gap-5">
          <div class="col-span-7 bg-surface-card border border-outline-variant rounded-xl p-5 flex flex-col gap-4">
            <div class="flex items-center justify-between border-b border-outline-variant pb-3">
              <div>
                <h2 class="font-headline text-base font-bold text-navy">Transaction pay_Q8x9L2m</h2>
                <p class="text-xs text-on-surface-variant">Order #RR-8492 • Cdr. Vikram Singh • UPI (GPay)</p>
              </div>
              <span class="px-3 py-1 rounded-full bg-success-soft text-success text-xs font-bold">Captured • Verified</span>
            </div>

            <div class="grid grid-cols-2 gap-3 text-xs">
              <div class="p-3 rounded-lg bg-surface border border-outline-variant">
                <span class="text-on-surface-variant block">Razorpay Order ID</span>
                <strong class="font-mono text-navy">order_P7a2K9z4W</strong>
              </div>
              <div class="p-3 rounded-lg bg-surface border border-outline-variant">
                <span class="text-on-surface-variant block">Razorpay Payment ID</span>
                <strong class="font-mono text-navy">pay_Q8x9L2m8R</strong>
              </div>
              <div class="p-3 rounded-lg bg-surface border border-outline-variant">
                <span class="text-on-surface-variant block">Gross Amount (Incl. GST)</span>
                <strong class="text-navy text-sm">₹2,450.00</strong>
              </div>
              <div class="p-3 rounded-lg bg-surface border border-outline-variant">
                <span class="text-on-surface-variant block">Gateway Fee + GST</span>
                <strong class="text-navy text-sm">₹57.82</strong>
              </div>
            </div>

            <div class="flex items-center gap-3 pt-2">
              <button type="button" id="p-verify-signature" class="min-h-[44px] px-4 rounded-lg bg-navy text-on-navy text-xs font-semibold">Re-verify Signature</button>
              <button type="button" class="p-go-refund min-h-[44px] px-4 rounded-lg bg-gold text-on-gold text-xs font-bold">Issue Refund</button>
            </div>
          </div>

          <div class="col-span-5 bg-surface-card border border-outline-variant rounded-xl p-5 flex flex-col gap-3 text-xs">
            <h3 class="font-headline text-sm font-bold text-navy">Payment Timeline</h3>
            <ol class="flex flex-col gap-3 border-l-2 border-gold pl-4 ml-2">
              <li><strong class="text-navy block">Webhook Signature Verified</strong><span class="text-on-surface-variant">06 Dec, 11:42:18 AM • HMAC-SHA256 OK</span></li>
              <li><strong class="text-navy block">Payment Captured (₹2,450)</strong><span class="text-on-surface-variant">06 Dec, 11:42:14 AM • Auto-capture</span></li>
              <li><strong class="text-navy block">Customer Authorized UPI</strong><span class="text-on-surface-variant">06 Dec, 11:41:55 AM • Masked VPA: vik***@okicici</span></li>
              <li><strong class="text-navy block">Razorpay Order Created</strong><span class="text-on-surface-variant">06 Dec, 11:40:40 AM</span></li>
            </ol>
          </div>
        </section>

        <!-- REFUND VIEW -->
        <section id="pview-refund" class="pv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-5 max-w-2xl flex flex-col gap-4">
          <h2 class="font-headline text-base font-bold text-navy">Initiate Razorpay Refund — #RR-8492</h2>
          <p class="text-xs text-on-surface-variant">Original Captured Amount: <strong class="text-navy">₹2,450.00</strong> • Refundable Balance: <strong class="text-success">₹2,450.00</strong></p>
          <div class="grid grid-cols-2 gap-4 text-xs">
            <div>
              <label class="block font-semibold text-navy mb-1">Refund Type</label>
              <select class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3">
                <option>Full Refund (₹2,450.00)</option>
                <option>Partial Refund</option>
              </select>
            </div>
            <div>
              <label class="block font-semibold text-navy mb-1">Refund Amount (₹)</label>
              <input type="number" value="2450" max="2450" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3">
            </div>
          </div>
          <div class="text-xs">
            <label class="block font-semibold text-navy mb-1">Internal Reason (Audit Log)</label>
            <textarea rows="3" placeholder="e.g., Size exchange unavailable — approved by Finance Admin" class="w-full rounded-lg border border-outline-variant p-3"></textarea>
          </div>
          <div class="flex justify-end gap-3">
            <button type="button" class="p-back-list min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy text-xs font-semibold">Cancel</button>
            <button type="button" id="p-open-confirm" class="min-h-[44px] px-5 rounded-lg bg-gold text-on-gold text-xs font-bold">Confirm &amp; Process Refund</button>
          </div>
        </section>
      </main>
    </div>
  </div>

  <!-- CONFIRMATION DIALOG -->
  <div id="p-confirm-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-navy/60 p-4" role="dialog" aria-modal="true" aria-label="Confirm Refund">
    <div class="bg-surface-card rounded-xl border border-outline-variant max-w-md w-full p-5 shadow-xl flex flex-col gap-3">
      <h3 class="font-headline text-base font-bold text-navy">Confirm Refund via Razorpay?</h3>
      <p class="text-xs text-on-surface-variant">This will immediately queue a refund of <strong>₹2,450.00</strong> for payment <span class="font-mono">pay_Q8x9L2m</span>. Duplicate refunds are blocked server-side.</p>
      <div class="flex justify-end gap-2 pt-2">
        <button type="button" id="p-modal-cancel" class="min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy text-xs font-semibold">Cancel</button>
        <button type="button" id="p-modal-confirm" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold text-xs font-bold">Yes, Issue Refund</button>
      </div>
    </div>
  </div>

  <script>
    (function () {
      const sb = document.getElementById('admin-sidebar');
      document.getElementById('sidebar-toggle').addEventListener('click', () => sb.classList.toggle('is-collapsed'));
      const views = document.querySelectorAll('.pv-panel');
      const vBtns = document.querySelectorAll('.pv-btn');
      function showView(v) {
        views.forEach(el => el.classList.toggle('hidden', el.id !== 'pview-' + v));
        vBtns.forEach(b => {
          const active = b.dataset.pview === v;
          b.classList.toggle('bg-navy', active); b.classList.toggle('text-on-navy', active);
          b.classList.toggle('bg-surface', !active); b.classList.toggle('text-navy', !active);
        });
      }
      vBtns.forEach(b => b.addEventListener('click', () => showView(b.dataset.pview)));
      document.querySelectorAll('.p-go-detail').forEach(b => b.addEventListener('click', () => showView('detail')));
      document.querySelectorAll('.p-go-refund').forEach(b => b.addEventListener('click', () => showView('refund')));
      document.querySelectorAll('.p-back-list').forEach(b => b.addEventListener('click', () => showView('list')));

      const main = document.getElementById('p-main');
      const box = document.getElementById('p-state-box');
      const sBtns = document.querySelectorAll('.ps-btn');
      function setState(st) {
        sBtns.forEach(b => {
          const on = b.dataset.pstate === st;
          b.classList.toggle('bg-gold', on); b.classList.toggle('text-on-gold', on);
          b.classList.toggle('bg-surface', !on); b.classList.toggle('text-navy', !on);
        });
        ['loading','empty','success','error','denied','expired'].forEach(k => document.getElementById('ps-' + k).classList.add('hidden'));
        if (st === 'normal') { box.classList.add('hidden'); main.classList.remove('hidden'); }
        else {
          box.classList.remove('hidden');
          document.getElementById('ps-' + st).classList.remove('hidden');
          main.classList.toggle('hidden', st !== 'success' && st !== 'error');
        }
      }
      sBtns.forEach(b => b.addEventListener('click', () => setState(b.dataset.pstate)));
      document.querySelectorAll('.p-reset').forEach(b => b.addEventListener('click', () => setState('normal')));

      const modal = document.getElementById('p-confirm-modal');
      document.getElementById('p-open-confirm').addEventListener('click', () => modal.classList.remove('hidden'));
      document.getElementById('p-modal-cancel').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('p-modal-confirm').addEventListener('click', () => { modal.classList.add('hidden'); setState('success'); showView('list'); });
      document.getElementById('p-verify-signature').addEventListener('click', () => setState('success'));
    })();
  </script>


</body></html>