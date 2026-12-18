@extends('layouts.app')

@section('title', 'Academics, Curriculum & Digital Library | SR Group of Institutions (College of Pharmacy), Jhansi')
@section('meta_description', 'Live academic curriculum, PCI-aligned pharmacy subjects, digital library catalog, and laboratory instrumentation at SR Group of Institutions (College of Pharmacy), Jhansi.')
@section('meta_keywords', 'SRGI Pharmacy Academics, D.Pharm Syllabus, B.Pharm Subjects, Pharmacy Digital Library Jhansi, Analytical Instruments')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/faculty-cse.css') }}?v={{ filemtime(public_path('css/faculty-cse.css')) }}">
  <style>
    .acad-wrapper {
      background: var(--color-bg-public);
      padding: 36px 0 68px;
    }
    .acad-metrics-bar {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
      gap: 16px;
      margin-bottom: 36px;
    }
    .acad-metric-card {
      background: var(--color-bg-surface);
      border: 1px solid var(--color-border);
      border-top: 3px solid var(--color-accent);
      border-radius: 12px;
      padding: 16px 18px;
      display: flex;
      align-items: center;
      gap: 14px;
      text-decoration: none;
      color: inherit;
      box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
      transition: transform var(--transition-base), box-shadow var(--transition-base);
    }
    .acad-metric-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 24px rgba(13, 71, 161, 0.1);
    }
    .acad-metric-icon {
      width: 44px;
      height: 44px;
      border-radius: 10px;
      background: rgba(13, 71, 161, 0.08);
      color: var(--color-primary-royal);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.15rem;
      flex-shrink: 0;
    }
    .acad-metric-val {
      font-size: 1.35rem;
      font-weight: 800;
      color: var(--color-navy-900);
      line-height: 1.15;
    }
    .acad-metric-lbl {
      font-size: 0.78rem;
      font-weight: 600;
      color: var(--color-text-muted);
    }
    .acad-block {
      margin-bottom: 44px;
    }
    .acad-sec-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 12px;
      border-bottom: 2px solid var(--color-border);
      padding-bottom: 12px;
      margin-bottom: 20px;
    }
    .acad-sec-head h2 {
      font-size: 1.35rem;
      font-weight: 800;
      color: var(--color-navy-900);
      margin: 0;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .acad-sec-head h2 i {
      color: var(--color-warning);
    }
    .acad-sec-action {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 7px 16px;
      border-radius: 8px;
      background: var(--color-primary-royal);
      color: var(--color-text-inverse);
      font-size: 0.82rem;
      font-weight: 700;
      text-decoration: none;
      transition: background var(--transition-base);
    }
    .acad-sec-action:hover {
      background: var(--color-navy-900);
      color: var(--color-text-inverse);
    }
    .acad-filter-pills {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      margin-bottom: 16px;
    }
    .acad-filter-pill {
      border: 1px solid var(--color-border-strong);
      background: var(--color-bg-surface);
      color: var(--color-navy-900);
      padding: 6px 14px;
      border-radius: 999px;
      font-size: 0.8rem;
      font-weight: 700;
      cursor: pointer;
      transition: all var(--transition-base);
    }
    .acad-filter-pill.active,
    .acad-filter-pill:hover {
      background: var(--color-primary-royal);
      color: var(--color-text-inverse);
      border-color: var(--color-primary-royal);
    }
    .acad-table-card {
      background: var(--color-bg-surface);
      border: 1px solid var(--color-border);
      border-radius: 12px;
      box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
      overflow: hidden;
    }
    .acad-table {
      width: 100%;
      border-collapse: collapse;
      text-align: left;
    }
    .acad-table thead th {
      background: var(--color-navy-900);
      color: var(--color-text-inverse);
      font-size: 0.8rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.4px;
      padding: 13px 16px;
      border-bottom: 2px solid var(--color-accent-warm);
    }
    .acad-table tbody td {
      padding: 12px 16px;
      font-size: 0.88rem;
      color: var(--color-text-slate);
      border-bottom: 1px solid var(--color-bg-muted);
      vertical-align: middle;
    }
    .acad-table tbody tr:hover {
      background: var(--color-bg-public);
    }
    .acad-table tbody tr:last-child td {
      border-bottom: none;
    }
    .acad-code-pill {
      font-family: var(--font-mono);
      font-weight: 700;
      color: var(--color-primary-royal);
      background: var(--color-info-soft);
      padding: 3px 8px;
      border-radius: 6px;
      font-size: 0.8rem;
    }
    .acad-type-pill {
      background: var(--color-info-soft);
      color: var(--color-primary-royal);
      padding: 3px 10px;
      border-radius: 999px;
      font-size: 0.76rem;
      font-weight: 700;
      display: inline-block;
    }
    .acad-cards-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
      gap: 18px;
    }
    .acad-book-card {
      background: var(--color-bg-surface);
      border: 1px solid var(--color-border);
      border-top: 3px solid var(--color-accent);
      border-radius: 12px;
      padding: 18px;
      box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
      display: flex;
      flex-direction: column;
      transition: transform var(--transition-base), box-shadow var(--transition-base);
    }
    .acad-book-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
    }
    .acad-lab-card {
      background: var(--color-bg-surface);
      border: 1px solid var(--color-border);
      border-left: 4px solid var(--color-primary-royal);
      border-radius: 10px;
      padding: 18px;
      box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
      transition: transform var(--transition-base);
    }
    .acad-lab-card:hover {
      transform: translateY(-2px);
    }
    .acad-nav-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
      gap: 20px;
      margin-top: 10px;
    }
    .acad-nav-card {
      background: var(--color-bg-surface);
      border: 1px solid var(--color-border);
      border-top: 4px solid var(--color-primary-royal);
      border-radius: 12px;
      padding: 22px;
      box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 14px;
    }
    .acad-nav-card.gold-top {
      border-top-color: var(--color-accent);
    }
  </style>
