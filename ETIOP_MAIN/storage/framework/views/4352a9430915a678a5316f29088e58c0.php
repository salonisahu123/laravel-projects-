
<?php $__env->startSection('title'); ?>
    <?php echo app('translator')->get('translation.etiop'); ?>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
    <?php $__env->startComponent('components.breadcrumb'); ?>
        <?php $__env->slot('li_1'); ?>
            Dashboards
        <?php $__env->endSlot(); ?>
        <?php $__env->slot('title'); ?>
            ETIOP
        <?php $__env->endSlot(); ?>
    <?php echo $__env->renderComponent(); ?>
    <?php 
    use Illuminate\Support\Facades\Auth;
    use App\Models\ShopTrafficLog;
    
    $recentLogins = ShopTrafficLog::when(Auth::user()->is_admin != 'admin', function($q){
        $q->where('shop_id', Auth::user()->shop_id);
    })
    ->latest('login_time')
    ->limit(10)
    ->with('user')
    ->get();
    
    $today_visits = ShopTrafficLog::when(Auth::user()->is_admin != 'admin', function($q){
        $q->where('shop_id', Auth::user()->shop_id);
    })
    ->whereDate('login_date', today())
    ->count();

$today_unique_users = ShopTrafficLog::when(Auth::user()->is_admin != 'admin', function($q){
        $q->where('shop_id', Auth::user()->shop_id);
    })
    ->whereDate('login_date', today())
    ->distinct('user_id')
    ->count('user_id');
    
    $monthly_visits = ShopTrafficLog::when(Auth::user()->is_admin != 'admin', function($q){
        $q->where('shop_id', Auth::user()->shop_id);
    })
    ->whereMonth('login_date', now()->month)
    ->count();
$chartData = ShopTrafficLog::when(Auth::user()->is_admin != 'admin', function($q){
        $q->where('shop_id', Auth::user()->shop_id);
    })
    ->whereMonth('login_date', now()->month)
    ->selectRaw("DATE(login_date) as day, COUNT(*) as visits")
    ->groupBy('day')
    ->orderBy('day')
    ->get();

