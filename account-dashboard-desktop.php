<?php $pageTitle = 'My Account — RR Enterprises'; ?>
<?php include __DIR__ . '/includes/storefront/head-shared-2.php'; ?>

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
          <a href="contact.php?type=bulk-order" class="text-gold hover:underline font-semibold">Bulk Quotes</a>
        </div>
      </div>
    </div>

    <!-- Sticky Desktop Header + Mega-Menu -->
    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm">
      <div class="max-w-7xl mx-auto px-6 py-3 flex items-center justify-between gap-6">
        <a href="index.php" aria-label="RR Enterprises Home" class="flex items-center shrink-0">
          <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-12 w-auto object-contain rounded">
        </a>

        <form action="shop.php" method="GET" role="search" class="relative flex-1 max-w-xl">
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
          <a href="account.php" aria-current="page" aria-label="Account" class="inline-flex items-center gap-1.5 px-3.5 py-2 min-h-[44px] rounded-full bg-gold-soft border border-gold text-navy font-semibold">
            <span class="material-symbols-outlined text-[20px] text-navy" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">person</span>
            <span class="font-label text-[13px] font-bold">Account</span>
          </a>
          <a href="cart.php" aria-label="Shopping Cart" class="relative inline-flex items-center gap-1.5 px-4 py-2 min-h-[44px] rounded-full bg-navy text-on-navy hover:bg-navy-light transition-colors">
            <span class="material-symbols-outlined text-[20px] text-gold" aria-hidden="true">shopping_cart</span>
            <span class="font-label text-[13px] font-semibold">Cart</span>
            <span class="min-w-5 h-5 px-1 rounded-full bg-gold text-on-gold font-label text-[11px] font-bold flex items-center justify-center tabular-nums">3</span>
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
          <a href="category.php?slug=caps-berets" class="inline-flex items-center gap-1 px-2.5 py-2.5 min-h-[44px] font-title text-[13px] font-medium text-navy hover:text-gold-dark">Caps &amp; Berets</a>
          <a href="category.php?slug=belts" class="inline-flex items-center gap-1 px-2.5 py-2.5 min-h-[44px] font-title text-[13px] font-medium text-navy hover:text-gold-dark">Belts</a>
          <a href="category.php?slug=epaulettes" class="inline-flex items-center gap-1 px-2.5 py-2.5 min-h-[44px] font-title text-[13px] font-medium text-navy hover:text-gold-dark">Epaulettes &amp; Badges</a>
          <a href="category.php?slug=shoes" class="inline-flex items-center gap-1 px-2.5 py-2.5 min-h-[44px] font-title text-[13px] font-medium text-navy hover:text-gold-dark">Footwear</a>
          <a href="shop.php?cat=accessories" class="inline-flex items-center gap-1 px-2.5 py-2.5 min-h-[44px] font-title text-[13px] font-medium text-navy hover:text-gold-dark">Accessories</a>
          <a href="contact.php?type=bulk-order" class="inline-flex items-center gap-1 px-2.5 py-2.5 min-h-[44px] font-title text-[13px] font-semibold text-navy hover:text-gold-dark">Bulk Orders</a>
        </div>
      </nav>
    </header>

    <main id="account-app" data-account-endpoint="api/account.php" class="flex-1 flex flex-col gap-6 pb-16">

      <!-- 1. Breadcrumb & Preview State Bar -->
      <section class="bg-surface-card border-b border-outline-variant py-4 px-6">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-4">
          <div class="flex flex-col gap-1">
            <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs text-on-surface-variant">
              <a href="index.php" class="hover:text-navy">Home</a>
              <span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span>
              <span class="text-navy font-semibold" aria-current="page">My Account</span>
            </nav>
            <h1 class="font-headline text-2xl font-bold text-navy">My Account</h1>
          </div>

          <div class="flex flex-wrap items-center gap-1.5 text-xs" role="group" aria-label="Account state preview">
            <span class="text-on-surface-variant font-medium mr-1">State:</span>
            <button type="button" data-astate="normal" class="a-state-btn px-3 py-1.5 rounded-lg bg-navy text-on-navy font-semibold">Active Account</button>
            <button type="button" data-astate="empty" class="a-state-btn px-3 py-1.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold">Empty States</button>
            <button type="button" data-astate="error" class="a-state-btn px-3 py-1.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold">Network Error</button>
            <button type="button" data-astate="expired" class="a-state-btn px-3 py-1.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold">Session Expired</button>
            <button type="button" data-astate="unauth" class="a-state-btn px-3 py-1.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold">Unauthorised</button>
          </div>
        </div>
      </section>

      <!-- Global System Alert Banners (Network Error / Session Expired / Unauthorised) -->
      <section id="acc-system-banner" class="hidden max-w-7xl mx-auto w-full px-6" role="alert">
        <div id="acc-system-card" class="bg-surface-card border border-error rounded-xl p-5 flex items-center justify-between gap-4 shadow-sm">
          <div class="flex items-start gap-3">
            <span id="acc-system-icon" class="material-symbols-outlined text-error text-[24px] shrink-0" aria-hidden="true">error_outline</span>
            <div>
              <h2 id="acc-system-title" class="font-headline text-base font-bold text-navy">Unable to load account details</h2>
              <p id="acc-system-desc" class="text-xs text-on-surface-variant mt-0.5">Please check your connection and try again.</p>
            </div>
          </div>
          <a id="acc-system-cta" href="login.php" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-title text-xs font-bold inline-flex items-center">Sign In</a>
        </div>
      </section>

      <!-- Main Sidebar + Content Grid -->
      <div id="acc-workspace" class="max-w-7xl mx-auto w-full px-6 grid grid-cols-12 gap-8 items-start">

        <!-- 4. Left Sidebar Navigation (260px / 3 cols) -->
        <aside class="col-span-3 bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm flex flex-col gap-4">
          <div class="flex items-center gap-3 pb-3 border-b border-outline-variant">
            <div class="w-11 h-11 rounded-full bg-navy text-gold font-headline text-sm font-bold flex items-center justify-center shrink-0">RN</div>
            <div class="min-w-0">
              <p class="font-title text-sm font-bold text-navy truncate">Rajesh Nair</p>
              <p class="text-[11px] text-on-surface-variant truncate">rajesh.nair@example.in</p>
            </div>
          </div>

          <nav aria-label="Account Sections" class="flex flex-col gap-1">
            <button type="button" data-tab="overview" class="acc-nav-btn w-full flex items-center gap-2.5 px-3 py-2.5 min-h-[44px] rounded-lg bg-navy text-on-navy text-xs font-semibold text-left">
              <span class="material-symbols-outlined text-[18px] text-gold" aria-hidden="true">dashboard</span>
              <span>Account Overview</span>
            </button>
            <button type="button" data-tab="profile" class="acc-nav-btn w-full flex items-center gap-2.5 px-3 py-2.5 min-h-[44px] rounded-lg text-navy hover:bg-surface text-xs font-medium text-left">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">person</span>
              <span>My Profile</span>
            </button>
            <button type="button" data-tab="orders" class="acc-nav-btn w-full flex items-center gap-2.5 px-3 py-2.5 min-h-[44px] rounded-lg text-navy hover:bg-surface text-xs font-medium text-left">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">inventory_2</span>
              <span>My Orders</span>
            </button>
            <a href="track_order.php" class="w-full flex items-center gap-2.5 px-3 py-2.5 min-h-[44px] rounded-lg text-navy hover:bg-surface text-xs font-medium text-left">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">local_shipping</span>
              <span>Track Order</span>
            </a>
            <button type="button" data-tab="wishlist" class="acc-nav-btn w-full flex items-center gap-2.5 px-3 py-2.5 min-h-[44px] rounded-lg text-navy hover:bg-surface text-xs font-medium text-left">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">favorite_border</span>
              <span>Wishlist</span>
            </button>
            <button type="button" data-tab="addresses" class="acc-nav-btn w-full flex items-center gap-2.5 px-3 py-2.5 min-h-[44px] rounded-lg text-navy hover:bg-surface text-xs font-medium text-left">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">location_on</span>
              <span>Saved Addresses</span>
            </button>
            <button type="button" data-tab="invoices" class="acc-nav-btn w-full flex items-center gap-2.5 px-3 py-2.5 min-h-[44px] rounded-lg text-navy hover:bg-surface text-xs font-medium text-left">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">receipt_long</span>
              <span>Invoices</span>
            </button>
            <button type="button" data-tab="returns" class="acc-nav-btn w-full flex items-center gap-2.5 px-3 py-2.5 min-h-[44px] rounded-lg text-navy hover:bg-surface text-xs font-medium text-left">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">assignment_return</span>
              <span>Returns and Refunds</span>
            </button>
            <button type="button" data-tab="notifications" class="acc-nav-btn w-full flex items-center justify-between px-3 py-2.5 min-h-[44px] rounded-lg text-navy hover:bg-surface text-xs font-medium text-left">
              <span class="inline-flex items-center gap-2.5">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">notifications</span>
                <span>Notifications</span>
              </span>
              <span class="min-w-5 h-5 px-1.5 rounded-full bg-gold text-on-gold text-[10px] font-bold flex items-center justify-center tabular-nums">2</span>
            </button>
            <button type="button" data-tab="support" class="acc-nav-btn w-full flex items-center gap-2.5 px-3 py-2.5 min-h-[44px] rounded-lg text-navy hover:bg-surface text-xs font-medium text-left">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">support_agent</span>
              <span>Customer Support</span>
            </button>
            <button type="button" data-tab="security" class="acc-nav-btn w-full flex items-center gap-2.5 px-3 py-2.5 min-h-[44px] rounded-lg text-navy hover:bg-surface text-xs font-medium text-left">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">shield_lock</span>
              <span>Account Security</span>
            </button>
            <button type="button" id="open-logout-modal" class="w-full flex items-center gap-2.5 px-3 py-2.5 min-h-[44px] rounded-lg text-error hover:bg-error/5 text-xs font-semibold text-left mt-2 border-t border-outline-variant pt-3">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">logout</span>
              <span>Logout</span>
            </button>
          </nav>
        </aside>

        <!-- Main Content Area (9 cols) -->
        <div class="col-span-9 flex flex-col gap-6">

          <!-- TAB: ACCOUNT OVERVIEW (Default) -->
          <div id="tab-overview" class="acc-tab-panel flex flex-col gap-6">

            <!-- 2. Welcome Card -->
            <section class="bg-surface-card border border-outline-variant rounded-xl p-6 shadow-sm flex flex-wrap items-center justify-between gap-4">
              <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-full bg-navy text-gold font-headline text-xl font-bold flex items-center justify-center shrink-0 border-2 border-gold">RN</div>
                <div class="flex flex-col gap-1">
                  <h2 class="font-headline text-xl font-bold text-navy">Welcome Back, Rajesh Nair</h2>
                  <div class="flex flex-wrap items-center gap-2 text-xs text-on-surface-variant">
                    <span>rajesh.nair@example.in</span>
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-rating-green text-on-rating-green font-semibold text-[11px]">
                      <span class="material-symbols-outlined text-[13px]" aria-hidden="true">verified</span>
                      <span>Verified</span>
                    </span>
                    <span aria-hidden="true">·</span>
                    <span class="tabular-nums">+91 ••••••3210</span>
                  </div>
                  <p class="text-[11px] text-on-surface-variant">Customer since January 2026</p>
                </div>
              </div>
              <button type="button" data-jump="profile" class="min-h-[44px] px-4 rounded-lg border border-navy text-navy font-title text-xs font-bold hover:bg-surface inline-flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span>
                <span>Edit Profile</span>
              </button>
            </section>

            <!-- 3. Four Summary Cards -->
            <section aria-label="Account Summary" class="grid grid-cols-4 gap-4">
              <button type="button" data-jump="orders" class="bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm text-left hover:border-gold transition-colors flex flex-col gap-2">
                <div class="flex items-center justify-between">
                  <span class="material-symbols-outlined text-gold-dark text-[22px]" aria-hidden="true">inventory_2</span>
                  <span class="font-headline text-2xl font-bold text-navy tabular-nums acc-count-val" data-normal="4">4</span>
                </div>
                <div>
                  <p class="text-xs font-bold text-navy">Total Orders</p>
                  <span class="text-[11px] font-semibold text-gold-dark underline">View Orders</span>
                </div>
              </button>

              <button type="button" data-jump="orders" class="bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm text-left hover:border-gold transition-colors flex flex-col gap-2">
                <div class="flex items-center justify-between">
                  <span class="material-symbols-outlined text-gold-dark text-[22px]" aria-hidden="true">local_shipping</span>
                  <span class="font-headline text-2xl font-bold text-navy tabular-nums acc-count-val" data-normal="1">1</span>
                </div>
                <div>
                  <p class="text-xs font-bold text-navy">Active Orders</p>
                  <span class="text-[11px] font-semibold text-gold-dark underline">Track Active</span>
                </div>
              </button>

              <button type="button" data-jump="wishlist" class="bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm text-left hover:border-gold transition-colors flex flex-col gap-2">
                <div class="flex items-center justify-between">
                  <span class="material-symbols-outlined text-gold-dark text-[22px]" aria-hidden="true">favorite_border</span>
                  <span class="font-headline text-2xl font-bold text-navy tabular-nums acc-count-val" data-normal="4">4</span>
                </div>
                <div>
                  <p class="text-xs font-bold text-navy">Wishlist Items</p>
                  <span class="text-[11px] font-semibold text-gold-dark underline">View Wishlist</span>
                </div>
              </button>

              <button type="button" data-jump="addresses" class="bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm text-left hover:border-gold transition-colors flex flex-col gap-2">
                <div class="flex items-center justify-between">
                  <span class="material-symbols-outlined text-gold-dark text-[22px]" aria-hidden="true">location_on</span>
                  <span class="font-headline text-2xl font-bold text-navy tabular-nums acc-count-val" data-normal="2">2</span>
                </div>
                <div>
                  <p class="text-xs font-bold text-navy">Saved Addresses</p>
                  <span class="text-[11px] font-semibold text-gold-dark underline">Manage Addresses</span>
                </div>
              </button>
            </section>

            <!-- 5. Your Recent Orders (Up to 3) -->
            <section class="bg-surface-card border border-outline-variant rounded-xl p-6 shadow-sm flex flex-col gap-4">
              <div class="flex items-center justify-between">
                <h2 class="font-headline text-lg font-bold text-navy">Your Recent Orders</h2>
                <button type="button" data-jump="orders" class="text-xs font-bold text-navy hover:text-gold-dark underline">View All Orders</button>
              </div>

              <div id="recent-orders-list" class="flex flex-col gap-3">
                <!-- Order 1 (Shipped) -->
                <article class="border border-outline-variant rounded-xl p-4 flex items-center justify-between gap-4">
                  <div class="flex items-center gap-3.5 min-w-0">
                    <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Merchant Navy Captain Epaulettes" class="w-16 h-16 rounded-lg object-cover border border-outline-variant shrink-0">
                    <div class="min-w-0 flex flex-col gap-1">
                      <div class="flex flex-wrap items-center gap-2">
                        <span class="font-mono text-xs font-bold text-navy">RR-2026-004812</span>
                        <span class="text-[11px] text-on-surface-variant">· 04 Dec 2026</span>
                        <span class="px-2.5 py-0.5 rounded-full bg-gold-soft text-navy text-[11px] font-bold">Shipped</span>
                        <span class="px-2 py-0.5 rounded-full bg-rating-green text-on-rating-green text-[11px] font-semibold">Paid</span>
                      </div>
                      <p class="font-title text-sm font-semibold text-navy truncate">Merchant Navy Captain Epaulettes + 1 more item</p>
                      <p class="text-xs text-on-surface-variant tabular-nums">2 items · <strong class="text-navy">₹1,928</strong></p>
                    </div>
                  </div>
                  <div class="flex items-center gap-2 shrink-0">
                    <a href="track_order.php?order=RR-2026-004812" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-title text-xs font-bold inline-flex items-center">Track Order</a>
                    <button type="button" data-jump="orders" class="min-h-[44px] px-3.5 rounded-lg border border-navy text-navy font-title text-xs font-semibold hover:bg-surface">View Details</button>
                  </div>
                </article>

                <!-- Order 2 (Delivered) -->
                <article class="border border-outline-variant rounded-xl p-4 flex items-center justify-between gap-4">
                  <div class="flex items-center gap-3.5 min-w-0">
                    <img src="https://lh3.googleusercontent.com/aida/ALJJyrAaMy28-7IVNhfgn5jgXrUpeNYX2zog7PNvKt6Rl_QY-m5M3Of1afEVOGAto6QqG6f7aX4wy2xua8o346ICLf-W94xNsfnij2FOiYYVVFvlHjC65ak6JqAzXN7h6h9hqckN9lVXotE3ZMz4qFhxnn4huP04fMzOGw2p4ctCtMV-dotR7cD8sggHRHl8-oWZ68ckqXuqxNZ_JqJF_rlJihL6Wun4OfcgCsU-rF_PuLz9c5k89bN_Bz56ap32YD0JJQ" alt="Merchant Navy Officer Peak Cap" class="w-16 h-16 rounded-lg object-cover border border-outline-variant shrink-0">
                    <div class="min-w-0 flex flex-col gap-1">
                      <div class="flex flex-wrap items-center gap-2">
                        <span class="font-mono text-xs font-bold text-navy">RR-2026-004190</span>
                        <span class="text-[11px] text-on-surface-variant">· 18 Nov 2026</span>
                        <span class="px-2.5 py-0.5 rounded-full bg-rating-green text-on-rating-green text-[11px] font-bold">Delivered</span>
                        <span class="px-2 py-0.5 rounded-full bg-rating-green text-on-rating-green text-[11px] font-semibold">Paid</span>
                      </div>
                      <p class="font-title text-sm font-semibold text-navy truncate">Merchant Navy Officer Peak Cap (White)</p>
                      <p class="text-xs text-on-surface-variant tabular-nums">1 item · <strong class="text-navy">₹1,450</strong></p>
                    </div>
                  </div>
                  <div class="flex items-center gap-2 shrink-0">
                    <button type="button" class="buy-again-btn min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-title text-xs font-bold">Buy Again</button>
                    <button type="button" data-jump="orders" class="min-h-[44px] px-3.5 rounded-lg border border-navy text-navy font-title text-xs font-semibold hover:bg-surface">View Details</button>
                  </div>
                </article>

                <!-- Order 3 (Return Requested) -->
                <article class="border border-outline-variant rounded-xl p-4 flex items-center justify-between gap-4">
                  <div class="flex items-center gap-3.5 min-w-0">
                    <img src="https://lh3.googleusercontent.com/aida/ALJJyrDsluQrgRiFFJOLi5f2doui5h7CbyKm7yqQ643853dWYYiXide0BnpouieFDxCcKmft-DTcHZAiPTUOVaJmw_8oOKkAt3bDXgJfYwN1L4zTMVPaZRiHgm3Ejyd722I4IOvkgBWZPb273CxPhx5WNudNMEFz5lNPVqvMRwVklql5kxPNb4sV-5BthWmAuRM9uxveEbysfN3N5c_COqW5t-gUMShk4ihQirKUBASYeTfk1Cv_" alt="Brass Anchor Parade Belt" class="w-16 h-16 rounded-lg object-cover border border-outline-variant shrink-0">
                    <div class="min-w-0 flex flex-col gap-1">
                      <div class="flex flex-wrap items-center gap-2">
                        <span class="font-mono text-xs font-bold text-navy">RR-2026-003755</span>
                        <span class="text-[11px] text-on-surface-variant">· 02 Nov 2026</span>
                        <span class="px-2.5 py-0.5 rounded-full bg-amber-soft text-amber text-[11px] font-bold">Return Requested</span>
                        <span class="px-2 py-0.5 rounded-full bg-rating-green text-on-rating-green text-[11px] font-semibold">Paid</span>
                      </div>
                      <p class="font-title text-sm font-semibold text-navy truncate">Brass Anchor Parade Belt (34 inch)</p>
                      <p class="text-xs text-on-surface-variant tabular-nums">1 item · <strong class="text-navy">₹899</strong></p>
                    </div>
                  </div>
                  <div class="flex items-center gap-2 shrink-0">
                    <button type="button" data-jump="returns" class="min-h-[44px] px-4 rounded-lg border border-navy text-navy font-title text-xs font-bold hover:bg-surface">Return Status</button>
                  </div>
                </article>
              </div>

              <!-- Empty Orders State -->
              <div id="recent-orders-empty" class="hidden py-8 text-center flex flex-col items-center gap-2">
                <span class="material-symbols-outlined text-on-surface-variant text-[36px]" aria-hidden="true">inventory_2</span>
                <p class="font-title text-sm font-bold text-navy">No orders placed yet</p>
                <p class="text-xs text-on-surface-variant">When you place an order, its status and tracking will appear here.</p>
                <a href="categories.php" class="mt-2 min-h-[44px] px-5 rounded-lg bg-gold text-on-gold font-title text-xs font-bold inline-flex items-center">Browse Categories</a>
              </div>
            </section>

            <!-- 7 & 8. Addresses Preview + Wishlist Preview -->
            <div class="grid grid-cols-12 gap-6">
              <!-- Addresses Preview -->
              <section class="col-span-5 bg-surface-card border border-outline-variant rounded-xl p-5 shadow-sm flex flex-col gap-3">
                <div class="flex items-center justify-between">
                  <h2 class="font-headline text-base font-bold text-navy">Default Address</h2>
                  <button type="button" data-jump="addresses" class="text-xs font-bold text-navy underline">Manage All</button>
                </div>
                <div id="overview-address-card" class="rounded-lg border border-gold bg-gold-soft/20 p-3.5 flex flex-col gap-1.5">
                  <div class="flex items-center justify-between">
                    <span class="font-title text-xs font-bold text-navy">Rajesh Nair</span>
                    <div class="flex items-center gap-1.5">
                      <span class="px-2 py-0.5 rounded bg-surface-card border border-outline-variant text-[10px] font-semibold text-navy">Home</span>
                      <span class="px-2 py-0.5 rounded bg-navy text-gold text-[10px] font-bold">Default</span>
                    </div>
                  </div>
                  <p class="text-xs text-on-surface-variant leading-relaxed">Flat 402, Sea Breeze Residency, Colaba Causeway, Mumbai, Maharashtra - 400005, India</p>
                  <p class="text-xs font-medium text-navy tabular-nums">Mobile: +91 ••••••3210</p>
                </div>
                <div id="overview-address-empty" class="hidden py-6 text-center text-xs text-on-surface-variant">
                  No saved addresses yet.
                </div>
              </section>

              <!-- Wishlist Preview (Up to 4) -->
              <section class="col-span-7 bg-surface-card border border-outline-variant rounded-xl p-5 shadow-sm flex flex-col gap-3">
                <div class="flex items-center justify-between">
                  <h2 class="font-headline text-base font-bold text-navy">Your Wishlist</h2>
                  <button type="button" data-jump="wishlist" class="text-xs font-bold text-navy underline">View Full Wishlist</button>
                </div>
                <div id="overview-wishlist-grid" class="grid grid-cols-2 gap-3">
                  <div class="border border-outline-variant rounded-lg p-2.5 flex items-center gap-3">
                    <img src="https://lh3.googleusercontent.com/aida/ALJJyrBaVurEUrccfKO2FGyyzG-kOqotxvs9SooCngNMa2cSHZ3jy6CS-DGPl4ABarDktY1fgQ35ObDcsdJNiCWIG_JHuEOR-UytrhO5xcmcIyhaYnlIcvjfqQEO-LvbAKrpNpGEzWeuJZiZsA7XbDfSsKlgDcRnj_VCyqs68fgQ1H3C493wv7_V1RnNu6Xn8NBY_hQ8KKSRFKji7MVmQMWPpV48NhJk7U7kDW6lUAsBbjB4-e-cW-tA0qMPkBN4GZI" alt="Indian Navy Officer Peak Cap" class="w-14 h-14 rounded object-cover shrink-0">
                    <div class="min-w-0 flex-1">
                      <p class="text-xs font-semibold text-navy truncate">Indian Navy Peak Cap</p>
                      <p class="text-xs font-bold text-navy tabular-nums">₹1,399</p>
                      <p class="text-[10px] font-semibold text-rating-green">In Stock</p>
                    </div>
                  </div>
                  <div class="border border-outline-variant rounded-lg p-2.5 flex items-center gap-3">
                    <img src="https://lh3.googleusercontent.com/aida/ALJJyrATUDeqvMI0ouHUiMUFLKGYDEmFmtSuNL1BObWz-2hL96llo4suHr_-i1weR7BezXu73nqilU6gfFmmxpIHNH8OWpliCjwsofcs2snAtp-TiVRnqUjMlEs_VBRS_Weu99Iq2uQsJvzhXVawAantwBSRRCN6AqSX_aaFRuFexV3IpOCpYYGIbE-DLYH2MagWapmnJwg9noA-OyiP4IQfkhBihxSLdNzxHpW6qxkZdq7HJVgp9Czzj2xQkKRO" alt="White Parade Oxford Shoes" class="w-14 h-14 rounded object-cover shrink-0">
                    <div class="min-w-0 flex-1">
                      <p class="text-xs font-semibold text-navy truncate">White Parade Shoes</p>
                      <p class="text-xs font-bold text-navy tabular-nums">₹2,199</p>
                      <p class="text-[10px] font-semibold text-rating-green">In Stock</p>
                    </div>
                  </div>
                </div>
                <div id="overview-wishlist-empty" class="hidden py-6 text-center text-xs text-on-surface-variant">
                  Your wishlist is empty. Save items you want to revisit later.
                </div>
              </section>
            </div>

            <!-- 14. How Can We Help You? -->
            <section class="bg-surface-card border border-outline-variant rounded-xl p-6 shadow-sm flex flex-wrap items-center justify-between gap-4">
              <div>
                <h2 class="font-headline text-base font-bold text-navy">How Can We Help You?</h2>
                <p class="text-xs text-on-surface-variant">Need help with an order, GST invoice, or return? Reach our team directly.</p>
              </div>
              <div class="flex flex-wrap items-center gap-2.5">
                <button type="button" data-jump="support" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-title text-xs font-bold">Raise Support Ticket</button>
                <a href="https://wa.me/919999999999" target="_blank" rel="noopener noreferrer" class="min-h-[44px] px-4 rounded-lg bg-whatsapp text-on-whatsapp font-title text-xs font-bold inline-flex items-center gap-1.5">
                  <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chat</span>
                  <span>WhatsApp</span>
                </a>
                <a href="mailto:support@rrenterprises.in" class="min-h-[44px] px-4 rounded-lg border border-navy text-navy font-title text-xs font-semibold inline-flex items-center">Email</a>
                <a href="faq.php" class="min-h-[44px] px-3 text-xs font-bold text-navy underline inline-flex items-center">FAQ</a>
              </div>
            </section>
          </div>

          <!-- TAB: MY PROFILE & EDIT PROFILE (with Email OTP for email change) -->
          <div id="tab-profile" class="acc-tab-panel hidden bg-surface-card border border-outline-variant rounded-xl p-6 shadow-sm flex flex-col gap-5">
            <div class="border-b border-outline-variant pb-3">
              <h2 class="font-headline text-lg font-bold text-navy">My Profile</h2>
              <p class="text-xs text-on-surface-variant">Update your personal details. Changing your email requires 6-digit email OTP verification.</p>
            </div>

            <div id="profile-success-msg" class="hidden rounded-lg bg-success/10 border border-success/40 px-4 py-2.5 text-xs font-semibold text-rating-green">
              Profile updated successfully.
            </div>
            <div id="profile-error-msg" class="hidden rounded-lg bg-error/10 border border-error/40 px-4 py-2.5 text-xs font-semibold text-error">
              Unable to save profile changes. Please check your entries and try again.
            </div>

            <form id="profile-form" class="grid grid-cols-2 gap-4" novalidate>
              <div class="flex flex-col gap-1">
                <label for="prof-name" class="text-xs font-semibold text-navy">Full Name</label>
                <input id="prof-name" type="text" required value="Rajesh Nair" class="min-h-[48px] rounded-lg border border-outline-variant px-3.5 text-sm text-navy focus:border-gold focus:ring-gold">
              </div>
              <div class="flex flex-col gap-1">
                <label for="prof-mobile" class="text-xs font-semibold text-navy">Mobile Number</label>
                <input id="prof-mobile" type="tel" maxlength="10" inputmode="numeric" required value="9876543210" class="min-h-[48px] rounded-lg border border-outline-variant px-3.5 text-sm text-navy focus:border-gold focus:ring-gold">
              </div>
              <div class="col-span-2 flex flex-col gap-1">
                <label for="prof-email" class="text-xs font-semibold text-navy">Email Address</label>
                <div class="flex gap-2">
                  <input id="prof-email" type="email" required value="rajesh.nair@example.in" class="flex-1 min-h-[48px] rounded-lg border border-outline-variant px-3.5 text-sm text-navy focus:border-gold focus:ring-gold">
                  <button type="button" id="btn-verify-new-email" class="min-h-[48px] px-4 rounded-lg border border-navy text-navy text-xs font-bold hover:bg-surface shrink-0">Verify New Email via OTP</button>
                </div>
              </div>

              <!-- Email Change OTP Box -->
              <div id="prof-email-otp-box" class="hidden col-span-2 rounded-xl bg-surface border border-outline-variant p-4 flex flex-col gap-3">
                <div class="flex items-center justify-between text-xs">
                  <span class="font-bold text-navy">Enter 6-Digit Email OTP</span>
                  <span class="font-semibold text-on-surface-variant tabular-nums">Attempts remaining: 2 of 3</span>
                </div>
                <div class="grid grid-cols-6 gap-2 max-w-sm">
                  <input type="text" maxlength="1" inputmode="numeric" aria-label="Email OTP 1" class="h-11 text-center rounded-lg border border-outline-variant font-bold text-navy">
                  <input type="text" maxlength="1" inputmode="numeric" aria-label="Email OTP 2" class="h-11 text-center rounded-lg border border-outline-variant font-bold text-navy">
                  <input type="text" maxlength="1" inputmode="numeric" aria-label="Email OTP 3" class="h-11 text-center rounded-lg border border-outline-variant font-bold text-navy">
                  <input type="text" maxlength="1" inputmode="numeric" aria-label="Email OTP 4" class="h-11 text-center rounded-lg border border-outline-variant font-bold text-navy">
                  <input type="text" maxlength="1" inputmode="numeric" aria-label="Email OTP 5" class="h-11 text-center rounded-lg border border-outline-variant font-bold text-navy">
                  <input type="text" maxlength="1" inputmode="numeric" aria-label="Email OTP 6" class="h-11 text-center rounded-lg border border-outline-variant font-bold text-navy">
                </div>
              </div>

              <div class="col-span-2 flex items-center gap-3 pt-2">
                <button type="submit" class="min-h-[48px] px-6 rounded-lg bg-gold text-on-gold font-title text-sm font-bold">Save Changes</button>
                <button type="button" data-jump="overview" class="min-h-[48px] px-5 rounded-lg border border-navy text-navy font-title text-sm font-semibold">Cancel</button>
              </div>
            </form>
          </div>

          <!-- TAB: MY ORDERS -->
          <div id="tab-orders" class="acc-tab-panel hidden bg-surface-card border border-outline-variant rounded-xl p-6 shadow-sm flex flex-col gap-4">
            <div class="flex items-center justify-between border-b border-outline-variant pb-3">
              <h2 class="font-headline text-lg font-bold text-navy">My Orders</h2>
              <span class="text-xs text-on-surface-variant">Showing all customer orders</span>
            </div>
            <div class="flex flex-col gap-3">
              <article class="border border-outline-variant rounded-xl p-4 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                  <img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Merchant Navy Captain Epaulettes" class="w-16 h-16 rounded-lg object-cover border border-outline-variant">
                  <div>
                    <div class="flex flex-wrap items-center gap-2">
                      <span class="font-mono text-xs font-bold text-navy">RR-2026-004812</span>
                      <span class="px-2.5 py-0.5 rounded-full bg-gold-soft text-navy text-[11px] font-bold">Shipped</span>
                    </div>
                    <p class="font-title text-sm font-semibold text-navy mt-0.5">Merchant Navy Captain Epaulettes + 1 more</p>
                    <p class="text-xs text-on-surface-variant tabular-nums">04 Dec 2026 · 2 items · ₹1,928 · Paid</p>
                  </div>
                </div>
                <div class="flex items-center gap-2">
                  <a href="track_order.php" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-title text-xs font-bold inline-flex items-center">Track Order</a>
                </div>
              </article>

              <article class="border border-outline-variant rounded-xl p-4 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                  <img src="https://lh3.googleusercontent.com/aida/ALJJyrAaMy28-7IVNhfgn5jgXrUpeNYX2zog7PNvKt6Rl_QY-m5M3Of1afEVOGAto6QqG6f7aX4wy2xua8o346ICLf-W94xNsfnij2FOiYYVVFvlHjC65ak6JqAzXN7h6h9hqckN9lVXotE3ZMz4qFhxnn4huP04fMzOGw2p4ctCtMV-dotR7cD8sggHRHl8-oWZ68ckqXuqxNZ_JqJF_rlJihL6Wun4OfcgCsU-rF_PuLz9c5k89bN_Bz56ap32YD0JJQ" alt="Merchant Navy Officer Peak Cap" class="w-16 h-16 rounded-lg object-cover border border-outline-variant">
                  <div>
                    <div class="flex flex-wrap items-center gap-2">
                      <span class="font-mono text-xs font-bold text-navy">RR-2026-004190</span>
                      <span class="px-2.5 py-0.5 rounded-full bg-success/15 text-rating-green text-[11px] font-bold">Delivered</span>
                    </div>
                    <p class="font-title text-sm font-semibold text-navy mt-0.5">Merchant Navy Officer Peak Cap (White)</p>
                    <p class="text-xs text-on-surface-variant tabular-nums">18 Nov 2026 · 1 item · ₹1,450 · Paid</p>
                  </div>
                </div>
                <div class="flex items-center gap-2">
                  <button type="button" class="buy-again-btn min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-title text-xs font-bold">Buy Again</button>
                </div>
              </article>

              <article class="border border-outline-variant rounded-xl p-4 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                  <img src="https://lh3.googleusercontent.com/aida/ALJJyrDFfyyPPSQpuzouwLg23ZdTO37Hyz4VPYu9ei0CbBtHtB09LAw_JxIQD0bnHZcmLPCFoTesU-N-Bf_yKaYvF6uWM39A7MFfzH2h-nsUCB0QQl9WxwdFxEMlolXaWV8UxGJVQK3jAZtezpCvCXPZqvqegNbuRQ71PZPgZRvPuBzQHX2wW1jnajSZShsXlNvcu3MGMexQ6y2GVatmhZPNQJsw-xAl1db15MF-lXhEKICUKl9XgHs" alt="Naval Anchor Collar Badges" class="w-16 h-16 rounded-lg object-cover border border-outline-variant">
                  <div>
                    <div class="flex flex-wrap items-center gap-2">
                      <span class="font-mono text-xs font-bold text-navy">RR-2026-003210</span>
                      <span class="px-2.5 py-0.5 rounded-full bg-error/10 text-error text-[11px] font-bold">Cancelled</span>
                    </div>
                    <p class="font-title text-sm font-semibold text-navy mt-0.5">Naval Anchor Collar Badges (Pair)</p>
                    <p class="text-xs text-on-surface-variant tabular-nums">12 Oct 2026 · 1 item · ₹499 · Refunded</p>
                  </div>
                </div>
                <button type="button" class="buy-again-btn min-h-[44px] px-4 rounded-lg border border-navy text-navy font-title text-xs font-semibold">Buy Again</button>
              </article>
            </div>
          </div>

          <!-- TAB: WISHLIST -->
          <div id="tab-wishlist" class="acc-tab-panel hidden bg-surface-card border border-outline-variant rounded-xl p-6 shadow-sm flex flex-col gap-4">
            <div class="flex items-center justify-between border-b border-outline-variant pb-3">
              <h2 class="font-headline text-lg font-bold text-navy">Saved Wishlist</h2>
              <span class="text-xs text-on-surface-variant">4 items</span>
            </div>
            <div class="grid grid-cols-4 gap-4">
              <article class="border border-outline-variant rounded-xl p-3 flex flex-col gap-2">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrBaVurEUrccfKO2FGyyzG-kOqotxvs9SooCngNMa2cSHZ3jy6CS-DGPl4ABarDktY1fgQ35ObDcsdJNiCWIG_JHuEOR-UytrhO5xcmcIyhaYnlIcvjfqQEO-LvbAKrpNpGEzWeuJZiZsA7XbDfSsKlgDcRnj_VCyqs68fgQ1H3C493wv7_V1RnNu6Xn8NBY_hQ8KKSRFKji7MVmQMWPpV48NhJk7U7kDW6lUAsBbjB4-e-cW-tA0qMPkBN4GZI" alt="Indian Navy Peak Cap" class="w-full h-36 object-cover rounded-lg">
                <h3 class="font-title text-xs font-semibold text-navy line-clamp-2">Indian Navy Officer Peak Cap</h3>
                <p class="text-sm font-bold text-navy tabular-nums">₹1,399</p>
                <span class="text-[11px] font-semibold text-rating-green">In Stock</span>
                <div class="flex flex-col gap-1.5 mt-auto pt-1">
                  <button type="button" class="min-h-[44px] rounded-lg bg-gold text-on-gold text-xs font-bold">Add to Cart</button>
                  <div class="flex gap-1.5">
                    <a href="product.php" class="flex-1 min-h-[36px] rounded-lg border border-navy text-navy text-[11px] font-semibold flex items-center justify-center">View</a>
                    <button type="button" class="min-h-[36px] px-2.5 rounded-lg border border-outline-variant text-error text-[11px] font-semibold">Remove</button>
                  </div>
                </div>
              </article>
              <article class="border border-outline-variant rounded-xl p-3 flex flex-col gap-2">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrATUDeqvMI0ouHUiMUFLKGYDEmFmtSuNL1BObWz-2hL96llo4suHr_-i1weR7BezXu73nqilU6gfFmmxpIHNH8OWpliCjwsofcs2snAtp-TiVRnqUjMlEs_VBRS_Weu99Iq2uQsJvzhXVawAantwBSRRCN6AqSX_aaFRuFexV3IpOCpYYGIbE-DLYH2MagWapmnJwg9noA-OyiP4IQfkhBihxSLdNzxHpW6qxkZdq7HJVgp9Czzj2xQkKRO" alt="White Parade Shoes" class="w-full h-36 object-cover rounded-lg">
                <h3 class="font-title text-xs font-semibold text-navy line-clamp-2">White Parade Oxford Shoes</h3>
                <p class="text-sm font-bold text-navy tabular-nums">₹2,199</p>
                <span class="text-[11px] font-semibold text-rating-green">In Stock</span>
                <div class="flex flex-col gap-1.5 mt-auto pt-1">
                  <button type="button" class="min-h-[44px] rounded-lg bg-gold text-on-gold text-xs font-bold">Add to Cart</button>
                  <div class="flex gap-1.5">
                    <a href="product.php" class="flex-1 min-h-[36px] rounded-lg border border-navy text-navy text-[11px] font-semibold flex items-center justify-center">View</a>
                    <button type="button" class="min-h-[36px] px-2.5 rounded-lg border border-outline-variant text-error text-[11px] font-semibold">Remove</button>
                  </div>
                </div>
              </article>
              <article class="border border-outline-variant rounded-xl p-3 flex flex-col gap-2">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrBSAjCvf1jRuMTGOMzKmU3xVjl29uFcLYMbb2VhzPipBf5A5vVsb-TbMHwP4Vk2Yx20KR2oEa6zDwUzSU6UFRAcKXe5VEPKsSCXs_Nu92zxi-Z7JJ5DS_DGu3pKOftuHtAg1Tb056xZTdVa35JEBc9GMPJ7ors1-NP5F1r_irezhcGVoT8tE1NeS-jQ55t9ZA6bYJ8hLPzRmSZbfMkLTfXZWTdkDXySN4rWkBIySzGKrjuf5jy2MBPeat_3dFEXZ24" alt="Woollen Beret" class="w-full h-36 object-cover rounded-lg">
                <h3 class="font-title text-xs font-semibold text-navy line-clamp-2">Olive Green Woollen Beret</h3>
                <p class="text-sm font-bold text-navy tabular-nums">₹549</p>
                <span class="text-[11px] font-semibold text-rating-green">In Stock</span>
                <div class="flex flex-col gap-1.5 mt-auto pt-1">
                  <button type="button" class="min-h-[44px] rounded-lg bg-gold text-on-gold text-xs font-bold">Add to Cart</button>
                  <div class="flex gap-1.5">
                    <a href="product.php" class="flex-1 min-h-[36px] rounded-lg border border-navy text-navy text-[11px] font-semibold flex items-center justify-center">View</a>
                    <button type="button" class="min-h-[36px] px-2.5 rounded-lg border border-outline-variant text-error text-[11px] font-semibold">Remove</button>
                  </div>
                </div>
              </article>
              <article class="border border-outline-variant rounded-xl p-3 flex flex-col gap-2">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrAz-O-UCmhiihkUrRzmLYB7gtYFpVb_SN2DUnE-tr6-rlJMoDtvKBdpfxNwL-DJ2cAWfumPRJ7UCrAR8kOVMvf8WXltORUclKWALeyElRoosQpE8Ocs1JR5uj0cRyNjat_z22FAzDU0C7Iiz2tudueXs-xdDvCZJFhcqsjWnSRvUPLMb43Bglt48jNTsj28F_-LcukkBZVLRs1G80_Svn6VGVu92Fyv-5lODpWu0l3-0JhBsdrSUHG4nHk" alt="Black DMS Parade Shoes" class="w-full h-36 object-cover rounded-lg">
                <h3 class="font-title text-xs font-semibold text-navy line-clamp-2">Black Leather Parade Shoes</h3>
                <p class="text-sm font-bold text-navy tabular-nums">₹2,499</p>
                <span class="text-[11px] font-semibold text-error">Out of Stock</span>
                <div class="flex flex-col gap-1.5 mt-auto pt-1">
                  <button type="button" disabled class="min-h-[44px] rounded-lg bg-surface text-on-surface-variant text-xs font-bold cursor-not-allowed">Unavailable</button>
                  <div class="flex gap-1.5">
                    <a href="product.php" class="flex-1 min-h-[36px] rounded-lg border border-navy text-navy text-[11px] font-semibold flex items-center justify-center">View</a>
                    <button type="button" class="min-h-[36px] px-2.5 rounded-lg border border-outline-variant text-error text-[11px] font-semibold">Remove</button>
                  </div>
                </div>
              </article>
            </div>
          </div>

          <!-- TAB: SAVED ADDRESSES -->
          <div id="tab-addresses" class="acc-tab-panel hidden bg-surface-card border border-outline-variant rounded-xl p-6 shadow-sm flex flex-col gap-4">
            <div class="flex items-center justify-between border-b border-outline-variant pb-3">
              <h2 class="font-headline text-lg font-bold text-navy">Saved Addresses</h2>
              <button type="button" id="open-address-modal" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-title text-xs font-bold inline-flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">add</span>
                <span>Add New Address</span>
              </button>
            </div>
            <div class="grid grid-cols-2 gap-4">
              <article class="rounded-xl border-2 border-gold bg-gold-soft/15 p-4 flex flex-col gap-2">
                <div class="flex items-center justify-between">
                  <span class="font-title text-sm font-bold text-navy">Rajesh Nair</span>
                  <div class="flex items-center gap-1.5">
                    <span class="px-2 py-0.5 rounded bg-surface border border-outline-variant text-[10px] font-semibold text-navy">Home</span>
                    <span class="px-2 py-0.5 rounded bg-navy text-gold text-[10px] font-bold">Default</span>
                  </div>
                </div>
                <p class="text-xs text-on-surface-variant leading-relaxed">Flat 402, Sea Breeze Residency, Colaba Causeway, Near Gateway of India, Mumbai, Maharashtra - 400005, India</p>
                <p class="text-xs font-medium text-navy tabular-nums">Mobile: +91 ••••••3210</p>
                <div class="flex items-center gap-3 pt-2 border-t border-outline-variant text-xs font-semibold">
                  <button type="button" class="open-edit-addr text-navy underline">Edit</button>
                  <button type="button" class="delete-addr-btn text-error underline">Delete</button>
                </div>
              </article>

              <article class="rounded-xl border border-outline-variant p-4 flex flex-col gap-2">
                <div class="flex items-center justify-between">
                  <span class="font-title text-sm font-bold text-navy">Rajesh Nair</span>
                  <span class="px-2 py-0.5 rounded bg-surface border border-outline-variant text-[10px] font-semibold text-navy">Office</span>
                </div>
                <p class="text-xs text-on-surface-variant leading-relaxed">Fleet House, Ballard Estate, Fort, Mumbai, Maharashtra - 400001, India</p>
                <p class="text-xs font-medium text-navy tabular-nums">Mobile: +91 ••••••3210</p>
                <div class="flex items-center gap-3 pt-2 border-t border-outline-variant text-xs font-semibold">
                  <button type="button" class="text-gold-dark underline">Set as Default</button>
                  <button type="button" class="open-edit-addr text-navy underline">Edit</button>
                  <button type="button" class="delete-addr-btn text-error underline">Delete</button>
                </div>
              </article>
            </div>
          </div>

          <!-- TAB: INVOICES -->
          <div id="tab-invoices" class="acc-tab-panel hidden bg-surface-card border border-outline-variant rounded-xl p-6 shadow-sm flex flex-col gap-4">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-outline-variant pb-3">
              <h2 class="font-headline text-lg font-bold text-navy">GST Tax Invoices</h2>
              <input type="search" placeholder="Search by Order ID..." aria-label="Search invoices by Order ID" class="min-h-[44px] w-64 rounded-lg border border-outline-variant px-3 text-xs text-navy">
            </div>
            <div class="flex flex-col gap-3">
              <div class="border border-outline-variant rounded-xl p-4 flex items-center justify-between gap-4">
                <div>
                  <p class="font-mono text-xs font-bold text-navy">INV-RR-2026-004812</p>
                  <p class="text-xs text-on-surface-variant">Order: RR-2026-004812 · 04 Dec 2026 · <strong class="text-navy tabular-nums">₹1,928</strong></p>
                </div>
                <div class="flex items-center gap-2">
                  <button type="button" class="min-h-[44px] px-4 rounded-lg bg-gold text-on-gold text-xs font-bold inline-flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">download</span>
                    <span>Download GST Tax Invoice (PDF)</span>
                  </button>
                  <button type="button" data-jump="orders" class="min-h-[44px] px-3.5 rounded-lg border border-navy text-navy text-xs font-semibold">View Order</button>
                </div>
              </div>
            </div>
          </div>

          <!-- TAB: RETURNS AND REFUNDS -->
          <div id="tab-returns" class="acc-tab-panel hidden bg-surface-card border border-outline-variant rounded-xl p-6 shadow-sm flex flex-col gap-4">
            <div class="border-b border-outline-variant pb-3">
              <h2 class="font-headline text-lg font-bold text-navy">Returns and Refunds</h2>
            </div>
            <div class="border border-outline-variant rounded-xl p-4 flex items-center justify-between gap-4">
              <div>
                <div class="flex items-center gap-2">
                  <span class="font-mono text-xs font-bold text-navy">RET-2026-00118</span>
                  <span class="px-2.5 py-0.5 rounded-full bg-amber-soft text-amber text-[11px] font-bold">Pickup Scheduled</span>
                </div>
                <p class="text-xs font-semibold text-navy mt-1">Brass Anchor Parade Belt (Order RR-2026-003755)</p>
                <p class="text-xs text-on-surface-variant">Reason: Size / Fit Issue · Requested 06 Nov 2026 · Refund: <strong class="text-navy tabular-nums">₹899</strong></p>
              </div>
              <button type="button" class="min-h-[44px] px-4 rounded-lg border border-navy text-navy text-xs font-bold">View Details</button>
            </div>
          </div>

          <!-- TAB: NOTIFICATIONS -->
          <div id="tab-notifications" class="acc-tab-panel hidden bg-surface-card border border-outline-variant rounded-xl p-6 shadow-sm flex flex-col gap-4">
            <div class="flex items-center justify-between border-b border-outline-variant pb-3">
              <h2 class="font-headline text-lg font-bold text-navy">Notifications Centre</h2>
              <button type="button" id="mark-all-read-btn" class="text-xs font-bold text-navy underline">Mark All as Read</button>
            </div>
            <div class="flex flex-col gap-2.5">
              <div class="notif-item rounded-xl border border-gold bg-gold-soft/20 p-3.5 flex items-start justify-between gap-3">
                <div class="flex items-start gap-2.5">
                  <span class="w-2.5 h-2.5 rounded-full bg-gold mt-1.5 shrink-0"></span>
                  <div>
                    <p class="text-xs font-bold text-navy">Order RR-2026-004812 Dispatched</p>
                    <p class="text-xs text-on-surface-variant">Your shipment is on its way. Track live delivery status.</p>
                    <p class="text-[11px] text-on-surface-variant mt-1">2 hours ago · <a href="track_order.php" class="text-navy font-semibold underline">Track Order</a></p>
                  </div>
                </div>
                <button type="button" class="mark-read-btn text-[11px] font-bold text-navy underline shrink-0">Mark as Read</button>
              </div>
              <div class="notif-item rounded-xl border border-outline-variant p-3.5 flex items-start justify-between gap-3">
                <div class="flex items-start gap-2.5">
                  <span class="w-2.5 h-2.5 rounded-full bg-outline-variant mt-1.5 shrink-0"></span>
                  <div>
                    <p class="text-xs font-semibold text-navy">Security Alert: New Sign-In Verified</p>
                    <p class="text-xs text-on-surface-variant">Signed in via Email OTP on Chrome (Mumbai).</p>
                    <p class="text-[11px] text-on-surface-variant mt-1">Yesterday</p>
                  </div>
                </div>
              </div>
            </div>
            <div class="border-t border-outline-variant pt-4 flex items-center justify-between">
              <div>
                <p class="text-xs font-bold text-navy">Promotional Offers &amp; Restock Alerts</p>
                <p class="text-[11px] text-on-surface-variant">Separate from transactional order &amp; security notifications.</p>
              </div>
              <label class="inline-flex items-center gap-2 text-xs font-semibold text-navy cursor-pointer">
                <input type="checkbox" class="rounded border-outline-variant text-gold focus:ring-gold">
                <span>Receive offers</span>
              </label>
            </div>
          </div>

          <!-- TAB: CUSTOMER SUPPORT -->
          <div id="tab-support" class="acc-tab-panel hidden bg-surface-card border border-outline-variant rounded-xl p-6 shadow-sm flex flex-col gap-5">
            <div class="border-b border-outline-variant pb-3">
              <h2 class="font-headline text-lg font-bold text-navy">Customer Support</h2>
            </div>
            <form class="grid grid-cols-2 gap-3.5">
              <input type="text" placeholder="Subject *" aria-label="Ticket Subject" class="min-h-[48px] rounded-lg border border-outline-variant px-3.5 text-sm text-navy">
              <select aria-label="Related Order ID" class="min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
                <option>Related Order: RR-2026-004812</option>
                <option>Related Order: RR-2026-004190</option>
                <option>General Enquiry</option>
              </select>
              <select aria-label="Category" class="col-span-2 min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
                <option>Delivery &amp; Tracking</option>
                <option>GST Invoice</option>
                <option>Returns &amp; Refunds</option>
                <option>Product Query</option>
              </select>
              <textarea rows="3" placeholder="Describe your issue..." aria-label="Issue description" class="col-span-2 rounded-lg border border-outline-variant p-3 text-sm text-navy"></textarea>
              <div class="col-span-2 flex items-center justify-between">
                <label class="text-xs font-semibold text-navy underline cursor-pointer">
                  <input type="file" class="hidden"> Attach File (Optional)
                </label>
                <button type="button" class="min-h-[48px] px-6 rounded-lg bg-gold text-on-gold font-title text-xs font-bold">Submit Support Ticket</button>
              </div>
            </form>
            <div class="border-t border-outline-variant pt-4 flex flex-col gap-2">
              <h3 class="font-title text-sm font-bold text-navy">My Support Tickets</h3>
              <div class="border border-outline-variant rounded-lg p-3 flex items-center justify-between text-xs">
                <div>
                  <p class="font-bold text-navy">TKT-2026-092 · GSTIN Addition on Invoice</p>
                  <p class="text-on-surface-variant">Order RR-2026-004190 · Updated 20 Nov 2026</p>
                </div>
                <span class="px-2.5 py-0.5 rounded-full bg-success/15 text-success font-bold">Resolved</span>
              </div>
            </div>
          </div>

          <!-- TAB: ACCOUNT SECURITY -->
          <div id="tab-security" class="acc-tab-panel hidden bg-surface-card border border-outline-variant rounded-xl p-6 shadow-sm flex flex-col gap-5">
            <div class="border-b border-outline-variant pb-3">
              <h2 class="font-headline text-lg font-bold text-navy">Account Security</h2>
              <p class="text-xs text-on-surface-variant">Note: 3 consecutive wrong OTP attempts temporarily lock sign-in for 15 minutes.</p>
            </div>

            <div class="grid grid-cols-2 gap-4">
              <div class="border border-outline-variant rounded-xl p-4 flex flex-col gap-2">
                <p class="text-xs font-bold text-navy">Verified Email</p>
                <p class="text-xs text-on-surface-variant">rajesh.nair@example.in</p>
                <button type="button" data-jump="profile" class="self-start text-xs font-bold text-navy underline mt-1">Change Email</button>
              </div>
              <div class="border border-outline-variant rounded-xl p-4 flex flex-col gap-2">
                <p class="text-xs font-bold text-navy">Active Sessions</p>
                <p class="text-xs text-on-surface-variant">Chrome on Windows · Mumbai (Current)</p>
                <button type="button" class="self-start text-xs font-bold text-error underline mt-1">Sign Out of Other Devices</button>
              </div>
            </div>

            <div class="border border-outline-variant rounded-xl p-4 flex flex-col gap-3">
              <h3 class="font-title text-sm font-bold text-navy">Set or Change Password</h3>
              <div class="grid grid-cols-3 gap-3">
                <input type="password" placeholder="Current Password" aria-label="Current Password" class="min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm">
                <input type="password" placeholder="New Password" aria-label="New Password" class="min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm">
                <input type="password" placeholder="Confirm Password" aria-label="Confirm Password" class="min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm">
              </div>
              <p class="text-[11px] text-on-surface-variant">Requirements: At least 8 characters, uppercase, lowercase, number, and special character.</p>
              <button type="button" class="self-start min-h-[44px] px-5 rounded-lg bg-gold text-on-gold font-title text-xs font-bold">Update Password</button>
            </div>

            <div class="border-t border-outline-variant pt-4 flex items-center justify-between gap-4">
              <div>
                <p class="text-xs font-bold text-navy">Request Account Deletion</p>
                <p class="text-[11px] text-on-surface-variant">Legally required GST invoice and order records are retained per tax law. Verified via email OTP.</p>
              </div>
              <button type="button" class="min-h-[44px] px-4 rounded-lg border border-error text-error text-xs font-bold shrink-0">Request Account Deletion</button>
            </div>
          </div>

        </div>
      </div>
    </main>

    <!-- Full Desktop Navy Footer -->
    <?php include __DIR__ . '/includes/storefront/footer-desktop-1.php'; ?>

  </div>

  <!-- Address Modal -->
  <div id="address-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-navy/60" role="dialog" aria-modal="true" aria-label="Add or Edit Address">
    <div class="bg-surface-card rounded-2xl max-w-lg w-full p-6 flex flex-col gap-4 shadow-xl">
      <div class="flex items-center justify-between border-b border-outline-variant pb-2">
        <h2 class="font-headline text-lg font-bold text-navy">Add / Edit Address</h2>
        <button id="close-address-modal" type="button" aria-label="Close" class="w-10 h-10 rounded-full hover:bg-surface flex items-center justify-center text-navy"><span class="material-symbols-outlined text-[20px]">close</span></button>
      </div>
      <form class="grid grid-cols-2 gap-3">
        <input type="text" placeholder="Full Name *" aria-label="Full Name" class="min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
        <input type="tel" maxlength="10" inputmode="numeric" placeholder="Mobile Number *" aria-label="Mobile Number" class="min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
        <input type="text" maxlength="6" inputmode="numeric" placeholder="PIN Code (auto city/state) *" aria-label="PIN Code" class="min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
        <select aria-label="Address Type" class="min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
          <option>Home</option>
          <option>Office</option>
          <option>Other</option>
        </select>
        <input type="text" placeholder="House / Flat No. *" aria-label="House or Flat" class="col-span-2 min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
        <input type="text" placeholder="Street / Area *" aria-label="Street and Area" class="col-span-2 min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
        <input type="text" placeholder="Landmark (Optional)" aria-label="Landmark" class="col-span-2 min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
        <input type="text" value="Mumbai" placeholder="City" aria-label="City" class="min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
        <input type="text" value="Maharashtra" placeholder="State" aria-label="State" class="min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
        <button type="button" id="save-address-btn" class="col-span-2 min-h-[48px] rounded-lg bg-gold text-on-gold font-title text-sm font-bold">Save Address</button>
      </form>
    </div>
  </div>

  <!-- Logout Confirmation Dialog -->
  <div id="logout-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-navy/60" role="dialog" aria-modal="true" aria-label="Sign Out Confirmation">
    <div class="bg-surface-card rounded-2xl max-w-sm w-full p-6 flex flex-col gap-4 shadow-xl text-center">
      <h2 class="font-headline text-lg font-bold text-navy">Are you sure you want to sign out?</h2>
      <p class="text-xs text-on-surface-variant">You can sign back in anytime with your verified email.</p>
      <div class="flex gap-3">
        <button id="cancel-logout-btn" type="button" class="flex-1 min-h-[44px] rounded-lg border border-navy text-navy font-title text-xs font-bold">Cancel</button>
        <a href="login.php" class="flex-1 min-h-[44px] rounded-lg bg-error text-on-error font-title text-xs font-bold flex items-center justify-center">Logout</a>
      </div>
    </div>
  </div>

  <script>
    (function () {
      function showTab(tabId) {
        document.querySelectorAll('.acc-tab-panel').forEach(function (p) { p.classList.add('hidden'); });
        var target = document.getElementById('tab-' + tabId);
        if (target) target.classList.remove('hidden');

        document.querySelectorAll('.acc-nav-btn').forEach(function (b) {
          var active = b.dataset.tab === tabId;
          b.classList.toggle('bg-navy', active);
          b.classList.toggle('text-on-navy', active);
          b.classList.toggle('font-semibold', active);
          b.classList.toggle('text-navy', !active);
          b.classList.toggle('font-medium', !active);
        });
      }

      document.querySelectorAll('.acc-nav-btn').forEach(function (btn) {
        btn.addEventListener('click', function () { showTab(this.dataset.tab); });
      });
      document.querySelectorAll('[data-jump]').forEach(function (btn) {
        btn.addEventListener('click', function () { showTab(this.dataset.jump); });
      });

      // State preview switcher
      var sysBanner = document.getElementById('acc-system-banner');
      var sysTitle = document.getElementById('acc-system-title');
      var sysDesc = document.getElementById('acc-system-desc');
      var sysCta = document.getElementById('acc-system-cta');
      var workspace = document.getElementById('acc-workspace');

      document.querySelectorAll('.a-state-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
          var s = this.dataset.astate;
          document.querySelectorAll('.a-state-btn').forEach(function (b) {
            var act = b.dataset.astate === s;
            b.classList.toggle('bg-navy', act);
            b.classList.toggle('text-on-navy', act);
            b.classList.toggle('bg-surface-card', !act);
            b.classList.toggle('text-navy', !act);
          });

          sysBanner.classList.add('hidden');
          workspace.classList.remove('hidden');
          document.getElementById('recent-orders-list').classList.remove('hidden');
          document.getElementById('recent-orders-empty').classList.add('hidden');
          document.getElementById('overview-address-card').classList.remove('hidden');
          document.getElementById('overview-address-empty').classList.add('hidden');
          document.getElementById('overview-wishlist-grid').classList.remove('hidden');
          document.getElementById('overview-wishlist-empty').classList.add('hidden');
          document.querySelectorAll('.acc-count-val').forEach(function (el) { el.textContent = el.dataset.normal; });

          if (s === 'empty') {
            showTab('overview');
            document.getElementById('recent-orders-list').classList.add('hidden');
            document.getElementById('recent-orders-empty').classList.remove('hidden');
            document.getElementById('overview-address-card').classList.add('hidden');
            document.getElementById('overview-address-empty').classList.remove('hidden');
            document.getElementById('overview-wishlist-grid').classList.add('hidden');
            document.getElementById('overview-wishlist-empty').classList.remove('hidden');
            document.querySelectorAll('.acc-count-val').forEach(function (el) { el.textContent = '0'; });
          } else if (s === 'error') {
            sysBanner.classList.remove('hidden');
            sysTitle.textContent = 'Network error loading account data';
            sysDesc.textContent = 'Please check your internet connection and retry.';
            sysCta.textContent = 'Retry';
          } else if (s === 'expired') {
            sysBanner.classList.remove('hidden');
            workspace.classList.add('hidden');
            sysTitle.textContent = 'Your session has expired';
            sysDesc.textContent = 'Please sign in again to view your orders and account details.';
            sysCta.textContent = 'Sign In';
          } else if (s === 'unauth') {
            sysBanner.classList.remove('hidden');
            workspace.classList.add('hidden');
            sysTitle.textContent = 'Sign in required';
            sysDesc.textContent = 'You must be signed in to access your customer account.';
            sysCta.textContent = 'Go to Login';
          }
        });
      });

      document.getElementById('btn-verify-new-email').addEventListener('click', function () {
        document.getElementById('prof-email-otp-box').classList.remove('hidden');
      });
      document.getElementById('profile-form').addEventListener('submit', function (e) {
        e.preventDefault();
        document.getElementById('profile-success-msg').classList.remove('hidden');
      });

      var addrModal = document.getElementById('address-modal');
      document.getElementById('open-address-modal').addEventListener('click', function () { addrModal.classList.remove('hidden'); });
      document.getElementById('close-address-modal').addEventListener('click', function () { addrModal.classList.add('hidden'); });
      document.getElementById('save-address-btn').addEventListener('click', function () { addrModal.classList.add('hidden'); });
      document.querySelectorAll('.open-edit-addr').forEach(function (b) { b.addEventListener('click', function () { addrModal.classList.remove('hidden'); }); });

      var logoutModal = document.getElementById('logout-modal');
      document.getElementById('open-logout-modal').addEventListener('click', function () { logoutModal.classList.remove('hidden'); });
      document.getElementById('cancel-logout-btn').addEventListener('click', function () { logoutModal.classList.add('hidden'); });
    })();
  </script>


</body></html>