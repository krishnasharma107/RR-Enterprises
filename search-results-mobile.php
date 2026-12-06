<?php $pageTitle = 'Search Results for &#34;Epaulettes&#34; — RR Enterprises'; ?>
<?php include __DIR__ . '/includes/storefront/head-shared-1.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-24 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">

    <!-- Compact Mobile Header -->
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
          <a href="wishlist.php" aria-label="Wishlist" class="inline-flex items-center justify-center w-10 h-10 rounded-full text-navy hover:bg-surface">
            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">favorite_border</span>
          </a>
          <a href="account.php" aria-label="Account" class="inline-flex items-center justify-center w-10 h-10 rounded-full text-navy hover:bg-surface">
            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">person</span>
          </a>
          <a href="cart.php" aria-label="Shopping Cart" class="relative inline-flex items-center justify-center w-10 h-10 rounded-full text-navy hover:bg-surface">
            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">shopping_cart</span>
            <span class="absolute top-1 right-1 min-w-4 h-4 px-1 rounded-full bg-gold text-on-gold font-label text-[10px] font-bold flex items-center justify-center tabular-nums">2</span>
          </a>
        </div>
      </div>

      <!-- Prominent Search Bar (No microphone) -->
      <div class="px-3 pb-2.5 relative">
        <form action="search.php" method="GET" role="search" class="relative w-full">
          <div class="flex items-center bg-surface border border-navy rounded-full px-3 py-1 focus-within:ring-2 focus-within:ring-gold">
            <span class="material-symbols-outlined text-navy text-[20px] mr-2 shrink-0" aria-hidden="true">search</span>
            <input id="m-search-input" name="q" type="search" value="Epaulettes" aria-label="Search epaulettes, caps, belts, ranks and more" placeholder="Search epaulettes, caps, belts, ranks and more..." autocomplete="off" class="w-full border-0 bg-transparent text-[13px] text-navy placeholder:text-on-surface-variant focus:ring-0 p-1.5">
            <button id="m-search-clear" type="button" aria-label="Clear search" class="inline-flex items-center justify-center w-8 h-8 rounded-full text-on-surface-variant shrink-0">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
            </button>
            <button type="submit" aria-label="Submit search" class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-gold text-on-gold shrink-0 ml-1">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
            </button>
          </div>
        </form>

        <!-- Full-Width Mobile Live Suggestions Panel -->
        <div id="m-suggestions-panel" class="hidden absolute left-0 right-0 top-full bg-surface-card border-b border-outline-variant shadow-xl z-40 px-3 py-3 flex flex-col gap-2.5">
          <div class="flex items-center justify-between text-xs">
            <span class="font-bold text-navy uppercase">Suggestions</span>
            <button id="m-close-sugg" type="button" class="text-xs font-bold text-navy underline">Close</button>
          </div>
          <div class="flex flex-col divide-y divide-outline-variant">
            <a href="product.php" class="py-2 flex items-center justify-between gap-2.5">
              <div class="flex items-center gap-2.5 min-w-0">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Captain Epaulettes" class="w-9 h-9 rounded object-cover">
                <span class="text-xs text-navy truncate">Merchant Navy Captain <mark class="bg-gold-soft text-navy font-bold px-0.5 rounded">Epaulettes</mark></span>
              </div>
              <span class="text-xs font-bold text-navy tabular-nums">₹1,279</span>
            </a>
            <a href="product.php" class="py-2 flex items-center justify-between gap-2.5">
              <div class="flex items-center gap-2.5 min-w-0">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Chief Engineer Epaulettes" class="w-9 h-9 rounded object-cover">
                <span class="text-xs text-navy truncate">Chief Engineer 4-Stripe <mark class="bg-gold-soft text-navy font-bold px-0.5 rounded">Epaulettes</mark></span>
              </div>
              <span class="text-xs font-bold text-navy tabular-nums">₹1,199</span>
            </a>
            <a href="product.php" class="py-2 flex items-center justify-between gap-2.5">
              <div class="flex items-center gap-2.5 min-w-0">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Indian Navy Commander Epaulettes" class="w-9 h-9 rounded object-cover">
                <span class="text-xs text-navy truncate">Indian Navy Commander <mark class="bg-gold-soft text-navy font-bold px-0.5 rounded">Epaulettes</mark></span>
              </div>
              <span class="text-xs font-bold text-navy tabular-nums">₹1,099</span>
            </a>
          </div>
          <div class="flex flex-wrap gap-1.5 pt-1 border-t border-outline-variant">
            <span class="text-[11px] font-bold text-navy w-full">Popular Searches</span>
            <a href="search.php?q=Captain+Epaulettes" class="px-2 py-1 rounded-full bg-surface border border-outline-variant text-[11px] text-navy">Captain Epaulettes</a>
            <a href="search.php?q=Indian+Navy" class="px-2 py-1 rounded-full bg-surface border border-outline-variant text-[11px] text-navy">Indian Navy</a>
            <a href="search.php?q=Officer+Caps" class="px-2 py-1 rounded-full bg-surface border border-outline-variant text-[11px] text-navy">Officer Caps</a>
          </div>
        </div>
      </div>
    </header>

    <!-- Mobile Drawer -->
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
            <li><a href="search.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg bg-navy text-on-navy font-title text-[14px] font-semibold">Search Products</a></li>
            <li><a href="track_order.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Track Order</a></li>
          </ul>
        </div>
      </nav>
    </div>

    <main id="m-search-app" data-search-endpoint="api/search.php" class="flex-1 flex flex-col gap-3.5">

      <!-- Heading, Count, Spelling Correction & State Pills -->
      <section class="bg-surface-card border-b border-outline-variant px-3 py-3 flex flex-col gap-2">
        <div class="flex items-center justify-between text-[11px] text-on-surface-variant">
          <span>Home &gt; <strong class="text-navy">Search Results</strong></span>
          <a href="search.php" class="font-bold text-navy underline">Clear</a>
        </div>
        <p class="text-[11px] text-on-surface-variant">Did you mean: <a href="search.php?q=Epaulettes" class="font-bold text-navy underline">Epaulettes</a>?</p>
        <div class="flex items-baseline justify-between gap-2">
          <h1 class="font-headline text-base font-bold text-navy">Results for &#34;Epaulettes&#34;</h1>
          <span class="text-xs font-semibold text-on-surface-variant tabular-nums shrink-0">24 found</span>
        </div>
        <div class="flex items-center gap-1.5 overflow-x-auto pb-0.5">
          <button type="button" data-msstate="results" class="ms-state-btn shrink-0 px-2.5 py-1 rounded-lg bg-navy text-on-navy text-[11px] font-semibold">Results</button>
          <button type="button" data-msstate="suggestions" class="ms-state-btn shrink-0 px-2.5 py-1 rounded-lg bg-surface border border-outline-variant text-navy text-[11px] font-semibold">Suggestions</button>
          <button type="button" data-msstate="loading" class="ms-state-btn shrink-0 px-2.5 py-1 rounded-lg bg-surface border border-outline-variant text-navy text-[11px] font-semibold">Loading</button>
          <button type="button" data-msstate="empty" class="ms-state-btn shrink-0 px-2.5 py-1 rounded-lg bg-surface border border-outline-variant text-navy text-[11px] font-semibold">No Results</button>
          <button type="button" data-msstate="error" class="ms-state-btn shrink-0 px-2.5 py-1 rounded-lg bg-surface border border-outline-variant text-navy text-[11px] font-semibold">Error</button>
        </div>
      </section>

      <!-- Filter & Sort Toolbar + Active Chips -->
      <section class="px-3 flex flex-col gap-2">
        <div class="grid grid-cols-2 gap-2">
          <button id="m-open-filter" type="button" class="min-h-[44px] rounded-xl bg-surface-card border border-outline-variant text-navy font-title text-xs font-bold flex items-center justify-center gap-1.5 shadow-sm">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">tune</span>
            <span>Filter (2)</span>
          </button>
          <button id="m-open-sort" type="button" class="min-h-[44px] rounded-xl bg-surface-card border border-outline-variant text-navy font-title text-xs font-bold flex items-center justify-center gap-1.5 shadow-sm">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">sort</span>
            <span>Sort: Relevance</span>
          </button>
        </div>

        <div class="flex items-center gap-1.5 overflow-x-auto text-[11px]">
          <span class="shrink-0 px-2.5 py-1 rounded-full bg-gold-soft text-navy font-semibold">Merchant Navy ×</span>
          <span class="shrink-0 px-2.5 py-1 rounded-full bg-gold-soft text-navy font-semibold">Epaulettes ×</span>
          <button type="button" class="shrink-0 text-navy font-bold underline px-1">Clear All</button>
        </div>
      </section>

      <!-- Error Banner -->
      <section id="m-s-error" class="hidden px-3" role="alert">
        <div class="bg-surface-card border border-error rounded-xl p-4 flex items-center justify-between gap-2">
          <p class="text-xs font-semibold text-error">Network error loading search results.</p>
          <button type="button" class="min-h-[40px] px-3 rounded-lg bg-gold text-on-gold text-xs font-bold">Retry</button>
        </div>
      </section>

      <!-- 7. COMPACT 3-COLUMN Mobile Product Grid -->
      <section id="m-results-grid" class="px-3 grid grid-cols-3 gap-2">
        <!-- Card 1 -->
        <a href="product.php" class="bg-surface-card border border-outline-variant rounded-lg p-1.5 flex flex-col gap-1 shadow-sm">
          <div class="relative aspect-square rounded overflow-hidden bg-surface">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Captain Epaulettes" class="w-full h-full object-cover">
            <span class="absolute top-1 left-1 px-1 py-0.5 rounded bg-error text-on-error text-[9px] font-bold">20%</span>
            <span class="material-symbols-outlined text-navy text-[14px] absolute top-1 right-1 bg-surface-card/90 rounded-full p-0.5" aria-hidden="true">favorite_border</span>
          </div>
          <p class="text-[12px] font-medium text-navy leading-tight line-clamp-2 overflow-hidden">Merchant Navy Captain Epaulettes</p>
          <div class="flex items-center gap-1">
            <span class="px-1 py-0.5 rounded bg-rating-green text-on-rating-green text-[9px] font-bold tabular-nums">4.8★</span>
          </div>
          <div class="flex items-baseline gap-1 mt-auto">
            <span class="text-[13px] font-bold text-navy tabular-nums">₹1,279</span>
            <span class="text-[10px] text-on-surface-variant line-through tabular-nums">₹1,599</span>
          </div>
        </a>

        <!-- Card 2 -->
        <a href="product.php" class="bg-surface-card border border-outline-variant rounded-lg p-1.5 flex flex-col gap-1 shadow-sm">
          <div class="relative aspect-square rounded overflow-hidden bg-surface">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Chief Engineer Epaulettes" class="w-full h-full object-cover">
            <span class="absolute top-1 left-1 px-1 py-0.5 rounded bg-error text-on-error text-[9px] font-bold">15%</span>
            <span class="material-symbols-outlined text-navy text-[14px] absolute top-1 right-1 bg-surface-card/90 rounded-full p-0.5" aria-hidden="true">favorite_border</span>
          </div>
          <p class="text-[12px] font-medium text-navy leading-tight line-clamp-2 overflow-hidden">Chief Engineer 4-Stripe Epaulettes</p>
          <div class="flex items-center gap-1">
            <span class="px-1 py-0.5 rounded bg-rating-green text-on-rating-green text-[9px] font-bold tabular-nums">4.7★</span>
          </div>
          <div class="flex items-baseline gap-1 mt-auto">
            <span class="text-[13px] font-bold text-navy tabular-nums">₹1,199</span>
            <span class="text-[10px] text-on-surface-variant line-through tabular-nums">₹1,410</span>
          </div>
        </a>

        <!-- Card 3 -->
        <a href="product.php" class="bg-surface-card border border-outline-variant rounded-lg p-1.5 flex flex-col gap-1 shadow-sm">
          <div class="relative aspect-square rounded overflow-hidden bg-surface">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Commander Epaulettes" class="w-full h-full object-cover">
            <span class="material-symbols-outlined text-navy text-[14px] absolute top-1 right-1 bg-surface-card/90 rounded-full p-0.5" aria-hidden="true">favorite_border</span>
          </div>
          <p class="text-[12px] font-medium text-navy leading-tight line-clamp-2 overflow-hidden">Indian Navy Commander Epaulettes</p>
          <div class="flex items-center gap-1">
            <span class="px-1 py-0.5 rounded bg-rating-green text-on-rating-green text-[9px] font-bold tabular-nums">4.9★</span>
          </div>
          <div class="flex items-baseline gap-1 mt-auto">
            <span class="text-[13px] font-bold text-navy tabular-nums">₹1,099</span>
          </div>
        </a>

        <!-- Card 4 -->
        <a href="product.php" class="bg-surface-card border border-outline-variant rounded-lg p-1.5 flex flex-col gap-1 shadow-sm">
          <div class="relative aspect-square rounded overflow-hidden bg-surface">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Second Officer Epaulettes" class="w-full h-full object-cover">
            <span class="material-symbols-outlined text-navy text-[14px] absolute top-1 right-1 bg-surface-card/90 rounded-full p-0.5" aria-hidden="true">favorite_border</span>
          </div>
          <p class="text-[12px] font-medium text-navy leading-tight line-clamp-2 overflow-hidden">Second Officer 2-Stripe Epaulettes</p>
          <div class="flex items-center gap-1">
            <span class="px-1 py-0.5 rounded bg-rating-green text-on-rating-green text-[9px] font-bold tabular-nums">4.6★</span>
          </div>
          <div class="flex items-baseline gap-1 mt-auto">
            <span class="text-[13px] font-bold text-navy tabular-nums">₹899</span>
          </div>
        </a>

        <!-- Card 5 -->
        <a href="product.php" class="bg-surface-card border border-outline-variant rounded-lg p-1.5 flex flex-col gap-1 shadow-sm">
          <div class="relative aspect-square rounded overflow-hidden bg-surface">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrDFfyyPPSQpuzouwLg23ZdTO37Hyz4VPYu9ei0CbBtHtB09LAw_JxIQD0bnHZcmLPCFoTesU-N-Bf_yKaYvF6uWM39A7MFfzH2h-nsUCB0QQl9WxwdFxEMlolXaWV8UxGJVQK3jAZtezpCvCXPZqvqegNbuRQ71PZPgZRvPuBzQHX2wW1jnajSZShsXlNvcu3MGMexQ6y2GVatmhZPNQJsw-xAl1db15MF-lXhEKICUKl9XgHs" alt="Army Captain Stars" class="w-full h-full object-cover">
            <span class="material-symbols-outlined text-navy text-[14px] absolute top-1 right-1 bg-surface-card/90 rounded-full p-0.5" aria-hidden="true">favorite_border</span>
          </div>
          <p class="text-[12px] font-medium text-navy leading-tight line-clamp-2 overflow-hidden">Indian Army Captain Rank Set</p>
          <div class="flex items-center gap-1">
            <span class="px-1 py-0.5 rounded bg-rating-green text-on-rating-green text-[9px] font-bold tabular-nums">4.7★</span>
          </div>
          <div class="flex items-baseline gap-1 mt-auto">
            <span class="text-[13px] font-bold text-navy tabular-nums">₹749</span>
          </div>
        </a>

        <!-- Card 6 (Out of Stock) -->
        <a href="product.php" class="bg-surface-card border border-outline-variant rounded-lg p-1.5 flex flex-col gap-1 shadow-sm">
          <div class="relative aspect-square rounded overflow-hidden bg-surface">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Cadet Epaulettes" class="w-full h-full object-cover grayscale opacity-70">
            <span class="absolute bottom-1 left-1 right-1 text-center py-0.5 rounded bg-navy/90 text-on-navy text-[9px] font-bold">Out of Stock</span>
          </div>
          <p class="text-[12px] font-medium text-navy leading-tight line-clamp-2 overflow-hidden">Deck Cadet Single Epaulettes</p>
          <div class="flex items-center gap-1">
            <span class="px-1 py-0.5 rounded bg-rating-green text-on-rating-green text-[9px] font-bold tabular-nums">4.6★</span>
          </div>
          <div class="flex items-baseline gap-1 mt-auto">
            <span class="text-[13px] font-bold text-navy tabular-nums">₹649</span>
          </div>
        </a>
      </section>

      <!-- Mobile Skeleton Loading -->
      <section id="m-skeleton-grid" class="hidden px-3 grid grid-cols-3 gap-2">
        <div class="bg-surface-card border border-outline-variant rounded-lg p-1.5 flex flex-col gap-1.5 animate-pulse"><div class="aspect-square bg-surface rounded"></div><div class="h-3 bg-surface rounded"></div><div class="h-3 bg-surface rounded w-2/3"></div></div>
        <div class="bg-surface-card border border-outline-variant rounded-lg p-1.5 flex flex-col gap-1.5 animate-pulse"><div class="aspect-square bg-surface rounded"></div><div class="h-3 bg-surface rounded"></div><div class="h-3 bg-surface rounded w-2/3"></div></div>
        <div class="bg-surface-card border border-outline-variant rounded-lg p-1.5 flex flex-col gap-1.5 animate-pulse"><div class="aspect-square bg-surface rounded"></div><div class="h-3 bg-surface rounded"></div><div class="h-3 bg-surface rounded w-2/3"></div></div>
      </section>

      <!-- Mobile No Results -->
      <section id="m-no-results" class="hidden px-3">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-6 text-center flex flex-col items-center gap-2.5">
          <span class="material-symbols-outlined text-navy text-[32px]" aria-hidden="true">search_off</span>
          <h2 class="font-headline text-base font-bold text-navy">No Products Found</h2>
          <p class="text-xs text-on-surface-variant">Check spelling, try a broader term, or clear active filters.</p>
          <div class="flex gap-2 pt-1">
            <button type="button" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold text-xs font-bold">Clear Filters</button>
            <a href="categories.php" class="min-h-[44px] px-4 rounded-lg border border-navy text-navy text-xs font-bold inline-flex items-center">Browse Categories</a>
          </div>
        </div>
      </section>

      <!-- 10. Load More Button -->
      <div id="m-load-more-wrap" class="px-3">
        <button type="button" class="w-full min-h-[48px] rounded-xl border border-navy bg-surface-card text-navy font-title text-xs font-bold">Load More Results</button>
      </div>

      <!-- 9. Can't Find What You're Looking For? Navy Banner (Inline WhatsApp, no floating button) -->
      <section class="px-3">
        <div class="bg-navy text-on-navy rounded-xl p-4 flex flex-col gap-3">
          <div>
            <h2 class="font-headline text-sm font-bold text-gold">Can&#39;t Find What You&#39;re Looking For?</h2>
            <p class="text-xs text-on-navy/85 mt-0.5">Contact us for custom rank accessories and bulk uniform requirements.</p>
          </div>
          <div class="grid grid-cols-2 gap-2">
            <a href="contact.php?type=bulk-order" class="min-h-[44px] rounded-lg bg-gold text-on-gold font-title text-xs font-bold flex items-center justify-center text-center px-2">Custom Enquiry</a>
            <a href="https://wa.me/919999999999" target="_blank" rel="noopener noreferrer" class="min-h-[44px] rounded-lg bg-whatsapp text-on-whatsapp font-title text-xs font-bold flex items-center justify-center gap-1">
              <span class="material-symbols-outlined text-[15px]" aria-hidden="true">chat</span>
              <span>WhatsApp</span>
            </a>
          </div>
        </div>
      </section>

      <!-- Recently Viewed (Compact 3-col) -->
      <section class="px-3 flex flex-col gap-2">
        <h2 class="font-headline text-sm font-bold text-navy">Recently Viewed</h2>
        <div class="grid grid-cols-3 gap-2">
          <a href="product.php" class="bg-surface-card border border-outline-variant rounded-lg p-1.5 flex flex-col gap-1">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrAaMy28-7IVNhfgn5jgXrUpeNYX2zog7PNvKt6Rl_QY-m5M3Of1afEVOGAto6QqG6f7aX4wy2xua8o346ICLf-W94xNsfnij2FOiYYVVFvlHjC65ak6JqAzXN7h6h9hqckN9lVXotE3ZMz4qFhxnn4huP04fMzOGw2p4ctCtMV-dotR7cD8sggHRHl8-oWZ68ckqXuqxNZ_JqJF_rlJihL6Wun4OfcgCsU-rF_PuLz9c5k89bN_Bz56ap32YD0JJQ" alt="Merchant Navy Peak Cap" class="aspect-square rounded object-cover">
            <p class="text-[11px] font-medium text-navy truncate">Merchant Navy Cap</p>
            <p class="text-[12px] font-bold text-navy tabular-nums">₹1,450</p>
          </a>
          <a href="product.php" class="bg-surface-card border border-outline-variant rounded-lg p-1.5 flex flex-col gap-1">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrDsluQrgRiFFJOLi5f2doui5h7CbyKm7yqQ643853dWYYiXide0BnpouieFDxCcKmft-DTcHZAiPTUOVaJmw_8oOKkAt3bDXgJfYwN1L4zTMVPaZRiHgm3Ejyd722I4IOvkgBWZPb273CxPhx5WNudNMEFz5lNPVqvMRwVklql5kxPNb4sV-5BthWmAuRM9uxveEbysfN3N5c_COqW5t-gUMShk4ihQirKUBASYeTfk1Cv_" alt="Brass Anchor Belt" class="aspect-square rounded object-cover">
            <p class="text-[11px] font-medium text-navy truncate">Brass Anchor Belt</p>
            <p class="text-[12px] font-bold text-navy tabular-nums">₹899</p>
          </a>
        </div>
      </section>
    </main>

    <!-- Mobile Navy Footer -->
    <?php include __DIR__ . '/includes/storefront/footer-mobile-1.php'; ?>


    <!-- Fixed 5-Tab Mobile Bottom Navigation (Shop highlighted gold; hides on keyboard/filter drawer) -->
    <nav id="m-bottom-nav" aria-label="Primary Mobile Navigation" style="padding-bottom: env(safe-area-inset-bottom, 0px);" class="fixed bottom-0 inset-x-0 z-50 bg-navy text-on-navy border-t border-gold/40 shadow-lg">
      <div class="grid grid-cols-5">
        <a href="index.php" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy hover:text-gold">
          <span class="material-symbols-outlined text-[22px]" aria-hidden="true">home</span>
          <span class="font-label text-[11px] font-medium">Home</span>
        </a>
        <a href="categories.php" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-gold">
          <span class="material-symbols-outlined text-[22px]" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">storefront</span>
          <span class="font-label text-[11px] font-semibold">Shop</span>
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

  <!-- Mobile Filter Bottom Sheet -->
  <div id="m-filter-sheet" class="hidden fixed inset-0 z-50 flex items-end bg-navy/60" role="dialog" aria-modal="true" aria-label="Filter Products">
    <div class="bg-surface-card w-full rounded-t-2xl p-4 flex flex-col gap-3 max-h-[707px] overflow-y-auto" data-stitch-vh="max-h-[707px]===max-h-[80vh]">
      <div class="flex items-center justify-between border-b border-outline-variant pb-2">
        <h2 class="font-headline text-base font-bold text-navy">Filters</h2>
        <button id="m-close-filter" type="button" aria-label="Close filters" class="w-10 h-10 rounded-full hover:bg-surface flex items-center justify-center text-navy"><span class="material-symbols-outlined text-[20px]">close</span></button>
      </div>
      <div class="flex flex-col gap-2 text-xs text-navy">
        <p class="font-bold">Service</p>
        <label class="inline-flex items-center gap-2"><input type="checkbox" checked class="rounded border-outline-variant text-gold">Merchant Navy (14)</label>
        <label class="inline-flex items-center gap-2"><input type="checkbox" class="rounded border-outline-variant text-gold">Indian Navy (6)</label>
        <label class="inline-flex items-center gap-2"><input type="checkbox" class="rounded border-outline-variant text-gold">Indian Army (4)</label>
      </div>
      <div class="flex gap-2 pt-2 border-t border-outline-variant">
        <button type="button" class="min-h-[44px] px-4 rounded-lg border border-navy text-navy text-xs font-bold">Clear All</button>
        <button id="m-apply-filter" type="button" class="flex-1 min-h-[44px] rounded-lg bg-gold text-on-gold text-xs font-bold">Show 24 Results</button>
      </div>
    </div>
  </div>

  <script>
    (function () {
      var drawer = document.getElementById('mobile-drawer');
      var bottomNav = document.getElementById('m-bottom-nav');
      var filterSheet = document.getElementById('m-filter-sheet');
      var suggPanel = document.getElementById('m-suggestions-panel');
      var sInput = document.getElementById('m-search-input');

      document.getElementById('mobile-menu-open').addEventListener('click', function () { drawer.classList.remove('hidden'); });
      document.getElementById('mobile-menu-close').addEventListener('click', function () { drawer.classList.add('hidden'); });
      document.getElementById('mobile-drawer-backdrop').addEventListener('click', function () { drawer.classList.add('hidden'); });
      document.getElementById('m-bottom-search').addEventListener('click', function () { sInput.focus(); });
      document.getElementById('m-search-clear').addEventListener('click', function () { sInput.value = ''; sInput.focus(); });

      sInput.addEventListener('focus', function () {
        suggPanel.classList.remove('hidden');
        bottomNav.classList.add('hidden');
      });
      sInput.addEventListener('blur', function () {
        bottomNav.classList.remove('hidden');
      });
      document.getElementById('m-close-sugg').addEventListener('click', function () {
        suggPanel.classList.add('hidden');
        bottomNav.classList.remove('hidden');
      });

      document.getElementById('m-open-filter').addEventListener('click', function () {
        filterSheet.classList.remove('hidden');
        bottomNav.classList.add('hidden');
      });
      document.getElementById('m-close-filter').addEventListener('click', function () {
        filterSheet.classList.add('hidden');
        bottomNav.classList.remove('hidden');
      });
      document.getElementById('m-apply-filter').addEventListener('click', function () {
        filterSheet.classList.add('hidden');
        bottomNav.classList.remove('hidden');
      });

      document.querySelectorAll('.ms-state-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
          var s = this.dataset.msstate;
          document.querySelectorAll('.ms-state-btn').forEach(function (b) {
            var act = b.dataset.msstate === s;
            b.classList.toggle('bg-navy', act);
            b.classList.toggle('text-on-navy', act);
            b.classList.toggle('bg-surface', !act);
            b.classList.toggle('text-navy', !act);
          });
          suggPanel.classList.add('hidden');
          document.getElementById('m-results-grid').classList.add('hidden');
          document.getElementById('m-skeleton-grid').classList.add('hidden');
          document.getElementById('m-no-results').classList.add('hidden');
          document.getElementById('m-s-error').classList.add('hidden');
          document.getElementById('m-load-more-wrap').classList.add('hidden');

          if (s === 'results') {
            document.getElementById('m-results-grid').classList.remove('hidden');
            document.getElementById('m-load-more-wrap').classList.remove('hidden');
          } else if (s === 'suggestions') {
            document.getElementById('m-results-grid').classList.remove('hidden');
            suggPanel.classList.remove('hidden');
          } else if (s === 'loading') {
            document.getElementById('m-skeleton-grid').classList.remove('hidden');
          } else if (s === 'empty') {
            document.getElementById('m-no-results').classList.remove('hidden');
          } else if (s === 'error') {
            document.getElementById('m-s-error').classList.remove('hidden');
          }
        });
      });
    })();
  </script>


</body></html>