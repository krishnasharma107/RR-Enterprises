<?php $pageTitle = 'Product Reviews — RR Enterprises Admin'; ?>
<?php include __DIR__ . '/../includes/admin/head-desktop-1.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[1024px] antialiased" data-stitch-vh="min-h-[1024px]===min-h-screen">
  <div class="min-h-[1024px] flex overflow-x-hidden" data-stitch-vh="min-h-[1024px]===min-h-screen">
    <aside id="admin-sidebar" class="w-[260px] shrink-0 bg-navy text-on-navy flex flex-col border-r border-gold/20 transition-all duration-200 sticky top-0 h-[1024px]" data-stitch-vh="h-[1024px]===h-screen">
      <div class="px-4 py-4 border-b border-on-navy/10 flex items-center gap-3">
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-10 w-10 object-contain rounded bg-surface-card p-0.5 shrink-0">
        <div class="sb-text flex flex-col"><span class="font-headline text-xs font-bold tracking-wider text-gold uppercase">ADMIN PANEL</span><span class="text-[11px] text-on-navy/70">RR Enterprises</span></div>
      </div>
      <nav aria-label="Admin Navigation" class="flex-1 overflow-y-auto px-3 py-4 flex flex-col gap-3 text-xs">
        <div>
          <p class="sb-group-hdr px-2.5 mb-1 text-[10px] font-bold tracking-wider uppercase text-on-navy/50">Content &amp; Marketing</p>
          <a href="../admin-dashboard-desktop/AdminDashboardDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">dashboard</span><span class="sb-text">Dashboard</span></a>
          <a href="../admin-banners-desktop/AdminBannersDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">view_carousel</span><span class="sb-text">Banners &amp; Homepage</span></a>
          <a href="reviews.php" class="sb-item flex items-center gap-3 px-3 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold font-title font-bold"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">reviews</span><span class="sb-text">Reviews</span></a>
          <a href="../admin-media-desktop/AdminMediaDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">perm_media</span><span class="sb-text">Media Library</span></a>
          <a href="../admin-notifications-desktop/AdminNotificationsDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">notifications</span><span class="sb-text">Notifications</span></a>
          <a href="../admin-activity-desktop/AdminActivityDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">history</span><span class="sb-text">Activity Center</span></a>
          <a href="../admin-pages-desktop/AdminPagesDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">description</span><span class="sb-text">Pages &amp; Policies</span></a>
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
            <span class="font-semibold text-navy" aria-current="page">Reviews Moderation</span>
          </nav>
          <span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark text-[11px] font-bold">Demo data</span>
          <span class="px-2.5 py-1 rounded-full bg-info-soft text-info-dark text-[11px] font-semibold">RBAC: Catalog &amp; Support</span>
        </div>
        <button type="button" data-rvview="reply" class="rvv-btn min-h-[44px] px-4 rounded-lg bg-gold text-on-gold text-xs font-bold">+ Add Official Reply</button>
      </header>

      <div class="bg-surface-card border-b border-outline-variant px-6 py-2.5 flex flex-wrap items-center justify-between gap-3 text-xs">
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">View:</span>
          <button type="button" data-rvview="list" class="rvv-btn min-h-8 px-3 rounded-lg bg-navy text-on-navy font-semibold">All Reviews (48)</button>
          <button type="button" data-rvview="detail" class="rvv-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Review Detail</button>
          <button type="button" data-rvview="reply" class="rvv-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Add / Edit Reply</button>
        </div>
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">State:</span>
          <button type="button" data-rvstate="normal" class="rvs-btn min-h-8 px-2.5 rounded-lg bg-gold text-on-gold font-bold">Active</button>
          <button type="button" data-rvstate="loading" class="rvs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Loading</button>
          <button type="button" data-rvstate="empty" class="rvs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Empty</button>
          <button type="button" data-rvstate="success" class="rvs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Success</button>
          <button type="button" data-rvstate="error" class="rvs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Error</button>
          <button type="button" data-rvstate="denied" class="rvs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Access Denied</button>
          <button type="button" data-rvstate="expired" class="rvs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Session Expired</button>
        </div>
      </div>

      <section id="rv-state-box" class="hidden p-6">
        <div id="rvs-loading" class="hidden h-56 bg-surface-card border border-outline-variant rounded-xl animate-pulse"></div>
        <div id="rvs-empty" class="hidden bg-surface-card border border-outline-variant rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-1">No Reviews Match Filter</strong><button type="button" class="rv-reset mt-2 min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Reset Filters</button></div>
        <div id="rvs-success" class="hidden bg-success-soft border border-success/30 rounded-xl p-4 flex items-center justify-between text-xs text-success"><span class="font-semibold">Review moderation status and official reply updated.</span><button type="button" class="rv-reset underline font-bold">Dismiss</button></div>
        <div id="rvs-error" class="hidden bg-error-soft border border-error/30 rounded-xl p-4 flex items-center justify-between text-xs text-error-dark"><span class="font-semibold">Unable to publish empty reply. Enter at least 10 characters.</span><button type="button" class="rv-reset underline font-bold">Dismiss</button></div>
        <div id="rvs-denied" class="hidden bg-surface-card border border-error/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-1">Access Denied</strong>Catalog Moderation permission required.</div>
        <div id="rvs-expired" class="hidden bg-surface-card border border-warning/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-2">Session Expired</strong><a href="../admin-login-desktop/AdminLoginDesktop.html" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold inline-flex items-center">Sign In Again</a></div>
      </section>

      <main id="rv-main" class="p-6 flex flex-col gap-5 text-xs">
        <section id="rvview-list" class="rvv-panel flex flex-col gap-4">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-3 flex-1">
              <div class="relative min-w-[260px] flex-1 max-w-sm">
                <span class="material-symbols-outlined text-[18px] text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2" aria-hidden="true">search</span>
                <input type="search" placeholder="Search product, SKU, or masked reviewer..." aria-label="Search reviews" class="w-full min-h-[44px] pl-9 pr-3 rounded-lg border border-outline-variant text-xs">
              </div>
              <select aria-label="Filter by status" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-xs"><option>All Statuses</option><option>Pending</option><option>Approved</option><option>Flagged</option><option>Rejected</option></select>
              <select aria-label="Filter by rating" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-xs"><option>All Ratings</option><option>5 Stars</option><option>4 Stars</option><option>1–3 Stars</option></select>
            </div>
            <span class="text-on-surface-variant">Customer emails masked per privacy policy</span>
          </div>

          <div class="bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-navy text-on-navy">
                  <th class="bg-navy px-4 py-3 font-semibold">Review ID &amp; Product</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Customer (Masked)</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Rating</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Excerpt</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Status</th>
                  <th class="bg-navy px-4 py-3 font-semibold text-right">Actions</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline-variant">
                <tr class="hover:bg-surface">
                  <td class="px-4 py-3"><strong class="text-navy block">#REV-804</strong><span class="text-on-surface-variant">Indian Navy Peak Cap</span></td>
                  <td class="px-4 py-3"><span class="block text-navy font-medium">V*** Nair</span><span class="text-on-surface-variant">v***@navy.mil.in • Verified</span></td>
                  <td class="px-4 py-3 font-bold text-gold-dark">5.0 ★</td>
                  <td class="px-4 py-3 max-w-xs truncate">Crisp gold-braid peak and accurate sizing for ceremonial parade.</td>
                  <td class="px-4 py-3"><span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full bg-gold-soft text-gold-dark font-semibold">Pending</span></td>
                  <td class="px-4 py-3 text-right space-x-2 font-semibold whitespace-nowrap">
                    <button type="button" class="rv-go-detail text-navy underline">Detail</button>
                    <button type="button" data-rvconfirm="Approve review #REV-804 for public display?" class="rv-confirm-trigger text-success underline">Approve</button>
                    <button type="button" data-rvconfirm="Reject review #REV-804?" class="rv-confirm-trigger text-error-dark underline">Reject</button>
                  </td>
                </tr>
                <tr class="hover:bg-surface">
                  <td class="px-4 py-3"><strong class="text-navy block">#REV-803</strong><span class="text-on-surface-variant">Ceremonial White Oxford Shoes</span></td>
                  <td class="px-4 py-3"><span class="block text-navy font-medium">A*** Deshmukh</span><span class="text-on-surface-variant">a***@gmail.com • Verified</span></td>
                  <td class="px-4 py-3 font-bold text-gold-dark">4.0 ★</td>
                  <td class="px-4 py-3 max-w-xs truncate">Good leather finish; dispatch to Kochi took 4 days.</td>
                  <td class="px-4 py-3"><span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full bg-success-soft text-success font-semibold">Approved</span></td>
                  <td class="px-4 py-3 text-right space-x-2 font-semibold whitespace-nowrap">
                    <button type="button" class="rv-go-detail text-navy underline">Detail</button>
                    <button type="button" class="rv-go-reply text-info-dark underline">Reply</button>
                    <button type="button" data-rvconfirm="Delete review #REV-803 permanently?" class="rv-confirm-trigger text-error-dark underline">Delete</button>
                  </td>
                </tr>
                <tr class="hover:bg-surface">
                  <td class="px-4 py-3"><strong class="text-navy block">#REV-802</strong><span class="text-on-surface-variant">Merchant Navy Epaulettes (4-Stripe)</span></td>
                  <td class="px-4 py-3"><span class="block text-navy font-medium">S*** Kulkarni</span><span class="text-on-surface-variant">s***@shipping.co • Unverified</span></td>
                  <td class="px-4 py-3 font-bold text-error-dark">2.0 ★</td>
                  <td class="px-4 py-3 max-w-xs truncate">Suspicious promotional link detected in review body.</td>
                  <td class="px-4 py-3"><span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full bg-error-soft text-error-dark font-semibold">Flagged</span></td>
                  <td class="px-4 py-3 text-right space-x-2 font-semibold whitespace-nowrap">
                    <button type="button" class="rv-go-detail text-navy underline">Detail</button>
                    <button type="button" data-rvconfirm="Reject flagged review #REV-802?" class="rv-confirm-trigger text-error-dark underline">Reject</button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <div class="flex items-center justify-between bg-surface-card border border-outline-variant rounded-xl px-4 py-3">
            <span class="text-on-surface-variant">Showing 1–3 of 48 reviews</span>
            <div class="flex items-center gap-1.5">
              <button type="button" class="min-h-9 px-3 rounded-lg border border-outline-variant text-on-surface-variant" disabled>Prev</button>
              <button type="button" class="min-h-9 px-3 rounded-lg bg-navy text-on-navy font-bold">1</button>
              <button type="button" class="min-h-9 px-3 rounded-lg border border-outline-variant text-navy font-semibold">2</button>
              <button type="button" class="min-h-9 px-3 rounded-lg border border-outline-variant text-navy font-semibold">Next</button>
            </div>
          </div>
        </section>

        <!-- Detail View -->
        <section id="rvview-detail" class="rvv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-6 flex flex-col gap-4 max-w-3xl">
          <div class="flex items-center justify-between border-b border-outline-variant pb-3">
            <div>
              <h2 class="font-headline text-base font-bold text-navy">Review #REV-804 • Indian Navy Peak Cap</h2>
              <p class="text-on-surface-variant">Submitted by V*** Nair (v***@navy.mil.in) • Order #RRE-49102 (Verified Buyer)</p>
            </div>
            <span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full bg-gold-soft text-gold-dark font-semibold">Pending</span>
          </div>
          <div class="p-4 rounded-xl bg-surface border border-outline-variant flex flex-col gap-2">
            <div class="font-bold text-gold-dark">5.0 ★ — &#34;Excellent ceremonial build&#34;</div>
            <p class="text-on-surface leading-relaxed">Crisp gold-braid peak and accurate sizing for ceremonial parade. Stitching along the sweatband feels durable and delivery to Visakhapatnam arrived ahead of schedule.</p>
          </div>
          <div class="flex justify-end gap-2">
            <button type="button" class="rv-go-reply min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy font-semibold">Write Official Reply</button>
            <button type="button" data-rvconfirm="Approve review #REV-804?" class="rv-confirm-trigger min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Approve Review</button>
          </div>
        </section>

        <!-- Add / Edit Reply Form -->
        <section id="rvview-reply" class="rvv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-6 max-w-2xl flex flex-col gap-4">
          <h2 class="font-headline text-base font-bold text-navy">Add / Edit Official Store Reply (#REV-804)</h2>
          <div><label class="block font-semibold text-navy mb-1">Moderation Status</label><select class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"><option>Approved (Publish with Reply)</option><option>Pending</option><option>Rejected</option></select></div>
          <div><label class="block font-semibold text-navy mb-1">Official RR Enterprises Reply</label><textarea rows="4" class="w-full rounded-lg border border-outline-variant p-3">Thank you for your service and feedback. We are glad the Indian Navy Peak Cap met ceremonial inspection standards.</textarea></div>
          <div class="flex justify-end gap-2">
            <button type="button" class="rv-reset min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy font-semibold">Cancel</button>
            <button type="button" class="rv-save-btn min-h-[44px] px-5 rounded-lg bg-gold text-on-gold font-bold">Save &amp; Publish Reply</button>
          </div>
        </section>
      </main>
    </div>
  </div>

  <div id="rv-confirm-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="Confirm Moderation">
    <div class="fixed inset-0 bg-navy/60" id="rv-confirm-backdrop"></div>
    <div class="relative bg-surface-card border border-outline-variant rounded-xl max-w-md w-full p-5 shadow-xl flex flex-col gap-3 text-xs">
      <strong class="text-navy text-base">Confirm Review Action</strong>
      <p id="rv-confirm-msg" class="text-on-surface-variant"></p>
      <div class="flex justify-end gap-2 pt-2">
        <button type="button" id="rv-confirm-cancel" class="min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy font-semibold">Cancel</button>
        <button type="button" id="rv-confirm-ok" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Confirm</button>
      </div>
    </div>
  </div>

  <script>
    (function () {
      const sb = document.getElementById('admin-sidebar');
      document.getElementById('sidebar-toggle').addEventListener('click', () => sb.classList.toggle('is-collapsed'));
      const views = document.querySelectorAll('.rvv-panel'), btns = document.querySelectorAll('.rvv-btn');
      function showView(v) {
        views.forEach(p => p.classList.toggle('hidden', p.id !== 'rvview-' + v));
        btns.forEach(b => { const on = b.dataset.rvview === v; b.classList.toggle('bg-navy', on); b.classList.toggle('text-on-navy', on); b.classList.toggle('bg-surface', !on); b.classList.toggle('text-navy', !on); });
      }
      btns.forEach(b => b.addEventListener('click', () => showView(b.dataset.rvview)));
      document.querySelectorAll('.rv-go-detail').forEach(b => b.addEventListener('click', () => showView('detail')));
      document.querySelectorAll('.rv-go-reply').forEach(b => b.addEventListener('click', () => showView('reply')));
      const main = document.getElementById('rv-main'), box = document.getElementById('rv-state-box'), sBtns = document.querySelectorAll('.rvs-btn');
      function setState(st) {
        sBtns.forEach(b => { const on = b.dataset.rvstate === st; b.classList.toggle('bg-gold', on); b.classList.toggle('text-on-gold', on); b.classList.toggle('bg-surface', !on); b.classList.toggle('text-navy', !on); });
        ['loading','empty','success','error','denied','expired'].forEach(k => document.getElementById('rvs-' + k).classList.add('hidden'));
        if (st === 'normal') { box.classList.add('hidden'); main.classList.remove('hidden'); }
        else { box.classList.remove('hidden'); document.getElementById('rvs-' + st).classList.remove('hidden'); main.classList.toggle('hidden', st !== 'success' && st !== 'error'); }
      }
      sBtns.forEach(b => b.addEventListener('click', () => setState(b.dataset.rvstate)));
      document.querySelectorAll('.rv-reset').forEach(b => b.addEventListener('click', () => { setState('normal'); showView('list'); }));
      document.querySelector('.rv-save-btn').addEventListener('click', () => { setState('success'); showView('list'); });
      const modal = document.getElementById('rv-confirm-modal'), msg = document.getElementById('rv-confirm-msg');
      document.querySelectorAll('.rv-confirm-trigger').forEach(b => b.addEventListener('click', () => { msg.textContent = b.dataset.rvconfirm; modal.classList.remove('hidden'); }));
      document.getElementById('rv-confirm-cancel').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('rv-confirm-backdrop').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('rv-confirm-ok').addEventListener('click', () => { modal.classList.add('hidden'); setState('success'); });
    })();
  </script>


</body></html>