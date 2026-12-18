@extends('layouts.master')

@section('title', ($isEditing ? 'Edit ' : 'Add ').'Club | Dashboard')

@section('content')
@php
   $formActivities = old('activities', $activities);
   if ($formActivities === []) {
      $formActivities = [[
         'badge' => '',
         'badge_icon' => 'fa-solid fa-star',
         'title' => '',
         'title_icon' => 'fa-solid fa-star',
         'items' => [['text' => '', 'featured' => false]],
      ]];
   }
   $focusAreasText = old('focus_areas_text', implode("\n", $club->focus_areas ?? []));
@endphp

<div class="row column_title">
   <div class="col-md-12">
      <div class="page_title d-flex justify-content-between align-items-center flex-wrap" style="gap:10px;">
         <h2>{{ $isEditing ? 'Edit '.$club->name : 'Add Student Club' }}</h2>
         <a href="{{ route('admin.clubs.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fa-solid fa-arrow-left mr-1"></i> Back to Clubs
         </a>
      </div>
   </div>
</div>

<form action="{{ $isEditing ? route('admin.clubs.update', $club) : route('admin.clubs.store') }}" method="POST" enctype="multipart/form-data">
   @csrf
   @if ($isEditing)
      @method('PUT')
   @endif

   <div class="card-panel">
      <h5 class="font-weight-bold mb-3">Directory Information</h5>
      <div class="form-row">
         <div class="form-group col-md-6">
            <label for="club-name">Club Name *</label>
            <input id="club-name" type="text" name="name" class="form-control" value="{{ old('name', $club->name) }}" maxlength="255" required>
         </div>
         <div class="form-group col-md-6">
            <label for="club-slug">URL Slug *</label>
            <input id="club-slug" type="text" name="slug" class="form-control" value="{{ old('slug', $club->slug) }}" pattern="[a-z0-9]+(-[a-z0-9]+)*" maxlength="150" required>
            <small class="form-text text-muted">Use lowercase letters, numbers, and hyphens; for example, robotics-club.</small>
         </div>
      </div>
      <div class="form-row">
         <div class="form-group col-md-6">
            <label for="club-category">Category *</label>
            <input id="club-category" type="text" name="category" class="form-control" value="{{ old('category', $club->category) }}" maxlength="150" required>
         </div>
         <div class="form-group col-md-6">
            <label for="club-order">Directory Order *</label>
            <input id="club-order" type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $club->sort_order ?: 1) }}" min="1" max="65535" required>
         </div>
      </div>
      <div class="form-row">
         <div class="form-group col-md-6">
            <label for="club-logo-path">Logo Path</label>
            <input id="club-logo-path" type="text" name="logo_path" class="form-control" value="{{ old('logo_path', $club->logo_path) }}" maxlength="255" placeholder="assets/SRGI Clubs/Club Name.jpg">
         </div>
         <div class="form-group col-md-6">
            <label for="club-logo-file">Or Upload Logo (JPG, PNG, WEBP; max 5 MB)</label>
            <input id="club-logo-file" type="file" name="logo_file" class="form-control-file" accept=".jpg,.jpeg,.png,.webp">
         </div>
      </div>
      <div class="form-row">
         <div class="form-group col-md-6">
            <label for="club-department">Department Badge *</label>
            <input id="club-department" type="text" name="department" class="form-control" value="{{ old('department', $club->department) }}" maxlength="255" required>
         </div>
         <div class="form-group col-md-6">
            <label for="club-department-label">Department Label *</label>
            <input id="club-department-label" type="text" name="department_label" class="form-control" value="{{ old('department_label', $club->department_label) }}" maxlength="255" required>
         </div>
      </div>
      <div class="form-row">
         <div class="form-group col-md-6">
            <label for="club-hero-icon">Department Icon Class *</label>
            <input id="club-hero-icon" type="text" name="hero_icon" class="form-control" value="{{ old('hero_icon', $club->hero_icon ?: 'fa-solid fa-users') }}" maxlength="100" required>
         </div>
         <div class="form-group col-md-6">
            <label for="club-tagline">Hero Tagline *</label>
            <input id="club-tagline" type="text" name="tagline" class="form-control" value="{{ old('tagline', $club->tagline) }}" maxlength="255" required>
         </div>
      </div>
      <div class="form-group">
         <label for="club-emblem-footer">Logo Caption *</label>
         <input id="club-emblem-footer" type="text" name="emblem_footer" class="form-control" value="{{ old('emblem_footer', $club->emblem_footer) }}" maxlength="150" required>
      </div>
      <div class="form-check">
         <input type="hidden" name="is_active" value="0">
         <input type="checkbox" class="form-check-input" id="club-is-active" name="is_active" value="1" @checked(old('is_active', $club->exists ? $club->is_active : true))>
         <label class="form-check-label" for="club-is-active">Show this club on the public website</label>
      </div>
   </div>

   <div class="card-panel">
      <h5 class="font-weight-bold mb-3">Search Engine Information</h5>
      <div class="form-group">
         <label for="club-seo-title">Page Title *</label>
         <input id="club-seo-title" type="text" name="seo_title" class="form-control" value="{{ old('seo_title', $club->seo_title) }}" maxlength="255" required>
      </div>
      <div class="form-group">
         <label for="club-seo-description">Meta Description *</label>
         <textarea id="club-seo-description" name="seo_description" class="form-control" rows="2" maxlength="1000" required>{{ old('seo_description', $club->seo_description) }}</textarea>
      </div>
      <div class="form-group mb-0">
         <label for="club-seo-keywords">Meta Keywords *</label>
         <input id="club-seo-keywords" type="text" name="seo_keywords" class="form-control" value="{{ old('seo_keywords', $club->seo_keywords) }}" maxlength="1000" required>
      </div>
   </div>

   <div class="card-panel">
      <h5 class="font-weight-bold mb-3">Club Overview &amp; Focus</h5>
      <div class="form-group">
         <label for="club-overview-badge">Overview Badge *</label>
         <input id="club-overview-badge" type="text" name="overview_badge" class="form-control" value="{{ old('overview_badge', $club->overview_badge) }}" maxlength="150" required>
      </div>
      <div class="form-group">
         <label for="club-overview">Overview Text *</label>
         <textarea id="club-overview" name="overview" class="form-control" rows="4" required>{{ old('overview', $club->overview) }}</textarea>
      </div>
      <div class="form-row">
         <div class="form-group col-md-6">
            <label for="club-focus-badge">Focus Badge *</label>
            <input id="club-focus-badge" type="text" name="focus_badge" class="form-control" value="{{ old('focus_badge', $club->focus_badge) }}" maxlength="150" required>
         </div>
         <div class="form-group col-md-6">
            <label for="club-focus-title">Focus Heading *</label>
            <input id="club-focus-title" type="text" name="focus_title" class="form-control" value="{{ old('focus_title', $club->focus_title) }}" maxlength="255" required>
         </div>
      </div>
      <div class="form-group mb-0">
         <label for="club-focus-areas">Focus Areas *</label>
         <textarea id="club-focus-areas" name="focus_areas_text" class="form-control" rows="4" required>{{ $focusAreasText }}</textarea>
         <small class="form-text text-muted">Enter one focus area per line.</small>
      </div>
   </div>

   <div class="card-panel">
      <div class="d-flex justify-content-between align-items-center flex-wrap mb-3" style="gap:10px;">
         <h5 class="font-weight-bold mb-0">Activities &amp; Modules</h5>
         <button type="button" class="btn btn-outline-primary btn-sm" id="add-club-activity">
            <i class="fa-solid fa-plus mr-1"></i> Add Module
         </button>
      </div>
      <div class="form-row">
         <div class="form-group col-md-6">
            <label for="club-activities-badge">Activities Badge *</label>
            <input id="club-activities-badge" type="text" name="activities_badge" class="form-control" value="{{ old('activities_badge', $club->activities_badge) }}" maxlength="150" required>
         </div>
         <div class="form-group col-md-6">
            <label for="club-activities-title">Activities Heading *</label>
            <input id="club-activities-title" type="text" name="activities_title" class="form-control" value="{{ old('activities_title', $club->activities_title) }}" maxlength="255" required>
         </div>
      </div>
      <div class="form-group">
         <label for="club-activities-description">Activities Introduction *</label>
         <textarea id="club-activities-description" name="activities_description" class="form-control" rows="2" maxlength="1000" required>{{ old('activities_description', $club->activities_description) }}</textarea>
      </div>

      <div id="club-activities-list" data-next-index="{{ count($formActivities) }}">
         @foreach ($formActivities as $index => $activity)
            @php
               $activityItems = $activity['items'] ?? [];
               $itemsText = $activity['items_text'] ?? collect($activityItems)
                  ->map(fn (array $item): string => (($item['featured'] ?? false) ? '* ' : '').($item['text'] ?? ''))
                  ->implode("\n");
            @endphp
            <section class="club-activity-editor border rounded p-3 mb-3" data-index="{{ $index }}">
               <div class="d-flex justify-content-between align-items-center mb-3">
                  <h6 class="font-weight-bold mb-0">Module</h6>
                  <button type="button" class="btn btn-outline-danger btn-sm remove-club-activity">
                     <i class="fa-solid fa-xmark mr-1"></i> Remove
                  </button>
               </div>
               <div class="form-row">
                  <div class="form-group col-md-6">
                     <label>Category Label *</label>
                     <input type="text" name="activities[{{ $index }}][badge]" class="form-control" value="{{ old("activities.{$index}.badge", $activity['badge'] ?? '') }}" maxlength="150" required>
                  </div>
                  <div class="form-group col-md-6">
                     <label>Category Icon Class *</label>
                     <input type="text" name="activities[{{ $index }}][badge_icon]" class="form-control" value="{{ old("activities.{$index}.badge_icon", $activity['badge_icon'] ?? 'fa-solid fa-star') }}" maxlength="100" required>
                  </div>
               </div>
               <div class="form-row">
                  <div class="form-group col-md-6">
                     <label>Module Title *</label>
                     <input type="text" name="activities[{{ $index }}][title]" class="form-control" value="{{ old("activities.{$index}.title", $activity['title'] ?? '') }}" maxlength="255" required>
                  </div>
                  <div class="form-group col-md-6">
                     <label>Title Icon Class *</label>
                     <input type="text" name="activities[{{ $index }}][title_icon]" class="form-control" value="{{ old("activities.{$index}.title_icon", $activity['title_icon'] ?? 'fa-solid fa-star') }}" maxlength="100" required>
                  </div>
               </div>
               <div class="form-group mb-2">
                  <label>Activity Items *</label>
                  <textarea name="activities[{{ $index }}][items_text]" class="form-control" rows="4" required>{{ old("activities.{$index}.items_text", $itemsText) }}</textarea>
                  <small class="form-text text-muted">Enter one activity per line. Start a line with * to show a star instead of a check icon.</small>
               </div>
            </section>
         @endforeach
      </div>

      <template id="club-activity-template">
         <section class="club-activity-editor border rounded p-3 mb-3" data-index="__INDEX__">
            <div class="d-flex justify-content-between align-items-center mb-3">
               <h6 class="font-weight-bold mb-0">Module</h6>
               <button type="button" class="btn btn-outline-danger btn-sm remove-club-activity">
                  <i class="fa-solid fa-xmark mr-1"></i> Remove
               </button>
            </div>
            <div class="form-row">
               <div class="form-group col-md-6">
                  <label>Category Label *</label>
                  <input type="text" name="activities[__INDEX__][badge]" class="form-control" maxlength="150" required>
               </div>
               <div class="form-group col-md-6">
                  <label>Category Icon Class *</label>
                  <input type="text" name="activities[__INDEX__][badge_icon]" class="form-control" value="fa-solid fa-star" maxlength="100" required>
               </div>
            </div>
            <div class="form-row">
               <div class="form-group col-md-6">
                  <label>Module Title *</label>
                  <input type="text" name="activities[__INDEX__][title]" class="form-control" maxlength="255" required>
               </div>
               <div class="form-group col-md-6">
                  <label>Title Icon Class *</label>
                  <input type="text" name="activities[__INDEX__][title_icon]" class="form-control" value="fa-solid fa-star" maxlength="100" required>
               </div>
            </div>
            <div class="form-group mb-2">
               <label>Activity Items *</label>
               <textarea name="activities[__INDEX__][items_text]" class="form-control" rows="4" required></textarea>
               <small class="form-text text-muted">Enter one activity per line. Start a line with * to show a star instead of a check icon.</small>
            </div>
         </section>
      </template>
   </div>

   <div class="d-flex justify-content-end mb-4" style="gap:8px;">
      <a href="{{ route('admin.clubs.index') }}" class="btn btn-outline-secondary">Cancel</a>
      <button type="submit" class="btn btn-primary">
         <i class="fa-solid fa-floppy-disk mr-1"></i> {{ $isEditing ? 'Save Club Changes' : 'Create Club' }}
      </button>
   </div>
</form>
@endsection

@section('script')
<script>
document.addEventListener('DOMContentLoaded', function () {
   const list = document.getElementById('club-activities-list');
   const addButton = document.getElementById('add-club-activity');
   const template = document.getElementById('club-activity-template');

   if (!list || !addButton || !template) {
      return;
   }

   let nextIndex = Number(list.dataset.nextIndex || 0);

   addButton.addEventListener('click', function () {
      const activityMarkup = template.innerHTML.replaceAll('__INDEX__', String(nextIndex));
      list.insertAdjacentHTML('beforeend', activityMarkup);
      nextIndex += 1;
   });

   list.addEventListener('click', function (event) {
      const removeButton = event.target.closest('.remove-club-activity');
      if (removeButton) {
         removeButton.closest('.club-activity-editor').remove();
      }
   });
});
</script>
@endsection
