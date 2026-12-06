<?php $pageTitle = 'Activity Center — RR Enterprises Admin'; ?>
<?php include __DIR__ . '/../includes/admin/head-mobile-2.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-20 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">
    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm px-3 py-2 flex items-center justify-between gap-2">
      <div class="flex items-center gap-2 min-w-0">
        <button type="button" id="mac-drawer-open" aria-label="Open menu" class="w-11 h-11 rounded-lg text-navy inline-flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">menu</span></button>
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-8 w-8 rounded object-contain shrink-0">
        <span class="font-headline text-xs font-bold text-navy uppercase truncate">Activity</span>
      </div>
      <div class="flex items-center gap-1.5 shrink-0">
        <span class="px-2 py-0.5 rounded-full bg-gold-soft text-gold-dark text-[10px] font-bold">Demo data</span>
        <button type="button" data-macview="create" class="macv-btn min-h-[44px] px-3 rounded-lg bg-gold text-on-gold text-xs font-bold">+ Policy</button>
      </div>
    </header>

    <div id="mac-drawer" class="hidden fixed inset-0 z-50" role="dialog" aria-modal="true" aria-label="Admin Navigation Drawer">
      <div id="mac-drawer-backdrop" class="fixed inset-0 bg-navy/60"></div>
      <nav class="relative w-72 max-w-[85vw] h-full bg-navy text-on-navy p-4 flex flex-col gap-2 overflow-y-auto">
        <div class="flex items-center justify-between border-b border-on-navy/15 pb-3"><span class="font-headline text-xs font-bold text-gold uppercase">Admin Panel</span><button type="button" id="mac-drawer-close" aria-label="Close menu" class="w-11 h-11 rounded-lg text-on-navy inline-flex items-center justify-center"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">close</span></button></div>
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Dashboard</a>
        <a href="../admin-banners-mobile/AdminBannersMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Banners &amp; Homepage</a>
        <a href="../admin-reviews-mobile/AdminReviewsMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Reviews</a>
        <a href="../admin-media-mobile/AdminMediaMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Media Library</a>
        <a href="../admin-notifications-mobile/AdminNotificationsMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Notifications</a>
        <a href="activity.php" class="min-h-[44px] px-3 rounded-lg bg-gold text-on-gold font-bold flex items-center text-xs">Activity Center</a>
        <a href="../admin-support-mobile/AdminSupportMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Support &amp; Enquiries</a>
        <a href="../admin-pages-mobile/AdminPagesMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Pages &amp; Policies</a>
        <a href="../admin-seo-mobile/AdminSeoMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">SEO Manager</a>
        <a href="../admin-login-mobile/AdminLoginMobile.html" class="mt-auto min-h-[44px] px-3 rounded-lg bg-error text-on-error font-bold flex items-center text-xs">Logout</a>
      </nav>
    </div>

    <div class="px-3 pt-2 flex items-center justify-between gap-2 text-[11px]">
      <span class="px-2 py-0.5 rounded bg-info-soft text-info-dark font-semibold">RBAC: Ops Lead</span>
      <span class="text-on-surface-variant">Masked IP addresses</span>
    </div>

    <section class="px-3 pt-2 flex items-center gap-1.5 overflow-x-auto text-[11px]">
      <button type="button" data-macview="list" class="macv-btn min-h-[44px] px-3 rounded-full bg-navy text-on-navy font-semibold whitespace-nowrap">Stream (320)</button>
      <button type="button" data-macview="detail" class="macv-btn min-h-[44px] px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Event Diff</button>
      <button type="button" data-macview="create" class="macv-btn min-h-[44px] px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Retention Rule</button>
    </section>

    <section class="px-3 pt-2 flex items-center gap-1.5 overflow-x-auto text-[11px]">
      <button type="button" data-macstate="normal" class="macs-btn min-h-9 px-2.5 rounded-lg bg-gold text-on-gold font-bold whitespace-nowrap">Active</button>
      <button type="button" data-macstate="loading" class="macs-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Loading</button>
      <button type="button" data-macstate="empty" class="macs-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Empty</button>
      <button type="button" data-macstate="success" class="macs-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Success</button>
      <button type="button" data-macstate="error" class="macs-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Error</button>
      <button type="button" data-macstate="denied" class="macs-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Denied</button>
      <button type="button" data-macstate="expired" class="macs-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Expired</button>
    </section>

    <section id="mac-state-box" class="hidden px-3 pt-3 text-xs">
      <div id="macs-loading" class="hidden h-40 bg-surface-card border border-outline-variant rounded-xl animate-pulse"></div>
      <div id="macs-empty" class="hidden bg-surface-card border border-outline-variant rounded-xl p-6 text-center"><strong class="text-navy block mb-1">No Events Match</strong><button type="button" class="mac-reset mt-2 min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Reset</button></div>
      <div id="macs-success" class="hidden bg-success-soft border border-success/30 rounded-xl p-3 flex items-center justify-between text-success font-semibold"><span>Retention policy saved.</span><button type="button" class="mac-reset underline">Dismiss</button></div>
      <div id="macs-error" class="hidden bg-error-soft border border-error/30 rounded-xl p-3 flex items-center justify-between text-error-dark font-semibold"><span>Minimum 30 days required.</span><button type="button" class="mac-reset underline">Dismiss</button></div>
      <div id="macs-denied" class="hidden bg-surface-card border border-error/40 rounded-xl p-6 text-center"><strong class="text-navy block mb-1">Access Denied</strong>Operations Audit permission required.</div>
      <div id="macs-expired" class="hidden bg-surface-card border border-warning/40 rounded-xl p-6 text-center"><strong class="text-navy block mb-2">Session Expired</strong><a href="../admin-login-mobile/AdminLoginMobile.html" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold inline-flex items-center">Sign In Again</a></div>
    </section>

    <main id="mac-main" class="p-3 flex flex-col gap-3 text-xs">
      <section id="macview-list" class="macv-panel flex flex-col gap-3">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-2">
          <input type="search" placeholder="Search actor or entity ID..." aria-label="Search activity" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3 text-xs">
          <div class="flex gap-2">
            <select aria-label="Module" class="flex-1 min-h-[44px] rounded-lg border border-outline-variant px-2 text-xs"><option>All Modules</option><option>Orders</option><option>Banners</option></select>
            <button type="button" data-macconfirm="Archive logs older than 90 days?" class="mac-confirm-trigger min-h-[44px] px-3 rounded-lg border border-outline-variant text-navy font-semibold">Archive Old</button>
          </div>
        </div>

        <article class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex flex-col gap-2">
          <div class="flex justify-between items-start gap-2">
            <div><strong class="text-navy block">#ACT-4109 • Order Dispatch</strong><span class="text-on-surface-variant">R*** Verma • 103.42.***.19</span></div>
            <span class="inline-flex items-center whitespace-nowrap px-2 py-0.5 rounded bg-gold-soft text-gold-dark font-semibold">Orders</span>
          </div>
          <p class="text-on-surface">Updated #RRE-49108 to Dispatched (BlueDart AWB).</p>
          <div class="flex justify-between items-center pt-2 border-t border-outline-variant">
            <span class="text-on-surface-variant">06 Dec, 00:48 IST</span>
            <button type="button" class="mac-go-detail text-navy font-semibold underline">View Diff</button>
          </div>
        </article>

        <article class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex flex-col gap-2">
          <div class="flex justify-between items-start gap-2">
            <div><strong class="text-navy block">#ACT-4108 • Banner Published</strong><span class="text-on-surface-variant">A*** Sharma • 49.36.***.104</span></div>
            <span class="inline-flex items-center whitespace-nowrap px-2 py-0.5 rounded bg-info-soft text-info-dark font-semibold">Banners</span>
          </div>
          <p class="text-on-surface">Published Homepage Hero Slot #1.</p>
          <div class="flex justify-between items-center pt-2 border-t border-outline-variant">
            <span class="text-on-surface-variant">06 Dec, 00:15 IST</span>
            <button type="button" class="mac-go-detail text-navy font-semibold underline">View Diff</button>
          </div>
        </article>

        <div class="flex items-center justify-between bg-surface-card border border-outline-variant rounded-xl px-3 py-2">
          <span class="text-on-surface-variant">Page 1 of 107</span>
          <div class="flex gap-1.5">
            <button type="button" class="min-h-[44px] px-3 rounded-lg border border-outline-variant text-on-surface-variant" disabled>Prev</button>
            <button type="button" class="min-h-[44px] px-3 rounded-lg bg-navy text-on-navy font-bold">Next</button>
          </div>
        </div>
      </section>

      <section id="macview-detail" class="macv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3">
        <strong class="text-navy text-sm">#ACT-4109 • Payload Diff</strong>
        <div class="p-3 rounded-lg bg-error-soft/50 border border-error/20 text-on-surface"><strong class="text-error-dark block">Before:</strong>status: &#34;Packed&#34;</div>
        <div class="p-3 rounded-lg bg-success-soft border border-success/20 text-on-surface"><strong class="text-success block">After:</strong>status: &#34;Dispatched&#34; (BD77892014IN)</div>
      </section>

      <section id="macview-create" class="macv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3">
        <h2 class="font-headline text-base font-bold text-navy">Retention Policy</h2>
        <input type="number" value="180" aria-label="Retention days" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm">
        <button type="button" class="mac-save-btn min-h-[44px] rounded-lg bg-gold text-on-gold font-bold">Save Policy</button>
      </section>
    </main>

    <nav aria-label="Admin Mobile Navigation" style="padding-bottom: env(safe-area-inset-bottom, 0px);" class="fixed bottom-0 inset-x-0 z-40 bg-navy text-on-navy border-t border-gold/40 shadow-lg">
      <div class="grid grid-cols-5">
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">dashboard</span><span class="text-[11px]">Dashboard</span></a>
        <a href="../admin-orders-mobile/AdminOrdersMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">shopping_bag</span><span class="text-[11px]">Orders</span></a>
        <a href="../admin-products-mobile/AdminProductsMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">inventory_2</span><span class="text-[11px]">Products</span></a>
        <a href="../admin-notifications-mobile/AdminNotificationsMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">notifications</span><span class="text-[11px]">Alerts</span></a>
        <button type="button" id="mac-bottom-more" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-gold font-bold"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">menu</span><span class="text-[11px]">More</span></button>
      </div>
    </nav>
  </div>

  <div id="mac-confirm-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="Confirm Action">
    <div class="fixed inset-0 bg-navy/60" id="mac-confirm-backdrop"></div>
    <div class="relative bg-surface-card border border-outline-variant rounded-xl w-full max-w-sm p-4 flex flex-col gap-3 text-xs">
      <strong class="text-navy text-sm">Confirm Archive</strong>
      <p id="mac-confirm-msg" class="text-on-surface-variant"></p>
      <div class="flex justify-end gap-2">
        <button type="button" id="mac-confirm-cancel" class="min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy font-semibold">Cancel</button>
        <button type="button" id="mac-confirm-ok" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Confirm</button>
      </div>
    </div>
  </div>

  <script>
    (function () {
      const dr = document.getElementById('mac-drawer');
      document.getElementById('mac-drawer-open').addEventListener('click', () => dr.classList.remove('hidden'));
      document.getElementById('mac-bottom-more').addEventListener('click', () => dr.classList.remove('hidden'));
      document.getElementById('mac-drawer-close').addEventListener('click', () => dr.classList.add('hidden'));
      document.getElementById('mac-drawer-backdrop').addEventListener('click', () => dr.classList.add('hidden'));
      const views = document.querySelectorAll('.macv-panel'), btns = document.querySelectorAll('.macv-btn');
      function showView(v) {
        views.forEach(p => p.classList.toggle('hidden', p.id !== 'macview-' + v));
        btns.forEach(x => { const on = x.dataset.macview === v; x.classList.toggle('bg-navy', on); x.classList.toggle('text-on-navy', on); x.classList.toggle('bg-surface-card', !on); x.classList.toggle('text-navy', !on); });
      }
      btns.forEach(b => b.addEventListener('click', () => showView(b.dataset.macview)));
      document.querySelectorAll('.mac-go-detail').forEach(b => b.addEventListener('click', () => showView('detail')));
      const main = document.getElementById('mac-main'), box = document.getElementById('mac-state-box'), sBtns = document.querySelectorAll('.macs-btn');
      function setState(st) {
        sBtns.forEach(b => { const on = b.dataset.macstate === st; b.classList.toggle('bg-gold', on); b.classList.toggle('text-on-gold', on); b.classList.toggle('bg-surface-card', !on); b.classList.toggle('text-navy', !on); });
        ['loading','empty','success','error','denied','expired'].forEach(k => document.getElementById('macs-' + k).classList.add('hidden'));
        if (st === 'normal') { box.classList.add('hidden'); main.classList.remove('hidden'); }
        else { box.classList.remove('hidden'); document.getElementById('macs-' + st).classList.remove('hidden'); main.classList.toggle('hidden', st !== 'success' && st !== 'error'); }
      }
      sBtns.forEach(b => b.addEventListener('click', () => setState(b.dataset.macstate)));
      document.querySelectorAll('.mac-reset').forEach(b => b.addEventListener('click', () => { setState('normal'); showView('list'); }));
      document.querySelector('.mac-save-btn').addEventListener('click', () => { setState('success'); showView('list'); });
      const modal = document.getElementById('mac-confirm-modal'), msg = document.getElementById('mac-confirm-msg');
      document.querySelectorAll('.mac-confirm-trigger').forEach(b => b.addEventListener('click', () => { msg.textContent = b.dataset.macconfirm; modal.classList.remove('hidden'); }));
      document.getElementById('mac-confirm-cancel').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('mac-confirm-backdrop').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('mac-confirm-ok').addEventListener('click', () => { modal.classList.add('hidden'); setState('success'); });
    })();
  </script>


</body></html>