$chartLabels = $chartData->pluck('day');
$chartValues = $chartData->pluck('visits');
    
   if (Auth::user()->is_admin === 'staff' || Auth::user()->is_admin === 'shopowner') {
            // Fetch permissions for 'staff' from the database as an array
            $permission = DB::table('rolepermissions')
                ->where('role_id', Auth::user()->role_id)
                ->first();
        
            // Check if permissions are found
            if ($permission) {
                // Convert the object to an associative array
                $permissions = (array) $permission;
            } else {
                // Create an array to hold the modified permissions
                $permissions = [];
        
                // List of modules and permission suffixes
                $modules = [
             'staff_add',
            'staff_edit',
            'staff_update',
            'staff_delete',
            'staff_viewown',
            'staff_viewall',
            'staff_change_status',
            'user_add',
            'user_edit',
            'user_update',
            'user_delete',
            'user_viewown',
            'user_viewall',
            'user_change_status',
            'role_add',
            'role_edit',
            'role_delete',
            'role_viewown',
            'role_viewall',
            'rolepermission_add',
            'rolepermission_edit',
            'rolepermission_delete',
            'rolepermission_viewown',
            'rolepermission_viewall',
            'shop_add',
            'shop_edit',
            'shop_delete',
            'shop_viewown',
            'shop_viewall',
            'shop_change_status',
            'banner_add',
            'banner_edit',
            'banner_delete',
            'banner_viewown',
            'banner_viewall',
            'dashboard_viewown',
            'dashboard_viewall','category_viewall','category_viewown' ,'category_add' ,'category_edit' ,'category_delete' 
         ,'owners_viewall', 'owners_viewown', 'owners_add', 'owners_edit',
        'owners_delete'
                ];
                
                // Set permissions for the allowed actions to 0 (default)
                foreach ($modules as $module) {
                
                        $permissions["{$module}"] = 1;
                    
                }
            }
            if((isset($permissions)) && (($permissions['dashboard_viewall'] === 2)) ){
                
                
                if((isset($permissions)) && (($permissions['user_viewall'] === 2)) ){
                  $ban_user=DB::table('users')->where('is_admin','user')->where('status',0)->count();
                 $user_count=DB::table('users')->where('is_admin','user')->count();
                }else{
                     $ban_user=DB::table('users')->where('is_admin','user')->where('owner_id',Auth::user()->id)->where('status',0)->count();
   
                   $user_count=DB::table('users')->where('is_admin','user')->where('owner_id',Auth::user()->id)->count();  
                }
                
                 if((isset($permissions)) && (($permissions['staff_viewall'] === 2)) ){
                      $staff_count=DB::table('users')->where('is_admin','staff')->count();
        
                 }else{
                      $staff_count=DB::table('users')->where('is_admin','staff')->where('owner_id',Auth::user()->id)->count();
        
                 }
                 
                 if((isset($permissions)) && (($permissions['owners_viewall'] === 2)) ){
                       $owners_count=DB::table('users')->where('is_admin','shopowner')->count();
         
                 }
                 else{
                       $owners_count=DB::table('users')->where('is_admin','shopowner')->where('owner_id',Auth::user()->id)->count();
                 }
                  
                 if((isset($permissions)) && (($permissions['shop_viewall'] === 2)) ){
                      $shop_count=DB::table('shops')->count();
                 }else{
                      $shop_count=DB::table('shops')->where('owner_id',Auth::user()->id)->count();
                 
                 }
                  if((isset($permissions)) && (($permissions['banner_viewall'] === 2)) ){
                      $banner_count=DB::table('banners')->count();
                 }else{
                        $banner_count=DB::table('banners')->where('owner_id',Auth::user()->id)->count();
                 }
             
      
                
            }
            elseif((isset($permissions)) && (
                ($permissions['dashboard_viewown'] === 2) ) ){
                    
                    if((isset($permissions)) && (($permissions['user_viewall'] === 2)) ){
                  $ban_user=DB::table('users')->where('is_admin','user')->where('status',0)->count();
                 $user_count=DB::table('users')->where('is_admin','user')->count();
                }else{
                     $ban_user=DB::table('users')->where('is_admin','user')->where('owner_id',Auth::user()->id)->where('status',0)->count();
   
                   $user_count=DB::table('users')->where('is_admin','user')->where('owner_id',Auth::user()->id)->count();  
                }
                
                 if((isset($permissions)) && (($permissions['staff_viewall'] === 2)) ){
                      $staff_count=DB::table('users')->where('is_admin','staff')->count();
        
                 }else{
                      $staff_count=DB::table('users')->where('is_admin','staff')->where('owner_id',Auth::user()->id)->count();
        
                 }
                 
                 if((isset($permissions)) && (($permissions['owners_viewall'] === 2)) ){
                       $owners_count=DB::table('users')->where('is_admin','shopowner')->count();
         
                 }
                 else{
                       $owners_count=DB::table('users')->where('is_admin','shopowner')->where('owner_id',Auth::user()->id)->count();
                 }
                  
                 if((isset($permissions)) && (($permissions['shop_viewall'] === 2)) ){
                      $shop_count=DB::table('shops')->count();
                 }else{
                      $shop_count=DB::table('shops')->where('owner_id',Auth::user()->id)->count();
                 
                 }
                 
               if((isset($permissions)) && (($permissions['banner_viewall'] === 2)) ){
                      $banner_count=DB::table('banners')->count();
                 }else{
                        $banner_count=DB::table('banners')->where('owner_id',Auth::user()->id)->count();
                 }
        
                           // Paginate the results with 10 records per page
                
                }else{
             $user_count=0;
          $staff_count=0;
            $owners_count=0;
             $ban_user=0;
       $shop_count=0;
            }
         
            
        } else if (Auth::user()->is_admin === 'admin') {
            // Create an array to hold the modified permissions
            $permissions = [];
        
            // List of modules and permission suffixes
            $modules = [
        'staff_add',
            'staff_edit',
            'staff_update',
            'staff_delete',
            'staff_viewown',
            'staff_viewall',
            'staff_change_status',
            'user_add',
            'user_edit',
            'user_update',
            'user_delete',
            'user_viewown',
            'user_viewall',
            'user_change_status',
            'role_add',
            'role_edit',
            'role_delete',
            'role_viewown',
            'role_viewall',
            'rolepermission_add',
            'rolepermission_edit',
            'rolepermission_delete',
            'rolepermission_viewown',
            'rolepermission_viewall',
            'shop_add',
            'shop_edit',
            'shop_delete',
            'shop_viewown',
            'shop_viewall',
            'shop_change_status',
            'banner_add',
            'banner_edit',
            'banner_delete',
            'banner_viewown',
            'banner_viewall',
            'dashboard_viewown',
            'dashboard_viewall','category_viewall','category_viewown' ,'category_add' ,'category_edit' ,'category_delete' 
         ,'owners_viewall', 'owners_viewown', 'owners_add', 'owners_edit',
        'owners_delete'
        
            ];
        // Set permissions for the allowed actions to 2 (admin level)
            foreach ($modules as $module) {
               
                $permissions["{$module}"] = 2;
                
            }
        $user_count=DB::table('users')->where('is_admin','user')->count();
          $staff_count=DB::table('users')->where('is_admin','staff')->count();
            $owners_count=DB::table('users')->where('is_admin','shopowner')->count();
             $ban_user=DB::table('users')->where('is_admin','user')->where('status',0)->count();
       $shop_count=DB::table('shops')->count();
       $banner_count=DB::table('banners')->count();
             
        } else {
            // Create an array to hold the modified permissions
            $permissions = [];
        
            // List of modules and permission suffixes
            $modules = [
     'staff_add',
            'staff_edit',
            'staff_update',
            'staff_delete',
            'staff_viewown',
            'staff_viewall',
            'staff_change_status',
            'user_add',
            'user_edit',
            'user_update',
            'user_delete',
            'user_viewown',
            'user_viewall',
            'user_change_status',
            'role_add',
            'role_edit',
            'role_delete',
            'role_viewown',
            'role_viewall',
            'rolepermission_add',
            'rolepermission_edit',
            'rolepermission_delete',
            'rolepermission_viewown',
            'rolepermission_viewall',
            'shop_add',
            'shop_edit',
            'shop_delete',
            'shop_viewown',
            'shop_viewall',
            'shop_change_status',
            'banner_add',
            'banner_edit',
            'banner_delete',
            'banner_viewown',
            'banner_viewall',
            'dashboard_viewown',
            'dashboard_viewall','category_viewall','category_viewown' ,'category_add' ,'category_edit' ,'category_delete' 
         ,'owners_viewall', 'owners_viewown', 'owners_add', 'owners_edit',
        'owners_delete'
        
            ];
            
        
            // Set permissions for the allowed actions to 0 (default)
            foreach ($modules as $module) {
                
                    $permissions["{$module}"] = 1;
                
            }
               $user_count=0;
          $staff_count=0;
            $owners_count=0;
             $ban_user=0;
       $shop_count=0;
        $banner_count=0;
        }
 ?>
    <!-- TOP WELCOME BANNER -->
    <div class="row mb-3 pb-1">
        <div class="col-12">
            <div class="d-flex align-items-lg-center flex-lg-row flex-column justify-content-between gap-3">
                <div class="flex-grow-1">
                    <h4 class="fs-18 mb-1 fw-bold text-dark">
                        Welcome back, <?php echo e(Auth::user()->name ?? 'Admin'); ?>! 👋
                    </h4>
                    <p class="text-muted mb-0 fs-13">
                        Real-time operational metrics, footfall trends, and platform activity.
                    </p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-white text-dark border px-3 py-2 fs-12 shadow-sm rounded-3">
                        <i class="ri-calendar-event-line me-1" style="color: #851425;"></i> <?php echo e(date('l, d M Y')); ?>

                    </span>
                    <?php if(Auth::user()->is_admin === 'admin'): ?>
                    <a href="<?php echo e(route('admin.pricing.settings')); ?>" class="btn btn-sm text-white px-3 py-2 rounded-3 shadow-sm d-flex align-items-center" style="background: #851425; border: none; font-weight: 500;">
                        <i class="ri-settings-4-line me-1"></i> Pricing Settings
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <style>
    /* Dashboard Modern Card Styles */
    .etiop-stat-card {
        background: #ffffff;
        border: 1px solid #edf2f7;
        border-radius: 14px;
        padding: 18px 18px;
        height: 100%;
        position: relative;
        overflow: hidden;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        text-decoration: none;
    }
    .etiop-stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 24px rgba(133, 20, 37, 0.09);
        border-color: rgba(133, 20, 37, 0.25);
    }
    .etiop-stat-card .stat-icon-box {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        flex-shrink: 0;
    }
    .etiop-stat-card .stat-title {
        font-size: 0.78rem;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #7987a1;
        font-weight: 700;
        margin-bottom: 0;
    }
    .etiop-stat-card .stat-value {
        font-size: 1.75rem;
        font-weight: 700;
        color: #1e293b;
        line-height: 1.15;
        margin-bottom: 0;
    }
    .etiop-stat-card .stat-badge {
        font-size: 11px !important;
        font-weight: 600;
        padding: 3px 9px;
        border-radius: 12px;
        white-space: nowrap;
    }
    /* Themed Card Headers */
    .etiop-box-card {
        background: #ffffff;
        border: 1px solid #edf2f7;
        border-radius: 14px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.03);
        overflow: hidden;
    }
    .etiop-box-card .card-header {
        background: #ffffff;
        border-bottom: 1px solid #f1f5f9;
        padding: 14px 18px !important;
    }
    /* Recent Login History Table (no horizontal overflow on half-width cards) */
    .etiop-login-scroll {
        max-height: 330px;
        overflow-y: auto;
        overflow-x: hidden;
    }
    .etiop-login-table {
        width: 100%;
        table-layout: fixed;
        margin-bottom: 0;
    }
    .etiop-login-table thead th {
        position: sticky;
        top: 0;
        z-index: 2;
        background-color: #f8fafc !important;
        padding: 10px 10px !important;
        font-size: 11px !important;
        font-weight: 700 !important;
        letter-spacing: 0.04em !important;
        white-space: nowrap;
    }
    .etiop-login-table tbody td {
        padding: 10px 10px !important;
        font-size: 13px !important;
        vertical-align: middle !important;
    }
    .etiop-login-table .etiop-ip-pill {
        font-size: 11px !important;
        padding: 3px 7px !important;
        white-space: nowrap;
    }
    .etiop-chart-empty {
        min-height: 315px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 24px 16px;
    }
    [data-bs-theme="dark"] .etiop-stat-card,
    [data-bs-theme="dark"] .etiop-box-card,
    [data-bs-theme="dark"] .etiop-box-card .card-header {
        background: var(--vz-secondary-bg);
        border-color: var(--vz-border-color);
    }
    [data-bs-theme="dark"] .etiop-stat-card .stat-value,
    [data-bs-theme="dark"] .etiop-box-card .card-title {
        color: var(--vz-heading-color) !important;
    }
    [data-bs-theme="dark"] .etiop-login-table thead th {
        background-color: var(--vz-light) !important;
        color: var(--vz-body-color) !important;
    }
    </style>

    <!-- 1. STATS METRICS GRID (4 + 4) -->
    <div class="row g-3 mb-3">
        <!-- 1. Today Footfall -->
        <div class="col-xxl-3 col-md-6 col-12">
            <div class="etiop-stat-card">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="stat-title">Today Footfall</span>
                    <span class="stat-badge text-white" style="background: #851425;">Live</span>
                </div>
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h3 class="stat-value"><span class="counter-value" data-target="<?php echo e($today_visits); ?>">0</span></h3>
                        <span class="text-muted fs-12 mt-1 d-block"><i class="ri-user-shared-line me-1 text-muted"></i>Footfall recorded today</span>
                    </div>
                    <div class="stat-icon-box" style="background: rgba(133, 20, 37, 0.08); color: #851425;">
                        <i class="ri-footprint-line"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Today Unique Users -->
        <div class="col-xxl-3 col-md-6 col-12">
            <div class="etiop-stat-card">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="stat-title">Today Unique Users</span>
                    <span class="badge bg-info-subtle text-info stat-badge">Unique</span>
                </div>
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h3 class="stat-value"><span class="counter-value" data-target="<?php echo e($today_unique_users); ?>">0</span></h3>
                        <span class="text-muted fs-12 mt-1 d-block"><i class="ri-shield-user-line me-1 text-info"></i>Individual visitors</span>
                    </div>
                    <div class="stat-icon-box bg-info-subtle text-info">
                        <i class="ri-user-star-line"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Monthly Footfall -->
        <div class="col-xxl-3 col-md-6 col-12">
            <div class="etiop-stat-card">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="stat-title">Monthly Footfall</span>
                    <span class="badge bg-primary-subtle text-primary stat-badge">This Month</span>
                </div>
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h3 class="stat-value"><span class="counter-value" data-target="<?php echo e($monthly_visits); ?>">0</span></h3>
                        <span class="text-muted fs-12 mt-1 d-block"><i class="ri-bar-chart-line me-1 text-primary"></i>Cumulative visits</span>
                    </div>
                    <div class="stat-icon-box bg-primary-subtle text-primary">
                        <i class="ri-line-chart-line"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. All Businesses -->
        <?php if((isset($permissions)) && (($permissions['shop_viewall'] == 2) || ($permissions['shop_viewown'] == 2))): ?>
        <div class="col-xxl-3 col-md-6 col-12">
            <a href="<?php echo e(route('shop.index')); ?>" class="etiop-stat-card">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="stat-title">All Businesses</span>
                    <span class="badge bg-success-subtle text-success stat-badge"><i class="ri-arrow-up-line me-1"></i>Active</span>
                </div>
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h3 class="stat-value"><span class="counter-value" data-target="<?php echo e($shop_count); ?>">0</span></h3>
                        <span class="text-muted fs-12 mt-1 d-block"><i class="ri-store-2-line me-1 text-success"></i>Registered shops</span>
                    </div>
                    <div class="stat-icon-box bg-success-subtle text-success">
                        <i class="ri-store-3-line"></i>
                    </div>
                </div>
            </a>
        </div>
        <?php else: ?>
        <div class="col-xxl-3 col-md-6 col-12">
            <div class="etiop-stat-card">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="stat-title">All Businesses</span>
                    <span class="badge bg-success-subtle text-success stat-badge">Active</span>
                </div>
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h3 class="stat-value"><span class="counter-value" data-target="<?php echo e($shop_count); ?>">0</span></h3>
                        <span class="text-muted fs-12 mt-1 d-block"><i class="ri-store-2-line me-1 text-success"></i>Registered shops</span>
                    </div>
                    <div class="stat-icon-box bg-success-subtle text-success">
                        <i class="ri-store-3-line"></i>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- 5. All Users -->
        <?php if((isset($permissions)) && (($permissions['user_viewall'] == 2) || ($permissions['user_viewown'] == 2))): ?>
        <div class="col-xxl-3 col-md-6 col-12">
            <a href="<?php echo e(route('userall.index')); ?>" class="etiop-stat-card">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="stat-title">All Users</span>
                    <span class="badge bg-info-subtle text-info stat-badge"><i class="ri-user-add-line me-1"></i>Members</span>
                </div>
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h3 class="stat-value"><span class="counter-value" data-target="<?php echo e($user_count); ?>">0</span></h3>
                        <span class="text-muted fs-12 mt-1 d-block"><i class="ri-group-line me-1 text-info"></i>Total customer base</span>
                    </div>
                    <div class="stat-icon-box bg-info-subtle text-info">
                        <i class="ri-user-3-line"></i>
                    </div>
                </div>
            </a>
        </div>
        <?php endif; ?>

        <!-- 6. All Staff -->
        <?php if((isset($permissions)) && (($permissions['staff_viewall'] == 2) || ($permissions['staff_viewown'] == 2))): ?>
        <div class="col-xxl-3 col-md-6 col-12">
            <a href="<?php echo e(route('staff.index')); ?>" class="etiop-stat-card">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="stat-title">All Staff</span>
                    <span class="badge bg-secondary-subtle text-secondary stat-badge">Team</span>
                </div>
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h3 class="stat-value"><span class="counter-value" data-target="<?php echo e($staff_count); ?>">0</span></h3>
                        <span class="text-muted fs-12 mt-1 d-block"><i class="ri-team-line me-1 text-secondary"></i>Team members</span>
                    </div>
                    <div class="stat-icon-box bg-secondary-subtle text-secondary">
                        <i class="ri-user-settings-line"></i>
                    </div>
                </div>
            </a>
        </div>
        <?php endif; ?>

        <!-- 7. Active Banners -->
        <?php if((isset($permissions)) && (($permissions['banner_viewall'] == 2) || ($permissions['banner_viewown'] == 2))): ?>
        <div class="col-xxl-3 col-md-6 col-12">
            <a href="<?php echo e(route('banner.index')); ?>" class="etiop-stat-card">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="stat-title">Active Banners</span>
                    <span class="badge bg-warning-subtle text-warning stat-badge">Ads</span>
                </div>
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h3 class="stat-value"><span class="counter-value" data-target="<?php echo e($banner_count); ?>">0</span></h3>
                        <span class="text-muted fs-12 mt-1 d-block"><i class="ri-image-line me-1 text-warning"></i>Promotional banners</span>
                    </div>
                    <div class="stat-icon-box bg-warning-subtle text-warning">
                        <i class="ri-gallery-line"></i>
                    </div>
                </div>
            </a>
        </div>
        <?php endif; ?>

        <!-- 8. Banned Users -->
        <?php if((isset($permissions)) && (($permissions['user_viewall'] == 2) || ($permissions['user_viewown'] == 2))): ?>
        <div class="col-xxl-3 col-md-6 col-12">
            <a href="<?php echo e(route('ban-user')); ?>" class="etiop-stat-card">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="stat-title">Ban Users</span>
                    <span class="badge bg-danger-subtle text-danger stat-badge">Restricted</span>
                </div>
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h3 class="stat-value"><span class="counter-value" data-target="<?php echo e($ban_user); ?>">0</span></h3>
                        <span class="text-muted fs-12 mt-1 d-block"><i class="ri-forbid-line me-1 text-danger"></i>Blocked accounts</span>
                    </div>
                    <div class="stat-icon-box bg-danger-subtle text-danger">
                        <i class="ri-user-unfollow-line"></i>
                    </div>
                </div>
            </a>
        </div>
        <?php endif; ?>
    </div>

    <!-- 2. ANALYTICS CHART & RECENT LOGINS SECTION -->
    <div class="row g-4">
        <!-- FOOTFALL GRAPH -->
        <div class="col-xl-6">
            <div class="card etiop-box-card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <div class="avatar-xs me-2">
                            <span class="avatar-title rounded-circle text-white fs-14" style="background: #851425;">
                                <i class="ri-line-chart-fill"></i>
                            </span>
                        </div>
                        <h5 class="card-title mb-0 fw-bold text-dark fs-15">Monthly Shop Footfall</h5>
                    </div>
                    <span class="badge px-3 py-1 text-white rounded-pill" style="background: #851425; font-size: 11px;">
                        Live Trend
                    </span>
                </div>
                <div class="card-body pt-3 pb-2 px-3">
                    <?php if($chartData->isEmpty()): ?>
                        <div class="etiop-chart-empty">
                            <div class="avatar-md mx-auto mb-3">
                                <div class="avatar-title rounded-circle fs-24" style="background: rgba(133, 20, 37, 0.08); color: #851425;">
                                    <i class="ri-bar-chart-2-line"></i>
                                </div>
                            </div>
                            <h6 class="fw-semibold text-dark mb-1">No footfall recorded this month</h6>
                            <p class="text-muted fs-12 mb-0">Daily shop visit trends for <?php echo e(date('F Y')); ?> will appear here once visitors check in.</p>
                        </div>
                    <?php else: ?>
                        <div id="footfallChart" style="min-height: 315px;"></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- LOGIN HISTORY TABLE -->
        <div class="col-xl-6">
            <div class="card etiop-box-card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <div class="avatar-xs me-2">
                            <span class="avatar-title rounded-circle bg-danger-subtle text-danger fs-14">
                                <i class="ri-shield-keyhole-line" style="color: #851425;"></i>
                            </span>
                        </div>
                        <h5 class="card-title mb-0 fw-bold text-dark fs-15">Recent Login History</h5>
                    </div>
                    <span class="badge bg-light text-secondary border px-2 py-1 fs-11 rounded-pill">
                        Latest 10 Sessions
                    </span>
                </div>
                <div class="card-body p-0">
                    <div class="etiop-login-scroll">
                        <table class="table table-hover align-middle etiop-login-table">
                            <thead class="text-muted text-uppercase">
                                <tr>
                                    <th class="ps-3" style="width: 38px;">#</th>
                                    <th style="width: 38%;">User</th>
                                    <th style="width: 28%;">IP Address</th>
                                    <th class="pe-3 text-end">Login Time</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $recentLogins; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <?php
                                    $formattedTime = '-';
                                    if (!empty($log->login_time)) {
                                        try {
                                            $formattedTime = \Carbon\Carbon::parse($log->login_time)->format('d M, h:i A');
                                        } catch (\Exception $e) {
                                            $formattedTime = $log->login_time;
                                        }
                                    }
                                ?>
                                <tr>
                                    <td class="ps-3 text-muted fw-semibold"><?php echo e($loop->iteration); ?></td>
                                    <td>
                                        <div class="d-flex align-items-center min-w-0">
                                            <div class="avatar-xs me-2 flex-shrink-0">
                                                <span class="avatar-title rounded-circle text-white fw-bold fs-11" style="background: #851425;">
                                                    <?php echo e(strtoupper(substr($log->user->name ?? 'G', 0, 1))); ?>

                                                </span>
                                            </div>
                                            <div class="min-w-0">
                                                <span class="fw-semibold text-dark d-block text-truncate lh-sm"><?php echo e($log->user->name ?? 'Guest'); ?></span>
                                                <span class="text-muted fs-11 d-block text-truncate">
                                                    <i class="ri-phone-line me-1"></i><?php echo e($log->user->mobile_number ?? '-'); ?>

                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-secondary font-monospace border etiop-ip-pill">
                                            <?php echo e($log->ip_address ?: '-'); ?>

                                        </span>
                                    </td>
                                    <td class="pe-3 text-end text-muted fs-12" title="<?php echo e($log->login_time); ?>">
                                        <span class="d-inline-flex align-items-center justify-content-end text-nowrap">
                                            <i class="ri-time-line me-1 text-secondary"></i><?php echo e($formattedTime); ?>

                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="4" class="text-center py-5">
                                        <div class="avatar-md mx-auto mb-3">
                                            <div class="avatar-title bg-light text-muted rounded-circle fs-24">
                                                <i class="ri-inbox-line"></i>
                                            </div>
                                        </div>
                                        <h6 class="text-muted fw-normal mb-0">No recent login activity found.</h6>
                                    </td>
                                </tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

  
