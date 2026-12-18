@extends('layouts.master')

@section('title')
Shop Owner Details
@endsection

@section('content')

@component('components.breadcrumb')
    @slot('li_1') Business Owner @endslot
    @slot('title') View Details @endslot
@endcomponent

<style>

/* BACKGROUND */
body {
    background: #f4f7fb;
}

/* CARD */
.card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
}

/* HEADER */
.card-header {
    background: #fff;
    border-bottom: 1px solid #eee;
    padding: 14px 18px;
}

/* PROFILE */
.profile-box img {
    width: 80px;
    height: 80px;
    border-radius: 50%;
}

/* INFO BOX */
.info-box {
    background: #fff;
    border: 1px solid #eee;
    border-radius: 8px;
    padding: 10px;
}

.info-box label {
    font-size: 12px;
    color: #888;
}

.info-box div {
    font-size: 14px;
    font-weight: 500;
}

/* WALLET */
.wallet-box {
    background: #fff;
    border: 1px solid #eee;
    padding: 15px;
    text-align: center;
    border-radius: 8px;
}

/* TABLE */
.table thead th {
    font-size: 12px;
    color: #888;
}

/* TABS */
.nav-tabs .nav-link {
    border: none;
    color: #555;
    font-weight: 500;
}

.nav-tabs .nav-link.active {
    background: #4e73df;
    color: #fff;
    border-radius: 6px;
}

</style>

<!-- TABS -->
<ul class="nav nav-tabs mb-3">

<li class="nav-item">
<button class="nav-link active" data-bs-toggle="tab" data-bs-target="#profile">Profile</button>
</li>

<li class="nav-item">
<button class="nav-link" data-bs-toggle="tab" data-bs-target="#wallet">Wallet</button>
</li>

<li class="nav-item">
<button class="nav-link" data-bs-toggle="tab" data-bs-target="#shops">Businesses</button>
</li>

<li class="nav-item">
<button class="nav-link" data-bs-toggle="tab" data-bs-target="#requirements">Requirements</button>
</li>

<li class="nav-item">
<button class="nav-link" data-bs-toggle="tab" data-bs-target="#subscriptions">Subscription Details</button>
</li>
<li class="nav-item">
    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#payments">
        Payment Transactions
    </button>
</li>
</ul>

<div class="tab-content">

<!-- PROFILE TAB -->
<div class="tab-pane fade show active" id="profile">

<div class="row">

<div class="col-xl-4">
<div class="card">
<div class="card-header">Owner Profile</div>
<div class="card-body text-center profile-box">
<img src="{{ asset($staff->avatar) }}">
<h5>{{ $staff->name }} {{ $staff->last_name }}</h5>
<p>{{ $staff->email }}</p>
<p>{{ $staff->mobile_number }}</p>
</div>
</div>
</div>

<div class="col-xl-8">
<div class="card">
<div class="card-header">Basic Information</div>
<div class="card-body">
<div class="row g-3">

@foreach([
'First Name'=>$staff->name,
'Last Name'=>$staff->last_name,
'Email'=>$staff->email,
'Mobile'=>$staff->mobile_number,
'Gender'=>$staff->gender,
'DOB'=>$staff->dob,
'Role'=>$staff->role_id
] as $k=>$v)

<div class="col-md-6">
<div class="info-box">
<label>{{ $k }}</label>
<div>{{ $v ?? '-' }}</div>
</div>
</div>

@endforeach

<div class="col-md-12">
<div class="info-box">
<label>Address</label>
<div>{{ $staff->address ?? '-' }}</div>
</div>
</div>

</div>
</div>
</div>
</div>

</div>
</div>

<!-- WALLET TAB -->
<div class="tab-pane fade" id="wallet">

<div class="card mb-3">
<div class="card-header">Wallet Summary</div>
<div class="card-body">
<div class="row g-3">

@foreach([
'Balance'=>$wallet->balance ?? 0,
'Coins'=>$wallet->coins ?? 0,
'Referral Earned'=>$wallet->referral_earned ?? 0,
'Pending'=>$wallet->referral_pending ?? 0
] as $k=>$v)

<div class="col-md-3">
<div class="wallet-box">
<h6>{{ $k }}</h6>
<h4>{{ $v }}</h4>
</div>
</div>

@endforeach

</div>
</div>
</div>

<div class="card">
<div class="card-header">Transactions</div>
<div class="card-body table-responsive">

<table class="table">
<thead>
<tr>
<th>#</th>
<th>Type</th>
<th>Amount</th>
<th>Date</th>
</tr>
</thead>

<tbody>
@forelse($transactions as $key=>$t)
<tr>
<td>{{ $key+1 }}</td>
<td><span class="badge bg-info">{{ $t->type }}</span></td>
<td>{{ $t->amount }}</td>
<td>{{ $t->created_at }}</td>
</tr>
@empty
<tr><td colspan="4">No Data</td></tr>
@endforelse
</tbody>

