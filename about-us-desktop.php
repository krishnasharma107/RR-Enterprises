<?php $pageTitle = 'About Us — RR Enterprises'; ?>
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
          <a href="bulk-order.php" class="text-gold hover:underline font-semibold">Bulk Orders</a>
        </div>
      </div>
    </div>

    <!-- Sticky Desktop Header + Mega-Menu -->
    <?php include __DIR__ . '/includes/storefront/header-desktop-1.php'; ?>


    <main id="about-app" class="flex-1 flex flex-col gap-10 pb-16">

      <!-- 1. Breadcrumb -->
      <section class="bg-surface-card border-b border-outline-variant py-3.5 px-6">
        <div class="max-w-7xl mx-auto">
          <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs text-on-surface-variant">
            <a href="index.php" class="hover:text-navy">Home</a>
            <span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span>
            <span class="text-navy font-semibold" aria-current="page">About Us</span>
          </nav>
        </div>
      </section>

      <!-- 2. Hero (Navy with Gold Accents & Product Photography Only) -->
      <section class="px-6">
        <div class="max-w-7xl mx-auto bg-navy text-on-navy rounded-2xl overflow-hidden border border-gold/30 shadow-md grid grid-cols-12 items-center">
          <div class="col-span-6 p-10 flex flex-col gap-4">
            <span class="inline-flex items-center px-3 py-1 rounded-full bg-gold/20 text-gold font-label text-xs font-bold tracking-wider uppercase self-start">ABOUT RR ENTERPRISES</span>
            <h1 class="font-headline text-4xl font-bold text-on-navy leading-tight">Precision in Every Detail</h1>
            <p class="text-base text-on-navy/85 max-w-lg leading-relaxed">Premium uniform accessories designed to complement professional appearance and identity.</p>
            <div class="flex flex-wrap items-center gap-3 pt-2">
              <a href="shop.php" class="min-h-[48px] px-6 rounded-lg bg-gold text-on-gold font-title text-sm font-bold inline-flex items-center gap-2 hover:opacity-95">
                <span>Explore Our Collection</span>
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
              </a>
              <a href="contact.php" class="min-h-[48px] px-6 rounded-lg border border-gold text-gold font-title text-sm font-bold inline-flex items-center hover:bg-navy-light">Contact Us</a>
            </div>
          </div>

          <div class="col-span-6 p-6 grid grid-cols-2 gap-3 bg-navy-light/50">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Gold embroidered epaulettes" class="w-full h-40 object-cover rounded-xl border border-gold/30">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrAaMy28-7IVNhfgn5jgXrUpeNYX2zog7PNvKt6Rl_QY-m5M3Of1afEVOGAto6QqG6f7aX4wy2xua8o346ICLf-W94xNsfnij2FOiYYVVFvlHjC65ak6JqAzXN7h6h9hqckN9lVXotE3ZMz4qFhxnn4huP04fMzOGw2p4ctCtMV-dotR7cD8sggHRHl8-oWZ68ckqXuqxNZ_JqJF_rlJihL6Wun4OfcgCsU-rF_PuLz9c5k89bN_Bz56ap32YD0JJQ" alt="Officer peak cap" class="w-full h-40 object-cover rounded-xl border border-gold/30">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrDsluQrgRiFFJOLi5f2doui5h7CbyKm7yqQ643853dWYYiXide0BnpouieFDxCcKmft-DTcHZAiPTUOVaJmw_8oOKkAt3bDXgJfYwN1L4zTMVPaZRiHgm3Ejyd722I4IOvkgBWZPb273CxPhx5WNudNMEFz5lNPVqvMRwVklql5kxPNb4sV-5BthWmAuRM9uxveEbysfN3N5c_COqW5t-gUMShk4ihQirKUBASYeTfk1Cv_" alt="Uniform parade belt with brass buckle" class="w-full h-40 object-cover rounded-xl border border-gold/30">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrDFfyyPPSQpuzouwLg23ZdTO37Hyz4VPYu9ei0CbBtHtB09LAw_JxIQD0bnHZcmLPCFoTesU-N-Bf_yKaYvF6uWM39A7MFfzH2h-nsUCB0QQl9WxwdFxEMlolXaWV8UxGJVQK3jAZtezpCvCXPZqvqegNbuRQ71PZPgZRvPuBzQHX2wW1jnajSZShsXlNvcu3MGMexQ6y2GVatmhZPNQJsw-xAl1db15MF-lXhEKICUKl9XgHs" alt="Naval anchor rank badge" class="w-full h-40 object-cover rounded-xl border border-gold/30">
          </div>
        </div>
      </section>

      <!-- 3. Our Story (Two Columns) -->
      <section class="max-w-7xl mx-auto w-full px-6 grid grid-cols-12 gap-8 items-center">
        <div class="col-span-5">
          <img src="https://lh3.googleusercontent.com/aida/ALJJyrBaVurEUrccfKO2FGyyzG-kOqotxvs9SooCngNMa2cSHZ3jy6CS-DGPl4ABarDktY1fgQ35ObDcsdJNiCWIG_JHuEOR-UytrhO5xcmcIyhaYnlIcvjfqQEO-LvbAKrpNpGEzWeuJZiZsA7XbDfSsKlgDcRnj_VCyqs68fgQ1H3C493wv7_V1RnNu6Xn8NBY_hQ8KKSRFKji7MVmQMWPpV48NhJk7U7kDW6lUAsBbjB4-e-cW-tA0qMPkBN4GZI" alt="Officer uniform cap and gold embroidery detail" class="w-full h-72 object-cover rounded-2xl border border-outline-variant shadow-sm">
        </div>
        <div class="col-span-7 flex flex-col gap-3">
          <h2 class="font-headline text-2xl font-bold text-navy">Our Story</h2>
          <p class="text-sm text-on-surface-variant leading-relaxed max-w-prose">RR Enterprises focuses on providing uniform accessories for customers across maritime, defence-related and professional sectors. Our collection brings together epaulettes, caps, belts, badges and other uniform essentials, with an emphasis on product quality, attention to detail and customer satisfaction.</p>
        </div>
      </section>

      <!-- 4. Mission and Vision (Target & Compass Icons) -->
      <section class="max-w-7xl mx-auto w-full px-6 grid grid-cols-2 gap-6">
        <div class="bg-surface-card border border-outline-variant rounded-2xl p-6 shadow-sm flex flex-col gap-3">
          <div class="w-11 h-11 rounded-xl bg-gold-soft text-navy flex items-center justify-center">
            <span class="material-symbols-outlined text-[24px]" aria-hidden="true">track_changes</span>
          </div>
          <h2 class="font-headline text-lg font-bold text-navy">Our Mission</h2>
          <p class="text-sm text-on-surface-variant leading-relaxed">To provide dependable uniform accessories through attention to detail, transparent product information and customer-focused service.</p>
        </div>
        <div class="bg-surface-card border border-outline-variant rounded-2xl p-6 shadow-sm flex flex-col gap-3">
          <div class="w-11 h-11 rounded-xl bg-gold-soft text-navy flex items-center justify-center">
            <span class="material-symbols-outlined text-[24px]" aria-hidden="true">explore</span>
          </div>
          <h2 class="font-headline text-lg font-bold text-navy">Our Vision</h2>
          <p class="text-sm text-on-surface-variant leading-relaxed">To become a trusted destination for individuals and organisations seeking professional uniform accessories.</p>
        </div>
      </section>

      <!-- 5. Core Values (4 Columns, Gold Icons) -->
      <section class="max-w-7xl mx-auto w-full px-6 flex flex-col gap-4">
        <h2 class="font-headline text-2xl font-bold text-navy">Core Values</h2>
        <div class="grid grid-cols-4 gap-4">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-5 shadow-sm flex flex-col gap-2">
            <span class="material-symbols-outlined text-gold-dark text-[26px]" aria-hidden="true">workspace_premium</span>
            <h3 class="font-title text-sm font-bold text-navy">Quality</h3>
            <p class="text-xs text-on-surface-variant">Consistent materials and clean finishing across every item.</p>
          </div>
          <div class="bg-surface-card border border-outline-variant rounded-xl p-5 shadow-sm flex flex-col gap-2">
            <span class="material-symbols-outlined text-gold-dark text-[26px]" aria-hidden="true">verified_user</span>
            <h3 class="font-title text-sm font-bold text-navy">Integrity</h3>
            <p class="text-xs text-on-surface-variant">Clear pricing, honest specifications, and transparent policies.</p>
          </div>
          <div class="bg-surface-card border border-outline-variant rounded-xl p-5 shadow-sm flex flex-col gap-2">
            <span class="material-symbols-outlined text-gold-dark text-[26px]" aria-hidden="true">support_agent</span>
            <h3 class="font-title text-sm font-bold text-navy">Customer First</h3>
            <p class="text-xs text-on-surface-variant">Responsive assistance for individual and institutional orders.</p>
          </div>
          <div class="bg-surface-card border border-outline-variant rounded-xl p-5 shadow-sm flex flex-col gap-2">
            <span class="material-symbols-outlined text-gold-dark text-[26px]" aria-hidden="true">straighten</span>
            <h3 class="font-title text-sm font-bold text-navy">Attention to Detail</h3>
            <p class="text-xs text-on-surface-variant">Accurate rank stripes, proportions, and hardware alignment.</p>
          </div>
        </div>
      </section>

      <!-- 6. Explore Our Specialisations (8 Category Cards, 4 Columns) -->
      <section class="max-w-7xl mx-auto w-full px-6 flex flex-col gap-4">
        <h2 class="font-headline text-2xl font-bold text-navy">Explore Our Specialisations</h2>
        <div class="grid grid-cols-4 gap-4">
          <a href="category.php?slug=indian-navy" class="bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm hover:border-gold flex flex-col">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrBaVurEUrccfKO2FGyyzG-kOqotxvs9SooCngNMa2cSHZ3jy6CS-DGPl4ABarDktY1fgQ35ObDcsdJNiCWIG_JHuEOR-UytrhO5xcmcIyhaYnlIcvjfqQEO-LvbAKrpNpGEzWeuJZiZsA7XbDfSsKlgDcRnj_VCyqs68fgQ1H3C493wv7_V1RnNu6Xn8NBY_hQ8KKSRFKji7MVmQMWPpV48NhJk7U7kDW6lUAsBbjB4-e-cW-tA0qMPkBN4GZI" alt="Indian Navy accessories" class="w-full h-40 object-cover">
            <div class="p-4 flex flex-col gap-1 flex-1">
              <h3 class="font-title text-sm font-bold text-navy">Indian Navy</h3>
              <p class="text-xs text-on-surface-variant flex-1">Peak caps, rank insignia, and naval uniform essentials.</p>
              <span class="text-xs font-bold text-navy underline pt-1">Explore Category</span>
            </div>
          </a>
          <a href="category.php?slug=indian-army" class="bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm hover:border-gold flex flex-col">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrBSAjCvf1jRuMTGOMzKmU3xVjl29uFcLYMbb2VhzPipBf5A5vVsb-TbMHwP4Vk2Yx20KR2oEa6zDwUzSU6UFRAcKXe5VEPKsSCXs_Nu92zxi-Z7JJ5DS_DGu3pKOftuHtAg1Tb056xZTdVa35JEBc9GMPJ7ors1-NP5F1r_irezhcGVoT8tE1NeS-jQ55t9ZA6bYJ8hLPzRmSZbfMkLTfXZWTdkDXySN4rWkBIySzGKrjuf5jy2MBPeat_3dFEXZ24" alt="Indian Army accessories" class="w-full h-40 object-cover">
            <div class="p-4 flex flex-col gap-1 flex-1">
              <h3 class="font-title text-sm font-bold text-navy">Indian Army</h3>
              <p class="text-xs text-on-surface-variant flex-1">Woollen berets, badges, belts, and ceremonial gear.</p>
              <span class="text-xs font-bold text-navy underline pt-1">Explore Category</span>
            </div>
          </a>
          <a href="category.php?slug=merchant-navy" class="bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm hover:border-gold flex flex-col">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrAaMy28-7IVNhfgn5jgXrUpeNYX2zog7PNvKt6Rl_QY-m5M3Of1afEVOGAto6QqG6f7aX4wy2xua8o346ICLf-W94xNsfnij2FOiYYVVFvlHjC65ak6JqAzXN7h6h9hqckN9lVXotE3ZMz4qFhxnn4huP04fMzOGw2p4ctCtMV-dotR7cD8sggHRHl8-oWZ68ckqXuqxNZ_JqJF_rlJihL6Wun4OfcgCsU-rF_PuLz9c5k89bN_Bz56ap32YD0JJQ" alt="Merchant Navy accessories" class="w-full h-40 object-cover">
            <div class="p-4 flex flex-col gap-1 flex-1">
              <h3 class="font-title text-sm font-bold text-navy">Merchant Navy</h3>
              <p class="text-xs text-on-surface-variant flex-1">Deck and engineering rank epaulettes, caps, and kits.</p>
              <span class="text-xs font-bold text-navy underline pt-1">Explore Category</span>
            </div>
          </a>
          <a href="category.php?slug=epaulettes" class="bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm hover:border-gold flex flex-col">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Epaulettes" class="w-full h-40 object-cover">
            <div class="p-4 flex flex-col gap-1 flex-1">
              <h3 class="font-title text-sm font-bold text-navy">Epaulettes</h3>
              <p class="text-xs text-on-surface-variant flex-1">Slip-on and rigid shoulder boards across ranks.</p>
              <span class="text-xs font-bold text-navy underline pt-1">Explore Category</span>
            </div>
          </a>
          <a href="category.php?slug=caps-berets" class="bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm hover:border-gold flex flex-col">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrBaVurEUrccfKO2FGyyzG-kOqotxvs9SooCngNMa2cSHZ3jy6CS-DGPl4ABarDktY1fgQ35ObDcsdJNiCWIG_JHuEOR-UytrhO5xcmcIyhaYnlIcvjfqQEO-LvbAKrpNpGEzWeuJZiZsA7XbDfSsKlgDcRnj_VCyqs68fgQ1H3C493wv7_V1RnNu6Xn8NBY_hQ8KKSRFKji7MVmQMWPpV48NhJk7U7kDW6lUAsBbjB4-e-cW-tA0qMPkBN4GZI" alt="Officer Caps" class="w-full h-40 object-cover">
            <div class="p-4 flex flex-col gap-1 flex-1">
              <h3 class="font-title text-sm font-bold text-navy">Officer Caps</h3>
              <p class="text-xs text-on-surface-variant flex-1">Structured peak caps with embroidered visors and chin straps.</p>
              <span class="text-xs font-bold text-navy underline pt-1">Explore Category</span>
            </div>
          </a>
          <a href="category.php?slug=belts" class="bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm hover:border-gold flex flex-col">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrDsluQrgRiFFJOLi5f2doui5h7CbyKm7yqQ643853dWYYiXide0BnpouieFDxCcKmft-DTcHZAiPTUOVaJmw_8oOKkAt3bDXgJfYwN1L4zTMVPaZRiHgm3Ejyd722I4IOvkgBWZPb273CxPhx5WNudNMEFz5lNPVqvMRwVklql5kxPNb4sV-5BthWmAuRM9uxveEbysfN3N5c_COqW5t-gUMShk4ihQirKUBASYeTfk1Cv_" alt="Uniform Belts" class="w-full h-40 object-cover">
            <div class="p-4 flex flex-col gap-1 flex-1">
              <h3 class="font-title text-sm font-bold text-navy">Uniform Belts</h3>
              <p class="text-xs text-on-surface-variant flex-1">Parade and duty belts with solid brass buckles.</p>
              <span class="text-xs font-bold text-navy underline pt-1">Explore Category</span>
            </div>
          </a>
          <a href="category.php?slug=badges" class="bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm hover:border-gold flex flex-col">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrDFfyyPPSQpuzouwLg23ZdTO37Hyz4VPYu9ei0CbBtHtB09LAw_JxIQD0bnHZcmLPCFoTesU-N-Bf_yKaYvF6uWM39A7MFfzH2h-nsUCB0QQl9WxwdFxEMlolXaWV8UxGJVQK3jAZtezpCvCXPZqvqegNbuRQ71PZPgZRvPuBzQHX2wW1jnajSZShsXlNvcu3MGMexQ6y2GVatmhZPNQJsw-xAl1db15MF-lXhEKICUKl9XgHs" alt="Rank Badges" class="w-full h-40 object-cover">
            <div class="p-4 flex flex-col gap-1 flex-1">
              <h3 class="font-title text-sm font-bold text-navy">Rank Badges</h3>
              <p class="text-xs text-on-surface-variant flex-1">Collar badges, cap crests, and metal insignia.</p>
              <span class="text-xs font-bold text-navy underline pt-1">Explore Category</span>
            </div>
          </a>
          <a href="category.php?slug=shoes" class="bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm hover:border-gold flex flex-col">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrATUDeqvMI0ouHUiMUFLKGYDEmFmtSuNL1BObWz-2hL96llo4suHr_-i1weR7BezXu73nqilU6gfFmmxpIHNH8OWpliCjwsofcs2snAtp-TiVRnqUjMlEs_VBRS_Weu99Iq2uQsJvzhXVawAantwBSRRCN6AqSX_aaFRuFexV3IpOCpYYGIbE-DLYH2MagWapmnJwg9noA-OyiP4IQfkhBihxSLdNzxHpW6qxkZdq7HJVgp9Czzj2xQkKRO" alt="Uniform Shoes" class="w-full h-40 object-cover">
            <div class="p-4 flex flex-col gap-1 flex-1">
              <h3 class="font-title text-sm font-bold text-navy">Uniform Shoes</h3>
              <p class="text-xs text-on-surface-variant flex-1">White parade oxfords and black ceremonial footwear.</p>
              <span class="text-xs font-bold text-navy underline pt-1">Explore Category</span>
            </div>
          </a>
        </div>
      </section>

      <!-- 7. Who We Serve & 8. Why Choose RR Enterprises? -->
      <section class="max-w-7xl mx-auto w-full px-6 grid grid-cols-12 gap-6">
        <div class="col-span-6 bg-surface-card border border-outline-variant rounded-2xl p-6 shadow-sm flex flex-col gap-4">
          <h2 class="font-headline text-xl font-bold text-navy">Who We Serve</h2>
          <div class="grid grid-cols-2 gap-3 text-xs">
            <div class="flex items-center gap-2.5"><span class="material-symbols-outlined text-gold-dark text-[20px]">directions_boat</span><span class="font-semibold text-navy">Maritime Professionals</span></div>
            <div class="flex items-center gap-2.5"><span class="material-symbols-outlined text-gold-dark text-[20px]">anchor</span><span class="font-semibold text-navy">Merchant Navy Personnel</span></div>
            <div class="flex items-center gap-2.5"><span class="material-symbols-outlined text-gold-dark text-[20px]">school</span><span class="font-semibold text-navy">Maritime Students</span></div>
            <div class="flex items-center gap-2.5"><span class="material-symbols-outlined text-gold-dark text-[20px]">military_tech</span><span class="font-semibold text-navy">Training Academies</span></div>
            <div class="flex items-center gap-2.5"><span class="material-symbols-outlined text-gold-dark text-[20px]">apartment</span><span class="font-semibold text-navy">Shipping Companies</span></div>
            <div class="flex items-center gap-2.5"><span class="material-symbols-outlined text-gold-dark text-[20px]">storefront</span><span class="font-semibold text-navy">Uniform Suppliers</span></div>
            <div class="flex items-center gap-2.5"><span class="material-symbols-outlined text-gold-dark text-[20px]">person</span><span class="font-semibold text-navy">Individual Customers</span></div>
            <div class="flex items-center gap-2.5"><span class="material-symbols-outlined text-gold-dark text-[20px]">groups</span><span class="font-semibold text-navy">Institutional Bulk Buyers</span></div>
          </div>
        </div>

        <div class="col-span-6 bg-surface-card border border-outline-variant rounded-2xl p-6 shadow-sm flex flex-col gap-4">
          <h2 class="font-headline text-xl font-bold text-navy">Why Choose RR Enterprises?</h2>
          <div class="grid grid-cols-2 gap-3 text-xs">
            <div class="flex items-center gap-2"><span class="material-symbols-outlined text-rating-green text-[18px]">check_circle</span><span class="font-medium text-navy">Carefully Selected Products</span></div>
            <div class="flex items-center gap-2"><span class="material-symbols-outlined text-rating-green text-[18px]">check_circle</span><span class="font-medium text-navy">Detailed Product Specifications</span></div>
            <div class="flex items-center gap-2"><span class="material-symbols-outlined text-rating-green text-[18px]">check_circle</span><span class="font-medium text-navy">Transparent Pricing</span></div>
            <div class="flex items-center gap-2"><span class="material-symbols-outlined text-rating-green text-[18px]">check_circle</span><span class="font-medium text-navy">Secure Payment Options</span></div>
            <div class="flex items-center gap-2"><span class="material-symbols-outlined text-rating-green text-[18px]">check_circle</span><span class="font-medium text-navy">Bulk Enquiry Assistance</span></div>
            <div class="flex items-center gap-2"><span class="material-symbols-outlined text-rating-green text-[18px]">check_circle</span><span class="font-medium text-navy">Customer Support</span></div>
            <div class="flex items-center gap-2"><span class="material-symbols-outlined text-rating-green text-[18px]">check_circle</span><span class="font-medium text-navy">Convenient Online Shopping</span></div>
            <div class="flex items-center gap-2"><span class="material-symbols-outlined text-rating-green text-[18px]">check_circle</span><span class="font-medium text-navy">Delivery Tracking</span></div>
          </div>
        </div>
      </section>

      <!-- 9. Attention to Every Detail (Editorial Photo Grid) -->
      <section class="max-w-7xl mx-auto w-full px-6 flex flex-col gap-4">
        <h2 class="font-headline text-2xl font-bold text-navy">Attention to Every Detail</h2>
        <div class="grid grid-cols-3 gap-4">
          <div class="bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Epaulette stitching and gold stripe alignment" class="w-full h-44 object-cover">
            <div class="p-4"><h3 class="font-title text-sm font-bold text-navy">Epaulette Stitching &amp; Gold Stripe</h3><p class="text-xs text-on-surface-variant mt-1">Evenly spaced metallic stripes and reinforced edge stitching.</p></div>
          </div>
          <div class="bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrDFfyyPPSQpuzouwLg23ZdTO37Hyz4VPYu9ei0CbBtHtB09LAw_JxIQD0bnHZcmLPCFoTesU-N-Bf_yKaYvF6uWM39A7MFfzH2h-nsUCB0QQl9WxwdFxEMlolXaWV8UxGJVQK3jAZtezpCvCXPZqvqegNbuRQ71PZPgZRvPuBzQHX2wW1jnajSZShsXlNvcu3MGMexQ6y2GVatmhZPNQJsw-xAl1db15MF-lXhEKICUKl9XgHs" alt="Badge embroidery and metal finish" class="w-full h-44 object-cover">
            <div class="p-4"><h3 class="font-title text-sm font-bold text-navy">Badge Embroidery &amp; Fabric Texture</h3><p class="text-xs text-on-surface-variant mt-1">Crisp crest contours paired with structured backing cloth.</p></div>
          </div>
          <div class="bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrDsluQrgRiFFJOLi5f2doui5h7CbyKm7yqQ643853dWYYiXide0BnpouieFDxCcKmft-DTcHZAiPTUOVaJmw_8oOKkAt3bDXgJfYwN1L4zTMVPaZRiHgm3Ejyd722I4IOvkgBWZPb273CxPhx5WNudNMEFz5lNPVqvMRwVklql5kxPNb4sV-5BthWmAuRM9uxveEbysfN3N5c_COqW5t-gUMShk4ihQirKUBASYeTfk1Cv_" alt="Belt buckle and cap construction" class="w-full h-44 object-cover">
            <div class="p-4"><h3 class="font-title text-sm font-bold text-navy">Belt Buckle &amp; Cap Construction</h3><p class="text-xs text-on-surface-variant mt-1">Polished brass hardware and firm peak cap framing.</p></div>
          </div>
        </div>
      </section>

      <!-- 10. Optional Verified Data Sections (Shown only when verified data exists) -->
      <section class="max-w-7xl mx-auto w-full px-6 flex flex-col gap-4">
        <div class="flex items-center justify-between">
          <h2 class="font-headline text-xl font-bold text-navy">Verified Storefront Highlights</h2>
          <span class="px-3 py-1 rounded-full bg-gold-soft text-navy text-[11px] font-bold">Shown only when verified data exists in admin</span>
        </div>
        <div class="grid grid-cols-3 gap-4">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-5 text-center">
            <span class="font-headline text-2xl font-bold text-navy tabular-nums">120+</span>
            <p class="text-xs text-on-surface-variant mt-0.5">Active Catalogue Products</p>
          </div>
          <div class="bg-surface-card border border-outline-variant rounded-xl p-5 text-center">
            <span class="font-headline text-2xl font-bold text-navy tabular-nums">8</span>
            <p class="text-xs text-on-surface-variant mt-0.5">Uniform Accessory Categories</p>
          </div>
          <div class="bg-surface-card border border-outline-variant rounded-xl p-5 text-center">
            <span class="font-headline text-2xl font-bold text-navy tabular-nums">4.8 / 5</span>
            <p class="text-xs text-on-surface-variant mt-0.5">Approved Verified-Purchase Reviews</p>
          </div>
        </div>
        <!-- Approved Verified Review Sample -->
        <div class="bg-surface-card border border-outline-variant rounded-xl p-5 flex items-center justify-between gap-4 text-xs">
          <div>
            <div class="flex items-center gap-2">
              <strong class="text-navy">Capt. A. Deshmukh</strong>
              <span class="px-2 py-0.5 rounded bg-rating-green text-on-rating-green text-[10px] font-bold">Verified Purchase</span>
              <span class="text-on-surface-variant">02 Dec 2026</span>
            </div>
            <p class="text-on-surface-variant mt-1">&#34;Clean gold braid work on the Merchant Navy Captain epaulettes and prompt dispatch.&#34;</p>
          </div>
          <span class="font-bold text-navy shrink-0">5.0 ★</span>
        </div>
      </section>

      <!-- 11. Navy & Gold Bulk Requirements Banner -->
      <section class="max-w-7xl mx-auto w-full px-6">
        <div class="bg-navy text-on-navy rounded-2xl p-8 border border-gold/40 flex flex-wrap items-center justify-between gap-6">
          <div class="max-w-xl flex flex-col gap-2">
            <h2 class="font-headline text-2xl font-bold text-gold">Supporting Your Organisation&#39;s Uniform Requirements</h2>
            <p class="text-sm text-on-navy/85">Contact our team to discuss bulk quantities, product specifications and custom rank requirements.</p>
          </div>
          <div class="flex flex-wrap gap-3">
            <a href="bulk-order.php" class="min-h-[48px] px-6 rounded-lg bg-gold text-on-gold font-title text-sm font-bold inline-flex items-center">Request Bulk Quotation</a>
            <a href="contact.php" class="min-h-[48px] px-6 rounded-lg border border-gold text-gold font-title text-sm font-bold inline-flex items-center">Contact Our Team</a>
          </div>
        </div>
      </section>

      <!-- 12. Secure Shopping Strip & 13. Business Information Card & 14. Social Sharing -->
      <section class="max-w-7xl mx-auto w-full px-6 grid grid-cols-12 gap-6 items-start">
        <div class="col-span-7 bg-surface-card border border-outline-variant rounded-2xl p-6 shadow-sm flex flex-col gap-4">
          <h2 class="font-headline text-lg font-bold text-navy">Transparent Shopping &amp; Policies</h2>
          <div class="grid grid-cols-2 gap-3 text-xs text-navy font-semibold">
            <span>• Secure Online Payments (Razorpay)</span>
            <span>• Cash on Delivery where eligible</span>
            <span>• Order Tracking</span>
            <span>• Customer Support</span>
            <span>• Transparent Return Policies</span>
          </div>
          <div class="flex flex-wrap gap-4 text-xs font-bold text-navy underline pt-1">
            <a href="shipping-policy.php">Shipping Policy</a>
            <a href="return-policy.php">Return &amp; Refund Policy</a>
            <a href="privacy-policy.php">Privacy Policy</a>
            <a href="terms.php">Terms &amp; Conditions</a>
          </div>
          <div class="border-t border-outline-variant pt-4 flex flex-wrap items-center justify-between gap-3">
            <span class="text-xs font-bold text-navy">Share About Us Page</span>
            <div class="flex items-center gap-2">
              <button type="button" class="min-h-[40px] px-3.5 rounded-lg border border-navy text-navy text-xs font-bold">Copy Link</button>
              <button type="button" class="min-h-[40px] px-3.5 rounded-lg bg-navy text-on-navy text-xs font-bold">Share</button>
            </div>
          </div>
        </div>

        <div class="col-span-5 bg-surface-card border border-outline-variant rounded-2xl p-6 shadow-sm flex flex-col gap-2.5 text-xs">
          <h2 class="font-headline text-lg font-bold text-navy">Business Information</h2>
          <p class="font-bold text-navy">RR Enterprises</p>
          <p class="text-on-surface-variant">Email: support@rrenterprises.in</p>
          <p class="text-on-surface-variant">Phone / WhatsApp: +91 99999 99999</p>
          <p class="text-on-surface-variant">Hours: Mon–Sat, 9:30 AM – 6:30 PM IST</p>
          <p class="text-on-surface-variant font-semibold">GSTIN: 07AAACR1234F1Z5</p>
          <a href="contact.php" class="min-h-[44px] px-4 rounded-lg border border-navy text-navy font-title text-xs font-bold inline-flex items-center justify-center mt-2">View Contact Details</a>
        </div>
      </section>

      <!-- 15. Closing Banner -->
      <section class="max-w-7xl mx-auto w-full px-6">
        <div class="bg-surface-card border border-gold rounded-2xl p-8 text-center flex flex-col items-center gap-3 shadow-sm">
          <h2 class="font-headline text-2xl font-bold text-navy">Find the Right Accessories for Your Uniform</h2>
          <p class="text-sm text-on-surface-variant max-w-xl">Explore our collection or contact our team for assistance with your requirements.</p>
          <div class="flex flex-wrap justify-center gap-3 pt-2">
            <a href="shop.php" class="min-h-[48px] px-6 rounded-lg bg-gold text-on-gold font-title text-sm font-bold inline-flex items-center">Shop Now</a>
            <a href="bulk-order.php" class="min-h-[48px] px-6 rounded-lg border border-navy text-navy font-title text-sm font-bold inline-flex items-center">Request Bulk Quotation</a>
            <a href="contact.php" class="min-h-[48px] px-6 rounded-lg border border-outline-variant text-navy font-title text-sm font-semibold inline-flex items-center">Contact Us</a>
          </div>
        </div>
      </section>
    </main>

    <!-- Full Desktop Navy Footer (With About Us, Contact, Support, Bulk Enquiry links) -->
    <footer class="bg-navy text-on-navy mt-auto">
      <div class="max-w-7xl mx-auto px-6 py-12 grid grid-cols-12 gap-8">
        <div class="col-span-4 flex flex-col gap-3">
          <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-11 w-auto object-contain self-start rounded bg-surface-card p-1">
          <p class="text-xs text-on-navy/80">Uniform accessories for Indian Navy, Indian Army, and Merchant Navy personnel.</p>
          <p class="text-xs text-gold font-semibold">GSTIN: 07AAACR1234F1Z5</p>
        </div>
        <div class="col-span-2 flex flex-col gap-2 text-xs text-on-navy/80">
          <h3 class="font-headline text-sm font-bold text-gold uppercase">Company</h3>
          <a href="about.php" class="text-gold font-semibold">About Us</a>
          <a href="contact.php" class="hover:text-gold">Contact</a>
          <a href="support.php" class="hover:text-gold">Support</a>
          <a href="bulk-order.php" class="hover:text-gold">Bulk Enquiry</a>
        </div>
        <div class="col-span-2 flex flex-col gap-2 text-xs text-on-navy/80">
          <h3 class="font-headline text-sm font-bold text-gold uppercase">Quick Links</h3>
          <a href="category.php?slug=indian-navy" class="hover:text-gold">Indian Navy Gear</a>
          <a href="category.php?slug=indian-army" class="hover:text-gold">Indian Army Gear</a>
          <a href="category.php?slug=merchant-navy" class="hover:text-gold">Merchant Navy Gear</a>
        </div>
        <div class="col-span-2 flex flex-col gap-2 text-xs text-on-navy/80">
          <h3 class="font-headline text-sm font-bold text-gold uppercase">Policies</h3>
          <a href="shipping-policy.php" class="hover:text-gold">Shipping Policy</a>
          <a href="return-policy.php" class="hover:text-gold">Return &amp; Exchange</a>
          <a href="privacy-policy.php" class="hover:text-gold">Privacy Policy</a>
        </div>
        <div class="col-span-2 flex flex-col gap-3">
          <h3 class="font-headline text-sm font-bold text-gold uppercase">Follow Us</h3>
          <div class="flex flex-wrap items-center gap-2">
            <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="w-10 h-10 rounded-lg bg-navy-light text-gold flex items-center justify-center"><svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M7.75 2h8.5A5.75 5.75 0 0 1 22 7.75v8.5A5.75 5.75 0 0 1 16.25 22h-8.5A5.75 5.75 0 0 1 2 16.25v-8.5A5.75 5.75 0 0 1 7.75 2Z"></path></svg></a>
            <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="w-10 h-10 rounded-lg bg-navy-light text-gold flex items-center justify-center"><svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M13.5 9H16V6h-2.5C11.57 6 10 7.57 10 9.5V11H8v3h2v7h3v-7h2.5l.5-3H13V9.5c0-.28.22-.5.5-.5Z"></path></svg></a>
            <a href="https://youtube.com" target="_blank" rel="noopener noreferrer" aria-label="YouTube" class="w-10 h-10 rounded-lg bg-navy-light text-gold flex items-center justify-center"><svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M21.58 7.19a2.75 2.75 0 0 0-1.94-1.94C17.93 4.8 12 4.8 12 4.8s-5.93 0-7.64.45a2.75 2.75 0 0 0-1.94 1.94A28.7 28.7 0 0 0 2 12a28.7 28.7 0 0 0 .42 4.81 2.75 2.75 0 0 0 1.94 1.94c1.71.45 7.64.45 7.64.45s5.93 0 7.64-.45a2.75 2.75 0 0 0 1.94-1.94A28.7 28.7 0 0 0 22 12a28.7 28.7 0 0 0-.42-4.81ZM10 15V9l5.2 3-5.2 3Z"></path></svg></a>
            <a href="https://t.me" target="_blank" rel="noopener noreferrer" aria-label="Telegram" class="w-10 h-10 rounded-lg bg-navy-light text-gold flex items-center justify-center"><svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M21.4 4.6 3.5 11.5c-1.2.5-1.2 1.2-.2 1.5l4.6 1.4 10.6-6.7c.5-.3 1-.1.6.2l-8.6 7.8-.3 4.6c.5 0 .7-.2 1-.5l2.3-2.2 4.8 3.5c.9.5 1.5.2 1.7-.8l3.1-14.6c.3-1.2-.5-1.8-1.7-1.1Z"></path></svg></a>
            <a href="https://x.com" target="_blank" rel="noopener noreferrer" aria-label="X" class="w-10 h-10 rounded-lg bg-navy-light text-gold flex items-center justify-center"><svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M18.24 3H21l-6.56 7.5L22 21h-5.95l-4.66-6.1L6.06 21H3.3l7.02-8.02L3 3h6.1l4.21 5.56L18.24 3Z"></path></svg></a>
          </div>
        </div>
      </div>
      <div class="border-t border-on-navy/10">
        <div class="max-w-7xl mx-auto px-6 py-4 flex flex-wrap items-center justify-between gap-4 text-xs">
          <div class="flex gap-2">
            <span class="px-2 py-0.5 rounded bg-navy-light">UPI</span>
            <span class="px-2 py-0.5 rounded bg-navy-light">Visa</span>
            <span class="px-2 py-0.5 rounded bg-navy-light">Mastercard</span>
            <span class="px-2 py-0.5 rounded bg-navy-light">RuPay</span>
            <span class="px-2 py-0.5 rounded bg-navy-light text-gold">COD</span>
          </div>
          <p class="text-on-navy/70">© 2026 RR Enterprises. All rights reserved.</p>
        </div>
      </div>
    </footer>
  </div>


</body></html>