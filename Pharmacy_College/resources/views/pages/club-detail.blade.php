@extends('layouts.app')

@section('title', $club->seo_title)
@section('meta_description', $club->seo_description)
@section('meta_keywords', $club->seo_keywords)

@section('content')
<section class="club-hero-banner">
  <div class="container club-banner-container">
    <div class="club-banner-left">
      <nav class="club-breadcrumb" aria-label="breadcrumb">
        <a href="/"><i class="fa-solid fa-house"></i> Home</a>
        <i class="fa-solid fa-chevron-right breadcrumb-sep"></i>
        <a href="/clubs">Student Clubs</a>
        <i class="fa-solid fa-chevron-right breadcrumb-sep"></i>
        <span class="breadcrumb-current">{{ $club->name }}</span>
      </nav>

      <div class="club-badge-row">
        <span class="club-sac-badge"><i class="{{ $club->hero_icon }}"></i> {{ $club->department }}</span>
        <span class="club-category-badge"><i class="fa-solid fa-layer-group"></i> {{ $club->category }}</span>
      </div>

      <h1 class="club-banner-heading">{{ $club->name }}</h1>
      <p class="club-banner-desc">{{ $club->tagline }}</p>
    </div>

    <div class="club-banner-right">
      <div class="club-emblem-card">
        <div class="club-emblem-inner">
          <img src="{{ asset($club->logo_path) }}" alt="{{ $club->name }} logo" class="club-emblem-graphic">
        </div>
        <div class="club-emblem-footer">
          <span class="club-official-tag"><i class="fa-solid fa-certificate"></i> {{ $club->emblem_footer }}</span>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="club-overview-section">
  <div class="container">
    <div class="club-overview-grid">
      <div class="club-overview-text-card">
        <span class="club-sec-tag"><i class="fa-solid fa-bullseye"></i> {{ $club->overview_badge }}</span>
        <h2 class="club-sec-heading">About {{ $club->name }}</h2>
        <div class="club-heading-divider"></div>
        <p class="club-overview-p">{{ $club->overview }}</p>
      </div>

      <div class="club-highlight-card">
        <div>
          <span class="club-highlight-badge"><i class="fa-solid fa-bolt"></i> {{ $club->focus_badge }}</span>
          <h3 class="club-highlight-title">{{ $club->focus_title }}</h3>
          <p class="club-highlight-desc">
            @foreach ($club->focus_areas as $focusArea)
              {{ $focusArea }}@if (! $loop->last)<br>@endif
            @endforeach
          </p>
        </div>
        <div class="club-highlight-meta">
          <div>
            <div class="club-meta-label">Department</div>
            <div class="club-meta-value">{{ $club->department_label }}</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="club-activities-section">
  <div class="container">
    <div class="club-section-header-center">
      <span class="club-sec-tag"><i class="fa-solid fa-cubes"></i> {{ $club->activities_badge }}</span>
      <h2 class="club-sec-heading">{{ $club->activities_title }}</h2>
      <div class="club-heading-divider"></div>
      <p style="color: #64748b; font-size: 1.05rem; margin-top: 10px;">
        {{ $club->activities_description }}
      </p>
    </div>

    <div class="club-pillars-grid">
      @foreach ($club->activities as $activity)
        <article class="club-pillar-item-card">
          <span class="club-sec-tag"><i class="{{ $activity['badge_icon'] }}"></i> {{ $activity['badge'] }}</span>
          <div class="club-pillar-header">
            <div class="club-pillar-icon"><i class="{{ $activity['title_icon'] }}"></i></div>
            <h3 class="club-pillar-title">{{ $activity['title'] }}</h3>
          </div>
          <ul class="club-pillar-bullet-list">
            @foreach ($activity['items'] as $item)
              <li>
                <span class="club-bullet-dot"><i class="fa-solid {{ ($item['featured'] ?? false) ? 'fa-star' : 'fa-check' }}"></i></span>
                <span>{{ $item['text'] }}</span>
              </li>
            @endforeach
          </ul>
        </article>
      @endforeach
    </div>
  </div>
</section>
@endsection
