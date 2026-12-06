<?php $pageTitle = 'Media Library — RR Enterprises Admin'; ?>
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
          <a href="media.php" class="sb-item flex items-center gap-3 px-3 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold font-title font-bold"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">perm_media</span><span class="sb-text">Media Library</span></a>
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
            <span class="font-semibold text-navy" aria-current="page">Media Library</span>
          </nav>
          <span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark text-[11px] font-bold">Demo data</span>
          <span class="px-2.5 py-1 rounded-full bg-info-soft text-info-dark text-[11px] font-semibold">RBAC: Catalog &amp; Marketing</span>
        </div>
        <button type="button" data-mdview="create" class="mdv-btn min-h-[44px] px-4 rounded-lg bg-gold text-on-gold text-xs font-bold">+ Upload Asset</button>
      </header>

      <div class="bg-surface-card border-b border-outline-variant px-6 py-2.5 flex flex-wrap items-center justify-between gap-3 text-xs">
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">View:</span>
          <button type="button" data-mdview="list" class="mdv-btn min-h-8 px-3 rounded-lg bg-navy text-on-navy font-semibold">Asset Grid (142)</button>
          <button type="button" data-mdview="detail" class="mdv-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Asset Detail</button>
          <button type="button" data-mdview="create" class="mdv-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Upload / Edit Metadata</button>
        </div>
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">State:</span>
          <button type="button" data-mdstate="normal" class="mds-btn min-h-8 px-2.5 rounded-lg bg-gold text-on-gold font-bold">Active</button>
          <button type="button" data-mdstate="loading" class="mds-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Loading</button>
          <button type="button" data-mdstate="empty" class="mds-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Empty</button>
          <button type="button" data-mdstate="success" class="mds-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Success</button>
          <button type="button" data-mdstate="error" class="mds-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Error</button>
          <button type="button" data-mdstate="denied" class="mds-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Access Denied</button>
          <button type="button" data-mdstate="expired" class="mds-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Session Expired</button>
        </div>
      </div>

      <section id="md-state-box" class="hidden p-6">
        <div id="mds-loading" class="hidden h-56 bg-surface-card border border-outline-variant rounded-xl animate-pulse"></div>
        <div id="mds-empty" class="hidden bg-surface-card border border-outline-variant rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-1">No Media Assets Found</strong><button type="button" class="md-reset mt-2 min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Show All Assets</button></div>
        <div id="mds-success" class="hidden bg-success-soft border border-success/30 rounded-xl p-4 flex items-center justify-between text-xs text-success"><span class="font-semibold">Media asset uploaded and metadata saved.</span><button type="button" class="md-reset underline font-bold">Dismiss</button></div>
        <div id="mds-error" class="hidden bg-error-soft border border-error/30 rounded-xl p-4 flex items-center justify-between text-xs text-error-dark"><span class="font-semibold">Upload rejected: file exceeds 5 MB limit or unsupported format.</span><button type="button" class="md-reset underline font-bold">Dismiss</button></div>
        <div id="mds-denied" class="hidden bg-surface-card border border-error/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-1">Access Denied</strong>Media Library write access required.</div>
        <div id="mds-expired" class="hidden bg-surface-card border border-warning/40 rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-2">Session Expired</strong><a href="../admin-login-desktop/AdminLoginDesktop.html" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold inline-flex items-center">Sign In Again</a></div>
      </section>

      <main id="md-main" class="p-6 flex flex-col gap-5 text-xs">
        <section id="mdview-list" class="mdv-panel flex flex-col gap-4">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-3 flex-1">
              <div class="relative min-w-[260px] flex-1 max-w-sm">
                <span class="material-symbols-outlined text-[18px] text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2" aria-hidden="true">search</span>
                <input type="search" placeholder="Search filename or alt text..." aria-label="Search media" class="w-full min-h-[44px] pl-9 pr-3 rounded-lg border border-outline-variant text-xs">
              </div>
              <select aria-label="Filter by folder" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-xs"><option>All Folders</option><option>Products</option><option>Hero Banners</option><option>Categories</option></select>
              <select aria-label="Filter by format" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-xs"><option>All Types</option><option>JPG / WebP</option><option>PNG</option><option>PDF Spec</option></select>
            </div>
            <span class="text-on-surface-variant">Storage: 1.4 GB / 10 GB used</span>
          </div>

          <div class="grid grid-cols-4 gap-4">
            <article class="bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm flex flex-col">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrDNxBdO00hRhDn6ZkkuvpJ4e7UOWza5utiAcwUEft-SXgDfpwxd2oSbfkAhLHohrwOvQowx1Lz465Qz2LSNSLVVzdi1xBHt2HoVf79PL_JswPz36e1p7qWwE014bt9A_cjKFoGrdO73eYFCd-zrSGdNGHb6yMZMrRidbJ5XNjAu-yziiW55HxQoLQWGXAtEnFYSP65LFV5jmnGrTwgO1hON8NIVc1itAeJAsp8SndS7heKLN7blz8oG" alt="Epaulettes" class="w-full h-36 object-cover">
              <div class="p-3 flex flex-col gap-1.5">
                <strong class="text-navy truncate">cat_epaulettes.jpg</strong>
                <span class="text-on-surface-variant">800x800 • 142 KB • Used in 6</span>
                <div class="flex justify-between pt-2 border-t border-outline-variant font-semibold">
                  <button type="button" class="md-go-detail text-navy underline">Detail</button>
                  <button type="button" class="md-go-edit text-info-dark underline">Edit Alt</button>
                  <button type="button" data-mdconfirm="Delete cat_epaulettes.jpg? It is used in 6 products." class="md-confirm-trigger text-error-dark underline">Delete</button>
                </div>
              </div>
            </article>
            <article class="bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm flex flex-col">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrBaVurEUrccfKO2FGyyzG-kOqotxvs9SooCngNMa2cSHZ3jy6CS-DGPl4ABarDktY1fgQ35ObDcsdJNiCWIG_JHuEOR-UytrhO5xcmcIyhaYnlIcvjfqQEO-LvbAKrpNpGEzWeuJZiZsA7XbDfSsKlgDcRnj_VCyqs68fgQ1H3C493wv7_V1RnNu6Xn8NBY_hQ8KKSRFKji7MVmQMWPpV48NhJk7U7kDW6lUAsBbjB4-e-cW-tA0qMPkBN4GZI" alt="Navy Cap" class="w-full h-36 object-cover">
              <div class="p-3 flex flex-col gap-1.5">
                <strong class="text-navy truncate">cat_indian_navy_cap.jpg</strong>
                <span class="text-on-surface-variant">800x800 • 168 KB • Used in 4</span>
                <div class="flex justify-between pt-2 border-t border-outline-variant font-semibold">
                  <button type="button" class="md-go-detail text-navy underline">Detail</button>
                  <button type="button" class="md-go-edit text-info-dark underline">Edit Alt</button>
                  <button type="button" data-mdconfirm="Delete cat_indian_navy_cap.jpg?" class="md-confirm-trigger text-error-dark underline">Delete</button>
                </div>
              </div>
            </article>
            <article class="bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm flex flex-col">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrDsluQrgRiFFJOLi5f2doui5h7CbyKm7yqQ643853dWYYiXide0BnpouieFDxCcKmft-DTcHZAiPTUOVaJmw_8oOKkAt3bDXgJfYwN1L4zTMVPaZRiHgm3Ejyd722I4IOvkgBWZPb273CxPhx5WNudNMEFz5lNPVqvMRwVklql5kxPNb4sV-5BthWmAuRM9uxveEbysfN3N5c_COqW5t-gUMShk4ihQirKUBASYeTfk1Cv_" alt="Parade Belts" class="w-full h-36 object-cover">
              <div class="p-3 flex flex-col gap-1.5">
                <strong class="text-navy truncate">cat_belts.jpg</strong>
                <span class="text-on-surface-variant">800x800 • 115 KB • Used in 5</span>
                <div class="flex justify-between pt-2 border-t border-outline-variant font-semibold">
                  <button type="button" class="md-go-detail text-navy underline">Detail</button>
                  <button type="button" class="md-go-edit text-info-dark underline">Edit Alt</button>
                  <button type="button" data-mdconfirm="Delete cat_belts.jpg?" class="md-confirm-trigger text-error-dark underline">Delete</button>
                </div>
              </div>
            </article>
            <article class="bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm flex flex-col">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrATUDeqvMI0ouHUiMUFLKGYDEmFmtSuNL1BObWz-2hL96llo4suHr_-i1weR7BezXu73nqilU6gfFmmxpIHNH8OWpliCjwsofcs2snAtp-TiVRnqUjMlEs_VBRS_Weu99Iq2uQsJvzhXVawAantwBSRRCN6AqSX_aaFRuFexV3IpOCpYYGIbE-DLYH2MagWapmnJwg9noA-OyiP4IQfkhBihxSLdNzxHpW6qxkZdq7HJVgp9Czzj2xQkKRO" alt="White Oxford Shoes" class="w-full h-36 object-cover">
              <div class="p-3 flex flex-col gap-1.5">
                <strong class="text-navy truncate">prod_shoes_white.jpg</strong>
                <span class="text-on-surface-variant">1000x1000 • 198 KB • Used in 3</span>
                <div class="flex justify-between pt-2 border-t border-outline-variant font-semibold">
                  <button type="button" class="md-go-detail text-navy underline">Detail</button>
                  <button type="button" class="md-go-edit text-info-dark underline">Edit Alt</button>
                  <button type="button" data-mdconfirm="Delete prod_shoes_white.jpg?" class="md-confirm-trigger text-error-dark underline">Delete</button>
                </div>
              </div>
            </article>
          </div>

          <div class="flex items-center justify-between bg-surface-card border border-outline-variant rounded-xl px-4 py-3">
            <span class="text-on-surface-variant">Showing 1–4 of 142 assets</span>
            <div class="flex items-center gap-1.5">
              <button type="button" class="min-h-9 px-3 rounded-lg border border-outline-variant text-on-surface-variant" disabled>Prev</button>
              <button type="button" class="min-h-9 px-3 rounded-lg bg-navy text-on-navy font-bold">1</button>
              <button type="button" class="min-h-9 px-3 rounded-lg border border-outline-variant text-navy font-semibold">2</button>
              <button type="button" class="min-h-9 px-3 rounded-lg border border-outline-variant text-navy font-semibold">Next</button>
            </div>
          </div>
        </section>

        <section id="mdview-detail" class="mdv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-6 max-w-3xl grid grid-cols-2 gap-6">
          <img src="https://lh3.googleusercontent.com/aida/ALJJyrDNxBdO00hRhDn6ZkkuvpJ4e7UOWza5utiAcwUEft-SXgDfpwxd2oSbfkAhLHohrwOvQowx1Lz465Qz2LSNSLVVzdi1xBHt2HoVf79PL_JswPz36e1p7qWwE014bt9A_cjKFoGrdO73eYFCd-zrSGdNGHb6yMZMrRidbJ5XNjAu-yziiW55HxQoLQWGXAtEnFYSP65LFV5jmnGrTwgO1hON8NIVc1itAeJAsp8SndS7heKLN7blz8oG" alt="Epaulettes preview" class="w-full h-64 object-cover rounded-xl border border-outline-variant">
          <div class="flex flex-col gap-2.5">
            <h2 class="font-headline text-base font-bold text-navy">cat_epaulettes.jpg</h2>
            <div><span class="text-on-surface-variant block">Relative Path</span><strong class="text-navy">/images/cat_epaulettes.jpg</strong></div>
            <div><span class="text-on-surface-variant block">Dimensions &amp; Size</span><strong class="text-navy">800 x 800 px • 142 KB</strong></div>
            <div><span class="text-on-surface-variant block">Uploaded By</span><strong class="text-navy">A*** Sharma (04 Dec 2026)</strong></div>
            <div><span class="text-on-surface-variant block">Alt Text</span><strong class="text-navy">Gold-braid ceremonial naval epaulettes</strong></div>
            <div class="flex gap-2 pt-2">
              <button type="button" class="md-go-edit min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Edit Metadata</button>
              <button type="button" data-mdconfirm="Delete cat_epaulettes.jpg permanently?" class="md-confirm-trigger min-h-[44px] px-4 rounded-lg border border-error text-error-dark font-bold">Delete</button>
            </div>
          </div>
        </section>

        <section id="mdview-create" class="mdv-panel hidden bg-surface-card border border-outline-variant rounded-xl p-6 max-w-2xl flex flex-col gap-4">
          <h2 class="font-headline text-base font-bold text-navy">Upload New Asset / Edit Metadata</h2>
          <div><label class="block font-semibold text-navy mb-1">Select File (JPG, PNG, WebP, max 5 MB)</label><input type="file" class="w-full min-h-[44px] rounded-lg border border-outline-variant p-2 bg-surface"></div>
          <div><label class="block font-semibold text-navy mb-1">Folder</label><select class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"><option>Products</option><option>Hero Banners</option><option>Categories</option></select></div>
          <div><label class="block font-semibold text-navy mb-1">Alt Text (SEO &amp; Screen Readers)</label><input type="text" value="Gold-braid ceremonial naval epaulettes" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3"></div>
          <div class="flex justify-end gap-2">
            <button type="button" class="md-reset min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy font-semibold">Cancel</button>
            <button type="button" class="md-save-btn min-h-[44px] px-5 rounded-lg bg-gold text-on-gold font-bold">Save Asset</button>
          </div>
        </section>
      </main>
    </div>
  </div>

  <div id="md-confirm-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="Confirm Delete">
    <div class="fixed inset-0 bg-navy/60" id="md-confirm-backdrop"></div>
    <div class="relative bg-surface-card border border-outline-variant rounded-xl max-w-md w-full p-5 shadow-xl flex flex-col gap-3 text-xs">
      <strong class="text-navy text-base">Confirm Media Action</strong>
      <p id="md-confirm-msg" class="text-on-surface-variant"></p>
      <div class="flex justify-end gap-2 pt-2">
        <button type="button" id="md-confirm-cancel" class="min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy font-semibold">Cancel</button>
        <button type="button" id="md-confirm-ok" class="min-h-[44px] px-4 rounded-lg bg-error text-on-error font-bold">Delete</button>
      </div>
    </div>
  </div>

  <script>
    (function () {
      const sb = document.getElementById('admin-sidebar');
      document.getElementById('sidebar-toggle').addEventListener('click', () => sb.classList.toggle('is-collapsed'));
      const views = document.querySelectorAll('.mdv-panel'), btns = document.querySelectorAll('.mdv-btn');
      function showView(v) {
        views.forEach(p => p.classList.toggle('hidden', p.id !== 'mdview-' + v));
        btns.forEach(b => { const on = b.dataset.mdview === v; b.classList.toggle('bg-navy', on); b.classList.toggle('text-on-navy', on); b.classList.toggle('bg-surface', !on); b.classList.toggle('text-navy', !on); });
      }
      btns.forEach(b => b.addEventListener('click', () => showView(b.dataset.mdview)));
      document.querySelectorAll('.md-go-detail').forEach(b => b.addEventListener('click', () => showView('detail')));
      document.querySelectorAll('.md-go-edit').forEach(b => b.addEventListener('click', () => showView('create')));
      const main = document.getElementById('md-main'), box = document.getElementById('md-state-box'), sBtns = document.querySelectorAll('.mds-btn');
      function setState(st) {
        sBtns.forEach(b => { const on = b.dataset.mdstate === st; b.classList.toggle('bg-gold', on); b.classList.toggle('text-on-gold', on); b.classList.toggle('bg-surface', !on); b.classList.toggle('text-navy', !on); });
        ['loading','empty','success','error','denied','expired'].forEach(k => document.getElementById('mds-' + k).classList.add('hidden'));
        if (st === 'normal') { box.classList.add('hidden'); main.classList.remove('hidden'); }
        else { box.classList.remove('hidden'); document.getElementById('mds-' + st).classList.remove('hidden'); main.classList.toggle('hidden', st !== 'success' && st !== 'error'); }
      }
      sBtns.forEach(b => b.addEventListener('click', () => setState(b.dataset.mdstate)));
      document.querySelectorAll('.md-reset').forEach(b => b.addEventListener('click', () => { setState('normal'); showView('list'); }));
      document.querySelector('.md-save-btn').addEventListener('click', () => { setState('success'); showView('list'); });
      const modal = document.getElementById('md-confirm-modal'), msg = document.getElementById('md-confirm-msg');
      document.querySelectorAll('.md-confirm-trigger').forEach(b => b.addEventListener('click', () => { msg.textContent = b.dataset.mdconfirm; modal.classList.remove('hidden'); }));
      document.getElementById('md-confirm-cancel').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('md-confirm-backdrop').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('md-confirm-ok').addEventListener('click', () => { modal.classList.add('hidden'); setState('success'); });
    })();
  </script>


</body></html>