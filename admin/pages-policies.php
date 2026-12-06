<?php require_once __DIR__ . '/../includes/device.php'; ?>
<?php if (rr_is_mobile()) { ?>
<?php $pageTitle = 'Pages &amp; Policies — RR Enterprises Admin'; ?>
<?php include __DIR__ . '/../includes/admin/head-mobile-1.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-20 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">
    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm px-3 py-2 flex items-center justify-between gap-2">
      <div class="flex items-center gap-2 min-w-0">
        <button type="button" id="mpg-drawer-open" aria-label="Open menu" class="w-11 h-11 rounded-lg text-navy inline-flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">menu</span></button>
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrDdLPcag8QuyqWnftJVtWoBiVEMlV93khwNyHzAu1CFpErEAO_pYpbxfqgFLotY7dxqEl291l_dvOW-AuXIOEoUllTKuW0nNGjmCe3YlWyg94NzinbF14afJIEraE1BTex-aA1m8NZFtUYcxFRsOHnroeprXesL2PG6P3ylpT1laXzhbHj1T6KXeN5N6SdXaVhmPQTpDeOruls32JXz_qfp53-7uktAYkeu0vuFaBTwf6o9j1h-LijFIVSHBw" alt="RR Enterprises" class="h-8 w-8 rounded object-contain shrink-0">
        <span class="font-headline text-xs font-bold text-navy uppercase truncate">Pages</span>
      </div>
      <div class="flex items-center gap-1.5 shrink-0">
        <span class="px-2 py-0.5 rounded-full bg-gold-soft text-gold-dark text-[10px] font-bold">Demo data</span>
        <button type="button" data-mpgview="create" class="mpgv-btn min-h-[44px] px-3 rounded-lg bg-gold text-on-gold text-xs font-bold">+ Page</button>
      </div>
    </header>

    <div id="mpg-drawer" class="hidden fixed inset-0 z-50" role="dialog" aria-modal="true" aria-label="Admin Navigation Drawer">
      <div id="mpg-drawer-backdrop" class="fixed inset-0 bg-navy/60"></div>
      <nav class="relative w-72 max-w-[85vw] h-full bg-navy text-on-navy p-4 flex flex-col gap-2 overflow-y-auto">
        <div class="flex items-center justify-between border-b border-on-navy/15 pb-3"><span class="font-headline text-xs font-bold text-gold uppercase">Admin Panel</span><button type="button" id="mpg-drawer-close" aria-label="Close menu" class="w-11 h-11 rounded-lg text-on-navy inline-flex items-center justify-center"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">close</span></button></div>
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Dashboard</a>
        <a href="../admin-banners-mobile/AdminBannersMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Banners &amp; Homepage</a>
        <a href="../admin-reviews-mobile/AdminReviewsMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Reviews</a>
        <a href="../admin-media-mobile/AdminMediaMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Media Library</a>
        <a href="../admin-notifications-mobile/AdminNotificationsMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Notifications</a>
        <a href="../admin-activity-mobile/AdminActivityMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Activity Center</a>
        <a href="../admin-support-mobile/AdminSupportMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Support &amp; Enquiries</a>
        <a href="pages.php" class="min-h-[44px] px-3 rounded-lg bg-gold text-on-gold font-bold flex items-center text-xs">Pages &amp; Policies</a>
        <a href="../admin-seo-mobile/AdminSeoMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">SEO Manager</a>
        <a href="../admin-login-mobile/AdminLoginMobile.html" class="mt-auto min-h-[44px] px-3 rounded-lg bg-error text-on-error font-bold flex items-center text-xs">Logout</a>
      </nav>
    </div>

    <div class="px-3 pt-2 flex items-center justify-between gap-2 text-[11px]">
      <span class="px-2 py-0.5 rounded bg-info-soft text-info-dark font-semibold">RBAC: Legal / Admin</span>
      <span class="text-on-surface-variant">8 CMS pages</span>
    </div>

    <section class="px-3 pt-2 flex items-center gap-1.5 overflow-x-auto text-[11px]">
      <button type="button" data-mpgview="list" class="mpgv-btn min-h-[44px] px-3 rounded-full bg-navy text-on-navy font-semibold whitespace-nowrap">Pages (8)</button>
      <button type="button" data-mpgview="detail" class="mpgv-btn min-h-[44px] px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Preview</button>
      <button type="button" data-mpgview="create" class="mpgv-btn min-h-[44px] px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Add / Edit</button>
    </section>

    <section class="px-3 pt-2 flex items-center gap-1.5 overflow-x-auto text-[11px]">
      <button type="button" data-mpgstate="normal" class="mpgs-btn min-h-9 px-2.5 rounded-lg bg-gold text-on-gold font-bold whitespace-nowrap">Active</button>
      <button type="button" data-mpgstate="loading" class="mpgs-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Loading</button>
      <button type="button" data-mpgstate="empty" class="mpgs-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Empty</button>
      <button type="button" data-mpgstate="success" class="mpgs-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Success</button>
      <button type="button" data-mpgstate="error" class="mpgs-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Error</button>
      <button type="button" data-mpgstate="denied" class="mpgs-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Denied</button>
      <button type="button" data-mpgstate="expired" class="mpgs-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Expired</button>
    </section>

    <section id="mpg-state-box" class="hidden px-3 pt-3 text-xs">
      <div id="mpgs-loading" class="hidden h-40 bg-surface-card border border-outline-variant rounded-xl animate-pulse"></div>
      <div id="mpgs-empty" class="hidden bg-surface-card border border-outline-variant rounded-xl p-6 text-center"><strong class="text-navy block mb-1">No Pages Match</strong><button type="button" class="mpg-reset mt-2 min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Reset</button></div>
      <div id="mpgs-success" class="hidden bg-success-soft border border-success/30 rounded-xl p-3 flex items-center justify-between text-success font-semibold"><span>Page published.</span><button type="button" class="mpg-reset underline">Dismiss</button></div>
      <div id="mpgs-error" class="hidden bg-error-soft border border-error/30 rounded-xl p-3 flex items-center justify-between text-error-dark font-semibold"><span>Slug must be unique.</span><button type="button" class="mpg-reset underline">Dismiss</button></div>
      <div id="mpgs-denied" class="hidden bg-surface-card border border-error/40 rounded-xl p-6 text-center"><strong class="text-navy block mb-1">Access Denied</strong>CMS permission required.</div>
      <div id="mpgs-expired" class="hidden bg-surface-card border border-warning/40 rounded-xl p-6 text-center"><strong class="text-navy block mb-2">Session Expired</strong><a href="../admin-login-mobile/AdminLoginMobile.html" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold inline-flex items-center">Sign In Again</a></div>
    </section>

    <main id="mpg-main" class="p-3 flex flex-col gap-3 text-xs">
      <section id="mpgview-list" class="mpgv-panel flex flex-col gap-3">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-2">
          <input type="search" placeholder="Search page title or slug..." aria-label="Search pages" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3 text-xs">
          <select aria-label="Status" class="min-h-[44px] rounded-lg border border-outline-variant px-2 text-xs"><option>All Status</option><option>Published</option><option>Draft</option></select>
        </div>

        <article class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex flex-col gap-2">
          <div class="flex justify-between items-start gap-2">
            <div><strong class="text-navy block">Return &amp; Exchange Policy</strong><span class="text-on-surface-variant">/return-policy.php • R*** Verma</span></div>
            <span class="inline-flex items-center whitespace-nowrap px-2 py-0.5 rounded bg-success-soft text-success font-semibold">Published</span>
          </div>
          <div class="flex justify-between pt-2 border-t border-outline-variant font-semibold">
            <button type="button" class="mpg-go-detail text-navy underline">Preview</button>
            <button type="button" class="mpg-go-edit text-info-dark underline">Edit</button>
            <button type="button" data-mpgconfirm="Unpublish Return Policy?" class="mpg-confirm-trigger text-error-dark underline">Unpublish</button>
          </div>
        </article>

        <article class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex flex-col gap-2">
          <div class="flex justify-between items-start gap-2">
            <div><strong class="text-navy block">Privacy Policy (DPDP 2023)</strong><span class="text-on-surface-variant">/privacy-policy.php • R*** Verma</span></div>
            <span class="inline-flex items-center whitespace-nowrap px-2 py-0.5 rounded bg-success-soft text-success font-semibold">Published</span>
          </div>
          <div class="flex justify-between pt-2 border-t border-outline-variant font-semibold">
            <button type="button" class="mpg-go-detail text-navy underline">Preview</button>
            <button type="button" class="mpg-go-edit text-info-dark underline">Edit</button>
            <button type="button" data-mpgconfirm="Unpublish Privacy Policy?" class="mpg-confirm-trigger text-error-dark underline">Unpublish</button>
          </div>
        </article>

        <div class="flex items-center justify-between bg-surface-card border border-outline-variant rounded-xl px-3 py-2">
          <span class="text-on-surface-variant">Page 1 of 4</span>
          <div class="flex gap-1.5">
            <button type="button" class="min-h-[44px] px-3 rounded-lg border border-outline-variant text-on-surface-variant" disabled>Prev</button>
            <button type="button" class="min-h-[44px] px-3 rounded-lg bg-navy text-on-navy font-bold">Next</button>
          </div>
        </div>
      </section>

      <section id="mpgview-detail" class="mpgv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3">
        <strong class="text-navy text-sm">Return &amp; Exchange Policy</strong>
        <p class="text-on-surface leading-relaxed">RR Enterprises offers a 7-day size exchange on unworn ceremonial caps, shoes, and belts with intact original tags.</p>
        <button type="button" class="mpg-go-edit min-h-[44px] rounded-lg bg-gold text-on-gold font-bold">Edit Page</button>
      </section>

      <section id="mpgview-create" class="mpgv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3">
        <h2 class="font-headline text-base font-bold text-navy">Add / Edit Page</h2>
        <input type="text" value="Return &amp; Exchange Policy" aria-label="Page title" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm">
        <input type="text" value="/return-policy.php" aria-label="Slug" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm">
        <textarea rows="4" aria-label="Content" class="rounded-lg border border-outline-variant p-3 text-sm">7-day size exchange on unworn ceremonial items.</textarea>
        <button type="button" class="mpg-save-btn min-h-[44px] rounded-lg bg-gold text-on-gold font-bold">Publish Page</button>
      </section>
    </main>

    <nav aria-label="Admin Mobile Navigation" style="padding-bottom: env(safe-area-inset-bottom, 0px);" class="fixed bottom-0 inset-x-0 z-40 bg-navy text-on-navy border-t border-gold/40 shadow-lg">
      <div class="grid grid-cols-5">
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">dashboard</span><span class="text-[11px]">Dashboard</span></a>
        <a href="../admin-orders-mobile/AdminOrdersMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">shopping_bag</span><span class="text-[11px]">Orders</span></a>
        <a href="../admin-products-mobile/AdminProductsMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">inventory_2</span><span class="text-[11px]">Products</span></a>
        <a href="../admin-notifications-mobile/AdminNotificationsMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">notifications</span><span class="text-[11px]">Alerts</span></a>
        <button type="button" id="mpg-bottom-more" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-gold font-bold"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">menu</span><span class="text-[11px]">More</span></button>
      </div>
    </nav>
  </div>

  <div id="mpg-confirm-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="Confirm Action">
    <div class="fixed inset-0 bg-navy/60" id="mpg-confirm-backdrop"></div>
    <div class="relative bg-surface-card border border-outline-variant rounded-xl w-full max-w-sm p-4 flex flex-col gap-3 text-xs">
      <strong class="text-navy text-sm">Confirm Action</strong>
      <p id="mpg-confirm-msg" class="text-on-surface-variant"></p>
      <div class="flex justify-end gap-2">
        <button type="button" id="mpg-confirm-cancel" class="min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy font-semibold">Cancel</button>
        <button type="button" id="mpg-confirm-ok" class="min-h-[44px] px-4 rounded-lg bg-error text-on-error font-bold">Confirm</button>
      </div>
    </div>
  </div>

  <script>
    (function () {
      const dr = document.getElementById('mpg-drawer');
      document.getElementById('mpg-drawer-open').addEventListener('click', () => dr.classList.remove('hidden'));
      document.getElementById('mpg-bottom-more').addEventListener('click', () => dr.classList.remove('hidden'));
      document.getElementById('mpg-drawer-close').addEventListener('click', () => dr.classList.add('hidden'));
      document.getElementById('mpg-drawer-backdrop').addEventListener('click', () => dr.classList.add('hidden'));
      const views = document.querySelectorAll('.mpgv-panel'), btns = document.querySelectorAll('.mpgv-btn');
      function showView(v) {
        views.forEach(p => p.classList.toggle('hidden', p.id !== 'mpgview-' + v));
        btns.forEach(x => { const on = x.dataset.mpgview === v; x.classList.toggle('bg-navy', on); x.classList.toggle('text-on-navy', on); x.classList.toggle('bg-surface-card', !on); x.classList.toggle('text-navy', !on); });
      }
      btns.forEach(b => b.addEventListener('click', () => showView(b.dataset.mpgview)));
      document.querySelectorAll('.mpg-go-detail').forEach(b => b.addEventListener('click', () => showView('detail')));
      document.querySelectorAll('.mpg-go-edit').forEach(b => b.addEventListener('click', () => showView('create')));
      const main = document.getElementById('mpg-main'), box = document.getElementById('mpg-state-box'), sBtns = document.querySelectorAll('.mpgs-btn');
      function setState(st) {
        sBtns.forEach(b => { const on = b.dataset.mpgstate === st; b.classList.toggle('bg-gold', on); b.classList.toggle('text-on-gold', on); b.classList.toggle('bg-surface-card', !on); b.classList.toggle('text-navy', !on); });
        ['loading','empty','success','error','denied','expired'].forEach(k => document.getElementById('mpgs-' + k).classList.add('hidden'));
        if (st === 'normal') { box.classList.add('hidden'); main.classList.remove('hidden'); }
        else { box.classList.remove('hidden'); document.getElementById('mpgs-' + st).classList.remove('hidden'); main.classList.toggle('hidden', st !== 'success' && st !== 'error'); }
      }
      sBtns.forEach(b => b.addEventListener('click', () => setState(b.dataset.mpgstate)));
      document.querySelectorAll('.mpg-reset').forEach(b => b.addEventListener('click', () => { setState('normal'); showView('list'); }));
      document.querySelector('.mpg-save-btn').addEventListener('click', () => { setState('success'); showView('list'); });
      const modal = document.getElementById('mpg-confirm-modal'), msg = document.getElementById('mpg-confirm-msg');
      document.querySelectorAll('.mpg-confirm-trigger').forEach(b => b.addEventListener('click', () => { msg.textContent = b.dataset.mpgconfirm; modal.classList.remove('hidden'); }));
      document.getElementById('mpg-confirm-cancel').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('mpg-confirm-backdrop').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('mpg-confirm-ok').addEventListener('click', () => { modal.classList.add('hidden'); setState('success'); });
    })();
  </script>


</body></html><?php } else { ?>
<?php $pageTitle = 'Pages &amp; Policies — RR Enterprises Admin'; ?>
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
          <a href="pages.php" class="sb-item flex items-center gap-3 px-3 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold font-title font-bold"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">description</span><span class="sb-text">Pages &amp; Policies</span></a>
          <a href="../admin-seo-desktop/AdminSeoDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">travel_explore</span><span class="sb-text">SEO Manager</span></a>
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
            <span class="font-semibold text-navy" aria-current="page">Pages &amp; Policies</span>
          </nav>
          <span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark text-[11px] font-bold">Demo data</span>
          <span class="px-2.5 py-1 rounded-full bg-info-soft text-info-dark text-[11px] font-semibold">RBAC: Super Admin / Legal</span>
        </div>
        <button type="button" data-pgview="create" class="pgv-btn min-h-[44px] px-4 rounded-lg bg-gold text-on-gold text-xs font-bold">+ Create Page</button>
      </header>

      <div class="bg-surface-card border-b border-outline-variant px-6 py-2.5 flex flex-wrap items-center justify-between gap-3 text-xs">
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">View:</span>
          <button type="button" data-pgview="list" class="pgv-btn min-h-8 px-3 rounded-lg bg-navy text-on-navy font-semibold">All Pages (8)</button>
          <button type="button" data-pgview="detail" class="pgv-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Page Preview</button>
          <button type="button" data-pgview="create" class="pgv-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Add / Edit Page</button>
        </div>
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">State:</span>
          <button type="button" data-pgstate="normal" class="pgs-btn min-h-8 px-2.5 rounded-lg bg-gold text-on-gold font-bold">Active</button>
          <button type="button" data-pgstate="loading" class="pgs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Loading</button>
          <button type="button" data-pgstate="empty" class="pgs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Empty</button>
          <button type="button" data-pgstate="success" class="pgs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Success</button>
          <button type="button" data-pgstate="error" class="pgs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Error</button>
          <button type="button" data-pgstate="denied" class="pgs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Access Denied</button>
          <button type="button" data-pgstate="expired" class="pgs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Session Expired</button>
        </div>
      </div>

      <section id="pg-state-box" class="hidden p-6">
        <div id="pgs-loading" class="hidden h-56 bg-surface-card border border-outline-variant rounded-xl animate-pulse"></div>
        <div id="pgs-empty" class="hidden bg-surface-card border border-outline-variant rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-1">No Pages Match Filter</strong><button type="button" class="pg-reset mt-2 min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Reset Filters</button></div>
        <div id="pgs-success" class="hidden bg-success-soft border border-success/30 rounded-xl p-4 flex items-center justify-between text-xs text-success"><span class="font-semibold">Page content published and revision saved.</span><button type="button" class="pg-reset underline font-bold">Dismiss</button></div>
        <div id="pgs-error" class="hidden bg-error-soft border border-error/30 rounded-xl p-4 flex items-center justify-between text-xs text-error-dark"><span class="font-semibold">Slug &#34;/return-policy.php&#34; must be unique and lowercase.</span><button type="button" class="pg-reset underline font-bold">Dismiss</button></div>
        <div id="pgs-denied" class="hidden bg-surface-card border border-error/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-1">Access Denied</strong>CMS &amp; Legal Policy permission required.</div>
        <div id="pgs-expired" class="hidden bg-surface-card border border-warning/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-2">Session Expired</strong><a href="../admin-login-desktop/AdminLoginDesktop.html" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold inline-flex items-center">Sign In Again</a></div>
      </section>

      <main id="pg-main" class="p-6 flex flex-col gap-5 text-xs">
        <section id="pgview-list" class="pgv-panel flex flex-col gap-4">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-3 flex-1">
              <div class="relative min-w-[260px] flex-1 max-w-sm">
                <span class="material-symbols-outlined text-[18px] text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2" aria-hidden="true">search</span>
                <input type="search" placeholder="Search page title or URL slug..." aria-label="Search pages" class="w-full min-h-[44px] pl-9 pr-3 rounded-lg border border-outline-variant text-xs">
              </div>
              <select aria-label="Filter by status" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-xs"><option>All Statuses</option><option>Published</option><option>Draft</option></select>
            </div>
            <span class="text-on-surface-variant">Showing 1–4 of 8 pages</span>
          </div>

          <div class="bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-navy text-on-navy">
                  <th class="bg-navy px-4 py-3 font-semibold">Page Title</th>
                  <th class="bg-navy px-4 py-3 font-semibold">URL Slug</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Last Updated By</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Status</th>
                  <th class="bg-navy px-4 py-3 font-semibold text-right">Actions</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline-variant">
                <tr class="hover:bg-surface">
                  <td class="px-4 py-3 font-bold text-navy">Return &amp; Exchange Policy</td>
                  <td class="px-4 py-3 text-on-surface-variant">/return-policy.php</td>
                  <td class="px-4 py-3">R*** Verma • 02 Dec 2026</td>
                  <td class="px-4 py-3"><span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full bg-success-soft text-success font-semibold">Published</span></td>
                  <td class="px-4 py-3 text-right space-x-2 font-semibold whitespace-nowrap">
                    <button type="button" class="pg-go-detail text-navy underline">Preview</button>
                    <button type="button" class="pg-go-edit text-info-dark underline">Edit</button>
                    <button type="button" data-pgconfirm="Unpublish Return &amp; Exchange Policy?" class="pg-confirm-trigger text-error-dark underline">Unpublish</button>
                  </td>
                </tr>
                <tr class="hover:bg-surface">
                  <td class="px-4 py-3 font-bold text-navy">Privacy Policy (DPDP Act 2023)</td>
                  <td class="px-4 py-3 text-on-surface-variant">/privacy-policy.php</td>
                  <td class="px-4 py-3">R*** Verma • 28 Nov 2026</td>
                  <td class="px-4 py-3"><span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full bg-success-soft text-success font-semibold">Published</span></td>
                  <td class="px-4 py-3 text-right space-x-2 font-semibold whitespace-nowrap">
                    <button type="button" class="pg-go-detail text-navy underline">Preview</button>
                    <button type="button" class="pg-go-edit text-info-dark underline">Edit</button>
                    <button type="button" data-pgconfirm="Unpublish Privacy Policy?" class="pg-confirm-trigger text-error-dark underline">Unpublish</button>
                  </td>
                </tr>
                <tr class="hover:bg-surface">
                  <td class="px-4 py-3 font-bold text-navy">About RR Enterprises</td>
                  <td class="px-4 py-3 text-on-surface-variant">/about.php</td>
                  <td class="px-4 py-3">A*** Sharma • 25 Nov 2026</td>
                  <td class="px-4 py-3"><span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full bg-success-soft text-success font-semibold">Published</span></td>
                  <td class="px-4 py-3 text-right space-x-2 font-semibold whitespace-nowrap">
                    <button type="button" class="pg-go-detail text-navy underline">Preview</button>
                    <button type="button" class="pg-go-edit text-info-dark underline">Edit</button>
                  </td>
                </tr>
                <tr class="hover:bg-surface">
                  <td class="px-4 py-3 font-bold text-navy">Institutional Tender Terms</td>
                  <td class="px-4 py-3 text-on-surface-variant">/tender-terms.php</td>
                  <td class="px-4 py-3">R*** Verma • 05 Dec 2026</td>
                  <td class="px-4 py-3"><span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full bg-gold-soft text-gold-dark font-semibold">Draft</span></td>
                  <td class="px-4 py-3 text-right space-x-2 font-semibold whitespace-nowrap">
                    <button type="button" class="pg-go-detail text-navy underline">Preview</button>
                    <button type="button" class="pg-go-edit text-info-dark underline">Edit</button>
                    <button type="button" data-pgconfirm="Delete draft Institutional Tender Terms?" class="pg-confirm-trigger text-error-dark underline">Delete</button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <div class="flex items-center justify-between bg-surface-card border border-outline-variant rounded-xl px-4 py-3">
            <span class="text-on-surface-variant">Page 1 of 2</span>
            <div class="flex items-center gap-1.5">
              <button type="button" class="min-h-9 px-3 rounded-lg border border-outline-variant text-on-surface-variant" disabled>Prev</button>
              <button type="button" class="min-h-9 px-3 rounded-lg bg-navy text-on-navy font-bold">1</button>
              <button type="button" class="min-h-9 px-3 rounded-lg border border-outline-variant text-navy font-semibold">2</button>
              <button type="button" class="min-h-9 px-3 rounded-lg border border-outline-variant text-navy font-semibold">Next</button>
            </div>
          </div>
        </section>

        <section id="pgview-detail" class="pgv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-6 max-w-3xl flex flex-col gap-4">
          <div class="flex items-center justify-between border-b border-outline-variant pb-3">
            <div><h2 class="font-headline text-base font-bold text-navy">Return &amp; Exchange Policy (/return-policy.php)</h2><p class="text-on-surface-variant">Revision #14 • Published 02 Dec 2026</p></div>
            <button type="button" class="pg-go-edit min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Edit Page</button>
          </div>
          <p class="text-on-surface leading-relaxed">RR Enterprises offers a 7-day size exchange on unworn ceremonial caps, shoes, and belts with intact original tags. Custom embroidered rank badges and tailored uniforms are non-returnable unless defective.</p>
        </section>

        <section id="pgview-create" class="pgv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-6 max-w-3xl flex flex-col gap-4">
          <h2 class="font-headline text-base font-bold text-navy">Add / Edit CMS Page</h2>
          <div class="grid grid-cols-2 gap-4">
            <div><label class="block font-semibold text-navy mb-1">Page Title</label><input type="text" value="Return &amp; Exchange Policy" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
            <div><label class="block font-semibold text-navy mb-1">URL Slug</label><input type="text" value="/return-policy.php" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
          </div>
          <div><label class="block font-semibold text-navy mb-1">Page Content (HTML / Markdown)</label><textarea rows="6" class="w-full rounded-lg border border-outline-variant p-3">RR Enterprises offers a 7-day size exchange on unworn ceremonial caps, shoes, and belts with intact original tags.</textarea></div>
          <div class="flex justify-end gap-2">
            <button type="button" class="pg-reset min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy font-semibold">Cancel</button>
            <button type="button" class="pg-save-btn min-h-[44px] px-5 rounded-lg bg-gold text-on-gold font-bold">Publish Page</button>
          </div>
        </section>
      </main>
    </div>
  </div>

  <div id="pg-confirm-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="Confirm Page Action">
    <div class="fixed inset-0 bg-navy/60" id="pg-confirm-backdrop"></div>
    <div class="relative bg-surface-card border border-outline-variant rounded-xl max-w-md w-full p-5 shadow-xl flex flex-col gap-3 text-xs">
      <strong class="text-navy text-base">Confirm Page Action</strong>
      <p id="pg-confirm-msg" class="text-on-surface-variant"></p>
      <div class="flex justify-end gap-2 pt-2">
        <button type="button" id="pg-confirm-cancel" class="min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy font-semibold">Cancel</button>
        <button type="button" id="pg-confirm-ok" class="min-h-[44px] px-4 rounded-lg bg-error text-on-error font-bold">Confirm</button>
      </div>
    </div>
  </div>

  <script>
    (function () {
      const sb = document.getElementById('admin-sidebar');
      document.getElementById('sidebar-toggle').addEventListener('click', () => sb.classList.toggle('is-collapsed'));
      const views = document.querySelectorAll('.pgv-panel'), btns = document.querySelectorAll('.pgv-btn');
      function showView(v) {
        views.forEach(p => p.classList.toggle('hidden', p.id !== 'pgview-' + v));
        btns.forEach(b => { const on = b.dataset.pgview === v; b.classList.toggle('bg-navy', on); b.classList.toggle('text-on-navy', on); b.classList.toggle('bg-surface', !on); b.classList.toggle('text-navy', !on); });
      }
      btns.forEach(b => b.addEventListener('click', () => showView(b.dataset.pgview)));
      document.querySelectorAll('.pg-go-detail').forEach(b => b.addEventListener('click', () => showView('detail')));
      document.querySelectorAll('.pg-go-edit').forEach(b => b.addEventListener('click', () => showView('create')));
      const main = document.getElementById('pg-main'), box = document.getElementById('pg-state-box'), sBtns = document.querySelectorAll('.pgs-btn');
      function setState(st) {
        sBtns.forEach(b => { const on = b.dataset.pgstate === st; b.classList.toggle('bg-gold', on); b.classList.toggle('text-on-gold', on); b.classList.toggle('bg-surface', !on); b.classList.toggle('text-navy', !on); });
        ['loading','empty','success','error','denied','expired'].forEach(k => document.getElementById('pgs-' + k).classList.add('hidden'));
        if (st === 'normal') { box.classList.add('hidden'); main.classList.remove('hidden'); }
        else { box.classList.remove('hidden'); document.getElementById('pgs-' + st).classList.remove('hidden'); main.classList.toggle('hidden', st !== 'success' && st !== 'error'); }
      }
      sBtns.forEach(b => b.addEventListener('click', () => setState(b.dataset.pgstate)));
      document.querySelectorAll('.pg-reset').forEach(b => b.addEventListener('click', () => { setState('normal'); showView('list'); }));
      document.querySelector('.pg-save-btn').addEventListener('click', () => { setState('success'); showView('list'); });
      const modal = document.getElementById('pg-confirm-modal'), msg = document.getElementById('pg-confirm-msg');
      document.querySelectorAll('.pg-confirm-trigger').forEach(b => b.addEventListener('click', () => { msg.textContent = b.dataset.pgconfirm; modal.classList.remove('hidden'); }));
      document.getElementById('pg-confirm-cancel').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('pg-confirm-backdrop').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('pg-confirm-ok').addEventListener('click', () => { modal.classList.add('hidden'); setState('success'); });
    })();
  </script>


</body></html><?php } ?>