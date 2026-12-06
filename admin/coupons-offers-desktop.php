<?php $pageTitle = 'Coupons &amp; Offers — RR Enterprises Admin'; ?>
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
          <a href="../admin-customers-desktop/AdminCustomersDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">group</span><span class="sb-text">Customers</span></a>
          <a href="../admin-bulk-enquiries-desktop/AdminBulkEnquiriesDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">business_center</span><span class="sb-text">Bulk Enquiries</span></a>
          <a href="coupons.php" class="sb-item flex items-center gap-3 px-3 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold font-title font-bold"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">sell</span><span class="sb-text">Coupons &amp; Offers</span></a>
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
            <span class="font-semibold text-navy" aria-current="page">Coupons &amp; Offers</span>
          </nav>
          <span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark text-[11px] font-bold">Demo data</span>
        </div>
        <button type="button" data-coview="create" class="cov-btn min-h-[44px] px-4 rounded-lg bg-gold text-on-gold text-xs font-bold">+ Create Coupon / Offer</button>
      </header>

      <div class="bg-surface-card border-b border-outline-variant px-6 py-2.5 flex flex-wrap items-center justify-between gap-3 text-xs">
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">View:</span>
          <button type="button" data-coview="list" class="cov-btn min-h-8 px-3 rounded-lg bg-navy text-on-navy font-semibold">Active Coupons &amp; Combos</button>
          <button type="button" data-coview="create" class="cov-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Create / Edit Offer</button>
          <button type="button" data-coview="history" class="cov-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Redemption &amp; Performance</button>
        </div>
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">State:</span>
          <button type="button" data-costate="normal" class="cos-btn min-h-8 px-2.5 rounded-lg bg-gold text-on-gold font-bold">Active</button>
          <button type="button" data-costate="loading" class="cos-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Loading</button>
          <button type="button" data-costate="empty" class="cos-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Empty</button>
          <button type="button" data-costate="success" class="cos-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Success</button>
          <button type="button" data-costate="error" class="cos-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Error</button>
          <button type="button" data-costate="denied" class="cos-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Access Denied</button>
          <button type="button" data-costate="expired" class="cos-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Session Expired</button>
        </div>
      </div>

      <section id="co-state-box" class="hidden p-6">
        <div id="cos-loading" class="hidden h-64 bg-surface-card border border-outline-variant rounded-xl animate-pulse"></div>
        <div id="cos-empty" class="hidden bg-surface-card border border-outline-variant rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-1">No Active Coupons</strong><button type="button" class="co-reset mt-2 min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Show All</button></div>
        <div id="cos-success" class="hidden bg-success-soft border border-success/30 rounded-xl p-4 flex items-center justify-between text-xs text-success"><span class="font-semibold">Coupon published with server-side checkout validation.</span><button type="button" class="co-reset underline font-bold">Dismiss</button></div>
        <div id="cos-error" class="hidden bg-error-soft border border-error/30 rounded-xl p-4 flex items-center justify-between text-xs text-error-dark"><span class="font-semibold">Coupon code NAVY10 already exists. Choose a unique code.</span><button type="button" class="co-reset underline font-bold">Dismiss</button></div>
        <div id="cos-denied" class="hidden bg-surface-card border border-error/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-1">Access Denied</strong>Promotions role required.</div>
        <div id="cos-expired" class="hidden bg-surface-card border border-warning/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-2">Session Expired</strong><a href="../admin-login-desktop/AdminLoginDesktop.html" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold inline-flex items-center">Sign In Again</a></div>
      </section>

      <main id="co-main" class="p-6 flex flex-col gap-5">
        <div class="bg-info-soft border border-info/30 rounded-xl px-4 py-2.5 text-xs text-info-dark font-medium">
          Server-Side Validation: All coupon rules, usage caps, minimum cart checks, and expiry dates are enforced server-side at checkout.
        </div>

        <section id="coview-list" class="cov-panel bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm">
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
              <thead>
                <tr class="bg-navy text-on-navy">
                  <th class="bg-navy px-4 py-3 font-semibold">Code / Offer</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Discount Rule</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Min Order &amp; Max Cap</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Scope</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Usage / Limit</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Schedule</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Status</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline-variant">
                <tr>
                  <td class="px-4 py-3 font-mono font-bold text-navy">NAVYDAY15</td>
                  <td class="px-4 py-3">15% Off</td>
                  <td class="px-4 py-3">Min ₹1,500 • Max ₹500</td>
                  <td class="px-4 py-3">Caps &amp; Epaulettes</td>
                  <td class="px-4 py-3 font-semibold text-navy">184 / 500</td>
                  <td class="px-4 py-3">01 Dec – 15 Dec</td>
                  <td class="px-4 py-3"><span class="px-2.5 py-1 rounded-full bg-success-soft text-success font-semibold">Active</span></td>
                </tr>
                <tr>
                  <td class="px-4 py-3 font-mono font-bold text-navy">FREESHIP999</td>
                  <td class="px-4 py-3">Free Shipping</td>
                  <td class="px-4 py-3">Min ₹999</td>
                  <td class="px-4 py-3">All Categories</td>
                  <td class="px-4 py-3 font-semibold text-navy">412 / Unlimited</td>
                  <td class="px-4 py-3">Ongoing</td>
                  <td class="px-4 py-3"><span class="px-2.5 py-1 rounded-full bg-success-soft text-success font-semibold">Active</span></td>
                </tr>
                <tr>
                  <td class="px-4 py-3 font-bold text-navy">Officer Kit Combo</td>
                  <td class="px-4 py-3">Flat ₹350 Off (Cap + Belt + Shoes)</td>
                  <td class="px-4 py-3">Auto-applied Combo</td>
                  <td class="px-4 py-3">3-Item Bundle</td>
                  <td class="px-4 py-3 font-semibold text-navy">68 redemptions</td>
                  <td class="px-4 py-3">Scheduled</td>
                  <td class="px-4 py-3"><span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark font-semibold">Combo Active</span></td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>

        <section id="coview-create" class="cov-panel hidden grid grid-cols-12 gap-5 text-xs">
          <div class="col-span-8 bg-surface-card border border-outline-variant rounded-xl p-5 flex flex-col gap-4">
            <h2 class="font-headline text-base font-bold text-navy">Create / Edit Coupon or Combo Offer</h2>
            <div class="grid grid-cols-2 gap-4">
              <div><label class="block font-semibold text-navy mb-1">Coupon Code</label><input type="text" value="REPUBLIC26" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3 font-mono uppercase"></div>
              <div><label class="block font-semibold text-navy mb-1">Discount Type</label><select class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"><option>Percentage (%)</option><option>Fixed Amount (₹)</option><option>Free Shipping</option></select></div>
              <div><label class="block font-semibold text-navy mb-1">Minimum Order (₹)</label><input type="number" value="1999" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
              <div><label class="block font-semibold text-navy mb-1">Maximum Discount Cap (₹)</label><input type="number" value="600" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
              <div><label class="block font-semibold text-navy mb-1">Start Date</label><input type="date" value="2026-12-10" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
              <div><label class="block font-semibold text-navy mb-1">End Date</label><input type="date" value="2026-12-31" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
            </div>
            <button type="button" class="co-save-btn self-end min-h-[44px] px-5 rounded-lg bg-gold text-on-gold font-bold">Publish Offer</button>
          </div>
          <div class="col-span-4 bg-surface-card border border-outline-variant rounded-xl p-5 flex flex-col gap-3">
            <h3 class="font-headline text-sm font-bold text-navy">Customer Checkout Preview</h3>
            <div class="p-4 rounded-xl bg-navy text-on-navy flex flex-col gap-1">
              <span class="text-gold font-mono font-bold text-sm">REPUBLIC26</span>
              <span>Get 15% off up to ₹600 on orders above ₹1,999. Valid till 31 Dec 2026.</span>
            </div>
          </div>
        </section>

        <section id="coview-history" class="cov-panel hidden bg-surface-card border border-outline-variant rounded-xl p-5 flex flex-col gap-3 text-xs">
          <h2 class="font-headline text-base font-bold text-navy">Redemption History &amp; Revenue Impact</h2>
          <div class="grid grid-cols-3 gap-4">
            <div class="p-4 rounded-xl bg-surface border border-outline-variant"><span class="text-on-surface-variant">Revenue via Coupons (Dec)</span><strong class="block font-headline text-xl text-navy mt-1">₹4,12,800</strong></div>
            <div class="p-4 rounded-xl bg-surface border border-outline-variant"><span class="text-on-surface-variant">Total Discount Given</span><strong class="block font-headline text-xl text-navy mt-1">₹38,450</strong></div>
            <div class="p-4 rounded-xl bg-surface border border-outline-variant"><span class="text-on-surface-variant">Top Performing Code</span><strong class="block font-headline text-xl text-gold-dark mt-1">NAVYDAY15</strong></div>
          </div>
        </section>
      </main>
    </div>
  </div>

  <script>
    (function () {
      const sb = document.getElementById('admin-sidebar');
      document.getElementById('sidebar-toggle').addEventListener('click', () => sb.classList.toggle('is-collapsed'));
      const views = document.querySelectorAll('.cov-panel');
      const btns = document.querySelectorAll('.cov-btn');
      function showView(v) {
        views.forEach(p => p.classList.toggle('hidden', p.id !== 'coview-' + v));
        btns.forEach(b => {
          const on = b.dataset.coview === v;
          b.classList.toggle('bg-navy', on); b.classList.toggle('text-on-navy', on);
          b.classList.toggle('bg-surface', !on); b.classList.toggle('text-navy', !on);
        });
      }
      btns.forEach(b => b.addEventListener('click', () => showView(b.dataset.coview)));
      const main = document.getElementById('co-main');
      const box = document.getElementById('co-state-box');
      const sBtns = document.querySelectorAll('.cos-btn');
      function setState(st) {
        sBtns.forEach(b => {
          const on = b.dataset.costate === st;
          b.classList.toggle('bg-gold', on); b.classList.toggle('text-on-gold', on);
          b.classList.toggle('bg-surface', !on); b.classList.toggle('text-navy', !on);
        });
        ['loading','empty','success','error','denied','expired'].forEach(k => document.getElementById('cos-' + k).classList.add('hidden'));
        if (st === 'normal') { box.classList.add('hidden'); main.classList.remove('hidden'); }
        else {
          box.classList.remove('hidden');
          document.getElementById('cos-' + st).classList.remove('hidden');
          main.classList.toggle('hidden', st !== 'success' && st !== 'error');
        }
      }
      sBtns.forEach(b => b.addEventListener('click', () => setState(b.dataset.costate)));
      document.querySelectorAll('.co-reset').forEach(b => b.addEventListener('click', () => setState('normal')));
      document.querySelectorAll('.co-save-btn').forEach(b => b.addEventListener('click', () => setState('success')));
    })();
  </script>


</body></html>