<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Categories Management — RR Enterprises Admin</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            'navy': '#0B1F3A', 'on-navy': '#FFFFFF', 'navy-light': '#163259',
            'gold': '#C9A227', 'gold-dark': '#7C6010', 'on-gold': '#0B1F3A', 'gold-soft': '#F8F1D9',
            'surface': '#F5F7FA', 'on-surface': '#1A1A1A', 'on-surface-variant': '#6B7280',
            'surface-card': '#FFFFFF', 'outline-variant': '#E2E8F0',
            'success': '#15803D', 'success-soft': '#DCFCE7', 'on-success': '#FFFFFF',
            'warning': '#B45309', 'warning-soft': '#FEF3C7',
            'error': '#D93025', 'error-dark': '#991B1B', 'on-error': '#FFFFFF', 'error-soft': '#FEE2E2',
            'info': '#2563EB', 'info-dark': '#1E40AF', 'info-soft': '#DBEAFE',
          },
          fontFamily: { 'headline': ['"Poppins"', 'sans-serif'], 'title': ['"Poppins"', 'sans-serif'], 'body': ['"Inter"', 'sans-serif'], 'label': ['"Inter"', 'sans-serif'] },
        },
      },
    };
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Poppins:wght@500;600;700&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>
    html, body { font-family: 'Inter', sans-serif; font-size: 14px; }
    .material-symbols-outlined { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; }
    #admin-sidebar.is-collapsed { width: 72px; }
    #admin-sidebar.is-collapsed .sb-text, #admin-sidebar.is-collapsed .sb-group-hdr { display: none; }
    #admin-sidebar.is-collapsed .sb-item { justify-content: center; padding-left: 0; padding-right: 0; }
  </style>
