<?php $pageTitle = 'Notifications — RR Enterprises Admin'; ?>
<?php include __DIR__ . '/../includes/admin/head-mobile-2.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-20 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">
    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm px-3 py-2 flex items-center justify-between gap-2">
      <div class="flex items-center gap-2 min-w-0">
        <button type="button" id="mnt-drawer-open" aria-label="Open menu" class="w-11 h-11 rounded-lg text-navy inline-flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">menu</span></button>
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-8 w-8 rounded object-contain shrink-0">
        <span class="font-headline text-xs font-bold text-navy uppercase truncate">Alerts</span>
      </div>
      <div class="flex items-center gap-1.5 shrink-0">
        <span class="px-2 py-0.5 rounded-full bg-gold-soft text-gold-dark text-[10px] font-bold">Demo data</span>
        <button type="button" data-mntview="create" class="mntv-btn min-h-[44px] px-3 rounded-lg bg-gold text-on-gold text-xs font-bold">+ Rule</button>
      </div>
    </header>

    <div id="mnt-drawer" class="hidden fixed inset-0 z-50" role="dialog" aria-modal="true" aria-label="Admin Navigation Drawer">
      <div id="mnt-drawer-backdrop" class="fixed inset-0 bg-navy/60"></div>
      <nav class="relative w-72 max-w-[85vw] h-full bg-navy text-on-navy p-4 flex flex-col gap-2 overflow-y-auto">
        <div class="flex items-center justify-between border-b border-on-navy/15 pb-3"><span class="font-headline text-xs font-bold text-gold uppercase">Admin Panel</span><button type="button" id="mnt-drawer-close" aria-label="Close menu" class="w-11 h-11 rounded-lg text-on-navy inline-flex items-center justify-center"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">close</span></button></div>
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Dashboard</a>
        <a href="../admin-banners-mobile/AdminBannersMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Banners &amp; Homepage</a>
        <a href="../admin-reviews-mobile/AdminReviewsMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Reviews</a>
        <a href="../admin-media-mobile/AdminMediaMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Media Library</a>
        <a href="notifications.php" class="min-h-[44px] px-3 rounded-lg bg-gold text-on-gold font-bold flex items-center text-xs">Notifications</a>
        <a href="../admin-activity-mobile/AdminActivityMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Activity Center</a>
        <a href="../admin-support-mobile/AdminSupportMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Support &amp; Enquiries</a>
        <a href="../admin-pages-mobile/AdminPagesMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Pages &amp; Policies</a>
        <a href="../admin-seo-mobile/AdminSeoMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">SEO Manager</a>
        <a href="../admin-login-mobile/AdminLoginMobile.html" class="mt-auto min-h-[44px] px-3 rounded-lg bg-error text-on-error font-bold flex items-center text-xs">Logout</a>
      </nav>
    </div>

    <div class="px-3 pt-2 flex items-center justify-between gap-2 text-[11px]">
      <span class="px-2 py-0.5 rounded bg-info-soft text-info-dark font-semibold">RBAC: Scoped Staff</span>
      <span class="text-on-surface-variant">18 unread alerts</span>
    </div>

    <section class="px-3 pt-2 flex items-center gap-1.5 overflow-x-auto text-[11px]">
      <button type="button" data-mntview="list" class="mntv-btn min-h-[44px] px-3 rounded-full bg-navy text-on-navy font-semibold whitespace-nowrap">Alerts (18)</button>
      <button type="button" data-mntview="detail" class="mntv-btn min-h-[44px] px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Detail</button>
      <button type="button" data-mntview="create" class="mntv-btn min-h-[44px] px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Add / Edit Rule</button>
    </section>

    <section class="px-3 pt-2 flex items-center gap-1.5 overflow-x-auto text-[11px]">
      <button type="button" data-mntstate="normal" class="mnts-btn min-h-9 px-2.5 rounded-lg bg-gold text-on-gold font-bold whitespace-nowrap">Active</button>
      <button type="button" data-mntstate="loading" class="mnts-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Loading</button>
      <button type="button" data-mntstate="empty" class="mnts-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Empty</button>
      <button type="button" data-mntstate="success" class="mnts-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Success</button>
      <button type="button" data-mntstate="error" class="mnts-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Error</button>
      <button type="button" data-mntstate="denied" class="mnts-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Denied</button>
      <button type="button" data-mntstate="expired" class="mnts-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Expired</button>
    </section>

    <section id="mnt-state-box" class="hidden px-3 pt-3 text-xs">
      <div id="mnts-loading" class="hidden h-40 bg-surface-card border border-outline-variant rounded-xl animate-pulse"></div>
      <div id="mnts-empty" class="hidden bg-surface-card border border-outline-variant rounded-xl p-6 text-center"><strong class="text-navy block mb-1">All Caught Up</strong><button type="button" class="mnt-reset mt-2 min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Show All</button></div>
      <div id="mnts-success" class="hidden bg-success-soft border border-success/30 rounded-xl p-3 flex items-center justify-between text-success font-semibold"><span>Notification updated.</span><button type="button" class="mnt-reset underline">Dismiss</button></div>
      <div id="mnts-error" class="hidden bg-error-soft border border-error/30 rounded-xl p-3 flex items-center justify-between text-error-dark font-semibold"><span>Select at least one channel.</span><button type="button" class="mnt-reset underline">Dismiss</button></div>
      <div id="mnts-denied" class="hidden bg-surface-card border border-error/40 rounded-xl p-6 text-center"><strong class="text-navy block mb-1">Access Denied</strong>Super Admin permission required.</div>
      <div id="mnts-expired" class="hidden bg-surface-card border border-warning/40 rounded-xl p-6 text-center"><strong class="text-navy block mb-2">Session Expired</strong><a href="../admin-login-mobile/AdminLoginMobile.html" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold inline-flex items-center">Sign In Again</a></div>
    </section>

    <main id="mnt-main" class="p-3 flex flex-col gap-3 text-xs">
      <section id="mntview-list" class="mntv-panel flex flex-col gap-3">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-2">
          <input type="search" placeholder="Search alerts or order ID..." aria-label="Search notifications" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3 text-xs">
          <div class="flex gap-2">
            <select aria-label="Category" class="flex-1 min-h-[44px] rounded-lg border border-outline-variant px-2 text-xs"><option>All Categories</option><option>Critical Stock</option><option>B2B Bulk</option></select>
            <button type="button" data-mntconfirm="Mark all 18 alerts as read?" class="mnt-confirm-trigger min-h-[44px] px-3 rounded-lg border border-outline-variant text-navy font-semibold">Mark All Read</button>
          </div>
        </div>

        <article class="bg-error-soft/50 border border-error/30 rounded-xl p-3.5 flex flex-col gap-2">
          <div class="flex justify-between items-start gap-2">
            <strong class="text-navy">Low Stock: Indian Navy Peak Cap (58cm)</strong>
            <span class="inline-flex items-center whitespace-nowrap px-2 py-0.5 rounded bg-error text-on-error font-bold">Critical</span>
          </div>
          <p class="text-on-surface">Only 3 units remaining • 12 mins ago</p>
          <div class="flex justify-between pt-2 border-t border-error/20 font-semibold">
            <button type="button" class="mnt-go-detail text-navy underline">Detail</button>
            <button type="button" data-mntconfirm="Dismiss alert #ALT-902?" class="mnt-confirm-trigger text-error-dark underline">Dismiss</button>
          </div>
        </article>

        <article class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex flex-col gap-2">
          <div class="flex justify-between items-start gap-2">
            <strong class="text-navy">Bulk Enquiry #BLK-219 • Kochi Naval</strong>
            <span class="inline-flex items-center whitespace-nowrap px-2 py-0.5 rounded bg-info-soft text-info-dark font-bold">B2B</span>
          </div>
          <p class="text-on-surface-variant">120 sets requested • c***@academy.in • 38 mins ago</p>
          <div class="flex justify-between pt-2 border-t border-outline-variant font-semibold">
            <button type="button" class="mnt-go-detail text-navy underline">Detail</button>
            <button type="button" data-mntconfirm="Mark #ALT-901 as read?" class="mnt-confirm-trigger text-info-dark underline">Mark Read</button>
          </div>
        </article>

        <div class="flex items-center justify-between bg-surface-card border border-outline-variant rounded-xl px-3 py-2">
          <span class="text-on-surface-variant">Page 1 of 6</span>
          <div class="flex gap-1.5">
            <button type="button" class="min-h-[44px] px-3 rounded-lg border border-outline-variant text-on-surface-variant" disabled>Prev</button>
            <button type="button" class="min-h-[44px] px-3 rounded-lg bg-navy text-on-navy font-bold">Next</button>
          </div>
        </div>
      </section>

      <section id="mntview-detail" class="mntv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3">
        <strong class="text-navy text-sm">Alert #ALT-902 • Low Stock</strong>
        <p class="text-on-surface">Available stock dropped to 3 units for SKU RR-NAVY-CAP-58 following Order #RRE-49108.</p>
        <a href="../admin-inventory-mobile/AdminInventoryMobile.html" class="min-h-[44px] rounded-lg bg-gold text-on-gold font-bold inline-flex items-center justify-center">Open Inventory</a>
      </section>

      <section id="mntview-create" class="mntv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3">
        <h2 class="font-headline text-base font-bold text-navy">Add / Edit Alert Rule</h2>
        <input type="text" value="Critical Low Stock Alert" aria-label="Rule name" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm">
        <select aria-label="Channel" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm"><option>In-App + Email</option><option>In-App Only</option></select>
        <button type="button" class="mnt-save-btn min-h-[44px] rounded-lg bg-gold text-on-gold font-bold">Save Rule</button>
      </section>
    </main>

    <nav aria-label="Admin Mobile Navigation" style="padding-bottom: env(safe-area-inset-bottom, 0px);" class="fixed bottom-0 inset-x-0 z-40 bg-navy text-on-navy border-t border-gold/40 shadow-lg">
      <div class="grid grid-cols-5">
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">dashboard</span><span class="text-[11px]">Dashboard</span></a>
        <a href="../admin-orders-mobile/AdminOrdersMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">shopping_bag</span><span class="text-[11px]">Orders</span></a>
        <a href="../admin-products-mobile/AdminProductsMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">inventory_2</span><span class="text-[11px]">Products</span></a>
        <a href="notifications.php" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-gold font-bold"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">notifications</span><span class="text-[11px]">Alerts</span></a>
        <button type="button" id="mnt-bottom-more" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">menu</span><span class="text-[11px]">More</span></button>
      </div>
    </nav>
  </div>

  <div id="mnt-confirm-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="Confirm Action">
    <div class="fixed inset-0 bg-navy/60" id="mnt-confirm-backdrop"></div>
    <div class="relative bg-surface-card border border-outline-variant rounded-xl w-full max-w-sm p-4 flex flex-col gap-3 text-xs">
      <strong class="text-navy text-sm">Confirm Action</strong>
      <p id="mnt-confirm-msg" class="text-on-surface-variant"></p>
      <div class="flex justify-end gap-2">
        <button type="button" id="mnt-confirm-cancel" class="min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy font-semibold">Cancel</button>
        <button type="button" id="mnt-confirm-ok" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Confirm</button>
      </div>
    </div>
  </div>

  <script>
    (function () {
      const dr = document.getElementById('mnt-drawer');
      document.getElementById('mnt-drawer-open').addEventListener('click', () => dr.classList.remove('hidden'));
      document.getElementById('mnt-bottom-more').addEventListener('click', () => dr.classList.remove('hidden'));
      document.getElementById('mnt-drawer-close').addEventListener('click', () => dr.classList.add('hidden'));
      document.getElementById('mnt-drawer-backdrop').addEventListener('click', () => dr.classList.add('hidden'));
      const views = document.querySelectorAll('.mntv-panel'), btns = document.querySelectorAll('.mntv-btn');
      function showView(v) {
        views.forEach(p => p.classList.toggle('hidden', p.id !== 'mntview-' + v));
        btns.forEach(x => { const on = x.dataset.mntview === v; x.classList.toggle('bg-navy', on); x.classList.toggle('text-on-navy', on); x.classList.toggle('bg-surface-card', !on); x.classList.toggle('text-navy', !on); });
      }
      btns.forEach(b => b.addEventListener('click', () => showView(b.dataset.mntview)));
      document.querySelectorAll('.mnt-go-detail').forEach(b => b.addEventListener('click', () => showView('detail')));
      const main = document.getElementById('mnt-main'), box = document.getElementById('mnt-state-box'), sBtns = document.querySelectorAll('.mnts-btn');
      function setState(st) {
        sBtns.forEach(b => { const on = b.dataset.mntstate === st; b.classList.toggle('bg-gold', on); b.classList.toggle('text-on-gold', on); b.classList.toggle('bg-surface-card', !on); b.classList.toggle('text-navy', !on); });
        ['loading','empty','success','error','denied','expired'].forEach(k => document.getElementById('mnts-' + k).classList.add('hidden'));
        if (st === 'normal') { box.classList.add('hidden'); main.classList.remove('hidden'); }
        else { box.classList.remove('hidden'); document.getElementById('mnts-' + st).classList.remove('hidden'); main.classList.toggle('hidden', st !== 'success' && st !== 'error'); }
      }
      sBtns.forEach(b => b.addEventListener('click', () => setState(b.dataset.mntstate)));
      document.querySelectorAll('.mnt-reset').forEach(b => b.addEventListener('click', () => { setState('normal'); showView('list'); }));
      document.querySelector('.mnt-save-btn').addEventListener('click', () => { setState('success'); showView('list'); });
      const modal = document.getElementById('mnt-confirm-modal'), msg = document.getElementById('mnt-confirm-msg');
      document.querySelectorAll('.mnt-confirm-trigger').forEach(b => b.addEventListener('click', () => { msg.textContent = b.dataset.mntconfirm; modal.classList.remove('hidden'); }));
      document.getElementById('mnt-confirm-cancel').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('mnt-confirm-backdrop').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('mnt-confirm-ok').addEventListener('click', () => { modal.classList.add('hidden'); setState('success'); });
    })();
  </script>


</body></html>