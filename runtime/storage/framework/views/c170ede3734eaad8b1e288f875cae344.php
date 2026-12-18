<?php $__env->startSection('title'); ?> Alerts <?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<!-- Toast / Alerts -->
<?php if(session('success')): ?>
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm d-flex align-items-center mb-3" role="alert" style="border-left: 4px solid #10b981 !important;">
        <i class="ri-checkbox-circle-line fs-18 me-2 text-success"></i>
        <div class="flex-grow-1 fs-13"><?php echo e(session('success')); ?></div>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>
<?php if(session('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm d-flex align-items-center mb-3" role="alert" style="border-left: 4px solid #ef4444 !important;">
        <i class="ri-error-warning-line fs-18 me-2 text-danger"></i>
        <div class="flex-grow-1 fs-13"><?php echo e(session('error')); ?></div>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<style>
    .alerts-page {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
    }
    .btn-top-add {
        background-color: #c93b2b;
        color: #ffffff;
        border: none;
        height: 34px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 500;
        padding: 0 16px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background-color 0.2s;
    }
    .btn-top-add:hover {
        background-color: #b91c1c;
        color: #ffffff;
    }
    .btn-top-help {
        background-color: #00b074;
        color: #ffffff;
        border: none;
        height: 34px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 500;
        padding: 0 14px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background-color 0.2s;
    }
    .btn-top-help:hover {
        background-color: #009663;
        color: #ffffff;
    }
    .table-alerts thead th {
        font-size: 11px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        padding: 12px 18px;
        background-color: #ffffff;
        border-bottom: 1px solid #e2e8f0;
    }
    .table-alerts tbody td {
        padding: 16px 18px;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
    }
    .form-control-custom {
        font-size: 13px;
        border: 1px solid #d1d5db;
        border-radius: 5px;
        padding: 7px 12px;
        color: #1e293b;
    }
    .form-control-custom:focus {
        border-color: #00b074;
        box-shadow: 0 0 0 2px rgba(0, 176, 116, 0.15);
        outline: none;
    }
    .btn-round-delete {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background-color: #d9534f;
        color: #ffffff;
        border: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
        font-size: 13px;
    }
    .btn-round-delete:hover {
        background-color: #c9302c;
        color: #ffffff;
        box-shadow: 0 2px 5px rgba(217, 83, 79, 0.4);
    }
</style>

<div class="alerts-page">

    <!-- Top Header matching Runtime HRMS Screenshot -->
    <div class="d-flex align-items-start justify-content-between mb-3">
        <div>
            <ol class="breadcrumb m-0 mb-1 fs-12">
                <li class="breadcrumb-item text-muted">HR Management</li>
                <li class="breadcrumb-item active text-muted">Alerts</li>
            </ol>
            <h4 class="fw-bold mb-1" style="color: #0f172a; font-size: 20px;">Alerts</h4>
            <p class="text-muted mb-0 fs-13">Send automatic alerts to employees based on defined conditions.</p>
        </div>
        
        <div class="d-flex gap-2">
            <button type="button" class="btn-top-add shadow-none" data-bs-toggle="modal" data-bs-target="#addAlertModal">
                Add New
            </button>
            <button type="button" class="btn-top-help shadow-none" data-bs-toggle="modal" data-bs-target="#helpModal">
                Read Help
            </button>
        </div>
    </div>

    <!-- Main Card Body matching screenshot -->
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-alerts align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 25%;">ALERT NAME</th>
                            <th style="width: 50%;">ALERT DESCRIPTION</th>
                            <th style="width: 12%; text-align: center;">STATUS</th>
                            <th style="width: 13%; text-align: right;">ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $alerts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $alert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <!-- Alert Name -->
                                <td>
                                    <strong class="text-dark fs-13"><?php echo e($alert->name); ?></strong>
                                </td>

                                <!-- Alert Description -->
                                <td>
                                    <div class="fs-12 text-secondary" style="line-height: 1.5;">
                                        <?php echo e($alert->formatted_description); ?>

                                    </div>
                                </td>

                                <!-- Status Toggle -->
                                <td class="text-center">
                                    <div class="form-check form-switch d-inline-block m-0">
                                        <input class="form-check-input shadow-none cursor-pointer alert-toggle-btn" 
                                               type="checkbox" 
                                               data-id="<?php echo e($alert->id); ?>"
                                               <?php echo e($alert->is_active ? 'checked' : ''); ?>

                                               style="background-color: <?php echo e($alert->is_active ? '#dc2626' : '#cbd5e1'); ?>; border-color: <?php echo e($alert->is_active ? '#dc2626' : '#cbd5e1'); ?>;">
                                    </div>
                                </td>

                                <!-- Actions -->
                                <td style="text-align: right;">
                                    <div class="d-flex align-items-center justify-content-end gap-1">
                                        <!-- Edit button -->
                                        <button type="button" class="btn btn-sm btn-light border text-primary p-1 shadow-none" 
                                                onclick="openEditAlertModal(<?php echo e($alert->id); ?>, '<?php echo e(addslashes($alert->name)); ?>', '<?php echo e(addslashes($alert->attendance_condition)); ?>', <?php echo e($alert->days_count); ?>, <?php echo e($alert->letter_template_id ?: 'null'); ?>, '<?php echo e($alert->frequency); ?>', <?php echo e($alert->is_active ? 1 : 0); ?>)"
                                                title="Edit Alert"
                                                style="width: 28px; height: 28px; border-radius: 4px;">
                                            <i class="ri-edit-line fs-14"></i>
                                        </button>

                                        <!-- Delete button -->
                                        <form action="<?php echo e(route('hr.alerts.destroy', $alert->id)); ?>" method="POST" onsubmit="return confirm('Are you sure you want to delete this alert rule?');" class="d-inline-block">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn-round-delete shadow-none" title="Delete Alert">
                                                <i class="ri-delete-bin-line"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <!-- Empty row matching exact screenshot wording -->
                            <tr>
                                <td colspan="4" class="py-4 text-muted fs-13 px-3">
                                    Click 'Add New' to add a new alert
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<!-- ================= MODAL 1: ADD ALERT (Matching Screenshot Exact Layout) ================= -->
<div class="modal fade" id="addAlertModal" tabindex="-1" aria-labelledby="addAlertModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 540px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 8px;">
            
            <!-- Modal Header -->
            <div class="modal-header border-0 px-4 pt-3 pb-2 d-flex justify-content-between align-items-center">
                <h5 class="modal-title fs-15 fw-bold text-dark" id="addAlertModalLabel">Add Alert</h5>
                <button type="button" class="btn-close shadow-none fs-12" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="<?php echo e(route('hr.alerts.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-body px-4 py-2">
                    
                    <!-- Alert Name -->
                    <div class="row align-items-center mb-3">
                        <div class="col-sm-4">
                            <label class="form-label fs-13 text-dark mb-0">Alert Name</label>
                        </div>
                        <div class="col-sm-8">
                            <input type="text" name="name" class="form-control form-control-custom shadow-none w-100" required autocomplete="off">
                        </div>
                    </div>

                    <!-- Alert Settings Section Header -->
                    <div class="fw-bold text-dark fs-13 mb-3">Alert Settings</div>

                    <!-- if attendance -->
                    <div class="row align-items-center mb-3">
                        <div class="col-sm-4">
                            <label class="form-label fs-13 text-secondary mb-0">if attendance</label>
                        </div>
                        <div class="col-sm-8">
                            <select name="attendance_condition" class="form-select form-control-custom shadow-none" required>
                                <option value="">- Select -</option>
                                <option value="is Absent">is Absent</option>
                                <option value="is Late">is Late</option>
                                <option value="has Missing Punch">has Missing Punch</option>
                                <option value="is Half Day">is Half Day</option>
                                <option value="has Continuous Absents">has Continuous Absents</option>
                            </select>
                        </div>
                    </div>

                    <!-- is more than -->
                    <div class="row align-items-center mb-3">
                        <div class="col-sm-4">
                            <label class="form-label fs-13 text-secondary mb-0">is more than</label>
                        </div>
                        <div class="col-sm-8 d-flex align-items-center gap-2">
                            <select name="days_count" class="form-select form-control-custom shadow-none" style="width: 85px;">
                                <?php for($d = 1; $d <= 30; $d++): ?>
                                    <option value="<?php echo e($d); ?>" <?php echo e($d == 1 ? 'selected' : ''); ?>><?php echo e($d); ?></option>
                                <?php endfor; ?>
                            </select>
                            <span class="fs-13 text-dark">day(s)</span>
                        </div>
                    </div>

                    <!-- send letter -->
                    <div class="row align-items-center mb-3">
                        <div class="col-sm-4">
                            <label class="form-label fs-13 text-secondary mb-0">send letter</label>
                        </div>
                        <div class="col-sm-8">
                            <select name="letter_template_id" class="form-select form-control-custom shadow-none" required>
                                <option value="">- Select -</option>
                                <?php $__currentLoopData = $templates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tpl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($tpl->id); ?>"><?php echo e($tpl->title); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>

                    <!-- check every -->
                    <div class="row align-items-start mb-3">
                        <div class="col-sm-4 pt-1">
                            <label class="form-label fs-13 text-secondary mb-0">check every</label>
                        </div>
                        <div class="col-sm-8">
                            <select name="frequency" class="form-select form-control-custom shadow-none" style="width: 120px;">
                                <option value="day" selected>day</option>
                                <option value="week">week</option>
                                <option value="month">month</option>
                            </select>
                            <div class="text-muted fs-11 mt-1" style="line-height: 1.4;">
                                Weekly checks are done every Friday. Monthly checks are done on the last date of the month.
                            </div>
                            
                            <!-- Active Toggle Switch matching screenshot -->
                            <div class="form-check form-switch mt-3 d-flex align-items-center gap-2">
                                <input class="form-check-input shadow-none m-0 cursor-pointer" type="checkbox" name="is_active" id="addAlertActive" value="1" checked style="background-color: #dc2626; border-color: #dc2626;">
                                <label class="form-check-label fs-13 text-dark cursor-pointer mb-0" for="addAlertActive">Active</label>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Modal Footer matching screenshot -->
                <div class="modal-footer border-0 px-4 pb-4 pt-1 d-flex justify-content-end align-items-center gap-3">
                    <button type="button" class="btn p-0 shadow-none border-0" data-bs-dismiss="modal" style="color: #dc2626; font-size: 13px; font-weight: 500; background: transparent;">Close</button>
                    <button type="submit" class="btn shadow-none d-inline-flex align-items-center gap-1" style="background-color: #c93b2b; color: #ffffff; border: none; border-radius: 5px; font-size: 13px; font-weight: 500; padding: 6px 20px;">
                        <i class="ri-save-line fs-14"></i> Save
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<!-- ================= MODAL 2: EDIT ALERT MODAL ================= -->
<div class="modal fade" id="editAlertModal" tabindex="-1" aria-labelledby="editAlertModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 540px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 8px;">
            
            <div class="modal-header border-0 px-4 pt-3 pb-2 d-flex justify-content-between align-items-center">
                <h5 class="modal-title fs-15 fw-bold text-dark" id="editAlertModalLabel">Edit Alert</h5>
                <button type="button" class="btn-close shadow-none fs-12" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="editAlertForm" method="POST" action="">
                <?php echo csrf_field(); ?>
                <div class="modal-body px-4 py-2">
                    
                    <div class="row align-items-center mb-3">
                        <div class="col-sm-4">
                            <label class="form-label fs-13 text-dark mb-0">Alert Name</label>
                        </div>
                        <div class="col-sm-8">
                            <input type="text" name="name" id="editAlertName" class="form-control form-control-custom shadow-none w-100" required>
                        </div>
                    </div>

                    <div class="fw-bold text-dark fs-13 mb-3">Alert Settings</div>

                    <div class="row align-items-center mb-3">
                        <div class="col-sm-4">
                            <label class="form-label fs-13 text-secondary mb-0">if attendance</label>
                        </div>
                        <div class="col-sm-8">
                            <select name="attendance_condition" id="editAttendanceCondition" class="form-select form-control-custom shadow-none" required>
                                <option value="">- Select -</option>
                                <option value="is Absent">is Absent</option>
                                <option value="is Late">is Late</option>
                                <option value="has Missing Punch">has Missing Punch</option>
                                <option value="is Half Day">is Half Day</option>
                                <option value="has Continuous Absents">has Continuous Absents</option>
                            </select>
                        </div>
                    </div>

                    <div class="row align-items-center mb-3">
                        <div class="col-sm-4">
                            <label class="form-label fs-13 text-secondary mb-0">is more than</label>
                        </div>
                        <div class="col-sm-8 d-flex align-items-center gap-2">
                            <select name="days_count" id="editDaysCount" class="form-select form-control-custom shadow-none" style="width: 85px;">
                                <?php for($d = 1; $d <= 30; $d++): ?>
                                    <option value="<?php echo e($d); ?>"><?php echo e($d); ?></option>
                                <?php endfor; ?>
                            </select>
                            <span class="fs-13 text-dark">day(s)</span>
                        </div>
                    </div>

                    <div class="row align-items-center mb-3">
                        <div class="col-sm-4">
                            <label class="form-label fs-13 text-secondary mb-0">send letter</label>
                        </div>
                        <div class="col-sm-8">
                            <select name="letter_template_id" id="editLetterTemplate" class="form-select form-control-custom shadow-none" required>
                                <option value="">- Select -</option>
                                <?php $__currentLoopData = $templates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tpl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($tpl->id); ?>"><?php echo e($tpl->title); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>

                    <div class="row align-items-start mb-3">
                        <div class="col-sm-4 pt-1">
                            <label class="form-label fs-13 text-secondary mb-0">check every</label>
                        </div>
                        <div class="col-sm-8">
                            <select name="frequency" id="editFrequency" class="form-select form-control-custom shadow-none" style="width: 120px;">
                                <option value="day">day</option>
                                <option value="week">week</option>
                                <option value="month">month</option>
                            </select>
                            <div class="text-muted fs-11 mt-1" style="line-height: 1.4;">
                                Weekly checks are done every Friday. Monthly checks are done on the last date of the month.
                            </div>
                            
                            <div class="form-check form-switch mt-3 d-flex align-items-center gap-2">
                                <input class="form-check-input shadow-none m-0 cursor-pointer" type="checkbox" name="is_active" id="editAlertActive" value="1" style="background-color: #dc2626; border-color: #dc2626;">
                                <label class="form-check-label fs-13 text-dark cursor-pointer mb-0" for="editAlertActive">Active</label>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="modal-footer border-0 px-4 pb-4 pt-1 d-flex justify-content-end align-items-center gap-3">
                    <button type="button" class="btn p-0 shadow-none border-0" data-bs-dismiss="modal" style="color: #dc2626; font-size: 13px; font-weight: 500; background: transparent;">Close</button>
                    <button type="submit" class="btn shadow-none d-inline-flex align-items-center gap-1" style="background-color: #c93b2b; color: #ffffff; border: none; border-radius: 5px; font-size: 13px; font-weight: 500; padding: 6px 20px;">
                        <i class="ri-check-line fs-14"></i> Update
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<!-- ================= MODAL 3: READ HELP ================= -->
<div class="modal fade" id="helpModal" tabindex="-1" aria-labelledby="helpModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light border-bottom">
                <h5 class="modal-title fs-15 fw-bold" id="helpModalLabel">
                    <i class="ri-book-open-line text-success me-1"></i> Automatic Alerts Help Guide
                </h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body fs-13 text-secondary p-4">
                <h6 class="fw-bold text-dark mb-2">What are Automatic Alerts?</h6>
                <p>Alerts allow you to define rule-based criteria for employee attendance breaches and automatically trigger warnings or notices.</p>

                <h6 class="fw-bold text-dark mt-3 mb-2">Supported Conditions:</h6>
                <ul class="ps-3 mb-3">
                    <li><strong>is Absent:</strong> Flags employees who remain absent for more than the specified number of days.</li>
                    <li><strong>is Late:</strong> Triggers when late arrivals exceed the threshold.</li>
                    <li><strong>has Missing Punch:</strong> Detects unregularized attendance punches.</li>
                    <li><strong>has Continuous Absents:</strong> Monitors unbroken consecutive absent streaks.</li>
                </ul>

                <h6 class="fw-bold text-dark mt-3 mb-2">Execution Frequency:</h6>
                <p class="mb-0">
                    Checks can be run daily, weekly (every Friday), or monthly (on the last day of the calendar month). When triggered, the designated letter template (e.g. Warning Letter) is issued automatically.
                </p>
            </div>
            <div class="modal-footer border-top bg-light">
                <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Open Edit Modal Helper
    window.openEditAlertModal = function(id, name, condition, daysCount, templateId, frequency, isActive) {
        const modal = new bootstrap.Modal(document.getElementById('editAlertModal'));
        const form = document.getElementById('editAlertForm');
        
        document.getElementById('editAlertName').value = name;
        document.getElementById('editAttendanceCondition').value = condition;
        document.getElementById('editDaysCount').value = daysCount;
        document.getElementById('editLetterTemplate').value = templateId || '';
        document.getElementById('editFrequency').value = frequency;
        
        const activeSwitch = document.getElementById('editAlertActive');
        activeSwitch.checked = (isActive === 1 || isActive === true);
        activeSwitch.style.backgroundColor = activeSwitch.checked ? '#dc2626' : '#cbd5e1';
        activeSwitch.style.borderColor = activeSwitch.checked ? '#dc2626' : '#cbd5e1';

        form.action = `/hr-management/alerts/${id}/update`;
        modal.show();
    };

    // 2. AJAX Status Toggle on Switch
    const toggles = document.querySelectorAll('.alert-toggle-btn');
    toggles.forEach(sw => {
        sw.addEventListener('change', function() {
            const id = this.getAttribute('data-id');
            const isChecked = this.checked;
            this.style.backgroundColor = isChecked ? '#dc2626' : '#cbd5e1';
            this.style.borderColor = isChecked ? '#dc2626' : '#cbd5e1';

            fetch(`/hr-management/alerts/${id}/toggle`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (!data.status) {
                    alert('Failed to update alert status');
                }
            })
            .catch(err => {
                console.error(err);
            });
        });
    });
});
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\runtime\resources\views/admin/hr/alerts/index.blade.php ENDPATH**/ ?>