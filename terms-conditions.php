<?php require_once __DIR__ . '/includes/device.php'; ?>
<?php if (rr_is_mobile()) { ?>
<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Terms and Conditions — RR Enterprises</title>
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
            'whatsapp': '#15803D',
            'on-whatsapp': '#FFFFFF',
          },
          fontFamily: { 'headline': ['"Poppins"', 'sans-serif'], 'body': ['"Inter"', 'sans-serif'], 'label': ['"Inter"', 'sans-serif'] },
        },
      },
    };
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Poppins:wght@500;600;700&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>
    html, body { font-family: 'Inter', sans-serif; scroll-behavior: smooth; }
    .material-symbols-outlined { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; }
  </style>
<?php include __DIR__ . '/includes/screen-switch.php'; ?>
</head>
<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-24 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">
    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm">
      <div class="flex items-center justify-between gap-2 px-3 py-2">
        <div class="flex items-center gap-2">
          <button type="button" aria-label="Menu" class="w-11 h-11 inline-flex items-center justify-center rounded-full text-navy"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">menu</span></button>
          <a href="index.php"><img src="https://lh3.googleusercontent.com/aida/ALJJyrDdLPcag8QuyqWnftJVtWoBiVEMlV93khwNyHzAu1CFpErEAO_pYpbxfqgFLotY7dxqEl291l_dvOW-AuXIOEoUllTKuW0nNGjmCe3YlWyg94NzinbF14afJIEraE1BTex-aA1m8NZFtUYcxFRsOHnroeprXesL2PG6P3ylpT1laXzhbHj1T6KXeN5N6SdXaVhmPQTpDeOruls32JXz_qfp53-7uktAYkeu0vuFaBTwf6o9j1h-LijFIVSHBw" alt="RR Enterprises" class="h-9 w-auto object-contain rounded"></a>
        </div>
        <div class="flex items-center gap-0.5">
          <a href="https://wa.me/919999999999" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp" class="w-9 h-9 inline-flex items-center justify-center rounded-full bg-whatsapp text-on-whatsapp"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">chat</span></a>
          <a href="cart.php" aria-label="Cart" class="relative w-10 h-10 inline-flex items-center justify-center rounded-full text-navy"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">shopping_cart</span><span class="absolute top-1 right-1 min-w-4 h-4 px-1 rounded-full bg-gold text-on-gold text-[10px] font-bold flex items-center justify-center">2</span></a>
        </div>
      </div>
    </header>

    <main class="flex-1 flex flex-col gap-5 pb-6">
      <section class="bg-navy text-on-navy px-4 py-6 flex flex-col gap-3 border-b border-gold/30">
        <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs text-on-navy/75">
          <a href="index.php">Home</a><span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span><span class="text-gold font-semibold">Terms &amp; Conditions</span>
        </nav>
        <div class="flex flex-wrap gap-2 text-[11px]">
          <span class="px-2 py-0.5 rounded bg-navy-light border border-gold/40 text-gold font-semibold">v2.0 (Demo data)</span>
          <span class="px-2 py-0.5 rounded bg-navy-light border border-on-navy/20">Effective: 01 Apr 2026 (Demo data)</span>
        </div>
        <h1 class="font-headline text-2xl font-bold">Terms and Conditions</h1>
        <p class="text-[14px] text-on-navy/85">Terms governing storefront use, orders, payments, shipping, and returns.</p>
        <div class="flex flex-wrap gap-2">
          <button type="button" onclick="window.print()" class="px-3.5 py-2 min-h-[44px] rounded-lg border border-gold text-gold text-xs font-semibold">Print</button>
          <button type="button" onclick="window.print()" class="px-3.5 py-2 min-h-[44px] rounded-lg bg-gold text-on-gold text-xs font-bold">Download PDF</button>
          <a href="contact.php" class="px-3.5 py-2 min-h-[44px] rounded-lg bg-whatsapp text-on-whatsapp text-xs font-semibold inline-flex items-center">Contact Support</a>
        </div>
      </section>

      <div class="px-4 flex flex-col gap-4">
        <div class="bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm">
          <button id="mt-toc-btn" type="button" aria-expanded="false" class="w-full px-4 py-3 min-h-[48px] flex items-center justify-between font-headline text-sm font-bold text-navy">
            <span>Table of Contents (26 Sections)</span>
            <span id="mt-toc-icon" class="material-symbols-outlined text-[20px]" aria-hidden="true">expand_more</span>
          </button>
          <nav id="mt-toc-list" class="hidden px-4 pb-3 border-t border-outline-variant flex flex-col gap-1 text-[13px] pt-2">
            <a href="#mt-1" class="py-1 text-navy">1. Introduction &amp; Acceptance</a>
            <a href="#mt-6" class="py-1 text-navy">6. Custom &amp; Rank Accessories</a>
            <a href="#mt-11" class="py-1 text-navy">11. Razorpay Payments</a>
            <a href="#mt-15" class="py-1 text-navy">15. Returns &amp; Refunds</a>
            <a href="#mt-25" class="py-1 text-navy">25. Governing Law</a>
            <a href="#mt-26" class="py-1 text-navy">26. Business Contact</a>
          </nav>
        </div>

        <article class="bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm flex flex-col gap-4 text-[15px] leading-relaxed text-on-surface-variant">
          <section id="mt-1"><h2 class="font-headline text-base font-bold text-navy">1. Introduction &amp; Acceptance</h2><p>Using RR Enterprises constitutes acceptance of these Terms. We are an independent commercial vendor.</p></section>
          <section><h2 class="font-headline text-base font-bold text-navy">2. Eligibility &amp; Registration</h2><p>Users must be 18+ and provide accurate order details.</p></section>
          <section><h2 class="font-headline text-base font-bold text-navy">3. Email OTP Security</h2><p>6-digit OTP expires in 10 minutes; 3 failed attempts trigger a 15-minute lock.</p></section>
          <section><h2 class="font-headline text-base font-bold text-navy">4. Product Specifications</h2><p>Minor finish or lighting variations may occur.</p></section>
          <section><h2 class="font-headline text-base font-bold text-navy">5. Sizing Responsibility</h2><p>Check Size Charts before ordering caps, shoes, or belts.</p></section>
          <section id="mt-6"><h2 class="font-headline text-base font-bold text-navy">6. Custom &amp; Rank Accessories</h2><p>Custom items require extra crafting time and are non-returnable unless defective.</p></section>
          <section><h2 class="font-headline text-base font-bold text-navy">7. Pricing &amp; GST</h2><p>Prices are in INR with GST invoices.</p></section>
          <section><h2 class="font-headline text-base font-bold text-navy">8. Coupons &amp; Offers</h2><p>Subject to validity and minimum order terms.</p></section>
          <section><h2 class="font-headline text-base font-bold text-navy">9. Order Placement</h2><p>Confirmation email is sent upon order recording.</p></section>
          <section><h2 class="font-headline text-base font-bold text-navy">10. Acceptance &amp; Cancellation</h2><p>Orders may be cancelled for stock or serviceability issues with full prepaid refund.</p></section>
          <section id="mt-11"><h2 class="font-headline text-base font-bold text-navy">11. Razorpay Payments</h2><p>Online payments use Razorpay; card/UPI PINs are never stored.</p></section>
          <section><h2 class="font-headline text-base font-bold text-navy">12. Cash on Delivery</h2><p>Available on eligible PIN codes; applicable COD fee is shown at checkout.</p></section>
          <section><h2 class="font-headline text-base font-bold text-navy">13. Shipping &amp; Delivery</h2><p>Governed by our Shipping Policy and PIN code serviceability.</p></section>
          <section><h2 class="font-headline text-base font-bold text-navy">14. Inspection Upon Delivery</h2><p>Report transit damage promptly with photos.</p></section>
          <section id="mt-15"><h2 class="font-headline text-base font-bold text-navy">15. Returns &amp; Refunds</h2><p>Governed by our Returns &amp; Refunds Policy.</p></section>
          <section><h2 class="font-headline text-base font-bold text-navy">16. Bulk Orders</h2><p>Governed by formal quotes and GST invoicing.</p></section>
          <section><h2 class="font-headline text-base font-bold text-navy">17. Intellectual Property</h2><p>Storefront content and branding may not be reproduced without permission.</p></section>
          <section><h2 class="font-headline text-base font-bold text-navy">18. Acceptable Use</h2><p>No scraping, fraud, or unauthorised access attempts.</p></section>
          <section><h2 class="font-headline text-base font-bold text-navy">19. User Reviews</h2><p>Reviews must be genuine and respectful.</p></section>
          <section><h2 class="font-headline text-base font-bold text-navy">20. Limitation of Liability</h2><p>Limited to the purchase price of the relevant order.</p></section>
          <section><h2 class="font-headline text-base font-bold text-navy">21. Indemnification</h2><p>Users indemnify RR Enterprises against misuse claims.</p></section>
          <section><h2 class="font-headline text-base font-bold text-navy">22. Force Majeure</h2><p>Not liable for delays from events beyond reasonable control.</p></section>
          <section><h2 class="font-headline text-base font-bold text-navy">23. Suspension &amp; Termination</h2><p>Accounts engaging in abuse may be suspended.</p></section>
          <section><h2 class="font-headline text-base font-bold text-navy">24. Changes to Terms</h2><p>Revisions take effect upon publication.</p></section>
          <section id="mt-25"><h2 class="font-headline text-base font-bold text-navy">25. Governing Law</h2><p>Governed by the laws of India.</p></section>
          <section id="mt-26"><h2 class="font-headline text-base font-bold text-navy">26. Business Contact</h2><p>Email support@rrenterprises.in for assistance.</p></section>
        </article>
      </div>
    </main>

    <footer class="bg-navy text-on-navy px-4 py-6 flex flex-col gap-3 border-t border-gold/30 text-xs">
      <div class="flex flex-wrap gap-4"><a href="about.php">About</a><a href="contact.php">Contact</a><a href="faq.php">FAQ</a><a href="privacy-policy.php">Privacy</a><a href="terms.php" class="text-gold font-semibold">Terms</a><a href="shipping-policy.php">Shipping</a><a href="return-policy.php">Returns</a></div>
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
    document.getElementById('mt-toc-btn')?.addEventListener('click', () => {
      const btn = document.getElementById('mt-toc-btn');
      const list = document.getElementById('mt-toc-list');
      const icon = document.getElementById('mt-toc-icon');
      const open = btn.getAttribute('aria-expanded') === 'true';
      btn.setAttribute('aria-expanded', String(!open));
      list.classList.toggle('hidden', open);
      icon.textContent = open ? 'expand_more' : 'expand_less';
    });
  </script>


