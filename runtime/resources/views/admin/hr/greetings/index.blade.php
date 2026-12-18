@extends('layouts.master')
@section('title') Greetings @endsection

@section('content')
<style>
.greeting-card {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 20px;
}
.greeting-card .header-area {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
}
.switch-group {
    display: flex;
    align-items: center;
    margin-bottom: 12px;
}
.switch-group .form-switch {
    margin-right: 10px;
}
.switch-group label {
    margin-bottom: 0;
    font-size: 13px;
    font-weight: 500;
    color: #344054;
    cursor: pointer;
}
.switch-group i {
    color: #98a2b3;
    font-size: 14px;
    margin-left: 6px;
    cursor: help;
}
.greeting-icon {
    font-size: 40px;
}
.customize-msg-title {
    font-size: 13px;
    color: #667085;
    margin: 15px 0 10px;
    font-weight: 500;
}
.instruction-panel {
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 20px;
}
.instruction-panel h6 {
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 12px;
    color: #101828;
}
.instruction-panel ul {
    padding-left: 15px;
    font-size: 13px;
    color: #475467;
    margin-bottom: 0;
}
.instruction-panel li {
    margin-bottom: 8px;
}
.instruction-panel code {
    background: #f2f4f7;
    padding: 2px 6px;
    border-radius: 4px;
    color: #344054;
}
</style>

