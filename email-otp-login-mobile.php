<?php $pageTitle = 'Sign In — RR Enterprises'; ?>
<?php include __DIR__ . '/includes/storefront/head-shared-5.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">

    <!-- Simplified Mobile Header (No search, mega-menu, promo banners, bottom nav, or floating WhatsApp) -->
    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm px-3 py-2.5 flex items-center justify-between gap-2">
      <a href="index.php" aria-label="RR Enterprises Home" class="shrink-0">
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-9 w-auto object-contain rounded">
      </a>

      <div class="flex items-center gap-2 shrink-0">
        <a href="index.php" class="inline-flex items-center gap-1 px-2.5 py-2 min-h-[44px] rounded-lg text-navy font-title text-xs font-semibold">
          <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
          <span>Back to Home</span>
        </a>
        <a href="https://wa.me/919820000000?text=Hello%20RR%20Enterprises%2C%20I%20need%20help%20signing%20in." target="_blank" rel="noopener noreferrer" aria-label="WhatsApp Support" class="inline-flex items-center justify-center w-11 h-11 rounded-full bg-whatsapp text-on-whatsapp shadow-sm">
          <span class="material-symbols-outlined text-[19px]" aria-hidden="true">chat</span>
        </a>
      </div>
    </header>

    <!-- Compact Interactive State Switcher -->
    <div class="bg-surface-card border-b border-outline-variant px-3 py-2 flex flex-col gap-2">
      <div class="flex items-center justify-between gap-2">
        <span class="text-[11px] font-bold text-on-surface-variant uppercase tracking-wide">Preview State</span>
        <label class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-navy cursor-pointer">
          <input type="checkbox" id="m-toggle-checkout" class="rounded border-outline-variant text-gold focus:ring-gold">
          <span>From Checkout</span>
        </label>
      </div>
      <div class="flex items-center gap-1.5 overflow-x-auto pb-1">
        <button type="button" data-state="email" class="m-state-pill shrink-0 px-2.5 py-1.5 rounded-lg bg-navy text-on-navy text-[11px] font-semibold">Email</button>
        <button type="button" data-state="sending" class="m-state-pill shrink-0 px-2.5 py-1.5 rounded-lg bg-surface text-navy border border-outline-variant text-[11px] font-semibold">Sending</button>
        <button type="button" data-state="otp" class="m-state-pill shrink-0 px-2.5 py-1.5 rounded-lg bg-surface text-navy border border-outline-variant text-[11px] font-semibold">OTP</button>
        <button type="button" data-state="verifying" class="m-state-pill shrink-0 px-2.5 py-1.5 rounded-lg bg-surface text-navy border border-outline-variant text-[11px] font-semibold">Verifying</button>
        <button type="button" data-state="invalid-email" class="m-state-pill shrink-0 px-2.5 py-1.5 rounded-lg bg-surface text-navy border border-outline-variant text-[11px] font-semibold">Invalid Email</button>
        <button type="button" data-state="wrong-code" class="m-state-pill shrink-0 px-2.5 py-1.5 rounded-lg bg-surface text-navy border border-outline-variant text-[11px] font-semibold">Wrong Code</button>
        <button type="button" data-state="expired-code" class="m-state-pill shrink-0 px-2.5 py-1.5 rounded-lg bg-surface text-navy border border-outline-variant text-[11px] font-semibold">Expired</button>
        <button type="button" data-state="rate-limit" class="m-state-pill shrink-0 px-2.5 py-1.5 rounded-lg bg-surface text-navy border border-outline-variant text-[11px] font-semibold">Rate Limit</button>
        <button type="button" data-state="new-customer" class="m-state-pill shrink-0 px-2.5 py-1.5 rounded-lg bg-surface text-navy border border-outline-variant text-[11px] font-semibold">New User</button>
        <button type="button" data-state="password" class="m-state-pill shrink-0 px-2.5 py-1.5 rounded-lg bg-surface text-navy border border-outline-variant text-[11px] font-semibold">Password</button>
        <button type="button" data-state="wrong-password" class="m-state-pill shrink-0 px-2.5 py-1.5 rounded-lg bg-surface text-navy border border-outline-variant text-[11px] font-semibold">Wrong PW</button>
        <button type="button" data-state="forgot" class="m-state-pill shrink-0 px-2.5 py-1.5 rounded-lg bg-surface text-navy border border-outline-variant text-[11px] font-semibold">Forgot PW</button>
        <button type="button" data-state="email-failure" class="m-state-pill shrink-0 px-2.5 py-1.5 rounded-lg bg-surface text-navy border border-outline-variant text-[11px] font-semibold">Email Fail</button>
        <button type="button" data-state="network-error" class="m-state-pill shrink-0 px-2.5 py-1.5 rounded-lg bg-surface text-navy border border-outline-variant text-[11px] font-semibold">Network</button>
        <button type="button" data-state="session-expired" class="m-state-pill shrink-0 px-2.5 py-1.5 rounded-lg bg-surface text-navy border border-outline-variant text-[11px] font-semibold">Session</button>
        <button type="button" data-state="success" class="m-state-pill shrink-0 px-2.5 py-1.5 rounded-lg bg-surface text-navy border border-outline-variant text-[11px] font-semibold">Success</button>
        <button type="button" data-state="email-template" class="m-state-pill shrink-0 px-2.5 py-1.5 rounded-lg bg-gold-soft text-navy border border-gold text-[11px] font-bold">Email Template</button>
      </div>
    </div>

    <main class="flex-1 px-3 py-4 flex flex-col gap-4">

      <!-- Welcome Header (Compact so form is immediately visible on first screen) -->
      <section class="flex items-start gap-2.5 px-1">
        <div class="w-9 h-9 rounded-lg bg-navy text-gold flex items-center justify-center shrink-0 mt-0.5">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">shield_lock</span>
        </div>
        <div>
          <h1 class="font-headline text-lg font-bold text-navy leading-snug">Welcome to RR Enterprises</h1>
          <p class="text-xs text-on-surface-variant mt-0.5">Sign in to manage your orders, wishlist and shopping experience.</p>
        </div>
      </section>

      <!-- Main Auth Card -->
      <section class="bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm flex flex-col gap-4">

        <!-- Session Expired Banner -->
        <div id="m-banner-session" class="hidden rounded-lg bg-amber/10 border border-amber/40 px-3 py-2 flex items-start gap-2 text-xs text-navy" role="alert">
          <span class="material-symbols-outlined text-amber text-[18px] shrink-0" aria-hidden="true">schedule</span>
          <div>
            <p class="font-bold">Your session has expired.</p>
            <p class="text-on-surface-variant">Please sign in again to continue.</p>
          </div>
        </div>

        <!-- Global Error Banner -->
        <div id="m-banner-global" class="hidden rounded-lg bg-error/10 border border-error/40 px-3 py-2 flex items-start gap-2 text-xs text-error" role="alert">
          <span class="material-symbols-outlined text-error text-[18px] shrink-0" aria-hidden="true">error_outline</span>
          <div>
            <p id="m-banner-global-title" class="font-bold">Email delivery failed</p>
            <p id="m-banner-global-msg">We could not send the verification code right now.</p>
          </div>
        </div>

        <!-- VIEW 1: Email Entry -->
        <div id="m-view-email" class="flex flex-col gap-3.5">
          <form id="m-form-email" class="flex flex-col gap-3" novalidate>
            <div class="flex flex-col gap-1">
              <label for="m-login-email" class="text-xs font-semibold text-navy">Email Address</label>
              <div class="relative">
                <span class="material-symbols-outlined text-on-surface-variant text-[20px] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">mail</span>
                <input id="m-login-email" type="email" autocomplete="email" required value="rajesh.nair@example.in" placeholder="Enter your email address" class="w-full min-h-[48px] pl-10 pr-3 rounded-lg border border-outline-variant text-sm text-navy focus:border-gold focus:ring-gold">
              </div>
              <p id="m-email-error" class="hidden text-xs font-medium text-error">Please enter a valid email address.</p>
              <p class="text-xs text-on-surface-variant">We&#39;ll send a verification code to your email address.</p>
            </div>

            <button type="submit" class="w-full min-h-[48px] px-4 rounded-lg bg-gold text-on-gold font-title text-sm font-bold flex items-center justify-center gap-2">
              <span id="m-send-spinner" class="hidden w-4 h-4 border-2 border-navy border-t-transparent rounded-full animate-spin" aria-hidden="true"></span>
              <span id="m-send-label">Send OTP</span>
            </button>

            <a id="m-btn-guest" href="checkout.php?guest=1" class="hidden w-full min-h-[44px] px-4 rounded-lg border border-navy text-navy font-title text-xs font-bold flex items-center justify-center gap-1.5">
              <span>Continue as Guest</span>
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
            </a>
          </form>

          <div class="flex items-center justify-between">
            <button type="button" id="m-to-password" class="text-xs font-bold text-navy underline min-h-[44px]">Login with Password</button>
            <span class="text-[11px] text-on-surface-variant">Email OTP only</span>
          </div>

          <p class="text-[11px] text-on-surface-variant leading-relaxed border-t border-outline-variant pt-3">
            By continuing, you agree to our <a href="terms.php" class="text-navy font-semibold underline">Terms</a> and <a href="privacy.php" class="text-navy font-semibold underline">Privacy Policy</a>.
          </p>
        </div>

        <!-- VIEW 2: OTP Verification -->
        <div id="m-view-otp" class="hidden flex flex-col gap-3.5">
          <div class="flex items-center justify-between">
            <button type="button" id="m-otp-back" class="inline-flex items-center gap-1 text-xs font-bold text-navy min-h-[44px]">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
              <span>Back</span>
            </button>
            <span class="text-[11px] font-semibold text-on-surface-variant">Code valid for 10 minutes</span>
          </div>

          <div>
            <h2 class="font-headline text-base font-bold text-navy">Verify Your Email</h2>
            <p class="text-xs text-on-surface-variant mt-0.5">Enter the 6-digit verification code sent to your email address.</p>
            <div class="mt-2 inline-flex items-center gap-2 px-2.5 py-1 rounded-lg bg-surface border border-outline-variant text-xs">
              <span class="font-semibold text-navy">r***r@example.in</span>
              <button type="button" id="m-change-email" class="font-bold text-gold-dark underline">Change Email</button>
            </div>
          </div>

          <div id="m-otp-alert" class="hidden rounded-lg bg-error/10 border border-error/40 px-3 py-2 flex items-start gap-2 text-xs text-error" role="alert">
            <span class="material-symbols-outlined text-[18px] shrink-0" aria-hidden="true">error</span>
            <div>
              <p id="m-otp-alert-title" class="font-bold">Incorrect verification code</p>
              <p id="m-otp-alert-desc">Please check the 6-digit code and try again.</p>
            </div>
          </div>

          <form id="m-form-otp" class="flex flex-col gap-3" novalidate>
            <div class="flex items-center justify-between text-xs">
              <span class="font-semibold text-navy">6-Digit Code</span>
              <span id="m-otp-attempts" class="font-semibold text-on-surface-variant tabular-nums">Attempts remaining: 2 of 3</span>
            </div>

            <div class="grid grid-cols-6 gap-1.5">
              <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]*" autocomplete="one-time-code" aria-label="Digit 1" class="m-otp-digit h-12 text-center rounded-lg border border-outline-variant text-base font-bold text-navy focus:border-gold focus:ring-gold tabular-nums">
              <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]*" aria-label="Digit 2" class="m-otp-digit h-12 text-center rounded-lg border border-outline-variant text-base font-bold text-navy focus:border-gold focus:ring-gold tabular-nums">
              <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]*" aria-label="Digit 3" class="m-otp-digit h-12 text-center rounded-lg border border-outline-variant text-base font-bold text-navy focus:border-gold focus:ring-gold tabular-nums">
              <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]*" aria-label="Digit 4" class="m-otp-digit h-12 text-center rounded-lg border border-outline-variant text-base font-bold text-navy focus:border-gold focus:ring-gold tabular-nums">
              <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]*" aria-label="Digit 5" class="m-otp-digit h-12 text-center rounded-lg border border-outline-variant text-base font-bold text-navy focus:border-gold focus:ring-gold tabular-nums">
              <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]*" aria-label="Digit 6" class="m-otp-digit h-12 text-center rounded-lg border border-outline-variant text-base font-bold text-navy focus:border-gold focus:ring-gold tabular-nums">
            </div>

            <button type="submit" class="w-full min-h-[48px] px-4 rounded-lg bg-gold text-on-gold font-title text-sm font-bold flex items-center justify-center gap-2">
              <span id="m-verify-spinner" class="hidden w-4 h-4 border-2 border-navy border-t-transparent rounded-full animate-spin" aria-hidden="true"></span>
              <span id="m-verify-label">Verify and Continue</span>
            </button>
          </form>

          <div class="flex items-center justify-between text-xs">
            <span id="m-resend-text" class="text-on-surface-variant tabular-nums">Resend in 00:30</span>
            <button type="button" id="m-btn-resend" disabled class="font-bold text-on-surface-variant opacity-50 min-h-[44px]">Resend Code</button>
          </div>

          <div class="rounded-lg bg-surface border border-outline-variant px-3 py-2 flex items-center gap-2 text-[11px] text-on-surface-variant">
            <span class="material-symbols-outlined text-navy text-[15px] shrink-0" aria-hidden="true">security</span>
            <span>Never share your verification code with anyone.</span>
          </div>
        </div>

        <!-- VIEW 3: New Customer Profile -->
        <div id="m-view-new" class="hidden flex flex-col gap-3">
          <div>
            <span class="inline-flex items-center gap-1 text-xs font-bold text-success mb-1">
              <span class="material-symbols-outlined text-[15px]" aria-hidden="true">check_circle</span>
              <span>Email Verified</span>
            </span>
            <h2 class="font-headline text-base font-bold text-navy">Complete Your Profile</h2>
            <p class="text-xs text-on-surface-variant">Optional details for faster checkout and GST invoices.</p>
          </div>
          <form id="m-form-new" class="flex flex-col gap-3" novalidate>
            <input type="text" aria-label="Full Name" placeholder="Full Name (Optional)" class="w-full min-h-[48px] px-3 rounded-lg border border-outline-variant text-sm text-navy">
            <input type="tel" inputmode="numeric" maxlength="10" aria-label="Mobile Number" placeholder="Mobile Number (Optional)" class="w-full min-h-[48px] px-3 rounded-lg border border-outline-variant text-sm text-navy">
            <button type="submit" class="w-full min-h-[48px] px-4 rounded-lg bg-gold text-on-gold font-title text-sm font-bold">Save and Continue</button>
            <button type="button" id="m-complete-later" class="w-full min-h-[44px] text-xs font-bold text-navy underline">Complete later</button>
          </form>
        </div>

        <!-- VIEW 4: Password Login -->
        <div id="m-view-password" class="hidden flex flex-col gap-3">
          <div>
            <h2 class="font-headline text-base font-bold text-navy">Login with Password</h2>
            <p class="text-xs text-on-surface-variant">Enter your registered email and password.</p>
          </div>
          <div id="m-pw-error" class="hidden rounded-lg bg-error/10 border border-error/40 px-3 py-2 text-xs text-error" role="alert">
            Invalid email or password. Please check your credentials and try again.
          </div>
          <form id="m-form-pw" class="flex flex-col gap-3" novalidate>
            <input type="email" value="rajesh.nair@example.in" aria-label="Email Address" placeholder="Email address" class="w-full min-h-[48px] px-3 rounded-lg border border-outline-variant text-sm text-navy">
            <div class="relative">
              <input id="m-pw-input" type="password" value="••••••••••" aria-label="Password" placeholder="Password" class="w-full min-h-[48px] pl-3 pr-11 rounded-lg border border-outline-variant text-sm text-navy">
              <button type="button" id="m-toggle-pw" aria-label="Show password" class="absolute right-1 top-1/2 -translate-y-1/2 w-10 h-10 flex items-center justify-center text-on-surface-variant">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">visibility</span>
              </button>
            </div>
            <div class="flex items-center justify-between text-xs">
              <label class="inline-flex items-center gap-1.5 text-navy min-h-[44px]">
                <input type="checkbox" checked class="rounded border-outline-variant text-gold focus:ring-gold">
                <span>Remember Me</span>
              </label>
              <button type="button" id="m-to-forgot" class="font-bold text-navy underline min-h-[44px]">Forgot Password?</button>
            </div>
            <button type="submit" class="w-full min-h-[48px] px-4 rounded-lg bg-gold text-on-gold font-title text-sm font-bold">Login</button>
          </form>
          <button type="button" id="m-back-to-otp" class="w-full min-h-[44px] rounded-lg border border-outline-variant text-navy font-title text-xs font-bold">Back to Email OTP Login</button>
        </div>

        <!-- VIEW 5: Forgot Password -->
        <div id="m-view-forgot" class="hidden flex flex-col gap-3">
          <button type="button" id="m-forgot-back" class="inline-flex items-center gap-1 text-xs font-bold text-navy self-start min-h-[44px]">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
            <span>Back to Login</span>
          </button>
          <h2 class="font-headline text-base font-bold text-navy">Reset Password</h2>
          <form id="m-form-forgot" class="flex flex-col gap-2.5" novalidate>
            <div class="flex gap-2">
              <input type="email" value="rajesh.nair@example.in" aria-label="Registered email" placeholder="Email" class="flex-1 min-h-[48px] px-3 rounded-lg border border-outline-variant text-sm text-navy">
              <button type="button" class="min-h-[48px] px-3 rounded-lg bg-navy text-on-navy text-xs font-bold shrink-0">Send Code</button>
            </div>
            <div class="grid grid-cols-6 gap-1.5">
              <input type="text" maxlength="1" inputmode="numeric" aria-label="Reset OTP 1" class="h-11 text-center rounded-lg border border-outline-variant text-sm font-bold text-navy">
              <input type="text" maxlength="1" inputmode="numeric" aria-label="Reset OTP 2" class="h-11 text-center rounded-lg border border-outline-variant text-sm font-bold text-navy">
              <input type="text" maxlength="1" inputmode="numeric" aria-label="Reset OTP 3" class="h-11 text-center rounded-lg border border-outline-variant text-sm font-bold text-navy">
              <input type="text" maxlength="1" inputmode="numeric" aria-label="Reset OTP 4" class="h-11 text-center rounded-lg border border-outline-variant text-sm font-bold text-navy">
              <input type="text" maxlength="1" inputmode="numeric" aria-label="Reset OTP 5" class="h-11 text-center rounded-lg border border-outline-variant text-sm font-bold text-navy">
              <input type="text" maxlength="1" inputmode="numeric" aria-label="Reset OTP 6" class="h-11 text-center rounded-lg border border-outline-variant text-sm font-bold text-navy">
            </div>
            <input type="password" aria-label="New Password" placeholder="New Password" class="w-full min-h-[48px] px-3 rounded-lg border border-outline-variant text-sm text-navy">
            <input type="password" aria-label="Confirm Password" placeholder="Confirm Password" class="w-full min-h-[48px] px-3 rounded-lg border border-outline-variant text-sm text-navy">
            <ul class="rounded-lg bg-surface border border-outline-variant p-2.5 flex flex-col gap-1 text-[11px] text-on-surface-variant">
              <li class="text-success font-medium">✓ At least 8 characters</li>
              <li>○ Uppercase, lowercase and a number</li>
              <li>○ One special character (!@#$%)</li>
            </ul>
            <button type="submit" class="w-full min-h-[48px] px-4 rounded-lg bg-gold text-on-gold font-title text-sm font-bold">Reset Password</button>
          </form>
        </div>

        <!-- VIEW 6: Success -->
        <div id="m-view-success" class="hidden py-3 flex flex-col items-center text-center gap-3">
          <div class="w-12 h-12 rounded-full bg-success/15 text-success flex items-center justify-center">
            <span class="material-symbols-outlined text-[28px]" aria-hidden="true">check_circle</span>
          </div>
          <h2 class="font-headline text-lg font-bold text-navy">You&#39;re Successfully Signed In</h2>
          <p class="text-xs text-on-surface-variant">Redirecting you to your account...</p>
          <a href="account.php" class="w-full min-h-[48px] px-4 rounded-lg bg-gold text-on-gold font-title text-sm font-bold flex items-center justify-center">Continue</a>
        </div>

        <!-- VIEW 7: OTP Email Template -->
        <div id="m-view-template" class="hidden flex flex-col gap-2.5">
          <span class="text-xs font-bold text-navy uppercase tracking-wide">OTP Email Template</span>
          <div class="rounded-xl border border-outline-variant overflow-hidden bg-surface-card">
            <div class="bg-navy px-4 py-3 flex items-center justify-between">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-8 w-auto object-contain rounded bg-surface-card p-0.5">
              <span class="text-[11px] font-semibold text-gold">Account Security</span>
            </div>
            <div class="p-4 flex flex-col gap-3">
              <h3 class="font-headline text-base font-bold text-navy">Verify your email</h3>
              <p class="text-xs text-on-surface-variant">Use this 6-digit verification code to sign in to RR Enterprises:</p>
              <div class="rounded-xl border-2 border-gold bg-gold-soft/40 py-3 px-2 text-center">
                <div class="font-headline text-xl font-bold tracking-widest text-navy tabular-nums">4 8 2 9 1 0</div>
              </div>
              <p class="text-xs font-semibold text-navy">This code expires in 10 minutes.</p>
              <div class="rounded-lg bg-surface border border-outline-variant p-2.5 text-[11px] text-navy">
                Never share this code. RR Enterprises will never ask for it.
              </div>
              <p class="text-[11px] text-on-surface-variant border-t border-outline-variant pt-2">
                Support: support@rrenterprises.in · WhatsApp +91 98200 00000
              </p>
            </div>
          </div>
        </div>

      </section>

      <!-- Compact Account Benefits (2x3 grid) -->
      <section class="bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm flex flex-col gap-2.5">
        <h2 class="font-headline text-sm font-bold text-navy">Account Benefits</h2>
        <div class="grid grid-cols-2 gap-2 text-xs font-medium text-navy">
          <div class="flex items-center gap-2 p-2 rounded-lg bg-surface">
            <span class="material-symbols-outlined text-gold-dark text-[18px] shrink-0" aria-hidden="true">local_shipping</span>
            <span>Track Your Orders</span>
          </div>
          <div class="flex items-center gap-2 p-2 rounded-lg bg-surface">
            <span class="material-symbols-outlined text-gold-dark text-[18px] shrink-0" aria-hidden="true">history</span>
            <span>Order History</span>
          </div>
          <div class="flex items-center gap-2 p-2 rounded-lg bg-surface">
            <span class="material-symbols-outlined text-gold-dark text-[18px] shrink-0" aria-hidden="true">receipt_long</span>
            <span>Download GST Invoices</span>
          </div>
          <div class="flex items-center gap-2 p-2 rounded-lg bg-surface">
            <span class="material-symbols-outlined text-gold-dark text-[18px] shrink-0" aria-hidden="true">favorite</span>
            <span>Save Favourites</span>
          </div>
          <div class="flex items-center gap-2 p-2 rounded-lg bg-surface">
            <span class="material-symbols-outlined text-gold-dark text-[18px] shrink-0" aria-hidden="true">location_on</span>
            <span>Manage Addresses</span>
          </div>
          <div class="flex items-center gap-2 p-2 rounded-lg bg-surface">
            <span class="material-symbols-outlined text-gold-dark text-[18px] shrink-0" aria-hidden="true">bolt</span>
            <span>Faster Checkout</span>
          </div>
        </div>
      </section>

      <!-- Having Trouble Signing In? -->
      <section class="bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm flex flex-col gap-2">
        <h2 class="font-headline text-sm font-bold text-navy">Having Trouble Signing In?</h2>
        <div class="flex flex-wrap items-center gap-3 text-xs font-semibold">
          <a href="mailto:support@rrenterprises.in" class="inline-flex items-center gap-1 text-navy underline min-h-[44px]">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">mail</span>
            <span>Email Support</span>
          </a>
          <a href="https://wa.me/919820000000" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-whatsapp underline min-h-[44px]">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chat</span>
            <span>WhatsApp Support</span>
          </a>
          <a href="contact.php" class="inline-flex items-center gap-1 text-navy underline min-h-[44px]">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">support_agent</span>
            <span>Contact Us</span>
          </a>
        </div>
      </section>

    </main>

    <!-- Minimal Footer (No 5-tab bottom nav or floating WhatsApp) -->
    <footer class="bg-navy text-on-navy border-t border-navy-light mt-auto px-4 py-5 flex flex-col items-center text-center gap-3">
      <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-8 w-auto object-contain rounded bg-surface-card p-0.5">
      <nav aria-label="Footer Legal Links" class="flex flex-wrap items-center justify-center gap-4 text-xs text-on-navy/85">
        <a href="privacy.php" class="hover:text-gold">Privacy Policy</a>
        <a href="terms.php" class="hover:text-gold">Terms and Conditions</a>
        <a href="contact.php" class="hover:text-gold">Customer Support</a>
      </nav>
      <p class="text-[11px] text-on-navy/70">© 2026 RR Enterprises. All rights reserved.</p>
    </footer>

  </div>

  <script>
    (function () {
      var views = {
        email: document.getElementById('m-view-email'),
        otp: document.getElementById('m-view-otp'),
        newCustomer: document.getElementById('m-view-new'),
        password: document.getElementById('m-view-password'),
        forgot: document.getElementById('m-view-forgot'),
        success: document.getElementById('m-view-success'),
        template: document.getElementById('m-view-template'),
      };

      var bSession = document.getElementById('m-banner-session');
      var bGlobal = document.getElementById('m-banner-global');
      var bGlobalTitle = document.getElementById('m-banner-global-title');
      var bGlobalMsg = document.getElementById('m-banner-global-msg');
      var emailErr = document.getElementById('m-email-error');
      var sendSpin = document.getElementById('m-send-spinner');
      var sendLbl = document.getElementById('m-send-label');
      var verifySpin = document.getElementById('m-verify-spinner');
      var verifyLbl = document.getElementById('m-verify-label');
      var otpAlert = document.getElementById('m-otp-alert');
      var otpTitle = document.getElementById('m-otp-alert-title');
      var otpDesc = document.getElementById('m-otp-alert-desc');
      var otpAttempts = document.getElementById('m-otp-attempts');
      var resendTxt = document.getElementById('m-resend-text');
      var btnResend = document.getElementById('m-btn-resend');
      var pwErr = document.getElementById('m-pw-error');

      function resetAll() {
        Object.keys(views).forEach(function (k) { views[k].classList.add('hidden'); });
        bSession.classList.add('hidden');
        bGlobal.classList.add('hidden');
        emailErr.classList.add('hidden');
        sendSpin.classList.add('hidden');
        sendLbl.textContent = 'Send OTP';
        verifySpin.classList.add('hidden');
        verifyLbl.textContent = 'Verify and Continue';
        otpAlert.classList.add('hidden');
        pwErr.classList.add('hidden');
      }

      function setState(st) {
        resetAll();
        document.querySelectorAll('.m-state-pill').forEach(function (p) {
          var active = p.dataset.state === st;
          p.classList.toggle('bg-navy', active);
          p.classList.toggle('text-on-navy', active);
          p.classList.toggle('bg-surface', !active && p.dataset.state !== 'email-template');
          p.classList.toggle('text-navy', !active);
        });

        if (st === 'email') views.email.classList.remove('hidden');
        else if (st === 'sending') { views.email.classList.remove('hidden'); sendSpin.classList.remove('hidden'); sendLbl.textContent = 'Sending OTP...'; }
        else if (st === 'invalid-email') { views.email.classList.remove('hidden'); emailErr.classList.remove('hidden'); }
        else if (st === 'session-expired') { views.email.classList.remove('hidden'); bSession.classList.remove('hidden'); }
        else if (st === 'email-failure') { views.email.classList.remove('hidden'); bGlobal.classList.remove('hidden'); bGlobalTitle.textContent = 'Email delivery failed'; bGlobalMsg.textContent = 'Unable to deliver verification code. Please try again.'; }
        else if (st === 'network-error') { views.email.classList.remove('hidden'); bGlobal.classList.remove('hidden'); bGlobalTitle.textContent = 'Network connection issue'; bGlobalMsg.textContent = 'Please check your internet connection and try again.'; }
        else if (st === 'otp') { views.otp.classList.remove('hidden'); otpAttempts.textContent = 'Attempts remaining: 2 of 3'; resendTxt.textContent = 'Resend in 00:30'; btnResend.disabled = true; }
        else if (st === 'verifying') { views.otp.classList.remove('hidden'); verifySpin.classList.remove('hidden'); verifyLbl.textContent = 'Verifying...'; }
        else if (st === 'wrong-code') { views.otp.classList.remove('hidden'); otpAlert.classList.remove('hidden'); otpTitle.textContent = 'Incorrect verification code'; otpDesc.textContent = 'Please check the 6-digit code and try again.'; otpAttempts.textContent = 'Attempts remaining: 1 of 3'; }
        else if (st === 'expired-code') { views.otp.classList.remove('hidden'); otpAlert.classList.remove('hidden'); otpTitle.textContent = 'Verification code expired'; otpDesc.textContent = 'Request a new code below.'; resendTxt.textContent = 'Ready to resend'; btnResend.disabled = false; btnResend.classList.remove('opacity-50', 'text-on-surface-variant'); btnResend.classList.add('text-navy', 'underline'); }
        else if (st === 'rate-limit') { views.otp.classList.remove('hidden'); otpAlert.classList.remove('hidden'); otpTitle.textContent = 'Too many attempts. Account locked for 15 minutes'; otpDesc.textContent = 'Please wait 14:52 before requesting another code.'; otpAttempts.textContent = 'Attempts remaining: 0 of 3'; }
        else if (st === 'new-customer') views.newCustomer.classList.remove('hidden');
        else if (st === 'password') views.password.classList.remove('hidden');
        else if (st === 'wrong-password') { views.password.classList.remove('hidden'); pwErr.classList.remove('hidden'); }
        else if (st === 'forgot') views.forgot.classList.remove('hidden');
        else if (st === 'success') views.success.classList.remove('hidden');
        else if (st === 'email-template') views.template.classList.remove('hidden');
      }

      document.querySelectorAll('.m-state-pill').forEach(function (b) {
        b.addEventListener('click', function () { setState(this.dataset.state); });
      });

      document.getElementById('m-toggle-checkout').addEventListener('change', function () {
        document.getElementById('m-btn-guest').classList.toggle('hidden', !this.checked);
      });

      document.getElementById('m-form-email').addEventListener('submit', function (e) {
        e.preventDefault();
        var v = document.getElementById('m-login-email').value.trim();
        if (!v || v.indexOf('@') === -1) { setState('invalid-email'); return; }
        setState('otp');
      });

      document.getElementById('m-to-password').addEventListener('click', function () { setState('password'); });
      document.getElementById('m-back-to-otp').addEventListener('click', function () { setState('email'); });
      document.getElementById('m-otp-back').addEventListener('click', function () { setState('email'); });
      document.getElementById('m-change-email').addEventListener('click', function () { setState('email'); });
      document.getElementById('m-to-forgot').addEventListener('click', function () { setState('forgot'); });
      document.getElementById('m-forgot-back').addEventListener('click', function () { setState('password'); });
      document.getElementById('m-complete-later').addEventListener('click', function () { setState('success'); });
      document.getElementById('m-form-new').addEventListener('submit', function (e) { e.preventDefault(); setState('success'); });
      document.getElementById('m-form-pw').addEventListener('submit', function (e) { e.preventDefault(); setState('success'); });
      document.getElementById('m-form-otp').addEventListener('submit', function (e) { e.preventDefault(); setState('new-customer'); });
      document.getElementById('m-form-forgot').addEventListener('submit', function (e) { e.preventDefault(); setState('success'); });

      document.getElementById('m-toggle-pw').addEventListener('click', function () {
        var inp = document.getElementById('m-pw-input');
        inp.type = inp.type === 'password' ? 'text' : 'password';
      });

      var mDigits = document.querySelectorAll('.m-otp-digit');
      mDigits.forEach(function (box, idx) {
        box.addEventListener('input', function () {
          this.value = this.value.replace(/\D/g, '').slice(0, 1);
          if (this.value && idx < mDigits.length - 1) mDigits[idx + 1].focus();
        });
        box.addEventListener('keydown', function (e) {
          if (e.key === 'Backspace' && !this.value && idx > 0) mDigits[idx - 1].focus();
        });
      });
    })();
  </script>


</body></html>