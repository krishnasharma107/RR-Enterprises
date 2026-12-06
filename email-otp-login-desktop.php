<?php $pageTitle = 'Sign In — RR Enterprises'; ?>
<?php include __DIR__ . '/includes/storefront/head-shared-5.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[1024px] antialiased" data-stitch-vh="min-h-[1024px]===min-h-screen">
  <div class="min-h-[1024px] flex flex-col overflow-x-hidden" data-stitch-vh="min-h-[1024px]===min-h-screen">

    <!-- Simplified Header (Logo only, Back to Home, WhatsApp help icon; no search/mega-menu/promo) -->
    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm">
      <div class="max-w-7xl mx-auto px-6 py-3.5 flex items-center justify-between gap-4">
        <a href="index.php" aria-label="RR Enterprises Home" class="flex items-center shrink-0">
          <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-11 w-auto object-contain rounded">
        </a>

        <div class="flex items-center gap-3 shrink-0">
          <a href="index.php" class="inline-flex items-center gap-1.5 px-3 py-2 min-h-[44px] rounded-lg text-navy hover:bg-surface font-title text-xs font-semibold">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
            <span>Back to Home</span>
          </a>
          <a href="https://wa.me/919820000000?text=Hello%20RR%20Enterprises%2C%20I%20need%20help%20signing%20in." target="_blank" rel="noopener noreferrer" aria-label="WhatsApp Support" class="inline-flex items-center justify-center w-11 h-11 rounded-full bg-whatsapp text-on-whatsapp shadow-sm hover:opacity-90">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chat</span>
          </a>
        </div>
      </div>
    </header>

    <!-- Interactive State Preview Bar (for reviewing all requested login states & OTP email template) -->
    <div class="bg-surface-card border-b border-outline-variant">
      <div class="max-w-7xl mx-auto px-6 py-2.5 flex items-center justify-between gap-3 flex-wrap">
        <div class="flex items-center gap-2 flex-wrap">
          <span class="text-xs font-bold text-on-surface-variant uppercase tracking-wide mr-1">Preview State:</span>
          <button type="button" data-state="email" class="state-pill px-3 py-1.5 min-h-[36px] rounded-lg bg-navy text-on-navy text-xs font-semibold">Email Entry</button>
          <button type="button" data-state="sending" class="state-pill px-3 py-1.5 min-h-[36px] rounded-lg bg-surface text-navy border border-outline-variant text-xs font-semibold">Sending OTP</button>
          <button type="button" data-state="otp" class="state-pill px-3 py-1.5 min-h-[36px] rounded-lg bg-surface text-navy border border-outline-variant text-xs font-semibold">OTP Verify</button>
          <button type="button" data-state="verifying" class="state-pill px-3 py-1.5 min-h-[36px] rounded-lg bg-surface text-navy border border-outline-variant text-xs font-semibold">Verifying</button>
          <button type="button" data-state="invalid-email" class="state-pill px-3 py-1.5 min-h-[36px] rounded-lg bg-surface text-navy border border-outline-variant text-xs font-semibold">Invalid Email</button>
          <button type="button" data-state="wrong-code" class="state-pill px-3 py-1.5 min-h-[36px] rounded-lg bg-surface text-navy border border-outline-variant text-xs font-semibold">Wrong Code</button>
          <button type="button" data-state="expired-code" class="state-pill px-3 py-1.5 min-h-[36px] rounded-lg bg-surface text-navy border border-outline-variant text-xs font-semibold">Expired Code</button>
          <button type="button" data-state="rate-limit" class="state-pill px-3 py-1.5 min-h-[36px] rounded-lg bg-surface text-navy border border-outline-variant text-xs font-semibold">Rate Limit</button>
          <button type="button" data-state="new-customer" class="state-pill px-3 py-1.5 min-h-[36px] rounded-lg bg-surface text-navy border border-outline-variant text-xs font-semibold">New Customer</button>
          <button type="button" data-state="password" class="state-pill px-3 py-1.5 min-h-[36px] rounded-lg bg-surface text-navy border border-outline-variant text-xs font-semibold">Password Login</button>
          <button type="button" data-state="wrong-password" class="state-pill px-3 py-1.5 min-h-[36px] rounded-lg bg-surface text-navy border border-outline-variant text-xs font-semibold">Wrong Password</button>
          <button type="button" data-state="forgot" class="state-pill px-3 py-1.5 min-h-[36px] rounded-lg bg-surface text-navy border border-outline-variant text-xs font-semibold">Forgot Password</button>
          <button type="button" data-state="email-failure" class="state-pill px-3 py-1.5 min-h-[36px] rounded-lg bg-surface text-navy border border-outline-variant text-xs font-semibold">Email Failure</button>
          <button type="button" data-state="network-error" class="state-pill px-3 py-1.5 min-h-[36px] rounded-lg bg-surface text-navy border border-outline-variant text-xs font-semibold">Network Error</button>
          <button type="button" data-state="session-expired" class="state-pill px-3 py-1.5 min-h-[36px] rounded-lg bg-surface text-navy border border-outline-variant text-xs font-semibold">Session Expired</button>
          <button type="button" data-state="success" class="state-pill px-3 py-1.5 min-h-[36px] rounded-lg bg-surface text-navy border border-outline-variant text-xs font-semibold">Success</button>
          <button type="button" data-state="email-template" class="state-pill px-3 py-1.5 min-h-[36px] rounded-lg bg-gold-soft text-navy border border-gold text-xs font-bold">OTP Email Template</button>
        </div>
        <label class="inline-flex items-center gap-2 text-xs font-semibold text-navy cursor-pointer min-h-[36px]">
          <input type="checkbox" id="toggle-from-checkout" class="rounded border-outline-variant text-gold focus:ring-gold">
          <span>From Checkout</span>
        </label>
      </div>
    </div>

    <!-- Main Two-Column Auth Layout -->
    <main class="flex-1 max-w-7xl mx-auto w-full px-6 py-10 grid grid-cols-12 gap-10 items-stretch">

      <!-- Left Column: Deep Navy Panel with Logo, Uniform Accessories Photo, Welcome & Account Benefits -->
      <section class="col-span-6 bg-navy text-on-navy rounded-xl overflow-hidden shadow-md flex flex-col justify-between border border-navy-light">
        <div class="relative h-56 w-full overflow-hidden">
          <img src="https://lh3.googleusercontent.com/aida/ALJJyrAMLcAMuFE6A7ScTJG5s8k6kx5LbctbYJ1kCmvl753LbTXh8hUbIhf9K5wh4SU4A7vqPby8qbGgpXVPd7lMH-YlrAIoIRX9kPOlCq3u-gFkYQ8mN-GXKyIAuB5S1ddGmEClGH6FppyVk2thN1f6FmQE21EDgOXoxCKe1EM5Xcz2P1Ap29sVfRVQTh6AcjZ-3FzQpybwJcj-pnfFH03pXnASJdW_u04_cc-cORKBFiKN_DL3VxZCY0ukKWas" alt="RR Enterprises uniform accessories collection" class="w-full h-full object-cover">
          <div class="absolute inset-0 bg-gradient-to-t from-navy via-navy/70 to-navy/30"></div>
          <div class="absolute bottom-4 left-8 right-8 flex items-center justify-between gap-4">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-12 w-auto object-contain rounded bg-surface-card p-1">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-navy-light/90 border border-gold/50 text-gold text-xs font-semibold">
              <span class="material-symbols-outlined text-[15px]" aria-hidden="true">verified_user</span>
              <span>Secure Account Access</span>
            </span>
          </div>
        </div>

        <div class="p-8 flex flex-col gap-6 flex-1 justify-between">
          <div class="flex flex-col gap-2">
            <div class="inline-flex items-center gap-2 text-gold text-xs font-bold uppercase tracking-wider">
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">shield_lock</span>
              <span>RR Enterprises Member Portal</span>
            </div>
            <h1 class="font-headline text-2xl font-bold text-on-navy text-balance">Welcome to RR Enterprises</h1>
            <p class="text-sm text-on-navy/80 text-pretty max-w-prose">Sign in to manage your orders, wishlist and shopping experience.</p>
          </div>

          <!-- Account Benefits (Compact, outline icons with gold accents) -->
          <div class="border-t border-navy-light pt-6 flex flex-col gap-3">
            <h2 class="font-title text-xs font-bold uppercase tracking-wider text-gold">Why Sign In</h2>
            <div class="grid grid-cols-2 gap-3">
              <div class="flex items-center gap-2.5 p-3 rounded-lg bg-navy-light/60 border border-navy-light">
                <span class="material-symbols-outlined text-gold text-[20px] shrink-0" aria-hidden="true">local_shipping</span>
                <span class="text-xs font-medium text-on-navy">Track Your Orders</span>
              </div>
              <div class="flex items-center gap-2.5 p-3 rounded-lg bg-navy-light/60 border border-navy-light">
                <span class="material-symbols-outlined text-gold text-[20px] shrink-0" aria-hidden="true">history</span>
                <span class="text-xs font-medium text-on-navy">Order History</span>
              </div>
              <div class="flex items-center gap-2.5 p-3 rounded-lg bg-navy-light/60 border border-navy-light">
                <span class="material-symbols-outlined text-gold text-[20px] shrink-0" aria-hidden="true">receipt_long</span>
                <span class="text-xs font-medium text-on-navy">Download GST Invoices</span>
              </div>
              <div class="flex items-center gap-2.5 p-3 rounded-lg bg-navy-light/60 border border-navy-light">
                <span class="material-symbols-outlined text-gold text-[20px] shrink-0" aria-hidden="true">favorite</span>
                <span class="text-xs font-medium text-on-navy">Save Favourite Products</span>
              </div>
              <div class="flex items-center gap-2.5 p-3 rounded-lg bg-navy-light/60 border border-navy-light">
                <span class="material-symbols-outlined text-gold text-[20px] shrink-0" aria-hidden="true">location_on</span>
                <span class="text-xs font-medium text-on-navy">Manage Addresses</span>
              </div>
              <div class="flex items-center gap-2.5 p-3 rounded-lg bg-navy-light/60 border border-navy-light">
                <span class="material-symbols-outlined text-gold text-[20px] shrink-0" aria-hidden="true">bolt</span>
                <span class="text-xs font-medium text-on-navy">Faster Checkout</span>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Right Column: White Auth Card (~440px wide) or Email Template Preview -->
      <section class="col-span-6 flex items-center justify-center">
        <div id="auth-card-container" class="w-full max-w-[440px] bg-surface-card border border-outline-variant rounded-xl p-7 shadow-sm flex flex-col gap-5">

          <!-- Session Expired Banner (shown when state = session-expired) -->
          <div id="banner-session-expired" class="hidden rounded-lg bg-amber/10 border border-amber/40 px-3.5 py-2.5 flex items-start gap-2.5 text-xs text-navy" role="alert">
            <span class="material-symbols-outlined text-amber text-[18px] shrink-0" aria-hidden="true">schedule</span>
            <div>
              <p class="font-bold">Your session has expired.</p>
              <p class="text-on-surface-variant">Please sign in again to continue managing your orders.</p>
            </div>
          </div>

          <!-- Global Delivery / Network Error Banner -->
          <div id="banner-global-error" class="hidden rounded-lg bg-error/10 border border-error/40 px-3.5 py-2.5 flex items-start gap-2.5 text-xs text-error" role="alert">
            <span class="material-symbols-outlined text-error text-[18px] shrink-0" aria-hidden="true">error_outline</span>
            <div class="flex-1">
              <p id="banner-global-error-title" class="font-bold">Email delivery failed</p>
              <p id="banner-global-error-msg">We could not send the verification code right now. Please try again in a moment.</p>
            </div>
          </div>

          <!-- VIEW 1: Email Entry (Default) -->
          <div id="view-email" class="flex flex-col gap-4">
            <div class="flex items-start gap-3">
              <div class="w-10 h-10 rounded-lg bg-gold-soft flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-navy text-[22px]" aria-hidden="true">lock</span>
              </div>
              <div>
                <h2 class="font-headline text-xl font-bold text-navy">Welcome to RR Enterprises</h2>
                <p class="text-xs text-on-surface-variant mt-0.5">Sign in to manage your orders, wishlist and shopping experience.</p>
              </div>
            </div>

            <form id="form-email" class="flex flex-col gap-3.5" novalidate>
              <div class="flex flex-col gap-1.5">
                <label for="login-email" class="text-xs font-semibold text-navy">Email Address</label>
                <div class="relative">
                  <span class="material-symbols-outlined text-on-surface-variant text-[20px] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">mail</span>
                  <input id="login-email" type="email" autocomplete="email" required value="rajesh.nair@example.in" placeholder="Enter your email address" class="w-full min-h-[48px] pl-11 pr-3.5 rounded-lg border border-outline-variant text-sm text-navy focus:border-gold focus:ring-gold">
                </div>
                <p id="email-error-msg" class="hidden text-xs font-medium text-error">Please enter a valid email address (e.g., name@domain.com).</p>
                <p class="text-xs text-on-surface-variant">We&#39;ll send a verification code to your email address.</p>
              </div>

              <button id="btn-send-otp" type="submit" class="w-full min-h-[48px] px-4 rounded-lg bg-gold text-on-gold font-title text-sm font-bold hover:opacity-95 flex items-center justify-center gap-2">
                <span id="send-otp-spinner" class="hidden w-4 h-4 border-2 border-navy border-t-transparent rounded-full animate-spin" aria-hidden="true"></span>
                <span id="send-otp-label">Send OTP</span>
              </button>

              <!-- Continue as Guest (visible when coming from Checkout) -->
              <a id="btn-continue-guest" href="checkout.php?guest=1" class="hidden w-full min-h-[44px] px-4 rounded-lg border border-navy text-navy font-title text-xs font-bold hover:bg-surface flex items-center justify-center gap-1.5">
                <span>Continue as Guest</span>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
              </a>
            </form>

            <div class="flex items-center justify-between pt-1">
              <button type="button" id="link-to-password" class="text-xs font-bold text-navy hover:text-gold-dark underline min-h-[44px]">Login with Password</button>
              <span class="text-xs text-on-surface-variant">Email OTP only</span>
            </div>

            <p class="text-[11px] text-on-surface-variant leading-relaxed border-t border-outline-variant pt-3">
              By continuing, you agree to RR Enterprises&#39; <a href="terms.php" class="text-navy font-semibold underline">Terms and Conditions</a> and <a href="privacy.php" class="text-navy font-semibold underline">Privacy Policy</a>.
            </p>
          </div>

          <!-- VIEW 2: OTP Verification -->
          <div id="view-otp" class="hidden flex flex-col gap-4">
            <div class="flex items-center justify-between gap-2">
              <button type="button" id="btn-otp-back" class="inline-flex items-center gap-1 text-xs font-bold text-navy hover:text-gold-dark min-h-[44px]">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                <span>Back</span>
              </button>
              <span class="text-xs font-semibold text-on-surface-variant tabular-nums">Code valid for 10 minutes</span>
            </div>

            <div>
              <h2 class="font-headline text-xl font-bold text-navy">Verify Your Email</h2>
              <p class="text-xs text-on-surface-variant mt-1">
                Enter the 6-digit verification code sent to your email address.
              </p>
              <div class="mt-2 inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-surface border border-outline-variant text-xs">
                <span id="otp-masked-email" class="font-semibold text-navy">r***r@example.in</span>
                <button type="button" id="btn-change-email" class="font-bold text-gold-dark underline">Change Email</button>
              </div>
            </div>

            <!-- Rate Limit / Wrong Code / Expired Code Alert -->
            <div id="otp-alert-box" class="hidden rounded-lg bg-error/10 border border-error/40 px-3.5 py-2.5 flex items-start gap-2 text-xs text-error" role="alert">
              <span class="material-symbols-outlined text-[18px] shrink-0" aria-hidden="true">error</span>
              <div>
                <p id="otp-alert-title" class="font-bold">Incorrect verification code</p>
                <p id="otp-alert-desc">Please check the 6-digit code and try again.</p>
              </div>
            </div>

            <form id="form-otp" class="flex flex-col gap-3.5" novalidate>
              <div class="flex items-center justify-between text-xs">
                <span class="font-semibold text-navy">6-Digit Code</span>
                <span id="otp-attempts-label" class="font-semibold text-on-surface-variant tabular-nums">Attempts remaining: 2 of 3</span>
              </div>

              <div id="otp-boxes" class="grid grid-cols-6 gap-2">
                <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]*" autocomplete="one-time-code" aria-label="Digit 1" class="otp-digit h-12 text-center rounded-lg border border-outline-variant text-base font-bold text-navy focus:border-gold focus:ring-gold tabular-nums">
                <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]*" aria-label="Digit 2" class="otp-digit h-12 text-center rounded-lg border border-outline-variant text-base font-bold text-navy focus:border-gold focus:ring-gold tabular-nums">
                <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]*" aria-label="Digit 3" class="otp-digit h-12 text-center rounded-lg border border-outline-variant text-base font-bold text-navy focus:border-gold focus:ring-gold tabular-nums">
                <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]*" aria-label="Digit 4" class="otp-digit h-12 text-center rounded-lg border border-outline-variant text-base font-bold text-navy focus:border-gold focus:ring-gold tabular-nums">
                <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]*" aria-label="Digit 5" class="otp-digit h-12 text-center rounded-lg border border-outline-variant text-base font-bold text-navy focus:border-gold focus:ring-gold tabular-nums">
                <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]*" aria-label="Digit 6" class="otp-digit h-12 text-center rounded-lg border border-outline-variant text-base font-bold text-navy focus:border-gold focus:ring-gold tabular-nums">
              </div>

              <button id="btn-verify-otp" type="submit" class="w-full min-h-[48px] px-4 rounded-lg bg-gold text-on-gold font-title text-sm font-bold hover:opacity-95 flex items-center justify-center gap-2">
                <span id="verify-otp-spinner" class="hidden w-4 h-4 border-2 border-navy border-t-transparent rounded-full animate-spin" aria-hidden="true"></span>
                <span id="verify-otp-label">Verify and Continue</span>
              </button>
            </form>

            <div class="flex items-center justify-between text-xs pt-1">
              <span id="resend-countdown-text" class="text-on-surface-variant tabular-nums">Resend available in 00:30</span>
              <button type="button" id="btn-resend-otp" disabled class="font-bold text-on-surface-variant opacity-50 cursor-not-allowed min-h-[44px]">Resend Code</button>
            </div>

            <div class="rounded-lg bg-surface border border-outline-variant px-3.5 py-2.5 flex items-center gap-2 text-xs text-on-surface-variant">
              <span class="material-symbols-outlined text-navy text-[16px] shrink-0" aria-hidden="true">security</span>
              <span>Never share your verification code with anyone.</span>
            </div>
          </div>

          <!-- VIEW 3: New Customer Optional Details -->
          <div id="view-new-customer" class="hidden flex flex-col gap-4">
            <div>
              <span class="inline-flex items-center gap-1 text-xs font-bold text-success mb-1">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">check_circle</span>
                <span>Email Verified</span>
              </span>
              <h2 class="font-headline text-xl font-bold text-navy">Complete Your Profile</h2>
              <p class="text-xs text-on-surface-variant mt-0.5">Optional details to speed up your future deliveries and GST invoices.</p>
            </div>

            <form id="form-new-customer" class="flex flex-col gap-3.5" novalidate>
              <div class="flex flex-col gap-1">
                <label for="new-full-name" class="text-xs font-semibold text-navy">Full Name (Optional)</label>
                <input id="new-full-name" type="text" placeholder="e.g., Capt. Vikram Singh" class="w-full min-h-[48px] px-3.5 rounded-lg border border-outline-variant text-sm text-navy focus:border-gold focus:ring-gold">
              </div>
              <div class="flex flex-col gap-1">
                <label for="new-mobile" class="text-xs font-semibold text-navy">Mobile Number (Optional)</label>
                <input id="new-mobile" type="tel" inputmode="numeric" maxlength="10" placeholder="10-digit mobile number for delivery updates" class="w-full min-h-[48px] px-3.5 rounded-lg border border-outline-variant text-sm text-navy focus:border-gold focus:ring-gold">
              </div>
              <button type="submit" class="w-full min-h-[48px] px-4 rounded-lg bg-gold text-on-gold font-title text-sm font-bold hover:opacity-95">Save and Continue</button>
              <button type="button" id="btn-complete-later" class="w-full min-h-[44px] text-xs font-bold text-navy underline">Complete later</button>
            </form>
          </div>

          <!-- VIEW 4: Password Login Alternative -->
          <div id="view-password" class="hidden flex flex-col gap-4">
            <div>
              <h2 class="font-headline text-xl font-bold text-navy">Login with Password</h2>
              <p class="text-xs text-on-surface-variant mt-0.5">Enter your registered email and account password.</p>
            </div>

            <div id="password-error-box" class="hidden rounded-lg bg-error/10 border border-error/40 px-3.5 py-2.5 flex items-start gap-2 text-xs text-error" role="alert">
              <span class="material-symbols-outlined text-[18px] shrink-0" aria-hidden="true">error</span>
              <span>Invalid email or password. Please check your credentials and try again.</span>
            </div>

            <form id="form-password" class="flex flex-col gap-3.5" novalidate>
              <div class="flex flex-col gap-1">
                <label for="pw-email" class="text-xs font-semibold text-navy">Email Address</label>
                <input id="pw-email" type="email" value="rajesh.nair@example.in" placeholder="Enter your email address" class="w-full min-h-[48px] px-3.5 rounded-lg border border-outline-variant text-sm text-navy focus:border-gold focus:ring-gold">
              </div>

              <div class="flex flex-col gap-1">
                <label for="pw-input" class="text-xs font-semibold text-navy">Password</label>
                <div class="relative">
                  <input id="pw-input" type="password" value="••••••••••" placeholder="Enter your password" class="w-full min-h-[48px] pl-3.5 pr-12 rounded-lg border border-outline-variant text-sm text-navy focus:border-gold focus:ring-gold">
                  <button type="button" id="toggle-pw-visibility" aria-label="Show password" class="absolute right-2 top-1/2 -translate-y-1/2 w-10 h-10 flex items-center justify-center text-on-surface-variant hover:text-navy">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">visibility</span>
                  </button>
                </div>
              </div>

              <div class="flex items-center justify-between gap-2">
                <label class="inline-flex items-center gap-2 text-xs font-medium text-navy cursor-pointer min-h-[44px]">
                  <input type="checkbox" checked class="rounded border-outline-variant text-gold focus:ring-gold">
                  <span>Remember Me</span>
                </label>
                <button type="button" id="link-forgot-pw" class="text-xs font-bold text-navy hover:text-gold-dark underline min-h-[44px]">Forgot Password?</button>
              </div>

              <button type="submit" class="w-full min-h-[48px] px-4 rounded-lg bg-gold text-on-gold font-title text-sm font-bold hover:opacity-95">Login</button>
            </form>

            <button type="button" id="link-back-to-otp" class="w-full min-h-[44px] rounded-lg border border-outline-variant text-navy font-title text-xs font-bold hover:bg-surface">
              Back to Email OTP Login
            </button>
          </div>

          <!-- VIEW 5: Forgot Password -->
          <div id="view-forgot" class="hidden flex flex-col gap-4">
            <div class="flex items-center justify-between">
              <button type="button" id="btn-forgot-back" class="inline-flex items-center gap-1 text-xs font-bold text-navy hover:text-gold-dark min-h-[44px]">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                <span>Back to Login</span>
              </button>
            </div>

            <div>
              <h2 class="font-headline text-xl font-bold text-navy">Reset Password</h2>
              <p class="text-xs text-on-surface-variant mt-0.5">Verify your email with a 6-digit code and set a new password.</p>
            </div>

            <form id="form-forgot" class="flex flex-col gap-3" novalidate>
              <div class="flex gap-2">
                <input type="email" value="rajesh.nair@example.in" aria-label="Registered Email" placeholder="Registered email" class="flex-1 min-h-[48px] px-3.5 rounded-lg border border-outline-variant text-sm text-navy focus:border-gold focus:ring-gold">
                <button type="button" class="min-h-[48px] px-3.5 rounded-lg bg-navy text-on-navy text-xs font-bold shrink-0">Send Code</button>
              </div>

              <div class="flex flex-col gap-1">
                <span class="text-xs font-semibold text-navy">6-Digit OTP</span>
                <div class="grid grid-cols-6 gap-1.5">
                  <input type="text" maxlength="1" inputmode="numeric" aria-label="Reset OTP 1" class="h-11 text-center rounded-lg border border-outline-variant text-sm font-bold text-navy">
                  <input type="text" maxlength="1" inputmode="numeric" aria-label="Reset OTP 2" class="h-11 text-center rounded-lg border border-outline-variant text-sm font-bold text-navy">
                  <input type="text" maxlength="1" inputmode="numeric" aria-label="Reset OTP 3" class="h-11 text-center rounded-lg border border-outline-variant text-sm font-bold text-navy">
                  <input type="text" maxlength="1" inputmode="numeric" aria-label="Reset OTP 4" class="h-11 text-center rounded-lg border border-outline-variant text-sm font-bold text-navy">
                  <input type="text" maxlength="1" inputmode="numeric" aria-label="Reset OTP 5" class="h-11 text-center rounded-lg border border-outline-variant text-sm font-bold text-navy">
                  <input type="text" maxlength="1" inputmode="numeric" aria-label="Reset OTP 6" class="h-11 text-center rounded-lg border border-outline-variant text-sm font-bold text-navy">
                </div>
              </div>

              <div class="flex flex-col gap-1">
                <label for="reset-new-pw" class="text-xs font-semibold text-navy">New Password</label>
                <div class="relative">
                  <input id="reset-new-pw" type="password" placeholder="Create new password" class="w-full min-h-[48px] pl-3.5 pr-12 rounded-lg border border-outline-variant text-sm text-navy focus:border-gold focus:ring-gold">
                  <button type="button" class="toggle-reset-pw absolute right-2 top-1/2 -translate-y-1/2 w-10 h-10 flex items-center justify-center text-on-surface-variant" aria-label="Show new password">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">visibility</span>
                  </button>
                </div>
              </div>

              <div class="flex flex-col gap-1">
                <label for="reset-confirm-pw" class="text-xs font-semibold text-navy">Confirm Password</label>
                <div class="relative">
                  <input id="reset-confirm-pw" type="password" placeholder="Re-enter new password" class="w-full min-h-[48px] pl-3.5 pr-12 rounded-lg border border-outline-variant text-sm text-navy focus:border-gold focus:ring-gold">
                  <button type="button" class="toggle-reset-pw absolute right-2 top-1/2 -translate-y-1/2 w-10 h-10 flex items-center justify-center text-on-surface-variant" aria-label="Show confirm password">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">visibility</span>
                  </button>
                </div>
              </div>

              <!-- Password Requirements Checklist -->
              <ul class="rounded-lg bg-surface border border-outline-variant p-3 flex flex-col gap-1.5 text-xs text-on-surface-variant">
                <li class="flex items-center gap-2 text-success font-medium">
                  <span class="material-symbols-outlined text-[15px]" aria-hidden="true">check_circle</span>
                  <span>At least 8 characters</span>
                </li>
                <li class="flex items-center gap-2">
                  <span class="material-symbols-outlined text-[15px]" aria-hidden="true">radio_button_unchecked</span>
                  <span>Includes uppercase, lowercase and a number</span>
                </li>
                <li class="flex items-center gap-2">
                  <span class="material-symbols-outlined text-[15px]" aria-hidden="true">radio_button_unchecked</span>
                  <span>Includes one special character (!@#$%)</span>
                </li>
              </ul>

              <button type="submit" class="w-full min-h-[48px] px-4 rounded-lg bg-gold text-on-gold font-title text-sm font-bold hover:opacity-95">Reset Password</button>
            </form>
          </div>

          <!-- VIEW 6: Success -->
          <div id="view-success" class="hidden py-4 flex flex-col items-center text-center gap-4">
            <div class="w-14 h-14 rounded-full bg-success/15 text-success flex items-center justify-center">
              <span class="material-symbols-outlined text-[32px]" aria-hidden="true">check_circle</span>
            </div>
            <div>
              <h2 class="font-headline text-xl font-bold text-navy">You&#39;re Successfully Signed In</h2>
              <p class="text-xs text-on-surface-variant mt-1">Redirecting you to your RR Enterprises account...</p>
            </div>
            <div class="inline-flex items-center gap-2 text-xs font-semibold text-navy">
              <span class="w-4 h-4 border-2 border-gold border-t-transparent rounded-full animate-spin" aria-hidden="true"></span>
              <span>Preparing your dashboard</span>
            </div>
            <a href="account.php" class="w-full min-h-[48px] px-4 rounded-lg bg-gold text-on-gold font-title text-sm font-bold hover:opacity-95 flex items-center justify-center">Continue</a>
          </div>

          <!-- VIEW 7: OTP Email Template Preview -->
          <div id="view-email-template" class="hidden flex flex-col gap-3">
            <div class="flex items-center justify-between">
              <span class="text-xs font-bold text-navy uppercase tracking-wide">OTP Email Template</span>
              <span class="text-[11px] font-semibold text-on-surface-variant">Transactional Email</span>
            </div>
            <div class="rounded-xl border border-outline-variant overflow-hidden bg-surface-card shadow-sm">
              <!-- Navy header with RR Enterprises logo -->
              <div class="bg-navy px-5 py-4 flex items-center justify-between">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-10 w-auto object-contain rounded bg-surface-card p-1">
                <span class="text-[11px] font-semibold text-gold">Account Security</span>
              </div>
              <div class="p-5 flex flex-col gap-3.5 text-left">
                <h3 class="font-headline text-lg font-bold text-navy">Verify your email</h3>
                <p class="text-xs text-on-surface-variant leading-relaxed">
                  Use the 6-digit verification code below to sign in to your RR Enterprises account.
                </p>
                <!-- Large 6-digit code box with gold border -->
                <div class="rounded-xl border-2 border-gold bg-gold-soft/40 py-4 px-3 text-center">
                  <div class="font-headline text-2xl font-bold tracking-widest text-navy tabular-nums">4 8 2 9 1 0</div>
                </div>
                <p class="text-xs font-semibold text-navy">This code expires in 10 minutes.</p>
                <!-- Security warning -->
                <div class="rounded-lg bg-surface border border-outline-variant p-3 flex items-start gap-2 text-xs text-navy">
                  <span class="material-symbols-outlined text-error text-[16px] shrink-0" aria-hidden="true">warning</span>
                  <span>Never share this code. RR Enterprises will never ask for it.</span>
                </div>
                <div class="border-t border-outline-variant pt-3 text-[11px] text-on-surface-variant">
                  Need help? Contact support at <a href="mailto:support@rrenterprises.in" class="text-navy font-semibold underline">support@rrenterprises.in</a> or WhatsApp +91 98200 00000.
                </div>
              </div>
            </div>
          </div>

          <!-- Having Trouble Signing In? Support Links -->
          <div class="border-t border-outline-variant pt-4 flex flex-col gap-2">
            <p class="text-xs font-bold text-navy">Having Trouble Signing In?</p>
            <div class="flex flex-wrap items-center gap-4 text-xs font-semibold">
              <a href="mailto:support@rrenterprises.in" class="inline-flex items-center gap-1 text-navy hover:text-gold-dark underline">
                <span class="material-symbols-outlined text-[15px]" aria-hidden="true">mail</span>
                <span>Email Support</span>
              </a>
              <a href="https://wa.me/919820000000" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-whatsapp hover:opacity-80 underline">
                <span class="material-symbols-outlined text-[15px]" aria-hidden="true">chat</span>
                <span>WhatsApp Support</span>
              </a>
              <a href="contact.php" class="inline-flex items-center gap-1 text-navy hover:text-gold-dark underline">
                <span class="material-symbols-outlined text-[15px]" aria-hidden="true">support_agent</span>
                <span>Contact Us</span>
              </a>
            </div>
          </div>

        </div>
      </section>
    </main>

    <!-- Minimal Footer -->
    <footer class="bg-navy text-on-navy border-t border-navy-light mt-auto">
      <div class="max-w-7xl mx-auto px-6 py-5 flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-3">
          <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-8 w-auto object-contain rounded bg-surface-card p-0.5">
          <span class="text-xs text-on-navy/75">© 2026 RR Enterprises. All rights reserved.</span>
        </div>
        <nav aria-label="Footer Legal Links" class="flex items-center gap-5 text-xs font-medium text-on-navy/85">
          <a href="privacy.php" class="hover:text-gold">Privacy Policy</a>
          <a href="terms.php" class="hover:text-gold">Terms and Conditions</a>
          <a href="contact.php" class="hover:text-gold">Customer Support</a>
        </nav>
      </div>
    </footer>

  </div>

  <script>
    (function () {
      var views = {
        email: document.getElementById('view-email'),
        otp: document.getElementById('view-otp'),
        newCustomer: document.getElementById('view-new-customer'),
        password: document.getElementById('view-password'),
        forgot: document.getElementById('view-forgot'),
        success: document.getElementById('view-success'),
        emailTemplate: document.getElementById('view-email-template'),
      };

      var bannerSession = document.getElementById('banner-session-expired');
      var bannerGlobal = document.getElementById('banner-global-error');
      var bannerGlobalTitle = document.getElementById('banner-global-error-title');
      var bannerGlobalMsg = document.getElementById('banner-global-error-msg');
      var emailErrorMsg = document.getElementById('email-error-msg');
      var sendOtpSpinner = document.getElementById('send-otp-spinner');
      var sendOtpLabel = document.getElementById('send-otp-label');
      var verifyOtpSpinner = document.getElementById('verify-otp-spinner');
      var verifyOtpLabel = document.getElementById('verify-otp-label');
      var otpAlertBox = document.getElementById('otp-alert-box');
      var otpAlertTitle = document.getElementById('otp-alert-title');
      var otpAlertDesc = document.getElementById('otp-alert-desc');
      var otpAttemptsLabel = document.getElementById('otp-attempts-label');
      var resendCountdownText = document.getElementById('resend-countdown-text');
      var btnResendOtp = document.getElementById('btn-resend-otp');
      var pwErrorBox = document.getElementById('password-error-box');

      function hideAllViews() {
        Object.keys(views).forEach(function (k) { views[k].classList.add('hidden'); });
        bannerSession.classList.add('hidden');
        bannerGlobal.classList.add('hidden');
        emailErrorMsg.classList.add('hidden');
        sendOtpSpinner.classList.add('hidden');
        sendOtpLabel.textContent = 'Send OTP';
        verifyOtpSpinner.classList.add('hidden');
        verifyOtpLabel.textContent = 'Verify and Continue';
        otpAlertBox.classList.add('hidden');
        pwErrorBox.classList.add('hidden');
      }

      function setState(state) {
        hideAllViews();
        document.querySelectorAll('.state-pill').forEach(function (p) {
          var active = p.dataset.state === state;
          p.classList.toggle('bg-navy', active);
          p.classList.toggle('text-on-navy', active);
          p.classList.toggle('bg-surface', !active && p.dataset.state !== 'email-template');
          p.classList.toggle('text-navy', !active);
        });

        if (state === 'email') {
          views.email.classList.remove('hidden');
        } else if (state === 'sending') {
          views.email.classList.remove('hidden');
          sendOtpSpinner.classList.remove('hidden');
          sendOtpLabel.textContent = 'Sending OTP...';
        } else if (state === 'invalid-email') {
          views.email.classList.remove('hidden');
          emailErrorMsg.classList.remove('hidden');
        } else if (state === 'session-expired') {
          views.email.classList.remove('hidden');
          bannerSession.classList.remove('hidden');
        } else if (state === 'email-failure') {
          views.email.classList.remove('hidden');
          bannerGlobal.classList.remove('hidden');
          bannerGlobalTitle.textContent = 'Email delivery failed';
          bannerGlobalMsg.textContent = 'Unable to deliver verification code to your email. Please check your address or try again.';
        } else if (state === 'network-error') {
          views.email.classList.remove('hidden');
          bannerGlobal.classList.remove('hidden');
          bannerGlobalTitle.textContent = 'Network connection issue';
          bannerGlobalMsg.textContent = 'Please check your internet connection and try again.';
        } else if (state === 'otp') {
          views.otp.classList.remove('hidden');
          otpAttemptsLabel.textContent = 'Attempts remaining: 2 of 3';
          resendCountdownText.textContent = 'Resend available in 00:30';
          btnResendOtp.disabled = true;
        } else if (state === 'verifying') {
          views.otp.classList.remove('hidden');
          verifyOtpSpinner.classList.remove('hidden');
          verifyOtpLabel.textContent = 'Verifying...';
        } else if (state === 'wrong-code') {
          views.otp.classList.remove('hidden');
          otpAlertBox.classList.remove('hidden');
          otpAlertTitle.textContent = 'Incorrect verification code';
          otpAlertDesc.textContent = 'The code you entered does not match. Please try again.';
          otpAttemptsLabel.textContent = 'Attempts remaining: 1 of 3';
        } else if (state === 'expired-code') {
          views.otp.classList.remove('hidden');
          otpAlertBox.classList.remove('hidden');
          otpAlertTitle.textContent = 'Verification code expired';
          otpAlertDesc.textContent = 'This code has expired after 10 minutes. Request a new code below.';
          resendCountdownText.textContent = 'Ready to resend';
          btnResendOtp.disabled = false;
          btnResendOtp.classList.remove('opacity-50', 'cursor-not-allowed', 'text-on-surface-variant');
          btnResendOtp.classList.add('text-navy', 'underline');
        } else if (state === 'rate-limit') {
          views.otp.classList.remove('hidden');
          otpAlertBox.classList.remove('hidden');
          otpAlertTitle.textContent = 'Too many attempts. Account locked for 15 minutes';
          otpAlertDesc.textContent = 'Please wait 14:52 before requesting another verification code.';
          otpAttemptsLabel.textContent = 'Attempts remaining: 0 of 3';
        } else if (state === 'new-customer') {
          views.newCustomer.classList.remove('hidden');
        } else if (state === 'password') {
          views.password.classList.remove('hidden');
        } else if (state === 'wrong-password') {
          views.password.classList.remove('hidden');
          pwErrorBox.classList.remove('hidden');
        } else if (state === 'forgot') {
          views.forgot.classList.remove('hidden');
        } else if (state === 'success') {
          views.success.classList.remove('hidden');
        } else if (state === 'email-template') {
          views.emailTemplate.classList.remove('hidden');
        }
      }

      document.querySelectorAll('.state-pill').forEach(function (btn) {
        btn.addEventListener('click', function () { setState(this.dataset.state); });
      });

      document.getElementById('toggle-from-checkout').addEventListener('change', function () {
        document.getElementById('btn-continue-guest').classList.toggle('hidden', !this.checked);
      });

      document.getElementById('form-email').addEventListener('submit', function (e) {
        e.preventDefault();
        var val = document.getElementById('login-email').value.trim();
        if (!val || val.indexOf('@') === -1) { setState('invalid-email'); return; }
        setState('otp');
      });

      document.getElementById('link-to-password').addEventListener('click', function () { setState('password'); });
      document.getElementById('link-back-to-otp').addEventListener('click', function () { setState('email'); });
      document.getElementById('btn-otp-back').addEventListener('click', function () { setState('email'); });
      document.getElementById('btn-change-email').addEventListener('click', function () { setState('email'); });
      document.getElementById('link-forgot-pw').addEventListener('click', function () { setState('forgot'); });
      document.getElementById('btn-forgot-back').addEventListener('click', function () { setState('password'); });
      document.getElementById('btn-complete-later').addEventListener('click', function () { setState('success'); });
      document.getElementById('form-new-customer').addEventListener('submit', function (e) { e.preventDefault(); setState('success'); });
      document.getElementById('form-password').addEventListener('submit', function (e) { e.preventDefault(); setState('success'); });
      document.getElementById('form-otp').addEventListener('submit', function (e) { e.preventDefault(); setState('new-customer'); });
      document.getElementById('form-forgot').addEventListener('submit', function (e) { e.preventDefault(); setState('success'); });

      // OTP 6-digit box navigation & paste support
      var digits = document.querySelectorAll('.otp-digit');
      digits.forEach(function (box, idx) {
        box.addEventListener('input', function () {
          this.value = this.value.replace(/\D/g, '').slice(0, 1);
          if (this.value && idx < digits.length - 1) digits[idx + 1].focus();
        });
        box.addEventListener('keydown', function (e) {
          if (e.key === 'Backspace' && !this.value && idx > 0) digits[idx - 1].focus();
        });
        box.addEventListener('paste', function (e) {
          var paste = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '').slice(0, 6);
          if (paste.length > 0) {
            e.preventDefault();
            paste.split('').forEach(function (ch, i) { if (digits[i]) digits[i].value = ch; });
            digits[Math.min(paste.length, 5)].focus();
          }
        });
      });

      // Password show/hide
      document.getElementById('toggle-pw-visibility').addEventListener('click', function () {
        var inp = document.getElementById('pw-input');
        inp.type = inp.type === 'password' ? 'text' : 'password';
      });
      document.querySelectorAll('.toggle-reset-pw').forEach(function (btn) {
        btn.addEventListener('click', function () {
          var inp = this.previousElementSibling;
          inp.type = inp.type === 'password' ? 'text' : 'password';
        });
      });
    })();
  </script>


</body></html>