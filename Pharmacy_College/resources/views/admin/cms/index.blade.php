@extends('layouts.master')

@section('title', 'Website CMS Manager | SRGI College of Pharmacy')

@section('content')
<div class="row column_title">
   <div class="col-md-12">
      <div class="page_title d-flex flex-wrap justify-content-between align-items-center" style="gap: 14px;">
         <div>
            <h2>Website CMS — Banners, About, Placement, Contact &amp; Achievements</h2>
            <small class="text-muted">Edit public website sections live across Home (/), /about, /placement, /achievements, and /contact without touching code.</small>
         </div>
         <div class="d-flex align-items-center" style="gap: 8px;">
            <a href="{{ route('home') }}" target="_blank" class="btn btn-outline-primary btn-sm font-weight-bold">
               <i class="fa-solid fa-arrow-up-right-from-square mr-1"></i> Preview Live Website
            </a>
         </div>
      </div>
   </div>
</div>

{{-- 4 Summary Cards --}}
<div class="row mb-4">
   <div class="col-md-6 col-xl-3 mb-3 mb-xl-0">
      <div class="rbac-stat-card navy">
         <div>
            <div class="rbac-stat-label">Hero Banners</div>
            <div class="rbac-stat-val">{{ $banners->where('is_active', true)->count() }}</div>
         </div>
         <span class="rbac-stat-icon"><i class="fa-solid fa-images"></i></span>
      </div>
   </div>
   <div class="col-md-6 col-xl-3 mb-3 mb-xl-0">
      <div class="rbac-stat-card gold">
         <div>
            <div class="rbac-stat-label">Recruiter Partners</div>
            <div class="rbac-stat-val">{{ $recruiters->where('is_active', true)->count() }}</div>
         </div>
         <span class="rbac-stat-icon"><i class="fa-solid fa-building-flag"></i></span>
      </div>
   </div>
   <div class="col-md-6 col-xl-3 mb-3 mb-md-0">
      <div class="rbac-stat-card">
         <div>
            <div class="rbac-stat-label">Testimonials</div>
            <div class="rbac-stat-val">{{ $testimonials->where('is_active', true)->count() }}</div>
         </div>
         <span class="rbac-stat-icon"><i class="fa-solid fa-quote-left"></i></span>
      </div>
   </div>
   <div class="col-md-6 col-xl-3">
      <div class="rbac-stat-card green">
         <div>
            <div class="rbac-stat-label">Placement Rate</div>
            <div class="rbac-stat-val">{{ $settings['placement_rate'] ?? '95%' }}</div>
         </div>
         <span class="rbac-stat-icon"><i class="fa-solid fa-chart-line"></i></span>
      </div>
   </div>
</div>

