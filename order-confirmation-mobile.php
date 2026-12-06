<?php $pageTitle = 'Order Confirmation — RR Enterprises'; ?>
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
            <li><a href="orders.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg bg-navy text-on-navy font-title text-[14px] font-semibold">My Orders</a></li>
            <li><a href="contact.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Contact Support</a></li>
          </ul>
        </div>
      </nav>
    </div>

    <main id="m-order-confirm-app" data-order-endpoint="api/order_success.php" class="flex-1 flex flex-col gap-3.5 pt-3">

      <!-- 1. Progress + State Preview -->
      <section class="px-3 flex flex-col gap-2">
        <ol aria-label="Checkout progress" class="flex items-center justify-between gap-1 bg-surface-card border border-outline-variant rounded-xl p-2 text-[11px] font-semibold">
          <li class="flex-1 text-center py-1 rounded-lg text-rating-green font-bold">1. Cart ✓</li>
          <span class="material-symbols-outlined text-[13px] text-on-surface-variant" aria-hidden="true">chevron_right</span>
          <li class="flex-1 text-center py-1 rounded-lg text-rating-green font-bold">2. Checkout ✓</li>
          <span class="material-symbols-outlined text-[13px] text-on-surface-variant" aria-hidden="true">chevron_right</span>
          <li id="m-step3" class="flex-1 text-center py-1 rounded-lg bg-rating-green text-on-rating-green font-bold">3. Confirmed ✓</li>
        </ol>
        <div class="grid grid-cols-4 gap-1.5 text-[11px]">
          <button type="button" data-mstate="success" class="m-state-btn py-1.5 rounded-lg bg-navy text-on-navy font-semibold">Paid</button>
          <button type="button" data-mstate="cod" class="m-state-btn py-1.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold">COD</button>
          <button type="button" data-mstate="pending" class="m-state-btn py-1.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold">Pending</button>
          <button type="button" data-mstate="failed" class="m-state-btn py-1.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold">Failed</button>
        </div>
      </section>

      <!-- Alternate State: Pending -->
      <section id="m-state-pending" class="hidden px-3">
        <div class="bg-surface-card border border-amber rounded-xl p-5 text-center flex flex-col items-center gap-3 shadow-sm">
          <div class="w-12 h-12 rounded-full bg-amber-soft text-amber flex items-center justify-center">
            <span class="material-symbols-outlined text-[28px]" aria-hidden="true">schedule</span>
          </div>
          <h1 class="font-headline text-lg font-bold text-navy">Payment Verification in Progress</h1>
          <p class="text-xs text-on-surface-variant">We are verifying your payment. Please do not make another payment until confirmed.</p>
          <span class="px-3 py-1 rounded bg-surface border border-outline-variant font-mono text-xs font-bold text-navy">Ref: RR-2026-004812</span>
          <div class="grid grid-cols-2 gap-2 w-full">
            <button type="button" class="min-h-[44px] rounded-lg bg-gold text-on-gold font-bold text-xs">Check Status</button>
            <a href="contact.php" class="min-h-[44px] rounded-lg border border-navy text-navy font-bold text-xs inline-flex items-center justify-center">Contact Support</a>
          </div>
        </div>
      </section>

      <!-- Alternate State: Failed -->
      <section id="m-state-failed" class="hidden px-3">
        <div class="bg-surface-card border border-error rounded-xl p-5 text-center flex flex-col items-center gap-3 shadow-sm">
          <div class="w-12 h-12 rounded-full bg-surface border border-error/30 text-error flex items-center justify-center">
            <span class="material-symbols-outlined text-[28px]" aria-hidden="true">cancel</span>
          </div>
          <h1 class="font-headline text-lg font-bold text-navy">Payment Unsuccessful</h1>
          <p class="text-xs text-on-surface-variant">Your payment was not completed. No amount was captured.</p>
          <span class="px-3 py-1 rounded bg-surface border border-outline-variant font-mono text-xs font-bold text-navy">Ref: RR-2026-004812</span>
          <div class="grid grid-cols-2 gap-2 w-full">
            <a href="checkout.php" class="min-h-[44px] rounded-lg bg-gold text-on-gold font-bold text-xs inline-flex items-center justify-center">Retry Payment</a>
            <a href="checkout.php" class="min-h-[44px] rounded-lg border border-navy text-navy font-bold text-xs inline-flex items-center justify-center">Return to Checkout</a>
          </div>
        </div>
      </section>

      <!-- Success Container (Mobile Order: Success, Order ID, Track Button, Status, Timeline, Expandable Items, Address, Payment, Invoice, Email, Support, Guest/Continue) -->
      <div id="m-state-success" class="flex flex-col gap-3.5">

        <!-- 2. Success Icon, Message, Order ID, Track Order Button -->
        <section class="px-3">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-5 text-center flex flex-col items-center gap-2.5 shadow-sm">
            <div class="w-14 h-14 rounded-full bg-rating-green text-on-rating-green flex items-center justify-center motion-safe:animate-bounce motion-reduce:animate-none">
              <span class="material-symbols-outlined text-[30px]" aria-hidden="true">check</span>
            </div>
            <h1 class="font-headline text-lg font-bold text-navy">Order Placed Successfully!</h1>
            <p class="text-xs text-on-surface-variant">Thank you for shopping with RR Enterprises, <strong class="text-navy">Rajesh</strong>.</p>
            <div class="flex items-center gap-2 px-3 py-1.5 rounded-lg bg-surface border border-outline-variant text-xs">
              <span class="text-on-surface-variant">Order ID:</span>
              <span id="m-order-id" class="font-mono font-bold text-navy">RR-2026-004812</span>
              <button id="m-copy-id" type="button" class="font-bold text-navy underline">Copy</button>
            </div>
            <span class="text-[11px] text-on-surface-variant">05 Dec 2026, 11:37 PM</span>
            <a href="orders.php?id=RR-2026-004812" class="w-full min-h-[44px] mt-1 rounded-lg bg-gold text-on-gold font-title text-xs font-bold inline-flex items-center justify-center gap-1.5">
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">local_shipping</span>
              <span>Track Your Order</span>
            </a>
          </div>
        </section>

        <!-- 3. Status Card -->
        <section class="px-3">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2 shadow-sm text-xs">
            <h2 class="font-headline text-sm font-bold text-navy border-b border-outline-variant pb-1.5">Order &amp; Payment Status</h2>
            <div class="flex justify-between"><span class="text-on-surface-variant">Order Status</span><span class="font-bold text-navy">Confirmed</span></div>
            <div class="flex justify-between"><span class="text-on-surface-variant">Payment Method</span><span id="m-oc-method" class="font-semibold text-navy">Online (Razorpay)</span></div>
            <div class="flex justify-between"><span class="text-on-surface-variant">Payment Status</span><span id="m-oc-status" class="font-bold text-rating-green">Payment Successful</span></div>
            <div class="flex justify-between"><span id="m-oc-amt-lbl" class="text-on-surface-variant">Amount Paid</span><span id="m-oc-amt" class="font-bold text-navy tabular-nums">₹1,928</span></div>
          </div>
        </section>

        <!-- 4. Tracking Timeline -->
        <section class="px-3">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3 shadow-sm">
            <h2 class="font-headline text-sm font-bold text-navy">Order Timeline</h2>
            <ol class="flex flex-col gap-2.5 text-xs">
              <li class="flex items-center gap-2.5"><span class="w-6 h-6 rounded-full bg-rating-green text-on-rating-green flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[14px]">check</span></span><span class="font-bold text-navy flex-1">Order Placed</span><span class="text-[10px] text-on-surface-variant">05 Dec, 11:37 PM</span></li>
              <li class="flex items-center gap-2.5"><span class="w-6 h-6 rounded-full bg-gold text-on-gold flex items-center justify-center font-bold text-[11px] shrink-0">2</span><span class="font-bold text-navy flex-1">Processing</span><span class="text-[10px] text-gold-dark font-semibold">Current</span></li>
              <li class="flex items-center gap-2.5"><span class="w-6 h-6 rounded-full bg-surface border border-outline-variant text-on-surface-variant flex items-center justify-center text-[11px] shrink-0">3</span><span class="text-on-surface-variant">Packed</span></li>
              <li class="flex items-center gap-2.5"><span class="w-6 h-6 rounded-full bg-surface border border-outline-variant text-on-surface-variant flex items-center justify-center text-[11px] shrink-0">4</span><span class="text-on-surface-variant">Shipped</span></li>
              <li class="flex items-center gap-2.5"><span class="w-6 h-6 rounded-full bg-surface border border-outline-variant text-on-surface-variant flex items-center justify-center text-[11px] shrink-0">5</span><span class="text-on-surface-variant">Delivered</span></li>
            </ol>
          </div>
        </section>

        <!-- 5. Ordered Items (Expandable) -->
        <section class="px-3">
          <details open class="bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm">
            <summary class="font-headline text-sm font-bold text-navy cursor-pointer list-none flex items-center justify-between">
              <span>Ordered Items (2)</span>
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">expand_more</span>
            </summary>
            <div class="mt-3 flex flex-col gap-3 border-t border-outline-variant pt-3 text-xs">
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
          </details>
        </section>

        <!-- 6. Delivery Address -->
        <section class="px-3">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-1 shadow-sm text-xs">
            <h2 class="font-headline text-sm font-bold text-navy">Delivery Address</h2>
            <p class="font-bold text-navy">Capt. Rajesh Nair</p>
            <p class="text-on-surface-variant">Flat 402, Harbour View Residency, Willingdon Island, Kochi, Kerala — 682003</p>
            <p class="text-navy font-semibold">Mobile: +91 98••••3210 • Standard Delivery</p>
          </div>
        </section>

        <!-- 7. Payment Summary -->
        <section class="px-3">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2 shadow-sm text-xs">
            <h2 class="font-headline text-sm font-bold text-navy border-b border-outline-variant pb-1.5">Payment Summary</h2>
            <div class="flex justify-between"><span class="text-on-surface-variant">Subtotal</span><span class="font-semibold text-navy tabular-nums">₹1,928</span></div>
            <div class="flex justify-between"><span class="text-on-surface-variant">Shipping</span><span class="font-semibold text-rating-green">Free</span></div>
            <div class="flex justify-between"><span class="text-on-surface-variant">Included GST (12%)</span><span class="text-on-surface-variant tabular-nums">₹207</span></div>
            <div class="border-t border-outline-variant pt-1.5 flex justify-between font-bold text-navy text-sm"><span>Final Total</span><span id="m-oc-final" class="tabular-nums">₹1,928</span></div>
            <div class="flex justify-between"><span class="text-on-surface-variant">Payment Ref</span><span class="font-mono text-navy">pay_••••9812</span></div>
          </div>
        </section>

        <!-- 8 & 9. Invoice & Email Card -->
        <section class="px-3 flex flex-col gap-3">
          <button type="button" class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-navy bg-surface-card text-navy font-title text-xs font-bold inline-flex items-center justify-center gap-1.5 shadow-sm">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">download</span>
            <span>Download GST Tax Invoice (PDF)</span>
          </button>
          <div class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex items-center justify-between text-xs shadow-sm">
            <div>
              <p class="font-bold text-navy">Order Confirmation Email</p>
              <p class="text-[11px] text-on-surface-variant">ra••••@example.in • <span class="text-rating-green font-semibold">Sent</span></p>
            </div>
            <button type="button" class="min-h-[36px] px-3 rounded-lg bg-navy text-on-navy text-xs font-semibold">Resend</button>
          </div>
        </section>

        <!-- 12. Need Help With Your Order? (Inline WhatsApp, no floating button) -->
        <section class="px-3">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2.5 shadow-sm">
            <h2 class="font-headline text-sm font-bold text-navy">Need Help With Your Order?</h2>
            <div class="grid grid-cols-2 gap-2">
              <a href="https://wa.me/919999999999?text=Hello%20RR%20Enterprises%2C%20Order%20RR-2026-004812" target="_blank" rel="noopener noreferrer" class="min-h-[44px] rounded-lg bg-whatsapp text-on-whatsapp text-xs font-semibold inline-flex items-center justify-center gap-1">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chat</span>
                <span>WhatsApp</span>
              </a>
              <a href="mailto:support@rrenterprises.in" class="min-h-[44px] rounded-lg border border-outline-variant text-navy text-xs font-semibold inline-flex items-center justify-center gap-1">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">mail</span>
                <span>Email</span>
              </a>
            </div>
          </div>
        </section>

        <!-- 11. Guest Account + Continue Shopping -->
        <section class="px-3 flex flex-col gap-2.5">
          <div class="bg-navy text-on-navy rounded-xl p-4 flex flex-col gap-2.5 border border-gold/30">
            <h2 class="font-headline text-sm font-bold text-on-navy">Manage Your Orders Easily</h2>
            <p class="text-[11px] text-on-navy/85">Create an account with Email OTP to track shipments and invoices.</p>
            <div class="grid grid-cols-2 gap-2">
              <a href="account.php?action=register" class="min-h-[44px] rounded-lg bg-gold text-on-gold text-xs font-bold inline-flex items-center justify-center">Create Account</a>
              <a href="categories.php" class="min-h-[44px] rounded-lg bg-surface-card text-navy text-xs font-bold inline-flex items-center justify-center">Continue Shopping</a>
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

  <script>
    (function () {
      var drawer = document.getElementById('mobile-drawer');
      document.getElementById('mobile-menu-open').addEventListener('click', function () { drawer.classList.remove('hidden'); });
      document.getElementById('mobile-menu-close').addEventListener('click', function () { drawer.classList.add('hidden'); });
      document.getElementById('mobile-drawer-backdrop').addEventListener('click', function () { drawer.classList.add('hidden'); });
      document.getElementById('m-bottom-search').addEventListener('click', function () { document.getElementById('m-search-input').focus(); });
      document.getElementById('m-copy-id').addEventListener('click', function () {
        if (navigator.clipboard && navigator.clipboard.writeText) { navigator.clipboard.writeText('RR-2026-004812').catch(function () {}); }
        this.textContent = 'Copied!';
      });

      document.querySelectorAll('.m-state-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
          document.querySelectorAll('.m-state-btn').forEach(function (b) {
            b.className = 'm-state-btn py-1.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold';
          });
          btn.className = 'm-state-btn py-1.5 rounded-lg bg-navy text-on-navy font-semibold';
          var s = btn.dataset.mstate;
          document.getElementById('m-state-success').classList.toggle('hidden', s !== 'success' && s !== 'cod');
          document.getElementById('m-state-pending').classList.toggle('hidden', s !== 'pending');
          document.getElementById('m-state-failed').classList.toggle('hidden', s !== 'failed');

          if (s === 'cod') {
            document.getElementById('m-oc-method').textContent = 'Cash on Delivery (COD)';
            document.getElementById('m-oc-status').textContent = 'Payment Due on Delivery';
            document.getElementById('m-oc-status').className = 'font-bold text-amber';
            document.getElementById('m-oc-amt-lbl').textContent = 'Payable on Delivery';
            document.getElementById('m-oc-amt').textContent = '₹1,977';
            document.getElementById('m-oc-final').textContent = '₹1,977';
          } else if (s === 'success') {
            document.getElementById('m-oc-method').textContent = 'Online (Razorpay)';
            document.getElementById('m-oc-status').textContent = 'Payment Successful';
            document.getElementById('m-oc-status').className = 'font-bold text-rating-green';
            document.getElementById('m-oc-amt-lbl').textContent = 'Amount Paid';
            document.getElementById('m-oc-amt').textContent = '₹1,928';
            document.getElementById('m-oc-final').textContent = '₹1,928';
          }
        });
      });
    })();
  </script>


</body></html>