@extends('layouts.master')

@section('title', 'Roles & Permissions | SRGI College of Pharmacy')

@section('content')
@php
   $moduleCatalog = [
      'location'   => ['label' => 'Labs & Locations',       'cat' => 'Operations',  'icon' => 'fa-location-dot',     'desc' => 'Campus blocks, labs, classrooms & offices'],
      'department' => ['label' => 'Academic Departments',   'cat' => 'Academic',    'icon' => 'fa-building-columns', 'desc' => 'Pharmacy departments & HOD assignments'],
      'course'     => ['label' => 'Courses & Subjects',     'cat' => 'Academic',    'icon' => 'fa-graduation-cap',   'desc' => 'D.Pharm, B.Pharm intake & subject mapping'],
      'student'    => ['label' => 'Students & Barcode ID',  'cat' => 'Academic',    'icon' => 'fa-user-graduate',    'desc' => 'Student records, enrollment & barcode cards'],
      'enquiry'    => ['label' => 'Admission Enquiries',    'cat' => 'Admissions',  'icon' => 'fa-user-plus',        'desc' => 'Website leads, follow-ups & admissions'],
      'employee'   => ['label' => 'Faculty & Staff',        'cat' => 'HR & Staff',  'icon' => 'fa-chalkboard-user',  'desc' => 'Teaching faculty, PCI IDs & lab staff'],
      'group'      => ['label' => 'Staff & Batch Groups',   'cat' => 'HR & Staff',  'icon' => 'fa-people-group',     'desc' => 'Departmental groups & institutional teams'],
      'lab'        => ['label' => 'Lab Inventory & Expiry', 'cat' => 'Operations',  'icon' => 'fa-flask-vial',       'desc' => 'Chemicals, reagents, stock & expiry alerts'],
      'library'    => ['label' => 'Digital Library',        'cat' => 'Academic',    'icon' => 'fa-book-open-reader', 'desc' => 'Books, ISBN titles & reference availability'],
      'task'       => ['label' => 'Operations Task Board',  'cat' => 'Operations',  'icon' => 'fa-list-check',       'desc' => 'Compliance tasks, deadlines & assignees'],
      'ticket'     => ['label' => 'Grievances & Tickets',   'cat' => 'Support',     'icon' => 'fa-headset',          'desc' => 'Lab repair requests & grievance resolution'],
      'notice'     => ['label' => 'Notices & Seminars',     'cat' => 'Comms',       'icon' => 'fa-bullhorn',         'desc' => 'Circulars, exam alerts & campus seminars'],
      'role'       => ['label' => 'Roles & Permissions',    'cat' => 'Governance',  'icon' => 'fa-shield-halved',    'desc' => 'RBAC hierarchy, role creation & permissions'],
   ];

   $actionColumns = [
      'view_all' => 'View All',
      'view_own' => 'View Own',
      'add'      => 'Add',
      'edit'     => 'Edit',
      'delete'   => 'Delete',
   ];

   $roleIcons = [
      'super-admin'         => 'fa-crown',
      'hod'                 => 'fa-user-tie',
      'faculty'             => 'fa-chalkboard-user',
      'lab-assistant'       => 'fa-flask-vial',
      'admission-counselor' => 'fa-headset',
      'librarian'           => 'fa-book-open',
      'student'             => 'fa-user-graduate',
   ];

   $categories = ['All', 'Academic', 'Operations', 'HR & Staff', 'Admissions', 'Support', 'Comms', 'Governance'];
   $totalAssignedAccounts = $roles->sum(fn ($r) => ($r->users_count ?? 0) + ($r->employees_count ?? 0));
@endphp

{{-- Clean White Executive Header --}}
<div class="row column_title">
   <div class="col-md-12">
      <div class="page_title d-flex flex-wrap justify-content-between align-items-center" style="gap: 14px;">
         <div>
            <h2>Roles &amp; Access Governance (RBAC)</h2>
            <small class="text-muted">Manage institutional roles, department privileges, and module permissions — SRGI College of Pharmacy</small>
         </div>
         <div class="d-flex align-items-center" style="gap: 10px;">
            <button type="button" class="btn btn-primary btn-sm font-weight-bold" data-toggle="modal" data-target="#addRoleModal">
               <i class="fa-solid fa-plus mr-1"></i> Create Role
            </button>
         </div>
      </div>
   </div>
