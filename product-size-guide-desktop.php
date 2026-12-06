<?php $pageTitle = 'Product Size Guide — RR Enterprises'; ?>
<?php include __DIR__ . '/includes/storefront/head-shared-8.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[1024px] antialiased" data-stitch-vh="min-h-[1024px]===min-h-screen">
  <div class="min-h-[1024px] flex flex-col overflow-x-hidden" data-stitch-vh="min-h-[1024px]===min-h-screen">

    <!-- Dark Navy Top Bar -->
    <div class="bg-navy text-on-navy py-2 px-6 border-b border-gold/30">
      <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-4 text-[12px] font-medium">
        <div class="flex items-center gap-4">
          <span class="inline-flex items-center gap-1.5">
            <span class="material-symbols-outlined text-gold text-[16px]" aria-hidden="true">local_shipping</span>
            <span>Free Delivery Above ₹999 Across India</span>
          </span>
          <span class="text-on-navy/30" aria-hidden="true">|</span>
          <a href="tel:+919999999999" class="inline-flex items-center gap-1 hover:text-gold transition-colors">
            <span class="material-symbols-outlined text-gold text-[15px]" aria-hidden="true">call</span>
            <span>+91 99999 99999</span>
          </a>
        </div>
        <div class="flex items-center gap-4">
          <a href="https://wa.me/919999999999" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-gold-soft hover:text-gold transition-colors">
            <span class="material-symbols-outlined text-[15px]" aria-hidden="true">chat</span>
            <span>WhatsApp Support</span>
          </a>
          <span class="text-on-navy/30" aria-hidden="true">|</span>
          <a href="track_order.php" class="hover:text-gold transition-colors">Track Order</a>
          <span class="text-on-navy/30" aria-hidden="true">|</span>
          <a href="bulk-order.php" class="text-gold hover:underline font-semibold">Bulk Orders</a>
        </div>
      </div>
    </div>

    <!-- Sticky Desktop Header + Mega-Menu -->
    <?php include __DIR__ . '/includes/storefront/header-desktop-1.php'; ?>


    <main id="size-guide-app" class="flex-1 flex flex-col gap-6 pb-16">

      <!-- 1. Breadcrumb + Back to Product + State/Modal Preview Bar -->
      <section class="bg-surface-card border-b border-outline-variant py-3.5 px-6">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-4">
          <div class="flex items-center gap-4">
            <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs text-on-surface-variant">
              <a href="index.php" class="hover:text-navy">Home</a>
              <span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span>
              <span class="text-navy font-semibold" aria-current="page">Size Guide</span>
            </nav>
            <a href="product.php" class="inline-flex items-center gap-1 text-xs font-semibold text-navy hover:text-gold-dark border-l border-outline-variant pl-4">
              <span class="material-symbols-outlined text-[15px]" aria-hidden="true">arrow_back</span>
              <span>Back to Product</span>
            </a>
          </div>

          <div class="flex flex-wrap items-center gap-2 text-xs">
            <div class="flex items-center gap-1.5" role="group" aria-label="Page state preview">
              <span class="text-on-surface-variant font-medium">View State:</span>
              <button type="button" data-pstate="normal" class="sg-state-btn min-h-8 px-3 rounded-lg bg-navy text-on-navy font-semibold">Guide</button>
              <button type="button" data-pstate="loading" class="sg-state-btn min-h-8 px-3 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold">Loading</button>
              <button type="button" data-pstate="empty" class="sg-state-btn min-h-8 px-3 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold">No Chart</button>
              <button type="button" data-pstate="error" class="sg-state-btn min-h-8 px-3 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold">Errors</button>
            </div>
            <button type="button" id="open-pd-modal-btn" class="min-h-8 px-3.5 rounded-lg bg-gold text-on-gold font-title font-bold inline-flex items-center gap-1.5 shadow-sm hover:opacity-95">
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">open_in_new</span>
              <span>Preview Product Modal</span>
            </button>
          </div>
        </div>
      </section>

      <!-- 2. Compact Hero -->
      <section class="px-6">
        <div class="max-w-7xl mx-auto bg-navy text-on-navy rounded-2xl px-8 py-6 border border-gold/30 shadow-sm flex items-center justify-between gap-6">
          <div class="flex flex-col gap-1.5 max-w-2xl">
            <span class="text-[11px] font-bold tracking-wider uppercase text-gold">PRODUCT MEASUREMENT GUIDE</span>
            <h1 class="font-headline text-2xl font-bold text-on-navy">Find Your Perfect Fit</h1>
            <p class="text-sm text-on-navy/85">Explore product measurements and size charts to select the right uniform accessories.</p>
          </div>
          <div class="flex items-center gap-4 shrink-0">
            <div class="w-16 h-16 rounded-2xl bg-navy-light border border-gold/40 flex items-center justify-center text-gold">
              <span class="material-symbols-outlined text-[34px]" aria-hidden="true">straighten</span>
            </div>
            <a href="#size-charts-workspace" class="min-h-[48px] px-6 rounded-lg bg-gold text-on-gold font-title text-sm font-bold inline-flex items-center">Explore Size Charts</a>
          </div>
        </div>
      </section>

      <!-- 3. Category Selector (6 Cards in a Row) -->
      <section class="max-w-7xl mx-auto w-full px-6">
        <div class="grid grid-cols-6 gap-3" id="cat-selector-grid">
          <button type="button" data-cat="epaulettes" class="cat-card text-left rounded-xl p-3.5 border-2 border-gold bg-gold-soft shadow-sm flex flex-col gap-1.5 transition-all">
            <div class="flex items-center justify-between">
              <span class="material-symbols-outlined text-navy text-[22px]" aria-hidden="true">military_tech</span>
              <span class="text-[10px] font-bold uppercase tracking-wide text-navy">Selected</span>
            </div>
            <span class="font-title text-sm font-bold text-navy">Epaulettes</span>
            <span class="text-[11px] font-semibold text-navy underline">View Size Guide</span>
          </button>
          <button type="button" data-cat="caps" class="cat-card text-left rounded-xl p-3.5 border border-outline-variant bg-surface-card hover:border-navy flex flex-col gap-1.5 transition-all">
            <div class="flex items-center justify-between">
              <span class="material-symbols-outlined text-navy text-[22px]" aria-hidden="true">account_circle</span>
            </div>
            <span class="font-title text-sm font-bold text-navy">Officer Caps</span>
            <span class="text-[11px] font-semibold text-on-surface-variant">View Size Guide</span>
          </button>
          <button type="button" data-cat="belts" class="cat-card text-left rounded-xl p-3.5 border border-outline-variant bg-surface-card hover:border-navy flex flex-col gap-1.5 transition-all">
            <div class="flex items-center justify-between">
              <span class="material-symbols-outlined text-navy text-[22px]" aria-hidden="true">horizontal_rule</span>
            </div>
            <span class="font-title text-sm font-bold text-navy">Uniform Belts</span>
            <span class="text-[11px] font-semibold text-on-surface-variant">View Size Guide</span>
          </button>
          <button type="button" data-cat="shoes" class="cat-card text-left rounded-xl p-3.5 border border-outline-variant bg-surface-card hover:border-navy flex flex-col gap-1.5 transition-all">
            <div class="flex items-center justify-between">
              <span class="material-symbols-outlined text-navy text-[22px]" aria-hidden="true">steps</span>
            </div>
            <span class="font-title text-sm font-bold text-navy">Uniform Shoes</span>
            <span class="text-[11px] font-semibold text-on-surface-variant">View Size Guide</span>
          </button>
          <button type="button" data-cat="badges" class="cat-card text-left rounded-xl p-3.5 border border-outline-variant bg-surface-card hover:border-navy flex flex-col gap-1.5 transition-all">
            <div class="flex items-center justify-between">
              <span class="material-symbols-outlined text-navy text-[22px]" aria-hidden="true">workspace_premium</span>
            </div>
            <span class="font-title text-sm font-bold text-navy">Rank Badges</span>
            <span class="text-[11px] font-semibold text-on-surface-variant">View Size Guide</span>
          </button>
          <button type="button" data-cat="other" class="cat-card text-left rounded-xl p-3.5 border border-outline-variant bg-surface-card hover:border-navy flex flex-col gap-1.5 transition-all">
            <div class="flex items-center justify-between">
              <span class="material-symbols-outlined text-navy text-[22px]" aria-hidden="true">category</span>
            </div>
            <span class="font-title text-sm font-bold text-navy">Other Accessories</span>
            <span class="text-[11px] font-semibold text-on-surface-variant">View Size Guide</span>
          </button>
        </div>
      </section>

      <!-- 4. Service Filter Chips & Unit Selector -->
      <section class="max-w-7xl mx-auto w-full px-6">
        <div class="bg-surface-card border border-outline-variant rounded-xl px-5 py-3.5 flex flex-wrap items-center justify-between gap-4">
          <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Filter by Service">
            <span class="text-xs font-bold text-navy mr-1">Service:</span>
            <button type="button" data-service="all" class="svc-chip min-h-9 px-3.5 rounded-full bg-navy text-on-navy text-xs font-semibold">All Services</button>
            <button type="button" data-service="Indian Navy" class="svc-chip min-h-9 px-3.5 rounded-full bg-surface border border-outline-variant text-navy text-xs font-semibold hover:border-navy">Indian Navy</button>
            <button type="button" data-service="Indian Army" class="svc-chip min-h-9 px-3.5 rounded-full bg-surface border border-outline-variant text-navy text-xs font-semibold hover:border-navy">Indian Army</button>
            <button type="button" data-service="Merchant Navy" class="svc-chip min-h-9 px-3.5 rounded-full bg-surface border border-outline-variant text-navy text-xs font-semibold hover:border-navy">Merchant Navy</button>
          </div>

          <div class="flex items-center gap-2" role="group" aria-label="Measurement Unit">
            <span class="text-xs font-bold text-navy">Unit:</span>
            <div class="inline-flex rounded-lg bg-surface p-1 border border-outline-variant">
              <button type="button" data-unit="cm" class="unit-btn min-h-8 px-3 rounded-md bg-gold text-on-gold text-xs font-bold">cm</button>
              <button type="button" data-unit="in" class="unit-btn min-h-8 px-3 rounded-md text-navy text-xs font-semibold">in</button>
              <button type="button" data-unit="mm" class="unit-btn min-h-8 px-3 rounded-md text-navy text-xs font-semibold">mm</button>
            </div>
          </div>
        </div>
      </section>

      <!-- State Overlays: Loading / Empty / Error States -->
      <section id="state-loading" class="hidden max-w-7xl mx-auto w-full px-6">
        <div class="bg-surface-card border border-outline-variant rounded-2xl p-6 flex flex-col gap-4 animate-pulse">
          <div class="h-6 w-56 bg-outline-variant rounded"></div>
          <div class="grid grid-cols-12 gap-6">
            <div class="col-span-4 h-48 bg-surface rounded-xl"></div>
            <div class="col-span-8 flex flex-col gap-3">
              <div class="h-10 bg-surface rounded-lg"></div>
              <div class="h-10 bg-surface rounded-lg"></div>
              <div class="h-10 bg-surface rounded-lg"></div>
            </div>
          </div>
        </div>
      </section>

      <section id="state-empty" class="hidden max-w-7xl mx-auto w-full px-6">
        <div class="bg-surface-card border border-outline-variant rounded-2xl p-10 text-center flex flex-col items-center gap-3">
          <span class="material-symbols-outlined text-on-surface-variant text-[40px]" aria-hidden="true">inventory_2</span>
          <h2 class="font-headline text-lg font-bold text-navy">No Size Chart Available for This Selection</h2>
          <p class="text-sm text-on-surface-variant max-w-md">Some accessories are one-size or custom-fitted. Contact our team for exact product measurements before ordering.</p>
          <div class="flex gap-3 mt-2">
            <a href="support.php" class="min-h-[44px] px-5 rounded-lg bg-gold text-on-gold font-title text-xs font-bold inline-flex items-center">Contact Support</a>
            <button type="button" class="reset-state-btn min-h-[44px] px-5 rounded-lg border border-navy text-navy font-title text-xs font-bold">Return to Size Guide</button>
          </div>
        </div>
      </section>

      <section id="state-error" class="hidden max-w-7xl mx-auto w-full px-6">
        <div class="bg-surface-card border border-error/40 rounded-2xl p-6 flex flex-col gap-4">
          <div class="flex items-center justify-between border-b border-outline-variant pb-3">
            <div class="flex items-center gap-2 text-error">
              <span class="material-symbols-outlined text-[22px]" aria-hidden="true">error</span>
              <h2 class="font-headline text-base font-bold">Size Guide Error States Preview</h2>
            </div>
            <button type="button" class="reset-state-btn min-h-9 px-4 rounded-lg bg-navy text-on-navy text-xs font-bold">Retry &amp; Restore Guide</button>
          </div>
          <div class="grid grid-cols-3 gap-3 text-xs">
            <div class="p-3 rounded-lg bg-surface border border-error/30"><strong class="text-error block mb-1">Product Not Selected</strong>Select a category and product to calculate your fit.</div>
            <div class="p-3 rounded-lg bg-surface border border-error/30"><strong class="text-error block mb-1">Invalid Measurement</strong>Please enter a positive numeric value in your chosen unit.</div>
            <div class="p-3 rounded-lg bg-surface border border-error/30"><strong class="text-error block mb-1">Unsupported Range</strong>Entered measurement falls outside standard product tolerances.</div>
            <div class="p-3 rounded-lg bg-surface border border-error/30"><strong class="text-error block mb-1">No Matching Size</strong>We could not determine a suitable size. Please contact our team for assistance.</div>
            <div class="p-3 rounded-lg bg-surface border border-error/30"><strong class="text-error block mb-1">Variant Unavailable</strong>Size XL is currently out of stock for this service variant.</div>
            <div class="p-3 rounded-lg bg-surface border border-error/30"><strong class="text-error block mb-1">PDF Download / Network Error</strong>Unable to generate Size Guide PDF right now. <button type="button" class="reset-state-btn underline font-bold text-navy ml-1">Retry</button></div>
          </div>
        </div>
      </section>

      <!-- Main Workspace: Left Category Sidebar + Right Diagrams, Charts, Interactive Finder -->
      <section id="size-charts-workspace" class="max-w-7xl mx-auto w-full px-6 grid grid-cols-12 gap-6 items-start">

        <!-- Left Sidebar (3 cols) -->
        <aside class="col-span-3 sticky top-36 flex flex-col gap-4">
          <div class="bg-surface-card border border-outline-variant rounded-2xl p-4 shadow-sm flex flex-col gap-2">
            <h2 class="font-headline text-sm font-bold text-navy uppercase tracking-wide px-2 pb-1 border-b border-outline-variant">Categories</h2>
            <button type="button" data-cat="epaulettes" class="side-cat-btn w-full text-left px-3 py-2.5 min-h-[44px] rounded-lg bg-navy text-on-navy font-title text-xs font-bold flex items-center justify-between">
              <span>Epaulettes</span><span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
            </button>
            <button type="button" data-cat="caps" class="side-cat-btn w-full text-left px-3 py-2.5 min-h-[44px] rounded-lg text-navy hover:bg-surface font-title text-xs font-semibold flex items-center justify-between">
              <span>Officer Caps</span><span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
            </button>
            <button type="button" data-cat="belts" class="side-cat-btn w-full text-left px-3 py-2.5 min-h-[44px] rounded-lg text-navy hover:bg-surface font-title text-xs font-semibold flex items-center justify-between">
              <span>Uniform Belts</span><span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
            </button>
            <button type="button" data-cat="shoes" class="side-cat-btn w-full text-left px-3 py-2.5 min-h-[44px] rounded-lg text-navy hover:bg-surface font-title text-xs font-semibold flex items-center justify-between">
              <span>Uniform Shoes</span><span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
            </button>
            <button type="button" data-cat="badges" class="side-cat-btn w-full text-left px-3 py-2.5 min-h-[44px] rounded-lg text-navy hover:bg-surface font-title text-xs font-semibold flex items-center justify-between">
              <span>Rank Badges</span><span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
            </button>
            <button type="button" data-cat="other" class="side-cat-btn w-full text-left px-3 py-2.5 min-h-[44px] rounded-lg text-navy hover:bg-surface font-title text-xs font-semibold flex items-center justify-between">
              <span>Other Accessories</span><span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
            </button>
          </div>

          <!-- 13. Quick Actions Card -->
          <div class="bg-surface-card border border-outline-variant rounded-2xl p-4 shadow-sm flex flex-col gap-2">
            <h3 class="font-headline text-xs font-bold text-navy uppercase tracking-wide">Quick Actions</h3>
            <button type="button" id="btn-download-pdf" class="w-full min-h-[44px] px-3 rounded-lg bg-gold text-on-gold font-title text-xs font-bold flex items-center gap-2 justify-center">
              <span class="material-symbols-outlined text-[17px]" aria-hidden="true">picture_as_pdf</span>
              <span>Download Size Guide PDF</span>
            </button>
            <button type="button" id="btn-print-chart" class="w-full min-h-[44px] px-3 rounded-lg border border-navy text-navy font-title text-xs font-bold flex items-center gap-2 justify-center hover:bg-surface">
              <span class="material-symbols-outlined text-[17px]" aria-hidden="true">print</span>
              <span>Print Size Chart</span>
            </button>
            <div class="grid grid-cols-2 gap-2">
              <button type="button" id="btn-copy-link" class="min-h-[40px] rounded-lg border border-outline-variant text-navy text-xs font-semibold flex items-center justify-center gap-1 hover:bg-surface">
                <span class="material-symbols-outlined text-[15px]" aria-hidden="true">link</span>
                <span>Copy Link</span>
              </button>
              <button type="button" id="btn-share-guide" class="min-h-[40px] rounded-lg border border-outline-variant text-navy text-xs font-semibold flex items-center justify-center gap-1 hover:bg-surface">
                <span class="material-symbols-outlined text-[15px]" aria-hidden="true">share</span>
                <span>Share</span>
              </button>
            </div>
            <p id="action-toast" class="hidden text-[11px] font-semibold text-rating-green text-center pt-1"></p>
          </div>
        </aside>

        <!-- Right Main Content Area (9 cols) -->
        <div class="col-span-9 flex flex-col gap-6">

          <!-- 10. Interactive Size Finder -->
          <section class="bg-surface-card border border-outline-variant rounded-2xl p-6 shadow-sm flex flex-col gap-4">
            <div class="flex items-center justify-between gap-4 border-b border-outline-variant pb-3">
              <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-gold-dark">Interactive Fit Tool</span>
                <h2 class="font-headline text-lg font-bold text-navy">Size Finder</h2>
              </div>
              <span class="text-xs text-on-surface-variant">Nothing is stored — instant calculation</span>
            </div>

            <div class="grid grid-cols-12 gap-3 items-end">
              <div class="col-span-3 flex flex-col gap-1">
                <label for="finder-cat" class="text-xs font-semibold text-navy">Category</label>
                <select id="finder-cat" class="min-h-[48px] rounded-lg border border-outline-variant px-3 text-xs text-navy bg-surface-card">
                  <option value="caps">Officer Caps</option>
                  <option value="belts">Uniform Belts</option>
                  <option value="shoes">Uniform Shoes</option>
                  <option value="epaulettes">Epaulettes</option>
                </select>
              </div>
              <div class="col-span-3 flex flex-col gap-1">
                <label for="finder-prod" class="text-xs font-semibold text-navy">Product</label>
                <select id="finder-prod" class="min-h-[48px] rounded-lg border border-outline-variant px-3 text-xs text-navy bg-surface-card">
                  <option value="peak-cap">Peak Cap (Officer)</option>
                  <option value="beret">Ceremonial Beret</option>
                </select>
              </div>
              <div class="col-span-2 flex flex-col gap-1">
                <label for="finder-val" class="text-xs font-semibold text-navy">Measurement</label>
                <input id="finder-val" type="number" step="0.1" value="57.5" placeholder="e.g. 57.5" class="min-h-[48px] rounded-lg border border-outline-variant px-3 text-xs text-navy">
              </div>
              <div class="col-span-2 flex flex-col gap-1">
                <label for="finder-unit" class="text-xs font-semibold text-navy">Unit</label>
                <select id="finder-unit" class="min-h-[48px] rounded-lg border border-outline-variant px-3 text-xs text-navy bg-surface-card">
                  <option value="cm">cm</option>
                  <option value="in">in</option>
                </select>
              </div>
              <div class="col-span-2">
                <button type="button" id="finder-submit" class="w-full min-h-[48px] rounded-lg bg-gold text-on-gold font-title text-xs font-bold hover:opacity-95">Find My Size</button>
              </div>
            </div>

            <div id="finder-result" class="rounded-xl bg-gold-soft/60 border border-gold/40 p-4 flex flex-wrap items-center justify-between gap-4">
              <div class="flex flex-col gap-1">
                <div class="flex items-center gap-2">
                  <span class="px-2.5 py-0.5 rounded-full bg-navy text-gold text-xs font-bold" id="finder-badge">Suggested Size: 58 cm (M)</span>
                  <span class="text-xs text-on-surface-variant" id="finder-range">Head circumference range: 57.0 – 58.5 cm</span>
                </div>
                <p class="text-xs text-navy font-medium" id="finder-variants">Matching variants: Indian Navy Officer Peak Cap, Merchant Navy White Peak Cap</p>
              </div>
              <div class="flex items-center gap-2">
                <a href="product.php" class="min-h-[40px] px-4 rounded-lg bg-navy text-on-navy text-xs font-bold inline-flex items-center">View Product</a>
                <a href="support.php" class="min-h-[40px] px-4 rounded-lg border border-navy text-navy text-xs font-bold inline-flex items-center">Contact Support</a>
              </div>
            </div>
          </section>

          <!-- 5. EPAULETTES SECTION -->
          <section id="panel-epaulettes" class="cat-panel bg-surface-card border border-outline-variant rounded-2xl p-6 shadow-sm flex flex-col gap-5">
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-outline-variant pb-4">
              <div>
                <h2 class="font-headline text-xl font-bold text-navy">Epaulettes Size &amp; Dimension Guide</h2>
                <p class="text-xs text-on-surface-variant mt-0.5">Detailed measurements for shoulder boards across services and ranks.</p>
              </div>
              <div class="flex flex-wrap items-center gap-2">
                <a href="category.php?slug=epaulettes" class="min-h-[40px] px-4 rounded-lg bg-gold text-on-gold font-title text-xs font-bold inline-flex items-center">View Matching Products</a>
                <a href="bulk-order.php" class="min-h-[40px] px-4 rounded-lg border border-navy text-navy font-title text-xs font-bold inline-flex items-center">Request Custom Rank</a>
                <a href="support.php" class="min-h-[40px] px-4 rounded-lg border border-outline-variant text-navy font-title text-xs font-semibold inline-flex items-center">Contact Support</a>
              </div>
            </div>

            <!-- Labelled Diagram -->
            <div class="grid grid-cols-12 gap-5 items-center bg-surface rounded-xl p-4 border border-outline-variant">
              <div class="col-span-6 flex items-center justify-center">
                <svg viewBox="0 0 360 170" class="w-full max-w-[340px]" aria-label="Epaulette labelled measurement diagram">
                  <!-- Epaulette shape -->
                  <polygon points="40,55 270,40 315,85 270,130 40,115" fill="#0B1F3A" stroke="#C9A227" stroke-width="2.5"></polygon>
                  <!-- Gold stripes -->
                  <rect x="85" y="51" width="12" height="68" fill="#C9A227"></rect>
                  <rect x="105" y="50" width="12" height="70" fill="#C9A227"></rect>
                  <rect x="125" y="49" width="12" height="72" fill="#C9A227"></rect>
                  <!-- Button -->
                  <circle cx="282" cy="85" r="10" fill="#C9A227" stroke="#FFFFFF" stroke-width="1.5"></circle>
                  <!-- Overall length line -->
                  <line x1="40" y1="22" x2="315" y2="22" stroke="#0B1F3A" stroke-width="1.5" stroke-dasharray="3,2"></line>
                  <text x="177" y="16" text-anchor="middle" font-size="10" font-weight="700" fill="#0B1F3A">Overall Length</text>
                  <!-- Max width line -->
                  <line x1="25" y1="40" x2="25" y2="130" stroke="#0B1F3A" stroke-width="1.5"></line>
                  <text x="20" y="88" text-anchor="middle" font-size="9" font-weight="700" fill="#0B1F3A" transform="rotate(-90 20 88)">Max Width</text>
                  <!-- Shoulder-end width -->
                  <line x1="55" y1="56" x2="55" y2="114" stroke="#FFFFFF" stroke-width="1.2" stroke-dasharray="2,2"></line>
                  <text x="177" y="152" text-anchor="middle" font-size="10" font-weight="600" fill="#475569">Stripe Width • Stripe Spacing • Shoulder-End Width</text>
                </svg>
              </div>
              <div class="col-span-6 grid grid-cols-2 gap-2.5 text-xs">
                <div class="bg-surface-card p-2.5 rounded-lg border border-outline-variant"><span class="font-bold text-navy block">Overall Length</span><span class="text-on-surface-variant">Base end to tapered tip</span></div>
                <div class="bg-surface-card p-2.5 rounded-lg border border-outline-variant"><span class="font-bold text-navy block">Max / Shoulder Width</span><span class="text-on-surface-variant">Widest span at outer edge</span></div>
                <div class="bg-surface-card p-2.5 rounded-lg border border-outline-variant"><span class="font-bold text-navy block">Stripe Width &amp; Spacing</span><span class="text-on-surface-variant">Gold lace bar thickness &amp; gap</span></div>
                <div class="bg-surface-card p-2.5 rounded-lg border border-outline-variant"><span class="font-bold text-navy block">Backing &amp; Attachment</span><span class="text-on-surface-variant">Rigid slip-on sleeve / Velcro</span></div>
              </div>
            </div>

            <!-- Epaulettes Chart Table -->
            <div class="overflow-x-auto border border-outline-variant rounded-xl">
              <table class="w-full text-left text-xs">
                <thead class="bg-navy text-on-navy">
                  <tr>
                    <th class="px-4 py-3 font-semibold">Product / Variant</th>
                    <th class="px-4 py-3 font-semibold">Service</th>
                    <th class="px-4 py-3 font-semibold">Rank</th>
                    <th class="px-4 py-3 font-semibold">Length (<span class="u-lbl">cm</span>)</th>
                    <th class="px-4 py-3 font-semibold">Width (<span class="u-lbl">cm</span>)</th>
                    <th class="px-4 py-3 font-semibold">Backing</th>
                    <th class="px-4 py-3 font-semibold">Attachment</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                  <tr data-service="Indian Navy" class="svc-row bg-surface-card">
                    <td class="px-4 py-3 font-semibold text-navy">Gold Lace Shoulder Board</td>
                    <td class="px-4 py-3">Indian Navy</td>
                    <td class="px-4 py-3">Commander (3 Stripes)</td>
                    <td class="px-4 py-3 tabular-nums" data-cm="12.5">12.5</td>
                    <td class="px-4 py-3 tabular-nums" data-cm="5.5">5.5</td>
                    <td class="px-4 py-3">Rigid Felt</td>
                    <td class="px-4 py-3">Slip-on Sleeve</td>
                  </tr>
                  <tr data-service="Merchant Navy" class="svc-row bg-surface/50">
                    <td class="px-4 py-3 font-semibold text-navy">Captain 4-Stripe Epaulette</td>
                    <td class="px-4 py-3">Merchant Navy</td>
                    <td class="px-4 py-3">Master / Captain</td>
                    <td class="px-4 py-3 tabular-nums" data-cm="13.0">13.0</td>
                    <td class="px-4 py-3 tabular-nums" data-cm="5.5">5.5</td>
                    <td class="px-4 py-3">Hardened Board</td>
                    <td class="px-4 py-3">Slip-on + Button</td>
                  </tr>
                  <tr data-service="Indian Army" class="svc-row bg-surface-card">
                    <td class="px-4 py-3 font-semibold text-navy">Olive Drab Shoulder Flap</td>
                    <td class="px-4 py-3">Indian Army</td>
                    <td class="px-4 py-3">Major / Captain</td>
                    <td class="px-4 py-3 tabular-nums" data-cm="11.5">11.5</td>
                    <td class="px-4 py-3 tabular-nums" data-cm="5.0">5.0</td>
                    <td class="px-4 py-3">Cotton Twill</td>
                    <td class="px-4 py-3">Velcro / Loop</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </section>

          <!-- 6. OFFICER CAP SECTION -->
          <section id="panel-caps" class="cat-panel bg-surface-card border border-outline-variant rounded-2xl p-6 shadow-sm flex flex-col gap-5">
            <div class="border-b border-outline-variant pb-4 flex items-center justify-between">
              <div>
                <h2 class="font-headline text-xl font-bold text-navy">Officer Caps &amp; Berets Size Guide</h2>
                <p class="text-xs text-on-surface-variant mt-0.5">4-step head circumference measuring guide and size conversion chart.</p>
              </div>
              <a href="category.php?slug=caps-berets" class="min-h-[40px] px-4 rounded-lg bg-gold text-on-gold font-title text-xs font-bold inline-flex items-center">Shop Officer Caps</a>
            </div>

            <div class="grid grid-cols-12 gap-5 items-center bg-surface rounded-xl p-4 border border-outline-variant">
              <div class="col-span-4 flex items-center justify-center">
                <svg viewBox="0 0 180 150" class="w-40" aria-label="Head circumference tape placement illustration">
                  <circle cx="90" cy="72" r="42" fill="#FFFFFF" stroke="#0B1F3A" stroke-width="2.5"></circle>
                  <ellipse cx="90" cy="60" rx="45" ry="12" fill="none" stroke="#C9A227" stroke-width="3" stroke-dasharray="5,3"></ellipse>
                  <text x="90" y="135" text-anchor="middle" font-size="10" font-weight="700" fill="#0B1F3A">1 cm above eyebrows &amp; ears</text>
                </svg>
              </div>
              <div class="col-span-8 grid grid-cols-2 gap-3 text-xs">
                <div class="bg-surface-card p-3 rounded-lg border border-outline-variant"><span class="font-bold text-navy">Step 1:</span> Use a flexible cloth measuring tape.</div>
                <div class="bg-surface-card p-3 rounded-lg border border-outline-variant"><span class="font-bold text-navy">Step 2:</span> Wrap 1 cm above eyebrows and ears.</div>
                <div class="bg-surface-card p-3 rounded-lg border border-outline-variant"><span class="font-bold text-navy">Step 3:</span> Keep tape level and snug, not tight.</div>
                <div class="bg-surface-card p-3 rounded-lg border border-outline-variant"><span class="font-bold text-navy">Step 4:</span> Round up if between two sizes.</div>
              </div>
            </div>

            <div class="overflow-x-auto border border-outline-variant rounded-xl">
              <table class="w-full text-left text-xs">
                <thead class="bg-navy text-on-navy">
                  <tr>
                    <th class="px-4 py-3 font-semibold">Cap Size</th>
                    <th class="px-4 py-3 font-semibold">Head Circumference (<span class="u-lbl">cm</span>)</th>
                    <th class="px-4 py-3 font-semibold">Inches</th>
                    <th class="px-4 py-3 font-semibold">Available Variants</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                  <tr data-service="Indian Navy" class="svc-row bg-surface-card"><td class="px-4 py-3 font-bold text-navy">55 (XS)</td><td class="px-4 py-3 tabular-nums" data-cm="55.0">55.0</td><td class="px-4 py-3 tabular-nums">21.6 in</td><td class="px-4 py-3">Indian Navy Peak Cap, Army Beret</td></tr>
                  <tr data-service="Indian Navy" class="svc-row bg-surface/50"><td class="px-4 py-3 font-bold text-navy">57 (S/M)</td><td class="px-4 py-3 tabular-nums" data-cm="57.0">57.0</td><td class="px-4 py-3 tabular-nums">22.4 in</td><td class="px-4 py-3">Indian Navy Peak Cap, Merchant Navy Cap</td></tr>
                  <tr data-service="Merchant Navy" class="svc-row bg-surface-card"><td class="px-4 py-3 font-bold text-navy">58 (M)</td><td class="px-4 py-3 tabular-nums" data-cm="58.0">58.0</td><td class="px-4 py-3 tabular-nums">22.8 in</td><td class="px-4 py-3">All Officer Peak Caps &amp; Berets</td></tr>
                  <tr data-service="Indian Army" class="svc-row bg-surface/50"><td class="px-4 py-3 font-bold text-navy">60 (L/XL)</td><td class="px-4 py-3 tabular-nums" data-cm="60.0">60.0</td><td class="px-4 py-3 tabular-nums">23.6 in</td><td class="px-4 py-3">Indian Army Beret, Navy Peak Cap</td></tr>
                </tbody>
              </table>
            </div>
          </section>

          <!-- 7. UNIFORM BELT SECTION -->
          <section id="panel-belts" class="cat-panel bg-surface-card border border-outline-variant rounded-2xl p-6 shadow-sm flex flex-col gap-5">
            <div class="border-b border-outline-variant pb-4 flex items-center justify-between">
              <div>
                <h2 class="font-headline text-xl font-bold text-navy">Uniform Belts Size Guide</h2>
                <p class="text-xs text-on-surface-variant mt-0.5">Note: <strong>Wearable Waist Size</strong> is measured to the middle buckle hole, distinct from <strong>Total Belt Length</strong>.</p>
              </div>
              <a href="category.php?slug=belts" class="min-h-[40px] px-4 rounded-lg bg-gold text-on-gold font-title text-xs font-bold inline-flex items-center">Shop Uniform Belts</a>
            </div>

            <div class="overflow-x-auto border border-outline-variant rounded-xl">
              <table class="w-full text-left text-xs">
                <thead class="bg-navy text-on-navy">
                  <tr>
                    <th class="px-4 py-3 font-semibold">Size</th>
                    <th class="px-4 py-3 font-semibold">Wearable Waist Range</th>
                    <th class="px-4 py-3 font-semibold">Total Belt Length (<span class="u-lbl">cm</span>)</th>
                    <th class="px-4 py-3 font-semibold">Belt Width (<span class="u-lbl">cm</span>)</th>
                    <th class="px-4 py-3 font-semibold">Adjustment Range</th>
                    <th class="px-4 py-3 font-semibold">Buckle Dimensions</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                  <tr data-service="Indian Navy" class="svc-row bg-surface-card"><td class="px-4 py-3 font-bold text-navy">S (28–30)</td><td class="px-4 py-3">71 – 76 cm (28–30 in)</td><td class="px-4 py-3 tabular-nums" data-cm="95.0">95.0</td><td class="px-4 py-3 tabular-nums" data-cm="3.8">3.8</td><td class="px-4 py-3">5 Holes (2.5 cm apart)</td><td class="px-4 py-3">5.2 × 4.4 cm</td></tr>
                  <tr data-service="Merchant Navy" class="svc-row bg-surface/50"><td class="px-4 py-3 font-bold text-navy">M (32–34)</td><td class="px-4 py-3">81 – 86 cm (32–34 in)</td><td class="px-4 py-3 tabular-nums" data-cm="105.0">105.0</td><td class="px-4 py-3 tabular-nums" data-cm="3.8">3.8</td><td class="px-4 py-3">5 Holes (2.5 cm apart)</td><td class="px-4 py-3">5.2 × 4.4 cm</td></tr>
                  <tr data-service="Indian Army" class="svc-row bg-surface-card"><td class="px-4 py-3 font-bold text-navy">L (36–38)</td><td class="px-4 py-3">91 – 97 cm (36–38 in)</td><td class="px-4 py-3 tabular-nums" data-cm="115.0">115.0</td><td class="px-4 py-3 tabular-nums" data-cm="5.0">5.0</td><td class="px-4 py-3">Adjustable Hook &amp; Keeper</td><td class="px-4 py-3">6.0 × 5.4 cm</td></tr>
                </tbody>
              </table>
            </div>
          </section>

          <!-- 8. UNIFORM SHOES SECTION -->
          <section id="panel-shoes" class="cat-panel bg-surface-card border border-outline-variant rounded-2xl p-6 shadow-sm flex flex-col gap-5">
            <div class="border-b border-outline-variant pb-4 flex items-center justify-between">
              <div>
                <h2 class="font-headline text-xl font-bold text-navy">Uniform Shoes Size Guide</h2>
                <p class="text-xs text-on-surface-variant mt-0.5">5-step foot measurement guide and UK / India / EU / US conversion chart.</p>
              </div>
              <a href="category.php?slug=shoes" class="min-h-[40px] px-4 rounded-lg bg-gold text-on-gold font-title text-xs font-bold inline-flex items-center">Shop Footwear</a>
            </div>

            <div class="grid grid-cols-5 gap-2.5 text-xs">
              <div class="bg-surface p-3 rounded-lg border border-outline-variant"><span class="font-bold text-navy block mb-1">1. Paper Setup</span>Place blank paper against a wall on a flat floor.</div>
              <div class="bg-surface p-3 rounded-lg border border-outline-variant"><span class="font-bold text-navy block mb-1">2. Wear Socks</span>Stand wearing your uniform dress socks.</div>
              <div class="bg-surface p-3 rounded-lg border border-outline-variant"><span class="font-bold text-navy block mb-1">3. Mark Toe</span>Mark the tip of your longest toe on the paper.</div>
              <div class="bg-surface p-3 rounded-lg border border-outline-variant"><span class="font-bold text-navy block mb-1">4. Measure Both</span>Measure heel-to-toe for both feet; use the larger.</div>
              <div class="bg-surface p-3 rounded-lg border border-outline-variant"><span class="font-bold text-navy block mb-1">5. Match Chart</span>Match foot length to UK/India size below.</div>
            </div>

            <div class="overflow-x-auto border border-outline-variant rounded-xl">
              <table class="w-full text-left text-xs">
                <thead class="bg-navy text-on-navy">
                  <tr>
                    <th class="px-4 py-3 font-semibold">UK</th>
                    <th class="px-4 py-3 font-semibold">India</th>
                    <th class="px-4 py-3 font-semibold">EU</th>
                    <th class="px-4 py-3 font-semibold">US</th>
                    <th class="px-4 py-3 font-semibold">Foot Length (<span class="u-lbl">cm</span>)</th>
                    <th class="px-4 py-3 font-semibold">Available Variants</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                  <tr data-service="Indian Navy" class="svc-row bg-surface-card"><td class="px-4 py-3 font-bold text-navy">7</td><td class="px-4 py-3">7</td><td class="px-4 py-3">41</td><td class="px-4 py-3">8</td><td class="px-4 py-3 tabular-nums" data-cm="25.8">25.8</td><td class="px-4 py-3">Black Oxford, White Parade Shoe</td></tr>
                  <tr data-service="Merchant Navy" class="svc-row bg-surface/50"><td class="px-4 py-3 font-bold text-navy">8</td><td class="px-4 py-3">8</td><td class="px-4 py-3">42</td><td class="px-4 py-3">9</td><td class="px-4 py-3 tabular-nums" data-cm="26.6">26.6</td><td class="px-4 py-3">Black Oxford, White Parade Shoe</td></tr>
                  <tr data-service="Indian Army" class="svc-row bg-surface-card"><td class="px-4 py-3 font-bold text-navy">9</td><td class="px-4 py-3">9</td><td class="px-4 py-3">43</td><td class="px-4 py-3">10</td><td class="px-4 py-3 tabular-nums" data-cm="27.5">27.5</td><td class="px-4 py-3">DMS Parade Boot, Black Oxford</td></tr>
                  <tr data-service="Indian Navy" class="svc-row bg-surface/50"><td class="px-4 py-3 font-bold text-navy">10</td><td class="px-4 py-3">10</td><td class="px-4 py-3">44</td><td class="px-4 py-3">11</td><td class="px-4 py-3 tabular-nums" data-cm="28.3">28.3</td><td class="px-4 py-3">Black Oxford, White Parade Shoe</td></tr>
                </tbody>
              </table>
            </div>
          </section>

          <!-- 9. RANK BADGE SECTION -->
          <section id="panel-badges" class="cat-panel bg-surface-card border border-outline-variant rounded-2xl p-6 shadow-sm flex flex-col gap-4">
            <div class="border-b border-outline-variant pb-3 flex items-center justify-between">
              <div>
                <h2 class="font-headline text-xl font-bold text-navy">Rank Badges &amp; Insignia Dimensions</h2>
                <p class="text-xs text-on-surface-variant mt-0.5">Height, width, thickness, backing, attachment, and material details.</p>
              </div>
              <a href="category.php?slug=epaulettes" class="min-h-[40px] px-4 rounded-lg bg-gold text-on-gold font-title text-xs font-bold inline-flex items-center">Shop Badges</a>
            </div>
            <div class="overflow-x-auto border border-outline-variant rounded-xl">
              <table class="w-full text-left text-xs">
                <thead class="bg-navy text-on-navy">
                  <tr>
                    <th class="px-4 py-3 font-semibold">Badge Type</th>
                    <th class="px-4 py-3 font-semibold">Height (<span class="u-lbl">cm</span>)</th>
                    <th class="px-4 py-3 font-semibold">Width (<span class="u-lbl">cm</span>)</th>
                    <th class="px-4 py-3 font-semibold">Thickness</th>
                    <th class="px-4 py-3 font-semibold">Backing &amp; Attachment</th>
                    <th class="px-4 py-3 font-semibold">Material</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                  <tr data-service="Indian Navy" class="svc-row bg-surface-card"><td class="px-4 py-3 font-bold text-navy">Officer Cap Badge</td><td class="px-4 py-3 tabular-nums" data-cm="6.5">6.5</td><td class="px-4 py-3 tabular-nums" data-cm="5.2">5.2</td><td class="px-4 py-3">4 mm</td><td class="px-4 py-3">Felt Backing / Twin Pin</td><td class="px-4 py-3">Gold Bullion Wire</td></tr>
                  <tr data-service="Indian Army" class="svc-row bg-surface/50"><td class="px-4 py-3 font-bold text-navy">Metal Collar / Rank Star</td><td class="px-4 py-3 tabular-nums" data-cm="2.2">2.2</td><td class="px-4 py-3 tabular-nums" data-cm="2.2">2.2</td><td class="px-4 py-3">2 mm</td><td class="px-4 py-3">Clutch Pin</td><td class="px-4 py-3">Die-Cast Brass</td></tr>
                </tbody>
              </table>
            </div>
          </section>

        </div>
      </section>

      <!-- 11. Tips for Accurate Measurements (6 Tips) -->
      <section class="max-w-7xl mx-auto w-full px-6">
        <div class="bg-surface-card border border-outline-variant rounded-2xl p-6 shadow-sm flex flex-col gap-4">
          <h2 class="font-headline text-lg font-bold text-navy">Tips for Accurate Measurements</h2>
          <div class="grid grid-cols-3 gap-4 text-xs">
            <div class="p-3.5 rounded-xl bg-surface border border-outline-variant flex items-start gap-3">
              <span class="material-symbols-outlined text-gold-dark text-[22px]" aria-hidden="true">straighten</span>
              <div><strong class="text-navy block">Use a Non-Stretch Tape</strong>Avoid worn or elastic tapes that distort readings.</div>
            </div>
            <div class="p-3.5 rounded-xl bg-surface border border-outline-variant flex items-start gap-3">
              <span class="material-symbols-outlined text-gold-dark text-[22px]" aria-hidden="true">repeat</span>
              <div><strong class="text-navy block">Measure Twice</strong>Take two readings to confirm accuracy before ordering.</div>
            </div>
            <div class="p-3.5 rounded-xl bg-surface border border-outline-variant flex items-start gap-3">
              <span class="material-symbols-outlined text-gold-dark text-[22px]" aria-hidden="true">checkroom</span>
              <div><strong class="text-navy block">Measure Over Uniform</strong>For belts and shoulder boards, measure over your actual tunic or trousers.</div>
            </div>
            <div class="p-3.5 rounded-xl bg-surface border border-outline-variant flex items-start gap-3">
              <span class="material-symbols-outlined text-gold-dark text-[22px]" aria-hidden="true">schedule</span>
              <div><strong class="text-navy block">Measure Feet in Evening</strong>Feet expand slightly during the day; evening measurements prevent tight shoes.</div>
            </div>
            <div class="p-3.5 rounded-xl bg-surface border border-outline-variant flex items-start gap-3">
              <span class="material-symbols-outlined text-gold-dark text-[22px]" aria-hidden="true">arrow_upward</span>
              <div><strong class="text-navy block">Round Up Between Sizes</strong>If you fall between two sizes, select the larger size for comfort.</div>
            </div>
            <div class="p-3.5 rounded-xl bg-surface border border-outline-variant flex items-start gap-3">
              <span class="material-symbols-outlined text-gold-dark text-[22px]" aria-hidden="true">support_agent</span>
              <div><strong class="text-navy block">Ask Before Customising</strong>Custom-embroidered ranks cannot be exchanged; verify first with our team.</div>
            </div>
          </div>
        </div>
      </section>

      <!-- 12. Navy & Gold Banner -->
      <section class="max-w-7xl mx-auto w-full px-6">
        <div class="bg-navy text-on-navy rounded-2xl p-7 border border-gold/40 flex flex-wrap items-center justify-between gap-6">
          <div>
            <h2 class="font-headline text-xl font-bold text-gold">Need a Custom Size or Rank?</h2>
            <p class="text-sm text-on-navy/85 mt-1">Request tailored dimensions, custom rank embroidery, or academy bulk sizing support.</p>
          </div>
          <div class="flex flex-wrap items-center gap-3">
            <a href="bulk-order.php" class="min-h-[48px] px-5 rounded-lg bg-gold text-on-gold font-title text-xs font-bold inline-flex items-center">Request Custom Size</a>
            <a href="bulk-order.php" class="min-h-[48px] px-5 rounded-lg border border-gold text-gold font-title text-xs font-bold inline-flex items-center">Submit Bulk Enquiry</a>
            <a href="support.php" class="min-h-[48px] px-5 rounded-lg bg-navy-light text-on-navy font-title text-xs font-semibold inline-flex items-center">Contact Support</a>
          </div>
        </div>
      </section>

      <!-- 14. FAQ Accordion (7 Topics) + 15. Support Card -->
      <section class="max-w-7xl mx-auto w-full px-6 grid grid-cols-12 gap-6 items-start">
        <div class="col-span-8 bg-surface-card border border-outline-variant rounded-2xl p-6 shadow-sm flex flex-col gap-3">
          <div class="flex items-center justify-between">
            <h2 class="font-headline text-lg font-bold text-navy">Size &amp; Fit FAQs</h2>
            <a href="return-policy.php" class="text-xs font-bold text-navy underline">Return &amp; Refund Policy</a>
          </div>
          <div class="divide-y divide-outline-variant text-xs">
            <details open class="py-2.5"><summary class="font-title font-bold text-navy cursor-pointer">1. How do I measure my head for an Officer Peak Cap?</summary><p class="text-on-surface-variant mt-1">Wrap a flexible tape 1 cm above your eyebrows and ears, keeping it level around the widest part of your head.</p></details>
            <details class="py-2.5"><summary class="font-title font-bold text-navy cursor-pointer">2. What is the difference between belt size and total belt length?</summary><p class="text-on-surface-variant mt-1">Wearable waist size is measured to the centre buckle hole; total belt length includes the tongue end beyond the holes.</p></details>
            <details class="py-2.5"><summary class="font-title font-bold text-navy cursor-pointer">3. What should I do if I am between two sizes?</summary><p class="text-on-surface-variant mt-1">We recommend choosing the larger size for caps and footwear, or contacting our team for exact product tolerances.</p></details>
            <details class="py-2.5"><summary class="font-title font-bold text-navy cursor-pointer">4. Are epaulette dimensions the same across all services?</summary><p class="text-on-surface-variant mt-1">No. Length, shoulder-end taper, and backing vary between Indian Navy, Merchant Navy, and Indian Army uniforms.</p></details>
            <details class="py-2.5"><summary class="font-title font-bold text-navy cursor-pointer">5. Can I exchange an item if the size does not fit?</summary><p class="text-on-surface-variant mt-1">Unused standard-size items can be exchanged per our <a href="return-policy.php" class="underline font-semibold text-navy">Return and Refund Policy</a>.</p></details>
            <details class="py-2.5"><summary class="font-title font-bold text-navy cursor-pointer">6. Can I order custom-sized belts or custom rank epaulettes?</summary><p class="text-on-surface-variant mt-1">Yes, use Request Custom Size or Submit Bulk Enquiry with your exact measurements.</p></details>
            <details class="py-2.5"><summary class="font-title font-bold text-navy cursor-pointer">7. Do uniform shoes run true to UK/India sizing?</summary><p class="text-on-surface-variant mt-1">Yes, our parade and Oxford shoes follow UK/India sizing. Measure your foot length in cm to confirm.</p></details>
          </div>
        </div>

        <!-- 15. Support Card -->
        <div class="col-span-4 bg-surface-card border border-outline-variant rounded-2xl p-6 shadow-sm flex flex-col gap-3">
          <div class="w-11 h-11 rounded-xl bg-gold-soft text-navy flex items-center justify-center">
            <span class="material-symbols-outlined text-[24px]" aria-hidden="true">help</span>
          </div>
          <h2 class="font-headline text-base font-bold text-navy">Not Sure Which Size to Choose?</h2>
          <p class="text-xs text-on-surface-variant">Share your measurements with our team and we will help you pick the right fit before dispatch.</p>
          <a href="support.php" class="min-h-[44px] rounded-lg bg-navy text-on-navy font-title text-xs font-bold flex items-center justify-center">Contact Support</a>
          <a href="https://wa.me/919999999999" target="_blank" rel="noopener noreferrer" class="min-h-[44px] rounded-lg bg-whatsapp text-on-whatsapp font-title text-xs font-bold flex items-center justify-center gap-1.5">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chat</span>
            <span>Chat on WhatsApp</span>
          </a>
          <a href="mailto:support@rrenterprises.in" class="min-h-[44px] rounded-lg border border-navy text-navy font-title text-xs font-bold flex items-center justify-center">Email Us</a>
        </div>
      </section>

    </main>

    <!-- 16. Product Detail Size Guide Modal (Desktop Centred Modal) -->
    <div id="pd-size-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-6" role="dialog" aria-modal="true" aria-labelledby="pd-modal-title">
      <div id="pd-modal-backdrop" class="fixed inset-0 bg-navy/60"></div>
      <div class="relative z-10 bg-surface-card border border-outline-variant rounded-2xl shadow-2xl max-w-2xl w-full p-6 flex flex-col gap-4">
        <div class="flex items-start justify-between gap-4 border-b border-outline-variant pb-4">
          <div class="flex items-center gap-3">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Indian Navy Commander Epaulettes" class="w-16 h-16 rounded-xl object-cover border border-outline-variant">
            <div>
              <span class="text-[11px] font-bold uppercase tracking-wider text-gold-dark">Product Size Guide</span>
              <h2 id="pd-modal-title" class="font-headline text-lg font-bold text-navy">Indian Navy Commander Gold Lace Epaulettes</h2>
              <p class="text-xs text-on-surface-variant">Select a size below to apply it to the product page.</p>
            </div>
          </div>
          <button type="button" id="close-pd-modal" aria-label="Close Size Guide Modal" class="w-10 h-10 rounded-full hover:bg-surface inline-flex items-center justify-center text-navy">
            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">close</span>
          </button>
        </div>

        <div class="overflow-x-auto border border-outline-variant rounded-xl">
          <table class="w-full text-left text-xs">
            <thead class="bg-navy text-on-navy">
              <tr>
                <th class="px-3 py-2.5 font-semibold">Size</th>
                <th class="px-3 py-2.5 font-semibold">Length</th>
                <th class="px-3 py-2.5 font-semibold">Width</th>
                <th class="px-3 py-2.5 font-semibold">Availability</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
              <tr class="bg-surface-card"><td class="px-3 py-2 font-bold text-navy">Standard (12.5 cm)</td><td class="px-3 py-2">12.5 cm</td><td class="px-3 py-2">5.5 cm</td><td class="px-3 py-2 text-rating-green font-semibold">In Stock</td></tr>
              <tr class="bg-surface/50"><td class="px-3 py-2 font-bold text-navy">Long (13.5 cm)</td><td class="px-3 py-2">13.5 cm</td><td class="px-3 py-2">5.5 cm</td><td class="px-3 py-2 text-rating-green font-semibold">In Stock</td></tr>
              <tr class="bg-surface-card text-on-surface-variant"><td class="px-3 py-2 font-semibold">Compact (11.5 cm)</td><td class="px-3 py-2">11.5 cm</td><td class="px-3 py-2">5.0 cm</td><td class="px-3 py-2">Out of Stock</td></tr>
            </tbody>
          </table>
        </div>

        <div class="bg-surface rounded-xl p-3 text-xs text-on-surface-variant">
          <strong class="text-navy">Measurement Instructions:</strong> Measure from the shoulder seam to the collar edge along the shoulder strap of your uniform shirt.
        </div>

        <div class="flex flex-col gap-2">
          <span class="text-xs font-bold text-navy">Available Sizes:</span>
          <div class="flex flex-wrap gap-2">
            <button type="button" data-msize="Standard (12.5 cm)" class="m-size-chip min-h-[40px] px-4 rounded-lg border-2 border-navy bg-navy text-on-navy text-xs font-bold">Standard (12.5 cm)</button>
            <button type="button" data-msize="Long (13.5 cm)" class="m-size-chip min-h-[40px] px-4 rounded-lg border border-outline-variant bg-surface-card text-navy text-xs font-semibold hover:border-navy">Long (13.5 cm)</button>
            <button type="button" disabled class="min-h-[40px] px-4 rounded-lg border border-outline-variant bg-surface text-on-surface-variant/60 text-xs font-semibold cursor-not-allowed line-through">Compact (11.5 cm)</button>
          </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-2 border-t border-outline-variant">
          <button type="button" id="cancel-pd-modal" class="min-h-[44px] px-5 rounded-lg border border-outline-variant text-navy text-xs font-bold">Close</button>
          <button type="button" id="confirm-pd-size" class="min-h-[44px] px-6 rounded-lg bg-gold text-on-gold font-title text-xs font-bold">Select Size</button>
        </div>
      </div>
    </div>

    <!-- Full Desktop Navy Footer -->
    <footer class="bg-navy text-on-navy mt-auto">
      <div class="max-w-7xl mx-auto px-6 py-12 grid grid-cols-12 gap-8">
        <div class="col-span-4 flex flex-col gap-3">
          <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-11 w-auto object-contain self-start rounded bg-surface-card p-1">
          <p class="text-xs text-on-navy/80">Uniform accessories for Indian Navy, Indian Army, and Merchant Navy personnel.</p>
          <p class="text-xs text-gold font-semibold">GSTIN: 07AAACR1234F1Z5</p>
        </div>
        <div class="col-span-2 flex flex-col gap-2 text-xs text-on-navy/80">
          <h3 class="font-headline text-sm font-bold text-gold uppercase">Company</h3>
          <a href="about.php" class="hover:text-gold">About Us</a>
          <a href="contact.php" class="hover:text-gold">Contact</a>
          <a href="support.php" class="hover:text-gold">Support</a>
          <a href="bulk-order.php" class="hover:text-gold">Bulk Enquiry</a>
        </div>
        <div class="col-span-2 flex flex-col gap-2 text-xs text-on-navy/80">
          <h3 class="font-headline text-sm font-bold text-gold uppercase">Quick Links</h3>
          <a href="size-guide.php" class="text-gold font-semibold">Size Guide</a>
          <a href="category.php?slug=indian-navy" class="hover:text-gold">Indian Navy Gear</a>
          <a href="category.php?slug=indian-army" class="hover:text-gold">Indian Army Gear</a>
          <a href="category.php?slug=merchant-navy" class="hover:text-gold">Merchant Navy Gear</a>
        </div>
        <div class="col-span-2 flex flex-col gap-2 text-xs text-on-navy/80">
          <h3 class="font-headline text-sm font-bold text-gold uppercase">Policies</h3>
          <a href="shipping-policy.php" class="hover:text-gold">Shipping Policy</a>
          <a href="return-policy.php" class="hover:text-gold">Return &amp; Exchange</a>
          <a href="privacy-policy.php" class="hover:text-gold">Privacy Policy</a>
        </div>
        <div class="col-span-2 flex flex-col gap-3">
          <h3 class="font-headline text-sm font-bold text-gold uppercase">Follow Us</h3>
          <div class="flex flex-wrap items-center gap-2">
            <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="w-10 h-10 rounded-lg bg-navy-light text-gold flex items-center justify-center"><svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M7.75 2h8.5A5.75 5.75 0 0 1 22 7.75v8.5A5.75 5.75 0 0 1 16.25 22h-8.5A5.75 5.75 0 0 1 2 16.25v-8.5A5.75 5.75 0 0 1 7.75 2Z"></path></svg></a>
            <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="w-10 h-10 rounded-lg bg-navy-light text-gold flex items-center justify-center"><svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M13.5 9H16V6h-2.5C11.57 6 10 7.57 10 9.5V11H8v3h2v7h3v-7h2.5l.5-3H13V9.5c0-.28.22-.5.5-.5Z"></path></svg></a>
            <a href="https://youtube.com" target="_blank" rel="noopener noreferrer" aria-label="YouTube" class="w-10 h-10 rounded-lg bg-navy-light text-gold flex items-center justify-center"><svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M21.58 7.19a2.75 2.75 0 0 0-1.94-1.94C17.93 4.8 12 4.8 12 4.8s-5.93 0-7.64.45a2.75 2.75 0 0 0-1.94 1.94A28.7 28.7 0 0 0 2 12a28.7 28.7 0 0 0 .42 4.81 2.75 2.75 0 0 0 1.94 1.94c1.71.45 7.64.45 7.64.45s5.93 0 7.64-.45a2.75 2.75 0 0 0 1.94-1.94A28.7 28.7 0 0 0 22 12a28.7 28.7 0 0 0-.42-4.81ZM10 15V9l5.2 3-5.2 3Z"></path></svg></a>
            <a href="https://t.me" target="_blank" rel="noopener noreferrer" aria-label="Telegram" class="w-10 h-10 rounded-lg bg-navy-light text-gold flex items-center justify-center"><svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M21.4 4.6 3.5 11.5c-1.2.5-1.2 1.2-.2 1.5l4.6 1.4 10.6-6.7c.5-.3 1-.1.6.2l-8.6 7.8-.3 4.6c.5 0 .7-.2 1-.5l2.3-2.2 4.8 3.5c.9.5 1.5.2 1.7-.8l3.1-14.6c.3-1.2-.5-1.8-1.7-1.1Z"></path></svg></a>
            <a href="https://x.com" target="_blank" rel="noopener noreferrer" aria-label="X" class="w-10 h-10 rounded-lg bg-navy-light text-gold flex items-center justify-center"><svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M18.24 3H21l-6.56 7.5L22 21h-5.95l-4.66-6.1L6.06 21H3.3l7.02-8.02L3 3h6.1l4.21 5.56L18.24 3Z"></path></svg></a>
          </div>
        </div>
      </div>
      <div class="border-t border-on-navy/10">
        <div class="max-w-7xl mx-auto px-6 py-4 flex flex-wrap items-center justify-between gap-4 text-xs">
          <div class="flex gap-2">
            <span class="px-2 py-0.5 rounded bg-navy-light">UPI</span>
            <span class="px-2 py-0.5 rounded bg-navy-light">Visa</span>
            <span class="px-2 py-0.5 rounded bg-navy-light">Mastercard</span>
            <span class="px-2 py-0.5 rounded bg-navy-light">RuPay</span>
            <span class="px-2 py-0.5 rounded bg-navy-light text-gold">COD</span>
          </div>
          <p class="text-on-navy/70">© 2026 RR Enterprises. All rights reserved.</p>
        </div>
      </div>
    </footer>
  </div>

  <script>
    (function () {
      // Unit conversion (cm / in / mm)
      const unitBtns = document.querySelectorAll('.unit-btn');
      function setUnit(u) {
        unitBtns.forEach((b) => {
          const act = b.dataset.unit === u;
          b.classList.toggle('bg-gold', act);
          b.classList.toggle('text-on-gold', act);
          b.classList.toggle('font-bold', act);
          b.classList.toggle('text-navy', !act);
        });
        document.querySelectorAll('.u-lbl').forEach((el) => { el.textContent = u; });
        document.querySelectorAll('[data-cm]').forEach((cell) => {
          const cm = parseFloat(cell.dataset.cm);
          if (u === 'cm') cell.textContent = cm.toFixed(1);
          else if (u === 'in') cell.textContent = (cm / 2.54).toFixed(2);
          else if (u === 'mm') cell.textContent = Math.round(cm * 10);
        });
      }
      unitBtns.forEach((b) => b.addEventListener('click', () => setUnit(b.dataset.unit)));

      // Service filter
      const svcChips = document.querySelectorAll('.svc-chip');
      svcChips.forEach((chip) => {
        chip.addEventListener('click', () => {
          const svc = chip.dataset.service;
          svcChips.forEach((c) => {
            const act = c === chip;
            c.classList.toggle('bg-navy', act);
            c.classList.toggle('text-on-navy', act);
            c.classList.toggle('bg-surface', !act);
            c.classList.toggle('text-navy', !act);
          });
          document.querySelectorAll('.svc-row').forEach((row) => {
            row.classList.toggle('hidden', svc !== 'all' && row.dataset.service !== svc);
          });
        });
      });

      // Category jump/highlight
      document.querySelectorAll('.cat-card, .side-cat-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
          const cat = btn.dataset.cat;
          document.querySelectorAll('.cat-card').forEach((c) => {
            const act = c.dataset.cat === cat;
            c.classList.toggle('border-2', act);
            c.classList.toggle('border-gold', act);
            c.classList.toggle('bg-gold-soft', act);
            c.classList.toggle('border-outline-variant', !act);
            c.classList.toggle('bg-surface-card', !act);
          });
          document.querySelectorAll('.side-cat-btn').forEach((s) => {
            const act = s.dataset.cat === cat;
            s.classList.toggle('bg-navy', act);
            s.classList.toggle('text-on-navy', act);
            s.classList.toggle('text-navy', !act);
          });
          const target = document.getElementById('panel-' + cat);
          if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
      });

      // Interactive Size Finder
      document.getElementById('finder-submit').addEventListener('click', () => {
        const val = parseFloat(document.getElementById('finder-val').value);
        const unit = document.getElementById('finder-unit').value;
        const badge = document.getElementById('finder-badge');
        const range = document.getElementById('finder-range');
        const variants = document.getElementById('finder-variants');
        const cm = unit === 'in' ? val * 2.54 : val;
        if (isNaN(cm) || cm <= 0) {
          badge.textContent = 'Invalid Measurement';
          range.textContent = 'Please enter a positive number.';
          variants.textContent = '';
        } else if (cm < 53 || cm > 63) {
          badge.textContent = 'No Matching Size';
          range.textContent = 'We could not determine a suitable size. Please contact our team for assistance.';
          variants.textContent = '';
        } else if (cm >= 56.5 && cm < 57.5) {
          badge.textContent = 'Between Two Sizes: 57 (S/M) & 58 (M)';
          range.textContent = 'Measured: ' + cm.toFixed(1) + ' cm — we recommend sizing up to 58 (M) for comfort.';
          variants.textContent = 'Matching variants: Indian Navy Officer Peak Cap, Merchant Navy White Peak Cap';
        } else {
          const sz = Math.round(cm);
          badge.textContent = 'Suggested Size: ' + sz + ' cm';
          range.textContent = 'Range: ' + (sz - 0.5).toFixed(1) + ' – ' + (sz + 0.5).toFixed(1) + ' cm';
          variants.textContent = 'Matching variants: Indian Navy Officer Peak Cap, Ceremonial Beret';
        }
      });

      // Page state switcher
      const ws = document.getElementById('size-charts-workspace');
      const stLoading = document.getElementById('state-loading');
      const stEmpty = document.getElementById('state-empty');
      const stError = document.getElementById('state-error');
      function setPageState(s) {
        document.querySelectorAll('.sg-state-btn').forEach((b) => {
          const act = b.dataset.pstate === s;
          b.classList.toggle('bg-navy', act);
          b.classList.toggle('text-on-navy', act);
          b.classList.toggle('bg-surface-card', !act);
          b.classList.toggle('text-navy', !act);
        });
        ws.classList.toggle('hidden', s !== 'normal');
        stLoading.classList.toggle('hidden', s !== 'loading');
        stEmpty.classList.toggle('hidden', s !== 'empty');
        stError.classList.toggle('hidden', s !== 'error');
      }
      document.querySelectorAll('.sg-state-btn').forEach((b) => b.addEventListener('click', () => setPageState(b.dataset.pstate)));
      document.querySelectorAll('.reset-state-btn').forEach((b) => b.addEventListener('click', () => setPageState('normal')));

      // Quick actions toast
      function showToast(msg) {
        const t = document.getElementById('action-toast');
        t.textContent = msg;
        t.classList.remove('hidden');
      }
      document.getElementById('btn-download-pdf').addEventListener('click', () => showToast('Preparing Size Guide PDF...'));
      document.getElementById('btn-print-chart').addEventListener('click', () => showToast('Print dialog ready.'));
      document.getElementById('btn-copy-link').addEventListener('click', () => showToast('Size Guide link copied.'));
      document.getElementById('btn-share-guide').addEventListener('click', () => showToast('Share link ready.'));

      // Product Detail Size Guide Modal
      const modal = document.getElementById('pd-size-modal');
      document.getElementById('open-pd-modal-btn').addEventListener('click', () => modal.classList.remove('hidden'));
      document.getElementById('close-pd-modal').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('cancel-pd-modal').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('pd-modal-backdrop').addEventListener('click', () => modal.classList.add('hidden'));
      document.getElementById('confirm-pd-size').addEventListener('click', () => {
        modal.classList.add('hidden');
        showToast('Size selected for product page.');
      });
      document.querySelectorAll('.m-size-chip').forEach((chip) => {
        chip.addEventListener('click', () => {
          document.querySelectorAll('.m-size-chip').forEach((c) => {
            const act = c === chip;
            c.classList.toggle('border-2', act);
            c.classList.toggle('border-navy', act);
            c.classList.toggle('bg-navy', act);
            c.classList.toggle('text-on-navy', act);
            c.classList.toggle('bg-surface-card', !act);
            c.classList.toggle('text-navy', !act);
          });
        });
      });
    })();
  </script>


</body></html>