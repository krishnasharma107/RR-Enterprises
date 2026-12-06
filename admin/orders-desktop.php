<?php $pageTitle = 'Orders Management — RR Enterprises Admin'; ?>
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
          <a href="../admin-dashboard-desktop/AdminDashboardDesktop.html#notifications-panel" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">notifications</span><span class="sb-text">Notification Center</span></a>
        </div>
        <div>
          <p class="sb-group-hdr px-2.5 mb-1 text-[10px] font-bold tracking-wider uppercase text-on-navy/50">Catalogue</p>
          <a href="../admin-products-desktop/AdminProductsDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">inventory_2</span><span class="sb-text">Products</span></a>
          <a href="categories.php" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">category</span><span class="sb-text">Categories</span></a>
          <a href="inventory.php" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">warehouse</span><span class="sb-text">Inventory</span></a>
        </div>
        <div>
          <p class="sb-group-hdr px-2.5 mb-1 text-[10px] font-bold tracking-wider uppercase text-on-navy/50">Sales</p>
          <a href="orders.php" class="sb-item flex items-center gap-3 px-3 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold font-title font-bold"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">shopping_bag</span><span class="sb-text">Orders</span></a>
          <a href="scanner.php" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">qr_code_scanner</span><span class="sb-text">QR &amp; Barcode Scanner</span></a>
          <a href="payments.php" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">payments</span><span class="sb-text">Payments</span></a>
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

      <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant px-6 py-3 flex items-center justify-between gap-4 shadow-sm">
        <div class="flex items-center gap-3">
          <button type="button" id="sidebar-toggle" aria-label="Toggle sidebar" class="w-11 h-11 rounded-lg border border-outline-variant hover:bg-surface inline-flex items-center justify-center text-navy"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">menu_open</span></button>
          <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs text-on-surface-variant">
            <a href="../admin-dashboard-desktop/AdminDashboardDesktop.html" class="hover:text-navy">Admin</a>
            <span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span>
            <span class="font-semibold text-navy" aria-current="page">Orders</span>
          </nav>
          <span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark text-[11px] font-bold">Demo data</span>
        </div>

        <div class="flex-1 max-w-md">
          <div class="flex items-center bg-surface border border-outline-variant rounded-lg px-3 min-h-[44px]">
            <span class="material-symbols-outlined text-on-surface-variant text-[19px] mr-2" aria-hidden="true">search</span>
            <input type="search" aria-label="Search orders" placeholder="Search Order ID, customer, AWB, Razorpay ID..." class="w-full border-0 bg-transparent text-xs text-on-surface placeholder:text-on-surface-variant focus:ring-0 p-1">
          </div>
        </div>

        <div class="flex items-center gap-2 shrink-0">
          <a href="../admin-dashboard-desktop/AdminDashboardDesktop.html" class="min-h-[44px] px-3 rounded-lg border border-outline-variant text-navy text-xs font-semibold inline-flex items-center">Dashboard</a>
          <span class="w-9 h-9 rounded-full bg-navy text-gold font-title text-xs font-bold flex items-center justify-center">RS</span>
        </div>
      </header>

      <!-- VIEW & STATE SWITCHER -->
      <div class="bg-surface-card border-b border-outline-variant px-6 py-2.5 flex flex-wrap items-center justify-between gap-3 text-xs">
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">View:</span>
          <button type="button" data-oview="list" class="ov-btn min-h-8 px-3 rounded-lg bg-navy text-on-navy font-semibold">Orders List</button>
          <button type="button" data-oview="detail" class="ov-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Order Detail (#RR-8492)</button>
          <button type="button" data-oview="manual" class="ov-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Create Manual Order</button>
        </div>
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">State:</span>
          <button type="button" data-ostate="normal" class="os-btn min-h-8 px-2.5 rounded-lg bg-gold text-on-gold font-bold">Active</button>
          <button type="button" data-ostate="loading" class="os-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Loading</button>
          <button type="button" data-ostate="empty" class="os-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Empty</button>
          <button type="button" data-ostate="success" class="os-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Success</button>
          <button type="button" data-ostate="error" class="os-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Error</button>
          <button type="button" data-ostate="denied" class="os-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Access Denied</button>
          <button type="button" data-ostate="expired" class="os-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Session Expired</button>
        </div>
      </div>

      <!-- STATE BOX -->
      <section id="o-state-box" class="hidden p-6">
        <div id="os-loading" class="hidden h-64 bg-surface-card border border-outline-variant rounded-xl animate-pulse"></div>
        <div id="os-empty" class="hidden bg-surface-card border border-outline-variant rounded-xl p-10 text-center flex flex-col items-center gap-2">
          <span class="material-symbols-outlined text-on-surface-variant text-[36px]" aria-hidden="true">shopping_bag</span>
          <h2 class="font-headline text-base font-bold text-navy">No Orders Match Your Filters</h2>
          <button type="button" class="o-reset min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold text-xs">Show All Orders</button>
        </div>
        <div id="os-denied" class="hidden bg-surface-card border border-error/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-1">Access Denied</strong>Your role does not allow viewing financial order details.</div>
        <div id="os-expired" class="hidden bg-surface-card border border-warning/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-2">Session Expired</strong><a href="../admin-login-desktop/AdminLoginDesktop.html" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold inline-flex items-center">Sign In Again</a></div>
      </section>

      <main id="o-main" class="p-6 flex flex-col gap-5">
        <div id="os-success" class="hidden p-3 rounded-xl bg-success-soft text-success text-xs font-semibold">Order status updated and customer notification queued.</div>
        <div id="os-error" class="hidden p-3 rounded-xl bg-error-soft text-error-dark text-xs font-semibold">Invalid status transition: Cannot move Delivered order back to Pending.</div>

        <!-- VIEW 1: ORDERS LIST -->
        <section id="oview-list" class="ov-panel flex flex-col gap-4">
          <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
              <h1 class="font-headline text-2xl font-bold text-navy">Orders Management</h1>
              <p class="text-xs text-on-surface-variant">Orders are preserved permanently (no plain delete) • Showing 1–10 of 342</p>
            </div>
            <div class="flex gap-2 text-xs">
              <button type="button" class="min-h-[44px] px-3.5 rounded-lg border border-outline-variant bg-surface-card text-navy font-semibold">Export CSV</button>
              <button type="button" id="open-manual-order" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-title font-bold">+ Create Manual Order</button>
            </div>
          </div>

          <!-- 8 Status Tabs -->
          <div class="flex flex-wrap gap-1.5 text-xs">
            <button type="button" class="min-h-9 px-3 rounded-lg bg-navy text-on-navy font-bold">All (342)</button>
            <button type="button" class="min-h-9 px-3 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold">Pending (14)</button>
            <button type="button" class="min-h-9 px-3 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold">Processing (10)</button>
            <button type="button" class="min-h-9 px-3 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold">Packed (16)</button>
            <button type="button" class="min-h-9 px-3 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold">Shipped (40)</button>
            <button type="button" class="min-h-9 px-3 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold">Out for Delivery (18)</button>
            <button type="button" class="min-h-9 px-3 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold">Delivered (234)</button>
            <button type="button" class="min-h-9 px-3 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold">Cancelled (10)</button>
          </div>

          <!-- Orders Table -->
          <div class="bg-surface-card border border-outline-variant rounded-xl overflow-x-auto shadow-sm">
            <table class="w-full text-left text-xs">
              <thead class="bg-navy text-on-navy sticky top-0">
                <tr class="bg-navy text-on-navy">
                  <th class="px-3 py-3 w-8 bg-navy"><input type="checkbox" aria-label="Select all orders" class="rounded"></th>
                  <th class="px-3 py-3 bg-navy">Order ID</th>
                  <th class="px-3 py-3 bg-navy">Customer</th>
                  <th class="px-3 py-3 bg-navy">Date</th>
                  <th class="px-3 py-3 bg-navy">Items</th>
                  <th class="px-3 py-3 bg-navy">Amount</th>
                  <th class="px-3 py-3 bg-navy">Payment</th>
                  <th class="px-3 py-3 bg-navy">Order Status</th>
                  <th class="px-3 py-3 bg-navy">Delivery Staff</th>
                  <th class="px-3 py-3 bg-navy">Actions</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline-variant">
                <tr>
                  <td class="px-3 py-3"><input type="checkbox" aria-label="Select order 8492" class="rounded"></td>
                  <td class="px-3 py-3 font-bold text-navy">#RR-8492</td>
                  <td class="px-3 py-3">Cdr. Vikram Singh</td>
                  <td class="px-3 py-3">06 Dec 2026</td>
                  <td class="px-3 py-3">3 items</td>
                  <td class="px-3 py-3 font-bold text-navy">₹2,450</td>
                  <td class="px-3 py-3"><span class="px-2 py-0.5 rounded bg-success-soft text-success font-semibold">UPI Paid</span></td>
                  <td class="px-3 py-3"><span class="px-2 py-0.5 rounded bg-info-soft text-info-dark font-semibold">Out for Delivery</span></td>
                  <td class="px-3 py-3">Amit Kumar</td>
                  <td class="px-3 py-3 text-info-dark font-semibold space-x-2"><button type="button" class="go-order-detail underline">View</button><button type="button" class="underline">Invoice</button><button type="button" class="underline">QR Label</button></td>
                </tr>
                <tr class="bg-surface/50">
                  <td class="px-3 py-3"><input type="checkbox" aria-label="Select order 8491" class="rounded"></td>
                  <td class="px-3 py-3 font-bold text-navy">#RR-8491</td>
                  <td class="px-3 py-3">Capt. R. Nair</td>
                  <td class="px-3 py-3">06 Dec 2026</td>
                  <td class="px-3 py-3">2 items</td>
                  <td class="px-3 py-3 font-bold text-navy">₹1,890</td>
                  <td class="px-3 py-3"><span class="px-2 py-0.5 rounded bg-warning-soft text-warning font-semibold">COD Pending</span></td>
                  <td class="px-3 py-3"><span class="px-2 py-0.5 rounded bg-gold-soft text-gold-dark font-semibold">Packed</span></td>
                  <td class="px-3 py-3">Suresh Yadav</td>
                  <td class="px-3 py-3 text-info-dark font-semibold space-x-2"><button type="button" class="go-order-detail underline">View</button><button type="button" class="underline">Assign</button><button type="button" class="underline">QR Label</button></td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>

        <!-- VIEW 2: ORDER DETAIL -->
        <section id="oview-detail" class="ov-panel hidden grid grid-cols-12 gap-5 text-xs">
          <div class="col-span-8 flex flex-col gap-4">
            <div class="bg-surface-card border border-outline-variant rounded-2xl p-5 shadow-sm flex flex-wrap items-center justify-between gap-3">
              <div>
                <span class="text-[11px] font-bold uppercase text-gold-dark">Order #RR-8492 • 06 Dec 2026</span>
                <h2 class="font-headline text-xl font-bold text-navy">Cdr. Vikram Singh</h2>
              </div>
              <div class="flex flex-wrap gap-2">
                <button type="button" class="min-h-[40px] px-3 rounded-lg bg-gold text-on-gold font-bold">Download GST Tax Invoice</button>
                <button type="button" class="min-h-[40px] px-3 rounded-lg border border-navy text-navy font-semibold">Print Packing Slip</button>
                <button type="button" class="min-h-[40px] px-3 rounded-lg border border-navy text-navy font-semibold">Print QR Shipping Label</button>
              </div>
            </div>

            <!-- Item Snapshots -->
            <div class="bg-surface-card border border-outline-variant rounded-2xl p-5 shadow-sm flex flex-col gap-3">
              <h3 class="font-headline text-sm font-bold text-navy">Order Items (Immutable Snapshot)</h3>
              <div class="divide-y divide-outline-variant">
                <div class="py-2.5 flex items-center justify-between">
                  <div><strong class="text-navy block">Commander Gold Lace Epaulettes</strong><span class="text-on-surface-variant">SKU: RR-EP-CDR • Size: Standard (12.5 cm) • Qty: 1</span></div>
                  <strong class="text-navy">₹1,240</strong>
                </div>
                <div class="py-2.5 flex items-center justify-between">
                  <div><strong class="text-navy block">Indian Navy Officer Peak Cap</strong><span class="text-on-surface-variant">SKU: RR-CAP-58 • Size: 58 (M) • Qty: 1</span></div>
                  <strong class="text-navy">₹1,210</strong>
                </div>
              </div>
            </div>
          </div>

          <!-- Status Transition & Actions -->
          <div class="col-span-4 flex flex-col gap-4">
            <div class="bg-surface-card border border-outline-variant rounded-2xl p-5 shadow-sm flex flex-col gap-3">
              <h3 class="font-headline text-sm font-bold text-navy">Valid Status Transition</h3>
              <select aria-label="Next valid status" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-navy">
                <option>Delivered (OTP Verified)</option>
                <option>Delivery Failed / Reschedule</option>
              </select>
              <select aria-label="Assign Delivery Staff" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-navy">
                <option>Amit Kumar (7 assigned)</option>
                <option>Suresh Yadav (6 assigned)</option>
              </select>
              <button type="button" id="update-order-btn" class="min-h-[44px] rounded-lg bg-navy text-on-navy font-bold">Update Order Status</button>
              <button type="button" id="open-cancel-dlg" class="min-h-[44px] rounded-lg border border-error text-error-dark font-bold">Cancel / Razorpay Refund</button>
            </div>
          </div>
        </section>

        <!-- VIEW 3: CREATE MANUAL ORDER -->
        <section id="oview-manual" class="ov-panel hidden bg-surface-card border border-outline-variant rounded-2xl p-6 shadow-sm flex flex-col gap-4 text-xs">
          <h2 class="font-headline text-lg font-bold text-navy">Create Manual Order</h2>
          <div class="grid grid-cols-3 gap-4">
            <input type="text" placeholder="Customer Name or Phone" aria-label="Customer" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm">
            <input type="text" placeholder="Add Product / SKU" aria-label="Product SKU" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm">
            <select aria-label="Payment Mode" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm"><option>Razorpay Link</option><option>COD</option><option>Bank Transfer (NEFT/UPI)</option></select>
          </div>
          <button type="button" class="self-start min-h-[44px] px-6 rounded-lg bg-gold text-on-gold font-bold">Create Order</button>
        </section>

      </main>
    </div>
  </div>

  <!-- CANCEL / REFUND CONFIRMATION DIALOG -->
  <div id="cancel-dialog" class="hidden fixed inset-0 z-50 flex items-center justify-center p-6" role="dialog" aria-modal="true" aria-label="Cancel and Refund Order">
    <div id="cancel-backdrop" class="fixed inset-0 bg-navy/60"></div>
    <div class="relative z-10 bg-surface-card border border-outline-variant rounded-2xl p-6 max-w-sm w-full shadow-2xl flex flex-col gap-3 text-xs">
      <h3 class="font-headline text-base font-bold text-navy">Cancel Order &amp; Initiate Razorpay Refund?</h3>
      <p class="text-on-surface-variant">Order #RR-8492 (₹2,450 UPI). Stock will be restocked and a GST credit note will be generated.</p>
      <div class="flex justify-end gap-2 pt-2">
        <button type="button" id="close-cancel" class="min-h-[40px] px-4 rounded-lg border border-outline-variant text-navy font-semibold">Keep Order</button>
        <button type="button" id="confirm-cancel" class="min-h-[40px] px-4 rounded-lg bg-error text-on-error font-bold">Confirm Cancel &amp; Refund</button>
      </div>
    </div>
  </div>

  <script>
    (function () {
      const sb = document.getElementById('admin-sidebar');
      document.getElementById('sidebar-toggle').addEventListener('click', () => sb.classList.toggle('is-collapsed'));
      function showView(v) {
        document.querySelectorAll('.ov-btn').forEach((b) => {
          const act = b.dataset.oview === v;
          b.classList.toggle('bg-navy', act);
          b.classList.toggle('text-on-navy', act);
          b.classList.toggle('bg-surface', !act);
          b.classList.toggle('text-navy', !act);
        });
        document.querySelectorAll('.ov-panel').forEach((p) => p.classList.toggle('hidden', p.id !== 'oview-' + v));
      }
      document.querySelectorAll('.ov-btn').forEach((b) => b.addEventListener('click', () => showView(b.dataset.oview)));
      document.getElementById('open-manual-order').addEventListener('click', () => showView('manual'));
      document.querySelectorAll('.go-order-detail').forEach((b) => b.addEventListener('click', () => showView('detail')));

      function setState(s) {
        document.querySelectorAll('.os-btn').forEach((b) => {
          const act = b.dataset.ostate === s;
          b.classList.toggle('bg-gold', act);
          b.classList.toggle('text-on-gold', act);
        });
        const isBox = ['loading', 'empty', 'denied', 'expired'].includes(s);
        document.getElementById('o-main').classList.toggle('hidden', isBox);
        document.getElementById('o-state-box').classList.toggle('hidden', !isBox);
        ['loading', 'empty', 'denied', 'expired'].forEach((id) => document.getElementById('os-' + id).classList.toggle('hidden', s !== id));
        document.getElementById('os-success').classList.toggle('hidden', s !== 'success');
        document.getElementById('os-error').classList.toggle('hidden', s !== 'error');
      }
      document.querySelectorAll('.os-btn').forEach((b) => b.addEventListener('click', () => setState(b.dataset.ostate)));
      document.querySelectorAll('.o-reset').forEach((b) => b.addEventListener('click', () => setState('normal')));
      document.getElementById('update-order-btn').addEventListener('click', () => setState('success'));

      const dlg = document.getElementById('cancel-dialog');
      document.getElementById('open-cancel-dlg').addEventListener('click', () => dlg.classList.remove('hidden'));
      document.getElementById('close-cancel').addEventListener('click', () => dlg.classList.add('hidden'));
      document.getElementById('confirm-cancel').addEventListener('click', () => dlg.classList.add('hidden'));
      document.getElementById('cancel-backdrop').addEventListener('click', () => dlg.classList.add('hidden'));
    })();
  </script>


</body></html>