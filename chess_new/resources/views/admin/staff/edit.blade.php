<body class="">
<div class="wrapper">
    <x-admin-sidebar />

    <div class="main-panel">
        <x-admin-header />

        <div class="content">
            <div class="row">
                <div class="col-md-10 mx-auto">
                    <div class="card main-card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div>
                                <h4 class="card-title mb-0">
                                    <i class="fa fa-user-edit mr-2"></i>Edit Staff
                                </h4>
                                <p class="text-muted small mb-0">Update staff details and role assignments</p>
                            </div>

                            <a href="{{ route('staff.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fa fa-arrow-left mr-1"></i> Back to Staff List
                            </a>
                        </div>

                        <div class="card-body">
                            @if ($errors->any())
                                <div class="alert alert-danger shadow-sm">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form action="{{ route('staff.update', $staff->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <!-- Basic & Account Information -->
                                <div class="filter-container mb-4">
                                    <h6 class="font-weight-bold text-dark mb-3">
                                        <i class="fa fa-user text-primary mr-1"></i> Basic & Account Information
                                    </h6>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <div class="form-group mb-0">
                                                <label class="font-weight-bold small">First Name <span class="text-danger">*</span></label>
                                                <input type="text"
                                                       name="first_name"
                                                       class="form-control"
                                                       value="{{ old('first_name', $staff->staffDetail->first_name ?? '') }}"
                                                       required>
                                            </div>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <div class="form-group mb-0">
                                                <label class="font-weight-bold small">Last Name <span class="text-danger">*</span></label>
                                                <input type="text"
                                                       name="last_name"
                                                       class="form-control"
                                                       value="{{ old('last_name', $staff->staffDetail->last_name ?? '') }}"
                                                       required>
                                            </div>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <div class="form-group mb-0">
                                                <label class="font-weight-bold small">Email Address <span class="text-danger">*</span></label>
                                                <input type="email"
                                                       name="email"
                                                       class="form-control"
                                                       value="{{ old('email', $staff->email) }}"
                                                       required>
                                            </div>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <div class="form-group mb-0">
                                                <label class="font-weight-bold small">Mobile Number <span class="text-danger">*</span></label>
                                                <input type="text"
                                                       name="mobile_no"
                                                       class="form-control"
                                                       value="{{ old('mobile_no', $staff->staffDetail->mobile_no ?? '') }}"
                                                       required>
                                            </div>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <div class="form-group mb-0">
                                                <label class="font-weight-bold small">Role <span class="text-danger">*</span></label>
                                                <select name="role_id" class="form-control" required>
                                                    @foreach($roles as $role)
                                                        <option value="{{ $role->id }}"
                                                            {{ ($staff->staffDetail->role_id ?? null) == $role->id ? 'selected' : '' }}>
                                                            {{ $role->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <div class="form-group mb-0">
                                                <label class="font-weight-bold small">Gender</label>
                                                <select name="gender" class="form-control">
                                                    <option value="Male"
                                                        {{ ($staff->staffDetail->gender ?? '') == 'Male' ? 'selected' : '' }}>
                                                        Male
                                                    </option>
                                                    <option value="Female"
                                                        {{ ($staff->staffDetail->gender ?? '') == 'Female' ? 'selected' : '' }}>
                                                        Female
                                                    </option>
                                                    <option value="Other"
                                                        {{ ($staff->staffDetail->gender ?? '') == 'Other' ? 'selected' : '' }}>
                                                        Other
                                                    </option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <div class="form-group mb-0">
                                                <label class="font-weight-bold small">
                                                    Password <small class="text-muted">(Leave blank to keep current)</small>
                                                </label>
                                                <input type="password" name="password" class="form-control" placeholder="Enter new password">
                                            </div>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <div class="form-group mb-0">
                                                <label class="font-weight-bold small">Date Of Birth</label>
                                                <input type="date"
                                                       name="dob"
                                                       class="form-control"
                                                       value="{{ old('dob', $staff->staffDetail->dob ?? '') }}">
                                            </div>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <div class="form-group mb-0">
                                                <label class="font-weight-bold small">Joining Date</label>
                                                <input type="date"
                                                       name="joining_date"
                                                       class="form-control"
                                                       value="{{ old('joining_date', $staff->staffDetail->joining_date ?? '') }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Address & Emergency Contact -->
                                <div class="filter-container mb-4">
                                    <h6 class="font-weight-bold text-dark mb-3">
                                        <i class="fa fa-map-marker-alt text-primary mr-1"></i> Address & Emergency Contact
                                    </h6>
                                    <div class="row">
                                        <div class="col-md-12 mb-3">
                                            <div class="form-group mb-0">
                                                <label class="font-weight-bold small">Street Address</label>
                                                <textarea name="address" rows="2" class="form-control">{{ old('address', $staff->staffDetail->address ?? '') }}</textarea>
                                            </div>
                                        </div>

                                        <div class="col-md-3 mb-3">
                                            <div class="form-group mb-0">
                                                <label class="font-weight-bold small">City</label>
                                                <input type="text"
                                                       name="city"
                                                       class="form-control"
                                                       value="{{ old('city', $staff->staffDetail->city ?? '') }}">
                                            </div>
                                        </div>

                                        <div class="col-md-3 mb-3">
                                            <div class="form-group mb-0">
                                                <label class="font-weight-bold small">State</label>
                                                <input type="text"
                                                       name="state"
                                                       class="form-control"
                                                       value="{{ old('state', $staff->staffDetail->state ?? '') }}">
                                            </div>
                                        </div>

                                        <div class="col-md-3 mb-3">
                                            <div class="form-group mb-0">
                                                <label class="font-weight-bold small">Country</label>
                                                <input type="text"
                                                       name="country"
                                                       class="form-control"
                                                       value="{{ old('country', $staff->staffDetail->country ?? '') }}">
                                            </div>
                                        </div>

                                        <div class="col-md-3 mb-3">
                                            <div class="form-group mb-0">
                                                <label class="font-weight-bold small">Pincode</label>
                                                <input type="text"
                                                       name="pincode"
                                                       class="form-control"
                                                       value="{{ old('pincode', $staff->staffDetail->pincode ?? '') }}">
                                            </div>
                                        </div>

                                        <div class="col-md-6 mb-2">
                                            <div class="form-group mb-0">
                                                <label class="font-weight-bold small">Emergency Contact Name</label>
                                                <input type="text"
                                                       name="emergency_contact_name"
                                                       class="form-control"
                                                       value="{{ old('emergency_contact_name', $staff->staffDetail->emergency_contact_name ?? '') }}">
                                            </div>
                                        </div>

                                        <div class="col-md-6 mb-2">
                                            <div class="form-group mb-0">
                                                <label class="font-weight-bold small">Emergency Contact Mobile</label>
                                                <input type="text"
                                                       name="emergency_contact_mobile"
                                                       class="form-control"
                                                       value="{{ old('emergency_contact_mobile', $staff->staffDetail->emergency_contact_mobile ?? '') }}">
                                            </div>
                                        </div>

                                        <div class="col-md-12 mb-2 mt-2">
                                            <div class="form-group mb-0">
                                                <label class="font-weight-bold small">Mutual Condition</label>
                                                <textarea name="mutual_condition" rows="3" class="form-control" placeholder="Any mutual agreements or notes...">{{ old('mutual_condition', $staff->staffDetail->mutual_condition ?? '') }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end mt-4">
                                    <button type="submit" class="btn btn-apply-filter px-4 py-2">
                                        <i class="fa fa-check mr-1"></i> Update Staff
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
</body>
