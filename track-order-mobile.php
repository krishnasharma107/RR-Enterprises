<?php $pageTitle = 'Track Your Order — RR Enterprises'; ?>
<?php include __DIR__ . '/includes/storefront/head-shared-6.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-24 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">

    <!-- Compact Mobile Header -->
    <?php include __DIR__ . '/includes/storefront/header-mobile-3.php'; ?>


    <!-- Mobile Drawer -->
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
            <li><a href="track_order.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg bg-navy text-on-navy font-title text-[14px] font-semibold">Track Order</a></li>
            <li><a href="contact.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Contact Support</a></li>
          </ul>
        </div>
      </nav>
    </div>

    <main id="m-track-app" data-track-endpoint="api/track_order.php" class="flex-1 flex flex-col gap-3.5">

      <!-- 1. Breadcrumb & Heading -->
      <section class="bg-surface-card border-b border-outline-variant px-3 py-3 flex flex-col gap-1.5">
        <nav aria-label="Breadcrumb" class="flex items-center gap-1 text-[11px] text-on-surface-variant">
          <a href="index.php" class="hover:text-navy">Home</a>
          <span class="material-symbols-outlined text-[13px]" aria-hidden="true">chevron_right</span>
          <span class="text-navy font-semibold" aria-current="page">Track Order</span>
        </nav>
        <h1 class="font-headline text-[18px] font-bold text-navy leading-tight">Track Your Order</h1>
        <p class="text-xs text-on-surface-variant">Stay updated on your order from confirmation to delivery.</p>
        <div class="grid grid-cols-4 gap-1.5 text-[11px] pt-1">
          <button type="button" data-mtstate="shipped" class="mt-btn py-1.5 rounded-lg bg-navy text-on-navy font-semibold">Shipped</button>
          <button type="button" data-mtstate="delayed" class="mt-btn py-1.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Delayed</button>
          <button type="button" data-mtstate="otp" class="mt-btn py-1.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Guest OTP</button>
          <button type="button" data-mtstate="error" class="mt-btn py-1.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Not Found</button>
        </div>
      </section>

      <!-- 2. Lookup Card -->
      <section class="px-3">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2.5 shadow-sm">
          <input type="text" value="RR-2026-004812" aria-label="Order ID" placeholder="Order ID (e.g. RR-2026-004812)" class="min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm font-mono text-navy">
          <input type="email" value="rajesh.nair@example.in" aria-label="Registered Email" placeholder="Registered Email" class="min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
          <button type="button" class="min-h-[44px] rounded-lg bg-gold text-on-gold font-title text-xs font-bold">Track Order</button>
          <div class="flex items-center justify-between text-[11px] pt-1">
            <a href="orders.php" class="font-semibold text-navy underline">View My Orders</a>
            <button type="button" class="font-semibold text-navy underline">Find Your Order ID</button>
          </div>
        </div>
      </section>

      <!-- 2b. Guest Email OTP Panel -->
      <section id="m-otp-section" class="hidden px-3">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3 shadow-sm">
          <div class="flex items-center justify-between text-xs">
            <h2 class="font-headline text-sm font-bold text-navy">Verify Email</h2>
            <span class="text-on-surface-variant font-semibold">Attempts remaining: 2 of 3</span>
          </div>
          <p class="text-[11px] text-on-surface-variant">If an order matches your details, an OTP has been sent to <strong class="text-navy">ra••••@example.in</strong>.</p>
          <div class="grid grid-cols-6 gap-1.5">
            <input type="text" maxlength="1" inputmode="numeric" aria-label="OTP 1" class="h-11 text-center rounded-lg border border-outline-variant font-bold text-navy">
            <input type="text" maxlength="1" inputmode="numeric" aria-label="OTP 2" class="h-11 text-center rounded-lg border border-outline-variant font-bold text-navy">
            <input type="text" maxlength="1" inputmode="numeric" aria-label="OTP 3" class="h-11 text-center rounded-lg border border-outline-variant font-bold text-navy">
            <input type="text" maxlength="1" inputmode="numeric" aria-label="OTP 4" class="h-11 text-center rounded-lg border border-outline-variant font-bold text-navy">
            <input type="text" maxlength="1" inputmode="numeric" aria-label="OTP 5" class="h-11 text-center rounded-lg border border-outline-variant font-bold text-navy">
            <input type="text" maxlength="1" inputmode="numeric" aria-label="OTP 6" class="h-11 text-center rounded-lg border border-outline-variant font-bold text-navy">
          </div>
          <button type="button" class="min-h-[44px] rounded-lg bg-gold text-on-gold font-bold text-xs">Verify OTP</button>
        </div>
      </section>

      <!-- Alternate Not Found / Error Card -->
      <section id="m-error-section" class="hidden px-3">
        <div class="bg-surface-card border border-error/40 rounded-xl p-5 text-center flex flex-col items-center gap-2.5 shadow-sm">
          <span class="material-symbols-outlined text-error text-[30px]" aria-hidden="true">search_off</span>
          <h2 class="font-headline text-base font-bold text-navy">Order Not Found</h2>
          <p class="text-xs text-on-surface-variant">We could not verify an order with those details. Please check your Order ID and email.</p>
          <a href="contact.php" class="min-h-[44px] px-4 py-2 rounded-lg border border-navy text-navy font-bold text-xs inline-flex items-center">Contact Support</a>
        </div>
      </section>

      <!-- Active Tracking Flow -->
      <div id="m-active-track" class="flex flex-col gap-3.5">

        <!-- 4. Order Overview Card -->
        <section class="px-3">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2 shadow-sm text-xs">
            <div class="flex items-center justify-between border-b border-outline-variant pb-1.5">
              <span class="font-mono font-bold text-navy">RR-2026-004812</span>
              <button type="button" id="m-copy-oid" class="font-bold text-navy underline">Copy ID</button>
            </div>
            <div class="flex justify-between"><span class="text-on-surface-variant">Date</span><span class="font-semibold text-navy">05 Dec 2026</span></div>
            <div class="flex justify-between"><span class="text-on-surface-variant">Status</span><span class="font-bold text-gold-dark">Shipped</span></div>
            <div class="flex justify-between"><span class="text-on-surface-variant">Payment</span><span class="font-semibold text-rating-green">Online Paid (₹1,928)</span></div>
          </div>
        </section>

        <!-- 5. Delivery Status Card -->
        <section class="px-3">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2.5 shadow-sm">
            <div class="flex items-center gap-3">
              <div id="m-del-icon" class="w-11 h-11 rounded-xl bg-gold-soft text-navy flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[24px]" aria-hidden="true">local_shipping</span>
              </div>
              <div>
                <h2 id="m-del-title" class="font-headline text-sm font-bold text-navy">Your Order Is On Its Way</h2>
                <p class="text-[11px] text-on-surface-variant">Kochi, Kerala • Standard Delivery</p>
              </div>
            </div>
            <button id="m-refresh-btn" type="button" class="w-full min-h-[44px] rounded-lg border border-navy text-navy font-title text-xs font-bold inline-flex items-center justify-center gap-1.5">
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">refresh</span>
              <span>Refresh Status</span>
            </button>
          </div>
        </section>

        <!-- 6. Vertical Timeline -->
        <section class="px-3">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3 shadow-sm">
            <h2 class="font-headline text-sm font-bold text-navy">Tracking Timeline</h2>
            <ol class="flex flex-col gap-2.5 text-xs">
              <li class="flex items-center gap-2.5"><span class="w-6 h-6 rounded-full bg-rating-green text-on-rating-green flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[14px]">check</span></span><span class="font-bold text-navy flex-1">Order Placed</span><span class="text-[10px] text-on-surface-variant">05 Dec</span></li>
              <li class="flex items-center gap-2.5"><span class="w-6 h-6 rounded-full bg-rating-green text-on-rating-green flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[14px]">check</span></span><span class="font-bold text-navy flex-1">Confirmed &amp; Packed</span><span class="text-[10px] text-on-surface-variant">05 Dec</span></li>
              <li class="flex items-center gap-2.5"><span class="w-6 h-6 rounded-full bg-gold text-on-gold flex items-center justify-center font-bold text-[11px] shrink-0">5</span><span class="font-bold text-navy flex-1">Shipped</span><span class="text-[10px] text-gold-dark font-semibold">Current</span></li>
              <li class="flex items-center gap-2.5"><span class="w-6 h-6 rounded-full bg-surface border border-outline-variant text-on-surface-variant flex items-center justify-center text-[11px] shrink-0">6</span><span class="text-on-surface-variant">Out for Delivery</span></li>
              <li class="flex items-center gap-2.5"><span class="w-6 h-6 rounded-full bg-surface border border-outline-variant text-on-surface-variant flex items-center justify-center text-[11px] shrink-0">7</span><span class="text-on-surface-variant">Delivered</span></li>
            </ol>
          </div>
        </section>

        <!-- 7. Courier Card -->
        <section class="px-3">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2.5 shadow-sm text-xs">
            <div class="flex items-center justify-between">
              <h2 class="font-headline text-sm font-bold text-navy">Courier Details (Shipment 1 of 1)</h2>
              <span class="px-2 py-0.5 rounded-full bg-gold-soft text-navy text-[10px] font-bold">In Transit</span>
            </div>
            <p class="text-on-surface-variant">Courier: <strong class="text-navy">Admin-Assigned Courier</strong></p>
            <p class="text-on-surface-variant">AWB: <strong class="font-mono text-navy">AWB-PENDING-ADMIN</strong></p>
            <a href="https://track.example-courier.in" target="_blank" rel="noopener noreferrer" class="w-full min-h-[44px] rounded-lg bg-navy text-on-navy font-title text-xs font-bold inline-flex items-center justify-center gap-1.5">
              <span>Track on Courier Website</span>
              <span class="material-symbols-outlined text-[15px]" aria-hidden="true">open_in_new</span>
            </a>
          </div>
        </section>

        <!-- 8. Ordered Items -->
        <section class="px-3">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3 shadow-sm text-xs">
            <h2 class="font-headline text-sm font-bold text-navy">Ordered Items (2)</h2>
            <div class="flex items-center gap-2.5">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Merchant Navy Captain Epaulettes" class="w-12 h-12 rounded object-cover border border-outline-variant shrink-0">
              <div class="flex-1 min-w-0">
                <p class="font-bold text-navy truncate">Merchant Navy Captain Epaulettes</p>
                <p class="text-[11px] text-on-surface-variant">Captain • Standard • Qty: 1</p>
              </div>
              <span class="font-bold text-navy tabular-nums">₹1,279</span>
            </div>
            <div class="flex items-center gap-2.5">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrDsluQrgRiFFJOLi5f2doui5h7CbyKm7yqQ643853dWYYiXide0BnpouieFDxCcKmft-DTcHZAiPTUOVaJmw_8oOKkAt3bDXgJfYwN1L4zTMVPaZRiHgm3Ejyd722I4IOvkgBWZPb273CxPhx5WNudNMEFz5lNPVqvMRwVklql5kxPNb4sV-5BthWmAuRM9uxveEbysfN3N5c_COqW5t-gUMShk4ihQirKUBASYeTfk1Cv_" alt="Brass Anchor Parade Belt" class="w-12 h-12 rounded object-cover border border-outline-variant shrink-0">
              <div class="flex-1 min-w-0">
                <p class="font-bold text-navy truncate">Brass Anchor Parade Belt</p>
                <p class="text-[11px] text-on-surface-variant">34–38 in • Qty: 1</p>
              </div>
              <span class="font-bold text-navy tabular-nums">₹649</span>
            </div>
          </div>
        </section>

        <!-- 9. Delivery Address -->
        <section class="px-3">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-1 shadow-sm text-xs">
            <h2 class="font-headline text-sm font-bold text-navy">Delivery Address</h2>
            <p class="font-bold text-navy">Capt. Rajesh Nair</p>
            <p class="text-on-surface-variant">Flat 402, Harbour View Residency, Willingdon Island, Kochi, Kerala — 682003</p>
            <p class="text-navy font-semibold">+91 98••••3210 • ra••••@example.in</p>
          </div>
        </section>

        <!-- 10. Expandable Payment Summary -->
        <section class="px-3">
          <details class="bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm text-xs">
            <summary class="font-headline text-sm font-bold text-navy cursor-pointer list-none flex items-center justify-between">
              <span>Payment Summary</span>
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">expand_more</span>
            </summary>
            <div class="mt-2.5 pt-2.5 border-t border-outline-variant flex flex-col gap-1.5">
              <div class="flex justify-between"><span class="text-on-surface-variant">Subtotal</span><span class="font-bold text-navy tabular-nums">₹1,928</span></div>
              <div class="flex justify-between"><span class="text-on-surface-variant">Shipping</span><span class="font-semibold text-rating-green">Free</span></div>
              <div class="flex justify-between"><span class="text-on-surface-variant">Included GST (12%)</span><span class="text-on-surface-variant tabular-nums">₹207</span></div>
              <div class="flex justify-between font-bold text-navy pt-1 border-t border-outline-variant"><span>Total Paid</span><span class="tabular-nums">₹1,928</span></div>
            </div>
          </details>
        </section>

        <!-- 11, 12, 16. Invoice, Cancel & Share -->
        <section class="px-3 flex flex-col gap-2">
          <button type="button" class="w-full min-h-[44px] rounded-xl border border-navy bg-surface-card text-navy font-title text-xs font-bold inline-flex items-center justify-center gap-1.5">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">download</span>
            <span>Download GST Tax Invoice (PDF)</span>
          </button>
          <button id="m-open-cancel" type="button" class="w-full min-h-[44px] rounded-xl border border-error bg-surface-card text-error font-title text-xs font-bold">Request Cancellation</button>
          <button type="button" class="w-full min-h-[44px] rounded-xl bg-surface-card border border-outline-variant text-navy font-title text-xs font-semibold inline-flex items-center justify-center gap-1.5">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">share</span>
            <span>Share Privacy-Safe Tracking Link</span>
          </button>
        </section>

        <!-- 17. Need Help With Your Order? -->
        <section class="px-3">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2.5 shadow-sm">
            <h2 class="font-headline text-sm font-bold text-navy">Need Help With Your Order?</h2>
            <div class="grid grid-cols-2 gap-2">
              <a href="https://wa.me/919999999999?text=Hello%20RR%20Enterprises%2C%20tracking%20help." target="_blank" rel="noopener noreferrer" class="min-h-[44px] rounded-lg bg-whatsapp text-on-whatsapp text-xs font-semibold inline-flex items-center justify-center gap-1">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chat</span>
                <span>WhatsApp</span>
              </a>
              <a href="contact.php" class="min-h-[44px] rounded-lg border border-outline-variant text-navy text-xs font-semibold inline-flex items-center justify-center">Raise Ticket</a>
            </div>
          </div>
        </section>
      </div>
    </main>

    <!-- Navy-Gold Mobile Footer -->
    <?php include __DIR__ . '/includes/storefront/footer-mobile-3.php'; ?>


    <!-- Fixed 5-Tab Mobile Bottom Navigation -->
    <nav aria-label="Primary Mobile Navigation" style="padding-bottom: env(safe-area-inset-bottom, 0px);" class="fixed bottom-0 inset-x-0 z-50 bg-navy text-on-navy border-t border-gold/40 shadow-lg">
      <div class="grid grid-cols-5">
        <a href="index.php" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy hover:text-gold">
          <span class="material-symbols-outlined text-[22px]" aria-hidden="true">home</span>
          <span class="font-label text-[11px] font-medium">Home</span>
        </a>
        <a href="categories.php" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy hover:text-gold">
          <span class="material-symbols-outlined text-[22px]" aria-hidden="true">storefront</span>
          <span class="font-label text-[11px] font-medium">Shop</span>
        </a>
        <button id="m-bottom-search" type="button" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy hover:text-gold">
          <span class="material-symbols-outlined text-[22px]" aria-hidden="true">search</span>
          <span class="font-label text-[11px] font-medium">Search</span>
        </button>
        <a href="cart.php" class="relative flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy hover:text-gold">
          <span class="material-symbols-outlined text-[22px]" aria-hidden="true">shopping_cart</span>
          <span class="absolute top-1.5 right-4 min-w-4 h-4 px-1 rounded-full bg-gold text-on-gold font-label text-[10px] font-bold flex items-center justify-center tabular-nums">0</span>
          <span class="font-label text-[11px] font-medium">Cart</span>
        </a>
        <a href="account.php" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-gold">
          <span class="material-symbols-outlined text-[22px]" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">person</span>
          <span class="font-label text-[11px] font-semibold">Account</span>
        </a>
      </div>
    </nav>
  </div>

  <!-- Mobile Cancellation Modal -->
  <div id="m-cancel-modal" class="hidden fixed inset-0 z-50 flex items-end bg-navy/60" role="dialog" aria-modal="true" aria-label="Request Cancellation">
    <div class="bg-surface-card w-full rounded-t-2xl p-5 flex flex-col gap-3">
      <div class="flex items-center justify-between border-b border-outline-variant pb-2">
        <h2 class="font-headline text-base font-bold text-navy">Request Cancellation</h2>
        <button id="m-close-cancel" type="button" aria-label="Close" class="w-10 h-10 rounded-full hover:bg-surface flex items-center justify-center text-navy"><span class="material-symbols-outlined text-[20px]">close</span></button>
      </div>
      <select aria-label="Reason" class="min-h-[48px] rounded-lg border border-outline-variant text-sm text-navy">
        <option>Ordered by mistake</option>
        <option>Incorrect product</option>
        <option>Delivery too long</option>
        <option>No longer required</option>
      </select>
      <button id="m-submit-cancel" type="button" class="min-h-[44px] rounded-lg bg-error text-on-navy font-bold text-xs">Submit Cancellation Request</button>
    </div>
  </div>

  <script>
    (function () {
      var drawer = document.getElementById('mobile-drawer');
      document.getElementById('mobile-menu-open').addEventListener('click', function () { drawer.classList.remove('hidden'); });
      document.getElementById('mobile-menu-close').addEventListener('click', function () { drawer.classList.add('hidden'); });
      document.getElementById('mobile-drawer-backdrop').addEventListener('click', function () { drawer.classList.add('hidden'); });
      document.getElementById('m-bottom-search').addEventListener('click', function () { document.getElementById('m-search-input').focus(); });
      document.getElementById('m-open-cancel').addEventListener('click', function () { document.getElementById('m-cancel-modal').classList.remove('hidden'); });
      document.getElementById('m-close-cancel').addEventListener('click', function () { document.getElementById('m-cancel-modal').classList.add('hidden'); });
      document.getElementById('m-submit-cancel').addEventListener('click', function () { document.getElementById('m-cancel-modal').classList.add('hidden'); });

      document.querySelectorAll('.mt-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
          document.querySelectorAll('.mt-btn').forEach(function (b) {
            b.className = 'mt-btn py-1.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold';
          });
          btn.className = 'mt-btn py-1.5 rounded-lg bg-navy text-on-navy font-semibold';
          var s = btn.dataset.mtstate;
          document.getElementById('m-otp-section').classList.toggle('hidden', s !== 'otp');
          document.getElementById('m-error-section').classList.toggle('hidden', s !== 'error');
          document.getElementById('m-active-track').classList.toggle('hidden', s === 'otp' || s === 'error');
          if (s === 'delayed') {
            document.getElementById('m-del-title').textContent = 'Your delivery is taking longer than expected';
            document.getElementById('m-del-icon').className = 'w-11 h-11 rounded-xl bg-amber-soft text-amber flex items-center justify-center shrink-0';
          } else {
            document.getElementById('m-del-title').textContent = 'Your Order Is On Its Way';
            document.getElementById('m-del-icon').className = 'w-11 h-11 rounded-xl bg-gold-soft text-navy flex items-center justify-center shrink-0';
          }
        });
      });
    })();
  </script>


</body></html>