<!-- Status Dropdown -->
@php
$permission = DB::table('permissions')->where('role_id',Auth::user()->role_id)->first();

@endphp



<div class="btn-group">
  @if(Auth::user()->is_admin == 'ADM' || $permission->lead_status_change == 2)
  <button type="button" class="btn btn-sm btn-info dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" title="Change Status">
    <i class="ri-exchange-line"></i>
  </button>
  <ul class="dropdown-menu">
    @foreach($statuses as $status)
<li>
  <a 
    href="javascript:void(0);" 
    class="dropdown-item change-status" 
    data-lead-id="{{ $row->id }}" 
    data-status-id="{{ $status->id }}" 
    data-status-name="{{ strtolower($status->status_name) }}" 
  >
    {{ $status->status_name }}
  </a>
</li>

    @endforeach
  </ul>

  @endif
</div>
<!-- Follow Back Button -->

<button 
  type="button" 
  class="btn btn-sm btn-primary followback-btn" 
  data-bs-toggle="modal" 
  data-bs-target="#followBackModal"
  data-lead-id="{{ $row->id }}"
  title="Add Follow back details"
>
  <i class="ri-user-add-line"></i>
</button>
<a href="{{ route('meetings.index') }}" class="text-decoration-none">
<button 
  type="button" 
  class="btn btn-sm btn-success meeting-btn" 
  
>
  <i class="ri-calendar-event-line"></i>
</button>
</a>

@if(Auth::user()->is_admin == 'ADM' || $permission->lead_show == 2)

<a 
  href="{{ route('admin-leads.show', $row->id) }}" 
  class="btn btn-sm btn-info" 
  title="View Lead"
>
  <i class="ri-eye-line"></i>
</a>
@endif

<!-- Edit Button -->
 @if(Auth::user()->is_admin == 'ADM' || $permission->lead_edit == 2)

<a 
  href="{{ route('admin-leads.edit', $row->id) }}" 
  class="btn btn-sm btn-warning" 
  title="Edit Lead"
>
  <i class="ri-pencil-line"></i>
</a>
@endif

<!-- Delete Button -->
  @if(Auth::user()->is_admin == 'ADM' || $permission->lead_delete == 2)

<form 
  action="{{ route('admin-leads.destroy', $row->id) }}" 
  method="POST" 
  style="display:inline;"
>
  @csrf
  @method('DELETE')
  <button 
    type="submit" 
    class="btn btn-sm btn-danger sa-warning" 
    title="Delete Lead"
  >
    <i class="ri-delete-bin-line"></i>
  </button>
</form>

@endif