</body></html><?php } else { ?>
<?php $pageTitle = 'Terms and Conditions — RR Enterprises'; ?>
<?php include __DIR__ . '/includes/storefront/head-desktop-1.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[1024px] antialiased" data-stitch-vh="min-h-[1024px]===min-h-screen">
  <div class="min-h-[1024px] flex flex-col overflow-x-hidden" data-stitch-vh="min-h-[1024px]===min-h-screen">

    <!-- Dark Navy Top Bar -->
    <div class="bg-navy text-on-navy py-2 px-6 border-b border-gold/30">
      <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-4 text-[12px] font-medium">
        <div class="flex items-center gap-4">
          <span class="inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-gold text-[16px]" aria-hidden="true">local_shipping</span><span>Free Delivery Above ₹999 Across India (Demo data)</span></span>
          <span class="text-on-navy/30" aria-hidden="true">|</span>
          <a href="tel:+919999999999" class="inline-flex items-center gap-1 hover:text-gold"><span class="material-symbols-outlined text-gold text-[15px]" aria-hidden="true">call</span><span>+91 99999 99999</span></a>
        </div>
        <div class="flex items-center gap-4">
          <a href="https://wa.me/919999999999" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-gold-soft hover:text-gold"><span class="material-symbols-outlined text-[15px]" aria-hidden="true">chat</span><span>WhatsApp Support</span></a>
          <span class="text-on-navy/30" aria-hidden="true">|</span>
          <a href="orders.php" class="hover:text-gold">Track Order</a>
        </div>
      </div>
    </div>

    <!-- Sticky Desktop Header + Mega-Menu -->
    <?php include __DIR__ . '/includes/storefront/header-desktop-1.php'; ?>


    <main class="flex-1 flex flex-col gap-8 pb-16">
      <section class="bg-navy text-on-navy border-b border-gold/30">
        <div class="max-w-7xl mx-auto px-6 py-10 flex flex-col gap-4">
          <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-on-navy/75">
            <a href="index.php" class="hover:text-gold">Home</a>
            <span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span>
            <span class="text-gold font-semibold" aria-current="page">Terms and Conditions</span>
          </nav>
          <div class="flex flex-wrap items-end justify-between gap-6">
            <div class="max-w-2xl flex flex-col gap-2">
              <div class="flex flex-wrap items-center gap-2 text-xs">
                <span class="px-2.5 py-1 rounded bg-navy-light border border-gold/40 text-gold font-semibold">Version 2.0 (Demo data)</span>
                <span class="px-2.5 py-1 rounded bg-navy-light border border-on-navy/20 text-on-navy/85">Effective: 01 April 2026 (Demo data)</span>
                <span class="px-2.5 py-1 rounded bg-navy-light border border-on-navy/20 text-on-navy/85">Last Updated: 01 April 2026 (Demo data)</span>
              </div>
              <h1 class="font-headline text-3xl lg:text-4xl font-bold text-on-navy">Terms and Conditions</h1>
              <p class="text-[15px] text-on-navy/85 leading-relaxed">Governing use of the RR Enterprises storefront, product orders, payments, shipping, returns, and bulk enquiries.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5 no-print">
              <button type="button" onclick="window.print()" class="px-4 py-2.5 min-h-[44px] rounded-lg border border-gold text-gold hover:bg-navy-light text-sm font-semibold inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">print</span><span>Print</span></button>
              <button type="button" onclick="window.print()" class="px-4 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold hover:opacity-95 text-sm font-bold inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">download</span><span>Download PDF</span></button>
              <button id="terms-share-btn" type="button" class="px-4 py-2.5 min-h-[44px] rounded-lg border border-on-navy/30 text-on-navy hover:bg-navy-light text-sm font-semibold inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">share</span><span>Share</span></button>
              <a href="contact.php" class="px-4 py-2.5 min-h-[44px] rounded-lg bg-whatsapp text-on-whatsapp text-sm font-semibold inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">support_agent</span><span>Contact Support</span></a>
            </div>
          </div>
          <p class="text-xs text-gold-soft bg-navy-light/70 border border-gold/30 rounded-lg px-3.5 py-2 w-fit">Notice: All legal policy text is editable from the admin panel and requires business verification before going live.</p>
        </div>
      </section>

      <section class="max-w-7xl mx-auto w-full px-6 grid grid-cols-12 gap-8 items-start">
        <!-- Sticky TOC + Version History -->
        <aside class="col-span-12 lg:col-span-4 xl:col-span-3 lg:sticky lg:top-32 flex flex-col gap-4">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm flex flex-col gap-3">
            <h2 class="font-headline text-sm font-bold text-navy uppercase tracking-wider">Table of Contents (26)</h2>
            <nav aria-label="Terms Sections" class="flex flex-col gap-1 max-h-[563px] overflow-y-auto pr-1 text-[13px]" data-stitch-vh="max-h-[563px]===max-h-[55vh]">
              <a href="#t-1" class="px-2.5 py-1 rounded hover:bg-surface text-navy">1. Introduction &amp; Acceptance</a>
              <a href="#t-2" class="px-2.5 py-1 rounded hover:bg-surface text-navy">2. Eligibility &amp; Registration</a>
              <a href="#t-3" class="px-2.5 py-1 rounded hover:bg-surface text-navy">3. Email OTP Security</a>
              <a href="#t-4" class="px-2.5 py-1 rounded hover:bg-surface text-navy">4. Product Specifications</a>
              <a href="#t-5" class="px-2.5 py-1 rounded hover:bg-surface text-navy">5. Sizing Responsibility</a>
              <a href="#t-6" class="px-2.5 py-1 rounded hover:bg-surface text-navy">6. Custom &amp; Rank Accessories</a>
              <a href="#t-7" class="px-2.5 py-1 rounded hover:bg-surface text-navy">7. Pricing &amp; GST</a>
              <a href="#t-8" class="px-2.5 py-1 rounded hover:bg-surface text-navy">8. Coupons &amp; Offers</a>
              <a href="#t-9" class="px-2.5 py-1 rounded hover:bg-surface text-navy">9. Order Placement</a>
              <a href="#t-10" class="px-2.5 py-1 rounded hover:bg-surface text-navy">10. Acceptance &amp; Cancellation</a>
              <a href="#t-11" class="px-2.5 py-1 rounded hover:bg-surface text-navy">11. Razorpay Payments</a>
              <a href="#t-12" class="px-2.5 py-1 rounded hover:bg-surface text-navy">12. Cash on Delivery</a>
              <a href="#t-13" class="px-2.5 py-1 rounded hover:bg-surface text-navy">13. Shipping &amp; Delivery</a>
              <a href="#t-14" class="px-2.5 py-1 rounded hover:bg-surface text-navy">14. Inspection Upon Delivery</a>
              <a href="#t-15" class="px-2.5 py-1 rounded hover:bg-surface text-navy">15. Returns &amp; Refunds</a>
              <a href="#t-16" class="px-2.5 py-1 rounded hover:bg-surface text-navy">16. Bulk Orders</a>
              <a href="#t-17" class="px-2.5 py-1 rounded hover:bg-surface text-navy">17. Intellectual Property</a>
              <a href="#t-18" class="px-2.5 py-1 rounded hover:bg-surface text-navy">18. Acceptable Use</a>
              <a href="#t-19" class="px-2.5 py-1 rounded hover:bg-surface text-navy">19. User Reviews</a>
              <a href="#t-20" class="px-2.5 py-1 rounded hover:bg-surface text-navy">20. Limitation of Liability</a>
              <a href="#t-21" class="px-2.5 py-1 rounded hover:bg-surface text-navy">21. Indemnification</a>
              <a href="#t-22" class="px-2.5 py-1 rounded hover:bg-surface text-navy">22. Force Majeure</a>
              <a href="#t-23" class="px-2.5 py-1 rounded hover:bg-surface text-navy">23. Suspension &amp; Termination</a>
              <a href="#t-24" class="px-2.5 py-1 rounded hover:bg-surface text-navy">24. Changes to Terms</a>
              <a href="#t-25" class="px-2.5 py-1 rounded hover:bg-surface text-navy">25. Governing Law</a>
              <a href="#t-26" class="px-2.5 py-1 rounded hover:bg-surface text-navy">26. Business Contact</a>
            </nav>
          </div>
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm flex flex-col gap-2 text-xs">
            <h3 class="font-headline text-xs font-bold text-navy uppercase tracking-wider">Version History (Demo data)</h3>
            <p class="text-navy font-semibold">v2.0 — 01 April 2026</p>
            <p class="text-on-surface-variant">Added Email OTP security and Razorpay checkout terms.</p>
            <p class="text-navy font-semibold pt-1">v1.0 — 01 January 2026</p>
            <p class="text-on-surface-variant">Initial storefront terms published.</p>
          </div>
        </aside>

        <!-- 26 Sections -->
        <div class="col-span-12 lg:col-span-8 xl:col-span-9 flex flex-col gap-6">
          <article class="bg-surface-card border border-outline-variant rounded-xl p-6 lg:p-8 shadow-sm flex flex-col gap-5 text-[15px] leading-relaxed text-on-surface-variant">
            <section id="t-1"><h2 class="font-headline text-lg font-bold text-navy">1. Introduction &amp; Acceptance</h2><p>By accessing or ordering from RR Enterprises, you agree to be bound by these Terms and Conditions. RR Enterprises is an independent commercial vendor and is not affiliated with any government or defence body.</p></section>
            <section id="t-2"><h2 class="font-headline text-lg font-bold text-navy">2. Eligibility &amp; Account Registration</h2><p>You must be at least 18 years old and provide accurate contact and delivery information when registering or placing an order.</p></section>
            <section id="t-3"><h2 class="font-headline text-lg font-bold text-navy">3. Email OTP &amp; Access Security</h2><p>Accounts use a 6-digit Email OTP valid for 10 minutes. Three incorrect attempts trigger a 15-minute temporary lock to protect your account.</p></section>
            <section id="t-4"><h2 class="font-headline text-lg font-bold text-navy">4. Product Information &amp; Specifications</h2><p>Product descriptions, dimensions, and images are presented accurately; minor variations in finish or lighting may occur.</p></section>
            <section id="t-5"><h2 class="font-headline text-lg font-bold text-navy">5. Sizing &amp; Measurement Responsibility</h2><p>Customers are responsible for checking the provided Size Charts before selecting cap, footwear, or belt sizes.</p></section>
            <section id="t-6"><h2 class="font-headline text-lg font-bold text-navy">6. Custom &amp; Rank Accessories</h2><p>Custom rank insignia and personalised items require extra processing time and are non-returnable unless damaged or defective upon arrival.</p></section>
            <section id="t-7"><h2 class="font-headline text-lg font-bold text-navy">7. Pricing, GST &amp; Taxes</h2><p>All prices are listed in Indian Rupees (INR) with applicable GST invoices generated upon dispatch.</p></section>
            <section id="t-8"><h2 class="font-headline text-lg font-bold text-navy">8. Promotions, Coupons &amp; Offers</h2><p>Promotional codes are subject to validity dates, minimum order values, and cannot be combined unless explicitly stated.</p></section>
            <section id="t-9"><h2 class="font-headline text-lg font-bold text-navy">9. Order Placement &amp; Confirmation</h2><p>An order confirmation email is sent once your order is recorded; dispatch occurs after inventory verification.</p></section>
            <section id="t-10"><h2 class="font-headline text-lg font-bold text-navy">10. Order Acceptance &amp; Cancellation</h2><p>RR Enterprises reserves the right to cancel orders due to stock unavailability, pricing errors, or unserviceable PIN codes, with full refund for prepaid orders.</p></section>
            <section id="t-11"><h2 class="font-headline text-lg font-bold text-navy">11. Payments &amp; Razorpay Gateway</h2><p>Online payments are processed via Razorpay. Card numbers, CVV, and UPI PINs are never stored by RR Enterprises.</p></section>
            <section id="t-12"><h2 class="font-headline text-lg font-bold text-navy">12. Cash on Delivery (COD) Terms</h2><p>COD is available on eligible PIN codes and order values; any applicable COD fee is displayed before order confirmation.</p></section>
            <section id="t-13"><h2 class="font-headline text-lg font-bold text-navy">13. Shipping &amp; Delivery Terms</h2><p>Delivery timelines are estimates governed by PIN code serviceability. See our <a href="shipping-policy.php" class="text-navy font-semibold underline">Shipping Policy</a> for details.</p></section>
            <section id="t-14"><h2 class="font-headline text-lg font-bold text-navy">14. Inspection Upon Delivery</h2><p>Please inspect packages upon receipt and report transit damage or missing items promptly with photos.</p></section>
            <section id="t-15"><h2 class="font-headline text-lg font-bold text-navy">15. Returns, Exchanges &amp; Refunds</h2><p>Returns are governed by the active return window and eligibility rules detailed in our <a href="return-policy.php" class="text-navy font-semibold underline">Returns &amp; Refunds Policy</a>.</p></section>
            <section id="t-16"><h2 class="font-headline text-lg font-bold text-navy">16. Bulk &amp; Institutional Orders</h2><p>Bulk orders are governed by formal quotations, agreed lead times, and GST invoicing.</p></section>
            <section id="t-17"><h2 class="font-headline text-lg font-bold text-navy">17. Intellectual Property &amp; Trademarks</h2><p>All website content, logos, and product photography belong to RR Enterprises or respective owners and may not be reproduced without permission.</p></section>
            <section id="t-18"><h2 class="font-headline text-lg font-bold text-navy">18. Acceptable Use &amp; Prohibited Conduct</h2><p>Users may not attempt automated scraping, fraudulent orders, or unauthorised access to admin or customer accounts.</p></section>
            <section id="t-19"><h2 class="font-headline text-lg font-bold text-navy">19. User Reviews &amp; Submissions</h2><p>Submitted reviews must be honest, relevant, and free of offensive or misleading content.</p></section>
            <section id="t-20"><h2 class="font-headline text-lg font-bold text-navy">20. Limitation of Liability</h2><p>To the extent permitted by law, RR Enterprises&#39; liability for any claim is limited to the purchase price of the relevant order.</p></section>
            <section id="t-21"><h2 class="font-headline text-lg font-bold text-navy">21. Indemnification</h2><p>You agree to indemnify RR Enterprises against claims arising from misuse of the storefront or breach of these Terms.</p></section>
            <section id="t-22"><h2 class="font-headline text-lg font-bold text-navy">22. Force Majeure</h2><p>We are not liable for delays caused by events beyond reasonable control, including weather, strikes, or transport disruptions.</p></section>
            <section id="t-23"><h2 class="font-headline text-lg font-bold text-navy">23. Suspension &amp; Termination</h2><p>Accounts engaging in fraud or policy abuse may be suspended or terminated.</p></section>
            <section id="t-24"><h2 class="font-headline text-lg font-bold text-navy">24. Changes to Terms</h2><p>Updated Terms take effect upon publication with a revised version and effective date.</p></section>
            <section id="t-25"><h2 class="font-headline text-lg font-bold text-navy">25. Governing Law &amp; Jurisdiction</h2><p>These Terms are governed by the laws of India, subject to the jurisdiction of competent courts.</p></section>
            <section id="t-26"><h2 class="font-headline text-lg font-bold text-navy">26. Business Contact</h2><p>Questions regarding these Terms may be sent to <a href="mailto:support@rrenterprises.in" class="text-navy font-semibold underline">support@rrenterprises.in</a> or via <a href="contact.php" class="text-navy font-semibold underline">Contact Support</a>.</p></section>
          </article>

          <div class="flex flex-wrap items-center justify-between gap-3 bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm">
            <a href="privacy-policy.php" class="px-4 py-2.5 min-h-[44px] rounded-lg border border-navy text-navy text-sm font-semibold inline-flex items-center gap-1.5 hover:bg-surface"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span><span>Privacy Policy</span></a>
            <a href="shipping-policy.php" class="px-4 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold text-sm font-bold inline-flex items-center gap-1.5 hover:opacity-95"><span>Shipping Policy</span><span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span></a>
          </div>
        </div>
      </section>
    </main>

    <footer class="bg-navy text-on-navy border-t border-gold/30">
      <div class="max-w-7xl mx-auto px-6 py-8 flex flex-wrap items-center justify-between gap-4 text-xs">
        <div class="flex flex-wrap items-center gap-4">
          <a href="about.php" class="hover:text-gold">About Us</a>
          <a href="contact.php" class="hover:text-gold">Contact Us</a>
          <a href="faq.php" class="hover:text-gold">FAQ</a>
          <a href="privacy-policy.php" class="hover:text-gold">Privacy Policy</a>
          <a href="terms.php" class="text-gold font-semibold">Terms &amp; Conditions</a>
          <a href="shipping-policy.php" class="hover:text-gold">Shipping Policy</a>
          <a href="return-policy.php" class="hover:text-gold">Return and Refund</a>
        </div>
        <p class="text-on-navy/70">© 2026 RR Enterprises. All rights reserved.</p>
      </div>
    </footer>
  </div>
  <script>
    document.getElementById('terms-share-btn')?.addEventListener('click', async () => {
      try {
        if (navigator.share) await navigator.share({ title: 'RR Enterprises Terms & Conditions', url: window.location.href });
        else if (navigator.clipboard) await navigator.clipboard.writeText(window.location.href);
      } catch (_) {}
    });
  </script>


</body></html><?php } ?>