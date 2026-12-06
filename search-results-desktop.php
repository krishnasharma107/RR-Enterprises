<?php $pageTitle = 'Search Results for &#34;Epaulettes&#34; — RR Enterprises'; ?>
<?php include __DIR__ . '/includes/storefront/head-shared-1.php'; ?>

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
          <a href="contact.php?type=bulk-order" class="text-gold hover:underline font-semibold">Bulk Quotes</a>
        </div>
      </div>
    </div>

    <!-- Sticky Desktop Header + Mega-Menu -->
    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm">
      <div class="max-w-7xl mx-auto px-6 py-3 flex items-center justify-between gap-6">
        <a href="index.php" aria-label="RR Enterprises Home" class="flex items-center shrink-0">
          <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-12 w-auto object-contain rounded">
        </a>

        <!-- Prominent Search Bar with Clear, Submit, Loading & Live Suggestions Dropdown (No microphone) -->
        <div class="relative flex-1 max-w-xl">
          <form id="d-search-form" action="search.php" method="GET" role="search" class="flex items-center bg-surface border border-navy rounded-full px-4 py-1 focus-within:ring-2 focus-within:ring-gold">
            <span class="material-symbols-outlined text-navy text-[20px] mr-2 shrink-0" aria-hidden="true">search</span>
            <input id="d-search-input" name="q" type="search" value="Epaulettes" aria-label="Search epaulettes, caps, belts, ranks and more" placeholder="Search epaulettes, caps, belts, ranks and more..." autocomplete="off" class="w-full border-0 bg-transparent text-[14px] text-navy placeholder:text-on-surface-variant focus:ring-0 p-1.5">
            <span id="d-search-spinner" class="hidden w-4 h-4 border-2 border-gold border-t-transparent rounded-full animate-spin mr-2 shrink-0" aria-hidden="true"></span>
            <button id="d-search-clear" type="button" aria-label="Clear search" class="inline-flex items-center justify-center w-8 h-8 rounded-full text-on-surface-variant hover:text-navy shrink-0">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
            </button>
            <button type="submit" aria-label="Submit search" class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-gold text-on-gold hover:opacity-90 shrink-0 ml-1">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
            </button>
          </form>

          <!-- 2. Live Suggestions Dropdown -->
          <div id="d-suggestions-dropdown" class="hidden absolute left-0 right-0 top-full mt-2 bg-surface-card border border-outline-variant rounded-xl shadow-xl z-40 p-4 flex flex-col gap-3">
            <div class="flex items-center justify-between text-xs">
              <span class="font-bold text-navy uppercase tracking-wide">Matching Products</span>
              <span id="d-sugg-loading" class="hidden text-on-surface-variant">Updating suggestions...</span>
            </div>
            <div class="flex flex-col divide-y divide-outline-variant">
              <a href="product.php" class="py-2 flex items-center justify-between gap-3 hover:bg-surface px-2 rounded-lg">
                <div class="flex items-center gap-3 min-w-0">
                  <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Merchant Navy Captain Epaulettes" class="w-10 h-10 rounded object-cover border border-outline-variant">
                  <div class="min-w-0">
                    <p class="text-xs font-medium text-navy truncate">Merchant Navy Captain <mark class="bg-gold-soft text-navy font-bold px-0.5 rounded">Epaulettes</mark></p>
                    <p class="text-[11px] text-on-surface-variant">Epaulettes · Captain Rank · 1 Pair</p>
                  </div>
                </div>
                <span class="text-xs font-bold text-navy tabular-nums">₹1,279</span>
              </a>
              <a href="product.php" class="py-2 flex items-center justify-between gap-3 hover:bg-surface px-2 rounded-lg">
                <div class="flex items-center gap-3 min-w-0">
                  <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Chief Engineer 4-Stripe Epaulettes" class="w-10 h-10 rounded object-cover border border-outline-variant">
                  <div class="min-w-0">
                    <p class="text-xs font-medium text-navy truncate">Chief Engineer 4-Stripe <mark class="bg-gold-soft text-navy font-bold px-0.5 rounded">Epaulettes</mark></p>
                    <p class="text-[11px] text-on-surface-variant">Epaulettes · Merchant Navy · Gold Braid</p>
                  </div>
                </div>
                <span class="text-xs font-bold text-navy tabular-nums">₹1,199</span>
              </a>
              <a href="product.php" class="py-2 flex items-center justify-between gap-3 hover:bg-surface px-2 rounded-lg">
                <div class="flex items-center gap-3 min-w-0">
                  <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Indian Navy Commander Shoulder Epaulettes" class="w-10 h-10 rounded object-cover border border-outline-variant">
                  <div class="min-w-0">
                    <p class="text-xs font-medium text-navy truncate">Indian Navy Commander <mark class="bg-gold-soft text-navy font-bold px-0.5 rounded">Epaulettes</mark></p>
                    <p class="text-[11px] text-on-surface-variant">Epaulettes · Indian Navy · Officer</p>
                  </div>
                </div>
                <span class="text-xs font-bold text-navy tabular-nums">₹1,099</span>
              </a>
              <a href="product.php" class="py-2 flex items-center justify-between gap-3 hover:bg-surface px-2 rounded-lg">
                <div class="flex items-center gap-3 min-w-0">
                  <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Second Officer 2-Stripe Epaulettes" class="w-10 h-10 rounded object-cover border border-outline-variant">
                  <div class="min-w-0">
                    <p class="text-xs font-medium text-navy truncate">Second Officer 2-Stripe <mark class="bg-gold-soft text-navy font-bold px-0.5 rounded">Epaulettes</mark></p>
                    <p class="text-[11px] text-on-surface-variant">Epaulettes · Merchant Navy</p>
                  </div>
                </div>
                <span class="text-xs font-bold text-navy tabular-nums">₹899</span>
              </a>
              <a href="product.php" class="py-2 flex items-center justify-between gap-3 hover:bg-surface px-2 rounded-lg">
                <div class="flex items-center gap-3 min-w-0">
                  <img src="https://lh3.googleusercontent.com/aida/ALJJyrDFfyyPPSQpuzouwLg23ZdTO37Hyz4VPYu9ei0CbBtHtB09LAw_JxIQD0bnHZcmLPCFoTesU-N-Bf_yKaYvF6uWM39A7MFfzH2h-nsUCB0QQl9WxwdFxEMlolXaWV8UxGJVQK3jAZtezpCvCXPZqvqegNbuRQ71PZPgZRvPuBzQHX2wW1jnajSZShsXlNvcu3MGMexQ6y2GVatmhZPNQJsw-xAl1db15MF-lXhEKICUKl9XgHs" alt="Indian Army Captain Shoulder Stars" class="w-10 h-10 rounded object-cover border border-outline-variant">
                  <div class="min-w-0">
                    <p class="text-xs font-medium text-navy truncate">Indian Army Captain Rank <mark class="bg-gold-soft text-navy font-bold px-0.5 rounded">Epaulettes</mark> Set</p>
                    <p class="text-[11px] text-on-surface-variant">Epaulettes &amp; Badges · Indian Army</p>
                  </div>
                </div>
                <span class="text-xs font-bold text-navy tabular-nums">₹749</span>
              </a>
            </div>

            <!-- Recent Searches & Popular Searches -->
            <div class="border-t border-outline-variant pt-3 grid grid-cols-2 gap-4 text-xs">
              <div class="flex flex-col gap-1.5">
                <div class="flex items-center justify-between">
                  <span class="font-bold text-navy">Recent Searches</span>
                  <button type="button" class="text-[11px] text-on-surface-variant underline">Clear All</button>
                </div>
                <div class="flex items-center justify-between text-on-surface-variant">
                  <span class="inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-[15px]" aria-hidden="true">history</span>Captain Epaulettes</span>
                  <button type="button" aria-label="Remove recent search" class="hover:text-navy"><span class="material-symbols-outlined text-[14px]">close</span></button>
                </div>
                <div class="flex items-center justify-between text-on-surface-variant">
                  <span class="inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-[15px]" aria-hidden="true">history</span>White Parade Shoes</span>
                  <button type="button" aria-label="Remove recent search" class="hover:text-navy"><span class="material-symbols-outlined text-[14px]">close</span></button>
                </div>
              </div>
              <div class="flex flex-col gap-1.5">
                <span class="font-bold text-navy">Popular Searches</span>
                <div class="flex flex-wrap gap-1.5">
                  <a href="search.php?q=Captain+Epaulettes" class="px-2 py-0.5 rounded-full bg-surface border border-outline-variant text-[11px] text-navy">Captain Epaulettes</a>
                  <a href="search.php?q=Indian+Navy" class="px-2 py-0.5 rounded-full bg-surface border border-outline-variant text-[11px] text-navy">Indian Navy</a>
                  <a href="search.php?q=Merchant+Navy" class="px-2 py-0.5 rounded-full bg-surface border border-outline-variant text-[11px] text-navy">Merchant Navy</a>
                  <a href="search.php?q=Officer+Caps" class="px-2 py-0.5 rounded-full bg-surface border border-outline-variant text-[11px] text-navy">Officer Caps</a>
                </div>
              </div>
            </div>

            <button type="button" id="d-close-sugg" class="w-full min-h-[40px] rounded-lg bg-navy text-on-navy text-xs font-bold">View All Results (24)</button>
          </div>
        </div>

        <div class="flex items-center gap-2 shrink-0">
          <a href="https://wa.me/919999999999" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp" class="inline-flex items-center justify-center w-11 h-11 rounded-full bg-whatsapp text-on-whatsapp hover:opacity-90 transition-opacity shadow-sm">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chat</span>
          </a>
          <a href="wishlist.php" aria-label="Wishlist" class="inline-flex items-center gap-1.5 px-3 py-2 min-h-[44px] rounded-full text-navy hover:bg-surface transition-colors">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">favorite_border</span>
            <span class="font-label text-[13px] font-medium">Wishlist</span>
          </a>
          <a href="account.php" aria-label="Account" class="inline-flex items-center gap-1.5 px-3 py-2 min-h-[44px] rounded-full text-navy hover:bg-surface transition-colors">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">person</span>
            <span class="font-label text-[13px] font-medium">Account</span>
          </a>
          <a href="cart.php" aria-label="Shopping Cart" class="relative inline-flex items-center gap-1.5 px-4 py-2 min-h-[44px] rounded-full bg-navy text-on-navy hover:bg-navy-light transition-colors">
            <span class="material-symbols-outlined text-[20px] text-gold" aria-hidden="true">shopping_cart</span>
            <span class="font-label text-[13px] font-semibold">Cart</span>
            <span class="min-w-5 h-5 px-1 rounded-full bg-gold text-on-gold font-label text-[11px] font-bold flex items-center justify-center tabular-nums">2</span>
          </a>
        </div>
      </div>

      <nav aria-label="Category Mega-Menu" class="bg-surface border-t border-outline-variant">
        <div class="max-w-7xl mx-auto px-6 flex items-center justify-between gap-2">
          <a href="categories.php" class="inline-flex items-center gap-1.5 px-3 py-2.5 min-h-[44px] font-title text-[13px] font-semibold text-navy hover:text-gold-dark">
            <span class="material-symbols-outlined text-[18px] text-gold-dark" aria-hidden="true">grid_view</span>
            <span>Shop All</span>
          </a>
          <a href="category.php?slug=uniforms" class="inline-flex items-center gap-1 px-2.5 py-2.5 min-h-[44px] font-title text-[13px] font-medium text-navy hover:text-gold-dark">Uniforms</a>
          <a href="category.php?slug=caps-berets" class="inline-flex items-center gap-1 px-2.5 py-2.5 min-h-[44px] font-title text-[13px] font-medium text-navy hover:text-gold-dark">Caps &amp; Berets</a>
          <a href="category.php?slug=belts" class="inline-flex items-center gap-1 px-2.5 py-2.5 min-h-[44px] font-title text-[13px] font-medium text-navy hover:text-gold-dark">Belts</a>
          <a href="category.php?slug=epaulettes" class="inline-flex items-center gap-1 px-2.5 py-2.5 min-h-[44px] font-title text-[13px] font-medium text-navy hover:text-gold-dark">Epaulettes &amp; Badges</a>
          <a href="category.php?slug=shoes" class="inline-flex items-center gap-1 px-2.5 py-2.5 min-h-[44px] font-title text-[13px] font-medium text-navy hover:text-gold-dark">Footwear</a>
          <a href="shop.php?cat=accessories" class="inline-flex items-center gap-1 px-2.5 py-2.5 min-h-[44px] font-title text-[13px] font-medium text-navy hover:text-gold-dark">Accessories</a>
          <a href="contact.php?type=bulk-order" class="inline-flex items-center gap-1 px-2.5 py-2.5 min-h-[44px] font-title text-[13px] font-semibold text-navy hover:text-gold-dark">Bulk Orders</a>
        </div>
      </nav>
    </header>

    <main id="search-app" data-search-endpoint="api/search.php" class="flex-1 flex flex-col gap-6 pb-16">

      <!-- 1, 3, 4. Breadcrumb, Spelling Correction, Heading, Related Chips & State Preview -->
      <section class="bg-surface-card border-b border-outline-variant py-5 px-6">
        <div class="max-w-7xl mx-auto flex flex-col gap-3">
          <div class="flex flex-wrap items-center justify-between gap-4">
            <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs text-on-surface-variant">
              <a href="index.php" class="hover:text-navy">Home</a>
              <span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span>
              <span class="text-navy font-semibold" aria-current="page">Search Results</span>
            </nav>

            <div class="flex flex-wrap items-center gap-1.5 text-xs" role="group" aria-label="Search state preview">
              <span class="text-on-surface-variant font-medium mr-1">State:</span>
              <button type="button" data-sstate="results" class="s-state-btn px-3 py-1.5 rounded-lg bg-navy text-on-navy font-semibold">Results (24)</button>
              <button type="button" data-sstate="suggestions" class="s-state-btn px-3 py-1.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold">Live Suggestions</button>
              <button type="button" data-sstate="loading" class="s-state-btn px-3 py-1.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold">Skeleton Loading</button>
              <button type="button" data-sstate="empty" class="s-state-btn px-3 py-1.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold">No Results</button>
              <button type="button" data-sstate="error" class="s-state-btn px-3 py-1.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold">Network Error</button>
              <button type="button" data-sstate="invalid" class="s-state-btn px-3 py-1.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold">Invalid Query</button>
            </div>
          </div>

          <div class="flex flex-wrap items-baseline justify-between gap-3">
            <div class="flex flex-col gap-1">
              <p class="text-xs text-on-surface-variant">
                Did you mean: <a href="search.php?q=Epaulettes" class="font-bold text-navy underline">Epaulettes</a>?
                <span class="ml-2">Search instead for <a href="search.php?q=Epaulets" class="underline">&#34;Epaulets&#34;</a></span>
              </p>
              <div class="flex items-baseline gap-3">
                <h1 class="font-headline text-2xl font-bold text-navy">Search Results for &#34;Epaulettes&#34;</h1>
                <span class="text-sm font-semibold text-on-surface-variant tabular-nums">24 products found</span>
              </div>
            </div>
            <a href="search.php" class="text-xs font-bold text-navy underline">Clear Search</a>
          </div>

          <div class="flex flex-wrap items-center gap-2 text-xs">
            <span class="text-on-surface-variant font-semibold">Related:</span>
            <a href="search.php?q=Captain+Epaulettes" class="px-3 py-1 rounded-full bg-surface border border-outline-variant text-navy font-medium hover:border-gold">Captain Epaulettes</a>
            <a href="search.php?q=Chief+Engineer+Epaulettes" class="px-3 py-1 rounded-full bg-surface border border-outline-variant text-navy font-medium hover:border-gold">Chief Engineer Epaulettes</a>
            <a href="search.php?q=Indian+Navy+Epaulettes" class="px-3 py-1 rounded-full bg-surface border border-outline-variant text-navy font-medium hover:border-gold">Indian Navy Epaulettes</a>
            <a href="search.php?q=Gold+Braid+Epaulettes" class="px-3 py-1 rounded-full bg-surface border border-outline-variant text-navy font-medium hover:border-gold">Gold Braid Epaulettes</a>
          </div>
        </div>
      </section>

      <!-- Error / Invalid Query Banner -->
      <section id="s-error-banner" class="hidden max-w-7xl mx-auto w-full px-6" role="alert">
        <div class="bg-surface-card border border-error rounded-xl p-5 flex items-center justify-between gap-4 shadow-sm">
          <div class="flex items-center gap-3">
            <span class="material-symbols-outlined text-error text-[24px]" aria-hidden="true">error_outline</span>
            <div>
              <h2 id="s-error-title" class="font-headline text-base font-bold text-navy">Unable to load search results</h2>
              <p id="s-error-desc" class="text-xs text-on-surface-variant">Network error occurred while fetching products. Please retry.</p>
            </div>
          </div>
          <button type="button" id="s-retry-btn" class="min-h-[44px] px-5 rounded-lg bg-gold text-on-gold font-title text-xs font-bold">Retry</button>
        </div>
      </section>

      <!-- Main Sidebar + Product Grid -->
      <div id="s-main-layout" class="max-w-7xl mx-auto w-full px-6 grid grid-cols-12 gap-8 items-start">

        <!-- 5. Left Filter Sidebar (260px / 3 cols) -->
        <aside class="col-span-3 bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm flex flex-col gap-3">
          <div class="flex items-center justify-between border-b border-outline-variant pb-2.5">
            <h2 class="font-headline text-sm font-bold text-navy">Filters</h2>
            <button type="button" class="text-xs font-bold text-gold-dark underline">Clear All</button>
          </div>

          <details open class="border-b border-outline-variant pb-3">
            <summary class="text-xs font-bold text-navy cursor-pointer py-1">Service</summary>
            <div class="flex flex-col gap-1.5 mt-2 text-xs text-navy">
              <label class="flex items-center justify-between cursor-pointer"><span class="inline-flex items-center gap-2"><input type="checkbox" checked class="rounded border-outline-variant text-gold focus:ring-gold">Merchant Navy</span><span class="text-on-surface-variant tabular-nums">(14)</span></label>
              <label class="flex items-center justify-between cursor-pointer"><span class="inline-flex items-center gap-2"><input type="checkbox" class="rounded border-outline-variant text-gold focus:ring-gold">Indian Navy</span><span class="text-on-surface-variant tabular-nums">(6)</span></label>
              <label class="flex items-center justify-between cursor-pointer"><span class="inline-flex items-center gap-2"><input type="checkbox" class="rounded border-outline-variant text-gold focus:ring-gold">Indian Army</span><span class="text-on-surface-variant tabular-nums">(4)</span></label>
            </div>
          </details>

          <details open class="border-b border-outline-variant pb-3">
            <summary class="text-xs font-bold text-navy cursor-pointer py-1">Product Category</summary>
            <div class="flex flex-col gap-1.5 mt-2 text-xs text-navy">
              <label class="flex items-center justify-between cursor-pointer"><span class="inline-flex items-center gap-2"><input type="checkbox" checked class="rounded border-outline-variant text-gold focus:ring-gold">Epaulettes</span><span class="text-on-surface-variant tabular-nums">(20)</span></label>
              <label class="flex items-center justify-between cursor-pointer"><span class="inline-flex items-center gap-2"><input type="checkbox" class="rounded border-outline-variant text-gold focus:ring-gold">Badges</span><span class="text-on-surface-variant tabular-nums">(4)</span></label>
            </div>
          </details>

          <details open class="border-b border-outline-variant pb-3">
            <summary class="text-xs font-bold text-navy cursor-pointer py-1">Rank</summary>
            <div class="flex flex-col gap-1.5 mt-2 text-xs text-navy">
              <label class="flex items-center justify-between"><span class="inline-flex items-center gap-2"><input type="checkbox" class="rounded border-outline-variant text-gold">Captain / 4 Stripes</span><span class="text-on-surface-variant tabular-nums">(7)</span></label>
              <label class="flex items-center justify-between"><span class="inline-flex items-center gap-2"><input type="checkbox" class="rounded border-outline-variant text-gold">Chief Officer / 3 Stripes</span><span class="text-on-surface-variant tabular-nums">(5)</span></label>
              <label class="flex items-center justify-between"><span class="inline-flex items-center gap-2"><input type="checkbox" class="rounded border-outline-variant text-gold">Second Officer / 2 Stripes</span><span class="text-on-surface-variant tabular-nums">(6)</span></label>
            </div>
          </details>

          <details open class="border-b border-outline-variant pb-3">
            <summary class="text-xs font-bold text-navy cursor-pointer py-1">Colour</summary>
            <div class="flex flex-wrap gap-2 mt-2 text-[11px]">
              <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded border border-gold bg-gold-soft/40 text-navy font-semibold"><span class="w-3 h-3 rounded-full bg-navy border border-outline-variant"></span>Navy &amp; Gold</span>
              <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded border border-outline-variant text-navy"><span class="w-3 h-3 rounded-full bg-surface-card border border-outline-variant"></span>White</span>
            </div>
          </details>

          <details class="border-b border-outline-variant pb-3">
            <summary class="text-xs font-bold text-navy cursor-pointer py-1">Backing Type &amp; Size</summary>
            <div class="flex flex-col gap-1.5 mt-2 text-xs text-navy">
              <label class="inline-flex items-center gap-2"><input type="checkbox" class="rounded border-outline-variant text-gold">Slip-On Rigid (12)</label>
              <label class="inline-flex items-center gap-2"><input type="checkbox" class="rounded border-outline-variant text-gold">Velcro Backing (8)</label>
              <label class="inline-flex items-center gap-2"><input type="checkbox" class="rounded border-outline-variant text-gold">Standard Officer Size (20)</label>
            </div>
          </details>

          <details open class="border-b border-outline-variant pb-3">
            <summary class="text-xs font-bold text-navy cursor-pointer py-1">Price Range</summary>
            <div class="mt-2 flex flex-col gap-1.5">
              <input type="range" min="400" max="2500" value="1800" aria-label="Maximum price" class="w-full accent-navy">
              <div class="flex justify-between text-[11px] font-semibold text-navy tabular-nums"><span>₹400</span><span>Up to ₹1,800</span></div>
            </div>
          </details>

          <details open>
            <summary class="text-xs font-bold text-navy cursor-pointer py-1">Availability, Rating &amp; Offers</summary>
            <div class="flex flex-col gap-1.5 mt-2 text-xs text-navy">
              <label class="inline-flex items-center gap-2"><input type="checkbox" checked class="rounded border-outline-variant text-gold">In Stock Only (21)</label>
              <label class="inline-flex items-center gap-2"><input type="checkbox" class="rounded border-outline-variant text-gold">4★ &amp; Above (18)</label>
              <label class="inline-flex items-center gap-2"><input type="checkbox" class="rounded border-outline-variant text-gold">On Discount (12)</label>
            </div>
          </details>
        </aside>

        <!-- Right Content: Sort, Active Filter Chips, 4-Column Product Grid, Pagination -->
        <div class="col-span-9 flex flex-col gap-5">

          <!-- Sort & Active Filter Chips -->
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-wrap items-center justify-between gap-3 shadow-sm">
            <div class="flex flex-wrap items-center gap-2 text-xs">
              <span class="font-semibold text-on-surface-variant">Active:</span>
              <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-gold-soft text-navy font-semibold">Merchant Navy <button type="button" aria-label="Remove Merchant Navy filter" class="hover:text-error">×</button></span>
              <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-gold-soft text-navy font-semibold">Epaulettes <button type="button" aria-label="Remove Epaulettes filter" class="hover:text-error">×</button></span>
              <button type="button" class="text-xs font-bold text-navy underline ml-1">Clear All</button>
            </div>

            <div class="flex items-center gap-2 text-xs">
              <label for="d-sort-select" class="font-semibold text-on-surface-variant">Sort by:</label>
              <select id="d-sort-select" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-xs font-semibold text-navy focus:border-gold focus:ring-gold">
                <option>Relevance</option>
                <option>Price: Low to High</option>
                <option>Price: High to Low</option>
                <option>Newest</option>
                <option>Best Selling</option>
                <option>Highest Rated</option>
              </select>
            </div>
          </div>

          <!-- 7. 4-Column Desktop Product Grid -->
          <div id="d-results-grid" class="grid grid-cols-4 gap-4">
            <!-- Card 1 -->
            <article class="group bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow flex flex-col">
              <div class="relative aspect-square bg-surface overflow-hidden">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Merchant Navy Captain Epaulettes" class="w-full h-full object-cover">
                <span class="absolute top-2 left-2 px-2 py-0.5 rounded bg-error text-on-error text-[10px] font-bold">20% OFF</span>
                <div class="absolute top-2 right-2 flex flex-col gap-1.5">
                  <button type="button" aria-label="Add to wishlist" class="w-8 h-8 rounded-full bg-surface-card/90 text-navy flex items-center justify-center shadow-sm"><span class="material-symbols-outlined text-[16px]">favorite_border</span></button>
                  <button type="button" aria-label="Share product" class="w-8 h-8 rounded-full bg-surface-card/90 text-navy flex items-center justify-center shadow-sm"><span class="material-symbols-outlined text-[16px]">share</span></button>
                </div>
              </div>
              <div class="p-3 flex flex-col gap-1.5 flex-1">
                <span class="text-[10px] font-semibold text-on-surface-variant uppercase">Merchant Navy · Captain</span>
                <a href="product.php" class="font-title text-xs font-semibold text-navy line-clamp-2 hover:text-gold-dark">Merchant Navy Captain Epaulettes (4 Gold Stripes)</a>
                <div class="flex items-center gap-1.5">
                  <span class="inline-flex items-center gap-0.5 px-1.5 py-0.5 rounded bg-rating-green text-on-rating-green text-[10px] font-bold tabular-nums">4.8 ★</span>
                  <span class="text-[10px] text-on-surface-variant">1 Pair · In Stock</span>
                </div>
                <div class="flex items-baseline gap-1.5 mt-auto pt-1">
                  <span class="text-sm font-bold text-navy tabular-nums">₹1,279</span>
                  <span class="text-[11px] text-on-surface-variant line-through tabular-nums">₹1,599</span>
                </div>
                <button type="button" class="mt-2 min-h-[40px] w-full rounded-lg bg-gold text-on-gold font-title text-xs font-bold opacity-0 group-hover:opacity-100 transition-opacity">Add to Cart</button>
              </div>
            </article>

            <!-- Card 2 -->
            <article class="group bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow flex flex-col">
              <div class="relative aspect-square bg-surface overflow-hidden">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Chief Engineer 4-Stripe Epaulettes" class="w-full h-full object-cover">
                <span class="absolute top-2 left-2 px-2 py-0.5 rounded bg-error text-on-error text-[10px] font-bold">15% OFF</span>
                <div class="absolute top-2 right-2 flex flex-col gap-1.5">
                  <button type="button" aria-label="Add to wishlist" class="w-8 h-8 rounded-full bg-surface-card/90 text-navy flex items-center justify-center shadow-sm"><span class="material-symbols-outlined text-[16px]">favorite_border</span></button>
                  <button type="button" aria-label="Share product" class="w-8 h-8 rounded-full bg-surface-card/90 text-navy flex items-center justify-center shadow-sm"><span class="material-symbols-outlined text-[16px]">share</span></button>
                </div>
              </div>
              <div class="p-3 flex flex-col gap-1.5 flex-1">
                <span class="text-[10px] font-semibold text-on-surface-variant uppercase">Merchant Navy · Chief Eng</span>
                <a href="product.php" class="font-title text-xs font-semibold text-navy line-clamp-2 hover:text-gold-dark">Chief Engineer Purple-Gold Braid Epaulettes</a>
                <div class="flex items-center gap-1.5">
                  <span class="inline-flex items-center gap-0.5 px-1.5 py-0.5 rounded bg-rating-green text-on-rating-green text-[10px] font-bold tabular-nums">4.7 ★</span>
                  <span class="text-[10px] text-on-surface-variant">1 Pair · In Stock</span>
                </div>
                <div class="flex items-baseline gap-1.5 mt-auto pt-1">
                  <span class="text-sm font-bold text-navy tabular-nums">₹1,199</span>
                  <span class="text-[11px] text-on-surface-variant line-through tabular-nums">₹1,410</span>
                </div>
                <button type="button" class="mt-2 min-h-[40px] w-full rounded-lg bg-gold text-on-gold font-title text-xs font-bold opacity-0 group-hover:opacity-100 transition-opacity">Add to Cart</button>
              </div>
            </article>

            <!-- Card 3 -->
            <article class="group bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow flex flex-col">
              <div class="relative aspect-square bg-surface overflow-hidden">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Indian Navy Commander Epaulettes" class="w-full h-full object-cover">
                <div class="absolute top-2 right-2 flex flex-col gap-1.5">
                  <button type="button" aria-label="Add to wishlist" class="w-8 h-8 rounded-full bg-surface-card/90 text-navy flex items-center justify-center shadow-sm"><span class="material-symbols-outlined text-[16px]">favorite_border</span></button>
                  <button type="button" aria-label="Share product" class="w-8 h-8 rounded-full bg-surface-card/90 text-navy flex items-center justify-center shadow-sm"><span class="material-symbols-outlined text-[16px]">share</span></button>
                </div>
              </div>
              <div class="p-3 flex flex-col gap-1.5 flex-1">
                <span class="text-[10px] font-semibold text-on-surface-variant uppercase">Indian Navy · Commander</span>
                <a href="product.php" class="font-title text-xs font-semibold text-navy line-clamp-2 hover:text-gold-dark">Indian Navy Commander Shoulder Epaulettes</a>
                <div class="flex items-center gap-1.5">
                  <span class="inline-flex items-center gap-0.5 px-1.5 py-0.5 rounded bg-rating-green text-on-rating-green text-[10px] font-bold tabular-nums">4.9 ★</span>
                  <span class="text-[10px] text-on-surface-variant">1 Pair · In Stock</span>
                </div>
                <div class="flex items-baseline gap-1.5 mt-auto pt-1">
                  <span class="text-sm font-bold text-navy tabular-nums">₹1,099</span>
                </div>
                <button type="button" class="mt-2 min-h-[40px] w-full rounded-lg bg-gold text-on-gold font-title text-xs font-bold opacity-0 group-hover:opacity-100 transition-opacity">Add to Cart</button>
              </div>
            </article>

            <!-- Card 4 (Out of Stock with Notify Me) -->
            <article class="bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm flex flex-col">
              <div class="relative aspect-square bg-surface overflow-hidden">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Cadet Epaulettes" class="w-full h-full object-cover grayscale opacity-70">
                <span class="absolute top-2 left-2 px-2 py-0.5 rounded bg-navy text-on-navy text-[10px] font-bold">Out of Stock</span>
              </div>
              <div class="p-3 flex flex-col gap-1.5 flex-1">
                <span class="text-[10px] font-semibold text-on-surface-variant uppercase">Merchant Navy · Cadet</span>
                <a href="product.php" class="font-title text-xs font-semibold text-navy line-clamp-2">Deck Cadet Single-Stripe Epaulettes</a>
                <div class="flex items-center gap-1.5">
                  <span class="inline-flex items-center gap-0.5 px-1.5 py-0.5 rounded bg-rating-green text-on-rating-green text-[10px] font-bold tabular-nums">4.6 ★</span>
                  <span class="text-[10px] font-semibold text-error">Out of Stock</span>
                </div>
                <div class="flex items-baseline gap-1.5 mt-auto pt-1">
                  <span class="text-sm font-bold text-navy tabular-nums">₹649</span>
                </div>
                <button type="button" class="mt-2 min-h-[40px] w-full rounded-lg border border-navy text-navy font-title text-xs font-bold hover:bg-surface">Notify Me</button>
              </div>
            </article>
          </div>

          <!-- 12. Skeleton Loading State -->
          <div id="d-skeleton-grid" class="hidden grid grid-cols-4 gap-4">
            <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-2.5 animate-pulse">
              <div class="aspect-square rounded-lg bg-surface"></div>
              <div class="h-3 bg-surface rounded w-3/4"></div>
              <div class="h-4 bg-surface rounded w-1/2"></div>
            </div>
            <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-2.5 animate-pulse">
              <div class="aspect-square rounded-lg bg-surface"></div>
              <div class="h-3 bg-surface rounded w-3/4"></div>
              <div class="h-4 bg-surface rounded w-1/2"></div>
            </div>
            <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-2.5 animate-pulse">
              <div class="aspect-square rounded-lg bg-surface"></div>
              <div class="h-3 bg-surface rounded w-3/4"></div>
              <div class="h-4 bg-surface rounded w-1/2"></div>
            </div>
            <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-2.5 animate-pulse">
              <div class="aspect-square rounded-lg bg-surface"></div>
              <div class="h-3 bg-surface rounded w-3/4"></div>
              <div class="h-4 bg-surface rounded w-1/2"></div>
            </div>
          </div>

          <!-- 11. No Results State -->
          <div id="d-no-results" class="hidden bg-surface-card border border-outline-variant rounded-xl p-8 text-center flex flex-col items-center gap-3 shadow-sm">
            <div class="w-14 h-14 rounded-full bg-surface flex items-center justify-center text-navy">
              <span class="material-symbols-outlined text-[30px]" aria-hidden="true">search_off</span>
            </div>
            <h2 class="font-headline text-lg font-bold text-navy">No Products Found</h2>
            <p class="text-xs text-on-surface-variant max-w-md">We couldn&#39;t find matches for your current search and filters. Try checking spelling, using a broader term, or removing active filters.</p>
            <div class="flex gap-3 pt-1">
              <button type="button" class="min-h-[44px] px-5 rounded-lg bg-gold text-on-gold font-title text-xs font-bold">Clear Filters</button>
              <a href="categories.php" class="min-h-[44px] px-5 rounded-lg border border-navy text-navy font-title text-xs font-bold inline-flex items-center">Browse Categories</a>
            </div>
            <div class="border-t border-outline-variant pt-4 mt-2 w-full flex flex-wrap items-center justify-center gap-2 text-xs">
              <span class="text-on-surface-variant font-semibold">Available Categories:</span>
              <a href="category.php?slug=epaulettes" class="px-3 py-1 rounded-full bg-surface border border-outline-variant text-navy font-semibold">Epaulettes</a>
              <a href="category.php?slug=caps-berets" class="px-3 py-1 rounded-full bg-surface border border-outline-variant text-navy font-semibold">Caps &amp; Berets</a>
              <a href="category.php?slug=belts" class="px-3 py-1 rounded-full bg-surface border border-outline-variant text-navy font-semibold">Belts</a>
              <a href="category.php?slug=shoes" class="px-3 py-1 rounded-full bg-surface border border-outline-variant text-navy font-semibold">Footwear</a>
            </div>
          </div>

          <!-- 10. Desktop Numbered Pagination -->
          <nav id="d-pagination" aria-label="Search results pagination" class="flex items-center justify-center gap-2 pt-2">
            <button type="button" disabled class="min-h-[44px] px-3.5 rounded-lg border border-outline-variant bg-surface-card text-xs font-semibold text-on-surface-variant cursor-not-allowed">Previous</button>
            <button type="button" class="min-w-[44px] min-h-[44px] rounded-lg bg-navy text-on-navy text-xs font-bold">1</button>
            <button type="button" class="min-w-[44px] min-h-[44px] rounded-lg border border-outline-variant bg-surface-card text-navy text-xs font-semibold hover:border-gold">2</button>
            <button type="button" class="min-w-[44px] min-h-[44px] rounded-lg border border-outline-variant bg-surface-card text-navy text-xs font-semibold hover:border-gold">3</button>
            <button type="button" class="min-h-[44px] px-3.5 rounded-lg border border-navy bg-surface-card text-navy text-xs font-semibold hover:bg-surface">Next</button>
          </nav>

        </div>
      </div>

      <!-- 9. Can't Find What You're Looking For? Navy Banner -->
      <section class="max-w-7xl mx-auto w-full px-6">
        <div class="bg-navy text-on-navy rounded-xl p-6 flex flex-wrap items-center justify-between gap-4 shadow-sm">
          <div>
            <h2 class="font-headline text-lg font-bold text-gold">Can&#39;t Find What You&#39;re Looking For?</h2>
            <p class="text-xs text-on-navy/85 mt-1">Contact us for custom rank accessories and bulk uniform requirements.</p>
          </div>
          <div class="flex flex-wrap items-center gap-3">
            <a href="contact.php?type=bulk-order" class="min-h-[44px] px-5 rounded-lg bg-gold text-on-gold font-title text-xs font-bold inline-flex items-center">Custom Product Enquiry</a>
            <a href="https://wa.me/919999999999" target="_blank" rel="noopener noreferrer" class="min-h-[44px] px-5 rounded-lg bg-whatsapp text-on-whatsapp font-title text-xs font-bold inline-flex items-center gap-1.5">
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chat</span>
              <span>WhatsApp Support</span>
            </a>
          </div>
        </div>
      </section>

      <!-- 9. Recently Viewed -->
      <section class="max-w-7xl mx-auto w-full px-6 flex flex-col gap-3">
        <h2 class="font-headline text-base font-bold text-navy">Recently Viewed</h2>
        <div class="grid grid-cols-4 gap-4">
          <a href="product.php" class="bg-surface-card border border-outline-variant rounded-xl p-3 flex items-center gap-3 hover:border-gold">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrAaMy28-7IVNhfgn5jgXrUpeNYX2zog7PNvKt6Rl_QY-m5M3Of1afEVOGAto6QqG6f7aX4wy2xua8o346ICLf-W94xNsfnij2FOiYYVVFvlHjC65ak6JqAzXN7h6h9hqckN9lVXotE3ZMz4qFhxnn4huP04fMzOGw2p4ctCtMV-dotR7cD8sggHRHl8-oWZ68ckqXuqxNZ_JqJF_rlJihL6Wun4OfcgCsU-rF_PuLz9c5k89bN_Bz56ap32YD0JJQ" alt="Merchant Navy Officer Peak Cap" class="w-14 h-14 rounded-lg object-cover shrink-0">
            <div class="min-w-0">
              <p class="text-xs font-semibold text-navy truncate">Merchant Navy Peak Cap</p>
              <p class="text-xs font-bold text-navy tabular-nums">₹1,450</p>
            </div>
          </a>
          <a href="product.php" class="bg-surface-card border border-outline-variant rounded-xl p-3 flex items-center gap-3 hover:border-gold">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrDsluQrgRiFFJOLi5f2doui5h7CbyKm7yqQ643853dWYYiXide0BnpouieFDxCcKmft-DTcHZAiPTUOVaJmw_8oOKkAt3bDXgJfYwN1L4zTMVPaZRiHgm3Ejyd722I4IOvkgBWZPb273CxPhx5WNudNMEFz5lNPVqvMRwVklql5kxPNb4sV-5BthWmAuRM9uxveEbysfN3N5c_COqW5t-gUMShk4ihQirKUBASYeTfk1Cv_" alt="Brass Anchor Parade Belt" class="w-14 h-14 rounded-lg object-cover shrink-0">
            <div class="min-w-0">
              <p class="text-xs font-semibold text-navy truncate">Brass Anchor Parade Belt</p>
              <p class="text-xs font-bold text-navy tabular-nums">₹899</p>
            </div>
          </a>
        </div>
      </section>
    </main>

    <!-- Full Desktop Navy Footer -->
    <?php include __DIR__ . '/includes/storefront/footer-desktop-1.php'; ?>

  </div>

  <script>
    (function () {
      var sugg = document.getElementById('d-suggestions-dropdown');
      var inp = document.getElementById('d-search-input');
      inp.addEventListener('focus', function () { sugg.classList.remove('hidden'); });
      document.getElementById('d-close-sugg').addEventListener('click', function () { sugg.classList.add('hidden'); });
      document.getElementById('d-search-clear').addEventListener('click', function () { inp.value = ''; inp.focus(); });

      var resultsGrid = document.getElementById('d-results-grid');
      var skelGrid = document.getElementById('d-skeleton-grid');
      var noRes = document.getElementById('d-no-results');
      var errBanner = document.getElementById('s-error-banner');
      var pag = document.getElementById('d-pagination');

      document.querySelectorAll('.s-state-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
          var s = this.dataset.sstate;
          document.querySelectorAll('.s-state-btn').forEach(function (b) {
            var act = b.dataset.sstate === s;
            b.classList.toggle('bg-navy', act);
            b.classList.toggle('text-on-navy', act);
            b.classList.toggle('bg-surface-card', !act);
            b.classList.toggle('text-navy', !act);
          });

          sugg.classList.add('hidden');
          resultsGrid.classList.add('hidden');
          skelGrid.classList.add('hidden');
          noRes.classList.add('hidden');
          errBanner.classList.add('hidden');
          pag.classList.add('hidden');

          if (s === 'results') {
            resultsGrid.classList.remove('hidden');
            pag.classList.remove('hidden');
          } else if (s === 'suggestions') {
            resultsGrid.classList.remove('hidden');
            pag.classList.remove('hidden');
            sugg.classList.remove('hidden');
          } else if (s === 'loading') {
            skelGrid.classList.remove('hidden');
          } else if (s === 'empty') {
            noRes.classList.remove('hidden');
          } else if (s === 'error' || s === 'invalid') {
            errBanner.classList.remove('hidden');
            document.getElementById('s-error-title').textContent = s === 'invalid' ? 'Please enter a valid search keyword' : 'Unable to load search results';
          }
        });
      });
    })();
  </script>


</body></html>