<?php $pageTitle = 'Reviews — RR Enterprises Admin'; ?>
<?php include __DIR__ . '/../includes/admin/head-mobile-2.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-20 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">
    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm px-3 py-2 flex items-center justify-between gap-2">
      <div class="flex items-center gap-2 min-w-0">
        <button type="button" id="mrv-drawer-open" aria-label="Open menu" class="w-11 h-11 rounded-lg text-navy inline-flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">menu</span></button>
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-8 w-8 rounded object-contain shrink-0">
        <span class="font-headline text-xs font-bold text-navy uppercase truncate">Reviews</span>
      </div>
      <div class="flex items-center gap-1.5 shrink-0">
        <span class="px-2 py-0.5 rounded-full bg-gold-soft text-gold-dark text-[10px] font-bold">Demo data</span>
        <button type="button" data-mrvview="reply" class="mrvv-btn min-h-[44px] px-3 rounded-lg bg-gold text-on-gold text-xs font-bold">+ Reply</button>
      </div>
    </header>

    <div id="mrv-drawer" class="hidden fixed inset-0 z-50" role="dialog" aria-modal="true" aria-label="Admin Navigation Drawer">
      <div id="mrv-drawer-backdrop" class="fixed inset-0 bg-navy/60"></div>
      <nav class="relative w-72 max-w-[85vw] h-full bg-navy text-on-navy p-4 flex flex-col gap-2 overflow-y-auto">
        <div class="flex items-center justify-between border-b border-on-navy/15 pb-3"><span class="font-headline text-xs font-bold text-gold uppercase">Admin Panel</span><button type="button" id="mrv-drawer-close" aria-label="Close menu" class="w-11 h-11 rounded-lg text-on-navy inline-flex items-center justify-center"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">close</span></button></div>
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Dashboard</a>
        <a href="../admin-banners-mobile/AdminBannersMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Banners &amp; Homepage</a>
        <a href="reviews.php" class="min-h-[44px] px-3 rounded-lg bg-gold text-on-gold font-bold flex items-center text-xs">Reviews</a>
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
      <span class="px-2 py-0.5 rounded bg-info-soft text-info-dark font-semibold">RBAC: Catalog</span>
      <span class="text-on-surface-variant">Masked customer data</span>
    </div>

    <section class="px-3 pt-2 flex items-center gap-1.5 overflow-x-auto text-[11px]">
      <button type="button" data-mrvview="list" class="mrvv-btn min-h-[44px] px-3 rounded-full bg-navy text-on-navy font-semibold whitespace-nowrap">All Reviews (48)</button>
      <button type="button" data-mrvview="detail" class="mrvv-btn min-h-[44px] px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Detail</button>
      <button type="button" data-mrvview="reply" class="mrvv-btn min-h-[44px] px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Add / Edit Reply</button>
    </section>

    <section class="px-3 pt-2 flex items-center gap-1.5 overflow-x-auto text-[11px]">
      <button type="button" data-mrvstate="normal" class="mrvs-btn min-h-9 px-2.5 rounded-lg bg-gold text-on-gold font-bold whitespace-nowrap">Active</button>
      <button type="button" data-mrvstate="loading" class="mrvs-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Loading</button>
      <button type="button" data-mrvstate="empty" class="mrvs-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Empty</button>
      <button type="button" data-mrvstate="success" class="mrvs-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Success</button>
      <button type="button" data-mrvstate="error" class="mrvs-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Error</button>
      <button type="button" data-mrvstate="denied" class="mrvs-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Denied</button>
      <button type="button" data-mrvstate="expired" class="mrvs-btn min-h-9 px-2.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold whitespace-nowrap">Expired</button>
    </section>

    <section id="mrv-state-box" class="hidden px-3 pt-3 text-xs">
      <div id="mrvs-loading" class="hidden h-40 bg-surface-card border border-outline-variant rounded-xl animate-pulse"></div>
      <div id="mrvs-empty" class="hidden bg-surface-card border border-outline-variant rounded-xl p-6 text-center"><strong class="text-navy block mb-1">No Reviews Found</strong><button type="button" class="mrv-reset mt-2 min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Reset</button></div>
      <div id="mrvs-success" class="hidden bg-success-soft border border-success/30 rounded-xl p-3 flex items-center justify-between text-success font-semibold"><span>Review status updated.</span><button type="button" class="mrv-reset underline">Dismiss</button></div>
      <div id="mrvs-error" class="hidden bg-error-soft border border-error/30 rounded-xl p-3 flex items-center justify-between text-error-dark font-semibold"><span>Reply must be at least 10 characters.</span><button type="button" class="mrv-reset underline">Dismiss</button></div>
      <div id="mrvs-denied" class="hidden bg-surface-card border border-error/40 rounded-xl p-6 text-center"><strong class="text-navy block mb-1">Access Denied</strong>Catalog moderation permission required.</div>
      <div id="mrvs-expired" class="hidden bg-surface-card border border-warning/40 rounded-xl p-6 text-center"><strong class="text-navy block mb-2">Session Expired</strong><a href="../admin-login-mobile/AdminLoginMobile.html" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold inline-flex items-center">Sign In Again</a></div>
    </section>

    <main id="mrv-main" class="p-3 flex flex-col gap-3 text-xs">
      <section id="mrvview-list" class="mrvv-panel flex flex-col gap-3">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-2">
          <input type="search" placeholder="Search product or masked reviewer..." aria-label="Search reviews" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3 text-xs">
          <div class="grid grid-cols-2 gap-2">
            <select aria-label="Status" class="min-h-[44px] rounded-lg border border-outline-variant px-2 text-xs"><option>All Status</option><option>Pending</option><option>Approved</option><option>Flagged</option></select>
            <select aria-label="Rating" class="min-h-[44px] rounded-lg border border-outline-variant px-2 text-xs"><option>All Ratings</option><option>5 Stars</option><option>4 Stars</option></select>
          </div>
        </div>

        <article class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex flex-col gap-2">
          <div class="flex justify-between items-start gap-2">
            <div><strong class="text-navy block">#REV-804 • Indian Navy Peak Cap</strong><span class="text-on-surface-variant">V*** Nair (v***@navy.mil.in) • 5.0 ★</span></div>
            <span class="inline-flex items-center whitespace-nowrap px-2 py-0.5 rounded bg-gold-soft text-gold-dark font-semibold">Pending</span>
          </div>
          <p class="text-on-surface">Crisp gold-braid peak and accurate sizing for ceremonial parade.</p>
          <div class="flex justify-between items-center pt-2 border-t border-outline-variant font-semibold">
            <button type="button" class="mrv-go-detail text-navy underline">Detail</button>
            <button type="button" data-mrvconfirm="Approve review #REV-804?" class="mrv-confirm-trigger text-success underline">Approve</button>
            <button type="button" data-mrvconfirm="Reject review #REV-804?" class="mrv-confirm-trigger text-error-dark underline">Reject</button>
          </div>
        </article>

        <article class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex flex-col gap-2">
          <div class="flex justify-between items-start gap-2">
            <div><strong class="text-navy block">#REV-803 • White Oxford Shoes</strong><span class="text-on-surface-variant">A*** Deshmukh (a***@gmail.com) • 4.0 ★</span></div>
            <span class="inline-flex items-center whitespace-nowrap px-2 py-0.5 rounded bg-success-soft text-success font-semibold">Approved</span>
          </div>
          <p class="text-on-surface">Good leather finish; dispatch to Kochi took 4 days.</p>
          <div class="flex justify-between items-center pt-2 border-t border-outline-variant font-semibold">
            <button type="button" class="mrv-go-detail text-navy underline">Detail</button>
            <button type="button" class="mrv-go-reply text-info-dark underline">Reply</button>
            <button type="button" data-mrvconfirm="Delete review #REV-803?" class="mrv-confirm-trigger text-error-dark underline">Delete</button>
          </div>
        </article>

        <div class="flex items-center justify-between bg-surface-card border border-outline-variant rounded-xl px-3 py-2">
          <span class="text-on-surface-variant">Page 1 of 16</span>
          <div class="flex gap-1.5">
            <button type="button" class="min-h-[44px] px-3 rounded-lg border border-outline-variant text-on-surface-variant" disabled>Prev</button>
            <button type="button" class="min-h-[44px] px-3 rounded-lg bg-navy text-on-navy font-bold">Next</button>
          </div>
        </div>
      </section>

      <section id="mrvview-detail" class="mrvv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3">
        <div class="flex justify-between items-center">
          <strong class="text-navy text-sm">#REV-804 • Indian Navy Peak Cap</strong>
          <span class="inline-flex items-center whitespace-nowrap px-2 py-0.5 rounded bg-gold-soft text-gold-dark font-semibold">Pending</span>
        </div>
        <p class="text-on-surface-variant">V*** Nair (v***@navy.mil.in) • Verified Buyer (#RRE-49102)</p>
        <p class="p-3 rounded-lg bg-surface border border-outline-variant text-on-surface">5.0 ★ — Crisp gold-braid peak and accurate sizing for ceremonial parade. Stitching along the sweatband feels durable.</p>
        <div class="grid grid-cols-2 gap-2">
          <button type="button" class="mrv-go-reply min-h-[44px] rounded-lg border border-outline-variant text-navy font-semibold">Official Reply</button>
          <button type="button" data-mrvconfirm="Approve review #REV-804?" class="mrv-confirm-trigger min-h-[44px] rounded-lg bg-gold text-on-gold font-bold">Approve</button>
        </div>
      </section>

      <section id="mrvview-reply" class="mrvv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3">
        <h2 class="font-headline text-base font-bold text-navy">Add / Edit Official Reply</h2>
        <select aria-label="Status" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm"><option>Approved</option><option>Pending</option><option>Rejected</option></select>
        <textarea rows="4" aria-label="Reply text" class="rounded-lg border border-outline-variant p-3 text-sm">Thank you for your feedback. Glad the Peak Cap met ceremonial standards.</textarea>
        <button type="button" class="mrv-save-btn min-h-[44px] rounded-lg bg-gold text-on-gold font-bold">Publish Reply</button>
      </section>
    </main>

    <nav aria-label="Admin Mobile Navigation" style="padding-bottom: env(safe-area-inset-bottom, 0px);" class="fixed bottom-0 inset-x-0 z-40 bg-navy text-on-navy border-t border-gold/40 shadow-lg">
      <div class="grid grid-cols-5">
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">dashboard</span><span class="text-[11px]">Dashboard</span></a>
        <a href="../admin-orders-mobile/AdminOrdersMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">shopping_bag</span><span class="text-[11px]">Orders</span></a>
        <a href="../admin-products-mobile/AdminProductsMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">inventory_2</span><span class="text-[11px]">Products</span></a>
        <a href="../admin-notifications-mobile/AdminNotificationsMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">notifications</span><span class="text-[11px]">Alerts</span></a>
        <button type="button" id="mrv-bottom-more" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-gold font-bold"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">menu</span><span class="text-[11px]">More</span></button>
      </div>
    </nav>
  </div>

  <div id="mrv-confirm-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="Confirm Action">
    <div class="fixed inset-0 bg-navy/60" id="mrv-confirm-backdrop"></div>
    <div class="relative bg-surface-card border border-outline-variant rounded-xl w-full max-w-sm p-4 flex flex-col gap-3 text-xs">
      <strong class="text-navy text-sm">Confirm Action</strong>
      <p id="mrv-confirm-msg" class="text-on-surface-variant"></p>
      <div class="flex justify-end gap-2">
        <button type="button" id="mrv-confirm-cancel" class="min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy font-semibold">Cancel</button>
        <button type="button" id="mrv-confirm-ok" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Confirm</button>
      </div>
    </div>
  </div>

  <script>
    (function () {
      const dr = document.getElementById('mrv-drawer');
      document.getElementById('mrv-drawer-open').addEventListener('click', () => dr.classList.remove('hidden'));
      document.getElementById('mrv-bottom-more').addEventListener('click', () => dr.classList.remove('hidden'));
      document.getElementById('mrv-drawer-close').addEventListener('click', () => dr.classList.add('hidden'));
      document.getElementById('mrv-drawer-backdrop').addEventListener('click', () => dr.classList.add('hidden'));
      const views = document.querySelectorAll('.mrvv-panel'), btns = document.querySelectorAll('.mrvv-btn');
      function showView(v) {
        views.forEach(p => p.classList.toggle('hidden', p.id !== 'mrvview-' + v));
        btns.forEach(x => { const on = x.dataset.mrvview === v; x.classList.toggle('bg-navy', on); x.classList.toggle('text-on-navy', on); x.classList.toggle('bg-surface-card', !on); x.classList.toggle('text-navy', !on); });
      }
      btns.forEach(b => b.addEventListener('click', () => showView(b.dataset.mrvview)));
      document.querySelectorAll('.mrv-go-detail').forEach(b => b.addEventListener('click', () => showView('detail')));
      document.querySelectorAll('.mrv-go-reply').forEach(b => b.addEventListener('click', () => showView('reply')));
      const main = document.getElementById('mrv-main'), box = document.getElementById('mrv-state-box'), sBtns = document.querySelectorAll('.mrvs-btn');
      function setState(st) {
        sBtns.forEach(b => { const on = b.dataset.mrvstate === st; b.classList.toggle('bg-gold', on); b.classList.toggle('text-on-gold', on); b.classList.toggle('bg-surface-card', !on); b.classList.toggle('text-navy', !on); });
        ['loading','empty','success','error','denied','expired'].forEach(k => document.getElementById('mrvs-' + k).classList.add('hidden'));
        if (st === 'normal') { box.classList.add('hidden'); main.classList.remove('hidden'); }
        else { box.classList.remove('hidden'); document.getElementById('mrvs-' + st).classList.remove('hidden'); main.classList.toggle('hidden', st !== 'success' && st !== 'error'); }
      }
      sBtns.forEach(b => b.addEventListener('click', () => setState(b.dataset.mrvstate)));
      document.querySelectorAll('.mrv-reset').forEach(b => b.addEventListener('click', () => { setState('normal'); showView('list'); }));
      document.querySelector('.mrv-save-btn').addEventListener('click', () => { setState('success'); showView('list'); });
      const modal = document.getElementById('mrv-confirm-modal'), msg = document.getElementById('mrv-confirm-msg');
      document.querySelectorAll('.mrv-confirm-trigger').forEach(b => b.addEventListener('click', () => { msg.textContent = b.dataset.mrvconfirm; modal.classList.remove('hidden'); }));
      document.getElementById('mrv-confirm-cancel').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('mrv-confirm-backdrop').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('mrv-confirm-ok').addEventListener('click', () => { modal.classList.add('hidden'); setState('success'); });
    })();
  </script>


</body></html>