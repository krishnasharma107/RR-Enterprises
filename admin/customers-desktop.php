<?php $pageTitle = 'Customers — RR Enterprises Admin'; ?>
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
          <a href="../admin-delivery-staff-desktop/AdminDeliveryStaffDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">badge</span><span class="sb-text">Delivery Staff</span></a>
          <a href="customers.php" class="sb-item flex items-center gap-3 px-3 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold font-title font-bold"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">group</span><span class="sb-text">Customers</span></a>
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
            <span class="font-semibold text-navy" aria-current="page">Customers</span>
          </nav>
          <span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark text-[11px] font-bold">Demo data</span>
        </div>
        <button type="button" class="min-h-[44px] px-4 rounded-lg border border-navy text-navy text-xs font-semibold">Export Masked CSV</button>
      </header>

      <div class="bg-surface-card border-b border-outline-variant px-6 py-2.5 flex flex-wrap items-center justify-between gap-3 text-xs">
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">View:</span>
          <button type="button" data-cview="list" class="cv-btn min-h-8 px-3 rounded-lg bg-navy text-on-navy font-semibold">Customer Directory (1,480)</button>
          <button type="button" data-cview="profile" class="cv-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Profile (Cdr. Vikram Singh)</button>
          <button type="button" data-cview="deletion" class="cv-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Deletion Requests (2)</button>
        </div>
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">State:</span>
          <button type="button" data-cstate="normal" class="cs-btn min-h-8 px-2.5 rounded-lg bg-gold text-on-gold font-bold">Active</button>
          <button type="button" data-cstate="loading" class="cs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Loading</button>
          <button type="button" data-cstate="empty" class="cs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Empty</button>
          <button type="button" data-cstate="success" class="cs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Success</button>
          <button type="button" data-cstate="error" class="cs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Error</button>
          <button type="button" data-cstate="denied" class="cs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Access Denied</button>
          <button type="button" data-cstate="expired" class="cs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Session Expired</button>
        </div>
      </div>

      <section id="c-state-box" class="hidden p-6">
        <div id="cs-loading" class="hidden h-64 bg-surface-card border border-outline-variant rounded-xl animate-pulse"></div>
        <div id="cs-empty" class="hidden bg-surface-card border border-outline-variant rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-1">No Customers Found</strong><button type="button" class="c-reset mt-2 min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Reset</button></div>
        <div id="cs-success" class="hidden bg-success-soft border border-success/30 rounded-xl p-4 flex items-center justify-between text-xs text-success"><span class="font-semibold">Customer notes &amp; account status updated.</span><button type="button" class="c-reset underline font-bold">Dismiss</button></div>
        <div id="cs-error" class="hidden bg-error-soft border border-error/30 rounded-xl p-4 flex items-center justify-between text-xs text-error-dark"><span class="font-semibold">Cannot delete customer with active pending orders.</span><button type="button" class="c-reset underline font-bold">Dismiss</button></div>
        <div id="cs-denied" class="hidden bg-surface-card border border-error/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-1">Access Denied</strong>PII access restricted for your role.</div>
        <div id="cs-expired" class="hidden bg-surface-card border border-warning/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-2">Session Expired</strong><a href="../admin-login-desktop/AdminLoginDesktop.html" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold inline-flex items-center">Sign In Again</a></div>
      </section>

      <main id="c-main" class="p-6 flex flex-col gap-5">
        <div class="bg-info-soft border border-info/30 rounded-xl px-4 py-2.5 text-xs text-info-dark font-medium">
          Privacy Guard (DPDP Act): Customer emails, phone numbers, and street addresses are masked in list views and restricted to authorised roles.
        </div>

        <section id="cview-list" class="cv-panel bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm">
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
              <thead>
                <tr class="bg-navy text-on-navy">
                  <th class="bg-navy px-4 py-3 font-semibold">Customer</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Masked Contact</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Email Status</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Orders / Spend</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Marketing Consent</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Account Status</th>
                  <th class="bg-navy px-4 py-3 font-semibold text-right">Action</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline-variant">
                <tr>
                  <td class="px-4 py-3 font-bold text-navy">Cdr. Vikram Singh</td>
                  <td class="px-4 py-3 font-mono text-on-surface-variant">vik***@navy.in • +91 98••• ••210</td>
                  <td class="px-4 py-3"><span class="px-2 py-0.5 rounded bg-success-soft text-success font-semibold">Verified</span></td>
                  <td class="px-4 py-3 font-semibold text-navy">12 Orders • ₹28,400</td>
                  <td class="px-4 py-3 text-success font-semibold">Opted In</td>
                  <td class="px-4 py-3"><span class="px-2.5 py-1 rounded-full bg-success-soft text-success font-semibold">Active</span></td>
                  <td class="px-4 py-3 text-right"><button type="button" class="c-go-profile text-info-dark underline font-semibold">View Profile</button></td>
                </tr>
                <tr>
                  <td class="px-4 py-3 font-bold text-navy">Capt. R. Nair</td>
                  <td class="px-4 py-3 font-mono text-on-surface-variant">r.n***@gmail.com • +91 97••• ••841</td>
                  <td class="px-4 py-3"><span class="px-2 py-0.5 rounded bg-warning-soft text-warning font-semibold">Unverified</span></td>
                  <td class="px-4 py-3 font-semibold text-navy">3 Orders • ₹6,120</td>
                  <td class="px-4 py-3 text-on-surface-variant">Opted Out</td>
                  <td class="px-4 py-3"><span class="px-2.5 py-1 rounded-full bg-success-soft text-success font-semibold">Active</span></td>
                  <td class="px-4 py-3 text-right"><button type="button" class="c-go-profile text-info-dark underline font-semibold">View Profile</button></td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>

        <section id="cview-profile" class="cv-panel hidden grid grid-cols-12 gap-5 text-xs">
          <div class="col-span-7 bg-surface-card border border-outline-variant rounded-xl p-5 flex flex-col gap-4">
            <div class="flex justify-between items-center border-b border-outline-variant pb-3">
              <div>
                <h2 class="font-headline text-base font-bold text-navy">Cdr. Vikram Singh (#CUST-1042)</h2>
                <p class="text-on-surface-variant">vik***@navy.in (Verified) • +91 98••• ••210</p>
              </div>
              <button type="button" class="c-save-btn min-h-[40px] px-3 rounded-lg border border-error text-error-dark font-semibold">Restrict Account</button>
            </div>
            <div class="p-3 rounded-lg bg-surface border border-outline-variant">
              <strong class="text-navy block mb-1">Saved Addresses (Restricted View)</strong>
              <span class="text-on-surface-variant">Colaba Officers Mess, PIN 400005, Mumbai, MH (Street details masked)</span>
            </div>
            <div>
              <label class="block font-semibold text-navy mb-1">Internal Admin Notes</label>
              <textarea rows="2" class="w-full rounded-lg border border-outline-variant p-3">Preferred size UK 9; regular bulk mess buyer.</textarea>
            </div>
            <button type="button" class="c-save-btn self-end min-h-[44px] px-5 rounded-lg bg-gold text-on-gold font-bold">Save Notes</button>
          </div>
          <div class="col-span-5 bg-surface-card border border-outline-variant rounded-xl p-5 flex flex-col gap-3">
            <h3 class="font-headline text-sm font-bold text-navy">Recent Orders, Returns &amp; Support</h3>
            <div class="p-3 rounded-lg bg-surface border border-outline-variant flex justify-between"><span>Order #RR-8492 (Out for Delivery)</span><strong>₹2,450</strong></div>
            <div class="p-3 rounded-lg bg-surface border border-outline-variant flex justify-between"><span>Support Ticket #SUP-209</span><span class="text-success font-semibold">Resolved</span></div>
          </div>
        </section>

        <section id="cview-deletion" class="cv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-5 flex flex-col gap-3 text-xs">
          <h2 class="font-headline text-base font-bold text-navy">Account Deletion Requests (DPDP Compliance)</h2>
          <div class="p-4 rounded-xl bg-surface border border-outline-variant flex items-center justify-between">
            <div><strong class="text-navy block">user_8921 (an***@yahoo.in)</strong><span class="text-on-surface-variant">Requested 04 Dec 2026 • 0 Active Orders • Tax invoices retained per GST law</span></div>
            <button type="button" class="c-save-btn min-h-[44px] px-4 rounded-lg bg-error text-on-error font-bold">Anonymize PII</button>
          </div>
        </section>
      </main>
    </div>
  </div>

  <script>
    (function () {
      const sb = document.getElementById('admin-sidebar');
      document.getElementById('sidebar-toggle').addEventListener('click', () => sb.classList.toggle('is-collapsed'));
      const views = document.querySelectorAll('.cv-panel');
      const btns = document.querySelectorAll('.cv-btn');
      function showView(v) {
        views.forEach(p => p.classList.toggle('hidden', p.id !== 'cview-' + v));
        btns.forEach(b => {
          const on = b.dataset.cview === v;
          b.classList.toggle('bg-navy', on); b.classList.toggle('text-on-navy', on);
          b.classList.toggle('bg-surface', !on); b.classList.toggle('text-navy', !on);
        });
      }
      btns.forEach(b => b.addEventListener('click', () => showView(b.dataset.cview)));
      document.querySelectorAll('.c-go-profile').forEach(b => b.addEventListener('click', () => showView('profile')));
      const main = document.getElementById('c-main');
      const box = document.getElementById('c-state-box');
      const sBtns = document.querySelectorAll('.cs-btn');
      function setState(st) {
        sBtns.forEach(b => {
          const on = b.dataset.cstate === st;
          b.classList.toggle('bg-gold', on); b.classList.toggle('text-on-gold', on);
          b.classList.toggle('bg-surface', !on); b.classList.toggle('text-navy', !on);
        });
        ['loading','empty','success','error','denied','expired'].forEach(k => document.getElementById('cs-' + k).classList.add('hidden'));
        if (st === 'normal') { box.classList.add('hidden'); main.classList.remove('hidden'); }
        else {
          box.classList.remove('hidden');
          document.getElementById('cs-' + st).classList.remove('hidden');
          main.classList.toggle('hidden', st !== 'success' && st !== 'error');
        }
      }
      sBtns.forEach(b => b.addEventListener('click', () => setState(b.dataset.cstate)));
      document.querySelectorAll('.c-reset').forEach(b => b.addEventListener('click', () => setState('normal')));
      document.querySelectorAll('.c-save-btn').forEach(b => b.addEventListener('click', () => setState('success')));
    })();
  </script>


</body></html>