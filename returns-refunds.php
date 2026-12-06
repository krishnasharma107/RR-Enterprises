<?php require_once __DIR__ . '/includes/device.php'; ?>
<?php if (rr_is_mobile()) { ?>
<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Returns and Refunds — RR Enterprises</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            'navy': '#0B1F3A', 'on-navy': '#FFFFFF', 'gold': '#C9A227', 'on-gold': '#0B1F3A', 'gold-soft': '#F8F1D9',
            'surface': '#F5F7FA', 'on-surface': '#0B1F3A', 'on-surface-variant': '#475569', 'surface-card': '#FFFFFF', 'outline-variant': '#E2E8F0',
            'rating-green': '#15803D', 'whatsapp': '#15803D', 'on-whatsapp': '#FFFFFF', 'error': '#DC2626',
          },
          fontFamily: { 'headline': ['"Poppins"', 'sans-serif'], 'body': ['"Inter"', 'sans-serif'], 'label': ['"Inter"', 'sans-serif'] },
        },
      },
    };
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Poppins:wght@500;600;700&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>html, body { font-family: 'Inter', sans-serif; } .material-symbols-outlined { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; }</style>
<?php include __DIR__ . '/includes/screen-switch.php'; ?>
</head>
<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-24 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">
    <?php include __DIR__ . '/includes/storefront/header-mobile-1.php'; ?>


    <main class="flex-1 flex flex-col gap-5 pb-6">
      <section class="bg-navy text-on-navy px-4 py-6 flex flex-col gap-2 border-b border-gold/30">
        <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs text-on-navy/75"><a href="index.php">Home</a><span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span><span class="text-gold font-semibold">Returns &amp; Refunds</span></nav>
        <h1 class="font-headline text-2xl font-bold">Returns and Refunds</h1>
        <p class="text-[14px] text-on-navy/85">Eligibility, 9-step process, return request form, and refund tracking (Demo data window: 7 days).</p>
      </section>

      <div class="px-4 flex flex-col gap-4">
        <div class="bg-error/10 border border-error rounded-xl p-3.5 text-xs font-semibold text-navy flex items-start gap-2">
          <span class="material-symbols-outlined text-error text-[20px] shrink-0" aria-hidden="true">gpp_maybe</span>
          <span>RR Enterprises will never ask for your card PIN, CVV, UPI PIN or OTP in a return form.</span>
        </div>

        <section class="bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm flex flex-col gap-2.5 text-sm">
          <h2 class="font-headline text-base font-bold text-navy">Eligibility</h2>
          <p class="text-on-surface-variant"><strong class="text-rating-green">Eligible:</strong> Damaged, defective, wrong item, or unused size exchange in original packaging.</p>
          <p class="text-on-surface-variant"><strong class="text-error">Non-returnable:</strong> Custom rank accessories and personalised items unless defective.</p>
        </section>

        <section class="bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm flex flex-col gap-3">
          <h2 class="font-headline text-base font-bold text-navy">Request a Return</h2>
          <form id="m-ret-form" class="flex flex-col gap-3">
            <input type="text" required value="RRE-2026-1042" aria-label="Order ID" class="min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
            <input type="email" required value="officer@example.com" aria-label="Email" class="min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
            <select aria-label="Reason" class="min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy"><option>Size exchange required</option><option>Damaged / Defective</option></select>
            <textarea rows="2" placeholder="Describe the issue..." class="rounded-lg border border-outline-variant p-3 text-sm text-navy"></textarea>
            <button type="submit" class="min-h-[48px] rounded-lg bg-gold text-on-gold font-bold text-sm">Submit Return Request</button>
          </form>
          <p id="m-ret-ok" class="hidden text-xs font-semibold text-rating-green">Submitted (Demo data). Ref: RET-2026-8841</p>
        </section>
      </div>
    </main>

    <footer class="bg-navy text-on-navy px-4 py-6 flex flex-col gap-3 border-t border-gold/30 text-xs">
      <div class="flex flex-wrap gap-4"><a href="about.php">About</a><a href="contact.php">Contact</a><a href="faq.php">FAQ</a><a href="privacy-policy.php">Privacy</a><a href="terms.php">Terms</a><a href="shipping-policy.php">Shipping</a><a href="return-policy.php" class="text-gold font-semibold">Returns</a></div>
      <span class="text-on-navy/70">© 2026 RR Enterprises. All rights reserved.</span>
    </footer>

    <nav id="mobile-bottom-nav" aria-label="Primary Mobile Navigation" class="fixed bottom-0 inset-x-0 z-50 bg-navy text-on-navy border-t border-gold/40 shadow-lg">
      <div class="grid grid-cols-5">
        <a href="index.php" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy hover:text-gold"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">home</span><span class="font-label text-[11px] font-medium">Home</span></a>
        <a href="shop.php" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy hover:text-gold"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">storefront</span><span class="font-label text-[11px] font-medium">Shop</span></a>
        <a href="shop.php#search" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy hover:text-gold"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">search</span><span class="font-label text-[11px] font-medium">Search</span></a>
        <a href="cart.php" class="relative flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy hover:text-gold"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">shopping_cart</span><span class="absolute top-1.5 right-4 min-w-4 h-4 px-1 rounded-full bg-gold text-on-gold text-[10px] font-bold flex items-center justify-center tabular-nums">2</span><span class="font-label text-[11px] font-medium">Cart</span></a>
        <a href="account.php" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy hover:text-gold"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">person</span><span class="font-label text-[11px] font-medium">Account</span></a>
      </div>
    </nav>
  </div>
  <script>
    const nav = document.getElementById('mobile-bottom-nav');
    document.addEventListener('focusin', (e) => { if (e.target.matches('input, textarea, select')) nav?.classList.add('hidden'); });
    document.addEventListener('focusout', () => { setTimeout(() => { if (!document.activeElement?.matches('input, textarea, select')) nav?.classList.remove('hidden'); }, 100); });
    document.getElementById('m-ret-form')?.addEventListener('submit', (e) => { e.preventDefault(); document.getElementById('m-ret-ok')?.classList.remove('hidden'); });
  </script>


