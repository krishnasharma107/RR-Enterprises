<?php $pageTitle = 'Delivery Staff — RR Enterprises Admin'; ?>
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
          <p class="sb-group-hdr px-2.5 mb-1 text-[10px] font-bold tracking-wider uppercase text-on-navy/50">Operations &amp; CRM</p>
          <a href="../admin-orders-desktop/AdminOrdersDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">shopping_bag</span><span class="sb-text">Orders</span></a>
          <a href="../admin-shipping-desktop/AdminShippingDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">local_shipping</span><span class="sb-text">Shipping</span></a>
          <a href="delivery_staff.php" class="sb-item flex items-center gap-3 px-3 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold font-title font-bold"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">badge</span><span class="sb-text">Delivery Staff</span></a>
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

    <div class="flex-1 flex flex-col min-w-0">
      <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant px-6 py-3 flex items-center justify-between gap-4 shadow-sm">
        <div class="flex items-center gap-3">
          <button type="button" id="sidebar-toggle" aria-label="Toggle sidebar" class="w-11 h-11 rounded-lg border border-outline-variant hover:bg-surface inline-flex items-center justify-center text-navy"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">menu_open</span></button>
          <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs text-on-surface-variant">
            <a href="../admin-dashboard-desktop/AdminDashboardDesktop.html" class="hover:text-navy">Admin</a>
            <span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span>
            <span class="font-semibold text-navy" aria-current="page">Delivery Staff</span>
          </nav>
          <span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark text-[11px] font-bold">Demo data</span>
        </div>
        <button type="button" data-dsview="add" class="dsv-btn min-h-[44px] px-4 rounded-lg bg-gold text-on-gold text-xs font-bold">+ Add Delivery Staff</button>
      </header>

      <div class="bg-surface-card border-b border-outline-variant px-6 py-2.5 flex flex-wrap items-center justify-between gap-3 text-xs">
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">View:</span>
          <button type="button" data-dsview="list" class="dsv-btn min-h-8 px-3 rounded-lg bg-navy text-on-navy font-semibold">Staff Roster &amp; Performance</button>
          <button type="button" data-dsview="assign" class="dsv-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Assign Orders (Bulk)</button>
          <button type="button" data-dsview="logs" class="dsv-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">OTP &amp; Scan Logs</button>
          <button type="button" data-dsview="add" class="dsv-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Add / Edit Staff</button>
        </div>
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">State:</span>
          <button type="button" data-dsstate="normal" class="dss-btn min-h-8 px-2.5 rounded-lg bg-gold text-on-gold font-bold">Active</button>
          <button type="button" data-dsstate="loading" class="dss-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Loading</button>
          <button type="button" data-dsstate="empty" class="dss-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Empty</button>
          <button type="button" data-dsstate="success" class="dss-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Success</button>
          <button type="button" data-dsstate="error" class="dss-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Error</button>
          <button type="button" data-dsstate="denied" class="dss-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Access Denied</button>
          <button type="button" data-dsstate="expired" class="dss-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Session Expired</button>
        </div>
      </div>

      <section id="ds-state-box" class="hidden p-6">
        <div id="dss-loading" class="hidden h-64 bg-surface-card border border-outline-variant rounded-xl animate-pulse"></div>
        <div id="dss-empty" class="hidden bg-surface-card border border-outline-variant rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-1">No Delivery Staff Found</strong><button type="button" class="ds-reset mt-2 min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Show All</button></div>
        <div id="dss-success" class="hidden bg-success-soft border border-success/30 rounded-xl p-4 flex items-center justify-between text-xs text-success"><span class="font-semibold">Staff profile &amp; order assignments updated.</span><button type="button" class="ds-reset underline font-bold">Dismiss</button></div>
        <div id="dss-error" class="hidden bg-error-soft border border-error/30 rounded-xl p-4 flex items-center justify-between text-xs text-error-dark"><span class="font-semibold">Phone number already linked to another delivery account.</span><button type="button" class="ds-reset underline font-bold">Dismiss</button></div>
        <div id="dss-denied" class="hidden bg-surface-card border border-error/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-1">Access Denied</strong>Fleet management role required.</div>
        <div id="dss-expired" class="hidden bg-surface-card border border-warning/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-2">Session Expired</strong><a href="../admin-login-desktop/AdminLoginDesktop.html" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold inline-flex items-center">Sign In Again</a></div>
      </section>

      <main id="ds-main" class="p-6 flex flex-col gap-5">
        <!-- STAFF ROSTER -->
        <section id="dsview-list" class="dsv-panel bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm">
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
              <thead>
                <tr class="bg-navy text-on-navy">
                  <th class="bg-navy px-4 py-3 font-semibold">Staff Member</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Assigned Zone</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Active Orders</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Performance (30d)</th>
                  <th class="bg-navy px-4 py-3 font-semibold">COD Collected / Deposited</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Status &amp; GPS</th>
                  <th class="bg-navy px-4 py-3 font-semibold text-right">Action</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline-variant">
                <tr>
                  <td class="px-4 py-3"><strong class="text-navy block">Amit Kumar</strong><span class="text-on-surface-variant">+91 98201 •••42 • Separate App Login</span></td>
                  <td class="px-4 py-3">Mumbai South / Colaba</td>
                  <td class="px-4 py-3 font-bold text-navy">6 Orders</td>
                  <td class="px-4 py-3">94 Delivered • 1 Failed • Avg 38m</td>
                  <td class="px-4 py-3"><span class="text-success font-semibold">₹18,450 / ₹18,450</span></td>
                  <td class="px-4 py-3"><span class="px-2.5 py-1 rounded-full bg-success-soft text-success font-semibold">On Duty • Live GPS</span></td>
                  <td class="px-4 py-3 text-right space-x-2"><button type="button" class="ds-go-assign text-info-dark underline font-semibold">Assign</button></td>
                </tr>
                <tr>
                  <td class="px-4 py-3"><strong class="text-navy block">Suresh Yadav</strong><span class="text-on-surface-variant">+91 98204 •••19 • Separate App Login</span></td>
                  <td class="px-4 py-3">Naval Dockyard / Mazgaon</td>
                  <td class="px-4 py-3 font-bold text-navy">4 Orders</td>
                  <td class="px-4 py-3">78 Delivered • 3 Failed • Avg 44m</td>
                  <td class="px-4 py-3"><span class="text-warning font-semibold">₹12,800 / ₹8,000 (₹4,800 due)</span></td>
                  <td class="px-4 py-3"><span class="px-2.5 py-1 rounded-full bg-success-soft text-success font-semibold">On Duty</span></td>
                  <td class="px-4 py-3 text-right space-x-2"><button type="button" class="ds-go-assign text-info-dark underline font-semibold">Assign</button></td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>

        <!-- BULK ASSIGN -->
        <section id="dsview-assign" class="dsv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-5 flex flex-col gap-4 text-xs">
          <h2 class="font-headline text-base font-bold text-navy">Assign Orders to Delivery Staff (Single &amp; Bulk)</h2>
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block font-semibold text-navy mb-1">Select Staff Member</label>
              <select class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"><option>Amit Kumar (Mumbai South)</option><option>Suresh Yadav (Colaba / Dockyard)</option></select>
            </div>
            <div>
              <label class="block font-semibold text-navy mb-1">Select Unassigned Packed Orders</label>
              <div class="p-3 rounded-lg bg-surface border border-outline-variant space-y-2">
                <label class="flex items-center gap-2"><input type="checkbox" checked class="rounded text-navy"> <span>#RR-8493 • Colaba 400005 (COD ₹1,450)</span></label>
                <label class="flex items-center gap-2"><input type="checkbox" checked class="rounded text-navy"> <span>#RR-8494 • Navy Nagar 400005 (Prepaid)</span></label>
              </div>
            </div>
          </div>
          <button type="button" class="ds-save-btn self-end min-h-[44px] px-5 rounded-lg bg-gold text-on-gold font-bold">Assign Selected Orders</button>
        </section>

        <!-- OTP & SCAN LOGS -->
        <section id="dsview-logs" class="dsv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-5 flex flex-col gap-3 text-xs">
          <h2 class="font-headline text-base font-bold text-navy">QR Scan, OTP Confirmation &amp; Failed Delivery Log</h2>
          <div class="p-3 rounded-lg bg-surface border border-outline-variant flex justify-between">
            <div><strong class="text-navy">#RR-8489 • Delivered by Amit Kumar</strong><span class="block text-on-surface-variant">QR Scanned 10:12 AM • Customer OTP Verified (48••) • 10:48 AM</span></div>
            <span class="px-2.5 py-1 rounded-full bg-success-soft text-success font-semibold self-center">OTP Verified</span>
          </div>
          <div class="p-3 rounded-lg bg-surface border border-outline-variant flex justify-between">
            <div><strong class="text-navy">#RR-8484 • Failed Attempt by Suresh Yadav</strong><span class="block text-on-surface-variant">Reason: Gate pass required at Naval Dockyard Gate 4</span></div>
            <span class="px-2.5 py-1 rounded-full bg-error-soft text-error-dark font-semibold self-center">Rescheduled</span>
          </div>
        </section>

        <!-- ADD / EDIT STAFF -->
        <section id="dsview-add" class="dsv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-5 max-w-2xl flex flex-col gap-4 text-xs">
          <h2 class="font-headline text-base font-bold text-navy">Add / Edit Delivery Staff</h2>
          <div class="grid grid-cols-2 gap-4">
            <div><label class="block font-semibold text-navy mb-1">Full Name</label><input type="text" placeholder="e.g., Rajesh Patil" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
            <div><label class="block font-semibold text-navy mb-1">Phone (OTP Login)</label><input type="tel" placeholder="+91 98200 00000" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
            <div><label class="block font-semibold text-navy mb-1">Email</label><input type="email" placeholder="staff@rrenterprises.in" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
            <div><label class="block font-semibold text-navy mb-1">Service Area / PINs</label><input type="text" placeholder="400001 - 400010" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
          </div>
          <button type="button" class="ds-save-btn self-end min-h-[44px] px-5 rounded-lg bg-gold text-on-gold font-bold">Save Staff Profile</button>
        </section>
      </main>
    </div>
  </div>

  <script>
    (function () {
      const sb = document.getElementById('admin-sidebar');
      document.getElementById('sidebar-toggle').addEventListener('click', () => sb.classList.toggle('is-collapsed'));
      const views = document.querySelectorAll('.dsv-panel');
      const btns = document.querySelectorAll('.dsv-btn');
      function showView(v) {
        views.forEach(p => p.classList.toggle('hidden', p.id !== 'dsview-' + v));
        btns.forEach(b => {
          const on = b.dataset.dsview === v;
          b.classList.toggle('bg-navy', on); b.classList.toggle('text-on-navy', on);
          b.classList.toggle('bg-surface', !on); b.classList.toggle('text-navy', !on);
        });
      }
      btns.forEach(b => b.addEventListener('click', () => showView(b.dataset.dsview)));
      document.querySelectorAll('.ds-go-assign').forEach(b => b.addEventListener('click', () => showView('assign')));
      const main = document.getElementById('ds-main');
      const box = document.getElementById('ds-state-box');
      const sBtns = document.querySelectorAll('.dss-btn');
      function setState(st) {
        sBtns.forEach(b => {
          const on = b.dataset.dsstate === st;
          b.classList.toggle('bg-gold', on); b.classList.toggle('text-on-gold', on);
          b.classList.toggle('bg-surface', !on); b.classList.toggle('text-navy', !on);
        });
        ['loading','empty','success','error','denied','expired'].forEach(k => document.getElementById('dss-' + k).classList.add('hidden'));
        if (st === 'normal') { box.classList.add('hidden'); main.classList.remove('hidden'); }
        else {
          box.classList.remove('hidden');
          document.getElementById('dss-' + st).classList.remove('hidden');
          main.classList.toggle('hidden', st !== 'success' && st !== 'error');
        }
      }
      sBtns.forEach(b => b.addEventListener('click', () => setState(b.dataset.dsstate)));
      document.querySelectorAll('.ds-reset').forEach(b => b.addEventListener('click', () => setState('normal')));
      document.querySelectorAll('.ds-save-btn').forEach(b => b.addEventListener('click', () => setState('success')));
    })();
  </script>


</body></html>