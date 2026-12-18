<body class="">
<div class="wrapper">
    <x-admin-sidebar />

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
    .card {
        border-radius: 12px;
    }

    .form-control {
        height: 45px;
        border-radius: 8px;
        padding-right: 45px;
    }

    .input-wrapper {
        position: relative;
    }

    .toggle-eye {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        color: #6c757d;
        font-size: 16px;
    }

    .toggle-eye:hover {
        color: #000;
    }
    </style>

    <div class="main-panel">
        <x-admin-header />

        <div class="content">
            <div class="row">

                <!-- FULL WIDTH LIKE OTHER MODULES -->
                <div class="col-md-12">

                    <div class="card main-card">
                        <div class="card-header">
                            <h4 class="card-title mb-1">
                                <i class="fa fa-key mr-2"></i>Change Password
                            </h4>
                            <p class="text-muted small mb-0">Update your account login security credentials</p>
                        </div>

                        <div class="card-body">

                            @if (session('success'))
                                <div class="alert alert-success">
                                    <i class="fa fa-check-circle mr-1"></i> {{ session('success') }}
                                </div>
                            @endif

                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <!-- FORM GRID -->
                            <form method="POST" action="{{ route('password.update') }}">
                                @csrf

                                <div class="row">

                                    <!-- New Password -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label font-weight-bold small">New Password <span class="text-danger">*</span></label>

                                        <div class="input-wrapper">
                                            <input type="password" name="new_password" id="new_password"
                                                class="form-control" placeholder="Enter new password" required>

                                            <span class="toggle-eye"
                                                onclick="togglePassword('new_password', this)">
                                                <i class="fa fa-eye"></i>
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Confirm Password -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label font-weight-bold small">Confirm Password <span class="text-danger">*</span></label>

                                        <div class="input-wrapper">
                                            <input type="password" name="new_password_confirmation"
                                                id="confirm_password"
                                                class="form-control" placeholder="Confirm password" required>

                                            <span class="toggle-eye"
                                                onclick="togglePassword('confirm_password', this)">
                                                <i class="fa fa-eye"></i>
                                            </span>
                                        </div>
                                    </div>

                                </div>

                                <div class="mt-3">
                                    <button type="submit" class="btn btn-primary px-4">
                                        <i class="fa fa-save mr-1"></i> Update Password
                                    </button>
                                </div>

                            </form>
                        </div>
                    </div>

                </div>

            </div>
        </div>

        <x-admin-footer />
    </div>
</div>

<script>
function togglePassword(id, el) {
    let input = document.getElementById(id);
    let icon = el.querySelector("i");

    if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    } else {
        input.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    }
}
</script>

</body>