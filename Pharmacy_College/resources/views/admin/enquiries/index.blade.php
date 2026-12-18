@extends('layouts.master')

@section('title', 'Admission Enquiries | SRGI College of Pharmacy')

@section('content')
<div class="row column_title">
   <div class="col-md-12">
      <div class="page_title d-flex justify-content-between align-items-center">
         <h2>Admissions &amp; Lead Pipeline</h2>
         <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addEnquiryModal">
            <i class="fa-solid fa-plus mr-1"></i> New Walk-In / Phone Enquiry
         </button>
      </div>
   </div>
</div>

<div class="card-panel">
   <div class="table-responsive">
      <table class="table table-bordered table-hover datatable">
         <thead class="thead-dark">
            <tr>
               <th>Enquiry No</th>
               <th>Applicant</th>
               <th>Phone / Email</th>
               <th>Course</th>
               <th>12th Stream &amp; %</th>
               <th>Source</th>
               <th>Status</th>
               <th>Action</th>
            </tr>
         </thead>
         <tbody>
            @foreach($enquiries as $enq)
               <tr>
                  <td><code>{{ $enq->enquiry_no }}</code></td>
                  <td><strong>{{ $enq->student_name }}</strong><br><small class="text-muted">{{ $enq->city ?? '-' }}</small></td>
                  <td>{{ $enq->phone }}<br><small>{{ $enq->email ?? '-' }}</small></td>
                  <td>{{ $enq->course_name ?? ($enq->course->short_name ?? '-') }}</td>
                  <td>{{ $enq->stream_12th ?? '-' }} {{ $enq->percentage_12th ? '(' . $enq->percentage_12th . '%)' : '' }}</td>
                  <td><span class="badge badge-secondary">{{ ucfirst(str_replace('_', ' ', $enq->source)) }}</span></td>
                  <td>
                     <form action="{{ route('enquiries.status', $enq) }}" method="POST" class="d-flex" style="gap:4px;">
                        @csrf @method('PATCH')
                        <select name="status" class="form-control form-control-sm" onchange="this.form.submit()">
                           @foreach(['new','follow_up','docs_pending','eligible','admitted','closed'] as $st)
                              <option value="{{ $st }}" {{ $enq->status === $st ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $st)) }}</option>
                           @endforeach
                        </select>
                     </form>
                  </td>
                  <td>
                     <div class="d-flex align-items-center" style="gap:6px;">
                        <button type="button"
                                class="btn btn-outline-primary btn-sm edit-enquiry-btn"
                                data-toggle="modal"
                                data-target="#editEnquiryModal"
                                data-action="{{ route('admin.enquiries.update', $enq) }}"
                                data-name="{{ $enq->student_name }}"
                                data-phone="{{ $enq->phone }}"
                                data-email="{{ $enq->email }}"
                                data-course="{{ $enq->course_id }}"
                                data-source="{{ $enq->source }}"
                                data-stream="{{ $enq->stream_12th }}"
                                data-pct="{{ $enq->percentage_12th }}"
                                data-city="{{ $enq->city }}"
                                data-remarks="{{ $enq->remarks }}">
                           <i class="fa-solid fa-pen"></i>
                        </button>
                        @if($enq->status !== 'admitted')
                           <form action="{{ route('admin.enquiries.convert', $enq) }}" method="POST">
                              @csrf
                              <button type="submit" class="btn btn-success btn-sm"><i class="fa-solid fa-user-check mr-1"></i> Admit</button>
                           </form>
                        @else
                           <span class="badge badge-success">Enrolled</span>
                        @endif
                        <form action="{{ route('admin.enquiries.destroy', $enq) }}" method="POST" onsubmit="return confirm('Delete enquiry for {{ $enq->student_name }}?');">
                           @csrf @method('DELETE')
                           <button type="submit" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i></button>
                        </form>
                     </div>
                  </td>
               </tr>
            @endforeach
         </tbody>
      </table>
   </div>
</div>

<div class="card-panel" id="contact-messages">
   <h5 class="font-weight-bold mb-3">Website Contact Us Messages ({{ ($contactMessages ?? collect())->count() }})</h5>
   <div class="table-responsive">
      <table class="table table-bordered table-hover datatable">
         <thead class="thead-dark">
            <tr>
               <th>Sender Name</th>
               <th>Phone / Email</th>
               <th>Message</th>
               <th>Received</th>
               <th style="width:90px;">Action</th>
            </tr>
         </thead>
         <tbody>
            @foreach($contactMessages ?? [] as $cm)
               <tr>
                  <td><strong>{{ $cm->name }}</strong></td>
                  <td>{{ $cm->phone }}<br><small>{{ $cm->email }}</small></td>
                  <td>{{ $cm->message }}</td>
                  <td>{{ optional($cm->created_at)->format('d M Y, h:i A') }}</td>
                  <td>
                     <form action="{{ route('admin.contact-messages.destroy', $cm) }}" method="POST" onsubmit="return confirm('Delete message from {{ $cm->name }}?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i></button>
                     </form>
                  </td>
               </tr>
            @endforeach
         </tbody>
      </table>
   </div>
</div>

