<?php $pageTitle = 'Notification Center — RR Enterprises Admin'; ?>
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
          <a href="../admin-reviews-desktop/AdminReviewsDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">reviews</span><span class="sb-text">Reviews</span></a>
          <a href="../admin-media-desktop/AdminMediaDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">perm_media</span><span class="sb-text">Media Library</span></a>
          <a href="notifications.php" class="sb-item flex items-center gap-3 px-3 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold font-title font-bold"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">notifications</span><span class="sb-text">Notifications</span></a>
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
            <span class="font-semibold text-navy" aria-current="page">Notification Center</span>
          </nav>
          <span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark text-[11px] font-bold">Demo data</span>
          <span class="px-2.5 py-1 rounded-full bg-info-soft text-info-dark text-[11px] font-semibold">RBAC: All Staff (Scoped)</span>
        </div>
        <button type="button" data-ntview="create" class="ntv-btn min-h-[44px] px-4 rounded-lg bg-gold text-on-gold text-xs font-bold">+ Create Alert Rule</button>
      </header>

      <div class="bg-surface-card border-b border-outline-variant px-6 py-2.5 flex flex-wrap items-center justify-between gap-3 text-xs">
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">View:</span>
          <button type="button" data-ntview="list" class="ntv-btn min-h-8 px-3 rounded-lg bg-navy text-on-navy font-semibold">All Alerts (18)</button>
          <button type="button" data-ntview="detail" class="ntv-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Alert Detail</button>
          <button type="button" data-ntview="create" class="ntv-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Add / Edit Rule</button>
        </div>
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">State:</span>
          <button type="button" data-ntstate="normal" class="nts-btn min-h-8 px-2.5 rounded-lg bg-gold text-on-gold font-bold">Active</button>
          <button type="button" data-ntstate="loading" class="nts-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Loading</button>
          <button type="button" data-ntstate="empty" class="nts-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Empty</button>
          <button type="button" data-ntstate="success" class="nts-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Success</button>
          <button type="button" data-ntstate="error" class="nts-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Error</button>
          <button type="button" data-ntstate="denied" class="nts-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Access Denied</button>
          <button type="button" data-ntstate="expired" class="nts-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Session Expired</button>
        </div>
      </div>

      <section id="nt-state-box" class="hidden p-6">
        <div id="nts-loading" class="hidden h-56 bg-surface-card border border-outline-variant rounded-xl animate-pulse"></div>
        <div id="nts-empty" class="hidden bg-surface-card border border-outline-variant rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-1">All Caught Up</strong>No unread notifications match your filter.</div>
        <div id="nts-success" class="hidden bg-success-soft border border-success/30 rounded-xl p-4 flex items-center justify-between text-xs text-success"><span class="font-semibold">Notification rule updated and alerts marked as read.</span><button type="button" class="nt-reset underline font-bold">Dismiss</button></div>
        <div id="nts-error" class="hidden bg-error-soft border border-error/30 rounded-xl p-4 flex items-center justify-between text-xs text-error-dark"><span class="font-semibold">Unable to save rule: select at least one delivery channel.</span><button type="button" class="nt-reset underline font-bold">Dismiss</button></div>
        <div id="nts-denied" class="hidden bg-surface-card border border-error/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-1">Access Denied</strong>Super Admin permission required to edit alert rules.</div>
        <div id="nts-expired" class="hidden bg-surface-card border border-warning/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-2">Session Expired</strong><a href="../admin-login-desktop/AdminLoginDesktop.html" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold inline-flex items-center">Sign In Again</a></div>
      </section>

      <main id="nt-main" class="p-6 flex flex-col gap-5 text-xs">
        <section id="ntview-list" class="ntv-panel flex flex-col gap-4">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-3 flex-1">
              <div class="relative min-w-[260px] flex-1 max-w-sm">
                <span class="material-symbols-outlined text-[18px] text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2" aria-hidden="true">search</span>
                <input type="search" placeholder="Search alerts, SKU, or order ID..." aria-label="Search notifications" class="w-full min-h-[44px] pl-9 pr-3 rounded-lg border border-outline-variant text-xs">
              </div>
              <select aria-label="Filter by category" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-xs"><option>All Categories</option><option>Critical Stock</option><option>Orders &amp; COD</option><option>B2B Bulk</option><option>System</option></select>
              <select aria-label="Filter by read status" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-xs"><option>Unread &amp; Read</option><option>Unread Only</option><option>Read Only</option></select>
            </div>
            <button type="button" data-ntconfirm="Mark all 18 notifications as read?" class="nt-confirm-trigger min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy font-semibold">Mark All Read</button>
          </div>

          <div class="bg-surface-card border border-outline-variant rounded-xl divide-y divide-outline-variant shadow-sm">
            <div class="p-4 flex items-center justify-between gap-4 bg-error-soft/50">
              <div class="flex items-start gap-3">
                <span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full bg-error text-on-error font-bold">Critical</span>
                <div>
                  <strong class="text-navy block">Low Stock: Indian Navy Peak Cap (Size 58cm)</strong>
                  <span class="text-on-surface">Only 3 units remaining • Threshold: 10 units • 12 mins ago</span>
                </div>
              </div>
              <div class="flex items-center gap-3 font-semibold whitespace-nowrap">
                <button type="button" class="nt-go-detail text-navy underline">Detail</button>
                <button type="button" data-ntconfirm="Dismiss alert #ALT-902?" class="nt-confirm-trigger text-error-dark underline">Dismiss</button>
              </div>
            </div>
            <div class="p-4 flex items-center justify-between gap-4">
              <div class="flex items-start gap-3">
                <span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full bg-info-soft text-info-dark font-bold">B2B Bulk</span>
                <div>
                  <strong class="text-navy block">New Bulk Enquiry #BLK-219 from Kochi Naval Academy</strong>
                  <span class="text-on-surface-variant">120 sets requested • Contact: c***@academy.in • 38 mins ago</span>
                </div>
              </div>
              <div class="flex items-center gap-3 font-semibold whitespace-nowrap">
                <button type="button" class="nt-go-detail text-navy underline">Detail</button>
                <button type="button" data-ntconfirm="Mark #ALT-901 as read?" class="nt-confirm-trigger text-info-dark underline">Mark Read</button>
              </div>
            </div>
            <div class="p-4 flex items-center justify-between gap-4">
              <div class="flex items-start gap-3">
                <span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full bg-gold-soft text-gold-dark font-bold">Payment</span>
                <div>
                  <strong class="text-navy block">Razorpay Webhook Verified for Order #RRE-49108</strong>
                  <span class="text-on-surface-variant">₹6,450 settled • Customer: R*** Pillai (+91 98*** ***42) • 1 hr ago</span>
                </div>
              </div>
              <div class="flex items-center gap-3 font-semibold whitespace-nowrap">
                <button type="button" class="nt-go-detail text-navy underline">Detail</button>
                <button type="button" data-ntconfirm="Archive alert #ALT-900?" class="nt-confirm-trigger text-error-dark underline">Archive</button>
              </div>
            </div>
          </div>

          <div class="flex items-center justify-between bg-surface-card border border-outline-variant rounded-xl px-4 py-3">
            <span class="text-on-surface-variant">Showing 1–3 of 18 notifications</span>
            <div class="flex items-center gap-1.5">
              <button type="button" class="min-h-9 px-3 rounded-lg border border-outline-variant text-on-surface-variant" disabled>Prev</button>
              <button type="button" class="min-h-9 px-3 rounded-lg bg-navy text-on-navy font-bold">1</button>
              <button type="button" class="min-h-9 px-3 rounded-lg border border-outline-variant text-navy font-semibold">2</button>
              <button type="button" class="min-h-9 px-3 rounded-lg border border-outline-variant text-navy font-semibold">Next</button>
            </div>
          </div>
        </section>

        <section id="ntview-detail" class="ntv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-6 max-w-2xl flex flex-col gap-4">
          <div class="flex items-center justify-between border-b border-outline-variant pb-3">
            <div>
              <h2 class="font-headline text-base font-bold text-navy">Alert #ALT-902 • Low Stock Threshold Breached</h2>
              <p class="text-on-surface-variant">SKU: RR-NAVY-CAP-58 • Triggered 06 Dec 2026, 00:54 IST</p>
            </div>
            <span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full bg-error text-on-error font-bold">Critical</span>
          </div>
          <p class="text-on-surface leading-relaxed">Available warehouse stock dropped to 3 units following Order #RRE-49108. Reorder lead time for gold-braid peak caps is 7 business days.</p>
          <div class="flex justify-end gap-2">
            <button type="button" class="nt-go-edit min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy font-semibold">Edit Rule</button>
            <a href="../admin-inventory-desktop/AdminInventoryDesktop.html" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold inline-flex items-center">Open Inventory</a>
          </div>
        </section>

        <section id="ntview-create" class="ntv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-6 max-w-2xl flex flex-col gap-4">
          <h2 class="font-headline text-base font-bold text-navy">Add / Edit Notification Rule</h2>
          <div class="grid grid-cols-2 gap-4">
            <div><label class="block font-semibold text-navy mb-1">Rule Name</label><input type="text" value="Critical Low Stock Alert" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
            <div><label class="block font-semibold text-navy mb-1">Trigger Event</label><select class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"><option>Stock below threshold (10 units)</option><option>New B2B Bulk Enquiry</option><option>Payment Webhook Failure</option></select></div>
            <div><label class="block font-semibold text-navy mb-1">Target Role</label><select class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"><option>Super Admin &amp; Inventory Manager</option><option>Support Lead</option></select></div>
            <div><label class="block font-semibold text-navy mb-1">Channel</label><select class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"><option>In-App + Email Digest</option><option>In-App Only</option><option>WhatsApp + In-App</option></select></div>
          </div>
          <div class="flex justify-end gap-2">
            <button type="button" class="nt-reset min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy font-semibold">Cancel</button>
            <button type="button" class="nt-save-btn min-h-[44px] px-5 rounded-lg bg-gold text-on-gold font-bold">Save Rule</button>
          </div>
        </section>
      </main>
    </div>
  </div>

  <div id="nt-confirm-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="Confirm Notification Action">
    <div class="fixed inset-0 bg-navy/60" id="nt-confirm-backdrop"></div>
    <div class="relative bg-surface-card border border-outline-variant rounded-xl max-w-md w-full p-5 shadow-xl flex flex-col gap-3 text-xs">
      <strong class="text-navy text-base">Confirm Action</strong>
      <p id="nt-confirm-msg" class="text-on-surface-variant"></p>
      <div class="flex justify-end gap-2 pt-2">
        <button type="button" id="nt-confirm-cancel" class="min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy font-semibold">Cancel</button>
        <button type="button" id="nt-confirm-ok" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Confirm</button>
      </div>
    </div>
  </div>

  <script>
    (function () {
      const sb = document.getElementById('admin-sidebar');
      document.getElementById('sidebar-toggle').addEventListener('click', () => sb.classList.toggle('is-collapsed'));
      const views = document.querySelectorAll('.ntv-panel'), btns = document.querySelectorAll('.ntv-btn');
      function showView(v) {
        views.forEach(p => p.classList.toggle('hidden', p.id !== 'ntview-' + v));
        btns.forEach(b => { const on = b.dataset.ntview === v; b.classList.toggle('bg-navy', on); b.classList.toggle('text-on-navy', on); b.classList.toggle('bg-surface', !on); b.classList.toggle('text-navy', !on); });
      }
      btns.forEach(b => b.addEventListener('click', () => showView(b.dataset.ntview)));
      document.querySelectorAll('.nt-go-detail').forEach(b => b.addEventListener('click', () => showView('detail')));
      document.querySelectorAll('.nt-go-edit').forEach(b => b.addEventListener('click', () => showView('create')));
      const main = document.getElementById('nt-main'), box = document.getElementById('nt-state-box'), sBtns = document.querySelectorAll('.nts-btn');
      function setState(st) {
        sBtns.forEach(b => { const on = b.dataset.ntstate === st; b.classList.toggle('bg-gold', on); b.classList.toggle('text-on-gold', on); b.classList.toggle('bg-surface', !on); b.classList.toggle('text-navy', !on); });
        ['loading','empty','success','error','denied','expired'].forEach(k => document.getElementById('nts-' + k).classList.add('hidden'));
        if (st === 'normal') { box.classList.add('hidden'); main.classList.remove('hidden'); }
        else { box.classList.remove('hidden'); document.getElementById('nts-' + st).classList.remove('hidden'); main.classList.toggle('hidden', st !== 'success' && st !== 'error'); }
      }
      sBtns.forEach(b => b.addEventListener('click', () => setState(b.dataset.ntstate)));
      document.querySelectorAll('.nt-reset').forEach(b => b.addEventListener('click', () => { setState('normal'); showView('list'); }));
      document.querySelector('.nt-save-btn').addEventListener('click', () => { setState('success'); showView('list'); });
      const modal = document.getElementById('nt-confirm-modal'), msg = document.getElementById('nt-confirm-msg');
      document.querySelectorAll('.nt-confirm-trigger').forEach(b => b.addEventListener('click', () => { msg.textContent = b.dataset.ntconfirm; modal.classList.remove('hidden'); }));
      document.getElementById('nt-confirm-cancel').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('nt-confirm-backdrop').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('nt-confirm-ok').addEventListener('click', () => { modal.classList.add('hidden'); setState('success'); });
    })();
  </script>


</body></html>