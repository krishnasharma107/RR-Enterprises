<?php $pageTitle = 'RR Enterprises — Defence Uniform Accessories'; ?>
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
      <!-- Main Header Row (48px logo image only, search, WhatsApp icon button, wishlist, account, cart) -->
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

      <!-- Menu Bar with Mega-Menu Dropdowns -->
      <nav aria-label="Category Mega-Menu" class="bg-surface border-t border-outline-variant">
        <div class="max-w-7xl mx-auto px-6 flex items-center justify-between gap-2 relative">
          <!-- 1. Shop All (first, with grid icon) -->
          <div class="group relative">
            <a href="shop.php" class="inline-flex items-center gap-1.5 px-3 py-2.5 min-h-[44px] font-title text-[13px] font-semibold text-navy hover:text-gold transition-colors">
              <span class="material-symbols-outlined text-[18px] text-gold" aria-hidden="true">grid_view</span>
              <span>Shop All</span>
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">expand_more</span>
            </a>
            <div class="hidden group-hover:block focus-within:block absolute left-0 top-full w-64 bg-surface-card border border-outline-variant rounded-b-lg shadow-lg p-3 z-40">
              <p class="font-label text-[11px] font-bold uppercase tracking-wider text-on-surface-variant mb-2">Browse Catalog</p>
              <ul class="flex flex-col gap-1 text-[13px]">
                <li><a href="shop.php" class="block px-2 py-1.5 rounded hover:bg-surface text-navy font-medium">All Products</a></li>
                <li><a href="shop.php?sort=newest" class="block px-2 py-1.5 rounded hover:bg-surface text-navy font-medium">New Arrivals</a></li>
                <li><a href="shop.php?sort=popular" class="block px-2 py-1.5 rounded hover:bg-surface text-navy font-medium">Best Sellers</a></li>
                <li><a href="shop.php?bundle=officer-kit" class="block px-2 py-1.5 rounded hover:bg-surface text-navy font-medium">Complete Uniform Kits</a></li>
              </ul>
            </div>
          </div>

          <!-- 2. Uniforms -->
          <div class="group relative">
            <a href="category.php?slug=uniforms" class="inline-flex items-center gap-1 px-2.5 py-2.5 min-h-[44px] font-title text-[13px] font-medium text-navy hover:text-gold transition-colors">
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
            <a href="category.php?slug=caps-berets" class="inline-flex items-center gap-1 px-2.5 py-2.5 min-h-[44px] font-title text-[13px] font-medium text-navy hover:text-gold transition-colors">
              <span>Caps &amp; Berets</span>
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">expand_more</span>
            </a>
            <div class="hidden group-hover:block focus-within:block absolute left-0 top-full w-56 bg-surface-card border border-outline-variant rounded-b-lg shadow-lg p-3 z-40">
              <ul class="flex flex-col gap-1 text-[13px]">
                <li><a href="product.php?slug=indian-navy-peak-cap" class="block px-2 py-1.5 rounded hover:bg-surface text-navy">Indian Navy Peak Caps</a></li>
                <li><a href="product.php?slug=merchant-navy-peak-cap" class="block px-2 py-1.5 rounded hover:bg-surface text-navy">Merchant Navy Officer Caps</a></li>
                <li><a href="product.php?slug=indian-army-beret" class="block px-2 py-1.5 rounded hover:bg-surface text-navy">Olive &amp; Ceremonial Berets</a></li>
              </ul>
            </div>
          </div>

          <!-- 4. Belts -->
          <div class="group relative">
            <a href="category.php?slug=belts" class="inline-flex items-center gap-1 px-2.5 py-2.5 min-h-[44px] font-title text-[13px] font-medium text-navy hover:text-gold transition-colors">
              <span>Belts</span>
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">expand_more</span>
            </a>
            <div class="hidden group-hover:block focus-within:block absolute left-0 top-full w-56 bg-surface-card border border-outline-variant rounded-b-lg shadow-lg p-3 z-40">
              <ul class="flex flex-col gap-1 text-[13px]">
                <li><a href="product.php?slug=merchant-navy-belt" class="block px-2 py-1.5 rounded hover:bg-surface text-navy">Anchor Buckle Belts</a></li>
                <li><a href="category.php?slug=belts" class="block px-2 py-1.5 rounded hover:bg-surface text-navy">Tactical &amp; Parade Belts</a></li>
                <li><a href="category.php?slug=belts" class="block px-2 py-1.5 rounded hover:bg-surface text-navy">Ceremonial Waist Belts</a></li>
              </ul>
            </div>
          </div>

          <!-- 5. Epaulettes and Badges -->
          <div class="group relative">
            <a href="category.php?slug=epaulettes" class="inline-flex items-center gap-1 px-2.5 py-2.5 min-h-[44px] font-title text-[13px] font-medium text-navy hover:text-gold transition-colors">
              <span>Epaulettes &amp; Badges</span>
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">expand_more</span>
            </a>
            <div class="hidden group-hover:block focus-within:block absolute left-0 top-full w-60 bg-surface-card border border-outline-variant rounded-b-lg shadow-lg p-3 z-40">
              <ul class="flex flex-col gap-1 text-[13px]">
                <li><a href="product.php?slug=navy-officer-epaulettes" class="block px-2 py-1.5 rounded hover:bg-surface text-navy">Gold Bullion Epaulettes</a></li>
                <li><a href="category.php?slug=badges" class="block px-2 py-1.5 rounded hover:bg-surface text-navy">Naval Anchor Cap Badges</a></li>
                <li><a href="category.php?slug=badges" class="block px-2 py-1.5 rounded hover:bg-surface text-navy">Rank &amp; Regimental Crests</a></li>
              </ul>
            </div>
          </div>

          <!-- 6. Footwear -->
          <div class="group relative">
            <a href="category.php?slug=shoes" class="inline-flex items-center gap-1 px-2.5 py-2.5 min-h-[44px] font-title text-[13px] font-medium text-navy hover:text-gold transition-colors">
              <span>Footwear</span>
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">expand_more</span>
            </a>
            <div class="hidden group-hover:block focus-within:block absolute left-0 top-full w-56 bg-surface-card border border-outline-variant rounded-b-lg shadow-lg p-3 z-40">
              <ul class="flex flex-col gap-1 text-[13px]">
                <li><a href="product.php?slug=safety-shoes-black" class="block px-2 py-1.5 rounded hover:bg-surface text-navy">Black Safety Shoes</a></li>
                <li><a href="product.php?slug=white-uniform-shoes" class="block px-2 py-1.5 rounded hover:bg-surface text-navy">White Uniform Shoes</a></li>
                <li><a href="category.php?slug=shoes" class="block px-2 py-1.5 rounded hover:bg-surface text-navy">Parade &amp; Combat Boots</a></li>
              </ul>
            </div>
          </div>

          <!-- 7. Accessories -->
          <div class="group relative">
            <a href="shop.php?cat=accessories" class="inline-flex items-center gap-1 px-2.5 py-2.5 min-h-[44px] font-title text-[13px] font-medium text-navy hover:text-gold transition-colors">
              <span>Accessories</span>
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">expand_more</span>
            </a>
            <div class="hidden group-hover:block focus-within:block absolute right-0 top-full w-56 bg-surface-card border border-outline-variant rounded-b-lg shadow-lg p-3 z-40">
              <ul class="flex flex-col gap-1 text-[13px]">
                <li><a href="shop.php?cat=lanyards" class="block px-2 py-1.5 rounded hover:bg-surface text-navy">Lanyards &amp; Whistles</a></li>
                <li><a href="shop.php?cat=gloves" class="block px-2 py-1.5 rounded hover:bg-surface text-navy">Ceremonial Gloves</a></li>
                <li><a href="shop.php?cat=socks" class="block px-2 py-1.5 rounded hover:bg-surface text-navy">Uniform Socks &amp; Ties</a></li>
              </ul>
            </div>
          </div>

          <!-- 8. Bulk Orders -->
          <div class="group relative">
            <a href="contact.php?type=bulk-order" class="inline-flex items-center gap-1 px-2.5 py-2.5 min-h-[44px] font-title text-[13px] font-semibold text-navy hover:text-gold transition-colors">
              <span>Bulk Orders</span>
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">expand_more</span>
            </a>
            <div class="hidden group-hover:block focus-within:block absolute right-0 top-full w-60 bg-surface-card border border-outline-variant rounded-b-lg shadow-lg p-3 z-40">
              <ul class="flex flex-col gap-1 text-[13px]">
                <li><a href="contact.php?type=bulk-order" class="block px-2 py-1.5 rounded hover:bg-surface text-navy">Training Academy Supply</a></li>
                <li><a href="contact.php?type=ship-crew" class="block px-2 py-1.5 rounded hover:bg-surface text-navy">Merchant Fleet &amp; Crew Kits</a></li>
                <li><a href="https://wa.me/919999999999" target="_blank" rel="noopener noreferrer" class="block px-2 py-1.5 rounded hover:bg-surface text-whatsapp font-semibold">WhatsApp Bulk Desk</a></li>
              </ul>
            </div>
          </div>
        </div>
      </nav>
    </header>

    <main class="flex-1 flex flex-col gap-12 pb-16">
      <!-- Wide Cinematic Hero Carousel -->
      <section aria-label="Featured Collections" class="relative overflow-hidden bg-navy">
        <div id="desktop-hero-track" class="flex transition-transform duration-slide-transition ease-slide-transition">
          <!-- Slide 1 -->
          <div class="relative w-full shrink-0 min-h-[440px] flex items-center">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrAMLcAMuFE6A7ScTJG5s8k6kx5LbctbYJ1kCmvl753LbTXh8hUbIhf9K5wh4SU4A7vqPby8qbGgpXVPd7lMH-YlrAIoIRX9kPOlCq3u-gFkYQ8mN-GXKyIAuB5S1ddGmEClGH6FppyVk2thN1f6FmQE21EDgOXoxCKe1EM5Xcz2P1Ap29sVfRVQTh6AcjZ-3FzQpybwJcj-pnfFH03pXnASJdW_u04_cc-cORKBFiKN_DL3VxZCY0ukKWas" alt="Indian Navy Uniforms and Epaulettes" class="absolute inset-0 w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-navy/95 via-navy/80 to-navy/25"></div>
            <div class="relative z-10 max-w-7xl mx-auto w-full px-16 py-12">
              <div class="max-w-xl flex flex-col gap-4">
                <div class="flex items-center gap-3">
                  <span class="w-10 h-px bg-gold"></span>
                  <span class="font-label text-xs font-semibold uppercase tracking-widest text-gold-soft">Premium Collection</span>
                </div>
                <h1 class="font-headline text-5xl font-bold text-on-navy uppercase tracking-wide leading-tight">Indian Navy</h1>
                <p class="font-headline text-2xl font-semibold text-gold-soft leading-snug">Uniforms &amp; Accessories</p>
                <p class="font-body text-base text-on-navy/90 max-w-prose leading-relaxed">High-quality rank badges, epaulettes, belts, caps and uniform essentials crafted for Indian defence and maritime personnel.</p>
                <div class="pt-2">
                  <a href="shop.php?category=indian-navy" class="inline-flex items-center gap-2 bg-gold hover:bg-gold/90 text-on-gold font-semibold text-sm px-6 py-3 rounded-lg shadow transition-colors duration-state-change">
                    <span>Shop Indian Navy</span>
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                  </a>
                </div>
              </div>
            </div>
          </div>

          <!-- Slide 2 -->
          <div class="relative w-full shrink-0 min-h-[440px] flex items-center">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrAXQhAYTPw1HG5vQ8qfdV7JXzjXE90JY3smWZ8lMMeRCd73y28QQjlTcq1_WhHcUzjMEyh9z9aYjUvuYz9kyXsJhbKmo7l0RgBA6MV8kF-bc1lkb6EX-pWHp6k8stJE-EIQC-bUpOH_dMkQMD5VYZP-ToGmNbkcwyJ92pdleDcdmrPeF3R_Qv6cYlg869VM3w1RLoRrjCBcXN-o-XBTLOHgWFWVOvMLlOKDfrzLzKKqwrwW02K8jVAQSj51" alt="Indian Army Ceremonial Gear and Berets" class="absolute inset-0 w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-navy/95 via-navy/80 to-navy/25"></div>
            <div class="relative z-10 max-w-7xl mx-auto w-full px-16 py-12">
              <div class="max-w-xl flex flex-col gap-4">
                <div class="flex items-center gap-3">
                  <span class="w-10 h-px bg-gold"></span>
                  <span class="font-label text-xs font-semibold uppercase tracking-widest text-gold-soft">Parade Ready</span>
                </div>
                <h2 class="font-headline text-5xl font-bold text-on-navy uppercase tracking-wide leading-tight">Indian Army</h2>
                <p class="font-headline text-2xl font-semibold text-gold-soft leading-snug">Berets, Badges &amp; Belts</p>
                <p class="font-body text-base text-on-navy/90 max-w-prose leading-relaxed">Pure wool berets, ceremonial Sam Browne belts, and gold wire embroidered insignia built for daily duty and parade.</p>
                <div class="pt-2">
                  <a href="shop.php?category=indian-army" class="inline-flex items-center gap-2 bg-gold hover:bg-gold/90 text-on-gold font-semibold text-sm px-6 py-3 rounded-lg shadow transition-colors duration-state-change">
                    <span>Shop Indian Army</span>
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                  </a>
                </div>
              </div>
            </div>
          </div>

          <!-- Slide 3 -->
          <div class="relative w-full shrink-0 min-h-[440px] flex items-center">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrDJbysnMgJkOEtAaL6uBSA_QWQQ8O98ZawoONEjptWsrxgymP7S9Ul3RHKwLrlRatGRwTeAIExexlztXEb7vx0A358nBWjHI22v0293kaI8mNyG4VoVTgVFbxWeuN-7Rv_uKfqwkDovnjPohYmRH7nhGhM5Vo1UI27uAHuIrlL0paGnTIIwAczsu1Ey8dS6BUu3MrofSFsmo0btJDh2wwc70w5NW_yBdN6xKf2npO6tTfTROKI9CqJEHunrKPzXXw" alt="Merchant Navy Officer Uniforms" class="absolute inset-0 w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-navy/95 via-navy/80 to-navy/25"></div>
            <div class="relative z-10 max-w-7xl mx-auto w-full px-16 py-12">
              <div class="max-w-xl flex flex-col gap-4">
                <div class="flex items-center gap-3">
                  <span class="w-10 h-px bg-gold"></span>
                  <span class="font-label text-xs font-semibold uppercase tracking-widest text-gold-soft">Deck &amp; Bridge</span>
                </div>
                <h2 class="font-headline text-5xl font-bold text-on-navy uppercase tracking-wide leading-tight">Merchant Navy</h2>
                <p class="font-headline text-2xl font-semibold text-gold-soft leading-snug">Bridge &amp; Deck Essentials</p>
                <p class="font-body text-base text-on-navy/90 max-w-prose leading-relaxed">Crisp white officer peak caps, gold bullion rank epaulettes, and non-slip deck parade footwear shipped nationwide.</p>
                <div class="pt-2">
                  <a href="shop.php?category=merchant-navy" class="inline-flex items-center gap-2 bg-gold hover:bg-gold/90 text-on-gold font-semibold text-sm px-6 py-3 rounded-lg shadow transition-colors duration-state-change">
                    <span>Shop Merchant Navy</span>
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Hero Prev / Next Controls -->
        <button id="hero-prev" type="button" aria-label="Previous slide" class="absolute left-4 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-navy/80 hover:bg-gold text-on-navy hover:text-on-gold border border-gold/40 flex items-center justify-center transition-colors duration-state-change">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chevron_left</span>
        </button>
        <button id="hero-next" type="button" aria-label="Next slide" class="absolute right-4 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-navy/80 hover:bg-gold text-on-navy hover:text-on-gold border border-gold/40 flex items-center justify-center transition-colors duration-state-change">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chevron_right</span>
        </button>

        <!-- Hero Dots -->
        <div class="absolute bottom-5 left-1/2 -translate-x-1/2 z-20 flex items-center gap-2">
          <button type="button" data-hero-dot="0" aria-label="Slide 1" class="hero-dot w-7 h-2 rounded-full bg-gold transition-all duration-state-change"></button>
          <button type="button" data-hero-dot="1" aria-label="Slide 2" class="hero-dot w-2 h-2 rounded-full bg-on-navy/50 hover:bg-on-navy transition-all duration-state-change"></button>
          <button type="button" data-hero-dot="2" aria-label="Slide 3" class="hero-dot w-2 h-2 rounded-full bg-on-navy/50 hover:bg-on-navy transition-all duration-state-change"></button>
        </div>
      </section>

      <!-- 5-Item Trust Strip -->
      <section aria-label="Store Guarantees" class="max-w-7xl mx-auto w-full px-6 -mt-6 relative z-20">
        <div class="bg-surface-card border border-outline-variant rounded-xl shadow-sm px-6 py-4 grid grid-cols-5 gap-4">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg bg-navy text-gold flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-[20px]" aria-hidden="true">verified</span>
            </div>
            <div>
              <p class="text-xs font-bold text-navy leading-tight">Genuine Quality</p>
              <p class="text-[11px] text-on-surface-variant leading-snug">Uniform-grade materials</p>
            </div>
          </div>
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg bg-navy text-gold flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-[20px]" aria-hidden="true">lock</span>
            </div>
            <div>
              <p class="text-xs font-bold text-navy leading-tight">Secure Payments</p>
              <p class="text-[11px] text-on-surface-variant leading-snug">UPI, Cards &amp; COD</p>
            </div>
          </div>
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg bg-navy text-gold flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-[20px]" aria-hidden="true">autorenew</span>
            </div>
            <div>
              <p class="text-xs font-bold text-navy leading-tight">Easy Returns</p>
              <p class="text-[11px] text-on-surface-variant leading-snug">7-day hassle-free exchange</p>
            </div>
          </div>
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg bg-navy text-gold flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-[20px]" aria-hidden="true">local_shipping</span>
            </div>
            <div>
              <p class="text-xs font-bold text-navy leading-tight">Fast Delivery</p>
              <p class="text-[11px] text-on-surface-variant leading-snug">Free above ₹999 pan-India</p>
            </div>
          </div>
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg bg-navy text-gold flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-[20px]" aria-hidden="true">receipt_long</span>
            </div>
            <div>
              <p class="text-xs font-bold text-navy leading-tight">GST Invoice</p>
              <p class="text-[11px] text-on-surface-variant leading-snug">Available on every order</p>
            </div>
          </div>
        </div>
      </section>

      <!-- Shop By Category (8-Card Grid) -->
      <section aria-label="Shop By Category" class="max-w-7xl mx-auto w-full px-6">
        <div class="flex items-end justify-between mb-6">
          <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-gold-dark mb-1">Browse Collections</p>
            <h2 class="font-headline text-2xl font-bold text-navy leading-tight">Shop By Category</h2>
          </div>
          <a href="shop.php" class="inline-flex items-center gap-1 text-sm font-semibold text-navy hover:text-gold transition-colors">
            <span>View All Categories</span>
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
          </a>
        </div>

        <div class="grid grid-cols-4 gap-5">
          <a href="shop.php?category=indian-navy-caps" class="group bg-surface-card border border-outline-variant hover:border-gold rounded-xl p-4 flex items-center gap-4 shadow-sm hover:shadow transition-all duration-state-change">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrBaVurEUrccfKO2FGyyzG-kOqotxvs9SooCngNMa2cSHZ3jy6CS-DGPl4ABarDktY1fgQ35ObDcsdJNiCWIG_JHuEOR-UytrhO5xcmcIyhaYnlIcvjfqQEO-LvbAKrpNpGEzWeuJZiZsA7XbDfSsKlgDcRnj_VCyqs68fgQ1H3C493wv7_V1RnNu6Xn8NBY_hQ8KKSRFKji7MVmQMWPpV48NhJk7U7kDW6lUAsBbjB4-e-cW-tA0qMPkBN4GZI" alt="Indian Navy Caps" class="w-20 h-20 rounded-lg object-cover shrink-0 border border-outline-variant">
            <div class="min-w-0">
              <h3 class="font-headline text-sm font-semibold text-navy group-hover:text-gold transition-colors leading-snug">Indian Navy Caps</h3>
              <p class="text-xs text-on-surface-variant mt-1">Peak Caps &amp; Covers</p>
            </div>
          </a>

          <a href="shop.php?category=indian-army-berets" class="group bg-surface-card border border-outline-variant hover:border-gold rounded-xl p-4 flex items-center gap-4 shadow-sm hover:shadow transition-all duration-state-change">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrBSAjCvf1jRuMTGOMzKmU3xVjl29uFcLYMbb2VhzPipBf5A5vVsb-TbMHwP4Vk2Yx20KR2oEa6zDwUzSU6UFRAcKXe5VEPKsSCXs_Nu92zxi-Z7JJ5DS_DGu3pKOftuHtAg1Tb056xZTdVa35JEBc9GMPJ7ors1-NP5F1r_irezhcGVoT8tE1NeS-jQ55t9ZA6bYJ8hLPzRmSZbfMkLTfXZWTdkDXySN4rWkBIySzGKrjuf5jy2MBPeat_3dFEXZ24" alt="Indian Army Berets" class="w-20 h-20 rounded-lg object-cover shrink-0 border border-outline-variant">
            <div class="min-w-0">
              <h3 class="font-headline text-sm font-semibold text-navy group-hover:text-gold transition-colors leading-snug">Indian Army Berets</h3>
              <p class="text-xs text-on-surface-variant mt-1">Pure Wool Berets</p>
            </div>
          </a>

          <a href="shop.php?category=merchant-navy" class="group bg-surface-card border border-outline-variant hover:border-gold rounded-xl p-4 flex items-center gap-4 shadow-sm hover:shadow transition-all duration-state-change">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrAaMy28-7IVNhfgn5jgXrUpeNYX2zog7PNvKt6Rl_QY-m5M3Of1afEVOGAto6QqG6f7aX4wy2xua8o346ICLf-W94xNsfnij2FOiYYVVFvlHjC65ak6JqAzXN7h6h9hqckN9lVXotE3ZMz4qFhxnn4huP04fMzOGw2p4ctCtMV-dotR7cD8sggHRHl8-oWZ68ckqXuqxNZ_JqJF_rlJihL6Wun4OfcgCsU-rF_PuLz9c5k89bN_Bz56ap32YD0JJQ" alt="Merchant Navy Caps" class="w-20 h-20 rounded-lg object-cover shrink-0 border border-outline-variant">
            <div class="min-w-0">
              <h3 class="font-headline text-sm font-semibold text-navy group-hover:text-gold transition-colors leading-snug">Merchant Navy</h3>
              <p class="text-xs text-on-surface-variant mt-1">Officer &amp; Deck Caps</p>
            </div>
          </a>

          <a href="shop.php?category=epaulettes" class="group bg-surface-card border border-outline-variant hover:border-gold rounded-xl p-4 flex items-center gap-4 shadow-sm hover:shadow transition-all duration-state-change">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Epaulettes and Shoulder Boards" class="w-20 h-20 rounded-lg object-cover shrink-0 border border-outline-variant">
            <div class="min-w-0">
              <h3 class="font-headline text-sm font-semibold text-navy group-hover:text-gold transition-colors leading-snug">Epaulettes</h3>
              <p class="text-xs text-on-surface-variant mt-1">Gold Bullion Ranks</p>
            </div>
          </a>

          <a href="shop.php?category=belts" class="group bg-surface-card border border-outline-variant hover:border-gold rounded-xl p-4 flex items-center gap-4 shadow-sm hover:shadow transition-all duration-state-change">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrDsluQrgRiFFJOLi5f2doui5h7CbyKm7yqQ643853dWYYiXide0BnpouieFDxCcKmft-DTcHZAiPTUOVaJmw_8oOKkAt3bDXgJfYwN1L4zTMVPaZRiHgm3Ejyd722I4IOvkgBWZPb273CxPhx5WNudNMEFz5lNPVqvMRwVklql5kxPNb4sV-5BthWmAuRM9uxveEbysfN3N5c_COqW5t-gUMShk4ihQirKUBASYeTfk1Cv_" alt="Uniform Belts" class="w-20 h-20 rounded-lg object-cover shrink-0 border border-outline-variant">
            <div class="min-w-0">
              <h3 class="font-headline text-sm font-semibold text-navy group-hover:text-gold transition-colors leading-snug">Uniform Belts</h3>
              <p class="text-xs text-on-surface-variant mt-1">Parade &amp; Webbing</p>
            </div>
          </a>

          <a href="shop.php?category=badges" class="group bg-surface-card border border-outline-variant hover:border-gold rounded-xl p-4 flex items-center gap-4 shadow-sm hover:shadow transition-all duration-state-change">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrDFfyyPPSQpuzouwLg23ZdTO37Hyz4VPYu9ei0CbBtHtB09LAw_JxIQD0bnHZcmLPCFoTesU-N-Bf_yKaYvF6uWM39A7MFfzH2h-nsUCB0QQl9WxwdFxEMlolXaWV8UxGJVQK3jAZtezpCvCXPZqvqegNbuRQ71PZPgZRvPuBzQHX2wW1jnajSZShsXlNvcu3MGMexQ6y2GVatmhZPNQJsw-xAl1db15MF-lXhEKICUKl9XgHs" alt="Rank Badges and Insignia" class="w-20 h-20 rounded-lg object-cover shrink-0 border border-outline-variant">
            <div class="min-w-0">
              <h3 class="font-headline text-sm font-semibold text-navy group-hover:text-gold transition-colors leading-snug">Rank Badges</h3>
              <p class="text-xs text-on-surface-variant mt-1">Crests, Pins &amp; Ribbons</p>
            </div>
          </a>

          <a href="shop.php?category=footwear" class="group bg-surface-card border border-outline-variant hover:border-gold rounded-xl p-4 flex items-center gap-4 shadow-sm hover:shadow transition-all duration-state-change">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrAz-O-UCmhiihkUrRzmLYB7gtYFpVb_SN2DUnE-tr6-rlJMoDtvKBdpfxNwL-DJ2cAWfumPRJ7UCrAR8kOVMvf8WXltORUclKWALeyElRoosQpE8Ocs1JR5uj0cRyNjat_z22FAzDU0C7Iiz2tudueXs-xdDvCZJFhcqsjWnSRvUPLMb43Bglt48jNTsj28F_-LcukkBZVLRs1G80_Svn6VGVu92Fyv-5lODpWu0l3-0JhBsdrSUHG4nHk" alt="Parade Footwear" class="w-20 h-20 rounded-lg object-cover shrink-0 border border-outline-variant">
            <div class="min-w-0">
              <h3 class="font-headline text-sm font-semibold text-navy group-hover:text-gold transition-colors leading-snug">Parade Footwear</h3>
              <p class="text-xs text-on-surface-variant mt-1">Black &amp; White Oxford</p>
            </div>
          </a>

          <a href="shop.php?category=accessories" class="group bg-surface-card border border-outline-variant hover:border-gold rounded-xl p-4 flex items-center gap-4 shadow-sm hover:shadow transition-all duration-state-change">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrATUDeqvMI0ouHUiMUFLKGYDEmFmtSuNL1BObWz-2hL96llo4suHr_-i1weR7BezXu73nqilU6gfFmmxpIHNH8OWpliCjwsofcs2snAtp-TiVRnqUjMlEs_VBRS_Weu99Iq2uQsJvzhXVawAantwBSRRCN6AqSX_aaFRuFexV3IpOCpYYGIbE-DLYH2MagWapmnJwg9noA-OyiP4IQfkhBihxSLdNzxHpW6qxkZdq7HJVgp9Czzj2xQkKRO" alt="Uniform Accessories" class="w-20 h-20 rounded-lg object-cover shrink-0 border border-outline-variant">
            <div class="min-w-0">
              <h3 class="font-headline text-sm font-semibold text-navy group-hover:text-gold transition-colors leading-snug">Accessories</h3>
              <p class="text-xs text-on-surface-variant mt-1">Lanyards, Gloves &amp; Ties</p>
            </div>
          </a>
        </div>
      </section>

      <!-- Featured Products (4-Col Grid) -->
      <section aria-label="Featured Products" class="max-w-7xl mx-auto w-full px-6">
        <div class="flex items-end justify-between mb-6">
          <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-gold-dark mb-1">Top Picks</p>
            <h2 class="font-headline text-2xl font-bold text-navy leading-tight">Featured Products</h2>
          </div>
          <a href="shop.php?sort=featured" class="inline-flex items-center gap-1 text-sm font-semibold text-navy hover:text-gold transition-colors">
            <span>View All Products</span>
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
          </a>
        </div>

        <div class="grid grid-cols-4 gap-5">
          <!-- Product 1 -->
          <article class="product-card group bg-surface-card border border-outline-variant hover:border-gold rounded-xl overflow-hidden flex flex-col shadow-sm hover:shadow-md transition-all duration-state-change" data-product-id="navy-peak-cap" data-product-title="Indian Navy Peak Cap" data-product-image="../../images/cat_indian_navy_cap.jpg" data-product-unit="1 Piece" data-price="1499" data-product-url="product.php?slug=indian-navy-peak-cap">
            <div class="relative aspect-square bg-surface overflow-hidden">
              <a href="product.php?slug=indian-navy-peak-cap" class="block w-full h-full">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrBaVurEUrccfKO2FGyyzG-kOqotxvs9SooCngNMa2cSHZ3jy6CS-DGPl4ABarDktY1fgQ35ObDcsdJNiCWIG_JHuEOR-UytrhO5xcmcIyhaYnlIcvjfqQEO-LvbAKrpNpGEzWeuJZiZsA7XbDfSsKlgDcRnj_VCyqs68fgQ1H3C493wv7_V1RnNu6Xn8NBY_hQ8KKSRFKji7MVmQMWPpV48NhJk7U7kDW6lUAsBbjB4-e-cW-tA0qMPkBN4GZI" alt="Indian Navy Peak Cap" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-slide-transition">
              </a>
              <span class="absolute top-3 left-3 bg-navy text-gold text-[11px] font-bold px-2 py-1 rounded">17% OFF</span>
              <button type="button" class="wishlist-btn absolute top-3 right-3 w-10 h-10 rounded-full bg-surface-card/90 hover:bg-surface-card text-navy shadow flex items-center justify-center transition-colors" aria-label="Add Indian Navy Peak Cap to Wishlist" aria-pressed="false">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">favorite_border</span>
              </button>
              <div class="absolute inset-x-3 bottom-3 opacity-0 group-hover:opacity-100 focus-within:opacity-100 transition-opacity duration-state-change">
                <button type="button" class="add-to-cart-btn w-full bg-gold hover:bg-gold/90 text-on-gold font-semibold text-xs py-2.5 px-4 rounded-lg shadow flex items-center justify-center gap-1.5">
                  <span class="material-symbols-outlined text-[16px]" aria-hidden="true">shopping_cart</span>
                  <span>Add to Cart</span>
                </button>
              </div>
            </div>
            <a href="product.php?slug=indian-navy-peak-cap" class="p-4 flex flex-col flex-1 gap-2">
              <div class="flex items-center justify-between gap-2">
                <span class="inline-flex items-center gap-0.5 bg-rating-green text-on-rating-green text-[11px] font-semibold px-1.5 py-0.5 rounded">
                  <span>4.9</span>
                  <span class="material-symbols-outlined text-[12px]" aria-hidden="true">star</span>
                </span>
                <span class="text-[11px] text-on-surface-variant font-medium">1 Piece</span>
              </div>
              <h3 class="font-headline text-sm font-semibold text-navy line-clamp-2 leading-snug">Indian Navy Peak Cap</h3>
              <div class="mt-auto pt-1 flex items-baseline gap-2">
                <span class="text-base font-bold text-navy">₹1,499</span>
                <span class="text-xs text-on-surface-variant line-through">₹1,799</span>
              </div>
            </a>
          </article>

          <!-- Product 2 -->
          <article class="product-card group bg-surface-card border border-outline-variant hover:border-gold rounded-xl overflow-hidden flex flex-col shadow-sm hover:shadow-md transition-all duration-state-change" data-product-id="commander-epaulettes" data-product-title="Commander Gold Epaulettes" data-product-image="../../images/cat_epaulettes.jpg" data-product-unit="1 Pair" data-price="899" data-product-url="product.php?slug=commander-gold-epaulettes">
            <div class="relative aspect-square bg-surface overflow-hidden">
              <a href="product.php?slug=commander-gold-epaulettes" class="block w-full h-full">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Commander Gold Epaulettes" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-slide-transition">
              </a>
              <span class="absolute top-3 left-3 bg-navy text-gold text-[11px] font-bold px-2 py-1 rounded">18% OFF</span>
              <button type="button" class="wishlist-btn absolute top-3 right-3 w-10 h-10 rounded-full bg-surface-card/90 hover:bg-surface-card text-navy shadow flex items-center justify-center transition-colors" aria-label="Add Commander Gold Epaulettes to Wishlist" aria-pressed="false">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">favorite_border</span>
              </button>
              <div class="absolute inset-x-3 bottom-3 opacity-0 group-hover:opacity-100 focus-within:opacity-100 transition-opacity duration-state-change">
                <button type="button" class="add-to-cart-btn w-full bg-gold hover:bg-gold/90 text-on-gold font-semibold text-xs py-2.5 px-4 rounded-lg shadow flex items-center justify-center gap-1.5">
                  <span class="material-symbols-outlined text-[16px]" aria-hidden="true">shopping_cart</span>
                  <span>Add to Cart</span>
                </button>
              </div>
            </div>
            <a href="product.php?slug=commander-gold-epaulettes" class="p-4 flex flex-col flex-1 gap-2">
              <div class="flex items-center justify-between gap-2">
                <span class="inline-flex items-center gap-0.5 bg-rating-green text-on-rating-green text-[11px] font-semibold px-1.5 py-0.5 rounded">
                  <span>4.8</span>
                  <span class="material-symbols-outlined text-[12px]" aria-hidden="true">star</span>
                </span>
                <span class="text-[11px] text-on-surface-variant font-medium">1 Pair</span>
              </div>
              <h3 class="font-headline text-sm font-semibold text-navy line-clamp-2 leading-snug">Commander Gold Epaulettes</h3>
              <div class="mt-auto pt-1 flex items-baseline gap-2">
                <span class="text-base font-bold text-navy">₹899</span>
                <span class="text-xs text-on-surface-variant line-through">₹1,099</span>
              </div>
            </a>
          </article>

          <!-- Product 3 -->
          <article class="product-card group bg-surface-card border border-outline-variant hover:border-gold rounded-xl overflow-hidden flex flex-col shadow-sm hover:shadow-md transition-all duration-state-change" data-product-id="parade-belt" data-product-title="Parade Ceremonial Belt" data-product-image="../../images/cat_belts.jpg" data-product-unit="1 Piece" data-price="1199" data-product-url="product.php?slug=parade-ceremonial-belt">
            <div class="relative aspect-square bg-surface overflow-hidden">
              <a href="product.php?slug=parade-ceremonial-belt" class="block w-full h-full">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrDsluQrgRiFFJOLi5f2doui5h7CbyKm7yqQ643853dWYYiXide0BnpouieFDxCcKmft-DTcHZAiPTUOVaJmw_8oOKkAt3bDXgJfYwN1L4zTMVPaZRiHgm3Ejyd722I4IOvkgBWZPb273CxPhx5WNudNMEFz5lNPVqvMRwVklql5kxPNb4sV-5BthWmAuRM9uxveEbysfN3N5c_COqW5t-gUMShk4ihQirKUBASYeTfk1Cv_" alt="Parade Ceremonial Belt" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-slide-transition">
              </a>
              <span class="absolute top-3 left-3 bg-navy text-gold text-[11px] font-bold px-2 py-1 rounded">20% OFF</span>
              <button type="button" class="wishlist-btn absolute top-3 right-3 w-10 h-10 rounded-full bg-surface-card/90 hover:bg-surface-card text-navy shadow flex items-center justify-center transition-colors" aria-label="Add Parade Ceremonial Belt to Wishlist" aria-pressed="false">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">favorite_border</span>
              </button>
              <div class="absolute inset-x-3 bottom-3 opacity-0 group-hover:opacity-100 focus-within:opacity-100 transition-opacity duration-state-change">
                <button type="button" class="add-to-cart-btn w-full bg-gold hover:bg-gold/90 text-on-gold font-semibold text-xs py-2.5 px-4 rounded-lg shadow flex items-center justify-center gap-1.5">
                  <span class="material-symbols-outlined text-[16px]" aria-hidden="true">shopping_cart</span>
                  <span>Add to Cart</span>
                </button>
              </div>
            </div>
            <a href="product.php?slug=parade-ceremonial-belt" class="p-4 flex flex-col flex-1 gap-2">
              <div class="flex items-center justify-between gap-2">
                <span class="inline-flex items-center gap-0.5 bg-rating-green text-on-rating-green text-[11px] font-semibold px-1.5 py-0.5 rounded">
                  <span>4.7</span>
                  <span class="material-symbols-outlined text-[12px]" aria-hidden="true">star</span>
                </span>
                <span class="text-[11px] text-on-surface-variant font-medium">1 Piece</span>
              </div>
              <h3 class="font-headline text-sm font-semibold text-navy line-clamp-2 leading-snug">Parade Ceremonial Belt</h3>
              <div class="mt-auto pt-1 flex items-baseline gap-2">
                <span class="text-base font-bold text-navy">₹1,199</span>
                <span class="text-xs text-on-surface-variant line-through">₹1,499</span>
              </div>
            </a>
          </article>

          <!-- Product 4 -->
          <article class="product-card group bg-surface-card border border-outline-variant hover:border-gold rounded-xl overflow-hidden flex flex-col shadow-sm hover:shadow-md transition-all duration-state-change" data-product-id="oxford-shoes-black" data-product-title="Oxford Parade Shoes — Black" data-product-image="../../images/cat_shoes_black.jpg" data-product-unit="1 Pair" data-price="2499" data-product-url="product.php?slug=oxford-parade-shoes-black">
            <div class="relative aspect-square bg-surface overflow-hidden">
              <a href="product.php?slug=oxford-parade-shoes-black" class="block w-full h-full">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrAz-O-UCmhiihkUrRzmLYB7gtYFpVb_SN2DUnE-tr6-rlJMoDtvKBdpfxNwL-DJ2cAWfumPRJ7UCrAR8kOVMvf8WXltORUclKWALeyElRoosQpE8Ocs1JR5uj0cRyNjat_z22FAzDU0C7Iiz2tudueXs-xdDvCZJFhcqsjWnSRvUPLMb43Bglt48jNTsj28F_-LcukkBZVLRs1G80_Svn6VGVu92Fyv-5lODpWu0l3-0JhBsdrSUHG4nHk" alt="Oxford Parade Shoes Black" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-slide-transition">
              </a>
              <span class="absolute top-3 left-3 bg-navy text-gold text-[11px] font-bold px-2 py-1 rounded">17% OFF</span>
              <button type="button" class="wishlist-btn absolute top-3 right-3 w-10 h-10 rounded-full bg-surface-card/90 hover:bg-surface-card text-navy shadow flex items-center justify-center transition-colors" aria-label="Add Oxford Parade Shoes Black to Wishlist" aria-pressed="false">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">favorite_border</span>
              </button>
              <div class="absolute inset-x-3 bottom-3 opacity-0 group-hover:opacity-100 focus-within:opacity-100 transition-opacity duration-state-change">
                <button type="button" class="add-to-cart-btn w-full bg-gold hover:bg-gold/90 text-on-gold font-semibold text-xs py-2.5 px-4 rounded-lg shadow flex items-center justify-center gap-1.5">
                  <span class="material-symbols-outlined text-[16px]" aria-hidden="true">shopping_cart</span>
                  <span>Add to Cart</span>
                </button>
              </div>
            </div>
            <a href="product.php?slug=oxford-parade-shoes-black" class="p-4 flex flex-col flex-1 gap-2">
              <div class="flex items-center justify-between gap-2">
                <span class="inline-flex items-center gap-0.5 bg-rating-green text-on-rating-green text-[11px] font-semibold px-1.5 py-0.5 rounded">
                  <span>4.9</span>
                  <span class="material-symbols-outlined text-[12px]" aria-hidden="true">star</span>
                </span>
                <span class="text-[11px] text-on-surface-variant font-medium">1 Pair</span>
              </div>
              <h3 class="font-headline text-sm font-semibold text-navy line-clamp-2 leading-snug">Oxford Parade Shoes — Black</h3>
              <div class="mt-auto pt-1 flex items-baseline gap-2">
                <span class="text-base font-bold text-navy">₹2,499</span>
                <span class="text-xs text-on-surface-variant line-through">₹2,999</span>
              </div>
            </a>
          </article>
        </div>
      </section>

      <!-- Complete Your Uniform Bundle Section -->
      <section aria-label="Complete Your Uniform Bundle" class="max-w-7xl mx-auto w-full px-6">
        <div class="bg-navy text-on-navy rounded-2xl p-8 border border-gold/30 shadow-md grid grid-cols-12 gap-8 items-center">
          <div class="col-span-5 flex flex-col gap-3">
            <span class="inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-widest text-gold">
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">auto_awesome</span>
              <span>Value Uniform Bundle</span>
            </span>
            <h2 class="font-headline text-3xl font-bold text-on-navy leading-tight">Complete Your Uniform</h2>
            <p class="text-sm text-on-navy/85 leading-relaxed text-balance">Pair your Indian Navy Peak Cap, Commander Gold Epaulettes, and Parade Ceremonial Belt together and save ₹800 on the full ceremonial kit.</p>
            <div class="flex items-baseline gap-3 pt-1">
              <span class="text-2xl font-bold text-gold">₹3,197</span>
              <span class="text-sm text-on-navy/60 line-through">₹3,997</span>
              <span class="bg-gold-soft text-navy text-xs font-bold px-2 py-0.5 rounded">Save ₹800</span>
            </div>
            <div class="pt-2">
              <button id="desktop-bundle-add-btn" type="button" class="inline-flex items-center gap-2 bg-gold hover:bg-gold/90 text-on-gold font-bold text-sm px-6 py-3 rounded-lg shadow transition-colors duration-state-change">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add_shopping_cart</span>
                <span>Add All to Cart</span>
              </button>
            </div>
          </div>

          <div class="col-span-7 grid grid-cols-3 gap-4">
            <a href="product.php?slug=indian-navy-peak-cap" class="bg-surface-card text-navy rounded-xl p-3 flex flex-col gap-2 hover:ring-2 hover:ring-gold transition-all">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrBaVurEUrccfKO2FGyyzG-kOqotxvs9SooCngNMa2cSHZ3jy6CS-DGPl4ABarDktY1fgQ35ObDcsdJNiCWIG_JHuEOR-UytrhO5xcmcIyhaYnlIcvjfqQEO-LvbAKrpNpGEzWeuJZiZsA7XbDfSsKlgDcRnj_VCyqs68fgQ1H3C493wv7_V1RnNu6Xn8NBY_hQ8KKSRFKji7MVmQMWPpV48NhJk7U7kDW6lUAsBbjB4-e-cW-tA0qMPkBN4GZI" alt="Indian Navy Peak Cap" class="w-full aspect-square object-cover rounded-lg">
              <p class="text-xs font-semibold line-clamp-1">Indian Navy Peak Cap</p>
              <p class="text-xs font-bold text-navy">₹1,499 <span class="text-[11px] font-normal text-on-surface-variant">(1 Pc)</span></p>
            </a>
            <a href="product.php?slug=commander-gold-epaulettes" class="bg-surface-card text-navy rounded-xl p-3 flex flex-col gap-2 hover:ring-2 hover:ring-gold transition-all">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Commander Gold Epaulettes" class="w-full aspect-square object-cover rounded-lg">
              <p class="text-xs font-semibold line-clamp-1">Commander Epaulettes</p>
              <p class="text-xs font-bold text-navy">₹899 <span class="text-[11px] font-normal text-on-surface-variant">(1 Pair)</span></p>
            </a>
            <a href="product.php?slug=parade-ceremonial-belt" class="bg-surface-card text-navy rounded-xl p-3 flex flex-col gap-2 hover:ring-2 hover:ring-gold transition-all">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrDsluQrgRiFFJOLi5f2doui5h7CbyKm7yqQ643853dWYYiXide0BnpouieFDxCcKmft-DTcHZAiPTUOVaJmw_8oOKkAt3bDXgJfYwN1L4zTMVPaZRiHgm3Ejyd722I4IOvkgBWZPb273CxPhx5WNudNMEFz5lNPVqvMRwVklql5kxPNb4sV-5BthWmAuRM9uxveEbysfN3N5c_COqW5t-gUMShk4ihQirKUBASYeTfk1Cv_" alt="Parade Ceremonial Belt" class="w-full aspect-square object-cover rounded-lg">
              <p class="text-xs font-semibold line-clamp-1">Parade Ceremonial Belt</p>
              <p class="text-xs font-bold text-navy">₹1,199 <span class="text-[11px] font-normal text-on-surface-variant">(1 Pc)</span></p>
            </a>
          </div>
        </div>
      </section>

      <!-- New Arrivals (4-Col Grid) -->
      <section aria-label="New Arrivals" class="max-w-7xl mx-auto w-full px-6">
        <div class="flex items-end justify-between mb-6">
          <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-gold-dark mb-1">Fresh Stock</p>
            <h2 class="font-headline text-2xl font-bold text-navy leading-tight">New Arrivals</h2>
          </div>
          <a href="shop.php?sort=newest" class="inline-flex items-center gap-1 text-sm font-semibold text-navy hover:text-gold transition-colors">
            <span>View All Products</span>
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
          </a>
        </div>

        <div class="grid grid-cols-4 gap-5">
          <article class="product-card group bg-surface-card border border-outline-variant hover:border-gold rounded-xl overflow-hidden flex flex-col shadow-sm hover:shadow-md transition-all duration-state-change" data-product-id="merchant-navy-cap" data-product-title="Merchant Navy Officer Cap" data-product-image="../../images/cat_merchant_navy_cap.jpg" data-product-unit="1 Piece" data-price="1399" data-product-url="product.php?slug=merchant-navy-officer-cap">
            <div class="relative aspect-square bg-surface overflow-hidden">
              <a href="product.php?slug=merchant-navy-officer-cap" class="block w-full h-full">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrAaMy28-7IVNhfgn5jgXrUpeNYX2zog7PNvKt6Rl_QY-m5M3Of1afEVOGAto6QqG6f7aX4wy2xua8o346ICLf-W94xNsfnij2FOiYYVVFvlHjC65ak6JqAzXN7h6h9hqckN9lVXotE3ZMz4qFhxnn4huP04fMzOGw2p4ctCtMV-dotR7cD8sggHRHl8-oWZ68ckqXuqxNZ_JqJF_rlJihL6Wun4OfcgCsU-rF_PuLz9c5k89bN_Bz56ap32YD0JJQ" alt="Merchant Navy Officer Cap" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-slide-transition">
              </a>
              <span class="absolute top-3 left-3 bg-navy text-gold text-[11px] font-bold px-2 py-1 rounded">18% OFF</span>
              <button type="button" class="wishlist-btn absolute top-3 right-3 w-10 h-10 rounded-full bg-surface-card/90 hover:bg-surface-card text-navy shadow flex items-center justify-center transition-colors" aria-label="Add Merchant Navy Officer Cap to Wishlist" aria-pressed="false">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">favorite_border</span>
              </button>
              <div class="absolute inset-x-3 bottom-3 opacity-0 group-hover:opacity-100 focus-within:opacity-100 transition-opacity duration-state-change">
                <button type="button" class="add-to-cart-btn w-full bg-gold hover:bg-gold/90 text-on-gold font-semibold text-xs py-2.5 px-4 rounded-lg shadow flex items-center justify-center gap-1.5">
                  <span class="material-symbols-outlined text-[16px]" aria-hidden="true">shopping_cart</span>
                  <span>Add to Cart</span>
                </button>
              </div>
            </div>
            <a href="product.php?slug=merchant-navy-officer-cap" class="p-4 flex flex-col flex-1 gap-2">
              <div class="flex items-center justify-between gap-2">
                <span class="inline-flex items-center gap-0.5 bg-rating-green text-on-rating-green text-[11px] font-semibold px-1.5 py-0.5 rounded">
                  <span>4.8</span>
                  <span class="material-symbols-outlined text-[12px]" aria-hidden="true">star</span>
                </span>
                <span class="text-[11px] text-on-surface-variant font-medium">1 Piece</span>
              </div>
              <h3 class="font-headline text-sm font-semibold text-navy line-clamp-2 leading-snug">Merchant Navy Officer Cap</h3>
              <div class="mt-auto pt-1 flex items-baseline gap-2">
                <span class="text-base font-bold text-navy">₹1,399</span>
                <span class="text-xs text-on-surface-variant line-through">₹1,699</span>
              </div>
            </a>
          </article>

          <article class="product-card group bg-surface-card border border-outline-variant hover:border-gold rounded-xl overflow-hidden flex flex-col shadow-sm hover:shadow-md transition-all duration-state-change" data-product-id="army-wool-beret" data-product-title="Indian Army Wool Beret" data-product-image="../../images/cat_indian_army_beret.jpg" data-product-unit="1 Piece" data-price="699" data-product-url="product.php?slug=indian-army-wool-beret">
            <div class="relative aspect-square bg-surface overflow-hidden">
              <a href="product.php?slug=indian-army-wool-beret" class="block w-full h-full">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrBSAjCvf1jRuMTGOMzKmU3xVjl29uFcLYMbb2VhzPipBf5A5vVsb-TbMHwP4Vk2Yx20KR2oEa6zDwUzSU6UFRAcKXe5VEPKsSCXs_Nu92zxi-Z7JJ5DS_DGu3pKOftuHtAg1Tb056xZTdVa35JEBc9GMPJ7ors1-NP5F1r_irezhcGVoT8tE1NeS-jQ55t9ZA6bYJ8hLPzRmSZbfMkLTfXZWTdkDXySN4rWkBIySzGKrjuf5jy2MBPeat_3dFEXZ24" alt="Indian Army Wool Beret" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-slide-transition">
              </a>
              <span class="absolute top-3 left-3 bg-navy text-gold text-[11px] font-bold px-2 py-1 rounded">18% OFF</span>
              <button type="button" class="wishlist-btn absolute top-3 right-3 w-10 h-10 rounded-full bg-surface-card/90 hover:bg-surface-card text-navy shadow flex items-center justify-center transition-colors" aria-label="Add Indian Army Wool Beret to Wishlist" aria-pressed="false">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">favorite_border</span>
              </button>
              <div class="absolute inset-x-3 bottom-3 opacity-0 group-hover:opacity-100 focus-within:opacity-100 transition-opacity duration-state-change">
                <button type="button" class="add-to-cart-btn w-full bg-gold hover:bg-gold/90 text-on-gold font-semibold text-xs py-2.5 px-4 rounded-lg shadow flex items-center justify-center gap-1.5">
                  <span class="material-symbols-outlined text-[16px]" aria-hidden="true">shopping_cart</span>
                  <span>Add to Cart</span>
                </button>
              </div>
            </div>
            <a href="product.php?slug=indian-army-wool-beret" class="p-4 flex flex-col flex-1 gap-2">
              <div class="flex items-center justify-between gap-2">
                <span class="inline-flex items-center gap-0.5 bg-rating-green text-on-rating-green text-[11px] font-semibold px-1.5 py-0.5 rounded">
                  <span>4.9</span>
                  <span class="material-symbols-outlined text-[12px]" aria-hidden="true">star</span>
                </span>
                <span class="text-[11px] text-on-surface-variant font-medium">1 Piece</span>
              </div>
              <h3 class="font-headline text-sm font-semibold text-navy line-clamp-2 leading-snug">Indian Army Wool Beret</h3>
              <div class="mt-auto pt-1 flex items-baseline gap-2">
                <span class="text-base font-bold text-navy">₹699</span>
                <span class="text-xs text-on-surface-variant line-through">₹849</span>
              </div>
            </a>
          </article>

          <article class="product-card group bg-surface-card border border-outline-variant hover:border-gold rounded-xl overflow-hidden flex flex-col shadow-sm hover:shadow-md transition-all duration-state-change" data-product-id="white-deck-shoes" data-product-title="White Deck Parade Shoes" data-product-image="../../images/prod_shoes_white.jpg" data-product-unit="1 Pair" data-price="2299" data-product-url="product.php?slug=white-deck-parade-shoes">
            <div class="relative aspect-square bg-surface overflow-hidden">
              <a href="product.php?slug=white-deck-parade-shoes" class="block w-full h-full">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrATUDeqvMI0ouHUiMUFLKGYDEmFmtSuNL1BObWz-2hL96llo4suHr_-i1weR7BezXu73nqilU6gfFmmxpIHNH8OWpliCjwsofcs2snAtp-TiVRnqUjMlEs_VBRS_Weu99Iq2uQsJvzhXVawAantwBSRRCN6AqSX_aaFRuFexV3IpOCpYYGIbE-DLYH2MagWapmnJwg9noA-OyiP4IQfkhBihxSLdNzxHpW6qxkZdq7HJVgp9Czzj2xQkKRO" alt="White Deck Parade Shoes" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-slide-transition">
              </a>
              <span class="absolute top-3 left-3 bg-navy text-gold text-[11px] font-bold px-2 py-1 rounded">18% OFF</span>
              <button type="button" class="wishlist-btn absolute top-3 right-3 w-10 h-10 rounded-full bg-surface-card/90 hover:bg-surface-card text-navy shadow flex items-center justify-center transition-colors" aria-label="Add White Deck Parade Shoes to Wishlist" aria-pressed="false">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">favorite_border</span>
              </button>
              <div class="absolute inset-x-3 bottom-3 opacity-0 group-hover:opacity-100 focus-within:opacity-100 transition-opacity duration-state-change">
                <button type="button" class="add-to-cart-btn w-full bg-gold hover:bg-gold/90 text-on-gold font-semibold text-xs py-2.5 px-4 rounded-lg shadow flex items-center justify-center gap-1.5">
                  <span class="material-symbols-outlined text-[16px]" aria-hidden="true">shopping_cart</span>
                  <span>Add to Cart</span>
                </button>
              </div>
            </div>
            <a href="product.php?slug=white-deck-parade-shoes" class="p-4 flex flex-col flex-1 gap-2">
              <div class="flex items-center justify-between gap-2">
                <span class="inline-flex items-center gap-0.5 bg-rating-green text-on-rating-green text-[11px] font-semibold px-1.5 py-0.5 rounded">
                  <span>4.8</span>
                  <span class="material-symbols-outlined text-[12px]" aria-hidden="true">star</span>
                </span>
                <span class="text-[11px] text-on-surface-variant font-medium">1 Pair</span>
              </div>
              <h3 class="font-headline text-sm font-semibold text-navy line-clamp-2 leading-snug">White Deck Parade Shoes</h3>
              <div class="mt-auto pt-1 flex items-baseline gap-2">
                <span class="text-base font-bold text-navy">₹2,299</span>
                <span class="text-xs text-on-surface-variant line-through">₹2,799</span>
              </div>
            </a>
          </article>

          <article class="product-card group bg-surface-card border border-outline-variant hover:border-gold rounded-xl overflow-hidden flex flex-col shadow-sm hover:shadow-md transition-all duration-state-change" data-product-id="gold-wire-badges" data-product-title="Gold Wire Embroidered Badges" data-product-image="../../images/cat_badges.jpg" data-product-unit="1 Pair" data-price="799" data-product-url="product.php?slug=gold-wire-embroidered-badges">
            <div class="relative aspect-square bg-surface overflow-hidden">
              <a href="product.php?slug=gold-wire-embroidered-badges" class="block w-full h-full">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrDFfyyPPSQpuzouwLg23ZdTO37Hyz4VPYu9ei0CbBtHtB09LAw_JxIQD0bnHZcmLPCFoTesU-N-Bf_yKaYvF6uWM39A7MFfzH2h-nsUCB0QQl9WxwdFxEMlolXaWV8UxGJVQK3jAZtezpCvCXPZqvqegNbuRQ71PZPgZRvPuBzQHX2wW1jnajSZShsXlNvcu3MGMexQ6y2GVatmhZPNQJsw-xAl1db15MF-lXhEKICUKl9XgHs" alt="Gold Wire Embroidered Badges" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-slide-transition">
              </a>
              <span class="absolute top-3 left-3 bg-navy text-gold text-[11px] font-bold px-2 py-1 rounded">20% OFF</span>
              <button type="button" class="wishlist-btn absolute top-3 right-3 w-10 h-10 rounded-full bg-surface-card/90 hover:bg-surface-card text-navy shadow flex items-center justify-center transition-colors" aria-label="Add Gold Wire Embroidered Badges to Wishlist" aria-pressed="false">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">favorite_border</span>
              </button>
              <div class="absolute inset-x-3 bottom-3 opacity-0 group-hover:opacity-100 focus-within:opacity-100 transition-opacity duration-state-change">
                <button type="button" class="add-to-cart-btn w-full bg-gold hover:bg-gold/90 text-on-gold font-semibold text-xs py-2.5 px-4 rounded-lg shadow flex items-center justify-center gap-1.5">
                  <span class="material-symbols-outlined text-[16px]" aria-hidden="true">shopping_cart</span>
                  <span>Add to Cart</span>
                </button>
              </div>
            </div>
            <a href="product.php?slug=gold-wire-embroidered-badges" class="p-4 flex flex-col flex-1 gap-2">
              <div class="flex items-center justify-between gap-2">
                <span class="inline-flex items-center gap-0.5 bg-rating-green text-on-rating-green text-[11px] font-semibold px-1.5 py-0.5 rounded">
                  <span>4.9</span>
                  <span class="material-symbols-outlined text-[12px]" aria-hidden="true">star</span>
                </span>
                <span class="text-[11px] text-on-surface-variant font-medium">1 Pair</span>
              </div>
              <h3 class="font-headline text-sm font-semibold text-navy line-clamp-2 leading-snug">Gold Wire Embroidered Badges</h3>
              <div class="mt-auto pt-1 flex items-baseline gap-2">
                <span class="text-base font-bold text-navy">₹799</span>
                <span class="text-xs text-on-surface-variant line-through">₹999</span>
              </div>
            </a>
          </article>
        </div>
      </section>

      <!-- Why Choose RR Enterprises (4 Icon Cards) -->
      <section aria-label="Why Choose RR Enterprises" class="max-w-7xl mx-auto w-full px-6">
        <div class="text-center max-w-2xl mx-auto mb-8">
          <p class="text-xs font-semibold uppercase tracking-widest text-gold-dark mb-1">Our Promise</p>
          <h2 class="font-headline text-2xl font-bold text-navy leading-tight">Why Choose RR Enterprises</h2>
        </div>

        <div class="grid grid-cols-4 gap-5">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-6 flex flex-col gap-3 shadow-sm">
            <div class="w-12 h-12 rounded-xl bg-navy text-gold flex items-center justify-center">
              <span class="material-symbols-outlined text-[24px]" aria-hidden="true">military_tech</span>
            </div>
            <h3 class="font-headline text-base font-bold text-navy">Precision Craftsmanship</h3>
            <p class="text-xs text-on-surface-variant leading-relaxed">Hand-finished bullion embroidery, brass hardware, and durable stitching built for daily duty and ceremonial parades.</p>
          </div>

          <div class="bg-surface-card border border-outline-variant rounded-xl p-6 flex flex-col gap-3 shadow-sm">
            <div class="w-12 h-12 rounded-xl bg-navy text-gold flex items-center justify-center">
              <span class="material-symbols-outlined text-[24px]" aria-hidden="true">sell</span>
            </div>
            <h3 class="font-headline text-base font-bold text-navy">Direct Workshop Pricing</h3>
            <p class="text-xs text-on-surface-variant leading-relaxed">Transparent pricing straight from our Delhi Cantt workshop with no middleman markups on single or bulk orders.</p>
          </div>

          <div class="bg-surface-card border border-outline-variant rounded-xl p-6 flex flex-col gap-3 shadow-sm">
            <div class="w-12 h-12 rounded-xl bg-navy text-gold flex items-center justify-center">
              <span class="material-symbols-outlined text-[24px]" aria-hidden="true">rocket_launch</span>
            </div>
            <h3 class="font-headline text-base font-bold text-navy">Pan-India Dispatch</h3>
            <p class="text-xs text-on-surface-variant leading-relaxed">Same-day dispatch for in-stock accessories with reliable delivery to cantonments, naval bases, and port cities.</p>
          </div>

          <div class="bg-surface-card border border-outline-variant rounded-xl p-6 flex flex-col gap-3 shadow-sm">
            <div class="w-12 h-12 rounded-xl bg-navy text-gold flex items-center justify-center">
              <span class="material-symbols-outlined text-[24px]" aria-hidden="true">support_agent</span>
            </div>
            <h3 class="font-headline text-base font-bold text-navy">Dedicated Unit Desk</h3>
            <p class="text-xs text-on-surface-variant leading-relaxed">Fast WhatsApp assistance for custom academy crests, battalion bulk quotes, and GST billing support.</p>
          </div>
        </div>
      </section>

      <!-- Best Sellers (4-Col Grid) -->
      <section aria-label="Best Sellers" class="max-w-7xl mx-auto w-full px-6">
        <div class="flex items-end justify-between mb-6">
          <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-gold-dark mb-1">Most Ordered</p>
            <h2 class="font-headline text-2xl font-bold text-navy leading-tight">Best Sellers</h2>
          </div>
          <a href="shop.php?sort=bestsellers" class="inline-flex items-center gap-1 text-sm font-semibold text-navy hover:text-gold transition-colors">
            <span>View All Products</span>
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
          </a>
        </div>

        <div class="grid grid-cols-4 gap-5">
          <article class="product-card group bg-surface-card border border-outline-variant hover:border-gold rounded-xl overflow-hidden flex flex-col shadow-sm hover:shadow-md transition-all duration-state-change" data-product-id="bs-epaulettes" data-product-title="2nd Officer Gold Epaulettes" data-product-image="../../images/cat_epaulettes.jpg" data-product-unit="1 Pair" data-price="799" data-product-url="product.php?slug=second-officer-gold-epaulettes">
            <div class="relative aspect-square bg-surface overflow-hidden">
              <a href="product.php?slug=second-officer-gold-epaulettes" class="block w-full h-full">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="2nd Officer Gold Epaulettes" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-slide-transition">
              </a>
              <span class="absolute top-3 left-3 bg-navy text-gold text-[11px] font-bold px-2 py-1 rounded">20% OFF</span>
              <button type="button" class="wishlist-btn absolute top-3 right-3 w-10 h-10 rounded-full bg-surface-card/90 hover:bg-surface-card text-navy shadow flex items-center justify-center transition-colors" aria-label="Add 2nd Officer Gold Epaulettes to Wishlist" aria-pressed="false">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">favorite_border</span>
              </button>
              <div class="absolute inset-x-3 bottom-3 opacity-0 group-hover:opacity-100 focus-within:opacity-100 transition-opacity duration-state-change">
                <button type="button" class="add-to-cart-btn w-full bg-gold hover:bg-gold/90 text-on-gold font-semibold text-xs py-2.5 px-4 rounded-lg shadow flex items-center justify-center gap-1.5">
                  <span class="material-symbols-outlined text-[16px]" aria-hidden="true">shopping_cart</span>
                  <span>Add to Cart</span>
                </button>
              </div>
            </div>
            <a href="product.php?slug=second-officer-gold-epaulettes" class="p-4 flex flex-col flex-1 gap-2">
              <div class="flex items-center justify-between gap-2">
                <span class="inline-flex items-center gap-0.5 bg-rating-green text-on-rating-green text-[11px] font-semibold px-1.5 py-0.5 rounded">
                  <span>4.9</span>
                  <span class="material-symbols-outlined text-[12px]" aria-hidden="true">star</span>
                </span>
                <span class="text-[11px] text-on-surface-variant font-medium">1 Pair</span>
              </div>
              <h3 class="font-headline text-sm font-semibold text-navy line-clamp-2 leading-snug">2nd Officer Gold Epaulettes</h3>
              <div class="mt-auto pt-1 flex items-baseline gap-2">
                <span class="text-base font-bold text-navy">₹799</span>
                <span class="text-xs text-on-surface-variant line-through">₹999</span>
              </div>
            </a>
          </article>

          <article class="product-card group bg-surface-card border border-outline-variant hover:border-gold rounded-xl overflow-hidden flex flex-col shadow-sm hover:shadow-md transition-all duration-state-change" data-product-id="bs-webbing-belt" data-product-title="Nylon Webbing Utility Belt" data-product-image="../../images/cat_belts.jpg" data-product-unit="1 Piece" data-price="549" data-product-url="product.php?slug=nylon-webbing-utility-belt">
            <div class="relative aspect-square bg-surface overflow-hidden">
              <a href="product.php?slug=nylon-webbing-utility-belt" class="block w-full h-full">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrDsluQrgRiFFJOLi5f2doui5h7CbyKm7yqQ643853dWYYiXide0BnpouieFDxCcKmft-DTcHZAiPTUOVaJmw_8oOKkAt3bDXgJfYwN1L4zTMVPaZRiHgm3Ejyd722I4IOvkgBWZPb273CxPhx5WNudNMEFz5lNPVqvMRwVklql5kxPNb4sV-5BthWmAuRM9uxveEbysfN3N5c_COqW5t-gUMShk4ihQirKUBASYeTfk1Cv_" alt="Nylon Webbing Utility Belt" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-slide-transition">
              </a>
              <span class="absolute top-3 left-3 bg-navy text-gold text-[11px] font-bold px-2 py-1 rounded">21% OFF</span>
              <button type="button" class="wishlist-btn absolute top-3 right-3 w-10 h-10 rounded-full bg-surface-card/90 hover:bg-surface-card text-navy shadow flex items-center justify-center transition-colors" aria-label="Add Nylon Webbing Utility Belt to Wishlist" aria-pressed="false">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">favorite_border</span>
              </button>
              <div class="absolute inset-x-3 bottom-3 opacity-0 group-hover:opacity-100 focus-within:opacity-100 transition-opacity duration-state-change">
                <button type="button" class="add-to-cart-btn w-full bg-gold hover:bg-gold/90 text-on-gold font-semibold text-xs py-2.5 px-4 rounded-lg shadow flex items-center justify-center gap-1.5">
                  <span class="material-symbols-outlined text-[16px]" aria-hidden="true">shopping_cart</span>
                  <span>Add to Cart</span>
                </button>
              </div>
            </div>
            <a href="product.php?slug=nylon-webbing-utility-belt" class="p-4 flex flex-col flex-1 gap-2">
              <div class="flex items-center justify-between gap-2">
                <span class="inline-flex items-center gap-0.5 bg-rating-green text-on-rating-green text-[11px] font-semibold px-1.5 py-0.5 rounded">
                  <span>4.7</span>
                  <span class="material-symbols-outlined text-[12px]" aria-hidden="true">star</span>
                </span>
                <span class="text-[11px] text-on-surface-variant font-medium">1 Piece</span>
              </div>
              <h3 class="font-headline text-sm font-semibold text-navy line-clamp-2 leading-snug">Nylon Webbing Utility Belt</h3>
              <div class="mt-auto pt-1 flex items-baseline gap-2">
                <span class="text-base font-bold text-navy">₹549</span>
                <span class="text-xs text-on-surface-variant line-through">₹699</span>
              </div>
            </a>
          </article>

          <article class="product-card group bg-surface-card border border-outline-variant hover:border-gold rounded-xl overflow-hidden flex flex-col shadow-sm hover:shadow-md transition-all duration-state-change" data-product-id="bs-navy-cap" data-product-title="Naval Officer Dress Cap" data-product-image="../../images/cat_indian_navy_cap.jpg" data-product-unit="1 Piece" data-price="1599" data-product-url="product.php?slug=naval-officer-dress-cap">
            <div class="relative aspect-square bg-surface overflow-hidden">
              <a href="product.php?slug=naval-officer-dress-cap" class="block w-full h-full">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrBaVurEUrccfKO2FGyyzG-kOqotxvs9SooCngNMa2cSHZ3jy6CS-DGPl4ABarDktY1fgQ35ObDcsdJNiCWIG_JHuEOR-UytrhO5xcmcIyhaYnlIcvjfqQEO-LvbAKrpNpGEzWeuJZiZsA7XbDfSsKlgDcRnj_VCyqs68fgQ1H3C493wv7_V1RnNu6Xn8NBY_hQ8KKSRFKji7MVmQMWPpV48NhJk7U7kDW6lUAsBbjB4-e-cW-tA0qMPkBN4GZI" alt="Naval Officer Dress Cap" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-slide-transition">
              </a>
              <span class="absolute top-3 left-3 bg-navy text-gold text-[11px] font-bold px-2 py-1 rounded">16% OFF</span>
              <button type="button" class="wishlist-btn absolute top-3 right-3 w-10 h-10 rounded-full bg-surface-card/90 hover:bg-surface-card text-navy shadow flex items-center justify-center transition-colors" aria-label="Add Naval Officer Dress Cap to Wishlist" aria-pressed="false">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">favorite_border</span>
              </button>
              <div class="absolute inset-x-3 bottom-3 opacity-0 group-hover:opacity-100 focus-within:opacity-100 transition-opacity duration-state-change">
                <button type="button" class="add-to-cart-btn w-full bg-gold hover:bg-gold/90 text-on-gold font-semibold text-xs py-2.5 px-4 rounded-lg shadow flex items-center justify-center gap-1.5">
                  <span class="material-symbols-outlined text-[16px]" aria-hidden="true">shopping_cart</span>
                  <span>Add to Cart</span>
                </button>
              </div>
            </div>
            <a href="product.php?slug=naval-officer-dress-cap" class="p-4 flex flex-col flex-1 gap-2">
              <div class="flex items-center justify-between gap-2">
                <span class="inline-flex items-center gap-0.5 bg-rating-green text-on-rating-green text-[11px] font-semibold px-1.5 py-0.5 rounded">
                  <span>4.9</span>
                  <span class="material-symbols-outlined text-[12px]" aria-hidden="true">star</span>
                </span>
                <span class="text-[11px] text-on-surface-variant font-medium">1 Piece</span>
              </div>
              <h3 class="font-headline text-sm font-semibold text-navy line-clamp-2 leading-snug">Naval Officer Dress Cap</h3>
              <div class="mt-auto pt-1 flex items-baseline gap-2">
                <span class="text-base font-bold text-navy">₹1,599</span>
                <span class="text-xs text-on-surface-variant line-through">₹1,899</span>
              </div>
            </a>
          </article>

          <article class="product-card group bg-surface-card border border-outline-variant hover:border-gold rounded-xl overflow-hidden flex flex-col shadow-sm hover:shadow-md transition-all duration-state-change" data-product-id="bs-tie-pin" data-product-title="Naval Anchor Brass Tie Pin" data-product-image="../../images/cat_badges.jpg" data-product-unit="1 Piece" data-price="449" data-product-url="product.php?slug=naval-anchor-brass-tie-pin">
            <div class="relative aspect-square bg-surface overflow-hidden">
              <a href="product.php?slug=naval-anchor-brass-tie-pin" class="block w-full h-full">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrDFfyyPPSQpuzouwLg23ZdTO37Hyz4VPYu9ei0CbBtHtB09LAw_JxIQD0bnHZcmLPCFoTesU-N-Bf_yKaYvF6uWM39A7MFfzH2h-nsUCB0QQl9WxwdFxEMlolXaWV8UxGJVQK3jAZtezpCvCXPZqvqegNbuRQ71PZPgZRvPuBzQHX2wW1jnajSZShsXlNvcu3MGMexQ6y2GVatmhZPNQJsw-xAl1db15MF-lXhEKICUKl9XgHs" alt="Naval Anchor Brass Tie Pin" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-slide-transition">
              </a>
              <span class="absolute top-3 left-3 bg-navy text-gold text-[11px] font-bold px-2 py-1 rounded">18% OFF</span>
              <button type="button" class="wishlist-btn absolute top-3 right-3 w-10 h-10 rounded-full bg-surface-card/90 hover:bg-surface-card text-navy shadow flex items-center justify-center transition-colors" aria-label="Add Naval Anchor Brass Tie Pin to Wishlist" aria-pressed="false">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">favorite_border</span>
              </button>
              <div class="absolute inset-x-3 bottom-3 opacity-0 group-hover:opacity-100 focus-within:opacity-100 transition-opacity duration-state-change">
                <button type="button" class="add-to-cart-btn w-full bg-gold hover:bg-gold/90 text-on-gold font-semibold text-xs py-2.5 px-4 rounded-lg shadow flex items-center justify-center gap-1.5">
                  <span class="material-symbols-outlined text-[16px]" aria-hidden="true">shopping_cart</span>
                  <span>Add to Cart</span>
                </button>
              </div>
            </div>
            <a href="product.php?slug=naval-anchor-brass-tie-pin" class="p-4 flex flex-col flex-1 gap-2">
              <div class="flex items-center justify-between gap-2">
                <span class="inline-flex items-center gap-0.5 bg-rating-green text-on-rating-green text-[11px] font-semibold px-1.5 py-0.5 rounded">
                  <span>4.8</span>
                  <span class="material-symbols-outlined text-[12px]" aria-hidden="true">star</span>
                </span>
                <span class="text-[11px] text-on-surface-variant font-medium">1 Piece</span>
              </div>
              <h3 class="font-headline text-sm font-semibold text-navy line-clamp-2 leading-snug">Naval Anchor Brass Tie Pin</h3>
              <div class="mt-auto pt-1 flex items-baseline gap-2">
                <span class="text-base font-bold text-navy">₹449</span>
                <span class="text-xs text-on-surface-variant line-through">₹549</span>
              </div>
            </a>
          </article>
        </div>
      </section>

      <!-- Recommended Products (4-Col Grid) -->
      <section aria-label="Recommended Products" class="max-w-7xl mx-auto w-full px-6">
        <div class="flex items-end justify-between mb-6">
          <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-gold-dark mb-1">Curated For You</p>
            <h2 class="font-headline text-2xl font-bold text-navy leading-tight">Recommended Products</h2>
          </div>
          <a href="shop.php" class="inline-flex items-center gap-1 text-sm font-semibold text-navy hover:text-gold transition-colors">
            <span>View All Products</span>
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
          </a>
        </div>

        <div class="grid grid-cols-4 gap-5">
          <article class="product-card group bg-surface-card border border-outline-variant hover:border-gold rounded-xl overflow-hidden flex flex-col shadow-sm hover:shadow-md transition-all duration-state-change" data-product-id="rec-sword-knot" data-product-title="Ceremonial Officer Sword Knot" data-product-image="../../images/cat_badges.jpg" data-product-unit="1 Piece" data-price="649" data-product-url="product.php?slug=ceremonial-officer-sword-knot">
            <div class="relative aspect-square bg-surface overflow-hidden">
              <a href="product.php?slug=ceremonial-officer-sword-knot" class="block w-full h-full">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrDFfyyPPSQpuzouwLg23ZdTO37Hyz4VPYu9ei0CbBtHtB09LAw_JxIQD0bnHZcmLPCFoTesU-N-Bf_yKaYvF6uWM39A7MFfzH2h-nsUCB0QQl9WxwdFxEMlolXaWV8UxGJVQK3jAZtezpCvCXPZqvqegNbuRQ71PZPgZRvPuBzQHX2wW1jnajSZShsXlNvcu3MGMexQ6y2GVatmhZPNQJsw-xAl1db15MF-lXhEKICUKl9XgHs" alt="Ceremonial Officer Sword Knot" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-slide-transition">
              </a>
              <span class="absolute top-3 left-3 bg-navy text-gold text-[11px] font-bold px-2 py-1 rounded">19% OFF</span>
              <button type="button" class="wishlist-btn absolute top-3 right-3 w-10 h-10 rounded-full bg-surface-card/90 hover:bg-surface-card text-navy shadow flex items-center justify-center transition-colors" aria-label="Add Ceremonial Officer Sword Knot to Wishlist" aria-pressed="false">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">favorite_border</span>
              </button>
              <div class="absolute inset-x-3 bottom-3 opacity-0 group-hover:opacity-100 focus-within:opacity-100 transition-opacity duration-state-change">
                <button type="button" class="add-to-cart-btn w-full bg-gold hover:bg-gold/90 text-on-gold font-semibold text-xs py-2.5 px-4 rounded-lg shadow flex items-center justify-center gap-1.5">
                  <span class="material-symbols-outlined text-[16px]" aria-hidden="true">shopping_cart</span>
                  <span>Add to Cart</span>
                </button>
              </div>
            </div>
            <a href="product.php?slug=ceremonial-officer-sword-knot" class="p-4 flex flex-col flex-1 gap-2">
              <div class="flex items-center justify-between gap-2">
                <span class="inline-flex items-center gap-0.5 bg-rating-green text-on-rating-green text-[11px] font-semibold px-1.5 py-0.5 rounded">
                  <span>4.8</span>
                  <span class="material-symbols-outlined text-[12px]" aria-hidden="true">star</span>
                </span>
                <span class="text-[11px] text-on-surface-variant font-medium">1 Piece</span>
              </div>
              <h3 class="font-headline text-sm font-semibold text-navy line-clamp-2 leading-snug">Ceremonial Officer Sword Knot</h3>
              <div class="mt-auto pt-1 flex items-baseline gap-2">
                <span class="text-base font-bold text-navy">₹649</span>
                <span class="text-xs text-on-surface-variant line-through">₹799</span>
              </div>
            </a>
          </article>

          <article class="product-card group bg-surface-card border border-outline-variant hover:border-gold rounded-xl overflow-hidden flex flex-col shadow-sm hover:shadow-md transition-all duration-state-change" data-product-id="rec-oxford-black" data-product-title="Glossy Leather Oxford Shoes" data-product-image="../../images/cat_shoes_black.jpg" data-product-unit="1 Pair" data-price="2399" data-product-url="product.php?slug=glossy-leather-oxford-shoes">
            <div class="relative aspect-square bg-surface overflow-hidden">
              <a href="product.php?slug=glossy-leather-oxford-shoes" class="block w-full h-full">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrAz-O-UCmhiihkUrRzmLYB7gtYFpVb_SN2DUnE-tr6-rlJMoDtvKBdpfxNwL-DJ2cAWfumPRJ7UCrAR8kOVMvf8WXltORUclKWALeyElRoosQpE8Ocs1JR5uj0cRyNjat_z22FAzDU0C7Iiz2tudueXs-xdDvCZJFhcqsjWnSRvUPLMb43Bglt48jNTsj28F_-LcukkBZVLRs1G80_Svn6VGVu92Fyv-5lODpWu0l3-0JhBsdrSUHG4nHk" alt="Glossy Leather Oxford Shoes" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-slide-transition">
              </a>
              <span class="absolute top-3 left-3 bg-navy text-gold text-[11px] font-bold px-2 py-1 rounded">17% OFF</span>
              <button type="button" class="wishlist-btn absolute top-3 right-3 w-10 h-10 rounded-full bg-surface-card/90 hover:bg-surface-card text-navy shadow flex items-center justify-center transition-colors" aria-label="Add Glossy Leather Oxford Shoes to Wishlist" aria-pressed="false">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">favorite_border</span>
              </button>
              <div class="absolute inset-x-3 bottom-3 opacity-0 group-hover:opacity-100 focus-within:opacity-100 transition-opacity duration-state-change">
                <button type="button" class="add-to-cart-btn w-full bg-gold hover:bg-gold/90 text-on-gold font-semibold text-xs py-2.5 px-4 rounded-lg shadow flex items-center justify-center gap-1.5">
                  <span class="material-symbols-outlined text-[16px]" aria-hidden="true">shopping_cart</span>
                  <span>Add to Cart</span>
                </button>
              </div>
            </div>
            <a href="product.php?slug=glossy-leather-oxford-shoes" class="p-4 flex flex-col flex-1 gap-2">
              <div class="flex items-center justify-between gap-2">
                <span class="inline-flex items-center gap-0.5 bg-rating-green text-on-rating-green text-[11px] font-semibold px-1.5 py-0.5 rounded">
                  <span>4.9</span>
                  <span class="material-symbols-outlined text-[12px]" aria-hidden="true">star</span>
                </span>
                <span class="text-[11px] text-on-surface-variant font-medium">1 Pair</span>
              </div>
              <h3 class="font-headline text-sm font-semibold text-navy line-clamp-2 leading-snug">Glossy Leather Oxford Shoes</h3>
              <div class="mt-auto pt-1 flex items-baseline gap-2">
                <span class="text-base font-bold text-navy">₹2,399</span>
                <span class="text-xs text-on-surface-variant line-through">₹2,899</span>
              </div>
            </a>
          </article>

          <article class="product-card group bg-surface-card border border-outline-variant hover:border-gold rounded-xl overflow-hidden flex flex-col shadow-sm hover:shadow-md transition-all duration-state-change" data-product-id="rec-merchant-cap" data-product-title="Master Mariner Peak Cap" data-product-image="../../images/cat_merchant_navy_cap.jpg" data-product-unit="1 Piece" data-price="1499" data-product-url="product.php?slug=master-mariner-peak-cap">
            <div class="relative aspect-square bg-surface overflow-hidden">
              <a href="product.php?slug=master-mariner-peak-cap" class="block w-full h-full">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrAaMy28-7IVNhfgn5jgXrUpeNYX2zog7PNvKt6Rl_QY-m5M3Of1afEVOGAto6QqG6f7aX4wy2xua8o346ICLf-W94xNsfnij2FOiYYVVFvlHjC65ak6JqAzXN7h6h9hqckN9lVXotE3ZMz4qFhxnn4huP04fMzOGw2p4ctCtMV-dotR7cD8sggHRHl8-oWZ68ckqXuqxNZ_JqJF_rlJihL6Wun4OfcgCsU-rF_PuLz9c5k89bN_Bz56ap32YD0JJQ" alt="Master Mariner Peak Cap" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-slide-transition">
              </a>
              <span class="absolute top-3 left-3 bg-navy text-gold text-[11px] font-bold px-2 py-1 rounded">17% OFF</span>
              <button type="button" class="wishlist-btn absolute top-3 right-3 w-10 h-10 rounded-full bg-surface-card/90 hover:bg-surface-card text-navy shadow flex items-center justify-center transition-colors" aria-label="Add Master Mariner Peak Cap to Wishlist" aria-pressed="false">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">favorite_border</span>
              </button>
              <div class="absolute inset-x-3 bottom-3 opacity-0 group-hover:opacity-100 focus-within:opacity-100 transition-opacity duration-state-change">
                <button type="button" class="add-to-cart-btn w-full bg-gold hover:bg-gold/90 text-on-gold font-semibold text-xs py-2.5 px-4 rounded-lg shadow flex items-center justify-center gap-1.5">
                  <span class="material-symbols-outlined text-[16px]" aria-hidden="true">shopping_cart</span>
                  <span>Add to Cart</span>
                </button>
              </div>
            </div>
            <a href="product.php?slug=master-mariner-peak-cap" class="p-4 flex flex-col flex-1 gap-2">
              <div class="flex items-center justify-between gap-2">
                <span class="inline-flex items-center gap-0.5 bg-rating-green text-on-rating-green text-[11px] font-semibold px-1.5 py-0.5 rounded">
                  <span>4.8</span>
                  <span class="material-symbols-outlined text-[12px]" aria-hidden="true">star</span>
                </span>
                <span class="text-[11px] text-on-surface-variant font-medium">1 Piece</span>
              </div>
              <h3 class="font-headline text-sm font-semibold text-navy line-clamp-2 leading-snug">Master Mariner Peak Cap</h3>
              <div class="mt-auto pt-1 flex items-baseline gap-2">
                <span class="text-base font-bold text-navy">₹1,499</span>
                <span class="text-xs text-on-surface-variant line-through">₹1,799</span>
              </div>
            </a>
          </article>

          <article class="product-card group bg-surface-card border border-outline-variant hover:border-gold rounded-xl overflow-hidden flex flex-col shadow-sm hover:shadow-md transition-all duration-state-change" data-product-id="rec-army-beret" data-product-title="Regimental Green Wool Beret" data-product-image="../../images/cat_indian_army_beret.jpg" data-product-unit="1 Piece" data-price="649" data-product-url="product.php?slug=regimental-green-wool-beret">
            <div class="relative aspect-square bg-surface overflow-hidden">
              <a href="product.php?slug=regimental-green-wool-beret" class="block w-full h-full">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrBSAjCvf1jRuMTGOMzKmU3xVjl29uFcLYMbb2VhzPipBf5A5vVsb-TbMHwP4Vk2Yx20KR2oEa6zDwUzSU6UFRAcKXe5VEPKsSCXs_Nu92zxi-Z7JJ5DS_DGu3pKOftuHtAg1Tb056xZTdVa35JEBc9GMPJ7ors1-NP5F1r_irezhcGVoT8tE1NeS-jQ55t9ZA6bYJ8hLPzRmSZbfMkLTfXZWTdkDXySN4rWkBIySzGKrjuf5jy2MBPeat_3dFEXZ24" alt="Regimental Green Wool Beret" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-slide-transition">
              </a>
              <span class="absolute top-3 left-3 bg-navy text-gold text-[11px] font-bold px-2 py-1 rounded">19% OFF</span>
              <button type="button" class="wishlist-btn absolute top-3 right-3 w-10 h-10 rounded-full bg-surface-card/90 hover:bg-surface-card text-navy shadow flex items-center justify-center transition-colors" aria-label="Add Regimental Green Wool Beret to Wishlist" aria-pressed="false">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">favorite_border</span>
              </button>
              <div class="absolute inset-x-3 bottom-3 opacity-0 group-hover:opacity-100 focus-within:opacity-100 transition-opacity duration-state-change">
                <button type="button" class="add-to-cart-btn w-full bg-gold hover:bg-gold/90 text-on-gold font-semibold text-xs py-2.5 px-4 rounded-lg shadow flex items-center justify-center gap-1.5">
                  <span class="material-symbols-outlined text-[16px]" aria-hidden="true">shopping_cart</span>
                  <span>Add to Cart</span>
                </button>
              </div>
            </div>
            <a href="product.php?slug=regimental-green-wool-beret" class="p-4 flex flex-col flex-1 gap-2">
              <div class="flex items-center justify-between gap-2">
                <span class="inline-flex items-center gap-0.5 bg-rating-green text-on-rating-green text-[11px] font-semibold px-1.5 py-0.5 rounded">
                  <span>4.9</span>
                  <span class="material-symbols-outlined text-[12px]" aria-hidden="true">star</span>
                </span>
                <span class="text-[11px] text-on-surface-variant font-medium">1 Piece</span>
              </div>
              <h3 class="font-headline text-sm font-semibold text-navy line-clamp-2 leading-snug">Regimental Green Wool Beret</h3>
              <div class="mt-auto pt-1 flex items-baseline gap-2">
                <span class="text-base font-bold text-navy">₹649</span>
                <span class="text-xs text-on-surface-variant line-through">₹799</span>
              </div>
            </a>
          </article>
        </div>
      </section>

      <!-- Customer Reviews with Verified Buyer Tags -->
      <section aria-label="Customer Reviews" class="max-w-7xl mx-auto w-full px-6">
        <div class="flex items-end justify-between mb-6">
          <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-gold-dark mb-1">Trusted By Personnel</p>
            <h2 class="font-headline text-2xl font-bold text-navy leading-tight">Customer Reviews</h2>
          </div>
          <span class="text-xs font-semibold text-on-surface-variant">4.8 / 5 Average Rating Across Orders</span>
        </div>

        <div class="grid grid-cols-3 gap-5">
          <article class="bg-surface-card border border-outline-variant rounded-xl p-6 flex flex-col gap-3 shadow-sm">
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-1 text-gold" aria-label="5 out of 5 stars">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">star</span>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">star</span>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">star</span>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">star</span>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">star</span>
              </div>
              <span class="inline-flex items-center gap-1 bg-rating-green text-on-rating-green text-[11px] font-semibold px-2 py-0.5 rounded-full">
                <span class="material-symbols-outlined text-[13px]" aria-hidden="true">verified</span>
                <span>Verified Buyer</span>
              </span>
            </div>
            <p class="text-sm text-navy leading-relaxed">&#34;The Indian Navy Peak Cap arrived crisp and well-packed in a rigid box. Gold bullion embroidery on the visor is sharp and clean.&#34;</p>
            <div class="mt-auto pt-2 border-t border-outline-variant flex items-center justify-between text-xs text-on-surface-variant">
              <span class="font-semibold text-navy">Cdr. Rajesh Nair</span>
              <span>Kochi, Kerala</span>
            </div>
          </article>

          <article class="bg-surface-card border border-outline-variant rounded-xl p-6 flex flex-col gap-3 shadow-sm">
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-1 text-gold" aria-label="5 out of 5 stars">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">star</span>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">star</span>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">star</span>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">star</span>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">star</span>
              </div>
              <span class="inline-flex items-center gap-1 bg-rating-green text-on-rating-green text-[11px] font-semibold px-2 py-0.5 rounded-full">
                <span class="material-symbols-outlined text-[13px]" aria-hidden="true">verified</span>
                <span>Verified Buyer</span>
              </span>
            </div>
            <p class="text-sm text-navy leading-relaxed">&#34;Ordered 2nd Officer epaulettes and white deck parade shoes before joining ship. Quick delivery to Mumbai with proper GST invoice.&#34;</p>
            <div class="mt-auto pt-2 border-t border-outline-variant flex items-center justify-between text-xs text-on-surface-variant">
              <span class="font-semibold text-navy">2/O Vikramjit Singh</span>
              <span>Mumbai, Maharashtra</span>
            </div>
          </article>

          <article class="bg-surface-card border border-outline-variant rounded-xl p-6 flex flex-col gap-3 shadow-sm">
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-1 text-gold" aria-label="5 out of 5 stars">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">star</span>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">star</span>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">star</span>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">star</span>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">star</span>
              </div>
              <span class="inline-flex items-center gap-1 bg-rating-green text-on-rating-green text-[11px] font-semibold px-2 py-0.5 rounded-full">
                <span class="material-symbols-outlined text-[13px]" aria-hidden="true">verified</span>
                <span>Verified Buyer</span>
              </span>
            </div>
            <p class="text-sm text-navy leading-relaxed">&#34;Placed a bulk order for 40 wool berets and ceremonial belts for our cadet wing. Consistent sizing and prompt WhatsApp coordination.&#34;</p>
            <div class="mt-auto pt-2 border-t border-outline-variant flex items-center justify-between text-xs text-on-surface-variant">
              <span class="font-semibold text-navy">Sub. Maj. Harpreet Gill</span>
              <span>Dehradun, Uttarakhand</span>
            </div>
          </article>
        </div>
      </section>

      <!-- Recently Viewed Row (Hidden when localStorage history is empty) -->
      <section id="recently-viewed-section" aria-label="Recently Viewed Products" class="hidden max-w-7xl mx-auto w-full px-6">
        <div class="flex items-end justify-between mb-6">
          <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-gold mb-1">Continue Browsing</p>
            <h2 class="font-headline text-2xl font-bold text-navy leading-tight">Recently Viewed</h2>
          </div>
        </div>
        <div id="recently-viewed-grid" class="grid grid-cols-4 gap-5"></div>
      </section>

      <!-- Bulk Order Enquiry Banner -->
      <section aria-label="Bulk Order Enquiry" class="max-w-7xl mx-auto w-full px-6">
        <div class="bg-navy text-on-navy rounded-2xl p-8 flex items-center justify-between gap-8 border border-gold/30 shadow-sm">
          <div class="max-w-2xl flex flex-col gap-2">
            <span class="text-xs font-semibold uppercase tracking-widest text-gold">Academies, Regiments &amp; Shipping Companies</span>
            <h2 class="font-headline text-2xl font-bold text-on-navy leading-tight">Need Bulk Uniform Kits or Custom Insignia?</h2>
            <p class="text-sm text-on-navy/85 leading-relaxed">Get priority workshop rates, custom crest embroidery, and GST invoicing for unit, cadet, and crew orders of 20+ sets.</p>
          </div>
          <div class="flex items-center gap-3 shrink-0">
            <a href="contact.php?type=bulk-order" class="bg-gold hover:bg-gold/90 text-on-gold font-bold text-sm px-6 py-3 rounded-lg transition-colors duration-state-change">Request Bulk Quote</a>
            <a href="https://wa.me/919999999999?text=Hello%20RR%20Enterprises%2C%20I%20would%20like%20a%20bulk%20order%20quote." target="_blank" rel="noopener noreferrer" class="bg-whatsapp hover:bg-whatsapp/90 text-on-whatsapp font-semibold text-sm px-5 py-3 rounded-lg inline-flex items-center gap-2 transition-colors duration-state-change">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chat</span>
              <span>WhatsApp Desk</span>
            </a>
          </div>
        </div>
      </section>
    </main>

    <!-- Dark Navy Footer -->
    <footer class="bg-navy text-on-navy border-t border-gold/30">
      <!-- Newsletter Strip -->
      <div class="border-b border-on-navy/10">
        <div class="max-w-7xl mx-auto px-6 py-8 flex items-center justify-between gap-8">
          <div>
            <h2 class="font-headline text-lg font-bold text-on-navy">Stay Updated on New Arrivals &amp; Unit Offers</h2>
            <p class="text-xs text-on-navy/75 mt-1">Subscribe for restock alerts on ceremonial gear and seasonal uniform bundles.</p>
          </div>
          <form id="desktop-newsletter-form" class="flex items-center gap-2 w-full max-w-md">
            <label for="newsletter-email" class="sr-only">Email address</label>
            <input id="newsletter-email" type="email" required placeholder="Enter your email address" class="flex-1 bg-navy-light border border-on-navy/20 focus:border-gold focus:ring-1 focus:ring-gold rounded-lg px-4 py-2.5 text-sm text-on-navy placeholder:text-on-navy/50">
            <button type="submit" class="bg-gold hover:bg-gold/90 text-on-gold font-bold text-sm px-5 py-2.5 rounded-lg shrink-0 transition-colors duration-state-change">Subscribe</button>
          </form>
        </div>
      </div>

      <!-- Main Footer Columns -->
      <div class="max-w-7xl mx-auto px-6 py-12 grid grid-cols-12 gap-8">
        <!-- Brand & Contact Column -->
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
          <div>
            <button id="desktop-share-btn" type="button" class="inline-flex items-center gap-2 border border-gold/50 hover:border-gold text-gold text-xs font-semibold px-3.5 py-2 rounded-lg transition-colors">
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">share</span>
              <span>Share Website</span>
            </button>
          </div>
        </div>

        <!-- About -->
        <div class="col-span-2 flex flex-col gap-3">
          <h3 class="font-headline text-sm font-bold text-gold uppercase tracking-wider">About</h3>
          <ul class="flex flex-col gap-2 text-xs text-on-navy/80">
            <li><a href="about.php" class="hover:text-gold transition-colors">Our Story</a></li>
            <li><a href="shop.php" class="hover:text-gold transition-colors">All Products</a></li>
            <li><a href="contact.php?type=bulk-order" class="hover:text-gold transition-colors">Bulk &amp; Academy Orders</a></li>
            <li><a href="contact.php" class="hover:text-gold transition-colors">Store Locator</a></li>
          </ul>
        </div>

        <!-- Quick Links -->
        <div class="col-span-2 flex flex-col gap-3">
          <h3 class="font-headline text-sm font-bold text-gold uppercase tracking-wider">Quick Links</h3>
          <ul class="flex flex-col gap-2 text-xs text-on-navy/80">
            <li><a href="shop.php?category=indian-navy" class="hover:text-gold transition-colors">Indian Navy Gear</a></li>
            <li><a href="shop.php?category=indian-army" class="hover:text-gold transition-colors">Indian Army Gear</a></li>
            <li><a href="shop.php?category=merchant-navy" class="hover:text-gold transition-colors">Merchant Navy Gear</a></li>
            <li><a href="shop.php?category=footwear" class="hover:text-gold transition-colors">Parade Footwear</a></li>
          </ul>
        </div>

        <!-- Policies -->
        <div class="col-span-2 flex flex-col gap-3">
          <h3 class="font-headline text-sm font-bold text-gold uppercase tracking-wider">Policies</h3>
          <ul class="flex flex-col gap-2 text-xs text-on-navy/80">
            <li><a href="shipping-policy.php" class="hover:text-gold transition-colors">Shipping Policy</a></li>
            <li><a href="return-policy.php" class="hover:text-gold transition-colors">Return &amp; Exchange</a></li>
            <li><a href="privacy-policy.php" class="hover:text-gold transition-colors">Privacy Policy</a></li>
            <li><a href="terms.php" class="hover:text-gold transition-colors">Terms &amp; Conditions</a></li>
          </ul>
        </div>

        <!-- Customer Care & Follow Us -->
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

      <!-- Payment Icons, Trust Badges & Copyright -->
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

          <div class="flex flex-wrap items-center gap-4 text-[11px] text-on-navy/80">
            <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-gold text-[15px]" aria-hidden="true">verified_user</span> 100% Genuine Quality</span>
            <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-gold text-[15px]" aria-hidden="true">lock</span> SSL Secured</span>
            <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-gold text-[15px]" aria-hidden="true">receipt</span> GST Invoice</span>
          </div>

          <p class="text-xs text-on-navy/70">© 2026 RR Enterprises. All rights reserved.</p>
        </div>
      </div>
    </footer>

    <!-- Floating WhatsApp Button (Bottom-Right) -->
    <a href="https://wa.me/919999999999?text=Hello%20RR%20Enterprises%2C%20I%20need%20help%20with%20an%20order." target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp" class="fixed bottom-6 right-6 z-40 inline-flex items-center gap-2 bg-whatsapp hover:bg-whatsapp/90 text-on-whatsapp font-semibold text-sm px-4 py-3 rounded-full shadow-lg transition-transform hover:scale-105">
      <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chat</span>
      <span>WhatsApp Help</span>
    </a>
  </div>

  <script>
    (function () {
      // Hero Carousel
      const track = document.getElementById('desktop-hero-track');
      const dots = Array.from(document.querySelectorAll('.hero-dot'));
      const prevBtn = document.getElementById('hero-prev');
      const nextBtn = document.getElementById('hero-next');
      let currentSlide = 0;
      const totalSlides = dots.length;

      function goToSlide(index) {
        currentSlide = (index + totalSlides) % totalSlides;
        if (track) track.style.transform = `translateX(-${currentSlide * 100}%)`;
        dots.forEach((dot, i) => {
          dot.classList.toggle('w-7', i === currentSlide);
          dot.classList.toggle('w-2', i !== currentSlide);
          dot.classList.toggle('bg-gold', i === currentSlide);
          dot.classList.toggle('bg-on-navy/50', i !== currentSlide);
        });
      }

      prevBtn?.addEventListener('click', () => goToSlide(currentSlide - 1));
      nextBtn?.addEventListener('click', () => goToSlide(currentSlide + 1));
      dots.forEach((dot) => {
        dot.addEventListener('click', () => goToSlide(Number(dot.dataset.heroDot || 0)));
      });

      // Desktop Search Autocomplete
      const searchInput = document.getElementById('desktop-search-input');
      const searchSuggestions = document.getElementById('desktop-search-suggestions');
      const searchItems = [
        { title: 'Indian Navy Peak Cap', url: 'product.php?slug=indian-navy-peak-cap' },
        { title: 'Commander Gold Epaulettes', url: 'product.php?slug=commander-gold-epaulettes' },
        { title: 'Merchant Navy Officer Cap', url: 'product.php?slug=merchant-navy-officer-cap' },
        { title: 'Indian Army Wool Beret', url: 'product.php?slug=indian-army-wool-beret' },
        { title: 'Parade Ceremonial Belt', url: 'product.php?slug=parade-ceremonial-belt' },
        { title: 'Oxford Parade Shoes — Black', url: 'product.php?slug=oxford-parade-shoes-black' }
      ];

      searchInput?.addEventListener('input', () => {
        const q = searchInput.value.trim().toLowerCase();
        if (!searchSuggestions) return;
        if (!q) {
          searchSuggestions.classList.add('hidden');
          searchSuggestions.innerHTML = '';
          searchInput.setAttribute('aria-expanded', 'false');
          return;
        }
        const matches = searchItems.filter((item) => item.title.toLowerCase().includes(q));
        if (!matches.length) {
          searchSuggestions.innerHTML = '<li class="px-4 py-2.5 text-xs text-on-surface-variant">No matching products found.</li>';
        } else {
          searchSuggestions.innerHTML = matches.map((m) => `<li><a href="${m.url}" class="block px-4 py-2.5 text-sm text-navy hover:bg-surface transition-colors">${m.title}</a></li>`).join('');
        }
        searchSuggestions.classList.remove('hidden');
        searchInput.setAttribute('aria-expanded', 'true');
      });

      document.addEventListener('click', (e) => {
        const form = document.getElementById('desktop-search-form');
        if (form && !form.contains(e.target)) {
          searchSuggestions?.classList.add('hidden');
          searchInput?.setAttribute('aria-expanded', 'false');
        }
      });

      // Cart Badge & Add to Cart
      const cartBadge = document.getElementById('desktop-cart-badge');
      let cartCount = Number(cartBadge?.textContent || 0);

      function incrementCart(amount, triggerBtn) {
        cartCount += amount;
        if (cartBadge) {
          cartBadge.textContent = String(cartCount);
          cartBadge.classList.remove('hidden');
        }
        if (triggerBtn) {
          const original = triggerBtn.innerHTML;
          triggerBtn.innerHTML = '<span class="material-symbols-outlined text-[16px]" aria-hidden="true">check</span><span>Added</span>';
          setTimeout(() => { triggerBtn.innerHTML = original; }, 1200);
        }
      }

      document.querySelectorAll('.add-to-cart-btn').forEach((btn) => {
        btn.addEventListener('click', (e) => {
          e.preventDefault();
          e.stopPropagation();
          incrementCart(1, btn);
        });
      });

      document.getElementById('desktop-bundle-add-btn')?.addEventListener('click', (e) => {
        incrementCart(3, e.currentTarget);
      });

      // Wishlist Toggle
      document.querySelectorAll('.wishlist-btn').forEach((btn) => {
        btn.addEventListener('click', (e) => {
          e.preventDefault();
          e.stopPropagation();
          const pressed = btn.getAttribute('aria-pressed') === 'true';
          btn.setAttribute('aria-pressed', String(!pressed));
          const icon = btn.querySelector('.material-symbols-outlined');
          if (icon) icon.textContent = pressed ? 'favorite_border' : 'favorite';
          btn.classList.toggle('text-error', !pressed);
          btn.classList.toggle('text-navy', pressed);
        });
      });

      // Recently Viewed (localStorage with try/catch)
      const RECENT_KEY = 'rr_recently_viewed';
      function getRecentItems() {
        try {
          const parsed = JSON.parse(localStorage.getItem(RECENT_KEY) || '[]');
          return Array.isArray(parsed) ? parsed : [];
        } catch (_) {
          return [];
        }
      }

      function saveRecentItem(item) {
        try {
          const list = getRecentItems().filter((x) => x.url !== item.url);
          list.unshift(item);
          localStorage.setItem(RECENT_KEY, JSON.stringify(list.slice(0, 4)));
        } catch (_) {}
      }

      function renderRecentItems() {
        const items = getRecentItems();
        const section = document.getElementById('recently-viewed-section');
        const grid = document.getElementById('recently-viewed-grid');
        if (!section || !grid || !items.length) return;
        section.classList.remove('hidden');
        grid.innerHTML = items.map((item) => `
          <a href="${item.url}" class="bg-surface-card border border-outline-variant hover:border-gold rounded-xl overflow-hidden flex flex-col shadow-sm transition-all">
            <img src="${item.image}" alt="${item.title}" class="w-full aspect-square object-cover bg-surface">
            <div class="p-4 flex flex-col gap-1">
              <p class="text-[11px] text-on-surface-variant">${item.unit || ''}</p>
              <h3 class="font-headline text-sm font-semibold text-navy line-clamp-1">${item.title}</h3>
              <p class="text-base font-bold text-navy pt-1">₹${item.price}</p>
            </div>
          </a>
        `).join('');
      }

      document.querySelectorAll('.product-card a').forEach((link) => {
        link.addEventListener('click', () => {
          const card = link.closest('.product-card');
          if (!card) return;
          saveRecentItem({
            title: card.dataset.productTitle || '',
            image: card.dataset.productImage || '',
            unit: card.dataset.productUnit || '',
            price: card.dataset.price || '',
            url: card.dataset.productUrl || 'product.php'
          });
        });
      });

      renderRecentItems();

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

      // Share Website Button
      const shareBtn = document.getElementById('desktop-share-btn');
      shareBtn?.addEventListener('click', async () => {
        const shareData = {
          title: 'RR Enterprises — Defence Uniform Accessories',
          text: 'Explore uniform accessories at RR Enterprises.',
          url: window.location.href
        };
        const label = shareBtn.querySelector('span:last-child');
        try {
          if (navigator.share) {
            await navigator.share(shareData);
          } else if (navigator.clipboard) {
            await navigator.clipboard.writeText(window.location.href);
            if (label) {
              label.textContent = 'Link Copied';
              setTimeout(() => { label.textContent = 'Share Website'; }, 2000);
            }
          }
        } catch (_) {}
      });
    })();
  </script>


</body></html>