@extends('layouts.business_master')
@section('title', 'My Account')
@section('content')

<div class="row mb-4">
    <div class="col-12">
        <h4 class="mb-1"><i class="ri-user-settings-line align-middle me-1"></i> My Account</h4>
        <p class="text-muted">View and manage your Runtime Account.</p>
    </div>
</div>

<div class="row">
    <!-- Profile Info Box -->
    <div class="col-md-7 mb-4">
        <div class="card h-100 shadow-sm border-0">
            <div class="card-body d-flex align-items-center">
                
                <div class="me-4 text-center position-relative">
                    <form action="{{ route('updateProfile', Auth::user()->id) }}" method="POST" enctype="multipart/form-data" id="avatar-form">
                        @csrf
                        <div class="position-relative d-inline-block">
                            <img src="@if (Auth::user()->avatar != ''){{ URL::asset('images/' . Auth::user()->avatar) }}@else{{ URL::asset('build/images/users/avatar-1.jpg') }}@endif" alt="Avatar" class="rounded-circle shadow" style="width: 100px; height: 100px; object-fit: cover;">
                            
                            <!-- Upload Button overlay -->
                            <label for="avatar" class="position-absolute bottom-0 start-0 translate-middle-y bg-primary text-white rounded-circle d-flex justify-content-center align-items-center" style="width: 28px; height: 28px; cursor: pointer; border: 2px solid white; left: 10px !important; bottom: -10px !important;">
                                <i class="ri-upload-2-line" style="font-size: 14px;"></i>
                            </label>
                            <input type="file" name="avatar" id="avatar" class="d-none" onchange="document.getElementById('avatar-form').submit()">
                            
                            <!-- Delete Button overlay -->
                            <label class="position-absolute bottom-0 end-0 translate-middle-y bg-danger text-white rounded-circle d-flex justify-content-center align-items-center" style="width: 28px; height: 28px; cursor: pointer; border: 2px solid white; right: -10px !important; bottom: -10px !important;">
                                <i class="ri-delete-bin-line" style="font-size: 14px;"></i>
                            </label>
                        </div>
                        <input type="hidden" name="name" value="{{ Auth::user()->name }}">
                        <input type="hidden" name="email" value="{{ Auth::user()->email }}">
                    </form>
                </div>
                
                <div class="flex-grow-1">
                    <h5 class="fw-bold mb-1">{{ Auth::user()->name }} <a href="#" class="text-muted"><i class="ri-edit-line fs-14"></i></a></h5>
                    <p class="mb-1 text-muted"><i class="ri-mail-line me-1"></i>{{ Auth::user()->email }} <i class="ri-checkbox-circle-fill text-info ms-1"></i></p>
                    <p class="mb-0 text-muted"><i class="ri-phone-line me-1"></i>{{ Auth::user()->mobile ?? '9999999999' }} <a href="#" class="text-primary ms-1" style="font-size: 12px; text-decoration: none;">Verify Now &rarr;</a></p>
                </div>
            </div>
            <div class="card-footer bg-white border-0 pt-0 pb-3">
                <small class="text-muted" style="font-size: 11px;">
                    Image Resolution: 400 x 400 px<br>
                    Maximum File Size: 1 MB<br>
                    Click on <i class="ri-upload-2-line"></i> to select a new profile image
                </small>
            </div>
        </div>
    </div>
    
    <!-- Verification Center Box -->
    <div class="col-md-5 mb-4">
        <div class="card h-100 shadow-sm border-0">
            <div class="card-body d-flex flex-column justify-content-center align-items-center text-center">
                <h6 class="fw-bold mb-2"><i class="ri-shield-check-line text-primary me-1"></i> Verification Center</h6>
                <p class="text-muted small mb-3">Keep your details verified to secure your account and data.</p>
                <a href="#" class="text-primary text-decoration-none" style="font-size: 13px;">Go to Verification Center &rarr;</a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Change Password Box -->
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body p-4">
                <h5 class="fw-bold fs-15 mb-1"><i class="ri-key-2-line text-danger me-1"></i> Change Password</h5>
                <p class="text-muted small mb-4">Change your login password</p>
                
                <form action="{{ route('updatePassword', Auth::user()->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label text-primary" style="font-size: 12px;">Current Password</label>
                        <input type="password" class="form-control" name="current_password" required placeholder="********" style="background-color: #f1f5f9; border-color: #e2e8f0;">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-primary" style="font-size: 12px;">New Password</label>
                        <input type="password" class="form-control" name="password" required placeholder="********" style="background-color: #f1f5f9; border-color: #e2e8f0;">
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-primary" style="font-size: 12px;">Confirm Password</label>
                        <input type="password" class="form-control" name="password_confirmation" required placeholder="" style="background-color: #f8fafc; border-color: #e2e8f0;">
                    </div>
                    
                    <button type="submit" class="btn btn-primary px-4"><i class="ri-checkbox-circle-line align-middle me-1"></i> Update Password</button>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Login Sessions Box -->
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body p-4">
                <h5 class="fw-bold fs-15 mb-1"><i class="ri-time-line text-primary me-1"></i> Login Sessions</h5>
                <p class="text-muted small mb-4">View all devices where you have logged in. Click 'Logout' to terminate any login session.</p>
                
                <!-- Current Session -->
                <div class="border rounded p-3 mb-3 position-relative">
                    <p class="mb-2" style="font-size: 13px;">Login Time: <span class="text-primary">{{ now()->format('M d, Y H:i:s') }}</span></p>
                    <p class="mb-0 text-muted" style="font-size: 12px;">
                        Last Seen: <span class="badge bg-warning text-dark">Just now</span> 
                        Ageing: <span class="badge bg-primary">0 day(s)</span> 
                        IP Address: <span class="badge bg-dark">{{ request()->ip() }}</span>
                    </p>
                    <div class="position-absolute" style="top: 15px; right: 15px;">
                        <span class="text-success small"><i class="ri-checkbox-circle-line"></i> Current session</span>
                    </div>
                </div>
                
                <!-- Historical Session 1 -->
                <div class="border rounded p-3 mb-3 position-relative">
                    <p class="mb-2" style="font-size: 13px;">Login Time: <span class="text-primary">{{ now()->subDays(10)->format('M d, Y H:i:s') }}</span></p>
                    <p class="mb-0 text-muted" style="font-size: 12px;">
                        Last Seen: <span class="badge bg-warning text-dark">10 days ago</span> 
                        Ageing: <span class="badge bg-primary">10 day(s)</span> 
                        IP Address: <span class="badge bg-dark">172.68.128.74</span>
                    </p>
                    <div class="position-absolute" style="top: 15px; right: 15px;">
                        <button class="btn btn-sm btn-danger px-3"><i class="ri-logout-box-r-line align-middle"></i> Logout</button>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
</div>

@endsection