</div>

{{-- 4 Summary KPI Cards --}}
<div class="row mb-4">
   <div class="col-md-6 col-xl-3 mb-3 mb-xl-0">
      <div class="rbac-stat-card navy">
         <div>
            <div class="rbac-stat-label">Institutional Roles</div>
            <div class="rbac-stat-val">{{ $roles->count() }}</div>
         </div>
         <span class="rbac-stat-icon"><i class="fa-solid fa-id-badge"></i></span>
      </div>
   </div>
   <div class="col-md-6 col-xl-3 mb-3 mb-xl-0">
      <div class="rbac-stat-card gold">
         <div>
            <div class="rbac-stat-label">Protected Modules</div>
            <div class="rbac-stat-val">{{ $permissions->count() }}</div>
         </div>
         <span class="rbac-stat-icon"><i class="fa-solid fa-cubes"></i></span>
      </div>
   </div>
   <div class="col-md-6 col-xl-3 mb-3 mb-md-0">
      <div class="rbac-stat-card">
         <div>
            <div class="rbac-stat-label">Granular Access Rules</div>
            <div class="rbac-stat-val">{{ $totalPermissions }}</div>
         </div>
         <span class="rbac-stat-icon"><i class="fa-solid fa-key"></i></span>
      </div>
   </div>
   <div class="col-md-6 col-xl-3">
      <div class="rbac-stat-card green">
         <div>
            <div class="rbac-stat-label">Assigned Members</div>
            <div class="rbac-stat-val">{{ $totalAssignedAccounts }}</div>
         </div>
         <span class="rbac-stat-icon"><i class="fa-solid fa-users-gear"></i></span>
      </div>
   </div>
</div>

