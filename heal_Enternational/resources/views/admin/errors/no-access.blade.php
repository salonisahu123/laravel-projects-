@extends('admin.layouts.app')

@section('title', 'Access Denied')

@section('content')

<style>

.access-denied-page{
    min-height:80vh;
    display:flex;
    align-items:center;
    justify-content:center;
    text-align:center;
}

.denied-container{
    width:100%;
    max-width:700px;
}

/* ================= EYES ================= */

.eyes{
    display:flex;
    justify-content:center;
    gap:25px;
    margin-bottom:25px;
}

.eye{
    width:90px;
    height:140px;
    background:#fff;
    border:5px solid #222;
    border-radius:50%;
    position:relative;
    overflow:hidden;
    box-shadow:0 5px 15px rgba(0,0,0,.15);
}

.pupil{
    width:35px;
    height:35px;
    background:#111;
    border-radius:50%;
    position:absolute;
    top:50px;
    left:25px;
    animation:lookAround 4s infinite ease-in-out;
}

.pupil::after{
    content:'';
    width:8px;
    height:8px;
    background:#fff;
    border-radius:50%;
    position:absolute;
    top:8px;
    left:8px;
}

.eye:nth-child(2) .pupil{
    animation-delay:.2s;
}

@keyframes lookAround{

    0%{
        transform:translate(0,0);
    }

    20%{
        transform:translate(12px,-8px);
    }

    40%{
        transform:translate(-10px,5px);
    }

    60%{
        transform:translate(10px,10px);
    }

    80%{
        transform:translate(-8px,-5px);
    }

    100%{
        transform:translate(0,0);
    }

}

/* ================= TEXT ================= */

.error-code{
    font-size:100px;
    font-weight:800;
    color:#dc3545;
    line-height:1;
    margin-bottom:10px;
}

.error-title{
    font-size:36px;
    font-weight:700;
    color:#222;
    margin-bottom:15px;
}

.error-text{
    font-size:18px;
    color:#6c757d;
    margin-bottom:10px;
}

.error-note{
    color:#8c8c8c;
    margin-bottom:30px;
}

.home-btn{
    padding:12px 30px;
    border-radius:8px;
    font-weight:600;
}

</style>

<div class="access-denied-page">

    <div class="denied-container">

        {{-- Eyes --}}
        <div class="eyes">

            <div class="eye">
                <div class="pupil"></div>
            </div>

            <div class="eye">
                <div class="pupil"></div>
            </div>

        </div>

        {{-- Error Code --}}
        <div class="error-code">
            403
        </div>

        {{-- Title --}}
        <h2 class="error-title">
            Access Denied
        </h2>

        {{-- Message --}}
        <p class="error-text">
            You do not have permission to access this page.
        </p>

        <p class="error-note">
            Please contact the administrator if you believe this is an error.
        </p>

        {{-- Button --}}
        <a href="{{ route('admin.dashboard') }}"
           class="btn btn-primary home-btn">

            <i class="fa-solid fa-house me-2"></i>
            Go To Dashboard

        </a>

    </div>

</div>

@endsection