<?php require_once __DIR__ . '/includes/device.php'; ?>
<?php if (rr_is_mobile()) { ?>
<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Frequently Asked Questions — RR Enterprises</title>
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
    html, body { font-family: 'Inter', sans-serif; }
    .material-symbols-outlined { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; }
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
  </style>
<?php include __DIR__ . '/includes/screen-switch.php'; ?>
</head>
<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-24 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">

    <!-- Compact Mobile Header (Logo image only at 36px height) -->
    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm">
      <div class="flex items-center justify-between gap-2 px-3 py-2">
        <div class="flex items-center gap-2 min-w-0">
          <button id="mobile-menu-open" type="button" aria-label="Open navigation menu" aria-controls="mobile-drawer" aria-expanded="false" class="inline-flex items-center justify-center w-11 h-11 rounded-full text-navy hover:bg-surface shrink-0">
            <span class="material-symbols-outlined text-[24px]" aria-hidden="true">menu</span>
          </button>
          <a href="index.php" aria-label="RR Enterprises Home" class="flex items-center shrink-0">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrDdLPcag8QuyqWnftJVtWoBiVEMlV93khwNyHzAu1CFpErEAO_pYpbxfqgFLotY7dxqEl291l_dvOW-AuXIOEoUllTKuW0nNGjmCe3YlWyg94NzinbF14afJIEraE1BTex-aA1m8NZFtUYcxFRsOHnroeprXesL2PG6P3ylpT1laXzhbHj1T6KXeN5N6SdXaVhmPQTpDeOruls32JXz_qfp53-7uktAYkeu0vuFaBTwf6o9j1h-LijFIVSHBw" alt="RR Enterprises" class="h-9 w-auto object-contain rounded">
          </a>
        </div>
        <div class="flex items-center gap-0.5 shrink-0">
          <a href="https://wa.me/919999999999" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp" class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-whatsapp text-on-whatsapp shadow-sm mr-0.5">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chat</span>
          </a>
          <a href="wishlist.php" aria-label="Wishlist" class="inline-flex items-center justify-center w-10 h-10 rounded-full text-navy hover:bg-surface"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">favorite_border</span></a>
          <a href="account.php" aria-label="Account" class="inline-flex items-center justify-center w-10 h-10 rounded-full text-navy hover:bg-surface"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">person</span></a>
          <a href="cart.php" aria-label="Shopping Cart" class="relative inline-flex items-center justify-center w-10 h-10 rounded-full text-navy hover:bg-surface">
            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">shopping_cart</span>
            <span class="absolute top-1 right-1 min-w-4 h-4 px-1 rounded-full bg-gold text-on-gold font-label text-[10px] font-bold flex items-center justify-center tabular-nums">2</span>
          </a>
        </div>
      </div>
      <div class="px-3 pb-2.5">
        <form action="shop.php" method="GET" role="search" class="relative w-full">
          <div class="flex items-center bg-surface border border-outline-variant rounded-full px-3 py-1 focus-within:border-navy">
            <span class="material-symbols-outlined text-on-surface-variant text-[20px] mr-2" aria-hidden="true">search</span>
            <input id="mobile-header-search" name="q" type="search" placeholder="Search badge, cap, belt, shoes..." class="w-full border-0 bg-transparent text-[13px] text-navy placeholder:text-on-surface-variant focus:ring-0 p-1.5">
          </div>
        </form>
      </div>
    </header>

    <!-- Mobile Slide-Out Navigation Drawer -->
    <div id="mobile-drawer" class="hidden fixed inset-0 z-50" role="dialog" aria-modal="true" aria-label="Site navigation">
      <div id="mobile-drawer-backdrop" class="fixed inset-0 bg-navy/60"></div>
      <nav class="relative w-72 max-w-[85vw] min-h-[884px] bg-surface-card text-navy p-4 flex flex-col justify-between shadow-xl" data-stitch-vh="min-h-[884px]===min-h-screen">
        <div class="flex flex-col gap-4">
          <div class="flex items-center justify-between border-b border-outline-variant pb-3">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrDdLPcag8QuyqWnftJVtWoBiVEMlV93khwNyHzAu1CFpErEAO_pYpbxfqgFLotY7dxqEl291l_dvOW-AuXIOEoUllTKuW0nNGjmCe3YlWyg94NzinbF14afJIEraE1BTex-aA1m8NZFtUYcxFRsOHnroeprXesL2PG6P3ylpT1laXzhbHj1T6KXeN5N6SdXaVhmPQTpDeOruls32JXz_qfp53-7uktAYkeu0vuFaBTwf6o9j1h-LijFIVSHBw" alt="RR Enterprises" class="h-9 w-auto object-contain rounded">
            <button id="mobile-menu-close" type="button" aria-label="Close navigation menu" class="w-11 h-11 inline-flex items-center justify-center rounded-full hover:bg-surface">
              <span class="material-symbols-outlined text-[22px]" aria-hidden="true">close</span>
            </button>
          </div>
          <ul class="flex flex-col gap-1.5">
            <li><a href="index.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Home</a></li>
            <li><a href="shop.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Shop All Accessories</a></li>
            <li><a href="faq.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg bg-navy text-on-navy font-title text-[14px] font-semibold">FAQ</a></li>
            <li><a href="shipping-policy.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Shipping Policy</a></li>
            <li><a href="return-policy.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Returns &amp; Refunds</a></li>
            <li><a href="contact.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Contact Support</a></li>
          </ul>
        </div>
      </nav>
    </div>

    <main class="flex-1 flex flex-col gap-5 pb-6">
      <!-- Hero + Search -->
      <section class="bg-navy text-on-navy px-4 py-6 flex flex-col gap-4 border-b border-gold/30">
        <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs text-on-navy/75">
          <a href="index.php" class="hover:text-gold">Home</a>
          <span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span>
          <span class="text-gold font-semibold" aria-current="page">FAQ</span>
        </nav>
        <div class="flex flex-col gap-1.5">
          <h1 class="font-headline text-2xl font-bold text-on-navy">Frequently Asked Questions</h1>
          <p class="text-[14px] text-on-navy/85 leading-relaxed">Answers on sizing, orders, Razorpay payments, shipping, returns, Email OTP, and bulk orders.</p>
        </div>
        <div class="flex items-center bg-surface-card border border-outline-variant rounded-xl px-3 min-h-[48px]">
          <span class="material-symbols-outlined text-on-surface-variant text-[20px] mr-2" aria-hidden="true">search</span>
          <input id="m-faq-search" type="search" placeholder="Search FAQ (e.g. OTP, size, COD)..." class="w-full border-0 bg-transparent text-[15px] text-navy placeholder:text-on-surface-variant focus:ring-0 py-2">
          <button id="m-faq-clear" type="button" aria-label="Clear search" class="hidden w-9 h-9 inline-flex items-center justify-center rounded-full text-on-surface-variant">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
          </button>
        </div>
      </section>

      <!-- Horizontal Category Chips -->
      <section class="px-4 flex flex-col gap-3">
        <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-1" role="tablist" aria-label="FAQ Categories">
          <button type="button" data-category="all" class="m-cat-chip shrink-0 px-3.5 py-2 min-h-[44px] rounded-full bg-navy text-on-navy text-xs font-semibold">All (16)</button>
          <button type="button" data-category="general" class="m-cat-chip shrink-0 px-3.5 py-2 min-h-[44px] rounded-full bg-surface-card border border-outline-variant text-navy text-xs font-medium">General</button>
          <button type="button" data-category="products" class="m-cat-chip shrink-0 px-3.5 py-2 min-h-[44px] rounded-full bg-surface-card border border-outline-variant text-navy text-xs font-medium">Products</button>
          <button type="button" data-category="sizes" class="m-cat-chip shrink-0 px-3.5 py-2 min-h-[44px] rounded-full bg-surface-card border border-outline-variant text-navy text-xs font-medium">Sizes</button>
          <button type="button" data-category="orders" class="m-cat-chip shrink-0 px-3.5 py-2 min-h-[44px] rounded-full bg-surface-card border border-outline-variant text-navy text-xs font-medium">Orders</button>
          <button type="button" data-category="payments" class="m-cat-chip shrink-0 px-3.5 py-2 min-h-[44px] rounded-full bg-surface-card border border-outline-variant text-navy text-xs font-medium">Payments</button>
          <button type="button" data-category="shipping" class="m-cat-chip shrink-0 px-3.5 py-2 min-h-[44px] rounded-full bg-surface-card border border-outline-variant text-navy text-xs font-medium">Shipping</button>
          <button type="button" data-category="returns" class="m-cat-chip shrink-0 px-3.5 py-2 min-h-[44px] rounded-full bg-surface-card border border-outline-variant text-navy text-xs font-medium">Returns</button>
          <button type="button" data-category="account" class="m-cat-chip shrink-0 px-3.5 py-2 min-h-[44px] rounded-full bg-surface-card border border-outline-variant text-navy text-xs font-medium">Email OTP</button>
          <button type="button" data-category="bulk" class="m-cat-chip shrink-0 px-3.5 py-2 min-h-[44px] rounded-full bg-surface-card border border-outline-variant text-navy text-xs font-medium">Bulk Orders</button>
          <button type="button" data-category="custom" class="m-cat-chip shrink-0 px-3.5 py-2 min-h-[44px] rounded-full bg-surface-card border border-outline-variant text-navy text-xs font-medium">Custom Rank</button>
        </div>

        <!-- No Results State -->
        <div id="m-faq-empty" class="hidden bg-surface-card border border-outline-variant rounded-xl p-6 text-center flex flex-col items-center gap-3">
          <span class="material-symbols-outlined text-[36px] text-gold" aria-hidden="true">search_off</span>
          <h2 class="font-headline text-base font-bold text-navy">No matching questions</h2>
          <p class="text-sm text-on-surface-variant">Try another keyword or clear your filter.</p>
          <button id="m-faq-reset" type="button" class="px-4 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold font-bold text-sm">Reset Filters</button>
        </div>

        <!-- Full-Width Accordion Cards -->
        <div id="m-faq-list" class="flex flex-col gap-3">
          <article class="m-faq-item bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm" data-category="general">
            <button type="button" aria-expanded="true" class="m-faq-trigger w-full p-4 min-h-[52px] flex items-center justify-between gap-3 text-left">
              <div class="flex flex-col gap-0.5">
                <span class="text-[11px] font-bold uppercase text-gold-dark">General</span>
                <h2 class="font-headline text-[15px] font-semibold text-navy">1. Who is RR Enterprises?</h2>
              </div>
              <span class="m-faq-icon material-symbols-outlined text-navy text-[22px] shrink-0" aria-hidden="true">expand_less</span>
            </button>
            <div class="m-faq-panel px-4 pb-4 pt-2 border-t border-outline-variant/60 flex flex-col gap-2">
              <p class="text-[15px] text-on-surface-variant leading-relaxed">RR Enterprises is an independent supplier of uniform accessories, rank insignia, caps, belts, and footwear for Indian Navy, Indian Army, and Merchant Navy personnel.</p>
              <div class="flex items-center gap-2 pt-2 text-xs"><span class="text-on-surface-variant">Helpful?</span><button type="button" class="m-help-btn px-3 py-1.5 min-h-[36px] rounded border border-outline-variant font-semibold text-navy">Yes</button><button type="button" class="m-help-btn px-3 py-1.5 min-h-[36px] rounded border border-outline-variant font-semibold text-navy">No</button></div>
            </div>
          </article>

          <article class="m-faq-item bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm" data-category="products">
            <button type="button" aria-expanded="false" class="m-faq-trigger w-full p-4 min-h-[52px] flex items-center justify-between gap-3 text-left">
              <div class="flex flex-col gap-0.5">
                <span class="text-[11px] font-bold uppercase text-gold-dark">Products</span>
                <h2 class="font-headline text-[15px] font-semibold text-navy">2. Are badges and caps made to standard uniform specs?</h2>
              </div>
              <span class="m-faq-icon material-symbols-outlined text-navy text-[22px] shrink-0" aria-hidden="true">expand_more</span>
            </button>
            <div class="m-faq-panel hidden px-4 pb-4 pt-2 border-t border-outline-variant/60 flex flex-col gap-2">
              <p class="text-[15px] text-on-surface-variant leading-relaxed">Each listing details material, dimensions, and rank compatibility so you can match your dress regulations before ordering.</p>
            </div>
          </article>

          <article class="m-faq-item bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm" data-category="sizes">
            <button type="button" aria-expanded="false" class="m-faq-trigger w-full p-4 min-h-[52px] flex items-center justify-between gap-3 text-left">
              <div class="flex flex-col gap-0.5">
                <span class="text-[11px] font-bold uppercase text-gold-dark">Sizes</span>
                <h2 class="font-headline text-[15px] font-semibold text-navy">3. How do I measure my cap, shoe, or belt size?</h2>
              </div>
              <span class="m-faq-icon material-symbols-outlined text-navy text-[22px] shrink-0" aria-hidden="true">expand_more</span>
            </button>
            <div class="m-faq-panel hidden px-4 pb-4 pt-2 border-t border-outline-variant/60 flex flex-col gap-2">
              <p class="text-[15px] text-on-surface-variant leading-relaxed">Measure head circumference 1 cm above eyebrows for caps/berets, foot length in cm for shoes, and waist in inches for belts using the Size Chart on each product page.</p>
            </div>
          </article>

          <article class="m-faq-item bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm" data-category="orders">
            <button type="button" aria-expanded="false" class="m-faq-trigger w-full p-4 min-h-[52px] flex items-center justify-between gap-3 text-left">
              <div class="flex flex-col gap-0.5">
                <span class="text-[11px] font-bold uppercase text-gold-dark">Orders</span>
                <h2 class="font-headline text-[15px] font-semibold text-navy">4. How do I track my order?</h2>
              </div>
              <span class="m-faq-icon material-symbols-outlined text-navy text-[22px] shrink-0" aria-hidden="true">expand_more</span>
            </button>
            <div class="m-faq-panel hidden px-4 pb-4 pt-2 border-t border-outline-variant/60 flex flex-col gap-2">
              <p class="text-[15px] text-on-surface-variant leading-relaxed">Log in with Email OTP to check My Orders, or enter your Order ID and email on the Track Order page.</p>
            </div>
          </article>

          <article class="m-faq-item bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm" data-category="payments">
            <button type="button" aria-expanded="false" class="m-faq-trigger w-full p-4 min-h-[52px] flex items-center justify-between gap-3 text-left">
              <div class="flex flex-col gap-0.5">
                <span class="text-[11px] font-bold uppercase text-gold-dark">Payments</span>
                <h2 class="font-headline text-[15px] font-semibold text-navy">5. Is Cash on Delivery (COD) and Razorpay supported?</h2>
              </div>
              <span class="m-faq-icon material-symbols-outlined text-navy text-[22px] shrink-0" aria-hidden="true">expand_more</span>
            </button>
            <div class="m-faq-panel hidden px-4 pb-4 pt-2 border-t border-outline-variant/60 flex flex-col gap-2">
              <p class="text-[15px] text-on-surface-variant leading-relaxed">Yes. UPI, cards, netbanking via Razorpay, and COD on serviceable PIN codes are supported. Card/UPI PINs are never stored by RR Enterprises.</p>
            </div>
          </article>

          <article class="m-faq-item bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm" data-category="shipping">
            <button type="button" aria-expanded="false" class="m-faq-trigger w-full p-4 min-h-[52px] flex items-center justify-between gap-3 text-left">
              <div class="flex flex-col gap-0.5">
                <span class="text-[11px] font-bold uppercase text-gold-dark">Shipping</span>
                <h2 class="font-headline text-[15px] font-semibold text-navy">6. How do I check PIN code serviceability &amp; free shipping?</h2>
              </div>
              <span class="m-faq-icon material-symbols-outlined text-navy text-[22px] shrink-0" aria-hidden="true">expand_more</span>
            </button>
            <div class="m-faq-panel hidden px-4 pb-4 pt-2 border-t border-outline-variant/60 flex flex-col gap-2">
              <p class="text-[15px] text-on-surface-variant leading-relaxed">Use the PIN Code Checker on the Shipping &amp; Delivery page. Orders above ₹999 (Demo data, configured in admin settings) qualify for free standard shipping.</p>
            </div>
          </article>

          <article class="m-faq-item bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm" data-category="returns">
            <button type="button" aria-expanded="false" class="m-faq-trigger w-full p-4 min-h-[52px] flex items-center justify-between gap-3 text-left">
              <div class="flex flex-col gap-0.5">
                <span class="text-[11px] font-bold uppercase text-gold-dark">Returns</span>
                <h2 class="font-headline text-[15px] font-semibold text-navy">7. What is the return &amp; refund policy?</h2>
              </div>
              <span class="m-faq-icon material-symbols-outlined text-navy text-[22px] shrink-0" aria-hidden="true">expand_more</span>
            </button>
            <div class="m-faq-panel hidden px-4 pb-4 pt-2 border-t border-outline-variant/60 flex flex-col gap-2">
              <p class="text-[15px] text-on-surface-variant leading-relaxed">Unused items in original packaging are eligible within the active return window (Demo data: 7 days). Custom rank and personalised items are non-returnable unless damaged or defective.</p>
            </div>
          </article>

          <article class="m-faq-item bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm" data-category="account">
            <button type="button" aria-expanded="false" class="m-faq-trigger w-full p-4 min-h-[52px] flex items-center justify-between gap-3 text-left">
              <div class="flex flex-col gap-0.5">
                <span class="text-[11px] font-bold uppercase text-gold-dark">Account &amp; Email OTP</span>
                <h2 class="font-headline text-[15px] font-semibold text-navy">8. How does Email OTP login work?</h2>
              </div>
              <span class="m-faq-icon material-symbols-outlined text-navy text-[22px] shrink-0" aria-hidden="true">expand_more</span>
            </button>
            <div class="m-faq-panel hidden px-4 pb-4 pt-2 border-t border-outline-variant/60 flex flex-col gap-2">
              <p class="text-[15px] text-on-surface-variant leading-relaxed">We send a 6-digit OTP valid for 10 minutes. Up to 3 attempts are allowed before a 15-minute security lock.</p>
            </div>
          </article>

          <article class="m-faq-item bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm" data-category="bulk">
            <button type="button" aria-expanded="false" class="m-faq-trigger w-full p-4 min-h-[52px] flex items-center justify-between gap-3 text-left">
              <div class="flex flex-col gap-0.5">
                <span class="text-[11px] font-bold uppercase text-gold-dark">Bulk Orders</span>
                <h2 class="font-headline text-[15px] font-semibold text-navy">9. Do you handle academy and bulk fleet orders?</h2>
              </div>
              <span class="m-faq-icon material-symbols-outlined text-navy text-[22px] shrink-0" aria-hidden="true">expand_more</span>
            </button>
            <div class="m-faq-panel hidden px-4 pb-4 pt-2 border-t border-outline-variant/60 flex flex-col gap-2">
              <p class="text-[15px] text-on-surface-variant leading-relaxed">Yes, submit a Bulk Enquiry with item quantities and GSTIN details for a formal quote.</p>
            </div>
          </article>

          <article class="m-faq-item bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm" data-category="custom">
            <button type="button" aria-expanded="false" class="m-faq-trigger w-full p-4 min-h-[52px] flex items-center justify-between gap-3 text-left">
              <div class="flex flex-col gap-0.5">
                <span class="text-[11px] font-bold uppercase text-gold-dark">Custom Rank</span>
                <h2 class="font-headline text-[15px] font-semibold text-navy">10. Do custom rank accessories take longer to dispatch?</h2>
              </div>
              <span class="m-faq-icon material-symbols-outlined text-navy text-[22px] shrink-0" aria-hidden="true">expand_more</span>
            </button>
            <div class="m-faq-panel hidden px-4 pb-4 pt-2 border-t border-outline-variant/60 flex flex-col gap-2">
              <p class="text-[15px] text-on-surface-variant leading-relaxed">Yes, custom rank epaulettes and engraved nameplates require additional crafting time shown on the product page.</p>
            </div>
          </article>
        </div>

        <!-- Inline Action Buttons (No Floating WhatsApp) -->
        <div class="bg-navy text-on-navy rounded-xl p-4 flex flex-col gap-3">
          <h2 class="font-headline text-base font-bold">Need direct assistance?</h2>
          <div class="grid grid-cols-2 gap-2.5">
            <a href="contact.php" class="px-3 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold font-bold text-xs inline-flex items-center justify-center gap-1.5">Contact Support</a>
            <a href="https://wa.me/919999999999" target="_blank" rel="noopener noreferrer" class="px-3 py-2.5 min-h-[44px] rounded-lg bg-whatsapp text-on-whatsapp font-semibold text-xs inline-flex items-center justify-center gap-1.5">WhatsApp</a>
            <a href="orders.php" class="px-3 py-2.5 min-h-[44px] rounded-lg border border-gold text-gold font-semibold text-xs inline-flex items-center justify-center">Track Order</a>
            <a href="contact.php?type=bulk-order" class="px-3 py-2.5 min-h-[44px] rounded-lg border border-on-navy/30 text-on-navy font-semibold text-xs inline-flex items-center justify-center">Bulk Enquiry</a>
          </div>
        </div>
      </section>
    </main>

    <!-- Mobile Footer -->
    <footer class="bg-navy text-on-navy px-4 py-8 flex flex-col gap-6 border-t border-gold/30">
      <div class="grid grid-cols-2 gap-6 text-xs">
        <div class="flex flex-col gap-2">
          <h3 class="font-headline text-xs font-bold text-gold uppercase">Company</h3>
          <a href="about.php" class="text-on-navy/85 hover:text-gold">About Us</a>
          <a href="contact.php" class="text-on-navy/85 hover:text-gold">Contact Us</a>
          <a href="faq.php" class="text-on-navy/85 hover:text-gold">FAQ</a>
        </div>
        <div class="flex flex-col gap-2">
          <h3 class="font-headline text-xs font-bold text-gold uppercase">Policies</h3>
          <a href="privacy-policy.php" class="text-on-navy/85 hover:text-gold">Privacy Policy</a>
          <a href="terms.php" class="text-on-navy/85 hover:text-gold">Terms &amp; Conditions</a>
          <a href="shipping-policy.php" class="text-on-navy/85 hover:text-gold">Shipping Policy</a>
          <a href="return-policy.php" class="text-on-navy/85 hover:text-gold">Return and Refund</a>
        </div>
      </div>
      <div class="border-t border-on-navy/15 pt-4 flex flex-col gap-3">
        <span class="font-label text-[11px] font-semibold text-gold">GSTIN: Placeholder (Demo data)</span>
        <div class="flex items-center gap-1.5 flex-wrap">
          <span class="px-2 py-1 rounded bg-surface-card text-navy font-label text-[10px] font-bold">UPI</span>
          <span class="px-2 py-1 rounded bg-surface-card text-navy font-label text-[10px] font-bold">Visa</span>
          <span class="px-2 py-1 rounded bg-surface-card text-navy font-label text-[10px] font-bold">Mastercard</span>
          <span class="px-2 py-1 rounded bg-surface-card text-navy font-label text-[10px] font-bold">RuPay</span>
          <span class="px-2 py-1 rounded bg-gold text-on-gold font-label text-[10px] font-bold">COD</span>
        </div>
        <span class="font-label text-[11px] text-on-navy/70">© 2026 RR Enterprises. All rights reserved.</span>
      </div>
    </footer>

    <!-- Fixed Mobile Bottom Navigation (NO tab highlighted on info pages; hides on input focus) -->
    <nav id="mobile-bottom-nav" aria-label="Primary Mobile Navigation" class="fixed bottom-0 inset-x-0 z-50 bg-navy text-on-navy border-t border-gold/40 shadow-lg">
      <div class="grid grid-cols-5">
        <a href="index.php" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy hover:text-gold">
          <span class="material-symbols-outlined text-[22px]" aria-hidden="true">home</span>
          <span class="font-label text-[11px] font-medium">Home</span>
        </a>
        <a href="shop.php" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy hover:text-gold">
          <span class="material-symbols-outlined text-[22px]" aria-hidden="true">storefront</span>
          <span class="font-label text-[11px] font-medium">Shop</span>
        </a>
        <button id="bottom-search-btn" type="button" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy hover:text-gold">
          <span class="material-symbols-outlined text-[22px]" aria-hidden="true">search</span>
          <span class="font-label text-[11px] font-medium">Search</span>
        </button>
        <a href="cart.php" class="relative flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy hover:text-gold">
          <span class="material-symbols-outlined text-[22px]" aria-hidden="true">shopping_cart</span>
          <span class="absolute top-1.5 right-4 min-w-4 h-4 px-1 rounded-full bg-gold text-on-gold font-label text-[10px] font-bold flex items-center justify-center tabular-nums">2</span>
          <span class="font-label text-[11px] font-medium">Cart</span>
        </a>
        <a href="account.php" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy hover:text-gold">
          <span class="material-symbols-outlined text-[22px]" aria-hidden="true">person</span>
          <span class="font-label text-[11px] font-medium">Account</span>
        </a>
      </div>
    </nav>
  </div>

  <script>
    (function () {
      const drawer = document.getElementById('mobile-drawer');
      document.getElementById('mobile-menu-open')?.addEventListener('click', () => drawer.classList.remove('hidden'));
      document.getElementById('mobile-menu-close')?.addEventListener('click', () => drawer.classList.add('hidden'));
      document.getElementById('mobile-drawer-backdrop')?.addEventListener('click', () => drawer.classList.add('hidden'));

      const bottomNav = document.getElementById('mobile-bottom-nav');
      document.addEventListener('focusin', (e) => {
        if (e.target.matches('input, textarea, select')) bottomNav?.classList.add('hidden');
      });
      document.addEventListener('focusout', () => {
        setTimeout(() => {
          if (!document.activeElement?.matches('input, textarea, select')) bottomNav?.classList.remove('hidden');
        }, 100);
      });
      document.getElementById('bottom-search-btn')?.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
        setTimeout(() => document.getElementById('mobile-header-search')?.focus(), 200);
      });

      const searchInput = document.getElementById('m-faq-search');
      const clearBtn = document.getElementById('m-faq-clear');
      const emptyBox = document.getElementById('m-faq-empty');
      const chips = Array.from(document.querySelectorAll('.m-cat-chip'));
      const items = Array.from(document.querySelectorAll('.m-faq-item'));
      let cat = 'all';

      function filter() {
        const q = (searchInput.value || '').trim().toLowerCase();
        clearBtn.classList.toggle('hidden', !q);
        let count = 0;
        items.forEach((item) => {
          const show = (cat === 'all' || item.dataset.category === cat) && (!q || item.textContent.toLowerCase().includes(q));
          item.classList.toggle('hidden', !show);
          if (show) count++;
        });
        emptyBox.classList.toggle('hidden', count > 0);
      }

      searchInput?.addEventListener('input', filter);
      clearBtn?.addEventListener('click', () => { searchInput.value = ''; filter(); });
      document.getElementById('m-faq-reset')?.addEventListener('click', () => { searchInput.value = ''; cat = 'all'; filter(); });

      chips.forEach((c) => {
        c.addEventListener('click', () => {
          cat = c.dataset.category || 'all';
          chips.forEach((x) => {
            const active = x === c;
            x.classList.toggle('bg-navy', active);
            x.classList.toggle('text-on-navy', active);
            x.classList.toggle('bg-surface-card', !active);
            x.classList.toggle('text-navy', !active);
          });
          filter();
        });
      });

      items.forEach((item) => {
        const btn = item.querySelector('.m-faq-trigger');
        const panel = item.querySelector('.m-faq-panel');
        const icon = item.querySelector('.m-faq-icon');
        btn?.addEventListener('click', () => {
          const open = btn.getAttribute('aria-expanded') === 'true';
          btn.setAttribute('aria-expanded', String(!open));
          panel.classList.toggle('hidden', open);
          icon.textContent = open ? 'expand_more' : 'expand_less';
        });
      });

      document.querySelectorAll('.m-help-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
          btn.parentElement.innerHTML = '<span class="text-rating-green font-semibold">Thanks for your feedback!</span>';
        });
      });
    })();
  </script>


