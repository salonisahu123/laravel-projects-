@extends('layouts.master')

@section('content')

<div class="setup-page">
    <div class="setup-top border-bottom pb-3 mb-4">
        <div class="breadcrumb text-muted mb-2" style="font-size: 13px; font-weight: 500;">
            <a href="{{ route('setup') }}" class="text-decoration-none text-muted">Setup</a> / Integrations / Email Integration
        </div>
        <div class="d-flex align-items-start gap-3">
            <div>
                <h2 class="mb-1" style="font-size: 22px; font-weight: 700; color: #133C5A;">Email Integration</h2>
                <p class="text-muted mb-0" style="font-size: 14px;">Configure Hostinger SMTP settings to send emails from your own domain for this business.</p>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 text-dark fw-bold">Hostinger SMTP Credentials</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('setup.integrations.email.update') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label text-muted fw-medium" style="font-size: 13px;">SMTP Email Address <span class="text-danger">*</span></label>
                            <input type="email" name="smtp_email" class="form-control" value="{{ old('smtp_email', $business->smtp_email) }}" placeholder="e.g. info@yourdomain.com">
                        </div>
                        <div class="mb-4">
                            <label class="form-label text-muted fw-medium" style="font-size: 13px;">SMTP Password <span class="text-danger">*</span></label>
                            <input type="password" name="smtp_password" class="form-control" value="{{ old('smtp_password', $business->smtp_password) }}" placeholder="Enter password">
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4 rounded-3">Save Configuration</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
