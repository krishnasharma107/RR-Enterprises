<?php $pageTitle = 'Admin Dashboard — RR Enterprises'; ?>
<?php include __DIR__ . '/../includes/admin/head-shared-1.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">

  <div id="m-admin-shell" class="min-h-[884px] flex flex-col pb-20 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">

    <!-- COMPACT MOBILE ADMIN HEADER -->
    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm px-3 py-2 flex items-center justify-between gap-2">
      <div class="flex items-center gap-2">
        <button type="button" id="m-drawer-open" aria-label="Open admin menu" class="w-11 h-11 rounded-lg text-navy hover:bg-surface inline-flex items-center justify-center">
          <span class="material-symbols-outlined text-[24px]" aria-hidden="true">menu</span>
        </button>
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-8 w-8 object-contain rounded">
        <span class="font-headline text-xs font-bold text-navy uppercase tracking-wide">Admin</span>
        <span class="px-2 py-0.5 rounded-full bg-gold-soft text-gold-dark text-[10px] font-bold">Demo data</span>
      </div>

      <div class="flex items-center gap-1">
        <button type="button" id="m-notif-btn" aria-label="Notifications" class="relative w-11 h-11 rounded-lg text-navy hover:bg-surface inline-flex items-center justify-center">
          <span class="material-symbols-outlined text-[22px]" aria-hidden="true">notifications</span>
          <span class="absolute top-1.5 right-1.5 min-w-4 h-4 px-1 rounded-full bg-error text-on-error text-[10px] font-bold flex items-center justify-center">5</span>
        </button>
        <button type="button" id="m-prof-btn" aria-label="Admin profile" class="w-11 h-11 rounded-lg text-navy hover:bg-surface inline-flex items-center justify-center">
          <span class="w-8 h-8 rounded-full bg-navy text-gold font-title text-xs font-bold flex items-center justify-center">RS</span>
        </button>
      </div>
    </header>

    <!-- OFF-CANVAS NAVY ADMIN DRAWER (Searchable + Expandable Groups) -->
    <div id="m-admin-drawer" class="hidden fixed inset-0 z-50" role="dialog" aria-modal="true" aria-label="Admin Navigation Drawer">
      <div id="m-drawer-backdrop" class="fixed inset-0 bg-navy/60"></div>
      <nav class="relative w-72 max-w-[85vw] h-full bg-navy text-on-navy p-4 flex flex-col gap-3 overflow-y-auto shadow-2xl">
        <div class="flex items-center justify-between border-b border-on-navy/15 pb-3">
          <div class="flex items-center gap-2">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-9 w-9 rounded bg-surface-card p-0.5 object-contain">
            <span class="font-headline text-xs font-bold text-gold uppercase">Admin Panel</span>
          </div>
          <button type="button" id="m-drawer-close" aria-label="Close admin menu" class="w-11 h-11 rounded-lg text-on-navy hover:bg-navy-light inline-flex items-center justify-center">
            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">close</span>
          </button>
        </div>

        <input type="search" aria-label="Search admin modules" placeholder="Search modules..." class="m-kb-input w-full min-h-[44px] rounded-lg bg-navy-light border border-on-navy/20 px-3 text-xs text-on-navy placeholder:text-on-navy/60">

        <div class="flex flex-col gap-2 text-xs">
          <a href="#m-top" class="px-3 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold font-bold flex items-center gap-2"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">dashboard</span>Dashboard</a>
          <details open class="border-t border-on-navy/10 pt-2">
            <summary class="px-2 py-1.5 font-bold text-gold uppercase text-[11px] cursor-pointer">Catalogue &amp; Sales</summary>
            <div class="flex flex-col gap-1 mt-1 pl-2">
              <a href="#m-orders" class="py-2 min-h-[44px] flex items-center">Orders &amp; QR Scanner</a>
              <a href="#m-inventory" class="py-2 min-h-[44px] flex items-center">Products &amp; Inventory</a>
              <a href="#m-payments" class="m-owner-only py-2 min-h-[44px] flex items-center">Payments &amp; GST Invoices</a>
            </div>
          </details>
          <details class="border-t border-on-navy/10 pt-2">
            <summary class="px-2 py-1.5 font-bold text-gold uppercase text-[11px] cursor-pointer">Delivery &amp; Customers</summary>
            <div class="flex flex-col gap-1 mt-1 pl-2">
              <a href="#m-delivery" class="py-2 min-h-[44px] flex items-center">Delivery Staff &amp; Assigned</a>
              <a href="#m-enquiries" class="py-2 min-h-[44px] flex items-center">Bulk Enquiries &amp; Support</a>
            </div>
          </details>
          <details class="m-owner-only border-t border-on-navy/10 pt-2">
            <summary class="px-2 py-1.5 font-bold text-gold uppercase text-[11px] cursor-pointer">System &amp; Settings</summary>
            <div class="flex flex-col gap-1 mt-1 pl-2">
              <a href="#m-health" class="py-2 min-h-[44px] flex items-center">System Health &amp; Audit Logs</a>
              <a href="#m-health" class="py-2 min-h-[44px] flex items-center">Business Settings</a>
            </div>
          </details>
        </div>

        <div class="mt-auto pt-3 border-t border-on-navy/15 flex flex-col gap-2 text-xs">
          <a href="../homepage-mobile/HomepageMobile.html" class="min-h-[44px] px-3 rounded-lg bg-navy-light flex items-center gap-2 text-gold font-semibold">View Store</a>
          <button type="button" id="m-drawer-logout" class="min-h-[44px] px-3 rounded-lg bg-error text-on-error font-bold text-left">Logout</button>
        </div>
      </nav>
    </div>

    <!-- ROLE & STATE PREVIEW BAR -->
    <section class="px-3 pt-3 flex flex-col gap-2 text-[11px]">
      <div class="flex items-center gap-1.5 overflow-x-auto pb-1">
        <button type="button" data-role="owner" class="m-role-btn shrink-0 min-h-8 px-3 rounded-full bg-navy text-on-navy font-semibold">Owner</button>
        <button type="button" data-role="staff" class="m-role-btn shrink-0 min-h-8 px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold">Staff</button>
        <button type="button" data-astate="normal" class="m-astate-btn shrink-0 min-h-8 px-3 rounded-full bg-gold text-on-gold font-bold">Dashboard</button>
        <button type="button" data-astate="loading" class="m-astate-btn shrink-0 min-h-8 px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold">Loading</button>
        <button type="button" data-astate="empty" class="m-astate-btn shrink-0 min-h-8 px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold">Empty</button>
        <button type="button" data-astate="error" class="m-astate-btn shrink-0 min-h-8 px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold">Error</button>
        <button type="button" data-astate="login" class="m-astate-btn shrink-0 min-h-8 px-3 rounded-full bg-navy text-on-navy font-semibold">Admin Login</button>
      </div>
    </section>

    <!-- ALTERNATE STATES -->
    <section id="m-alt-box" class="hidden px-3 pt-3">
      <div id="m-st-loading" class="hidden grid grid-cols-2 gap-2 animate-pulse">
        <div class="h-24 bg-surface-card rounded-xl border border-outline-variant"></div>
        <div class="h-24 bg-surface-card rounded-xl border border-outline-variant"></div>
      </div>
      <div id="m-st-empty" class="hidden bg-surface-card border border-outline-variant rounded-xl p-6 text-center flex flex-col items-center gap-2 text-xs">
        <span class="material-symbols-outlined text-on-surface-variant text-[32px]" aria-hidden="true">inbox</span>
        <strong class="text-navy text-sm">No Data for Selected Period</strong>
        <button type="button" class="m-restore-dash min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Reset Range</button>
      </div>
      <div id="m-st-error" class="hidden bg-surface-card border border-error/40 rounded-xl p-6 text-center flex flex-col items-center gap-2 text-xs">
        <span class="material-symbols-outlined text-error text-[32px]" aria-hidden="true">cloud_off</span>
        <strong class="text-navy text-sm">Network Error</strong>
        <button type="button" class="m-restore-dash min-h-[44px] px-4 rounded-lg bg-navy text-on-navy font-bold">Retry</button>
      </div>
    </section>

    <!-- MAIN MOBILE DASHBOARD -->
    <main id="m-dash-main" class="p-3 flex flex-col gap-4">

      <!-- 1. Heading & Date Selector -->
      <section id="m-top" class="flex flex-col gap-2">
        <h1 class="font-headline text-lg font-bold text-navy">Dashboard Overview</h1>
        <p class="text-xs text-on-surface-variant">06 Dec 2026 • Last refresh: 12:34 AM</p>
        <div class="flex gap-2">
          <select aria-label="Date range" class="flex-1 min-h-[44px] rounded-lg border border-outline-variant bg-surface-card px-3 text-xs font-semibold text-navy">
            <option>Last 30 Days</option>
            <option>Today</option>
            <option>Last 7 Days</option>
            <option>This Month</option>
          </select>
          <button type="button" aria-label="Refresh" class="w-11 h-11 rounded-lg border border-outline-variant bg-surface-card text-navy inline-flex items-center justify-center"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">refresh</span></button>
          <button type="button" class="m-owner-only min-h-[44px] px-3 rounded-lg bg-gold text-on-gold text-xs font-bold">Export</button>
        </div>
      </section>

      <!-- 2. 2-Column KPI Cards (8 Cards) -->
      <section class="grid grid-cols-2 gap-2.5 text-xs">
        <div class="m-owner-only bg-surface-card border border-outline-variant rounded-xl p-3"><span class="text-on-surface-variant block">Gross Sales</span><strong class="text-base text-navy font-headline">₹4,82,450</strong><span class="text-success font-semibold block">+12.4%</span></div>
        <div class="m-owner-only bg-surface-card border border-outline-variant rounded-xl p-3"><span class="text-on-surface-variant block">Net Sales</span><strong class="text-base text-navy font-headline">₹4,46,200</strong><span class="text-success font-semibold block">+11.8%</span></div>
        <div class="bg-surface-card border border-outline-variant rounded-xl p-3"><span class="text-on-surface-variant block">Total Orders</span><strong class="text-base text-navy font-headline">342</strong><span class="text-success font-semibold block">+8.2%</span></div>
        <div class="bg-surface-card border border-outline-variant rounded-xl p-3"><span class="text-on-surface-variant block">Pending Orders</span><strong class="text-base text-warning font-headline">24</strong><span class="text-warning font-semibold block">Dispatch</span></div>
        <div class="m-owner-only bg-surface-card border border-outline-variant rounded-xl p-3"><span class="text-on-surface-variant block">Avg Order Value</span><strong class="text-base text-navy font-headline">₹1,305</strong><span class="text-success font-semibold block">+3.4%</span></div>
        <div class="bg-surface-card border border-outline-variant rounded-xl p-3"><span class="text-on-surface-variant block">New Customers</span><strong class="text-base text-navy font-headline">68</strong><span class="text-success font-semibold block">+14.5%</span></div>
        <div class="m-owner-only bg-surface-card border border-outline-variant rounded-xl p-3"><span class="text-on-surface-variant block">Refund Amount</span><strong class="text-base text-navy font-headline">₹12,450</strong><span class="text-success font-semibold block">-4.2%</span></div>
        <div class="bg-surface-card border border-outline-variant rounded-xl p-3"><span class="text-on-surface-variant block">Low Stock</span><strong class="text-base text-error font-headline">11</strong><span class="text-error font-semibold block">3 out of stock</span></div>
      </section>

      <!-- 3. Quick Actions Grid -->
      <section class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex flex-col gap-2 text-xs">
        <h2 class="font-headline text-sm font-bold text-navy">Quick Actions</h2>
        <div class="grid grid-cols-2 gap-2">
          <button type="button" class="min-h-[44px] rounded-lg bg-gold text-on-gold font-bold">+ Add Product</button>
          <button type="button" class="min-h-[44px] rounded-lg border border-navy text-navy font-semibold">Scan QR</button>
          <button type="button" class="min-h-[44px] rounded-lg border border-outline-variant text-navy font-semibold">Update Inventory</button>
          <button type="button" class="min-h-[44px] rounded-lg border border-outline-variant text-navy font-semibold">Manage Tickets</button>
        </div>
      </section>

      <!-- 4. Full-Width Sales Chart -->
      <section class="m-owner-only bg-surface-card border border-outline-variant rounded-xl p-3.5 flex flex-col gap-2">
        <h2 class="font-headline text-sm font-bold text-navy">Sales Overview</h2>
        <svg viewBox="0 0 320 110" class="w-full" aria-label="Mobile Sales Chart">
          <polyline fill="none" stroke="#0B1F3A" stroke-width="2.5" points="10,85 70,72 130,60 190,65 250,35 310,20"></polyline>
          <polyline fill="none" stroke="#15803D" stroke-width="2" points="10,92 70,80 130,70 190,74 250,45 310,30"></polyline>
        </svg>
        <div class="flex justify-between text-[11px] text-on-surface-variant"><span>Gross: ₹4.82L</span><span class="text-success">Net: ₹4.46L</span><span class="text-error">Refunds: ₹12.4K</span></div>
      </section>

      <!-- 6. Recent Orders (Mobile Cards, no full addresses) -->
      <section id="m-orders" class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex flex-col gap-2.5 text-xs">
        <div class="flex items-center justify-between"><h2 class="font-headline text-sm font-bold text-navy">Recent Orders</h2><span class="text-info font-semibold">View All</span></div>
        <div class="p-3 rounded-lg bg-surface border border-outline-variant flex flex-col gap-1">
          <div class="flex justify-between font-bold text-navy"><span>#RR-8492 • Cdr. V. Singh</span><span>₹2,450</span></div>
          <div class="flex justify-between text-on-surface-variant"><span>3 items • UPI Paid</span><span class="text-info font-semibold">Out for Delivery</span></div>
        </div>
        <div class="p-3 rounded-lg bg-surface border border-outline-variant flex flex-col gap-1">
          <div class="flex justify-between font-bold text-navy"><span>#RR-8491 • Capt. R. Nair</span><span>₹1,890</span></div>
          <div class="flex justify-between text-on-surface-variant"><span>2 items • COD Pending</span><span class="text-warning font-semibold">Packed</span></div>
        </div>
      </section>

      <!-- 8. Inventory Alerts Cards -->
      <section id="m-inventory" class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex flex-col gap-2 text-xs">
        <div class="flex items-center justify-between"><h2 class="font-headline text-sm font-bold text-navy">Inventory Alerts</h2><span class="text-info font-semibold">Manage Stock</span></div>
        <div class="p-2.5 rounded-lg bg-warning-soft/50 border border-warning/30 flex justify-between items-center">
          <div><strong class="text-navy block">Navy Peak Cap (Size 57)</strong><span class="text-on-surface-variant">SKU: RR-CAP-57 • 3 left</span></div>
          <span class="text-warning font-bold">Low</span>
        </div>
        <div class="p-2.5 rounded-lg bg-error-soft/50 border border-error/30 flex justify-between items-center">
          <div><strong class="text-navy block">Commander Epaulettes</strong><span class="text-navy">SKU: RR-EP-CDR • 0 left</span></div>
          <span class="text-error-dark font-bold">Out</span>
        </div>
      </section>

      <!-- 7. Delivery, 10. Enquiries & 15. System Health -->
      <section id="m-delivery" class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex flex-col gap-2 text-xs">
        <h2 class="font-headline text-sm font-bold text-navy">Delivery &amp; Enquiries</h2>
        <p class="text-on-surface-variant">Staff on duty: 6 • Out for delivery: 18 • COD pending: ₹18,450</p>
        <p id="m-enquiries" class="text-on-surface-variant">Bulk Enquiries: 4 new • Support Tickets: 6 open (1 urgent)</p>
      </section>

      <section id="m-health" class="m-owner-only bg-surface-card border border-outline-variant rounded-xl p-3.5 flex flex-col gap-1.5 text-xs">
        <h2 class="font-headline text-sm font-bold text-navy">System Health &amp; Settings</h2>
        <div class="flex justify-between"><span>Website, DB &amp; Razorpay</span><span class="text-success font-bold">Operational</span></div>
        <div class="flex justify-between"><span>SMTP &amp; Backup</span><span class="text-warning font-bold">Warning</span></div>
      </section>
    </main>

    <!-- DEDICATED ADMIN BOTTOM NAV (Dashboard, Orders, Products, Alerts, More) -->
    <nav id="m-admin-bottom-nav" aria-label="Admin Mobile Navigation" style="padding-bottom: env(safe-area-inset-bottom, 0px);" class="fixed bottom-0 inset-x-0 z-40 bg-navy text-on-navy border-t border-gold/40 shadow-lg">
      <div class="grid grid-cols-5">
        <a href="#m-top" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-gold font-bold">
          <span class="material-symbols-outlined text-[21px]" aria-hidden="true">dashboard</span>
          <span class="text-[11px]">Dashboard</span>
        </a>
        <a href="#m-orders" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy hover:text-gold">
          <span class="material-symbols-outlined text-[21px]" aria-hidden="true">shopping_bag</span>
          <span class="text-[11px]">Orders</span>
        </a>
        <a href="#m-inventory" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy hover:text-gold">
          <span class="material-symbols-outlined text-[21px]" aria-hidden="true">inventory_2</span>
          <span class="text-[11px]">Products</span>
        </a>
        <a href="#m-inventory" class="relative flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy hover:text-gold">
          <span class="material-symbols-outlined text-[21px]" aria-hidden="true">notifications</span>
          <span class="text-[11px]">Alerts</span>
        </a>
        <button type="button" id="m-bottom-more" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy hover:text-gold">
          <span class="material-symbols-outlined text-[21px]" aria-hidden="true">menu</span>
          <span class="text-[11px]">More</span>
        </button>
      </div>
    </nav>
  </div>

  <!-- MOBILE ADMIN LOGIN SCREEN PREVIEW -->
  <section id="m-admin-login" class="hidden min-h-[884px] bg-surface p-4 flex items-center justify-center" data-stitch-vh="min-h-[884px]===min-h-screen">
    <div class="bg-surface-card border border-outline-variant rounded-2xl p-5 w-full flex flex-col gap-4 shadow-md text-xs">
      <div class="flex items-center justify-between border-b border-outline-variant pb-3">
        <div class="flex items-center gap-2"><img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-8 w-8 rounded"><strong class="font-headline text-sm text-navy">Admin Sign In</strong></div>
        <button type="button" class="m-restore-dash text-info font-semibold underline">Back</button>
      </div>
      <input type="email" value="admin@rrenterprises.in" aria-label="Admin Email" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
      <input type="password" value="••••••••" aria-label="Password" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
      <div class="grid grid-cols-6 gap-1.5">
        <input type="text" maxlength="1" value="4" aria-label="OTP 1" class="min-h-[44px] text-center font-bold rounded-lg border border-outline-variant">
        <input type="text" maxlength="1" value="8" aria-label="OTP 2" class="min-h-[44px] text-center font-bold rounded-lg border border-outline-variant">
        <input type="text" maxlength="1" value="2" aria-label="OTP 3" class="min-h-[44px] text-center font-bold rounded-lg border border-outline-variant">
        <input type="text" maxlength="1" value="9" aria-label="OTP 4" class="min-h-[44px] text-center font-bold rounded-lg border border-outline-variant">
        <input type="text" maxlength="1" value="1" aria-label="OTP 5" class="min-h-[44px] text-center font-bold rounded-lg border border-outline-variant">
        <input type="text" maxlength="1" value="6" aria-label="OTP 6" class="min-h-[44px] text-center font-bold rounded-lg border border-outline-variant">
      </div>
      <div class="flex justify-between text-warning font-semibold"><span>Attempts remaining: 2 of 3</span><span class="text-on-surface-variant">Resend 30s</span></div>
      <div class="p-2 rounded bg-error-soft text-error font-semibold">Locked state: Too many attempts. Try again in 15 minutes.</div>
      <button type="button" class="m-restore-dash min-h-[44px] rounded-lg bg-gold text-on-gold font-bold text-sm">Verify &amp; Sign In</button>
    </div>
  </section>

  <script>
    (function () {
      const drawer = document.getElementById('m-admin-drawer');
      const bnav = document.getElementById('m-admin-bottom-nav');
      const shell = document.getElementById('m-admin-shell');
      const login = document.getElementById('m-admin-login');

      function syncNav() {
        const kb = document.activeElement && document.activeElement.classList.contains('m-kb-input');
        const dr = !drawer.classList.contains('hidden');
        bnav.classList.toggle('hidden', kb || dr);
      }

      document.getElementById('m-drawer-open').addEventListener('click', () => { drawer.classList.remove('hidden'); syncNav(); });
      document.getElementById('m-bottom-more').addEventListener('click', () => { drawer.classList.remove('hidden'); syncNav(); });
      document.getElementById('m-drawer-close').addEventListener('click', () => { drawer.classList.add('hidden'); syncNav(); });
      document.getElementById('m-drawer-backdrop').addEventListener('click', () => { drawer.classList.add('hidden'); syncNav(); });

      document.querySelectorAll('.m-kb-input').forEach((el) => {
        el.addEventListener('focus', syncNav);
        el.addEventListener('blur', syncNav);
      });

      document.querySelectorAll('.m-role-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
          const isStaff = btn.dataset.role === 'staff';
          document.querySelectorAll('.m-role-btn').forEach((b) => {
            const act = b === btn;
            b.classList.toggle('bg-navy', act);
            b.classList.toggle('text-on-navy', act);
            b.classList.toggle('bg-surface-card', !act);
            b.classList.toggle('text-navy', !act);
          });
          document.querySelectorAll('.m-owner-only').forEach((el) => el.classList.toggle('hidden', isStaff));
        });
      });

      const dash = document.getElementById('m-dash-main');
      const alt = document.getElementById('m-alt-box');
      function setMState(s) {
        if (s === 'login') { shell.classList.add('hidden'); login.classList.remove('hidden'); return; }
        shell.classList.remove('hidden'); login.classList.add('hidden');
        dash.classList.toggle('hidden', s !== 'normal');
        alt.classList.toggle('hidden', s === 'normal');
        ['loading', 'empty', 'error'].forEach((id) => document.getElementById('m-st-' + id).classList.toggle('hidden', s !== id));
      }
      document.querySelectorAll('.m-astate-btn').forEach((b) => b.addEventListener('click', () => setMState(b.dataset.astate)));
      document.querySelectorAll('.m-restore-dash').forEach((b) => b.addEventListener('click', () => setMState('normal')));
      document.getElementById('m-drawer-logout').addEventListener('click', () => { drawer.classList.add('hidden'); setMState('login'); });
    })();
  </script>


</body></html>