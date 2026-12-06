<?php $pageTitle = 'Customer Support &amp; Help Center — RR Enterprises'; ?>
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


    <main id="support-app" data-support-endpoint="api/support.php" class="flex-1 flex flex-col gap-8 pb-16">

      <!-- 1. Breadcrumb + Back to Account + View Switcher -->
      <section class="bg-surface-card border-b border-outline-variant py-3.5 px-6">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-4">
          <div class="flex items-center gap-4">
            <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs text-on-surface-variant">
              <a href="index.php" class="hover:text-navy">Home</a>
              <span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span>
              <span class="text-navy font-semibold" aria-current="page">Customer Support</span>
            </nav>
            <a href="account.php" class="inline-flex items-center gap-1 text-xs font-semibold text-navy hover:underline">
              <span class="material-symbols-outlined text-[15px]" aria-hidden="true">arrow_back</span>
              <span>Back to Account</span>
            </a>
          </div>

          <div class="flex flex-wrap items-center gap-1.5 text-xs" role="group" aria-label="Support view switcher">
            <span class="text-on-surface-variant font-medium mr-1">View:</span>
            <button type="button" data-sview="hub" class="s-view-btn px-3 py-1.5 rounded-lg bg-navy text-on-navy font-semibold">Help Center &amp; Tickets</button>
            <button type="button" data-sview="create" class="s-view-btn px-3 py-1.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold">Create Ticket</button>
            <button type="button" data-sview="detail" class="s-view-btn px-3 py-1.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold">Ticket Conversation</button>
            <button type="button" data-sview="guest" class="s-view-btn px-3 py-1.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold">Guest Track &amp; OTP</button>
            <button type="button" data-sview="states" class="s-view-btn px-3 py-1.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold">Empty &amp; Error States</button>
          </div>
        </div>
      </section>

      <!-- VIEW 1: HELP CENTER HERO + CATEGORIES + SELF-SERVICE + CONTACT + TICKET DASHBOARD + FAQ -->
      <div id="sview-hub" class="flex flex-col gap-8">

        <!-- 2. Help Center Hero -->
        <section class="px-6">
          <div class="max-w-7xl mx-auto bg-navy text-on-navy rounded-2xl p-8 lg:p-10 border border-gold/30 shadow-md grid grid-cols-12 gap-8 items-center">
            <div class="col-span-8 flex flex-col gap-4">
              <h1 class="font-headline text-3xl font-bold text-on-navy leading-tight">How Can We Help You?</h1>
              <p class="text-sm text-on-navy/85 max-w-xl">Find answers, track your requests and connect with our support team.</p>

              <!-- Public FAQ Search Bar -->
              <form action="#faq-section" class="flex items-center bg-surface-card rounded-xl px-3 py-1.5 max-w-2xl border border-gold/40">
                <span class="material-symbols-outlined text-on-surface-variant text-[20px] mr-2" aria-hidden="true">search</span>
                <input type="search" aria-label="Search public FAQs" placeholder="Search for help with orders, payments, returns and more..." class="w-full border-0 bg-transparent text-sm text-navy placeholder:text-on-surface-variant focus:ring-0 p-2">
                <button type="submit" class="min-h-[40px] px-4 rounded-lg bg-gold text-on-gold font-title text-xs font-bold shrink-0">Search FAQs</button>
              </form>

              <div class="flex flex-wrap items-center gap-3 pt-1">
                <button type="button" class="s-goto-create min-h-[48px] px-6 rounded-lg bg-gold text-on-gold font-title text-sm font-bold inline-flex items-center gap-2">
                  <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add_circle</span>
                  <span>Create Support Ticket</span>
                </button>
                <a href="#contact-cards-section" class="min-h-[48px] px-6 rounded-lg border border-gold text-gold font-title text-sm font-bold inline-flex items-center gap-2 hover:bg-navy-light">
                  <span>Contact Support</span>
                </a>
              </div>
            </div>

            <!-- Support Headset Illustration Block -->
            <div class="col-span-4 flex items-center justify-center">
              <div class="w-44 h-44 rounded-2xl bg-navy-light border border-gold/40 flex flex-col items-center justify-center gap-2 p-6 text-center">
                <span class="material-symbols-outlined text-gold text-[64px]" aria-hidden="true">support_agent</span>
                <span class="font-title text-xs font-semibold text-gold-soft">RR Enterprises Support Desk</span>
              </div>
            </div>
          </div>
        </section>

        <!-- 3. Eight Support Category Cards (4 Columns on Desktop) -->
        <section class="max-w-7xl mx-auto w-full px-6 flex flex-col gap-4">
          <h2 class="font-headline text-xl font-bold text-navy">Browse Help Topics</h2>
          <div class="grid grid-cols-4 gap-4">
            <a href="#faq-section" class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2 shadow-sm hover:border-gold">
              <span class="material-symbols-outlined text-navy text-[24px]" aria-hidden="true">local_shipping</span>
              <h3 class="font-title text-sm font-bold text-navy">Order and Delivery</h3>
              <p class="text-xs text-on-surface-variant flex-1">Dispatch status, courier tracking, and address updates.</p>
              <span class="text-xs font-bold text-navy underline">View Help</span>
            </a>
            <a href="#faq-section" class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2 shadow-sm hover:border-gold">
              <span class="material-symbols-outlined text-navy text-[24px]" aria-hidden="true">payments</span>
              <h3 class="font-title text-sm font-bold text-navy">Payment Issues</h3>
              <p class="text-xs text-on-surface-variant flex-1">Failed transactions, UPI holds, and invoice queries.</p>
              <span class="text-xs font-bold text-navy underline">View Help</span>
            </a>
            <a href="#faq-section" class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2 shadow-sm hover:border-gold">
              <span class="material-symbols-outlined text-navy text-[24px]" aria-hidden="true">assignment_return</span>
              <h3 class="font-title text-sm font-bold text-navy">Returns and Refunds</h3>
              <p class="text-xs text-on-surface-variant flex-1">Return eligibility, pickup scheduling, and refund timelines.</p>
              <span class="text-xs font-bold text-navy underline">View Help</span>
            </a>
            <a href="#faq-section" class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2 shadow-sm hover:border-gold">
              <span class="material-symbols-outlined text-navy text-[24px]" aria-hidden="true">badge</span>
              <h3 class="font-title text-sm font-bold text-navy">Product Information</h3>
              <p class="text-xs text-on-surface-variant flex-1">Sizing, rank specifications, backing types, and care.</p>
              <span class="text-xs font-bold text-navy underline">View Help</span>
            </a>
            <a href="#faq-section" class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2 shadow-sm hover:border-gold">
              <span class="material-symbols-outlined text-navy text-[24px]" aria-hidden="true">manage_accounts</span>
              <h3 class="font-title text-sm font-bold text-navy">Account and Login</h3>
              <p class="text-xs text-on-surface-variant flex-1">Email OTP sign-in, profile updates, and saved addresses.</p>
              <span class="text-xs font-bold text-navy underline">View Help</span>
            </a>
            <a href="bulk-order.php" class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2 shadow-sm hover:border-gold">
              <span class="material-symbols-outlined text-navy text-[24px]" aria-hidden="true">inventory_2</span>
              <h3 class="font-title text-sm font-bold text-navy">Bulk Orders</h3>
              <p class="text-xs text-on-surface-variant flex-1">Quotations, custom rank requests, and institutional orders.</p>
              <span class="text-xs font-bold text-navy underline">View Help</span>
            </a>
            <a href="#faq-section" class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2 shadow-sm hover:border-gold">
              <span class="material-symbols-outlined text-navy text-[24px]" aria-hidden="true">report_problem</span>
              <h3 class="font-title text-sm font-bold text-navy">Damaged or Incorrect Product</h3>
              <p class="text-xs text-on-surface-variant flex-1">Report transit damage, missing items, or wrong rank sent.</p>
              <span class="text-xs font-bold text-navy underline">View Help</span>
            </a>
            <a href="#faq-section" class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2 shadow-sm hover:border-gold">
              <span class="material-symbols-outlined text-navy text-[24px]" aria-hidden="true">help_outline</span>
              <h3 class="font-title text-sm font-bold text-navy">Other Enquiries</h3>
              <p class="text-xs text-on-surface-variant flex-1">General feedback, policy questions, or other assistance.</p>
              <span class="text-xs font-bold text-navy underline">View Help</span>
            </a>
          </div>
        </section>

        <!-- 4. Manage Your Requests + 5. Contact Cards -->
        <section id="contact-cards-section" class="max-w-7xl mx-auto w-full px-6 grid grid-cols-12 gap-6 items-start">
          <div class="col-span-7 bg-surface-card border border-outline-variant rounded-xl p-5 shadow-sm flex flex-col gap-3">
            <h2 class="font-headline text-base font-bold text-navy">Manage Your Requests</h2>
            <div class="grid grid-cols-3 gap-2.5 text-xs">
              <a href="track_order.php" class="min-h-[44px] px-3 py-2.5 rounded-lg border border-outline-variant bg-surface hover:border-gold font-semibold text-navy flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">local_shipping</span><span>Track My Order</span>
              </a>
              <a href="account.php" class="min-h-[44px] px-3 py-2.5 rounded-lg border border-outline-variant bg-surface hover:border-gold font-semibold text-navy flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">inventory_2</span><span>View My Orders</span>
              </a>
              <a href="account.php" class="min-h-[44px] px-3 py-2.5 rounded-lg border border-outline-variant bg-surface hover:border-gold font-semibold text-navy flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">assignment_return</span><span>Request a Return</span>
              </a>
              <a href="account.php" class="min-h-[44px] px-3 py-2.5 rounded-lg border border-outline-variant bg-surface hover:border-gold font-semibold text-navy flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">receipt_long</span><span>Download Invoice</span>
              </a>
              <a href="account.php" class="min-h-[44px] px-3 py-2.5 rounded-lg border border-outline-variant bg-surface hover:border-gold font-semibold text-navy flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">person</span><span>Manage My Account</span>
              </a>
              <a href="bulk-order.php" class="min-h-[44px] px-3 py-2.5 rounded-lg border border-outline-variant bg-surface hover:border-gold font-semibold text-navy flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">request_quote</span><span>Track Bulk Enquiry</span>
              </a>
            </div>
          </div>

          <div class="col-span-5 grid grid-cols-3 gap-3">
            <a href="mailto:support@rrenterprises.in" class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-1.5 shadow-sm hover:border-gold">
              <span class="material-symbols-outlined text-navy text-[22px]" aria-hidden="true">mail</span>
              <span class="font-title text-xs font-bold text-navy">Email Support</span>
              <span class="text-[11px] text-on-surface-variant break-all">support@rrenterprises.in</span>
            </a>
            <a href="https://wa.me/919999999999" target="_blank" rel="noopener noreferrer" class="bg-whatsapp text-on-whatsapp rounded-xl p-4 flex flex-col gap-1.5 shadow-sm hover:opacity-95">
              <span class="material-symbols-outlined text-[22px]" aria-hidden="true">chat</span>
              <span class="font-title text-xs font-bold">WhatsApp Support</span>
              <span class="text-[11px] text-on-whatsapp">Mon–Sat, 9:30 AM – 6:30 PM</span>
            </a>
            <a href="tel:+919999999999" class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-1.5 shadow-sm hover:border-gold">
              <span class="material-symbols-outlined text-navy text-[22px]" aria-hidden="true">call</span>
              <span class="font-title text-xs font-bold text-navy">Phone Support</span>
              <span class="text-[11px] text-on-surface-variant">+91 99999 99999</span>
            </a>
          </div>
        </section>

        <!-- 6. My Support Tickets Dashboard (Reusing Customer Account Sidebar) -->
        <section class="max-w-7xl mx-auto w-full px-6 grid grid-cols-12 gap-6 items-start">
          <!-- Account Sidebar -->
          <aside class="col-span-3 bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm flex flex-col gap-3">
            <div class="flex items-center gap-3 pb-3 border-b border-outline-variant">
              <div class="w-10 h-10 rounded-full bg-navy text-gold font-headline text-xs font-bold flex items-center justify-center shrink-0">RN</div>
              <div class="min-w-0">
                <p class="font-title text-xs font-bold text-navy truncate">Rajesh Nair</p>
                <p class="text-[11px] text-on-surface-variant truncate">rajesh.nair@example.in</p>
              </div>
            </div>
            <nav aria-label="Account Sections" class="flex flex-col gap-1 text-xs">
              <a href="account.php" class="flex items-center gap-2 px-3 py-2 min-h-[40px] rounded-lg text-navy hover:bg-surface font-medium"><span class="material-symbols-outlined text-[18px]">dashboard</span><span>Account Overview</span></a>
              <a href="account.php" class="flex items-center gap-2 px-3 py-2 min-h-[40px] rounded-lg text-navy hover:bg-surface font-medium"><span class="material-symbols-outlined text-[18px]">inventory_2</span><span>My Orders</span></a>
              <a href="wishlist.php" class="flex items-center gap-2 px-3 py-2 min-h-[40px] rounded-lg text-navy hover:bg-surface font-medium"><span class="material-symbols-outlined text-[18px]">favorite_border</span><span>Wishlist</span></a>
              <a href="support.php" aria-current="page" class="flex items-center gap-2 px-3 py-2 min-h-[40px] rounded-lg bg-navy text-on-navy font-semibold"><span class="material-symbols-outlined text-[18px] text-gold">support_agent</span><span>Customer Support</span></a>
            </nav>
          </aside>

          <!-- Ticket Dashboard -->
          <div class="col-span-9 flex flex-col gap-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
              <h2 class="font-headline text-xl font-bold text-navy">My Support Tickets</h2>
              <button type="button" class="s-goto-create min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-title text-xs font-bold inline-flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
                <span>Create New Ticket</span>
              </button>
            </div>

            <!-- Summary Cards -->
            <div class="grid grid-cols-4 gap-3">
              <div class="bg-surface-card border border-outline-variant rounded-xl p-3.5">
                <span class="text-[11px] text-on-surface-variant block">Total Tickets</span>
                <span class="font-headline text-xl font-bold text-navy tabular-nums">3</span>
              </div>
              <div class="bg-surface-card border border-outline-variant rounded-xl p-3.5">
                <span class="text-[11px] text-on-surface-variant block">Open</span>
                <span class="font-headline text-xl font-bold text-navy tabular-nums">1</span>
              </div>
              <div class="bg-surface-card border border-outline-variant rounded-xl p-3.5">
                <span class="text-[11px] text-on-surface-variant block">Awaiting Response</span>
                <span class="font-headline text-xl font-bold text-amber tabular-nums">1</span>
              </div>
              <div class="bg-surface-card border border-outline-variant rounded-xl p-3.5">
                <span class="text-[11px] text-on-surface-variant block">Resolved</span>
                <span class="font-headline text-xl font-bold text-rating-green tabular-nums">1</span>
              </div>
            </div>

            <!-- Search, Filters & Sort -->
            <div class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-wrap items-center gap-2.5 text-xs">
              <input type="search" aria-label="Search my tickets" placeholder="Search ticket ID or subject..." class="flex-1 min-w-[180px] min-h-[40px] rounded-lg border border-outline-variant px-3 text-xs text-navy">
              <select aria-label="Filter by status" class="min-h-[40px] rounded-lg border border-outline-variant px-2.5 text-xs text-navy">
                <option>All Statuses</option>
                <option>Open</option>
                <option>In Progress</option>
                <option>Awaiting Customer Response</option>
                <option>Awaiting Support Response</option>
                <option>Resolved</option>
                <option>Closed</option>
              </select>
              <select aria-label="Filter by category" class="min-h-[40px] rounded-lg border border-outline-variant px-2.5 text-xs text-navy">
                <option>All Categories</option>
                <option>Order and Delivery</option>
                <option>Payment Issues</option>
                <option>Returns and Refunds</option>
              </select>
              <select aria-label="Sort tickets" class="min-h-[40px] rounded-lg border border-outline-variant px-2.5 text-xs text-navy">
                <option>Sort: Latest Activity</option>
                <option>Newest First</option>
              </select>
            </div>

            <!-- Ticket Cards -->
            <div class="flex flex-col gap-3">
              <!-- Ticket 1: Awaiting Customer Response + Unread Dot -->
              <article class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-wrap items-center justify-between gap-4 shadow-sm">
                <div class="flex flex-col gap-1 min-w-0">
                  <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-gold shrink-0" aria-label="Unread reply"></span>
                    <span class="font-label text-xs font-bold text-navy tabular-nums">RR-SUP-2026-00125</span>
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-amber-soft text-amber text-[11px] font-bold">
                      <span class="material-symbols-outlined text-[13px]" aria-hidden="true">mark_chat_unread</span>
                      <span>Awaiting Customer Response</span>
                    </span>
                  </div>
                  <h3 class="font-title text-sm font-bold text-navy">Courier delivery rescheduled for Order #RR-2026-0841</h3>
                  <p class="text-[11px] text-on-surface-variant">Order and Delivery · Order #RR-2026-0841 · Created 04 Dec 2026 · Updated 06 Dec 2026</p>
                </div>
                <button type="button" class="s-goto-detail min-h-[44px] px-4 rounded-lg bg-navy text-on-navy text-xs font-bold shrink-0">View Ticket</button>
              </article>

              <!-- Ticket 2: In Progress -->
              <article class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-wrap items-center justify-between gap-4 shadow-sm">
                <div class="flex flex-col gap-1 min-w-0">
                  <div class="flex items-center gap-2">
                    <span class="font-label text-xs font-bold text-navy tabular-nums">RR-SUP-2026-00112</span>
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-gold-soft text-navy text-[11px] font-bold">
                      <span class="material-symbols-outlined text-[13px]" aria-hidden="true">pending</span>
                      <span>In Progress</span>
                    </span>
                  </div>
                  <h3 class="font-title text-sm font-bold text-navy">GST invoice correction for Merchant Navy Peak Cap</h3>
                  <p class="text-[11px] text-on-surface-variant">Payment Issues · Order #RR-2026-0790 · Created 28 Nov 2026 · Updated 02 Dec 2026</p>
                </div>
                <button type="button" class="s-goto-detail min-h-[44px] px-4 rounded-lg border border-navy text-navy text-xs font-bold shrink-0">View Ticket</button>
              </article>

              <!-- Ticket 3: Resolved -->
              <article class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-wrap items-center justify-between gap-4 shadow-sm">
                <div class="flex flex-col gap-1 min-w-0">
                  <div class="flex items-center gap-2">
                    <span class="font-label text-xs font-bold text-navy tabular-nums">RR-SUP-2026-00089</span>
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-rating-green text-on-rating-green text-[11px] font-bold">
                      <span class="material-symbols-outlined text-[13px]" aria-hidden="true">check_circle</span>
                      <span>Resolved</span>
                    </span>
                  </div>
                  <h3 class="font-title text-sm font-bold text-navy">Size exchange for White Parade Oxford Shoes</h3>
                  <p class="text-[11px] text-on-surface-variant">Returns and Refunds · Order #RR-2026-0614 · Created 12 Nov 2026 · Updated 18 Nov 2026</p>
                </div>
                <button type="button" class="s-goto-detail min-h-[44px] px-4 rounded-lg border border-navy text-navy text-xs font-bold shrink-0">View Ticket</button>
              </article>
            </div>
          </div>
        </section>

        <!-- 14. FAQ Accordion -->
        <section id="faq-section" class="max-w-7xl mx-auto w-full px-6">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-6 shadow-sm flex flex-col gap-4">
            <div class="flex items-center justify-between gap-4">
              <h2 class="font-headline text-xl font-bold text-navy">Frequently Asked Questions</h2>
              <a href="faq.php" class="min-h-[40px] px-4 rounded-lg border border-navy text-navy text-xs font-bold inline-flex items-center">View All FAQs</a>
            </div>
            <div class="grid grid-cols-2 gap-x-8 divide-y divide-outline-variant text-xs">
              <details open class="py-2.5"><summary class="font-title font-bold text-navy cursor-pointer">How do I track my order?</summary><p class="text-on-surface-variant mt-1">Visit Track Order with your order number and registered email, or open My Orders in your account.</p></details>
              <details class="py-2.5"><summary class="font-title font-bold text-navy cursor-pointer">Can I cancel my order after placing it?</summary><p class="text-on-surface-variant mt-1">Orders can be cancelled before dispatch from My Orders or by raising an Order and Delivery ticket.</p></details>
              <details class="py-2.5"><summary class="font-title font-bold text-navy cursor-pointer">What if my payment failed but money was deducted?</summary><p class="text-on-surface-variant mt-1">Failed debits are typically auto-reversed by your bank. Share your transaction reference in a Payment Issues ticket if unresolved.</p></details>
              <details class="py-2.5"><summary class="font-title font-bold text-navy cursor-pointer">How do I request a return or exchange?</summary><p class="text-on-surface-variant mt-1">Open My Orders in your account and select Request Return on eligible delivered items.</p></details>
              <details class="py-2.5"><summary class="font-title font-bold text-navy cursor-pointer">When will my refund be credited?</summary><p class="text-on-surface-variant mt-1">Refunds are initiated after returned items pass inspection and are credited to the original payment method.</p></details>
              <details class="py-2.5"><summary class="font-title font-bold text-navy cursor-pointer">What if I receive a damaged or incorrect product?</summary><p class="text-on-surface-variant mt-1">Raise a Damaged or Incorrect Product ticket with clear photos of the item and outer packaging.</p></details>
              <details class="py-2.5"><summary class="font-title font-bold text-navy cursor-pointer">How do I download my GST invoice?</summary><p class="text-on-surface-variant mt-1">Go to My Account &gt; Invoices or open the order detail page to download the PDF invoice.</p></details>
              <details class="py-2.5"><summary class="font-title font-bold text-navy cursor-pointer">How do I request a bulk quotation or sign in with Email OTP?</summary><p class="text-on-surface-variant mt-1">Use the Bulk Orders page for institutional quotes, and enter your registered email on Login to receive a 6-digit OTP.</p></details>
            </div>
          </div>
        </section>
      </div>

      <!-- VIEW 2: CREATE SUPPORT TICKET (Form 65% + Info Sidebar 35%) + SUCCESS STATE -->
      <section id="sview-create" class="hidden max-w-7xl mx-auto w-full px-6">
        <div id="s-create-grid" class="grid grid-cols-12 gap-6 items-start">
          <form id="s-create-form" class="col-span-8 bg-surface-card border border-outline-variant rounded-xl p-6 shadow-sm flex flex-col gap-4" novalidate>
            <h2 class="font-headline text-xl font-bold text-navy">Create Support Ticket</h2>

            <div class="grid grid-cols-2 gap-4 text-xs">
              <div>
                <label class="block font-semibold text-navy mb-1">Full Name <span class="text-error">*</span></label>
                <input type="text" value="Rajesh Nair" class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
              </div>
              <div>
                <label class="block font-semibold text-navy mb-1">Email Address <span class="text-error">*</span></label>
                <input type="email" value="rajesh.nair@example.in" class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
              </div>
              <div>
                <label class="block font-semibold text-navy mb-1">Mobile Number (Optional)</label>
                <input type="tel" value="+91 98201 44510" class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
              </div>
              <div>
                <label class="block font-semibold text-navy mb-1">Support Category <span class="text-error">*</span></label>
                <select id="s-cat-select" class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
                  <option value="order">Order and Delivery</option>
                  <option value="payment">Payment Issues</option>
                  <option value="return">Returns and Refunds</option>
                  <option value="damaged">Damaged or Incorrect Product</option>
                  <option value="account">Account and Login</option>
                  <option value="product">Product Information</option>
                  <option value="bulk">Bulk Orders</option>
                  <option value="other">Other Enquiries</option>
                </select>
              </div>
              <div class="col-span-2">
                <label class="block font-semibold text-navy mb-1">Related Order (Your Orders)</label>
                <select class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
                  <option>#RR-2026-0841 · 02 Dec 2026 · Merchant Navy Captain Epaulettes · In Transit</option>
                  <option>#RR-2026-0790 · 24 Nov 2026 · Indian Navy Officer Peak Cap · Delivered</option>
                  <option>Not related to a specific order</option>
                </select>
              </div>
            </div>

            <!-- Dynamic Category Fields -->
            <div id="s-dyn-box" class="bg-surface border border-outline-variant rounded-xl p-4 grid grid-cols-2 gap-3 text-xs">
              <div class="col-span-2">
                <label class="block font-semibold text-navy mb-1">Delivery Issue Type</label>
                <select class="w-full min-h-[44px] rounded-lg border border-outline-variant px-3 text-xs text-navy">
                  <option>Delivery delayed / rescheduled</option>
                  <option>Update delivery instructions</option>
                  <option>Marked delivered but not received</option>
                </select>
              </div>
            </div>

            <div class="text-xs">
              <label class="block font-semibold text-navy mb-1">Subject <span class="text-error">*</span></label>
              <input type="text" placeholder="Brief summary of your issue" class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
            </div>

            <div class="text-xs">
              <label class="block font-semibold text-navy mb-1">Description <span class="text-error">*</span></label>
              <textarea rows="4" placeholder="Describe your request clearly..." class="w-full rounded-lg border border-outline-variant p-3 text-sm text-navy"></textarea>
            </div>

            <!-- Attachments -->
            <div class="flex flex-col gap-2 text-xs">
              <div class="flex items-center justify-between">
                <span class="font-semibold text-navy">Attachments (Optional)</span>
                <span class="text-on-surface-variant">JPG, PNG, WebP, PDF · Max 5 MB each · Max 3 files</span>
              </div>
              <div class="border-2 border-dashed border-outline-variant rounded-xl p-4 text-center bg-surface/50 flex flex-col items-center gap-2">
                <span class="material-symbols-outlined text-navy text-[24px]" aria-hidden="true">cloud_upload</span>
                <label class="min-h-[40px] px-4 rounded-lg border border-navy bg-surface-card text-navy font-bold inline-flex items-center cursor-pointer">
                  <span>Browse Files</span>
                  <input type="file" accept=".jpg,.jpeg,.png,.webp,.pdf" multiple class="sr-only">
                </label>
              </div>
              <p class="text-[11px] font-semibold text-amber">Do not upload card photos, CVV, OTP screenshots, or UPI PIN details.</p>
            </div>

            <!-- Security Warning Box -->
            <div class="bg-amber-soft border border-amber rounded-xl p-3 flex items-center gap-2.5 text-xs text-navy font-semibold">
              <span class="material-symbols-outlined text-amber text-[20px] shrink-0" aria-hidden="true">security</span>
              <span>RR Enterprises will never ask for your password, email OTP, card number, CVV or UPI PIN.</span>
            </div>

            <div class="flex items-center justify-between gap-4 pt-2">
              <p class="text-[11px] text-on-surface-variant">Your information will be used to investigate and respond to your support request.</p>
              <button type="submit" class="min-h-[48px] px-6 rounded-lg bg-gold text-on-gold font-title text-sm font-bold shrink-0">Submit Support Ticket</button>
            </div>
          </form>

          <!-- 35% Info Sidebar -->
          <aside class="col-span-4 flex flex-col gap-4">
            <div class="bg-surface-card border border-outline-variant rounded-xl p-5 shadow-sm flex flex-col gap-2.5 text-xs">
              <h3 class="font-headline text-sm font-bold text-navy">Before You Submit</h3>
              <ul class="list-disc pl-4 text-on-surface-variant space-y-1.5">
                <li>Select the related order so our team can review shipment and payment logs faster.</li>
                <li>For damaged or incorrect items, attach clear photos of the product and outer box.</li>
                <li>Track all updates anytime using your ticket reference number.</li>
              </ul>
            </div>
          </aside>
        </div>

        <!-- 10. Success State -->
        <div id="s-create-success" class="hidden max-w-2xl mx-auto bg-surface-card border border-outline-variant rounded-2xl p-8 text-center flex flex-col items-center gap-4 shadow-sm">
          <div class="w-14 h-14 rounded-full bg-rating-green text-on-rating-green flex items-center justify-center">
            <span class="material-symbols-outlined text-[32px]" aria-hidden="true">check_circle</span>
          </div>
          <h2 class="font-headline text-2xl font-bold text-navy">Support Ticket Created</h2>
          <div class="w-full bg-surface rounded-xl p-4 grid grid-cols-2 gap-3 text-left text-xs">
            <div><span class="text-on-surface-variant block">Reference</span><strong class="text-navy tabular-nums">RR-SUP-2026-00126</strong></div>
            <div><span class="text-on-surface-variant block">Status</span><span class="font-bold text-navy">Open</span></div>
            <div><span class="text-on-surface-variant block">Subject</span><span class="font-semibold text-navy">Order #RR-2026-0841 delivery check</span></div>
            <div><span class="text-on-surface-variant block">Date</span><span class="font-semibold text-navy tabular-nums">06 Dec 2026</span></div>
          </div>
          <div class="flex flex-wrap justify-center gap-2.5">
            <button type="button" class="min-h-[44px] px-4 rounded-lg border border-navy text-navy text-xs font-bold">Copy Ticket ID</button>
            <button type="button" class="s-goto-detail min-h-[44px] px-5 rounded-lg bg-gold text-on-gold text-xs font-bold">View Ticket</button>
            <a href="shop.php" class="min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy text-xs font-semibold inline-flex items-center">Continue Shopping</a>
          </div>
        </div>
      </section>

      <!-- VIEW 3: TICKET CONVERSATION & LINKED ORDER INFO (Account Sidebar + 2 Columns) -->
      <section id="sview-detail" class="hidden max-w-7xl mx-auto w-full px-6 grid grid-cols-12 gap-6 items-start">
        <!-- Linked Order & Ticket Info Column -->
        <div class="col-span-4 flex flex-col gap-4">
          <div class="bg-surface-card border border-outline-variant rounded-xl p-5 shadow-sm flex flex-col gap-3 text-xs">
            <div class="flex items-center justify-between">
              <span class="font-bold text-navy tabular-nums">RR-SUP-2026-00125</span>
              <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-amber-soft text-amber font-bold">Awaiting Customer</span>
            </div>
            <h2 class="font-headline text-sm font-bold text-navy">Courier delivery rescheduled for Order #RR-2026-0841</h2>
            <div class="border-t border-outline-variant pt-3 flex flex-col gap-1.5">
              <p class="font-bold text-navy">Linked Order Statuses</p>
              <div class="flex justify-between"><span class="text-on-surface-variant">Order Status</span><span class="font-semibold text-navy">Confirmed</span></div>
              <div class="flex justify-between"><span class="text-on-surface-variant">Payment Status</span><span class="font-semibold text-rating-green">Paid (UPI)</span></div>
              <div class="flex justify-between"><span class="text-on-surface-variant">Shipment Status</span><span class="font-semibold text-amber">Rescheduled</span></div>
              <div class="flex justify-between"><span class="text-on-surface-variant">Return / Refund</span><span class="font-semibold text-on-surface-variant">None</span></div>
            </div>
            <div class="border-t border-outline-variant pt-3 flex flex-wrap gap-2">
              <button type="button" class="min-h-[36px] px-3 rounded-lg bg-rating-green text-on-rating-green font-bold">Mark as Resolved</button>
              <button type="button" class="min-h-[36px] px-3 rounded-lg border border-outline-variant text-navy font-semibold">Close Ticket</button>
            </div>
          </div>

          <!-- 15. Resolved Ticket Feedback -->
          <div class="bg-surface-card border border-outline-variant rounded-xl p-5 shadow-sm flex flex-col gap-2.5 text-xs">
            <h3 class="font-headline text-sm font-bold text-navy">Rate Support Experience</h3>
            <div class="flex items-center gap-1 text-gold">
              <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: &#39;FILL&#39; 1;">star</span>
              <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: &#39;FILL&#39; 1;">star</span>
              <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: &#39;FILL&#39; 1;">star</span>
              <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: &#39;FILL&#39; 1;">star</span>
              <span class="material-symbols-outlined text-[20px]">star</span>
            </div>
            <input type="text" placeholder="Optional feedback message..." class="w-full min-h-[40px] rounded-lg border border-outline-variant px-3 text-xs text-navy">
            <button type="button" class="min-h-[40px] rounded-lg bg-navy text-on-navy font-bold">Submit Feedback</button>
          </div>
        </div>

        <!-- Conversation Thread -->
        <div class="col-span-8 bg-surface-card border border-outline-variant rounded-xl p-5 shadow-sm flex flex-col gap-4">
          <h3 class="font-headline text-base font-bold text-navy border-b border-outline-variant pb-2">Ticket Conversation</h3>

          <div class="flex flex-col gap-3 text-xs">
            <!-- Customer Message -->
            <div class="bg-surface border border-outline-variant rounded-xl p-3.5 max-w-[85%] self-end">
              <div class="flex items-center justify-between gap-4 mb-1">
                <span class="font-bold text-navy">You (Rajesh Nair)</span>
                <span class="text-[11px] text-on-surface-variant tabular-nums">04 Dec, 11:20 AM</span>
              </div>
              <p class="text-navy">My shipment tracking shows delivery rescheduled. Can you confirm the next delivery attempt window?</p>
            </div>

            <!-- Support Reply -->
            <div class="bg-gold-soft/60 border border-gold/40 rounded-xl p-3.5 max-w-[85%] self-start">
              <div class="flex items-center justify-between gap-4 mb-1">
                <span class="font-bold text-navy">RR Enterprises Support</span>
                <span class="text-[11px] text-on-surface-variant tabular-nums">06 Dec, 10:05 AM</span>
              </div>
              <p class="text-navy">We checked with the courier partner. Please confirm if morning delivery (10 AM – 1 PM) works for your address.</p>
            </div>
          </div>

          <div class="border-t border-outline-variant pt-3 flex flex-col gap-2.5">
            <textarea rows="3" placeholder="Write your reply..." class="w-full rounded-lg border border-outline-variant p-3 text-sm text-navy"></textarea>
            <div class="flex items-center justify-between">
              <button type="button" class="min-h-[40px] px-3 rounded-lg border border-navy text-navy text-xs font-bold inline-flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px]">attach_file</span>
                <span>Add Attachment</span>
              </button>
              <button type="button" class="min-h-[44px] px-5 rounded-lg bg-gold text-on-gold font-title text-xs font-bold">Send Reply</button>
            </div>
          </div>
        </div>
      </section>

      <!-- VIEW 4: GUEST TICKET TRACKING & 6-BOX EMAIL OTP -->
      <section id="sview-guest" class="hidden max-w-xl mx-auto w-full px-6">
        <div class="bg-surface-card border border-outline-variant rounded-2xl p-6 shadow-sm flex flex-col gap-4 text-xs">
          <h2 class="font-headline text-xl font-bold text-navy">Track Support Ticket (Guest)</h2>
          <div>
            <label class="block font-semibold text-navy mb-1">Ticket Reference</label>
            <input type="text" value="RR-SUP-2026-00125" class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy tabular-nums">
          </div>
          <div>
            <label class="block font-semibold text-navy mb-1">Registered Email</label>
            <input type="email" value="r***@example.in" class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
          </div>
          <button type="button" class="min-h-[48px] rounded-lg bg-navy text-on-navy font-title text-sm font-bold">Verify and Track</button>

          <div class="border-t border-outline-variant pt-4 flex flex-col gap-2.5">
            <div class="flex items-center justify-between">
              <span class="font-bold text-navy">Enter 6-Digit Email OTP (sent to r***@example.in)</span>
              <span class="font-semibold text-amber">Attempts remaining: 2 of 3</span>
            </div>
            <div class="grid grid-cols-6 gap-2">
              <input type="text" maxlength="1" value="5" aria-label="OTP 1" class="h-12 text-center font-bold text-navy rounded-lg border border-navy">
              <input type="text" maxlength="1" value="1" aria-label="OTP 2" class="h-12 text-center font-bold text-navy rounded-lg border border-navy">
              <input type="text" maxlength="1" value="9" aria-label="OTP 3" class="h-12 text-center font-bold text-navy rounded-lg border border-navy">
              <input type="text" maxlength="1" value aria-label="OTP 4" class="h-12 text-center font-bold text-navy rounded-lg border border-outline-variant">
              <input type="text" maxlength="1" value aria-label="OTP 5" class="h-12 text-center font-bold text-navy rounded-lg border border-outline-variant">
              <input type="text" maxlength="1" value aria-label="OTP 6" class="h-12 text-center font-bold text-navy rounded-lg border border-outline-variant">
            </div>
            <div class="flex items-center justify-between text-[11px] text-on-surface-variant">
              <span>Code valid for 10 minutes</span>
              <button type="button" class="text-navy font-bold underline">Resend OTP (30s)</button>
            </div>
            <p class="text-[11px] text-error font-semibold bg-surface p-2 rounded-lg">Locked state preview: Too many attempts. Try again in 15 minutes.</p>
          </div>
        </div>
      </section>

      <!-- VIEW 5: EMPTY & ERROR STATES -->
      <section id="sview-states" class="hidden max-w-5xl mx-auto w-full px-6 grid grid-cols-2 gap-4 text-xs">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-6 text-center flex flex-col items-center gap-2.5">
          <span class="material-symbols-outlined text-navy text-[32px]" aria-hidden="true">inbox</span>
          <h3 class="font-headline text-base font-bold text-navy">No Support Tickets Yet</h3>
          <p class="text-on-surface-variant">If you need assistance, our support team is here to help.</p>
          <button type="button" class="s-goto-create min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Create Support Ticket</button>
        </div>
        <div class="bg-surface-card border border-error rounded-xl p-6 flex flex-col justify-between gap-3">
          <div>
            <h3 class="font-headline text-base font-bold text-error">Network / Verification Error</h3>
            <p class="text-on-surface-variant mt-1">Covers: no matching tickets, ticket not found, verification failed, session expired, upload failed, ticket closed.</p>
          </div>
          <button type="button" class="min-h-[44px] px-4 rounded-lg bg-navy text-on-navy font-bold self-start">Retry</button>
        </div>
      </section>
    </main>

    <!-- Full Desktop Navy Footer -->
    <?php include __DIR__ . '/includes/storefront/footer-desktop-2.php'; ?>

  </div>

  <script>
    (function () {
      const views = {
        hub: document.getElementById('sview-hub'),
        create: document.getElementById('sview-create'),
        detail: document.getElementById('sview-detail'),
        guest: document.getElementById('sview-guest'),
        states: document.getElementById('sview-states')
      };
      function showView(v) {
        Object.keys(views).forEach((k) => views[k].classList.toggle('hidden', k !== v));
        document.querySelectorAll('.s-view-btn').forEach((b) => {
          const act = b.dataset.sview === v;
          b.classList.toggle('bg-navy', act);
          b.classList.toggle('text-on-navy', act);
          b.classList.toggle('bg-surface-card', !act);
          b.classList.toggle('text-navy', !act);
        });
      }
      document.querySelectorAll('.s-view-btn').forEach((b) => b.addEventListener('click', () => showView(b.dataset.sview)));
      document.querySelectorAll('.s-goto-create').forEach((b) => b.addEventListener('click', () => showView('create')));
      document.querySelectorAll('.s-goto-detail').forEach((b) => b.addEventListener('click', () => showView('detail')));

      document.getElementById('s-create-form').addEventListener('submit', (e) => {
        e.preventDefault();
        document.getElementById('s-create-grid').classList.add('hidden');
        document.getElementById('s-create-success').classList.remove('hidden');
      });
    })();
  </script>


</body></html>