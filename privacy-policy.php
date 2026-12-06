<?php require_once __DIR__ . '/includes/device.php'; ?>
<?php if (rr_is_mobile()) { ?>
<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Privacy Policy — RR Enterprises</title>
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
          fontFamily: {
            'headline': ['"Poppins"', 'sans-serif'],
            'title': ['"Poppins"', 'sans-serif'],
            'body': ['"Inter"', 'sans-serif'],
            'label': ['"Inter"', 'sans-serif'],
          },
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

    <!-- Compact Mobile Header -->
    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm">
      <div class="flex items-center justify-between gap-2 px-3 py-2">
        <div class="flex items-center gap-2 min-w-0">
          <button id="mobile-menu-open" type="button" aria-label="Open navigation menu" class="inline-flex items-center justify-center w-11 h-11 rounded-full text-navy hover:bg-surface shrink-0">
            <span class="material-symbols-outlined text-[24px]" aria-hidden="true">menu</span>
          </button>
          <a href="index.php" aria-label="RR Enterprises Home" class="flex items-center shrink-0">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrDdLPcag8QuyqWnftJVtWoBiVEMlV93khwNyHzAu1CFpErEAO_pYpbxfqgFLotY7dxqEl291l_dvOW-AuXIOEoUllTKuW0nNGjmCe3YlWyg94NzinbF14afJIEraE1BTex-aA1m8NZFtUYcxFRsOHnroeprXesL2PG6P3ylpT1laXzhbHj1T6KXeN5N6SdXaVhmPQTpDeOruls32JXz_qfp53-7uktAYkeu0vuFaBTwf6o9j1h-LijFIVSHBw" alt="RR Enterprises" class="h-9 w-auto object-contain rounded">
          </a>
        </div>
        <div class="flex items-center gap-0.5 shrink-0">
          <a href="https://wa.me/919999999999" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp" class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-whatsapp text-on-whatsapp mr-0.5"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">chat</span></a>
          <a href="wishlist.php" aria-label="Wishlist" class="inline-flex items-center justify-center w-10 h-10 rounded-full text-navy"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">favorite_border</span></a>
          <a href="account.php" aria-label="Account" class="inline-flex items-center justify-center w-10 h-10 rounded-full text-navy"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">person</span></a>
          <a href="cart.php" aria-label="Cart" class="relative inline-flex items-center justify-center w-10 h-10 rounded-full text-navy"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">shopping_cart</span><span class="absolute top-1 right-1 min-w-4 h-4 px-1 rounded-full bg-gold text-on-gold text-[10px] font-bold flex items-center justify-center tabular-nums">2</span></a>
        </div>
      </div>
    </header>

    <main class="flex-1 flex flex-col gap-5 pb-6">
      <section class="bg-navy text-on-navy px-4 py-6 flex flex-col gap-3 border-b border-gold/30">
        <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs text-on-navy/75">
          <a href="index.php" class="hover:text-gold">Home</a>
          <span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span>
          <span class="text-gold font-semibold">Privacy Policy</span>
        </nav>
        <div class="flex flex-wrap gap-2 text-[11px]">
          <span class="px-2 py-0.5 rounded bg-navy-light border border-gold/40 text-gold font-semibold">v2.1 (Demo data)</span>
          <span class="px-2 py-0.5 rounded bg-navy-light border border-on-navy/20 text-on-navy/85">Updated: 01 Apr 2026 (Demo data)</span>
        </div>
        <h1 class="font-headline text-2xl font-bold">Privacy Policy</h1>
        <p class="text-[14px] text-on-navy/85 leading-relaxed">How RR Enterprises collects, uses, and protects your data. Card/CVV/UPI PINs are handled only by Razorpay.</p>
        <div class="flex flex-wrap gap-2 pt-1">
          <button type="button" onclick="window.print()" class="px-3.5 py-2 min-h-[44px] rounded-lg border border-gold text-gold text-xs font-semibold inline-flex items-center gap-1"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">print</span>Print</button>
          <button type="button" onclick="window.print()" class="px-3.5 py-2 min-h-[44px] rounded-lg bg-gold text-on-gold text-xs font-bold inline-flex items-center gap-1"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">download</span>PDF</button>
          <button id="m-privacy-share" type="button" class="px-3.5 py-2 min-h-[44px] rounded-lg border border-on-navy/30 text-on-navy text-xs font-semibold inline-flex items-center gap-1"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">share</span>Share</button>
        </div>
      </section>

      <div class="px-4 flex flex-col gap-4">
        <!-- Collapsible TOC -->
        <div class="bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm">
          <button id="m-toc-toggle" type="button" aria-expanded="false" class="w-full px-4 py-3 min-h-[48px] flex items-center justify-between text-left font-headline text-sm font-bold text-navy">
            <span>Table of Contents (21 Sections)</span>
            <span id="m-toc-icon" class="material-symbols-outlined text-[20px]" aria-hidden="true">expand_more</span>
          </button>
          <nav id="m-toc-list" class="hidden px-4 pb-3 border-t border-outline-variant grid grid-cols-1 gap-1 text-[13px] pt-2">
            <a href="#msec-1" class="py-1 text-navy">1. Introduction</a>
            <a href="#msec-3" class="py-1 text-navy">3. Information We Collect</a>
            <a href="#msec-7" class="py-1 text-navy font-semibold">7. Payment &amp; Razorpay Security</a>
            <a href="#msec-8" class="py-1 text-navy">8. Email OTP &amp; Account Security</a>
            <a href="#msec-14" class="py-1 text-navy">14. Access, Correction &amp; Deletion</a>
            <a href="#msec-21" class="py-1 text-navy">21. Privacy Contact</a>
          </nav>
        </div>

        <!-- Privacy Controls -->
        <section class="bg-surface-card border border-gold/50 rounded-xl p-4 shadow-sm flex flex-col gap-3">
          <h2 class="font-headline text-base font-bold text-navy">Privacy Controls</h2>
          <label class="flex items-center justify-between text-sm text-navy min-h-[36px]"><span>Order &amp; Restock Email Alerts</span><input type="checkbox" checked class="rounded border-outline-variant text-navy"></label>
          <label class="flex items-center justify-between text-sm text-navy min-h-[36px]"><span>Analytics Cookies</span><input type="checkbox" checked class="rounded border-outline-variant text-navy"></label>
          <div class="flex flex-col gap-2 pt-1">
            <button id="m-save-pref" type="button" class="w-full py-2.5 min-h-[44px] rounded-lg bg-navy text-on-navy text-xs font-semibold">Save Preferences</button>
            <button type="button" class="m-req-btn w-full py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold text-xs font-bold">Request Access / Correction</button>
            <button type="button" class="m-req-btn w-full py-2.5 min-h-[44px] rounded-lg border border-error text-error text-xs font-semibold">Request Account Deletion</button>
          </div>
          <p id="m-pref-msg" class="hidden text-xs text-rating-green font-semibold"></p>
        </section>

        <!-- Full-Width Content -->
        <article class="bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm flex flex-col gap-4 text-[15px] leading-relaxed text-on-surface-variant">
          <section id="msec-1"><h2 class="font-headline text-base font-bold text-navy">1. Introduction</h2><p>RR Enterprises respects your privacy and protects the personal information you share when browsing or ordering uniform accessories.</p></section>
          <section id="msec-2"><h2 class="font-headline text-base font-bold text-navy">2. Business &amp; Data Controller</h2><p>Independent commercial supplier (Demo data address: 142 Defence Enclave, Delhi Cantt — 110010). Editable in admin settings.</p></section>
          <section id="msec-3"><h2 class="font-headline text-base font-bold text-navy">3. Information We Collect</h2><p>Contact details, shipping/billing addresses, order history, size preferences, and enquiry submissions.</p></section>
          <section id="msec-4"><h2 class="font-headline text-base font-bold text-navy">4. How We Collect Information</h2><p>Collected via checkout, Email OTP login, return requests, bulk enquiries, and essential session cookies.</p></section>
          <section id="msec-5"><h2 class="font-headline text-base font-bold text-navy">5. Purpose of Data Collection</h2><p>Used to fulfil orders, verify identity, issue GST invoices, handle returns, and respond to support tickets.</p></section>
          <section id="msec-6"><h2 class="font-headline text-base font-bold text-navy">6. Legal Basis &amp; Consent</h2><p>Processed under contractual necessity, tax compliance, and explicit user consent.</p></section>
          <section id="msec-7" class="p-3.5 rounded-lg bg-surface border border-navy/20"><h2 class="font-headline text-base font-bold text-navy">7. Payment &amp; Razorpay Security</h2><p class="text-navy font-medium">Card numbers, CVV, and UPI PINs are handled directly by Razorpay and are never stored by RR Enterprises.</p></section>
          <section id="msec-8"><h2 class="font-headline text-base font-bold text-navy">8. Email OTP &amp; Account Security</h2><p>6-digit Email OTP expires in 10 minutes with 3 attempts before a 15-minute lock.</p></section>
          <section id="msec-9"><h2 class="font-headline text-base font-bold text-navy">9. Cookies &amp; Local Storage</h2><p>Essential cookies maintain cart and session state; optional cookies can be toggled above.</p></section>
          <section id="msec-10"><h2 class="font-headline text-base font-bold text-navy">10. Order &amp; Delivery Sharing</h2><p>Only delivery contact details are shared with assigned delivery staff or courier partners.</p></section>
          <section id="msec-11"><h2 class="font-headline text-base font-bold text-navy">11. Bulk &amp; Academy Enquiries</h2><p>Institutional GSTIN and contact details are used solely for quotations and bulk fulfilment.</p></section>
          <section id="msec-12"><h2 class="font-headline text-base font-bold text-navy">12. Data Retention</h2><p>Invoice records are retained per tax law; profiles remain active until deletion is requested.</p></section>
          <section id="msec-13"><h2 class="font-headline text-base font-bold text-navy">13. Security Measures</h2><p>HTTPS encryption, role-based admin access, masked PII, and redacted error logs.</p></section>
          <section id="msec-14"><h2 class="font-headline text-base font-bold text-navy">14. Your Rights</h2><p>Request access, correction, or deletion of your data (identity verification required).</p></section>
          <section id="msec-15"><h2 class="font-headline text-base font-bold text-navy">15. Marketing Preferences</h2><p>Opt in or out of promotional alerts at any time.</p></section>
          <section id="msec-16"><h2 class="font-headline text-base font-bold text-navy">16. Third-Party Links</h2><p>External links such as WhatsApp are governed by their own privacy policies.</p></section>
          <section id="msec-17"><h2 class="font-headline text-base font-bold text-navy">17. Children&#39;s Privacy</h2><p>Not directed at individuals under 18 years of age.</p></section>
          <section id="msec-18"><h2 class="font-headline text-base font-bold text-navy">18. Policy Updates</h2><p>Revisions update the version and date shown at the top of this page.</p></section>
          <section id="msec-19"><h2 class="font-headline text-base font-bold text-navy">19. Grievance Redressal</h2><p>Privacy concerns are reviewed by our Grievance Officer.</p></section>
          <section id="msec-20"><h2 class="font-headline text-base font-bold text-navy">20. Governing Law</h2><p>Governed by the laws of India.</p></section>
          <section id="msec-21"><h2 class="font-headline text-base font-bold text-navy">21. Privacy Contact</h2><p>Email support@rrenterprises.in or call +91 99999 99999.</p></section>
        </article>
      </div>
    </main>

    <!-- Mobile Footer -->
    <footer class="bg-navy text-on-navy px-4 py-6 flex flex-col gap-4 border-t border-gold/30 text-xs">
      <div class="flex flex-wrap gap-4">
        <a href="about.php" class="hover:text-gold">About</a>
        <a href="contact.php" class="hover:text-gold">Contact</a>
        <a href="faq.php" class="hover:text-gold">FAQ</a>
        <a href="privacy-policy.php" class="text-gold font-semibold">Privacy</a>
        <a href="terms.php" class="hover:text-gold">Terms</a>
        <a href="shipping-policy.php" class="hover:text-gold">Shipping</a>
        <a href="return-policy.php" class="hover:text-gold">Returns</a>
      </div>
      <span class="text-on-navy/70">© 2026 RR Enterprises. All rights reserved.</span>
    </footer>

    <!-- Fixed Mobile Bottom Navigation (Unhighlighted, auto-hide on input focus) -->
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
    (function () {
      const tocToggle = document.getElementById('m-toc-toggle');
      const tocList = document.getElementById('m-toc-list');
      const tocIcon = document.getElementById('m-toc-icon');
      tocToggle?.addEventListener('click', () => {
        const open = tocToggle.getAttribute('aria-expanded') === 'true';
        tocToggle.setAttribute('aria-expanded', String(!open));
        tocList.classList.toggle('hidden', open);
        tocIcon.textContent = open ? 'expand_more' : 'expand_less';
      });
      const msg = document.getElementById('m-pref-msg');
      document.getElementById('m-save-pref')?.addEventListener('click', () => {
        msg.textContent = 'Preferences saved (Demo data).';
        msg.classList.remove('hidden');
      });
      document.querySelectorAll('.m-req-btn').forEach((b) => {
        b.addEventListener('click', () => {
          msg.textContent = 'Request submitted (Demo data). Identity verification via Email OTP required.';
          msg.classList.remove('hidden');
        });
      });
    })();
  </script>


</body></html><?php } else { ?>
<?php $pageTitle = 'Privacy Policy — RR Enterprises'; ?>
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
      <!-- Header Banner -->
      <section class="bg-navy text-on-navy border-b border-gold/30">
        <div class="max-w-7xl mx-auto px-6 py-10 flex flex-col gap-4">
          <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-on-navy/75">
            <a href="index.php" class="hover:text-gold">Home</a>
            <span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span>
            <span class="text-gold font-semibold" aria-current="page">Privacy Policy</span>
          </nav>
          <div class="flex flex-wrap items-end justify-between gap-6">
            <div class="max-w-2xl flex flex-col gap-2">
              <div class="flex flex-wrap items-center gap-2 text-xs">
                <span class="px-2.5 py-1 rounded bg-navy-light border border-gold/40 text-gold font-semibold">Version 2.1 (Demo data)</span>
                <span class="px-2.5 py-1 rounded bg-navy-light border border-on-navy/20 text-on-navy/85">Last Updated: 01 April 2026 (Demo data)</span>
              </div>
              <h1 class="font-headline text-3xl lg:text-4xl font-bold text-on-navy">Privacy Policy</h1>
              <p class="text-[15px] text-on-navy/85 leading-relaxed">How RR Enterprises collects, uses, protects, and lets you control your personal information when browsing or ordering uniform accessories.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5 no-print">
              <button type="button" onclick="window.print()" class="px-4 py-2.5 min-h-[44px] rounded-lg border border-gold text-gold hover:bg-navy-light text-sm font-semibold inline-flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">print</span><span>Print</span>
              </button>
              <button type="button" onclick="window.print()" class="px-4 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold hover:opacity-95 text-sm font-bold inline-flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">download</span><span>Download PDF</span>
              </button>
              <button id="privacy-share-btn" type="button" class="px-4 py-2.5 min-h-[44px] rounded-lg border border-on-navy/30 text-on-navy hover:bg-navy-light text-sm font-semibold inline-flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">share</span><span>Share</span>
              </button>
            </div>
          </div>
          <p class="text-xs text-gold-soft bg-navy-light/70 border border-gold/30 rounded-lg px-3.5 py-2 w-fit">Notice: All legal policy text is editable from the admin panel and requires business &amp; legal verification before going live.</p>
        </div>
      </section>

      <!-- Sticky TOC + 21 Sections Content -->
      <section class="max-w-7xl mx-auto w-full px-6 grid grid-cols-12 gap-8 items-start">
        <!-- Sticky TOC (Left) -->
        <aside class="col-span-12 lg:col-span-4 xl:col-span-3 lg:sticky lg:top-32 flex flex-col gap-4">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm flex flex-col gap-3">
            <h2 class="font-headline text-sm font-bold text-navy uppercase tracking-wider">Table of Contents (21)</h2>
            <nav aria-label="Privacy Policy Sections" class="flex flex-col gap-1 max-h-[614px] overflow-y-auto pr-1 text-[13px]" data-stitch-vh="max-h-[614px]===max-h-[60vh]">
              <a href="#sec-1" class="toc-link px-2.5 py-1.5 rounded hover:bg-surface text-navy font-medium">1. Introduction</a>
              <a href="#sec-2" class="toc-link px-2.5 py-1.5 rounded hover:bg-surface text-navy font-medium">2. Business &amp; Data Controller</a>
              <a href="#sec-3" class="toc-link px-2.5 py-1.5 rounded hover:bg-surface text-navy font-medium">3. Information We Collect</a>
              <a href="#sec-4" class="toc-link px-2.5 py-1.5 rounded hover:bg-surface text-navy font-medium">4. How We Collect Information</a>
              <a href="#sec-5" class="toc-link px-2.5 py-1.5 rounded hover:bg-surface text-navy font-medium">5. Purpose of Data Collection</a>
              <a href="#sec-6" class="toc-link px-2.5 py-1.5 rounded hover:bg-surface text-navy font-medium">6. Legal Basis &amp; Consent</a>
              <a href="#sec-7" class="toc-link px-2.5 py-1.5 rounded hover:bg-surface text-navy font-semibold">7. Payment &amp; Razorpay Security</a>
              <a href="#sec-8" class="toc-link px-2.5 py-1.5 rounded hover:bg-surface text-navy font-medium">8. Email OTP &amp; Account Security</a>
              <a href="#sec-9" class="toc-link px-2.5 py-1.5 rounded hover:bg-surface text-navy font-medium">9. Cookies &amp; Local Storage</a>
              <a href="#sec-10" class="toc-link px-2.5 py-1.5 rounded hover:bg-surface text-navy font-medium">10. Order &amp; Delivery Sharing</a>
              <a href="#sec-11" class="toc-link px-2.5 py-1.5 rounded hover:bg-surface text-navy font-medium">11. Bulk &amp; Academy Enquiries</a>
              <a href="#sec-12" class="toc-link px-2.5 py-1.5 rounded hover:bg-surface text-navy font-medium">12. Data Retention</a>
              <a href="#sec-13" class="toc-link px-2.5 py-1.5 rounded hover:bg-surface text-navy font-medium">13. Security Measures</a>
              <a href="#sec-14" class="toc-link px-2.5 py-1.5 rounded hover:bg-surface text-navy font-medium">14. Your Rights (Access/Delete)</a>
              <a href="#sec-15" class="toc-link px-2.5 py-1.5 rounded hover:bg-surface text-navy font-medium">15. Marketing Preferences</a>
              <a href="#sec-16" class="toc-link px-2.5 py-1.5 rounded hover:bg-surface text-navy font-medium">16. Third-Party Links</a>
              <a href="#sec-17" class="toc-link px-2.5 py-1.5 rounded hover:bg-surface text-navy font-medium">17. Children&#39;s Privacy</a>
              <a href="#sec-18" class="toc-link px-2.5 py-1.5 rounded hover:bg-surface text-navy font-medium">18. Policy Updates</a>
              <a href="#sec-19" class="toc-link px-2.5 py-1.5 rounded hover:bg-surface text-navy font-medium">19. Grievance Redressal</a>
              <a href="#sec-20" class="toc-link px-2.5 py-1.5 rounded hover:bg-surface text-navy font-medium">20. Governing Law</a>
              <a href="#sec-21" class="toc-link px-2.5 py-1.5 rounded hover:bg-surface text-navy font-medium">21. Privacy Contact</a>
            </nav>
          </div>
        </aside>

        <!-- Right Content Column -->
        <div class="col-span-12 lg:col-span-8 xl:col-span-9 flex flex-col gap-6">
          <!-- Interactive Privacy Controls -->
          <section class="bg-surface-card border border-gold/50 rounded-xl p-6 shadow-sm flex flex-col gap-5 no-print" aria-label="Privacy Controls">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-outline-variant pb-3">
              <div>
                <h2 class="font-headline text-lg font-bold text-navy">Manage Your Privacy Controls</h2>
                <p class="text-sm text-on-surface-variant">Update marketing or cookie preferences, or submit an account access/deletion request (identity verification required).</p>
              </div>
              <span id="pref-saved-badge" class="hidden px-3 py-1 rounded-full bg-rating-green text-on-rating-green text-xs font-semibold">Preferences Saved</span>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div class="p-4 rounded-lg bg-surface border border-outline-variant flex flex-col gap-3">
                <h3 class="font-headline text-sm font-bold text-navy">Marketing &amp; Notification Preferences</h3>
                <label class="flex items-center justify-between gap-3 text-sm text-navy min-h-[36px]">
                  <span>Order &amp; Restock Email Alerts</span>
                  <input type="checkbox" checked class="rounded border-outline-variant text-navy focus:ring-gold">
                </label>
                <label class="flex items-center justify-between gap-3 text-sm text-navy min-h-[36px]">
                  <span>Promotional &amp; Seasonal Offers</span>
                  <input type="checkbox" class="rounded border-outline-variant text-navy focus:ring-gold">
                </label>
                <button type="button" class="save-pref-btn mt-1 px-4 py-2 min-h-[44px] rounded-lg bg-navy text-on-navy text-xs font-semibold hover:bg-navy-light w-fit">Save Marketing Preferences</button>
              </div>
              <div class="p-4 rounded-lg bg-surface border border-outline-variant flex flex-col gap-3">
                <h3 class="font-headline text-sm font-bold text-navy">Cookie Preferences</h3>
                <label class="flex items-center justify-between gap-3 text-sm text-on-surface-variant min-h-[36px]">
                  <span>Essential Session &amp; Cart Cookies (Required)</span>
                  <input type="checkbox" checked disabled class="rounded border-outline-variant text-navy">
                </label>
                <label class="flex items-center justify-between gap-3 text-sm text-navy min-h-[36px]">
                  <span>Analytics &amp; Storefront Performance</span>
                  <input type="checkbox" checked class="rounded border-outline-variant text-navy focus:ring-gold">
                </label>
                <button type="button" class="save-pref-btn mt-1 px-4 py-2 min-h-[44px] rounded-lg border border-navy text-navy text-xs font-semibold hover:bg-surface-card w-fit">Save Cookie Preferences</button>
              </div>
            </div>
            <div class="flex flex-wrap items-center gap-3 pt-1">
              <button type="button" data-req="access" class="privacy-req-btn px-4 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold text-sm font-bold hover:opacity-95">Request Data Access / Correction</button>
              <button type="button" data-req="delete" class="privacy-req-btn px-4 py-2.5 min-h-[44px] rounded-lg border border-error text-error text-sm font-semibold hover:bg-error/5">Request Account Deletion</button>
            </div>
            <div id="privacy-req-status" class="hidden p-3.5 rounded-lg bg-gold-soft border border-gold/50 text-sm text-navy"></div>
          </section>

          <!-- 21 Policy Sections -->
          <article class="bg-surface-card border border-outline-variant rounded-xl p-6 lg:p-8 shadow-sm flex flex-col gap-6 text-[15px] leading-relaxed text-on-surface-variant">
            <section id="sec-1" class="flex flex-col gap-1.5"><h2 class="font-headline text-lg font-bold text-navy">1. Introduction</h2><p>RR Enterprises (&#34;we&#34;, &#34;our&#34;, &#34;us&#34;) respects your privacy and is committed to protecting the personal data you share when visiting our website, creating an account, or placing an order for uniform accessories.</p></section>
            <section id="sec-2" class="flex flex-col gap-1.5"><h2 class="font-headline text-lg font-bold text-navy">2. Business &amp; Data Controller Details</h2><p>RR Enterprises operates as an independent commercial supplier of uniform accessories (Demo data address: 142 Defence Enclave, Sadar Bazaar, Delhi Cantt — 110010). GSTIN and statutory details are configurable in Business Settings.</p></section>
            <section id="sec-3" class="flex flex-col gap-1.5"><h2 class="font-headline text-lg font-bold text-navy">3. Information We Collect</h2><p>We collect contact details (name, email address, phone number), shipping and billing addresses, order history, size preferences, and support or bulk enquiry details you voluntarily submit.</p></section>
            <section id="sec-4" class="flex flex-col gap-1.5"><h2 class="font-headline text-lg font-bold text-navy">4. How We Collect Information</h2><p>Data is collected directly from forms you submit (checkout, Email OTP login, return requests, bulk enquiries, notify-me alerts) and automatically through essential session cookies.</p></section>
            <section id="sec-5" class="flex flex-col gap-1.5"><h2 class="font-headline text-lg font-bold text-navy">5. Purpose of Data Collection</h2><p>Your information is used strictly to process and deliver orders, verify identity via Email OTP, issue GST invoices, handle returns/exchanges, and respond to support enquiries.</p></section>
            <section id="sec-6" class="flex flex-col gap-1.5"><h2 class="font-headline text-lg font-bold text-navy">6. Legal Basis &amp; Consent</h2><p>We process personal data based on contractual necessity (fulfilling your order), legal compliance (tax and invoicing), and your explicit consent for optional communications.</p></section>
            <section id="sec-7" class="flex flex-col gap-2 p-4 rounded-lg bg-surface border border-navy/20">
              <h2 class="font-headline text-lg font-bold text-navy">7. Payment Information &amp; Razorpay Security</h2>
              <p class="text-navy font-medium">All online payments (UPI, debit/credit cards, netbanking, wallets) are processed directly by Razorpay over encrypted connections. RR Enterprises never collects, views, or stores your card number, CVV, or UPI PIN.</p>
            </section>
            <section id="sec-8" class="flex flex-col gap-1.5"><h2 class="font-headline text-lg font-bold text-navy">8. Email OTP &amp; Account Security</h2><p>Customer login uses a 6-digit Email OTP valid for 10 minutes with a maximum of 3 attempts before a 15-minute lock. OTP codes are hashed and expire automatically.</p></section>
            <section id="sec-9" class="flex flex-col gap-1.5"><h2 class="font-headline text-lg font-bold text-navy">9. Cookies &amp; Local Storage</h2><p>Essential cookies maintain your shopping cart, wishlist, and authenticated session. Optional analytics preferences can be adjusted in the Privacy Controls panel above.</p></section>
            <section id="sec-10" class="flex flex-col gap-1.5"><h2 class="font-headline text-lg font-bold text-navy">10. Order &amp; Delivery Information Sharing</h2><p>We share only necessary delivery details (recipient name, address, phone number) with assigned delivery staff or courier partners solely to complete shipment and COD collection.</p></section>
            <section id="sec-11" class="flex flex-col gap-1.5"><h2 class="font-headline text-lg font-bold text-navy">11. Bulk &amp; Academy Enquiry Data</h2><p>Institutional quotes, GSTIN numbers, and unit contact details submitted via Bulk Enquiry are used exclusively for preparing quotations and fulfilling bulk orders.</p></section>
            <section id="sec-12" class="flex flex-col gap-1.5"><h2 class="font-headline text-lg font-bold text-navy">12. Data Retention Policy</h2><p>Order and invoice records are retained as required by Indian tax and accounting laws. Account profiles remain active until you request deletion.</p></section>
            <section id="sec-13" class="flex flex-col gap-1.5"><h2 class="font-headline text-lg font-bold text-navy">13. Data Security Measures</h2><p>We enforce HTTPS encryption, role-based admin access, masked customer PII in admin logs, and redacted error logging to safeguard stored data.</p></section>
            <section id="sec-14" class="flex flex-col gap-1.5"><h2 class="font-headline text-lg font-bold text-navy">14. Customer Rights — Access, Correction &amp; Deletion</h2><p>You may request access to, correction of, or deletion of your personal data at any time. All such requests require Email OTP or identity verification before execution.</p></section>
            <section id="sec-15" class="flex flex-col gap-1.5"><h2 class="font-headline text-lg font-bold text-navy">15. Marketing &amp; Notification Preferences</h2><p>You can opt in or out of promotional emails and restock alerts at any time using the Privacy Controls panel or the unsubscribe link in our emails.</p></section>
            <section id="sec-16" class="flex flex-col gap-1.5"><h2 class="font-headline text-lg font-bold text-navy">16. Third-Party Links &amp; WhatsApp</h2><p>Clicking external links such as WhatsApp or social media platforms is governed by those respective platforms&#39; privacy policies.</p></section>
            <section id="sec-17" class="flex flex-col gap-1.5"><h2 class="font-headline text-lg font-bold text-navy">17. Children&#39;s Privacy</h2><p>Our storefront is intended for adult buyers and authorised academy/unit representatives. We do not knowingly collect data from individuals under 18 years of age.</p></section>
            <section id="sec-18" class="flex flex-col gap-1.5"><h2 class="font-headline text-lg font-bold text-navy">18. Policy Updates &amp; Versioning</h2><p>When this Privacy Policy is updated, the version number and Last Updated date at the top of this page are revised accordingly.</p></section>
            <section id="sec-19" class="flex flex-col gap-1.5"><h2 class="font-headline text-lg font-bold text-navy">19. Grievance Redressal</h2><p>Any privacy-related concern or complaint is acknowledged and reviewed by our designated Grievance Officer within applicable statutory timelines.</p></section>
            <section id="sec-20" class="flex flex-col gap-1.5"><h2 class="font-headline text-lg font-bold text-navy">20. Governing Law</h2><p>This Privacy Policy is governed by the laws of India, including applicable provisions of the Digital Personal Data Protection Act and Information Technology Rules.</p></section>
            <section id="sec-21" class="flex flex-col gap-1.5"><h2 class="font-headline text-lg font-bold text-navy">21. Privacy Contact</h2><p>For privacy requests, email <a href="mailto:support@rrenterprises.in" class="text-navy font-semibold underline">support@rrenterprises.in</a> or call <a href="tel:+919999999999" class="text-navy font-semibold underline">+91 99999 99999</a>.</p></section>
          </article>
        </div>
      </section>
    </main>

    <!-- Dark Navy Footer -->
    <footer class="bg-navy text-on-navy border-t border-gold/30">
      <div class="max-w-7xl mx-auto px-6 py-10 flex flex-wrap items-center justify-between gap-4 text-xs">
        <div class="flex flex-wrap items-center gap-4">
          <a href="about.php" class="hover:text-gold">About Us</a>
          <a href="contact.php" class="hover:text-gold">Contact Us</a>
          <a href="faq.php" class="hover:text-gold">FAQ</a>
          <a href="privacy-policy.php" class="text-gold font-semibold">Privacy Policy</a>
          <a href="terms.php" class="hover:text-gold">Terms &amp; Conditions</a>
          <a href="shipping-policy.php" class="hover:text-gold">Shipping Policy</a>
          <a href="return-policy.php" class="hover:text-gold">Return and Refund</a>
        </div>
        <p class="text-on-navy/70">© 2026 RR Enterprises. All rights reserved.</p>
      </div>
    </footer>
  </div>

  <script>
    (function () {
      const badge = document.getElementById('pref-saved-badge');
      document.querySelectorAll('.save-pref-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
          badge.classList.remove('hidden');
          setTimeout(() => badge.classList.add('hidden'), 2500);
        });
      });

      const statusBox = document.getElementById('privacy-req-status');
      document.querySelectorAll('.privacy-req-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
          const isDelete = btn.dataset.req === 'delete';
          statusBox.classList.remove('hidden');
          statusBox.textContent = isDelete
            ? 'Account deletion request initiated (Demo data). Identity verification via Email OTP is required before permanent deletion.'
            : 'Data access/correction request initiated (Demo data). Identity verification via Email OTP is required before releasing records.';
        });
      });

      const shareBtn = document.getElementById('privacy-share-btn');
      shareBtn?.addEventListener('click', async () => {
        try {
          if (navigator.share) await navigator.share({ title: 'RR Enterprises Privacy Policy', url: window.location.href });
          else if (navigator.clipboard) await navigator.clipboard.writeText(window.location.href);
        } catch (_) {}
      });
    })();
  </script>


</body></html><?php } ?>