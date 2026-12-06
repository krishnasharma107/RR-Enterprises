<?php $pageTitle = 'GST Invoices — RR Enterprises Admin'; ?>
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
          <a href="../admin-returns-desktop/AdminReturnsDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">assignment_return</span><span class="sb-text">Returns &amp; Exchanges</span></a>
          <a href="invoices.php" class="sb-item flex items-center gap-3 px-3 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold font-title font-bold"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">receipt_long</span><span class="sb-text">Invoices (GST)</span></a>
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
            <span class="font-semibold text-navy" aria-current="page">GST Invoices</span>
          </nav>
          <span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark text-[11px] font-bold">Demo data</span>
        </div>

        <div class="flex items-center gap-2 text-xs">
          <span class="px-3 py-1.5 rounded-lg bg-surface border border-outline-variant font-mono text-navy font-semibold">GSTIN: 27AABCR1234F1Z5</span>
          <button type="button" id="inv-gen-btn" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">+ Generate Invoice</button>
        </div>
      </header>

      <div class="bg-surface-card border-b border-outline-variant px-6 py-2.5 flex flex-wrap items-center justify-between gap-3 text-xs">
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">View:</span>
          <button type="button" data-iview="list" class="iv-btn min-h-8 px-3 rounded-lg bg-navy text-on-navy font-semibold">Invoices &amp; Credit Notes</button>
          <button type="button" data-iview="preview" class="iv-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Tax Invoice #RRE/26-27/1042</button>
          <button type="button" data-iview="series" class="iv-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Series &amp; GST Export</button>
        </div>
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">State:</span>
          <button type="button" data-istate="normal" class="is-btn min-h-8 px-2.5 rounded-lg bg-gold text-on-gold font-bold">Active</button>
          <button type="button" data-istate="loading" class="is-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Loading</button>
          <button type="button" data-istate="empty" class="is-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Empty</button>
          <button type="button" data-istate="success" class="is-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Success</button>
          <button type="button" data-istate="error" class="is-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Error</button>
          <button type="button" data-istate="denied" class="is-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Access Denied</button>
          <button type="button" data-istate="expired" class="is-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Session Expired</button>
        </div>
      </div>

      <section id="i-state-box" class="hidden p-6">
        <div id="is-loading" class="hidden h-64 bg-surface-card border border-outline-variant rounded-xl animate-pulse"></div>
        <div id="is-empty" class="hidden bg-surface-card border border-outline-variant rounded-xl p-10 text-center flex flex-col items-center gap-2">
          <span class="material-symbols-outlined text-on-surface-variant text-[36px]" aria-hidden="true">receipt_long</span>
          <h2 class="font-headline text-base font-bold text-navy">No GST Invoices Found</h2>
          <button type="button" class="i-reset min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold text-xs">Show All</button>
        </div>
        <div id="is-success" class="hidden bg-success-soft border border-success/30 rounded-xl p-4 flex items-center justify-between text-xs text-success">
          <span class="font-semibold">GST Tax Invoice PDF emailed to customer &amp; archived in GSTR-1 export.</span>
          <button type="button" class="i-reset underline font-bold">Dismiss</button>
        </div>
        <div id="is-error" class="hidden bg-error-soft border border-error/30 rounded-xl p-4 flex items-center justify-between text-xs text-error-dark">
          <span class="font-semibold">Duplicate invoice number blocked by sequential series lock.</span>
          <button type="button" class="i-reset underline font-bold">Dismiss</button>
        </div>
        <div id="is-denied" class="hidden bg-surface-card border border-error/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-1">Access Denied</strong>GST Invoice management permission required.</div>
        <div id="is-expired" class="hidden bg-surface-card border border-warning/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-2">Session Expired</strong><a href="../admin-login-desktop/AdminLoginDesktop.html" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold inline-flex items-center">Sign In Again</a></div>
      </section>

      <main id="i-main" class="p-6 flex flex-col gap-5">
        <!-- LIST -->
        <section id="iview-list" class="iv-panel bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm">
          <div class="px-5 py-3.5 border-b border-outline-variant flex items-center justify-between text-xs">
            <h2 class="font-headline text-sm font-bold text-navy">GST Tax Invoices &amp; Credit Notes</h2>
            <button type="button" class="min-h-9 px-3 rounded-lg border border-navy text-navy font-semibold">Export GSTR-1 CSV</button>
          </div>
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
              <thead>
                <tr class="bg-navy text-on-navy">
                  <th class="bg-navy px-4 py-3 font-semibold">Invoice No.</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Order / Customer</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Type</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Taxable Value</th>
                  <th class="bg-navy px-4 py-3 font-semibold">CGST / SGST / IGST</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Grand Total</th>
                  <th class="bg-navy px-4 py-3 font-semibold text-right">Actions</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline-variant">
                <tr class="hover:bg-surface/70">
                  <td class="px-4 py-3 font-mono font-bold text-navy">RRE/26-27/1042</td>
                  <td class="px-4 py-3">#RR-8492 • Cdr. Vikram Singh (MH)</td>
                  <td class="px-4 py-3"><span class="px-2 py-0.5 rounded bg-success-soft text-success font-semibold">Tax Invoice</span></td>
                  <td class="px-4 py-3">₹2,076.27</td>
                  <td class="px-4 py-3">CGST ₹186.86 + SGST ₹186.86</td>
                  <td class="px-4 py-3 font-bold text-navy">₹2,450.00</td>
                  <td class="px-4 py-3 text-right space-x-2">
                    <button type="button" class="i-go-preview text-info-dark underline font-semibold">View / Print</button>
                    <button type="button" class="i-email-btn text-navy underline font-semibold">Email PDF</button>
                  </td>
                </tr>
                <tr class="hover:bg-surface/70">
                  <td class="px-4 py-3 font-mono font-bold text-navy">RRE/26-27/1041</td>
                  <td class="px-4 py-3">#RR-8490 • Capt. S. Rawat (DL)</td>
                  <td class="px-4 py-3"><span class="px-2 py-0.5 rounded bg-success-soft text-success font-semibold">Tax Invoice</span></td>
                  <td class="px-4 py-3">₹3,220.34</td>
                  <td class="px-4 py-3">IGST (18%) ₹579.66</td>
                  <td class="px-4 py-3 font-bold text-navy">₹3,800.00</td>
                  <td class="px-4 py-3 text-right space-x-2">
                    <button type="button" class="i-go-preview text-info-dark underline font-semibold">View / Print</button>
                  </td>
                </tr>
                <tr class="hover:bg-surface/70">
                  <td class="px-4 py-3 font-mono font-bold text-error-dark">CN/26-27/0089</td>
                  <td class="px-4 py-3">#RR-8483 • Capt. M. Deshmukh</td>
                  <td class="px-4 py-3"><span class="px-2 py-0.5 rounded bg-info-soft text-info-dark font-semibold">Credit Note</span></td>
                  <td class="px-4 py-3">-₹1,228.81</td>
                  <td class="px-4 py-3">CGST -₹110.59 + SGST -₹110.59</td>
                  <td class="px-4 py-3 font-bold text-error-dark">-₹1,450.00</td>
                  <td class="px-4 py-3 text-right space-x-2">
                    <button type="button" class="i-go-preview text-info-dark underline font-semibold">View PDF</button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>

        <!-- PREVIEW -->
        <section id="iview-preview" class="iv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-6 max-w-4xl flex flex-col gap-5 text-xs">
          <div class="flex items-start justify-between border-b border-outline-variant pb-4">
            <div class="flex items-center gap-3">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-12 w-12 object-contain rounded border border-outline-variant">
              <div>
                <h2 class="font-headline text-lg font-bold text-navy">RR ENTERPRISES — TAX INVOICE</h2>
                <p class="text-on-surface-variant">Colaba Causeway, Mumbai 400005 • GSTIN: <strong>27AABCR1234F1Z5</strong></p>
              </div>
            </div>
            <div class="text-right">
              <strong class="font-mono text-navy text-sm block">RRE/26-27/1042</strong>
              <span class="text-on-surface-variant">Date: 06 Dec 2026 • Place of Supply: Maharashtra (27)</span>
            </div>
          </div>

          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="bg-navy text-on-navy">
                <th class="bg-navy px-3 py-2">Description</th>
                <th class="bg-navy px-3 py-2">HSN</th>
                <th class="bg-navy px-3 py-2">Qty</th>
                <th class="bg-navy px-3 py-2">Taxable</th>
                <th class="bg-navy px-3 py-2">CGST 9%</th>
                <th class="bg-navy px-3 py-2">SGST 9%</th>
                <th class="bg-navy px-3 py-2 text-right">Total</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
              <tr>
                <td class="px-3 py-2.5 font-semibold text-navy">Commander Gold Lace Epaulettes</td>
                <td class="px-3 py-2.5 font-mono">6217</td>
                <td class="px-3 py-2.5">1</td>
                <td class="px-3 py-2.5">₹1,050.85</td>
                <td class="px-3 py-2.5">₹94.58</td>
                <td class="px-3 py-2.5">₹94.58</td>
                <td class="px-3 py-2.5 text-right font-bold">₹1,240.00</td>
              </tr>
              <tr>
                <td class="px-3 py-2.5 font-semibold text-navy">Naval Officer Peak Cap (White)</td>
                <td class="px-3 py-2.5 font-mono">6505</td>
                <td class="px-3 py-2.5">1</td>
                <td class="px-3 py-2.5">₹1,025.42</td>
                <td class="px-3 py-2.5">₹92.29</td>
                <td class="px-3 py-2.5">₹92.29</td>
                <td class="px-3 py-2.5 text-right font-bold">₹1,210.00</td>
              </tr>
            </tbody>
          </table>

          <div class="flex items-center justify-between pt-3 border-t border-outline-variant">
            <span class="text-on-surface-variant">Amount in Words: <strong>Rupees Two Thousand Four Hundred Fifty Only</strong></span>
            <div class="flex gap-2">
              <button type="button" class="min-h-[44px] px-4 rounded-lg border border-navy text-navy font-semibold">Download PDF</button>
              <button type="button" class="i-email-btn min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Email to Customer</button>
            </div>
          </div>
        </section>

        <!-- SERIES -->
        <section id="iview-series" class="iv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-5 max-w-xl flex flex-col gap-4 text-xs">
          <h2 class="font-headline text-base font-bold text-navy">Invoice Numbering Series</h2>
          <div class="grid grid-cols-2 gap-3">
            <div><label class="block font-semibold text-navy mb-1">Tax Invoice Prefix</label><input type="text" value="RRE/26-27/" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
            <div><label class="block font-semibold text-navy mb-1">Next Sequence</label><input type="number" value="1043" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
          </div>
          <button type="button" class="i-email-btn self-end min-h-[44px] px-5 rounded-lg bg-gold text-on-gold font-bold">Save Series</button>
        </section>
      </main>
    </div>
  </div>

  <script>
    (function () {
      const sb = document.getElementById('admin-sidebar');
      document.getElementById('sidebar-toggle').addEventListener('click', () => sb.classList.toggle('is-collapsed'));
      const views = document.querySelectorAll('.iv-panel');
      const btns = document.querySelectorAll('.iv-btn');
      function showView(v) {
        views.forEach(p => p.classList.toggle('hidden', p.id !== 'iview-' + v));
        btns.forEach(b => {
          const on = b.dataset.iview === v;
          b.classList.toggle('bg-navy', on); b.classList.toggle('text-on-navy', on);
          b.classList.toggle('bg-surface', !on); b.classList.toggle('text-navy', !on);
        });
      }
      btns.forEach(b => b.addEventListener('click', () => showView(b.dataset.iview)));
      document.querySelectorAll('.i-go-preview').forEach(b => b.addEventListener('click', () => showView('preview')));

      const main = document.getElementById('i-main');
      const box = document.getElementById('i-state-box');
      const sBtns = document.querySelectorAll('.is-btn');
      function setState(st) {
        sBtns.forEach(b => {
          const on = b.dataset.istate === st;
          b.classList.toggle('bg-gold', on); b.classList.toggle('text-on-gold', on);
          b.classList.toggle('bg-surface', !on); b.classList.toggle('text-navy', !on);
        });
        ['loading','empty','success','error','denied','expired'].forEach(k => document.getElementById('is-' + k).classList.add('hidden'));
        if (st === 'normal') { box.classList.add('hidden'); main.classList.remove('hidden'); }
        else {
          box.classList.remove('hidden');
          document.getElementById('is-' + st).classList.remove('hidden');
          main.classList.toggle('hidden', st !== 'success' && st !== 'error');
        }
      }
      sBtns.forEach(b => b.addEventListener('click', () => setState(b.dataset.istate)));
      document.querySelectorAll('.i-reset').forEach(b => b.addEventListener('click', () => setState('normal')));
      document.querySelectorAll('.i-email-btn').forEach(b => b.addEventListener('click', () => setState('success')));
      document.getElementById('inv-gen-btn').addEventListener('click', () => setState('success'));
    })();
  </script>


</body></html>