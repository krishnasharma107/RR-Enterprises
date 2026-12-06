<?php $pageTitle = 'Bulk Enquiries — RR Enterprises Admin'; ?>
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
          <a href="bulk_enquiries.php" class="sb-item flex items-center gap-3 px-3 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold font-title font-bold"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">business_center</span><span class="sb-text">Bulk Enquiries</span></a>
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
            <span class="font-semibold text-navy" aria-current="page">Bulk Enquiries (B2B)</span>
          </nav>
          <span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark text-[11px] font-bold">Demo data</span>
        </div>
        <span class="w-9 h-9 rounded-full bg-navy text-gold font-title text-xs font-bold flex items-center justify-center">RS</span>
      </header>

      <div class="bg-surface-card border-b border-outline-variant px-6 py-2.5 flex flex-wrap items-center justify-between gap-3 text-xs">
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">View:</span>
          <button type="button" data-bview="list" class="bv-btn min-h-8 px-3 rounded-lg bg-navy text-on-navy font-semibold">Enquiries Queue (9)</button>
          <button type="button" data-bview="quote" class="bv-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Quotation Builder (#BE-312)</button>
        </div>
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">State:</span>
          <button type="button" data-bstate="normal" class="bs-btn min-h-8 px-2.5 rounded-lg bg-gold text-on-gold font-bold">Active</button>
          <button type="button" data-bstate="loading" class="bs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Loading</button>
          <button type="button" data-bstate="empty" class="bs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Empty</button>
          <button type="button" data-bstate="success" class="bs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Success</button>
          <button type="button" data-bstate="error" class="bs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Error</button>
          <button type="button" data-bstate="denied" class="bs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Access Denied</button>
          <button type="button" data-bstate="expired" class="bs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Session Expired</button>
        </div>
      </div>

      <section id="b-state-box" class="hidden p-6">
        <div id="bs-loading" class="hidden h-64 bg-surface-card border border-outline-variant rounded-xl animate-pulse"></div>
        <div id="bs-empty" class="hidden bg-surface-card border border-outline-variant rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-1">No Bulk Enquiries</strong><button type="button" class="b-reset mt-2 min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Reset</button></div>
        <div id="bs-success" class="hidden bg-success-soft border border-success/30 rounded-xl p-4 flex items-center justify-between text-xs text-success"><span class="font-semibold">Quotation v2 PDF emailed &amp; converted to B2B Order #RR-8499 (duplicate conversion locked).</span><button type="button" class="b-reset underline font-bold">Dismiss</button></div>
        <div id="bs-error" class="hidden bg-error-soft border border-error/30 rounded-xl p-4 flex items-center justify-between text-xs text-error-dark"><span class="font-semibold">Enquiry #BE-312 already converted to order. Duplicate conversion blocked.</span><button type="button" class="b-reset underline font-bold">Dismiss</button></div>
        <div id="bs-denied" class="hidden bg-surface-card border border-error/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-1">Access Denied</strong>B2B Sales permission required.</div>
        <div id="bs-expired" class="hidden bg-surface-card border border-warning/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-2">Session Expired</strong><a href="../admin-login-desktop/AdminLoginDesktop.html" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold inline-flex items-center">Sign In Again</a></div>
      </section>

      <main id="b-main" class="p-6 flex flex-col gap-5">
        <section id="bview-list" class="bv-panel bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm">
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
              <thead>
                <tr class="bg-navy text-on-navy">
                  <th class="bg-navy px-4 py-3 font-semibold">Enquiry ID</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Organisation &amp; GSTIN</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Custom Rank / Requirement</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Assigned To</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Status</th>
                  <th class="bg-navy px-4 py-3 font-semibold text-right">Action</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline-variant">
                <tr>
                  <td class="px-4 py-3 font-bold text-navy">#BE-312</td>
                  <td class="px-4 py-3"><strong class="text-navy block">INS Shivaji Training Mess</strong><span class="font-mono text-[11px] text-on-surface-variant">GSTIN: 27AAACI1234G1Z9</span></td>
                  <td class="px-4 py-3">120x Officer Peak Caps + Custom Gold Rank Epaulettes</td>
                  <td class="px-4 py-3">R. Sharma (B2B Lead)</td>
                  <td class="px-4 py-3"><span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark font-semibold">Quote Sent (v2)</span></td>
                  <td class="px-4 py-3 text-right"><button type="button" class="b-go-quote text-info-dark underline font-semibold">Open Quote Builder</button></td>
                </tr>
                <tr>
                  <td class="px-4 py-3 font-bold text-navy">#BE-309</td>
                  <td class="px-4 py-3"><strong class="text-navy block">Great Eastern Shipping Fleet</strong><span class="font-mono text-[11px] text-on-surface-variant">GSTIN: 27AAACG5678H1Z2</span></td>
                  <td class="px-4 py-3">250x Merchant Navy Belts &amp; White Deck Shoes</td>
                  <td class="px-4 py-3">Unassigned</td>
                  <td class="px-4 py-3"><span class="px-2.5 py-1 rounded-full bg-info-soft text-info-dark font-semibold">New Enquiry</span></td>
                  <td class="px-4 py-3 text-right"><button type="button" class="b-go-quote text-info-dark underline font-semibold">Build Quote</button></td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>

        <section id="bview-quote" class="bv-panel hidden grid grid-cols-12 gap-5 text-xs">
          <div class="col-span-8 bg-surface-card border border-outline-variant rounded-xl p-5 flex flex-col gap-4">
            <div class="flex justify-between items-center border-b border-outline-variant pb-3">
              <div>
                <h2 class="font-headline text-base font-bold text-navy">Quotation Builder • #BE-312 (Revision v2)</h2>
                <p class="text-on-surface-variant">INS Shivaji Training Mess • Secure Attachment: <span class="underline text-info-dark">rank_crest_spec.pdf (Scanned)</span></p>
              </div>
              <span class="px-3 py-1 rounded-full bg-gold-soft text-gold-dark font-bold">15% Wholesale Slab</span>
            </div>

            <table class="w-full text-left border-collapse">
              <thead><tr class="bg-navy text-on-navy"><th class="bg-navy px-3 py-2">Item</th><th class="bg-navy px-3 py-2">Qty</th><th class="bg-navy px-3 py-2">Wholesale Unit</th><th class="bg-navy px-3 py-2 text-right">Subtotal</th></tr></thead>
              <tbody class="divide-y divide-outline-variant">
                <tr><td class="px-3 py-2.5 font-semibold text-navy">Naval Officer Peak Cap (Custom Crest)</td><td class="px-3 py-2.5">120</td><td class="px-3 py-2.5">₹980</td><td class="px-3 py-2.5 text-right font-bold">₹1,17,600</td></tr>
                <tr><td class="px-3 py-2.5 font-semibold text-navy">Custom Gold Lace Epaulettes</td><td class="px-3 py-2.5">120</td><td class="px-3 py-2.5">₹1,020</td><td class="px-3 py-2.5 text-right font-bold">₹1,22,400</td></tr>
              </tbody>
            </table>

            <div class="flex justify-between items-center pt-2 border-t border-outline-variant">
              <strong class="text-navy text-sm">Total (Incl. 18% GST): ₹2,83,200</strong>
              <div class="flex gap-2">
                <button type="button" class="b-save-btn min-h-[44px] px-4 rounded-lg border border-navy text-navy font-semibold">Email Quote PDF</button>
                <button type="button" class="b-save-btn min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Accept &amp; Convert to Order</button>
              </div>
            </div>
          </div>

          <div class="col-span-4 bg-surface-card border border-outline-variant rounded-xl p-5 flex flex-col gap-3">
            <h3 class="font-headline text-sm font-bold text-navy">Enquiry Timeline &amp; Notes</h3>
            <ol class="border-l-2 border-gold pl-4 ml-2 space-y-3">
              <li><strong class="text-navy block">Quote v2 Sent (15% Slab)</strong><span class="text-on-surface-variant">06 Dec, 10:05 AM</span></li>
              <li><strong class="text-navy block">Assigned to R. Sharma</strong><span class="text-on-surface-variant">05 Dec, 04:30 PM</span></li>
            </ol>
            <textarea rows="2" placeholder="Internal B2B note..." class="rounded-lg border border-outline-variant p-2.5"></textarea>
          </div>
        </section>
      </main>
    </div>
  </div>

  <script>
    (function () {
      const sb = document.getElementById('admin-sidebar');
      document.getElementById('sidebar-toggle').addEventListener('click', () => sb.classList.toggle('is-collapsed'));
      const views = document.querySelectorAll('.bv-panel');
      const btns = document.querySelectorAll('.bv-btn');
      function showView(v) {
        views.forEach(p => p.classList.toggle('hidden', p.id !== 'bview-' + v));
        btns.forEach(b => {
          const on = b.dataset.bview === v;
          b.classList.toggle('bg-navy', on); b.classList.toggle('text-on-navy', on);
          b.classList.toggle('bg-surface', !on); b.classList.toggle('text-navy', !on);
        });
      }
      btns.forEach(b => b.addEventListener('click', () => showView(b.dataset.bview)));
      document.querySelectorAll('.b-go-quote').forEach(b => b.addEventListener('click', () => showView('quote')));
      const main = document.getElementById('b-main');
      const box = document.getElementById('b-state-box');
      const sBtns = document.querySelectorAll('.bs-btn');
      function setState(st) {
        sBtns.forEach(b => {
          const on = b.dataset.bstate === st;
          b.classList.toggle('bg-gold', on); b.classList.toggle('text-on-gold', on);
          b.classList.toggle('bg-surface', !on); b.classList.toggle('text-navy', !on);
        });
        ['loading','empty','success','error','denied','expired'].forEach(k => document.getElementById('bs-' + k).classList.add('hidden'));
        if (st === 'normal') { box.classList.add('hidden'); main.classList.remove('hidden'); }
        else {
          box.classList.remove('hidden');
          document.getElementById('bs-' + st).classList.remove('hidden');
          main.classList.toggle('hidden', st !== 'success' && st !== 'error');
        }
      }
      sBtns.forEach(b => b.addEventListener('click', () => setState(b.dataset.bstate)));
      document.querySelectorAll('.b-reset').forEach(b => b.addEventListener('click', () => setState('normal')));
      document.querySelectorAll('.b-save-btn').forEach(b => b.addEventListener('click', () => setState('success')));
    })();
  </script>


</body></html>