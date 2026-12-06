<?php $pageTitle = 'Track Your Order — RR Enterprises'; ?>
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
          <a href="track_order.php" aria-current="page" class="text-gold font-semibold">Track Order</a>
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

    <main id="track-app" data-track-endpoint="api/track_order.php" class="flex-1 flex flex-col gap-6 pb-16">

      <!-- 1. Breadcrumb & Heading + State Preview Switcher -->
      <section class="bg-surface-card border-b border-outline-variant py-5 px-6">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-4">
          <div class="flex flex-col gap-1">
            <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs text-on-surface-variant">
              <a href="index.php" class="hover:text-navy">Home</a>
              <span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span>
              <span class="text-navy font-semibold" aria-current="page">Track Order</span>
            </nav>
            <h1 class="font-headline text-2xl font-bold text-navy">Track Your Order</h1>
            <p class="text-xs text-on-surface-variant">Stay updated on your order from confirmation to delivery.</p>
          </div>

          <div class="flex flex-wrap items-center gap-1.5 text-xs" role="group" aria-label="Tracking state preview">
            <span class="text-on-surface-variant font-medium mr-1">View:</span>
            <button type="button" data-tstate="shipped" class="t-state-btn px-3 py-1.5 rounded-lg bg-navy text-on-navy font-semibold">Shipped</button>
            <button type="button" data-tstate="delayed" class="t-state-btn px-3 py-1.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold">Delayed</button>
            <button type="button" data-tstate="delivered" class="t-state-btn px-3 py-1.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold">Delivered</button>
            <button type="button" data-tstate="guest-otp" class="t-state-btn px-3 py-1.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold">Guest OTP</button>
            <button type="button" data-tstate="not-found" class="t-state-btn px-3 py-1.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold">Error / Alt</button>
          </div>
        </div>
      </section>

      <!-- 2 & 3. Lookup Card (Guests) / Recent Order Selector (Logged-in) -->
      <section class="max-w-7xl mx-auto w-full px-6">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-5 flex flex-wrap items-end justify-between gap-4 shadow-sm">
          <form id="lookup-form" class="flex-1 grid grid-cols-12 gap-3 items-end">
            <div class="col-span-4">
              <label for="lookup-order-id" class="text-xs font-bold text-navy block mb-1">Order ID</label>
              <input id="lookup-order-id" type="text" value="RR-2026-004812" placeholder="e.g. RR-2026-004812" class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3.5 text-sm text-navy font-mono">
            </div>
            <div class="col-span-5">
              <div class="flex items-center justify-between mb-1">
                <label for="lookup-email" class="text-xs font-bold text-navy">Registered Email</label>
                <button type="button" id="find-order-help" class="text-[11px] font-semibold text-navy underline">Find Your Order ID</button>
              </div>
              <input id="lookup-email" type="email" value="rajesh.nair@example.in" placeholder="Enter order email" class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3.5 text-sm text-navy">
            </div>
            <div class="col-span-3">
              <button type="submit" class="w-full min-h-[48px] px-5 rounded-lg bg-gold hover:bg-gold/90 text-on-gold font-title text-sm font-bold">Track Order</button>
            </div>
          </form>

          <!-- Logged-in Recent Order Selector -->
          <div class="border-l border-outline-variant pl-4 flex items-center gap-3 shrink-0">
            <div>
              <span class="text-[11px] text-on-surface-variant block">Signed in: Recent Orders</span>
              <select aria-label="Select recent order" class="min-h-[44px] rounded-lg border border-outline-variant text-xs font-semibold text-navy mt-0.5">
                <option>RR-2026-004812 • 05 Dec • Shipped</option>
                <option>RR-2026-004109 • 12 Nov • Delivered</option>
              </select>
            </div>
            <a href="orders.php" class="text-xs font-bold text-navy underline self-end pb-2.5">View My Orders</a>
          </div>
        </div>
      </section>

      <!-- 2b. Guest Email OTP Verification Panel (Hidden unless Guest OTP state selected) -->
      <section id="guest-otp-section" class="hidden max-w-2xl mx-auto w-full px-6">
        <div class="bg-surface-card border border-outline-variant rounded-2xl p-6 flex flex-col gap-4 shadow-sm">
          <div class="flex items-center justify-between">
            <h2 class="font-headline text-lg font-bold text-navy">Verify Your Email</h2>
            <span class="text-xs font-semibold text-on-surface-variant">Attempts remaining: 2 of 3</span>
          </div>
          <p class="text-xs text-on-surface-variant">If an order matches your details, a 6-digit verification code has been sent to <strong class="text-navy">ra••••@example.in</strong>.</p>
          <div class="flex items-center gap-2">
            <input type="text" maxlength="1" inputmode="numeric" aria-label="OTP 1" class="w-12 h-12 text-center rounded-lg border border-outline-variant font-bold text-navy">
            <input type="text" maxlength="1" inputmode="numeric" aria-label="OTP 2" class="w-12 h-12 text-center rounded-lg border border-outline-variant font-bold text-navy">
            <input type="text" maxlength="1" inputmode="numeric" aria-label="OTP 3" class="w-12 h-12 text-center rounded-lg border border-outline-variant font-bold text-navy">
            <input type="text" maxlength="1" inputmode="numeric" aria-label="OTP 4" class="w-12 h-12 text-center rounded-lg border border-outline-variant font-bold text-navy">
            <input type="text" maxlength="1" inputmode="numeric" aria-label="OTP 5" class="w-12 h-12 text-center rounded-lg border border-outline-variant font-bold text-navy">
            <input type="text" maxlength="1" inputmode="numeric" aria-label="OTP 6" class="w-12 h-12 text-center rounded-lg border border-outline-variant font-bold text-navy">
            <button type="button" id="verify-track-otp" class="ml-2 min-h-[48px] px-6 rounded-lg bg-gold text-on-gold font-bold text-xs">Verify</button>
          </div>
          <div class="flex items-center justify-between text-xs pt-1">
            <span class="text-on-surface-variant">Resend OTP in 30s</span>
            <button type="button" class="font-semibold text-navy underline">Change Email</button>
          </div>
        </div>
      </section>

      <!-- Alternate / Error States Card (Order Not Found, Payment Pending, Delivery Failed, Cancelled, Refund, Network Error) -->
      <section id="alt-state-section" class="hidden max-w-4xl mx-auto w-full px-6">
        <div class="bg-surface-card border border-error/40 rounded-2xl p-8 flex flex-col items-center text-center gap-3 shadow-sm">
          <div class="w-14 h-14 rounded-full bg-surface border border-error/30 text-error flex items-center justify-center">
            <span class="material-symbols-outlined text-[30px]" aria-hidden="true">search_off</span>
          </div>
          <h2 class="font-headline text-xl font-bold text-navy">Order Not Found or Verification Failed</h2>
          <p class="text-sm text-on-surface-variant max-w-md">We could not verify an order with the provided details. Please check your Order ID and email address, or contact support.</p>
          <div class="flex items-center gap-3 pt-2">
            <button type="button" id="retry-lookup-btn" class="min-h-[44px] px-5 py-2.5 rounded-lg bg-gold text-on-gold font-bold text-xs">Try Again</button>
            <a href="contact.php" class="min-h-[44px] px-5 py-2.5 rounded-lg border border-navy text-navy font-bold text-xs inline-flex items-center">Contact Support</a>
          </div>
        </div>
      </section>

      <!-- Active Order Tracking View -->
      <div id="active-track-view" class="max-w-7xl mx-auto w-full px-6 flex flex-col gap-6">

        <!-- 5. Delivery Status Banner Card + Refresh Status -->
        <section class="bg-surface-card border border-outline-variant rounded-xl p-6 flex flex-wrap items-center justify-between gap-4 shadow-sm">
          <div class="flex items-center gap-4">
            <div id="del-status-icon" class="w-14 h-14 rounded-xl bg-gold-soft text-navy flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-[30px]" aria-hidden="true">local_shipping</span>
            </div>
            <div>
              <h2 id="del-status-heading" class="font-headline text-xl font-bold text-navy">Your Order Is On Its Way</h2>
              <p id="del-status-sub" class="text-xs text-on-surface-variant mt-0.5">Latest update: Dispatched from Delhi Cantt Hub • Destination: Kochi, Kerala • Standard Delivery</p>
            </div>
          </div>
          <div class="flex items-center gap-3">
            <span id="last-refreshed-txt" class="text-xs text-on-surface-variant">Updated just now</span>
            <button id="refresh-status-btn" type="button" class="min-h-[44px] px-4 py-2 rounded-lg border border-navy text-navy hover:bg-surface font-title text-xs font-bold inline-flex items-center gap-1.5">
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">refresh</span>
              <span>Refresh Status</span>
            </button>
          </div>
        </section>

        <!-- Desktop 2-Column Split: Left 65% (8 cols) / Right 35% (4 cols) -->
        <div class="grid grid-cols-12 gap-8 items-start">

          <!-- Left Column (8 cols) -->
          <div class="col-span-8 flex flex-col gap-6">

            <!-- 6. Horizontal Tracking Timeline + Detailed History -->
            <section class="bg-surface-card border border-outline-variant rounded-xl p-6 flex flex-col gap-6 shadow-sm">
              <h2 class="font-headline text-lg font-bold text-navy">Shipment Progress</h2>
              <ol class="grid grid-cols-7 gap-2 text-center text-[11px]">
                <li class="flex flex-col items-center gap-1.5">
                  <span class="w-8 h-8 rounded-full bg-rating-green text-on-rating-green flex items-center justify-center"><span class="material-symbols-outlined text-[16px]">check</span></span>
                  <span class="font-bold text-navy">Placed</span>
                </li>
                <li class="flex flex-col items-center gap-1.5">
                  <span class="w-8 h-8 rounded-full bg-rating-green text-on-rating-green flex items-center justify-center"><span class="material-symbols-outlined text-[16px]">check</span></span>
                  <span class="font-bold text-navy">Confirmed</span>
                </li>
                <li class="flex flex-col items-center gap-1.5">
                  <span class="w-8 h-8 rounded-full bg-rating-green text-on-rating-green flex items-center justify-center"><span class="material-symbols-outlined text-[16px]">check</span></span>
                  <span class="font-bold text-navy">Processing</span>
                </li>
                <li class="flex flex-col items-center gap-1.5">
                  <span class="w-8 h-8 rounded-full bg-rating-green text-on-rating-green flex items-center justify-center"><span class="material-symbols-outlined text-[16px]">check</span></span>
                  <span class="font-bold text-navy">Packed</span>
                </li>
                <li class="flex flex-col items-center gap-1.5">
                  <span id="tl-shipped-dot" class="w-8 h-8 rounded-full bg-gold text-on-gold flex items-center justify-center font-bold">5</span>
                  <span class="font-bold text-navy">Shipped</span>
                </li>
                <li class="flex flex-col items-center gap-1.5">
                  <span class="w-8 h-8 rounded-full bg-surface border border-outline-variant text-on-surface-variant flex items-center justify-center">6</span>
                  <span class="text-on-surface-variant font-medium">Out for Delivery</span>
                </li>
                <li class="flex flex-col items-center gap-1.5">
                  <span id="tl-del-dot" class="w-8 h-8 rounded-full bg-surface border border-outline-variant text-on-surface-variant flex items-center justify-center">7</span>
                  <span class="text-on-surface-variant font-medium">Delivered</span>
                </li>
              </ol>

              <!-- Detailed History -->
              <div class="border-t border-outline-variant pt-4 flex flex-col gap-3 text-xs">
                <div class="flex items-start justify-between gap-4">
                  <div><p class="font-bold text-navy">Dispatched via Courier</p><p class="text-on-surface-variant">Handed over to courier partner at Delhi Cantt Dispatch Hub</p></div>
                  <span class="text-on-surface-variant shrink-0">06 Dec 2026, 09:15 AM</span>
                </div>
                <div class="flex items-start justify-between gap-4">
                  <div><p class="font-bold text-navy">Order Packed &amp; Quality Checked</p><p class="text-on-surface-variant">Uniform accessories packed with GST tax invoice</p></div>
                  <span class="text-on-surface-variant shrink-0">05 Dec 2026, 11:50 PM</span>
                </div>
                <div class="flex items-start justify-between gap-4">
                  <div><p class="font-bold text-navy">Order Placed &amp; Confirmed</p><p class="text-on-surface-variant">Payment verified</p></div>
                  <span class="text-on-surface-variant shrink-0">05 Dec 2026, 11:37 PM</span>
                </div>
              </div>
            </section>

            <!-- 7. Courier Card (Supports Multiple Shipments) -->
            <section class="bg-surface-card border border-outline-variant rounded-xl p-6 flex flex-col gap-4 shadow-sm">
              <div class="flex items-center justify-between">
                <h2 class="font-headline text-lg font-bold text-navy">Courier &amp; Shipment Details (Shipment 1 of 1)</h2>
                <span class="px-2.5 py-1 rounded-full bg-gold-soft text-navy text-xs font-bold">In Transit</span>
              </div>
              <div class="grid grid-cols-3 gap-4 bg-surface rounded-xl p-4 border border-outline-variant text-xs">
                <div>
                  <span class="text-on-surface-variant block">Courier Partner</span>
                  <span class="font-bold text-navy text-sm">Admin-Assigned Courier</span>
                </div>
                <div>
                  <span class="text-on-surface-variant block">AWB / Tracking Number</span>
                  <div class="flex items-center gap-2">
                    <span id="awb-num" class="font-mono font-bold text-navy text-sm">AWB-PENDING-ADMIN</span>
                    <button id="copy-awb-btn" type="button" class="text-navy font-bold underline">Copy</button>
                  </div>
                </div>
                <div class="flex items-center justify-end">
                  <a href="https://track.example-courier.in" target="_blank" rel="noopener noreferrer" class="min-h-[44px] px-4 py-2 rounded-lg bg-navy text-on-navy font-title text-xs font-bold inline-flex items-center gap-1.5">
                    <span>Track on Courier Website</span>
                    <span class="material-symbols-outlined text-[15px]" aria-hidden="true">open_in_new</span>
                  </a>
                </div>
              </div>
            </section>

            <!-- 8. Ordered Items -->
            <section class="bg-surface-card border border-outline-variant rounded-xl p-6 flex flex-col gap-4 shadow-sm">
              <h2 class="font-headline text-lg font-bold text-navy border-b border-outline-variant pb-3">Ordered Items (2)</h2>
              <div class="flex flex-col gap-4 divide-y divide-outline-variant">
                <div class="flex items-center justify-between gap-4 pt-1">
                  <div class="flex items-center gap-4">
                    <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Merchant Navy Captain Epaulettes" class="w-16 h-16 rounded-lg object-cover border border-outline-variant shrink-0">
                    <div>
                      <a href="product.php" class="font-title text-sm font-bold text-navy hover:text-gold-dark">Merchant Navy Captain Epaulettes</a>
                      <p class="text-xs text-on-surface-variant">Captain (4 Stripes) • Gold on Navy • Standard • Slip-on • Qty: 1 (1 Pair)</p>
                      <span class="inline-block mt-1 px-2 py-0.5 rounded bg-gold-soft text-navy text-[10px] font-bold">Shipped</span>
                    </div>
                  </div>
                  <div class="text-right">
                    <span class="font-headline text-base font-bold text-navy tabular-nums block">₹1,279</span>
                    <a href="product.php" class="text-xs font-semibold text-navy underline">View Product</a>
                  </div>
                </div>

                <div class="flex items-center justify-between gap-4 pt-4">
                  <div class="flex items-center gap-4">
                    <img src="https://lh3.googleusercontent.com/aida/ALJJyrDsluQrgRiFFJOLi5f2doui5h7CbyKm7yqQ643853dWYYiXide0BnpouieFDxCcKmft-DTcHZAiPTUOVaJmw_8oOKkAt3bDXgJfYwN1L4zTMVPaZRiHgm3Ejyd722I4IOvkgBWZPb273CxPhx5WNudNMEFz5lNPVqvMRwVklql5kxPNb4sV-5BthWmAuRM9uxveEbysfN3N5c_COqW5t-gUMShk4ihQirKUBASYeTfk1Cv_" alt="Brass Anchor Parade Belt" class="w-16 h-16 rounded-lg object-cover border border-outline-variant shrink-0">
                    <div>
                      <a href="product.php" class="font-title text-sm font-bold text-navy hover:text-gold-dark">Brass Anchor Parade Belt</a>
                      <p class="text-xs text-on-surface-variant">All Ranks • Black &amp; Brass • 34–38 in • Qty: 1 (1 Piece)</p>
                      <span class="inline-block mt-1 px-2 py-0.5 rounded bg-gold-soft text-navy text-[10px] font-bold">Shipped</span>
                    </div>
                  </div>
                  <div class="text-right">
                    <span class="font-headline text-base font-bold text-navy tabular-nums block">₹649</span>
                    <a href="product.php" class="text-xs font-semibold text-navy underline">View Product</a>
                  </div>
                </div>
              </div>
            </section>
          </div>

          <!-- Right Column (4 cols) -->
          <aside class="col-span-4 flex flex-col gap-5">

            <!-- 4. Order Overview Card -->
            <section class="bg-surface-card border border-outline-variant rounded-xl p-5 flex flex-col gap-3 shadow-sm">
              <div class="flex items-center justify-between border-b border-outline-variant pb-2">
                <h2 class="font-headline text-base font-bold text-navy">Order Overview</h2>
                <button id="copy-oid-btn" type="button" class="text-xs font-bold text-navy underline">Copy ID</button>
              </div>
              <dl class="flex flex-col gap-2 text-xs">
                <div class="flex justify-between"><dt class="text-on-surface-variant">Order ID</dt><dd class="font-mono font-bold text-navy">RR-2026-004812</dd></div>
                <div class="flex justify-between"><dt class="text-on-surface-variant">Order Date</dt><dd class="font-semibold text-navy">05 Dec 2026</dd></div>
                <div class="flex justify-between"><dt class="text-on-surface-variant">Status</dt><dd id="ov-status" class="font-bold text-gold-dark">Shipped</dd></div>
                <div class="flex justify-between"><dt class="text-on-surface-variant">Payment</dt><dd class="font-semibold text-rating-green">Online Paid (₹1,928)</dd></div>
              </dl>
            </section>

            <!-- 9. Delivery Address (Masked Mobile & Email) -->
            <section class="bg-surface-card border border-outline-variant rounded-xl p-5 flex flex-col gap-1.5 shadow-sm text-xs">
              <h2 class="font-headline text-base font-bold text-navy">Delivery Address</h2>
              <p class="font-bold text-navy">Capt. Rajesh Nair</p>
              <p class="text-on-surface-variant leading-relaxed">Flat 402, Harbour View Residency, Willingdon Island, Kochi, Kerala — 682003</p>
              <p class="text-navy font-semibold">Mobile: +91 98••••3210</p>
              <p class="text-on-surface-variant">Email: ra••••@example.in</p>
            </section>

            <!-- 10. Expandable Payment Summary -->
            <section class="bg-surface-card border border-outline-variant rounded-xl p-5 shadow-sm">
              <details>
                <summary class="font-headline text-base font-bold text-navy cursor-pointer list-none flex items-center justify-between">
                  <span>Payment Summary</span>
                  <span class="material-symbols-outlined text-[20px]" aria-hidden="true">expand_more</span>
                </summary>
                <dl class="mt-3 pt-3 border-t border-outline-variant flex flex-col gap-2 text-xs">
                  <div class="flex justify-between"><dt class="text-on-surface-variant">Subtotal</dt><dd class="font-semibold text-navy tabular-nums">₹1,928</dd></div>
                  <div class="flex justify-between"><dt class="text-on-surface-variant">Product Discount</dt><dd class="font-semibold text-rating-green tabular-nums">-₹520</dd></div>
                  <div class="flex justify-between"><dt class="text-on-surface-variant">Shipping</dt><dd class="font-semibold text-rating-green">Free</dd></div>
                  <div class="flex justify-between"><dt class="text-on-surface-variant">Included GST (12%)</dt><dd class="text-on-surface-variant tabular-nums">₹207</dd></div>
                  <div class="border-t border-outline-variant pt-2 flex justify-between font-bold text-navy text-sm"><dt>Total Paid</dt><dd class="tabular-nums">₹1,928</dd></div>
                </dl>
              </details>
            </section>

            <!-- 11, 12, 13, 14, 16. Documents, Cancel/Return & Share Tracking -->
            <section class="bg-surface-card border border-outline-variant rounded-xl p-5 flex flex-col gap-2.5 shadow-sm">
              <button type="button" class="w-full min-h-[44px] px-4 py-2 rounded-lg border border-navy text-navy font-title text-xs font-bold inline-flex items-center justify-center gap-1.5">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">download</span>
                <span>Download GST Tax Invoice (PDF)</span>
              </button>
              <button id="open-cancel-modal" type="button" class="w-full min-h-[44px] px-4 py-2 rounded-lg border border-error text-error font-title text-xs font-bold">Request Cancellation</button>
              <button id="open-return-modal" type="button" class="hidden w-full min-h-[44px] px-4 py-2 rounded-lg bg-gold text-on-gold font-title text-xs font-bold">Request Return / Refund</button>
              <button id="share-track-btn" type="button" class="w-full min-h-[44px] px-4 py-2 rounded-lg bg-surface border border-outline-variant text-navy font-title text-xs font-semibold inline-flex items-center justify-center gap-1.5">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">share</span>
                <span>Share Privacy-Safe Tracking Link</span>
              </button>
            </section>

            <!-- 17. Need Help With Your Order? -->
            <section class="bg-surface-card border border-outline-variant rounded-xl p-5 flex flex-col gap-3 shadow-sm">
              <h2 class="font-headline text-sm font-bold text-navy">Need Help With Your Order?</h2>
              <div class="flex flex-wrap gap-1.5 text-[11px]">
                <a href="contact.php?topic=where-is-order" class="px-2.5 py-1 rounded-full bg-surface border border-outline-variant text-navy font-medium">Where is my order</a>
                <a href="contact.php?topic=delay" class="px-2.5 py-1 rounded-full bg-surface border border-outline-variant text-navy font-medium">Delivery delay</a>
                <a href="contact.php?topic=payment" class="px-2.5 py-1 rounded-full bg-surface border border-outline-variant text-navy font-medium">Payment issue</a>
                <a href="contact.php?topic=return" class="px-2.5 py-1 rounded-full bg-surface border border-outline-variant text-navy font-medium">Return &amp; refund</a>
              </div>
              <div class="grid grid-cols-2 gap-2 pt-1">
                <a href="https://wa.me/919999999999?text=Hello%20RR%20Enterprises%2C%20tracking%20help%20RR-2026-004812" target="_blank" rel="noopener noreferrer" class="min-h-[44px] rounded-lg bg-whatsapp text-on-whatsapp text-xs font-semibold inline-flex items-center justify-center gap-1">
                  <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chat</span>
                  <span>WhatsApp</span>
                </a>
                <a href="contact.php" class="min-h-[44px] rounded-lg border border-outline-variant text-navy text-xs font-semibold inline-flex items-center justify-center">Raise Ticket</a>
              </div>
            </section>
          </aside>
        </div>
      </div>
    </main>

    <!-- Dark Navy Footer -->
    <?php include __DIR__ . '/includes/storefront/footer-desktop-4.php'; ?>

  </div>

  <!-- 12. Cancellation Modal -->
  <div id="cancel-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-navy/60" role="dialog" aria-modal="true" aria-label="Request Cancellation">
    <div class="bg-surface-card rounded-2xl max-w-md w-full p-6 flex flex-col gap-4 shadow-xl">
      <div class="flex items-center justify-between border-b border-outline-variant pb-2">
        <h2 class="font-headline text-lg font-bold text-navy">Request Cancellation</h2>
        <button id="close-cancel-modal" type="button" aria-label="Close" class="w-10 h-10 rounded-full hover:bg-surface flex items-center justify-center text-navy"><span class="material-symbols-outlined text-[20px]">close</span></button>
      </div>
      <form id="cancel-form" class="flex flex-col gap-3">
        <select aria-label="Cancellation reason" class="min-h-[48px] rounded-lg border border-outline-variant text-sm text-navy">
          <option>Ordered by mistake</option>
          <option>Incorrect product</option>
          <option>Delivery too long</option>
          <option>No longer required</option>
          <option>Other</option>
        </select>
        <textarea rows="3" placeholder="Optional comments..." class="rounded-lg border border-outline-variant p-3 text-sm text-navy"></textarea>
        <button type="submit" class="min-h-[44px] rounded-lg bg-error text-on-navy font-bold text-sm">Submit Cancellation Request</button>
      </form>
    </div>
  </div>

  <!-- 13. Return / Refund Modal -->
  <div id="return-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-navy/60" role="dialog" aria-modal="true" aria-label="Request Return or Refund">
    <div class="bg-surface-card rounded-2xl max-w-md w-full p-6 flex flex-col gap-4 shadow-xl">
      <div class="flex items-center justify-between border-b border-outline-variant pb-2">
        <h2 class="font-headline text-lg font-bold text-navy">Request Return or Refund</h2>
        <button id="close-return-modal" type="button" aria-label="Close" class="w-10 h-10 rounded-full hover:bg-surface flex items-center justify-center text-navy"><span class="material-symbols-outlined text-[20px]">close</span></button>
      </div>
      <form id="return-form" class="flex flex-col gap-3">
        <select aria-label="Select item" class="min-h-[48px] rounded-lg border border-outline-variant text-sm text-navy">
          <option>Merchant Navy Captain Epaulettes (Qty 1)</option>
          <option>Brass Anchor Parade Belt (Qty 1)</option>
        </select>
        <select aria-label="Return reason" class="min-h-[48px] rounded-lg border border-outline-variant text-sm text-navy">
          <option>Size / Fit Issue</option>
          <option>Wrong Product Received</option>
          <option>Damaged in Transit</option>
        </select>
        <textarea rows="2" placeholder="Describe the issue..." class="rounded-lg border border-outline-variant p-3 text-sm text-navy"></textarea>
        <input type="file" accept="image/*" aria-label="Upload photo" class="text-xs text-on-surface-variant">
        <button type="submit" class="min-h-[44px] rounded-lg bg-gold text-on-gold font-bold text-sm">Submit Return Request</button>
      </form>
    </div>
  </div>

  <script>
    (function () {
      document.getElementById('open-cancel-modal').addEventListener('click', function () { document.getElementById('cancel-modal').classList.remove('hidden'); });
      document.getElementById('close-cancel-modal').addEventListener('click', function () { document.getElementById('cancel-modal').classList.add('hidden'); });
      document.getElementById('cancel-form').addEventListener('submit', function (e) { e.preventDefault(); document.getElementById('cancel-modal').classList.add('hidden'); });

      document.getElementById('open-return-modal').addEventListener('click', function () { document.getElementById('return-modal').classList.remove('hidden'); });
      document.getElementById('close-return-modal').addEventListener('click', function () { document.getElementById('return-modal').classList.add('hidden'); });
      document.getElementById('return-form').addEventListener('submit', function (e) { e.preventDefault(); document.getElementById('return-modal').classList.add('hidden'); });

      document.getElementById('refresh-status-btn').addEventListener('click', function () {
        document.getElementById('last-refreshed-txt').textContent = 'Refreshed at ' + new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
      });

      document.querySelectorAll('.t-state-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
          document.querySelectorAll('.t-state-btn').forEach(function (b) {
            b.className = 't-state-btn px-3 py-1.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold';
          });
          btn.className = 't-state-btn px-3 py-1.5 rounded-lg bg-navy text-on-navy font-semibold';

          var s = btn.dataset.tstate;
          document.getElementById('guest-otp-section').classList.toggle('hidden', s !== 'guest-otp');
          document.getElementById('alt-state-section').classList.toggle('hidden', s !== 'not-found');
          document.getElementById('active-track-view').classList.toggle('hidden', s === 'guest-otp' || s === 'not-found');

          if (s === 'delayed') {
            document.getElementById('del-status-heading').textContent = 'Your delivery is taking longer than expected';
            document.getElementById('del-status-icon').className = 'w-14 h-14 rounded-xl bg-amber-soft text-amber flex items-center justify-center shrink-0';
          } else if (s === 'delivered') {
            document.getElementById('del-status-heading').textContent = 'Order Delivered';
            document.getElementById('del-status-icon').className = 'w-14 h-14 rounded-xl bg-rating-green text-on-rating-green flex items-center justify-center shrink-0';
            document.getElementById('open-cancel-modal').classList.add('hidden');
            document.getElementById('open-return-modal').classList.remove('hidden');
          } else {
            document.getElementById('del-status-heading').textContent = 'Your Order Is On Its Way';
            document.getElementById('del-status-icon').className = 'w-14 h-14 rounded-xl bg-gold-soft text-navy flex items-center justify-center shrink-0';
            document.getElementById('open-cancel-modal').classList.remove('hidden');
            document.getElementById('open-return-modal').classList.add('hidden');
          }
        });
      });
    })();
  </script>


</body></html>