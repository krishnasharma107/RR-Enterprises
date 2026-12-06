<?php $pageTitle = 'Contact Us — RR Enterprises'; ?>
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
            <li><a href="categories.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">All Categories</a></li>
            <li><a href="bulk-order.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Bulk Orders</a></li>
            <li><a href="support.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">Customer Support</a></li>
            <li><a href="about.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-surface font-title text-[14px] font-medium">About Us</a></li>
            <li><a href="contact.php" class="block px-3 py-2.5 min-h-[44px] rounded-lg bg-gold text-on-gold font-title text-[14px] font-bold">Contact Us</a></li>
          </ul>
        </div>
      </nav>
    </div>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col gap-4 pt-3">

      <!-- 1. Breadcrumb + State Switcher -->
      <section class="px-3 flex flex-col gap-2">
        <nav aria-label="Breadcrumb" class="flex items-center gap-1 text-[11px] text-on-surface-variant">
          <a href="index.php" class="hover:text-navy">Home</a>
          <span class="material-symbols-outlined text-[13px]" aria-hidden="true">chevron_right</span>
          <span class="text-navy font-semibold" aria-current="page">Contact Us</span>
        </nav>

        <div class="flex items-center gap-1.5 text-[11px]">
          <button type="button" data-cstate="form" class="mc-state-btn min-h-8 px-3 rounded-full bg-navy text-on-navy font-semibold">Contact Form</button>
          <button type="button" data-cstate="success" class="mc-state-btn min-h-8 px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold">Success</button>
          <button type="button" data-cstate="error" class="mc-state-btn min-h-8 px-3 rounded-full bg-surface-card border border-outline-variant text-navy font-semibold">Errors</button>
        </div>
      </section>

      <!-- 2. Compact Hero -->
      <section class="px-3">
        <div class="bg-navy text-on-navy rounded-xl p-4 border border-gold/30 flex flex-col gap-2">
          <span class="text-[10px] font-bold tracking-wider uppercase text-gold">GET IN TOUCH</span>
          <h1 class="font-headline text-[20px] font-bold leading-snug">We&#39;re Here to Help</h1>
          <p class="text-[12px] text-on-navy/85 leading-relaxed">Have a question about our products, bulk orders or business enquiries? Connect with our team.</p>
          <a href="#m-contact-form" class="min-h-[44px] rounded-lg bg-gold text-on-gold font-title text-xs font-bold flex items-center justify-center mt-1">Contact Our Team</a>
        </div>
      </section>

      <!-- 3. 2x2 Quick Contact Cards -->
      <section class="px-3 grid grid-cols-2 gap-2">
        <a href="tel:+919999999999" class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-1.5">
          <span class="material-symbols-outlined text-navy text-[20px]" aria-hidden="true">call</span>
          <span class="font-title text-xs font-bold text-navy">Phone</span>
          <span class="text-[11px] font-semibold text-navy underline">Call Now</span>
        </a>
        <a href="mailto:support@rrenterprises.in" class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-1.5">
          <span class="material-symbols-outlined text-navy text-[20px]" aria-hidden="true">mail</span>
          <span class="font-title text-xs font-bold text-navy">Email</span>
          <span class="text-[11px] font-semibold text-navy underline">Send Email</span>
        </a>
        <a href="https://wa.me/919999999999" target="_blank" rel="noopener noreferrer" class="bg-whatsapp text-on-whatsapp rounded-xl p-3 flex flex-col gap-1.5">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chat</span>
          <span class="font-title text-xs font-bold">WhatsApp</span>
          <span class="text-[11px] font-semibold underline">Start Conversation</span>
        </a>
        <a href="#m-find-us" class="bg-surface-card border border-outline-variant rounded-xl p-3 flex flex-col gap-1.5">
          <span class="material-symbols-outlined text-navy text-[20px]" aria-hidden="true">location_on</span>
          <span class="font-title text-xs font-bold text-navy">Location</span>
          <span class="text-[11px] font-semibold text-navy underline">Get Directions</span>
        </a>
      </section>

      <!-- 4. Contact Form / Success / Error -->
      <section id="m-contact-form" class="px-3">
        <div id="mc-error" class="hidden mb-3 bg-surface-card border border-error rounded-xl p-3 text-xs text-error font-semibold">
          Please enter a valid email, mobile number, and message.
        </div>

        <form id="mc-form" class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-3 text-xs" novalidate>
          <h2 class="font-headline text-base font-bold text-navy">Send Us a Message</h2>
          <input type="text" name="company_website_hp" tabindex="-1" autocomplete="off" class="sr-only" aria-hidden="true">

          <input type="text" placeholder="Full Name *" aria-label="Full Name" class="m-kb-input w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
          <input type="email" placeholder="Email Address *" aria-label="Email Address" class="m-kb-input w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
          <input type="tel" placeholder="Mobile Number" aria-label="Mobile Number" class="m-kb-input w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
          <input type="text" placeholder="Organisation (Optional)" aria-label="Organisation" class="m-kb-input w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
          <select id="mc-type" aria-label="Enquiry Type" class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
            <option value="general">General Enquiry</option>
            <option value="product">Product Information</option>
            <option value="bulk">Bulk Order Enquiry</option>
            <option value="custom">Custom Rank Requirement</option>
            <option value="partnership">Business Partnership</option>
            <option value="wholesale">Wholesale Enquiry</option>
            <option value="order">Order Assistance</option>
            <option value="payment">Payment Assistance</option>
            <option value="return">Return and Refund Assistance</option>
            <option value="feedback">Website Feedback</option>
            <option value="other">Other</option>
          </select>
          <input type="text" placeholder="Subject *" aria-label="Subject" class="m-kb-input w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
          <div>
            <div class="flex justify-between mb-1"><span class="font-semibold text-navy">Your Message *</span><span id="mc-char" class="text-on-surface-variant tabular-nums">0 / 1000</span></div>
            <textarea id="mc-msg" rows="3" maxlength="1000" placeholder="Tell us how we can help you..." class="m-kb-input w-full rounded-lg border border-outline-variant p-3 text-sm text-navy"></textarea>
          </div>
          <div class="bg-amber-soft border border-amber rounded-lg p-2.5 text-[11px] font-semibold text-navy">
            Please do not include passwords, OTPs, card details or UPI PINs in your message.
          </div>
          <label class="flex items-start gap-2 text-[11px] text-navy">
            <input type="checkbox" checked class="mt-0.5 rounded border-outline-variant text-gold">
            <span>I agree to the <a href="privacy-policy.php" class="font-bold underline">Privacy Policy</a> and understand that RR Enterprises may contact me regarding this enquiry. *</span>
          </label>
          <label class="flex items-start gap-2 text-[11px] text-on-surface-variant">
            <input type="checkbox" class="mt-0.5 rounded border-outline-variant text-gold">
            <span>Send me updates on new products and offers (optional).</span>
          </label>
          <button type="submit" class="min-h-[48px] w-full rounded-lg bg-gold text-on-gold font-title text-sm font-bold">Send Message</button>
        </form>

        <div id="mc-success" class="hidden bg-surface-card border border-outline-variant rounded-xl p-5 text-center flex flex-col items-center gap-3">
          <div class="w-12 h-12 rounded-full bg-rating-green text-on-rating-green flex items-center justify-center"><span class="material-symbols-outlined text-[28px]">check_circle</span></div>
          <h2 class="font-headline text-lg font-bold text-navy">Message Sent Successfully</h2>
          <p class="text-xs text-on-surface-variant">Thank you for contacting RR Enterprises. Our team will review your enquiry and respond through the appropriate contact method.</p>
          <p class="text-xs font-bold text-navy tabular-nums">Ref: RR-MSG-2026-00412 · 06 Dec 2026</p>
          <a href="shop.php" class="min-h-[44px] w-full rounded-lg bg-gold text-on-gold text-xs font-bold flex items-center justify-center">Continue Shopping</a>
        </div>
      </section>

      <!-- 6 & 7. Business Info + Hours -->
      <section class="px-3 flex flex-col gap-3">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-1.5 text-xs">
          <h2 class="font-headline text-sm font-bold text-navy">Business Information</h2>
          <p class="text-on-surface-variant">Fort Commercial Complex, Mumbai 400001</p>
          <p class="text-on-surface-variant">support@rrenterprises.in · +91 99999 99999</p>
          <p class="text-on-surface-variant font-semibold">GSTIN: 07AAACR1234F1Z5</p>
        </div>
        <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-1.5 text-xs">
          <div class="flex items-center justify-between">
            <h2 class="font-headline text-sm font-bold text-navy">Business Hours</h2>
            <span class="text-[11px] font-bold text-navy">Closed Today (Sun)</span>
          </div>
          <p class="text-on-surface-variant">Mon–Fri: 9:30 AM – 6:30 PM · Sat: 10:00 AM – 5:00 PM</p>
        </div>
      </section>

      <!-- 8. Find Us Map Preview -->
      <section id="m-find-us" class="px-3">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2.5 text-xs">
          <h2 class="font-headline text-sm font-bold text-navy">Find Us</h2>
          <p class="text-on-surface-variant">Privacy-friendly map loads only when you tap Load Map.</p>
          <div class="grid grid-cols-2 gap-2">
            <button type="button" class="min-h-[44px] rounded-lg bg-navy text-on-navy font-bold">Load Map</button>
            <a href="https://maps.google.com" target="_blank" rel="noopener noreferrer" class="min-h-[44px] rounded-lg border border-navy text-navy font-bold flex items-center justify-center">Get Directions</a>
          </div>
        </div>
      </section>

      <!-- 9 & 10. Order Shortcuts + Bulk Banner -->
      <section class="px-3 flex flex-col gap-3">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-4 flex flex-col gap-2 text-xs">
          <h2 class="font-headline text-sm font-bold text-navy">Need Help With an Existing Order?</h2>
          <div class="grid grid-cols-2 gap-2">
            <a href="track_order.php" class="min-h-[40px] px-2.5 rounded-lg bg-surface border border-outline-variant font-semibold text-navy flex items-center">Track My Order</a>
            <a href="account.php" class="min-h-[40px] px-2.5 rounded-lg bg-surface border border-outline-variant font-semibold text-navy flex items-center">My Orders</a>
            <a href="support.php" class="min-h-[40px] px-2.5 rounded-lg bg-surface border border-outline-variant font-semibold text-navy flex items-center">Support Ticket</a>
            <a href="account.php" class="min-h-[40px] px-2.5 rounded-lg bg-surface border border-outline-variant font-semibold text-navy flex items-center">Download Invoice</a>
          </div>
        </div>

        <div class="bg-navy text-on-navy rounded-xl p-4 border border-gold/40 flex flex-col gap-2">
          <h2 class="font-headline text-sm font-bold text-gold">Buying for Your Organisation?</h2>
          <p class="text-[11px] text-on-navy/85">Discuss bulk quantities and personalised quotations with our team.</p>
          <a href="bulk-order.php" class="min-h-[44px] rounded-lg bg-gold text-on-gold text-xs font-bold flex items-center justify-center">Request Bulk Quotation</a>
        </div>
      </section>

      <!-- 12. Compact FAQ -->
      <section class="px-3">
        <div class="bg-surface-card border border-outline-variant rounded-xl px-3.5 divide-y divide-outline-variant text-xs">
          <details open class="py-2.5"><summary class="font-title font-bold text-navy cursor-pointer">How can I contact RR Enterprises?</summary><p class="text-on-surface-variant mt-1">Use the form, email, phone, or WhatsApp during business hours.</p></details>
          <details class="py-2.5"><summary class="font-title font-bold text-navy cursor-pointer">How do I request a bulk quotation?</summary><p class="text-on-surface-variant mt-1">Visit the Bulk Orders page to submit quantities and specifications.</p></details>
        </div>
      </section>
    </main>

    <!-- Mobile Navy Footer -->
    <footer class="bg-navy text-on-navy mt-6 px-4 py-7 flex flex-col gap-5">
      <div class="flex flex-col gap-2.5">
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-9 w-auto object-contain self-start rounded bg-surface-card p-1">
        <p class="font-body text-[12px] text-on-navy/80 leading-relaxed">Uniform accessories for Indian Navy, Indian Army, and Merchant Navy personnel.</p>
      </div>
      <div class="flex flex-wrap gap-x-4 gap-y-2 text-[12px] text-on-navy/85">
        <a href="about.php" class="hover:text-gold">About Us</a>
        <a href="contact.php" class="text-gold font-semibold">Contact</a>
        <a href="support.php" class="hover:text-gold">Support</a>
        <a href="bulk-order.php" class="hover:text-gold">Bulk Enquiry</a>
      </div>
      <div class="flex flex-col gap-2">
        <h3 class="font-headline text-[12px] font-bold text-gold uppercase tracking-wider">Follow Us</h3>
        <div class="flex items-center gap-2">
          <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="w-11 h-11 rounded-full bg-navy-light border border-gold/40 text-gold inline-flex items-center justify-center"><svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M7.5 2h9A5.5 5.5 0 0 1 22 7.5v9a5.5 5.5 0 0 1-5.5 5.5h-9A5.5 5.5 0 0 1 2 16.5v-9A5.5 5.5 0 0 1 7.5 2zm4.5 5.2A4.8 4.8 0 1 0 16.8 12 4.8 4.8 0 0 0 12 7.2z"></path></svg></a>
          <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="w-11 h-11 rounded-full bg-navy-light border border-gold/40 text-gold inline-flex items-center justify-center"><svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"></path></svg></a>
          <a href="https://youtube.com" target="_blank" rel="noopener noreferrer" aria-label="YouTube" class="w-11 h-11 rounded-full bg-navy-light border border-gold/40 text-gold inline-flex items-center justify-center"><svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2 31.2 31.2 0 0 0 0 12a31.2 31.2 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1A31.2 31.2 0 0 0 24 12a31.2 31.2 0 0 0-.5-5.8zM9.6 15.6V8.4l6.3 3.6-6.3 3.6z"></path></svg></a>
          <a href="https://t.me" target="_blank" rel="noopener noreferrer" aria-label="Telegram" class="w-11 h-11 rounded-full bg-navy-light border border-gold/40 text-gold inline-flex items-center justify-center"><svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M21.9 3.6 2.7 11c-1.3.5-1.3 1.3-.2 1.6l4.9 1.5 11.4-7.2c.5-.3 1-.1.6.2l-9.2 8.3-.3 5.1c.5 0 .8-.2 1.1-.5l2.6-2.5 5.4 4c1 .6 1.7.3 1.9-.9l3.5-16.5c.3-1.4-.5-2-1.5-1.5z"></path></svg></a>
          <a href="https://x.com" target="_blank" rel="noopener noreferrer" aria-label="X" class="w-11 h-11 rounded-full bg-navy-light border border-gold/40 text-gold inline-flex items-center justify-center"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"></path></svg></a>
        </div>
      </div>
      <div class="border-t border-on-navy/15 pt-4 flex flex-col gap-3">
        <div class="flex items-center justify-between flex-wrap gap-2">
          <span class="font-label text-[11px] font-semibold text-gold">GSTIN: 07AAACR1234F1Z5</span>
          <a href="tel:+919999999999" class="font-label text-[11px] text-gold">+91 99999 99999</a>
        </div>
        <div class="flex items-center gap-1.5 flex-wrap">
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

    <!-- Fixed 5-Tab Mobile Bottom Navigation (Hidden when keyboard/drawer open) -->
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
        <a href="account.php" class="flex flex-col items-center justify-center gap-0.5 py-2 min-h-[56px] text-on-navy hover:text-gold">
          <span class="material-symbols-outlined text-[22px]" aria-hidden="true">person</span>
          <span class="font-label text-[11px] font-medium">Account</span>
        </a>
      </div>
    </nav>
  </div>

  <script>
    (function () {
      const bottomNav = document.getElementById('m-bottom-nav');
      const drawer = document.getElementById('mobile-drawer');
      const searchInput = document.getElementById('m-search-input');
      const form = document.getElementById('mc-form');
      const success = document.getElementById('mc-success');
      const err = document.getElementById('mc-error');

      function syncBottomNav() {
        const kbOpen = document.activeElement && document.activeElement.classList.contains('m-kb-input');
        const drawerOpen = !drawer.classList.contains('hidden');
        bottomNav.classList.toggle('hidden', kbOpen || drawerOpen);
      }

      document.getElementById('mobile-menu-open').addEventListener('click', () => { drawer.classList.remove('hidden'); syncBottomNav(); });
      document.getElementById('mobile-menu-close').addEventListener('click', () => { drawer.classList.add('hidden'); syncBottomNav(); });
      document.getElementById('mobile-drawer-backdrop').addEventListener('click', () => { drawer.classList.add('hidden'); syncBottomNav(); });
      document.getElementById('m-bottom-search').addEventListener('click', () => { searchInput.focus(); syncBottomNav(); });

      document.querySelectorAll('.m-kb-input').forEach((el) => {
        el.addEventListener('focus', syncBottomNav);
        el.addEventListener('blur', syncBottomNav);
      });

      const msg = document.getElementById('mc-msg');
      const char = document.getElementById('mc-char');
      msg.addEventListener('input', () => { char.textContent = msg.value.length + ' / 1000'; });

      function setState(s) {
        document.querySelectorAll('.mc-state-btn').forEach((b) => {
          const act = b.dataset.cstate === s;
          b.classList.toggle('bg-navy', act);
          b.classList.toggle('text-on-navy', act);
          b.classList.toggle('bg-surface-card', !act);
          b.classList.toggle('text-navy', !act);
        });
        form.classList.toggle('hidden', s === 'success');
        success.classList.toggle('hidden', s !== 'success');
        err.classList.toggle('hidden', s !== 'error');
      }
      document.querySelectorAll('.mc-state-btn').forEach((b) => b.addEventListener('click', () => setState(b.dataset.cstate)));
      form.addEventListener('submit', (e) => { e.preventDefault(); setState('success'); });
    })();
  </script>


</body></html>