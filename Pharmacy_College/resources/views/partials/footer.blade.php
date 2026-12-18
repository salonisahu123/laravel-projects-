  @php
    $cmsFooterSettings = $siteSettings ?? \App\Services\PublicSiteDataService::getSiteSettings();
    $footerHelpline = $cmsFooterSettings['contact_helpline'] ?? '+91 9889032645';
    $footerHelplineHref = 'tel:' . preg_replace('/[^+\d]/', '', $footerHelpline);
    $footerEmail = $cmsFooterSettings['contact_email'] ?? 'srgi.directorph@gmail.com';
    $footerFb = trim((string) ($cmsFooterSettings['contact_facebook_url'] ?? '#')) ?: '#';
    $footerLi = trim((string) ($cmsFooterSettings['contact_linkedin_url'] ?? '#')) ?: '#';
    $footerIg = trim((string) ($cmsFooterSettings['contact_instagram_url'] ?? '#')) ?: '#';
    $footerYt = trim((string) ($cmsFooterSettings['contact_youtube_url'] ?? '#')) ?: '#';
  @endphp
  <!-- ==========================================================================
       MAIN FOOTER
       ========================================================================== -->
  <footer class="main-footer">
    <div class="footer-container">
      <div class="footer-col footer-brand-col">
        <div class="footer-logo-only-box">
          <img src="{{ asset('assets/pharmacy_logo.png') }}" alt="SRGI Pharmacy Logo" class="footer-logo-single-img">
        </div>
        <p class="footer-brand-desc">
          SR Group of Institutions (College of Pharmacy), Jhansi. Approved by PCI, New Delhi &amp; Affiliated to AKTU / BTE UP.
        </p>
        <div class="footer-social-icons">
          <a href="{{ $footerFb }}" @if($footerFb !== '#') target="_blank" rel="noopener noreferrer" @endif aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
          <a href="#" aria-label="Twitter"><i class="fa-brands fa-twitter"></i></a>
          <a href="{{ $footerLi }}" @if($footerLi !== '#') target="_blank" rel="noopener noreferrer" @endif aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
          <a href="{{ $footerIg }}" @if($footerIg !== '#') target="_blank" rel="noopener noreferrer" @endif aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
          <a href="{{ $footerYt }}" @if($footerYt !== '#') target="_blank" rel="noopener noreferrer" @endif aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
        </div>
      </div>

      <div class="footer-col">
        <h4 class="footer-col-title">Accreditations</h4>
        <div class="footer-acc-list">
          <div class="footer-acc-item">
            <img src="{{ asset('assets/pci.png') }}" alt="PCI">
            <span>PCI, New Delhi Approved</span>
          </div>
          <div class="footer-acc-item">
            <img src="{{ asset('assets/aktu.png') }}" alt="AKTU">
            <span>AKTU, Lucknow Affiliated</span>
          </div>
          <div class="footer-acc-item">
            <img src="{{ asset('assets/aicte.png') }}" alt="AICTE">
            <span>AICTE Approved</span>
          </div>
        </div>
      </div>

      <div class="footer-col">
        <h4 class="footer-col-title">Quick Links</h4>
        <ul class="footer-links-list">
          <li><a href="{{ route('page.about') }}">About College</a></li>
          <li><a href="{{ route('page.academics') }}">Academics</a></li>
          <li><a href="{{ route('page.admissions') }}">Admissions 2026</a></li>
          <li><a href="{{ route('page.placement') }}">Training &amp; Placement</a></li>
          <li><a href="{{ route('page.research') }}">R&amp;D Innovation</a></li>
          <li><a href="{{ route('page.nirf') }}">NIRF Portal</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h4 class="footer-col-title">Programs</h4>
        <ul class="footer-links-list">
          <li><a href="{{ route('page.courses') }}#dpharm">D.Pharm (2 Years)</a></li>
          <li><a href="{{ route('page.courses') }}#bpharm">B.Pharm (4 Years)</a></li>
          <li><a href="{{ route('page.courses') }}#bpharm-lateral">B.Pharm Lateral (3 Years)</a></li>
          <li><a href="{{ route('page.courses') }}#mpharm">M.Pharm Pharmaceutics</a></li>
          <li><a href="{{ route('page.faculty') }}">Faculty Directory</a></li>
          <li><a href="{{ route('page.downloads') }}">Syllabus Downloads</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h4 class="footer-col-title">Contact Us</h4>
        <ul class="footer-links-list footer-contact-list">
          <li><a href="{{ $footerHelplineHref }}"><i class="fa-solid fa-phone"></i><span>{{ $footerHelpline }}</span></a></li>
          <li><a href="mailto:{{ $footerEmail }}"><i class="fa-solid fa-envelope"></i><span>{{ $footerEmail }}</span></a></li>
          <li><a href="{{ route('page.contact') }}"><i class="fa-solid fa-location-dot"></i><span>Ambabai, Jhansi (U.P.)</span></a></li>
          <li><a href="{{ auth()->check() ? route('dashboard') : route('login') }}"><i class="fa-solid fa-lock"></i><span>Student &amp; Faculty ERP</span></a></li>
        </ul>
      </div>
    </div>

    <div class="footer-bottom-bar">
      <p>© {{ date('Y') }} SR Group of Institutions (College of Pharmacy), Jhansi. All Rights Reserved.</p>
    </div>
  </footer>
