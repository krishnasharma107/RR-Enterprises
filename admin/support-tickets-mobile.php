<?php $pageTitle = 'Support &amp; Enquiries — RR Enterprises Admin'; ?>
<?php include __DIR__ . '/../includes/admin/head-mobile-2.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-20 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">
    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm px-3 py-2 flex items-center justify-between gap-2">
      <div class="flex items-center gap-2 min-w-0">
        <button type="button" id="msp-drawer-open" aria-label="Open menu" class="w-11 h-11 rounded-lg text-navy inline-flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">menu</span></button>
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-8 w-8 rounded object-contain shrink-0">
        <span class="font-headline text-xs font-bold text-navy uppercase truncate">Support</span>
      </div>
      <div class="flex items-center gap-1.5 shrink-0">
        <span class="px-2 py-0.5 rounded-full bg-gold-soft text-gold-dark text-[10px] font-bold">Demo data</span>
        <button type="button" data-mspview="create" class="mspv-btn min-h-[44px] px-3 rounded-lg bg-gold text-on-gold text-xs font-bold">+ Ticket</button>
      </div>
    </header>

    <div id="msp-drawer" class="hidden fixed inset-0 z-50" role="dialog" aria-modal="true" aria-label="Admin Navigation Drawer">
      <div id="msp-drawer-backdrop" class="fixed inset-0 bg-navy/60"></div>
      <nav class="relative w-72 max-w-[85vw] h-full bg-navy text-on-navy p-4 flex flex-col gap-2 overflow-y-auto">
        <div class="flex items-center justify-between border-b border-on-navy/15 pb-3"><span class="font-headline text-xs font-bold text-gold uppercase">Admin Panel</span><button type="button" id="msp-drawer-close" aria-label="Close menu" class="w-11 h-11 rounded-lg text-on-navy inline-flex items-center justify-center"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">close</span></button></div>
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Dashboard</a>
        <a href="../admin-banners-mobile/AdminBannersMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Banners &amp; Homepage</a>
        <a href="../admin-reviews-mobile/AdminReviewsMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Reviews</a>
        <a href="../admin-media-mobile/AdminMediaMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Media Library</a>
        <a href="../admin-notifications-mobile/AdminNotificationsMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Notifications</a>
        <a href="../admin-activity-mobile/AdminActivityMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Activity Center</a>
        <a href="support.php" class="min-h-[44px] px-3 rounded-lg bg-gold text-on-gold font-bold flex items-center text-xs">Support &amp; Enquiries</a>
        <a href="../admin-pages-mobile/AdminPagesMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Pages &amp; Policies</a>
        <a href="../admin-seo-mobile/AdminSeoMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">SEO Manager</a>
        <a href="../admin-login-mobile/AdminLoginMobile.html" class="mt-auto min-h-[44px] px-3 rounded-lg bg-error text-on-error font-bold flex items-center text-xs">Logout</a>
      </nav>
    </div>

    <div class="px-3 pt-2 flex items-center justify-between gap-2 text-[11px]">
      <span class="px-2 py-0.5 rounded bg-info-soft text-info-dark font-semibold">RBAC: Support Lead</span>
      <span class="text-on-surface-variant">PII masked</span>
    </div>

    <section class="px-3 pt-2 flex items-center gap-1.5 overflow-x-auto text-[11px]">
      <button type="button" data-mspview="tickets" class="mspv-btn min-h-[44px] px-3 rounded-full bg-navy text-on-navy font-semibold whitespace-nowrap">Tickets (24)</button>
      <button type="button" data-mspview="enquiries" class="mspv-btn min-h-[44px] px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Enquiries (11)</button>
      <button type="button" data-mspview="detail" class="mspv-btn min-h-[44px] px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Thread</button>
      <button type="button" data-mspview="create" class="mspv-btn min-h-[44px] px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Reply</button>
    </section>

    <section class="px-3 pt-2 flex items-center gap-1.5 overflow-x-auto text-[11px]">
      <button type="button" data-mspstate="normal" class="msps-btn min-h-9 px-2.5 rounded-lg bg-gold text-on-gold font-bold whitespace-nowrap">Active</button>
      <button type="button" data-mspstate="loading" class="msps-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Loading</button>
      <button type="button" data-mspstate="empty" class="msps-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Empty</button>
      <button type="button" data-mspstate="success" class="msps-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Success</button>
      <button type="button" data-mspstate="error" class="msps-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Error</button>
      <button type="button" data-mspstate="denied" class="msps-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Denied</button>
      <button type="button" data-mspstate="expired" class="msps-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Expired</button>
    </section>

    <section id="msp-state-box" class="hidden px-3 pt-3 text-xs">
      <div id="msps-loading" class="hidden h-40 bg-surface-card border border-outline-variant rounded-xl animate-pulse"></div>
      <div id="msps-empty" class="hidden bg-surface-card border border-outline-variant rounded-xl p-6 text-center"><strong class="text-navy block mb-1">No Open Tickets</strong><button type="button" class="msp-reset mt-2 min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Reset</button></div>
      <div id="msps-success" class="hidden bg-success-soft border border-success/30 rounded-xl p-3 flex items-center justify-between text-success font-semibold"><span>Reply sent.</span><button type="button" class="msp-reset underline">Dismiss</button></div>
      <div id="msps-error" class="hidden bg-error-soft border border-error/30 rounded-xl p-3 flex items-center justify-between text-error-dark font-semibold"><span>Message cannot be empty.</span><button type="button" class="msp-reset underline">Dismiss</button></div>
      <div id="msps-denied" class="hidden bg-surface-card border border-error/40 rounded-xl p-6 text-center"><strong class="text-navy block mb-1">Access Denied</strong>Support Desk role required.</div>
      <div id="msps-expired" class="hidden bg-surface-card border border-warning/40 rounded-xl p-6 text-center"><strong class="text-navy block mb-2">Session Expired</strong><a href="../admin-login-mobile/AdminLoginMobile.html" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold inline-flex items-center">Sign In Again</a></div>
    </section>

    <main id="msp-main" class="p-3 flex flex-col gap-3 text-xs">
      <section id="mspview-tickets" class="mspv-panel flex flex-col gap-3">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-2">
          <input type="search" placeholder="Search ticket ID or masked email..." aria-label="Search tickets" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3 text-xs">
          <div class="grid grid-cols-2 gap-2">
            <select aria-label="Status" class="min-h-[44px] rounded-lg border border-outline-variant px-2 text-xs"><option>All Status</option><option>Open</option><option>Resolved</option></select>
            <select aria-label="Priority" class="min-h-[44px] rounded-lg border border-outline-variant px-2 text-xs"><option>All Priority</option><option>High SLA</option></select>
          </div>
        </div>

        <article class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex flex-col gap-2">
          <div class="flex justify-between items-start gap-2">
            <div><strong class="text-navy block">#TCK-3104 • Size Exchange</strong><span class="text-on-surface-variant">K*** Menon • +91 98*** ***14</span></div>
            <span class="inline-flex items-center whitespace-nowrap px-2 py-0.5 rounded bg-error-soft text-error-dark font-semibold">High SLA</span>
          </div>
          <p class="text-on-surface">Order #RRE-49088 • Peak Cap 56cm → 58cm</p>
          <div class="flex justify-between pt-2 border-t border-outline-variant font-semibold">
            <button type="button" class="msp-go-detail text-navy underline">Thread</button>
            <button type="button" class="msp-go-reply text-info-dark underline">Reply</button>
            <button type="button" data-mspconfirm="Resolve #TCK-3104?" class="msp-confirm-trigger text-success underline">Resolve</button>
          </div>
        </article>

        <div class="flex items-center justify-between bg-surface-card border border-outline-variant rounded-xl px-3 py-2">
          <span class="text-on-surface-variant">Page 1 of 12</span>
          <div class="flex gap-1.5">
            <button type="button" class="min-h-[44px] px-3 rounded-lg border border-outline-variant text-on-surface-variant" disabled>Prev</button>
            <button type="button" class="min-h-[44px] px-3 rounded-lg bg-navy text-on-navy font-bold">Next</button>
          </div>
        </div>
      </section>

      <section id="mspview-enquiries" class="mspv-panel hidden flex flex-col gap-3">
        <article class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex flex-col gap-2">
          <div class="flex justify-between items-start gap-2">
            <div><strong class="text-navy block">#ENQ-904 • Custom Epaulette Crest</strong><span class="text-on-surface-variant">Capt. P*** Rao • +91 99*** ***21</span></div>
            <span class="inline-flex items-center whitespace-nowrap px-2 py-0.5 rounded bg-gold-soft text-gold-dark font-semibold">New</span>
          </div>
          <p class="text-on-surface">30 pairs of custom embroidered shoulder slides for cadet batch.</p>
          <div class="flex justify-between pt-2 border-t border-outline-variant font-semibold">
            <button type="button" class="msp-go-reply text-info-dark underline">Reply</button>
            <button type="button" data-mspconfirm="Convert #ENQ-904 to Ticket?" class="msp-confirm-trigger text-success underline">Convert</button>
          </div>
        </article>
      </section>

      <section id="mspview-detail" class="mspv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3">
        <strong class="text-navy text-sm">#TCK-3104 • Size Exchange</strong>
        <div class="p-3 rounded-lg bg-surface border border-outline-variant">Customer: Need 58cm before Monday parade.</div>
        <div class="p-3 rounded-lg bg-info-soft/50 border border-info/20">Staff: Delhivery pickup scheduled.</div>
        <button type="button" class="msp-go-reply min-h-[44px] rounded-lg bg-gold text-on-gold font-bold">Reply to Customer</button>
      </section>

      <section id="mspview-create" class="mspv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3">
        <h2 class="font-headline text-base font-bold text-navy">Send Support Reply</h2>
        <select aria-label="Status" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm"><option>Pending Customer</option><option>Resolved</option></select>
        <textarea rows="4" aria-label="Message" class="rounded-lg border border-outline-variant p-3 text-sm">Reverse pickup scheduled for tomorrow morning.</textarea>
        <button type="button" class="msp-save-btn min-h-[44px] rounded-lg bg-gold text-on-gold font-bold">Send Reply</button>
      </section>
    </main>

    <nav aria-label="Admin Mobile Navigation" style="padding-bottom: env(safe-area-inset-bottom, 0px);" class="fixed bottom-0 inset-x-0 z-40 bg-navy text-on-navy border-t border-gold/40 shadow-lg">
      <div class="grid grid-cols-5">
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">dashboard</span><span class="text-[11px]">Dashboard</span></a>
        <a href="../admin-orders-mobile/AdminOrdersMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">shopping_bag</span><span class="text-[11px]">Orders</span></a>
        <a href="../admin-products-mobile/AdminProductsMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">inventory_2</span><span class="text-[11px]">Products</span></a>
        <a href="../admin-notifications-mobile/AdminNotificationsMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">notifications</span><span class="text-[11px]">Alerts</span></a>
        <button type="button" id="msp-bottom-more" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-gold font-bold"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">menu</span><span class="text-[11px]">More</span></button>
      </div>
    </nav>
  </div>

  <div id="msp-confirm-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="Confirm Action">
    <div class="fixed inset-0 bg-navy/60" id="msp-confirm-backdrop"></div>
    <div class="relative bg-surface-card border border-outline-variant rounded-xl w-full max-w-sm p-4 flex flex-col gap-3 text-xs">
      <strong class="text-navy text-sm">Confirm Action</strong>
      <p id="msp-confirm-msg" class="text-on-surface-variant"></p>
      <div class="flex justify-end gap-2">
        <button type="button" id="msp-confirm-cancel" class="min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy font-semibold">Cancel</button>
        <button type="button" id="msp-confirm-ok" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Confirm</button>
      </div>
    </div>
  </div>

  <script>
    (function () {
      const dr = document.getElementById('msp-drawer');
      document.getElementById('msp-drawer-open').addEventListener('click', () => dr.classList.remove('hidden'));
      document.getElementById('msp-bottom-more').addEventListener('click', () => dr.classList.remove('hidden'));
      document.getElementById('msp-drawer-close').addEventListener('click', () => dr.classList.add('hidden'));
      document.getElementById('msp-drawer-backdrop').addEventListener('click', () => dr.classList.add('hidden'));
      const views = document.querySelectorAll('.mspv-panel'), btns = document.querySelectorAll('.mspv-btn');
      function showView(v) {
        views.forEach(p => p.classList.toggle('hidden', p.id !== 'mspview-' + v));
        btns.forEach(x => { const on = x.dataset.mspview === v; x.classList.toggle('bg-navy', on); x.classList.toggle('text-on-navy', on); x.classList.toggle('bg-surface-card', !on); x.classList.toggle('text-navy', !on); });
      }
      btns.forEach(b => b.addEventListener('click', () => showView(b.dataset.mspview)));
      document.querySelectorAll('.msp-go-detail').forEach(b => b.addEventListener('click', () => showView('detail')));
      document.querySelectorAll('.msp-go-reply').forEach(b => b.addEventListener('click', () => showView('create')));
      const main = document.getElementById('msp-main'), box = document.getElementById('msp-state-box'), sBtns = document.querySelectorAll('.msps-btn');
      function setState(st) {
        sBtns.forEach(b => { const on = b.dataset.mspstate === st; b.classList.toggle('bg-gold', on); b.classList.toggle('text-on-gold', on); b.classList.toggle('bg-surface-card', !on); b.classList.toggle('text-navy', !on); });
        ['loading','empty','success','error','denied','expired'].forEach(k => document.getElementById('msps-' + k).classList.add('hidden'));
        if (st === 'normal') { box.classList.add('hidden'); main.classList.remove('hidden'); }
        else { box.classList.remove('hidden'); document.getElementById('msps-' + st).classList.remove('hidden'); main.classList.toggle('hidden', st !== 'success' && st !== 'error'); }
      }
      sBtns.forEach(b => b.addEventListener('click', () => setState(b.dataset.mspstate)));
      document.querySelectorAll('.msp-reset').forEach(b => b.addEventListener('click', () => { setState('normal'); showView('tickets'); }));
      document.querySelector('.msp-save-btn').addEventListener('click', () => { setState('success'); showView('tickets'); });
      const modal = document.getElementById('msp-confirm-modal'), msg = document.getElementById('msp-confirm-msg');
      document.querySelectorAll('.msp-confirm-trigger').forEach(b => b.addEventListener('click', () => { msg.textContent = b.dataset.mspconfirm; modal.classList.remove('hidden'); }));
      document.getElementById('msp-confirm-cancel').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('msp-confirm-backdrop').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('msp-confirm-ok').addEventListener('click', () => { modal.classList.add('hidden'); setState('success'); });
    })();
  </script>


</body></html>