<?php $pageTitle = 'Customer Support &amp; Help Center — RR Enterprises'; ?>
<?php include __DIR__ . '/includes/storefront/head-shared-1.php'; ?>

<body class="bg-surface text-on-surface font-body min-h-[884px] antialiased" data-stitch-vh="min-h-[884px]===min-h-screen">
  <div class="min-h-[884px] flex flex-col pb-24 overflow-x-hidden" data-stitch-vh="min-h-[884px]===min-h-screen">

    <!-- Compact Mobile Header -->
    <?php include __DIR__ . '/includes/storefront/header-mobile-2.php'; ?>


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
            <li><a href="category.php?slug=uniforms" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Uniforms</a></li>
            <li><a href="category.php?slug=caps-berets" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Caps and Berets</a></li>
            <li><a href="category.php?slug=belts" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Belts</a></li>
            <li><a href="category.php?slug=epaulettes" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Epaulettes and Badges</a></li>
            <li><a href="category.php?slug=shoes" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Footwear</a></li>
            <li><a href="bulk-order.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Bulk Orders</a></li>
            <li><a href="support.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold font-title text-[14px] font-bold">Customer Support</a></li>
          </ul>
        </div>
      </nav>
    </div>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col gap-4 pt-3">

      <!-- Breadcrumb + Back to Account + View Switcher -->
      <section class="px-3 flex flex-col gap-2">
        <div class="flex items-center justify-between gap-2 text-[11px]">
          <nav aria-label="Breadcrumb" class="flex items-center gap-1 text-on-surface-variant">
            <a href="index.php" class="hover:text-navy">Home</a>
            <span class="material-symbols-outlined text-[13px]" aria-hidden="true">chevron_right</span>
            <span class="text-navy font-semibold" aria-current="page">Customer Support</span>
          </nav>
          <a href="account.php" class="font-semibold text-navy underline shrink-0">Back to Account</a>
        </div>

        <div class="flex items-center gap-1.5 overflow-x-auto pb-1 text-[11px]">
          <button type="button" data-sview="hub" class="ms-view-btn min-h-8 px-2.5 rounded-full bg-navy text-on-navy font-semibold shrink-0">Help Hub</button>
          <button type="button" data-sview="create" class="ms-view-btn min-h-8 px-2.5 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold shrink-0">Create Ticket</button>
          <button type="button" data-sview="detail" class="ms-view-btn min-h-8 px-2.5 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold shrink-0">Conversation</button>
          <button type="button" data-sview="guest" class="ms-view-btn min-h-8 px-2.5 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold shrink-0">Guest OTP</button>
          <button type="button" data-sview="states" class="ms-view-btn min-h-8 px-2.5 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold shrink-0">States</button>
        </div>
      </section>

      <!-- VIEW 1: HELP HUB -->
      <div id="msview-hub" class="flex flex-col gap-4">

        <!-- 2. Compact Hero + Help Search -->
        <section class="px-3">
          <div class="bg-navy text-on-navy rounded-xl p-4 border border-gold/30 flex flex-col gap-3">
            <div class="flex items-center gap-3">
              <div class="w-11 h-11 rounded-xl bg-navy-light border border-gold/40 flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-gold text-[26px]" aria-hidden="true">support_agent</span>
              </div>
              <div>
                <h1 class="font-headline text-[18px] font-bold leading-snug">How Can We Help You?</h1>
                <p class="text-[11px] text-on-navy/85">Find answers, track requests, and connect with support.</p>
              </div>
            </div>

            <form action="#m-faq" class="flex items-center bg-surface-card rounded-lg px-2.5 py-1">
              <span class="material-symbols-outlined text-on-surface-variant text-[18px] mr-1.5" aria-hidden="true">search</span>
              <input type="search" aria-label="Search FAQs" placeholder="Search orders, payments, returns..." class="m-kb-input w-full border-0 bg-transparent text-xs text-navy placeholder:text-on-surface-variant focus:ring-0 p-1.5">
            </form>

            <div class="grid grid-cols-2 gap-2">
              <button type="button" class="ms-goto-create min-h-[44px] rounded-lg bg-gold text-on-gold font-title text-[12px] font-bold">Create Support Ticket</button>
              <a href="#m-contact-cards" class="min-h-[44px] rounded-lg border border-gold text-gold font-title text-[12px] font-bold flex items-center justify-center">Contact Support</a>
            </div>
          </div>
        </section>

        <!-- 3. 2-Column Category Grid (8 Cards) -->
        <section class="px-3 flex flex-col gap-2">
          <h2 class="font-headline text-[15px] font-bold text-navy">Browse Help Topics</h2>
          <div class="grid grid-cols-2 gap-2">
            <a href="#m-faq" class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-1">
              <span class="material-symbols-outlined text-navy text-[20px]" aria-hidden="true">local_shipping</span>
              <h3 class="font-title text-[12px] font-bold text-navy">Order and Delivery</h3>
              <span class="text-[11px] font-semibold text-navy underline">View Help</span>
            </a>
            <a href="#m-faq" class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-1">
              <span class="material-symbols-outlined text-navy text-[20px]" aria-hidden="true">payments</span>
              <h3 class="font-title text-[12px] font-bold text-navy">Payment Issues</h3>
              <span class="text-[11px] font-semibold text-navy underline">View Help</span>
            </a>
            <a href="#m-faq" class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-1">
              <span class="material-symbols-outlined text-navy text-[20px]" aria-hidden="true">assignment_return</span>
              <h3 class="font-title text-[12px] font-bold text-navy">Returns and Refunds</h3>
              <span class="text-[11px] font-semibold text-navy underline">View Help</span>
            </a>
            <a href="#m-faq" class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-1">
              <span class="material-symbols-outlined text-navy text-[20px]" aria-hidden="true">badge</span>
              <h3 class="font-title text-[12px] font-bold text-navy">Product Information</h3>
              <span class="text-[11px] font-semibold text-navy underline">View Help</span>
            </a>
            <a href="#m-faq" class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-1">
              <span class="material-symbols-outlined text-navy text-[20px]" aria-hidden="true">manage_accounts</span>
              <h3 class="font-title text-[12px] font-bold text-navy">Account and Login</h3>
              <span class="text-[11px] font-semibold text-navy underline">View Help</span>
            </a>
            <a href="bulk-order.php" class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-1">
              <span class="material-symbols-outlined text-navy text-[20px]" aria-hidden="true">inventory_2</span>
              <h3 class="font-title text-[12px] font-bold text-navy">Bulk Orders</h3>
              <span class="text-[11px] font-semibold text-navy underline">View Help</span>
            </a>
            <a href="#m-faq" class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-1">
              <span class="material-symbols-outlined text-navy text-[20px]" aria-hidden="true">report_problem</span>
              <h3 class="font-title text-[12px] font-bold text-navy">Damaged / Incorrect</h3>
              <span class="text-[11px] font-semibold text-navy underline">View Help</span>
            </a>
            <a href="#m-faq" class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-1">
              <span class="material-symbols-outlined text-navy text-[20px]" aria-hidden="true">help_outline</span>
              <h3 class="font-title text-[12px] font-bold text-navy">Other Enquiries</h3>
              <span class="text-[11px] font-semibold text-navy underline">View Help</span>
            </a>
          </div>
        </section>

        <!-- 4. Manage Your Requests -->
        <section class="px-3 flex flex-col gap-2">
          <h2 class="font-headline text-[15px] font-bold text-navy">Manage Your Requests</h2>
          <div class="grid grid-cols-2 gap-2 text-xs">
            <a href="track_order.php" class="min-h-[44px] px-3 rounded-lg bg-surface-card border border-outline-variant font-semibold text-navy flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px]">local_shipping</span>Track My Order</a>
            <a href="account.php" class="min-h-[44px] px-3 rounded-lg bg-surface-card border border-outline-variant font-semibold text-navy flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px]">inventory_2</span>View My Orders</a>
            <a href="account.php" class="min-h-[44px] px-3 rounded-lg bg-surface-card border border-outline-variant font-semibold text-navy flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px]">assignment_return</span>Request a Return</a>
            <a href="account.php" class="min-h-[44px] px-3 rounded-lg bg-surface-card border border-outline-variant font-semibold text-navy flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px]">receipt_long</span>Download Invoice</a>
            <a href="account.php" class="min-h-[44px] px-3 rounded-lg bg-surface-card border border-outline-variant font-semibold text-navy flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px]">person</span>Manage Account</a>
            <a href="bulk-order.php" class="min-h-[44px] px-3 rounded-lg bg-surface-card border border-outline-variant font-semibold text-navy flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px]">request_quote</span>Track Bulk Enquiry</a>
          </div>
        </section>

        <!-- 5. Contact Cards (Inline WhatsApp, No Floating Button) -->
        <section id="m-contact-cards" class="px-3 flex flex-col gap-2">
          <h2 class="font-headline text-[15px] font-bold text-navy">Contact Us</h2>
          <a href="https://wa.me/919999999999" target="_blank" rel="noopener noreferrer" class="min-h-[48px] px-4 rounded-xl bg-whatsapp text-on-whatsapp font-title text-xs font-bold flex items-center justify-between">
            <span class="inline-flex items-center gap-2"><span class="material-symbols-outlined text-[18px]">chat</span>WhatsApp Support</span>
            <span class="text-[11px] font-normal">Mon–Sat, 9:30 AM – 6:30 PM</span>
          </a>
          <div class="grid grid-cols-2 gap-2 text-xs">
            <a href="mailto:support@rrenterprises.in" class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-1">
              <span class="font-bold text-navy">Email Support</span>
              <span class="text-[10px] text-on-surface-variant break-all">support@rrenterprises.in</span>
            </a>
            <a href="tel:+919999999999" class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-1">
              <span class="font-bold text-navy">Phone Support</span>
              <span class="text-[10px] text-on-surface-variant">+91 99999 99999</span>
            </a>
          </div>
        </section>

        <!-- 6. My Support Tickets -->
        <section class="px-3 flex flex-col gap-2.5">
          <div class="flex items-center justify-between">
            <h2 class="font-headline text-[15px] font-bold text-navy">My Support Tickets</h2>
            <button type="button" class="ms-goto-create min-h-8 px-3 rounded-lg bg-gold text-on-gold text-[11px] font-bold">+ Create Ticket</button>
          </div>

          <div class="grid grid-cols-4 gap-1.5 text-center text-[10px]">
            <div class="bg-surface-card border border-outline-variant rounded-lg p-2"><span class="block text-on-surface-variant">Total</span><strong class="text-sm text-navy tabular-nums">3</strong></div>
            <div class="bg-surface-card border border-outline-variant rounded-lg p-2"><span class="block text-on-surface-variant">Open</span><strong class="text-sm text-navy tabular-nums">1</strong></div>
            <div class="bg-surface-card border border-outline-variant rounded-lg p-2"><span class="block text-on-surface-variant">Awaiting</span><strong class="text-sm text-amber tabular-nums">1</strong></div>
            <div class="bg-surface-card border border-outline-variant rounded-lg p-2"><span class="block text-on-surface-variant">Resolved</span><strong class="text-sm text-rating-green tabular-nums">1</strong></div>
          </div>

          <article class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex flex-col gap-2 shadow-sm">
            <div class="flex items-center justify-between gap-2">
              <div class="flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-gold shrink-0"></span>
                <span class="text-[11px] font-bold text-navy tabular-nums">RR-SUP-2026-00125</span>
              </div>
              <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-amber-soft text-amber text-[10px] font-bold">
                <span class="material-symbols-outlined text-[12px]">mark_chat_unread</span>Awaiting You
              </span>
            </div>
            <p class="font-title text-xs font-bold text-navy">Courier delivery rescheduled for Order #RR-2026-0841</p>
            <p class="text-[10px] text-on-surface-variant">Order &amp; Delivery · Updated 06 Dec 2026</p>
            <button type="button" class="ms-goto-detail min-h-[44px] w-full rounded-lg bg-navy text-on-navy text-xs font-bold">View Ticket</button>
          </article>
        </section>

        <!-- 14. FAQ Accordion -->
        <section id="m-faq" class="px-3 flex flex-col gap-2">
          <div class="flex items-center justify-between">
            <h2 class="font-headline text-[15px] font-bold text-navy">Frequently Asked Questions</h2>
            <a href="faq.php" class="text-[11px] font-bold text-navy underline">View All FAQs</a>
          </div>
          <div class="bg-surface-card border border-outline-variant rounded-xl px-3.5 divide-y divide-outline-variant text-xs">
            <details open class="py-2.5"><summary class="font-title font-bold text-navy cursor-pointer">How do I track my order?</summary><p class="text-on-surface-variant mt-1">Use Track Order with your order number and email.</p></details>
            <details class="py-2.5"><summary class="font-title font-bold text-navy cursor-pointer">How do I request a return or refund?</summary><p class="text-on-surface-variant mt-1">Open My Orders in your account and select Request Return.</p></details>
            <details class="py-2.5"><summary class="font-title font-bold text-navy cursor-pointer">How do I download my invoice?</summary><p class="text-on-surface-variant mt-1">Go to My Account &gt; Invoices to download PDFs.</p></details>
          </div>
        </section>
      </div>

      <!-- VIEW 2: CREATE TICKET -->
      <section id="msview-create" class="hidden px-3 flex flex-col gap-3">
        <form id="m-create-form" class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3 text-xs" novalidate>
          <h2 class="font-headline text-base font-bold text-navy">Create Support Ticket</h2>
          <input type="text" value="Rajesh Nair" aria-label="Full Name" class="m-kb-input w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
          <input type="email" value="rajesh.nair@example.in" aria-label="Email" class="m-kb-input w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
          <select aria-label="Support Category" class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
            <option>Order and Delivery</option>
            <option>Payment Issues</option>
            <option>Returns and Refunds</option>
            <option>Damaged or Incorrect Product</option>
            <option>Account and Login</option>
          </select>
          <select aria-label="Related Order" class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-xs text-navy">
            <option>#RR-2026-0841 · Captain Epaulettes · In Transit</option>
            <option>#RR-2026-0790 · Officer Peak Cap · Delivered</option>
          </select>
          <input type="text" placeholder="Subject *" class="m-kb-input w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
          <textarea rows="3" placeholder="Describe your issue..." class="m-kb-input w-full rounded-lg border border-outline-variant p-3 text-sm text-navy"></textarea>
          <label class="min-h-[44px] rounded-lg border border-navy text-navy font-bold flex items-center justify-center gap-1.5 cursor-pointer">
            <span class="material-symbols-outlined text-[18px]">upload_file</span>
            <span>Attach Files (JPG, PNG, WebP, PDF · Max 5 MB)</span>
            <input type="file" multiple class="sr-only">
          </label>
          <div class="bg-amber-soft border border-amber rounded-lg p-2.5 text-[11px] font-semibold text-navy">
            RR Enterprises will never ask for your password, email OTP, card number, CVV or UPI PIN.
          </div>
          <p class="text-[11px] text-on-surface-variant">Your information will be used to investigate and respond to your support request.</p>
          <button type="submit" class="min-h-[48px] w-full rounded-lg bg-gold text-on-gold font-title text-sm font-bold">Submit Support Ticket</button>
        </form>
      </section>

      <!-- VIEW 3: CONVERSATION (Full Width) -->
      <section id="msview-detail" class="hidden px-3 flex flex-col gap-3">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex flex-col gap-2 text-xs">
          <div class="flex items-center justify-between">
            <span class="font-bold text-navy tabular-nums">RR-SUP-2026-00125</span>
            <span class="px-2 py-0.5 rounded-full bg-amber-soft text-amber text-[10px] font-bold">Awaiting You</span>
          </div>
          <p class="font-title font-bold text-navy">Courier delivery rescheduled for Order #RR-2026-0841</p>
          <div class="grid grid-cols-2 gap-1.5 bg-surface rounded-lg p-2.5 text-[11px]">
            <div>Order: <strong>Confirmed</strong></div>
            <div>Payment: <strong class="text-rating-green">Paid</strong></div>
            <div>Shipment: <strong class="text-amber">Rescheduled</strong></div>
            <div>Refund: <strong>None</strong></div>
          </div>
        </div>

        <div class="bg-surface-card border border-outline-variant rounded-xl p-3.5 flex flex-col gap-2.5 text-xs">
          <div class="bg-surface border border-outline-variant rounded-xl p-3 self-end max-w-[90%]">
            <p class="font-bold text-navy text-[11px]">You · 04 Dec, 11:20 AM</p>
            <p class="text-navy mt-0.5">Can you confirm the next delivery attempt window?</p>
          </div>
          <div class="bg-gold-soft/60 border border-gold/40 rounded-xl p-3 self-start max-w-[90%]">
            <p class="font-bold text-navy text-[11px]">RR Enterprises Support · 06 Dec, 10:05 AM</p>
            <p class="text-navy mt-0.5">Please confirm if morning delivery (10 AM – 1 PM) works for you.</p>
          </div>
          <textarea rows="2" placeholder="Write your reply..." class="m-kb-input w-full rounded-lg border border-outline-variant p-2.5 text-xs text-navy"></textarea>
          <div class="grid grid-cols-2 gap-2">
            <button type="button" class="min-h-[44px] rounded-lg border border-navy text-navy font-bold">Add Attachment</button>
            <button type="button" class="min-h-[44px] rounded-lg bg-gold text-on-gold font-bold">Send Reply</button>
          </div>
        </div>
      </section>

      <!-- VIEW 4: GUEST OTP -->
      <section id="msview-guest" class="hidden px-3">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3 text-xs">
          <h2 class="font-headline text-base font-bold text-navy">Track Ticket (Guest)</h2>
          <input type="text" value="RR-SUP-2026-00125" aria-label="Ticket Reference" class="m-kb-input w-full min-h-[44px] rounded-lg border border-outline-variant px-3 text-xs text-navy tabular-nums">
          <div class="flex items-center justify-between text-[11px]">
            <span class="font-bold text-navy">6-Box Email OTP</span>
            <span class="font-semibold text-amber">Attempts remaining: 2 of 3</span>
          </div>
          <div class="grid grid-cols-6 gap-1.5">
            <input type="text" maxlength="1" value="5" aria-label="OTP 1" class="m-kb-input h-11 text-center font-bold text-navy rounded-lg border border-navy">
            <input type="text" maxlength="1" value="1" aria-label="OTP 2" class="m-kb-input h-11 text-center font-bold text-navy rounded-lg border border-navy">
            <input type="text" maxlength="1" value="9" aria-label="OTP 3" class="m-kb-input h-11 text-center font-bold text-navy rounded-lg border border-navy">
            <input type="text" maxlength="1" value aria-label="OTP 4" class="m-kb-input h-11 text-center font-bold text-navy rounded-lg border border-outline-variant">
            <input type="text" maxlength="1" value aria-label="OTP 5" class="m-kb-input h-11 text-center font-bold text-navy rounded-lg border border-outline-variant">
            <input type="text" maxlength="1" value aria-label="OTP 6" class="m-kb-input h-11 text-center font-bold text-navy rounded-lg border border-outline-variant">
          </div>
          <p class="text-[11px] text-on-surface-variant">Code valid for 10 minutes · Resend in 30s</p>
          <button type="button" class="min-h-[44px] w-full rounded-lg bg-gold text-on-gold font-bold">Verify and Track</button>
        </div>
      </section>

      <!-- VIEW 5: EMPTY & ERROR STATES -->
      <section id="msview-states" class="hidden px-3 flex flex-col gap-3 text-xs">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-5 text-center flex flex-col items-center gap-2">
          <span class="material-symbols-outlined text-navy text-[28px]" aria-hidden="true">inbox</span>
          <h3 class="font-headline text-sm font-bold text-navy">No Support Tickets Yet</h3>
          <p class="text-on-surface-variant">If you need assistance, our support team is here to help.</p>
          <button type="button" class="ms-goto-create min-h-[44px] px-4 rounded-lg bg-gold text-on-gold font-bold">Create Support Ticket</button>
        </div>
        <div class="bg-surface-card border border-error rounded-xl p-4 flex items-center justify-between gap-2">
          <span class="font-semibold text-error">Network error loading tickets.</span>
          <button type="button" class="min-h-10 px-3 rounded-lg bg-navy text-on-navy font-bold">Retry</button>
        </div>
      </section>
    </main>

    <!-- Mobile Navy Footer -->
    <?php include __DIR__ . '/includes/storefront/footer-mobile-1.php'; ?>


    <!-- Fixed 5-Tab Mobile Bottom Navigation (Account highlighted; hidden when keyboard/drawer open) -->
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
        <a href="account.php" aria-current="page" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-gold">
          <span class="material-symbols-outlined text-[22px]" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">person</span>
          <span class="font-label text-[11px] font-bold">Account</span>
        </a>
      </div>
    </nav>
  </div>

  <script>
    (function () {
      const views = {
        hub: document.getElementById('msview-hub'),
        create: document.getElementById('msview-create'),
        detail: document.getElementById('msview-detail'),
        guest: document.getElementById('msview-guest'),
        states: document.getElementById('msview-states')
      };
      const bottomNav = document.getElementById('m-bottom-nav');
      const drawer = document.getElementById('mobile-drawer');
      const searchInput = document.getElementById('m-search-input');

      function syncBottomNav() {
        const kbOpen = document.activeElement && document.activeElement.classList.contains('m-kb-input');
        const drawerOpen = !drawer.classList.contains('hidden');
        bottomNav.classList.toggle('hidden', kbOpen || drawerOpen);
      }

      function showView(v) {
        Object.keys(views).forEach((k) => views[k].classList.toggle('hidden', k !== v));
        document.querySelectorAll('.ms-view-btn').forEach((b) => {
          const act = b.dataset.sview === v;
          b.classList.toggle('bg-navy', act);
          b.classList.toggle('text-on-navy', act);
          b.classList.toggle('bg-surface-card', !act);
          b.classList.toggle('text-navy', !act);
        });
      }

      document.querySelectorAll('.ms-view-btn').forEach((b) => b.addEventListener('click', () => showView(b.dataset.sview)));
      document.querySelectorAll('.ms-goto-create').forEach((b) => b.addEventListener('click', () => showView('create')));
      document.querySelectorAll('.ms-goto-detail').forEach((b) => b.addEventListener('click', () => showView('detail')));
      document.getElementById('m-create-form').addEventListener('submit', (e) => { e.preventDefault(); showView('detail'); });

      document.getElementById('mobile-menu-open').addEventListener('click', () => { drawer.classList.remove('hidden'); syncBottomNav(); });
      document.getElementById('mobile-menu-close').addEventListener('click', () => { drawer.classList.add('hidden'); syncBottomNav(); });
      document.getElementById('mobile-drawer-backdrop').addEventListener('click', () => { drawer.classList.add('hidden'); syncBottomNav(); });
      document.getElementById('m-bottom-search').addEventListener('click', () => { searchInput.focus(); syncBottomNav(); });

      document.querySelectorAll('.m-kb-input').forEach((el) => {
        el.addEventListener('focus', syncBottomNav);
        el.addEventListener('blur', syncBottomNav);
      });
    })();
  </script>


</body></html>