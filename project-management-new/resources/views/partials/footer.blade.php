@php
    $footerActiveCompany = \App\Services\TenantManager::getActiveCompany();
    $footerName = $footerActiveCompany ? $footerActiveCompany->name : (Auth::check() && Auth::user()->is_admin === 'COM' ? Auth::user()->name : 'Act T Connect');
@endphp
<div class="footer">
    <div>© {{ date('Y') }} {{ $footerName }}</div>
    <div> | All Rights Reserved</div>
</div>
