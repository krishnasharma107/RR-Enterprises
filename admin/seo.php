<?php require_once __DIR__ . '/../includes/device.php'; ?>
<?php if (rr_is_mobile()) { ?>
<?php $pageTitle = 'SEO Manager — RR Enterprises Admin'; ?>
<?php include __DIR__ . '/../includes/admin/head-mobile-1.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-20 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">
    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm px-3 py-2 flex items-center justify-between gap-2">
      <div class="flex items-center gap-2 min-w-0">
        <button type="button" id="mseo-drawer-open" aria-label="Open menu" class="w-11 h-11 rounded-lg text-navy inline-flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">menu</span></button>
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrDdLPcag8QuyqWnftJVtWoBiVEMlV93khwNyHzAu1CFpErEAO_pYpbxfqgFLotY7dxqEl291l_dvOW-AuXIOEoUllTKuW0nNGjmCe3YlWyg94NzinbF14afJIEraE1BTex-aA1m8NZFtUYcxFRsOHnroeprXesL2PG6P3ylpT1laXzhbHj1T6KXeN5N6SdXaVhmPQTpDeOruls32JXz_qfp53-7uktAYkeu0vuFaBTwf6o9j1h-LijFIVSHBw" alt="RR Enterprises" class="h-8 w-8 rounded object-contain shrink-0">
        <span class="font-headline text-xs font-bold text-navy uppercase truncate">SEO</span>
      </div>
      <div class="flex items-center gap-1.5 shrink-0">
        <span class="px-2 py-0.5 rounded-full bg-gold-soft text-gold-dark text-[10px] font-bold">Demo data</span>
        <button type="button" data-mseoview="create" class="mseov-btn min-h-[44px] px-3 rounded-lg bg-gold text-on-gold text-xs font-bold">+ Meta</button>
      </div>
    </header>

    <div id="mseo-drawer" class="hidden fixed inset-0 z-50" role="dialog" aria-modal="true" aria-label="Admin Navigation Drawer">
      <div id="mseo-drawer-backdrop" class="fixed inset-0 bg-navy/60"></div>
      <nav class="relative w-72 max-w-[85vw] h-full bg-navy text-on-navy p-4 flex flex-col gap-2 overflow-y-auto">
        <div class="flex items-center justify-between border-b border-on-navy/15 pb-3"><span class="font-headline text-xs font-bold text-gold uppercase">Admin Panel</span><button type="button" id="mseo-drawer-close" aria-label="Close menu" class="w-11 h-11 rounded-lg text-on-navy inline-flex items-center justify-center"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">close</span></button></div>
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Dashboard</a>
        <a href="../admin-banners-mobile/AdminBannersMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Banners &amp; Homepage</a>
        <a href="../admin-reviews-mobile/AdminReviewsMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Reviews</a>
        <a href="../admin-media-mobile/AdminMediaMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Media Library</a>
        <a href="../admin-notifications-mobile/AdminNotificationsMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Notifications</a>
        <a href="../admin-activity-mobile/AdminActivityMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Activity Center</a>
        <a href="../admin-support-mobile/AdminSupportMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Support &amp; Enquiries</a>
        <a href="../admin-pages-mobile/AdminPagesMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Pages &amp; Policies</a>
        <a href="seo.php" class="min-h-[44px] px-3 rounded-lg bg-gold text-on-gold font-bold flex items-center text-xs">SEO Manager</a>
        <a href="../admin-login-mobile/AdminLoginMobile.html" class="mt-auto min-h-[44px] px-3 rounded-lg bg-error text-on-error font-bold flex items-center text-xs">Logout</a>
      </nav>
    </div>

    <div class="px-3 pt-2 flex items-center justify-between gap-2 text-[11px]">
      <span class="px-2 py-0.5 rounded bg-info-soft text-info-dark font-semibold">RBAC: SEO / Marketing</span>
      <span class="text-on-surface-variant">184 indexed URLs</span>
    </div>

    <section class="px-3 pt-2 flex items-center gap-1.5 overflow-x-auto text-[11px]">
      <button type="button" data-mseoview="list" class="mseov-btn min-h-[44px] px-3 rounded-full bg-navy text-on-navy font-semibold whitespace-nowrap">Rules (36)</button>
      <button type="button" data-mseoview="detail" class="mseov-btn min-h-[44px] px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">SERP Preview</button>
      <button type="button" data-mseoview="create" class="mseov-btn min-h-[44px] px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Add / Edit</button>
    </section>

    <section class="px-3 pt-2 flex items-center gap-1.5 overflow-x-auto text-[11px]">
      <button type="button" data-mseostate="normal" class="mseos-btn min-h-9 px-2.5 rounded-lg bg-gold text-on-gold font-bold whitespace-nowrap">Active</button>
      <button type="button" data-mseostate="loading" class="mseos-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Loading</button>
      <button type="button" data-mseostate="empty" class="mseos-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Empty</button>
      <button type="button" data-mseostate="success" class="mseos-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Success</button>
      <button type="button" data-mseostate="error" class="mseos-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Error</button>
      <button type="button" data-mseostate="denied" class="mseos-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Denied</button>
      <button type="button" data-mseostate="expired" class="mseos-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Expired</button>
    </section>

    <section id="mseo-state-box" class="hidden px-3 pt-3 text-xs">
      <div id="mseos-loading" class="hidden h-40 bg-surface-card border border-outline-variant rounded-xl animate-pulse"></div>
      <div id="mseos-empty" class="hidden bg-surface-card border border-outline-variant rounded-xl p-6 text-center"><strong class="text-navy block mb-1">No SEO Rules</strong><button type="button" class="mseo-reset mt-2 min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Reset</button></div>
      <div id="mseos-success" class="hidden bg-success-soft border border-success/30 rounded-xl p-3 flex items-center justify-between text-success font-semibold"><span>SEO rule saved &amp; sitemap refreshed.</span><button type="button" class="mseo-reset underline">Dismiss</button></div>
      <div id="mseos-error" class="hidden bg-error-soft border border-error/30 rounded-xl p-3 flex items-center justify-between text-error-dark font-semibold"><span>Meta title exceeds 60 characters.</span><button type="button" class="mseo-reset underline">Dismiss</button></div>
      <div id="mseos-denied" class="hidden bg-surface-card border border-error/40 rounded-xl p-6 text-center"><strong class="text-navy block mb-1">Access Denied</strong>SEO permission required.</div>
      <div id="mseos-expired" class="hidden bg-surface-card border border-warning/40 rounded-xl p-6 text-center"><strong class="text-navy block mb-2">Session Expired</strong><a href="../admin-login-mobile/AdminLoginMobile.html" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold inline-flex items-center">Sign In Again</a></div>
    </section>

    <main id="mseo-main" class="p-3 flex flex-col gap-3 text-xs">
      <section id="mseoview-list" class="mseov-panel flex flex-col gap-3">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-2">
          <input type="search" placeholder="Search URL path or meta title..." aria-label="Search SEO" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3 text-xs">
          <div class="flex gap-2">
            <select aria-label="Type" class="flex-1 min-h-[44px] rounded-lg border border-outline-variant px-2 text-xs"><option>All Types</option><option>Static Pages</option><option>Categories</option></select>
            <button type="button" data-mseoconfirm="Regenerate sitemap.xml?" class="mseo-confirm-trigger min-h-[44px] px-3 rounded-lg border border-outline-variant text-navy font-semibold">Sitemap</button>
          </div>
        </div>

        <article class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex flex-col gap-2">
          <div class="flex justify-between items-start gap-2">
            <div><strong class="text-navy block">/index.php</strong><span class="text-on-surface-variant">Static Page • 57/60 chars</span></div>
            <span class="inline-flex items-center whitespace-nowrap px-2 py-0.5 rounded bg-success-soft text-success font-semibold">98/100</span>
          </div>
          <p class="text-on-surface">RR Enterprises — Indian Defence &amp; Merchant Navy Uniforms</p>
          <div class="flex justify-between pt-2 border-t border-outline-variant font-semibold">
            <button type="button" class="mseo-go-detail text-navy underline">SERP</button>
            <button type="button" class="mseo-go-edit text-info-dark underline">Edit</button>
          </div>
        </article>

        <article class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex flex-col gap-2">
          <div class="flex justify-between items-start gap-2">
            <div><strong class="text-navy block">/category/indian-navy</strong><span class="text-on-surface-variant">Category • 49/60 chars</span></div>
            <span class="inline-flex items-center whitespace-nowrap px-2 py-0.5 rounded bg-success-soft text-success font-semibold">95/100</span>
          </div>
          <p class="text-on-surface">Indian Navy Caps, Epaulettes &amp; Ceremonial Gear</p>
          <div class="flex justify-between pt-2 border-t border-outline-variant font-semibold">
            <button type="button" class="mseo-go-detail text-navy underline">SERP</button>
            <button type="button" class="mseo-go-edit text-info-dark underline">Edit</button>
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

      <section id="mseoview-detail" class="mseov-panel hidden bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3">
        <strong class="text-navy text-sm">Google SERP Preview</strong>
        <div class="p-3 rounded-lg bg-surface border border-outline-variant flex flex-col gap-1">
          <span class="text-on-surface-variant text-[11px]">https://rrenterprises.in/</span>
          <strong class="text-info-dark text-sm">RR Enterprises — Indian Defence &amp; Merchant Navy Uniforms</strong>
          <p class="text-on-surface">Shop regulation Indian Navy caps, gold-braid epaulettes &amp; parade Oxford footwear.</p>
        </div>
        <button type="button" class="mseo-go-edit min-h-[44px] rounded-lg bg-gold text-on-gold font-bold">Edit Meta Tags</button>
      </section>

      <section id="mseoview-create" class="mseov-panel hidden bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3">
        <h2 class="font-headline text-base font-bold text-navy">Add / Edit SEO Rule</h2>
        <input type="text" value="/index.php" aria-label="URL Path" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm">
        <input type="text" value="RR Enterprises — Indian Defence Uniforms" aria-label="Meta Title" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm">
        <textarea rows="3" aria-label="Meta Description" class="rounded-lg border border-outline-variant p-3 text-sm">Shop regulation Indian Navy caps, epaulettes &amp; parade footwear.</textarea>
        <button type="button" class="mseo-save-btn min-h-[44px] rounded-lg bg-gold text-on-gold font-bold">Save Meta Rule</button>
      </section>
    </main>

    <nav aria-label="Admin Mobile Navigation" style="padding-bottom: env(safe-area-inset-bottom, 0px);" class="fixed bottom-0 inset-x-0 z-40 bg-navy text-on-navy border-t border-gold/40 shadow-lg">
      <div class="grid grid-cols-5">
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">dashboard</span><span class="text-[11px]">Dashboard</span></a>
        <a href="../admin-orders-mobile/AdminOrdersMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">shopping_bag</span><span class="text-[11px]">Orders</span></a>
        <a href="../admin-products-mobile/AdminProductsMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">inventory_2</span><span class="text-[11px]">Products</span></a>
        <a href="../admin-notifications-mobile/AdminNotificationsMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">notifications</span><span class="text-[11px]">Alerts</span></a>
        <button type="button" id="mseo-bottom-more" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-gold font-bold"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">menu</span><span class="text-[11px]">More</span></button>
      </div>
    </nav>
  </div>

  <div id="mseo-confirm-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="Confirm Action">
    <div class="fixed inset-0 bg-navy/60" id="mseo-confirm-backdrop"></div>
    <div class="relative bg-surface-card border border-outline-variant rounded-xl w-full max-w-sm p-4 flex flex-col gap-3 text-xs">
      <strong class="text-navy text-sm">Confirm Sitemap</strong>
      <p id="mseo-confirm-msg" class="text-on-surface-variant"></p>
      <div class="flex justify-end gap-2">
        <button type="button" id="mseo-confirm-cancel" class="min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy font-semibold">Cancel</button>
        <button type="button" id="mseo-confirm-ok" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Regenerate</button>
      </div>
    </div>
  </div>

  <script>
    (function () {
      const dr = document.getElementById('mseo-drawer');
      document.getElementById('mseo-drawer-open').addEventListener('click', () => dr.classList.remove('hidden'));
      document.getElementById('mseo-bottom-more').addEventListener('click', () => dr.classList.remove('hidden'));
      document.getElementById('mseo-drawer-close').addEventListener('click', () => dr.classList.add('hidden'));
      document.getElementById('mseo-drawer-backdrop').addEventListener('click', () => dr.classList.add('hidden'));
      const views = document.querySelectorAll('.mseov-panel'), btns = document.querySelectorAll('.mseov-btn');
      function showView(v) {
        views.forEach(p => p.classList.toggle('hidden', p.id !== 'mseoview-' + v));
        btns.forEach(x => { const on = x.dataset.mseoview === v; x.classList.toggle('bg-navy', on); x.classList.toggle('text-on-navy', on); x.classList.toggle('bg-surface-card', !on); x.classList.toggle('text-navy', !on); });
      }
      btns.forEach(b => b.addEventListener('click', () => showView(b.dataset.mseoview)));
      document.querySelectorAll('.mseo-go-detail').forEach(b => b.addEventListener('click', () => showView('detail')));
      document.querySelectorAll('.mseo-go-edit').forEach(b => b.addEventListener('click', () => showView('create')));
      const main = document.getElementById('mseo-main'), box = document.getElementById('mseo-state-box'), sBtns = document.querySelectorAll('.mseos-btn');
      function setState(st) {
        sBtns.forEach(b => { const on = b.dataset.mseostate === st; b.classList.toggle('bg-gold', on); b.classList.toggle('text-on-gold', on); b.classList.toggle('bg-surface-card', !on); b.classList.toggle('text-navy', !on); });
        ['loading','empty','success','error','denied','expired'].forEach(k => document.getElementById('mseos-' + k).classList.add('hidden'));
        if (st === 'normal') { box.classList.add('hidden'); main.classList.remove('hidden'); }
        else { box.classList.remove('hidden'); document.getElementById('mseos-' + st).classList.remove('hidden'); main.classList.toggle('hidden', st !== 'success' && st !== 'error'); }
      }
      sBtns.forEach(b => b.addEventListener('click', () => setState(b.dataset.mseostate)));
      document.querySelectorAll('.mseo-reset').forEach(b => b.addEventListener('click', () => { setState('normal'); showView('list'); }));
      document.querySelector('.mseo-save-btn').addEventListener('click', () => { setState('success'); showView('list'); });
      const modal = document.getElementById('mseo-confirm-modal'), msg = document.getElementById('mseo-confirm-msg');
      document.querySelectorAll('.mseo-confirm-trigger').forEach(b => b.addEventListener('click', () => { msg.textContent = b.dataset.mseoconfirm; modal.classList.remove('hidden'); }));
      document.getElementById('mseo-confirm-cancel').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('mseo-confirm-backdrop').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('mseo-confirm-ok').addEventListener('click', () => { modal.classList.add('hidden'); setState('success'); });
    })();
  </script>


</body></html><?php } else { ?>
<?php $pageTitle = 'SEO Manager — RR Enterprises Admin'; ?>
<?php include __DIR__ . '/../includes/admin/head-desktop-1.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[1024px] antialiased" data-stitch-vh="min-h-[1024px]===min-h-screen">
  <div class="min-h-[1024px] flex overflow-x-hidden" data-stitch-vh="min-h-[1024px]===min-h-screen">
    <aside id="admin-sidebar" class="w-[260px] shrink-0 bg-navy text-on-navy flex flex-col border-r border-gold/20 transition-all duration-200 sticky top-0 h-[1024px]" data-stitch-vh="h-[1024px]===h-screen">
      <div class="px-4 py-4 border-b border-on-navy/10 flex items-center gap-3">
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrDdLPcag8QuyqWnftJVtWoBiVEMlV93khwNyHzAu1CFpErEAO_pYpbxfqgFLotY7dxqEl291l_dvOW-AuXIOEoUllTKuW0nNGjmCe3YlWyg94NzinbF14afJIEraE1BTex-aA1m8NZFtUYcxFRsOHnroeprXesL2PG6P3ylpT1laXzhbHj1T6KXeN5N6SdXaVhmPQTpDeOruls32JXz_qfp53-7uktAYkeu0vuFaBTwf6o9j1h-LijFIVSHBw" alt="RR Enterprises" class="h-10 w-10 object-contain rounded bg-surface-card p-0.5 shrink-0">
        <div class="sb-text flex flex-col"><span class="font-headline text-xs font-bold tracking-wider text-gold uppercase">ADMIN PANEL</span><span class="text-[11px] text-on-navy/70">RR Enterprises</span></div>
      </div>
      <nav aria-label="Admin Navigation" class="flex-1 overflow-y-auto px-3 py-4 flex flex-col gap-3 text-xs">
        <div>
          <p class="sb-group-hdr px-2.5 mb-1 text-[10px] font-bold tracking-wider uppercase text-on-navy/50">Content &amp; Marketing</p>
          <a href="../admin-dashboard-desktop/AdminDashboardDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">dashboard</span><span class="sb-text">Dashboard</span></a>
          <a href="../admin-banners-desktop/AdminBannersDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">view_carousel</span><span class="sb-text">Banners &amp; Homepage</span></a>
          <a href="../admin-reviews-desktop/AdminReviewsDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">reviews</span><span class="sb-text">Reviews</span></a>
          <a href="../admin-media-desktop/AdminMediaDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">perm_media</span><span class="sb-text">Media Library</span></a>
          <a href="../admin-notifications-desktop/AdminNotificationsDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">notifications</span><span class="sb-text">Notifications</span></a>
          <a href="../admin-activity-desktop/AdminActivityDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">history</span><span class="sb-text">Activity Center</span></a>
          <a href="../admin-pages-desktop/AdminPagesDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">description</span><span class="sb-text">Pages &amp; Policies</span></a>
          <a href="seo.php" class="sb-item flex items-center gap-3 px-3 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold font-title font-bold"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">travel_explore</span><span class="sb-text">SEO Manager</span></a>
        </div>
        <div>
          <p class="sb-group-hdr px-2.5 mb-1 text-[10px] font-bold tracking-wider uppercase text-on-navy/50">System &amp; Support</p>
          <a href="../admin-support-desktop/AdminSupportDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">support_agent</span><span class="sb-text">Support &amp; Enquiries</span></a>
          <a href="../admin-settings-desktop/AdminSettingsDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">settings</span><span class="sb-text">Business Settings</span></a>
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
            <span class="font-semibold text-navy" aria-current="page">SEO Manager</span>
          </nav>
          <span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark text-[11px] font-bold">Demo data</span>
          <span class="px-2.5 py-1 rounded-full bg-info-soft text-info-dark text-[11px] font-semibold">RBAC: Marketing / SEO</span>
        </div>
        <button type="button" data-seoview="create" class="seov-btn min-h-[44px] px-4 rounded-lg bg-gold text-on-gold text-xs font-bold">+ Add Meta Rule</button>
      </header>

      <div class="bg-surface-card border-b border-outline-variant px-6 py-2.5 flex flex-wrap items-center justify-between gap-3 text-xs">
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">View:</span>
          <button type="button" data-seoview="list" class="seov-btn min-h-8 px-3 rounded-lg bg-navy text-on-navy font-semibold">Meta Rules (36)</button>
          <button type="button" data-seoview="detail" class="seov-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">SERP Preview</button>
          <button type="button" data-seoview="create" class="seov-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Add / Edit Meta</button>
        </div>
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">State:</span>
          <button type="button" data-seostate="normal" class="seos-btn min-h-8 px-2.5 rounded-lg bg-gold text-on-gold font-bold">Active</button>
          <button type="button" data-seostate="loading" class="seos-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Loading</button>
          <button type="button" data-seostate="empty" class="seos-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Empty</button>
          <button type="button" data-seostate="success" class="seos-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Success</button>
          <button type="button" data-seostate="error" class="seos-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Error</button>
          <button type="button" data-seostate="denied" class="seos-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Access Denied</button>
          <button type="button" data-seostate="expired" class="seos-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Session Expired</button>
        </div>
      </div>

      <section id="seo-state-box" class="hidden p-6">
        <div id="seos-loading" class="hidden h-56 bg-surface-card border border-outline-variant rounded-xl animate-pulse"></div>
        <div id="seos-empty" class="hidden bg-surface-card border border-outline-variant rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-1">No SEO Rules Match Filter</strong><button type="button" class="seo-reset mt-2 min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Reset Filters</button></div>
        <div id="seos-success" class="hidden bg-success-soft border border-success/30 rounded-xl p-4 flex items-center justify-between text-xs text-success"><span class="font-semibold">SEO metadata saved and sitemap.xml regenerated (184 URLs).</span><button type="button" class="seo-reset underline font-bold">Dismiss</button></div>
        <div id="seos-error" class="hidden bg-error-soft border border-error/30 rounded-xl p-4 flex items-center justify-between text-xs text-error-dark"><span class="font-semibold">Meta title exceeds 60 characters; shorten for Google SERP.</span><button type="button" class="seo-reset underline font-bold">Dismiss</button></div>
        <div id="seos-denied" class="hidden bg-surface-card border border-error/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-1">Access Denied</strong>SEO Manager permission required.</div>
        <div id="seos-expired" class="hidden bg-surface-card border border-warning/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-2">Session Expired</strong><a href="../admin-login-desktop/AdminLoginDesktop.html" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold inline-flex items-center">Sign In Again</a></div>
      </section>

      <main id="seo-main" class="p-6 flex flex-col gap-5 text-xs">
        <section id="seoview-list" class="seov-panel flex flex-col gap-4">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-3 flex-1">
              <div class="relative min-w-[260px] flex-1 max-w-sm">
                <span class="material-symbols-outlined text-[18px] text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2" aria-hidden="true">search</span>
                <input type="search" placeholder="Search URL path or meta title..." aria-label="Search SEO rules" class="w-full min-h-[44px] pl-9 pr-3 rounded-lg border border-outline-variant text-xs">
              </div>
              <select aria-label="Filter by entity type" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-xs"><option>All Entity Types</option><option>Static Pages</option><option>Categories</option><option>Products</option></select>
            </div>
            <button type="button" data-seoconfirm="Regenerate sitemap.xml for all 184 indexed URLs?" class="seo-confirm-trigger min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy font-semibold">Regenerate Sitemap</button>
          </div>

          <div class="bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-navy text-on-navy">
                  <th class="bg-navy px-4 py-3 font-semibold">URL Path &amp; Type</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Meta Title (Length)</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Robots</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Score</th>
                  <th class="bg-navy px-4 py-3 font-semibold text-right">Actions</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline-variant">
                <tr class="hover:bg-surface">
                  <td class="px-4 py-3"><strong class="text-navy block">/index.php</strong><span class="text-on-surface-variant">Static Page</span></td>
                  <td class="px-4 py-3">RR Enterprises — Indian Defence &amp; Merchant Navy Uniforms (57/60)</td>
                  <td class="px-4 py-3">index, follow</td>
                  <td class="px-4 py-3"><span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full bg-success-soft text-success font-semibold">98 / 100</span></td>
                  <td class="px-4 py-3 text-right space-x-2 font-semibold whitespace-nowrap">
                    <button type="button" class="seo-go-detail text-navy underline">SERP</button>
                    <button type="button" class="seo-go-edit text-info-dark underline">Edit</button>
                  </td>
                </tr>
                <tr class="hover:bg-surface">
                  <td class="px-4 py-3"><strong class="text-navy block">/category/indian-navy</strong><span class="text-on-surface-variant">Category</span></td>
                  <td class="px-4 py-3">Indian Navy Caps, Epaulettes &amp; Ceremonial Gear (49/60)</td>
                  <td class="px-4 py-3">index, follow</td>
                  <td class="px-4 py-3"><span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full bg-success-soft text-success font-semibold">95 / 100</span></td>
                  <td class="px-4 py-3 text-right space-x-2 font-semibold whitespace-nowrap">
                    <button type="button" class="seo-go-detail text-navy underline">SERP</button>
                    <button type="button" class="seo-go-edit text-info-dark underline">Edit</button>
                  </td>
                </tr>
                <tr class="hover:bg-surface">
                  <td class="px-4 py-3"><strong class="text-navy block">/size-guide.php</strong><span class="text-on-surface-variant">Static Page</span></td>
                  <td class="px-4 py-3">Uniform &amp; Cap Size Guide (26/60)</td>
                  <td class="px-4 py-3">index, follow</td>
                  <td class="px-4 py-3"><span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full bg-gold-soft text-gold-dark font-semibold">78 / 100</span></td>
                  <td class="px-4 py-3 text-right space-x-2 font-semibold whitespace-nowrap">
                    <button type="button" class="seo-go-detail text-navy underline">SERP</button>
                    <button type="button" class="seo-go-edit text-info-dark underline">Edit</button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <div class="flex items-center justify-between bg-surface-card border border-outline-variant rounded-xl px-4 py-3">
            <span class="text-on-surface-variant">Showing 1–3 of 36 SEO rules</span>
            <div class="flex items-center gap-1.5">
              <button type="button" class="min-h-9 px-3 rounded-lg border border-outline-variant text-on-surface-variant" disabled>Prev</button>
              <button type="button" class="min-h-9 px-3 rounded-lg bg-navy text-on-navy font-bold">1</button>
              <button type="button" class="min-h-9 px-3 rounded-lg border border-outline-variant text-navy font-semibold">2</button>
              <button type="button" class="min-h-9 px-3 rounded-lg border border-outline-variant text-navy font-semibold">Next</button>
            </div>
          </div>
        </section>

        <section id="seoview-detail" class="seov-panel hidden bg-surface-card border border-outline-variant rounded-xl p-6 max-w-2xl flex flex-col gap-4">
          <h2 class="font-headline text-base font-bold text-navy">Google SERP Preview (/index.php)</h2>
          <div class="p-4 rounded-xl bg-surface border border-outline-variant flex flex-col gap-1">
            <span class="text-on-surface-variant text-[11px]">https://rrenterprises.in/</span>
            <strong class="text-info-dark text-base font-semibold">RR Enterprises — Indian Defence &amp; Merchant Navy Uniforms</strong>
            <p class="text-on-surface">Shop regulation Indian Navy caps, gold-braid epaulettes, parade Oxford footwear &amp; institutional bulk orders. GST registered pan-India dispatch.</p>
          </div>
          <div class="flex justify-end"><button type="button" class="seo-go-edit min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Edit Meta Tags</button></div>
        </section>

        <section id="seoview-create" class="seov-panel hidden bg-surface-card border border-outline-variant rounded-xl p-6 max-w-2xl flex flex-col gap-4">
          <h2 class="font-headline text-base font-bold text-navy">Add / Edit SEO Meta Rule</h2>
          <div class="grid grid-cols-2 gap-4">
            <div><label class="block font-semibold text-navy mb-1">URL Path</label><input type="text" value="/index.php" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
            <div><label class="block font-semibold text-navy mb-1">Robots Directive</label><select class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"><option>index, follow</option><option>noindex, follow</option></select></div>
          </div>
          <div><label class="block font-semibold text-navy mb-1">Meta Title (Max 60 chars)</label><input type="text" value="RR Enterprises — Indian Defence &amp; Merchant Navy Uniforms" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
          <div><label class="block font-semibold text-navy mb-1">Meta Description (Max 160 chars)</label><textarea rows="3" class="w-full rounded-lg border border-outline-variant p-3">Shop regulation Indian Navy caps, gold-braid epaulettes, parade Oxford footwear &amp; institutional bulk orders. GST registered pan-India dispatch.</textarea></div>
          <div class="flex justify-end gap-2">
            <button type="button" class="seo-reset min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy font-semibold">Cancel</button>
            <button type="button" class="seo-save-btn min-h-[44px] px-5 rounded-lg bg-gold text-on-gold font-bold">Save Meta Rule</button>
          </div>
        </section>
      </main>
    </div>
  </div>

  <div id="seo-confirm-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="Confirm Sitemap">
    <div class="fixed inset-0 bg-navy/60" id="seo-confirm-backdrop"></div>
    <div class="relative bg-surface-card border border-outline-variant rounded-xl max-w-md w-full p-5 shadow-xl flex flex-col gap-3 text-xs">
      <strong class="text-navy text-base">Confirm Sitemap Action</strong>
      <p id="seo-confirm-msg" class="text-on-surface-variant"></p>
      <div class="flex justify-end gap-2 pt-2">
        <button type="button" id="seo-confirm-cancel" class="min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy font-semibold">Cancel</button>
        <button type="button" id="seo-confirm-ok" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Regenerate</button>
      </div>
    </div>
  </div>

  <script>
    (function () {
      const sb = document.getElementById('admin-sidebar');
      document.getElementById('sidebar-toggle').addEventListener('click', () => sb.classList.toggle('is-collapsed'));
      const views = document.querySelectorAll('.seov-panel'), btns = document.querySelectorAll('.seov-btn');
      function showView(v) {
        views.forEach(p => p.classList.toggle('hidden', p.id !== 'seoview-' + v));
        btns.forEach(b => { const on = b.dataset.seoview === v; b.classList.toggle('bg-navy', on); b.classList.toggle('text-on-navy', on); b.classList.toggle('bg-surface', !on); b.classList.toggle('text-navy', !on); });
      }
      btns.forEach(b => b.addEventListener('click', () => showView(b.dataset.seoview)));
      document.querySelectorAll('.seo-go-detail').forEach(b => b.addEventListener('click', () => showView('detail')));
      document.querySelectorAll('.seo-go-edit').forEach(b => b.addEventListener('click', () => showView('create')));
      const main = document.getElementById('seo-main'), box = document.getElementById('seo-state-box'), sBtns = document.querySelectorAll('.seos-btn');
      function setState(st) {
        sBtns.forEach(b => { const on = b.dataset.seostate === st; b.classList.toggle('bg-gold', on); b.classList.toggle('text-on-gold', on); b.classList.toggle('bg-surface', !on); b.classList.toggle('text-navy', !on); });
        ['loading','empty','success','error','denied','expired'].forEach(k => document.getElementById('seos-' + k).classList.add('hidden'));
        if (st === 'normal') { box.classList.add('hidden'); main.classList.remove('hidden'); }
        else { box.classList.remove('hidden'); document.getElementById('seos-' + st).classList.remove('hidden'); main.classList.toggle('hidden', st !== 'success' && st !== 'error'); }
      }
      sBtns.forEach(b => b.addEventListener('click', () => setState(b.dataset.seostate)));
      document.querySelectorAll('.seo-reset').forEach(b => b.addEventListener('click', () => { setState('normal'); showView('list'); }));
      document.querySelector('.seo-save-btn').addEventListener('click', () => { setState('success'); showView('list'); });
      const modal = document.getElementById('seo-confirm-modal'), msg = document.getElementById('seo-confirm-msg');
      document.querySelectorAll('.seo-confirm-trigger').forEach(b => b.addEventListener('click', () => { msg.textContent = b.dataset.seoconfirm; modal.classList.remove('hidden'); }));
      document.getElementById('seo-confirm-cancel').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('seo-confirm-backdrop').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('seo-confirm-ok').addEventListener('click', () => { modal.classList.add('hidden'); setState('success'); });
    })();
  </script>


</body></html><?php } ?>