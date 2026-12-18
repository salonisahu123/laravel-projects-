@extends('layouts.master')
@section('title', 'Preferences')
@section('content')

@component('components.breadcrumb')
    @slot('li_1') Setup @endslot
    @slot('title') Preferences @endslot
@endcomponent

<div class="row">
    <div class="col-12">
        <div class="pb-2 mb-3 border-bottom">
            <p class="text-muted mb-0 fs-13">Set your notification preferences like email, sms and web push alerts.</p>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<form action="{{ route('setup.preferences.update') }}" method="POST">
    @csrf
    <div class="row">
        <!-- Left Column -->
        <div class="col-lg-6">
            
            <!-- Communication Details -->
            <div class="card shadow-none border mb-4">
                <div class="card-header bg-transparent border-bottom-0 pb-0 pt-3">
                    <h6 class="card-title mb-0 fw-semibold"><i class="ri-smartphone-line align-middle me-1 text-muted"></i> Communication Details</h6>
                </div>
                <div class="card-body pt-3">
                    <div class="row mb-2">
                        <div class="col-sm-3 fw-medium text-muted fs-13">E-Mail:</div>
                        <div class="col-sm-9 fs-13 text-danger">{{ $user->email }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-3 fw-medium text-muted fs-13">Mobile:</div>
                        <div class="col-sm-9 fs-13">{{ $user->mobile ?? '+91 9999999999' }}</div>
                    </div>
                    <p class="mb-0 fs-12 text-muted">
                        <i class="ri-information-fill text-danger align-middle me-1"></i> To update your email or mobile number, visit your <a href="{{ route('account.index') }}" class="text-danger text-decoration-underline">account <i class="ri-external-link-line align-middle fs-11"></i></a>
                    </p>
                </div>
            </div>

            <!-- Communication Preferences -->
            <div class="card shadow-none border mb-4">
                <div class="card-header bg-transparent border-bottom-0 pb-0 pt-3">
                    <h6 class="card-title mb-0 fw-semibold"><i class="ri-equalizer-line align-middle me-1 text-muted"></i> Communication Preferences</h6>
                </div>
                <div class="card-body pt-3">
                    <div class="d-flex align-items-center mb-3">
                        <div class="form-check form-switch form-switch-md form-switch-danger mb-0" dir="ltr">
                            <input type="checkbox" class="form-check-input" id="email_alerts" name="email_alerts" {{ $preference->email_alerts ? 'checked' : '' }} onchange="this.form.submit()">
                        </div>
                        <label class="form-check-label ms-2 fs-13 mb-0" for="email_alerts">Send E-Mail Alerts</label>
                    </div>
                    
                    <div class="d-flex align-items-center mb-3">
                        <div class="form-check form-switch form-switch-md form-switch-danger mb-0" dir="ltr">
                            <input type="checkbox" class="form-check-input" id="sms_alerts" name="sms_alerts" {{ $preference->sms_alerts ? 'checked' : '' }} onchange="this.form.submit()">
                        </div>
                        <label class="form-check-label ms-2 fs-13 mb-0" for="sms_alerts">Send SMS Alerts</label>
                    </div>

                </div>
            </div>
            
        </div>

        <!-- Right Column -->
        <div class="col-lg-6">
            
            <!-- Choose Alerts -->
            <div class="card shadow-none border mb-4">
                <div class="card-header bg-transparent border-bottom-0 pb-0 pt-3">
                    <h6 class="card-title mb-0 fw-semibold"><i class="ri-notification-3-line align-middle me-1 text-muted"></i> Choose Alerts</h6>
                </div>
                <div class="card-body pt-3">
                    
                    <div class="d-flex align-items-center mb-3">
                        <div class="form-check form-switch form-switch-md form-switch-danger mb-0" dir="ltr">
                            <input type="checkbox" class="form-check-input" id="daily_attendance_summary" name="daily_attendance_summary" {{ $preference->daily_attendance_summary ? 'checked' : '' }} onchange="this.form.submit()">
                        </div>
                        <label class="form-check-label ms-2 fs-13 mb-0" for="daily_attendance_summary">Daily Attendance Summary</label>
                    </div>
                    
                    <div class="d-flex align-items-center mb-3">
                        <div class="form-check form-switch form-switch-md form-switch-danger mb-0" dir="ltr">
                            <input type="checkbox" class="form-check-input" id="onboarding_updates" name="onboarding_updates" {{ $preference->onboarding_updates ? 'checked' : '' }} onchange="this.form.submit()">
                        </div>
                        <label class="form-check-label ms-2 fs-13 mb-0" for="onboarding_updates">Onboarding Form Updates</label>
                    </div>

                    <div class="d-flex align-items-center mb-3">
                        <div class="form-check form-switch form-switch-md form-switch-danger mb-0" dir="ltr">
                            <input type="checkbox" class="form-check-input" id="employee_confirmation_reminders" name="employee_confirmation_reminders" {{ $preference->employee_confirmation_reminders ? 'checked' : '' }} onchange="this.form.submit()">
                        </div>
                        <label class="form-check-label ms-2 fs-13 mb-0" for="employee_confirmation_reminders">Employee Confirmation Reminders</label>
                    </div>

                    <div class="d-flex align-items-center">
                        <div class="form-check form-switch form-switch-md form-switch-primary mb-0" dir="ltr">
                            <input type="checkbox" class="form-check-input" id="flight_risk_changes" name="flight_risk_changes" {{ $preference->flight_risk_changes ? 'checked' : '' }} onchange="this.form.submit()">
                        </div>
                        <label class="form-check-label ms-2 fs-13 mb-0" for="flight_risk_changes">Flight Risk Changes</label>
                    </div>

                </div>
            </div>

        </div>
    </div>
</form>

@endsection
