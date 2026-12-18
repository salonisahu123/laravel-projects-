@extends('layouts.app')

@section('title', 'Contact Us | Taupha Premium Gifts')

@section('content')
<section class="section-padding">
      <div class="container" style="max-width: 1200px;">
        <div style="text-align: center; margin-bottom: 35px;">
          <span class="section-subtitle">Get In Touch</span>
          <h2 class="section-title">Contact Our Gifting Concierge</h2>
          <p style="color: var(--charcoal-muted); font-size: 14.5px; max-width: 650px; margin: 0 auto;">Have questions about our custom Diaries, Keychains, Card Holders, or 3-in-1 Executive Combos? Drop us a line below or connect via WhatsApp &amp; Phone.</p>
        </div>

        <!-- Quick Contact Channels -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 35px;">
          <a href="https://www.instagram.com/taupha?utm_source=qr" target="_blank" style="background: linear-gradient(135deg, #fff0f5, #ffffff); border: 1px solid #f9c2d5; border-radius: 12px; padding: 20px; text-decoration: none; display: flex; align-items: center; gap: 14px; transition: transform 0.2s, box-shadow 0.2s; box-shadow: 0 4px 15px rgba(225,48,108,0.08);" onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform='translateY(0)'">
            <div style="width: 44px; height: 44px; border-radius: 50%; background: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888); display: flex; align-items: center; justify-content: center; color: #fff; font-size: 20px; flex-shrink: 0;">
              <i class="fa-brands fa-instagram"></i>
            </div>
            <div>
              <span style="display: block; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: #b8256f; font-weight: 600;">Instagram</span>
              <strong style="color: var(--charcoal-dark); font-size: 15px;">@taupha</strong>
            </div>
          </a>

          <a href="https://wa.me/919340873131" target="_blank" style="background: linear-gradient(135deg, #f0fff4, #ffffff); border: 1px solid #bbf7d0; border-radius: 12px; padding: 20px; text-decoration: none; display: flex; align-items: center; gap: 14px; transition: transform 0.2s, box-shadow 0.2s; box-shadow: 0 4px 15px rgba(37,211,102,0.08);" onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform='translateY(0)'">
            <div style="width: 44px; height: 44px; border-radius: 50%; background: #25D366; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 20px; flex-shrink: 0;">
              <i class="fa-brands fa-whatsapp"></i>
            </div>
            <div>
              <span style="display: block; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: #15803d; font-weight: 600;">WhatsApp</span>
              <strong style="color: var(--charcoal-dark); font-size: 14px;">+91 93408 73131</strong>
            </div>
          </a>

          <a href="tel:+918103078011" style="background: linear-gradient(135deg, #fefce8, #ffffff); border: 1px solid #fde68a; border-radius: 12px; padding: 20px; text-decoration: none; display: flex; align-items: center; gap: 14px; transition: transform 0.2s, box-shadow 0.2s; box-shadow: 0 4px 15px rgba(217,119,6,0.08);" onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform='translateY(0)'">
            <div style="width: 44px; height: 44px; border-radius: 50%; background: #c59b27; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 18px; flex-shrink: 0;">
              <i data-lucide="phone"></i>
            </div>
            <div>
              <span style="display: block; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: #b45309; font-weight: 600;">Call Us</span>
              <strong style="color: var(--charcoal-dark); font-size: 14px;">+91 81030 78011</strong>
            </div>
          </a>

          <a href="mailto:contact@taupha.com" style="background: linear-gradient(135deg, #eff6ff, #ffffff); border: 1px solid #bfdbfe; border-radius: 12px; padding: 20px; text-decoration: none; display: flex; align-items: center; gap: 14px; transition: transform 0.2s, box-shadow 0.2s; box-shadow: 0 4px 15px rgba(37,99,235,0.08);" onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform='translateY(0)'">
            <div style="width: 44px; height: 44px; border-radius: 50%; background: #2563eb; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 18px; flex-shrink: 0;">
              <i data-lucide="mail"></i>
            </div>
            <div>
              <span style="display: block; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: #1d4ed8; font-weight: 600;">Email</span>
              <strong style="color: var(--charcoal-dark); font-size: 14px;">contact@taupha.com</strong>
            </div>
          </a>
        </div>

        <!-- 2-COLUMN SPLIT: FORM (LEFT) + GOOGLE MAP & STUDIO LOCATION (RIGHT) -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; align-items: stretch;" class="contact-split-grid">
          
          <!-- Column 1: Compact, Sleek Proposal & Inquiry Form -->
          <div style="background: var(--bg-white); border: 1px solid #ebdcb8; padding: 32px 28px; border-radius: 16px; box-shadow: var(--shadow-premium); display: flex; flex-direction: column; justify-content: space-between;">
            <div>
              <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 6px;">
                <span style="font-size: 11px; text-transform: uppercase; letter-spacing: 1.5px; color: var(--primary-red); font-weight: 700;">Direct Message</span>
              </div>
              <h3 style="font-family: var(--font-serif); font-size: 22px; color: var(--charcoal); margin: 0 0 8px 0; font-weight: 600;">Request Custom Proposal</h3>
              <p style="font-size: 13px; color: var(--charcoal-muted); margin-bottom: 20px; line-height: 1.4;">Submit your requirements below and our team will get back to you with free 3D digital mockups &amp; custom pricing within 2 hours.</p>

              <form class="corporate-form" onsubmit="event.preventDefault(); handleProposalSubmit(this);" style="display: flex; flex-direction: column; gap: 14px;">
                @csrf
                <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                  <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
                    <label style="font-weight: 600; font-size: 12.5px; color: var(--charcoal);">Your Name *</label>
                    <input type="text" name="name" required placeholder="Enter full name..." style="width: 100%; padding: 11px 14px; border: 1px solid #ebdcb8; border-radius: 8px; font-size: 13.5px; font-family: inherit; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='var(--primary-red)'" onblur="this.style.borderColor='#ebdcb8'">
                  </div>
                  <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
                    <label style="font-weight: 600; font-size: 12.5px; color: var(--charcoal);">Mobile / WhatsApp *</label>
                    <input type="tel" name="phone" required placeholder="10-digit number..." style="width: 100%; padding: 11px 14px; border: 1px solid #ebdcb8; border-radius: 8px; font-size: 13.5px; font-family: inherit; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='var(--primary-red)'" onblur="this.style.borderColor='#ebdcb8'">
                  </div>
                </div>

                <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                  <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
                    <label style="font-weight: 600; font-size: 12.5px; color: var(--charcoal);">Product / Project Details *</label>
                    <input type="text" name="product_name" required value="Custom Corporate Gifting" placeholder="e.g. Executive Combos / Diaries..." style="width: 100%; padding: 11px 14px; border: 1px solid #ebdcb8; border-radius: 8px; font-size: 13.5px; font-family: inherit; outline: none; font-weight: 600; transition: border-color 0.2s;" onfocus="this.style.borderColor='var(--primary-red)'" onblur="this.style.borderColor='#ebdcb8'">
                  </div>
                  <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
                    <label style="font-weight: 600; font-size: 12.5px; color: var(--charcoal);">Interested Category *</label>
                    <select name="category" required style="width: 100%; padding: 11px 14px; border: 1px solid #ebdcb8; border-radius: 8px; font-size: 13.5px; font-family: inherit; background: #fff; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='var(--primary-red)'" onblur="this.style.borderColor='#ebdcb8'">
                      <option value="3-in-1 Executive Combos">3-in-1 Executive Combos (Diary + Keychain + Card Holder)</option>
                      <option value="Executive Diaries & Planners">Executive Diaries &amp; Planners</option>
                      <option value="Personalized Keychains">Personalized Keychains &amp; Keyrings</option>
                      <option value="RFID Card Holders">RFID Card Holders &amp; Wallets</option>
                      <option value="Bulk Corporate Custom Order">Bulk Corporate Custom Order</option>
                    </select>
                  </div>
                </div>

                <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                  <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
                    <label style="font-weight: 600; font-size: 12.5px; color: var(--charcoal);">Email Address</label>
                    <input type="email" name="email" placeholder="name@company.com..." style="width: 100%; padding: 11px 14px; border: 1px solid #ebdcb8; border-radius: 8px; font-size: 13.5px; font-family: inherit; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='var(--primary-red)'" onblur="this.style.borderColor='#ebdcb8'">
                  </div>
                  <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
                    <label style="font-weight: 600; font-size: 12.5px; color: var(--charcoal);">City / Location</label>
                    <input type="text" name="location" placeholder="e.g. Bhopal, Indore, Delhi..." style="width: 100%; padding: 11px 14px; border: 1px solid #ebdcb8; border-radius: 8px; font-size: 13.5px; font-family: inherit; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='var(--primary-red)'" onblur="this.style.borderColor='#ebdcb8'">
                  </div>
                </div>

                <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                  <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
                    <label style="font-weight: 600; font-size: 12.5px; color: var(--charcoal);">Company / Organization</label>
                    <input type="text" name="company_name" placeholder="Company or school name..." style="width: 100%; padding: 11px 14px; border: 1px solid #ebdcb8; border-radius: 8px; font-size: 13.5px; font-family: inherit; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='var(--primary-red)'" onblur="this.style.borderColor='#ebdcb8'">
                  </div>
                  <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
                    <label style="font-weight: 600; font-size: 12.5px; color: var(--charcoal);">Estimated Quantity</label>
                    <input type="text" name="quantity" placeholder="e.g. 50 pcs, 100 pcs, 500+..." style="width: 100%; padding: 11px 14px; border: 1px solid #ebdcb8; border-radius: 8px; font-size: 13.5px; font-family: inherit; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='var(--primary-red)'" onblur="this.style.borderColor='#ebdcb8'">
                  </div>
                </div>

                <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
                  <label style="font-weight: 600; font-size: 12.5px; color: var(--charcoal);">Your Message / Custom Request *</label>
                  <textarea name="message" required placeholder="Specify quantity, customization/logo details, or delivery deadline..." style="width: 100%; padding: 11px 14px; border: 1px solid #ebdcb8; border-radius: 8px; height: 95px; resize: vertical; font-family: inherit; font-size: 13px; line-height: 1.5; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='var(--primary-red)'" onblur="this.style.borderColor='#ebdcb8'"></textarea>
                </div>

                <button type="submit" class="btn-primary" style="width: 100%; padding: 13px; font-size: 14.5px; font-weight: 700; display: flex; align-items: center; justify-content: center; gap: 8px; margin-top: 5px; cursor: pointer; border-radius: 8px; box-shadow: 0 4px 15px rgba(227,6,19,0.25);">
                  <i data-lucide="send" style="width: 16px; height: 16px;"></i> Send Message
                </button>
              </form>
            </div>
          </div>

          <!-- Column 2: Interactive Google Map & Studio Office Details -->
          <div style="background: var(--bg-white); border: 1px solid #ebdcb8; padding: 28px; border-radius: 16px; box-shadow: var(--shadow-premium); display: flex; flex-direction: column; justify-content: space-between;">
            <div>
              <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 6px;">
                <span style="font-size: 11px; text-transform: uppercase; letter-spacing: 1.5px; color: var(--accent-gold-dark); font-weight: 700;">Factory &amp; Experience Studio</span>
              </div>
              <h3 style="font-family: var(--font-serif); font-size: 22px; color: var(--charcoal); margin: 0 0 8px 0; font-weight: 600;">Visit Taupha in Bhopal</h3>
              <p style="font-size: 13px; color: var(--charcoal-muted); margin-bottom: 16px; line-height: 1.4;">Experience our material swatches, live laser engraving samples, and sample 3-in-1 combo gift boxes in person.</p>
              
              <!-- Responsive Embedded Google Map -->
              <div style="width: 100%; height: 210px; border-radius: 12px; overflow: hidden; border: 1.5px solid #ebdcb8; box-shadow: 0 3px 12px rgba(0,0,0,0.06); margin-bottom: 18px; position: relative;">
                <iframe 
                  title="Taupha Bhopal Location Map"
                  src="https://maps.google.com/maps?q=DK-4%2C%20215%20Danish%20Kunj%2C%20Kolar%20Road%2C%20Bhopal%20462042&t=&z=15&ie=UTF8&iwloc=&output=embed" 
                  width="100%" 
                  height="100%" 
                  style="border:0; display: block;" 
                  allowfullscreen="" 
                  loading="lazy" 
                  referrerpolicy="no-referrer-when-downgrade">
                </iframe>
              </div>

              <!-- Location & Store Hours Information -->
              <div style="display: flex; flex-direction: column; gap: 10px; background: var(--bg-cream); padding: 14px 16px; border-radius: 10px; border: 1px solid #ebdcb8;">
                <div style="display: flex; align-items: flex-start; gap: 10px;">
                  <div style="width: 28px; height: 28px; border-radius: 50%; background: rgba(227,6,19,0.1); color: var(--primary-red); display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-top: 2px;">
                    <i data-lucide="map-pin" style="width: 15px; height: 15px;"></i>
                  </div>
                  <div>
                    <strong style="font-size: 13px; color: var(--charcoal-dark); display: block;">Workshop &amp; Studio Address:</strong>
                    <span style="font-size: 12.5px; color: #555; line-height: 1.35;">DK-4, 215 Danish Kunj, Kolar Road, Bhopal - 462042 (M.P.), India</span>
                  </div>
                </div>

                <div style="display: flex; align-items: flex-start; gap: 10px;">
                  <div style="width: 28px; height: 28px; border-radius: 50%; background: rgba(197,155,39,0.1); color: #b45309; display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-top: 2px;">
                    <i data-lucide="clock" style="width: 15px; height: 15px;"></i>
                  </div>
                  <div>
                    <strong style="font-size: 13px; color: var(--charcoal-dark); display: block;">Working Hours:</strong>
                    <span style="font-size: 12.5px; color: #555;">Monday – Saturday: 10:00 AM – 8:00 PM (IST)</span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Action Buttons: Google Maps Navigation & WhatsApp -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top: 16px;">
              <a href="https://maps.google.com/?q=DK-4,+215+Danish+Kunj,+Kolar+Road,+Bhopal+-+462042" target="_blank" class="btn-gold" style="padding: 11px; font-size: 12.5px; text-decoration: none; display: flex; align-items: center; justify-content: center; gap: 6px; border-radius: 8px; text-align: center;">
                <i data-lucide="navigation" style="width: 14px; height: 14px;"></i> Open in Maps
              </a>
              <a href="https://wa.me/919340873131" target="_blank" style="background: #25D366; color: #fff; padding: 11px; font-size: 12.5px; font-weight: 700; text-decoration: none; display: flex; align-items: center; justify-content: center; gap: 6px; border-radius: 8px; text-align: center; box-shadow: 0 4px 12px rgba(37,211,102,0.25);">
                <i class="fa-brands fa-whatsapp" style="font-size: 15px;"></i> WhatsApp
              </a>
            </div>
          </div>

        </div>
      </div>
    </section>
@endsection
