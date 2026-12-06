<?php $pageTitle = 'Merchant Navy Captain Epaulettes — RR Enterprises'; ?>
<?php include __DIR__ . '/includes/storefront/head-shared-7.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-24 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">

    <!-- Compact Mobile Header -->
    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm">
      <div class="flex items-center justify-between gap-2 px-3 py-2">
        <div class="flex items-center gap-2 min-w-0">
          <button id="mobile-menu-open" type="button" aria-label="Open navigation menu" aria-controls="mobile-drawer" aria-expanded="false" class="inline-flex items-center justify-center w-11 h-11 rounded-full text-navy hover:bg-surface shrink-0">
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
            <span id="mobile-cart-badge" class="absolute top-1 right-1 min-w-4 h-4 px-1 rounded-full bg-gold text-on-gold font-label text-[10px] font-bold flex items-center justify-center tabular-nums">2</span>
          </a>
        </div>
      </div>

      <div class="px-3 pb-2.5">
        <form id="mobile-search-form" action="shop.php" method="GET" role="search" class="relative w-full">
          <div class="flex items-center bg-surface border border-outline-variant rounded-full px-3 py-1 focus-within:border-navy">
            <span class="material-symbols-outlined text-on-surface-variant text-[20px] mr-2" aria-hidden="true">search</span>
            <input id="mobile-search-input" name="q" type="search" aria-label="Search for badge, cap, belt, shoes, epaulettes" placeholder="Search badge, cap, belt, shoes..." autocomplete="off" class="w-full border-0 bg-transparent text-[13px] text-navy placeholder:text-on-surface-variant focus:ring-0 p-1.5">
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
            <li><a href="category.php?slug=epaulettes" class="block px-3 py-2.5 min-h-[44px] rounded-lg bg-navy text-on-navy font-title text-[14px] font-semibold">Epaulettes</a></li>
            <li><a href="contact.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Contact Support</a></li>
          </ul>
        </div>
        <div class="border-t border-outline-variant pt-3">
          <p class="font-label text-[12px] text-on-surface-variant">Premium Quality Accessories • Pan India Delivery</p>
        </div>
      </nav>
    </div>

    <main id="m-product-app" data-product-endpoint="api/product.php?slug=merchant-navy-captain-epaulettes" class="flex-1 flex flex-col gap-4">

      <!-- 1. Compact Mobile Breadcrumb -->
      <nav aria-label="Breadcrumb" class="bg-surface-card border-b border-outline-variant px-3 py-2 flex items-center gap-1 text-[11px] text-on-surface-variant overflow-x-auto whitespace-nowrap">
        <a href="index.php" class="hover:text-navy shrink-0">Home</a>
        <span class="material-symbols-outlined text-[13px] shrink-0" aria-hidden="true">chevron_right</span>
        <a href="categories.php" class="hover:text-navy shrink-0">Categories</a>
        <span class="material-symbols-outlined text-[13px] shrink-0" aria-hidden="true">chevron_right</span>
        <a href="category.php?slug=epaulettes" class="hover:text-navy shrink-0">Epaulettes</a>
        <span class="material-symbols-outlined text-[13px] shrink-0" aria-hidden="true">chevron_right</span>
        <span class="text-navy font-semibold shrink-0" aria-current="page">Merchant Navy Captain Epaulettes</span>
      </nav>

      <!-- 15. Skeleton & Error States (hidden by default) -->
      <section id="m-product-skeleton" class="hidden px-3 flex flex-col gap-3" aria-label="Loading product">
        <div class="aspect-square w-full rounded-xl bg-outline-variant/60 animate-pulse"></div>
        <div class="h-6 w-3/4 rounded bg-outline-variant/60 animate-pulse"></div>
        <div class="h-12 w-full rounded-lg bg-outline-variant/60 animate-pulse"></div>
      </section>

      <section id="m-product-error" class="hidden px-3">
        <div class="bg-surface-card border border-error/30 rounded-xl p-6 text-center flex flex-col items-center gap-2">
          <span class="material-symbols-outlined text-error text-[32px]" aria-hidden="true">error_outline</span>
          <h2 class="font-headline text-base font-bold text-navy">Product Unavailable</h2>
          <p class="text-xs text-on-surface-variant">Could not load product details. Please browse Epaulettes.</p>
          <a href="category.php?slug=epaulettes" class="px-4 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold font-bold text-xs">Browse Epaulettes</a>
        </div>
      </section>

      <!-- 2. Full-Width Swipeable Gallery with Dots -->
      <section aria-label="Product Gallery" class="relative bg-surface-card border-b border-outline-variant">
        <div id="m-gallery-track" class="flex overflow-x-auto snap-x snap-mandatory scroll-smooth">
          <div class="w-full shrink-0 snap-center aspect-square bg-surface">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Merchant Navy Captain Epaulettes Front" class="m-gallery-img w-full h-full object-cover">
          </div>
          <div class="w-full shrink-0 snap-center aspect-square bg-surface">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrDJbysnMgJkOEtAaL6uBSA_QWQQ8O98ZawoONEjptWsrxgymP7S9Ul3RHKwLrlRatGRwTeAIExexlztXEb7vx0A358nBWjHI22v0293kaI8mNyG4VoVTgVFbxWeuN-7Rv_uKfqwkDovnjPohYmRH7nhGhM5Vo1UI27uAHuIrlL0paGnTIIwAczsu1Ey8dS6BUu3MrofSFsmo0btJDh2wwc70w5NW_yBdN6xKf2npO6tTfTROKI9CqJEHunrKPzXXw" alt="Merchant Navy Captain Epaulettes Back" class="m-gallery-img w-full h-full object-cover">
          </div>
          <div class="w-full shrink-0 snap-center aspect-square bg-surface">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrDFfyyPPSQpuzouwLg23ZdTO37Hyz4VPYu9ei0CbBtHtB09LAw_JxIQD0bnHZcmLPCFoTesU-N-Bf_yKaYvF6uWM39A7MFfzH2h-nsUCB0QQl9WxwdFxEMlolXaWV8UxGJVQK3jAZtezpCvCXPZqvqegNbuRQ71PZPgZRvPuBzQHX2wW1jnajSZShsXlNvcu3MGMexQ6y2GVatmhZPNQJsw-xAl1db15MF-lXhEKICUKl9XgHs" alt="Merchant Navy Captain Epaulettes Close-up" class="m-gallery-img w-full h-full object-cover">
          </div>
          <div class="w-full shrink-0 snap-center aspect-square bg-surface">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrAMLcAMuFE6A7ScTJG5s8k6kx5LbctbYJ1kCmvl753LbTXh8hUbIhf9K5wh4SU4A7vqPby8qbGgpXVPd7lMH-YlrAIoIRX9kPOlCq3u-gFkYQ8mN-GXKyIAuB5S1ddGmEClGH6FppyVk2thN1f6FmQE21EDgOXoxCKe1EM5Xcz2P1Ap29sVfRVQTh6AcjZ-3FzQpybwJcj-pnfFH03pXnASJdW_u04_cc-cORKBFiKN_DL3VxZCY0ukKWas" alt="Merchant Navy Captain Epaulettes Detail" class="m-gallery-img w-full h-full object-cover">
          </div>
        </div>

        <div id="m-gallery-counter" class="absolute bottom-3 left-3 px-2.5 py-1 rounded-full bg-navy/85 text-on-navy text-[11px] font-semibold tabular-nums">1 / 4</div>

        <div class="absolute top-3 right-3 flex flex-col gap-2">
          <button id="m-wishlist-btn" type="button" aria-label="Save to Wishlist" class="w-11 h-11 rounded-full bg-surface-card/95 border border-outline-variant text-navy flex items-center justify-center shadow-sm">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">favorite_border</span>
          </button>
          <button id="m-native-share-btn" type="button" aria-label="Share product" class="w-11 h-11 rounded-full bg-surface-card/95 border border-outline-variant text-navy flex items-center justify-center shadow-sm">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">share</span>
          </button>
        </div>

        <button id="m-fullscreen-btn" type="button" aria-label="View fullscreen image" class="absolute bottom-3 right-3 w-11 h-11 rounded-full bg-surface-card/95 border border-outline-variant text-navy flex items-center justify-center shadow-sm">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">fullscreen</span>
        </button>

        <!-- Dots -->
        <div class="flex items-center justify-center gap-1.5 py-2.5 bg-surface-card">
          <button type="button" data-slide="0" aria-label="Image 1" class="m-dot w-2.5 h-2.5 rounded-full bg-gold"></button>
          <button type="button" data-slide="1" aria-label="Image 2" class="m-dot w-2 h-2 rounded-full bg-outline-variant"></button>
          <button type="button" data-slide="2" aria-label="Image 3" class="m-dot w-2 h-2 rounded-full bg-outline-variant"></button>
          <button type="button" data-slide="3" aria-label="Image 4" class="m-dot w-2 h-2 rounded-full bg-outline-variant"></button>
        </div>
      </section>

      <!-- 3. Product Info Card -->
      <section class="px-3">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2.5 shadow-sm">
          <div class="flex items-center justify-between gap-2 flex-wrap">
            <div class="flex items-center gap-1.5">
              <span class="px-2 py-0.5 rounded bg-navy text-on-navy text-[10px] font-semibold uppercase">Merchant Navy</span>
              <span id="m-rank-badge" class="px-2 py-0.5 rounded bg-gold-soft text-navy text-[10px] font-semibold">Captain (4 Stripes)</span>
            </div>
            <span id="m-sku" class="text-[11px] text-on-surface-variant font-mono">SKU: RR-MN-EP-CAPT-01</span>
          </div>

          <h1 class="font-headline text-[18px] leading-snug font-bold text-navy">Merchant Navy Captain Epaulettes</h1>

          <div class="flex items-center gap-2 flex-wrap">
            <a href="#m-reviews" class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-rating-green text-on-rating-green text-[11px] font-bold tabular-nums">
              <span>4.8</span>
              <span class="material-symbols-outlined text-[12px]" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>
            </a>
            <a href="#m-reviews" class="text-xs text-on-surface-variant underline">142 reviews</a>
            <span class="text-outline-variant" aria-hidden="true">•</span>
            <span class="text-xs font-semibold text-navy">Unit: 1 Pair</span>
          </div>

          <div class="flex items-baseline gap-2.5 pt-1 flex-wrap">
            <span id="m-price" class="font-headline text-2xl font-bold text-navy tabular-nums">₹1,279</span>
            <span id="m-mrp" class="text-sm text-on-surface-variant line-through tabular-nums">₹1,599</span>
            <span id="m-discount" class="px-2 py-0.5 rounded bg-rating-green text-on-rating-green text-xs font-bold tabular-nums">20% OFF</span>
            <span class="text-[11px] text-on-surface-variant">Inclusive of GST</span>
          </div>

          <div id="m-stock-banner" class="flex items-center gap-1.5 text-xs font-semibold text-rating-green">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">check_circle</span>
            <span id="m-stock-text">In Stock — 14 pairs ready to ship</span>
          </div>
        </div>
      </section>

      <!-- 4 & 5. Variants & Quantity Stepper -->
      <section class="px-3">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-4 shadow-sm">
          <!-- Rank -->
          <div class="flex flex-col gap-2">
            <span class="font-title text-xs font-bold uppercase text-navy">Rank: <span id="m-rank-label" class="font-semibold text-on-surface-variant normal-case">Captain (4 Stripes)</span></span>
            <div class="flex flex-wrap gap-2">
              <button type="button" data-mvar="rank" data-val="Captain (4 Stripes)" data-price="1279" data-mrp="1599" data-sku="RR-MN-EP-CAPT-01" data-stock="14" class="m-var-chip px-3 py-2 min-h-[44px] rounded-lg border-2 border-gold bg-gold-soft text-navy text-xs font-bold">Captain (4 Stripes)</button>
              <button type="button" data-mvar="rank" data-val="Chief Officer (3 Stripes)" data-price="1149" data-mrp="1449" data-sku="RR-MN-EP-CO-01" data-stock="18" class="m-var-chip px-3 py-2 min-h-[44px] rounded-lg border border-outline-variant bg-surface-card text-navy text-xs font-medium">Chief Officer (3)</button>
              <button type="button" data-mvar="rank" data-val="Cadet (Out of Stock)" data-price="799" data-mrp="999" data-sku="RR-MN-EP-CDT-01" data-stock="0" class="m-var-chip px-3 py-2 min-h-[44px] rounded-lg border border-outline-variant bg-surface-card text-navy text-xs font-medium">Cadet (Out of Stock)</button>
            </div>
          </div>

          <!-- Colour -->
          <div class="flex flex-col gap-2">
            <span class="font-title text-xs font-bold uppercase text-navy">Colour: <span id="m-colour-label" class="font-semibold text-on-surface-variant normal-case">Gold on Navy</span></span>
            <div class="flex flex-wrap gap-2">
              <button type="button" data-mvar="colour" data-val="Gold on Navy" class="m-var-chip px-3 py-2 min-h-[44px] rounded-lg border-2 border-gold bg-gold-soft text-navy text-xs font-bold">Gold on Navy</button>
              <button type="button" data-mvar="colour" data-val="Gold on Black" class="m-var-chip px-3 py-2 min-h-[44px] rounded-lg border border-outline-variant bg-surface-card text-navy text-xs font-medium">Gold on Black</button>
              <button type="button" disabled class="px-3 py-2 min-h-[44px] rounded-lg border border-outline-variant bg-surface text-on-surface-variant text-xs line-through cursor-not-allowed">Silver (N/A)</button>
            </div>
          </div>

          <!-- Size + Size Guide -->
          <div class="flex flex-col gap-2">
            <div class="flex items-center justify-between">
              <span class="font-title text-xs font-bold uppercase text-navy">Size: <span id="m-size-label" class="font-semibold text-on-surface-variant normal-case">Standard</span></span>
              <button id="m-open-size-guide" type="button" class="text-xs font-semibold text-navy underline inline-flex items-center gap-1 min-h-[44px]">
                <span class="material-symbols-outlined text-[15px]" aria-hidden="true">straighten</span>
                <span>Size Guide</span>
              </button>
            </div>
            <div class="flex flex-wrap gap-2">
              <button type="button" data-mvar="size" data-val="Standard (12.5 x 5 cm)" class="m-var-chip px-3 py-2 min-h-[44px] rounded-lg border-2 border-gold bg-gold-soft text-navy text-xs font-bold">Standard (12.5 x 5 cm)</button>
              <button type="button" data-mvar="size" data-val="Long (13.5 x 5.5 cm)" class="m-var-chip px-3 py-2 min-h-[44px] rounded-lg border border-outline-variant bg-surface-card text-navy text-xs font-medium">Long (13.5 x 5.5 cm)</button>
            </div>
          </div>

          <!-- Backing -->
          <div class="flex flex-col gap-2">
            <span class="font-title text-xs font-bold uppercase text-navy">Backing: <span id="m-backing-label" class="font-semibold text-on-surface-variant normal-case">Slip-on</span></span>
            <div class="flex flex-wrap gap-2">
              <button type="button" data-mvar="backing" data-val="Slip-on" class="m-var-chip px-3 py-2 min-h-[44px] rounded-lg border-2 border-gold bg-gold-soft text-navy text-xs font-bold">Slip-on</button>
              <button type="button" data-mvar="backing" data-val="Velcro" class="m-var-chip px-3 py-2 min-h-[44px] rounded-lg border border-outline-variant bg-surface-card text-navy text-xs font-medium">Velcro</button>
            </div>
          </div>

          <!-- Quantity Stepper -->
          <div class="flex items-center justify-between border-t border-outline-variant pt-3">
            <div class="flex items-center gap-2.5">
              <span class="font-title text-xs font-bold uppercase text-navy">Qty</span>
              <div class="inline-flex items-center border border-outline-variant rounded-lg">
                <button id="m-qty-dec" type="button" aria-label="Decrease quantity" class="w-11 h-11 flex items-center justify-center text-navy">
                  <span class="material-symbols-outlined text-[18px]" aria-hidden="true">remove</span>
                </button>
                <input id="m-qty-input" type="number" value="1" min="1" max="14" aria-label="Quantity" class="w-10 h-11 text-center border-0 bg-transparent text-sm font-bold text-navy tabular-nums p-0" readonly>
                <button id="m-qty-inc" type="button" aria-label="Increase quantity" class="w-11 h-11 flex items-center justify-center text-navy">
                  <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
                </button>
              </div>
            </div>
            <div class="text-right">
              <span class="text-[11px] text-on-surface-variant block">Total</span>
              <span id="m-dynamic-total" class="font-headline text-base font-bold text-navy tabular-nums">₹1,279</span>
            </div>
          </div>

          <!-- Inline WhatsApp Enquiry (replaces floating WhatsApp on mobile product detail) -->
          <a id="m-whatsapp-btn" href="https://wa.me/919999999999?text=Hello%20RR%20Enterprises%2C%20enquiry%20for%20Merchant%20Navy%20Captain%20Epaulettes." target="_blank" rel="noopener noreferrer" class="w-full min-h-[48px] rounded-lg bg-whatsapp text-on-whatsapp font-title text-sm font-semibold inline-flex items-center justify-center gap-2">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chat</span>
            <span>Enquire on WhatsApp</span>
          </a>

          <!-- Out-of-Stock Notify Me -->
          <div id="m-out-of-stock" class="hidden bg-surface border border-outline-variant rounded-xl p-3 flex flex-col gap-2">
            <span class="text-xs font-bold text-error">Out of Stock — Get Restock Alert</span>
            <form id="m-notify-form" class="flex gap-2">
              <input type="email" required placeholder="Your email address" class="flex-1 min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
              <button type="submit" class="min-h-[48px] px-4 rounded-lg bg-gold text-on-gold font-bold text-xs shrink-0">Notify Me</button>
            </form>
          </div>
        </div>
      </section>

      <!-- 6. Check Delivery Availability -->
      <section class="px-3">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2.5 shadow-sm">
          <label for="m-pin-input" class="font-title text-xs font-bold uppercase text-navy flex items-center gap-1.5">
            <span class="material-symbols-outlined text-[16px] text-gold-dark" aria-hidden="true">location_on</span>
            <span>Check Delivery Availability</span>
          </label>
          <form id="m-pin-form" class="flex gap-2">
            <input id="m-pin-input" type="text" maxlength="6" inputmode="numeric" placeholder="Enter 6-digit PIN" class="flex-1 min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
            <button type="submit" class="min-h-[48px] px-4 rounded-lg bg-navy text-on-navy font-title text-xs font-bold shrink-0">Check</button>
          </form>
          <p id="m-pin-result" class="text-xs text-rating-green font-semibold">Est. delivery 3–5 days • Free above ₹999 • COD Available</p>
        </div>
      </section>

      <!-- 8 & 9. Share Panel & Trust Row -->
      <section class="px-3 flex flex-col gap-3">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2.5 shadow-sm">
          <span class="font-title text-xs font-bold uppercase text-navy">Share Product</span>
          <div class="flex flex-wrap gap-2">
            <a href="https://wa.me/?text=Merchant%20Navy%20Captain%20Epaulettes" target="_blank" rel="noopener noreferrer" class="px-3 py-2 min-h-[44px] rounded-lg border border-outline-variant text-xs font-semibold text-navy inline-flex items-center">WhatsApp</a>
            <a href="https://facebook.com/sharer/sharer.php" target="_blank" rel="noopener noreferrer" class="px-3 py-2 min-h-[44px] rounded-lg border border-outline-variant text-xs font-semibold text-navy inline-flex items-center">Facebook</a>
            <a href="https://x.com/intent/tweet" target="_blank" rel="noopener noreferrer" class="px-3 py-2 min-h-[44px] rounded-lg border border-outline-variant text-xs font-semibold text-navy inline-flex items-center">X</a>
            <a href="https://t.me/share/url" target="_blank" rel="noopener noreferrer" class="px-3 py-2 min-h-[44px] rounded-lg border border-outline-variant text-xs font-semibold text-navy inline-flex items-center">Telegram</a>
            <button id="m-copy-link" type="button" class="px-3 py-2 min-h-[44px] rounded-lg bg-surface border border-outline-variant text-xs font-semibold text-navy inline-flex items-center gap-1">
              <span class="material-symbols-outlined text-[15px]" aria-hidden="true">content_copy</span>
              <span>Copy Link</span>
            </button>
          </div>
        </div>

        <div class="grid grid-cols-4 gap-2 bg-surface-card border border-outline-variant rounded-xl p-3 shadow-sm">
          <div class="flex flex-col items-center text-center gap-1">
            <span class="material-symbols-outlined text-navy text-[20px]" aria-hidden="true">verified_user</span>
            <span class="text-[10px] font-semibold text-navy leading-tight">Secure Payments</span>
          </div>
          <div class="flex flex-col items-center text-center gap-1">
            <span class="material-symbols-outlined text-navy text-[20px]" aria-hidden="true">receipt_long</span>
            <span class="text-[10px] font-semibold text-navy leading-tight">GST Invoice</span>
          </div>
          <div class="flex flex-col items-center text-center gap-1">
            <span class="material-symbols-outlined text-navy text-[20px]" aria-hidden="true">assignment_return</span>
            <span class="text-[10px] font-semibold text-navy leading-tight">7-Day Returns</span>
          </div>
          <div class="flex flex-col items-center text-center gap-1">
            <span class="material-symbols-outlined text-navy text-[20px]" aria-hidden="true">support_agent</span>
            <span class="text-[10px] font-semibold text-navy leading-tight">Support</span>
          </div>
        </div>
      </section>

      <!-- 10. Mobile Info Accordions -->
      <section aria-label="Product Details" class="px-3">
        <div class="bg-surface-card border border-outline-variant rounded-xl divide-y divide-outline-variant overflow-hidden shadow-sm">
          <details open class="group p-4">
            <summary class="flex items-center justify-between font-title text-sm font-bold text-navy cursor-pointer list-none min-h-[36px]">
              <span>Description</span>
              <span class="material-symbols-outlined text-[20px]" aria-hidden="true">expand_more</span>
            </summary>
            <p class="mt-2.5 text-xs text-on-surface-variant leading-relaxed">Crafted for Merchant Navy Masters and Captains, featuring four metallic gold-laced stripes with an executive loop on deep navy wool-blend fabric and firm internal stiffener.</p>
          </details>
          <details class="p-4">
            <summary class="flex items-center justify-between font-title text-sm font-bold text-navy cursor-pointer list-none min-h-[36px]">
              <span>Specifications</span>
              <span class="material-symbols-outlined text-[20px]" aria-hidden="true">expand_more</span>
            </summary>
            <dl class="mt-2.5 grid grid-cols-2 gap-y-2 text-xs">
              <dt class="font-semibold text-navy">Material</dt><dd class="text-on-surface-variant">Wool-blend &amp; Bullion</dd>
              <dt class="font-semibold text-navy">SKU</dt><dd class="text-on-surface-variant font-mono">RR-MN-EP-CAPT-01</dd>
              <dt class="font-semibold text-navy">HSN</dt><dd class="text-on-surface-variant font-mono">58109290</dd>
              <dt class="font-semibold text-navy">Dimensions</dt><dd class="text-on-surface-variant">12.5 x 5.0 cm</dd>
            </dl>
          </details>
          <details class="p-4">
            <summary class="flex items-center justify-between font-title text-sm font-bold text-navy cursor-pointer list-none min-h-[36px]">
              <span>Package Contents</span>
              <span class="material-symbols-outlined text-[20px]" aria-hidden="true">expand_more</span>
            </summary>
            <p class="mt-2.5 text-xs text-on-surface-variant">1 Pair (2 Shoulder Boards), protective poly-sleeve, and GST invoice.</p>
          </details>
          <details class="p-4">
            <summary class="flex items-center justify-between font-title text-sm font-bold text-navy cursor-pointer list-none min-h-[36px]">
              <span>Care Instructions</span>
              <span class="material-symbols-outlined text-[20px]" aria-hidden="true">expand_more</span>
            </summary>
            <p class="mt-2.5 text-xs text-on-surface-variant">Remove before washing shirt. Wipe gold lace with a dry soft cloth and store flat.</p>
          </details>
          <details class="p-4">
            <summary class="flex items-center justify-between font-title text-sm font-bold text-navy cursor-pointer list-none min-h-[36px]">
              <span>Shipping, Return &amp; Refund</span>
              <span class="material-symbols-outlined text-[20px]" aria-hidden="true">expand_more</span>
            </summary>
            <p class="mt-2.5 text-xs text-on-surface-variant">Free shipping above ₹999. 7-day unused return or size exchange with refund in 3–5 business days.</p>
          </details>
        </div>
      </section>

      <!-- 12. Complete Your Uniform (Nothing pre-selected) -->
      <section aria-label="Complete Your Uniform" class="px-3">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3 shadow-sm">
          <h2 class="font-headline text-base font-bold text-navy">Complete Your Uniform</h2>
          <div class="flex flex-col gap-2">
            <label class="flex items-center gap-3 border border-outline-variant rounded-lg p-2.5 min-h-[48px]">
              <input type="checkbox" class="m-bundle-cb rounded text-navy w-5 h-5" data-price="1499">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrAaMy28-7IVNhfgn5jgXrUpeNYX2zog7PNvKt6Rl_QY-m5M3Of1afEVOGAto6QqG6f7aX4wy2xua8o346ICLf-W94xNsfnij2FOiYYVVFvlHjC65ak6JqAzXN7h6h9hqckN9lVXotE3ZMz4qFhxnn4huP04fMzOGw2p4ctCtMV-dotR7cD8sggHRHl8-oWZ68ckqXuqxNZ_JqJF_rlJihL6Wun4OfcgCsU-rF_PuLz9c5k89bN_Bz56ap32YD0JJQ" alt="Merchant Navy Officer Cap" class="w-12 h-12 rounded object-cover shrink-0">
              <span class="flex-1 text-xs font-semibold text-navy">Merchant Navy Officer Cap</span>
              <span class="text-xs font-bold text-navy tabular-nums">₹1,499</span>
            </label>
            <label class="flex items-center gap-3 border border-outline-variant rounded-lg p-2.5 min-h-[48px]">
              <input type="checkbox" class="m-bundle-cb rounded text-navy w-5 h-5" data-price="649">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrDsluQrgRiFFJOLi5f2doui5h7CbyKm7yqQ643853dWYYiXide0BnpouieFDxCcKmft-DTcHZAiPTUOVaJmw_8oOKkAt3bDXgJfYwN1L4zTMVPaZRiHgm3Ejyd722I4IOvkgBWZPb273CxPhx5WNudNMEFz5lNPVqvMRwVklql5kxPNb4sV-5BthWmAuRM9uxveEbysfN3N5c_COqW5t-gUMShk4ihQirKUBASYeTfk1Cv_" alt="Anchor Buckle Belt" class="w-12 h-12 rounded object-cover shrink-0">
              <span class="flex-1 text-xs font-semibold text-navy">Anchor Buckle Parade Belt</span>
              <span class="text-xs font-bold text-navy tabular-nums">₹649</span>
            </label>
            <label class="flex items-center gap-3 border border-outline-variant rounded-lg p-2.5 min-h-[48px]">
              <input type="checkbox" class="m-bundle-cb rounded text-navy w-5 h-5" data-price="449">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrDFfyyPPSQpuzouwLg23ZdTO37Hyz4VPYu9ei0CbBtHtB09LAw_JxIQD0bnHZcmLPCFoTesU-N-Bf_yKaYvF6uWM39A7MFfzH2h-nsUCB0QQl9WxwdFxEMlolXaWV8UxGJVQK3jAZtezpCvCXPZqvqegNbuRQ71PZPgZRvPuBzQHX2wW1jnajSZShsXlNvcu3MGMexQ6y2GVatmhZPNQJsw-xAl1db15MF-lXhEKICUKl9XgHs" alt="Gold Bullion Cap Badge" class="w-12 h-12 rounded object-cover shrink-0">
              <span class="flex-1 text-xs font-semibold text-navy">Gold Bullion Cap Badge</span>
              <span class="text-xs font-bold text-navy tabular-nums">₹449</span>
            </label>
            <label class="flex items-center gap-3 border border-outline-variant rounded-lg p-2.5 min-h-[48px]">
              <input type="checkbox" class="m-bundle-cb rounded text-navy w-5 h-5" data-price="1899">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrAz-O-UCmhiihkUrRzmLYB7gtYFpVb_SN2DUnE-tr6-rlJMoDtvKBdpfxNwL-DJ2cAWfumPRJ7UCrAR8kOVMvf8WXltORUclKWALeyElRoosQpE8Ocs1JR5uj0cRyNjat_z22FAzDU0C7Iiz2tudueXs-xdDvCZJFhcqsjWnSRvUPLMb43Bglt48jNTsj28F_-LcukkBZVLRs1G80_Svn6VGVu92Fyv-5lODpWu0l3-0JhBsdrSUHG4nHk" alt="Black Leather Oxford Shoes" class="w-12 h-12 rounded object-cover shrink-0">
              <span class="flex-1 text-xs font-semibold text-navy">Black Leather Oxford Shoes</span>
              <span class="text-xs font-bold text-navy tabular-nums">₹1,899</span>
            </label>
          </div>
          <div class="flex items-center justify-between pt-1">
            <span class="text-xs font-semibold text-on-surface-variant">Selected Total: <strong id="m-bundle-total" class="text-navy tabular-nums">₹0</strong></span>
            <button id="m-add-bundle" type="button" disabled class="min-h-[44px] px-4 py-2 rounded-lg bg-gold text-on-gold font-bold text-xs disabled:bg-outline-variant disabled:text-on-surface-variant">Add Selected to Cart</button>
          </div>
        </div>
      </section>

      <!-- 11. Customer Reviews -->
      <section id="m-reviews" aria-label="Customer Reviews" class="px-3">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3 shadow-sm">
          <div class="flex items-center justify-between gap-2">
            <div>
              <h2 class="font-headline text-base font-bold text-navy">Customer Reviews</h2>
              <span class="text-xs text-on-surface-variant">4.8 / 5 based on 142 reviews</span>
            </div>
            <button id="m-open-review" type="button" class="min-h-[44px] px-3 py-2 rounded-lg bg-navy text-on-navy text-xs font-bold">Write Review</button>
          </div>
          <select id="m-review-sort" aria-label="Sort reviews" class="min-h-[44px] rounded-lg border border-outline-variant text-xs font-semibold text-navy">
            <option value="recent">Sort: Most Recent</option>
            <option value="highest">Sort: Highest Rated</option>
            <option value="lowest">Sort: Lowest Rated</option>
          </select>
          <div id="m-reviews-list" class="flex flex-col gap-3"></div>
        </div>
      </section>

      <!-- 13. COMPACT 3-COLUMN Recommendations -->
      <section aria-label="Frequently Bought Together" class="px-3 flex flex-col gap-2.5">
        <h2 class="font-headline text-[16px] font-bold text-navy">Frequently Bought Together</h2>
        <div id="m-grid-fbt" class="grid grid-cols-3 gap-2 items-stretch"></div>
      </section>

      <section aria-label="Similar Products" class="px-3 flex flex-col gap-2.5">
        <h2 class="font-headline text-[16px] font-bold text-navy">Similar Products</h2>
        <div id="m-grid-similar" class="grid grid-cols-3 gap-2 items-stretch"></div>
      </section>

      <section aria-label="Customers Also Viewed" class="px-3 flex flex-col gap-2.5">
        <h2 class="font-headline text-[16px] font-bold text-navy">Customers Also Viewed</h2>
        <div id="m-grid-also" class="grid grid-cols-3 gap-2 items-stretch"></div>
      </section>

      <section id="m-rv-section" aria-label="Recently Viewed" class="hidden px-3 flex flex-col gap-2.5">
        <h2 class="font-headline text-[16px] font-bold text-navy">Recently Viewed</h2>
        <div id="m-grid-rv" class="grid grid-cols-3 gap-2 items-stretch"></div>
      </section>

      <!-- 14. Navy Banner: Need a Custom Rank or Bulk Order? -->
      <section aria-label="Custom Rank or Bulk Order" class="px-3">
        <div class="bg-navy text-on-navy rounded-xl p-4 flex flex-col gap-3 border border-gold/30 shadow-sm">
          <div>
            <span class="font-label text-[10px] font-semibold uppercase tracking-widest text-gold">Academy &amp; Fleet Supply</span>
            <h2 class="font-headline text-[17px] leading-snug font-bold text-on-navy mt-0.5">Need a Custom Rank or Bulk Order?</h2>
            <p class="font-body text-[12px] text-on-navy/85 leading-snug mt-0.5">Custom rank embroidery and unit kits with GST invoice.</p>
          </div>
          <div class="grid grid-cols-2 gap-2">
            <a href="contact.php?type=custom-rank" class="inline-flex items-center justify-center min-h-[44px] px-2.5 py-2 rounded-lg bg-gold text-on-gold font-title text-[12px] font-bold text-center">Request Custom Rank</a>
            <a href="contact.php?type=bulk-order" class="inline-flex items-center justify-center min-h-[44px] px-2.5 py-2 rounded-lg bg-surface-card text-navy font-title text-[12px] font-bold text-center">Request Bulk Quote</a>
          </div>
          <a href="https://wa.me/919999999999?text=Hello%20RR%20Enterprises%2C%20custom%20rank%20or%20bulk%20quote." target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-1.5 min-h-[44px] px-3 py-2 rounded-lg bg-whatsapp text-on-whatsapp font-title text-[12px] font-semibold">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chat</span>
            <span>WhatsApp Enquiry</span>
          </a>
        </div>
      </section>
    </main>

    <!-- Navy-Gold Mobile Footer -->
    <?php include __DIR__ . '/includes/storefront/footer-mobile-2.php'; ?>


    <!-- Fixed Sticky Purchase Bar (Replaces 5-tab bottom nav on Product Detail) -->
    <div id="sticky-purchase-bar" style="padding-bottom: env(safe-area-inset-bottom, 0px);" class="fixed bottom-0 inset-x-0 z-40 bg-surface-card border-t border-outline-variant shadow-lg px-3 py-2.5">
      <div class="flex items-center gap-2">
        <div class="flex flex-col pr-1 shrink-0">
          <span id="sticky-bar-price" class="font-headline text-base font-bold text-navy tabular-nums leading-tight">₹1,279</span>
          <span class="text-[10px] text-on-surface-variant leading-tight">Incl. GST</span>
        </div>
        <button id="m-sticky-add" type="button" class="flex-1 min-h-[44px] px-3 py-2 rounded-lg bg-gold text-on-gold font-title text-xs font-bold">Add to Cart</button>
        <button id="m-sticky-buy" type="button" class="flex-1 min-h-[44px] px-3 py-2 rounded-lg bg-navy text-on-navy font-title text-xs font-bold">Buy Now</button>
      </div>
    </div>
  </div>

  <!-- Fullscreen Preview Modal -->
  <div id="m-fs-modal" class="hidden fixed inset-0 z-50 bg-navy/95 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="Fullscreen image preview">
    <button id="m-fs-close" type="button" aria-label="Close fullscreen" class="absolute top-4 right-4 w-11 h-11 rounded-full bg-surface-card text-navy flex items-center justify-center">
      <span class="material-symbols-outlined text-[22px]" aria-hidden="true">close</span>
    </button>
    <img id="m-fs-img" src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Fullscreen product view" class="max-h-[751px] max-w-full rounded-xl object-contain" data-stitch-vh="max-h-[751px]===max-h-[85vh]">
  </div>

  <!-- Size Guide Modal -->
  <div id="m-sg-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-navy/60" role="dialog" aria-modal="true" aria-label="Size Guide">
    <div class="bg-surface-card rounded-2xl w-full max-w-sm p-5 flex flex-col gap-3 shadow-xl">
      <div class="flex items-center justify-between border-b border-outline-variant pb-2">
        <h2 class="font-headline text-base font-bold text-navy">Epaulette Size Guide</h2>
        <button id="m-sg-close" type="button" aria-label="Close" class="w-10 h-10 rounded-full hover:bg-surface flex items-center justify-center text-navy">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
        </button>
      </div>
      <table class="w-full text-xs border border-outline-variant rounded-lg overflow-hidden">
        <thead class="bg-surface text-navy font-bold">
          <tr><th class="px-3 py-2 text-left">Size</th><th class="px-3 py-2 text-left">Dimensions</th></tr>
        </thead>
        <tbody class="divide-y divide-outline-variant text-on-surface-variant">
          <tr><td class="px-3 py-2 font-semibold text-navy">Standard</td><td class="px-3 py-2">12.5 x 5.0 cm</td></tr>
          <tr><td class="px-3 py-2 font-semibold text-navy">Long</td><td class="px-3 py-2">13.5 x 5.5 cm</td></tr>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Write Review Modal -->
  <div id="m-rv-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-navy/60" role="dialog" aria-modal="true" aria-label="Write a Review">
    <div class="bg-surface-card rounded-2xl w-full max-w-sm p-5 flex flex-col gap-3 shadow-xl">
      <div class="flex items-center justify-between border-b border-outline-variant pb-2">
        <h2 class="font-headline text-base font-bold text-navy">Write a Review</h2>
        <button id="m-rv-close" type="button" aria-label="Close" class="w-10 h-10 rounded-full hover:bg-surface flex items-center justify-center text-navy">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
        </button>
      </div>
      <p class="text-[11px] text-on-surface-variant bg-gold-soft/60 rounded-lg p-2.5">Verified buyers only. Enter your Order ID to submit.</p>
      <form id="m-rv-form" class="flex flex-col gap-2.5">
        <input type="text" required placeholder="Order ID" class="min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
        <textarea rows="3" required placeholder="Your review..." class="rounded-lg border border-outline-variant p-3 text-sm text-navy"></textarea>
        <button type="submit" class="min-h-[44px] rounded-lg bg-gold text-on-gold font-bold text-xs">Submit Review</button>
      </form>
    </div>
  </div>

  <script data-stitch-original-script="abaf0e03c908c48b===../../images/cat_epaulettes.jpg|||41d8da9edb4e21df===../../images/cat_merchant_navy_cap.jpg|||de7b9bd5bc2c8827===../../images/cat_belts.jpg">
    (function () {
      var cartCount = 2;
      var price = 1279;
      var mrp = 1599;
      var stock = 14;
      var qty = 1;
      var stickyBar = document.getElementById('sticky-purchase-bar');

      function setStickyHidden(hidden) {
        stickyBar.classList.toggle('hidden', hidden);
      }

      // Drawer
      var drawer = document.getElementById('mobile-drawer');
      document.getElementById('mobile-menu-open').addEventListener('click', function () { drawer.classList.remove('hidden'); setStickyHidden(true); });
      document.getElementById('mobile-menu-close').addEventListener('click', function () { drawer.classList.add('hidden'); setStickyHidden(false); });
      document.getElementById('mobile-drawer-backdrop').addEventListener('click', function () { drawer.classList.add('hidden'); setStickyHidden(false); });

      // Fullscreen & Modals hide sticky bar
      var fsModal = document.getElementById('m-fs-modal');
      document.getElementById('m-fullscreen-btn').addEventListener('click', function () { fsModal.classList.remove('hidden'); setStickyHidden(true); });
      document.getElementById('m-fs-close').addEventListener('click', function () { fsModal.classList.add('hidden'); setStickyHidden(false); });

      var sgModal = document.getElementById('m-sg-modal');
      document.getElementById('m-open-size-guide').addEventListener('click', function () { sgModal.classList.remove('hidden'); setStickyHidden(true); });
      document.getElementById('m-sg-close').addEventListener('click', function () { sgModal.classList.add('hidden'); setStickyHidden(false); });

      var rvModal = document.getElementById('m-rv-modal');
      document.getElementById('m-open-review').addEventListener('click', function () { rvModal.classList.remove('hidden'); setStickyHidden(true); });
      document.getElementById('m-rv-close').addEventListener('click', function () { rvModal.classList.add('hidden'); setStickyHidden(false); });
      document.getElementById('m-rv-form').addEventListener('submit', function (e) { e.preventDefault(); rvModal.classList.add('hidden'); setStickyHidden(false); });

      // Gallery dots
      var track = document.getElementById('m-gallery-track');
      var dots = document.querySelectorAll('.m-dot');
      dots.forEach(function (dot) {
        dot.addEventListener('click', function () {
          var idx = Number(dot.dataset.slide);
          track.scrollTo({ left: idx * track.clientWidth, behavior: 'smooth' });
        });
      });
      track.addEventListener('scroll', function () {
        var idx = Math.round(track.scrollLeft / Math.max(1, track.clientWidth));
        document.getElementById('m-gallery-counter').textContent = (idx + 1) + ' / 4';
        dots.forEach(function (d, i) {
          d.className = i === idx ? 'm-dot w-2.5 h-2.5 rounded-full bg-gold' : 'm-dot w-2 h-2 rounded-full bg-outline-variant';
        });
      });

      function updateMobileUI() {
        document.getElementById('m-price').textContent = '₹' + price.toLocaleString('en-IN');
        document.getElementById('m-mrp').textContent = '₹' + mrp.toLocaleString('en-IN');
        document.getElementById('m-discount').textContent = Math.round(((mrp - price) / mrp) * 100) + '% OFF';
        document.getElementById('m-dynamic-total').textContent = '₹' + (price * qty).toLocaleString('en-IN');
        document.getElementById('sticky-bar-price').textContent = '₹' + price.toLocaleString('en-IN');
        document.getElementById('m-qty-input').value = qty;

        var stockBanner = document.getElementById('m-stock-banner');
        var outBox = document.getElementById('m-out-of-stock');
        if (stock > 0) {
          stockBanner.classList.remove('text-error'); stockBanner.classList.add('text-rating-green');
          document.getElementById('m-stock-text').textContent = 'In Stock — ' + stock + ' pairs ready to ship';
          outBox.classList.add('hidden');
        } else {
          stockBanner.classList.remove('text-rating-green'); stockBanner.classList.add('text-error');
          document.getElementById('m-stock-text').textContent = 'Out of Stock';
          outBox.classList.remove('hidden');
        }
      }

      document.querySelectorAll('.m-var-chip').forEach(function (chip) {
        chip.addEventListener('click', function () {
          var grp = chip.dataset.mvar;
          document.querySelectorAll('.m-var-chip[data-mvar="' + grp + '"]').forEach(function (c) {
            c.classList.remove('border-2', 'border-gold', 'bg-gold-soft', 'font-bold');
            c.classList.add('border', 'border-outline-variant', 'bg-surface-card', 'font-medium');
          });
          chip.classList.remove('border', 'border-outline-variant', 'bg-surface-card', 'font-medium');
          chip.classList.add('border-2', 'border-gold', 'bg-gold-soft', 'font-bold');
          if (grp === 'rank') {
            price = Number(chip.dataset.price);
            mrp = Number(chip.dataset.mrp);
            stock = Number(chip.dataset.stock);
            qty = 1;
            document.getElementById('m-rank-label').textContent = chip.dataset.val;
            document.getElementById('m-rank-badge').textContent = chip.dataset.val;
            document.getElementById('m-sku').textContent = 'SKU: ' + chip.dataset.sku;
          } else if (grp === 'colour') {
            document.getElementById('m-colour-label').textContent = chip.dataset.val;
          } else if (grp === 'size') {
            document.getElementById('m-size-label').textContent = chip.dataset.val;
          } else if (grp === 'backing') {
            document.getElementById('m-backing-label').textContent = chip.dataset.val;
          }
          updateMobileUI();
        });
      });

      document.getElementById('m-qty-dec').addEventListener('click', function () { if (qty > 1) { qty--; updateMobileUI(); } });
      document.getElementById('m-qty-inc').addEventListener('click', function () { if (qty < stock) { qty++; updateMobileUI(); } });

      document.getElementById('m-sticky-add').addEventListener('click', function () {
        cartCount += qty;
        document.getElementById('mobile-cart-badge').textContent = cartCount;
      });

      document.getElementById('m-pin-form').addEventListener('submit', function (e) {
        e.preventDefault();
        var pin = document.getElementById('m-pin-input').value.trim();
        var el = document.getElementById('m-pin-result');
        if (!/^\d{6}$/.test(pin)) {
          el.className = 'text-xs text-error font-semibold';
          el.textContent = 'Please enter a valid 6-digit PIN code.';
        } else {
          el.className = 'text-xs text-rating-green font-semibold';
          el.textContent = 'Deliverable to ' + pin + ' in 3–5 days • COD Available';
        }
      });

      // Bundle
      var mBundleCbs = document.querySelectorAll('.m-bundle-cb');
      var mBundleBtn = document.getElementById('m-add-bundle');
      mBundleCbs.forEach(function (cb) {
        cb.addEventListener('change', function () {
          var t = 0, c = 0;
          mBundleCbs.forEach(function (x) { if (x.checked) { t += Number(x.dataset.price); c++; } });
          document.getElementById('m-bundle-total').textContent = '₹' + t.toLocaleString('en-IN');
          mBundleBtn.disabled = c === 0;
        });
      });

      // Reviews
      var mReviews = [
        { name: 'Capt. Rajesh Nair', rating: 5, date: '18 Nov 2026', text: 'Crisp gold bullion stripes and stiff backing. Sits neatly on crisp white shirts.' },
        { name: 'C/O Vikramaditya Rao', rating: 5, date: '04 Nov 2026', text: 'Delivered in 3 days with GST invoice. Clean stitching.' }
      ];
      document.getElementById('m-reviews-list').innerHTML = mReviews.map(function (r) {
        return '<article class="border border-outline-variant rounded-lg p-3 flex flex-col gap-1.5">' +
          '<div class="flex items-center justify-between gap-2">' +
            '<div class="flex items-center gap-1.5"><span class="px-1.5 py-0.5 rounded bg-rating-green text-on-rating-green text-[10px] font-bold">' + r.rating + '★</span><span class="font-title text-xs font-bold text-navy">' + r.name + '</span></div>' +
            '<span class="px-2 py-0.5 rounded-full bg-gold-soft text-navy text-[9px] font-semibold">Verified Buyer</span>' +
          '</div>' +
          '<p class="text-xs text-on-surface-variant leading-snug">' + r.text + '</p>' +
        '</article>';
      }).join('');

      // Compact 3-Column Cards
      var mCards = [
        { title: 'Chief Officer Epaulettes', price: 1149, mrp: 1449, rating: '4.7', img: 'https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV' },
        { title: 'Merchant Navy Officer Cap', price: 1499, mrp: 1899, rating: '4.9', img: 'https://lh3.googleusercontent.com/aida/ALJJyrAaMy28-7IVNhfgn5jgXrUpeNYX2zog7PNvKt6Rl_QY-m5M3Of1afEVOGAto6QqG6f7aX4wy2xua8o346ICLf-W94xNsfnij2FOiYYVVFvlHjC65ak6JqAzXN7h6h9hqckN9lVXotE3ZMz4qFhxnn4huP04fMzOGw2p4ctCtMV-dotR7cD8sggHRHl8-oWZ68ckqXuqxNZ_JqJF_rlJihL6Wun4OfcgCsU-rF_PuLz9c5k89bN_Bz56ap32YD0JJQ' },
        { title: 'Brass Anchor Parade Belt', price: 649, mrp: 849, rating: '4.6', img: 'https://lh3.googleusercontent.com/aida/ALJJyrDsluQrgRiFFJOLi5f2doui5h7CbyKm7yqQ643853dWYYiXide0BnpouieFDxCcKmft-DTcHZAiPTUOVaJmw_8oOKkAt3bDXgJfYwN1L4zTMVPaZRiHgm3Ejyd722I4IOvkgBWZPb273CxPhx5WNudNMEFz5lNPVqvMRwVklql5kxPNb4sV-5BthWmAuRM9uxveEbysfN3N5c_COqW5t-gUMShk4ihQirKUBASYeTfk1Cv_' }
      ];
      function renderCompactCard(p) {
        var disc = Math.round(((p.mrp - p.price) / p.mrp) * 100);
        return '<a href="product.php" class="bg-surface-card border border-outline-variant rounded-lg p-1.5 flex flex-col justify-between gap-1.5 h-full">' +
          '<div class="relative aspect-square rounded overflow-hidden bg-surface">' +
            '<img src="' + p.img + '" alt="' + p.title + '" class="w-full h-full object-cover">' +
            '<span class="absolute top-1 left-1 px-1 py-0.5 rounded bg-rating-green text-on-rating-green text-[9px] font-bold tabular-nums">' + disc + '%</span>' +
            '<span class="absolute top-1 right-1 w-5 h-5 rounded-full bg-surface-card/90 flex items-center justify-center text-navy"><span class="material-symbols-outlined text-[12px]">favorite_border</span></span>' +
          '</div>' +
          '<div class="flex flex-col gap-0.5">' +
            '<h3 class="font-title text-[12px] leading-tight font-semibold text-navy line-clamp-2">' + p.title + '</h3>' +
            '<div class="flex items-baseline gap-1 flex-wrap">' +
              '<span class="text-[13px] font-bold text-navy tabular-nums">₹' + p.price.toLocaleString('en-IN') + '</span>' +
              '<span class="text-[10px] text-on-surface-variant line-through tabular-nums">₹' + p.mrp.toLocaleString('en-IN') + '</span>' +
            '</div>' +
            '<span class="inline-flex items-center self-start px-1 py-0.5 rounded bg-rating-green text-on-rating-green text-[9px] font-bold tabular-nums">' + p.rating + '★</span>' +
          '</div>' +
        '</a>';
      }
      document.getElementById('m-grid-fbt').innerHTML = mCards.map(renderCompactCard).join('');
      document.getElementById('m-grid-similar').innerHTML = mCards.slice().reverse().map(renderCompactCard).join('');
      document.getElementById('m-grid-also').innerHTML = mCards.map(renderCompactCard).join('');

      try {
        var rv = JSON.parse(localStorage.getItem('rr_recently_viewed') || '[]');
        if (rv.length > 0) {
          document.getElementById('m-rv-section').classList.remove('hidden');
          document.getElementById('m-grid-rv').innerHTML = rv.slice(0, 3).map(renderCompactCard).join('');
        }
      } catch (e) {}
    })();
  </script>


</body></html>