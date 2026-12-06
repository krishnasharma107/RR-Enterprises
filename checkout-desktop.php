<?php $pageTitle = 'Secure Checkout — RR Enterprises'; ?>
<?php include __DIR__ . '/includes/storefront/head-shared-3.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[1024px] antialiased" data-stitch-vh="min-h-[1024px]===min-h-screen">
  <div class="min-h-[1024px] flex flex-col overflow-x-hidden" data-stitch-vh="min-h-[1024px]===min-h-screen">

    <!-- Simplified Secure Header (No mega-menu, search, or promo banners) -->
    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm">
      <div class="max-w-7xl mx-auto px-6 py-3.5 flex items-center justify-between gap-4">
        <a href="index.php" aria-label="RR Enterprises Home" class="flex items-center shrink-0">
          <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-11 w-auto object-contain rounded">
        </a>

        <div class="inline-flex items-center gap-2 text-navy">
          <span class="material-symbols-outlined text-rating-green text-[20px]" aria-hidden="true">lock</span>
          <span class="font-headline text-base font-bold">Secure Checkout</span>
        </div>

        <div class="flex items-center gap-3 shrink-0">
          <a href="cart.php" class="inline-flex items-center gap-1.5 px-3 py-2 min-h-[44px] rounded-lg text-navy hover:bg-surface font-title text-xs font-semibold">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
            <span>Back to Cart</span>
          </a>
          <a href="https://wa.me/919999999999?text=Hello%20RR%20Enterprises%2C%20checkout%20help." target="_blank" rel="noopener noreferrer" aria-label="WhatsApp Help" class="inline-flex items-center justify-center w-11 h-11 rounded-full bg-whatsapp text-on-whatsapp shadow-sm hover:opacity-90">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chat</span>
          </a>
        </div>
      </div>
    </header>

    <main id="checkout-app" data-checkout-endpoint="api/checkout.php" class="flex-1 flex flex-col gap-6 py-6 pb-16">

      <!-- 1. Progress Indicator -->
      <section aria-label="Checkout Progress" class="max-w-7xl mx-auto w-full px-6">
        <ol class="flex items-center justify-center gap-3 text-xs font-semibold">
          <li class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-surface-card border border-rating-green text-rating-green">
            <span class="material-symbols-outlined text-[15px]" aria-hidden="true">check_circle</span>
            <span>1. Shopping Cart</span>
          </li>
          <span class="material-symbols-outlined text-[16px] text-on-surface-variant" aria-hidden="true">chevron_right</span>
          <li class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-gold text-on-gold font-bold">
            <span>2. Checkout</span>
          </li>
          <span class="material-symbols-outlined text-[16px] text-on-surface-variant" aria-hidden="true">chevron_right</span>
          <li class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-surface-card border border-outline-variant text-on-surface-variant">
            <span>3. Order Confirmation</span>
          </li>
        </ol>
      </section>

      <!-- 13. Global Error Banner (hidden by default; preserves form data) -->
      <section id="checkout-global-error" class="hidden max-w-7xl mx-auto w-full px-6" role="alert">
        <div class="bg-surface-card border border-error rounded-xl p-4 flex items-center justify-between gap-3 text-error text-sm font-semibold">
          <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">error_outline</span>
            <span id="checkout-global-error-text">Unable to process request. Your entered details have been preserved.</span>
          </div>
          <button type="button" id="dismiss-global-error" class="text-xs underline text-navy">Dismiss</button>
        </div>
      </section>

      <!-- Main Two-Column Layout (Left 60% / Right 40%) -->
      <div class="max-w-7xl mx-auto w-full px-6 grid grid-cols-12 gap-8 items-start">

        <!-- Left Column (7 cols ~ 60%) -->
        <div class="col-span-7 flex flex-col gap-6">

          <!-- 2. Account Login (Email OTP or Password) or Guest Checkout -->
          <section class="bg-surface-card border border-outline-variant rounded-xl p-6 flex flex-col gap-4 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-2">
              <div>
                <h2 class="font-headline text-lg font-bold text-navy">Account or Guest Checkout</h2>
                <p class="text-xs text-on-surface-variant">Continue as a guest or sign in with your email.</p>
              </div>
              <button id="toggle-login-btn" type="button" class="text-xs font-bold text-navy hover:text-gold-dark underline min-h-[44px] px-2">Already have an account? Login</button>
            </div>

            <div id="login-panel" class="hidden border-t border-outline-variant pt-4 flex flex-col gap-4">
              <div class="flex gap-2">
                <button type="button" id="tab-otp-login" class="px-4 py-2 min-h-[44px] rounded-lg border-2 border-gold bg-gold-soft text-navy text-xs font-bold">Email OTP Login</button>
                <button type="button" id="tab-pass-login" class="px-4 py-2 min-h-[44px] rounded-lg border border-outline-variant bg-surface-card text-navy text-xs font-semibold">Password Login</button>
              </div>

              <!-- Email OTP Flow (Only email channel, no SMS OTP) -->
              <div id="otp-login-box" class="flex flex-col gap-3">
                <div class="flex gap-2">
                  <input id="login-email" type="email" placeholder="Enter your registered email" class="flex-1 min-h-[48px] rounded-lg border border-outline-variant px-3.5 text-sm text-navy">
                  <button id="send-otp-btn" type="button" class="min-h-[48px] px-4 rounded-lg bg-navy text-on-navy text-xs font-bold shrink-0">Send Email OTP</button>
                </div>
                <div id="otp-boxes-wrap" class="flex flex-col gap-2">
                  <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-navy">Enter 6-digit Email OTP</span>
                    <span id="otp-attempts" class="text-xs font-semibold text-on-surface-variant">Attempts remaining: 2 of 3</span>
                  </div>
                  <div class="flex items-center gap-2">
                    <input type="text" maxlength="1" inputmode="numeric" aria-label="OTP digit 1" class="otp-box w-11 h-12 text-center rounded-lg border border-outline-variant text-base font-bold text-navy">
                    <input type="text" maxlength="1" inputmode="numeric" aria-label="OTP digit 2" class="otp-box w-11 h-12 text-center rounded-lg border border-outline-variant text-base font-bold text-navy">
                    <input type="text" maxlength="1" inputmode="numeric" aria-label="OTP digit 3" class="otp-box w-11 h-12 text-center rounded-lg border border-outline-variant text-base font-bold text-navy">
                    <input type="text" maxlength="1" inputmode="numeric" aria-label="OTP digit 4" class="otp-box w-11 h-12 text-center rounded-lg border border-outline-variant text-base font-bold text-navy">
                    <input type="text" maxlength="1" inputmode="numeric" aria-label="OTP digit 5" class="otp-box w-11 h-12 text-center rounded-lg border border-outline-variant text-base font-bold text-navy">
                    <input type="text" maxlength="1" inputmode="numeric" aria-label="OTP digit 6" class="otp-box w-11 h-12 text-center rounded-lg border border-outline-variant text-base font-bold text-navy">
                    <button id="verify-otp-btn" type="button" class="ml-2 min-h-[48px] px-4 rounded-lg bg-gold text-on-gold text-xs font-bold">Verify</button>
                  </div>
                </div>
              </div>

              <!-- Password Login -->
              <div id="pass-login-box" class="hidden flex flex-col gap-3">
                <input type="email" placeholder="Email address" class="min-h-[48px] rounded-lg border border-outline-variant px-3.5 text-sm text-navy">
                <input type="password" placeholder="Password" class="min-h-[48px] rounded-lg border border-outline-variant px-3.5 text-sm text-navy">
                <button type="button" class="self-start min-h-[44px] px-5 rounded-lg bg-navy text-on-navy text-xs font-bold">Sign In</button>
              </div>
            </div>
          </section>

          <!-- 3. Contact Details -->
          <section class="bg-surface-card border border-outline-variant rounded-xl p-6 flex flex-col gap-4 shadow-sm">
            <h2 class="font-headline text-lg font-bold text-navy">Contact Information</h2>
            <div class="grid grid-cols-2 gap-4">
              <div class="col-span-2">
                <label for="contact-name" class="text-xs font-bold text-navy block mb-1">Full Name *</label>
                <input id="contact-name" type="text" required value="Capt. Rajesh Nair" class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3.5 text-sm text-navy focus:border-navy focus:ring-gold">
                <p id="err-name" class="hidden text-xs text-error mt-1">Please enter your full name.</p>
              </div>
              <div>
                <label for="contact-email" class="text-xs font-bold text-navy block mb-1">Email Address *</label>
                <input id="contact-email" type="email" required value="rajesh.nair@example.in" class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3.5 text-sm text-navy focus:border-navy focus:ring-gold">
                <p id="err-email" class="hidden text-xs text-error mt-1">Enter a valid email address.</p>
              </div>
              <div>
                <label for="contact-mobile" class="text-xs font-bold text-navy block mb-1">Mobile Number (+91) *</label>
                <input id="contact-mobile" type="tel" maxlength="10" inputmode="numeric" required value="9876543210" class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3.5 text-sm text-navy focus:border-navy focus:ring-gold">
                <p id="err-mobile" class="hidden text-xs text-error mt-1">Enter a valid 10-digit Indian mobile number.</p>
              </div>
            </div>
          </section>

          <!-- 5. Saved Addresses (Logged-in Users) + 4. Delivery Address Form -->
          <section class="bg-surface-card border border-outline-variant rounded-xl p-6 flex flex-col gap-4 shadow-sm">
            <div class="flex items-center justify-between">
              <h2 class="font-headline text-lg font-bold text-navy">Delivery Address</h2>
              <button id="add-new-addr-btn" type="button" class="text-xs font-bold text-navy hover:text-gold-dark underline min-h-[44px]">+ Add New Address</button>
            </div>

            <!-- Saved Address Cards -->
            <div class="grid grid-cols-2 gap-3">
              <div data-addr-id="1" class="saved-addr-card rounded-xl border-2 border-gold bg-gold-soft/30 p-3.5 flex flex-col justify-between gap-2 cursor-pointer">
                <div class="flex items-center justify-between gap-2">
                  <span class="font-title text-sm font-bold text-navy">Capt. Rajesh Nair</span>
                  <div class="flex items-center gap-1">
                    <span class="px-2 py-0.5 rounded bg-navy text-on-navy text-[10px] font-semibold">Home</span>
                    <span class="px-2 py-0.5 rounded bg-gold text-on-gold text-[10px] font-bold">Default</span>
                  </div>
                </div>
                <p class="text-xs text-on-surface-variant leading-relaxed">Flat 402, Harbour View Residency, Willingdon Island, Kochi, Kerala — 682003</p>
                <div class="flex items-center justify-between text-xs pt-1">
                  <span class="font-semibold text-navy">+91 98765 43210</span>
                  <span class="font-bold text-navy">Selected</span>
                </div>
              </div>

              <div data-addr-id="2" class="saved-addr-card rounded-xl border border-outline-variant hover:border-navy bg-surface-card p-3.5 flex flex-col justify-between gap-2 cursor-pointer">
                <div class="flex items-center justify-between gap-2">
                  <span class="font-title text-sm font-bold text-navy">Capt. Rajesh Nair</span>
                  <span class="px-2 py-0.5 rounded bg-surface text-navy text-[10px] font-semibold">Office</span>
                </div>
                <p class="text-xs text-on-surface-variant leading-relaxed">Marine Operations Wing, Ballard Estate, Fort, Mumbai, Maharashtra — 400001</p>
                <div class="flex items-center justify-between text-xs pt-1">
                  <span class="font-semibold text-navy">+91 98765 43210</span>
                  <span class="font-semibold text-navy underline">Select</span>
                </div>
              </div>
            </div>

            <!-- Delivery Address Form -->
            <div id="delivery-address-form" class="border-t border-outline-variant pt-4 grid grid-cols-2 gap-4">
              <div>
                <label for="addr-pin" class="text-xs font-bold text-navy block mb-1">PIN Code *</label>
                <input id="addr-pin" type="text" maxlength="6" inputmode="numeric" value="682003" class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3.5 text-sm text-navy">
                <p id="pin-status-msg" class="text-xs text-rating-green font-semibold mt-1">Serviceable • Kochi, Kerala</p>
              </div>
              <div>
                <label for="addr-type" class="text-xs font-bold text-navy block mb-1">Address Type</label>
                <select id="addr-type" class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3.5 text-sm text-navy">
                  <option value="Home">Home</option>
                  <option value="Office">Office</option>
                  <option value="Other">Other</option>
                </select>
              </div>
              <div>
                <label for="addr-house" class="text-xs font-bold text-navy block mb-1">House / Flat No. *</label>
                <input id="addr-house" type="text" value="Flat 402, Harbour View Residency" class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3.5 text-sm text-navy">
              </div>
              <div>
                <label for="addr-street" class="text-xs font-bold text-navy block mb-1">Street / Area *</label>
                <input id="addr-street" type="text" value="Willingdon Island" class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3.5 text-sm text-navy">
              </div>
              <div>
                <label for="addr-city" class="text-xs font-bold text-navy block mb-1">City *</label>
                <input id="addr-city" type="text" value="Kochi" class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3.5 text-sm text-navy bg-surface">
              </div>
              <div>
                <label for="addr-state" class="text-xs font-bold text-navy block mb-1">State *</label>
                <input id="addr-state" type="text" value="Kerala" class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3.5 text-sm text-navy bg-surface">
              </div>
              <div class="col-span-2">
                <label for="addr-landmark" class="text-xs font-bold text-navy block mb-1">Landmark (Optional)</label>
                <input id="addr-landmark" type="text" placeholder="Near Port Trust Gate" class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3.5 text-sm text-navy">
              </div>
              <div class="col-span-2 flex items-center gap-2">
                <input id="save-addr-cb" type="checkbox" checked class="rounded text-navy focus:ring-gold w-5 h-5">
                <label for="save-addr-cb" class="text-xs font-medium text-navy">Save this address to my account</label>
              </div>
            </div>
          </section>

          <!-- 6. Billing & GST Invoice -->
          <section class="bg-surface-card border border-outline-variant rounded-xl p-6 flex flex-col gap-3 shadow-sm">
            <h2 class="font-headline text-lg font-bold text-navy">Billing &amp; GST Details</h2>
            <label class="flex items-center gap-2.5 text-sm text-navy cursor-pointer">
              <input id="billing-same-cb" type="checkbox" checked class="rounded text-navy focus:ring-gold w-5 h-5">
              <span>Billing address is the same as delivery address</span>
            </label>
            <div id="billing-extra-fields" class="hidden grid grid-cols-2 gap-3 pt-2">
              <input type="text" placeholder="Billing Street &amp; Area" class="col-span-2 min-h-[48px] rounded-lg border border-outline-variant px-3.5 text-sm text-navy">
              <input type="text" placeholder="Billing City" class="min-h-[48px] rounded-lg border border-outline-variant px-3.5 text-sm text-navy">
              <input type="text" placeholder="Billing PIN Code" maxlength="6" class="min-h-[48px] rounded-lg border border-outline-variant px-3.5 text-sm text-navy">
            </div>

            <label class="flex items-center gap-2.5 text-sm text-navy cursor-pointer pt-1">
              <input id="gst-toggle-cb" type="checkbox" class="rounded text-navy focus:ring-gold w-5 h-5">
              <span>I have a GST number (for GST Tax Invoice)</span>
            </label>
            <div id="gst-fields" class="hidden grid grid-cols-2 gap-3 pt-2">
              <input type="text" placeholder="Registered Business / Academy Name" class="min-h-[48px] rounded-lg border border-outline-variant px-3.5 text-sm text-navy">
              <input type="text" maxlength="15" placeholder="15-digit GSTIN (e.g. 07AAACR1234F1Z5)" class="min-h-[48px] rounded-lg border border-outline-variant px-3.5 text-sm text-navy uppercase">
            </div>
          </section>

          <!-- 7. Delivery Method -->
          <section class="bg-surface-card border border-outline-variant rounded-xl p-6 flex flex-col gap-3 shadow-sm">
            <h2 class="font-headline text-lg font-bold text-navy">Delivery Method</h2>
            <div class="grid grid-cols-2 gap-3" role="radiogroup" aria-label="Delivery Method">
              <label class="delivery-opt rounded-xl border-2 border-gold bg-gold-soft/30 p-4 flex items-start gap-3 cursor-pointer">
                <input type="radio" name="delivery_method" value="standard" data-fee="0" checked class="mt-0.5 text-navy focus:ring-gold">
                <div class="flex-1">
                  <div class="flex items-center justify-between">
                    <span class="font-title text-sm font-bold text-navy">Standard Delivery</span>
                    <span class="text-xs font-bold text-rating-green">Free</span>
                  </div>
                  <p class="text-xs text-on-surface-variant mt-1">Estimated delivery: 3–5 business days</p>
                </div>
              </label>

              <label class="delivery-opt rounded-xl border border-outline-variant hover:border-navy bg-surface-card p-4 flex items-start gap-3 cursor-pointer">
                <input type="radio" name="delivery_method" value="express" data-fee="149" class="mt-0.5 text-navy focus:ring-gold">
                <div class="flex-1">
                  <div class="flex items-center justify-between">
                    <span class="font-title text-sm font-bold text-navy">Express Air Dispatch</span>
                    <span class="text-xs font-bold text-navy tabular-nums">₹149</span>
                  </div>
                  <p class="text-xs text-on-surface-variant mt-1">Estimated delivery: 1–2 business days</p>
                </div>
              </label>
            </div>
          </section>

          <!-- 8. Payment Method (Razorpay Online + COD) -->
          <section class="bg-surface-card border border-outline-variant rounded-xl p-6 flex flex-col gap-3 shadow-sm">
            <h2 class="font-headline text-lg font-bold text-navy">Payment Method</h2>

            <label class="pay-opt rounded-xl border-2 border-gold bg-gold-soft/30 p-4 flex items-start gap-3 cursor-pointer">
              <input type="radio" name="payment_method" value="online" checked class="mt-1 text-navy focus:ring-gold">
              <div class="flex-1 flex flex-col gap-1.5">
                <div class="flex flex-wrap items-center justify-between gap-2">
                  <span class="font-title text-sm font-bold text-navy">Online Payment via Razorpay</span>
                  <div class="flex flex-wrap items-center gap-1.5 text-[10px] font-bold">
                    <span class="px-2 py-0.5 rounded bg-surface border border-outline-variant text-navy">UPI</span>
                    <span class="px-2 py-0.5 rounded bg-surface border border-outline-variant text-navy">Cards</span>
                    <span class="px-2 py-0.5 rounded bg-surface border border-outline-variant text-navy">Netbanking</span>
                    <span class="px-2 py-0.5 rounded bg-surface border border-outline-variant text-navy">Wallets</span>
                  </div>
                </div>
                <p class="text-xs text-on-surface-variant">You will be redirected to Razorpay&#39;s secure checkout modal to complete your payment.</p>
              </div>
            </label>

            <label id="cod-option-label" class="pay-opt rounded-xl border border-outline-variant hover:border-navy bg-surface-card p-4 flex items-start gap-3 cursor-pointer">
              <input id="cod-radio" type="radio" name="payment_method" value="cod" class="mt-1 text-navy focus:ring-gold">
              <div class="flex-1 flex flex-col gap-1">
                <div class="flex items-center justify-between">
                  <span class="font-title text-sm font-bold text-navy">Cash on Delivery (COD)</span>
                  <span id="cod-fee-badge" class="text-xs font-bold text-navy tabular-nums">₹49 COD Fee</span>
                </div>
                <p id="cod-desc" class="text-xs text-on-surface-variant">Pay when your order arrives at your doorstep.</p>
              </div>
            </label>
          </section>

          <!-- 9. Order Instructions (Expandable) -->
          <section class="bg-surface-card border border-outline-variant rounded-xl p-5 shadow-sm">
            <details>
              <summary class="font-title text-sm font-bold text-navy cursor-pointer list-none flex items-center justify-between">
                <span>Add Order Instructions (Optional)</span>
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">expand_more</span>
              </summary>
              <div class="mt-3 flex flex-col gap-1">
                <textarea id="order-notes" rows="2" maxlength="200" placeholder="Gate pass note, preferred delivery timing, or uniform packing note..." class="w-full rounded-lg border border-outline-variant p-3 text-sm text-navy"></textarea>
                <span id="notes-counter" class="text-[11px] text-on-surface-variant text-right tabular-nums">0 / 200 characters</span>
              </div>
            </details>
          </section>
        </div>

        <!-- Right Column (5 cols ~ 40%): Sticky Order Summary & Need Help -->
        <aside class="col-span-5 flex flex-col gap-5 sticky top-24">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-6 flex flex-col gap-4 shadow-sm">
            <div class="flex items-center justify-between border-b border-outline-variant pb-3">
              <h2 class="font-headline text-lg font-bold text-navy">Order Summary (2 Items)</h2>
              <a href="cart.php" class="text-xs font-semibold text-navy hover:text-gold-dark underline">Edit Cart</a>
            </div>

            <!-- Item Rows -->
            <div class="flex flex-col gap-3 border-b border-outline-variant pb-4">
              <div class="flex items-center gap-3">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Merchant Navy Captain Epaulettes" class="w-14 h-14 rounded-lg object-cover border border-outline-variant shrink-0">
                <div class="flex-1 min-w-0">
                  <p class="font-title text-xs font-bold text-navy truncate">Merchant Navy Captain Epaulettes</p>
                  <p class="text-[11px] text-on-surface-variant">Captain • Gold on Navy • Standard • Slip-on • Qty: 1</p>
                </div>
                <span class="font-headline text-sm font-bold text-navy tabular-nums">₹1,279</span>
              </div>
              <div class="flex items-center gap-3">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrDsluQrgRiFFJOLi5f2doui5h7CbyKm7yqQ643853dWYYiXide0BnpouieFDxCcKmft-DTcHZAiPTUOVaJmw_8oOKkAt3bDXgJfYwN1L4zTMVPaZRiHgm3Ejyd722I4IOvkgBWZPb273CxPhx5WNudNMEFz5lNPVqvMRwVklql5kxPNb4sV-5BthWmAuRM9uxveEbysfN3N5c_COqW5t-gUMShk4ihQirKUBASYeTfk1Cv_" alt="Brass Anchor Parade Belt" class="w-14 h-14 rounded-lg object-cover border border-outline-variant shrink-0">
                <div class="flex-1 min-w-0">
                  <p class="font-title text-xs font-bold text-navy truncate">Brass Anchor Parade Belt</p>
                  <p class="text-[11px] text-on-surface-variant">All Ranks • Black &amp; Brass • 34–38 in • Qty: 1</p>
                </div>
                <span class="font-headline text-sm font-bold text-navy tabular-nums">₹649</span>
              </div>
            </div>

            <!-- Applied Coupon Chip -->
            <div id="co-coupon-chip" class="hidden items-center justify-between bg-gold-soft border border-gold rounded-lg px-3 py-2 text-xs">
              <span class="font-bold text-navy">Coupon: UNIFORM10</span>
              <button type="button" id="co-remove-coupon" class="text-error font-semibold">Remove</button>
            </div>

            <!-- Breakdown -->
            <dl class="flex flex-col gap-2 text-sm">
              <div class="flex justify-between"><dt class="text-on-surface-variant">Subtotal</dt><dd class="font-semibold text-navy tabular-nums">₹1,928</dd></div>
              <div class="flex justify-between"><dt class="text-on-surface-variant">Product Discount</dt><dd class="font-semibold text-rating-green tabular-nums">-₹520</dd></div>
              <div class="flex justify-between"><dt class="text-on-surface-variant">Shipping</dt><dd id="co-ship-fee" class="font-semibold text-rating-green tabular-nums">Free</dd></div>
              <div id="co-cod-row" class="hidden flex justify-between"><dt class="text-on-surface-variant">COD Handling Fee</dt><dd class="font-semibold text-navy tabular-nums">₹49</dd></div>
              <div class="flex justify-between text-xs"><dt class="text-on-surface-variant">Included GST (CGST 6% + SGST 6%)</dt><dd class="text-on-surface-variant tabular-nums">₹207</dd></div>
            </dl>

            <div class="border-t border-b border-outline-variant py-3 flex items-center justify-between">
              <div>
                <span class="font-headline text-base font-bold text-navy block">Total Payable</span>
                <span class="text-xs font-semibold text-rating-green tabular-nums">Total Savings: ₹520</span>
              </div>
              <span id="co-final-total" class="font-headline text-2xl font-bold text-navy tabular-nums">₹1,928</span>
            </div>

            <button id="pay-now-btn" type="button" class="w-full min-h-[48px] px-5 py-3 rounded-lg bg-gold hover:bg-gold/90 text-on-gold font-title text-sm font-bold inline-flex items-center justify-center gap-2 shadow-sm transition-colors">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">lock</span>
              <span id="pay-btn-label">Pay ₹1,928 Securely</span>
            </button>

            <p class="text-[11px] text-on-surface-variant text-center leading-relaxed">
              By placing this order, you agree to our <a href="terms.php" class="text-navy underline font-semibold">Terms of Service</a> and <a href="privacy-policy.php" class="text-navy underline font-semibold">Privacy Policy</a>.
            </p>
          </div>

          <!-- 11. Need Help With Your Order? -->
          <div class="bg-surface-card border border-outline-variant rounded-xl p-5 flex flex-col gap-2.5 shadow-sm">
            <h3 class="font-headline text-sm font-bold text-navy">Need Help With Your Order?</h3>
            <p class="text-xs text-on-surface-variant">Reach our support desk for sizing, GST billing, or payment assistance.</p>
            <div class="flex items-center gap-3 pt-1">
              <a href="https://wa.me/919999999999?text=Hello%20RR%20Enterprises%2C%20checkout%20support." target="_blank" rel="noopener noreferrer" class="flex-1 min-h-[44px] px-3 py-2 rounded-lg bg-whatsapp text-on-whatsapp text-xs font-semibold inline-flex items-center justify-center gap-1.5">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chat</span>
                <span>WhatsApp</span>
              </a>
              <a href="mailto:support@rrenterprises.in" class="flex-1 min-h-[44px] px-3 py-2 rounded-lg border border-outline-variant text-navy text-xs font-semibold inline-flex items-center justify-center gap-1.5">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">mail</span>
                <span>Email Support</span>
              </a>
            </div>
          </div>
        </aside>
      </div>
    </main>

    <!-- Minimal Checkout Footer -->
    <footer class="bg-navy text-on-navy border-t border-gold/30 py-8 px-6">
      <div class="max-w-7xl mx-auto flex flex-col gap-5">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-on-navy/15 pb-5">
          <div class="flex items-center gap-4">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-10 w-auto object-contain rounded bg-surface-card p-0.5">
            <div>
              <p class="text-xs font-semibold text-gold">Secure server-validated payments &amp; GST Tax Invoice</p>
              <p class="text-xs text-on-navy/75">GSTIN: 07AAACR1234F1Z5 • support@rrenterprises.in • +91 99999 99999</p>
            </div>
          </div>
          <div class="flex flex-wrap items-center gap-4 text-xs text-on-navy/85">
            <a href="privacy-policy.php" class="hover:text-gold">Privacy Policy</a>
            <a href="terms.php" class="hover:text-gold">Terms</a>
            <a href="return-policy.php" class="hover:text-gold">Return &amp; Refund Policy</a>
            <a href="https://wa.me/919999999999" target="_blank" rel="noopener noreferrer" class="text-gold hover:underline">WhatsApp Support</a>
          </div>
        </div>
        <div class="flex flex-wrap items-center justify-between gap-4">
          <div class="flex flex-wrap items-center gap-2 text-[11px] font-semibold">
            <span class="px-2 py-1 rounded bg-navy-light border border-on-navy/15 text-on-navy">UPI</span>
            <span class="px-2 py-1 rounded bg-navy-light border border-on-navy/15 text-on-navy">Visa</span>
            <span class="px-2 py-1 rounded bg-navy-light border border-on-navy/15 text-on-navy">Mastercard</span>
            <span class="px-2 py-1 rounded bg-navy-light border border-on-navy/15 text-on-navy">RuPay</span>
            <span class="px-2 py-1 rounded bg-navy-light border border-on-navy/15 text-on-navy">Netbanking</span>
            <span class="px-2 py-1 rounded bg-navy-light border border-on-navy/15 text-gold">COD</span>
          </div>
          <p class="text-xs text-on-navy/70">© 2026 RR Enterprises. All rights reserved.</p>
        </div>
      </div>
    </footer>
  </div>

  <!-- 12. Razorpay Payment State Modal -->
  <div id="razorpay-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-navy/70" role="dialog" aria-modal="true" aria-labelledby="rzp-title">
    <div class="bg-surface-card rounded-2xl max-w-md w-full p-6 flex flex-col items-center text-center gap-4 shadow-xl">
      <div id="rzp-icon-wrap" class="w-14 h-14 rounded-full bg-gold-soft flex items-center justify-center text-navy">
        <span class="material-symbols-outlined text-[28px] animate-spin" aria-hidden="true">progress_activity</span>
      </div>
      <h2 id="rzp-title" class="font-headline text-lg font-bold text-navy">Processing Payment...</h2>
      <p id="rzp-desc" class="text-xs text-on-surface-variant">Verifying payment with Razorpay and confirming server-side stock.</p>
      <div id="rzp-actions" class="hidden flex items-center gap-3 w-full pt-2">
        <button id="rzp-retry-btn" type="button" class="flex-1 min-h-[44px] rounded-lg bg-gold text-on-gold font-bold text-xs">Retry Payment</button>
        <button id="rzp-close-btn" type="button" class="flex-1 min-h-[44px] rounded-lg border border-outline-variant text-navy font-semibold text-xs">Return to Checkout</button>
      </div>
    </div>
  </div>

  <script>
    (function () {
      var baseTotal = 1928;
      var shipFee = 0;
      var codFee = 0;
      var payMethod = 'online';

      function updateTotals() {
        var total = baseTotal + shipFee + codFee;
        document.getElementById('co-final-total').textContent = '₹' + total.toLocaleString('en-IN');
        document.getElementById('pay-btn-label').textContent = payMethod === 'online' ? ('Pay ₹' + total.toLocaleString('en-IN') + ' Securely') : 'Place Order';
      }

      // Login panel toggle
      document.getElementById('toggle-login-btn').addEventListener('click', function () {
        document.getElementById('login-panel').classList.toggle('hidden');
      });
      document.getElementById('tab-otp-login').addEventListener('click', function () {
        document.getElementById('otp-login-box').classList.remove('hidden');
        document.getElementById('pass-login-box').classList.add('hidden');
      });
      document.getElementById('tab-pass-login').addEventListener('click', function () {
        document.getElementById('pass-login-box').classList.remove('hidden');
        document.getElementById('otp-login-box').classList.add('hidden');
      });

      // PIN check
      document.getElementById('addr-pin').addEventListener('input', function () {
        var pin = this.value.trim();
        var msg = document.getElementById('pin-status-msg');
        var codRadio = document.getElementById('cod-radio');
        var codLabel = document.getElementById('cod-option-label');
        var codDesc = document.getElementById('cod-desc');

        if (!/^\d{6}$/.test(pin)) {
          msg.className = 'text-xs text-error font-semibold mt-1';
          msg.textContent = 'Please enter a valid 6-digit PIN code.';
        } else if (pin === '999999') {
          msg.className = 'text-xs text-error font-semibold mt-1';
          msg.textContent = 'Delivery is not serviceable for PIN 999999.';
        } else if (pin === '999998') {
          msg.className = 'text-xs text-rating-green font-semibold mt-1';
          msg.textContent = 'Serviceable (Online Payment Only)';
          codRadio.disabled = true;
          codLabel.classList.add('bg-surface', 'cursor-not-allowed');
          codDesc.textContent = 'COD is unavailable for this PIN code.';
        } else {
          msg.className = 'text-xs text-rating-green font-semibold mt-1';
          msg.textContent = 'Serviceable • Auto-detected City & State';
          codRadio.disabled = false;
          codLabel.classList.remove('bg-surface', 'cursor-not-allowed');
          codDesc.textContent = 'Pay when your order arrives at your doorstep.';
        }
      });

      // Billing & GST
      document.getElementById('billing-same-cb').addEventListener('change', function () {
        document.getElementById('billing-extra-fields').classList.toggle('hidden', this.checked);
      });
      document.getElementById('gst-toggle-cb').addEventListener('change', function () {
        document.getElementById('gst-fields').classList.toggle('hidden', !this.checked);
      });

      // Delivery method
      document.querySelectorAll('input[name="delivery_method"]').forEach(function (r) {
        r.addEventListener('change', function () {
          shipFee = Number(this.dataset.fee);
          document.getElementById('co-ship-fee').textContent = shipFee === 0 ? 'Free' : '₹' + shipFee;
          document.querySelectorAll('.delivery-opt').forEach(function (l) {
            l.classList.remove('border-2', 'border-gold', 'bg-gold-soft/30');
            l.classList.add('border', 'border-outline-variant', 'bg-surface-card');
          });
          this.closest('.delivery-opt').classList.add('border-2', 'border-gold', 'bg-gold-soft/30');
          updateTotals();
        });
      });

      // Payment method
      document.querySelectorAll('input[name="payment_method"]').forEach(function (r) {
        r.addEventListener('change', function () {
          payMethod = this.value;
          codFee = payMethod === 'cod' ? 49 : 0;
          document.getElementById('co-cod-row').classList.toggle('hidden', codFee === 0);
          document.querySelectorAll('.pay-opt').forEach(function (l) {
            l.classList.remove('border-2', 'border-gold', 'bg-gold-soft/30');
            l.classList.add('border', 'border-outline-variant', 'bg-surface-card');
          });
          this.closest('.pay-opt').classList.add('border-2', 'border-gold', 'bg-gold-soft/30');
          updateTotals();
        });
      });

      // Notes counter
      document.getElementById('order-notes').addEventListener('input', function () {
        document.getElementById('notes-counter').textContent = this.value.length + ' / 200 characters';
      });

      // Pay Now / Razorpay modal
      var rzpModal = document.getElementById('razorpay-modal');
      document.getElementById('pay-now-btn').addEventListener('click', function () {
        rzpModal.classList.remove('hidden');
        document.getElementById('rzp-actions').classList.remove('hidden');
        document.getElementById('rzp-title').textContent = payMethod === 'online' ? 'Razorpay Checkout Ready' : 'Confirming COD Order...';
        document.getElementById('rzp-desc').textContent = payMethod === 'online' ? 'Awaiting server-verified payment confirmation.' : 'Validating order and stock with server.';
      });
      document.getElementById('rzp-close-btn').addEventListener('click', function () { rzpModal.classList.add('hidden'); });
    })();
  </script>


</body></html>