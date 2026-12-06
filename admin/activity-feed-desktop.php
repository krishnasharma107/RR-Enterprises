<?php $pageTitle = 'Activity Center — RR Enterprises Admin'; ?>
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
          <a href="../admin-notifications-desktop/AdminNotificationsDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">notifications</span><span class="sb-text">Notifications</span></a>
          <a href="activity.php" class="sb-item flex items-center gap-3 px-3 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold font-title font-bold"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">history</span><span class="sb-text">Activity Center</span></a>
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
            <span class="font-semibold text-navy" aria-current="page">Activity Center</span>
          </nav>
          <span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark text-[11px] font-bold">Demo data</span>
          <span class="px-2.5 py-1 rounded-full bg-info-soft text-info-dark text-[11px] font-semibold">RBAC: Super Admin / Ops Lead</span>
        </div>
        <button type="button" data-acview="create" class="acv-btn min-h-[44px] px-4 rounded-lg bg-gold text-on-gold text-xs font-bold">+ Add Retention / Note</button>
      </header>

      <div class="bg-surface-card border-b border-outline-variant px-6 py-2.5 flex flex-wrap items-center justify-between gap-3 text-xs">
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">View:</span>
          <button type="button" data-acview="list" class="acv-btn min-h-8 px-3 rounded-lg bg-navy text-on-navy font-semibold">Activity Stream (320)</button>
          <button type="button" data-acview="detail" class="acv-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Event Payload</button>
          <button type="button" data-acview="create" class="acv-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Add / Edit Rule</button>
        </div>
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">State:</span>
          <button type="button" data-acstate="normal" class="acs-btn min-h-8 px-2.5 rounded-lg bg-gold text-on-gold font-bold">Active</button>
          <button type="button" data-acstate="loading" class="acs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Loading</button>
          <button type="button" data-acstate="empty" class="acs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Empty</button>
          <button type="button" data-acstate="success" class="acs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Success</button>
          <button type="button" data-acstate="error" class="acs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Error</button>
          <button type="button" data-acstate="denied" class="acs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Access Denied</button>
          <button type="button" data-acstate="expired" class="acs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Session Expired</button>
        </div>
      </div>

      <section id="ac-state-box" class="hidden p-6">
        <div id="acs-loading" class="hidden h-56 bg-surface-card border border-outline-variant rounded-xl animate-pulse"></div>
        <div id="acs-empty" class="hidden bg-surface-card border border-outline-variant rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-1">No Activity Records Match</strong><button type="button" class="ac-reset mt-2 min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Reset Filters</button></div>
        <div id="acs-success" class="hidden bg-success-soft border border-success/30 rounded-xl p-4 flex items-center justify-between text-xs text-success"><span class="font-semibold">Activity retention policy saved and old records archived.</span><button type="button" class="ac-reset underline font-bold">Dismiss</button></div>
        <div id="acs-error" class="hidden bg-error-soft border border-error/30 rounded-xl p-4 flex items-center justify-between text-xs text-error-dark"><span class="font-semibold">Retention period must be at least 30 days for GST compliance.</span><button type="button" class="ac-reset underline font-bold">Dismiss</button></div>
        <div id="acs-denied" class="hidden bg-surface-card border border-error/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-1">Access Denied</strong>Operations Audit permission required.</div>
        <div id="acs-expired" class="hidden bg-surface-card border border-warning/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-2">Session Expired</strong><a href="../admin-login-desktop/AdminLoginDesktop.html" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold inline-flex items-center">Sign In Again</a></div>
      </section>

      <main id="ac-main" class="p-6 flex flex-col gap-5 text-xs">
        <section id="acview-list" class="acv-panel flex flex-col gap-4">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-3 flex-1">
              <div class="relative min-w-[260px] flex-1 max-w-sm">
                <span class="material-symbols-outlined text-[18px] text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2" aria-hidden="true">search</span>
                <input type="search" placeholder="Search actor, module, or entity ID..." aria-label="Search activity" class="w-full min-h-[44px] pl-9 pr-3 rounded-lg border border-outline-variant text-xs">
              </div>
              <select aria-label="Filter by module" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-xs"><option>All Modules</option><option>Orders</option><option>Products</option><option>Banners</option><option>Settings</option></select>
              <select aria-label="Filter by role" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-xs"><option>All Actors</option><option>Super Admin</option><option>Catalog Manager</option><option>Operations</option></select>
            </div>
            <button type="button" data-acconfirm="Archive activity logs older than 90 days?" class="ac-confirm-trigger min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy font-semibold">Archive Old Logs</button>
          </div>

          <div class="bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-navy text-on-navy">
                  <th class="bg-navy px-4 py-3 font-semibold">Event ID &amp; Timestamp</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Actor (Masked IP)</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Module</th>
                  <th class="bg-navy px-4 py-3 font-semibold">Action Summary</th>
                  <th class="bg-navy px-4 py-3 font-semibold text-right">Actions</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline-variant">
                <tr class="hover:bg-surface">
                  <td class="px-4 py-3"><strong class="text-navy block">#ACT-4109</strong><span class="text-on-surface-variant">06 Dec 2026, 00:48 IST</span></td>
                  <td class="px-4 py-3"><span class="block text-navy font-medium">R*** Verma (Super Admin)</span><span class="text-on-surface-variant">IP: 103.42.***.19</span></td>
                  <td class="px-4 py-3"><span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full bg-gold-soft text-gold-dark font-semibold">Orders</span></td>
                  <td class="px-4 py-3">Updated Order #RRE-49108 status from Packed to Dispatched (BlueDart AWB).</td>
                  <td class="px-4 py-3 text-right whitespace-nowrap"><button type="button" class="ac-go-detail text-navy font-semibold underline">View Diff</button></td>
                </tr>
                <tr class="hover:bg-surface">
                  <td class="px-4 py-3"><strong class="text-navy block">#ACT-4108</strong><span class="text-on-surface-variant">06 Dec 2026, 00:15 IST</span></td>
                  <td class="px-4 py-3"><span class="block text-navy font-medium">A*** Sharma (Marketing)</span><span class="text-on-surface-variant">IP: 49.36.***.104</span></td>
                  <td class="px-4 py-3"><span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full bg-info-soft text-info-dark font-semibold">Banners</span></td>
                  <td class="px-4 py-3">Published Homepage Hero Slot #1 (Indian Navy Ceremonial Gear).</td>
                  <td class="px-4 py-3 text-right whitespace-nowrap"><button type="button" class="ac-go-detail text-navy font-semibold underline">View Diff</button></td>
                </tr>
                <tr class="hover:bg-surface">
                  <td class="px-4 py-3"><strong class="text-navy block">#ACT-4107</strong><span class="text-on-surface-variant">05 Dec 2026, 22:30 IST</span></td>
                  <td class="px-4 py-3"><span class="block text-navy font-medium">M*** Nair (Catalog)</span><span class="text-on-surface-variant">IP: 122.172.***.88</span></td>
                  <td class="px-4 py-3"><span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full bg-success-soft text-success font-semibold">Inventory</span></td>
                  <td class="px-4 py-3">Adjusted SKU RR-ARMY-BELT-34 stock (+40 units, Batch #IN-209).</td>
                  <td class="px-4 py-3 text-right whitespace-nowrap"><button type="button" class="ac-go-detail text-navy font-semibold underline">View Diff</button></td>
                </tr>
              </tbody>
            </table>
          </div>

          <div class="flex items-center justify-between bg-surface-card border border-outline-variant rounded-xl px-4 py-3">
            <span class="text-on-surface-variant">Showing 1–3 of 320 events</span>
            <div class="flex items-center gap-1.5">
              <button type="button" class="min-h-9 px-3 rounded-lg border border-outline-variant text-on-surface-variant" disabled>Prev</button>
              <button type="button" class="min-h-9 px-3 rounded-lg bg-navy text-on-navy font-bold">1</button>
              <button type="button" class="min-h-9 px-3 rounded-lg border border-outline-variant text-navy font-semibold">2</button>
              <button type="button" class="min-h-9 px-3 rounded-lg border border-outline-variant text-navy font-semibold">Next</button>
            </div>
          </div>
        </section>

        <section id="acview-detail" class="acv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-6 max-w-3xl flex flex-col gap-4">
          <div class="flex items-center justify-between border-b border-outline-variant pb-3">
            <div>
              <h2 class="font-headline text-base font-bold text-navy">Activity #ACT-4109 • Order Dispatch Update</h2>
              <p class="text-on-surface-variant">Actor: R*** Verma (Super Admin) • IP: 103.42.***.19 • 06 Dec 2026, 00:48 IST</p>
            </div>
            <span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full bg-gold-soft text-gold-dark font-semibold">Orders</span>
          </div>
          <div class="grid grid-cols-2 gap-4">
            <div class="p-4 rounded-xl bg-error-soft/50 border border-error/20">
              <strong class="text-error-dark block mb-1">Before</strong>
              <p class="text-on-surface">status: &#34;Packed&#34;<br>awb_number: null</p>
            </div>
            <div class="p-4 rounded-xl bg-success-soft border border-success/20">
              <strong class="text-success block mb-1">After</strong>
              <p class="text-on-surface">status: &#34;Dispatched&#34;<br>awb_number: &#34;BD77892014IN&#34;</p>
            </div>
          </div>
        </section>

        <section id="acview-create" class="acv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-6 max-w-2xl flex flex-col gap-4">
          <h2 class="font-headline text-base font-bold text-navy">Add / Edit Activity Retention &amp; Audit Note</h2>
          <div class="grid grid-cols-2 gap-4">
            <div><label class="block font-semibold text-navy mb-1">Retention Window (Days)</label><input type="number" value="180" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
            <div><label class="block font-semibold text-navy mb-1">Auto-Archive Target</label><select class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"><option>Cold Storage (CSV + Hash)</option><option>Encrypted Local Backup</option></select></div>
          </div>
          <div><label class="block font-semibold text-navy mb-1">Compliance Note</label><textarea rows="3" class="w-full rounded-lg border border-outline-variant p-3">Quarterly GST &amp; operations audit review completed.</textarea></div>
          <div class="flex justify-end gap-2">
            <button type="button" class="ac-reset min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy font-semibold">Cancel</button>
            <button type="button" class="ac-save-btn min-h-[44px] px-5 rounded-lg bg-gold text-on-gold font-bold">Save Policy</button>
          </div>
        </section>
      </main>
    </div>
  </div>

  <div id="ac-confirm-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="Confirm Archive">
    <div class="fixed inset-0 bg-navy/60" id="ac-confirm-backdrop"></div>
    <div class="relative bg-surface-card border border-outline-variant rounded-xl max-w-md w-full p-5 shadow-xl flex flex-col gap-3 text-xs">
      <strong class="text-navy text-base">Confirm Archive</strong>
      <p id="ac-confirm-msg" class="text-on-surface-variant"></p>
      <div class="flex justify-end gap-2 pt-2">
        <button type="button" id="ac-confirm-cancel" class="min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy font-semibold">Cancel</button>
        <button type="button" id="ac-confirm-ok" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Confirm</button>
      </div>
    </div>
  </div>

  <script>
    (function () {
      const sb = document.getElementById('admin-sidebar');
      document.getElementById('sidebar-toggle').addEventListener('click', () => sb.classList.toggle('is-collapsed'));
      const views = document.querySelectorAll('.acv-panel'), btns = document.querySelectorAll('.acv-btn');
      function showView(v) {
        views.forEach(p => p.classList.toggle('hidden', p.id !== 'acview-' + v));
        btns.forEach(b => { const on = b.dataset.acview === v; b.classList.toggle('bg-navy', on); b.classList.toggle('text-on-navy', on); b.classList.toggle('bg-surface', !on); b.classList.toggle('text-navy', !on); });
      }
      btns.forEach(b => b.addEventListener('click', () => showView(b.dataset.acview)));
      document.querySelectorAll('.ac-go-detail').forEach(b => b.addEventListener('click', () => showView('detail')));
      const main = document.getElementById('ac-main'), box = document.getElementById('ac-state-box'), sBtns = document.querySelectorAll('.acs-btn');
      function setState(st) {
        sBtns.forEach(b => { const on = b.dataset.acstate === st; b.classList.toggle('bg-gold', on); b.classList.toggle('text-on-gold', on); b.classList.toggle('bg-surface', !on); b.classList.toggle('text-navy', !on); });
        ['loading','empty','success','error','denied','expired'].forEach(k => document.getElementById('acs-' + k).classList.add('hidden'));
        if (st === 'normal') { box.classList.add('hidden'); main.classList.remove('hidden'); }
        else { box.classList.remove('hidden'); document.getElementById('acs-' + st).classList.remove('hidden'); main.classList.toggle('hidden', st !== 'success' && st !== 'error'); }
      }
      sBtns.forEach(b => b.addEventListener('click', () => setState(b.dataset.acstate)));
      document.querySelectorAll('.ac-reset').forEach(b => b.addEventListener('click', () => { setState('normal'); showView('list'); }));
      document.querySelector('.ac-save-btn').addEventListener('click', () => { setState('success'); showView('list'); });
      const modal = document.getElementById('ac-confirm-modal'), msg = document.getElementById('ac-confirm-msg');
      document.querySelectorAll('.ac-confirm-trigger').forEach(b => b.addEventListener('click', () => { msg.textContent = b.dataset.acconfirm; modal.classList.remove('hidden'); }));
      document.getElementById('ac-confirm-cancel').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('ac-confirm-backdrop').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('ac-confirm-ok').addEventListener('click', () => { modal.classList.add('hidden'); setState('success'); });
    })();
  </script>


</body></html>