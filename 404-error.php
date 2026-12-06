<?php require_once __DIR__ . '/includes/device.php'; ?>
<?php if (rr_is_mobile()) { ?>
<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Page Not Found — RR Enterprises</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            'navy': '#0B1F3A', 'on-navy': '#FFFFFF', 'gold': '#C9A227', 'on-gold': '#0B1F3A',
            'surface': '#F5F7FA', 'on-surface': '#0B1F3A', 'on-surface-variant': '#475569', 'surface-card': '#FFFFFF', 'outline-variant': '#E2E8F0',
            'whatsapp': '#15803D', 'on-whatsapp': '#FFFFFF',
          },
          fontFamily: { 'headline': ['"Poppins"', 'sans-serif'], 'body': ['"Inter"', 'sans-serif'], 'label': ['"Inter"', 'sans-serif'] },
        },
      },
    };
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Poppins:wght@500;600;700&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>html, body { font-family: 'Inter', sans-serif; } .material-symbols-outlined { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; }</style>
<?php include __DIR__ . '/includes/screen-switch.php'; ?>
</head>
<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-24 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">
    <?php include __DIR__ . '/includes/storefront/header-mobile-1.php'; ?>


    <main class="flex-1 px-4 py-6 flex flex-col gap-5">
      <div class="bg-surface-card border border-outline-variant rounded-2xl p-6 shadow-sm flex flex-col items-center text-center gap-3">
        <svg viewBox="0 0 200 140" class="w-40 h-28" role="img" aria-label="Uniform cap illustration">
          <rect x="10" y="10" width="180" height="120" rx="14" fill="#F5F7FA" stroke="#E2E8F0" stroke-width="2"></rect>
          <path d="M45 75 C45 48, 155 48, 155 75 L145 92 L55 92 Z" fill="#0B1F3A"></path>
          <path d="M55 92 L145 92 L139 102 C118 108, 82 108, 61 102 Z" fill="#C9A227"></path>
          <circle cx="100" cy="70" r="11" fill="#C9A227"></circle>
        </svg>
        <span class="font-headline text-5xl font-bold text-navy tabular-nums">404</span>
        <h1 class="font-headline text-xl font-bold text-navy">This page seems to be missing.</h1>
        <p class="text-sm text-on-surface-variant">The page may have moved, been removed or the link may be incorrect.</p>
        <div class="w-full flex flex-col gap-2 pt-2">
          <a href="index.php" class="w-full min-h-[48px] rounded-lg bg-gold text-on-gold font-bold text-sm inline-flex items-center justify-center">Return to Homepage</a>
          <a href="shop.php" class="w-full min-h-[48px] rounded-lg border border-navy text-navy font-semibold text-sm inline-flex items-center justify-center">Browse Products</a>
        </div>
      </div>

      <form action="shop.php" method="GET" class="flex gap-2">
        <input name="q" type="search" placeholder="Search cap, badge, shoes..." class="flex-1 min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy bg-surface-card">
        <button type="submit" class="px-4 min-h-[48px] rounded-lg bg-navy text-on-navy font-semibold text-sm">Search</button>
      </form>

      <section class="flex flex-col gap-2.5">
        <h2 class="font-headline text-base font-bold text-navy">Popular Categories</h2>
        <div class="grid grid-cols-2 gap-2.5 text-xs font-semibold">
          <a href="shop.php" class="p-3 rounded-xl bg-surface-card border border-outline-variant text-navy">Shop All</a>
          <a href="category.php?slug=uniforms" class="p-3 rounded-xl bg-surface-card border border-outline-variant text-navy">Uniforms</a>
          <a href="category.php?slug=caps-berets" class="p-3 rounded-xl bg-surface-card border border-outline-variant text-navy">Caps &amp; Berets</a>
          <a href="category.php?slug=belts" class="p-3 rounded-xl bg-surface-card border border-outline-variant text-navy">Belts</a>
          <a href="category.php?slug=epaulettes" class="p-3 rounded-xl bg-surface-card border border-outline-variant text-navy">Epaulettes</a>
          <a href="category.php?slug=shoes" class="p-3 rounded-xl bg-surface-card border border-outline-variant text-navy">Footwear</a>
          <a href="shop.php?cat=accessories" class="p-3 rounded-xl bg-surface-card border border-outline-variant text-navy">Accessories</a>
          <a href="contact.php?type=bulk-order" class="p-3 rounded-xl bg-surface-card border border-outline-variant text-navy">Bulk Orders</a>
        </div>
      </section>
    </main>

    <footer class="bg-navy text-on-navy px-4 py-6 flex flex-col gap-3 border-t border-gold/30 text-xs">
      <div class="flex flex-wrap gap-4"><a href="about.php">About</a><a href="contact.php">Contact</a><a href="faq.php">FAQ</a><a href="privacy-policy.php">Privacy</a><a href="terms.php">Terms</a><a href="shipping-policy.php">Shipping</a><a href="return-policy.php">Returns</a></div>
      <span class="text-on-navy/70">© 2026 RR Enterprises. All rights reserved.</span>
    </footer>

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
    const nav = document.getElementById('mobile-bottom-nav');
    document.addEventListener('focusin', (e) => { if (e.target.matches('input, textarea, select')) nav?.classList.add('hidden'); });
    document.addEventListener('focusout', () => { setTimeout(() => { if (!document.activeElement?.matches('input, textarea, select')) nav?.classList.remove('hidden'); }, 100); });
  </script>


