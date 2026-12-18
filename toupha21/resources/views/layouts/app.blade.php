<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Taupha | Premium Luxury Gifting & Curated Hampers')</title>
  <meta name="description"
    content="@yield('meta_description', 'Taupha is a premier luxury gifting brand crafting bespoke gourmet hampers, corporate diaries, executive combos, and personalized gifts across India.')">
  <link rel="canonical" href="{{ url()->current() }}">

  <!-- Open Graph & Social Sharing -->
  <meta property="og:type" content="website">
  <meta property="og:url" content="{{ url()->current() }}">
  <meta property="og:title" content="@yield('title', 'Taupha | Premium Luxury Gifting & Curated Hampers')">
  <meta property="og:description" content="@yield('meta_description', 'Taupha crafts bespoke gourmet hampers, corporate executive diaries, custom keychains, RFID card holders, and luxury gifts across India.')">
  <meta property="og:image" content="{{ asset('assets/hero_diaries.png') }}">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="@yield('title', 'Taupha | Premium Luxury Gifting')">
  <meta name="twitter:description" content="@yield('meta_description', 'Taupha luxury corporate gifts, diaries, and bespoke gift hampers.')">
  <meta name="twitter:image" content="{{ asset('assets/hero_diaries.png') }}">
  
  <!-- Main Stylesheet -->
  <link rel="stylesheet" href="{{ asset('style.css') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  
  <!-- Lucide Icons CDN -->
  <script src="https://cdn.jsdelivr.net/npm/lucide@latest/dist/umd/lucide.js"></script>

  <style>
    @media (max-width: 768px) {
      .corp-modal-grid {
        grid-template-columns: 1fr !important;
        max-height: 94vh !important;
        overflow-y: auto !important;
      }
      .corp-modal-grid .form-row {
        grid-template-columns: 1fr !important;
      }
    }
  </style>

  @stack('styles')
</head>

