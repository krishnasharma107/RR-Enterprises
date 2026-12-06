<?php $pageTitle = 'Epaulettes — RR Enterprises'; ?>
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

      <!-- Menu Bar with Mega-Menu Dropdowns ("Epaulettes & Badges" highlighted as active) -->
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

    <main class="flex-1 flex flex-col gap-8 pb-16">
      <!-- 1. Compact Navy Banner with Breadcrumb -->
      <section aria-label="Category Banner" class="bg-navy text-on-navy border-b border-gold/30 py-6 px-6">
        <div class="max-w-7xl mx-auto flex flex-col gap-1.5">
          <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs text-on-navy/80">
            <a href="index.php" class="hover:text-gold transition-colors">Home</a>
            <span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span>
            <a href="categories.php" class="hover:text-gold transition-colors">Categories</a>
            <span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span>
            <span class="text-gold-soft font-semibold" aria-current="page">Epaulettes</span>
          </nav>
          <h1 class="font-headline text-3xl font-bold text-on-navy leading-tight">Epaulettes</h1>
          <p class="font-body text-sm text-on-navy/85">Explore premium rank epaulettes for Indian Navy and Merchant Navy uniforms.</p>
        </div>
      </section>

      <!-- 2. Horizontal Scrollable Category Tabs -->
      <section aria-label="Epaulette Subcategories" class="max-w-7xl mx-auto w-full px-6 -mt-3">
        <div class="flex items-center gap-2.5 overflow-x-auto pb-1" role="tablist" aria-label="Epaulette types">
          <button type="button" data-tab="all" role="tab" aria-selected="true" class="cat-tab px-4 py-2.5 min-h-[44px] rounded-full bg-gold text-on-gold font-title text-xs font-bold shrink-0 transition-colors">All Epaulettes</button>
          <button type="button" data-tab="Indian Navy" role="tab" aria-selected="false" class="cat-tab px-4 py-2.5 min-h-[44px] rounded-full bg-surface-card border border-outline-variant text-navy hover:border-gold font-title text-xs font-semibold shrink-0 transition-colors">Indian Navy</button>
          <button type="button" data-tab="Merchant Navy" role="tab" aria-selected="false" class="cat-tab px-4 py-2.5 min-h-[44px] rounded-full bg-surface-card border border-outline-variant text-navy hover:border-gold font-title text-xs font-semibold shrink-0 transition-colors">Merchant Navy</button>
          <button type="button" id="custom-rank-tab" role="tab" aria-selected="false" class="px-4 py-2.5 min-h-[44px] rounded-full bg-navy text-gold border border-gold/50 hover:bg-navy-light font-title text-xs font-semibold shrink-0 inline-flex items-center gap-1.5 transition-colors">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">military_tech</span>
            <span>Custom Rank</span>
          </button>
        </div>
      </section>

      <!-- 3 & 4. Sidebar Filters + 4-Column Product Grid -->
      <section aria-label="Products and Filters" class="max-w-7xl mx-auto w-full px-6 grid grid-cols-12 gap-6 items-start">
        <!-- Left Sidebar Filters -->
        <aside aria-label="Filter Products" class="col-span-3 bg-surface-card border border-outline-variant rounded-xl p-5 flex flex-col gap-5 shadow-sm">
          <div class="flex items-center justify-between border-b border-outline-variant pb-3">
            <h2 class="font-headline text-base font-bold text-navy">Filters</h2>
            <button id="desktop-clear-filters" type="button" class="text-xs font-semibold text-gold-dark hover:underline">Clear All</button>
          </div>

          <!-- Service -->
          <div class="flex flex-col gap-2">
            <h3 class="font-title text-xs font-bold uppercase tracking-wider text-navy">Service</h3>
            <label class="flex items-center gap-2 text-sm text-navy cursor-pointer">
              <input type="checkbox" class="filter-cb rounded border-outline-variant text-navy focus:ring-gold" data-filter="service" value="Indian Navy">
              <span>Indian Navy</span>
            </label>
            <label class="flex items-center gap-2 text-sm text-navy cursor-pointer">
              <input type="checkbox" class="filter-cb rounded border-outline-variant text-navy focus:ring-gold" data-filter="service" value="Merchant Navy">
              <span>Merchant Navy</span>
            </label>
          </div>

          <!-- Price Range -->
          <div class="flex flex-col gap-2 border-t border-outline-variant pt-4">
            <h3 class="font-title text-xs font-bold uppercase tracking-wider text-navy">Price Range</h3>
            <label class="flex items-center gap-2 text-sm text-navy cursor-pointer">
              <input type="checkbox" class="filter-cb rounded border-outline-variant text-navy focus:ring-gold" data-filter="price" value="under-700">
              <span>Under ₹700</span>
            </label>
            <label class="flex items-center gap-2 text-sm text-navy cursor-pointer">
              <input type="checkbox" class="filter-cb rounded border-outline-variant text-navy focus:ring-gold" data-filter="price" value="700-1000">
              <span>₹700 – ₹1,000</span>
            </label>
            <label class="flex items-center gap-2 text-sm text-navy cursor-pointer">
              <input type="checkbox" class="filter-cb rounded border-outline-variant text-navy focus:ring-gold" data-filter="price" value="above-1000">
              <span>Above ₹1,000</span>
            </label>
          </div>

          <!-- Rank -->
          <div class="flex flex-col gap-2 border-t border-outline-variant pt-4">
            <h3 class="font-title text-xs font-bold uppercase tracking-wider text-navy">Rank</h3>
            <label class="flex items-center gap-2 text-sm text-navy cursor-pointer">
              <input type="checkbox" class="filter-cb rounded border-outline-variant text-navy focus:ring-gold" data-filter="rank" value="Sub-Lieutenant">
              <span>Sub-Lieutenant</span>
            </label>
            <label class="flex items-center gap-2 text-sm text-navy cursor-pointer">
              <input type="checkbox" class="filter-cb rounded border-outline-variant text-navy focus:ring-gold" data-filter="rank" value="Lieutenant">
              <span>Lieutenant</span>
            </label>
            <label class="flex items-center gap-2 text-sm text-navy cursor-pointer">
              <input type="checkbox" class="filter-cb rounded border-outline-variant text-navy focus:ring-gold" data-filter="rank" value="Commander">
              <span>Commander</span>
            </label>
            <label class="flex items-center gap-2 text-sm text-navy cursor-pointer">
              <input type="checkbox" class="filter-cb rounded border-outline-variant text-navy focus:ring-gold" data-filter="rank" value="2nd Officer">
              <span>2nd Officer</span>
            </label>
            <label class="flex items-center gap-2 text-sm text-navy cursor-pointer">
              <input type="checkbox" class="filter-cb rounded border-outline-variant text-navy focus:ring-gold" data-filter="rank" value="Captain">
              <span>Captain / Master</span>
            </label>
          </div>

          <!-- Colour -->
          <div class="flex flex-col gap-2 border-t border-outline-variant pt-4">
            <h3 class="font-title text-xs font-bold uppercase tracking-wider text-navy">Colour</h3>
            <label class="flex items-center gap-2 text-sm text-navy cursor-pointer">
              <input type="checkbox" class="filter-cb rounded border-outline-variant text-navy focus:ring-gold" data-filter="colour" value="Navy &amp; Gold">
              <span>Navy &amp; Gold</span>
            </label>
            <label class="flex items-center gap-2 text-sm text-navy cursor-pointer">
              <input type="checkbox" class="filter-cb rounded border-outline-variant text-navy focus:ring-gold" data-filter="colour" value="Black &amp; Gold">
              <span>Black &amp; Gold</span>
            </label>
          </div>

          <!-- Size -->
          <div class="flex flex-col gap-2 border-t border-outline-variant pt-4">
            <h3 class="font-title text-xs font-bold uppercase tracking-wider text-navy">Size</h3>
            <label class="flex items-center gap-2 text-sm text-navy cursor-pointer">
              <input type="checkbox" class="filter-cb rounded border-outline-variant text-navy focus:ring-gold" data-filter="size" value="Standard">
              <span>Standard (12.5 cm)</span>
            </label>
            <label class="flex items-center gap-2 text-sm text-navy cursor-pointer">
              <input type="checkbox" class="filter-cb rounded border-outline-variant text-navy focus:ring-gold" data-filter="size" value="Short">
              <span>Short (10.5 cm)</span>
            </label>
          </div>

          <!-- Backing Type -->
          <div class="flex flex-col gap-2 border-t border-outline-variant pt-4">
            <h3 class="font-title text-xs font-bold uppercase tracking-wider text-navy">Backing Type</h3>
            <label class="flex items-center gap-2 text-sm text-navy cursor-pointer">
              <input type="checkbox" class="filter-cb rounded border-outline-variant text-navy focus:ring-gold" data-filter="backing" value="Slip-On Loop">
              <span>Slip-On Loop</span>
            </label>
            <label class="flex items-center gap-2 text-sm text-navy cursor-pointer">
              <input type="checkbox" class="filter-cb rounded border-outline-variant text-navy focus:ring-gold" data-filter="backing" value="Velcro">
              <span>Velcro</span>
            </label>
            <label class="flex items-center gap-2 text-sm text-navy cursor-pointer">
              <input type="checkbox" class="filter-cb rounded border-outline-variant text-navy focus:ring-gold" data-filter="backing" value="Button-Down">
              <span>Button-Down</span>
            </label>
          </div>

          <!-- Availability & Rating -->
          <div class="flex flex-col gap-2 border-t border-outline-variant pt-4">
            <h3 class="font-title text-xs font-bold uppercase tracking-wider text-navy">Availability &amp; Rating</h3>
            <label class="flex items-center gap-2 text-sm text-navy cursor-pointer">
              <input type="checkbox" class="filter-cb rounded border-outline-variant text-navy focus:ring-gold" data-filter="stock" value="in-stock">
              <span>In Stock Only</span>
            </label>
            <label class="flex items-center gap-2 text-sm text-navy cursor-pointer">
              <input type="checkbox" class="filter-cb rounded border-outline-variant text-navy focus:ring-gold" data-filter="rating" value="4.5">
              <span>4.5★ &amp; Above</span>
            </label>
          </div>
        </aside>

        <!-- Right Main Content: Sort + Active Chips + 4-Col Grid -->
        <div class="col-span-9 flex flex-col gap-5">
          <!-- Sort & Count Bar -->
          <div class="bg-surface-card border border-outline-variant rounded-xl px-4 py-3 flex flex-wrap items-center justify-between gap-4 shadow-sm">
            <p id="desktop-result-count" class="text-sm font-semibold text-navy">Showing 8 of 10 products</p>
            <div class="flex items-center gap-2">
              <label for="desktop-sort-select" class="text-xs font-semibold text-on-surface-variant">Sort by:</label>
              <select id="desktop-sort-select" class="text-sm font-medium text-navy bg-surface border border-outline-variant rounded-lg py-1.5 pl-3 pr-8 focus:border-navy focus:ring-gold">
                <option value="recommended">Recommended</option>
                <option value="bestsellers">Best Sellers</option>
                <option value="newest">New Arrivals</option>
                <option value="price-asc">Price: Low to High</option>
                <option value="price-desc">Price: High to Low</option>
                <option value="top-rated">Top Rated</option>
              </select>
            </div>
          </div>

          <!-- Active Filter Chips -->
          <div id="desktop-active-chips" class="hidden flex flex-wrap items-center gap-2"></div>

          <!-- Loading Skeleton Cards (Hidden by default) -->
          <div id="grid-skeleton" class="hidden grid grid-cols-4 gap-4" aria-label="Loading products">
            <div class="h-72 rounded-xl bg-outline-variant/60 animate-pulse"></div>
            <div class="h-72 rounded-xl bg-outline-variant/60 animate-pulse"></div>
            <div class="h-72 rounded-xl bg-outline-variant/60 animate-pulse"></div>
            <div class="h-72 rounded-xl bg-outline-variant/60 animate-pulse"></div>
          </div>

          <!-- Error State (Hidden by default) -->
          <div id="grid-error" class="hidden bg-surface-card border border-error/40 rounded-xl p-8 text-center flex flex-col items-center gap-3">
            <span class="material-symbols-outlined text-error text-[32px]" aria-hidden="true">error_outline</span>
            <h2 class="font-headline text-lg font-bold text-navy">Unable to load products</h2>
            <p class="text-sm text-on-surface-variant">Please check your connection and try again.</p>
            <button id="grid-retry-btn" type="button" class="px-5 py-2.5 min-h-[44px] rounded-lg bg-navy text-on-navy text-sm font-semibold">Retry</button>
          </div>

          <!-- No Results State (Hidden by default) -->
          <div id="grid-no-results" class="hidden bg-surface-card border border-outline-variant rounded-xl p-10 text-center flex flex-col items-center gap-3">
            <span class="material-symbols-outlined text-on-surface-variant text-[36px]" aria-hidden="true">search_off</span>
            <h2 class="font-headline text-lg font-bold text-navy">No matching epaulettes found</h2>
            <p class="text-sm text-on-surface-variant">Try removing some filters to see more rank epaulettes.</p>
            <button id="grid-clear-btn" type="button" class="px-5 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold text-sm font-bold">Clear Filters</button>
          </div>

          <!-- 4-Column Product Grid -->
          <div id="desktop-product-grid" class="grid grid-cols-4 gap-4 items-stretch"></div>

          <!-- 8. Pagination / Load More -->
          <div id="desktop-pagination" class="flex flex-col items-center gap-2 pt-2">
            <button id="desktop-load-more" type="button" class="px-6 py-3 min-h-[44px] rounded-lg bg-navy hover:bg-navy-light text-on-navy font-title text-sm font-semibold transition-colors">Load More Epaulettes</button>
            <p id="desktop-pagination-info" class="text-xs text-on-surface-variant"></p>
          </div>
        </div>
      </section>

      <!-- 6. Popular in This Category -->
      <section aria-label="Popular in This Category" class="max-w-7xl mx-auto w-full px-6">
        <div class="flex items-end justify-between mb-4">
          <h2 class="font-headline text-xl font-bold text-navy">Popular in This Category</h2>
        </div>
        <div id="popular-category-grid" class="grid grid-cols-4 gap-4"></div>
      </section>

      <!-- 6. Related Categories -->
      <section aria-label="Related Categories" class="max-w-7xl mx-auto w-full px-6">
        <div class="flex items-end justify-between mb-4">
          <h2 class="font-headline text-xl font-bold text-navy">Related Categories</h2>
          <a href="categories.php" class="text-sm font-semibold text-navy hover:text-gold-dark">All Categories →</a>
        </div>
        <div class="grid grid-cols-5 gap-4">
          <a href="category.php?slug=badges" class="bg-surface-card border border-outline-variant hover:border-gold rounded-xl p-3 flex items-center gap-3 shadow-sm transition-all">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrDFfyyPPSQpuzouwLg23ZdTO37Hyz4VPYu9ei0CbBtHtB09LAw_JxIQD0bnHZcmLPCFoTesU-N-Bf_yKaYvF6uWM39A7MFfzH2h-nsUCB0QQl9WxwdFxEMlolXaWV8UxGJVQK3jAZtezpCvCXPZqvqegNbuRQ71PZPgZRvPuBzQHX2wW1jnajSZShsXlNvcu3MGMexQ6y2GVatmhZPNQJsw-xAl1db15MF-lXhEKICUKl9XgHs" alt="Rank Badges" class="w-14 h-14 rounded-lg object-cover shrink-0">
            <span class="font-headline text-xs font-bold text-navy">Rank Badges</span>
          </a>
          <a href="category.php?slug=indian-navy-caps" class="bg-surface-card border border-outline-variant hover:border-gold rounded-xl p-3 flex items-center gap-3 shadow-sm transition-all">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrBaVurEUrccfKO2FGyyzG-kOqotxvs9SooCngNMa2cSHZ3jy6CS-DGPl4ABarDktY1fgQ35ObDcsdJNiCWIG_JHuEOR-UytrhO5xcmcIyhaYnlIcvjfqQEO-LvbAKrpNpGEzWeuJZiZsA7XbDfSsKlgDcRnj_VCyqs68fgQ1H3C493wv7_V1RnNu6Xn8NBY_hQ8KKSRFKji7MVmQMWPpV48NhJk7U7kDW6lUAsBbjB4-e-cW-tA0qMPkBN4GZI" alt="Indian Navy Caps" class="w-14 h-14 rounded-lg object-cover shrink-0">
            <span class="font-headline text-xs font-bold text-navy">Indian Navy Caps</span>
          </a>
          <a href="category.php?slug=merchant-navy-caps" class="bg-surface-card border border-outline-variant hover:border-gold rounded-xl p-3 flex items-center gap-3 shadow-sm transition-all">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrAaMy28-7IVNhfgn5jgXrUpeNYX2zog7PNvKt6Rl_QY-m5M3Of1afEVOGAto6QqG6f7aX4wy2xua8o346ICLf-W94xNsfnij2FOiYYVVFvlHjC65ak6JqAzXN7h6h9hqckN9lVXotE3ZMz4qFhxnn4huP04fMzOGw2p4ctCtMV-dotR7cD8sggHRHl8-oWZ68ckqXuqxNZ_JqJF_rlJihL6Wun4OfcgCsU-rF_PuLz9c5k89bN_Bz56ap32YD0JJQ" alt="Merchant Navy Caps" class="w-14 h-14 rounded-lg object-cover shrink-0">
            <span class="font-headline text-xs font-bold text-navy">Merchant Navy Caps</span>
          </a>
          <a href="category.php?slug=belts" class="bg-surface-card border border-outline-variant hover:border-gold rounded-xl p-3 flex items-center gap-3 shadow-sm transition-all">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrDsluQrgRiFFJOLi5f2doui5h7CbyKm7yqQ643853dWYYiXide0BnpouieFDxCcKmft-DTcHZAiPTUOVaJmw_8oOKkAt3bDXgJfYwN1L4zTMVPaZRiHgm3Ejyd722I4IOvkgBWZPb273CxPhx5WNudNMEFz5lNPVqvMRwVklql5kxPNb4sV-5BthWmAuRM9uxveEbysfN3N5c_COqW5t-gUMShk4ihQirKUBASYeTfk1Cv_" alt="Parade Belts" class="w-14 h-14 rounded-lg object-cover shrink-0">
            <span class="font-headline text-xs font-bold text-navy">Parade Belts</span>
          </a>
          <a href="category.php?slug=shoes" class="bg-surface-card border border-outline-variant hover:border-gold rounded-xl p-3 flex items-center gap-3 shadow-sm transition-all">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrAz-O-UCmhiihkUrRzmLYB7gtYFpVb_SN2DUnE-tr6-rlJMoDtvKBdpfxNwL-DJ2cAWfumPRJ7UCrAR8kOVMvf8WXltORUclKWALeyElRoosQpE8Ocs1JR5uj0cRyNjat_z22FAzDU0C7Iiz2tudueXs-xdDvCZJFhcqsjWnSRvUPLMb43Bglt48jNTsj28F_-LcukkBZVLRs1G80_Svn6VGVu92Fyv-5lODpWu0l3-0JhBsdrSUHG4nHk" alt="Parade Footwear" class="w-14 h-14 rounded-lg object-cover shrink-0">
            <span class="font-headline text-xs font-bold text-navy">Parade Footwear</span>
          </a>
        </div>
      </section>

      <!-- 6. Recently Viewed (Hidden if empty) -->
      <section id="recently-viewed-section" aria-label="Recently Viewed Products" class="hidden max-w-7xl mx-auto w-full px-6">
        <h2 class="font-headline text-xl font-bold text-navy mb-4">Recently Viewed</h2>
        <div id="recently-viewed-grid" class="grid grid-cols-6 gap-4"></div>
      </section>

      <!-- 7. Can't Find Your Rank? Navy Banner -->
      <section aria-label="Custom Rank Enquiry" class="max-w-7xl mx-auto w-full px-6">
        <div class="bg-navy text-on-navy rounded-2xl p-8 flex flex-wrap items-center justify-between gap-6 border border-gold/30 shadow-sm">
          <div class="max-w-2xl flex flex-col gap-1.5">
            <span class="text-xs font-semibold uppercase tracking-widest text-gold">Bespoke Bullion &amp; Stripe Work</span>
            <h2 class="font-headline text-2xl font-bold text-on-navy leading-tight">Can&#39;t Find Your Rank?</h2>
            <p class="text-sm text-on-navy/85 leading-relaxed">Request custom rank epaulettes, company crests, or academy shoulder boards crafted to your exact specification.</p>
          </div>
          <div class="flex items-center gap-3 shrink-0">
            <button id="banner-custom-rank-btn" type="button" class="px-6 py-3 min-h-[44px] rounded-lg bg-gold hover:bg-gold/90 text-on-gold font-bold text-sm transition-colors">Request Custom Rank</button>
            <a href="https://wa.me/919999999999?text=Hello%20RR%20Enterprises%2C%20I%20need%20custom%20rank%20epaulettes." target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-5 py-3 min-h-[44px] rounded-lg bg-whatsapp hover:bg-whatsapp/90 text-on-whatsapp font-semibold text-sm transition-colors">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chat</span>
              <span>WhatsApp Enquiry</span>
            </a>
          </div>
        </div>
      </section>
    </main>

    <!-- Dark Navy Footer -->
    <?php include __DIR__ . '/includes/storefront/footer-desktop-3.php'; ?>


    <!-- Floating WhatsApp Button -->
    <a href="https://wa.me/919999999999?text=Hello%20RR%20Enterprises%2C%20epaulettes%20enquiry." target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp" class="fixed bottom-6 right-6 z-40 inline-flex items-center gap-2 bg-whatsapp hover:bg-whatsapp/90 text-on-whatsapp font-semibold text-sm px-4 py-3 rounded-full shadow-lg transition-transform hover:scale-105">
      <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chat</span>
      <span>WhatsApp Help</span>
    </a>
  </div>

  <!-- Notify Me Modal -->
  <div id="notify-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-navy/60" role="dialog" aria-modal="true" aria-labelledby="notify-title">
    <div class="bg-surface-card rounded-2xl max-w-md w-full p-6 flex flex-col gap-4 shadow-xl">
      <div class="flex items-center justify-between">
        <h2 id="notify-title" class="font-headline text-lg font-bold text-navy">Restock Alert</h2>
        <button id="notify-close" type="button" aria-label="Close" class="w-10 h-10 rounded-full hover:bg-surface flex items-center justify-center text-navy">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
        </button>
      </div>
      <p id="notify-product-name" class="text-sm text-on-surface-variant">Get notified by email as soon as this item is back in stock.</p>
      <form id="notify-form" class="flex flex-col gap-3">
        <input id="notify-email" type="email" required placeholder="Enter your email address" class="rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm text-navy focus:border-navy focus:ring-gold">
        <button type="submit" class="w-full py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold font-bold text-sm">Notify Me</button>
      </form>
    </div>
  </div>

  <!-- Custom Rank Modal -->
  <div id="custom-rank-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-navy/60" role="dialog" aria-modal="true" aria-labelledby="custom-rank-title">
    <div class="bg-surface-card rounded-2xl max-w-md w-full p-6 flex flex-col gap-4 shadow-xl">
      <div class="flex items-center justify-between">
        <h2 id="custom-rank-title" class="font-headline text-lg font-bold text-navy">Request Custom Rank Epaulettes</h2>
        <button id="custom-rank-close" type="button" aria-label="Close" class="w-10 h-10 rounded-full hover:bg-surface flex items-center justify-center text-navy">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
        </button>
      </div>
      <form id="custom-rank-form" class="flex flex-col gap-3">
        <input type="text" required placeholder="Your Name / Rank" class="rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm text-navy focus:border-navy focus:ring-gold">
        <input type="tel" required placeholder="WhatsApp / Phone Number" class="rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm text-navy focus:border-navy focus:ring-gold">
        <textarea rows="3" required placeholder="Specify Service, Stripe/Star details, and Quantity" class="rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm text-navy focus:border-navy focus:ring-gold"></textarea>
        <button type="submit" class="w-full py-2.5 min-h-[44px] rounded-lg bg-navy text-on-navy font-bold text-sm">Submit Request</button>
      </form>
    </div>
  </div>

  <script data-stitch-original-script="abaf0e03c908c48b===../../images/cat_epaulettes.jpg|||abaf0e03c908c48b===../../images/cat_epaulettes.jpg|||abaf0e03c908c48b===../../images/cat_epaulettes.jpg|||abaf0e03c908c48b===../../images/cat_epaulettes.jpg|||abaf0e03c908c48b===../../images/cat_epaulettes.jpg|||abaf0e03c908c48b===../../images/cat_epaulettes.jpg|||abaf0e03c908c48b===../../images/cat_epaulettes.jpg|||abaf0e03c908c48b===../../images/cat_epaulettes.jpg|||abaf0e03c908c48b===../../images/cat_epaulettes.jpg|||abaf0e03c908c48b===../../images/cat_epaulettes.jpg|||abaf0e03c908c48b===../../images/cat_epaulettes.jpg">
    (function () {
      // Dynamic Database-Ready Product Dataset for Epaulettes
      const PRODUCTS = [
        { id: 'ep-1', title: 'Commander Gold Bullion Epaulettes', service: 'Indian Navy', rank: 'Commander', colour: 'Navy & Gold', swatches: ['#0B1F3A', '#C9A227'], size: 'Standard', backing: 'Slip-On Loop', price: 899, mrp: 1099, unit: '1 Pair', rating: 4.9, reviews: 64, stock: true, bestseller: true, newest: false, image: 'https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV', url: 'product.php?slug=commander-gold-epaulettes' },
        { id: 'ep-2', title: '2nd Officer Gold Stripe Epaulettes', service: 'Merchant Navy', rank: '2nd Officer', colour: 'Black & Gold', swatches: ['#111827', '#C9A227'], size: 'Standard', backing: 'Slip-On Loop', price: 799, mrp: 999, unit: '1 Pair', rating: 4.8, reviews: 52, stock: true, bestseller: true, newest: true, image: 'https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV', url: 'product.php?slug=second-officer-epaulettes' },
        { id: 'ep-3', title: 'Lieutenant Ceremonial Epaulettes', service: 'Indian Navy', rank: 'Lieutenant', colour: 'Navy & Gold', swatches: ['#0B1F3A', '#C9A227'], size: 'Standard', backing: 'Button-Down', price: 749, mrp: 899, unit: '1 Pair', rating: 4.8, reviews: 41, stock: true, bestseller: false, newest: true, image: 'https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV', url: 'product.php?slug=lieutenant-ceremonial-epaulettes' },
        { id: 'ep-4', title: 'Sub-Lieutenant Everyday Epaulettes', service: 'Indian Navy', rank: 'Sub-Lieutenant', colour: 'Navy & Gold', swatches: ['#0B1F3A', '#C9A227'], size: 'Short', backing: 'Velcro', price: 599, mrp: 749, unit: '1 Pair', rating: 4.7, reviews: 33, stock: true, bestseller: false, newest: false, image: 'https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV', url: 'product.php?slug=sub-lieutenant-epaulettes' },
        { id: 'ep-5', title: 'Chief Officer 3-Stripe Epaulettes', service: 'Merchant Navy', rank: 'Captain', colour: 'Black & Gold', swatches: ['#111827', '#C9A227'], size: 'Standard', backing: 'Slip-On Loop', price: 849, mrp: 1049, unit: '1 Pair', rating: 4.9, reviews: 47, stock: true, bestseller: true, newest: false, image: 'https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV', url: 'product.php?slug=chief-officer-epaulettes' },
        { id: 'ep-6', title: '3rd Officer 1-Stripe Epaulettes', service: 'Merchant Navy', rank: '2nd Officer', colour: 'Black & Gold', swatches: ['#111827', '#C9A227'], size: 'Short', backing: 'Slip-On Loop', price: 549, mrp: 699, unit: '1 Pair', rating: 4.6, reviews: 28, stock: true, bestseller: false, newest: true, image: 'https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV', url: 'product.php?slug=third-officer-epaulettes' },
        { id: 'ep-7', title: 'Lt. Commander Hard-Board Epaulettes', service: 'Indian Navy', rank: 'Commander', colour: 'Navy & Gold', swatches: ['#0B1F3A', '#C9A227'], size: 'Standard', backing: 'Button-Down', price: 1099, mrp: 1299, unit: '1 Pair', rating: 4.9, reviews: 39, stock: true, bestseller: true, newest: false, image: 'https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV', url: 'product.php?slug=lt-commander-hard-board' },
        { id: 'ep-8', title: 'Captain 4-Stripe Gold Epaulettes', service: 'Merchant Navy', rank: 'Captain', colour: 'Black & Gold', swatches: ['#111827', '#C9A227'], size: 'Standard', backing: 'Slip-On Loop', price: 1199, mrp: 1499, unit: '1 Pair', rating: 4.9, reviews: 55, stock: false, bestseller: true, newest: false, image: 'https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV', url: 'product.php?slug=captain-4-stripe-epaulettes' },
        { id: 'ep-9', title: 'Cadet White & Gold Epaulettes', service: 'Merchant Navy', rank: 'Sub-Lieutenant', colour: 'Navy & Gold', swatches: ['#FFFFFF', '#C9A227'], size: 'Short', backing: 'Velcro', price: 499, mrp: 649, unit: '1 Pair', rating: 4.7, reviews: 21, stock: true, bestseller: false, newest: true, image: 'https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV', url: 'product.php?slug=cadet-epaulettes' },
        { id: 'ep-10', title: 'Commodore Dress Shoulder Boards', service: 'Indian Navy', rank: 'Captain', colour: 'Navy & Gold', swatches: ['#0B1F3A', '#C9A227'], size: 'Standard', backing: 'Button-Down', price: 1399, mrp: 1699, unit: '1 Pair', rating: 5.0, reviews: 18, stock: true, bestseller: false, newest: true, image: 'https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV', url: 'product.php?slug=commodore-shoulder-boards' }
      ];

      let activeTab = 'all';
      let visibleLimit = 8;
      const grid = document.getElementById('desktop-product-grid');
      const countEl = document.getElementById('desktop-result-count');
      const chipsEl = document.getElementById('desktop-active-chips');
      const noResultsEl = document.getElementById('grid-no-results');
      const loadMoreBtn = document.getElementById('desktop-load-more');
      const paginationInfo = document.getElementById('desktop-pagination-info');
      const sortSelect = document.getElementById('desktop-sort-select');
      const cartBadge = document.getElementById('desktop-cart-badge');
      let cartCount = Number(cartBadge?.textContent || 0);

      function getSelectedFilters() {
        const filters = {};
        document.querySelectorAll('.filter-cb:checked').forEach((cb) => {
          const key = cb.dataset.filter;
          if (!filters[key]) filters[key] = [];
          filters[key].push(cb.value);
        });
        return filters;
      }

      function renderDesktopGrid() {
        const filters = getSelectedFilters();
        let list = PRODUCTS.filter((p) => {
          if (activeTab !== 'all' && p.service !== activeTab) return false;
          if (filters.service?.length && !filters.service.includes(p.service)) return false;
          if (filters.rank?.length && !filters.rank.includes(p.rank)) return false;
          if (filters.colour?.length && !filters.colour.includes(p.colour)) return false;
          if (filters.size?.length && !filters.size.includes(p.size)) return false;
          if (filters.backing?.length && !filters.backing.includes(p.backing)) return false;
          if (filters.stock?.includes('in-stock') && !p.stock) return false;
          if (filters.rating?.includes('4.5') && p.rating < 4.5) return false;
          if (filters.price?.length) {
            const matchPrice = filters.price.some((range) => {
              if (range === 'under-700') return p.price < 700;
              if (range === '700-1000') return p.price >= 700 && p.price <= 1000;
              if (range === 'above-1000') return p.price > 1000;
              return true;
            });
            if (!matchPrice) return false;
          }
          return true;
        });

        const sort = sortSelect?.value || 'recommended';
        if (sort === 'price-asc') list.sort((a, b) => a.price - b.price);
        else if (sort === 'price-desc') list.sort((a, b) => b.price - a.price);
        else if (sort === 'top-rated') list.sort((a, b) => b.rating - a.rating);
        else if (sort === 'bestsellers') list.sort((a, b) => Number(b.bestseller) - Number(a.bestseller));
        else if (sort === 'newest') list.sort((a, b) => Number(b.newest) - Number(a.newest));

        // Active Chips
        const activeList = [];
        Object.entries(filters).forEach(([k, vals]) => {
          vals.forEach((v) => activeList.push({ key: k, val: v }));
        });
        if (chipsEl) {
          chipsEl.classList.toggle('hidden', activeList.length === 0);
          chipsEl.innerHTML = activeList.map((a) => `
            <button type="button" data-remove-key="${a.key}" data-remove-val="${a.val}" class="remove-chip inline-flex items-center gap-1 px-3 py-1 rounded-full bg-gold-soft text-navy text-xs font-semibold">
              <span>${a.val}</span>
              <span class="material-symbols-outlined text-[14px]" aria-hidden="true">close</span>
            </button>
          `).join('');
          chipsEl.querySelectorAll('.remove-chip').forEach((btn) => {
            btn.addEventListener('click', () => {
              const cb = document.querySelector(`.filter-cb[data-filter="${btn.dataset.removeKey}"][value="${btn.dataset.removeVal}"]`);
              if (cb) cb.checked = false;
              renderDesktopGrid();
            });
          });
        }

        const slice = list.slice(0, visibleLimit);
        if (countEl) countEl.textContent = `Showing ${slice.length} of ${list.length} products`;
        noResultsEl?.classList.toggle('hidden', list.length > 0);
        grid?.classList.toggle('hidden', list.length === 0);

        if (loadMoreBtn && paginationInfo) {
          loadMoreBtn.classList.toggle('hidden', slice.length >= list.length);
          paginationInfo.textContent = list.length ? `Showing ${slice.length} of ${list.length} epaulettes` : '';
        }

        if (!grid) return;
        grid.innerHTML = slice.map((p) => {
          const pct = Math.round(((p.mrp - p.price) / p.mrp) * 100);
          return `
            <article class="group bg-surface-card border border-outline-variant hover:border-gold rounded-xl overflow-hidden flex flex-col h-full shadow-sm hover:shadow-md transition-all">
              <div class="relative aspect-square bg-surface overflow-hidden">
                <a href="${p.url}" class="block w-full h-full">
                  <img src="${p.image}" alt="${p.title}" class="w-full h-full object-cover ${p.stock ? 'group-hover:scale-105' : 'grayscale opacity-75'} transition-transform duration-slide-transition">
                </a>
                ${p.stock
                  ? `<span class="absolute top-2.5 left-2.5 bg-navy text-gold text-[10px] font-bold px-2 py-0.5 rounded">${pct}% OFF</span>`
                  : `<span class="absolute top-2.5 left-2.5 bg-navy text-on-navy text-[10px] font-bold px-2 py-0.5 rounded">Out of Stock</span>`
                }
                <div class="absolute top-2.5 right-2.5 flex flex-col gap-1.5">
                  <button type="button" aria-label="Wishlist ${p.title}" class="wishlist-btn w-9 h-9 rounded-full bg-surface-card/90 text-navy shadow flex items-center justify-center hover:text-error">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">favorite_border</span>
                  </button>
                  <button type="button" aria-label="Share ${p.title}" class="share-prod-btn w-9 h-9 rounded-full bg-surface-card/90 text-navy shadow flex items-center justify-center hover:text-gold-dark" data-title="${p.title}">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">share</span>
                  </button>
                </div>
                ${p.stock ? `
                  <div class="absolute inset-x-2.5 bottom-2.5 opacity-0 group-hover:opacity-100 focus-within:opacity-100 transition-opacity duration-state-change">
                    <button type="button" class="add-cart-btn w-full bg-gold hover:bg-gold/90 text-on-gold font-semibold text-xs py-2 px-3 rounded-lg shadow flex items-center justify-center gap-1">
                      <span class="material-symbols-outlined text-[15px]" aria-hidden="true">shopping_cart</span>
                      <span>Add to Cart</span>
                    </button>
                  </div>
                ` : ''}
              </div>
              <div class="p-3.5 flex flex-col flex-1 gap-1.5">
                <div class="flex items-center justify-between gap-1">
                  <span class="inline-flex items-center gap-0.5 bg-rating-green text-on-rating-green text-[10px] font-semibold px-1.5 py-0.5 rounded">${p.rating} ★ (${p.reviews})</span>
                  <span class="text-[11px] text-on-surface-variant">${p.unit}</span>
                </div>
                <a href="${p.url}" class="font-headline text-sm font-semibold text-navy line-clamp-2 leading-snug hover:text-gold-dark">${p.title}</a>
                <div class="flex items-center gap-1.5 pt-0.5">
                  ${p.swatches.map((hex) => `<span class="w-3.5 h-3.5 rounded-full border border-outline-variant" style="background-color:${hex};"></span>`).join('')}
                  <span class="text-[11px] font-medium ${p.stock ? 'text-rating-green' : 'text-error'} ml-auto">${p.stock ? 'In Stock' : 'Out of Stock'}</span>
                </div>
                <div class="mt-auto pt-1 flex items-baseline gap-2">
                  <span class="text-base font-bold text-navy">₹${p.price}</span>
                  <span class="text-xs text-on-surface-variant line-through">₹${p.mrp}</span>
                </div>
                ${!p.stock ? `
                  <button type="button" data-notify-title="${p.title}" class="notify-btn mt-1 w-full py-2 min-h-[40px] rounded-lg border border-navy text-navy hover:bg-navy hover:text-on-navy text-xs font-bold transition-colors">Notify Me</button>
                ` : ''}
              </div>
            </article>
          `;
        }).join('');

        grid.querySelectorAll('.add-cart-btn').forEach((btn) => {
          btn.addEventListener('click', (e) => {
            e.preventDefault();
            cartCount += 1;
            if (cartBadge) cartBadge.textContent = String(cartCount);
            btn.innerHTML = '<span class="material-symbols-outlined text-[15px]" aria-hidden="true">check</span><span>Added</span>';
          });
        });

        grid.querySelectorAll('.notify-btn').forEach((btn) => {
          btn.addEventListener('click', () => {
            document.getElementById('notify-product-name').textContent = `Get notified by email when "${btn.dataset.notifyTitle}" is back in stock.`;
            document.getElementById('notify-modal')?.classList.remove('hidden');
          });
        });
      }

      // Popular in Category
      const popGrid = document.getElementById('popular-category-grid');
      if (popGrid) {
        popGrid.innerHTML = PRODUCTS.filter((p) => p.bestseller && p.stock).slice(0, 4).map((p) => `
          <a href="${p.url}" class="bg-surface-card border border-outline-variant hover:border-gold rounded-xl p-3 flex items-center gap-3 shadow-sm transition-all">
            <img src="${p.image}" alt="${p.title}" class="w-16 h-16 rounded-lg object-cover shrink-0">
            <div class="min-w-0">
              <h3 class="font-headline text-xs font-bold text-navy line-clamp-2">${p.title}</h3>
              <p class="text-sm font-bold text-navy mt-1">₹${p.price}</p>
            </div>
          </a>
        `).join('');
      }

      // Tabs
      document.querySelectorAll('.cat-tab').forEach((tab) => {
        tab.addEventListener('click', () => {
          activeTab = tab.dataset.tab;
          document.querySelectorAll('.cat-tab').forEach((t) => {
            const active = t === tab;
            t.setAttribute('aria-selected', String(active));
            t.classList.toggle('bg-gold', active);
            t.classList.toggle('text-on-gold', active);
            t.classList.toggle('bg-surface-card', !active);
            t.classList.toggle('text-navy', !active);
            t.classList.toggle('border', !active);
            t.classList.toggle('border-outline-variant', !active);
          });
          renderDesktopGrid();
        });
      });

      // Events
      document.querySelectorAll('.filter-cb').forEach((cb) => cb.addEventListener('change', renderDesktopGrid));
      sortSelect?.addEventListener('change', renderDesktopGrid);
      loadMoreBtn?.addEventListener('click', () => { visibleLimit += 4; renderDesktopGrid(); });

      function clearAll() {
        document.querySelectorAll('.filter-cb').forEach((cb) => { cb.checked = false; });
        activeTab = 'all';
        renderDesktopGrid();
      }
      document.getElementById('desktop-clear-filters')?.addEventListener('click', clearAll);
      document.getElementById('grid-clear-btn')?.addEventListener('click', clearAll);

      // Modals
      document.getElementById('notify-close')?.addEventListener('click', () => document.getElementById('notify-modal')?.classList.add('hidden'));
      document.getElementById('notify-form')?.addEventListener('submit', (e) => {
        e.preventDefault();
        document.getElementById('notify-modal')?.classList.add('hidden');
      });

      const openCustomRank = () => document.getElementById('custom-rank-modal')?.classList.remove('hidden');
      document.getElementById('custom-rank-tab')?.addEventListener('click', openCustomRank);
      document.getElementById('banner-custom-rank-btn')?.addEventListener('click', openCustomRank);
      document.getElementById('custom-rank-close')?.addEventListener('click', () => document.getElementById('custom-rank-modal')?.classList.add('hidden'));
      document.getElementById('custom-rank-form')?.addEventListener('submit', (e) => {
        e.preventDefault();
        document.getElementById('custom-rank-modal')?.classList.add('hidden');
      });

      // Recently Viewed
      try {
        const recent = JSON.parse(localStorage.getItem('rr_recently_viewed') || '[]');
        if (Array.isArray(recent) && recent.length > 0) {
          const sec = document.getElementById('recently-viewed-section');
          const rGrid = document.getElementById('recently-viewed-grid');
          sec?.classList.remove('hidden');
          if (rGrid) {
            rGrid.innerHTML = recent.slice(0, 6).map((item) => `
              <a href="${item.url || 'product.php'}" class="bg-surface-card border border-outline-variant rounded-xl overflow-hidden flex flex-col shadow-sm">
                <img src="${item.img || item.image || 'https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV'}" alt="${item.name || item.title || 'Product'}" class="w-full aspect-square object-cover">
                <div class="p-2.5"><h3 class="font-headline text-xs font-semibold text-navy line-clamp-1">${item.name || item.title || ''}</h3><p class="text-xs font-bold text-navy mt-1">₹${item.price || ''}</p></div>
              </a>
            `).join('');
          }
        }
      } catch (_) {}

      renderDesktopGrid();
    })();
  </script>


</body></html>