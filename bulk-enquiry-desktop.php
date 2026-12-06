<?php $pageTitle = 'Bulk Orders &amp; Custom Uniform Accessories — RR Enterprises'; ?>
<?php include __DIR__ . '/includes/storefront/head-shared-1.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[1024px] antialiased" data-stitch-vh="min-h-[1024px]===min-h-screen">
  <div class="min-h-[1024px] flex flex-col overflow-x-hidden" data-stitch-vh="min-h-[1024px]===min-h-screen">

    <!-- Dark Navy Top Bar -->
    <div class="bg-navy text-on-navy py-2 px-6 border-b border-gold/30">
      <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-4 text-[12px] font-medium">
        <div class="flex items-center gap-4">
          <span class="inline-flex items-center gap-1.5">
            <span class="material-symbols-outlined text-gold text-[16px]" aria-hidden="true">local_shipping</span>
            <span>Free Delivery Above ₹999 Across India</span>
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
          <a href="track_order.php" class="hover:text-gold transition-colors">Track Order</a>
          <span class="text-on-navy/30" aria-hidden="true">|</span>
          <a href="bulk-order.php" class="text-gold font-bold underline">Bulk Orders</a>
        </div>
      </div>
    </div>

    <!-- Sticky Desktop Header + Mega-Menu (Bulk Orders highlighted) -->
    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm">
      <div class="max-w-7xl mx-auto px-6 py-3 flex items-center justify-between gap-6">
        <a href="index.php" aria-label="RR Enterprises Home" class="flex items-center shrink-0">
          <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-12 w-auto object-contain rounded">
        </a>

        <form action="search.php" method="GET" role="search" class="relative flex-1 max-w-xl">
          <div class="flex items-center bg-surface border border-outline-variant rounded-full px-4 py-1 focus-within:border-navy">
            <span class="material-symbols-outlined text-on-surface-variant text-[20px] mr-2" aria-hidden="true">search</span>
            <input name="q" type="search" aria-label="Search for badge, cap, belt, shoes, epaulettes" placeholder="Search badge, cap, belt, shoes, epaulettes..." autocomplete="off" class="w-full border-0 bg-transparent text-[14px] text-navy placeholder:text-on-surface-variant focus:ring-0 p-1.5">
            <button type="submit" aria-label="Submit search" class="inline-flex items-center justify-center w-9 h-9 rounded-full text-navy hover:text-gold">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
            </button>
          </div>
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

      <nav aria-label="Category Mega-Menu" class="bg-surface border-t border-outline-variant">
        <div class="max-w-7xl mx-auto px-6 flex items-center justify-between gap-2">
          <a href="categories.php" class="inline-flex items-center gap-1.5 px-3 py-2.5 min-h-[44px] font-title text-[13px] font-semibold text-navy hover:text-gold-dark">
            <span class="material-symbols-outlined text-[18px] text-gold-dark" aria-hidden="true">grid_view</span>
            <span>Shop All</span>
          </a>
          <a href="category.php?slug=uniforms" class="inline-flex items-center gap-1 px-2.5 py-2.5 min-h-[44px] font-title text-[13px] font-medium text-navy hover:text-gold-dark">Uniforms</a>
          <a href="category.php?slug=caps-berets" class="inline-flex items-center gap-1 px-2.5 py-2.5 min-h-[44px] font-title text-[13px] font-medium text-navy hover:text-gold-dark">Caps and Berets</a>
          <a href="category.php?slug=belts" class="inline-flex items-center gap-1 px-2.5 py-2.5 min-h-[44px] font-title text-[13px] font-medium text-navy hover:text-gold-dark">Belts</a>
          <a href="category.php?slug=epaulettes" class="inline-flex items-center gap-1 px-2.5 py-2.5 min-h-[44px] font-title text-[13px] font-medium text-navy hover:text-gold-dark">Epaulettes and Badges</a>
          <a href="category.php?slug=shoes" class="inline-flex items-center gap-1 px-2.5 py-2.5 min-h-[44px] font-title text-[13px] font-medium text-navy hover:text-gold-dark">Footwear</a>
          <a href="shop.php?cat=accessories" class="inline-flex items-center gap-1 px-2.5 py-2.5 min-h-[44px] font-title text-[13px] font-medium text-navy hover:text-gold-dark">Accessories</a>
          <a href="bulk-order.php" aria-current="page" class="inline-flex items-center gap-1 px-3.5 py-2.5 min-h-[44px] font-title text-[13px] font-bold bg-gold-soft text-navy border-b-2 border-gold">Bulk Orders</a>
        </div>
      </nav>
    </header>

    <main id="bulk-app" data-bulk-endpoint="api/bulk_enquiry.php" class="flex-1 flex flex-col gap-8 pb-16">

      <!-- Breadcrumb + Interactive View Switcher -->
      <section class="bg-surface-card border-b border-outline-variant py-3.5 px-6">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-4">
          <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs text-on-surface-variant">
            <a href="index.php" class="hover:text-navy">Home</a>
            <span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span>
            <span class="text-navy font-semibold" aria-current="page">Bulk Orders</span>
          </nav>

          <div class="flex flex-wrap items-center gap-1.5 text-xs" role="group" aria-label="Bulk page view switcher">
            <span class="text-on-surface-variant font-medium mr-1">View:</span>
            <button type="button" data-view="form" class="b-view-btn px-3 py-1.5 rounded-lg bg-navy text-on-navy font-semibold">Enquiry Form</button>
            <button type="button" data-view="success" class="b-view-btn px-3 py-1.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold">Success</button>
            <button type="button" data-view="track" class="b-view-btn px-3 py-1.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold">Track &amp; OTP</button>
            <button type="button" data-view="quote" class="b-view-btn px-3 py-1.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold">Quotation</button>
            <button type="button" data-view="errors" class="b-view-btn px-3 py-1.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold">Error States</button>
          </div>
        </div>
      </section>

      <!-- 1. Hero Section (Navy with Gold Accents & Uniform Accessories Photo) -->
      <section class="px-6">
        <div class="max-w-7xl mx-auto bg-navy text-on-navy rounded-2xl overflow-hidden shadow-md border border-gold/30 grid grid-cols-12 items-center">
          <div class="col-span-7 p-8 lg:p-10 flex flex-col gap-4">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-gold/20 text-gold font-label text-xs font-semibold self-start">
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">inventory_2</span>
              <span>B2B &amp; Institutional Quotations</span>
            </span>
            <h1 class="font-headline text-3xl font-bold text-on-navy leading-tight text-balance">Bulk Orders and Custom Uniform Accessories</h1>
            <p class="text-sm text-on-navy/85 max-w-xl leading-relaxed">Request a personalised quotation for your organisation&#39;s uniform accessory requirements.</p>
            <div class="flex flex-wrap items-center gap-3 pt-1">
              <a href="#bulk-form-section" class="min-h-[48px] px-6 rounded-lg bg-gold text-on-gold font-title text-sm font-bold inline-flex items-center gap-2 hover:opacity-95">
                <span>Request a Quotation</span>
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_downward</span>
              </a>
              <a href="#contact-team-section" class="min-h-[48px] px-6 rounded-lg border border-gold text-gold font-title text-sm font-bold inline-flex items-center gap-2 hover:bg-navy-light">
                <span>Contact Our Team</span>
              </a>
            </div>
          </div>
          <div class="col-span-5 h-full min-h-[280px] relative bg-navy-light">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrAMLcAMuFE6A7ScTJG5s8k6kx5LbctbYJ1kCmvl753LbTXh8hUbIhf9K5wh4SU4A7vqPby8qbGgpXVPd7lMH-YlrAIoIRX9kPOlCq3u-gFkYQ8mN-GXKyIAuB5S1ddGmEClGH6FppyVk2thN1f6FmQE21EDgOXoxCKe1EM5Xcz2P1Ap29sVfRVQTh6AcjZ-3FzQpybwJcj-pnfFH03pXnASJdW_u04_cc-cORKBFiKN_DL3VxZCY0ukKWas" alt="Naval uniform accessories, epaulettes, and caps" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-navy/25"></div>
          </div>
        </div>
      </section>

      <!-- 2. Solutions for Your Organisation (6 Cards, Outline Icons, No Client Logos) -->
      <section class="max-w-7xl mx-auto w-full px-6 flex flex-col gap-4">
        <div class="flex flex-wrap items-end justify-between gap-2">
          <div>
            <h2 class="font-headline text-xl font-bold text-navy">Solutions for Your Organisation</h2>
            <p class="text-xs text-on-surface-variant">Structured procurement and custom rank production for institutions and bulk buyers.</p>
          </div>
        </div>
        <div class="grid grid-cols-3 lg:grid-cols-6 gap-4">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2 shadow-sm">
            <div class="w-10 h-10 rounded-lg bg-surface text-navy flex items-center justify-center">
              <span class="material-symbols-outlined text-[22px]" aria-hidden="true">directions_boat</span>
            </div>
            <h3 class="font-title text-xs font-bold text-navy">Shipping Companies</h3>
            <p class="text-[11px] text-on-surface-variant leading-snug">Fleet-wide officer epaulettes, peak caps, and rank insignia.</p>
          </div>
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2 shadow-sm">
            <div class="w-10 h-10 rounded-lg bg-surface text-navy flex items-center justify-center">
              <span class="material-symbols-outlined text-[22px]" aria-hidden="true">school</span>
            </div>
            <h3 class="font-title text-xs font-bold text-navy">Maritime Institutes</h3>
            <p class="text-[11px] text-on-surface-variant leading-snug">Batch-wise cadet uniform kits, belts, and parade footwear.</p>
          </div>
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2 shadow-sm">
            <div class="w-10 h-10 rounded-lg bg-surface text-navy flex items-center justify-center">
              <span class="material-symbols-outlined text-[22px]" aria-hidden="true">military_tech</span>
            </div>
            <h3 class="font-title text-xs font-bold text-navy">Training Academies</h3>
            <p class="text-[11px] text-on-surface-variant leading-snug">Consistent sizing and coordinated delivery for intake batches.</p>
          </div>
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2 shadow-sm">
            <div class="w-10 h-10 rounded-lg bg-surface text-navy flex items-center justify-center">
              <span class="material-symbols-outlined text-[22px]" aria-hidden="true">storefront</span>
            </div>
            <h3 class="font-title text-xs font-bold text-navy">Uniform Suppliers</h3>
            <p class="text-[11px] text-on-surface-variant leading-snug">Wholesale accessory replenishment across standard ranks.</p>
          </div>
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2 shadow-sm">
            <div class="w-10 h-10 rounded-lg bg-surface text-navy flex items-center justify-center">
              <span class="material-symbols-outlined text-[22px]" aria-hidden="true">apartment</span>
            </div>
            <h3 class="font-title text-xs font-bold text-navy">Corporate Organisations</h3>
            <p class="text-[11px] text-on-surface-variant leading-snug">Custom insignia, ceremonial belts, and security uniform gear.</p>
          </div>
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2 shadow-sm">
            <div class="w-10 h-10 rounded-lg bg-surface text-navy flex items-center justify-center">
              <span class="material-symbols-outlined text-[22px]" aria-hidden="true">groups</span>
            </div>
            <h3 class="font-title text-xs font-bold text-navy">Individual Bulk Buyers</h3>
            <p class="text-[11px] text-on-surface-variant leading-snug">Group orders for crew teams, alumni, or multi-unit sets.</p>
          </div>
        </div>
      </section>

      <!-- 3. Benefits Strip + Admin-Configured Wholesale Slab Info Table -->
      <section class="max-w-7xl mx-auto w-full px-6 flex flex-col gap-4">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-5 shadow-sm grid grid-cols-12 gap-6 items-center">
          <div class="col-span-7 grid grid-cols-3 gap-3">
            <div class="flex items-center gap-2 text-xs font-semibold text-navy">
              <span class="material-symbols-outlined text-gold-dark text-[18px]" aria-hidden="true">request_quote</span>
              <span>Personalised Quotations</span>
            </div>
            <div class="flex items-center gap-2 text-xs font-semibold text-navy">
              <span class="material-symbols-outlined text-gold-dark text-[18px]" aria-hidden="true">inventory</span>
              <span>Bulk Quantity Enquiries</span>
            </div>
            <div class="flex items-center gap-2 text-xs font-semibold text-navy">
              <span class="material-symbols-outlined text-gold-dark text-[18px]" aria-hidden="true">design_services</span>
              <span>Custom Rank Requests</span>
            </div>
            <div class="flex items-center gap-2 text-xs font-semibold text-navy">
              <span class="material-symbols-outlined text-gold-dark text-[18px]" aria-hidden="true">support_agent</span>
              <span>Dedicated Support</span>
            </div>
            <div class="flex items-center gap-2 text-xs font-semibold text-navy">
              <span class="material-symbols-outlined text-gold-dark text-[18px]" aria-hidden="true">tune</span>
              <span>Variant Assistance</span>
            </div>
            <div class="flex items-center gap-2 text-xs font-semibold text-navy">
              <span class="material-symbols-outlined text-gold-dark text-[18px]" aria-hidden="true">event_available</span>
              <span>Delivery Planning</span>
            </div>
          </div>

          <!-- Wholesale Slab Info Table (Admin-managed, shown when configured) -->
          <div class="col-span-5 border-l border-outline-variant pl-6">
            <div class="flex items-center justify-between mb-2">
              <h3 class="font-title text-xs font-bold text-navy uppercase tracking-wide">Indicative Quantity Slabs</h3>
              <span class="text-[11px] text-on-surface-variant">Subject to quotation review</span>
            </div>
            <div class="overflow-hidden rounded-lg border border-outline-variant">
              <table class="w-full text-left text-xs">
                <thead class="bg-surface text-navy font-semibold">
                  <tr>
                    <th class="px-3 py-1.5">Quantity Tier</th>
                    <th class="px-3 py-1.5">Indicative Slab</th>
                    <th class="px-3 py-1.5">Review</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant bg-surface-card tabular-nums">
                  <tr>
                    <td class="px-3 py-1.5 font-semibold text-navy">10–49 units</td>
                    <td class="px-3 py-1.5 text-navy">Up to 8% off</td>
                    <td class="px-3 py-1.5 text-on-surface-variant">Standard quote</td>
                  </tr>
                  <tr>
                    <td class="px-3 py-1.5 font-semibold text-navy">50–99 units</td>
                    <td class="px-3 py-1.5 text-navy">Up to 14% off</td>
                    <td class="px-3 py-1.5 text-on-surface-variant">Priority review</td>
                  </tr>
                  <tr>
                    <td class="px-3 py-1.5 font-semibold text-navy">100+ units</td>
                    <td class="px-3 py-1.5 text-navy">Custom slab</td>
                    <td class="px-3 py-1.5 text-on-surface-variant">Dedicated quote</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </section>

      <!-- VIEW: ENQUIRY FORM (Two Columns: Form 65% + Sticky Sidebar 35%) -->
      <section id="view-form" class="max-w-7xl mx-auto w-full px-6">
        <div id="bulk-form-section" class="grid grid-cols-12 gap-6 items-start">

          <!-- LEFT COLUMN (65% -> 8 cols): Sections a to l -->
          <form id="bulk-enquiry-form" class="col-span-8 flex flex-col gap-5" novalidate>

            <!-- a. Enquiry Type -->
            <div class="bg-surface-card border border-outline-variant rounded-xl p-5 shadow-sm flex flex-col gap-3">
              <div class="flex items-center justify-between">
                <h2 class="font-headline text-base font-bold text-navy">1. Select Enquiry Type</h2>
                <span class="text-xs text-on-surface-variant">Required</span>
              </div>
              <div class="grid grid-cols-3 gap-2.5" id="enquiry-type-grid">
                <button type="button" data-type="Bulk Product Order" class="b-type-card p-3 rounded-xl border-2 border-gold bg-gold-soft text-left flex flex-col gap-1">
                  <span class="font-title text-xs font-bold text-navy">Bulk Product Order</span>
                  <span class="text-[11px] text-on-surface-variant">Catalogue items in volume</span>
                </button>
                <button type="button" data-type="Custom Rank Accessories" class="b-type-card p-3 rounded-xl border border-outline-variant bg-surface-card text-left flex flex-col gap-1 hover:border-navy">
                  <span class="font-title text-xs font-bold text-navy">Custom Rank Accessories</span>
                  <span class="text-[11px] text-on-surface-variant">Bespoke stripes or insignia</span>
                </button>
                <button type="button" data-type="Institutional Order" class="b-type-card p-3 rounded-xl border border-outline-variant bg-surface-card text-left flex flex-col gap-1 hover:border-navy">
                  <span class="font-title text-xs font-bold text-navy">Institutional Order</span>
                  <span class="text-[11px] text-on-surface-variant">Academy or fleet intake</span>
                </button>
                <button type="button" data-type="Wholesale Enquiry" class="b-type-card p-3 rounded-xl border border-outline-variant bg-surface-card text-left flex flex-col gap-1 hover:border-navy">
                  <span class="font-title text-xs font-bold text-navy">Wholesale Enquiry</span>
                  <span class="text-[11px] text-on-surface-variant">Trade &amp; reseller stock</span>
                </button>
                <button type="button" data-type="Product Availability Enquiry" class="b-type-card p-3 rounded-xl border border-outline-variant bg-surface-card text-left flex flex-col gap-1 hover:border-navy">
                  <span class="font-title text-xs font-bold text-navy">Product Availability</span>
                  <span class="text-[11px] text-on-surface-variant">Stock &amp; lead-time check</span>
                </button>
                <button type="button" data-type="Other" class="b-type-card p-3 rounded-xl border border-outline-variant bg-surface-card text-left flex flex-col gap-1 hover:border-navy">
                  <span class="font-title text-xs font-bold text-navy">Other</span>
                  <span class="text-[11px] text-on-surface-variant">Special uniform request</span>
                </button>
              </div>
            </div>

            <!-- b. Contact Information -->
            <div class="bg-surface-card border border-outline-variant rounded-xl p-5 shadow-sm flex flex-col gap-4">
              <div class="flex items-center justify-between">
                <h2 class="font-headline text-base font-bold text-navy">2. Contact Information</h2>
                <span class="text-[11px] font-semibold text-rating-green">Prefilled from your account</span>
              </div>
              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label for="b-name" class="block text-xs font-semibold text-navy mb-1">Full Name <span class="text-error">*</span></label>
                  <input id="b-name" type="text" value="Capt. Vikramaditya Rao" required class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy focus:border-navy focus:ring-navy">
                </div>
                <div>
                  <label for="b-email" class="block text-xs font-semibold text-navy mb-1">Work / Personal Email <span class="text-error">*</span></label>
                  <input id="b-email" type="email" value="v.rao@maritimefleet.in" required class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy focus:border-navy focus:ring-navy">
                </div>
                <div>
                  <label for="b-mobile" class="block text-xs font-semibold text-navy mb-1">Mobile Number <span class="text-error">*</span></label>
                  <input id="b-mobile" type="tel" value="+91 98201 44510" required class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy focus:border-navy focus:ring-navy">
                </div>
                <div>
                  <label for="b-alt-mobile" class="block text-xs font-semibold text-navy mb-1">Alternate Number (Optional)</label>
                  <input id="b-alt-mobile" type="tel" placeholder="+91" class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy focus:border-navy focus:ring-navy">
                </div>
              </div>
              <div>
                <span class="block text-xs font-semibold text-navy mb-2">Preferred Contact Method</span>
                <div class="flex flex-wrap gap-3 text-xs">
                  <label class="inline-flex items-center gap-2 px-3 py-2 rounded-lg border border-gold bg-gold-soft font-semibold text-navy cursor-pointer">
                    <input type="radio" name="pref-contact" value="Email" checked class="text-gold focus:ring-gold"> Email
                  </label>
                  <label class="inline-flex items-center gap-2 px-3 py-2 rounded-lg border border-outline-variant font-medium text-navy cursor-pointer">
                    <input type="radio" name="pref-contact" value="Phone" class="text-gold focus:ring-gold"> Phone
                  </label>
                  <label class="inline-flex items-center gap-2 px-3 py-2 rounded-lg border border-outline-variant font-medium text-navy cursor-pointer">
                    <input type="radio" name="pref-contact" value="WhatsApp" class="text-gold focus:ring-gold"> WhatsApp
                  </label>
                </div>
              </div>
            </div>

            <!-- c. Organisation Details -->
            <div class="bg-surface-card border border-outline-variant rounded-xl p-5 shadow-sm flex flex-col gap-4">
              <h2 class="font-headline text-base font-bold text-navy">3. Organisation Details</h2>
              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label for="b-org-name" class="block text-xs font-semibold text-navy mb-1">Organisation Name <span id="b-org-opt" class="text-on-surface-variant font-normal">(Optional for individuals)</span></label>
                  <input id="b-org-name" type="text" value="Seaway Maritime Academy" class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy focus:border-navy focus:ring-navy">
                </div>
                <div>
                  <label for="b-org-type" class="block text-xs font-semibold text-navy mb-1">Organisation Type</label>
                  <select id="b-org-type" class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy focus:border-navy focus:ring-navy">
                    <option>Shipping Company</option>
                    <option selected>Maritime Institute</option>
                    <option>Training Academy</option>
                    <option>Uniform Supplier</option>
                    <option>Corporate</option>
                    <option>Individual</option>
                    <option>Other</option>
                  </select>
                </div>
                <div>
                  <label for="b-designation" class="block text-xs font-semibold text-navy mb-1">Designation / Role</label>
                  <input id="b-designation" type="text" value="Fleet Procurement Officer" class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy focus:border-navy focus:ring-navy">
                </div>
                <div>
                  <label for="b-website" class="block text-xs font-semibold text-navy mb-1">Website (Optional)</label>
                  <input id="b-website" type="url" placeholder="https://" class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy focus:border-navy focus:ring-navy">
                </div>
                <div class="col-span-2">
                  <label for="b-gstin" class="block text-xs font-semibold text-navy mb-1">GSTIN (Optional — for GST tax invoice)</label>
                  <input id="b-gstin" type="text" placeholder="e.g., 27AABCS1429B1Z5" class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy uppercase focus:border-navy focus:ring-navy">
                </div>
              </div>
            </div>

            <!-- d. Product Requirements (Numbered Cards + Add/Remove + Total Qty Summary) -->
            <div class="bg-surface-card border border-outline-variant rounded-xl p-5 shadow-sm flex flex-col gap-4">
              <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                  <h2 class="font-headline text-base font-bold text-navy">4. Product Requirements</h2>
                  <p class="text-xs text-on-surface-variant">Add one or more catalogue items or describe products manually.</p>
                </div>
                <span id="d-total-summary" class="px-3 py-1 rounded-full bg-gold-soft text-navy text-xs font-bold tabular-nums">2 Products · 80 Total Units</span>
              </div>

              <div id="product-rows-container" class="flex flex-col gap-4">
                <!-- Product Card #1 -->
                <div class="b-prod-card border border-outline-variant rounded-xl p-4 bg-surface/60 flex flex-col gap-3">
                  <div class="flex items-center justify-between border-b border-outline-variant pb-2">
                    <span class="font-title text-xs font-bold text-navy">Product #1</span>
                    <button type="button" class="b-remove-prod text-xs font-semibold text-error hover:underline">Remove</button>
                  </div>
                  <div class="grid grid-cols-3 gap-3 text-xs">
                    <div>
                      <label class="block font-semibold text-navy mb-1">Category</label>
                      <select class="w-full min-h-[44px] rounded-lg border border-outline-variant text-xs text-navy">
                        <option selected>Epaulettes and Badges</option>
                        <option>Caps and Berets</option>
                        <option>Belts</option>
                        <option>Footwear</option>
                        <option>Uniforms</option>
                      </select>
                    </div>
                    <div>
                      <label class="block font-semibold text-navy mb-1">Service</label>
                      <select class="w-full min-h-[44px] rounded-lg border border-outline-variant text-xs text-navy">
                        <option selected>Merchant Navy</option>
                        <option>Indian Navy</option>
                        <option>Indian Army</option>
                        <option>NCC / Cadet</option>
                      </select>
                    </div>
                    <div>
                      <label class="block font-semibold text-navy mb-1">Product</label>
                      <select class="w-full min-h-[44px] rounded-lg border border-outline-variant text-xs text-navy">
                        <option selected>Merchant Navy Captain Epaulettes</option>
                        <option>Chief Officer Epaulettes</option>
                        <option>Describe manually...</option>
                      </select>
                    </div>
                    <div>
                      <label class="block font-semibold text-navy mb-1">Rank / Variant</label>
                      <input type="text" value="Captain (4 Gold Stripes)" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-2.5 text-xs text-navy">
                    </div>
                    <div>
                      <label class="block font-semibold text-navy mb-1">Colour</label>
                      <input type="text" value="Navy &amp; Gold" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-2.5 text-xs text-navy">
                    </div>
                    <div>
                      <label class="block font-semibold text-navy mb-1">Size / Backing Type</label>
                      <input type="text" value="Standard · Slip-On Rigid" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-2.5 text-xs text-navy">
                    </div>
                    <div>
                      <label class="block font-semibold text-navy mb-1">Quantity <span class="text-error">*</span></label>
                      <input type="number" min="1" value="50" class="b-qty-input w-full min-h-[44px] rounded-lg border border-outline-variant px-2.5 text-xs text-navy tabular-nums">
                    </div>
                    <div>
                      <label class="block font-semibold text-navy mb-1">Unit</label>
                      <select class="w-full min-h-[44px] rounded-lg border border-outline-variant text-xs text-navy">
                        <option selected>Pair</option>
                        <option>Piece</option>
                      </select>
                    </div>
                    <div>
                      <label class="block font-semibold text-navy mb-1">Specifications</label>
                      <input type="text" placeholder="Packaging or thread note" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-2.5 text-xs text-navy">
                    </div>
                  </div>
                </div>

                <!-- Product Card #2 -->
                <div class="b-prod-card border border-outline-variant rounded-xl p-4 bg-surface/60 flex flex-col gap-3">
                  <div class="flex items-center justify-between border-b border-outline-variant pb-2">
                    <span class="font-title text-xs font-bold text-navy">Product #2</span>
                    <button type="button" class="b-remove-prod text-xs font-semibold text-error hover:underline">Remove</button>
                  </div>
                  <div class="grid grid-cols-3 gap-3 text-xs">
                    <div>
                      <label class="block font-semibold text-navy mb-1">Category</label>
                      <select class="w-full min-h-[44px] rounded-lg border border-outline-variant text-xs text-navy">
                        <option>Epaulettes and Badges</option>
                        <option selected>Caps and Berets</option>
                        <option>Belts</option>
                      </select>
                    </div>
                    <div>
                      <label class="block font-semibold text-navy mb-1">Service</label>
                      <select class="w-full min-h-[44px] rounded-lg border border-outline-variant text-xs text-navy">
                        <option selected>Merchant Navy</option>
                        <option>Indian Navy</option>
                      </select>
                    </div>
                    <div>
                      <label class="block font-semibold text-navy mb-1">Product</label>
                      <select class="w-full min-h-[44px] rounded-lg border border-outline-variant text-xs text-navy">
                        <option selected>Merchant Navy Officer Peak Cap</option>
                        <option>Describe manually...</option>
                      </select>
                    </div>
                    <div>
                      <label class="block font-semibold text-navy mb-1">Rank / Variant</label>
                      <input type="text" value="Officer (Gold Leaf Visor)" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-2.5 text-xs text-navy">
                    </div>
                    <div>
                      <label class="block font-semibold text-navy mb-1">Colour</label>
                      <input type="text" value="White &amp; Navy" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-2.5 text-xs text-navy">
                    </div>
                    <div>
                      <label class="block font-semibold text-navy mb-1">Size / Backing Type</label>
                      <input type="text" value="Assorted 56–60 cm" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-2.5 text-xs text-navy">
                    </div>
                    <div>
                      <label class="block font-semibold text-navy mb-1">Quantity <span class="text-error">*</span></label>
                      <input type="number" min="1" value="30" class="b-qty-input w-full min-h-[44px] rounded-lg border border-outline-variant px-2.5 text-xs text-navy tabular-nums">
                    </div>
                    <div>
                      <label class="block font-semibold text-navy mb-1">Unit</label>
                      <select class="w-full min-h-[44px] rounded-lg border border-outline-variant text-xs text-navy">
                        <option>Pair</option>
                        <option selected>Piece</option>
                      </select>
                    </div>
                    <div>
                      <label class="block font-semibold text-navy mb-1">Specifications</label>
                      <input type="text" value="Individual poly sleeve" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-2.5 text-xs text-navy">
                    </div>
                  </div>
                </div>
              </div>

              <button id="add-another-prod" type="button" class="min-h-[44px] px-4 rounded-lg border border-navy text-navy font-title text-xs font-bold inline-flex items-center gap-1.5 self-start hover:bg-surface">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
                <span>Add Another Product</span>
              </button>
            </div>

            <!-- e. Custom Rank Requirements (Shown when Custom Rank Accessories is selected) -->
            <div id="custom-rank-section" class="hidden bg-surface-card border border-gold rounded-xl p-5 shadow-sm flex flex-col gap-4">
              <div class="flex items-center justify-between">
                <h2 class="font-headline text-base font-bold text-navy">Custom Rank Requirements</h2>
                <span class="px-2.5 py-0.5 rounded bg-gold-soft text-navy text-[11px] font-bold">Custom Order</span>
              </div>
              <div class="grid grid-cols-2 gap-4 text-xs">
                <div>
                  <label class="block font-semibold text-navy mb-1">Rank Name <span class="text-error">*</span></label>
                  <input type="text" placeholder="e.g., Fleet Commodore / Senior Cadet" class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
                </div>
                <div>
                  <label class="block font-semibold text-navy mb-1">Service</label>
                  <select class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
                    <option>Merchant Navy</option>
                    <option>Indian Navy</option>
                    <option>Indian Army</option>
                    <option>Institutional / Corporate</option>
                  </select>
                </div>
                <div class="col-span-2">
                  <label class="block font-semibold text-navy mb-1">Stripe or Insignia Description</label>
                  <input type="text" placeholder="Number of stripes, diamond/curl, crest or emblem placement" class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
                </div>
                <div>
                  <label class="block font-semibold text-navy mb-1">Colour</label>
                  <input type="text" placeholder="e.g., Navy base with metallic gold wire" class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
                </div>
                <div>
                  <label class="block font-semibold text-navy mb-1">Dimensions</label>
                  <input type="text" placeholder="e.g., 13 cm × 5.5 cm" class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
                </div>
                <div>
                  <label class="block font-semibold text-navy mb-1">Material Preference</label>
                  <input type="text" placeholder="e.g., Gold bullion wire / woven lace" class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
                </div>
                <div>
                  <label class="block font-semibold text-navy mb-1">Estimated Quantity</label>
                  <input type="number" min="1" placeholder="e.g., 40 pairs" class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
                </div>
                <div class="col-span-2">
                  <label class="block font-semibold text-navy mb-1">Special Instructions &amp; Reference Image</label>
                  <textarea rows="2" placeholder="Describe backing, stitching, or upload reference below" class="w-full rounded-lg border border-outline-variant p-3 text-sm text-navy"></textarea>
                </div>
              </div>
              <p class="text-xs font-medium text-amber bg-amber-soft px-3 py-2 rounded-lg">Custom order feasibility, pricing and delivery dates are subject to confirmation.</p>
            </div>

            <!-- f. Delivery Requirements -->
            <div class="bg-surface-card border border-outline-variant rounded-xl p-5 shadow-sm flex flex-col gap-4">
              <h2 class="font-headline text-base font-bold text-navy">5. Delivery Requirements</h2>
              <div class="grid grid-cols-3 gap-4">
                <div>
                  <label for="b-pin" class="block text-xs font-semibold text-navy mb-1">PIN Code <span class="text-error">*</span></label>
                  <input id="b-pin" type="text" maxlength="6" value="400001" class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy tabular-nums">
                </div>
                <div>
                  <label for="b-city" class="block text-xs font-semibold text-navy mb-1">City</label>
                  <input id="b-city" type="text" value="Mumbai" class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy bg-surface">
                </div>
                <div>
                  <label for="b-state" class="block text-xs font-semibold text-navy mb-1">State</label>
                  <input id="b-state" type="text" value="Maharashtra" class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy bg-surface">
                </div>
                <div>
                  <label for="b-country" class="block text-xs font-semibold text-navy mb-1">Country</label>
                  <input id="b-country" type="text" value="India" readonly class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-on-surface-variant bg-surface">
                </div>
                <div>
                  <label for="b-date" class="block text-xs font-semibold text-navy mb-1">Required By Date (Optional)</label>
                  <input id="b-date" type="date" value="2026-12-28" class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
                </div>
                <div>
                  <label for="b-del-inst" class="block text-xs font-semibold text-navy mb-1">Delivery Instructions (Optional)</label>
                  <input id="b-del-inst" type="text" placeholder="Gate pass / receiving hours" class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
                </div>
              </div>
            </div>

            <!-- g. Budget (Optional, Skippable) -->
            <div class="bg-surface-card border border-outline-variant rounded-xl p-5 shadow-sm flex flex-col gap-3">
              <div class="flex items-center justify-between">
                <h2 class="font-headline text-base font-bold text-navy">6. Estimated Budget (Optional)</h2>
                <span class="text-xs text-on-surface-variant">Skippable</span>
              </div>
              <div class="flex flex-wrap gap-2 text-xs">
                <button type="button" class="b-budget-chip min-h-[40px] px-3.5 rounded-full border border-outline-variant text-navy font-medium">Below ₹5,000</button>
                <button type="button" class="b-budget-chip min-h-[40px] px-3.5 rounded-full border border-outline-variant text-navy font-medium">₹5,000–10,000</button>
                <button type="button" class="b-budget-chip min-h-[40px] px-3.5 rounded-full border border-outline-variant text-navy font-medium">₹10,000–25,000</button>
                <button type="button" class="b-budget-chip min-h-[40px] px-3.5 rounded-full border-2 border-gold bg-gold-soft text-navy font-bold">₹25,000–50,000</button>
                <button type="button" class="b-budget-chip min-h-[40px] px-3.5 rounded-full border border-outline-variant text-navy font-medium">Above ₹50,000</button>
                <button type="button" class="b-budget-chip min-h-[40px] px-3.5 rounded-full border border-outline-variant text-navy font-medium">Not Decided</button>
              </div>
            </div>

            <!-- h. Attachments -->
            <div class="bg-surface-card border border-outline-variant rounded-xl p-5 shadow-sm flex flex-col gap-3">
              <div class="flex items-center justify-between">
                <h2 class="font-headline text-base font-bold text-navy">7. Reference Attachments (Optional)</h2>
                <span class="text-xs text-on-surface-variant">JPG, PNG, WebP, PDF · Max 5 MB each · Max 3 files</span>
              </div>
              <div class="border-2 border-dashed border-outline-variant rounded-xl p-6 text-center bg-surface/50 flex flex-col items-center gap-2">
                <span class="material-symbols-outlined text-navy text-[28px]" aria-hidden="true">cloud_upload</span>
                <p class="text-xs font-semibold text-navy">Drag and drop rank sketches, uniform specs, or PO reference here</p>
                <label class="min-h-[40px] px-4 rounded-lg border border-navy bg-surface-card text-navy text-xs font-bold inline-flex items-center cursor-pointer">
                  <span>Browse Files</span>
                  <input type="file" accept=".jpg,.jpeg,.png,.webp,.pdf" multiple class="sr-only">
                </label>
              </div>
              <!-- Attached File Row with Progress Bar & Remove -->
              <div class="border border-outline-variant rounded-lg p-3 flex items-center justify-between gap-3 bg-surface-card">
                <div class="flex items-center gap-2.5 min-w-0 flex-1">
                  <span class="material-symbols-outlined text-navy text-[20px] shrink-0" aria-hidden="true">description</span>
                  <div class="min-w-0 flex-1">
                    <div class="flex items-center justify-between text-xs">
                      <span class="font-semibold text-navy truncate">cadet_batch_rank_specs.pdf</span>
                      <span class="text-on-surface-variant tabular-nums">1.4 MB · Uploaded</span>
                    </div>
                    <div class="w-full h-1.5 bg-surface rounded-full mt-1.5 overflow-hidden">
                      <div class="h-full bg-rating-green w-full"></div>
                    </div>
                  </div>
                </div>
                <button type="button" aria-label="Remove file" class="text-xs font-semibold text-error hover:underline shrink-0">Remove</button>
              </div>
            </div>

            <!-- i. Tell Us About Your Requirements -->
            <div class="bg-surface-card border border-outline-variant rounded-xl p-5 shadow-sm flex flex-col gap-2">
              <div class="flex items-center justify-between">
                <label for="b-notes" class="font-headline text-base font-bold text-navy">8. Tell Us About Your Requirements</label>
                <span id="b-char-count" class="text-xs text-on-surface-variant tabular-nums">74 / 1000</span>
              </div>
              <textarea id="b-notes" rows="4" maxlength="1000" class="w-full rounded-lg border border-outline-variant p-3 text-sm text-navy focus:border-navy focus:ring-navy">Require individual poly-bag packaging with size labels for Cadet Intake 2027.</textarea>
            </div>

            <!-- k & l. Consent & Submit -->
            <div class="bg-surface-card border border-outline-variant rounded-xl p-5 shadow-sm flex flex-col gap-3">
              <label class="flex items-start gap-2.5 text-xs text-navy cursor-pointer">
                <input id="b-consent-req" type="checkbox" checked class="mt-0.5 rounded border-outline-variant text-gold focus:ring-gold">
                <span>I agree to the <a href="privacy-policy.php" class="font-bold underline">Privacy Policy</a> and understand that RR Enterprises may contact me regarding this enquiry. <span class="text-error">*</span></span>
              </label>
              <label class="flex items-start gap-2.5 text-xs text-on-surface-variant cursor-pointer">
                <input id="b-consent-mkt" type="checkbox" class="mt-0.5 rounded border-outline-variant text-gold focus:ring-gold">
                <span>Send me updates on bulk uniform restocks and seasonal offers (optional).</span>
              </label>

              <div class="pt-2 flex items-center justify-between gap-4">
                <p class="text-xs text-on-surface-variant">Final pricing and delivery details will be provided after reviewing your requirements.</p>
                <button id="b-submit-btn" type="submit" class="min-h-[48px] px-7 rounded-lg bg-gold text-on-gold font-title text-sm font-bold shrink-0 hover:opacity-95">Submit Bulk Enquiry</button>
              </div>
            </div>
          </form>

          <!-- RIGHT COLUMN (35% -> 4 cols): Sticky Enquiry Summary + How It Works + Support -->
          <aside class="col-span-4 sticky top-28 flex flex-col gap-4">
            <!-- j. Enquiry Summary Card -->
            <div class="bg-surface-card border border-outline-variant rounded-xl p-5 shadow-sm flex flex-col gap-3">
              <div class="flex items-center justify-between border-b border-outline-variant pb-2.5">
                <h2 class="font-headline text-base font-bold text-navy">Enquiry Summary</h2>
                <span class="px-2 py-0.5 rounded bg-gold-soft text-navy text-[11px] font-bold">Draft</span>
              </div>
              <dl class="flex flex-col gap-2 text-xs">
                <div class="flex justify-between gap-2">
                  <dt class="text-on-surface-variant">Enquiry Type</dt>
                  <dd id="sum-type" class="font-semibold text-navy text-right">Bulk Product Order</dd>
                </div>
                <div class="flex justify-between gap-2">
                  <dt class="text-on-surface-variant">Organisation</dt>
                  <dd class="font-semibold text-navy text-right">Seaway Maritime Academy</dd>
                </div>
                <div class="flex justify-between gap-2">
                  <dt class="text-on-surface-variant">Products</dt>
                  <dd id="sum-prods" class="font-semibold text-navy text-right tabular-nums">2 items (80 units)</dd>
                </div>
                <div class="flex justify-between gap-2">
                  <dt class="text-on-surface-variant">Delivery Location</dt>
                  <dd class="font-semibold text-navy text-right">Mumbai, MH (400001)</dd>
                </div>
                <div class="flex justify-between gap-2">
                  <dt class="text-on-surface-variant">Required Date</dt>
                  <dd class="font-semibold text-navy text-right tabular-nums">28 Dec 2026</dd>
                </div>
                <div class="flex justify-between gap-2">
                  <dt class="text-on-surface-variant">Attachments</dt>
                  <dd class="font-semibold text-navy text-right tabular-nums">1 file (PDF)</dd>
                </div>
              </dl>
              <div class="border-t border-outline-variant pt-3 text-[11px] text-on-surface-variant bg-surface rounded-lg p-3">
                Final pricing and delivery details will be provided after reviewing your requirements.
              </div>
            </div>

            <!-- Direct Support Card -->
            <div class="bg-surface-card border border-outline-variant rounded-xl p-5 shadow-sm flex flex-col gap-3">
              <h3 class="font-headline text-sm font-bold text-navy">Need Assistance?</h3>
              <p class="text-xs text-on-surface-variant">Speak with our B2B desk for sizing matrices or custom insignia guidance.</p>
              <a href="https://wa.me/919999999999" target="_blank" rel="noopener noreferrer" class="min-h-[44px] w-full rounded-lg bg-whatsapp text-on-whatsapp font-title text-xs font-bold flex items-center justify-center gap-1.5">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chat</span>
                <span>WhatsApp B2B Desk</span>
              </a>
              <div class="text-xs text-on-surface-variant flex flex-col gap-1 pt-1">
                <span><strong class="text-navy">Phone:</strong> +91 99999 99999</span>
                <span><strong class="text-navy">Email:</strong> bulk@rrenterprises.in</span>
                <span><strong class="text-navy">Hours:</strong> Mon–Sat, 9:30 AM – 6:30 PM IST</span>
              </div>
            </div>
          </aside>
        </div>
      </section>

      <!-- VIEW: SUCCESS STATE -->
      <section id="view-success" class="hidden max-w-3xl mx-auto w-full px-6">
        <div class="bg-surface-card border border-outline-variant rounded-2xl p-8 shadow-sm flex flex-col items-center text-center gap-4">
          <div class="w-16 h-16 rounded-full bg-rating-green text-on-rating-green flex items-center justify-center">
            <span class="material-symbols-outlined text-[36px]" aria-hidden="true">check_circle</span>
          </div>
          <h2 class="font-headline text-2xl font-bold text-navy">Enquiry Submitted Successfully</h2>
          <p class="text-sm text-on-surface-variant">Our team has received your bulk enquiry and will prepare a formal quotation after reviewing specifications.</p>

          <div class="w-full bg-surface border border-outline-variant rounded-xl p-4 grid grid-cols-2 gap-3 text-left text-xs">
            <div><span class="text-on-surface-variant block">Reference Number</span><strong class="text-navy text-sm tabular-nums">RR-BULK-2026-00125</strong></div>
            <div><span class="text-on-surface-variant block">Submitted Date</span><strong class="text-navy text-sm tabular-nums">06 Dec 2026</strong></div>
            <div><span class="text-on-surface-variant block">Status</span><span class="inline-block px-2 py-0.5 rounded bg-gold-soft text-navy font-bold">Submitted</span></div>
            <div><span class="text-on-surface-variant block">Confirmation Email</span><span class="font-semibold text-rating-green">Sent to v.rao@maritimefleet.in</span></div>
          </div>

          <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
            <button type="button" class="b-goto-track min-h-[48px] px-6 rounded-lg bg-gold text-on-gold font-title text-sm font-bold">Track Enquiry</button>
            <a href="shop.php" class="min-h-[48px] px-6 rounded-lg border border-navy text-navy font-title text-sm font-bold inline-flex items-center">Continue Shopping</a>
            <a href="contact.php" class="min-h-[48px] px-5 rounded-lg border border-outline-variant text-navy font-title text-sm font-semibold inline-flex items-center">Contact Support</a>
          </div>
        </div>
      </section>

      <!-- VIEW: TRACK ENQUIRY & 6-BOX EMAIL OTP -->
      <section id="view-track" class="hidden max-w-5xl mx-auto w-full px-6 flex flex-col gap-6">
        <div class="grid grid-cols-12 gap-6">
          <!-- Guest Lookup + 6-Box OTP -->
          <div class="col-span-5 bg-surface-card border border-outline-variant rounded-xl p-5 shadow-sm flex flex-col gap-4">
            <h2 class="font-headline text-base font-bold text-navy">Track Bulk Enquiry (Guest)</h2>
            <div class="flex flex-col gap-3 text-xs">
              <div>
                <label class="block font-semibold text-navy mb-1">Reference Number</label>
                <input type="text" value="RR-BULK-2026-00125" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3 text-xs text-navy tabular-nums">
              </div>
              <div>
                <label class="block font-semibold text-navy mb-1">Registered Email</label>
                <input type="email" value="v.rao@maritimefleet.in" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3 text-xs text-navy">
              </div>
              <div class="border-t border-outline-variant pt-3 flex flex-col gap-2">
                <div class="flex items-center justify-between">
                  <span class="font-bold text-navy">Enter 6-Digit Email OTP</span>
                  <span class="text-[11px] font-semibold text-amber">Attempts remaining: 2 of 3</span>
                </div>
                <div class="grid grid-cols-6 gap-2">
                  <input type="text" maxlength="1" value="4" aria-label="OTP digit 1" class="h-11 text-center font-bold text-navy rounded-lg border border-navy">
                  <input type="text" maxlength="1" value="8" aria-label="OTP digit 2" class="h-11 text-center font-bold text-navy rounded-lg border border-navy">
                  <input type="text" maxlength="1" value="2" aria-label="OTP digit 3" class="h-11 text-center font-bold text-navy rounded-lg border border-navy">
                  <input type="text" maxlength="1" value="9" aria-label="OTP digit 4" class="h-11 text-center font-bold text-navy rounded-lg border border-navy">
                  <input type="text" maxlength="1" value aria-label="OTP digit 5" class="h-11 text-center font-bold text-navy rounded-lg border border-outline-variant">
                  <input type="text" maxlength="1" value aria-label="OTP digit 6" class="h-11 text-center font-bold text-navy rounded-lg border border-outline-variant">
                </div>
                <button type="button" class="min-h-[44px] rounded-lg bg-gold text-on-gold font-title text-xs font-bold mt-1">Verify &amp; View Status</button>
              </div>
            </div>
          </div>

          <!-- Status Chips & Timeline -->
          <div class="col-span-7 bg-surface-card border border-outline-variant rounded-xl p-5 shadow-sm flex flex-col gap-4">
            <div class="flex items-center justify-between">
              <div>
                <h2 class="font-headline text-base font-bold text-navy">RR-BULK-2026-00125</h2>
                <p class="text-xs text-on-surface-variant">Seaway Maritime Academy · 80 units</p>
              </div>
              <button type="button" class="b-goto-quote min-h-[40px] px-4 rounded-lg bg-navy text-on-navy text-xs font-bold">View Quotation</button>
            </div>

            <div class="flex flex-wrap gap-1.5 text-[11px]">
              <span class="px-2.5 py-1 rounded-full bg-rating-green text-on-rating-green font-semibold">Submitted · 06 Dec</span>
              <span class="px-2.5 py-1 rounded-full bg-rating-green text-on-rating-green font-semibold">Under Review · 06 Dec</span>
              <span class="px-2.5 py-1 rounded-full bg-gold-soft border border-gold text-navy font-bold">Quotation Sent · 07 Dec</span>
              <span class="px-2.5 py-1 rounded-full bg-surface text-on-surface-variant">Additional Info Required</span>
              <span class="px-2.5 py-1 rounded-full bg-surface text-on-surface-variant">Quotation Prepared</span>
              <span class="px-2.5 py-1 rounded-full bg-surface text-on-surface-variant">Customer Accepted</span>
              <span class="px-2.5 py-1 rounded-full bg-surface text-on-surface-variant">Customer Declined</span>
              <span class="px-2.5 py-1 rounded-full bg-surface text-on-surface-variant">Converted to Order</span>
              <span class="px-2.5 py-1 rounded-full bg-surface text-on-surface-variant">Closed</span>
            </div>
          </div>
        </div>
      </section>

      <!-- VIEW: QUOTATION PREVIEW -->
      <section id="view-quote" class="hidden max-w-5xl mx-auto w-full px-6">
        <div class="bg-surface-card border border-outline-variant rounded-2xl p-6 shadow-sm flex flex-col gap-5">
          <div class="flex flex-wrap items-start justify-between gap-4 border-b border-outline-variant pb-4">
            <div>
              <span class="px-2.5 py-0.5 rounded bg-gold-soft text-navy text-xs font-bold">Quotation Sent</span>
              <h2 class="font-headline text-xl font-bold text-navy mt-1">Quotation #QT-2026-0418</h2>
              <p class="text-xs text-on-surface-variant">Ref: RR-BULK-2026-00125 · Date: 07 Dec 2026 · Valid Until: 21 Dec 2026</p>
            </div>
            <button type="button" class="min-h-[44px] px-4 rounded-lg border border-navy text-navy text-xs font-bold inline-flex items-center gap-1.5">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">download</span>
              <span>Download Quotation PDF</span>
            </button>
          </div>

          <div class="overflow-hidden rounded-xl border border-outline-variant">
            <table class="w-full text-left text-xs">
              <thead class="bg-navy text-on-navy">
                <tr>
                  <th class="px-4 py-2.5">Item Description</th>
                  <th class="px-4 py-2.5 text-right">Approved Qty</th>
                  <th class="px-4 py-2.5 text-right">Unit Price</th>
                  <th class="px-4 py-2.5 text-right">Discount</th>
                  <th class="px-4 py-2.5 text-right">Line Total</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline-variant tabular-nums">
                <tr>
                  <td class="px-4 py-3 font-semibold text-navy">Merchant Navy Captain Epaulettes (Slip-On Rigid)</td>
                  <td class="px-4 py-3 text-right">50 Pairs</td>
                  <td class="px-4 py-3 text-right">₹1,279</td>
                  <td class="px-4 py-3 text-right text-rating-green font-semibold">-8%</td>
                  <td class="px-4 py-3 text-right font-bold text-navy">₹58,834</td>
                </tr>
                <tr>
                  <td class="px-4 py-3 font-semibold text-navy">Merchant Navy Officer Peak Cap (56–60 cm)</td>
                  <td class="px-4 py-3 text-right">30 Pieces</td>
                  <td class="px-4 py-3 text-right">₹1,450</td>
                  <td class="px-4 py-3 text-right text-rating-green font-semibold">-8%</td>
                  <td class="px-4 py-3 text-right font-bold text-navy">₹40,020</td>
                </tr>
              </tbody>
            </table>
          </div>

          <div class="grid grid-cols-12 gap-6 items-start">
            <div class="col-span-7 bg-surface rounded-xl p-4 text-xs text-on-surface-variant flex flex-col gap-1.5">
              <p class="font-bold text-navy">Payment &amp; Delivery Terms</p>
              <p>Dispatch within 7–10 working days of quotation acceptance and advance confirmation. Accepting this quotation does not charge your account automatically.</p>
            </div>
            <div class="col-span-5 bg-surface rounded-xl p-4 text-xs flex flex-col gap-1.5 tabular-nums">
              <div class="flex justify-between"><span class="text-on-surface-variant">Subtotal</span><span class="font-semibold text-navy">₹98,854</span></div>
              <div class="flex justify-between"><span class="text-on-surface-variant">Shipping (Insured)</span><span class="font-semibold text-navy">₹1,200</span></div>
              <div class="flex justify-between"><span class="text-on-surface-variant">CGST (6%) + SGST (6%)</span><span class="font-semibold text-navy">₹12,006</span></div>
              <div class="flex justify-between border-t border-outline-variant pt-2 text-sm font-bold text-navy"><span>Total Quotation</span><span>₹1,12,060</span></div>
            </div>
          </div>

          <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
            <div class="flex flex-wrap gap-2">
              <button type="button" class="min-h-[48px] px-6 rounded-lg bg-gold text-on-gold font-title text-sm font-bold">Accept Quotation</button>
              <button type="button" class="min-h-[48px] px-5 rounded-lg border border-navy text-navy font-title text-sm font-bold">Request Changes</button>
              <button type="button" class="min-h-[48px] px-5 rounded-lg border border-error text-error font-title text-sm font-bold">Decline</button>
            </div>
            <a href="contact.php" class="text-xs font-bold text-navy underline">Contact Support</a>
          </div>
        </div>
      </section>

      <!-- VIEW: ERROR STATES -->
      <section id="view-errors" class="hidden max-w-5xl mx-auto w-full px-6 flex flex-col gap-4">
        <div class="bg-surface-card border border-error rounded-xl p-5 flex items-start gap-3">
          <span class="material-symbols-outlined text-error text-[24px] shrink-0" aria-hidden="true">error</span>
          <div class="flex flex-col gap-1 text-xs">
            <h2 class="font-headline text-base font-bold text-navy">Please review the highlighted issues</h2>
            <ul class="list-disc pl-4 text-error font-medium flex flex-col gap-0.5">
              <li>Mobile Number is required and must be a valid 10-digit Indian mobile number.</li>
              <li>PIN Code must be 6 digits.</li>
              <li>Attachment &#34;sketch.exe&#34; is unsupported (JPG, PNG, WebP, PDF only; max 5 MB).</li>
            </ul>
          </div>
        </div>
        <div class="grid grid-cols-3 gap-4 text-xs">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-1.5">
            <span class="font-bold text-error">Duplicate Submission</span>
            <p class="text-on-surface-variant">An identical enquiry was just submitted. Please wait before resubmitting.</p>
          </div>
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-1.5">
            <span class="font-bold text-amber">Expired Quotation</span>
            <p class="text-on-surface-variant">Quotation #QT-2026-0301 expired on 20 Nov 2026. Request a refreshed quote.</p>
          </div>
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-1.5">
            <span class="font-bold text-navy">Network / Tracking Error</span>
            <p class="text-on-surface-variant">Could not verify reference number. Check your connection and retry.</p>
          </div>
        </div>
      </section>

      <!-- 8. How It Works (4 Steps Horizontal on Desktop) -->
      <section class="max-w-7xl mx-auto w-full px-6 flex flex-col gap-4">
        <h2 class="font-headline text-xl font-bold text-navy">How Bulk Ordering Works</h2>
        <div class="grid grid-cols-4 gap-4">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2 shadow-sm">
            <span class="w-8 h-8 rounded-full bg-navy text-gold font-headline text-sm font-bold flex items-center justify-center">1</span>
            <h3 class="font-title text-sm font-bold text-navy">Submit Requirements</h3>
            <p class="text-xs text-on-surface-variant">Share catalogue items or custom rank specifications and delivery PIN.</p>
          </div>
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2 shadow-sm">
            <span class="w-8 h-8 rounded-full bg-navy text-gold font-headline text-sm font-bold flex items-center justify-center">2</span>
            <h3 class="font-title text-sm font-bold text-navy">We Review</h3>
            <p class="text-xs text-on-surface-variant">Our B2B team checks stock, feasibility, sizing, and wholesale tiers.</p>
          </div>
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2 shadow-sm">
            <span class="w-8 h-8 rounded-full bg-navy text-gold font-headline text-sm font-bold flex items-center justify-center">3</span>
            <h3 class="font-title text-sm font-bold text-navy">Receive Quotation</h3>
            <p class="text-xs text-on-surface-variant">Get an itemised GST quotation with lead time and shipping breakup.</p>
          </div>
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2 shadow-sm">
            <span class="w-8 h-8 rounded-full bg-navy text-gold font-headline text-sm font-bold flex items-center justify-center">4</span>
            <h3 class="font-title text-sm font-bold text-navy">Confirm Order</h3>
            <p class="text-xs text-on-surface-variant">Accept the quotation online and coordinate dispatch with our desk.</p>
          </div>
        </div>
      </section>

      <!-- 9. FAQ Accordion & 10. Contact Card -->
      <section id="contact-team-section" class="max-w-7xl mx-auto w-full px-6 grid grid-cols-12 gap-6 items-start">
        <div class="col-span-8 bg-surface-card border border-outline-variant rounded-xl p-5 shadow-sm flex flex-col gap-3">
          <h2 class="font-headline text-lg font-bold text-navy">Frequently Asked Questions</h2>
          <div class="divide-y divide-outline-variant text-xs">
            <details open class="py-2.5">
              <summary class="font-title font-bold text-navy cursor-pointer">What is the minimum quantity for a bulk order?</summary>
              <p class="text-on-surface-variant mt-1.5">Bulk quotations typically start at 10 units per item or combined institutional sets, depending on the product category.</p>
            </details>
            <details class="py-2.5">
              <summary class="font-title font-bold text-navy cursor-pointer">Can I request custom rank epaulettes or insignia?</summary>
              <p class="text-on-surface-variant mt-1.5">Yes. Select &#34;Custom Rank Accessories&#34; in the enquiry form and attach reference sketches or specifications for feasibility review.</p>
            </details>
            <details class="py-2.5">
              <summary class="font-title font-bold text-navy cursor-pointer">Can I include multiple products in one enquiry?</summary>
              <p class="text-on-surface-variant mt-1.5">Yes, use &#34;Add Another Product&#34; to list caps, epaulettes, belts, and footwear together in a single quotation request.</p>
            </details>
            <details class="py-2.5">
              <summary class="font-title font-bold text-navy cursor-pointer">How will I receive my quotation and can I change requirements?</summary>
              <p class="text-on-surface-variant mt-1.5">Quotations are sent to your registered email and appear in Track Enquiry, where you can also request changes before accepting.</p>
            </details>
            <details class="py-2.5">
              <summary class="font-title font-bold text-navy cursor-pointer">Are shipping charges, GST, and payment terms included?</summary>
              <p class="text-on-surface-variant mt-1.5">Every formal quotation includes itemised unit prices, applicable discounts, shipping charges, CGST/SGST or IGST breakup, and payment methods.</p>
            </details>
            <details class="py-2.5">
              <summary class="font-title font-bold text-navy cursor-pointer">How do I track an existing bulk enquiry?</summary>
              <p class="text-on-surface-variant mt-1.5">Logged-in users can view all enquiries in their account, and guests can track using their reference number, email, and 6-digit OTP.</p>
            </details>
          </div>
        </div>

        <div class="col-span-4 bg-navy text-on-navy rounded-xl p-6 shadow-sm flex flex-col gap-3">
          <h2 class="font-headline text-lg font-bold text-gold">Contact Our B2B Team</h2>
          <p class="text-xs text-on-navy/85">Direct support for shipping companies, academies, and institutional buyers.</p>
          <div class="flex flex-col gap-2 text-xs pt-1">
            <div class="flex items-center gap-2"><span class="material-symbols-outlined text-gold text-[18px]">mail</span><span>bulk@rrenterprises.in</span></div>
            <div class="flex items-center gap-2"><span class="material-symbols-outlined text-gold text-[18px]">call</span><span>+91 99999 99999</span></div>
            <div class="flex items-center gap-2"><span class="material-symbols-outlined text-gold text-[18px]">schedule</span><span>Mon–Sat, 9:30 AM – 6:30 PM IST</span></div>
          </div>
          <a href="https://wa.me/919999999999" target="_blank" rel="noopener noreferrer" class="min-h-[44px] rounded-lg bg-whatsapp text-on-whatsapp font-title text-xs font-bold flex items-center justify-center gap-1.5 mt-2">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chat</span>
            <span>Chat on WhatsApp</span>
          </a>
        </div>
      </section>
    </main>

    <!-- Full Desktop Navy Footer -->
    <?php include __DIR__ . '/includes/storefront/footer-desktop-2.php'; ?>

  </div>

  <script>
    (function () {
      const views = {
        form: document.getElementById('view-form'),
        success: document.getElementById('view-success'),
        track: document.getElementById('view-track'),
        quote: document.getElementById('view-quote'),
        errors: document.getElementById('view-errors')
      };

      function showView(v) {
        Object.keys(views).forEach((k) => views[k].classList.toggle('hidden', k !== v));
        document.querySelectorAll('.b-view-btn').forEach((b) => {
          const act = b.dataset.view === v;
          b.classList.toggle('bg-navy', act);
          b.classList.toggle('text-on-navy', act);
          b.classList.toggle('bg-surface-card', !act);
          b.classList.toggle('text-navy', !act);
        });
      }

      document.querySelectorAll('.b-view-btn').forEach((b) => b.addEventListener('click', () => showView(b.dataset.view)));
      document.querySelector('.b-goto-track').addEventListener('click', () => showView('track'));
      document.querySelector('.b-goto-quote').addEventListener('click', () => showView('quote'));

      document.querySelectorAll('.b-type-card').forEach((card) => {
        card.addEventListener('click', () => {
          document.querySelectorAll('.b-type-card').forEach((c) => {
            c.classList.remove('border-2', 'border-gold', 'bg-gold-soft');
            c.classList.add('border', 'border-outline-variant', 'bg-surface-card');
          });
          card.classList.remove('border', 'border-outline-variant', 'bg-surface-card');
          card.classList.add('border-2', 'border-gold', 'bg-gold-soft');
          const t = card.dataset.type;
          document.getElementById('sum-type').textContent = t;
          document.getElementById('custom-rank-section').classList.toggle('hidden', t !== 'Custom Rank Accessories');
        });
      });

      const notes = document.getElementById('b-notes');
      const count = document.getElementById('b-char-count');
      notes.addEventListener('input', () => { count.textContent = notes.value.length + ' / 1000'; });

      document.getElementById('bulk-enquiry-form').addEventListener('submit', (e) => {
        e.preventDefault();
        showView('success');
      });
    })();
  </script>


</body></html>