{{-- Full-Width Unified RBAC Workspace --}}
<div class="rbac-panel">
   {{-- Horizontal Role Selector Tabs --}}
   <div class="rbac-role-strip" role="tablist" aria-label="Role Directory">
      @foreach($roles as $role)
         @php
            $assignedCount = $role->permissions->count();
            $isActive = $activeRole && $activeRole->id === $role->id;
            $iconClass = $roleIcons[$role->slug] ?? 'fa-user-shield';
         @endphp
         <button type="button"
                 class="rbac-role-tab {{ $isActive ? 'active' : '' }}"
                 data-role-switch="{{ $role->id }}"
                 data-role-slug="{{ $role->slug }}">
            <i class="fa-solid {{ $iconClass }}"></i>
            <span>{{ $role->name }}</span>
            <span class="rbac-role-tab-count" data-role-dir-count="{{ $role->id }}">{{ $assignedCount }}/{{ $totalPermissions }}</span>
         </button>
      @endforeach
   </div>

   {{-- Active Role Permission Console --}}
   @foreach($roles as $role)
      @php
         $assignedIds = $role->permissions->pluck('id')->toArray();
         $assignedCount = count($assignedIds);
         $pct = $totalPermissions > 0 ? round(($assignedCount / $totalPermissions) * 100) : 0;
         $memberCount = ($role->users_count ?? 0) + ($role->employees_count ?? 0);
         $isActive = $activeRole && $activeRole->id === $role->id;
      @endphp
      <div class="rbac-role-pane {{ $isActive ? '' : 'd-none' }}" data-role-pane="{{ $role->id }}">
         <form action="{{ route('admin.roles.permissions', $role) }}" method="POST" class="rbac-perm-form" data-role-id="{{ $role->id }}">
            @csrf

            {{-- Active Role Header --}}
            <div class="rbac-matrix-header">
               <div>
                  <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
                     <h4 class="font-weight-bold mb-0" style="color: #0d244c;">{{ $role->name }}</h4>
                     <span class="rbac-slug-pill">{{ $role->slug }}</span>
                     @if($role->slug === 'super-admin')
                        <span class="badge badge-warning" style="border-radius: 999px; font-size: 11px;">
                           <i class="fa-solid fa-lock mr-1"></i> System Root
                        </span>
                     @else
                        <span class="badge badge-light border" style="border-radius: 999px; font-size: 11px;">
                           Institutional Role
                        </span>
                     @endif
                  </div>
                  <div class="text-muted mt-1" style="font-size: 13px;">
                     <span class="font-weight-bold text-primary" data-role-pane-count="{{ $role->id }}">{{ $assignedCount }}</span>
                     of {{ $totalPermissions }} permissions enabled
                     (<span data-role-pane-pct="{{ $role->id }}">{{ $pct }}%</span>)
                     &bull; {{ $memberCount }} assigned {{ $memberCount === 1 ? 'member' : 'members' }}
                  </div>
               </div>

               <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
                  <span class="rbac-unsaved-badge d-none" data-unsaved-badge="{{ $role->id }}">
                     <i class="fa-solid fa-circle-exclamation mr-1"></i> Unsaved changes
                  </span>

                  <button type="button"
                          class="btn btn-outline-secondary btn-sm rbac-rename-trigger"
                          data-toggle="modal"
                          data-target="#renameRoleModal"
                          data-role-action="{{ route('admin.roles.update', $role) }}"
                          data-role-name="{{ $role->name }}"
                          title="Rename Role">
                     <i class="fa-solid fa-pen-to-square mr-1"></i> Rename
                  </button>

                  <button type="submit" class="btn rbac-save-btn">
                     <i class="fa-solid fa-floppy-disk mr-1"></i> Save Permissions
                  </button>
               </div>
            </div>

            {{-- Toolbar: Search, Category Pills, Quick Presets & View Switcher --}}
            <div class="rbac-toolbar">
               <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
                  <div class="rbac-search-box" style="width: 210px;">
                     <i class="fa-solid fa-magnifying-glass"></i>
                     <input type="text" class="form-control rbac-module-search" placeholder="Filter modules...">
                  </div>

                  <div class="rbac-cat-tabs">
                     @foreach($categories as $cat)
                        <button type="button"
                                class="rbac-cat-pill {{ $cat === 'All' ? 'active' : '' }}"
                                data-cat-filter="{{ $cat }}">
                           {{ $cat }}
                        </button>
                     @endforeach
                  </div>
               </div>

               <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
                  <button type="button" class="rbac-preset-btn" data-preset="all">
                     <i class="fa-solid fa-check-double mr-1 text-success"></i> Grant All
                  </button>
                  <button type="button" class="rbac-preset-btn" data-preset="crud">
                     <i class="fa-solid fa-pen-ruler mr-1 text-primary"></i> CRUD
                  </button>
                  <button type="button" class="rbac-preset-btn" data-preset="readonly">
                     <i class="fa-regular fa-eye mr-1 text-info"></i> View Only
                  </button>
                  <button type="button" class="rbac-preset-btn" data-preset="clear">
                     <i class="fa-solid fa-eraser mr-1 text-muted"></i> Clear
                  </button>

                  <div class="rbac-view-toggle" role="group" aria-label="View Mode">
                     <button type="button" class="rbac-view-btn active" data-view-mode="matrix">
                        <i class="fa-solid fa-table-cells mr-1"></i> Matrix
                     </button>
                     <button type="button" class="rbac-view-btn" data-view-mode="cards">
                        <i class="fa-solid fa-grip mr-1"></i> Cards
                     </button>
                  </div>
               </div>
            </div>

            {{-- Matrix Column Header --}}
            <div class="rbac-matrix-grid-head">
               <div>Module &amp; Capability Scope</div>
               @foreach($actionColumns as $actKey => $actLabel)
                  <div>
                     <button type="button" class="rbac-col-select-btn" data-col-toggle="{{ $actKey }}" title="Toggle {{ $actLabel }} across visible modules">
                        {{ $actLabel }} <i class="fa-solid fa-arrows-up-down ml-1" style="font-size: 9px; opacity: 0.65;"></i>
                     </button>
                  </div>
               @endforeach
               <div>Full Access</div>
            </div>

            {{-- Single DOM Permission Controls (Supports Matrix & Card Grid cleanly) --}}
            <div class="rbac-modules-container view-matrix">
               @foreach($permissions as $module => $perms)
                  @php
                     $meta = $moduleCatalog[$module] ?? [
                        'label' => ucwords(str_replace('_', ' ', $module)),
                        'cat'   => 'Module',
                        'icon'  => 'fa-cube',
                        'desc'  => 'Manage ' . $module . ' records and controls',
                     ];
                     $permsByAction = $perms->keyBy('action');
                  @endphp
                  <div class="rbac-module-row"
                       data-module-key="{{ $module }}"
                       data-module-cat="{{ $meta['cat'] }}"
                       data-module-search="{{ strtolower($module . ' ' . $meta['label'] . ' ' . $meta['cat']) }}">
                     <div class="rbac-mod-meta d-flex align-items-center" style="gap: 12px;">
                        <span class="rbac-mod-icon"><i class="fa-solid {{ $meta['icon'] }}"></i></span>
                        <div>
                           <div class="rbac-mod-title">
                              {{ $meta['label'] }}
                              <span class="rbac-cat-chip">{{ $meta['cat'] }}</span>
                           </div>
                           <div class="rbac-mod-desc">{{ $meta['desc'] }}</div>
                        </div>
                     </div>

                     @foreach($actionColumns as $actKey => $actLabel)
                        @php $perm = $permsByAction->get($actKey); @endphp
                        <div class="rbac-perm-cell">
                           <span class="rbac-perm-label-mobile">{{ $actLabel }}</span>
                           @if($perm)
                              @php $isChecked = in_array($perm->id, $assignedIds, true); @endphp
                              <label class="rbac-switch" title="{{ $meta['label'] }} — {{ $actLabel }}">
                                 <input type="checkbox"
                                        class="rbac-perm-checkbox"
                                        name="permissions[]"
                                        value="{{ $perm->id }}"
                                        data-action="{{ $actKey }}"
                                        {{ $isChecked ? 'checked' : '' }}>
                                 <span class="rbac-switch-slider"></span>
                              </label>
                           @else
                              <span class="text-muted">—</span>
                           @endif
                        </div>
                     @endforeach

                     <div class="rbac-perm-cell rbac-master-cell">
                        <span class="rbac-perm-label-mobile font-weight-bold text-success">Enable Full Module</span>
                        <label class="rbac-switch is-master" title="Toggle all permissions for {{ $meta['label'] }}">
                           <input type="checkbox" class="rbac-row-master">
                           <span class="rbac-switch-slider"></span>
                        </label>
                     </div>
                  </div>
               @endforeach
            </div>
         </form>

         @if($role->slug !== 'super-admin')
            <div class="px-4 py-3 bg-light border-top d-flex flex-wrap justify-content-between align-items-center" style="gap: 10px;">
               <span class="text-muted" style="font-size: 12.5px;">
                  <i class="fa-solid fa-circle-info mr-1"></i> Custom roles can be deleted when 0 users/faculty are assigned.
               </span>
               <form action="{{ route('admin.roles.destroy', $role) }}" method="POST" onsubmit="return confirm('Delete role {{ addslashes($role->name) }}?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-outline-danger btn-sm" @if($memberCount > 0) disabled title="Unassign members before deleting" @endif>
                     <i class="fa-solid fa-trash-can mr-1"></i> Delete Role
                  </button>
               </form>
            </div>
         @endif
      </div>
   @endforeach
