<?php $pageTitle = 'Bulk Orders &amp; Custom Uniform Accessories — RR Enterprises'; ?>
<?php include __DIR__ . '/includes/storefront/head-shared-1.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-24 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">

    <!-- Compact Mobile Header -->
    <?php include __DIR__ . '/includes/storefront/header-mobile-1.php'; ?>


    <!-- Mobile Navigation Drawer (Bulk Orders Highlighted) -->
    <div id="mobile-drawer" class="hidden fixed inset-0 z-50" role="dialog" aria-modal="true" aria-label="Site navigation">
      <div id="mobile-drawer-backdrop" class="fixed inset-0 bg-navy/60"></div>
      <nav class="relative w-72 max-w-[85vw] min-h-[884px] bg-surface-card text-navy p-4 flex flex-col justify-between shadow-xl overflow-y-auto" data-stitch-vh="min-h-[884px]===min-h-screen">
        <div class="flex flex-col gap-3">
          <div class="flex items-center justify-between border-b border-outline-variant pb-3">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-9 w-auto object-contain rounded">
            <button id="mobile-menu-close" type="button" aria-label="Close navigation menu" class="w-11 h-11 inline-flex items-center justify-center rounded-full hover:bg-surface">
              <span class="material-symbols-outlined text-[22px]" aria-hidden="true">close</span>
            </button>
          </div>
          <ul class="flex flex-col gap-1">
            <li><a href="shop.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Shop All</a></li>
            <li><a href="category.php?slug=uniforms" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Uniforms</a></li>
            <li><a href="category.php?slug=caps-berets" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Caps and Berets</a></li>
            <li><a href="category.php?slug=belts" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Belts</a></li>
            <li><a href="category.php?slug=epaulettes" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Epaulettes and Badges</a></li>
            <li><a href="category.php?slug=shoes" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Footwear</a></li>
            <li><a href="shop.php?cat=accessories" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Accessories</a></li>
            <li><a href="bulk-order.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold font-title text-[14px] font-bold">Bulk Orders</a></li>
            <li><a href="offers.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Offers</a></li>
            <li><a href="track_order.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Track Order</a></li>
          </ul>
        </div>
      </nav>
    </div>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col gap-4 pt-3">

      <!-- Breadcrumb + View Switcher -->
      <section class="px-3 flex flex-col gap-2">
        <nav aria-label="Breadcrumb" class="flex items-center gap-1 text-[11px] text-on-surface-variant">
          <a href="index.php" class="hover:text-navy">Home</a>
          <span class="material-symbols-outlined text-[13px]" aria-hidden="true">chevron_right</span>
          <span class="text-navy font-semibold" aria-current="page">Bulk Orders</span>
        </nav>

        <div class="flex items-center gap-1.5 overflow-x-auto pb-1 text-[11px]">
          <button type="button" data-view="form" class="mb-view-btn min-h-8 px-2.5 rounded-full bg-navy text-on-navy font-semibold shrink-0">Form</button>
          <button type="button" data-view="success" class="mb-view-btn min-h-8 px-2.5 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold shrink-0">Success</button>
          <button type="button" data-view="track" class="mb-view-btn min-h-8 px-2.5 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold shrink-0">Track &amp; OTP</button>
          <button type="button" data-view="quote" class="mb-view-btn min-h-8 px-2.5 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold shrink-0">Quotation</button>
          <button type="button" data-view="errors" class="mb-view-btn min-h-8 px-2.5 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold shrink-0">Errors</button>
        </div>
      </section>

      <!-- 1. Hero (Navy with Gold Accents + Photo) -->
      <section class="px-3">
        <div class="bg-navy text-on-navy rounded-xl overflow-hidden border border-gold/30 shadow-sm">
          <div class="relative h-36 bg-navy-light">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrAMLcAMuFE6A7ScTJG5s8k6kx5LbctbYJ1kCmvl753LbTXh8hUbIhf9K5wh4SU4A7vqPby8qbGgpXVPd7lMH-YlrAIoIRX9kPOlCq3u-gFkYQ8mN-GXKyIAuB5S1ddGmEClGH6FppyVk2thN1f6FmQE21EDgOXoxCKe1EM5Xcz2P1Ap29sVfRVQTh6AcjZ-3FzQpybwJcj-pnfFH03pXnASJdW_u04_cc-cORKBFiKN_DL3VxZCY0ukKWas" alt="Naval uniform accessories, epaulettes, and caps" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-navy/35"></div>
            <span class="absolute top-2.5 left-2.5 px-2.5 py-0.5 rounded-full bg-navy/90 text-gold text-[10px] font-bold">B2B &amp; Institutional</span>
          </div>
          <div class="p-4 flex flex-col gap-2.5">
            <h1 class="font-headline text-[18px] font-bold text-on-navy leading-snug">Bulk Orders and Custom Uniform Accessories</h1>
            <p class="text-[12px] text-on-navy/85 leading-relaxed">Request a personalised quotation for your organisation&#39;s uniform accessory requirements.</p>
            <div class="grid grid-cols-2 gap-2 pt-1">
              <a href="#m-bulk-form" class="min-h-[44px] rounded-lg bg-gold text-on-gold font-title text-[12px] font-bold flex items-center justify-center text-center px-2">Request a Quotation</a>
              <a href="#m-contact-card" class="min-h-[44px] rounded-lg border border-gold text-gold font-title text-[12px] font-bold flex items-center justify-center text-center px-2">Contact Our Team</a>
            </div>
          </div>
        </div>
      </section>

      <!-- 2. Solutions for Your Organisation (6 Cards, 2-Col) -->
      <section class="px-3 flex flex-col gap-2.5">
        <h2 class="font-headline text-[15px] font-bold text-navy">Solutions for Your Organisation</h2>
        <div class="grid grid-cols-2 gap-2">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-1.5">
            <span class="material-symbols-outlined text-navy text-[20px]" aria-hidden="true">directions_boat</span>
            <h3 class="font-title text-[12px] font-bold text-navy">Shipping Companies</h3>
            <p class="text-[11px] text-on-surface-variant leading-snug">Fleet epaulettes &amp; caps.</p>
          </div>
          <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-1.5">
            <span class="material-symbols-outlined text-navy text-[20px]" aria-hidden="true">school</span>
            <h3 class="font-title text-[12px] font-bold text-navy">Maritime Institutes</h3>
            <p class="text-[11px] text-on-surface-variant leading-snug">Batch cadet uniform kits.</p>
          </div>
          <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-1.5">
            <span class="material-symbols-outlined text-navy text-[20px]" aria-hidden="true">military_tech</span>
            <h3 class="font-title text-[12px] font-bold text-navy">Training Academies</h3>
            <p class="text-[11px] text-on-surface-variant leading-snug">Intake sizing &amp; dispatch.</p>
          </div>
          <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-1.5">
            <span class="material-symbols-outlined text-navy text-[20px]" aria-hidden="true">storefront</span>
            <h3 class="font-title text-[12px] font-bold text-navy">Uniform Suppliers</h3>
            <p class="text-[11px] text-on-surface-variant leading-snug">Wholesale stock supply.</p>
          </div>
          <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-1.5">
            <span class="material-symbols-outlined text-navy text-[20px]" aria-hidden="true">apartment</span>
            <h3 class="font-title text-[12px] font-bold text-navy">Corporate Organisations</h3>
            <p class="text-[11px] text-on-surface-variant leading-snug">Custom insignia &amp; belts.</p>
          </div>
          <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-1.5">
            <span class="material-symbols-outlined text-navy text-[20px]" aria-hidden="true">groups</span>
            <h3 class="font-title text-[12px] font-bold text-navy">Individual Bulk Buyers</h3>
            <p class="text-[11px] text-on-surface-variant leading-snug">Multi-unit crew orders.</p>
          </div>
        </div>
      </section>

      <!-- 3. Benefits & Wholesale Slab Info -->
      <section class="px-3 flex flex-col gap-2.5">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex flex-col gap-2.5">
          <div class="grid grid-cols-2 gap-2 text-[11px] font-semibold text-navy">
            <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-gold-dark text-[15px]">request_quote</span>Personalised Quotations</span>
            <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-gold-dark text-[15px]">inventory</span>Bulk Quantity Enquiries</span>
            <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-gold-dark text-[15px]">design_services</span>Custom Rank Requests</span>
            <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-gold-dark text-[15px]">support_agent</span>Dedicated Support</span>
            <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-gold-dark text-[15px]">tune</span>Variant Assistance</span>
            <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-gold-dark text-[15px]">event_available</span>Delivery Planning</span>
          </div>

          <div class="border-t border-outline-variant pt-2.5">
            <p class="font-title text-[11px] font-bold text-navy uppercase mb-1.5">Indicative Wholesale Slabs</p>
            <div class="grid grid-cols-3 gap-1.5 text-center text-[11px] tabular-nums">
              <div class="bg-surface rounded-lg p-2">
                <span class="block font-bold text-navy">10–49</span>
                <span class="text-on-surface-variant">Up to 8% off</span>
              </div>
              <div class="bg-surface rounded-lg p-2">
                <span class="block font-bold text-navy">50–99</span>
                <span class="text-on-surface-variant">Up to 14% off</span>
              </div>
              <div class="bg-surface rounded-lg p-2">
                <span class="block font-bold text-navy">100+</span>
                <span class="text-on-surface-variant">Custom slab</span>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- VIEW: ENQUIRY FORM -->
      <section id="m-view-form" class="px-3 flex flex-col gap-3">
        <form id="m-bulk-form" class="flex flex-col gap-3" novalidate>

          <!-- a. Enquiry Type -->
          <div id="m-bulk-form-top" class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex flex-col gap-2.5">
            <h2 class="font-headline text-[14px] font-bold text-navy">1. Enquiry Type</h2>
            <div class="grid grid-cols-2 gap-2 text-left">
              <button type="button" data-type="Bulk Product Order" class="mb-type-card p-2.5 rounded-lg border-2 border-gold bg-gold-soft flex flex-col gap-0.5">
                <span class="font-title text-[12px] font-bold text-navy">Bulk Product Order</span>
                <span class="text-[10px] text-on-surface-variant">Catalogue volume</span>
              </button>
              <button type="button" data-type="Custom Rank Accessories" class="mb-type-card p-2.5 rounded-lg border border-outline-variant bg-surface-card flex flex-col gap-0.5">
                <span class="font-title text-[12px] font-bold text-navy">Custom Rank</span>
                <span class="text-[10px] text-on-surface-variant">Bespoke insignia</span>
              </button>
              <button type="button" data-type="Institutional Order" class="mb-type-card p-2.5 rounded-lg border border-outline-variant bg-surface-card flex flex-col gap-0.5">
                <span class="font-title text-[12px] font-bold text-navy">Institutional</span>
                <span class="text-[10px] text-on-surface-variant">Academy intake</span>
              </button>
              <button type="button" data-type="Wholesale Enquiry" class="mb-type-card p-2.5 rounded-lg border border-outline-variant bg-surface-card flex flex-col gap-0.5">
                <span class="font-title text-[12px] font-bold text-navy">Wholesale</span>
                <span class="text-[10px] text-on-surface-variant">Trade stock</span>
              </button>
              <button type="button" data-type="Product Availability Enquiry" class="mb-type-card p-2.5 rounded-lg border border-outline-variant bg-surface-card flex flex-col gap-0.5">
                <span class="font-title text-[12px] font-bold text-navy">Availability</span>
                <span class="text-[10px] text-on-surface-variant">Lead-time check</span>
              </button>
              <button type="button" data-type="Other" class="mb-type-card p-2.5 rounded-lg border border-outline-variant bg-surface-card flex flex-col gap-0.5">
                <span class="font-title text-[12px] font-bold text-navy">Other</span>
                <span class="text-[10px] text-on-surface-variant">Special request</span>
              </button>
            </div>
          </div>

          <!-- b. Contact Information -->
          <div class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex flex-col gap-2.5">
            <h2 class="font-headline text-[14px] font-bold text-navy">2. Contact Information</h2>
            <div>
              <label for="mb-name" class="block text-[11px] font-semibold text-navy mb-1">Full Name <span class="text-error">*</span></label>
              <input id="mb-name" type="text" value="Capt. Vikramaditya Rao" class="m-kb-input w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
            </div>
            <div>
              <label for="mb-email" class="block text-[11px] font-semibold text-navy mb-1">Email Address <span class="text-error">*</span></label>
              <input id="mb-email" type="email" value="v.rao@maritimefleet.in" class="m-kb-input w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
            </div>
            <div>
              <label for="mb-mobile" class="block text-[11px] font-semibold text-navy mb-1">Mobile Number <span class="text-error">*</span></label>
              <input id="mb-mobile" type="tel" value="+91 98201 44510" class="m-kb-input w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
            </div>
            <div>
              <label for="mb-alt" class="block text-[11px] font-semibold text-navy mb-1">Alternate Number (Optional)</label>
              <input id="mb-alt" type="tel" placeholder="+91" class="m-kb-input w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
            </div>
            <div>
              <span class="block text-[11px] font-semibold text-navy mb-1.5">Preferred Contact</span>
              <div class="grid grid-cols-3 gap-1.5 text-[11px]">
                <label class="min-h-[40px] px-2 rounded-lg border border-gold bg-gold-soft font-bold text-navy flex items-center justify-center gap-1"><input type="radio" name="m-pref" checked class="text-gold"> Email</label>
                <label class="min-h-[40px] px-2 rounded-lg border border-outline-variant text-navy flex items-center justify-center gap-1"><input type="radio" name="m-pref" class="text-gold"> Phone</label>
                <label class="min-h-[40px] px-2 rounded-lg border border-outline-variant text-navy flex items-center justify-center gap-1"><input type="radio" name="m-pref" class="text-gold"> WhatsApp</label>
              </div>
            </div>
          </div>

          <!-- c. Organisation Details -->
          <div class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex flex-col gap-2.5">
            <h2 class="font-headline text-[14px] font-bold text-navy">3. Organisation Details</h2>
            <div>
              <label for="mb-org" class="block text-[11px] font-semibold text-navy mb-1">Organisation Name</label>
              <input id="mb-org" type="text" value="Seaway Maritime Academy" class="m-kb-input w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
            </div>
            <div>
              <label for="mb-org-type" class="block text-[11px] font-semibold text-navy mb-1">Organisation Type</label>
              <select id="mb-org-type" class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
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
              <label for="mb-desig" class="block text-[11px] font-semibold text-navy mb-1">Designation</label>
              <input id="mb-desig" type="text" value="Fleet Procurement Officer" class="m-kb-input w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
            </div>
            <div>
              <label for="mb-gst" class="block text-[11px] font-semibold text-navy mb-1">GSTIN (Optional)</label>
              <input id="mb-gst" type="text" placeholder="27AABCS1429B1Z5" class="m-kb-input w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy uppercase">
            </div>
          </div>

          <!-- d. Product Requirements (Stacked Cards, No Horizontal Table) -->
          <div class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex flex-col gap-3">
            <div class="flex items-center justify-between gap-2">
              <h2 class="font-headline text-[14px] font-bold text-navy">4. Product Requirements</h2>
              <span class="px-2 py-0.5 rounded-full bg-gold-soft text-navy text-[10px] font-bold tabular-nums">2 items · 80 units</span>
            </div>

            <!-- Stacked Product Card #1 -->
            <div class="border border-outline-variant rounded-xl p-3 bg-surface/60 flex flex-col gap-2 text-xs">
              <div class="flex items-center justify-between border-b border-outline-variant pb-1.5">
                <span class="font-title font-bold text-navy">Product #1</span>
                <button type="button" class="text-error font-semibold">Remove</button>
              </div>
              <select aria-label="Category" class="w-full min-h-[44px] rounded-lg border border-outline-variant text-xs text-navy">
                <option selected>Epaulettes and Badges · Merchant Navy</option>
                <option>Caps and Berets · Indian Navy</option>
              </select>
              <input type="text" value="Merchant Navy Captain Epaulettes" aria-label="Product name" class="m-kb-input w-full min-h-[44px] rounded-lg border border-outline-variant px-3 text-xs text-navy">
              <div class="grid grid-cols-2 gap-2">
                <input type="text" value="Navy &amp; Gold · Slip-On" aria-label="Variant" class="m-kb-input w-full min-h-[44px] rounded-lg border border-outline-variant px-2.5 text-xs text-navy">
                <div class="flex gap-1">
                  <input type="number" value="50" aria-label="Quantity" class="m-kb-input w-1/2 min-h-[44px] rounded-lg border border-outline-variant px-2 text-xs text-navy tabular-nums">
                  <select aria-label="Unit" class="w-1/2 min-h-[44px] rounded-lg border border-outline-variant text-xs text-navy"><option>Pair</option><option>Piece</option></select>
                </div>
              </div>
            </div>

            <!-- Stacked Product Card #2 -->
            <div class="border border-outline-variant rounded-xl p-3 bg-surface/60 flex flex-col gap-2 text-xs">
              <div class="flex items-center justify-between border-b border-outline-variant pb-1.5">
                <span class="font-title font-bold text-navy">Product #2</span>
                <button type="button" class="text-error font-semibold">Remove</button>
              </div>
              <select aria-label="Category" class="w-full min-h-[44px] rounded-lg border border-outline-variant text-xs text-navy">
                <option selected>Caps and Berets · Merchant Navy</option>
              </select>
              <input type="text" value="Merchant Navy Officer Peak Cap" aria-label="Product name" class="m-kb-input w-full min-h-[44px] rounded-lg border border-outline-variant px-3 text-xs text-navy">
              <div class="grid grid-cols-2 gap-2">
                <input type="text" value="White · 56–60 cm" aria-label="Variant" class="m-kb-input w-full min-h-[44px] rounded-lg border border-outline-variant px-2.5 text-xs text-navy">
                <div class="flex gap-1">
                  <input type="number" value="30" aria-label="Quantity" class="m-kb-input w-1/2 min-h-[44px] rounded-lg border border-outline-variant px-2 text-xs text-navy tabular-nums">
                  <select aria-label="Unit" class="w-1/2 min-h-[44px] rounded-lg border border-outline-variant text-xs text-navy"><option>Piece</option><option>Pair</option></select>
                </div>
              </div>
            </div>

            <button type="button" class="min-h-[44px] w-full rounded-lg border border-navy text-navy font-title text-xs font-bold flex items-center justify-center gap-1">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
              <span>Add Another Product</span>
            </button>
          </div>

          <!-- e. Custom Rank Requirements (Shown when Custom Rank selected) -->
          <div id="m-custom-rank" class="hidden bg-surface-card border border-gold rounded-xl p-3.5 flex flex-col gap-2.5">
            <h2 class="font-headline text-[14px] font-bold text-navy">Custom Rank Requirements</h2>
            <input type="text" placeholder="Rank Name (e.g., Fleet Commodore)" class="m-kb-input w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
            <input type="text" placeholder="Stripe / Insignia Description &amp; Colour" class="m-kb-input w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
            <p class="text-[11px] font-medium text-amber bg-amber-soft px-2.5 py-2 rounded-lg">Custom order feasibility, pricing and delivery dates are subject to confirmation.</p>
          </div>

          <!-- f. Delivery Requirements -->
          <div class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex flex-col gap-2.5">
            <h2 class="font-headline text-[14px] font-bold text-navy">5. Delivery Requirements</h2>
            <div class="grid grid-cols-2 gap-2">
              <div>
                <label for="mb-pin" class="block text-[11px] font-semibold text-navy mb-1">PIN Code <span class="text-error">*</span></label>
                <input id="mb-pin" type="text" maxlength="6" value="400001" class="m-kb-input w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy tabular-nums">
              </div>
              <div>
                <label for="mb-date" class="block text-[11px] font-semibold text-navy mb-1">Required Date</label>
                <input id="mb-date" type="date" value="2026-12-28" class="w-full min-h-[48px] rounded-lg border border-outline-variant px-2 text-xs text-navy">
              </div>
            </div>
            <div class="grid grid-cols-2 gap-2">
              <input type="text" value="Mumbai" readonly aria-label="City" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3 text-xs text-navy bg-surface">
              <input type="text" value="Maharashtra, India" readonly aria-label="State" class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3 text-xs text-navy bg-surface">
            </div>
          </div>

          <!-- g. Budget (Optional, Skippable) -->
          <div class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex flex-col gap-2">
            <div class="flex items-center justify-between">
              <h2 class="font-headline text-[14px] font-bold text-navy">6. Estimated Budget</h2>
              <span class="text-[11px] text-on-surface-variant">Optional</span>
            </div>
            <div class="flex flex-wrap gap-1.5 text-[11px]">
              <button type="button" class="min-h-8 px-2.5 rounded-full border border-outline-variant text-navy">Below ₹5,000</button>
              <button type="button" class="min-h-8 px-2.5 rounded-full border border-outline-variant text-navy">₹5,000–10,000</button>
              <button type="button" class="min-h-8 px-2.5 rounded-full border-2 border-gold bg-gold-soft text-navy font-bold">₹25,000–50,000</button>
              <button type="button" class="min-h-8 px-2.5 rounded-full border border-outline-variant text-navy">Not Decided</button>
            </div>
          </div>

          <!-- h. Attachments -->
          <div class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex flex-col gap-2.5">
            <div class="flex items-center justify-between">
              <h2 class="font-headline text-[14px] font-bold text-navy">7. Attachments</h2>
              <span class="text-[10px] text-on-surface-variant">JPG, PNG, WebP, PDF · Max 5 MB</span>
            </div>
            <label class="min-h-[44px] w-full rounded-lg border border-navy text-navy text-xs font-bold flex items-center justify-center gap-1.5 cursor-pointer">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">upload_file</span>
              <span>Browse Files (Max 3)</span>
              <input type="file" accept=".jpg,.jpeg,.png,.webp,.pdf" multiple class="sr-only">
            </label>
            <div class="border border-outline-variant rounded-lg p-2.5 flex items-center justify-between gap-2 text-xs">
              <span class="font-semibold text-navy truncate">cadet_batch_rank_specs.pdf</span>
              <button type="button" class="text-error font-semibold shrink-0">Remove</button>
            </div>
          </div>

          <!-- i. Tell Us About Your Requirements -->
          <div class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex flex-col gap-1.5">
            <div class="flex items-center justify-between">
              <label for="mb-notes" class="font-headline text-[14px] font-bold text-navy">8. Requirements Notes</label>
              <span id="mb-char" class="text-[11px] text-on-surface-variant tabular-nums">74 / 1000</span>
            </div>
            <textarea id="mb-notes" rows="3" maxlength="1000" class="m-kb-input w-full rounded-lg border border-outline-variant p-2.5 text-xs text-navy">Require individual poly-bag packaging with size labels for Cadet Intake 2027.</textarea>
          </div>

          <!-- j. Enquiry Summary Card + k. Consent -->
          <div class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex flex-col gap-2.5">
            <h2 class="font-headline text-[14px] font-bold text-navy">Enquiry Summary</h2>
            <div class="text-xs flex flex-col gap-1">
              <div class="flex justify-between"><span class="text-on-surface-variant">Type</span><span id="m-sum-type" class="font-semibold text-navy">Bulk Product Order</span></div>
              <div class="flex justify-between"><span class="text-on-surface-variant">Products</span><span class="font-semibold text-navy tabular-nums">2 items (80 units)</span></div>
              <div class="flex justify-between"><span class="text-on-surface-variant">Delivery</span><span class="font-semibold text-navy">Mumbai (400001)</span></div>
            </div>
            <p class="text-[11px] text-on-surface-variant bg-surface p-2 rounded-lg">Final pricing and delivery details will be provided after reviewing your requirements.</p>
            <label class="flex items-start gap-2 text-[11px] text-navy pt-1">
              <input type="checkbox" checked class="mt-0.5 rounded border-outline-variant text-gold">
              <span>I agree to the <a href="privacy-policy.php" class="font-bold underline">Privacy Policy</a> and understand that RR Enterprises may contact me regarding this enquiry. <span class="text-error">*</span></span>
            </label>
            <label class="flex items-start gap-2 text-[11px] text-on-surface-variant">
              <input type="checkbox" class="mt-0.5 rounded border-outline-variant text-gold">
              <span>Send me updates on bulk uniform restocks (optional).</span>
            </label>
          </div>
        </form>
      </section>

      <!-- VIEW: SUCCESS STATE -->
      <section id="m-view-success" class="hidden px-3">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-5 text-center flex flex-col items-center gap-3">
          <div class="w-12 h-12 rounded-full bg-rating-green text-on-rating-green flex items-center justify-center">
            <span class="material-symbols-outlined text-[28px]" aria-hidden="true">check_circle</span>
          </div>
          <h2 class="font-headline text-lg font-bold text-navy">Enquiry Submitted Successfully</h2>
          <div class="w-full bg-surface rounded-lg p-3 text-left text-xs flex flex-col gap-1">
            <div class="flex justify-between"><span class="text-on-surface-variant">Reference</span><strong class="text-navy tabular-nums">RR-BULK-2026-00125</strong></div>
            <div class="flex justify-between"><span class="text-on-surface-variant">Status</span><span class="font-bold text-navy">Submitted</span></div>
            <div class="flex justify-between"><span class="text-on-surface-variant">Email</span><span class="font-semibold text-rating-green">Confirmation sent</span></div>
          </div>
          <button type="button" class="mb-goto-track min-h-[44px] w-full rounded-lg bg-gold text-on-gold font-title text-xs font-bold">Track Enquiry</button>
          <div class="grid grid-cols-2 gap-2 w-full">
            <a href="shop.php" class="min-h-[44px] rounded-lg border border-navy text-navy text-xs font-bold flex items-center justify-center">Continue Shopping</a>
            <a href="contact.php" class="min-h-[44px] rounded-lg border border-outline-variant text-navy text-xs font-semibold flex items-center justify-center">Support</a>
          </div>
        </div>
      </section>

      <!-- VIEW: TRACK ENQUIRY & 6-BOX OTP -->
      <section id="m-view-track" class="hidden px-3 flex flex-col gap-3">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3">
          <h2 class="font-headline text-[15px] font-bold text-navy">Track Bulk Enquiry</h2>
          <input type="text" value="RR-BULK-2026-00125" aria-label="Reference Number" class="m-kb-input w-full min-h-[44px] rounded-lg border border-outline-variant px-3 text-xs text-navy tabular-nums">
          <div class="flex items-center justify-between text-[11px]">
            <span class="font-bold text-navy">6-Digit Email OTP</span>
            <span class="font-semibold text-amber">Attempts remaining: 2 of 3</span>
          </div>
          <div class="grid grid-cols-6 gap-1.5">
            <input type="text" maxlength="1" value="4" aria-label="OTP 1" class="h-11 text-center font-bold text-navy rounded-lg border border-navy">
            <input type="text" maxlength="1" value="8" aria-label="OTP 2" class="h-11 text-center font-bold text-navy rounded-lg border border-navy">
            <input type="text" maxlength="1" value="2" aria-label="OTP 3" class="h-11 text-center font-bold text-navy rounded-lg border border-navy">
            <input type="text" maxlength="1" value="9" aria-label="OTP 4" class="h-11 text-center font-bold text-navy rounded-lg border border-navy">
            <input type="text" maxlength="1" value aria-label="OTP 5" class="h-11 text-center font-bold text-navy rounded-lg border border-outline-variant">
            <input type="text" maxlength="1" value aria-label="OTP 6" class="h-11 text-center font-bold text-navy rounded-lg border border-outline-variant">
          </div>
          <div class="flex flex-wrap gap-1.5 text-[10px]">
            <span class="px-2 py-1 rounded-full bg-rating-green text-on-rating-green font-semibold">Submitted</span>
            <span class="px-2 py-1 rounded-full bg-rating-green text-on-rating-green font-semibold">Under Review</span>
            <span class="px-2 py-1 rounded-full bg-gold-soft border border-gold text-navy font-bold">Quotation Sent</span>
          </div>
          <button type="button" class="mb-goto-quote min-h-[44px] w-full rounded-lg bg-navy text-on-navy text-xs font-bold">View Quotation</button>
        </div>
      </section>

      <!-- VIEW: QUOTATION PREVIEW -->
      <section id="m-view-quote" class="hidden px-3">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3">
          <div class="flex items-center justify-between">
            <h2 class="font-headline text-[15px] font-bold text-navy">Quotation #QT-2026-0418</h2>
            <span class="px-2 py-0.5 rounded bg-gold-soft text-navy text-[10px] font-bold">Valid 21 Dec</span>
          </div>
          <div class="bg-surface rounded-lg p-3 text-xs flex flex-col gap-1.5 tabular-nums">
            <div class="flex justify-between"><span>Captain Epaulettes (50 Pairs)</span><strong>₹58,834</strong></div>
            <div class="flex justify-between"><span>Officer Peak Cap (30 Pieces)</span><strong>₹40,020</strong></div>
            <div class="flex justify-between text-on-surface-variant"><span>Shipping + GST (12%)</span><span>₹13,206</span></div>
            <div class="flex justify-between border-t border-outline-variant pt-1.5 font-bold text-navy text-sm"><span>Total</span><span>₹1,12,060</span></div>
          </div>
          <p class="text-[11px] text-on-surface-variant">Accepting does not charge automatically.</p>
          <button type="button" class="min-h-[44px] w-full rounded-lg bg-gold text-on-gold font-title text-xs font-bold">Accept Quotation</button>
          <div class="grid grid-cols-2 gap-2">
            <button type="button" class="min-h-[44px] rounded-lg border border-navy text-navy text-xs font-bold">Download PDF</button>
            <button type="button" class="min-h-[44px] rounded-lg border border-error text-error text-xs font-bold">Decline</button>
          </div>
        </div>
      </section>

      <!-- VIEW: ERROR STATES -->
      <section id="m-view-errors" class="hidden px-3">
        <div class="bg-surface-card border border-error rounded-xl p-3.5 flex flex-col gap-1.5 text-xs">
          <p class="font-bold text-error">Validation &amp; Upload Issues</p>
          <ul class="list-disc pl-4 text-error space-y-0.5">
            <li>Enter a valid 10-digit mobile number and 6-digit PIN.</li>
            <li>Unsupported file or file exceeds 5 MB limit.</li>
            <li>Duplicate submission or expired quotation detected.</li>
          </ul>
        </div>
      </section>

      <!-- 8. How It Works (Vertical Timeline on Mobile) -->
      <section class="px-3 flex flex-col gap-2.5">
        <h2 class="font-headline text-[15px] font-bold text-navy">How It Works</h2>
        <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3">
          <div class="flex items-start gap-3">
            <span class="w-7 h-7 rounded-full bg-navy text-gold text-xs font-bold flex items-center justify-center shrink-0">1</span>
            <div><p class="font-title text-xs font-bold text-navy">Submit Requirements</p><p class="text-[11px] text-on-surface-variant">Choose products or custom rank details.</p></div>
          </div>
          <div class="flex items-start gap-3">
            <span class="w-7 h-7 rounded-full bg-navy text-gold text-xs font-bold flex items-center justify-center shrink-0">2</span>
            <div><p class="font-title text-xs font-bold text-navy">We Review</p><p class="text-[11px] text-on-surface-variant">Stock, sizing, and feasibility check.</p></div>
          </div>
          <div class="flex items-start gap-3">
            <span class="w-7 h-7 rounded-full bg-navy text-gold text-xs font-bold flex items-center justify-center shrink-0">3</span>
            <div><p class="font-title text-xs font-bold text-navy">Receive Quotation</p><p class="text-[11px] text-on-surface-variant">Itemised GST quote sent via email.</p></div>
          </div>
          <div class="flex items-start gap-3">
            <span class="w-7 h-7 rounded-full bg-navy text-gold text-xs font-bold flex items-center justify-center shrink-0">4</span>
            <div><p class="font-title text-xs font-bold text-navy">Confirm Order</p><p class="text-[11px] text-on-surface-variant">Approve online and schedule dispatch.</p></div>
          </div>
        </div>
      </section>

      <!-- 9. FAQ Accordion -->
      <section class="px-3 flex flex-col gap-2">
        <h2 class="font-headline text-[15px] font-bold text-navy">Bulk Order FAQs</h2>
        <div class="bg-surface-card border border-outline-variant rounded-xl px-3.5 divide-y divide-outline-variant text-xs">
          <details open class="py-2.5">
            <summary class="font-title font-bold text-navy cursor-pointer">What is the minimum bulk quantity?</summary>
            <p class="text-on-surface-variant mt-1">Bulk quotations typically start at 10 units per item or combined sets.</p>
          </details>
          <details class="py-2.5">
            <summary class="font-title font-bold text-navy cursor-pointer">Do you make custom rank epaulettes?</summary>
            <p class="text-on-surface-variant mt-1">Yes, select Custom Rank Accessories and attach reference images.</p>
          </details>
          <details class="py-2.5">
            <summary class="font-title font-bold text-navy cursor-pointer">How do I track an enquiry?</summary>
            <p class="text-on-surface-variant mt-1">Use your reference number and registered email with 6-digit OTP.</p>
          </details>
        </div>
      </section>

      <!-- 10. Contact Card (Inline WhatsApp Link, No Floating Button) -->
      <section id="m-contact-card" class="px-3">
        <div class="bg-navy text-on-navy rounded-xl p-4 flex flex-col gap-2">
          <h2 class="font-headline text-sm font-bold text-gold">Contact Our B2B Team</h2>
          <p class="text-[11px] text-on-navy/85">bulk@rrenterprises.in · +91 99999 99999 · Mon–Sat, 9:30 AM – 6:30 PM</p>
          <a href="https://wa.me/919999999999" target="_blank" rel="noopener noreferrer" class="min-h-[44px] w-full rounded-lg bg-whatsapp text-on-whatsapp text-xs font-bold flex items-center justify-center gap-1.5">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chat</span>
            <span>Chat on WhatsApp</span>
          </a>
        </div>
      </section>
    </main>

    <!-- Mobile Navy Footer -->
    <?php include __DIR__ . '/includes/storefront/footer-mobile-1.php'; ?>


    <!-- Sticky Submit Bulk Enquiry Bar (Shown on Form View; hides Bottom Nav; hides when keyboard open) -->
    <div id="m-sticky-submit" class="fixed bottom-0 inset-x-0 z-40 bg-surface-card border-t border-outline-variant px-3 py-2.5 shadow-lg flex items-center justify-between gap-3">
      <div class="text-[11px] leading-tight">
        <span class="block font-bold text-navy tabular-nums">2 items · 80 units</span>
        <span class="text-on-surface-variant">No payment now</span>
      </div>
      <button id="m-submit-btn" type="button" class="min-h-[48px] px-5 rounded-lg bg-gold text-on-gold font-title text-xs font-bold shrink-0">Submit Bulk Enquiry</button>
    </div>

    <!-- Fixed 5-Tab Mobile Bottom Navigation (Restored after Success or non-form views) -->
    <nav id="m-bottom-nav" aria-label="Primary Mobile Navigation" style="padding-bottom: env(safe-area-inset-bottom, 0px);" class="hidden fixed bottom-0 inset-x-0 z-50 bg-navy text-on-navy border-t border-gold/40 shadow-lg">
      <div class="grid grid-cols-5">
        <a href="index.php" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy hover:text-gold">
          <span class="material-symbols-outlined text-[22px]" aria-hidden="true">home</span>
          <span class="font-label text-[11px] font-medium">Home</span>
        </a>
        <a href="categories.php" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy hover:text-gold">
          <span class="material-symbols-outlined text-[22px]" aria-hidden="true">storefront</span>
          <span class="font-label text-[11px] font-medium">Shop</span>
        </a>
        <button id="m-bottom-search" type="button" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy hover:text-gold">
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
      const views = {
        form: document.getElementById('m-view-form'),
        success: document.getElementById('m-view-success'),
        track: document.getElementById('m-view-track'),
        quote: document.getElementById('m-view-quote'),
        errors: document.getElementById('m-view-errors')
      };
      const stickyBar = document.getElementById('m-sticky-submit');
      const bottomNav = document.getElementById('m-bottom-nav');
      const drawer = document.getElementById('mobile-drawer');
      const searchInput = document.getElementById('m-search-input');
      let currentView = 'form';

      function syncBars() {
        const kbOpen = document.activeElement && (document.activeElement.classList.contains('m-kb-input') || document.activeElement === searchInput);
        const drawerOpen = !drawer.classList.contains('hidden');
        if (currentView === 'form') {
          stickyBar.classList.toggle('hidden', kbOpen || drawerOpen);
          bottomNav.classList.add('hidden');
        } else {
          stickyBar.classList.add('hidden');
          bottomNav.classList.toggle('hidden', kbOpen || drawerOpen);
        }
      }

      function showView(v) {
        currentView = v;
        Object.keys(views).forEach((k) => views[k].classList.toggle('hidden', k !== v));
        document.querySelectorAll('.mb-view-btn').forEach((b) => {
          const act = b.dataset.view === v;
          b.classList.toggle('bg-navy', act);
          b.classList.toggle('text-on-navy', act);
          b.classList.toggle('bg-surface-card', !act);
          b.classList.toggle('text-navy', !act);
        });
        syncBars();
      }

      document.querySelectorAll('.mb-view-btn').forEach((b) => b.addEventListener('click', () => showView(b.dataset.view)));
      document.getElementById('m-submit-btn').addEventListener('click', () => showView('success'));
      document.querySelector('.mb-goto-track').addEventListener('click', () => showView('track'));
      document.querySelector('.mb-goto-quote').addEventListener('click', () => showView('quote'));

      document.getElementById('mobile-menu-open').addEventListener('click', () => { drawer.classList.remove('hidden'); syncBars(); });
      document.getElementById('mobile-menu-close').addEventListener('click', () => { drawer.classList.add('hidden'); syncBars(); });
      document.getElementById('mobile-drawer-backdrop').addEventListener('click', () => { drawer.classList.add('hidden'); syncBars(); });
      document.getElementById('m-bottom-search').addEventListener('click', () => { searchInput.focus(); syncBars(); });

      document.querySelectorAll('.m-kb-input, #m-search-input').forEach((el) => {
        el.addEventListener('focus', syncBars);
        el.addEventListener('blur', syncBars);
      });

      document.querySelectorAll('.mb-type-card').forEach((card) => {
        card.addEventListener('click', () => {
          document.querySelectorAll('.mb-type-card').forEach((c) => {
            c.classList.remove('border-2', 'border-gold', 'bg-gold-soft');
            c.classList.add('border', 'border-outline-variant', 'bg-surface-card');
          });
          card.classList.remove('border', 'border-outline-variant', 'bg-surface-card');
          card.classList.add('border-2', 'border-gold', 'bg-gold-soft');
          const t = card.dataset.type;
          document.getElementById('m-sum-type').textContent = t;
          document.getElementById('m-custom-rank').classList.toggle('hidden', t !== 'Custom Rank Accessories');
        });
      });

      const notes = document.getElementById('mb-notes');
      const char = document.getElementById('mb-char');
      notes.addEventListener('input', () => { char.textContent = notes.value.length + ' / 1000'; });
    })();
  </script>


</body></html>