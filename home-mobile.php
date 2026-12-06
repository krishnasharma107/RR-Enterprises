<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>RR Enterprises — Defence Uniform Accessories</title>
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
            'slide-transition': '300ms',
          },
        },
      },
    };
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Poppins:wght@500;600;700&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>
    html, body { font-family: 'Inter', sans-serif; }
    .material-symbols-outlined, .material-symbols-rounded, .material-symbols-sharp, .material-icons { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; }
  </style>
</head>
<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-24 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">

    <!-- Compact Mobile Header (Logo image only at 36px height) -->
    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm">
      <div class="flex items-center justify-between gap-2 px-3 py-2">
        <div class="flex items-center gap-2 min-w-0">
          <button id="mobile-menu-open" type="button" aria-label="Open navigation menu" aria-controls="mobile-drawer" aria-expanded="false" class="inline-flex items-center justify-center w-11 h-11 rounded-full text-navy hover:bg-surface transition-colors duration-state-change shrink-0">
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
          <a href="wishlist.php" aria-label="Wishlist" class="inline-flex items-center justify-center w-10 h-10 rounded-full text-navy hover:bg-surface transition-colors duration-state-change">
            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">favorite_border</span>
          </a>
          <a href="account.php" aria-label="Account" class="inline-flex items-center justify-center w-10 h-10 rounded-full text-navy hover:bg-surface transition-colors duration-state-change">
            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">person</span>
          </a>
          <a href="cart.php" aria-label="Shopping Cart" class="relative inline-flex items-center justify-center w-10 h-10 rounded-full text-navy hover:bg-surface transition-colors duration-state-change">
            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">shopping_cart</span>
            <span id="cart-badge" class="hidden absolute top-1 right-1 min-w-4 h-4 px-1 rounded-full bg-gold text-on-gold font-label text-[10px] font-bold flex items-center justify-center tabular-nums">0</span>
          </a>
        </div>
      </div>

      <!-- Full-Width Search Bar with Autocomplete -->
      <div class="px-3 pb-2.5">
        <form id="mobile-search-form" action="shop.php" method="GET" role="search" class="relative w-full">
          <div class="flex items-center bg-surface border border-outline-variant rounded-full px-3 py-1 focus-within:border-navy">
            <span class="material-symbols-outlined text-on-surface-variant text-[20px] mr-2" aria-hidden="true">search</span>
            <input id="mobile-search-input" name="q" type="search" aria-label="Search for badge, cap, belt, shoes, epaulettes" placeholder="Search badge, cap, belt, shoes..." role="combobox" aria-expanded="false" aria-autocomplete="list" aria-controls="mobile-search-suggestions" autocomplete="off" class="w-full border-0 bg-transparent text-[13px] text-navy placeholder:text-on-surface-variant focus:ring-0 p-1.5">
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
            <li><a href="index.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg bg-navy text-on-navy font-title text-[14px] font-semibold">Home</a></li>
            <li><a href="shop.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Shop All Accessories</a></li>
            <li><a href="category.php?slug=indian-navy" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Indian Navy</a></li>
            <li><a href="category.php?slug=indian-army" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Indian Army</a></li>
            <li><a href="category.php?slug=merchant-navy" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Merchant Navy</a></li>
            <li><a href="about.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">About Us</a></li>
            <li><a href="contact.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Contact Support</a></li>
          </ul>
        </div>
        <div class="border-t border-outline-variant pt-3">
          <p class="font-label text-[12px] text-on-surface-variant">Premium Quality Accessories • Pan India Delivery</p>
        </div>
      </nav>
    </div>

    <!-- Natural-Scrolling Announcement Strip -->
    <div class="bg-navy text-on-navy px-2 py-2">
      <div class="grid grid-cols-3 divide-x divide-on-navy/20 text-center items-center">
        <div class="flex items-center justify-center gap-1 px-1">
          <span class="material-symbols-outlined text-gold text-[15px] shrink-0" aria-hidden="true">local_shipping</span>
          <span class="font-label text-[11px] font-medium leading-tight">Free Ship ₹999+</span>
        </div>
        <div class="flex items-center justify-center gap-1 px-1">
          <span class="material-symbols-outlined text-gold text-[15px] shrink-0" aria-hidden="true">payments</span>
          <span class="font-label text-[11px] font-medium leading-tight">COD Available</span>
        </div>
        <div class="flex items-center justify-center gap-1 px-1">
          <span class="material-symbols-outlined text-gold text-[15px] shrink-0" aria-hidden="true">verified_user</span>
          <span class="font-label text-[11px] font-medium leading-tight">GST Invoice</span>
        </div>
      </div>
    </div>

    <main class="flex-1 flex flex-col gap-6">
      <!-- Swipe-Enabled Hero Carousel -->
      <section aria-label="Featured Collections" class="relative overflow-hidden bg-navy">
        <div id="hero-track" class="flex transition-transform duration-slide-transition ease-out">
          <!-- Slide 1: Indian Navy -->
          <div class="relative w-full shrink-0 min-h-60 flex items-center">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrAMLcAMuFE6A7ScTJG5s8k6kx5LbctbYJ1kCmvl753LbTXh8hUbIhf9K5wh4SU4A7vqPby8qbGgpXVPd7lMH-YlrAIoIRX9kPOlCq3u-gFkYQ8mN-GXKyIAuB5S1ddGmEClGH6FppyVk2thN1f6FmQE21EDgOXoxCKe1EM5Xcz2P1Ap29sVfRVQTh6AcjZ-3FzQpybwJcj-pnfFH03pXnASJdW_u04_cc-cORKBFiKN_DL3VxZCY0ukKWas" alt="Indian Navy Uniforms and Epaulettes" class="absolute inset-0 w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-navy/95 via-navy/75 to-transparent"></div>
            <div class="relative z-10 px-4 py-6 max-w-[82%] flex flex-col gap-2">
              <div class="flex items-center gap-2">
                <span class="w-5 h-0.5 bg-gold"></span>
                <span class="font-label text-[11px] font-semibold uppercase tracking-widest text-gold-soft">Premium Collection</span>
              </div>
              <h1 class="font-headline text-[24px] leading-tight font-bold text-on-navy uppercase tracking-wide">Indian Navy</h1>
              <p class="font-title text-[13px] font-medium text-gold-soft">Uniforms &amp; Accessories</p>
              <p class="font-body text-[12px] leading-snug text-on-navy/90">Rank badges, epaulettes, belts, caps and uniform essentials.</p>
              <div class="pt-1">
                <a href="category.php?slug=indian-navy" class="inline-flex items-center justify-center gap-1.5 px-4 py-2 min-h-[40px] rounded-full bg-gold text-on-gold font-title text-[13px] font-semibold hover:opacity-95 transition-opacity">
                  <span>Shop Navy</span>
                  <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                </a>
              </div>
            </div>
          </div>

          <!-- Slide 2: Indian Army -->
          <div class="relative w-full shrink-0 min-h-60 flex items-center">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrAXQhAYTPw1HG5vQ8qfdV7JXzjXE90JY3smWZ8lMMeRCd73y28QQjlTcq1_WhHcUzjMEyh9z9aYjUvuYz9kyXsJhbKmo7l0RgBA6MV8kF-bc1lkb6EX-pWHp6k8stJE-EIQC-bUpOH_dMkQMD5VYZP-ToGmNbkcwyJ92pdleDcdmrPeF3R_Qv6cYlg869VM3w1RLoRrjCBcXN-o-XBTLOHgWFWVOvMLlOKDfrzLzKKqwrwW02K8jVAQSj51" alt="Indian Army Ceremonial Uniform Accessories" class="absolute inset-0 w-full h-full object-cover" loading="lazy">
            <div class="absolute inset-0 bg-gradient-to-r from-navy/95 via-navy/75 to-transparent"></div>
            <div class="relative z-10 px-4 py-6 max-w-[82%] flex flex-col gap-2">
              <div class="flex items-center gap-2">
                <span class="w-5 h-0.5 bg-gold"></span>
                <span class="font-label text-[11px] font-semibold uppercase tracking-widest text-gold-soft">Ceremonial &amp; Field</span>
              </div>
              <h2 class="font-headline text-[24px] leading-tight font-bold text-on-navy uppercase tracking-wide">Indian Army</h2>
              <p class="font-title text-[13px] font-medium text-gold-soft">Berets, Badges &amp; Boots</p>
              <p class="font-body text-[12px] leading-snug text-on-navy/90">Olive berets, brass insignia, tactical belts and safety boots.</p>
              <div class="pt-1">
                <a href="category.php?slug=indian-army" class="inline-flex items-center justify-center gap-1.5 px-4 py-2 min-h-[40px] rounded-full bg-gold text-on-gold font-title text-[13px] font-semibold hover:opacity-95 transition-opacity">
                  <span>Shop Army</span>
                  <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                </a>
              </div>
            </div>
          </div>

          <!-- Slide 3: Merchant Navy -->
          <div class="relative w-full shrink-0 min-h-60 flex items-center">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrDJbysnMgJkOEtAaL6uBSA_QWQQ8O98ZawoONEjptWsrxgymP7S9Ul3RHKwLrlRatGRwTeAIExexlztXEb7vx0A358nBWjHI22v0293kaI8mNyG4VoVTgVFbxWeuN-7Rv_uKfqwkDovnjPohYmRH7nhGhM5Vo1UI27uAHuIrlL0paGnTIIwAczsu1Ey8dS6BUu3MrofSFsmo0btJDh2wwc70w5NW_yBdN6xKf2npO6tTfTROKI9CqJEHunrKPzXXw" alt="Merchant Navy Officer Caps and Gear" class="absolute inset-0 w-full h-full object-cover" loading="lazy">
            <div class="absolute inset-0 bg-gradient-to-r from-navy/95 via-navy/75 to-transparent"></div>
            <div class="relative z-10 px-4 py-6 max-w-[82%] flex flex-col gap-2">
              <div class="flex items-center gap-2">
                <span class="w-5 h-0.5 bg-gold"></span>
                <span class="font-label text-[11px] font-semibold uppercase tracking-widest text-gold-soft">Maritime Standard</span>
              </div>
              <h2 class="font-headline text-[24px] leading-tight font-bold text-on-navy uppercase tracking-wide">Merchant Navy</h2>
              <p class="font-title text-[13px] font-medium text-gold-soft">Officer Caps &amp; Epaulettes</p>
              <p class="font-body text-[12px] leading-snug text-on-navy/90">Crisp white peaked caps, gold bullion stripes and uniform gear.</p>
              <div class="pt-1">
                <a href="category.php?slug=merchant-navy" class="inline-flex items-center justify-center gap-1.5 px-4 py-2 min-h-[40px] rounded-full bg-gold text-on-gold font-title text-[13px] font-semibold hover:opacity-95 transition-opacity">
                  <span>Shop Merchant Navy</span>
                  <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                </a>
              </div>
            </div>
          </div>
        </div>

        <!-- Carousel Pagination Dots -->
        <div class="absolute bottom-3 inset-x-0 z-20 flex items-center justify-center gap-2" role="tablist" aria-label="Hero slides">
          <button type="button" class="hero-dot w-2.5 h-2.5 rounded-full bg-gold transition-colors" data-slide="0" aria-label="Slide 1" aria-selected="true"></button>
          <button type="button" class="hero-dot w-2.5 h-2.5 rounded-full bg-on-navy/50 transition-colors" data-slide="1" aria-label="Slide 2" aria-selected="false"></button>
          <button type="button" class="hero-dot w-2.5 h-2.5 rounded-full bg-on-navy/50 transition-colors" data-slide="2" aria-label="Slide 3" aria-selected="false"></button>
        </div>
      </section>

      <!-- Navy-Gold Trust Strip (Genuine Quality, Secure Payments, Easy Returns, GST Invoice) -->
      <section aria-label="Store Assurances" class="bg-surface-card border-y border-outline-variant py-3 px-2 -mt-6">
        <div class="grid grid-cols-4 divide-x divide-outline-variant text-center">
          <div class="flex flex-col items-center gap-1 px-1">
            <span class="w-8 h-8 rounded-full bg-navy text-gold inline-flex items-center justify-center">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">verified</span>
            </span>
            <span class="font-label text-[10px] leading-tight font-semibold text-navy">Genuine Quality</span>
          </div>
          <div class="flex flex-col items-center gap-1 px-1">
            <span class="w-8 h-8 rounded-full bg-navy text-gold inline-flex items-center justify-center">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">lock</span>
            </span>
            <span class="font-label text-[10px] leading-tight font-semibold text-navy">Secure Payments</span>
          </div>
          <div class="flex flex-col items-center gap-1 px-1">
            <span class="w-8 h-8 rounded-full bg-navy text-gold inline-flex items-center justify-center">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">assignment_return</span>
            </span>
            <span class="font-label text-[10px] leading-tight font-semibold text-navy">Easy Returns</span>
          </div>
          <div class="flex flex-col items-center gap-1 px-1">
            <span class="w-8 h-8 rounded-full bg-navy text-gold inline-flex items-center justify-center">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">receipt_long</span>
            </span>
            <span class="font-label text-[10px] leading-tight font-semibold text-navy">GST Invoice</span>
          </div>
        </div>
      </section>

      <!-- Shop By Category (3 per row, circular image with 11px label) -->
      <section aria-labelledby="categories-heading" class="px-3 flex flex-col gap-3">
        <div class="flex items-center justify-between">
          <h2 id="categories-heading" class="font-headline text-[17px] leading-snug font-bold text-navy">Shop By Category</h2>
          <a href="shop.php" class="font-label text-[12px] font-semibold text-navy underline decoration-gold underline-offset-4">All Categories</a>
        </div>

        <div class="grid grid-cols-3 gap-3">
          <a href="category.php?slug=indian-navy" class="flex flex-col items-center gap-1.5 group">
            <div class="w-20 h-20 rounded-full bg-surface-card border-2 border-gold/70 p-1.5 shadow-sm flex items-center justify-center overflow-hidden">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrBaVurEUrccfKO2FGyyzG-kOqotxvs9SooCngNMa2cSHZ3jy6CS-DGPl4ABarDktY1fgQ35ObDcsdJNiCWIG_JHuEOR-UytrhO5xcmcIyhaYnlIcvjfqQEO-LvbAKrpNpGEzWeuJZiZsA7XbDfSsKlgDcRnj_VCyqs68fgQ1H3C493wv7_V1RnNu6Xn8NBY_hQ8KKSRFKji7MVmQMWPpV48NhJk7U7kDW6lUAsBbjB4-e-cW-tA0qMPkBN4GZI" alt="Indian Navy" class="w-full h-full object-contain rounded-full" loading="lazy">
            </div>
            <span class="font-label text-[11px] leading-tight font-semibold text-navy text-center">Indian Navy</span>
          </a>

          <a href="category.php?slug=indian-army" class="flex flex-col items-center gap-1.5 group">
            <div class="w-20 h-20 rounded-full bg-surface-card border-2 border-gold/70 p-1.5 shadow-sm flex items-center justify-center overflow-hidden">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrBSAjCvf1jRuMTGOMzKmU3xVjl29uFcLYMbb2VhzPipBf5A5vVsb-TbMHwP4Vk2Yx20KR2oEa6zDwUzSU6UFRAcKXe5VEPKsSCXs_Nu92zxi-Z7JJ5DS_DGu3pKOftuHtAg1Tb056xZTdVa35JEBc9GMPJ7ors1-NP5F1r_irezhcGVoT8tE1NeS-jQ55t9ZA6bYJ8hLPzRmSZbfMkLTfXZWTdkDXySN4rWkBIySzGKrjuf5jy2MBPeat_3dFEXZ24" alt="Indian Army" class="w-full h-full object-contain rounded-full" loading="lazy">
            </div>
            <span class="font-label text-[11px] leading-tight font-semibold text-navy text-center">Indian Army</span>
          </a>

          <a href="category.php?slug=merchant-navy" class="flex flex-col items-center gap-1.5 group">
            <div class="w-20 h-20 rounded-full bg-surface-card border-2 border-gold/70 p-1.5 shadow-sm flex items-center justify-center overflow-hidden">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrAaMy28-7IVNhfgn5jgXrUpeNYX2zog7PNvKt6Rl_QY-m5M3Of1afEVOGAto6QqG6f7aX4wy2xua8o346ICLf-W94xNsfnij2FOiYYVVFvlHjC65ak6JqAzXN7h6h9hqckN9lVXotE3ZMz4qFhxnn4huP04fMzOGw2p4ctCtMV-dotR7cD8sggHRHl8-oWZ68ckqXuqxNZ_JqJF_rlJihL6Wun4OfcgCsU-rF_PuLz9c5k89bN_Bz56ap32YD0JJQ" alt="Merchant Navy" class="w-full h-full object-contain rounded-full" loading="lazy">
            </div>
            <span class="font-label text-[11px] leading-tight font-semibold text-navy text-center">Merchant Navy</span>
          </a>

          <a href="category.php?slug=epaulettes" class="flex flex-col items-center gap-1.5 group">
            <div class="w-20 h-20 rounded-full bg-surface-card border-2 border-gold/70 p-1.5 shadow-sm flex items-center justify-center overflow-hidden">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Epaulettes" class="w-full h-full object-contain rounded-full" loading="lazy">
            </div>
            <span class="font-label text-[11px] leading-tight font-semibold text-navy text-center">Epaulettes</span>
          </a>

          <a href="category.php?slug=belts" class="flex flex-col items-center gap-1.5 group">
            <div class="w-20 h-20 rounded-full bg-surface-card border-2 border-gold/70 p-1.5 shadow-sm flex items-center justify-center overflow-hidden">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrDsluQrgRiFFJOLi5f2doui5h7CbyKm7yqQ643853dWYYiXide0BnpouieFDxCcKmft-DTcHZAiPTUOVaJmw_8oOKkAt3bDXgJfYwN1L4zTMVPaZRiHgm3Ejyd722I4IOvkgBWZPb273CxPhx5WNudNMEFz5lNPVqvMRwVklql5kxPNb4sV-5BthWmAuRM9uxveEbysfN3N5c_COqW5t-gUMShk4ihQirKUBASYeTfk1Cv_" alt="Belts" class="w-full h-full object-contain rounded-full" loading="lazy">
            </div>
            <span class="font-label text-[11px] leading-tight font-semibold text-navy text-center">Belts</span>
          </a>

          <a href="category.php?slug=badges" class="flex flex-col items-center gap-1.5 group">
            <div class="w-20 h-20 rounded-full bg-surface-card border-2 border-gold/70 p-1.5 shadow-sm flex items-center justify-center overflow-hidden">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrDFfyyPPSQpuzouwLg23ZdTO37Hyz4VPYu9ei0CbBtHtB09LAw_JxIQD0bnHZcmLPCFoTesU-N-Bf_yKaYvF6uWM39A7MFfzH2h-nsUCB0QQl9WxwdFxEMlolXaWV8UxGJVQK3jAZtezpCvCXPZqvqegNbuRQ71PZPgZRvPuBzQHX2wW1jnajSZShsXlNvcu3MGMexQ6y2GVatmhZPNQJsw-xAl1db15MF-lXhEKICUKl9XgHs" alt="Badges" class="w-full h-full object-contain rounded-full" loading="lazy">
            </div>
            <span class="font-label text-[11px] leading-tight font-semibold text-navy text-center">Badges</span>
          </a>

          <a href="category.php?slug=shoes" class="flex flex-col items-center gap-1.5 group">
            <div class="w-20 h-20 rounded-full bg-surface-card border-2 border-gold/70 p-1.5 shadow-sm flex items-center justify-center overflow-hidden">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrAz-O-UCmhiihkUrRzmLYB7gtYFpVb_SN2DUnE-tr6-rlJMoDtvKBdpfxNwL-DJ2cAWfumPRJ7UCrAR8kOVMvf8WXltORUclKWALeyElRoosQpE8Ocs1JR5uj0cRyNjat_z22FAzDU0C7Iiz2tudueXs-xdDvCZJFhcqsjWnSRvUPLMb43Bglt48jNTsj28F_-LcukkBZVLRs1G80_Svn6VGVu92Fyv-5lODpWu0l3-0JhBsdrSUHG4nHk" alt="Safety Shoes" class="w-full h-full object-contain rounded-full" loading="lazy">
            </div>
            <span class="font-label text-[11px] leading-tight font-semibold text-navy text-center">Safety Shoes</span>
          </a>

          <a href="category.php?slug=uniform-shoes" class="flex flex-col items-center gap-1.5 group">
            <div class="w-20 h-20 rounded-full bg-surface-card border-2 border-gold/70 p-1.5 shadow-sm flex items-center justify-center overflow-hidden">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrATUDeqvMI0ouHUiMUFLKGYDEmFmtSuNL1BObWz-2hL96llo4suHr_-i1weR7BezXu73nqilU6gfFmmxpIHNH8OWpliCjwsofcs2snAtp-TiVRnqUjMlEs_VBRS_Weu99Iq2uQsJvzhXVawAantwBSRRCN6AqSX_aaFRuFexV3IpOCpYYGIbE-DLYH2MagWapmnJwg9noA-OyiP4IQfkhBihxSLdNzxHpW6qxkZdq7HJVgp9Czzj2xQkKRO" alt="White Shoes" class="w-full h-full object-contain rounded-full" loading="lazy">
            </div>
            <span class="font-label text-[11px] leading-tight font-semibold text-navy text-center">White Shoes</span>
          </a>

          <a href="shop.php" class="flex flex-col items-center gap-1.5 group">
            <div class="w-20 h-20 rounded-full bg-navy border-2 border-gold p-1.5 shadow-sm flex items-center justify-center">
              <span class="material-symbols-outlined text-gold text-[28px]" aria-hidden="true">grid_view</span>
            </div>
            <span class="font-label text-[11px] leading-tight font-semibold text-navy text-center">View All</span>
          </a>
        </div>
      </section>

      <!-- Featured Products (Compact 3-Column Grid, whole card tappable) -->
      <section aria-labelledby="featured-heading" class="px-3 flex flex-col gap-3">
        <div class="flex items-center justify-between">
          <h2 id="featured-heading" class="font-headline text-[17px] leading-snug font-bold text-navy">Featured Products</h2>
          <a href="shop.php" class="font-label text-[12px] font-semibold text-navy underline decoration-gold underline-offset-4">View All →</a>
        </div>

        <div id="mobile-product-grid" class="grid grid-cols-3 gap-2 items-stretch">
          <!-- Card 1 -->
          <article data-mrp="1599" data-price="1279" data-product-name="Safety Shoes (Black)" data-product-img="../../images/cat_shoes_black.jpg" data-product-url="product.php?slug=safety-shoes-black" class="product-card relative bg-surface-card border border-outline-variant rounded-lg p-1.5 shadow-sm flex flex-col">
            <span class="discount-badge absolute top-2 left-2 z-10 bg-navy text-on-navy font-label text-[9px] leading-none font-bold px-1.5 py-0.5 rounded tabular-nums">20% OFF</span>
            <button type="button" aria-label="Add Safety Shoes (Black) to wishlist" class="wishlist-btn absolute top-1.5 right-1.5 z-10 w-7 h-7 inline-flex items-center justify-center rounded-full bg-surface-card/90 text-navy shadow-sm">
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">favorite_border</span>
            </button>
            <a href="product.php?slug=safety-shoes-black" class="product-link flex flex-col gap-1 flex-1">
              <div class="aspect-square w-full bg-surface rounded p-1.5 flex items-center justify-center">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrAz-O-UCmhiihkUrRzmLYB7gtYFpVb_SN2DUnE-tr6-rlJMoDtvKBdpfxNwL-DJ2cAWfumPRJ7UCrAR8kOVMvf8WXltORUclKWALeyElRoosQpE8Ocs1JR5uj0cRyNjat_z22FAzDU0C7Iiz2tudueXs-xdDvCZJFhcqsjWnSRvUPLMb43Bglt48jNTsj28F_-LcukkBZVLRs1G80_Svn6VGVu92Fyv-5lODpWu0l3-0JhBsdrSUHG4nHk" alt="Safety Shoes (Black)" class="max-h-full max-w-full object-contain" loading="lazy">
              </div>
              <h3 class="font-title text-[12px] leading-tight font-semibold text-navy line-clamp-2 min-h-8">Safety Shoes (Black)</h3>
              <div class="flex items-baseline gap-1 flex-wrap tabular-nums">
                <span class="font-title text-[13px] leading-tight font-bold text-navy">₹1,279</span>
                <span class="font-body text-[10px] leading-none text-on-surface-variant line-through">₹1,599</span>
              </div>
              <span class="mt-auto inline-flex items-center gap-0.5 px-1.5 py-0.5 rounded bg-rating-green text-on-rating-green font-label text-[10px] leading-none font-semibold w-fit tabular-nums">4.6 ★</span>
            </a>
          </article>

          <!-- Card 2 -->
          <article data-mrp="999" data-price="699" data-product-name="White Uniform Shoes" data-product-img="../../images/prod_shoes_white.jpg" data-product-url="product.php?slug=white-uniform-shoes" class="product-card relative bg-surface-card border border-outline-variant rounded-lg p-1.5 shadow-sm flex flex-col">
            <span class="discount-badge absolute top-2 left-2 z-10 bg-navy text-on-navy font-label text-[9px] leading-none font-bold px-1.5 py-0.5 rounded tabular-nums">30% OFF</span>
            <button type="button" aria-label="Add White Uniform Shoes to wishlist" class="wishlist-btn absolute top-1.5 right-1.5 z-10 w-7 h-7 inline-flex items-center justify-center rounded-full bg-surface-card/90 text-navy shadow-sm">
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">favorite_border</span>
            </button>
            <a href="product.php?slug=white-uniform-shoes" class="product-link flex flex-col gap-1 flex-1">
              <div class="aspect-square w-full bg-surface rounded p-1.5 flex items-center justify-center">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrATUDeqvMI0ouHUiMUFLKGYDEmFmtSuNL1BObWz-2hL96llo4suHr_-i1weR7BezXu73nqilU6gfFmmxpIHNH8OWpliCjwsofcs2snAtp-TiVRnqUjMlEs_VBRS_Weu99Iq2uQsJvzhXVawAantwBSRRCN6AqSX_aaFRuFexV3IpOCpYYGIbE-DLYH2MagWapmnJwg9noA-OyiP4IQfkhBihxSLdNzxHpW6qxkZdq7HJVgp9Czzj2xQkKRO" alt="White Uniform Shoes" class="max-h-full max-w-full object-contain" loading="lazy">
              </div>
              <h3 class="font-title text-[12px] leading-tight font-semibold text-navy line-clamp-2 min-h-8">White Uniform Shoes</h3>
              <div class="flex items-baseline gap-1 flex-wrap tabular-nums">
                <span class="font-title text-[13px] leading-tight font-bold text-navy">₹699</span>
                <span class="font-body text-[10px] leading-none text-on-surface-variant line-through">₹999</span>
              </div>
              <span class="mt-auto inline-flex items-center gap-0.5 px-1.5 py-0.5 rounded bg-rating-green text-on-rating-green font-label text-[10px] leading-none font-semibold w-fit tabular-nums">4.5 ★</span>
            </a>
          </article>

          <!-- Card 3 -->
          <article data-mrp="235" data-price="199" data-product-name="Merchant Navy Belt" data-product-img="../../images/cat_belts.jpg" data-product-url="product.php?slug=merchant-navy-belt" class="product-card relative bg-surface-card border border-outline-variant rounded-lg p-1.5 shadow-sm flex flex-col">
            <span class="discount-badge absolute top-2 left-2 z-10 bg-navy text-on-navy font-label text-[9px] leading-none font-bold px-1.5 py-0.5 rounded tabular-nums">15% OFF</span>
            <button type="button" aria-label="Add Merchant Navy Belt to wishlist" class="wishlist-btn absolute top-1.5 right-1.5 z-10 w-7 h-7 inline-flex items-center justify-center rounded-full bg-surface-card/90 text-navy shadow-sm">
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">favorite_border</span>
            </button>
            <a href="product.php?slug=merchant-navy-belt" class="product-link flex flex-col gap-1 flex-1">
              <div class="aspect-square w-full bg-surface rounded p-1.5 flex items-center justify-center">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrDsluQrgRiFFJOLi5f2doui5h7CbyKm7yqQ643853dWYYiXide0BnpouieFDxCcKmft-DTcHZAiPTUOVaJmw_8oOKkAt3bDXgJfYwN1L4zTMVPaZRiHgm3Ejyd722I4IOvkgBWZPb273CxPhx5WNudNMEFz5lNPVqvMRwVklql5kxPNb4sV-5BthWmAuRM9uxveEbysfN3N5c_COqW5t-gUMShk4ihQirKUBASYeTfk1Cv_" alt="Merchant Navy Belt" class="max-h-full max-w-full object-contain" loading="lazy">
              </div>
              <h3 class="font-title text-[12px] leading-tight font-semibold text-navy line-clamp-2 min-h-8">Merchant Navy Belt</h3>
              <div class="flex items-baseline gap-1 flex-wrap tabular-nums">
                <span class="font-title text-[13px] leading-tight font-bold text-navy">₹199</span>
                <span class="font-body text-[10px] leading-none text-on-surface-variant line-through">₹235</span>
              </div>
              <span class="mt-auto inline-flex items-center gap-0.5 px-1.5 py-0.5 rounded bg-rating-green text-on-rating-green font-label text-[10px] leading-none font-semibold w-fit tabular-nums">4.7 ★</span>
            </a>
          </article>

          <!-- Card 4 -->
          <article data-mrp="650" data-price="499" data-product-name="Navy Officer Epaulettes" data-product-img="../../images/cat_epaulettes.jpg" data-product-url="product.php?slug=navy-officer-epaulettes" class="product-card relative bg-surface-card border border-outline-variant rounded-lg p-1.5 shadow-sm flex flex-col">
            <span class="discount-badge absolute top-2 left-2 z-10 bg-navy text-on-navy font-label text-[9px] leading-none font-bold px-1.5 py-0.5 rounded tabular-nums">23% OFF</span>
            <button type="button" aria-label="Add Navy Officer Epaulettes to wishlist" class="wishlist-btn absolute top-1.5 right-1.5 z-10 w-7 h-7 inline-flex items-center justify-center rounded-full bg-surface-card/90 text-navy shadow-sm">
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">favorite_border</span>
            </button>
            <a href="product.php?slug=navy-officer-epaulettes" class="product-link flex flex-col gap-1 flex-1">
              <div class="aspect-square w-full bg-surface rounded p-1.5 flex items-center justify-center">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Navy Officer Epaulettes" class="max-h-full max-w-full object-contain" loading="lazy">
              </div>
              <h3 class="font-title text-[12px] leading-tight font-semibold text-navy line-clamp-2 min-h-8">Navy Officer Epaulettes</h3>
              <div class="flex items-baseline gap-1 flex-wrap tabular-nums">
                <span class="font-title text-[13px] leading-tight font-bold text-navy">₹499</span>
                <span class="font-body text-[10px] leading-none text-on-surface-variant line-through">₹650</span>
              </div>
              <span class="mt-auto inline-flex items-center gap-0.5 px-1.5 py-0.5 rounded bg-rating-green text-on-rating-green font-label text-[10px] leading-none font-semibold w-fit tabular-nums">4.8 ★</span>
            </a>
          </article>

          <!-- Card 5 -->
          <article data-mrp="1499" data-price="1199" data-product-name="Indian Navy Peak Cap" data-product-img="../../images/cat_indian_navy_cap.jpg" data-product-url="product.php?slug=indian-navy-peak-cap" class="product-card relative bg-surface-card border border-outline-variant rounded-lg p-1.5 shadow-sm flex flex-col">
            <span class="discount-badge absolute top-2 left-2 z-10 bg-navy text-on-navy font-label text-[9px] leading-none font-bold px-1.5 py-0.5 rounded tabular-nums">20% OFF</span>
            <button type="button" aria-label="Add Indian Navy Peak Cap to wishlist" class="wishlist-btn absolute top-1.5 right-1.5 z-10 w-7 h-7 inline-flex items-center justify-center rounded-full bg-surface-card/90 text-navy shadow-sm">
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">favorite_border</span>
            </button>
            <a href="product.php?slug=indian-navy-peak-cap" class="product-link flex flex-col gap-1 flex-1">
              <div class="aspect-square w-full bg-surface rounded p-1.5 flex items-center justify-center">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrBaVurEUrccfKO2FGyyzG-kOqotxvs9SooCngNMa2cSHZ3jy6CS-DGPl4ABarDktY1fgQ35ObDcsdJNiCWIG_JHuEOR-UytrhO5xcmcIyhaYnlIcvjfqQEO-LvbAKrpNpGEzWeuJZiZsA7XbDfSsKlgDcRnj_VCyqs68fgQ1H3C493wv7_V1RnNu6Xn8NBY_hQ8KKSRFKji7MVmQMWPpV48NhJk7U7kDW6lUAsBbjB4-e-cW-tA0qMPkBN4GZI" alt="Indian Navy Peak Cap" class="max-h-full max-w-full object-contain" loading="lazy">
              </div>
              <h3 class="font-title text-[12px] leading-tight font-semibold text-navy line-clamp-2 min-h-8">Indian Navy Peak Cap</h3>
              <div class="flex items-baseline gap-1 flex-wrap tabular-nums">
                <span class="font-title text-[13px] leading-tight font-bold text-navy">₹1,199</span>
                <span class="font-body text-[10px] leading-none text-on-surface-variant line-through">₹1,499</span>
              </div>
              <span class="mt-auto inline-flex items-center gap-0.5 px-1.5 py-0.5 rounded bg-rating-green text-on-rating-green font-label text-[10px] leading-none font-semibold w-fit tabular-nums">4.7 ★</span>
            </a>
          </article>

          <!-- Card 6 -->
          <article data-mrp="499" data-price="399" data-product-name="Naval Anchor Badge" data-product-img="../../images/cat_badges.jpg" data-product-url="product.php?slug=naval-anchor-badge" class="product-card relative bg-surface-card border border-outline-variant rounded-lg p-1.5 shadow-sm flex flex-col">
            <span class="discount-badge absolute top-2 left-2 z-10 bg-navy text-on-navy font-label text-[9px] leading-none font-bold px-1.5 py-0.5 rounded tabular-nums">20% OFF</span>
            <button type="button" aria-label="Add Naval Anchor Badge to wishlist" class="wishlist-btn absolute top-1.5 right-1.5 z-10 w-7 h-7 inline-flex items-center justify-center rounded-full bg-surface-card/90 text-navy shadow-sm">
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">favorite_border</span>
            </button>
            <a href="product.php?slug=naval-anchor-badge" class="product-link flex flex-col gap-1 flex-1">
              <div class="aspect-square w-full bg-surface rounded p-1.5 flex items-center justify-center">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrDFfyyPPSQpuzouwLg23ZdTO37Hyz4VPYu9ei0CbBtHtB09LAw_JxIQD0bnHZcmLPCFoTesU-N-Bf_yKaYvF6uWM39A7MFfzH2h-nsUCB0QQl9WxwdFxEMlolXaWV8UxGJVQK3jAZtezpCvCXPZqvqegNbuRQ71PZPgZRvPuBzQHX2wW1jnajSZShsXlNvcu3MGMexQ6y2GVatmhZPNQJsw-xAl1db15MF-lXhEKICUKl9XgHs" alt="Naval Anchor Badge" class="max-h-full max-w-full object-contain" loading="lazy">
              </div>
              <h3 class="font-title text-[12px] leading-tight font-semibold text-navy line-clamp-2 min-h-8">Naval Anchor Badge</h3>
              <div class="flex items-baseline gap-1 flex-wrap tabular-nums">
                <span class="font-title text-[13px] leading-tight font-bold text-navy">₹399</span>
                <span class="font-body text-[10px] leading-none text-on-surface-variant line-through">₹499</span>
              </div>
              <span class="mt-auto inline-flex items-center gap-0.5 px-1.5 py-0.5 rounded bg-rating-green text-on-rating-green font-label text-[10px] leading-none font-semibold w-fit tabular-nums">4.5 ★</span>
            </a>
          </article>
        </div>
      </section>

      <!-- Complete Your Uniform Bundle Section (Navy-Gold style) -->
      <section aria-labelledby="bundle-heading" class="px-3">
        <div class="bg-navy text-on-navy rounded-xl p-4 border border-gold/60 shadow-sm flex flex-col gap-3">
          <div class="flex items-center justify-between gap-2">
            <div class="flex flex-col gap-0.5">
              <span class="font-label text-[10px] font-semibold uppercase tracking-widest text-gold-soft">Officer Kit Combo</span>
              <h2 id="bundle-heading" class="font-headline text-[17px] leading-snug font-bold text-on-navy">Complete Your Uniform</h2>
            </div>
            <span class="bg-gold text-on-gold font-label text-[10px] font-bold px-2 py-1 rounded-full shrink-0">SAVE ₹448</span>
          </div>

          <div class="grid grid-cols-3 gap-2">
            <div class="bg-surface-card rounded-lg p-1.5 flex flex-col items-center gap-1">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrBaVurEUrccfKO2FGyyzG-kOqotxvs9SooCngNMa2cSHZ3jy6CS-DGPl4ABarDktY1fgQ35ObDcsdJNiCWIG_JHuEOR-UytrhO5xcmcIyhaYnlIcvjfqQEO-LvbAKrpNpGEzWeuJZiZsA7XbDfSsKlgDcRnj_VCyqs68fgQ1H3C493wv7_V1RnNu6Xn8NBY_hQ8KKSRFKji7MVmQMWPpV48NhJk7U7kDW6lUAsBbjB4-e-cW-tA0qMPkBN4GZI" alt="Peak Cap" class="w-12 h-12 object-contain" loading="lazy">
              <span class="font-label text-[10px] font-medium text-navy text-center leading-tight">Peak Cap</span>
            </div>
            <div class="bg-surface-card rounded-lg p-1.5 flex flex-col items-center gap-1">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Epaulettes" class="w-12 h-12 object-contain" loading="lazy">
              <span class="font-label text-[10px] font-medium text-navy text-center leading-tight">Epaulettes</span>
            </div>
            <div class="bg-surface-card rounded-lg p-1.5 flex flex-col items-center gap-1">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrDsluQrgRiFFJOLi5f2doui5h7CbyKm7yqQ643853dWYYiXide0BnpouieFDxCcKmft-DTcHZAiPTUOVaJmw_8oOKkAt3bDXgJfYwN1L4zTMVPaZRiHgm3Ejyd722I4IOvkgBWZPb273CxPhx5WNudNMEFz5lNPVqvMRwVklql5kxPNb4sV-5BthWmAuRM9uxveEbysfN3N5c_COqW5t-gUMShk4ihQirKUBASYeTfk1Cv_" alt="Uniform Belt" class="w-12 h-12 object-contain" loading="lazy">
              <span class="font-label text-[10px] font-medium text-navy text-center leading-tight">Uniform Belt</span>
            </div>
          </div>

          <div class="flex items-center justify-between gap-2 pt-1">
            <div class="flex items-baseline gap-1.5 tabular-nums">
              <span class="font-title text-[16px] font-bold text-gold">₹1,699</span>
              <span class="font-body text-[11px] text-on-navy/70 line-through">₹2,147</span>
            </div>
            <a href="shop.php?bundle=officer-kit" class="inline-flex items-center justify-center gap-1 px-4 py-2 min-h-[40px] rounded-full bg-gold text-on-gold font-title text-[12px] font-bold hover:opacity-95 transition-opacity">
              <span>Shop Bundle</span>
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
            </a>
          </div>
        </div>
      </section>

      <!-- Best Sellers (Compact 3-Column Grid) -->
      <section aria-labelledby="best-sellers-heading" class="px-3 flex flex-col gap-3">
        <div class="flex items-center justify-between">
          <h2 id="best-sellers-heading" class="font-headline text-[17px] leading-snug font-bold text-navy">Best Sellers</h2>
          <a href="shop.php?sort=popular" class="font-label text-[12px] font-semibold text-navy underline decoration-gold underline-offset-4">View All →</a>
        </div>

        <div class="grid grid-cols-3 gap-2 items-stretch">
          <article data-mrp="599" data-price="449" data-product-name="Indian Army Olive Beret" data-product-img="../../images/cat_indian_army_beret.jpg" data-product-url="product.php?slug=indian-army-beret" class="product-card relative bg-surface-card border border-outline-variant rounded-lg p-1.5 shadow-sm flex flex-col">
            <span class="discount-badge absolute top-2 left-2 z-10 bg-navy text-on-navy font-label text-[9px] leading-none font-bold px-1.5 py-0.5 rounded tabular-nums">25% OFF</span>
            <button type="button" aria-label="Add Indian Army Olive Beret to wishlist" class="wishlist-btn absolute top-1.5 right-1.5 z-10 w-7 h-7 inline-flex items-center justify-center rounded-full bg-surface-card/90 text-navy shadow-sm">
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">favorite_border</span>
            </button>
            <a href="product.php?slug=indian-army-beret" class="product-link flex flex-col gap-1 flex-1">
              <div class="aspect-square w-full bg-surface rounded p-1.5 flex items-center justify-center">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrBSAjCvf1jRuMTGOMzKmU3xVjl29uFcLYMbb2VhzPipBf5A5vVsb-TbMHwP4Vk2Yx20KR2oEa6zDwUzSU6UFRAcKXe5VEPKsSCXs_Nu92zxi-Z7JJ5DS_DGu3pKOftuHtAg1Tb056xZTdVa35JEBc9GMPJ7ors1-NP5F1r_irezhcGVoT8tE1NeS-jQ55t9ZA6bYJ8hLPzRmSZbfMkLTfXZWTdkDXySN4rWkBIySzGKrjuf5jy2MBPeat_3dFEXZ24" alt="Indian Army Olive Beret" class="max-h-full max-w-full object-contain" loading="lazy">
              </div>
              <h3 class="font-title text-[12px] leading-tight font-semibold text-navy line-clamp-2 min-h-8">Indian Army Olive Beret</h3>
              <div class="flex items-baseline gap-1 flex-wrap tabular-nums">
                <span class="font-title text-[13px] leading-tight font-bold text-navy">₹449</span>
                <span class="font-body text-[10px] leading-none text-on-surface-variant line-through">₹599</span>
              </div>
              <span class="mt-auto inline-flex items-center gap-0.5 px-1.5 py-0.5 rounded bg-rating-green text-on-rating-green font-label text-[10px] leading-none font-semibold w-fit tabular-nums">4.8 ★</span>
            </a>
          </article>

          <article data-mrp="1399" data-price="1099" data-product-name="Merchant Navy Peak Cap" data-product-img="../../images/cat_merchant_navy_cap.jpg" data-product-url="product.php?slug=merchant-navy-peak-cap" class="product-card relative bg-surface-card border border-outline-variant rounded-lg p-1.5 shadow-sm flex flex-col">
            <span class="discount-badge absolute top-2 left-2 z-10 bg-navy text-on-navy font-label text-[9px] leading-none font-bold px-1.5 py-0.5 rounded tabular-nums">21% OFF</span>
            <button type="button" aria-label="Add Merchant Navy Peak Cap to wishlist" class="wishlist-btn absolute top-1.5 right-1.5 z-10 w-7 h-7 inline-flex items-center justify-center rounded-full bg-surface-card/90 text-navy shadow-sm">
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">favorite_border</span>
            </button>
            <a href="product.php?slug=merchant-navy-peak-cap" class="product-link flex flex-col gap-1 flex-1">
              <div class="aspect-square w-full bg-surface rounded p-1.5 flex items-center justify-center">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrAaMy28-7IVNhfgn5jgXrUpeNYX2zog7PNvKt6Rl_QY-m5M3Of1afEVOGAto6QqG6f7aX4wy2xua8o346ICLf-W94xNsfnij2FOiYYVVFvlHjC65ak6JqAzXN7h6h9hqckN9lVXotE3ZMz4qFhxnn4huP04fMzOGw2p4ctCtMV-dotR7cD8sggHRHl8-oWZ68ckqXuqxNZ_JqJF_rlJihL6Wun4OfcgCsU-rF_PuLz9c5k89bN_Bz56ap32YD0JJQ" alt="Merchant Navy Peak Cap" class="max-h-full max-w-full object-contain" loading="lazy">
              </div>
              <h3 class="font-title text-[12px] leading-tight font-semibold text-navy line-clamp-2 min-h-8">Merchant Navy Peak Cap</h3>
              <div class="flex items-baseline gap-1 flex-wrap tabular-nums">
                <span class="font-title text-[13px] leading-tight font-bold text-navy">₹1,099</span>
                <span class="font-body text-[10px] leading-none text-on-surface-variant line-through">₹1,399</span>
              </div>
              <span class="mt-auto inline-flex items-center gap-0.5 px-1.5 py-0.5 rounded bg-rating-green text-on-rating-green font-label text-[10px] leading-none font-semibold w-fit tabular-nums">4.6 ★</span>
            </a>
          </article>

          <article data-mrp="999" data-price="699" data-product-name="Deck Officer White Shoes" data-product-img="../../images/prod_shoes_white.jpg" data-product-url="product.php?slug=white-uniform-shoes" class="product-card relative bg-surface-card border border-outline-variant rounded-lg p-1.5 shadow-sm flex flex-col">
            <span class="discount-badge absolute top-2 left-2 z-10 bg-navy text-on-navy font-label text-[9px] leading-none font-bold px-1.5 py-0.5 rounded tabular-nums">30% OFF</span>
            <button type="button" aria-label="Add Deck Officer White Shoes to wishlist" class="wishlist-btn absolute top-1.5 right-1.5 z-10 w-7 h-7 inline-flex items-center justify-center rounded-full bg-surface-card/90 text-navy shadow-sm">
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">favorite_border</span>
            </button>
            <a href="product.php?slug=white-uniform-shoes" class="product-link flex flex-col gap-1 flex-1">
              <div class="aspect-square w-full bg-surface rounded p-1.5 flex items-center justify-center">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrATUDeqvMI0ouHUiMUFLKGYDEmFmtSuNL1BObWz-2hL96llo4suHr_-i1weR7BezXu73nqilU6gfFmmxpIHNH8OWpliCjwsofcs2snAtp-TiVRnqUjMlEs_VBRS_Weu99Iq2uQsJvzhXVawAantwBSRRCN6AqSX_aaFRuFexV3IpOCpYYGIbE-DLYH2MagWapmnJwg9noA-OyiP4IQfkhBihxSLdNzxHpW6qxkZdq7HJVgp9Czzj2xQkKRO" alt="Deck Officer White Shoes" class="max-h-full max-w-full object-contain" loading="lazy">
              </div>
              <h3 class="font-title text-[12px] leading-tight font-semibold text-navy line-clamp-2 min-h-8">Deck Officer White Shoes</h3>
              <div class="flex items-baseline gap-1 flex-wrap tabular-nums">
                <span class="font-title text-[13px] leading-tight font-bold text-navy">₹699</span>
                <span class="font-body text-[10px] leading-none text-on-surface-variant line-through">₹999</span>
              </div>
              <span class="mt-auto inline-flex items-center gap-0.5 px-1.5 py-0.5 rounded bg-rating-green text-on-rating-green font-label text-[10px] leading-none font-semibold w-fit tabular-nums">4.5 ★</span>
            </a>
          </article>
        </div>
      </section>

      <!-- Recommended For You (Compact 3-Column Grid) -->
      <section aria-labelledby="recommended-heading" class="px-3 flex flex-col gap-3">
        <div class="flex items-center justify-between">
          <h2 id="recommended-heading" class="font-headline text-[17px] leading-snug font-bold text-navy">Recommended For You</h2>
          <a href="shop.php" class="font-label text-[12px] font-semibold text-navy underline decoration-gold underline-offset-4">Explore →</a>
        </div>

        <div class="grid grid-cols-3 gap-2 items-stretch">
          <article data-mrp="235" data-price="199" data-product-name="Anchor Buckle Belt" data-product-img="../../images/cat_belts.jpg" data-product-url="product.php?slug=merchant-navy-belt" class="product-card relative bg-surface-card border border-outline-variant rounded-lg p-1.5 shadow-sm flex flex-col">
            <span class="discount-badge absolute top-2 left-2 z-10 bg-navy text-on-navy font-label text-[9px] leading-none font-bold px-1.5 py-0.5 rounded tabular-nums">15% OFF</span>
            <button type="button" aria-label="Add Anchor Buckle Belt to wishlist" class="wishlist-btn absolute top-1.5 right-1.5 z-10 w-7 h-7 inline-flex items-center justify-center rounded-full bg-surface-card/90 text-navy shadow-sm">
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">favorite_border</span>
            </button>
            <a href="product.php?slug=merchant-navy-belt" class="product-link flex flex-col gap-1 flex-1">
              <div class="aspect-square w-full bg-surface rounded p-1.5 flex items-center justify-center">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrDsluQrgRiFFJOLi5f2doui5h7CbyKm7yqQ643853dWYYiXide0BnpouieFDxCcKmft-DTcHZAiPTUOVaJmw_8oOKkAt3bDXgJfYwN1L4zTMVPaZRiHgm3Ejyd722I4IOvkgBWZPb273CxPhx5WNudNMEFz5lNPVqvMRwVklql5kxPNb4sV-5BthWmAuRM9uxveEbysfN3N5c_COqW5t-gUMShk4ihQirKUBASYeTfk1Cv_" alt="Anchor Buckle Belt" class="max-h-full max-w-full object-contain" loading="lazy">
              </div>
              <h3 class="font-title text-[12px] leading-tight font-semibold text-navy line-clamp-2 min-h-8">Anchor Buckle Belt</h3>
              <div class="flex items-baseline gap-1 flex-wrap tabular-nums">
                <span class="font-title text-[13px] leading-tight font-bold text-navy">₹199</span>
                <span class="font-body text-[10px] leading-none text-on-surface-variant line-through">₹235</span>
              </div>
              <span class="mt-auto inline-flex items-center gap-0.5 px-1.5 py-0.5 rounded bg-rating-green text-on-rating-green font-label text-[10px] leading-none font-semibold w-fit tabular-nums">4.7 ★</span>
            </a>
          </article>

          <article data-mrp="650" data-price="499" data-product-name="Gold Bullion Epaulettes" data-product-img="../../images/cat_epaulettes.jpg" data-product-url="product.php?slug=navy-officer-epaulettes" class="product-card relative bg-surface-card border border-outline-variant rounded-lg p-1.5 shadow-sm flex flex-col">
            <span class="discount-badge absolute top-2 left-2 z-10 bg-navy text-on-navy font-label text-[9px] leading-none font-bold px-1.5 py-0.5 rounded tabular-nums">23% OFF</span>
            <button type="button" aria-label="Add Gold Bullion Epaulettes to wishlist" class="wishlist-btn absolute top-1.5 right-1.5 z-10 w-7 h-7 inline-flex items-center justify-center rounded-full bg-surface-card/90 text-navy shadow-sm">
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">favorite_border</span>
            </button>
            <a href="product.php?slug=navy-officer-epaulettes" class="product-link flex flex-col gap-1 flex-1">
              <div class="aspect-square w-full bg-surface rounded p-1.5 flex items-center justify-center">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Gold Bullion Epaulettes" class="max-h-full max-w-full object-contain" loading="lazy">
              </div>
              <h3 class="font-title text-[12px] leading-tight font-semibold text-navy line-clamp-2 min-h-8">Gold Bullion Epaulettes</h3>
              <div class="flex items-baseline gap-1 flex-wrap tabular-nums">
                <span class="font-title text-[13px] leading-tight font-bold text-navy">₹499</span>
                <span class="font-body text-[10px] leading-none text-on-surface-variant line-through">₹650</span>
              </div>
              <span class="mt-auto inline-flex items-center gap-0.5 px-1.5 py-0.5 rounded bg-rating-green text-on-rating-green font-label text-[10px] leading-none font-semibold w-fit tabular-nums">4.8 ★</span>
            </a>
          </article>

          <article data-mrp="1599" data-price="1279" data-product-name="Parade Safety Shoes" data-product-img="../../images/cat_shoes_black.jpg" data-product-url="product.php?slug=safety-shoes-black" class="product-card relative bg-surface-card border border-outline-variant rounded-lg p-1.5 shadow-sm flex flex-col">
            <span class="discount-badge absolute top-2 left-2 z-10 bg-navy text-on-navy font-label text-[9px] leading-none font-bold px-1.5 py-0.5 rounded tabular-nums">20% OFF</span>
            <button type="button" aria-label="Add Parade Safety Shoes to wishlist" class="wishlist-btn absolute top-1.5 right-1.5 z-10 w-7 h-7 inline-flex items-center justify-center rounded-full bg-surface-card/90 text-navy shadow-sm">
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">favorite_border</span>
            </button>
            <a href="product.php?slug=safety-shoes-black" class="product-link flex flex-col gap-1 flex-1">
              <div class="aspect-square w-full bg-surface rounded p-1.5 flex items-center justify-center">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrAz-O-UCmhiihkUrRzmLYB7gtYFpVb_SN2DUnE-tr6-rlJMoDtvKBdpfxNwL-DJ2cAWfumPRJ7UCrAR8kOVMvf8WXltORUclKWALeyElRoosQpE8Ocs1JR5uj0cRyNjat_z22FAzDU0C7Iiz2tudueXs-xdDvCZJFhcqsjWnSRvUPLMb43Bglt48jNTsj28F_-LcukkBZVLRs1G80_Svn6VGVu92Fyv-5lODpWu0l3-0JhBsdrSUHG4nHk" alt="Parade Safety Shoes" class="max-h-full max-w-full object-contain" loading="lazy">
              </div>
              <h3 class="font-title text-[12px] leading-tight font-semibold text-navy line-clamp-2 min-h-8">Parade Safety Shoes</h3>
              <div class="flex items-baseline gap-1 flex-wrap tabular-nums">
                <span class="font-title text-[13px] leading-tight font-bold text-navy">₹1,279</span>
                <span class="font-body text-[10px] leading-none text-on-surface-variant line-through">₹1,599</span>
              </div>
              <span class="mt-auto inline-flex items-center gap-0.5 px-1.5 py-0.5 rounded bg-rating-green text-on-rating-green font-label text-[10px] leading-none font-semibold w-fit tabular-nums">4.6 ★</span>
            </a>
          </article>
        </div>
      </section>

      <!-- Recently Viewed Products (shown only when browsing history exists) -->
      <section id="recently-viewed-section" aria-labelledby="recently-viewed-heading" class="hidden px-3 flex flex-col gap-3">
        <h2 id="recently-viewed-heading" class="font-headline text-[17px] leading-snug font-bold text-navy">Recently Viewed</h2>
        <div id="recently-viewed-grid" class="grid grid-cols-3 gap-2 items-stretch"></div>
      </section>

      <!-- Why Choose RR Enterprises (2x2 Grid) -->
      <section aria-labelledby="why-choose-heading" class="px-3 flex flex-col gap-3">
        <h2 id="why-choose-heading" class="font-headline text-[17px] leading-snug font-bold text-navy">Why Choose RR Enterprises</h2>
        <div class="grid grid-cols-2 gap-2.5">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-1.5 shadow-sm">
            <span class="w-9 h-9 rounded-lg bg-navy text-gold inline-flex items-center justify-center">
              <span class="material-symbols-outlined text-[20px]" aria-hidden="true">verified</span>
            </span>
            <h3 class="font-title text-[13px] font-bold text-navy leading-tight">Genuine Quality</h3>
            <p class="font-body text-[11px] text-on-surface-variant leading-snug">Durable uniform-grade materials &amp; bullion finish.</p>
          </div>
          <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-1.5 shadow-sm">
            <span class="w-9 h-9 rounded-lg bg-navy text-gold inline-flex items-center justify-center">
              <span class="material-symbols-outlined text-[20px]" aria-hidden="true">receipt_long</span>
            </span>
            <h3 class="font-title text-[13px] font-bold text-navy leading-tight">GST Invoice</h3>
            <p class="font-body text-[11px] text-on-surface-variant leading-snug">Proper GST billing on every single &amp; unit order.</p>
          </div>
          <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-1.5 shadow-sm">
            <span class="w-9 h-9 rounded-lg bg-navy text-gold inline-flex items-center justify-center">
              <span class="material-symbols-outlined text-[20px]" aria-hidden="true">autorenew</span>
            </span>
            <h3 class="font-title text-[13px] font-bold text-navy leading-tight">Easy 7-Day Returns</h3>
            <p class="font-body text-[11px] text-on-surface-variant leading-snug">Hassle-free size &amp; rank exchange policy.</p>
          </div>
          <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-1.5 shadow-sm">
            <span class="w-9 h-9 rounded-lg bg-navy text-gold inline-flex items-center justify-center">
              <span class="material-symbols-outlined text-[20px]" aria-hidden="true">local_shipping</span>
            </span>
            <h3 class="font-title text-[13px] font-bold text-navy leading-tight">Fast Delivery</h3>
            <p class="font-body text-[11px] text-on-surface-variant leading-snug">Quick pan-India dispatch; free above ₹999.</p>
          </div>
        </div>
      </section>

      <!-- Customer Reviews Horizontal Swipe Carousel -->
      <section aria-labelledby="reviews-heading" class="flex flex-col gap-3">
        <div class="px-3 flex items-center justify-between">
          <h2 id="reviews-heading" class="font-headline text-[17px] leading-snug font-bold text-navy">Customer Reviews</h2>
          <span class="font-label text-[11px] font-semibold text-on-surface-variant">4.8 / 5 ★</span>
        </div>
        <div class="flex gap-3 overflow-x-auto snap-x snap-mandatory px-3 pb-1">
          <article class="w-[270px] shrink-0 snap-start bg-surface-card border border-outline-variant rounded-xl p-3.5 shadow-sm flex flex-col gap-2">
            <div class="flex items-center justify-between gap-2">
              <div class="flex items-center gap-0.5 text-gold" aria-label="5 out of 5 stars">
                <span class="material-symbols-outlined text-[15px]" aria-hidden="true">star</span>
                <span class="material-symbols-outlined text-[15px]" aria-hidden="true">star</span>
                <span class="material-symbols-outlined text-[15px]" aria-hidden="true">star</span>
                <span class="material-symbols-outlined text-[15px]" aria-hidden="true">star</span>
                <span class="material-symbols-outlined text-[15px]" aria-hidden="true">star</span>
              </div>
              <span class="inline-flex items-center gap-1 bg-rating-green text-on-rating-green text-[10px] font-semibold px-2 py-0.5 rounded-full">
                <span class="material-symbols-outlined text-[12px]" aria-hidden="true">verified</span>
                <span>Verified Buyer</span>
              </span>
            </div>
            <p class="font-body text-[12px] text-navy leading-snug">&#34;Indian Navy Peak Cap arrived crisp in a rigid box. Gold embroidery is sharp and clean.&#34;</p>
            <div class="mt-auto pt-1.5 border-t border-outline-variant flex items-center justify-between text-[11px] text-on-surface-variant">
              <span class="font-semibold text-navy">Cdr. Rajesh Nair</span>
              <span>Kochi</span>
            </div>
          </article>

          <article class="w-[270px] shrink-0 snap-start bg-surface-card border border-outline-variant rounded-xl p-3.5 shadow-sm flex flex-col gap-2">
            <div class="flex items-center justify-between gap-2">
              <div class="flex items-center gap-0.5 text-gold" aria-label="5 out of 5 stars">
                <span class="material-symbols-outlined text-[15px]" aria-hidden="true">star</span>
                <span class="material-symbols-outlined text-[15px]" aria-hidden="true">star</span>
                <span class="material-symbols-outlined text-[15px]" aria-hidden="true">star</span>
                <span class="material-symbols-outlined text-[15px]" aria-hidden="true">star</span>
                <span class="material-symbols-outlined text-[15px]" aria-hidden="true">star</span>
              </div>
              <span class="inline-flex items-center gap-1 bg-rating-green text-on-rating-green text-[10px] font-semibold px-2 py-0.5 rounded-full">
                <span class="material-symbols-outlined text-[12px]" aria-hidden="true">verified</span>
                <span>Verified Buyer</span>
              </span>
            </div>
            <p class="font-body text-[12px] text-navy leading-snug">&#34;Ordered epaulettes and white deck shoes before joining ship. Quick Mumbai delivery with GST bill.&#34;</p>
            <div class="mt-auto pt-1.5 border-t border-outline-variant flex items-center justify-between text-[11px] text-on-surface-variant">
              <span class="font-semibold text-navy">2/O Vikramjit Singh</span>
              <span>Mumbai</span>
            </div>
          </article>

          <article class="w-[270px] shrink-0 snap-start bg-surface-card border border-outline-variant rounded-xl p-3.5 shadow-sm flex flex-col gap-2">
            <div class="flex items-center justify-between gap-2">
              <div class="flex items-center gap-0.5 text-gold" aria-label="5 out of 5 stars">
                <span class="material-symbols-outlined text-[15px]" aria-hidden="true">star</span>
                <span class="material-symbols-outlined text-[15px]" aria-hidden="true">star</span>
                <span class="material-symbols-outlined text-[15px]" aria-hidden="true">star</span>
                <span class="material-symbols-outlined text-[15px]" aria-hidden="true">star</span>
                <span class="material-symbols-outlined text-[15px]" aria-hidden="true">star</span>
              </div>
              <span class="inline-flex items-center gap-1 bg-rating-green text-on-rating-green text-[10px] font-semibold px-2 py-0.5 rounded-full">
                <span class="material-symbols-outlined text-[12px]" aria-hidden="true">verified</span>
                <span>Verified Buyer</span>
              </span>
            </div>
            <p class="font-body text-[12px] text-navy leading-snug">&#34;Bulk order of 40 wool berets and belts for our cadet wing arrived on time with consistent sizing.&#34;</p>
            <div class="mt-auto pt-1.5 border-t border-outline-variant flex items-center justify-between text-[11px] text-on-surface-variant">
              <span class="font-semibold text-navy">Sub. Maj. H. Gill</span>
              <span>Dehradun</span>
            </div>
          </article>
        </div>
      </section>

      <!-- Bulk Order & Support Strip -->
      <section aria-label="Bulk Order and Support" class="px-3 flex flex-col gap-3">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex items-center justify-between gap-3 shadow-sm">
          <div class="flex flex-col gap-0.5">
            <span class="font-title text-[14px] font-bold text-navy">Bulk &amp; Unit Orders</span>
            <span class="font-body text-[12px] text-on-surface-variant">Custom quotes for academies &amp; ship crews</span>
          </div>
          <a href="contact.php?type=bulk-order" class="inline-flex items-center justify-center px-3.5 py-2 min-h-[40px] rounded-full bg-navy text-on-navy font-title text-[12px] font-semibold shrink-0 hover:bg-navy-light">Enquire</a>
        </div>

        <div class="flex items-center justify-between gap-2 bg-surface-card border border-outline-variant rounded-xl p-3 shadow-sm">
          <button id="share-site-btn" type="button" class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 min-h-[40px] rounded-full bg-gold text-on-gold font-title text-[12px] font-bold">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">share</span>
            <span id="share-feedback">Share Store</span>
          </button>
          <a href="https://wa.me/919999999999" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp support" class="inline-flex items-center justify-center gap-1.5 px-4 py-2 min-h-[40px] rounded-full bg-whatsapp text-on-whatsapp font-title text-[12px] font-semibold">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chat</span>
            <span>WhatsApp Help</span>
          </a>
        </div>
      </section>
    </main>

    <!-- Navy-Gold Mobile Footer with Follow Us, GSTIN, Contact & Payments -->
    <footer class="mt-6 bg-navy text-on-navy px-4 py-6 flex flex-col gap-5">
      <div class="flex flex-col gap-1.5">
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-9 w-auto object-contain rounded self-start bg-surface-card p-0.5">
        <p class="font-body text-[12px] leading-relaxed text-on-navy/80">Serving Indian Navy, Indian Army &amp; Merchant Navy personnel with quality uniform accessories.</p>
      </div>

      <!-- Follow Us Row (Instagram, Facebook, YouTube, Telegram, X — gold on navy, 44px targets) -->
      <div class="flex flex-col gap-2 border-t border-on-navy/15 pt-4">
        <h3 class="font-title text-[13px] font-semibold text-gold">Follow Us</h3>
        <div class="flex items-center gap-2 flex-wrap">
          <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" aria-label="Follow RR Enterprises on Instagram" class="w-11 h-11 rounded-full bg-navy-light border border-gold/40 text-gold inline-flex items-center justify-center hover:bg-gold hover:text-on-gold transition-colors">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
          </a>
          <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" aria-label="Follow RR Enterprises on Facebook" class="w-11 h-11 rounded-full bg-navy-light border border-gold/40 text-gold inline-flex items-center justify-center hover:bg-gold hover:text-on-gold transition-colors">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"></path></svg>
          </a>
          <a href="https://youtube.com" target="_blank" rel="noopener noreferrer" aria-label="Follow RR Enterprises on YouTube" class="w-11 h-11 rounded-full bg-navy-light border border-gold/40 text-gold inline-flex items-center justify-center hover:bg-gold hover:text-on-gold transition-colors">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2 31.2 31.2 0 0 0 0 12a31.2 31.2 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1A31.2 31.2 0 0 0 24 12a31.2 31.2 0 0 0-.5-5.8zM9.6 15.6V8.4l6.3 3.6-6.3 3.6z"></path></svg>
          </a>
          <a href="https://t.me" target="_blank" rel="noopener noreferrer" aria-label="Join RR Enterprises on Telegram" class="w-11 h-11 rounded-full bg-navy-light border border-gold/40 text-gold inline-flex items-center justify-center hover:bg-gold hover:text-on-gold transition-colors">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21.9 3.6 2.7 11c-1.3.5-1.3 1.3-.2 1.6l4.9 1.5 11.4-7.2c.5-.3 1-.1.6.2l-9.2 8.3-.3 5.1c.5 0 .8-.2 1.1-.5l2.6-2.5 5.4 4c1 .6 1.7.3 1.9-.9l3.5-16.5c.3-1.4-.5-2-1.5-1.5z"></path></svg>
          </a>
          <a href="https://x.com" target="_blank" rel="noopener noreferrer" aria-label="Follow RR Enterprises on X" class="w-11 h-11 rounded-full bg-navy-light border border-gold/40 text-gold inline-flex items-center justify-center hover:bg-gold hover:text-on-gold transition-colors">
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
          <a href="https://wa.me/919999999999" target="_blank" rel="noopener noreferrer" class="font-body text-[12px] text-gold hover:underline py-0.5">+91 99999 99999</a>
          <span class="font-label text-[11px] text-on-navy/75">Mon–Sat, 9 AM – 7 PM IST</span>
        </div>
      </div>

      <!-- GSTIN, Registered Address & Payment Icons -->
      <div class="border-t border-on-navy/15 pt-4 flex flex-col gap-3">
        <div class="flex flex-col gap-1">
          <div class="flex items-center justify-between flex-wrap gap-2">
            <span class="font-label text-[11px] font-semibold text-gold">GSTIN: 07AAACR1234F1Z5</span>
            <span class="font-label text-[11px] text-on-navy/75">Pan India Dispatch</span>
          </div>
          <p class="font-body text-[11px] text-on-navy/80 leading-snug">Regd. Address: 142 Defence Enclave, Sadar Bazaar, Delhi Cantt — 110010</p>
          <p class="font-body text-[11px] text-on-navy/85">Phone: <a href="tel:+919999999999" class="text-gold hover:underline font-medium">+91 99999 99999</a></p>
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

    <!-- Floating Green WhatsApp Circular Button (positioned above bottom navigation bar) -->
    <a href="https://wa.me/919999999999?text=Hello%20RR%20Enterprises%2C%20I%20need%20help%20with%20an%20order." target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp" class="fixed bottom-20 right-4 z-40 w-12 h-12 rounded-full bg-whatsapp text-on-whatsapp shadow-lg inline-flex items-center justify-center hover:scale-105 transition-transform">
      <span class="material-symbols-outlined text-[24px]" aria-hidden="true">chat</span>
    </a>

    <!-- Fixed Mobile Bottom Navigation (Home, Shop, Search, Cart with badge, Account) -->
    <nav aria-label="Primary Mobile Navigation" style="padding-bottom: env(safe-area-inset-bottom, 0px);" class="fixed bottom-0 inset-x-0 z-50 bg-navy text-on-navy border-t border-gold/40 shadow-lg">
      <div class="grid grid-cols-5">
        <a href="index.php" aria-current="page" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-gold">
          <span class="material-symbols-outlined text-[22px]" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">home</span>
          <span class="font-label text-[11px] font-semibold">Home</span>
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

  <script data-stitch-original-script="e1a8b8e0871a70fa===../../images/cat_badges.jpg">
    (function () {
      const drawer = document.getElementById('mobile-drawer');
      const openBtn = document.getElementById('mobile-menu-open');
      const closeBtn = document.getElementById('mobile-menu-close');
      const backdrop = document.getElementById('mobile-drawer-backdrop');

      function setDrawer(open) {
        drawer.classList.toggle('hidden', !open);
        openBtn.setAttribute('aria-expanded', String(open));
      }
      openBtn?.addEventListener('click', () => setDrawer(true));
      closeBtn?.addEventListener('click', () => setDrawer(false));
      backdrop?.addEventListener('click', () => setDrawer(false));

      const track = document.getElementById('hero-track');
      const dots = Array.from(document.querySelectorAll('.hero-dot'));
      let currentSlide = 0;
      const totalSlides = dots.length;

      function goToSlide(index) {
        currentSlide = (index + totalSlides) % totalSlides;
        track.style.transform = `translateX(-${currentSlide * 100}%)`;
        dots.forEach((dot, i) => {
          const active = i === currentSlide;
          dot.classList.toggle('bg-gold', active);
          dot.classList.toggle('bg-on-navy/50', !active);
          dot.setAttribute('aria-selected', String(active));
        });
      }

      dots.forEach((dot) => {
        dot.addEventListener('click', () => goToSlide(Number(dot.dataset.slide)));
      });

      let startX = 0;
      track?.addEventListener('touchstart', (e) => { startX = e.touches[0].clientX; }, { passive: true });
      track?.addEventListener('touchend', (e) => {
        const diff = startX - e.changedTouches[0].clientX;
        if (Math.abs(diff) > 40) goToSlide(diff > 0 ? currentSlide + 1 : currentSlide - 1);
      });

      const catalog = [
        { label: 'Indian Navy Peak Cap', url: 'product.php?slug=indian-navy-peak-cap' },
        { label: 'Safety Shoes (Black)', url: 'product.php?slug=safety-shoes-black' },
        { label: 'White Uniform Shoes', url: 'product.php?slug=white-uniform-shoes' },
        { label: 'Merchant Navy Belt', url: 'product.php?slug=merchant-navy-belt' },
        { label: 'Navy Officer Epaulettes', url: 'product.php?slug=navy-officer-epaulettes' },
        { label: 'Indian Army Olive Beret', url: 'product.php?slug=indian-army-beret' }
      ];
      const searchInput = document.getElementById('mobile-search-input');
      const suggestionsBox = document.getElementById('mobile-search-suggestions');

      document.getElementById('bottom-search-btn')?.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
        setTimeout(() => searchInput?.focus(), 200);
      });

      searchInput?.addEventListener('input', () => {
        const query = searchInput.value.trim().toLowerCase();
        suggestionsBox.innerHTML = '';
        if (!query) {
          suggestionsBox.classList.add('hidden');
          searchInput.setAttribute('aria-expanded', 'false');
          return;
        }
        const matches = catalog.filter((item) => item.label.toLowerCase().includes(query)).slice(0, 5);
        if (!matches.length) {
          suggestionsBox.classList.add('hidden');
          searchInput.setAttribute('aria-expanded', 'false');
          return;
        }
        matches.forEach((item) => {
          const li = document.createElement('li');
          li.setAttribute('role', 'option');
          li.className = 'px-3 py-2 text-[13px] text-navy hover:bg-surface cursor-pointer';
          li.textContent = item.label;
          li.addEventListener('click', () => { window.location.href = item.url; });
          suggestionsBox.appendChild(li);
        });
        suggestionsBox.classList.remove('hidden');
        searchInput.setAttribute('aria-expanded', 'true');
      });

      document.querySelectorAll('.product-card').forEach((card) => {
        const mrp = Number(card.dataset.mrp || 0);
        const price = Number(card.dataset.price || 0);
        const badge = card.querySelector('.discount-badge');
        if (mrp > price && badge) {
          const pct = Math.round(((mrp - price) / mrp) * 100);
          badge.textContent = `${pct}% OFF`;
        }

        const wishlistBtn = card.querySelector('.wishlist-btn');
        wishlistBtn?.addEventListener('click', (e) => {
          e.preventDefault();
          e.stopPropagation();
          const icon = wishlistBtn.querySelector('.material-symbols-outlined');
          const active = icon.textContent.trim() === 'favorite';
          icon.textContent = active ? 'favorite_border' : 'favorite';
          icon.style.fontVariationSettings = active ? "'FILL' 0" : "'FILL' 1";
          wishlistBtn.classList.toggle('text-error', !active);
          wishlistBtn.classList.toggle('text-navy', active);
        });

        const link = card.querySelector('.product-link');
        link?.addEventListener('click', () => {
          try {
            const history = JSON.parse(localStorage.getItem('rr_recently_viewed') || '[]');
            const entry = {
              name: card.dataset.productName || 'Product',
              price: card.dataset.price || '',
              img: card.dataset.productImg || '',
              url: card.dataset.productUrl || 'shop.php'
            };
            const filtered = [entry, ...history.filter((i) => i.url !== entry.url)].slice(0, 3);
            localStorage.setItem('rr_recently_viewed', JSON.stringify(filtered));
          } catch (_) {}
        });
      });

      // Recently Viewed Products (render only when browsing history exists)
      try {
        const recent = JSON.parse(localStorage.getItem('rr_recently_viewed') || '[]');
        if (Array.isArray(recent) && recent.length > 0) {
          const section = document.getElementById('recently-viewed-section');
          const grid = document.getElementById('recently-viewed-grid');
          recent.slice(0, 3).forEach((item) => {
            const card = document.createElement('a');
            card.href = item.url || 'shop.php';
            card.className = 'bg-surface-card border border-outline-variant rounded-lg p-1.5 shadow-sm flex flex-col gap-1';
            const imgWrap = document.createElement('div');
            imgWrap.className = 'aspect-square w-full bg-surface rounded p-1.5 flex items-center justify-center';
            const img = document.createElement('img');
            img.src = item.img || 'https://lh3.googleusercontent.com/aida/ALJJyrDFfyyPPSQpuzouwLg23ZdTO37Hyz4VPYu9ei0CbBtHtB09LAw_JxIQD0bnHZcmLPCFoTesU-N-Bf_yKaYvF6uWM39A7MFfzH2h-nsUCB0QQl9WxwdFxEMlolXaWV8UxGJVQK3jAZtezpCvCXPZqvqegNbuRQ71PZPgZRvPuBzQHX2wW1jnajSZShsXlNvcu3MGMexQ6y2GVatmhZPNQJsw-xAl1db15MF-lXhEKICUKl9XgHs';
            img.alt = item.name || 'Recently viewed product';
            img.className = 'max-h-full max-w-full object-contain';
            img.loading = 'lazy';
            imgWrap.appendChild(img);
            const title = document.createElement('h3');
            title.className = 'font-title text-[12px] leading-tight font-semibold text-navy line-clamp-2 min-h-8';
            title.textContent = item.name || '';
            const price = document.createElement('span');
            price.className = 'font-title text-[13px] leading-tight font-bold text-navy tabular-nums';
            price.textContent = item.price ? `₹${item.price}` : '';
            card.append(imgWrap, title, price);
            grid.appendChild(card);
          });
          section?.classList.remove('hidden');
        }
      } catch (_) {}

      // Share Website Option
      const shareBtn = document.getElementById('share-site-btn');
      const shareFeedback = document.getElementById('share-feedback');
      shareBtn?.addEventListener('click', async () => {
        const shareData = {
          title: 'RR Enterprises — Defence Uniform Accessories',
          text: 'Explore Indian Navy, Indian Army & Merchant Navy uniform accessories at RR Enterprises.',
          url: window.location.href
        };
        if (navigator.share) {
          try {
            await navigator.share(shareData);
            if (shareFeedback) shareFeedback.textContent = 'Shared!';
          } catch (_) {}
        } else if (navigator.clipboard) {
          try {
            await navigator.clipboard.writeText(window.location.href);
            if (shareFeedback) {
              shareFeedback.textContent = 'Link Copied';
              setTimeout(() => { shareFeedback.textContent = 'Share Store'; }, 2000);
            }
          } catch (_) {}
        }
      });
    })();
  </script>


</body></html>