<?php $pageTitle = 'Delivery Partner Login — RR Enterprises'; ?>
<?php include __DIR__ . '/../includes/delivery/head-shared-3.php'; ?>

<body class="bg-navy text-on-navy font-body min-h-[884px] antialiased flex flex-col justify-between p-4 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">
  <header class="flex items-center justify-between gap-2 pt-1">
    <div class="flex items-center gap-2.5">
      <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-10 w-10 rounded-lg object-contain bg-surface-card p-1">
      <div>
        <span class="font-headline text-sm font-bold text-gold block leading-tight">RR DELIVERY</span>
        <span class="text-[11px] text-on-navy/80">Partner App</span>
      </div>
    </div>
    <span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark text-[11px] font-bold">Demo data</span>
  </header>

  <main class="my-auto py-4 flex flex-col gap-3">
    <div class="flex flex-wrap gap-1.5 justify-center text-[11px]">
      <button type="button" data-step="creds" class="dl-tab min-h-[40px] px-3 rounded-lg bg-gold text-on-gold font-bold">1. Sign In</button>
      <button type="button" data-step="otp" class="dl-tab min-h-[40px] px-3 rounded-lg bg-navy-light text-on-navy border border-on-navy/20 font-semibold">2. Email OTP</button>
      <button type="button" data-step="locked" class="dl-tab min-h-[40px] px-3 rounded-lg bg-navy-light text-on-navy border border-on-navy/20 font-semibold">3. Locked</button>
      <button type="button" data-step="offline" class="dl-tab min-h-[40px] px-3 rounded-lg bg-navy-light text-on-navy border border-on-navy/20 font-semibold">Network Error</button>
    </div>

    <section id="step-creds" class="dl-panel bg-surface-card text-on-surface rounded-xl p-5 shadow-lg flex flex-col gap-4">
      <div>
        <h1 class="font-headline text-xl font-bold text-navy">Partner Sign In</h1>
        <p class="text-xs text-on-surface-variant mt-0.5">Enter your registered staff email or phone and password.</p>
      </div>
      <div class="flex flex-col gap-3">
        <div>
          <label for="m-login-id" class="block text-xs font-bold text-navy mb-1">Email or Phone Number</label>
          <input id="m-login-id" type="text" value="rajesh.k@rrenterprises.in" class="w-full min-h-[48px] rounded-lg border-2 border-outline-variant px-3.5 text-sm font-medium focus:border-navy focus:ring-0">
        </div>
        <div>
          <label for="m-login-pw" class="block text-xs font-bold text-navy mb-1">Password</label>
          <input id="m-login-pw" type="password" value="••••••••••" class="w-full min-h-[48px] rounded-lg border-2 border-outline-variant px-3.5 text-sm font-medium focus:border-navy focus:ring-0">
        </div>
      </div>
      <button type="button" id="m-go-otp" class="w-full min-h-[56px] rounded-xl bg-gold text-on-gold font-headline text-base font-bold flex items-center justify-center gap-2 shadow-sm">
        <span>Send 6-Digit OTP</span>
        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_forward</span>
      </button>
    </section>

    <section id="step-otp" class="dl-panel hidden bg-surface-card text-on-surface rounded-xl p-5 shadow-lg flex flex-col gap-4">
      <div>
        <h1 class="font-headline text-xl font-bold text-navy">Verify Email OTP</h1>
        <p class="text-xs text-on-surface-variant mt-1">6-digit code sent to <strong class="text-navy">r***@rrenterprises.in</strong></p>
      </div>
      <div class="grid grid-cols-6 gap-2" role="group" aria-label="6-digit OTP">
        <input type="text" inputmode="numeric" maxlength="1" value="4" aria-label="OTP digit 1" class="min-h-[56px] w-full text-center text-xl font-bold text-navy rounded-lg border-2 border-navy bg-surface">
        <input type="text" inputmode="numeric" maxlength="1" value="8" aria-label="OTP digit 2" class="min-h-[56px] w-full text-center text-xl font-bold text-navy rounded-lg border-2 border-navy bg-surface">
        <input type="text" inputmode="numeric" maxlength="1" value="2" aria-label="OTP digit 3" class="min-h-[56px] w-full text-center text-xl font-bold text-navy rounded-lg border-2 border-navy bg-surface">
        <input type="text" inputmode="numeric" maxlength="1" value="9" aria-label="OTP digit 4" class="min-h-[56px] w-full text-center text-xl font-bold text-navy rounded-lg border-2 border-navy bg-surface">
        <input type="text" inputmode="numeric" maxlength="1" value="1" aria-label="OTP digit 5" class="min-h-[56px] w-full text-center text-xl font-bold text-navy rounded-lg border-2 border-navy bg-surface">
        <input type="text" inputmode="numeric" maxlength="1" value="7" aria-label="OTP digit 6" class="min-h-[56px] w-full text-center text-xl font-bold text-navy rounded-lg border-2 border-navy bg-surface">
      </div>
      <div class="flex items-center justify-between text-xs">
        <span class="px-2.5 py-1 rounded-md bg-warning-soft text-warning font-bold">Attempts remaining: 2 of 3</span>
        <span class="text-navy font-semibold">Resend in 00:30</span>
      </div>
      <a href="../delivery-home-mobile/DeliveryHomeMobile.html" class="w-full min-h-[56px] rounded-xl bg-gold text-on-gold font-headline text-base font-bold flex items-center justify-center gap-2 shadow-sm">
        <span>Verify &amp; Start Shift</span>
        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">check_circle</span>
      </a>
    </section>

    <section id="step-locked" class="dl-panel hidden bg-surface-card text-on-surface rounded-xl p-5 shadow-lg border-2 border-error flex flex-col items-center text-center gap-3">
      <div class="w-14 h-14 rounded-full bg-error-soft text-error flex items-center justify-center">
        <span class="material-symbols-outlined text-[32px]" aria-hidden="true">lock_clock</span>
      </div>
      <h2 class="font-headline text-lg font-bold text-error-dark">OTP Locked</h2>
      <p class="text-sm font-semibold text-navy">Too many attempts. Try again in 15 minutes</p>
      <div class="px-4 py-2 rounded-lg bg-error-soft text-error-dark font-bold text-base tabular-nums">14:52 remaining</div>
      <button type="button" data-step="creds" class="dl-tab w-full min-h-[56px] rounded-xl border-2 border-navy text-navy font-bold text-sm mt-1">Back to Sign In</button>
    </section>

    <section id="step-offline" class="dl-panel hidden bg-surface-card text-on-surface rounded-xl p-5 shadow-lg border-2 border-error flex flex-col items-center text-center gap-3">
      <div class="w-14 h-14 rounded-full bg-error-soft text-error flex items-center justify-center">
        <span class="material-symbols-outlined text-[32px]" aria-hidden="true">wifi_off</span>
      </div>
      <h2 class="font-headline text-lg font-bold text-navy">Network Error</h2>
      <p class="text-xs text-on-surface-variant">Unable to reach RR Delivery authentication server. Check mobile data and retry.</p>
      <button type="button" data-step="creds" class="dl-tab w-full min-h-[56px] rounded-xl bg-gold text-on-gold font-bold text-sm">Retry Connection</button>
    </section>
  </main>

  <footer class="text-center text-[11px] text-on-navy/70 pb-1">
    RR Enterprises Delivery Partner App • Staff Only
  </footer>

  <script>
    const tabs = document.querySelectorAll('.dl-tab');
    const panels = document.querySelectorAll('.dl-panel');
    function showStep(id) {
      panels.forEach(p => p.classList.toggle('hidden', p.id !== 'step-' + id));
      tabs.forEach(t => {
        if (!t.dataset.step) return;
        const active = t.dataset.step === id;
        t.classList.toggle('bg-gold', active);
        t.classList.toggle('text-on-gold', active);
        t.classList.toggle('font-bold', active);
        t.classList.toggle('bg-navy-light', !active);
        t.classList.toggle('text-on-navy', !active);
      });
    }
    tabs.forEach(t => t.addEventListener('click', () => showStep(t.dataset.step)));
    document.getElementById('m-go-otp').addEventListener('click', () => showStep('otp'));
  </script>


</body></html>