{{-- Tab Navigation --}}
<div class="rbac-panel">
   <div class="rbac-role-strip" role="tablist">
      <button type="button" class="rbac-role-tab {{ $activeTab === 'banners' ? 'active' : '' }}" data-cms-tab="banners">
         <i class="fa-solid fa-images"></i>
         <span>Hero Banners</span>
         <span class="rbac-role-tab-count">{{ $banners->count() }}</span>
      </button>
      <button type="button" class="rbac-role-tab {{ $activeTab === 'about' ? 'active' : '' }}" data-cms-tab="about">
         <i class="fa-solid fa-building-columns"></i>
         <span>About &amp; Leadership</span>
      </button>
      <button type="button" class="rbac-role-tab {{ $activeTab === 'placement' ? 'active' : '' }}" data-cms-tab="placement">
         <i class="fa-solid fa-briefcase"></i>
         <span>Placement &amp; Recruiters</span>
         <span class="rbac-role-tab-count">{{ $recruiters->count() }}</span>
      </button>
      <button type="button" class="rbac-role-tab {{ $activeTab === 'testimonials' ? 'active' : '' }}" data-cms-tab="testimonials">
         <i class="fa-solid fa-comments"></i>
         <span>Student Testimonials</span>
         <span class="rbac-role-tab-count">{{ $testimonials->count() }}</span>
      </button>
      <button type="button" class="rbac-role-tab {{ $activeTab === 'contact' ? 'active' : '' }}" data-cms-tab="contact">
         <i class="fa-solid fa-address-book"></i>
         <span>Contact &amp; Social</span>
      </button>
      @foreach($blockSections as $secKey => $secMeta)
         <button type="button" class="rbac-role-tab {{ $activeTab === $secKey ? 'active' : '' }}" data-cms-tab="{{ $secKey }}">
            <i class="{{ $secMeta['icon'] }}"></i>
            <span>{{ $secMeta['label'] }}</span>
            <span class="rbac-role-tab-count">{{ ($blockItems[$secKey] ?? collect())->count() }}</span>
         </button>
      @endforeach
   </div>

   {{-- TAB 1: HERO BANNERS --}}
   <div class="p-4 cms-tab-pane {{ $activeTab === 'banners' ? '' : 'd-none' }}" data-cms-pane="banners">
      <div class="d-flex justify-content-between align-items-center flex-wrap mb-3" style="gap: 10px;">
         <div>
            <h5 class="font-weight-bold mb-0">Homepage Hero Slider Banners</h5>
            <small class="text-muted">Manage headlines, taglines, action buttons, and background image URLs shown on the main homepage slider.</small>
         </div>
         <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addBannerModal">
            <i class="fa-solid fa-plus mr-1"></i> Add Hero Banner
         </button>
      </div>

      <div class="table-responsive">
         <table class="table table-bordered table-hover">
            <thead class="thead-dark">
               <tr>
                  <th style="width:70px;">Order</th>
                  <th>Headline &amp; Subtitle</th>
                  <th>Primary CTA</th>
                  <th>Status</th>
                  <th style="width:140px;">Actions</th>
               </tr>
            </thead>
            <tbody>
               @forelse($banners as $banner)
                  <tr>
                     <td><span class="badge badge-secondary">#{{ $banner->sort_order }}</span></td>
                     <td>
                        <strong>{{ $banner->title }}</strong><br>
                        <small class="text-muted">{{ $banner->subtitle }}</small>
                     </td>
                     <td>
                        <code>{{ $banner->primary_btn_label ?: 'Apply Now' }}</code>
                        <div class="small text-muted text-nowrap mt-1">&rarr; {{ $banner->primary_btn_url }}</div>
                     </td>
                     <td>
                        @if($banner->is_active)
                           <span class="badge badge-success">Active Live</span>
                        @else
                           <span class="badge badge-secondary">Hidden</span>
                        @endif
                     </td>
                     <td>
                        <div class="d-flex" style="gap: 6px;">
                           <button type="button"
                                   class="btn btn-outline-primary btn-sm cms-edit-banner-btn"
                                   data-toggle="modal"
                                   data-target="#editBannerModal"
                                   data-action="{{ route('admin.cms.banners.update', $banner) }}"
                                   data-subtitle="{{ $banner->subtitle }}"
                                   data-title="{{ $banner->title }}"
                                   data-description="{{ $banner->description }}"
                                   data-image="{{ $banner->image_url }}"
                                   data-features="{{ $banner->features }}"
                                   data-btn-label="{{ $banner->primary_btn_label }}"
                                   data-btn-url="{{ $banner->primary_btn_url }}"
                                   data-order="{{ $banner->sort_order }}"
                                   data-active="{{ $banner->is_active ? '1' : '0' }}">
                              <i class="fa-solid fa-pen"></i>
                           </button>
                           <form action="{{ route('admin.cms.banners.destroy', $banner) }}" method="POST" onsubmit="return confirm('Delete this hero banner?');">
                              @csrf @method('DELETE')
                              <button type="submit" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i></button>
                           </form>
                        </div>
                     </td>
                  </tr>
               @empty
                  <tr><td colspan="5" class="text-center text-muted py-4">No hero banners configured yet.</td></tr>
               @endforelse
            </tbody>
         </table>
      </div>
   </div>

   {{-- TAB 2: ABOUT & LEADERSHIP --}}
   <div class="p-4 cms-tab-pane {{ $activeTab === 'about' ? '' : 'd-none' }}" data-cms-pane="about">
      <form action="{{ route('admin.cms.about.save') }}" method="POST">
         @csrf
         <div class="row">
            <div class="col-md-6 mb-3">
               <label class="font-weight-bold">Section Heading *</label>
               <input type="text" name="about_heading" class="form-control" required value="{{ $settings['about_heading'] ?? '' }}">
            </div>
            <div class="col-md-4 mb-3">
               <label class="font-weight-bold">Subheading *</label>
               <input type="text" name="about_subheading" class="form-control" required value="{{ $settings['about_subheading'] ?? '' }}">
            </div>
            <div class="col-md-2 mb-3">
               <label class="font-weight-bold">Years Badge *</label>
               <input type="text" name="about_years" class="form-control" required value="{{ $settings['about_years'] ?? '18+' }}">
            </div>
            <div class="col-md-12 mb-3">
               <label class="font-weight-bold">Overview Paragraph 1 *</label>
               <textarea name="about_para_1" rows="3" class="form-control" required>{{ $settings['about_para_1'] ?? '' }}</textarea>
            </div>
            <div class="col-md-6 mb-3">
               <label class="font-weight-bold">Overview Paragraph 2</label>
               <textarea name="about_para_2" rows="3" class="form-control">{{ $settings['about_para_2'] ?? '' }}</textarea>
            </div>
            <div class="col-md-6 mb-3">
               <label class="font-weight-bold">Overview Paragraph 3</label>
               <textarea name="about_para_3" rows="3" class="form-control">{{ $settings['about_para_3'] ?? '' }}</textarea>
            </div>
            <div class="col-md-12 mb-4">
               <label class="font-weight-bold">Highlight Feature Pills (comma-separated)</label>
               <input type="text" name="about_pills" class="form-control" value="{{ $settings['about_pills'] ?? '' }}">
            </div>

            <div class="col-12"><hr><h5 class="font-weight-bold mb-3">Chairman &amp; Principal / Director Messages</h5></div>

            <div class="col-md-6 mb-3">
               <label class="font-weight-bold">Chairman Name *</label>
               <input type="text" name="chairman_name" class="form-control" required value="{{ $settings['chairman_name'] ?? '' }}">
            </div>
            <div class="col-md-6 mb-3">
               <label class="font-weight-bold">Chairman Role *</label>
               <input type="text" name="chairman_role" class="form-control" required value="{{ $settings['chairman_role'] ?? '' }}">
            </div>
            <div class="col-md-12 mb-3">
               <label class="font-weight-bold">Chairman Message *</label>
               <textarea name="chairman_message" rows="3" class="form-control" required>{{ $settings['chairman_message'] ?? '' }}</textarea>
            </div>

            <div class="col-md-6 mb-3">
               <label class="font-weight-bold">Principal / Director Name *</label>
               <input type="text" name="director_name" class="form-control" required value="{{ $settings['director_name'] ?? '' }}">
            </div>
            <div class="col-md-6 mb-3">
               <label class="font-weight-bold">Principal / Director Role *</label>
               <input type="text" name="director_role" class="form-control" required value="{{ $settings['director_role'] ?? '' }}">
            </div>
            <div class="col-md-12 mb-3">
               <label class="font-weight-bold">Principal / Director Message *</label>
               <textarea name="director_message" rows="3" class="form-control" required>{{ $settings['director_message'] ?? '' }}</textarea>
            </div>
         </div>

         <div class="text-right">
            <button type="submit" class="btn rbac-save-btn"><i class="fa-solid fa-floppy-disk mr-1"></i> Publish About &amp; Leadership</button>
         </div>
      </form>
   </div>

   {{-- TAB 3: PLACEMENT & RECRUITERS --}}
   <div class="p-4 cms-tab-pane {{ $activeTab === 'placement' ? '' : 'd-none' }}" data-cms-pane="placement">
      <form action="{{ route('admin.cms.placement.save') }}" method="POST" class="mb-4 pb-4 border-bottom">
         @csrf
         <h5 class="font-weight-bold mb-3">Placement Highlights &amp; Statistics</h5>
         <div class="row">
            <div class="col-md-3 mb-3">
               <label class="font-weight-bold">Placement Rate *</label>
               <input type="text" name="placement_rate" class="form-control" required value="{{ $settings['placement_rate'] ?? '95%' }}">
            </div>
            <div class="col-md-3 mb-3">
               <label class="font-weight-bold">Rate Label *</label>
               <input type="text" name="placement_rate_label" class="form-control" required value="{{ $settings['placement_rate_label'] ?? 'Placement Support' }}">
            </div>
            <div class="col-md-3 mb-3">
               <label class="font-weight-bold">Highest Package *</label>
               <input type="text" name="placement_highest_pkg" class="form-control" required value="{{ $settings['placement_highest_pkg'] ?? '₹12.5 LPA' }}">
            </div>
            <div class="col-md-3 mb-3">
               <label class="font-weight-bold">Recruiting Partners *</label>
               <input type="text" name="placement_partners_count" class="form-control" required value="{{ $settings['placement_partners_count'] ?? '50+ Partners' }}">
            </div>
            <div class="col-md-3 mb-3">
               <label class="font-weight-bold">Training Card Heading *</label>
               <input type="text" name="placement_training_title" class="form-control" required value="{{ $settings['placement_training_title'] ?? 'Training' }}">
            </div>
            <div class="col-md-3 mb-3">
               <label class="font-weight-bold">Training Card Subtitle *</label>
               <input type="text" name="placement_training_subtitle" class="form-control" required value="{{ $settings['placement_training_subtitle'] ?? 'Training Programs' }}">
            </div>
            <div class="col-md-3 mb-3">
               <label class="font-weight-bold">Skills Card Heading *</label>
               <input type="text" name="placement_skills_title" class="form-control" required value="{{ $settings['placement_skills_title'] ?? 'Skills' }}">
            </div>
            <div class="col-md-3 mb-3">
               <label class="font-weight-bold">Skills Card Subtitle *</label>
               <input type="text" name="placement_skills_subtitle" class="form-control" required value="{{ $settings['placement_skills_subtitle'] ?? 'Soft Skill Development' }}">
            </div>
         </div>
         <div class="text-right">
            <button type="submit" class="btn rbac-save-btn"><i class="fa-solid fa-floppy-disk mr-1"></i> Save Placement Metrics</button>
         </div>
      </form>

      <div class="d-flex justify-content-between align-items-center flex-wrap mb-3" style="gap: 10px;">
         <h5 class="font-weight-bold mb-0">Corporate &amp; Pharma Recruiters ({{ $recruiters->count() }})</h5>
         <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addRecruiterModal">
            <i class="fa-solid fa-plus mr-1"></i> Add Recruiter
         </button>
      </div>
      <div class="table-responsive">
         <table class="table table-bordered table-hover">
            <thead class="thead-light">
               <tr>
                  <th>Company</th>
                  <th>Package / Role Info</th>
                  <th>Logo URL</th>
                  <th style="width:90px;">Action</th>
               </tr>
            </thead>
            <tbody>
               @forelse($recruiters as $rec)
                  <tr>
                     <td><strong>{{ $rec->company_name }}</strong></td>
                     <td>{{ $rec->package_info ?: '-' }}</td>
                     <td><code>{{ $rec->logo_url ?: 'Text Badge' }}</code></td>
                     <td>
                        <form action="{{ route('admin.cms.recruiters.destroy', $rec) }}" method="POST" onsubmit="return confirm('Remove this recruiter?');">
                           @csrf @method('DELETE')
                           <button type="submit" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i></button>
                        </form>
                     </td>
                  </tr>
               @empty
                  <tr><td colspan="4" class="text-center text-muted">No recruiters added yet.</td></tr>
               @endforelse
            </tbody>
         </table>
      </div>
   </div>

   {{-- TAB 4: TESTIMONIALS --}}
   <div class="p-4 cms-tab-pane {{ $activeTab === 'testimonials' ? '' : 'd-none' }}" data-cms-pane="testimonials">
      <div class="d-flex justify-content-between align-items-center flex-wrap mb-3" style="gap: 10px;">
         <div>
            <h5 class="font-weight-bold mb-0">Student &amp; Alumni Testimonials</h5>
            <small class="text-muted">Displayed dynamically in the Homepage Testimonials section.</small>
         </div>
         <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addTestimonialModal">
            <i class="fa-solid fa-plus mr-1"></i> Add Testimonial
         </button>
      </div>

      <div class="table-responsive">
         <table class="table table-bordered table-hover">
            <thead class="thead-dark">
               <tr>
                  <th>Student Name</th>
                  <th>Course / Placement</th>
                  <th>Quote</th>
                  <th>Status</th>
                  <th style="width:130px;">Actions</th>
               </tr>
            </thead>
            <tbody>
               @forelse($testimonials as $testi)
                  <tr>
                     <td><strong>{{ $testi->student_name }}</strong></td>
                     <td>{{ $testi->program_batch }}</td>
                     <td>{{ \Illuminate\Support\Str::limit($testi->quote, 95) }}</td>
                     <td>
                        @if($testi->is_active)
                           <span class="badge badge-success">Active</span>
                        @else
                           <span class="badge badge-secondary">Hidden</span>
                        @endif
                     </td>
                     <td>
                        <div class="d-flex" style="gap: 6px;">
                           <button type="button"
                                   class="btn btn-outline-primary btn-sm cms-edit-testi-btn"
                                   data-toggle="modal"
                                   data-target="#editTestimonialModal"
                                   data-action="{{ route('admin.cms.testimonials.update', $testi) }}"
                                   data-name="{{ $testi->student_name }}"
                                   data-batch="{{ $testi->program_batch }}"
                                   data-quote="{{ $testi->quote }}"
                                   data-order="{{ $testi->sort_order }}"
                                   data-active="{{ $testi->is_active ? '1' : '0' }}">
                              <i class="fa-solid fa-pen"></i>
                           </button>
                           <form action="{{ route('admin.cms.testimonials.destroy', $testi) }}" method="POST" onsubmit="return confirm('Delete this testimonial?');">
                              @csrf @method('DELETE')
                              <button type="submit" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i></button>
                           </form>
                        </div>
                     </td>
                  </tr>
               @empty
                  <tr><td colspan="5" class="text-center text-muted py-4">No testimonials added yet.</td></tr>
               @endforelse
            </tbody>
         </table>
      </div>
   </div>

   {{-- TAB 5: CONTACT & SOCIAL --}}
   <div class="p-4 cms-tab-pane {{ $activeTab === 'contact' ? '' : 'd-none' }}" data-cms-pane="contact">
      <form action="{{ route('admin.cms.contact.save') }}" method="POST">
         @csrf
         <div class="row">
            <div class="col-12 mb-3">
               <h5 class="font-weight-bold mb-1">Contact Us Page Banner &amp; Message Form</h5>
               <small class="text-muted">Updates displayed live across /contact, Website Top Helpline Bar, and Footer.</small>
               <hr class="mt-2 mb-0">
            </div>

            <div class="col-md-4 mb-3">
               <label class="font-weight-bold">Banner Subtitle *</label>
               <input type="text" name="contact_banner_subtitle" class="form-control" required value="{{ $settings['contact_banner_subtitle'] ?? 'Institutional Contact Details' }}">
            </div>
            <div class="col-md-4 mb-3">
               <label class="font-weight-bold">Banner Main Title *</label>
               <input type="text" name="contact_banner_title" class="form-control" required value="{{ $settings['contact_banner_title'] ?? 'CONTACT US' }}">
            </div>
            <div class="col-md-4 mb-3">
               <label class="font-weight-bold">Direct Message Form Title *</label>
               <input type="text" name="contact_form_heading" class="form-control" required value="{{ $settings['contact_form_heading'] ?? 'Send Us a Direct Message' }}">
            </div>
            <div class="col-md-12 mb-3">
               <label class="font-weight-bold">Banner Tagline *</label>
               <input type="text" name="contact_banner_tagline" class="form-control" required value="{{ $settings['contact_banner_tagline'] ?? 'Connect with the Admission Helpdesk & Institutional Authorities' }}">
            </div>

            <div class="col-12 mt-2 mb-3">
               <h5 class="font-weight-bold mb-1">Admission Helpline, Email &amp; Campus Address</h5>
               <hr class="mt-2 mb-0">
            </div>

            <div class="col-md-4 mb-3">
               <label class="font-weight-bold">Helpline Row Label *</label>
               <input type="text" name="contact_helpline_label" class="form-control" required value="{{ $settings['contact_helpline_label'] ?? 'Helpline :' }}">
            </div>
            <div class="col-md-4 mb-3">
               <label class="font-weight-bold">Primary Helpline Number *</label>
               <input type="text" name="contact_helpline" class="form-control" required value="{{ $settings['contact_helpline'] ?? '+919889032645' }}">
            </div>
            <div class="col-md-4 mb-3">
               <label class="font-weight-bold">Secondary / Toll-Free Number (Optional)</label>
               <input type="text" name="contact_tollfree" class="form-control" placeholder="Leave blank to hide extra row" value="{{ $settings['contact_tollfree'] ?? '' }}">
            </div>

            <div class="col-md-6 mb-3">
               <label class="font-weight-bold">Primary Inquiry Email *</label>
               <input type="email" name="contact_email" class="form-control" required value="{{ $settings['contact_email'] ?? 'srgi.directorph@gmail.com' }}">
            </div>
            <div class="col-md-6 mb-3">
               <label class="font-weight-bold">Secondary / Registrar Email (Optional)</label>
               <input type="email" name="contact_general_email" class="form-control" placeholder="Leave blank to hide extra row" value="{{ $settings['contact_general_email'] ?? '' }}">
            </div>

            <div class="col-md-12 mb-3">
               <label class="font-weight-bold">Campus Full Address *</label>
               <textarea name="contact_address" rows="2" class="form-control" required>{{ $settings['contact_address'] ?? 'SR Group of Institutions (College of Pharmacy), NH-75, Gwalior Road, Jhansi (Uttar Pradesh) - 284419' }}</textarea>
            </div>

            <div class="col-12 mt-2 mb-3">
               <h5 class="font-weight-bold mb-1">Google Maps &amp; Social Media Links</h5>
               <hr class="mt-2 mb-0">
            </div>

            <div class="col-md-6 mb-3">
               <label class="font-weight-bold">Google Maps &ldquo;Open in Maps&rdquo; URL *</label>
               <input type="text" name="contact_map_url" class="form-control" required value="{{ $settings['contact_map_url'] ?? 'https://maps.google.com/?q=SR+Group+of+Institutions+College+of+Pharmacy+Jhansi' }}">
            </div>
            <div class="col-md-6 mb-3">
               <label class="font-weight-bold">Google Maps Embed URL (iframe src) *</label>
               <input type="text" name="contact_map_embed" class="form-control" required value="{{ $settings['contact_map_embed'] ?? 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d115286.23098522302!2d78.50645065!3d25.4484257!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x397777174db14bc9%3A0x6a0a038f0d367468!2sJhansi%2C%20Uttar%20Pradesh!5e0!3m2!1sen!2sin!4v1689000000000!5m2!1sen!2sin' }}">
            </div>

            <div class="col-md-6 mb-3">
               <label class="font-weight-bold">Facebook URL</label>
               <input type="text" name="contact_facebook_url" class="form-control" value="{{ $settings['contact_facebook_url'] ?? '#' }}">
            </div>
            <div class="col-md-6 mb-3">
               <label class="font-weight-bold">Instagram URL</label>
               <input type="text" name="contact_instagram_url" class="form-control" value="{{ $settings['contact_instagram_url'] ?? '#' }}">
            </div>
            <div class="col-md-6 mb-3">
               <label class="font-weight-bold">LinkedIn URL</label>
               <input type="text" name="contact_linkedin_url" class="form-control" value="{{ $settings['contact_linkedin_url'] ?? '#' }}">
            </div>
            <div class="col-md-6 mb-3">
               <label class="font-weight-bold">YouTube URL</label>
               <input type="text" name="contact_youtube_url" class="form-control" value="{{ $settings['contact_youtube_url'] ?? '#' }}">
            </div>
         </div>

         <div class="text-right">
            <button type="submit" class="btn rbac-save-btn"><i class="fa-solid fa-floppy-disk mr-1"></i> Save Contact &amp; Social</button>
         </div>
      </form>
   </div>

   {{-- TABS 6-9: WHY CHOOSE, APPROVALS, RESEARCH & INNOVATION, CAMPUS LIFE --}}
   @foreach($blockSections as $secKey => $secMeta)
      @php
         $secItems = $blockItems[$secKey] ?? collect();
      @endphp
      <div class="p-4 cms-tab-pane {{ $activeTab === $secKey ? '' : 'd-none' }}" data-cms-pane="{{ $secKey }}">
         {{-- Section Heading / Overview Editor --}}
         <form action="{{ route('admin.cms.home-sections.save') }}" method="POST" class="p-3 mb-4 border rounded" style="background: #f8fafc;">
            @csrf
            <input type="hidden" name="return_tab" value="{{ $secKey }}">
            @if($secKey === 'why_choose')
               <div class="row align-items-end">
                  <div class="col-md-9">
                     <label class="font-weight-bold mb-1">Section Heading (Home &amp; /about)</label>
                     <input type="text" name="why_choose_heading" class="form-control" value="{{ $settings['why_choose_heading'] ?? 'Why Choose SRGI College of Pharmacy?' }}">
                  </div>
                  <div class="col-md-3 mt-2 mt-md-0">
                     <button type="submit" class="btn btn-primary btn-block"><i class="fa-solid fa-floppy-disk mr-1"></i> Save Heading</button>
                  </div>
               </div>
            @elseif($secKey === 'approval')
               <div class="row align-items-end">
                  <div class="col-md-9">
                     <label class="font-weight-bold mb-1">Section Heading (Home Page)</label>
                     <input type="text" name="approvals_heading" class="form-control" value="{{ $settings['approvals_heading'] ?? 'Approvals & Affiliations' }}">
                  </div>
                  <div class="col-md-3 mt-2 mt-md-0">
                     <button type="submit" class="btn btn-primary btn-block"><i class="fa-solid fa-floppy-disk mr-1"></i> Save Heading</button>
                  </div>
               </div>
            @elseif($secKey === 'campus_life')
               <div class="row align-items-end">
                  <div class="col-md-9">
                     <label class="font-weight-bold mb-1">Campus Life Section Heading</label>
                     <input type="text" name="campus_life_heading" class="form-control" value="{{ $settings['campus_life_heading'] ?? 'Campus Life' }}">
                  </div>
                  <div class="col-md-3 mt-2 mt-md-0">
                     <button type="submit" class="btn btn-primary btn-block"><i class="fa-solid fa-floppy-disk mr-1"></i> Save Heading</button>
                  </div>
               </div>
            @elseif($secKey === 'research_item')
               <h6 class="font-weight-bold mb-3" style="color: #0A2540;"><i class="fa-solid fa-microscope mr-1"></i> Research &amp; Innovation Overview Block (Left Panel)</h6>
               <div class="row">
                  <div class="col-md-4 form-group mb-2">
                     <label>Heading</label>
                     <input type="text" name="research_heading" class="form-control" value="{{ $settings['research_heading'] ?? 'Research & Innovation' }}">
                  </div>
                  <div class="col-md-4 form-group mb-2">
                     <label>Button Label</label>
                     <input type="text" name="research_btn_label" class="form-control" value="{{ $settings['research_btn_label'] ?? 'View Research' }}">
                  </div>
                  <div class="col-md-4 form-group mb-2">
                     <label>Button URL</label>
                     <input type="text" name="research_btn_url" class="form-control" value="{{ $settings['research_btn_url'] ?? '/research' }}">
                  </div>
                  <div class="col-md-10 form-group mb-0">
                     <label>Overview Paragraph</label>
                     <textarea name="research_description" rows="2" class="form-control">{{ $settings['research_description'] ?? '' }}</textarea>
                  </div>
                  <div class="col-md-2 d-flex align-items-end mt-2 mt-md-0">
                     <button type="submit" class="btn btn-primary btn-block"><i class="fa-solid fa-floppy-disk mr-1"></i> Save</button>
                  </div>
               </div>
            @elseif($secKey === 'achievement')
               <h6 class="font-weight-bold mb-3" style="color: #0A2540;"><i class="fa-solid fa-trophy mr-1"></i> /achievements Banner, Featured Milestone &amp; Bottom CTA</h6>
               <div class="row">
                  <div class="col-md-6 form-group mb-3">
                     <label class="font-weight-bold">Banner Subtitle</label>
                     <input type="text" name="achievements_banner_subtitle" class="form-control" value="{{ $settings['achievements_banner_subtitle'] ?? 'INSTITUTIONAL DISTINCTIONS & HONORS' }}">
                  </div>
                  <div class="col-md-6 form-group mb-3">
                     <label class="font-weight-bold">Banner Title</label>
                     <input type="text" name="achievements_banner_title" class="form-control" value="{{ $settings['achievements_banner_title'] ?? 'Awards & Recognition' }}">
                  </div>
                  <div class="col-md-12 form-group mb-3">
                     <label class="font-weight-bold">Banner Tagline</label>
                     <input type="text" name="achievements_banner_tagline" class="form-control" value="{{ $settings['achievements_banner_tagline'] ?? 'Celebrating Academic Excellence, GPAT Qualifiers, Student Laurels & Pharmaceutical Research Milestones' }}">
                  </div>
                  <div class="col-md-6 form-group mb-3">
                     <label class="font-weight-bold">Featured Badge Label</label>
                     <input type="text" name="achievements_feature_badge" class="form-control" value="{{ $settings['achievements_feature_badge'] ?? 'Premier Pharmacy Institution of Bundelkhand' }}">
                  </div>
                  <div class="col-md-6 form-group mb-3">
                     <label class="font-weight-bold">Featured Box Title</label>
                     <input type="text" name="achievements_feature_title" class="form-control" value="{{ $settings['achievements_feature_title'] ?? 'SR Group of Institutions (College of Pharmacy), Jhansi' }}">
                  </div>
                  <div class="col-md-12 form-group mb-3">
                     <label class="font-weight-bold">Featured Box Lead Summary</label>
                     <textarea name="achievements_feature_lead" rows="3" class="form-control">{{ $settings['achievements_feature_lead'] ?? '' }}</textarea>
                  </div>
                  <div class="col-md-12 form-group mb-3">
                     <label class="font-weight-bold">Highlight Pills (comma-separated)</label>
                     <input type="text" name="achievements_feature_pills" class="form-control" value="{{ $settings['achievements_feature_pills'] ?? 'PCI Approved, AKTU & BTE UP Affiliated, GPAT & Merit Rankers, 95% Placement Record, 10+ Specialized Pharma Labs' }}">
                  </div>
                  <div class="col-12"><hr class="mt-1 mb-3"></div>
                  <div class="col-md-8 form-group mb-3">
                     <label class="font-weight-bold">Bottom CTA Heading</label>
                     <input type="text" name="achievements_cta_heading" class="form-control" value="{{ $settings['achievements_cta_heading'] ?? 'Have an Achievement or Research Honor to Share?' }}">
                  </div>
                  <div class="col-md-4 form-group mb-3">
                     <label class="font-weight-bold">CTA Button Label</label>
                     <input type="text" name="achievements_cta_btn_label" class="form-control" value="{{ $settings['achievements_cta_btn_label'] ?? 'Submit Achievement' }}">
                  </div>
                  <div class="col-md-12 form-group mb-3">
                     <label class="font-weight-bold">Bottom CTA Description</label>
                     <input type="text" name="achievements_cta_description" class="form-control" value="{{ $settings['achievements_cta_description'] ?? 'Students and faculty members can submit awards, GPAT ranks, patents, and contest laurels for institutional showcase.' }}">
                  </div>
                  <div class="col-12 text-right">
                     <button type="submit" class="btn rbac-save-btn"><i class="fa-solid fa-floppy-disk mr-1"></i> Save Achievements Header</button>
                  </div>
               </div>
            @elseif($secKey === 'gallery')
               <h6 class="font-weight-bold mb-3" style="color: #0A2540;"><i class="fa-solid fa-photo-film mr-1"></i> Homepage Our Gallery Section Heading &amp; Button</h6>
               <div class="row">
                  <div class="col-md-4 form-group mb-3">
                     <label class="font-weight-bold">Section Heading</label>
                     <input type="text" name="gallery_heading" class="form-control" value="{{ $settings['gallery_heading'] ?? 'Our Gallery' }}">
                  </div>
                  <div class="col-md-4 form-group mb-3">
                     <label class="font-weight-bold">View More Button Label</label>
                     <input type="text" name="gallery_btn_label" class="form-control" value="{{ $settings['gallery_btn_label'] ?? 'View More' }}">
                  </div>
                  <div class="col-md-4 form-group mb-3">
                     <label class="font-weight-bold">View More Button URL</label>
                     <input type="text" name="gallery_btn_url" class="form-control" value="{{ $settings['gallery_btn_url'] ?? '/life-at-srgi' }}">
                  </div>
                  <div class="col-md-12 form-group mb-3">
                     <label class="font-weight-bold">Section Subtitle</label>
                     <textarea name="gallery_description" rows="2" class="form-control">{{ $settings['gallery_description'] ?? '' }}</textarea>
                  </div>
                  <div class="col-12 text-right">
                     <button type="submit" class="btn rbac-save-btn"><i class="fa-solid fa-floppy-disk mr-1"></i> Save Gallery Header</button>
                  </div>
               </div>
            @elseif($secKey === 'life_gallery')
               <h6 class="font-weight-bold mb-3" style="color: #0A2540;"><i class="fa-solid fa-camera-retro mr-1"></i> /life-at-srgi Hero, Panache Fest, Photo Gallery Heading &amp; CTA</h6>
               <div class="row">
                  <div class="col-md-6 form-group mb-3">
                     <label class="font-weight-bold">Hero Eyebrow</label>
                     <input type="text" name="life_hero_eyebrow" class="form-control" value="{{ $settings['life_hero_eyebrow'] ?? 'Experience Learning Beyond Classrooms' }}">
                  </div>
                  <div class="col-md-6 form-group mb-3">
                     <label class="font-weight-bold">Hero Title</label>
                     <input type="text" name="life_hero_title" class="form-control" value="{{ $settings['life_hero_title'] ?? 'Life at SRGI' }}">
                  </div>
                  <div class="col-md-6 form-group mb-3">
                     <label class="font-weight-bold">Campus Life Label</label>
                     <input type="text" name="life_section_label" class="form-control" value="{{ $settings['life_section_label'] ?? 'Campus Life at SRGI' }}">
                  </div>
                  <div class="col-md-6 form-group mb-3">
                     <label class="font-weight-bold">Campus Life Heading</label>
                     <input type="text" name="life_section_title" class="form-control" value="{{ $settings['life_section_title'] ?? 'A Journey Beyond Classrooms' }}">
                  </div>
                  <div class="col-md-12 form-group mb-3">
                     <label class="font-weight-bold">Campus Life Intro</label>
                     <textarea name="life_section_description" rows="2" class="form-control">{{ $settings['life_section_description'] ?? '' }}</textarea>
                  </div>
                  <div class="col-md-6 form-group mb-3">
                     <label class="font-weight-bold">Panache Section Heading</label>
                     <input type="text" name="life_panache_title" class="form-control" value="{{ $settings['life_panache_title'] ?? 'PANACHE – Techno-Cultural & Management Fest' }}">
                  </div>
                  <div class="col-md-6 form-group mb-3">
                     <label class="font-weight-bold">Photo Gallery Heading</label>
                     <input type="text" name="life_gallery_title" class="form-control" value="{{ $settings['life_gallery_title'] ?? 'Explore Life at SRGI' }}">
                  </div>
                  <div class="col-md-12 form-group mb-3">
                     <label class="font-weight-bold">Panache Intro</label>
                     <textarea name="life_panache_intro" rows="2" class="form-control">{{ $settings['life_panache_intro'] ?? '' }}</textarea>
                  </div>
                  <div class="col-md-6 form-group mb-3">
                     <label class="font-weight-bold">Gallery Badge Label</label>
                     <input type="text" name="life_gallery_label" class="form-control" value="{{ $settings['life_gallery_label'] ?? 'Campus Moments' }}">
                  </div>
                  <div class="col-md-6 form-group mb-3">
                     <label class="font-weight-bold">Bottom CTA Heading</label>
                     <input type="text" name="life_cta_title" class="form-control" value="{{ $settings['life_cta_title'] ?? 'SRGI – A Campus Where Futures Take Shape' }}">
                  </div>
                  <div class="col-md-6 form-group mb-3">
                     <label class="font-weight-bold">Photo Gallery Subtitle</label>
                     <input type="text" name="life_gallery_description" class="form-control" value="{{ $settings['life_gallery_description'] ?? 'A glimpse into the events, facilities, activities and everyday experiences that make our campus vibrant.' }}">
                  </div>
                  <div class="col-md-6 form-group mb-3">
                     <label class="font-weight-bold">Bottom CTA Description</label>
                     <input type="text" name="life_cta_description" class="form-control" value="{{ $settings['life_cta_description'] ?? '' }}">
                  </div>
                  <div class="col-12 text-right">
                     <button type="submit" class="btn rbac-save-btn"><i class="fa-solid fa-floppy-disk mr-1"></i> Save Life at SRGI Content</button>
                  </div>
               </div>
            @endif
         </form>

         <div class="d-flex justify-content-between align-items-center flex-wrap mb-3" style="gap: 10px;">
            <div>
               <h5 class="font-weight-bold mb-0">{{ $secMeta['label'] }} Cards &amp; Tabs</h5>
               <small class="text-muted">Add, edit, reorder, or hide items live on {{ $secKey === 'achievement' ? '/achievements' : ($secKey === 'life_gallery' ? '/life-at-srgi' : 'the homepage') }}.</small>
            </div>
            <button type="button"
                    class="btn btn-primary btn-sm cms-add-block-btn"
                    data-toggle="modal"
                    data-target="#addBlockItemModal"
                    data-section="{{ $secKey }}"
                    data-section-label="{{ $secMeta['label'] }}"
                    data-default-icon="{{ $secMeta['default_item_icon'] }}">
               <i class="fa-solid fa-plus mr-1"></i> Add {{ $secMeta['label'] }} Item
            </button>
         </div>

         <div class="table-responsive">
            <table class="table table-bordered table-hover">
               <thead class="thead-dark">
                  <tr>
                     <th style="width: 70px;">Order</th>
                     <th>Title &amp; Meta</th>
                     <th>Details / Link</th>
                     <th style="width: 100px;">Status</th>
                     <th style="width: 130px;">Actions</th>
                  </tr>
               </thead>
               <tbody>
                  @php
                     $iconPalette = [
                        'card-blue'   => ['bg' => '#e0f2fe', 'fg' => '#0284c7'],
                        'card-green'  => ['bg' => '#dcfce7', 'fg' => '#16a34a'],
                        'card-orange' => ['bg' => '#ffedd5', 'fg' => '#ea580c'],
                        'card-purple' => ['bg' => '#f3e8ff', 'fg' => '#7c3aed'],
                        'card-royal'  => ['bg' => '#dbeafe', 'fg' => '#2563eb'],
                        'card-teal'   => ['bg' => '#ccfbf1', 'fg' => '#0d9488'],
                     ];
                  @endphp
                  @forelse($secItems as $bItem)
                     @php
                        $icColors = $iconPalette[$bItem->color_variant ?? 'card-blue'] ?? ['bg' => '#eff6ff', 'fg' => '#163974'];
                     @endphp
                     <tr>
                        <td><span class="badge badge-light">#{{ $bItem->sort_order }}</span></td>
                        <td>
                           <div class="d-flex align-items-center" style="gap: 10px;">
                              @if($bItem->image_url)
                                 @php
                                    $bImgSrc = str_starts_with($bItem->image_url, 'http') || str_starts_with($bItem->image_url, '/') ? $bItem->image_url : asset($bItem->image_url);
                                 @endphp
                                 <img src="{{ $bImgSrc }}" alt="{{ $bItem->title }}" style="height: 40px; width: 54px; object-fit: {{ ($secKey === 'campus_life' || $secKey === 'life_gallery') ? 'cover' : 'contain' }}; background: #fff; border: 1px solid #e2e8f0; border-radius: 6px; padding: {{ ($secKey === 'campus_life' || $secKey === 'life_gallery') ? '0' : '2px' }}; flex-shrink: 0;">
                              @endif
                              @if($bItem->icon && (($secKey !== 'campus_life' && $secKey !== 'life_gallery') || ! $bItem->image_url))
                                 <span class="d-inline-flex align-items-center justify-content-center rounded" style="width: 38px; height: 38px; background: {{ $icColors['bg'] }}; color: {{ $icColors['fg'] }}; font-size: 15px; flex-shrink: 0;"><i class="{{ $bItem->icon }}"></i></span>
                              @endif
                              <div>
                                 <strong>{{ $bItem->title }}</strong>
                                 @if($secKey === 'achievement')
                                    <div class="small text-primary font-weight-bold">
                                       {{ strtoupper($bItem->group_key ?: 'institute') }}
                                       @if($bItem->group_label) • {{ $bItem->group_label }} @endif
                                       @if($bItem->badge) • {{ $bItem->badge }} @endif
                                    </div>
                                 @elseif($secKey === 'gallery')
                                    <span class="badge {{ $bItem->group_key === 'video' ? 'badge-warning' : 'badge-info' }} mt-1">
                                       {{ $bItem->group_key === 'video' ? 'Video Gallery' : 'Photo Gallery' }}
                                    </span>
                                 @elseif($bItem->group_label)
                                    <div class="small text-primary font-weight-bold">Tab: {{ $bItem->group_label }}</div>
                                 @elseif($bItem->badge)
                                    <div class="small text-muted">{{ $bItem->badge }}</div>
                                 @endif
                              </div>
                           </div>
                        </td>
                        <td>
                           @if($bItem->description)
                              <div class="small">{{ \Illuminate\Support\Str::limit($bItem->description, 100) }}</div>
                           @endif
                           @if($secKey === 'achievement')
                              @if($bItem->action_label)
                                 <small class="text-muted"><strong>Conferred by:</strong> {{ $bItem->action_label }}</small>
                              @endif
                           @elseif($secKey === 'gallery')
                              @if($bItem->group_key === 'video' && $bItem->action_url)
                                 <small class="text-muted"><strong>Video Embed:</strong> <code>{{ \Illuminate\Support\Str::limit($bItem->action_url, 60) }}</code></small>
                              @elseif($bItem->image_url)
                                 <small class="text-muted"><strong>Photo:</strong> <code>{{ \Illuminate\Support\Str::limit($bItem->image_url, 60) }}</code></small>
                              @endif
                           @else
                              @if($bItem->action_label || $bItem->action_url)
                                 <small class="text-muted">{{ $bItem->action_label ?: 'Link' }} &rarr; {{ $bItem->action_url }}</small>
                              @endif
                              @if($bItem->badge && $bItem->group_label)
                                 <small class="badge badge-info">{{ $bItem->badge }}</small>
                              @endif
                           @endif
                        </td>
                        <td>
                           @if($bItem->is_active)
                              <span class="badge badge-success">Active</span>
                           @else
                              <span class="badge badge-secondary">Hidden</span>
                           @endif
                        </td>
                        <td>
                           <div class="d-flex" style="gap: 6px;">
                              <button type="button"
                                      class="btn btn-outline-primary btn-sm cms-edit-block-btn"
                                      data-toggle="modal"
                                      data-target="#editBlockItemModal"
                                      data-action="{{ route('admin.cms.blocks.update', $bItem) }}"
                                      data-section="{{ $bItem->section }}"
                                      data-title="{{ $bItem->title }}"
                                      data-group-key="{{ $bItem->group_key }}"
                                      data-group="{{ $bItem->group_label }}"
                                      data-badge="{{ $bItem->badge }}"
                                      data-description="{{ $bItem->description }}"
                                      data-icon="{{ $bItem->icon }}"
                                      data-image="{{ $bItem->image_url }}"
                                      data-color="{{ $bItem->color_variant }}"
                                      data-action-label="{{ $bItem->action_label }}"
                                      data-action-url="{{ $bItem->action_url }}"
                                      data-order="{{ $bItem->sort_order }}"
                                      data-active="{{ $bItem->is_active ? '1' : '0' }}">
                                 <i class="fa-solid fa-pen"></i>
                              </button>
                              <form action="{{ route('admin.cms.blocks.destroy', $bItem) }}" method="POST" onsubmit="return confirm('Remove this item from website?');">
                                 @csrf @method('DELETE')
                                 <button type="submit" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i></button>
                              </form>
                           </div>
                        </td>
                     </tr>
                  @empty
                     <tr><td colspan="5" class="text-center text-muted py-4">No items added yet for {{ $secMeta['label'] }}.</td></tr>
                  @endforelse
               </tbody>
            </table>
         </div>
      </div>
   @endforeach
