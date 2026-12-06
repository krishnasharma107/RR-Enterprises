<?php $pageTitle = 'About Us — RR Enterprises'; ?>
<?php include __DIR__ . '/includes/storefront/head-shared-1.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-24 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">

    <!-- Compact Mobile Header -->
    <?php include __DIR__ . '/includes/storefront/header-mobile-1.php'; ?>


    <!-- Mobile Navigation Drawer -->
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
            <li><a href="categories.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">All Categories</a></li>
            <li><a href="bulk-order.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Bulk Orders</a></li>
            <li><a href="support.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Customer Support</a></li>
            <li><a href="about.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold font-title text-[14px] font-bold">About Us</a></li>
          </ul>
        </div>
      </nav>
    </div>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col gap-5 pt-3">

      <!-- 1. Breadcrumb -->
      <section class="px-3">
        <nav aria-label="Breadcrumb" class="flex items-center gap-1 text-[11px] text-on-surface-variant">
          <a href="index.php" class="hover:text-navy">Home</a>
          <span class="material-symbols-outlined text-[13px]" aria-hidden="true">chevron_right</span>
          <span class="text-navy font-semibold" aria-current="page">About Us</span>
        </nav>
      </section>

      <!-- 2. Hero (Navy with Gold Accents + Product Photos) -->
      <section class="px-3">
        <div class="bg-navy text-on-navy rounded-xl overflow-hidden border border-gold/30 shadow-sm">
          <div class="grid grid-cols-2 gap-1.5 p-2 bg-navy-light/50">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Gold embroidered epaulettes" class="w-full h-24 object-cover rounded-lg">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrAaMy28-7IVNhfgn5jgXrUpeNYX2zog7PNvKt6Rl_QY-m5M3Of1afEVOGAto6QqG6f7aX4wy2xua8o346ICLf-W94xNsfnij2FOiYYVVFvlHjC65ak6JqAzXN7h6h9hqckN9lVXotE3ZMz4qFhxnn4huP04fMzOGw2p4ctCtMV-dotR7cD8sggHRHl8-oWZ68ckqXuqxNZ_JqJF_rlJihL6Wun4OfcgCsU-rF_PuLz9c5k89bN_Bz56ap32YD0JJQ" alt="Officer peak cap" class="w-full h-24 object-cover rounded-lg">
          </div>
          <div class="p-4 flex flex-col gap-2.5">
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-gold/20 text-gold text-[10px] font-bold tracking-wider uppercase self-start">ABOUT RR ENTERPRISES</span>
            <h1 class="font-headline text-[20px] font-bold text-on-navy leading-snug">Precision in Every Detail</h1>
            <p class="text-[12px] text-on-navy/85 leading-relaxed">Premium uniform accessories designed to complement professional appearance and identity.</p>
            <div class="grid grid-cols-2 gap-2 pt-1">
              <a href="shop.php" class="min-h-[44px] rounded-lg bg-gold text-on-gold font-title text-[12px] font-bold flex items-center justify-center text-center px-2">Explore Collection</a>
              <a href="contact.php" class="min-h-[44px] rounded-lg border border-gold text-gold font-title text-[12px] font-bold flex items-center justify-center text-center px-2">Contact Us</a>
            </div>
          </div>
        </div>
      </section>

      <!-- 3. Our Story (Stacked) -->
      <section class="px-3 flex flex-col gap-2.5">
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrBaVurEUrccfKO2FGyyzG-kOqotxvs9SooCngNMa2cSHZ3jy6CS-DGPl4ABarDktY1fgQ35ObDcsdJNiCWIG_JHuEOR-UytrhO5xcmcIyhaYnlIcvjfqQEO-LvbAKrpNpGEzWeuJZiZsA7XbDfSsKlgDcRnj_VCyqs68fgQ1H3C493wv7_V1RnNu6Xn8NBY_hQ8KKSRFKji7MVmQMWPpV48NhJk7U7kDW6lUAsBbjB4-e-cW-tA0qMPkBN4GZI" alt="Officer uniform cap detail" class="w-full h-44 object-cover rounded-xl border border-outline-variant">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2">
          <h2 class="font-headline text-[16px] font-bold text-navy">Our Story</h2>
          <p class="text-[12px] text-on-surface-variant leading-relaxed">RR Enterprises focuses on providing uniform accessories for customers across maritime, defence-related and professional sectors. Our collection brings together epaulettes, caps, belts, badges and other uniform essentials, with an emphasis on product quality, attention to detail and customer satisfaction.</p>
        </div>
      </section>

      <!-- 4. Mission and Vision -->
      <section class="px-3 flex flex-col gap-2.5">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2">
          <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-navy text-[20px]" aria-hidden="true">track_changes</span>
            <h2 class="font-headline text-[15px] font-bold text-navy">Our Mission</h2>
          </div>
          <p class="text-[12px] text-on-surface-variant leading-relaxed">To provide dependable uniform accessories through attention to detail, transparent product information and customer-focused service.</p>
        </div>
        <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2">
          <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-navy text-[20px]" aria-hidden="true">explore</span>
            <h2 class="font-headline text-[15px] font-bold text-navy">Our Vision</h2>
          </div>
          <p class="text-[12px] text-on-surface-variant leading-relaxed">To become a trusted destination for individuals and organisations seeking professional uniform accessories.</p>
        </div>
      </section>

      <!-- 5. Core Values (2 Columns, Gold Icons) -->
      <section class="px-3 flex flex-col gap-2.5">
        <h2 class="font-headline text-[16px] font-bold text-navy">Core Values</h2>
        <div class="grid grid-cols-2 gap-2">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-1">
            <span class="material-symbols-outlined text-gold-dark text-[22px]" aria-hidden="true">workspace_premium</span>
            <h3 class="font-title text-[12px] font-bold text-navy">Quality</h3>
            <p class="text-[11px] text-on-surface-variant">Clean finishing on every item.</p>
          </div>
          <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-1">
            <span class="material-symbols-outlined text-gold-dark text-[22px]" aria-hidden="true">verified_user</span>
            <h3 class="font-title text-[12px] font-bold text-navy">Integrity</h3>
            <p class="text-[11px] text-on-surface-variant">Clear pricing and specs.</p>
          </div>
          <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-1">
            <span class="material-symbols-outlined text-gold-dark text-[22px]" aria-hidden="true">support_agent</span>
            <h3 class="font-title text-[12px] font-bold text-navy">Customer First</h3>
            <p class="text-[11px] text-on-surface-variant">Responsive order support.</p>
          </div>
          <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-1">
            <span class="material-symbols-outlined text-gold-dark text-[22px]" aria-hidden="true">straighten</span>
            <h3 class="font-title text-[12px] font-bold text-navy">Attention to Detail</h3>
            <p class="text-[11px] text-on-surface-variant">Accurate stripes &amp; hardware.</p>
          </div>
        </div>
      </section>

      <!-- 6. Explore Our Specialisations (Compact 3-Column Category Tiles) -->
      <section class="px-3 flex flex-col gap-2.5">
        <h2 class="font-headline text-[16px] font-bold text-navy">Explore Our Specialisations</h2>
        <div class="grid grid-cols-3 gap-2">
          <a href="category.php?slug=indian-navy" class="bg-surface-card border border-outline-variant rounded-lg overflow-hidden flex flex-col">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrBaVurEUrccfKO2FGyyzG-kOqotxvs9SooCngNMa2cSHZ3jy6CS-DGPl4ABarDktY1fgQ35ObDcsdJNiCWIG_JHuEOR-UytrhO5xcmcIyhaYnlIcvjfqQEO-LvbAKrpNpGEzWeuJZiZsA7XbDfSsKlgDcRnj_VCyqs68fgQ1H3C493wv7_V1RnNu6Xn8NBY_hQ8KKSRFKji7MVmQMWPpV48NhJk7U7kDW6lUAsBbjB4-e-cW-tA0qMPkBN4GZI" alt="Indian Navy" class="w-full aspect-square object-cover">
            <span class="p-1.5 font-title text-[11px] font-bold text-navy text-center">Indian Navy</span>
          </a>
          <a href="category.php?slug=indian-army" class="bg-surface-card border border-outline-variant rounded-lg overflow-hidden flex flex-col">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrBSAjCvf1jRuMTGOMzKmU3xVjl29uFcLYMbb2VhzPipBf5A5vVsb-TbMHwP4Vk2Yx20KR2oEa6zDwUzSU6UFRAcKXe5VEPKsSCXs_Nu92zxi-Z7JJ5DS_DGu3pKOftuHtAg1Tb056xZTdVa35JEBc9GMPJ7ors1-NP5F1r_irezhcGVoT8tE1NeS-jQ55t9ZA6bYJ8hLPzRmSZbfMkLTfXZWTdkDXySN4rWkBIySzGKrjuf5jy2MBPeat_3dFEXZ24" alt="Indian Army" class="w-full aspect-square object-cover">
            <span class="p-1.5 font-title text-[11px] font-bold text-navy text-center">Indian Army</span>
          </a>
          <a href="category.php?slug=merchant-navy" class="bg-surface-card border border-outline-variant rounded-lg overflow-hidden flex flex-col">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrAaMy28-7IVNhfgn5jgXrUpeNYX2zog7PNvKt6Rl_QY-m5M3Of1afEVOGAto6QqG6f7aX4wy2xua8o346ICLf-W94xNsfnij2FOiYYVVFvlHjC65ak6JqAzXN7h6h9hqckN9lVXotE3ZMz4qFhxnn4huP04fMzOGw2p4ctCtMV-dotR7cD8sggHRHl8-oWZ68ckqXuqxNZ_JqJF_rlJihL6Wun4OfcgCsU-rF_PuLz9c5k89bN_Bz56ap32YD0JJQ" alt="Merchant Navy" class="w-full aspect-square object-cover">
            <span class="p-1.5 font-title text-[11px] font-bold text-navy text-center">Merchant Navy</span>
          </a>
          <a href="category.php?slug=epaulettes" class="bg-surface-card border border-outline-variant rounded-lg overflow-hidden flex flex-col">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Epaulettes" class="w-full aspect-square object-cover">
            <span class="p-1.5 font-title text-[11px] font-bold text-navy text-center">Epaulettes</span>
          </a>
          <a href="category.php?slug=belts" class="bg-surface-card border border-outline-variant rounded-lg overflow-hidden flex flex-col">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrDsluQrgRiFFJOLi5f2doui5h7CbyKm7yqQ643853dWYYiXide0BnpouieFDxCcKmft-DTcHZAiPTUOVaJmw_8oOKkAt3bDXgJfYwN1L4zTMVPaZRiHgm3Ejyd722I4IOvkgBWZPb273CxPhx5WNudNMEFz5lNPVqvMRwVklql5kxPNb4sV-5BthWmAuRM9uxveEbysfN3N5c_COqW5t-gUMShk4ihQirKUBASYeTfk1Cv_" alt="Uniform Belts" class="w-full aspect-square object-cover">
            <span class="p-1.5 font-title text-[11px] font-bold text-navy text-center">Uniform Belts</span>
          </a>
          <a href="category.php?slug=badges" class="bg-surface-card border border-outline-variant rounded-lg overflow-hidden flex flex-col">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrDFfyyPPSQpuzouwLg23ZdTO37Hyz4VPYu9ei0CbBtHtB09LAw_JxIQD0bnHZcmLPCFoTesU-N-Bf_yKaYvF6uWM39A7MFfzH2h-nsUCB0QQl9WxwdFxEMlolXaWV8UxGJVQK3jAZtezpCvCXPZqvqegNbuRQ71PZPgZRvPuBzQHX2wW1jnajSZShsXlNvcu3MGMexQ6y2GVatmhZPNQJsw-xAl1db15MF-lXhEKICUKl9XgHs" alt="Rank Badges" class="w-full aspect-square object-cover">
            <span class="p-1.5 font-title text-[11px] font-bold text-navy text-center">Rank Badges</span>
          </a>
        </div>
      </section>

      <!-- 7 & 8. Who We Serve + Why Choose Us -->
      <section class="px-3 flex flex-col gap-2.5">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2">
          <h2 class="font-headline text-[15px] font-bold text-navy">Who We Serve</h2>
          <div class="grid grid-cols-2 gap-2 text-[11px] text-navy font-semibold">
            <span>• Maritime Professionals</span>
            <span>• Merchant Navy</span>
            <span>• Maritime Students</span>
            <span>• Training Academies</span>
            <span>• Shipping Companies</span>
            <span>• Uniform Suppliers</span>
            <span>• Individual Buyers</span>
            <span>• Bulk Institutions</span>
          </div>
        </div>
        <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2">
          <h2 class="font-headline text-[15px] font-bold text-navy">Why Choose RR Enterprises?</h2>
          <div class="grid grid-cols-2 gap-2 text-[11px] text-navy font-medium">
            <span>✓ Selected Products</span>
            <span>✓ Clear Specifications</span>
            <span>✓ Transparent Pricing</span>
            <span>✓ Secure Payments</span>
            <span>✓ Bulk Assistance</span>
            <span>✓ Order Tracking</span>
          </div>
        </div>
      </section>

      <!-- 9. Attention to Every Detail -->
      <section class="px-3 flex flex-col gap-2">
        <h2 class="font-headline text-[15px] font-bold text-navy">Attention to Every Detail</h2>
        <div class="grid grid-cols-2 gap-2">
          <div class="bg-surface-card border border-outline-variant rounded-lg overflow-hidden">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Gold stripe stitching" class="w-full h-24 object-cover">
            <p class="p-2 text-[11px] font-semibold text-navy">Epaulette Stitching</p>
          </div>
          <div class="bg-surface-card border border-outline-variant rounded-lg overflow-hidden">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrDsluQrgRiFFJOLi5f2doui5h7CbyKm7yqQ643853dWYYiXide0BnpouieFDxCcKmft-DTcHZAiPTUOVaJmw_8oOKkAt3bDXgJfYwN1L4zTMVPaZRiHgm3Ejyd722I4IOvkgBWZPb273CxPhx5WNudNMEFz5lNPVqvMRwVklql5kxPNb4sV-5BthWmAuRM9uxveEbysfN3N5c_COqW5t-gUMShk4ihQirKUBASYeTfk1Cv_" alt="Brass belt buckle" class="w-full h-24 object-cover">
            <p class="p-2 text-[11px] font-semibold text-navy">Brass Hardware</p>
          </div>
        </div>
      </section>

      <!-- 10. Optional Verified Storefront Highlights -->
      <section class="px-3">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex flex-col gap-2">
          <div class="flex items-center justify-between">
            <h2 class="font-headline text-[14px] font-bold text-navy">Verified Highlights</h2>
            <span class="text-[10px] font-bold text-gold-dark">Admin Verified Only</span>
          </div>
          <div class="grid grid-cols-3 gap-2 text-center text-[11px] tabular-nums">
            <div class="bg-surface rounded-lg p-2"><strong class="block text-sm text-navy">120+</strong><span class="text-on-surface-variant">Products</span></div>
            <div class="bg-surface rounded-lg p-2"><strong class="block text-sm text-navy">8</strong><span class="text-on-surface-variant">Categories</span></div>
            <div class="bg-surface rounded-lg p-2"><strong class="block text-sm text-navy">4.8 ★</strong><span class="text-on-surface-variant">Reviews</span></div>
          </div>
        </div>
      </section>

      <!-- 11. Navy & Gold Bulk Banner -->
      <section class="px-3">
        <div class="bg-navy text-on-navy rounded-xl p-4 border border-gold/40 flex flex-col gap-2.5">
          <h2 class="font-headline text-[15px] font-bold text-gold">Supporting Your Organisation&#39;s Uniform Requirements</h2>
          <p class="text-[11px] text-on-navy/85">Contact our team to discuss bulk quantities, product specifications and custom rank requirements.</p>
          <div class="grid grid-cols-2 gap-2">
            <a href="bulk-order.php" class="min-h-[44px] rounded-lg bg-gold text-on-gold text-[12px] font-bold flex items-center justify-center text-center px-2">Request Bulk Quote</a>
            <a href="contact.php" class="min-h-[44px] rounded-lg border border-gold text-gold text-[12px] font-bold flex items-center justify-center text-center px-2">Contact Our Team</a>
          </div>
        </div>
      </section>

      <!-- 12, 13, 14. Policies, Business Info & Inline WhatsApp -->
      <section class="px-3 flex flex-col gap-2.5">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2 text-xs">
          <h2 class="font-headline text-[14px] font-bold text-navy">Business Information</h2>
          <p class="text-[11px] text-on-surface-variant">support@rrenterprises.in · +91 99999 99999 · Mon–Sat 9:30 AM – 6:30 PM · GSTIN: 07AAACR1234F1Z5</p>
          <div class="grid grid-cols-2 gap-2 pt-1">
            <a href="https://wa.me/919999999999" target="_blank" rel="noopener noreferrer" class="min-h-[44px] rounded-lg bg-whatsapp text-on-whatsapp text-[12px] font-bold flex items-center justify-center gap-1">
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chat</span><span>WhatsApp</span>
            </a>
            <button type="button" class="min-h-[44px] rounded-lg border border-navy text-navy text-[12px] font-bold">Share About Us</button>
          </div>
        </div>
      </section>

      <!-- 15. Closing Banner -->
      <section class="px-3">
        <div class="bg-surface-card border border-gold rounded-xl p-4 text-center flex flex-col gap-2">
          <h2 class="font-headline text-[15px] font-bold text-navy">Find the Right Accessories for Your Uniform</h2>
          <p class="text-[11px] text-on-surface-variant">Explore our collection or contact our team for assistance.</p>
          <a href="shop.php" class="min-h-[44px] rounded-lg bg-gold text-on-gold text-xs font-bold flex items-center justify-center">Shop Now</a>
        </div>
      </section>
    </main>

    <!-- Mobile Navy Footer (About Us, Contact, Support, Bulk Enquiry links) -->
    <footer class="bg-navy text-on-navy mt-6 px-4 py-7 flex flex-col gap-5">
      <div class="flex flex-col gap-2.5">
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-9 w-auto object-contain self-start rounded bg-surface-card p-1">
        <p class="font-body text-[12px] text-on-navy/80 leading-relaxed">Uniform accessories for Indian Navy, Indian Army, and Merchant Navy personnel.</p>
      </div>
      <div class="flex flex-wrap gap-x-4 gap-y-2 text-[12px] text-on-navy/85">
        <a href="about.php" class="text-gold font-semibold">About Us</a>
        <a href="contact.php" class="hover:text-gold">Contact</a>
        <a href="support.php" class="hover:text-gold">Support</a>
        <a href="bulk-order.php" class="hover:text-gold">Bulk Enquiry</a>
      </div>
      <div class="flex flex-col gap-2">
        <h3 class="font-headline text-[12px] font-bold text-gold uppercase tracking-wider">Follow Us</h3>
        <div class="flex items-center gap-2">
          <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="w-11 h-11 rounded-full bg-navy-light border border-gold/40 text-gold inline-flex items-center justify-center"><svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M7.5 2h9A5.5 5.5 0 0 1 22 7.5v9a5.5 5.5 0 0 1-5.5 5.5h-9A5.5 5.5 0 0 1 2 16.5v-9A5.5 5.5 0 0 1 7.5 2zm4.5 5.2A4.8 4.8 0 1 0 16.8 12 4.8 4.8 0 0 0 12 7.2z"></path></svg></a>
          <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="w-11 h-11 rounded-full bg-navy-light border border-gold/40 text-gold inline-flex items-center justify-center"><svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"></path></svg></a>
          <a href="https://youtube.com" target="_blank" rel="noopener noreferrer" aria-label="YouTube" class="w-11 h-11 rounded-full bg-navy-light border border-gold/40 text-gold inline-flex items-center justify-center"><svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2 31.2 31.2 0 0 0 0 12a31.2 31.2 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1A31.2 31.2 0 0 0 24 12a31.2 31.2 0 0 0-.5-5.8zM9.6 15.6V8.4l6.3 3.6-6.3 3.6z"></path></svg></a>
          <a href="https://t.me" target="_blank" rel="noopener noreferrer" aria-label="Telegram" class="w-11 h-11 rounded-full bg-navy-light border border-gold/40 text-gold inline-flex items-center justify-center"><svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M21.9 3.6 2.7 11c-1.3.5-1.3 1.3-.2 1.6l4.9 1.5 11.4-7.2c.5-.3 1-.1.6.2l-9.2 8.3-.3 5.1c.5 0 .8-.2 1.1-.5l2.6-2.5 5.4 4c1 .6 1.7.3 1.9-.9l3.5-16.5c.3-1.4-.5-2-1.5-1.5z"></path></svg></a>
          <a href="https://x.com" target="_blank" rel="noopener noreferrer" aria-label="X" class="w-11 h-11 rounded-full bg-navy-light border border-gold/40 text-gold inline-flex items-center justify-center"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"></path></svg></a>
        </div>
      </div>
      <div class="border-t border-on-navy/15 pt-4 flex flex-col gap-3">
        <div class="flex items-center justify-between flex-wrap gap-2">
          <span class="font-label text-[11px] font-semibold text-gold">GSTIN: 07AAACR1234F1Z5</span>
          <a href="tel:+919999999999" class="font-label text-[11px] text-gold">+91 99999 99999</a>
        </div>
        <div class="flex items-center gap-1.5 flex-wrap">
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

    <!-- Fixed 5-Tab Mobile Bottom Navigation -->
    <nav id="m-bottom-nav" aria-label="Primary Mobile Navigation" style="padding-bottom: env(safe-area-inset-bottom, 0px);" class="fixed bottom-0 inset-x-0 z-50 bg-navy text-on-navy border-t border-gold/40 shadow-lg">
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
      const drawer = document.getElementById('mobile-drawer');
      const bottomNav = document.getElementById('m-bottom-nav');
      const searchInput = document.getElementById('m-search-input');
      document.getElementById('mobile-menu-open').addEventListener('click', () => { drawer.classList.remove('hidden'); bottomNav.classList.add('hidden'); });
      document.getElementById('mobile-menu-close').addEventListener('click', () => { drawer.classList.add('hidden'); bottomNav.classList.remove('hidden'); });
      document.getElementById('mobile-drawer-backdrop').addEventListener('click', () => { drawer.classList.add('hidden'); bottomNav.classList.remove('hidden'); });
      document.getElementById('m-bottom-search').addEventListener('click', () => searchInput.focus());
    })();
  </script>


</body></html>