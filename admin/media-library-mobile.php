<?php $pageTitle = 'Media Library — RR Enterprises Admin'; ?>
<?php include __DIR__ . '/../includes/admin/head-mobile-2.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-20 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">
    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm px-3 py-2 flex items-center justify-between gap-2">
      <div class="flex items-center gap-2 min-w-0">
        <button type="button" id="mmd-drawer-open" aria-label="Open menu" class="w-11 h-11 rounded-lg text-navy inline-flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">menu</span></button>
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-8 w-8 rounded object-contain shrink-0">
        <span class="font-headline text-xs font-bold text-navy uppercase truncate">Media Library</span>
      </div>
      <div class="flex items-center gap-1.5 shrink-0">
        <span class="px-2 py-0.5 rounded-full bg-gold-soft text-gold-dark text-[10px] font-bold">Demo data</span>
        <button type="button" data-mmdview="create" class="mmdv-btn min-h-[44px] px-3 rounded-lg bg-gold text-on-gold text-xs font-bold">+ Upload</button>
      </div>
    </header>

    <div id="mmd-drawer" class="hidden fixed inset-0 z-50" role="dialog" aria-modal="true" aria-label="Admin Navigation Drawer">
      <div id="mmd-drawer-backdrop" class="fixed inset-0 bg-navy/60"></div>
      <nav class="relative w-72 max-w-[85vw] h-full bg-navy text-on-navy p-4 flex flex-col gap-2 overflow-y-auto">
        <div class="flex items-center justify-between border-b border-on-navy/15 pb-3"><span class="font-headline text-xs font-bold text-gold uppercase">Admin Panel</span><button type="button" id="mmd-drawer-close" aria-label="Close menu" class="w-11 h-11 rounded-lg text-on-navy inline-flex items-center justify-center"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">close</span></button></div>
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Dashboard</a>
        <a href="../admin-banners-mobile/AdminBannersMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Banners &amp; Homepage</a>
        <a href="../admin-reviews-mobile/AdminReviewsMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Reviews</a>
        <a href="media.php" class="min-h-[44px] px-3 rounded-lg bg-gold text-on-gold font-bold flex items-center text-xs">Media Library</a>
        <a href="../admin-notifications-mobile/AdminNotificationsMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Notifications</a>
        <a href="../admin-activity-mobile/AdminActivityMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Activity Center</a>
        <a href="../admin-support-mobile/AdminSupportMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Support &amp; Enquiries</a>
        <a href="../admin-pages-mobile/AdminPagesMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Pages &amp; Policies</a>
        <a href="../admin-seo-mobile/AdminSeoMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">SEO Manager</a>
        <a href="../admin-login-mobile/AdminLoginMobile.html" class="mt-auto min-h-[44px] px-3 rounded-lg bg-error text-on-error font-bold flex items-center text-xs">Logout</a>
      </nav>
    </div>

    <div class="px-3 pt-2 flex items-center justify-between gap-2 text-[11px]">
      <span class="px-2 py-0.5 rounded bg-info-soft text-info-dark font-semibold">RBAC: Catalog</span>
      <span class="text-on-surface-variant">1.4 GB / 10 GB used</span>
    </div>

    <section class="px-3 pt-2 flex items-center gap-1.5 overflow-x-auto text-[11px]">
      <button type="button" data-mmdview="list" class="mmdv-btn min-h-[44px] px-3 rounded-full bg-navy text-on-navy font-semibold whitespace-nowrap">Assets (142)</button>
      <button type="button" data-mmdview="detail" class="mmdv-btn min-h-[44px] px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Detail</button>
      <button type="button" data-mmdview="create" class="mmdv-btn min-h-[44px] px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Upload / Edit</button>
    </section>

    <section class="px-3 pt-2 flex items-center gap-1.5 overflow-x-auto text-[11px]">
      <button type="button" data-mmdstate="normal" class="mmds-btn min-h-9 px-2.5 rounded-lg bg-gold text-on-gold font-bold whitespace-nowrap">Active</button>
      <button type="button" data-mmdstate="loading" class="mmds-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Loading</button>
      <button type="button" data-mmdstate="empty" class="mmds-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Empty</button>
      <button type="button" data-mmdstate="success" class="mmds-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Success</button>
      <button type="button" data-mmdstate="error" class="mmds-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Error</button>
      <button type="button" data-mmdstate="denied" class="mmds-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Denied</button>
      <button type="button" data-mmdstate="expired" class="mmds-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Expired</button>
    </section>

    <section id="mmd-state-box" class="hidden px-3 pt-3 text-xs">
      <div id="mmds-loading" class="hidden h-40 bg-surface-card border border-outline-variant rounded-xl animate-pulse"></div>
      <div id="mmds-empty" class="hidden bg-surface-card border border-outline-variant rounded-xl p-6 text-center"><strong class="text-navy block mb-1">No Media Assets</strong><button type="button" class="mmd-reset mt-2 min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Reset</button></div>
      <div id="mmds-success" class="hidden bg-success-soft border border-success/30 rounded-xl p-3 flex items-center justify-between text-success font-semibold"><span>Asset saved.</span><button type="button" class="mmd-reset underline">Dismiss</button></div>
      <div id="mmds-error" class="hidden bg-error-soft border border-error/30 rounded-xl p-3 flex items-center justify-between text-error-dark font-semibold"><span>File exceeds 5 MB limit.</span><button type="button" class="mmd-reset underline">Dismiss</button></div>
      <div id="mmds-denied" class="hidden bg-surface-card border border-error/40 rounded-xl p-6 text-center"><strong class="text-navy block mb-1">Access Denied</strong>Media upload permission required.</div>
      <div id="mmds-expired" class="hidden bg-surface-card border border-warning/40 rounded-xl p-6 text-center"><strong class="text-navy block mb-2">Session Expired</strong><a href="../admin-login-mobile/AdminLoginMobile.html" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold inline-flex items-center">Sign In Again</a></div>
    </section>

    <main id="mmd-main" class="p-3 flex flex-col gap-3 text-xs">
      <section id="mmdview-list" class="mmdv-panel flex flex-col gap-3">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-2">
          <input type="search" placeholder="Search filename or alt text..." aria-label="Search media" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3 text-xs">
          <select aria-label="Folder" class="min-h-[44px] rounded-lg border border-outline-variant px-2 text-xs"><option>All Folders</option><option>Products</option><option>Hero Banners</option></select>
        </div>

        <div class="grid grid-cols-2 gap-3">
          <article class="bg-surface-card border border-outline-variant rounded-xl overflow-hidden flex flex-col">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Epaulettes" class="w-full h-28 object-cover">
            <div class="p-2.5 flex flex-col gap-1">
              <strong class="text-navy truncate">cat_epaulettes.jpg</strong>
              <span class="text-on-surface-variant">142 KB • 6 uses</span>
              <div class="flex justify-between pt-1.5 border-t border-outline-variant font-semibold">
                <button type="button" class="mmd-go-detail text-navy underline">Detail</button>
                <button type="button" data-mmdconfirm="Delete cat_epaulettes.jpg?" class="mmd-confirm-trigger text-error-dark underline">Delete</button>
              </div>
            </div>
          </article>
          <article class="bg-surface-card border border-outline-variant rounded-xl overflow-hidden flex flex-col">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrBaVurEUrccfKO2FGyyzG-kOqotxvs9SooCngNMa2cSHZ3jy6CS-DGPl4ABarDktY1fgQ35ObDcsdJNiCWIG_JHuEOR-UytrhO5xcmcIyhaYnlIcvjfqQEO-LvbAKrpNpGEzWeuJZiZsA7XbDfSsKlgDcRnj_VCyqs68fgQ1H3C493wv7_V1RnNu6Xn8NBY_hQ8KKSRFKji7MVmQMWPpV48NhJk7U7kDW6lUAsBbjB4-e-cW-tA0qMPkBN4GZI" alt="Navy Cap" class="w-full h-28 object-cover">
            <div class="p-2.5 flex flex-col gap-1">
              <strong class="text-navy truncate">cat_indian_navy_cap.jpg</strong>
              <span class="text-on-surface-variant">168 KB • 4 uses</span>
              <div class="flex justify-between pt-1.5 border-t border-outline-variant font-semibold">
                <button type="button" class="mmd-go-detail text-navy underline">Detail</button>
                <button type="button" data-mmdconfirm="Delete cat_indian_navy_cap.jpg?" class="mmd-confirm-trigger text-error-dark underline">Delete</button>
              </div>
            </div>
          </article>
        </div>

        <div class="flex items-center justify-between bg-surface-card border border-outline-variant rounded-xl px-3 py-2">
          <span class="text-on-surface-variant">Page 1 of 36</span>
          <div class="flex gap-1.5">
            <button type="button" class="min-h-[44px] px-3 rounded-lg border border-outline-variant text-on-surface-variant" disabled>Prev</button>
            <button type="button" class="min-h-[44px] px-3 rounded-lg bg-navy text-on-navy font-bold">Next</button>
          </div>
        </div>
      </section>

      <section id="mmdview-detail" class="mmdv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3">
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Epaulettes" class="w-full h-44 object-cover rounded-lg">
        <strong class="text-navy text-sm">cat_epaulettes.jpg</strong>
        <p class="text-on-surface-variant">800x800 px • 142 KB • Uploaded by A*** Sharma</p>
        <button type="button" class="mmd-go-edit min-h-[44px] rounded-lg bg-gold text-on-gold font-bold">Edit Alt Text</button>
      </section>

      <section id="mmdview-create" class="mmdv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3">
        <h2 class="font-headline text-base font-bold text-navy">Upload / Edit Asset</h2>
        <input type="file" aria-label="Choose file" class="min-h-[44px] rounded-lg border border-outline-variant p-2 bg-surface text-xs">
        <input type="text" value="Gold-braid ceremonial naval epaulettes" aria-label="Alt text" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm">
        <button type="button" class="mmd-save-btn min-h-[44px] rounded-lg bg-gold text-on-gold font-bold">Save Asset</button>
      </section>
    </main>

    <nav aria-label="Admin Mobile Navigation" style="padding-bottom: env(safe-area-inset-bottom, 0px);" class="fixed bottom-0 inset-x-0 z-40 bg-navy text-on-navy border-t border-gold/40 shadow-lg">
      <div class="grid grid-cols-5">
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">dashboard</span><span class="text-[11px]">Dashboard</span></a>
        <a href="../admin-orders-mobile/AdminOrdersMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">shopping_bag</span><span class="text-[11px]">Orders</span></a>
        <a href="../admin-products-mobile/AdminProductsMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">inventory_2</span><span class="text-[11px]">Products</span></a>
        <a href="../admin-notifications-mobile/AdminNotificationsMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">notifications</span><span class="text-[11px]">Alerts</span></a>
        <button type="button" id="mmd-bottom-more" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-gold font-bold"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">menu</span><span class="text-[11px]">More</span></button>
      </div>
    </nav>
  </div>

  <div id="mmd-confirm-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="Confirm Delete">
    <div class="fixed inset-0 bg-navy/60" id="mmd-confirm-backdrop"></div>
    <div class="relative bg-surface-card border border-outline-variant rounded-xl w-full max-w-sm p-4 flex flex-col gap-3 text-xs">
      <strong class="text-navy text-sm">Confirm Delete</strong>
      <p id="mmd-confirm-msg" class="text-on-surface-variant"></p>
      <div class="flex justify-end gap-2">
        <button type="button" id="mmd-confirm-cancel" class="min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy font-semibold">Cancel</button>
        <button type="button" id="mmd-confirm-ok" class="min-h-[44px] px-4 rounded-lg bg-error text-on-error font-bold">Delete</button>
      </div>
    </div>
  </div>

  <script>
    (function () {
      const dr = document.getElementById('mmd-drawer');
      document.getElementById('mmd-drawer-open').addEventListener('click', () => dr.classList.remove('hidden'));
      document.getElementById('mmd-bottom-more').addEventListener('click', () => dr.classList.remove('hidden'));
      document.getElementById('mmd-drawer-close').addEventListener('click', () => dr.classList.add('hidden'));
      document.getElementById('mmd-drawer-backdrop').addEventListener('click', () => dr.classList.add('hidden'));
      const views = document.querySelectorAll('.mmdv-panel'), btns = document.querySelectorAll('.mmdv-btn');
      function showView(v) {
        views.forEach(p => p.classList.toggle('hidden', p.id !== 'mmdview-' + v));
        btns.forEach(x => { const on = x.dataset.mmdview === v; x.classList.toggle('bg-navy', on); x.classList.toggle('text-on-navy', on); x.classList.toggle('bg-surface-card', !on); x.classList.toggle('text-navy', !on); });
      }
      btns.forEach(b => b.addEventListener('click', () => showView(b.dataset.mmdview)));
      document.querySelectorAll('.mmd-go-detail').forEach(b => b.addEventListener('click', () => showView('detail')));
      document.querySelectorAll('.mmd-go-edit').forEach(b => b.addEventListener('click', () => showView('create')));
      const main = document.getElementById('mmd-main'), box = document.getElementById('mmd-state-box'), sBtns = document.querySelectorAll('.mmds-btn');
      function setState(st) {
        sBtns.forEach(b => { const on = b.dataset.mmdstate === st; b.classList.toggle('bg-gold', on); b.classList.toggle('text-on-gold', on); b.classList.toggle('bg-surface-card', !on); b.classList.toggle('text-navy', !on); });
        ['loading','empty','success','error','denied','expired'].forEach(k => document.getElementById('mmds-' + k).classList.add('hidden'));
        if (st === 'normal') { box.classList.add('hidden'); main.classList.remove('hidden'); }
        else { box.classList.remove('hidden'); document.getElementById('mmds-' + st).classList.remove('hidden'); main.classList.toggle('hidden', st !== 'success' && st !== 'error'); }
      }
      sBtns.forEach(b => b.addEventListener('click', () => setState(b.dataset.mmdstate)));
      document.querySelectorAll('.mmd-reset').forEach(b => b.addEventListener('click', () => { setState('normal'); showView('list'); }));
      document.querySelector('.mmd-save-btn').addEventListener('click', () => { setState('success'); showView('list'); });
      const modal = document.getElementById('mmd-confirm-modal'), msg = document.getElementById('mmd-confirm-msg');
      document.querySelectorAll('.mmd-confirm-trigger').forEach(b => b.addEventListener('click', () => { msg.textContent = b.dataset.mmdconfirm; modal.classList.remove('hidden'); }));
      document.getElementById('mmd-confirm-cancel').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('mmd-confirm-backdrop').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('mmd-confirm-ok').addEventListener('click', () => { modal.classList.add('hidden'); setState('success'); });
    })();
  </script>


</body></html>