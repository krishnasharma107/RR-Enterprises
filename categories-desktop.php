<?php $pageTitle = 'All Categories — RR Enterprises'; ?>
<?php include __DIR__ . '/includes/storefront/head-shared-4.php'; ?>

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
            <input id="desktop-search-input" name="q" type="search" aria-label="Search for badge, cap, belt, shoes, epaulettes" placeholder="Search badge, cap, belt, shoes, epaulettes..." role="combobox" aria-expanded="false" aria-autocomplete="list" aria-controls="desktop-search-suggestions" autocomplete="off" class="w-full border-0 bg-transparent text-[14px] text-navy placeholder:text-on-surface-variant focus:ring-0 p-1.5">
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

      <!-- Menu Bar with Mega-Menu Dropdowns ("Shop All" highlighted as active) -->
      <nav aria-label="Category Mega-Menu" class="bg-surface border-t border-outline-variant">
        <div class="max-w-7xl mx-auto px-6 flex items-center justify-between gap-2 relative">
          <!-- 1. Shop All (Active) -->
          <div class="group relative">
            <a href="categories.php" aria-current="page" class="inline-flex items-center gap-1.5 px-3 py-2.5 min-h-[44px] font-title text-[13px] font-bold text-navy border-b-2 border-gold bg-gold-soft/40">
              <span class="material-symbols-outlined text-[18px] text-gold-dark" aria-hidden="true">grid_view</span>
              <span>Shop All</span>
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">expand_more</span>
            </a>
            <div class="hidden group-hover:block focus-within:block absolute left-0 top-full w-64 bg-surface-card border border-outline-variant rounded-b-lg shadow-lg p-3 z-40">
              <p class="font-label text-[11px] font-bold uppercase tracking-wider text-on-surface-variant mb-2">Browse Catalog</p>
              <ul class="flex flex-col gap-1 text-[13px]">
                <li><a href="categories.php" class="block px-2 py-1.5 rounded bg-surface text-navy font-semibold">All Categories</a></li>
                <li><a href="shop.php" class="block px-2 py-1.5 rounded hover:bg-surface text-navy font-medium">All Products</a></li>
                <li><a href="shop.php?sort=newest" class="block px-2 py-1.5 rounded hover:bg-surface text-navy font-medium">New Arrivals</a></li>
                <li><a href="shop.php?sort=popular" class="block px-2 py-1.5 rounded hover:bg-surface text-navy font-medium">Best Sellers</a></li>
              </ul>
            </div>
          </div>

          <!-- 2. Uniforms -->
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

          <!-- 3. Caps and Berets -->
          <div class="group relative">
            <a href="category.php?slug=caps-berets" class="inline-flex items-center gap-1 px-2.5 py-2.5 min-h-[44px] font-title text-[13px] font-medium text-navy hover:text-gold-dark transition-colors">
              <span>Caps &amp; Berets</span>
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">expand_more</span>
            </a>
            <div class="hidden group-hover:block focus-within:block absolute left-0 top-full w-56 bg-surface-card border border-outline-variant rounded-b-lg shadow-lg p-3 z-40">
              <ul class="flex flex-col gap-1 text-[13px]">
                <li><a href="shop.php?cat=indian-navy-caps" class="block px-2 py-1.5 rounded hover:bg-surface text-navy">Indian Navy Peak Caps</a></li>
                <li><a href="shop.php?cat=merchant-navy-caps" class="block px-2 py-1.5 rounded hover:bg-surface text-navy">Merchant Navy Officer Caps</a></li>
                <li><a href="shop.php?cat=berets" class="block px-2 py-1.5 rounded hover:bg-surface text-navy">Olive &amp; Ceremonial Berets</a></li>
              </ul>
            </div>
          </div>

          <!-- 4. Belts -->
          <div class="group relative">
            <a href="category.php?slug=belts" class="inline-flex items-center gap-1 px-2.5 py-2.5 min-h-[44px] font-title text-[13px] font-medium text-navy hover:text-gold-dark transition-colors">
              <span>Belts</span>
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">expand_more</span>
            </a>
            <div class="hidden group-hover:block focus-within:block absolute left-0 top-full w-56 bg-surface-card border border-outline-variant rounded-b-lg shadow-lg p-3 z-40">
              <ul class="flex flex-col gap-1 text-[13px]">
                <li><a href="shop.php?cat=anchor-belts" class="block px-2 py-1.5 rounded hover:bg-surface text-navy">Anchor Buckle Belts</a></li>
                <li><a href="shop.php?cat=parade-belts" class="block px-2 py-1.5 rounded hover:bg-surface text-navy">Tactical &amp; Parade Belts</a></li>
              </ul>
            </div>
          </div>

          <!-- 5. Epaulettes and Badges -->
          <div class="group relative">
            <a href="category.php?slug=epaulettes" class="inline-flex items-center gap-1 px-2.5 py-2.5 min-h-[44px] font-title text-[13px] font-medium text-navy hover:text-gold-dark transition-colors">
              <span>Epaulettes &amp; Badges</span>
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">expand_more</span>
            </a>
            <div class="hidden group-hover:block focus-within:block absolute left-0 top-full w-60 bg-surface-card border border-outline-variant rounded-b-lg shadow-lg p-3 z-40">
              <ul class="flex flex-col gap-1 text-[13px]">
                <li><a href="shop.php?cat=epaulettes" class="block px-2 py-1.5 rounded hover:bg-surface text-navy">Gold Bullion Epaulettes</a></li>
                <li><a href="shop.php?cat=badges" class="block px-2 py-1.5 rounded hover:bg-surface text-navy">Naval Anchor Cap Badges</a></li>
                <li><a href="shop.php?cat=insignia" class="block px-2 py-1.5 rounded hover:bg-surface text-navy">Rank &amp; Regimental Crests</a></li>
              </ul>
            </div>
          </div>

          <!-- 6. Footwear -->
          <div class="group relative">
            <a href="category.php?slug=shoes" class="inline-flex items-center gap-1 px-2.5 py-2.5 min-h-[44px] font-title text-[13px] font-medium text-navy hover:text-gold-dark transition-colors">
              <span>Footwear</span>
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">expand_more</span>
            </a>
            <div class="hidden group-hover:block focus-within:block absolute left-0 top-full w-56 bg-surface-card border border-outline-variant rounded-b-lg shadow-lg p-3 z-40">
              <ul class="flex flex-col gap-1 text-[13px]">
                <li><a href="shop.php?cat=black-oxford" class="block px-2 py-1.5 rounded hover:bg-surface text-navy">Black Safety Shoes</a></li>
                <li><a href="shop.php?cat=white-deck" class="block px-2 py-1.5 rounded hover:bg-surface text-navy">White Uniform Shoes</a></li>
              </ul>
            </div>
          </div>

          <!-- 7. Accessories -->
          <div class="group relative">
            <a href="shop.php?cat=accessories" class="inline-flex items-center gap-1 px-2.5 py-2.5 min-h-[44px] font-title text-[13px] font-medium text-navy hover:text-gold-dark transition-colors">
              <span>Accessories</span>
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">expand_more</span>
            </a>
            <div class="hidden group-hover:block focus-within:block absolute right-0 top-full w-56 bg-surface-card border border-outline-variant rounded-b-lg shadow-lg p-3 z-40">
              <ul class="flex flex-col gap-1 text-[13px]">
                <li><a href="shop.php?cat=lanyards" class="block px-2 py-1.5 rounded hover:bg-surface text-navy">Lanyards &amp; Whistles</a></li>
                <li><a href="shop.php?cat=gloves" class="block px-2 py-1.5 rounded hover:bg-surface text-navy">Ceremonial Gloves</a></li>
                <li><a href="shop.php?cat=ties" class="block px-2 py-1.5 rounded hover:bg-surface text-navy">Uniform Socks &amp; Ties</a></li>
              </ul>
            </div>
          </div>

          <!-- 8. Bulk Orders -->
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

    <main class="flex-1 flex flex-col gap-10 pb-16">
      <!-- Compact Header Strip: Breadcrumb + Heading + Find a Category -->
      <section aria-label="All Categories Header" class="bg-navy text-on-navy border-b border-gold/30 py-6 px-6">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-6">
          <div class="flex flex-col gap-1.5">
            <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs text-on-navy/80">
              <a href="index.php" class="hover:text-gold transition-colors">Home</a>
              <span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span>
              <span class="text-gold-soft font-semibold" aria-current="page">All Categories</span>
            </nav>
            <h1 class="font-headline text-3xl font-bold text-on-navy leading-tight">Shop by Category</h1>
            <p class="font-body text-sm text-on-navy/85">Explore our premium collection of defence and uniform accessories.</p>
          </div>

          <!-- Find a Category Instant Filter -->
          <div class="w-full max-w-sm">
            <div class="flex items-center bg-surface-card rounded-lg px-3.5 py-1 border border-gold/40 focus-within:ring-2 focus-within:ring-gold">
              <span class="material-symbols-outlined text-on-surface-variant text-[20px] mr-2" aria-hidden="true">filter_list</span>
              <input id="category-filter-input" type="search" aria-label="Find a Category" placeholder="Find a category (e.g. Epaulettes, Berets)..." autocomplete="off" class="w-full border-0 bg-transparent text-sm text-navy placeholder:text-on-surface-variant focus:ring-0 py-2">
              <button id="category-filter-clear" type="button" aria-label="Clear category filter" class="hidden inline-flex items-center justify-center w-9 h-9 rounded-full text-on-surface-variant hover:text-navy">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
              </button>
            </div>
          </div>
        </div>
      </section>

      <!-- Popular Categories Chips (Hidden if empty) -->
      <section id="popular-categories-section" aria-label="Popular Categories" class="max-w-7xl mx-auto w-full px-6 -mt-4">
        <div class="flex flex-wrap items-center gap-2.5">
          <span class="text-xs font-bold uppercase tracking-wider text-on-surface-variant mr-1">Popular:</span>
          <div id="popular-categories-list" class="flex flex-wrap items-center gap-2"></div>
        </div>
      </section>

      <!-- Loading Skeletons (Dynamic DB/API State) -->
      <section id="categories-skeleton" aria-label="Loading Categories" class="hidden max-w-7xl mx-auto w-full px-6 grid grid-cols-3 gap-5">
        <div class="h-64 rounded-xl bg-outline-variant/60 animate-pulse"></div>
        <div class="h-64 rounded-xl bg-outline-variant/60 animate-pulse"></div>
        <div class="h-64 rounded-xl bg-outline-variant/60 animate-pulse"></div>
      </section>

      <!-- Error State (Dynamic DB/API State) -->
      <section id="categories-error" aria-label="Category Load Error" class="hidden max-w-7xl mx-auto w-full px-6">
        <div class="bg-surface-card border border-error/40 rounded-xl p-8 text-center flex flex-col items-center gap-3">
          <span class="material-symbols-outlined text-error text-[32px]" aria-hidden="true">error_outline</span>
          <h2 class="font-headline text-lg font-bold text-navy">Unable to load categories</h2>
          <p class="text-sm text-on-surface-variant">Please check your connection and try again.</p>
          <button id="categories-retry-btn" type="button" class="mt-1 px-5 py-2.5 min-h-[44px] rounded-lg bg-navy text-on-navy text-sm font-semibold hover:bg-navy-light">Retry</button>
        </div>
      </section>

      <!-- No Results State for Instant Filter -->
      <section id="category-no-results" aria-label="No matching categories" class="hidden max-w-7xl mx-auto w-full px-6">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-10 text-center flex flex-col items-center gap-3">
          <span class="material-symbols-outlined text-on-surface-variant text-[36px]" aria-hidden="true">search_off</span>
          <h2 class="font-headline text-lg font-bold text-navy">No matching categories found</h2>
          <p class="text-sm text-on-surface-variant">Try another keyword such as Navy, Epaulettes, Belts, or Footwear.</p>
          <button id="reset-filter-btn" type="button" class="mt-1 px-5 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold text-sm font-bold hover:bg-gold/90">Reset Filter</button>
        </div>
      </section>

      <!-- 2. Shop by Service (3 Large Cards: Indian Navy, Indian Army, Merchant Navy) -->
      <section id="service-section" aria-label="Shop by Service" class="max-w-7xl mx-auto w-full px-6">
        <div class="flex items-end justify-between mb-5">
          <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-gold-dark mb-1">By Force &amp; Fleet</p>
            <h2 class="font-headline text-2xl font-bold text-navy leading-tight">Shop by Service</h2>
          </div>
          <span id="service-count-badge" class="text-xs font-semibold text-on-surface-variant">3 Services</span>
        </div>

        <div id="service-grid" class="grid grid-cols-3 gap-6">
          <!-- Populated & filterable via CATEGORIES_DATA -->
        </div>
      </section>

      <!-- 3. Shop by Product Type (6 Cards per row on desktop) + 4. Subcategory Chips -->
      <section id="product-type-section" aria-label="Shop by Product Type" class="max-w-7xl mx-auto w-full px-6">
        <div class="flex items-end justify-between mb-5">
          <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-gold-dark mb-1">Browse Gear</p>
            <h2 class="font-headline text-2xl font-bold text-navy leading-tight">Shop by Product Type</h2>
          </div>
          <span id="type-count-badge" class="text-xs font-semibold text-on-surface-variant">6 Categories</span>
        </div>

        <div id="product-type-grid" class="grid grid-cols-3 lg:grid-cols-6 gap-4">
          <!-- Populated & filterable via CATEGORIES_DATA -->
        </div>
      </section>

      <!-- 8. Can't Find Your Rank? Strip -->
      <section aria-label="Custom Rank Request" class="max-w-7xl mx-auto w-full px-6">
        <div class="bg-surface-card border border-gold/60 rounded-xl px-6 py-5 flex flex-wrap items-center justify-between gap-4 shadow-sm">
          <div class="flex items-center gap-4">
            <div class="w-11 h-11 rounded-lg bg-navy text-gold flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-[22px]" aria-hidden="true">military_tech</span>
            </div>
            <div>
              <h2 class="font-headline text-base font-bold text-navy">Can&#39;t Find Your Rank?</h2>
              <p class="text-sm text-on-surface-variant">Contact us for custom rank epaulettes and uniform accessories.</p>
            </div>
          </div>
          <a href="contact.php?type=custom-rank" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 min-h-[44px] rounded-lg bg-navy hover:bg-navy-light text-on-navy text-sm font-semibold transition-colors">
            <span>Request Custom Rank</span>
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
          </a>
        </div>
      </section>

      <!-- 7. Bulk Order Banner -->
      <section aria-label="Bulk Order Enquiry" class="max-w-7xl mx-auto w-full px-6">
        <div class="bg-navy text-on-navy rounded-2xl p-8 flex flex-wrap items-center justify-between gap-6 border border-gold/30 shadow-sm">
          <div class="max-w-2xl flex flex-col gap-2">
            <span class="text-xs font-semibold uppercase tracking-widest text-gold">Academies, Regiments &amp; Shipping Fleets</span>
            <h2 class="font-headline text-2xl font-bold text-on-navy leading-tight">Ordering for an Academy or Organisation?</h2>
            <p class="text-sm text-on-navy/85 leading-relaxed">Get workshop pricing, custom crest embroidery, and GST invoicing for unit and cadet orders.</p>
          </div>
          <div class="flex items-center gap-3 shrink-0">
            <a href="contact.php?type=bulk-order" class="inline-flex items-center justify-center px-6 py-3 min-h-[44px] rounded-lg bg-gold hover:bg-gold/90 text-on-gold font-bold text-sm transition-colors">Request Bulk Quote</a>
            <a href="https://wa.me/919999999999?text=Hello%20RR%20Enterprises%2C%20I%20would%20like%20a%20bulk%20order%20enquiry." target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 px-5 py-3 min-h-[44px] rounded-lg bg-whatsapp hover:bg-whatsapp/90 text-on-whatsapp font-semibold text-sm transition-colors">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chat</span>
              <span>WhatsApp Enquiry</span>
            </a>
          </div>
        </div>
      </section>

      <!-- 9. Recently Viewed (4 to 6 products, hidden if no history) -->
      <section id="recently-viewed-section" aria-label="Recently Viewed Products" class="hidden max-w-7xl mx-auto w-full px-6">
        <div class="flex items-end justify-between mb-5">
          <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-gold-dark mb-1">Continue Browsing</p>
            <h2 class="font-headline text-2xl font-bold text-navy leading-tight">Recently Viewed</h2>
          </div>
        </div>
        <div id="recently-viewed-grid" class="grid grid-cols-4 lg:grid-cols-6 gap-4"></div>
      </section>
    </main>

    <!-- Dark Navy Footer -->
    <footer class="bg-navy text-on-navy border-t border-gold/30">
      <div class="border-b border-on-navy/10">
        <div class="max-w-7xl mx-auto px-6 py-8 flex items-center justify-between gap-8">
          <div>
            <h2 class="font-headline text-lg font-bold text-on-navy">Stay Updated on New Arrivals &amp; Unit Offers</h2>
            <p class="text-xs text-on-navy/75 mt-1">Subscribe for restock alerts on ceremonial gear and seasonal uniform bundles.</p>
          </div>
          <form id="desktop-newsletter-form" class="flex items-center gap-2 w-full max-w-md">
            <label for="newsletter-email" class="sr-only">Email address</label>
            <input id="newsletter-email" type="email" required placeholder="Enter your email address" class="flex-1 bg-navy-light border border-on-navy/20 focus:border-gold focus:ring-1 focus:ring-gold rounded-lg px-4 py-2.5 text-sm text-on-navy placeholder:text-on-navy/50">
            <button type="submit" class="bg-gold hover:bg-gold/90 text-on-gold font-bold text-sm px-5 py-2.5 rounded-lg shrink-0 transition-colors">Subscribe</button>
          </form>
        </div>
      </div>

      <div class="max-w-7xl mx-auto px-6 py-12 grid grid-cols-12 gap-8">
        <div class="col-span-4 flex flex-col gap-4">
          <a href="index.php" class="inline-flex items-center w-fit">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-12 w-auto object-contain rounded">
          </a>
          <p class="text-xs text-on-navy/80 leading-relaxed max-w-xs">Trusted supplier of Indian Navy, Indian Army, and Merchant Navy uniform accessories, rank insignia, and parade footwear.</p>
          <div class="text-xs text-on-navy/85 flex flex-col gap-1.5">
            <p><span class="font-semibold text-gold">GSTIN:</span> 07AAACR1234F1Z5</p>
            <p><span class="font-semibold text-gold">Address:</span> 142 Defence Enclave, Sadar Bazaar, Delhi Cantt — 110010</p>
            <p><span class="font-semibold text-gold">Phone:</span> <a href="tel:+919999999999" class="hover:text-gold transition-colors">+91 99999 99999</a></p>
            <p><span class="font-semibold text-gold">Email:</span> <a href="mailto:support@rrenterprises.in" class="hover:text-gold transition-colors">support@rrenterprises.in</a></p>
          </div>
        </div>

        <div class="col-span-2 flex flex-col gap-3">
          <h3 class="font-headline text-sm font-bold text-gold uppercase tracking-wider">About</h3>
          <ul class="flex flex-col gap-2 text-xs text-on-navy/80">
            <li><a href="about.php" class="hover:text-gold transition-colors">Our Story</a></li>
            <li><a href="categories.php" class="hover:text-gold transition-colors">All Categories</a></li>
            <li><a href="contact.php?type=bulk-order" class="hover:text-gold transition-colors">Bulk &amp; Academy Orders</a></li>
            <li><a href="contact.php" class="hover:text-gold transition-colors">Store Locator</a></li>
          </ul>
        </div>

        <div class="col-span-2 flex flex-col gap-3">
          <h3 class="font-headline text-sm font-bold text-gold uppercase tracking-wider">Quick Links</h3>
          <ul class="flex flex-col gap-2 text-xs text-on-navy/80">
            <li><a href="shop.php?category=indian-navy" class="hover:text-gold transition-colors">Indian Navy Gear</a></li>
            <li><a href="shop.php?category=indian-army" class="hover:text-gold transition-colors">Indian Army Gear</a></li>
            <li><a href="shop.php?category=merchant-navy" class="hover:text-gold transition-colors">Merchant Navy Gear</a></li>
            <li><a href="shop.php?category=footwear" class="hover:text-gold transition-colors">Parade Footwear</a></li>
          </ul>
        </div>

        <div class="col-span-2 flex flex-col gap-3">
          <h3 class="font-headline text-sm font-bold text-gold uppercase tracking-wider">Policies</h3>
          <ul class="flex flex-col gap-2 text-xs text-on-navy/80">
            <li><a href="shipping-policy.php" class="hover:text-gold transition-colors">Shipping Policy</a></li>
            <li><a href="return-policy.php" class="hover:text-gold transition-colors">Return &amp; Exchange</a></li>
            <li><a href="privacy-policy.php" class="hover:text-gold transition-colors">Privacy Policy</a></li>
            <li><a href="terms.php" class="hover:text-gold transition-colors">Terms &amp; Conditions</a></li>
          </ul>
        </div>

        <div class="col-span-2 flex flex-col gap-3">
          <h3 class="font-headline text-sm font-bold text-gold uppercase tracking-wider">Customer Care</h3>
          <ul class="flex flex-col gap-2 text-xs text-on-navy/80">
            <li><a href="orders.php" class="hover:text-gold transition-colors">Track Your Order</a></li>
            <li><a href="faq.php" class="hover:text-gold transition-colors">Size &amp; Rank Guide</a></li>
            <li><a href="https://wa.me/919999999999" target="_blank" rel="noopener noreferrer" class="hover:text-gold transition-colors">WhatsApp Help</a></li>
          </ul>
          <div class="pt-2">
            <h4 class="text-xs font-bold text-gold uppercase tracking-wider mb-2">Follow Us</h4>
            <div class="flex flex-wrap items-center gap-2">
              <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="w-11 h-11 rounded-lg bg-navy-light hover:bg-gold text-gold hover:text-on-gold flex items-center justify-center transition-colors">
                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M7.75 2h8.5A5.75 5.75 0 0 1 22 7.75v8.5A5.75 5.75 0 0 1 16.25 22h-8.5A5.75 5.75 0 0 1 2 16.25v-8.5A5.75 5.75 0 0 1 7.75 2Zm0 2A3.75 3.75 0 0 0 4 7.75v8.5A3.75 3.75 0 0 0 7.75 20h8.5A3.75 3.75 0 0 0 20 16.25v-8.5A3.75 3.75 0 0 0 16.25 4h-8.5Zm8.75 1.5a1 1 0 1 1 0 2 1 1 0 0 1 0-2ZM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10Zm0 2a3 3 0 1 0 0 6 3 3 0 0 0 0-6Z"></path></svg>
              </a>
              <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="w-11 h-11 rounded-lg bg-navy-light hover:bg-gold text-gold hover:text-on-gold flex items-center justify-center transition-colors">
                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M13.5 9H16V6h-2.5C11.57 6 10 7.57 10 9.5V11H8v3h2v7h3v-7h2.5l.5-3H13V9.5c0-.28.22-.5.5-.5Z"></path></svg>
              </a>
              <a href="https://youtube.com" target="_blank" rel="noopener noreferrer" aria-label="YouTube" class="w-11 h-11 rounded-lg bg-navy-light hover:bg-gold text-gold hover:text-on-gold flex items-center justify-center transition-colors">
                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M21.58 7.19a2.75 2.75 0 0 0-1.94-1.94C17.93 4.8 12 4.8 12 4.8s-5.93 0-7.64.45a2.75 2.75 0 0 0-1.94 1.94A28.7 28.7 0 0 0 2 12a28.7 28.7 0 0 0 .42 4.81 2.75 2.75 0 0 0 1.94 1.94c1.71.45 7.64.45 7.64.45s5.93 0 7.64-.45a2.75 2.75 0 0 0 1.94-1.94A28.7 28.7 0 0 0 22 12a28.7 28.7 0 0 0-.42-4.81ZM10 15V9l5.2 3-5.2 3Z"></path></svg>
              </a>
              <a href="https://t.me" target="_blank" rel="noopener noreferrer" aria-label="Telegram" class="w-11 h-11 rounded-lg bg-navy-light hover:bg-gold text-gold hover:text-on-gold flex items-center justify-center transition-colors">
                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M21.4 4.6 3.5 11.5c-1.2.5-1.2 1.2-.2 1.5l4.6 1.4 10.6-6.7c.5-.3 1-.1.6.2l-8.6 7.8-.3 4.6c.5 0 .7-.2 1-.5l2.3-2.2 4.8 3.5c.9.5 1.5.2 1.7-.8l3.1-14.6c.3-1.2-.5-1.8-1.7-1.1Z"></path></svg>
              </a>
              <a href="https://x.com" target="_blank" rel="noopener noreferrer" aria-label="X" class="w-11 h-11 rounded-lg bg-navy-light hover:bg-gold text-gold hover:text-on-gold flex items-center justify-center transition-colors">
                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M18.24 3H21l-6.56 7.5L22 21h-5.95l-4.66-6.1L6.06 21H3.3l7.02-8.02L3 3h6.1l4.21 5.56L18.24 3Zm-1.04 16.2h1.65L8.27 4.7H6.5l10.7 14.5Z"></path></svg>
              </a>
            </div>
          </div>
        </div>
      </div>

      <div class="border-t border-on-navy/10">
        <div class="max-w-7xl mx-auto px-6 py-5 flex flex-wrap items-center justify-between gap-4">
          <div class="flex flex-wrap items-center gap-2 text-[11px] font-semibold">
            <span class="px-2.5 py-1 rounded bg-navy-light border border-on-navy/15 text-on-navy">UPI</span>
            <span class="px-2.5 py-1 rounded bg-navy-light border border-on-navy/15 text-on-navy">Visa</span>
            <span class="px-2.5 py-1 rounded bg-navy-light border border-on-navy/15 text-on-navy">Mastercard</span>
            <span class="px-2.5 py-1 rounded bg-navy-light border border-on-navy/15 text-on-navy">RuPay</span>
            <span class="px-2.5 py-1 rounded bg-navy-light border border-on-navy/15 text-on-navy">Netbanking</span>
            <span class="px-2.5 py-1 rounded bg-navy-light border border-on-navy/15 text-gold">COD Available</span>
          </div>
          <p class="text-xs text-on-navy/70">© 2026 RR Enterprises. All rights reserved.</p>
        </div>
      </div>
    </footer>

    <!-- Floating WhatsApp Button -->
    <a href="https://wa.me/919999999999?text=Hello%20RR%20Enterprises%2C%20I%20need%20help%20with%20categories." target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp" class="fixed bottom-6 right-6 z-40 inline-flex items-center gap-2 bg-whatsapp hover:bg-whatsapp/90 text-on-whatsapp font-semibold text-sm px-4 py-3 rounded-full shadow-lg transition-transform hover:scale-105">
      <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chat</span>
      <span>WhatsApp Help</span>
    </a>
  </div>

  <script data-stitch-original-script="32b10c6fad5b9ca8===../../images/hero_navy_banner.jpg|||fc02b984a9cf0b01===../../images/hero_army_banner.jpg|||5c1e45df502725d2===../../images/hero_merchant_banner.jpg|||abaf0e03c908c48b===../../images/cat_epaulettes.jpg|||c8c8faeba40e05e2===../../images/cat_indian_navy_cap.jpg|||de7b9bd5bc2c8827===../../images/cat_belts.jpg|||e1a8b8e0871a70fa===../../images/cat_badges.jpg|||dbb103b828e50392===../../images/cat_shoes_black.jpg|||9cca6dc7bcee6a46===../../images/prod_shoes_white.jpg|||e1a8b8e0871a70fa===../../images/cat_badges.jpg">
    (function () {
      // Database / Admin-Manageable Category Data Structure
      const CATEGORIES_DATA = {
        popular: [
          { name: 'Indian Navy Peak Caps', url: 'shop.php?cat=indian-navy-caps' },
          { name: 'Gold Bullion Epaulettes', url: 'shop.php?cat=epaulettes' },
          { name: 'Wool Berets', url: 'shop.php?cat=berets' },
          { name: 'Parade Belts', url: 'shop.php?cat=belts' },
          { name: 'Oxford Footwear', url: 'shop.php?cat=shoes' }
        ],
        services: [
          {
            slug: 'indian-navy',
            name: 'Indian Navy',
            description: 'Officer peak caps, gold bullion rank epaulettes, naval cap badges, and parade shoes.',
            count: 42,
            image: 'https://lh3.googleusercontent.com/aida/ALJJyrAMLcAMuFE6A7ScTJG5s8k6kx5LbctbYJ1kCmvl753LbTXh8hUbIhf9K5wh4SU4A7vqPby8qbGgpXVPd7lMH-YlrAIoIRX9kPOlCq3u-gFkYQ8mN-GXKyIAuB5S1ddGmEClGH6FppyVk2thN1f6FmQE21EDgOXoxCKe1EM5Xcz2P1Ap29sVfRVQTh6AcjZ-3FzQpybwJcj-pnfFH03pXnASJdW_u04_cc-cORKBFiKN_DL3VxZCY0ukKWas',
            url: 'category.php?slug=indian-navy'
          },
          {
            slug: 'indian-army',
            name: 'Indian Army',
            description: 'Pure wool berets, regimental crests, ceremonial Sam Browne belts, and field boots.',
            count: 38,
            image: 'https://lh3.googleusercontent.com/aida/ALJJyrAXQhAYTPw1HG5vQ8qfdV7JXzjXE90JY3smWZ8lMMeRCd73y28QQjlTcq1_WhHcUzjMEyh9z9aYjUvuYz9kyXsJhbKmo7l0RgBA6MV8kF-bc1lkb6EX-pWHp6k8stJE-EIQC-bUpOH_dMkQMD5VYZP-ToGmNbkcwyJ92pdleDcdmrPeF3R_Qv6cYlg869VM3w1RLoRrjCBcXN-o-XBTLOHgWFWVOvMLlOKDfrzLzKKqwrwW02K8jVAQSj51',
            url: 'category.php?slug=indian-army'
          },
          {
            slug: 'merchant-navy',
            name: 'Merchant Navy',
            description: 'Master Mariner caps, striped rank shoulder boards, white deck shoes, and tie pins.',
            count: 29,
            image: 'https://lh3.googleusercontent.com/aida/ALJJyrDJbysnMgJkOEtAaL6uBSA_QWQQ8O98ZawoONEjptWsrxgymP7S9Ul3RHKwLrlRatGRwTeAIExexlztXEb7vx0A358nBWjHI22v0293kaI8mNyG4VoVTgVFbxWeuN-7Rv_uKfqwkDovnjPohYmRH7nhGhM5Vo1UI27uAHuIrlL0paGnTIIwAczsu1Ey8dS6BUu3MrofSFsmo0btJDh2wwc70w5NW_yBdN6xKf2npO6tTfTROKI9CqJEHunrKPzXXw',
            url: 'category.php?slug=merchant-navy'
          }
        ],
        productTypes: [
          {
            slug: 'epaulettes',
            name: 'Epaulettes',
            count: 24,
            image: 'https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV',
            url: 'shop.php?cat=epaulettes',
            subcategories: [
              { name: 'Indian Navy', url: 'shop.php?cat=epaulettes&service=indian-navy' },
              { name: 'Merchant Navy', url: 'shop.php?cat=epaulettes&service=merchant-navy' },
              { name: 'Custom Rank', url: 'contact.php?type=custom-rank' }
            ]
          },
          {
            slug: 'caps-headwear',
            name: 'Caps & Headwear',
            count: 19,
            image: 'https://lh3.googleusercontent.com/aida/ALJJyrBaVurEUrccfKO2FGyyzG-kOqotxvs9SooCngNMa2cSHZ3jy6CS-DGPl4ABarDktY1fgQ35ObDcsdJNiCWIG_JHuEOR-UytrhO5xcmcIyhaYnlIcvjfqQEO-LvbAKrpNpGEzWeuJZiZsA7XbDfSsKlgDcRnj_VCyqs68fgQ1H3C493wv7_V1RnNu6Xn8NBY_hQ8KKSRFKji7MVmQMWPpV48NhJk7U7kDW6lUAsBbjB4-e-cW-tA0qMPkBN4GZI',
            url: 'shop.php?cat=caps-berets',
            subcategories: [
              { name: 'Officer Caps', url: 'shop.php?cat=officer-caps' },
              { name: 'Berets', url: 'shop.php?cat=berets' },
              { name: 'Merchant Navy Caps', url: 'shop.php?cat=merchant-navy-caps' }
            ]
          },
          {
            slug: 'belts',
            name: 'Belts',
            count: 15,
            image: 'https://lh3.googleusercontent.com/aida/ALJJyrDsluQrgRiFFJOLi5f2doui5h7CbyKm7yqQ643853dWYYiXide0BnpouieFDxCcKmft-DTcHZAiPTUOVaJmw_8oOKkAt3bDXgJfYwN1L4zTMVPaZRiHgm3Ejyd722I4IOvkgBWZPb273CxPhx5WNudNMEFz5lNPVqvMRwVklql5kxPNb4sV-5BthWmAuRM9uxveEbysfN3N5c_COqW5t-gUMShk4ihQirKUBASYeTfk1Cv_',
            url: 'shop.php?cat=belts',
            subcategories: [
              { name: 'Parade Belts', url: 'shop.php?cat=parade-belts' },
              { name: 'Anchor Buckle', url: 'shop.php?cat=anchor-belts' },
              { name: 'Webbing Belts', url: 'shop.php?cat=webbing-belts' }
            ]
          },
          {
            slug: 'badges-insignia',
            name: 'Badges & Insignia',
            count: 31,
            image: 'https://lh3.googleusercontent.com/aida/ALJJyrDFfyyPPSQpuzouwLg23ZdTO37Hyz4VPYu9ei0CbBtHtB09LAw_JxIQD0bnHZcmLPCFoTesU-N-Bf_yKaYvF6uWM39A7MFfzH2h-nsUCB0QQl9WxwdFxEMlolXaWV8UxGJVQK3jAZtezpCvCXPZqvqegNbuRQ71PZPgZRvPuBzQHX2wW1jnajSZShsXlNvcu3MGMexQ6y2GVatmhZPNQJsw-xAl1db15MF-lXhEKICUKl9XgHs',
            url: 'shop.php?cat=badges',
            subcategories: [
              { name: 'Rank Badges', url: 'shop.php?cat=rank-badges' },
              { name: 'Cap Badges', url: 'shop.php?cat=cap-badges' },
              { name: 'Insignia', url: 'shop.php?cat=insignia' }
            ]
          },
          {
            slug: 'shoes-footwear',
            name: 'Shoes & Footwear',
            count: 12,
            image: 'https://lh3.googleusercontent.com/aida/ALJJyrAz-O-UCmhiihkUrRzmLYB7gtYFpVb_SN2DUnE-tr6-rlJMoDtvKBdpfxNwL-DJ2cAWfumPRJ7UCrAR8kOVMvf8WXltORUclKWALeyElRoosQpE8Ocs1JR5uj0cRyNjat_z22FAzDU0C7Iiz2tudueXs-xdDvCZJFhcqsjWnSRvUPLMb43Bglt48jNTsj28F_-LcukkBZVLRs1G80_Svn6VGVu92Fyv-5lODpWu0l3-0JhBsdrSUHG4nHk',
            url: 'shop.php?cat=shoes',
            subcategories: [
              { name: 'Black Oxford', url: 'shop.php?cat=black-oxford' },
              { name: 'White Deck Shoes', url: 'shop.php?cat=white-deck' }
            ]
          },
          {
            slug: 'accessories',
            name: 'Accessories',
            count: 22,
            image: 'https://lh3.googleusercontent.com/aida/ALJJyrATUDeqvMI0ouHUiMUFLKGYDEmFmtSuNL1BObWz-2hL96llo4suHr_-i1weR7BezXu73nqilU6gfFmmxpIHNH8OWpliCjwsofcs2snAtp-TiVRnqUjMlEs_VBRS_Weu99Iq2uQsJvzhXVawAantwBSRRCN6AqSX_aaFRuFexV3IpOCpYYGIbE-DLYH2MagWapmnJwg9noA-OyiP4IQfkhBihxSLdNzxHpW6qxkZdq7HJVgp9Czzj2xQkKRO',
            url: 'shop.php?cat=accessories',
            subcategories: [
              { name: 'Tie Pins', url: 'shop.php?cat=tie-pins' },
              { name: 'Lanyards', url: 'shop.php?cat=lanyards' },
              { name: 'Gloves', url: 'shop.php?cat=gloves' }
            ]
          }
        ]
      };

      // Render Popular Categories
      const popSection = document.getElementById('popular-categories-section');
      const popList = document.getElementById('popular-categories-list');
      if (CATEGORIES_DATA.popular.length && popList) {
        popList.innerHTML = CATEGORIES_DATA.popular.map((p) => `
          <a href="${p.url}" class="inline-flex items-center px-3.5 py-2 min-h-[36px] rounded-full bg-surface-card border border-outline-variant hover:border-gold text-xs font-semibold text-navy transition-colors">${p.name}</a>
        `).join('');
      } else {
        popSection?.classList.add('hidden');
      }

      // Render & Filter Categories
      const serviceGrid = document.getElementById('service-grid');
      const typeGrid = document.getElementById('product-type-grid');
      const serviceSection = document.getElementById('service-section');
      const typeSection = document.getElementById('product-type-section');
      const noResults = document.getElementById('category-no-results');
      const filterInput = document.getElementById('category-filter-input');
      const clearBtn = document.getElementById('category-filter-clear');
      const resetBtn = document.getElementById('reset-filter-btn');

      function renderCategories(query = '') {
        const q = query.trim().toLowerCase();

        const filteredServices = CATEGORIES_DATA.services.filter((s) =>
          !q || s.name.toLowerCase().includes(q) || s.description.toLowerCase().includes(q)
        );

        const filteredTypes = CATEGORIES_DATA.productTypes.filter((t) =>
          !q ||
          t.name.toLowerCase().includes(q) ||
          t.subcategories.some((sub) => sub.name.toLowerCase().includes(q))
        );

        if (serviceGrid) {
          serviceGrid.innerHTML = filteredServices.map((s) => `
            <article class="group bg-surface-card border border-outline-variant hover:border-gold rounded-xl overflow-hidden flex flex-col shadow-sm hover:shadow-md transition-all">
              <div class="relative h-44 bg-navy overflow-hidden">
                <img src="${s.image}" alt="${s.name}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-slide-transition">
                <span class="absolute top-3 right-3 bg-navy/90 text-gold-soft text-[11px] font-bold px-2.5 py-1 rounded-full border border-gold/40">${s.count} Products</span>
              </div>
              <div class="p-5 flex flex-col flex-1 gap-2">
                <h3 class="font-headline text-lg font-bold text-navy">${s.name}</h3>
                <p class="text-sm text-on-surface-variant leading-relaxed">${s.description}</p>
                <div class="mt-auto pt-3">
                  <a href="${s.url}" class="inline-flex items-center justify-center gap-1.5 w-full min-h-[44px] px-4 py-2.5 rounded-lg bg-gold hover:bg-gold/90 text-on-gold font-semibold text-sm transition-colors">
                    <span>Explore Collection</span>
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                  </a>
                </div>
              </div>
            </article>
          `).join('');
        }

        if (typeGrid) {
          typeGrid.innerHTML = filteredTypes.map((t) => `
            <article class="bg-surface-card border border-outline-variant hover:border-gold rounded-xl p-4 flex flex-col gap-3 shadow-sm transition-all">
              <a href="${t.url}" class="flex flex-col gap-2.5 group">
                <div class="aspect-square w-full bg-surface rounded-lg overflow-hidden border border-outline-variant flex items-center justify-center">
                  <img src="${t.image}" alt="${t.name}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-slide-transition">
                </div>
                <div class="flex items-start justify-between gap-1">
                  <div>
                    <h3 class="font-headline text-sm font-bold text-navy group-hover:text-gold-dark leading-snug">${t.name}</h3>
                    <p class="text-xs text-on-surface-variant mt-0.5">${t.count} Products</p>
                  </div>
                  <span class="material-symbols-outlined text-navy text-[18px] shrink-0 mt-0.5" aria-hidden="true">arrow_forward</span>
                </div>
              </a>
              <div class="pt-2 border-t border-outline-variant flex flex-wrap gap-1.5 mt-auto">
                ${t.subcategories.map((sub) => `
                  <a href="${sub.url}" class="px-2 py-1 rounded bg-surface hover:bg-gold-soft text-[11px] font-medium text-navy transition-colors">${sub.name}</a>
                `).join('')}
              </div>
            </article>
          `).join('');
        }

        serviceSection?.classList.toggle('hidden', filteredServices.length === 0);
        typeSection?.classList.toggle('hidden', filteredTypes.length === 0);
        noResults?.classList.toggle('hidden', filteredServices.length > 0 || filteredTypes.length > 0);
        clearBtn?.classList.toggle('hidden', !q);
      }

      filterInput?.addEventListener('input', () => renderCategories(filterInput.value));
      clearBtn?.addEventListener('click', () => {
        if (filterInput) filterInput.value = '';
        renderCategories('');
        filterInput?.focus();
      });
      resetBtn?.addEventListener('click', () => {
        if (filterInput) filterInput.value = '';
        renderCategories('');
      });

      renderCategories();

      // Header Search Autocomplete
      const searchInput = document.getElementById('desktop-search-input');
      const searchSuggestions = document.getElementById('desktop-search-suggestions');
      const searchItems = [
        { title: 'Indian Navy Peak Cap', url: 'product.php?slug=indian-navy-peak-cap' },
        { title: 'Commander Gold Epaulettes', url: 'product.php?slug=commander-gold-epaulettes' },
        { title: 'Merchant Navy Officer Cap', url: 'product.php?slug=merchant-navy-officer-cap' },
        { title: 'Indian Army Wool Beret', url: 'product.php?slug=indian-army-wool-beret' }
      ];

      searchInput?.addEventListener('input', () => {
        const q = searchInput.value.trim().toLowerCase();
        if (!searchSuggestions) return;
        if (!q) {
          searchSuggestions.classList.add('hidden');
          searchInput.setAttribute('aria-expanded', 'false');
          return;
        }
        const matches = searchItems.filter((item) => item.title.toLowerCase().includes(q));
        searchSuggestions.innerHTML = matches.length
          ? matches.map((m) => `<li><a href="${m.url}" class="block px-4 py-2 text-sm text-navy hover:bg-surface">${m.title}</a></li>`).join('')
          : '<li class="px-4 py-2 text-xs text-on-surface-variant">No matching products found.</li>';
        searchSuggestions.classList.remove('hidden');
        searchInput.setAttribute('aria-expanded', 'true');
      });

      // Recently Viewed (localStorage with try/catch)
      try {
        const recent = JSON.parse(localStorage.getItem('rr_recently_viewed') || '[]');
        if (Array.isArray(recent) && recent.length > 0) {
          const section = document.getElementById('recently-viewed-section');
          const grid = document.getElementById('recently-viewed-grid');
          section?.classList.remove('hidden');
          if (grid) {
            grid.innerHTML = recent.slice(0, 6).map((item) => `
              <a href="${item.url || 'shop.php'}" class="bg-surface-card border border-outline-variant hover:border-gold rounded-xl overflow-hidden flex flex-col shadow-sm transition-all">
                <img src="${item.img || item.image || 'https://lh3.googleusercontent.com/aida/ALJJyrDFfyyPPSQpuzouwLg23ZdTO37Hyz4VPYu9ei0CbBtHtB09LAw_JxIQD0bnHZcmLPCFoTesU-N-Bf_yKaYvF6uWM39A7MFfzH2h-nsUCB0QQl9WxwdFxEMlolXaWV8UxGJVQK3jAZtezpCvCXPZqvqegNbuRQ71PZPgZRvPuBzQHX2wW1jnajSZShsXlNvcu3MGMexQ6y2GVatmhZPNQJsw-xAl1db15MF-lXhEKICUKl9XgHs'}" alt="${item.name || item.title || 'Product'}" class="w-full aspect-square object-cover bg-surface">
                <div class="p-3 flex flex-col gap-1">
                  <h3 class="font-headline text-xs font-semibold text-navy line-clamp-2">${item.name || item.title || ''}</h3>
                  <p class="text-sm font-bold text-navy">₹${item.price || ''}</p>
                </div>
              </a>
            `).join('');
          }
        }
      } catch (_) {}

      // Newsletter Feedback
      document.getElementById('desktop-newsletter-form')?.addEventListener('submit', (e) => {
        e.preventDefault();
        const btn = e.currentTarget.querySelector('button[type="submit"]');
        if (btn) {
          btn.textContent = 'Subscribed!';
          setTimeout(() => { btn.textContent = 'Subscribe'; }, 2000);
        }
        e.currentTarget.reset();
      });
    })();
  </script>


</body></html>