</body></html><?php } else { ?>
<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Page Not Found — RR Enterprises</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            'navy': '#0B1F3A', 'on-navy': '#FFFFFF', 'navy-light': '#163259', 'gold': '#C9A227', 'on-gold': '#0B1F3A', 'gold-soft': '#F8F1D9',
            'surface': '#F5F7FA', 'on-surface': '#0B1F3A', 'on-surface-variant': '#475569', 'surface-card': '#FFFFFF', 'outline-variant': '#E2E8F0',
            'whatsapp': '#15803D', 'on-whatsapp': '#FFFFFF',
          },
          fontFamily: { 'headline': ['"Poppins"', 'sans-serif'], 'body': ['"Inter"', 'sans-serif'], 'label': ['"Inter"', 'sans-serif'] },
        },
      },
    };
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Poppins:wght@500;600;700&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>html, body { font-family: 'Inter', sans-serif; } .material-symbols-outlined { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; }</style>
<?php include __DIR__ . '/includes/screen-switch.php'; ?>
</head>
<body class="bg-surface text-on-surface font-body min-h-[1024px] antialiased" data-stitch-vh="min-h-[1024px]===min-h-screen">
  <div class="min-h-[1024px] flex flex-col overflow-x-hidden" data-stitch-vh="min-h-[1024px]===min-h-screen">
    <div class="bg-navy text-on-navy py-2 px-6 border-b border-gold/30">
      <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-4 text-[12px] font-medium">
        <span>Free Delivery Above ₹999 Across India (Demo data)</span>
        <div class="flex items-center gap-4"><a href="orders.php" class="hover:text-gold">Track Order</a><a href="contact.php?type=bulk-order" class="text-gold font-semibold">Bulk Quotes</a></div>
      </div>
    </div>

    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm">
      <div class="max-w-7xl mx-auto px-6 py-3 flex items-center justify-between gap-6">
        <a href="index.php" class="flex items-center shrink-0"><img src="https://lh3.googleusercontent.com/aida/ALJJyrDdLPcag8QuyqWnftJVtWoBiVEMlV93khwNyHzAu1CFpErEAO_pYpbxfqgFLotY7dxqEl291l_dvOW-AuXIOEoUllTKuW0nNGjmCe3YlWyg94NzinbF14afJIEraE1BTex-aA1m8NZFtUYcxFRsOHnroeprXesL2PG6P3ylpT1laXzhbHj1T6KXeN5N6SdXaVhmPQTpDeOruls32JXz_qfp53-7uktAYkeu0vuFaBTwf6o9j1h-LijFIVSHBw" alt="RR Enterprises" class="h-12 w-auto object-contain rounded"></a>
        <div class="flex items-center gap-2 shrink-0">
          <a href="https://wa.me/919999999999" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp" class="w-11 h-11 rounded-full bg-whatsapp text-on-whatsapp inline-flex items-center justify-center"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">chat</span></a>
          <a href="wishlist.php" class="px-3 py-2 min-h-[44px] rounded-full text-navy hover:bg-surface inline-flex items-center gap-1.5 text-[13px] font-medium"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">favorite_border</span>Wishlist</a>
          <a href="account.php" class="px-3 py-2 min-h-[44px] rounded-full text-navy hover:bg-surface inline-flex items-center gap-1.5 text-[13px] font-medium"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">person</span>Account</a>
          <a href="cart.php" class="px-4 py-2 min-h-[44px] rounded-full bg-navy text-on-navy inline-flex items-center gap-1.5 text-[13px] font-semibold"><span class="material-symbols-outlined text-[20px] text-gold" aria-hidden="true">shopping_cart</span>Cart</a>
        </div>
      </div>
    </header>

    <main class="flex-1 max-w-5xl mx-auto w-full px-6 py-12 flex flex-col items-center gap-10">
      <div class="bg-surface-card border border-outline-variant rounded-2xl p-10 shadow-sm w-full grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
        <div class="md:col-span-7 flex flex-col gap-4">
          <span class="font-headline text-6xl font-bold text-navy tracking-tight tabular-nums">404</span>
          <h1 class="font-headline text-2xl lg:text-3xl font-bold text-navy">This page seems to be missing.</h1>
          <p class="text-[15px] text-on-surface-variant leading-relaxed">The page may have moved, been removed or the link may be incorrect.</p>
          <div class="flex flex-wrap gap-3 pt-2">
            <a href="index.php" class="px-6 py-3 min-h-[48px] rounded-lg bg-gold text-on-gold font-bold text-sm inline-flex items-center gap-2 hover:opacity-95">Return to Homepage</a>
            <a href="shop.php" class="px-6 py-3 min-h-[48px] rounded-lg border border-navy text-navy font-semibold text-sm inline-flex items-center gap-2 hover:bg-surface">Browse Products</a>
          </div>
          <!-- Search with suggestions -->
          <form action="shop.php" method="GET" class="pt-3 flex flex-col gap-2">
            <label for="err-search" class="text-xs font-semibold uppercase tracking-wider text-navy">Search our catalog</label>
            <div class="flex gap-2">
              <input id="err-search" name="q" type="search" placeholder="Try: Navy Peak Cap, Epaulettes, Parade Shoes..." class="flex-1 min-h-[48px] rounded-lg border border-outline-variant px-3.5 text-sm text-navy">
              <button type="submit" class="px-5 min-h-[48px] rounded-lg bg-navy text-on-navy font-semibold text-sm">Search</button>
            </div>
          </form>
        </div>
        <!-- Minimal Uniform Accessories Illustration (Inline SVG) -->
        <div class="md:col-span-5 flex items-center justify-center">
          <svg viewBox="0 0 240 200" class="w-56 h-48" role="img" aria-label="Uniform cap and compass illustration">
            <rect x="20" y="20" width="200" height="160" rx="16" fill="#F5F7FA" stroke="#E2E8F0" stroke-width="2"></rect>
            <path d="M55 95 C55 62, 185 62, 185 95 L172 115 L68 115 Z" fill="#0B1F3A"></path>
            <path d="M68 115 L172 115 L165 128 C140 135, 100 135, 75 128 Z" fill="#C9A227"></path>
            <circle cx="120" cy="90" r="14" fill="#C9A227"></circle>
            <path d="M120 80 L120 100 M113 94 C115 99, 125 99, 127 94" stroke="#0B1F3A" stroke-width="2.5" fill="none" stroke-linecap="round"></path>
            <text x="120" y="158" text-anchor="middle" font-family="Poppins, sans-serif" font-size="12" font-weight="600" fill="#0B1F3A">RR ENTERPRISES</text>
          </svg>
        </div>
      </div>

      <!-- 8 Popular Categories -->
      <section class="w-full flex flex-col gap-4">
        <h2 class="font-headline text-lg font-bold text-navy">Popular Categories</h2>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-sm font-semibold">
          <a href="shop.php" class="p-4 rounded-xl bg-surface-card border border-outline-variant hover:border-gold text-navy">Shop All</a>
          <a href="category.php?slug=uniforms" class="p-4 rounded-xl bg-surface-card border border-outline-variant hover:border-gold text-navy">Uniforms</a>
          <a href="category.php?slug=caps-berets" class="p-4 rounded-xl bg-surface-card border border-outline-variant hover:border-gold text-navy">Caps &amp; Berets</a>
          <a href="category.php?slug=belts" class="p-4 rounded-xl bg-surface-card border border-outline-variant hover:border-gold text-navy">Belts</a>
          <a href="category.php?slug=epaulettes" class="p-4 rounded-xl bg-surface-card border border-outline-variant hover:border-gold text-navy">Epaulettes &amp; Badges</a>
          <a href="category.php?slug=shoes" class="p-4 rounded-xl bg-surface-card border border-outline-variant hover:border-gold text-navy">Footwear</a>
          <a href="shop.php?cat=accessories" class="p-4 rounded-xl bg-surface-card border border-outline-variant hover:border-gold text-navy">Accessories</a>
          <a href="contact.php?type=bulk-order" class="p-4 rounded-xl bg-surface-card border border-outline-variant hover:border-gold text-navy">Bulk Orders</a>
        </div>
      </section>

      <!-- Helpful Links -->
      <div class="flex flex-wrap items-center justify-center gap-4 text-sm text-navy font-medium">
        <a href="orders.php" class="hover:text-navy-light underline">Track Order</a>
        <a href="faq.php" class="hover:text-navy-light underline">FAQ</a>
        <a href="shipping-policy.php" class="hover:text-navy-light underline">Shipping Policy</a>
        <a href="return-policy.php" class="hover:text-navy-light underline">Returns &amp; Refunds</a>
        <a href="contact.php" class="hover:text-navy-light underline">Contact Support</a>
      </div>
    </main>

    <footer class="bg-navy text-on-navy border-t border-gold/30">
      <div class="max-w-7xl mx-auto px-6 py-8 flex flex-wrap items-center justify-between gap-4 text-xs">
        <div class="flex flex-wrap items-center gap-4"><a href="about.php">About Us</a><a href="contact.php">Contact Us</a><a href="faq.php">FAQ</a><a href="privacy-policy.php">Privacy Policy</a><a href="terms.php">Terms &amp; Conditions</a><a href="shipping-policy.php">Shipping Policy</a><a href="return-policy.php">Return and Refund</a></div>
        <p class="text-on-navy/70">© 2026 RR Enterprises. All rights reserved.</p>
      </div>
    </footer>
  </div>


</body></html><?php } ?>