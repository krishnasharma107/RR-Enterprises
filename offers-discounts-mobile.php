<?php $pageTitle = 'Offers and Discounts — RR Enterprises'; ?>
<?php include __DIR__ . '/includes/storefront/head-shared-1.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-24 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">

    <!-- Compact Mobile Header -->
    <?php include __DIR__ . '/includes/storefront/header-mobile-1.php'; ?>


    <!-- Mobile Drawer (Includes "Offers" highlighted) -->
    <div id="mobile-drawer" class="hidden fixed inset-0 z-50" role="dialog" aria-modal="true" aria-label="Site navigation">
      <div id="mobile-drawer-backdrop" class="fixed inset-0 bg-navy/60"></div>
      <nav class="relative w-72 max-w-[85vw] min-h-[884px] bg-surface-card text-navy p-4 flex flex-col justify-between shadow-xl" data-stitch-vh="min-h-[884px]===min-h-screen">
        <div class="flex flex-col gap-4">
          <div class="flex items-center justify-between border-b border-outline-variant pb-3">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-9 w-auto object-contain rounded">
            <button id="mobile-menu-close" type="button" aria-label="Close navigation menu" class="w-11 h-11 inline-flex items-center justify-center rounded-full hover:bg-surface">
              <span class="material-symbols-outlined text-[22px]" aria-hidden="true">close</span>
            </button>
          </div>
          <ul class="flex flex-col gap-1.5">
            <li><a href="index.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Home</a></li>
            <li><a href="categories.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">All Categories</a></li>
            <li><a href="offers.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold font-title text-[14px] font-bold">Offers</a></li>
            <li><a href="track_order.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Track Order</a></li>
            <li><a href="contact.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Bulk Orders</a></li>
          </ul>
        </div>
      </nav>
    </div>

    <main id="m-offers-app" data-offers-endpoint="api/offers.php" class="flex-1 flex flex-col gap-4">

      <!-- Breadcrumb & State Pills -->
      <section class="bg-surface-card border-b border-outline-variant px-3 py-2.5 flex flex-col gap-2">
        <nav aria-label="Breadcrumb" class="text-[11px] text-on-surface-variant">
          <a href="index.php">Home</a> &gt; <strong class="text-navy">Offers and Discounts</strong>
        </nav>
        <div class="flex items-center gap-1.5 overflow-x-auto pb-0.5">
          <button type="button" data-mostate="active" class="mo-state-btn shrink-0 px-2.5 py-1 rounded-lg bg-navy text-on-navy text-[11px] font-semibold">Active</button>
          <button type="button" data-mostate="loading" class="mo-state-btn shrink-0 px-2.5 py-1 rounded-lg bg-surface border border-outline-variant text-navy text-[11px] font-semibold">Skeletons</button>
          <button type="button" data-mostate="empty" class="mo-state-btn shrink-0 px-2.5 py-1 rounded-lg bg-surface border border-outline-variant text-navy text-[11px] font-semibold">No Offers</button>
          <button type="button" data-mostate="error" class="mo-state-btn shrink-0 px-2.5 py-1 rounded-lg bg-surface border border-outline-variant text-navy text-[11px] font-semibold">Error</button>
        </div>
      </section>

      <!-- Mobile Error / Empty States -->
      <section id="mo-error" class="hidden px-3" role="alert">
        <div class="bg-surface-card border border-error rounded-xl p-4 flex items-center justify-between gap-2">
          <p class="text-xs font-semibold text-error">Unable to load offers. Check connection.</p>
          <button type="button" class="min-h-[40px] px-3 rounded-lg bg-gold text-on-gold text-xs font-bold">Retry</button>
        </div>
      </section>

      <section id="mo-empty" class="hidden px-3">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-6 text-center flex flex-col items-center gap-2.5">
          <span class="material-symbols-outlined text-navy text-[30px]" aria-hidden="true">local_offer</span>
          <h2 class="font-headline text-base font-bold text-navy">No Active Offers Right Now</h2>
          <p class="text-xs text-on-surface-variant">Explore our latest collection of premium uniform accessories.</p>
          <div class="flex gap-2 pt-1">
            <a href="categories.php" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold text-xs font-bold inline-flex items-center">Browse Products</a>
            <a href="shop.php?sort=newest" class="min-h-[44px] px-4 rounded-lg border border-navy text-navy text-xs font-bold inline-flex items-center">New Arrivals</a>
          </div>
        </div>
      </section>

      <section id="mo-skeleton" class="hidden px-3 grid grid-cols-3 gap-2">
        <div class="bg-surface-card border border-outline-variant rounded-lg p-2 h-32 animate-pulse"><div class="aspect-square bg-surface rounded"></div></div>
        <div class="bg-surface-card border border-outline-variant rounded-lg p-2 h-32 animate-pulse"><div class="aspect-square bg-surface rounded"></div></div>
        <div class="bg-surface-card border border-outline-variant rounded-lg p-2 h-32 animate-pulse"><div class="aspect-square bg-surface rounded"></div></div>
      </section>

      <div id="mo-active-body" class="flex flex-col gap-4">

        <!-- 1. Compact Mobile Hero -->
        <section class="px-3">
          <div class="relative rounded-xl overflow-hidden bg-navy text-on-navy p-5 flex flex-col gap-2.5 shadow-sm">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrDJbysnMgJkOEtAaL6uBSA_QWQQ8O98ZawoONEjptWsrxgymP7S9Ul3RHKwLrlRatGRwTeAIExexlztXEb7vx0A358nBWjHI22v0293kaI8mNyG4VoVTgVFbxWeuN-7Rv_uKfqwkDovnjPohYmRH7nhGhM5Vo1UI27uAHuIrlL0paGnTIIwAczsu1Ey8dS6BUu3MrofSFsmo0btJDh2wwc70w5NW_yBdN6xKf2npO6tTfTROKI9CqJEHunrKPzXXw" alt="Uniform accessories on offer" class="absolute inset-0 w-full h-full object-cover opacity-25">
            <div class="relative z-10 flex flex-col gap-2">
              <span class="self-start px-2.5 py-0.5 rounded-full bg-navy-light border border-gold/60 text-gold text-[10px] font-bold">Seasonal &amp; Bundle Savings</span>
              <h1 class="font-headline text-xl font-bold text-on-navy leading-snug">Exclusive Offers and Savings</h1>
              <p class="text-xs text-on-navy/85">Discover special offers on premium uniform accessories.</p>
              <a href="#m-offers-grid" class="self-start min-h-[44px] px-5 rounded-lg bg-gold text-on-gold font-title text-xs font-bold inline-flex items-center mt-1">Shop Offers</a>
            </div>
          </div>
        </section>

        <!-- 2. Scrollable Offer Chips -->
        <section class="px-3">
          <div class="flex items-center gap-2 overflow-x-auto pb-1">
            <button type="button" class="shrink-0 min-h-[40px] px-3.5 rounded-full bg-gold text-on-gold text-xs font-bold">All Offers</button>
            <button type="button" class="shrink-0 min-h-[40px] px-3.5 rounded-full bg-surface-card border border-outline-variant text-navy text-xs font-semibold">Product Discounts</button>
            <button type="button" class="shrink-0 min-h-[40px] px-3.5 rounded-full bg-surface-card border border-outline-variant text-navy text-xs font-semibold">Coupon Codes</button>
            <button type="button" class="shrink-0 min-h-[40px] px-3.5 rounded-full bg-surface-card border border-outline-variant text-navy text-xs font-semibold">Combo Deals</button>
            <button type="button" class="shrink-0 min-h-[40px] px-3.5 rounded-full bg-surface-card border border-outline-variant text-navy text-xs font-semibold">Free Shipping</button>
          </div>
        </section>

        <!-- 3. Featured Offers -->
        <section class="px-3 flex flex-col gap-2.5">
          <h2 class="font-headline text-sm font-bold text-navy">Featured Offers</h2>
          <article class="bg-surface-card border border-outline-variant rounded-xl p-3 flex gap-3 shadow-sm">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Epaulettes Offer" class="w-20 h-20 rounded-lg object-cover shrink-0">
            <div class="flex-1 min-w-0 flex flex-col gap-1">
              <span class="self-start px-2 py-0.5 rounded bg-gold-soft text-navy text-[10px] font-bold">Up to 20% Off</span>
              <h3 class="font-title text-xs font-bold text-navy">Merchant Navy Epaulettes</h3>
              <p class="text-[11px] text-on-surface-variant">Min purchase ₹999 · Ends 31 Dec 2026</p>
              <div class="flex items-center justify-between pt-1">
                <button type="button" class="m-open-offer text-[11px] font-bold text-navy underline">Terms</button>
                <a href="#m-offers-grid" class="px-3 py-1 rounded-lg bg-gold text-on-gold text-[11px] font-bold">Shop Now</a>
              </div>
            </div>
          </article>
        </section>

        <!-- 4. Coupon Codes -->
        <section class="px-3 flex flex-col gap-2.5">
          <h2 class="font-headline text-sm font-bold text-navy">Available Coupon Codes</h2>
          <article class="bg-surface-card border-2 border-dashed border-gold rounded-xl p-3.5 flex flex-col gap-2 shadow-sm">
            <div class="flex items-center justify-between">
              <span class="font-mono text-xs font-bold text-navy bg-gold-soft px-2.5 py-1 rounded border border-gold">NAVY10</span>
              <span class="text-xs font-bold text-rating-green">10% OFF</span>
            </div>
            <p class="text-xs font-semibold text-navy">10% off up to ₹300 on Epaulettes &amp; Caps</p>
            <p class="text-[11px] text-on-surface-variant">Min ₹1,200 · Expires 31 Dec 2026</p>
            <div class="flex gap-2">
              <button type="button" class="m-copy-btn flex-1 min-h-[44px] rounded-lg bg-gold text-on-gold text-xs font-bold">Copy Code</button>
              <button type="button" class="m-toggle-terms min-h-[44px] px-3 rounded-lg border border-navy text-navy text-xs font-semibold">Terms</button>
            </div>
            <p class="m-terms-box hidden text-[11px] text-on-surface-variant border-t border-outline-variant pt-2">
              Limit 2 uses per customer. Excludes clearance items.
            </p>
          </article>
        </section>

        <!-- 5. Filter & Sort + COMPACT 3-COLUMN Product Grid -->
        <section id="m-offers-grid" class="px-3 flex flex-col gap-2.5">
          <div class="flex items-center justify-between">
            <h2 class="font-headline text-sm font-bold text-navy">Products on Offer (18)</h2>
          </div>
          <div class="grid grid-cols-2 gap-2">
            <button id="m-open-filter" type="button" class="min-h-[44px] rounded-xl bg-surface-card border border-outline-variant text-navy text-xs font-bold flex items-center justify-center gap-1.5">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">tune</span>
              <span>Filter</span>
            </button>
            <button type="button" class="min-h-[44px] rounded-xl bg-surface-card border border-outline-variant text-navy text-xs font-bold flex items-center justify-center gap-1.5">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">sort</span>
              <span>Sort: Recommended</span>
            </button>
          </div>

          <!-- 3-Column Compact Cards (No buttons) -->
          <div class="grid grid-cols-3 gap-2">
            <a href="product.php" class="bg-surface-card border border-outline-variant rounded-lg p-1.5 flex flex-col gap-1 shadow-sm">
              <div class="relative aspect-square rounded overflow-hidden bg-surface">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Captain Epaulettes" class="w-full h-full object-cover">
                <span class="absolute top-1 left-1 px-1 py-0.5 rounded bg-error text-on-error text-[9px] font-bold">20%</span>
                <span class="material-symbols-outlined text-navy text-[14px] absolute top-1 right-1 bg-surface-card/90 rounded-full p-0.5" aria-hidden="true">favorite_border</span>
              </div>
              <p class="text-[12px] font-medium text-navy leading-tight line-clamp-2 overflow-hidden mb-1">Merchant Navy Captain Epaulettes</p>
              <span class="self-start px-1 py-0.5 rounded bg-rating-green text-on-rating-green text-[9px] font-bold tabular-nums">4.8★</span>
              <div class="flex items-baseline gap-1 mt-auto">
                <span class="text-[13px] font-bold text-navy tabular-nums">₹1,279</span>
                <span class="text-[10px] text-on-surface-variant line-through tabular-nums">₹1,599</span>
              </div>
            </a>

            <a href="product.php" class="bg-surface-card border border-outline-variant rounded-lg p-1.5 flex flex-col gap-1 shadow-sm">
              <div class="relative aspect-square rounded overflow-hidden bg-surface">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrBaVurEUrccfKO2FGyyzG-kOqotxvs9SooCngNMa2cSHZ3jy6CS-DGPl4ABarDktY1fgQ35ObDcsdJNiCWIG_JHuEOR-UytrhO5xcmcIyhaYnlIcvjfqQEO-LvbAKrpNpGEzWeuJZiZsA7XbDfSsKlgDcRnj_VCyqs68fgQ1H3C493wv7_V1RnNu6Xn8NBY_hQ8KKSRFKji7MVmQMWPpV48NhJk7U7kDW6lUAsBbjB4-e-cW-tA0qMPkBN4GZI" alt="Indian Navy Peak Cap" class="w-full h-full object-cover">
                <span class="absolute top-1 left-1 px-1 py-0.5 rounded bg-error text-on-error text-[9px] font-bold">15%</span>
                <span class="material-symbols-outlined text-navy text-[14px] absolute top-1 right-1 bg-surface-card/90 rounded-full p-0.5" aria-hidden="true">favorite_border</span>
              </div>
              <p class="text-[12px] font-medium text-navy leading-tight line-clamp-2 overflow-hidden mb-1">Indian Navy Officer Peak Cap</p>
              <span class="self-start px-1 py-0.5 rounded bg-rating-green text-on-rating-green text-[9px] font-bold tabular-nums">4.9★</span>
              <div class="flex items-baseline gap-1 mt-auto">
                <span class="text-[13px] font-bold text-navy tabular-nums">₹1,399</span>
                <span class="text-[10px] text-on-surface-variant line-through tabular-nums">₹1,650</span>
              </div>
            </a>

            <a href="product.php" class="bg-surface-card border border-outline-variant rounded-lg p-1.5 flex flex-col gap-1 shadow-sm">
              <div class="relative aspect-square rounded overflow-hidden bg-surface">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrATUDeqvMI0ouHUiMUFLKGYDEmFmtSuNL1BObWz-2hL96llo4suHr_-i1weR7BezXu73nqilU6gfFmmxpIHNH8OWpliCjwsofcs2snAtp-TiVRnqUjMlEs_VBRS_Weu99Iq2uQsJvzhXVawAantwBSRRCN6AqSX_aaFRuFexV3IpOCpYYGIbE-DLYH2MagWapmnJwg9noA-OyiP4IQfkhBihxSLdNzxHpW6qxkZdq7HJVgp9Czzj2xQkKRO" alt="White Parade Shoes" class="w-full h-full object-cover">
                <span class="absolute top-1 left-1 px-1 py-0.5 rounded bg-error text-on-error text-[9px] font-bold">10%</span>
                <span class="material-symbols-outlined text-navy text-[14px] absolute top-1 right-1 bg-surface-card/90 rounded-full p-0.5" aria-hidden="true">favorite_border</span>
              </div>
              <p class="text-[12px] font-medium text-navy leading-tight line-clamp-2 overflow-hidden mb-1">White Parade Oxford Shoes</p>
              <span class="self-start px-1 py-0.5 rounded bg-rating-green text-on-rating-green text-[9px] font-bold tabular-nums">4.7★</span>
              <div class="flex items-baseline gap-1 mt-auto">
                <span class="text-[13px] font-bold text-navy tabular-nums">₹2,199</span>
                <span class="text-[10px] text-on-surface-variant line-through tabular-nums">₹2,449</span>
              </div>
            </a>
          </div>
        </section>

        <!-- 6. Combo Deals -->
        <section class="px-3 flex flex-col gap-2.5">
          <h2 class="font-headline text-sm font-bold text-navy">Complete Your Uniform and Save</h2>
          <article class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex flex-col gap-3 shadow-sm">
            <div class="flex items-center justify-between">
              <h3 class="font-title text-xs font-bold text-navy">Merchant Navy Parade Set</h3>
              <span class="px-2 py-0.5 rounded-full bg-rating-green text-on-rating-green text-[10px] font-bold">Save ₹350</span>
            </div>
            <select aria-label="Select Cap Size" class="min-h-[44px] rounded-lg border border-outline-variant text-xs text-navy">
              <option value>Select Cap Size</option>
              <option>56 cm</option><option>57 cm</option><option>58 cm</option>
            </select>
            <div class="flex items-center justify-between">
              <div>
                <span class="text-sm font-bold text-navy tabular-nums">₹3,278</span>
                <span class="text-[11px] text-on-surface-variant line-through ml-1 tabular-nums">₹3,628</span>
              </div>
              <button type="button" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold text-xs font-bold">Add Bundle</button>
            </div>
          </article>
        </section>

        <!-- 8 & 9. Free Shipping & Buying in Bulk -->
        <section class="px-3 flex flex-col gap-3">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex items-center gap-3 shadow-sm">
            <span class="material-symbols-outlined text-navy text-[24px] shrink-0" aria-hidden="true">local_shipping</span>
            <div class="text-xs">
              <p class="font-bold text-navy">Free Delivery Above ₹999</p>
              <p class="text-on-surface-variant"><a href="shipping-policy.php" class="underline text-navy font-semibold">Shipping Policy</a></p>
            </div>
          </div>

          <div class="bg-navy text-on-navy rounded-xl p-4 flex flex-col gap-2.5">
            <h2 class="font-headline text-sm font-bold text-gold">Buying in Bulk?</h2>
            <p class="text-xs text-on-navy/85">Contact us for bulk uniform accessory requirements.</p>
            <div class="grid grid-cols-2 gap-2">
              <a href="contact.php?type=bulk-order" class="min-h-[44px] rounded-lg bg-gold text-on-gold text-xs font-bold flex items-center justify-center">Request Quote</a>
              <a href="https://wa.me/919999999999" target="_blank" rel="noopener noreferrer" class="min-h-[44px] rounded-lg bg-whatsapp text-on-whatsapp text-xs font-bold flex items-center justify-center gap-1">
                <span class="material-symbols-outlined text-[15px]" aria-hidden="true">chat</span>
                <span>WhatsApp</span>
              </a>
            </div>
          </div>
        </section>

        <!-- 11. Stay Updated on New Offers -->
        <section class="px-3">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2.5 shadow-sm">
            <h2 class="font-headline text-sm font-bold text-navy">Stay Updated on New Offers</h2>
            <div class="flex gap-2">
              <input type="email" placeholder="Your email address" aria-label="Email for offer updates" class="flex-1 min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
              <button type="button" class="min-h-[48px] px-4 rounded-lg bg-gold text-on-gold text-xs font-bold shrink-0">Subscribe</button>
            </div>
            <label class="inline-flex items-start gap-2 text-[11px] text-on-surface-variant">
              <input type="checkbox" class="mt-0.5 rounded border-outline-variant text-gold">
              <span>I agree to receive offer updates (<a href="privacy-policy.php" class="text-navy underline">Privacy Policy</a>).</span>
            </label>
          </div>
        </section>

      </div>
    </main>

    <!-- Mobile Navy Footer -->
    <?php include __DIR__ . '/includes/storefront/footer-mobile-1.php'; ?>


    <!-- Fixed 5-Tab Mobile Bottom Navigation -->
    <nav id="m-bottom-nav" aria-label="Primary Mobile Navigation" style="padding-bottom: env(safe-area-inset-bottom, 0px);" class="fixed bottom-0 inset-x-0 z-50 bg-navy text-on-navy border-t border-gold/40 shadow-lg">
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

  <!-- Mobile Offer Details Bottom Sheet -->
  <div id="m-offer-sheet" class="hidden fixed inset-0 z-50 flex items-end bg-navy/60" role="dialog" aria-modal="true" aria-label="Offer Details">
    <div class="bg-surface-card w-full rounded-t-2xl p-4 flex flex-col gap-3">
      <div class="flex items-center justify-between border-b border-outline-variant pb-2">
        <h2 class="font-headline text-base font-bold text-navy">Offer Terms &amp; Details</h2>
        <button id="m-close-offer" type="button" aria-label="Close" class="w-10 h-10 rounded-full hover:bg-surface flex items-center justify-center text-navy"><span class="material-symbols-outlined text-[20px]">close</span></button>
      </div>
      <p class="text-xs text-on-surface-variant">Min purchase ₹999. Max discount ₹500. Valid until 31 Dec 2026 on eligible Merchant Navy epaulettes.</p>
      <a href="#m-offers-grid" id="m-shop-elig" class="min-h-[44px] rounded-lg bg-gold text-on-gold text-xs font-bold flex items-center justify-center">Shop Eligible Products</a>
    </div>
  </div>

  <script>
    (function () {
      var drawer = document.getElementById('mobile-drawer');
      var bottomNav = document.getElementById('m-bottom-nav');
      document.getElementById('mobile-menu-open').addEventListener('click', function () { drawer.classList.remove('hidden'); bottomNav.classList.add('hidden'); });
      document.getElementById('mobile-menu-close').addEventListener('click', function () { drawer.classList.add('hidden'); bottomNav.classList.remove('hidden'); });
      document.getElementById('mobile-drawer-backdrop').addEventListener('click', function () { drawer.classList.add('hidden'); bottomNav.classList.remove('hidden'); });
      document.getElementById('m-bottom-search').addEventListener('click', function () { document.getElementById('m-search-input').focus(); });

      document.querySelectorAll('.m-copy-btn').forEach(function (b) {
        b.addEventListener('click', function () {
          this.textContent = 'Coupon Code Copied';
          this.classList.remove('bg-gold', 'text-on-gold');
          this.classList.add('bg-rating-green', 'text-on-rating-green');
        });
      });
      document.querySelectorAll('.m-toggle-terms').forEach(function (b) {
        b.addEventListener('click', function () { this.closest('article').querySelector('.m-terms-box').classList.toggle('hidden'); });
      });

      var sheet = document.getElementById('m-offer-sheet');
      document.querySelectorAll('.m-open-offer').forEach(function (b) { b.addEventListener('click', function () { sheet.classList.remove('hidden'); bottomNav.classList.add('hidden'); }); });
      document.getElementById('m-close-offer').addEventListener('click', function () { sheet.classList.add('hidden'); bottomNav.classList.remove('hidden'); });
      document.getElementById('m-shop-elig').addEventListener('click', function () { sheet.classList.add('hidden'); bottomNav.classList.remove('hidden'); });

      document.querySelectorAll('.mo-state-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
          var s = this.dataset.mostate;
          document.querySelectorAll('.mo-state-btn').forEach(function (b) {
            var act = b.dataset.mostate === s;
            b.classList.toggle('bg-navy', act);
            b.classList.toggle('text-on-navy', act);
            b.classList.toggle('bg-surface', !act);
            b.classList.toggle('text-navy', !act);
          });
          document.getElementById('mo-error').classList.add('hidden');
          document.getElementById('mo-empty').classList.add('hidden');
          document.getElementById('mo-skeleton').classList.add('hidden');
          document.getElementById('mo-active-body').classList.remove('hidden');

          if (s === 'empty') { document.getElementById('mo-active-body').classList.add('hidden'); document.getElementById('mo-empty').classList.remove('hidden'); }
          else if (s === 'loading') { document.getElementById('mo-active-body').classList.add('hidden'); document.getElementById('mo-skeleton').classList.remove('hidden'); }
          else if (s === 'error') { document.getElementById('mo-error').classList.remove('hidden'); }
        });
      });
    })();
  </script>


</body></html>