<?php $pageTitle = 'Payment Reconciliation — RR Enterprises Admin'; ?>
<?php include __DIR__ . '/../includes/admin/head-desktop-2.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[1024px] antialiased" data-stitch-vh="min-h-[1024px]===min-h-screen">
  <div class="min-h-[1024px] flex overflow-x-hidden" data-stitch-vh="min-h-[1024px]===min-h-screen">

    <!-- SIDEBAR -->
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
          <p class="sb-group-hdr px-2.5 mb-1 text-[10px] font-bold tracking-wider uppercase text-on-navy/50">Sales &amp; Finance</p>
          <a href="../admin-orders-desktop/AdminOrdersDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">shopping_bag</span><span class="sb-text">Orders</span></a>
          <a href="../admin-payments-desktop/AdminPaymentsDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">payments</span><span class="sb-text">Payments</span></a>
          <a href="reconciliation.php" class="sb-item flex items-center gap-3 px-3 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold font-title font-bold"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">account_balance</span><span class="sb-text">Reconciliation</span></a>
          <a href="../admin-returns-desktop/AdminReturnsDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">assignment_return</span><span class="sb-text">Returns &amp; Exchanges</span></a>
          <a href="../admin-invoices-desktop/AdminInvoicesDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">receipt_long</span><span class="sb-text">Invoices (GST)</span></a>
        </div>
        <div>
          <p class="sb-group-hdr px-2.5 mb-1 text-[10px] font-bold tracking-wider uppercase text-on-navy/50">Operations &amp; CRM</p>
          <a href="../admin-shipping-desktop/AdminShippingDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">local_shipping</span><span class="sb-text">Shipping</span></a>
          <a href="../admin-delivery-staff-desktop/AdminDeliveryStaffDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">badge</span><span class="sb-text">Delivery Staff</span></a>
          <a href="../admin-customers-desktop/AdminCustomersDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">group</span><span class="sb-text">Customers</span></a>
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
            <span class="font-semibold text-navy" aria-current="page">Payment Reconciliation</span>
          </nav>
          <span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark text-[11px] font-bold">Demo data</span>
        </div>

        <div class="flex items-center gap-2 shrink-0">
          <button type="button" id="r-import-btn" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold text-xs font-bold inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-[17px]" aria-hidden="true">sync</span>Sync Razorpay Settlements</button>
          <span class="w-9 h-9 rounded-full bg-navy text-gold font-title text-xs font-bold flex items-center justify-center">RS</span>
        </div>
      </header>

      <!-- VIEW & STATE SWITCHER -->
      <div class="bg-surface-card border-b border-outline-variant px-6 py-2.5 flex flex-wrap items-center justify-between gap-3 text-xs">
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">View:</span>
          <button type="button" data-rview="settlements" class="rv-btn min-h-8 px-3 rounded-lg bg-navy text-on-navy font-semibold">Razorpay Settlements</button>
          <button type="button" data-rview="cod" class="rv-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">COD Collections &amp; Cash</button>
          <button type="button" data-rview="discrepancy" class="rv-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Discrepancy Review (2)</button>
        </div>
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">State:</span>
          <button type="button" data-rstate="normal" class="rs-btn min-h-8 px-2.5 rounded-lg bg-gold text-on-gold font-bold">Active</button>
          <button type="button" data-rstate="loading" class="rs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Loading</button>
          <button type="button" data-rstate="empty" class="rs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Empty</button>
          <button type="button" data-rstate="success" class="rs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Success</button>
          <button type="button" data-rstate="error" class="rs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Error</button>
          <button type="button" data-rstate="denied" class="rs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Access Denied</button>
          <button type="button" data-rstate="expired" class="rs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Session Expired</button>
        </div>
      </div>

      <!-- STATE BOX -->
      <section id="r-state-box" class="hidden p-6">
        <div id="rs-loading" class="hidden h-64 bg-surface-card border border-outline-variant rounded-xl animate-pulse"></div>
        <div id="rs-empty" class="hidden bg-surface-card border border-outline-variant rounded-xl p-10 text-center flex flex-col items-center gap-2">
          <span class="material-symbols-outlined text-on-surface-variant text-[36px]" aria-hidden="true">account_balance</span>
          <h2 class="font-headline text-base font-bold text-navy">No Unmatched Settlements</h2>
          <button type="button" class="r-reset min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold text-xs">Show All Batches</button>
        </div>
        <div id="rs-success" class="hidden bg-success-soft border border-success/30 rounded-xl p-4 flex items-center justify-between text-xs text-success">
          <span class="font-semibold">Discrepancy marked resolved &amp; settlement batch reconciled.</span>
          <button type="button" class="r-reset underline font-bold">Dismiss</button>
        </div>
        <div id="rs-error" class="hidden bg-error-soft border border-error/30 rounded-xl p-4 flex items-center justify-between text-xs text-error-dark">
          <span class="font-semibold">Settlement fetch failed. Check Razorpay API connectivity.</span>
          <button type="button" class="r-reset underline font-bold">Retry</button>
        </div>
        <div id="rs-denied" class="hidden bg-surface-card border border-error/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-1">Access Denied</strong>Finance Admin role required for reconciliation.</div>
        <div id="rs-expired" class="hidden bg-surface-card border border-warning/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-2">Session Expired</strong><a href="../admin-login-desktop/AdminLoginDesktop.html" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold inline-flex items-center">Sign In Again</a></div>
      </section>

      <main id="r-main" class="p-6 flex flex-col gap-5">
        <!-- EXPECTED VS ACTUAL CARDS -->
        <section class="grid grid-cols-4 gap-4">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm">
            <span class="text-xs text-on-surface-variant">Expected Receivable (Dec)</span>
            <strong class="block font-headline text-2xl font-bold text-navy mt-1">₹8,42,600</strong>
            <span class="text-[11px] text-on-surface-variant">Online + COD Orders</span>
          </div>
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm">
            <span class="text-xs text-on-surface-variant">Actual Settled (Bank)</span>
            <strong class="block font-headline text-2xl font-bold text-success mt-1">₹8,04,120</strong>
            <span class="text-[11px] text-success font-semibold">95.4% Matched</span>
          </div>
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm">
            <span class="text-xs text-on-surface-variant">Gateway Fees &amp; GST</span>
            <strong class="block font-headline text-2xl font-bold text-navy mt-1">₹16,840</strong>
            <span class="text-[11px] text-on-surface-variant">2.0% avg MDR + 18% GST</span>
          </div>
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm">
            <span class="text-xs text-on-surface-variant">COD Outstanding / Variance</span>
            <strong class="block font-headline text-2xl font-bold text-error-dark mt-1">₹21,640</strong>
            <span class="text-[11px] text-error-dark font-semibold">2 Unmatched Batches</span>
          </div>
        </section>

        <!-- SETTLEMENTS TABLE -->
        <section id="rview-settlements" class="rv-panel bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm">
          <div class="px-5 py-3.5 border-b border-outline-variant flex items-center justify-between">
            <h2 class="font-headline text-sm font-bold text-navy">Razorpay Settlement Batches</h2>
            <button type="button" class="min-h-9 px-3 rounded-lg border border-navy text-navy text-xs font-semibold">Export Reconciliation Report</button>
          </div>
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
              <thead>
                <tr class="bg-navy text-on-navy">
                  <th class="bg-navy px-4 py-3 font-semibold">Settlement ID</th>
                  <th class="bg-navy px-4 py-3 font-semibold">UTR Number</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Expected</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Fees + Tax</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Net Settled</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Match Status</th>
                  <th class="bg-navy px-4 py-3 font-semibold text-right">Action</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline-variant">
                <tr class="hover:bg-surface/70">
                  <td class="px-4 py-3 font-mono font-bold text-navy">setl_Q9m2P1x</td>
                  <td class="px-4 py-3 font-mono text-on-surface-variant">HDFCR5202512060012</td>
                  <td class="px-4 py-3">₹1,92,400</td>
                  <td class="px-4 py-3">₹4,540</td>
                  <td class="px-4 py-3 font-bold text-navy">₹1,87,860</td>
                  <td class="px-4 py-3"><span class="px-2.5 py-1 rounded-full bg-success-soft text-success font-semibold">Matched (64 orders)</span></td>
                  <td class="px-4 py-3 text-right"><button type="button" class="text-info-dark underline font-semibold">View Batch</button></td>
                </tr>
                <tr class="hover:bg-surface/70">
                  <td class="px-4 py-3 font-mono font-bold text-navy">setl_Q9k8L4z</td>
                  <td class="px-4 py-3 font-mono text-on-surface-variant">HDFCR5202512050089</td>
                  <td class="px-4 py-3">₹1,45,000</td>
                  <td class="px-4 py-3">₹3,422</td>
                  <td class="px-4 py-3 font-bold text-error-dark">₹1,40,128</td>
                  <td class="px-4 py-3"><span class="px-2.5 py-1 rounded-full bg-error-soft text-error-dark font-semibold">Mismatch (-₹1,450)</span></td>
                  <td class="px-4 py-3 text-right"><button type="button" class="r-go-disc text-error-dark underline font-semibold">Resolve</button></td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>

        <!-- COD COLLECTIONS -->
        <section id="rview-cod" class="rv-panel hidden bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm">
          <div class="px-5 py-3.5 border-b border-outline-variant flex items-center justify-between">
            <h2 class="font-headline text-sm font-bold text-navy">COD Staff Cash Collected vs. Deposited</h2>
          </div>
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
              <thead>
                <tr class="bg-navy text-on-navy">
                  <th class="bg-navy px-4 py-3 font-semibold">Delivery Staff</th>
                  <th class="bg-navy px-4 py-3 font-semibold">COD Collected</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Deposited to Bank</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Outstanding</th>
                  <th class="bg-navy px-4 py-3 font-semibold text-right">Action</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline-variant">
                <tr>
                  <td class="px-4 py-3 font-bold text-navy">Amit Kumar (Mumbai South)</td>
                  <td class="px-4 py-3">₹18,450</td>
                  <td class="px-4 py-3 text-success font-semibold">₹18,450</td>
                  <td class="px-4 py-3 font-bold">₹0</td>
                  <td class="px-4 py-3 text-right"><span class="text-success font-semibold">Cleared</span></td>
                </tr>
                <tr>
                  <td class="px-4 py-3 font-bold text-navy">Suresh Yadav (Colaba / Dockyard)</td>
                  <td class="px-4 py-3">₹12,800</td>
                  <td class="px-4 py-3">₹8,000</td>
                  <td class="px-4 py-3 font-bold text-warning">₹4,800</td>
                  <td class="px-4 py-3 text-right"><button type="button" class="r-mark-ok text-info-dark underline font-semibold">Record Deposit</button></td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>

        <!-- DISCREPANCY REVIEW -->
        <section id="rview-discrepancy" class="rv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-5 flex flex-col gap-4 text-xs">
          <div class="flex items-center justify-between border-b border-outline-variant pb-3">
            <div>
              <h2 class="font-headline text-base font-bold text-navy">Discrepancy #DISC-104 • setl_Q9k8L4z</h2>
              <p class="text-on-surface-variant">Variance of <strong class="text-error-dark">-₹1,450.00</strong> due to auto-deducted refund rfnd_Q8r5N8v (#RR-8483)</p>
            </div>
            <span class="px-3 py-1 rounded-full bg-warning-soft text-warning font-bold">Pending Manual Review</span>
          </div>
          <div>
            <label class="block font-semibold text-navy mb-1">Reconciliation Note</label>
            <textarea rows="2" class="w-full rounded-lg border border-outline-variant p-3" placeholder="e.g., Matched against refund rfnd_Q8r5N8v in Batch setl_Q9k8L4z."></textarea>
          </div>
          <div class="flex justify-end gap-2">
            <button type="button" class="r-mark-ok min-h-[44px] px-5 rounded-lg bg-gold text-on-gold font-bold">Approve &amp; Mark Matched</button>
          </div>
        </section>
      </main>
    </div>
  </div>

  <script>
    (function () {
      const sb = document.getElementById('admin-sidebar');
      document.getElementById('sidebar-toggle').addEventListener('click', () => sb.classList.toggle('is-collapsed'));
      const views = document.querySelectorAll('.rv-panel');
      const btns = document.querySelectorAll('.rv-btn');
      function showView(v) {
        views.forEach(p => p.classList.toggle('hidden', p.id !== 'rview-' + v));
        btns.forEach(b => {
          const on = b.dataset.rview === v;
          b.classList.toggle('bg-navy', on); b.classList.toggle('text-on-navy', on);
          b.classList.toggle('bg-surface', !on); b.classList.toggle('text-navy', !on);
        });
      }
      btns.forEach(b => b.addEventListener('click', () => showView(b.dataset.rview)));
      document.querySelectorAll('.r-go-disc').forEach(b => b.addEventListener('click', () => showView('discrepancy')));

      const main = document.getElementById('r-main');
      const box = document.getElementById('r-state-box');
      const sBtns = document.querySelectorAll('.rs-btn');
      function setState(st) {
        sBtns.forEach(b => {
          const on = b.dataset.rstate === st;
          b.classList.toggle('bg-gold', on); b.classList.toggle('text-on-gold', on);
          b.classList.toggle('bg-surface', !on); b.classList.toggle('text-navy', !on);
        });
        ['loading','empty','success','error','denied','expired'].forEach(k => document.getElementById('rs-' + k).classList.add('hidden'));
        if (st === 'normal') { box.classList.add('hidden'); main.classList.remove('hidden'); }
        else {
          box.classList.remove('hidden');
          document.getElementById('rs-' + st).classList.remove('hidden');
          main.classList.toggle('hidden', st !== 'success' && st !== 'error');
        }
      }
      sBtns.forEach(b => b.addEventListener('click', () => setState(b.dataset.rstate)));
      document.querySelectorAll('.r-reset').forEach(b => b.addEventListener('click', () => setState('normal')));
      document.querySelectorAll('.r-mark-ok').forEach(b => b.addEventListener('click', () => setState('success')));
      document.getElementById('r-import-btn').addEventListener('click', () => setState('success'));
    })();
  </script>


</body></html>