<body>

  <!-- Top Announcement Bar -->
  <div class="announcement-bar">
    <span>FOR CORPORATE &amp; BULK QUERIES: CALL +91 81030 78011 OR WHATSAPP +91 93408 73131</span>
  </div>

  <!-- Header -->
  <header>
    <!-- Header Top Row -->
    <div class="header-top">
      <div class="header-left">
        <!-- Brand Logo -->
        <a href="{{ url('/') }}" class="brand-logo-container" id="logoLink">
          <img src="{{ asset('logo.svg') }}" alt="Taupha Crafted For You Logo">
        </a>
      </div>

      <!-- Search Pill Bar -->
      <div class="search-container">
        <i data-lucide="search"></i>
        <input type="text" id="searchInput" placeholder="Search Diaries, Keychains, Card Holders...">
      </div>

      <div class="header-right">
        <!-- Bulk/Corporate Enquiry Capsule button -->
        <button class="btn-corporate-capsule" onclick="window.location.href='{{ url('/corporate') }}'">
          Bulk/Corporate Enquiry
        </button>
      </div>
    </div>

    <!-- Navigation Bar (Header Bottom Row) -->
    <div class="header-navigation-bar">
      <div class="container">
        <ul class="nav-menu">
          <li class="nav-item">
            <a href="{{ url('/diaries') }}" class="nav-link"><i data-lucide="book" style="width: 14px; height: 14px;"></i> Diaries &amp; Planners</a>
          </li>
          <li class="nav-item">
            <a href="{{ url('/keychains') }}" class="nav-link"><i data-lucide="key" style="width: 14px; height: 14px;"></i> Keychains</a>
          </li>
          <li class="nav-item">
            <a href="{{ url('/card-holders') }}" class="nav-link"><i data-lucide="credit-card" style="width: 14px; height: 14px;"></i> Card Holders</a>
          </li>
          <li class="nav-item">
            <a href="{{ url('/corporate') }}" class="nav-link"><i data-lucide="package" style="width: 14px; height: 14px;"></i> 3-in-1 Corporate Combos</a>
          </li>
          <li class="nav-item">
            <a href="{{ url('/about') }}#past-work" class="nav-link"><i data-lucide="award" style="width: 14px; height: 14px;"></i> Our Past Work</a>
          </li>
          <li class="nav-item">
            <a href="{{ url('/about') }}#clients" class="nav-link"><i data-lucide="users" style="width: 14px; height: 14px;"></i> Our Clients</a>
          </li>
          <li class="nav-item">
            <a href="{{ url('/about') }}" class="nav-link"><i data-lucide="info" style="width: 14px; height: 14px;"></i> About Us</a>
          </li>
          <li class="nav-item">
            <a href="{{ url('/contact') }}" class="nav-link"><i data-lucide="mail" style="width: 14px; height: 14px;"></i> Contact Us</a>
          </li>
        </ul>
      </div>
    </div>
  </header>

  <!-- ================= PAGES CONTAINER ================= -->
  <main>
    @yield('content')
  </main>

  <!-- ================= OVERLAYS & MODALS ================= -->

  <!-- 1. SLIDING CART DRAWER -->
  <div class="cart-drawer-overlay" id="cartDrawerOverlay">
    <div class="cart-drawer">
      <div class="cart-drawer-header">
        <h3 class="cart-drawer-title">Your Gift Bag</h3>
        <button class="cart-close-btn" id="cartCloseBtn" title="Close Cart">
          <i data-lucide="x"></i>
        </button>
      </div>

      <div class="cart-drawer-body" id="cartItemsContainer">
        <!-- Inside here will be injected: Empty state placeholder OR Cart items list via app.js -->
      </div>

      <div class="cart-drawer-footer" id="cartDrawerFooterSection">
        <div class="cart-subtotal-row">
          <span>Delivery Packing:</span>
          <span>FREE</span>
        </div>
        <div class="cart-subtotal-row grand-total">
          <span>Subtotal:</span>
          <span id="cartSubtotalText">₹0</span>
        </div>
        <button class="btn-primary"
          style="width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px;"
          id="checkoutLaunchBtn">
          Checkout Securely <i data-lucide="lock"></i>
        </button>
      </div>
    </div>
  </div>

  <!-- 2. MULTI-STEP CHECKOUT WIZARD MODAL -->
  <div class="checkout-modal-overlay" id="checkoutModalOverlay">
    <div class="checkout-modal">

      <!-- Checkout left main wizard column -->
      <div class="checkout-main">
        <div class="checkout-header">
          <h3 class="checkout-title">Taupha Secure Checkout</h3>
          <button class="checkout-close-btn" id="checkoutCloseBtn" title="Cancel Checkout">
            <i data-lucide="x"></i>
          </button>
        </div>

        <!-- Checkout progress breadcrumb -->
        <div class="checkout-progress-bar">
          <div class="chk-progress-step active" id="chkProgressStep1">
            <div class="chk-step-num">1</div>
            <span class="chk-step-label">Delivery Address</span>
          </div>
          <div class="chk-progress-step" id="chkProgressStep2">
            <div class="chk-step-num">2</div>
            <span class="chk-step-label">Schedule Date</span>
          </div>
          <div class="chk-progress-step" id="chkProgressStep3">
            <div class="chk-step-num">3</div>
            <span class="chk-step-label">Payment</span>
          </div>
        </div>

        <!-- STEP 1 PANEL: ADDRESS DETAILS -->
        <div class="checkout-step-panel active" id="checkoutStepPanel1">
          <h4 style="font-family: var(--font-serif); font-size: 18px; margin-bottom: 20px;">Shipping Contact &amp; Address</h4>
          <form class="corporate-form" id="checkoutAddressForm" onsubmit="event.preventDefault(); navigateCheckoutStep(1);">
            @csrf
            <div class="form-row">
              <div class="form-group">
                <label for="shipName">Recipient Name *</label>
                <input type="text" id="shipName" required placeholder="Enter full name...">
              </div>
              <div class="form-group">
                <label for="shipPhone">Mobile Number *</label>
                <input type="tel" id="shipPhone" required placeholder="10-digit number...">
              </div>
            </div>
            <div class="form-group">
              <label for="shipAddress">Delivery Street Address *</label>
              <input type="text" id="shipAddress" required placeholder="Flat, Floor, House number, Street layout...">
            </div>
            <div class="form-row">
              <div class="form-group">
                <label for="shipPin">Pin Code *</label>
                <input type="text" id="shipPin" required placeholder="6-digit code...">
              </div>
              <div class="form-group">
                <label for="shipCity">City *</label>
                <input type="text" id="shipCity" required placeholder="e.g. Mumbai, New Delhi, Bhopal...">
              </div>
            </div>
            <div class="form-group" style="margin-top: 25px;">
              <button type="submit" class="btn-primary" style="width: 100%;">Continue to Date Selection</button>
            </div>
          </form>
        </div>

        <!-- STEP 2 PANEL: SCHEDULE DELIVERY -->
        <div class="checkout-step-panel" id="checkoutStepPanel2">
          <h4 style="font-family: var(--font-serif); font-size: 18px; margin-bottom: 20px;">Select Delivery Date &amp; Time</h4>
          <p style="font-size: 12px; color: var(--charcoal-muted); margin-bottom: 20px;">Select from scheduled courier dates. Fresh gourmet hampers can be hand-delivered.</p>

          <div class="date-selector-grid" id="checkoutDatesGrid">
            <!-- Populated via Javascript -->
          </div>

          <div class="form-group" style="margin-bottom: 25px;">
            <label for="shipTimeSlot">Preferred Delivery Slot</label>
            <select id="shipTimeSlot">
              <option value="9am-1pm">Morning (09:00 AM - 01:00 PM)</option>
              <option value="1pm-6pm" selected>Afternoon (01:00 PM - 06:00 PM)</option>
              <option value="6pm-10pm">Evening Premium (06:00 PM - 10:00 PM)</option>
            </select>
          </div>

          <div class="builder-action-btns">
            <button class="btn-secondary" style="flex: 1;" onclick="navigateCheckoutStep(-1)">Back</button>
            <button class="btn-primary" style="flex: 1;" onclick="navigateCheckoutStep(1)">Proceed to Payment</button>
          </div>
        </div>

        <!-- STEP 3 PANEL: SIMULATED PAYMENT -->
        <div class="checkout-step-panel" id="checkoutStepPanel3">
          <h4 style="font-family: var(--font-serif); font-size: 18px; margin-bottom: 20px;">Secure Gateway Payment</h4>
          <p style="font-size: 12px; color: var(--charcoal-muted); margin-bottom: 25px;">This is a secure gateway transaction. Type any simulated card details to complete.</p>

          <form class="corporate-form" id="checkoutPaymentForm" onsubmit="event.preventDefault(); completeOrder();">
            @csrf
            <div class="form-group">
              <label for="cardNum">Credit / Debit Card Number *</label>
              <div style="position: relative;">
                <input type="text" id="cardNum" required placeholder="4321 8876 5432 0098" maxlength="19">
                <i data-lucide="credit-card" style="position: absolute; right: 12px; top: 12px; color: var(--text-muted); width: 18px;"></i>
              </div>
            </div>
            <div class="form-row">
              <div class="form-group">
                <label for="cardExp">Expiry Date *</label>
                <input type="text" id="cardExp" required placeholder="MM/YY" maxlength="5">
              </div>
              <div class="form-group">
                <label for="cardCvv">CVV *</label>
                <input type="password" id="cardCvv" required placeholder="123" maxlength="3">
              </div>
            </div>

            <div class="builder-action-btns" style="margin-top: 30px;">
              <button type="button" class="btn-secondary" style="flex: 1;" onclick="navigateCheckoutStep(-1)">Back</button>
              <button type="submit" class="btn-primary" style="flex: 1; display: flex; align-items: center; justify-content: center; gap: 8px;">
                Pay <span id="paymentSubmitBtnTotal">₹0</span>
              </button>
            </div>
          </form>
        </div>

        <!-- STEP 4 PANEL: ORDER CONFIRMED SUCCESS -->
        <div class="checkout-step-panel" id="checkoutStepPanel4">
          <div class="checkout-success-view">
            <div class="success-icon-wrapper">
              <i data-lucide="check-circle" style="width: 70px; height: 70px; stroke-width: 1.5;"></i>
            </div>
            <h3 class="success-title">Order Placed!</h3>
            <p class="success-text">Thank you for your order. We are packaging your custom Taupha gifts with love. Your receipt and tracking updates have been sent to your mobile.</p>

            <div class="order-tracking">
              <span style="font-size: 11px; text-transform: uppercase; font-weight: 600; color: var(--accent-gold-dark); display: block; margin-bottom: 20px;">Order Delivery Status</span>
              <div class="tracking-steps">
                <div class="track-step completed">
                  <div class="track-icon"><i data-lucide="check" style="width: 16px;"></i></div>
                  <span class="track-label">Ordered</span>
                </div>
                <div class="track-step active">
                  <div class="track-icon"><i data-lucide="package" style="width: 16px;"></i></div>
                  <span class="track-label">Packaging</span>
                </div>
                <div class="track-step">
                  <div class="track-icon"><i data-lucide="truck" style="width: 16px;"></i></div>
                  <span class="track-label">Shipping</span>
                </div>
                <div class="track-step">
                  <div class="track-icon"><i data-lucide="home" style="width: 16px;"></i></div>
                  <span class="track-label">Delivered</span>
                </div>
              </div>
            </div>

            <button class="btn-secondary" style="margin-top: 30px;" onclick="closeCheckoutAndReset()">Return to Store</button>
          </div>
        </div>

      </div>

      <!-- Checkout right side summary column -->
      <div class="checkout-summary-panel">
        <h3 class="checkout-summary-title">Summary</h3>

        <div class="checkout-summary-list" id="checkoutSummaryItemsList">
          <!-- Dynamically populated list of items -->
        </div>

        <div style="border-top: 1px solid #ebdcb8; padding-top: 20px; margin-top: 20px;">
          <div style="display: flex; justify-content: space-between; font-size: 12px; margin-bottom: 8px;">
            <span>Subtotal:</span>
            <span id="chkSubtotal">₹0</span>
          </div>
          <div style="display: flex; justify-content: space-between; font-size: 12px; margin-bottom: 8px;">
            <span>Delivery:</span>
            <span style="color: #2e7d32; font-weight: 500;">FREE</span>
          </div>
          <div style="display: flex; justify-content: space-between; font-size: 16px; font-weight: 700; margin-top: 15px; padding-top: 15px; border-top: 1px dashed #dfdae3; color: var(--primary-red);">
            <span>Total:</span>
            <span id="chkGrandTotal">₹0</span>
          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- 3. PREMIUM PRODUCT DETAIL QUICK VIEW MODAL -->
  <div class="checkout-modal-overlay" id="productDetailModalOverlay">
    <div class="checkout-modal" style="max-height: 700px; grid-template-columns: 1.2fr 1fr;">

      <!-- Product image display -->
      <div style="background: var(--bg-cream); display: flex; align-items: center; justify-content: center; overflow: hidden; position: relative;">
        <img id="detailModalImage" src="https://images.unsplash.com/photo-1549465220-1a8b9238cd48?q=80&w=600&auto=format&fit=crop" alt="" style="width: 100%; height: 100%; object-fit: cover;">
        <button class="checkout-close-btn" id="productDetailCloseBtn" onclick="closeProductDetailModal()" style="position: absolute; top: 15px; left: 15px; background: rgba(255,255,255,0.85); border-radius: 50%;" title="Close">
          <i data-lucide="x" style="width: 16px; height: 16px;"></i>
        </button>
      </div>

      <!-- Product content details -->
      <div style="padding: 40px; display: flex; flex-direction: column; overflow-y: auto; background: var(--bg-white);">
        <span class="product-category" id="detailModalCategory">Curated Hamper</span>
        <h2 class="section-title" id="detailModalName" style="font-size: 24px; line-height: 1.2; margin-top: 5px; margin-bottom: 12px;"></h2>

        <div class="product-rating" style="margin-bottom: 20px;">
          <i data-lucide="star" style="fill: var(--accent-gold); width: 14px; height: 14px; stroke: none;"></i>
          <strong id="detailModalRating">4.9</strong>
          <span id="detailModalReviewsCount">(120 reviews)</span>
        </div>

        <div class="product-price" style="font-size: 24px; margin-bottom: 20px;" id="detailModalPrice">₹0</div>

        <div style="border-top: 1px solid #ebdcb8; border-bottom: 1px solid #ebdcb8; padding: 15px 0; margin-bottom: 20px;">
          <h4 style="font-family: var(--font-serif); font-size: 13px; text-transform: uppercase; margin-bottom: 8px; letter-spacing: 1px; color: var(--accent-gold-dark);">Description</h4>
          <p id="detailModalDescription" style="font-size: 12px; color: var(--charcoal-muted); line-height: 1.6;"></p>
        </div>

        <div style="margin-bottom: 25px;">
          <h4 style="font-family: var(--font-serif); font-size: 13px; text-transform: uppercase; margin-bottom: 10px; letter-spacing: 1px; color: var(--accent-gold-dark);">What's Inside</h4>
          <ul id="detailModalContentsList" style="font-size: 11px; color: var(--charcoal-muted); padding-left: 20px; line-height: 1.8;">
            <!-- Injected via JS -->
          </ul>
        </div>

        <div style="margin-top: auto; display: flex; gap: 15px;">
          <button class="btn-primary" id="detailModalAddBtn" style="flex: 1;">Add To Bag</button>
        </div>
      </div>

    </div>
  </div>

  <!-- 4. CORPORATE INQUIRY PROPOSAL DETAILS MODAL -->
  <div class="checkout-modal-overlay" id="corporateInquiryModalOverlay">
    <div class="checkout-modal corp-modal-grid" style="display: grid; grid-template-columns: 1fr 1.2fr; max-width: 1000px; width: 95%; background: #fff; border-radius: 12px; overflow: hidden; position: relative; max-height: 90vh; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">

      <!-- Close Button -->
      <button class="checkout-close-btn" onclick="closeCorporateModal()" style="position: absolute; top: 15px; right: 15px; background: #faf8f5; border: 1px solid #ebdcb8; border-radius: 50%; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; cursor: pointer; z-index: 10;" title="Close">
        <i data-lucide="x" style="width: 16px; height: 16px; color: #333;"></i>
      </button>

      <!-- Left Column: Product Info -->
      <div style="background: var(--bg-cream); padding: 30px; display: flex; flex-direction: column; overflow-y: auto;">
        <img id="corpModalImage" src="" alt="" style="width: 100%; aspect-ratio: 1.2; object-fit: cover; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
        <span class="product-category" style="font-size: 11px; text-transform: uppercase; letter-spacing: 1.5px; color: var(--accent-gold); font-weight: 600;" id="corpModalCategory">Corporate Gifting</span>
        <h2 id="corpModalName" style="font-family: var(--font-serif); font-size: 26px; color: var(--charcoal); margin: 5px 0 15px 0; line-height: 1.2; font-weight: 600;"></h2>
        <p id="corpModalDesc" style="font-size: 13.5px; line-height: 1.6; color: #555; margin-bottom: 15px;"></p>

        <div style="background: #fff; padding: 15px; border-radius: 8px; border: 1px solid #f0edf8; margin-top: auto;">
          <h4 style="font-size: 13px; font-weight: 600; margin-bottom: 8px; color: var(--charcoal);">Custom Services Included:</h4>
          <ul style="font-size: 12px; color: #666; margin: 0; padding-left: 18px; line-height: 1.8;">
            <li>Custom Company Logo Debossing / UV Print</li>
            <li>Dedicated Account Manager Support</li>
            <li>Doorstep Pan-India Bulk Delivery</li>
            <li>Custom Message Card &amp; Premium Packaging</li>
          </ul>
        </div>
      </div>

      <!-- Right Column: Corporate Inquiry Form -->
      <div style="padding: 35px; overflow-y: auto; background: #fff;">
        <h3 style="font-family: var(--font-serif); font-size: 22px; margin-bottom: 8px; color: var(--charcoal);">Request Bulk Quote &amp; Digital Mockup</h3>
        <p style="font-size: 12.5px; color: #777; margin-bottom: 20px;">Receive our official catalog, volume price slabs, and a 3D digital mockup within 2 hours.</p>

        <!-- Connected to Laravel Inquiry Endpoint -->
        <form class="corporate-form" id="corpInquiryForm" action="{{ url('/inquiry') }}" method="POST" onsubmit="event.preventDefault(); handleProposalSubmit(this);" style="display: flex; flex-direction: column; gap: 15px;">
          @csrf
          <input type="hidden" id="corpProductRef" value="">
          <input type="hidden" id="corpCategoryRef" name="category" value="">

          <!-- Product / Project Details -->
          <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
            <label for="corpProductInput" style="font-size: 11px; font-weight: 600; color: #475569;">Product / Project Details *</label>
            <input type="text" id="corpProductInput" name="product_name" required placeholder="Product or project details..." style="padding: 10px; border-radius: 6px; border: 1px solid #ddd; font-size: 13px; font-family: inherit; font-weight: 600; color: var(--charcoal);">
          </div>

          <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
            <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
              <label for="corpName" style="font-size: 11px; font-weight: 600; color: #666;">Contact Name *</label>
              <input type="text" id="corpName" name="name" required placeholder="Full name..." style="padding: 10px; border-radius: 6px; border: 1px solid #ddd; font-size: 13px; font-family: inherit;">
            </div>
            <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
              <label for="corpPhone" style="font-size: 11px; font-weight: 600; color: #666;">Mobile / WhatsApp *</label>
              <input type="tel" id="corpPhone" name="phone" required placeholder="10-digit number..." style="padding: 10px; border-radius: 6px; border: 1px solid #ddd; font-size: 13px; font-family: inherit;">
            </div>
          </div>
          <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
            <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
              <label for="corpEmail" style="font-size: 11px; font-weight: 600; color: #666;">Official Email *</label>
              <input type="email" id="corpEmail" name="email" required placeholder="name@company.com" style="padding: 10px; border-radius: 6px; border: 1px solid #ddd; font-size: 13px; font-family: inherit;">
            </div>
            <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
              <label for="corpLocation" style="font-size: 11px; font-weight: 600; color: #666;">City / Delivery Location</label>
              <input type="text" id="corpLocation" name="location" placeholder="e.g. Bhopal, Indore, Delhi..." style="padding: 10px; border-radius: 6px; border: 1px solid #ddd; font-size: 13px; font-family: inherit;">
            </div>
          </div>
          <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
            <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
              <label for="corpCompany" style="font-size: 11px; font-weight: 600; color: #666;">Company / Organization</label>
              <input type="text" id="corpCompany" name="company_name" placeholder="Company or school name..." style="padding: 10px; border-radius: 6px; border: 1px solid #ddd; font-size: 13px; font-family: inherit;">
            </div>
            <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
              <label for="corpQuantity" style="font-size: 11px; font-weight: 600; color: #666;">Estimated Quantity *</label>
              <select id="corpQuantity" name="quantity" required style="padding: 10px; border-radius: 6px; border: 1px solid #ddd; font-size: 13px; font-family: inherit;">
                <option value="" disabled selected>Select quantity...</option>
                <option value="50-100">50 to 100 Units</option>
                <option value="101-250">101 to 250 Units</option>
                <option value="251-500">251 to 500 Units</option>
                <option value="500+">500+ Units (Enterprise Bulk)</option>
              </select>
            </div>
          </div>
          <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
            <label for="corpBudget" style="font-size: 11px; font-weight: 600; color: #666;">Est. Budget per Unit *</label>
            <select id="corpBudget" name="budget" required style="padding: 10px; border-radius: 6px; border: 1px solid #ddd; font-size: 13px; font-family: inherit;">
              <option value="" disabled selected>Select budget range...</option>
              <option value="100-250">₹100 - ₹250 (Keychains / Card Cases)</option>
              <option value="250-500">₹250 - ₹500 (Executive Diaries / Leather Items)</option>
              <option value="500-1000">₹500 - ₹1000 (3-in-1 Combo Box Sets)</option>
              <option value="1000+">₹1000+ (Smart Tech & Luxury Gift Trunks)</option>
            </select>
          </div>
          <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
            <label for="corpMessage" style="font-size: 11px; font-weight: 600; color: #666;">Detailed Requirements *</label>
            <textarea id="corpMessage" name="message" rows="3" required placeholder="Mention products needed (Diaries, Keychains, Card Holders, or 3-in-1 Sets), branding details, delivery city..." style="padding: 10px; border-radius: 6px; border: 1px solid #ddd; font-size: 13px; font-family: inherit; resize: none;"></textarea>
          </div>
          <button type="submit" class="btn-primary" style="width: 100%; padding: 12px; background: var(--primary-red); color: #fff; font-weight: 600; border: none; border-radius: 6px; cursor: pointer; transition: background 0.3s;">
            Submit Inquiry
          </button>
        </form>
      </div>

    </div>
  </div>

  <!-- Footer -->
  <footer>
    <div class="container">
      <div class="footer-top">

        <!-- Column 1: Brand -->
        <div class="footer-col footer-brand">
          <a href="{{ url('/') }}" class="footer-logo">
            <img src="{{ asset('logo-white.svg') }}" alt="Taupha Crafted For You Logo">
          </a>
          <p>
            Taupha is a premier customized gifting boutique specializing in corporate diaries, personalized keychains, luxury card holders, 3-in-1 executive gift sets, and handcrafted corporate solutions. We focus on premium quality, custom branding and timely delivery across India.
          </p>
        </div>

        <!-- Column 2: Our Core Products -->
        <div class="footer-col">
          <h3>Our Products</h3>
          <ul>
            <li><a href="{{ url('/diaries') }}">Executive Diaries &amp; Planners</a></li>
            <li><a href="{{ url('/keychains') }}">Custom Engraved Keychains</a></li>
            <li><a href="{{ url('/card-holders') }}">RFID Card Holders &amp; Wallets</a></li>
            <li><a href="{{ url('/corporate') }}">3-in-1 Executive Combo Sets</a></li>
            <li><a href="{{ url('/cakes') }}">Cakes &amp; Celebration Hampers</a></li>
            <li><a href="{{ url('/about') }}#past-work">Our Past Work &amp; Portfolio</a></li>
            <li><a href="{{ url('/about') }}#clients">Our Esteemed Clients</a></li>
          </ul>
        </div>

        <!-- Column 3: Contact Info -->
        <div class="footer-col">
          <h3>Contact Us</h3>
          <ul style="opacity: 0.85; line-height: 1.8; font-size: 13px; list-style: none; padding-left: 0;">
            <li style="margin-bottom: 10px; font-weight: 600; color: var(--accent-gold);">JATIN MODI <span style="font-weight: 300; font-size: 12px; color: #fff;">(Founder)</span></li>
            <li style="margin-bottom: 8px;">
              <a href="tel:+918103078011" style="display: inline-flex; align-items: center; gap: 6px; color: #fff; text-decoration: none;">
                <i data-lucide="phone" style="width: 12px; height: 12px; color: var(--accent-gold);"></i>+91 81030 78011
              </a>
            </li>
            <li style="margin-bottom: 8px;">
              <a href="tel:+919340873131" style="display: inline-flex; align-items: center; gap: 6px; color: #fff; text-decoration: none;">
                <i data-lucide="phone" style="width: 12px; height: 12px; color: var(--accent-gold);"></i>+91 93408 73131
              </a>
            </li>
            <li style="margin-bottom: 8px;">
              <a href="mailto:contact@taupha.com" style="display: inline-flex; align-items: center; gap: 6px; color: #fff; text-decoration: none;">
                <i data-lucide="mail" style="width: 12px; height: 12px; color: var(--accent-gold);"></i>contact@taupha.com
              </a>
            </li>
            <li style="margin-bottom: 8px;">
              <a href="mailto:jatin@taupha.com" style="display: inline-flex; align-items: center; gap: 6px; color: #fff; text-decoration: none;">
                <i data-lucide="mail" style="width: 12px; height: 12px; color: var(--accent-gold);"></i>jatin@taupha.com
              </a>
            </li>
            <li style="margin-top: 10px; line-height: 1.4; display: inline-flex; align-items: flex-start; gap: 6px; color: #fff;">
              <i data-lucide="map-pin" style="width: 12px; height: 12px; color: var(--accent-gold); flex-shrink: 0; margin-top: 2px;"></i>
              <span>DK-4, 215 Danish Kunj, Kolar Road, Bhopal - 462042 (M.P.)</span>
            </li>
          </ul>
        </div>

        <!-- Column 4: Social Media -->
        <div class="footer-col">
          <h3>Connect With Us</h3>
          <p style="font-size: 12px; opacity: 0.7; margin-bottom: 15px; line-height: 1.4;">Follow us on social media for our latest collections, premium hampers, and luxury updates:</p>
          <div class="footer-social-icons">
            <a href="https://www.facebook.com/" target="_blank" class="social-icon facebook" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="https://www.instagram.com/taupha?utm_source=qr" target="_blank" class="social-icon instagram" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
            <a href="https://twitter.com/" target="_blank" class="social-icon twitter" aria-label="Twitter"><i class="fa-brands fa-x-twitter"></i></a>
            <a href="https://www.linkedin.com/" target="_blank" class="social-icon linkedin" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
            <a href="https://www.youtube.com/" target="_blank" class="social-icon youtube" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
          </div>
        </div>

      </div>

      <div class="footer-bottom">
        <p>&copy; {{ date('Y') }} Taupha Gifting Boutique. Managed by Act T Connect. All rights reserved.</p>
      </div>
    </div>
  </footer>

  <!-- App Core JS script with cache buster -->
  <script src="{{ asset('app.js') }}?v={{ file_exists(public_path('app.js')) ? filemtime(public_path('app.js')) : time() }}"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      if (typeof lucide !== 'undefined') {
        lucide.createIcons();
      }
    });
  </script>

  @stack('scripts')
</body>

</html>
