<?php $pageTitle = 'My Wishlist — RR Enterprises'; ?>
<?php include __DIR__ . '/includes/storefront/head-shared-1.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-24 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">

    <!-- Compact Mobile Header (Wishlist Highlighted with Count Badge) -->
    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm">
      <div class="flex items-center justify-between gap-2 px-3 py-2">
        <div class="flex items-center gap-2 min-w-0">
          <button id="mobile-menu-open" type="button" aria-label="Open navigation menu" class="inline-flex items-center justify-center w-11 h-11 rounded-full text-navy hover:bg-surface shrink-0">
            <span class="material-symbols-outlined text-[24px]" aria-hidden="true">menu</span>
          </button>
          <a href="index.php" aria-label="RR Enterprises Home" class="flex items-center shrink-0">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-9 w-auto object-contain rounded">
          </a>
        </div>

        <div class="flex items-center gap-0.5 shrink-0">
          <a href="https://wa.me/919999999999" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp" class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-whatsapp text-on-whatsapp shadow-sm mr-0.5">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chat</span>
          </a>
          <a href="wishlist.php" aria-label="Wishlist (4 saved items)" aria-current="page" class="relative inline-flex items-center justify-center w-10 h-10 rounded-full bg-gold-soft text-navy">
            <span class="material-symbols-outlined text-[22px] text-navy" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">favorite</span>
            <span id="m-wishlist-badge" class="absolute top-1 right-1 min-w-4 h-4 px-1 rounded-full bg-navy text-on-navy font-label text-[10px] font-bold flex items-center justify-center tabular-nums">4</span>
          </a>
          <a href="account.php" aria-label="Account" class="inline-flex items-center justify-center w-10 h-10 rounded-full text-navy hover:bg-surface">
            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">person</span>
          </a>
          <a href="cart.php" aria-label="Shopping Cart" class="relative inline-flex items-center justify-center w-10 h-10 rounded-full text-navy hover:bg-surface">
            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">shopping_cart</span>
            <span id="m-cart-badge" class="absolute top-1 right-1 min-w-4 h-4 px-1 rounded-full bg-gold text-on-gold font-label text-[10px] font-bold flex items-center justify-center tabular-nums">2</span>
          </a>
        </div>
      </div>

      <div class="px-3 pb-2.5">
        <form action="search.php" method="GET" role="search" class="relative w-full">
          <div class="flex items-center bg-surface border border-outline-variant rounded-full px-3 py-1 focus-within:border-navy">
            <span class="material-symbols-outlined text-on-surface-variant text-[20px] mr-2" aria-hidden="true">search</span>
            <input id="m-search-input" name="q" type="search" aria-label="Search products" placeholder="Search badge, cap, belt, shoes..." autocomplete="off" class="w-full border-0 bg-transparent text-[13px] text-navy placeholder:text-on-surface-variant focus:ring-0 p-1.5">
            <button type="submit" aria-label="Submit search" class="inline-flex items-center justify-center w-9 h-9 rounded-full text-navy hover:text-gold shrink-0">
              <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_forward</span>
            </button>
          </div>
        </form>
      </div>
    </header>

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
            <li><a href="category.php?slug=uniforms" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Uniforms</a></li>
            <li><a href="category.php?slug=caps-berets" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Caps and Berets</a></li>
            <li><a href="category.php?slug=belts" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Belts</a></li>
            <li><a href="category.php?slug=epaulettes-badges" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Epaulettes and Badges</a></li>
            <li><a href="category.php?slug=shoes" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Footwear</a></li>
            <li><a href="category.php?slug=accessories" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Accessories</a></li>
            <li><a href="contact.php?type=bulk-order" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Bulk Orders</a></li>
            <li><a href="wishlist.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold font-title text-[14px] font-bold">My Wishlist (4)</a></li>
            <li><a href="offers.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Offers</a></li>
            <li><a href="track_order.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Track Order</a></li>
          </ul>
        </div>
      </nav>
    </div>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col gap-3.5 pt-3">

      <!-- 1. Header + Saved Count + Share -->
      <section class="px-3 flex flex-col gap-2">
        <div class="flex items-start justify-between gap-2">
          <div>
            <div class="flex items-center gap-2">
              <h1 class="font-headline text-[20px] font-bold text-navy leading-tight">My Wishlist</h1>
              <span id="m-saved-pill" class="px-2 py-0.5 rounded-full bg-gold-soft text-navy text-[11px] font-bold tabular-nums">4 items</span>
            </div>
            <p class="text-[12px] text-on-surface-variant mt-0.5">Saved uniform gear ready when you are</p>
          </div>
          <button id="m-open-share" type="button" class="min-h-[44px] px-3 rounded-lg border border-navy bg-surface-card text-navy text-[12px] font-semibold inline-flex items-center gap-1 shrink-0">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">share</span>
            <span>Share</span>
          </button>
        </div>

        <!-- State Preview Switcher -->
        <div class="flex items-center gap-1.5 overflow-x-auto pb-1 text-[11px]">
          <button type="button" data-state="saved" class="m-state-btn min-h-8 px-2.5 rounded-full bg-navy text-on-navy font-semibold shrink-0">Saved (4)</button>
          <button type="button" data-state="guest" class="m-state-btn min-h-8 px-2.5 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold shrink-0">Guest</button>
          <button type="button" data-state="bulk" class="m-state-btn min-h-8 px-2.5 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold shrink-0">Select</button>
          <button type="button" data-state="empty" class="m-state-btn min-h-8 px-2.5 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold shrink-0">Empty</button>
          <button type="button" data-state="loading" class="m-state-btn min-h-8 px-2.5 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold shrink-0">Skeletons</button>
          <button type="button" data-state="error" class="m-state-btn min-h-8 px-2.5 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold shrink-0">Error</button>
        </div>
      </section>

      <!-- Guest Sync Banner -->
      <section id="m-guest-banner" class="hidden px-3">
        <div class="bg-gold-soft border border-gold rounded-xl p-3 flex flex-col gap-2">
          <div class="flex items-start gap-2">
            <span class="material-symbols-outlined text-navy text-[20px] shrink-0 mt-0.5" aria-hidden="true">sync</span>
            <div>
              <p class="font-title text-[13px] font-bold text-navy">Saved on this device</p>
              <p class="text-[11px] text-navy/85">Sign in with Email OTP to sync your wishlist across devices.</p>
            </div>
          </div>
          <a href="login.php" class="min-h-[44px] w-full rounded-lg bg-gold text-on-gold font-title text-xs font-bold flex items-center justify-center">Sign In to Sync Wishlist</a>
        </div>
      </section>

      <!-- Network Error Banner -->
      <section id="m-error-banner" class="hidden px-3">
        <div class="bg-surface-card border border-error rounded-xl p-3 flex items-center justify-between gap-2">
          <div class="flex items-center gap-2 min-w-0">
            <span class="material-symbols-outlined text-error text-[20px] shrink-0" aria-hidden="true">error</span>
            <p class="text-[12px] font-semibold text-navy truncate">Could not refresh saved items.</p>
          </div>
          <button id="m-retry-btn" type="button" class="min-h-10 px-3 rounded-lg bg-navy text-on-navy text-[11px] font-bold shrink-0">Retry</button>
        </div>
      </section>

      <!-- 2. Compact Summary Strip -->
      <section id="m-summary-strip" class="px-3">
        <div class="grid grid-cols-4 gap-1.5">
          <div class="bg-surface-card border border-outline-variant rounded-lg p-2 text-center">
            <span class="block text-[10px] text-on-surface-variant">Saved</span>
            <span class="font-headline text-[14px] font-bold text-navy tabular-nums">4</span>
          </div>
          <div class="bg-surface-card border border-outline-variant rounded-lg p-2 text-center">
            <span class="block text-[10px] text-on-surface-variant">In Stock</span>
            <span class="font-headline text-[14px] font-bold text-rating-green tabular-nums">3</span>
          </div>
          <div class="bg-surface-card border border-outline-variant rounded-lg p-2 text-center">
            <span class="block text-[10px] text-on-surface-variant">On Offer</span>
            <span class="font-headline text-[14px] font-bold text-navy tabular-nums">2</span>
          </div>
          <div class="bg-surface-card border border-outline-variant rounded-lg p-2 text-center">
            <span class="block text-[10px] text-on-surface-variant">Out</span>
            <span class="font-headline text-[14px] font-bold text-error tabular-nums">1</span>
          </div>
        </div>
      </section>

      <!-- 3. Filter, Sort & Select Toolbar -->
      <section id="m-toolbar" class="px-3">
        <div class="grid grid-cols-3 gap-2">
          <button id="m-open-filter" type="button" class="min-h-[44px] rounded-lg bg-surface-card border border-outline-variant text-navy text-[12px] font-semibold flex items-center justify-center gap-1">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">tune</span>
            <span>Filter</span>
          </button>
          <button id="m-open-sort" type="button" class="min-h-[44px] rounded-lg bg-surface-card border border-outline-variant text-navy text-[12px] font-semibold flex items-center justify-center gap-1">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">swap_vert</span>
            <span>Sort</span>
          </button>
          <button id="m-toggle-select" type="button" class="min-h-[44px] rounded-lg bg-surface-card border border-outline-variant text-navy text-[12px] font-semibold flex items-center justify-center gap-1">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">checklist</span>
            <span>Select</span>
          </button>
        </div>
      </section>

      <!-- 4. COMPACT 3-Column Wishlist Grid (115px cards: image, heart, discount badge, 2-line title, price + MRP, tiny stock dot; NO buttons) -->
      <section id="m-grid-section" class="px-3 flex flex-col gap-3">
        <div class="grid grid-cols-3 gap-2">

          <!-- Card 1: Price Drop + In Stock -->
          <article role="button" tabindex="0" data-item="0" class="m-w-card bg-surface-card border border-outline-variant rounded-lg overflow-hidden shadow-sm flex flex-col cursor-pointer">
            <div class="relative aspect-square bg-surface">
              <input type="checkbox" checked aria-label="Select Merchant Navy Captain Epaulettes" class="m-card-cb hidden absolute top-1.5 left-1.5 z-10 w-4 h-4 rounded border-outline-variant text-gold focus:ring-gold">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Merchant Navy Captain Epaulettes" class="w-full h-full object-cover">
              <span class="m-disc-badge absolute top-1.5 left-1.5 px-1.5 py-0.5 rounded bg-error text-on-error text-[9px] font-bold leading-none">20% OFF</span>
              <span class="absolute top-1.5 right-1.5 w-6 h-6 rounded-full bg-surface-card/95 text-error flex items-center justify-center shadow-sm" aria-hidden="true">
                <span class="material-symbols-outlined text-[14px]" style="font-variation-settings: &#39;FILL&#39; 1;">favorite</span>
              </span>
            </div>
            <div class="p-1.5 flex flex-col flex-1">
              <h2 class="font-title text-[12px] leading-snug font-semibold text-navy line-clamp-2 overflow-hidden mb-1">Merchant Navy Captain Epaulettes</h2>
              <div class="mt-auto flex flex-col gap-0.5">
                <div class="flex items-baseline gap-1 flex-wrap">
                  <span class="text-[13px] font-bold text-navy tabular-nums">₹1,279</span>
                  <span class="text-[10px] text-on-surface-variant line-through tabular-nums">₹1,599</span>
                </div>
                <div class="flex items-center gap-1">
                  <span class="w-1.5 h-1.5 rounded-full bg-rating-green shrink-0" aria-hidden="true"></span>
                  <span class="text-[10px] font-semibold text-rating-green truncate">In Stock</span>
                </div>
              </div>
            </div>
          </article>

          <!-- Card 2: Low Stock -->
          <article role="button" tabindex="0" data-item="1" class="m-w-card bg-surface-card border border-outline-variant rounded-lg overflow-hidden shadow-sm flex flex-col cursor-pointer">
            <div class="relative aspect-square bg-surface">
              <input type="checkbox" checked aria-label="Select Indian Navy Officer Peak Cap" class="m-card-cb hidden absolute top-1.5 left-1.5 z-10 w-4 h-4 rounded border-outline-variant text-gold focus:ring-gold">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrBaVurEUrccfKO2FGyyzG-kOqotxvs9SooCngNMa2cSHZ3jy6CS-DGPl4ABarDktY1fgQ35ObDcsdJNiCWIG_JHuEOR-UytrhO5xcmcIyhaYnlIcvjfqQEO-LvbAKrpNpGEzWeuJZiZsA7XbDfSsKlgDcRnj_VCyqs68fgQ1H3C493wv7_V1RnNu6Xn8NBY_hQ8KKSRFKji7MVmQMWPpV48NhJk7U7kDW6lUAsBbjB4-e-cW-tA0qMPkBN4GZI" alt="Indian Navy Officer Peak Cap" class="w-full h-full object-cover">
              <span class="m-disc-badge absolute top-1.5 left-1.5 px-1.5 py-0.5 rounded bg-error text-on-error text-[9px] font-bold leading-none">15% OFF</span>
              <span class="absolute top-1.5 right-1.5 w-6 h-6 rounded-full bg-surface-card/95 text-error flex items-center justify-center shadow-sm" aria-hidden="true">
                <span class="material-symbols-outlined text-[14px]" style="font-variation-settings: &#39;FILL&#39; 1;">favorite</span>
              </span>
            </div>
            <div class="p-1.5 flex flex-col flex-1">
              <h2 class="font-title text-[12px] leading-snug font-semibold text-navy line-clamp-2 overflow-hidden mb-1">Indian Navy Officer Peak Cap</h2>
              <div class="mt-auto flex flex-col gap-0.5">
                <div class="flex items-baseline gap-1 flex-wrap">
                  <span class="text-[13px] font-bold text-navy tabular-nums">₹1,399</span>
                  <span class="text-[10px] text-on-surface-variant line-through tabular-nums">₹1,650</span>
                </div>
                <div class="flex items-center gap-1">
                  <span class="w-1.5 h-1.5 rounded-full bg-amber shrink-0" aria-hidden="true"></span>
                  <span class="text-[10px] font-semibold text-amber truncate">Low Stock</span>
                </div>
              </div>
            </div>
          </article>

          <!-- Card 3: In Stock -->
          <article role="button" tabindex="0" data-item="2" class="m-w-card bg-surface-card border border-outline-variant rounded-lg overflow-hidden shadow-sm flex flex-col cursor-pointer">
            <div class="relative aspect-square bg-surface">
              <input type="checkbox" aria-label="Select White Parade Oxford Shoes" class="m-card-cb hidden absolute top-1.5 left-1.5 z-10 w-4 h-4 rounded border-outline-variant text-gold focus:ring-gold">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrATUDeqvMI0ouHUiMUFLKGYDEmFmtSuNL1BObWz-2hL96llo4suHr_-i1weR7BezXu73nqilU6gfFmmxpIHNH8OWpliCjwsofcs2snAtp-TiVRnqUjMlEs_VBRS_Weu99Iq2uQsJvzhXVawAantwBSRRCN6AqSX_aaFRuFexV3IpOCpYYGIbE-DLYH2MagWapmnJwg9noA-OyiP4IQfkhBihxSLdNzxHpW6qxkZdq7HJVgp9Czzj2xQkKRO" alt="White Parade Oxford Shoes" class="w-full h-full object-cover">
              <span class="absolute top-1.5 right-1.5 w-6 h-6 rounded-full bg-surface-card/95 text-error flex items-center justify-center shadow-sm" aria-hidden="true">
                <span class="material-symbols-outlined text-[14px]" style="font-variation-settings: &#39;FILL&#39; 1;">favorite</span>
              </span>
            </div>
            <div class="p-1.5 flex flex-col flex-1">
              <h2 class="font-title text-[12px] leading-snug font-semibold text-navy line-clamp-2 overflow-hidden mb-1">White Parade Oxford Shoes</h2>
              <div class="mt-auto flex flex-col gap-0.5">
                <div class="flex items-baseline gap-1">
                  <span class="text-[13px] font-bold text-navy tabular-nums">₹2,199</span>
                </div>
                <div class="flex items-center gap-1">
                  <span class="w-1.5 h-1.5 rounded-full bg-rating-green shrink-0" aria-hidden="true"></span>
                  <span class="text-[10px] font-semibold text-rating-green truncate">In Stock</span>
                </div>
              </div>
            </div>
          </article>

          <!-- Card 4: Out of Stock -->
          <article role="button" tabindex="0" data-item="3" class="m-w-card bg-surface-card border border-outline-variant rounded-lg overflow-hidden shadow-sm flex flex-col cursor-pointer">
            <div class="relative aspect-square bg-surface">
              <input type="checkbox" aria-label="Select Black Leather Parade Shoes" class="m-card-cb hidden absolute top-1.5 left-1.5 z-10 w-4 h-4 rounded border-outline-variant text-gold focus:ring-gold">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrAz-O-UCmhiihkUrRzmLYB7gtYFpVb_SN2DUnE-tr6-rlJMoDtvKBdpfxNwL-DJ2cAWfumPRJ7UCrAR8kOVMvf8WXltORUclKWALeyElRoosQpE8Ocs1JR5uj0cRyNjat_z22FAzDU0C7Iiz2tudueXs-xdDvCZJFhcqsjWnSRvUPLMb43Bglt48jNTsj28F_-LcukkBZVLRs1G80_Svn6VGVu92Fyv-5lODpWu0l3-0JhBsdrSUHG4nHk" alt="Black Leather Parade Shoes" class="w-full h-full object-cover grayscale opacity-70">
              <span class="m-disc-badge absolute top-1.5 left-1.5 px-1.5 py-0.5 rounded bg-navy text-on-navy text-[9px] font-bold leading-none">Out</span>
              <span class="absolute top-1.5 right-1.5 w-6 h-6 rounded-full bg-surface-card/95 text-error flex items-center justify-center shadow-sm" aria-hidden="true">
                <span class="material-symbols-outlined text-[14px]" style="font-variation-settings: &#39;FILL&#39; 1;">favorite</span>
              </span>
            </div>
            <div class="p-1.5 flex flex-col flex-1">
              <h2 class="font-title text-[12px] leading-snug font-semibold text-navy line-clamp-2 overflow-hidden mb-1">Black Leather Parade Shoes</h2>
              <div class="mt-auto flex flex-col gap-0.5">
                <div class="flex items-baseline gap-1">
                  <span class="text-[13px] font-bold text-navy tabular-nums">₹2,499</span>
                </div>
                <div class="flex items-center gap-1">
                  <span class="w-1.5 h-1.5 rounded-full bg-error shrink-0" aria-hidden="true"></span>
                  <span class="text-[10px] font-semibold text-error truncate">Out of Stock</span>
                </div>
              </div>
            </div>
          </article>

        </div>

        <button type="button" class="min-h-[44px] w-full rounded-lg border border-navy bg-surface-card text-navy font-title text-[12px] font-bold">Load More Saved Items</button>
      </section>

      <!-- Skeleton Loading State -->
      <section id="m-skeleton-section" class="hidden px-3 grid grid-cols-3 gap-2">
        <div class="bg-surface-card border border-outline-variant rounded-lg p-1.5 h-44 animate-pulse"><div class="aspect-square bg-surface rounded mb-2"></div><div class="h-2.5 bg-surface rounded w-4/5"></div></div>
        <div class="bg-surface-card border border-outline-variant rounded-lg p-1.5 h-44 animate-pulse"><div class="aspect-square bg-surface rounded mb-2"></div><div class="h-2.5 bg-surface rounded w-4/5"></div></div>
        <div class="bg-surface-card border border-outline-variant rounded-lg p-1.5 h-44 animate-pulse"><div class="aspect-square bg-surface rounded mb-2"></div><div class="h-2.5 bg-surface rounded w-4/5"></div></div>
      </section>

      <!-- Empty Wishlist State -->
      <section id="m-empty-state" class="hidden px-3">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-6 text-center flex flex-col items-center gap-2.5 shadow-sm">
          <div class="w-12 h-12 rounded-full bg-surface flex items-center justify-center text-navy">
            <span class="material-symbols-outlined text-[26px]" aria-hidden="true">favorite_border</span>
          </div>
          <h2 class="font-headline text-base font-bold text-navy">Your Wishlist Is Empty</h2>
          <p class="text-[12px] text-on-surface-variant">Save the products you love and find them here whenever you&#39;re ready.</p>
          <div class="grid grid-cols-2 gap-2 w-full pt-1">
            <a href="shop.php" class="min-h-[44px] rounded-lg bg-gold text-on-gold font-title text-[12px] font-bold flex items-center justify-center">Browse Products</a>
            <a href="categories.php" class="min-h-[44px] rounded-lg border border-navy text-navy font-title text-[12px] font-bold flex items-center justify-center">Explore Categories</a>
          </div>
        </div>
      </section>

      <!-- Complete Your Uniform (Compact 3-Col) -->
      <section class="px-3 flex flex-col gap-2">
        <div class="flex items-center justify-between">
          <h2 class="font-headline text-[15px] font-bold text-navy">Complete Your Uniform</h2>
          <a href="shop.php" class="text-[11px] font-bold text-navy underline">View All</a>
        </div>
        <div class="grid grid-cols-3 gap-2">
          <a href="product.php" class="bg-surface-card border border-outline-variant rounded-lg overflow-hidden flex flex-col">
            <div class="aspect-square bg-surface">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrAaMy28-7IVNhfgn5jgXrUpeNYX2zog7PNvKt6Rl_QY-m5M3Of1afEVOGAto6QqG6f7aX4wy2xua8o346ICLf-W94xNsfnij2FOiYYVVFvlHjC65ak6JqAzXN7h6h9hqckN9lVXotE3ZMz4qFhxnn4huP04fMzOGw2p4ctCtMV-dotR7cD8sggHRHl8-oWZ68ckqXuqxNZ_JqJF_rlJihL6Wun4OfcgCsU-rF_PuLz9c5k89bN_Bz56ap32YD0JJQ" alt="Merchant Navy Peak Cap" class="w-full h-full object-cover">
            </div>
            <div class="p-1.5">
              <p class="font-title text-[12px] leading-snug font-semibold text-navy line-clamp-2 overflow-hidden mb-1">Merchant Navy Peak Cap</p>
              <p class="text-[13px] font-bold text-navy tabular-nums">₹1,450</p>
            </div>
          </a>
          <a href="product.php" class="bg-surface-card border border-outline-variant rounded-lg overflow-hidden flex flex-col">
            <div class="aspect-square bg-surface">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrDsluQrgRiFFJOLi5f2doui5h7CbyKm7yqQ643853dWYYiXide0BnpouieFDxCcKmft-DTcHZAiPTUOVaJmw_8oOKkAt3bDXgJfYwN1L4zTMVPaZRiHgm3Ejyd722I4IOvkgBWZPb273CxPhx5WNudNMEFz5lNPVqvMRwVklql5kxPNb4sV-5BthWmAuRM9uxveEbysfN3N5c_COqW5t-gUMShk4ihQirKUBASYeTfk1Cv_" alt="Brass Anchor Parade Belt" class="w-full h-full object-cover">
            </div>
            <div class="p-1.5">
              <p class="font-title text-[12px] leading-snug font-semibold text-navy line-clamp-2 overflow-hidden mb-1">Brass Anchor Parade Belt</p>
              <p class="text-[13px] font-bold text-navy tabular-nums">₹899</p>
            </div>
          </a>
          <a href="product.php" class="bg-surface-card border border-outline-variant rounded-lg overflow-hidden flex flex-col">
            <div class="aspect-square bg-surface">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrDFfyyPPSQpuzouwLg23ZdTO37Hyz4VPYu9ei0CbBtHtB09LAw_JxIQD0bnHZcmLPCFoTesU-N-Bf_yKaYvF6uWM39A7MFfzH2h-nsUCB0QQl9WxwdFxEMlolXaWV8UxGJVQK3jAZtezpCvCXPZqvqegNbuRQ71PZPgZRvPuBzQHX2wW1jnajSZShsXlNvcu3MGMexQ6y2GVatmhZPNQJsw-xAl1db15MF-lXhEKICUKl9XgHs" alt="Naval Anchor Collar Badges" class="w-full h-full object-cover">
            </div>
            <div class="p-1.5">
              <p class="font-title text-[12px] leading-snug font-semibold text-navy line-clamp-2 overflow-hidden mb-1">Naval Collar Badges</p>
              <p class="text-[13px] font-bold text-navy tabular-nums">₹499</p>
            </div>
          </a>
        </div>
      </section>

      <!-- Inline WhatsApp Support (No Floating Button) -->
      <section class="px-3">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex items-center justify-between gap-2 shadow-sm">
          <div class="min-w-0">
            <p class="font-title text-[13px] font-bold text-navy">Need Rank or Sizing Help?</p>
            <p class="text-[11px] text-on-surface-variant">Chat with our uniform specialists on WhatsApp.</p>
          </div>
          <a href="https://wa.me/919999999999" target="_blank" rel="noopener noreferrer" class="min-h-[44px] px-3.5 rounded-lg bg-whatsapp text-on-whatsapp text-[12px] font-bold inline-flex items-center gap-1 shrink-0">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chat</span>
            <span>WhatsApp</span>
          </a>
        </div>
      </section>

    </main>

    <!-- Mobile Navy Footer -->
    <?php include __DIR__ . '/includes/storefront/footer-mobile-1.php'; ?>


    <!-- Temporary Bulk Action Bar (Shown only in Select Mode) -->
    <div id="m-bulk-bar" class="hidden fixed bottom-[60px] inset-x-0 z-40 bg-surface-card border-t border-gold px-3 py-2.5 shadow-lg flex items-center justify-between gap-2">
      <div class="flex items-center gap-2">
        <span class="text-[12px] font-bold text-navy">2 selected</span>
        <button id="m-clear-select" type="button" class="text-[11px] font-semibold text-navy underline">Clear</button>
      </div>
      <div class="flex items-center gap-2">
        <button id="m-bulk-remove" type="button" class="min-h-[40px] px-3 rounded-lg border border-error text-error text-[12px] font-bold">Remove</button>
        <button id="m-bulk-move" type="button" class="min-h-[40px] px-3.5 rounded-lg bg-gold text-on-gold text-[12px] font-bold">Move to Cart</button>
      </div>
    </div>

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

  <!-- Wishlist Item Detail & Actions Bottom Sheet -->
  <div id="m-item-sheet" class="hidden fixed inset-0 z-50 flex items-end bg-navy/60" role="dialog" aria-modal="true" aria-label="Saved Item Actions">
    <div class="bg-surface-card w-full rounded-t-2xl p-4 flex flex-col gap-3 max-h-[751px] overflow-y-auto" data-stitch-vh="max-h-[751px]===max-h-[85vh]">
      <div class="flex items-start justify-between gap-3 border-b border-outline-variant pb-3">
        <div class="flex items-center gap-3 min-w-0">
          <img id="s-img" src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt class="w-16 h-16 rounded-lg object-cover shrink-0 border border-outline-variant">
          <div class="min-w-0">
            <h2 id="s-title" class="font-headline text-[14px] font-bold text-navy leading-snug">Merchant Navy Captain Epaulettes</h2>
            <div class="flex items-baseline gap-1.5 mt-0.5">
              <span id="s-price" class="text-[15px] font-bold text-navy tabular-nums">₹1,279</span>
              <span id="s-mrp" class="text-[11px] text-on-surface-variant line-through tabular-nums">₹1,599</span>
              <span id="s-stock" class="text-[11px] font-bold text-rating-green ml-1">In Stock</span>
            </div>
          </div>
        </div>
        <button id="m-close-item" type="button" aria-label="Close" class="w-10 h-10 rounded-full hover:bg-surface flex items-center justify-center text-navy shrink-0">
          <span class="material-symbols-outlined text-[20px]">close</span>
        </button>
      </div>

      <div id="s-drop-tag" class="px-2.5 py-1.5 rounded-lg bg-gold-soft text-navy text-[11px] font-bold">
        Price dropped since you saved (₹1,450 → ₹1,279)
      </div>

      <div class="bg-surface rounded-xl p-3 flex items-center justify-between gap-2">
        <div>
          <span class="block text-[10px] font-semibold text-on-surface-variant uppercase">Selected Variant</span>
          <span id="s-variant" class="text-[12px] font-semibold text-navy">Navy &amp; Gold · Standard · Slip-On · 1 Pair</span>
        </div>
        <button id="s-toggle-edit" type="button" class="min-h-[36px] px-3 rounded-lg border border-navy text-navy text-[11px] font-bold shrink-0">Edit Variant</button>
      </div>

      <!-- Inline Edit Variant Panel -->
      <div id="s-edit-panel" class="hidden bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-2">
        <div class="grid grid-cols-2 gap-2">
          <div>
            <label class="block text-[10px] font-bold text-navy mb-1">Size / Fit</label>
            <select class="w-full min-h-10 rounded-lg border border-outline-variant text-xs text-navy">
              <option>Standard</option>
              <option>Large</option>
            </select>
          </div>
          <div>
            <label class="block text-[10px] font-bold text-navy mb-1">Quantity</label>
            <select class="w-full min-h-10 rounded-lg border border-outline-variant text-xs text-navy">
              <option>1 Pair</option>
              <option>2 Pairs</option>
            </select>
          </div>
        </div>
        <button id="s-save-variant" type="button" class="min-h-[40px] rounded-lg bg-navy text-on-navy text-xs font-bold">Save Variant</button>
      </div>

      <!-- Primary & Secondary Actions -->
      <div id="s-actions-instock" class="flex flex-col gap-2">
        <button id="s-move-cart" type="button" class="min-h-[48px] w-full rounded-lg bg-gold text-on-gold font-title text-sm font-bold">Move to Cart</button>
        <div class="grid grid-cols-3 gap-2">
          <a href="product.php" class="min-h-[44px] rounded-lg border border-navy text-navy text-[12px] font-semibold flex items-center justify-center">View Product</a>
          <button id="s-share-btn" type="button" class="min-h-[44px] rounded-lg border border-outline-variant text-navy text-[12px] font-semibold">Share</button>
          <button id="s-remove-btn" type="button" class="min-h-[44px] rounded-lg border border-error text-error text-[12px] font-semibold">Remove</button>
        </div>
      </div>

      <div id="s-actions-oos" class="hidden flex flex-col gap-2">
        <button type="button" disabled class="min-h-[48px] w-full rounded-lg bg-surface text-on-surface-variant font-title text-sm font-bold cursor-not-allowed">Move to Cart (Out of Stock)</button>
        <div class="grid grid-cols-2 gap-2">
          <button id="s-notify-btn" type="button" class="min-h-[44px] rounded-lg bg-navy text-on-navy text-[12px] font-bold">Notify Me</button>
          <a href="category.php?slug=shoes" class="min-h-[44px] rounded-lg border border-navy text-navy text-[12px] font-bold flex items-center justify-center">View Similar</a>
        </div>
        <button id="s-remove-oos" type="button" class="min-h-[40px] text-error text-[12px] font-semibold underline">Remove from Wishlist</button>
      </div>
    </div>
  </div>

  <!-- Filter Bottom Sheet -->
  <div id="m-filter-sheet" class="hidden fixed inset-0 z-50 flex items-end bg-navy/60" role="dialog" aria-modal="true" aria-label="Filter Wishlist">
    <div class="bg-surface-card w-full rounded-t-2xl p-4 flex flex-col gap-3">
      <div class="flex items-center justify-between border-b border-outline-variant pb-2">
        <h2 class="font-headline text-base font-bold text-navy">Filter Wishlist</h2>
        <button id="m-close-filter" type="button" aria-label="Close" class="w-10 h-10 rounded-full hover:bg-surface flex items-center justify-center text-navy"><span class="material-symbols-outlined text-[20px]">close</span></button>
      </div>
      <div class="flex flex-wrap gap-2 text-xs">
        <button type="button" class="min-h-[40px] px-3 rounded-full bg-navy text-on-navy font-semibold">All (4)</button>
        <button type="button" class="min-h-[40px] px-3 rounded-full bg-surface border border-outline-variant text-navy font-semibold">In Stock (3)</button>
        <button type="button" class="min-h-[40px] px-3 rounded-full bg-surface border border-outline-variant text-navy font-semibold">Out of Stock (1)</button>
        <button type="button" class="min-h-[40px] px-3 rounded-full bg-surface border border-outline-variant text-navy font-semibold">On Offer (2)</button>
      </div>
      <button id="m-apply-filter" type="button" class="min-h-[44px] rounded-lg bg-gold text-on-gold text-xs font-bold">Apply Filter</button>
    </div>
  </div>

  <!-- Sort Bottom Sheet -->
  <div id="m-sort-sheet" class="hidden fixed inset-0 z-50 flex items-end bg-navy/60" role="dialog" aria-modal="true" aria-label="Sort Wishlist">
    <div class="bg-surface-card w-full rounded-t-2xl p-4 flex flex-col gap-2">
      <div class="flex items-center justify-between border-b border-outline-variant pb-2">
        <h2 class="font-headline text-base font-bold text-navy">Sort By</h2>
        <button id="m-close-sort" type="button" aria-label="Close" class="w-10 h-10 rounded-full hover:bg-surface flex items-center justify-center text-navy"><span class="material-symbols-outlined text-[20px]">close</span></button>
      </div>
      <button type="button" class="m-sort-opt min-h-[44px] px-3 rounded-lg bg-gold-soft text-navy text-xs font-bold text-left">Recently Added</button>
      <button type="button" class="m-sort-opt min-h-[44px] px-3 rounded-lg hover:bg-surface text-navy text-xs font-semibold text-left">Price: Low to High</button>
      <button type="button" class="m-sort-opt min-h-[44px] px-3 rounded-lg hover:bg-surface text-navy text-xs font-semibold text-left">Price: High to Low</button>
      <button type="button" class="m-sort-opt min-h-[44px] px-3 rounded-lg hover:bg-surface text-navy text-xs font-semibold text-left">Highest Discount</button>
    </div>
  </div>

  <!-- Share Wishlist Bottom Sheet -->
  <div id="m-share-sheet" class="hidden fixed inset-0 z-50 flex items-end bg-navy/60" role="dialog" aria-modal="true" aria-label="Share Wishlist">
    <div class="bg-surface-card w-full rounded-t-2xl p-4 flex flex-col gap-3">
      <div class="flex items-center justify-between border-b border-outline-variant pb-2">
        <h2 class="font-headline text-base font-bold text-navy">Share Wishlist</h2>
        <button id="m-close-share" type="button" aria-label="Close" class="w-10 h-10 rounded-full hover:bg-surface flex items-center justify-center text-navy"><span class="material-symbols-outlined text-[20px]">close</span></button>
      </div>
      <div class="grid grid-cols-2 gap-2">
        <button id="m-copy-link" type="button" class="min-h-[44px] rounded-lg border border-navy text-navy text-xs font-bold">Copy Share Link</button>
        <a href="https://wa.me/?text=Check%20out%20my%20RR%20Enterprises%20wishlist" target="_blank" rel="noopener noreferrer" class="min-h-[44px] rounded-lg bg-whatsapp text-on-whatsapp text-xs font-bold flex items-center justify-center gap-1">
          <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chat</span>
          <span>WhatsApp</span>
        </a>
      </div>
    </div>
  </div>

  <!-- Toast with Undo -->
  <div id="m-toast" class="hidden fixed bottom-20 inset-x-3 z-50 bg-navy text-on-navy px-4 py-3 rounded-xl shadow-xl flex items-center justify-between gap-3 border border-gold/40">
    <span id="m-toast-msg" class="text-xs font-semibold">Moved to Cart</span>
    <button id="m-toast-undo" type="button" class="text-xs font-bold text-gold underline shrink-0">Undo</button>
  </div>

  <script data-stitch-original-script="abaf0e03c908c48b===../../images/cat_epaulettes.jpg|||c8c8faeba40e05e2===../../images/cat_indian_navy_cap.jpg|||9cca6dc7bcee6a46===../../images/prod_shoes_white.jpg|||dbb103b828e50392===../../images/cat_shoes_black.jpg">
    (function () {
      const bottomNav = document.getElementById('m-bottom-nav');
      const drawer = document.getElementById('mobile-drawer');
      const itemSheet = document.getElementById('m-item-sheet');
      const filterSheet = document.getElementById('m-filter-sheet');
      const sortSheet = document.getElementById('m-sort-sheet');
      const shareSheet = document.getElementById('m-share-sheet');
      const searchInput = document.getElementById('m-search-input');

      function syncBottomNav() {
        const anyOpen = !drawer.classList.contains('hidden') ||
          !itemSheet.classList.contains('hidden') ||
          !filterSheet.classList.contains('hidden') ||
          !sortSheet.classList.contains('hidden') ||
          !shareSheet.classList.contains('hidden') ||
          document.activeElement === searchInput;
        bottomNav.classList.toggle('hidden', anyOpen);
      }

      document.getElementById('mobile-menu-open').addEventListener('click', () => { drawer.classList.remove('hidden'); syncBottomNav(); });
      document.getElementById('mobile-menu-close').addEventListener('click', () => { drawer.classList.add('hidden'); syncBottomNav(); });
      document.getElementById('mobile-drawer-backdrop').addEventListener('click', () => { drawer.classList.add('hidden'); syncBottomNav(); });
      document.getElementById('m-bottom-search').addEventListener('click', () => { searchInput.focus(); syncBottomNav(); });
      searchInput.addEventListener('focus', syncBottomNav);
      searchInput.addEventListener('blur', syncBottomNav);

      const items = [
        { title: 'Merchant Navy Captain Epaulettes', img: 'https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV', price: '₹1,279', mrp: '₹1,599', stock: 'In Stock', stockClass: 'text-rating-green', variant: 'Navy & Gold · Standard · Slip-On · 1 Pair', drop: 'Price dropped since you saved (₹1,450 → ₹1,279)', oos: false },
        { title: 'Indian Navy Officer Peak Cap', img: 'https://lh3.googleusercontent.com/aida/ALJJyrBaVurEUrccfKO2FGyyzG-kOqotxvs9SooCngNMa2cSHZ3jy6CS-DGPl4ABarDktY1fgQ35ObDcsdJNiCWIG_JHuEOR-UytrhO5xcmcIyhaYnlIcvjfqQEO-LvbAKrpNpGEzWeuJZiZsA7XbDfSsKlgDcRnj_VCyqs68fgQ1H3C493wv7_V1RnNu6Xn8NBY_hQ8KKSRFKji7MVmQMWPpV48NhJk7U7kDW6lUAsBbjB4-e-cW-tA0qMPkBN4GZI', price: '₹1,399', mrp: '₹1,650', stock: 'Low Stock', stockClass: 'text-amber', variant: 'White · Size 58 cm · 1 Unit', drop: '', oos: false },
        { title: 'White Parade Oxford Shoes', img: 'https://lh3.googleusercontent.com/aida/ALJJyrATUDeqvMI0ouHUiMUFLKGYDEmFmtSuNL1BObWz-2hL96llo4suHr_-i1weR7BezXu73nqilU6gfFmmxpIHNH8OWpliCjwsofcs2snAtp-TiVRnqUjMlEs_VBRS_Weu99Iq2uQsJvzhXVawAantwBSRRCN6AqSX_aaFRuFexV3IpOCpYYGIbE-DLYH2MagWapmnJwg9noA-OyiP4IQfkhBihxSLdNzxHpW6qxkZdq7HJVgp9Czzj2xQkKRO', price: '₹2,199', mrp: '', stock: 'In Stock', stockClass: 'text-rating-green', variant: 'White · UK 9 · 1 Pair', drop: '', oos: false },
        { title: 'Black Leather Parade Shoes', img: 'https://lh3.googleusercontent.com/aida/ALJJyrAz-O-UCmhiihkUrRzmLYB7gtYFpVb_SN2DUnE-tr6-rlJMoDtvKBdpfxNwL-DJ2cAWfumPRJ7UCrAR8kOVMvf8WXltORUclKWALeyElRoosQpE8Ocs1JR5uj0cRyNjat_z22FAzDU0C7Iiz2tudueXs-xdDvCZJFhcqsjWnSRvUPLMb43Bglt48jNTsj28F_-LcukkBZVLRs1G80_Svn6VGVu92Fyv-5lODpWu0l3-0JhBsdrSUHG4nHk', price: '₹2,499', mrp: '', stock: 'Out of Stock', stockClass: 'text-error', variant: 'Black · UK 8 · 1 Pair', drop: '', oos: true },
      ];

      document.querySelectorAll('.m-w-card').forEach((card) => {
        card.addEventListener('click', (e) => {
          if (e.target.classList.contains('m-card-cb')) return;
          const d = items[Number(card.dataset.item)];
          document.getElementById('s-img').src = d.img;
          document.getElementById('s-title').textContent = d.title;
          document.getElementById('s-price').textContent = d.price;
          document.getElementById('s-mrp').textContent = d.mrp;
          const st = document.getElementById('s-stock');
          st.textContent = d.stock;
          st.className = 'text-[11px] font-bold ml-1 ' + d.stockClass;
          document.getElementById('s-variant').textContent = d.variant;
          const drop = document.getElementById('s-drop-tag');
          drop.textContent = d.drop;
          drop.classList.toggle('hidden', !d.drop);
          document.getElementById('s-edit-panel').classList.add('hidden');
          document.getElementById('s-actions-instock').classList.toggle('hidden', d.oos);
          document.getElementById('s-actions-oos').classList.toggle('hidden', !d.oos);
          itemSheet.classList.remove('hidden');
          syncBottomNav();
        });
      });

      document.getElementById('m-close-item').addEventListener('click', () => { itemSheet.classList.add('hidden'); syncBottomNav(); });
      document.getElementById('s-toggle-edit').addEventListener('click', () => { document.getElementById('s-edit-panel').classList.toggle('hidden'); });
      document.getElementById('s-save-variant').addEventListener('click', () => {
        document.getElementById('s-edit-panel').classList.add('hidden');
        showToast('Variant updated');
      });

      document.getElementById('m-open-filter').addEventListener('click', () => { filterSheet.classList.remove('hidden'); syncBottomNav(); });
      document.getElementById('m-close-filter').addEventListener('click', () => { filterSheet.classList.add('hidden'); syncBottomNav(); });
      document.getElementById('m-apply-filter').addEventListener('click', () => { filterSheet.classList.add('hidden'); syncBottomNav(); });

      document.getElementById('m-open-sort').addEventListener('click', () => { sortSheet.classList.remove('hidden'); syncBottomNav(); });
      document.getElementById('m-close-sort').addEventListener('click', () => { sortSheet.classList.add('hidden'); syncBottomNav(); });
      document.querySelectorAll('.m-sort-opt').forEach((b) => b.addEventListener('click', () => { sortSheet.classList.add('hidden'); syncBottomNav(); }));

      document.getElementById('m-open-share').addEventListener('click', () => { shareSheet.classList.remove('hidden'); syncBottomNav(); });
      document.getElementById('m-close-share').addEventListener('click', () => { shareSheet.classList.add('hidden'); syncBottomNav(); });
      document.getElementById('s-share-btn').addEventListener('click', () => { itemSheet.classList.add('hidden'); shareSheet.classList.remove('hidden'); syncBottomNav(); });
      document.getElementById('m-copy-link').addEventListener('click', () => { shareSheet.classList.add('hidden'); syncBottomNav(); showToast('Wishlist link copied'); });

      const toast = document.getElementById('m-toast');
      const toastMsg = document.getElementById('m-toast-msg');
      function showToast(msg) {
        toastMsg.textContent = msg;
        toast.classList.remove('hidden');
        setTimeout(() => toast.classList.add('hidden'), 3500);
      }
      document.getElementById('m-toast-undo').addEventListener('click', () => toast.classList.add('hidden'));
      document.getElementById('s-move-cart').addEventListener('click', () => { itemSheet.classList.add('hidden'); syncBottomNav(); showToast('Moved to Cart'); });
      document.getElementById('s-remove-btn').addEventListener('click', () => { itemSheet.classList.add('hidden'); syncBottomNav(); showToast('Removed from Wishlist'); });
      document.getElementById('s-remove-oos').addEventListener('click', () => { itemSheet.classList.add('hidden'); syncBottomNav(); showToast('Removed from Wishlist'); });
      document.getElementById('s-notify-btn').addEventListener('click', () => { itemSheet.classList.add('hidden'); syncBottomNav(); showToast('Restock alert enabled'); });
      document.getElementById('m-bulk-move').addEventListener('click', () => showToast('2 items moved to Cart'));
      document.getElementById('m-bulk-remove').addEventListener('click', () => showToast('2 items removed'));

      const bulkBar = document.getElementById('m-bulk-bar');
      function setSelectMode(on) {
        document.querySelectorAll('.m-card-cb').forEach((cb) => cb.classList.toggle('hidden', !on));
        document.querySelectorAll('.m-disc-badge').forEach((b) => b.classList.toggle('hidden', on));
        bulkBar.classList.toggle('hidden', !on);
      }
      document.getElementById('m-toggle-select').addEventListener('click', () => {
        setSelectMode(bulkBar.classList.contains('hidden'));
      });
      document.getElementById('m-clear-select').addEventListener('click', () => setSelectMode(false));

      function applyState(state) {
        document.querySelectorAll('.m-state-btn').forEach((btn) => {
          const active = btn.dataset.state === state;
          btn.classList.toggle('bg-navy', active);
          btn.classList.toggle('text-on-navy', active);
          btn.classList.toggle('bg-surface-card', !active);
          btn.classList.toggle('text-navy', !active);
        });
        document.getElementById('m-guest-banner').classList.toggle('hidden', state !== 'guest');
        document.getElementById('m-error-banner').classList.toggle('hidden', state !== 'error');
        document.getElementById('m-skeleton-section').classList.toggle('hidden', state !== 'loading');
        document.getElementById('m-empty-state').classList.toggle('hidden', state !== 'empty');
        const showGrid = state !== 'loading' && state !== 'empty';
        document.getElementById('m-grid-section').classList.toggle('hidden', !showGrid);
        document.getElementById('m-summary-strip').classList.toggle('hidden', !showGrid);
        document.getElementById('m-toolbar').classList.toggle('hidden', !showGrid);
        setSelectMode(state === 'bulk');
      }
      document.querySelectorAll('.m-state-btn').forEach((btn) => btn.addEventListener('click', () => applyState(btn.dataset.state)));
      document.getElementById('m-retry-btn').addEventListener('click', () => applyState('saved'));
    })();
  </script>


</body></html>