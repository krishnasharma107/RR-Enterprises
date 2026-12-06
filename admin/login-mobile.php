<?php $pageTitle = 'Admin Login &amp; Auth — RR Enterprises'; ?>
<?php include __DIR__ . '/../includes/admin/head-shared-1.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased flex flex-col" data-stitch-vh="min-h-[884px]===min-h-screen">

  <header class="bg-surface-card border-b border-outline-variant px-3 py-2.5 flex items-center justify-between gap-2">
    <div class="flex items-center gap-2">
      <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-9 w-9 rounded object-contain">
      <div>
        <span class="font-headline text-xs font-bold text-navy block">Admin Portal</span>
        <span class="text-[11px] text-on-surface-variant">admin/login.php</span>
      </div>
    </div>
    <span class="px-2 py-0.5 rounded-full bg-gold-soft text-gold-dark font-bold text-[10px]">Demo data</span>
  </header>

  <div class="px-3 pt-3 flex items-center gap-1.5 overflow-x-auto pb-1 text-[11px]">
    <button type="button" data-view="login" class="m-auth-tab shrink-0 min-h-8 px-3 rounded-full bg-navy text-on-navy font-semibold">1. Login</button>
    <button type="button" data-view="otp" class="m-auth-tab shrink-0 min-h-8 px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold">2. Email OTP</button>
    <button type="button" data-view="forgot" class="m-auth-tab shrink-0 min-h-8 px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold">3. Forgot</button>
    <button type="button" data-view="profile" class="m-auth-tab shrink-0 min-h-8 px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold">4. Profile</button>
  </div>

  <main class="flex-1 p-3 flex flex-col justify-center">

    <!-- 1. MOBILE LOGIN -->
    <section id="m-view-login" class="m-auth-panel bg-surface-card border border-outline-variant rounded-2xl p-5 shadow-sm flex flex-col gap-4">
      <div>
        <span class="text-[10px] font-bold uppercase tracking-wider text-gold-dark block">Restricted Access</span>
        <h1 class="font-headline text-lg font-bold text-navy">Administrator Sign In</h1>
      </div>
      <div class="flex gap-1.5 text-[11px]">
        <button type="button" data-lstate="default" class="ml-btn min-h-8 px-2.5 rounded bg-navy text-on-navy font-semibold">Default</button>
        <button type="button" data-lstate="invalid" class="ml-btn min-h-8 px-2.5 rounded bg-surface border border-outline-variant text-navy font-semibold">Invalid</button>
        <button type="button" data-lstate="locked" class="ml-btn min-h-8 px-2.5 rounded bg-surface border border-outline-variant text-navy font-semibold">Locked</button>
      </div>
      <div id="ml-invalid" class="hidden p-2.5 rounded-lg bg-error-soft text-error-dark text-xs font-semibold">Invalid email or password.</div>
      <div id="ml-locked" class="hidden p-2.5 rounded-lg bg-error-soft text-error-dark text-xs font-semibold">Locked: Try again in 15 minutes.</div>

      <input type="email" value="admin@rrenterprises.in" aria-label="Admin Email" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
      <input type="password" value="AdminPass@2026" aria-label="Password" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
      <button type="button" id="m-login-next" class="min-h-[44px] rounded-lg bg-gold text-on-gold font-title text-sm font-bold">Login</button>
      <button type="button" id="m-go-forgot" class="text-xs font-semibold text-info underline">Forgot Password?</button>
    </section>

    <!-- 2. MOBILE 6-BOX EMAIL OTP -->
    <section id="m-view-otp" class="m-auth-panel hidden bg-surface-card border border-outline-variant rounded-2xl p-5 shadow-sm flex flex-col gap-4 text-xs">
      <h2 class="font-headline text-lg font-bold text-navy">Enter Email OTP</h2>
      <p class="text-on-surface-variant">Code sent to <strong class="text-navy">ad***@rrenterprises.in</strong></p>
      <div class="grid grid-cols-6 gap-1.5">
        <input type="text" maxlength="1" value="4" aria-label="OTP 1" class="min-h-[44px] text-center font-bold rounded-lg border border-outline-variant text-navy">
        <input type="text" maxlength="1" value="8" aria-label="OTP 2" class="min-h-[44px] text-center font-bold rounded-lg border border-outline-variant text-navy">
        <input type="text" maxlength="1" value="2" aria-label="OTP 3" class="min-h-[44px] text-center font-bold rounded-lg border border-outline-variant text-navy">
        <input type="text" maxlength="1" value="9" aria-label="OTP 4" class="min-h-[44px] text-center font-bold rounded-lg border border-outline-variant text-navy">
        <input type="text" maxlength="1" value="1" aria-label="OTP 5" class="min-h-[44px] text-center font-bold rounded-lg border border-outline-variant text-navy">
        <input type="text" maxlength="1" value="6" aria-label="OTP 6" class="min-h-[44px] text-center font-bold rounded-lg border border-outline-variant text-navy">
      </div>
      <div class="flex justify-between"><span class="text-warning font-semibold">Attempts remaining: 2 of 3</span><span class="text-on-surface-variant">Resend 30s</span></div>
      <div class="p-2.5 rounded-lg bg-error-soft text-error-dark font-semibold">Locked: Too many attempts. Try again in 15 minutes.</div>
      <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="min-h-[44px] rounded-lg bg-gold text-on-gold font-title text-sm font-bold flex items-center justify-center">Verify &amp; Open Dashboard</a>
    </section>

    <!-- 3. MOBILE FORGOT PASSWORD -->
    <section id="m-view-forgot" class="m-auth-panel hidden bg-surface-card border border-outline-variant rounded-2xl p-5 shadow-sm flex flex-col gap-3 text-xs">
      <h2 class="font-headline text-lg font-bold text-navy">Reset Password</h2>
      <input type="email" value="admin@rrenterprises.in" aria-label="Admin Email" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
      <div class="p-2.5 rounded-lg bg-success-soft text-success font-semibold">If an account exists, a single-use reset link has been sent.</div>
      <input type="password" value="Strong#Admin2026" aria-label="New Password" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
      <button type="button" class="min-h-[44px] rounded-lg bg-gold text-on-gold font-title text-sm font-bold">Update Password</button>
    </section>

    <!-- 4. MOBILE ADMIN PROFILE -->
    <section id="m-view-profile" class="m-auth-panel hidden bg-surface-card border border-outline-variant rounded-2xl p-5 shadow-sm flex flex-col gap-3 text-xs">
      <h2 class="font-headline text-lg font-bold text-navy">Rajesh Sharma (Owner)</h2>
      <div class="p-3 rounded-lg bg-surface border border-outline-variant flex justify-between items-center">
        <span>Authenticator 2FA (TOTP)</span>
        <span class="px-2 py-0.5 rounded bg-navy text-gold font-bold">Configured</span>
      </div>
      <div class="p-3 rounded-lg bg-surface border border-outline-variant flex justify-between items-center">
        <span>Active Sessions (2)</span>
        <button type="button" class="text-error-dark font-bold underline">Revoke Others</button>
      </div>
    </section>

  </main>

  <script>
    (function () {
      const tabs = document.querySelectorAll('.m-auth-tab');
      const panels = document.querySelectorAll('.m-auth-panel');
      function show(v) {
        tabs.forEach((t) => {
          const act = t.dataset.view === v;
          t.classList.toggle('bg-navy', act);
          t.classList.toggle('text-on-navy', act);
          t.classList.toggle('bg-surface-card', !act);
          t.classList.toggle('text-navy', !act);
        });
        panels.forEach((p) => p.classList.toggle('hidden', p.id !== 'm-view-' + v));
      }
      tabs.forEach((t) => t.addEventListener('click', () => show(t.dataset.view)));
      document.getElementById('m-login-next').addEventListener('click', () => show('otp'));
      document.getElementById('m-go-forgot').addEventListener('click', () => show('forgot'));
      document.querySelectorAll('.ml-btn').forEach((b) => {
        b.addEventListener('click', () => {
          const s = b.dataset.lstate;
          document.getElementById('ml-invalid').classList.toggle('hidden', s !== 'invalid');
          document.getElementById('ml-locked').classList.toggle('hidden', s !== 'locked');
        });
      });
    })();
  </script>


</body></html>