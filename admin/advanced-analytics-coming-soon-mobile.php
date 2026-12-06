<?php $pageTitle = 'Advanced Analytics (Coming Soon) — RR Enterprises Admin'; ?>
<?php include __DIR__ . '/../includes/admin/head-mobile-1.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-20 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">
    <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant shadow-sm px-3 py-2 flex items-center justify-between gap-2">
      <div class="flex items-center gap-2 min-w-0">
        <button type="button" id="m-drawer-open" aria-label="Open menu" class="w-11 h-11 rounded-lg text-navy inline-flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">menu</span></button>
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-8 w-8 rounded object-contain shrink-0">
        <span class="font-headline text-xs font-bold text-navy uppercase truncate">Analytics</span>
      </div>
      <span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark text-[10px] font-bold shrink-0">Coming Soon</span>
    </header>

    <div id="m-drawer" class="hidden fixed inset-0 z-50" role="dialog" aria-modal="true" aria-label="Admin Navigation Drawer">
      <div id="m-drawer-backdrop" class="fixed inset-0 bg-navy/60"></div>
      <nav class="relative w-72 max-w-[85vw] min-h-[884px] bg-navy text-on-navy p-4 flex flex-col gap-1.5 overflow-y-auto" data-stitch-vh="min-h-[884px]===min-h-screen">
        <div class="flex items-center justify-between border-b border-on-navy/15 pb-3"><span class="font-headline text-xs font-bold text-gold uppercase">Admin Panel</span><button type="button" id="m-drawer-close" aria-label="Close menu" class="w-11 h-11 rounded-lg text-on-navy inline-flex items-center justify-center"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">close</span></button></div>
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Dashboard</a>
        <a href="../admin-advanced-analytics-mobile/AdminAdvancedAnalyticsMobile.html" class="min-h-[44px] px-3 rounded-lg bg-gold text-on-gold font-bold flex items-center text-xs">Advanced Analytics</a>
        <a href="../admin-profit-loss-mobile/AdminProfitLossMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Profit &amp; Loss</a>
        <a href="../admin-marketing-mobile/AdminMarketingMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Marketing</a>
        <a href="../admin-projects-mobile/AdminProjectsMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Projects</a>
        <a href="../admin-employees-mobile/AdminEmployeesMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Employees</a>
        <a href="../admin-suppliers-mobile/AdminSuppliersMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Suppliers</a>
        <a href="../admin-expenses-mobile/AdminExpensesMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Expenses</a>
        <a href="../admin-referrals-mobile/AdminReferralsMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Referrals</a>
        <a href="../admin-abandoned-carts-mobile/AdminAbandonedCartsMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Abandoned Carts</a>
        <a href="../admin-whatsapp-automation-mobile/AdminWhatsappAutomationMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">WhatsApp Auto</a>
        <a href="../admin-courier-api-mobile/AdminCourierApiMobile.html" class="min-h-[44px] px-3 rounded-lg flex items-center text-xs">Courier API</a>
        <a href="../admin-login-mobile/AdminLoginMobile.html" class="mt-auto min-h-[44px] px-3 rounded-lg bg-error text-on-error font-bold flex items-center text-xs">Logout</a>
      </nav>
    </div>

    <main class="flex-1 p-4 flex items-center justify-center">
      <section class="w-full bg-surface-card border border-outline-variant rounded-xl p-6 shadow-sm text-center flex flex-col items-center gap-3.5">
        <div class="w-14 h-14 rounded-xl bg-gold-soft text-gold-dark flex items-center justify-center">
          <span class="material-symbols-outlined text-[30px]" aria-hidden="true">analytics</span>
        </div>
        <span class="inline-flex items-center px-3 py-1 rounded-full bg-gold text-on-gold text-[11px] font-bold uppercase tracking-wide">Coming Soon</span>
        <h1 class="font-headline text-lg font-bold text-navy">Advanced Analytics</h1>
        <p class="text-xs text-on-surface-variant text-pretty">Cohort retention, category revenue, and state-wise demand heatmaps across Indian Navy, Merchant Navy, and Defence uniform lines.</p>
        <ul class="w-full text-left bg-surface rounded-lg p-3.5 flex flex-col gap-2 text-xs text-on-surface border border-outline-variant">
          <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[16px] text-gold-dark" aria-hidden="true">check_circle</span><span>Repeat buyer cohorts &amp; bulk trends</span></li>
          <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[16px] text-gold-dark" aria-hidden="true">check_circle</span><span>State-wise demand &amp; SKU velocity</span></li>
          <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[16px] text-gold-dark" aria-hidden="true">check_circle</span><span>Scheduled CSV executive exports</span></li>
        </ul>
        <div id="cs-toast" class="hidden w-full bg-success-soft border border-success/30 rounded-lg px-3 py-2 text-xs text-success font-semibold">Subscribed for launch updates.</div>
        <div class="w-full flex flex-col gap-2 pt-1">
          <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="w-full min-h-[44px] rounded-lg bg-gold text-on-gold text-xs font-bold inline-flex items-center justify-center">Back to Dashboard</a>
          <button type="button" id="cs-notify-btn" class="w-full min-h-[44px] rounded-lg border border-navy text-navy text-xs font-semibold inline-flex items-center justify-center">Notify When Ready</button>
        </div>
      </section>
    </main>

    <nav aria-label="Admin Mobile Navigation" style="padding-bottom: env(safe-area-inset-bottom, 0px);" class="fixed bottom-0 inset-x-0 z-40 bg-navy text-on-navy border-t border-gold/40 shadow-lg">
      <div class="grid grid-cols-5">
        <a href="../admin-dashboard-mobile/AdminDashboardMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">dashboard</span><span class="text-[11px]">Dashboard</span></a>
        <a href="../admin-orders-mobile/AdminOrdersMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">shopping_bag</span><span class="text-[11px]">Orders</span></a>
        <a href="../admin-products-mobile/AdminProductsMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">inventory_2</span><span class="text-[11px]">Products</span></a>
        <a href="../admin-notifications-mobile/AdminNotificationsMobile.html" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">notifications</span><span class="text-[11px]">Alerts</span></a>
        <button type="button" id="m-bottom-more" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-gold font-bold"><span class="material-symbols-outlined text-[21px]" aria-hidden="true">menu</span><span class="text-[11px]">More</span></button>
      </div>
    </nav>
  </div>
  <script>
    const d = document.getElementById('m-drawer');
    document.getElementById('m-drawer-open').addEventListener('click', () => d.classList.remove('hidden'));
    document.getElementById('m-bottom-more').addEventListener('click', () => d.classList.remove('hidden'));
    document.getElementById('m-drawer-close').addEventListener('click', () => d.classList.add('hidden'));
    document.getElementById('m-drawer-backdrop').addEventListener('click', () => d.classList.add('hidden'));
    document.getElementById('cs-notify-btn').addEventListener('click', () => document.getElementById('cs-toast').classList.remove('hidden'));
  </script>


</body></html>