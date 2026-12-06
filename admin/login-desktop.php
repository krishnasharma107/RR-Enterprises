<?php $pageTitle = 'Admin Login &amp; Auth — RR Enterprises'; ?>
<?php include __DIR__ . '/../includes/admin/head-shared-1.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[1024px] antialiased flex flex-col" data-stitch-vh="min-h-[1024px]===min-h-screen">

  <!-- Top Bar with Auth Flow & State Switcher -->
  <header class="bg-surface-card border-b border-outline-variant px-6 py-3 flex flex-wrap items-center justify-between gap-4">
    <div class="flex items-center gap-3">
      <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-10 w-10 rounded object-contain">
      <div>
        <span class="font-headline text-xs font-bold text-gold-dark uppercase tracking-wider block">RR Enterprises • Admin Portal</span>
        <span class="text-xs text-on-surface-variant">admin/login.php • <span class="px-2 py-0.5 rounded-full bg-gold-soft text-gold-dark font-bold text-[11px]">Demo data</span></span>
      </div>
    </div>

    <div class="flex flex-wrap items-center gap-1.5 text-xs" role="group" aria-label="Auth screen switcher">
      <button type="button" data-view="login" class="auth-tab min-h-9 px-3 rounded-lg bg-navy text-on-navy font-semibold">1. Login</button>
      <button type="button" data-view="otp" class="auth-tab min-h-9 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">2. Email OTP</button>
      <button type="button" data-view="forgot" class="auth-tab min-h-9 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">3. Forgot Password</button>
      <button type="button" data-view="profile" class="auth-tab min-h-9 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">4. Admin Profile &amp; 2FA</button>
    </div>
  </header>

  <main class="flex-1 flex items-center justify-center p-6">

    <!-- 1. ADMIN LOGIN -->
    <section id="view-login" class="auth-panel bg-surface-card border border-outline-variant rounded-2xl shadow-md max-w-md w-full p-8 flex flex-col gap-5">
      <div class="flex items-center gap-3 border-b border-outline-variant pb-4">
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-11 w-11 rounded object-contain border border-outline-variant p-0.5">
        <div>
          <span class="text-[11px] font-bold uppercase tracking-wider text-gold-dark block">Restricted Access</span>
          <h1 class="font-headline text-xl font-bold text-navy">Administrator Sign In</h1>
        </div>
      </div>

      <div class="flex gap-1.5 text-[11px]">
        <button type="button" data-lstate="default" class="lstate-btn min-h-8 px-2.5 rounded bg-navy text-on-navy font-semibold">Default</button>
        <button type="button" data-lstate="invalid" class="lstate-btn min-h-8 px-2.5 rounded bg-surface border border-outline-variant text-navy font-semibold">Invalid Credentials</button>
        <button type="button" data-lstate="locked" class="lstate-btn min-h-8 px-2.5 rounded bg-surface border border-outline-variant text-navy font-semibold">Locked</button>
      </div>

      <div id="login-invalid-banner" class="hidden p-3 rounded-xl bg-error-soft border border-error/40 text-error-dark text-xs font-semibold flex items-center gap-2">
        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">error</span>
        <span>Invalid email or password. Please verify your credentials.</span>
      </div>

      <div id="login-locked-banner" class="hidden p-3 rounded-xl bg-error-soft border border-error/40 text-error-dark text-xs font-semibold flex items-center gap-2">
        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">lock</span>
        <span>Account temporarily locked due to repeated failed attempts. Try again in 15 minutes.</span>
      </div>

      <form class="flex flex-col gap-4 text-xs" onsubmit="return false;">
        <div class="flex flex-col gap-1">
          <label for="a-email" class="font-semibold text-navy">Admin Email</label>
          <input id="a-email" type="email" value="admin@rrenterprises.in" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm text-navy focus:border-navy">
        </div>
        <div class="flex flex-col gap-1">
          <div class="flex items-center justify-between">
            <label for="a-pass" class="font-semibold text-navy">Password</label>
            <button type="button" id="go-forgot-link" class="text-info font-semibold hover:underline">Forgot Password?</button>
          </div>
          <div class="relative flex items-center">
            <input id="a-pass" type="password" value="AdminPass@2026" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3 pr-11 text-sm text-navy focus:border-navy">
            <button type="button" id="toggle-pass-vis" aria-label="Show or hide password" class="absolute right-1 w-10 h-10 rounded-lg text-on-surface-variant hover:text-navy inline-flex items-center justify-center">
              <span class="material-symbols-outlined text-[20px]" aria-hidden="true">visibility</span>
            </button>
          </div>
        </div>
        <button type="button" id="login-submit-btn" class="min-h-[44px] rounded-lg bg-gold text-on-gold font-title text-sm font-bold hover:opacity-95">Login</button>
      </form>
      <p class="text-[11px] text-on-surface-variant text-center">No public registration. Admin accounts are provisioned by the Store Owner.</p>
    </section>

    <!-- 2. 6-BOX EMAIL OTP -->
    <section id="view-otp" class="auth-panel hidden bg-surface-card border border-outline-variant rounded-2xl shadow-md max-w-md w-full p-8 flex flex-col gap-5">
      <div class="flex items-center gap-3 border-b border-outline-variant pb-4">
        <div class="w-11 h-11 rounded-xl bg-navy text-gold flex items-center justify-center">
          <span class="material-symbols-outlined text-[24px]" aria-hidden="true">mark_email_read</span>
        </div>
        <div>
          <span class="text-[11px] font-bold uppercase tracking-wider text-gold-dark block">Two-Step Verification</span>
          <h2 class="font-headline text-xl font-bold text-navy">Enter Email OTP</h2>
        </div>
      </div>

      <p class="text-xs text-on-surface-variant">We sent a 6-digit verification code to <strong class="text-navy">ad***@rrenterprises.in</strong>. Valid for 10 minutes.</p>

      <div class="grid grid-cols-6 gap-2">
        <input type="text" maxlength="1" value="4" aria-label="OTP Digit 1" class="min-h-[48px] text-center font-headline font-bold text-lg rounded-lg border border-outline-variant text-navy">
        <input type="text" maxlength="1" value="8" aria-label="OTP Digit 2" class="min-h-[48px] text-center font-headline font-bold text-lg rounded-lg border border-outline-variant text-navy">
        <input type="text" maxlength="1" value="2" aria-label="OTP Digit 3" class="min-h-[48px] text-center font-headline font-bold text-lg rounded-lg border border-outline-variant text-navy">
        <input type="text" maxlength="1" value="9" aria-label="OTP Digit 4" class="min-h-[48px] text-center font-headline font-bold text-lg rounded-lg border border-outline-variant text-navy">
        <input type="text" maxlength="1" value="1" aria-label="OTP Digit 5" class="min-h-[48px] text-center font-headline font-bold text-lg rounded-lg border border-outline-variant text-navy">
        <input type="text" maxlength="1" value="6" aria-label="OTP Digit 6" class="min-h-[48px] text-center font-headline font-bold text-lg rounded-lg border border-outline-variant text-navy">
      </div>

      <div class="flex items-center justify-between text-xs">
        <span class="px-2.5 py-1 rounded bg-warning-soft text-warning font-semibold">Attempts remaining: 2 of 3</span>
        <button type="button" class="text-on-surface-variant font-semibold">Resend OTP in 30s</button>
      </div>

      <div class="p-3 rounded-xl bg-error-soft border border-error/40 text-error-dark text-xs font-semibold flex items-center gap-2">
        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">timer</span>
        <span>Locked state preview: Too many attempts. Try again in 15 minutes (14:58).</span>
      </div>

      <a href="../admin-dashboard-desktop/AdminDashboardDesktop.html" class="min-h-[44px] rounded-lg bg-gold text-on-gold font-title text-sm font-bold flex items-center justify-center">Verify &amp; Open Dashboard</a>
      <button type="button" id="otp-back-login" class="text-xs font-semibold text-navy underline">Back to Login</button>
    </section>

    <!-- 3. FORGOT PASSWORD -->
    <section id="view-forgot" class="auth-panel hidden bg-surface-card border border-outline-variant rounded-2xl shadow-md max-w-lg w-full p-8 flex flex-col gap-5">
      <div class="border-b border-outline-variant pb-4">
        <span class="text-[11px] font-bold uppercase tracking-wider text-gold-dark block">Account Recovery</span>
        <h2 class="font-headline text-xl font-bold text-navy">Reset Admin Password</h2>
      </div>

      <div class="flex flex-col gap-3 text-xs">
        <label for="fp-email" class="font-semibold text-navy">Registered Admin Email</label>
        <div class="flex gap-2">
          <input id="fp-email" type="email" value="admin@rrenterprises.in" class="flex-1 min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
          <button type="button" id="fp-send-btn" class="min-h-[44px] px-4 rounded-lg bg-navy text-on-navy font-bold">Send Link</button>
        </div>
        <div id="fp-confirm" class="p-3 rounded-xl bg-success-soft text-success font-semibold">
          If an account exists for that email, a single-use reset link (valid 15 minutes) has been sent.
        </div>
      </div>

      <div class="border-t border-outline-variant pt-4 flex flex-col gap-3 text-xs">
        <h3 class="font-title text-sm font-bold text-navy">Set New Password (via Single-Use Link)</h3>
        <input id="fp-new-pass" type="password" value="Strong#Admin2026" aria-label="New Password" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
        <div class="flex items-center gap-2">
          <div class="flex-1 h-2 bg-surface rounded-full overflow-hidden"><div class="h-full w-4/5 bg-success"></div></div>
          <span class="text-success font-bold">Strong</span>
        </div>
        <input type="password" value="Strong#Admin2026" aria-label="Confirm Password" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
        <button type="button" class="min-h-[44px] rounded-lg bg-gold text-on-gold font-title text-sm font-bold">Update Password</button>
      </div>
    </section>

    <!-- 4. ADMIN PROFILE & SECURITY (TOTP 2FA, Recovery Codes, Sessions, Login History) -->
    <section id="view-profile" class="auth-panel hidden max-w-4xl w-full grid grid-cols-12 gap-5">
      <div class="col-span-6 bg-surface-card border border-outline-variant rounded-2xl p-6 shadow-sm flex flex-col gap-4 text-xs">
        <div class="flex items-center gap-3 border-b border-outline-variant pb-3">
          <span class="w-12 h-12 rounded-full bg-navy text-gold font-headline font-bold text-base flex items-center justify-center">RS</span>
          <div>
            <h2 class="font-headline text-base font-bold text-navy">Rajesh Sharma</h2>
            <span class="text-on-surface-variant">Owner • admin@rrenterprises.in</span>
          </div>
        </div>
        <div class="flex flex-col gap-2">
          <label class="font-semibold text-navy">Full Name</label>
          <input type="text" value="Rajesh Sharma" aria-label="Full Name" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
          <label class="font-semibold text-navy">Phone</label>
          <input type="tel" value="+91 99999 99999" aria-label="Phone" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
        </div>
        <div class="p-3 rounded-xl bg-surface border border-outline-variant flex items-center justify-between">
          <div>
            <strong class="text-navy block">Authenticator App (TOTP 2FA)</strong>
            <span class="text-on-surface-variant">Optional secondary factor alongside Email OTP</span>
          </div>
          <button type="button" id="open-reauth-btn" class="min-h-[40px] px-3 rounded-lg bg-navy text-on-navy font-bold">Configure 2FA</button>
        </div>
        <div class="p-3 rounded-xl bg-gold-soft/50 border border-gold/40 flex items-center justify-between">
          <span class="font-semibold text-navy">Backup Recovery Codes (8 remaining)</span>
          <button type="button" class="text-navy font-bold underline">View Codes</button>
        </div>
      </div>

      <div class="col-span-6 bg-surface-card border border-outline-variant rounded-2xl p-6 shadow-sm flex flex-col gap-4 text-xs">
        <div class="flex items-center justify-between border-b border-outline-variant pb-3">
          <h3 class="font-headline text-base font-bold text-navy">Active Sessions &amp; Login History</h3>
          <button type="button" class="text-error-dark font-bold hover:underline">Revoke All Others</button>
        </div>
        <div class="divide-y divide-outline-variant">
          <div class="py-2 flex items-center justify-between">
            <div><strong class="text-navy block">Chrome on Windows (Current)</strong><span class="text-on-surface-variant">New Delhi, IN • Active now</span></div>
            <span class="px-2 py-0.5 rounded bg-success-soft text-success font-semibold">Current</span>
          </div>
          <div class="py-2 flex items-center justify-between">
            <div><strong class="text-navy block">Safari on iPhone</strong><span class="text-on-surface-variant">New Delhi, IN • 2h ago</span></div>
            <button type="button" class="text-error-dark font-semibold underline">Revoke</button>
          </div>
        </div>
        <div class="border-t border-outline-variant pt-3">
          <h4 class="font-bold text-navy mb-2">Recent Login History</h4>
          <p class="text-on-surface-variant">06 Dec 2026, 12:15 AM • Email OTP Verified • Success</p>
          <p class="text-on-surface-variant">05 Dec 2026, 09:40 AM • Email OTP Verified • Success</p>
        </div>
      </div>
    </section>

  </main>

  <!-- Reauthentication Modal for Sensitive Changes -->
  <div id="reauth-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-6" role="dialog" aria-modal="true" aria-label="Reauthenticate">
    <div id="reauth-backdrop" class="fixed inset-0 bg-navy/60"></div>
    <div class="relative z-10 bg-surface-card border border-outline-variant rounded-2xl p-6 max-w-sm w-full shadow-2xl flex flex-col gap-3 text-xs">
      <h3 class="font-headline text-base font-bold text-navy">Confirm Your Password</h3>
      <p class="text-on-surface-variant">Reauthentication is required before changing 2FA or viewing recovery codes.</p>
      <input type="password" placeholder="Current Password" aria-label="Current Password" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
      <div class="flex justify-end gap-2 pt-2">
        <button type="button" id="close-reauth" class="min-h-[40px] px-4 rounded-lg border border-outline-variant text-navy font-semibold">Cancel</button>
        <button type="button" id="confirm-reauth" class="min-h-[40px] px-4 rounded-lg bg-gold text-on-gold font-bold">Verify</button>
      </div>
    </div>
  </div>

  <script>
    (function () {
      const tabs = document.querySelectorAll('.auth-tab');
      const panels = document.querySelectorAll('.auth-panel');
      function showView(v) {
        tabs.forEach((t) => {
          const act = t.dataset.view === v;
          t.classList.toggle('bg-navy', act);
          t.classList.toggle('text-on-navy', act);
          t.classList.toggle('bg-surface', !act);
          t.classList.toggle('text-navy', !act);
        });
        panels.forEach((p) => p.classList.toggle('hidden', p.id !== 'view-' + v));
      }
      tabs.forEach((t) => t.addEventListener('click', () => showView(t.dataset.view)));
      document.getElementById('login-submit-btn').addEventListener('click', () => showView('otp'));
      document.getElementById('go-forgot-link').addEventListener('click', () => showView('forgot'));
      document.getElementById('otp-back-login').addEventListener('click', () => showView('login'));

      const passInput = document.getElementById('a-pass');
      document.getElementById('toggle-pass-vis').addEventListener('click', () => {
        passInput.type = passInput.type === 'password' ? 'text' : 'password';
      });

      document.querySelectorAll('.lstate-btn').forEach((b) => {
        b.addEventListener('click', () => {
          const s = b.dataset.lstate;
          document.querySelectorAll('.lstate-btn').forEach((x) => {
            const act = x === b;
            x.classList.toggle('bg-navy', act);
            x.classList.toggle('text-on-navy', act);
            x.classList.toggle('bg-surface', !act);
            x.classList.toggle('text-navy', !act);
          });
          document.getElementById('login-invalid-banner').classList.toggle('hidden', s !== 'invalid');
          document.getElementById('login-locked-banner').classList.toggle('hidden', s !== 'locked');
        });
      });

      const reauth = document.getElementById('reauth-modal');
      document.getElementById('open-reauth-btn').addEventListener('click', () => reauth.classList.remove('hidden'));
      document.getElementById('close-reauth').addEventListener('click', () => reauth.classList.add('hidden'));
      document.getElementById('confirm-reauth').addEventListener('click', () => reauth.classList.add('hidden'));
      document.getElementById('reauth-backdrop').addEventListener('click', () => reauth.classList.add('hidden'));
    })();
  </script>


</body></html>