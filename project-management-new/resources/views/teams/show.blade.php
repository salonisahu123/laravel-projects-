@extends('layouts.app')

@section('title','Team Details')

<style>
.team-member-card{
    transition: 0.3s ease;
    border-radius: 12px;
}
.team-member-card:hover{
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
}
.bg-soft-primary{
    background: rgba(85,110,230,0.12);
}
</style>

@section('content')

@component('components.breadcrumb')
@slot('li_1') Team @endslot
@slot('title') Team Details @endslot
@endcomponent

<div class="row">

    <div class="col-xl-12">

        <div class="card shadow-sm border-0">

            {{-- Header --}}
            <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">

                <div>
                    <h4 class="card-title mb-1 fw-bold">
                        {{ $team->team_name }}
                    </h4>

                    <small class="text-muted">
                        Total Members :
                        <span class="badge bg-primary">
                            {{ $team->employees->count() }}
                        </span>
                    </small>
                </div>

                <div>
                    <a href="{{ route('teams.edit',$team->id) }}"
                       class="btn btn-warning btn-sm me-1 text-white">
                        <i class="ri-pencil-line"></i> Edit
                    </a>

                    <a href="{{ route('teams.index') }}"
                       class="btn btn-secondary btn-sm">
                        <i class="ri-arrow-left-line"></i> Back
                    </a>
                </div>

            </div>

            {{-- Body --}}
            <div class="card-body">

                {{-- Top Avatars --}}
                @if($team->employees->count() > 0)

                <div class="mb-4">

                    <label class="fw-semibold mb-2 d-block">
                        Team Members
                    </label>

                    <div class="d-flex flex-wrap">

                        @foreach($team->employees as $emp)

                        <div class="me-2 mb-2 text-center"
                             title="{{ $emp->name }}">

                            @if($emp->image)

                            <img src="{{ asset('uploads/employees/'.$emp->image) }}"
                                 width="55"
                                 height="55"
                                 class="rounded-circle border shadow-sm"
                                 style="object-fit:cover;">

                            @else

                            <img src="{{ asset('build/images/users/avatar-1.jpg') }}"
                                 width="55"
                                 height="55"
                                 class="rounded-circle border shadow-sm">

                            @endif

                        </div>

                        @endforeach

                    </div>

                </div>

                @endif


                {{-- Members Grid --}}
                <div class="row g-4">

                    @forelse($team->employees as $emp)

                    <div class="col-xl-3 col-lg-4 col-md-6">

                        <div class="card h-100 border-0 shadow-sm team-member-card">

                            <div class="card-body text-center">

                                {{-- Image --}}
                                <div class="mb-3">

                                    @if($emp->image)

                                    <img src="{{ asset('uploads/employees/'.$emp->image) }}"
                                         width="90"
                                         height="90"
                                         class="rounded-circle border shadow"
                                         style="object-fit:cover;">

                                    @else

                                    <img src="{{ asset('build/images/users/avatar-1.jpg') }}"
                                         width="90"
                                         height="90"
                                         class="rounded-circle border shadow">

                                    @endif

                                </div>

                                {{-- Name --}}
                                <h5 class="fw-bold mb-1">
                                    {{ $emp->name }}
                                </h5>

                                {{-- Role --}}
                                <span class="badge bg-soft-primary text-primary mb-3">
                                    {{ $emp->role->role_name ?? 'Employee' }}
                                </span>

                                <hr>

                                {{-- Details --}}
                                <div class="text-start small">

                                    <p class="mb-2">
                                        <i class="ri-mail-line text-primary me-2"></i>
                                        {{ $emp->email ?? '-' }}
                                    </p>

                                    <p class="mb-2">
                                        <i class="ri-phone-line text-success me-2"></i>
                                        {{ $emp->mobile_no ?? '-' }}
                                    </p>

                                    <p class="mb-0">
                                        <i class="ri-calendar-line text-danger me-2"></i>
                                        {{ $emp->joining_date ?? '-' }}
                                    </p>

                                </div>

                            </div>

                        </div>

                    </div>

                    @empty

                    <div class="col-12">

                        <div class="text-center py-5">

                            <img src="{{ asset('build/images/svg/empty.svg') }}"
                                 width="130"
                                 class="mb-3">

                            <h5 class="text-muted">
                                No Team Members Found
                            </h5>

                        </div>

                    </div>

                    @endforelse

                </div>

            </div>

        </div>

    </div>

</div>

@endsection