<div class="setup-page">
    <div class="row mb-3 pb-1">
        <div class="col-12">
            <div class="d-flex align-items-lg-center flex-lg-row flex-column">
                <div class="flex-grow-1">
                    <h4 class="fs-16 mb-1">Greetings</h4>
                    <p class="text-muted mb-0">Configure automatic greetings for birthdays, work anniversaries, and wedding anniversaries.</p>
                </div>
                <div class="mt-3 mt-lg-0">
                    <button type="submit" form="greetings-form" class="btn btn-primary btn-sm"><i class="ri-save-line align-middle me-1"></i> Save Changes</button>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-8">
            <form id="greetings-form" action="{{ route('hr.greetings.store') }}" method="POST">
                @csrf
                
                <!-- Birthday -->
                <div class="greeting-card">
                    <div class="header-area">
                        <div>
                            <h6 class="fs-15 mb-3">Birthday Greetings</h6>
                            
                            <div class="switch-group">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="bd_enable" name="birthday[is_enabled]" {{ $settings['birthday']->is_enabled ? 'checked' : '' }}>
                                </div>
                                <label for="bd_enable">Enable Birthday Greetings</label>
                            </div>
                            
                            <div class="switch-group">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="bd_managers" name="birthday[send_to_managers]" {{ $settings['birthday']->send_to_managers ? 'checked' : '' }}>
                                </div>
                                <label for="bd_managers">Send copy to Managers</label>
                                <i class="ri-information-line" title="Managers will also receive this greeting email."></i>
                            </div>
                            
                            <div class="switch-group">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="bd_feed" name="birthday[post_on_feed]" {{ $settings['birthday']->post_on_feed ? 'checked' : '' }}>
                                </div>
                                <label for="bd_feed">Post on Organization Feed</label>
                                <i class="ri-information-line" title="Will automatically post on the Wall."></i>
                            </div>
                        </div>
                        <div class="greeting-icon">
                            🎂
                        </div>
                    </div>
                    
                    <div class="customize-msg-title">Customize Message</div>
                    <div class="mb-2">
                        <input type="text" class="form-control" name="birthday[subject]" value="{{ $settings['birthday']->subject }}" placeholder="Subject">
                    </div>
                    <div>
                        <textarea class="form-control" name="birthday[body]" rows="4" placeholder="Body">{{ $settings['birthday']->body }}</textarea>
                    </div>
                </div>

                <!-- Work Anniversary -->
                <div class="greeting-card">
                    <div class="header-area">
                        <div>
                            <h6 class="fs-15 mb-3">Work Anniversary Greetings</h6>
                            
                            <div class="switch-group">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="wa_enable" name="work_anniversary[is_enabled]" {{ $settings['work_anniversary']->is_enabled ? 'checked' : '' }}>
                                </div>
                                <label for="wa_enable">Enable Work Anniversary Greetings</label>
                            </div>
                            
                            <div class="switch-group">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="wa_managers" name="work_anniversary[send_to_managers]" {{ $settings['work_anniversary']->send_to_managers ? 'checked' : '' }}>
                                </div>
                                <label for="wa_managers">Send copy to Managers</label>
                                <i class="ri-information-line" title="Managers will also receive this greeting email."></i>
                            </div>
                            
                            <div class="switch-group">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="wa_feed" name="work_anniversary[post_on_feed]" {{ $settings['work_anniversary']->post_on_feed ? 'checked' : '' }}>
                                </div>
                                <label for="wa_feed">Post on Organization Feed</label>
                                <i class="ri-information-line" title="Will automatically post on the Wall."></i>
                            </div>
                        </div>
                        <div class="greeting-icon">
                            🎉
                        </div>
                    </div>
                    
                    <div class="customize-msg-title">Customize Message</div>
                    <div class="mb-2">
                        <input type="text" class="form-control" name="work_anniversary[subject]" value="{{ $settings['work_anniversary']->subject }}" placeholder="Subject">
                    </div>
                    <div>
                        <textarea class="form-control" name="work_anniversary[body]" rows="4" placeholder="Body">{{ $settings['work_anniversary']->body }}</textarea>
                    </div>
                </div>

                <!-- Wedding Anniversary -->
                <div class="greeting-card">
                    <div class="header-area">
                        <div>
                            <h6 class="fs-15 mb-3">Wedding Anniversary Greetings</h6>
                            
                            <div class="switch-group">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="we_enable" name="wedding_anniversary[is_enabled]" {{ $settings['wedding_anniversary']->is_enabled ? 'checked' : '' }}>
                                </div>
                                <label for="we_enable">Enable Wedding Anniversary Greetings</label>
                            </div>
                            
                            <div class="switch-group">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="we_managers" name="wedding_anniversary[send_to_managers]" {{ $settings['wedding_anniversary']->send_to_managers ? 'checked' : '' }}>
                                </div>
                                <label for="we_managers">Send copy to Managers</label>
                            </div>
                            
                            <div class="switch-group">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="we_feed" name="wedding_anniversary[post_on_feed]" {{ $settings['wedding_anniversary']->post_on_feed ? 'checked' : '' }}>
                                </div>
                                <label for="we_feed">Post on Organization Feed</label>
                            </div>
                        </div>
                        <div class="greeting-icon">
                            💍
                        </div>
                    </div>
                    
                    <div class="customize-msg-title">Customize Message</div>
                    <div class="mb-2">
                        <input type="text" class="form-control" name="wedding_anniversary[subject]" value="{{ $settings['wedding_anniversary']->subject }}" placeholder="Subject">
                    </div>
                    <div>
                        <textarea class="form-control" name="wedding_anniversary[body]" rows="4" placeholder="Body">{{ $settings['wedding_anniversary']->body }}</textarea>
                    </div>
                </div>
            </form>
        </div>
        
        <div class="col-lg-4">
            <div class="instruction-panel sticky-top" style="top: 80px;">
                <h6>General Instructions:</h6>
                <ul>
                    <li>Greetings are sent to employees/managers on their email, as well as push notifications on their mobile app, if registered on Workman.</li>
                    <li>Greetings are processed between 7AM to 8AM every morning.</li>
                    <li>Dynamic fields available for message composition:
                        <ul class="mt-2 list-unstyled">
                            <li>Employee's first name: <code>@{{first_name}}</code></li>
                            <li>Employee's last name: <code>@{{last_name}}</code></li>
                            <li>Completed years in case of work anniversary: <code>@{{work_years}}</code></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
