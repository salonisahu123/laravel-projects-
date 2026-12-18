@extends('layouts.app')

@section('title', 'Contact Us | SR Group of Institutions (College of Pharmacy), Jhansi')
@section('meta_description', 'Contact SR Group of Institutions (College of Pharmacy), Jhansi. Helpline: +919889032645, Email: srgi.directorph@gmail.com, Location: NH-75, Gwalior Road, Jhansi.')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/contact-cse.css') }}?v={{ filemtime(public_path('css/contact-cse.css')) }}">
@endpush

@section('content')
  @php
    $cms = $siteSettings ?? [];
    $bannerSubtitle = $cms['contact_banner_subtitle'] ?? 'Institutional Contact Details';
    $bannerTitle = $cms['contact_banner_title'] ?? 'CONTACT US';
    $bannerTagline = $cms['contact_banner_tagline'] ?? 'Connect with the Admission Helpdesk & Institutional Authorities';
    $helplineLabel = $cms['contact_helpline_label'] ?? 'Helpline :';
    $helplinePhone = $cms['contact_helpline'] ?? '+919889032645';
    $helplineHref = 'tel:' . preg_replace('/[^+\d]/', '', $helplinePhone);
    $tollFreePhone = trim((string) ($cms['contact_tollfree'] ?? ''));
    $tollFreeHref = 'tel:' . preg_replace('/[^+\d]/', '', $tollFreePhone);
    $primaryEmail = $cms['contact_email'] ?? 'srgi.directorph@gmail.com';
    $generalEmail = trim((string) ($cms['contact_general_email'] ?? ''));
    $campusAddress = $cms['contact_address'] ?? 'SR Group of Institutions (College of Pharmacy), NH-75, Gwalior Road, Jhansi (Uttar Pradesh) - 284419';
    $mapOpenUrl = $cms['contact_map_url'] ?? 'https://maps.google.com/?q=SR+Group+of+Institutions+College+of+Pharmacy+Jhansi';
    $mapEmbedUrl = $cms['contact_map_embed'] ?? 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d115286.23098522302!2d78.50645065!3d25.4484257!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x397777174db14bc9%3A0x6a0a038f0d367468!2sJhansi%2C%20Uttar%20Pradesh!5e0!3m2!1sen!2sin!4v1689000000000!5m2!1sen!2sin';
    $fbUrl = trim((string) ($cms['contact_facebook_url'] ?? '#')) ?: '#';
    $igUrl = trim((string) ($cms['contact_instagram_url'] ?? '#')) ?: '#';
    $liUrl = trim((string) ($cms['contact_linkedin_url'] ?? '#')) ?: '#';
    $ytUrl = trim((string) ($cms['contact_youtube_url'] ?? '#')) ?: '#';
    $formHeading = $cms['contact_form_heading'] ?? 'Send Direct Message';
  @endphp

  <!-- 1. Official CSE Style Page Banner + Pharmacy Details -->
  <div class="page-banner">
    <div class="container">
      <div class="banner-breadcrumb">
        <a href="{{ url('/') }}">Home</a>
        <i class="fa-solid fa-chevron-right"></i>
        <span>Contact Us</span>
      </div>
      <span class="banner-subtitle">{{ $bannerSubtitle }}</span>
      <h1 class="banner-title">{{ $bannerTitle }}</h1>
      <p style="color: rgba(255,255,255,0.92); font-size: 1.02rem; max-width: 850px; margin-top: 8px; font-weight: 500;">
        {{ $bannerTagline }}
      </p>
    </div>
  </div>

  <!-- 2. Two-Column Balanced Contact Section (CSE Layout + Pharmacy Details) -->
  <section class="sage-contact-section" id="contact-info">
    <div class="container">

      <div class="sage-contact-layout">

        <!-- Left Column: Helpline Card, Email Card, Campus Address, Socials & Google Map -->
        <div class="sage-contact-details">

          <div class="sage-cards-row">
            <!-- Admission Helpline Card -->
            <div class="sage-info-card">
              <h3 class="text-contect">
                <i class="fa-solid fa-phone-volume"></i> Admission Helpline
              </h3>
              <table class="tabular-contact-table">
                <tbody>
                  <tr>
                    <td>{{ $helplineLabel }}</td>
                    <td><a href="{{ $helplineHref }}">{{ $helplinePhone }}</a></td>
                  </tr>
                  @if($tollFreePhone !== '')
                    <tr>
                      <td>Alt / Toll-Free :</td>
                      <td><a href="{{ $tollFreeHref }}">{{ $tollFreePhone }}</a></td>
                    </tr>
                  @endif
                </tbody>
              </table>
            </div>

            <!-- Email Inquiries Card -->
            <div class="sage-info-card">
              <h3 class="text-contect">
                <i class="fa-solid fa-envelope-open-text"></i> Email Inquiries
              </h3>
              <table class="tabular-contact-table">
                <tbody>
                  <tr>
                    <td>Email :</td>
                    <td><a href="mailto:{{ $primaryEmail }}">{{ $primaryEmail }}</a></td>
                  </tr>
                  @if($generalEmail !== '')
                    <tr>
                      <td>General :</td>
                      <td><a href="mailto:{{ $generalEmail }}">{{ $generalEmail }}</a></td>
                    </tr>
                  @endif
                </tbody>
              </table>
            </div>
          </div>

          <!-- Campus Address Bar -->
          <div class="sage-address-strip">
            <i class="fa-solid fa-location-dot"></i>
            <span><strong>Campus Address:</strong> {{ $campusAddress }}</span>
          </div>

          <!-- Social Media Channels Strip -->
          <div class="sage-info-card" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; padding: 12px 18px;">
            <span style="font-size: 0.92rem; font-weight: 700; color: var(--sage-navy);">
              <i class="fa-solid fa-share-nodes" style="color: var(--sage-crimson); margin-right: 6px;"></i> Social Media Channels
            </span>
            <div style="display: flex; gap: 10px;">
              <a href="{{ $fbUrl }}" @if($fbUrl !== '#') target="_blank" rel="noopener noreferrer" @endif aria-label="Facebook" style="width: 36px; height: 36px; border-radius: 50%; background: #3b5998; color: #fff; display: flex; align-items: center; justify-content: center; text-decoration: none;"><i class="fa-brands fa-facebook-f"></i></a>
              <a href="{{ $igUrl }}" @if($igUrl !== '#') target="_blank" rel="noopener noreferrer" @endif aria-label="Instagram" style="width: 36px; height: 36px; border-radius: 50%; background: #e1306c; color: #fff; display: flex; align-items: center; justify-content: center; text-decoration: none;"><i class="fa-brands fa-instagram"></i></a>
              <a href="{{ $liUrl }}" @if($liUrl !== '#') target="_blank" rel="noopener noreferrer" @endif aria-label="LinkedIn" style="width: 36px; height: 36px; border-radius: 50%; background: #0077b5; color: #fff; display: flex; align-items: center; justify-content: center; text-decoration: none;"><i class="fa-brands fa-linkedin-in"></i></a>
              <a href="{{ $ytUrl }}" @if($ytUrl !== '#') target="_blank" rel="noopener noreferrer" @endif aria-label="YouTube" style="width: 36px; height: 36px; border-radius: 50%; background: #ff0000; color: #fff; display: flex; align-items: center; justify-content: center; text-decoration: none;"><i class="fa-brands fa-youtube"></i></a>
            </div>
          </div>

          <!-- Google Map Card -->
          <div class="sage-map-card" id="map">
            <div class="map-card-header">
              <h4>
                <i class="fa-solid fa-location-dot" style="color: var(--sage-crimson);"></i>
                Campus Location on Google Maps
              </h4>
              <a href="{{ $mapOpenUrl }}" target="_blank" rel="noopener noreferrer">
                <span>Open in Maps</span> <i class="fa-solid fa-arrow-up-right-from-square"></i>
              </a>
            </div>
            <div class="map-frame-box">
              <iframe
                src="{{ $mapEmbedUrl }}"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="strict-origin-when-cross-origin"></iframe>
            </div>
          </div>

        </div>

        <!-- Right Column: Navy & Gold Header Send Direct Message Form -->
        <div class="sage-contact-form-col">
          <div class="bg-contact-90">
            <div class="form-header-sage">
              <h3><i class="fa-solid fa-paper-plane"></i> {{ $formHeading }}</h3>
            </div>

            <div class="form-body-sage">
              @if(session('success'))
                <div style="background: #dcfce7; border: 1px solid #86efac; color: #166534; padding: 10px 14px; border-radius: 6px; font-size: 0.86rem; font-weight: 600; margin-bottom: 14px;">
                  <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
                </div>
              @endif

              <form id="contact-us-form" action="{{ route('contact.store') }}" method="POST">
                @csrf
                <div class="form-group-sage">
                  <label for="contact-name">Your Full Name <span>*</span></label>
                  <div class="input-icon-wrapper">
                    <input type="text"
                           id="contact-name"
                           name="name"
                           class="form-control-sage"
                           placeholder="Enter Full Name"
                           required>
                    <i class="fa-solid fa-user"></i>
                  </div>
                </div>

                <div class="form-group-sage">
                  <label for="contact-phone">Mobile Number <span>*</span></label>
                  <div class="input-icon-wrapper">
                    <input type="tel"
                           id="contact-phone"
                           name="phone"
                           class="form-control-sage"
                           placeholder="Enter 10-Digit Mobile"
                           pattern="[0-9]{10}"
                           maxlength="10"
                           required>
                    <i class="fa-solid fa-mobile-screen-button"></i>
                  </div>
                </div>

                <div class="form-group-sage">
                  <label for="contact-email">Email Address <span>*</span></label>
                  <div class="input-icon-wrapper">
                    <input type="email"
                           id="contact-email"
                           name="email"
                           class="form-control-sage"
                           placeholder="Enter Email Address"
                           required>
                    <i class="fa-solid fa-envelope"></i>
                  </div>
                </div>

                <div class="form-group-sage">
                  <label for="contact-msg">Message / Inquiry <span>*</span></label>
                  <div class="input-icon-wrapper textarea-icon">
                    <textarea id="contact-msg"
                              name="message"
                              class="form-control-sage"
                              placeholder="Describe your query..."
                              required></textarea>
                    <i class="fa-solid fa-comment-dots"></i>
                  </div>
                </div>

                <button type="submit" class="btn-sage-submit">
                  <i class="fa-solid fa-paper-plane"></i>
                  <span>Send Message</span>
                </button>
              </form>
            </div>
          </div>
        </div>

      </div>

    </div>
  </section>
@endsection
