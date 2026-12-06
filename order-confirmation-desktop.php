<?php $pageTitle = 'Order Confirmation — RR Enterprises'; ?>
<?php include __DIR__ . '/includes/storefront/head-shared-6.php'; ?>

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

    <!-- Sticky Desktop Header + Mega-Menu -->
    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm">
      <div class="max-w-7xl mx-auto px-6 py-3 flex items-center justify-between gap-6">
        <a href="index.php" aria-label="RR Enterprises Home" class="flex items-center shrink-0">
          <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-12 w-auto object-contain rounded">
        </a>

        <form action="shop.php" method="GET" role="search" class="relative flex-1 max-w-xl">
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
            <span class="min-w-5 h-5 px-1 rounded-full bg-gold text-on-gold font-label text-[11px] font-bold flex items-center justify-center tabular-nums">0</span>
          </a>
        </div>
      </div>

      <nav aria-label="Category Mega-Menu" class="bg-surface border-t border-outline-variant">
        <div class="max-w-7xl mx-auto px-6 flex items-center justify-between gap-2 relative">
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

    <main id="order-confirm-app" data-order-endpoint="api/order_success.php" class="flex-1 flex flex-col gap-6 py-8 pb-16">

      <!-- 1. Progress Indicator + State Switcher for Preview -->
      <section class="max-w-7xl mx-auto w-full px-6 flex flex-wrap items-center justify-between gap-4">
        <ol aria-label="Checkout progress" class="flex items-center gap-2 text-xs font-semibold">
          <li class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-surface-card border border-rating-green text-rating-green">
            <span class="material-symbols-outlined text-[15px]" aria-hidden="true">check_circle</span>
            <span>1. Shopping Cart</span>
          </li>
          <span class="material-symbols-outlined text-[16px] text-on-surface-variant" aria-hidden="true">chevron_right</span>
          <li class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-surface-card border border-rating-green text-rating-green">
            <span class="material-symbols-outlined text-[15px]" aria-hidden="true">check_circle</span>
            <span>2. Checkout</span>
          </li>
          <span class="material-symbols-outlined text-[16px] text-on-surface-variant" aria-hidden="true">chevron_right</span>
          <li id="step-3-badge" class="inline-flex items-center gap-1 px-3.5 py-1.5 rounded-full bg-rating-green text-on-rating-green font-bold">
            <span class="material-symbols-outlined text-[15px]" aria-hidden="true">check_circle</span>
            <span>3. Order Confirmation</span>
          </li>
        </ol>

        <div class="flex items-center gap-1.5 text-xs" role="group" aria-label="Order state preview">
          <span class="text-on-surface-variant font-medium mr-1">State:</span>
          <button type="button" data-state="success" class="state-btn px-3 py-1.5 rounded-lg bg-navy text-on-navy font-semibold">Online Paid</button>
          <button type="button" data-state="cod" class="state-btn px-3 py-1.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold">COD</button>
          <button type="button" data-state="pending" class="state-btn px-3 py-1.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold">Pending</button>
          <button type="button" data-state="failed" class="state-btn px-3 py-1.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold">Failed</button>
        </div>
      </section>

      <!-- Alternate State: Payment Pending -->
      <section id="state-pending-section" class="hidden max-w-3xl mx-auto w-full px-6">
        <div class="bg-surface-card border border-amber rounded-2xl p-8 text-center flex flex-col items-center gap-4 shadow-sm">
          <div class="w-16 h-16 rounded-full bg-amber-soft text-amber flex items-center justify-center">
            <span class="material-symbols-outlined text-[36px]" aria-hidden="true">schedule</span>
          </div>
          <h1 class="font-headline text-2xl font-bold text-navy">Payment Verification in Progress</h1>
          <p class="text-sm text-on-surface-variant max-w-lg">We are verifying your payment. Please do not make another payment until the current payment status is confirmed.</p>
          <div class="px-4 py-2 rounded-lg bg-surface border border-outline-variant text-xs font-mono font-bold text-navy">Order Reference: RR-2026-004812</div>
          <div class="flex items-center gap-3 pt-2">
            <button type="button" id="check-status-btn" class="min-h-[44px] px-6 py-2.5 rounded-lg bg-gold text-on-gold font-title text-sm font-bold">Check Payment Status</button>
            <a href="contact.php" class="min-h-[44px] px-6 py-2.5 rounded-lg border border-navy text-navy font-title text-sm font-bold inline-flex items-center">Contact Support</a>
          </div>
        </div>
      </section>

      <!-- Alternate State: Payment Failed or Cancelled -->
      <section id="state-failed-section" class="hidden max-w-3xl mx-auto w-full px-6">
        <div class="bg-surface-card border border-error rounded-2xl p-8 text-center flex flex-col items-center gap-4 shadow-sm">
          <div class="w-16 h-16 rounded-full bg-surface border border-error/30 text-error flex items-center justify-center">
            <span class="material-symbols-outlined text-[36px]" aria-hidden="true">cancel</span>
          </div>
          <h1 class="font-headline text-2xl font-bold text-navy">Payment Unsuccessful</h1>
          <p class="text-sm text-on-surface-variant max-w-lg">Your payment could not be completed or was cancelled. No amount has been captured for this attempt.</p>
          <div class="px-4 py-2 rounded-lg bg-surface border border-outline-variant text-xs font-mono font-bold text-navy">Order Reference: RR-2026-004812</div>
          <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
            <a href="checkout.php" class="min-h-[44px] px-6 py-2.5 rounded-lg bg-gold text-on-gold font-title text-sm font-bold inline-flex items-center">Retry Payment</a>
            <a href="checkout.php" class="min-h-[44px] px-6 py-2.5 rounded-lg border border-navy text-navy font-title text-sm font-bold inline-flex items-center">Return to Checkout</a>
            <a href="contact.php" class="min-h-[44px] px-5 py-2.5 rounded-lg border border-outline-variant text-navy font-title text-sm font-semibold inline-flex items-center">Contact Support</a>
          </div>
        </div>
      </section>

      <!-- Success State Container -->
      <div id="state-success-container" class="flex flex-col gap-8">

        <!-- 2. Centered Success Block -->
        <section class="max-w-7xl mx-auto w-full px-6">
          <div class="bg-surface-card border border-outline-variant rounded-2xl p-8 text-center flex flex-col items-center gap-3 shadow-sm">
            <div class="w-16 h-16 rounded-full bg-rating-green text-on-rating-green flex items-center justify-center shadow-sm motion-safe:animate-bounce motion-reduce:animate-none">
              <span class="material-symbols-outlined text-[36px]" aria-hidden="true">check</span>
            </div>
            <h1 class="font-headline text-2xl font-bold text-navy">Order Placed Successfully!</h1>
            <p class="text-sm text-on-surface-variant">Thank you for shopping with RR Enterprises, <strong class="text-navy">Rajesh</strong>.</p>
            <div class="flex flex-wrap items-center justify-center gap-3 pt-1">
              <div class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-surface border border-outline-variant">
                <span class="text-xs text-on-surface-variant">Order ID:</span>
                <span id="order-id-text" class="font-mono text-sm font-bold text-navy">RR-2026-004812</span>
                <button id="copy-order-id" type="button" class="text-xs font-bold text-navy hover:text-gold-dark underline ml-1">Copy Order ID</button>
              </div>
              <span class="text-xs text-on-surface-variant">Placed on 05 Dec 2026, 11:37 PM</span>
            </div>
          </div>
        </section>

        <!-- Two-Column Main Details -->
        <div class="max-w-7xl mx-auto w-full px-6 grid grid-cols-12 gap-8 items-start">

          <!-- Left Column (7 cols): Tracking Timeline, Ordered Items, Delivery Address -->
          <div class="col-span-7 flex flex-col gap-6">

            <!-- 4. Tracking Timeline -->
            <section class="bg-surface-card border border-outline-variant rounded-xl p-6 flex flex-col gap-5 shadow-sm">
              <div class="flex items-center justify-between gap-4">
                <div>
                  <h2 class="font-headline text-lg font-bold text-navy">Order Tracking</h2>
                  <p class="text-xs text-on-surface-variant">Live status updates from dispatch</p>
                </div>
                <a href="orders.php?id=RR-2026-004812" class="min-h-[44px] px-5 py-2.5 rounded-lg bg-gold hover:bg-gold/90 text-on-gold font-title text-xs font-bold inline-flex items-center gap-1.5">
                  <span class="material-symbols-outlined text-[16px]" aria-hidden="true">local_shipping</span>
                  <span>Track Your Order</span>
                </a>
              </div>

              <ol class="grid grid-cols-6 gap-2 text-center text-[11px]">
                <li class="flex flex-col items-center gap-1.5">
                  <span class="w-8 h-8 rounded-full bg-rating-green text-on-rating-green flex items-center justify-center"><span class="material-symbols-outlined text-[16px]">check</span></span>
                  <span class="font-bold text-navy">Order Placed</span>
                  <span class="text-[10px] text-on-surface-variant">05 Dec, 11:37 PM</span>
                </li>
                <li class="flex flex-col items-center gap-1.5">
                  <span class="w-8 h-8 rounded-full bg-gold text-on-gold flex items-center justify-center font-bold">2</span>
                  <span class="font-bold text-navy">Processing</span>
                  <span class="text-[10px] text-gold-dark font-semibold">Current</span>
                </li>
                <li class="flex flex-col items-center gap-1.5">
                  <span class="w-8 h-8 rounded-full bg-surface border border-outline-variant text-on-surface-variant flex items-center justify-center">3</span>
                  <span class="text-on-surface-variant font-medium">Packed</span>
                </li>
                <li class="flex flex-col items-center gap-1.5">
                  <span class="w-8 h-8 rounded-full bg-surface border border-outline-variant text-on-surface-variant flex items-center justify-center">4</span>
                  <span class="text-on-surface-variant font-medium">Shipped</span>
                </li>
                <li class="flex flex-col items-center gap-1.5">
                  <span class="w-8 h-8 rounded-full bg-surface border border-outline-variant text-on-surface-variant flex items-center justify-center">5</span>
                  <span class="text-on-surface-variant font-medium">Out for Delivery</span>
                </li>
                <li class="flex flex-col items-center gap-1.5">
                  <span class="w-8 h-8 rounded-full bg-surface border border-outline-variant text-on-surface-variant flex items-center justify-center">6</span>
                  <span class="text-on-surface-variant font-medium">Delivered</span>
                </li>
              </ol>
            </section>

            <!-- 5. Ordered Items (Order Snapshot Prices) -->
            <section class="bg-surface-card border border-outline-variant rounded-xl p-6 flex flex-col gap-4 shadow-sm">
              <h2 class="font-headline text-lg font-bold text-navy border-b border-outline-variant pb-3">Ordered Items (2)</h2>
              <div class="flex flex-col gap-4 divide-y divide-outline-variant">
                <div class="flex items-center justify-between gap-4 pt-1">
                  <div class="flex items-center gap-4">
                    <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Merchant Navy Captain Epaulettes" class="w-16 h-16 rounded-lg object-cover border border-outline-variant shrink-0">
                    <div>
                      <p class="font-title text-sm font-bold text-navy">Merchant Navy Captain Epaulettes</p>
                      <p class="text-xs text-on-surface-variant">Merchant Navy • Captain (4 Stripes) • Gold on Navy • Standard • Slip-on</p>
                      <p class="text-xs text-on-surface-variant mt-0.5">Qty: 1 (1 Pair) × ₹1,279</p>
                    </div>
                  </div>
                  <span class="font-headline text-base font-bold text-navy tabular-nums">₹1,279</span>
                </div>
                <div class="flex items-center justify-between gap-4 pt-4">
                  <div class="flex items-center gap-4">
                    <img src="https://lh3.googleusercontent.com/aida/ALJJyrDsluQrgRiFFJOLi5f2doui5h7CbyKm7yqQ643853dWYYiXide0BnpouieFDxCcKmft-DTcHZAiPTUOVaJmw_8oOKkAt3bDXgJfYwN1L4zTMVPaZRiHgm3Ejyd722I4IOvkgBWZPb273CxPhx5WNudNMEFz5lNPVqvMRwVklql5kxPNb4sV-5BthWmAuRM9uxveEbysfN3N5c_COqW5t-gUMShk4ihQirKUBASYeTfk1Cv_" alt="Brass Anchor Parade Belt" class="w-16 h-16 rounded-lg object-cover border border-outline-variant shrink-0">
                    <div>
                      <p class="font-title text-sm font-bold text-navy">Brass Anchor Parade Belt</p>
                      <p class="text-xs text-on-surface-variant">Indian Navy • All Ranks • Black &amp; Brass • 34–38 in • Hook Buckle</p>
                      <p class="text-xs text-on-surface-variant mt-0.5">Qty: 1 (1 Piece) × ₹649</p>
                    </div>
                  </div>
                  <span class="font-headline text-base font-bold text-navy tabular-nums">₹649</span>
                </div>
              </div>
            </section>

            <!-- 6. Delivery Address Card -->
            <section class="bg-surface-card border border-outline-variant rounded-xl p-6 flex flex-col gap-2 shadow-sm">
              <h2 class="font-headline text-lg font-bold text-navy">Delivery Address</h2>
              <p class="font-title text-sm font-bold text-navy">Capt. Rajesh Nair</p>
              <p class="text-xs text-on-surface-variant leading-relaxed">Flat 402, Harbour View Residency, Willingdon Island, Kochi, Kerala — 682003</p>
              <p class="text-xs text-navy font-semibold">Mobile: +91 98••••3210</p>
              <p class="text-xs text-on-surface-variant pt-1">Delivery Method: <strong class="text-navy">Standard Delivery</strong> • Estimated delivery shown once dispatched</p>
            </section>
          </div>

          <!-- Right Column (5 cols): Status Card, Payment Summary, Invoice Actions, Email Card, Support -->
          <div class="col-span-5 flex flex-col gap-5">

            <!-- 3. Order & Payment Status Card -->
            <section class="bg-surface-card border border-outline-variant rounded-xl p-5 flex flex-col gap-3 shadow-sm">
              <h2 class="font-headline text-base font-bold text-navy border-b border-outline-variant pb-2">Order &amp; Payment Status</h2>
              <dl class="flex flex-col gap-2 text-xs">
                <div class="flex justify-between"><dt class="text-on-surface-variant">Order Status</dt><dd class="font-bold text-navy">Confirmed</dd></div>
                <div class="flex justify-between"><dt class="text-on-surface-variant">Payment Method</dt><dd id="oc-pay-method" class="font-semibold text-navy">Online (Razorpay)</dd></div>
                <div class="flex justify-between"><dt class="text-on-surface-variant">Payment Status</dt><dd id="oc-pay-status" class="font-bold text-rating-green">Payment Successful</dd></div>
                <div class="flex justify-between"><dt id="oc-amt-label" class="text-on-surface-variant">Amount Paid</dt><dd id="oc-amt-val" class="font-bold text-navy tabular-nums">₹1,928</dd></div>
              </dl>
            </section>

            <!-- 7. Payment & Price Summary -->
            <section class="bg-surface-card border border-outline-variant rounded-xl p-5 flex flex-col gap-3 shadow-sm">
              <h2 class="font-headline text-base font-bold text-navy border-b border-outline-variant pb-2">Payment &amp; Price Summary</h2>
              <dl class="flex flex-col gap-2 text-xs">
                <div class="flex justify-between"><dt class="text-on-surface-variant">Subtotal</dt><dd class="font-semibold text-navy tabular-nums">₹1,928</dd></div>
                <div class="flex justify-between"><dt class="text-on-surface-variant">Product Discount</dt><dd class="font-semibold text-rating-green tabular-nums">-₹520</dd></div>
                <div class="flex justify-between"><dt class="text-on-surface-variant">Shipping</dt><dd class="font-semibold text-rating-green">Free</dd></div>
                <div id="oc-cod-fee-row" class="hidden flex justify-between"><dt class="text-on-surface-variant">COD Charge</dt><dd class="font-semibold text-navy tabular-nums">₹49</dd></div>
                <div class="flex justify-between"><dt class="text-on-surface-variant">GST Breakup (CGST 6% + SGST 6%)</dt><dd class="text-on-surface-variant tabular-nums">₹207</dd></div>
                <div class="border-t border-outline-variant pt-2 flex justify-between text-sm font-bold text-navy">
                  <dt>Final Total</dt><dd id="oc-final-total" class="tabular-nums">₹1,928</dd>
                </div>
                <div class="flex justify-between"><dt class="text-on-surface-variant">Amount Paid</dt><dd id="oc-paid-val" class="font-semibold text-rating-green tabular-nums">₹1,928</dd></div>
                <div class="flex justify-between"><dt class="text-on-surface-variant">Outstanding Amount</dt><dd id="oc-due-val" class="font-semibold text-navy tabular-nums">₹0</dd></div>
                <div class="flex justify-between"><dt class="text-on-surface-variant">Payment Reference</dt><dd id="oc-pay-ref" class="font-mono text-navy">pay_••••9812</dd></div>
              </dl>
            </section>

            <!-- 8 & 9. Invoice Actions & Confirmation Email Card -->
            <section class="bg-surface-card border border-outline-variant rounded-xl p-5 flex flex-col gap-3 shadow-sm">
              <h2 class="font-headline text-base font-bold text-navy">Invoice &amp; Confirmation Email</h2>
              <button type="button" class="w-full min-h-[44px] px-4 py-2.5 rounded-lg border border-navy text-navy hover:bg-surface font-title text-xs font-bold inline-flex items-center justify-center gap-2">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">download</span>
                <span>Download GST Tax Invoice (PDF)</span>
              </button>
              <div class="flex items-center justify-between text-xs bg-surface rounded-lg p-3 border border-outline-variant">
                <div>
                  <p class="font-semibold text-navy">Email: ra••••@example.in</p>
                  <p class="text-[11px] text-rating-green font-semibold">Status: Sent</p>
                </div>
                <button id="resend-email-btn" type="button" class="min-h-[36px] px-3 rounded-lg bg-navy text-on-navy text-xs font-semibold">Resend</button>
              </div>
              <a href="orders.php" class="text-xs font-semibold text-navy underline text-center">View My Orders</a>
            </section>

            <!-- 12. Need Help With Your Order? -->
            <section class="bg-surface-card border border-outline-variant rounded-xl p-5 flex flex-col gap-3 shadow-sm">
              <h2 class="font-headline text-sm font-bold text-navy">Need Help With Your Order?</h2>
              <div class="grid grid-cols-2 gap-2">
                <a href="https://wa.me/919999999999?text=Hello%20RR%20Enterprises%2C%20Order%20RR-2026-004812" target="_blank" rel="noopener noreferrer" class="min-h-[44px] px-3 py-2 rounded-lg bg-whatsapp text-on-whatsapp text-xs font-semibold inline-flex items-center justify-center gap-1.5">
                  <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chat</span>
                  <span>WhatsApp</span>
                </a>
                <a href="mailto:support@rrenterprises.in" class="min-h-[44px] px-3 py-2 rounded-lg border border-outline-variant text-navy text-xs font-semibold inline-flex items-center justify-center gap-1.5">
                  <span class="material-symbols-outlined text-[16px]" aria-hidden="true">mail</span>
                  <span>Email Support</span>
                </a>
              </div>
              <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-on-surface-variant pt-1">
                <a href="contact.php" class="hover:text-navy underline">Contact Support</a>
                <a href="shipping-policy.php" class="hover:text-navy underline">Shipping Policy</a>
                <a href="return-policy.php" class="hover:text-navy underline">Return &amp; Refund</a>
              </div>
            </section>
          </div>
        </div>

        <!-- 11. Guest Account Box + Continue Shopping -->
        <section class="max-w-7xl mx-auto w-full px-6 flex flex-col gap-4">
          <div class="bg-navy text-on-navy rounded-2xl p-6 flex flex-wrap items-center justify-between gap-4 border border-gold/30">
            <div>
              <h2 class="font-headline text-lg font-bold text-on-navy">Manage Your Orders Easily</h2>
              <p class="text-xs text-on-navy/85 mt-0.5">Create an account using Email OTP to track shipments and download GST invoices anytime.</p>
            </div>
            <div class="flex items-center gap-3">
              <a href="account.php?action=register" class="min-h-[44px] px-5 py-2.5 rounded-lg bg-gold text-on-gold font-title text-xs font-bold inline-flex items-center">Create Account (Email OTP)</a>
              <a href="categories.php" class="min-h-[44px] px-5 py-2.5 rounded-lg bg-surface-card text-navy font-title text-xs font-bold inline-flex items-center">Continue Shopping</a>
            </div>
          </div>
        </section>
      </div>
    </main>

    <!-- Dark Navy Footer -->
    <?php include __DIR__ . '/includes/storefront/footer-desktop-4.php'; ?>

  </div>

  <script>
    (function () {
      document.getElementById('copy-order-id').addEventListener('click', function () {
        var txt = document.getElementById('order-id-text').textContent;
        if (navigator.clipboard && navigator.clipboard.writeText) { navigator.clipboard.writeText(txt).catch(function () {}); }
        this.textContent = 'Copied!';
      });

      document.querySelectorAll('.state-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
          document.querySelectorAll('.state-btn').forEach(function (b) {
            b.className = 'state-btn px-3 py-1.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold';
          });
          btn.className = 'state-btn px-3 py-1.5 rounded-lg bg-navy text-on-navy font-semibold';

          var s = btn.dataset.state;
          document.getElementById('state-success-container').classList.toggle('hidden', s !== 'success' && s !== 'cod');
          document.getElementById('state-pending-section').classList.toggle('hidden', s !== 'pending');
          document.getElementById('state-failed-section').classList.toggle('hidden', s !== 'failed');

          var step3 = document.getElementById('step-3-badge');
          if (s === 'pending' || s === 'failed') {
            step3.className = 'inline-flex items-center gap-1 px-3.5 py-1.5 rounded-full bg-surface-card border border-outline-variant text-navy font-bold';
          } else {
            step3.className = 'inline-flex items-center gap-1 px-3.5 py-1.5 rounded-full bg-rating-green text-on-rating-green font-bold';
          }

          if (s === 'cod') {
            document.getElementById('oc-pay-method').textContent = 'Cash on Delivery (COD)';
            document.getElementById('oc-pay-status').textContent = 'Payment Due on Delivery';
            document.getElementById('oc-pay-status').className = 'font-bold text-amber';
            document.getElementById('oc-amt-label').textContent = 'Amount Payable on Delivery';
            document.getElementById('oc-amt-val').textContent = '₹1,977';
            document.getElementById('oc-cod-fee-row').classList.remove('hidden');
            document.getElementById('oc-final-total').textContent = '₹1,977';
            document.getElementById('oc-paid-val').textContent = '₹0';
            document.getElementById('oc-due-val').textContent = '₹1,977';
            document.getElementById('oc-pay-ref').textContent = 'COD-DUE';
          } else if (s === 'success') {
            document.getElementById('oc-pay-method').textContent = 'Online (Razorpay)';
            document.getElementById('oc-pay-status').textContent = 'Payment Successful';
            document.getElementById('oc-pay-status').className = 'font-bold text-rating-green';
            document.getElementById('oc-amt-label').textContent = 'Amount Paid';
            document.getElementById('oc-amt-val').textContent = '₹1,928';
            document.getElementById('oc-cod-fee-row').classList.add('hidden');
            document.getElementById('oc-final-total').textContent = '₹1,928';
            document.getElementById('oc-paid-val').textContent = '₹1,928';
            document.getElementById('oc-due-val').textContent = '₹0';
            document.getElementById('oc-pay-ref').textContent = 'pay_••••9812';
          }
        });
      });
    })();
  </script>


</body></html>