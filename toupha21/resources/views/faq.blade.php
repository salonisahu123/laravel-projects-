@extends('layouts.app')

@section('title', 'Frequently Asked Questions | Taupha Luxury Gifting')
@section('meta_description', 'Find answers regarding delivery timelines, custom packaging studio, bulk shipments, and submitting enquiries at Taupha.')

@push('styles')
<style>
  .faq-container {
    display: flex;
    flex-direction: column;
    gap: 16px;
    margin-top: 30px;
  }
  .faq-item {
    background: #ffffff;
    border: 1px solid #ebdcb8;
    border-radius: 10px;
    overflow: hidden;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(0,0,0,0.03);
  }
  .faq-item.active {
    border-color: var(--accent-gold);
    box-shadow: 0 4px 15px rgba(183, 149, 11, 0.08);
  }
  .faq-header {
    padding: 20px 24px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    cursor: pointer;
    user-select: none;
  }
  .faq-header h3 {
    font-family: var(--font-sans);
    font-size: 16px;
    font-weight: 600;
    color: var(--charcoal);
    margin: 0;
    padding-right: 20px;
    line-height: 1.4;
  }
  .faq-header i, .faq-header svg {
    transition: transform 0.3s ease;
    flex-shrink: 0;
    color: var(--accent-gold);
    width: 20px;
    height: 20px;
  }
  .faq-item.active .faq-header i, .faq-item.active .faq-header svg {
    transform: rotate(180deg);
  }
  .faq-content {
    display: none;
    padding: 16px 24px 22px;
    border-top: 1px solid #f6f0e2;
    font-size: 14px;
    line-height: 1.75;
    color: #555;
  }
  .faq-content p {
    margin: 0;
  }
  .faq-item.active .faq-content {
    display: block;
  }
</style>
@endpush

@section('content')
<!-- FAQ Page Content -->
<section class="section-padding" style="background: var(--bg-cream); min-height: 60vh;">
  <div class="container" style="max-width: 900px;">
    <div style="text-align: center; margin-bottom: 50px;">
      <span class="section-subtitle">Got Questions?</span>
      <h2 class="section-title">Frequently Asked Questions</h2>
      <p style="font-size: 14.5px; color: var(--charcoal-muted); max-width: 650px; margin: 10px auto 0;">Find answers regarding delivery timelines, custom packaging studio, bulk shipments, and submitting enquiries.</p>
    </div>

    <div class="faq-container">
      <!-- Item 1 -->
      <div class="faq-item active">
        <div class="faq-header">
          <h3>What are the delivery timelines for custom personalized hampers?</h3>
          <i data-lucide="chevron-down"></i>
        </div>
        <div class="faq-content">
          <p>For custom personalization hampers created via our Create Your Own Hamper studio: Orders placed before 12:00 PM are prepared, wax-sealed, and dispatched on the same evening. Delivery within metro cities takes 24 to 48 hours depending on the chosen date tile. Standard locations nationwide are completed in 3 to 5 business days.</p>
        </div>
      </div>

      <!-- Item 2 -->
      <div class="faq-item">
        <div class="faq-header">
          <h3>Can I brand the gift boxes with corporate logos?</h3>
          <i data-lucide="chevron-down"></i>
        </div>
        <div class="faq-content">
          <p>Absolutely! For corporate orders exceeding 50 units, we provide specialized logo integration services. This includes engraving logos on wooden pine boxes, laser-cutting leather tags, embossing logo branding on ribbons, and print-customizing greeting cards. Please submit a request on our Corporate Gifts page to receive custom digital layout mockups.</p>
        </div>
      </div>

      <!-- Item 3 -->
      <div class="faq-item">
        <div class="faq-header">
          <h3>How do I submit an enquiry for a gift hamper?</h3>
          <i data-lucide="chevron-down"></i>
        </div>
        <div class="faq-content">
          <p>To enquire about any of our luxury gift hampers, simply click on the hamper you like and click "Add to Enquiry List". Once you have selected all the items you are interested in, click on the Enquiry List icon in the top right corner and click "Proceed to Enquiry" to submit your contact details. Our gifting executive will reach out to you via WhatsApp or call within 2 hours to confirm your custom requirements and assist you further.</p>
        </div>
      </div>

      <!-- Item 4 -->
      <div class="faq-item">
        <div class="faq-header">
          <h3>How does the 1% midday meal charity scheme work?</h3>
          <i data-lucide="chevron-down"></i>
        </div>
        <div class="faq-content">
          <p>At Taupha, we believe in giving back. 1% of the total revenue generated from all consumer and corporate orders is pooled monthly and donated directly to educational foundations that provide hot meals and learning kits to school children in rural India. Every 8 hampers sold help support a child's holistic growth and nutrition.</p>
        </div>
      </div>
    </div>

  </div>
</section>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const headers = document.querySelectorAll('.faq-header');
    headers.forEach(header => {
      header.addEventListener('click', function () {
        const item = this.closest('.faq-item');
        const isActive = item.classList.contains('active');
        
        // Optional accordion single-open behavior:
        // document.querySelectorAll('.faq-item').forEach(i => i.classList.remove('active'));
        
        if (isActive) {
          item.classList.remove('active');
        } else {
          item.classList.add('active');
        }
      });
    });
  });
</script>
@endpush