</div>

{{-- MODALS --}}
<div class="modal fade" id="addBannerModal" tabindex="-1">
   <div class="modal-dialog modal-lg">
      <form class="modal-content" action="{{ route('admin.cms.banners.store') }}" method="POST" enctype="multipart/form-data">
         @csrf
         <div class="modal-header"><h5 class="modal-title">Add Hero Banner Slide</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
         <div class="modal-body">
            <div class="form-row">
               <div class="form-group col-md-6"><label>Subtitle *</label><input type="text" name="subtitle" class="form-control" required placeholder="e.g., Welcome to SRGI College of Pharmacy"></div>
               <div class="form-group col-md-6"><label>Upload Banner Image (Optional)</label><input type="file" name="image_file" accept="image/*" class="form-control-file"></div>
            </div>
            <div class="form-group"><label>Or Paste Background Image URL</label><input type="text" name="image_url" class="form-control" value="/assets/pharmacy_campus_building.jpg" placeholder="Paste any image URL or keep default"></div>
            <div class="form-group"><label>Headline Title *</label><input type="text" name="title" class="form-control" required placeholder="e.g., Admissions Open 2026-27"></div>
            <div class="form-group"><label>Description</label><textarea name="description" rows="2" class="form-control"></textarea></div>
            <div class="form-group"><label>Feature Badges (comma-separated)</label><input type="text" name="features" class="form-control" placeholder="PCI Approved, AKTU &amp; BTE Affiliated, 10+ Modern Labs"></div>
            <div class="form-row">
               <div class="form-group col-md-5"><label>Primary Button Label</label><input type="text" name="primary_btn_label" class="form-control" value="Apply Now"></div>
               <div class="form-group col-md-5"><label>Primary Button URL</label><input type="text" name="primary_btn_url" class="form-control" value="/admissions"></div>
               <div class="form-group col-md-2"><label>Order</label><input type="number" name="sort_order" class="form-control" value="1"></div>
            </div>
            <div class="form-check"><input type="checkbox" class="form-check-input" id="addBannerActive" name="is_active" value="1" checked><label class="form-check-label" for="addBannerActive">Active on Homepage</label></div>
         </div>
         <div class="modal-footer"><button type="submit" class="btn btn-primary">Publish Banner</button></div>
      </form>
   </div>
