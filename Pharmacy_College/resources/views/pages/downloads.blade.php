@extends('layouts.app')

@section('title', 'Downloads, Circulars & E-Resources | PIMR Bhopal — Department of Pharmacy')
@section('meta_description', 'Access published college notices, seminars, programme structures, and digital library e-resources at PIMR Bhopal — Department of Pharmacy.')

@section('content')
<section class="page-banner" style="
  background: linear-gradient(135deg, var(--color-primary-dark), var(--color-primary));
  color: var(--color-text-inverse);
  padding: 60px 0 42px;
  text-align: center;
">
  <div class="section-container-srgi">
    <div style="font-size: 0.9rem; color: var(--color-accent); margin-bottom: 8px;">
      <a href="/" style="color: var(--color-border-strong);">Home</a>
      <i class="fa-solid fa-chevron-right" style="font-size: 0.75rem; margin: 0 6px;"></i>
      <span>Downloads &amp; Resources</span>
    </div>

    <h1 style="font-size: 2.6rem; color: var(--color-text-inverse); font-weight: 900; margin-bottom: 8px;">
      DOWNLOADS, CIRCULARS &amp; E-LIBRARY
    </h1>
    <p style="color: var(--color-border); max-width: 700px; margin: 0 auto; text-align: center;">
      Live institutional notices, approved programme summaries, and digital pharmacy library books.
    </p>
  </div>
</section>

<section style="padding: 56px 24px 36px; background: var(--color-bg-public);">
  <div class="section-container-srgi">
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 28px;">

      {{-- Column 1: Live Notices & Circulars --}}
      <div style="background: var(--color-bg-surface); border: 1px solid var(--color-border); border-top: 4px solid var(--color-primary); border-radius: 16px; padding: 26px; box-shadow: var(--shadow-sm);">
        <h2 style="font-size: 1.35rem; font-weight: 800; color: var(--color-primary-dark); margin-bottom: 18px;">
          <i class="fa-solid fa-bullhorn" style="color: var(--color-accent-hover); margin-right: 8px;"></i>
          Published Notices &amp; Events ({{ ($publicNotices ?? collect())->count() }})
        </h2>

        <div style="display: flex; flex-direction: column; gap: 12px;">
          @forelse($publicNotices ?? [] as $notice)
            <div style="background: var(--color-bg-subtle); border: 1px solid var(--color-border); border-radius: 12px; padding: 14px;">
              <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px; margin-bottom: 5px;">
                <span style="background: var(--color-primary-light); color: var(--color-primary); font-size: 0.74rem; font-weight: 700; padding: 3px 9px; border-radius: 999px;">
                  {{ strtoupper($notice->event_type ?? 'NOTICE') }}
                </span>
                <span style="font-size: 0.78rem; color: var(--color-text-muted); font-weight: 600;">
                  {{ $notice->event_date ? \Carbon\Carbon::parse($notice->event_date)->format('d M Y') : optional($notice->created_at)->format('d M Y') }}
                </span>
              </div>
              <h4 style="font-size: 1rem; font-weight: 700; color: var(--color-primary-dark); margin: 0 0 4px;">{{ $notice->title }}</h4>
              @if($notice->description)
                <p style="font-size: 0.85rem; color: var(--color-text-secondary); margin: 0; text-align: left;">{{ $notice->description }}</p>
              @endif
            </div>
          @empty
            <p style="color: var(--color-text-muted);">No public notices published yet.</p>
          @endforelse
        </div>
      </div>

      {{-- Column 2: Live Digital Library Resources --}}
      <div style="background: var(--color-bg-surface); border: 1px solid var(--color-border); border-top: 4px solid var(--color-accent); border-radius: 16px; padding: 26px; box-shadow: var(--shadow-sm);">
        <h2 style="font-size: 1.35rem; font-weight: 800; color: var(--color-primary-dark); margin-bottom: 18px;">
          <i class="fa-solid fa-book-open-reader" style="color: var(--color-primary); margin-right: 8px;"></i>
          Digital Library &amp; Textbooks ({{ ($books ?? collect())->count() }})
        </h2>

        <div style="display: flex; flex-direction: column; gap: 12px;">
          @forelse($books ?? [] as $book)
            <div style="background: var(--color-bg-subtle); border: 1px solid var(--color-border); border-radius: 12px; padding: 14px;">
              <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px; margin-bottom: 5px;">
                <span style="font-family: var(--font-mono); font-size: 0.75rem; font-weight: 700; color: var(--color-primary);">
                  {{ $book->isbn ?: 'REF' }}
                </span>
                <span style="background: var(--color-secondary-soft); color: var(--color-secondary-text); font-size: 0.74rem; font-weight: 700; padding: 3px 9px; border-radius: 999px;">
                  {{ $book->available_copies }} Copies Free
                </span>
              </div>
              <h4 style="font-size: 1rem; font-weight: 700; color: var(--color-primary-dark); margin: 0 0 4px;">{{ $book->title }}</h4>
              <p style="font-size: 0.84rem; color: var(--color-text-secondary); margin: 0; text-align: left;">
                {{ $book->author }}{{ $book->shelf_location ? ' • Shelf ' . $book->shelf_location : '' }}
              </p>
              @if($book->is_digital && $book->digital_url)
                <a href="{{ $book->digital_url }}" target="_blank" style="display:inline-block;margin-top:8px;font-weight:700;font-size:0.84rem;color:var(--color-primary);">
                  <i class="fa-solid fa-arrow-up-right-from-square"></i> Open E-Book Link
                </a>
              @endif
            </div>
          @empty
            <p style="color: var(--color-text-muted);">No library titles catalogued yet.</p>
          @endforelse
        </div>
      </div>

    </div>
  </div>
</section>
@endsection