<?php $__env->stopSection(); ?>
<?php $__env->startSection('script'); ?>
    <?php if($chartData->isNotEmpty()): ?>
    <!-- apexcharts -->
    <script src="<?php echo e(URL::asset('build/libs/apexcharts/apexcharts.min.js')); ?>"></script>
    <script>
    var options = {
        chart: {
            type: 'area',
            height: 315,
            toolbar: {
                show: false
            },
            fontFamily: 'inherit'
        },
        colors: ['#851425'],
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.45,
                opacityTo: 0.04,
                stops: [0, 95, 100]
            }
        },
        stroke: {
            curve: 'smooth',
            width: 3
        },
        markers: {
            size: 4,
            colors: ['#851425'],
            strokeColors: '#ffffff',
            strokeWidth: 2,
            hover: {
                size: 7
            }
        },
        dataLabels: {
            enabled: false
        },
        series: [{
            name: 'Shop Footfall',
            data: <?php echo json_encode($chartValues, 15, 512) ?>
        }],
        xaxis: {
            categories: <?php echo json_encode($chartLabels, 15, 512) ?>,
            labels: {
                style: {
                    colors: '#7987a1',
                    fontSize: '11px'
                }
            },
            axisBorder: {
                show: false
            },
            axisTicks: {
                show: false
            }
        },
        yaxis: {
            min: 0,
            forceNiceScale: true,
            labels: {
                style: {
                    colors: '#7987a1',
                    fontSize: '11px'
                },
                formatter: function (val) {
                    return Math.floor(val);
                }
            }
        },
        grid: {
            borderColor: '#f1f5f9',
            strokeDashArray: 4,
            padding: {
                top: 0,
                right: 15,
                bottom: 0,
                left: 10
            }
        },
        tooltip: {
            theme: 'light',
            y: {
                formatter: function (val) {
                    return val + " Visitors";
                }
            }
        }
    };

    new ApexCharts(document.querySelector("#footfallChart"), options).render();
    </script>
    <?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\ETIOP_MAIN\resources\views/index.blade.php ENDPATH**/ ?>