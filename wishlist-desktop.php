<?php $pageTitle = 'My Wishlist — RR Enterprises'; ?>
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

    <!-- Sticky Desktop Header + Mega-Menu (Wishlist highlighted with count badge) -->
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
          <a href="wishlist.php" aria-current="page" aria-label="Wishlist" class="inline-flex items-center gap-1.5 px-3.5 py-2 min-h-[44px] rounded-full bg-gold-soft border border-gold text-navy font-semibold">
            <span class="material-symbols-outlined text-[20px] text-error" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">favorite</span>
            <span class="font-label text-[13px] font-bold">Wishlist</span>
            <span class="min-w-5 h-5 px-1 rounded-full bg-navy text-gold font-label text-[11px] font-bold flex items-center justify-center tabular-nums">4</span>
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

    <main id="wishlist-app" data-wishlist-endpoint="api/wishlist.php" class="flex-1 flex flex-col gap-6 pb-16">

      <!-- 1. Breadcrumb, Heading & State Preview -->
      <section class="bg-surface-card border-b border-outline-variant py-5 px-6">
        <div class="max-w-7xl mx-auto flex flex-col gap-3">
          <div class="flex flex-wrap items-center justify-between gap-4">
            <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs text-on-surface-variant">
              <a href="index.php" class="hover:text-navy">Home</a>
              <span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span>
              <span class="text-navy font-semibold" aria-current="page">My Wishlist</span>
            </nav>

            <div class="flex flex-wrap items-center gap-1.5 text-xs" role="group" aria-label="Wishlist state preview">
              <span class="text-on-surface-variant font-medium mr-1">State:</span>
              <button type="button" data-wstate="saved" class="w-state-btn px-3 py-1.5 rounded-lg bg-navy text-on-navy font-semibold">Saved (4)</button>
              <button type="button" data-wstate="guest" class="w-state-btn px-3 py-1.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold">Guest</button>
              <button type="button" data-wstate="select" class="w-state-btn px-3 py-1.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold">Bulk Select</button>
              <button type="button" data-wstate="empty" class="w-state-btn px-3 py-1.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold">Empty</button>
              <button type="button" data-wstate="loading" class="w-state-btn px-3 py-1.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold">Skeletons</button>
              <button type="button" data-wstate="error" class="w-state-btn px-3 py-1.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold">Network Error</button>
            </div>
          </div>

          <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-3">
              <div class="w-11 h-11 rounded-xl bg-gold-soft text-navy flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[24px] text-error" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">favorite</span>
              </div>
              <div>
                <div class="flex items-baseline gap-2.5">
                  <h1 class="font-headline text-2xl font-bold text-navy">My Wishlist</h1>
                  <span class="text-sm font-semibold text-on-surface-variant tabular-nums">(4 items saved)</span>
                </div>
                <p class="text-xs text-on-surface-variant">Save your favourite uniform accessories and shop whenever you&#39;re ready.</p>
              </div>
            </div>

            <div class="flex items-center gap-3">
              <a href="categories.php" class="min-h-[44px] px-4 rounded-lg border border-navy text-navy font-title text-xs font-bold inline-flex items-center">Continue Shopping</a>
              <button id="open-share-modal" type="button" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-title text-xs font-bold inline-flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[17px]" aria-hidden="true">share</span>
                <span>Share Wishlist</span>
              </button>
            </div>
          </div>
        </div>
      </section>

      <!-- 10. Guest Banner (Visible in Guest state) -->
      <section id="w-guest-banner" class="hidden max-w-7xl mx-auto w-full px-6">
        <div class="bg-navy text-on-navy rounded-xl p-5 flex flex-wrap items-center justify-between gap-4 shadow-sm">
          <div>
            <h2 class="font-headline text-base font-bold text-gold">Keep Your Favourites Across Devices</h2>
            <p class="text-xs text-on-navy/85 mt-0.5">Sign in with your email to securely save and access your wishlist.</p>
          </div>
          <a href="login.php" class="min-h-[44px] px-5 rounded-lg bg-gold text-on-gold font-title text-xs font-bold inline-flex items-center">Sign In with Email</a>
        </div>
      </section>

      <!-- Network Error Banner -->
      <section id="w-error-banner" class="hidden max-w-7xl mx-auto w-full px-6" role="alert">
        <div class="bg-surface-card border border-error rounded-xl p-5 flex items-center justify-between gap-4 shadow-sm">
          <div class="flex items-center gap-3">
            <span class="material-symbols-outlined text-error text-[24px]" aria-hidden="true">error_outline</span>
            <div>
              <p class="font-headline text-sm font-bold text-navy">Unable to load your wishlist</p>
              <p class="text-xs text-on-surface-variant">Network error occurred. Please retry.</p>
            </div>
          </div>
          <button type="button" class="min-h-[44px] px-5 rounded-lg bg-gold text-on-gold font-title text-xs font-bold">Retry</button>
        </div>
      </section>

      <!-- 2. Summary Strip -->
      <section id="w-summary-strip" class="max-w-7xl mx-auto w-full px-6 grid grid-cols-4 gap-4">
        <div class="bg-surface-card border border-outline-variant rounded-xl px-4 py-3 flex items-center justify-between shadow-sm">
          <span class="text-xs font-semibold text-on-surface-variant">Total Saved</span>
          <span class="font-headline text-lg font-bold text-navy tabular-nums">4</span>
        </div>
        <div class="bg-surface-card border border-outline-variant rounded-xl px-4 py-3 flex items-center justify-between shadow-sm">
          <span class="text-xs font-semibold text-on-surface-variant">In Stock</span>
          <span class="font-headline text-lg font-bold text-rating-green tabular-nums">3</span>
        </div>
        <div class="bg-surface-card border border-outline-variant rounded-xl px-4 py-3 flex items-center justify-between shadow-sm">
          <span class="text-xs font-semibold text-on-surface-variant">On Offer</span>
          <span class="font-headline text-lg font-bold text-navy tabular-nums">2</span>
        </div>
        <div class="bg-surface-card border border-outline-variant rounded-xl px-4 py-3 flex items-center justify-between shadow-sm">
          <span class="text-xs font-semibold text-on-surface-variant">Unavailable</span>
          <span class="font-headline text-lg font-bold text-error tabular-nums">1</span>
        </div>
      </section>

      <!-- 3. Filter, Sort & Bulk Select Toolbar -->
      <section id="w-toolbar" class="max-w-7xl mx-auto w-full px-6">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3 shadow-sm">
          <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2 text-xs">
              <button type="button" class="min-h-[36px] px-3 rounded-full bg-navy text-on-navy font-semibold">All (4)</button>
              <button type="button" class="min-h-[36px] px-3 rounded-full bg-surface border border-outline-variant text-navy font-medium">In Stock (3)</button>
              <button type="button" class="min-h-[36px] px-3 rounded-full bg-surface border border-outline-variant text-navy font-medium">Out of Stock (1)</button>
              <button type="button" class="min-h-[36px] px-3 rounded-full bg-surface border border-outline-variant text-navy font-medium">On Offer (2)</button>
              <button type="button" class="text-xs font-bold text-navy underline ml-1">Clear Filters</button>
            </div>

            <div class="flex items-center gap-3 text-xs">
              <label class="inline-flex items-center gap-2 font-semibold text-navy cursor-pointer">
                <input id="toggle-select-mode" type="checkbox" class="rounded border-outline-variant text-gold focus:ring-gold">
                <span>Select Mode</span>
              </label>
              <select aria-label="Sort wishlist" class="min-h-[40px] rounded-lg border border-outline-variant px-3 text-xs font-semibold text-navy">
                <option>Recently Added</option>
                <option>Oldest Added</option>
                <option>Price: Low to High</option>
                <option>Price: High to Low</option>
                <option>Highest Discount</option>
                <option>Name: A-Z</option>
              </select>
            </div>
          </div>

          <!-- Bulk Action Row (Shown in Select Mode) -->
          <div id="w-bulk-bar" class="hidden border-t border-outline-variant pt-3 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3 text-xs">
              <label class="inline-flex items-center gap-1.5 font-bold text-navy cursor-pointer">
                <input type="checkbox" checked class="rounded border-outline-variant text-gold">
                <span>Select All</span>
              </label>
              <span class="text-on-surface-variant font-semibold">2 selected</span>
              <button type="button" id="w-clear-select" class="text-navy underline font-semibold">Clear Selection</button>
            </div>
            <div class="flex items-center gap-2">
              <button type="button" class="move-cart-trigger min-h-[40px] px-4 rounded-lg bg-gold text-on-gold font-title text-xs font-bold">Move Selected to Cart</button>
              <button type="button" class="min-h-[40px] px-4 rounded-lg border border-error text-error font-title text-xs font-bold">Remove Selected</button>
            </div>
          </div>
        </div>
      </section>

      <!-- 4. 4-Column Desktop Wishlist Grid -->
      <section id="w-grid-section" class="max-w-7xl mx-auto w-full px-6">
        <div class="grid grid-cols-4 gap-5">

          <!-- Card 1: Price Drop + In Stock -->
          <article class="bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm flex flex-col">
            <div class="relative aspect-square bg-surface">
              <input type="checkbox" checked aria-label="Select item" class="w-card-cb hidden absolute top-3 left-3 z-10 w-5 h-5 rounded border-outline-variant text-gold focus:ring-gold">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Merchant Navy Captain Epaulettes" class="w-full h-full object-cover">
              <span class="w-discount-badge absolute top-2 left-2 px-2 py-0.5 rounded bg-error text-on-error text-[10px] font-bold">20% OFF</span>
              <div class="absolute top-2 right-2 flex flex-col gap-1.5">
                <button type="button" aria-label="Saved in wishlist" class="w-8 h-8 rounded-full bg-surface-card/95 text-error flex items-center justify-center shadow-sm"><span class="material-symbols-outlined text-[17px]" style="font-variation-settings: &#39;FILL&#39; 1;">favorite</span></button>
                <button type="button" aria-label="Share product" class="w-8 h-8 rounded-full bg-surface-card/95 text-navy flex items-center justify-center shadow-sm"><span class="material-symbols-outlined text-[16px]">share</span></button>
              </div>
            </div>
            <div class="p-3.5 flex flex-col gap-1.5 flex-1">
              <span class="px-2 py-0.5 rounded bg-gold-soft text-navy text-[10px] font-bold self-start">Price dropped since you saved (₹1,450 → ₹1,279)</span>
              <span class="text-[10px] font-semibold text-on-surface-variant uppercase">Merchant Navy · Captain</span>
              <a href="product.php" class="font-title text-xs font-bold text-navy line-clamp-2 hover:text-gold-dark">Merchant Navy Captain Epaulettes</a>
              <p class="text-[11px] text-on-surface-variant">Navy &amp; Gold · Standard · Slip-On · 1 Pair</p>
              <div class="flex items-center justify-between text-[11px]">
                <span class="font-bold text-rating-green">In Stock</span>
                <span class="text-on-surface-variant">Added 01 Dec</span>
              </div>
              <div class="flex items-baseline gap-1.5 pt-1">
                <span class="text-base font-bold text-navy tabular-nums">₹1,279</span>
                <span class="text-xs text-on-surface-variant line-through tabular-nums">₹1,599</span>
              </div>
              <div class="flex flex-col gap-1.5 mt-auto pt-2">
                <button type="button" class="move-cart-trigger min-h-[44px] w-full rounded-lg bg-gold text-on-gold font-title text-xs font-bold">Move to Cart</button>
                <div class="grid grid-cols-2 gap-1.5">
                  <button type="button" class="open-variant-modal min-h-[36px] rounded-lg border border-navy text-navy text-[11px] font-semibold">Edit Variant</button>
                  <button type="button" class="move-cart-trigger min-h-[36px] rounded-lg border border-outline-variant text-navy text-[11px] font-semibold">Add to Cart</button>
                </div>
                <div class="flex items-center justify-between text-[11px] pt-1">
                  <a href="product.php" class="font-semibold text-navy underline">View Product</a>
                  <button type="button" class="remove-w-btn font-semibold text-error underline">Remove</button>
                </div>
              </div>
            </div>
          </article>

          <!-- Card 2: Low Stock -->
          <article class="bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm flex flex-col">
            <div class="relative aspect-square bg-surface">
              <input type="checkbox" checked aria-label="Select item" class="w-card-cb hidden absolute top-3 left-3 z-10 w-5 h-5 rounded border-outline-variant text-gold focus:ring-gold">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrBaVurEUrccfKO2FGyyzG-kOqotxvs9SooCngNMa2cSHZ3jy6CS-DGPl4ABarDktY1fgQ35ObDcsdJNiCWIG_JHuEOR-UytrhO5xcmcIyhaYnlIcvjfqQEO-LvbAKrpNpGEzWeuJZiZsA7XbDfSsKlgDcRnj_VCyqs68fgQ1H3C493wv7_V1RnNu6Xn8NBY_hQ8KKSRFKji7MVmQMWPpV48NhJk7U7kDW6lUAsBbjB4-e-cW-tA0qMPkBN4GZI" alt="Indian Navy Peak Cap" class="w-full h-full object-cover">
              <span class="w-discount-badge absolute top-2 left-2 px-2 py-0.5 rounded bg-error text-on-error text-[10px] font-bold">15% OFF</span>
              <div class="absolute top-2 right-2 flex flex-col gap-1.5">
                <button type="button" aria-label="Saved in wishlist" class="w-8 h-8 rounded-full bg-surface-card/95 text-error flex items-center justify-center shadow-sm"><span class="material-symbols-outlined text-[17px]" style="font-variation-settings: &#39;FILL&#39; 1;">favorite</span></button>
                <button type="button" aria-label="Share product" class="w-8 h-8 rounded-full bg-surface-card/95 text-navy flex items-center justify-center shadow-sm"><span class="material-symbols-outlined text-[16px]">share</span></button>
              </div>
            </div>
            <div class="p-3.5 flex flex-col gap-1.5 flex-1">
              <span class="text-[10px] font-semibold text-on-surface-variant uppercase">Indian Navy · Officer</span>
              <a href="product.php" class="font-title text-xs font-bold text-navy line-clamp-2 hover:text-gold-dark">Indian Navy Officer Peak Cap</a>
              <p class="text-[11px] text-on-surface-variant">White · Size 58 cm · 1 Unit</p>
              <div class="flex items-center justify-between text-[11px]">
                <span class="font-bold text-amber">Low Stock</span>
                <span class="text-on-surface-variant">Added 24 Nov</span>
              </div>
              <div class="flex items-baseline gap-1.5 pt-1">
                <span class="text-base font-bold text-navy tabular-nums">₹1,399</span>
                <span class="text-xs text-on-surface-variant line-through tabular-nums">₹1,650</span>
              </div>
              <div class="flex flex-col gap-1.5 mt-auto pt-2">
                <button type="button" class="move-cart-trigger min-h-[44px] w-full rounded-lg bg-gold text-on-gold font-title text-xs font-bold">Move to Cart</button>
                <div class="grid grid-cols-2 gap-1.5">
                  <button type="button" class="open-variant-modal min-h-[36px] rounded-lg border border-navy text-navy text-[11px] font-semibold">Edit Variant</button>
                  <button type="button" class="move-cart-trigger min-h-[36px] rounded-lg border border-outline-variant text-navy text-[11px] font-semibold">Add to Cart</button>
                </div>
                <div class="flex items-center justify-between text-[11px] pt-1">
                  <a href="product.php" class="font-semibold text-navy underline">View Product</a>
                  <button type="button" class="remove-w-btn font-semibold text-error underline">Remove</button>
                </div>
              </div>
            </div>
          </article>

          <!-- Card 3: In Stock -->
          <article class="bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm flex flex-col">
            <div class="relative aspect-square bg-surface">
              <input type="checkbox" aria-label="Select item" class="w-card-cb hidden absolute top-3 left-3 z-10 w-5 h-5 rounded border-outline-variant text-gold focus:ring-gold">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrATUDeqvMI0ouHUiMUFLKGYDEmFmtSuNL1BObWz-2hL96llo4suHr_-i1weR7BezXu73nqilU6gfFmmxpIHNH8OWpliCjwsofcs2snAtp-TiVRnqUjMlEs_VBRS_Weu99Iq2uQsJvzhXVawAantwBSRRCN6AqSX_aaFRuFexV3IpOCpYYGIbE-DLYH2MagWapmnJwg9noA-OyiP4IQfkhBihxSLdNzxHpW6qxkZdq7HJVgp9Czzj2xQkKRO" alt="White Parade Oxford Shoes" class="w-full h-full object-cover">
              <div class="absolute top-2 right-2 flex flex-col gap-1.5">
                <button type="button" aria-label="Saved in wishlist" class="w-8 h-8 rounded-full bg-surface-card/95 text-error flex items-center justify-center shadow-sm"><span class="material-symbols-outlined text-[17px]" style="font-variation-settings: &#39;FILL&#39; 1;">favorite</span></button>
                <button type="button" aria-label="Share product" class="w-8 h-8 rounded-full bg-surface-card/95 text-navy flex items-center justify-center shadow-sm"><span class="material-symbols-outlined text-[16px]">share</span></button>
              </div>
            </div>
            <div class="p-3.5 flex flex-col gap-1.5 flex-1">
              <span class="text-[10px] font-semibold text-on-surface-variant uppercase">Footwear · Parade</span>
              <a href="product.php" class="font-title text-xs font-bold text-navy line-clamp-2 hover:text-gold-dark">White Parade Oxford Shoes</a>
              <p class="text-[11px] text-on-surface-variant">White · UK 9 · 1 Pair</p>
              <div class="flex items-center justify-between text-[11px]">
                <span class="font-bold text-rating-green">In Stock</span>
                <span class="text-on-surface-variant">Added 18 Nov</span>
              </div>
              <div class="flex items-baseline gap-1.5 pt-1">
                <span class="text-base font-bold text-navy tabular-nums">₹2,199</span>
              </div>
              <div class="flex flex-col gap-1.5 mt-auto pt-2">
                <button type="button" class="move-cart-trigger min-h-[44px] w-full rounded-lg bg-gold text-on-gold font-title text-xs font-bold">Move to Cart</button>
                <div class="grid grid-cols-2 gap-1.5">
                  <button type="button" class="open-variant-modal min-h-[36px] rounded-lg border border-navy text-navy text-[11px] font-semibold">Edit Variant</button>
                  <button type="button" class="move-cart-trigger min-h-[36px] rounded-lg border border-outline-variant text-navy text-[11px] font-semibold">Add to Cart</button>
                </div>
                <div class="flex items-center justify-between text-[11px] pt-1">
                  <a href="product.php" class="font-semibold text-navy underline">View Product</a>
                  <button type="button" class="remove-w-btn font-semibold text-error underline">Remove</button>
                </div>
              </div>
            </div>
          </article>

          <!-- Card 4: Out of Stock (Greyed, Move to Cart disabled, Notify Me + Similar + Support) -->
          <article class="bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm flex flex-col">
            <div class="relative aspect-square bg-surface">
              <input type="checkbox" aria-label="Select item" class="w-card-cb hidden absolute top-3 left-3 z-10 w-5 h-5 rounded border-outline-variant text-gold focus:ring-gold">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrAz-O-UCmhiihkUrRzmLYB7gtYFpVb_SN2DUnE-tr6-rlJMoDtvKBdpfxNwL-DJ2cAWfumPRJ7UCrAR8kOVMvf8WXltORUclKWALeyElRoosQpE8Ocs1JR5uj0cRyNjat_z22FAzDU0C7Iiz2tudueXs-xdDvCZJFhcqsjWnSRvUPLMb43Bglt48jNTsj28F_-LcukkBZVLRs1G80_Svn6VGVu92Fyv-5lODpWu0l3-0JhBsdrSUHG4nHk" alt="Black Leather Parade Shoes" class="w-full h-full object-cover grayscale opacity-70">
              <span class="absolute top-2 left-2 px-2 py-0.5 rounded bg-navy text-on-navy text-[10px] font-bold">Out of Stock</span>
              <div class="absolute top-2 right-2">
                <button type="button" aria-label="Saved in wishlist" class="w-8 h-8 rounded-full bg-surface-card/95 text-error flex items-center justify-center shadow-sm"><span class="material-symbols-outlined text-[17px]" style="font-variation-settings: &#39;FILL&#39; 1;">favorite</span></button>
              </div>
            </div>
            <div class="p-3.5 flex flex-col gap-1.5 flex-1">
              <span class="text-[10px] font-semibold text-on-surface-variant uppercase">Footwear · Ceremonial</span>
              <a href="product.php" class="font-title text-xs font-bold text-navy line-clamp-2">Black Leather Parade Shoes</a>
              <p class="text-[11px] text-on-surface-variant">Black · UK 8 · 1 Pair</p>
              <div class="flex items-center justify-between text-[11px]">
                <span class="font-bold text-error">Out of Stock</span>
                <span class="text-on-surface-variant">Added 10 Nov</span>
              </div>
              <div class="flex items-baseline gap-1.5 pt-1">
                <span class="text-base font-bold text-navy tabular-nums">₹2,499</span>
              </div>
              <div class="flex flex-col gap-1.5 mt-auto pt-2">
                <button type="button" disabled class="min-h-[44px] w-full rounded-lg bg-surface text-on-surface-variant font-title text-xs font-bold cursor-not-allowed">Move to Cart</button>
                <div class="grid grid-cols-2 gap-1.5">
                  <button type="button" class="min-h-[36px] rounded-lg border border-navy text-navy text-[11px] font-semibold">Notify Me</button>
                  <a href="category.php?slug=shoes" class="min-h-[36px] rounded-lg border border-outline-variant text-navy text-[11px] font-semibold flex items-center justify-center">View Similar</a>
                </div>
                <div class="flex items-center justify-between text-[11px] pt-1">
                  <a href="contact.php" class="font-semibold text-navy underline">Contact Support</a>
                  <button type="button" class="remove-w-btn font-semibold text-error underline">Remove</button>
                </div>
              </div>
            </div>
          </article>

        </div>
      </section>

      <!-- Skeleton Loading State -->
      <section id="w-skeleton-section" class="hidden max-w-7xl mx-auto w-full px-6 grid grid-cols-4 gap-5">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-4 h-72 animate-pulse"><div class="aspect-square bg-surface rounded-lg mb-3"></div><div class="h-3 bg-surface rounded w-3/4"></div></div>
        <div class="bg-surface-card border border-outline-variant rounded-xl p-4 h-72 animate-pulse"><div class="aspect-square bg-surface rounded-lg mb-3"></div><div class="h-3 bg-surface rounded w-3/4"></div></div>
        <div class="bg-surface-card border border-outline-variant rounded-xl p-4 h-72 animate-pulse"><div class="aspect-square bg-surface rounded-lg mb-3"></div><div class="h-3 bg-surface rounded w-3/4"></div></div>
        <div class="bg-surface-card border border-outline-variant rounded-xl p-4 h-72 animate-pulse"><div class="aspect-square bg-surface rounded-lg mb-3"></div><div class="h-3 bg-surface rounded w-3/4"></div></div>
      </section>

      <!-- 13. Empty Wishlist State -->
      <section id="w-empty-state" class="hidden max-w-7xl mx-auto w-full px-6">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-10 text-center flex flex-col items-center gap-3 shadow-sm">
          <div class="w-16 h-16 rounded-full bg-surface flex items-center justify-center text-navy">
            <span class="material-symbols-outlined text-[34px]" aria-hidden="true">favorite_border</span>
          </div>
          <h2 class="font-headline text-xl font-bold text-navy">Your Wishlist Is Empty</h2>
          <p class="text-sm text-on-surface-variant max-w-md">Save the products you love and find them here whenever you&#39;re ready.</p>
          <div class="flex gap-3 pt-2">
            <a href="shop.php" class="min-h-[44px] px-5 rounded-lg bg-gold text-on-gold font-title text-xs font-bold inline-flex items-center">Browse Products</a>
            <a href="categories.php" class="min-h-[44px] px-5 rounded-lg border border-navy text-navy font-title text-xs font-bold inline-flex items-center">Explore Categories</a>
          </div>
        </div>
      </section>

      <!-- 11. Complete Your Uniform / You May Also Like -->
      <section class="max-w-7xl mx-auto w-full px-6 flex flex-col gap-4">
        <h2 class="font-headline text-lg font-bold text-navy">Complete Your Uniform</h2>
        <div class="grid grid-cols-4 gap-4">
          <a href="product.php" class="bg-surface-card border border-outline-variant rounded-xl p-3 flex items-center gap-3 hover:border-gold">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrAaMy28-7IVNhfgn5jgXrUpeNYX2zog7PNvKt6Rl_QY-m5M3Of1afEVOGAto6QqG6f7aX4wy2xua8o346ICLf-W94xNsfnij2FOiYYVVFvlHjC65ak6JqAzXN7h6h9hqckN9lVXotE3ZMz4qFhxnn4huP04fMzOGw2p4ctCtMV-dotR7cD8sggHRHl8-oWZ68ckqXuqxNZ_JqJF_rlJihL6Wun4OfcgCsU-rF_PuLz9c5k89bN_Bz56ap32YD0JJQ" alt="Merchant Navy Peak Cap" class="w-16 h-16 rounded-lg object-cover shrink-0">
            <div class="min-w-0">
              <p class="text-xs font-semibold text-navy truncate">Merchant Navy Peak Cap</p>
              <p class="text-xs font-bold text-navy tabular-nums">₹1,450</p>
            </div>
          </a>
          <a href="product.php" class="bg-surface-card border border-outline-variant rounded-xl p-3 flex items-center gap-3 hover:border-gold">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrDsluQrgRiFFJOLi5f2doui5h7CbyKm7yqQ643853dWYYiXide0BnpouieFDxCcKmft-DTcHZAiPTUOVaJmw_8oOKkAt3bDXgJfYwN1L4zTMVPaZRiHgm3Ejyd722I4IOvkgBWZPb273CxPhx5WNudNMEFz5lNPVqvMRwVklql5kxPNb4sV-5BthWmAuRM9uxveEbysfN3N5c_COqW5t-gUMShk4ihQirKUBASYeTfk1Cv_" alt="Brass Anchor Parade Belt" class="w-16 h-16 rounded-lg object-cover shrink-0">
            <div class="min-w-0">
              <p class="text-xs font-semibold text-navy truncate">Brass Anchor Parade Belt</p>
              <p class="text-xs font-bold text-navy tabular-nums">₹899</p>
            </div>
          </a>
          <a href="product.php" class="bg-surface-card border border-outline-variant rounded-xl p-3 flex items-center gap-3 hover:border-gold">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrDFfyyPPSQpuzouwLg23ZdTO37Hyz4VPYu9ei0CbBtHtB09LAw_JxIQD0bnHZcmLPCFoTesU-N-Bf_yKaYvF6uWM39A7MFfzH2h-nsUCB0QQl9WxwdFxEMlolXaWV8UxGJVQK3jAZtezpCvCXPZqvqegNbuRQ71PZPgZRvPuBzQHX2wW1jnajSZShsXlNvcu3MGMexQ6y2GVatmhZPNQJsw-xAl1db15MF-lXhEKICUKl9XgHs" alt="Naval Anchor Collar Badges" class="w-16 h-16 rounded-lg object-cover shrink-0">
            <div class="min-w-0">
              <p class="text-xs font-semibold text-navy truncate">Naval Collar Badges</p>
              <p class="text-xs font-bold text-navy tabular-nums">₹499</p>
            </div>
          </a>
          <a href="product.php" class="bg-surface-card border border-outline-variant rounded-xl p-3 flex items-center gap-3 hover:border-gold">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrBSAjCvf1jRuMTGOMzKmU3xVjl29uFcLYMbb2VhzPipBf5A5vVsb-TbMHwP4Vk2Yx20KR2oEa6zDwUzSU6UFRAcKXe5VEPKsSCXs_Nu92zxi-Z7JJ5DS_DGu3pKOftuHtAg1Tb056xZTdVa35JEBc9GMPJ7ors1-NP5F1r_irezhcGVoT8tE1NeS-jQ55t9ZA6bYJ8hLPzRmSZbfMkLTfXZWTdkDXySN4rWkBIySzGKrjuf5jy2MBPeat_3dFEXZ24" alt="Olive Woollen Beret" class="w-16 h-16 rounded-lg object-cover shrink-0">
            <div class="min-w-0">
              <p class="text-xs font-semibold text-navy truncate">Olive Woollen Beret</p>
              <p class="text-xs font-bold text-navy tabular-nums">₹549</p>
            </div>
          </a>
        </div>
      </section>
    </main>

    <!-- Full Desktop Navy Footer -->
    <?php include __DIR__ . '/includes/storefront/footer-desktop-1.php'; ?>

  </div>

  <!-- 8. Variant Modal -->
  <div id="variant-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-navy/60" role="dialog" aria-modal="true" aria-label="Edit Product Variant">
    <div class="bg-surface-card rounded-2xl max-w-md w-full p-6 flex flex-col gap-4 shadow-xl">
      <div class="flex items-center justify-between border-b border-outline-variant pb-2">
        <h2 class="font-headline text-lg font-bold text-navy">Edit Variant</h2>
        <button id="close-variant-modal" type="button" aria-label="Close" class="w-10 h-10 rounded-full hover:bg-surface flex items-center justify-center text-navy"><span class="material-symbols-outlined text-[20px]">close</span></button>
      </div>
      <div class="flex flex-col gap-3 text-xs">
        <div>
          <p class="font-bold text-navy mb-1.5">Rank</p>
          <div class="flex flex-wrap gap-2">
            <button type="button" class="px-3 py-2 rounded-lg border-2 border-gold bg-gold-soft text-navy font-bold">Captain (4 Stripes)</button>
            <button type="button" class="px-3 py-2 rounded-lg border border-outline-variant text-navy">Chief Officer (3 Stripes)</button>
          </div>
        </div>
        <div>
          <p class="font-bold text-navy mb-1.5">Backing Type</p>
          <div class="flex flex-wrap gap-2">
            <button type="button" class="px-3 py-2 rounded-lg border-2 border-gold bg-gold-soft text-navy font-bold">Slip-On Rigid</button>
            <button type="button" disabled class="px-3 py-2 rounded-lg border border-outline-variant bg-surface text-on-surface-variant opacity-60 cursor-not-allowed">Velcro (Unavailable)</button>
          </div>
        </div>
      </div>
      <button id="save-variant-btn" type="button" class="min-h-[44px] rounded-lg bg-gold text-on-gold font-title text-xs font-bold">Save Variant</button>
    </div>
  </div>

  <!-- 9. Share Wishlist Modal -->
  <div id="share-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-navy/60" role="dialog" aria-modal="true" aria-label="Share Wishlist">
    <div class="bg-surface-card rounded-2xl max-w-md w-full p-6 flex flex-col gap-4 shadow-xl">
      <div class="flex items-center justify-between border-b border-outline-variant pb-2">
        <h2 class="font-headline text-lg font-bold text-navy">Share Wishlist</h2>
        <button id="close-share-modal" type="button" aria-label="Close" class="w-10 h-10 rounded-full hover:bg-surface flex items-center justify-center text-navy"><span class="material-symbols-outlined text-[20px]">close</span></button>
      </div>
      <p class="text-xs text-on-surface-variant">Public read-only link shows only selected product names, images, prices, and links (never your personal details). Revocable anytime.</p>
      <div class="flex flex-col gap-2 text-xs text-navy">
        <label class="inline-flex items-center gap-2"><input type="checkbox" checked class="rounded border-outline-variant text-gold">Merchant Navy Captain Epaulettes</label>
        <label class="inline-flex items-center gap-2"><input type="checkbox" checked class="rounded border-outline-variant text-gold">Indian Navy Officer Peak Cap</label>
      </div>
      <div class="flex gap-2">
        <button id="copy-share-link" type="button" class="flex-1 min-h-[44px] rounded-lg bg-gold text-on-gold font-title text-xs font-bold">Copy Share Link</button>
        <a href="https://wa.me/?text=Check%20out%20my%20RR%20Enterprises%20wishlist" target="_blank" rel="noopener noreferrer" class="min-h-[44px] px-4 rounded-lg bg-whatsapp text-on-whatsapp font-title text-xs font-bold inline-flex items-center gap-1">WhatsApp</a>
      </div>
    </div>
  </div>

  <!-- 7. Success / Undo Toast -->
  <div id="w-toast" class="hidden fixed bottom-6 right-6 z-50 bg-navy text-on-navy rounded-xl px-4 py-3 shadow-xl flex items-center gap-3 text-xs">
    <span id="w-toast-msg" class="font-semibold">Item moved to your cart.</span>
    <a href="cart.php" class="text-gold font-bold underline">View Cart</a>
    <button id="w-toast-close" type="button" class="text-on-navy/70 hover:text-on-navy">×</button>
  </div>

  <script>
    (function () {
      var bulkBar = document.getElementById('w-bulk-bar');
      var cbs = document.querySelectorAll('.w-card-cb');
      var badges = document.querySelectorAll('.w-discount-badge');
      var selectToggle = document.getElementById('toggle-select-mode');

      function setSelectMode(on) {
        selectToggle.checked = on;
        bulkBar.classList.toggle('hidden', !on);
        cbs.forEach(function (c) { c.classList.toggle('hidden', !on); });
        badges.forEach(function (b) { b.classList.toggle('hidden', on); });
      }
      selectToggle.addEventListener('change', function () { setSelectMode(this.checked); });
      document.getElementById('w-clear-select').addEventListener('click', function () { setSelectMode(false); });

      var varModal = document.getElementById('variant-modal');
      document.querySelectorAll('.open-variant-modal').forEach(function (b) { b.addEventListener('click', function () { varModal.classList.remove('hidden'); }); });
      document.getElementById('close-variant-modal').addEventListener('click', function () { varModal.classList.add('hidden'); });
      document.getElementById('save-variant-btn').addEventListener('click', function () { varModal.classList.add('hidden'); });

      var shareModal = document.getElementById('share-modal');
      document.getElementById('open-share-modal').addEventListener('click', function () { shareModal.classList.remove('hidden'); });
      document.getElementById('close-share-modal').addEventListener('click', function () { shareModal.classList.add('hidden'); });

      var toast = document.getElementById('w-toast');
      var toastMsg = document.getElementById('w-toast-msg');
      document.querySelectorAll('.move-cart-trigger').forEach(function (b) {
        b.addEventListener('click', function () { toastMsg.textContent = 'Item moved to your cart.'; toast.classList.remove('hidden'); });
      });
      document.querySelectorAll('.remove-w-btn').forEach(function (b) {
        b.addEventListener('click', function () { toastMsg.textContent = 'Item removed from your wishlist.'; toast.classList.remove('hidden'); });
      });
      document.getElementById('w-toast-close').addEventListener('click', function () { toast.classList.add('hidden'); });

      document.querySelectorAll('.w-state-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
          var s = this.dataset.wstate;
          document.querySelectorAll('.w-state-btn').forEach(function (b) {
            var act = b.dataset.wstate === s;
            b.classList.toggle('bg-navy', act);
            b.classList.toggle('text-on-navy', act);
            b.classList.toggle('bg-surface-card', !act);
            b.classList.toggle('text-navy', !act);
          });
          setSelectMode(s === 'select');
          document.getElementById('w-guest-banner').classList.toggle('hidden', s !== 'guest');
          document.getElementById('w-error-banner').classList.toggle('hidden', s !== 'error');
          document.getElementById('w-empty-state').classList.toggle('hidden', s !== 'empty');
          document.getElementById('w-skeleton-section').classList.toggle('hidden', s !== 'loading');
          var showGrid = (s === 'saved' || s === 'guest' || s === 'select');
          document.getElementById('w-grid-section').classList.toggle('hidden', !showGrid);
          document.getElementById('w-summary-strip').classList.toggle('hidden', s === 'empty');
          document.getElementById('w-toolbar').classList.toggle('hidden', s === 'empty');
        });
      });
    })();
  </script>


</body></html>