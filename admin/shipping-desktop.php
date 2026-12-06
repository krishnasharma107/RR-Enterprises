<?php $pageTitle = 'Shipping Management — RR Enterprises Admin'; ?>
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
          <a href="shipping.php" class="sb-item flex items-center gap-3 px-3 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold font-title font-bold"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">local_shipping</span><span class="sb-text">Shipping</span></a>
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

    <div class="flex-1 flex flex-col min-w-0">
      <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant px-6 py-3 flex items-center justify-between gap-4 shadow-sm">
        <div class="flex items-center gap-3">
          <button type="button" id="sidebar-toggle" aria-label="Toggle sidebar" class="w-11 h-11 rounded-lg border border-outline-variant hover:bg-surface inline-flex items-center justify-center text-navy"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">menu_open</span></button>
          <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs text-on-surface-variant">
            <a href="../admin-dashboard-desktop/AdminDashboardDesktop.html" class="hover:text-navy">Admin</a>
            <span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span>
            <span class="font-semibold text-navy" aria-current="page">Shipping &amp; Zones</span>
          </nav>
          <span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark text-[11px] font-bold">Demo data</span>
        </div>
        <div class="flex items-center gap-2 text-xs">
          <span class="px-3 py-1.5 rounded-lg bg-info-soft text-info-dark font-semibold">Phase 1: Manual Courier Entry</span>
          <span class="w-9 h-9 rounded-full bg-navy text-gold font-title text-xs font-bold flex items-center justify-center">RS</span>
        </div>
      </header>

      <div class="bg-surface-card border-b border-outline-variant px-6 py-2.5 flex flex-wrap items-center justify-between gap-3 text-xs">
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">View:</span>
          <button type="button" data-shview="shipments" class="shv-btn min-h-8 px-3 rounded-lg bg-navy text-on-navy font-semibold">Shipments &amp; AWB</button>
          <button type="button" data-shview="zones" class="shv-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Zones &amp; PIN Serviceability</button>
          <button type="button" data-shview="rto" class="shv-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Exceptions &amp; RTO (3)</button>
        </div>
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">State:</span>
          <button type="button" data-shstate="normal" class="shs-btn min-h-8 px-2.5 rounded-lg bg-gold text-on-gold font-bold">Active</button>
          <button type="button" data-shstate="loading" class="shs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Loading</button>
          <button type="button" data-shstate="empty" class="shs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Empty</button>
          <button type="button" data-shstate="success" class="shs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Success</button>
          <button type="button" data-shstate="error" class="shs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Error</button>
          <button type="button" data-shstate="denied" class="shs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Access Denied</button>
          <button type="button" data-shstate="expired" class="shs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Session Expired</button>
        </div>
      </div>

      <section id="sh-state-box" class="hidden p-6">
        <div id="shs-loading" class="hidden h-64 bg-surface-card border border-outline-variant rounded-xl animate-pulse"></div>
        <div id="shs-empty" class="hidden bg-surface-card border border-outline-variant rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-1">No Shipments Match Filter</strong><button type="button" class="sh-reset mt-2 min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Reset</button></div>
        <div id="shs-success" class="hidden bg-success-soft border border-success/30 rounded-xl p-4 flex items-center justify-between text-xs text-success"><span class="font-semibold">AWB tracking &amp; shipping zone rules updated.</span><button type="button" class="sh-reset underline font-bold">Dismiss</button></div>
        <div id="shs-error" class="hidden bg-error-soft border border-error/30 rounded-xl p-4 flex items-center justify-between text-xs text-error-dark"><span class="font-semibold">Invalid 6-digit Indian PIN code range.</span><button type="button" class="sh-reset underline font-bold">Dismiss</button></div>
        <div id="shs-denied" class="hidden bg-surface-card border border-error/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-1">Access Denied</strong>Shipping operations role required.</div>
        <div id="shs-expired" class="hidden bg-surface-card border border-warning/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-2">Session Expired</strong><a href="../admin-login-desktop/AdminLoginDesktop.html" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold inline-flex items-center">Sign In Again</a></div>
      </section>

      <main id="sh-main" class="p-6 flex flex-col gap-5">
        <!-- SHIPMENTS -->
        <section id="shview-shipments" class="shv-panel bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm">
          <div class="px-5 py-3.5 border-b border-outline-variant flex items-center justify-between text-xs">
            <h2 class="font-headline text-sm font-bold text-navy">Active Shipments (Manual Courier &amp; In-House Fleet)</h2>
            <span class="text-on-surface-variant">Free Shipping Threshold: <strong class="text-navy">₹1,999</strong></span>
          </div>
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
              <thead>
                <tr class="bg-navy text-on-navy">
                  <th class="bg-navy px-4 py-3 font-semibold">Order ID</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Courier / Fleet</th>
                  <th class="bg-navy px-4 py-3 font-semibold">AWB / Tracking No.</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Zone &amp; PIN</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Charge</th>
                  <th class="bg-navy px-4 py-3 font-semibold">ETA &amp; Status</th>
                  <th class="bg-navy px-4 py-3 font-semibold text-right">Label</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline-variant">
                <tr>
                  <td class="px-4 py-3 font-bold text-navy">#RR-8492</td>
                  <td class="px-4 py-3">RR Fleet (Amit Kumar)</td>
                  <td class="px-4 py-3 font-mono">RRE-MUM-8492</td>
                  <td class="px-4 py-3">Mumbai Local (400005)</td>
                  <td class="px-4 py-3 text-success font-semibold">Free (&gt;₹1,999)</td>
                  <td class="px-4 py-3"><span class="px-2.5 py-1 rounded-full bg-info-soft text-info-dark font-semibold">Out for Delivery • Today</span></td>
                  <td class="px-4 py-3 text-right"><button type="button" class="text-navy underline font-semibold">Print Label</button></td>
                </tr>
                <tr>
                  <td class="px-4 py-3 font-bold text-navy">#RR-8490</td>
                  <td class="px-4 py-3">BlueDart Air (Manual)</td>
                  <td class="px-4 py-3 font-mono">BD784512093IN</td>
                  <td class="px-4 py-3">North Zone (110011)</td>
                  <td class="px-4 py-3">₹120</td>
                  <td class="px-4 py-3"><span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark font-semibold">In Transit • ETA 08 Dec</span></td>
                  <td class="px-4 py-3 text-right"><button type="button" class="text-navy underline font-semibold">Print Label</button></td>
                </tr>
                <tr>
                  <td class="px-4 py-3 font-bold text-navy">#RR-8475</td>
                  <td class="px-4 py-3">Delhivery Surface</td>
                  <td class="px-4 py-3 font-mono">DLV99284102</td>
                  <td class="px-4 py-3">Naval Base Kochi (682004)</td>
                  <td class="px-4 py-3">₹140</td>
                  <td class="px-4 py-3"><span class="px-2.5 py-1 rounded-full bg-error-soft text-error-dark font-semibold">Exception • RTO Initiated</span></td>
                  <td class="px-4 py-3 text-right"><button type="button" class="sh-save-btn text-error-dark underline font-semibold">Resolve</button></td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>

        <!-- ZONES & PIN -->
        <section id="shview-zones" class="shv-panel hidden grid grid-cols-12 gap-5 text-xs">
          <div class="col-span-7 bg-surface-card border border-outline-variant rounded-xl p-5 flex flex-col gap-3">
            <h2 class="font-headline text-base font-bold text-navy">Delivery Zones &amp; COD Rules</h2>
            <div class="p-3 rounded-lg bg-surface border border-outline-variant flex justify-between items-center">
              <div><strong class="text-navy block">Zone A: Mumbai &amp; Naval Dockyard (400001–400099)</strong><span class="text-on-surface-variant">ETA: 1–2 Days • Charge: ₹60 • COD: Enabled</span></div>
              <span class="px-2.5 py-1 rounded-full bg-success-soft text-success font-semibold">Active</span>
            </div>
            <div class="p-3 rounded-lg bg-surface border border-outline-variant flex justify-between items-center">
              <div><strong class="text-navy block">Zone B: Metro &amp; Cantt Bases (Delhi, Kochi, Vizag, Pune)</strong><span class="text-on-surface-variant">ETA: 3–4 Days • Charge: ₹120 • COD: Enabled (≤₹5,000)</span></div>
              <span class="px-2.5 py-1 rounded-full bg-success-soft text-success font-semibold">Active</span>
            </div>
            <div class="p-3 rounded-lg bg-surface border border-outline-variant flex justify-between items-center">
              <div><strong class="text-navy block">Zone C: Rest of India &amp; Remote APO/FPO</strong><span class="text-on-surface-variant">ETA: 5–8 Days • Charge: ₹160 • COD: Prepaid Only</span></div>
              <span class="px-2.5 py-1 rounded-full bg-warning-soft text-warning font-semibold">Prepaid Only</span>
            </div>
          </div>

          <div class="col-span-5 bg-surface-card border border-outline-variant rounded-xl p-5 flex flex-col gap-3">
            <h3 class="font-headline text-sm font-bold text-navy">PIN Code Checker &amp; Threshold</h3>
            <input type="text" value="400005" placeholder="Check 6-digit PIN" aria-label="Check PIN code" class="min-h-[44px] rounded-lg border border-outline-variant px-3">
            <div class="p-3 rounded-lg bg-success-soft text-success font-semibold">400005 (Colaba, Mumbai): Serviceable • COD Available • 1-2 Days</div>
            <div>
              <label class="block font-semibold text-navy mb-1">Free Shipping Threshold (₹)</label>
              <input type="number" value="1999" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3">
            </div>
            <button type="button" class="sh-save-btn min-h-[44px] rounded-lg bg-gold text-on-gold font-bold">Save Shipping Rules</button>
          </div>
        </section>

        <!-- RTO -->
        <section id="shview-rto" class="shv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-5 flex flex-col gap-3 text-xs">
          <h2 class="font-headline text-base font-bold text-navy">Delivery Exceptions &amp; Return to Origin (RTO)</h2>
          <div class="p-4 rounded-xl bg-error-soft/50 border border-error/30 flex items-center justify-between">
            <div>
              <strong class="text-navy text-sm block">#RR-8475 • AWB DLV99284102 (Kochi 682004)</strong>
              <span class="text-on-surface-variant">Reason: Recipient on sea deployment; 3 attempts failed.</span>
            </div>
            <button type="button" class="sh-save-btn min-h-[44px] px-4 rounded-lg bg-navy text-on-navy font-semibold">Mark RTO Received &amp; Restock</button>
          </div>
        </section>
      </main>
    </div>
  </div>

  <script>
    (function () {
      const sb = document.getElementById('admin-sidebar');
      document.getElementById('sidebar-toggle').addEventListener('click', () => sb.classList.toggle('is-collapsed'));
      const views = document.querySelectorAll('.shv-panel');
      const btns = document.querySelectorAll('.shv-btn');
      function showView(v) {
        views.forEach(p => p.classList.toggle('hidden', p.id !== 'shview-' + v));
        btns.forEach(b => {
          const on = b.dataset.shview === v;
          b.classList.toggle('bg-navy', on); b.classList.toggle('text-on-navy', on);
          b.classList.toggle('bg-surface', !on); b.classList.toggle('text-navy', !on);
        });
      }
      btns.forEach(b => b.addEventListener('click', () => showView(b.dataset.shview)));
      const main = document.getElementById('sh-main');
      const box = document.getElementById('sh-state-box');
      const sBtns = document.querySelectorAll('.shs-btn');
      function setState(st) {
        sBtns.forEach(b => {
          const on = b.dataset.shstate === st;
          b.classList.toggle('bg-gold', on); b.classList.toggle('text-on-gold', on);
          b.classList.toggle('bg-surface', !on); b.classList.toggle('text-navy', !on);
        });
        ['loading','empty','success','error','denied','expired'].forEach(k => document.getElementById('shs-' + k).classList.add('hidden'));
        if (st === 'normal') { box.classList.add('hidden'); main.classList.remove('hidden'); }
        else {
          box.classList.remove('hidden');
          document.getElementById('shs-' + st).classList.remove('hidden');
          main.classList.toggle('hidden', st !== 'success' && st !== 'error');
        }
      }
      sBtns.forEach(b => b.addEventListener('click', () => setState(b.dataset.shstate)));
      document.querySelectorAll('.sh-reset').forEach(b => b.addEventListener('click', () => setState('normal')));
      document.querySelectorAll('.sh-save-btn').forEach(b => b.addEventListener('click', () => setState('success')));
    })();
  </script>


</body></html>