</table>

</div>
</div>

</div>

<!-- SHOPS TAB -->
<div class="tab-pane fade" id="shops">

<div class="card">
<div class="card-header">Business List</div>
<div class="card-body table-responsive">

<table class="table">
<thead>
<tr>
<th>#</th>
<th>Business Name</th>
<th>City</th>
<th>Status</th>
<th>Requirements</th>
</tr>
</thead>

<tbody>
@forelse($shops as $key=>$shop)
<tr>
<td>{{ $key+1 }}</td>
<td>{{ $shop->shop_name }}</td>
<td>{{ $shop->city }}</td>
<td><span class="badge bg-success">{{ $shop->shop_status }}</span></td>
<td>{{ $requirementsCount[$shop->id] ?? 0 }}</td>
</tr>
@empty
<tr><td colspan="5">No Shops</td></tr>
@endforelse
</tbody>

</table>

</div>
</div>

</div>

<!-- REQUIREMENTS TAB -->
<div class="tab-pane fade" id="requirements">

<div class="card">
<div class="card-header">Requirements</div>
<div class="card-body table-responsive">

<table class="table">
<thead>
<tr>
<th>#</th>
<th>Name</th>
<th>Subject</th>
<th>Business Name</th>
<th>Phone</th>
</tr>
</thead>

<tbody>
@forelse($requirements as $key=>$r)
<tr>
<td>{{ $key+1 }}</td>
<td>{{ $r->name }}</td>
<td>{{ $r->subject }}</td>
<td>{{ $r->shop->shop_name }}</td>
<td>{{ $r->phone }}</td>
</tr>
@empty
<tr><td colspan="5">No Data</td></tr>
@endforelse
</tbody>

</table>

</div>
</div>

</div>


<div class="tab-pane fade" id="subscriptions">

<div class="card">
    <div class="card-header">Subscriptions Details</div>
    <div class="card-body table-responsive">

        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <!--<th>User</th>-->
                    <th>Plan</th>
                    <th>Price</th>
                    <th>Duration</th>
                    <th>Start Date</th>
                    <th>Expiry Date</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($staff->subscriptions as $key => $sub)
                    <tr>
                        <td>{{ $key + 1 }}</td>

                        {{-- User Name --}}
                        <!--<td>{{ $staff->name }}</td>-->

                        {{-- Plan --}}
                        <td>{{ $sub->plan_name }}</td>

                        {{-- Price --}}
                        <td>₹{{ $sub->plan_price }}</td>

                        {{-- Duration --}}
                        <td>
                            {{ $sub->plan_duration }} {{ $sub->plan_duration_type }}
                        </td>

                       <td>{{ \Carbon\Carbon::parse($sub->plan_start_from)->format('d M Y') }}</td>

<td>{{ \Carbon\Carbon::parse($sub->plan_expiry_date)->format('d M Y') }}</td>

                        {{-- Status --}}
                        <td>
    @php
        $isExpired = \Carbon\Carbon::parse($sub->plan_expiry_date)->isPast();
    @endphp

    @if($isExpired)
        <span class="badge bg-danger">Expired</span>
    @elseif($sub->status == 'active')
        <span class="badge bg-success">Active</span>
    @else
        <span class="badge bg-secondary">Inactive</span>
    @endif
</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">No subscription found</td>
                    </tr>
                @endforelse
            </tbody>

        </table>

    </div>
</div>

</div>
<!-- PAYMENT TRANSACTIONS TAB -->
<div class="tab-pane fade" id="payments">

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Payment Transactions</span>
        </div>

        <div class="card-body table-responsive">

            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Order ID</th>
                        <th>Payment ID</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Currency</th>
                        <th>Date</th>
                        <th>Receipt</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($payments as $key => $payment)
                        <tr>
                            <td>{{ $key + 1 }}</td>

                            <td>{{ $payment->razorpay_order_id }}</td>

                            <td>
                                {{ $payment->razorpay_payment_id ?? '-' }}
                            </td>

                            <td>
                                ₹{{ number_format($payment->amount,2) }}
                            </td>

                            <td>
                                @if($payment->payment_status == 'paid')
                                    <span class="badge bg-success">Paid</span>
                                @elseif($payment->payment_status == 'created')
                                    <span class="badge bg-warning">Created</span>
                                @else
                                    <span class="badge bg-danger">
                                        {{ ucfirst($payment->payment_status) }}
                                    </span>
                                @endif
                            </td>

                            <td>{{ $payment->currency }}</td>

                            <td>
                                   {{ \Carbon\Carbon::parse($payment->created_at)->format('d M Y h:i A') }}
                            </td>

                            <td>
                                <a href="{{ route('admin.payment.receipt',$payment->id) }}"
                                   target="_blank"
                                   class="btn btn-sm btn-primary">
                                    <i class="bx bx-printer"></i> Print
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">
                                No Transactions Found
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>
    </div>

</div>
</div>

@endsection