<?php $pageTitle = 'Secure Checkout — RR Enterprises'; ?>
<?php include __DIR__ . '/includes/storefront/head-shared-3.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-24 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">

    <!-- Simplified Secure Mobile Header -->
    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm px-3 py-2.5 flex items-center justify-between gap-2">
      <div class="flex items-center gap-2 min-w-0">
        <a href="index.php" aria-label="RR Enterprises Home" class="shrink-0">
          <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-9 w-auto object-contain rounded">
        </a>
        <div class="inline-flex items-center gap-1 text-navy">
          <span class="material-symbols-outlined text-rating-green text-[16px]" aria-hidden="true">lock</span>
          <span class="font-headline text-xs font-bold">Secure Checkout</span>
        </div>
      </div>

      <div class="flex items-center gap-2 shrink-0">
        <a href="cart.php" class="text-xs font-semibold text-navy underline px-1.5 py-2">Back to Cart</a>
        <a href="https://wa.me/919999999999?text=Hello%20RR%20Enterprises%2C%20checkout%20help." target="_blank" rel="noopener noreferrer" aria-label="WhatsApp Help" class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-whatsapp text-on-whatsapp">
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chat</span>
        </a>
      </div>
    </header>

    <main id="m-checkout-app" data-checkout-endpoint="api/checkout.php" class="flex-1 flex flex-col gap-3.5 pt-3">

      <!-- 1. Progress -->
      <section aria-label="Checkout progress" class="px-3">
        <ol class="flex items-center justify-between gap-1 bg-surface-card border border-outline-variant rounded-xl p-2 text-[11px] font-semibold">
          <li class="flex-1 text-center py-1.5 px-1 rounded-lg text-rating-green font-bold">1. Cart ✓</li>
          <span class="material-symbols-outlined text-[14px] text-on-surface-variant" aria-hidden="true">chevron_right</span>
          <li class="flex-1 text-center py-1.5 px-1 rounded-lg bg-gold text-on-gold font-bold">2. Checkout</li>
          <span class="material-symbols-outlined text-[14px] text-on-surface-variant" aria-hidden="true">chevron_right</span>
          <li class="flex-1 text-center py-1.5 px-1 rounded-lg text-on-surface-variant">3. Confirm</li>
        </ol>
      </section>

      <!-- 2. Login or Guest -->
      <section class="px-3">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3 shadow-sm">
          <div class="flex items-center justify-between gap-2">
            <h1 class="font-headline text-sm font-bold text-navy">Account or Guest</h1>
            <button id="m-toggle-login" type="button" class="text-xs font-bold text-navy underline min-h-[44px]">Already have an account? Login</button>
          </div>
          <div id="m-login-panel" class="hidden border-t border-outline-variant pt-3 flex flex-col gap-3">
            <p class="text-[11px] text-on-surface-variant">Sign in with Email OTP (only email OTP supported) or password.</p>
            <div class="flex gap-2">
              <input type="email" placeholder="Registered email" class="flex-1 min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
              <button type="button" class="min-h-[48px] px-3 rounded-lg bg-navy text-on-navy text-xs font-bold shrink-0">Send OTP</button>
            </div>
            <div class="flex items-center justify-between text-[11px]">
              <span class="font-semibold text-navy">6-digit Email OTP</span>
              <span class="text-on-surface-variant font-semibold">Attempts remaining: 2 of 3</span>
            </div>
            <div class="grid grid-cols-6 gap-1.5">
              <input type="text" maxlength="1" inputmode="numeric" aria-label="OTP 1" class="h-11 text-center rounded-lg border border-outline-variant font-bold text-navy">
              <input type="text" maxlength="1" inputmode="numeric" aria-label="OTP 2" class="h-11 text-center rounded-lg border border-outline-variant font-bold text-navy">
              <input type="text" maxlength="1" inputmode="numeric" aria-label="OTP 3" class="h-11 text-center rounded-lg border border-outline-variant font-bold text-navy">
              <input type="text" maxlength="1" inputmode="numeric" aria-label="OTP 4" class="h-11 text-center rounded-lg border border-outline-variant font-bold text-navy">
              <input type="text" maxlength="1" inputmode="numeric" aria-label="OTP 5" class="h-11 text-center rounded-lg border border-outline-variant font-bold text-navy">
              <input type="text" maxlength="1" inputmode="numeric" aria-label="OTP 6" class="h-11 text-center rounded-lg border border-outline-variant font-bold text-navy">
            </div>
          </div>
        </div>
      </section>

      <!-- 3. Contact -->
      <section class="px-3">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3 shadow-sm">
          <h2 class="font-headline text-base font-bold text-navy">Contact Details</h2>
          <input type="text" required value="Capt. Rajesh Nair" aria-label="Full Name" placeholder="Full Name *" class="min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
          <input type="email" required value="rajesh.nair@example.in" aria-label="Email Address" placeholder="Email Address *" class="min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
          <input type="tel" maxlength="10" inputmode="numeric" required value="9876543210" aria-label="Mobile Number" placeholder="10-digit Mobile (+91) *" class="min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
        </div>
      </section>

      <!-- 5 & 4. Saved Addresses + Delivery Address -->
      <section class="px-3">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3 shadow-sm">
          <div class="flex items-center justify-between">
            <h2 class="font-headline text-base font-bold text-navy">Delivery Address</h2>
            <button type="button" class="text-xs font-bold text-navy underline">+ Add New</button>
          </div>
          <div class="rounded-xl border-2 border-gold bg-gold-soft/30 p-3 flex flex-col gap-1">
            <div class="flex items-center justify-between">
              <span class="font-title text-xs font-bold text-navy">Capt. Rajesh Nair</span>
              <div class="flex gap-1"><span class="px-1.5 py-0.5 rounded bg-navy text-on-navy text-[9px] font-semibold">Home</span><span class="px-1.5 py-0.5 rounded bg-gold text-on-gold text-[9px] font-bold">Default</span></div>
            </div>
            <p class="text-[11px] text-on-surface-variant">Flat 402, Harbour View Residency, Willingdon Island, Kochi — 682003</p>
          </div>

          <div class="grid grid-cols-2 gap-2.5 pt-1">
            <div>
              <input id="m-pin" type="text" maxlength="6" inputmode="numeric" value="682003" aria-label="PIN Code" placeholder="PIN Code *" class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
              <p id="m-pin-msg" class="text-[11px] text-rating-green font-semibold mt-1">Serviceable • Kochi</p>
            </div>
            <select aria-label="Address Type" class="min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
              <option>Home</option><option>Office</option><option>Other</option>
            </select>
            <input type="text" value="Flat 402, Harbour View" aria-label="House or Flat" placeholder="House / Flat *" class="col-span-2 min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
            <input type="text" value="Willingdon Island" aria-label="Street or Area" placeholder="Street / Area *" class="col-span-2 min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
            <input type="text" value="Kochi" aria-label="City" class="min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy bg-surface">
            <input type="text" value="Kerala" aria-label="State" class="min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy bg-surface">
          </div>
          <label class="flex items-center gap-2 text-xs text-navy">
            <input type="checkbox" checked class="rounded text-navy w-4 h-4">
            <span>Save address to account</span>
          </label>
        </div>
      </section>

      <!-- 6. Billing & GST -->
      <section class="px-3">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2.5 shadow-sm">
          <h2 class="font-headline text-sm font-bold text-navy">Billing &amp; GST</h2>
          <label class="flex items-center gap-2 text-xs text-navy">
            <input id="m-bill-same" type="checkbox" checked class="rounded text-navy w-4 h-4">
            <span>Billing address same as delivery</span>
          </label>
          <label class="flex items-center gap-2 text-xs text-navy">
            <input id="m-gst-cb" type="checkbox" class="rounded text-navy w-4 h-4">
            <span>I have a GST number (Tax Invoice)</span>
          </label>
          <div id="m-gst-box" class="hidden flex flex-col gap-2 pt-1">
            <input type="text" placeholder="Business / Academy Name" class="min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
            <input type="text" maxlength="15" placeholder="15-digit GSTIN" class="min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy uppercase">
          </div>
        </div>
      </section>

      <!-- 7. Delivery Method -->
      <section class="px-3">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2.5 shadow-sm">
          <h2 class="font-headline text-base font-bold text-navy">Delivery Method</h2>
          <label class="m-del-opt rounded-xl border-2 border-gold bg-gold-soft/30 p-3 flex items-center justify-between gap-2">
            <div class="flex items-center gap-2.5">
              <input type="radio" name="m_del" value="standard" data-fee="0" checked class="text-navy">
              <div><span class="text-xs font-bold text-navy block">Standard Delivery</span><span class="text-[11px] text-on-surface-variant">Est. 3–5 business days</span></div>
            </div>
            <span class="text-xs font-bold text-rating-green">Free</span>
          </label>
          <label class="m-del-opt rounded-xl border border-outline-variant p-3 flex items-center justify-between gap-2">
            <div class="flex items-center gap-2.5">
              <input type="radio" name="m_del" value="express" data-fee="149" class="text-navy">
              <div><span class="text-xs font-bold text-navy block">Express Air Dispatch</span><span class="text-[11px] text-on-surface-variant">Est. 1–2 business days</span></div>
            </div>
            <span class="text-xs font-bold text-navy tabular-nums">₹149</span>
          </label>
        </div>
      </section>

      <!-- 8. Payment Method -->
      <section class="px-3">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2.5 shadow-sm">
          <h2 class="font-headline text-base font-bold text-navy">Payment Method</h2>
          <label class="m-pay-opt rounded-xl border-2 border-gold bg-gold-soft/30 p-3 flex flex-col gap-1">
            <div class="flex items-center gap-2">
              <input type="radio" name="m_pay" value="online" checked class="text-navy">
              <span class="text-xs font-bold text-navy">Online Payment via Razorpay</span>
            </div>
            <p class="text-[11px] text-on-surface-variant pl-6">UPI, Cards, Netbanking &amp; Wallets</p>
          </label>
          <label class="m-pay-opt rounded-xl border border-outline-variant p-3 flex flex-col gap-1">
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-2">
                <input type="radio" name="m_pay" value="cod" class="text-navy">
                <span class="text-xs font-bold text-navy">Cash on Delivery (COD)</span>
              </div>
              <span class="text-xs font-bold text-navy tabular-nums">₹49 Fee</span>
            </div>
            <p class="text-[11px] text-on-surface-variant pl-6">Pay when your order arrives.</p>
          </label>
        </div>
      </section>

      <!-- 9. Order Instructions -->
      <section class="px-3">
        <details class="bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm">
          <summary class="font-title text-xs font-bold text-navy cursor-pointer list-none flex items-center justify-between">
            <span>Add Order Instructions (Optional)</span>
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">expand_more</span>
          </summary>
          <textarea rows="2" maxlength="200" placeholder="Delivery note..." class="mt-2.5 w-full rounded-lg border border-outline-variant p-2.5 text-xs text-navy"></textarea>
        </details>
      </section>

      <!-- 10. Expandable Order Summary -->
      <section id="m-checkout-summary" class="px-3">
        <details open class="bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm">
          <summary class="font-headline text-sm font-bold text-navy cursor-pointer list-none flex items-center justify-between">
            <span>Order Summary (2 Items)</span>
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">expand_more</span>
          </summary>
          <div class="mt-3 flex flex-col gap-2.5 border-t border-outline-variant pt-3 text-xs">
            <div class="flex justify-between"><span class="text-on-surface-variant">Merchant Navy Captain Epaulettes × 1</span><span class="font-bold text-navy tabular-nums">₹1,279</span></div>
            <div class="flex justify-between"><span class="text-on-surface-variant">Brass Anchor Parade Belt × 1</span><span class="font-bold text-navy tabular-nums">₹649</span></div>
            <div class="border-t border-outline-variant pt-2 flex justify-between"><span class="text-on-surface-variant">Shipping</span><span id="m-co-ship" class="font-semibold text-rating-green">Free</span></div>
            <div class="flex justify-between"><span class="text-on-surface-variant">Included GST (12%)</span><span class="text-on-surface-variant tabular-nums">₹207</span></div>
            <div class="border-t border-outline-variant pt-2 flex justify-between items-center">
              <span class="font-headline text-sm font-bold text-navy">Total Payable</span>
              <span id="m-co-total" class="font-headline text-lg font-bold text-navy tabular-nums">₹1,928</span>
            </div>
            <p class="text-[11px] text-on-surface-variant">By placing this order, you agree to our <a href="terms.php" class="text-navy underline">Terms</a> and <a href="privacy-policy.php" class="text-navy underline">Privacy Policy</a>.</p>
          </div>
        </details>
      </section>

      <!-- 11. Need Help -->
      <section class="px-3">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex items-center justify-between gap-2 shadow-sm">
          <span class="font-title text-xs font-bold text-navy">Need Help With Your Order?</span>
          <div class="flex gap-2">
            <a href="https://wa.me/919999999999" target="_blank" rel="noopener noreferrer" class="min-h-[40px] px-3 py-1.5 rounded-lg bg-whatsapp text-on-whatsapp text-xs font-semibold inline-flex items-center">WhatsApp</a>
            <a href="mailto:support@rrenterprises.in" class="min-h-[40px] px-3 py-1.5 rounded-lg border border-outline-variant text-navy text-xs font-semibold inline-flex items-center">Email</a>
          </div>
        </div>
      </section>
    </main>

    <!-- Minimal Checkout Footer -->
    <footer class="mt-6 bg-navy text-on-navy px-4 py-6 flex flex-col gap-4">
      <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-8 w-auto object-contain rounded self-start bg-surface-card p-0.5">
      <p class="text-[11px] text-gold font-semibold">Secure server-validated payments • GSTIN: 07AAACR1234F1Z5</p>
      <div class="flex flex-wrap gap-3 text-[11px] text-on-navy/85">
        <a href="privacy-policy.php">Privacy</a>
        <a href="terms.php">Terms</a>
        <a href="return-policy.php">Return &amp; Refund Policy</a>
        <a href="mailto:support@rrenterprises.in">support@rrenterprises.in</a>
      </div>
      <div class="flex items-center gap-1.5 flex-wrap">
        <span class="px-2 py-0.5 rounded bg-surface-card text-navy text-[10px] font-bold">UPI</span>
        <span class="px-2 py-0.5 rounded bg-surface-card text-navy text-[10px] font-bold">Visa</span>
        <span class="px-2 py-0.5 rounded bg-surface-card text-navy text-[10px] font-bold">Mastercard</span>
        <span class="px-2 py-0.5 rounded bg-surface-card text-navy text-[10px] font-bold">RuPay</span>
        <span class="px-2 py-0.5 rounded bg-gold text-on-gold text-[10px] font-bold">COD</span>
      </div>
      <span class="text-[11px] text-on-navy/70">© 2026 RR Enterprises. All rights reserved.</span>
    </footer>

    <!-- Fixed Sticky Payment Bar (Hidden when keyboard open or during overlays) -->
    <div id="m-sticky-pay-bar" style="padding-bottom: env(safe-area-inset-bottom, 0px);" class="fixed bottom-0 inset-x-0 z-40 bg-surface-card border-t border-outline-variant shadow-lg px-3 py-2.5">
      <div class="flex items-center justify-between gap-3">
        <div class="flex flex-col">
          <span id="m-sticky-amt" class="font-headline text-base font-bold text-navy tabular-nums leading-tight">₹1,928</span>
          <a href="#m-checkout-summary" class="text-[11px] font-semibold text-navy underline leading-tight">View Price Details</a>
        </div>
        <button id="m-pay-btn" type="button" class="flex-1 min-h-[44px] px-4 py-2.5 rounded-lg bg-gold text-on-gold font-title text-xs font-bold inline-flex items-center justify-center gap-1.5">
          <span class="material-symbols-outlined text-[16px]" aria-hidden="true">lock</span>
          <span id="m-pay-btn-label">Pay ₹1,928 Securely</span>
        </button>
      </div>
    </div>
  </div>

  <!-- Mobile Razorpay Overlay -->
  <div id="m-rzp-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-navy/70" role="dialog" aria-modal="true" aria-label="Payment Status">
    <div class="bg-surface-card rounded-2xl w-full max-w-sm p-5 flex flex-col items-center text-center gap-3 shadow-xl">
      <div class="w-12 h-12 rounded-full bg-gold-soft flex items-center justify-center text-navy">
        <span class="material-symbols-outlined text-[24px] animate-spin" aria-hidden="true">progress_activity</span>
      </div>
      <h2 id="m-rzp-title" class="font-headline text-base font-bold text-navy">Processing Payment...</h2>
      <p class="text-xs text-on-surface-variant">Confirming server-side payment and stock.</p>
      <div class="flex gap-2 w-full pt-1">
        <button id="m-rzp-close" type="button" class="flex-1 min-h-[44px] rounded-lg border border-outline-variant text-navy text-xs font-bold">Return to Checkout</button>
      </div>
    </div>
  </div>

  <script>
    (function () {
      var stickyBar = document.getElementById('m-sticky-pay-bar');
      var base = 1928, ship = 0, cod = 0, mode = 'online';

      function updateMobilePay() {
        var total = base + ship + cod;
        document.getElementById('m-co-total').textContent = '₹' + total.toLocaleString('en-IN');
        document.getElementById('m-sticky-amt').textContent = '₹' + total.toLocaleString('en-IN');
        document.getElementById('m-pay-btn-label').textContent = mode === 'online' ? ('Pay ₹' + total.toLocaleString('en-IN') + ' Securely') : 'Place Order';
      }

      // Hide sticky bar when keyboard is open on inputs
      document.querySelectorAll('input[type="text"], input[type="email"], input[type="tel"], textarea').forEach(function (el) {
        el.addEventListener('focus', function () { stickyBar.classList.add('hidden'); });
        el.addEventListener('blur', function () { stickyBar.classList.remove('hidden'); });
      });

      document.getElementById('m-toggle-login').addEventListener('click', function () {
        document.getElementById('m-login-panel').classList.toggle('hidden');
      });
      document.getElementById('m-gst-cb').addEventListener('change', function () {
        document.getElementById('m-gst-box').classList.toggle('hidden', !this.checked);
      });

      document.querySelectorAll('input[name="m_del"]').forEach(function (r) {
        r.addEventListener('change', function () {
          ship = Number(this.dataset.fee);
          document.getElementById('m-co-ship').textContent = ship === 0 ? 'Free' : '₹' + ship;
          document.querySelectorAll('.m-del-opt').forEach(function (l) { l.classList.remove('border-2', 'border-gold', 'bg-gold-soft/30'); l.classList.add('border', 'border-outline-variant'); });
          this.closest('.m-del-opt').classList.add('border-2', 'border-gold', 'bg-gold-soft/30');
          updateMobilePay();
        });
      });

      document.querySelectorAll('input[name="m_pay"]').forEach(function (r) {
        r.addEventListener('change', function () {
          mode = this.value;
          cod = mode === 'cod' ? 49 : 0;
          document.querySelectorAll('.m-pay-opt').forEach(function (l) { l.classList.remove('border-2', 'border-gold', 'bg-gold-soft/30'); l.classList.add('border', 'border-outline-variant'); });
          this.closest('.m-pay-opt').classList.add('border-2', 'border-gold', 'bg-gold-soft/30');
          updateMobilePay();
        });
      });

      var rzpModal = document.getElementById('m-rzp-modal');
      document.getElementById('m-pay-btn').addEventListener('click', function () {
        stickyBar.classList.add('hidden');
        rzpModal.classList.remove('hidden');
      });
      document.getElementById('m-rzp-close').addEventListener('click', function () {
        rzpModal.classList.add('hidden');
        stickyBar.classList.remove('hidden');
      });
    })();
  </script>


</body></html>