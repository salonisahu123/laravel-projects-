<?php $__env->startSection('title'); ?>
    All Employees
<?php $__env->stopSection(); ?>

<?php $__env->startSection('css'); ?>

<link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">

<link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">

<link href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css" rel="stylesheet">

<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<div class="page-header mb-4">
    <div class="breadcrumb-section mb-2 text-muted fs-13 d-flex align-items-center gap-2">
        <span>Employees</span>
        <i class="ri-arrow-right-s-line"></i>
        <span>Employee Management</span>
        <i class="ri-arrow-right-s-line"></i>
        <span class="text-primary fw-medium">All Employees</span>
    </div>

    <!-- Alert for pending confirmations -->
    <div class="alert alert-info alert-dismissible fade show border-0 shadow-sm rounded-3 mt-3 d-flex align-items-center" role="alert" style="background-color: #E1EFFE; color: #1E429F;">
        <i class="ri-information-fill me-2 fs-5"></i>
        <div>
            <strong>Employee confirmation updates available.</strong> <a href="#" class="alert-link text-decoration-none ms-1">Read More</a>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>

    <div class="d-flex justify-content-between align-items-center mt-3">
        <div class="header-left">
            <h4 class="fw-bold text-dark mb-1">All Employees</h4>
            <p class="text-muted fs-13 mb-0">List of employees. Filter by location, cost center or department.</p>
        </div>
        <div class="header-buttons">
            <!-- Space for future buttons like Add Employee -->
        </div>
    </div>
</div>