</body></html><?php } else { ?>
<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Returns and Refunds — RR Enterprises</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            'navy': '#0B1F3A', 'on-navy': '#FFFFFF', 'navy-light': '#163259', 'gold': '#C9A227', 'gold-dark': '#7C6010', 'on-gold': '#0B1F3A', 'gold-soft': '#F8F1D9',
            'surface': '#F5F7FA', 'on-surface': '#0B1F3A', 'on-surface-variant': '#475569', 'surface-card': '#FFFFFF', 'outline-variant': '#E2E8F0',
            'rating-green': '#15803D', 'on-rating-green': '#FFFFFF', 'whatsapp': '#15803D', 'on-whatsapp': '#FFFFFF', 'error': '#DC2626',
          },
          fontFamily: { 'headline': ['"Poppins"', 'sans-serif'], 'body': ['"Inter"', 'sans-serif'], 'label': ['"Inter"', 'sans-serif'] },
        },
      },
    };
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Poppins:wght@500;600;700&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>html, body { font-family: 'Inter', sans-serif; } .material-symbols-outlined { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; }</style>
<?php include __DIR__ . '/includes/screen-switch.php'; ?>
</head>
<body class="bg-surface text-on-surface font-body min-h-[1024px] antialiased" data-stitch-vh="min-h-[1024px]===min-h-screen">
  <div class="min-h-[1024px] flex flex-col overflow-x-hidden" data-stitch-vh="min-h-[1024px]===min-h-screen">
    <!-- Top Bar & Header -->
    <div class="bg-navy text-on-navy py-2 px-6 border-b border-gold/30">
      <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-4 text-[12px] font-medium">
        <div class="flex items-center gap-4">
          <span class="inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-gold text-[16px]" aria-hidden="true">local_shipping</span><span>Free Delivery Above ₹999 Across India (Demo data)</span></span>
          <span class="text-on-navy/30">|</span>
          <a href="tel:+919999999999" class="hover:text-gold">+91 99999 99999</a>
        </div>
        <div class="flex items-center gap-4"><a href="orders.php" class="hover:text-gold">Track Order</a></div>
      </div>
    </div>

    <?php include __DIR__ . '/includes/storefront/header-desktop-2.php'; ?>


    <main class="flex-1 flex flex-col gap-10 pb-16">
      <!-- Hero -->
      <section class="bg-navy text-on-navy border-b border-gold/30">
        <div class="max-w-7xl mx-auto px-6 py-10 flex flex-col gap-4">
          <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-on-navy/75">
            <a href="index.php" class="hover:text-gold">Home</a><span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span><span class="text-gold font-semibold">Returns and Refunds</span>
          </nav>
          <div class="flex flex-wrap items-end justify-between gap-6">
            <div class="max-w-2xl flex flex-col gap-2">
              <h1 class="font-headline text-3xl lg:text-4xl font-bold">Returns and Refunds</h1>
              <p class="text-[15px] text-on-navy/85 leading-relaxed">Clear return eligibility, 9-step return workflow, live return request form, and refund tracking. Active return window: 7 days from delivery (Demo data, governed by admin settings).</p>
            </div>
            <div class="flex flex-wrap gap-2.5">
              <a href="#return-request-form" class="px-5 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold font-bold text-sm inline-flex items-center gap-1.5">Request a Return</a>
              <a href="orders.php" class="px-4 py-2.5 min-h-[44px] rounded-lg border border-gold text-gold font-semibold text-sm inline-flex items-center">Track Return</a>
              <button type="button" onclick="window.print()" class="px-4 py-2.5 min-h-[44px] rounded-lg border border-on-navy/30 text-on-navy text-sm font-semibold inline-flex items-center gap-1"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">print</span>Print</button>
            </div>
          </div>
        </div>
      </section>

      <!-- Security Warning Banner -->
      <section class="max-w-7xl mx-auto w-full px-6">
        <div class="bg-error/10 border border-error rounded-xl p-4 flex items-center gap-3 text-navy">
          <span class="material-symbols-outlined text-error text-[24px] shrink-0" aria-hidden="true">gpp_maybe</span>
          <p class="text-sm font-semibold">Security Warning: RR Enterprises will never ask for your card PIN, CVV, UPI PIN or OTP in a return form.</p>
        </div>
      </section>

      <!-- Eligibility Cards -->
      <section class="max-w-7xl mx-auto w-full px-6 flex flex-col gap-4">
        <h2 class="font-headline text-xl font-bold text-navy">Return Eligibility Overview</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
          <div class="bg-surface-card border border-rating-green/40 rounded-xl p-5 shadow-sm flex flex-col gap-2">
            <span class="text-xs font-bold uppercase text-rating-green">Eligible</span>
            <h3 class="font-headline text-base font-bold text-navy">Damaged or Wrong Item</h3>
            <p class="text-sm text-on-surface-variant">Full replacement or refund if delivered damaged, defective, or incorrect.</p>
          </div>
          <div class="bg-surface-card border border-rating-green/40 rounded-xl p-5 shadow-sm flex flex-col gap-2">
            <span class="text-xs font-bold uppercase text-rating-green">Eligible</span>
            <h3 class="font-headline text-base font-bold text-navy">Size Exchange (Unused)</h3>
            <p class="text-sm text-on-surface-variant">Unused footwear, caps, or belts in original packaging with tags intact within the return window.</p>
          </div>
          <div class="bg-surface-card border border-error/40 rounded-xl p-5 shadow-sm flex flex-col gap-2">
            <span class="text-xs font-bold uppercase text-error">Non-Returnable</span>
            <h3 class="font-headline text-base font-bold text-navy">Custom Rank &amp; Personalised</h3>
            <p class="text-sm text-on-surface-variant">Custom-embroidered epaulettes, crests, and engraved nameplates unless defective on arrival.</p>
          </div>
          <div class="bg-surface-card border border-gold/50 rounded-xl p-5 shadow-sm flex flex-col gap-2">
            <span class="text-xs font-bold uppercase text-gold-dark">Special Terms</span>
            <h3 class="font-headline text-base font-bold text-navy">Bulk &amp; Academy Orders</h3>
            <p class="text-sm text-on-surface-variant">Governed by batch inspection and agreed quotation terms.</p>
          </div>
        </div>
      </section>

      <!-- 9-Step Return Process & 11 Status Chips -->
      <section class="max-w-7xl mx-auto w-full px-6 grid grid-cols-12 gap-8">
        <div class="col-span-12 lg:col-span-7 bg-surface-card border border-outline-variant rounded-xl p-6 shadow-sm flex flex-col gap-4">
          <h2 class="font-headline text-lg font-bold text-navy">9-Step Return &amp; Replacement Process</h2>
          <ol class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
            <li class="p-3 rounded-lg bg-surface border border-outline-variant"><strong class="text-navy">1. Select Order</strong><br>Verify via Email OTP or Order + Email.</li>
            <li class="p-3 rounded-lg bg-surface border border-outline-variant"><strong class="text-navy">2. Choose Item &amp; Qty</strong><br>Pick eligible product &amp; quantity.</li>
            <li class="p-3 rounded-lg bg-surface border border-outline-variant"><strong class="text-navy">3. Reason &amp; Photos</strong><br>Add reason, notes &amp; clear photos.</li>
            <li class="p-3 rounded-lg bg-surface border border-outline-variant"><strong class="text-navy">4. Resolution</strong><br>Choose Replacement or Refund.</li>
            <li class="p-3 rounded-lg bg-surface border border-outline-variant"><strong class="text-navy">5. Submit Request</strong><br>Receive Return Reference ID.</li>
            <li class="p-3 rounded-lg bg-surface border border-outline-variant"><strong class="text-navy">6. Admin Review</strong><br>Eligibility &amp; photo verification.</li>
            <li class="p-3 rounded-lg bg-surface border border-outline-variant"><strong class="text-navy">7. Pickup Scheduled</strong><br>Reverse pickup or drop-off.</li>
            <li class="p-3 rounded-lg bg-surface border border-outline-variant"><strong class="text-navy">8. Quality Check</strong><br>Item inspected at warehouse.</li>
            <li class="p-3 rounded-lg bg-surface border border-rating-green/40"><strong class="text-rating-green">9. Refund / Replace</strong><br>Payout or replacement dispatched.</li>
          </ol>
        </div>

        <div class="col-span-12 lg:col-span-5 bg-surface-card border border-outline-variant rounded-xl p-6 shadow-sm flex flex-col gap-4">
          <h2 class="font-headline text-lg font-bold text-navy">11 Return Status Stages</h2>
          <div class="flex flex-wrap gap-2 text-xs">
            <span class="px-2.5 py-1 rounded-full bg-surface border border-outline-variant font-semibold text-navy">1. Request Submitted</span>
            <span class="px-2.5 py-1 rounded-full bg-surface border border-outline-variant font-semibold text-navy">2. Under Review</span>
            <span class="px-2.5 py-1 rounded-full bg-gold-soft border border-gold font-semibold text-navy">3. Approved</span>
            <span class="px-2.5 py-1 rounded-full bg-surface border border-outline-variant font-semibold text-navy">4. Pickup Scheduled</span>
            <span class="px-2.5 py-1 rounded-full bg-surface border border-outline-variant font-semibold text-navy">5. Picked Up</span>
            <span class="px-2.5 py-1 rounded-full bg-surface border border-outline-variant font-semibold text-navy">6. Received at Warehouse</span>
            <span class="px-2.5 py-1 rounded-full bg-surface border border-outline-variant font-semibold text-navy">7. Inspection Passed</span>
            <span class="px-2.5 py-1 rounded-full bg-error text-on-navy font-semibold">8. Rejected</span>
            <span class="px-2.5 py-1 rounded-full bg-rating-green text-on-rating-green font-semibold">9. Refund Initiated</span>
            <span class="px-2.5 py-1 rounded-full bg-rating-green text-on-rating-green font-semibold">10. Refund Completed</span>
            <span class="px-2.5 py-1 rounded-full bg-navy text-on-navy font-semibold">11. Closed</span>
          </div>
          <div class="text-xs text-on-surface-variant border-t border-outline-variant pt-3 flex flex-col gap-1">
            <p><strong class="text-navy">Online Refunds:</strong> Credited back to original Razorpay payment method.</p>
            <p><strong class="text-navy">COD Refunds:</strong> Issued via verified bank transfer / UPI.</p>
            <p><strong class="text-navy">Shipping Deductions:</strong> Non-defective returns may deduct forward/reverse shipping as per admin settings.</p>
          </div>
        </div>
      </section>

      <!-- Interactive Return Request Form -->
      <section id="return-request-form" class="max-w-7xl mx-auto w-full px-6">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-6 lg:p-8 shadow-sm flex flex-col gap-6">
          <div class="flex flex-wrap items-center justify-between gap-2 border-b border-outline-variant pb-4">
            <div>
              <h2 class="font-headline text-xl font-bold text-navy">Submit a Return Request</h2>
              <p class="text-sm text-on-surface-variant">Verify via Email OTP or Guest Order ID + Email, then complete item details.</p>
            </div>
            <span class="text-xs px-3 py-1 rounded-full bg-gold-soft text-navy font-semibold">Demo Interactive Form</span>
          </div>

          <form id="ret-form" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
              <label for="ret-order" class="text-xs font-semibold uppercase text-navy">Order ID (Email OTP / Guest Verification)</label>
              <input id="ret-order" type="text" required value="RRE-2026-1042" class="min-h-[48px] rounded-lg border border-outline-variant px-3.5 text-sm text-navy">
            </div>
            <div class="flex flex-col gap-1.5">
              <label for="ret-email" class="text-xs font-semibold uppercase text-navy">Registered Email</label>
              <input id="ret-email" type="email" required value="officer@example.com" class="min-h-[48px] rounded-lg border border-outline-variant px-3.5 text-sm text-navy">
            </div>
            <div class="flex flex-col gap-1.5">
              <label for="ret-item" class="text-xs font-semibold uppercase text-navy">Select Item</label>
              <select id="ret-item" class="min-h-[48px] rounded-lg border border-outline-variant px-3.5 text-sm text-navy">
                <option>White Uniform Shoes — UK 9 (Qty: 1)</option>
                <option>Indian Navy Peak Cap — 58 cm (Qty: 1)</option>
              </select>
            </div>
            <div class="flex flex-col gap-1.5">
              <label for="ret-reason" class="text-xs font-semibold uppercase text-navy">Return Reason</label>
              <select id="ret-reason" class="min-h-[48px] rounded-lg border border-outline-variant px-3.5 text-sm text-navy">
                <option>Size exchange required</option>
                <option>Damaged in transit</option>
                <option>Defective item</option>
                <option>Wrong item delivered</option>
              </select>
            </div>
            <div class="flex flex-col gap-1.5">
              <label for="ret-res" class="text-xs font-semibold uppercase text-navy">Preferred Resolution</label>
              <select id="ret-res" class="min-h-[48px] rounded-lg border border-outline-variant px-3.5 text-sm text-navy">
                <option>Size Replacement</option>
                <option>Refund to Original Payment / Bank</option>
              </select>
            </div>
            <div class="flex flex-col gap-1.5">
              <label for="ret-photo" class="text-xs font-semibold uppercase text-navy">Upload Item Photos</label>
              <input id="ret-photo" type="file" accept="image/*" multiple class="min-h-[48px] rounded-lg border border-outline-variant p-2 text-sm text-navy bg-surface">
            </div>
            <div class="md:col-span-2 flex flex-col gap-1.5">
              <label for="ret-desc" class="text-xs font-semibold uppercase text-navy">Description</label>
              <textarea id="ret-desc" rows="3" placeholder="Describe the issue or replacement size needed..." class="rounded-lg border border-outline-variant p-3.5 text-sm text-navy"></textarea>
            </div>
            <div class="md:col-span-2 flex flex-wrap items-center justify-between gap-3 pt-2">
              <div class="flex flex-wrap gap-2">
                <a href="orders.php" class="px-4 py-2.5 min-h-[44px] rounded-lg border border-navy text-navy text-sm font-semibold inline-flex items-center">My Orders</a>
                <a href="shipping-policy.php" class="px-4 py-2.5 min-h-[44px] rounded-lg border border-outline-variant text-navy text-sm font-semibold inline-flex items-center">Shipping Policy</a>
                <a href="faq.php" class="px-4 py-2.5 min-h-[44px] rounded-lg border border-outline-variant text-navy text-sm font-semibold inline-flex items-center">Return FAQ</a>
              </div>
              <button type="submit" class="px-6 py-3 min-h-[48px] rounded-lg bg-gold text-on-gold font-bold text-sm hover:opacity-95">Submit Return Request</button>
            </div>
          </form>

          <div id="ret-confirm" class="hidden p-4 rounded-lg bg-rating-green/10 border border-rating-green text-sm text-navy flex items-center gap-2">
            <span class="material-symbols-outlined text-rating-green" aria-hidden="true">check_circle</span>
            <span>Return request submitted (Demo data). Reference Number: <strong class="tabular-nums">RET-2026-8841</strong>. Track status in My Orders.</span>
          </div>
        </div>
      </section>
    </main>

    <footer class="bg-navy text-on-navy border-t border-gold/30">
      <div class="max-w-7xl mx-auto px-6 py-8 flex flex-wrap items-center justify-between gap-4 text-xs">
        <div class="flex flex-wrap items-center gap-4"><a href="about.php">About Us</a><a href="contact.php">Contact Us</a><a href="faq.php">FAQ</a><a href="privacy-policy.php">Privacy Policy</a><a href="terms.php">Terms &amp; Conditions</a><a href="shipping-policy.php">Shipping Policy</a><a href="return-policy.php" class="text-gold font-semibold">Return and Refund</a></div>
        <p class="text-on-navy/70">© 2026 RR Enterprises. All rights reserved.</p>
      </div>
    </footer>
  </div>
  <script>
    document.getElementById('ret-form')?.addEventListener('submit', (e) => {
      e.preventDefault();
      document.getElementById('ret-confirm')?.classList.remove('hidden');
    });
  </script>


</body></html><?php } ?>