@extends('layouts.master')

@section('title', 'Maintenance - Advanced Setup')

@section('content')

<style>
.maintenance-page {
    padding: 10px 0 40px;
}

.maintenance-breadcrumb {
    font-size: 13px;
    color: #64748b;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.maintenance-breadcrumb a {
    color: #64748b;
    text-decoration: none;
    transition: color 0.15s;
}
.maintenance-breadcrumb a:hover {
    color: #162d50;
}

.maintenance-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 22px;
    padding-bottom: 16px;
    border-bottom: 1px solid #e2e8f0;
}

.maintenance-title-box h3 {
    font-size: 20px;
    font-weight: 700;
    color: #162d50;
    margin: 0 0 4px 0;
}
.maintenance-title-box p {
    font-size: 13px;
    color: #64748b;
    margin: 0;
}

/* Card Styling exactly matching the screenshot */
.maint-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    height: 100%;
    display: flex;
    flex-direction: column;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
    overflow: hidden;
}

.maint-card-header {
    padding: 14px 18px;
    border-bottom: 1px solid #f1f5f9;
    font-size: 14px;
    font-weight: 700;
    color: #1e293b;
    background-color: #ffffff;
}

.maint-card-body {
    padding: 18px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    flex-grow: 1;
}

.maint-card-body p {
    font-size: 13px;
    color: #334155;
    line-height: 1.55;
    margin-bottom: 16px;
}

.form-label-xs {
    font-size: 12px;
    color: #475569;
    font-weight: 600;
    margin-bottom: 6px;
    display: block;
}

/* Button matching PingHR theme */
.btn-maint-run {
    background-color: #162d50;
    border: none;
    color: #ffffff;
    font-size: 12.5px;
    font-weight: 600;
    padding: 6px 20px;
    border-radius: 4px;
    transition: all 0.15s ease-in-out;
    display: inline-block;
    cursor: pointer;
}
.btn-maint-run:hover {
    background-color: #0e1e36;
    color: #ffffff;
}
.btn-maint-run:disabled {
    opacity: 0.7;
    cursor: not-allowed;
}

.btn-maint-danger {
    background-color: #162d50;
    border: none;
    color: #ffffff;
    font-size: 12.5px;
    font-weight: 600;
    padding: 6px 20px;
    border-radius: 4px;
    transition: all 0.15s ease-in-out;
    display: inline-block;
    cursor: pointer;
}
.btn-maint-danger:hover {
    background-color: #0e1e36;
    color: #ffffff;
}
.btn-maint-danger:disabled {
    opacity: 0.7;
    cursor: not-allowed;
}

.form-check-xs {
    font-size: 12.5px;
    color: #334155;
    display: flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    margin-bottom: 8px;
}
.form-check-xs input {
    cursor: pointer;
    margin: 0;
}

/* Inline success message below button matching screenshot */
.maint-success-note {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #00b894;
    font-size: 13px;
    font-weight: 500;
    margin-top: 10px;
}
.maint-success-note i {
    font-size: 15px;
    color: #00b894;
}
</style>

