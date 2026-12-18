@extends('layouts.master')

@section('title', 'Lab Inventory & Expiry | SRGI College of Pharmacy')

@section('content')
<div class="row column_title">
   <div class="col-md-12">
      <div class="page_title d-flex flex-wrap justify-content-between align-items-center" style="gap: 12px;">
         <div>
            <h2>Pharmacy Lab Equipments, Chemicals &amp; Stock Alerts</h2>
            <small class="text-muted">Track laboratory equipment, chemical reagents, minimum stock alerts, and expiry schedules.</small>
         </div>
         <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addLabItemModal">
            <i class="fa-solid fa-plus mr-1"></i> Add Lab Item
         </button>
      </div>
   </div>
</div>

{{-- 4 Summary Cards --}}
<div class="row mb-4">
   <div class="col-md-6 col-xl-3 mb-3 mb-xl-0">
      <div class="rbac-stat-card navy">
         <div>
            <div class="rbac-stat-label">Total Inventory</div>
            <div class="rbac-stat-val">{{ $items->count() }}</div>
         </div>
         <span class="rbac-stat-icon"><i class="fa-solid fa-boxes-stacked"></i></span>
      </div>
   </div>
   <div class="col-md-6 col-xl-3 mb-3 mb-xl-0">
      <div class="rbac-stat-card green">
         <div>
            <div class="rbac-stat-label">Working / Healthy</div>
            <div class="rbac-stat-val">{{ $items->where('condition_status', 'working')->count() }}</div>
         </div>
         <span class="rbac-stat-icon"><i class="fa-solid fa-circle-check"></i></span>
      </div>
   </div>
   <div class="col-md-6 col-xl-3 mb-3 mb-md-0">
      <div class="rbac-stat-card gold">
         <div>
            <div class="rbac-stat-label">Low Stock Alerts</div>
            <div class="rbac-stat-val">{{ $items->where('condition_status', 'low_stock')->count() }}</div>
         </div>
         <span class="rbac-stat-icon"><i class="fa-solid fa-triangle-exclamation"></i></span>
      </div>
   </div>
   <div class="col-md-6 col-xl-3">
      <div class="rbac-stat-card">
         <div>
            <div class="rbac-stat-label">Expired / Attention</div>
            <div class="rbac-stat-val">{{ $items->whereNotIn('condition_status', ['working', 'low_stock'])->count() }}</div>
         </div>
         <span class="rbac-stat-icon"><i class="fa-solid fa-calendar-xmark"></i></span>
      </div>
   </div>
</div>

<div class="card-panel">
   <div class="table-responsive">
      <table class="table table-bordered table-hover datatable" style="width: 100%;">
         <thead class="thead-dark">
            <tr>
               <th>Code / Barcode</th>
               <th>Item Name</th>
               <th>Category</th>
               <th>Lab &amp; Dept</th>
               <th>Quantity</th>
               <th>Expiry Date</th>
               <th>Status</th>
               <th style="width: 105px;">Action</th>
            </tr>
         </thead>
         <tbody>
            @foreach($items as $item)
               <tr>
                  <td class="text-nowrap">
                     <code>{{ $item->item_code }}</code>
                     <div class="text-muted mt-1" style="font-size: 12px;">{{ $item->barcode }}</div>
                  </td>
                  <td><strong style="color: #0d244c;">{{ $item->name }}</strong></td>
                  <td class="text-nowrap"><span class="badge badge-info">{{ ucfirst($item->category) }}</span></td>
                  <td>
                     <div style="font-weight: 600; color: #0d244c;">{{ $item->location->name ?? '—' }}</div>
                     <div class="text-muted" style="font-size: 12.5px;">{{ $item->department->dept_name ?? '—' }}</div>
                  </td>
                  <td class="text-nowrap">
                     <strong>{{ $item->quantity }} {{ $item->unit }}</strong>
                     <div class="text-muted" style="font-size: 12.5px;">Min: {{ $item->min_stock_alert }}</div>
                  </td>
                  <td class="text-nowrap">{{ $item->expiry_date ?? 'N/A' }}</td>
                  <td class="text-nowrap">
                     <span class="badge badge-{{ $item->condition_status === 'working' ? 'success' : ($item->condition_status === 'expired' ? 'danger' : 'warning') }}">
                        {{ ucfirst(str_replace('_', ' ', $item->condition_status)) }}
                     </span>
                  </td>
                  <td>
                     <div class="d-flex" style="gap:6px;">
                        <button type="button"
                                class="btn btn-outline-primary btn-sm edit-lab-btn"
                                data-toggle="modal"
                                data-target="#editLabItemModal"
                                data-action="{{ route('admin.lab-inventory.update', $item) }}"
                                data-code="{{ $item->item_code }}"
                                data-category="{{ $item->category }}"
                                data-name="{{ $item->name }}"
                                data-location="{{ $item->location_id }}"
                                data-department="{{ $item->department_id }}"
                                data-qty="{{ $item->quantity }}"
                                data-unit="{{ $item->unit }}"
                                data-min="{{ $item->min_stock_alert }}"
                                data-expiry="{{ $item->expiry_date }}">
                           <i class="fa-solid fa-pen"></i>
                        </button>
                        <form action="{{ route('admin.lab-inventory.destroy', $item) }}" method="POST" onsubmit="return confirm('Delete item?');">
                           @csrf @method('DELETE')
                           <button type="submit" class="btn btn-danger btn-sm" title="Delete"><i class="fa-solid fa-trash"></i></button>
                        </form>
                     </div>
                  </td>
               </tr>
            @endforeach
         </tbody>
      </table>
   </div>
