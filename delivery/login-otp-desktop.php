<?php $pageTitle = 'Delivery Partner Login — RR Enterprises'; ?>
<?php include __DIR__ . '/../includes/delivery/head-shared-3.php'; ?>

<body class="bg-navy text-on-navy font-body min-h-[1024px] antialiased flex items-center justify-center p-8 overflow-x-hidden" data-stitch-vh="min-h-[1024px]===min-h-screen">
  <div class="w-full max-w-4xl grid grid-cols-12 bg-surface-card text-on-surface rounded-2xl overflow-hidden shadow-xl">
    <aside class="col-span-5 bg-navy text-on-navy p-8 flex flex-col justify-between border-r border-gold/20">
      <div class="flex items-center gap-3">
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-12 w-12 rounded-lg object-contain bg-surface-card p-1">
        <div>
          <span class="font-headline text-base font-bold text-gold block">RR DELIVERY</span>
          <span class="text-xs text-on-navy/80">Partner Dispatch Console</span>
        </div>
      </div>
      <div class="flex flex-col gap-3">
        <span class="inline-flex w-fit px-3 py-1 rounded-full bg-gold-soft text-gold-dark text-xs font-bold">Demo data</span>
        <h2 class="font-headline text-2xl font-bold leading-snug">High-Contrast Sunlight-Ready Dispatch</h2>
        <p class="text-xs text-on-navy/80">Assigned orders only. 6-digit email OTP verification with 3-attempt lock protection.</p>
      </div>
      <span class="text-xs text-on-navy/60">RR Enterprises • Staff Portal</span>
    </aside>

    <main class="col-span-7 p-8 flex flex-col justify-center gap-5">
      <div class="flex flex-wrap gap-2 text-xs">
        <button type="button" data-step="creds" class="dl-tab min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">1. Sign In</button>
        <button type="button" data-step="otp" class="dl-tab min-h-[44px] px-4 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">2. Email OTP</button>
        <button type="button" data-step="locked" class="dl-tab min-h-[44px] px-4 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">3. Locked</button>
        <button type="button" data-step="offline" class="dl-tab min-h-[44px] px-4 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Network Error</button>
      </div>

      <section id="step-creds" class="dl-panel flex flex-col gap-4">
        <h1 class="font-headline text-2xl font-bold text-navy">Partner Sign In</h1>
        <div>
          <label for="d-login-id" class="block text-xs font-bold text-navy mb-1">Email or Phone Number</label>
          <input id="d-login-id" type="text" value="rajesh.k@rrenterprises.in" class="w-full min-h-[48px] rounded-lg border-2 border-outline-variant px-3.5 text-sm font-medium focus:border-navy focus:ring-0">
        </div>
        <div>
          <label for="d-login-pw" class="block text-xs font-bold text-navy mb-1">Password</label>
          <input id="d-login-pw" type="password" value="••••••••••" class="w-full min-h-[48px] rounded-lg border-2 border-outline-variant px-3.5 text-sm font-medium focus:border-navy focus:ring-0">
        </div>
        <button type="button" id="d-go-otp" class="w-full min-h-[56px] rounded-xl bg-gold text-on-gold font-headline text-base font-bold flex items-center justify-center gap-2">
          <span>Send 6-Digit OTP</span>
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_forward</span>
        </button>
      </section>

      <section id="step-otp" class="dl-panel hidden flex flex-col gap-4">
        <div>
          <h1 class="font-headline text-2xl font-bold text-navy">Verify Email OTP</h1>
          <p class="text-xs text-on-surface-variant mt-1">6-digit code sent to <strong class="text-navy">r***@rrenterprises.in</strong></p>
        </div>
        <div class="grid grid-cols-6 gap-2.5">
          <input type="text" maxlength="1" value="4" aria-label="OTP digit 1" class="min-h-[56px] w-full text-center text-xl font-bold text-navy rounded-lg border-2 border-navy bg-surface">
          <input type="text" maxlength="1" value="8" aria-label="OTP digit 2" class="min-h-[56px] w-full text-center text-xl font-bold text-navy rounded-lg border-2 border-navy bg-surface">
          <input type="text" maxlength="1" value="2" aria-label="OTP digit 3" class="min-h-[56px] w-full text-center text-xl font-bold text-navy rounded-lg border-2 border-navy bg-surface">
          <input type="text" maxlength="1" value="9" aria-label="OTP digit 4" class="min-h-[56px] w-full text-center text-xl font-bold text-navy rounded-lg border-2 border-navy bg-surface">
          <input type="text" maxlength="1" value="1" aria-label="OTP digit 5" class="min-h-[56px] w-full text-center text-xl font-bold text-navy rounded-lg border-2 border-navy bg-surface">
          <input type="text" maxlength="1" value="7" aria-label="OTP digit 6" class="min-h-[56px] w-full text-center text-xl font-bold text-navy rounded-lg border-2 border-navy bg-surface">
        </div>
        <div class="flex items-center justify-between text-xs">
          <span class="px-2.5 py-1 rounded-md bg-warning-soft text-warning font-bold">Attempts remaining: 2 of 3</span>
          <span class="text-navy font-semibold">Resend in 00:30</span>
        </div>
        <a href="../delivery-home-desktop/DeliveryHomeDesktop.html" class="w-full min-h-[56px] rounded-xl bg-gold text-on-gold font-headline text-base font-bold flex items-center justify-center gap-2">Verify &amp; Start Shift</a>
      </section>

      <section id="step-locked" class="dl-panel hidden border-2 border-error rounded-xl p-6 text-center flex flex-col items-center gap-3">
        <span class="material-symbols-outlined text-[36px] text-error" aria-hidden="true">lock_clock</span>
        <h2 class="font-headline text-lg font-bold text-error-dark">Too many attempts. Try again in 15 minutes</h2>
        <span class="px-4 py-1.5 rounded-lg bg-error-soft text-error-dark font-bold tabular-nums">14:52 remaining</span>
        <button type="button" data-step="creds" class="dl-tab min-h-[56px] px-6 rounded-xl border-2 border-navy text-navy font-bold">Back to Sign In</button>
      </section>

      <section id="step-offline" class="dl-panel hidden border-2 border-error rounded-xl p-6 text-center flex flex-col items-center gap-3">
        <span class="material-symbols-outlined text-[36px] text-error" aria-hidden="true">wifi_off</span>
        <h2 class="font-headline text-lg font-bold text-navy">Network Error</h2>
        <p class="text-xs text-on-surface-variant">Cannot connect to RR Delivery servers. Check internet connection.</p>
        <button type="button" data-step="creds" class="dl-tab min-h-[56px] px-6 rounded-xl bg-gold text-on-gold font-bold">Retry</button>
      </section>
    </main>
  </div>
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
        t.classList.toggle('bg-surface', !active);
        t.classList.toggle('text-navy', !active);
      });
    }
    tabs.forEach(t => t.addEventListener('click', () => showStep(t.dataset.step)));
    document.getElementById('d-go-otp').addEventListener('click', () => showStep('otp'));
  </script>


</body></html>