<style>
    /* Premium Profile Design */
    .profile-header {
        position: relative;
        border-radius: 15px;
        overflow: visible; /* so avatar can break out */
        margin-bottom: 4rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        background: #fff;
    }
    
    .profile-cover {
        background: linear-gradient(135deg, #e7211c 0%, #ff5e59 100%);
        height: 140px;
        width: 100%;
        border-radius: 15px 15px 0 0;
    }
    
    .profile-avatar-container {
        position: absolute;
        bottom: -35px;
        left: 30px;
        display: flex;
        align-items: flex-end;
    }
    
    .profile-avatar {
        width: 110px;
        height: 110px;
        border-radius: 50%;
        border: 4px solid #fff;
        background: #fff;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        object-fit: cover;
    }
    
    .profile-title-area {
        margin-left: 20px;
        margin-bottom: 45px;
        color: #fff;
    }
    
    .profile-title-area h3 {
        margin: 0;
        font-weight: 700;
        font-size: 1.6rem;
        color: #fff;
    }

    .profile-title-area span {
        font-size: 0.9rem;
        opacity: 0.9;
    }
    
    .premium-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.03);
        margin-bottom: 2rem;
        overflow: hidden;
    }
    
    .premium-card .card-header {
        background: #fff;
        border-bottom: 1px solid #f4f4f4;
        padding: 1.25rem 1.5rem;
        font-weight: 600;
        font-size: 1.1rem;
        color: #222;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .premium-card .card-header i {
        color: #e7211c;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        padding: 1.5rem;
    }
    
    .info-item {
        background: #fafafa;
        padding: 18px;
        border-radius: 12px;
        border-left: 4px solid #e7211c;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    
    .info-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(0,0,0,0.04);
        background: #fff;
    }
    
    .info-label {
        font-size: 11px;
        color: #888;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        margin-bottom: 6px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    
    .info-value {
        font-size: 15px;
        color: #333;
        font-weight: 600;
        word-break: break-word;
    }

    .stat-card-premium {
        background: #fff;
        border: none;
        border-radius: 15px;
        padding: 25px 20px;
        text-align: center;
        box-shadow: 0 4px 15px rgba(0,0,0,0.04);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        border: 1px solid #f5f5f5;
    }
    
    .stat-card-premium::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, #e7211c, #ff8c88);
        opacity: 0.8;
    }

    .stat-card-premium:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(231,33,28,0.12);
        border-color: rgba(231,33,28,0.1);
    }
    
    .stat-value {
        font-size: 2.2rem;
        font-weight: 800;
        color: #333;
        margin-bottom: 5px;
        line-height: 1;
    }
    
    .stat-label {
        color: #777;
        font-size: 0.9rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .stat-icon-wrapper {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        background: rgba(231,33,28,0.08);
        color: #e7211c;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin: 0 auto 15px;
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
            
            <?php
            $user = Auth::user();
            if (strtolower($user->is_admin) === 'staff') {
                $getbloodbank = DB::table('users')
                    ->whereRaw(
                        "REPLACE(LOWER(blood_bank_name), ' ', '') = ?",
                        [str_replace(' ', '', strtolower($user->blood_bank_name))]
                    )
                    ->whereRaw("LOWER(is_admin) = 'blood_bank'")
                    ->first();
            } else {
                $getbloodbank = $user;
            }
            ?>

            <!-- HEADER BANNER -->
            <div class="profile-header">
                <div class="profile-cover"></div>
                <div class="profile-avatar-container">
                    <img src="{{ Auth::user()->logo ? asset(Auth::user()->logo) : asset('user.png') }}" class="profile-avatar" alt="User Avatar">
                    <div class="profile-title-area">
                        <h3>{{ $user->name }}</h3>
                        <span>{{ ucfirst($user->role_id) }}</span>
                    </div>
                </div>
            </div>

            <!-- BASIC INFO -->
            <div class="card premium-card">
                <div class="card-header">
                    <i data-feather="user"></i> Basic Information
                </div>
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label"><i data-feather="mail" style="width: 12px;"></i> Email</div>
                        <div class="info-value">{{ $user->email }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label"><i data-feather="phone" style="width: 12px;"></i> Mobile</div>
                        <div class="info-value">{{ $user->mobile ?: 'N/A' }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label"><i data-feather="shield" style="width: 12px;"></i> Role</div>
                        <div class="info-value">{{ ucfirst($user->role_id) }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label"><i data-feather="home" style="width: 12px;"></i> Blood Bank</div>
                        <div class="info-value">{{ $getbloodbank->blood_bank_name }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label"><i data-feather="award" style="width: 12px;"></i> License No</div>
                        <div class="info-value">{{ $getbloodbank->licence_no ?: 'N/A' }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label"><i data-feather="calendar" style="width: 12px;"></i> License Expiry</div>
                        <div class="info-value">{{ $getbloodbank->licence_expiry ?: 'N/A' }}</div>
                    </div>
                    <div class="info-item" style="grid-column: 1 / -1;">
                        <div class="info-label"><i data-feather="map-pin" style="width: 12px;"></i> Address</div>
                        <div class="info-value">{{ $getbloodbank->address ?: 'N/A' }}</div>
                    </div>
                </div>
            </div>

            <!-- SETTINGS -->
            @if(strtolower($user->is_admin) === 'blood_bank')
            <div class="card premium-card">
                <div class="card-header">
                    <i data-feather="settings"></i> Settings
                </div>
                <div class="card-body" style="padding: 1.5rem;">
                    <form action="{{ route('profile.update_settings', ['company' => $company]) }}" method="POST">
                        @csrf
                        <div class="d-flex align-items-center mb-3 p-3" style="background: #f8f9fa; border-radius: 10px; border: 1px solid #eee;">
                            <div class="form-check form-switch me-3 mb-0" style="padding-left: 3.5rem;">
                                <input class="form-check-input" type="checkbox" id="shareDonorThankyou" name="share_donor_thankyou" value="1" {{ $user->share_donor_thankyou ? 'checked' : '' }} style="width: 3rem; height: 1.5rem; margin-left: -3.5rem; cursor: pointer;">
                            </div>
                            <div>
                                <label class="form-check-label profile-label mb-1" for="shareDonorThankyou" style="font-weight: 700; color: #333; cursor: pointer;">Enable WhatsApp Donor Thank You Message & Card</label>
                                <small class="d-block text-muted">Automatically sends a WhatsApp message with the donor card to the donor upon successful registration.</small>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-danger px-4 py-2" style="border-radius: 8px; font-weight: 600;">Save Settings</button>
                    </form>
                </div>
            </div>
            @endif

            <!-- ACTIVITY STATS -->
            <div class="card premium-card">
                <div class="card-header">
                    <i data-feather="activity"></i> Activity Summary
                </div>
                <div class="card-body" style="padding: 1.5rem;">
                    <div class="row g-4">
                        <div class="col-md-6 col-lg-3 mb-3">
                            <div class="stat-card-premium">
                                <div class="stat-icon-wrapper"><i data-feather="users"></i></div>
                                <div class="stat-value">{{ $user->donors_count ?? 0 }}</div>
                                <div class="stat-label">Donors Created</div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3 mb-3">
                            <div class="stat-card-premium">
                                <div class="stat-icon-wrapper"><i data-feather="user-plus"></i></div>
                                <div class="stat-value">{{ $user->patients_count ?? 0 }}</div>
                                <div class="stat-label">Patients Created</div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3 mb-3">
                            <div class="stat-card-premium">
                                <div class="stat-icon-wrapper"><i data-feather="check-circle"></i></div>
                                <div class="stat-value">{{ $user->donor_journeys_validated_count ?? 0 }}</div>
                                <div class="stat-label">Donors Validated</div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3 mb-3">
                            <div class="stat-card-premium">
                                <div class="stat-icon-wrapper"><i data-feather="heart"></i></div>
                                <div class="stat-value">{{ $user->patient_journeys_validated_count ?? 0 }}</div>
                                <div class="stat-label">Patients Validated</div>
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
    feather.replace();
</script>
</body>
