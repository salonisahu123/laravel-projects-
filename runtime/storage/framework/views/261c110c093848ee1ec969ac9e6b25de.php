<?php $__env->startSection('title'); ?>
    Separation Dashboard
<?php $__env->stopSection(); ?>

<?php $__env->startSection('css'); ?>
<link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">
<link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<style>
    :root {
        --rt-burgundy: #8B2830;
        --rt-burgundy-hover: #752027;
        --rt-teal: #00A884;
        --rt-teal-hover: #009373;
        --rt-card-border: #e9ecef;
    }

    .btn-burgundy {
        background-color: var(--rt-burgundy) !important;
        border-color: var(--rt-burgundy) !important;
        color: #ffffff !important;
        font-weight: 500;
    }
    .btn-burgundy:hover {
        background-color: var(--rt-burgundy-hover) !important;
        border-color: var(--rt-burgundy-hover) !important;
        color: #ffffff !important;
    }

    .btn-teal {
        background-color: var(--rt-teal) !important;
        border-color: var(--rt-teal) !important;
        color: #ffffff !important;
        font-weight: 500;
    }
    .btn-teal:hover {
        background-color: var(--rt-teal-hover) !important;
        border-color: var(--rt-teal-hover) !important;
        color: #ffffff !important;
    }

    .card-custom {
        background: #ffffff;
        border: 1px solid var(--rt-card-border);
        border-radius: 8px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.03);
    }

    .metric-icon-box {
        width: 44px;
        height: 44px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
    }

    .tenure-metric-card {
        background: #ffffff;
        border: 1px solid #e9ecef;
        border-radius: 8px;
        padding: 16px;
        text-align: center;
        height: 100%;
    }
    .tenure-num {
        font-size: 26px;
        font-weight: 700;
        margin-bottom: 2px;
    }
    .tenure-title {
        font-size: 13px;
        font-weight: 600;
        color: #333;
        margin-bottom: 4px;
    }
    .tenure-desc {
        font-size: 11.5px;
        color: #6c757d;
        line-height: 1.3;
    }
    .tenure-subtag {
        font-size: 11px;
        font-weight: 600;
        margin-top: 4px;
    }

    .legend-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        display: inline-block;
        margin-right: 5px;
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid py-3">

    <!-- Top Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <div class="text-muted small mb-1">
                <span>Separation</span> <i class="ri-arrow-right-s-line"></i> <span>Dashboard</span>
            </div>
            <h4 class="mb-1 fw-bold text-dark">Separation Dashboard</h4>
            <p class="text-muted mb-0 small">Analyze employee exits and separation trends.</p>
        </div>

        <div class="d-flex flex-wrap gap-2 align-items-center">
            <a href="<?php echo e(route('separation.create')); ?>" class="btn btn-burgundy btn-sm d-flex align-items-center px-3 shadow-sm">
                <i class="ri-add-line me-1"></i> Add New Exit
            </a>
            <a href="<?php echo e(route('separation.pending')); ?>" class="btn btn-burgundy btn-sm d-flex align-items-center px-3 shadow-sm">
                Pending Exits
            </a>
            <a href="<?php echo e(route('separation.ex-employees')); ?>" class="btn btn-burgundy btn-sm d-flex align-items-center px-3 shadow-sm">
                Ex-Employees
            </a>
            <button type="button" class="btn btn-teal btn-sm d-flex align-items-center px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#helpModal">
                <i class="ri-question-line me-1"></i> Read Help
            </button>
        </div>
    </div>

    <?php if(session('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="ri-checkbox-circle-line me-2"></i> <?php echo e(session('success')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <!-- Date Range Filter -->
    <div class="card card-custom p-3 mb-4">
        <form action="<?php echo e(route('separation.dashboard')); ?>" method="GET" class="row g-2 align-items-center">
            <div class="col-auto">
                <label class="small text-muted mb-0 me-2 fw-medium">Date From</label>
                <input type="date" name="start_date" class="form-control form-control-sm d-inline-block w-auto" value="<?php echo e($startDate); ?>">
            </div>
            <div class="col-auto">
                <label class="small text-muted mb-0 me-2 fw-medium">Date To</label>
                <input type="date" name="end_date" class="form-control form-control-sm d-inline-block w-auto" value="<?php echo e($endDate); ?>">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-burgundy btn-sm px-3">
                    <i class="ri-search-line me-1"></i> Search
                </button>
            </div>
            <div class="col-auto ms-auto text-muted small">
                <?php
                    $diffDays = \Carbon\Carbon::parse($startDate)->diffInDays(\Carbon\Carbon::parse($endDate));
                ?>
                <span><?php echo e($diffDays); ?> day(s)</span>
            </div>
        </form>
    </div>

    <!-- Key Metrics Row (4 Cards) -->
    <div class="row g-3 mb-4">
        <!-- 1. Total Exits -->
        <div class="col-xl-3 col-md-6">
            <div class="card card-custom h-100 p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="metric-icon-box bg-teal-subtle text-teal" style="background: #e6f7f3; color: #00A884;">
                        <i class="ri-logout-box-r-line"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-medium">Total Exits</div>
                        <h4 class="mb-0 fw-bold text-dark"><?php echo e($totalExits); ?></h4>
                        <small class="text-muted" style="font-size: 11px;">
                            <?php echo e($totalExits > 0 ? $totalExits . ' exits logged' : 'No exits'); ?>

                        </small>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Avg Tenure -->
        <div class="col-xl-3 col-md-6">
            <div class="card card-custom h-100 p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="metric-icon-box" style="background: #e1f5fe; color: #0288d1;">
                        <i class="ri-timer-line"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-medium">Avg Tenure</div>
                        <h4 class="mb-0 fw-bold text-dark"><?php echo e(round($avgTenureMonths / 12, 1)); ?> years</h4>
                        <small class="text-muted" style="font-size: 11px;"><?php echo e($avgTenureMonths); ?> months average</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Retention Attempts -->
        <div class="col-xl-3 col-md-6">
            <div class="card card-custom h-100 p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="metric-icon-box" style="background: #f3e5f5; color: #7b1fa2;">
                        <i class="ri-thumb-up-line"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-medium">Retention Attempts</div>
                        <h4 class="mb-0 fw-bold text-dark"><?php echo e($retentionPercentage); ?>%</h4>
                        <small class="text-muted" style="font-size: 11px;">
                            <?php echo e($totalExits > 0 ? round(($retentionPercentage / 100) * $totalExits) : 0); ?> retained &bull; <?php echo e($totalExits); ?> exited
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. Pre-Confirmation -->
        <div class="col-xl-3 col-md-6">
            <div class="card card-custom h-100 p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="metric-icon-box" style="background: #fff3e0; color: #ef6c00;">
                        <i class="ri-user-unfollow-line"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-medium">Pre-Confirmation</div>
                        <h4 class="mb-0 fw-bold text-dark"><?php echo e($preConfirmationExits); ?></h4>
                        <small class="text-muted" style="font-size: 11px;">
                            <?php echo e($totalExits > 0 ? round(($preConfirmationExits / $totalExits) * 100) : 0); ?>% of exits
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row: Top Exit Reasons & Date Wise Exits -->
    <div class="row g-3 mb-4">
        <div class="col-lg-6">
            <div class="card card-custom h-100 p-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0 fw-bold text-dark"><i class="ri-pie-chart-line me-1 text-primary"></i> Top Exit Reasons</h6>
                </div>
                <div id="reasonsChart" style="min-height: 280px;" class="d-flex align-items-center justify-content-center">
                    <?php if(empty($reasonSeries) || array_sum($reasonSeries) == 0): ?>
                        <div class="text-center text-muted py-5 small">
                            <i class="ri-pie-chart-2-line fs-2 d-block mb-1 text-muted"></i>
                            No exit reasons recorded in selected date range.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card card-custom h-100 p-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0 fw-bold text-dark"><i class="ri-bar-chart-line me-1 text-danger"></i> Employee Exits (Date Wise)</h6>
                </div>
                <div id="trendChart" style="min-height: 280px;"></div>
            </div>
        </div>
    </div>

    <!-- Recently Logged Exits Table -->
    <div class="card card-custom mb-4">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold text-dark">
                <i class="ri-list-check-2 me-1 text-secondary"></i> Recently logged exits
            </h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="separationsTable">
                    <thead class="table-light text-uppercase small" style="font-size: 11.5px;">
                        <tr>
                            <th class="ps-3">EMPLOYEE</th>
                            <th>DATE</th>
                            <th>EXIT DATE</th>
                            <th>EXIT REASON</th>
                            <th>STATUS</th>
                            <th class="text-end pe-3">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $separations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sep): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="ps-3">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle bg-light text-dark fw-bold d-flex align-items-center justify-content-center" style="width: 34px; height: 34px; font-size: 12px;">
                                        <?php echo e(strtoupper(substr($sep->employee->first_name ?? 'E', 0, 1) . substr($sep->employee->last_name ?? 'M', 0, 1))); ?>

                                    </div>
                                    <div>
                                        <div class="fw-semibold text-dark">
                                            <?php echo e($sep->employee->first_name ?? 'N/A'); ?> <?php echo e($sep->employee->last_name ?? ''); ?>

                                        </div>
                                        <small class="text-muted"><?php echo e($sep->employee->employee_code ?? '---'); ?></small>
                                    </div>
                                </div>
                            </td>
                            <td><?php echo e($sep->resignation_date ? $sep->resignation_date->format('d-M-Y') : '---'); ?></td>
                            <td><?php echo e($sep->exit_date ? $sep->exit_date->format('d-M-Y') : '---'); ?></td>
                            <td>
                                <span class="badge bg-light text-dark border"><?php echo e($sep->exit_reason ?: 'Resignation'); ?></span>
                            </td>
                            <td>
                                <?php if($sep->status == 'Completed' || $sep->status == 'Approved'): ?>
                                    <span class="badge bg-success-subtle text-success">Completed</span>
                                <?php elseif($sep->status == 'Cancelled'): ?>
                                    <span class="badge bg-danger-subtle text-danger">Cancelled</span>
                                <?php elseif($sep->status == 'Processed'): ?>
                                    <span class="badge bg-info-subtle text-info">Processed</span>
                                <?php else: ?>
                                    <span class="badge bg-warning-subtle text-warning">Pending</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end pe-3">
                                <a href="<?php echo e(route('separation.pending')); ?>" class="btn btn-sm btn-outline-secondary">
                                    <i class="ri-eye-line"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted small">
                                No pending exits found. Change filters and try again.
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Tenure Analysis Section (Screenshot 3) -->
    <div class="card card-custom p-3 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
            <h6 class="mb-0 fw-bold text-dark">
                <i class="ri-time-line me-1 text-primary"></i> Tenure Analysis
            </h6>
            <div class="d-flex flex-wrap gap-3 small text-muted">
                <span><span class="legend-dot" style="background: #dc3545;"></span> Below 6 Months</span>
                <span><span class="legend-dot" style="background: #fd7e14;"></span> 6-24 Months</span>
                <span><span class="legend-dot" style="background: #0d6efd;"></span> 2-5 Years</span>
                <span><span class="legend-dot" style="background: #198754;"></span> 5+ Years</span>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-3">
                <div class="tenure-metric-card" style="border-top: 3px solid #dc3545;">
                    <div class="tenure-num text-danger"><?php echo e($tenureSeries[0] ?? 0); ?></div>
                    <div class="tenure-title">Below 6 Months</div>
                    <div class="tenure-desc">Onboarding or role mismatch</div>
                    <div class="tenure-subtag text-danger">High risk zone</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="tenure-metric-card" style="border-top: 3px solid #fd7e14;">
                    <div class="tenure-num text-warning"><?php echo e($tenureSeries[1] ?? 0); ?></div>
                    <div class="tenure-title">6-24 Months</div>
                    <div class="tenure-desc">Employees leaving after settling in</div>
                    <div class="tenure-subtag text-warning">Engagement gap</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="tenure-metric-card" style="border-top: 3px solid #0d6efd;">
                    <div class="tenure-num text-primary"><?php echo e($tenureSeries[2] ?? 0); ?></div>
                    <div class="tenure-title">2-5 Years</div>
                    <div class="tenure-desc">Mid-level experience loss</div>
                    <div class="tenure-subtag text-primary">Career growth concern</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="tenure-metric-card" style="border-top: 3px solid #198754;">
                    <div class="tenure-num text-success"><?php echo e($tenureSeries[3] ?? 0); ?></div>
                    <div class="tenure-title">5+ Years</div>
                    <div class="tenure-desc">Senior or long term employee exit</div>
                    <div class="tenure-subtag text-success">Knowledge impact</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Exit Metrics Section (Screenshot 3) -->
    <div class="card card-custom p-3">
        <h6 class="mb-3 fw-bold text-dark">Additional Exit Metrics</h6>
        <div class="row g-3">
            <div class="col-lg-4">
                <div class="border rounded p-3 h-100">
                    <div class="small fw-semibold text-muted mb-2">Exit by Business Unit</div>
                    <div class="text-center py-4 text-muted small">
                        No exit records across business units.
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="border rounded p-3 h-100">
                    <div class="small fw-semibold text-muted mb-2">Exit by Location</div>
                    <div class="text-center py-4 text-muted small">
                        No exit records across locations.
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="border rounded p-3 h-100">
                    <div class="small fw-semibold text-muted mb-2">Exit by Department</div>
                    <div class="text-center py-4 text-muted small">
                        <?php if(!empty($deptSeries) && array_sum($deptSeries) > 0): ?>
                            <ul class="list-unstyled mb-0 text-start">
                                <?php $__currentLoopData = $deptLabels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $dLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li class="d-flex justify-content-between py-1 border-bottom">
                                        <span><?php echo e($dLabel); ?></span>
                                        <span class="badge bg-secondary"><?php echo e($deptSeries[$idx]); ?></span>
                                    </li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        <?php else: ?>
                            No exit records across departments.
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Help Modal -->
<div class="modal fade" id="helpModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="ri-information-line me-1 text-teal"></i> Separation Dashboard Help</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body small">
                <p>Welcome to the <strong>Separation Dashboard</strong>. This module provides a complete overview of employee exits, turnover metrics, and offboarding activities.</p>
                <ul class="ps-3">
                    <li><strong>Add New Exit:</strong> Click the button to initiate a new employee resignation or termination.</li>
                    <li><strong>Pending Exits:</strong> View and manage exits currently undergoing notice period or full & final clearance.</li>
                    <li><strong>Ex-Employees:</strong> Browse past employees, relieving letter records, and F&F statements.</li>
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    $(document).ready(function() {
        const trendMonths = <?php echo json_encode($trendMonths, 15, 512) ?>;
        const trendCounts = <?php echo json_encode($trendCounts, 15, 512) ?>;
        
        var trendOptions = {
            series: [{
                name: 'Exits',
                data: trendCounts
            }],
            chart: {
                type: 'bar',
                height: 280,
                toolbar: { show: false }
            },
            colors: ['#8B2830'],
            plotOptions: {
                bar: {
                    borderRadius: 4,
                    columnWidth: '35%',
                }
            },
            dataLabels: { enabled: false },
            xaxis: {
                categories: trendMonths,
            },
            yaxis: {
                min: 0,
                forceNiceScale: true
            }
        };
        var trendChart = new ApexCharts(document.querySelector("#trendChart"), trendOptions);
        trendChart.render();

        const reasonLabels = <?php echo json_encode($reasonLabels, 15, 512) ?>;
        const reasonSeries = <?php echo json_encode($reasonSeries, 15, 512) ?>;
        
        if (reasonSeries.length > 0 && reasonSeries.some(s => s > 0)) {
            var reasonOptions = {
                series: reasonSeries,
                chart: {
                    type: 'donut',
                    height: 280,
                },
                labels: reasonLabels,
                colors: ['#8B2830', '#00A884', '#0288d1', '#ef6c00', '#6c757d'],
                legend: { position: 'bottom' }
            };
            var reasonChart = new ApexCharts(document.querySelector("#reasonsChart"), reasonOptions);
            reasonChart.render();
        }
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\runtime\resources\views/admin/separation/dashboard.blade.php ENDPATH**/ ?>