@endpush

@section('content')
  @php
    $subjectsCollection = collect($subjects ?? []);
    $booksCollection = collect($books ?? []);
    $labItemsCollection = collect($labItems ?? []);
    $courseNames = $subjectsCollection->pluck('course.short_name')->filter()->unique()->values();
  @endphp

  <!-- 1. Official CSE Style Left-Aligned Navy & Gold Page Banner -->
  <section class="page-view active" id="page-academics">
    <div class="page-banner">
      <div class="container">
        <div class="banner-breadcrumb">
          <a href="{{ route('home') }}">Home</a>
          <i class="fa-solid fa-chevron-right"></i>
          <span>Academics &amp; Digital Library</span>
        </div>
        <span class="banner-subtitle">ACADEMICS, CURRICULUM &amp; DIGITAL LIBRARY</span>
        <h1 class="banner-title">Academics &amp; Curriculum</h1>
        <div class="about-hero-tagline">
          <i class="fa-solid fa-graduation-cap" style="color: var(--accent-yellow); margin-right: 8px;"></i>
          PCI-Aligned Pharmacy Curriculum, Reference Books &amp; Laboratory Instrumentation
        </div>
      </div>
    </div>

    <div class="acad-wrapper">
      <div class="container">

        <!-- Summary Navigation Cards -->
        <div class="acad-metrics-bar">
          <a href="#curriculum" class="acad-metric-card">
            <div class="acad-metric-icon"><i class="fa-solid fa-book-open"></i></div>
            <div>
              <div class="acad-metric-val">{{ $subjectsCollection->count() }}</div>
              <div class="acad-metric-lbl">Curriculum Subjects</div>
            </div>
          </a>
          <a href="#digital-library" class="acad-metric-card">
            <div class="acad-metric-icon" style="background: rgba(240, 187, 11, 0.16); color: #b45309;"><i class="fa-solid fa-book"></i></div>
            <div>
              <div class="acad-metric-val">{{ $booksCollection->count() }}</div>
              <div class="acad-metric-lbl">Digital &amp; Reference Books</div>
            </div>
          </a>
          <a href="#lab-equipment" class="acad-metric-card">
            <div class="acad-metric-icon" style="background: rgba(5, 150, 105, 0.12); color: #059669;"><i class="fa-solid fa-microscope"></i></div>
            <div>
              <div class="acad-metric-val">{{ $labItemsCollection->count() }}</div>
              <div class="acad-metric-lbl">Lab Instruments &amp; Assets</div>
            </div>
          </a>
          <a href="{{ route('page.courses') }}" class="acad-metric-card">
            <div class="acad-metric-icon"><i class="fa-solid fa-graduation-cap"></i></div>
            <div>
              <div class="acad-metric-val">{{ collect($courses ?? [])->count() }} Programs</div>
              <div class="acad-metric-lbl">D.Pharm • B.Pharm • M.Pharm</div>
            </div>
          </a>
        </div>

        <!-- 2. Pharmacy Subjects & Curriculum -->
        <div class="acad-block" id="curriculum">
          <div class="acad-sec-head">
            <h2><i class="fa-solid fa-book-open-reader"></i> Pharmacy Subjects &amp; Curriculum ({{ $subjectsCollection->count() }})</h2>
            <a href="{{ route('page.courses') }}" class="acad-sec-action">View All Programs <i class="fa-solid fa-arrow-right"></i></a>
          </div>

          @if($courseNames->isNotEmpty())
            <div class="acad-filter-pills">
              <button type="button" class="acad-filter-pill active" data-course-filter="all">All Programs</button>
              @foreach($courseNames as $cName)
                <button type="button" class="acad-filter-pill" data-course-filter="{{ $cName }}">{{ $cName }}</button>
              @endforeach
            </div>
          @endif

          <div class="acad-table-card">
            <div class="table-responsive">
              <table class="acad-table" id="acadSubjectsTable">
                <thead>
                  <tr>
                    <th>Code</th>
                    <th>Subject Name</th>
                    <th>Course</th>
                    <th>Semester</th>
                    <th>Department</th>
                    <th>Type / Credits</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($subjectsCollection as $sub)
                    <tr data-course="{{ $sub->course?->short_name ?? '' }}">
                      <td><span class="acad-code-pill">{{ $sub->subject_code }}</span></td>
                      <td style="font-weight: 700; color: #0b2545;">{{ $sub->subject_name }}</td>
                      <td>{{ $sub->course?->short_name ?? '-' }}</td>
                      <td>Semester {{ $sub->semester_no }}</td>
                      <td>{{ $sub->department?->dept_name ?? '-' }}</td>
                      <td>
                        <span class="acad-type-pill">
                          {{ ucfirst($sub->subject_type ?? 'theory') }} &bull; {{ $sub->credits ?? 4 }} Cr
                        </span>
                      </td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="6" style="padding: 28px; text-align: center; color: #64748b;">
                        No subjects added yet. Subjects added in Courses &amp; Subjects module appear here live.
                      </td>
                    </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- 3. Digital Library & Reference Catalog -->
        <div class="acad-block" id="digital-library">
          <div class="acad-sec-head">
            <h2><i class="fa-solid fa-book-bookmark"></i> Digital Library &amp; Reference Catalog ({{ $booksCollection->count() }})</h2>
            <a href="{{ route('page.downloads') }}" class="acad-sec-action">Downloads &amp; Syllabus <i class="fa-solid fa-arrow-right"></i></a>
          </div>

          <div class="acad-cards-grid">
            @forelse($booksCollection as $book)
              <div class="acad-book-card">
                <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px; margin-bottom: 10px;">
                  <span class="acad-code-pill">ISBN: {{ $book->isbn ?: 'N/A' }}</span>
                  <span style="background: #dcfce7; color: #166534; font-size: 0.74rem; font-weight: 700; padding: 3px 9px; border-radius: 999px;">
                    {{ $book->available_copies }}/{{ $book->total_copies }} Available
                  </span>
                </div>

                <h3 style="font-size: 1.02rem; font-weight: 800; color: #0b2545; margin: 0 0 8px; line-height: 1.35;">
                  {{ $book->title }}
                </h3>

                <p style="font-size: 0.84rem; color: #475569; margin: 0 0 12px; line-height: 1.6; flex: 1;">
                  <strong>Author:</strong> {{ $book->author }}<br>
                  @if($book->publisher)<strong>Publisher:</strong> {{ $book->publisher }}<br>@endif
                  @if($book->course)<strong>Program:</strong> {{ $book->course->short_name }}<br>@endif
                  @if($book->shelf_location)<strong>Shelf:</strong> {{ $book->shelf_location }}@endif
                </p>

                @if($book->is_digital && $book->digital_url)
                  <a href="{{ $book->digital_url }}" target="_blank" rel="noopener noreferrer" class="acad-sec-action" style="width: fit-content;">
                    <i class="fa-solid fa-book-open"></i> Open E-Resource
                  </a>
                @endif
              </div>
            @empty
              <div style="padding: 24px; border: 1px dashed #cbd5e1; border-radius: 12px; color: #64748b; background: #ffffff;">
                Books added in Admin Digital Library appear here automatically.
              </div>
            @endforelse
          </div>
        </div>

        <!-- 4. Laboratory Equipment & Analytical Instruments -->
        <div class="acad-block" id="lab-equipment">
          <div class="acad-sec-head">
            <h2><i class="fa-solid fa-flask-vial"></i> Laboratory Equipment &amp; Analytical Instruments ({{ $labItemsCollection->count() }})</h2>
            <a href="{{ route('page.departments') }}" class="acad-sec-action">Explore Departments &amp; Labs <i class="fa-solid fa-arrow-right"></i></a>
          </div>

          <div class="acad-cards-grid">
            @php
              $labBorders = ['#0d47a1', '#d97706', '#059669', '#0f766e'];
            @endphp
            @forelse($labItemsCollection as $lIdx => $item)
              @php
                $borderAccent = $labBorders[$lIdx % count($labBorders)];
              @endphp
              <div class="acad-lab-card" style="border-left-color: {{ $borderAccent }};">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; gap: 8px;">
                  <span class="acad-code-pill">{{ $item->item_code }}</span>
                  <span style="background: #f1f5f9; color: #0b2545; font-size: 0.74rem; font-weight: 700; padding: 3px 9px; border-radius: 999px;">
                    {{ ucfirst($item->category) }}
                  </span>
                </div>
                <h4 style="font-size: 0.98rem; font-weight: 700; color: #0b2545; margin: 0 0 6px; line-height: 1.35;">{{ $item->name }}</h4>
                <p style="font-size: 0.83rem; color: #475569; margin: 0;">
                  <i class="fa-solid fa-flask-vial" style="color: {{ $borderAccent }}; margin-right: 5px;"></i>
                  {{ $item->location?->name ?? 'Pharmacy Laboratory' }}
                  @if($item->department) &bull; {{ $item->department->dept_name }} @endif
                </p>
              </div>
            @empty
              <div style="padding: 24px; border: 1px dashed #cbd5e1; border-radius: 12px; color: #64748b; background: #ffffff;">
                Working equipment &amp; apparatus added in Lab Inventory appear here.
              </div>
            @endforelse
          </div>
        </div>

        <!-- 5. Academic Pillars Quick Links -->
        <div class="acad-nav-grid">
          <div class="acad-nav-card">
            <div style="display: flex; align-items: center; gap: 14px;">
              <div class="acad-metric-icon"><i class="fa-solid fa-chalkboard-user"></i></div>
              <div>
                <h3 style="font-size: 1.15rem; font-weight: 800; color: #0b2545; margin: 0;">Distinguished Faculty</h3>
                <p style="font-size: 0.84rem; color: #64748b; margin: 4px 0 0;">Professors, researchers &amp; department mentors</p>
              </div>
            </div>
            <a href="{{ route('page.faculty') }}" class="acad-sec-action" style="width: fit-content;">View Faculty Directory <i class="fa-solid fa-arrow-right"></i></a>
          </div>

          <div class="acad-nav-card gold-top">
            <div style="display: flex; align-items: center; gap: 14px;">
              <div class="acad-metric-icon" style="background: rgba(240, 187, 11, 0.16); color: #b45309;"><i class="fa-solid fa-building-columns"></i></div>
              <div>
                <h3 style="font-size: 1.15rem; font-weight: 800; color: #0b2545; margin: 0;">Pharmacy Departments</h3>
                <p style="font-size: 0.84rem; color: #64748b; margin: 4px 0 0;">Pharmaceutics, Pharmacology, Chemistry &amp; Pharmacognosy</p>
              </div>
            </div>
            <a href="{{ route('page.departments') }}" class="acad-sec-action" style="background: #d97706; width: fit-content;">Explore Departments <i class="fa-solid fa-arrow-right"></i></a>
          </div>
        </div>

      </div>
    </div>
  </section>
@endsection

@push('scripts')
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const pills = document.querySelectorAll('.acad-filter-pill');
      const rows = document.querySelectorAll('#acadSubjectsTable tbody tr[data-course]');
      pills.forEach(function (pill) {
        pill.addEventListener('click', function () {
          pills.forEach(function (p) { p.classList.remove('active'); });
          this.classList.add('active');
          const filter = this.getAttribute('data-course-filter');
          rows.forEach(function (row) {
            row.style.display = (filter === 'all' || row.getAttribute('data-course') === filter) ? '' : 'none';
          });
        });
      });
    });
  </script>
@endpush
