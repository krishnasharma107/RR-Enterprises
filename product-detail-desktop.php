<?php $pageTitle = 'Merchant Navy Captain Epaulettes — RR Enterprises'; ?>
<?php include __DIR__ . '/includes/storefront/head-shared-7.php'; ?>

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
          <a href="orders.php" class="hover:text-gold transition-colors">Track Order</a>
          <span class="text-on-navy/30" aria-hidden="true">|</span>
          <a href="contact.php?type=bulk-order" class="text-gold hover:underline font-semibold">Bulk Quotes</a>
        </div>
      </div>
    </div>

    <!-- Sticky Desktop Header + Mega-Menu Navigation Bar -->
    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm">
      <div class="max-w-7xl mx-auto px-6 py-3 flex items-center justify-between gap-6">
        <a href="index.php" aria-label="RR Enterprises Home" class="flex items-center shrink-0">
          <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-12 w-auto object-contain rounded">
        </a>

        <form id="desktop-search-form" action="shop.php" method="GET" role="search" class="relative flex-1 max-w-xl">
          <div class="flex items-center bg-surface border border-outline-variant rounded-full px-4 py-1 focus-within:border-navy">
            <span class="material-symbols-outlined text-on-surface-variant text-[20px] mr-2" aria-hidden="true">search</span>
            <input id="desktop-search-input" name="q" type="search" aria-label="Search for badge, cap, belt, shoes, epaulettes" placeholder="Search badge, cap, belt, shoes, epaulettes..." autocomplete="off" class="w-full border-0 bg-transparent text-[14px] text-navy placeholder:text-on-surface-variant focus:ring-0 p-1.5">
            <button type="submit" aria-label="Submit search" class="inline-flex items-center justify-center w-9 h-9 rounded-full text-navy hover:text-gold">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
            </button>
          </div>
          <ul id="desktop-search-suggestions" role="listbox" aria-label="Search suggestions" class="hidden absolute left-0 right-0 mt-1 bg-surface-card border border-outline-variant rounded-lg shadow-md py-1 z-40"></ul>
        </form>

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
            <span id="desktop-cart-badge" class="min-w-5 h-5 px-1 rounded-full bg-gold text-on-gold font-label text-[11px] font-bold flex items-center justify-center tabular-nums">2</span>
          </a>
        </div>
      </div>

      <!-- Menu Bar with Mega-Menu Dropdowns -->
      <nav aria-label="Category Mega-Menu" class="bg-surface border-t border-outline-variant">
        <div class="max-w-7xl mx-auto px-6 flex items-center justify-between gap-2 relative">
          <div class="group relative">
            <a href="categories.php" class="inline-flex items-center gap-1.5 px-3 py-2.5 min-h-[44px] font-title text-[13px] font-semibold text-navy hover:text-gold-dark transition-colors">
              <span class="material-symbols-outlined text-[18px] text-gold-dark" aria-hidden="true">grid_view</span>
              <span>Shop All</span>
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">expand_more</span>
            </a>
            <div class="hidden group-hover:block focus-within:block absolute left-0 top-full w-64 bg-surface-card border border-outline-variant rounded-b-lg shadow-lg p-3 z-40">
              <ul class="flex flex-col gap-1 text-[13px]">
                <li><a href="categories.php" class="block px-2 py-1.5 rounded hover:bg-surface text-navy font-medium">All Categories</a></li>
                <li><a href="shop.php" class="block px-2 py-1.5 rounded hover:bg-surface text-navy font-medium">All Products</a></li>
              </ul>
            </div>
          </div>

          <div class="group relative">
            <a href="category.php?slug=uniforms" class="inline-flex items-center gap-1 px-2.5 py-2.5 min-h-[44px] font-title text-[13px] font-medium text-navy hover:text-gold-dark transition-colors">
              <span>Uniforms</span>
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">expand_more</span>
            </a>
            <div class="hidden group-hover:block focus-within:block absolute left-0 top-full w-56 bg-surface-card border border-outline-variant rounded-b-lg shadow-lg p-3 z-40">
              <ul class="flex flex-col gap-1 text-[13px]">
                <li><a href="category.php?slug=indian-navy" class="block px-2 py-1.5 rounded hover:bg-surface text-navy">Indian Navy</a></li>
                <li><a href="category.php?slug=indian-army" class="block px-2 py-1.5 rounded hover:bg-surface text-navy">Indian Army</a></li>
                <li><a href="category.php?slug=merchant-navy" class="block px-2 py-1.5 rounded hover:bg-surface text-navy">Merchant Navy</a></li>
              </ul>
            </div>
          </div>

          <div class="group relative">
            <a href="category.php?slug=caps-berets" class="inline-flex items-center gap-1 px-2.5 py-2.5 min-h-[44px] font-title text-[13px] font-medium text-navy hover:text-gold-dark transition-colors">
              <span>Caps &amp; Berets</span>
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">expand_more</span>
            </a>
            <div class="hidden group-hover:block focus-within:block absolute left-0 top-full w-56 bg-surface-card border border-outline-variant rounded-b-lg shadow-lg p-3 z-40">
              <ul class="flex flex-col gap-1 text-[13px]">
                <li><a href="shop.php?cat=indian-navy-caps" class="block px-2 py-1.5 rounded hover:bg-surface text-navy">Indian Navy Peak Caps</a></li>
                <li><a href="shop.php?cat=merchant-navy-caps" class="block px-2 py-1.5 rounded hover:bg-surface text-navy">Merchant Navy Officer Caps</a></li>
              </ul>
            </div>
          </div>

          <div class="group relative">
            <a href="category.php?slug=belts" class="inline-flex items-center gap-1 px-2.5 py-2.5 min-h-[44px] font-title text-[13px] font-medium text-navy hover:text-gold-dark transition-colors">
              <span>Belts</span>
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">expand_more</span>
            </a>
            <div class="hidden group-hover:block focus-within:block absolute left-0 top-full w-56 bg-surface-card border border-outline-variant rounded-b-lg shadow-lg p-3 z-40">
              <ul class="flex flex-col gap-1 text-[13px]">
                <li><a href="shop.php?cat=anchor-belts" class="block px-2 py-1.5 rounded hover:bg-surface text-navy">Anchor Buckle Belts</a></li>
                <li><a href="shop.php?cat=parade-belts" class="block px-2 py-1.5 rounded hover:bg-surface text-navy">Parade Belts</a></li>
              </ul>
            </div>
          </div>

          <div class="group relative">
            <a href="category.php?slug=epaulettes" aria-current="page" class="inline-flex items-center gap-1 px-2.5 py-2.5 min-h-[44px] font-title text-[13px] font-bold text-navy border-b-2 border-gold bg-gold-soft/40">
              <span>Epaulettes &amp; Badges</span>
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">expand_more</span>
            </a>
            <div class="hidden group-hover:block focus-within:block absolute left-0 top-full w-60 bg-surface-card border border-outline-variant rounded-b-lg shadow-lg p-3 z-40">
              <ul class="flex flex-col gap-1 text-[13px]">
                <li><a href="category.php?slug=epaulettes" class="block px-2 py-1.5 rounded bg-surface text-navy font-semibold">Epaulettes</a></li>
                <li><a href="shop.php?cat=badges" class="block px-2 py-1.5 rounded hover:bg-surface text-navy">Cap &amp; Rank Badges</a></li>
              </ul>
            </div>
          </div>

          <div class="group relative">
            <a href="category.php?slug=shoes" class="inline-flex items-center gap-1 px-2.5 py-2.5 min-h-[44px] font-title text-[13px] font-medium text-navy hover:text-gold-dark transition-colors">
              <span>Footwear</span>
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">expand_more</span>
            </a>
            <div class="hidden group-hover:block focus-within:block absolute left-0 top-full w-56 bg-surface-card border border-outline-variant rounded-b-lg shadow-lg p-3 z-40">
              <ul class="flex flex-col gap-1 text-[13px]">
                <li><a href="shop.php?cat=black-oxford" class="block px-2 py-1.5 rounded hover:bg-surface text-navy">Black Oxford Shoes</a></li>
                <li><a href="shop.php?cat=white-deck" class="block px-2 py-1.5 rounded hover:bg-surface text-navy">White Deck Shoes</a></li>
              </ul>
            </div>
          </div>

          <div class="group relative">
            <a href="shop.php?cat=accessories" class="inline-flex items-center gap-1 px-2.5 py-2.5 min-h-[44px] font-title text-[13px] font-medium text-navy hover:text-gold-dark transition-colors">
              <span>Accessories</span>
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">expand_more</span>
            </a>
            <div class="hidden group-hover:block focus-within:block absolute right-0 top-full w-56 bg-surface-card border border-outline-variant rounded-b-lg shadow-lg p-3 z-40">
              <ul class="flex flex-col gap-1 text-[13px]">
                <li><a href="shop.php?cat=lanyards" class="block px-2 py-1.5 rounded hover:bg-surface text-navy">Lanyards &amp; Whistles</a></li>
                <li><a href="shop.php?cat=gloves" class="block px-2 py-1.5 rounded hover:bg-surface text-navy">Ceremonial Gloves</a></li>
              </ul>
            </div>
          </div>

          <div class="group relative">
            <a href="contact.php?type=bulk-order" class="inline-flex items-center gap-1 px-2.5 py-2.5 min-h-[44px] font-title text-[13px] font-semibold text-navy hover:text-gold-dark transition-colors">
              <span>Bulk Orders</span>
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">expand_more</span>
            </a>
            <div class="hidden group-hover:block focus-within:block absolute right-0 top-full w-60 bg-surface-card border border-outline-variant rounded-b-lg shadow-lg p-3 z-40">
              <ul class="flex flex-col gap-1 text-[13px]">
                <li><a href="contact.php?type=bulk-order" class="block px-2 py-1.5 rounded hover:bg-surface text-navy">Training Academy Supply</a></li>
                <li><a href="contact.php?type=ship-crew" class="block px-2 py-1.5 rounded hover:bg-surface text-navy">Merchant Fleet &amp; Crew Kits</a></li>
              </ul>
            </div>
          </div>
        </div>
      </nav>
    </header>

    <main id="product-app" data-product-endpoint="api/product.php?slug=merchant-navy-captain-epaulettes" class="flex-1 flex flex-col gap-10 pb-16">

      <!-- 1. Breadcrumb Strip -->
      <div class="bg-surface-card border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-6 py-3">
          <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs text-on-surface-variant">
            <a href="index.php" class="hover:text-navy transition-colors">Home</a>
            <span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span>
            <a href="categories.php" class="hover:text-navy transition-colors">Categories</a>
            <span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span>
            <a href="category.php?slug=epaulettes" class="hover:text-navy transition-colors">Epaulettes</a>
            <span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span>
            <span id="breadcrumb-product-title" class="text-navy font-semibold" aria-current="page">Merchant Navy Captain Epaulettes</span>
          </nav>
        </div>
      </div>

      <!-- 15. Dynamic Loading Skeleton & Error/Unavailable States (ready for product.php DB hydration) -->
      <section id="product-skeleton" class="hidden max-w-7xl mx-auto w-full px-6 grid grid-cols-12 gap-8" aria-label="Loading product">
        <div class="col-span-6 h-[520px] rounded-xl bg-outline-variant/60 animate-pulse"></div>
        <div class="col-span-6 flex flex-col gap-4">
          <div class="h-8 w-3/4 rounded bg-outline-variant/60 animate-pulse"></div>
          <div class="h-6 w-1/3 rounded bg-outline-variant/60 animate-pulse"></div>
          <div class="h-32 w-full rounded-xl bg-outline-variant/60 animate-pulse"></div>
          <div class="h-12 w-full rounded-lg bg-outline-variant/60 animate-pulse"></div>
        </div>
      </section>

      <section id="product-error-state" class="hidden max-w-7xl mx-auto w-full px-6">
        <div class="bg-surface-card border border-error/30 rounded-xl p-10 text-center flex flex-col items-center gap-3">
          <span class="material-symbols-outlined text-error text-[40px]" aria-hidden="true">error_outline</span>
          <h2 class="font-headline text-xl font-bold text-navy">Product Unavailable</h2>
          <p class="text-sm text-on-surface-variant max-w-md">We could not load this product right now. Please try again or browse our Epaulettes collection.</p>
          <a href="category.php?slug=epaulettes" class="px-6 py-3 min-h-[44px] rounded-lg bg-gold text-on-gold font-bold text-sm">Browse Epaulettes</a>
        </div>
      </section>

      <!-- 2–9. Main Product Hero (Gallery + Info + Variants + Purchase Actions) -->
      <section id="product-main-section" class="max-w-7xl mx-auto w-full px-6">
        <div class="grid grid-cols-12 gap-10 items-start">

          <!-- Left Column: Product Gallery (6 cols) -->
          <div class="col-span-6 flex flex-col gap-4 sticky top-36">
            <div class="relative bg-surface-card border border-outline-variant rounded-xl overflow-hidden group">
              <div id="gallery-zoom-container" class="relative aspect-square w-full overflow-hidden bg-surface cursor-zoom-in">
                <img id="main-product-image" src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Merchant Navy Captain Epaulettes — Front View" class="w-full h-full object-cover transition-transform duration-300 ease-out group-hover:scale-125">
              </div>

              <!-- Image Counter -->
              <div id="gallery-counter" class="absolute bottom-3 left-3 px-3 py-1 rounded-full bg-navy/85 text-on-navy text-xs font-semibold tabular-nums">
                1 / 4
              </div>

              <!-- Fullscreen Trigger -->
              <button id="open-fullscreen-btn" type="button" aria-label="View fullscreen image" class="absolute bottom-3 right-3 w-11 h-11 rounded-full bg-surface-card/95 border border-outline-variant text-navy hover:border-gold flex items-center justify-center shadow-sm transition-colors">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">fullscreen</span>
              </button>

              <!-- Wishlist & Share Floating Icons on Gallery -->
              <div class="absolute top-3 right-3 flex flex-col gap-2">
                <button id="gallery-wishlist-btn" type="button" aria-label="Add to Wishlist" class="w-11 h-11 rounded-full bg-surface-card/95 border border-outline-variant text-navy hover:text-error flex items-center justify-center shadow-sm transition-colors">
                  <span class="material-symbols-outlined text-[20px]" aria-hidden="true">favorite_border</span>
                </button>
                <a href="#share-panel" aria-label="Share this product" class="w-11 h-11 rounded-full bg-surface-card/95 border border-outline-variant text-navy hover:border-gold flex items-center justify-center shadow-sm transition-colors">
                  <span class="material-symbols-outlined text-[20px]" aria-hidden="true">share</span>
                </a>
              </div>
            </div>

            <!-- Thumbnails (Front, Back, Close-up, Detail) -->
            <div class="grid grid-cols-4 gap-3" role="list" aria-label="Product views">
              <button type="button" data-idx="0" data-src="../../images/cat_epaulettes.jpg" data-label="Front View" class="gallery-thumb rounded-lg border-2 border-gold bg-surface-card overflow-hidden aspect-square p-1 transition-all">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Front view thumbnail" class="w-full h-full object-cover rounded">
              </button>
              <button type="button" data-idx="1" data-src="../../images/hero_merchant_banner.jpg" data-label="Back &amp; Lining View" class="gallery-thumb rounded-lg border border-outline-variant hover:border-navy bg-surface-card overflow-hidden aspect-square p-1 transition-all">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrDJbysnMgJkOEtAaL6uBSA_QWQQ8O98ZawoONEjptWsrxgymP7S9Ul3RHKwLrlRatGRwTeAIExexlztXEb7vx0A358nBWjHI22v0293kaI8mNyG4VoVTgVFbxWeuN-7Rv_uKfqwkDovnjPohYmRH7nhGhM5Vo1UI27uAHuIrlL0paGnTIIwAczsu1Ey8dS6BUu3MrofSFsmo0btJDh2wwc70w5NW_yBdN6xKf2npO6tTfTROKI9CqJEHunrKPzXXw" alt="Back view thumbnail" class="w-full h-full object-cover rounded">
              </button>
              <button type="button" data-idx="2" data-src="../../images/cat_badges.jpg" data-label="Gold Stripe Close-up" class="gallery-thumb rounded-lg border border-outline-variant hover:border-navy bg-surface-card overflow-hidden aspect-square p-1 transition-all">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrDFfyyPPSQpuzouwLg23ZdTO37Hyz4VPYu9ei0CbBtHtB09LAw_JxIQD0bnHZcmLPCFoTesU-N-Bf_yKaYvF6uWM39A7MFfzH2h-nsUCB0QQl9WxwdFxEMlolXaWV8UxGJVQK3jAZtezpCvCXPZqvqegNbuRQ71PZPgZRvPuBzQHX2wW1jnajSZShsXlNvcu3MGMexQ6y2GVatmhZPNQJsw-xAl1db15MF-lXhEKICUKl9XgHs" alt="Close-up view thumbnail" class="w-full h-full object-cover rounded">
              </button>
              <button type="button" data-idx="3" data-src="../../images/hero_navy_banner.jpg" data-label="Uniform Shoulder Detail" class="gallery-thumb rounded-lg border border-outline-variant hover:border-navy bg-surface-card overflow-hidden aspect-square p-1 transition-all">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrAMLcAMuFE6A7ScTJG5s8k6kx5LbctbYJ1kCmvl753LbTXh8hUbIhf9K5wh4SU4A7vqPby8qbGgpXVPd7lMH-YlrAIoIRX9kPOlCq3u-gFkYQ8mN-GXKyIAuB5S1ddGmEClGH6FppyVk2thN1f6FmQE21EDgOXoxCKe1EM5Xcz2P1Ap29sVfRVQTh6AcjZ-3FzQpybwJcj-pnfFH03pXnASJdW_u04_cc-cORKBFiKN_DL3VxZCY0ukKWas" alt="Detail view thumbnail" class="w-full h-full object-cover rounded">
              </button>
            </div>
          </div>

          <!-- Right Column: Product Info, Variants, Delivery, Actions, Share, Trust (6 cols) -->
          <div class="col-span-6 bg-surface-card border border-outline-variant rounded-xl p-6 flex flex-col gap-5 shadow-sm">

            <!-- 3. Product Info -->
            <div class="flex flex-col gap-2 border-b border-outline-variant pb-4">
              <div class="flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                  <span id="prod-service" class="px-2.5 py-1 rounded bg-navy text-on-navy text-[11px] font-semibold uppercase tracking-wider">Merchant Navy</span>
                  <span id="prod-rank-badge" class="px-2.5 py-1 rounded bg-gold-soft text-navy text-[11px] font-semibold">Captain (4 Stripes)</span>
                </div>
                <span id="prod-sku" class="text-xs text-on-surface-variant font-mono">SKU: RR-MN-EP-CAPT-01</span>
              </div>

              <h1 id="prod-title" class="font-headline text-2xl font-bold text-navy leading-snug">Merchant Navy Captain Epaulettes</h1>

              <div class="flex items-center gap-3">
                <a href="#reviews-section" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded bg-rating-green text-on-rating-green text-xs font-bold tabular-nums">
                  <span>4.8</span>
                  <span class="material-symbols-outlined text-[14px]" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
                </a>
                <a href="#reviews-section" class="text-xs font-medium text-on-surface-variant hover:text-navy underline">142 Verified Reviews</a>
                <span class="text-outline-variant" aria-hidden="true">|</span>
                <span id="prod-unit" class="text-xs font-semibold text-navy">Unit: 1 Pair (2 Shoulder Boards)</span>
              </div>

              <div class="flex flex-wrap items-baseline gap-3 pt-2">
                <span id="prod-price" class="font-headline text-3xl font-bold text-navy tabular-nums">₹1,279</span>
                <span id="prod-mrp" class="text-base text-on-surface-variant line-through tabular-nums">₹1,599</span>
                <span id="prod-discount" class="px-2 py-0.5 rounded bg-rating-green text-on-rating-green text-xs font-bold tabular-nums">20% OFF</span>
                <span class="text-xs text-on-surface-variant">Inclusive of GST</span>
              </div>

              <div id="prod-stock-banner" class="flex items-center gap-1.5 text-xs font-semibold text-rating-green pt-1">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">check_circle</span>
                <span id="prod-stock-text">In Stock — 14 pairs ready to ship</span>
              </div>
            </div>

            <!-- 4. Variant Selectors -->
            <div class="flex flex-col gap-4 border-b border-outline-variant pb-5">
              <!-- Rank -->
              <div class="flex flex-col gap-2">
                <div class="flex items-center justify-between">
                  <span class="font-title text-xs font-bold uppercase tracking-wider text-navy">Rank: <span id="selected-rank-label" class="font-semibold text-on-surface-variant normal-case">Captain (4 Stripes)</span></span>
                </div>
                <div class="flex flex-wrap gap-2" role="radiogroup" aria-label="Select Rank">
                  <button type="button" data-variant="rank" data-value="Captain (4 Stripes)" data-price="1279" data-mrp="1599" data-sku="RR-MN-EP-CAPT-01" data-stock="14" class="variant-chip px-3.5 py-2 min-h-[44px] rounded-lg border-2 border-gold bg-gold-soft text-navy text-xs font-bold transition-colors">Captain (4 Stripes)</button>
                  <button type="button" data-variant="rank" data-value="Chief Officer (3 Stripes)" data-price="1149" data-mrp="1449" data-sku="RR-MN-EP-CO-01" data-stock="18" class="variant-chip px-3.5 py-2 min-h-[44px] rounded-lg border border-outline-variant bg-surface-card hover:border-navy text-navy text-xs font-medium transition-colors">Chief Officer (3 Stripes)</button>
                  <button type="button" data-variant="rank" data-value="Second Officer (2 Stripes)" data-price="999" data-mrp="1249" data-sku="RR-MN-EP-2O-01" data-stock="9" class="variant-chip px-3.5 py-2 min-h-[44px] rounded-lg border border-outline-variant bg-surface-card hover:border-navy text-navy text-xs font-medium transition-colors">Second Officer (2 Stripes)</button>
                  <button type="button" data-variant="rank" data-value="Cadet (1 Stripe)" data-price="799" data-mrp="999" data-sku="RR-MN-EP-CDT-01" data-stock="0" class="variant-chip px-3.5 py-2 min-h-[44px] rounded-lg border border-outline-variant bg-surface-card hover:border-navy text-navy text-xs font-medium transition-colors">Cadet (Out of Stock Demo)</button>
                </div>
              </div>

              <!-- Colour -->
              <div class="flex flex-col gap-2">
                <span class="font-title text-xs font-bold uppercase tracking-wider text-navy">Colour: <span id="selected-colour-label" class="font-semibold text-on-surface-variant normal-case">Gold on Navy</span></span>
                <div class="flex flex-wrap gap-2" role="radiogroup" aria-label="Select Colour">
                  <button type="button" data-variant="colour" data-value="Gold on Navy" data-img="../../images/cat_epaulettes.jpg" class="variant-chip px-3.5 py-2 min-h-[44px] rounded-lg border-2 border-gold bg-gold-soft text-navy text-xs font-bold transition-colors">Gold on Navy</button>
                  <button type="button" data-variant="colour" data-value="Gold on Black" data-img="../../images/hero_merchant_banner.jpg" class="variant-chip px-3.5 py-2 min-h-[44px] rounded-lg border border-outline-variant bg-surface-card hover:border-navy text-navy text-xs font-medium transition-colors">Gold on Black</button>
                  <button type="button" disabled aria-disabled="true" class="px-3.5 py-2 min-h-[44px] rounded-lg border border-outline-variant bg-surface text-on-surface-variant text-xs font-medium line-through cursor-not-allowed">Silver on Navy (Unavailable)</button>
                </div>
              </div>

              <!-- Size + Size Guide -->
              <div class="flex flex-col gap-2">
                <div class="flex items-center justify-between">
                  <span class="font-title text-xs font-bold uppercase tracking-wider text-navy">Size: <span id="selected-size-label" class="font-semibold text-on-surface-variant normal-case">Standard (12.5 x 5 cm)</span></span>
                  <button id="open-size-guide-btn" type="button" class="inline-flex items-center gap-1 text-xs font-semibold text-navy hover:text-gold-dark underline">
                    <span class="material-symbols-outlined text-[15px]" aria-hidden="true">straighten</span>
                    <span>Size Guide</span>
                  </button>
                </div>
                <div class="flex flex-wrap gap-2" role="radiogroup" aria-label="Select Size">
                  <button type="button" data-variant="size" data-value="Standard (12.5 x 5 cm)" class="variant-chip px-3.5 py-2 min-h-[44px] rounded-lg border-2 border-gold bg-gold-soft text-navy text-xs font-bold transition-colors">Standard (12.5 x 5 cm)</button>
                  <button type="button" data-variant="size" data-value="Long (13.5 x 5.5 cm)" class="variant-chip px-3.5 py-2 min-h-[44px] rounded-lg border border-outline-variant bg-surface-card hover:border-navy text-navy text-xs font-medium transition-colors">Long (13.5 x 5.5 cm)</button>
                </div>
              </div>

              <!-- Backing Type -->
              <div class="flex flex-col gap-2">
                <span class="font-title text-xs font-bold uppercase tracking-wider text-navy">Backing Type: <span id="selected-backing-label" class="font-semibold text-on-surface-variant normal-case">Slip-on Sleeve</span></span>
                <div class="flex flex-wrap gap-2" role="radiogroup" aria-label="Select Backing Type">
                  <button type="button" data-variant="backing" data-value="Slip-on Sleeve" class="variant-chip px-3.5 py-2 min-h-[44px] rounded-lg border-2 border-gold bg-gold-soft text-navy text-xs font-bold transition-colors">Slip-on Sleeve</button>
                  <button type="button" data-variant="backing" data-value="Velcro Fastener" class="variant-chip px-3.5 py-2 min-h-[44px] rounded-lg border border-outline-variant bg-surface-card hover:border-navy text-navy text-xs font-medium transition-colors">Velcro Fastener</button>
                </div>
              </div>
            </div>

            <!-- 5. Quantity Stepper & Dynamic Total -->
            <div class="flex flex-wrap items-center justify-between gap-4">
              <div class="flex items-center gap-3">
                <span class="font-title text-xs font-bold uppercase tracking-wider text-navy">Quantity</span>
                <div class="inline-flex items-center border border-outline-variant rounded-lg bg-surface-card">
                  <button id="qty-dec" type="button" aria-label="Decrease quantity" class="w-11 h-11 flex items-center justify-center text-navy hover:bg-surface rounded-l-lg transition-colors">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">remove</span>
                  </button>
                  <input id="qty-input" type="number" value="1" min="1" max="14" aria-label="Quantity" class="w-12 h-11 text-center border-0 bg-transparent text-sm font-bold text-navy tabular-nums focus:ring-0 p-0" readonly>
                  <button id="qty-inc" type="button" aria-label="Increase quantity" class="w-11 h-11 flex items-center justify-center text-navy hover:bg-surface rounded-r-lg transition-colors">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
                  </button>
                </div>
              </div>
              <div class="text-right">
                <span class="text-xs text-on-surface-variant block">Dynamic Total</span>
                <span id="dynamic-total" class="font-headline text-lg font-bold text-navy tabular-nums">₹1,279</span>
              </div>
            </div>

            <!-- 7. Primary Action Buttons (In-Stock) -->
            <div id="in-stock-actions" class="flex flex-col gap-3">
              <div class="grid grid-cols-2 gap-3">
                <button id="add-to-cart-btn" type="button" class="inline-flex items-center justify-center gap-2 min-h-[48px] px-5 py-3 rounded-lg bg-gold hover:bg-gold/90 text-on-gold font-title text-sm font-bold transition-colors shadow-sm">
                  <span class="material-symbols-outlined text-[20px]" aria-hidden="true">shopping_cart</span>
                  <span>Add to Cart</span>
                </button>
                <button id="buy-now-btn" type="button" class="inline-flex items-center justify-center gap-2 min-h-[48px] px-5 py-3 rounded-lg bg-navy hover:bg-navy-light text-on-navy font-title text-sm font-bold transition-colors shadow-sm">
                  <span class="material-symbols-outlined text-[20px] text-gold" aria-hidden="true">bolt</span>
                  <span>Buy Now</span>
                </button>
              </div>

              <div class="grid grid-cols-12 gap-3">
                <a id="whatsapp-enquire-btn" href="https://wa.me/919999999999?text=Hello%20RR%20Enterprises%2C%20I%20would%20like%20to%20enquire%20about%20Merchant%20Navy%20Captain%20Epaulettes%20(Standard%2C%20Slip-on%20Sleeve)." target="_blank" rel="noopener noreferrer" class="col-span-9 inline-flex items-center justify-center gap-2 min-h-[48px] px-4 py-3 rounded-lg bg-whatsapp hover:bg-whatsapp/90 text-on-whatsapp font-title text-sm font-semibold transition-colors">
                  <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chat</span>
                  <span>Enquire on WhatsApp</span>
                </a>
                <button id="wishlist-action-btn" type="button" aria-label="Save to Wishlist" class="col-span-3 inline-flex items-center justify-center gap-1.5 min-h-[48px] px-3 py-3 rounded-lg border border-outline-variant bg-surface-card hover:border-navy text-navy font-title text-xs font-semibold transition-colors">
                  <span class="material-symbols-outlined text-[20px]" aria-hidden="true">favorite_border</span>
                  <span>Wishlist</span>
                </button>
              </div>
              <p id="cart-feedback-msg" class="hidden text-xs font-semibold text-rating-green flex items-center gap-1.5"></p>
            </div>

            <!-- 7b. Out-of-Stock Replacement ("Notify Me") -->
            <div id="out-of-stock-actions" class="hidden bg-surface border border-outline-variant rounded-xl p-4 flex flex-col gap-3">
              <div class="flex items-center gap-2 text-error text-xs font-bold">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">inventory_2</span>
                <span>Currently Out of Stock for this variant</span>
              </div>
              <form id="inline-notify-form" class="flex items-center gap-2">
                <input id="inline-notify-email" type="email" required placeholder="Enter email for restock alert" class="flex-1 min-h-[48px] rounded-lg border border-outline-variant px-3.5 text-sm text-navy focus:border-navy focus:ring-gold">
                <button type="submit" class="min-h-[48px] px-5 rounded-lg bg-gold text-on-gold font-bold text-sm shrink-0">Notify Me</button>
              </form>
              <p id="inline-notify-msg" class="hidden text-xs font-semibold text-rating-green"></p>
            </div>

            <!-- 6. Check Delivery Availability -->
            <div class="bg-surface border border-outline-variant rounded-xl p-4 flex flex-col gap-2.5">
              <label for="pin-input" class="font-title text-xs font-bold uppercase tracking-wider text-navy flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[16px] text-gold-dark" aria-hidden="true">location_on</span>
                <span>Check Delivery Availability</span>
              </label>
              <form id="pin-check-form" class="flex items-center gap-2">
                <input id="pin-input" type="text" maxlength="6" inputmode="numeric" placeholder="Enter 6-digit PIN code (e.g. 110010)" class="flex-1 min-h-[48px] rounded-lg border border-outline-variant bg-surface-card px-3.5 text-sm text-navy focus:border-navy focus:ring-gold">
                <button type="submit" class="min-h-[48px] px-5 rounded-lg bg-navy hover:bg-navy-light text-on-navy font-title text-xs font-bold transition-colors shrink-0">Check</button>
              </form>
              <div id="pin-result" class="text-xs text-on-surface-variant flex flex-wrap items-center gap-3">
                <span class="inline-flex items-center gap-1 text-rating-green font-semibold"><span class="material-symbols-outlined text-[15px]" aria-hidden="true">local_shipping</span> Estimated delivery: 3–5 business days</span>
                <span>• Free shipping above ₹999</span>
                <span>• COD Available</span>
              </div>
            </div>

            <!-- 8. Share Panel -->
            <div id="share-panel" class="flex flex-wrap items-center justify-between gap-3 border-t border-outline-variant pt-4">
              <span class="font-title text-xs font-bold uppercase tracking-wider text-navy">Share Product</span>
              <div class="flex flex-wrap items-center gap-2">
                <a href="https://wa.me/?text=Check%20out%20Merchant%20Navy%20Captain%20Epaulettes%20at%20RR%20Enterprises" target="_blank" rel="noopener noreferrer" aria-label="Share on WhatsApp" class="px-3 py-2 min-h-[44px] rounded-lg border border-outline-variant hover:border-whatsapp text-xs font-semibold text-navy inline-flex items-center gap-1.5">WhatsApp</a>
                <a href="https://facebook.com/sharer/sharer.php" target="_blank" rel="noopener noreferrer" aria-label="Share on Facebook" class="px-3 py-2 min-h-[44px] rounded-lg border border-outline-variant hover:border-navy text-xs font-semibold text-navy inline-flex items-center">Facebook</a>
                <a href="https://x.com/intent/tweet" target="_blank" rel="noopener noreferrer" aria-label="Share on X" class="px-3 py-2 min-h-[44px] rounded-lg border border-outline-variant hover:border-navy text-xs font-semibold text-navy inline-flex items-center">X</a>
                <a href="https://t.me/share/url" target="_blank" rel="noopener noreferrer" aria-label="Share on Telegram" class="px-3 py-2 min-h-[44px] rounded-lg border border-outline-variant hover:border-navy text-xs font-semibold text-navy inline-flex items-center">Telegram</a>
                <a href="mailto:?subject=Merchant%20Navy%20Captain%20Epaulettes" aria-label="Share via Email" class="px-3 py-2 min-h-[44px] rounded-lg border border-outline-variant hover:border-navy text-xs font-semibold text-navy inline-flex items-center">Email</a>
                <button id="copy-link-btn" type="button" class="px-3 py-2 min-h-[44px] rounded-lg bg-surface border border-outline-variant hover:border-gold text-xs font-semibold text-navy inline-flex items-center gap-1">
                  <span class="material-symbols-outlined text-[15px]" aria-hidden="true">content_copy</span>
                  <span>Copy Link</span>
                </button>
              </div>
            </div>

            <!-- 9. Trust Row (Outline Icons) -->
            <div class="grid grid-cols-4 gap-2 border-t border-outline-variant pt-4">
              <div class="flex flex-col items-center text-center gap-1 p-2 rounded-lg bg-surface">
                <span class="material-symbols-outlined text-navy text-[22px]" aria-hidden="true">verified_user</span>
                <span class="text-[11px] font-semibold text-navy">Secure Payments</span>
              </div>
              <div class="flex flex-col items-center text-center gap-1 p-2 rounded-lg bg-surface">
                <span class="material-symbols-outlined text-navy text-[22px]" aria-hidden="true">receipt_long</span>
                <span class="text-[11px] font-semibold text-navy">GST Invoice</span>
              </div>
              <div class="flex flex-col items-center text-center gap-1 p-2 rounded-lg bg-surface">
                <span class="material-symbols-outlined text-navy text-[22px]" aria-hidden="true">assignment_return</span>
                <span class="text-[11px] font-semibold text-navy">7-Day Returns</span>
              </div>
              <div class="flex flex-col items-center text-center gap-1 p-2 rounded-lg bg-surface">
                <span class="material-symbols-outlined text-navy text-[22px]" aria-hidden="true">support_agent</span>
                <span class="text-[11px] font-semibold text-navy">Customer Support</span>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- 10. Product Info Tabs (Desktop) -->
      <section aria-label="Product Information" class="max-w-7xl mx-auto w-full px-6">
        <div class="bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm">
          <div class="flex items-center border-b border-outline-variant bg-surface px-4 overflow-x-auto" role="tablist">
            <button type="button" role="tab" aria-selected="true" data-tab-target="tab-desc" class="info-tab px-5 py-4 min-h-[48px] font-title text-sm font-bold text-navy border-b-2 border-gold bg-surface-card shrink-0">Description</button>
            <button type="button" role="tab" aria-selected="false" data-tab-target="tab-specs" class="info-tab px-5 py-4 min-h-[48px] font-title text-sm font-semibold text-on-surface-variant hover:text-navy shrink-0">Specifications</button>
            <button type="button" role="tab" aria-selected="false" data-tab-target="tab-pack" class="info-tab px-5 py-4 min-h-[48px] font-title text-sm font-semibold text-on-surface-variant hover:text-navy shrink-0">Package Contents</button>
            <button type="button" role="tab" aria-selected="false" data-tab-target="tab-care" class="info-tab px-5 py-4 min-h-[48px] font-title text-sm font-semibold text-on-surface-variant hover:text-navy shrink-0">Care Instructions</button>
            <button type="button" role="tab" aria-selected="false" data-tab-target="tab-ship" class="info-tab px-5 py-4 min-h-[48px] font-title text-sm font-semibold text-on-surface-variant hover:text-navy shrink-0">Shipping, Return &amp; Refund</button>
          </div>

          <div class="p-6">
            <div id="tab-desc" role="tabpanel" class="info-panel flex flex-col gap-3 max-w-prose text-sm text-on-surface-variant leading-relaxed">
              <h2 class="font-headline text-lg font-bold text-navy">Merchant Navy Captain Epaulettes (4 Gold Stripes)</h2>
              <p>Crafted for Merchant Navy Masters and Captains, this pair of shoulder boards features four crisp metallic gold-laced stripes with a traditional executive loop on deep navy wool-blend fabric.</p>
              <p>Built with a firm internal stiffener so the boards sit flat on white and ceremonial uniform shirts without curling at the edges.</p>
            </div>

            <div id="tab-specs" role="tabpanel" class="info-panel hidden">
              <h2 class="font-headline text-lg font-bold text-navy mb-4">Technical Specifications</h2>
              <table class="w-full max-w-2xl text-sm border border-outline-variant rounded-lg overflow-hidden">
                <tbody class="divide-y divide-outline-variant">
                  <tr><th class="bg-surface px-4 py-3 text-left font-semibold text-navy w-48">Material</th><td class="px-4 py-3 text-on-surface-variant">High-density navy wool-blend base with metallic gold bullion lace</td></tr>
                  <tr><th class="bg-surface px-4 py-3 text-left font-semibold text-navy">Colour</th><td class="px-4 py-3 text-on-surface-variant">Gold on Navy</td></tr>
                  <tr><th class="bg-surface px-4 py-3 text-left font-semibold text-navy">SKU</th><td class="px-4 py-3 text-on-surface-variant font-mono">RR-MN-EP-CAPT-01</td></tr>
                  <tr><th class="bg-surface px-4 py-3 text-left font-semibold text-navy">HSN Code</th><td class="px-4 py-3 text-on-surface-variant font-mono">58109290</td></tr>
                  <tr><th class="bg-surface px-4 py-3 text-left font-semibold text-navy">Dimensions</th><td class="px-4 py-3 text-on-surface-variant">12.5 cm x 5.0 cm (Standard)</td></tr>
                  <tr><th class="bg-surface px-4 py-3 text-left font-semibold text-navy">Unit</th><td class="px-4 py-3 text-on-surface-variant">1 Pair (Left &amp; Right)</td></tr>
                </tbody>
              </table>
            </div>

            <div id="tab-pack" role="tabpanel" class="info-panel hidden max-w-prose text-sm text-on-surface-variant">
              <h2 class="font-headline text-lg font-bold text-navy mb-3">Package Contents</h2>
              <ul class="list-disc pl-5 flex flex-col gap-1.5">
                <li>1 Pair (2 pieces) of Merchant Navy Captain 4-Stripe Epaulettes</li>
                <li>Protective poly-sleeve &amp; rigid backing card</li>
                <li>Tax Invoice with GSTIN details</li>
              </ul>
            </div>

            <div id="tab-care" role="tabpanel" class="info-panel hidden max-w-prose text-sm text-on-surface-variant">
              <h2 class="font-headline text-lg font-bold text-navy mb-3">Care Instructions</h2>
              <ul class="list-disc pl-5 flex flex-col gap-1.5">
                <li>Remove epaulettes before washing or dry-cleaning your uniform shirt.</li>
                <li>Wipe metallic gold stripes gently with a dry, soft microfibre cloth.</li>
                <li>Store flat in a dry box away from moisture and perfume spray.</li>
              </ul>
            </div>

            <div id="tab-ship" role="tabpanel" class="info-panel hidden max-w-prose text-sm text-on-surface-variant flex flex-col gap-2">
              <h2 class="font-headline text-lg font-bold text-navy mb-1">Shipping, Return &amp; Refund</h2>
              <p>Orders placed before 2:00 PM IST dispatch the same business day. Free pan-India shipping on orders above ₹999 (₹79 flat shipping below ₹999).</p>
              <p>Eligible for a 7-day unused return or size exchange in original packaging. Refunds are processed within 3–5 business days after pickup inspection.</p>
            </div>
          </div>
        </div>
      </section>

      <!-- 12. Complete Your Uniform (Nothing pre-selected) -->
      <section aria-label="Complete Your Uniform" class="max-w-7xl mx-auto w-full px-6">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-6 flex flex-col gap-5 shadow-sm">
          <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
              <h2 class="font-headline text-xl font-bold text-navy">Complete Your Uniform</h2>
              <p class="text-xs text-on-surface-variant mt-0.5">Select any matching accessories below to add together to your cart.</p>
            </div>
            <div class="flex items-center gap-4">
              <div class="text-right">
                <span class="text-xs text-on-surface-variant block">Selected Items Total</span>
                <span id="bundle-total" class="font-headline text-lg font-bold text-navy tabular-nums">₹0</span>
              </div>
              <button id="add-bundle-btn" type="button" disabled class="min-h-[44px] px-5 py-2.5 rounded-lg bg-gold text-on-gold font-title text-sm font-bold disabled:bg-outline-variant disabled:text-on-surface-variant disabled:cursor-not-allowed transition-colors">Add Selected to Cart</button>
            </div>
          </div>

          <div class="grid grid-cols-4 gap-4">
            <label class="border border-outline-variant rounded-xl p-3 flex items-center gap-3 cursor-pointer hover:border-gold transition-colors">
              <input type="checkbox" class="bundle-cb rounded text-navy focus:ring-gold w-5 h-5" data-price="1499" data-name="Merchant Navy Officer Cap">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrAaMy28-7IVNhfgn5jgXrUpeNYX2zog7PNvKt6Rl_QY-m5M3Of1afEVOGAto6QqG6f7aX4wy2xua8o346ICLf-W94xNsfnij2FOiYYVVFvlHjC65ak6JqAzXN7h6h9hqckN9lVXotE3ZMz4qFhxnn4huP04fMzOGw2p4ctCtMV-dotR7cD8sggHRHl8-oWZ68ckqXuqxNZ_JqJF_rlJihL6Wun4OfcgCsU-rF_PuLz9c5k89bN_Bz56ap32YD0JJQ" alt="Merchant Navy Officer Cap" class="w-16 h-16 rounded-lg object-cover shrink-0">
              <div class="min-w-0">
                <span class="font-title text-xs font-bold text-navy line-clamp-2">Merchant Navy Officer Cap</span>
                <span class="text-sm font-bold text-navy tabular-nums block mt-1">₹1,499</span>
              </div>
            </label>
            <label class="border border-outline-variant rounded-xl p-3 flex items-center gap-3 cursor-pointer hover:border-gold transition-colors">
              <input type="checkbox" class="bundle-cb rounded text-navy focus:ring-gold w-5 h-5" data-price="649" data-name="Anchor Buckle Parade Belt">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrDsluQrgRiFFJOLi5f2doui5h7CbyKm7yqQ643853dWYYiXide0BnpouieFDxCcKmft-DTcHZAiPTUOVaJmw_8oOKkAt3bDXgJfYwN1L4zTMVPaZRiHgm3Ejyd722I4IOvkgBWZPb273CxPhx5WNudNMEFz5lNPVqvMRwVklql5kxPNb4sV-5BthWmAuRM9uxveEbysfN3N5c_COqW5t-gUMShk4ihQirKUBASYeTfk1Cv_" alt="Anchor Buckle Parade Belt" class="w-16 h-16 rounded-lg object-cover shrink-0">
              <div class="min-w-0">
                <span class="font-title text-xs font-bold text-navy line-clamp-2">Anchor Buckle Parade Belt</span>
                <span class="text-sm font-bold text-navy tabular-nums block mt-1">₹649</span>
              </div>
            </label>
            <label class="border border-outline-variant rounded-xl p-3 flex items-center gap-3 cursor-pointer hover:border-gold transition-colors">
              <input type="checkbox" class="bundle-cb rounded text-navy focus:ring-gold w-5 h-5" data-price="449" data-name="Gold Bullion Cap Badge">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrDFfyyPPSQpuzouwLg23ZdTO37Hyz4VPYu9ei0CbBtHtB09LAw_JxIQD0bnHZcmLPCFoTesU-N-Bf_yKaYvF6uWM39A7MFfzH2h-nsUCB0QQl9WxwdFxEMlolXaWV8UxGJVQK3jAZtezpCvCXPZqvqegNbuRQ71PZPgZRvPuBzQHX2wW1jnajSZShsXlNvcu3MGMexQ6y2GVatmhZPNQJsw-xAl1db15MF-lXhEKICUKl9XgHs" alt="Gold Bullion Cap Badge" class="w-16 h-16 rounded-lg object-cover shrink-0">
              <div class="min-w-0">
                <span class="font-title text-xs font-bold text-navy line-clamp-2">Gold Bullion Cap Badge</span>
                <span class="text-sm font-bold text-navy tabular-nums block mt-1">₹449</span>
              </div>
            </label>
            <label class="border border-outline-variant rounded-xl p-3 flex items-center gap-3 cursor-pointer hover:border-gold transition-colors">
              <input type="checkbox" class="bundle-cb rounded text-navy focus:ring-gold w-5 h-5" data-price="1899" data-name="Black Leather Oxford Shoes">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrAz-O-UCmhiihkUrRzmLYB7gtYFpVb_SN2DUnE-tr6-rlJMoDtvKBdpfxNwL-DJ2cAWfumPRJ7UCrAR8kOVMvf8WXltORUclKWALeyElRoosQpE8Ocs1JR5uj0cRyNjat_z22FAzDU0C7Iiz2tudueXs-xdDvCZJFhcqsjWnSRvUPLMb43Bglt48jNTsj28F_-LcukkBZVLRs1G80_Svn6VGVu92Fyv-5lODpWu0l3-0JhBsdrSUHG4nHk" alt="Black Leather Oxford Shoes" class="w-16 h-16 rounded-lg object-cover shrink-0">
              <div class="min-w-0">
                <span class="font-title text-xs font-bold text-navy line-clamp-2">Black Leather Oxford Shoes</span>
                <span class="text-sm font-bold text-navy tabular-nums block mt-1">₹1,899</span>
              </div>
            </label>
          </div>
          <p id="bundle-feedback" class="hidden text-xs font-semibold text-rating-green"></p>
        </div>
      </section>

      <!-- 11. Customer Reviews -->
      <section id="reviews-section" aria-label="Customer Reviews" class="max-w-7xl mx-auto w-full px-6">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-6 flex flex-col gap-6 shadow-sm">
          <div class="flex flex-wrap items-center justify-between gap-4 border-b border-outline-variant pb-4">
            <div>
              <h2 class="font-headline text-xl font-bold text-navy">Customer Reviews</h2>
              <p class="text-xs text-on-surface-variant mt-0.5">Feedback from verified RR Enterprises buyers</p>
            </div>
            <div class="flex items-center gap-3">
              <select id="review-sort" aria-label="Sort reviews" class="min-h-[44px] rounded-lg border border-outline-variant text-xs font-semibold text-navy px-3">
                <option value="recent">Most Recent</option>
                <option value="highest">Highest Rated</option>
                <option value="lowest">Lowest Rated</option>
              </select>
              <button id="open-review-modal" type="button" class="min-h-[44px] px-4 py-2 rounded-lg bg-navy text-on-navy font-title text-xs font-bold">Write a Review</button>
            </div>
          </div>

          <div class="grid grid-cols-12 gap-8 items-start">
            <!-- Rating Summary & Breakdown Bars -->
            <div class="col-span-4 bg-surface rounded-xl p-5 flex flex-col gap-4">
              <div class="flex items-baseline gap-2">
                <span class="font-headline text-4xl font-bold text-navy tabular-nums">4.8</span>
                <span class="text-sm text-on-surface-variant">/ 5 (142 reviews)</span>
              </div>
              <div class="flex flex-col gap-2 text-xs">
                <div class="flex items-center gap-2"><span class="w-8 font-semibold text-navy">5★</span><div class="flex-1 h-2 rounded-full bg-outline-variant overflow-hidden"><div class="h-full bg-gold w-[82%]"></div></div><span class="w-8 text-right text-on-surface-variant tabular-nums">82%</span></div>
                <div class="flex items-center gap-2"><span class="w-8 font-semibold text-navy">4★</span><div class="flex-1 h-2 rounded-full bg-outline-variant overflow-hidden"><div class="h-full bg-gold w-[12%]"></div></div><span class="w-8 text-right text-on-surface-variant tabular-nums">12%</span></div>
                <div class="flex items-center gap-2"><span class="w-8 font-semibold text-navy">3★</span><div class="flex-1 h-2 rounded-full bg-outline-variant overflow-hidden"><div class="h-full bg-gold w-[4%]"></div></div><span class="w-8 text-right text-on-surface-variant tabular-nums">4%</span></div>
                <div class="flex items-center gap-2"><span class="w-8 font-semibold text-navy">2★</span><div class="flex-1 h-2 rounded-full bg-outline-variant overflow-hidden"><div class="h-full bg-gold w-[1%]"></div></div><span class="w-8 text-right text-on-surface-variant tabular-nums">1%</span></div>
                <div class="flex items-center gap-2"><span class="w-8 font-semibold text-navy">1★</span><div class="flex-1 h-2 rounded-full bg-outline-variant overflow-hidden"><div class="h-full bg-gold w-[1%]"></div></div><span class="w-8 text-right text-on-surface-variant tabular-nums">1%</span></div>
              </div>
            </div>

            <!-- Review List + Empty State -->
            <div class="col-span-8 flex flex-col gap-4">
              <div id="reviews-list" class="flex flex-col gap-4"></div>
              <div id="reviews-empty" class="hidden border border-outline-variant rounded-xl p-8 text-center text-sm text-on-surface-variant">
                No reviews yet.
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- 13. Recommendation Grids (Frequently Bought Together, Similar Products, Customers Also Viewed, Recently Viewed) -->
      <section aria-label="Frequently Bought Together" class="max-w-7xl mx-auto w-full px-6 flex flex-col gap-4">
        <h2 class="font-headline text-xl font-bold text-navy">Frequently Bought Together</h2>
        <div id="grid-fbt" class="grid grid-cols-4 gap-4 items-stretch"></div>
      </section>

      <section aria-label="Similar Products" class="max-w-7xl mx-auto w-full px-6 flex flex-col gap-4">
        <h2 class="font-headline text-xl font-bold text-navy">Similar Products</h2>
        <div id="grid-similar" class="grid grid-cols-4 gap-4 items-stretch"></div>
      </section>

      <section aria-label="Customers Also Viewed" class="max-w-7xl mx-auto w-full px-6 flex flex-col gap-4">
        <h2 class="font-headline text-xl font-bold text-navy">Customers Also Viewed</h2>
        <div id="grid-also-viewed" class="grid grid-cols-4 gap-4 items-stretch"></div>
      </section>

      <section id="recently-viewed-section" aria-label="Recently Viewed" class="hidden max-w-7xl mx-auto w-full px-6 flex flex-col gap-4">
        <h2 class="font-headline text-xl font-bold text-navy">Recently Viewed</h2>
        <div id="grid-recently-viewed" class="grid grid-cols-4 gap-4 items-stretch"></div>
      </section>

      <!-- 14. Navy Banner: Need a Custom Rank or Bulk Order? -->
      <section aria-label="Custom Rank or Bulk Order" class="max-w-7xl mx-auto w-full px-6">
        <div class="bg-navy text-on-navy rounded-2xl p-8 flex flex-wrap items-center justify-between gap-6 border border-gold/30 shadow-sm">
          <div class="max-w-xl flex flex-col gap-1.5">
            <span class="text-xs font-semibold uppercase tracking-widest text-gold">Academy &amp; Fleet Supply</span>
            <h2 class="font-headline text-2xl font-bold text-on-navy leading-tight">Need a Custom Rank or Bulk Order?</h2>
            <p class="text-sm text-on-navy/85 leading-relaxed">Order custom-embroidered rank epaulettes or unit-wide uniform kits with dedicated GST billing.</p>
          </div>
          <div class="flex flex-wrap items-center gap-3 shrink-0">
            <a href="contact.php?type=custom-rank" class="inline-flex items-center justify-center px-5 py-3 min-h-[44px] rounded-lg bg-gold hover:bg-gold/90 text-on-gold font-bold text-sm transition-colors">Request Custom Rank</a>
            <a href="contact.php?type=bulk-order" class="inline-flex items-center justify-center px-5 py-3 min-h-[44px] rounded-lg bg-surface-card text-navy hover:bg-gold-soft font-bold text-sm transition-colors">Request Bulk Quote</a>
            <a href="https://wa.me/919999999999?text=Hello%20RR%20Enterprises%2C%20I%20need%20a%20custom%20rank%20or%20bulk%20quote." target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-5 py-3 min-h-[44px] rounded-lg bg-whatsapp hover:bg-whatsapp/90 text-on-whatsapp font-semibold text-sm transition-colors">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chat</span>
              <span>WhatsApp Enquiry</span>
            </a>
          </div>
        </div>
      </section>
    </main>

    <!-- Dark Navy Footer -->
    <?php include __DIR__ . '/includes/storefront/footer-desktop-3.php'; ?>

  </div>

  <!-- Fullscreen Image Preview Modal -->
  <div id="fullscreen-modal" class="hidden fixed inset-0 z-50 bg-navy/90 flex items-center justify-center p-6" role="dialog" aria-modal="true" aria-label="Fullscreen product preview">
    <button id="close-fullscreen-btn" type="button" aria-label="Close fullscreen" class="absolute top-6 right-6 w-12 h-12 rounded-full bg-surface-card text-navy flex items-center justify-center shadow-lg">
      <span class="material-symbols-outlined text-[24px]" aria-hidden="true">close</span>
    </button>
    <img id="fullscreen-img" src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Fullscreen product view" class="max-h-[870px] max-w-[90vw] rounded-xl object-contain bg-surface-card p-2" data-stitch-vh="max-h-[870px]===max-h-[85vh]">
  </div>

  <!-- Size Guide Modal -->
  <div id="size-guide-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-navy/60" role="dialog" aria-modal="true" aria-labelledby="size-guide-title">
    <div class="bg-surface-card rounded-2xl max-w-lg w-full p-6 flex flex-col gap-4 shadow-xl">
      <div class="flex items-center justify-between border-b border-outline-variant pb-3">
        <h2 id="size-guide-title" class="font-headline text-lg font-bold text-navy">Epaulette Size Guide</h2>
        <button id="close-size-guide-btn" type="button" aria-label="Close size guide" class="w-10 h-10 rounded-full hover:bg-surface flex items-center justify-center text-navy">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
        </button>
      </div>
      <table class="w-full text-sm border border-outline-variant rounded-lg overflow-hidden">
        <thead class="bg-surface text-navy font-semibold">
          <tr><th class="px-4 py-2.5 text-left">Size</th><th class="px-4 py-2.5 text-left">Length</th><th class="px-4 py-2.5 text-left">Width</th><th class="px-4 py-2.5 text-left">Fit</th></tr>
        </thead>
        <tbody class="divide-y divide-outline-variant text-on-surface-variant">
          <tr><td class="px-4 py-2.5 font-semibold text-navy">Standard</td><td class="px-4 py-2.5">12.5 cm</td><td class="px-4 py-2.5">5.0 cm</td><td class="px-4 py-2.5">Regular uniform shirts</td></tr>
          <tr><td class="px-4 py-2.5 font-semibold text-navy">Long</td><td class="px-4 py-2.5">13.5 cm</td><td class="px-4 py-2.5">5.5 cm</td><td class="px-4 py-2.5">Large/wide shoulder jackets</td></tr>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Write a Review Modal (Verified Buyers Only) -->
  <div id="review-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-navy/60" role="dialog" aria-modal="true" aria-labelledby="review-modal-title">
    <div class="bg-surface-card rounded-2xl max-w-md w-full p-6 flex flex-col gap-4 shadow-xl">
      <div class="flex items-center justify-between border-b border-outline-variant pb-3">
        <h2 id="review-modal-title" class="font-headline text-lg font-bold text-navy">Write a Review</h2>
        <button id="close-review-modal" type="button" aria-label="Close review modal" class="w-10 h-10 rounded-full hover:bg-surface flex items-center justify-center text-navy">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
        </button>
      </div>
      <p class="text-xs text-on-surface-variant bg-gold-soft/60 border border-gold/40 rounded-lg p-3">Reviews can only be submitted by verified buyers who have purchased this product.</p>
      <form id="review-form" class="flex flex-col gap-3">
        <input type="text" required placeholder="Order ID (e.g. RR-2026-4812)" class="min-h-[48px] rounded-lg border border-outline-variant px-3.5 text-sm text-navy">
        <select aria-label="Rating" class="min-h-[48px] rounded-lg border border-outline-variant px-3.5 text-sm text-navy">
          <option value="5">5 Stars — Excellent</option>
          <option value="4">4 Stars — Very Good</option>
          <option value="3">3 Stars — Good</option>
          <option value="2">2 Stars — Fair</option>
          <option value="1">1 Star — Poor</option>
        </select>
        <textarea rows="3" required placeholder="Share your experience with stitching, fit, and finish..." class="rounded-lg border border-outline-variant p-3 text-sm text-navy"></textarea>
        <button type="submit" class="min-h-[44px] rounded-lg bg-gold text-on-gold font-bold text-sm">Submit Verified Review</button>
      </form>
    </div>
  </div>

  <script data-stitch-original-script="abaf0e03c908c48b===../../images/cat_epaulettes.jpg|||abaf0e03c908c48b===../../images/cat_epaulettes.jpg|||41d8da9edb4e21df===../../images/cat_merchant_navy_cap.jpg|||de7b9bd5bc2c8827===../../images/cat_belts.jpg|||e1a8b8e0871a70fa===../../images/cat_badges.jpg">
    (function () {
      var cartCount = 2;
      var currentPrice = 1279;
      var currentMrp = 1599;
      var currentStock = 14;
      var currentQty = 1;
      var selectedRank = 'Captain (4 Stripes)';
      var selectedColour = 'Gold on Navy';
      var selectedSize = 'Standard (12.5 x 5 cm)';
      var selectedBacking = 'Slip-on Sleeve';

      var mainImg = document.getElementById('main-product-image');
      var fullscreenImg = document.getElementById('fullscreen-img');
      var counterEl = document.getElementById('gallery-counter');

      // Gallery thumbs
      document.querySelectorAll('.gallery-thumb').forEach(function (btn) {
        btn.addEventListener('click', function () {
          document.querySelectorAll('.gallery-thumb').forEach(function (b) {
            b.classList.remove('border-2', 'border-gold');
            b.classList.add('border', 'border-outline-variant');
          });
          btn.classList.remove('border', 'border-outline-variant');
          btn.classList.add('border-2', 'border-gold');
          mainImg.src = btn.dataset.src;
          fullscreenImg.src = btn.dataset.src;
          counterEl.textContent = (Number(btn.dataset.idx) + 1) + ' / 4';
        });
      });

      // Fullscreen
      var fsModal = document.getElementById('fullscreen-modal');
      document.getElementById('open-fullscreen-btn').addEventListener('click', function () { fsModal.classList.remove('hidden'); });
      document.getElementById('close-fullscreen-btn').addEventListener('click', function () { fsModal.classList.add('hidden'); });

      // Size guide
      var sgModal = document.getElementById('size-guide-modal');
      document.getElementById('open-size-guide-btn').addEventListener('click', function () { sgModal.classList.remove('hidden'); });
      document.getElementById('close-size-guide-btn').addEventListener('click', function () { sgModal.classList.add('hidden'); });

      // Review modal
      var rvModal = document.getElementById('review-modal');
      document.getElementById('open-review-modal').addEventListener('click', function () { rvModal.classList.remove('hidden'); });
      document.getElementById('close-review-modal').addEventListener('click', function () { rvModal.classList.add('hidden'); });
      document.getElementById('review-form').addEventListener('submit', function (e) {
        e.preventDefault();
        rvModal.classList.add('hidden');
      });

      function updateUI() {
        document.getElementById('prod-price').textContent = '₹' + currentPrice.toLocaleString('en-IN');
        document.getElementById('prod-mrp').textContent = '₹' + currentMrp.toLocaleString('en-IN');
        var disc = Math.round(((currentMrp - currentPrice) / currentMrp) * 100);
        document.getElementById('prod-discount').textContent = disc + '% OFF';
        document.getElementById('dynamic-total').textContent = '₹' + (currentPrice * currentQty).toLocaleString('en-IN');
        document.getElementById('qty-input').value = currentQty;
        document.getElementById('qty-input').max = Math.max(1, currentStock);

        var stockBanner = document.getElementById('prod-stock-banner');
        var stockText = document.getElementById('prod-stock-text');
        var inStockEl = document.getElementById('in-stock-actions');
        var outStockEl = document.getElementById('out-of-stock-actions');

        if (currentStock > 0) {
          stockBanner.classList.remove('text-error');
          stockBanner.classList.add('text-rating-green');
          stockText.textContent = 'In Stock — ' + currentStock + ' pairs ready to ship';
          inStockEl.classList.remove('hidden');
          outStockEl.classList.add('hidden');
        } else {
          stockBanner.classList.remove('text-rating-green');
          stockBanner.classList.add('text-error');
          stockText.textContent = 'Out of Stock';
          inStockEl.classList.add('hidden');
          outStockEl.classList.remove('hidden');
        }

        var waText = encodeURIComponent('Hello RR Enterprises, I would like to enquire about Merchant Navy Captain Epaulettes (' + selectedRank + ', ' + selectedColour + ', ' + selectedSize + ', ' + selectedBacking + ').');
        document.getElementById('whatsapp-enquire-btn').href = 'https://wa.me/919999999999?text=' + waText;
      }

      document.querySelectorAll('.variant-chip').forEach(function (chip) {
        chip.addEventListener('click', function () {
          var group = chip.dataset.variant;
          document.querySelectorAll('.variant-chip[data-variant="' + group + '"]').forEach(function (c) {
            c.classList.remove('border-2', 'border-gold', 'bg-gold-soft', 'font-bold');
            c.classList.add('border', 'border-outline-variant', 'bg-surface-card', 'font-medium');
          });
          chip.classList.remove('border', 'border-outline-variant', 'bg-surface-card', 'font-medium');
          chip.classList.add('border-2', 'border-gold', 'bg-gold-soft', 'font-bold');

          if (group === 'rank') {
            selectedRank = chip.dataset.value;
            currentPrice = Number(chip.dataset.price);
            currentMrp = Number(chip.dataset.mrp);
            currentStock = Number(chip.dataset.stock);
            currentQty = 1;
            document.getElementById('selected-rank-label').textContent = selectedRank;
            document.getElementById('prod-rank-badge').textContent = selectedRank;
            document.getElementById('prod-sku').textContent = 'SKU: ' + chip.dataset.sku;
          } else if (group === 'colour') {
            selectedColour = chip.dataset.value;
            document.getElementById('selected-colour-label').textContent = selectedColour;
            if (chip.dataset.img) {
              mainImg.src = chip.dataset.img;
              fullscreenImg.src = chip.dataset.img;
            }
          } else if (group === 'size') {
            selectedSize = chip.dataset.value;
            document.getElementById('selected-size-label').textContent = selectedSize;
          } else if (group === 'backing') {
            selectedBacking = chip.dataset.value;
            document.getElementById('selected-backing-label').textContent = selectedBacking;
          }
          updateUI();
        });
      });

      document.getElementById('qty-dec').addEventListener('click', function () {
        if (currentQty > 1) { currentQty--; updateUI(); }
      });
      document.getElementById('qty-inc').addEventListener('click', function () {
        if (currentQty < currentStock) { currentQty++; updateUI(); }
      });

      // Add to Cart
      document.getElementById('add-to-cart-btn').addEventListener('click', function () {
        cartCount += currentQty;
        document.getElementById('desktop-cart-badge').textContent = cartCount;
        var msg = document.getElementById('cart-feedback-msg');
        msg.textContent = 'Added ' + currentQty + ' pair(s) to your cart.';
        msg.classList.remove('hidden');
      });

      // Inline Notify Me
      document.getElementById('inline-notify-form').addEventListener('submit', function (e) {
        e.preventDefault();
        var msg = document.getElementById('inline-notify-msg');
        msg.textContent = 'Restock alert saved. We will email you when available.';
        msg.classList.remove('hidden');
      });

      // PIN Check
      document.getElementById('pin-check-form').addEventListener('submit', function (e) {
        e.preventDefault();
        var pin = document.getElementById('pin-input').value.trim();
        var res = document.getElementById('pin-result');
        if (!/^\d{6}$/.test(pin)) {
          res.innerHTML = '<span class="text-error font-semibold">Invalid PIN code. Please enter a valid 6-digit Indian PIN.</span>';
        } else if (pin === '999999') {
          res.innerHTML = '<span class="text-error font-semibold">Sorry, delivery is currently not serviceable for PIN 999999.</span>';
        } else {
          res.innerHTML = '<span class="text-rating-green font-semibold">Deliverable to ' + pin + ': Estimated 3–5 business days • Free shipping above ₹999 • COD Available</span>';
        }
      });

      // Copy Link
      document.getElementById('copy-link-btn').addEventListener('click', function () {
        var btn = this;
        if (navigator.clipboard && navigator.clipboard.writeText) {
          navigator.clipboard.writeText(window.location.href).catch(function () {});
        }
        btn.querySelector('span:last-child').textContent = 'Copied!';
        setTimeout(function () { btn.querySelector('span:last-child').textContent = 'Copy Link'; }, 1800);
      });

      // Desktop Tabs
      document.querySelectorAll('.info-tab').forEach(function (tab) {
        tab.addEventListener('click', function () {
          document.querySelectorAll('.info-tab').forEach(function (t) {
            t.setAttribute('aria-selected', 'false');
            t.classList.remove('font-bold', 'text-navy', 'border-b-2', 'border-gold', 'bg-surface-card');
            t.classList.add('font-semibold', 'text-on-surface-variant');
          });
          tab.setAttribute('aria-selected', 'true');
          tab.classList.remove('font-semibold', 'text-on-surface-variant');
          tab.classList.add('font-bold', 'text-navy', 'border-b-2', 'border-gold', 'bg-surface-card');

          document.querySelectorAll('.info-panel').forEach(function (p) { p.classList.add('hidden'); });
          document.getElementById(tab.dataset.tabTarget).classList.remove('hidden');
        });
      });

      // Complete Your Uniform Bundle
      var bundleCbs = document.querySelectorAll('.bundle-cb');
      var bundleBtn = document.getElementById('add-bundle-btn');
      var bundleTotalEl = document.getElementById('bundle-total');
      function updateBundle() {
        var total = 0;
        var count = 0;
        bundleCbs.forEach(function (cb) {
          if (cb.checked) { total += Number(cb.dataset.price); count++; }
        });
        bundleTotalEl.textContent = '₹' + total.toLocaleString('en-IN');
        bundleBtn.disabled = count === 0;
      }
      bundleCbs.forEach(function (cb) { cb.addEventListener('change', updateBundle); });
      bundleBtn.addEventListener('click', function () {
        var added = 0;
        bundleCbs.forEach(function (cb) { if (cb.checked) added++; });
        cartCount += added;
        document.getElementById('desktop-cart-badge').textContent = cartCount;
        var fb = document.getElementById('bundle-feedback');
        fb.textContent = added + ' uniform accessory item(s) added to cart.';
        fb.classList.remove('hidden');
      });

      // Reviews data & sort
      var reviewsData = [
        { name: 'Capt. Rajesh Nair', city: 'Kochi', rating: 5, date: '18 Nov 2026', text: 'Crisp gold bullion stripes and stiff backing. Sits neatly on crisp white uniform shirts without curling.', helpful: 19, photo: 'https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV' },
        { name: 'C/O Vikramaditya Rao', city: 'Mumbai', rating: 5, date: '04 Nov 2026', text: 'Delivered to Mumbai in 3 days with GST invoice. Stitching around the executive loop is very clean.', helpful: 11, photo: '' },
        { name: '2/O Amanpreet Singh', city: 'Chandigarh', rating: 4, date: '21 Oct 2026', text: 'Good quality wool-blend base and accurate sizing. Would recommend the slip-on sleeve version.', helpful: 6, photo: '' }
      ];
      function renderReviews(sortBy) {
        var list = reviewsData.slice();
        if (sortBy === 'highest') list.sort(function (a, b) { return b.rating - a.rating; });
        if (sortBy === 'lowest') list.sort(function (a, b) { return a.rating - b.rating; });
        var container = document.getElementById('reviews-list');
        container.innerHTML = list.map(function (r, idx) {
          return '<article class="border border-outline-variant rounded-xl p-4 flex flex-col gap-2">' +
            '<div class="flex flex-wrap items-center justify-between gap-2">' +
              '<div class="flex items-center gap-2">' +
                '<span class="px-2 py-0.5 rounded bg-rating-green text-on-rating-green text-xs font-bold tabular-nums">' + r.rating + ' ★</span>' +
                '<span class="font-title text-sm font-bold text-navy">' + r.name + '</span>' +
                '<span class="px-2 py-0.5 rounded-full bg-gold-soft text-navy text-[10px] font-semibold">Verified Buyer</span>' +
              '</div>' +
              '<span class="text-xs text-on-surface-variant">' + r.city + ' • ' + r.date + '</span>' +
            '</div>' +
            '<p class="text-sm text-on-surface-variant leading-relaxed">' + r.text + '</p>' +
            (r.photo ? '<img src="' + r.photo + '" alt="Customer review photo" class="w-16 h-16 rounded-lg object-cover border border-outline-variant">' : '') +
            '<div class="pt-1"><button type="button" data-ridx="' + idx + '" class="helpful-btn inline-flex items-center gap-1 text-xs font-semibold text-navy hover:text-gold-dark"><span class="material-symbols-outlined text-[15px]">thumb_up</span><span>Helpful (' + r.helpful + ')</span></button></div>' +
          '</article>';
        }).join('');
        container.querySelectorAll('.helpful-btn').forEach(function (btn) {
          btn.addEventListener('click', function () {
            var i = Number(btn.dataset.ridx);
            reviewsData[i].helpful++;
            renderReviews(document.getElementById('review-sort').value);
          });
        });
      }
      renderReviews('recent');
      document.getElementById('review-sort').addEventListener('change', function () { renderReviews(this.value); });

      // Recommendation Grids
      var recProducts = [
        { title: 'Merchant Navy Chief Officer Epaulettes', price: 1149, mrp: 1449, rating: '4.7', img: 'https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV' },
        { title: 'Merchant Navy Officer Peak Cap', price: 1499, mrp: 1899, rating: '4.9', img: 'https://lh3.googleusercontent.com/aida/ALJJyrAaMy28-7IVNhfgn5jgXrUpeNYX2zog7PNvKt6Rl_QY-m5M3Of1afEVOGAto6QqG6f7aX4wy2xua8o346ICLf-W94xNsfnij2FOiYYVVFvlHjC65ak6JqAzXN7h6h9hqckN9lVXotE3ZMz4qFhxnn4huP04fMzOGw2p4ctCtMV-dotR7cD8sggHRHl8-oWZ68ckqXuqxNZ_JqJF_rlJihL6Wun4OfcgCsU-rF_PuLz9c5k89bN_Bz56ap32YD0JJQ' },
        { title: 'Brass Anchor Parade Belt', price: 649, mrp: 849, rating: '4.6', img: 'https://lh3.googleusercontent.com/aida/ALJJyrDsluQrgRiFFJOLi5f2doui5h7CbyKm7yqQ643853dWYYiXide0BnpouieFDxCcKmft-DTcHZAiPTUOVaJmw_8oOKkAt3bDXgJfYwN1L4zTMVPaZRiHgm3Ejyd722I4IOvkgBWZPb273CxPhx5WNudNMEFz5lNPVqvMRwVklql5kxPNb4sV-5BthWmAuRM9uxveEbysfN3N5c_COqW5t-gUMShk4ihQirKUBASYeTfk1Cv_' },
        { title: 'Gold Bullion Cap & Chest Badge', price: 449, mrp: 599, rating: '4.8', img: 'https://lh3.googleusercontent.com/aida/ALJJyrDFfyyPPSQpuzouwLg23ZdTO37Hyz4VPYu9ei0CbBtHtB09LAw_JxIQD0bnHZcmLPCFoTesU-N-Bf_yKaYvF6uWM39A7MFfzH2h-nsUCB0QQl9WxwdFxEMlolXaWV8UxGJVQK3jAZtezpCvCXPZqvqegNbuRQ71PZPgZRvPuBzQHX2wW1jnajSZShsXlNvcu3MGMexQ6y2GVatmhZPNQJsw-xAl1db15MF-lXhEKICUKl9XgHs' }
      ];
      function renderCard(p) {
        var disc = Math.round(((p.mrp - p.price) / p.mrp) * 100);
        return '<a href="product.php" class="group bg-surface-card border border-outline-variant hover:border-gold rounded-xl p-3 flex flex-col justify-between gap-2.5 shadow-sm transition-all h-full">' +
          '<div class="relative aspect-square rounded-lg overflow-hidden bg-surface">' +
            '<img src="' + p.img + '" alt="' + p.title + '" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">' +
            '<span class="absolute top-2 left-2 px-2 py-0.5 rounded bg-rating-green text-on-rating-green text-[11px] font-bold tabular-nums">' + disc + '% OFF</span>' +
          '</div>' +
          '<div class="flex flex-col gap-1">' +
            '<h3 class="font-title text-sm font-semibold text-navy line-clamp-2">' + p.title + '</h3>' +
            '<div class="flex items-center gap-2">' +
              '<span class="font-headline text-base font-bold text-navy tabular-nums">₹' + p.price.toLocaleString('en-IN') + '</span>' +
              '<span class="text-xs text-on-surface-variant line-through tabular-nums">₹' + p.mrp.toLocaleString('en-IN') + '</span>' +
            '</div>' +
            '<span class="inline-flex items-center gap-0.5 self-start px-1.5 py-0.5 rounded bg-rating-green text-on-rating-green text-[11px] font-bold tabular-nums">' + p.rating + ' ★</span>' +
          '</div>' +
        '</a>';
      }
      document.getElementById('grid-fbt').innerHTML = recProducts.map(renderCard).join('');
      document.getElementById('grid-similar').innerHTML = recProducts.slice().reverse().map(renderCard).join('');
      document.getElementById('grid-also-viewed').innerHTML = recProducts.map(renderCard).join('');

      // Recently Viewed (hidden when empty)
      try {
        var rv = JSON.parse(localStorage.getItem('rr_recently_viewed') || '[]');
        if (rv.length > 0) {
          document.getElementById('recently-viewed-section').classList.remove('hidden');
          document.getElementById('grid-recently-viewed').innerHTML = rv.slice(0, 4).map(renderCard).join('');
        }
      } catch (e) {}
    })();
  </script>


</body></html>