</head>
<body class="bg-surface text-on-surface font-body min-h-[1024px] antialiased" data-stitch-vh="min-h-[1024px]===min-h-screen">
  <div class="min-h-[1024px] flex overflow-x-hidden" data-stitch-vh="min-h-[1024px]===min-h-screen">
    <aside id="admin-sidebar" class="w-[260px] shrink-0 bg-navy text-on-navy flex flex-col border-r border-gold/20 sticky top-0 h-[1024px]" data-stitch-vh="h-[1024px]===h-screen">
      <div class="px-4 py-4 border-b border-on-navy/10 flex items-center gap-3">
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-10 w-10 object-contain rounded bg-surface-card p-0.5 shrink-0">
        <div class="sb-text"><span class="font-headline text-xs font-bold tracking-wider text-gold uppercase block">ADMIN PANEL</span><span class="text-[11px] text-on-navy/70">RR Enterprises</span></div>
      </div>
      <nav aria-label="Admin Navigation" class="flex-1 overflow-y-auto px-3 py-4 flex flex-col gap-3 text-xs">
        <div>
          <p class="sb-group-hdr px-2.5 mb-1 text-[10px] font-bold tracking-wider uppercase text-on-navy/50">Overview</p>
          <a href="../admin-dashboard-desktop/AdminDashboardDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">dashboard</span><span class="sb-text">Dashboard</span></a>
        </div>
        <div>
          <p class="sb-group-hdr px-2.5 mb-1 text-[10px] font-bold tracking-wider uppercase text-on-navy/50">Catalogue</p>
          <a href="../admin-products-desktop/AdminProductsDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">inventory_2</span><span class="sb-text">Products</span></a>
          <a href="categories.php" class="sb-item flex items-center gap-3 px-3 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold font-title font-bold"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">category</span><span class="sb-text">Categories</span></a>
          <a href="../admin-variants-desktop/AdminVariantsDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">straighten</span><span class="sb-text">Variants &amp; Size Charts</span></a>
          <a href="../admin-inventory-desktop/AdminInventoryDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">warehouse</span><span class="sb-text">Inventory</span></a>
          <a href="../admin-suggestions-desktop/AdminSuggestionsDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">auto_awesome</span><span class="sb-text">Smart Suggestions</span></a>
        </div>
        <div>
          <p class="sb-group-hdr px-2.5 mb-1 text-[10px] font-bold tracking-wider uppercase text-on-navy/50">Sales</p>
          <a href="../admin-orders-desktop/AdminOrdersDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">shopping_bag</span><span class="sb-text">Orders</span></a>
          <a href="../admin-scanner-desktop/AdminScannerDesktop.html" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">qr_code_scanner</span><span class="sb-text">QR &amp; Barcode Scanner</span></a>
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
          <button type="button" id="sidebar-toggle" aria-label="Toggle sidebar" class="w-11 h-11 rounded-lg border border-outline-variant inline-flex items-center justify-center text-navy"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">menu_open</span></button>
          <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs text-on-surface-variant">
            <a href="../admin-dashboard-desktop/AdminDashboardDesktop.html">Admin</a><span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span><span class="font-semibold text-navy" aria-current="page">Categories</span>
          </nav>
          <span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark text-[11px] font-bold">Demo data</span>
        </div>
        <div class="flex-1 max-w-md">
          <div class="flex items-center bg-surface border border-outline-variant rounded-lg px-3 min-h-[44px]">
            <span class="material-symbols-outlined text-on-surface-variant text-[19px] mr-2" aria-hidden="true">search</span>
            <input type="search" aria-label="Search categories" placeholder="Search categories, subcategories..." class="w-full border-0 bg-transparent text-xs focus:ring-0 p-1">
          </div>
        </div>
        <span class="w-9 h-9 rounded-full bg-navy text-gold font-title text-xs font-bold flex items-center justify-center">RS</span>
      </header>

      <div class="bg-surface-card border-b border-outline-variant px-6 py-2.5 flex flex-wrap items-center justify-between gap-3 text-xs">
        <div class="flex gap-1.5">
          <button type="button" data-cview="list" class="cv-btn min-h-8 px-3 rounded-lg bg-navy text-on-navy font-semibold">Category Tree &amp; List</button>
          <button type="button" data-cview="form" class="cv-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Add / Edit Category</button>
        </div>
        <div class="flex gap-1.5">
          <button type="button" data-cstate="normal" class="cs-btn min-h-8 px-2.5 rounded-lg bg-gold text-on-gold font-bold">Active</button>
          <button type="button" data-cstate="loading" class="cs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Loading</button>
          <button type="button" data-cstate="empty" class="cs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Empty</button>
          <button type="button" data-cstate="error" class="cs-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Error</button>
        </div>
      </div>

      <main class="p-6 flex flex-col gap-5">
        <div id="cs-loading" class="hidden h-56 bg-surface-card border border-outline-variant rounded-xl animate-pulse"></div>
        <div id="cs-empty" class="hidden bg-surface-card border border-outline-variant rounded-xl p-10 text-center text-xs"><strong class="text-navy text-base block mb-1">No Categories Found</strong><p class="text-on-surface-variant">Add a category to organize products.</p></div>
        <div id="cs-error" class="hidden p-3 rounded-xl bg-error-soft text-error-dark text-xs font-semibold">Unable to delete category with active products. Move them first or hide the category.</div>

        <section id="cview-list" class="cv-panel flex flex-col gap-4">
          <div class="flex items-center justify-between">
            <div><h1 class="font-headline text-2xl font-bold text-navy">Categories &amp; Hierarchy</h1><p class="text-xs text-on-surface-variant">Drag rows to reorder storefront display • 12 categories</p></div>
            <button type="button" id="open-add-cat" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-title text-xs font-bold">+ Add Category</button>
          </div>

          <div class="bg-surface-card border border-outline-variant rounded-xl overflow-x-auto shadow-sm">
            <table class="w-full text-left text-xs">
              <thead class="bg-navy text-on-navy">
                <tr class="bg-navy text-on-navy">
                  <th class="px-3 py-3 bg-navy w-10">Order</th>
                  <th class="px-3 py-3 bg-navy">Category &amp; Subcategories</th>
                  <th class="px-3 py-3 bg-navy">Size Type</th>
                  <th class="px-3 py-3 bg-navy">Products</th>
                  <th class="px-3 py-3 bg-navy">Featured</th>
                  <th class="px-3 py-3 bg-navy">Visibility</th>
                  <th class="px-3 py-3 bg-navy">Actions</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline-variant">
                <tr>
                  <td class="px-3 py-3 text-on-surface-variant"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">drag_indicator</span> 1</td>
                  <td class="px-3 py-3 flex items-center gap-2.5"><img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Epaulettes" class="w-10 h-10 rounded object-cover border border-outline-variant"><div><strong class="text-navy block">Epaulettes &amp; Badges</strong><span class="text-on-surface-variant">Sub: Indian Navy, Merchant Navy, Army</span></div></td>
                  <td class="px-3 py-3">Rank options</td>
                  <td class="px-3 py-3 font-bold text-navy">24 products</td>
                  <td class="px-3 py-3"><span class="px-2 py-0.5 rounded bg-gold-soft text-gold-dark font-semibold">Featured</span></td>
                  <td class="px-3 py-3"><span class="px-2 py-0.5 rounded bg-success-soft text-success font-semibold">Visible</span></td>
                  <td class="px-3 py-3 text-info-dark font-semibold space-x-2"><a href="../admin-products-desktop/AdminProductsDesktop.html" class="underline">+ Add Product</a><button type="button" class="go-edit-cat underline">Edit</button><button type="button" class="open-del-cat text-error-dark underline">Delete</button></td>
                </tr>
                <tr class="bg-surface/50">
                  <td class="px-3 py-3 text-on-surface-variant"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">drag_indicator</span> 2</td>
                  <td class="px-3 py-3 flex items-center gap-2.5"><img src="https://lh3.googleusercontent.com/aida/ALJJyrBaVurEUrccfKO2FGyyzG-kOqotxvs9SooCngNMa2cSHZ3jy6CS-DGPl4ABarDktY1fgQ35ObDcsdJNiCWIG_JHuEOR-UytrhO5xcmcIyhaYnlIcvjfqQEO-LvbAKrpNpGEzWeuJZiZsA7XbDfSsKlgDcRnj_VCyqs68fgQ1H3C493wv7_V1RnNu6Xn8NBY_hQ8KKSRFKji7MVmQMWPpV48NhJk7U7kDW6lUAsBbjB4-e-cW-tA0qMPkBN4GZI" alt="Caps" class="w-10 h-10 rounded object-cover border border-outline-variant"><div><strong class="text-navy block">Caps &amp; Berets</strong><span class="text-on-surface-variant">Sub: Officer Peak Caps, Ceremonial Berets</span></div></td>
                  <td class="px-3 py-3">Uniform sizes S-XXL</td>
                  <td class="px-3 py-3 font-bold text-navy">18 products</td>
                  <td class="px-3 py-3"><span class="px-2 py-0.5 rounded bg-surface text-on-surface-variant font-semibold">Standard</span></td>
                  <td class="px-3 py-3"><span class="px-2 py-0.5 rounded bg-success-soft text-success font-semibold">Visible</span></td>
                  <td class="px-3 py-3 text-info-dark font-semibold space-x-2"><a href="../admin-products-desktop/AdminProductsDesktop.html" class="underline">+ Add Product</a><button type="button" class="go-edit-cat underline">Edit</button><button type="button" class="open-del-cat text-error-dark underline">Delete</button></td>
                </tr>
                <tr>
                  <td class="px-3 py-3 text-on-surface-variant"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">drag_indicator</span> 3</td>
                  <td class="px-3 py-3 flex items-center gap-2.5"><img src="https://lh3.googleusercontent.com/aida/ALJJyrAz-O-UCmhiihkUrRzmLYB7gtYFpVb_SN2DUnE-tr6-rlJMoDtvKBdpfxNwL-DJ2cAWfumPRJ7UCrAR8kOVMvf8WXltORUclKWALeyElRoosQpE8Ocs1JR5uj0cRyNjat_z22FAzDU0C7Iiz2tudueXs-xdDvCZJFhcqsjWnSRvUPLMb43Bglt48jNTsj28F_-LcukkBZVLRs1G80_Svn6VGVu92Fyv-5lODpWu0l3-0JhBsdrSUHG4nHk" alt="Footwear" class="w-10 h-10 rounded object-cover border border-outline-variant"><div><strong class="text-navy block">Uniform Footwear</strong><span class="text-on-surface-variant">Sub: Black Oxford, White Parade</span></div></td>
                  <td class="px-3 py-3">Shoe sizes UK 5-12</td>
                  <td class="px-3 py-3 font-bold text-navy">14 products</td>
                  <td class="px-3 py-3"><span class="px-2 py-0.5 rounded bg-gold-soft text-gold-dark font-semibold">Featured</span></td>
                  <td class="px-3 py-3"><span class="px-2 py-0.5 rounded bg-success-soft text-success font-semibold">Visible</span></td>
                  <td class="px-3 py-3 text-info-dark font-semibold space-x-2"><a href="../admin-products-desktop/AdminProductsDesktop.html" class="underline">+ Add Product</a><button type="button" class="go-edit-cat underline">Edit</button><button type="button" class="open-del-cat text-error-dark underline">Delete</button></td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>

        <section id="cview-form" class="cv-panel hidden bg-surface-card border border-outline-variant rounded-2xl p-6 shadow-sm flex flex-col gap-4 text-xs">
          <h2 class="font-headline text-lg font-bold text-navy">Add / Edit Category</h2>
          <div class="grid grid-cols-2 gap-4">
            <div class="flex flex-col gap-1"><label class="font-semibold text-navy">Category Name *</label><input type="text" value="Epaulettes &amp; Badges" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm"></div>
            <div class="flex flex-col gap-1"><label class="font-semibold text-navy">Parent Category</label><select class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm"><option>None (Top Level)</option><option>Uniforms</option></select></div>
            <div class="flex flex-col gap-1"><label class="font-semibold text-navy">Size Type</label><select class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm"><option>Rank options</option><option>Uniform sizes S-XXL</option><option>Shoe sizes UK 5-12</option><option>None</option></select></div>
            <div class="flex flex-col gap-1"><label class="font-semibold text-navy">SEO Slug</label><input type="text" value="epaulettes-and-badges" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm"></div>
          </div>
          <div class="flex justify-end gap-2"><button type="button" class="min-h-[44px] px-5 rounded-lg bg-gold text-on-gold font-bold">Save Category</button></div>
        </section>
      </main>
    </div>
  </div>

  <!-- DELETE CATEGORY MODAL -->
  <div id="del-cat-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-6" role="dialog" aria-modal="true" aria-label="Delete Category Warning">
    <div id="del-cat-backdrop" class="fixed inset-0 bg-navy/60"></div>
    <div class="relative z-10 bg-surface-card border border-outline-variant rounded-2xl p-6 max-w-md w-full shadow-2xl flex flex-col gap-3 text-xs">
      <div class="flex items-center gap-2 text-error-dark"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">warning</span><h3 class="font-headline text-base font-bold text-navy">Cannot Delete Directly</h3></div>
      <p class="text-navy font-semibold">This category has 24 products. Move them to another category or hide them.</p>
      <select aria-label="Move products to category" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-navy"><option>Move 24 products to: Accessories</option><option>Move 24 products to: Uniforms</option></select>
      <div class="flex justify-end gap-2 pt-2">
        <button type="button" id="close-del-cat" class="min-h-[40px] px-4 rounded-lg border border-outline-variant text-navy font-semibold">Cancel</button>
        <button type="button" id="hide-cat-btn" class="min-h-[40px] px-4 rounded-lg bg-navy text-on-navy font-bold">Hide Category</button>
        <button type="button" id="move-del-btn" class="min-h-[40px] px-4 rounded-lg bg-error text-on-error font-bold">Move &amp; Delete</button>
      </div>
    </div>
  </div>

  <script>
    (function () {
      const sb = document.getElementById('admin-sidebar');
      document.getElementById('sidebar-toggle').addEventListener('click', () => sb.classList.toggle('is-collapsed'));
      function showView(v) {
        document.querySelectorAll('.cv-btn').forEach((b) => {
          const act = b.dataset.cview === v;
          b.classList.toggle('bg-navy', act); b.classList.toggle('text-on-navy', act);
          b.classList.toggle('bg-surface', !act); b.classList.toggle('text-navy', !act);
        });
        document.querySelectorAll('.cv-panel').forEach((p) => p.classList.toggle('hidden', p.id !== 'cview-' + v));
      }
      document.querySelectorAll('.cv-btn').forEach((b) => b.addEventListener('click', () => showView(b.dataset.cview)));
      document.getElementById('open-add-cat').addEventListener('click', () => showView('form'));
      document.querySelectorAll('.go-edit-cat').forEach((b) => b.addEventListener('click', () => showView('form')));

      document.querySelectorAll('.cs-btn').forEach((b) => {
        b.addEventListener('click', () => {
          const s = b.dataset.cstate;
          document.getElementById('cview-list').classList.toggle('hidden', s === 'loading' || s === 'empty');
          document.getElementById('cs-loading').classList.toggle('hidden', s !== 'loading');
          document.getElementById('cs-empty').classList.toggle('hidden', s !== 'empty');
          document.getElementById('cs-error').classList.toggle('hidden', s !== 'error');
        });
      });

      const dModal = document.getElementById('del-cat-modal');
      document.querySelectorAll('.open-del-cat').forEach((b) => b.addEventListener('click', () => dModal.classList.remove('hidden')));
      document.getElementById('close-del-cat').addEventListener('click', () => dModal.classList.add('hidden'));
      document.getElementById('hide-cat-btn').addEventListener('click', () => dModal.classList.add('hidden'));
      document.getElementById('move-del-btn').addEventListener('click', () => dModal.classList.add('hidden'));
      document.getElementById('del-cat-backdrop').addEventListener('click', () => dModal.classList.add('hidden'));
    })();
  </script>


</body></html>