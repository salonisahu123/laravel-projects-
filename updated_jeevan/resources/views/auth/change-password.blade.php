@php
    $company = strtolower(preg_replace('/\s+/', '', Auth::user()->blood_bank_name ?? ''));
@endphp

<style>
    .password-card {
        max-width: 600px;
        margin: auto;
    }
</style>

<body>
<div id="main-wrapper"
     data-theme="light"
     data-layout="vertical"
     data-navbarbg="skin6"
     data-sidebartype="full"
     data-sidebar-position="fixed"
     data-header-position="fixed"
     data-boxed-layout="full">

    <x-header />
    <x-sidebar />

    <div class="page-wrapper">
        <div class="container-fluid">

            <!-- PAGE HEADER -->
            <div class="row">
                <div class="col-12">
                      <div class="card ">
                <div class="card-body">
                    <div class="card mb-3">
                        <div class="card-body d-flex justify-content-between">
                            <h4 class="card-title mb-0">Change Password</h4>
                            <a href="javascript:history.back()" class="btn btn-sm btn-danger">← Back</a>
                        </div>
                    </div>
               
            <!-- CHANGE PASSWORD FORM -->
            <div class="card password-card">
                <div class="card-body">

                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form method="POST"
                          action="{{ route('password.update', ['company' => $company]) }}">
                        @csrf

                        <!-- Current Password -->
                        <div class="form-group mb-3">
                            <label>Current Password <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password"
                                       name="current_password"
                                       id="current_password"
                                       class="form-control"
                                       required>
                                <span class="input-group-text"
                                      onclick="togglePassword('current_password', this)">
                                    <i class="fa fa-eye"></i>
                                </span>
                            </div>
                            @error('current_password')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- New Password -->
                        <div class="form-group">
                            <label>New Password <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password"
                                       name="new_password"
                                       id="new_password"
                                       class="form-control"
                                       required>
                                <span class="input-group-text"
                                      onclick="togglePassword('new_password', this)">
                                    <i class="fa fa-eye"></i>
                                </span>
                            </div>
                            @error('new_password')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Confirm Password -->
                        <div class="form-group">
                            <label>Confirm New Password <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password"
                                       name="new_password_confirmation"
                                       id="new_password_confirmation"
                                       class="form-control"
                                       required>
                                <span class="input-group-text"
                                      onclick="togglePassword('new_password_confirmation', this)">
                                    <i class="fa fa-eye"></i>
                                </span>
                            </div>
                        </div>

                        <div class="text-right mt-4">
                            <button type="submit" class="btn btn-primary">
                                Update Password
                            </button>
                        </div>

                    </form>

                </div>
            </div>
 </div>
            </div>
 </div>
            </div>

        </div>

        <x-footer />
    </div>
</div>

<script>
function togglePassword(fieldId, el) {
    const input = document.getElementById(fieldId);
    const icon  = el.querySelector("i");

    if (input.type === "password") {
        input.type = "text";
        icon.classList.replace("fa-eye", "fa-eye-slash");
    } else {
        input.type = "password";
        icon.classList.replace("fa-eye-slash", "fa-eye");
    }
}
</script>
</body>