</div>

{{-- Create Role Modal --}}
<div class="modal fade" id="addRoleModal" tabindex="-1" aria-hidden="true">
   <div class="modal-dialog modal-dialog-centered">
      <form class="modal-content border-0 shadow" style="border-radius: 14px;" action="{{ route('admin.roles.store') }}" method="POST">
         @csrf
         <div class="modal-header text-white" style="background: #0d244c; border-radius: 14px 14px 0 0;">
            <h5 class="modal-title font-weight-bold"><i class="fa-solid fa-user-plus mr-2 text-warning"></i>Create New Institutional Role</h5>
            <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
         </div>
         <div class="modal-body p-4">
            <div class="form-group">
               <label class="font-weight-bold">Role Name *</label>
               <input type="text" name="name" id="newRoleNameInput" class="form-control" required placeholder="e.g., Exam Controller">
               <small class="text-muted mt-1 d-block">Slug preview: <code id="newRoleSlugPreview">custom-role</code></small>
            </div>
            <div class="form-group mb-0">
               <label class="font-weight-bold">Clone Permissions From (Optional)</label>
               <select name="clone_from_role_id" class="form-control">
                  <option value="">Start with blank permissions (0 rules)</option>
                  @foreach($roles as $existingRole)
                     <option value="{{ $existingRole->id }}">{{ $existingRole->name }} ({{ $existingRole->permissions->count() }} rules)</option>
                  @endforeach
               </select>
            </div>
         </div>
         <div class="modal-footer bg-light" style="border-radius: 0 0 14px 14px;">
            <button type="button" class="btn btn-light border" data-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary font-weight-bold"><i class="fa-solid fa-check mr-1"></i> Create Role</button>
         </div>
      </form>
   </div>
