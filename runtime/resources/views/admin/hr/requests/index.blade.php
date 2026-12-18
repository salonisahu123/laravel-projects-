@extends('layouts.master')

@section('content')

<style>
.requests-wrap {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    margin-top: 20px;
}
.request-card {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 24px;
    width: 140px;
    height: 120px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    color: #344054;
    box-shadow: 0 2px 5px rgba(0,0,0,0.02);
}
.request-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 15px rgba(0,0,0,0.05);
    border-color: #d0d5dd;
    color: #133C5A;
}
.request-card .icon {
    font-size: 28px;
    color: #133C5A;
    margin-bottom: 12px;
}
.request-card h4 {
    font-size: 13px;
    font-weight: 500;
    margin: 0;
    line-height: 1.2;
}
</style>

<div class="setup-page">
    <div class="row mb-3 pb-1">
        <div class="col-12">
            <div class="d-flex align-items-lg-center flex-lg-row flex-column">
                <div class="flex-grow-1">
                    <h4 class="fs-16 mb-1">Requests</h4>
                    <p class="text-muted mb-0">View requests pending for action and download historical reports.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="requests-wrap">
        <a href="{{ route('hr.requests.attendance') }}" class="request-card">
            <div class="icon"><i class="ri-refresh-line"></i></div>
            <h4>Missed Punch</h4>
        </a>
        <a href="{{ route('hr.requests.leave') }}" class="request-card">
            <div class="icon"><i class="ri-flight-takeoff-line"></i></div>
            <h4>Leave</h4>
        </a>
        <a href="{{ route('hr.requests.face_registration') }}" class="request-card">
            <div class="icon"><i class="ri-user-smile-line"></i></div>
            <h4>Face Registration</h4>
        </a>
        <a href="{{ route('hr.requests.helpdesk') }}" class="request-card">
            <div class="icon"><i class="ri-questionnaire-line"></i></div>
            <h4>Helpdesk</h4>
        </a>
        <a href="{{ route('hr.requests.workflows') }}" class="request-card">
            <div class="icon"><i class="ri-git-branch-line"></i></div>
            <h4>Workflows</h4>
        </a>
    </div>
</div>
@endsection
