<?php $pageTitle = 'Epaulettes — RR Enterprises'; ?>
<?php include __DIR__ . '/includes/storefront/head-shared-4.php'; ?>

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
            <span id="cart-badge" class="absolute top-1 right-1 min-w-4 h-4 px-1 rounded-full bg-gold text-on-gold font-label text-[10px] font-bold flex items-center justify-center tabular-nums">2</span>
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
            <li><a href="category.php?slug=epaulettes" aria-current="page" class="block px-3 py-2.5 min-h-[44px] rounded-lg bg-navy text-on-navy font-title text-[14px] font-semibold">Epaulettes</a></li>
            <li><a href="contact.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Contact Support</a></li>
          </ul>
        </div>
        <div class="border-t border-outline-variant pt-3">
          <p class="font-label text-[12px] text-on-surface-variant">Premium Quality Accessories • Pan India Delivery</p>
        </div>
      </nav>
    </div>

    <main class="flex-1 flex flex-col gap-4">
      <!-- 1. Compact Navy Banner with Breadcrumb -->
      <section aria-label="Category Banner" class="bg-navy text-on-navy px-4 py-4 border-b border-gold/30">
        <nav aria-label="Breadcrumb" class="flex items-center gap-1 text-[11px] text-on-navy/80 mb-1">
          <a href="index.php" class="hover:text-gold">Home</a>
          <span class="material-symbols-outlined text-[13px]" aria-hidden="true">chevron_right</span>
          <a href="categories.php" class="hover:text-gold">Categories</a>
          <span class="material-symbols-outlined text-[13px]" aria-hidden="true">chevron_right</span>
          <span class="text-gold-soft font-semibold" aria-current="page">Epaulettes</span>
        </nav>
        <h1 class="font-headline text-[22px] leading-tight font-bold text-on-navy">Epaulettes</h1>
        <p class="font-body text-[12px] leading-snug text-on-navy/85 mt-0.5">Explore premium rank epaulettes for Indian Navy and Merchant Navy uniforms.</p>
      </section>

      <!-- 2. Horizontal Scrollable Tabs -->
      <section aria-label="Epaulette Subcategories" class="px-3">
        <div class="flex items-center gap-2 overflow-x-auto pb-1" role="tablist">
          <button type="button" data-tab="all" role="tab" aria-selected="true" class="m-tab px-3.5 py-2 min-h-[40px] rounded-full bg-gold text-on-gold font-title text-[12px] font-bold shrink-0">All Epaulettes</button>
          <button type="button" data-tab="Indian Navy" role="tab" aria-selected="false" class="m-tab px-3.5 py-2 min-h-[40px] rounded-full bg-surface-card border border-outline-variant text-navy font-title text-[12px] font-semibold shrink-0">Indian Navy</button>
          <button type="button" data-tab="Merchant Navy" role="tab" aria-selected="false" class="m-tab px-3.5 py-2 min-h-[40px] rounded-full bg-surface-card border border-outline-variant text-navy font-title text-[12px] font-semibold shrink-0">Merchant Navy</button>
          <button type="button" id="m-custom-rank-tab" role="tab" aria-selected="false" class="px-3.5 py-2 min-h-[40px] rounded-full bg-navy text-gold font-title text-[12px] font-semibold shrink-0 inline-flex items-center gap-1">
            <span class="material-symbols-outlined text-[14px]" aria-hidden="true">military_tech</span>
            <span>Custom Rank</span>
          </button>
        </div>
      </section>

      <!-- 3. Filter & Sort Buttons + Count -->
      <section aria-label="Filter and Sort Controls" class="px-3 flex flex-col gap-2">
        <div class="grid grid-cols-2 gap-2">
          <button id="open-filter-sheet" type="button" class="inline-flex items-center justify-center gap-1.5 min-h-[44px] px-3 py-2 rounded-xl bg-surface-card border border-outline-variant text-navy font-title text-[13px] font-semibold shadow-sm">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">tune</span>
            <span>Filter</span>
            <span id="mobile-filter-count" class="hidden min-w-5 h-5 px-1 rounded-full bg-gold text-on-gold text-[10px] font-bold flex items-center justify-center">0</span>
          </button>
          <button id="open-sort-sheet" type="button" class="inline-flex items-center justify-center gap-1.5 min-h-[44px] px-3 py-2 rounded-xl bg-surface-card border border-outline-variant text-navy font-title text-[13px] font-semibold shadow-sm">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">swap_vert</span>
            <span>Sort</span>
          </button>
        </div>
        <div class="flex items-center justify-between">
          <p id="mobile-result-count" class="font-label text-[12px] font-semibold text-on-surface-variant">Showing 6 of 8 products</p>
        </div>
        <div id="mobile-active-chips" class="hidden flex items-center gap-1.5 flex-wrap"></div>
      </section>

      <!-- States: Skeleton, Error, No Results -->
      <section id="mobile-grid-skeleton" class="hidden px-3 grid grid-cols-3 gap-2">
        <div class="h-44 rounded-lg bg-outline-variant/60 animate-pulse"></div>
        <div class="h-44 rounded-lg bg-outline-variant/60 animate-pulse"></div>
        <div class="h-44 rounded-lg bg-outline-variant/60 animate-pulse"></div>
      </section>

      <section id="mobile-grid-no-results" class="hidden px-3">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-6 text-center flex flex-col items-center gap-2">
          <span class="material-symbols-outlined text-on-surface-variant text-[28px]" aria-hidden="true">search_off</span>
          <p class="font-headline text-[14px] font-bold text-navy">No matching epaulettes found</p>
          <button id="mobile-clear-all-btn" type="button" class="px-4 py-2 min-h-[40px] rounded-lg bg-gold text-on-gold text-[12px] font-bold">Clear Filters</button>
        </div>
      </section>

      <!-- 4. COMPACT 3-COLUMN MOBILE PRODUCT GRID (115px cards, no size chips, no swatches, no View Product button) -->
      <section aria-label="Epaulettes Product Grid" class="px-3 flex flex-col gap-3">
        <div id="mobile-product-grid" class="grid grid-cols-3 gap-2 items-stretch"></div>

        <!-- 8. Load More Pagination -->
        <div id="mobile-pagination" class="flex flex-col items-center gap-1.5 pt-1">
          <button id="mobile-load-more" type="button" class="w-full min-h-[44px] rounded-xl bg-navy text-on-navy font-title text-[13px] font-semibold">Load More Epaulettes</button>
          <span id="mobile-pagination-info" class="font-label text-[11px] text-on-surface-variant"></span>
        </div>
      </section>

      <!-- 6. Popular in This Category (Horizontal Swipe Compact Cards) -->
      <section aria-label="Popular in This Category" class="flex flex-col gap-2.5">
        <h2 class="px-3 font-headline text-[16px] font-bold text-navy">Popular in This Category</h2>
        <div id="mobile-popular-carousel" class="flex gap-2 overflow-x-auto px-3 pb-1"></div>
      </section>

      <!-- 6. Related Categories (Horizontal Swipe) -->
      <section aria-label="Related Categories" class="flex flex-col gap-2.5">
        <h2 class="px-3 font-headline text-[16px] font-bold text-navy">Related Categories</h2>
        <div class="flex gap-2 overflow-x-auto px-3 pb-1">
          <a href="category.php?slug=badges" class="w-28 shrink-0 bg-surface-card border border-outline-variant rounded-xl p-2 flex flex-col items-center text-center gap-1.5 shadow-sm">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrDFfyyPPSQpuzouwLg23ZdTO37Hyz4VPYu9ei0CbBtHtB09LAw_JxIQD0bnHZcmLPCFoTesU-N-Bf_yKaYvF6uWM39A7MFfzH2h-nsUCB0QQl9WxwdFxEMlolXaWV8UxGJVQK3jAZtezpCvCXPZqvqegNbuRQ71PZPgZRvPuBzQHX2wW1jnajSZShsXlNvcu3MGMexQ6y2GVatmhZPNQJsw-xAl1db15MF-lXhEKICUKl9XgHs" alt="Rank Badges" class="w-14 h-14 rounded-full object-cover">
            <span class="font-title text-[11px] font-semibold text-navy leading-tight">Rank Badges</span>
          </a>
          <a href="category.php?slug=indian-navy-caps" class="w-28 shrink-0 bg-surface-card border border-outline-variant rounded-xl p-2 flex flex-col items-center text-center gap-1.5 shadow-sm">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrBaVurEUrccfKO2FGyyzG-kOqotxvs9SooCngNMa2cSHZ3jy6CS-DGPl4ABarDktY1fgQ35ObDcsdJNiCWIG_JHuEOR-UytrhO5xcmcIyhaYnlIcvjfqQEO-LvbAKrpNpGEzWeuJZiZsA7XbDfSsKlgDcRnj_VCyqs68fgQ1H3C493wv7_V1RnNu6Xn8NBY_hQ8KKSRFKji7MVmQMWPpV48NhJk7U7kDW6lUAsBbjB4-e-cW-tA0qMPkBN4GZI" alt="Indian Navy Caps" class="w-14 h-14 rounded-full object-cover">
            <span class="font-title text-[11px] font-semibold text-navy leading-tight">Navy Caps</span>
          </a>
          <a href="category.php?slug=merchant-navy-caps" class="w-28 shrink-0 bg-surface-card border border-outline-variant rounded-xl p-2 flex flex-col items-center text-center gap-1.5 shadow-sm">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrAaMy28-7IVNhfgn5jgXrUpeNYX2zog7PNvKt6Rl_QY-m5M3Of1afEVOGAto6QqG6f7aX4wy2xua8o346ICLf-W94xNsfnij2FOiYYVVFvlHjC65ak6JqAzXN7h6h9hqckN9lVXotE3ZMz4qFhxnn4huP04fMzOGw2p4ctCtMV-dotR7cD8sggHRHl8-oWZ68ckqXuqxNZ_JqJF_rlJihL6Wun4OfcgCsU-rF_PuLz9c5k89bN_Bz56ap32YD0JJQ" alt="Merchant Navy Caps" class="w-14 h-14 rounded-full object-cover">
            <span class="font-title text-[11px] font-semibold text-navy leading-tight">Merchant Caps</span>
          </a>
          <a href="category.php?slug=belts" class="w-28 shrink-0 bg-surface-card border border-outline-variant rounded-xl p-2 flex flex-col items-center text-center gap-1.5 shadow-sm">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrDsluQrgRiFFJOLi5f2doui5h7CbyKm7yqQ643853dWYYiXide0BnpouieFDxCcKmft-DTcHZAiPTUOVaJmw_8oOKkAt3bDXgJfYwN1L4zTMVPaZRiHgm3Ejyd722I4IOvkgBWZPb273CxPhx5WNudNMEFz5lNPVqvMRwVklql5kxPNb4sV-5BthWmAuRM9uxveEbysfN3N5c_COqW5t-gUMShk4ihQirKUBASYeTfk1Cv_" alt="Parade Belts" class="w-14 h-14 rounded-full object-cover">
            <span class="font-title text-[11px] font-semibold text-navy leading-tight">Parade Belts</span>
          </a>
        </div>
      </section>

      <!-- 6. Recently Viewed (Hidden if empty) -->
      <section id="recently-viewed-section" aria-label="Recently Viewed" class="hidden flex flex-col gap-2.5">
        <h2 class="px-3 font-headline text-[16px] font-bold text-navy">Recently Viewed</h2>
        <div id="recently-viewed-carousel" class="flex gap-2 overflow-x-auto px-3 pb-1"></div>
      </section>

      <!-- 7. Can't Find Your Rank? Navy Banner -->
      <section aria-label="Custom Rank Enquiry" class="px-3">
        <div class="bg-navy text-on-navy rounded-xl p-4 flex flex-col gap-3 border border-gold/30 shadow-sm">
          <div>
            <span class="font-label text-[10px] font-semibold uppercase tracking-widest text-gold">Bespoke Bullion Work</span>
            <h2 class="font-headline text-[17px] leading-snug font-bold text-on-navy mt-0.5">Can&#39;t Find Your Rank?</h2>
            <p class="font-body text-[12px] text-on-navy/85 leading-snug mt-0.5">Contact us for custom rank epaulettes and uniform accessories.</p>
          </div>
          <div class="grid grid-cols-2 gap-2">
            <button id="m-banner-custom-rank" type="button" class="inline-flex items-center justify-center min-h-[44px] px-3 py-2 rounded-lg bg-gold text-on-gold font-title text-[12px] font-bold">Request Custom Rank</button>
            <a href="https://wa.me/919999999999?text=Hello%20RR%20Enterprises%2C%20custom%20rank%20epaulettes." target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-1 min-h-[44px] px-3 py-2 rounded-lg bg-whatsapp text-on-whatsapp font-title text-[12px] font-semibold">
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chat</span>
              <span>WhatsApp Enquiry</span>
            </a>
          </div>
        </div>
      </section>
    </main>

    <!-- Navy-Gold Mobile Footer -->
    <?php include __DIR__ . '/includes/storefront/footer-mobile-2.php'; ?>


    <!-- Floating Green WhatsApp Circular Button -->
    <a href="https://wa.me/919999999999" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp" class="fixed bottom-20 right-4 z-40 w-12 h-12 rounded-full bg-whatsapp text-on-whatsapp shadow-lg inline-flex items-center justify-center hover:scale-105 transition-transform">
      <span class="material-symbols-outlined text-[24px]" aria-hidden="true">chat</span>
    </a>

    <!-- Fixed Mobile Bottom Navigation (Shop highlighted in gold) -->
    <nav aria-label="Primary Mobile Navigation" style="padding-bottom: env(safe-area-inset-bottom, 0px);" class="fixed bottom-0 inset-x-0 z-50 bg-navy text-on-navy border-t border-gold/40 shadow-lg">
      <div class="grid grid-cols-5">
        <a href="index.php" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy hover:text-gold">
          <span class="material-symbols-outlined text-[22px]" aria-hidden="true">home</span>
          <span class="font-label text-[11px] font-medium">Home</span>
        </a>
        <a href="categories.php" aria-current="page" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-gold">
          <span class="material-symbols-outlined text-[22px]" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">storefront</span>
          <span class="font-label text-[11px] font-semibold">Shop</span>
        </a>
        <button id="bottom-search-btn" type="button" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy hover:text-gold">
          <span class="material-symbols-outlined text-[22px]" aria-hidden="true">search</span>
          <span class="font-label text-[11px] font-medium">Search</span>
        </button>
        <a href="cart.php" class="relative flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy hover:text-gold">
          <span class="material-symbols-outlined text-[22px]" aria-hidden="true">shopping_cart</span>
          <span id="bottom-cart-badge" class="absolute top-1.5 right-4 min-w-4 h-4 px-1 rounded-full bg-gold text-on-gold font-label text-[10px] font-bold flex items-center justify-center tabular-nums">2</span>
          <span class="font-label text-[11px] font-medium">Cart</span>
        </a>
        <a href="account.php" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy hover:text-gold">
          <span class="material-symbols-outlined text-[22px]" aria-hidden="true">person</span>
          <span class="font-label text-[11px] font-medium">Account</span>
        </a>
      </div>
    </nav>
  </div>

  <!-- Filter Bottom Sheet -->
  <div id="filter-sheet" class="hidden fixed inset-0 z-50 flex items-end bg-navy/60" role="dialog" aria-modal="true" aria-label="Filter products">
    <div class="bg-surface-card w-full rounded-t-2xl p-5 flex flex-col gap-4 max-h-[724px] overflow-y-auto" data-stitch-vh="max-h-[724px]===max-h-[82vh]">
      <div class="flex items-center justify-between border-b border-outline-variant pb-3">
        <h2 class="font-headline text-base font-bold text-navy">Filter Epaulettes</h2>
        <button id="close-filter-sheet" type="button" aria-label="Close filters" class="w-10 h-10 rounded-full hover:bg-surface flex items-center justify-center text-navy">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
        </button>
      </div>
      <div class="flex flex-col gap-3">
        <div>
          <h3 class="font-title text-xs font-bold uppercase text-navy mb-2">Service</h3>
          <div class="flex flex-wrap gap-2">
            <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full border border-outline-variant text-xs"><input type="checkbox" class="m-filter-cb rounded text-navy" data-filter="service" value="Indian Navy"> Indian Navy</label>
            <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full border border-outline-variant text-xs"><input type="checkbox" class="m-filter-cb rounded text-navy" data-filter="service" value="Merchant Navy"> Merchant Navy</label>
          </div>
        </div>
        <div>
          <h3 class="font-title text-xs font-bold uppercase text-navy mb-2">Price Range</h3>
          <div class="flex flex-wrap gap-2">
            <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full border border-outline-variant text-xs"><input type="checkbox" class="m-filter-cb rounded text-navy" data-filter="price" value="under-700"> Under ₹700</label>
            <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full border border-outline-variant text-xs"><input type="checkbox" class="m-filter-cb rounded text-navy" data-filter="price" value="700-1000"> ₹700–₹1,000</label>
            <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full border border-outline-variant text-xs"><input type="checkbox" class="m-filter-cb rounded text-navy" data-filter="price" value="above-1000"> Above ₹1,000</label>
          </div>
        </div>
        <div>
          <h3 class="font-title text-xs font-bold uppercase text-navy mb-2">Backing &amp; Availability</h3>
          <div class="flex flex-wrap gap-2">
            <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full border border-outline-variant text-xs"><input type="checkbox" class="m-filter-cb rounded text-navy" data-filter="backing" value="Slip-On Loop"> Slip-On</label>
            <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full border border-outline-variant text-xs"><input type="checkbox" class="m-filter-cb rounded text-navy" data-filter="backing" value="Velcro"> Velcro</label>
            <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full border border-outline-variant text-xs"><input type="checkbox" class="m-filter-cb rounded text-navy" data-filter="stock" value="in-stock"> In Stock Only</label>
          </div>
        </div>
      </div>
      <div class="grid grid-cols-2 gap-2 pt-2 border-t border-outline-variant">
        <button id="sheet-clear-btn" type="button" class="min-h-[44px] rounded-xl border border-outline-variant text-navy font-title text-xs font-bold">Clear All</button>
        <button id="sheet-apply-btn" type="button" class="min-h-[44px] rounded-xl bg-gold text-on-gold font-title text-xs font-bold">Apply Filters</button>
      </div>
    </div>
  </div>

  <!-- Sort Bottom Sheet -->
  <div id="sort-sheet" class="hidden fixed inset-0 z-50 flex items-end bg-navy/60" role="dialog" aria-modal="true" aria-label="Sort products">
    <div class="bg-surface-card w-full rounded-t-2xl p-5 flex flex-col gap-3">
      <div class="flex items-center justify-between border-b border-outline-variant pb-3">
        <h2 class="font-headline text-base font-bold text-navy">Sort By</h2>
        <button id="close-sort-sheet" type="button" aria-label="Close sort" class="w-10 h-10 rounded-full hover:bg-surface flex items-center justify-center text-navy">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
        </button>
      </div>
      <div class="flex flex-col gap-1">
        <button type="button" data-sort="recommended" class="m-sort-opt text-left px-3 py-2.5 min-h-[44px] rounded-lg bg-surface text-navy font-semibold text-sm">Recommended</button>
        <button type="button" data-sort="bestsellers" class="m-sort-opt text-left px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface text-navy text-sm">Best Sellers</button>
        <button type="button" data-sort="newest" class="m-sort-opt text-left px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface text-navy text-sm">New Arrivals</button>
        <button type="button" data-sort="price-asc" class="m-sort-opt text-left px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface text-navy text-sm">Price: Low to High</button>
        <button type="button" data-sort="price-desc" class="m-sort-opt text-left px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface text-navy text-sm">Price: High to Low</button>
        <button type="button" data-sort="top-rated" class="m-sort-opt text-left px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface text-navy text-sm">Top Rated</button>
      </div>
    </div>
  </div>

  <!-- Notify Me Modal -->
  <div id="m-notify-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-navy/60" role="dialog" aria-modal="true" aria-label="Restock alert">
    <div class="bg-surface-card rounded-2xl w-full max-w-sm p-5 flex flex-col gap-3 shadow-xl">
      <div class="flex items-center justify-between">
        <h2 class="font-headline text-base font-bold text-navy">Restock Alert</h2>
        <button id="m-notify-close" type="button" aria-label="Close" class="w-9 h-9 rounded-full hover:bg-surface flex items-center justify-center text-navy">
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
        </button>
      </div>
      <form id="m-notify-form" class="flex flex-col gap-2.5">
        <input type="email" required placeholder="Enter email for restock alert" class="rounded-lg border border-outline-variant px-3 py-2 text-sm text-navy">
        <button type="submit" class="min-h-[44px] rounded-lg bg-gold text-on-gold font-bold text-sm">Notify Me</button>
      </form>
    </div>
  </div>

  <script data-stitch-original-script="abaf0e03c908c48b===../../images/cat_epaulettes.jpg|||abaf0e03c908c48b===../../images/cat_epaulettes.jpg|||abaf0e03c908c48b===../../images/cat_epaulettes.jpg|||abaf0e03c908c48b===../../images/cat_epaulettes.jpg|||abaf0e03c908c48b===../../images/cat_epaulettes.jpg|||abaf0e03c908c48b===../../images/cat_epaulettes.jpg|||abaf0e03c908c48b===../../images/cat_epaulettes.jpg|||abaf0e03c908c48b===../../images/cat_epaulettes.jpg">
    (function () {
      const PRODUCTS = [
        { id: 'ep-1', title: 'Commander Gold Epaulettes', service: 'Indian Navy', backing: 'Slip-On Loop', price: 899, mrp: 1099, rating: 4.9, stock: true, bestseller: true, newest: false, image: 'https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV', url: 'product.php?slug=commander-gold-epaulettes' },
        { id: 'ep-2', title: '2nd Officer Gold Epaulettes', service: 'Merchant Navy', backing: 'Slip-On Loop', price: 799, mrp: 999, rating: 4.8, stock: true, bestseller: true, newest: true, image: 'https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV', url: 'product.php?slug=second-officer-epaulettes' },
        { id: 'ep-3', title: 'Lieutenant Dress Epaulettes', service: 'Indian Navy', backing: 'Button-Down', price: 749, mrp: 899, rating: 4.8, stock: true, bestseller: false, newest: true, image: 'https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV', url: 'product.php?slug=lieutenant-epaulettes' },
        { id: 'ep-4', title: 'Sub-Lt Everyday Epaulettes', service: 'Indian Navy', backing: 'Velcro', price: 599, mrp: 749, rating: 4.7, stock: true, bestseller: false, newest: false, image: 'https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV', url: 'product.php?slug=sub-lt-epaulettes' },
        { id: 'ep-5', title: 'Chief Officer 3-Stripe', service: 'Merchant Navy', backing: 'Slip-On Loop', price: 849, mrp: 1049, rating: 4.9, stock: true, bestseller: true, newest: false, image: 'https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV', url: 'product.php?slug=chief-officer-epaulettes' },
        { id: 'ep-6', title: 'Captain 4-Stripe Epaulettes', service: 'Merchant Navy', backing: 'Slip-On Loop', price: 1199, mrp: 1499, rating: 4.9, stock: false, bestseller: true, newest: false, image: 'https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV', url: 'product.php?slug=captain-4-stripe-epaulettes' },
        { id: 'ep-7', title: '3rd Officer 1-Stripe', service: 'Merchant Navy', backing: 'Slip-On Loop', price: 549, mrp: 699, rating: 4.6, stock: true, bestseller: false, newest: true, image: 'https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV', url: 'product.php?slug=third-officer-epaulettes' },
        { id: 'ep-8', title: 'Cadet White Epaulettes', service: 'Merchant Navy', backing: 'Velcro', price: 499, mrp: 649, rating: 4.7, stock: true, bestseller: false, newest: true, image: 'https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV', url: 'product.php?slug=cadet-epaulettes' }
      ];

      let activeTab = 'all';
      let currentSort = 'recommended';
      let visibleLimit = 6;

      const grid = document.getElementById('mobile-product-grid');
      const countEl = document.getElementById('mobile-result-count');
      const filterBadge = document.getElementById('mobile-filter-count');
      const noResults = document.getElementById('mobile-grid-no-results');
      const loadMoreBtn = document.getElementById('mobile-load-more');
      const pageInfo = document.getElementById('mobile-pagination-info');

      function renderCompactCard(p, extraClass = '') {
        const pct = Math.round(((p.mrp - p.price) / p.mrp) * 100);
        return `
          <article class="${extraClass} relative bg-surface-card border border-outline-variant rounded-lg p-1.5 shadow-sm flex flex-col">
            ${p.stock
              ? `<span class="absolute top-2 left-2 z-10 bg-navy text-on-navy font-label text-[9px] leading-none font-bold px-1.5 py-0.5 rounded tabular-nums">${pct}% OFF</span>`
              : `<span class="absolute top-2 left-2 z-10 bg-navy text-on-navy font-label text-[9px] leading-none font-bold px-1.5 py-0.5 rounded">Out of Stock</span>`
            }
            <button type="button" aria-label="Add ${p.title} to wishlist" class="absolute top-1.5 right-1.5 z-10 w-7 h-7 inline-flex items-center justify-center rounded-full bg-surface-card/90 text-navy shadow-sm">
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">favorite_border</span>
            </button>
            <a href="${p.url}" class="flex flex-col gap-1 flex-1">
              <div class="aspect-square w-full bg-surface rounded p-1.5 flex items-center justify-center">
                <img src="${p.image}" alt="${p.title}" class="max-h-full max-w-full object-contain ${p.stock ? '' : 'grayscale opacity-75'}" loading="lazy">
              </div>
              <h3 class="font-title text-[12px] leading-tight font-semibold text-navy line-clamp-2 min-h-8">${p.title}</h3>
              <div class="flex items-baseline gap-1 flex-wrap tabular-nums">
                <span class="font-title text-[13px] leading-tight font-bold text-navy">₹${p.price}</span>
                <span class="font-body text-[10px] leading-none text-on-surface-variant line-through">₹${p.mrp}</span>
              </div>
              ${p.stock
                ? `<span class="mt-auto inline-flex items-center gap-0.5 px-1.5 py-0.5 rounded bg-rating-green text-on-rating-green font-label text-[10px] leading-none font-semibold w-fit tabular-nums">${p.rating} ★</span>`
                : `<button type="button" class="m-notify-btn mt-auto w-full py-1 rounded border border-navy text-navy font-title text-[10px] font-bold">Notify Me</button>`
              }
            </a>
          </article>
        `;
      }

      function renderMobileGrid() {
        const filters = {};
        let filterCount = 0;
        document.querySelectorAll('.m-filter-cb:checked').forEach((cb) => {
          filterCount += 1;
          const k = cb.dataset.filter;
          if (!filters[k]) filters[k] = [];
          filters[k].push(cb.value);
        });

        if (filterBadge) {
          filterBadge.textContent = String(filterCount);
          filterBadge.classList.toggle('hidden', filterCount === 0);
        }

        let list = PRODUCTS.filter((p) => {
          if (activeTab !== 'all' && p.service !== activeTab) return false;
          if (filters.service?.length && !filters.service.includes(p.service)) return false;
          if (filters.backing?.length && !filters.backing.includes(p.backing)) return false;
          if (filters.stock?.includes('in-stock') && !p.stock) return false;
          if (filters.price?.length) {
            const ok = filters.price.some((r) => (r === 'under-700' && p.price < 700) || (r === '700-1000' && p.price >= 700 && p.price <= 1000) || (r === 'above-1000' && p.price > 1000));
            if (!ok) return false;
          }
          return true;
        });

        if (currentSort === 'price-asc') list.sort((a, b) => a.price - b.price);
        else if (currentSort === 'price-desc') list.sort((a, b) => b.price - a.price);
        else if (currentSort === 'top-rated') list.sort((a, b) => b.rating - a.rating);
        else if (currentSort === 'bestsellers') list.sort((a, b) => Number(b.bestseller) - Number(a.bestseller));
        else if (currentSort === 'newest') list.sort((a, b) => Number(b.newest) - Number(a.newest));

        const slice = list.slice(0, visibleLimit);
        if (countEl) countEl.textContent = `Showing ${slice.length} of ${list.length} products`;
        noResults?.classList.toggle('hidden', list.length > 0);
        grid?.classList.toggle('hidden', list.length === 0);
        loadMoreBtn?.classList.toggle('hidden', slice.length >= list.length);
        if (pageInfo) pageInfo.textContent = list.length ? `Showing ${slice.length} of ${list.length}` : '';

        if (grid) {
          grid.innerHTML = slice.map((p) => renderCompactCard(p)).join('');
          grid.querySelectorAll('.m-notify-btn').forEach((btn) => {
            btn.addEventListener('click', (e) => {
              e.preventDefault();
              document.getElementById('m-notify-modal')?.classList.remove('hidden');
            });
          });
        }
      }

      // Popular Carousel
      const popCarousel = document.getElementById('mobile-popular-carousel');
      if (popCarousel) {
        popCarousel.innerHTML = PRODUCTS.filter((p) => p.bestseller && p.stock).slice(0, 4).map((p) => renderCompactCard(p, 'w-[120px] shrink-0')).join('');
      }

      // Tabs
      document.querySelectorAll('.m-tab').forEach((tab) => {
        tab.addEventListener('click', () => {
          activeTab = tab.dataset.tab;
          document.querySelectorAll('.m-tab').forEach((t) => {
            const active = t === tab;
            t.classList.toggle('bg-gold', active);
            t.classList.toggle('text-on-gold', active);
            t.classList.toggle('bg-surface-card', !active);
            t.classList.toggle('text-navy', !active);
          });
          renderMobileGrid();
        });
      });

      // Drawer & Sheets
      const drawer = document.getElementById('mobile-drawer');
      document.getElementById('mobile-menu-open')?.addEventListener('click', () => drawer?.classList.remove('hidden'));
      document.getElementById('mobile-menu-close')?.addEventListener('click', () => drawer?.classList.add('hidden'));
      document.getElementById('mobile-drawer-backdrop')?.addEventListener('click', () => drawer?.classList.add('hidden'));

      const filterSheet = document.getElementById('filter-sheet');
      const sortSheet = document.getElementById('sort-sheet');
      document.getElementById('open-filter-sheet')?.addEventListener('click', () => filterSheet?.classList.remove('hidden'));
      document.getElementById('close-filter-sheet')?.addEventListener('click', () => filterSheet?.classList.add('hidden'));
      document.getElementById('sheet-apply-btn')?.addEventListener('click', () => { filterSheet?.classList.add('hidden'); renderMobileGrid(); });
      document.getElementById('sheet-clear-btn')?.addEventListener('click', () => {
        document.querySelectorAll('.m-filter-cb').forEach((cb) => { cb.checked = false; });
        renderMobileGrid();
      });
      document.getElementById('mobile-clear-all-btn')?.addEventListener('click', () => {
        document.querySelectorAll('.m-filter-cb').forEach((cb) => { cb.checked = false; });
        activeTab = 'all';
        renderMobileGrid();
      });

      document.getElementById('open-sort-sheet')?.addEventListener('click', () => sortSheet?.classList.remove('hidden'));
      document.getElementById('close-sort-sheet')?.addEventListener('click', () => sortSheet?.classList.add('hidden'));
      document.querySelectorAll('.m-sort-opt').forEach((opt) => {
        opt.addEventListener('click', () => {
          currentSort = opt.dataset.sort;
          sortSheet?.classList.add('hidden');
          renderMobileGrid();
        });
      });

      loadMoreBtn?.addEventListener('click', () => { visibleLimit += 4; renderMobileGrid(); });
      document.getElementById('m-notify-close')?.addEventListener('click', () => document.getElementById('m-notify-modal')?.classList.add('hidden'));
      document.getElementById('m-notify-form')?.addEventListener('submit', (e) => { e.preventDefault(); document.getElementById('m-notify-modal')?.classList.add('hidden'); });

      renderMobileGrid();
    })();
  </script>


</body></html>