</div>

<div class="modal fade" id="editBannerModal" tabindex="-1">
   <div class="modal-dialog modal-lg">
      <form id="editBannerForm" class="modal-content" action="" method="POST" enctype="multipart/form-data">
         @csrf @method('PUT')
         <div class="modal-header"><h5 class="modal-title">Edit Hero Banner Slide</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
         <div class="modal-body">
            <div class="form-row">
               <div class="form-group col-md-6"><label>Subtitle *</label><input type="text" name="subtitle" id="ebSubtitle" class="form-control" required></div>
               <div class="form-group col-md-6"><label>Upload New Image (Optional)</label><input type="file" name="image_file" accept="image/*" class="form-control-file"></div>
            </div>
            <div class="form-group"><label>Or Background Image URL</label><input type="text" name="image_url" id="ebImage" class="form-control"></div>
            <div class="form-group"><label>Headline Title *</label><input type="text" name="title" id="ebTitle" class="form-control" required></div>
            <div class="form-group"><label>Description</label><textarea name="description" id="ebDesc" rows="2" class="form-control"></textarea></div>
            <div class="form-group"><label>Feature Badges (comma-separated)</label><input type="text" name="features" id="ebFeatures" class="form-control"></div>
            <div class="form-row">
               <div class="form-group col-md-5"><label>Primary Button Label</label><input type="text" name="primary_btn_label" id="ebBtnLabel" class="form-control"></div>
               <div class="form-group col-md-5"><label>Primary Button URL</label><input type="text" name="primary_btn_url" id="ebBtnUrl" class="form-control"></div>
               <div class="form-group col-md-2"><label>Order</label><input type="number" name="sort_order" id="ebOrder" class="form-control"></div>
            </div>
            <div class="form-check"><input type="checkbox" class="form-check-input" id="ebActive" name="is_active" value="1"><label class="form-check-label" for="ebActive">Active on Homepage</label></div>
         </div>
         <div class="modal-footer"><button type="submit" class="btn btn-primary">Save Banner Changes</button></div>
      </form>
   </div>