<div class="card shadow-sm border-0" style="border-radius: 12px;">
    <div class="card-body p-4">

        <!-- Filters Form -->
        <form action="<?php echo e(route('business.employee')); ?>" method="GET" id="employeeFilterForm">
            <div class="row mb-4">
                <div class="col-md-2">
                    <label class="form-label fs-12 fw-medium text-muted mb-1">Business Unit</label>
                    <select class="form-select form-select-sm border-light bg-light" name="business_unit_id" onchange="this.form.submit()">
                        <option value="">All Units</option>
                        <?php $__currentLoopData = $businessUnits; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $unit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($unit->id); ?>" <?php echo e(request('business_unit_id') == $unit->id ? 'selected' : ''); ?>><?php echo e($unit->unit_name ?? $unit->name ?? $unit->report_title ?? 'Unit ' . $unit->id); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fs-12 fw-medium text-muted mb-1">Location</label>
                    <select class="form-select form-select-sm border-light bg-light" name="location_id" onchange="this.form.submit()">
                        <option value="">All Locations</option>
                        <?php $__currentLoopData = $locations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $loc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($loc->id); ?>" <?php echo e(request('location_id') == $loc->id ? 'selected' : ''); ?>><?php echo e($loc->name ?? 'Location ' . $loc->id); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fs-12 fw-medium text-muted mb-1">Cost Center</label>
                    <select class="form-select form-select-sm border-light bg-light" name="cost_center_id" onchange="this.form.submit()">
                        <option value="">All Cost Centers</option>
                        <?php $__currentLoopData = $costCenters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($cc->id); ?>" <?php echo e(request('cost_center_id') == $cc->id ? 'selected' : ''); ?>><?php echo e($cc->name ?? 'CC ' . $cc->id); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fs-12 fw-medium text-muted mb-1">Department</label>
                    <select class="form-select form-select-sm border-light bg-light" name="department_id" onchange="this.form.submit()">
                        <option value="">All Departments</option>
                        <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($dept->id); ?>" <?php echo e(request('department_id') == $dept->id ? 'selected' : ''); ?>><?php echo e($dept->name ?? 'Dept ' . $dept->id); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fs-12 fw-medium text-muted mb-1">Designation</label>
                    <select class="form-select form-select-sm border-light bg-light" name="designation_id" onchange="this.form.submit()">
                        <option value="">All Designations</option>
                        <?php $__currentLoopData = $designations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $desig): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($desig->id); ?>" <?php echo e(request('designation_id') == $desig->id ? 'selected' : ''); ?>><?php echo e($desig->name ?? 'Desig ' . $desig->id); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
            </div>

            <!-- Search and Status Toggle -->
            <div class="d-flex justify-content-between align-items-end mb-4 border-bottom pb-4">
                <div style="width: 300px;">
                    <label class="form-label fs-12 fw-medium text-muted mb-1">Search Employee</label>
                    <div class="input-group input-group-sm">
                        <input type="hidden" name="filter_applied" value="1">
                        <input type="text" class="form-control border-light bg-light" name="search" placeholder="Name or Employee Code..." value="<?php echo e(request('search')); ?>">
                        <button type="submit" class="btn btn-primary" style="background-color: #1A56DB; border-color: #1A56DB;"><i class="ri-search-line"></i></button>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <?php
                        $showActive = request()->has('filter_applied') ? request()->has('show_active') : true;
                        $showInactive = request()->has('filter_applied') ? request()->has('show_inactive') : false;
                    ?>
                    <div class="form-check form-switch d-flex align-items-center gap-2 mb-0">
                        <input class="form-check-input ms-0 mt-0" style="width: 40px; height: 20px;" type="checkbox" role="switch" name="show_active" id="showActive" value="1" <?php echo e($showActive ? 'checked' : ''); ?> onchange="this.form.submit()">
                        <label class="form-check-label fs-13 <?php echo e($showActive ? 'fw-bold text-success' : 'text-muted'); ?>" for="showActive">Active</label>
                    </div>
                    <div class="form-check form-switch d-flex align-items-center gap-2 mb-0">
                        <input class="form-check-input ms-0 mt-0" style="width: 40px; height: 20px;" type="checkbox" role="switch" name="show_inactive" id="showInactive" value="1" <?php echo e($showInactive ? 'checked' : ''); ?> onchange="this.form.submit()">
                        <label class="form-check-label fs-13 <?php echo e($showInactive ? 'fw-bold text-danger' : 'text-muted'); ?>" for="showInactive">Inactive</label>
                    </div>
                </div>
            </div>
        </form>

        <!-- Employee Table -->
        <div class="table-responsive">
            <table id="employeeTable" class="table table-hover align-middle border">
                <thead class="table-light">
                    <tr>
                        <th class="text-muted fs-12 fw-semibold border-bottom-0">#</th>
                        <th class="text-muted fs-12 fw-semibold border-bottom-0">EMPLOYEE NAME</th>
                        <th class="text-muted fs-12 fw-semibold border-bottom-0">CODE</th>
                        <th class="text-muted fs-12 fw-semibold border-bottom-0">DESIGNATION</th>
                        <th class="text-muted fs-12 fw-semibold border-bottom-0">DEPARTMENT</th>
                        <th class="text-muted fs-12 fw-semibold border-bottom-0">LOCATION</th>
                        <th class="text-muted fs-12 fw-semibold border-bottom-0">JOINING DATE</th>
                        <th class="text-muted fs-12 fw-semibold border-bottom-0">STATUS</th>
                        <th class="text-muted fs-12 fw-semibold border-bottom-0 text-end">ACTIONS</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    <?php $__empty_1 = true; $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $wp = $employee->workProfiles->first();
                        $designationName = $wp && $wp->designation ? $wp->designation->name : $employee->designation;
                        $departmentName = $wp && $wp->department ? $wp->department->name : $employee->department;
                        $locationName = $wp && $wp->location ? $wp->location->name : 'N/A';
                    ?>
                    <tr>
                        <td><?php echo e($index + 1); ?></td>
                        <td>
                            <a href="<?php echo e(route('employee.profile.summary', ['id' => $employee->id])); ?>" class="text-body fw-bold">
                                <?php echo e($employee->first_name); ?> <?php echo e($employee->last_name); ?>

                            </a>
                        </td>
                        <td><?php echo e($employee->employee_code); ?></td>
                        <td><?php echo e($designationName); ?></td>
                        <td><?php echo e($departmentName); ?></td>
                        <td><?php echo e($locationName); ?></td>
                        <td><?php echo e($employee->joining_date ? $employee->joining_date->format('d-M-Y') : 'N/A'); ?></td>
                        <td>
                            <?php if($employee->status === 'inactive'): ?>
                                <span class="badge bg-danger bg-opacity-10 text-danger px-2 py-1 border border-danger border-opacity-25 rounded-pill mb-1">Inactive</span>
                                <?php if($employee->exit_date): ?>
                                    <div class="fs-11 text-muted">Exited: <?php echo e(\Carbon\Carbon::parse($employee->exit_date)->format('d-M-Y')); ?></div>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="badge bg-success bg-opacity-10 text-success px-2 py-1 border border-success border-opacity-25 rounded-pill mb-1">Active</span>
                                <!-- Mock confirmation pending check -->
                                <?php if(rand(0, 3) == 1): ?>
                                    <br><a href="#" class="badge bg-info bg-opacity-10 text-info px-2 py-1 border border-info border-opacity-25 rounded-pill mt-1 text-decoration-none">Confirm</a>
                                <?php endif; ?>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <div class="d-flex justify-content-end align-items-center gap-2">
                                <a href="<?php echo e(route('employee.profile.basic', ['id' => $employee->id])); ?>" class="btn btn-light btn-sm d-inline-flex align-items-center justify-content-center text-primary" style="width: 32px; height: 32px; border-radius: 6px; background-color: #E1EFFE; border-color: transparent;" title="Edit Profile">
                                    <i class="ri-pencil-fill fs-15"></i>
                                </a>
                                <div class="dropdown">
                                    <button class="btn btn-light btn-sm dropdown-toggle text-muted" style="border-radius: 6px;" data-bs-toggle="dropdown">
                                        Options
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0" style="border-radius: 8px;">
                                        <li>
                                            <a href="<?php echo e(route('employee.statement', ['id' => $employee->id])); ?>" class="dropdown-item py-2">
                                                <i class="ri-file-download-line me-2 text-muted"></i> Download Statement
                                            </a>
                                        </li>
                                        <li>
                                            <form action="<?php echo e(route('employee.toggle-status', ['id' => $employee->id])); ?>" method="POST">
                                                <?php echo csrf_field(); ?>
                                                <button type="submit" class="dropdown-item py-2 text-<?php echo e($employee->status === 'inactive' ? 'success' : 'danger'); ?>">
                                                    <i class="ri-shut-down-line me-2"></i> <?php echo e($employee->status === 'inactive' ? 'Activate' : 'Deactivate'); ?>

                                                </button>
                                            </form>
                                        </li>
                                        <li>
                                            <form action="<?php echo e(route('employee.destroy', ['id' => $employee->id])); ?>" method="POST" onsubmit="return confirm('Are you sure you want to permanently delete this employee? This action is irreversible.');">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="dropdown-item py-2 text-danger">
                                                    <i class="ri-delete-bin-line me-2"></i> Delete
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            <i class="ri-user-search-line fs-1 text-light mb-2 d-block"></i>
                            No employees found.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>

<script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>

<script>

$(document).ready(function () {

    $('#employeeTable').DataTable({

        responsive: true,

        pageLength: 10,

        ordering: true,

        searching: true

    });

});

</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\runtime\resources\views/admin/employee/index.blade.php ENDPATH**/ ?>