</div>

<div class="modal fade" id="addLabItemModal" tabindex="-1">
   <div class="modal-dialog">
      <form class="modal-content" action="{{ route('admin.lab-inventory.store') }}" method="POST">
         @csrf
         <div class="modal-header"><h5 class="modal-title">Add Lab Equipment / Chemical</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
         <div class="modal-body">
            <div class="form-row">
               <div class="form-group col-md-5"><label>Item Code *</label><input type="text" name="item_code" class="form-control" required placeholder="CHM-PHC-020"></div>
               <div class="form-group col-md-7"><label>Category *</label>
                  <select name="category" class="form-control" required>
                     <option value="equipment">Equipment</option><option value="chemical">Chemical</option><option value="instrument">Instrument</option><option value="glassware">Glassware</option>
                  </select>
               </div>
            </div>
            <div class="form-group"><label>Item Name *</label><input type="text" name="name" class="form-control" required></div>
            <div class="form-row">
               <div class="form-group col-md-6"><label>Laboratory *</label>
                  <select name="location_id" class="form-control" required>
                     @foreach($locations as $l)<option value="{{ $l->id }}">{{ $l->name }}</option>@endforeach
                  </select>
               </div>
               <div class="form-group col-md-6"><label>Department *</label>
                  <select name="department_id" class="form-control" required>
                     @foreach($departments as $d)<option value="{{ $d->id }}">{{ $d->dept_name }}</option>@endforeach
                  </select>
               </div>
            </div>
            <div class="form-row">
               <div class="form-group col-md-4"><label>Quantity *</label><input type="number" step="0.01" name="quantity" class="form-control" value="10" required></div>
               <div class="form-group col-md-4"><label>Unit *</label><input type="text" name="unit" class="form-control" value="pcs" required></div>
               <div class="form-group col-md-4"><label>Min Alert *</label><input type="number" step="0.01" name="min_stock_alert" class="form-control" value="5" required></div>
            </div>
            <div class="form-group"><label>Expiry Date (For Chemicals)</label><input type="date" name="expiry_date" class="form-control"></div>
         </div>
         <div class="modal-footer"><button type="submit" class="btn btn-primary">Save Lab Item</button></div>
      </form>
   </div>
</div>

<div class="modal fade" id="editLabItemModal" tabindex="-1">
   <div class="modal-dialog">
      <form id="editLabItemForm" class="modal-content" action="" method="POST">
         @csrf @method('PUT')
         <div class="modal-header"><h5 class="modal-title">Edit Lab Equipment / Chemical</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
         <div class="modal-body">
            <div class="form-row">
               <div class="form-group col-md-5"><label>Item Code *</label><input type="text" name="item_code" id="eliCode" class="form-control" required></div>
               <div class="form-group col-md-7"><label>Category *</label>
                  <select name="category" id="eliCategory" class="form-control" required>
                     <option value="equipment">Equipment</option><option value="chemical">Chemical</option><option value="instrument">Instrument</option><option value="glassware">Glassware</option>
                  </select>
               </div>
            </div>
            <div class="form-group"><label>Item Name *</label><input type="text" name="name" id="eliName" class="form-control" required></div>
            <div class="form-row">
               <div class="form-group col-md-6"><label>Laboratory *</label>
                  <select name="location_id" id="eliLocation" class="form-control" required>
                     @foreach($locations as $l)<option value="{{ $l->id }}">{{ $l->name }}</option>@endforeach
                  </select>
               </div>
               <div class="form-group col-md-6"><label>Department *</label>
                  <select name="department_id" id="eliDept" class="form-control" required>
                     @foreach($departments as $d)<option value="{{ $d->id }}">{{ $d->dept_name }}</option>@endforeach
                  </select>
               </div>
            </div>
            <div class="form-row">
               <div class="form-group col-md-4"><label>Quantity *</label><input type="number" step="0.01" name="quantity" id="eliQty" class="form-control" required></div>
               <div class="form-group col-md-4"><label>Unit *</label><input type="text" name="unit" id="eliUnit" class="form-control" required></div>
               <div class="form-group col-md-4"><label>Min Alert *</label><input type="number" step="0.01" name="min_stock_alert" id="eliMin" class="form-control" required></div>
            </div>
            <div class="form-group"><label>Expiry Date (For Chemicals)</label><input type="date" name="expiry_date" id="eliExpiry" class="form-control"></div>
         </div>
         <div class="modal-footer"><button type="submit" class="btn btn-primary">Save Changes</button></div>
      </form>
   </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
   document.querySelectorAll('.edit-lab-btn').forEach(function (btn) {
      btn.addEventListener('click', function () {
         document.getElementById('editLabItemForm').action = btn.getAttribute('data-action');
         document.getElementById('eliCode').value = btn.getAttribute('data-code') || '';
         document.getElementById('eliCategory').value = btn.getAttribute('data-category') || 'equipment';
         document.getElementById('eliName').value = btn.getAttribute('data-name') || '';
         document.getElementById('eliLocation').value = btn.getAttribute('data-location') || '';
         document.getElementById('eliDept').value = btn.getAttribute('data-department') || '';
         document.getElementById('eliQty').value = btn.getAttribute('data-qty') || '0';
         document.getElementById('eliUnit').value = btn.getAttribute('data-unit') || 'pcs';
         document.getElementById('eliMin').value = btn.getAttribute('data-min') || '0';
         document.getElementById('eliExpiry').value = btn.getAttribute('data-expiry') || '';
      });
   });
});
</script>
@endsection
