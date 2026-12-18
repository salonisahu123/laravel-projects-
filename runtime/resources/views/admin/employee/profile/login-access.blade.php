@extends('admin.employee.profile.layout')

@section('profile_title', 'Login & Access')
@section('profile_description', 'Manage employee access for mobile and web logins.')

@section('profile_actions')
<button type="submit" form="loginAccessForm" class="btn-hrms-crimson">
    <i class="ri-save-line"></i> Save Changes
</button>
@endsection

@section('profile_content')
@php
    $access = $employee->loginAccess;
    $business = $employee->business;
@endphp

<div class="row">
    <!-- Left Column: Settings Form -->
    <div class="col-md-5 mb-4 border-end pe-4">
        <form id="loginAccessForm" action="{{ route('employee.profile.login-access.update', ['id' => $employee->id]) }}" method="POST">
            @csrf
            
            <div class="row mb-2">
                <div class="col-5">
                    <span class="fs-13 text-muted">Company ID</span>
                </div>
                <div class="col-7">
                    <span class="fs-13 fw-bold">{{ $business->business_code ?? 'Not Configured' }}</span>
                    <a href="#" class="fs-12 text-decoration-none ms-2">How to Change? <i class="ri-external-link-line"></i></a>
                </div>
            </div>
            
            <div class="row mb-4">
                <div class="col-5">
                    <span class="fs-13 text-muted">Employee ID</span>
                </div>
                <div class="col-7">
                    <span class="fs-13 fw-bold">{{ $employee->employee_code }}</span>
                </div>
            </div>
            
            <h6 class="fw-bold mb-3 fs-13">Mobile Login Options</h6>
            
            <div class="form-check form-switch mb-2">
                <input class="form-check-input" type="checkbox" role="switch" id="pin_never_expires" name="pin_never_expires" value="1" {{ $access && $access->pin_never_expires ? 'checked' : '' }}>
                <label class="form-check-label fs-13" for="pin_never_expires">PIN Never Expires <i class="ri-information-line text-primary ms-1"></i></label>
            </div>
            
            <div class="form-check form-switch mb-3">
                <input class="form-check-input" type="checkbox" role="switch" id="multi_device" name="multi_device" value="1" {{ $access && $access->multi_device ? 'checked' : '' }}>
                <label class="form-check-label fs-13" for="multi_device">Multi-Device Logins <i class="ri-information-line text-primary ms-1"></i></label>
            </div>
            
            <div class="d-flex gap-2 mb-2">
                <button type="button" class="btn btn-light btn-sm fs-12 px-3 border" data-bs-toggle="modal" data-bs-target="#sendMobileLoginModal"><i class="ri-mail-send-line me-1"></i> Send Mobile Login</button>
                <button type="button" class="btn btn-light btn-sm fs-12 px-3 border" data-bs-toggle="modal" data-bs-target="#resetMobilePinModal"><i class="ri-refresh-line me-1"></i> Reset Mobile PIN</button>
            </div>
            
            <p class="fs-12 text-primary mb-4"><a href="#" class="text-decoration-none">Click here</a> to send login details to multiple employees</p>
            
            <h6 class="fw-bold mb-3 fs-13">Web Login Options</h6>
            
            <div class="form-check form-switch mb-3">
                <input class="form-check-input" type="checkbox" role="switch" id="web_login" name="web_login" value="1" {{ $access && $access->web_login ? 'checked' : '' }}>
                <label class="form-check-label fs-13" for="web_login">Allow Web Access</label>
            </div>
            
            <div class="d-flex gap-2 mb-2">
                <button type="button" class="btn btn-light border btn-sm fs-12 px-3" data-bs-toggle="modal" data-bs-target="#sendWebLoginModal"><i class="ri-mail-send-line me-1"></i> Send Web Login</button>
                <button type="button" class="btn btn-light border btn-sm fs-12 px-3" data-bs-toggle="modal" data-bs-target="#resetWebPasswordModal">Reset Web Password</button>
            </div>
            @if(empty($employee->profile?->official_email ?? $employee->email))
            <p class="fs-12 text-danger mb-4"><i class="ri-error-warning-line me-1"></i> Please update official email address to send web access details.</p>
            @endif
            
            <h6 class="fw-bold mb-3 fs-13">Org Wall Access</h6>
            
            <div class="form-check form-switch mb-2">
                <input class="form-check-input" type="checkbox" role="switch" id="make_wall_admin" name="make_wall_admin" value="1" {{ $access && $access->make_wall_admin ? 'checked' : '' }}>
                <label class="form-check-label fs-13" for="make_wall_admin">Make Wall Admin</label>
            </div>
            
            <div class="form-check form-switch mb-2">
                <input class="form-check-input" type="checkbox" role="switch" id="allow_wall_posting" name="allow_wall_posting" value="1" {{ $access && $access->allow_wall_posting ? 'checked' : '' }}>
                <label class="form-check-label fs-13" for="allow_wall_posting">Allow Wall Posting</label>
            </div>
            
            <div class="form-check form-switch mb-4">
                <input class="form-check-input" type="checkbox" role="switch" id="allow_wall_comments" name="allow_wall_comments" value="1" {{ $access && $access->allow_wall_comments ? 'checked' : '' }}>
                <label class="form-check-label fs-13" for="allow_wall_comments">Allow Wall Comments</label>
            </div>
            
            <div class="mt-4 border-top pt-3">
                <button type="submit" class="btn-hrms-crimson"><i class="ri-save-line"></i> Save Changes</button>
            </div>
        </form>
    </div>
    
    <!-- Right Column: Login Sessions & Mobile Promo -->
    <div class="col-md-7 ps-4">
        
        <h6 class="fw-bold mb-3 fs-13">Login Sessions</h6>
        
        <div class="table-responsive bg-light rounded border mb-5">
            <table class="table table-hover align-middle mb-0 fs-13">
                <thead class="table-light text-muted small">
                    <tr>
                        <th>DEVICE</th>
                        <th>OS VER.</th>
                        <th>APP VER.</th>
                        <th>LAST SEEN</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sessions as $session)
                    <tr>
                        <td class="fw-medium">{{ explode('|', $session->name)[0] ?? 'Unknown Device' }}</td>
                        <td>-</td>
                        <td><i class="ri-smartphone-line text-primary ms-1"></i></td>
                        <td class="text-muted">{{ $session->last_used_at ? \Carbon\Carbon::parse($session->last_used_at)->format('d-M-Y h:i:s A') : 'Never' }}</td>
                        <td class="text-end">
                            <form action="{{ route('employee.profile.login-access.logout-session', ['id' => $employee->id, 'token_id' => $session->id]) }}" method="POST" onsubmit="return confirm('Are you sure you want to log out this session?');">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-soft-danger px-2 py-1 fs-12">Logout</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-3">No active login sessions found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="row align-items-center mt-5">
            <div class="col-md-6 text-center position-relative">
                <img src="{{ asset('build/images/mobile-app-mockup.png') }}" onerror="this.src='https://placehold.co/200x400?text=Mobile+App'" alt="Mobile App" class="img-fluid" style="max-height: 350px;">
            </div>
            <div class="col-md-6 text-center">
                <div class="d-flex justify-content-center gap-2 mb-4">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg" alt="Google Play" style="height: 40px;">
                    <img src="https://developer.apple.com/assets/elements/badges/download-on-the-app-store.svg" alt="App Store" style="height: 40px;">
                </div>
                
                <div class="mb-4">
                    <p class="fs-12 text-muted fw-bold mb-1">App Download Link</p>
                    <a href="https://somya.acttconnect.com/" class="fs-13 text-decoration-none d-block text-truncate" target="_blank" title="App Link">https://somya.acttconnect.com/</a>
                    <div class="d-flex justify-content-center gap-2 mt-2">
                        <form action="{{ route('employee.profile.login-access.share-links', ['id' => $employee->id]) }}" method="POST">
                            @csrf
                            <input type="hidden" name="type" value="mobile">
                            <input type="hidden" name="method" value="whatsapp">
                            <button type="submit" class="btn btn-sm btn-success px-3 fs-12"><i class="ri-whatsapp-line me-1"></i> Share</button>
                        </form>
                        <form action="{{ route('employee.profile.login-access.share-links', ['id' => $employee->id]) }}" method="POST">
                            @csrf
                            <input type="hidden" name="type" value="mobile">
                            <input type="hidden" name="method" value="email">
                            <button type="submit" class="btn btn-sm btn-primary px-3 fs-12"><i class="ri-mail-line me-1"></i> Email</button>
                        </form>
                    </div>
                </div>
                
                <div>
                    <p class="fs-12 text-muted fw-bold mb-1">Web Portal Link</p>
                    <a href="https://somya.acttconnect.com/" class="fs-13 text-decoration-none" target="_blank">https://somya.acttconnect.com/ <i class="ri-external-link-line ms-1"></i></a>
                    <div class="d-flex justify-content-center gap-2 mt-2">
                        <form action="{{ route('employee.profile.login-access.share-links', ['id' => $employee->id]) }}" method="POST">
                            @csrf
                            <input type="hidden" name="type" value="web">
                            <input type="hidden" name="method" value="whatsapp">
                            <button type="submit" class="btn btn-sm btn-success px-3 fs-12"><i class="ri-whatsapp-line me-1"></i> Share</button>
                        </form>
                        <form action="{{ route('employee.profile.login-access.share-links', ['id' => $employee->id]) }}" method="POST">
                            @csrf
                            <input type="hidden" name="type" value="web">
                            <input type="hidden" name="method" value="email">
                            <button type="submit" class="btn btn-sm btn-primary px-3 fs-12"><i class="ri-mail-line me-1"></i> Email</button>
                        </form>
                    </div>
                </div>
                
            </div>
        </div>
        
    </div>
