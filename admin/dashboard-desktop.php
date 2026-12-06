<?php $pageTitle = 'Admin Dashboard — RR Enterprises'; ?>
<?php include __DIR__ . '/../includes/admin/head-desktop-2.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[1024px] antialiased" data-stitch-vh="min-h-[1024px]===min-h-screen">

  <!-- ADMIN SHELL -->
  <div id="admin-shell" class="min-h-[1024px] flex overflow-x-hidden" data-stitch-vh="min-h-[1024px]===min-h-screen">

    <!-- FIXED COLLAPSIBLE NAVY SIDEBAR (260px) -->
    <aside id="admin-sidebar" class="w-[260px] shrink-0 bg-navy text-on-navy flex flex-col border-r border-gold/20 transition-all duration-200 sticky top-0 h-[1024px]" data-stitch-vh="h-[1024px]===h-screen">
      <!-- Brand Header -->
      <div class="px-4 py-4 border-b border-on-navy/10 flex items-center gap-3">
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-10 w-10 object-contain rounded bg-surface-card p-0.5 shrink-0">
        <div class="sb-text flex flex-col">
          <span class="font-headline text-xs font-bold tracking-wider text-gold uppercase">ADMIN PANEL</span>
          <span class="text-[11px] text-on-navy/70">RR Enterprises</span>
        </div>
      </div>

      <!-- Independent Scroll Navigation -->
      <nav aria-label="Admin Navigation" class="flex-1 overflow-y-auto px-3 py-4 flex flex-col gap-4 text-xs">
        <div>
          <p class="sb-group-hdr px-2.5 mb-1.5 text-[10px] font-bold tracking-wider uppercase text-on-navy/50">Overview</p>
          <a href="#top" title="Dashboard" class="sb-item flex items-center gap-3 px-3 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold font-title font-bold">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">dashboard</span>
            <span class="sb-text">Dashboard</span>
          </a>
          <a href="#notifications-panel" title="Notification Center" class="sb-item flex items-center justify-between px-3 py-2.5 min-h-[44px] rounded-lg text-on-navy/85 hover:bg-navy-light">
            <span class="flex items-center gap-3"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">notifications</span><span class="sb-text">Notification Center</span></span>
            <span class="sb-text px-1.5 py-0.5 rounded-full bg-gold text-on-gold text-[10px] font-bold">5</span>
          </a>
        </div>

        <div>
          <p class="sb-group-hdr px-2.5 mb-1.5 text-[10px] font-bold tracking-wider uppercase text-on-navy/50">Catalogue</p>
          <a href="#top-products" title="Products" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">inventory_2</span><span class="sb-text">Products</span></a>
          <a href="#top-products" title="Categories" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">category</span><span class="sb-text">Categories</span></a>
          <a href="#top-products" title="Variants and Size Charts" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">straighten</span><span class="sb-text">Variants &amp; Size Charts</span></a>
          <a href="#inventory-alerts" title="Inventory" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">warehouse</span><span class="sb-text">Inventory</span></a>
          <a href="#top-products" title="Smart Suggestions" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">auto_awesome</span><span class="sb-text">Smart Suggestions</span></a>
          <a href="#top-products" title="Media Library" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">perm_media</span><span class="sb-text">Media Library</span></a>
        </div>

        <div>
          <p class="sb-group-hdr px-2.5 mb-1.5 text-[10px] font-bold tracking-wider uppercase text-on-navy/50">Sales</p>
          <a href="#recent-orders" title="Orders" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">shopping_bag</span><span class="sb-text">Orders</span></a>
          <a href="#recent-orders" title="QR and Barcode Scanner" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">qr_code_scanner</span><span class="sb-text">QR &amp; Barcode Scanner</span></a>
          <a href="#payment-overview" title="Payments" class="owner-only sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">payments</span><span class="sb-text">Payments</span></a>
          <a href="#support-summary" title="Returns and Refunds" class="owner-only sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">assignment_return</span><span class="sb-text">Returns &amp; Refunds</span></a>
          <a href="#recent-orders" title="Invoices (GST)" class="owner-only sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">receipt_long</span><span class="sb-text">Invoices (GST)</span></a>
          <a href="#delivery-overview" title="Shipping" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">local_shipping</span><span class="sb-text">Shipping</span></a>
        </div>

        <div>
          <p class="sb-group-hdr px-2.5 mb-1.5 text-[10px] font-bold tracking-wider uppercase text-on-navy/50">Delivery</p>
          <a href="#delivery-overview" title="Delivery Staff" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">badge</span><span class="sb-text">Delivery Staff</span></a>
          <a href="#delivery-overview" title="Assigned Orders" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">assignment</span><span class="sb-text">Assigned Orders</span></a>
          <a href="#delivery-overview" title="Delivery Performance" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">speed</span><span class="sb-text">Delivery Performance</span></a>
        </div>

        <div>
          <p class="sb-group-hdr px-2.5 mb-1.5 text-[10px] font-bold tracking-wider uppercase text-on-navy/50">Customers</p>
          <a href="#customer-overview" title="Customers" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">group</span><span class="sb-text">Customers</span></a>
          <a href="#support-summary" title="Bulk Enquiries" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">request_quote</span><span class="sb-text">Bulk Enquiries</span></a>
          <a href="#support-summary" title="Customer Support" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">support_agent</span><span class="sb-text">Customer Support</span></a>
          <a href="#support-summary" title="Contact Enquiries" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">mail</span><span class="sb-text">Contact Enquiries</span></a>
          <a href="#inventory-alerts" title="Notify Me Requests" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">notification_add</span><span class="sb-text">Notify Me Requests</span></a>
          <a href="#customer-overview" title="Reviews" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">reviews</span><span class="sb-text">Reviews</span></a>
        </div>

        <div class="owner-only">
          <p class="sb-group-hdr px-2.5 mb-1.5 text-[10px] font-bold tracking-wider uppercase text-on-navy/50">Marketing</p>
          <a href="#marketing-overview" title="Coupons" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">confirmation_number</span><span class="sb-text">Coupons</span></a>
          <a href="#marketing-overview" title="Offers" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">local_offer</span><span class="sb-text">Offers</span></a>
          <a href="#marketing-overview" title="Banners and Homepage" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">view_carousel</span><span class="sb-text">Banners &amp; Homepage</span></a>
          <a href="#marketing-overview" title="Email Management" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">mark_email_read</span><span class="sb-text">Email Management</span></a>
        </div>

        <div class="owner-only">
          <p class="sb-group-hdr px-2.5 mb-1.5 text-[10px] font-bold tracking-wider uppercase text-on-navy/50">Website</p>
          <a href="#settings-preview" title="Pages and Policies" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">description</span><span class="sb-text">Pages &amp; Policies</span></a>
          <a href="#settings-preview" title="SEO" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">travel_explore</span><span class="sb-text">SEO</span></a>
          <a href="#settings-preview" title="Business Settings" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">settings</span><span class="sb-text">Business Settings</span></a>
        </div>

        <div class="owner-only">
          <p class="sb-group-hdr px-2.5 mb-1.5 text-[10px] font-bold tracking-wider uppercase text-on-navy/50">System</p>
          <a href="#system-health" title="Admin Users and Roles" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">admin_panel_settings</span><span class="sb-text">Admin Users &amp; Roles</span></a>
          <a href="#audit-timeline" title="Audit Logs" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">history</span><span class="sb-text">Audit Logs</span></a>
          <a href="#system-health" title="Backup" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">backup</span><span class="sb-text">Backup</span></a>
          <a href="#system-health" title="System Health" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">monitor_heart</span><span class="sb-text">System Health</span></a>
        </div>

        <!-- Collapsed Coming Soon Group -->
        <details class="owner-only border-t border-on-navy/10 pt-2">
          <summary class="sb-group-hdr px-2.5 py-1.5 text-[10px] font-bold tracking-wider uppercase text-gold cursor-pointer list-none flex items-center justify-between">
            <span>Coming Soon</span>
            <span class="material-symbols-outlined text-[14px]" aria-hidden="true">expand_more</span>
          </summary>
          <div class="flex flex-col gap-1 mt-1 text-on-navy/60">
            <span class="sb-text px-3 py-1.5">Advanced Analytics</span>
            <span class="sb-text px-3 py-1.5">Profit &amp; Loss</span>
            <span class="sb-text px-3 py-1.5">Supplier &amp; Expense Mgmt</span>
            <span class="sb-text px-3 py-1.5">Abandoned Cart Recovery</span>
            <span class="sb-text px-3 py-1.5">WhatsApp Automation</span>
            <span class="sb-text px-3 py-1.5">Courier API</span>
          </div>
        </details>
      </nav>

      <!-- Bottom Sidebar Links -->
      <div class="p-3 border-t border-on-navy/10 flex flex-col gap-1 text-xs">
        <a href="../homepage-desktop/HomepageDesktop.html" title="View Store" class="sb-item flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light">
          <span class="material-symbols-outlined text-[19px] text-gold" aria-hidden="true">storefront</span>
          <span class="sb-text">View Store</span>
        </a>
        <button type="button" title="Admin Profile" class="sb-item w-full flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg text-on-navy/85 hover:bg-navy-light text-left">
          <span class="material-symbols-outlined text-[19px]" aria-hidden="true">account_circle</span>
          <span class="sb-text">Admin Profile</span>
        </button>
        <button type="button" id="sb-logout-btn" title="Logout" class="sb-item w-full flex items-center gap-3 px-3 py-2 min-h-[40px] rounded-lg bg-error text-on-error hover:opacity-90 text-left font-semibold">
          <span class="material-symbols-outlined text-[19px]" aria-hidden="true">logout</span>
          <span class="sb-text">Logout</span>
        </button>
      </div>
    </aside>

    <!-- RIGHT WORKSPACE -->
    <div class="flex-1 flex flex-col min-w-0">

      <!-- WHITE TOP HEADER -->
      <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-variant px-6 py-3 flex items-center justify-between gap-4 shadow-sm">
        <div class="flex items-center gap-3">
          <button type="button" id="sidebar-toggle" aria-label="Toggle sidebar" class="w-11 h-11 rounded-lg border border-outline-variant hover:bg-surface inline-flex items-center justify-center text-navy">
            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">menu_open</span>
          </button>
          <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs text-on-surface-variant">
            <span class="font-semibold text-navy">Admin</span>
            <span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span>
            <span class="font-semibold text-navy" aria-current="page">Dashboard</span>
          </nav>
          <span class="px-2.5 py-1 rounded-full bg-gold-soft text-gold-dark text-[11px] font-bold">Demo data</span>
        </div>

        <!-- Global Admin Search -->
        <div class="flex-1 max-w-md">
          <div class="flex items-center bg-surface border border-outline-variant rounded-lg px-3 min-h-[44px] focus-within:border-navy">
            <span class="material-symbols-outlined text-on-surface-variant text-[19px] mr-2" aria-hidden="true">search</span>
            <input type="search" aria-label="Global admin search" placeholder="Search products, SKU, orders, customers, tickets..." class="w-full border-0 bg-transparent text-xs text-on-surface placeholder:text-on-surface-variant focus:ring-0 p-1">
          </div>
        </div>

        <div class="flex items-center gap-3 shrink-0 relative">
          <a href="../homepage-desktop/HomepageDesktop.html" class="min-h-[44px] px-3.5 rounded-lg border border-outline-variant text-navy text-xs font-semibold inline-flex items-center gap-1.5 hover:bg-surface">
            <span class="material-symbols-outlined text-[17px]" aria-hidden="true">open_in_new</span>
            <span>View Store</span>
          </a>

          <!-- Notification Bell + Dropdown -->
          <div class="relative">
            <button type="button" id="notif-toggle" aria-label="Notifications" class="relative w-11 h-11 rounded-lg border border-outline-variant hover:bg-surface inline-flex items-center justify-center text-navy">
              <span class="material-symbols-outlined text-[21px]" aria-hidden="true">notifications</span>
              <span id="notif-badge" class="absolute top-1.5 right-1.5 min-w-4 h-4 px-1 rounded-full bg-error text-on-error text-[10px] font-bold flex items-center justify-center">5</span>
            </button>
            <div id="notif-dropdown" class="hidden absolute right-0 mt-2 w-80 bg-surface-card border border-outline-variant rounded-xl shadow-xl p-3 z-50 flex flex-col gap-2 text-xs">
              <div class="flex items-center justify-between border-b border-outline-variant pb-2">
                <span class="font-title font-bold text-navy">Notifications</span>
                <button type="button" id="dd-mark-all" class="text-info font-semibold hover:underline">Mark All as Read</button>
              </div>
              <div class="p-2 rounded-lg bg-surface flex justify-between gap-2"><span><strong>New Order #RR-8492</strong> — ₹2,450 (UPI)</span><span class="text-on-surface-variant shrink-0">2m</span></div>
              <div class="p-2 rounded-lg bg-error-soft/50 flex justify-between gap-2"><span class="text-error font-medium">Low stock: Indian Navy Peak Cap (57)</span><span class="text-on-surface-variant shrink-0">14m</span></div>
              <div class="p-2 rounded-lg bg-surface flex justify-between gap-2"><span>New Bulk Enquiry from Maritime Academy</span><span class="text-on-surface-variant shrink-0">1h</span></div>
            </div>
          </div>

          <!-- Admin Profile + Dropdown -->
          <div class="relative">
            <button type="button" id="profile-toggle" class="min-h-[44px] px-2.5 rounded-lg border border-outline-variant hover:bg-surface inline-flex items-center gap-2">
              <span class="w-8 h-8 rounded-full bg-navy text-gold font-title text-xs font-bold flex items-center justify-center">RS</span>
              <span class="text-left leading-tight">
                <span class="block text-xs font-bold text-navy" id="hdr-admin-name">Rajesh Sharma</span>
                <span class="block text-[11px] text-on-surface-variant" id="hdr-admin-role">Owner</span>
              </span>
              <span class="material-symbols-outlined text-[18px] text-on-surface-variant" aria-hidden="true">expand_more</span>
            </button>
            <div id="profile-dropdown" class="hidden absolute right-0 mt-2 w-52 bg-surface-card border border-outline-variant rounded-xl shadow-xl p-2 z-50 flex flex-col gap-1 text-xs">
              <a href="#settings-preview" class="px-3 py-2 rounded-lg hover:bg-surface text-navy font-medium">My Profile</a>
              <a href="#settings-preview" class="px-3 py-2 rounded-lg hover:bg-surface text-navy font-medium">Change Password</a>
              <a href="#system-health" class="px-3 py-2 rounded-lg hover:bg-surface text-navy font-medium">Active Sessions</a>
              <button type="button" id="dd-logout-btn" class="px-3 py-2 rounded-lg hover:bg-error-soft text-error font-semibold text-left">Logout</button>
            </div>
          </div>
        </div>
      </header>

      <!-- STATE & ROLE PREVIEW BAR -->
      <div class="bg-surface-card border-b border-outline-variant px-6 py-2.5 flex flex-wrap items-center justify-between gap-3 text-xs">
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">Role:</span>
          <button type="button" data-role="owner" class="role-btn min-h-8 px-3 rounded-lg bg-navy text-on-navy font-semibold">Owner (Full)</button>
          <button type="button" data-role="staff" class="role-btn min-h-8 px-3 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Staff (Restricted)</button>
        </div>
        <div class="flex flex-wrap items-center gap-1.5">
          <span class="font-bold text-navy mr-1">State:</span>
          <button type="button" data-astate="normal" class="astate-btn min-h-8 px-2.5 rounded-lg bg-gold text-on-gold font-bold">Dashboard</button>
          <button type="button" data-astate="loading" class="astate-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Loading</button>
          <button type="button" data-astate="empty" class="astate-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Empty</button>
          <button type="button" data-astate="partial" class="astate-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Partial Data</button>
          <button type="button" data-astate="denied" class="astate-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Access Denied</button>
          <button type="button" data-astate="expired" class="astate-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Session Expired</button>
          <button type="button" data-astate="error" class="astate-btn min-h-8 px-2.5 rounded-lg bg-surface border border-outline-variant text-navy font-semibold">Network Error</button>
          <button type="button" data-astate="login" class="astate-btn min-h-8 px-2.5 rounded-lg bg-navy text-on-navy font-semibold">Admin Login</button>
        </div>
      </div>

      <!-- ALTERNATE STATES CONTAINER -->
      <section id="alt-state-box" class="hidden p-6">
        <div id="st-loading" class="hidden flex flex-col gap-4 animate-pulse">
          <div class="grid grid-cols-4 gap-4">
            <div class="h-28 bg-surface-card rounded-xl border border-outline-variant"></div>
            <div class="h-28 bg-surface-card rounded-xl border border-outline-variant"></div>
            <div class="h-28 bg-surface-card rounded-xl border border-outline-variant"></div>
            <div class="h-28 bg-surface-card rounded-xl border border-outline-variant"></div>
          </div>
          <div class="h-64 bg-surface-card rounded-xl border border-outline-variant"></div>
        </div>
        <div id="st-empty" class="hidden bg-surface-card border border-outline-variant rounded-xl p-10 text-center flex flex-col items-center gap-3">
          <span class="material-symbols-outlined text-on-surface-variant text-[40px]" aria-hidden="true">inbox</span>
          <h2 class="font-headline text-lg font-bold text-navy">No Data for Selected Period</h2>
          <p class="text-sm text-on-surface-variant">There are no recorded orders or transactions in this date range.</p>
          <button type="button" class="restore-dash min-h-[44px] px-5 rounded-lg bg-gold text-on-gold font-bold text-xs">Reset Date Range</button>
        </div>
        <div id="st-denied" class="hidden bg-surface-card border border-error/40 rounded-xl p-10 text-center flex flex-col items-center gap-3">
          <span class="material-symbols-outlined text-error text-[40px]" aria-hidden="true">gpp_bad</span>
          <h2 class="font-headline text-lg font-bold text-navy">Access Denied</h2>
          <p class="text-sm text-on-surface-variant">Your role does not have permission to view this module. Contact the store Owner for access.</p>
          <button type="button" class="restore-dash min-h-[44px] px-5 rounded-lg bg-navy text-on-navy font-bold text-xs">Return to Dashboard</button>
        </div>
        <div id="st-expired" class="hidden bg-surface-card border border-warning/40 rounded-xl p-10 text-center flex flex-col items-center gap-3">
          <span class="material-symbols-outlined text-warning text-[40px]" aria-hidden="true">lock_clock</span>
          <h2 class="font-headline text-lg font-bold text-navy">Session Expired</h2>
          <p class="text-sm text-on-surface-variant">For your security, your admin session timed out. Sign in again to continue.</p>
          <button type="button" id="go-login-btn" class="min-h-[44px] px-5 rounded-lg bg-gold text-on-gold font-bold text-xs">Sign In Again</button>
        </div>
        <div id="st-error" class="hidden bg-surface-card border border-error/40 rounded-xl p-10 text-center flex flex-col items-center gap-3">
          <span class="material-symbols-outlined text-error text-[40px]" aria-hidden="true">cloud_off</span>
          <h2 class="font-headline text-lg font-bold text-navy">Network Error</h2>
          <p class="text-sm text-on-surface-variant">Unable to load dashboard aggregates from the server.</p>
          <button type="button" class="restore-dash min-h-[44px] px-5 rounded-lg bg-navy text-on-navy font-bold text-xs">Retry</button>
        </div>
      </section>

      <!-- MAIN DASHBOARD CONTENT -->
      <main id="dash-main" class="p-6 flex flex-col gap-6">

        <!-- Partial Data Unavailable Banner -->
        <div id="partial-banner" class="hidden bg-warning-soft border border-warning/40 rounded-xl px-4 py-3 flex items-center justify-between text-xs text-warning font-semibold">
          <span>Partial data unavailable: Payment gateway metrics are temporarily unreachable. Showing “Unavailable” instead of zero values.</span>
          <button type="button" class="restore-dash underline font-bold">Retry Sync</button>
        </div>

        <!-- 1. Heading & Date Range Controls -->
        <section id="top" class="flex flex-wrap items-center justify-between gap-4">
          <div>
            <h1 class="font-headline text-2xl font-bold text-navy">Dashboard Overview</h1>
            <p class="text-sm text-on-surface-variant">Monitor your store performance and manage daily business operations. <span class="text-xs ml-2">06 Dec 2026 • Last refresh: 12:34 AM</span></p>
          </div>
          <div class="flex flex-wrap items-center gap-2">
            <select aria-label="Date range" class="min-h-[44px] rounded-lg border border-outline-variant bg-surface-card px-3 text-xs font-semibold text-navy">
              <option>Last 30 Days</option>
              <option>Today</option>
              <option>Yesterday</option>
              <option>Last 7 Days</option>
              <option>This Month</option>
              <option>Last Month</option>
              <option>This Year</option>
              <option>Custom</option>
            </select>
            <button type="button" class="min-h-[44px] px-3.5 rounded-lg border border-outline-variant bg-surface-card text-navy text-xs font-semibold inline-flex items-center gap-1.5 hover:bg-surface">
              <span class="material-symbols-outlined text-[17px]" aria-hidden="true">refresh</span>
              <span>Refresh</span>
            </button>
            <button type="button" class="owner-only min-h-[44px] px-3.5 rounded-lg border border-outline-variant bg-surface-card text-navy text-xs font-semibold inline-flex items-center gap-1.5 hover:bg-surface">
              <span class="material-symbols-outlined text-[17px]" aria-hidden="true">download</span>
              <span>Export CSV</span>
            </button>
            <button type="button" class="owner-only min-h-[44px] px-3.5 rounded-lg bg-gold text-on-gold text-xs font-bold inline-flex items-center gap-1.5">
              <span class="material-symbols-outlined text-[17px]" aria-hidden="true">picture_as_pdf</span>
              <span>Export PDF</span>
            </button>
          </div>
        </section>

        <!-- 2. Eight KPI Cards (4 per row) -->
        <section class="grid grid-cols-4 gap-4">
          <div class="owner-only bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm flex flex-col gap-2">
            <div class="flex items-center justify-between"><span class="text-xs font-semibold text-on-surface-variant">Gross Sales</span><span class="material-symbols-outlined text-navy text-[20px]" aria-hidden="true">currency_rupee</span></div>
            <p class="font-headline text-2xl font-bold text-navy tabular-nums kpi-val" data-normal="₹4,82,450">₹4,82,450</p>
            <div class="flex items-center justify-between text-xs"><span class="text-success font-semibold">+12.4% vs prev</span><a href="#payment-overview" class="text-info font-semibold hover:underline">View</a></div>
          </div>
          <div class="owner-only bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm flex flex-col gap-2">
            <div class="flex items-center justify-between"><span class="text-xs font-semibold text-on-surface-variant">Net Sales</span><span class="material-symbols-outlined text-success text-[20px]" aria-hidden="true">trending_up</span></div>
            <p class="font-headline text-2xl font-bold text-navy tabular-nums kpi-val" data-normal="₹4,46,200">₹4,46,200</p>
            <div class="flex items-center justify-between text-xs"><span class="text-success font-semibold">+11.8% vs prev</span><a href="#payment-overview" class="text-info font-semibold hover:underline">View</a></div>
          </div>
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm flex flex-col gap-2">
            <div class="flex items-center justify-between"><span class="text-xs font-semibold text-on-surface-variant">Total Orders</span><span class="material-symbols-outlined text-info text-[20px]" aria-hidden="true">shopping_bag</span></div>
            <p class="font-headline text-2xl font-bold text-navy tabular-nums">342</p>
            <div class="flex items-center justify-between text-xs"><span class="text-success font-semibold">+8.2% vs prev</span><a href="#recent-orders" class="text-info font-semibold hover:underline">View</a></div>
          </div>
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm flex flex-col gap-2">
            <div class="flex items-center justify-between"><span class="text-xs font-semibold text-on-surface-variant">Pending Orders</span><span class="material-symbols-outlined text-warning text-[20px]" aria-hidden="true">pending_actions</span></div>
            <p class="font-headline text-2xl font-bold text-navy tabular-nums">24</p>
            <div class="flex items-center justify-between text-xs"><span class="text-warning font-semibold">Needs dispatch</span><a href="#recent-orders" class="text-info font-semibold hover:underline">Manage</a></div>
          </div>
          <div class="owner-only bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm flex flex-col gap-2">
            <div class="flex items-center justify-between"><span class="text-xs font-semibold text-on-surface-variant">Average Order Value</span><span class="material-symbols-outlined text-gold-dark text-[20px]" aria-hidden="true">analytics</span></div>
            <p class="font-headline text-2xl font-bold text-navy tabular-nums">₹1,305</p>
            <div class="flex items-center justify-between text-xs"><span class="text-success font-semibold">+3.4% vs prev</span><a href="#sales-charts" class="text-info font-semibold hover:underline">View</a></div>
          </div>
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm flex flex-col gap-2">
            <div class="flex items-center justify-between"><span class="text-xs font-semibold text-on-surface-variant">New Customers</span><span class="material-symbols-outlined text-info text-[20px]" aria-hidden="true">person_add</span></div>
            <p class="font-headline text-2xl font-bold text-navy tabular-nums">68</p>
            <div class="flex items-center justify-between text-xs"><span class="text-success font-semibold">+14.5% vs prev</span><a href="#customer-overview" class="text-info font-semibold hover:underline">View</a></div>
          </div>
          <div class="owner-only bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm flex flex-col gap-2">
            <div class="flex items-center justify-between"><span class="text-xs font-semibold text-on-surface-variant">Refund Amount</span><span class="material-symbols-outlined text-error text-[20px]" aria-hidden="true">assignment_return</span></div>
            <p class="font-headline text-2xl font-bold text-navy tabular-nums kpi-val" data-normal="₹12,450">₹12,450</p>
            <div class="flex items-center justify-between text-xs"><span class="text-success font-semibold">-4.2% vs prev</span><a href="#support-summary" class="text-info font-semibold hover:underline">View</a></div>
          </div>
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm flex flex-col gap-2">
            <div class="flex items-center justify-between"><span class="text-xs font-semibold text-on-surface-variant">Low Stock Products</span><span class="material-symbols-outlined text-error text-[20px]" aria-hidden="true">warning</span></div>
            <p class="font-headline text-2xl font-bold text-error tabular-nums">11</p>
            <div class="flex items-center justify-between text-xs"><span class="text-error font-semibold">3 out of stock</span><a href="#inventory-alerts" class="text-info font-semibold hover:underline">Restock</a></div>
          </div>
        </section>

        <!-- 3. Quick Actions -->
        <section class="bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm flex flex-col gap-3">
          <h2 class="font-headline text-sm font-bold text-navy uppercase tracking-wide">Quick Actions</h2>
          <div class="flex flex-wrap gap-2 text-xs">
            <button type="button" class="min-h-[44px] px-3.5 rounded-lg bg-gold text-on-gold font-bold inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-[17px]" aria-hidden="true">add</span>Add Product</button>
            <button type="button" class="min-h-[44px] px-3.5 rounded-lg border border-navy text-navy font-semibold inline-flex items-center gap-1.5 hover:bg-surface">Add Category</button>
            <button type="button" class="min-h-[44px] px-3.5 rounded-lg border border-navy text-navy font-semibold inline-flex items-center gap-1.5 hover:bg-surface">Create Order</button>
            <button type="button" class="min-h-[44px] px-3.5 rounded-lg border border-outline-variant text-navy font-semibold inline-flex items-center gap-1.5 hover:bg-surface">Update Inventory</button>
            <button type="button" class="min-h-[44px] px-3.5 rounded-lg border border-outline-variant text-navy font-semibold inline-flex items-center gap-1.5 hover:bg-surface"><span class="material-symbols-outlined text-[17px]" aria-hidden="true">qr_code_scanner</span>Scan QR</button>
            <button type="button" class="min-h-[44px] px-3.5 rounded-lg border border-outline-variant text-navy font-semibold inline-flex items-center gap-1.5 hover:bg-surface">Add Delivery Staff</button>
            <button type="button" class="owner-only min-h-[44px] px-3.5 rounded-lg border border-outline-variant text-navy font-semibold inline-flex items-center gap-1.5 hover:bg-surface">Create Coupon</button>
            <button type="button" class="owner-only min-h-[44px] px-3.5 rounded-lg border border-outline-variant text-navy font-semibold inline-flex items-center gap-1.5 hover:bg-surface">Add Banner</button>
            <button type="button" class="min-h-[44px] px-3.5 rounded-lg border border-outline-variant text-navy font-semibold inline-flex items-center gap-1.5 hover:bg-surface">View Bulk Enquiries</button>
            <button type="button" class="min-h-[44px] px-3.5 rounded-lg border border-outline-variant text-navy font-semibold inline-flex items-center gap-1.5 hover:bg-surface">Manage Tickets</button>
          </div>
        </section>

        <!-- 4. Sales Overview Line Chart + Order Status Doughnut -->
        <section id="sales-charts" class="grid grid-cols-12 gap-4">
          <div class="owner-only col-span-8 bg-surface-card border border-outline-variant rounded-xl p-5 shadow-sm flex flex-col gap-4">
            <div class="flex items-center justify-between">
              <div>
                <h2 class="font-headline text-base font-bold text-navy">Sales Overview</h2>
                <p class="text-xs text-on-surface-variant">Gross, Net, and Refunds (Pending/failed payments excluded)</p>
              </div>
              <div class="inline-flex rounded-lg bg-surface p-1 border border-outline-variant text-xs">
                <button type="button" class="px-2.5 py-1 rounded bg-navy text-on-navy font-semibold">Daily</button>
                <button type="button" class="px-2.5 py-1 rounded text-navy font-semibold">Weekly</button>
                <button type="button" class="px-2.5 py-1 rounded text-navy font-semibold">Monthly</button>
              </div>
            </div>
            <svg viewBox="0 0 600 180" class="w-full h-44" aria-label="Sales Overview Line Chart">
              <line x1="40" y1="20" x2="40" y2="150" stroke="#E2E8F0" stroke-width="1"></line>
              <line x1="40" y1="150" x2="580" y2="150" stroke="#E2E8F0" stroke-width="1"></line>
              <polyline fill="none" stroke="#0B1F3A" stroke-width="2.5" points="40,120 130,105 220,90 310,95 400,60 490,48 580,32"></polyline>
              <polyline fill="none" stroke="#15803D" stroke-width="2.5" points="40,128 130,115 220,102 310,106 400,72 490,62 580,45"></polyline>
              <polyline fill="none" stroke="#D93025" stroke-width="2" stroke-dasharray="4,3" points="40,145 130,142 220,144 310,138 400,142 490,140 580,143"></polyline>
            </svg>
            <div class="flex items-center gap-5 text-xs">
              <span class="inline-flex items-center gap-1.5 font-semibold text-navy"><span class="w-3 h-1 bg-navy inline-block"></span>Gross Sales</span>
              <span class="inline-flex items-center gap-1.5 font-semibold text-success"><span class="w-3 h-1 bg-success inline-block"></span>Net Sales</span>
              <span class="inline-flex items-center gap-1.5 font-semibold text-error"><span class="w-3 h-1 bg-error inline-block"></span>Refunds</span>
            </div>
          </div>

          <div class="col-span-4 bg-surface-card border border-outline-variant rounded-xl p-5 shadow-sm flex flex-col gap-3">
            <h2 class="font-headline text-base font-bold text-navy">Order Status</h2>
            <div class="flex items-center gap-4">
              <svg viewBox="0 0 120 120" class="w-28 h-28 shrink-0" aria-label="Order Status Doughnut">
                <circle cx="60" cy="60" r="44" fill="none" stroke="#E2E8F0" stroke-width="16"></circle>
                <circle cx="60" cy="60" r="44" fill="none" stroke="#15803D" stroke-width="16" stroke-dasharray="160 276" transform="rotate(-90 60 60)"></circle>
                <circle cx="60" cy="60" r="44" fill="none" stroke="#2563EB" stroke-width="16" stroke-dasharray="60 276" stroke-dashoffset="-160" transform="rotate(-90 60 60)"></circle>
                <circle cx="60" cy="60" r="44" fill="none" stroke="#C9A227" stroke-width="16" stroke-dasharray="36 276" stroke-dashoffset="-220" transform="rotate(-90 60 60)"></circle>
                <text x="60" y="64" text-anchor="middle" font-size="14" font-weight="700" fill="#0B1F3A">342</text>
              </svg>
              <div class="grid grid-cols-1 gap-1 text-xs">
                <span class="text-navy font-medium">Delivered: <strong>204</strong></span>
                <span class="text-info font-medium">Shipped / OFD: <strong>58</strong></span>
                <span class="text-warning font-medium">Pending / Processing: <strong>44</strong></span>
                <span class="text-navy font-medium">Confirmed / Packed: <strong>26</strong></span>
                <span class="text-error font-medium">Cancelled: <strong>10</strong></span>
              </div>
            </div>
          </div>
        </section>

        <!-- 5. Payment Overview -->
        <section id="payment-overview" class="owner-only bg-surface-card border border-outline-variant rounded-xl p-5 shadow-sm flex flex-col gap-3">
          <div class="flex items-center justify-between">
            <h2 class="font-headline text-base font-bold text-navy">Payment Overview</h2>
            <span class="text-xs text-on-surface-variant">Masked gateway references only</span>
          </div>
          <div class="grid grid-cols-4 gap-3 text-xs">
            <div class="p-3 rounded-lg bg-surface border border-outline-variant"><span class="text-on-surface-variant block">Online Collected (Razorpay)</span><strong class="text-base text-navy kpi-val" data-normal="₹3,64,800">₹3,64,800</strong><span class="block text-success mt-0.5">UPI: ₹2.4L • Cards/NB: ₹1.24L</span></div>
            <div class="p-3 rounded-lg bg-surface border border-outline-variant"><span class="text-on-surface-variant block">COD Collected / Outstanding</span><strong class="text-base text-navy kpi-val" data-normal="₹81,400 / ₹18,450">₹81,400 / ₹18,450</strong><span class="block text-warning mt-0.5">Deposit pending</span></div>
            <div class="p-3 rounded-lg bg-surface border border-outline-variant"><span class="text-on-surface-variant block">Pending Online / Failed</span><strong class="text-base text-navy">₹9,200 / ₹6,150</strong><span class="block text-error-dark mt-0.5">Excluded from revenue</span></div>
            <div class="p-3 rounded-lg bg-surface border border-outline-variant"><span class="text-on-surface-variant block">Refunds &amp; Unreconciled</span><strong class="text-base text-navy">₹12,450 / 2</strong><span class="block text-info mt-0.5">1 refund pending</span></div>
          </div>
        </section>

        <!-- 6. Recent Orders Table -->
        <section id="recent-orders" class="bg-surface-card border border-outline-variant rounded-xl p-5 shadow-sm flex flex-col gap-3">
          <div class="flex items-center justify-between">
            <h2 class="font-headline text-base font-bold text-navy">Recent Orders</h2>
            <a href="#recent-orders" class="text-xs font-bold text-info hover:underline">View All Orders</a>
          </div>
          <div class="overflow-x-auto border border-outline-variant rounded-lg">
            <table class="w-full text-left text-xs">
              <thead class="bg-navy text-on-navy">
                <tr>
                  <th class="px-3 py-2.5">Order ID</th>
                  <th class="px-3 py-2.5">Customer</th>
                  <th class="px-3 py-2.5">Date</th>
                  <th class="px-3 py-2.5">Items</th>
                  <th class="px-3 py-2.5">Amount</th>
                  <th class="px-3 py-2.5">Payment</th>
                  <th class="px-3 py-2.5">Status</th>
                  <th class="px-3 py-2.5">Delivery Staff</th>
                  <th class="px-3 py-2.5">Actions</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline-variant">
                <tr>
                  <td class="px-3 py-2.5 font-bold text-navy">#RR-8492</td>
                  <td class="px-3 py-2.5">Cdr. Vikram Singh</td>
                  <td class="px-3 py-2.5">06 Dec</td>
                  <td class="px-3 py-2.5">3</td>
                  <td class="px-3 py-2.5 font-semibold">₹2,450</td>
                  <td class="px-3 py-2.5"><span class="px-2 py-0.5 rounded bg-success-soft text-success font-semibold">UPI Paid</span></td>
                  <td class="px-3 py-2.5"><span class="px-2 py-0.5 rounded bg-info-soft text-info-dark font-semibold">Out for Delivery</span></td>
                  <td class="px-3 py-2.5">Amit Kumar</td>
                  <td class="px-3 py-2.5 text-info font-semibold">View • Invoice • QR</td>
                </tr>
                <tr class="bg-surface/50">
                  <td class="px-3 py-2.5 font-bold text-navy">#RR-8491</td>
                  <td class="px-3 py-2.5">Capt. R. Nair</td>
                  <td class="px-3 py-2.5">06 Dec</td>
                  <td class="px-3 py-2.5">2</td>
                  <td class="px-3 py-2.5 font-semibold">₹1,890</td>
                  <td class="px-3 py-2.5"><span class="px-2 py-0.5 rounded bg-warning-soft text-warning font-semibold">COD Pending</span></td>
                  <td class="px-3 py-2.5"><span class="px-2 py-0.5 rounded bg-gold-soft text-gold-dark font-semibold">Packed</span></td>
                  <td class="px-3 py-2.5">Suresh Yadav</td>
                  <td class="px-3 py-2.5 text-info font-semibold">View • Update • QR</td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>

        <!-- 7. Delivery Overview & 8. Inventory Alerts -->
        <section class="grid grid-cols-12 gap-4">
          <div id="delivery-overview" class="col-span-5 bg-surface-card border border-outline-variant rounded-xl p-5 shadow-sm flex flex-col gap-3">
            <h2 class="font-headline text-base font-bold text-navy">Delivery Overview</h2>
            <div class="grid grid-cols-2 gap-2 text-xs">
              <div class="p-2.5 rounded-lg bg-surface border border-outline-variant"><span class="text-on-surface-variant block">Staff on Duty</span><strong class="text-lg text-navy">6</strong></div>
              <div class="p-2.5 rounded-lg bg-surface border border-outline-variant"><span class="text-on-surface-variant block">Out for Delivery</span><strong class="text-lg text-info">18</strong></div>
              <div class="p-2.5 rounded-lg bg-surface border border-outline-variant"><span class="text-on-surface-variant block">Delivered Today</span><strong class="text-lg text-success">29</strong></div>
              <div class="p-2.5 rounded-lg bg-surface border border-outline-variant"><span class="text-on-surface-variant block">COD Pending Deposit</span><strong class="text-lg text-warning">₹18,450</strong></div>
            </div>
            <div class="text-xs divide-y divide-outline-variant border-t border-outline-variant pt-2">
              <div class="py-1.5 flex justify-between"><span>Amit Kumar</span><span class="font-semibold text-navy">7 assigned</span></div>
              <div class="py-1.5 flex justify-between"><span>Suresh Yadav</span><span class="font-semibold text-navy">6 assigned</span></div>
              <div class="py-1.5 flex justify-between"><span>Ravi Verma</span><span class="font-semibold text-navy">5 assigned</span></div>
            </div>
          </div>

          <div id="inventory-alerts" class="col-span-7 bg-surface-card border border-outline-variant rounded-xl p-5 shadow-sm flex flex-col gap-3">
            <div class="flex items-center justify-between">
              <h2 class="font-headline text-base font-bold text-navy">Inventory Alerts</h2>
              <button type="button" class="min-h-8 px-3 rounded-lg bg-navy text-on-navy text-xs font-semibold">Manage Stock</button>
            </div>
            <div class="divide-y divide-outline-variant text-xs">
              <div class="py-2 flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5"><img src="https://lh3.googleusercontent.com/aida/ALJJyrBaVurEUrccfKO2FGyyzG-kOqotxvs9SooCngNMa2cSHZ3jy6CS-DGPl4ABarDktY1fgQ35ObDcsdJNiCWIG_JHuEOR-UytrhO5xcmcIyhaYnlIcvjfqQEO-LvbAKrpNpGEzWeuJZiZsA7XbDfSsKlgDcRnj_VCyqs68fgQ1H3C493wv7_V1RnNu6Xn8NBY_hQ8KKSRFKji7MVmQMWPpV48NhJk7U7kDW6lUAsBbjB4-e-cW-tA0qMPkBN4GZI" alt="Peak Cap" class="w-9 h-9 rounded object-cover"><div><strong class="text-navy block">Indian Navy Officer Peak Cap</strong><span class="text-on-surface-variant">SKU: RR-CAP-57 • Size 57</span></div></div>
                <span class="font-semibold text-error">3 left (Min 10)</span>
                <span class="px-2 py-0.5 rounded bg-warning-soft text-warning font-semibold">Low Stock</span>
              </div>
              <div class="py-2 flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5"><img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Epaulettes" class="w-9 h-9 rounded object-cover"><div><strong class="text-navy block">Commander Gold Lace Epaulettes</strong><span class="text-on-surface-variant">SKU: RR-EP-CDR • Standard</span></div></div>
                <span class="font-semibold text-error">0 left (Reserved: 4)</span>
                <span class="px-2 py-0.5 rounded bg-error-soft text-error-dark font-semibold">Out of Stock</span>
              </div>
            </div>
          </div>
        </section>

        <!-- 9. Top Selling Products + Sales by Category -->
        <section id="top-products" class="grid grid-cols-12 gap-4">
          <div class="col-span-7 bg-surface-card border border-outline-variant rounded-xl p-5 shadow-sm flex flex-col gap-3">
            <h2 class="font-headline text-base font-bold text-navy">Top Selling Products</h2>
            <div class="divide-y divide-outline-variant text-xs">
              <div class="py-2 flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5"><img src="https://lh3.googleusercontent.com/aida/ALJJyrB652duY89vQ_9nfeC2938IvQYrVocKJL8ahHO3zoY_rsK9RWU1BgvkPgYYupbruxinRhf8JmByHDHT6xUR0z1mTgDuyNdNDshTE5P6rDs7F9X9DR78QHVYBHzzXnhkhFgH2wq4A-uapKEPZMtU1jPQF9APjsl2ZdmdSU5FQgapRcj2nTaFsluDNatID7ZKeGwJTXemNi7GzdC_DArUutk0wwXtJUavcNpclWCljWHVnP1Eif7P5elV" alt="Epaulettes" class="w-9 h-9 rounded object-cover"><div><strong class="text-navy block">Gold Lace Epaulettes</strong><span class="text-on-surface-variant">Epaulettes</span></div></div>
                <span>84 units</span><span class="font-bold text-navy owner-only">₹1,04,160</span><span class="text-success font-semibold">42 in stock</span>
              </div>
              <div class="py-2 flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5"><img src="https://lh3.googleusercontent.com/aida/ALJJyrAz-O-UCmhiihkUrRzmLYB7gtYFpVb_SN2DUnE-tr6-rlJMoDtvKBdpfxNwL-DJ2cAWfumPRJ7UCrAR8kOVMvf8WXltORUclKWALeyElRoosQpE8Ocs1JR5uj0cRyNjat_z22FAzDU0C7Iiz2tudueXs-xdDvCZJFhcqsjWnSRvUPLMb43Bglt48jNTsj28F_-LcukkBZVLRs1G80_Svn6VGVu92Fyv-5lODpWu0l3-0JhBsdrSUHG4nHk" alt="Oxford Shoes" class="w-9 h-9 rounded object-cover"><div><strong class="text-navy block">Uniform Black Oxford Shoes</strong><span class="text-on-surface-variant">Footwear</span></div></div>
                <span>62 units</span><span class="font-bold text-navy owner-only">₹1,48,800</span><span class="text-success font-semibold">28 in stock</span>
              </div>
            </div>
          </div>
          <div class="owner-only col-span-5 bg-surface-card border border-outline-variant rounded-xl p-5 shadow-sm flex flex-col gap-2.5 text-xs">
            <h2 class="font-headline text-base font-bold text-navy">Sales by Category</h2>
            <div><div class="flex justify-between mb-1"><span>Uniforms</span><strong>₹1,42,000</strong></div><div class="h-2 bg-surface rounded-full"><div class="h-2 bg-navy rounded-full w-4/5"></div></div></div>
            <div><div class="flex justify-between mb-1"><span>Epaulettes &amp; Badges</span><strong>₹1,18,500</strong></div><div class="h-2 bg-surface rounded-full"><div class="h-2 bg-gold rounded-full w-2/3"></div></div></div>
            <div><div class="flex justify-between mb-1"><span>Caps &amp; Berets</span><strong>₹94,200</strong></div><div class="h-2 bg-surface rounded-full"><div class="h-2 bg-info rounded-full w-1/2"></div></div></div>
            <div><div class="flex justify-between mb-1"><span>Shoes &amp; Belts</span><strong>₹91,500</strong></div><div class="h-2 bg-surface rounded-full"><div class="h-2 bg-success rounded-full w-1/2"></div></div></div>
          </div>
        </section>

        <!-- 10. Bulk Enquiries, Support & Returns + 11. Customers & Reviews + 12. Marketing -->
        <section id="support-summary" class="grid grid-cols-3 gap-4 text-xs">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm flex flex-col gap-2">
            <h2 class="font-headline text-sm font-bold text-navy">Bulk Enquiries &amp; Returns</h2>
            <p class="text-on-surface-variant">Enquiries: New (4) • Review (2) • Quote Sent (3) • Converted (5)</p>
            <p class="text-on-surface-variant">Returns: Requested (3) • Approved (2) • Pickup (1) • Refunded (4)</p>
          </div>
          <div id="customer-overview" class="bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm flex flex-col gap-2">
            <h2 class="font-headline text-sm font-bold text-navy">Support, Customers &amp; Reviews</h2>
            <p class="text-on-surface-variant">Tickets: Open (6) • Awaiting (3) • Urgent (1) • Unassigned (2)</p>
            <p class="text-on-surface-variant">Customers: 1,420 total • Reviews: 4.8★ (8 pending)</p>
          </div>
          <div id="marketing-overview" class="owner-only bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm flex flex-col gap-2">
            <h2 class="font-headline text-sm font-bold text-navy">Marketing Overview</h2>
            <p class="text-on-surface-variant">Active Coupons: 4 • Active Offers: 3 • Redemptions: 92</p>
            <p class="text-on-surface-variant">Expiring Offers: 1 (2 days) • Active Banners: 3</p>
          </div>
        </section>

        <!-- 13. Notifications, 14. Audit Timeline, 15. System Health & Security, 16. Settings -->
        <section class="grid grid-cols-12 gap-4 text-xs">
          <div id="notifications-panel" class="col-span-4 bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm flex flex-col gap-2">
            <div class="flex items-center justify-between"><h2 class="font-headline text-sm font-bold text-navy">Notifications</h2><button type="button" class="text-info font-semibold">Mark All as Read</button></div>
            <div class="p-2 rounded bg-surface">New Order #RR-8492 • Payment received</div>
            <div class="p-2 rounded bg-error-soft/50 text-error-dark font-medium">Low stock alert: Peak Cap (57)</div>
            <div class="p-2 rounded bg-surface">New Bulk Enquiry • Return request #RET-104</div>
          </div>

          <div id="audit-timeline" class="owner-only col-span-4 bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm flex flex-col gap-2">
            <div class="flex items-center justify-between"><h2 class="font-headline text-sm font-bold text-navy">Recent Admin Activity</h2><a href="#audit-timeline" class="text-info font-semibold">View Audit Logs</a></div>
            <div class="py-1 border-b border-outline-variant"><strong>R. Sharma</strong> updated Order #RR-8491 • 10m ago</div>
            <div class="py-1 border-b border-outline-variant"><strong>A. Mehta</strong> adjusted SKU RR-CAP-57 • 45m ago</div>
            <div class="py-1"><strong>R. Sharma</strong> exported GST Invoice batch • 2h ago</div>
          </div>

          <div id="system-health" class="owner-only col-span-4 bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm flex flex-col gap-2">
            <h2 class="font-headline text-sm font-bold text-navy">System Health &amp; Security</h2>
            <div class="flex justify-between"><span>Website &amp; DB</span><span class="text-success font-bold">Operational</span></div>
            <div class="flex justify-between"><span>Razorpay &amp; Webhook</span><span class="text-success font-bold">Operational</span></div>
            <div class="flex justify-between"><span>SMTP Email &amp; Backup</span><span class="text-warning font-bold">Warning (12h ago)</span></div>
            <div class="flex justify-between"><span>Failed Logins (24h)</span><span class="text-navy font-bold">1 • 2 Active Sessions</span></div>
            <div id="settings-preview" class="pt-2 border-t border-outline-variant flex items-center justify-between">
              <span class="text-on-surface-variant">GSTIN, Razorpay, SMTP, Shipping</span>
              <a href="#settings-preview" class="text-info font-bold underline">Business Settings</a>
            </div>
          </div>
        </section>

      </main>
    </div>
  </div>

  <!-- SEPARATE ADMIN LOGIN SCREEN PREVIEW (Desktop) -->
  <section id="admin-login-screen" class="hidden min-h-[1024px] bg-surface flex items-center justify-center p-6" data-stitch-vh="min-h-[1024px]===min-h-screen">
    <div class="bg-surface-card border border-outline-variant rounded-2xl shadow-lg max-w-md w-full p-8 flex flex-col gap-5">
      <div class="flex items-center justify-between border-b border-outline-variant pb-4">
        <div class="flex items-center gap-3">
          <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-10 w-auto object-contain rounded">
          <div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-gold-dark block">Admin Portal</span>
            <h1 class="font-headline text-lg font-bold text-navy">Administrator Sign In</h1>
          </div>
        </div>
        <button type="button" class="restore-dash text-xs font-semibold text-info underline">Back to Dashboard</button>
      </div>

      <!-- Step 1: Email & Password -->
      <div id="login-step-1" class="flex flex-col gap-3 text-xs">
        <div class="flex flex-col gap-1">
          <label for="adm-email" class="font-semibold text-navy">Admin Email</label>
          <input id="adm-email" type="email" value="admin@rrenterprises.in" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
        </div>
        <div class="flex flex-col gap-1">
          <label for="adm-pass" class="font-semibold text-navy">Password</label>
          <input id="adm-pass" type="password" value="••••••••••••" class="min-h-[44px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
        </div>
        <button type="button" id="to-otp-btn" class="min-h-[44px] rounded-lg bg-gold text-on-gold font-title text-sm font-bold mt-1">Continue to Email OTP</button>
      </div>

      <!-- Step 2: 6-Box Email OTP -->
      <div id="login-step-2" class="hidden flex flex-col gap-3 text-xs">
        <p class="text-on-surface-variant">Enter the 6-digit OTP sent to <strong>admin@rrenterprises.in</strong>.</p>
        <div class="grid grid-cols-6 gap-2">
          <input type="text" maxlength="1" value="4" aria-label="OTP 1" class="min-h-[44px] text-center font-bold text-base rounded-lg border border-outline-variant text-navy">
          <input type="text" maxlength="1" value="8" aria-label="OTP 2" class="min-h-[44px] text-center font-bold text-base rounded-lg border border-outline-variant text-navy">
          <input type="text" maxlength="1" value="2" aria-label="OTP 3" class="min-h-[44px] text-center font-bold text-base rounded-lg border border-outline-variant text-navy">
          <input type="text" maxlength="1" value="9" aria-label="OTP 4" class="min-h-[44px] text-center font-bold text-base rounded-lg border border-outline-variant text-navy">
          <input type="text" maxlength="1" value="1" aria-label="OTP 5" class="min-h-[44px] text-center font-bold text-base rounded-lg border border-outline-variant text-navy">
          <input type="text" maxlength="1" value="6" aria-label="OTP 6" class="min-h-[44px] text-center font-bold text-base rounded-lg border border-outline-variant text-navy">
        </div>
        <div class="flex items-center justify-between">
          <span class="text-warning font-semibold">Attempts remaining: 2 of 3</span>
          <span class="text-on-surface-variant">Resend in 30s</span>
        </div>
        <div class="p-2.5 rounded-lg bg-error-soft text-error font-semibold">
          Locked state preview: Too many attempts. Try again in 15 minutes (14:59).
        </div>
        <button type="button" class="restore-dash min-h-[44px] rounded-lg bg-gold text-on-gold font-title text-sm font-bold">Verify &amp; Enter Dashboard</button>
      </div>
    </div>
  </section>

  <script>
    (function () {
      const sb = document.getElementById('admin-sidebar');
      document.getElementById('sidebar-toggle').addEventListener('click', () => sb.classList.toggle('is-collapsed'));

      const notifDd = document.getElementById('notif-dropdown');
      const profDd = document.getElementById('profile-dropdown');
      document.getElementById('notif-toggle').addEventListener('click', () => { notifDd.classList.toggle('hidden'); profDd.classList.add('hidden'); });
      document.getElementById('profile-toggle').addEventListener('click', () => { profDd.classList.toggle('hidden'); notifDd.classList.add('hidden'); });
      document.getElementById('dd-mark-all').addEventListener('click', () => { document.getElementById('notif-badge').textContent = '0'; notifDd.classList.add('hidden'); });

      // Role switcher
      document.querySelectorAll('.role-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
          const isStaff = btn.dataset.role === 'staff';
          document.querySelectorAll('.role-btn').forEach((b) => {
            const act = b === btn;
            b.classList.toggle('bg-navy', act);
            b.classList.toggle('text-on-navy', act);
            b.classList.toggle('bg-surface', !act);
            b.classList.toggle('text-navy', !act);
          });
          document.querySelectorAll('.owner-only').forEach((el) => el.classList.toggle('hidden', isStaff));
          document.getElementById('hdr-admin-name').textContent = isStaff ? 'A. Mehta' : 'Rajesh Sharma';
          document.getElementById('hdr-admin-role').textContent = isStaff ? 'Staff (Restricted)' : 'Owner';
        });
      });

      // State switcher
      const shell = document.getElementById('admin-shell');
      const loginScr = document.getElementById('admin-login-screen');
      const dashMain = document.getElementById('dash-main');
      const altBox = document.getElementById('alt-state-box');
      const partialBanner = document.getElementById('partial-banner');

      function setAState(s) {
        document.querySelectorAll('.astate-btn').forEach((b) => {
          const act = b.dataset.astate === s;
          b.classList.toggle('bg-gold', act);
          b.classList.toggle('text-on-gold', act);
        });
        if (s === 'login') {
          shell.classList.add('hidden');
          loginScr.classList.remove('hidden');
          return;
        }
        shell.classList.remove('hidden');
        loginScr.classList.add('hidden');
        const isDash = s === 'normal' || s === 'partial';
        dashMain.classList.toggle('hidden', !isDash);
        altBox.classList.toggle('hidden', isDash);
        partialBanner.classList.toggle('hidden', s !== 'partial');
        document.querySelectorAll('.kpi-val').forEach((k) => {
          k.textContent = s === 'partial' ? 'Unavailable' : k.dataset.normal;
        });
        ['loading', 'empty', 'denied', 'expired', 'error'].forEach((id) => {
          document.getElementById('st-' + id).classList.toggle('hidden', s !== id);
        });
      }

      document.querySelectorAll('.astate-btn').forEach((b) => b.addEventListener('click', () => setAState(b.dataset.astate)));
      document.querySelectorAll('.restore-dash').forEach((b) => b.addEventListener('click', () => setAState('normal')));
      document.getElementById('sb-logout-btn').addEventListener('click', () => setAState('login'));
      document.getElementById('dd-logout-btn').addEventListener('click', () => setAState('login'));
      document.getElementById('go-login-btn').addEventListener('click', () => setAState('login'));
      document.getElementById('to-otp-btn').addEventListener('click', () => {
        document.getElementById('login-step-1').classList.add('hidden');
        document.getElementById('login-step-2').classList.remove('hidden');
      });
    })();
  </script>


</body></html>