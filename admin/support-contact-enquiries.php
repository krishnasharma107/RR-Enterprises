<?php require_once __DIR__ . '/../includes/device.php'; ?>
<?php if (rr_is_mobile()) { ?>
<?php $pageTitle = 'Support &amp; Enquiries — RR Enterprises Admin'; ?>
<?php include __DIR__ . '/../includes/admin/head-mobile-1.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-20 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">
    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm px-3 py-2 flex items-center justify-between gap-2">
      <div class="flex items-center gap-2 min-w-0">
        <button type="button" id="msp-drawer-open" aria-label="Open menu" class="w-11 h-11 rounded-lg text-navy inline-flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">menu</span></button>
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrDdLPcag8QuyqWnftJVtWoBiVEMlV93khwNyHzAu1CFpErEAO_pYpbxfqgFLotY7dxqEl291l_dvOW-AuXIOEoUllTKuW0nNGjmCe3YlWyg94NzinbF14afJIEraE1BTex-aA1m8NZFtUYcxFRsOHnroeprXesL2PG6P3ylpT1laXzhbHj1T6KXeN5N6SdXaVhmPQTpDeOruls32JXz_qfp53-7uktAYkeu0vuFaBTwf6o9j1h-LijFIVSHBw" alt="RR Enterprises" class="h-8 w-8 rounded object-contain shrink-0">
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


</body></html><?php } else { ?>
<?php $pageTitle = 'Support &amp; Contact Enquiries — RR Enterprises Admin'; ?>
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
          <a href="../admin-seo-desktop/AdminSeoDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">travel_explore</span><span class="sb-text">SEO Manager</span></a>
        </div>
        <div>
          <p class="sb-group-hdr px-2.5 mb-1 text-[10px] font-bold tracking-wider uppercase text-on-navy/50">System &amp; Support</p>
          <a href="support.php" class="sb-item flex items-center gap-3 px-3 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold font-title font-bold"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">support_agent</span><span class="sb-text">Support &amp; Enquiries</span></a>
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
            <span class="font-semibold text-navy" aria-current="page">Support &amp; Contact Enquiries</span>
          </nav>
          <span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark text-[11px] font-bold">Demo data</span>
          <span class="px-2.5 py-1 rounded-full bg-info-soft text-info-dark text-[11px] font-semibold">RBAC: Support Lead / Admin</span>
        </div>
        <button type="button" data-spview="create" class="spv-btn min-h-[44px] px-4 rounded-lg bg-gold text-on-gold text-xs font-bold">+ Create Ticket</button>
      </header>

      <div class="bg-surface-card border-b border-outline-variant px-6 py-2.5 flex flex-wrap items-center justify-between gap-3 text-xs">
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">View:</span>
          <button type="button" data-spview="tickets" class="spv-btn min-h-8 px-3 rounded-lg bg-navy text-on-navy font-semibold">Tickets (24)</button>
          <button type="button" data-spview="enquiries" class="spv-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Contact Enquiries (11)</button>
          <button type="button" data-spview="detail" class="spv-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Thread Detail</button>
          <button type="button" data-spview="create" class="spv-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Add / Reply</button>
        </div>
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">State:</span>
          <button type="button" data-spstate="normal" class="sps-btn min-h-8 px-2.5 rounded-lg bg-gold text-on-gold font-bold">Active</button>
          <button type="button" data-spstate="loading" class="sps-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Loading</button>
          <button type="button" data-spstate="empty" class="sps-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Empty</button>
          <button type="button" data-spstate="success" class="sps-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Success</button>
          <button type="button" data-spstate="error" class="sps-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Error</button>
          <button type="button" data-spstate="denied" class="sps-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Access Denied</button>
          <button type="button" data-spstate="expired" class="sps-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Session Expired</button>
        </div>
      </div>

      <section id="sp-state-box" class="hidden p-6">
        <div id="sps-loading" class="hidden h-56 bg-surface-card border border-outline-variant rounded-xl animate-pulse"></div>
        <div id="sps-empty" class="hidden bg-surface-card border border-outline-variant rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-1">No Open Tickets or Enquiries</strong><button type="button" class="sp-reset mt-2 min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Reset Filters</button></div>
        <div id="sps-success" class="hidden bg-success-soft border border-success/30 rounded-xl p-4 flex items-center justify-between text-xs text-success"><span class="font-semibold">Ticket response sent and SLA status updated.</span><button type="button" class="sp-reset underline font-bold">Dismiss</button></div>
        <div id="sps-error" class="hidden bg-error-soft border border-error/30 rounded-xl p-4 flex items-center justify-between text-xs text-error-dark"><span class="font-semibold">Failed to send reply: response body cannot be empty.</span><button type="button" class="sp-reset underline font-bold">Dismiss</button></div>
        <div id="sps-denied" class="hidden bg-surface-card border border-error/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-1">Access Denied</strong>Support Desk role required to view customer threads.</div>
        <div id="sps-expired" class="hidden bg-surface-card border border-warning/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-2">Session Expired</strong><a href="../admin-login-desktop/AdminLoginDesktop.html" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold inline-flex items-center">Sign In Again</a></div>
      </section>

      <main id="sp-main" class="p-6 flex flex-col gap-5 text-xs">
        <!-- Tab 1: Tickets -->
        <section id="spview-tickets" class="spv-panel flex flex-col gap-4">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-3 flex-1">
              <div class="relative min-w-[260px] flex-1 max-w-sm">
                <span class="material-symbols-outlined text-[18px] text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2" aria-hidden="true">search</span>
                <input type="search" placeholder="Search ticket ID, order #, or masked email..." aria-label="Search tickets" class="w-full min-h-[44px] pl-9 pr-3 rounded-lg border border-outline-variant text-xs">
              </div>
              <select aria-label="Filter by status" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-xs"><option>All Statuses</option><option>Open</option><option>Pending Customer</option><option>Resolved</option></select>
              <select aria-label="Filter by priority" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-xs"><option>All Priorities</option><option>High (SLA &lt; 4h)</option><option>Normal</option></select>
            </div>
            <span class="text-on-surface-variant">PII masked • Click Detail to unmask in audit log</span>
          </div>

          <div class="bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-navy text-on-navy">
                  <th class="bg-navy px-4 py-3 font-semibold">Ticket &amp; Subject</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Customer (Masked)</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Priority / SLA</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Status</th>
                  <th class="bg-navy px-4 py-3 font-semibold text-right">Actions</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline-variant">
                <tr class="hover:bg-surface">
                  <td class="px-4 py-3"><strong class="text-navy block">#TCK-3104 • Size Exchange Request</strong><span class="text-on-surface-variant">Order #RRE-49088 • Peak Cap 56cm → 58cm</span></td>
                  <td class="px-4 py-3"><span class="block text-navy font-medium">K*** Menon</span><span class="text-on-surface-variant">k***@gmail.com • +91 98*** ***14</span></td>
                  <td class="px-4 py-3"><span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full bg-error-soft text-error-dark font-semibold">High • 2h left</span></td>
                  <td class="px-4 py-3"><span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full bg-gold-soft text-gold-dark font-semibold">Open</span></td>
                  <td class="px-4 py-3 text-right space-x-2 font-semibold whitespace-nowrap">
                    <button type="button" class="sp-go-detail text-navy underline">Thread</button>
                    <button type="button" class="sp-go-reply text-info-dark underline">Reply</button>
                    <button type="button" data-spconfirm="Mark ticket #TCK-3104 as Resolved?" class="sp-confirm-trigger text-success underline">Resolve</button>
                  </td>
                </tr>
                <tr class="hover:bg-surface">
                  <td class="px-4 py-3"><strong class="text-navy block">#TCK-3103 • GST Invoice Copy</strong><span class="text-on-surface-variant">Order #RRE-49071 • Need B2B GSTIN update</span></td>
                  <td class="px-4 py-3"><span class="block text-navy font-medium">S*** Kulkarni</span><span class="text-on-surface-variant">s***@maritime.in • +91 97*** ***09</span></td>
                  <td class="px-4 py-3"><span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full bg-info-soft text-info-dark font-semibold">Normal</span></td>
                  <td class="px-4 py-3"><span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full bg-success-soft text-success font-semibold">Resolved</span></td>
                  <td class="px-4 py-3 text-right space-x-2 font-semibold whitespace-nowrap">
                    <button type="button" class="sp-go-detail text-navy underline">Thread</button>
                    <button type="button" data-spconfirm="Reopen ticket #TCK-3103?" class="sp-confirm-trigger text-error-dark underline">Reopen</button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <div class="flex items-center justify-between bg-surface-card border border-outline-variant rounded-xl px-4 py-3">
            <span class="text-on-surface-variant">Showing 1–2 of 24 tickets</span>
            <div class="flex items-center gap-1.5">
              <button type="button" class="min-h-9 px-3 rounded-lg border border-outline-variant text-on-surface-variant" disabled>Prev</button>
              <button type="button" class="min-h-9 px-3 rounded-lg bg-navy text-on-navy font-bold">1</button>
              <button type="button" class="min-h-9 px-3 rounded-lg border border-outline-variant text-navy font-semibold">2</button>
              <button type="button" class="min-h-9 px-3 rounded-lg border border-outline-variant text-navy font-semibold">Next</button>
            </div>
          </div>
        </section>

        <!-- Tab 2: Contact Enquiries -->
        <section id="spview-enquiries" class="spv-panel hidden flex flex-col gap-4">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-3 flex-1">
              <div class="relative min-w-[260px] flex-1 max-w-sm">
                <span class="material-symbols-outlined text-[18px] text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2" aria-hidden="true">search</span>
                <input type="search" placeholder="Search contact enquiry..." aria-label="Search enquiries" class="w-full min-h-[44px] pl-9 pr-3 rounded-lg border border-outline-variant text-xs">
              </div>
              <select aria-label="Filter by source" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-xs"><option>All Topics</option><option>Custom Sizing</option><option>Institutional Quote</option><option>Store Visit</option></select>
            </div>
            <span class="text-on-surface-variant">From contact.php public form</span>
          </div>

          <div class="bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-navy text-on-navy">
                  <th class="bg-navy px-4 py-3 font-semibold">Enquiry ID &amp; Topic</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Sender (Masked)</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Message Excerpt</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Status</th>
                  <th class="bg-navy px-4 py-3 font-semibold text-right">Actions</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline-variant">
                <tr class="hover:bg-surface">
                  <td class="px-4 py-3"><strong class="text-navy block">#ENQ-904 • Custom Epaulette Crest</strong><span class="text-on-surface-variant">06 Dec 2026</span></td>
                  <td class="px-4 py-3"><span class="block text-navy font-medium">Capt. P*** Rao</span><span class="text-on-surface-variant">p***@fleet.co.in • +91 99*** ***21</span></td>
                  <td class="px-4 py-3 max-w-xs truncate">Looking for 30 pairs of custom embroidered shoulder slides for cadet batch.</td>
                  <td class="px-4 py-3"><span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full bg-gold-soft text-gold-dark font-semibold">New</span></td>
                  <td class="px-4 py-3 text-right space-x-2 font-semibold whitespace-nowrap">
                    <button type="button" class="sp-go-detail text-navy underline">View</button>
                    <button type="button" class="sp-go-reply text-info-dark underline">Reply</button>
                    <button type="button" data-spconfirm="Convert #ENQ-904 to Support Ticket?" class="sp-confirm-trigger text-success underline">Convert</button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>

        <!-- Detail View -->
        <section id="spview-detail" class="spv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-6 max-w-3xl flex flex-col gap-4">
          <div class="flex items-center justify-between border-b border-outline-variant pb-3">
            <div>
              <h2 class="font-headline text-base font-bold text-navy">#TCK-3104 • Size Exchange Request (Order #RRE-49088)</h2>
              <p class="text-on-surface-variant">K*** Menon (k***@gmail.com) • Assigned to Support Team</p>
            </div>
            <span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full bg-gold-soft text-gold-dark font-semibold">Open</span>
          </div>
          <div class="flex flex-col gap-3">
            <div class="p-3.5 rounded-xl bg-surface border border-outline-variant">
              <strong class="text-navy block mb-1">Customer (05 Dec, 18:20 IST)</strong>
              <p class="text-on-surface">Received the Indian Navy Peak Cap in 56cm, need to exchange for 58cm before Monday parade.</p>
            </div>
            <div class="p-3.5 rounded-xl bg-info-soft/50 border border-info/20">
              <strong class="text-navy block mb-1">Internal Note — Support Lead</strong>
              <p class="text-on-surface">58cm stock verified (3 units). Express pickup scheduled via Delhivery.</p>
            </div>
          </div>
          <div class="flex justify-end gap-2">
            <button type="button" class="sp-go-reply min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Reply to Customer</button>
            <button type="button" data-spconfirm="Close ticket #TCK-3104?" class="sp-confirm-trigger min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy font-semibold">Close Ticket</button>
          </div>
        </section>

        <!-- Add / Edit Reply Form -->
        <section id="spview-create" class="spv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-6 max-w-2xl flex flex-col gap-4">
          <h2 class="font-headline text-base font-bold text-navy">Create Ticket / Send Support Reply</h2>
          <div class="grid grid-cols-2 gap-4">
            <div><label class="block font-semibold text-navy mb-1">Ticket / Order Reference</label><input type="text" value="#TCK-3104 (Order #RRE-49088)" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
            <div><label class="block font-semibold text-navy mb-1">Update Status</label><select class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"><option>Pending Customer</option><option>Open</option><option>Resolved</option></select></div>
          </div>
          <div><label class="block font-semibold text-navy mb-1">Message to Customer</label><textarea rows="4" class="w-full rounded-lg border border-outline-variant p-3">Hello, your reverse pickup for the 56cm Peak Cap is scheduled for tomorrow morning, and the 58cm replacement will dispatch immediately.</textarea></div>
          <div class="flex justify-end gap-2">
            <button type="button" class="sp-reset min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy font-semibold">Cancel</button>
            <button type="button" class="sp-save-btn min-h-[44px] px-5 rounded-lg bg-gold text-on-gold font-bold">Send Reply</button>
          </div>
        </section>
      </main>
    </div>
  </div>

  <div id="sp-confirm-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="Confirm Support Action">
    <div class="fixed inset-0 bg-navy/60" id="sp-confirm-backdrop"></div>
    <div class="relative bg-surface-card border border-outline-variant rounded-xl max-w-md w-full p-5 shadow-xl flex flex-col gap-3 text-xs">
      <strong class="text-navy text-base">Confirm Action</strong>
      <p id="sp-confirm-msg" class="text-on-surface-variant"></p>
      <div class="flex justify-end gap-2 pt-2">
        <button type="button" id="sp-confirm-cancel" class="min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy font-semibold">Cancel</button>
        <button type="button" id="sp-confirm-ok" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Confirm</button>
      </div>
    </div>
  </div>

  <script>
    (function () {
      const sb = document.getElementById('admin-sidebar');
      document.getElementById('sidebar-toggle').addEventListener('click', () => sb.classList.toggle('is-collapsed'));
      const views = document.querySelectorAll('.spv-panel'), btns = document.querySelectorAll('.spv-btn');
      function showView(v) {
        views.forEach(p => p.classList.toggle('hidden', p.id !== 'spview-' + v));
        btns.forEach(b => { const on = b.dataset.spview === v; b.classList.toggle('bg-navy', on); b.classList.toggle('text-on-navy', on); b.classList.toggle('bg-surface', !on); b.classList.toggle('text-navy', !on); });
      }
      btns.forEach(b => b.addEventListener('click', () => showView(b.dataset.spview)));
      document.querySelectorAll('.sp-go-detail').forEach(b => b.addEventListener('click', () => showView('detail')));
      document.querySelectorAll('.sp-go-reply').forEach(b => b.addEventListener('click', () => showView('create')));
      const main = document.getElementById('sp-main'), box = document.getElementById('sp-state-box'), sBtns = document.querySelectorAll('.sps-btn');
      function setState(st) {
        sBtns.forEach(b => { const on = b.dataset.spstate === st; b.classList.toggle('bg-gold', on); b.classList.toggle('text-on-gold', on); b.classList.toggle('bg-surface', !on); b.classList.toggle('text-navy', !on); });
        ['loading','empty','success','error','denied','expired'].forEach(k => document.getElementById('sps-' + k).classList.add('hidden'));
        if (st === 'normal') { box.classList.add('hidden'); main.classList.remove('hidden'); }
        else { box.classList.remove('hidden'); document.getElementById('sps-' + st).classList.remove('hidden'); main.classList.toggle('hidden', st !== 'success' && st !== 'error'); }
      }
      sBtns.forEach(b => b.addEventListener('click', () => setState(b.dataset.spstate)));
      document.querySelectorAll('.sp-reset').forEach(b => b.addEventListener('click', () => { setState('normal'); showView('tickets'); }));
      document.querySelector('.sp-save-btn').addEventListener('click', () => { setState('success'); showView('tickets'); });
      const modal = document.getElementById('sp-confirm-modal'), msg = document.getElementById('sp-confirm-msg');
      document.querySelectorAll('.sp-confirm-trigger').forEach(b => b.addEventListener('click', () => { msg.textContent = b.dataset.spconfirm; modal.classList.remove('hidden'); }));
      document.getElementById('sp-confirm-cancel').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('sp-confirm-backdrop').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('sp-confirm-ok').addEventListener('click', () => { modal.classList.add('hidden'); setState('success'); });
    })();
  </script>


</body></html><?php } ?>