</div>

<div class="modal fade" id="addRecruiterModal" tabindex="-1">
   <div class="modal-dialog">
      <form class="modal-content" action="{{ route('admin.cms.recruiters.store') }}" method="POST">
         @csrf
         <div class="modal-header"><h5 class="modal-title">Add Recruiter Partner</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
         <div class="modal-body">
            <div class="form-group"><label>Company Name *</label><input type="text" name="company_name" class="form-control" required placeholder="e.g., Abbott Healthcare"></div>
            <div class="form-group"><label>Package / Role Info</label><input type="text" name="package_info" class="form-control" placeholder="e.g., Up to ₹6.5 LPA"></div>
            <div class="form-group"><label>Logo Image Path (Optional)</label><input type="text" name="logo_url" class="form-control" placeholder="/assets/companylogo4.png"></div>
            <div class="form-check"><input type="checkbox" class="form-check-input" id="addRecActive" name="is_active" value="1" checked><label class="form-check-label" for="addRecActive">Active on Website</label></div>
         </div>
         <div class="modal-footer"><button type="submit" class="btn btn-primary">Add Recruiter</button></div>
      </form>
   </div>
</div>

<div class="modal fade" id="addTestimonialModal" tabindex="-1">
   <div class="modal-dialog">
      <form class="modal-content" action="{{ route('admin.cms.testimonials.store') }}" method="POST">
         @csrf
         <div class="modal-header"><h5 class="modal-title">Add Student Testimonial</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
         <div class="modal-body">
            <div class="form-group"><label>Student Name *</label><input type="text" name="student_name" class="form-control" required placeholder="e.g., Anjali Joshi"></div>
            <div class="form-group"><label>Course / Placement Badge *</label><input type="text" name="program_batch" class="form-control" required placeholder="e.g., B.Pharm • Cipla Ltd."></div>
            <div class="form-group"><label>Testimonial Quote *</label><textarea name="quote" rows="3" class="form-control" required></textarea></div>
            <div class="form-check"><input type="checkbox" class="form-check-input" id="addTestiActive" name="is_active" value="1" checked><label class="form-check-label" for="addTestiActive">Active on Website</label></div>
         </div>
         <div class="modal-footer"><button type="submit" class="btn btn-primary">Publish Testimonial</button></div>
      </form>
   </div>
