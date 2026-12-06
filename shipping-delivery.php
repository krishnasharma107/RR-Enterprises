<?php require_once __DIR__ . '/includes/device.php'; ?>
<?php if (rr_is_mobile()) { ?>
<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Shipping and Delivery — RR Enterprises</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            'navy': '#0B1F3A', 'on-navy': '#FFFFFF', 'navy-light': '#163259', 'gold': '#C9A227', 'on-gold': '#0B1F3A', 'gold-soft': '#F8F1D9',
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
<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-24 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">
    <?php include __DIR__ . '/includes/storefront/header-mobile-1.php'; ?>


    <main class="flex-1 flex flex-col gap-5 pb-6">
      <section class="bg-navy text-on-navy px-4 py-6 flex flex-col gap-2 border-b border-gold/30">
        <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs text-on-navy/75"><a href="index.php">Home</a><span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span><span class="text-gold font-semibold">Shipping &amp; Delivery</span></nav>
        <h1 class="font-headline text-2xl font-bold">Shipping and Delivery</h1>
        <p class="text-[14px] text-on-navy/85">Check PIN serviceability, delivery estimates, and free shipping rules.</p>
      </section>

      <div class="px-4 flex flex-col gap-4">
        <!-- Mobile PIN Checker -->
        <section class="bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm flex flex-col gap-3">
          <h2 class="font-headline text-base font-bold text-navy">Check PIN Code</h2>
          <form id="m-pin-form" class="flex flex-col gap-2.5">
            <input id="m-pin-input" type="text" inputmode="numeric" maxlength="6" placeholder="Enter 6-digit PIN (e.g. 110010)" class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-[15px] text-navy tabular-nums">
            <button type="submit" class="w-full min-h-[48px] rounded-lg bg-gold text-on-gold font-bold text-sm">Check Availability</button>
          </form>
          <div id="m-pin-result" class="p-3 rounded-lg bg-surface border border-outline-variant text-xs text-on-surface-variant">Enter a 6-digit PIN code to check delivery &amp; COD availability.</div>
        </section>

        <!-- Timeline -->
        <section class="bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm flex flex-col gap-3">
          <h2 class="font-headline text-base font-bold text-navy">Delivery Timeline</h2>
          <div class="grid grid-cols-2 gap-2.5 text-xs">
            <div class="p-2.5 rounded-lg bg-surface border border-outline-variant"><span class="font-bold text-navy">1. Confirmed</span></div>
            <div class="p-2.5 rounded-lg bg-surface border border-outline-variant"><span class="font-bold text-navy">2. Processing</span></div>
            <div class="p-2.5 rounded-lg bg-surface border border-outline-variant"><span class="font-bold text-navy">3. Packed</span></div>
            <div class="p-2.5 rounded-lg bg-surface border border-outline-variant"><span class="font-bold text-navy">4. Shipped</span></div>
            <div class="p-2.5 rounded-lg bg-surface border border-outline-variant"><span class="font-bold text-navy">5. Out for Delivery</span></div>
            <div class="p-2.5 rounded-lg bg-surface border border-rating-green/40"><span class="font-bold text-rating-green">6. Delivered</span></div>
          </div>
          <div class="grid grid-cols-2 gap-2 pt-1">
            <a href="orders.php" class="min-h-[44px] rounded-lg bg-gold text-on-gold font-bold text-xs inline-flex items-center justify-center">Track My Order</a>
            <a href="return-policy.php" class="min-h-[44px] rounded-lg border border-navy text-navy font-semibold text-xs inline-flex items-center justify-center">Return Policy</a>
          </div>
        </section>

        <!-- Key Policies -->
        <article class="bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm flex flex-col gap-3 text-[15px] leading-relaxed text-on-surface-variant">
          <h2 class="font-headline text-base font-bold text-navy">Shipping Guidelines</h2>
          <p><strong>1. Processing:</strong> 1–2 business days for in-stock items (Demo data). Custom rank accessories take additional crafting time.</p>
          <p><strong>2. Free Shipping:</strong> Orders above the admin-configured threshold (Demo data: ₹999) ship free.</p>
          <p><strong>3. COD &amp; Tracking:</strong> COD is subject to PIN code eligibility. Live tracking is available in My Orders.</p>
          <p><strong>4. Bulk &amp; Base Delivery:</strong> Bulk 20+ sets ship via dedicated cargo. Provide gate contact details for cantonment deliveries.</p>
        </article>
      </div>
    </main>

    <footer class="bg-navy text-on-navy px-4 py-6 flex flex-col gap-3 border-t border-gold/30 text-xs">
      <div class="flex flex-wrap gap-4"><a href="about.php">About</a><a href="contact.php">Contact</a><a href="faq.php">FAQ</a><a href="privacy-policy.php">Privacy</a><a href="terms.php">Terms</a><a href="shipping-policy.php" class="text-gold font-semibold">Shipping</a><a href="return-policy.php">Returns</a></div>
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
    document.getElementById('m-pin-form')?.addEventListener('submit', (e) => {
      e.preventDefault();
      const pin = (document.getElementById('m-pin-input').value || '').trim();
      const res = document.getElementById('m-pin-result');
      if (!/^\d{6}$/.test(pin)) { res.className = 'p-3 rounded-lg bg-error/10 border border-error text-xs text-error font-semibold'; res.textContent = 'Enter a valid 6-digit PIN code.'; return; }
      if (pin === '799999') { res.className = 'p-3 rounded-lg bg-error/10 border border-error text-xs text-error font-semibold'; res.textContent = 'PIN 799999 is currently not serviceable.'; return; }
      res.className = 'p-3 rounded-lg bg-rating-green/10 border border-rating-green text-xs text-navy';
      res.innerHTML = '<strong class="text-rating-green">Serviceable (Demo data):</strong> Est. 2–4 days • Free above ₹999 • COD Available';
    });
  </script>


</body></html><?php } else { ?>
<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Shipping and Delivery — RR Enterprises</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            'navy': '#0B1F3A',
            'on-navy': '#FFFFFF',
            'navy-light': '#163259',
            'gold': '#C9A227',
            'gold-dark': '#7C6010',
            'on-gold': '#0B1F3A',
            'gold-soft': '#F8F1D9',
            'surface': '#F5F7FA',
            'on-surface': '#0B1F3A',
            'on-surface-variant': '#475569',
            'surface-card': '#FFFFFF',
            'outline-variant': '#E2E8F0',
            'rating-green': '#15803D',
            'on-rating-green': '#FFFFFF',
            'whatsapp': '#15803D',
            'on-whatsapp': '#FFFFFF',
            'error': '#DC2626',
          },
          fontFamily: { 'headline': ['"Poppins"', 'sans-serif'], 'body': ['"Inter"', 'sans-serif'], 'label': ['"Inter"', 'sans-serif'] },
        },
      },
    };
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Poppins:wght@500;600;700&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>
    html, body { font-family: 'Inter', sans-serif; }
    .material-symbols-outlined { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; }
  </style>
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
        <div class="flex items-center gap-4">
          <a href="orders.php" class="hover:text-gold">Track Order</a>
          <span class="text-on-navy/30">|</span>
          <a href="contact.php?type=bulk-order" class="text-gold font-semibold">Bulk Quotes</a>
        </div>
      </div>
    </div>

    <?php include __DIR__ . '/includes/storefront/header-desktop-2.php'; ?>


    <main class="flex-1 flex flex-col gap-10 pb-16">
      <!-- Hero -->
      <section class="bg-navy text-on-navy border-b border-gold/30">
        <div class="max-w-7xl mx-auto px-6 py-10 flex flex-col gap-4">
          <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-on-navy/75">
            <a href="index.php" class="hover:text-gold">Home</a>
            <span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span>
            <span class="text-gold font-semibold" aria-current="page">Shipping and Delivery</span>
          </nav>
          <div class="flex flex-wrap items-end justify-between gap-6">
            <div class="max-w-2xl flex flex-col gap-2">
              <h1 class="font-headline text-3xl lg:text-4xl font-bold">Shipping and Delivery</h1>
              <p class="text-[15px] text-on-navy/85 leading-relaxed">Check PIN code serviceability, delivery estimates, shipping charges, and Cash on Delivery availability across India.</p>
            </div>
            <div class="flex flex-wrap gap-2.5">
              <button type="button" onclick="window.print()" class="px-4 py-2.5 min-h-[44px] rounded-lg border border-gold text-gold text-sm font-semibold inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">print</span>Print</button>
              <button id="ship-share-btn" type="button" class="px-4 py-2.5 min-h-[44px] rounded-lg border border-on-navy/30 text-on-navy text-sm font-semibold inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">share</span>Share</button>
            </div>
          </div>
        </div>
      </section>

      <!-- Interactive PIN Code Checker + Visual Timeline -->
      <section class="max-w-7xl mx-auto w-full px-6 grid grid-cols-12 gap-8 items-start">
        <div class="col-span-12 lg:col-span-5 bg-surface-card border border-outline-variant rounded-xl p-6 shadow-sm flex flex-col gap-4">
          <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-gold text-[24px]" aria-hidden="true">pin_drop</span>
            <h2 class="font-headline text-lg font-bold text-navy">Check PIN Code Availability</h2>
          </div>
          <p class="text-sm text-on-surface-variant">Enter a 6-digit Indian PIN code (try <span class="font-semibold text-navy">110010</span> for serviceable, <span class="font-semibold text-navy">799999</span> for not serviceable).</p>
          <form id="pin-check-form" class="flex flex-col gap-3">
            <label for="pin-input" class="text-xs font-semibold uppercase tracking-wider text-navy">Delivery PIN Code</label>
            <div class="flex gap-2">
              <input id="pin-input" type="text" inputmode="numeric" maxlength="6" placeholder="e.g. 110010" class="flex-1 min-h-[48px] rounded-lg border border-outline-variant px-3.5 text-[15px] text-navy tabular-nums focus:border-navy focus:ring-1 focus:ring-navy">
              <button type="submit" class="px-5 min-h-[48px] rounded-lg bg-gold text-on-gold font-bold text-sm hover:opacity-95 shrink-0">Check Availability</button>
            </div>
          </form>

          <!-- State Demo Chips -->
          <div class="flex flex-wrap gap-1.5 text-[11px]">
            <span class="text-on-surface-variant font-medium mr-1">Preview states:</span>
            <button type="button" data-pin-state="idle" class="pin-state-chip px-2 py-1 rounded bg-surface border border-outline-variant text-navy font-medium">Idle</button>
            <button type="button" data-pin-state="loading" class="pin-state-chip px-2 py-1 rounded bg-surface border border-outline-variant text-navy font-medium">Loading</button>
            <button type="button" data-pin-state="serviceable" class="pin-state-chip px-2 py-1 rounded bg-surface border border-outline-variant text-rating-green font-semibold">Serviceable</button>
            <button type="button" data-pin-state="not_serviceable" class="pin-state-chip px-2 py-1 rounded bg-surface-card border border-outline-variant text-error font-medium">Not Serviceable</button>
            <button type="button" data-pin-state="invalid" class="pin-state-chip px-2 py-1 rounded bg-surface-card border border-outline-variant text-error font-medium">Invalid</button>
            <button type="button" data-pin-state="unavailable" class="pin-state-chip px-2 py-1 rounded bg-surface border border-outline-variant text-on-surface-variant font-medium">Service Unavailable</button>
          </div>

          <!-- PIN Result Box -->
          <div id="pin-result-box" class="p-4 rounded-lg bg-surface border border-outline-variant text-sm">
            <p class="text-on-surface-variant">Enter your 6-digit PIN code above to check delivery availability, estimated days, shipping charge, and COD eligibility.</p>
          </div>
        </div>

        <!-- Visual 6-Stage Delivery Timeline -->
        <div class="col-span-12 lg:col-span-7 bg-surface-card border border-outline-variant rounded-xl p-6 shadow-sm flex flex-col gap-5">
          <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="font-headline text-lg font-bold text-navy">Order Dispatch &amp; Delivery Timeline</h2>
            <span class="text-xs px-2.5 py-1 rounded-full bg-gold-soft text-navy font-semibold">Free Shipping ₹999+ (Admin Setting — Demo data)</span>
          </div>
          <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
            <div class="p-3.5 rounded-lg bg-surface border border-outline-variant flex flex-col gap-1.5">
              <span class="w-8 h-8 rounded-full bg-navy text-gold font-bold text-xs flex items-center justify-center">1</span>
              <h3 class="font-headline text-sm font-bold text-navy">Order Confirmed</h3>
              <p class="text-xs text-on-surface-variant">Order &amp; payment/COD verified.</p>
            </div>
            <div class="p-3.5 rounded-lg bg-surface border border-outline-variant flex flex-col gap-1.5">
              <span class="w-8 h-8 rounded-full bg-navy text-gold font-bold text-xs flex items-center justify-center">2</span>
              <h3 class="font-headline text-sm font-bold text-navy">Processing</h3>
              <p class="text-xs text-on-surface-variant">Quality check &amp; custom rank prep.</p>
            </div>
            <div class="p-3.5 rounded-lg bg-surface border border-outline-variant flex flex-col gap-1.5">
              <span class="w-8 h-8 rounded-full bg-navy text-gold font-bold text-xs flex items-center justify-center">3</span>
              <h3 class="font-headline text-sm font-bold text-navy">Packed</h3>
              <p class="text-xs text-on-surface-variant">Tamper-evident pack &amp; GST invoice.</p>
            </div>
            <div class="p-3.5 rounded-lg bg-surface border border-outline-variant flex flex-col gap-1.5">
              <span class="w-8 h-8 rounded-full bg-navy text-gold font-bold text-xs flex items-center justify-center">4</span>
              <h3 class="font-headline text-sm font-bold text-navy">Shipped</h3>
              <p class="text-xs text-on-surface-variant">Dispatched with tracking link.</p>
            </div>
            <div class="p-3.5 rounded-lg bg-surface border border-outline-variant flex flex-col gap-1.5">
              <span class="w-8 h-8 rounded-full bg-navy text-gold font-bold text-xs flex items-center justify-center">5</span>
              <h3 class="font-headline text-sm font-bold text-navy">Out for Delivery</h3>
              <p class="text-xs text-on-surface-variant">Courier or delivery staff en route.</p>
            </div>
            <div class="p-3.5 rounded-lg bg-surface border border-rating-green/40 flex flex-col gap-1.5">
              <span class="w-8 h-8 rounded-full bg-rating-green text-on-rating-green font-bold text-xs flex items-center justify-center">6</span>
              <h3 class="font-headline text-sm font-bold text-navy">Delivered</h3>
              <p class="text-xs text-on-surface-variant">Handover confirmed at address.</p>
            </div>
          </div>

          <div class="flex flex-wrap items-center gap-3 pt-2 border-t border-outline-variant">
            <a href="orders.php" class="px-4 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold font-bold text-sm inline-flex items-center gap-1.5">Track My Order</a>
            <a href="contact.php" class="px-4 py-2.5 min-h-[44px] rounded-lg border border-navy text-navy font-semibold text-sm inline-flex items-center gap-1.5">Contact Support</a>
            <a href="contact.php?type=bulk-order" class="px-4 py-2.5 min-h-[44px] rounded-lg border border-outline-variant text-navy font-semibold text-sm inline-flex items-center gap-1.5">Bulk Shipping Enquiry</a>
            <a href="return-policy.php" class="px-4 py-2.5 min-h-[44px] rounded-lg text-navy hover:text-gold-dark font-semibold text-sm inline-flex items-center gap-1">Return Policy →</a>
          </div>
        </div>
      </section>

      <!-- 16 Information Sections -->
      <section class="max-w-7xl mx-auto w-full px-6">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-6 lg:p-8 shadow-sm flex flex-col gap-6">
          <div class="flex flex-wrap items-center justify-between gap-2 border-b border-outline-variant pb-4">
            <h2 class="font-headline text-xl font-bold text-navy">Shipping &amp; Delivery Information (16 Sections)</h2>
            <span class="text-xs text-on-surface-variant">Editable from Admin Settings • Demo data thresholds</span>
          </div>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-[15px] leading-relaxed text-on-surface-variant">
            <div><h3 class="font-headline text-base font-bold text-navy mb-1">1. Order Processing Time</h3><p>Standard in-stock orders are processed within 1–2 business days (Demo data), excluding Sundays and public holidays.</p></div>
            <div><h3 class="font-headline text-base font-bold text-navy mb-1">2. Dispatch Cut-Off</h3><p>Orders confirmed before 2:00 PM IST on working days enter same-day packing queues where stock is ready.</p></div>
            <div><h3 class="font-headline text-base font-bold text-navy mb-1">3. Shipping Coverage</h3><p>We deliver across serviceable Indian PIN codes via our delivery staff and national courier partners.</p></div>
            <div><h3 class="font-headline text-base font-bold text-navy mb-1">4. Free Shipping Threshold</h3><p>Orders at or above the active threshold configured in Business Settings (Demo data: ₹999) qualify for free standard shipping.</p></div>
            <div><h3 class="font-headline text-base font-bold text-navy mb-1">5. Standard Shipping Charges</h3><p>Orders below the free shipping threshold carry a flat or zone-based charge shown clearly at checkout before payment.</p></div>
            <div><h3 class="font-headline text-base font-bold text-navy mb-1">6. Cash on Delivery (COD)</h3><p>COD availability and any COD handling fee depend on PIN code serviceability and admin settings.</p></div>
            <div><h3 class="font-headline text-base font-bold text-navy mb-1">7. Estimated Delivery Windows</h3><p>Estimated delivery ranges (Demo data: 2–4 days metro, 4–7 days other serviceable PINs) are shown in the PIN checker above.</p></div>
            <div><h3 class="font-headline text-base font-bold text-navy mb-1">8. Order Tracking</h3><p>Once shipped, tracking details are emailed and visible inside My Orders and the Track Order page.</p></div>
            <div><h3 class="font-headline text-base font-bold text-navy mb-1">9. Cantonment &amp; Base Deliveries</h3><p>For restricted defence or maritime gates, please include a reachable gate phone number or reception point.</p></div>
            <div><h3 class="font-headline text-base font-bold text-navy mb-1">10. Failed Delivery Attempts</h3><p>Our delivery staff or courier makes up to 3 attempts before returning undelivered parcels to origin.</p></div>
            <div><h3 class="font-headline text-base font-bold text-navy mb-1">11. Address Changes</h3><p>Address edits are accepted only before the order status moves to Packed or Shipped.</p></div>
            <div><h3 class="font-headline text-base font-bold text-navy mb-1">12. Split Shipments</h3><p>If an order includes both ready-stock and custom items, items may ship separately without extra shipping cost.</p></div>
            <div><h3 class="font-headline text-base font-bold text-navy mb-1">13. Packaging &amp; GST Invoice</h3><p>All orders are packed in protective tamper-evident packaging with a printed GST tax invoice enclosed.</p></div>
            <div><h3 class="font-headline text-base font-bold text-navy mb-1">14. Damaged or Tampered Parcels</h3><p>If outer packaging appears tampered with, record a quick photo/video at handover and contact support immediately.</p></div>
            <div><h3 class="font-headline text-base font-bold text-navy mb-1">15. Bulk &amp; Academy Freight</h3><p>Bulk orders of 20+ sets ship via dedicated surface or air cargo with scheduled institutional delivery.</p></div>
            <div><h3 class="font-headline text-base font-bold text-navy mb-1">16. Custom Product Processing Time</h3><p>Custom rank epaulettes, embroidered crests, and engraved nameplates require additional crafting time prior to dispatch.</p></div>
          </div>
        </div>
      </section>

      <!-- Small Shipping FAQ -->
      <section class="max-w-7xl mx-auto w-full px-6">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-6 shadow-sm flex flex-col gap-3">
          <h2 class="font-headline text-lg font-bold text-navy">Quick Shipping FAQ</h2>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
            <div class="p-4 rounded-lg bg-surface border border-outline-variant"><h3 class="font-bold text-navy mb-1">Can I pick up locally?</h3><p class="text-on-surface-variant">Local pickup availability is shown at checkout when enabled for your city.</p></div>
            <div class="p-4 rounded-lg bg-surface border border-outline-variant"><h3 class="font-bold text-navy mb-1">What if my PIN shows not serviceable?</h3><p class="text-on-surface-variant">Contact support with an alternate nearby address or postal PIN code.</p></div>
            <div class="p-4 rounded-lg bg-surface border border-outline-variant"><h3 class="font-bold text-navy mb-1">Are there hidden delivery fees?</h3><p class="text-on-surface-variant">No. All shipping and COD fees are displayed upfront before you confirm.</p></div>
          </div>
        </div>
      </section>
    </main>

    <footer class="bg-navy text-on-navy border-t border-gold/30">
      <div class="max-w-7xl mx-auto px-6 py-8 flex flex-wrap items-center justify-between gap-4 text-xs">
        <div class="flex flex-wrap items-center gap-4">
          <a href="about.php" class="hover:text-gold">About Us</a><a href="contact.php" class="hover:text-gold">Contact Us</a><a href="faq.php" class="hover:text-gold">FAQ</a><a href="privacy-policy.php" class="hover:text-gold">Privacy Policy</a><a href="terms.php" class="hover:text-gold">Terms &amp; Conditions</a><a href="shipping-policy.php" class="text-gold font-semibold">Shipping Policy</a><a href="return-policy.php" class="hover:text-gold">Return and Refund</a>
        </div>
        <p class="text-on-navy/70">© 2026 RR Enterprises. All rights reserved.</p>
      </div>
    </footer>
  </div>

  <script>
    (function () {
      const box = document.getElementById('pin-result-box');
      const input = document.getElementById('pin-input');

      function setPinState(state, pin) {
        if (state === 'idle') {
          box.className = 'p-4 rounded-lg bg-surface border border-outline-variant text-sm';
          box.innerHTML = '<p class="text-on-surface-variant">Enter your 6-digit PIN code above to check delivery availability, estimated days, shipping charge, and COD eligibility.</p>';
        } else if (state === 'loading') {
          box.className = 'p-4 rounded-lg bg-surface border border-navy/30 text-sm flex items-center gap-2 text-navy';
          box.innerHTML = '<span class="material-symbols-outlined animate-spin text-[18px]" aria-hidden="true">progress_activity</span><span>Checking serviceability for PIN ' + (pin || '110010') + '...</span>';
        } else if (state === 'serviceable') {
          box.className = 'p-4 rounded-lg bg-rating-green/10 border border-rating-green text-sm flex flex-col gap-1.5';
          box.innerHTML = '<p class="font-bold text-rating-green inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">check_circle</span>Delivery Available to PIN ' + (pin || '110010') + ' (Demo data)</p><p class="text-navy">Estimated Delivery: <strong>2–4 business days</strong></p><p class="text-navy">Shipping Charge: <strong>₹60</strong> (Free above ₹999) • COD: <strong>Available</strong></p>';
        } else if (state === 'not_serviceable') {
          box.className = 'p-4 rounded-lg bg-error/10 border border-error text-sm flex flex-col gap-1';
          box.innerHTML = '<p class="font-bold text-error inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">cancel</span>Not Serviceable (PIN ' + (pin || '799999') + ')</p><p class="text-navy">We currently do not deliver to this PIN code. Please try a nearby address or contact support.</p>';
        } else if (state === 'invalid') {
          box.className = 'p-4 rounded-lg bg-error/10 border border-error text-sm text-error font-semibold';
          box.textContent = 'Please enter a valid 6-digit Indian PIN code.';
        } else if (state === 'unavailable') {
          box.className = 'p-4 rounded-lg bg-gold-soft border border-gold text-sm text-navy';
          box.textContent = 'PIN code lookup service is temporarily unavailable. Please try again shortly.';
        }
      }

      document.getElementById('pin-check-form')?.addEventListener('submit', (e) => {
        e.preventDefault();
        const pin = (input.value || '').trim();
        if (!/^\d{6}$/.test(pin)) { setPinState('invalid', pin); return; }
        setPinState('loading', pin);
        setTimeout(() => {
          setPinState(pin === '799999' ? 'not_serviceable' : 'serviceable', pin);
        }, 350);
      });

      document.querySelectorAll('.pin-state-chip').forEach((btn) => {
        btn.addEventListener('click', () => setPinState(btn.dataset.pinState, (input.value || '').trim() || '110010'));
      });
    })();
  </script>


</body></html><?php } ?>