<div class="modal fade" id="addEnquiryModal" tabindex="-1">
   <div class="modal-dialog">
      <form class="modal-content" action="{{ route('admin.enquiries.store') }}" method="POST">
         @csrf
         <div class="modal-header"><h5 class="modal-title">Add Admission Enquiry</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
         <div class="modal-body">
            <div class="form-group"><label>Applicant Name *</label><input type="text" name="student_name" class="form-control" required></div>
            <div class="form-row">
               <div class="form-group col-md-6"><label>Phone *</label><input type="text" name="phone" class="form-control" required></div>
               <div class="form-group col-md-6"><label>Email</label><input type="email" name="email" class="form-control"></div>
            </div>
            <div class="form-row">
               <div class="form-group col-md-6"><label>Course *</label>
                  <select name="course_id" class="form-control" required>
                     @foreach($courses as $c)<option value="{{ $c->id }}">{{ $c->short_name }} ({{ $c->name }})</option>@endforeach
                  </select>
               </div>
               <div class="form-group col-md-6"><label>Source *</label>
                  <select name="source" class="form-control">
                     <option value="walk_in">Walk-in</option><option value="phone">Phone</option><option value="website">Website</option><option value="referral">Referral</option><option value="camp">Camp</option>
                  </select>
               </div>
            </div>
            <div class="form-row">
               <div class="form-group col-md-4"><label>12th Stream</label>
                  <select name="stream_12th" class="form-control">
                     <option value="PCB">PCB</option><option value="PCM">PCM</option><option value="PCMB">PCMB</option><option value="Other">Other</option>
                  </select>
               </div>
               <div class="form-group col-md-4"><label>12th %</label><input type="number" step="0.01" name="percentage_12th" class="form-control"></div>
               <div class="form-group col-md-4"><label>City</label><input type="text" name="city" class="form-control" value="Bhopal"></div>
            </div>
            <div class="form-group"><label>Remarks</label><textarea name="remarks" class="form-control" rows="2"></textarea></div>
         </div>
         <div class="modal-footer"><button type="submit" class="btn btn-primary">Save Enquiry</button></div>
      </form>
   </div>
</div>

<div class="modal fade" id="editEnquiryModal" tabindex="-1">
   <div class="modal-dialog">
      <form id="editEnquiryForm" class="modal-content" action="" method="POST">
         @csrf @method('PUT')
         <div class="modal-header"><h5 class="modal-title">Edit Admission Enquiry</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
         <div class="modal-body">
            <div class="form-group"><label>Applicant Name *</label><input type="text" name="student_name" id="eeName" class="form-control" required></div>
            <div class="form-row">
               <div class="form-group col-md-6"><label>Phone *</label><input type="text" name="phone" id="eePhone" class="form-control" required></div>
               <div class="form-group col-md-6"><label>Email</label><input type="email" name="email" id="eeEmail" class="form-control"></div>
            </div>
            <div class="form-row">
               <div class="form-group col-md-6"><label>Course *</label>
                  <select name="course_id" id="eeCourse" class="form-control" required>
                     @foreach($courses as $c)<option value="{{ $c->id }}">{{ $c->short_name }} ({{ $c->name }})</option>@endforeach
                  </select>
               </div>
               <div class="form-group col-md-6"><label>Source *</label>
                  <select name="source" id="eeSource" class="form-control">
                     <option value="walk_in">Walk-in</option><option value="phone">Phone</option><option value="website">Website</option><option value="referral">Referral</option><option value="camp">Camp</option>
                  </select>
               </div>
            </div>
            <div class="form-row">
               <div class="form-group col-md-4"><label>12th Stream</label>
                  <select name="stream_12th" id="eeStream" class="form-control">
                     <option value="PCB">PCB</option><option value="PCM">PCM</option><option value="PCMB">PCMB</option><option value="Other">Other</option>
                  </select>
               </div>
               <div class="form-group col-md-4"><label>12th %</label><input type="number" step="0.01" name="percentage_12th" id="eePct" class="form-control"></div>
               <div class="form-group col-md-4"><label>City</label><input type="text" name="city" id="eeCity" class="form-control"></div>
            </div>
            <div class="form-group"><label>Remarks</label><textarea name="remarks" id="eeRemarks" class="form-control" rows="2"></textarea></div>
         </div>
         <div class="modal-footer"><button type="submit" class="btn btn-primary">Save Changes</button></div>
      </form>
   </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
   document.querySelectorAll('.edit-enquiry-btn').forEach(function (btn) {
      btn.addEventListener('click', function () {
         document.getElementById('editEnquiryForm').action = btn.getAttribute('data-action');
         document.getElementById('eeName').value = btn.getAttribute('data-name') || '';
         document.getElementById('eePhone').value = btn.getAttribute('data-phone') || '';
         document.getElementById('eeEmail').value = btn.getAttribute('data-email') || '';
         document.getElementById('eeCourse').value = btn.getAttribute('data-course') || '';
         document.getElementById('eeSource').value = btn.getAttribute('data-source') || 'walk_in';
         document.getElementById('eeStream').value = btn.getAttribute('data-stream') || 'PCB';
         document.getElementById('eePct').value = btn.getAttribute('data-pct') || '';
         document.getElementById('eeCity').value = btn.getAttribute('data-city') || '';
         document.getElementById('eeRemarks').value = btn.getAttribute('data-remarks') || '';
      });
   });
});
</script>
@endsection