<div class="maintenance-page container-fluid px-4">

    <!-- Breadcrumb -->
    <div class="maintenance-breadcrumb">
        <a href="{{ route('setup') }}"><i class="ri-arrow-left-s-line"></i> Setup</a>
        <span>/</span>
        <a href="{{ route('setup') }}#advanced">Advanced</a>
        <span>/</span>
        <span class="text-dark fw-semibold">Maintenance</span>
    </div>

    <!-- Header -->
    <div class="maintenance-header">
        <div class="maintenance-title-box">
            <h3>Maintenance</h3>
            <p>Find and fix common issues</p>
        </div>
        <div>
            <a href="{{ route('setup') }}#advanced" class="btn btn-outline-secondary btn-sm px-3 rounded-pill">
                <i class="ri-arrow-left-line me-1"></i> Back to Setup
            </a>
        </div>
    </div>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="ri-error-warning-line fs-18 me-2"></i>
            <div>{{ session('error') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- 4 Cards Top Grid -->
    <div class="row g-3 mb-4">

        <!-- 1. Recalculate Salary Totals -->
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="maint-card">
                <div class="maint-card-header">
                    Recalculate Salary Totals
                </div>
                <div class="maint-card-body">
                    <p>
                        This function recalculates salary totals for salary revisions. Use this if you have deleted any salary component or deduction and the salary totals are not updated. This does not affect actual salary or deduction values.
                    </p>
                    <div class="mt-auto">
                        <form method="POST" action="{{ route('setup.advanced.maintenance.recalc-salary') }}" class="ajax-maint-form" data-card="recalc_salary">
                            @csrf
                            <button type="submit" class="btn-maint-run">Run</button>
                            <div class="maint-success-note {{ session('active_card') === 'recalc_salary' ? '' : 'd-none' }}" id="note-recalc_salary">
                                <i class="ri-checkbox-circle-line"></i>
                                <span>Changes successfully saved</span>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Update Work Profile Records -->
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="maint-card">
                <div class="maint-card-header">
                    Update Work Profile Records
                </div>
                <div class="maint-card-body">
                    <p>
                        This function updates missing work profile records and fixes duplicate work profile records. Use this if employee record exists but not appearing in All Employees list or if multiple entries are appearing for same employee.
                    </p>
                    <div class="mt-auto">
                        <form method="POST" action="{{ route('setup.advanced.maintenance.update-work-profiles') }}" class="ajax-maint-form" data-card="work_profiles">
                            @csrf
                            <button type="submit" class="btn-maint-run">Run</button>
                            <div class="maint-success-note {{ session('active_card') === 'work_profiles' ? '' : 'd-none' }}" id="note-work_profiles">
                                <i class="ri-checkbox-circle-line"></i>
                                <span>Changes successfully saved</span>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Delete Salary Revisions -->
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="maint-card">
                <div class="maint-card-header">
                    Delete Salary Revisions
                </div>
                <div class="maint-card-body">
                    <p>
                        Delete salary revision and salary records for a specific month and year. Use with caution.
                    </p>

                    <form method="POST" action="{{ route('setup.advanced.maintenance.delete-salary-revisions') }}" class="ajax-maint-form" data-card="salary_revisions" onsubmit="return confirm('Are you sure you want to permanently delete salary revisions for the selected period?')">
                        @csrf
                        <label class="form-label-xs">Effective from:</label>
                        <div class="row g-2 mb-2">
                            <div class="col-6">
                                <select name="month" class="form-select form-select-sm">
                                    @foreach($months as $k => $m)
                                        <option value="{{ $k }}" {{ $k === $currentMonth ? 'selected' : '' }}>{{ $m }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-6">
                                <select name="year" class="form-select form-select-sm">
                                    @foreach($years as $y)
                                        <option value="{{ $y }}" {{ $y === $currentYear ? 'selected' : '' }}>{{ $y }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <label class="form-check-xs mb-3">
                            <input type="checkbox" name="exclude_joining" value="1">
                            <span>Exclude employees joining in this month</span>
                        </label>

                        <div>
                            <button type="submit" class="btn-maint-danger">Delete</button>
                            <div class="maint-success-note {{ session('active_card') === 'salary_revisions' ? '' : 'd-none' }}" id="note-salary_revisions">
                                <i class="ri-checkbox-circle-line"></i>
                                <span>Changes successfully saved</span>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- 4. Delete Work Profiles -->
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="maint-card">
                <div class="maint-card-header">
                    Delete Work Profiles
                </div>
                <div class="maint-card-body">
                    <p>
                        Delete work profile records for a specific month and year. Use with caution.
                    </p>

                    <form method="POST" action="{{ route('setup.advanced.maintenance.delete-work-profiles') }}" class="ajax-maint-form" data-card="work_profiles_del" onsubmit="return confirm('Are you sure you want to delete historical work profile records for the selected period?')">
                        @csrf
                        <label class="form-label-xs">Effective from:</label>
                        <div class="row g-2 mb-2">
                            <div class="col-6">
                                <select name="month" class="form-select form-select-sm">
                                    @foreach($months as $k => $m)
                                        <option value="{{ $k }}" {{ $k === $currentMonth ? 'selected' : '' }}>{{ $m }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-6">
                                <select name="year" class="form-select form-select-sm">
                                    @foreach($years as $y)
                                        <option value="{{ $y }}" {{ $y === $currentYear ? 'selected' : '' }}>{{ $y }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <label class="form-check-xs mb-3">
                            <input type="checkbox" name="exclude_joining" value="1">
                            <span>Exclude employees joining in this month</span>
                        </label>

                        <div>
                            <button type="submit" class="btn-maint-danger">Delete</button>
                            <div class="maint-success-note {{ session('active_card') === 'work_profiles_del' ? '' : 'd-none' }}" id="note-work_profiles_del">
                                <i class="ri-checkbox-circle-line"></i>
                                <span>Changes successfully saved</span>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>

    <!-- Row 2: Delete Leave Activity -->
    <div class="row">
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="maint-card">
                <div class="maint-card-header">
                    Delete Leave Activity
                </div>
                <div class="maint-card-body">
                    <p>
                        Delete leave activity records for a specific month and year. Use with caution.
                    </p>

                    <form method="POST" action="{{ route('setup.advanced.maintenance.delete-leave-activity') }}" class="ajax-maint-form" data-card="leave_activity" onsubmit="return confirm('Are you sure you want to delete leave activity records for the selected period?')">
                        @csrf
                        <label class="form-label-xs">Payroll Period</label>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <select name="month" class="form-select form-select-sm">
                                    @foreach($months as $k => $m)
                                        <option value="{{ $k }}" {{ $k === $currentMonth ? 'selected' : '' }}>{{ $m }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-6">
                                <select name="year" class="form-select form-select-sm">
                                    @foreach($years as $y)
                                        <option value="{{ $y }}" {{ $y === $currentYear ? 'selected' : '' }}>{{ $y }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <label class="form-check-xs">
                            <input type="checkbox" name="activity_types[]" value="CR">
                            <span>[CR] Leave Correction</span>
                        </label>
                        <label class="form-check-xs">
                            <input type="checkbox" name="activity_types[]" value="LA">
                            <span>[LA] Auto-Applied Leaves</span>
                        </label>
                        <label class="form-check-xs">
                            <input type="checkbox" name="activity_types[]" value="GR">
                            <span>[GR] Leave Granted</span>
                        </label>
                        <label class="form-check-xs mb-3">
                            <input type="checkbox" name="activity_types[]" value="LP">
                            <span>[LP] Leave Lapsed</span>
                        </label>

                        <div>
                            <button type="submit" class="btn-maint-danger">Delete</button>
                            <div class="maint-success-note {{ session('active_card') === 'leave_activity' ? '' : 'd-none' }}" id="note-leave_activity">
                                <i class="ri-checkbox-circle-line"></i>
                                <span>Changes successfully saved</span>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const forms = document.querySelectorAll(".ajax-maint-form");

    forms.forEach(form => {
        form.addEventListener("submit", function (e) {
            e.preventDefault();

            const card = this.dataset.card;
            const btn = this.querySelector("button[type='submit']");
            const note = document.getElementById("note-" + card);
            const originalBtnText = btn.textContent;

            btn.disabled = true;
            btn.textContent = "Running...";
            if (note) note.classList.add("d-none");

            const formData = new FormData(this);

            fetch(this.action, {
                method: "POST",
                headers: {
                    "X-Requested-With": "XMLHttpRequest",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                    "Accept": "application/json"
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                btn.disabled = false;
                btn.textContent = originalBtnText;

                if (data.success && note) {
                    note.classList.remove("d-none");
                } else if (data.message) {
                    alert(data.message);
                }
            })
            .catch(err => {
                btn.disabled = false;
                btn.textContent = originalBtnText;
                // Fallback to normal form submit if fetch fails
                form.submit();
            });
        });
    });
});
</script>

@endsection
