<?php $pageTitle = 'Shopping Cart — RR Enterprises'; ?>
<?php include __DIR__ . '/includes/storefront/head-shared-3.php'; ?>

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
          <a href="cart.php" aria-current="page" aria-label="Shopping Cart" class="relative inline-flex items-center gap-1.5 px-4 py-2 min-h-[44px] rounded-full bg-navy text-on-navy hover:bg-navy-light transition-colors">
            <span class="material-symbols-outlined text-[20px] text-gold" aria-hidden="true">shopping_cart</span>
            <span class="font-label text-[13px] font-semibold">Cart</span>
            <span id="header-cart-badge" class="min-w-5 h-5 px-1 rounded-full bg-gold text-on-gold font-label text-[11px] font-bold flex items-center justify-center tabular-nums">2</span>
          </a>
        </div>
      </div>

      <!-- Menu Bar -->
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

    <main id="cart-app" data-cart-endpoint="api/cart.php" class="flex-1 flex flex-col gap-8 pb-16">

      <!-- 1 & 2. Breadcrumb + Heading + 3-Step Checkout Progress -->
      <section class="bg-surface-card border-b border-outline-variant py-5 px-6">
        <div class="max-w-7xl mx-auto flex flex-col gap-4">
          <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs text-on-surface-variant">
            <a href="index.php" class="hover:text-navy">Home</a>
            <span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span>
            <span class="text-navy font-semibold" aria-current="page">Shopping Cart</span>
          </nav>

          <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-baseline gap-3">
              <h1 class="font-headline text-2xl font-bold text-navy">Your Shopping Cart</h1>
              <span id="cart-heading-count" class="text-sm font-semibold text-on-surface-variant">(2 items)</span>
            </div>

            <!-- Compact 3-Step Progress -->
            <ol aria-label="Checkout progress" class="flex items-center gap-2 text-xs font-semibold">
              <li class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-gold text-on-gold font-bold">
                <span>1. Shopping Cart</span>
              </li>
              <span class="material-symbols-outlined text-[16px] text-on-surface-variant" aria-hidden="true">chevron_right</span>
              <li class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-surface text-on-surface-variant">
                <span>2. Checkout</span>
              </li>
              <span class="material-symbols-outlined text-[16px] text-on-surface-variant" aria-hidden="true">chevron_right</span>
              <li class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-surface text-on-surface-variant">
                <span>3. Order Confirmation</span>
              </li>
            </ol>

            <a href="categories.php" class="inline-flex items-center gap-1 text-sm font-semibold text-navy hover:text-gold-dark underline">
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
              <span>Continue Shopping</span>
            </a>
          </div>
        </div>
      </section>

      <!-- Undo Remove Toast -->
      <div id="undo-toast" class="hidden max-w-7xl mx-auto w-full px-6">
        <div class="bg-navy text-on-navy rounded-xl px-4 py-3 flex items-center justify-between gap-4 shadow-md">
          <span id="undo-toast-text" class="text-sm font-medium">Item removed from cart.</span>
          <button id="undo-remove-btn" type="button" class="px-4 py-1.5 min-h-[36px] rounded-lg bg-gold text-on-gold text-xs font-bold">Undo</button>
        </div>
      </div>

      <!-- 11. Empty Cart State (shown when cart items = 0) -->
      <section id="empty-cart-section" class="hidden max-w-7xl mx-auto w-full px-6">
        <div class="bg-surface-card border border-outline-variant rounded-2xl p-12 text-center flex flex-col items-center gap-4 shadow-sm">
          <div class="w-20 h-20 rounded-full bg-surface flex items-center justify-center text-navy">
            <span class="material-symbols-outlined text-[42px]" aria-hidden="true">shopping_bag</span>
          </div>
          <h2 class="font-headline text-2xl font-bold text-navy">Your Cart is Empty</h2>
          <p class="text-sm text-on-surface-variant max-w-md">Explore our collection of premium uniform accessories.</p>
          <div class="flex items-center gap-3 pt-2">
            <a href="shop.php" class="min-h-[44px] px-6 py-3 rounded-lg bg-gold text-on-gold font-title text-sm font-bold inline-flex items-center">Continue Shopping</a>
            <a href="categories.php" class="min-h-[44px] px-6 py-3 rounded-lg bg-navy text-on-navy font-title text-sm font-bold inline-flex items-center">Browse Categories</a>
          </div>
        </div>
      </section>

      <!-- Main Two-Column Cart Layout (65% Left / 35% Right) -->
      <section id="cart-main-grid" class="max-w-7xl mx-auto w-full px-6 grid grid-cols-12 gap-8 items-start">

        <!-- Left Column (8 cols ~ 65%): Free Shipping Bar, Cart Items, Share Cart, Saved for Later -->
        <div class="col-span-8 flex flex-col gap-6">

          <!-- 3. Free Shipping Progress Bar -->
          <div id="free-shipping-box" class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2 shadow-sm">
            <div class="flex items-center justify-between text-xs font-semibold">
              <span id="shipping-msg" class="text-rating-green flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">local_shipping</span>
                <span>You have unlocked free shipping!</span>
              </span>
              <span id="shipping-threshold-label" class="text-on-surface-variant tabular-nums">₹1,928 / ₹999</span>
            </div>
            <div class="w-full h-2 rounded-full bg-surface overflow-hidden">
              <div id="shipping-progress-bar" class="h-full bg-rating-green w-full transition-all duration-300"></div>
            </div>
          </div>

          <!-- 4 & 5. Cart Item Cards -->
          <div id="cart-items-list" class="flex flex-col gap-4"></div>

          <!-- 10. Share Cart Panel (Public links, variants & quantities only) -->
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-wrap items-center justify-between gap-3 shadow-sm">
            <div class="flex items-center gap-2">
              <span class="material-symbols-outlined text-navy text-[20px]" aria-hidden="true">share</span>
              <span class="font-title text-sm font-bold text-navy">Share Cart</span>
              <span class="text-xs text-on-surface-variant">(Public product links, variants &amp; quantities only)</span>
            </div>
            <div class="flex items-center gap-2">
              <a id="share-cart-wa" href="https://wa.me/?text=My%20RR%20Enterprises%20Cart" target="_blank" rel="noopener noreferrer" class="min-h-[44px] px-4 py-2 rounded-lg bg-whatsapp text-on-whatsapp text-xs font-semibold inline-flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chat</span>
                <span>WhatsApp</span>
              </a>
              <button id="copy-cart-list-btn" type="button" class="min-h-[44px] px-4 py-2 rounded-lg border border-outline-variant hover:border-gold text-navy text-xs font-semibold inline-flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">content_copy</span>
                <span>Copy List</span>
              </button>
            </div>
          </div>

          <!-- 6. Saved for Later (Hidden when empty) -->
          <section id="saved-for-later-section" aria-label="Saved for Later" class="bg-surface-card border border-outline-variant rounded-xl p-5 flex flex-col gap-4 shadow-sm">
            <h2 class="font-headline text-lg font-bold text-navy">Saved for Later (<span id="saved-count">1</span>)</h2>
            <div id="saved-items-list" class="flex flex-col gap-3"></div>
          </section>
        </div>

        <!-- Right Column (4 cols ~ 35%): Coupon Box & Sticky Order Summary -->
        <aside class="col-span-4 flex flex-col gap-5 sticky top-36">

          <!-- 7. Coupon Box -->
          <div class="bg-surface-card border border-outline-variant rounded-xl p-5 flex flex-col gap-3 shadow-sm">
            <div class="flex items-center justify-between">
              <h2 class="font-headline text-base font-bold text-navy">Apply Coupon</h2>
              <button id="open-offers-btn" type="button" class="text-xs font-semibold text-navy hover:text-gold-dark underline">View Available Offers</button>
            </div>
            <form id="coupon-form" class="flex gap-2">
              <input id="coupon-input" type="text" placeholder="Enter coupon code" aria-label="Coupon code" class="flex-1 min-h-[48px] rounded-lg border border-outline-variant px-3.5 text-sm text-navy uppercase focus:border-navy focus:ring-gold">
              <button type="submit" class="min-h-[48px] px-5 rounded-lg bg-navy hover:bg-navy-light text-on-navy font-title text-xs font-bold shrink-0">Apply</button>
            </form>
            <div id="applied-coupon-chip" class="hidden items-center justify-between bg-gold-soft border border-gold rounded-lg px-3 py-2 text-xs">
              <span class="font-bold text-navy">Applied: <span id="applied-coupon-code"></span></span>
              <button id="remove-coupon-btn" type="button" class="text-error font-semibold hover:underline">Remove</button>
            </div>
            <p id="coupon-feedback" class="hidden text-xs font-semibold"></p>
          </div>

          <!-- 8. Order Summary -->
          <div class="bg-surface-card border border-outline-variant rounded-xl p-5 flex flex-col gap-4 shadow-sm">
            <h2 class="font-headline text-lg font-bold text-navy border-b border-outline-variant pb-3">Order Summary</h2>

            <dl class="flex flex-col gap-2.5 text-sm">
              <div class="flex justify-between"><dt class="text-on-surface-variant">Total Items</dt><dd id="sum-items" class="font-semibold text-navy tabular-nums">2</dd></div>
              <div class="flex justify-between"><dt class="text-on-surface-variant">MRP Total</dt><dd id="sum-mrp" class="font-semibold text-navy tabular-nums">₹2,448</dd></div>
              <div class="flex justify-between"><dt class="text-on-surface-variant">Product Discount</dt><dd id="sum-prod-disc" class="font-semibold text-rating-green tabular-nums">-₹520</dd></div>
              <div class="flex justify-between"><dt class="text-on-surface-variant">Subtotal</dt><dd id="sum-subtotal" class="font-semibold text-navy tabular-nums">₹1,928</dd></div>
              <div id="sum-coupon-row" class="hidden flex justify-between"><dt class="text-on-surface-variant">Coupon Discount</dt><dd id="sum-coupon-disc" class="font-semibold text-rating-green tabular-nums">-₹0</dd></div>
              <div class="flex justify-between"><dt class="text-on-surface-variant">Shipping</dt><dd id="sum-shipping" class="font-semibold text-rating-green">Free</dd></div>
              <div class="flex justify-between text-xs"><dt class="text-on-surface-variant">Included GST (CGST 6% + SGST 6%)</dt><dd id="sum-gst" class="font-medium text-on-surface-variant tabular-nums">₹207</dd></div>
            </dl>

            <div class="border-t border-b border-outline-variant py-3 flex items-baseline justify-between">
              <div>
                <span class="font-headline text-base font-bold text-navy block">Grand Total</span>
                <span id="sum-savings" class="text-xs font-semibold text-rating-green tabular-nums">You save ₹520 on this order</span>
              </div>
              <span id="sum-grand-total" class="font-headline text-2xl font-bold text-navy tabular-nums">₹1,928</span>
            </div>

            <a href="checkout.php" class="w-full min-h-[48px] px-5 py-3 rounded-lg bg-gold hover:bg-gold/90 text-on-gold font-title text-sm font-bold inline-flex items-center justify-center gap-2 shadow-sm transition-colors">
              <span>Proceed to Checkout</span>
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
            </a>

            <div class="flex items-center justify-center gap-1.5 text-xs text-on-surface-variant">
              <span class="material-symbols-outlined text-[16px] text-rating-green" aria-hidden="true">lock</span>
              <span>Secure server-validated checkout &amp; GST invoice</span>
            </div>

            <div class="flex flex-wrap items-center justify-center gap-1.5 pt-1">
              <span class="px-2 py-0.5 rounded bg-surface border border-outline-variant text-[10px] font-bold text-navy">UPI</span>
              <span class="px-2 py-0.5 rounded bg-surface border border-outline-variant text-[10px] font-bold text-navy">Visa</span>
              <span class="px-2 py-0.5 rounded bg-surface border border-outline-variant text-[10px] font-bold text-navy">Mastercard</span>
              <span class="px-2 py-0.5 rounded bg-surface border border-outline-variant text-[10px] font-bold text-navy">RuPay</span>
              <span class="px-2 py-0.5 rounded bg-surface border border-outline-variant text-[10px] font-bold text-navy">Netbanking</span>
              <span class="px-2 py-0.5 rounded bg-gold-soft border border-gold text-[10px] font-bold text-navy">COD</span>
            </div>
            <p class="text-[11px] text-center text-on-surface-variant">COD availability depends on PIN code.</p>

            <div class="border-t border-outline-variant pt-3 text-center">
              <a href="https://wa.me/919999999999?text=Hello%20RR%20Enterprises%2C%20I%20need%20help%20with%20my%20cart." target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-xs font-semibold text-whatsapp hover:underline">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chat</span>
                <span>Need help? WhatsApp us</span>
              </a>
            </div>
          </div>
        </aside>
      </section>

      <!-- 9. Complete Your Uniform Suggestions (Never auto-added) -->
      <section aria-label="Complete Your Uniform" class="max-w-7xl mx-auto w-full px-6 flex flex-col gap-4">
        <div class="flex items-center justify-between">
          <h2 class="font-headline text-xl font-bold text-navy">Complete Your Uniform</h2>
          <a href="categories.php" class="text-xs font-semibold text-navy hover:text-gold-dark underline">View All</a>
        </div>
        <div id="suggestions-grid" class="grid grid-cols-4 gap-4 items-stretch"></div>
      </section>

      <!-- Recently Viewed (Hidden if empty) -->
      <section id="recently-viewed-section" aria-label="Recently Viewed" class="hidden max-w-7xl mx-auto w-full px-6 flex flex-col gap-4">
        <h2 class="font-headline text-xl font-bold text-navy">Recently Viewed</h2>
        <div id="recently-viewed-grid" class="grid grid-cols-4 gap-4 items-stretch"></div>
      </section>
    </main>

    <!-- Dark Navy Footer -->
    <?php include __DIR__ . '/includes/storefront/footer-desktop-3.php'; ?>

  </div>

  <!-- Desktop Edit Variant Modal -->
  <div id="edit-variant-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-navy/60" role="dialog" aria-modal="true" aria-labelledby="edit-var-title">
    <div class="bg-surface-card rounded-2xl max-w-md w-full p-6 flex flex-col gap-4 shadow-xl">
      <div class="flex items-center justify-between border-b border-outline-variant pb-3">
        <h2 id="edit-var-title" class="font-headline text-lg font-bold text-navy">Edit Variant</h2>
        <button id="close-edit-modal" type="button" aria-label="Close" class="w-10 h-10 rounded-full hover:bg-surface flex items-center justify-center text-navy">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
        </button>
      </div>
      <div class="flex flex-col gap-3">
        <div>
          <label for="edit-size-select" class="text-xs font-bold text-navy block mb-1">Size</label>
          <select id="edit-size-select" class="w-full min-h-[48px] rounded-lg border border-outline-variant text-sm text-navy">
            <option>Standard (12.5 x 5 cm)</option>
            <option>Long (13.5 x 5.5 cm)</option>
          </select>
        </div>
        <div>
          <label for="edit-backing-select" class="text-xs font-bold text-navy block mb-1">Backing Type</label>
          <select id="edit-backing-select" class="w-full min-h-[48px] rounded-lg border border-outline-variant text-sm text-navy">
            <option>Slip-on Sleeve</option>
            <option>Velcro Fastener</option>
          </select>
        </div>
        <button id="save-edit-variant" type="button" class="min-h-[44px] rounded-lg bg-gold text-on-gold font-bold text-sm mt-2">Save Changes</button>
      </div>
    </div>
  </div>

  <!-- View Available Offers Modal -->
  <div id="offers-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-navy/60" role="dialog" aria-modal="true" aria-labelledby="offers-modal-title">
    <div class="bg-surface-card rounded-2xl max-w-md w-full p-6 flex flex-col gap-4 shadow-xl">
      <div class="flex items-center justify-between border-b border-outline-variant pb-3">
        <h2 id="offers-modal-title" class="font-headline text-lg font-bold text-navy">Available Offers</h2>
        <button id="close-offers-modal" type="button" aria-label="Close" class="w-10 h-10 rounded-full hover:bg-surface flex items-center justify-center text-navy">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
        </button>
      </div>
      <p class="text-xs text-on-surface-variant">Offers are loaded dynamically and validated on the server at checkout.</p>
      <div class="border border-outline-variant rounded-xl p-3 flex items-center justify-between gap-3">
        <div>
          <span class="font-mono text-xs font-bold text-navy bg-gold-soft px-2 py-0.5 rounded">UNIFORM10</span>
          <p class="text-xs text-on-surface-variant mt-1">10% off on orders above ₹1,500</p>
        </div>
        <button type="button" data-code="UNIFORM10" class="apply-offer-btn min-h-[36px] px-3 rounded-lg bg-navy text-on-navy text-xs font-bold">Apply</button>
      </div>
    </div>
  </div>

  <script data-stitch-original-script="abaf0e03c908c48b===../../images/cat_epaulettes.jpg|||de7b9bd5bc2c8827===../../images/cat_belts.jpg|||e1a8b8e0871a70fa===../../images/cat_badges.jpg|||41d8da9edb4e21df===../../images/cat_merchant_navy_cap.jpg|||e1a8b8e0871a70fa===../../images/cat_badges.jpg|||dbb103b828e50392===../../images/cat_shoes_black.jpg|||9cca6dc7bcee6a46===../../images/prod_shoes_white.jpg">
    (function () {
      var cartItems = [
        { id: 1, name: 'Merchant Navy Captain Epaulettes', service: 'Merchant Navy', rank: 'Captain (4 Stripes)', colour: 'Gold on Navy', size: 'Standard (12.5 x 5 cm)', backing: 'Slip-on Sleeve', unit: '1 Pair', mrp: 1599, price: 1279, qty: 1, stock: 14, img: 'https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV', errorMsg: '' },
        { id: 2, name: 'Brass Anchor Parade Belt', service: 'Indian Navy', rank: 'All Ranks', colour: 'Black & Brass', size: '34–38 in', backing: 'Hook Buckle', unit: '1 Piece', mrp: 849, price: 649, qty: 1, stock: 8, img: 'https://lh3.googleusercontent.com/aida/ALJJyrDsluQrgRiFFJOLi5f2doui5h7CbyKm7yqQ643853dWYYiXide0BnpouieFDxCcKmft-DTcHZAiPTUOVaJmw_8oOKkAt3bDXgJfYwN1L4zTMVPaZRiHgm3Ejyd722I4IOvkgBWZPb273CxPhx5WNudNMEFz5lNPVqvMRwVklql5kxPNb4sV-5BthWmAuRM9uxveEbysfN3N5c_COqW5t-gUMShk4ihQirKUBASYeTfk1Cv_', errorMsg: 'Price updated from ₹699 to ₹649' }
      ];
      var savedItems = [
        { id: 3, name: 'Gold Bullion Cap Badge', price: 449, mrp: 599, img: 'https://lh3.googleusercontent.com/aida/ALJJyrDFfyyPPSQpuzouwLg23ZdTO37Hyz4VPYu9ei0CbBtHtB09LAw_JxIQD0bnHZcmLPCFoTesU-N-Bf_yKaYvF6uWM39A7MFfzH2h-nsUCB0QQl9WxwdFxEMlolXaWV8UxGJVQK3jAZtezpCvCXPZqvqegNbuRQ71PZPgZRvPuBzQHX2wW1jnajSZShsXlNvcu3MGMexQ6y2GVatmhZPNQJsw-xAl1db15MF-lXhEKICUKl9XgHs' }
      ];
      var appliedCoupon = null;
      var lastRemoved = null;
      var editingId = null;

      function renderAll() {
        var totalQty = cartItems.reduce(function (s, i) { return s + i.qty; }, 0);
        document.getElementById('header-cart-badge').textContent = totalQty;
        document.getElementById('cart-heading-count').textContent = '(' + totalQty + (totalQty === 1 ? ' item)' : ' items)');

        var isEmpty = cartItems.length === 0;
        document.getElementById('empty-cart-section').classList.toggle('hidden', !isEmpty);
        document.getElementById('cart-main-grid').classList.toggle('hidden', isEmpty);

        // Render cart items
        var listEl = document.getElementById('cart-items-list');
        listEl.innerHTML = cartItems.map(function (item) {
          return '<article class="bg-surface-card border border-outline-variant rounded-xl p-5 flex gap-5 shadow-sm">' +
            '<a href="product.php" class="w-28 h-28 rounded-lg overflow-hidden bg-surface shrink-0 border border-outline-variant">' +
              '<img src="' + item.img + '" alt="' + item.name + '" class="w-full h-full object-cover">' +
            '</a>' +
            '<div class="flex-1 min-w-0 flex flex-col justify-between gap-3">' +
              '<div class="flex items-start justify-between gap-4">' +
                '<div class="flex flex-col gap-1">' +
                  '<div class="flex items-center gap-2">' +
                    '<span class="px-2 py-0.5 rounded bg-navy text-on-navy text-[10px] font-semibold uppercase">' + item.service + '</span>' +
                    '<span class="text-xs font-semibold text-rating-green">In Stock (' + item.stock + ' left)</span>' +
                  '</div>' +
                  '<a href="product.php" class="font-headline text-base font-bold text-navy hover:text-gold-dark">' + item.name + '</a>' +
                  '<p class="text-xs text-on-surface-variant">Rank: ' + item.rank + ' • Colour: ' + item.colour + ' • Size: ' + item.size + ' • Backing: ' + item.backing + ' • Unit: ' + item.unit + '</p>' +
                  (item.errorMsg ? '<p class="text-xs font-semibold text-error flex items-center gap-1 mt-1"><span class="material-symbols-outlined text-[15px]">info</span><span>' + item.errorMsg + '</span></p>' : '') +
                '</div>' +
                '<div class="text-right shrink-0">' +
                  '<span class="font-headline text-lg font-bold text-navy tabular-nums block">₹' + (item.price * item.qty).toLocaleString('en-IN') + '</span>' +
                  '<span class="text-xs text-on-surface-variant line-through tabular-nums">₹' + (item.mrp * item.qty).toLocaleString('en-IN') + '</span>' +
                '</div>' +
              '</div>' +
              '<div class="flex flex-wrap items-center justify-between gap-3 border-t border-outline-variant pt-3">' +
                '<div class="inline-flex items-center border border-outline-variant rounded-lg">' +
                  '<button type="button" data-act="dec" data-id="' + item.id + '" aria-label="Decrease quantity" class="cart-act w-10 h-10 flex items-center justify-center text-navy hover:bg-surface"><span class="material-symbols-outlined text-[18px]">remove</span></button>' +
                  '<span class="w-10 text-center text-sm font-bold text-navy tabular-nums">' + item.qty + '</span>' +
                  '<button type="button" data-act="inc" data-id="' + item.id + '" aria-label="Increase quantity" class="cart-act w-10 h-10 flex items-center justify-center text-navy hover:bg-surface"><span class="material-symbols-outlined text-[18px]">add</span></button>' +
                '</div>' +
                '<div class="flex flex-wrap items-center gap-3 text-xs font-semibold">' +
                  '<button type="button" data-act="edit" data-id="' + item.id + '" class="cart-act min-h-[36px] px-2 text-navy hover:text-gold-dark underline">Edit Variant</button>' +
                  '<button type="button" data-act="save" data-id="' + item.id + '" class="cart-act min-h-[36px] px-2 text-navy hover:text-gold-dark underline">Save for Later</button>' +
                  '<button type="button" data-act="wish" data-id="' + item.id + '" class="cart-act min-h-[36px] px-2 text-navy hover:text-gold-dark underline">Move to Wishlist</button>' +
                  '<button type="button" data-act="remove" data-id="' + item.id + '" class="cart-act min-h-[36px] px-2 text-error hover:underline">Remove</button>' +
                '</div>' +
              '</div>' +
            '</div>' +
          '</article>';
        }).join('');

        // Totals
        var mrpTotal = cartItems.reduce(function (s, i) { return s + i.mrp * i.qty; }, 0);
        var subtotal = cartItems.reduce(function (s, i) { return s + i.price * i.qty; }, 0);
        var prodDisc = mrpTotal - subtotal;
        var couponDisc = (appliedCoupon && subtotal >= 1500) ? Math.round(subtotal * 0.1) : 0;
        var grandTotal = subtotal - couponDisc;
        var gst = Math.round(grandTotal * 12 / 112);

        // Free shipping progress (₹999 threshold)
        var threshold = 999;
        var shipMsgEl = document.getElementById('shipping-msg');
        var shipBarEl = document.getElementById('shipping-progress-bar');
        document.getElementById('shipping-threshold-label').textContent = '₹' + subtotal.toLocaleString('en-IN') + ' / ₹999';
        if (subtotal >= threshold) {
          shipMsgEl.className = 'text-rating-green flex items-center gap-1.5';
          shipMsgEl.innerHTML = '<span class="material-symbols-outlined text-[16px]">local_shipping</span><span>You have unlocked free shipping!</span>';
          shipBarEl.style.width = '100%';
          document.getElementById('sum-shipping').textContent = 'Free';
        } else {
          var diff = threshold - subtotal;
          shipMsgEl.className = 'text-navy flex items-center gap-1.5';
          shipMsgEl.innerHTML = '<span class="material-symbols-outlined text-[16px]">local_shipping</span><span>Add ₹' + diff.toLocaleString('en-IN') + ' more to unlock free shipping</span>';
          shipBarEl.style.width = Math.min(100, Math.round((subtotal / threshold) * 100)) + '%';
          document.getElementById('sum-shipping').textContent = 'Calculated at checkout';
        }

        document.getElementById('sum-items').textContent = totalQty;
        document.getElementById('sum-mrp').textContent = '₹' + mrpTotal.toLocaleString('en-IN');
        document.getElementById('sum-prod-disc').textContent = '-₹' + prodDisc.toLocaleString('en-IN');
        document.getElementById('sum-subtotal').textContent = '₹' + subtotal.toLocaleString('en-IN');
        document.getElementById('sum-coupon-row').classList.toggle('hidden', couponDisc === 0);
        document.getElementById('sum-coupon-disc').textContent = '-₹' + couponDisc.toLocaleString('en-IN');
        document.getElementById('sum-gst').textContent = '₹' + gst.toLocaleString('en-IN');
        document.getElementById('sum-grand-total').textContent = '₹' + grandTotal.toLocaleString('en-IN');
        document.getElementById('sum-savings').textContent = 'You save ₹' + (prodDisc + couponDisc).toLocaleString('en-IN') + ' on this order';

        // Saved for later
        var savedSec = document.getElementById('saved-for-later-section');
        savedSec.classList.toggle('hidden', savedItems.length === 0);
        document.getElementById('saved-count').textContent = savedItems.length;
        document.getElementById('saved-items-list').innerHTML = savedItems.map(function (s) {
          return '<div class="flex items-center justify-between gap-4 border border-outline-variant rounded-lg p-3">' +
            '<div class="flex items-center gap-3">' +
              '<img src="' + s.img + '" alt="' + s.name + '" class="w-14 h-14 rounded object-cover">' +
              '<div><p class="font-title text-sm font-bold text-navy">' + s.name + '</p><p class="text-xs font-bold text-navy tabular-nums">₹' + s.price.toLocaleString('en-IN') + '</p></div>' +
            '</div>' +
            '<div class="flex items-center gap-2">' +
              '<button type="button" data-sact="move" data-id="' + s.id + '" class="saved-act min-h-[36px] px-3 rounded-lg bg-gold text-on-gold text-xs font-bold">Move to Cart</button>' +
              '<button type="button" data-sact="del" data-id="' + s.id + '" class="saved-act min-h-[36px] px-3 rounded-lg border border-outline-variant text-error text-xs font-semibold">Remove</button>' +
            '</div>' +
          '</div>';
        }).join('');
      }

      document.getElementById('cart-items-list').addEventListener('click', function (e) {
        var btn = e.target.closest('.cart-act');
        if (!btn) return;
        var id = Number(btn.dataset.id);
        var act = btn.dataset.act;
        var idx = cartItems.findIndex(function (x) { return x.id === id; });
        if (idx === -1) return;
        var item = cartItems[idx];

        if (act === 'dec' && item.qty > 1) { item.qty--; }
        else if (act === 'inc') {
          if (item.qty < item.stock) { item.qty++; item.errorMsg = ''; }
          else { item.errorMsg = 'Maximum available stock (' + item.stock + ') reached.'; }
        } else if (act === 'edit') {
          editingId = id;
          document.getElementById('edit-variant-modal').classList.remove('hidden');
        } else if (act === 'save') {
          savedItems.push({ id: item.id, name: item.name, price: item.price, mrp: item.mrp, img: item.img });
          cartItems.splice(idx, 1);
        } else if (act === 'remove' || act === 'wish') {
          lastRemoved = item;
          cartItems.splice(idx, 1);
          document.getElementById('undo-toast-text').textContent = (act === 'wish' ? 'Moved "' : 'Removed "') + item.name + (act === 'wish' ? '" to wishlist.' : '" from cart.');
          document.getElementById('undo-toast').classList.remove('hidden');
        }
        renderAll();
      });

      document.getElementById('undo-remove-btn').addEventListener('click', function () {
        if (lastRemoved) {
          cartItems.push(lastRemoved);
          lastRemoved = null;
          document.getElementById('undo-toast').classList.add('hidden');
          renderAll();
        }
      });

      document.getElementById('saved-items-list').addEventListener('click', function (e) {
        var btn = e.target.closest('.saved-act');
        if (!btn) return;
        var id = Number(btn.dataset.id);
        var idx = savedItems.findIndex(function (x) { return x.id === id; });
        if (idx === -1) return;
        if (btn.dataset.sact === 'move') {
          var s = savedItems[idx];
          cartItems.push({ id: s.id, name: s.name, service: 'Merchant Navy', rank: 'Standard', colour: 'Gold on Navy', size: 'Standard', backing: 'Pin', unit: '1 Piece', mrp: s.mrp, price: s.price, qty: 1, stock: 10, img: s.img, errorMsg: '' });
        }
        savedItems.splice(idx, 1);
        renderAll();
      });

      // Edit Variant Modal
      document.getElementById('close-edit-modal').addEventListener('click', function () { document.getElementById('edit-variant-modal').classList.add('hidden'); });
      document.getElementById('save-edit-variant').addEventListener('click', function () {
        var item = cartItems.find(function (x) { return x.id === editingId; });
        if (item) {
          item.size = document.getElementById('edit-size-select').value;
          item.backing = document.getElementById('edit-backing-select').value;
        }
        document.getElementById('edit-variant-modal').classList.add('hidden');
        renderAll();
      });

      // Coupon
      var offersModal = document.getElementById('offers-modal');
      document.getElementById('open-offers-btn').addEventListener('click', function () { offersModal.classList.remove('hidden'); });
      document.getElementById('close-offers-modal').addEventListener('click', function () { offersModal.classList.add('hidden'); });
      document.querySelectorAll('.apply-offer-btn').forEach(function (b) {
        b.addEventListener('click', function () {
          document.getElementById('coupon-input').value = b.dataset.code;
          offersModal.classList.add('hidden');
          document.getElementById('coupon-form').dispatchEvent(new Event('submit'));
        });
      });

      document.getElementById('coupon-form').addEventListener('submit', function (e) {
        e.preventDefault();
        var code = document.getElementById('coupon-input').value.trim().toUpperCase();
        var fb = document.getElementById('coupon-feedback');
        fb.classList.remove('hidden', 'text-error', 'text-rating-green');
        if (code === 'UNIFORM10') {
          appliedCoupon = code;
          document.getElementById('applied-coupon-code').textContent = code;
          document.getElementById('applied-coupon-chip').classList.remove('hidden');
          document.getElementById('applied-coupon-chip').classList.add('flex');
          fb.classList.add('text-rating-green');
          fb.textContent = 'Coupon UNIFORM10 applied (10% off).';
        } else {
          fb.classList.add('text-error');
          fb.textContent = 'Invalid, expired, or ineligible coupon code.';
        }
        renderAll();
      });

      document.getElementById('remove-coupon-btn').addEventListener('click', function () {
        appliedCoupon = null;
        document.getElementById('applied-coupon-chip').classList.add('hidden');
        document.getElementById('coupon-feedback').classList.add('hidden');
        renderAll();
      });

      // Copy cart list
      document.getElementById('copy-cart-list-btn').addEventListener('click', function () {
        var text = cartItems.map(function (i) { return i.name + ' (' + i.size + ') x ' + i.qty; }).join('\n');
        if (navigator.clipboard && navigator.clipboard.writeText) { navigator.clipboard.writeText(text).catch(function () {}); }
        this.querySelector('span:last-child').textContent = 'Copied!';
      });

      // Complete Your Uniform Suggestions (Never auto-added)
      var suggs = [
        { title: 'Merchant Navy Officer Peak Cap', price: 1499, mrp: 1899, rating: '4.9', img: 'https://lh3.googleusercontent.com/aida/ALJJyrAaMy28-7IVNhfgn5jgXrUpeNYX2zog7PNvKt6Rl_QY-m5M3Of1afEVOGAto6QqG6f7aX4wy2xua8o346ICLf-W94xNsfnij2FOiYYVVFvlHjC65ak6JqAzXN7h6h9hqckN9lVXotE3ZMz4qFhxnn4huP04fMzOGw2p4ctCtMV-dotR7cD8sggHRHl8-oWZ68ckqXuqxNZ_JqJF_rlJihL6Wun4OfcgCsU-rF_PuLz9c5k89bN_Bz56ap32YD0JJQ' },
        { title: 'Gold Bullion Cap & Chest Badge', price: 449, mrp: 599, rating: '4.8', img: 'https://lh3.googleusercontent.com/aida/ALJJyrDFfyyPPSQpuzouwLg23ZdTO37Hyz4VPYu9ei0CbBtHtB09LAw_JxIQD0bnHZcmLPCFoTesU-N-Bf_yKaYvF6uWM39A7MFfzH2h-nsUCB0QQl9WxwdFxEMlolXaWV8UxGJVQK3jAZtezpCvCXPZqvqegNbuRQ71PZPgZRvPuBzQHX2wW1jnajSZShsXlNvcu3MGMexQ6y2GVatmhZPNQJsw-xAl1db15MF-lXhEKICUKl9XgHs' },
        { title: 'Black Leather Oxford Shoes', price: 1899, mrp: 2299, rating: '4.7', img: 'https://lh3.googleusercontent.com/aida/ALJJyrAz-O-UCmhiihkUrRzmLYB7gtYFpVb_SN2DUnE-tr6-rlJMoDtvKBdpfxNwL-DJ2cAWfumPRJ7UCrAR8kOVMvf8WXltORUclKWALeyElRoosQpE8Ocs1JR5uj0cRyNjat_z22FAzDU0C7Iiz2tudueXs-xdDvCZJFhcqsjWnSRvUPLMb43Bglt48jNTsj28F_-LcukkBZVLRs1G80_Svn6VGVu92Fyv-5lODpWu0l3-0JhBsdrSUHG4nHk' },
        { title: 'White Naval Parade Deck Shoes', price: 1599, mrp: 1999, rating: '4.8', img: 'https://lh3.googleusercontent.com/aida/ALJJyrATUDeqvMI0ouHUiMUFLKGYDEmFmtSuNL1BObWz-2hL96llo4suHr_-i1weR7BezXu73nqilU6gfFmmxpIHNH8OWpliCjwsofcs2snAtp-TiVRnqUjMlEs_VBRS_Weu99Iq2uQsJvzhXVawAantwBSRRCN6AqSX_aaFRuFexV3IpOCpYYGIbE-DLYH2MagWapmnJwg9noA-OyiP4IQfkhBihxSLdNzxHpW6qxkZdq7HJVgp9Czzj2xQkKRO' }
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
            '<span class="inline-flex items-center self-start px-1.5 py-0.5 rounded bg-rating-green text-on-rating-green text-[11px] font-bold tabular-nums">' + p.rating + ' ★</span>' +
          '</div>' +
        '</a>';
      }
      document.getElementById('suggestions-grid').innerHTML = suggs.map(renderCard).join('');
      renderAll();
    })();
  </script>


</body></html>