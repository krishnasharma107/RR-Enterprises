<?php $pageTitle = 'Offers and Discounts — RR Enterprises'; ?>
<?php include __DIR__ . '/includes/storefront/head-shared-1.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[1024px] antialiased" data-stitch-vh="min-h-[1024px]===min-h-screen">
  <div class="min-h-[1024px] flex flex-col overflow-x-hidden" data-stitch-vh="min-h-[1024px]===min-h-screen">

    <!-- Dark Navy Top Bar (Offers highlighted in gold) -->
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
          <a href="offers.php" aria-current="page" class="text-gold font-bold underline">Offers</a>
          <span class="text-on-navy/30" aria-hidden="true">|</span>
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

        <form action="search.php" method="GET" role="search" class="relative flex-1 max-w-xl">
          <div class="flex items-center bg-surface border border-outline-variant rounded-full px-4 py-1 focus-within:border-navy">
            <span class="material-symbols-outlined text-on-surface-variant text-[20px] mr-2" aria-hidden="true">search</span>
            <input name="q" type="search" aria-label="Search for badge, cap, belt, shoes, epaulettes" placeholder="Search badge, cap, belt, shoes, epaulettes..." autocomplete="off" class="w-full border-0 bg-transparent text-[14px] text-navy placeholder:text-on-surface-variant focus:ring-0 p-1.5">
            <button type="submit" aria-label="Submit search" class="inline-flex items-center justify-center w-9 h-9 rounded-full text-navy hover:text-gold">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
            </button>
          </div>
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

    <main id="offers-app" data-offers-endpoint="api/offers.php" class="flex-1 flex flex-col gap-7 pb-16">

      <!-- 1. Breadcrumb & State Preview Bar -->
      <section class="bg-surface-card border-b border-outline-variant py-3 px-6">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-4">
          <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs text-on-surface-variant">
            <a href="index.php" class="hover:text-navy">Home</a>
            <span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span>
            <span class="text-navy font-semibold" aria-current="page">Offers and Discounts</span>
          </nav>

          <div class="flex flex-wrap items-center gap-1.5 text-xs" role="group" aria-label="Offers state preview">
            <span class="text-on-surface-variant font-medium mr-1">State:</span>
            <button type="button" data-ostate="active" class="o-state-btn px-3 py-1.5 rounded-lg bg-navy text-on-navy font-semibold">Active Offers</button>
            <button type="button" data-ostate="loading" class="o-state-btn px-3 py-1.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold">Skeletons</button>
            <button type="button" data-ostate="empty" class="o-state-btn px-3 py-1.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold">No Active Offers</button>
            <button type="button" data-ostate="error" class="o-state-btn px-3 py-1.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold">Network Error</button>
            <button type="button" data-ostate="coupon-error" class="o-state-btn px-3 py-1.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold">Coupon Alerts</button>
          </div>
        </div>
      </section>

      <!-- System Alerts (Network Error / Coupon Validation States) -->
      <section id="o-alert-banner" class="hidden max-w-7xl mx-auto w-full px-6" role="alert">
        <div class="bg-surface-card border border-error rounded-xl p-4 flex items-center justify-between gap-4 shadow-sm">
          <div class="flex items-center gap-3">
            <span class="material-symbols-outlined text-error text-[22px]" aria-hidden="true">error_outline</span>
            <div>
              <p id="o-alert-title" class="text-xs font-bold text-navy">Unable to load offers</p>
              <p id="o-alert-desc" class="text-xs text-on-surface-variant">Network error occurred. Please retry.</p>
            </div>
          </div>
          <button type="button" class="min-h-[40px] px-4 rounded-lg bg-gold text-on-gold text-xs font-bold">Retry</button>
        </div>
      </section>

      <!-- Empty State ("No Active Offers Right Now") -->
      <section id="o-empty-state" class="hidden max-w-7xl mx-auto w-full px-6">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-10 text-center flex flex-col items-center gap-3 shadow-sm">
          <span class="material-symbols-outlined text-navy text-[36px]" aria-hidden="true">local_offer</span>
          <h2 class="font-headline text-xl font-bold text-navy">No Active Offers Right Now</h2>
          <p class="text-sm text-on-surface-variant max-w-md">Explore our latest collection of premium uniform accessories.</p>
          <div class="flex gap-3 pt-2">
            <a href="categories.php" class="min-h-[44px] px-5 rounded-lg bg-gold text-on-gold font-title text-xs font-bold inline-flex items-center">Browse Products</a>
            <a href="shop.php?sort=newest" class="min-h-[44px] px-5 rounded-lg border border-navy text-navy font-title text-xs font-bold inline-flex items-center">View New Arrivals</a>
          </div>
        </div>
      </section>

      <!-- Skeleton Loading State -->
      <section id="o-skeleton-state" class="hidden max-w-7xl mx-auto w-full px-6 grid grid-cols-4 gap-4">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-4 h-64 animate-pulse"><div class="h-32 bg-surface rounded-lg mb-3"></div><div class="h-4 bg-surface rounded w-3/4 mb-2"></div><div class="h-4 bg-surface rounded w-1/2"></div></div>
        <div class="bg-surface-card border border-outline-variant rounded-xl p-4 h-64 animate-pulse"><div class="h-32 bg-surface rounded-lg mb-3"></div><div class="h-4 bg-surface rounded w-3/4 mb-2"></div><div class="h-4 bg-surface rounded w-1/2"></div></div>
        <div class="bg-surface-card border border-outline-variant rounded-xl p-4 h-64 animate-pulse"><div class="h-32 bg-surface rounded-lg mb-3"></div><div class="h-4 bg-surface rounded w-3/4 mb-2"></div><div class="h-4 bg-surface rounded w-1/2"></div></div>
        <div class="bg-surface-card border border-outline-variant rounded-xl p-4 h-64 animate-pulse"><div class="h-32 bg-surface rounded-lg mb-3"></div><div class="h-4 bg-surface rounded w-3/4 mb-2"></div><div class="h-4 bg-surface rounded w-1/2"></div></div>
      </section>

      <!-- Active Offers Workspace -->
      <div id="o-active-content" class="flex flex-col gap-8">

        <!-- 1. Hero Banner (Navy + Gold + Uniform Accessories Photo) -->
        <section class="max-w-7xl mx-auto w-full px-6">
          <div class="relative rounded-2xl overflow-hidden bg-navy text-on-navy shadow-md grid grid-cols-12 items-center">
            <div class="col-span-7 p-10 flex flex-col gap-3 z-10">
              <span class="inline-flex items-center gap-1.5 self-start px-3 py-1 rounded-full bg-navy-light border border-gold/50 text-gold text-xs font-semibold">
                <span class="material-symbols-outlined text-[15px]" aria-hidden="true">sell</span>
                <span>Seasonal &amp; Bundle Savings</span>
              </span>
              <h1 class="font-headline text-3xl font-bold text-on-navy text-balance">Exclusive Offers and Savings</h1>
              <p class="text-sm text-on-navy/85 max-w-lg text-pretty">Discover special offers on premium uniform accessories.</p>
              <div class="pt-2">
                <a href="#offers-grid-section" class="min-h-[48px] px-6 rounded-lg bg-gold text-on-gold font-title text-sm font-bold inline-flex items-center gap-2 hover:opacity-95">
                  <span>Shop Offers</span>
                  <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_downward</span>
                </a>
              </div>
            </div>
            <div class="col-span-5 h-72 relative">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrDJbysnMgJkOEtAaL6uBSA_QWQQ8O98ZawoONEjptWsrxgymP7S9Ul3RHKwLrlRatGRwTeAIExexlztXEb7vx0A358nBWjHI22v0293kaI8mNyG4VoVTgVFbxWeuN-7Rv_uKfqwkDovnjPohYmRH7nhGhM5Vo1UI27uAHuIrlL0paGnTIIwAczsu1Ey8dS6BUu3MrofSFsmo0btJDh2wwc70w5NW_yBdN6xKf2npO6tTfTROKI9CqJEHunrKPzXXw" alt="Uniform accessories on offer" class="w-full h-full object-cover">
              <div class="absolute inset-0 bg-gradient-to-r from-navy via-navy/40 to-transparent"></div>
            </div>
          </div>
        </section>

        <!-- 2. Offer Category Chips -->
        <section aria-label="Offer categories" class="max-w-7xl mx-auto w-full px-6">
          <div class="flex flex-wrap items-center gap-2.5">
            <button type="button" class="o-chip-btn min-h-[44px] px-4 rounded-full bg-gold text-on-gold font-title text-xs font-bold">All Offers</button>
            <button type="button" class="o-chip-btn min-h-[44px] px-4 rounded-full bg-surface-card border border-outline-variant text-navy font-title text-xs font-semibold hover:border-gold">Product Discounts</button>
            <button type="button" class="o-chip-btn min-h-[44px] px-4 rounded-full bg-surface-card border border-outline-variant text-navy font-title text-xs font-semibold hover:border-gold">Coupon Codes</button>
            <button type="button" class="o-chip-btn min-h-[44px] px-4 rounded-full bg-surface-card border border-outline-variant text-navy font-title text-xs font-semibold hover:border-gold">Combo Deals</button>
            <button type="button" class="o-chip-btn min-h-[44px] px-4 rounded-full bg-surface-card border border-outline-variant text-navy font-title text-xs font-semibold hover:border-gold">Bulk Offers</button>
            <button type="button" class="o-chip-btn min-h-[44px] px-4 rounded-full bg-surface-card border border-outline-variant text-navy font-title text-xs font-semibold hover:border-gold">Free Shipping</button>
          </div>
        </section>

        <!-- 3. Featured Offers -->
        <section class="max-w-7xl mx-auto w-full px-6 flex flex-col gap-4">
          <h2 class="font-headline text-xl font-bold text-navy">Featured Offers</h2>
          <div class="grid grid-cols-3 gap-5">
            <article class="bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm flex flex-col">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Epaulettes Offer" class="h-40 w-full object-cover">
              <div class="p-4 flex flex-col gap-2 flex-1">
                <span class="self-start px-2.5 py-0.5 rounded bg-gold-soft text-navy text-[11px] font-bold">Up to 20% Off</span>
                <h3 class="font-title text-sm font-bold text-navy">Merchant Navy Epaulettes Savings</h3>
                <p class="text-xs text-on-surface-variant">Applies to Captain, Chief Engineer, and Officer rank epaulettes. Min purchase ₹999.</p>
                <p class="text-[11px] text-on-surface-variant">Valid until 31 Dec 2026</p>
                <div class="flex items-center justify-between pt-2 mt-auto border-t border-outline-variant">
                  <button type="button" class="open-offer-modal text-xs font-bold text-navy underline">Terms</button>
                  <a href="#offers-grid-section" class="min-h-[40px] px-4 rounded-lg bg-gold text-on-gold font-title text-xs font-bold inline-flex items-center">Shop Now</a>
                </div>
              </div>
            </article>

            <article class="bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm flex flex-col">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrAaMy28-7IVNhfgn5jgXrUpeNYX2zog7PNvKt6Rl_QY-m5M3Of1afEVOGAto6QqG6f7aX4wy2xua8o346ICLf-W94xNsfnij2FOiYYVVFvlHjC65ak6JqAzXN7h6h9hqckN9lVXotE3ZMz4qFhxnn4huP04fMzOGw2p4ctCtMV-dotR7cD8sggHRHl8-oWZ68ckqXuqxNZ_JqJF_rlJihL6Wun4OfcgCsU-rF_PuLz9c5k89bN_Bz56ap32YD0JJQ" alt="Officer Peak Caps" class="h-40 w-full object-cover">
              <div class="p-4 flex flex-col gap-2 flex-1">
                <span class="self-start px-2.5 py-0.5 rounded bg-gold-soft text-navy text-[11px] font-bold">Flat ₹200 Off</span>
                <h3 class="font-title text-sm font-bold text-navy">Officer Peak Caps &amp; Berets</h3>
                <p class="text-xs text-on-surface-variant">Eligible on Indian Navy and Merchant Navy peak caps. Min purchase ₹1,499.</p>
                <p class="text-[11px] text-on-surface-variant">Valid until 31 Dec 2026</p>
                <div class="flex items-center justify-between pt-2 mt-auto border-t border-outline-variant">
                  <button type="button" class="open-offer-modal text-xs font-bold text-navy underline">Terms</button>
                  <a href="#offers-grid-section" class="min-h-[40px] px-4 rounded-lg bg-gold text-on-gold font-title text-xs font-bold inline-flex items-center">Shop Now</a>
                </div>
              </div>
            </article>

            <article class="bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm flex flex-col">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrATUDeqvMI0ouHUiMUFLKGYDEmFmtSuNL1BObWz-2hL96llo4suHr_-i1weR7BezXu73nqilU6gfFmmxpIHNH8OWpliCjwsofcs2snAtp-TiVRnqUjMlEs_VBRS_Weu99Iq2uQsJvzhXVawAantwBSRRCN6AqSX_aaFRuFexV3IpOCpYYGIbE-DLYH2MagWapmnJwg9noA-OyiP4IQfkhBihxSLdNzxHpW6qxkZdq7HJVgp9Czzj2xQkKRO" alt="Parade Footwear" class="h-40 w-full object-cover">
              <div class="p-4 flex flex-col gap-2 flex-1">
                <span class="self-start px-2.5 py-0.5 rounded bg-gold-soft text-navy text-[11px] font-bold">10% Off + Free Shipping</span>
                <h3 class="font-title text-sm font-bold text-navy">Parade Footwear Collection</h3>
                <p class="text-xs text-on-surface-variant">White and black parade oxford shoes. No minimum order value.</p>
                <p class="text-[11px] text-on-surface-variant">Valid until 25 Dec 2026</p>
                <div class="flex items-center justify-between pt-2 mt-auto border-t border-outline-variant">
                  <button type="button" class="open-offer-modal text-xs font-bold text-navy underline">Terms</button>
                  <a href="#offers-grid-section" class="min-h-[40px] px-4 rounded-lg bg-gold text-on-gold font-title text-xs font-bold inline-flex items-center">Shop Now</a>
                </div>
              </div>
            </article>
          </div>
        </section>

        <!-- 4. Available Coupon Codes -->
        <section class="max-w-7xl mx-auto w-full px-6 flex flex-col gap-4">
          <h2 class="font-headline text-xl font-bold text-navy">Available Coupon Codes</h2>
          <div class="grid grid-cols-3 gap-5">
            <!-- Coupon 1 -->
            <article class="bg-surface-card border-2 border-dashed border-gold rounded-xl p-5 flex flex-col gap-3 shadow-sm">
              <div class="flex items-center justify-between">
                <span class="font-mono text-sm font-bold text-navy bg-gold-soft px-3 py-1 rounded-lg border border-gold">NAVY10</span>
                <span class="text-xs font-bold text-rating-green">10% OFF</span>
              </div>
              <p class="text-xs font-semibold text-navy">10% off up to ₹300 on Epaulettes &amp; Caps</p>
              <p class="text-[11px] text-on-surface-variant">Min order: ₹1,200 · Max discount: ₹300 · Expires 31 Dec 2026</p>
              <div class="flex items-center gap-2 pt-1">
                <button type="button" class="copy-coupon-btn flex-1 min-h-[44px] rounded-lg bg-gold text-on-gold font-title text-xs font-bold">Copy Code</button>
                <button type="button" class="toggle-terms-btn min-h-[44px] px-3 rounded-lg border border-navy text-navy text-xs font-semibold">View Terms</button>
              </div>
              <div class="coupon-terms hidden text-[11px] text-on-surface-variant border-t border-outline-variant pt-2.5 leading-relaxed">
                Eligible on Epaulettes &amp; Caps. Excludes clearance items. Limit 2 uses per customer. Cannot be combined with other coupons.
              </div>
            </article>

            <!-- Coupon 2 -->
            <article class="bg-surface-card border-2 border-dashed border-gold rounded-xl p-5 flex flex-col gap-3 shadow-sm">
              <div class="flex items-center justify-between">
                <span class="font-mono text-sm font-bold text-navy bg-gold-soft px-3 py-1 rounded-lg border border-gold">FIRST150</span>
                <span class="text-xs font-bold text-rating-green">FLAT ₹150 OFF</span>
              </div>
              <p class="text-xs font-semibold text-navy">Flat ₹150 off on your first order</p>
              <p class="text-[11px] text-on-surface-variant">Min order: ₹999 · First-time customers only · Expires 31 Dec 2026</p>
              <div class="flex items-center gap-2 pt-1">
                <button type="button" class="copy-coupon-btn flex-1 min-h-[44px] rounded-lg bg-gold text-on-gold font-title text-xs font-bold">Copy Code</button>
                <button type="button" class="toggle-terms-btn min-h-[44px] px-3 rounded-lg border border-navy text-navy text-xs font-semibold">View Terms</button>
              </div>
              <div class="coupon-terms hidden text-[11px] text-on-surface-variant border-t border-outline-variant pt-2.5 leading-relaxed">
                Valid once per new account on orders above ₹999. Applies across all uniform accessory categories.
              </div>
            </article>

            <!-- Coupon 3 -->
            <article class="bg-surface-card border-2 border-dashed border-gold rounded-xl p-5 flex flex-col gap-3 shadow-sm">
              <div class="flex items-center justify-between">
                <span class="font-mono text-sm font-bold text-navy bg-gold-soft px-3 py-1 rounded-lg border border-gold">FREESHIP</span>
                <span class="text-xs font-bold text-rating-green">FREE SHIPPING</span>
              </div>
              <p class="text-xs font-semibold text-navy">Free standard shipping on orders ₹699+</p>
              <p class="text-[11px] text-on-surface-variant">Min order: ₹699 · All India · Expires 31 Dec 2026</p>
              <div class="flex items-center gap-2 pt-1">
                <button type="button" class="copy-coupon-btn flex-1 min-h-[44px] rounded-lg bg-gold text-on-gold font-title text-xs font-bold">Copy Code</button>
                <button type="button" class="toggle-terms-btn min-h-[44px] px-3 rounded-lg border border-navy text-navy text-xs font-semibold">View Terms</button>
              </div>
              <div class="coupon-terms hidden text-[11px] text-on-surface-variant border-t border-outline-variant pt-2.5 leading-relaxed">
                Waives standard shipping charges on orders ₹699 and above. Express shipping excluded.
              </div>
            </article>
          </div>
        </section>

        <!-- 5. Shop Products on Offer (Left Filter Sidebar + 4-Col Grid) -->
        <section id="offers-grid-section" class="max-w-7xl mx-auto w-full px-6 flex flex-col gap-4">
          <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
              <h2 class="font-headline text-xl font-bold text-navy">Shop Products on Offer</h2>
              <p class="text-xs text-on-surface-variant tabular-nums">18 products on offer</p>
            </div>
            <div class="flex items-center gap-2 text-xs">
              <label for="o-sort" class="font-semibold text-on-surface-variant">Sort by:</label>
              <select id="o-sort" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-xs font-semibold text-navy">
                <option>Recommended</option>
                <option>Highest Discount</option>
                <option>Price: Low to High</option>
                <option>Price: High to Low</option>
                <option>Newest Offers</option>
                <option>Ending Soon</option>
              </select>
            </div>
          </div>

          <div class="grid grid-cols-12 gap-6 items-start">
            <aside class="col-span-3 bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm flex flex-col gap-3">
              <div class="flex items-center justify-between border-b border-outline-variant pb-2">
                <h3 class="font-headline text-sm font-bold text-navy">Filters</h3>
                <button type="button" class="text-xs font-bold text-gold-dark underline">Clear All</button>
              </div>
              <div class="flex flex-col gap-1.5 text-xs text-navy">
                <p class="font-bold">Service</p>
                <label class="inline-flex items-center gap-2"><input type="checkbox" checked class="rounded border-outline-variant text-gold">Merchant Navy (10)</label>
                <label class="inline-flex items-center gap-2"><input type="checkbox" class="rounded border-outline-variant text-gold">Indian Navy (5)</label>
                <label class="inline-flex items-center gap-2"><input type="checkbox" class="rounded border-outline-variant text-gold">Indian Army (3)</label>
              </div>
              <div class="border-t border-outline-variant pt-3 flex flex-col gap-1.5 text-xs text-navy">
                <p class="font-bold">Discount Range</p>
                <label class="inline-flex items-center gap-2"><input type="checkbox" checked class="rounded border-outline-variant text-gold">10% and above (18)</label>
                <label class="inline-flex items-center gap-2"><input type="checkbox" class="rounded border-outline-variant text-gold">20% and above (6)</label>
              </div>
              <div class="border-t border-outline-variant pt-3 flex flex-col gap-1.5 text-xs text-navy">
                <p class="font-bold">Offer Type</p>
                <label class="inline-flex items-center gap-2"><input type="checkbox" class="rounded border-outline-variant text-gold">Product Discounts</label>
                <label class="inline-flex items-center gap-2"><input type="checkbox" class="rounded border-outline-variant text-gold">Combo Eligible</label>
              </div>
            </aside>

            <div class="col-span-9 grid grid-cols-4 gap-4">
              <article class="group bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm flex flex-col">
                <div class="relative aspect-square bg-surface">
                  <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Captain Epaulettes" class="w-full h-full object-cover">
                  <span class="absolute top-2 left-2 px-2 py-0.5 rounded bg-error text-on-error text-[10px] font-bold">20% OFF</span>
                  <div class="absolute top-2 right-2 flex flex-col gap-1">
                    <button type="button" aria-label="Wishlist" class="w-8 h-8 rounded-full bg-surface-card/90 text-navy flex items-center justify-center"><span class="material-symbols-outlined text-[16px]">favorite_border</span></button>
                    <button type="button" aria-label="Share" class="w-8 h-8 rounded-full bg-surface-card/90 text-navy flex items-center justify-center"><span class="material-symbols-outlined text-[16px]">share</span></button>
                  </div>
                </div>
                <div class="p-3 flex flex-col gap-1.5 flex-1">
                  <span class="text-[10px] font-semibold text-on-surface-variant uppercase">Merchant Navy · Captain</span>
                  <a href="product.php" class="font-title text-xs font-semibold text-navy line-clamp-2">Merchant Navy Captain Epaulettes</a>
                  <div class="flex items-center gap-1.5">
                    <span class="px-1.5 py-0.5 rounded bg-rating-green text-on-rating-green text-[10px] font-bold">4.8 ★</span>
                    <span class="text-[10px] text-on-surface-variant">1 Pair · In Stock</span>
                  </div>
                  <div class="flex items-baseline gap-1.5 mt-auto pt-1">
                    <span class="text-sm font-bold text-navy tabular-nums">₹1,279</span>
                    <span class="text-[11px] text-on-surface-variant line-through tabular-nums">₹1,599</span>
                  </div>
                  <button type="button" class="mt-2 min-h-[40px] w-full rounded-lg bg-gold text-on-gold font-title text-xs font-bold opacity-0 group-hover:opacity-100 transition-opacity">Add to Cart</button>
                </div>
              </article>

              <article class="group bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm flex flex-col">
                <div class="relative aspect-square bg-surface">
                  <img src="https://lh3.googleusercontent.com/aida/ALJJyrBaVurEUrccfKO2FGyyzG-kOqotxvs9SooCngNMa2cSHZ3jy6CS-DGPl4ABarDktY1fgQ35ObDcsdJNiCWIG_JHuEOR-UytrhO5xcmcIyhaYnlIcvjfqQEO-LvbAKrpNpGEzWeuJZiZsA7XbDfSsKlgDcRnj_VCyqs68fgQ1H3C493wv7_V1RnNu6Xn8NBY_hQ8KKSRFKji7MVmQMWPpV48NhJk7U7kDW6lUAsBbjB4-e-cW-tA0qMPkBN4GZI" alt="Indian Navy Peak Cap" class="w-full h-full object-cover">
                  <span class="absolute top-2 left-2 px-2 py-0.5 rounded bg-error text-on-error text-[10px] font-bold">15% OFF</span>
                  <div class="absolute top-2 right-2 flex flex-col gap-1">
                    <button type="button" aria-label="Wishlist" class="w-8 h-8 rounded-full bg-surface-card/90 text-navy flex items-center justify-center"><span class="material-symbols-outlined text-[16px]">favorite_border</span></button>
                    <button type="button" aria-label="Share" class="w-8 h-8 rounded-full bg-surface-card/90 text-navy flex items-center justify-center"><span class="material-symbols-outlined text-[16px]">share</span></button>
                  </div>
                </div>
                <div class="p-3 flex flex-col gap-1.5 flex-1">
                  <span class="text-[10px] font-semibold text-on-surface-variant uppercase">Indian Navy · Officer</span>
                  <a href="product.php" class="font-title text-xs font-semibold text-navy line-clamp-2">Indian Navy Officer Peak Cap</a>
                  <div class="flex items-center gap-1.5">
                    <span class="px-1.5 py-0.5 rounded bg-rating-green text-on-rating-green text-[10px] font-bold">4.9 ★</span>
                    <span class="text-[10px] text-on-surface-variant">1 Unit · In Stock</span>
                  </div>
                  <div class="flex items-baseline gap-1.5 mt-auto pt-1">
                    <span class="text-sm font-bold text-navy tabular-nums">₹1,399</span>
                    <span class="text-[11px] text-on-surface-variant line-through tabular-nums">₹1,650</span>
                  </div>
                  <button type="button" class="mt-2 min-h-[40px] w-full rounded-lg bg-gold text-on-gold font-title text-xs font-bold opacity-0 group-hover:opacity-100 transition-opacity">Add to Cart</button>
                </div>
              </article>

              <article class="group bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm flex flex-col">
                <div class="relative aspect-square bg-surface">
                  <img src="https://lh3.googleusercontent.com/aida/ALJJyrATUDeqvMI0ouHUiMUFLKGYDEmFmtSuNL1BObWz-2hL96llo4suHr_-i1weR7BezXu73nqilU6gfFmmxpIHNH8OWpliCjwsofcs2snAtp-TiVRnqUjMlEs_VBRS_Weu99Iq2uQsJvzhXVawAantwBSRRCN6AqSX_aaFRuFexV3IpOCpYYGIbE-DLYH2MagWapmnJwg9noA-OyiP4IQfkhBihxSLdNzxHpW6qxkZdq7HJVgp9Czzj2xQkKRO" alt="White Parade Shoes" class="w-full h-full object-cover">
                  <span class="absolute top-2 left-2 px-2 py-0.5 rounded bg-error text-on-error text-[10px] font-bold">10% OFF</span>
                </div>
                <div class="p-3 flex flex-col gap-1.5 flex-1">
                  <span class="text-[10px] font-semibold text-on-surface-variant uppercase">Footwear · Parade</span>
                  <a href="product.php" class="font-title text-xs font-semibold text-navy line-clamp-2">White Parade Oxford Shoes</a>
                  <div class="flex items-center gap-1.5">
                    <span class="px-1.5 py-0.5 rounded bg-rating-green text-on-rating-green text-[10px] font-bold">4.7 ★</span>
                    <span class="text-[10px] text-on-surface-variant">1 Pair · In Stock</span>
                  </div>
                  <div class="flex items-baseline gap-1.5 mt-auto pt-1">
                    <span class="text-sm font-bold text-navy tabular-nums">₹2,199</span>
                    <span class="text-[11px] text-on-surface-variant line-through tabular-nums">₹2,449</span>
                  </div>
                  <button type="button" class="mt-2 min-h-[40px] w-full rounded-lg bg-gold text-on-gold font-title text-xs font-bold opacity-0 group-hover:opacity-100 transition-opacity">Add to Cart</button>
                </div>
              </article>

              <article class="group bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm flex flex-col">
                <div class="relative aspect-square bg-surface">
                  <img src="https://lh3.googleusercontent.com/aida/ALJJyrDsluQrgRiFFJOLi5f2doui5h7CbyKm7yqQ643853dWYYiXide0BnpouieFDxCcKmft-DTcHZAiPTUOVaJmw_8oOKkAt3bDXgJfYwN1L4zTMVPaZRiHgm3Ejyd722I4IOvkgBWZPb273CxPhx5WNudNMEFz5lNPVqvMRwVklql5kxPNb4sV-5BthWmAuRM9uxveEbysfN3N5c_COqW5t-gUMShk4ihQirKUBASYeTfk1Cv_" alt="Brass Anchor Belt" class="w-full h-full object-cover">
                  <span class="absolute top-2 left-2 px-2 py-0.5 rounded bg-error text-on-error text-[10px] font-bold">15% OFF</span>
                </div>
                <div class="p-3 flex flex-col gap-1.5 flex-1">
                  <span class="text-[10px] font-semibold text-on-surface-variant uppercase">Belts · Parade</span>
                  <a href="product.php" class="font-title text-xs font-semibold text-navy line-clamp-2">Brass Anchor Parade Belt</a>
                  <div class="flex items-center gap-1.5">
                    <span class="px-1.5 py-0.5 rounded bg-rating-green text-on-rating-green text-[10px] font-bold">4.8 ★</span>
                    <span class="text-[10px] text-on-surface-variant">1 Unit · In Stock</span>
                  </div>
                  <div class="flex items-baseline gap-1.5 mt-auto pt-1">
                    <span class="text-sm font-bold text-navy tabular-nums">₹899</span>
                    <span class="text-[11px] text-on-surface-variant line-through tabular-nums">₹1,050</span>
                  </div>
                  <button type="button" class="mt-2 min-h-[40px] w-full rounded-lg bg-gold text-on-gold font-title text-xs font-bold opacity-0 group-hover:opacity-100 transition-opacity">Add to Cart</button>
                </div>
              </article>
            </div>
          </div>
        </section>

        <!-- 6. Complete Your Uniform and Save (Combo Deals) -->
        <section class="max-w-7xl mx-auto w-full px-6 flex flex-col gap-4">
          <h2 class="font-headline text-xl font-bold text-navy">Complete Your Uniform and Save</h2>
          <div class="grid grid-cols-2 gap-6">
            <article class="bg-surface-card border border-outline-variant rounded-xl p-5 shadow-sm flex flex-col gap-4">
              <div class="flex items-center justify-between">
                <h3 class="font-title text-base font-bold text-navy">Merchant Navy Officer Parade Set</h3>
                <span class="px-2.5 py-1 rounded-full bg-rating-green text-on-rating-green text-xs font-bold">Save ₹350</span>
              </div>
              <div class="grid grid-cols-3 gap-3 items-center">
                <div class="flex items-center gap-2">
                  <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Captain Epaulettes" class="w-14 h-14 rounded-lg object-cover border border-outline-variant">
                  <div class="text-xs"><p class="font-semibold text-navy">Epaulettes</p><p class="text-on-surface-variant tabular-nums">₹1,279</p></div>
                </div>
                <div class="flex items-center gap-2">
                  <img src="https://lh3.googleusercontent.com/aida/ALJJyrAaMy28-7IVNhfgn5jgXrUpeNYX2zog7PNvKt6Rl_QY-m5M3Of1afEVOGAto6QqG6f7aX4wy2xua8o346ICLf-W94xNsfnij2FOiYYVVFvlHjC65ak6JqAzXN7h6h9hqckN9lVXotE3ZMz4qFhxnn4huP04fMzOGw2p4ctCtMV-dotR7cD8sggHRHl8-oWZ68ckqXuqxNZ_JqJF_rlJihL6Wun4OfcgCsU-rF_PuLz9c5k89bN_Bz56ap32YD0JJQ" alt="Officer Peak Cap" class="w-14 h-14 rounded-lg object-cover border border-outline-variant">
                  <div class="text-xs"><p class="font-semibold text-navy">Peak Cap</p><p class="text-on-surface-variant tabular-nums">₹1,450</p></div>
                </div>
                <div class="flex items-center gap-2">
                  <img src="https://lh3.googleusercontent.com/aida/ALJJyrDsluQrgRiFFJOLi5f2doui5h7CbyKm7yqQ643853dWYYiXide0BnpouieFDxCcKmft-DTcHZAiPTUOVaJmw_8oOKkAt3bDXgJfYwN1L4zTMVPaZRiHgm3Ejyd722I4IOvkgBWZPb273CxPhx5WNudNMEFz5lNPVqvMRwVklql5kxPNb4sV-5BthWmAuRM9uxveEbysfN3N5c_COqW5t-gUMShk4ihQirKUBASYeTfk1Cv_" alt="Parade Belt" class="w-14 h-14 rounded-lg object-cover border border-outline-variant">
                  <div class="text-xs"><p class="font-semibold text-navy">Parade Belt</p><p class="text-on-surface-variant tabular-nums">₹899</p></div>
                </div>
              </div>
              <div class="grid grid-cols-2 gap-3">
                <select aria-label="Select Cap Size" class="min-h-[44px] rounded-lg border border-outline-variant text-xs text-navy">
                  <option value>Select Cap Size</option>
                  <option>56 cm</option><option>57 cm</option><option>58 cm</option><option>59 cm</option>
                </select>
                <select aria-label="Select Belt Size" class="min-h-[44px] rounded-lg border border-outline-variant text-xs text-navy">
                  <option value>Select Belt Size</option>
                  <option>32 inch</option><option>34 inch</option><option>36 inch</option>
                </select>
              </div>
              <div class="flex items-center justify-between border-t border-outline-variant pt-3">
                <div>
                  <span class="text-lg font-bold text-navy tabular-nums">₹3,278</span>
                  <span class="text-xs text-on-surface-variant line-through ml-1.5 tabular-nums">₹3,628</span>
                </div>
                <div class="flex gap-2">
                  <button type="button" class="open-offer-modal min-h-[44px] px-4 rounded-lg border border-navy text-navy font-title text-xs font-bold">View Bundle</button>
                  <button type="button" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-title text-xs font-bold">Add Bundle to Cart</button>
                </div>
              </div>
            </article>

            <article class="bg-surface-card border border-outline-variant rounded-xl p-5 shadow-sm flex flex-col gap-4">
              <div class="flex items-center justify-between">
                <h3 class="font-title text-base font-bold text-navy">Indian Army Ceremonial Kit</h3>
                <span class="px-2.5 py-1 rounded-full bg-rating-green text-on-rating-green text-xs font-bold">Save ₹250</span>
              </div>
              <div class="grid grid-cols-2 gap-3 items-center">
                <div class="flex items-center gap-2">
                  <img src="https://lh3.googleusercontent.com/aida/ALJJyrBSAjCvf1jRuMTGOMzKmU3xVjl29uFcLYMbb2VhzPipBf5A5vVsb-TbMHwP4Vk2Yx20KR2oEa6zDwUzSU6UFRAcKXe5VEPKsSCXs_Nu92zxi-Z7JJ5DS_DGu3pKOftuHtAg1Tb056xZTdVa35JEBc9GMPJ7ors1-NP5F1r_irezhcGVoT8tE1NeS-jQ55t9ZA6bYJ8hLPzRmSZbfMkLTfXZWTdkDXySN4rWkBIySzGKrjuf5jy2MBPeat_3dFEXZ24" alt="Woollen Beret" class="w-14 h-14 rounded-lg object-cover border border-outline-variant">
                  <div class="text-xs"><p class="font-semibold text-navy">Woollen Beret</p><p class="text-on-surface-variant tabular-nums">₹549</p></div>
                </div>
                <div class="flex items-center gap-2">
                  <img src="https://lh3.googleusercontent.com/aida/ALJJyrDFfyyPPSQpuzouwLg23ZdTO37Hyz4VPYu9ei0CbBtHtB09LAw_JxIQD0bnHZcmLPCFoTesU-N-Bf_yKaYvF6uWM39A7MFfzH2h-nsUCB0QQl9WxwdFxEMlolXaWV8UxGJVQK3jAZtezpCvCXPZqvqegNbuRQ71PZPgZRvPuBzQHX2wW1jnajSZShsXlNvcu3MGMexQ6y2GVatmhZPNQJsw-xAl1db15MF-lXhEKICUKl9XgHs" alt="Rank Badges" class="w-14 h-14 rounded-lg object-cover border border-outline-variant">
                  <div class="text-xs"><p class="font-semibold text-navy">Rank Badges</p><p class="text-on-surface-variant tabular-nums">₹749</p></div>
                </div>
              </div>
              <div class="grid grid-cols-2 gap-3">
                <select aria-label="Select Beret Size" class="min-h-[44px] rounded-lg border border-outline-variant text-xs text-navy">
                  <option value>Select Beret Size</option>
                  <option>56 cm</option><option>57 cm</option><option>58 cm</option>
                </select>
                <span class="text-xs text-rating-green font-semibold self-center">In Stock</span>
              </div>
              <div class="flex items-center justify-between border-t border-outline-variant pt-3 mt-auto">
                <div>
                  <span class="text-lg font-bold text-navy tabular-nums">₹1,048</span>
                  <span class="text-xs text-on-surface-variant line-through ml-1.5 tabular-nums">₹1,298</span>
                </div>
                <div class="flex gap-2">
                  <button type="button" class="open-offer-modal min-h-[44px] px-4 rounded-lg border border-navy text-navy font-title text-xs font-bold">View Bundle</button>
                  <button type="button" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-title text-xs font-bold">Add Bundle to Cart</button>
                </div>
              </div>
            </article>
          </div>
        </section>

        <!-- 7 & 8. Limited-Time Offer & Free Shipping Banner -->
        <section class="max-w-7xl mx-auto w-full px-6 grid grid-cols-12 gap-6">
          <div class="col-span-6 bg-surface-card border border-gold rounded-xl p-5 flex items-center justify-between gap-4 shadow-sm" data-server-end="2026-12-31T23:59:59Z">
            <div class="flex flex-col gap-1">
              <span class="text-[11px] font-bold text-amber uppercase">Limited-Time Offer · Ends 31 Dec 2026</span>
              <h3 class="font-headline text-base font-bold text-navy">Year-End Epaulette &amp; Cap Savings</h3>
              <p class="text-xs text-on-surface-variant tabular-nums">Ends in: <strong class="text-navy">25d 14h 20m</strong> (Server-synced)</p>
            </div>
            <a href="#offers-grid-section" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-title text-xs font-bold inline-flex items-center shrink-0">Shop Now</a>
          </div>

          <div class="col-span-6 bg-surface-card border border-outline-variant rounded-xl p-5 flex items-center justify-between gap-4 shadow-sm">
            <div class="flex items-center gap-3.5">
              <div class="w-11 h-11 rounded-xl bg-gold-soft text-navy flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[24px]" aria-hidden="true">local_shipping</span>
              </div>
              <div>
                <h3 class="font-headline text-base font-bold text-navy">Free Standard Delivery Above ₹999</h3>
                <p class="text-xs text-on-surface-variant">Applies automatically across India. <a href="shipping-policy.php" class="text-navy font-semibold underline">Shipping Policy</a></p>
              </div>
            </div>
            <a href="#offers-grid-section" class="min-h-[44px] px-4 rounded-lg border border-navy text-navy font-title text-xs font-bold inline-flex items-center shrink-0">Shop Now</a>
          </div>
        </section>

        <!-- 9. Buying in Bulk? Navy Banner -->
        <section class="max-w-7xl mx-auto w-full px-6">
          <div class="bg-navy text-on-navy rounded-xl p-6 flex flex-wrap items-center justify-between gap-4 shadow-sm">
            <div>
              <h2 class="font-headline text-lg font-bold text-gold">Buying in Bulk?</h2>
              <p class="text-xs text-on-navy/85 mt-1">Contact us for bulk uniform accessory requirements.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
              <a href="contact.php?type=bulk-order" class="min-h-[44px] px-5 rounded-lg bg-gold text-on-gold font-title text-xs font-bold inline-flex items-center">Request Quotation</a>
              <a href="contact.php?type=bulk-order" class="min-h-[44px] px-5 rounded-lg border border-gold text-gold font-title text-xs font-bold inline-flex items-center">Bulk Enquiry</a>
              <a href="https://wa.me/919999999999" target="_blank" rel="noopener noreferrer" class="min-h-[44px] px-5 rounded-lg bg-whatsapp text-on-whatsapp font-title text-xs font-bold inline-flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chat</span>
                <span>WhatsApp Support</span>
              </a>
            </div>
          </div>
        </section>

        <!-- 11 & 12. Recently Viewed & Stay Updated on New Offers -->
        <section class="max-w-7xl mx-auto w-full px-6 grid grid-cols-12 gap-6 items-start">
          <div class="col-span-6 flex flex-col gap-3">
            <h2 class="font-headline text-base font-bold text-navy">Recently Viewed</h2>
            <div class="grid grid-cols-2 gap-3">
              <a href="product.php" class="bg-surface-card border border-outline-variant rounded-xl p-3 flex items-center gap-3">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrAaMy28-7IVNhfgn5jgXrUpeNYX2zog7PNvKt6Rl_QY-m5M3Of1afEVOGAto6QqG6f7aX4wy2xua8o346ICLf-W94xNsfnij2FOiYYVVFvlHjC65ak6JqAzXN7h6h9hqckN9lVXotE3ZMz4qFhxnn4huP04fMzOGw2p4ctCtMV-dotR7cD8sggHRHl8-oWZ68ckqXuqxNZ_JqJF_rlJihL6Wun4OfcgCsU-rF_PuLz9c5k89bN_Bz56ap32YD0JJQ" alt="Merchant Navy Peak Cap" class="w-14 h-14 rounded-lg object-cover shrink-0">
                <div class="min-w-0">
                  <p class="text-xs font-semibold text-navy truncate">Merchant Navy Peak Cap</p>
                  <p class="text-xs font-bold text-navy tabular-nums">₹1,450</p>
                </div>
              </a>
              <a href="product.php" class="bg-surface-card border border-outline-variant rounded-xl p-3 flex items-center gap-3">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrDFfyyPPSQpuzouwLg23ZdTO37Hyz4VPYu9ei0CbBtHtB09LAw_JxIQD0bnHZcmLPCFoTesU-N-Bf_yKaYvF6uWM39A7MFfzH2h-nsUCB0QQl9WxwdFxEMlolXaWV8UxGJVQK3jAZtezpCvCXPZqvqegNbuRQ71PZPgZRvPuBzQHX2wW1jnajSZShsXlNvcu3MGMexQ6y2GVatmhZPNQJsw-xAl1db15MF-lXhEKICUKl9XgHs" alt="Collar Badges" class="w-14 h-14 rounded-lg object-cover shrink-0">
                <div class="min-w-0">
                  <p class="text-xs font-semibold text-navy truncate">Naval Collar Badges</p>
                  <p class="text-xs font-bold text-navy tabular-nums">₹499</p>
                </div>
              </a>
            </div>
          </div>

          <div class="col-span-6 bg-surface-card border border-outline-variant rounded-xl p-5 shadow-sm flex flex-col gap-3">
            <h2 class="font-headline text-base font-bold text-navy">Stay Updated on New Offers</h2>
            <form class="flex gap-2">
              <input type="email" placeholder="Enter your email address" aria-label="Email for offer updates" class="flex-1 min-h-[48px] rounded-lg border border-outline-variant px-3.5 text-sm text-navy">
              <button type="button" class="min-h-[48px] px-5 rounded-lg bg-gold text-on-gold font-title text-xs font-bold shrink-0">Subscribe</button>
            </form>
            <label class="inline-flex items-start gap-2 text-xs text-on-surface-variant cursor-pointer">
              <input type="checkbox" class="mt-0.5 rounded border-outline-variant text-gold focus:ring-gold">
              <span>I agree to receive promotional offer updates. View our <a href="privacy-policy.php" class="text-navy font-semibold underline">Privacy Policy</a>.</span>
            </label>
          </div>
        </section>

      </div>
    </main>

    <!-- Full Desktop Navy Footer -->
    <?php include __DIR__ . '/includes/storefront/footer-desktop-1.php'; ?>

  </div>

  <!-- 10. Offer Details Modal -->
  <div id="offer-details-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-navy/60" role="dialog" aria-modal="true" aria-label="Offer Details">
    <div class="bg-surface-card rounded-2xl max-w-md w-full p-6 flex flex-col gap-3 shadow-xl">
      <div class="flex items-center justify-between border-b border-outline-variant pb-2">
        <h2 class="font-headline text-lg font-bold text-navy">Offer Terms &amp; Details</h2>
        <button id="close-offer-modal" type="button" aria-label="Close" class="w-10 h-10 rounded-full hover:bg-surface flex items-center justify-center text-navy"><span class="material-symbols-outlined text-[20px]">close</span></button>
      </div>
      <p class="text-xs font-bold text-navy">Merchant Navy Epaulettes Savings (Up to 20% Off)</p>
      <p class="text-xs text-on-surface-variant leading-relaxed">Minimum purchase: ₹999. Maximum discount: ₹500. Valid until 31 Dec 2026 on eligible Merchant Navy epaulette pairs. Cannot be combined with bulk quotation pricing.</p>
      <a href="#offers-grid-section" id="shop-eligible-btn" class="min-h-[44px] rounded-lg bg-gold text-on-gold font-title text-xs font-bold flex items-center justify-center">Shop Eligible Products</a>
    </div>
  </div>

  <script>
    (function () {
      document.querySelectorAll('.copy-coupon-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
          this.textContent = 'Coupon Code Copied';
          this.classList.remove('bg-gold', 'text-on-gold');
          this.classList.add('bg-rating-green', 'text-on-rating-green');
        });
      });

      document.querySelectorAll('.toggle-terms-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
          this.closest('article').querySelector('.coupon-terms').classList.toggle('hidden');
        });
      });

      var modal = document.getElementById('offer-details-modal');
      document.querySelectorAll('.open-offer-modal').forEach(function (b) { b.addEventListener('click', function () { modal.classList.remove('hidden'); }); });
      document.getElementById('close-offer-modal').addEventListener('click', function () { modal.classList.add('hidden'); });
      document.getElementById('shop-eligible-btn').addEventListener('click', function () { modal.classList.add('hidden'); });

      document.querySelectorAll('.o-state-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
          var s = this.dataset.ostate;
          document.querySelectorAll('.o-state-btn').forEach(function (b) {
            var act = b.dataset.ostate === s;
            b.classList.toggle('bg-navy', act);
            b.classList.toggle('text-on-navy', act);
            b.classList.toggle('bg-surface-card', !act);
            b.classList.toggle('text-navy', !act);
          });
          document.getElementById('o-alert-banner').classList.add('hidden');
          document.getElementById('o-empty-state').classList.add('hidden');
          document.getElementById('o-skeleton-state').classList.add('hidden');
          document.getElementById('o-active-content').classList.remove('hidden');

          if (s === 'empty') {
            document.getElementById('o-active-content').classList.add('hidden');
            document.getElementById('o-empty-state').classList.remove('hidden');
          } else if (s === 'loading') {
            document.getElementById('o-active-content').classList.add('hidden');
            document.getElementById('o-skeleton-state').classList.remove('hidden');
          } else if (s === 'error' || s === 'coupon-error') {
            document.getElementById('o-alert-banner').classList.remove('hidden');
            document.getElementById('o-alert-title').textContent = s === 'coupon-error' ? 'Coupon not applicable' : 'Unable to load offers';
            document.getElementById('o-alert-desc').textContent = s === 'coupon-error' ? 'Minimum purchase not met, expired offer, or usage limit reached.' : 'Network error occurred. Please retry.';
          }
        });
      });
    })();
  </script>


</body></html>