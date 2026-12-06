<?php $pageTitle = 'All Categories — RR Enterprises'; ?>
<?php include __DIR__ . '/includes/storefront/head-shared-4.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-24 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">

    <!-- Compact Mobile Header (Logo only at 36px height + WhatsApp, Wishlist, Account, Cart) -->
    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm">
      <div class="flex items-center justify-between gap-2 px-3 py-2">
        <div class="flex items-center gap-2 min-w-0">
          <button id="mobile-menu-open" type="button" aria-label="Open navigation menu" aria-controls="mobile-drawer" aria-expanded="false" class="inline-flex items-center justify-center w-11 h-11 rounded-full text-navy hover:bg-surface transition-colors shrink-0">
            <span class="material-symbols-outlined text-[24px]" aria-hidden="true">menu</span>
          </button>
          <a href="index.php" aria-label="RR Enterprises Home" class="flex items-center shrink-0">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-9 w-auto object-contain rounded">
          </a>
        </div>

        <div class="flex items-center gap-0.5 shrink-0">
          <a href="https://wa.me/919999999999" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp" class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-whatsapp text-on-whatsapp hover:opacity-90 transition-opacity shadow-sm mr-0.5">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chat</span>
          </a>
          <a href="wishlist.php" aria-label="Wishlist" class="inline-flex items-center justify-center w-10 h-10 rounded-full text-navy hover:bg-surface transition-colors">
            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">favorite_border</span>
          </a>
          <a href="account.php" aria-label="Account" class="inline-flex items-center justify-center w-10 h-10 rounded-full text-navy hover:bg-surface transition-colors">
            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">person</span>
          </a>
          <a href="cart.php" aria-label="Shopping Cart" class="relative inline-flex items-center justify-center w-10 h-10 rounded-full text-navy hover:bg-surface transition-colors">
            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">shopping_cart</span>
            <span id="cart-badge" class="absolute top-1 right-1 min-w-4 h-4 px-1 rounded-full bg-gold text-on-gold font-label text-[10px] font-bold flex items-center justify-center tabular-nums">2</span>
          </a>
        </div>
      </div>

      <!-- Full-Width Search Bar -->
      <div class="px-3 pb-2.5">
        <form id="mobile-search-form" action="shop.php" method="GET" role="search" class="relative w-full">
          <div class="flex items-center bg-surface border border-outline-variant rounded-full px-3 py-1 focus-within:border-navy">
            <span class="material-symbols-outlined text-on-surface-variant text-[20px] mr-2" aria-hidden="true">search</span>
            <input id="mobile-search-input" name="q" type="search" aria-label="Search for badge, cap, belt, shoes, epaulettes" placeholder="Search badge, cap, belt, shoes..." autocomplete="off" class="w-full border-0 bg-transparent text-[13px] text-navy placeholder:text-on-surface-variant focus:ring-0 p-1.5">
            <button type="submit" aria-label="Submit search" class="inline-flex items-center justify-center w-9 h-9 rounded-full text-navy hover:text-gold shrink-0">
              <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_forward</span>
            </button>
          </div>
          <ul id="mobile-search-suggestions" role="listbox" aria-label="Search suggestions" class="hidden absolute left-0 right-0 mt-1 bg-surface-card border border-outline-variant rounded-lg shadow-md py-1 z-40"></ul>
        </form>
      </div>
    </header>

    <!-- Mobile Slide-Out Navigation Drawer -->
    <div id="mobile-drawer" class="hidden fixed inset-0 z-50" role="dialog" aria-modal="true" aria-label="Site navigation">
      <div id="mobile-drawer-backdrop" class="fixed inset-0 bg-navy/60"></div>
      <nav class="relative w-72 max-w-[85vw] min-h-[884px] bg-surface-card text-navy p-4 flex flex-col justify-between shadow-xl" data-stitch-vh="min-h-[884px]===min-h-screen">
        <div class="flex flex-col gap-4">
          <div class="flex items-center justify-between border-b border-outline-variant pb-3">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-9 w-auto object-contain rounded">
            <button id="mobile-menu-close" type="button" aria-label="Close navigation menu" class="w-11 h-11 inline-flex items-center justify-center rounded-full hover:bg-surface">
              <span class="material-symbols-outlined text-[22px]" aria-hidden="true">close</span>
            </button>
          </div>
          <ul class="flex flex-col gap-1.5">
            <li><a href="index.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Home</a></li>
            <li><a href="categories.php" aria-current="page" class="block px-3 py-2.5 min-h-[44px] rounded-lg bg-navy text-on-navy font-title text-[14px] font-semibold">All Categories</a></li>
            <li><a href="shop.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Shop All Accessories</a></li>
            <li><a href="category.php?slug=indian-navy" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Indian Navy</a></li>
            <li><a href="category.php?slug=indian-army" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Indian Army</a></li>
            <li><a href="category.php?slug=merchant-navy" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Merchant Navy</a></li>
            <li><a href="contact.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Contact Support</a></li>
          </ul>
        </div>
        <div class="border-t border-outline-variant pt-3">
          <p class="font-label text-[12px] text-on-surface-variant">Premium Quality Accessories • Pan India Delivery</p>
        </div>
      </nav>
    </div>

    <main class="flex-1 flex flex-col gap-5">
      <!-- 1. Compact Header Banner: Breadcrumb + Heading + Subtitle -->
      <section aria-label="All Categories Header" class="bg-navy text-on-navy px-4 py-4 border-b border-gold/30">
        <nav aria-label="Breadcrumb" class="flex items-center gap-1 text-[11px] text-on-navy/80 mb-1">
          <a href="index.php" class="hover:text-gold">Home</a>
          <span class="material-symbols-outlined text-[13px]" aria-hidden="true">chevron_right</span>
          <span class="text-gold-soft font-semibold" aria-current="page">All Categories</span>
        </nav>
        <h1 class="font-headline text-[22px] leading-tight font-bold text-on-navy">Shop by Category</h1>
        <p class="font-body text-[13px] leading-snug text-on-navy/85 mt-0.5">Explore our premium collection of defence and uniform accessories.</p>
      </section>

      <!-- 5. Find a Category Instant Filter + 6. Popular Categories Chips -->
      <section aria-label="Find a Category" class="px-3 flex flex-col gap-3">
        <div class="flex items-center bg-surface-card border border-outline-variant rounded-xl px-3 py-1 focus-within:border-navy shadow-sm">
          <span class="material-symbols-outlined text-on-surface-variant text-[20px] mr-2" aria-hidden="true">filter_list</span>
          <label for="mobile-category-filter" class="sr-only">Find a Category</label>
          <input id="mobile-category-filter" type="search" placeholder="Find a category (Epaulettes, Berets, Belts)..." autocomplete="off" class="w-full border-0 bg-transparent text-[13px] text-navy placeholder:text-on-surface-variant focus:ring-0 py-2">
          <button id="mobile-filter-clear" type="button" aria-label="Clear filter" class="hidden inline-flex items-center justify-center w-9 h-9 rounded-full text-on-surface-variant hover:text-navy">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
          </button>
        </div>

        <div id="mobile-popular-section" class="flex items-center gap-1.5 flex-wrap">
          <span class="font-label text-[11px] font-bold text-on-surface-variant mr-0.5">Popular:</span>
          <div id="mobile-popular-list" class="flex items-center gap-1.5 flex-wrap"></div>
        </div>
      </section>

      <!-- Loading Skeleton & Error & No-Results States -->
      <section id="mobile-categories-skeleton" class="hidden px-3 grid grid-cols-2 gap-2.5" aria-label="Loading categories">
        <div class="h-36 rounded-xl bg-outline-variant/60 animate-pulse"></div>
        <div class="h-36 rounded-xl bg-outline-variant/60 animate-pulse"></div>
      </section>

      <section id="mobile-categories-error" class="hidden px-3" aria-label="Category load error">
        <div class="bg-surface-card border border-error/40 rounded-xl p-5 text-center flex flex-col items-center gap-2">
          <span class="material-symbols-outlined text-error text-[28px]" aria-hidden="true">error_outline</span>
          <p class="font-headline text-[14px] font-bold text-navy">Unable to load categories</p>
          <button id="mobile-retry-btn" type="button" class="px-4 py-2 min-h-[40px] rounded-lg bg-navy text-on-navy text-[12px] font-semibold">Retry</button>
        </div>
      </section>

      <section id="mobile-no-results" class="hidden px-3" aria-label="No matching categories">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-6 text-center flex flex-col items-center gap-2">
          <span class="material-symbols-outlined text-on-surface-variant text-[28px]" aria-hidden="true">search_off</span>
          <p class="font-headline text-[14px] font-bold text-navy">No matching categories found</p>
          <button id="mobile-reset-filter" type="button" class="px-4 py-2 min-h-[40px] rounded-lg bg-gold text-on-gold text-[12px] font-bold">Reset Filter</button>
        </div>
      </section>

      <!-- 2. Shop by Service (2 + 1 full-width distinct cards on 390px) -->
      <section id="mobile-service-section" aria-label="Shop by Service" class="px-3 flex flex-col gap-3">
        <h2 class="font-headline text-[17px] leading-snug font-bold text-navy">Shop by Service</h2>
        <div id="mobile-service-grid" class="grid grid-cols-2 gap-2.5"></div>
      </section>

      <!-- 3. Shop by Product Type (3 per row compact cards) + 4. Expandable Subcategory Chips -->
      <section id="mobile-type-section" aria-label="Shop by Product Type" class="px-3 flex flex-col gap-3">
        <div class="flex items-center justify-between">
          <h2 class="font-headline text-[17px] leading-snug font-bold text-navy">Shop by Product Type</h2>
          <span class="font-label text-[11px] text-on-surface-variant font-medium">Tap to expand</span>
        </div>
        <div id="mobile-type-grid" class="grid grid-cols-3 gap-2"></div>
        <!-- Expandable Subcategory Panel -->
        <div id="mobile-subcategory-panel" class="hidden bg-surface-card border border-gold/60 rounded-xl p-3 flex flex-col gap-2 shadow-sm">
          <div class="flex items-center justify-between">
            <span id="mobile-sub-title" class="font-title text-[13px] font-bold text-navy"></span>
            <a id="mobile-sub-all-link" href="shop.php" class="font-label text-[11px] font-semibold text-gold-dark hover:underline">View All →</a>
          </div>
          <div id="mobile-sub-chips" class="flex flex-wrap gap-1.5"></div>
        </div>
      </section>

      <!-- 8. Can't Find Your Rank? Strip -->
      <section aria-label="Custom Rank Request" class="px-3">
        <div class="bg-surface-card border border-gold/60 rounded-xl p-3.5 flex flex-col gap-2.5 shadow-sm">
          <div class="flex items-start gap-2.5">
            <span class="w-9 h-9 rounded-lg bg-navy text-gold inline-flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-[20px]" aria-hidden="true">military_tech</span>
            </span>
            <div>
              <h2 class="font-headline text-[14px] font-bold text-navy leading-tight">Can&#39;t Find Your Rank?</h2>
              <p class="font-body text-[12px] text-on-surface-variant leading-snug mt-0.5">Contact us for custom rank epaulettes and uniform accessories.</p>
            </div>
          </div>
          <a href="contact.php?type=custom-rank" class="inline-flex items-center justify-center gap-1.5 w-full min-h-[44px] rounded-lg bg-navy text-on-navy font-title text-[13px] font-semibold">
            <span>Request Custom Rank</span>
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
          </a>
        </div>
      </section>

      <!-- 7. Bulk Order Banner (Navy background, Gold accents) -->
      <section aria-label="Bulk Order Banner" class="px-3">
        <div class="bg-navy text-on-navy rounded-xl p-4 flex flex-col gap-3 border border-gold/30 shadow-sm">
          <div>
            <span class="font-label text-[10px] font-semibold uppercase tracking-widest text-gold">Academies &amp; Fleets</span>
            <h2 class="font-headline text-[17px] leading-snug font-bold text-on-navy mt-0.5">Ordering for an Academy or Organisation?</h2>
          </div>
          <div class="grid grid-cols-2 gap-2">
            <a href="contact.php?type=bulk-order" class="inline-flex items-center justify-center min-h-[44px] px-3 py-2 rounded-lg bg-gold text-on-gold font-title text-[12px] font-bold text-center">Request Bulk Quote</a>
            <a href="https://wa.me/919999999999?text=Hello%20RR%20Enterprises%2C%20bulk%20order%20enquiry." target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-1 min-h-[44px] px-3 py-2 rounded-lg bg-whatsapp text-on-whatsapp font-title text-[12px] font-semibold text-center">
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chat</span>
              <span>WhatsApp Enquiry</span>
            </a>
          </div>
        </div>
      </section>

      <!-- 9. Recently Viewed (Compact 3-column mobile card style, hidden if no history) -->
      <section id="recently-viewed-section" aria-labelledby="recently-viewed-heading" class="hidden px-3 flex flex-col gap-3">
        <h2 id="recently-viewed-heading" class="font-headline text-[17px] leading-snug font-bold text-navy">Recently Viewed</h2>
        <div id="recently-viewed-grid" class="grid grid-cols-3 gap-2 items-stretch"></div>
      </section>
    </main>

    <!-- Navy-Gold Mobile Footer -->
    <footer class="mt-6 bg-navy text-on-navy px-4 py-6 flex flex-col gap-5">
      <div class="flex flex-col gap-1.5">
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-9 w-auto object-contain rounded self-start bg-surface-card p-0.5">
        <p class="font-body text-[12px] leading-relaxed text-on-navy/80">Serving Indian Navy, Indian Army &amp; Merchant Navy personnel with quality uniform accessories.</p>
      </div>

      <!-- Follow Us Row -->
      <div class="flex flex-col gap-2 border-t border-on-navy/15 pt-4">
        <h3 class="font-title text-[13px] font-semibold text-gold">Follow Us</h3>
        <div class="flex items-center gap-2 flex-wrap">
          <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="w-11 h-11 rounded-full bg-navy-light border border-gold/40 text-gold inline-flex items-center justify-center hover:bg-gold hover:text-on-gold transition-colors">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
          </a>
          <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="w-11 h-11 rounded-full bg-navy-light border border-gold/40 text-gold inline-flex items-center justify-center hover:bg-gold hover:text-on-gold transition-colors">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"></path></svg>
          </a>
          <a href="https://youtube.com" target="_blank" rel="noopener noreferrer" aria-label="YouTube" class="w-11 h-11 rounded-full bg-navy-light border border-gold/40 text-gold inline-flex items-center justify-center hover:bg-gold hover:text-on-gold transition-colors">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2 31.2 31.2 0 0 0 0 12a31.2 31.2 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1A31.2 31.2 0 0 0 24 12a31.2 31.2 0 0 0-.5-5.8zM9.6 15.6V8.4l6.3 3.6-6.3 3.6z"></path></svg>
          </a>
          <a href="https://t.me" target="_blank" rel="noopener noreferrer" aria-label="Telegram" class="w-11 h-11 rounded-full bg-navy-light border border-gold/40 text-gold inline-flex items-center justify-center hover:bg-gold hover:text-on-gold transition-colors">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21.9 3.6 2.7 11c-1.3.5-1.3 1.3-.2 1.6l4.9 1.5 11.4-7.2c.5-.3 1-.1.6.2l-9.2 8.3-.3 5.1c.5 0 .8-.2 1.1-.5l2.6-2.5 5.4 4c1 .6 1.7.3 1.9-.9l3.5-16.5c.3-1.4-.5-2-1.5-1.5z"></path></svg>
          </a>
          <a href="https://x.com" target="_blank" rel="noopener noreferrer" aria-label="X" class="w-11 h-11 rounded-full bg-navy-light border border-gold/40 text-gold inline-flex items-center justify-center hover:bg-gold hover:text-on-gold transition-colors">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"></path></svg>
          </a>
        </div>
      </div>

      <!-- Policies & Contact -->
      <div class="grid grid-cols-2 gap-4 border-t border-on-navy/15 pt-4">
        <div class="flex flex-col gap-1.5">
          <h3 class="font-title text-[13px] font-semibold text-gold">Policies</h3>
          <a href="shipping-policy.php" class="font-body text-[12px] text-on-navy/90 hover:text-gold py-0.5">Shipping Policy</a>
          <a href="returns-policy.php" class="font-body text-[12px] text-on-navy/90 hover:text-gold py-0.5">Returns &amp; Refunds</a>
          <a href="privacy-policy.php" class="font-body text-[12px] text-on-navy/90 hover:text-gold py-0.5">Privacy Policy</a>
        </div>
        <div class="flex flex-col gap-1.5">
          <h3 class="font-title text-[13px] font-semibold text-gold">Contact</h3>
          <a href="mailto:support@rrenterprises.site" class="font-body text-[12px] text-on-navy/90 hover:text-gold py-0.5 break-all">support@rrenterprises.site</a>
          <a href="tel:+919999999999" class="font-body text-[12px] text-gold hover:underline py-0.5">+91 99999 99999</a>
          <span class="font-label text-[11px] text-on-navy/75">Mon–Sat, 9 AM – 7 PM IST</span>
        </div>
      </div>

      <!-- GSTIN, Address & Payments -->
      <div class="border-t border-on-navy/15 pt-4 flex flex-col gap-3">
        <div class="flex flex-col gap-1">
          <div class="flex items-center justify-between flex-wrap gap-2">
            <span class="font-label text-[11px] font-semibold text-gold">GSTIN: 07AAACR1234F1Z5</span>
            <span class="font-label text-[11px] text-on-navy/75">Pan India Dispatch</span>
          </div>
          <p class="font-body text-[11px] text-on-navy/80 leading-snug text-balance">Regd. Address: 142 Defence Enclave, Sadar Bazaar, Delhi Cantt — 110010</p>
        </div>
        <div class="flex items-center gap-1.5 flex-wrap" aria-label="Accepted payment methods">
          <span class="px-2 py-1 rounded bg-surface-card text-navy font-label text-[10px] font-bold">UPI</span>
          <span class="px-2 py-1 rounded bg-surface-card text-navy font-label text-[10px] font-bold">Visa</span>
          <span class="px-2 py-1 rounded bg-surface-card text-navy font-label text-[10px] font-bold">Mastercard</span>
          <span class="px-2 py-1 rounded bg-surface-card text-navy font-label text-[10px] font-bold">RuPay</span>
          <span class="px-2 py-1 rounded bg-surface-card text-navy font-label text-[10px] font-bold">Netbanking</span>
          <span class="px-2 py-1 rounded bg-gold text-on-gold font-label text-[10px] font-bold">COD</span>
        </div>
        <span class="font-label text-[11px] text-on-navy/70">© 2026 RR Enterprises. All rights reserved.</span>
      </div>
    </footer>

    <!-- Floating Green WhatsApp Circular Button -->
    <a href="https://wa.me/919999999999?text=Hello%20RR%20Enterprises%2C%20I%20need%20help%20with%20categories." target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp" class="fixed bottom-20 right-4 z-40 w-12 h-12 rounded-full bg-whatsapp text-on-whatsapp shadow-lg inline-flex items-center justify-center hover:scale-105 transition-transform">
      <span class="material-symbols-outlined text-[24px]" aria-hidden="true">chat</span>
    </a>

    <!-- Fixed Mobile Bottom Navigation (Shop highlighted in gold) -->
    <nav aria-label="Primary Mobile Navigation" style="padding-bottom: env(safe-area-inset-bottom, 0px);" class="fixed bottom-0 inset-x-0 z-50 bg-navy text-on-navy border-t border-gold/40 shadow-lg">
      <div class="grid grid-cols-5">
        <a href="index.php" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy hover:text-gold">
          <span class="material-symbols-outlined text-[22px]" aria-hidden="true">home</span>
          <span class="font-label text-[11px] font-medium">Home</span>
        </a>
        <a href="categories.php" aria-current="page" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-gold">
          <span class="material-symbols-outlined text-[22px]" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">storefront</span>
          <span class="font-label text-[11px] font-semibold">Shop</span>
        </a>
        <button id="bottom-search-btn" type="button" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy hover:text-gold">
          <span class="material-symbols-outlined text-[22px]" aria-hidden="true">search</span>
          <span class="font-label text-[11px] font-medium">Search</span>
        </button>
        <a href="cart.php" class="relative flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy hover:text-gold">
          <span class="material-symbols-outlined text-[22px]" aria-hidden="true">shopping_cart</span>
          <span id="bottom-cart-badge" class="absolute top-1.5 right-4 min-w-4 h-4 px-1 rounded-full bg-gold text-on-gold font-label text-[10px] font-bold flex items-center justify-center tabular-nums">2</span>
          <span class="font-label text-[11px] font-medium">Cart</span>
        </a>
        <a href="account.php" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy hover:text-gold">
          <span class="material-symbols-outlined text-[22px]" aria-hidden="true">person</span>
          <span class="font-label text-[11px] font-medium">Account</span>
        </a>
      </div>
    </nav>
  </div>

  <script data-stitch-original-script="32b10c6fad5b9ca8===../../images/hero_navy_banner.jpg|||fc02b984a9cf0b01===../../images/hero_army_banner.jpg|||5c1e45df502725d2===../../images/hero_merchant_banner.jpg|||abaf0e03c908c48b===../../images/cat_epaulettes.jpg|||c8c8faeba40e05e2===../../images/cat_indian_navy_cap.jpg|||de7b9bd5bc2c8827===../../images/cat_belts.jpg|||e1a8b8e0871a70fa===../../images/cat_badges.jpg|||dbb103b828e50392===../../images/cat_shoes_black.jpg|||9cca6dc7bcee6a46===../../images/prod_shoes_white.jpg|||e1a8b8e0871a70fa===../../images/cat_badges.jpg">
    (function () {
      // Drawer
      const drawer = document.getElementById('mobile-drawer');
      const openBtn = document.getElementById('mobile-menu-open');
      const closeBtn = document.getElementById('mobile-menu-close');
      const backdrop = document.getElementById('mobile-drawer-backdrop');
      function setDrawer(open) {
        drawer?.classList.toggle('hidden', !open);
        openBtn?.setAttribute('aria-expanded', String(open));
      }
      openBtn?.addEventListener('click', () => setDrawer(true));
      closeBtn?.addEventListener('click', () => setDrawer(false));
      backdrop?.addEventListener('click', () => setDrawer(false));

      document.getElementById('bottom-search-btn')?.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
        setTimeout(() => document.getElementById('mobile-search-input')?.focus(), 200);
      });

      const CATEGORIES_DATA = {
        popular: [
          { name: 'Navy Peak Caps', url: 'shop.php?cat=indian-navy-caps' },
          { name: 'Epaulettes', url: 'shop.php?cat=epaulettes' },
          { name: 'Wool Berets', url: 'shop.php?cat=berets' },
          { name: 'Parade Belts', url: 'shop.php?cat=belts' },
          { name: 'Footwear', url: 'shop.php?cat=shoes' }
        ],
        services: [
          {
            slug: 'indian-navy',
            name: 'Indian Navy',
            description: 'Peak caps, gold epaulettes & deck shoes.',
            count: 42,
            image: 'https://lh3.googleusercontent.com/aida/ALJJyrAMLcAMuFE6A7ScTJG5s8k6kx5LbctbYJ1kCmvl753LbTXh8hUbIhf9K5wh4SU4A7vqPby8qbGgpXVPd7lMH-YlrAIoIRX9kPOlCq3u-gFkYQ8mN-GXKyIAuB5S1ddGmEClGH6FppyVk2thN1f6FmQE21EDgOXoxCKe1EM5Xcz2P1Ap29sVfRVQTh6AcjZ-3FzQpybwJcj-pnfFH03pXnASJdW_u04_cc-cORKBFiKN_DL3VxZCY0ukKWas',
            url: 'category.php?slug=indian-navy'
          },
          {
            slug: 'indian-army',
            name: 'Indian Army',
            description: 'Wool berets, badges & parade belts.',
            count: 38,
            image: 'https://lh3.googleusercontent.com/aida/ALJJyrAXQhAYTPw1HG5vQ8qfdV7JXzjXE90JY3smWZ8lMMeRCd73y28QQjlTcq1_WhHcUzjMEyh9z9aYjUvuYz9kyXsJhbKmo7l0RgBA6MV8kF-bc1lkb6EX-pWHp6k8stJE-EIQC-bUpOH_dMkQMD5VYZP-ToGmNbkcwyJ92pdleDcdmrPeF3R_Qv6cYlg869VM3w1RLoRrjCBcXN-o-XBTLOHgWFWVOvMLlOKDfrzLzKKqwrwW02K8jVAQSj51',
            url: 'category.php?slug=indian-army'
          },
          {
            slug: 'merchant-navy',
            name: 'Merchant Navy',
            description: 'Officer caps, stripes & bridge gear.',
            count: 29,
            image: 'https://lh3.googleusercontent.com/aida/ALJJyrDJbysnMgJkOEtAaL6uBSA_QWQQ8O98ZawoONEjptWsrxgymP7S9Ul3RHKwLrlRatGRwTeAIExexlztXEb7vx0A358nBWjHI22v0293kaI8mNyG4VoVTgVFbxWeuN-7Rv_uKfqwkDovnjPohYmRH7nhGhM5Vo1UI27uAHuIrlL0paGnTIIwAczsu1Ey8dS6BUu3MrofSFsmo0btJDh2wwc70w5NW_yBdN6xKf2npO6tTfTROKI9CqJEHunrKPzXXw',
            url: 'category.php?slug=merchant-navy'
          }
        ],
        productTypes: [
          {
            slug: 'epaulettes',
            name: 'Epaulettes',
            count: 24,
            image: 'https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV',
            url: 'shop.php?cat=epaulettes',
            subcategories: [
              { name: 'Indian Navy', url: 'shop.php?cat=epaulettes&service=indian-navy' },
              { name: 'Merchant Navy', url: 'shop.php?cat=epaulettes&service=merchant-navy' },
              { name: 'Custom Rank', url: 'contact.php?type=custom-rank' }
            ]
          },
          {
            slug: 'caps-headwear',
            name: 'Caps & Headwear',
            count: 19,
            image: 'https://lh3.googleusercontent.com/aida/ALJJyrBaVurEUrccfKO2FGyyzG-kOqotxvs9SooCngNMa2cSHZ3jy6CS-DGPl4ABarDktY1fgQ35ObDcsdJNiCWIG_JHuEOR-UytrhO5xcmcIyhaYnlIcvjfqQEO-LvbAKrpNpGEzWeuJZiZsA7XbDfSsKlgDcRnj_VCyqs68fgQ1H3C493wv7_V1RnNu6Xn8NBY_hQ8KKSRFKji7MVmQMWPpV48NhJk7U7kDW6lUAsBbjB4-e-cW-tA0qMPkBN4GZI',
            url: 'shop.php?cat=caps-berets',
            subcategories: [
              { name: 'Officer Caps', url: 'shop.php?cat=officer-caps' },
              { name: 'Berets', url: 'shop.php?cat=berets' },
              { name: 'Merchant Navy Caps', url: 'shop.php?cat=merchant-navy-caps' }
            ]
          },
          {
            slug: 'belts',
            name: 'Belts',
            count: 15,
            image: 'https://lh3.googleusercontent.com/aida/ALJJyrDsluQrgRiFFJOLi5f2doui5h7CbyKm7yqQ643853dWYYiXide0BnpouieFDxCcKmft-DTcHZAiPTUOVaJmw_8oOKkAt3bDXgJfYwN1L4zTMVPaZRiHgm3Ejyd722I4IOvkgBWZPb273CxPhx5WNudNMEFz5lNPVqvMRwVklql5kxPNb4sV-5BthWmAuRM9uxveEbysfN3N5c_COqW5t-gUMShk4ihQirKUBASYeTfk1Cv_',
            url: 'shop.php?cat=belts',
            subcategories: [
              { name: 'Parade Belts', url: 'shop.php?cat=parade-belts' },
              { name: 'Anchor Buckle', url: 'shop.php?cat=anchor-belts' },
              { name: 'Webbing Belts', url: 'shop.php?cat=webbing-belts' }
            ]
          },
          {
            slug: 'badges-insignia',
            name: 'Badges & Insignia',
            count: 31,
            image: 'https://lh3.googleusercontent.com/aida/ALJJyrDFfyyPPSQpuzouwLg23ZdTO37Hyz4VPYu9ei0CbBtHtB09LAw_JxIQD0bnHZcmLPCFoTesU-N-Bf_yKaYvF6uWM39A7MFfzH2h-nsUCB0QQl9WxwdFxEMlolXaWV8UxGJVQK3jAZtezpCvCXPZqvqegNbuRQ71PZPgZRvPuBzQHX2wW1jnajSZShsXlNvcu3MGMexQ6y2GVatmhZPNQJsw-xAl1db15MF-lXhEKICUKl9XgHs',
            url: 'shop.php?cat=badges',
            subcategories: [
              { name: 'Rank Badges', url: 'shop.php?cat=rank-badges' },
              { name: 'Cap Badges', url: 'shop.php?cat=cap-badges' },
              { name: 'Insignia', url: 'shop.php?cat=insignia' }
            ]
          },
          {
            slug: 'shoes-footwear',
            name: 'Shoes & Footwear',
            count: 12,
            image: 'https://lh3.googleusercontent.com/aida/ALJJyrAz-O-UCmhiihkUrRzmLYB7gtYFpVb_SN2DUnE-tr6-rlJMoDtvKBdpfxNwL-DJ2cAWfumPRJ7UCrAR8kOVMvf8WXltORUclKWALeyElRoosQpE8Ocs1JR5uj0cRyNjat_z22FAzDU0C7Iiz2tudueXs-xdDvCZJFhcqsjWnSRvUPLMb43Bglt48jNTsj28F_-LcukkBZVLRs1G80_Svn6VGVu92Fyv-5lODpWu0l3-0JhBsdrSUHG4nHk',
            url: 'shop.php?cat=shoes',
            subcategories: [
              { name: 'Black Oxford', url: 'shop.php?cat=black-oxford' },
              { name: 'White Deck Shoes', url: 'shop.php?cat=white-deck' }
            ]
          },
          {
            slug: 'accessories',
            name: 'Accessories',
            count: 22,
            image: 'https://lh3.googleusercontent.com/aida/ALJJyrATUDeqvMI0ouHUiMUFLKGYDEmFmtSuNL1BObWz-2hL96llo4suHr_-i1weR7BezXu73nqilU6gfFmmxpIHNH8OWpliCjwsofcs2snAtp-TiVRnqUjMlEs_VBRS_Weu99Iq2uQsJvzhXVawAantwBSRRCN6AqSX_aaFRuFexV3IpOCpYYGIbE-DLYH2MagWapmnJwg9noA-OyiP4IQfkhBihxSLdNzxHpW6qxkZdq7HJVgp9Czzj2xQkKRO',
            url: 'shop.php?cat=accessories',
            subcategories: [
              { name: 'Tie Pins', url: 'shop.php?cat=tie-pins' },
              { name: 'Lanyards', url: 'shop.php?cat=lanyards' },
              { name: 'Gloves', url: 'shop.php?cat=gloves' }
            ]
          }
        ]
      };

      const popSection = document.getElementById('mobile-popular-section');
      const popList = document.getElementById('mobile-popular-list');
      if (CATEGORIES_DATA.popular.length && popList) {
        popList.innerHTML = CATEGORIES_DATA.popular.map((p) => `
          <a href="${p.url}" class="px-2.5 py-1 rounded-full bg-surface-card border border-outline-variant text-[11px] font-semibold text-navy">${p.name}</a>
        `).join('');
      } else {
        popSection?.classList.add('hidden');
      }

      const serviceGrid = document.getElementById('mobile-service-grid');
      const typeGrid = document.getElementById('mobile-type-grid');
      const serviceSection = document.getElementById('mobile-service-section');
      const typeSection = document.getElementById('mobile-type-section');
      const noResults = document.getElementById('mobile-no-results');
      const filterInput = document.getElementById('mobile-category-filter');
      const clearBtn = document.getElementById('mobile-filter-clear');
      const resetBtn = document.getElementById('mobile-reset-filter');
      const subPanel = document.getElementById('mobile-subcategory-panel');
      const subTitle = document.getElementById('mobile-sub-title');
      const subAllLink = document.getElementById('mobile-sub-all-link');
      const subChips = document.getElementById('mobile-sub-chips');

      let activeTypeSlug = 'epaulettes';

      function openSubcategoryPanel(slug) {
        const item = CATEGORIES_DATA.productTypes.find((t) => t.slug === slug);
        if (!item || !subPanel || !subTitle || !subAllLink || !subChips) return;
        activeTypeSlug = slug;
        subTitle.textContent = item.name;
        subAllLink.href = item.url;
        subChips.innerHTML = item.subcategories.map((sub) => `
          <a href="${sub.url}" class="px-3 py-1.5 rounded-full bg-surface border border-outline-variant text-[12px] font-medium text-navy">${sub.name}</a>
        `).join('');
        subPanel.classList.remove('hidden');
      }

      function renderMobileCategories(query = '') {
        const q = query.trim().toLowerCase();
        const filteredServices = CATEGORIES_DATA.services.filter((s) =>
          !q || s.name.toLowerCase().includes(q) || s.description.toLowerCase().includes(q)
        );
        const filteredTypes = CATEGORIES_DATA.productTypes.filter((t) =>
          !q || t.name.toLowerCase().includes(q) || t.subcategories.some((sub) => sub.name.toLowerCase().includes(q))
        );

        if (serviceGrid) {
          serviceGrid.innerHTML = filteredServices.map((s, idx) => {
            const isFullWidth = filteredServices.length === 3 && idx === 2;
            return `
              <article class="${isFullWidth ? 'col-span-2' : ''} bg-surface-card border border-outline-variant rounded-xl overflow-hidden flex flex-col shadow-sm">
                <div class="relative h-24 bg-navy overflow-hidden">
                  <img src="${s.image}" alt="${s.name}" class="w-full h-full object-cover">
                  <span class="absolute top-2 right-2 bg-navy/90 text-gold-soft text-[10px] font-bold px-2 py-0.5 rounded-full">${s.count}</span>
                </div>
                <div class="p-2.5 flex flex-col flex-1 gap-1.5">
                  <h3 class="font-headline text-[13px] font-bold text-navy leading-tight">${s.name}</h3>
                  <p class="font-body text-[11px] text-on-surface-variant leading-snug line-clamp-2">${s.description}</p>
                  <a href="${s.url}" class="mt-auto inline-flex items-center justify-center gap-1 min-h-[36px] px-2.5 py-1.5 rounded-lg bg-gold text-on-gold font-title text-[11px] font-bold">
                    <span>Explore Collection</span>
                  </a>
                </div>
              </article>
            `;
          }).join('');
        }

        if (typeGrid) {
          typeGrid.innerHTML = filteredTypes.map((t) => `
            <button type="button" data-type-slug="${t.slug}" class="type-tile bg-surface-card border ${activeTypeSlug === t.slug ? 'border-gold ring-1 ring-gold' : 'border-outline-variant'} rounded-xl p-2 flex flex-col items-center text-center gap-1.5 shadow-sm">
              <div class="w-16 h-16 rounded-full bg-surface overflow-hidden border border-outline-variant flex items-center justify-center">
                <img src="${t.image}" alt="${t.name}" class="w-full h-full object-cover">
              </div>
              <span class="font-title text-[11px] font-semibold text-navy leading-tight line-clamp-2">${t.name}</span>
              <span class="font-label text-[10px] text-on-surface-variant">${t.count} items</span>
            </button>
          `).join('');

          document.querySelectorAll('.type-tile').forEach((btn) => {
            btn.addEventListener('click', () => {
              openSubcategoryPanel(btn.dataset.typeSlug);
              renderMobileCategories(filterInput?.value || '');
            });
          });
        }

        serviceSection?.classList.toggle('hidden', filteredServices.length === 0);
        typeSection?.classList.toggle('hidden', filteredTypes.length === 0);
        noResults?.classList.toggle('hidden', filteredServices.length > 0 || filteredTypes.length > 0);
        clearBtn?.classList.toggle('hidden', !q);

        if (filteredTypes.length > 0) {
          const exists = filteredTypes.some((t) => t.slug === activeTypeSlug);
          openSubcategoryPanel(exists ? activeTypeSlug : filteredTypes[0].slug);
        } else {
          subPanel?.classList.add('hidden');
        }
      }

      filterInput?.addEventListener('input', () => renderMobileCategories(filterInput.value));
      clearBtn?.addEventListener('click', () => {
        if (filterInput) filterInput.value = '';
        renderMobileCategories('');
      });
      resetBtn?.addEventListener('click', () => {
        if (filterInput) filterInput.value = '';
        renderMobileCategories('');
      });

      renderMobileCategories();

      // Recently Viewed (compact 3-column mobile card style, hidden if empty)
      try {
        const recent = JSON.parse(localStorage.getItem('rr_recently_viewed') || '[]');
        if (Array.isArray(recent) && recent.length > 0) {
          const section = document.getElementById('recently-viewed-section');
          const grid = document.getElementById('recently-viewed-grid');
          section?.classList.remove('hidden');
          if (grid) {
            grid.innerHTML = recent.slice(0, 6).map((item) => `
              <article class="relative bg-surface-card border border-outline-variant rounded-lg p-1.5 shadow-sm flex flex-col">
                <a href="${item.url || 'shop.php'}" class="flex flex-col gap-1 flex-1">
                  <div class="aspect-square w-full bg-surface rounded p-1.5 flex items-center justify-center">
                    <img src="${item.img || item.image || 'https://lh3.googleusercontent.com/aida/ALJJyrDFfyyPPSQpuzouwLg23ZdTO37Hyz4VPYu9ei0CbBtHtB09LAw_JxIQD0bnHZcmLPCFoTesU-N-Bf_yKaYvF6uWM39A7MFfzH2h-nsUCB0QQl9WxwdFxEMlolXaWV8UxGJVQK3jAZtezpCvCXPZqvqegNbuRQ71PZPgZRvPuBzQHX2wW1jnajSZShsXlNvcu3MGMexQ6y2GVatmhZPNQJsw-xAl1db15MF-lXhEKICUKl9XgHs'}" alt="${item.name || item.title || 'Product'}" class="max-h-full max-w-full object-contain">
                  </div>
                  <h3 class="font-title text-[12px] leading-tight font-semibold text-navy line-clamp-2 min-h-8">${item.name || item.title || ''}</h3>
                  <span class="font-title text-[13px] leading-tight font-bold text-navy tabular-nums">₹${item.price || ''}</span>
                  <span class="mt-auto inline-flex items-center gap-0.5 px-1.5 py-0.5 rounded bg-rating-green text-on-rating-green font-label text-[10px] leading-none font-semibold w-fit tabular-nums">4.8 ★</span>
                </a>
              </article>
            `).join('');
          }
        }
      } catch (_) {}
    })();
  </script>


</body></html>