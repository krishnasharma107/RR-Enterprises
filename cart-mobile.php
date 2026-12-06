<?php $pageTitle = 'Shopping Cart — RR Enterprises'; ?>
<?php include __DIR__ . '/includes/storefront/head-shared-3.php'; ?>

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
          <a href="cart.php" aria-current="page" aria-label="Shopping Cart" class="relative inline-flex items-center justify-center w-10 h-10 rounded-full text-navy hover:bg-surface">
            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">shopping_cart</span>
            <span id="m-header-badge" class="absolute top-1 right-1 min-w-4 h-4 px-1 rounded-full bg-gold text-on-gold font-label text-[10px] font-bold flex items-center justify-center tabular-nums">2</span>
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
            <li><a href="cart.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg bg-navy text-on-navy font-title text-[14px] font-semibold">Shopping Cart</a></li>
            <li><a href="contact.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Contact Support</a></li>
          </ul>
        </div>
        <div class="border-t border-outline-variant pt-3">
          <p class="font-label text-[12px] text-on-surface-variant">Premium Quality Accessories • Pan India Delivery</p>
        </div>
      </nav>
    </div>

    <main id="m-cart-app" data-cart-endpoint="api/cart.php" class="flex-1 flex flex-col gap-3.5">

      <!-- 1. Breadcrumb + Heading -->
      <section class="bg-surface-card border-b border-outline-variant px-3 py-3 flex flex-col gap-2">
        <nav aria-label="Breadcrumb" class="flex items-center gap-1 text-[11px] text-on-surface-variant">
          <a href="index.php" class="hover:text-navy">Home</a>
          <span class="material-symbols-outlined text-[13px]" aria-hidden="true">chevron_right</span>
          <span class="text-navy font-semibold" aria-current="page">Shopping Cart</span>
        </nav>
        <div class="flex items-center justify-between gap-2">
          <div>
            <h1 class="font-headline text-[18px] font-bold text-navy leading-tight">Your Shopping Cart</h1>
            <span id="m-cart-count-label" class="text-xs text-on-surface-variant font-medium">2 items</span>
          </div>
          <a href="categories.php" class="text-xs font-semibold text-navy underline shrink-0">Continue Shopping</a>
        </div>
      </section>

      <!-- 2. Compact 3-Step Progress -->
      <section aria-label="Checkout progress" class="px-3">
        <ol class="flex items-center justify-between gap-1 bg-surface-card border border-outline-variant rounded-xl p-2 text-[11px] font-semibold">
          <li class="flex-1 text-center py-1.5 px-2 rounded-lg bg-gold text-on-gold font-bold">1. Cart</li>
          <span class="material-symbols-outlined text-[14px] text-on-surface-variant" aria-hidden="true">chevron_right</span>
          <li class="flex-1 text-center py-1.5 px-2 rounded-lg text-on-surface-variant">2. Checkout</li>
          <span class="material-symbols-outlined text-[14px] text-on-surface-variant" aria-hidden="true">chevron_right</span>
          <li class="flex-1 text-center py-1.5 px-2 rounded-lg text-on-surface-variant">3. Confirm</li>
        </ol>
      </section>

      <!-- Undo Toast -->
      <div id="m-undo-toast" class="hidden px-3">
        <div class="bg-navy text-on-navy rounded-xl px-3.5 py-2.5 flex items-center justify-between gap-2 text-xs">
          <span id="m-undo-text">Item removed.</span>
          <button id="m-undo-btn" type="button" class="px-3 py-1.5 rounded-lg bg-gold text-on-gold font-bold">Undo</button>
        </div>
      </div>

      <!-- 11. Empty Cart State -->
      <section id="m-empty-cart" class="hidden px-3">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-6 text-center flex flex-col items-center gap-3 shadow-sm">
          <div class="w-16 h-16 rounded-full bg-surface flex items-center justify-center text-navy">
            <span class="material-symbols-outlined text-[32px]" aria-hidden="true">shopping_bag</span>
          </div>
          <h2 class="font-headline text-lg font-bold text-navy">Your Cart is Empty</h2>
          <p class="text-xs text-on-surface-variant">Explore our collection of premium uniform accessories.</p>
          <div class="grid grid-cols-2 gap-2 w-full pt-1">
            <a href="shop.php" class="min-h-[44px] px-3 py-2.5 rounded-lg bg-gold text-on-gold font-title text-xs font-bold inline-flex items-center justify-center">Continue Shopping</a>
            <a href="categories.php" class="min-h-[44px] px-3 py-2.5 rounded-lg bg-navy text-on-navy font-title text-xs font-bold inline-flex items-center justify-center">Browse Categories</a>
          </div>
        </div>
      </section>

      <!-- Active Cart Flow (Single Column Order) -->
      <div id="m-cart-active" class="flex flex-col gap-3.5">

        <!-- 3. Free Shipping Progress Bar -->
        <section class="px-3">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-1.5 shadow-sm">
            <div class="flex items-center justify-between text-xs font-semibold">
              <span id="m-ship-msg" class="text-rating-green flex items-center gap-1">
                <span class="material-symbols-outlined text-[15px]" aria-hidden="true">local_shipping</span>
                <span>You have unlocked free shipping!</span>
              </span>
              <span id="m-ship-nums" class="text-[11px] text-on-surface-variant tabular-nums">₹1,928 / ₹999</span>
            </div>
            <div class="w-full h-1.5 rounded-full bg-surface overflow-hidden">
              <div id="m-ship-bar" class="h-full bg-rating-green w-full"></div>
            </div>
          </div>
        </section>

        <!-- 4 & 5. Cart Item Cards -->
        <section aria-label="Cart Items" class="px-3 flex flex-col gap-3">
          <div id="m-cart-items" class="flex flex-col gap-3"></div>
        </section>

        <!-- 7. Coupon Box -->
        <section class="px-3">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex flex-col gap-2.5 shadow-sm">
            <div class="flex items-center justify-between">
              <h2 class="font-headline text-sm font-bold text-navy">Apply Coupon</h2>
              <button id="m-open-offers" type="button" class="text-xs font-semibold text-navy underline">View Available Offers</button>
            </div>
            <form id="m-coupon-form" class="flex gap-2">
              <input id="m-coupon-input" type="text" placeholder="Enter coupon code" aria-label="Coupon code" class="flex-1 min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy uppercase">
              <button type="submit" class="min-h-[48px] px-4 rounded-lg bg-navy text-on-navy font-title text-xs font-bold shrink-0">Apply</button>
            </form>
            <div id="m-applied-chip" class="hidden items-center justify-between bg-gold-soft border border-gold rounded-lg px-3 py-2 text-xs">
              <span class="font-bold text-navy">Applied: <span id="m-applied-code"></span></span>
              <button id="m-remove-coupon" type="button" class="text-error font-semibold">Remove</button>
            </div>
            <p id="m-coupon-fb" class="hidden text-xs font-semibold"></p>
          </div>
        </section>

        <!-- 8. Order Summary -->
        <section id="m-order-summary" aria-label="Order Summary" class="px-3">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3 shadow-sm">
            <h2 class="font-headline text-base font-bold text-navy border-b border-outline-variant pb-2">Order Summary</h2>
            <dl class="flex flex-col gap-2 text-xs">
              <div class="flex justify-between"><dt class="text-on-surface-variant">Total Items</dt><dd id="m-sum-items" class="font-semibold text-navy tabular-nums">2</dd></div>
              <div class="flex justify-between"><dt class="text-on-surface-variant">MRP Total</dt><dd id="m-sum-mrp" class="font-semibold text-navy tabular-nums">₹2,448</dd></div>
              <div class="flex justify-between"><dt class="text-on-surface-variant">Product Discount</dt><dd id="m-sum-pdisc" class="font-semibold text-rating-green tabular-nums">-₹520</dd></div>
              <div class="flex justify-between"><dt class="text-on-surface-variant">Subtotal</dt><dd id="m-sum-sub" class="font-semibold text-navy tabular-nums">₹1,928</dd></div>
              <div id="m-sum-crow" class="hidden flex justify-between"><dt class="text-on-surface-variant">Coupon Discount</dt><dd id="m-sum-cdisc" class="font-semibold text-rating-green tabular-nums">-₹0</dd></div>
              <div class="flex justify-between"><dt class="text-on-surface-variant">Shipping</dt><dd id="m-sum-ship" class="font-semibold text-rating-green">Free</dd></div>
              <div class="flex justify-between"><dt class="text-on-surface-variant">Included GST (12%)</dt><dd id="m-sum-gst" class="text-on-surface-variant tabular-nums">₹207</dd></div>
            </dl>
            <div class="border-t border-b border-outline-variant py-2.5 flex items-baseline justify-between">
              <div>
                <span class="font-headline text-sm font-bold text-navy block">Grand Total</span>
                <span id="m-sum-save" class="text-[11px] font-semibold text-rating-green tabular-nums">You save ₹520</span>
              </div>
              <span id="m-sum-grand" class="font-headline text-xl font-bold text-navy tabular-nums">₹1,928</span>
            </div>
            <a href="checkout.php" class="w-full min-h-[48px] px-4 py-3 rounded-lg bg-gold text-on-gold font-title text-sm font-bold inline-flex items-center justify-center gap-1.5">
              <span>Proceed to Checkout</span>
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
            </a>
            <p class="text-[11px] text-center text-on-surface-variant">COD availability depends on PIN code.</p>
            <div class="text-center border-t border-outline-variant pt-2.5">
              <a href="https://wa.me/919999999999?text=Hello%20RR%20Enterprises%2C%20cart%20help." target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-xs font-semibold text-whatsapp">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chat</span>
                <span>Need help? WhatsApp us</span>
              </a>
            </div>
          </div>
        </section>

        <!-- 6. Saved for Later -->
        <section id="m-saved-section" aria-label="Saved for Later" class="px-3">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex flex-col gap-2.5 shadow-sm">
            <h2 class="font-headline text-sm font-bold text-navy">Saved for Later (<span id="m-saved-count">1</span>)</h2>
            <div id="m-saved-list" class="flex flex-col gap-2"></div>
          </div>
        </section>

        <!-- 10. Share Cart -->
        <section class="px-3">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex items-center justify-between gap-2 shadow-sm">
            <span class="font-title text-xs font-bold text-navy">Share Cart</span>
            <div class="flex items-center gap-2">
              <a href="https://wa.me/?text=My%20RR%20Enterprises%20Cart" target="_blank" rel="noopener noreferrer" class="min-h-[40px] px-3 py-1.5 rounded-lg bg-whatsapp text-on-whatsapp text-xs font-semibold inline-flex items-center">WhatsApp</a>
              <button id="m-copy-cart" type="button" class="min-h-[40px] px-3 py-1.5 rounded-lg border border-outline-variant text-navy text-xs font-semibold">Copy List</button>
            </div>
          </div>
        </section>
      </div>

      <!-- 9. Complete Your Uniform (COMPACT 3-COLUMN CARDS, never auto-added) -->
      <section aria-label="Complete Your Uniform" class="px-3 flex flex-col gap-2.5">
        <h2 class="font-headline text-[16px] font-bold text-navy">Complete Your Uniform</h2>
        <div id="m-suggestions-grid" class="grid grid-cols-3 gap-2 items-stretch"></div>
      </section>
    </main>

    <!-- Navy-Gold Mobile Footer -->
    <?php include __DIR__ . '/includes/storefront/footer-mobile-2.php'; ?>


    <!-- Fixed Sticky Checkout Bar (Replaces 5-tab bottom nav) -->
    <div id="sticky-checkout-bar" style="padding-bottom: env(safe-area-inset-bottom, 0px);" class="fixed bottom-0 inset-x-0 z-40 bg-surface-card border-t border-outline-variant shadow-lg px-3 py-2.5">
      <div class="flex items-center justify-between gap-3">
        <div class="flex flex-col">
          <span id="m-sticky-total" class="font-headline text-base font-bold text-navy tabular-nums leading-tight">₹1,928</span>
          <a href="#m-order-summary" class="text-[11px] font-semibold text-navy underline leading-tight">View Price Details</a>
        </div>
        <a href="checkout.php" class="flex-1 min-h-[44px] px-4 py-2.5 rounded-lg bg-gold text-on-gold font-title text-xs font-bold inline-flex items-center justify-center gap-1.5">
          <span>Proceed to Checkout</span>
          <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
        </a>
      </div>
    </div>
  </div>

  <!-- Mobile Edit Variant Bottom Sheet -->
  <div id="m-edit-sheet" class="hidden fixed inset-0 z-50 flex items-end bg-navy/60" role="dialog" aria-modal="true" aria-label="Edit Variant">
    <div class="bg-surface-card w-full rounded-t-2xl p-5 flex flex-col gap-3">
      <div class="flex items-center justify-between border-b border-outline-variant pb-2">
        <h2 class="font-headline text-base font-bold text-navy">Edit Variant</h2>
        <button id="m-close-edit" type="button" aria-label="Close" class="w-10 h-10 rounded-full hover:bg-surface flex items-center justify-center text-navy">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
        </button>
      </div>
      <select id="m-edit-size" aria-label="Size" class="min-h-[48px] rounded-lg border border-outline-variant text-sm text-navy">
        <option>Standard (12.5 x 5 cm)</option>
        <option>Long (13.5 x 5.5 cm)</option>
      </select>
      <select id="m-edit-backing" aria-label="Backing Type" class="min-h-[48px] rounded-lg border border-outline-variant text-sm text-navy">
        <option>Slip-on Sleeve</option>
        <option>Velcro Fastener</option>
      </select>
      <button id="m-save-edit" type="button" class="min-h-[44px] rounded-lg bg-gold text-on-gold font-bold text-sm">Save Changes</button>
    </div>
  </div>

  <!-- Mobile Offers Modal -->
  <div id="m-offers-modal" class="hidden fixed inset-0 z-50 flex items-end bg-navy/60" role="dialog" aria-modal="true" aria-label="Available Offers">
    <div class="bg-surface-card w-full rounded-t-2xl p-5 flex flex-col gap-3">
      <div class="flex items-center justify-between border-b border-outline-variant pb-2">
        <h2 class="font-headline text-base font-bold text-navy">Available Offers</h2>
        <button id="m-close-offers" type="button" aria-label="Close" class="w-10 h-10 rounded-full hover:bg-surface flex items-center justify-center text-navy">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
        </button>
      </div>
      <div class="border border-outline-variant rounded-xl p-3 flex items-center justify-between gap-2">
        <div>
          <span class="font-mono text-xs font-bold text-navy bg-gold-soft px-2 py-0.5 rounded">UNIFORM10</span>
          <p class="text-xs text-on-surface-variant mt-1">10% off on orders above ₹1,500</p>
        </div>
        <button type="button" id="m-apply-offer-10" class="min-h-[40px] px-3 rounded-lg bg-navy text-on-navy text-xs font-bold">Apply</button>
      </div>
    </div>
  </div>

  <script data-stitch-original-script="abaf0e03c908c48b===../../images/cat_epaulettes.jpg|||de7b9bd5bc2c8827===../../images/cat_belts.jpg|||e1a8b8e0871a70fa===../../images/cat_badges.jpg|||41d8da9edb4e21df===../../images/cat_merchant_navy_cap.jpg|||e1a8b8e0871a70fa===../../images/cat_badges.jpg|||dbb103b828e50392===../../images/cat_shoes_black.jpg">
    (function () {
      var cartItems = [
        { id: 1, name: 'Merchant Navy Captain Epaulettes', service: 'Merchant Navy', variant: 'Captain • Gold on Navy • Standard • Slip-on', unit: '1 Pair', mrp: 1599, price: 1279, qty: 1, stock: 14, img: 'https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV', errorMsg: '' },
        { id: 2, name: 'Brass Anchor Parade Belt', service: 'Indian Navy', variant: 'Black & Brass • 34–38 in', unit: '1 Piece', mrp: 849, price: 649, qty: 1, stock: 8, img: 'https://lh3.googleusercontent.com/aida/ALJJyrDsluQrgRiFFJOLi5f2doui5h7CbyKm7yqQ643853dWYYiXide0BnpouieFDxCcKmft-DTcHZAiPTUOVaJmw_8oOKkAt3bDXgJfYwN1L4zTMVPaZRiHgm3Ejyd722I4IOvkgBWZPb273CxPhx5WNudNMEFz5lNPVqvMRwVklql5kxPNb4sV-5BthWmAuRM9uxveEbysfN3N5c_COqW5t-gUMShk4ihQirKUBASYeTfk1Cv_', errorMsg: 'Price updated from ₹699 to ₹649' }
      ];
      var savedItems = [
        { id: 3, name: 'Gold Bullion Cap Badge', price: 449, mrp: 599, img: 'https://lh3.googleusercontent.com/aida/ALJJyrDFfyyPPSQpuzouwLg23ZdTO37Hyz4VPYu9ei0CbBtHtB09LAw_JxIQD0bnHZcmLPCFoTesU-N-Bf_yKaYvF6uWM39A7MFfzH2h-nsUCB0QQl9WxwdFxEMlolXaWV8UxGJVQK3jAZtezpCvCXPZqvqegNbuRQ71PZPgZRvPuBzQHX2wW1jnajSZShsXlNvcu3MGMexQ6y2GVatmhZPNQJsw-xAl1db15MF-lXhEKICUKl9XgHs' }
      ];
      var coupon = null;
      var removedItem = null;
      var stickyBar = document.getElementById('sticky-checkout-bar');

      function setStickyHidden(h) { stickyBar.classList.toggle('hidden', h || cartItems.length === 0); }

      // Drawer
      var drawer = document.getElementById('mobile-drawer');
      document.getElementById('mobile-menu-open').addEventListener('click', function () { drawer.classList.remove('hidden'); setStickyHidden(true); });
      document.getElementById('mobile-menu-close').addEventListener('click', function () { drawer.classList.add('hidden'); setStickyHidden(false); });
      document.getElementById('mobile-drawer-backdrop').addEventListener('click', function () { drawer.classList.add('hidden'); setStickyHidden(false); });

      function renderMobileCart() {
        var totalQty = cartItems.reduce(function (s, i) { return s + i.qty; }, 0);
        document.getElementById('m-header-badge').textContent = totalQty;
        document.getElementById('m-cart-count-label').textContent = totalQty + (totalQty === 1 ? ' item' : ' items');

        var isEmpty = cartItems.length === 0;
        document.getElementById('m-empty-cart').classList.toggle('hidden', !isEmpty);
        document.getElementById('m-cart-active').classList.toggle('hidden', isEmpty);
        setStickyHidden(isEmpty);

        document.getElementById('m-cart-items').innerHTML = cartItems.map(function (item) {
          return '<article class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-2.5 shadow-sm">' +
            '<div class="flex gap-3">' +
              '<a href="product.php" class="w-20 h-20 rounded-lg overflow-hidden bg-surface shrink-0 border border-outline-variant"><img src="' + item.img + '" alt="' + item.name + '" class="w-full h-full object-cover"></a>' +
              '<div class="flex-1 min-w-0 flex flex-col gap-1">' +
                '<a href="product.php" class="font-title text-[13px] font-bold text-navy leading-snug">' + item.name + '</a>' +
                '<p class="text-[11px] text-on-surface-variant leading-snug">' + item.variant + ' • ' + item.unit + '</p>' +
                '<div class="flex items-baseline gap-2">' +
                  '<span class="font-headline text-sm font-bold text-navy tabular-nums">₹' + (item.price * item.qty).toLocaleString('en-IN') + '</span>' +
                  '<span class="text-[11px] text-on-surface-variant line-through tabular-nums">₹' + (item.mrp * item.qty).toLocaleString('en-IN') + '</span>' +
                '</div>' +
                (item.errorMsg ? '<p class="text-[11px] font-semibold text-error">' + item.errorMsg + '</p>' : '') +
              '</div>' +
            '</div>' +
            '<div class="flex items-center justify-between gap-2 border-t border-outline-variant pt-2">' +
              '<div class="inline-flex items-center border border-outline-variant rounded-lg">' +
                '<button type="button" data-mact="dec" data-id="' + item.id + '" aria-label="Decrease" class="m-act w-10 h-10 flex items-center justify-center text-navy"><span class="material-symbols-outlined text-[16px]">remove</span></button>' +
                '<span class="w-8 text-center text-xs font-bold text-navy tabular-nums">' + item.qty + '</span>' +
                '<button type="button" data-mact="inc" data-id="' + item.id + '" aria-label="Increase" class="m-act w-10 h-10 flex items-center justify-center text-navy"><span class="material-symbols-outlined text-[16px]">add</span></button>' +
              '</div>' +
              '<div class="flex items-center gap-2.5 text-[11px] font-semibold">' +
                '<button type="button" data-mact="edit" data-id="' + item.id + '" class="m-act text-navy underline">Edit</button>' +
                '<button type="button" data-mact="save" data-id="' + item.id + '" class="m-act text-navy underline">Save</button>' +
                '<button type="button" data-mact="remove" data-id="' + item.id + '" class="m-act text-error">Remove</button>' +
              '</div>' +
            '</div>' +
          '</article>';
        }).join('');

        var mrpTotal = cartItems.reduce(function (s, i) { return s + i.mrp * i.qty; }, 0);
        var subtotal = cartItems.reduce(function (s, i) { return s + i.price * i.qty; }, 0);
        var pdisc = mrpTotal - subtotal;
        var cdisc = (coupon && subtotal >= 1500) ? Math.round(subtotal * 0.1) : 0;
        var grand = subtotal - cdisc;
        var gst = Math.round(grand * 12 / 112);

        document.getElementById('m-ship-nums').textContent = '₹' + subtotal.toLocaleString('en-IN') + ' / ₹999';
        if (subtotal >= 999) {
          document.getElementById('m-ship-msg').innerHTML = '<span class="material-symbols-outlined text-[15px]">local_shipping</span><span>You have unlocked free shipping!</span>';
          document.getElementById('m-ship-bar').style.width = '100%';
          document.getElementById('m-sum-ship').textContent = 'Free';
        } else {
          document.getElementById('m-ship-msg').innerHTML = '<span class="material-symbols-outlined text-[15px]">local_shipping</span><span>Add ₹' + (999 - subtotal) + ' more for free shipping</span>';
          document.getElementById('m-ship-bar').style.width = Math.round((subtotal / 999) * 100) + '%';
          document.getElementById('m-sum-ship').textContent = 'Calculated at checkout';
        }

        document.getElementById('m-sum-items').textContent = totalQty;
        document.getElementById('m-sum-mrp').textContent = '₹' + mrpTotal.toLocaleString('en-IN');
        document.getElementById('m-sum-pdisc').textContent = '-₹' + pdisc.toLocaleString('en-IN');
        document.getElementById('m-sum-sub').textContent = '₹' + subtotal.toLocaleString('en-IN');
        document.getElementById('m-sum-crow').classList.toggle('hidden', cdisc === 0);
        document.getElementById('m-sum-cdisc').textContent = '-₹' + cdisc.toLocaleString('en-IN');
        document.getElementById('m-sum-gst').textContent = '₹' + gst.toLocaleString('en-IN');
        document.getElementById('m-sum-grand').textContent = '₹' + grand.toLocaleString('en-IN');
        document.getElementById('m-sticky-total').textContent = '₹' + grand.toLocaleString('en-IN');
        document.getElementById('m-sum-save').textContent = 'You save ₹' + (pdisc + cdisc).toLocaleString('en-IN');

        document.getElementById('m-saved-section').classList.toggle('hidden', savedItems.length === 0);
        document.getElementById('m-saved-count').textContent = savedItems.length;
        document.getElementById('m-saved-list').innerHTML = savedItems.map(function (s) {
          return '<div class="flex items-center justify-between gap-2 border border-outline-variant rounded-lg p-2">' +
            '<div class="flex items-center gap-2"><img src="' + s.img + '" alt="' + s.name + '" class="w-11 h-11 rounded object-cover"><div><p class="text-xs font-bold text-navy">' + s.name + '</p><p class="text-xs font-bold text-navy tabular-nums">₹' + s.price + '</p></div></div>' +
            '<div class="flex gap-1.5"><button type="button" data-msact="move" data-id="' + s.id + '" class="ms-act px-2.5 py-1.5 rounded bg-gold text-on-gold text-[11px] font-bold">Move</button><button type="button" data-msact="del" data-id="' + s.id + '" class="ms-act px-2 py-1.5 text-error text-[11px] font-semibold">Remove</button></div>' +
          '</div>';
        }).join('');
      }

      document.getElementById('m-cart-items').addEventListener('click', function (e) {
        var btn = e.target.closest('.m-act');
        if (!btn) return;
        var id = Number(btn.dataset.id);
        var act = btn.dataset.mact;
        var idx = cartItems.findIndex(function (x) { return x.id === id; });
        if (idx === -1) return;
        if (act === 'dec' && cartItems[idx].qty > 1) cartItems[idx].qty--;
        else if (act === 'inc' && cartItems[idx].qty < cartItems[idx].stock) cartItems[idx].qty++;
        else if (act === 'edit') { document.getElementById('m-edit-sheet').classList.remove('hidden'); setStickyHidden(true); }
        else if (act === 'save') { savedItems.push({ id: cartItems[idx].id, name: cartItems[idx].name, price: cartItems[idx].price, mrp: cartItems[idx].mrp, img: cartItems[idx].img }); cartItems.splice(idx, 1); }
        else if (act === 'remove') { removedItem = cartItems[idx]; cartItems.splice(idx, 1); document.getElementById('m-undo-toast').classList.remove('hidden'); }
        renderMobileCart();
      });

      document.getElementById('m-undo-btn').addEventListener('click', function () {
        if (removedItem) { cartItems.push(removedItem); removedItem = null; document.getElementById('m-undo-toast').classList.add('hidden'); renderMobileCart(); }
      });

      document.getElementById('m-close-edit').addEventListener('click', function () { document.getElementById('m-edit-sheet').classList.add('hidden'); setStickyHidden(false); });
      document.getElementById('m-save-edit').addEventListener('click', function () { document.getElementById('m-edit-sheet').classList.add('hidden'); setStickyHidden(false); });

      document.getElementById('m-open-offers').addEventListener('click', function () { document.getElementById('m-offers-modal').classList.remove('hidden'); setStickyHidden(true); });
      document.getElementById('m-close-offers').addEventListener('click', function () { document.getElementById('m-offers-modal').classList.add('hidden'); setStickyHidden(false); });
      document.getElementById('m-apply-offer-10').addEventListener('click', function () {
        document.getElementById('m-coupon-input').value = 'UNIFORM10';
        document.getElementById('m-offers-modal').classList.add('hidden');
        setStickyHidden(false);
        document.getElementById('m-coupon-form').dispatchEvent(new Event('submit'));
      });

      document.getElementById('m-coupon-form').addEventListener('submit', function (e) {
        e.preventDefault();
        var code = document.getElementById('m-coupon-input').value.trim().toUpperCase();
        var fb = document.getElementById('m-coupon-fb');
        fb.classList.remove('hidden', 'text-error', 'text-rating-green');
        if (code === 'UNIFORM10') {
          coupon = code;
          document.getElementById('m-applied-code').textContent = code;
          document.getElementById('m-applied-chip').classList.remove('hidden');
          document.getElementById('m-applied-chip').classList.add('flex');
          fb.classList.add('text-rating-green');
          fb.textContent = 'Coupon UNIFORM10 applied.';
        } else {
          fb.classList.add('text-error');
          fb.textContent = 'Invalid or ineligible coupon code.';
        }
        renderMobileCart();
      });
      document.getElementById('m-remove-coupon').addEventListener('click', function () {
        coupon = null;
        document.getElementById('m-applied-chip').classList.add('hidden');
        document.getElementById('m-coupon-fb').classList.add('hidden');
        renderMobileCart();
      });

      // Compact 3-Column Suggestions
      var mSuggs = [
        { title: 'Merchant Navy Officer Cap', price: 1499, mrp: 1899, rating: '4.9', img: 'https://lh3.googleusercontent.com/aida/ALJJyrAaMy28-7IVNhfgn5jgXrUpeNYX2zog7PNvKt6Rl_QY-m5M3Of1afEVOGAto6QqG6f7aX4wy2xua8o346ICLf-W94xNsfnij2FOiYYVVFvlHjC65ak6JqAzXN7h6h9hqckN9lVXotE3ZMz4qFhxnn4huP04fMzOGw2p4ctCtMV-dotR7cD8sggHRHl8-oWZ68ckqXuqxNZ_JqJF_rlJihL6Wun4OfcgCsU-rF_PuLz9c5k89bN_Bz56ap32YD0JJQ' },
        { title: 'Gold Bullion Cap Badge', price: 449, mrp: 599, rating: '4.8', img: 'https://lh3.googleusercontent.com/aida/ALJJyrDFfyyPPSQpuzouwLg23ZdTO37Hyz4VPYu9ei0CbBtHtB09LAw_JxIQD0bnHZcmLPCFoTesU-N-Bf_yKaYvF6uWM39A7MFfzH2h-nsUCB0QQl9WxwdFxEMlolXaWV8UxGJVQK3jAZtezpCvCXPZqvqegNbuRQ71PZPgZRvPuBzQHX2wW1jnajSZShsXlNvcu3MGMexQ6y2GVatmhZPNQJsw-xAl1db15MF-lXhEKICUKl9XgHs' },
        { title: 'Black Leather Oxford Shoes', price: 1899, mrp: 2299, rating: '4.7', img: 'https://lh3.googleusercontent.com/aida/ALJJyrAz-O-UCmhiihkUrRzmLYB7gtYFpVb_SN2DUnE-tr6-rlJMoDtvKBdpfxNwL-DJ2cAWfumPRJ7UCrAR8kOVMvf8WXltORUclKWALeyElRoosQpE8Ocs1JR5uj0cRyNjat_z22FAzDU0C7Iiz2tudueXs-xdDvCZJFhcqsjWnSRvUPLMb43Bglt48jNTsj28F_-LcukkBZVLRs1G80_Svn6VGVu92Fyv-5lODpWu0l3-0JhBsdrSUHG4nHk' }
      ];
      document.getElementById('m-suggestions-grid').innerHTML = mSuggs.map(function (p) {
        var disc = Math.round(((p.mrp - p.price) / p.mrp) * 100);
        return '<a href="product.php" class="bg-surface-card border border-outline-variant rounded-lg p-1.5 flex flex-col justify-between gap-1.5 h-full">' +
          '<div class="relative aspect-square rounded overflow-hidden bg-surface">' +
            '<img src="' + p.img + '" alt="' + p.title + '" class="w-full h-full object-cover">' +
            '<span class="absolute top-1 left-1 px-1 py-0.5 rounded bg-rating-green text-on-rating-green text-[9px] font-bold tabular-nums">' + disc + '%</span>' +
            '<span class="absolute top-1 right-1 w-5 h-5 rounded-full bg-surface-card/90 flex items-center justify-center text-navy"><span class="material-symbols-outlined text-[12px]">favorite_border</span></span>' +
          '</div>' +
          '<div class="flex flex-col gap-0.5">' +
            '<h3 class="font-title text-[12px] leading-tight font-semibold text-navy line-clamp-2">' + p.title + '</h3>' +
            '<div class="flex items-baseline gap-1 flex-wrap"><span class="text-[13px] font-bold text-navy tabular-nums">₹' + p.price.toLocaleString('en-IN') + '</span><span class="text-[10px] text-on-surface-variant line-through tabular-nums">₹' + p.mrp.toLocaleString('en-IN') + '</span></div>' +
            '<span class="inline-flex items-center self-start px-1 py-0.5 rounded bg-rating-green text-on-rating-green text-[9px] font-bold tabular-nums">' + p.rating + '★</span>' +
          '</div>' +
        '</a>';
      }).join('');

      renderMobileCart();
    })();
  </script>


</body></html>