</div>

<div class="modal fade" id="editTestimonialModal" tabindex="-1">
   <div class="modal-dialog">
      <form id="editTestimonialForm" class="modal-content" action="" method="POST">
         @csrf @method('PUT')
         <div class="modal-header"><h5 class="modal-title">Edit Student Testimonial</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
         <div class="modal-body">
            <div class="form-group"><label>Student Name *</label><input type="text" name="student_name" id="etName" class="form-control" required></div>
            <div class="form-group"><label>Course / Placement Badge *</label><input type="text" name="program_batch" id="etBatch" class="form-control" required></div>
            <div class="form-group"><label>Testimonial Quote *</label><textarea name="quote" id="etQuote" rows="3" class="form-control" required></textarea></div>
            <div class="form-group"><label>Order</label><input type="number" name="sort_order" id="etOrder" class="form-control"></div>
            <div class="form-check"><input type="checkbox" class="form-check-input" id="etActive" name="is_active" value="1"><label class="form-check-label" for="etActive">Active on Website</label></div>
         </div>
         <div class="modal-footer"><button type="submit" class="btn btn-primary">Save Changes</button></div>
      </form>
   </div>
</div>

{{-- SHARED MODALS FOR HOME BLOCK SECTIONS --}}
<div class="modal fade" id="addBlockItemModal" tabindex="-1">
   <div class="modal-dialog modal-lg">
      <form class="modal-content" action="{{ route('admin.cms.blocks.store') }}" method="POST" enctype="multipart/form-data">
         @csrf
         <input type="hidden" name="section" id="abSection" value="why_choose">
         <div class="modal-header">
            <h5 class="modal-title" id="abModalTitle">Add Section Item</h5>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
         </div>
         <div class="modal-body">
            <div class="row">
               <div class="col-md-8 form-group"><label>Title *</label><input type="text" name="title" class="form-control" required placeholder="e.g., Clinical Pharmacy Lab or Patent Grants"></div>
               <div class="col-md-4 form-group"><label>Order</label><input type="number" name="sort_order" class="form-control" min="1" value="1"></div>
               <div class="col-md-6 form-group cms-blk-ach-cat d-none">
                  <label>Filter Tab Category *</label>
                  <select name="group_key" id="abGroupKey" class="form-control" disabled>
                     <option value="institute">Institutional &amp; Approvals</option>
                     <option value="student">Student &amp; GPAT Laurels</option>
                     <option value="faculty">Faculty &amp; Research</option>
                     <option value="placement">Placement Milestones</option>
                  </select>
               </div>
               <div class="col-md-6 form-group cms-blk-gal-type d-none">
                  <label>Gallery Tab *</label>
                  <select name="group_key" id="abGalleryType" class="form-control" disabled>
                     <option value="photo">Photo Gallery</option>
                     <option value="video">Video Gallery (YouTube Embed)</option>
                  </select>
               </div>
               <div class="col-md-6 form-group cms-blk-group"><label class="cms-blk-group-lbl">Research Tab Name</label><input type="text" name="group_label" id="abGroup" class="form-control" placeholder="e.g., View Research, Publications, Patents"></div>
               <div class="col-md-6 form-group cms-blk-badge-wrap"><label class="cms-blk-badge-lbl">Subtitle / Tag / Agency Badge</label><input type="text" name="badge" class="form-control" placeholder="e.g., 2026 or Statutory Regulatory Body"></div>
               <div class="col-md-12 form-group cms-blk-desc-wrap"><label>Description</label><textarea name="description" rows="3" class="form-control" placeholder="Short description shown on the card or research tab..."></textarea></div>
               <div class="col-md-12 form-group cms-blk-icon-wrap">
                  <label>Icon (Preview &amp; Quick Pick)</label>
                  <div class="d-flex align-items-center" style="gap: 8px;">
                     <span id="abIconPreview" class="d-inline-flex align-items-center justify-content-center rounded border" style="width: 38px; height: 38px; background: #eff6ff; color: #163974; font-size: 16px; flex-shrink: 0;"><i class="fa-solid fa-star"></i></span>
                     <input type="text" name="icon" id="abIcon" class="form-control cms-icon-input" data-preview="abIconPreview" placeholder="fa-solid fa-star">
                  </div>
                  <div class="d-flex flex-wrap mt-2" style="gap: 5px;">
                     @foreach(['fa-solid fa-graduation-cap', 'fa-solid fa-flask-vial', 'fa-solid fa-industry', 'fa-solid fa-microchip', 'fa-solid fa-user-doctor', 'fa-solid fa-briefcase', 'fa-solid fa-pills', 'fa-solid fa-certificate', 'fa-solid fa-building-columns', 'fa-solid fa-award', 'fa-solid fa-futbol', 'fa-solid fa-music', 'fa-solid fa-people-group', 'fa-solid fa-heart-pulse'] as $presetIcon)
                        <button type="button" class="btn btn-light btn-sm border cms-icon-preset" data-target-input="abIcon" data-icon="{{ $presetIcon }}" title="{{ $presetIcon }}" style="padding: 3px 8px;">
                           <i class="{{ $presetIcon }}"></i>
                        </button>
                     @endforeach
                  </div>
               </div>
               <div class="col-md-4 form-group cms-blk-color">
                  <label>Card Accent Theme</label>
                  <select name="color_variant" class="form-control">
                     <option value="card-blue">Blue</option>
                     <option value="card-green">Green</option>
                     <option value="card-orange">Orange</option>
                     <option value="card-purple">Purple</option>
                     <option value="card-royal">Royal Blue</option>
                     <option value="card-teal">Teal</option>
                  </select>
               </div>
               <div class="col-md-4 form-group cms-blk-action"><label class="cms-blk-action-lbl">Button Label</label><input type="text" name="action_label" class="form-control" placeholder="Explore or Conferred By"></div>
               <div class="col-md-6 form-group cms-blk-action-url"><label class="cms-blk-action-url-lbl">Button Link URL</label><input type="text" name="action_url" class="form-control" placeholder="/life-at-srgi or https://www.youtube.com/embed/..."></div>
               <div class="col-md-6 form-group cms-blk-image"><label>Card Photo / Logo Upload</label><input type="file" name="image_file" accept="image/*" class="form-control-file"></div>
               <div class="col-md-6 form-group cms-blk-image"><label>Or Photo / Logo URL</label><input type="text" name="image_url" class="form-control" placeholder="/assets/Home%20page/campus_gym.webp"></div>
            </div>
            <div class="form-check"><input type="checkbox" class="form-check-input" id="abActive" name="is_active" value="1" checked><label class="form-check-label" for="abActive">Active on Website</label></div>
         </div>
         <div class="modal-footer"><button type="submit" class="btn btn-primary">Publish Item</button></div>
      </form>
   </div>
