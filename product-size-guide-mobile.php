<?php $pageTitle = 'Product Size Guide — RR Enterprises'; ?>
<?php include __DIR__ . '/includes/storefront/head-shared-8.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-24 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">

    <!-- Compact Mobile Header -->
    <?php include __DIR__ . '/includes/storefront/header-mobile-2.php'; ?>


    <!-- Mobile Navigation Drawer -->
    <div id="mobile-drawer" class="hidden fixed inset-0 z-50" role="dialog" aria-modal="true" aria-label="Site navigation">
      <div id="mobile-drawer-backdrop" class="fixed inset-0 bg-navy/60"></div>
      <nav class="relative w-72 max-w-[85vw] min-h-[884px] bg-surface-card text-navy p-4 flex flex-col justify-between shadow-xl overflow-y-auto" data-stitch-vh="min-h-[884px]===min-h-screen">
        <div class="flex flex-col gap-3">
          <div class="flex items-center justify-between border-b border-outline-variant pb-3">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-9 w-auto object-contain rounded">
            <button id="mobile-menu-close" type="button" aria-label="Close navigation menu" class="w-11 h-11 inline-flex items-center justify-center rounded-full hover:bg-surface">
              <span class="material-symbols-outlined text-[22px]" aria-hidden="true">close</span>
            </button>
          </div>
          <ul class="flex flex-col gap-1">
            <li><a href="shop.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Shop All</a></li>
            <li><a href="categories.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">All Categories</a></li>
            <li><a href="size-guide.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold font-title text-[14px] font-bold">Size Guide</a></li>
            <li><a href="bulk-order.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Bulk Orders</a></li>
            <li><a href="support.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Customer Support</a></li>
            <li><a href="contact.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Contact Us</a></li>
          </ul>
        </div>
      </nav>
    </div>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col gap-4 pt-3">

      <!-- 1. Breadcrumb + Back to Product + Sheet Trigger -->
      <section class="px-3 flex flex-col gap-2">
        <div class="flex items-center justify-between gap-2">
          <nav aria-label="Breadcrumb" class="flex items-center gap-1 text-[11px] text-on-surface-variant">
            <a href="index.php" class="hover:text-navy">Home</a>
            <span class="material-symbols-outlined text-[13px]" aria-hidden="true">chevron_right</span>
            <span class="text-navy font-semibold" aria-current="page">Size Guide</span>
          </nav>
          <a href="product.php" class="inline-flex items-center gap-1 text-[11px] font-semibold text-navy">
            <span class="material-symbols-outlined text-[14px]" aria-hidden="true">arrow_back</span>
            <span>Back to Product</span>
          </a>
        </div>

        <div class="flex flex-wrap items-center gap-1.5 text-[11px]">
          <button type="button" data-pstate="normal" class="msg-state-btn min-h-8 px-2.5 rounded-full bg-navy text-on-navy font-semibold">Guide</button>
          <button type="button" data-pstate="loading" class="msg-state-btn min-h-8 px-2.5 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold">Loading</button>
          <button type="button" data-pstate="empty" class="msg-state-btn min-h-8 px-2.5 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold">No Chart</button>
          <button type="button" data-pstate="error" class="msg-state-btn min-h-8 px-2.5 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold">Errors</button>
          <button type="button" id="m-open-sheet-btn" class="ml-auto min-h-8 px-3 rounded-full bg-gold text-on-gold font-bold inline-flex items-center gap-1">
            <span class="material-symbols-outlined text-[14px]" aria-hidden="true">bottom_sheets</span>
            <span>Product Sheet</span>
          </button>
        </div>
      </section>

      <!-- 2. Compact Hero -->
      <section class="px-3">
        <div class="bg-navy text-on-navy rounded-xl p-4 border border-gold/30 flex flex-col gap-2">
          <div class="flex items-center justify-between">
            <span class="text-[10px] font-bold tracking-wider uppercase text-gold">PRODUCT MEASUREMENT GUIDE</span>
            <span class="material-symbols-outlined text-gold text-[22px]" aria-hidden="true">straighten</span>
          </div>
          <h1 class="font-headline text-[20px] font-bold leading-snug">Find Your Perfect Fit</h1>
          <p class="text-[12px] text-on-navy/85 leading-relaxed">Explore product measurements and size charts to select the right uniform accessories.</p>
          <a href="#m-charts" class="min-h-[44px] rounded-lg bg-gold text-on-gold font-title text-xs font-bold flex items-center justify-center mt-1">Explore Size Charts</a>
        </div>
      </section>

      <!-- 3. Category Selector (Compact 3-Column Tiles) -->
      <section class="px-3">
        <div class="grid grid-cols-3 gap-2">
          <button type="button" data-cat="epaulettes" class="m-cat-tile rounded-xl p-2.5 border-2 border-gold bg-gold-soft text-left flex flex-col gap-1">
            <span class="material-symbols-outlined text-navy text-[20px]" aria-hidden="true">military_tech</span>
            <span class="font-title text-[11px] font-bold text-navy leading-snug">Epaulettes</span>
          </button>
          <button type="button" data-cat="caps" class="m-cat-tile rounded-xl p-2.5 border border-outline-variant bg-surface-card text-left flex flex-col gap-1">
            <span class="material-symbols-outlined text-navy text-[20px]" aria-hidden="true">account_circle</span>
            <span class="font-title text-[11px] font-bold text-navy leading-snug">Officer Caps</span>
          </button>
          <button type="button" data-cat="belts" class="m-cat-tile rounded-xl p-2.5 border border-outline-variant bg-surface-card text-left flex flex-col gap-1">
            <span class="material-symbols-outlined text-navy text-[20px]" aria-hidden="true">horizontal_rule</span>
            <span class="font-title text-[11px] font-bold text-navy leading-snug">Belts</span>
          </button>
          <button type="button" data-cat="shoes" class="m-cat-tile rounded-xl p-2.5 border border-outline-variant bg-surface-card text-left flex flex-col gap-1">
            <span class="material-symbols-outlined text-navy text-[20px]" aria-hidden="true">steps</span>
            <span class="font-title text-[11px] font-bold text-navy leading-snug">Shoes</span>
          </button>
          <button type="button" data-cat="badges" class="m-cat-tile rounded-xl p-2.5 border border-outline-variant bg-surface-card text-left flex flex-col gap-1">
            <span class="material-symbols-outlined text-navy text-[20px]" aria-hidden="true">workspace_premium</span>
            <span class="font-title text-[11px] font-bold text-navy leading-snug">Rank Badges</span>
          </button>
          <button type="button" data-cat="other" class="m-cat-tile rounded-xl p-2.5 border border-outline-variant bg-surface-card text-left flex flex-col gap-1">
            <span class="material-symbols-outlined text-navy text-[20px]" aria-hidden="true">category</span>
            <span class="font-title text-[11px] font-bold text-navy leading-snug">Other</span>
          </button>
        </div>
      </section>

      <!-- 4. Service Filter Chips & Unit Selector -->
      <section class="px-3 flex flex-col gap-2">
        <div class="flex items-center gap-1.5 overflow-x-auto pb-1">
          <button type="button" data-service="all" class="m-svc-chip shrink-0 min-h-9 px-3 rounded-full bg-navy text-on-navy text-[11px] font-semibold">All Services</button>
          <button type="button" data-service="Indian Navy" class="m-svc-chip shrink-0 min-h-9 px-3 rounded-full bg-surface-card border border-outline-variant text-navy text-[11px] font-semibold">Indian Navy</button>
          <button type="button" data-service="Indian Army" class="m-svc-chip shrink-0 min-h-9 px-3 rounded-full bg-surface-card border border-outline-variant text-navy text-[11px] font-semibold">Indian Army</button>
          <button type="button" data-service="Merchant Navy" class="m-svc-chip shrink-0 min-h-9 px-3 rounded-full bg-surface-card border border-outline-variant text-navy text-[11px] font-semibold">Merchant Navy</button>
        </div>

        <div class="bg-surface-card border border-outline-variant rounded-xl p-2.5 flex items-center justify-between">
          <span class="text-xs font-bold text-navy">Measurement Unit</span>
          <div class="inline-flex rounded-lg bg-surface p-0.5 border border-outline-variant">
            <button type="button" data-unit="cm" class="m-unit-btn min-h-8 px-3 rounded-md bg-gold text-on-gold text-xs font-bold">cm</button>
            <button type="button" data-unit="in" class="m-unit-btn min-h-8 px-3 rounded-md text-navy text-xs font-semibold">in</button>
            <button type="button" data-unit="mm" class="m-unit-btn min-h-8 px-3 rounded-md text-navy text-xs font-semibold">mm</button>
          </div>
        </div>
      </section>

      <!-- State Overlays (Mobile) -->
      <section id="m-state-loading" class="hidden px-3">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3 animate-pulse">
          <div class="h-5 w-40 bg-outline-variant rounded"></div>
          <div class="h-28 bg-surface rounded-lg"></div>
          <div class="h-10 bg-surface rounded-lg"></div>
        </div>
      </section>

      <section id="m-state-empty" class="hidden px-3">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-6 text-center flex flex-col items-center gap-2">
          <span class="material-symbols-outlined text-on-surface-variant text-[32px]" aria-hidden="true">inventory_2</span>
          <h2 class="font-headline text-sm font-bold text-navy">No Size Chart Available</h2>
          <p class="text-xs text-on-surface-variant">Contact our team for exact product measurements.</p>
          <button type="button" class="m-reset-btn min-h-[44px] px-4 rounded-lg bg-gold text-on-gold text-xs font-bold mt-1">Return to Guide</button>
        </div>
      </section>

      <section id="m-state-error" class="hidden px-3">
        <div class="bg-surface-card border border-error/40 rounded-xl p-4 flex flex-col gap-2 text-xs">
          <div class="flex items-center justify-between text-error font-bold">
            <span>Size Guide Error States</span>
            <button type="button" class="m-reset-btn underline text-navy">Retry</button>
          </div>
          <p class="text-on-surface-variant">• Product not selected / Invalid measurement / No matching size / PDF failed / Network error.</p>
        </div>
      </section>

      <!-- Main Mobile Workspace -->
      <div id="m-charts" class="flex flex-col gap-4">

        <!-- 10. Interactive Size Finder -->
        <section class="px-3">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3">
            <div>
              <span class="text-[10px] font-bold uppercase tracking-wider text-gold-dark">Interactive Fit Tool</span>
              <h2 class="font-headline text-base font-bold text-navy">Size Finder</h2>
            </div>
            <div class="grid grid-cols-2 gap-2 text-xs">
              <select id="m-finder-cat" aria-label="Category" class="min-h-[48px] rounded-lg border border-outline-variant px-2.5 text-navy bg-surface-card">
                <option value="caps">Officer Caps</option>
                <option value="belts">Uniform Belts</option>
                <option value="shoes">Uniform Shoes</option>
              </select>
              <select id="m-finder-unit" aria-label="Unit" class="min-h-[48px] rounded-lg border border-outline-variant px-2.5 text-navy bg-surface-card">
                <option value="cm">cm</option>
                <option value="in">in</option>
              </select>
            </div>
            <div class="flex gap-2">
              <input id="m-finder-val" type="number" step="0.1" value="58" aria-label="Measurement" placeholder="Enter value (e.g. 58)" class="m-kb-input flex-1 min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
              <button type="button" id="m-finder-btn" class="min-h-[48px] px-4 rounded-lg bg-gold text-on-gold font-title text-xs font-bold shrink-0">Find Size</button>
            </div>
            <div id="m-finder-out" class="rounded-lg bg-gold-soft/60 border border-gold/40 p-3 text-xs flex flex-col gap-1">
              <span class="font-bold text-navy" id="m-finder-badge">Suggested Size: 58 cm (M)</span>
              <span class="text-on-surface-variant" id="m-finder-msg">Matching variants: Indian Navy &amp; Merchant Navy Peak Caps</span>
            </div>
          </div>
        </section>

        <!-- 5. Epaulettes Diagram & Scrollable Chart -->
        <section id="m-panel-epaulettes" class="px-3">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3">
            <h2 class="font-headline text-base font-bold text-navy">Epaulettes Size Guide</h2>
            <div class="bg-surface rounded-lg p-3 border border-outline-variant flex flex-col items-center gap-2">
              <svg viewBox="0 0 360 150" class="w-full max-w-[280px]" aria-label="Epaulette measurement diagram">
                <polygon points="40,45 270,32 315,75 270,118 40,105" fill="#0B1F3A" stroke="#C9A227" stroke-width="2.5"></polygon>
                <rect x="85" y="42" width="12" height="66" fill="#C9A227"></rect>
                <rect x="105" y="41" width="12" height="68" fill="#C9A227"></rect>
                <circle cx="282" cy="75" r="9" fill="#C9A227" stroke="#FFFFFF" stroke-width="1.5"></circle>
                <text x="177" y="18" text-anchor="middle" font-size="11" font-weight="700" fill="#0B1F3A">Overall Length &amp; Shoulder Width</text>
              </svg>
            </div>
            <div class="overflow-x-auto border border-outline-variant rounded-lg">
              <table class="w-full min-w-[460px] text-left text-xs">
                <thead class="bg-navy text-on-navy">
                  <tr>
                    <th class="px-3 py-2.5 font-semibold">Variant</th>
                    <th class="px-3 py-2.5 font-semibold">Service</th>
                    <th class="px-3 py-2.5 font-semibold">Length (<span class="m-u-lbl">cm</span>)</th>
                    <th class="px-3 py-2.5 font-semibold">Width (<span class="m-u-lbl">cm</span>)</th>
                    <th class="px-3 py-2.5 font-semibold">Backing</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                  <tr data-service="Indian Navy" class="m-svc-row"><td class="px-3 py-2.5 font-semibold text-navy">Gold Lace Board</td><td class="px-3 py-2.5">Indian Navy</td><td class="px-3 py-2.5 tabular-nums" data-cm="12.5">12.5</td><td class="px-3 py-2.5 tabular-nums" data-cm="5.5">5.5</td><td class="px-3 py-2.5">Rigid Felt</td></tr>
                  <tr data-service="Merchant Navy" class="m-svc-row bg-surface/50"><td class="px-3 py-2.5 font-semibold text-navy">Captain 4-Stripe</td><td class="px-3 py-2.5">Merchant Navy</td><td class="px-3 py-2.5 tabular-nums" data-cm="13.0">13.0</td><td class="px-3 py-2.5 tabular-nums" data-cm="5.5">5.5</td><td class="px-3 py-2.5">Hardened Board</td></tr>
                </tbody>
              </table>
            </div>
          </div>
        </section>

        <!-- 6. Officer Caps & 7. Uniform Belts & 8. Shoes (Scrollable Tables) -->
        <section id="m-panel-caps" class="px-3">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3">
            <h2 class="font-headline text-base font-bold text-navy">Officer Caps (4-Step Guide)</h2>
            <p class="text-xs text-on-surface-variant">Wrap a flexible tape 1 cm above eyebrows and ears. Keep level and round up between sizes.</p>
            <div class="overflow-x-auto border border-outline-variant rounded-lg">
              <table class="w-full min-w-[400px] text-left text-xs">
                <thead class="bg-navy text-on-navy">
                  <tr>
                    <th class="px-3 py-2.5">Size</th>
                    <th class="px-3 py-2.5">Head (<span class="m-u-lbl">cm</span>)</th>
                    <th class="px-3 py-2.5">Inches</th>
                    <th class="px-3 py-2.5">Variants</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                  <tr><td class="px-3 py-2 font-bold text-navy">57 (S/M)</td><td class="px-3 py-2 tabular-nums" data-cm="57.0">57.0</td><td class="px-3 py-2">22.4 in</td><td class="px-3 py-2">Peak Cap, Beret</td></tr>
                  <tr class="bg-surface/50"><td class="px-3 py-2 font-bold text-navy">58 (M)</td><td class="px-3 py-2 tabular-nums" data-cm="58.0">58.0</td><td class="px-3 py-2">22.8 in</td><td class="px-3 py-2">All Officer Caps</td></tr>
                </tbody>
              </table>
            </div>
          </div>
        </section>

        <section id="m-panel-belts" class="px-3">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3">
            <h2 class="font-headline text-base font-bold text-navy">Uniform Belts</h2>
            <p class="text-xs text-on-surface-variant">Wearable waist size is measured to the centre hole, distinct from total belt length.</p>
            <div class="overflow-x-auto border border-outline-variant rounded-lg">
              <table class="w-full min-w-[440px] text-left text-xs">
                <thead class="bg-navy text-on-navy">
                  <tr>
                    <th class="px-3 py-2.5">Size</th>
                    <th class="px-3 py-2.5">Waist Range</th>
                    <th class="px-3 py-2.5">Total Length (<span class="m-u-lbl">cm</span>)</th>
                    <th class="px-3 py-2.5">Width (<span class="m-u-lbl">cm</span>)</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                  <tr><td class="px-3 py-2 font-bold text-navy">M (32–34)</td><td class="px-3 py-2">81–86 cm</td><td class="px-3 py-2 tabular-nums" data-cm="105.0">105.0</td><td class="px-3 py-2 tabular-nums" data-cm="3.8">3.8</td></tr>
                </tbody>
              </table>
            </div>
          </div>
        </section>

        <section id="m-panel-shoes" class="px-3">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3">
            <h2 class="font-headline text-base font-bold text-navy">Uniform Shoes (UK / India / EU / US)</h2>
            <div class="overflow-x-auto border border-outline-variant rounded-lg">
              <table class="w-full min-w-[420px] text-left text-xs">
                <thead class="bg-navy text-on-navy">
                  <tr><th class="px-3 py-2">UK</th><th class="px-3 py-2">India</th><th class="px-3 py-2">EU</th><th class="px-3 py-2">US</th><th class="px-3 py-2">Foot (<span class="m-u-lbl">cm</span>)</th></tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                  <tr><td class="px-3 py-2 font-bold text-navy">8</td><td class="px-3 py-2">8</td><td class="px-3 py-2">42</td><td class="px-3 py-2">9</td><td class="px-3 py-2 tabular-nums" data-cm="26.6">26.6</td></tr>
                  <tr class="bg-surface/50"><td class="px-3 py-2 font-bold text-navy">9</td><td class="px-3 py-2">9</td><td class="px-3 py-2">43</td><td class="px-3 py-2">10</td><td class="px-3 py-2 tabular-nums" data-cm="27.5">27.5</td></tr>
                </tbody>
              </table>
            </div>
          </div>
        </section>

        <!-- 11. Tips + 12. Custom Banner + 13. Actions + 14. FAQ + 15. Support -->
        <section class="px-3">
          <div class="bg-navy text-on-navy rounded-xl p-4 border border-gold/40 flex flex-col gap-2">
            <h2 class="font-headline text-base font-bold text-gold">Need a Custom Size or Rank?</h2>
            <p class="text-xs text-on-navy/85">Request tailored dimensions, custom rank embroidery, or academy bulk sizing.</p>
            <div class="grid grid-cols-2 gap-2 mt-1">
              <a href="bulk-order.php" class="min-h-[44px] rounded-lg bg-gold text-on-gold font-title text-xs font-bold flex items-center justify-center">Request Custom</a>
              <a href="support.php" class="min-h-[44px] rounded-lg border border-gold text-gold font-title text-xs font-bold flex items-center justify-center">Contact Support</a>
            </div>
          </div>
        </section>

        <section class="px-3">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2 text-xs">
            <div class="flex items-center justify-between">
              <h2 class="font-headline text-sm font-bold text-navy">Size &amp; Fit FAQs</h2>
              <a href="return-policy.php" class="font-bold text-navy underline">Return Policy</a>
            </div>
            <details open class="py-1.5 border-b border-outline-variant"><summary class="font-bold text-navy">How do I measure for an Officer Peak Cap?</summary><p class="text-on-surface-variant mt-1">Wrap tape 1 cm above eyebrows and ears.</p></details>
            <details class="py-1.5"><summary class="font-bold text-navy">What if I am between two sizes?</summary><p class="text-on-surface-variant mt-1">Round up to the larger size for comfort.</p></details>
          </div>
        </section>
      </div>
    </main>

    <!-- 16. Product Detail Size Guide Bottom Sheet (Mobile) -->
    <div id="m-size-sheet" class="hidden fixed inset-0 z-50 flex items-end justify-center" role="dialog" aria-modal="true" aria-labelledby="m-sheet-title">
      <div id="m-sheet-backdrop" class="fixed inset-0 bg-navy/60"></div>
      <div class="relative z-10 w-full bg-surface-card rounded-t-2xl border-t border-outline-variant p-4 flex flex-col gap-3 max-h-[751px] overflow-y-auto shadow-2xl" data-stitch-vh="max-h-[751px]===max-h-[85vh]">
        <div class="w-10 h-1 rounded-full bg-outline-variant mx-auto"></div>
        <div class="flex items-center justify-between gap-3 border-b border-outline-variant pb-3">
          <div class="flex items-center gap-2.5">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Indian Navy Commander Epaulettes" class="w-12 h-12 rounded-lg object-cover border border-outline-variant">
            <div>
              <span class="text-[10px] font-bold uppercase text-gold-dark">Product Size Guide</span>
              <h2 id="m-sheet-title" class="font-headline text-sm font-bold text-navy">Commander Gold Lace Epaulettes</h2>
            </div>
          </div>
          <button type="button" id="m-sheet-close" aria-label="Close Size Guide Sheet" class="w-10 h-10 rounded-full hover:bg-surface inline-flex items-center justify-center text-navy">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
          </button>
        </div>

        <div class="overflow-x-auto border border-outline-variant rounded-lg">
          <table class="w-full text-left text-xs">
            <thead class="bg-navy text-on-navy">
              <tr><th class="px-3 py-2">Size</th><th class="px-3 py-2">Length</th><th class="px-3 py-2">Width</th><th class="px-3 py-2">Status</th></tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
              <tr><td class="px-3 py-2 font-bold text-navy">Standard</td><td class="px-3 py-2">12.5 cm</td><td class="px-3 py-2">5.5 cm</td><td class="px-3 py-2 text-rating-green font-semibold">In Stock</td></tr>
              <tr><td class="px-3 py-2 font-bold text-navy">Long</td><td class="px-3 py-2">13.5 cm</td><td class="px-3 py-2">5.5 cm</td><td class="px-3 py-2 text-rating-green font-semibold">In Stock</td></tr>
            </tbody>
          </table>
        </div>

        <div class="flex flex-wrap gap-2">
          <button type="button" class="m-sheet-size min-h-[44px] px-4 rounded-lg border-2 border-navy bg-navy text-on-navy text-xs font-bold">Standard (12.5 cm)</button>
          <button type="button" class="m-sheet-size min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy text-xs font-semibold">Long (13.5 cm)</button>
          <button type="button" disabled class="min-h-[44px] px-4 rounded-lg border border-outline-variant bg-surface text-on-surface-variant/60 text-xs line-through">Compact</button>
        </div>

        <div class="grid grid-cols-2 gap-2 pt-2">
          <button type="button" id="m-sheet-cancel" class="min-h-[48px] rounded-lg border border-outline-variant text-navy text-xs font-bold">Close</button>
          <button type="button" id="m-sheet-select" class="min-h-[48px] rounded-lg bg-gold text-on-gold font-title text-xs font-bold">Select Size</button>
        </div>
      </div>
    </div>

    <!-- Full Mobile Navy Footer -->
    <footer class="bg-navy text-on-navy px-4 pt-8 pb-6 flex flex-col gap-6 mt-auto">
      <div class="flex flex-col gap-2">
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-10 w-auto object-contain self-start rounded bg-surface-card p-1">
        <p class="text-[12px] text-on-navy/80 leading-relaxed">Uniform accessories for Indian Navy, Indian Army, and Merchant Navy personnel.</p>
      </div>
      <div class="grid grid-cols-2 gap-4">
        <div class="flex flex-col gap-2">
          <h3 class="font-headline text-[12px] font-bold text-gold uppercase tracking-wider">Company</h3>
          <a href="about.php" class="text-[12px] text-on-navy/85">About Us</a>
          <a href="contact.php" class="text-[12px] text-on-navy/85">Contact</a>
          <a href="support.php" class="text-[12px] text-on-navy/85">Support</a>
          <a href="bulk-order.php" class="text-[12px] text-on-navy/85">Bulk Enquiry</a>
        </div>
        <div class="flex flex-col gap-2">
          <h3 class="font-headline text-[12px] font-bold text-gold uppercase tracking-wider">Quick Links</h3>
          <a href="size-guide.php" class="text-[12px] text-gold font-semibold">Size Guide</a>
          <a href="shipping-policy.php" class="text-[12px] text-on-navy/85">Shipping Policy</a>
          <a href="return-policy.php" class="text-[12px] text-on-navy/85">Return &amp; Exchange</a>
          <a href="privacy-policy.php" class="text-[12px] text-on-navy/85">Privacy Policy</a>
        </div>
      </div>
      <div class="border-t border-on-navy/15 pt-4 flex flex-col gap-3">
        <div class="flex items-center justify-between flex-wrap gap-2">
          <span class="font-label text-[11px] font-semibold text-gold">GSTIN: 07AAACR1234F1Z5</span>
          <a href="tel:+919999999999" class="font-label text-[11px] text-gold">+91 99999 99999</a>
        </div>
        <div class="flex items-center gap-1.5 flex-wrap">
          <span class="px-2 py-1 rounded bg-surface-card text-navy font-label text-[10px] font-bold">UPI</span>
          <span class="px-2 py-1 rounded bg-surface-card text-navy font-label text-[10px] font-bold">Visa</span>
          <span class="px-2 py-1 rounded bg-surface-card text-navy font-label text-[10px] font-bold">Mastercard</span>
          <span class="px-2 py-1 rounded bg-surface-card text-navy font-label text-[10px] font-bold">RuPay</span>
          <span class="px-2 py-1 rounded bg-gold text-on-gold font-label text-[10px] font-bold">COD</span>
        </div>
        <span class="font-label text-[11px] text-on-navy/70">© 2026 RR Enterprises. All rights reserved.</span>
      </div>
    </footer>

    <!-- Fixed 5-Tab Mobile Bottom Navigation (Hidden when keyboard/drawer/sheet open) -->
    <nav id="m-bottom-nav" aria-label="Primary Mobile Navigation" style="padding-bottom: env(safe-area-inset-bottom, 0px);" class="fixed bottom-0 inset-x-0 z-40 bg-navy text-on-navy border-t border-gold/40 shadow-lg">
      <div class="grid grid-cols-5">
        <a href="index.php" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy hover:text-gold">
          <span class="material-symbols-outlined text-[22px]" aria-hidden="true">home</span>
          <span class="font-label text-[11px] font-medium">Home</span>
        </a>
        <a href="categories.php" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy hover:text-gold">
          <span class="material-symbols-outlined text-[22px]" aria-hidden="true">storefront</span>
          <span class="font-label text-[11px] font-medium">Shop</span>
        </a>
        <button id="m-bottom-search" type="button" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy hover:text-gold">
          <span class="material-symbols-outlined text-[22px]" aria-hidden="true">search</span>
          <span class="font-label text-[11px] font-medium">Search</span>
        </button>
        <a href="cart.php" class="relative flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy hover:text-gold">
          <span class="material-symbols-outlined text-[22px]" aria-hidden="true">shopping_cart</span>
          <span class="absolute top-1.5 right-4 min-w-4 h-4 px-1 rounded-full bg-gold text-on-gold font-label text-[10px] font-bold flex items-center justify-center tabular-nums">2</span>
          <span class="font-label text-[11px] font-medium">Cart</span>
        </a>
        <a href="account.php" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy hover:text-gold">
          <span class="material-symbols-outlined text-[22px]" aria-hidden="true">person</span>
          <span class="font-label text-[11px] font-medium">Account</span>
        </a>
      </div>
    </nav>
  </div>

  <script>
    (function () {
      const bottomNav = document.getElementById('m-bottom-nav');
      const drawer = document.getElementById('mobile-drawer');
      const sheet = document.getElementById('m-size-sheet');
      const searchInput = document.getElementById('m-search-input');

      function syncBottomNav() {
        const kbOpen = document.activeElement && document.activeElement.classList.contains('m-kb-input');
        const drawerOpen = !drawer.classList.contains('hidden');
        const sheetOpen = !sheet.classList.contains('hidden');
        bottomNav.classList.toggle('hidden', kbOpen || drawerOpen || sheetOpen);
      }

      document.getElementById('mobile-menu-open').addEventListener('click', () => { drawer.classList.remove('hidden'); syncBottomNav(); });
      document.getElementById('mobile-menu-close').addEventListener('click', () => { drawer.classList.add('hidden'); syncBottomNav(); });
      document.getElementById('mobile-drawer-backdrop').addEventListener('click', () => { drawer.classList.add('hidden'); syncBottomNav(); });
      document.getElementById('m-bottom-search').addEventListener('click', () => { searchInput.focus(); syncBottomNav(); });

      document.getElementById('m-open-sheet-btn').addEventListener('click', () => { sheet.classList.remove('hidden'); syncBottomNav(); });
      document.getElementById('m-sheet-close').addEventListener('click', () => { sheet.classList.add('hidden'); syncBottomNav(); });
      document.getElementById('m-sheet-cancel').addEventListener('click', () => { sheet.classList.add('hidden'); syncBottomNav(); });
      document.getElementById('m-sheet-backdrop').addEventListener('click', () => { sheet.classList.add('hidden'); syncBottomNav(); });
      document.getElementById('m-sheet-select').addEventListener('click', () => { sheet.classList.add('hidden'); syncBottomNav(); });

      document.querySelectorAll('.m-kb-input').forEach((el) => {
        el.addEventListener('focus', syncBottomNav);
        el.addEventListener('blur', syncBottomNav);
      });

      // Unit switching
      document.querySelectorAll('.m-unit-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
          const u = btn.dataset.unit;
          document.querySelectorAll('.m-unit-btn').forEach((b) => {
            const act = b === btn;
            b.classList.toggle('bg-gold', act);
            b.classList.toggle('text-on-gold', act);
            b.classList.toggle('font-bold', act);
            b.classList.toggle('text-navy', !act);
          });
          document.querySelectorAll('.m-u-lbl').forEach((el) => { el.textContent = u; });
          document.querySelectorAll('[data-cm]').forEach((cell) => {
            const cm = parseFloat(cell.dataset.cm);
            if (u === 'cm') cell.textContent = cm.toFixed(1);
            else if (u === 'in') cell.textContent = (cm / 2.54).toFixed(2);
            else if (u === 'mm') cell.textContent = Math.round(cm * 10);
          });
        });
      });

      // Mobile state switcher
      const mCharts = document.getElementById('m-charts');
      const mLoad = document.getElementById('m-state-loading');
      const mEmpty = document.getElementById('m-state-empty');
      const mErr = document.getElementById('m-state-error');
      function setMState(s) {
        document.querySelectorAll('.msg-state-btn').forEach((b) => {
          const act = b.dataset.pstate === s;
          b.classList.toggle('bg-navy', act);
          b.classList.toggle('text-on-navy', act);
          b.classList.toggle('bg-surface-card', !act);
          b.classList.toggle('text-navy', !act);
        });
        mCharts.classList.toggle('hidden', s !== 'normal');
        mLoad.classList.toggle('hidden', s !== 'loading');
        mEmpty.classList.toggle('hidden', s !== 'empty');
        mErr.classList.toggle('hidden', s !== 'error');
      }
      document.querySelectorAll('.msg-state-btn').forEach((b) => b.addEventListener('click', () => setMState(b.dataset.pstate)));
      document.querySelectorAll('.m-reset-btn').forEach((b) => b.addEventListener('click', () => setMState('normal')));
    })();
  </script>


</body></html>