</div>

{{-- Rename Role Modal --}}
<div class="modal fade" id="renameRoleModal" tabindex="-1" aria-hidden="true">
   <div class="modal-dialog modal-dialog-centered">
      <form id="renameRoleForm" class="modal-content border-0 shadow" style="border-radius: 14px;" action="" method="POST">
         @csrf
         @method('PUT')
         <div class="modal-header text-white" style="background: #163974; border-radius: 14px 14px 0 0;">
            <h5 class="modal-title font-weight-bold"><i class="fa-solid fa-pen-to-square mr-2 text-warning"></i>Rename Role</h5>
            <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
         </div>
         <div class="modal-body p-4">
            <div class="form-group mb-0">
               <label class="font-weight-bold">Role Display Name *</label>
               <input type="text" name="name" id="renameRoleNameInput" class="form-control" required>
            </div>
         </div>
         <div class="modal-footer bg-light" style="border-radius: 0 0 14px 14px;">
            <button type="button" class="btn btn-light border" data-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary font-weight-bold">Update Role</button>
         </div>
      </form>
   </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
   const totalPermissions = {{ $totalPermissions }};

   // 1. Role Switcher Tabs + URL persistence
   const roleTabs = document.querySelectorAll('[data-role-switch]');
   const rolePanes = document.querySelectorAll('[data-role-pane]');

   roleTabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
         const roleId = tab.getAttribute('data-role-switch');
         const slug = tab.getAttribute('data-role-slug');

         roleTabs.forEach(t => t.classList.remove('active'));
         tab.classList.add('active');

         rolePanes.forEach(function (pane) {
            pane.classList.toggle('d-none', pane.getAttribute('data-role-pane') !== roleId);
         });

         if (window.history && window.history.replaceState && slug) {
            const url = new URL(window.location.href);
            url.searchParams.set('role', slug);
            window.history.replaceState({}, '', url.toString());
         }
      });
   });

   // 2. Per-pane controls: live counters, row masters, search, category filter, presets, view toggle
   function syncPaneMetrics(form, markDirty) {
      const roleId = form.getAttribute('data-role-id');
      const allBoxes = Array.from(form.querySelectorAll('.rbac-perm-checkbox'));
      const checkedCount = allBoxes.filter(cb => cb.checked).length;
      const pct = totalPermissions > 0 ? Math.round((checkedCount / totalPermissions) * 100) : 0;

      form.querySelectorAll('.rbac-module-row').forEach(function (row) {
         const rowBoxes = Array.from(row.querySelectorAll('.rbac-perm-checkbox'));
         const master = row.querySelector('.rbac-row-master');
         if (master && rowBoxes.length > 0) {
            const rowChecked = rowBoxes.filter(cb => cb.checked).length;
            master.checked = rowChecked === rowBoxes.length;
            master.indeterminate = rowChecked > 0 && rowChecked < rowBoxes.length;
         }
      });

      const paneCount = document.querySelector('[data-role-pane-count="' + roleId + '"]');
      const panePct = document.querySelector('[data-role-pane-pct="' + roleId + '"]');
      const dirCount = document.querySelector('[data-role-dir-count="' + roleId + '"]');
      const dirtyBadge = document.querySelector('[data-unsaved-badge="' + roleId + '"]');

      if (paneCount) paneCount.textContent = checkedCount;
      if (panePct) panePct.textContent = pct + '%';
      if (dirCount) dirCount.textContent = checkedCount + '/' + totalPermissions;
      if (markDirty && dirtyBadge) dirtyBadge.classList.remove('d-none');
   }

   document.querySelectorAll('.rbac-perm-form').forEach(function (form) {
      syncPaneMetrics(form, false);
      let activeCat = 'All';

      function applyModuleFilters() {
         const q = (form.querySelector('.rbac-module-search')?.value || '').trim().toLowerCase();
         form.querySelectorAll('.rbac-module-row').forEach(function (row) {
            const hay = row.getAttribute('data-module-search') || '';
            const cat = row.getAttribute('data-module-cat') || '';
            const matchSearch = hay.includes(q);
            const matchCat = activeCat === 'All' || cat === activeCat;
            row.style.display = (matchSearch && matchCat) ? '' : 'none';
         });
      }

      form.addEventListener('change', function (e) {
         if (e.target.classList.contains('rbac-perm-checkbox')) {
            syncPaneMetrics(form, true);
         } else if (e.target.classList.contains('rbac-row-master')) {
            const row = e.target.closest('.rbac-module-row');
            const checked = e.target.checked;
            row.querySelectorAll('.rbac-perm-checkbox').forEach(cb => cb.checked = checked);
            syncPaneMetrics(form, true);
         }
      });

      const modSearch = form.querySelector('.rbac-module-search');
      if (modSearch) {
         modSearch.addEventListener('input', applyModuleFilters);
      }

      form.querySelectorAll('[data-cat-filter]').forEach(function (pill) {
         pill.addEventListener('click', function () {
            form.querySelectorAll('[data-cat-filter]').forEach(p => p.classList.remove('active'));
            pill.classList.add('active');
            activeCat = pill.getAttribute('data-cat-filter');
            applyModuleFilters();
         });
      });

      form.querySelectorAll('[data-preset]').forEach(function (btn) {
         btn.addEventListener('click', function () {
            const preset = btn.getAttribute('data-preset');
            form.querySelectorAll('.rbac-module-row').forEach(function (row) {
               if (row.style.display === 'none') return;
               row.querySelectorAll('.rbac-perm-checkbox').forEach(function (cb) {
                  const act = cb.getAttribute('data-action');
                  if (preset === 'all') cb.checked = true;
                  else if (preset === 'clear') cb.checked = false;
                  else if (preset === 'readonly') cb.checked = (act === 'view_all' || act === 'view_own');
                  else if (preset === 'crud') cb.checked = (act !== 'delete');
               });
            });
            syncPaneMetrics(form, true);
         });
      });

      form.querySelectorAll('[data-col-toggle]').forEach(function (btn) {
         btn.addEventListener('click', function () {
            const action = btn.getAttribute('data-col-toggle');
            const visibleBoxes = Array.from(form.querySelectorAll('.rbac-module-row'))
               .filter(r => r.style.display !== 'none')
               .map(r => r.querySelector('.rbac-perm-checkbox[data-action="' + action + '"]'))
               .filter(Boolean);

            const shouldCheck = visibleBoxes.some(cb => !cb.checked);
            visibleBoxes.forEach(cb => cb.checked = shouldCheck);
            syncPaneMetrics(form, true);
         });
      });

      const container = form.querySelector('.rbac-modules-container');
      const gridHead = form.querySelector('.rbac-matrix-grid-head');
      form.querySelectorAll('[data-view-mode]').forEach(function (btn) {
         btn.addEventListener('click', function () {
            const mode = btn.getAttribute('data-view-mode');
            form.querySelectorAll('[data-view-mode]').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            if (container) {
               container.classList.toggle('view-matrix', mode === 'matrix');
               container.classList.toggle('view-cards', mode === 'cards');
            }
            if (gridHead) {
               gridHead.classList.toggle('d-none', mode !== 'matrix');
            }
         });
      });
   });

   // 3. Create Role Slug Preview
   const newRoleInput = document.getElementById('newRoleNameInput');
   const slugPreview = document.getElementById('newRoleSlugPreview');
   if (newRoleInput && slugPreview) {
      newRoleInput.addEventListener('input', function () {
         const s = newRoleInput.value.toLowerCase().trim()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');
         slugPreview.textContent = s || 'custom-role';
      });
   }

   // 4. Rename Role Modal population
   const renameForm = document.getElementById('renameRoleForm');
   const renameInput = document.getElementById('renameRoleNameInput');
   document.querySelectorAll('.rbac-rename-trigger').forEach(function (btn) {
      btn.addEventListener('click', function () {
         if (renameForm) renameForm.setAttribute('action', btn.getAttribute('data-role-action'));
         if (renameInput) renameInput.value = btn.getAttribute('data-role-name') || '';
      });
   });
});
</script>
@endsection
