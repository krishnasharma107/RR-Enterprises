<?php $pageTitle = 'Banners &amp; Homepage — RR Enterprises Admin'; ?>
<?php include __DIR__ . '/../includes/admin/head-mobile-2.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-20 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">
    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm px-3 py-2 flex items-center justify-between gap-2">
      <div class="flex items-center gap-2 min-w-0">
        <button type="button" id="mbn-drawer-open" aria-label="Open admin menu" class="w-11 h-11 rounded-lg text-navy inline-flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">menu</span></button>
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-8 w-8 rounded object-contain shrink-0">
        <span class="font-headline text-xs font-bold text-navy uppercase truncate">Banners</span>
      </div>
      <div class="flex items-center gap-1.5 shrink-0">
        <span class="px-2 py-0.5 rounded-full bg-gold-soft text-gold-dark text-[10px] font-bold">Demo data</span>
        <button type="button" data-mbnview="create" class="mbnv-btn min-h-[44px] px-3 rounded-lg bg-gold text-on-gold text-xs font-bold">+ Add</button>
      </div>
    </header>

    <div id="mbn-drawer" class="hidden fixed inset-0 z-50" role="dialog" aria-modal="true" aria-label="Admin Navigation Drawer">
      <div id="mbn-drawer-backdrop" class="fixed inset-0 bg-navy/60"></div>
      <nav class="relative w-72 max-w-[85vw] h-full bg-navy text-on-navy p-4 flex flex-col gap-2 overflow-y-auto">
        <div class="flex items-center justify-between border-b border-on-navy/15 pb-3"><span class="font-headline text-xs font-bold text-gold uppercase">Admin Panel</span><button type="button" id="mbn-drawer-close" aria-label="Close menu" class="w-11 h-11 rounded-lg text-on-navy inline-flex items-center justify-center"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">close</span></button></div>
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Dashboard</a>
        <a href="banners.php" class="min-h-[44px] px-3 rounded-lg bg-gold text-on-gold font-bold flex items-center text-xs">Banners &amp; Homepage</a>
        <a href="../admin-reviews-mobile/AdminReviewsMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Reviews</a>
        <a href="../admin-media-mobile/AdminMediaMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Media Library</a>
        <a href="../admin-notifications-mobile/AdminNotificationsMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Notifications</a>
        <a href="../admin-activity-mobile/AdminActivityMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Activity Center</a>
        <a href="../admin-support-mobile/AdminSupportMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Support &amp; Enquiries</a>
        <a href="../admin-pages-mobile/AdminPagesMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Pages &amp; Policies</a>
        <a href="../admin-seo-mobile/AdminSeoMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">SEO Manager</a>
        <a href="../admin-login-mobile/AdminLoginMobile.html" class="mt-auto min-h-[44px] px-3 rounded-lg bg-error text-on-error font-bold flex items-center text-xs">Logout</a>
      </nav>
    </div>

    <div class="px-3 pt-2 flex items-center justify-between gap-2 text-[11px]">
      <span class="px-2 py-0.5 rounded bg-info-soft text-info-dark font-semibold">RBAC: Marketing</span>
      <span class="text-on-surface-variant">6 total slots</span>
    </div>

    <section class="px-3 pt-2 flex items-center gap-1.5 overflow-x-auto text-[11px]">
      <button type="button" data-mbnview="list" class="mbnv-btn min-h-[44px] px-3 rounded-full bg-navy text-on-navy font-semibold whitespace-nowrap">All Banners</button>
      <button type="button" data-mbnview="detail" class="mbnv-btn min-h-[44px] px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Detail</button>
      <button type="button" data-mbnview="create" class="mbnv-btn min-h-[44px] px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Add / Edit</button>
    </section>

    <section class="px-3 pt-2 flex items-center gap-1.5 overflow-x-auto text-[11px]">
      <button type="button" data-mbnstate="normal" class="mbns-btn min-h-9 px-2.5 rounded-lg bg-gold text-on-gold font-bold whitespace-nowrap">Active</button>
      <button type="button" data-mbnstate="loading" class="mbns-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Loading</button>
      <button type="button" data-mbnstate="empty" class="mbns-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Empty</button>
      <button type="button" data-mbnstate="success" class="mbns-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Success</button>
      <button type="button" data-mbnstate="error" class="mbns-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Error</button>
      <button type="button" data-mbnstate="denied" class="mbns-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Denied</button>
      <button type="button" data-mbnstate="expired" class="mbns-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Expired</button>
    </section>

    <section id="mbn-state-box" class="hidden px-3 pt-3 text-xs">
      <div id="mbns-loading" class="hidden h-40 bg-surface-card border border-outline-variant rounded-xl animate-pulse"></div>
      <div id="mbns-empty" class="hidden bg-surface-card border border-outline-variant rounded-xl p-6 text-center"><strong class="text-navy block mb-1">No Banners Match</strong><button type="button" class="mbn-reset mt-2 min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Reset Filters</button></div>
      <div id="mbns-success" class="hidden bg-success-soft border border-success/30 rounded-xl p-3 flex items-center justify-between text-success font-semibold"><span>Banner saved &amp; cache cleared.</span><button type="button" class="mbn-reset underline">Dismiss</button></div>
      <div id="mbns-error" class="hidden bg-error-soft border border-error/30 rounded-xl p-3 flex items-center justify-between text-error-dark font-semibold"><span>Image resolution below minimum.</span><button type="button" class="mbn-reset underline">Dismiss</button></div>
      <div id="mbns-denied" class="hidden bg-surface-card border border-error/40 rounded-xl p-6 text-center"><strong class="text-navy block mb-1">Access Denied</strong>Marketing permission required.</div>
      <div id="mbns-expired" class="hidden bg-surface-card border border-warning/40 rounded-xl p-6 text-center"><strong class="text-navy block mb-2">Session Expired</strong><a href="../admin-login-mobile/AdminLoginMobile.html" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold inline-flex items-center">Sign In Again</a></div>
    </section>

    <main id="mbn-main" class="p-3 flex flex-col gap-3 text-xs">
      <section id="mbnview-list" class="mbnv-panel flex flex-col gap-3">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-2">
          <input type="search" placeholder="Search banner title..." aria-label="Search banners" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3 text-xs">
          <div class="grid grid-cols-2 gap-2">
            <select aria-label="Placement" class="min-h-[44px] rounded-lg border border-outline-variant px-2 text-xs"><option>All Placements</option><option>Hero Carousel</option><option>Promo Strip</option></select>
            <select aria-label="Status" class="min-h-[44px] rounded-lg border border-outline-variant px-2 text-xs"><option>All Status</option><option>Live</option><option>Scheduled</option></select>
          </div>
        </div>

        <article class="bg-surface-card border border-outline-variant rounded-xl overflow-hidden">
          <img src="https://lh3.googleusercontent.com/aida/ALJJyrAMLcAMuFE6A7ScTJG5s8k6kx5LbctbYJ1kCmvl753LbTXh8hUbIhf9K5wh4SU4A7vqPby8qbGgpXVPd7lMH-YlrAIoIRX9kPOlCq3u-gFkYQ8mN-GXKyIAuB5S1ddGmEClGH6FppyVk2thN1f6FmQE21EDgOXoxCKe1EM5Xcz2P1Ap29sVfRVQTh6AcjZ-3FzQpybwJcj-pnfFH03pXnASJdW_u04_cc-cORKBFiKN_DL3VxZCY0ukKWas" alt="Navy Banner" class="w-full h-32 object-cover">
          <div class="p-3 flex flex-col gap-2">
            <div class="flex justify-between items-start gap-2">
              <div><strong class="text-navy block">Slot #1 • Navy Ceremonial</strong><span class="text-on-surface-variant">01 Dec – 31 Dec 2026 • CTR 4.8%</span></div>
              <span class="inline-flex items-center whitespace-nowrap px-2 py-0.5 rounded bg-success-soft text-success font-semibold">Live</span>
            </div>
            <div class="flex justify-between items-center pt-2 border-t border-outline-variant font-semibold">
              <button type="button" class="mbn-go-detail text-navy underline">Detail</button>
              <button type="button" class="mbn-go-edit text-info-dark underline">Edit</button>
              <button type="button" data-mbnconfirm="Unpublish Slot #1?" class="mbn-confirm-trigger text-error-dark underline">Unpublish</button>
            </div>
          </div>
        </article>

        <article class="bg-surface-card border border-outline-variant rounded-xl overflow-hidden">
          <img src="https://lh3.googleusercontent.com/aida/ALJJyrAXQhAYTPw1HG5vQ8qfdV7JXzjXE90JY3smWZ8lMMeRCd73y28QQjlTcq1_WhHcUzjMEyh9z9aYjUvuYz9kyXsJhbKmo7l0RgBA6MV8kF-bc1lkb6EX-pWHp6k8stJE-EIQC-bUpOH_dMkQMD5VYZP-ToGmNbkcwyJ92pdleDcdmrPeF3R_Qv6cYlg869VM3w1RLoRrjCBcXN-o-XBTLOHgWFWVOvMLlOKDfrzLzKKqwrwW02K8jVAQSj51" alt="Army Banner" class="w-full h-32 object-cover">
          <div class="p-3 flex flex-col gap-2">
            <div class="flex justify-between items-start gap-2">
              <div><strong class="text-navy block">Slot #2 • Army Bulk Gear</strong><span class="text-on-surface-variant">Starts 15 Dec 2026</span></div>
              <span class="inline-flex items-center whitespace-nowrap px-2 py-0.5 rounded bg-gold-soft text-gold-dark font-semibold">Scheduled</span>
            </div>
            <div class="flex justify-between items-center pt-2 border-t border-outline-variant font-semibold">
              <button type="button" class="mbn-go-detail text-navy underline">Detail</button>
              <button type="button" class="mbn-go-edit text-info-dark underline">Edit</button>
              <button type="button" data-mbnconfirm="Delete Slot #2?" class="mbn-confirm-trigger text-error-dark underline">Delete</button>
            </div>
          </div>
        </article>

        <div class="flex items-center justify-between bg-surface-card border border-outline-variant rounded-xl px-3 py-2">
          <span class="text-on-surface-variant">Page 1 of 2</span>
          <div class="flex gap-1.5">
            <button type="button" class="min-h-[44px] px-3 rounded-lg border border-outline-variant text-on-surface-variant" disabled>Prev</button>
            <button type="button" class="min-h-[44px] px-3 rounded-lg bg-navy text-on-navy font-bold">Next</button>
          </div>
        </div>
      </section>

      <section id="mbnview-detail" class="mbnv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3">
        <strong class="text-navy text-sm">Slot #1 • Indian Navy Ceremonial</strong>
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrAMLcAMuFE6A7ScTJG5s8k6kx5LbctbYJ1kCmvl753LbTXh8hUbIhf9K5wh4SU4A7vqPby8qbGgpXVPd7lMH-YlrAIoIRX9kPOlCq3u-gFkYQ8mN-GXKyIAuB5S1ddGmEClGH6FppyVk2thN1f6FmQE21EDgOXoxCKe1EM5Xcz2P1Ap29sVfRVQTh6AcjZ-3FzQpybwJcj-pnfFH03pXnASJdW_u04_cc-cORKBFiKN_DL3VxZCY0ukKWas" alt="Banner preview" class="w-full h-36 object-cover rounded-lg">
        <div class="grid grid-cols-2 gap-2">
          <div class="p-2.5 rounded-lg bg-surface border border-outline-variant"><span class="text-on-surface-variant block">Impressions</span><strong class="text-navy">48,920</strong></div>
          <div class="p-2.5 rounded-lg bg-surface border border-outline-variant"><span class="text-on-surface-variant block">CTR</span><strong class="text-success">4.80%</strong></div>
        </div>
        <p class="text-on-surface-variant">Target: /category/indian-navy • Updated by A*** Sharma</p>
        <button type="button" class="mbn-go-edit min-h-[44px] rounded-lg bg-gold text-on-gold font-bold">Edit Banner</button>
      </section>

      <section id="mbnview-create" class="mbnv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3">
        <h2 class="font-headline text-base font-bold text-navy">Add / Edit Banner</h2>
        <div><label class="block font-semibold text-navy mb-1">Banner Title</label><input type="text" value="Indian Navy Ceremonial Gear" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm"></div>
        <div><label class="block font-semibold text-navy mb-1">Target URL</label><input type="text" value="/category/indian-navy" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm"></div>
        <div><label class="block font-semibold text-navy mb-1">Placement</label><select class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm"><option>Homepage Hero Carousel</option><option>Promo Strip</option></select></div>
        <button type="button" class="mbn-save-btn min-h-[44px] rounded-lg bg-gold text-on-gold font-bold">Publish Banner</button>
      </section>
    </main>

    <nav aria-label="Admin Mobile Navigation" style="padding-bottom: env(safe-area-inset-bottom, 0px);" class="fixed bottom-0 inset-x-0 z-40 bg-navy text-on-navy border-t border-gold/40 shadow-lg">
      <div class="grid grid-cols-5">
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">dashboard</span><span class="text-[11px]">Dashboard</span></a>
        <a href="../admin-orders-mobile/AdminOrdersMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">shopping_bag</span><span class="text-[11px]">Orders</span></a>
        <a href="../admin-products-mobile/AdminProductsMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">inventory_2</span><span class="text-[11px]">Products</span></a>
        <a href="../admin-notifications-mobile/AdminNotificationsMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">notifications</span><span class="text-[11px]">Alerts</span></a>
        <button type="button" id="mbn-bottom-more" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-gold font-bold"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">menu</span><span class="text-[11px]">More</span></button>
      </div>
    </nav>
  </div>

  <div id="mbn-confirm-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="Confirm Action">
    <div class="fixed inset-0 bg-navy/60" id="mbn-confirm-backdrop"></div>
    <div class="relative bg-surface-card border border-outline-variant rounded-xl w-full max-w-sm p-4 flex flex-col gap-3 text-xs">
      <strong class="text-navy text-sm">Confirm Action</strong>
      <p id="mbn-confirm-msg" class="text-on-surface-variant"></p>
      <div class="flex justify-end gap-2">
        <button type="button" id="mbn-confirm-cancel" class="min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy font-semibold">Cancel</button>
        <button type="button" id="mbn-confirm-ok" class="min-h-[44px] px-4 rounded-lg bg-error text-on-error font-bold">Confirm</button>
      </div>
    </div>
  </div>

  <script>
    (function () {
      const dr = document.getElementById('mbn-drawer');
      document.getElementById('mbn-drawer-open').addEventListener('click', () => dr.classList.remove('hidden'));
      document.getElementById('mbn-bottom-more').addEventListener('click', () => dr.classList.remove('hidden'));
      document.getElementById('mbn-drawer-close').addEventListener('click', () => dr.classList.add('hidden'));
      document.getElementById('mbn-drawer-backdrop').addEventListener('click', () => dr.classList.add('hidden'));
      const views = document.querySelectorAll('.mbnv-panel'), btns = document.querySelectorAll('.mbnv-btn');
      function showView(v) {
        views.forEach(p => p.classList.toggle('hidden', p.id !== 'mbnview-' + v));
        btns.forEach(x => { const on = x.dataset.mbnview === v; x.classList.toggle('bg-navy', on); x.classList.toggle('text-on-navy', on); x.classList.toggle('bg-surface-card', !on); x.classList.toggle('text-navy', !on); });
      }
      btns.forEach(b => b.addEventListener('click', () => showView(b.dataset.mbnview)));
      document.querySelectorAll('.mbn-go-detail').forEach(b => b.addEventListener('click', () => showView('detail')));
      document.querySelectorAll('.mbn-go-edit').forEach(b => b.addEventListener('click', () => showView('create')));
      const main = document.getElementById('mbn-main'), box = document.getElementById('mbn-state-box'), sBtns = document.querySelectorAll('.mbns-btn');
      function setState(st) {
        sBtns.forEach(b => { const on = b.dataset.mbnstate === st; b.classList.toggle('bg-gold', on); b.classList.toggle('text-on-gold', on); b.classList.toggle('bg-surface-card', !on); b.classList.toggle('text-navy', !on); });
        ['loading','empty','success','error','denied','expired'].forEach(k => document.getElementById('mbns-' + k).classList.add('hidden'));
        if (st === 'normal') { box.classList.add('hidden'); main.classList.remove('hidden'); }
        else { box.classList.remove('hidden'); document.getElementById('mbns-' + st).classList.remove('hidden'); main.classList.toggle('hidden', st !== 'success' && st !== 'error'); }
      }
      sBtns.forEach(b => b.addEventListener('click', () => setState(b.dataset.mbnstate)));
      document.querySelectorAll('.mbn-reset').forEach(b => b.addEventListener('click', () => { setState('normal'); showView('list'); }));
      document.querySelector('.mbn-save-btn').addEventListener('click', () => { setState('success'); showView('list'); });
      const modal = document.getElementById('mbn-confirm-modal'), msg = document.getElementById('mbn-confirm-msg');
      document.querySelectorAll('.mbn-confirm-trigger').forEach(b => b.addEventListener('click', () => { msg.textContent = b.dataset.mbnconfirm; modal.classList.remove('hidden'); }));
      document.getElementById('mbn-confirm-cancel').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('mbn-confirm-backdrop').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('mbn-confirm-ok').addEventListener('click', () => { modal.classList.add('hidden'); setState('success'); });
    })();
  </script>


</body></html>