</body></html><?php } else { ?>
<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Frequently Asked Questions — RR Enterprises</title>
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
          transitionDuration: {
            'state-change': '150ms',
          },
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

    <!-- Dark Navy Top Bar -->
    <div class="bg-navy text-on-navy py-2 px-6 border-b border-gold/30">
      <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-4 text-[12px] font-medium">
        <div class="flex items-center gap-4">
          <span class="inline-flex items-center gap-1.5">
            <span class="material-symbols-outlined text-gold text-[16px]" aria-hidden="true">local_shipping</span>
            <span>Free Delivery Above ₹999 Across India (Demo data)</span>
          </span>
          <span class="text-on-navy/30" aria-hidden="true">|</span>
          <a href="tel:+919999999999" class="inline-flex items-center gap-1 hover:text-gold transition-colors">
            <span class="material-symbols-outlined text-gold text-[15px]" aria-hidden="true">call</span>
            <span>+91 99999 99999</span>
          </a>
        </div>
        <div class="flex items-center gap-4">
          <a href="https://wa.me/919999999999" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-gold-soft hover:text-gold transition-colors">
            <span class="material-symbols-outlined text-[15px]" aria-hidden="true">chat</span>
            <span>WhatsApp Support</span>
          </a>
          <span class="text-on-navy/30" aria-hidden="true">|</span>
          <a href="orders.php" class="hover:text-gold transition-colors">Track Order</a>
          <span class="text-on-navy/30" aria-hidden="true">|</span>
          <a href="contact.php?type=bulk-order" class="text-gold hover:underline font-semibold">Bulk Quotes</a>
        </div>
      </div>
    </div>

    <!-- Sticky Desktop Header + Mega-Menu Navigation Bar -->
    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm">
      <div class="max-w-7xl mx-auto px-6 py-3 flex items-center justify-between gap-6">
        <a href="index.php" aria-label="RR Enterprises Home" class="flex items-center shrink-0">
          <img src="https://lh3.googleusercontent.com/aida/ALJJyrDdLPcag8QuyqWnftJVtWoBiVEMlV93khwNyHzAu1CFpErEAO_pYpbxfqgFLotY7dxqEl291l_dvOW-AuXIOEoUllTKuW0nNGjmCe3YlWyg94NzinbF14afJIEraE1BTex-aA1m8NZFtUYcxFRsOHnroeprXesL2PG6P3ylpT1laXzhbHj1T6KXeN5N6SdXaVhmPQTpDeOruls32JXz_qfp53-7uktAYkeu0vuFaBTwf6o9j1h-LijFIVSHBw" alt="RR Enterprises" class="h-12 w-auto object-contain rounded">
        </a>

        <form id="desktop-search-form" action="shop.php" method="GET" role="search" class="relative flex-1 max-w-xl">
          <div class="flex items-center bg-surface border border-outline-variant rounded-full px-4 py-1 focus-within:border-navy">
            <span class="material-symbols-outlined text-on-surface-variant text-[20px] mr-2" aria-hidden="true">search</span>
            <input id="desktop-search-input" name="q" type="search" aria-label="Search for badge, cap, belt, shoes, epaulettes" placeholder="Search badge, cap, belt, shoes, epaulettes..." autocomplete="off" class="w-full border-0 bg-transparent text-[14px] text-navy placeholder:text-on-surface-variant focus:ring-0 p-1.5">
            <button type="submit" aria-label="Submit search" class="inline-flex items-center justify-center w-9 h-9 rounded-full text-navy hover:text-gold">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
            </button>
          </div>
          <ul id="desktop-search-suggestions" role="listbox" aria-label="Search suggestions" class="hidden absolute left-0 right-0 mt-1 bg-surface-card border border-outline-variant rounded-lg shadow-md py-1 z-40"></ul>
        </form>

        <div class="flex items-center gap-2 shrink-0">
          <a href="https://wa.me/919999999999" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp" class="inline-flex items-center justify-center w-11 h-11 rounded-full bg-whatsapp text-on-whatsapp hover:opacity-90 transition-opacity shadow-sm">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chat</span>
          </a>
          <a href="wishlist.php" aria-label="Wishlist" class="inline-flex items-center gap-1.5 px-3 py-2 min-h-[44px] rounded-full text-navy hover:bg-surface transition-colors">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">favorite_border</span>
            <span class="font-label text-[13px] font-medium">Wishlist</span>
          </a>
          <a href="account.php" aria-label="Account" class="inline-flex items-center gap-1.5 px-3 py-2 min-h-[44px] rounded-full text-navy hover:bg-surface transition-colors">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">person</span>
            <span class="font-label text-[13px] font-medium">Account</span>
          </a>
          <a href="cart.php" aria-label="Shopping Cart" class="relative inline-flex items-center gap-1.5 px-4 py-2 min-h-[44px] rounded-full bg-navy text-on-navy hover:bg-navy-light transition-colors">
            <span class="material-symbols-outlined text-[20px] text-gold" aria-hidden="true">shopping_cart</span>
            <span class="font-label text-[13px] font-semibold">Cart</span>
            <span class="min-w-5 h-5 px-1 rounded-full bg-gold text-on-gold font-label text-[11px] font-bold flex items-center justify-center tabular-nums">2</span>
          </a>
        </div>
      </div>

      <!-- Menu Bar with Mega-Menu Dropdowns -->
      <nav aria-label="Category Mega-Menu" class="bg-surface border-t border-outline-variant">
        <div class="max-w-7xl mx-auto px-6 flex items-center justify-between gap-2 relative">
          <div class="group relative">
            <a href="shop.php" class="inline-flex items-center gap-1.5 px-3 py-2.5 min-h-[44px] font-title text-[13px] font-semibold text-navy hover:text-gold transition-colors">
              <span class="material-symbols-outlined text-[18px] text-gold" aria-hidden="true">grid_view</span>
              <span>Shop All</span>
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">expand_more</span>
            </a>
            <div class="hidden group-hover:block focus-within:block absolute left-0 top-full w-64 bg-surface-card border border-outline-variant rounded-b-lg shadow-lg p-3 z-40">
              <p class="font-label text-[11px] font-bold uppercase tracking-wider text-on-surface-variant mb-2">Browse Catalog</p>
              <ul class="flex flex-col gap-1 text-[13px]">
                <li><a href="shop.php" class="block px-2 py-1.5 rounded hover:bg-surface text-navy font-medium">All Products</a></li>
                <li><a href="shop.php?sort=newest" class="block px-2 py-1.5 rounded hover:bg-surface text-navy font-medium">New Arrivals</a></li>
                <li><a href="shop.php?sort=popular" class="block px-2 py-1.5 rounded hover:bg-surface text-navy font-medium">Best Sellers</a></li>
              </ul>
            </div>
          </div>
          <div class="group relative">
            <a href="category.php?slug=uniforms" class="inline-flex items-center gap-1 px-2.5 py-2.5 min-h-[44px] font-title text-[13px] font-medium text-navy hover:text-gold transition-colors">
              <span>Uniforms</span><span class="material-symbols-outlined text-[16px]" aria-hidden="true">expand_more</span>
            </a>
          </div>
          <div class="group relative">
            <a href="category.php?slug=caps-berets" class="inline-flex items-center gap-1 px-2.5 py-2.5 min-h-[44px] font-title text-[13px] font-medium text-navy hover:text-gold transition-colors">
              <span>Caps &amp; Berets</span><span class="material-symbols-outlined text-[16px]" aria-hidden="true">expand_more</span>
            </a>
          </div>
          <div class="group relative">
            <a href="category.php?slug=belts" class="inline-flex items-center gap-1 px-2.5 py-2.5 min-h-[44px] font-title text-[13px] font-medium text-navy hover:text-gold transition-colors">
              <span>Belts</span><span class="material-symbols-outlined text-[16px]" aria-hidden="true">expand_more</span>
            </a>
          </div>
          <div class="group relative">
            <a href="category.php?slug=epaulettes" class="inline-flex items-center gap-1 px-2.5 py-2.5 min-h-[44px] font-title text-[13px] font-medium text-navy hover:text-gold transition-colors">
              <span>Epaulettes &amp; Badges</span><span class="material-symbols-outlined text-[16px]" aria-hidden="true">expand_more</span>
            </a>
          </div>
          <div class="group relative">
            <a href="category.php?slug=shoes" class="inline-flex items-center gap-1 px-2.5 py-2.5 min-h-[44px] font-title text-[13px] font-medium text-navy hover:text-gold transition-colors">
              <span>Footwear</span><span class="material-symbols-outlined text-[16px]" aria-hidden="true">expand_more</span>
            </a>
          </div>
          <div class="group relative">
            <a href="shop.php?cat=accessories" class="inline-flex items-center gap-1 px-2.5 py-2.5 min-h-[44px] font-title text-[13px] font-medium text-navy hover:text-gold transition-colors">
              <span>Accessories</span><span class="material-symbols-outlined text-[16px]" aria-hidden="true">expand_more</span>
            </a>
          </div>
          <div class="group relative">
            <a href="contact.php?type=bulk-order" class="inline-flex items-center gap-1 px-2.5 py-2.5 min-h-[44px] font-title text-[13px] font-semibold text-navy hover:text-gold transition-colors">
              <span>Bulk Orders</span><span class="material-symbols-outlined text-[16px]" aria-hidden="true">expand_more</span>
            </a>
          </div>
        </div>
      </nav>
    </header>

    <main class="flex-1 flex flex-col gap-8 pb-16">
      <!-- Breadcrumb & Hero Section -->
      <section class="bg-navy text-on-navy border-b border-gold/30">
        <div class="max-w-7xl mx-auto px-6 py-10 flex flex-col gap-5">
          <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-on-navy/75">
            <a href="index.php" class="hover:text-gold transition-colors">Home</a>
            <span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span>
            <span class="text-gold font-semibold" aria-current="page">FAQ</span>
          </nav>

          <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
            <div class="max-w-2xl flex flex-col gap-2">
              <span class="inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-widest text-gold">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">help</span>
                <span>Help &amp; Support Center</span>
              </span>
              <h1 class="font-headline text-3xl lg:text-4xl font-bold text-on-navy">Frequently Asked Questions</h1>
              <p class="text-[15px] text-on-navy/85 leading-relaxed">Find clear answers on sizing, orders, Razorpay payments, shipping, returns, Email OTP login, and bulk uniform enquiries.</p>
            </div>

            <!-- Live Search Box -->
            <div class="w-full lg:max-w-md flex flex-col gap-2">
              <label for="faq-search-input" class="sr-only text-navy bg-surface-card">Search FAQs</label>
              <div class="flex items-center bg-surface-card border border-outline-variant rounded-xl px-3.5 min-h-[48px] focus-within:ring-2 focus-within:ring-gold">
                <span class="material-symbols-outlined text-on-surface-variant text-[20px] mr-2" aria-hidden="true">search</span>
                <input id="faq-search-input" type="search" placeholder="Search questions (e.g. OTP, size, COD, return)..." class="w-full border-0 bg-transparent text-[15px] text-navy placeholder:text-on-surface-variant focus:ring-0 py-2">
                <button id="faq-clear-search" type="button" aria-label="Clear search" class="hidden inline-flex items-center justify-center w-9 h-9 rounded-full text-on-surface-variant hover:text-navy hover:bg-surface">
                  <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
                </button>
              </div>
              <p id="faq-search-count" class="text-xs text-gold-soft tabular-nums">Showing 16 questions across 10 categories</p>
            </div>
          </div>
        </div>
      </section>

      <!-- Main Content: Category Sidebar + Accordion -->
      <section class="max-w-7xl mx-auto w-full px-6 grid grid-cols-12 gap-8 items-start">
        <!-- Left Category Sidebar (10 Categories) -->
        <aside class="col-span-12 lg:col-span-4 xl:col-span-3 flex flex-col gap-4 lg:sticky lg:top-32">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm flex flex-col gap-3">
            <div class="flex items-center justify-between">
              <h2 class="font-headline text-sm font-bold text-navy uppercase tracking-wider">Categories</h2>
              <button id="faq-share-btn" type="button" class="inline-flex items-center gap-1 text-xs font-semibold text-navy hover:text-gold-dark min-h-[36px] px-2 rounded-lg hover:bg-surface transition-colors">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">share</span>
                <span>Share FAQ</span>
              </button>
            </div>
            <nav aria-label="FAQ Categories" class="flex flex-col gap-1" id="faq-category-list">
              <button type="button" data-category="all" class="faq-cat-btn w-full text-left px-3 py-2.5 min-h-[44px] rounded-lg bg-navy text-on-navy font-semibold text-sm flex items-center justify-between transition-colors">
                <span>All Categories</span>
                <span class="text-xs px-2 py-0.5 rounded-full bg-gold text-on-gold font-bold tabular-nums">16</span>
              </button>
              <button type="button" data-category="general" class="faq-cat-btn w-full text-left px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface text-navy font-medium text-sm flex items-center justify-between transition-colors">
                <span>1. General</span>
                <span class="text-xs text-on-surface-variant tabular-nums">2</span>
              </button>
              <button type="button" data-category="products" class="faq-cat-btn w-full text-left px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface text-navy font-medium text-sm flex items-center justify-between transition-colors">
                <span>2. Products &amp; Accessories</span>
                <span class="text-xs text-on-surface-variant tabular-nums">2</span>
              </button>
              <button type="button" data-category="sizes" class="faq-cat-btn w-full text-left px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface text-navy font-medium text-sm flex items-center justify-between transition-colors">
                <span>3. Sizes &amp; Measurements</span>
                <span class="text-xs text-on-surface-variant tabular-nums">2</span>
              </button>
              <button type="button" data-category="orders" class="faq-cat-btn w-full text-left px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface text-navy font-medium text-sm flex items-center justify-between transition-colors">
                <span>4. Orders</span>
                <span class="text-xs text-on-surface-variant tabular-nums">1</span>
              </button>
              <button type="button" data-category="payments" class="faq-cat-btn w-full text-left px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface text-navy font-medium text-sm flex items-center justify-between transition-colors">
                <span>5. Payments</span>
                <span class="text-xs text-on-surface-variant tabular-nums">2</span>
              </button>
              <button type="button" data-category="shipping" class="faq-cat-btn w-full text-left px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface text-navy font-medium text-sm flex items-center justify-between transition-colors">
                <span>6. Shipping &amp; Delivery</span>
                <span class="text-xs text-on-surface-variant tabular-nums">2</span>
              </button>
              <button type="button" data-category="returns" class="faq-cat-btn w-full text-left px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface text-navy font-medium text-sm flex items-center justify-between transition-colors">
                <span>7. Returns &amp; Refunds</span>
                <span class="text-xs text-on-surface-variant tabular-nums">2</span>
              </button>
              <button type="button" data-category="account" class="faq-cat-btn w-full text-left px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface text-navy font-medium text-sm flex items-center justify-between transition-colors">
                <span>8. Account &amp; Email OTP</span>
                <span class="text-xs text-on-surface-variant tabular-nums">1</span>
              </button>
              <button type="button" data-category="bulk" class="faq-cat-btn w-full text-left px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface text-navy font-medium text-sm flex items-center justify-between transition-colors">
                <span>9. Bulk Orders</span>
                <span class="text-xs text-on-surface-variant tabular-nums">1</span>
              </button>
              <button type="button" data-category="custom" class="faq-cat-btn w-full text-left px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface text-navy font-medium text-sm flex items-center justify-between transition-colors">
                <span>10. Custom Rank Accessories</span>
                <span class="text-xs text-on-surface-variant tabular-nums">1</span>
              </button>
            </nav>
          </div>

          <!-- Related Policy Links -->
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm flex flex-col gap-3">
            <h3 class="font-headline text-sm font-bold text-navy uppercase tracking-wider">Related Policies</h3>
            <ul class="flex flex-col gap-1.5 text-sm">
              <li><a href="shipping-policy.php" class="flex items-center justify-between px-3 py-2 min-h-[44px] rounded-lg hover:bg-surface text-navy font-medium"><span>Shipping &amp; Delivery Policy</span><span class="material-symbols-outlined text-[16px] text-on-surface-variant" aria-hidden="true">arrow_forward</span></a></li>
              <li><a href="return-policy.php" class="flex items-center justify-between px-3 py-2 min-h-[44px] rounded-lg hover:bg-surface text-navy font-medium"><span>Returns &amp; Refunds Policy</span><span class="material-symbols-outlined text-[16px] text-on-surface-variant" aria-hidden="true">arrow_forward</span></a></li>
              <li><a href="privacy-policy.php" class="flex items-center justify-between px-3 py-2 min-h-[44px] rounded-lg hover:bg-surface text-navy font-medium"><span>Privacy Policy</span><span class="material-symbols-outlined text-[16px] text-on-surface-variant" aria-hidden="true">arrow_forward</span></a></li>
              <li><a href="terms.php" class="flex items-center justify-between px-3 py-2 min-h-[44px] rounded-lg hover:bg-surface text-navy font-medium"><span>Terms &amp; Conditions</span><span class="material-symbols-outlined text-[16px] text-on-surface-variant" aria-hidden="true">arrow_forward</span></a></li>
            </ul>
          </div>
        </aside>

        <!-- Right Accordion + Actions -->
        <div class="col-span-12 lg:col-span-8 xl:col-span-9 flex flex-col gap-6">
          <div class="flex flex-wrap items-center justify-between gap-3 bg-surface-card border border-outline-variant rounded-xl px-4 py-3 shadow-sm">
            <p class="text-sm font-medium text-on-surface-variant">Click any question to expand the full answer.</p>
            <div class="flex items-center gap-2">
              <button id="faq-expand-all" type="button" class="px-3.5 py-2 min-h-[44px] rounded-lg border border-navy text-navy hover:bg-surface text-xs font-semibold transition-colors">Expand All</button>
              <button id="faq-collapse-all" type="button" class="px-3.5 py-2 min-h-[44px] rounded-lg border border-outline-variant text-on-surface-variant hover:bg-surface text-xs font-semibold transition-colors">Collapse All</button>
            </div>
          </div>

          <!-- No Results State -->
          <div id="faq-no-results" class="hidden bg-surface-card border border-outline-variant rounded-xl p-8 text-center flex flex-col items-center gap-3 shadow-sm">
            <span class="material-symbols-outlined text-[40px] text-gold" aria-hidden="true">search_off</span>
            <h3 class="font-headline text-lg font-bold text-navy">No matching questions found</h3>
            <p class="text-[15px] text-on-surface-variant max-w-md">Try another keyword like &#34;OTP&#34;, &#34;sizing&#34;, &#34;PIN code&#34;, or &#34;return&#34;, or contact our support team directly.</p>
            <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
              <button id="faq-reset-btn" type="button" class="px-5 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold font-bold text-sm hover:opacity-95">Clear Search &amp; Filters</button>
              <a href="contact.php" class="px-5 py-2.5 min-h-[44px] rounded-lg border border-navy text-navy font-semibold text-sm hover:bg-surface">Contact Support</a>
            </div>
          </div>

          <!-- Accordion List (16 Questions) -->
          <div id="faq-accordion" class="flex flex-col gap-3">
            <!-- Q1 -->
            <article class="faq-item bg-surface-card border border-outline-variant rounded-xl shadow-sm overflow-hidden" data-category="general">
              <button type="button" aria-expanded="true" class="faq-trigger w-full px-5 py-4 min-h-[56px] flex items-center justify-between gap-4 text-left hover:bg-surface/60 transition-colors">
                <div class="flex flex-col gap-1">
                  <span class="text-[11px] font-bold uppercase tracking-wider text-gold-dark">General</span>
                  <h3 class="font-headline text-base font-semibold text-navy">1. Who is RR Enterprises and what products do you supply?</h3>
                </div>
                <span class="faq-icon material-symbols-outlined text-navy text-[22px] shrink-0 transition-transform" aria-hidden="true">expand_less</span>
              </button>
              <div class="faq-panel px-5 pb-5 pt-1 border-t border-outline-variant/60 flex flex-col gap-3">
                <p class="text-[15px] text-on-surface-variant leading-relaxed">RR Enterprises is an independent supplier of uniform accessories, rank insignia, caps, berets, belts, parade footwear, and ceremonial essentials for Indian Navy, Indian Army, Merchant Navy, and academy personnel. We operate as an independent commercial vendor and are not an official government or defence body.</p>
                <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-outline-variant/60 text-xs">
                  <div class="flex items-center gap-2">
                    <span class="text-on-surface-variant font-medium">Was this helpful?</span>
                    <button type="button" class="helpful-btn px-3 py-1.5 min-h-[36px] rounded-lg border border-outline-variant hover:border-navy text-navy font-semibold">Yes</button>
                    <button type="button" class="helpful-btn px-3 py-1.5 min-h-[36px] rounded-lg border border-outline-variant hover:border-navy text-navy font-semibold">No</button>
                  </div>
                  <a href="about.php" class="text-navy font-semibold hover:text-gold-dark">Read About Us →</a>
                </div>
              </div>
            </article>

            <!-- Q2 -->
            <article class="faq-item bg-surface-card border border-outline-variant rounded-xl shadow-sm overflow-hidden" data-category="general">
              <button type="button" aria-expanded="false" class="faq-trigger w-full px-5 py-4 min-h-[56px] flex items-center justify-between gap-4 text-left hover:bg-surface/60 transition-colors">
                <div class="flex flex-col gap-1">
                  <span class="text-[11px] font-bold uppercase tracking-wider text-gold-dark">General</span>
                  <h3 class="font-headline text-base font-semibold text-navy">2. What are your customer support hours?</h3>
                </div>
                <span class="faq-icon material-symbols-outlined text-navy text-[22px] shrink-0 transition-transform" aria-hidden="true">expand_more</span>
              </button>
              <div class="faq-panel hidden px-5 pb-5 pt-1 border-t border-outline-variant/60 flex flex-col gap-3">
                <p class="text-[15px] text-on-surface-variant leading-relaxed">Our support desk is available Monday to Saturday, 9:00 AM to 7:00 PM IST (Demo data) via phone, email, and WhatsApp. Messages sent outside support hours are answered on the next working day.</p>
                <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-outline-variant/60 text-xs">
                  <div class="flex items-center gap-2"><span class="text-on-surface-variant font-medium">Was this helpful?</span><button type="button" class="helpful-btn px-3 py-1.5 min-h-[36px] rounded-lg border border-outline-variant hover:border-navy text-navy font-semibold">Yes</button><button type="button" class="helpful-btn px-3 py-1.5 min-h-[36px] rounded-lg border border-outline-variant hover:border-navy text-navy font-semibold">No</button></div>
                  <a href="contact.php" class="text-navy font-semibold hover:text-gold-dark">Contact Support →</a>
                </div>
              </div>
            </article>

            <!-- Q3 -->
            <article class="faq-item bg-surface-card border border-outline-variant rounded-xl shadow-sm overflow-hidden" data-category="products">
              <button type="button" aria-expanded="false" class="faq-trigger w-full px-5 py-4 min-h-[56px] flex items-center justify-between gap-4 text-left hover:bg-surface/60 transition-colors">
                <div class="flex flex-col gap-1">
                  <span class="text-[11px] font-bold uppercase tracking-wider text-gold-dark">Products &amp; Accessories</span>
                  <h3 class="font-headline text-base font-semibold text-navy">3. Are your rank badges, epaulettes, and caps made to standard uniform specifications?</h3>
                </div>
                <span class="faq-icon material-symbols-outlined text-navy text-[22px] shrink-0 transition-transform" aria-hidden="true">expand_more</span>
              </button>
              <div class="faq-panel hidden px-5 pb-5 pt-1 border-t border-outline-variant/60 flex flex-col gap-3">
                <p class="text-[15px] text-on-surface-variant leading-relaxed">Yes, each product listing specifies material, dimensions, colour, and rank/unit compatibility so you can match your uniform dress regulations. Please review the product specifications and photos carefully before placing an order.</p>
                <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-outline-variant/60 text-xs">
                  <div class="flex items-center gap-2"><span class="text-on-surface-variant font-medium">Was this helpful?</span><button type="button" class="helpful-btn px-3 py-1.5 min-h-[36px] rounded-lg border border-outline-variant hover:border-navy text-navy font-semibold">Yes</button><button type="button" class="helpful-btn px-3 py-1.5 min-h-[36px] rounded-lg border border-outline-variant hover:border-navy text-navy font-semibold">No</button></div>
                  <a href="shop.php" class="text-navy font-semibold hover:text-gold-dark">Browse Products →</a>
                </div>
              </div>
            </article>

            <!-- Q4 -->
            <article class="faq-item bg-surface-card border border-outline-variant rounded-xl shadow-sm overflow-hidden" data-category="products">
              <button type="button" aria-expanded="false" class="faq-trigger w-full px-5 py-4 min-h-[56px] flex items-center justify-between gap-4 text-left hover:bg-surface/60 transition-colors">
                <div class="flex flex-col gap-1">
                  <span class="text-[11px] font-bold uppercase tracking-wider text-gold-dark">Products &amp; Accessories</span>
                  <h3 class="font-headline text-base font-semibold text-navy">4. What if an item I need is currently out of stock?</h3>
                </div>
                <span class="faq-icon material-symbols-outlined text-navy text-[22px] shrink-0 transition-transform" aria-hidden="true">expand_more</span>
              </button>
              <div class="faq-panel hidden px-5 pb-5 pt-1 border-t border-outline-variant/60 flex flex-col gap-3">
                <p class="text-[15px] text-on-surface-variant leading-relaxed">You can click &#34;Notify Me&#34; on any out-of-stock product or variant page and enter your email address. As soon as inventory is restocked, our system sends you an automatic restock alert.</p>
                <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-outline-variant/60 text-xs">
                  <div class="flex items-center gap-2"><span class="text-on-surface-variant font-medium">Was this helpful?</span><button type="button" class="helpful-btn px-3 py-1.5 min-h-[36px] rounded-lg border border-outline-variant hover:border-navy text-navy font-semibold">Yes</button><button type="button" class="helpful-btn px-3 py-1.5 min-h-[36px] rounded-lg border border-outline-variant hover:border-navy text-navy font-semibold">No</button></div>
                </div>
              </div>
            </article>

            <!-- Q5 -->
            <article class="faq-item bg-surface-card border border-outline-variant rounded-xl shadow-sm overflow-hidden" data-category="sizes">
              <button type="button" aria-expanded="false" class="faq-trigger w-full px-5 py-4 min-h-[56px] flex items-center justify-between gap-4 text-left hover:bg-surface/60 transition-colors">
                <div class="flex flex-col gap-1">
                  <span class="text-[11px] font-bold uppercase tracking-wider text-gold-dark">Sizes &amp; Measurements</span>
                  <h3 class="font-headline text-base font-semibold text-navy">5. How do I measure my head size for peak caps and berets?</h3>
                </div>
                <span class="faq-icon material-symbols-outlined text-navy text-[22px] shrink-0 transition-transform" aria-hidden="true">expand_more</span>
              </button>
              <div class="faq-panel hidden px-5 pb-5 pt-1 border-t border-outline-variant/60 flex flex-col gap-3">
                <p class="text-[15px] text-on-surface-variant leading-relaxed">Wrap a flexible measuring tape around your head about 1 cm above your eyebrows and ears where the cap naturally sits. Match the measurement in centimetres (e.g. 55 cm to 60 cm) against the size chart on the product page.</p>
                <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-outline-variant/60 text-xs">
                  <div class="flex items-center gap-2"><span class="text-on-surface-variant font-medium">Was this helpful?</span><button type="button" class="helpful-btn px-3 py-1.5 min-h-[36px] rounded-lg border border-outline-variant hover:border-navy text-navy font-semibold">Yes</button><button type="button" class="helpful-btn px-3 py-1.5 min-h-[36px] rounded-lg border border-outline-variant hover:border-navy text-navy font-semibold">No</button></div>
                </div>
              </div>
            </article>

            <!-- Q6 -->
            <article class="faq-item bg-surface-card border border-outline-variant rounded-xl shadow-sm overflow-hidden" data-category="sizes">
              <button type="button" aria-expanded="false" class="faq-trigger w-full px-5 py-4 min-h-[56px] flex items-center justify-between gap-4 text-left hover:bg-surface/60 transition-colors">
                <div class="flex flex-col gap-1">
                  <span class="text-[11px] font-bold uppercase tracking-wider text-gold-dark">Sizes &amp; Measurements</span>
                  <h3 class="font-headline text-base font-semibold text-navy">6. How do I choose the right size for uniform shoes and belts?</h3>
                </div>
                <span class="faq-icon material-symbols-outlined text-navy text-[22px] shrink-0 transition-transform" aria-hidden="true">expand_more</span>
              </button>
              <div class="faq-panel hidden px-5 pb-5 pt-1 border-t border-outline-variant/60 flex flex-col gap-3">
                <p class="text-[15px] text-on-surface-variant leading-relaxed">Every footwear and belt page includes a dedicated Size Chart with UK/India shoe sizes, foot length in cm, and waist measurements in inches. If you are between sizes for parade boots, we recommend choosing the next size up for thick uniform socks.</p>
                <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-outline-variant/60 text-xs">
                  <div class="flex items-center gap-2"><span class="text-on-surface-variant font-medium">Was this helpful?</span><button type="button" class="helpful-btn px-3 py-1.5 min-h-[36px] rounded-lg border border-outline-variant hover:border-navy text-navy font-semibold">Yes</button><button type="button" class="helpful-btn px-3 py-1.5 min-h-[36px] rounded-lg border border-outline-variant hover:border-navy text-navy font-semibold">No</button></div>
                </div>
              </div>
            </article>

            <!-- Q7 -->
            <article class="faq-item bg-surface-card border border-outline-variant rounded-xl shadow-sm overflow-hidden" data-category="orders">
              <button type="button" aria-expanded="false" class="faq-trigger w-full px-5 py-4 min-h-[56px] flex items-center justify-between gap-4 text-left hover:bg-surface/60 transition-colors">
                <div class="flex flex-col gap-1">
                  <span class="text-[11px] font-bold uppercase tracking-wider text-gold-dark">Orders</span>
                  <h3 class="font-headline text-base font-semibold text-navy">7. How can I track my order after placing it?</h3>
                </div>
                <span class="faq-icon material-symbols-outlined text-navy text-[22px] shrink-0 transition-transform" aria-hidden="true">expand_more</span>
              </button>
              <div class="faq-panel hidden px-5 pb-5 pt-1 border-t border-outline-variant/60 flex flex-col gap-3">
                <p class="text-[15px] text-on-surface-variant leading-relaxed">Sign in with Email OTP to view live order stages in My Orders, or use the Track Order page with your Order ID and registered email address. You also receive email updates at each milestone from confirmation to delivery.</p>
                <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-outline-variant/60 text-xs">
                  <div class="flex items-center gap-2"><span class="text-on-surface-variant font-medium">Was this helpful?</span><button type="button" class="helpful-btn px-3 py-1.5 min-h-[36px] rounded-lg border border-outline-variant hover:border-navy text-navy font-semibold">Yes</button><button type="button" class="helpful-btn px-3 py-1.5 min-h-[36px] rounded-lg border border-outline-variant hover:border-navy text-navy font-semibold">No</button></div>
                  <a href="orders.php" class="text-navy font-semibold hover:text-gold-dark">Track Order →</a>
                </div>
              </div>
            </article>

            <!-- Q8 -->
            <article class="faq-item bg-surface-card border border-outline-variant rounded-xl shadow-sm overflow-hidden" data-category="payments">
              <button type="button" aria-expanded="false" class="faq-trigger w-full px-5 py-4 min-h-[56px] flex items-center justify-between gap-4 text-left hover:bg-surface/60 transition-colors">
                <div class="flex flex-col gap-1">
                  <span class="text-[11px] font-bold uppercase tracking-wider text-gold-dark">Payments</span>
                  <h3 class="font-headline text-base font-semibold text-navy">8. Which payment methods are accepted, and is Cash on Delivery (COD) available?</h3>
                </div>
                <span class="faq-icon material-symbols-outlined text-navy text-[22px] shrink-0 transition-transform" aria-hidden="true">expand_more</span>
              </button>
              <div class="faq-panel hidden px-5 pb-5 pt-1 border-t border-outline-variant/60 flex flex-col gap-3">
                <p class="text-[15px] text-on-surface-variant leading-relaxed">We accept UPI, Visa, Mastercard, RuPay, Netbanking, and major wallets via Razorpay, as well as Cash on Delivery (COD) on serviceable PIN codes. Any applicable COD handling fee configured in store settings is clearly shown at checkout before you confirm.</p>
                <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-outline-variant/60 text-xs">
                  <div class="flex items-center gap-2"><span class="text-on-surface-variant font-medium">Was this helpful?</span><button type="button" class="helpful-btn px-3 py-1.5 min-h-[36px] rounded-lg border border-outline-variant hover:border-navy text-navy font-semibold">Yes</button><button type="button" class="helpful-btn px-3 py-1.5 min-h-[36px] rounded-lg border border-outline-variant hover:border-navy text-navy font-semibold">No</button></div>
                </div>
              </div>
            </article>

            <!-- Q9 -->
            <article class="faq-item bg-surface-card border border-outline-variant rounded-xl shadow-sm overflow-hidden" data-category="payments">
              <button type="button" aria-expanded="false" class="faq-trigger w-full px-5 py-4 min-h-[56px] flex items-center justify-between gap-4 text-left hover:bg-surface/60 transition-colors">
                <div class="flex flex-col gap-1">
                  <span class="text-[11px] font-bold uppercase tracking-wider text-gold-dark">Payments</span>
                  <h3 class="font-headline text-base font-semibold text-navy">9. Is my card or UPI information stored on your website?</h3>
                </div>
                <span class="faq-icon material-symbols-outlined text-navy text-[22px] shrink-0 transition-transform" aria-hidden="true">expand_more</span>
              </button>
              <div class="faq-panel hidden px-5 pb-5 pt-1 border-t border-outline-variant/60 flex flex-col gap-3">
                <p class="text-[15px] text-on-surface-variant leading-relaxed">No. All online payments are processed securely through Razorpay. RR Enterprises never collects, views, or stores your card number, CVV, or UPI PIN.</p>
                <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-outline-variant/60 text-xs">
                  <div class="flex items-center gap-2"><span class="text-on-surface-variant font-medium">Was this helpful?</span><button type="button" class="helpful-btn px-3 py-1.5 min-h-[36px] rounded-lg border border-outline-variant hover:border-navy text-navy font-semibold">Yes</button><button type="button" class="helpful-btn px-3 py-1.5 min-h-[36px] rounded-lg border border-outline-variant hover:border-navy text-navy font-semibold">No</button></div>
                  <a href="privacy-policy.php" class="text-navy font-semibold hover:text-gold-dark">Privacy Policy →</a>
                </div>
              </div>
            </article>

            <!-- Q10 -->
            <article class="faq-item bg-surface-card border border-outline-variant rounded-xl shadow-sm overflow-hidden" data-category="shipping">
              <button type="button" aria-expanded="false" class="faq-trigger w-full px-5 py-4 min-h-[56px] flex items-center justify-between gap-4 text-left hover:bg-surface/60 transition-colors">
                <div class="flex flex-col gap-1">
                  <span class="text-[11px] font-bold uppercase tracking-wider text-gold-dark">Shipping &amp; Delivery</span>
                  <h3 class="font-headline text-base font-semibold text-navy">10. How do I check if my PIN code is serviceable and when I qualify for free shipping?</h3>
                </div>
                <span class="faq-icon material-symbols-outlined text-navy text-[22px] shrink-0 transition-transform" aria-hidden="true">expand_more</span>
              </button>
              <div class="faq-panel hidden px-5 pb-5 pt-1 border-t border-outline-variant/60 flex flex-col gap-3">
                <p class="text-[15px] text-on-surface-variant leading-relaxed">Use the PIN Code Checker on our Shipping &amp; Delivery page or on any product page to see estimated delivery ranges, shipping charges, and COD availability. Orders meeting the active free shipping threshold (currently ₹999 — Demo data, governed by admin settings) qualify for free standard delivery.</p>
                <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-outline-variant/60 text-xs">
                  <div class="flex items-center gap-2"><span class="text-on-surface-variant font-medium">Was this helpful?</span><button type="button" class="helpful-btn px-3 py-1.5 min-h-[36px] rounded-lg border border-outline-variant hover:border-navy text-navy font-semibold">Yes</button><button type="button" class="helpful-btn px-3 py-1.5 min-h-[36px] rounded-lg border border-outline-variant hover:border-navy text-navy font-semibold">No</button></div>
                  <a href="shipping-policy.php" class="text-navy font-semibold hover:text-gold-dark">Check PIN Code →</a>
                </div>
              </div>
            </article>

            <!-- Q11 -->
            <article class="faq-item bg-surface-card border border-outline-variant rounded-xl shadow-sm overflow-hidden" data-category="shipping">
              <button type="button" aria-expanded="false" class="faq-trigger w-full px-5 py-4 min-h-[56px] flex items-center justify-between gap-4 text-left hover:bg-surface/60 transition-colors">
                <div class="flex flex-col gap-1">
                  <span class="text-[11px] font-bold uppercase tracking-wider text-gold-dark">Shipping &amp; Delivery</span>
                  <h3 class="font-headline text-base font-semibold text-navy">11. Do you ship to cantonment areas, naval bases, and academy hostels?</h3>
                </div>
                <span class="faq-icon material-symbols-outlined text-navy text-[22px] shrink-0 transition-transform" aria-hidden="true">expand_more</span>
              </button>
              <div class="faq-panel hidden px-5 pb-5 pt-1 border-t border-outline-variant/60 flex flex-col gap-3">
                <p class="text-[15px] text-on-surface-variant leading-relaxed">Yes, we ship across India where our delivery partners or staff service the PIN code. For restricted camp or base gates, please provide an accessible gate contact number or local reception point for smooth handover.</p>
                <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-outline-variant/60 text-xs">
                  <div class="flex items-center gap-2"><span class="text-on-surface-variant font-medium">Was this helpful?</span><button type="button" class="helpful-btn px-3 py-1.5 min-h-[36px] rounded-lg border border-outline-variant hover:border-navy text-navy font-semibold">Yes</button><button type="button" class="helpful-btn px-3 py-1.5 min-h-[36px] rounded-lg border border-outline-variant hover:border-navy text-navy font-semibold">No</button></div>
                </div>
              </div>
            </article>

            <!-- Q12 -->
            <article class="faq-item bg-surface-card border border-outline-variant rounded-xl shadow-sm overflow-hidden" data-category="returns">
              <button type="button" aria-expanded="false" class="faq-trigger w-full px-5 py-4 min-h-[56px] flex items-center justify-between gap-4 text-left hover:bg-surface/60 transition-colors">
                <div class="flex flex-col gap-1">
                  <span class="text-[11px] font-bold uppercase tracking-wider text-gold-dark">Returns &amp; Refunds</span>
                  <h3 class="font-headline text-base font-semibold text-navy">12. Which items are eligible for return or exchange, and what is the return window?</h3>
                </div>
                <span class="faq-icon material-symbols-outlined text-navy text-[22px] shrink-0 transition-transform" aria-hidden="true">expand_more</span>
              </button>
              <div class="faq-panel hidden px-5 pb-5 pt-1 border-t border-outline-variant/60 flex flex-col gap-3">
                <p class="text-[15px] text-on-surface-variant leading-relaxed">Unused items in original packaging with tags intact are eligible for return or size exchange within the active return window configured in store settings (Demo data: 7 days from delivery) if damaged, defective, incorrect, or eligible for size exchange. Custom rank accessories and personalised items are non-returnable unless damaged or defective on arrival.</p>
                <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-outline-variant/60 text-xs">
                  <div class="flex items-center gap-2"><span class="text-on-surface-variant font-medium">Was this helpful?</span><button type="button" class="helpful-btn px-3 py-1.5 min-h-[36px] rounded-lg border border-outline-variant hover:border-navy text-navy font-semibold">Yes</button><button type="button" class="helpful-btn px-3 py-1.5 min-h-[36px] rounded-lg border border-outline-variant hover:border-navy text-navy font-semibold">No</button></div>
                  <a href="return-policy.php" class="text-navy font-semibold hover:text-gold-dark">Request a Return →</a>
                </div>
              </div>
            </article>

            <!-- Q13 -->
            <article class="faq-item bg-surface-card border border-outline-variant rounded-xl shadow-sm overflow-hidden" data-category="returns">
              <button type="button" aria-expanded="false" class="faq-trigger w-full px-5 py-4 min-h-[56px] flex items-center justify-between gap-4 text-left hover:bg-surface/60 transition-colors">
                <div class="flex flex-col gap-1">
                  <span class="text-[11px] font-bold uppercase tracking-wider text-gold-dark">Returns &amp; Refunds</span>
                  <h3 class="font-headline text-base font-semibold text-navy">13. How are refunds processed for online payments and COD orders?</h3>
                </div>
                <span class="faq-icon material-symbols-outlined text-navy text-[22px] shrink-0 transition-transform" aria-hidden="true">expand_more</span>
              </button>
              <div class="faq-panel hidden px-5 pb-5 pt-1 border-t border-outline-variant/60 flex flex-col gap-3">
                <p class="text-[15px] text-on-surface-variant leading-relaxed">Once your returned item passes inspection, online payments are refunded to the original payment method. For COD orders, refunds are issued via bank transfer or UPI after verifying your payout details. We never ask for your card PIN, CVV, UPI PIN, or OTP in a return form.</p>
                <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-outline-variant/60 text-xs">
                  <div class="flex items-center gap-2"><span class="text-on-surface-variant font-medium">Was this helpful?</span><button type="button" class="helpful-btn px-3 py-1.5 min-h-[36px] rounded-lg border border-outline-variant hover:border-navy text-navy font-semibold">Yes</button><button type="button" class="helpful-btn px-3 py-1.5 min-h-[36px] rounded-lg border border-outline-variant hover:border-navy text-navy font-semibold">No</button></div>
                </div>
              </div>
            </article>

            <!-- Q14 -->
            <article class="faq-item bg-surface-card border border-outline-variant rounded-xl shadow-sm overflow-hidden" data-category="account">
              <button type="button" aria-expanded="false" class="faq-trigger w-full px-5 py-4 min-h-[56px] flex items-center justify-between gap-4 text-left hover:bg-surface/60 transition-colors">
                <div class="flex flex-col gap-1">
                  <span class="text-[11px] font-bold uppercase tracking-wider text-gold-dark">Account &amp; Email OTP</span>
                  <h3 class="font-headline text-base font-semibold text-navy">14. How does Email OTP login work, and what happens if I enter the wrong code?</h3>
                </div>
                <span class="faq-icon material-symbols-outlined text-navy text-[22px] shrink-0 transition-transform" aria-hidden="true">expand_more</span>
              </button>
              <div class="faq-panel hidden px-5 pb-5 pt-1 border-t border-outline-variant/60 flex flex-col gap-3">
                <p class="text-[15px] text-on-surface-variant leading-relaxed">We use a passwordless 6-digit Email OTP valid for 10 minutes to keep your account secure. You have up to 3 verification attempts per OTP; after 3 failed attempts, login is temporarily locked for 15 minutes to protect your account.</p>
                <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-outline-variant/60 text-xs">
                  <div class="flex items-center gap-2"><span class="text-on-surface-variant font-medium">Was this helpful?</span><button type="button" class="helpful-btn px-3 py-1.5 min-h-[36px] rounded-lg border border-outline-variant hover:border-navy text-navy font-semibold">Yes</button><button type="button" class="helpful-btn px-3 py-1.5 min-h-[36px] rounded-lg border border-outline-variant hover:border-navy text-navy font-semibold">No</button></div>
                  <a href="account.php" class="text-navy font-semibold hover:text-gold-dark">Go to Account →</a>
                </div>
              </div>
            </article>

            <!-- Q15 -->
            <article class="faq-item bg-surface-card border border-outline-variant rounded-xl shadow-sm overflow-hidden" data-category="bulk">
              <button type="button" aria-expanded="false" class="faq-trigger w-full px-5 py-4 min-h-[56px] flex items-center justify-between gap-4 text-left hover:bg-surface/60 transition-colors">
                <div class="flex flex-col gap-1">
                  <span class="text-[11px] font-bold uppercase tracking-wider text-gold-dark">Bulk Orders</span>
                  <h3 class="font-headline text-base font-semibold text-navy">15. How can academies, units, or shipping companies request a bulk quote with GST invoice?</h3>
                </div>
                <span class="faq-icon material-symbols-outlined text-navy text-[22px] shrink-0 transition-transform" aria-hidden="true">expand_more</span>
              </button>
              <div class="faq-panel hidden px-5 pb-5 pt-1 border-t border-outline-variant/60 flex flex-col gap-3">
                <p class="text-[15px] text-on-surface-variant leading-relaxed">Submit your item list, quantities, and GSTIN details through our Bulk Enquiry form or contact our WhatsApp Bulk Desk. Our team prepares a formal quotation with tiered pricing and dispatch timelines.</p>
                <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-outline-variant/60 text-xs">
                  <div class="flex items-center gap-2"><span class="text-on-surface-variant font-medium">Was this helpful?</span><button type="button" class="helpful-btn px-3 py-1.5 min-h-[36px] rounded-lg border border-outline-variant hover:border-navy text-navy font-semibold">Yes</button><button type="button" class="helpful-btn px-3 py-1.5 min-h-[36px] rounded-lg border border-outline-variant hover:border-navy text-navy font-semibold">No</button></div>
                  <a href="contact.php?type=bulk-order" class="text-navy font-semibold hover:text-gold-dark">Submit Bulk Enquiry →</a>
                </div>
              </div>
            </article>

            <!-- Q16 -->
            <article class="faq-item bg-surface-card border border-outline-variant rounded-xl shadow-sm overflow-hidden" data-category="custom">
              <button type="button" aria-expanded="false" class="faq-trigger w-full px-5 py-4 min-h-[56px] flex items-center justify-between gap-4 text-left hover:bg-surface/60 transition-colors">
                <div class="flex flex-col gap-1">
                  <span class="text-[11px] font-bold uppercase tracking-wider text-gold-dark">Custom Rank Accessories</span>
                  <h3 class="font-headline text-base font-semibold text-navy">16. Do custom rank epaulettes or nameplates require extra processing time?</h3>
                </div>
                <span class="faq-icon material-symbols-outlined text-navy text-[22px] shrink-0 transition-transform" aria-hidden="true">expand_more</span>
              </button>
              <div class="faq-panel hidden px-5 pb-5 pt-1 border-t border-outline-variant/60 flex flex-col gap-3">
                <p class="text-[15px] text-on-surface-variant leading-relaxed">Yes. Custom-embroidered epaulettes, unit crests, and engraved nameplates require additional crafting time before dispatch. The estimated processing window is shown on the product page before checkout.</p>
                <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-outline-variant/60 text-xs">
                  <div class="flex items-center gap-2"><span class="text-on-surface-variant font-medium">Was this helpful?</span><button type="button" class="helpful-btn px-3 py-1.5 min-h-[36px] rounded-lg border border-outline-variant hover:border-navy text-navy font-semibold">Yes</button><button type="button" class="helpful-btn px-3 py-1.5 min-h-[36px] rounded-lg border border-outline-variant hover:border-navy text-navy font-semibold">No</button></div>
                </div>
              </div>
            </article>
          </div>

          <!-- Need More Help Action Strip -->
          <div class="bg-navy text-on-navy rounded-xl p-6 flex flex-wrap items-center justify-between gap-4 shadow-sm border border-gold/30">
            <div class="flex flex-col gap-1 max-w-lg">
              <h2 class="font-headline text-lg font-bold text-on-navy">Still need help with an order or sizing?</h2>
              <p class="text-sm text-on-navy/80">Reach our support team directly or check your live order status.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
              <a href="contact.php" class="px-4 py-2.5 min-h-[44px] inline-flex items-center gap-2 rounded-lg bg-gold text-on-gold font-bold text-sm hover:opacity-95 transition-opacity">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">support_agent</span>
                <span>Contact Support</span>
              </a>
              <a href="https://wa.me/919999999999" target="_blank" rel="noopener noreferrer" class="px-4 py-2.5 min-h-[44px] inline-flex items-center gap-2 rounded-lg bg-whatsapp text-on-whatsapp font-semibold text-sm hover:opacity-95 transition-opacity">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chat</span>
                <span>WhatsApp</span>
              </a>
              <a href="orders.php" class="px-4 py-2.5 min-h-[44px] inline-flex items-center gap-2 rounded-lg border border-gold text-gold font-semibold text-sm hover:bg-navy-light transition-colors">
                <span>Track Order</span>
              </a>
              <a href="contact.php?type=bulk-order" class="px-4 py-2.5 min-h-[44px] inline-flex items-center gap-2 rounded-lg border border-on-navy/30 text-on-navy font-semibold text-sm hover:bg-navy-light transition-colors">
                <span>Bulk Enquiry</span>
              </a>
            </div>
          </div>

          <p class="text-xs text-on-surface-variant text-center">Note: Store FAQ content is editable from the RR Enterprises admin panel and should be verified by the business before going live.</p>
        </div>
      </section>
    </main>

    <!-- Dark Navy Footer -->
    <footer class="bg-navy text-on-navy border-t border-gold/30">
      <div class="max-w-7xl mx-auto px-6 py-12 grid grid-cols-12 gap-8">
        <div class="col-span-4 flex flex-col gap-4">
          <a href="index.php" class="inline-flex items-center w-fit">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrDdLPcag8QuyqWnftJVtWoBiVEMlV93khwNyHzAu1CFpErEAO_pYpbxfqgFLotY7dxqEl291l_dvOW-AuXIOEoUllTKuW0nNGjmCe3YlWyg94NzinbF14afJIEraE1BTex-aA1m8NZFtUYcxFRsOHnroeprXesL2PG6P3ylpT1laXzhbHj1T6KXeN5N6SdXaVhmPQTpDeOruls32JXz_qfp53-7uktAYkeu0vuFaBTwf6o9j1h-LijFIVSHBw" alt="RR Enterprises" class="h-12 w-auto object-contain rounded">
          </a>
          <p class="text-xs text-on-navy/80 leading-relaxed max-w-xs">Independent supplier of Indian Navy, Indian Army, and Merchant Navy uniform accessories, rank insignia, and parade footwear.</p>
          <div class="text-xs text-on-navy/85 flex flex-col gap-1.5">
            <p><span class="font-semibold text-gold">GSTIN:</span> Placeholder — Configurable in Admin (Demo data)</p>
            <p><span class="font-semibold text-gold">Address:</span> 142 Defence Enclave, Sadar Bazaar, Delhi Cantt — 110010 (Demo data)</p>
            <p><span class="font-semibold text-gold">Phone:</span> <a href="tel:+919999999999" class="hover:text-gold transition-colors">+91 99999 99999</a></p>
            <p><span class="font-semibold text-gold">Email:</span> <a href="mailto:support@rrenterprises.in" class="hover:text-gold transition-colors">support@rrenterprises.in</a></p>
          </div>
        </div>
        <div class="col-span-2 flex flex-col gap-3">
          <h3 class="font-headline text-sm font-bold text-gold uppercase tracking-wider">About</h3>
          <ul class="flex flex-col gap-2 text-xs text-on-navy/80">
            <li><a href="about.php" class="hover:text-gold transition-colors">About Us</a></li>
            <li><a href="contact.php" class="hover:text-gold transition-colors">Contact Us</a></li>
            <li><a href="faq.php" class="hover:text-gold transition-colors">FAQ</a></li>
            <li><a href="contact.php?type=bulk-order" class="hover:text-gold transition-colors">Bulk &amp; Academy Orders</a></li>
          </ul>
        </div>
        <div class="col-span-2 flex flex-col gap-3">
          <h3 class="font-headline text-sm font-bold text-gold uppercase tracking-wider">Quick Links</h3>
          <ul class="flex flex-col gap-2 text-xs text-on-navy/80">
            <li><a href="shop.php?category=indian-navy" class="hover:text-gold transition-colors">Indian Navy Gear</a></li>
            <li><a href="shop.php?category=indian-army" class="hover:text-gold transition-colors">Indian Army Gear</a></li>
            <li><a href="shop.php?category=merchant-navy" class="hover:text-gold transition-colors">Merchant Navy Gear</a></li>
            <li><a href="shop.php?category=footwear" class="hover:text-gold transition-colors">Parade Footwear</a></li>
          </ul>
        </div>
        <div class="col-span-2 flex flex-col gap-3">
          <h3 class="font-headline text-sm font-bold text-gold uppercase tracking-wider">Policies</h3>
          <ul class="flex flex-col gap-2 text-xs text-on-navy/80">
            <li><a href="privacy-policy.php" class="hover:text-gold transition-colors">Privacy Policy</a></li>
            <li><a href="terms.php" class="hover:text-gold transition-colors">Terms &amp; Conditions</a></li>
            <li><a href="shipping-policy.php" class="hover:text-gold transition-colors">Shipping Policy</a></li>
            <li><a href="return-policy.php" class="hover:text-gold transition-colors">Return and Refund</a></li>
          </ul>
        </div>
        <div class="col-span-2 flex flex-col gap-3">
          <h3 class="font-headline text-sm font-bold text-gold uppercase tracking-wider">Follow Us</h3>
          <div class="flex flex-wrap items-center gap-2">
            <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="w-11 h-11 rounded-lg bg-navy-light hover:bg-gold text-gold hover:text-on-gold flex items-center justify-center transition-colors"><svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M7.75 2h8.5A5.75 5.75 0 0 1 22 7.75v8.5A5.75 5.75 0 0 1 16.25 22h-8.5A5.75 5.75 0 0 1 2 16.25v-8.5A5.75 5.75 0 0 1 7.75 2Zm0 2A3.75 3.75 0 0 0 4 7.75v8.5A3.75 3.75 0 0 0 7.75 20h8.5A3.75 3.75 0 0 0 20 16.25v-8.5A3.75 3.75 0 0 0 16.25 4h-8.5Zm8.75 1.5a1 1 0 1 1 0 2 1 1 0 0 1 0-2ZM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10Zm0 2a3 3 0 1 0 0 6 3 3 0 0 0 0-6Z"></path></svg></a>
            <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="w-11 h-11 rounded-lg bg-navy-light hover:bg-gold text-gold hover:text-on-gold flex items-center justify-center transition-colors"><svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M13.5 9H16V6h-2.5C11.57 6 10 7.57 10 9.5V11H8v3h2v7h3v-7h2.5l.5-3H13V9.5c0-.28.22-.5.5-.5Z"></path></svg></a>
            <a href="https://youtube.com" target="_blank" rel="noopener noreferrer" aria-label="YouTube" class="w-11 h-11 rounded-lg bg-navy-light hover:bg-gold text-gold hover:text-on-gold flex items-center justify-center transition-colors"><svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M21.58 7.19a2.75 2.75 0 0 0-1.94-1.94C17.93 4.8 12 4.8 12 4.8s-5.93 0-7.64.45a2.75 2.75 0 0 0-1.94 1.94A28.7 28.7 0 0 0 2 12a28.7 28.7 0 0 0 .42 4.81 2.75 2.75 0 0 0 1.94 1.94c1.71.45 7.64.45 7.64.45s5.93 0 7.64-.45a2.75 2.75 0 0 0 1.94-1.94A28.7 28.7 0 0 0 22 12a28.7 28.7 0 0 0-.42-4.81ZM10 15V9l5.2 3-5.2 3Z"></path></svg></a>
            <a href="https://t.me" target="_blank" rel="noopener noreferrer" aria-label="Telegram" class="w-11 h-11 rounded-lg bg-navy-light hover:bg-gold text-gold hover:text-on-gold flex items-center justify-center transition-colors"><svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M21.4 4.6 3.5 11.5c-1.2.5-1.2 1.2-.2 1.5l4.6 1.4 10.6-6.7c.5-.3 1-.1.6.2l-8.6 7.8-.3 4.6c.5 0 .7-.2 1-.5l2.3-2.2 4.8 3.5c.9.5 1.5.2 1.7-.8l3.1-14.6c.3-1.2-.5-1.8-1.7-1.1Z"></path></svg></a>
            <a href="https://x.com" target="_blank" rel="noopener noreferrer" aria-label="X" class="w-11 h-11 rounded-lg bg-navy-light hover:bg-gold text-gold hover:text-on-gold flex items-center justify-center transition-colors"><svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M18.24 3H21l-6.56 7.5L22 21h-5.95l-4.66-6.1L6.06 21H3.3l7.02-8.02L3 3h6.1l4.21 5.56L18.24 3Zm-1.04 16.2h1.65L8.27 4.7H6.5l10.7 14.5Z"></path></svg></a>
          </div>
        </div>
      </div>
      <div class="border-t border-on-navy/10">
        <div class="max-w-7xl mx-auto px-6 py-5 flex flex-wrap items-center justify-between gap-4">
          <div class="flex flex-wrap items-center gap-2 text-[11px] font-semibold">
            <span class="px-2.5 py-1 rounded bg-navy-light border border-on-navy/15 text-on-navy">UPI</span>
            <span class="px-2.5 py-1 rounded bg-navy-light border border-on-navy/15 text-on-navy">Visa</span>
            <span class="px-2.5 py-1 rounded bg-navy-light border border-on-navy/15 text-on-navy">Mastercard</span>
            <span class="px-2.5 py-1 rounded bg-navy-light border border-on-navy/15 text-on-navy">RuPay</span>
            <span class="px-2.5 py-1 rounded bg-navy-light border border-on-navy/15 text-on-navy">Netbanking</span>
            <span class="px-2.5 py-1 rounded bg-navy-light border border-on-navy/15 text-gold">COD Available</span>
          </div>
          <p class="text-xs text-on-navy/70">© 2026 RR Enterprises. All rights reserved.</p>
        </div>
      </div>
    </footer>
  </div>

  <script>
    (function () {
      const searchInput = document.getElementById('faq-search-input');
      const clearBtn = document.getElementById('faq-clear-search');
      const countEl = document.getElementById('faq-search-count');
      const noResults = document.getElementById('faq-no-results');
      const resetBtn = document.getElementById('faq-reset-btn');
      const catBtns = Array.from(document.querySelectorAll('.faq-cat-btn'));
      const items = Array.from(document.querySelectorAll('.faq-item'));
      let activeCategory = 'all';

      function filterFaqs() {
        const q = (searchInput.value || '').trim().toLowerCase();
        clearBtn.classList.toggle('hidden', !q);
        let visible = 0;
        items.forEach((item) => {
          const catMatch = activeCategory === 'all' || item.dataset.category === activeCategory;
          const textMatch = !q || item.textContent.toLowerCase().includes(q);
          const show = catMatch && textMatch;
          item.classList.toggle('hidden', !show);
          if (show) visible++;
        });
        noResults.classList.toggle('hidden', visible > 0);
        countEl.textContent = `Showing ${visible} question${visible === 1 ? '' : 's'}${activeCategory === 'all' ? ' across 10 categories' : ''}`;
      }

      searchInput?.addEventListener('input', filterFaqs);
      clearBtn?.addEventListener('click', () => { searchInput.value = ''; filterFaqs(); searchInput.focus(); });
      resetBtn?.addEventListener('click', () => {
        searchInput.value = '';
        activeCategory = 'all';
        catBtns.forEach((b) => {
          const isAll = b.dataset.category === 'all';
          b.classList.toggle('bg-navy', isAll);
          b.classList.toggle('text-on-navy', isAll);
          b.classList.toggle('text-navy', !isAll);
        });
        filterFaqs();
      });

      catBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
          activeCategory = btn.dataset.category || 'all';
          catBtns.forEach((b) => {
            const active = b === btn;
            b.classList.toggle('bg-navy', active);
            b.classList.toggle('text-on-navy', active);
            b.classList.toggle('text-navy', !active);
          });
          filterFaqs();
        });
      });

      function setPanel(item, open) {
        const trigger = item.querySelector('.faq-trigger');
        const panel = item.querySelector('.faq-panel');
        const icon = item.querySelector('.faq-icon');
        trigger.setAttribute('aria-expanded', String(open));
        panel.classList.toggle('hidden', !open);
        icon.textContent = open ? 'expand_less' : 'expand_more';
      }

      items.forEach((item) => {
        const trigger = item.querySelector('.faq-trigger');
        trigger?.addEventListener('click', () => {
          const isOpen = trigger.getAttribute('aria-expanded') === 'true';
          setPanel(item, !isOpen);
        });
      });

      document.getElementById('faq-expand-all')?.addEventListener('click', () => items.forEach((i) => setPanel(i, true)));
      document.getElementById('faq-collapse-all')?.addEventListener('click', () => items.forEach((i) => setPanel(i, false)));

      document.querySelectorAll('.helpful-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
          const wrap = btn.parentElement;
          wrap.innerHTML = '<span class="text-rating-green font-semibold inline-flex items-center gap-1"><span class="material-symbols-outlined text-[15px]" aria-hidden="true">check_circle</span>Thanks for your feedback!</span>';
        });
      });

      const shareBtn = document.getElementById('faq-share-btn');
      shareBtn?.addEventListener('click', async () => {
        const label = shareBtn.querySelector('span:last-child');
        try {
          if (navigator.share) {
            await navigator.share({ title: 'RR Enterprises FAQ', url: window.location.href });
          } else if (navigator.clipboard) {
            await navigator.clipboard.writeText(window.location.href);
            if (label) { label.textContent = 'Copied!'; setTimeout(() => { label.textContent = 'Share FAQ'; }, 2000); }
          }
        } catch (_) {}
      });
    })();
  </script>


</body></html><?php } ?>