@extends('frontend.layouts.app')

@section('title', 'Hospitality Asset Exchange — Verified Commercial Hotel & Resort Assets')

@push('css')
    <link rel="stylesheet" href="{{ asset('frontend/css/assets.css') }}?v={{ time() }}">
@endpush

@section('content')

<!-- Google Fonts & Font Awesome 6 -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,600;1,700&family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,600;1,700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

<style>
/* =========================================================
   1. GLOBAL LUXURY THEME TOKENS & TYPOGRAPHY SYSTEM
========================================================= */
:root {
  --font-heading: 'Cormorant Garamond', Georgia, serif;
  --font-display: 'Playfair Display', Georgia, serif;
  --font-body: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;

  --forest-dark: #061e14;
  --forest: #08261b;
  --forest-light: #164e3c;
  --forest-soft: #236550;
  --forest-pale: #eaf3ec;
  --forest-surface: #f2f7f4;
  
  --gold-dark: #8a5b12;
  --gold: #dfb76c;
  --gold-light: #f7e1b5;
  --gold-bright: #e5be75;
  --gold-pale: #fcf8ee;
  --gold-border: #d4af37;
  
  --ink-primary: #12231c;
  --ink-secondary: #4a5c53;
  --ink-muted: #788980;
  
  --bg-page: #faf8f3;
  --bg-card: #ffffff;
  --border-light: #e8e2d4;
  
  --shadow-sm: 0 4px 12px rgba(6, 31, 23, 0.04);
  --shadow-md: 0 8px 22px rgba(6, 31, 23, 0.08);
  --shadow-lg: 0 16px 36px rgba(6, 31, 23, 0.12);
  --shadow-luxury: 0 20px 50px rgba(6, 30, 20, 0.08);
  
  --radius-sm: 8px;
  --radius-md: 14px;
  --radius-lg: 20px;
  --radius-full: 9999px;
  
  --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
}

*, *::before, *::after {
  box-sizing: border-box;
}

body {
  font-family: var(--font-body);
  background-color: var(--bg-page);
  color: var(--ink-primary);
  line-height: 1.55;
  margin: 0;
  padding: 0;
  -webkit-font-smoothing: antialiased;
}

.main-container {
  max-width: 1380px;
  margin: 0 auto;
  padding: 0 20px;
  position: relative;
}

/* =========================================================
   2. FEATURED ASSETS SECTION STYLING
========================================================= */
.opportunities-section {
  padding: 30px 0 50px;
  background: var(--bg-page);
  position: relative;
}

.section-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-end;
  gap: 16px;
  margin-bottom: 20px;
}

.section-label {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  font-size: 11px;
  font-weight: 800;
  letter-spacing: 1.8px;
  text-transform: uppercase;
  color: var(--gold-dark);
  margin-bottom: 4px;
  font-family: var(--font-body);
}

.section-label::before {
  content: "";
  width: 16px;
  height: 2px;
  background: #dfb76c;
}

.section-heading h2 {
  font-size: 28px;
  font-family: var(--font-display);
  color: var(--forest-dark);
  margin: 0 0 4px;
  font-weight: 800;
  letter-spacing: -0.3px;
}

.section-heading p {
  max-width: 650px;
  color: var(--ink-secondary);
  line-height: 1.5;
  font-size: 14px;
  margin: 0;
  font-family: var(--font-body);
}

.results-count {
  font-size: 13px;
  color: var(--ink-secondary);
  background: #ffffff;
  padding: 6px 16px;
  border-radius: var(--radius-full);
  border: 1px solid var(--border-light);
  box-shadow: var(--shadow-sm);
  white-space: nowrap;
  font-family: var(--font-body);
}

.results-count strong {
  color: var(--forest-dark);
  font-size: 15px;
  font-weight: 800;
  font-family: var(--font-display);
  margin-left: 2px;
}

.opportunities-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 20px;
  margin-bottom: 24px;
}

.asset-pagination {
  display: flex;
  justify-content: center;
  margin-top: 20px;
}

/* =========================================================
   3. RESPONSIVE BREAKPOINTS
========================================================= */
@media (max-width: 991px) {
  .opportunities-grid {
    grid-template-columns: repeat(2, 1fr);
    gap: 16px;
  }
}

@media (max-width: 767px) {
  .opportunities-grid {
    grid-template-columns: 1fr;
  }
  .section-header {
    flex-direction: column;
    align-items: flex-start;
    gap: 12px;
  }
  .section-heading h2 {
    font-size: 24px;
  }
  .section-heading p {
    font-size: 13px;
  }
}
</style>

<!-- Navigation Partial -->
@includeIf('frontend.assets.partials.navigation')

<!-- Browse Assets & Filters Section Partial -->
@includeIf('frontend.assets.partials.browse-assets')

<section class="opportunities-section">
    <div class="main-container">
        <div class="section-header">
            <div class="section-heading">
                <span class="section-label">
                    Featured Assets
                </span>

                <h2>
                    Featured Hospitality Assets
                </h2>

                <p>
                    Verified where possible. Inspection can be arranged
                    before you commit.
                </p>
            </div>

            <div class="results-count">
                Showing
                <strong>
                    {{ isset($assetListings) && method_exists($assetListings, 'total') ? $assetListings->total() : (isset($assetListings) && is_countable($assetListings) ? count($assetListings) : '') }}
                    {{ isset($assetListings) && method_exists($assetListings, 'total') ? \Illuminate\Support\Str::plural('asset', $assetListings->total()) : 'assets' }}
                </strong>
            </div>
        </div>

        <div class="opportunities-grid" id="assetOpportunityResults">
            @includeIf(
                'frontend.assets.partials.asset-list',
                [
                    'assetListings' => $assetListings ?? null
                ]
            )
        </div>
        
        @includeIf('frontend.assets.partials.enquiry-modal')
        
        <div id="assetPagination">
            @if(isset($assetListings) && method_exists($assetListings, 'hasPages') && $assetListings->hasPages())
                <div class="asset-pagination">
                    {{ $assetListings->links() }}
                </div>
            @endif
        </div>
    </div>
</section>

@endsection
