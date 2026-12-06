<?php $pageTitle = 'My Account — RR Enterprises'; ?>
<?php include __DIR__ . '/includes/storefront/head-shared-2.php'; ?>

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
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-9 w-auto object-contain rounded">
          </a>
        </div>

        <div class="flex items-center gap-0.5 shrink-0">
          <a href="https://wa.me/919999999999" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp" class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-whatsapp text-on-whatsapp shadow-sm mr-0.5">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chat</span>
          </a>
          <a href="wishlist.php" aria-label="Wishlist" class="inline-flex items-center justify-center w-10 h-10 rounded-full text-navy hover:bg-surface">
            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">favorite_border</span>
          </a>
          <a href="account.php" aria-current="page" aria-label="Account" class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-gold-soft text-navy">
            <span class="material-symbols-outlined text-[22px]" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">person</span>
          </a>
          <a href="cart.php" aria-label="Shopping Cart" class="relative inline-flex items-center justify-center w-10 h-10 rounded-full text-navy hover:bg-surface">
            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">shopping_cart</span>
            <span class="absolute top-1 right-1 min-w-4 h-4 px-1 rounded-full bg-gold text-on-gold font-label text-[10px] font-bold flex items-center justify-center tabular-nums">3</span>
          </a>
        </div>
      </div>

      <div class="px-3 pb-2.5">
        <form action="shop.php" method="GET" role="search" class="relative w-full">
          <div class="flex items-center bg-surface border border-outline-variant rounded-full px-3 py-1 focus-within:border-navy">
            <span class="material-symbols-outlined text-on-surface-variant text-[20px] mr-2" aria-hidden="true">search</span>
            <input id="m-search-input" name="q" type="search" aria-label="Search products" placeholder="Search badge, cap, belt, shoes..." autocomplete="off" class="w-full border-0 bg-transparent text-[13px] text-navy placeholder:text-on-surface-variant focus:ring-0 p-1.5">
            <button type="submit" aria-label="Submit search" class="inline-flex items-center justify-center w-9 h-9 rounded-full text-navy hover:text-gold shrink-0">
              <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_forward</span>
            </button>
          </div>
        </form>
      </div>
    </header>

    <!-- Mobile Drawer -->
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
            <li><a href="categories.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">All Categories</a></li>
            <li><a href="account.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg bg-navy text-on-navy font-title text-[14px] font-semibold">My Account</a></li>
            <li><a href="track_order.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Track Order</a></li>
            <li><a href="contact.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Contact Support</a></li>
          </ul>
        </div>
      </nav>
    </div>

    <main id="m-account-app" data-account-endpoint="api/account.php" class="flex-1 flex flex-col gap-3.5">

      <!-- 1. Breadcrumb + Preview State Pills -->
      <section class="bg-surface-card border-b border-outline-variant px-3 py-3 flex flex-col gap-2">
        <nav aria-label="Breadcrumb" class="flex items-center gap-1 text-[11px] text-on-surface-variant">
          <a href="index.php">Home</a>
          <span class="material-symbols-outlined text-[13px]" aria-hidden="true">chevron_right</span>
          <span class="text-navy font-semibold" aria-current="page">My Account</span>
        </nav>
        <div class="flex items-center gap-1.5 overflow-x-auto pb-0.5">
          <button type="button" data-mstate="normal" class="m-astate-btn shrink-0 px-2.5 py-1 rounded-lg bg-navy text-on-navy text-[11px] font-semibold">Active</button>
          <button type="button" data-mstate="empty" class="m-astate-btn shrink-0 px-2.5 py-1 rounded-lg bg-surface border border-outline-variant text-navy text-[11px] font-semibold">Empty</button>
          <button type="button" data-mstate="error" class="m-astate-btn shrink-0 px-2.5 py-1 rounded-lg bg-surface border border-outline-variant text-navy text-[11px] font-semibold">Network Error</button>
          <button type="button" data-mstate="expired" class="m-astate-btn shrink-0 px-2.5 py-1 rounded-lg bg-surface border border-outline-variant text-navy text-[11px] font-semibold">Session Expired</button>
          <button type="button" data-mstate="unauth" class="m-astate-btn shrink-0 px-2.5 py-1 rounded-lg bg-surface border border-outline-variant text-navy text-[11px] font-semibold">Unauthorised</button>
        </div>
      </section>

      <!-- System Alert Banner -->
      <section id="m-sys-banner" class="hidden px-3" role="alert">
        <div class="bg-surface-card border border-error rounded-xl p-4 flex flex-col gap-2 shadow-sm">
          <p id="m-sys-title" class="font-headline text-sm font-bold text-navy">Network error</p>
          <p id="m-sys-desc" class="text-xs text-on-surface-variant">Please check your connection and try again.</p>
          <a href="login.php" class="self-start min-h-[44px] px-4 rounded-lg bg-gold text-on-gold text-xs font-bold inline-flex items-center">Sign In</a>
        </div>
      </section>

      <div id="m-acc-body" class="flex flex-col gap-3.5 px-3">

        <!-- 2. Profile Welcome Card -->
        <section class="bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm flex flex-col gap-3">
          <div class="flex items-center gap-3">
            <div class="w-13 h-13 w-12 h-12 rounded-full bg-navy text-gold font-headline text-base font-bold flex items-center justify-center shrink-0 border-2 border-gold">RN</div>
            <div class="min-w-0 flex-1">
              <h1 class="font-headline text-base font-bold text-navy leading-snug">Welcome Back, Rajesh Nair</h1>
              <div class="flex items-center gap-1.5 text-[11px] text-on-surface-variant mt-0.5 flex-wrap">
                <span class="truncate">rajesh.nair@example.in</span>
                <span class="inline-flex items-center gap-0.5 px-1.5 py-0.5 rounded-full bg-rating-green text-on-rating-green font-semibold text-[10px]">
                  <span class="material-symbols-outlined text-[11px]" aria-hidden="true">verified</span>
                  <span>Verified</span>
                </span>
              </div>
              <p class="text-[11px] text-on-surface-variant mt-0.5 tabular-nums">+91 ••••••3210 · Customer since Jan 2026</p>
            </div>
          </div>
          <button type="button" id="m-open-edit-profile" class="w-full min-h-[44px] rounded-lg border border-navy text-navy font-title text-xs font-bold flex items-center justify-center gap-1.5">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span>
            <span>Edit Profile</span>
          </button>
        </section>

        <!-- 3. 2x2 Summary Cards -->
        <section aria-label="Account Summary" class="grid grid-cols-2 gap-2.5">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-3 shadow-sm flex flex-col gap-1">
            <div class="flex items-center justify-between">
              <span class="material-symbols-outlined text-gold-dark text-[20px]" aria-hidden="true">inventory_2</span>
              <span class="font-headline text-xl font-bold text-navy tabular-nums m-count-val" data-normal="4">4</span>
            </div>
            <p class="text-xs font-bold text-navy">Total Orders</p>
            <a href="#m-orders-sec" class="text-[11px] font-semibold text-gold-dark underline">View Orders</a>
          </div>
          <div class="bg-surface-card border border-outline-variant rounded-xl p-3 shadow-sm flex flex-col gap-1">
            <div class="flex items-center justify-between">
              <span class="material-symbols-outlined text-gold-dark text-[20px]" aria-hidden="true">local_shipping</span>
              <span class="font-headline text-xl font-bold text-navy tabular-nums m-count-val" data-normal="1">1</span>
            </div>
            <p class="text-xs font-bold text-navy">Active Orders</p>
            <a href="track_order.php" class="text-[11px] font-semibold text-gold-dark underline">Track Active</a>
          </div>
          <div class="bg-surface-card border border-outline-variant rounded-xl p-3 shadow-sm flex flex-col gap-1">
            <div class="flex items-center justify-between">
              <span class="material-symbols-outlined text-gold-dark text-[20px]" aria-hidden="true">favorite_border</span>
              <span class="font-headline text-xl font-bold text-navy tabular-nums m-count-val" data-normal="3">3</span>
            </div>
            <p class="text-xs font-bold text-navy">Wishlist Items</p>
            <a href="#m-wishlist-sec" class="text-[11px] font-semibold text-gold-dark underline">View Wishlist</a>
          </div>
          <div class="bg-surface-card border border-outline-variant rounded-xl p-3 shadow-sm flex flex-col gap-1">
            <div class="flex items-center justify-between">
              <span class="material-symbols-outlined text-gold-dark text-[20px]" aria-hidden="true">location_on</span>
              <span class="font-headline text-xl font-bold text-navy tabular-nums m-count-val" data-normal="2">2</span>
            </div>
            <p class="text-xs font-bold text-navy">Saved Addresses</p>
            <button type="button" id="m-open-addr-sheet" class="text-left text-[11px] font-semibold text-gold-dark underline">Manage</button>
          </div>
        </section>

        <!-- 5. Recent Orders -->
        <section id="m-orders-sec" class="bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm flex flex-col gap-3">
          <div class="flex items-center justify-between">
            <h2 class="font-headline text-sm font-bold text-navy">Your Recent Orders</h2>
            <a href="#m-orders-sec" class="text-xs font-bold text-navy underline">View All</a>
          </div>

          <div id="m-orders-list" class="flex flex-col gap-2.5">
            <article class="border border-outline-variant rounded-xl p-3 flex flex-col gap-2.5">
              <div class="flex items-center justify-between text-[11px]">
                <span class="font-mono font-bold text-navy">RR-2026-004812</span>
                <span class="px-2 py-0.5 rounded-full bg-gold-soft text-navy font-bold">Shipped</span>
              </div>
              <div class="flex items-center gap-2.5">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Merchant Navy Captain Epaulettes" class="w-12 h-12 rounded-lg object-cover border border-outline-variant shrink-0">
                <div class="min-w-0 flex-1">
                  <p class="text-xs font-semibold text-navy truncate">Merchant Navy Captain Epaulettes + 1</p>
                  <p class="text-[11px] text-on-surface-variant tabular-nums">04 Dec 2026 · <strong class="text-navy">₹1,928</strong> · Paid</p>
                </div>
              </div>
              <div class="flex gap-2">
                <a href="track_order.php" class="flex-1 min-h-[44px] rounded-lg bg-gold text-on-gold font-title text-xs font-bold flex items-center justify-center">Track Order</a>
                <button type="button" class="flex-1 min-h-[44px] rounded-lg border border-navy text-navy font-title text-xs font-semibold">View Details</button>
              </div>
            </article>

            <article class="border border-outline-variant rounded-xl p-3 flex flex-col gap-2.5">
              <div class="flex items-center justify-between text-[11px]">
                <span class="font-mono font-bold text-navy">RR-2026-004190</span>
                <span class="px-2 py-0.5 rounded-full bg-rating-green text-on-rating-green font-bold">Delivered</span>
              </div>
              <div class="flex items-center gap-2.5">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrAaMy28-7IVNhfgn5jgXrUpeNYX2zog7PNvKt6Rl_QY-m5M3Of1afEVOGAto6QqG6f7aX4wy2xua8o346ICLf-W94xNsfnij2FOiYYVVFvlHjC65ak6JqAzXN7h6h9hqckN9lVXotE3ZMz4qFhxnn4huP04fMzOGw2p4ctCtMV-dotR7cD8sggHRHl8-oWZ68ckqXuqxNZ_JqJF_rlJihL6Wun4OfcgCsU-rF_PuLz9c5k89bN_Bz56ap32YD0JJQ" alt="Merchant Navy Officer Peak Cap" class="w-12 h-12 rounded-lg object-cover border border-outline-variant shrink-0">
                <div class="min-w-0 flex-1">
                  <p class="text-xs font-semibold text-navy truncate">Merchant Navy Officer Peak Cap</p>
                  <p class="text-[11px] text-on-surface-variant tabular-nums">18 Nov 2026 · <strong class="text-navy">₹1,450</strong> · Paid</p>
                </div>
              </div>
              <button type="button" class="w-full min-h-[44px] rounded-lg bg-gold text-on-gold font-title text-xs font-bold">Buy Again</button>
            </article>
          </div>

          <div id="m-orders-empty" class="hidden py-5 text-center flex flex-col items-center gap-2">
            <p class="text-xs font-bold text-navy">No orders placed yet</p>
            <a href="categories.php" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold text-xs font-bold inline-flex items-center">Browse Categories</a>
          </div>
        </section>

        <!-- 8. Your Wishlist (Compact 3-Column Cards on Mobile) -->
        <section id="m-wishlist-sec" class="bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm flex flex-col gap-3">
          <div class="flex items-center justify-between">
            <h2 class="font-headline text-sm font-bold text-navy">Your Wishlist</h2>
            <a href="wishlist.php" class="text-xs font-bold text-navy underline">View Full</a>
          </div>

          <div id="m-wishlist-grid" class="grid grid-cols-3 gap-2">
            <a href="product.php" class="flex flex-col gap-1">
              <div class="relative aspect-square rounded-lg overflow-hidden border border-outline-variant bg-surface">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrBaVurEUrccfKO2FGyyzG-kOqotxvs9SooCngNMa2cSHZ3jy6CS-DGPl4ABarDktY1fgQ35ObDcsdJNiCWIG_JHuEOR-UytrhO5xcmcIyhaYnlIcvjfqQEO-LvbAKrpNpGEzWeuJZiZsA7XbDfSsKlgDcRnj_VCyqs68fgQ1H3C493wv7_V1RnNu6Xn8NBY_hQ8KKSRFKji7MVmQMWPpV48NhJk7U7kDW6lUAsBbjB4-e-cW-tA0qMPkBN4GZI" alt="Indian Navy Peak Cap" class="w-full h-full object-cover">
                <span class="absolute top-1 left-1 px-1 py-0.5 rounded bg-error text-on-error text-[9px] font-bold">15%</span>
                <span class="material-symbols-outlined text-error text-[14px] absolute top-1 right-1 bg-surface-card rounded-full p-0.5" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">favorite</span>
              </div>
              <p class="text-[12px] font-medium text-navy leading-tight line-clamp-2">Indian Navy Peak Cap</p>
              <p class="text-[13px] font-bold text-navy tabular-nums">₹1,399</p>
            </a>

            <a href="product.php" class="flex flex-col gap-1">
              <div class="relative aspect-square rounded-lg overflow-hidden border border-outline-variant bg-surface">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrATUDeqvMI0ouHUiMUFLKGYDEmFmtSuNL1BObWz-2hL96llo4suHr_-i1weR7BezXu73nqilU6gfFmmxpIHNH8OWpliCjwsofcs2snAtp-TiVRnqUjMlEs_VBRS_Weu99Iq2uQsJvzhXVawAantwBSRRCN6AqSX_aaFRuFexV3IpOCpYYGIbE-DLYH2MagWapmnJwg9noA-OyiP4IQfkhBihxSLdNzxHpW6qxkZdq7HJVgp9Czzj2xQkKRO" alt="White Parade Shoes" class="w-full h-full object-cover">
                <span class="absolute top-1 left-1 px-1 py-0.5 rounded bg-error text-on-error text-[9px] font-bold">10%</span>
                <span class="material-symbols-outlined text-error text-[14px] absolute top-1 right-1 bg-surface-card rounded-full p-0.5" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">favorite</span>
              </div>
              <p class="text-[12px] font-medium text-navy leading-tight line-clamp-2">White Parade Shoes</p>
              <p class="text-[13px] font-bold text-navy tabular-nums">₹2,199</p>
            </a>

            <a href="product.php" class="flex flex-col gap-1">
              <div class="relative aspect-square rounded-lg overflow-hidden border border-outline-variant bg-surface">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrBSAjCvf1jRuMTGOMzKmU3xVjl29uFcLYMbb2VhzPipBf5A5vVsb-TbMHwP4Vk2Yx20KR2oEa6zDwUzSU6UFRAcKXe5VEPKsSCXs_Nu92zxi-Z7JJ5DS_DGu3pKOftuHtAg1Tb056xZTdVa35JEBc9GMPJ7ors1-NP5F1r_irezhcGVoT8tE1NeS-jQ55t9ZA6bYJ8hLPzRmSZbfMkLTfXZWTdkDXySN4rWkBIySzGKrjuf5jy2MBPeat_3dFEXZ24" alt="Woollen Beret" class="w-full h-full object-cover">
                <span class="material-symbols-outlined text-error text-[14px] absolute top-1 right-1 bg-surface-card rounded-full p-0.5" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">favorite</span>
              </div>
              <p class="text-[12px] font-medium text-navy leading-tight line-clamp-2">Olive Woollen Beret</p>
              <p class="text-[13px] font-bold text-navy tabular-nums">₹549</p>
            </a>
          </div>

          <div id="m-wishlist-empty" class="hidden py-4 text-center text-xs text-on-surface-variant">
            Your wishlist is empty.
          </div>
        </section>

        <!-- 4. Grouped Navigation Rows (Shopping, Account, Support, Security) -->
        <section class="bg-surface-card border border-outline-variant rounded-xl overflow-hidden shadow-sm">
          <div class="px-4 py-2 bg-surface border-b border-outline-variant text-[11px] font-bold text-on-surface-variant uppercase tracking-wide">Shopping</div>
          <div class="divide-y divide-outline-variant">
            <a href="track_order.php" class="flex items-center justify-between px-4 min-h-[48px] text-xs font-semibold text-navy">
              <span class="inline-flex items-center gap-2.5"><span class="material-symbols-outlined text-gold-dark text-[18px]" aria-hidden="true">local_shipping</span>Track Order</span>
              <span class="material-symbols-outlined text-on-surface-variant text-[18px]" aria-hidden="true">chevron_right</span>
            </a>
            <button type="button" class="m-sheet-trigger w-full flex items-center justify-between px-4 min-h-[48px] text-xs font-semibold text-navy" data-sheet="invoices">
              <span class="inline-flex items-center gap-2.5"><span class="material-symbols-outlined text-gold-dark text-[18px]" aria-hidden="true">receipt_long</span>GST Tax Invoices</span>
              <span class="material-symbols-outlined text-on-surface-variant text-[18px]" aria-hidden="true">chevron_right</span>
            </button>
            <button type="button" class="m-sheet-trigger w-full flex items-center justify-between px-4 min-h-[48px] text-xs font-semibold text-navy" data-sheet="returns">
              <span class="inline-flex items-center gap-2.5"><span class="material-symbols-outlined text-gold-dark text-[18px]" aria-hidden="true">assignment_return</span>Returns and Refunds</span>
              <span class="material-symbols-outlined text-on-surface-variant text-[18px]" aria-hidden="true">chevron_right</span>
            </button>
          </div>

          <div class="px-4 py-2 bg-surface border-y border-outline-variant text-[11px] font-bold text-on-surface-variant uppercase tracking-wide">Account</div>
          <div class="divide-y divide-outline-variant">
            <button type="button" id="m-row-addr" class="w-full flex items-center justify-between px-4 min-h-[48px] text-xs font-semibold text-navy">
              <span class="inline-flex items-center gap-2.5"><span class="material-symbols-outlined text-gold-dark text-[18px]" aria-hidden="true">location_on</span>Saved Addresses (2)</span>
              <span class="material-symbols-outlined text-on-surface-variant text-[18px]" aria-hidden="true">chevron_right</span>
            </button>
            <button type="button" class="m-sheet-trigger w-full flex items-center justify-between px-4 min-h-[48px] text-xs font-semibold text-navy" data-sheet="notifications">
              <span class="inline-flex items-center gap-2.5"><span class="material-symbols-outlined text-gold-dark text-[18px]" aria-hidden="true">notifications</span>Notifications (2 unread)</span>
              <span class="material-symbols-outlined text-on-surface-variant text-[18px]" aria-hidden="true">chevron_right</span>
            </button>
          </div>

          <div class="px-4 py-2 bg-surface border-y border-outline-variant text-[11px] font-bold text-on-surface-variant uppercase tracking-wide">Support &amp; Security</div>
          <div class="divide-y divide-outline-variant">
            <button type="button" class="m-sheet-trigger w-full flex items-center justify-between px-4 min-h-[48px] text-xs font-semibold text-navy" data-sheet="support">
              <span class="inline-flex items-center gap-2.5"><span class="material-symbols-outlined text-gold-dark text-[18px]" aria-hidden="true">support_agent</span>Customer Support &amp; Tickets</span>
              <span class="material-symbols-outlined text-on-surface-variant text-[18px]" aria-hidden="true">chevron_right</span>
            </button>
            <button type="button" class="m-sheet-trigger w-full flex items-center justify-between px-4 min-h-[48px] text-xs font-semibold text-navy" data-sheet="security">
              <span class="inline-flex items-center gap-2.5"><span class="material-symbols-outlined text-gold-dark text-[18px]" aria-hidden="true">shield_lock</span>Account Security</span>
              <span class="material-symbols-outlined text-on-surface-variant text-[18px]" aria-hidden="true">chevron_right</span>
            </button>
          </div>
        </section>

        <!-- Inline Support & Logout -->
        <section class="bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm flex flex-col gap-2.5">
          <h2 class="font-headline text-sm font-bold text-navy">How Can We Help You?</h2>
          <div class="grid grid-cols-2 gap-2">
            <a href="https://wa.me/919999999999" target="_blank" rel="noopener noreferrer" class="min-h-[44px] rounded-lg bg-whatsapp text-on-whatsapp text-xs font-bold flex items-center justify-center gap-1.5">
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chat</span>
              <span>WhatsApp</span>
            </a>
            <a href="mailto:support@rrenterprises.in" class="min-h-[44px] rounded-lg border border-navy text-navy text-xs font-bold flex items-center justify-center">Email Support</a>
          </div>
        </section>

        <button type="button" id="m-open-logout" class="w-full min-h-[48px] rounded-xl border border-error bg-surface-card text-error font-title text-xs font-bold flex items-center justify-center gap-2">
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">logout</span>
          <span>Logout</span>
        </button>

      </div>
    </main>

    <!-- Mobile Navy Footer -->
    <?php include __DIR__ . '/includes/storefront/footer-mobile-1.php'; ?>


    <!-- Fixed 5-Tab Mobile Bottom Navigation (Account highlighted gold) -->
    <nav aria-label="Primary Mobile Navigation" style="padding-bottom: env(safe-area-inset-bottom, 0px);" class="fixed bottom-0 inset-x-0 z-50 bg-navy text-on-navy border-t border-gold/40 shadow-lg">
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
          <span class="absolute top-1.5 right-4 min-w-4 h-4 px-1 rounded-full bg-gold text-on-gold font-label text-[10px] font-bold flex items-center justify-center tabular-nums">3</span>
          <span class="font-label text-[11px] font-medium">Cart</span>
        </a>
        <a href="account.php" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-gold">
          <span class="material-symbols-outlined text-[22px]" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">person</span>
          <span class="font-label text-[11px] font-semibold">Account</span>
        </a>
      </div>
    </nav>
  </div>

  <!-- Mobile Full-Screen Sheet: Edit Profile / Address -->
  <div id="m-full-sheet" class="hidden fixed inset-0 z-50 bg-surface-card flex flex-col" role="dialog" aria-modal="true" aria-label="Account Details Sheet">
    <div class="flex items-center justify-between px-4 py-3 border-b border-outline-variant">
      <h2 id="m-sheet-title" class="font-headline text-base font-bold text-navy">Edit Profile</h2>
      <button id="m-close-sheet" type="button" aria-label="Close" class="w-10 h-10 rounded-full hover:bg-surface flex items-center justify-center text-navy"><span class="material-symbols-outlined text-[22px]">close</span></button>
    </div>
    <div id="m-sheet-content" class="flex-1 overflow-y-auto p-4 flex flex-col gap-3">
      <input type="text" value="Rajesh Nair" aria-label="Full Name" placeholder="Full Name" class="min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
      <input type="email" value="rajesh.nair@example.in" aria-label="Email Address" placeholder="Email Address" class="min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
      <input type="tel" value="9876543210" aria-label="Mobile Number" placeholder="Mobile Number" class="min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
      <p class="text-[11px] text-on-surface-variant">Changing email requires 6-digit email OTP (Attempts remaining: 2 of 3).</p>
      <button id="m-save-sheet" type="button" class="min-h-[48px] rounded-lg bg-gold text-on-gold font-title text-sm font-bold">Save Changes</button>
    </div>
  </div>

  <!-- Mobile Logout Dialog -->
  <div id="m-logout-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-navy/60" role="dialog" aria-modal="true" aria-label="Sign Out Confirmation">
    <div class="bg-surface-card rounded-2xl w-full max-w-xs p-5 flex flex-col gap-3 text-center">
      <h2 class="font-headline text-base font-bold text-navy">Are you sure you want to sign out?</h2>
      <div class="flex gap-2.5">
        <button id="m-cancel-logout" type="button" class="flex-1 min-h-[44px] rounded-lg border border-navy text-navy text-xs font-bold">Cancel</button>
        <a href="login.php" class="flex-1 min-h-[44px] rounded-lg bg-error text-on-error text-xs font-bold flex items-center justify-center">Logout</a>
      </div>
    </div>
  </div>

  <script>
    (function () {
      var drawer = document.getElementById('mobile-drawer');
      document.getElementById('mobile-menu-open').addEventListener('click', function () { drawer.classList.remove('hidden'); });
      document.getElementById('mobile-menu-close').addEventListener('click', function () { drawer.classList.add('hidden'); });
      document.getElementById('mobile-drawer-backdrop').addEventListener('click', function () { drawer.classList.add('hidden'); });
      document.getElementById('m-bottom-search').addEventListener('click', function () { document.getElementById('m-search-input').focus(); });

      var sheet = document.getElementById('m-full-sheet');
      var sheetTitle = document.getElementById('m-sheet-title');
      document.getElementById('m-open-edit-profile').addEventListener('click', function () {
        sheetTitle.textContent = 'Edit Profile';
        sheet.classList.remove('hidden');
      });
      document.getElementById('m-open-addr-sheet').addEventListener('click', function () {
        sheetTitle.textContent = 'Add / Edit Address';
        sheet.classList.remove('hidden');
      });
      document.getElementById('m-row-addr').addEventListener('click', function () {
        sheetTitle.textContent = 'Saved Addresses';
        sheet.classList.remove('hidden');
      });
      document.querySelectorAll('.m-sheet-trigger').forEach(function (b) {
        b.addEventListener('click', function () {
          sheetTitle.textContent = this.textContent.trim();
          sheet.classList.remove('hidden');
        });
      });
      document.getElementById('m-close-sheet').addEventListener('click', function () { sheet.classList.add('hidden'); });
      document.getElementById('m-save-sheet').addEventListener('click', function () { sheet.classList.add('hidden'); });

      var logoutModal = document.getElementById('m-logout-modal');
      document.getElementById('m-open-logout').addEventListener('click', function () { logoutModal.classList.remove('hidden'); });
      document.getElementById('m-cancel-logout').addEventListener('click', function () { logoutModal.classList.add('hidden'); });

      document.querySelectorAll('.m-astate-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
          var s = this.dataset.mstate;
          document.querySelectorAll('.m-astate-btn').forEach(function (b) {
            var act = b.dataset.mstate === s;
            b.classList.toggle('bg-navy', act);
            b.classList.toggle('text-on-navy', act);
            b.classList.toggle('bg-surface', !act);
            b.classList.toggle('text-navy', !act);
          });
          document.getElementById('m-sys-banner').classList.add('hidden');
          document.getElementById('m-acc-body').classList.remove('hidden');
          document.getElementById('m-orders-list').classList.remove('hidden');
          document.getElementById('m-orders-empty').classList.add('hidden');
          document.getElementById('m-wishlist-grid').classList.remove('hidden');
          document.getElementById('m-wishlist-empty').classList.add('hidden');
          document.querySelectorAll('.m-count-val').forEach(function (el) { el.textContent = el.dataset.normal; });

          if (s === 'empty') {
            document.getElementById('m-orders-list').classList.add('hidden');
            document.getElementById('m-orders-empty').classList.remove('hidden');
            document.getElementById('m-wishlist-grid').classList.add('hidden');
            document.getElementById('m-wishlist-empty').classList.remove('hidden');
            document.querySelectorAll('.m-count-val').forEach(function (el) { el.textContent = '0'; });
          } else if (s === 'error' || s === 'expired' || s === 'unauth') {
            document.getElementById('m-sys-banner').classList.remove('hidden');
            if (s !== 'error') document.getElementById('m-acc-body').classList.add('hidden');
            document.getElementById('m-sys-title').textContent = s === 'error' ? 'Network error' : s === 'expired' ? 'Your session has expired' : 'Sign in required';
          }
        });
      });
    })();
  </script>


</body></html>