</div>

<div class="modal fade" id="editBlockItemModal" tabindex="-1">
   <div class="modal-dialog modal-lg">
      <form id="editBlockItemForm" class="modal-content" action="" method="POST" enctype="multipart/form-data">
         @csrf @method('PUT')
         <div class="modal-header">
            <h5 class="modal-title">Edit Website Item</h5>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
         </div>
         <div class="modal-body">
            <div class="row">
               <div class="col-md-8 form-group"><label>Title *</label><input type="text" name="title" id="ebBlkTitle" class="form-control" required></div>
               <div class="col-md-4 form-group"><label>Order</label><input type="number" name="sort_order" id="ebBlkOrder" class="form-control" min="1"></div>
               <div class="col-md-6 form-group cms-blk-ach-cat d-none">
                  <label>Filter Tab Category *</label>
                  <select name="group_key" id="ebBlkGroupKey" class="form-control" disabled>
                     <option value="institute">Institutional &amp; Approvals</option>
                     <option value="student">Student &amp; GPAT Laurels</option>
                     <option value="faculty">Faculty &amp; Research</option>
                     <option value="placement">Placement Milestones</option>
                  </select>
               </div>
               <div class="col-md-6 form-group cms-blk-gal-type d-none">
                  <label>Gallery Tab *</label>
                  <select name="group_key" id="ebBlkGalleryType" class="form-control" disabled>
                     <option value="photo">Photo Gallery</option>
                     <option value="video">Video Gallery (YouTube Embed)</option>
                  </select>
               </div>
               <div class="col-md-6 form-group cms-blk-group"><label class="cms-blk-group-lbl">Research Tab Name</label><input type="text" name="group_label" id="ebBlkGroup" class="form-control"></div>
               <div class="col-md-6 form-group cms-blk-badge-wrap"><label class="cms-blk-badge-lbl">Subtitle / Tag / Agency Badge</label><input type="text" name="badge" id="ebBlkBadge" class="form-control"></div>
               <div class="col-md-12 form-group cms-blk-desc-wrap"><label>Description</label><textarea name="description" id="ebBlkDesc" rows="3" class="form-control"></textarea></div>
               <div class="col-md-12 form-group cms-blk-icon-wrap">
                  <label>Icon (Preview &amp; Quick Pick)</label>
                  <div class="d-flex align-items-center" style="gap: 8px;">
                     <span id="ebBlkIconPreview" class="d-inline-flex align-items-center justify-content-center rounded border" style="width: 38px; height: 38px; background: #eff6ff; color: #163974; font-size: 16px; flex-shrink: 0;"><i class="fa-solid fa-star"></i></span>
                     <input type="text" name="icon" id="ebBlkIcon" class="form-control cms-icon-input" data-preview="ebBlkIconPreview" placeholder="fa-solid fa-star">
                  </div>
                  <div class="d-flex flex-wrap mt-2" style="gap: 5px;">
                     @foreach(['fa-solid fa-graduation-cap', 'fa-solid fa-flask-vial', 'fa-solid fa-industry', 'fa-solid fa-microchip', 'fa-solid fa-user-doctor', 'fa-solid fa-briefcase', 'fa-solid fa-pills', 'fa-solid fa-certificate', 'fa-solid fa-building-columns', 'fa-solid fa-award', 'fa-solid fa-futbol', 'fa-solid fa-music', 'fa-solid fa-people-group', 'fa-solid fa-heart-pulse'] as $presetIcon)
                        <button type="button" class="btn btn-light btn-sm border cms-icon-preset" data-target-input="ebBlkIcon" data-icon="{{ $presetIcon }}" title="{{ $presetIcon }}" style="padding: 3px 8px;">
                           <i class="{{ $presetIcon }}"></i>
                        </button>
                     @endforeach
                  </div>
               </div>
               <div class="col-md-4 form-group cms-blk-color">
                  <label>Card Accent Theme</label>
                  <select name="color_variant" id="ebBlkColor" class="form-control">
                     <option value="card-blue">Blue</option>
                     <option value="card-green">Green</option>
                     <option value="card-orange">Orange</option>
                     <option value="card-purple">Purple</option>
                     <option value="card-royal">Royal Blue</option>
                     <option value="card-teal">Teal</option>
                  </select>
               </div>
               <div class="col-md-4 form-group cms-blk-action"><label class="cms-blk-action-lbl">Button Label</label><input type="text" name="action_label" id="ebBlkActionLabel" class="form-control"></div>
               <div class="col-md-6 form-group cms-blk-action-url"><label class="cms-blk-action-url-lbl">Button Link URL</label><input type="text" name="action_url" id="ebBlkActionUrl" class="form-control"></div>
               <div class="col-md-12 form-group cms-blk-image d-none" id="ebBlkImagePreviewWrap">
                  <label>Current Card Photo / Logo</label>
                  <div class="p-2 border rounded bg-light d-inline-block">
                     <img id="ebBlkImagePreview" src="" alt="Preview" style="max-height: 80px; max-width: 180px; object-fit: cover; border-radius: 6px;">
                  </div>
               </div>
               <div class="col-md-6 form-group cms-blk-image"><label>Upload New Photo / Logo</label><input type="file" name="image_file" accept="image/*" class="form-control-file"></div>
               <div class="col-md-6 form-group cms-blk-image"><label>Or Photo / Logo URL</label><input type="text" name="image_url" id="ebBlkImage" class="form-control"></div>
            </div>
            <div class="form-check"><input type="checkbox" class="form-check-input" id="ebBlkActive" name="is_active" value="1"><label class="form-check-label" for="ebBlkActive">Active on Website</label></div>
         </div>
         <div class="modal-footer"><button type="submit" class="btn btn-primary">Save Changes</button></div>
      </form>
   </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
   const tabBtns = document.querySelectorAll('[data-cms-tab]');
   const panes = document.querySelectorAll('[data-cms-pane]');

   tabBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
         const target = btn.getAttribute('data-cms-tab');
         tabBtns.forEach(b => b.classList.remove('active'));
         btn.classList.add('active');
         panes.forEach(p => p.classList.toggle('d-none', p.getAttribute('data-cms-pane') !== target));
         if (window.history && window.history.replaceState) {
            const url = new URL(window.location.href);
            url.searchParams.set('tab', target);
            window.history.replaceState({}, '', url.toString());
         }
      });
   });

   document.querySelectorAll('.cms-edit-banner-btn').forEach(function (btn) {
      btn.addEventListener('click', function () {
         document.getElementById('editBannerForm').action = btn.getAttribute('data-action');
         document.getElementById('ebSubtitle').value = btn.getAttribute('data-subtitle') || '';
         document.getElementById('ebTitle').value = btn.getAttribute('data-title') || '';
         document.getElementById('ebDesc').value = btn.getAttribute('data-description') || '';
         document.getElementById('ebImage').value = btn.getAttribute('data-image') || '';
         document.getElementById('ebFeatures').value = btn.getAttribute('data-features') || '';
         document.getElementById('ebBtnLabel').value = btn.getAttribute('data-btn-label') || '';
         document.getElementById('ebBtnUrl').value = btn.getAttribute('data-btn-url') || '';
         document.getElementById('ebOrder').value = btn.getAttribute('data-order') || '1';
         document.getElementById('ebActive').checked = btn.getAttribute('data-active') === '1';
      });
   });

   document.querySelectorAll('.cms-edit-testi-btn').forEach(function (btn) {
      btn.addEventListener('click', function () {
         document.getElementById('editTestimonialForm').action = btn.getAttribute('data-action');
         document.getElementById('etName').value = btn.getAttribute('data-name') || '';
         document.getElementById('etBatch').value = btn.getAttribute('data-batch') || '';
         document.getElementById('etQuote').value = btn.getAttribute('data-quote') || '';
         document.getElementById('etOrder').value = btn.getAttribute('data-order') || '1';
         document.getElementById('etActive').checked = btn.getAttribute('data-active') === '1';
      });
   });

   function syncIconPreview(inputEl) {
      if (!inputEl) return;
      const previewId = inputEl.getAttribute('data-preview');
      const previewEl = previewId ? document.getElementById(previewId) : null;
      if (previewEl) {
         previewEl.innerHTML = '<i class="' + (inputEl.value.trim() || 'fa-solid fa-star') + '"></i>';
      }
   }

   document.querySelectorAll('.cms-icon-input').forEach(function (inputEl) {
      inputEl.addEventListener('input', function () { syncIconPreview(inputEl); });
   });

   document.querySelectorAll('.cms-icon-preset').forEach(function (presetBtn) {
      presetBtn.addEventListener('click', function () {
         const inputEl = document.getElementById(presetBtn.getAttribute('data-target-input'));
         if (!inputEl) return;
         inputEl.value = presetBtn.getAttribute('data-icon') || 'fa-solid fa-star';
         syncIconPreview(inputEl);
      });
   });

   function toggleBlockModalFields(container, section) {
      const isAchievement = (section === 'achievement');
      const isGallery = (section === 'gallery');
      const isLifeGallery = (section === 'life_gallery');
      const isPhotoOnly = (isGallery || isLifeGallery);
      const showImage = (section === 'approval' || section === 'campus_life' || isAchievement || isPhotoOnly);
      const showGroup = (section === 'research_item' || isAchievement);
      container.querySelectorAll('.cms-blk-ach-cat').forEach(el => {
         el.classList.toggle('d-none', !isAchievement);
         const sel = el.querySelector('select[name="group_key"]');
         if (sel) sel.disabled = !isAchievement;
      });
      container.querySelectorAll('.cms-blk-gal-type').forEach(el => {
         el.classList.toggle('d-none', !isGallery);
         const sel = el.querySelector('select[name="group_key"]');
         if (sel) sel.disabled = !isGallery;
      });
      container.querySelectorAll('.cms-blk-group').forEach(el => el.classList.toggle('d-none', !showGroup));
      container.querySelectorAll('.cms-blk-badge-wrap, .cms-blk-desc-wrap, .cms-blk-icon-wrap').forEach(el => el.classList.toggle('d-none', isPhotoOnly));
      container.querySelectorAll('.cms-blk-color').forEach(el => el.classList.toggle('d-none', section !== 'why_choose' && !isAchievement));
      container.querySelectorAll('.cms-blk-image').forEach(el => el.classList.toggle('d-none', !showImage));
      container.querySelectorAll('.cms-blk-action').forEach(el => el.classList.toggle('d-none', section !== 'campus_life' && !isAchievement));
      container.querySelectorAll('.cms-blk-action-url').forEach(el => el.classList.toggle('d-none', section !== 'campus_life' && !isGallery));
      container.querySelectorAll('.cms-blk-group-lbl').forEach(el => {
         el.textContent = isAchievement ? 'Card Category Tag (Footer)' : 'Research Tab Name';
      });
      container.querySelectorAll('.cms-blk-badge-lbl').forEach(el => {
         el.textContent = isAchievement ? 'Year Badge (e.g., 2026)' : 'Subtitle / Tag / Agency Badge';
      });
      container.querySelectorAll('.cms-blk-action-lbl').forEach(el => {
         el.textContent = isAchievement ? 'Conferred / Issued By' : 'Button Label';
      });
      container.querySelectorAll('.cms-blk-action-url-lbl').forEach(el => {
         el.textContent = isGallery ? 'YouTube Embed URL (only if Video Gallery)' : 'Button Link URL';
      });
   }

   document.querySelectorAll('.cms-add-block-btn').forEach(function (btn) {
      btn.addEventListener('click', function () {
         const sec = btn.getAttribute('data-section');
         document.getElementById('abSection').value = sec;
         document.getElementById('abModalTitle').textContent = 'Add ' + (btn.getAttribute('data-section-label') || 'Section') + ' Item';
         const abIcon = document.getElementById('abIcon');
         abIcon.value = btn.getAttribute('data-default-icon') || 'fa-solid fa-star';
         syncIconPreview(abIcon);
         document.getElementById('abGroup').value = sec === 'research_item' ? 'View Research' : (sec === 'achievement' ? 'Institutional' : '');
         const abGroupKey = document.getElementById('abGroupKey');
         if (abGroupKey) abGroupKey.value = 'institute';
         const abGalleryType = document.getElementById('abGalleryType');
         if (abGalleryType) abGalleryType.value = 'photo';
         toggleBlockModalFields(document.getElementById('addBlockItemModal'), sec);
      });
   });

   document.querySelectorAll('.cms-edit-block-btn').forEach(function (btn) {
      btn.addEventListener('click', function () {
         const sec = btn.getAttribute('data-section');
         document.getElementById('editBlockItemForm').action = btn.getAttribute('data-action');
         document.getElementById('ebBlkTitle').value = btn.getAttribute('data-title') || '';
         const ebGroupKey = document.getElementById('ebBlkGroupKey');
         if (ebGroupKey) ebGroupKey.value = btn.getAttribute('data-group-key') || 'institute';
         const ebGalleryType = document.getElementById('ebBlkGalleryType');
         if (ebGalleryType) ebGalleryType.value = (btn.getAttribute('data-group-key') === 'video') ? 'video' : 'photo';
         document.getElementById('ebBlkGroup').value = btn.getAttribute('data-group') || '';
         document.getElementById('ebBlkBadge').value = btn.getAttribute('data-badge') || '';
         document.getElementById('ebBlkDesc').value = btn.getAttribute('data-description') || '';
         const ebIcon = document.getElementById('ebBlkIcon');
         ebIcon.value = btn.getAttribute('data-icon') || '';
         syncIconPreview(ebIcon);
         document.getElementById('ebBlkColor').value = btn.getAttribute('data-color') || 'card-blue';
         document.getElementById('ebBlkActionLabel').value = btn.getAttribute('data-action-label') || '';
         document.getElementById('ebBlkActionUrl').value = btn.getAttribute('data-action-url') || '';
         const imgVal = btn.getAttribute('data-image') || '';
         document.getElementById('ebBlkImage').value = imgVal;
         toggleBlockModalFields(document.getElementById('editBlockItemModal'), sec);
         const prevWrap = document.getElementById('ebBlkImagePreviewWrap');
         const prevImg = document.getElementById('ebBlkImagePreview');
         if (prevWrap && prevImg) {
            const hasPreview = (sec === 'approval' || sec === 'campus_life' || sec === 'achievement' || sec === 'gallery' || sec === 'life_gallery') && imgVal !== '';
            prevWrap.classList.toggle('d-none', !hasPreview);
            if (hasPreview) {
               prevImg.src = (imgVal.startsWith('http') || imgVal.startsWith('/')) ? imgVal : ('/' + imgVal);
            }
         }
         document.getElementById('ebBlkOrder').value = btn.getAttribute('data-order') || '1';
         document.getElementById('ebBlkActive').checked = btn.getAttribute('data-active') === '1';
      });
   });
});
</script>
@endsection
