<?php $pageTitle = 'Returns &amp; Exchanges — RR Enterprises Admin'; ?>
<?php include __DIR__ . '/../includes/admin/head-desktop-2.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[1024px] antialiased" data-stitch-vh="min-h-[1024px]===min-h-screen">
  <div class="min-h-[1024px] flex overflow-x-hidden" data-stitch-vh="min-h-[1024px]===min-h-screen">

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
          <a href="../admin-reconciliation-desktop/AdminReconciliationDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">account_balance</span><span class="sb-text">Reconciliation</span></a>
          <a href="returns.php" class="sb-item flex items-center gap-3 px-3 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold font-title font-bold"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">assignment_return</span><span class="sb-text">Returns &amp; Exchanges</span></a>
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

    <div class="flex-1 flex flex-col min-w-0">
      <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant px-6 py-3 flex items-center justify-between gap-4 shadow-sm">
        <div class="flex items-center gap-3">
          <button type="button" id="sidebar-toggle" aria-label="Toggle sidebar" class="w-11 h-11 rounded-lg border border-outline-variant hover:bg-surface inline-flex items-center justify-center text-navy"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">menu_open</span></button>
          <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs text-on-surface-variant">
            <a href="../admin-dashboard-desktop/AdminDashboardDesktop.html" class="hover:text-navy">Admin</a>
            <span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span>
            <span class="font-semibold text-navy" aria-current="page">Returns &amp; Exchanges</span>
          </nav>
          <span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark text-[11px] font-bold">Demo data</span>
        </div>

        <div class="flex items-center gap-3 text-xs">
          <div class="flex items-center gap-2 bg-surface border border-outline-variant rounded-lg px-3 py-1.5">
            <span class="text-on-surface-variant">Return Window:</span>
            <strong class="text-navy">7 Days</strong>
            <button type="button" data-rtview="settings" class="rtv-btn text-info-dark underline font-semibold ml-1">Edit</button>
          </div>
          <span class="w-9 h-9 rounded-full bg-navy text-gold font-title text-xs font-bold flex items-center justify-center">RS</span>
        </div>
      </header>

      <!-- VIEW & STATE SWITCHER -->
      <div class="bg-surface-card border-b border-outline-variant px-6 py-2.5 flex flex-wrap items-center justify-between gap-3 text-xs">
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">View:</span>
          <button type="button" data-rtview="list" class="rtv-btn min-h-8 px-3 rounded-lg bg-navy text-on-navy font-semibold">Requests Queue (14)</button>
          <button type="button" data-rtview="detail" class="rtv-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Request Detail (#RET-408)</button>
          <button type="button" data-rtview="settings" class="rtv-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Policy Settings</button>
        </div>
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">State:</span>
          <button type="button" data-rtstate="normal" class="rts-btn min-h-8 px-2.5 rounded-lg bg-gold text-on-gold font-bold">Active</button>
          <button type="button" data-rtstate="loading" class="rts-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Loading</button>
          <button type="button" data-rtstate="empty" class="rts-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Empty</button>
          <button type="button" data-rtstate="success" class="rts-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Success</button>
          <button type="button" data-rtstate="error" class="rts-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Error</button>
          <button type="button" data-rtstate="denied" class="rts-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Access Denied</button>
          <button type="button" data-rtstate="expired" class="rts-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Session Expired</button>
        </div>
      </div>

      <section id="rt-state-box" class="hidden p-6">
        <div id="rts-loading" class="hidden h-64 bg-surface-card border border-outline-variant rounded-xl animate-pulse"></div>
        <div id="rts-empty" class="hidden bg-surface-card border border-outline-variant rounded-xl p-10 text-center flex flex-col items-center gap-2">
          <span class="material-symbols-outlined text-on-surface-variant text-[36px]" aria-hidden="true">assignment_return</span>
          <h2 class="font-headline text-base font-bold text-navy">No Return Requests Pending</h2>
          <button type="button" class="rt-reset min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold text-xs">Show All Requests</button>
        </div>
        <div id="rts-success" class="hidden bg-success-soft border border-success/30 rounded-xl p-4 flex items-center justify-between text-xs text-success">
          <span class="font-semibold">Return inspection saved, stock restocked &amp; Razorpay refund queued.</span>
          <button type="button" class="rt-reset underline font-bold">Dismiss</button>
        </div>
        <div id="rts-error" class="hidden bg-error-soft border border-error/30 rounded-xl p-4 flex items-center justify-between text-xs text-error-dark">
          <span class="font-semibold">Refund blocked: Amount cannot exceed original captured item value.</span>
          <button type="button" class="rt-reset underline font-bold">Dismiss</button>
        </div>
        <div id="rts-denied" class="hidden bg-surface-card border border-error/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-1">Access Denied</strong>Returns approval permission is required.</div>
        <div id="rts-expired" class="hidden bg-surface-card border border-warning/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-2">Session Expired</strong><a href="../admin-login-desktop/AdminLoginDesktop.html" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold inline-flex items-center">Sign In Again</a></div>
      </section>

      <main id="rt-main" class="p-6 flex flex-col gap-5">
        <!-- LIST -->
        <section id="rtview-list" class="rtv-panel bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm">
          <div class="px-5 py-3.5 border-b border-outline-variant flex items-center justify-between">
            <div class="flex items-center gap-2 text-xs">
              <button type="button" class="min-h-8 px-3 rounded-lg bg-navy text-on-navy font-semibold">All (14)</button>
              <button type="button" class="min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Awaiting Approval (4)</button>
              <button type="button" class="min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Pickup Scheduled (5)</button>
              <button type="button" class="min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">QC &amp; Refund (5)</button>
            </div>
          </div>
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
              <thead>
                <tr class="bg-navy text-on-navy">
                  <th class="bg-navy px-4 py-3 font-semibold">RMA ID</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Order / Customer</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Type</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Item &amp; Reason</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Pickup Staff</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Status</th>
                  <th class="bg-navy px-4 py-3 font-semibold text-right">Action</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline-variant">
                <tr class="hover:bg-surface/70">
                  <td class="px-4 py-3 font-bold text-navy">#RET-408</td>
                  <td class="px-4 py-3">#RR-8471 • Lt. A. Verma</td>
                  <td class="px-4 py-3"><span class="inline-flex items-center whitespace-nowrap px-2 py-0.5 rounded bg-info-soft text-info-dark font-semibold">Size Exchange (UK 8 → UK 9)</span></td>
                  <td class="px-4 py-3">White Naval Deck Shoes • Too tight</td>
                  <td class="px-4 py-3 text-on-surface-variant">Unassigned</td>
                  <td class="px-4 py-3"><span class="inline-flex items-center whitespace-nowrap px-2.5 py-1 rounded-full bg-warning-soft text-warning font-semibold">Pending Approval</span></td>
                  <td class="px-4 py-3 text-right"><button type="button" class="rt-go-detail text-info-dark underline font-semibold">Review</button></td>
                </tr>
                <tr class="hover:bg-surface/70">
                  <td class="px-4 py-3 font-bold text-navy">#RET-405</td>
                  <td class="px-4 py-3">#RR-8459 • Capt. R. Menon</td>
                  <td class="px-4 py-3"><span class="inline-flex items-center whitespace-nowrap px-2 py-0.5 rounded bg-gold-soft text-gold-dark font-semibold">Return &amp; Refund (₹1,450)</span></td>
                  <td class="px-4 py-3">Gold Lace Epaulettes • Ordered wrong rank</td>
                  <td class="px-4 py-3">Amit Kumar</td>
                  <td class="px-4 py-3"><span class="inline-flex items-center whitespace-nowrap px-2.5 py-1 rounded-full bg-success-soft text-success font-semibold">QC Passed • Restocked</span></td>
                  <td class="px-4 py-3 text-right"><button type="button" class="rt-go-detail text-info-dark underline font-semibold">Inspect</button></td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>

        <!-- DETAIL VIEW -->
        <section id="rtview-detail" class="rtv-panel hidden grid grid-cols-12 gap-5 text-xs">
          <div class="col-span-8 bg-surface-card border border-outline-variant rounded-xl p-5 flex flex-col gap-4">
            <div class="flex items-center justify-between border-b border-outline-variant pb-3">
              <div>
                <h2 class="font-headline text-base font-bold text-navy">RMA #RET-408 • Size Exchange Request</h2>
                <p class="text-on-surface-variant">Order #RR-8471 • Lt. Arjun Verma • Requested 06 Dec 2026</p>
              </div>
              <span class="px-3 py-1 rounded-full bg-warning-soft text-warning font-bold">Awaiting Approval</span>
            </div>

            <div class="flex gap-4 p-3 rounded-xl bg-surface border border-outline-variant">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrATUDeqvMI0ouHUiMUFLKGYDEmFmtSuNL1BObWz-2hL96llo4suHr_-i1weR7BezXu73nqilU6gfFmmxpIHNH8OWpliCjwsofcs2snAtp-TiVRnqUjMlEs_VBRS_Weu99Iq2uQsJvzhXVawAantwBSRRCN6AqSX_aaFRuFexV3IpOCpYYGIbE-DLYH2MagWapmnJwg9noA-OyiP4IQfkhBihxSLdNzxHpW6qxkZdq7HJVgp9Czzj2xQkKRO" alt="White Naval Deck Shoes" class="w-20 h-20 rounded-lg object-cover border border-outline-variant shrink-0">
              <div class="flex flex-col gap-1">
                <strong class="text-navy text-sm">White Naval Deck Shoes (UK 8 → Exchange for UK 9)</strong>
                <span class="text-on-surface-variant">Reason: Toe box slightly tight; unworn with original box &amp; tags.</span>
                <span class="text-success font-semibold">UK 9 Stock Available: 14 pairs</span>
              </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="block font-semibold text-navy mb-1">Assign Pickup Delivery Staff</label>
                <select class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3">
                  <option>Amit Kumar (Mumbai South)</option>
                  <option>Suresh Yadav (Colaba / Dockyard)</option>
                </select>
              </div>
              <div>
                <label class="block font-semibold text-navy mb-1">QC &amp; Restock Decision</label>
                <select class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3">
                  <option>Restock to Sellable Inventory</option>
                  <option>Mark Damaged / Quarantine</option>
                </select>
              </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="block font-semibold text-navy mb-1">Partial / Full Razorpay Refund (₹)</label>
                <input type="number" value="0" max="2190" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3">
                <span class="text-[11px] text-on-surface-variant">Max refundable: ₹2,190 (duplicate refunds blocked)</span>
              </div>
              <div>
                <label class="block font-semibold text-navy mb-1">Approval / Rejection Reason</label>
                <input type="text" placeholder="Optional note to customer" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3">
              </div>
            </div>

            <div class="flex justify-end gap-3 pt-2">
              <button type="button" id="rt-reject-btn" class="min-h-[44px] px-4 rounded-lg border border-error text-error-dark font-semibold">Reject Request</button>
              <button type="button" id="rt-approve-btn" class="min-h-[44px] px-5 rounded-lg bg-gold text-on-gold font-bold">Approve &amp; Schedule Pickup</button>
            </div>
          </div>

          <div class="col-span-4 bg-surface-card border border-outline-variant rounded-xl p-5 flex flex-col gap-3">
            <h3 class="font-headline text-sm font-bold text-navy">Return Status Timeline</h3>
            <ol class="flex flex-col gap-3 border-l-2 border-gold pl-4 ml-2">
              <li><strong class="text-navy block">Customer Submitted Request</strong><span class="text-on-surface-variant">06 Dec, 09:20 AM • Photo attached</span></li>
              <li><strong class="text-on-surface-variant block">Admin Approval &amp; Pickup</strong><span class="text-on-surface-variant">Pending</span></li>
              <li><strong class="text-on-surface-variant block">Warehouse QC &amp; Restock</strong><span class="text-on-surface-variant">Pending</span></li>
              <li><strong class="text-on-surface-variant block">Replacement Dispatch / Refund</strong><span class="text-on-surface-variant">Pending</span></li>
            </ol>
          </div>
        </section>

        <!-- SETTINGS -->
        <section id="rtview-settings" class="rtv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-5 max-w-xl flex flex-col gap-4 text-xs">
          <h2 class="font-headline text-base font-bold text-navy">Return &amp; Exchange Policy Settings</h2>
          <div>
            <label class="block font-semibold text-navy mb-1">Return Window (Days after Delivery)</label>
            <input type="number" value="7" min="1" max="30" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3">
          </div>
          <div class="flex items-center gap-2">
            <input type="checkbox" checked id="rt-photo-req" class="rounded border-outline-variant text-navy">
            <label for="rt-photo-req" class="font-medium text-navy">Require unboxing/product photo for return requests</label>
          </div>
          <div class="flex justify-end">
            <button type="button" id="rt-save-settings" class="min-h-[44px] px-5 rounded-lg bg-gold text-on-gold font-bold">Save Policy</button>
          </div>
        </section>
      </main>
    </div>
  </div>

  <script>
    (function () {
      const sb = document.getElementById('admin-sidebar');
      document.getElementById('sidebar-toggle').addEventListener('click', () => sb.classList.toggle('is-collapsed'));
      const views = document.querySelectorAll('.rtv-panel');
      const btns = document.querySelectorAll('.rtv-btn');
      function showView(v) {
        views.forEach(p => p.classList.toggle('hidden', p.id !== 'rtview-' + v));
        btns.forEach(b => {
          const on = b.dataset.rtview === v;
          b.classList.toggle('bg-navy', on); b.classList.toggle('text-on-navy', on);
          b.classList.toggle('bg-surface', !on); b.classList.toggle('text-navy', !on);
        });
      }
      btns.forEach(b => b.addEventListener('click', () => showView(b.dataset.rtview)));
      document.querySelectorAll('.rt-go-detail').forEach(b => b.addEventListener('click', () => showView('detail')));

      const main = document.getElementById('rt-main');
      const box = document.getElementById('rt-state-box');
      const sBtns = document.querySelectorAll('.rts-btn');
      function setState(st) {
        sBtns.forEach(b => {
          const on = b.dataset.rtstate === st;
          b.classList.toggle('bg-gold', on); b.classList.toggle('text-on-gold', on);
          b.classList.toggle('bg-surface', !on); b.classList.toggle('text-navy', !on);
        });
        ['loading','empty','success','error','denied','expired'].forEach(k => document.getElementById('rts-' + k).classList.add('hidden'));
        if (st === 'normal') { box.classList.add('hidden'); main.classList.remove('hidden'); }
        else {
          box.classList.remove('hidden');
          document.getElementById('rts-' + st).classList.remove('hidden');
          main.classList.toggle('hidden', st !== 'success' && st !== 'error');
        }
      }
      sBtns.forEach(b => b.addEventListener('click', () => setState(b.dataset.rtstate)));
      document.querySelectorAll('.rt-reset').forEach(b => b.addEventListener('click', () => setState('normal')));
      document.getElementById('rt-approve-btn').addEventListener('click', () => setState('success'));
      document.getElementById('rt-save-settings').addEventListener('click', () => setState('success'));
    })();
  </script>


</body></html>