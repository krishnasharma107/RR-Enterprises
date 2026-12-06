<?php $pageTitle = 'Contact Us — RR Enterprises'; ?>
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


    <main id="contact-app" data-contact-endpoint="api/contact.php" class="flex-1 flex flex-col gap-8 pb-16">

      <!-- 1. Breadcrumb + State Switcher -->
      <section class="bg-surface-card border-b border-outline-variant py-3.5 px-6">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-4">
          <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs text-on-surface-variant">
            <a href="index.php" class="hover:text-navy">Home</a>
            <span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span>
            <span class="text-navy font-semibold" aria-current="page">Contact Us</span>
          </nav>

          <div class="flex flex-wrap items-center gap-1.5 text-xs" role="group" aria-label="Contact page state switcher">
            <span class="text-on-surface-variant font-medium mr-1">State:</span>
            <button type="button" data-cstate="form" class="c-state-btn px-3 py-1.5 rounded-lg bg-navy text-on-navy font-semibold">Contact Form</button>
            <button type="button" data-cstate="success" class="c-state-btn px-3 py-1.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold">Success</button>
            <button type="button" data-cstate="error" class="c-state-btn px-3 py-1.5 rounded-lg bg-surface-card border border-outline-variant text-navy font-semibold">Error States</button>
          </div>
        </div>
      </section>

      <!-- 2. Compact Hero (Does not push contact info below first screen) -->
      <section class="px-6">
        <div class="max-w-7xl mx-auto bg-navy text-on-navy rounded-2xl px-8 py-6 border border-gold/30 shadow-sm flex items-center justify-between gap-6">
          <div class="flex flex-col gap-2 max-w-2xl">
            <span class="text-[11px] font-bold tracking-wider uppercase text-gold">GET IN TOUCH</span>
            <h1 class="font-headline text-2xl font-bold text-on-navy">We&#39;re Here to Help</h1>
            <p class="text-sm text-on-navy/85">Have a question about our products, bulk orders or business enquiries? Connect with our team.</p>
          </div>
          <div class="flex items-center gap-4 shrink-0">
            <div class="w-16 h-16 rounded-2xl bg-navy-light border border-gold/40 flex items-center justify-center text-gold">
              <span class="material-symbols-outlined text-[32px]" aria-hidden="true">forum</span>
            </div>
            <a href="#contact-form-card" class="min-h-[48px] px-6 rounded-lg bg-gold text-on-gold font-title text-sm font-bold inline-flex items-center">Contact Our Team</a>
          </div>
        </div>
      </section>

      <!-- 3. Four Quick Contact Cards (4 Columns) -->
      <section class="max-w-7xl mx-auto w-full px-6 grid grid-cols-4 gap-4">
        <div class="bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm flex flex-col gap-2">
          <span class="material-symbols-outlined text-navy text-[22px]" aria-hidden="true">call</span>
          <h2 class="font-title text-sm font-bold text-navy">Phone</h2>
          <p class="text-xs text-on-surface-variant">+91 99999 99999</p>
          <a href="tel:+919999999999" class="mt-auto min-h-[40px] rounded-lg border border-navy text-navy text-xs font-bold flex items-center justify-center">Call Now</a>
        </div>
        <div class="bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm flex flex-col gap-2">
          <span class="material-symbols-outlined text-navy text-[22px]" aria-hidden="true">mail</span>
          <h2 class="font-title text-sm font-bold text-navy">Email</h2>
          <p class="text-xs text-on-surface-variant truncate">support@rrenterprises.in</p>
          <div class="mt-auto grid grid-cols-2 gap-1.5">
            <a href="mailto:support@rrenterprises.in" class="min-h-[40px] rounded-lg border border-navy text-navy text-xs font-bold flex items-center justify-center">Send Email</a>
            <button type="button" id="copy-email-btn" class="min-h-[40px] rounded-lg border border-outline-variant text-navy text-xs font-semibold">Copy Email</button>
          </div>
        </div>
        <div class="bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm flex flex-col gap-2">
          <span class="material-symbols-outlined text-whatsapp text-[22px]" aria-hidden="true">chat</span>
          <h2 class="font-title text-sm font-bold text-navy">WhatsApp</h2>
          <p class="text-xs text-on-surface-variant">+91 99999 99999</p>
          <a href="https://wa.me/919999999999" target="_blank" rel="noopener noreferrer" class="mt-auto min-h-[40px] rounded-lg bg-whatsapp text-on-whatsapp text-xs font-bold flex items-center justify-center">Start Conversation</a>
        </div>
        <div class="bg-surface-card border border-outline-variant rounded-xl p-4 shadow-sm flex flex-col gap-2">
          <span class="material-symbols-outlined text-navy text-[22px]" aria-hidden="true">location_on</span>
          <h2 class="font-title text-sm font-bold text-navy">Business Location</h2>
          <p class="text-xs text-on-surface-variant">Fort, Mumbai, Maharashtra</p>
          <a href="#find-us-map" class="mt-auto min-h-[40px] rounded-lg border border-navy text-navy text-xs font-bold flex items-center justify-center">Get Directions</a>
        </div>
      </section>

      <!-- 4. Two Columns: Form (60% -> 7 cols) + Business Info, Hours, Social (40% -> 5 cols) -->
      <section class="max-w-7xl mx-auto w-full px-6 grid grid-cols-12 gap-6 items-start">

        <!-- Left Column: Form / Success / Error -->
        <div id="contact-form-card" class="col-span-7">
          <!-- Error States Banner -->
          <div id="c-error-box" class="hidden mb-4 bg-surface-card border border-error rounded-xl p-4 text-xs">
            <div class="flex items-start gap-2.5">
              <span class="material-symbols-outlined text-error text-[20px] shrink-0" aria-hidden="true">error</span>
              <div>
                <p class="font-bold text-error">Please check the form and try again</p>
                <ul class="list-disc pl-4 text-error mt-1 space-y-0.5">
                  <li>Enter a valid email address and 10-digit mobile number.</li>
                  <li>Message exceeds maximum length or duplicate submission detected.</li>
                </ul>
              </div>
            </div>
          </div>

          <!-- Contact Form -->
          <form id="c-form" class="bg-surface-card border border-outline-variant rounded-2xl p-6 shadow-sm flex flex-col gap-4" novalidate>
            <h2 class="font-headline text-xl font-bold text-navy">Send Us a Message</h2>
            <!-- Honeypot anti-spam -->
            <input type="text" name="company_website_hp" tabindex="-1" autocomplete="off" class="sr-only" aria-hidden="true">

            <div class="grid grid-cols-2 gap-4 text-xs">
              <div>
                <label for="c-name" class="block font-semibold text-navy mb-1">Full Name <span class="text-error">*</span></label>
                <input id="c-name" type="text" required placeholder="Your full name" class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
              </div>
              <div>
                <label for="c-email" class="block font-semibold text-navy mb-1">Email Address <span class="text-error">*</span></label>
                <input id="c-email" type="email" required placeholder="you@example.in" class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
              </div>
              <div>
                <label for="c-mobile" class="block font-semibold text-navy mb-1">Mobile Number</label>
                <input id="c-mobile" type="tel" placeholder="+91" class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
              </div>
              <div>
                <label for="c-org" class="block font-semibold text-navy mb-1">Organisation (Optional)</label>
                <input id="c-org" type="text" placeholder="Company or institute name" class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
              </div>
              <div class="col-span-2">
                <label for="c-type" class="block font-semibold text-navy mb-1">Enquiry Type <span class="text-error">*</span></label>
                <select id="c-type" class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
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
                <p id="c-hint-bulk" class="hidden mt-1.5 text-xs text-navy bg-gold-soft px-3 py-1.5 rounded-lg">Planning a volume or custom rank order? <a href="bulk-order.php" class="font-bold underline">Go to Bulk Order page</a>.</p>
                <p id="c-hint-support" class="hidden mt-1.5 text-xs text-navy bg-surface px-3 py-1.5 rounded-lg border border-outline-variant">Need order, payment, or return help? <a href="support.php" class="font-bold underline">Open Customer Support</a> for faster tracking.</p>
              </div>
              <div class="col-span-2">
                <label for="c-subject" class="block font-semibold text-navy mb-1">Subject <span class="text-error">*</span></label>
                <input id="c-subject" type="text" required placeholder="Brief subject of your message" class="w-full min-h-[48px] rounded-lg border border-outline-variant px-3 text-sm text-navy">
              </div>
            </div>

            <div class="text-xs">
              <div class="flex items-center justify-between mb-1">
                <label for="c-msg" class="font-semibold text-navy">Your Message <span class="text-error">*</span></label>
                <span id="c-char" class="text-on-surface-variant tabular-nums">0 / 1000</span>
              </div>
              <textarea id="c-msg" rows="4" maxlength="1000" placeholder="Tell us how we can help you..." class="w-full rounded-lg border border-outline-variant p-3 text-sm text-navy"></textarea>
            </div>

            <div class="text-xs">
              <span class="block font-semibold text-navy mb-1.5">Preferred Contact Method</span>
              <div class="flex flex-wrap gap-3">
                <label class="inline-flex items-center gap-1.5"><input type="radio" name="c-pref" checked class="text-gold"> Email</label>
                <label class="inline-flex items-center gap-1.5"><input type="radio" name="c-pref" class="text-gold"> Phone</label>
                <label class="inline-flex items-center gap-1.5"><input type="radio" name="c-pref" class="text-gold"> WhatsApp</label>
              </div>
            </div>

            <div class="bg-amber-soft border border-amber rounded-lg p-3 text-xs font-semibold text-navy">
              Please do not include passwords, OTPs, card details or UPI PINs in your message.
            </div>

            <label class="flex items-start gap-2 text-xs text-navy">
              <input type="checkbox" checked class="mt-0.5 rounded border-outline-variant text-gold">
              <span>I agree to the <a href="privacy-policy.php" class="font-bold underline">Privacy Policy</a> and understand that RR Enterprises may contact me regarding this enquiry. <span class="text-error">*</span></span>
            </label>
            <label class="flex items-start gap-2 text-xs text-on-surface-variant">
              <input type="checkbox" class="mt-0.5 rounded border-outline-variant text-gold">
              <span>Send me updates on new uniform accessories and offers (optional).</span>
            </label>

            <button type="submit" class="min-h-[48px] px-6 rounded-lg bg-gold text-on-gold font-title text-sm font-bold self-start">Send Message</button>
          </form>

          <!-- 5. Success State -->
          <div id="c-success" class="hidden bg-surface-card border border-outline-variant rounded-2xl p-8 shadow-sm text-center flex flex-col items-center gap-4">
            <div class="w-14 h-14 rounded-full bg-rating-green text-on-rating-green flex items-center justify-center">
              <span class="material-symbols-outlined text-[32px]" aria-hidden="true">check_circle</span>
            </div>
            <h2 class="font-headline text-2xl font-bold text-navy">Message Sent Successfully</h2>
            <p class="text-sm text-on-surface-variant max-w-md">Thank you for contacting RR Enterprises. Our team will review your enquiry and respond through the appropriate contact method.</p>
            <div class="bg-surface border border-outline-variant rounded-xl px-5 py-3 text-xs flex gap-6 tabular-nums">
              <span>Reference: <strong class="text-navy">RR-MSG-2026-00412</strong></span>
              <span>Date: <strong class="text-navy">06 Dec 2026</strong></span>
            </div>
            <div class="flex flex-wrap justify-center gap-3 pt-1">
              <button type="button" class="min-h-[44px] px-4 rounded-lg border border-navy text-navy text-xs font-bold">Copy Reference</button>
              <a href="shop.php" class="min-h-[44px] px-5 rounded-lg bg-gold text-on-gold text-xs font-bold inline-flex items-center">Continue Shopping</a>
              <button type="button" id="c-back-btn" class="min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy text-xs font-semibold">Back to Contact Us</button>
            </div>
          </div>
        </div>

        <!-- Right Column: Business Info, Business Hours, Social -->
        <aside class="col-span-5 flex flex-col gap-4">
          <!-- 6. Business Information Card -->
          <div class="bg-surface-card border border-outline-variant rounded-2xl p-5 shadow-sm flex flex-col gap-2.5 text-xs">
            <h2 class="font-headline text-base font-bold text-navy">Business Information</h2>
            <p class="font-bold text-navy">RR Enterprises</p>
            <p class="text-on-surface-variant">Fort Commercial Complex, Ground Floor, Mumbai, Maharashtra 400001</p>
            <p class="text-on-surface-variant">Email: support@rrenterprises.in</p>
            <p class="text-on-surface-variant">Phone / WhatsApp: +91 99999 99999</p>
            <p class="text-on-surface-variant font-semibold">GSTIN: 07AAACR1234F1Z5</p>
            <button type="button" class="min-h-[40px] px-4 rounded-lg border border-navy text-navy font-bold self-start mt-1">Copy Address</button>
          </div>

          <!-- 7. Business Hours Card -->
          <div class="bg-surface-card border border-outline-variant rounded-2xl p-5 shadow-sm flex flex-col gap-2.5 text-xs">
            <div class="flex items-center justify-between">
              <h2 class="font-headline text-base font-bold text-navy">Business Hours</h2>
              <span class="px-2.5 py-0.5 rounded-full bg-surface text-navy font-bold">Closed Today (Sun)</span>
            </div>
            <div class="divide-y divide-outline-variant">
              <div class="py-1.5 flex justify-between"><span class="text-on-surface-variant">Monday – Friday</span><span class="font-semibold text-navy">9:30 AM – 6:30 PM</span></div>
              <div class="py-1.5 flex justify-between"><span class="text-on-surface-variant">Saturday</span><span class="font-semibold text-navy">10:00 AM – 5:00 PM</span></div>
              <div class="py-1.5 flex justify-between"><span class="text-on-surface-variant">Sunday &amp; Public Holidays</span><span class="font-semibold text-error">Closed</span></div>
            </div>
          </div>

          <!-- 11. Connect With RR Enterprises -->
          <div class="bg-surface-card border border-outline-variant rounded-2xl p-5 shadow-sm flex flex-col gap-3">
            <h2 class="font-headline text-base font-bold text-navy">Connect With RR Enterprises</h2>
            <div class="flex items-center gap-2">
              <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="w-10 h-10 rounded-lg bg-navy text-gold flex items-center justify-center"><svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M7.75 2h8.5A5.75 5.75 0 0 1 22 7.75v8.5A5.75 5.75 0 0 1 16.25 22h-8.5A5.75 5.75 0 0 1 2 16.25v-8.5A5.75 5.75 0 0 1 7.75 2Z"></path></svg></a>
              <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="w-10 h-10 rounded-lg bg-navy text-gold flex items-center justify-center"><svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M13.5 9H16V6h-2.5C11.57 6 10 7.57 10 9.5V11H8v3h2v7h3v-7h2.5l.5-3H13V9.5c0-.28.22-.5.5-.5Z"></path></svg></a>
              <a href="https://youtube.com" target="_blank" rel="noopener noreferrer" aria-label="YouTube" class="w-10 h-10 rounded-lg bg-navy text-gold flex items-center justify-center"><svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M21.58 7.19a2.75 2.75 0 0 0-1.94-1.94C17.93 4.8 12 4.8 12 4.8s-5.93 0-7.64.45a2.75 2.75 0 0 0-1.94 1.94A28.7 28.7 0 0 0 2 12a28.7 28.7 0 0 0 .42 4.81 2.75 2.75 0 0 0 1.94 1.94c1.71.45 7.64.45 7.64.45s5.93 0 7.64-.45a2.75 2.75 0 0 0 1.94-1.94A28.7 28.7 0 0 0 22 12a28.7 28.7 0 0 0-.42-4.81ZM10 15V9l5.2 3-5.2 3Z"></path></svg></a>
              <a href="https://t.me" target="_blank" rel="noopener noreferrer" aria-label="Telegram" class="w-10 h-10 rounded-lg bg-navy text-gold flex items-center justify-center"><svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M21.4 4.6 3.5 11.5c-1.2.5-1.2 1.2-.2 1.5l4.6 1.4 10.6-6.7c.5-.3 1-.1.6.2l-8.6 7.8-.3 4.6c.5 0 .7-.2 1-.5l2.3-2.2 4.8 3.5c.9.5 1.5.2 1.7-.8l3.1-14.6c.3-1.2-.5-1.8-1.7-1.1Z"></path></svg></a>
              <a href="https://x.com" target="_blank" rel="noopener noreferrer" aria-label="X" class="w-10 h-10 rounded-lg bg-navy text-gold flex items-center justify-center"><svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M18.24 3H21l-6.56 7.5L22 21h-5.95l-4.66-6.1L6.06 21H3.3l7.02-8.02L3 3h6.1l4.21 5.56L18.24 3Z"></path></svg></a>
            </div>
          </div>
        </aside>
      </section>

      <!-- 8. Find Us Privacy-Friendly Map Preview -->
      <section id="find-us-map" class="max-w-7xl mx-auto w-full px-6">
        <div class="bg-surface-card border border-outline-variant rounded-2xl p-6 shadow-sm flex flex-wrap items-center justify-between gap-4">
          <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-xl bg-surface flex items-center justify-center text-navy">
              <span class="material-symbols-outlined text-[24px]" aria-hidden="true">map</span>
            </div>
            <div>
              <h2 class="font-headline text-base font-bold text-navy">Find Us</h2>
              <p class="text-xs text-on-surface-variant">Interactive map loads only when requested to protect your privacy.</p>
            </div>
          </div>
          <div class="flex flex-wrap gap-2">
            <button type="button" class="min-h-[44px] px-4 rounded-lg bg-navy text-on-navy text-xs font-bold">Load Map</button>
            <a href="https://maps.google.com" target="_blank" rel="noopener noreferrer" class="min-h-[44px] px-4 rounded-lg border border-navy text-navy text-xs font-bold inline-flex items-center">Open in Google Maps</a>
            <a href="https://maps.google.com" target="_blank" rel="noopener noreferrer" class="min-h-[44px] px-4 rounded-lg border border-outline-variant text-navy text-xs font-semibold inline-flex items-center">Get Directions</a>
          </div>
        </div>
      </section>

      <!-- 9. Need Help With an Existing Order? -->
      <section class="max-w-7xl mx-auto w-full px-6 flex flex-col gap-3">
        <h2 class="font-headline text-lg font-bold text-navy">Need Help With an Existing Order?</h2>
        <div class="grid grid-cols-6 gap-3 text-xs">
          <a href="track_order.php" class="bg-surface-card border border-outline-variant rounded-xl p-3.5 font-semibold text-navy hover:border-gold text-center">Track My Order</a>
          <a href="account.php" class="bg-surface-card border border-outline-variant rounded-xl p-3.5 font-semibold text-navy hover:border-gold text-center">My Orders</a>
          <a href="support.php" class="bg-surface-card border border-outline-variant rounded-xl p-3.5 font-semibold text-navy hover:border-gold text-center">Payment Assistance</a>
          <a href="account.php" class="bg-surface-card border border-outline-variant rounded-xl p-3.5 font-semibold text-navy hover:border-gold text-center">Request a Return</a>
          <a href="account.php" class="bg-surface-card border border-outline-variant rounded-xl p-3.5 font-semibold text-navy hover:border-gold text-center">Download Invoice</a>
          <a href="support.php" class="bg-surface-card border border-outline-variant rounded-xl p-3.5 font-semibold text-navy hover:border-gold text-center">Create Support Ticket</a>
        </div>
      </section>

      <!-- 10. Bulk Banner -->
      <section class="max-w-7xl mx-auto w-full px-6">
        <div class="bg-navy text-on-navy rounded-2xl p-7 border border-gold/40 flex flex-wrap items-center justify-between gap-6">
          <div>
            <h2 class="font-headline text-xl font-bold text-gold">Buying for Your Organisation?</h2>
            <p class="text-sm text-on-navy/85 mt-1">Discuss bulk quantities, uniform accessory requirements and personalised quotations with our team.</p>
          </div>
          <a href="bulk-order.php" class="min-h-[48px] px-6 rounded-lg bg-gold text-on-gold font-title text-sm font-bold inline-flex items-center">Request Bulk Quotation</a>
        </div>
      </section>

      <!-- 12. Compact FAQ Accordion -->
      <section class="max-w-7xl mx-auto w-full px-6">
        <div class="bg-surface-card border border-outline-variant rounded-2xl p-6 shadow-sm flex flex-col gap-3">
          <div class="flex items-center justify-between">
            <h2 class="font-headline text-lg font-bold text-navy">Frequently Asked Questions</h2>
            <a href="support.php#faq-section" class="text-xs font-bold text-navy underline">View All FAQs</a>
          </div>
          <div class="grid grid-cols-2 gap-x-8 divide-y divide-outline-variant text-xs">
            <details open class="py-2"><summary class="font-title font-bold text-navy cursor-pointer">How can I contact RR Enterprises?</summary><p class="text-on-surface-variant mt-1">Use the form above, email, phone, or WhatsApp during configured business hours.</p></details>
            <details class="py-2"><summary class="font-title font-bold text-navy cursor-pointer">How do I request a bulk quotation?</summary><p class="text-on-surface-variant mt-1">Visit the Bulk Orders page to list items, quantities, and delivery PIN.</p></details>
            <details class="py-2"><summary class="font-title font-bold text-navy cursor-pointer">Can I visit your business location?</summary><p class="text-on-surface-variant mt-1">Check Business Hours above and use Get Directions before visiting.</p></details>
            <details class="py-2"><summary class="font-title font-bold text-navy cursor-pointer">How do I track an order or payment issue?</summary><p class="text-on-surface-variant mt-1">Use Track Order for shipments or Customer Support for payment/return tickets.</p></details>
          </div>
        </div>
      </section>
    </main>

    <!-- Full Desktop Navy Footer -->
    <footer class="bg-navy text-on-navy mt-auto">
      <div class="max-w-7xl mx-auto px-6 py-12 grid grid-cols-12 gap-8">
        <div class="col-span-4 flex flex-col gap-3">
          <img src="https://lh3.googleusercontent.com/aida/ALJJyrCaSuv0Q_J2dYI5x07s5o-jXxHzhkLiac6ibdc5M9qujHOde5dWORa-Dc7ENPg5Ojp3GCt_dCJJtny3MFQjg4AjtdvIFkUstlwyLyqtp6KtokSYkIQ8M5dTHrBuprKT1Qe640Ur-5AzKacuzk1MoX0TYDHNybbyrbTsbBwac5UjiTHvWYfqe1ifGXML2FpK01P8I_ff5VpoVdF4FryUWrAw2_IJT-IRGa7LnFvbkiAFavdK6IITS9G9w3cvtw" alt="RR Enterprises" class="h-11 w-auto object-contain self-start rounded bg-surface-card p-1">
          <p class="text-xs text-on-navy/80">Uniform accessories for Indian Navy, Indian Army, and Merchant Navy personnel.</p>
          <p class="text-xs text-gold font-semibold">GSTIN: 07AAACR1234F1Z5</p>
        </div>
        <div class="col-span-2 flex flex-col gap-2 text-xs text-on-navy/80">
          <h3 class="font-headline text-sm font-bold text-gold uppercase">Company</h3>
          <a href="about.php" class="hover:text-gold">About Us</a>
          <a href="contact.php" class="text-gold font-semibold">Contact</a>
          <a href="support.php" class="hover:text-gold">Support</a>
          <a href="bulk-order.php" class="hover:text-gold">Bulk Enquiry</a>
        </div>
        <div class="col-span-2 flex flex-col gap-2 text-xs text-on-navy/80">
          <h3 class="font-headline text-sm font-bold text-gold uppercase">Quick Links</h3>
          <a href="category.php?slug=indian-navy" class="hover:text-gold">Indian Navy Gear</a>
          <a href="category.php?slug=indian-army" class="hover:text-gold">Indian Army Gear</a>
          <a href="category.php?slug=merchant-navy" class="hover:text-gold">Merchant Navy Gear</a>
        </div>
        <div class="col-span-2 flex flex-col gap-2 text-xs text-on-navy/80">
          <h3 class="font-headline text-sm font-bold text-gold uppercase">Policies</h3>
          <a href="shipping-policy.php" class="hover:text-gold">Shipping Policy</a>
          <a href="return-policy.php" class="hover:text-gold">Return &amp; Exchange</a>
          <a href="privacy-policy.php" class="hover:text-gold">Privacy Policy</a>
        </div>
        <div class="col-span-2 flex flex-col gap-3">
          <h3 class="font-headline text-sm font-bold text-gold uppercase">Follow Us</h3>
          <div class="flex flex-wrap items-center gap-2">
            <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="w-10 h-10 rounded-lg bg-navy-light text-gold flex items-center justify-center"><svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M7.75 2h8.5A5.75 5.75 0 0 1 22 7.75v8.5A5.75 5.75 0 0 1 16.25 22h-8.5A5.75 5.75 0 0 1 2 16.25v-8.5A5.75 5.75 0 0 1 7.75 2Z"></path></svg></a>
            <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="w-10 h-10 rounded-lg bg-navy-light text-gold flex items-center justify-center"><svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M13.5 9H16V6h-2.5C11.57 6 10 7.57 10 9.5V11H8v3h2v7h3v-7h2.5l.5-3H13V9.5c0-.28.22-.5.5-.5Z"></path></svg></a>
            <a href="https://youtube.com" target="_blank" rel="noopener noreferrer" aria-label="YouTube" class="w-10 h-10 rounded-lg bg-navy-light text-gold flex items-center justify-center"><svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M21.58 7.19a2.75 2.75 0 0 0-1.94-1.94C17.93 4.8 12 4.8 12 4.8s-5.93 0-7.64.45a2.75 2.75 0 0 0-1.94 1.94A28.7 28.7 0 0 0 2 12a28.7 28.7 0 0 0 .42 4.81 2.75 2.75 0 0 0 1.94 1.94c1.71.45 7.64.45 7.64.45s5.93 0 7.64-.45a2.75 2.75 0 0 0 1.94-1.94A28.7 28.7 0 0 0 22 12a28.7 28.7 0 0 0-.42-4.81ZM10 15V9l5.2 3-5.2 3Z"></path></svg></a>
            <a href="https://t.me" target="_blank" rel="noopener noreferrer" aria-label="Telegram" class="w-10 h-10 rounded-lg bg-navy-light text-gold flex items-center justify-center"><svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M21.4 4.6 3.5 11.5c-1.2.5-1.2 1.2-.2 1.5l4.6 1.4 10.6-6.7c.5-.3 1-.1.6.2l-8.6 7.8-.3 4.6c.5 0 .7-.2 1-.5l2.3-2.2 4.8 3.5c.9.5 1.5.2 1.7-.8l3.1-14.6c.3-1.2-.5-1.8-1.7-1.1Z"></path></svg></a>
            <a href="https://x.com" target="_blank" rel="noopener noreferrer" aria-label="X" class="w-10 h-10 rounded-lg bg-navy-light text-gold flex items-center justify-center"><svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M18.24 3H21l-6.56 7.5L22 21h-5.95l-4.66-6.1L6.06 21H3.3l7.02-8.02L3 3h6.1l4.21 5.56L18.24 3Z"></path></svg></a>
          </div>
        </div>
      </div>
      <div class="border-t border-on-navy/10">
        <div class="max-w-7xl mx-auto px-6 py-4 flex flex-wrap items-center justify-between gap-4 text-xs">
          <div class="flex gap-2">
            <span class="px-2 py-0.5 rounded bg-navy-light">UPI</span>
            <span class="px-2 py-0.5 rounded bg-navy-light">Visa</span>
            <span class="px-2 py-0.5 rounded bg-navy-light">Mastercard</span>
            <span class="px-2 py-0.5 rounded bg-navy-light">RuPay</span>
            <span class="px-2 py-0.5 rounded bg-navy-light text-gold">COD</span>
          </div>
          <p class="text-on-navy/70">© 2026 RR Enterprises. All rights reserved.</p>
        </div>
      </div>
    </footer>
  </div>

  <script>
    (function () {
      const form = document.getElementById('c-form');
      const success = document.getElementById('c-success');
      const errBox = document.getElementById('c-error-box');
      const msg = document.getElementById('c-msg');
      const char = document.getElementById('c-char');
      msg.addEventListener('input', () => { char.textContent = msg.value.length + ' / 1000'; });

      document.getElementById('c-type').addEventListener('change', (e) => {
        const v = e.target.value;
        document.getElementById('c-hint-bulk').classList.toggle('hidden', v !== 'bulk' && v !== 'custom');
        document.getElementById('c-hint-support').classList.toggle('hidden', v !== 'order' && v !== 'payment' && v !== 'return');
      });

      function setState(s) {
        document.querySelectorAll('.c-state-btn').forEach((b) => {
          const act = b.dataset.cstate === s;
          b.classList.toggle('bg-navy', act);
          b.classList.toggle('text-on-navy', act);
          b.classList.toggle('bg-surface-card', !act);
          b.classList.toggle('text-navy', !act);
        });
        form.classList.toggle('hidden', s === 'success');
        success.classList.toggle('hidden', s !== 'success');
        errBox.classList.toggle('hidden', s !== 'error');
      }
      document.querySelectorAll('.c-state-btn').forEach((b) => b.addEventListener('click', () => setState(b.dataset.cstate)));
      form.addEventListener('submit', (e) => { e.preventDefault(); setState('success'); });
      document.getElementById('c-back-btn').addEventListener('click', () => setState('form'));
    })();
  </script>


</body></html>