</div>

<!-- Send Mobile Login Modal -->
<div class="modal fade" id="sendMobileLoginModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('employee.profile.login-access.send-mobile-login', ['id' => $employee->id]) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Send Mobile Login</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to send login details? The employee will receive the login credentials via WhatsApp/SMS containing the Company ID, Employee Code and PIN.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Yes, Send</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Reset Mobile PIN Modal -->
<div class="modal fade" id="resetMobilePinModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('employee.profile.login-access.reset-mobile-pin', ['id' => $employee->id]) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Reset Mobile PIN</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="new_pin" class="form-label">New 6-digit PIN</label>
                        <input type="text" class="form-control" id="new_pin" name="pin" required pattern="\d{6}" maxlength="6" placeholder="e.g. 123456">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Reset PIN</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Send Web Login Modal -->
<div class="modal fade" id="sendWebLoginModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('employee.profile.login-access.send-web-login', ['id' => $employee->id]) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Send Web Login</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>This will generate a new web password and send it to the employee's official email ID. Are you sure you want to proceed?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Yes, Send</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Reset Web Password Modal -->
<div class="modal fade" id="resetWebPasswordModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('employee.profile.login-access.reset-web-password', ['id' => $employee->id]) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Reset Web Password</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="new_password" class="form-label">New Password</label>
                        <input type="text" class="form-control" id="new_password" name="password" required minlength="6" placeholder="Enter new password">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Reset Password</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection